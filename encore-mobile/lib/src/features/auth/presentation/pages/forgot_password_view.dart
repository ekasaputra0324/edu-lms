import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../widgets/auth_textfield_widget.dart';
import '../widgets/auth_textfield_password_widget.dart';
import '../widgets/auth_button.dart';
import '../providers/forgot_password_provider.dart';

class ForgotPasswordView extends ConsumerStatefulWidget {
  final String? email;

  const ForgotPasswordView({super.key, this.email});

  @override
  ConsumerState<ForgotPasswordView> createState() =>
      _ForgotPasswordViewState();
}

class _ForgotPasswordViewState extends ConsumerState<ForgotPasswordView> {
  final _formKey = GlobalKey<FormState>();
  final _tokenController = TextEditingController();
  final _newPasswordController = TextEditingController();
  final _confirmPasswordController = TextEditingController();

  bool _isLoading = false;
  String? _tokenError;
  String? _newPasswordError;
  String? _confirmPasswordError;

  static const _accent = Color(0xFF00BECF);

  @override
  void dispose() {
    _tokenController.dispose();
    _newPasswordController.dispose();
    _confirmPasswordController.dispose();
    super.dispose();
  }

  void _clearFieldError(String field) {
    setState(() {
      if (field == 'token') {
        _tokenError = null;
      } else if (field == 'newPassword') {
        _newPasswordError = null;
      } else if (field == 'confirmPassword') {
        _confirmPasswordError = null;
      }
    });
  }

  void _clearAllErrors() {
    setState(() {
      _tokenError = null;
      _newPasswordError = null;
      _confirmPasswordError = null;
    });
  }

  bool _validateForm() {
    _clearAllErrors();
    bool isValid = true;

    if (_tokenController.text.trim().isEmpty) {
      setState(() {
        _tokenError = 'Kode reset wajib diisi';
      });
      isValid = false;
    }

    if (_newPasswordController.text.isEmpty) {
      setState(() {
        _newPasswordError = 'Kata sandi baru wajib diisi';
      });
      isValid = false;
    } else if (_newPasswordController.text.length < 6) {
      setState(() {
        _newPasswordError = 'Kata sandi minimal 6 karakter';
      });
      isValid = false;
    }

    if (_confirmPasswordController.text.isEmpty) {
      setState(() {
        _confirmPasswordError = 'Konfirmasi kata sandi wajib diisi';
      });
      isValid = false;
    } else if (_confirmPasswordController.text != _newPasswordController.text) {
      setState(() {
        _confirmPasswordError = 'Kata sandi tidak cocok';
      });
      isValid = false;
    }

    return isValid;
  }

  Future<void> _handleSubmit() async {
    if (!_validateForm()) {
      return;
    }

    if (widget.email == null || widget.email!.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(
          content: Row(
            children: [
              Icon(Icons.error, color: Colors.white),
              SizedBox(width: 12),
              Expanded(
                child: Text('Email tidak ditemukan. Silakan mulai dari awal.'),
              ),
            ],
          ),
          backgroundColor: Colors.red,
          behavior: SnackBarBehavior.floating,
        ),
      );
      return;
    }

    setState(() {
      _isLoading = true;
    });

    try {
      final forgotPasswordService = ref.read(forgotPasswordServiceProvider);
      final response = await forgotPasswordService.resetPassword(
        email: widget.email!,
        token: _tokenController.text.trim(),
        newPassword: _newPasswordController.text,
        confirmPassword: _confirmPasswordController.text,
      );

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                const Icon(Icons.check_circle, color: Colors.white),
                const SizedBox(width: 12),
                Expanded(
                  child: Text(response.message),
                ),
              ],
            ),
            backgroundColor: Colors.green,
            behavior: SnackBarBehavior.floating,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
            duration: const Duration(seconds: 3),
          ),
        );

        await Future.delayed(const Duration(milliseconds: 500));
        if (mounted) {
          context.go('/login');
        }
      }
    } catch (e) {
      if (mounted) {
        String errorMessage = 'Gagal mengatur ulang kata sandi';

        if (e.toString().contains('400')) {
          errorMessage = 'Kode tidak valid atau sudah kedaluwarsa';
        } else if (e.toString().contains('404')) {
          errorMessage = 'Kode reset tidak ditemukan';
        } else if (e.toString().contains('422')) {
          errorMessage = 'Validasi kata sandi gagal';
        }

        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Row(
              children: [
                const Icon(Icons.error, color: Colors.white),
                const SizedBox(width: 12),
                Expanded(
                  child: Text(errorMessage),
                ),
              ],
            ),
            backgroundColor: Colors.red,
            behavior: SnackBarBehavior.floating,
            shape: RoundedRectangleBorder(
              borderRadius: BorderRadius.circular(10),
            ),
          ),
        );
      }
    } finally {
      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    }
  }

  void _navigateToLogin() {
    context.go('/login');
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
                      onTap: _navigateToLogin,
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

                  // Title Section
                  const Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Atur Ulang\nKata Sandi',
                        style: TextStyle(
                          fontSize: 28,
                          fontWeight: FontWeight.w700,
                          color: Color(0xFF1F2937),
                          height: 1.2,
                          fontFamily: 'Poppins',
                        ),
                      ),
                      SizedBox(height: 16),
                    ],
                  ),

                  // Info Card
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
                          Icons.info_outline,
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
                                const TextSpan(
                                  text: 'Kode reset telah dikirim ke ',
                                ),
                                TextSpan(
                                  text: widget.email ?? 'email Anda',
                                  style: const TextStyle(fontWeight: FontWeight.w600),
                                ),
                                const TextSpan(
                                  text: '. Silakan periksa email dan masukkan kode beserta kata sandi baru di bawah.',
                                ),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 32),

                  // Reset Password Form
                  Form(
                    key: _formKey,
                    child: Column(
                      children: [
                        AuthTextFieldWidget(
                          controller: _tokenController,
                          hintText: 'Kode Reset',
                          keyboardType: TextInputType.text,
                          errorText: _tokenError,
                          onChanged: (value) {
                            if (_tokenError != null) {
                              _clearFieldError('token');
                            }
                          },
                        ),

                        const SizedBox(height: 16),

                        AuthTextFieldPasswordWidget(
                          controller: _newPasswordController,
                          hintText: 'Kata Sandi Baru',
                          errorText: _newPasswordError,
                          onChanged: (value) {
                            if (_newPasswordError != null) {
                              _clearFieldError('newPassword');
                            }
                          },
                        ),

                        const SizedBox(height: 16),

                        AuthTextFieldPasswordWidget(
                          controller: _confirmPasswordController,
                          hintText: 'Konfirmasi Kata Sandi Baru',
                          errorText: _confirmPasswordError,
                          onChanged: (value) {
                            if (_confirmPasswordError != null) {
                              _clearFieldError('confirmPassword');
                            }
                          },
                        ),

                        const SizedBox(height: 24),

                        AuthButton(
                          text: 'Atur Ulang Kata Sandi',
                          onPressed: _handleSubmit,
                          isLoading: _isLoading,
                        ),
                      ],
                    ),
                  ),

                  const SizedBox(height: 32),

                  // Back to Login Link
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Text(
                        'Ingat kata sandi Anda? ',
                        style: TextStyle(
                          color: Color(0xFF9CA3AF),
                          fontSize: 14,
                          fontFamily: 'Poppins',
                        ),
                      ),
                      GestureDetector(
                        onTap: _navigateToLogin,
                        child: const Text(
                          'Masuk',
                          style: TextStyle(
                            color: _accent,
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
