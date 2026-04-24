import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../config/app_config.dart';
import 'auth_interceptor.dart';
import 'cache_interceptor.dart';
import 'cache_manager.dart';
import 'offline_first_interceptor.dart';

// Offline-first interceptor instance (singleton)
final _offlineFirstInterceptor = OfflineFirstInterceptor();

// Cache interceptor instance (singleton) - Offline-First Configuration
final _cacheInterceptor = CacheInterceptor(
  cacheDuration: const Duration(minutes: 15), // Fresh cache duration
  maxStaleAge: const Duration(days: 30), // Stale cache bisa digunakan selama 30 hari
  maxCacheSize: 100, // Max 100 items in memory
  offlineFirst: true, // Enable offline-first strategy
);

final dioProvider = Provider<Dio>((ref) {
  final dio = Dio(
    BaseOptions(
      baseUrl: AppConfig.baseUrl,
      connectTimeout: const Duration(milliseconds: AppConfig.connectTimeout),
      receiveTimeout: const Duration(milliseconds: AppConfig.receiveTimeout),
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
    ),
  );

  // Add offline-first interceptor (pertama untuk deteksi connectivity)
  dio.interceptors.add(_offlineFirstInterceptor);

  // Add cache interceptor (setelah offline check, sebelum auth)
  dio.interceptors.add(_cacheInterceptor);

  // Add auth interceptor with 401 handling
  final authInterceptor = ref.watch(authInterceptorProvider);
  dio.interceptors.add(authInterceptor);

  // Add error logging interceptor
  dio.interceptors.add(
    InterceptorsWrapper(
      onError: (DioException error, ErrorInterceptorHandler handler) {
        // Enhanced error handling
        if (error.type == DioExceptionType.connectionTimeout) {
          print('Connection timeout: ${error.message}');
        } else if (error.type == DioExceptionType.receiveTimeout) {
          print('Receive timeout: ${error.message}');
        } else if (error.type == DioExceptionType.connectionError) {
          print('Connection error: ${error.message}');
        } else if (error.type == DioExceptionType.unknown) {
          print('Unknown error: ${error.message}');
        }
        handler.next(error);
      },
    ),
  );

  if (AppConfig.enableDebugMode) {
    dio.interceptors.add(
      LogInterceptor(
        request: true,
        requestBody: true,
        responseBody: true,
        error: true,
      ),
    );
  }

  return dio;
});

// Provider untuk CacheManager (override dari cache_manager.dart)
final cacheManagerProvider = Provider<CacheManager>((ref) {
  return CacheManager(_cacheInterceptor);
});
