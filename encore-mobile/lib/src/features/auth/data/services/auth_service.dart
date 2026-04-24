import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../core/network/dio_client.dart';
import '../models/auth_request.dart';
import '../models/auth_response.dart';

abstract class AuthService {
  Future<AuthResponse> login(LoginRequest request);
  Future<AuthResponse> loginWithGoogle(GoogleSignInRequest request);
  Future<Map<String, dynamic>> register(RegisterRequest request);
  Future<AuthResponse> verifyEmail({required String email, required String code});
  Future<void> resendVerificationCode({required String email});
  Future<void> logout();
}

class AuthServiceImpl implements AuthService {
  final ApiService _apiService;
  final Dio _dio;

  AuthServiceImpl(this._apiService, this._dio);

  @override
  Future<AuthResponse> login(LoginRequest request) async {
    final response = await _apiService.post(
      '/api/login',
      data: request.toJson(),
    );
    return AuthResponse.fromJson(response.data['data']);
  }

  @override
  Future<AuthResponse> loginWithGoogle(GoogleSignInRequest request) async {
    final response = await _apiService.post(
      '/api/auth/google',
      data: request.toJson(),
    );
    return AuthResponse.fromJson(response.data['data']);
  }

  @override
  Future<Map<String, dynamic>> register(RegisterRequest request) async {
    final response = await _apiService.post(
      '/api/register',
      data: request.toJson(),
    );
    return response.data;
  }

  @override
  Future<AuthResponse> verifyEmail({required String email, required String code}) async {
    final response = await _apiService.post(
      '/api/verify-email',
      data: {'email': email, 'code': code},
    );
    return AuthResponse.fromJson(response.data['data']);
  }

  @override
  Future<void> resendVerificationCode({required String email}) async {
    await _apiService.post(
      '/api/resend-verification-code',
      data: {'email': email},
    );
  }

  @override
  Future<void> logout() async {
    final logoutDio = Dio(
      BaseOptions(
        baseUrl: _dio.options.baseUrl,
        connectTimeout: _dio.options.connectTimeout,
        receiveTimeout: _dio.options.receiveTimeout,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
      ),
    );

    try {
      await logoutDio.post('/api/logout');
    } catch (_) {
      // Ignore errors - user is logged out locally regardless
    }
  }
}

final authServiceProvider = Provider<AuthService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  final dio = ref.watch(dioProvider);
  return AuthServiceImpl(apiService, dio);
});
