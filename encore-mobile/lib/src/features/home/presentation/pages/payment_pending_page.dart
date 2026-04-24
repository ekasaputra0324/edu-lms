import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:intl/intl.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../data/services/payment_service.dart';

class PaymentPendingPage extends ConsumerStatefulWidget {
  final String paymentId;
  final String paymentType;
  final String? bank;
  final String? vaNumber;
  final String? expiryTime;
  final String? billKey;
  final String? billerCode;
  final int grandTotal;

  const PaymentPendingPage({
    super.key,
    required this.paymentId,
    required this.paymentType,
    this.bank,
    this.vaNumber,
    this.expiryTime,
    this.billKey,
    this.billerCode,
    required this.grandTotal,
  });

  @override
  ConsumerState<PaymentPendingPage> createState() => _PaymentPendingPageState();
}

class _PaymentPendingPageState extends ConsumerState<PaymentPendingPage> {
  static const _teal = Color(0xFF00BECF);
  Timer? _pollingTimer;
  Timer? _countdownTimer;
  Duration _remaining = Duration.zero;
  bool _isExpired = false;
  bool _isCheckingStatus = false;

  @override
  void initState() {
    super.initState();
    _parseExpiry();
    _startCountdown();
    _startPolling();
  }

  @override
  void dispose() {
    _pollingTimer?.cancel();
    _countdownTimer?.cancel();
    super.dispose();
  }

  void _parseExpiry() {
    if (widget.expiryTime == null) {
      // Default 24 hours
      _remaining = const Duration(hours: 24);
      return;
    }
    try {
      final expiry = DateTime.parse(widget.expiryTime!);
      _remaining = expiry.difference(DateTime.now());
      if (_remaining.isNegative) {
        _remaining = Duration.zero;
        _isExpired = true;
      }
    } catch (_) {
      _remaining = const Duration(hours: 24);
    }
  }

  void _startCountdown() {
    _countdownTimer = Timer.periodic(const Duration(seconds: 1), (_) {
      if (!mounted) return;
      setState(() {
        _remaining -= const Duration(seconds: 1);
        if (_remaining.isNegative || _remaining == Duration.zero) {
          _remaining = Duration.zero;
          _isExpired = true;
          _pollingTimer?.cancel();
          _countdownTimer?.cancel();
        }
      });
    });
  }

  void _startPolling() {
    _pollingTimer = Timer.periodic(const Duration(seconds: 5), (_) async {
      if (!mounted || _isExpired) return;
      await _checkStatus();
    });
  }

  Future<void> _checkStatus({bool manual = false}) async {
    if (_isCheckingStatus) return;
    setState(() => _isCheckingStatus = true);

    try {
      final service = ref.read(paymentServiceProvider);
      final result = await service.checkPaymentStatus(widget.paymentId);
      final data = result['data'] as Map<String, dynamic>?;
      final status = data?['status'] as String? ?? 'pending';

      if (!mounted) return;

      if (status == 'success') {
        _pollingTimer?.cancel();
        _countdownTimer?.cancel();
        Navigator.pop(context, {'status': 'success'});
        return;
      } else if (status == 'expired') {
        _pollingTimer?.cancel();
        _countdownTimer?.cancel();
        setState(() {
          _isExpired = true;
          _isCheckingStatus = false;
        });
        return;
      } else if (status == 'failed') {
        _pollingTimer?.cancel();
        _countdownTimer?.cancel();
        Navigator.pop(context, {'status': 'failed'});
        return;
      }

      // Show debug info on manual check when still pending
      if (manual && mounted) {
        final debug = data?['_debug'] as Map<String, dynamic>?;
        final midtransStatus = debug?['midtrans_transaction_status'] as String?;
        final midtransError = debug?['midtrans_error'] as String?;

        String message = 'Status masih pending.';
        if (midtransError != null) {
          message += '\nMidtrans: $midtransError';
        } else if (midtransStatus != null) {
          message += '\nMidtrans status: $midtransStatus';
        }

        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(message),
            backgroundColor: const Color(0xFFF59E0B),
            duration: const Duration(seconds: 4),
          ),
        );
      }
    } catch (e) {
      if (manual && mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('Gagal cek status: $e'),
            backgroundColor: Colors.red,
          ),
        );
      }
    } finally {
      if (mounted && _isCheckingStatus) {
        setState(() => _isCheckingStatus = false);
      }
    }
  }

  String _formatCountdown() {
    if (_isExpired) return '00:00:00';
    final hours = _remaining.inHours.toString().padLeft(2, '0');
    final minutes = (_remaining.inMinutes % 60).toString().padLeft(2, '0');
    final seconds = (_remaining.inSeconds % 60).toString().padLeft(2, '0');
    return '$hours:$minutes:$seconds';
  }

  String _formatPrice(int price) {
    final formatter = NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return formatter.format(price);
  }

  String _bankDisplayName(String? bank) {
    switch (bank) {
      case 'bca':
        return 'Bank BCA';
      case 'bni':
        return 'Bank BNI';
      case 'bri':
        return 'Bank BRI';
      case 'mandiri':
        return 'Bank Mandiri';
      case 'permata':
        return 'Bank Permata';
      default:
        return 'Bank Transfer';
    }
  }

  void _copyToClipboard(String text) {
    Clipboard.setData(ClipboardData(text: text));
    if (mounted) {
      SnackbarUtils.showSuccess(context, 'Nomor berhasil disalin');
    }
  }

  @override
  Widget build(BuildContext context) {
    return PopScope(
      canPop: true,
      onPopInvokedWithResult: (didPop, _) {
        if (!didPop) Navigator.pop(context, {'status': 'pending'});
      },
      child: Scaffold(
        backgroundColor: Colors.grey[50],
        appBar: AppBar(
          title: const Text('Menunggu Pembayaran'),
          backgroundColor: Colors.white,
          foregroundColor: const Color(0xFF1A1A2E),
          elevation: 0,
          surfaceTintColor: Colors.white,
          leading: IconButton(
            icon: const Icon(Icons.arrow_back),
            onPressed: () => Navigator.pop(context, {'status': 'pending'}),
          ),
        ),
        body: SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            children: [
              // Status header
              _buildStatusHeader(),
              const SizedBox(height: 16),

              if (_isExpired) ...[
                _buildExpiredCard(),
              ] else ...[
                // Payment details
                _buildBankTransferSection(),

                const SizedBox(height: 16),

                // Total amount
                _buildAmountCard(),

                const SizedBox(height: 16),

                // Countdown
                _buildCountdownCard(),

                const SizedBox(height: 16),

                // Payment instructions
                _buildInstructions(),

                const SizedBox(height: 16),

                // Check status button
                _buildCheckStatusButton(),
              ],

              const SizedBox(height: 40),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildStatusHeader() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(vertical: 24),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        children: [
          Icon(
            _isExpired ? Icons.timer_off_rounded : Icons.access_time_rounded,
            size: 48,
            color: _isExpired ? Colors.red : const Color(0xFFF59E0B),
          ),
          const SizedBox(height: 12),
          Text(
            _isExpired
                ? 'Pembayaran Kadaluarsa'
                : 'Menunggu Pembayaran',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: _isExpired ? Colors.red : const Color(0xFF1A1A2E),
            ),
          ),
          if (_isExpired)
            const Padding(
              padding: EdgeInsets.only(top: 8),
              child: Text(
                'Silakan buat pesanan baru',
                style: TextStyle(fontSize: 14, color: Colors.grey),
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildExpiredCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: Colors.red.withValues(alpha: 0.3)),
      ),
      child: Column(
        children: [
          const Icon(Icons.cancel_outlined, size: 56, color: Colors.red),
          const SizedBox(height: 12),
          const Text(
            'Waktu pembayaran telah habis',
            style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600),
          ),
          const SizedBox(height: 8),
          const Text(
            'Silakan kembali dan lakukan pemesanan ulang.',
            style: TextStyle(fontSize: 13, color: Colors.grey),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 20),
          SizedBox(
            width: double.infinity,
            height: 48,
            child: ElevatedButton(
              onPressed: () => Navigator.pop(context, {'status': 'expired'}),
              style: ElevatedButton.styleFrom(
                backgroundColor: _teal,
                foregroundColor: Colors.white,
                shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                elevation: 0,
              ),
              child: const Text('Kembali', style: TextStyle(fontWeight: FontWeight.w600)),
            ),
          ),
        ],
      ),
    );
  }

  // ─── Bank Transfer Section ───

  Widget _buildBankTransferSection() {
    return Column(
      children: [
        // Bank name card
        Container(
          width: double.infinity,
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.circular(14),
          ),
          child: Row(
            children: [
              Container(
                width: 44,
                height: 44,
                decoration: BoxDecoration(
                  color: _teal.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: const Icon(Icons.account_balance, color: _teal, size: 22),
              ),
              const SizedBox(width: 12),
              Text(
                _bankDisplayName(widget.bank),
                style: const TextStyle(
                  fontSize: 16,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF1A1A2E),
                ),
              ),
            ],
          ),
        ),

        const SizedBox(height: 12),

        // VA Number / Bill Key card
        if (widget.bank == 'mandiri') ...[
          _buildCopyCard('Biller Code', widget.billerCode ?? '-'),
          const SizedBox(height: 12),
          _buildCopyCard('Bill Key', widget.billKey ?? '-'),
        ] else ...[
          _buildCopyCard('Nomor Virtual Account', widget.vaNumber ?? '-'),
        ],
      ],
    );
  }

  Widget _buildCopyCard(String label, String value) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: TextStyle(fontSize: 12, color: Colors.grey[600]),
          ),
          const SizedBox(height: 8),
          Row(
            children: [
              Expanded(
                child: Text(
                  value,
                  style: const TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.bold,
                    color: Color(0xFF1A1A2E),
                    letterSpacing: 1.5,
                  ),
                ),
              ),
              const SizedBox(width: 8),
              OutlinedButton.icon(
                onPressed: value != '-' ? () => _copyToClipboard(value) : null,
                icon: const Icon(Icons.copy, size: 16),
                label: const Text('Salin'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: _teal,
                  side: const BorderSide(color: _teal),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  // ─── Shared Cards ───

  Widget _buildAmountCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            'Total Bayar',
            style: TextStyle(fontSize: 14, color: Colors.grey[600]),
          ),
          Text(
            _formatPrice(widget.grandTotal),
            style: const TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.bold,
              color: _teal,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCountdownCard() {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            'Batas Waktu',
            style: TextStyle(fontSize: 14, color: Colors.grey[600]),
          ),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
            decoration: BoxDecoration(
              color: _isExpired
                  ? Colors.red.withValues(alpha: 0.1)
                  : const Color(0xFFF59E0B).withValues(alpha: 0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              _formatCountdown(),
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                fontFamily: 'monospace',
                color: _isExpired ? Colors.red : const Color(0xFFF59E0B),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildInstructions() {
    final instructions = _getInstructions();
    if (instructions.isEmpty) return const SizedBox.shrink();

    return Container(
      width: double.infinity,
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
      ),
      child: ExpansionTile(
        title: const Text(
          'Cara Pembayaran',
          style: TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: Color(0xFF1A1A2E)),
        ),
        tilePadding: const EdgeInsets.symmetric(horizontal: 16),
        childrenPadding: const EdgeInsets.fromLTRB(16, 0, 16, 16),
        shape: const Border(),
        children: instructions.entries.map((entry) {
          return Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SizedBox(height: 8),
              Text(
                entry.key,
                style: const TextStyle(
                  fontSize: 14,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFF1A1A2E),
                ),
              ),
              const SizedBox(height: 8),
              ...entry.value.asMap().entries.map((step) {
                return Padding(
                  padding: const EdgeInsets.only(bottom: 6),
                  child: Row(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      SizedBox(
                        width: 24,
                        child: Text(
                          '${step.key + 1}.',
                          style: TextStyle(fontSize: 13, color: Colors.grey[700]),
                        ),
                      ),
                      Expanded(
                        child: Text(
                          step.value,
                          style: TextStyle(fontSize: 13, color: Colors.grey[700]),
                        ),
                      ),
                    ],
                  ),
                );
              }),
            ],
          );
        }).toList(),
      ),
    );
  }

  Map<String, List<String>> _getInstructions() {
    switch (widget.bank) {
      case 'bca':
        return {
          'm-BCA / BCA Mobile': [
            'Login ke aplikasi BCA Mobile',
            'Pilih m-Transfer > BCA Virtual Account',
            'Masukkan nomor Virtual Account',
            'Periksa detail transaksi, lalu ketuk Lanjut',
            'Masukkan PIN untuk konfirmasi',
          ],
          'ATM BCA': [
            'Masukkan kartu ATM dan PIN',
            'Pilih Transaksi Lainnya > Transfer > ke BCA Virtual Account',
            'Masukkan nomor Virtual Account',
            'Periksa detail, lalu tekan Ya',
          ],
        };
      case 'bni':
        return {
          'BNI Mobile Banking': [
            'Login ke BNI Mobile Banking',
            'Pilih Transfer > Virtual Account Billing',
            'Masukkan nomor Virtual Account',
            'Konfirmasi detail dan masukkan password transaksi',
          ],
          'ATM BNI': [
            'Masukkan kartu ATM dan PIN',
            'Pilih Menu Lainnya > Transfer > ke Rekening BNI',
            'Masukkan nomor Virtual Account',
            'Periksa detail, lalu tekan Ya',
          ],
        };
      case 'bri':
        return {
          'BRImo': [
            'Login ke aplikasi BRImo',
            'Pilih BRIVA',
            'Masukkan nomor Virtual Account',
            'Konfirmasi detail dan masukkan PIN',
          ],
          'ATM BRI': [
            'Masukkan kartu ATM dan PIN',
            'Pilih Transaksi Lainnya > Pembayaran > Lainnya > BRIVA',
            'Masukkan nomor Virtual Account',
            'Periksa detail, lalu tekan Ya',
          ],
        };
      case 'mandiri':
        return {
          'Livin\' by Mandiri': [
            'Login ke Livin\' by Mandiri',
            'Pilih Bayar > Multipayment',
            'Masukkan Biller Code dan Bill Key',
            'Konfirmasi detail dan masukkan PIN',
          ],
          'ATM Mandiri': [
            'Masukkan kartu ATM dan PIN',
            'Pilih Bayar/Beli > Multipayment',
            'Masukkan Biller Code: ${widget.billerCode ?? ""}',
            'Masukkan Bill Key: ${widget.billKey ?? ""}',
            'Periksa detail, lalu tekan Ya',
          ],
        };
      case 'permata':
        return {
          'PermataMobile X': [
            'Login ke PermataMobile X',
            'Pilih Pembayaran > Virtual Account',
            'Masukkan nomor Virtual Account',
            'Konfirmasi detail dan masukkan PIN',
          ],
          'ATM Permata': [
            'Masukkan kartu ATM dan PIN',
            'Pilih Transaksi Lainnya > Pembayaran > Virtual Account',
            'Masukkan nomor Virtual Account',
            'Periksa detail, lalu tekan Ya',
          ],
        };
      default:
        return {};
    }
  }

  Widget _buildCheckStatusButton() {
    return SizedBox(
      width: double.infinity,
      height: 50,
      child: ElevatedButton.icon(
        onPressed: _isCheckingStatus ? null : () => _checkStatus(manual: true),
        icon: _isCheckingStatus
            ? const SizedBox(
                width: 18,
                height: 18,
                child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
              )
            : const Icon(Icons.refresh),
        label: Text(
          _isCheckingStatus ? 'Mengecek...' : 'Cek Status Pembayaran',
          style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600),
        ),
        style: ElevatedButton.styleFrom(
          backgroundColor: _teal,
          foregroundColor: Colors.white,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          elevation: 0,
        ),
      ),
    );
  }
}
