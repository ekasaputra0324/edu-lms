// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'instructor_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

InstructorModel _$InstructorModelFromJson(Map<String, dynamic> json) =>
    InstructorModel(
      id: json['id'].toString(),
      name: json['name'] as String,
      role: json['role'] as String?,
      avatar: json['avatar'] as String?,
      bio: json['bio'] as String?,
      expertise: json['expertise'] as String?,
      experience: json['experience'] as String?,
      education: json['education'] as String?,
    );

Map<String, dynamic> _$InstructorModelToJson(InstructorModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'name': instance.name,
      if (instance.role case final value?) 'role': value,
      if (instance.avatar case final value?) 'avatar': value,
      if (instance.bio case final value?) 'bio': value,
      if (instance.expertise case final value?) 'expertise': value,
      if (instance.experience case final value?) 'experience': value,
      if (instance.education case final value?) 'education': value,
    };
