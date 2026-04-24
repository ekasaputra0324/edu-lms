import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/review_model.dart';
import '../../data/services/review_service.dart';

final courseReviewsProvider = FutureProvider.family<List<ReviewModel>, String>((ref, courseId) async {
  final service = ref.watch(reviewServiceProvider);
  return await service.getCourseReviews(courseId);
});
