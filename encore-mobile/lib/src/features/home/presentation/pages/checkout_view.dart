import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:intl/intl.dart';
import '../../../../core/network/api_exception.dart';
import '../../../../core/network/dio_client.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../../shared/models/course_model.dart';
import '../../../../shared/widgets/bottom_navbar_widget.dart';
import '../providers/course_provider.dart';
import '../providers/payment_provider.dart';
import '../../data/services/voucher_service.dart';
import '../../../my_courses/presentation/providers/my_courses_provider.dart';
import '../../../transaction/presentation/providers/transaction_provider.dart';
import '../../../profile/presentation/providers/voucher_provider.dart';
import 'payment_pending_page.dart';

class CheckoutView extends ConsumerStatefulWidget {
  final String courseId;
  const CheckoutView({super.key, required this.courseId});

  @override
  ConsumerState<CheckoutView> createState() => _CheckoutViewState();
}

class _CheckoutViewState extends ConsumerState<CheckoutView> {
  final _voucherController = TextEditingController();
  String? _voucherMessage;
  bool _voucherValid = false;
  double? _finalPrice;
  double _discountAmount = 0;

  // Payment method selection
  String _selectedPaymentType = 'bank_transfer';
  String? _selectedBank; // bca | bni | bri | mandiri | permata

  static const _teal = Color(0xFF00BECF);

  String _formatPrice(double price) {
    final formatter =
        NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return formatter.format(price);
  }

  Future<void> _checkVoucher() async {
    if (_voucherController.text.trim().isEmpty) return;

    try {
      final service = ref.read(voucherServiceProvider);
      final result = await service.checkVoucher(
        code: _voucherController.text.trim(),
        courseId: widget.courseId,
      );

      // Calculate based on course's actual price (after course discount)
      final course = ref.read(courseDetailProvider(widget.courseId)).value;
      final coursePrice = course?.finalPrice ?? result.finalValue;

      // Recalculate: apply voucher discount to the discounted course price
      final double discount = result.discountValue.clamp(0.0, coursePrice);
      final double total = (coursePrice - discount).clamp(0.0, double.maxFinite);

      setState(() {
        _voucherValid = true;
        _finalPrice = total;
        _discountAmount = discount;
        _voucherMessage =
            'Diskon ${_formatPrice(discount)} diterapkan!';
      });
    } catch (e) {
      String message = 'Voucher tidak valid';
      if (e is ApiException) {
        message = e.message;
      }
      setState(() {
        _voucherValid = false;
        _finalPrice = null;
        _discountAmount = 0;
        _voucherMessage = message;
      });
    }
  }

  Future<void> _handlePaymentSuccess() async {
    SnackbarUtils.showSuccess(context, 'Pembelian berhasil! Selamat belajar.');
    final cacheManager = ref.read(cacheManagerProvider);
    await cacheManager.invalidateMultiple([
      '/api/courses/${widget.courseId}',
      '/api/my-courses',
      '/api/courses',
    ]);
    ref.invalidate(courseDetailProvider(widget.courseId));
    ref.invalidate(myCoursesProvider);
    ref.invalidate(transactionsProvider);
    ref.invalidate(myVouchersProvider);
    if (!mounted) return;
    context.go('/home');
    WidgetsBinding.instance.addPostFrameCallback((_) {
      bottomNavKey.currentState?.switchTab(1);
    });
  }

  bool get _isFree {
    final course = ref.read(courseDetailProvider(widget.courseId)).value;
    if (course == null) return false;
    final total = _finalPrice ?? course.finalPrice;
    return total <= 0;
  }

  Future<void> _handleBuy() async {
    final notifier = ref.read(paymentProvider.notifier);

    // If free (via voucher 100%), use original create flow
    if (_isFree) {
      final success = await notifier.createPayment(
        courseId: widget.courseId,
        method: 'transfer',
        voucherCode: _voucherValid ? _voucherController.text.trim() : null,
      );
      if (!mounted) return;
      if (!success) {
        final error = ref.read(paymentProvider).error;
        SnackbarUtils.showError(context, error ?? 'Pembelian gagal');
        return;
      }
      await _handlePaymentSuccess();
      notifier.reset();
      return;
    }

    // Validate bank selection for bank_transfer
    if (_selectedPaymentType == 'bank_transfer' && _selectedBank == null) {
      SnackbarUtils.showWarning(context, 'Pilih bank terlebih dahulu');
      return;
    }

    // Use Core API charge flow
    final success = await notifier.chargePayment(
      courseId: widget.courseId,
      paymentType: _selectedPaymentType,
      bank: _selectedPaymentType == 'bank_transfer' ? _selectedBank : null,
      voucherCode: _voucherValid ? _voucherController.text.trim() : null,
    );

    if (!mounted) return;

    if (!success) {
      final error = ref.read(paymentProvider).error;
      SnackbarUtils.showError(context, error ?? 'Pembelian gagal');
      return;
    }

    final state = ref.read(paymentProvider);

    // Free (voucher 100%) — already success on backend
    if (state.isSuccess && !state.requiresCoreApiPayment) {
      await _handlePaymentSuccess();
      notifier.reset();
      return;
    }

    // Navigate to PaymentPendingPage
    if (state.requiresCoreApiPayment) {
      final result = await Navigator.push<Map<String, dynamic>>(
        context,
        MaterialPageRoute(
          builder: (_) => PaymentPendingPage(
            paymentId: state.paymentId!,
            paymentType: state.paymentType!,
            bank: state.bank,
            vaNumber: state.vaNumber,
            expiryTime: state.expiryTime,
            billKey: state.billKey,
            billerCode: state.billerCode,
            grandTotal: state.grandTotal ?? 0,
          ),
        ),
      );

      if (!mounted) return;

      final status = result?['status'] as String? ?? 'pending';

      if (status == 'success') {
        await _handlePaymentSuccess();
      } else if (status == 'expired') {
        SnackbarUtils.showError(context, 'Pembayaran kadaluarsa. Silakan coba lagi.');
      } else if (status == 'failed') {
        SnackbarUtils.showError(context, 'Pembayaran gagal');
      } else {
        // pending — user went back
        SnackbarUtils.showWarning(context, 'Menunggu pembayaran. Cek status di halaman transaksi.');
        ref.invalidate(transactionsProvider);
        if (mounted) context.go('/home');
      }

      notifier.reset();
    }
  }

  @override
  void dispose() {
    _voucherController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final courseAsync = ref.watch(courseDetailProvider(widget.courseId));
    final paymentState = ref.watch(paymentProvider);

    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: AppBar(
        title: const Text('Pembayaran'),
        backgroundColor: Colors.white,
        foregroundColor: const Color(0xFF1A1A2E),
        elevation: 0,
        surfaceTintColor: Colors.white,
      ),
      body: courseAsync.when(
        data: (course) => SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Course summary card
              _buildCourseSummary(course),

              const SizedBox(height: 16),

              // Voucher card
              _buildVoucherCard(),

              const SizedBox(height: 16),

              // Payment method card (only show if not free)
              if ((_finalPrice ?? course.finalPrice) > 0)
                _buildPaymentMethodCard(),

              if ((_finalPrice ?? course.finalPrice) > 0)
                const SizedBox(height: 16),

              // Order summary card
              _buildOrderSummary(course),

              const SizedBox(height: 100),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (error, _) => Center(
          child: Text('Gagal memuat: $error'),
        ),
      ),

      // Sticky pay button
      bottomNavigationBar: courseAsync.when(
        data: (course) => Container(
          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
          decoration: BoxDecoration(
            color: Colors.white,
            boxShadow: [
              BoxShadow(
                color: Colors.black.withValues(alpha: 0.06),
                blurRadius: 10,
                offset: const Offset(0, -4),
              ),
            ],
          ),
          child: SafeArea(
            child: SizedBox(
              width: double.infinity,
              height: 50,
              child: ElevatedButton(
                onPressed: paymentState.isLoading ? null : _handleBuy,
                style: ElevatedButton.styleFrom(
                  backgroundColor: _teal,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(14),
                  ),
                  elevation: 0,
                ),
                child: paymentState.isLoading
                    ? const SizedBox(
                        width: 20,
                        height: 20,
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          color: Colors.white,
                        ),
                      )
                    : Text(
                        'Bayar ${_formatPrice(_finalPrice ?? course.finalPrice)}',
                        style: const TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
              ),
            ),
          ),
        ),
        loading: () => const SizedBox.shrink(),
        error: (_, __) => const SizedBox.shrink(),
      ),
    );
  }

  Widget _buildCourseSummary(CourseModel course) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        children: [
          // Thumbnail
          ClipRRect(
            borderRadius: BorderRadius.circular(10),
            child: course.thumbnail != null
                ? CachedNetworkImage(
                    imageUrl: course.thumbnail!,
                    width: 72,
                    height: 72,
                    fit: BoxFit.cover,
                    errorWidget: (_, __, ___) => Container(
                      width: 72,
                      height: 72,
                      color: Colors.grey[200],
                      child: const Icon(Icons.image, color: Colors.grey),
                    ),
                  )
                : Container(
                    width: 72,
                    height: 72,
                    color: Colors.grey[200],
                    child: const Icon(Icons.image, color: Colors.grey),
                  ),
          ),
          const SizedBox(width: 12),
          // Info
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (course.typeCourse != null)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 4),
                    child: Text(
                      course.typeCourse!.name,
                      style: TextStyle(
                        fontSize: 11,
                        color: _teal,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                Text(
                  course.title,
                  style: const TextStyle(
                    fontWeight: FontWeight.w600,
                    fontSize: 15,
                    color: Color(0xFF1A1A2E),
                  ),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
                const SizedBox(height: 4),
                if (course.instructorName != null)
                  Text(
                    course.instructorName!,
                    style: TextStyle(
                      fontSize: 12,
                      color: Colors.grey[600],
                    ),
                  ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildVoucherCard() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Kode Voucher',
            style: TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w600,
              color: Color(0xFF1A1A2E),
            ),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: TextField(
                  controller: _voucherController,
                  decoration: InputDecoration(
                    hintText: 'Masukkan kode voucher',
                    hintStyle: TextStyle(color: Colors.grey[400], fontSize: 14),
                    filled: true,
                    fillColor: Colors.grey[50],
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide(color: Colors.grey[300]!),
                    ),
                    enabledBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: BorderSide(color: Colors.grey[300]!),
                    ),
                    focusedBorder: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(12),
                      borderSide: const BorderSide(color: _teal),
                    ),
                    isDense: true,
                    contentPadding: const EdgeInsets.symmetric(
                        horizontal: 14, vertical: 12),
                  ),
                ),
              ),
              const SizedBox(width: 10),
              SizedBox(
                height: 44,
                child: ElevatedButton(
                  onPressed: _checkVoucher,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _teal,
                    foregroundColor: Colors.white,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                    elevation: 0,
                  ),
                  child: const Text('Cek'),
                ),
              ),
            ],
          ),
          if (_voucherMessage != null) ...[
            const SizedBox(height: 10),
            Row(
              children: [
                Icon(
                  _voucherValid ? Icons.check_circle : Icons.cancel,
                  size: 16,
                  color: _voucherValid ? Colors.green : Colors.red,
                ),
                const SizedBox(width: 6),
                Text(
                  _voucherMessage!,
                  style: TextStyle(
                    color: _voucherValid ? Colors.green : Colors.red,
                    fontSize: 13,
                  ),
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }

  // ─── Payment Method Selection ───

  Widget _buildPaymentMethodCard() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Metode Pembayaran',
            style: TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w600,
              color: Color(0xFF1A1A2E),
            ),
          ),
          const SizedBox(height: 12),

          // Bank Transfer option
          _buildPaymentTypeRadio(
            value: 'bank_transfer',
            icon: Icons.account_balance,
            label: 'Transfer Bank',
            subtitle: 'BCA, BNI, BRI, Mandiri, Permata',
          ),

          // Bank selection
          if (_selectedPaymentType == 'bank_transfer') ...[
            const SizedBox(height: 12),
            _buildBankGrid(),
          ],
        ],
      ),
    );
  }

  Widget _buildPaymentTypeRadio({
    required String value,
    required IconData icon,
    required String label,
    required String subtitle,
  }) {
    final isSelected = _selectedPaymentType == value;

    return InkWell(
      onTap: () {
        setState(() {
          _selectedPaymentType = value;
        });
      },
      borderRadius: BorderRadius.circular(12),
      child: Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          borderRadius: BorderRadius.circular(12),
          border: Border.all(
            color: isSelected ? _teal : Colors.grey[300]!,
            width: isSelected ? 1.5 : 1,
          ),
          color: isSelected ? _teal.withValues(alpha: 0.04) : null,
        ),
        child: Row(
          children: [
            Container(
              width: 40,
              height: 40,
              decoration: BoxDecoration(
                color: isSelected ? _teal.withValues(alpha: 0.1) : Colors.grey[100],
                borderRadius: BorderRadius.circular(10),
              ),
              child: Icon(icon, color: isSelected ? _teal : Colors.grey[600], size: 20),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    label,
                    style: TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: isSelected ? const Color(0xFF1A1A2E) : Colors.grey[700],
                    ),
                  ),
                  Text(
                    subtitle,
                    style: TextStyle(fontSize: 11, color: Colors.grey[500]),
                  ),
                ],
              ),
            ),
            Icon(
              isSelected ? Icons.radio_button_checked : Icons.radio_button_off,
              color: isSelected ? _teal : Colors.grey[400],
              size: 22,
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildBankGrid() {
    const banks = [
      {'id': 'bca', 'name': 'BCA'},
      {'id': 'bni', 'name': 'BNI'},
      {'id': 'bri', 'name': 'BRI'},
      {'id': 'mandiri', 'name': 'Mandiri'},
      {'id': 'permata', 'name': 'Permata'},
    ];

    return Padding(
      padding: const EdgeInsets.only(left: 4),
      child: Wrap(
        spacing: 10,
        runSpacing: 10,
        children: banks.map((bank) {
          final isSelected = _selectedBank == bank['id'];
          return InkWell(
            onTap: () => setState(() => _selectedBank = bank['id']),
            borderRadius: BorderRadius.circular(10),
            child: Container(
              width: (MediaQuery.of(context).size.width - 32 - 32 - 4 - 20) / 3,
              padding: const EdgeInsets.symmetric(vertical: 12),
              decoration: BoxDecoration(
                borderRadius: BorderRadius.circular(10),
                border: Border.all(
                  color: isSelected ? _teal : Colors.grey[300]!,
                  width: isSelected ? 1.5 : 1,
                ),
                color: isSelected ? _teal.withValues(alpha: 0.06) : null,
              ),
              child: Column(
                children: [
                  Icon(
                    Icons.account_balance,
                    size: 22,
                    color: isSelected ? _teal : Colors.grey[500],
                  ),
                  const SizedBox(height: 4),
                  Text(
                    bank['name']!,
                    style: TextStyle(
                      fontSize: 12,
                      fontWeight: isSelected ? FontWeight.w600 : FontWeight.w500,
                      color: isSelected ? _teal : Colors.grey[700],
                    ),
                  ),
                ],
              ),
            ),
          );
        }).toList(),
      ),
    );
  }

  Widget _buildOrderSummary(CourseModel course) {
    final originalPrice = course.priceValue;
    final coursePrice = course.finalPrice;
    final total = _finalPrice ?? coursePrice;

    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Ringkasan Pesanan',
            style: TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w600,
              color: Color(0xFF1A1A2E),
            ),
          ),
          const SizedBox(height: 14),

          if (course.hasDiscount) ...[
            _summaryRow('Harga Asli', _formatPrice(originalPrice),
                valueStyle: const TextStyle(
                  decoration: TextDecoration.lineThrough,
                  color: Colors.grey,
                  fontSize: 13,
                )),
            const SizedBox(height: 8),
            _summaryRow(
              'Diskon Kursus (-${course.discountPercent}%)',
              '- ${_formatPrice(originalPrice - coursePrice)}',
              valueColor: Colors.green,
            ),
            const SizedBox(height: 8),
            _summaryRow('Harga Kursus', _formatPrice(coursePrice)),
          ] else ...[
            _summaryRow('Harga Kursus', _formatPrice(coursePrice)),
          ],

          if (_voucherValid && _discountAmount > 0) ...[
            const SizedBox(height: 8),
            _summaryRow(
              'Diskon Voucher',
              '- ${_formatPrice(_discountAmount)}',
              valueColor: Colors.green,
            ),
          ],

          const Padding(
            padding: EdgeInsets.symmetric(vertical: 12),
            child: Divider(height: 1),
          ),

          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text(
                'Total',
                style: TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                  color: Color(0xFF1A1A2E),
                ),
              ),
              Text(
                _formatPrice(total),
                style: const TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.bold,
                  color: _teal,
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _summaryRow(String label, String value, {Color? valueColor, TextStyle? valueStyle}) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: TextStyle(fontSize: 14, color: Colors.grey[600]),
        ),
        Text(
          value,
          style: valueStyle ?? TextStyle(
            fontSize: 14,
            fontWeight: FontWeight.w500,
            color: valueColor ?? const Color(0xFF1A1A2E),
          ),
        ),
      ],
    );
  }
}
