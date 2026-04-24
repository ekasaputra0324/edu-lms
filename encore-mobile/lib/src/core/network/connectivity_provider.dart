import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'dart:io';
import 'dart:async';

/// Network connectivity status
enum ConnectivityStatus {
  online,
  offline,
  unknown,
}

/// Connectivity state notifier
class ConnectivityNotifier extends StateNotifier<ConnectivityStatus> {
  Timer? _timer;
  bool _isChecking = false;

  ConnectivityNotifier() : super(ConnectivityStatus.unknown) {
    _checkConnectivity();
    _startPeriodicCheck();
  }

  /// Start periodic connectivity check (setiap 10 detik)
  void _startPeriodicCheck() {
    _timer = Timer.periodic(const Duration(seconds: 10), (_) {
      _checkConnectivity();
    });
  }

  /// Check connectivity status
  Future<void> _checkConnectivity() async {
    if (_isChecking) return;

    _isChecking = true;
    try {
      final result = await InternetAddress.lookup('google.com')
          .timeout(const Duration(seconds: 3));

      if (result.isNotEmpty && result[0].rawAddress.isNotEmpty) {
        if (state != ConnectivityStatus.online) {
          print('✅ Network status: ONLINE');
          state = ConnectivityStatus.online;
        }
      } else {
        if (state != ConnectivityStatus.offline) {
          print('❌ Network status: OFFLINE');
          state = ConnectivityStatus.offline;
        }
      }
    } on SocketException catch (_) {
      if (state != ConnectivityStatus.offline) {
        print('❌ Network status: OFFLINE (Socket exception)');
        state = ConnectivityStatus.offline;
      }
    } catch (e) {
      if (state != ConnectivityStatus.offline) {
        print('❌ Network status: OFFLINE (Error: $e)');
        state = ConnectivityStatus.offline;
      }
    } finally {
      _isChecking = false;
    }
  }

  /// Force check connectivity immediately
  Future<void> checkNow() async {
    await _checkConnectivity();
  }

  /// Check if currently online
  bool get isOnline => state == ConnectivityStatus.online;

  /// Check if currently offline
  bool get isOffline => state == ConnectivityStatus.offline;

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }
}

/// Provider untuk connectivity status
final connectivityProvider =
    StateNotifierProvider<ConnectivityNotifier, ConnectivityStatus>((ref) {
  return ConnectivityNotifier();
});

/// Provider untuk check apakah online (convenience)
final isOnlineProvider = Provider<bool>((ref) {
  final status = ref.watch(connectivityProvider);
  return status == ConnectivityStatus.online;
});

/// Provider untuk check apakah offline (convenience)
final isOfflineProvider = Provider<bool>((ref) {
  final status = ref.watch(connectivityProvider);
  return status == ConnectivityStatus.offline;
});
