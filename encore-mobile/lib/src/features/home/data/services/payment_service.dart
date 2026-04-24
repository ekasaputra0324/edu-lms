import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';

class PaymentService {
  final ApiService _apiService;

  PaymentService(this._apiService);

  Future<Map<String, dynamic>> createPayment({
    required String courseId,
    required String method,
    String? voucherCode,
  }) async {
    final data = <String, dynamic>{
      'course_id': courseId,
      'method': method,
    };
    if (voucherCode != null && voucherCode.isNotEmpty) {
      data['voucher_code'] = voucherCode;
    }

    final response = await _apiService.post('/api/payments/create', data: data);
    return response.data;
  }

  Future<Map<String, dynamic>> chargePayment({
    required String courseId,
    required String paymentType,
    String? bank,
    String? voucherCode,
  }) async {
    final data = <String, dynamic>{
      'course_id': courseId,
      'payment_type': paymentType,
    };
    if (bank != null && bank.isNotEmpty) {
      data['bank'] = bank;
    }
    if (voucherCode != null && voucherCode.isNotEmpty) {
      data['voucher_code'] = voucherCode;
    }

    final response = await _apiService.post('/api/payments/charge', data: data);
    return response.data;
  }

  Future<Map<String, dynamic>> checkPaymentStatus(String paymentId) async {
    final response = await _apiService.get(
      '/api/payments/$paymentId/status',
      forceRefresh: true,
    );
    return response.data;
  }

  Future<Map<String, dynamic>> getPaymentUrl(String paymentId) async {
    final response = await _apiService.get(
      '/api/payments/$paymentId/pay',
      forceRefresh: true,
    );
    return response.data;
  }
}

final paymentServiceProvider = Provider<PaymentService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return PaymentService(apiService);
});
