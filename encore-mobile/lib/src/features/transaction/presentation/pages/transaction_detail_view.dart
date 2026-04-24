import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import 'package:printing/printing.dart';
import '../../../../core/network/dio_client.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../../shared/models/transaction_model.dart';
import '../../../../shared/widgets/bottom_navbar_widget.dart';
import '../../../auth/presentation/providers/auth_provider.dart';
import '../../../home/data/services/payment_service.dart';
import '../../../home/presentation/pages/payment_pending_page.dart';
import '../../../home/presentation/pages/snap_webview_page.dart' show SnapPaymentPage;
import '../../../home/presentation/providers/course_provider.dart';
import '../../../home/presentation/providers/payment_provider.dart';
import '../../../my_courses/presentation/providers/my_courses_provider.dart';
import '../../../profile/presentation/providers/voucher_provider.dart';
import '../../data/services/receipt_pdf_service.dart';
import '../../data/services/transaction_service.dart';
import '../providers/transaction_provider.dart';

class TransactionDetailView extends ConsumerStatefulWidget {
  final String transactionId;
  const TransactionDetailView({super.key, required this.transactionId});

  @override
  ConsumerState<TransactionDetailView> createState() => _TransactionDetailViewState();
}

class _TransactionDetailViewState extends ConsumerState<TransactionDetailView> {
  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  bool _sendingReceipt = false;
  bool _loadingPay = false;

  String _formatPrice(double price) {
    return NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0).format(price);
  }

  Color _statusColor(String? status) {
    switch (status?.toLowerCase()) {
      case 'paid':
      case 'success':
        return const Color(0xFF10B981);
      case 'pending':
        return const Color(0xFFF59E0B);
      case 'failed':
      case 'expired':
        return const Color(0xFFEF4444);
      default:
        return _greyText;
    }
  }

  String _methodLabel(String? method) {
    switch (method?.toLowerCase()) {
      case 'transfer':
        return 'Transfer Bank';
      case 'ewallet':
        return 'E-Wallet';
      case 'credit_card':
        return 'Kartu Kredit';
      default:
        return method ?? '-';
    }
  }

  Future<void> _sendReceipt() async {
    final detailAsync = ref.read(transactionDetailProvider(widget.transactionId));
    final tx = detailAsync.valueOrNull;
    if (tx == null) return;

    setState(() => _sendingReceipt = true);
    try {
      // Generate PDF
      final user = ref.read(currentUserProvider);
      final pdf = await ReceiptPdfService.generate(
        tx,
        userName: user?.name,
        userEmail: user?.email,
      );
      final pdfBytes = await pdf.save();

      // Send with PDF attachment
      final service = ref.read(transactionServiceProvider);
      final message = await service.sendReceipt(widget.transactionId, pdfBytes: pdfBytes);
      if (!mounted) return;
      SnackbarUtils.showSuccess(context, message);
    } catch (e) {
      if (!mounted) return;
      SnackbarUtils.showError(context, 'Gagal mengirim nota');
    } finally {
      if (mounted) setState(() => _sendingReceipt = false);
    }
  }

  Future<void> _handlePayResult(String status, TransactionModel tx, String paymentId) async {
    if (status == 'settlement' || status == 'capture' || status == 'success') {
      SnackbarUtils.showSuccess(context, 'Pembayaran berhasil! Selamat belajar.');
      final cacheManager = ref.read(cacheManagerProvider);
      await cacheManager.invalidateMultiple([
        '/api/courses/${tx.courseId}',
        '/api/my-courses',
        '/api/courses',
        '/api/transactions',
        '/api/transactions/${tx.id}',
      ]);
      ref.invalidate(transactionDetailProvider(widget.transactionId));
      ref.invalidate(transactionsProvider);
      ref.invalidate(myCoursesProvider);
      ref.invalidate(myVouchersProvider);
      if (tx.courseId != null) ref.invalidate(courseDetailProvider(tx.courseId!));
      if (!mounted) return;
      context.go('/home');
      WidgetsBinding.instance.addPostFrameCallback((_) {
        bottomNavKey.currentState?.switchTab(1);
      });
    } else if (status == 'pending' || status == 'closed') {
      // Poll once to check latest status
      final notifier = ref.read(paymentProvider.notifier);
      final polledStatus = await notifier.checkPaymentStatus(paymentId);
      if (!mounted) return;
      if (polledStatus == 'success') {
        await _handlePayResult('success', tx, paymentId);
        return;
      }
      SnackbarUtils.showWarning(context, 'Menunggu pembayaran. Cek kembali nanti.');
      ref.invalidate(transactionDetailProvider(widget.transactionId));
      ref.invalidate(transactionsProvider);
    } else if (status == 'expired') {
      SnackbarUtils.showError(context, 'Pembayaran kadaluarsa. Silakan coba lagi.');
      ref.invalidate(transactionDetailProvider(widget.transactionId));
    } else {
      SnackbarUtils.showError(context, 'Pembayaran gagal atau dibatalkan');
      ref.invalidate(transactionDetailProvider(widget.transactionId));
    }
  }

  Future<void> _handlePay(TransactionModel tx) async {
    if (tx.paymentId == null) return;
    setState(() => _loadingPay = true);

    try {
      final paymentService = ref.read(paymentServiceProvider);
      final result = await paymentService.getPaymentUrl(tx.paymentId!);
      if (!mounted) return;

      final data = result['data'] as Map<String, dynamic>?;
      final paymentId = data?['payment_id']?.toString() ?? tx.paymentId!;
      final paymentType = data?['payment_type'] as String?;

      // Core API payments (VA) — show PaymentPendingPage
      if (paymentType == 'bank_transfer') {
        final payResult = await Navigator.push<Map<String, dynamic>>(
          context,
          MaterialPageRoute(
            builder: (_) => PaymentPendingPage(
              paymentId: paymentId,
              paymentType: paymentType!,
              bank: data?['bank'] as String?,
              vaNumber: data?['va_number'] as String?,
              expiryTime: data?['expiry_time'] as String?,
              billKey: data?['bill_key'] as String?,
              billerCode: data?['biller_code'] as String?,
              grandTotal: data?['grand_total'] as int? ?? 0,
            ),
          ),
        );

        if (!mounted) return;
        final status = payResult?['status'] as String? ?? 'pending';
        await _handlePayResult(status, tx, paymentId);
        return;
      }

      // Snap-based payments — open in browser
      final redirectUrl = data?['redirect_url'] as String?;
      final snapToken = data?['snap_token'] as String?;
      final clientKey = data?['client_key'] as String?;

      if (redirectUrl == null) {
        SnackbarUtils.showError(context, 'Gagal mendapatkan link pembayaran');
        return;
      }

      final payResult = await Navigator.push<Map<String, dynamic>>(
        context,
        MaterialPageRoute(
          builder: (_) => SnapPaymentPage(
            redirectUrl: redirectUrl,
            paymentId: paymentId,
            snapToken: snapToken,
            clientKey: clientKey,
          ),
        ),
      );

      if (!mounted) return;
      final status = payResult?['status'] as String? ?? 'closed';
      await _handlePayResult(status, tx, paymentId);
    } catch (e) {
      if (mounted) SnackbarUtils.showError(context, 'Gagal memuat pembayaran');
    } finally {
      if (mounted) setState(() => _loadingPay = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final detailAsync = ref.watch(transactionDetailProvider(widget.transactionId));

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        surfaceTintColor: Colors.white,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: _darkText),
          onPressed: () => context.pop(),
        ),
        title: const Text(
          'Detail Transaksi',
          style: TextStyle(
            color: _darkText,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
            fontSize: 18,
          ),
        ),
        centerTitle: true,
      ),
      body: detailAsync.when(
        data: (tx) => SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            children: [
              _buildStatusCard(tx),
              const SizedBox(height: 14),
              _buildCourseCard(tx),
              const SizedBox(height: 14),
              _buildPaymentCard(tx),
              const SizedBox(height: 14),
              _buildOrderSummary(tx),
              const SizedBox(height: 20),
              if (tx.payment?.isPending == true) ...[
                _buildPayNowButton(tx),
                const SizedBox(height: 14),
              ],
              if (tx.payment?.isPaid == true) ...[
                _buildViewPdfButton(tx),
                const SizedBox(height: 10),
                _buildSendReceiptButton(),
              ],
              const SizedBox(height: 24),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator(color: _accent)),
        error: (error, _) => Center(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 32),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                const Icon(Icons.error_outline, size: 48, color: _greyText),
                const SizedBox(height: 16),
                const Text(
                  'Gagal memuat detail transaksi',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                ),
                const SizedBox(height: 16),
                ElevatedButton(
                  onPressed: () => ref.invalidate(transactionDetailProvider(widget.transactionId)),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _accent,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                    elevation: 0,
                  ),
                  child: const Text('Coba Lagi', style: TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildStatusCard(TransactionModel tx) {
    final statusColor = _statusColor(tx.payment?.status);

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      ),
      child: Column(
        children: [
          Container(
            width: 56,
            height: 56,
            decoration: BoxDecoration(
              color: statusColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(16),
            ),
            child: Icon(
              tx.payment?.isPaid == true ? Icons.check_circle : Icons.access_time,
              color: statusColor,
              size: 28,
            ),
          ),
          const SizedBox(height: 12),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
            decoration: BoxDecoration(
              color: statusColor.withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(10),
            ),
            child: Text(
              tx.statusLabel,
              style: TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: statusColor, fontFamily: 'Poppins'),
            ),
          ),
          const SizedBox(height: 8),
          Text(tx.formattedDate, style: const TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins')),
        ],
      ),
    );
  }

  Widget _buildCourseCard(TransactionModel tx) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      ),
      child: Row(
        children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(10),
            child: tx.course?.thumbnail != null
                ? CachedNetworkImage(
                    imageUrl: tx.course!.thumbnail!,
                    width: 64,
                    height: 64,
                    fit: BoxFit.cover,
                    errorWidget: (_, __, ___) => _coursePlaceholder(),
                  )
                : _coursePlaceholder(),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (tx.course?.typeCourse != null)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 4),
                    child: Text(
                      tx.course!.typeCourse!.name,
                      style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: _accent, fontFamily: 'Poppins'),
                    ),
                  ),
                Text(
                  tx.course?.title ?? 'Kursus #${tx.courseId}',
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                ),
                if (tx.course?.instructorName != null) ...[
                  const SizedBox(height: 4),
                  Text(tx.course!.instructorName!, style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins')),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildPaymentCard(TransactionModel tx) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Informasi Pembayaran', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins')),
          const SizedBox(height: 14),
          _infoRow(Icons.payment, 'Metode', _methodLabel(tx.payment?.method)),
          const SizedBox(height: 10),
          _infoRow(Icons.calendar_today_outlined, 'Tanggal', tx.formattedDate),
          if (tx.hasVoucher) ...[
            const SizedBox(height: 10),
            _infoRow(Icons.confirmation_num_outlined, 'Voucher', tx.voucher?.code ?? '-'),
          ],
        ],
      ),
    );
  }

  Widget _buildOrderSummary(TransactionModel tx) {
    final coursePrice = tx.course?.priceValue ?? tx.grandTotalValue;
    final hasDiscount = tx.course?.hasDiscount == true;
    final hasTxDiscount = tx.discountAmountValue > 0;

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text('Ringkasan Pembayaran', style: TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins')),
          const SizedBox(height: 14),

          if (hasDiscount) ...[
            _summaryRow('Harga Asli', _formatPrice(coursePrice),
                valueStyle: const TextStyle(fontSize: 14, decoration: TextDecoration.lineThrough, color: _greyText, fontFamily: 'Poppins')),
            const SizedBox(height: 8),
            _summaryRow(
              'Diskon Kursus (-${tx.course!.discountPercent}%)',
              '- ${_formatPrice(coursePrice - tx.course!.finalPrice)}',
              valueColor: const Color(0xFF10B981),
            ),
            const SizedBox(height: 8),
            _summaryRow('Harga Kursus', _formatPrice(tx.course!.finalPrice)),
          ] else ...[
            _summaryRow('Harga Kursus', _formatPrice(coursePrice)),
          ],

          if (hasTxDiscount) ...[
            const SizedBox(height: 8),
            _summaryRow('Diskon Voucher', '- ${_formatPrice(tx.discountAmountValue)}', valueColor: const Color(0xFF10B981)),
          ],

          const Padding(
            padding: EdgeInsets.symmetric(vertical: 12),
            child: Divider(height: 1),
          ),

          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text('Total Bayar', style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: _darkText, fontFamily: 'Poppins')),
              Text(_formatPrice(tx.grandTotalValue), style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold, color: _accent, fontFamily: 'Poppins')),
            ],
          ),
        ],
      ),
    );
  }

  Future<void> _openPdfPreview(TransactionModel tx) async {
    final user = ref.read(currentUserProvider);
    final pdf = await ReceiptPdfService.generate(
      tx,
      userName: user?.name,
      userEmail: user?.email,
    );
    if (!mounted) return;
    await Navigator.of(context).push(
      MaterialPageRoute(
        builder: (_) => Scaffold(
          appBar: AppBar(
            backgroundColor: Colors.white,
            elevation: 0,
            surfaceTintColor: Colors.white,
            leading: IconButton(
              icon: const Icon(Icons.arrow_back, color: _darkText),
              onPressed: () => Navigator.of(context).pop(),
            ),
            title: const Text(
              'Nota Transaksi',
              style: TextStyle(
                color: _darkText,
                fontWeight: FontWeight.w600,
                fontFamily: 'Poppins',
                fontSize: 18,
              ),
            ),
            centerTitle: true,
          ),
          body: PdfPreview(
            build: (_) => pdf.save(),
            canChangeOrientation: false,
            canChangePageFormat: false,
            canDebug: false,
            pdfFileName: 'Nota_EduGaeni_TRX-${tx.id}.pdf',
          ),
        ),
      ),
    );
  }

  Widget _buildPayNowButton(TransactionModel tx) {
    return SizedBox(
      width: double.infinity,
      height: 50,
      child: ElevatedButton.icon(
        onPressed: _loadingPay ? null : () => _handlePay(tx),
        icon: _loadingPay
            ? const SizedBox(
                width: 20,
                height: 20,
                child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
              )
            : const Icon(Icons.payment, size: 20),
        label: Text(
          _loadingPay ? 'Memuat...' : 'Bayar Sekarang',
          style: const TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
          ),
        ),
        style: ElevatedButton.styleFrom(
          backgroundColor: _accent,
          foregroundColor: Colors.white,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          elevation: 0,
        ),
      ),
    );
  }

  Widget _buildViewPdfButton(TransactionModel tx) {
    return SizedBox(
      width: double.infinity,
      height: 50,
      child: ElevatedButton.icon(
        onPressed: () => _openPdfPreview(tx),
        icon: const Icon(Icons.picture_as_pdf_outlined, size: 20),
        label: const Text(
          'Lihat Nota PDF',
          style: TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
          ),
        ),
        style: ElevatedButton.styleFrom(
          backgroundColor: _accent,
          foregroundColor: Colors.white,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          elevation: 0,
        ),
      ),
    );
  }

  Widget _buildSendReceiptButton() {
    return SizedBox(
      width: double.infinity,
      height: 50,
      child: OutlinedButton.icon(
        onPressed: _sendingReceipt ? null : _sendReceipt,
        icon: _sendingReceipt
            ? const SizedBox(
                width: 18,
                height: 18,
                child: CircularProgressIndicator(strokeWidth: 2, color: _accent),
              )
            : const Icon(Icons.email_outlined, size: 20),
        label: Text(
          _sendingReceipt ? 'Mengirim...' : 'Kirim Nota ke Email',
          style: const TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
          ),
        ),
        style: OutlinedButton.styleFrom(
          foregroundColor: _accent,
          side: const BorderSide(color: _accent, width: 1.5),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
        ),
      ),
    );
  }

  Widget _infoRow(IconData icon, String label, String value) {
    return Row(
      children: [
        Icon(icon, size: 18, color: _greyText),
        const SizedBox(width: 10),
        Expanded(child: Text(label, style: const TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins'))),
        Text(value, style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins')),
      ],
    );
  }

  Widget _summaryRow(String label, String value, {Color? valueColor, TextStyle? valueStyle}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: const TextStyle(fontSize: 14, color: _greyText, fontFamily: 'Poppins')),
        Text(
          value,
          style: valueStyle ?? TextStyle(fontSize: 14, fontWeight: FontWeight.w500, color: valueColor ?? _darkText, fontFamily: 'Poppins'),
        ),
      ],
    );
  }

  Widget _coursePlaceholder() {
    return Container(
      width: 64,
      height: 64,
      decoration: BoxDecoration(color: const Color(0xFFF3F4F6), borderRadius: BorderRadius.circular(10)),
      child: const Icon(Icons.school, color: _greyText, size: 24),
    );
  }
}
