import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/certificate_model.dart';
import '../../../../shared/models/course_model.dart';
import '../../../../shared/models/material_model.dart';
import '../../data/services/my_courses_service.dart';
import '../../data/services/material_service.dart';
import '../../data/services/certificate_service.dart';

final myCoursesProvider = FutureProvider<List<CourseModel>>((ref) async {
  final service = ref.watch(myCoursesServiceProvider);
  return await service.getMyCourses();
});

final myCourseDetailProvider = FutureProvider.family<CourseModel, String>((ref, courseId) async {
  final service = ref.watch(myCoursesServiceProvider);
  return await service.getMyCourseDetail(courseId);
});

final courseMaterialsProvider = FutureProvider.family<List<MaterialModel>, String>((ref, courseId) async {
  final service = ref.watch(materialServiceProvider);
  return await service.getCourseMaterials(courseId);
});

final certificatesProvider = FutureProvider<List<CertificateModel>>((ref) async {
  final service = ref.watch(certificateServiceProvider);
  return await service.getCertificates();
});

final certificateDetailProvider = FutureProvider.family<CertificateModel, String>((ref, id) async {
  final service = ref.watch(certificateServiceProvider);
  return await service.getCertificateDetail(id);
});
