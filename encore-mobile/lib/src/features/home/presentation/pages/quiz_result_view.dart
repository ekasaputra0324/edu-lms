import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../my_courses/presentation/providers/my_courses_provider.dart';
import '../providers/course_provider.dart';

class QuizResultView extends ConsumerStatefulWidget {
  final String quizId;
  final Map<String, dynamic> result;
  final String? courseId;
  final int? passingScore;

  const QuizResultView({
    super.key,
    required this.quizId,
    required this.result,
    this.courseId,
    this.passingScore,
  });

  @override
  ConsumerState<QuizResultView> createState() => _QuizResultViewState();
}

class _QuizResultViewState extends ConsumerState<QuizResultView> {
  static const _teal = Color(0xFF00BECF);

  @override
  void initState() {
    super.initState();
    // Invalidate providers so progress updates in Kursus Saya
    WidgetsBinding.instance.addPostFrameCallback((_) {
      if (widget.courseId != null) {
        ref.invalidate(courseMaterialsProvider(widget.courseId!));
        ref.invalidate(courseDetailProvider(widget.courseId!));
      }
      ref.invalidate(myCoursesProvider);
      ref.invalidate(certificatesProvider);
    });
  }

  @override
  Widget build(BuildContext context) {
    final score = widget.result['score'] as int? ?? 0;
    final correctCount = widget.result['correct_count'] as int? ?? 0;
    final totalQuestions = widget.result['total_questions'] as int? ?? 0;
    final passed = widget.result['passed'] as bool? ?? false;
    final bestScore = widget.result['best_score'] as int? ?? score;
    final effectivePassingScore =
        widget.result['passing_score'] as int? ?? widget.passingScore ?? 70;

    final scoreColor = passed ? const Color(0xFF10B981) : Colors.red;
    final isPerfect = score >= 100;

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        automaticallyImplyLeading: false,
        title: const Text(
          'Hasil Quiz',
          style: TextStyle(
            color: Color(0xFF1A1A2E),
            fontSize: 16,
            fontWeight: FontWeight.w600,
          ),
        ),
      ),
      body: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            children: [
              const Spacer(),

              // Score circle
              SizedBox(
                width: 180,
                height: 180,
                child: Stack(
                  alignment: Alignment.center,
                  children: [
                    SizedBox(
                      width: 180,
                      height: 180,
                      child: CircularProgressIndicator(
                        value: score / 100,
                        strokeWidth: 12,
                        backgroundColor: Colors.grey[200],
                        valueColor:
                            AlwaysStoppedAnimation<Color>(scoreColor),
                        strokeCap: StrokeCap.round,
                      ),
                    ),
                    Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(
                          '$score',
                          style: TextStyle(
                            fontSize: 48,
                            fontWeight: FontWeight.w800,
                            color: scoreColor,
                          ),
                        ),
                        Text(
                          'dari 100',
                          style: TextStyle(
                            fontSize: 14,
                            color: Colors.grey[500],
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 24),

              // Status badge
              Container(
                padding:
                    const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
                decoration: BoxDecoration(
                  color: scoreColor.withValues(alpha: 0.1),
                  borderRadius: BorderRadius.circular(24),
                ),
                child: Row(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Icon(
                      passed ? Icons.check_circle : Icons.cancel,
                      color: scoreColor,
                      size: 20,
                    ),
                    const SizedBox(width: 8),
                    Text(
                      passed
                          ? (isPerfect ? 'Sempurna!' : 'Lulus!')
                          : 'Belum Lulus',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: scoreColor,
                      ),
                    ),
                  ],
                ),
              ),

              // Completion message
              if (passed) ...[
                const SizedBox(height: 12),
                Text(
                  isPerfect
                      ? 'Kamu menjawab semua soal dengan benar!'
                      : 'Quiz ini dianggap selesai. Kamu bisa coba lagi untuk meningkatkan skor.',
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 13,
                    color: Colors.grey[600],
                    fontFamily: 'Poppins',
                  ),
                ),
              ],

              const SizedBox(height: 20),

              // Stats
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.grey[50],
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Row(
                  children: [
                    _buildStatItem(
                      'Benar',
                      '$correctCount / $totalQuestions',
                      const Color(0xFF10B981),
                    ),
                    Container(
                      width: 1,
                      height: 40,
                      color: Colors.grey[300],
                    ),
                    _buildStatItem(
                      'Skor',
                      '$score%',
                      _teal,
                    ),
                    Container(
                      width: 1,
                      height: 40,
                      color: Colors.grey[300],
                    ),
                    _buildStatItem(
                      'KKM',
                      '$effectivePassingScore%',
                      Colors.grey[600]!,
                    ),
                    if (bestScore > score) ...[
                      Container(
                        width: 1,
                        height: 40,
                        color: Colors.grey[300],
                      ),
                      _buildStatItem(
                        'Terbaik',
                        '$bestScore%',
                        const Color(0xFFF59E0B),
                      ),
                    ],
                  ],
                ),
              ),

              const Spacer(),

              // Retry button — always available so user can improve to 100%
              if (!isPerfect) ...[
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () {
                      context.pushReplacement(
                        '/quiz/${widget.quizId}',
                        extra: {
                          'courseId': widget.courseId,
                          'passingScore': widget.passingScore,
                        },
                      );
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: passed ? Colors.white : _teal,
                      foregroundColor: passed ? _teal : Colors.white,
                      side: passed ? const BorderSide(color: _teal) : null,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                    child: Text(
                      passed ? 'Tingkatkan Skor' : 'Coba Lagi',
                      style: const TextStyle(
                          fontWeight: FontWeight.w600, fontSize: 15),
                    ),
                  ),
                ),
                const SizedBox(height: 10),
              ],

              // Back to course button
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    if (context.canPop()) {
                      context.pop();
                    } else if (widget.courseId != null) {
                      context.go('/course/${widget.courseId}');
                    } else {
                      context.go('/home');
                    }
                  },
                  style: ElevatedButton.styleFrom(
                    backgroundColor: passed && isPerfect ? _teal : Colors.white,
                    foregroundColor: passed && isPerfect ? Colors.white : _teal,
                    side: passed && isPerfect
                        ? null
                        : const BorderSide(color: _teal),
                    padding: const EdgeInsets.symmetric(vertical: 14),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: const Text(
                    'Kembali ke Kursus',
                    style:
                        TextStyle(fontWeight: FontWeight.w600, fontSize: 15),
                  ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildStatItem(String label, String value, Color color) {
    return Expanded(
      child: Column(
        children: [
          Text(
            value,
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w700,
              color: color,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            label,
            style: TextStyle(
              fontSize: 12,
              color: Colors.grey[500],
            ),
          ),
        ],
      ),
    );
  }
}
