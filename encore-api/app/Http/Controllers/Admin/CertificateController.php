<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = Certificate::with(['user:id,name,email', 'course:id,title']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $certificates = $query->latest('claimed_at')->paginate(15)->withQueryString();
        $courses = Course::orderBy('title')->pluck('title', 'id');

        return view('admin.certificates.index', compact('certificates', 'courses'));
    }
}
