import 'dart:io';
import 'package:firebase_messaging/firebase_messaging.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter_local_notifications/flutter_local_notifications.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../features/notification/data/services/notification_service.dart';
import '../../features/notification/presentation/providers/notification_provider.dart';
import '../navigation/navigation_service.dart';

class FcmService {
  static final FlutterLocalNotificationsPlugin _localNotifications =
      FlutterLocalNotificationsPlugin();

  static const _androidChannel = AndroidNotificationChannel(
    'encore_notifications',
    'Encore Notifications',
    description: 'Notifikasi dari Encore LMS',
    importance: Importance.high,
  );

  static Future<void> initialize(WidgetRef ref) async {
    final messaging = FirebaseMessaging.instance;

    // Request permission
    await messaging.requestPermission(
      alert: true,
      badge: true,
      sound: true,
    );

    // Setup local notifications for foreground
    await _setupLocalNotifications();

    // Get and register token
    final token = await messaging.getToken();
    debugPrint('FCM Token: ${token ?? "NULL (simulator tidak support FCM)"}');
    if (token != null) {
      await _registerToken(ref, token);
    } else {
      debugPrint('FCM: Skipping device token registration (no token available)');
    }

    // Token refresh
    messaging.onTokenRefresh.listen((newToken) {
      _registerToken(ref, newToken);
    });

    // Foreground messages
    FirebaseMessaging.onMessage.listen((message) {
      _showLocalNotification(message);
      // Refresh unread count
      ref.read(unreadCountProvider.notifier).fetch();
    });

    // Tap on notification (app in background)
    FirebaseMessaging.onMessageOpenedApp.listen((message) {
      _handleNotificationTap(message.data);
    });

    // Check if app was opened from notification (terminated)
    final initialMessage = await messaging.getInitialMessage();
    if (initialMessage != null) {
      _handleNotificationTap(initialMessage.data);
    }

    // Fetch initial unread count
    ref.read(unreadCountProvider.notifier).fetch();
  }

  static Future<void> _setupLocalNotifications() async {
    const androidInit = AndroidInitializationSettings('@mipmap/ic_launcher');
    const iosInit = DarwinInitializationSettings();
    const initSettings = InitializationSettings(android: androidInit, iOS: iosInit);

    await _localNotifications.initialize(
      initSettings,
      onDidReceiveNotificationResponse: (response) {
        // Navigate to notifications page on tap
        NavigationService.navigatorKey.currentContext != null
            ? NavigationService.navigateTo('/notifications')
            : null;
      },
    );

    // Create Android notification channel
    await _localNotifications
        .resolvePlatformSpecificImplementation<AndroidFlutterLocalNotificationsPlugin>()
        ?.createNotificationChannel(_androidChannel);
  }

  static void _showLocalNotification(RemoteMessage message) {
    final notification = message.notification;
    if (notification == null) return;

    _localNotifications.show(
      notification.hashCode,
      notification.title,
      notification.body,
      NotificationDetails(
        android: AndroidNotificationDetails(
          _androidChannel.id,
          _androidChannel.name,
          channelDescription: _androidChannel.description,
          icon: '@mipmap/ic_launcher',
        ),
        iOS: const DarwinNotificationDetails(),
      ),
    );
  }

  static Future<void> _registerToken(WidgetRef ref, String token) async {
    try {
      final platform = Platform.isIOS ? 'ios' : 'android';
      await ref.read(notificationServiceProvider).registerDeviceToken(token, platform);
    } catch (e) {
      debugPrint('Failed to register device token: $e');
    }
  }

  static void _handleNotificationTap(Map<String, dynamic> data) {
    // Navigate based on notification data
    final courseId = data['course_id'];
    if (courseId != null) {
      NavigationService.navigateTo('/course/$courseId');
      return;
    }
    NavigationService.navigateTo('/notifications');
  }
}

// Background message handler (must be top-level)
@pragma('vm:entry-point')
Future<void> firebaseMessagingBackgroundHandler(RemoteMessage message) async {
  // No-op: OS handles notification display in background
}
