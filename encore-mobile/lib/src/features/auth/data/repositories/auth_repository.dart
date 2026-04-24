import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../services/auth_service.dart';
import '../models/auth_request.dart';
import '../models/auth_response.dart';

abstract class AuthRepository {
  Future<AuthResponse> login(String email, String password);
  Future<AuthResponse> loginWithGoogle(String idToken);
  Future<void> logout();
}

class AuthRepositoryImpl implements AuthRepository {
  final AuthService _authService;

  AuthRepositoryImpl(this._authService);

  @override
  Future<AuthResponse> login(String email, String password) async {
    final request = LoginRequest(email: email, password: password);
    return await _authService.login(request);
  }

  @override
  Future<AuthResponse> loginWithGoogle(String idToken) async {
    final request = GoogleSignInRequest(idToken: idToken);
    return await _authService.loginWithGoogle(request);
  }

  @override
  Future<void> logout() async {
    await _authService.logout();
  }
}

final authRepositoryProvider = Provider<AuthRepository>((ref) {
  final authService = ref.watch(authServiceProvider);
  return AuthRepositoryImpl(authService);
});
