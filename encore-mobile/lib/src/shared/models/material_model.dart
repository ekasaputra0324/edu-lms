import 'package:json_annotation/json_annotation.dart';
import 'quiz_model.dart';
import 'video_model.dart';

part 'material_model.g.dart';

@JsonSerializable()
class MaterialModel {
  final String id;
  final String name;
  @JsonKey(defaultValue: 'video')
  final String type;
  final String? section;
  final int? order;
  @JsonKey(name: 'is_locked')
  final bool? isLocked;
  @JsonKey(name: 'is_watched')
  final bool? isWatched;
  @JsonKey(name: 'is_completed')
  final bool? isCompleted;
  @JsonKey(name: 'best_score')
  final int? bestScore;
  final VideoModel? video;
  final QuizModel? quiz;

  MaterialModel({
    required this.id,
    required this.name,
    this.type = 'video',
    this.section,
    this.order,
    this.isLocked,
    this.isWatched,
    this.isCompleted,
    this.bestScore,
    this.video,
    this.quiz,
  });

  bool get isQuiz => type == 'quiz';
  bool get isVideo => type == 'video';

  /// Whether this material is done (video watched or quiz completed)
  bool get isDone {
    if (isQuiz) return isCompleted ?? false;
    return isWatched ?? false;
  }

  factory MaterialModel.fromJson(Map<String, dynamic> json) =>
      _$MaterialModelFromJson(json);

  Map<String, dynamic> toJson() => _$MaterialModelToJson(this);
}
