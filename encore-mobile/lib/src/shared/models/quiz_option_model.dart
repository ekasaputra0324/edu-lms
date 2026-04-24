import 'package:json_annotation/json_annotation.dart';

part 'quiz_option_model.g.dart';

@JsonSerializable()
class QuizOptionModel {
  final String id;
  final String label;
  final String text;
  @JsonKey(name: 'is_correct')
  final bool? isCorrect;

  QuizOptionModel({
    required this.id,
    required this.label,
    required this.text,
    this.isCorrect,
  });

  factory QuizOptionModel.fromJson(Map<String, dynamic> json) =>
      _$QuizOptionModelFromJson(json);

  Map<String, dynamic> toJson() => _$QuizOptionModelToJson(this);
}
