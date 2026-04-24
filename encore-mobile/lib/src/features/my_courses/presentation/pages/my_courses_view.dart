import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../../shared/models/certificate_model.dart';
import '../../../../shared/models/course_model.dart';
import '../../data/services/certificate_service.dart';
import '../providers/my_courses_provider.dart';

class MyCoursesView extends ConsumerWidget {
  const MyCoursesView({super.key});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final coursesAsync = ref.watch(myCoursesProvider);
    final certificatesAsync = ref.watch(certificatesProvider);

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      body: SafeArea(
        child: coursesAsync.when(
          data: (courses) {
            if (courses.isEmpty) {
              return _buildEmptyState(context, ref);
            }

            final certificates = certificatesAsync.valueOrNull ?? [];

            return RefreshIndicator(
              color: _accent,
              onRefresh: () async {
                ref.invalidate(myCoursesProvider);
                ref.invalidate(certificatesProvider);
              },
              child: SingleChildScrollView(
                physics: const AlwaysScrollableScrollPhysics(),
                padding: const EdgeInsets.only(bottom: 24),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Certifications section
                    if (certificates.isNotEmpty) ...[
                      _buildSectionHeader(
                        context,
                        'Sertifikat Terbaru',
                        showViewAll: true,
                        onViewAll: () => context.push('/all-certificates'),
                      ),
                      _CertificationsSlider(certificates: certificates),
                      const SizedBox(height: 8),
                    ],

                    // Ongoing courses
                    _buildSectionHeader(
                      context,
                      certificates.isNotEmpty ? 'Kursus Berlangsung' : 'Kursus Saya',
                      showViewAll: courses.length > 3,
                      onViewAll: () => context.push('/all-my-courses'),
                    ),
                    ...courses.map((course) => _OngoingCourseCard(
                      course: course,
                      hasCertificate: certificates.any((c) => c.courseId == course.id),
                    )),
                  ],
                ),
              ),
            );
          },
          loading: () => const Center(child: CircularProgressIndicator(color: _accent)),
          error: (error, _) => _buildErrorState(ref, error),
        ),
      ),
    );
  }

  Widget _buildSectionHeader(BuildContext context, String title, {bool showViewAll = false, VoidCallback? onViewAll}) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(20, 20, 20, 12),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Text(
            title,
            style: const TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w700,
              color: _darkText,
              fontFamily: 'Poppins',
            ),
          ),
          if (showViewAll)
            GestureDetector(
              onTap: onViewAll,
              child: const Text(
                'Lihat Semua',
                style: TextStyle(
                  fontSize: 13,
                  fontWeight: FontWeight.w500,
                  color: _accent,
                  fontFamily: 'Poppins',
                ),
              ),
            ),
        ],
      ),
    );
  }

  Widget _buildEmptyState(BuildContext context, WidgetRef ref) {
    return RefreshIndicator(
      color: _accent,
      onRefresh: () async => ref.invalidate(myCoursesProvider),
      child: SingleChildScrollView(
        physics: const AlwaysScrollableScrollPhysics(),
        child: SizedBox(
          height: MediaQuery.of(context).size.height * 0.7,
          child: Center(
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
                  child: const Icon(Icons.menu_book_outlined, size: 40, color: _accent),
                ),
                const SizedBox(height: 20),
                const Text(
                  'Belum ada kursus yang dibeli',
                  style: TextStyle(
                    fontSize: 16,
                    color: _darkText,
                    fontWeight: FontWeight.w600,
                    fontFamily: 'Poppins',
                  ),
                ),
                const SizedBox(height: 8),
                const Text(
                  'Jelajahi dan beli kursus di Beranda',
                  style: TextStyle(
                    fontSize: 13,
                    color: _greyText,
                    fontFamily: 'Poppins',
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildErrorState(WidgetRef ref, Object error) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.symmetric(horizontal: 32),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            const Icon(Icons.error_outline, size: 48, color: _greyText),
            const SizedBox(height: 16),
            const Text(
              'Gagal memuat kursus',
              style: TextStyle(fontFamily: 'Poppins', fontSize: 16, fontWeight: FontWeight.w600, color: _darkText),
            ),
            const SizedBox(height: 8),
            Text(
              error.toString(),
              textAlign: TextAlign.center,
              maxLines: 3,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontFamily: 'Poppins', fontSize: 12, color: _greyText),
            ),
            const SizedBox(height: 16),
            ElevatedButton(
              onPressed: () => ref.invalidate(myCoursesProvider),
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
    );
  }
}

// ─── Certifications Slider ───────────────────────────────────────────────────

class _CertificationsSlider extends StatelessWidget {
  final List<CertificateModel> certificates;
  const _CertificationsSlider({required this.certificates});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final cardWidth = screenWidth * 0.72;

    return SizedBox(
      height: 200,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 20),
        itemCount: certificates.length,
        itemBuilder: (context, index) {
          return Padding(
            padding: EdgeInsets.only(right: index < certificates.length - 1 ? 12 : 0),
            child: _buildCertCard(context, certificates[index], cardWidth),
          );
        },
      ),
    );
  }

  Widget _buildCertCard(BuildContext context, CertificateModel cert, double cardWidth) {
    final course = cert.course;

    return GestureDetector(
      onTap: () => context.push('/certificate/${cert.id}'),
      child: Container(
        width: cardWidth,
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topLeft,
            end: Alignment.bottomRight,
            colors: [
              _accent.withValues(alpha: 0.08),
              _accent.withValues(alpha: 0.03),
            ],
          ),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: _accent.withValues(alpha: 0.15)),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Top row: thumbnail + certificate badge
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                ClipRRect(
                  borderRadius: BorderRadius.circular(10),
                  child: _buildSmallThumb(course),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                  decoration: BoxDecoration(
                    color: const Color(0xFF10B981).withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.verified, size: 14, color: Color(0xFF10B981)),
                      SizedBox(width: 4),
                      Text(
                        'Sertifikat',
                        style: TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w600,
                          color: Color(0xFF10B981),
                          fontFamily: 'Poppins',
                        ),
                      ),
                    ],
                  ),
                ),
              ],
            ),
            const SizedBox(height: 12),

            // Title
            Text(
              course?.title ?? '-',
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontSize: 15,
                fontWeight: FontWeight.w600,
                color: _darkText,
                fontFamily: 'Poppins',
              ),
            ),
            const SizedBox(height: 2),

            // Description
            Text(
              course?.description ?? '',
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
            ),
            const SizedBox(height: 2),

            // Claimed date
            Text(
              'Selesai: ${cert.formattedClaimedAt}',
              style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
            ),

            const Spacer(),

            // Instructor row
            if (course?.instructor != null)
              Row(
                children: [
                  CircleAvatar(
                    radius: 14,
                    backgroundColor: _accent.withValues(alpha: 0.2),
                    backgroundImage: course!.instructorAvatar != null
                        ? CachedNetworkImageProvider(course.instructorAvatar!)
                        : null,
                    child: course.instructorAvatar == null
                        ? Text(
                            _getInitials(course.instructorName ?? ''),
                            style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w600, color: _accent),
                          )
                        : null,
                  ),
                  const SizedBox(width: 8),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          course.instructorName ?? '',
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                        ),
                        if (course.instructorRole != null)
                          Text(
                            course.instructorRole!,
                            maxLines: 1,
                            overflow: TextOverflow.ellipsis,
                            style: const TextStyle(fontSize: 10, color: _greyText, fontFamily: 'Poppins'),
                          ),
                      ],
                    ),
                  ),
                ],
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildSmallThumb(CourseModel? course) {
    if (course?.thumbnail != null) {
      return CachedNetworkImage(
        imageUrl: course!.thumbnail!,
        width: 40,
        height: 40,
        fit: BoxFit.cover,
        errorWidget: (_, __, ___) => _thumbPlaceholder(),
      );
    }
    return _thumbPlaceholder();
  }

  Widget _thumbPlaceholder() {
    return Container(
      width: 40,
      height: 40,
      decoration: BoxDecoration(
        color: _accent.withValues(alpha: 0.15),
        borderRadius: BorderRadius.circular(10),
      ),
      child: const Icon(Icons.school, size: 20, color: _accent),
    );
  }

  String _getInitials(String name) {
    final parts = name.trim().split(RegExp(r'\s+'));
    if (parts.length >= 2) return '${parts[0][0]}${parts[1][0]}'.toUpperCase();
    return name.isNotEmpty ? name[0].toUpperCase() : '?';
  }
}

// ─── Ongoing Course Card ─────────────────────────────────────────────────────

class _OngoingCourseCard extends ConsumerWidget {
  final CourseModel course;
  final bool hasCertificate;

  const _OngoingCourseCard({required this.course, this.hasCertificate = false});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final materialsAsync = ref.watch(courseMaterialsProvider(course.id));
    final categoryName = course.typeCourse?.name;

    double progress = 0;
    int progressPercent = 0;
    int lecturesLeft = course.displayLessonsCount;
    bool isCompleted = false;

    final materialsData = materialsAsync.valueOrNull;
    if (materialsData != null && materialsData.isNotEmpty) {
      final watched = materialsData.where((m) => m.isDone).length;
      progress = watched / materialsData.length;
      progressPercent = (progress * 100).round();
      lecturesLeft = materialsData.length - watched;
      isCompleted = lecturesLeft == 0;
    }

    final canClaim = isCompleted && course.hasCertificate && !hasCertificate;

    return GestureDetector(
      onTap: () => context.push('/course/${course.id}'),
      child: Container(
        margin: const EdgeInsets.fromLTRB(20, 0, 20, 12),
        padding: const EdgeInsets.all(12),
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
        child: Column(
          children: [
            Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Thumbnail
                ClipRRect(
                  borderRadius: BorderRadius.circular(10),
                  child: course.thumbnail != null
                      ? CachedNetworkImage(
                          imageUrl: course.thumbnail!,
                          width: 100,
                          height: 100,
                          fit: BoxFit.cover,
                          placeholder: (_, __) => Container(width: 100, height: 100, color: Colors.grey[200]),
                          errorWidget: (_, __, ___) => Container(
                            width: 100,
                            height: 100,
                            color: Colors.grey[200],
                            child: const Icon(Icons.image, color: Colors.grey),
                          ),
                        )
                      : Container(
                          width: 100,
                          height: 100,
                          decoration: BoxDecoration(
                            color: Colors.grey[200],
                            borderRadius: BorderRadius.circular(10),
                          ),
                          child: const Icon(Icons.image, size: 32, color: Colors.grey),
                        ),
                ),
                const SizedBox(width: 12),

                // Content
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Category + Continue/Selesai
                      Row(
                        children: [
                          if (categoryName != null)
                            Container(
                              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                              decoration: BoxDecoration(
                                color: _accent.withValues(alpha: 0.1),
                                borderRadius: BorderRadius.circular(12),
                              ),
                              child: Text(
                                categoryName,
                                style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w500, color: _accent, fontFamily: 'Poppins'),
                              ),
                            ),
                          const Spacer(),
                          Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Text(
                                isCompleted ? 'Selesai' : 'Lanjutkan',
                                style: TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w500,
                                  color: isCompleted ? const Color(0xFF10B981) : _accent,
                                  fontFamily: 'Poppins',
                                ),
                              ),
                              const SizedBox(width: 2),
                              Icon(
                                isCompleted ? Icons.check_circle : Icons.chevron_right,
                                size: 16,
                                color: isCompleted ? const Color(0xFF10B981) : _accent,
                              ),
                            ],
                          ),
                        ],
                      ),
                      const SizedBox(height: 6),

                      // Title
                      Text(
                        course.title.isNotEmpty ? course.title : '-',
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
                      ),
                      const SizedBox(height: 4),

                      // Description
                      if (course.description != null && course.description!.isNotEmpty)
                        Text(
                          course.description!,
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
                        ),
                      const SizedBox(height: 8),

                      // Progress bar
                      ClipRRect(
                        borderRadius: BorderRadius.circular(4),
                        child: LinearProgressIndicator(
                          value: progress,
                          minHeight: 6,
                          backgroundColor: Colors.grey[200],
                          valueColor: AlwaysStoppedAnimation<Color>(
                            isCompleted ? const Color(0xFF10B981) : _accent,
                          ),
                        ),
                      ),
                      const SizedBox(height: 4),

                      // Lectures left + percentage
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Text(
                            isCompleted
                                ? 'Semua materi selesai'
                                : '${lecturesLeft.toString().padLeft(2, '0')} materi tersisa',
                            style: const TextStyle(fontSize: 11, color: _greyText, fontFamily: 'Poppins'),
                          ),
                          Text(
                            '$progressPercent%',
                            style: TextStyle(
                              fontSize: 11,
                              color: isCompleted ? const Color(0xFF10B981) : _greyText,
                              fontWeight: isCompleted ? FontWeight.w600 : FontWeight.normal,
                              fontFamily: 'Poppins',
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ],
            ),

            // Claim certificate button
            if (canClaim) ...[
              const SizedBox(height: 10),
              _ClaimCertificateButton(courseId: course.id),
            ],
          ],
        ),
      ),
    );
  }
}

// ─── Claim Certificate Button ────────────────────────────────────────────────

class _ClaimCertificateButton extends ConsumerStatefulWidget {
  final String courseId;
  const _ClaimCertificateButton({required this.courseId});

  @override
  ConsumerState<_ClaimCertificateButton> createState() => _ClaimCertificateButtonState();
}

class _ClaimCertificateButtonState extends ConsumerState<_ClaimCertificateButton> {
  bool _loading = false;
  bool _claimed = false;

  Future<void> _claim() async {
    setState(() => _loading = true);
    try {
      final service = ref.read(certificateServiceProvider);
      await service.claimCertificate(widget.courseId);
      if (!mounted) return;

      setState(() => _claimed = true);
      ref.invalidate(certificatesProvider);

      SnackbarUtils.showSuccess(context, 'Sertifikat berhasil diklaim!');
    } catch (e) {
      if (!mounted) return;
      setState(() => _loading = false);
      SnackbarUtils.showError(context, e.toString().replaceAll('Exception: ', ''));
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_claimed) {
      return Container(
        width: double.infinity,
        height: 40,
        decoration: BoxDecoration(
          color: const Color(0xFF10B981).withValues(alpha: 0.1),
          borderRadius: BorderRadius.circular(10),
        ),
        child: const Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.verified, size: 18, color: Color(0xFF10B981)),
            SizedBox(width: 8),
            Text(
              'Sertifikat Diklaim',
              style: TextStyle(
                fontSize: 13,
                fontWeight: FontWeight.w600,
                fontFamily: 'Poppins',
                color: Color(0xFF10B981),
              ),
            ),
          ],
        ),
      );
    }

    return SizedBox(
      width: double.infinity,
      height: 40,
      child: ElevatedButton.icon(
        onPressed: _loading ? null : _claim,
        icon: _loading
            ? const SizedBox(
                width: 16,
                height: 16,
                child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
              )
            : const Icon(Icons.workspace_premium, size: 18),
        label: Text(
          _loading ? 'Mengklaim...' : 'Klaim Sertifikat',
          style: const TextStyle(
            fontSize: 13,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
          ),
        ),
        style: ElevatedButton.styleFrom(
          backgroundColor: const Color(0xFF10B981),
          foregroundColor: Colors.white,
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
          elevation: 0,
        ),
      ),
    );
  }
}
