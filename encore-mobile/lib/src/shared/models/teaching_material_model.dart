import 'package:json_annotation/json_annotation.dart';

part 'teaching_material_model.g.dart';

@JsonSerializable()
class TeachingMaterialModel {
  final String id;
  final String name;
  final String type;
  final String? url;
  final String? file;

  TeachingMaterialModel({
    required this.id,
    required this.name,
    required this.type,
    this.url,
    this.file,
  });

  String? get downloadUrl => url ?? file;

  factory TeachingMaterialModel.fromJson(Map<String, dynamic> json) =>
      _$TeachingMaterialModelFromJson(json);

  Map<String, dynamic> toJson() => _$TeachingMaterialModelToJson(this);
}
