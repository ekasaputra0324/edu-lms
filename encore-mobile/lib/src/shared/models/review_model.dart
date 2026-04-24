import 'package:json_annotation/json_annotation.dart';
import 'user_model.dart';

part 'review_model.g.dart';

@JsonSerializable()
class ReviewModel {
  final String id;
  @JsonKey(name: 'user_id')
  final String? userId;
  @JsonKey(name: 'course_id')
  final String? courseId;
  final int? rating;
  final String? comment;
  final UserModel? user;
  @JsonKey(name: 'created_at')
  final String? createdAt;

  ReviewModel({
    required this.id,
    this.userId,
    this.courseId,
    this.rating,
    this.comment,
    this.user,
    this.createdAt,
  });

  factory ReviewModel.fromJson(Map<String, dynamic> json) =>
      _$ReviewModelFromJson(json);

  Map<String, dynamic> toJson() => _$ReviewModelToJson(this);
}
