// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'quiz_option_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

QuizOptionModel _$QuizOptionModelFromJson(Map<String, dynamic> json) =>
    QuizOptionModel(
      id: json['id'].toString(),
      label: json['label'] as String,
      text: json['text'] as String,
      isCorrect: json['is_correct'] as bool?,
    );

Map<String, dynamic> _$QuizOptionModelToJson(QuizOptionModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'label': instance.label,
      'text': instance.text,
      if (instance.isCorrect case final value?) 'is_correct': value,
    };
