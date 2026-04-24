class LevelInfo {
  final String name;
  final String color;
  final String gradient;
  final int min;

  LevelInfo({
    required this.name,
    required this.color,
    required this.gradient,
    required this.min,
  });

  factory LevelInfo.fromJson(Map<String, dynamic> json) => LevelInfo(
        name: json['name'] as String,
        color: json['color'] as String,
        gradient: json['gradient'] as String? ?? '',
        min: (json['min'] as num).toInt(),
      );
}

class LevelingModel {
  final int coursesCompleted;
  final LevelInfo level;
  final LevelInfo? nextLevel;
  final int levelProgress;
  final bool isMaxLevel;

  LevelingModel({
    required this.coursesCompleted,
    required this.level,
    this.nextLevel,
    required this.levelProgress,
    required this.isMaxLevel,
  });

  factory LevelingModel.fromJson(Map<String, dynamic> json) => LevelingModel(
        coursesCompleted: (json['courses_completed'] as num).toInt(),
        level: LevelInfo.fromJson(json['level'] as Map<String, dynamic>),
        nextLevel: json['next_level'] != null
            ? LevelInfo.fromJson(json['next_level'] as Map<String, dynamic>)
            : null,
        levelProgress: (json['level_progress'] as num).toInt(),
        isMaxLevel: json['is_max_level'] as bool,
      );
}
