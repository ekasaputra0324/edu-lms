import 'dart:async';

import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../providers/course_provider.dart';
import '../widgets/home_header_widget.dart';
import '../widgets/featured_course_card_widget.dart';
import '../widgets/popular_course_card_widget.dart';
import '../widgets/home_shimmer_widgets.dart';
import '../widgets/news_event_card_widget.dart';
import '../providers/news_event_provider.dart';

class HomeView extends ConsumerStatefulWidget {
  const HomeView({super.key});

  @override
  ConsumerState<HomeView> createState() => _HomeViewState();
}

class _HomeViewState extends ConsumerState<HomeView> {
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
      ref.read(searchQueryProvider.notifier).state = _searchController.text.trim();
    });
  }

  Future<void> _onRefresh() async {
    ref.invalidate(featuredCoursesProvider);
    ref.invalidate(popularCoursesProvider);
    ref.invalidate(typeCoursesProvider);
    ref.invalidate(newsEventsProvider);
  }

  @override
  Widget build(BuildContext context) {
    final typeCourses = ref.watch(typeCoursesProvider);
    final selectedType = ref.watch(selectedTypeCourseProvider);
    final featured = ref.watch(featuredCoursesProvider);
    final popular = ref.watch(popularCoursesProvider);
    final newsEvents = ref.watch(newsEventsProvider);
    final screenWidth = MediaQuery.of(context).size.width;
    final featuredCardWidth = (screenWidth * 0.65).clamp(220.0, 280.0);

    return Scaffold(
      backgroundColor: const Color(0xFFF9FAFB),
      body: SafeArea(
        child: RefreshIndicator(
          color: _accent,
          onRefresh: _onRefresh,
          child: CustomScrollView(
            slivers: [
              // Header
              const SliverToBoxAdapter(child: HomeHeaderWidget()),

              // Search bar
              SliverToBoxAdapter(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 16, 20, 0),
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
                        contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
                        prefixIcon: const Icon(Icons.search, color: _greyText, size: 22),
                      ),
                      style: const TextStyle(fontFamily: 'Poppins', fontSize: 14),
                    ),
                  ),
                ),
              ),

              // Category chips
              SliverToBoxAdapter(
                child: Padding(
                  padding: const EdgeInsets.only(top: 16),
                  child: typeCourses.when(
                    data: (types) => SizedBox(
                      height: 40,
                      child: ListView(
                        scrollDirection: Axis.horizontal,
                        padding: const EdgeInsets.symmetric(horizontal: 20),
                        children: [
                          _filterChip('Semua', selectedType == null, () {
                            ref.read(selectedTypeCourseProvider.notifier).state = null;
                          }),
                          ...types.map((type) => _filterChip(
                            type.name,
                            selectedType == type.id,
                            () => ref.read(selectedTypeCourseProvider.notifier).state = type.id,
                          )),
                        ],
                      ),
                    ),
                    loading: () => const ChipsShimmer(),
                    error: (_, __) => const SizedBox.shrink(),
                  ),
                ),
              ),

              // Featured section header
              SliverToBoxAdapter(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 20, 20, 12),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Kursus Unggulan',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w700,
                          color: _darkText,
                          fontFamily: 'Poppins',
                        ),
                      ),
                      GestureDetector(
                        onTap: () => context.push('/all-courses'),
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
                ),
              ),

              // Featured carousel
              SliverToBoxAdapter(
                child: featured.when(
                  data: (courses) {
                    if (courses.isEmpty) {
                      return SizedBox(
                        height: 150,
                        child: Center(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: const [
                              Icon(Icons.school_outlined, size: 48, color: _greyText),
                              SizedBox(height: 12),
                              Text(
                                'Belum ada kursus unggulan',
                                style: TextStyle(fontSize: 14, color: _greyText, fontFamily: 'Poppins'),
                              ),
                            ],
                          ),
                        ),
                      );
                    }
                    return SizedBox(
                      height: featuredCardWidth * 1.05 + 16,
                      child: ListView.builder(
                        scrollDirection: Axis.horizontal,
                        clipBehavior: Clip.none,
                        padding: const EdgeInsets.fromLTRB(20, 0, 20, 16),
                        itemCount: courses.length,
                        itemBuilder: (context, index) {
                          final course = courses[index];
                          return FeaturedCourseCardWidget(
                            course: course,
                            cardWidth: featuredCardWidth,
                            onTap: () => context.push('/course/${course.id}'),
                          );
                        },
                      ),
                    );
                  },
                  loading: () => const FeaturedCarouselShimmer(),
                  error: (error, __) => SizedBox(
                    height: 170,
                    child: Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.error_outline, size: 40, color: _greyText),
                          const SizedBox(height: 8),
                          Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 20),
                            child: Text(
                              'Gagal memuat kursus: $error',
                              style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
                              textAlign: TextAlign.center,
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          const SizedBox(height: 8),
                          TextButton(
                            onPressed: () {
                              ref.invalidate(featuredCoursesProvider);
                              ref.invalidate(popularCoursesProvider);
                            },
                            child: const Text('Coba Lagi', style: TextStyle(color: _accent, fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ),

              // Popular section header
              SliverToBoxAdapter(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 20, 20, 12),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Kursus Populer',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w700,
                          color: _darkText,
                          fontFamily: 'Poppins',
                        ),
                      ),
                      GestureDetector(
                        onTap: () => context.push('/all-courses'),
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
                ),
              ),

              // Popular courses list
              popular.when(
                data: (courses) {
                  if (courses.isEmpty) {
                    return SliverToBoxAdapter(
                      child: SizedBox(
                        height: 150,
                        child: Center(
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: const [
                              Icon(Icons.school_outlined, size: 48, color: _greyText),
                              SizedBox(height: 12),
                              Text(
                                'Belum ada kursus',
                                style: TextStyle(fontSize: 14, color: _greyText, fontFamily: 'Poppins'),
                              ),
                            ],
                          ),
                        ),
                      ),
                    );
                  }
                  return SliverPadding(
                    padding: const EdgeInsets.symmetric(horizontal: 20),
                    sliver: SliverList(
                      delegate: SliverChildBuilderDelegate(
                        (context, index) {
                          final course = courses[index];
                          return PopularCourseCardWidget(
                            course: course,
                            onTap: () => context.push('/course/${course.id}'),
                          );
                        },
                        childCount: courses.length,
                      ),
                    ),
                  );
                },
                loading: () => const SliverToBoxAdapter(child: PopularListShimmer()),
                error: (error, __) => SliverToBoxAdapter(
                  child: SizedBox(
                    height: 170,
                    child: Center(
                      child: Column(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          const Icon(Icons.error_outline, size: 40, color: _greyText),
                          const SizedBox(height: 8),
                          Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 20),
                            child: Text(
                              'Gagal memuat kursus: $error',
                              style: const TextStyle(fontSize: 12, color: _greyText, fontFamily: 'Poppins'),
                              textAlign: TextAlign.center,
                              maxLines: 2,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          const SizedBox(height: 8),
                          TextButton(
                            onPressed: () {
                              ref.invalidate(popularCoursesProvider);
                              ref.invalidate(featuredCoursesProvider);
                            },
                            child: const Text('Coba Lagi', style: TextStyle(color: _accent, fontFamily: 'Poppins', fontWeight: FontWeight.w600)),
                          ),
                        ],
                      ),
                    ),
                  ),
                ),
              ),

              // News & Events section header
              SliverToBoxAdapter(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 24, 20, 12),
                  child: Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      const Text(
                        'Berita & Event Terkini',
                        style: TextStyle(
                          fontSize: 18,
                          fontWeight: FontWeight.w700,
                          color: _darkText,
                          fontFamily: 'Poppins',
                        ),
                      ),
                      GestureDetector(
                        onTap: () => context.push('/all-news-events'),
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
                ),
              ),

              // News & Events slider
              SliverToBoxAdapter(
                child: newsEvents.when(
                  data: (items) {
                    if (items.isEmpty) {
                      return const SizedBox(
                        height: 100,
                        child: Center(
                          child: Text(
                            'Belum ada berita & event',
                            style: TextStyle(color: _greyText, fontFamily: 'Poppins'),
                          ),
                        ),
                      );
                    }
                    return _NewsEventSlider(items: items);
                  },
                  loading: () => const NewsEventShimmer(),
                  error: (_, __) => const SizedBox(
                    height: 100,
                    child: Center(
                      child: Text(
                        'Gagal memuat berita & event',
                        style: TextStyle(color: _greyText, fontFamily: 'Poppins'),
                      ),
                    ),
                  ),
                ),
              ),

              // Bottom spacing
              const SliverToBoxAdapter(child: SizedBox(height: 20)),
            ],
          ),
        ),
      ),
    );
  }

  Widget _filterChip(String label, bool isSelected, VoidCallback onTap) {
    return Padding(
      padding: const EdgeInsets.only(right: 8),
      child: GestureDetector(
        onTap: onTap,
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
          decoration: BoxDecoration(
            color: isSelected ? _accent : Colors.white,
            borderRadius: BorderRadius.circular(20),
            border: Border.all(color: isSelected ? _accent : const Color(0xFFE5E7EB)),
          ),
          child: Text(
            label,
            style: TextStyle(
              fontSize: 13,
              fontWeight: FontWeight.w500,
              color: isSelected ? Colors.white : _greyText,
              fontFamily: 'Poppins',
            ),
          ),
        ),
      ),
    );
  }
}

class _NewsEventSlider extends StatelessWidget {
  final List items;

  const _NewsEventSlider({required this.items});

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final cardWidth = screenWidth * 0.7;
    final imageHeight = cardWidth * 0.5;
    // title 2 lines (14*1.3*2) + padding (12*2) + date row (~20) + spacing (8)
    final contentHeight = (14 * 1.3 * 2) + 24 + 20 + 8;
    final totalHeight = imageHeight + contentHeight + 16; // 16 for bottom padding

    return SizedBox(
      height: totalHeight,
      child: ListView.builder(
        scrollDirection: Axis.horizontal,
        clipBehavior: Clip.none,
        padding: const EdgeInsets.fromLTRB(20, 0, 20, 16),
        itemCount: items.length,
        itemBuilder: (context, index) {
          final item = items[index];
          return NewsEventCardWidget(
            newsEvent: item,
            onTap: () => context.push('/news-event/${item.id}'),
          );
        },
      ),
    );
  }
}
