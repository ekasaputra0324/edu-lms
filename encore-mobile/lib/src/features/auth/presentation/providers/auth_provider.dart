import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/user_model.dart';
import '../../../../core/storage/token_storage.dart';
import '../../data/services/auth_service.dart';
import '../../data/services/google_sign_in_service.dart';

class AuthState {
  final bool isAuthenticated;
  final String? token;
  final UserModel? user;
  final bool isLoading;
  final String? error;

  AuthState({
    this.isAuthenticated = false,
    this.token,
    this.user,
    this.isLoading = false,
    this.error,
  });

  AuthState copyWith({
    bool? isAuthenticated,
    String? token,
    UserModel? user,
    bool? isLoading,
    String? error,
  }) {
    return AuthState(
      isAuthenticated: isAuthenticated ?? this.isAuthenticated,
      token: token ?? this.token,
      user: user ?? this.user,
      isLoading: isLoading ?? this.isLoading,
      error: error,
    );
  }
}

class AuthNotifier extends StateNotifier<AuthState> {
  final TokenStorage _tokenStorage;
  final AuthService _authService;
  final GoogleSignInService _googleSignInService;

  AuthNotifier(this._tokenStorage, this._authService, this._googleSignInService) : super(AuthState());

  Future<void> checkAuthStatus() async {
    final token = await _tokenStorage.getToken();
    final user = await _tokenStorage.getUser();

    if (token != null && user != null) {
      state = state.copyWith(
        isAuthenticated: true,
        token: token,
        user: UserModel.fromJson(user),
      );
    } else {
      state = state.copyWith(isAuthenticated: false);
    }
  }

  void setAuthenticated(String token, UserModel user) {
    state = state.copyWith(
      isAuthenticated: true,
      token: token,
      user: user,
      error: null,
    );
  }

  Future<void> logout() async {
    try {
      await _tokenStorage.deleteToken();
      await _tokenStorage.deleteUser();
      await _tokenStorage.deleteCredentials();
      await _tokenStorage.saveRememberMe(false);
      state = AuthState();

      await _googleSignInService.signOut();

      await _authService.logout().timeout(
        const Duration(seconds: 5),
        onTimeout: () {},
      );
    } catch (_) {
      state = AuthState();
    }
  }

  Future<void> updateUser(UserModel updatedUser) async {
    await _tokenStorage.saveUser(updatedUser.toJson());
    state = state.copyWith(user: updatedUser);
  }

  void clearError() => state = state.copyWith(error: null);
  void setLoading(bool isLoading) => state = state.copyWith(isLoading: isLoading);
  void setError(String error) => state = state.copyWith(error: error);

  UserModel? get currentUser => state.user;
  bool get isAuthenticated => state.isAuthenticated;
  String get userDisplayName => state.user?.name ?? '';
  String get userEmail => state.user?.email ?? '';

  Future<void> initialize() async => await checkAuthStatus();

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
            error: null,
          );
        }
      }
    } catch (e) {
      state = state.copyWith(error: e.toString());
    }
  }
}

final authProvider = StateNotifierProvider<AuthNotifier, AuthState>((ref) {
  final tokenStorage = ref.watch(tokenStorageProvider);
  final authService = ref.watch(authServiceProvider);
  final googleSignInService = ref.watch(googleSignInServiceProvider);
  return AuthNotifier(tokenStorage, authService, googleSignInService);
});

final currentUserProvider = Provider<UserModel?>((ref) {
  return ref.watch(authProvider).user;
});

final isAuthenticatedProvider = Provider<bool>((ref) {
  return ref.watch(authProvider).isAuthenticated;
});

final userDisplayNameProvider = Provider<String>((ref) {
  return ref.watch(authProvider.notifier).userDisplayName;
});
