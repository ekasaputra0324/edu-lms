<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class QuizResultController extends Controller
{
    public function index(Request $request)
    {
        $query = QuizAttempt::with(['user:id,name,email', 'quiz:id,title', 'quiz.course']);

        if ($request->filled('course_id')) {
            // Filter via materials table since quiz doesn't have course_id
            $quizIds = Material::where('course_id', $request->course_id)
                ->whereNotNull('quiz_id')
                ->pluck('quiz_id');
            $query->whereIn('quiz_id', $quizIds);
        }

        if ($request->filled('status')) {
            if ($request->status === 'passed') {
                $query->where('score', '>=', 70);
            } else {
                $query->where('score', '<', 70);
            }
        }

        $quizAttempts = $query->latest()->paginate(15)->withQueryString();
        $courses = Course::orderBy('title')->pluck('title', 'id');

        return view('admin.quiz-results.index', compact('quizAttempts', 'courses'));
    }
}
