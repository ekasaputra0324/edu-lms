import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/my_voucher_model.dart';
import '../../../home/data/services/voucher_service.dart';

final myVouchersProvider = FutureProvider<List<MyVoucherModel>>((ref) async {
  final service = ref.watch(voucherServiceProvider);
  return await service.getMyVouchers();
});
