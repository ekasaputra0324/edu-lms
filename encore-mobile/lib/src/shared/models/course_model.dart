import 'package:json_annotation/json_annotation.dart';
import 'instructor_model.dart';
import 'material_model.dart';
import 'review_model.dart';
import 'type_course_model.dart';

part 'course_model.g.dart';

@JsonSerializable()
class CourseModel {
  final String id;
  @JsonKey(defaultValue: '')
  final String title;
  final String? thumbnail;
  @JsonKey(name: 'desc')
  final String? description;
  @JsonKey(name: 'type_courses_id')
  final String? typeCoursesId;
  @JsonKey(fromJson: _parseInstructors, defaultValue: [])
  final List<InstructorModel> instructors;
  @JsonKey(fromJson: _toStringOrNull)
  final String? price;
  @JsonKey(name: 'discount_price', fromJson: _toStringOrNull)
  final String? discountPrice;
  @JsonKey(name: 'date_publish')
  final String? datePublish;
  @JsonKey(name: 'type_course', fromJson: _parseTypeCourse)
  final TypeCourseModel? typeCourse;
  @JsonKey(name: 'reviews_count', fromJson: _toIntOrNull)
  final int? reviewsCount;
  @JsonKey(name: 'reviews_avg_rating', fromJson: _toStringOrNull)
  final String? reviewsAvgRating;
  @JsonKey(fromJson: _toStringOrNull)
  final String? duration;
  @JsonKey(name: 'lessons_count', fromJson: _toIntOrNull)
  final int? lessonsCount;
  @JsonKey(name: 'materials_count', fromJson: _toIntOrNull)
  final int? materialsCount;
  @JsonKey(name: 'bookmarks_count', fromJson: _toIntOrNull)
  final int? bookmarksCount;
  @JsonKey(fromJson: _parseMaterials)
  final List<MaterialModel>? materials;
  @JsonKey(fromJson: _parseReviews)
  final List<ReviewModel>? reviews;
  @JsonKey(name: 'has_purchased')
  final bool? hasPurchased;
  final String? level;
  @JsonKey(fromJson: _toBoolOrNull)
  final bool? certificate;
  @JsonKey(name: 'passing_score', fromJson: _toIntOrNull)
  final int? passingScore;

  CourseModel({
    required this.id,
    required this.title,
    this.thumbnail,
    this.description,
    this.typeCoursesId,
    this.instructors = const [],
    this.price,
    this.discountPrice,
    this.datePublish,
    this.typeCourse,
    this.reviewsCount,
    this.reviewsAvgRating,
    this.duration,
    this.lessonsCount,
    this.materialsCount,
    this.bookmarksCount,
    this.materials,
    this.reviews,
    this.hasPurchased,
    this.level,
    this.certificate,
    this.passingScore,
  });

  // Backward-compat: first instructor
  InstructorModel? get instructor => instructors.isNotEmpty ? instructors.first : null;

  // Convenience getters
  String? get instructorName => instructor?.name;
  String? get instructorRole => instructor?.role;
  String? get instructorAvatar => instructor?.avatar;

  /// All instructor names joined (e.g. "John, Jane")
  String? get allInstructorNames =>
      instructors.isNotEmpty ? instructors.map((i) => i.name).join(', ') : null;

  double get rating => double.tryParse(reviewsAvgRating ?? '0') ?? 0;
  double get priceValue => double.tryParse(price ?? '0') ?? 0;
  double? get discountPriceValue {
    if (discountPrice == null) return null;
    final v = double.tryParse(discountPrice!);
    return (v != null && v > 0 && v < priceValue) ? v : null;
  }
  bool get hasDiscount => discountPriceValue != null;
  double get finalPrice => discountPriceValue ?? priceValue;
  int get discountPercent {
    if (!hasDiscount) return 0;
    return (((priceValue - discountPriceValue!) / priceValue) * 100).round();
  }
  String get displayDuration => duration ?? '0 Jam';
  int get displayLessonsCount => lessonsCount ?? 0;
  int get displayBookmarksCount => bookmarksCount ?? 0;
  bool get isPurchased => hasPurchased ?? false;
  bool get hasCertificate => certificate ?? false;
  String? get displayLevel {
    switch (level) {
      case 'beginner':
        return 'Pemula';
      case 'intermediate':
        return 'Menengah';
      case 'advanced':
        return 'Mahir';
      default:
        return null;
    }
  }
  List<MaterialModel> get displayMaterials => materials ?? [];
  List<ReviewModel> get displayReviews => reviews ?? [];

  factory CourseModel.fromJson(Map<String, dynamic> json) =>
      _$CourseModelFromJson(json);

  Map<String, dynamic> toJson() => _$CourseModelToJson(this);

  // Safe type converters for API responses that may send mixed types
  static String? _toStringOrNull(dynamic value) {
    if (value == null) return null;
    return value.toString();
  }

  static int? _toIntOrNull(dynamic value) {
    if (value == null) return null;
    if (value is int) return value;
    if (value is num) return value.toInt();
    if (value is String) return int.tryParse(value);
    return null;
  }

  static bool? _toBoolOrNull(dynamic value) {
    if (value == null) return null;
    if (value is bool) return value;
    if (value is int) return value == 1;
    if (value is String) return value == '1' || value.toLowerCase() == 'true';
    return null;
  }

  static List<InstructorModel> _parseInstructors(dynamic json) {
    if (json == null || json is! List) return [];
    try {
      return json
          .whereType<Map<String, dynamic>>()
          .map((e) => InstructorModel.fromJson(e))
          .toList();
    } catch (_) {
      return [];
    }
  }

  static TypeCourseModel? _parseTypeCourse(dynamic value) {
    if (value == null) return null;
    if (value is Map<String, dynamic>) {
      try {
        return TypeCourseModel.fromJson(value);
      } catch (_) {
        return null;
      }
    }
    return null;
  }

  static List<MaterialModel>? _parseMaterials(dynamic json) {
    if (json == null || json is! List) return null;
    try {
      return json
          .whereType<Map<String, dynamic>>()
          .map((e) => MaterialModel.fromJson(e))
          .toList();
    } catch (_) {
      return null;
    }
  }

  static List<ReviewModel>? _parseReviews(dynamic json) {
    if (json == null || json is! List) return null;
    try {
      return json
          .whereType<Map<String, dynamic>>()
          .map((e) => ReviewModel.fromJson(e))
          .toList();
    } catch (_) {
      return null;
    }
  }
}
