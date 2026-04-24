import 'dart:async';
import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:go_router/go_router.dart';
import '../../../../core/utils/snackbar_utils.dart';
import '../../../../shared/models/quiz_model.dart';
import '../../../../shared/models/quiz_question_model.dart';
import '../../../../shared/models/quiz_option_model.dart';
import '../../data/services/quiz_service.dart';

class QuizView extends ConsumerStatefulWidget {
  final String quizId;
  final String? courseId;
  final int? passingScore;

  const QuizView({
    super.key,
    required this.quizId,
    this.courseId,
    this.passingScore,
  });

  @override
  ConsumerState<QuizView> createState() => _QuizViewState();
}

class _QuizViewState extends ConsumerState<QuizView> {
  static const _teal = Color(0xFF00BECF);

  QuizModel? _quiz;
  bool _isLoading = true;
  String? _error;
  bool _isSubmitting = false;

  // Previous attempt data
  bool _hasAttempt = false;
  int? _bestScore;
  int? _lastScore;
  int? _lastCorrectCount;
  int? _lastTotalQuestions;
  int _attemptCount = 0;
  bool _showingPreviousResult = false; // true = show score screen, false = show quiz

  // Selected answers: questionId -> optionId
  final Map<String, String> _selectedAnswers = {};

  // Timer
  Timer? _timer;
  int _remainingSeconds = 0;
  DateTime? _startedAt;

  // Scroll to unanswered question
  final ScrollController _scrollController = ScrollController();
  final Map<String, GlobalKey> _questionKeys = {};

  @override
  void initState() {
    super.initState();
    _loadQuiz();
  }

  @override
  void dispose() {
    _timer?.cancel();
    _scrollController.dispose();
    super.dispose();
  }

  Future<void> _loadQuiz() async {
    try {
      final data = await ref.read(quizServiceProvider).getQuiz(widget.quizId);
      final quizData = data['quiz'] as Map<String, dynamic>;
      final quiz = QuizModel.fromJson(quizData);
      final attempts = data['attempts'] as List? ?? [];
      final bestScore = data['best_score'] as int?;

      setState(() {
        _quiz = quiz;
        _isLoading = false;
        _bestScore = bestScore;
        _attemptCount = attempts.length;

        if (attempts.isNotEmpty) {
          _hasAttempt = true;
          _showingPreviousResult = true;
          final lastAttempt = attempts.first as Map<String, dynamic>;
          _lastScore = lastAttempt['score'] as int? ?? 0;
          _lastCorrectCount = lastAttempt['correct_count'] as int? ?? 0;
          _lastTotalQuestions = lastAttempt['total_questions'] as int? ?? 0;
        } else {
          // First attempt — initialize timer immediately
          _startedAt = DateTime.now();
          if (quiz.timeLimitMinutes != null && quiz.timeLimitMinutes! > 0) {
            _remainingSeconds = quiz.timeLimitMinutes! * 60;
          }
        }
      });

      // Start timer outside setState if first attempt with time limit
      if (attempts.isEmpty &&
          quiz.timeLimitMinutes != null &&
          quiz.timeLimitMinutes! > 0) {
        _startTimer();
      }
    } catch (e) {
      setState(() {
        _error = e.toString();
        _isLoading = false;
      });
    }
  }

  void _startQuiz() {
    setState(() {
      _showingPreviousResult = false;
      _selectedAnswers.clear();
      _startedAt = DateTime.now();
    });

    if (_quiz!.timeLimitMinutes != null && _quiz!.timeLimitMinutes! > 0) {
      _remainingSeconds = _quiz!.timeLimitMinutes! * 60;
      _startTimer();
    }
  }

  void _startTimer() {
    _timer = Timer.periodic(const Duration(seconds: 1), (_) {
      if (_remainingSeconds <= 0) {
        _timer?.cancel();
        _submitQuiz();
        return;
      }
      setState(() => _remainingSeconds--);
    });
  }

  String get _timerDisplay {
    final mins = _remainingSeconds ~/ 60;
    final secs = _remainingSeconds % 60;
    return '${mins.toString().padLeft(2, '0')}:${secs.toString().padLeft(2, '0')}';
  }

  void _scrollToFirstUnanswered() {
    final questions = _quiz!.displayQuestions;
    for (final q in questions) {
      if (!_selectedAnswers.containsKey(q.id)) {
        final key = _questionKeys[q.id];
        if (key?.currentContext != null) {
          Scrollable.ensureVisible(
            key!.currentContext!,
            duration: const Duration(milliseconds: 400),
            curve: Curves.easeInOut,
            alignment: 0.1,
          );
        }
        return;
      }
    }
  }

  Future<void> _submitQuiz() async {
    if (_isSubmitting || _quiz == null) return;

    // Check for unanswered questions
    final questions = _quiz!.displayQuestions;
    final unanswered = questions.where((q) => !_selectedAnswers.containsKey(q.id)).toList();

    if (unanswered.isNotEmpty) {
      final unansweredNumbers = unanswered.map((q) {
        final idx = questions.indexOf(q) + 1;
        return idx.toString();
      }).join(', ');

      SnackbarUtils.showWarning(
        context,
        'Soal nomor $unansweredNumbers belum dijawab',
      );

      // Scroll to first unanswered question
      _scrollToFirstUnanswered();
      return;
    }

    setState(() => _isSubmitting = true);

    try {
      final answers = questions.map((q) {
        return {
          'question_id': q.id,
          'option_id': _selectedAnswers[q.id],
        };
      }).toList();

      final result = await ref.read(quizServiceProvider).submitQuiz(
        widget.quizId,
        answers,
        startedAt: _startedAt?.toIso8601String(),
      );

      _timer?.cancel();

      if (mounted) {
        context.pushReplacement(
          '/quiz/${widget.quizId}/result',
          extra: {
            'result': result,
            'courseId': widget.courseId,
            'passingScore': widget.passingScore,
          },
        );
      }
    } catch (e) {
      setState(() => _isSubmitting = false);
      if (mounted) {
        SnackbarUtils.showError(context, 'Gagal mengirim jawaban');
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_isLoading) {
      return Scaffold(
        appBar: AppBar(title: const Text('Quiz')),
        body: const Center(child: CircularProgressIndicator()),
      );
    }

    if (_error != null || _quiz == null) {
      return Scaffold(
        appBar: AppBar(title: const Text('Quiz')),
        body: Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              Icon(Icons.error_outline, size: 48, color: Colors.grey[400]),
              const SizedBox(height: 12),
              Text(_error ?? 'Quiz tidak ditemukan',
                  style: TextStyle(color: Colors.grey[600])),
              const SizedBox(height: 16),
              ElevatedButton(
                onPressed: () {
                  setState(() {
                    _isLoading = true;
                    _error = null;
                  });
                  _loadQuiz();
                },
                child: const Text('Coba Lagi'),
              ),
            ],
          ),
        ),
      );
    }

    // Show previous result screen if user has attempts
    if (_showingPreviousResult && _hasAttempt) {
      return _buildPreviousResultScreen();
    }

    return _buildQuizScreen();
  }

  // ─── Previous Result Screen ───────────────────────────────────

  Widget _buildPreviousResultScreen() {
    final effectivePassingScore = widget.passingScore ?? 70;
    final passed = (_bestScore ?? 0) >= effectivePassingScore;
    final scoreColor = passed ? const Color(0xFF10B981) : Colors.red;
    final isPerfect = (_bestScore ?? 0) >= 100;

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back, color: Color(0xFF1A1A2E)),
          onPressed: () {
            if (context.canPop()) {
              context.pop();
            } else if (widget.courseId != null) {
              context.go('/course/${widget.courseId}');
            } else {
              context.go('/home');
            }
          },
        ),
        title: Text(
          _quiz!.title,
          style: const TextStyle(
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

              // Score circle — show best score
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
                        value: (_bestScore ?? 0) / 100,
                        strokeWidth: 12,
                        backgroundColor: Colors.grey[200],
                        valueColor: AlwaysStoppedAnimation<Color>(scoreColor),
                        strokeCap: StrokeCap.round,
                      ),
                    ),
                    Column(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Text(
                          '${_bestScore ?? 0}',
                          style: TextStyle(
                            fontSize: 48,
                            fontWeight: FontWeight.w800,
                            color: scoreColor,
                          ),
                        ),
                        Text(
                          'Skor Terbaik',
                          style: TextStyle(
                            fontSize: 13,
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
                padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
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
                      'Terakhir',
                      '${_lastCorrectCount ?? 0} / ${_lastTotalQuestions ?? 0}',
                      _teal,
                    ),
                    Container(width: 1, height: 40, color: Colors.grey[300]),
                    _buildStatItem(
                      'Skor Terakhir',
                      '${_lastScore ?? 0}%',
                      _teal,
                    ),
                    Container(width: 1, height: 40, color: Colors.grey[300]),
                    _buildStatItem(
                      'KKM',
                      '$effectivePassingScore%',
                      Colors.grey[600]!,
                    ),
                  ],
                ),
              ),

              const SizedBox(height: 12),

              // Attempt count
              Text(
                'Sudah dikerjakan $_attemptCount kali',
                style: TextStyle(
                  fontSize: 13,
                  color: Colors.grey[500],
                  fontFamily: 'Poppins',
                ),
              ),

              const Spacer(),

              // Retry button
              if (!isPerfect) ...[
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton.icon(
                    onPressed: _startQuiz,
                    icon: const Icon(Icons.replay),
                    label: Text(
                      passed ? 'Tingkatkan Skor' : 'Kerjakan Ulang',
                      style: const TextStyle(
                          fontWeight: FontWeight.w600, fontSize: 15),
                    ),
                    style: ElevatedButton.styleFrom(
                      backgroundColor: _teal,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 10),
              ],

              // Back button
              SizedBox(
                width: double.infinity,
                child: OutlinedButton(
                  onPressed: () {
                    if (context.canPop()) {
                      context.pop();
                    } else if (widget.courseId != null) {
                      context.go('/course/${widget.courseId}');
                    } else {
                      context.go('/home');
                    }
                  },
                  style: OutlinedButton.styleFrom(
                    foregroundColor: _teal,
                    side: const BorderSide(color: _teal),
                    padding: const EdgeInsets.symmetric(vertical: 14),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: const Text(
                    'Kembali ke Kursus',
                    style: TextStyle(fontWeight: FontWeight.w600, fontSize: 15),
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

  // ─── Quiz Questions Screen ────────────────────────────────────

  Widget _buildQuizScreen() {
    final questions = _quiz!.displayQuestions;
    final answeredCount = _selectedAnswers.length;

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.close, color: Color(0xFF1A1A2E)),
          onPressed: () => _showExitDialog(),
        ),
        title: Text(
          _quiz!.title,
          style: const TextStyle(
            color: Color(0xFF1A1A2E),
            fontSize: 16,
            fontWeight: FontWeight.w600,
          ),
        ),
        actions: [
          if (_quiz!.timeLimitMinutes != null) ...[
            Container(
              margin: const EdgeInsets.only(right: 16),
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              decoration: BoxDecoration(
                color: _remainingSeconds < 60
                    ? Colors.red.withValues(alpha: 0.1)
                    : _teal.withValues(alpha: 0.1),
                borderRadius: BorderRadius.circular(20),
              ),
              child: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Icon(Icons.timer,
                      size: 16,
                      color: _remainingSeconds < 60 ? Colors.red : _teal),
                  const SizedBox(width: 4),
                  Text(
                    _timerDisplay,
                    style: TextStyle(
                      fontWeight: FontWeight.w600,
                      color: _remainingSeconds < 60 ? Colors.red : _teal,
                    ),
                  ),
                ],
              ),
            ),
          ],
        ],
      ),
      body: Column(
        children: [
          // Progress bar
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 8),
            child: Column(
              children: [
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Dijawab $answeredCount / ${questions.length}',
                      style: TextStyle(
                        fontSize: 13,
                        color: Colors.grey[600],
                        fontWeight: FontWeight.w500,
                      ),
                    ),
                    Text(
                      '${questions.isEmpty ? 0 : (answeredCount * 100 / questions.length).round()}%',
                      style: const TextStyle(
                        fontSize: 13,
                        color: _teal,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 6),
                ClipRRect(
                  borderRadius: BorderRadius.circular(4),
                  child: LinearProgressIndicator(
                    value: questions.isEmpty ? 0 : answeredCount / questions.length,
                    minHeight: 6,
                    backgroundColor: Colors.grey[200],
                    valueColor: const AlwaysStoppedAnimation<Color>(_teal),
                  ),
                ),
              ],
            ),
          ),

          // Questions
          Expanded(
            child: ListView.builder(
              controller: _scrollController,
              padding: const EdgeInsets.fromLTRB(20, 8, 20, 20),
              itemCount: questions.length,
              itemBuilder: (context, index) =>
                  _buildQuestionCard(questions[index], index),
            ),
          ),

          // Submit button
          Container(
            padding: const EdgeInsets.all(20),
            decoration: BoxDecoration(
              color: Colors.white,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withValues(alpha: 0.05),
                  blurRadius: 10,
                  offset: const Offset(0, -2),
                ),
              ],
            ),
            child: SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isSubmitting ? null : _submitQuiz,
                style: ElevatedButton.styleFrom(
                  backgroundColor: _teal,
                  foregroundColor: Colors.white,
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(12),
                  ),
                ),
                child: _isSubmitting
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(
                            strokeWidth: 2, color: Colors.white),
                      )
                    : Text(
                        answeredCount < questions.length
                            ? 'Submit (${questions.length - answeredCount} belum dijawab)'
                            : 'Submit Jawaban',
                        style: const TextStyle(
                            fontWeight: FontWeight.w600, fontSize: 15),
                      ),
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildQuestionCard(QuizQuestionModel question, int index) {
    final selectedOptionId = _selectedAnswers[question.id];
    final key = _questionKeys.putIfAbsent(question.id, () => GlobalKey());

    return Container(
      key: key,
      margin: const EdgeInsets.only(bottom: 16),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.grey[50],
        borderRadius: BorderRadius.circular(12),
        border: Border.all(
          color: selectedOptionId != null
              ? _teal.withValues(alpha: 0.3)
              : Colors.grey.withValues(alpha: 0.15),
        ),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Question number + text
          Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                width: 28,
                height: 28,
                decoration: BoxDecoration(
                  color: selectedOptionId != null
                      ? _teal
                      : Colors.grey[300],
                  borderRadius: BorderRadius.circular(8),
                ),
                child: Center(
                  child: Text(
                    '${index + 1}',
                    style: const TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.w700,
                      fontSize: 13,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 10),
              Expanded(
                child: Text(
                  question.question,
                  style: const TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w500,
                    color: Color(0xFF1A1A2E),
                    height: 1.4,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),

          // Options
          ...question.displayOptions.map((option) =>
              _buildOptionTile(question.id, option, selectedOptionId)),
        ],
      ),
    );
  }

  Widget _buildOptionTile(
      String questionId, QuizOptionModel option, String? selectedOptionId) {
    final isSelected = selectedOptionId == option.id;

    return GestureDetector(
      onTap: () {
        setState(() {
          _selectedAnswers[questionId] = option.id;
        });
      },
      child: Container(
        margin: const EdgeInsets.only(bottom: 8),
        padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 10),
        decoration: BoxDecoration(
          color: isSelected
              ? _teal.withValues(alpha: 0.08)
              : Colors.white,
          borderRadius: BorderRadius.circular(10),
          border: Border.all(
            color: isSelected ? _teal : Colors.grey.withValues(alpha: 0.2),
            width: isSelected ? 1.5 : 1,
          ),
        ),
        child: Row(
          children: [
            Container(
              width: 28,
              height: 28,
              decoration: BoxDecoration(
                color: isSelected ? _teal : Colors.transparent,
                borderRadius: BorderRadius.circular(14),
                border: Border.all(
                  color: isSelected ? _teal : Colors.grey[400]!,
                  width: 1.5,
                ),
              ),
              child: Center(
                child: Text(
                  option.label,
                  style: TextStyle(
                    fontWeight: FontWeight.w600,
                    fontSize: 12,
                    color: isSelected ? Colors.white : Colors.grey[600],
                  ),
                ),
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Text(
                option.text,
                style: TextStyle(
                  fontSize: 14,
                  color: isSelected ? const Color(0xFF1A1A2E) : Colors.grey[700],
                  fontWeight: isSelected ? FontWeight.w500 : FontWeight.w400,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  void _showExitDialog() {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Keluar dari Quiz?'),
        content: const Text(
            'Jawaban kamu belum disimpan. Yakin ingin keluar?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            child: const Text('Batal'),
          ),
          TextButton(
            onPressed: () {
              Navigator.pop(ctx);
              _timer?.cancel();
              if (context.canPop()) {
                context.pop();
              } else if (widget.courseId != null) {
                context.go('/course/${widget.courseId}');
              } else {
                context.go('/home');
              }
            },
            style: TextButton.styleFrom(foregroundColor: Colors.red),
            child: const Text('Keluar'),
          ),
        ],
      ),
    );
  }
}
