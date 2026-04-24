import 'package:json_annotation/json_annotation.dart';

part 'payment_model.g.dart';

@JsonSerializable()
class PaymentModel {
  final String id;
  final String? method;
  final String? amount;
  final String? date;
  final String? status;
  @JsonKey(name: 'payment_gateway_id')
  final String? paymentGatewayId;

  PaymentModel({
    required this.id,
    this.method,
    this.amount,
    this.date,
    this.status,
    this.paymentGatewayId,
  });

  double get amountValue => double.tryParse(amount ?? '0') ?? 0;

  bool get isPaid => status?.toLowerCase() == 'paid' || status?.toLowerCase() == 'success';
  bool get isPending => status?.toLowerCase() == 'pending';

  factory PaymentModel.fromJson(Map<String, dynamic> json) =>
      _$PaymentModelFromJson(json);

  Map<String, dynamic> toJson() => _$PaymentModelToJson(this);
}
