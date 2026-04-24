import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/user_model.dart';
import '../../../../core/network/api_exception.dart';
import '../../data/repositories/auth_repository.dart';
import '../../data/services/google_sign_in_service.dart';
import '../../../../core/storage/token_storage.dart';
import '../../../notification/presentation/providers/notification_provider.dart';
import 'auth_provider.dart';

class LoginState {
  final bool isAuthenticated;
  final String? token;
  final UserModel? user;
  final bool isLoading;
  final String? error;
  final String? verificationEmail;

  LoginState({
    this.isAuthenticated = false,
    this.token,
    this.user,
    this.isLoading = false,
    this.error,
    this.verificationEmail,
  });

  LoginState copyWith({
    bool? isAuthenticated,
    String? token,
    UserModel? user,
    bool? isLoading,
    String? error,
    String? verificationEmail,
  }) {
    return LoginState(
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      token: token ?? this.token,
      user: user ?? this.user,
      isLoading: isLoading ?? this.isLoading,
      error: error,
      verificationEmail: verificationEmail ?? this.verificationEmail,
    );
  }
}

class LoginNotifier extends StateNotifier<LoginState> {
  final AuthRepository _authRepository;
  final TokenStorage _tokenStorage;
  final AuthNotifier _authNotifier;
  final Ref _ref;

  LoginNotifier(this._authRepository, this._tokenStorage, this._authNotifier, this._ref)
      : super(LoginState());

  Future<void> login(String email, String password, {bool rememberMe = false}) async {
    state = state.copyWith(isLoading: true, error: null);

    try {
      final authResponse = await _authRepository.login(email, password);

      if (authResponse.token != null && authResponse.user != null) {
        await _tokenStorage.saveToken(authResponse.token!);
        await _tokenStorage.saveUser(authResponse.user!.toJson());

        await _tokenStorage.saveRememberMe(rememberMe);
        if (rememberMe) {
          await _tokenStorage.saveCredentials(email, password);
        } else {
          await _tokenStorage.deleteCredentials();
        }

        state = state.copyWith(
          isAuthenticated: true,
          token: authResponse.token,
          user: authResponse.user,
          isLoading: false,
        );

        _authNotifier.setAuthenticated(authResponse.token!, authResponse.user!);

        // Fetch unread notification count after login
        _ref.read(unreadCountProvider.notifier).fetch();
      } else {
        state = state.copyWith(
          isLoading: false,
          error: 'Login gagal: data tidak valid',
        );
      }
    } catch (e) {
      // Check for 403 responses
      if (e is ApiException && e.statusCode == 403) {
        final data = e.data;
        if (data is Map) {
          // Suspended account
          if (data['data']?['is_suspended'] == true) {
            state = state.copyWith(
              isLoading: false,
              error: data['message'] ?? 'Akun Anda telah di-suspend. Hubungi admin untuk informasi lebih lanjut.',
            );
            return;
          }
          // Needs verification
          if (data['data']?['needs_verification'] == true) {
            final verEmail = data['data']['email'] as String?;
            state = state.copyWith(isLoading: false, verificationEmail: verEmail);
            return;
          }
        }
      }
      String errorMessage = e.toString();
      if (errorMessage.contains('ApiException:')) {
        final parts = errorMessage.split('ApiException: ');
        if (parts.length > 1) {
          errorMessage = parts[1];
          if (errorMessage.contains(' (Status:')) {
            errorMessage = errorMessage.split(' (Status:')[0];
          }
        }
      }
      state = state.copyWith(isLoading: false, error: errorMessage);
    }
  }

  Future<LoginResult> loginWithGoogle() async {
    state = state.copyWith(isLoading: true, error: null);

    try {
      final googleService = _ref.read(googleSignInServiceProvider);
      final idToken = await googleService.signIn();

      if (idToken == null) {
        // User cancelled
        state = state.copyWith(isLoading: false);
        return LoginResult.error;
      }

      final authResponse = await _authRepository.loginWithGoogle(idToken);

      if (authResponse.token != null && authResponse.user != null) {
        await _tokenStorage.saveToken(authResponse.token!);
        await _tokenStorage.saveUser(authResponse.user!.toJson());

        state = state.copyWith(
          isAuthenticated: true,
          token: authResponse.token,
          user: authResponse.user,
          isLoading: false,
        );

        _authNotifier.setAuthenticated(authResponse.token!, authResponse.user!);
        _ref.read(unreadCountProvider.notifier).fetch();

        return LoginResult.successHome;
      } else {
        state = state.copyWith(
          isLoading: false,
          error: 'Login Google gagal: data tidak valid',
        );
        return LoginResult.error;
      }
    } catch (e) {
      // Check for 403 suspended
      if (e is ApiException && e.statusCode == 403) {
        final data = e.data;
        if (data is Map && data['data']?['is_suspended'] == true) {
          state = state.copyWith(
            isLoading: false,
            error: data['message'] ?? 'Akun Anda telah di-suspend. Hubungi admin untuk informasi lebih lanjut.',
          );
          return LoginResult.error;
        }
      }
      String errorMessage = e.toString();
      if (errorMessage.contains('ApiException:')) {
        final parts = errorMessage.split('ApiException: ');
        if (parts.length > 1) {
          errorMessage = parts[1];
          if (errorMessage.contains(' (Status:')) {
            errorMessage = errorMessage.split(' (Status:')[0];
          }
        }
      }
      state = state.copyWith(isLoading: false, error: errorMessage);
      return LoginResult.error;
    }
  }

  Future<void> logout() async {
    await _authNotifier.logout();
    state = LoginState();
  }

  Future<void> checkAuthStatus() async {
    final token = await _tokenStorage.getToken();
    final user = await _tokenStorage.getUser();
    if (token != null && user != null) {
      final userModel = UserModel.fromJson(user);
      state = state.copyWith(
        isAuthenticated: true,
        token: token,
        user: userModel,
      );
      // Also update authProvider so router redirect works
      _authNotifier.setAuthenticated(token, userModel);
    }
  }

  Future<void> autoLogin() async {
    try {
      final rememberMe = await _tokenStorage.getRememberMe();
      if (rememberMe) {
        final credentials = await _tokenStorage.getCredentials();
        if (credentials != null) {
          await login(credentials['email']!, credentials['password']!, rememberMe: true);
        }
      }
    } catch (_) {
      await _tokenStorage.deleteCredentials();
      await _tokenStorage.saveRememberMe(false);
      state = state.copyWith(error: null, isLoading: false);
    }
  }

  Future<Map<String, String>?> loadSavedCredentials() async {
    final rememberMe = await _tokenStorage.getRememberMe();
    if (rememberMe) return await _tokenStorage.getCredentials();
    return null;
  }

  Future<bool> initializeAndCheckAuth() async {
    try {
      await checkAuthStatus();
      if (state.isAuthenticated) return true;

      final rememberMe = await _tokenStorage.getRememberMe();
      if (rememberMe) {
        try {
          await autoLogin();
          return state.isAuthenticated;
        } catch (_) {
          state = state.copyWith(error: null, isLoading: false);
          return false;
        }
      }
      return false;
    } catch (_) {
      state = state.copyWith(error: null, isLoading: false);
      return false;
    }
  }

  Future<LoginResult> loginWithValidation(String email, String password, bool rememberMe) async {
    final validation = _validateLoginInputs(email, password);
    if (validation != null) {
      state = state.copyWith(error: validation);
      return LoginResult.validationError;
    }

    await login(email, password, rememberMe: rememberMe);
    if (state.isAuthenticated) return LoginResult.successHome;
    if (state.verificationEmail != null) return LoginResult.needsVerification;
    return LoginResult.error;
  }

  String? _validateLoginInputs(String email, String password) {
    if (email.isEmpty) return 'Email tidak boleh kosong';
    if (!RegExp(r'^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$').hasMatch(email)) {
      return 'Format email tidak valid';
    }
    if (password.isEmpty) return 'Password tidak boleh kosong';
    if (password.length < 6) return 'Password minimal 6 karakter';
    return null;
  }

  bool isCredentialError(String? error) {
    if (error == null) return false;
    final lower = error.toLowerCase();
    return lower.contains('invalid credentials') ||
        lower.contains('email atau password salah') ||
        lower.contains('email atau kata sandi salah');
  }

  void clearError() => state = state.copyWith(error: null);
}

enum LoginResult { successHome, needsVerification, validationError, error }

final loginProvider = StateNotifierProvider<LoginNotifier, LoginState>((ref) {
  final authRepository = ref.watch(authRepositoryProvider);
  final tokenStorage = ref.watch(tokenStorageProvider);
  final authNotifier = ref.watch(authProvider.notifier);
  return LoginNotifier(authRepository, tokenStorage, authNotifier, ref);
});
