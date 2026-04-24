// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'certificate_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

CertificateModel _$CertificateModelFromJson(Map<String, dynamic> json) =>
    CertificateModel(
      id: json['id'].toString(),
      userId: json['user_id']?.toString(),
      courseId: json['course_id']?.toString(),
      certificateNumber: json['certificate_number'] as String?,
      claimedAt: json['claimed_at'] as String?,
      course: CertificateModel._parseCourse(json['course']),
    );

Map<String, dynamic> _$CertificateModelToJson(
  CertificateModel instance,
) => <String, dynamic>{
  'id': instance.id,
  if (instance.userId case final value?) 'user_id': value,
  if (instance.courseId case final value?) 'course_id': value,
  if (instance.certificateNumber case final value?) 'certificate_number': value,
  if (instance.claimedAt case final value?) 'claimed_at': value,
  if (instance.course?.toJson() case final value?) 'course': value,
};
