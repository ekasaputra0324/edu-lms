// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'quiz_attempt_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

QuizAttemptModel _$QuizAttemptModelFromJson(Map<String, dynamic> json) =>
    QuizAttemptModel(
      id: json['id'].toString(),
      score: (json['score'] as num).toInt(),
      correctCount: (json['correct_count'] as num).toInt(),
      totalQuestions: (json['total_questions'] as num).toInt(),
      completedAt: json['completed_at'] as String?,
    );

Map<String, dynamic> _$QuizAttemptModelToJson(QuizAttemptModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'score': instance.score,
      'correct_count': instance.correctCount,
      'total_questions': instance.totalQuestions,
      if (instance.completedAt case final value?) 'completed_at': value,
    };
