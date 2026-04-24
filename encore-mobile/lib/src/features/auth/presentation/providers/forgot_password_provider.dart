import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/dio_client.dart';
import '../../data/services/forgot_password_service.dart';

/// Provider for ForgotPasswordService
final forgotPasswordServiceProvider = Provider<ForgotPasswordService>((ref) {
  final dio = ref.watch(dioProvider);
  return ForgotPasswordService(dio);
});
