import 'package:json_annotation/json_annotation.dart';
import 'package:intl/intl.dart';
import 'course_model.dart';
import 'payment_model.dart';
import 'voucher_model.dart';

part 'transaction_model.g.dart';

@JsonSerializable()
class TransactionModel {
  final String id;
  @JsonKey(name: 'user_id')
  final String? userId;
  @JsonKey(name: 'course_id')
  final String? courseId;
  @JsonKey(name: 'payment_id')
  final String? paymentId;
  @JsonKey(name: 'voucher_id')
  final String? voucherId;
  final String? date;
  @JsonKey(name: 'grand_total', fromJson: _toStringOrNull)
  final String? grandTotal;
  @JsonKey(name: 'discount_amount', fromJson: _toStringOrNull)
  final String? discountAmount;
  @JsonKey(name: 'apply_voucher', fromJson: _toBoolOrNull)
  final bool? applyVoucher;
  @JsonKey(fromJson: _parseCourse)
  final CourseModel? course;
  @JsonKey(fromJson: _parsePayment)
  final PaymentModel? payment;
  @JsonKey(fromJson: _parseVoucher)
  final VoucherData? voucher;

  TransactionModel({
    required this.id,
    this.userId,
    this.courseId,
    this.paymentId,
    this.voucherId,
    this.date,
    this.grandTotal,
    this.discountAmount,
    this.applyVoucher,
    this.course,
    this.payment,
    this.voucher,
  });

  double get grandTotalValue => double.tryParse(grandTotal ?? '0') ?? 0;
  double get discountAmountValue => double.tryParse(discountAmount ?? '0') ?? 0;
  bool get hasVoucher => applyVoucher == true && voucher != null;

  String get formattedDate {
    if (date == null) return '-';
    try {
      final parsed = DateTime.parse(date!);
      return DateFormat('d MMMM yyyy', 'id_ID').format(parsed);
    } catch (_) {
      return date!;
    }
  }

  String get statusLabel {
    switch (payment?.status?.toLowerCase()) {
      case 'paid':
      case 'success':
        return 'Berhasil';
      case 'pending':
        return 'Menunggu';
      case 'failed':
        return 'Gagal';
      case 'expired':
        return 'Kedaluwarsa';
      default:
        return payment?.status ?? '-';
    }
  }

  factory TransactionModel.fromJson(Map<String, dynamic> json) =>
      _$TransactionModelFromJson(json);

  Map<String, dynamic> toJson() => _$TransactionModelToJson(this);

  static String? _toStringOrNull(dynamic value) {
    if (value == null) return null;
    return value.toString();
  }

  static bool? _toBoolOrNull(dynamic value) {
    if (value == null) return null;
    if (value is bool) return value;
    if (value is int) return value == 1;
    if (value is String) return value == '1' || value.toLowerCase() == 'true';
    return null;
  }

  static CourseModel? _parseCourse(dynamic value) {
    if (value == null || value is! Map<String, dynamic>) return null;
    try {
      return CourseModel.fromJson(value);
    } catch (_) {
      return null;
    }
  }

  static PaymentModel? _parsePayment(dynamic value) {
    if (value == null || value is! Map<String, dynamic>) return null;
    try {
      return PaymentModel.fromJson(value);
    } catch (_) {
      return null;
    }
  }

  static VoucherData? _parseVoucher(dynamic value) {
    if (value == null || value is! Map<String, dynamic>) return null;
    try {
      return VoucherData.fromJson(value);
    } catch (_) {
      return null;
    }
  }
}
