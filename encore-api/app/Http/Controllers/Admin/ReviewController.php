<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = Review::with(['user:id,name,email', 'course:id,title']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->latest()->paginate(15)->withQueryString();
        $courses = Course::orderBy('title')->pluck('title', 'id');

        return view('admin.reviews.index', compact('reviews', 'courses'));
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        $userName = $review->user->name ?? 'unknown';
        $courseTitle = $review->course->title ?? 'unknown';

        activity('admin')
            ->causedBy(Auth::user())
            ->performedOn($review)
            ->event('deleted')
            ->log("Deleted review by \"{$userName}\" on course \"{$courseTitle}\"");

        $review->delete();

        return redirect()->back()->with('success', 'Review berhasil dihapus.');
    }
}
