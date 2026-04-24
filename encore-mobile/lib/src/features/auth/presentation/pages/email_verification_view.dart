import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/notifications/fcm_service.dart';
import '../../../../core/storage/token_storage.dart';
import '../../data/services/auth_service.dart';
import '../providers/auth_provider.dart';

class EmailVerificationView extends ConsumerStatefulWidget {
  final String email;

  const EmailVerificationView({super.key, required this.email});

  @override
  ConsumerState<EmailVerificationView> createState() => _EmailVerificationViewState();
}

class _EmailVerificationViewState extends ConsumerState<EmailVerificationView> {
  final _codeController = TextEditingController();
  bool _isLoading = false;
  bool _isResending = false;
  String? _codeError;
  int _resendCountdown = 60;
  Timer? _timer;

  static const _accent = Color(0xFF00BECF);

  @override
  void initState() {
    super.initState();
    _startCountdown();
  }

  @override
  void dispose() {
    _codeController.dispose();
    _timer?.cancel();
    super.dispose();
  }

  void _startCountdown() {
    _resendCountdown = 60;
    _timer?.cancel();
    _timer = Timer.periodic(const Duration(seconds: 1), (timer) {
      if (!mounted) {
        timer.cancel();
        return;
      }
      setState(() {
        if (_resendCountdown > 0) {
          _resendCountdown--;
        } else {
          timer.cancel();
        }
      });
    });
  }

  Future<void> _handleVerify() async {
    setState(() => _codeError = null);

    final code = _codeController.text.trim();
    if (code.isEmpty) {
      setState(() => _codeError = 'Kode verifikasi wajib diisi');
      return;
    }
    if (code.length != 6) {
      setState(() => _codeError = 'Kode harus 6 digit');
      return;
    }

    setState(() => _isLoading = true);

    try {
      final authService = ref.read(authServiceProvider);
      final authResponse = await authService.verifyEmail(
        email: widget.email,
        code: code,
      );

      if (authResponse.token != null && authResponse.user != null) {
        final tokenStorage = ref.read(tokenStorageProvider);
        await tokenStorage.saveToken(authResponse.token!);
        await tokenStorage.saveUser(authResponse.user!.toJson());

        ref.read(authProvider.notifier).setAuthenticated(
          authResponse.token!,
          authResponse.user!,
        );

        if (mounted) {
          FcmService.initialize(ref).catchError((_) {});
          context.go('/home');
        }
      }
    } catch (e) {
      if (mounted) {
        String errorMessage = 'Verifikasi gagal';
        final eStr = e.toString();
        if (eStr.contains('Kode verifikasi salah')) {
          errorMessage = 'Kode verifikasi salah';
        } else if (eStr.contains('expired') || eStr.contains('Expired')) {
          errorMessage = 'Kode sudah expired. Silakan kirim ulang.';
        } else if (eStr.contains('ApiException:')) {
          errorMessage = eStr.split('ApiException: ').last;
          if (errorMessage.contains(' (Status:')) {
            errorMessage = errorMessage.split(' (Status:')[0];
          }
        }
        setState(() => _codeError = errorMessage);
      }
    } finally {
      if (mounted) setState(() => _isLoading = false);
    }
  }

  Future<void> _handleResend() async {
    if (_resendCountdown > 0) return;

    setState(() => _isResending = true);

    try {
      final authService = ref.read(authServiceProvider);
      await authService.resendVerificationCode(email: widget.email);

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: const Row(
              children: [
                Icon(Icons.check_circle, color: Colors.white),
                SizedBox(width: 12),
                Expanded(child: Text('Kode verifikasi telah dikirim ulang')),
              ],
            ),
            backgroundColor: Colors.green,
            behavior: SnackBarBehavior.floating,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
          ),
        );
        _startCountdown();
      }
    } catch (e) {
      if (mounted) {
        String errorMessage = 'Gagal mengirim ulang kode';
        if (e.toString().contains('429')) {
          errorMessage = 'Mohon tunggu sebelum mengirim ulang';
        }
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                const Icon(Icons.error, color: Colors.white),
                const SizedBox(width: 12),
                Expanded(child: Text(errorMessage)),
              ],
            ),
            backgroundColor: Colors.red,
            behavior: SnackBarBehavior.floating,
            shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
          ),
        );
      }
    } finally {
      if (mounted) setState(() => _isResending = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      body: Stack(
        clipBehavior: Clip.none,
        children: [
          Positioned(top: -80, right: -50, child: _decorCircle(180, 0.07)),
          Positioned(bottom: -60, left: -40, child: _decorCircle(160, 0.05)),
          SafeArea(
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(24.0),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  Align(
                    alignment: Alignment.centerLeft,
                    child: GestureDetector(
                      onTap: () {
                        if (context.canPop()) {
                          context.pop();
                        } else {
                          context.go('/');
                        }
                      },
                      child: const Icon(Icons.arrow_back, color: Color(0xFF1F2937)),
                    ),
                  ),
                  const SizedBox(height: 20),

                  Center(
                    child: Image.asset(
                      'assets/images/logo-app.png',
                      width: 220,
                      height: 90,
                      fit: BoxFit.contain,
                    ),
                  ),

                  const SizedBox(height: 36),

                  const Text(
                    'Verifikasi\nEmail',
                    style: TextStyle(
                      fontSize: 28,
                      fontWeight: FontWeight.w700,
                      color: Color(0xFF1F2937),
                      height: 1.2,
                      fontFamily: 'Poppins',
                    ),
                  ),
                  const SizedBox(height: 16),

                  Container(
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: _accent.withValues(alpha: 0.08),
                      borderRadius: BorderRadius.circular(14),
                      border: Border.all(
                        color: _accent.withValues(alpha: 0.25),
                      ),
                    ),
                    child: Row(
                      children: [
                        Icon(
                          Icons.mail_outline,
                          color: _accent.withValues(alpha: 0.8),
                          size: 24,
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: RichText(
                            text: TextSpan(
                              style: const TextStyle(
                                fontSize: 14,
                                color: Color(0xFF4B5563),
                                height: 1.4,
                                fontFamily: 'Poppins',
                              ),
                              children: [
                                const TextSpan(text: 'Kode verifikasi telah dikirim ke '),
                                TextSpan(
                                  text: widget.email,
                                  style: const TextStyle(fontWeight: FontWeight.w600),
                                ),
                                const TextSpan(text: '. Masukkan kode 6 digit untuk melanjutkan.'),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 32),

                  TextField(
                    controller: _codeController,
                    keyboardType: TextInputType.number,
                    textAlign: TextAlign.center,
                    maxLength: 6,
                    style: const TextStyle(
                      fontSize: 24,
                      fontWeight: FontWeight.w700,
                      letterSpacing: 8,
                      fontFamily: 'Poppins',
                    ),
                    decoration: InputDecoration(
                      hintText: '000000',
                      hintStyle: TextStyle(
                        color: Colors.grey.shade300,
                        fontSize: 24,
                        fontWeight: FontWeight.w700,
                        letterSpacing: 8,
                      ),
                      counterText: '',
                      errorText: _codeError,
                      errorStyle: const TextStyle(fontFamily: 'Poppins', fontSize: 13),
                      filled: true,
                      fillColor: const Color(0xFFF3F4F6),
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(14),
                        borderSide: BorderSide.none,
                      ),
                      focusedBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(14),
                        borderSide: const BorderSide(color: _accent, width: 1.5),
                      ),
                      errorBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(14),
                        borderSide: const BorderSide(color: Colors.red, width: 1.5),
                      ),
                      focusedErrorBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(14),
                        borderSide: const BorderSide(color: Colors.red, width: 1.5),
                      ),
                      contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 18),
                    ),
                    onChanged: (_) {
                      if (_codeError != null) setState(() => _codeError = null);
                    },
                  ),

                  const SizedBox(height: 24),

                  SizedBox(
                    height: 52,
                    child: ElevatedButton(
                      onPressed: _isLoading ? null : _handleVerify,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _accent,
                        foregroundColor: Colors.white,
                        shape: RoundedRectangleBorder(
                          borderRadius: BorderRadius.circular(14),
                        ),
                        elevation: 0,
                      ),
                      child: _isLoading
                          ? const SizedBox(
                              width: 22,
                              height: 22,
                              child: CircularProgressIndicator(
                                color: Colors.white,
                                strokeWidth: 2.5,
                              ),
                            )
                          : const Text(
                              'Verifikasi',
                              style: TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.w600,
                                fontFamily: 'Poppins',
                              ),
                            ),
                    ),
                  ),

                  const SizedBox(height: 24),

                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Text(
                        'Tidak menerima kode? ',
                        style: TextStyle(color: Color(0xFF9CA3AF), fontSize: 14, fontFamily: 'Poppins'),
                      ),
                      GestureDetector(
                        onTap: _resendCountdown > 0 || _isResending ? null : _handleResend,
                        child: Text(
                          _isResending
                              ? 'Mengirim...'
                              : _resendCountdown > 0
                                  ? 'Kirim Ulang (${_resendCountdown}s)'
                                  : 'Kirim Ulang',
                          style: TextStyle(
                            color: _resendCountdown > 0 ? const Color(0xFF9CA3AF) : _accent,
                            fontSize: 14,
                            fontWeight: FontWeight.w600,
                            fontFamily: 'Poppins',
                          ),
                        ),
                      ),
                    ],
                  ),

                  const SizedBox(height: 20),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _decorCircle(double size, double opacity) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        shape: BoxShape.circle,
        color: _accent.withValues(alpha: opacity),
      ),
    );
  }
}
