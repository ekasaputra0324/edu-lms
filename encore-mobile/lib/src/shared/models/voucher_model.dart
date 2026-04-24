import 'package:json_annotation/json_annotation.dart';

part 'voucher_model.g.dart';

@JsonSerializable()
class VoucherCheckResponse {
  final VoucherData? voucher;
  @JsonKey(name: 'original_amount', fromJson: _toDouble)
  final double? originalAmount;
  @JsonKey(name: 'discount_amount', fromJson: _toDouble)
  final double? discountAmount;
  @JsonKey(name: 'final_amount', fromJson: _toDouble)
  final double? finalAmount;

  VoucherCheckResponse({
    this.voucher,
    this.originalAmount,
    this.discountAmount,
    this.finalAmount,
  });

  double get discountValue => discountAmount ?? 0;
  double get finalValue => finalAmount ?? 0;

  factory VoucherCheckResponse.fromJson(Map<String, dynamic> json) =>
      _$VoucherCheckResponseFromJson(json);

  Map<String, dynamic> toJson() => _$VoucherCheckResponseToJson(this);

  static double? _toDouble(dynamic value) {
    if (value == null) return null;
    if (value is num) return value.toDouble();
    if (value is String) return double.tryParse(value);
    return null;
  }
}

@JsonSerializable()
class VoucherData {
  final String id;
  final String? code;
  @JsonKey(name: 'discount_value')
  final String? discountValue;
  @JsonKey(name: 'discount_type')
  final String? discountType;

  VoucherData({required this.id, this.code, this.discountValue, this.discountType});

  factory VoucherData.fromJson(Map<String, dynamic> json) =>
      _$VoucherDataFromJson(json);

  Map<String, dynamic> toJson() => _$VoucherDataToJson(this);
}
