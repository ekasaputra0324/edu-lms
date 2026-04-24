// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'quiz_question_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

QuizQuestionModel _$QuizQuestionModelFromJson(Map<String, dynamic> json) =>
    QuizQuestionModel(
      id: json['id'].toString(),
      question: json['question'] as String,
      image: json['image'] as String?,
      order: (json['order'] as num?)?.toInt(),
      options: (json['options'] as List<dynamic>?)
          ?.map((e) => QuizOptionModel.fromJson(e as Map<String, dynamic>))
          .toList(),
    );

Map<String, dynamic> _$QuizQuestionModelToJson(QuizQuestionModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'question': instance.question,
      if (instance.image case final value?) 'image': value,
      if (instance.order case final value?) 'order': value,
      if (instance.options?.map((e) => e.toJson()).toList() case final value?)
        'options': value,
    };
