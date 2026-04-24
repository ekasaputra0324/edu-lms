// GENERATED CODE - DO NOT MODIFY BY HAND

part of 'transaction_model.dart';

// **************************************************************************
// JsonSerializableGenerator
// **************************************************************************

TransactionModel _$TransactionModelFromJson(Map<String, dynamic> json) =>
    TransactionModel(
      id: json['id'].toString(),
      userId: json['user_id']?.toString(),
      courseId: json['course_id']?.toString(),
      paymentId: json['payment_id']?.toString(),
      voucherId: json['voucher_id']?.toString(),
      date: json['date'] as String?,
      grandTotal: TransactionModel._toStringOrNull(json['grand_total']),
      discountAmount: TransactionModel._toStringOrNull(json['discount_amount']),
      applyVoucher: TransactionModel._toBoolOrNull(json['apply_voucher']),
      course: TransactionModel._parseCourse(json['course']),
      payment: TransactionModel._parsePayment(json['payment']),
      voucher: TransactionModel._parseVoucher(json['voucher']),
    );

Map<String, dynamic> _$TransactionModelToJson(TransactionModel instance) =>
    <String, dynamic>{
      'id': instance.id,
      if (instance.userId case final value?) 'user_id': value,
      if (instance.courseId case final value?) 'course_id': value,
      if (instance.paymentId case final value?) 'payment_id': value,
      if (instance.voucherId case final value?) 'voucher_id': value,
      if (instance.date case final value?) 'date': value,
      if (instance.grandTotal case final value?) 'grand_total': value,
      if (instance.discountAmount case final value?) 'discount_amount': value,
      if (instance.applyVoucher case final value?) 'apply_voucher': value,
      if (instance.course?.toJson() case final value?) 'course': value,
      if (instance.payment?.toJson() case final value?) 'payment': value,
      if (instance.voucher?.toJson() case final value?) 'voucher': value,
    };
