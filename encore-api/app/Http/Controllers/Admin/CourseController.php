<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizOption;
use App\Models\TeachingMaterial;
use App\Models\Tool;
use App\Models\TypeCourse;
use App\Models\Video;
use App\Services\FcmService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with([
            'typeCourse:id,name',
            'instructors:id,name',
        ])->withCount('materials', 'reviews')->latest()->paginate(15);
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $types = TypeCourse::select('id', 'name')->get();
        $instructors = Instructor::select('id', 'name')->get();
        $tools = Tool::select('id', 'name')->get();
        return view('admin.courses.form', compact('types', 'instructors', 'tools'));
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
        if (empty($data['discount_price'])) {
            $data['discount_price'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course = Course::create($data);
        $course->instructors()->sync($request->input('instructor_ids', []));

        // Create materials with videos
        $this->saveMaterials($request, $course);

        // Auto notification only for published courses
        if ($course->status === 'published') {
            try {
                $fcmService = new FcmService();
                $fcmService->broadcast(
                    'Kursus Baru Tersedia',
                    "Kursus baru \"{$course->title}\" telah tersedia. Cek sekarang!",
                    'course',
                    ['course_id' => (string) $course->id],
                );
            } catch (\Exception $e) {
                // Notification failure should not break course creation
            }
        }

        return redirect('/admin/courses')->with('success', 'Course berhasil ditambahkan');
    }

    public function edit($id)
    {
        $course = Course::with([
            'instructors:id,name',
            'materials' => fn($q) => $q->orderBy('order'),
            'materials.video.teachingMaterials',
            'materials.video.tools:id,name',
            'materials.quiz.questions.options',
        ])->findOrFail($id);
        $types = TypeCourse::select('id', 'name')->get();
        $instructors = Instructor::select('id', 'name')->get();
        $tools = Tool::select('id', 'name')->get();
        return view('admin.courses.form', compact('course', 'types', 'instructors', 'tools'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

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

        // Delete materials marked for removal
        $this->deleteMarkedMaterials($request, $course);

        // Update existing materials inline
        $this->updateExistingMaterials($request, $course);

        // Add new materials with videos
        $this->saveMaterials($request, $course);

        return redirect('/admin/courses')->with('success', 'Course berhasil diperbarui');
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return redirect('/admin/courses')->with('success', 'Course berhasil dihapus');
    }

    /**
     * Delete materials marked for removal (from unified form).
     */
    private function deleteMarkedMaterials(Request $request, Course $course)
    {
        $deleteIds = $request->input('delete_materials', []);
        if (empty($deleteIds)) {
            return;
        }

        $materials = $course->materials()->whereIn('id', $deleteIds)->with(['video.teachingMaterials', 'quiz.questions.options'])->get();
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

    /**
     * Update existing materials inline (from unified form).
     */
    private function updateExistingMaterials(Request $request, Course $course)
    {
        $existingData = $request->input('existing_materials', []);
        if (empty($existingData)) {
            return;
        }

        foreach ($existingData as $materialId => $matData) {
            $material = $course->materials()->find($materialId);
            if (!$material) {
                continue;
            }

            $materialType = $matData['type'] ?? $material->type ?? 'video';

            // Update material fields
            $material->update([
                'name' => $matData['name'],
                'type' => $materialType,
                'section' => $matData['section'] ?? null,
                'order' => $matData['order'] ?? 0,
            ]);

            // Handle quiz type
            if ($materialType === 'quiz') {
                $this->updateExistingQuiz($material, $matData);
                continue;
            }

            $videoName = $matData['video_name'] ?? null;
            $videoId = $matData['video_id'] ?? null;

            if ($videoId && $material->video_id) {
                // Update existing video
                $video = Video::find($material->video_id);
                if ($video) {
                    $videoUpdate = [
                        'name' => $videoName ?: $video->name,
                        'link' => $matData['video_link'] ?? $video->link,
                        'duration' => $matData['video_duration'] ?? $video->duration,
                        'desc' => $matData['video_desc'] ?? $video->desc,
                    ];

                    $video->update($videoUpdate);

                    // Sync tools
                    $tools = $matData['tools'] ?? [];
                    $video->tools()->sync($tools);

                    // Handle teaching materials
                    $this->syncTeachingMaterials($request, $video, $matData, $materialId);
                }
            } elseif ($videoName && !$material->video_id) {
                // Create new video for existing material that didn't have one
                $videoData = [
                    'name' => $videoName,
                    'link' => $matData['video_link'] ?? null,
                    'duration' => $matData['video_duration'] ?? null,
                    'desc' => $matData['video_desc'] ?? null,
                ];

                $video = Video::create($videoData);
                $material->update(['video_id' => $video->id]);

                $tools = $matData['tools'] ?? [];
                if (!empty($tools)) {
                    $video->tools()->sync($tools);
                }

                $this->syncTeachingMaterials($request, $video, $matData, $materialId);
            }
        }
    }

    /**
     * Sync teaching materials for an existing video.
     */
    private function syncTeachingMaterials(Request $request, Video $video, array $matData, $materialId)
    {
        $existingTmIds = $matData['existing_tm_ids'] ?? [];
        $tmNames = $matData['tm_names'] ?? [];
        $tmTypes = $matData['tm_types'] ?? [];
        $tmUrls = $matData['tm_urls'] ?? [];

        // Delete teaching materials that were removed (not in existing_tm_ids)
        if (!empty($existingTmIds)) {
            $video->teachingMaterials()->whereNotIn('id', $existingTmIds)->delete();
        } else {
            // If no existing IDs submitted, delete all old ones (user removed them all)
            $video->teachingMaterials()->delete();
        }

        // Update/create teaching materials
        foreach ($tmNames as $tmIdx => $tmName) {
            if (empty($tmName)) {
                continue;
            }

            $tmType = $tmTypes[$tmIdx] ?? 'link';
            $tmUrl = $tmType === 'link' ? ($tmUrls[$tmIdx] ?? null) : null;

            // Check if this is an existing TM (has matching ID)
            $existingTmId = $existingTmIds[$tmIdx] ?? null;

            if ($existingTmId && $tm = TeachingMaterial::find($existingTmId)) {
                // Update existing
                $tmUpdate = [
                    'name' => $tmName,
                    'type' => $tmType,
                    'url' => $tmUrl,
                ];

                $tmFile = $request->file("existing_materials.{$materialId}.tm_files.{$tmIdx}");
                if ($tmFile && $tmType === 'file') {
                    $tmUpdate['file'] = $tmFile->store('teaching_materials', 'public');
                }

                $tm->update($tmUpdate);
            } else {
                // Create new
                $tmData = [
                    'name' => $tmName,
                    'type' => $tmType,
                    'url' => $tmUrl,
                    'file' => null,
                ];

                $tmFile = $request->file("existing_materials.{$materialId}.tm_files.{$tmIdx}");
                if ($tmFile && $tmType === 'file') {
                    $tmData['file'] = $tmFile->store('teaching_materials', 'public');
                }

                $video->teachingMaterials()->create($tmData);
            }
        }
    }

    /**
     * Save materials with inline video upload and teaching materials.
     */
    private function saveMaterials(Request $request, Course $course)
    {
        if (!$request->has('materials')) {
            return;
        }

        foreach ($request->input('materials') as $idx => $matData) {
            $videoId = null;
            $quizId = null;
            $materialType = $matData['type'] ?? 'video';

            // Handle quiz type
            if ($materialType === 'quiz') {
                $quizId = $this->createQuiz($matData);

                Material::create([
                    'course_id' => $course->id,
                    'name' => $matData['name'],
                    'type' => 'quiz',
                    'section' => $matData['section'] ?? null,
                    'quiz_id' => $quizId,
                    'order' => $matData['order'] ?? 0,
                ]);
                continue;
            }

            // Create video if video_name is provided
            $videoName = $matData['video_name'] ?? null;
            if ($videoName) {
                $videoData = [
                    'name' => $videoName,
                    'link' => $matData['video_link'] ?? null,
                    'duration' => $matData['video_duration'] ?? null,
                    'desc' => $matData['video_desc'] ?? null,
                ];

                $video = Video::create($videoData);
                $videoId = $video->id;

                // Sync tools for this video
                $tools = $matData['tools'] ?? [];
                if (!empty($tools)) {
                    $video->tools()->sync($tools);
                }

                // Handle teaching materials (bahan ajar) for this video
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

                    // Handle teaching material file upload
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
            ]);
        }
    }

    /**
     * Create a quiz with questions and options from form data.
     */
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

    /**
     * Update an existing quiz's questions and options.
     */
    private function updateExistingQuiz(Material $material, array $matData)
    {
        $quiz = $material->quiz;

        if ($quiz) {
            $quiz->update([
                'title' => $matData['quiz_title'] ?? $quiz->title,
                'description' => $matData['quiz_description'] ?? $quiz->description,
                'time_limit_minutes' => $matData['quiz_time_limit'] ?? $quiz->time_limit_minutes,
            ]);

            // Delete old questions and recreate (simple approach)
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
