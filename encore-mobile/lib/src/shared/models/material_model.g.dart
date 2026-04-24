// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'material_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

MaterialModel _$MaterialModelFromJson(Map<String, dynamic> json) =>
    MaterialModel(
      id: json['id'].toString(),
      name: json['name'] as String,
      type: json['type'] as String? ?? 'video',
      section: json['section'] as String?,
      order: (json['order'] as num?)?.toInt(),
      isLocked: json['is_locked'] as bool?,
      isWatched: json['is_watched'] as bool?,
      isCompleted: json['is_completed'] as bool?,
      bestScore: (json['best_score'] as num?)?.toInt(),
      video: json['video'] == null
          ? null
          : VideoModel.fromJson(json['video'] as Map<String, dynamic>),
      quiz: json['quiz'] == null
          ? null
          : QuizModel.fromJson(json['quiz'] as Map<String, dynamic>),
    );

Map<String, dynamic> _$MaterialModelToJson(MaterialModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      'type': instance.type,
      if (instance.section case final value?) 'section': value,
      if (instance.order case final value?) 'order': value,
      if (instance.isLocked case final value?) 'is_locked': value,
      if (instance.isWatched case final value?) 'is_watched': value,
      if (instance.isCompleted case final value?) 'is_completed': value,
      if (instance.bestScore case final value?) 'best_score': value,
      if (instance.video?.toJson() case final value?) 'video': value,
      if (instance.quiz?.toJson() case final value?) 'quiz': value,
    };
