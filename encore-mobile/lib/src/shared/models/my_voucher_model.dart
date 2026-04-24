import 'package:json_annotation/json_annotation.dart';

part 'my_voucher_model.g.dart';

@JsonSerializable()
class MyVoucherModel {
  final String id;
  final String? code;
  @JsonKey(name: 'discount_type')
  final String? discountType;
  @JsonKey(name: 'discount_value', fromJson: _toDoubleOrNull)
  final double? discountValue;
  @JsonKey(name: 'min_purchase', fromJson: _toDoubleOrNull)
  final double? minPurchase;
  @JsonKey(name: 'max_discount', fromJson: _toDoubleOrNull)
  final double? maxDiscount;
  @JsonKey(name: 'is_used')
  final bool isUsed;
  @JsonKey(name: 'used_at')
  final String? usedAt;
  @JsonKey(name: 'start_date')
  final String? startDate;
  @JsonKey(name: 'end_date')
  final String? endDate;
  @JsonKey(name: 'is_active')
  final bool isActive;
  @JsonKey(name: 'is_available')
  final bool? isAvailableFromApi;
  @JsonKey(name: 'is_new_user_only')
  final bool isNewUserOnly;
  final String? terms;
  final String? visibility;

  MyVoucherModel({
    required this.id,
    this.code,
    this.discountType,
    this.discountValue,
    this.minPurchase,
    this.maxDiscount,
    this.isUsed = false,
    this.usedAt,
    this.startDate,
    this.endDate,
    this.isActive = true,
    this.isAvailableFromApi,
    this.isNewUserOnly = false,
    this.terms,
    this.visibility,
  });

  bool get isExpired {
    if (endDate == null) return false;
    final end = DateTime.tryParse(endDate!);
    if (end == null) return false;
    return end.isBefore(DateTime.now());
  }

  bool get isAvailable => isAvailableFromApi ?? (!isUsed && !isExpired && isActive);

  String get discountLabel {
    if (discountType == 'percentage') {
      return '${discountValue?.toStringAsFixed(0) ?? '0'}%';
    }
    final val = discountValue ?? 0;
    if (val >= 1000) {
      return 'Rp ${formatNumber(val)}';
    }
    return 'Rp ${val.toStringAsFixed(0)}';
  }

  static String formatNumber(double value) {
    final intVal = value.toInt();
    final str = intVal.toString();
    final buffer = StringBuffer();
    for (var i = 0; i < str.length; i++) {
      if (i > 0 && (str.length - i) % 3 == 0) buffer.write('.');
      buffer.write(str[i]);
    }
    return buffer.toString();
  }

  String get minPurchaseLabel {
    if (minPurchase == null || minPurchase! <= 0) return '';
    return 'Rp ${formatNumber(minPurchase!)}';
  }

  factory MyVoucherModel.fromJson(Map<String, dynamic> json) =>
      _$MyVoucherModelFromJson(json);

  Map<String, dynamic> toJson() => _$MyVoucherModelToJson(this);

  static double? _toDoubleOrNull(dynamic value) {
    if (value == null) return null;
    if (value is num) return value.toDouble();
    if (value is String) return double.tryParse(value);
    return null;
  }
}
