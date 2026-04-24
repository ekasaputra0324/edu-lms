import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/user_model.dart';
import '../../data/services/profile_service.dart';

final profileProvider = FutureProvider<UserModel>((ref) async {
  final service = ref.watch(profileServiceProvider);
  return await service.getProfile();
});
