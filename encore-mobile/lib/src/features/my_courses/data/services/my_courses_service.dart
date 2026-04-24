import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/course_model.dart';

class MyCoursesService {
  final ApiService _apiService;

  MyCoursesService(this._apiService);

  Future<List<CourseModel>> getMyCourses() async {
    final response = await _apiService.get('/api/my-courses', queryParameters: {'per_page': 100}, forceRefresh: true);
    final responseData = response.data;

    List list;
    if (responseData is List) {
      list = responseData;
    } else if (responseData is Map) {
      final data = responseData['data'];
      if (data is List) {
        list = data;
      } else if (data is Map && data['data'] is List) {
        list = data['data'] as List;
      } else {
        return [];
      }
    } else {
      return [];
    }

    // Each item is a transaction with a nested 'course' object
    return list
        .whereType<Map<String, dynamic>>()
        .where((e) => e['course'] is Map<String, dynamic>)
        .map((e) => CourseModel.fromJson(e['course'] as Map<String, dynamic>))
        .toList();
  }

  Future<CourseModel> getMyCourseDetail(String courseId) async {
    final response = await _apiService.get('/api/my-courses/$courseId');
    return CourseModel.fromJson(response.data['data']['course']);
  }
}

final myCoursesServiceProvider = Provider<MyCoursesService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return MyCoursesService(apiService);
});
