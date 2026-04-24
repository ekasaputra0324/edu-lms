// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'my_voucher_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

MyVoucherModel _$MyVoucherModelFromJson(Map<String, dynamic> json) =>
    MyVoucherModel(
      id: json['id'].toString(),
      code: json['code'] as String?,
      discountType: json['discount_type'] as String?,
      discountValue: MyVoucherModel._toDoubleOrNull(json['discount_value']),
      minPurchase: MyVoucherModel._toDoubleOrNull(json['min_purchase']),
      maxDiscount: MyVoucherModel._toDoubleOrNull(json['max_discount']),
      isUsed: json['is_used'] as bool? ?? false,
      usedAt: json['used_at'] as String?,
      startDate: json['start_date'] as String?,
      endDate: json['end_date'] as String?,
      isActive: json['is_active'] as bool? ?? true,
      isAvailableFromApi: json['is_available'] as bool?,
      isNewUserOnly: json['is_new_user_only'] as bool? ?? false,
      terms: json['terms'] as String?,
      visibility: json['visibility'] as String?,
    );

Map<String, dynamic> _$MyVoucherModelToJson(MyVoucherModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      if (instance.code case final value?) 'code': value,
      if (instance.discountType case final value?) 'discount_type': value,
      if (instance.discountValue case final value?) 'discount_value': value,
      if (instance.minPurchase case final value?) 'min_purchase': value,
      if (instance.maxDiscount case final value?) 'max_discount': value,
      'is_used': instance.isUsed,
      if (instance.usedAt case final value?) 'used_at': value,
      if (instance.startDate case final value?) 'start_date': value,
      if (instance.endDate case final value?) 'end_date': value,
      'is_active': instance.isActive,
      if (instance.isAvailableFromApi case final value?) 'is_available': value,
      'is_new_user_only': instance.isNewUserOnly,
      if (instance.terms case final value?) 'terms': value,
      if (instance.visibility case final value?) 'visibility': value,
    };
