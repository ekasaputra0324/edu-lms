import 'package:json_annotation/json_annotation.dart';
import 'quiz_question_model.dart';

part 'quiz_model.g.dart';

@JsonSerializable()
class QuizModel {
  final String id;
  final String title;
  final String? description;
  @JsonKey(name: 'time_limit_minutes')
  final int? timeLimitMinutes;
  final List<QuizQuestionModel>? questions;

  QuizModel({
    required this.id,
    required this.title,
    this.description,
    this.timeLimitMinutes,
    this.questions,
  });

  List<QuizQuestionModel> get displayQuestions => questions ?? [];

  factory QuizModel.fromJson(Map<String, dynamic> json) =>
      _$QuizModelFromJson(json);

  Map<String, dynamic> toJson() => _$QuizModelToJson(this);
}
