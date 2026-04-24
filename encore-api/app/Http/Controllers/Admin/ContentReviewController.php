<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContentReviewController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'pending_review' => Material::where('review_status', 'pending_review')->count(),
            'approved' => Material::where('review_status', 'approved')->count(),
            'rejected' => Material::where('review_status', 'rejected')->count(),
            'courses_pending' => Course::whereHas('materials', fn($q) => $q->where('review_status', 'pending_review'))->count(),
        ];

        $courses = Course::whereHas('materials', fn($q) => $q->where('review_status', 'pending_review'))
            ->with(['instructors:id,name'])
            ->withCount([
                'materials as pending_count' => fn($q) => $q->where('review_status', 'pending_review'),
            ])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.reviewer.dashboard', compact('stats', 'courses'));
    }

    public function index()
    {
        $courses = Course::whereHas('materials', fn($q) => $q->where('review_status', 'pending_review'))
            ->with(['instructors:id,name'])
            ->withCount([
                'materials as pending_count' => fn($q) => $q->where('review_status', 'pending_review'),
            ])
            ->latest()
            ->paginate(15);

        return view('admin.reviewer.index', compact('courses'));
    }

    public function show($id)
    {
        $course = Course::with([
            'instructors:id,name',
            'materials' => fn($q) => $q->orderBy('order'),
            'materials.video:id,name,duration,link',
            'materials.quiz:id,title',
            'materials.reviewer:id,name',
        ])->findOrFail($id);

        return view('admin.reviewer.show', compact('course'));
    }

    public function approve(Request $request, $materialId)
    {
        $material = Material::findOrFail($materialId);

        $material->update([
            'review_status' => 'approved',
            'reviewer_id' => Auth::id(),
            'review_notes' => null,
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', "Material \"{$material->name}\" berhasil di-approve.");
    }

    public function reject(Request $request, $materialId)
    {
        $request->validate([
            'review_notes' => 'required|string|max:2000',
        ]);

        $material = Material::findOrFail($materialId);

        $material->update([
            'review_status' => 'rejected',
            'reviewer_id' => Auth::id(),
            'review_notes' => $request->review_notes,
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', "Material \"{$material->name}\" berhasil di-reject.");
    }
}
