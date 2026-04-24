import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';

class QuizService {
  final ApiService _apiService;

  QuizService(this._apiService);

  /// Get quiz with questions, options, and attempt history
  Future<Map<String, dynamic>> getQuiz(String quizId) async {
    final response = await _apiService.get('/api/quizzes/$quizId', forceRefresh: true);
    return response.data['data'] as Map<String, dynamic>;
  }

  /// Submit quiz answers and get score
  Future<Map<String, dynamic>> submitQuiz(
    String quizId,
    List<Map<String, dynamic>> answers, {
    String? startedAt,
  }) async {
    final response = await _apiService.post('/api/quizzes/$quizId/submit', data: {
      'answers': answers,
      if (startedAt != null) 'started_at': startedAt,
    });
    return response.data['data'] as Map<String, dynamic>;
  }

  /// Get attempt detail with correct answers
  Future<Map<String, dynamic>> getAttemptDetail(String quizId, String attemptId) async {
    final response = await _apiService.get('/api/quizzes/$quizId/attempts/$attemptId');
    return response.data['data'] as Map<String, dynamic>;
  }
}

final quizServiceProvider = Provider<QuizService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return QuizService(apiService);
});
