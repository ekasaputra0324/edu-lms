import 'package:intl/intl.dart';
import 'package:json_annotation/json_annotation.dart';

part 'news_event_model.g.dart';

@JsonSerializable()
class NewsEventModel {
  final String id;
  final String title;
  final String? description;
  final String? thumbnail;
  final String? category; // 'news' or 'event'
  @JsonKey(name: 'link_name')
  final String? linkName;
  final String? link;
  @JsonKey(name: 'file_name')
  final String? fileName;
  final String? file;
  @JsonKey(name: 'event_date')
  final String? eventDate;
  @JsonKey(name: 'created_at')
  final String? createdAt;

  NewsEventModel({
    required this.id,
    required this.title,
    this.description,
    this.thumbnail,
    this.category,
    this.linkName,
    this.link,
    this.fileName,
    this.file,
    this.eventDate,
    this.createdAt,
  });

  bool get isEvent => category == 'event';
  String get displayCategory => isEvent ? 'Event' : 'Berita';

  String get formattedEventDate {
    if (eventDate == null) return '';
    try {
      final date = DateTime.parse(eventDate!);
      return DateFormat('d MMMM yyyy', 'id_ID').format(date);
    } catch (_) {
      return eventDate!;
    }
  }

  String get formattedCreatedAt {
    if (createdAt == null) return '';
    try {
      final date = DateTime.parse(createdAt!);
      return DateFormat('d MMMM yyyy', 'id_ID').format(date);
    } catch (_) {
      return createdAt!;
    }
  }

  /// Returns formatted event date, or created date as fallback
  String get displayDate {
    if (eventDate != null) return formattedEventDate;
    if (createdAt != null) return formattedCreatedAt;
    return '';
  }

  factory NewsEventModel.fromJson(Map<String, dynamic> json) =>
      _$NewsEventModelFromJson(json);

  Map<String, dynamic> toJson() => _$NewsEventModelToJson(this);
}
