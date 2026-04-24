import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/material_model.dart';
import '../../../../shared/models/video_model.dart';
import '../../../../shared/models/tool_model.dart';

class MaterialService {
  final ApiService _apiService;

  MaterialService(this._apiService);

  Future<List<MaterialModel>> getCourseMaterials(String courseId) async {
    final response = await _apiService.get('/api/courses/$courseId/materials', forceRefresh: true);
    final list = response.data['data']['materials'] as List;
    return list.map((e) => MaterialModel.fromJson(e)).toList();
  }

  Future<MaterialModel> getMaterialDetail(String materialId) async {
    final response = await _apiService.get('/api/materials/$materialId');
    return MaterialModel.fromJson(response.data['data']);
  }

  Future<VideoModel> getVideoDetail(String videoId) async {
    final response = await _apiService.get('/api/videos/$videoId');
    return VideoModel.fromJson(response.data['data']['video']);
  }

  Future<void> markVideoWatched(String videoId) async {
    await _apiService.post('/api/videos/$videoId/watched');
  }

  Future<List<ToolModel>> getVideoTools(String videoId) async {
    final response = await _apiService.get('/api/videos/$videoId/tools');
    final list = response.data['data'] as List;
    return list.map((e) => ToolModel.fromJson(e)).toList();
  }
}

final materialServiceProvider = Provider<MaterialService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return MaterialService(apiService);
});
