import 'dart:typed_data';
import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/transaction_model.dart';

class TransactionService {
  final ApiService _apiService;

  TransactionService(this._apiService);

  Future<List<TransactionModel>> getTransactions() async {
    final response = await _apiService.get('/api/transactions');
    final responseData = response.data;

    List list;
    if (responseData is Map) {
      final data = responseData['data'];
      if (data is List) {
        list = data;
      } else if (data is Map && data['data'] is List) {
        list = data['data'] as List;
      } else {
        return [];
      }
    } else if (responseData is List) {
      list = responseData;
    } else {
      return [];
    }

    return list
        .whereType<Map<String, dynamic>>()
        .map((e) => TransactionModel.fromJson(e))
        .toList();
  }

  Future<TransactionModel> getTransactionDetail(String transactionId) async {
    final response = await _apiService.get('/api/transactions/$transactionId');
    final data = response.data['data'];
    return TransactionModel.fromJson(data as Map<String, dynamic>);
  }

  Future<String> sendReceipt(String transactionId, {Uint8List? pdfBytes}) async {
    if (pdfBytes != null) {
      final formData = FormData.fromMap({
        'receipt': MultipartFile.fromBytes(
          pdfBytes,
          filename: 'Nota_EduGaeni_TRX-$transactionId.pdf',
          contentType: DioMediaType('application', 'pdf'),
        ),
      });
      final response = await _apiService.postMultipart(
        '/api/transactions/$transactionId/send-receipt',
        data: formData,
      );
      return response.data['message'] as String? ?? 'Nota berhasil dikirim ke email';
    }
    final response = await _apiService.post('/api/transactions/$transactionId/send-receipt');
    return response.data['message'] as String? ?? 'Nota berhasil dikirim';
  }
}

final transactionServiceProvider = Provider<TransactionService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return TransactionService(apiService);
});
