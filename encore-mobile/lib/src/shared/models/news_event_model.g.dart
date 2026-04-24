// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'news_event_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

NewsEventModel _$NewsEventModelFromJson(Map<String, dynamic> json) =>
    NewsEventModel(
      id: json['id'].toString(),
      title: json['title'] as String,
      description: json['description'] as String?,
      thumbnail: json['thumbnail'] as String?,
      category: json['category'] as String?,
      linkName: json['link_name'] as String?,
      link: json['link'] as String?,
      fileName: json['file_name'] as String?,
      file: json['file'] as String?,
      eventDate: json['event_date'] as String?,
      createdAt: json['created_at'] as String?,
    );

Map<String, dynamic> _$NewsEventModelToJson(NewsEventModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      'title': instance.title,
      if (instance.description case final value?) 'description': value,
      if (instance.thumbnail case final value?) 'thumbnail': value,
      if (instance.category case final value?) 'category': value,
      if (instance.linkName case final value?) 'link_name': value,
      if (instance.link case final value?) 'link': value,
      if (instance.fileName case final value?) 'file_name': value,
      if (instance.file case final value?) 'file': value,
      if (instance.eventDate case final value?) 'event_date': value,
      if (instance.createdAt case final value?) 'created_at': value,
    };
