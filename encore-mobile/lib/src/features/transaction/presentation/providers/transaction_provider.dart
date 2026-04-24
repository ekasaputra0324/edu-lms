import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/transaction_model.dart';
import '../../data/services/transaction_service.dart';

enum TransactionFilter { all, pending, expired, success, failed }

final transactionFilterProvider = StateProvider<TransactionFilter>((ref) => TransactionFilter.all);

final transactionsProvider = FutureProvider<List<TransactionModel>>((ref) async {
  final service = ref.watch(transactionServiceProvider);
  return await service.getTransactions();
});

final filteredTransactionsProvider = Provider<AsyncValue<List<TransactionModel>>>((ref) {
  final filter = ref.watch(transactionFilterProvider);
  final transactionsAsync = ref.watch(transactionsProvider);

  return transactionsAsync.whenData((transactions) {
    if (filter == TransactionFilter.all) return transactions;

    return transactions.where((tx) {
      final status = tx.payment?.status?.toLowerCase();
      switch (filter) {
        case TransactionFilter.pending:
          return status == 'pending';
        case TransactionFilter.expired:
          return status == 'expired';
        case TransactionFilter.success:
          return status == 'paid' || status == 'success';
        case TransactionFilter.failed:
          return status == 'failed';
        case TransactionFilter.all:
          return true;
      }
    }).toList();
  });
});

final transactionDetailProvider = FutureProvider.family<TransactionModel, String>((ref, id) async {
  final service = ref.watch(transactionServiceProvider);
  return await service.getTransactionDetail(id);
});
