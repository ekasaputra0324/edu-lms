import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:intl/intl.dart';
import '../../../auth/presentation/providers/auth_provider.dart';

class ProfileInformationView extends ConsumerWidget {
  const ProfileInformationView({super.key});

  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final user = ref.watch(authProvider).user;

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(icon: const Icon(Icons.arrow_back, color: _darkText), onPressed: () => context.pop()),
        title: const Text('Informasi Profil', style: TextStyle(color: _darkText, fontWeight: FontWeight.w600, fontFamily: 'Poppins', fontSize: 18)),
        centerTitle: true,
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(20),
        child: Column(
          children: [
            _infoItem('Nama', user?.name ?? '-'),
            _infoItem('Email', user?.email ?? '-'),
            _infoItem('No. Telepon', user?.numberPhone ?? '-'),
            _infoItem('Alamat', user?.address ?? '-'),
            _infoItem('Pekerjaan', user?.occupation ?? '-'),
            _infoItem('Tanggal Lahir', _formatDate(user?.birthDate)),
          ],
        ),
      ),
    );
  }

  String _formatDate(String? dateStr) {
    if (dateStr == null || dateStr.isEmpty) return '-';
    try {
      final parsed = DateTime.parse(dateStr);
      return DateFormat('d MMMM yyyy', 'id_ID').format(parsed);
    } catch (_) {
      return dateStr;
    }
  }

  Widget _infoItem(String label, String value) {
    return Container(
      width: double.infinity,
      margin: const EdgeInsets.only(bottom: 16),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFFF9FAFB),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label, style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins')),
          const SizedBox(height: 4),
          Text(value, style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w500, color: _darkText, fontFamily: 'Poppins')),
        ],
      ),
    );
  }
}
