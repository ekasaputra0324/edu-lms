// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'user_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

UserModel _$UserModelFromJson(Map<String, dynamic> json) => UserModel(
  id: json['id'].toString(),
  name: json['name'] as String,
  email: json['email'] as String,
  role: json['role'] as String?,
  numberPhone: json['number_phone'] as String?,
  address: json['address'] as String?,
  occupation: json['occupation'] as String?,
  birthDate: json['birth_date'] as String?,
  photoUrl: json['photo_url'] as String?,
  googleId: json['google_id'] as String?,
  createdAt: json['created_at'] as String?,
  updatedAt: json['updated_at'] as String?,
  leveling: UserModel._levelingFromJson(json['leveling']),
);

Map<String, dynamic> _$UserModelToJson(UserModel instance) => <String, dynamic>{
  'id': instance.id,
  'name': instance.name,
  'email': instance.email,
  if (instance.role case final value?) 'role': value,
  if (instance.numberPhone case final value?) 'number_phone': value,
  if (instance.address case final value?) 'address': value,
  if (instance.occupation case final value?) 'occupation': value,
  if (instance.birthDate case final value?) 'birth_date': value,
  if (instance.photoUrl case final value?) 'photo_url': value,
  if (instance.googleId case final value?) 'google_id': value,
  if (instance.createdAt case final value?) 'created_at': value,
  if (instance.updatedAt case final value?) 'updated_at': value,
  if (instance.leveling case final value?) 'leveling': value,
};
