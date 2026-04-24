import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/my_voucher_model.dart';
import '../../../../shared/models/voucher_model.dart';

class VoucherService {
  final ApiService _apiService;

  VoucherService(this._apiService);

  Future<VoucherCheckResponse> checkVoucher({
    required String code,
    required String courseId,
  }) async {
    final response = await _apiService.post(
      '/api/vouchers/check',
      data: {'code': code, 'course_id': courseId},
    );
    return VoucherCheckResponse.fromJson(response.data['data']);
  }

  Future<List<MyVoucherModel>> getMyVouchers() async {
    final response = await _apiService.get('/api/my-vouchers');
    final data = response.data['data'];
    if (data is List) {
      return data
          .map((json) => MyVoucherModel.fromJson(json as Map<String, dynamic>))
          .toList();
    }
    return [];
  }
}

final voucherServiceProvider = Provider<VoucherService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return VoucherService(apiService);
});
