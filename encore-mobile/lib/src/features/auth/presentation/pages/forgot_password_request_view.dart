import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../widgets/auth_textfield_widget.dart';
import '../widgets/auth_button.dart';
import '../providers/forgot_password_provider.dart';

class ForgotPasswordRequestView extends ConsumerStatefulWidget {
  const ForgotPasswordRequestView({super.key});

  @override
  ConsumerState<ForgotPasswordRequestView> createState() =>
      _ForgotPasswordRequestViewState();
}

class _ForgotPasswordRequestViewState
    extends ConsumerState<ForgotPasswordRequestView> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();

  bool _isLoading = false;
  String? _emailError;

  @override
  void dispose() {
    _emailController.dispose();
    super.dispose();
  }

  void _clearFieldError() {
    setState(() {
      _emailError = null;
    });
  }

  bool _validateForm() {
    _clearFieldError();
    bool isValid = true;

    final email = _emailController.text.trim();
    if (email.isEmpty) {
      setState(() {
        _emailError = 'Email wajib diisi';
      });
      isValid = false;
    } else if (!email.contains('@')) {
      setState(() {
        _emailError = 'Masukkan email yang valid';
      });
      isValid = false;
    }

    return isValid;
  }

  Future<void> _handleSubmit() async {
    if (!_validateForm()) {
      return;
    }

    setState(() {
      _isLoading = true;
    });

    try {
      final forgotPasswordService = ref.read(forgotPasswordServiceProvider);
      final response = await forgotPasswordService.requestResetCode(
        email: _emailController.text.trim(),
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
            duration: const Duration(seconds: 4),
          ),
        );

        await Future.delayed(const Duration(milliseconds: 500));
        if (mounted) {
          context.push('/forgot-password/reset',
              extra: _emailController.text.trim());
        }
      }
    } catch (e) {
      if (mounted) {
        String errorMessage = 'Gagal mengirim kode reset';

        if (e.toString().contains('404')) {
          errorMessage = 'Email tidak ditemukan';
        } else if (e.toString().contains('429')) {
          errorMessage = 'Terlalu banyak permintaan. Coba lagi nanti';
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

  static const _accent = Color(0xFF00BECF);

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

              const Text(
                'Lupa Kata\nSandi?',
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
                      Icons.info_outline,
                      color: _accent.withValues(alpha: 0.8),
                      size: 24,
                    ),
                    const SizedBox(width: 12),
                    const Expanded(
                      child: Text(
                        'Masukkan alamat email Anda dan kami akan mengirimkan kode verifikasi untuk mengatur ulang kata sandi.',
                        style: TextStyle(
                          fontSize: 14,
                          color: Color(0xFF4B5563),
                          height: 1.4,
                          fontFamily: 'Poppins',
                        ),
                      ),
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 32),

              Form(
                key: _formKey,
                child: Column(
                  children: [
                    AuthTextFieldWidget(
                      controller: _emailController,
                      hintText: 'Email',
                      keyboardType: TextInputType.emailAddress,
                      errorText: _emailError,
                      onChanged: (value) {
                        if (_emailError != null) {
                          _clearFieldError();
                        }
                      },
                    ),

                    const SizedBox(height: 24),

                    AuthButton(
                      text: 'Kirim Kode Reset',
                      onPressed: _handleSubmit,
                      isLoading: _isLoading,
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 32),

              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Text(
                    'Ingat kata sandi Anda? ',
                    style: TextStyle(color: Color(0xFF9CA3AF), fontSize: 14, fontFamily: 'Poppins'),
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
