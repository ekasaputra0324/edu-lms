import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:path_provider/path_provider.dart';
import '../../../../core/config/app_config.dart';
import '../../../../core/network/api_service.dart';
import '../../../../core/storage/token_storage.dart';
import '../../../../shared/models/certificate_model.dart';

class CertificateService {
  final ApiService _apiService;
  final TokenStorage _tokenStorage;

  CertificateService(this._apiService, this._tokenStorage);

  Future<List<CertificateModel>> getCertificates() async {
    final response = await _apiService.get('/api/certificates', forceRefresh: true);
    final data = response.data['data'];

    List list;
    if (data is List) {
      list = data;
    } else if (data is Map && data['data'] is List) {
      list = data['data'] as List;
    } else {
      return [];
    }

    return list
        .whereType<Map<String, dynamic>>()
        .map((e) => CertificateModel.fromJson(e))
        .toList();
  }

  Future<CertificateModel> getCertificateDetail(String id) async {
    final response = await _apiService.get('/api/certificates/$id');
    return CertificateModel.fromJson(response.data['data'] as Map<String, dynamic>);
  }

  Future<void> claimCertificate(String courseId) async {
    final response = await _apiService.post('/api/certificates/claim/$courseId');
    final body = response.data;
    if (body is Map && body['success'] == false) {
      throw Exception(body['message'] ?? 'Gagal mengklaim sertifikat');
    }
  }

  Future<String> downloadCertificate(String id, String certNumber) async {
    final dir = await getTemporaryDirectory();
    final safeName = certNumber.replaceAll(RegExp(r'[^a-zA-Z0-9\-]'), '_');
    final filePath = '${dir.path}/sertifikat_$safeName.pdf';

    // Dio terpisah tanpa cache/offline interceptor agar download binary tidak corrupt
    final downloadDio = Dio(BaseOptions(
      baseUrl: AppConfig.baseUrl,
      connectTimeout: const Duration(seconds: 30),
      receiveTimeout: const Duration(seconds: 60),
    ));

    final token = await _tokenStorage.getToken();
    debugPrint('Download cert ID=$id, token=${token != null ? "${token.substring(0, 20)}..." : "NULL"}');

    if (token == null) {
      throw Exception('Token tidak ditemukan. Silakan login ulang.');
    }

    await downloadDio.download(
      '/api/certificates/$id/download',
      filePath,
      options: Options(
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ),
    );

    debugPrint('Download complete: $filePath');
    return filePath;
  }
}

final certificateServiceProvider = Provider<CertificateService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  final tokenStorage = ref.watch(tokenStorageProvider);
  return CertificateService(apiService, tokenStorage);
});
