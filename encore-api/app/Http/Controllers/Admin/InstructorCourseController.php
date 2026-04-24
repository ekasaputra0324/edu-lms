<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\TeachingMaterial;
use App\Models\Tool;
use App\Models\TypeCourse;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorCourseController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $stats = [
            'total_courses' => Course::ownedBy($userId)->count(),
            'draft' => Material::whereHas('course', fn($q) => $q->ownedBy($userId))->where('review_status', 'draft')->count(),
            'pending_review' => Material::whereHas('course', fn($q) => $q->ownedBy($userId))->where('review_status', 'pending_review')->count(),
            'approved' => Material::whereHas('course', fn($q) => $q->ownedBy($userId))->where('review_status', 'approved')->count(),
            'rejected' => Material::whereHas('course', fn($q) => $q->ownedBy($userId))->where('review_status', 'rejected')->count(),
        ];

        $courses = Course::ownedBy($userId)
            ->with(['instructors:id,name'])
            ->withCount([
                'materials',
                'materials as approved_count' => fn($q) => $q->where('review_status', 'approved'),
                'materials as pending_count' => fn($q) => $q->where('review_status', 'pending_review'),
                'materials as rejected_count' => fn($q) => $q->where('review_status', 'rejected'),
                'materials as draft_count' => fn($q) => $q->where('review_status', 'draft'),
            ])
            ->latest()
            ->get();

        return view('admin.instructor.dashboard', compact('stats', 'courses'));
    }

    public function index()
    {
        $courses = Course::ownedBy(Auth::id())
            ->with(['typeCourse:id,name', 'instructors:id,name'])
            ->withCount([
                'materials',
                'materials as approved_count' => fn($q) => $q->where('review_status', 'approved'),
                'materials as pending_count' => fn($q) => $q->where('review_status', 'pending_review'),
                'materials as rejected_count' => fn($q) => $q->where('review_status', 'rejected'),
                'materials as draft_count' => fn($q) => $q->where('review_status', 'draft'),
            ])
            ->latest()
            ->paginate(15);

        return view('admin.instructor.courses.index', compact('courses'));
    }

    public function create()
    {
        $types = TypeCourse::select('id', 'name')->get();
        $instructors = Instructor::select('id', 'name')->get();
        $tools = Tool::select('id', 'name')->get();
        return view('admin.instructor.courses.form', compact('types', 'instructors', 'tools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'type_courses_id' => 'required|exists:type_courses,id',
            'instructor_ids' => 'nullable|array',
            'instructor_ids.*' => 'exists:instructors,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'date_publish' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|max:2048',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'certificate' => 'nullable|boolean',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'materials' => 'nullable|array',
            'materials.*.name' => 'required|string|max:255',
            'materials.*.type' => 'nullable|in:video,quiz',
            'materials.*.section' => 'nullable|string|max:255',
            'materials.*.order' => 'nullable|integer|min:0',
            'materials.*.video_name' => 'nullable|string|max:255',
            'materials.*.video_link' => 'nullable|url',
            'materials.*.video_duration' => 'nullable|integer|min:0',
            'materials.*.video_desc' => 'nullable|string',
            'materials.*.tools' => 'nullable|array',
            'materials.*.tools.*' => 'exists:tools,id',
            'materials.*.quiz_title' => 'nullable|string|max:255',
            'materials.*.quiz_description' => 'nullable|string',
            'materials.*.quiz_time_limit' => 'nullable|integer|min:1',
            'materials.*.questions' => 'nullable|array',
            'materials.*.questions.*.question' => 'required|string',
            'materials.*.questions.*.options' => 'required|array|size:4',
            'materials.*.questions.*.options.*.text' => 'required|string',
            'materials.*.questions.*.correct' => 'required|in:A,B,C,D',
        ]);

        $data = $request->only(['title', 'desc', 'type_courses_id', 'price', 'discount_price', 'date_publish', 'status', 'level']);
        $data['passing_score'] = $request->input('passing_score', 70);
        $data['certificate'] = $request->boolean('certificate');
        $data['created_by'] = Auth::id();
        if (empty($data['discount_price'])) {
            $data['discount_price'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create($data);

        // Auto-attach the instructor's own profile
        $instructorIds = $request->input('instructor_ids', []);
        $ownInstructor = Instructor::where('user_id', Auth::id())->first();
        if ($ownInstructor && !in_array($ownInstructor->id, $instructorIds)) {
            $instructorIds[] = $ownInstructor->id;
        }
        $course->instructors()->sync($instructorIds);

        $this->saveMaterials($request, $course);

        return redirect()->route('instructor.courses.index')->with('success', 'Course berhasil ditambahkan');
    }

    public function edit($id)
    {
        $course = Course::ownedBy(Auth::id())
            ->with([
                'instructors:id,name',
                'materials' => fn($q) => $q->orderBy('order'),
                'materials.video.teachingMaterials',
                'materials.video.tools:id,name',
                'materials.quiz.questions.options',
            ])
            ->findOrFail($id);

        $types = TypeCourse::select('id', 'name')->get();
        $instructors = Instructor::select('id', 'name')->get();
        $tools = Tool::select('id', 'name')->get();

        return view('admin.instructor.courses.form', compact('course', 'types', 'instructors', 'tools'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::ownedBy(Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'desc' => 'nullable|string',
            'type_courses_id' => 'required|exists:type_courses,id',
            'instructor_ids' => 'nullable|array',
            'instructor_ids.*' => 'exists:instructors,id',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'date_publish' => 'nullable|date',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|max:2048',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'certificate' => 'nullable|boolean',
            'passing_score' => 'nullable|integer|min:0|max:100',
            'materials' => 'nullable|array',
            'materials.*.name' => 'required|string|max:255',
            'materials.*.type' => 'nullable|in:video,quiz',
            'materials.*.section' => 'nullable|string|max:255',
            'materials.*.order' => 'nullable|integer|min:0',
            'materials.*.video_name' => 'nullable|string|max:255',
            'materials.*.video_link' => 'nullable|url',
            'materials.*.video_duration' => 'nullable|integer|min:0',
            'materials.*.video_desc' => 'nullable|string',
            'materials.*.tools' => 'nullable|array',
            'materials.*.tools.*' => 'exists:tools,id',
            'materials.*.quiz_title' => 'nullable|string|max:255',
            'materials.*.quiz_description' => 'nullable|string',
            'materials.*.quiz_time_limit' => 'nullable|integer|min:1',
            'materials.*.questions' => 'nullable|array',
            'materials.*.questions.*.question' => 'required|string',
            'materials.*.questions.*.options' => 'required|array|size:4',
            'materials.*.questions.*.options.*.text' => 'required|string',
            'materials.*.questions.*.correct' => 'required|in:A,B,C,D',
        ]);

        $data = $request->only(['title', 'desc', 'type_courses_id', 'price', 'discount_price', 'date_publish', 'status', 'level']);
        $data['passing_score'] = $request->input('passing_score', $course->passing_score);
        $data['certificate'] = $request->boolean('certificate');
        if (empty($data['discount_price'])) {
            $data['discount_price'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($data);
        $course->instructors()->sync($request->input('instructor_ids', []));

        // Delete materials marked for removal (skip approved ones)
        $this->deleteMarkedMaterials($request, $course);

        // Update existing materials (skip approved ones)
        $this->updateExistingMaterials($request, $course);

        // Add new materials
        $this->saveMaterials($request, $course);

        return redirect()->route('instructor.courses.index')->with('success', 'Course berhasil diperbarui');
    }

    public function submitForReview($id)
    {
        $course = Course::ownedBy(Auth::id())->findOrFail($id);

        $updated = $course->materials()
            ->whereIn('review_status', ['draft', 'rejected'])
            ->update(['review_status' => 'pending_review']);

        return redirect()->back()->with('success', "{$updated} material berhasil disubmit untuk review.");
    }

    private function deleteMarkedMaterials(Request $request, Course $course)
    {
        $deleteIds = $request->input('delete_materials', []);
        if (empty($deleteIds)) {
            return;
        }

        // Cannot delete approved materials
        $materials = $course->materials()
            ->whereIn('id', $deleteIds)
            ->where('review_status', '!=', 'approved')
            ->with(['video.teachingMaterials', 'quiz.questions.options'])
            ->get();

        foreach ($materials as $material) {
            if ($material->video) {
                $material->video->teachingMaterials()->delete();
                $material->video->tools()->detach();
                $material->video->delete();
            }
            if ($material->quiz) {
                $material->quiz->questions->each(fn($q) => $q->options()->delete());
                $material->quiz->questions()->delete();
                $material->quiz->delete();
            }
            $material->delete();
        }
    }

    private function updateExistingMaterials(Request $request, Course $course)
    {
        $existingData = $request->input('existing_materials', []);
        if (empty($existingData)) {
            return;
        }

        foreach ($existingData as $materialId => $matData) {
            $material = $course->materials()->find($materialId);
            if (!$material || $material->isApproved()) {
                continue;
            }

            // If rejected, reset to draft on edit
            $newStatus = $material->isRejected() ? 'draft' : $material->review_status;

            $materialType = $matData['type'] ?? $material->type ?? 'video';

            $material->update([
                'name' => $matData['name'],
                'type' => $materialType,
                'section' => $matData['section'] ?? null,
                'order' => $matData['order'] ?? 0,
                'review_status' => $newStatus,
                'review_notes' => $newStatus === 'draft' ? null : $material->review_notes,
            ]);

            if ($materialType === 'quiz') {
                $this->updateExistingQuiz($material, $matData);
                continue;
            }

            $videoName = $matData['video_name'] ?? null;
            $videoId = $matData['video_id'] ?? null;

            if ($videoId && $material->video_id) {
                $video = Video::find($material->video_id);
                if ($video) {
                    $video->update([
                        'name' => $videoName ?: $video->name,
                        'link' => $matData['video_link'] ?? $video->link,
                        'duration' => $matData['video_duration'] ?? $video->duration,
                        'desc' => $matData['video_desc'] ?? $video->desc,
                    ]);

                    $video->tools()->sync($matData['tools'] ?? []);
                    $this->syncTeachingMaterials($request, $video, $matData, $materialId);
                }
            } elseif ($videoName && !$material->video_id) {
                $video = Video::create([
                    'name' => $videoName,
                    'link' => $matData['video_link'] ?? null,
                    'duration' => $matData['video_duration'] ?? null,
                    'desc' => $matData['video_desc'] ?? null,
                ]);
                $material->update(['video_id' => $video->id]);

                if (!empty($matData['tools'])) {
                    $video->tools()->sync($matData['tools']);
                }
                $this->syncTeachingMaterials($request, $video, $matData, $materialId);
            }
        }
    }

    private function syncTeachingMaterials(Request $request, Video $video, array $matData, $materialId)
    {
        $existingTmIds = $matData['existing_tm_ids'] ?? [];
        $tmNames = $matData['tm_names'] ?? [];
        $tmTypes = $matData['tm_types'] ?? [];
        $tmUrls = $matData['tm_urls'] ?? [];

        if (!empty($existingTmIds)) {
            $video->teachingMaterials()->whereNotIn('id', $existingTmIds)->delete();
        } else {
            $video->teachingMaterials()->delete();
        }

        foreach ($tmNames as $tmIdx => $tmName) {
            if (empty($tmName)) continue;

            $tmType = $tmTypes[$tmIdx] ?? 'link';
            $tmUrl = $tmType === 'link' ? ($tmUrls[$tmIdx] ?? null) : null;
            $existingTmId = $existingTmIds[$tmIdx] ?? null;

            if ($existingTmId && $tm = TeachingMaterial::find($existingTmId)) {
                $tmUpdate = ['name' => $tmName, 'type' => $tmType, 'url' => $tmUrl];
                $tmFile = $request->file("existing_materials.{$materialId}.tm_files.{$tmIdx}");
                if ($tmFile && $tmType === 'file') {
                    $tmUpdate['file'] = $tmFile->store('teaching_materials', 'public');
                }
                $tm->update($tmUpdate);
            } else {
                $tmData = ['name' => $tmName, 'type' => $tmType, 'url' => $tmUrl, 'file' => null];
                $tmFile = $request->file("existing_materials.{$materialId}.tm_files.{$tmIdx}");
                if ($tmFile && $tmType === 'file') {
                    $tmData['file'] = $tmFile->store('teaching_materials', 'public');
                }
                $video->teachingMaterials()->create($tmData);
            }
        }
    }

    private function saveMaterials(Request $request, Course $course)
    {
        if (!$request->has('materials')) {
            return;
        }

        foreach ($request->input('materials') as $idx => $matData) {
            $videoId = null;
            $quizId = null;
            $materialType = $matData['type'] ?? 'video';

            if ($materialType === 'quiz') {
                $quizId = $this->createQuiz($matData);
                Material::create([
                    'course_id' => $course->id,
                    'name' => $matData['name'],
                    'type' => 'quiz',
                    'section' => $matData['section'] ?? null,
                    'quiz_id' => $quizId,
                    'order' => $matData['order'] ?? 0,
                    'review_status' => 'draft',
                ]);
                continue;
            }

            $videoName = $matData['video_name'] ?? null;
            if ($videoName) {
                $video = Video::create([
                    'name' => $videoName,
                    'link' => $matData['video_link'] ?? null,
                    'duration' => $matData['video_duration'] ?? null,
                    'desc' => $matData['video_desc'] ?? null,
                ]);
                $videoId = $video->id;

                if (!empty($matData['tools'])) {
                    $video->tools()->sync($matData['tools']);
                }

                $tmNames = $matData['tm_names'] ?? [];
                $tmTypes = $matData['tm_types'] ?? [];
                $tmUrls = $matData['tm_urls'] ?? [];

                foreach ($tmNames as $tmIdx => $tmName) {
                    if (empty($tmName)) continue;
                    $tmData = [
                        'name' => $tmName,
                        'type' => $tmTypes[$tmIdx] ?? 'link',
                        'url' => ($tmTypes[$tmIdx] ?? 'link') === 'link' ? ($tmUrls[$tmIdx] ?? null) : null,
                        'file' => null,
                    ];
                    $tmFile = $request->file("materials.{$idx}.tm_files.{$tmIdx}");
                    if ($tmFile && ($tmTypes[$tmIdx] ?? 'link') === 'file') {
                        $tmData['file'] = $tmFile->store('teaching_materials', 'public');
                    }
                    $video->teachingMaterials()->create($tmData);
                }
            }

            Material::create([
                'course_id' => $course->id,
                'name' => $matData['name'],
                'type' => 'video',
                'section' => $matData['section'] ?? null,
                'video_id' => $videoId,
                'order' => $matData['order'] ?? 0,
                'review_status' => 'draft',
            ]);
        }
    }

    private function createQuiz(array $matData): int
    {
        $quiz = Quiz::create([
            'title' => $matData['quiz_title'] ?? $matData['name'],
            'description' => $matData['quiz_description'] ?? null,
            'time_limit_minutes' => $matData['quiz_time_limit'] ?? null,
        ]);

        $labels = ['A', 'B', 'C', 'D'];
        foreach (($matData['questions'] ?? []) as $qIdx => $qData) {
            $question = $quiz->questions()->create([
                'question' => $qData['question'],
                'image' => null,
                'order' => $qIdx,
            ]);
            foreach (($qData['options'] ?? []) as $oIdx => $oData) {
                $question->options()->create([
                    'label' => $labels[$oIdx] ?? chr(65 + $oIdx),
                    'text' => $oData['text'],
                    'is_correct' => ($qData['correct'] ?? '') === $labels[$oIdx],
                    'order' => $oIdx,
                ]);
            }
        }

        return $quiz->id;
    }

    private function updateExistingQuiz(Material $material, array $matData)
    {
        $quiz = $material->quiz;

        if ($quiz) {
            $quiz->update([
                'title' => $matData['quiz_title'] ?? $quiz->title,
                'description' => $matData['quiz_description'] ?? $quiz->description,
                'time_limit_minutes' => $matData['quiz_time_limit'] ?? $quiz->time_limit_minutes,
            ]);
            $quiz->questions->each(fn($q) => $q->options()->delete());
            $quiz->questions()->delete();
        } else {
            $quiz = Quiz::create([
                'title' => $matData['quiz_title'] ?? $material->name,
                'description' => $matData['quiz_description'] ?? null,
                'time_limit_minutes' => $matData['quiz_time_limit'] ?? null,
            ]);
            $material->update(['quiz_id' => $quiz->id]);
        }

        $labels = ['A', 'B', 'C', 'D'];
        foreach (($matData['questions'] ?? []) as $qIdx => $qData) {
            $question = $quiz->questions()->create([
                'question' => $qData['question'],
                'image' => null,
                'order' => $qIdx,
            ]);
            foreach (($qData['options'] ?? []) as $oIdx => $oData) {
                $question->options()->create([
                    'label' => $labels[$oIdx] ?? chr(65 + $oIdx),
                    'text' => $oData['text'],
                    'is_correct' => ($qData['correct'] ?? '') === $labels[$oIdx],
                    'order' => $oIdx,
                ]);
            }
        }
    }
}
