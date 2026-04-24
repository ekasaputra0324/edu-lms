import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/user_model.dart';

class ProfileService {
  final ApiService _apiService;

  ProfileService(this._apiService);

  Future<UserModel> getProfile() async {
    final response = await _apiService.get('/api/profile');
    return UserModel.fromJson(response.data['data']);
  }

  Future<UserModel> updateProfile({
    String? name,
    String? numberPhone,
    String? address,
    String? occupation,
    String? birthDate,
  }) async {
    final data = <String, dynamic>{};
    if (name != null) data['name'] = name;
    if (numberPhone != null) data['number_phone'] = numberPhone;
    if (address != null) data['address'] = address;
    if (occupation != null) data['occupation'] = occupation;
    if (birthDate != null) data['birth_date'] = birthDate;

    final response = await _apiService.put('/api/profile', data: data);
    return UserModel.fromJson(response.data['data']);
  }

  Future<UserModel> updatePhoto(String filePath) async {
    final formData = FormData.fromMap({
      'photo': await MultipartFile.fromFile(filePath),
    });
    final response = await _apiService.postMultipart('/api/profile/photo', data: formData);
    return UserModel.fromJson(response.data['data']);
  }
}

final profileServiceProvider = Provider<ProfileService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return ProfileService(apiService);
});
