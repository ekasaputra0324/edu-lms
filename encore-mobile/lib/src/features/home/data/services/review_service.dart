import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/review_model.dart';

class ReviewService {
  final ApiService _apiService;

  ReviewService(this._apiService);

  Future<List<ReviewModel>> getCourseReviews(String courseId) async {
    final response = await _apiService.get('/api/courses/$courseId/reviews');
    final list = response.data['data'] as List;
    return list.map((e) => ReviewModel.fromJson(e)).toList();
  }

  Future<ReviewModel> createReview({
    required String courseId,
    required int rating,
    required String comment,
  }) async {
    final response = await _apiService.post(
      '/api/courses/$courseId/reviews',
      data: {'rating': rating, 'comment': comment},
    );
    return ReviewModel.fromJson(response.data['data']);
  }

  Future<void> deleteReview(String reviewId) async {
    await _apiService.delete('/api/reviews/$reviewId');
  }
}

final reviewServiceProvider = Provider<ReviewService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return ReviewService(apiService);
});
