import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/course_model.dart';
import '../../../../shared/models/type_course_model.dart';
import '../../../../shared/models/api_response.dart';
import '../../data/services/course_service.dart';

// Selected type course filter
final selectedTypeCourseProvider = StateProvider<String?>((ref) => null);

// Search query
final searchQueryProvider = StateProvider<String>((ref) => '');

// Type courses list
final typeCoursesProvider = FutureProvider<List<TypeCourseModel>>((ref) async {
  final service = ref.watch(courseServiceProvider);
  return await service.getTypeCourses();
});

// Courses list (paginated)
final coursesProvider = FutureProvider.family<PaginatedData<CourseModel>, int>((ref, page) async {
  final service = ref.watch(courseServiceProvider);
  final typeCourseId = ref.watch(selectedTypeCourseProvider);
  final search = ref.watch(searchQueryProvider);

  return await service.getCourses(
    page: page,
    search: search.isNotEmpty ? search : null,
    typeCourseId: typeCourseId,
  );
});

// Featured courses (first 5, no filters)
final featuredCoursesProvider = FutureProvider<List<CourseModel>>((ref) async {
  final service = ref.watch(courseServiceProvider);
  final result = await service.getCourses(page: 1);
  return result.data.take(5).toList();
});

// Popular courses (filtered by type/search)
final popularCoursesProvider = FutureProvider<List<CourseModel>>((ref) async {
  final service = ref.watch(courseServiceProvider);
  final typeCourseId = ref.watch(selectedTypeCourseProvider);
  final search = ref.watch(searchQueryProvider);

  final result = await service.getCourses(
    page: 1,
    search: search.isNotEmpty ? search : null,
    typeCourseId: typeCourseId,
  );
  return result.data;
});

// Course detail
final courseDetailProvider = FutureProvider.family<CourseModel, String>((ref, courseId) async {
  final service = ref.watch(courseServiceProvider);
  return await service.getCourseDetail(courseId);
});
