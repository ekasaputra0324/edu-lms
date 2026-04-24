import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/user_model.dart';
import '../../../../core/storage/token_storage.dart';
import 'auth_provider.dart';

class RegisterState {
  final bool isAuthenticated;
  final String? token;
  final UserModel? user;
  final bool isLoading;
  final String? error;
  final bool isRegistrationComplete;

  RegisterState({
    this.isAuthenticated = false,
    this.token,
    this.user,
    this.isLoading = false,
    this.error,
    this.isRegistrationComplete = false,
  });

  RegisterState copyWith({
    bool? isAuthenticated,
    String? token,
    UserModel? user,
    bool? isLoading,
    String? error,
    bool? isRegistrationComplete,
  }) {
    return RegisterState(
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      token: token ?? this.token,
      user: user ?? this.user,
      isLoading: isLoading ?? this.isLoading,
      error: error,
      isRegistrationComplete: isRegistrationComplete ?? this.isRegistrationComplete,
    );
  }
}

class RegisterNotifier extends StateNotifier<RegisterState> {
  final TokenStorage _tokenStorage;
  final AuthNotifier _authNotifier;

  RegisterNotifier(this._tokenStorage, this._authNotifier) : super(RegisterState());

  Future<void> setAuthFromRegistration(Map<String, dynamic> registerResponse) async {
    try {
      if (registerResponse['success'] == true && registerResponse['data'] != null) {
        final data = registerResponse['data'];
        final token = data['token'];
        final userData = data['user'];

        if (token != null && userData != null) {
          await _tokenStorage.saveToken(token);
          await _tokenStorage.saveUser(userData);
          final user = UserModel.fromJson(userData);

          state = state.copyWith(
            isAuthenticated: true,
            token: token,
            user: user,
            isLoading: false,
            isRegistrationComplete: true,
          );

          _authNotifier.setAuthenticated(token, user);
        }
      }
    } catch (e) {
      state = state.copyWith(isLoading: false, error: e.toString());
    }
  }

  String? validateEmail(String? email) {
    if (email == null || email.isEmpty) return 'Email tidak boleh kosong';
    if (!RegExp(r'^[\w-\.]+@([\w-]+\.)+[\w-]{2,4}$').hasMatch(email)) {
      return 'Format email tidak valid';
    }
    return null;
  }

  String? validatePassword(String? password) {
    if (password == null || password.isEmpty) return 'Password tidak boleh kosong';
    if (password.length < 6) return 'Password minimal 6 karakter';
    return null;
  }

  String? validateConfirmPassword(String? password, String? confirmPassword) {
    if (confirmPassword == null || confirmPassword.isEmpty) {
      return 'Konfirmasi password tidak boleh kosong';
    }
    if (password != confirmPassword) return 'Password tidak cocok';
    return null;
  }

  String? validateName(String? name) {
    if (name == null || name.isEmpty) return 'Nama tidak boleh kosong';
    if (name.length < 2) return 'Nama minimal 2 karakter';
    return null;
  }

  void setLoading(bool isLoading) => state = state.copyWith(isLoading: isLoading);
  void setError(String? error) => state = state.copyWith(error: error);
  void clearError() => state = state.copyWith(error: null);
  void clearState() => state = RegisterState();
}

final registerProvider = StateNotifierProvider<RegisterNotifier, RegisterState>(
  (ref) {
    final tokenStorage = ref.watch(tokenStorageProvider);
    final authNotifier = ref.watch(authProvider.notifier);
    return RegisterNotifier(tokenStorage, authNotifier);
  },
);
