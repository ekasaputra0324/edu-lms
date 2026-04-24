import 'package:cached_network_image/cached_network_image.dart';
import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:share_plus/share_plus.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../data/services/certificate_service.dart';
import '../providers/my_courses_provider.dart';
import '../../../../shared/models/certificate_model.dart';

class CertificateDetailView extends ConsumerStatefulWidget {
  final String certificateId;
  const CertificateDetailView({super.key, required this.certificateId});

  @override
  ConsumerState<CertificateDetailView> createState() => _CertificateDetailViewState();
}

class _CertificateDetailViewState extends ConsumerState<CertificateDetailView> {
  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);
  static const _green = Color(0xFF10B981);

  bool _isDownloading = false;

  Future<void> _downloadCertificate(CertificateModel cert) async {
    setState(() => _isDownloading = true);

    try {
      final service = ref.read(certificateServiceProvider);
      final filePath = await service.downloadCertificate(
        cert.id,
        cert.certificateNumber ?? 'certificate',
      );

      if (!mounted) return;

      // Langsung buka share sheet agar user bisa simpan ke Files atau share
      final box = context.findRenderObject() as RenderBox?;
      await Share.shareXFiles(
        [XFile(filePath, mimeType: 'application/pdf')],
        text: 'Sertifikat Kelulusan - ${cert.course?.title ?? "Encore"}',
        sharePositionOrigin: box != null
            ? box.localToGlobal(Offset.zero) & box.size
            : Rect.fromLTWH(0, 0, 100, 100),
      );
    } catch (e, stack) {
      if (!mounted) return;
      debugPrint('Certificate download error: $e');
      debugPrint('Stack: $stack');

      String message = 'Gagal mengunduh sertifikat';
      if (e is DioException) {
        message += ': ${e.response?.statusCode ?? e.type.name}';
        debugPrint('Response data: ${e.response?.data}');
      } else {
        message += ': $e';
      }

      SnackbarUtils.showError(context, message);
    } finally {
      if (mounted) setState(() => _isDownloading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    final detailAsync = ref.watch(certificateDetailProvider(widget.certificateId));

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
          'Detail Sertifikat',
          style: TextStyle(
            color: _darkText,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
            fontSize: 18,
          ),
        ),
        centerTitle: true,
      ),
      body: detailAsync.when(
        data: (cert) => SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            children: [
              _buildCertificateCard(cert),
              const SizedBox(height: 14),
              _buildCourseCard(cert),
              const SizedBox(height: 14),
              _buildInfoCard(cert),
              const SizedBox(height: 20),
              _buildDownloadButton(cert),
              const SizedBox(height: 24),
            ],
          ),
        ),
        loading: () => const Center(child: CircularProgressIndicator(color: _accent)),
        error: (error, _) => Center(
          child: Padding(
            padding: const EdgeInsets.symmetric(horizontal: 32),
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
                  onPressed: () => ref.invalidate(certificateDetailProvider(widget.certificateId)),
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
      ),
    );
  }

  Widget _buildDownloadButton(CertificateModel cert) {
    return SizedBox(
      width: double.infinity,
      height: 50,
      child: ElevatedButton.icon(
        onPressed: _isDownloading ? null : () => _downloadCertificate(cert),
        icon: _isDownloading
            ? const SizedBox(
                width: 20,
                height: 20,
                child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
              )
            : const Icon(Icons.download_rounded, size: 20),
        label: Text(
          _isDownloading ? 'Mengunduh...' : 'Download Sertifikat',
          style: const TextStyle(
            fontFamily: 'Poppins',
            fontWeight: FontWeight.w600,
            fontSize: 15,
          ),
        ),
        style: ElevatedButton.styleFrom(
          backgroundColor: _accent,
          foregroundColor: Colors.white,
          disabledBackgroundColor: _accent.withValues(alpha: 0.6),
          disabledForegroundColor: Colors.white70,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          elevation: 0,
        ),
      ),
    );
  }

  Widget _buildCertificateCard(CertificateModel cert) {
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [Color(0xFF00BECF), Color(0xFF0E9AA7)],
        ),
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: _accent.withValues(alpha: 0.3),
            blurRadius: 16,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Column(
        children: [
          Container(
            width: 56,
            height: 56,
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.2),
              borderRadius: BorderRadius.circular(16),
            ),
            child: const Icon(Icons.workspace_premium, color: Colors.white, size: 30),
          ),
          const SizedBox(height: 14),
          const Text(
            'Sertifikat Kelulusan',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w700,
              color: Colors.white,
              fontFamily: 'Poppins',
            ),
          ),
          const SizedBox(height: 6),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 5),
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.2),
              borderRadius: BorderRadius.circular(10),
            ),
            child: Row(
              mainAxisSize: MainAxisSize.min,
              children: [
                const Icon(Icons.verified, size: 16, color: Colors.white),
                const SizedBox(width: 6),
                Text(
                  cert.certificateNumber ?? '-',
                  style: const TextStyle(
                    fontSize: 13,
                    fontWeight: FontWeight.w600,
                    color: Colors.white,
                    fontFamily: 'Poppins',
                    letterSpacing: 0.5,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 10),
          Text(
            'Diklaim pada ${cert.formattedClaimedAt}',
            style: TextStyle(
              fontSize: 12,
              color: Colors.white.withValues(alpha: 0.8),
              fontFamily: 'Poppins',
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildCourseCard(CertificateModel cert) {
    final course = cert.course;

    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      ),
      child: Row(
        children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(10),
            child: course?.thumbnail != null
                ? CachedNetworkImage(
                    imageUrl: course!.thumbnail!,
                    width: 64,
                    height: 64,
                    fit: BoxFit.cover,
                    errorWidget: (_, __, ___) => _coursePlaceholder(),
                  )
                : _coursePlaceholder(),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                if (course?.typeCourse != null)
                  Padding(
                    padding: const EdgeInsets.only(bottom: 4),
                    child: Text(
                      course!.typeCourse!.name,
                      style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: _accent, fontFamily: 'Poppins'),
                    ),
                  ),
                Text(
                  course?.title ?? '-',
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                ),
                if (course?.instructorName != null) ...[
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      const Icon(Icons.person_outline, size: 14, color: _greyText),
                      const SizedBox(width: 4),
                      Text(
                        course!.instructorName!,
                        style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
                      ),
                    ],
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildInfoCard(CertificateModel cert) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        boxShadow: [
          BoxShadow(color: Colors.black.withValues(alpha: 0.04), blurRadius: 8, offset: const Offset(0, 2)),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Informasi Sertifikat',
            style: TextStyle(fontSize: 15, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
          ),
          const SizedBox(height: 14),
          _infoRow(Icons.numbers, 'Nomor Sertifikat', cert.certificateNumber ?? '-'),
          const SizedBox(height: 10),
          _infoRow(Icons.calendar_today_outlined, 'Tanggal Klaim', cert.formattedClaimedAt),
          const SizedBox(height: 10),
          _infoRow(Icons.verified_outlined, 'Status', 'Terverifikasi', valueColor: _green),
          if (cert.course?.materialsCount != null) ...[
            const SizedBox(height: 10),
            _infoRow(Icons.video_library_outlined, 'Total Materi', '${cert.course!.materialsCount} materi'),
          ],
        ],
      ),
    );
  }

  Widget _infoRow(IconData icon, String label, String value, {Color? valueColor}) {
    return Row(
      children: [
        Icon(icon, size: 18, color: _greyText),
        const SizedBox(width: 10),
        Expanded(child: Text(label, style: const TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins'))),
        Text(
          value,
          style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: valueColor ?? _darkText, fontFamily: 'Poppins'),
        ),
      ],
    );
  }

  Widget _coursePlaceholder() {
    return Container(
      width: 64,
      height: 64,
      decoration: BoxDecoration(color: const Color(0xFFF3F4F6), borderRadius: BorderRadius.circular(10)),
      child: const Icon(Icons.school, color: _greyText, size: 24),
    );
  }
}
