// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'teaching_material_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TeachingMaterialModel _$TeachingMaterialModelFromJson(
  Map<String, dynamic> json,
) => TeachingMaterialModel(
  id: json['id'].toString(),
  name: json['name'] as String,
  type: json['type'] as String,
  url: json['url'] as String?,
  file: json['file'] as String?,
);

Map<String, dynamic> _$TeachingMaterialModelToJson(
  TeachingMaterialModel instance,
) => <String, dynamic>{
  'id': instance.id,
  'name': instance.name,
  'type': instance.type,
  if (instance.url case final value?) 'url': value,
  if (instance.file case final value?) 'file': value,
};
