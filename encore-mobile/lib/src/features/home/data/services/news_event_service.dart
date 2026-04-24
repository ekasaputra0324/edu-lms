import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/api_service.dart';
import '../../../../shared/models/news_event_model.dart';

class NewsEventService {
  final ApiService _apiService;

  NewsEventService(this._apiService);

  Future<List<NewsEventModel>> getNewsEvents() async {
    final response = await _apiService.get('/api/news-events');
    final paginated = response.data['data'];
    final list = paginated['data'] as List;
    return list.map((e) => NewsEventModel.fromJson(e as Map<String, dynamic>)).toList();
  }

  Future<NewsEventModel> getNewsEventDetail(String id) async {
    final response = await _apiService.get('/api/news-events/$id');
    return NewsEventModel.fromJson(response.data['data'] as Map<String, dynamic>);
  }
}

final newsEventServiceProvider = Provider<NewsEventService>((ref) {
  final apiService = ref.watch(apiServiceProvider);
  return NewsEventService(apiService);
});
