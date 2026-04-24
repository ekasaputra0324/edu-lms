import 'package:json_annotation/json_annotation.dart';
import 'package:intl/intl.dart';
import 'course_model.dart';

part 'certificate_model.g.dart';

@JsonSerializable()
class CertificateModel {
  final String id;
  @JsonKey(name: 'user_id')
  final String? userId;
  @JsonKey(name: 'course_id')
  final String? courseId;
  @JsonKey(name: 'certificate_number')
  final String? certificateNumber;
  @JsonKey(name: 'claimed_at')
  final String? claimedAt;
  @JsonKey(fromJson: _parseCourse)
  final CourseModel? course;

  CertificateModel({
    required this.id,
    this.userId,
    this.courseId,
    this.certificateNumber,
    this.claimedAt,
    this.course,
  });

  String get formattedClaimedAt {
    if (claimedAt == null) return '-';
    try {
      final parsed = DateTime.parse(claimedAt!);
      return DateFormat('d MMMM yyyy', 'id_ID').format(parsed);
    } catch (_) {
      return claimedAt!;
    }
  }

  factory CertificateModel.fromJson(Map<String, dynamic> json) =>
      _$CertificateModelFromJson(json);

  Map<String, dynamic> toJson() => _$CertificateModelToJson(this);

  static CourseModel? _parseCourse(dynamic value) {
    if (value == null || value is! Map<String, dynamic>) return null;
    try {
      return CourseModel.fromJson(value);
    } catch (_) {
      return null;
    }
  }
}
