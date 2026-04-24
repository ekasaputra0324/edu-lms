<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Show quiz with questions and options (hide is_correct).
     */
    public function show($quizId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($quizId) {
            $quiz = Quiz::with(['questions.options' => function ($q) {
                $q->select('id', 'quiz_question_id', 'label', 'text', 'order')
                    ->orderBy('order');
            }])->findOrFail($quizId);

            $user = auth('api')->user();
            $attempts = [];
            $bestScore = null;

            if ($user) {
                $attempts = QuizAttempt::where('user_id', $user->id)
                    ->where('quiz_id', $quizId)
                    ->orderByDesc('completed_at')
                    ->get()
                    ->map(fn($a) => [
                        'id' => $a->id,
                        'score' => $a->score,
                        'correct_count' => $a->correct_count,
                        'total_questions' => $a->total_questions,
                        'completed_at' => $a->completed_at?->toISOString(),
                    ]);

                $bestScore = QuizAttempt::where('user_id', $user->id)
                    ->where('quiz_id', $quizId)
                    ->max('score');
            }

            return $this->successResponse([
                'quiz' => $quiz,
                'attempts' => $attempts,
                'best_score' => $bestScore,
            ]);
        });
    }

    /**
     * Submit quiz answers and calculate score.
     */
    public function submit(Request $request, $quizId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request, $quizId) {
            $request->validate([
                'answers' => 'required|array',
                'answers.*.question_id' => 'required|string',
                'answers.*.option_id' => 'nullable|string',
                'started_at' => 'nullable|date',
            ]);

            $quiz = Quiz::with('questions.options')->findOrFail($quizId);
            $user = auth('api')->user();

            $totalQuestions = $quiz->questions->count();
            $correctCount = 0;
            $answerRecords = [];

            foreach ($request->input('answers', []) as $answerData) {
                $questionId = $answerData['question_id'];
                $optionId = $answerData['option_id'] ?? null;

                $question = $quiz->questions->firstWhere('id', $questionId);
                if (!$question) continue;

                $isCorrect = false;
                if ($optionId) {
                    $correctOption = $question->options->firstWhere('is_correct', true);
                    $isCorrect = $correctOption && $correctOption->id == $optionId;
                }

                if ($isCorrect) $correctCount++;

                $answerRecords[] = [
                    'quiz_question_id' => $questionId,
                    'quiz_option_id' => $optionId,
                    'is_correct' => $isCorrect,
                ];
            }

            $score = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;

            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quizId,
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $totalQuestions,
                'started_at' => $request->input('started_at'),
                'completed_at' => now(),
            ]);

            foreach ($answerRecords as $record) {
                $attempt->answers()->create($record);
            }

            // Get course passing score
            $material = $quiz->materials()->with('course')->first();
            $passingScore = $material?->course?->passing_score ?? 70;
            $passed = $score >= $passingScore;

            $bestScore = QuizAttempt::where('user_id', $user->id)
                ->where('quiz_id', $quizId)
                ->max('score');

            return $this->successResponse([
                'attempt_id' => $attempt->id,
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $totalQuestions,
                'passed' => $passed,
                'passing_score' => $passingScore,
                'best_score' => $bestScore,
            ]);
        });
    }

    /**
     * Show attempt detail with correct answers.
     */
    public function attemptDetail($quizId, $attemptId): JsonResponse
    {
        return $this->handleTryCatch(function () use ($quizId, $attemptId) {
            $user = auth('api')->user();

            $attempt = QuizAttempt::where('quiz_id', $quizId)
                ->where('user_id', $user->id)
                ->with(['answers.question.options', 'answers.option'])
                ->findOrFail($attemptId);

            return $this->successResponse([
                'attempt' => [
                    'id' => $attempt->id,
                    'score' => $attempt->score,
                    'correct_count' => $attempt->correct_count,
                    'total_questions' => $attempt->total_questions,
                    'completed_at' => $attempt->completed_at?->toISOString(),
                ],
                'answers' => $attempt->answers->map(fn($a) => [
                    'question_id' => $a->quiz_question_id,
                    'question' => $a->question->question,
                    'selected_option_id' => $a->quiz_option_id,
                    'is_correct' => $a->is_correct,
                    'options' => $a->question->options->map(fn($o) => [
                        'id' => $o->id,
                        'label' => $o->label,
                        'text' => $o->text,
                        'is_correct' => $o->is_correct,
                    ]),
                ]),
            ]);
        });
    }
}
