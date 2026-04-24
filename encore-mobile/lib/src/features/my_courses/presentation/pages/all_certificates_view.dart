import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../shared/models/certificate_model.dart';
import '../providers/my_courses_provider.dart';

class AllCertificatesView extends ConsumerWidget {
  const AllCertificatesView({super.key});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);
  static const _green = Color(0xFF10B981);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final certificatesAsync = ref.watch(certificatesProvider);

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        surfaceTintColor: Colors.white,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: _darkText),
          onPressed: () => context.pop(),
        ),
        title: const Text(
          'Semua Sertifikat',
          style: TextStyle(
            color: _darkText,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
            fontSize: 18,
          ),
        ),
        centerTitle: true,
      ),
      body: certificatesAsync.when(
        data: (certificates) {
          if (certificates.isEmpty) {
            return Center(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  Container(
                    width: 80,
                    height: 80,
                    decoration: BoxDecoration(
                      color: _accent.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: const Icon(Icons.workspace_premium, size: 40, color: _accent),
                  ),
                  const SizedBox(height: 20),
                  const Text(
                    'Belum ada sertifikat',
                    style: TextStyle(
                      fontSize: 16,
                      color: _darkText,
                      fontWeight: FontWeight.w600,
                      fontFamily: 'Poppins',
                    ),
                  ),
                  const SizedBox(height: 8),
                  const Text(
                    'Selesaikan kursus untuk mendapatkan sertifikat',
                    style: TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins'),
                  ),
                ],
              ),
            );
          }

          return RefreshIndicator(
            color: _accent,
            onRefresh: () async => ref.invalidate(certificatesProvider),
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: certificates.length,
              itemBuilder: (context, index) =>
                  _CertificateListItem(certificate: certificates[index]),
            ),
          );
        },
        loading: () => const Center(child: CircularProgressIndicator(color: _accent)),
        error: (error, _) => Center(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.error_outline, size: 48, color: _greyText),
              const SizedBox(height: 16),
              const Text(
                'Gagal memuat sertifikat',
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
              ),
              const SizedBox(height: 16),
              ElevatedButton(
                onPressed: () => ref.invalidate(certificatesProvider),
                style: ElevatedButton.styleFrom(
                  backgroundColor: _accent,
                  foregroundColor: Colors.white,
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                  elevation: 0,
                ),
                child: const Text('Coba Lagi', style: TextStyle(fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _CertificateListItem extends StatelessWidget {
  final CertificateModel certificate;
  const _CertificateListItem({required this.certificate});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);
  static const _green = Color(0xFF10B981);

  @override
  Widget build(BuildContext context) {
    final course = certificate.course;

    return GestureDetector(
      onTap: () => context.push('/certificate/${certificate.id}'),
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(14),
          boxShadow: [
            BoxShadow(
              color: Colors.black.withValues(alpha: 0.04),
              blurRadius: 8,
              offset: const Offset(0, 2),
            ),
          ],
        ),
        child: Row(
          children: [
            // Thumbnail
            ClipRRect(
              borderRadius: BorderRadius.circular(10),
              child: course?.thumbnail != null
                  ? CachedNetworkImage(
                      imageUrl: course!.thumbnail!,
                      width: 64,
                      height: 64,
                      fit: BoxFit.cover,
                      errorWidget: (_, __, ___) => _placeholder(),
                    )
                  : _placeholder(),
            ),
            const SizedBox(width: 12),

            // Content
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Certificate badge
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                    decoration: BoxDecoration(
                      color: _green.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(6),
                    ),
                    child: const Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Icon(Icons.verified, size: 12, color: _green),
                        SizedBox(width: 4),
                        Text(
                          'Sertifikat',
                          style: TextStyle(fontSize: 10, fontWeight: FontWeight.w600, color: _green, fontFamily: 'Poppins'),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 6),

                  // Title
                  Text(
                    course?.title ?? '-',
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(
                      fontSize: 14,
                      fontWeight: FontWeight.w600,
                      color: _darkText,
                      fontFamily: 'Poppins',
                    ),
                  ),
                  const SizedBox(height: 4),

                  // No. Sertifikat + tanggal
                  Row(
                    children: [
                      const Icon(Icons.numbers, size: 12, color: _greyText),
                      const SizedBox(width: 4),
                      Expanded(
                        child: Text(
                          certificate.certificateNumber ?? '-',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 11, color: _greyText, fontFamily: 'Poppins'),
                        ),
                      ),
                    ],
                  ),
                  const SizedBox(height: 2),
                  Row(
                    children: [
                      const Icon(Icons.calendar_today_outlined, size: 12, color: _greyText),
                      const SizedBox(width: 4),
                      Text(
                        certificate.formattedClaimedAt,
                        style: const TextStyle(fontSize: 11, color: _greyText, fontFamily: 'Poppins'),
                      ),
                    ],
                  ),
                ],
              ),
            ),

            const Icon(Icons.chevron_right, color: _greyText, size: 20),
          ],
        ),
      ),
    );
  }

  Widget _placeholder() {
    return Container(
      width: 64,
      height: 64,
      decoration: BoxDecoration(
        color: _accent.withValues(alpha: 0.1),
        borderRadius: BorderRadius.circular(10),
      ),
      child: const Icon(Icons.workspace_premium, size: 28, color: _accent),
    );
  }
}
