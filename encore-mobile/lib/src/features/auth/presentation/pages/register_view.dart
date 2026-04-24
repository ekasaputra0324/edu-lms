import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/notifications/fcm_service.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../data/services/auth_service.dart';
import '../../data/models/auth_request.dart';
import '../providers/login_provider.dart';
import '../providers/register_provider.dart';
import '../widgets/auth_textfield_widget.dart';
import '../widgets/auth_textfield_password_widget.dart';
import '../widgets/auth_button.dart';
import '../widgets/google_sign_in_button.dart';

class RegisterView extends ConsumerStatefulWidget {
  const RegisterView({super.key});

  @override
  ConsumerState<RegisterView> createState() => _RegisterViewState();
}

class _RegisterViewState extends ConsumerState<RegisterView> {
  final _formKey = GlobalKey<FormState>();
  final _nameController = TextEditingController();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  final _confirmPasswordController = TextEditingController();
  final _phoneController = TextEditingController();
  final _addressController = TextEditingController();

  static const _accent = Color(0xFF00BECF);
  bool _isGoogleLoading = false;

  @override
  void dispose() {
    _nameController.dispose();
    _emailController.dispose();
    _passwordController.dispose();
    _confirmPasswordController.dispose();
    _phoneController.dispose();
    _addressController.dispose();
    super.dispose();
  }

  void _handleGoogleSignIn() async {
    setState(() => _isGoogleLoading = true);

    try {
      final result = await ref.read(loginProvider.notifier).loginWithGoogle();

      if (!mounted) return;

      switch (result) {
        case LoginResult.successHome:
          FcmService.initialize(ref).catchError((_) {});
          context.go('/home');
          break;
        case LoginResult.needsVerification:
          final email = ref.read(loginProvider).verificationEmail ?? '';
          context.push('/verify-email', extra: email);
          break;
        case LoginResult.validationError:
        case LoginResult.error:
          final loginState = ref.read(loginProvider);
          if (loginState.error != null) {
            SnackbarUtils.showError(context, loginState.error!);
          }
          break;
      }
    } finally {
      if (mounted) setState(() => _isGoogleLoading = false);
    }
  }

  Future<void> _handleRegister() async {
    final notifier = ref.read(registerProvider.notifier);
    notifier.clearError();

    // Validate
    final nameErr = notifier.validateName(_nameController.text);
    final emailErr = notifier.validateEmail(_emailController.text);
    final passErr = notifier.validatePassword(_passwordController.text);
    final confirmErr = notifier.validateConfirmPassword(
      _passwordController.text,
      _confirmPasswordController.text,
    );

    if (nameErr != null || emailErr != null || passErr != null || confirmErr != null) {
      notifier.setError(nameErr ?? emailErr ?? passErr ?? confirmErr ?? 'Validasi gagal');
      return;
    }

    notifier.setLoading(true);

    try {
      final authService = ref.read(authServiceProvider);
      final request = RegisterRequest(
        name: _nameController.text.trim(),
        email: _emailController.text.trim(),
        password: _passwordController.text,
        passwordConfirmation: _confirmPasswordController.text,
        numberPhone: _phoneController.text.trim().isNotEmpty ? _phoneController.text.trim() : null,
        address: _addressController.text.trim().isNotEmpty ? _addressController.text.trim() : null,
      );

      await authService.register(request);

      if (mounted) {
        context.push('/verify-email', extra: _emailController.text.trim());
      }
    } catch (e) {
      String errorMessage = e.toString();
      if (errorMessage.contains('ApiException:')) {
        errorMessage = errorMessage.split('ApiException: ').last;
        if (errorMessage.contains(' (Status:')) {
          errorMessage = errorMessage.split(' (Status:')[0];
        }
      }
      notifier.setError(errorMessage);
    } finally {
      notifier.setLoading(false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final registerState = ref.watch(registerProvider);

    return Scaffold(
      backgroundColor: Colors.white,
      body: Stack(
        clipBehavior: Clip.none,
        children: [
          Positioned(top: -80, right: -50, child: _decorCircle(180, 0.07)),
          Positioned(bottom: -60, left: -40, child: _decorCircle(160, 0.05)),
          SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(24),
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Align(
                  alignment: Alignment.centerLeft,
                  child: GestureDetector(
                    onTap: () => context.pop(),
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
                  'Buat Akun Baru',
                  style: TextStyle(
                    fontSize: 28,
                    fontWeight: FontWeight.w700,
                    color: Color(0xFF1F2937),
                    fontFamily: 'Poppins',
                  ),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Lengkapi data di bawah untuk mendaftar',
                  style: TextStyle(fontSize: 15, color: Color(0xFF9CA3AF), fontFamily: 'Poppins'),
                ),
                const SizedBox(height: 32),

                AuthTextFieldWidget(
                  controller: _nameController,
                  hintText: 'Nama Lengkap',
                  keyboardType: TextInputType.name,
                ),
                const SizedBox(height: 16),

                AuthTextFieldWidget(
                  controller: _emailController,
                  hintText: 'Email',
                  keyboardType: TextInputType.emailAddress,
                ),
                const SizedBox(height: 16),

                AuthTextFieldPasswordWidget(
                  controller: _passwordController,
                  hintText: 'Password',
                ),
                const SizedBox(height: 16),

                AuthTextFieldPasswordWidget(
                  controller: _confirmPasswordController,
                  hintText: 'Konfirmasi Password',
                ),
                const SizedBox(height: 16),

                AuthTextFieldWidget(
                  controller: _phoneController,
                  hintText: 'Nomor Telepon (opsional)',
                  keyboardType: TextInputType.phone,
                ),
                const SizedBox(height: 16),

                AuthTextFieldWidget(
                  controller: _addressController,
                  hintText: 'Alamat (opsional)',
                  keyboardType: TextInputType.streetAddress,
                ),
                const SizedBox(height: 8),

                if (registerState.error != null)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 16),
                    child: Text(
                      registerState.error!,
                      style: const TextStyle(color: Colors.red, fontSize: 13, fontFamily: 'Poppins'),
                    ),
                  ),

                const SizedBox(height: 16),

                AuthButton(
                  text: 'Daftar',
                  onPressed: _handleRegister,
                  isLoading: registerState.isLoading,
                ),

                const SizedBox(height: 24),

                Row(
                  children: [
                    Expanded(child: Divider(color: Colors.grey.shade300)),
                    const Padding(
                      padding: EdgeInsets.symmetric(horizontal: 16),
                      child: Text('atau', style: TextStyle(color: Color(0xFF9CA3AF), fontSize: 14, fontFamily: 'Poppins')),
                    ),
                    Expanded(child: Divider(color: Colors.grey.shade300)),
                  ],
                ),
                const SizedBox(height: 24),

                GoogleSignInButton(
                  text: 'Daftar dengan Google',
                  isLoading: _isGoogleLoading,
                  onPressed: _handleGoogleSignIn,
                ),

                const SizedBox(height: 24),

                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text('Sudah punya akun? ', style: TextStyle(color: Color(0xFF9CA3AF), fontSize: 14, fontFamily: 'Poppins')),
                    GestureDetector(
                      onTap: () => context.pop(),
                      child: const Text('Masuk', style: TextStyle(color: _accent, fontSize: 14, fontWeight: FontWeight.w600, fontFamily: 'Poppins')),
                    ),
                  ],
                ),
                const SizedBox(height: 20),
              ],
            ),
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
