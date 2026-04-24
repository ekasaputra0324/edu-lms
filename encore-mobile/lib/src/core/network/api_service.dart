import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'dio_client.dart';
import 'api_exception.dart';

abstract class ApiService {
  Future<Response> get(
    String endpoint, {
    Map<String, dynamic>? queryParameters,
    bool forceRefresh = false,
  });
  Future<Response> post(String endpoint, {dynamic data});
  Future<Response> postMultipart(String endpoint, {required FormData data});
  Future<Response> put(String endpoint, {dynamic data});
  Future<Response> delete(String endpoint);
}

class ApiServiceImpl implements ApiService {
  final Dio _dio;

  ApiServiceImpl(this._dio);

  @override
  Future<Response> get(
    String endpoint, {
    Map<String, dynamic>? queryParameters,
    bool forceRefresh = false,
  }) async {
    try {
      final response = await _dio.get(
        endpoint,
        queryParameters: queryParameters,
        options: forceRefresh ? Options(extra: {'forceRefresh': true}) : null,
      );
      return response;
    } on DioException catch (e) {
      throw _handleDioException(e);
    }
  }

  @override
  Future<Response> post(String endpoint, {dynamic data}) async {
    try {
      final response = await _dio.post(endpoint, data: data);
      return response;
    } on DioException catch (e) {
      throw _handleDioException(e);
    }
  }

  @override
  Future<Response> postMultipart(String endpoint, {required FormData data}) async {
    try {
      final response = await _dio.post(
        endpoint,
        data: data,
        options: Options(
          contentType: 'multipart/form-data',
        ),
      );
      return response;
    } on DioException catch (e) {
      throw _handleDioException(e);
    }
  }

  @override
  Future<Response> put(String endpoint, {dynamic data}) async {
    try {
      final response = await _dio.put(endpoint, data: data);
      return response;
    } on DioException catch (e) {
      throw _handleDioException(e);
    }
  }

  @override
  Future<Response> delete(String endpoint) async {
    try {
      final response = await _dio.delete(endpoint);
      return response;
    } on DioException catch (e) {
      throw _handleDioException(e);
    }
  }

  Exception _handleDioException(DioException e) {
    switch (e.type) {
      case DioExceptionType.connectionTimeout:
      case DioExceptionType.sendTimeout:
      case DioExceptionType.receiveTimeout:
        return NetworkException('Connection timeout');
      case DioExceptionType.badResponse:
        final statusCode = e.response?.statusCode;
        final responseData = e.response?.data;

        // Handle 401 Unauthorized - check if it's from login endpoint
        if (statusCode == 401) {
          // For login endpoint, use the actual error message
          final message = responseData?['message'] ?? 'Unauthorized access';
          return ApiException(
            message,
            statusCode: statusCode,
          );
        }

        // Handle validation errors (422)
        if (statusCode == 422) {
          final errors =
              responseData?['errors'] ??
              responseData?['message'] ??
              'Validation failed';
          return ApiException(
            'Validation failed: $errors',
            statusCode: statusCode,
          );
        }

        return ApiException(
          responseData?['message'] ?? 'Bad response',
          statusCode: statusCode,
          data: responseData,
        );
      case DioExceptionType.cancel:
        return NetworkException('Request cancelled');
      default:
        return NetworkException('Network error occurred');
    }
  }
}

final apiServiceProvider = Provider<ApiService>((ref) {
  final dio = ref.watch(dioProvider);
  return ApiServiceImpl(dio);
});
