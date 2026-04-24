import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../core/network/connectivity_provider.dart';

/// Offline banner widget yang muncul di top saat device offline
///
/// Usage:
/// ```dart
/// Scaffold(
///   body: Column(
///     children: [
///       OfflineBannerWidget(),
///       Expanded(child: YourContent()),
///     ],
///   ),
/// )
/// ```
class OfflineBannerWidget extends ConsumerWidget {
  const OfflineBannerWidget({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final isOffline = ref.watch(isOfflineProvider);

    if (!isOffline) {
      return const SizedBox.shrink();
    }

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
      decoration: BoxDecoration(
        color: Colors.orange.shade700,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.1),
            blurRadius: 4,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: SafeArea(
        bottom: false,
        child: Row(
          children: [
            Icon(
              Icons.wifi_off,
              color: Colors.white,
              size: 20,
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Text(
                'Anda sedang offline. Data ditampilkan dari cache.',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 13,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

/// Snackbar untuk notifikasi offline/online
class ConnectivitySnackbar {
  static void show(BuildContext context, bool isOnline) {
    final message = isOnline
        ? 'Koneksi internet tersambung kembali'
        : 'Tidak ada koneksi internet';

    final backgroundColor = isOnline ? Colors.green : Colors.orange.shade700;
    final icon = isOnline ? Icons.wifi : Icons.wifi_off;

    ScaffoldMessenger.of(context).hideCurrentSnackBar();
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Row(
          children: [
            Icon(icon, color: Colors.white, size: 20),
            const SizedBox(width: 12),
            Expanded(child: Text(message)),
          ],
        ),
        backgroundColor: backgroundColor,
        duration: Duration(seconds: isOnline ? 2 : 4),
        behavior: SnackBarBehavior.floating,
      ),
    );
  }
}
