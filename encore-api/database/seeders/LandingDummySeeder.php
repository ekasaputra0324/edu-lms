<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\Review;
use App\Models\TypeCourse;
use App\Models\User;
use Illuminate\Database\Seeder;

class LandingDummySeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have enough type_courses
        $typeDesign = TypeCourse::firstOrCreate(['name' => 'Design']);
        $typeProgramming = TypeCourse::firstOrCreate(['name' => 'Programming']);
        $typeMarketing = TypeCourse::firstOrCreate(['name' => 'Digital Marketing']);
        $typeBusiness = TypeCourse::firstOrCreate(['name' => 'Business']);
        $typeAI = TypeCourse::firstOrCreate(['name' => 'AI & Data']);

        // Ensure we have enough instructors
        $inst1 = Instructor::firstOrCreate(
            ['email' => 'anya@example.com'],
            ['name' => 'Dr. Anya Sharma', 'role' => 'Lead Designer di NovaTech', 'bio' => 'Pakar UI/UX dengan pengalaman 10 tahun di industri teknologi.', 'phone' => '081234567001', 'expertise' => 'UI/UX Design', 'experience' => '10 tahun', 'education' => 'PhD Human-Computer Interaction']
        );
        $inst2 = Instructor::firstOrCreate(
            ['email' => 'raj@example.com'],
            ['name' => 'Raj Patel', 'role' => 'VP of Engineering di Zenith Technologies', 'bio' => 'Pemimpin teknologi dengan track record membangun tim engineering berskala besar.', 'phone' => '081234567002', 'expertise' => 'Leadership & Management', 'experience' => '15 tahun', 'education' => 'MBA Stanford University']
        );

        // Use existing instructors for remaining courses
        $instRina = Instructor::where('name', 'like', '%Rina%')->first();
        $instAgus = Instructor::where('name', 'like', '%Agus%')->first();
        $instEka = Instructor::where('name', 'like', '%Eka%')->first();

        // 7 new courses (data + instructor mapping)
        $courses = [
            [
                'data' => [
                    'title' => 'UI/UX Design Fundamentals',
                    'thumbnail' => 'thumbnails/uiux-design.jpg',
                    'desc' => 'Kuasai prinsip dasar desain antarmuka dan pengalaman pengguna. Buat desain yang intuitif dan menarik untuk aplikasi web dan mobile.',
                    'type_courses_id' => $typeDesign->id,
                    'price' => 299000,
                    'discount_price' => 199000,
                    'status' => 'published',
                    'level' => 'beginner',
                    'certificate' => true,
                    'passing_score' => 70,
                    'date_publish' => now()->subDays(30),
                ],
                'instructor_ids' => [$inst1->id],
            ],
            [
                'data' => [
                    'title' => 'Strategic Business Leadership',
                    'thumbnail' => 'thumbnails/business-leadership.jpg',
                    'desc' => 'Kembangkan kemampuan kepemimpinan untuk kesuksesan bisnis. Pelajari perencanaan strategis, pengambilan keputusan, dan manajemen tim.',
                    'type_courses_id' => $typeBusiness->id,
                    'price' => 499000,
                    'discount_price' => 349000,
                    'status' => 'published',
                    'level' => 'intermediate',
                    'certificate' => true,
                    'passing_score' => 75,
                    'date_publish' => now()->subDays(14),
                ],
                'instructor_ids' => [$inst2->id],
            ],
            [
                'data' => [
                    'title' => 'Product Marketing Strategies',
                    'thumbnail' => 'thumbnails/digital-marketing.jpg',
                    'desc' => 'Kembangkan strategi pemasaran yang efektif untuk meluncurkan dan mempromosikan produk. Pelajari market research dan brand positioning.',
                    'type_courses_id' => $typeMarketing->id,
                    'price' => 349000,
                    'discount_price' => 249000,
                    'status' => 'published',
                    'level' => 'intermediate',
                    'certificate' => true,
                    'passing_score' => 70,
                    'date_publish' => now()->subDays(20),
                ],
                'instructor_ids' => [$instAgus ? $instAgus->id : $inst2->id],
            ],
            [
                'data' => [
                    'title' => 'Python Programming Basics',
                    'thumbnail' => 'thumbnails/python-programming.jpg',
                    'desc' => 'Mulai belajar Python dari nol. Pelajari syntax, data structures, dan algoritma untuk membangun aplikasi modern.',
                    'type_courses_id' => $typeProgramming->id,
                    'price' => 249000,
                    'discount_price' => 149000,
                    'status' => 'published',
                    'level' => 'beginner',
                    'certificate' => true,
                    'passing_score' => 65,
                    'date_publish' => now()->subDays(45),
                ],
                'instructor_ids' => [$instRina ? $instRina->id : $instEka->id ?? $inst1->id],
            ],
            [
                'data' => [
                    'title' => 'Digital Marketing Analytics',
                    'thumbnail' => 'thumbnails/marketing-analytics.jpg',
                    'desc' => 'Analisis kampanye pemasaran digital. Gunakan data untuk mengoptimalkan strategi dan meningkatkan ROI bisnis Anda.',
                    'type_courses_id' => $typeMarketing->id,
                    'price' => 399000,
                    'discount_price' => 279000,
                    'status' => 'published',
                    'level' => 'advanced',
                    'certificate' => true,
                    'passing_score' => 80,
                    'date_publish' => now()->subDays(10),
                ],
                'instructor_ids' => [$instAgus ? $instAgus->id : $inst2->id],
            ],
            [
                'data' => [
                    'title' => 'Machine Learning Fundamentals',
                    'thumbnail' => 'thumbnails/machine-learning.jpg',
                    'desc' => 'Pelajari dasar-dasar machine learning dari data preprocessing hingga model deployment. Cocok untuk pemula yang ingin masuk dunia AI.',
                    'type_courses_id' => $typeAI->id,
                    'price' => 449000,
                    'discount_price' => 329000,
                    'status' => 'published',
                    'level' => 'intermediate',
                    'certificate' => true,
                    'passing_score' => 75,
                    'date_publish' => now()->subDays(7),
                ],
                'instructor_ids' => [$inst1->id],
            ],
            [
                'data' => [
                    'title' => 'Mobile App Development',
                    'thumbnail' => 'thumbnails/mobile-app-dev.jpg',
                    'desc' => 'Bangun aplikasi mobile cross-platform dari awal. Pelajari framework modern dan best practices untuk pengembangan aplikasi.',
                    'type_courses_id' => $typeProgramming->id,
                    'price' => 399000,
                    'discount_price' => 299000,
                    'status' => 'published',
                    'level' => 'beginner',
                    'certificate' => true,
                    'passing_score' => 70,
                    'date_publish' => now()->subDays(5),
                ],
                'instructor_ids' => [$inst2->id],
            ],
        ];

        $createdCourses = [];
        foreach ($courses as $entry) {
            $course = Course::updateOrCreate(
                ['title' => $entry['data']['title']],
                $entry['data']
            );
            $course->instructors()->sync($entry['instructor_ids']);
            $createdCourses[] = $course;
        }

        // Add dummy reviews for each new course
        $user = User::where('role', 'siswa')->first();
        if (!$user) {
            // Create a dummy user for reviews
            $user = User::firstOrCreate(
                ['email' => 'pelajar@example.com'],
                ['name' => 'Pelajar Demo', 'password' => bcrypt('password'), 'role' => 'siswa', 'email_verified_at' => now()]
            );
        }

        $reviewData = [
            ['rating' => 5, 'comment' => 'Materinya sangat terstruktur dan mudah dipahami. Sangat recommended!'],
            ['rating' => 5, 'comment' => 'Instrukturnya kompeten dan penjelasannya jelas. Worth it banget.'],
            ['rating' => 4, 'comment' => 'Bagus untuk pemula. Penjelasan step by step.'],
            ['rating' => 5, 'comment' => 'Kursus terbaik yang pernah saya ikuti. Langsung bisa dipraktekkan.'],
            ['rating' => 4, 'comment' => 'Materi lengkap dan up to date. Quiz-nya juga menantang.'],
            ['rating' => 5, 'comment' => 'Pengenalan AI yang sangat komprehensif. Cocok banget buat pemula.'],
            ['rating' => 4, 'comment' => 'Project-based learning yang seru. Langsung bikin app sendiri!'],
        ];

        foreach ($createdCourses as $i => $course) {
            Review::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                $reviewData[$i]
            );
        }

        $this->command->info('7 dummy courses + reviews created for landing page.');
    }
}
