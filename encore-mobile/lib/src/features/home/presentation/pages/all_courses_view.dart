import 'dart:async';

import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../shared/models/course_model.dart';
import '../../data/services/course_service.dart';
import '../widgets/popular_course_card_widget.dart';
import '../widgets/home_shimmer_widgets.dart';

/// Local search filter for AllCoursesView
final _allCoursesSearchProvider = StateProvider.autoDispose<String>((ref) => '');

/// Filtered courses based on local search
final _filteredCoursesProvider = FutureProvider.autoDispose<List<CourseModel>>((ref) async {
  final service = ref.watch(courseServiceProvider);
  final search = ref.watch(_allCoursesSearchProvider);

  final result = await service.getCourses(
    page: 1,
    search: search.isNotEmpty ? search : null,
  );
  return result.data;
});

class AllCoursesView extends ConsumerStatefulWidget {
  const AllCoursesView({super.key});

  @override
  ConsumerState<AllCoursesView> createState() => _AllCoursesViewState();
}

class _AllCoursesViewState extends ConsumerState<AllCoursesView> {
  final _searchController = TextEditingController();
  Timer? _debounce;

  static const _accent = Color(0xFF00BECF);
  static const _darkText = Color(0xFF1F2937);
  static const _greyText = Color(0xFF9CA3AF);

  @override
  void dispose() {
    _debounce?.cancel();
    _searchController.dispose();
    super.dispose();
  }

  void _onSearchChanged() {
    _debounce?.cancel();
    _debounce = Timer(const Duration(milliseconds: 500), () {
      ref.read(_allCoursesSearchProvider.notifier).state =
          _searchController.text.trim();
    });
  }

  @override
  Widget build(BuildContext context) {
    final coursesAsync = ref.watch(_filteredCoursesProvider);

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: _darkText),
          onPressed: () => context.pop(),
        ),
        title: const Text(
          'Kursus',
          style: TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.w700,
            color: _darkText,
            fontFamily: 'Poppins',
          ),
        ),
        centerTitle: true,
      ),
      body: Column(
        children: [
          // Search bar
          Padding(
            padding: const EdgeInsets.fromLTRB(20, 12, 20, 0),
            child: Container(
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: const Color(0xFFE5E7EB)),
              ),
              child: TextField(
                controller: _searchController,
                onChanged: (_) => _onSearchChanged(),
                decoration: InputDecoration(
                  hintText: 'Cari kursus...',
                  hintStyle: const TextStyle(
                    color: _greyText,
                    fontFamily: 'Poppins',
                    fontSize: 14,
                  ),
                  border: InputBorder.none,
                  contentPadding:
                      const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                  prefixIcon:
                      const Icon(Icons.search, color: _greyText, size: 22),
                  suffixIcon: _searchController.text.isNotEmpty
                      ? IconButton(
                          icon: const Icon(Icons.close, color: _greyText, size: 20),
                          onPressed: () {
                            _searchController.clear();
                            ref.read(_allCoursesSearchProvider.notifier).state = '';
                          },
                        )
                      : null,
                ),
                style: const TextStyle(fontFamily: 'Poppins', fontSize: 14),
              ),
            ),
          ),

          const SizedBox(height: 12),

          // Course list
          Expanded(
            child: coursesAsync.when(
              data: (courses) {
                if (courses.isEmpty) {
                  return Center(
                    child: Column(
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: const [
                        Icon(Icons.school_outlined, size: 48, color: _greyText),
                        SizedBox(height: 12),
                        Text('Kursus tidak ditemukan',
                            style: TextStyle(
                                color: _greyText, fontFamily: 'Poppins')),
                      ],
                    ),
                  );
                }
                return RefreshIndicator(
                  color: _accent,
                  onRefresh: () async =>
                      ref.invalidate(_filteredCoursesProvider),
                  child: ListView.builder(
                    padding: const EdgeInsets.fromLTRB(20, 0, 20, 20),
                    itemCount: courses.length,
                    itemBuilder: (context, index) {
                      final course = courses[index];
                      return PopularCourseCardWidget(
                        course: course,
                        onTap: () => context.push('/course/${course.id}'),
                      );
                    },
                  ),
                );
              },
              loading: () => const Padding(
                padding: EdgeInsets.all(20),
                child: PopularListShimmer(),
              ),
              error: (error, _) => Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Icon(Icons.error_outline, size: 48, color: Colors.red),
                    const SizedBox(height: 12),
                    const Text('Gagal memuat kursus',
                        style: TextStyle(fontFamily: 'Poppins')),
                    const SizedBox(height: 8),
                    TextButton(
                      onPressed: () =>
                          ref.invalidate(_filteredCoursesProvider),
                      child: const Text('Coba Lagi',
                          style: TextStyle(color: _accent)),
                    ),
                  ],
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}
