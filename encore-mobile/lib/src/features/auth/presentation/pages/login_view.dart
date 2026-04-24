import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/notifications/fcm_service.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../providers/login_provider.dart';
import '../widgets/auth_textfield_widget.dart';
import '../widgets/auth_textfield_password_widget.dart';
import '../widgets/auth_button.dart';
import '../widgets/google_sign_in_button.dart';

class LoginView extends ConsumerStatefulWidget {
  const LoginView({super.key});

  @override
  ConsumerState<LoginView> createState() => _LoginViewState();
}

class _LoginViewState extends ConsumerState<LoginView> {
  final _formKey = GlobalKey<FormState>();
  final _emailController = TextEditingController();
  final _passwordController = TextEditingController();
  bool _rememberMe = true;
  bool _isInitializing = true;
  String? _emailError;
  String? _passwordError;

  static const _accent = Color(0xFF00BECF);

  @override
  void initState() {
    super.initState();
    _initializeAuth();
  }

  Future<void> _initializeAuth() async {
    try {
      final loginNotifier = ref.read(loginProvider.notifier);

      final credentials = await loginNotifier.loadSavedCredentials();
      if (credentials != null && mounted) {
        setState(() {
          _emailController.text = credentials['email'] ?? '';
          _passwordController.text = credentials['password'] ?? '';
          _rememberMe = true;
        });
      }

      final isAuthenticated = await loginNotifier
          .initializeAndCheckAuth()
          .timeout(const Duration(seconds: 10), onTimeout: () => false);

      if (isAuthenticated && mounted) {
        FcmService.initialize(ref).catchError((_) {});
        context.go('/home');
        return;
      }
    } catch (_) {}
    if (mounted) setState(() => _isInitializing = false);
  }

  @override
  void dispose() {
    _emailController.dispose();
    _passwordController.dispose();
    super.dispose();
  }

  void _handleGoogleSignIn() async {
    ref.read(loginProvider.notifier).clearError();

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
  }

  void _handleLogin() async {
    setState(() {
      _emailError = null;
      _passwordError = null;
    });
    ref.read(loginProvider.notifier).clearError();

    final result = await ref.read(loginProvider.notifier).loginWithValidation(
      _emailController.text,
      _passwordController.text,
      _rememberMe,
    );

    if (!mounted) return;

    switch (result) {
      case LoginResult.successHome:
        FcmService.initialize(ref).catchError((_) {});
        context.go('/home');
        break;
      case LoginResult.needsVerification:
        final email = ref.read(loginProvider).verificationEmail ?? _emailController.text.trim();
        context.push('/verify-email', extra: email);
        break;
      case LoginResult.validationError:
      case LoginResult.error:
        _handleLoginError();
        break;
    }
  }

  void _handleLoginError() {
    final loginState = ref.read(loginProvider);
    final loginNotifier = ref.read(loginProvider.notifier);

    if (loginState.error != null) {
      if (loginNotifier.isCredentialError(loginState.error)) {
        setState(() {
          _emailError = 'Email atau kata sandi salah';
          _passwordError = 'Email atau kata sandi salah';
        });
      } else {
        SnackbarUtils.showError(context, loginState.error!);
      }
    }
  }

  void _clearFieldError(String field) {
    setState(() {
      if (field == 'email') _emailError = null;
      if (field == 'password') _passwordError = null;
    });
  }

  @override
  Widget build(BuildContext context) {
    final loginState = ref.watch(loginProvider);

    if (_isInitializing) {
      return const Scaffold(
        backgroundColor: Colors.white,
        body: Center(child: CircularProgressIndicator(color: _accent)),
      );
    }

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
                  const SizedBox(height: 40),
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
                    'Masuk ke\nAkun Anda',
                    style: TextStyle(
                      fontSize: 28,
                      fontWeight: FontWeight.w700,
                      color: Color(0xFF1F2937),
                      height: 1.2,
                      fontFamily: 'Poppins',
                    ),
                  ),
                  const SizedBox(height: 8),
                  const Text(
                    'Masukkan email dan kata sandi untuk masuk',
                    style: TextStyle(fontSize: 15, color: Color(0xFF9CA3AF), fontFamily: 'Poppins'),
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
                          onChanged: (_) {
                            if (_emailError != null) _clearFieldError('email');
                          },
                        ),
                        const SizedBox(height: 16),
                        AuthTextFieldPasswordWidget(
                          controller: _passwordController,
                          hintText: 'Kata Sandi',
                          errorText: _passwordError,
                          onChanged: (_) {
                            if (_passwordError != null) _clearFieldError('password');
                          },
                        ),
                        const SizedBox(height: 16),
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            Row(
                              children: [
                                Checkbox(
                                  value: _rememberMe,
                                  onChanged: (v) => setState(() => _rememberMe = v ?? false),
                                  activeColor: _accent,
                                  visualDensity: VisualDensity.compact,
                                ),
                                const Text('Ingat Saya', style: TextStyle(fontSize: 14, color: Color(0xFF4B5563), fontFamily: 'Poppins')),
                              ],
                            ),
                            TextButton(
                              onPressed: () => context.push('/forgot-password'),
                              child: const Text('Lupa Kata Sandi?', style: TextStyle(color: _accent, fontSize: 14, fontFamily: 'Poppins')),
                            ),
                          ],
                        ),
                        const SizedBox(height: 24),
                        AuthButton(text: 'Masuk', onPressed: _handleLogin, isLoading: loginState.isLoading),
                      ],
                    ),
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
                    text: 'Masuk dengan Google',
                    isLoading: loginState.isLoading,
                    onPressed: _handleGoogleSignIn,
                  ),
                  const SizedBox(height: 32),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Text("Belum punya akun? ", style: TextStyle(color: Color(0xFF9CA3AF), fontSize: 14, fontFamily: 'Poppins')),
                      GestureDetector(
                        onTap: () => context.push('/register'),
                        child: const Text('Daftar', style: TextStyle(color: _accent, fontSize: 14, fontWeight: FontWeight.w600, fontFamily: 'Poppins')),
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
