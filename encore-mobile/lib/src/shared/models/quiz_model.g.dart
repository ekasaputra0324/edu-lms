// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'quiz_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

QuizModel _$QuizModelFromJson(Map<String, dynamic> json) => QuizModel(
  id: json['id'].toString(),
  title: json['title'] as String,
  description: json['description'] as String?,
  timeLimitMinutes: (json['time_limit_minutes'] as num?)?.toInt(),
  questions: (json['questions'] as List<dynamic>?)
      ?.map((e) => QuizQuestionModel.fromJson(e as Map<String, dynamic>))
      .toList(),
);

Map<String, dynamic> _$QuizModelToJson(QuizModel instance) => <String, dynamic>{
  'id': instance.id,
  'title': instance.title,
  if (instance.description case final value?) 'description': value,
  if (instance.timeLimitMinutes case final value?) 'time_limit_minutes': value,
  if (instance.questions?.map((e) => e.toJson()).toList() case final value?)
    'questions': value,
};
