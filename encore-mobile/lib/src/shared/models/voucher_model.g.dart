// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'voucher_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

VoucherCheckResponse _$VoucherCheckResponseFromJson(
  Map<String, dynamic> json,
) => VoucherCheckResponse(
  voucher: json['voucher'] == null
      ? null
      : VoucherData.fromJson(json['voucher'] as Map<String, dynamic>),
  originalAmount: VoucherCheckResponse._toDouble(json['original_amount']),
  discountAmount: VoucherCheckResponse._toDouble(json['discount_amount']),
  finalAmount: VoucherCheckResponse._toDouble(json['final_amount']),
);

Map<String, dynamic> _$VoucherCheckResponseToJson(
  VoucherCheckResponse instance,
) => <String, dynamic>{
  if (instance.voucher?.toJson() case final value?) 'voucher': value,
  if (instance.originalAmount case final value?) 'original_amount': value,
  if (instance.discountAmount case final value?) 'discount_amount': value,
  if (instance.finalAmount case final value?) 'final_amount': value,
};

VoucherData _$VoucherDataFromJson(Map<String, dynamic> json) => VoucherData(
  id: json['id'].toString(),
  code: json['code'] as String?,
  discountValue: json['discount_value'] as String?,
  discountType: json['discount_type'] as String?,
);

Map<String, dynamic> _$VoucherDataToJson(VoucherData instance) =>
    <String, dynamic>{
      'id': instance.id,
      if (instance.code case final value?) 'code': value,
      if (instance.discountValue case final value?) 'discount_value': value,
      if (instance.discountType case final value?) 'discount_type': value,
    };
