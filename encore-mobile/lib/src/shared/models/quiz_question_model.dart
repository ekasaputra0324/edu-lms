import 'package:json_annotation/json_annotation.dart';
import 'quiz_option_model.dart';

part 'quiz_question_model.g.dart';

@JsonSerializable()
class QuizQuestionModel {
  final String id;
  final String question;
  final String? image;
  final int? order;
  final List<QuizOptionModel>? options;

  QuizQuestionModel({
    required this.id,
    required this.question,
    this.image,
    this.order,
    this.options,
  });

  List<QuizOptionModel> get displayOptions => options ?? [];

  factory QuizQuestionModel.fromJson(Map<String, dynamic> json) =>
      _$QuizQuestionModelFromJson(json);

  Map<String, dynamic> toJson() => _$QuizQuestionModelToJson(this);
}
