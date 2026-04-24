import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import 'package:cached_network_image/cached_network_image.dart';
import 'package:intl/intl.dart';
import '../../../../core/network/api_exception.dart';
import '../../../../core/network/api_service.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../../shared/models/course_model.dart';
import '../../../../shared/models/instructor_model.dart';
import '../../../../shared/models/material_model.dart';
import '../../../../shared/models/review_model.dart';
import '../../../auth/presentation/providers/auth_provider.dart';
import '../providers/course_provider.dart';
import '../providers/review_provider.dart';

class CourseDetailView extends ConsumerStatefulWidget {
  final String courseId;
  const CourseDetailView({super.key, required this.courseId});

  @override
  ConsumerState<CourseDetailView> createState() => _CourseDetailViewState();
}

class _CourseDetailViewState extends ConsumerState<CourseDetailView> {
  int _selectedTab = 0;
  bool _descExpanded = false;

  // Review form state
  int _reviewRating = 0;
  final _reviewCommentController = TextEditingController();
  bool _isSubmittingReview = false;
  bool _reviewSubmitted = false;

  static const _teal = Color(0xFF00BECF);

  @override
  void dispose() {
    _reviewCommentController.dispose();
    super.dispose();
  }

  void _showInstructorProfile(BuildContext context, InstructorModel instructor) {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (ctx) => DraggableScrollableSheet(
        initialChildSize: 0.7,
        maxChildSize: 0.92,
        minChildSize: 0.4,
        builder: (_, scrollController) => Container(
          decoration: const BoxDecoration(
            color: Colors.white,
            borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
          ),
          child: ListView(
            controller: scrollController,
            padding: const EdgeInsets.all(24),
            children: [
              // Handle bar
              Center(
                child: Container(
                  width: 40,
                  height: 4,
                  margin: const EdgeInsets.only(bottom: 20),
                  decoration: BoxDecoration(
                    color: Colors.grey[300],
                    borderRadius: BorderRadius.circular(2),
                  ),
                ),
              ),

              // Avatar + name
              Center(
                child: CircleAvatar(
                  radius: 40,
                  backgroundColor: _teal.withValues(alpha: 0.15),
                  backgroundImage: instructor.avatar != null
                      ? CachedNetworkImageProvider(instructor.avatar!)
                      : null,
                  child: instructor.avatar == null
                      ? Text(
                          instructor.name[0].toUpperCase(),
                          style: const TextStyle(fontSize: 32, fontWeight: FontWeight.w700, color: _teal),
                        )
                      : null,
                ),
              ),
              const SizedBox(height: 12),
              Center(
                child: Text(
                  instructor.name,
                  style: const TextStyle(fontSize: 20, fontWeight: FontWeight.w700, fontFamily: 'Poppins'),
                ),
              ),
              if (instructor.role != null) ...[
                const SizedBox(height: 4),
                Center(
                  child: Text(
                    instructor.role!,
                    style: TextStyle(fontSize: 14, color: Colors.grey[600], fontFamily: 'Poppins'),
                  ),
                ),
              ],

              // Expertise badges
              if (instructor.expertise != null && instructor.expertise!.isNotEmpty) ...[
                const SizedBox(height: 16),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  alignment: WrapAlignment.center,
                  children: instructor.expertise!.split(',').map((skill) => Container(
                    padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                    decoration: BoxDecoration(
                      color: _teal.withValues(alpha: 0.1),
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      skill.trim(),
                      style: const TextStyle(fontSize: 12, color: _teal, fontWeight: FontWeight.w500, fontFamily: 'Poppins'),
                    ),
                  )).toList(),
                ),
              ],

              const SizedBox(height: 24),

              // Bio
              if (instructor.bio != null && instructor.bio!.isNotEmpty) ...[
                _profileSection('Tentang', instructor.bio!),
                const SizedBox(height: 16),
              ],

              // Experience
              if (instructor.experience != null && instructor.experience!.isNotEmpty) ...[
                _profileSection('Pengalaman', instructor.experience!),
                const SizedBox(height: 16),
              ],

              // Education
              if (instructor.education != null && instructor.education!.isNotEmpty) ...[
                _profileSection('Pendidikan', instructor.education!),
              ],

              const SizedBox(height: 24),
            ],
          ),
        ),
      ),
    );
  }

  Widget _profileSection(String title, String content) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          title,
          style: const TextStyle(fontSize: 16, fontWeight: FontWeight.w600, fontFamily: 'Poppins'),
        ),
        const SizedBox(height: 8),
        Text(
          content,
          style: TextStyle(fontSize: 14, color: Colors.grey[700], height: 1.5, fontFamily: 'Poppins'),
        ),
      ],
    );
  }

  String _formatPrice(double price) {
    final formatter =
        NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);
    return formatter.format(price);
  }

  String _formatDate(String dateStr) {
    try {
      final date = DateTime.parse(dateStr);
      return DateFormat('d MMM yyyy').format(date);
    } catch (_) {
      return dateStr;
    }
  }

  @override
  Widget build(BuildContext context) {
    final courseAsync = ref.watch(courseDetailProvider(widget.courseId));
    final course = courseAsync.valueOrNull;

    return Scaffold(
      backgroundColor: Colors.white,
      body: CustomScrollView(
        slivers: [
          // Hero image with overlay buttons — always visible
          SliverAppBar(
            expandedHeight: 240,
            pinned: true,
            backgroundColor: Colors.white,
            elevation: 0,
            leading: _circleButton(
              icon: Icons.arrow_back,
              onTap: () {
                if (context.canPop()) {
                  context.pop();
                } else {
                  context.go('/home');
                }
              },
            ),
            actions: [
              _circleButton(
                icon: Icons.share_outlined,
                onTap: () {},
              ),
              const SizedBox(width: 8),
            ],
            flexibleSpace: FlexibleSpaceBar(
              background: Stack(
                fit: StackFit.expand,
                children: [
                  course?.thumbnail != null
                      ? CachedNetworkImage(
                          imageUrl: course!.thumbnail!,
                          width: double.infinity,
                          height: 240,
                          fit: BoxFit.cover,
                          placeholder: (context, url) => Container(
                            color: Colors.grey[200],
                            child: const Center(
                                child: CircularProgressIndicator()),
                          ),
                          errorWidget: (context, url, error) => Container(
                            color: Colors.grey[200],
                            child: const Icon(Icons.image_not_supported,
                                size: 48, color: Colors.grey),
                          ),
                        )
                      : Container(
                          color: Colors.grey[200],
                          child: courseAsync.isLoading
                              ? const Center(child: CircularProgressIndicator())
                              : const Icon(Icons.image,
                                  size: 48, color: Colors.grey),
                        ),
                  if (course?.level != null)
                    Positioned(
                      left: 0,
                      right: 0,
                      bottom: 20,
                      child: Center(
                        child: Container(
                          width: 60,
                          height: 5,
                          decoration: BoxDecoration(
                            color: _levelColor(course!.level!),
                            borderRadius: BorderRadius.circular(3),
                            boxShadow: [
                              BoxShadow(
                                color: _levelColor(course.level!).withValues(alpha: 0.5),
                                blurRadius: 6,
                                offset: const Offset(0, 2),
                              ),
                            ],
                          ),
                        ),
                      ),
                    ),
                ],
              ),
            ),
          ),

          // Body content
          if (courseAsync.isLoading && course == null)
            const SliverFillRemaining(
              hasScrollBody: false,
              child: Center(child: CircularProgressIndicator()),
            )
          else if (courseAsync.hasError && course == null)
            SliverFillRemaining(
              hasScrollBody: false,
              child: Center(
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const Icon(Icons.error_outline,
                          size: 48, color: Colors.grey),
                      const SizedBox(height: 16),
                      Text('Gagal memuat: ${courseAsync.error}',
                          textAlign: TextAlign.center),
                      const SizedBox(height: 16),
                      ElevatedButton(
                        onPressed: () =>
                            ref.invalidate(courseDetailProvider(widget.courseId)),
                        child: const Text('Coba Lagi'),
                      ),
                    ],
                  ),
                ),
              ),
            )
          else if (course != null)
            SliverToBoxAdapter(
              child: Transform.translate(
                offset: const Offset(0, -20),
                child: Container(
                  decoration: const BoxDecoration(
                    color: Colors.white,
                    borderRadius:
                        BorderRadius.vertical(top: Radius.circular(24)),
                  ),
                  padding: const EdgeInsets.fromLTRB(20, 32, 20, 0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Category tag + bookmark
                      Row(
                        children: [
                          if (course.typeCourse != null)
                            Container(
                              padding: const EdgeInsets.symmetric(
                                  horizontal: 12, vertical: 6),
                              decoration: BoxDecoration(
                                color: _teal.withValues(alpha: 0.1),
                                borderRadius: BorderRadius.circular(20),
                              ),
                              child: Text(
                                course.typeCourse!.name,
                                style: const TextStyle(
                                  color: _teal,
                                  fontSize: 12,
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                            ),
                          const Spacer(),
                          Icon(
                            course.displayBookmarksCount > 0
                                ? Icons.bookmark
                                : Icons.bookmark_border,
                            color: _teal,
                            size: 24,
                          ),
                        ],
                      ),

                      const SizedBox(height: 12),

                      // Title
                      Text(
                        course.title,
                        style: const TextStyle(
                          fontSize: 22,
                          fontWeight: FontWeight.bold,
                          color: Color(0xFF1A1A2E),
                        ),
                      ),

                      const SizedBox(height: 12),

                      // Info row
                      Row(
                        children: [
                          const Icon(Icons.star,
                              size: 16, color: Colors.amber),
                          const SizedBox(width: 4),
                          Text(
                            course.rating.toStringAsFixed(1),
                            style: const TextStyle(
                              fontWeight: FontWeight.w600,
                              fontSize: 13,
                            ),
                          ),
                          if (course.reviewsCount != null &&
                              course.reviewsCount! > 0)
                            Text(
                              ' (${course.reviewsCount})',
                              style: TextStyle(
                                  fontSize: 13, color: Colors.grey[600]),
                            ),
                          _infoDot(),
                          Icon(Icons.access_time,
                              size: 15, color: Colors.grey[500]),
                          const SizedBox(width: 4),
                          Text(
                            course.displayDuration,
                            style: TextStyle(
                                fontSize: 13, color: Colors.grey[600]),
                          ),
                          _infoDot(),
                          Icon(Icons.play_lesson_outlined,
                              size: 15, color: Colors.grey[500]),
                          const SizedBox(width: 4),
                          Text(
                            '${course.displayLessonsCount} Materi',
                            style: TextStyle(
                                fontSize: 13, color: Colors.grey[600]),
                          ),
                        ],
                      ),

                      // Certificate badge
                      if (course.hasCertificate) ...[
                        const SizedBox(height: 12),
                        Container(
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                          decoration: BoxDecoration(
                            color: const Color(0xFFF59E0B).withValues(alpha: 0.1),
                            borderRadius: BorderRadius.circular(20),
                          ),
                          child: const Row(
                            mainAxisSize: MainAxisSize.min,
                            children: [
                              Icon(Icons.workspace_premium, size: 14, color: Color(0xFFF59E0B)),
                              SizedBox(width: 4),
                              Text(
                                'Sertifikat',
                                style: TextStyle(
                                  fontSize: 12,
                                  fontWeight: FontWeight.w600,
                                  color: Color(0xFFF59E0B),
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],

                      const SizedBox(height: 16),

                      // Description with expand/collapse
                      if (course.description != null) ...[
                        AnimatedCrossFade(
                          firstChild: Text(
                            course.description!,
                            maxLines: 3,
                            overflow: TextOverflow.ellipsis,
                            style: TextStyle(
                              fontSize: 14,
                              height: 1.6,
                              color: Colors.grey[700],
                            ),
                          ),
                          secondChild: Text(
                            course.description!,
                            style: TextStyle(
                              fontSize: 14,
                              height: 1.6,
                              color: Colors.grey[700],
                            ),
                          ),
                          crossFadeState: _descExpanded
                              ? CrossFadeState.showSecond
                              : CrossFadeState.showFirst,
                          duration: const Duration(milliseconds: 200),
                        ),
                        const SizedBox(height: 4),
                        GestureDetector(
                          onTap: () => setState(
                              () => _descExpanded = !_descExpanded),
                          child: Text(
                            _descExpanded
                                ? 'Sembunyikan'
                                : 'Selengkapnya',
                            style: const TextStyle(
                              color: _teal,
                              fontWeight: FontWeight.w600,
                              fontSize: 13,
                            ),
                          ),
                        ),
                        const SizedBox(height: 20),
                      ],

                      // Instructor cards
                      if (course.instructors.isNotEmpty) ...[
                        for (final instructor in course.instructors) ...[
                          GestureDetector(
                            onTap: () => _showInstructorProfile(context, instructor),
                            child: Container(
                              padding: const EdgeInsets.all(14),
                              decoration: BoxDecoration(
                                color: Colors.grey[50],
                                borderRadius: BorderRadius.circular(14),
                              ),
                              child: Row(
                                children: [
                                  CircleAvatar(
                                    radius: 22,
                                    backgroundColor:
                                        _teal.withValues(alpha: 0.15),
                                    backgroundImage:
                                        instructor.avatar != null
                                            ? CachedNetworkImageProvider(
                                                instructor.avatar!)
                                            : null,
                                    child: instructor.avatar == null
                                        ? Text(
                                            instructor.name.isNotEmpty
                                                ? instructor.name[0].toUpperCase()
                                                : 'I',
                                            style: const TextStyle(
                                              color: _teal,
                                              fontWeight: FontWeight.bold,
                                              fontSize: 18,
                                            ),
                                          )
                                        : null,
                                  ),
                                  const SizedBox(width: 12),
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment:
                                          CrossAxisAlignment.start,
                                      children: [
                                        Text(
                                          instructor.name,
                                          style: const TextStyle(
                                            fontWeight: FontWeight.w600,
                                            fontSize: 15,
                                          ),
                                        ),
                                        if (instructor.role != null)
                                          Text(
                                            instructor.role!,
                                            style: TextStyle(
                                              fontSize: 13,
                                              color: Colors.grey[600],
                                            ),
                                          ),
                                      ],
                                    ),
                                  ),
                                  Icon(Icons.chevron_right, color: Colors.grey[400]),
                                ],
                              ),
                            ),
                          ),
                          const SizedBox(height: 8),
                        ],
                        const SizedBox(height: 16),
                      ],

                      // Tab chips
                      Row(
                        children: [
                          _tabChip('Materi Kursus', 0),
                          const SizedBox(width: 10),
                          _tabChip('Ulasan', 1),
                        ],
                      ),

                      const SizedBox(height: 16),

                      // Tab content
                      if (_selectedTab == 0)
                        _buildMaterialsList(course.displayMaterials, course.isPurchased)
                      else
                        _buildReviewsList(course),

                      // Bottom spacing for sticky button
                      const SizedBox(height: 100),
                    ],
                  ),
                ),
              ),
            ),
        ],
      ),

      // Sticky bottom button — only for unpurchased courses
      bottomNavigationBar: course != null && !course.isPurchased
          ? Container(
              padding:
                  const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
              decoration: BoxDecoration(
                color: Colors.white,
                boxShadow: [
                  BoxShadow(
                    color: Colors.black.withValues(alpha: 0.06),
                    blurRadius: 10,
                    offset: const Offset(0, -4),
                  ),
                ],
              ),
              child: SafeArea(
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        mainAxisSize: MainAxisSize.min,
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'Harga',
                            style: TextStyle(
                              fontSize: 12,
                              color: Colors.grey[500],
                            ),
                          ),
                          if (course.hasDiscount) ...[
                            Text(
                              _formatPrice(course.priceValue),
                              style: TextStyle(
                                fontSize: 13,
                                color: Colors.grey[400],
                                decoration: TextDecoration.lineThrough,
                                decorationColor: Colors.grey[400],
                              ),
                            ),
                          ],
                          Text(
                            _formatPrice(course.finalPrice),
                            style: const TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFF1A1A2E),
                            ),
                          ),
                        ],
                      ),
                    ),
                    SizedBox(
                      height: 48,
                      child: ElevatedButton(
                        onPressed: () => context.pushNamed(
                          'checkout',
                          pathParameters: {'courseId': widget.courseId.toString()},
                        ),
                        style: ElevatedButton.styleFrom(
                          backgroundColor: _teal,
                          foregroundColor: Colors.white,
                          shape: RoundedRectangleBorder(
                            borderRadius: BorderRadius.circular(14),
                          ),
                          elevation: 0,
                          padding:
                              const EdgeInsets.symmetric(horizontal: 28),
                        ),
                        child: const Text(
                          'Beli Kursus',
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                    ),
                  ],
                ),
              ),
            )
          : null,
    );
  }

  Widget _circleButton({
    required IconData icon,
    required VoidCallback onTap,
  }) {
    return Padding(
      padding: const EdgeInsets.all(8),
      child: GestureDetector(
        onTap: onTap,
        child: Container(
          width: 38,
          height: 38,
          decoration: BoxDecoration(
            color: Colors.white.withValues(alpha: 0.9),
            shape: BoxShape.circle,
            boxShadow: [
              BoxShadow(
                color: Colors.black.withValues(alpha: 0.08),
                blurRadius: 6,
              ),
            ],
          ),
          child: Icon(icon, size: 20, color: const Color(0xFF1A1A2E)),
        ),
      ),
    );
  }

  static Color _levelColor(String level) {
    switch (level) {
      case 'beginner':
        return const Color(0xFF4CAF50);
      case 'intermediate':
        return const Color(0xFFFF9800);
      case 'advanced':
        return const Color(0xFFF44336);
      default:
        return const Color(0xFF9CA3AF);
    }
  }

  Widget _infoDot() {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 8),
      child: Text(
        '\u00B7',
        style: TextStyle(
          fontSize: 18,
          fontWeight: FontWeight.bold,
          color: Colors.grey[400],
        ),
      ),
    );
  }

  Widget _tabChip(String label, int index) {
    final selected = _selectedTab == index;
    return GestureDetector(
      onTap: () => setState(() => _selectedTab = index),
      child: Container(
        padding:
            const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
        decoration: BoxDecoration(
          color: selected ? _teal : Colors.grey[100],
          borderRadius: BorderRadius.circular(24),
        ),
        child: Text(
          label,
          style: TextStyle(
            color: selected ? Colors.white : Colors.grey[600],
            fontWeight: FontWeight.w600,
            fontSize: 14,
          ),
        ),
      ),
    );
  }

  // Group materials by section and render with section headers
  Widget _buildMaterialsList(List<MaterialModel> materials, bool isPurchased) {
    if (materials.isEmpty) {
      return Padding(
        padding: const EdgeInsets.symmetric(vertical: 16),
        child: Text('Belum ada materi',
            style: TextStyle(color: Colors.grey[500])),
      );
    }

    // Group by section
    final grouped = <String?, List<MapEntry<int, MaterialModel>>>{};
    for (var i = 0; i < materials.length; i++) {
      final section = materials[i].section;
      grouped.putIfAbsent(section, () => []);
      grouped[section]!.add(MapEntry(i, materials[i]));
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: grouped.entries.map((entry) {
        final sectionName = entry.key;
        final items = entry.value;

        return Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // Section header
            if (sectionName != null && sectionName.isNotEmpty) ...[
              Padding(
                padding: const EdgeInsets.only(bottom: 10, top: 6),
                child: Text(
                  sectionName,
                  style: const TextStyle(
                    fontSize: 15,
                    fontWeight: FontWeight.w600,
                    color: Color(0xFF1A1A2E),
                  ),
                ),
              ),
            ],
            // Material items
            ...items.map((entry) => _buildMaterialItem(
                entry.value, entry.key, materials, isPurchased)),
          ],
        );
      }).toList(),
    );
  }

  Widget _buildMaterialItem(
      MaterialModel m, int index, List<MaterialModel> allMaterials, bool isPurchased) {
    final locked = m.isLocked ?? true;
    final done = m.isDone;
    final isQuiz = m.isQuiz;

    // Determine icon
    IconData icon;
    if (locked) {
      icon = Icons.lock_outline;
    } else if (done) {
      icon = Icons.check_circle;
    } else if (isQuiz) {
      icon = Icons.quiz_outlined;
    } else {
      icon = Icons.play_circle_outline;
    }

    // Determine icon color
    Color iconColor;
    if (locked) {
      iconColor = Colors.grey[400]!;
    } else if (done) {
      iconColor = const Color(0xFF10B981);
    } else {
      iconColor = _teal;
    }

    return Padding(
      padding: const EdgeInsets.only(bottom: 10),
      child: GestureDetector(
        onTap: locked
            ? null
            : () async {
                if (isQuiz && m.quiz != null) {
                  await context.push(
                    '/quiz/${m.quiz!.id}',
                    extra: {
                      'courseId': widget.courseId,
                      'passingScore': null, // will be fetched from API
                    },
                  );
                  ref.invalidate(courseDetailProvider(widget.courseId));
                } else if (m.video != null) {
                  await context.push(
                    '/video/${m.video!.id}',
                    extra: isPurchased
                        ? {
                            'courseId': widget.courseId,
                            'materials': allMaterials,
                            'currentIndex': index,
                          }
                        : null,
                  );
                  ref.invalidate(courseDetailProvider(widget.courseId));
                }
              },
        child: Container(
          padding:
              const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
          decoration: BoxDecoration(
            color: Colors.grey[50],
            borderRadius: BorderRadius.circular(12),
          ),
          child: Row(
            children: [
              Container(
                width: 36,
                height: 36,
                decoration: BoxDecoration(
                  color: locked
                      ? Colors.grey.withValues(alpha: 0.12)
                      : done
                          ? const Color(0xFF10B981).withValues(alpha: 0.12)
                          : _teal.withValues(alpha: 0.12),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Icon(icon, color: iconColor, size: 20),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      m.name,
                      style: TextStyle(
                        fontWeight: FontWeight.w500,
                        fontSize: 14,
                        color: locked ? Colors.grey[500] : const Color(0xFF1A1A2E),
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      isQuiz ? 'Quiz ${index + 1}' : 'Lecture ${index + 1}',
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.grey[500],
                      ),
                    ),
                  ],
                ),
              ),
              if (locked)
                Icon(Icons.lock_outline,
                    size: 18, color: Colors.grey[400])
              else if (isQuiz && m.bestScore != null)
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: const Color(0xFF10B981).withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Text(
                    'Skor: ${m.bestScore}%',
                    style: const TextStyle(
                      fontSize: 11,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFF10B981),
                    ),
                  ),
                )
              else if (done)
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                  decoration: BoxDecoration(
                    color: const Color(0xFF10B981).withValues(alpha: 0.1),
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: const Text(
                    'Selesai',
                    style: TextStyle(
                      fontSize: 11,
                      fontWeight: FontWeight.w600,
                      color: Color(0xFF10B981),
                    ),
                  ),
                )
              else if (isQuiz)
                const Icon(Icons.arrow_forward_ios,
                    size: 16, color: _teal)
              else
                const Icon(Icons.play_arrow,
                    size: 18, color: _teal),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildReviewsList(CourseModel course) {
    final currentUser = ref.watch(currentUserProvider);
    final embeddedReviews = course.displayReviews;

    // Determine which reviews to display
    List<ReviewModel> allReviews;
    Widget reviewsContent;

    if (embeddedReviews.isNotEmpty) {
      allReviews = embeddedReviews;
      reviewsContent = _reviewsColumn(embeddedReviews);
    } else {
      final reviewsAsync = ref.watch(courseReviewsProvider(widget.courseId));
      allReviews = reviewsAsync.valueOrNull ?? [];
      reviewsContent = reviewsAsync.when(
        data: (reviews) {
          if (reviews.isEmpty) {
            return Padding(
              padding: const EdgeInsets.symmetric(vertical: 16),
              child: Text('Belum ada ulasan',
                  style: TextStyle(color: Colors.grey[500])),
            );
          }
          return _reviewsColumn(reviews.take(5).toList());
        },
        loading: () => const Padding(
          padding: EdgeInsets.symmetric(vertical: 24),
          child: Center(child: CircularProgressIndicator()),
        ),
        error: (_, __) => Padding(
          padding: const EdgeInsets.symmetric(vertical: 16),
          child: Text('Gagal memuat ulasan',
              style: TextStyle(color: Colors.grey[500])),
        ),
      );
    }

    // Check if user already reviewed
    final hasReviewed = currentUser != null &&
        allReviews.any((r) => r.userId == currentUser.id);

    final showForm = course.isPurchased &&
        !hasReviewed &&
        !_reviewSubmitted;

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        if (showForm) ...[
          _buildReviewForm(),
          const SizedBox(height: 20),
        ],
        reviewsContent,
      ],
    );
  }

  Widget _reviewsColumn(List<ReviewModel> reviews) {
    return Column(
      children: reviews.map((r) => _buildReviewItem(r)).toList(),
    );
  }

  Widget _buildReviewForm() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.grey[50],
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: Colors.grey[200]!),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            'Tulis Ulasan',
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w600,
              color: Color(0xFF1A1A2E),
            ),
          ),
          const SizedBox(height: 12),
          // Star rating picker
          Row(
            children: List.generate(5, (i) {
              return GestureDetector(
                onTap: () => setState(() => _reviewRating = i + 1),
                child: Padding(
                  padding: const EdgeInsets.only(right: 4),
                  child: Icon(
                    i < _reviewRating ? Icons.star : Icons.star_border,
                    size: 32,
                    color: Colors.amber,
                  ),
                ),
              );
            }),
          ),
          const SizedBox(height: 12),
          // Comment field
          TextField(
            controller: _reviewCommentController,
            maxLines: 3,
            decoration: InputDecoration(
              hintText: 'Tulis ulasan Anda...',
              hintStyle: TextStyle(color: Colors.grey[400]),
              filled: true,
              fillColor: Colors.white,
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(10),
                borderSide: BorderSide(color: Colors.grey[300]!),
              ),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(10),
                borderSide: BorderSide(color: Colors.grey[300]!),
              ),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(10),
                borderSide: const BorderSide(color: _teal),
              ),
              contentPadding: const EdgeInsets.all(12),
            ),
          ),
          const SizedBox(height: 12),
          // Submit button
          SizedBox(
            width: double.infinity,
            height: 44,
            child: ElevatedButton(
              onPressed: _reviewRating == 0 || _isSubmittingReview
                  ? null
                  : _submitReview,
              style: ElevatedButton.styleFrom(
                backgroundColor: _teal,
                foregroundColor: Colors.white,
                disabledBackgroundColor: Colors.grey[300],
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(10),
                ),
                elevation: 0,
              ),
              child: _isSubmittingReview
                  ? const SizedBox(
                      width: 20,
                      height: 20,
                      child: CircularProgressIndicator(
                        strokeWidth: 2,
                        color: Colors.white,
                      ),
                    )
                  : const Text(
                      'Kirim Ulasan',
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
            ),
          ),
        ],
      ),
    );
  }

  Future<void> _submitReview() async {
    debugPrint('=== SUBMIT REVIEW START === rating=$_reviewRating courseId=${widget.courseId}');
    setState(() => _isSubmittingReview = true);

    final comment = _reviewCommentController.text.trim();

    // Step 1: API call
    bool apiSuccess = false;
    try {
      final apiService = ref.read(apiServiceProvider);
      final response = await apiService.post(
        '/api/courses/${widget.courseId}/reviews',
        data: {
          'rating': _reviewRating,
          if (comment.isNotEmpty) 'comment': comment,
        },
      );
      debugPrint('=== REVIEW API OK === status=${response.statusCode}');
      apiSuccess = true;
    } on ApiException catch (e) {
      debugPrint('=== REVIEW ApiException === ${e.message} (${e.statusCode})');
      if (!mounted) return;
      setState(() => _isSubmittingReview = false);
      SnackbarUtils.showError(context, e.message);
      return;
    } on NetworkException catch (e) {
      debugPrint('=== REVIEW NetworkException === ${e.message}');
      if (!mounted) return;
      setState(() => _isSubmittingReview = false);
      SnackbarUtils.showError(context, e.message);
      return;
    } catch (e, stack) {
      debugPrint('=== REVIEW UNKNOWN ERROR === $e');
      debugPrint('$stack');
      if (!mounted) return;
      setState(() => _isSubmittingReview = false);
      SnackbarUtils.showError(context, 'Gagal mengirim ulasan');
      return;
    }

    // Step 2: Update UI (only if API succeeded)
    if (!mounted || !apiSuccess) return;
    setState(() {
      _reviewSubmitted = true;
      _isSubmittingReview = false;
    });
    ref.invalidate(courseDetailProvider(widget.courseId));
    ref.invalidate(courseReviewsProvider(widget.courseId));
    SnackbarUtils.showSuccess(context, 'Ulasan berhasil dikirim!');
  }

  Widget _buildReviewItem(ReviewModel review) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 14),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          CircleAvatar(
            radius: 20,
            backgroundColor: _teal.withValues(alpha: 0.12),
            child: Text(
              (review.user?.name ?? 'U')[0].toUpperCase(),
              style: const TextStyle(
                color: _teal,
                fontWeight: FontWeight.w600,
                fontSize: 16,
              ),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Expanded(
                      child: Text(
                        review.user?.name ?? 'Pengguna',
                        style: const TextStyle(
                          fontWeight: FontWeight.w600,
                          fontSize: 14,
                        ),
                      ),
                    ),
                    if (review.createdAt != null)
                      Text(
                        _formatDate(review.createdAt!),
                        style: TextStyle(
                            fontSize: 11, color: Colors.grey[500]),
                      ),
                  ],
                ),
                const SizedBox(height: 4),
                Row(
                  children: List.generate(
                    5,
                    (i) => Icon(
                      i < (review.rating ?? 0)
                          ? Icons.star
                          : Icons.star_border,
                      size: 14,
                      color: Colors.amber,
                    ),
                  ),
                ),
                if (review.comment != null) ...[
                  const SizedBox(height: 6),
                  Text(
                    review.comment!,
                    style: TextStyle(
                      fontSize: 13,
                      color: Colors.grey[700],
                      height: 1.4,
                    ),
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }
}
