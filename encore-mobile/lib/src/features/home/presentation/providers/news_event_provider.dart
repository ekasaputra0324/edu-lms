import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/news_event_model.dart';
import '../../data/services/news_event_service.dart';

final newsEventsProvider = FutureProvider<List<NewsEventModel>>((ref) async {
  final service = ref.watch(newsEventServiceProvider);
  return await service.getNewsEvents();
});

final newsEventDetailProvider = FutureProvider.family<NewsEventModel, String>((ref, id) async {
  final service = ref.watch(newsEventServiceProvider);
  return await service.getNewsEventDetail(id);
});
