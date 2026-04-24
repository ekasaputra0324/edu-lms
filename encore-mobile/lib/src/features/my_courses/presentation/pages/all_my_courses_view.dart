import 'package:cached_network_image/cached_network_image.dart';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../shared/models/course_model.dart';
import '../../../../shared/models/material_model.dart';
import '../providers/my_courses_provider.dart';

class AllMyCoursesView extends ConsumerWidget {
  const AllMyCoursesView({super.key});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final coursesAsync = ref.watch(myCoursesProvider);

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
          'Semua Kursus Saya',
          style: TextStyle(
            color: _darkText,
            fontWeight: FontWeight.w600,
            fontFamily: 'Poppins',
            fontSize: 18,
          ),
        ),
        centerTitle: true,
      ),
      body: coursesAsync.when(
        data: (courses) {
          if (courses.isEmpty) {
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
                    style: TextStyle(fontSize: 13, color: _greyText, fontFamily: 'Poppins'),
                  ),
                ],
              ),
            );
          }

          return RefreshIndicator(
            color: _accent,
            onRefresh: () async => ref.invalidate(myCoursesProvider),
            child: ListView.builder(
              padding: const EdgeInsets.all(16),
              itemCount: courses.length,
              itemBuilder: (context, index) =>
                  _MyCourseListItem(course: courses[index]),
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
                'Gagal memuat kursus',
                style: TextStyle(fontSize: 16, fontWeight: FontWeight.w600, color: _darkText, fontFamily: 'Poppins'),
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
      ),
    );
  }
}

class _MyCourseListItem extends ConsumerWidget {
  final CourseModel course;
  const _MyCourseListItem({required this.course});

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);
  static const _green = Color(0xFF10B981);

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

    return GestureDetector(
      onTap: () => context.push('/course/${course.id}'),
      child: Container(
        margin: const EdgeInsets.only(bottom: 12),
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
        child: Row(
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
                  // Category + Status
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
                              color: isCompleted ? _green : _accent,
                              fontFamily: 'Poppins',
                            ),
                          ),
                          const SizedBox(width: 2),
                          Icon(
                            isCompleted ? Icons.check_circle : Icons.chevron_right,
                            size: 16,
                            color: isCompleted ? _green : _accent,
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
                        isCompleted ? _green : _accent,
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
                          color: isCompleted ? _green : _greyText,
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
      ),
    );
  }
}
