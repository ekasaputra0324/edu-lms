import 'package:json_annotation/json_annotation.dart';
import 'leveling_model.dart';

part 'user_model.g.dart';

@JsonSerializable()
class UserModel {
  final String id;
  final String name;
  final String email;
  final String? role;
  @JsonKey(name: 'number_phone')
  final String? numberPhone;
  final String? address;
  final String? occupation;
  @JsonKey(name: 'birth_date')
  final String? birthDate;
  @JsonKey(name: 'photo_url')
  final String? photoUrl;
  @JsonKey(name: 'google_id')
  final String? googleId;
  @JsonKey(name: 'created_at')
  final String? createdAt;
  @JsonKey(name: 'updated_at')
  final String? updatedAt;
  @JsonKey(fromJson: _levelingFromJson)
  final LevelingModel? leveling;

  UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.role,
    this.numberPhone,
    this.address,
    this.occupation,
    this.birthDate,
    this.photoUrl,
    this.googleId,
    this.createdAt,
    this.updatedAt,
    this.leveling,
  });

  factory UserModel.fromJson(Map<String, dynamic> json) =>
      _$UserModelFromJson(json);

  Map<String, dynamic> toJson() => _$UserModelToJson(this);

  static LevelingModel? _levelingFromJson(dynamic json) {
    if (json == null) return null;
    return LevelingModel.fromJson(json as Map<String, dynamic>);
  }
}
