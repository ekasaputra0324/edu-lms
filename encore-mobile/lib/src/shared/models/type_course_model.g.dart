// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'type_course_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TypeCourseModel _$TypeCourseModelFromJson(Map<String, dynamic> json) =>
    TypeCourseModel(
      id: json['id'].toString(),
      name: json['name'] as String,
      coursesCount: (json['courses_count'] as num?)?.toInt(),
    );

Map<String, dynamic> _$TypeCourseModelToJson(TypeCourseModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      if (instance.coursesCount case final value?) 'courses_count': value,
    };
