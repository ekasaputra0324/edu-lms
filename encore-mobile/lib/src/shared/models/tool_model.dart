import 'package:json_annotation/json_annotation.dart';

part 'tool_model.g.dart';

@JsonSerializable()
class ToolModel {
  final String id;
  final String name;

  ToolModel({required this.id, required this.name});

  factory ToolModel.fromJson(Map<String, dynamic> json) =>
      _$ToolModelFromJson(json);

  Map<String, dynamic> toJson() => _$ToolModelToJson(this);
}
