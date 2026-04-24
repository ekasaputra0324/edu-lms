import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:url_launcher/url_launcher.dart';
import '../../../../core/config/app_config.dart';
import '../../../auth/presentation/providers/auth_provider.dart';
import '../../../auth/presentation/providers/login_provider.dart';
import '../providers/profile_provider.dart';
import '../widgets/profile_menu_item_widget.dart';

class ProfileView extends ConsumerWidget {
  const ProfileView({super.key});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  static Color _hexToColor(String hex) {
    hex = hex.replaceFirst('#', '');
    if (hex.length == 6) hex = 'FF$hex';
    return Color(int.parse(hex, radix: 16));
  }

  static LinearGradient _parseGradient(String gradient, String fallbackColor) {
    // Parse "linear-gradient(135deg, #color1, #color2)"
    final regex = RegExp(r'#([A-Fa-f0-9]{6})');
    final matches = regex.allMatches(gradient).toList();
    if (matches.length >= 2) {
      return LinearGradient(
        begin: Alignment.topLeft,
        end: Alignment.bottomRight,
        colors: [
          _hexToColor('#${matches[0].group(1)!}'),
          _hexToColor('#${matches[1].group(1)!}'),
        ],
      );
    }
    final c = _hexToColor(fallbackColor);
    return LinearGradient(colors: [c, c]);
  }

  static IconData _getLevelIcon(String levelName) {
    return switch (levelName.toLowerCase()) {
      'grandmaster' => Icons.local_fire_department,
      'master' => Icons.bolt,
      'diamond' => Icons.auto_awesome,
      'platinum' => Icons.workspace_premium,
      'gold' => Icons.emoji_events,
      'silver' => Icons.military_tech,
      'bronze' => Icons.star,
      _ => Icons.lightbulb_outline,
    };
  }

  static const _allTiers = [
    {'name': 'Pemula',      'min': 0,  'color': '#9ca3af', 'gradient': 'linear-gradient(135deg, #9ca3af, #d1d5db)',  'req': 'Mulai belajar'},
    {'name': 'Bronze',      'min': 1,  'color': '#CD7F32', 'gradient': 'linear-gradient(135deg, #CD7F32, #F59E0B)',  'req': '1 kursus selesai'},
    {'name': 'Silver',      'min': 3,  'color': '#A8A9AD', 'gradient': 'linear-gradient(135deg, #A8A9AD, #D1D5DB)',  'req': '3 kursus selesai'},
    {'name': 'Gold',        'min': 5,  'color': '#FFD700', 'gradient': 'linear-gradient(135deg, #FFD700, #FBBF24)',  'req': '5 kursus selesai'},
    {'name': 'Platinum',    'min': 8,  'color': '#00BECF', 'gradient': 'linear-gradient(135deg, #00BECF, #14B8A6)',  'req': '8 kursus selesai'},
    {'name': 'Diamond',     'min': 12, 'color': '#60A5FA', 'gradient': 'linear-gradient(135deg, #60A5FA, #38BDF8)',  'req': '12 kursus selesai'},
    {'name': 'Master',      'min': 18, 'color': '#A855F7', 'gradient': 'linear-gradient(135deg, #A855F7, #8B5CF6)',  'req': '18 kursus selesai'},
    {'name': 'Grandmaster', 'min': 25, 'color': '#EF4444', 'gradient': 'linear-gradient(135deg, #EF4444, #F97316)',  'req': '25 kursus selesai'},
  ];

  void _showLevelRoadmap(BuildContext context, dynamic leveling) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => Container(
        constraints: BoxConstraints(
          maxHeight: MediaQuery.of(context).size.height * 0.75,
        ),
        decoration: const BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.vertical(top: Radius.circular(24)),
        ),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            // Handle bar
            Container(
              margin: const EdgeInsets.only(top: 12),
              width: 40, height: 4,
              decoration: BoxDecoration(
                color: const Color(0xFFE5E7EB),
                borderRadius: BorderRadius.circular(99),
              ),
            ),
            // Header
            Padding(
              padding: const EdgeInsets.fromLTRB(24, 20, 24, 8),
              child: Row(
                children: [
                  const Text(
                    'Tahapan Level',
                    style: TextStyle(fontSize: 18, fontWeight: FontWeight.w700, color: _darkText, fontFamily: 'Poppins'),
                  ),
                  const Spacer(),
                  GestureDetector(
                    onTap: () => Navigator.pop(ctx),
                    child: const Icon(Icons.close, color: _greyText, size: 22),
                  ),
                ],
              ),
            ),
            const Divider(height: 1),
            // Tier list
            Flexible(
              child: ListView.builder(
                shrinkWrap: true,
                padding: const EdgeInsets.fromLTRB(24, 16, 24, 24),
                itemCount: _allTiers.length,
                itemBuilder: (ctx, index) {
                  final tier = _allTiers[index];
                  final tierName = tier['name'] as String;
                  final tierMin = tier['min'] as int;
                  final tierColor = tier['color'] as String;
                  final tierGradient = tier['gradient'] as String;
                  final tierReq = tier['req'] as String;
                  final isAchieved = leveling.coursesCompleted >= tierMin;
                  final isCurrent = leveling.level.name == tierName;
                  final color = _hexToColor(tierColor);

                  return IntrinsicHeight(
                    child: Row(
                      crossAxisAlignment: CrossAxisAlignment.stretch,
                      children: [
                        // Timeline line + dot
                        SizedBox(
                          width: 40,
                          child: Column(
                            children: [
                              // Top line
                              if (index > 0)
                                Expanded(child: Container(width: 2, color: const Color(0xFFE5E7EB)))
                              else
                                const Expanded(child: SizedBox()),
                              // Dot
                              Container(
                                width: 36, height: 36,
                                decoration: BoxDecoration(
                                  shape: BoxShape.circle,
                                  gradient: isAchieved ? _parseGradient(tierGradient, tierColor) : null,
                                  color: isAchieved ? null : const Color(0xFFF3F4F6),
                                  border: isAchieved ? null : Border.all(color: const Color(0xFFE5E7EB)),
                                ),
                                child: Icon(
                                  isAchieved ? Icons.check : Icons.lock_outline,
                                  size: 16,
                                  color: isAchieved ? Colors.white : _greyText,
                                ),
                              ),
                              // Bottom line
                              if (index < _allTiers.length - 1)
                                Expanded(child: Container(width: 2, color: const Color(0xFFE5E7EB)))
                              else
                                const Expanded(child: SizedBox()),
                            ],
                          ),
                        ),
                        const SizedBox(width: 12),
                        // Info
                        Expanded(
                          child: Container(
                            margin: const EdgeInsets.symmetric(vertical: 6),
                            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
                            decoration: BoxDecoration(
                              color: isCurrent ? color.withValues(alpha: 0.08) : Colors.transparent,
                              borderRadius: BorderRadius.circular(12),
                              border: isCurrent ? Border.all(color: color.withValues(alpha: 0.25)) : null,
                            ),
                            child: Row(
                              children: [
                                Expanded(
                                  child: Column(
                                    crossAxisAlignment: CrossAxisAlignment.start,
                                    children: [
                                      Text(
                                        tierName,
                                        style: TextStyle(
                                          fontSize: 15,
                                          fontWeight: FontWeight.w700,
                                          color: isAchieved ? color : _greyText,
                                          fontFamily: 'Poppins',
                                        ),
                                      ),
                                      const SizedBox(height: 2),
                                      Text(
                                        tierReq,
                                        style: const TextStyle(
                                          fontSize: 12,
                                          color: _greyText,
                                          fontFamily: 'Poppins',
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                                if (isCurrent)
                                  Container(
                                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                                    decoration: BoxDecoration(
                                      color: _accent.withValues(alpha: 0.1),
                                      borderRadius: BorderRadius.circular(99),
                                    ),
                                    child: const Text(
                                      'Level Kamu',
                                      style: TextStyle(
                                        fontSize: 11,
                                        fontWeight: FontWeight.w700,
                                        color: _accent,
                                        fontFamily: 'Poppins',
                                      ),
                                    ),
                                  ),
                              ],
                            ),
                          ),
                        ),
                      ],
                    ),
                  );
                },
              ),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _openWhatsApp() async {
    final url = 'https://wa.me/${AppConfig.csWhatsAppNumber}';
    if (await canLaunchUrl(Uri.parse(url))) {
      await launchUrl(Uri.parse(url), mode: LaunchMode.externalApplication);
    }
  }

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final authState = ref.watch(authProvider);
    final user = authState.user;
    final profileAsync = ref.watch(profileProvider);
    final leveling = profileAsync.valueOrNull?.leveling;

    return Scaffold(
      backgroundColor: Colors.white,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(20),
          child: Column(
            children: [
              const SizedBox(height: 10),

              // User avatar with level ring
              Container(
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  border: Border.all(
                    color: leveling != null ? _hexToColor(leveling.level.color) : _accent,
                    width: 3,
                  ),
                ),
                padding: const EdgeInsets.all(3),
                child: CircleAvatar(
                  radius: 42,
                  backgroundColor: _accent.withValues(alpha: 0.15),
                  backgroundImage: user?.photoUrl != null ? CachedNetworkImageProvider(user!.photoUrl!) : null,
                  child: user?.photoUrl == null
                      ? Text(
                          (user?.name ?? 'U')[0].toUpperCase(),
                          style: const TextStyle(fontSize: 32, fontWeight: FontWeight.w700, color: _accent),
                        )
                      : null,
                ),
              ),
              const SizedBox(height: 14),
              Text(user?.name ?? '-', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w700, color: _darkText, fontFamily: 'Poppins')),
              const SizedBox(height: 4),
              Text(user?.email ?? '-', style: const TextStyle(fontSize: 14, color: _greyText, fontFamily: 'Poppins')),

              const SizedBox(height: 16),

              // Level card (tappable)
              if (leveling != null)
                GestureDetector(
                  onTap: () => _showLevelRoadmap(context, leveling),
                  child: Container(
                    width: double.infinity,
                    padding: const EdgeInsets.all(16),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(16),
                      border: Border.all(color: const Color(0xFFE5E7EB)),
                      boxShadow: [
                        BoxShadow(
                          color: Colors.black.withValues(alpha: 0.04),
                          blurRadius: 10,
                          offset: const Offset(0, 2),
                        ),
                      ],
                    ),
                    child: Row(
                      children: [
                        // Rectangular icon
                        Container(
                          width: 56,
                          height: 44,
                          decoration: BoxDecoration(
                            gradient: _parseGradient(leveling.level.gradient, leveling.level.color),
                            borderRadius: BorderRadius.circular(12),
                          ),
                          child: Icon(
                            _getLevelIcon(leveling.level.name),
                            color: Colors.white,
                            size: 24,
                          ),
                        ),
                        const SizedBox(width: 14),
                        // Level info
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                leveling.level.name,
                                style: TextStyle(
                                  fontSize: 16,
                                  fontWeight: FontWeight.w700,
                                  color: _hexToColor(leveling.level.color),
                                  fontFamily: 'Poppins',
                                ),
                              ),
                              const SizedBox(height: 2),
                              Text(
                                leveling.isMaxLevel
                                    ? 'Level Tertinggi! ${leveling.coursesCompleted} kursus selesai'
                                    : '${leveling.coursesCompleted} kursus selesai',
                                style: const TextStyle(
                                  fontSize: 12,
                                  color: _greyText,
                                  fontFamily: 'Poppins',
                                ),
                              ),
                            ],
                          ),
                        ),
                        // Chevron hint
                        const Icon(Icons.chevron_right, color: _greyText, size: 20),
                      ],
                    ),
                  ),
                ),

              const SizedBox(height: 24),

              // Menu items
              ProfileMenuItemWidget(
                icon: Icons.person_outline,
                title: 'Informasi Profil',
                onTap: () => context.push('/profile/info'),
              ),
              ProfileMenuItemWidget(
                icon: Icons.edit_outlined,
                title: 'Edit Profil',
                onTap: () => context.push('/profile/edit'),
              ),
              ProfileMenuItemWidget(
                icon: Icons.receipt_long_outlined,
                title: 'Riwayat Transaksi',
                onTap: () => context.push('/transactions'),
              ),
              ProfileMenuItemWidget(
                icon: Icons.confirmation_number_outlined,
                title: 'Voucher Saya',
                onTap: () => context.push('/profile/vouchers'),
              ),
              ProfileMenuItemWidget(
                icon: Icons.headset_mic_outlined,
                title: 'Hubungi CS',
                onTap: _openWhatsApp,
              ),

              const SizedBox(height: 24),

              // Logout button
              SizedBox(
                width: double.infinity,
                height: 50,
                child: OutlinedButton.icon(
                  onPressed: () async {
                    final confirm = await showDialog<bool>(
                      context: context,
                      builder: (ctx) => AlertDialog(
                        title: const Text('Konfirmasi', style: TextStyle(fontFamily: 'Poppins')),
                        content: const Text('Apakah Anda yakin ingin keluar?', style: TextStyle(fontFamily: 'Poppins')),
                        actions: [
                          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Batal')),
                          TextButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Keluar', style: TextStyle(color: Colors.red))),
                        ],
                      ),
                    );
                    if (confirm == true) {
                      await ref.read(loginProvider.notifier).logout();
                      if (context.mounted) context.go('/');
                    }
                  },
                  icon: const Icon(Icons.logout, color: Colors.red),
                  label: const Text('Keluar', style: TextStyle(color: Colors.red, fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
                  style: OutlinedButton.styleFrom(
                    side: const BorderSide(color: Colors.red),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                  ),
                ),
              ),

              const SizedBox(height: 20),

              Text(
                'Versi ${AppConfig.appVersion}',
                style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
              ),
            ],
          ),
        ),
      ),
    );
  }

}
