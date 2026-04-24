import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../storage/token_storage.dart';
import '../navigation/navigation_service.dart';
import '../../features/auth/presentation/providers/auth_provider.dart';

class AuthInterceptor extends Interceptor {
  final TokenStorage tokenStorage;
  final Ref ref;

  bool _isLoggingOut = false;

  AuthInterceptor(this.tokenStorage, this.ref);

  @override
  void onRequest(
    RequestOptions options,
    RequestInterceptorHandler handler,
  ) async {
    // Don't send requests if already logging out
    if (_isLoggingOut) {
      handler.reject(DioException(
        requestOptions: options,
        type: DioExceptionType.cancel,
        error: 'Session expired',
      ));
      return;
    }

    final token = await tokenStorage.getToken();
    if (token != null) {
      options.headers['Authorization'] = 'Bearer $token';
    }
    handler.next(options);
  }

  @override
  void onError(DioException err, ErrorInterceptorHandler handler) async {
    if (err.response?.statusCode == 401) {
      final requestPath = err.requestOptions.path;

      // Don't auto-logout for login/logout endpoints
      if (requestPath.contains('/login') || requestPath.contains('/logout')) {
        handler.next(err);
        return;
      }

      // Prevent multiple simultaneous logouts
      if (!_isLoggingOut) {
        _isLoggingOut = true;
        await ref.read(authProvider.notifier).logout();
        NavigationService.navigateToLogin();
        _isLoggingOut = false;
      }

      handler.reject(err);
      return;
    }

    handler.next(err);
  }
}

final authInterceptorProvider = Provider<AuthInterceptor>((ref) {
  final tokenStorage = ref.watch(tokenStorageProvider);
  return AuthInterceptor(tokenStorage, ref);
});
