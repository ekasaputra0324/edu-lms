import 'package:json_annotation/json_annotation.dart';

part 'instructor_model.g.dart';

@JsonSerializable()
class InstructorModel {
  final String id;
  final String name;
  final String? role;
  final String? avatar;
  final String? bio;
  final String? expertise;
  final String? experience;
  final String? education;

  InstructorModel({
    required this.id,
    required this.name,
    this.role,
    this.avatar,
    this.bio,
    this.expertise,
    this.experience,
    this.education,
  });

  factory InstructorModel.fromJson(Map<String, dynamic> json) =>
      _$InstructorModelFromJson(json);

  Map<String, dynamic> toJson() => _$InstructorModelToJson(this);
}
