<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\TeachingMaterial;
use App\Models\TypeCourse;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class TechnopreneurCourseSeeder extends Seeder
{
    /**
     * Source directory with extracted course files (videos, PDFs, DOCXs).
     * Pass via: php artisan db:seed --class=TechnopreneurCourseSeeder
     * Make sure to extract the zip to /tmp/technopreneur first.
     */
    private string $source = '/tmp/technopreneur';

    public function run(): void
    {
        // ── Instructor ──
        $instructor = Instructor::firstOrCreate(
            ['name' => 'Aisah Mustika Dewi'],
            ['role' => 'Dosen']
        );

        // ── Type Course ──
        $typeCourse = TypeCourse::firstOrCreate(['name' => 'Business']);

        // ── Course ──
        $course = Course::create([
            'title' => 'Technopreneur',
            'desc' => "Mata kuliah Technopreneur membahas keterampilan kewirausahaan berbasis teknologi, mulai dari Business Model Canvas (BMC), pencatatan omset digital dengan Aplikasi OMZETKU & QRIS, legalitas usaha (NPWP & NIB), hingga pemasaran buku digital melalui platform G-Book.",
            'type_courses_id' => $typeCourse->id,
            'price' => 500000,
            'discount_price' => 400000,
            'date_publish' => now(),
            'status' => 'published',
            'certificate' => true,
            'passing_score' => 70,
        ]);
        $course->instructors()->attach([$instructor->id]);

        $order = 1;

        // ═══════════════════════════════════════════
        // SECTION: Modul 1 - Business Model Canvas
        // ═══════════════════════════════════════════

        // Materi BMC
        $vid = $this->createVideo('Materi BMC - Business Model Canvas', 'Modul 1/Video Materi Pembelajaran.mp4');
        $this->attachTeachingMaterials($vid, [
            // Introduction files attached here
            ['name' => 'Pengantar Mata Kuliah', 'file' => 'Introduction/Pengantar Mata Kuliah.docx'],
            ['name' => 'Capaian Mata Kuliah', 'file' => 'Introduction/Capaian Mata Kuliah.docx'],
            ['name' => 'Rencana Mata Kuliah', 'file' => 'Introduction/Rencana Mata Kuliah.docx'],
            ['name' => 'Dosen Pengajar', 'file' => 'Introduction/Dosen Pengajar.docx'],
            ['name' => 'Referensi', 'file' => 'Introduction/Referensi.docx'],
            ['name' => 'Informasi Kontak', 'file' => 'Introduction/Informasi Kontak.docx'],
            ['name' => 'Discussion Q & A', 'file' => 'Introduction/Discussion Q & A.docx'],
            ['name' => 'Mind Map Technopreneur Course', 'file' => 'Introduction/Mind Map Technopreneur Course X ICE Institute.pdf'],
            // Modul 1 files
            ['name' => 'Pengenalan Business Model Canvas (BMC)', 'file' => 'Modul 1/01 Pengenalan Business Model Canvas (BMC).docx'],
            ['name' => 'Tujuan Pembelajaran BMC', 'file' => 'Modul 1/Tujuan Pembelajaran - Business Model Canvas (BMC).docx'],
            ['name' => 'BMC Business Model Canvas (PDF)', 'file' => 'Modul 1/BMC Business Model Canvas.pdf'],
            ['name' => 'Mind Mapping BMC', 'file' => 'Modul 1/Mind Mapping BMC.png'],
            ['name' => 'Additional Resources', 'file' => 'Modul 1/Additional Resources Lesson.pdf'],
        ]);

        Material::create([
            'name' => 'Materi BMC - Business Model Canvas',
            'type' => 'video',
            'section' => 'Modul 1 - Business Model Canvas',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Praktikum BMC
        $vid = $this->createVideo('Praktikum BMC - Business Model Canvas', 'Modul 1/Technopreneur BMC Praktikum.mp4');
        Material::create([
            'name' => 'Praktikum BMC - Business Model Canvas',
            'type' => 'video',
            'section' => 'Modul 1 - Business Model Canvas',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 1
        $this->createQuizMaterial($course, 'Modul 1 - Business Model Canvas', $order++, 'modul-1');

        // ═══════════════════════════════════════════
        // SECTION: Modul 2 - Aplikasi OMZETKU & QRIS
        // ═══════════════════════════════════════════

        // Materi OMZETKU
        $vid = $this->createVideo('Materi Aplikasi OMZETKU & QRIS', 'Modul 2/Video Materi Omsetku.mp4');
        $this->attachTeachingMaterials($vid, [
            ['name' => 'Tujuan Pembelajaran OMZETKU & QRIS', 'file' => 'Modul 2/Tujuan Pembelajaran - Aplikasi OMZETKU dan QRIS.docx'],
            ['name' => 'Pengenalan Aplikasi OMZETKU', 'file' => 'Modul 2/Pengenalan Aplikasi Omsetku.docx'],
            ['name' => 'Materi Aplikasi OMZETKU (PDF)', 'file' => 'Modul 2/Aplikasi OMZETKU.pdf'],
            ['name' => 'Mind Mapping OMZETKU', 'file' => 'Modul 2/Mind Mapping Aplikasi OMZETKU.pdf'],
        ]);

        Material::create([
            'name' => 'Materi Aplikasi OMZETKU & QRIS',
            'type' => 'video',
            'section' => 'Modul 2 - Aplikasi OMZETKU & QRIS',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Praktik OMSETKU
        $vid = $this->createVideo('Praktik Aplikasi OMZETKU', 'Modul 2/Video Praktik OMSETKU.mp4');
        Material::create([
            'name' => 'Praktik Aplikasi OMZETKU',
            'type' => 'video',
            'section' => 'Modul 2 - Aplikasi OMZETKU & QRIS',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 2
        $this->createQuizMaterial($course, 'Modul 2 - Aplikasi OMZETKU & QRIS', $order++, 'modul-2');

        // ═══════════════════════════════════════════
        // SECTION: Modul 3 - NPWP & NIB
        // ═══════════════════════════════════════════

        // Materi NPWP
        $vid = $this->createVideo('Materi NPWP - Nomor Pokok Wajib Pajak', 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Technopreneur NPWP Materi.mp4');
        $this->attachTeachingMaterials($vid, [
            ['name' => 'Pengenalan NPWP', 'file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Pengenalan Nomor Pokok Wajib Pajak (NPWP).pdf'],
            ['name' => 'Tujuan Pembelajaran NPWP', 'file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Tujuan Pembelajaran Nomor Pokok Wajib Pajak (NPWP) .pdf'],
            ['name' => 'Praktik Pembuatan NPWP', 'file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Praktik Pembuatan Nomor Pokok Wajib Pajak (NPWP) .pdf'],
            ['name' => 'Mind Mapping NPWP', 'file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Mind Mapping NPWP.png'],
            ['name' => 'Jurnal Referensi NPWP', 'file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /adminjurnal,+06+Oyok+Abuyamin.pdf'],
        ]);

        Material::create([
            'name' => 'Materi NPWP - Nomor Pokok Wajib Pajak',
            'type' => 'video',
            'section' => 'Modul 3 - NPWP & NIB',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Praktikum NPWP
        $vid = $this->createVideo('Praktikum NPWP', 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Technopreneur NPWP Praktikum.mp4');
        Material::create([
            'name' => 'Praktikum NPWP',
            'type' => 'video',
            'section' => 'Modul 3 - NPWP & NIB',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz NPWP
        $this->createQuizMaterial($course, 'Modul 3 - NPWP & NIB', $order++, 'modul-3-npwp');

        // Materi NIB
        $vid = $this->createVideo('Materi NIB - Nomor Induk Berusaha', 'Modul 3/NIB (Nomor Induk Berwirausaha)/TechnoPreneur NIB Materi.mp4');
        $this->attachTeachingMaterials($vid, [
            ['name' => 'Pengenalan NIB', 'file' => 'Modul 3/NIB (Nomor Induk Berwirausaha)/Pengenalan Nomor Induk Berusaha (NIB).docx'],
            ['name' => 'PPT Materi NIB', 'file' => 'Modul 3/NIB (Nomor Induk Berwirausaha)/PPT_Materi_NIB (Nomor Induk Berusaha).pdf'],
            ['name' => 'Jurnal Referensi NIB', 'file' => 'Modul 3/NIB (Nomor Induk Berwirausaha)/ambrosleonangungedu,+14.+Ika+Wulandari+(386-394).pdf'],
        ]);

        Material::create([
            'name' => 'Materi NIB - Nomor Induk Berusaha',
            'type' => 'video',
            'section' => 'Modul 3 - NPWP & NIB',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Praktikum NIB
        $vid = $this->createVideo('Praktikum NIB', 'Modul 3/NIB (Nomor Induk Berwirausaha)/TechnoPreneur NIB Praktikum.mp4');
        Material::create([
            'name' => 'Praktikum NIB',
            'type' => 'video',
            'section' => 'Modul 3 - NPWP & NIB',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz NIB
        $this->createQuizMaterial($course, 'Modul 3 - NPWP & NIB', $order++, 'modul-3-nib');

        // ═══════════════════════════════════════════
        // SECTION: Modul 4 - Buku Digital & G-Book
        // ═══════════════════════════════════════════

        // Materi Buku Digital
        $vid = $this->createVideo('Materi Buku Digital', 'Modul 4/Buku Digital/Technopreneur Buku Digital Materi.mp4');
        $this->attachTeachingMaterials($vid, [
            ['name' => 'Pengenalan Buku Digital', 'file' => 'Modul 4/Buku Digital/Pengenalan Buku Digital.pdf'],
            ['name' => 'Tujuan Pembelajaran Buku Digital', 'file' => 'Modul 4/Buku Digital/Tujuan Pembelajaran Buku Digital.pdf'],
            ['name' => 'Mind Mapping Buku Digital', 'file' => 'Modul 4/Buku Digital/Mind Mapping Buku Digital.png'],
            ['name' => 'Jurnal Referensi Buku Digital', 'file' => 'Modul 4/Buku Digital/429-905-1-SM.pdf'],
        ]);

        Material::create([
            'name' => 'Materi Buku Digital',
            'type' => 'video',
            'section' => 'Modul 4 - Buku Digital & G-Book',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Praktikum Buku Digital
        $vid = $this->createVideo('Praktikum Buku Digital', 'Modul 4/Buku Digital/Technopreneur Buku Digital Praktikum.mp4');
        Material::create([
            'name' => 'Praktikum Buku Digital',
            'type' => 'video',
            'section' => 'Modul 4 - Buku Digital & G-Book',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Buku Digital
        $this->createQuizMaterial($course, 'Modul 4 - Buku Digital & G-Book', $order++, 'modul-4-buku-digital');

        // Materi G-Book
        $vid = $this->createVideo('Materi Pemasaran G-Book', 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Technopreneur G-Book Materi.mp4');
        $this->attachTeachingMaterials($vid, [
            ['name' => 'Pengenalan G-Book', 'file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Pengenalan G-Book.pdf'],
            ['name' => 'Tujuan Pembelajaran G-Book', 'file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Tujuan Pembelajaran G-BOOK.pdf'],
            ['name' => 'Mind Mapping G-Book', 'file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Mind Mapping G-Book.png'],
            ['name' => 'Materi GEMA BOOK (PDF)', 'file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Materi_GEMA BOOK.pdf'],
        ]);

        Material::create([
            'name' => 'Materi Pemasaran G-Book',
            'type' => 'video',
            'section' => 'Modul 4 - Buku Digital & G-Book',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz G-Book
        $this->createQuizMaterial($course, 'Modul 4 - Buku Digital & G-Book', $order++, 'modul-4-gbook');

        // ── Summary ──
        $this->command->info("Course '{$course->title}' created with ID {$course->id}");
        $this->command->info("Total materials: " . $course->materials()->count());
    }

    /**
     * Video durations in minutes (keyed by relative path).
     */
    private array $videoDurations = [
        'Modul 1/Video Materi Pembelajaran.mp4' => 15,
        'Modul 1/Technopreneur BMC Praktikum.mp4' => 14,
        'Modul 2/Video Materi Omsetku.mp4' => 10,
        'Modul 2/Video Praktik OMSETKU.mp4' => 8,
        'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Technopreneur NPWP Materi.mp4' => 16,
        'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Technopreneur NPWP Praktikum.mp4' => 8,
        'Modul 3/NIB (Nomor Induk Berwirausaha)/TechnoPreneur NIB Materi.mp4' => 11,
        'Modul 3/NIB (Nomor Induk Berwirausaha)/TechnoPreneur NIB Praktikum.mp4' => 27,
        'Modul 4/Buku Digital/Technopreneur Buku Digital Materi.mp4' => 10,
        'Modul 4/Buku Digital/Technopreneur Buku Digital Praktikum.mp4' => 10,
        'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Technopreneur G-Book Materi.mp4' => 11,
    ];

    private function createVideo(string $name, string $relativePath): Video
    {
        $data = ['name' => $name, 'desc' => null, 'duration' => $this->videoDurations[$relativePath] ?? null];

        return Video::create($data);
    }

    /**
     * Copy teaching material files to storage and create records.
     */
    private function attachTeachingMaterials(Video $video, array $items): void
    {
        foreach ($items as $item) {
            $filePath = "{$this->source}/{$item['file']}";
            $storageName = null;

            if (file_exists($filePath)) {
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                $storageName = 'teaching_materials/' . uniqid('tm_') . '.' . $ext;
                Storage::disk('public')->put($storageName, file_get_contents($filePath));
            }

            TeachingMaterial::create([
                'video_id' => $video->id,
                'name' => $item['name'],
                'type' => 'file',
                'file' => $storageName,
            ]);
        }
    }

    /**
     * Create quiz from JSON data file and attach as material.
     */
    private function createQuizMaterial(Course $course, string $section, int $order, string $quizFile): void
    {
        $dataFile = database_path("seeders/quiz-data/technopreneur/{$quizFile}.json");

        if (!file_exists($dataFile)) {
            $this->command->warn("Quiz data file not found: {$dataFile}");
            return;
        }

        $data = json_decode(file_get_contents($dataFile), true);

        $quiz = Quiz::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'time_limit_minutes' => $data['time_limit_minutes'] ?? 15,
        ]);

        foreach ($data['questions'] as $idx => $q) {
            $question = QuizQuestion::create([
                'quiz_id' => $quiz->id,
                'question' => $q['question'],
                'order' => $idx + 1,
            ]);

            foreach ($q['options'] as $optIdx => $opt) {
                QuizOption::create([
                    'quiz_question_id' => $question->id,
                    'label' => strtoupper($opt['label']),
                    'text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                    'order' => $optIdx + 1,
                ]);
            }
        }

        Material::create([
            'name' => $data['title'],
            'type' => 'quiz',
            'section' => $section,
            'quiz_id' => $quiz->id,
            'course_id' => $course->id,
            'order' => $order,
        ]);

        $this->command->info("  Quiz created: {$data['title']} ({$quiz->questions()->count()} questions)");
    }
}
