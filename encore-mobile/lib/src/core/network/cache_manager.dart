import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'cache_interceptor.dart';

/// Cache Manager untuk mengelola cache di seluruh aplikasi
class CacheManager {
  final CacheInterceptor _cacheInterceptor;

  CacheManager(this._cacheInterceptor);

  /// Invalidate cache untuk endpoint tertentu
  ///
  /// Example:
  /// ```dart
  /// cacheManager.invalidate('/classes');
  /// ```
  Future<void> invalidate(String path) async {
    await _cacheInterceptor.invalidate(path);
  }

  /// Invalidate multiple endpoints sekaligus
  ///
  /// Example:
  /// ```dart
  /// cacheManager.invalidateMultiple(['/classes', '/students', '/profile']);
  /// ```
  Future<void> invalidateMultiple(List<String> paths) async {
    for (final path in paths) {
      await _cacheInterceptor.invalidate(path);
    }
  }

  /// Clear semua cache
  Future<void> clearAll() async {
    await _cacheInterceptor.clearAllCache();
  }

  /// Clean expired cache entries
  Future<void> cleanExpired() async {
    await _cacheInterceptor.cleanExpiredCache();
  }

  /// Invalidate cache yang berhubungan dengan student
  Future<void> invalidateStudentData(String studentId) async {
    await invalidateMultiple([
      '/classes',
      '/students/$studentId',
      '/schedules',
      '/activities',
    ]);
  }

  /// Invalidate cache yang berhubungan dengan profile/family
  Future<void> invalidateProfileData() async {
    await invalidateMultiple([
      '/profile',
      '/family',
      '/students',
      '/plans',
    ]);
  }

  /// Invalidate cache yang berhubungan dengan billing
  Future<void> invalidateBillingData() async {
    await invalidateMultiple([
      '/payments',
      '/monthly-payments',
      '/trade-requests',
      '/payment-history',
    ]);
  }

  /// Invalidate cache yang berhubungan dengan classes
  Future<void> invalidateClassData() async {
    await invalidateMultiple([
      '/classes',
      '/schedules',
      '/instructors',
    ]);
  }
}

/// Provider untuk CacheManager
final cacheManagerProvider = Provider<CacheManager>((ref) {
  throw UnimplementedError('CacheManager provider not initialized');
});
