import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:url_launcher/url_launcher.dart';
import '../providers/payment_provider.dart';

/// Opens Midtrans payment in-app browser.
/// After payment, Midtrans redirects to edugaeni://payment/finish
/// which triggers the app to auto-check status and navigate back.
class SnapPaymentPage extends ConsumerStatefulWidget {
  final String redirectUrl;
  final String paymentId;
  final String? snapToken;
  final String? clientKey;

  const SnapPaymentPage({
    super.key,
    required this.redirectUrl,
    required this.paymentId,
    this.snapToken,
    this.clientKey,
  });

  @override
  ConsumerState<SnapPaymentPage> createState() => _SnapPaymentPageState();
}

class _SnapPaymentPageState extends ConsumerState<SnapPaymentPage>
    with WidgetsBindingObserver {
  bool _launched = false;
  bool _polling = false;
  bool _resultHandled = false;
  String _statusText = 'Membuka halaman pembayaran...';
  static const _teal = Color(0xFF00BECF);

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    _launchPayment();
  }

  @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    // App resumed = user came back from browser (deep link or manual)
    if (state == AppLifecycleState.resumed && _launched && !_resultHandled) {
      // Small delay to let in-app browser close
      Future.delayed(const Duration(milliseconds: 500), () {
        if (mounted && !_resultHandled) _pollStatus();
      });
    }
  }

  Future<void> _launchPayment() async {
    final uri = Uri.parse(widget.redirectUrl);
    try {
      await launchUrl(uri, mode: LaunchMode.inAppBrowserView);
      _launched = true;
      if (mounted) {
        setState(() => _statusText = 'Menunggu Anda menyelesaikan pembayaran...');
      }
    } catch (_) {
      // Fallback to external browser
      try {
        await launchUrl(uri, mode: LaunchMode.externalApplication);
        _launched = true;
        if (mounted) {
          setState(() => _statusText = 'Menunggu Anda menyelesaikan pembayaran...');
        }
      } catch (_) {
        if (mounted) {
          setState(() => _statusText = 'Gagal membuka halaman pembayaran');
        }
      }
    }
  }

  Future<void> _pollStatus() async {
    if (_polling || _resultHandled) return;
    _polling = true;
    if (mounted) setState(() => _statusText = 'Memeriksa status pembayaran...');

    final notifier = ref.read(paymentProvider.notifier);
    final status = await notifier.checkPaymentStatus(widget.paymentId);

    if (!mounted) return;
    _polling = false;

    if (status == 'success') {
      _resultHandled = true;
      try { await closeInAppWebView(); } catch (_) {}
      if (mounted) Navigator.pop(context, {'status': 'settlement'});
    } else if (status == 'failed') {
      _resultHandled = true;
      if (mounted) Navigator.pop(context, {'status': 'error'});
    } else if (status == 'expired') {
      _resultHandled = true;
      if (mounted) Navigator.pop(context, {'status': 'expire'});
    } else {
      setState(() =>
          _statusText = 'Pembayaran belum selesai.\nSilakan selesaikan pembayaran atau cek ulang.');
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.grey[50],
      appBar: AppBar(
        title: const Text('Pembayaran'),
        backgroundColor: Colors.white,
        foregroundColor: const Color(0xFF1A1A2E),
        elevation: 0,
        surfaceTintColor: Colors.white,
        leading: IconButton(
          icon: const Icon(Icons.close),
          onPressed: () => Navigator.pop(context, {'status': 'closed'}),
        ),
      ),
      body: Center(
        child: Padding(
          padding: const EdgeInsets.all(32),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Container(
                width: 80,
                height: 80,
                decoration: BoxDecoration(
                  color: _teal.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Icon(
                  _launched ? Icons.payment : Icons.hourglass_top,
                  size: 40,
                  color: _teal,
                ),
              ),
              const SizedBox(height: 24),
              Text(
                _statusText,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 16,
                  color: Color(0xFF1A1A2E),
                  height: 1.5,
                  fontFamily: 'Poppins',
                ),
              ),
              const SizedBox(height: 32),
              if (_launched) ...[
                SizedBox(
                  width: double.infinity,
                  height: 50,
                  child: ElevatedButton.icon(
                    onPressed: _polling ? null : _pollStatus,
                    icon: _polling
                        ? const SizedBox(
                            width: 18,
                            height: 18,
                            child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                          )
                        : const Icon(Icons.refresh),
                    label: Text(
                      _polling ? 'Memeriksa...' : 'Cek Status Pembayaran',
                      style: const TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600),
                    ),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: _teal,
                      foregroundColor: Colors.white,
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                      elevation: 0,
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                SizedBox(
                  width: double.infinity,
                  height: 50,
                  child: OutlinedButton.icon(
                    onPressed: _launchPayment,
                    icon: const Icon(Icons.open_in_new),
                    label: const Text(
                      'Buka Halaman Pembayaran',
                      style: TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600),
                    ),
                    style: OutlinedButton.styleFrom(
                      foregroundColor: _teal,
                      side: const BorderSide(color: _teal),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                  ),
                ),
              ],
            ],
          ),
        ),
      ),
    );
  }
}
