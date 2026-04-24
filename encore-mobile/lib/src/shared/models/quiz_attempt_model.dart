import 'package:json_annotation/json_annotation.dart';

part 'quiz_attempt_model.g.dart';

@JsonSerializable()
class QuizAttemptModel {
  final String id;
  final int score;
  @JsonKey(name: 'correct_count')
  final int correctCount;
  @JsonKey(name: 'total_questions')
  final int totalQuestions;
  @JsonKey(name: 'completed_at')
  final String? completedAt;

  QuizAttemptModel({
    required this.id,
    required this.score,
    required this.correctCount,
    required this.totalQuestions,
    this.completedAt,
  });

  factory QuizAttemptModel.fromJson(Map<String, dynamic> json) =>
      _$QuizAttemptModelFromJson(json);

  Map<String, dynamic> toJson() => _$QuizAttemptModelToJson(this);
}
