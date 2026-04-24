import 'package:json_annotation/json_annotation.dart';
import 'teaching_material_model.dart';
import 'tool_model.dart';

part 'video_model.g.dart';

@JsonSerializable()
class VideoModel {
  final String id;
  final String? name;
  final String? file;
  @JsonKey(name: 'hls_url')
  final String? hlsUrl;
  @JsonKey(name: 'bunny_video_id')
  final String? bunnyVideoId;
  @JsonKey(name: 'desc')
  final String? description;
  final List<ToolModel>? tools;
  @JsonKey(name: 'teaching_materials')
  final List<TeachingMaterialModel>? teachingMaterials;

  VideoModel({
    required this.id,
    this.name,
    this.file,
    this.hlsUrl,
    this.bunnyVideoId,
    this.description,
    this.tools,
    this.teachingMaterials,
  });

  /// Primary video URL — HLS first (same as web), fallback to MP4
  String? get videoUrl => hlsUrl ?? file;

  /// All available URLs to try in order
  List<String> get availableUrls => [
        if (hlsUrl != null) hlsUrl!,
        if (file != null) file!,
      ];

  /// Bunny Stream embed URL for WebView fallback
  String? get embedUrl => bunnyVideoId != null
      ? 'https://iframe.mediadelivery.net/embed/622524/$bunnyVideoId?autoplay=true&preload=true'
      : null;

  factory VideoModel.fromJson(Map<String, dynamic> json) =>
      _$VideoModelFromJson(json);

  Map<String, dynamic> toJson() => _$VideoModelToJson(this);
}
