<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\TeachingMaterial;
use App\Models\Tool;
use App\Models\TypeCourse;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DesignToWebCourseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Instructor ──
        $instructor = Instructor::firstOrCreate(
            ['name' => 'Bibismi Akbar Afandi'],
            [
                'role' => 'Instruktur Front-End & Back-End',
                'bio' => 'Instruktur Front-End dan Back-End di Politeknik Elektronika Negeri Surabaya (PENS). Berpengalaman dalam pengembangan web dan pengajaran desain ke website menggunakan AI.',
                'email' => null,
            ]
        );

        // ── Type Course ──
        $typeCourse = TypeCourse::firstOrCreate(['name' => 'Design']);

        // ── Tools ──
        $figma = Tool::firstOrCreate(['name' => 'Figma']);
        $vscode = Tool::firstOrCreate(['name' => 'Visual Studio Code']);
        $chrome = Tool::firstOrCreate(['name' => 'Google Chrome']);
        $github = Tool::firstOrCreate(['name' => 'GitHub']);
        $netlify = Tool::firstOrCreate(['name' => 'Netlify']);
        $vercel = Tool::firstOrCreate(['name' => 'Vercel']);

        // ── Course ──
        $course = Course::create([
            'title' => 'Design to Website: Build Your First Web with AI',
            'desc' => "Program pelatihan intensif yang membahas proses lengkap dari desain UI/UX hingga menjadi website nyata menggunakan bantuan AI.\n\nDibagi menjadi 3 fase:\n• Fase 1 - Design Foundation: Prinsip dasar UI/UX, ideasi visual, dan prototyping di Figma\n• Fase 2 - Technical Development: Setup environment, HTML/CSS/JavaScript, dan convert design to code dengan AI\n• Fase 3 - Launch & Optimization: Deployment, review, dan optimasi website\n\nCocok untuk pemula yang ingin membuat website pertama mereka dengan pendekatan modern menggunakan AI sebagai asisten kreatif.",
            'type_courses_id' => $typeCourse->id,
            'price' => 400000,
            'discount_price' => null,
            'date_publish' => now(),
            'status' => 'published',
            'level' => 'beginner',
            'certificate' => true,
            'passing_score' => 70,
        ]);
        $course->instructors()->attach([$instructor->id]);

        $tmPath = 'teaching-materials/design-to-web';
        $vidPath = 'videos/design-to-web';
        $order = 1;

        // ═══════════════════════════════════════════
        // SECTION: Introduction
        // ═══════════════════════════════════════════
        $vid = Video::create([
            'name' => 'Introducing',
            'file' => $vidPath . '/introduction.mov',
            'desc' => 'Video pengantar program Design to Website: Build Your First Web with AI. Menjelaskan tujuan program, kurikulum, dan apa yang akan dipelajari.',
            'duration' => 1,
        ]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'Outline Course', 'file' => "$tmPath/intro-outline.pdf"],
            ['name' => 'Pengantar Program', 'file' => "$tmPath/intro-pengantar.pdf"],
            ['name' => 'Silabus Pelatihan', 'file' => "$tmPath/intro-silabus.pdf"],
            ['name' => 'Dosen Pengajar', 'file' => "$tmPath/intro-dosen.pdf"],
            ['name' => 'Daftar Referensi', 'file' => "$tmPath/intro-referensi.pdf"],
            ['name' => 'Informasi Kontak', 'file' => "$tmPath/intro-kontak.pdf"],
            ['name' => 'Mind Mapping Introduction', 'file' => "$tmPath/intro-mindmap.pdf"],
        ]);

        Material::create([
            'name' => 'Introducing',
            'type' => 'video',
            'section' => 'Introduction',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // ═══════════════════════════════════════════
        // SECTION: Modul 1 - Prinsip Dasar UI/UX
        // ═══════════════════════════════════════════
        $vid = Video::create([
            'name' => 'Prinsip Dasar UI/UX untuk Non-Desainer',
            'file' => $vidPath . '/modul-1.mp4',
            'desc' => 'Membahas perbedaan UI dan UX, prinsip hierarki visual (ukuran, warna, posisi, whitespace, tipografi), navigasi, user flow, dan cara menggunakan AI untuk audit UI/UX.',
            'duration' => 12,
        ]);
        $vid->tools()->attach([$figma->id, $chrome->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Modul 1 - Prinsip Dasar UI/UX', 'file' => "$tmPath/modul1-ppt.pptx"],
            ['name' => 'Materi Modul 1 (PDF)', 'file' => "$tmPath/modul1-materi.pdf"],
            ['name' => 'Mind Mapping Modul 1', 'file' => "$tmPath/modul1-mindmap.png"],
        ]);

        Material::create([
            'name' => 'Prinsip Dasar UI/UX untuk Non-Desainer',
            'type' => 'video',
            'section' => 'Modul 1 - Prinsip Dasar UI/UX',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 1
        $this->createQuizMaterial($course, 'Modul 1 - Prinsip Dasar UI/UX', $order++, 1);

        // ═══════════════════════════════════════════
        // SECTION: Modul 2 - Ideasi & Struktur Visual
        // ═══════════════════════════════════════════
        $vid = Video::create([
            'name' => 'Ideasi, Struktur Visual & Kurasi Elemen Visual',
            'file' => $vidPath . '/modul-2.mp4',
            'desc' => 'Brainstorming konsep dengan AI, pembuatan moodboard, generasi sitemap, wireframing, prinsip warna (analogous, complementary, triadic), pemilihan tipografi, dan sistem spacing.',
            'duration' => 13,
        ]);
        $vid->tools()->attach([$figma->id, $chrome->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Modul 2 - Ideasi & Struktur Visual', 'file' => "$tmPath/modul2-ppt.pptx"],
            ['name' => 'Materi Modul 2 (PDF)', 'file' => "$tmPath/modul2-materi.pdf"],
            ['name' => 'Mind Mapping Modul 2', 'file' => "$tmPath/modul2-mindmap.jpg"],
        ]);

        Material::create([
            'name' => 'Ideasi, Struktur Visual & Kurasi Elemen Visual',
            'type' => 'video',
            'section' => 'Modul 2 - Ideasi & Struktur Visual',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Modul 2 Part 2 (file "Modul 3.mp4" in Modul 2 folder)
        $vid2 = Video::create([
            'name' => 'Kurasi Warna, Font, dan Spacing',
            'file' => $vidPath . '/modul-2-part2.mp4',
            'desc' => 'Lanjutan pembahasan tentang kurasi elemen visual: palette warna, font pairing, heading hierarchy, dan spacing menggunakan 8px grid system.',
            'duration' => 12,
        ]);
        $vid2->tools()->attach([$figma->id]);

        Material::create([
            'name' => 'Kurasi Warna, Font, dan Spacing',
            'type' => 'video',
            'section' => 'Modul 2 - Ideasi & Struktur Visual',
            'video_id' => $vid2->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 2
        $this->createQuizMaterial($course, 'Modul 2 - Ideasi & Struktur Visual', $order++, 2);

        // ═══════════════════════════════════════════
        // SECTION: Modul 3 - Designing the Website Prototype
        // (No video, PPT + PDF only as teaching materials on a placeholder)
        // ═══════════════════════════════════════════
        $vid = Video::create([
            'name' => 'Designing the Website Prototype',
            'file' => null,
            'link' => null,
            'desc' => 'Materi tentang struktur landing page, membuat frame & grid di Figma (1440px, 12-column grid), menggunakan AI Design Assistant untuk layout generation, styling & UI copywriting, dan interactive prototyping.',
            'duration' => 0,
        ]);
        $vid->tools()->attach([$figma->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Modul 3 - Designing Prototype', 'file' => "$tmPath/modul3-ppt.pptx"],
            ['name' => 'Materi Modul 3 (PDF)', 'file' => "$tmPath/modul3-materi.pdf"],
            ['name' => 'Mind Mapping Modul 3', 'file' => "$tmPath/modul3-mindmap.png"],
        ]);

        Material::create([
            'name' => 'Designing the Website Prototype',
            'type' => 'video',
            'section' => 'Modul 3 - Designing Prototype',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 3
        $this->createQuizMaterial($course, 'Modul 3 - Designing Prototype', $order++, 3);

        // ═══════════════════════════════════════════
        // SECTION: Modul 4 - Development Environment & AI Tools
        // ═══════════════════════════════════════════

        // Materi 1: Introduction & Overview Dev Environment
        $vid = Video::create([
            'name' => 'Introduction & Overview Development Environment',
            'file' => $vidPath . '/modul-4-materi-1.mp4',
            'desc' => 'Pengenalan development environment: apa itu, mengapa penting (produktivitas, pencegahan error, kolaborasi), 4 tools utama (VS Code, Git/GitHub, AI code generator, Browser DevTools).',
            'duration' => 9,
        ]);
        $vid->tools()->attach([$vscode->id, $chrome->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Materi 1 - Overview Dev Environment', 'file' => "$tmPath/modul4-m1-ppt.pptx"],
            ['name' => 'Materi Modul 4 (PDF)', 'file' => "$tmPath/modul4-materi.pdf"],
            ['name' => 'Mind Mapping Modul 4', 'file' => "$tmPath/modul4-mindmap.png"],
        ]);

        Material::create([
            'name' => 'Introduction & Overview Development Environment',
            'type' => 'video',
            'section' => 'Modul 4 - Development Environment',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Materi 2: Instalasi dan Konfigurasi VS Code
        $vid = Video::create([
            'name' => 'Instalasi dan Konfigurasi VS Code',
            'file' => $vidPath . '/modul-4-materi-2.mp4',
            'desc' => 'Langkah-langkah download & install VS Code, tour interface, instalasi 5 extension penting (Live Server, Prettier, HTML CSS Support, Auto Rename Tag, Indent Rainbow), konfigurasi settings, dan testing dengan file HTML pertama.',
            'duration' => 24,
        ]);
        $vid->tools()->attach([$vscode->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Materi 2 - Instalasi VS Code', 'file' => "$tmPath/modul4-m2-ppt.pptx"],
        ]);

        Material::create([
            'name' => 'Instalasi dan Konfigurasi VS Code',
            'type' => 'video',
            'section' => 'Modul 4 - Development Environment',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Materi 3: Git & GitHub Setup
        $vid = Video::create([
            'name' => 'Git & GitHub Setup',
            'file' => $vidPath . '/modul-4-materi-3.mp4',
            'desc' => 'Konsep version control, instalasi Git, konfigurasi identity, membuat akun GitHub, Git workflow (add → commit → push → pull), cloning repository, dan membuat repository pertama.',
            'duration' => 9,
        ]);
        $vid->tools()->attach([$vscode->id, $github->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Git & GitHub Setup Part 1', 'file' => "$tmPath/modul4-m3-ppt-part1.pptx"],
            ['name' => 'PPT Git Commands & First Repository Part 2', 'file' => "$tmPath/modul4-m3-ppt-part2.pptx"],
        ]);

        Material::create([
            'name' => 'Git & GitHub Setup',
            'type' => 'video',
            'section' => 'Modul 4 - Development Environment',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 4
        $this->createQuizMaterial($course, 'Modul 4 - Development Environment', $order++, 4);

        // ═══════════════════════════════════════════
        // SECTION: Modul 5 - Convert Design to Code with AI
        // ═══════════════════════════════════════════
        $vid = Video::create([
            'name' => 'Introduction HTML, CSS, JavaScript',
            'file' => $vidPath . '/modul-5-materi-1.mp4',
            'desc' => 'Trinity of web development: HTML (struktur), CSS (style), JavaScript (behavior). Overview tag HTML, kemampuan CSS (layout, effects), use case JavaScript (click handling, form validation), dan bagaimana AI membantu coding.',
            'duration' => 20,
        ]);
        $vid->tools()->attach([$vscode->id, $chrome->id, $github->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Introduction HTML, CSS, JavaScript', 'file' => "$tmPath/modul5-m1-ppt.pptx"],
            ['name' => 'Materi Modul 5 (PDF)', 'file' => "$tmPath/modul5-materi.pdf"],
            ['name' => 'Mind Mapping Modul 5', 'file' => "$tmPath/modul5-mindmap.png"],
        ]);

        Material::create([
            'name' => 'Introduction HTML, CSS, JavaScript',
            'type' => 'video',
            'section' => 'Modul 5 - Convert Design to Code',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 5
        $this->createQuizMaterial($course, 'Modul 5 - Convert Design to Code', $order++, 5);

        // ═══════════════════════════════════════════
        // SECTION: Modul 6 - Deploy, Review & Optimize
        // ═══════════════════════════════════════════
        $vid = Video::create([
            'name' => 'Deployment & Hosting',
            'file' => $vidPath . '/modul-6-materi-1.mp4',
            'desc' => 'Pre-deployment checklist, standar folder structure, deployment ke GitHub Pages/Netlify/Vercel, responsive testing, code optimization (image compression, CSS/JS minification), SEO optimization, Lighthouse audit, dan dokumentasi.',
            'duration' => 12,
        ]);
        $vid->tools()->attach([$vscode->id, $github->id, $netlify->id, $vercel->id, $chrome->id]);

        $this->attachTeachingMaterials($vid, [
            ['name' => 'PPT Deployment & Hosting', 'file' => "$tmPath/modul6-m1-ppt.pptx"],
            ['name' => 'Materi Modul 6 (PDF)', 'file' => "$tmPath/modul6-materi.pdf"],
            ['name' => 'Mind Mapping Modul 6', 'file' => "$tmPath/modul6-mindmap.png"],
        ]);

        Material::create([
            'name' => 'Deployment & Hosting',
            'type' => 'video',
            'section' => 'Modul 6 - Deploy & Optimize',
            'video_id' => $vid->id,
            'course_id' => $course->id,
            'order' => $order++,
        ]);

        // Quiz Modul 6
        $this->createQuizMaterial($course, 'Modul 6 - Deploy & Optimize', $order++, 6);

        $this->command->info("Course '{$course->title}' created with ID {$course->id}");
        $this->command->info("Total materials: " . $course->materials()->count());
        $this->command->info("Total videos: " . Video::where('name', 'like', '%')->count() . " (new ones created)");
    }

    private function attachTeachingMaterials(Video $video, array $items): void
    {
        foreach ($items as $item) {
            TeachingMaterial::create([
                'video_id' => $video->id,
                'name' => $item['name'],
                'type' => 'file',
                'file' => $item['file'],
            ]);
        }
    }

    private function createQuizMaterial(Course $course, string $section, int $order, int $modulNumber): void
    {
        $quizDataFile = database_path("seeders/quiz-data/modul-{$modulNumber}.json");

        if (!file_exists($quizDataFile)) {
            $this->command->warn("Quiz data file not found: {$quizDataFile}");
            return;
        }

        $data = json_decode(file_get_contents($quizDataFile), true);

        $quiz = Quiz::create([
            'title' => "Quiz Modul {$modulNumber}",
            'description' => "Kumpulan soal pilihan ganda untuk menguji pemahaman materi {$section}.",
            'time_limit_minutes' => 30,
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
            'name' => "Quiz Modul {$modulNumber}",
            'type' => 'quiz',
            'section' => $section,
            'quiz_id' => $quiz->id,
            'course_id' => $course->id,
            'order' => $order,
        ]);

        $this->command->info("Quiz Modul {$modulNumber}: {$quiz->questions()->count()} questions created");
    }
}
