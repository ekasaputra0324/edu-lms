import 'package:dio/dio.dart';
import 'dart:io';

/// Offline-First Interceptor
///
/// Strategy:
/// 1. Jika online: Coba fetch dari network, fallback ke cache jika error
/// 2. Jika offline: Langsung gunakan cache tanpa network call
/// 3. Cache diutamakan untuk pengalaman yang mulus
class OfflineFirstInterceptor extends Interceptor {
  /// Check if device has internet connection
  Future<bool> _hasConnection() async {
    try {
      final result = await InternetAddress.lookup('google.com')
          .timeout(const Duration(seconds: 3));
      return result.isNotEmpty && result[0].rawAddress.isNotEmpty;
    } on SocketException catch (_) {
      return false;
    } catch (e) {
      // Timeout or other error — assume online, let the actual request decide
      return true;
    }
  }

  @override
  void onRequest(
    RequestOptions options,
    RequestInterceptorHandler handler,
  ) async {
    // Skip untuk non-GET requests
    if (options.method.toUpperCase() != 'GET') {
      return handler.next(options);
    }

    // Check connectivity
    final isOnline = await _hasConnection();

    if (!isOnline) {
      print('📵 Device OFFLINE - akan gunakan cached data');

      // Set flag untuk CacheInterceptor agar gunakan stale cache
      options.extra['offlineMode'] = true;
      options.extra['useStaleCache'] = true;

      // Tetap lanjutkan request (akan error, lalu CacheInterceptor
      // akan gunakan stale cache di onError)
    } else {
      print('📶 Device ONLINE - fetch dari network');
    }

    handler.next(options);
  }

  @override
  void onError(
    DioException err,
    ErrorInterceptorHandler handler,
  ) async {
    // Jika network error, tandai sebagai offline mode
    if (err.type == DioExceptionType.connectionTimeout ||
        err.type == DioExceptionType.receiveTimeout ||
        err.type == DioExceptionType.connectionError ||
        err.type == DioExceptionType.unknown) {

      final path = err.requestOptions.path;
      print('⚠️ Network error for $path - will try cached data if available');

      // Set flag untuk CacheInterceptor
      err.requestOptions.extra['offlineMode'] = true;
      err.requestOptions.extra['useStaleCache'] = true;
    }

    handler.next(err);
  }
}
