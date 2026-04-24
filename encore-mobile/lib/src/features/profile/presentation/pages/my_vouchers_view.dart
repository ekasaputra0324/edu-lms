import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../../shared/models/my_voucher_model.dart';
import '../providers/voucher_provider.dart';

class MyVouchersView extends ConsumerWidget {
  const MyVouchersView({super.key});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final vouchersAsync = ref.watch(myVouchersProvider);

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
          'Voucher Saya',
          style: TextStyle(
            color: _darkText,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
            fontSize: 18,
          ),
        ),
        centerTitle: true,
      ),
      body: vouchersAsync.when(
        data: (vouchers) {
          if (vouchers.isEmpty) return _buildEmptyState(ref);
          return RefreshIndicator(
            color: _accent,
            onRefresh: () async => ref.invalidate(myVouchersProvider),
            child: ListView.builder(
              physics: const AlwaysScrollableScrollPhysics(),
              padding: const EdgeInsets.all(16),
              itemCount: vouchers.length,
              itemBuilder: (context, index) => _buildVoucherCard(context, vouchers[index]),
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator(color: _accent)),
        error: (error, _) => _buildErrorState(ref, error),
      ),
    );
  }

  Widget _buildVoucherCard(BuildContext context, MyVoucherModel voucher) {
    final isAvailable = voucher.isAvailable;
    final isUsed = voucher.isUsed;
    final isExpired = voucher.isExpired || !voucher.isActive;

    Color borderColor;
    Color bgColor;
    String? badgeText;
    Color? badgeColor;

    if (isUsed) {
      borderColor = const Color(0xFFE5E7EB);
      bgColor = const Color(0xFFF9FAFB);
      badgeText = 'Sudah Digunakan';
      badgeColor = const Color(0xFFEF4444);
    } else if (isExpired) {
      borderColor = const Color(0xFFE5E7EB);
      bgColor = const Color(0xFFF9FAFB);
      badgeText = 'Kadaluarsa';
      badgeColor = const Color(0xFF9CA3AF);
    } else if (!isAvailable && voucher.isNewUserOnly) {
      borderColor = const Color(0xFFE5E7EB);
      bgColor = const Color(0xFFF9FAFB);
      badgeText = 'Pengguna Baru';
      badgeColor = const Color(0xFFF59E0B);
    } else {
      borderColor = _accent;
      bgColor = Colors.white;
    }

    return GestureDetector(
      onTap: () => _showVoucherDetail(context, voucher),
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: bgColor,
          borderRadius: BorderRadius.circular(14),
          border: Border.all(color: borderColor, width: isAvailable ? 1.5 : 1),
          boxShadow: isAvailable
              ? [
                  BoxShadow(
                    color: _accent.withValues(alpha: 0.08),
                    blurRadius: 8,
                    offset: const Offset(0, 2),
                  ),
                ]
              : [],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  width: 40,
                  height: 40,
                  decoration: BoxDecoration(
                    color: isAvailable ? _accent.withValues(alpha: 0.1) : const Color(0xFFF3F4F6),
                    borderRadius: BorderRadius.circular(10),
                  ),
                  child: Icon(
                    Icons.confirmation_number_outlined,
                    color: isAvailable ? _accent : _greyText,
                    size: 20,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        voucher.code ?? '-',
                        overflow: TextOverflow.ellipsis,
                        maxLines: 1,
                        style: TextStyle(
                          fontSize: 16,
                          fontWeight: FontWeight.w700,
                          fontFamily: 'Poppins',
                          color: isAvailable ? _darkText : _greyText,
                          letterSpacing: 1.2,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        'Diskon ${voucher.discountLabel}',
                        overflow: TextOverflow.ellipsis,
                        maxLines: 1,
                        style: TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w500,
                          fontFamily: 'Poppins',
                          color: isAvailable ? _accent : _greyText,
                        ),
                      ),
                    ],
                  ),
                ),
                if (badgeText != null) ...[
                  const SizedBox(width: 8),
                  Flexible(
                    flex: 0,
                    child: Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: badgeColor!.withValues(alpha: 0.1),
                        borderRadius: BorderRadius.circular(8),
                      ),
                      child: Text(
                        badgeText,
                        overflow: TextOverflow.ellipsis,
                        maxLines: 1,
                        style: TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.w600,
                          fontFamily: 'Poppins',
                          color: badgeColor,
                        ),
                      ),
                    ),
                  ),
                ],
                if (isAvailable)
                  Icon(Icons.chevron_right_rounded, size: 20, color: _accent.withValues(alpha: 0.6)),
              ],
            ),
            // T&C info badges
            if (voucher.isNewUserOnly || (voucher.minPurchase != null && voucher.minPurchase! > 0)) ...[
              const SizedBox(height: 10),
              Wrap(
                spacing: 8,
                runSpacing: 4,
                children: [
                  if (voucher.isNewUserOnly)
                    _buildInfoChip(Icons.person_add_outlined, 'Pengguna Baru', const Color(0xFFF59E0B)),
                  if (voucher.minPurchase != null && voucher.minPurchase! > 0)
                    _buildInfoChip(Icons.shopping_cart_outlined, 'Min. ${voucher.minPurchaseLabel}', const Color(0xFF6366F1)),
                ],
              ),
            ],
            // Terms preview
            if (voucher.terms != null && voucher.terms!.isNotEmpty) ...[
              const SizedBox(height: 8),
              Text(
                voucher.terms!,
                maxLines: 1,
                overflow: TextOverflow.ellipsis,
                style: const TextStyle(
                  fontSize: 11,
                  fontFamily: 'Poppins',
                  color: Color(0xFF9CA3AF),
                ),
              ),
            ],
            const SizedBox(height: 10),
            Row(
              children: [
                Icon(Icons.calendar_today_outlined, size: 13, color: isAvailable ? const Color(0xFF6B7280) : _greyText),
                const SizedBox(width: 4),
                Flexible(
                  child: Text(
                    'Berlaku sampai ${voucher.endDate ?? '-'}',
                    overflow: TextOverflow.ellipsis,
                    maxLines: 1,
                    style: TextStyle(
                      fontSize: 12,
                      fontFamily: 'Poppins',
                      color: isAvailable ? const Color(0xFF6B7280) : _greyText,
                    ),
                  ),
                ),
                if (isUsed && voucher.usedAt != null) ...[
                  const SizedBox(width: 8),
                  Icon(Icons.check_circle_outline, size: 13, color: _greyText),
                  const SizedBox(width: 4),
                  Flexible(
                    child: Text(
                      'Digunakan ${_formatDate(voucher.usedAt!)}',
                      overflow: TextOverflow.ellipsis,
                      maxLines: 1,
                      style: const TextStyle(fontSize: 12, fontFamily: 'Poppins', color: _greyText),
                    ),
                  ),
                ],
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildInfoChip(IconData icon, String label, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.08),
        borderRadius: BorderRadius.circular(6),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 12, color: color),
          const SizedBox(width: 4),
          Text(
            label,
            style: TextStyle(
              fontSize: 11,
              fontWeight: FontWeight.w500,
              fontFamily: 'Poppins',
              color: color,
            ),
          ),
        ],
      ),
    );
  }

  void _showVoucherDetail(BuildContext context, MyVoucherModel voucher) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => _VoucherDetailSheet(voucher: voucher),
    );
  }

  String _formatDate(String isoDate) {
    final date = DateTime.tryParse(isoDate);
    if (date == null) return isoDate;
    return '${date.day}/${date.month}/${date.year}';
  }

  Widget _buildEmptyState(WidgetRef ref) {
    return RefreshIndicator(
      color: _accent,
      onRefresh: () async => ref.invalidate(myVouchersProvider),
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: SizedBox(
          height: 500,
          child: Center(
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Container(
                  width: 80,
                  height: 80,
                  decoration: BoxDecoration(
                    color: _accent.withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: const Icon(Icons.confirmation_number_outlined, size: 40, color: _accent),
                ),
                const SizedBox(height: 20),
                const Text(
                  'Belum ada voucher',
                  style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Voucher yang tersedia untuk Anda\nakan muncul di sini',
                  textAlign: TextAlign.center,
                  style: TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins'),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildErrorState(WidgetRef ref, Object error) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Container(
              width: 80,
              height: 80,
              decoration: BoxDecoration(
                color: const Color(0xFFEF4444).withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(20),
              ),
              child: const Icon(Icons.error_outline, size: 40, color: Color(0xFFEF4444)),
            ),
            const SizedBox(height: 20),
            const Text(
              'Gagal memuat voucher',
              style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
            ),
            const SizedBox(height: 8),
            Text(
              error.toString(),
              textAlign: TextAlign.center,
              maxLines: 3,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
            ),
            const SizedBox(height: 20),
            SizedBox(
              height: 44,
              child: ElevatedButton(
                onPressed: () => ref.invalidate(myVouchersProvider),
                style: ElevatedButton.styleFrom(
                  backgroundColor: _accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  elevation: 0,
                ),
                child: const Text('Coba Lagi', style: TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _VoucherDetailSheet extends StatelessWidget {
  final MyVoucherModel voucher;

  const _VoucherDetailSheet({required this.voucher});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      padding: const EdgeInsets.fromLTRB(20, 12, 20, 32),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        children: [
          // Handle
          Container(
            width: 40,
            height: 4,
            decoration: BoxDecoration(
              color: const Color(0xFFE5E7EB),
              borderRadius: BorderRadius.circular(2),
            ),
          ),
          const SizedBox(height: 20),
          // Icon
          Container(
            width: 56,
            height: 56,
            decoration: BoxDecoration(
              color: voucher.isAvailable ? _accent.withValues(alpha: 0.1) : const Color(0xFFF3F4F6),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Icon(
              Icons.confirmation_number_outlined,
              color: voucher.isAvailable ? _accent : _greyText,
              size: 28,
            ),
          ),
          const SizedBox(height: 16),
          // Code
          Text(
            voucher.code ?? '-',
            style: const TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.w700,
              fontFamily: 'Poppins',
              color: _darkText,
              letterSpacing: 2,
            ),
          ),
          const SizedBox(height: 6),
          Text(
            'Diskon ${voucher.discountLabel}',
            style: TextStyle(
              fontSize: 15,
              fontWeight: FontWeight.w600,
              fontFamily: 'Poppins',
              color: voucher.isAvailable ? _accent : _greyText,
            ),
          ),
          const SizedBox(height: 20),
          // Info rows
          _buildDetailRow('Berlaku', '${voucher.startDate ?? '-'} s/d ${voucher.endDate ?? '-'}'),
          if (voucher.minPurchase != null && voucher.minPurchase! > 0)
            _buildDetailRow('Min. Pembelian', voucher.minPurchaseLabel),
          if (voucher.maxDiscount != null && voucher.maxDiscount! > 0)
            _buildDetailRow('Maks. Diskon', 'Rp ${MyVoucherModel.formatNumber(voucher.maxDiscount!)}'),
          if (voucher.isNewUserOnly) _buildDetailRow('Ketentuan', 'Khusus pengguna baru'),
          // Terms
          if (voucher.terms != null && voucher.terms!.isNotEmpty) ...[
            const SizedBox(height: 12),
            Container(
              width: double.infinity,
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: const Color(0xFFF9FAFB),
                borderRadius: BorderRadius.circular(10),
                border: Border.all(color: const Color(0xFFE5E7EB)),
              ),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  const Text(
                    'Syarat & Ketentuan',
                    style: TextStyle(
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                      fontFamily: 'Poppins',
                      color: _darkText,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    voucher.terms!,
                    style: const TextStyle(
                      fontSize: 12,
                      fontFamily: 'Poppins',
                      color: Color(0xFF6B7280),
                      height: 1.5,
                    ),
                  ),
                ],
              ),
            ),
          ],
          const SizedBox(height: 24),
          // Copy button
          if (voucher.isAvailable)
            SizedBox(
              width: double.infinity,
              height: 48,
              child: ElevatedButton.icon(
                onPressed: () {
                  Clipboard.setData(ClipboardData(text: voucher.code ?? ''));
                  Navigator.pop(context);
                  SnackbarUtils.showSuccess(context, 'Kode voucher disalin');
                },
                icon: const Icon(Icons.copy_rounded, size: 18),
                label: const Text('Salin Kode', style: TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
                style: ElevatedButton.styleFrom(
                  backgroundColor: _accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  elevation: 0,
                ),
              ),
            ),
          if (!voucher.isAvailable)
            Container(
              width: double.infinity,
              padding: const EdgeInsets.symmetric(vertical: 14),
              decoration: BoxDecoration(
                color: const Color(0xFFF3F4F6),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                voucher.isUsed
                    ? 'Voucher sudah digunakan'
                    : voucher.isNewUserOnly
                        ? 'Hanya untuk pengguna baru'
                        : 'Voucher tidak tersedia',
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w500,
                  fontFamily: 'Poppins',
                  color: _greyText,
                ),
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildDetailRow(String label, String value) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 8),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: const TextStyle(fontSize: 13, fontFamily: 'Poppins', color: _greyText),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              value,
              textAlign: TextAlign.right,
              style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w500, fontFamily: 'Poppins', color: _darkText),
            ),
          ),
        ],
      ),
    );
  }
}
