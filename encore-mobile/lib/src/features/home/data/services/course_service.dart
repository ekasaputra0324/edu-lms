import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/course_model.dart';
import '../../../../shared/models/type_course_model.dart';
import '../../../../shared/models/api_response.dart';

class CourseService {
  final ApiService _apiService;

  CourseService(this._apiService);

  Future<PaginatedData<CourseModel>> getCourses({
    int page = 1,
    String? search,
    String? typeCourseId,
  }) async {
    final queryParams = <String, dynamic>{'page': page, 'per_page': 5};
    if (search != null && search.isNotEmpty) queryParams['search'] = search;
    if (typeCourseId != null) queryParams['type_courses_id'] = typeCourseId;

    final response = await _apiService.get('/api/courses', queryParameters: queryParams);
    return PaginatedData.fromJson(response.data['data'], CourseModel.fromJson);
  }

  Future<CourseModel> getCourseDetail(String courseId) async {
    final response = await _apiService.get('/api/courses/$courseId', forceRefresh: true);
    return CourseModel.fromJson(response.data['data']);
  }

  Future<List<TypeCourseModel>> getTypeCourses() async {
    final response = await _apiService.get('/api/type-courses');
    final list = response.data['data'] as List;
    return list.map((e) => TypeCourseModel.fromJson(e)).toList();
  }
}

final courseServiceProvider = Provider<CourseService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return CourseService(apiService);
});
