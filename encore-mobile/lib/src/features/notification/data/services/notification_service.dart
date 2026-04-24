import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../core/network/dio_client.dart';
import '../../../../shared/models/notification_model.dart';

class NotificationService {
  final Dio _dio;

  NotificationService(this._dio);

  Future<List<NotificationModel>> getNotifications({int page = 1}) async {
    final response = await _dio.get('/api/notifications', queryParameters: {'page': page});
    final list = response.data['data']['data'] as List? ?? [];
    return list.map((json) => NotificationModel.fromJson(json)).toList();
  }

  Future<void> markRead(String id) async {
    await _dio.post('/api/notifications/$id/read');
  }

  Future<void> markAllRead() async {
    await _dio.post('/api/notifications/read-all');
  }

  Future<int> getUnreadCount() async {
    final response = await _dio.get('/api/notifications/unread-count');
    return response.data['data']['count'] ?? 0;
  }

  Future<void> registerDeviceToken(String token, String platform) async {
    await _dio.post('/api/device-tokens', data: {
      'token': token,
      'platform': platform,
    });
  }
}

final notificationServiceProvider = Provider<NotificationService>((ref) {
  return NotificationService(ref.watch(dioProvider));
});
