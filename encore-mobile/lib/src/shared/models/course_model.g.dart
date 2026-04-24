// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'course_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

CourseModel _$CourseModelFromJson(Map<String, dynamic> json) => CourseModel(
  id: json['id'].toString(),
  title: json['title'] as String? ?? '',
  thumbnail: json['thumbnail'] as String?,
  description: json['desc'] as String?,
  typeCoursesId: json['type_courses_id']?.toString(),
  instructors: CourseModel._parseInstructors(json['instructors']),
  price: CourseModel._toStringOrNull(json['price']),
  discountPrice: CourseModel._toStringOrNull(json['discount_price']),
  datePublish: json['date_publish'] as String?,
  typeCourse: CourseModel._parseTypeCourse(json['type_course']),
  reviewsCount: CourseModel._toIntOrNull(json['reviews_count']),
  reviewsAvgRating: CourseModel._toStringOrNull(json['reviews_avg_rating']),
  duration: CourseModel._toStringOrNull(json['duration']),
  lessonsCount: CourseModel._toIntOrNull(json['lessons_count']),
  materialsCount: CourseModel._toIntOrNull(json['materials_count']),
  bookmarksCount: CourseModel._toIntOrNull(json['bookmarks_count']),
  materials: CourseModel._parseMaterials(json['materials']),
  reviews: CourseModel._parseReviews(json['reviews']),
  hasPurchased: json['has_purchased'] as bool?,
  level: json['level'] as String?,
  certificate: CourseModel._toBoolOrNull(json['certificate']),
  passingScore: CourseModel._toIntOrNull(json['passing_score']),
);

Map<String, dynamic> _$CourseModelToJson(
  CourseModel instance,
) => <String, dynamic>{
  'id': instance.id,
  'title': instance.title,
  if (instance.thumbnail case final value?) 'thumbnail': value,
  if (instance.description case final value?) 'desc': value,
  if (instance.typeCoursesId case final value?) 'type_courses_id': value,
  'instructors': instance.instructors.map((e) => e.toJson()).toList(),
  if (instance.price case final value?) 'price': value,
  if (instance.discountPrice case final value?) 'discount_price': value,
  if (instance.datePublish case final value?) 'date_publish': value,
  if (instance.typeCourse?.toJson() case final value?) 'type_course': value,
  if (instance.reviewsCount case final value?) 'reviews_count': value,
  if (instance.reviewsAvgRating case final value?) 'reviews_avg_rating': value,
  if (instance.duration case final value?) 'duration': value,
  if (instance.lessonsCount case final value?) 'lessons_count': value,
  if (instance.materialsCount case final value?) 'materials_count': value,
  if (instance.bookmarksCount case final value?) 'bookmarks_count': value,
  if (instance.materials?.map((e) => e.toJson()).toList() case final value?)
    'materials': value,
  if (instance.reviews?.map((e) => e.toJson()).toList() case final value?)
    'reviews': value,
  if (instance.hasPurchased case final value?) 'has_purchased': value,
  if (instance.level case final value?) 'level': value,
  if (instance.certificate case final value?) 'certificate': value,
  if (instance.passingScore case final value?) 'passing_score': value,
};
