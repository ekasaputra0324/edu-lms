import 'package:json_annotation/json_annotation.dart';

part 'type_course_model.g.dart';

@JsonSerializable()
class TypeCourseModel {
  final String id;
  final String name;
  @JsonKey(name: 'courses_count')
  final int? coursesCount;

  TypeCourseModel({required this.id, required this.name, this.coursesCount});

  factory TypeCourseModel.fromJson(Map<String, dynamic> json) =>
      _$TypeCourseModelFromJson(json);

  Map<String, dynamic> toJson() => _$TypeCourseModelToJson(this);
}
