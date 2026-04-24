import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';

class ForgotPasswordRequestResponse {
  final bool success;
  final String message;

  ForgotPasswordRequestResponse({
    required this.success,
    required this.message,
  });

  factory ForgotPasswordRequestResponse.fromJson(Map<String, dynamic> json) {
    return ForgotPasswordRequestResponse(
      success: json['success'] ?? false,
      message: json['message'] ?? '',
    );
  }
}

class ForgotPasswordResetResponse {
  final bool success;
  final String message;

  ForgotPasswordResetResponse({
    required this.success,
    required this.message,
  });

  factory ForgotPasswordResetResponse.fromJson(Map<String, dynamic> json) {
    return ForgotPasswordResetResponse(
      success: json['success'] ?? false,
      message: json['message'] ?? '',
    );
  }
}

class ForgotPasswordService {
  final Dio _dio;

  ForgotPasswordService(this._dio);

  /// Request password reset code
  /// POST /api/forgot-password
  ///
  /// Request:
  /// {
  ///   "email": "user@example.com"
  /// }
  ///
  /// Response:
  /// {
  ///   "success": true,
  ///   "message": "Password reset code has been sent to your email...",
  ///   "data": null
  /// }
  Future<ForgotPasswordRequestResponse> requestResetCode({
    required String email,
  }) async {
    try {
      debugPrint('📧 Requesting password reset code for: $email');

      final response = await _dio.post(
        '/api/forgot-password',
        data: {
          'email': email,
        },
      );

      debugPrint('✅ Reset code request successful');
      debugPrint('   Response: ${response.data}');

      return ForgotPasswordRequestResponse.fromJson(response.data);
    } on DioException catch (e) {
      debugPrint('❌ Reset code request failed: ${e.message}');
      if (e.response != null) {
        debugPrint('   Status: ${e.response?.statusCode}');
        debugPrint('   Data: ${e.response?.data}');
      }
      rethrow;
    } catch (e) {
      debugPrint('❌ Unexpected error: $e');
      rethrow;
    }
  }

  /// Reset password with token
  /// POST /api/reset-password
  ///
  /// Request:
  /// {
  ///   "email": "user@example.com",
  ///   "token": "fec85b482b18255874172695b655813f491216eae3e6664652169c2028e20345",
  ///   "password": "newpassword123",
  ///   "password_confirmation": "newpassword123"
  /// }
  ///
  /// Response:
  /// {
  ///   "success": true,
  ///   "message": "Password has been reset successfully. You can now login with your new password.",
  ///   "data": null
  /// }
  Future<ForgotPasswordResetResponse> resetPassword({
    required String email,
    required String token,
    required String newPassword,
    required String confirmPassword,
  }) async {
    try {
      debugPrint('🔐 Resetting password for: $email');
      debugPrint('   Token: $token');

      final response = await _dio.post(
        '/api/reset-password',
        data: {
          'email': email,
          'code': token,
          'password': newPassword,
          'password_confirmation': confirmPassword,
        },
      );

      debugPrint('✅ Password reset successful');
      debugPrint('   Response: ${response.data}');

      return ForgotPasswordResetResponse.fromJson(response.data);
    } on DioException catch (e) {
      debugPrint('❌ Password reset failed: ${e.message}');
      if (e.response != null) {
        debugPrint('   Status: ${e.response?.statusCode}');
        debugPrint('   Data: ${e.response?.data}');
      }
      rethrow;
    } catch (e) {
      debugPrint('❌ Unexpected error: $e');
      rethrow;
    }
  }
}
