import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../data/services/payment_service.dart';

class PaymentState {
  final bool isLoading;
  final String? error;
  final bool isSuccess;
  final Map<String, dynamic>? result;
  final String? snapToken;
  final String? clientKey;
  final String? paymentId;

  // Core API charge fields
  final String? paymentType;
  final String? vaNumber;
  final String? expiryTime;
  final String? bank;
  final String? billKey;
  final String? billerCode;
  final int? grandTotal;

  PaymentState({
    this.isLoading = false,
    this.error,
    this.isSuccess = false,
    this.result,
    this.snapToken,
    this.clientKey,
    this.paymentId,
    this.paymentType,
    this.vaNumber,
    this.expiryTime,
    this.bank,
    this.billKey,
    this.billerCode,
    this.grandTotal,
  });

  PaymentState copyWith({
    bool? isLoading,
    String? error,
    bool? isSuccess,
    Map<String, dynamic>? result,
    String? snapToken,
    String? clientKey,
    String? paymentId,
    String? paymentType,
    String? vaNumber,
    String? expiryTime,
    String? bank,
    String? billKey,
    String? billerCode,
    int? grandTotal,
  }) {
    return PaymentState(
      isLoading: isLoading ?? this.isLoading,
      error: error,
      isSuccess: isSuccess ?? this.isSuccess,
      result: result ?? this.result,
      snapToken: snapToken ?? this.snapToken,
      clientKey: clientKey ?? this.clientKey,
      paymentId: paymentId ?? this.paymentId,
      paymentType: paymentType ?? this.paymentType,
      vaNumber: vaNumber ?? this.vaNumber,
      expiryTime: expiryTime ?? this.expiryTime,
      bank: bank ?? this.bank,
      billKey: billKey ?? this.billKey,
      billerCode: billerCode ?? this.billerCode,
      grandTotal: grandTotal ?? this.grandTotal,
    );
  }

  bool get requiresPaymentGateway => snapToken != null && clientKey != null;
  bool get requiresCoreApiPayment => paymentType != null && (vaNumber != null || billKey != null);
}

class PaymentNotifier extends StateNotifier<PaymentState> {
  final PaymentService _service;

  PaymentNotifier(this._service) : super(PaymentState());

  Future<bool> createPayment({
    required String courseId,
    required String method,
    String? voucherCode,
  }) async {
    state = state.copyWith(isLoading: true, error: null, isSuccess: false);
    try {
      final result = await _service.createPayment(
        courseId: courseId,
        method: method,
        voucherCode: voucherCode,
      );

      final data = result['data'] as Map<String, dynamic>?;
      final snapToken = data?['snap_token'] as String?;
      final clientKey = data?['client_key'] as String?;
      final paymentId = data?['payment_id']?.toString();

      if (snapToken != null) {
        // Requires Midtrans payment
        state = state.copyWith(
          isLoading: false,
          isSuccess: false,
          result: result,
          snapToken: snapToken,
          clientKey: clientKey,
          paymentId: paymentId,
        );
        return true;
      } else {
        // Free (voucher 100%) — already success
        state = state.copyWith(isLoading: false, isSuccess: true, result: result);
        return true;
      }
    } catch (e) {
      state = state.copyWith(isLoading: false, error: e.toString());
      return false;
    }
  }

  Future<bool> chargePayment({
    required String courseId,
    required String paymentType,
    String? bank,
    String? voucherCode,
  }) async {
    state = state.copyWith(isLoading: true, error: null, isSuccess: false);
    try {
      final result = await _service.chargePayment(
        courseId: courseId,
        paymentType: paymentType,
        bank: bank,
        voucherCode: voucherCode,
      );

      final data = result['data'] as Map<String, dynamic>?;
      if (data == null) {
        state = state.copyWith(isLoading: false, error: 'Invalid response');
        return false;
      }

      final pId = data['payment_id']?.toString();
      final pType = data['payment_type'] as String?;

      // Check if free (voucher 100%)
      if (pId == null && data['payment'] != null) {
        state = state.copyWith(isLoading: false, isSuccess: true, result: result);
        return true;
      }

      state = PaymentState(
        isLoading: false,
        result: result,
        paymentId: pId,
        paymentType: pType,
        bank: data['bank'] as String?,
        vaNumber: data['va_number'] as String?,
        expiryTime: data['expiry_time'] as String?,
        billKey: data['bill_key'] as String?,
        billerCode: data['biller_code'] as String?,
        grandTotal: data['grand_total'] as int?,
      );
      return true;
    } catch (e) {
      state = state.copyWith(isLoading: false, error: e.toString());
      return false;
    }
  }

  Future<String> checkPaymentStatus(String paymentId) async {
    try {
      final result = await _service.checkPaymentStatus(paymentId);
      final data = result['data'] as Map<String, dynamic>?;
      final status = data?['status'] as String? ?? 'pending';

      // Log debug info if available
      final debug = data?['_debug'] as Map<String, dynamic>?;
      if (debug != null) {
        print('[PaymentStatus] payment_id=$paymentId status=$status '
            'midtrans_checked=${debug['midtrans_checked']} '
            'midtrans_status=${debug['midtrans_transaction_status']} '
            'error=${debug['midtrans_error']}');
      }

      return status;
    } catch (e) {
      print('[PaymentStatus] Exception checking payment $paymentId: $e');
      return 'unknown';
    }
  }

  void reset() => state = PaymentState();
}

final paymentProvider = StateNotifierProvider<PaymentNotifier, PaymentState>((ref) {
  final service = ref.watch(paymentServiceProvider);
  return PaymentNotifier(service);
});
