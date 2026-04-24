import 'package:dio/dio.dart';
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';

/// Cache interceptor untuk Dio HTTP client
/// Mengcache GET requests untuk mengurangi network calls dan meningkatkan performance
///
/// **Offline-First Strategy:**
/// - Cache NEVER expires completely (untuk offline support)
/// - Fresh cache: < cacheDuration (digunakan langsung)
/// - Stale cache: > cacheDuration (digunakan jika offline/error)
/// - Cache hanya dihapus jika manual invalidation atau clearAll
class CacheInterceptor extends Interceptor {
  // In-memory cache untuk fast access
  final Map<String, Response> _memoryCache = {};
  final Map<String, DateTime> _cacheTimestamps = {};

  // Cache configuration
  final Duration cacheDuration; // Cache dianggap "fresh"
  final Duration maxStaleAge; // Cache maksimal bisa digunakan (untuk offline)
  final int maxCacheSize;
  final bool offlineFirst; // Prioritaskan cache saat offline

  // Cache keys untuk disk storage
  static const String _cachePrefix = 'api_cache_';
  static const String _timestampPrefix = 'cache_timestamp_';

  CacheInterceptor({
    this.cacheDuration = const Duration(minutes: 15), // Fresh cache
    this.maxStaleAge = const Duration(days: 30), // Stale cache max 30 hari
    this.maxCacheSize = 100, // Maximum 100 cached items in memory
    this.offlineFirst = true, // Enable offline-first by default
  });

  @override
  void onRequest(
    RequestOptions options,
    RequestInterceptorHandler handler,
  ) async {
    // Skip cache untuk non-GET requests
    if (options.method.toUpperCase() != 'GET') {
      return handler.next(options);
    }

    // Check for force refresh flag
    final forceRefresh = options.extra['forceRefresh'] == true;
    if (forceRefresh) {
      print('🔄 Force refresh requested: ${options.path}');
      return handler.next(options);
    }

    final cacheKey = _getCacheKey(options);
    final isOfflineMode = options.extra['offlineMode'] == true;

    // 1. Check memory cache first (fastest)
    final memoryCached = _memoryCache[cacheKey];
    final memoryTimestamp = _cacheTimestamps[cacheKey];
    if (memoryCached != null && memoryTimestamp != null) {
      final age = DateTime.now().difference(memoryTimestamp);

      if (age > maxStaleAge) {
        // Too old, remove
        _memoryCache.remove(cacheKey);
        _cacheTimestamps.remove(cacheKey);
      } else if (age <= cacheDuration) {
        // Fresh cache — always use
        print('⚡ Memory Cache HIT (fresh): ${options.path}');
        return handler.resolve(memoryCached);
      } else if (isOfflineMode) {
        // Stale cache, but offline — use it
        print('⚡ Memory Cache HIT (stale, offline): ${options.path}');
        return handler.resolve(memoryCached);
      } else {
        // Stale cache + online — skip, fetch from network
        print('⏭️ Memory Cache STALE, fetching fresh: ${options.path}');
      }
    }

    // 2. Check disk cache (slower but persistent)
    final diskCached = await _getFromDiskCache(cacheKey, onlyFresh: !isOfflineMode);
    if (diskCached != null) {
      print('💾 Disk Cache HIT: ${options.path}');
      _storeInMemoryCache(cacheKey, diskCached);
      return handler.resolve(diskCached);
    }

    if (isOfflineMode) {
      print('❌ Cache MISS (Offline): ${options.path} - Data belum pernah di-fetch saat online');
    } else {
      print('❌ Cache MISS: ${options.path}');
    }

    handler.next(options);
  }

  @override
  void onResponse(
    Response response,
    ResponseInterceptorHandler handler,
  ) async {
    // Only cache successful GET requests
    if (response.requestOptions.method.toUpperCase() == 'GET' &&
        response.statusCode == 200) {
      final cacheKey = _getCacheKey(response.requestOptions);

      // Store in both memory and disk cache
      _storeInMemoryCache(cacheKey, response);
      await _storeToDiskCache(cacheKey, response);

      print('💾 Cached: ${response.requestOptions.path}');
    }

    handler.next(response);
  }

  @override
  void onError(
    DioException err,
    ErrorInterceptorHandler handler,
  ) async {
    // On network error, try to return cached data if available
    if (err.type == DioExceptionType.connectionTimeout ||
        err.type == DioExceptionType.receiveTimeout ||
        err.type == DioExceptionType.connectionError ||
        err.type == DioExceptionType.unknown) {

      final cacheKey = _getCacheKey(err.requestOptions);

      // Try memory cache first
      final memoryCached = _getFromMemoryCache(cacheKey, ignoreExpiry: true);
      if (memoryCached != null) {
        print('⚠️ Network error, using stale memory cache: ${err.requestOptions.path}');
        return handler.resolve(memoryCached);
      }

      // Try disk cache
      final diskCached = await _getFromDiskCache(cacheKey, ignoreExpiry: true);
      if (diskCached != null) {
        print('⚠️ Network error, using stale disk cache: ${err.requestOptions.path}');
        return handler.resolve(diskCached);
      }
    }

    handler.next(err);
  }

  /// Generate unique cache key dari request options
  /// Excludes Authorization header karena Auth interceptor menambahkannya
  /// setelah cache lookup (interceptor order: Cache → Auth)
  String _getCacheKey(RequestOptions options) {
    final uri = options.uri.toString();
    final queryParams = jsonEncode(options.queryParameters);

    return '${options.method}_${uri}_$queryParams';
  }

  /// Parse headers dari cached data
  /// Handle conversion dari Map<String, dynamic> ke Map<String, List<String>>
  Headers _parseHeaders(dynamic headersData) {
    if (headersData == null) {
      return Headers();
    }

    try {
      final Map<String, List<String>> parsedHeaders = {};
      final headersMap = headersData as Map<String, dynamic>;

      headersMap.forEach((key, value) {
        if (value is List) {
          // Convert List<dynamic> to List<String>
          parsedHeaders[key] = value.map((e) => e.toString()).toList();
        } else if (value is String) {
          parsedHeaders[key] = [value];
        } else {
          parsedHeaders[key] = [value.toString()];
        }
      });

      return Headers.fromMap(parsedHeaders);
    } catch (e) {
      print('Error parsing headers: $e');
      return Headers();
    }
  }

  /// Get response from memory cache
  ///
  /// Returns cache based on offline-first strategy:
  /// - If fresh (< cacheDuration): return immediately
  /// - If stale (> cacheDuration but < maxStaleAge): return if offline/error
  /// - If too old (> maxStaleAge): remove and return null
  Response? _getFromMemoryCache(String key, {bool ignoreExpiry = false}) {
    final cachedResponse = _memoryCache[key];
    final timestamp = _cacheTimestamps[key];

    if (cachedResponse == null || timestamp == null) {
      return null;
    }

    final age = DateTime.now().difference(timestamp);

    // Always return cache if ignoreExpiry (untuk offline/error fallback)
    if (ignoreExpiry) {
      return cachedResponse;
    }

    // Check if cache is too old (beyond maxStaleAge)
    if (age > maxStaleAge) {
      print('🗑️ Cache too old (${age.inDays} days), removing: $key');
      _memoryCache.remove(key);
      _cacheTimestamps.remove(key);
      return null;
    }

    // Cache is fresh or stale but within maxStaleAge
    if (age <= cacheDuration) {
      // Fresh cache
      return cachedResponse;
    } else if (offlineFirst) {
      // Stale cache, tapi masih bisa digunakan untuk offline-first
      print('⚠️ Using stale cache (${age.inMinutes} min old): $key');
      return cachedResponse;
    }

    // Cache stale dan offline-first disabled
    return null;
  }

  /// Store response in memory cache
  void _storeInMemoryCache(String key, Response response) {
    // Implement LRU cache - remove oldest if max size reached
    if (_memoryCache.length >= maxCacheSize) {
      final oldestKey = _cacheTimestamps.entries
          .reduce((a, b) => a.value.isBefore(b.value) ? a : b)
          .key;
      _memoryCache.remove(oldestKey);
      _cacheTimestamps.remove(oldestKey);
    }

    _memoryCache[key] = response;
    _cacheTimestamps[key] = DateTime.now();
  }

  /// Get response from disk cache
  ///
  /// Returns cache based on strategy:
  /// - If onlyFresh=true: only return cache younger than cacheDuration
  /// - If onlyFresh=false: return any cache within maxStaleAge
  /// - If ignoreExpiry=true: return any cache regardless of age
  /// - If too old (> maxStaleAge): remove and return null
  Future<Response?> _getFromDiskCache(String key, {bool ignoreExpiry = false, bool onlyFresh = false}) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final cachedData = prefs.getString('$_cachePrefix$key');
      final timestampMs = prefs.getInt('$_timestampPrefix$key');

      if (cachedData == null || timestampMs == null) {
        return null;
      }

      final timestamp = DateTime.fromMillisecondsSinceEpoch(timestampMs);
      final age = DateTime.now().difference(timestamp);

      // Always return cache if ignoreExpiry (untuk offline/error fallback)
      if (ignoreExpiry) {
        final responseData = jsonDecode(cachedData);
        return Response(
          requestOptions: RequestOptions(path: responseData['path']),
          data: responseData['data'],
          statusCode: responseData['statusCode'],
          statusMessage: responseData['statusMessage'],
          headers: _parseHeaders(responseData['headers']),
        );
      }

      // Check if cache is too old (beyond maxStaleAge)
      if (age > maxStaleAge) {
        print('🗑️ Disk cache too old (${age.inDays} days), removing: $key');
        await prefs.remove('$_cachePrefix$key');
        await prefs.remove('$_timestampPrefix$key');
        return null;
      }

      // Fresh cache — always return
      if (age <= cacheDuration) {
        final responseData = jsonDecode(cachedData);
        return Response(
          requestOptions: RequestOptions(path: responseData['path']),
          data: responseData['data'],
          statusCode: responseData['statusCode'],
          statusMessage: responseData['statusMessage'],
          headers: _parseHeaders(responseData['headers']),
        );
      }

      // Stale cache — only return if not requiring fresh
      if (onlyFresh) {
        return null;
      }

      // Stale but within maxStaleAge — return for offline use
      print('⚠️ Using stale disk cache (${age.inMinutes} min old)');
      final responseData = jsonDecode(cachedData);
      return Response(
        requestOptions: RequestOptions(path: responseData['path']),
        data: responseData['data'],
        statusCode: responseData['statusCode'],
        statusMessage: responseData['statusMessage'],
        headers: _parseHeaders(responseData['headers']),
      );
    } catch (e) {
      print('Error reading disk cache: $e');
      return null;
    }
  }

  /// Store response to disk cache
  Future<void> _storeToDiskCache(String key, Response response) async {
    try {
      final prefs = await SharedPreferences.getInstance();

      // Serialize response
      final responseData = {
        'path': response.requestOptions.path,
        'data': response.data,
        'statusCode': response.statusCode,
        'statusMessage': response.statusMessage,
        'headers': response.headers.map,
      };

      await prefs.setString('$_cachePrefix$key', jsonEncode(responseData));
      await prefs.setInt(
        '$_timestampPrefix$key',
        DateTime.now().millisecondsSinceEpoch,
      );
    } catch (e) {
      print('Error writing to disk cache: $e');
    }
  }

  /// Invalidate specific cache by path
  Future<void> invalidate(String path) async {
    // Remove from memory cache
    _memoryCache.removeWhere((key, _) => key.contains(path));
    _cacheTimestamps.removeWhere((key, _) => key.contains(path));

    // Remove from disk cache
    try {
      final prefs = await SharedPreferences.getInstance();
      final keys = prefs.getKeys();

      for (final key in keys) {
        if (key.startsWith(_cachePrefix) && key.contains(path)) {
          await prefs.remove(key);
          final timestampKey = key.replaceFirst(_cachePrefix, _timestampPrefix);
          await prefs.remove(timestampKey);
        }
      }

      print('🗑️ Invalidated cache for: $path');
    } catch (e) {
      print('Error invalidating disk cache: $e');
    }
  }

  /// Clear all cache (both memory and disk)
  Future<void> clearAllCache() async {
    // Clear memory cache
    _memoryCache.clear();
    _cacheTimestamps.clear();

    // Clear disk cache
    try {
      final prefs = await SharedPreferences.getInstance();
      final keys = prefs.getKeys();

      for (final key in keys) {
        if (key.startsWith(_cachePrefix) || key.startsWith(_timestampPrefix)) {
          await prefs.remove(key);
        }
      }

      print('🗑️ Cleared all cache');
    } catch (e) {
      print('Error clearing disk cache: $e');
    }
  }

  /// Clean expired cache entries
  ///
  /// Hanya menghapus cache yang melebihi maxStaleAge.
  /// Stale cache (> cacheDuration tapi < maxStaleAge) tetap disimpan untuk offline support.
  Future<void> cleanExpiredCache() async {
    // Clean memory cache - only remove cache older than maxStaleAge
    final now = DateTime.now();
    final expiredKeys = <String>[];

    _cacheTimestamps.forEach((key, timestamp) {
      if (now.difference(timestamp) > maxStaleAge) {
        expiredKeys.add(key);
      }
    });

    for (final key in expiredKeys) {
      _memoryCache.remove(key);
      _cacheTimestamps.remove(key);
    }

    if (expiredKeys.isNotEmpty) {
      print('🧹 Cleaned ${expiredKeys.length} memory cache entries older than ${maxStaleAge.inDays} days');
    }

    // Clean disk cache - only remove cache older than maxStaleAge
    try {
      final prefs = await SharedPreferences.getInstance();
      final keys = prefs.getKeys();
      int cleanedCount = 0;

      for (final key in keys) {
        if (key.startsWith(_timestampPrefix)) {
          final timestampMs = prefs.getInt(key);
          if (timestampMs != null) {
            final timestamp = DateTime.fromMillisecondsSinceEpoch(timestampMs);
            if (now.difference(timestamp) > maxStaleAge) {
              await prefs.remove(key);
              final cacheKey = key.replaceFirst(_timestampPrefix, _cachePrefix);
              await prefs.remove(cacheKey);
              cleanedCount++;
            }
          }
        }
      }

      if (cleanedCount > 0) {
        print('🧹 Cleaned $cleanedCount disk cache entries older than ${maxStaleAge.inDays} days');
      }
    } catch (e) {
      print('Error cleaning expired disk cache: $e');
    }
  }
}
