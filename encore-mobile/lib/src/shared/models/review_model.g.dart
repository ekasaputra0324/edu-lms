// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'review_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

ReviewModel _$ReviewModelFromJson(Map<String, dynamic> json) => ReviewModel(
  id: json['id'].toString(),
  userId: json['user_id']?.toString(),
  courseId: json['course_id']?.toString(),
  rating: (json['rating'] as num?)?.toInt(),
  comment: json['comment'] as String?,
  user: json['user'] == null
      ? null
      : UserModel.fromJson(json['user'] as Map<String, dynamic>),
  createdAt: json['created_at'] as String?,
);

Map<String, dynamic> _$ReviewModelToJson(ReviewModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      if (instance.userId case final value?) 'user_id': value,
      if (instance.courseId case final value?) 'course_id': value,
      if (instance.rating case final value?) 'rating': value,
      if (instance.comment case final value?) 'comment': value,
      if (instance.user?.toJson() case final value?) 'user': value,
      if (instance.createdAt case final value?) 'created_at': value,
    };
