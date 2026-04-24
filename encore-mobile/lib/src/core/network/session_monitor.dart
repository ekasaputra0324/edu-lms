import 'dart:async';
import 'package:flutter/widgets.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../navigation/navigation_service.dart';
import '../../features/auth/presentation/providers/auth_provider.dart';
import 'api_service.dart';
import 'api_exception.dart';

/// Monitors session validity by periodically checking the API.
/// Redirects to login immediately when session is expired.
class SessionMonitor extends ConsumerStatefulWidget {
  final Widget child;

  const SessionMonitor({super.key, required this.child});

  @override
  ConsumerState<SessionMonitor> createState() => _SessionMonitorState();
}

class _SessionMonitorState extends ConsumerState<SessionMonitor>
    with WidgetsBindingObserver {
  Timer? _timer;
  static const _checkInterval = Duration(minutes: 5);

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    _startTimer();
  }

  @override
  void dispose() {
    _timer?.cancel();
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }

  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      // App came back to foreground — check session immediately
      _checkSession();
      _startTimer();
    } else if (state == AppLifecycleState.paused) {
      _timer?.cancel();
    }
  }

  void _startTimer() {
    _timer?.cancel();
    _timer = Timer.periodic(_checkInterval, (_) => _checkSession());
  }

  Future<void> _checkSession() async {
    final isAuthenticated = ref.read(authProvider).isAuthenticated;
    if (!isAuthenticated) return;

    try {
      final apiService = ref.read(apiServiceProvider);
      await apiService.get('/api/profile');
    } on ApiException catch (e) {
      if (e.statusCode == 401) {
        // Session expired — interceptor already handles logout + redirect,
        // but in case it didn't fire (cached response, etc.), force it:
        _forceLogout();
      }
    } on NetworkException {
      // No internet — don't logout, just skip
    } catch (_) {
      // Other errors — ignore
    }
  }

  void _forceLogout() {
    final isStillAuthenticated = ref.read(authProvider).isAuthenticated;
    if (!isStillAuthenticated) return; // Already logged out by interceptor

    ref.read(authProvider.notifier).logout();
    NavigationService.navigateToLogin();
  }

  @override
  Widget build(BuildContext context) {
    return widget.child;
  }
}
