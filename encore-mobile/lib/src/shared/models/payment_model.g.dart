// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'payment_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

PaymentModel _$PaymentModelFromJson(Map<String, dynamic> json) => PaymentModel(
  id: json['id'].toString(),
  method: json['method'] as String?,
  amount: json['amount'] as String?,
  date: json['date'] as String?,
  status: json['status'] as String?,
  paymentGatewayId: json['payment_gateway_id'] as String?,
);

Map<String, dynamic> _$PaymentModelToJson(
  PaymentModel instance,
) => <String, dynamic>{
  'id': instance.id,
  if (instance.method case final value?) 'method': value,
  if (instance.amount case final value?) 'amount': value,
  if (instance.date case final value?) 'date': value,
  if (instance.status case final value?) 'status': value,
  if (instance.paymentGatewayId case final value?) 'payment_gateway_id': value,
};
