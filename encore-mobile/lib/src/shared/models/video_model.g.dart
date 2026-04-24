// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'video_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

VideoModel _$VideoModelFromJson(Map<String, dynamic> json) => VideoModel(
  id: json['id'].toString(),
  name: json['name'] as String?,
  file: json['file'] as String?,
  hlsUrl: json['hls_url'] as String?,
  bunnyVideoId: json['bunny_video_id'] as String?,
  description: json['desc'] as String?,
  tools: (json['tools'] as List<dynamic>?)
      ?.map((e) => ToolModel.fromJson(e as Map<String, dynamic>))
      .toList(),
  teachingMaterials: (json['teaching_materials'] as List<dynamic>?)
      ?.map((e) => TeachingMaterialModel.fromJson(e as Map<String, dynamic>))
      .toList(),
);

Map<String, dynamic> _$VideoModelToJson(VideoModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      if (instance.name case final value?) 'name': value,
      if (instance.file case final value?) 'file': value,
      if (instance.hlsUrl case final value?) 'hls_url': value,
      if (instance.bunnyVideoId case final value?) 'bunny_video_id': value,
      if (instance.description case final value?) 'desc': value,
      if (instance.tools?.map((e) => e.toJson()).toList() case final value?)
        'tools': value,
      if (instance.teachingMaterials?.map((e) => e.toJson()).toList()
          case final value?)
        'teaching_materials': value,
    };
