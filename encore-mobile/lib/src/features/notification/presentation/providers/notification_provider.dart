import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../../shared/models/notification_model.dart';
import '../../data/services/notification_service.dart';

class NotificationListState {
  final List<NotificationModel> notifications;
  final bool isLoading;
  final String? error;

  NotificationListState({
    this.notifications = const [],
    this.isLoading = false,
    this.error,
  });

  NotificationListState copyWith({
    List<NotificationModel>? notifications,
    bool? isLoading,
    String? error,
  }) {
    return NotificationListState(
      notifications: notifications ?? this.notifications,
      isLoading: isLoading ?? this.isLoading,
      error: error,
    );
  }
}

class NotificationListNotifier extends StateNotifier<NotificationListState> {
  final NotificationService _service;

  NotificationListNotifier(this._service) : super(NotificationListState());

  Future<void> loadNotifications() async {
    state = state.copyWith(isLoading: true, error: null);
    try {
      final list = await _service.getNotifications();
      state = state.copyWith(notifications: list, isLoading: false);
    } catch (e) {
      state = state.copyWith(isLoading: false, error: e.toString());
    }
  }

  Future<void> markRead(String id) async {
    try {
      await _service.markRead(id);
      final updated = state.notifications.map((n) {
        if (n.id == id) {
          return NotificationModel(
            id: n.id,
            userId: n.userId,
            title: n.title,
            body: n.body,
            type: n.type,
            data: n.data,
            readAt: DateTime.now(),
            createdAt: n.createdAt,
          );
        }
        return n;
      }).toList();
      state = state.copyWith(notifications: updated);
    } catch (_) {}
  }

  Future<void> markAllRead() async {
    try {
      await _service.markAllRead();
      final updated = state.notifications.map((n) {
        return NotificationModel(
          id: n.id,
          userId: n.userId,
          title: n.title,
          body: n.body,
          type: n.type,
          data: n.data,
          readAt: n.readAt ?? DateTime.now(),
          createdAt: n.createdAt,
        );
      }).toList();
      state = state.copyWith(notifications: updated);
    } catch (_) {}
  }
}

final notificationListProvider =
    StateNotifierProvider<NotificationListNotifier, NotificationListState>((ref) {
  return NotificationListNotifier(ref.watch(notificationServiceProvider));
});

class UnreadCountNotifier extends StateNotifier<int> {
  final NotificationService _service;

  UnreadCountNotifier(this._service) : super(0);

  Future<void> fetch() async {
    try {
      state = await _service.getUnreadCount();
    } catch (_) {}
  }

  void decrement() {
    if (state > 0) state = state - 1;
  }

  void reset() => state = 0;
}

final unreadCountProvider = StateNotifierProvider<UnreadCountNotifier, int>((ref) {
  return UnreadCountNotifier(ref.watch(notificationServiceProvider));
});
