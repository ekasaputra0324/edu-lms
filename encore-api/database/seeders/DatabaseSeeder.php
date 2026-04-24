<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use App\Models\Material;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Tool;
use App\Models\Transaction;
use App\Models\TypeCourse;
use App\Models\User;
use App\Models\Video;
use App\Models\NewsEvent;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Use FullDatabaseSeeder for exact replica of production data
        $this->call(FullDatabaseSeeder::class);
        return;

        // ---- Legacy seeder below (kept for reference) ----
        // ========================================
        // 1. USERS
        // ========================================
        $admin = User::create([
            'name' => 'Admin Encore',
            'email' => 'admin@encore.com',
            'password' => 'password',
            'role' => 'admin',
            'number_phone' => '081234567890',
            'address' => 'Jakarta',
            'email_verified_at' => now(),
        ]);

        $siswa1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => 'password',
            'role' => 'siswa',
            'number_phone' => '081234567891',
            'address' => 'Bandung',
            'email_verified_at' => now(),
        ]);

        $siswa2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@gmail.com',
            'password' => 'password',
            'role' => 'siswa',
            'number_phone' => '081234567892',
            'address' => 'Surabaya',
            'email_verified_at' => now(),
        ]);

        $siswa3 = User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad@gmail.com',
            'password' => 'password',
            'role' => 'siswa',
            'number_phone' => '081234567893',
            'address' => 'Yogyakarta',
            'email_verified_at' => now(),
        ]);

        // ========================================
        // 2. TYPE COURSES (Kategori)
        // ========================================
        $typeDesign = TypeCourse::create(['name' => 'Design']);
        $typeProgramming = TypeCourse::create(['name' => 'Programming']);
        $typeMarketing = TypeCourse::create(['name' => 'Digital Marketing']);

        // ========================================
        // 3. INSTRUCTORS
        // ========================================
        $instrDimas = Instructor::create(['name' => 'Pak Dimas Prasetyo', 'role' => 'Instruktur Design']);
        $instrRina = Instructor::create(['name' => 'Bu Rina Wulandari', 'role' => 'Instruktur Programming']);
        $instrAgus = Instructor::create(['name' => 'Pak Agus Hermawan', 'role' => 'Instruktur Marketing']);

        // ========================================
        // 4. TOOLS
        // ========================================
        $figma = Tool::create(['name' => 'Figma']);
        $vscode = Tool::create(['name' => 'Visual Studio Code']);
        $photoshop = Tool::create(['name' => 'Adobe Photoshop']);
        $canva = Tool::create(['name' => 'Canva']);
        $chrome = Tool::create(['name' => 'Google Chrome']);

        // ========================================
        // 5. VIDEOS
        // ========================================
        $video1 = Video::create([
            'name' => 'Pengenalan UI/UX Design',
            'link' => 'https://www.youtube.com/watch?v=example1',
            'desc' => 'Belajar dasar-dasar UI/UX Design dari nol',
        ]);
        $video1->tools()->attach([$figma->id, $photoshop->id]);

        $video2 = Video::create([
            'name' => 'Wireframing dengan Figma',
            'link' => 'https://www.youtube.com/watch?v=example2',
            'desc' => 'Cara membuat wireframe profesional menggunakan Figma',
        ]);
        $video2->tools()->attach([$figma->id]);

        $video3 = Video::create([
            'name' => 'Prototyping & Interaction',
            'link' => 'https://www.youtube.com/watch?v=example3',
            'desc' => 'Membuat prototype interaktif di Figma',
        ]);
        $video3->tools()->attach([$figma->id]);

        $video4 = Video::create([
            'name' => 'Intro to Laravel',
            'link' => 'https://www.youtube.com/watch?v=example4',
            'desc' => 'Memulai project Laravel pertama kamu',
        ]);
        $video4->tools()->attach([$vscode->id]);

        $video5 = Video::create([
            'name' => 'Laravel CRUD Mastery',
            'link' => 'https://www.youtube.com/watch?v=example5',
            'desc' => 'Membuat CRUD lengkap dengan Laravel',
        ]);
        $video5->tools()->attach([$vscode->id]);

        $video6 = Video::create([
            'name' => 'REST API dengan Laravel',
            'link' => 'https://www.youtube.com/watch?v=example6',
            'desc' => 'Membangun REST API profesional',
        ]);
        $video6->tools()->attach([$vscode->id, $chrome->id]);

        $video7 = Video::create([
            'name' => 'Flutter untuk Pemula',
            'link' => 'https://www.youtube.com/watch?v=example7',
            'desc' => 'Memulai development mobile dengan Flutter',
        ]);
        $video7->tools()->attach([$vscode->id]);

        $video8 = Video::create([
            'name' => 'Dasar SEO',
            'link' => 'https://www.youtube.com/watch?v=example8',
            'desc' => 'Memahami Search Engine Optimization',
        ]);
        $video8->tools()->attach([$chrome->id]);

        $video9 = Video::create([
            'name' => 'Social Media Marketing',
            'link' => 'https://www.youtube.com/watch?v=example9',
            'desc' => 'Strategi marketing di social media',
        ]);
        $video9->tools()->attach([$canva->id, $chrome->id]);

        $video10 = Video::create([
            'name' => 'Design System',
            'link' => 'https://www.youtube.com/watch?v=example10',
            'desc' => 'Membuat design system yang scalable',
        ]);
        $video10->tools()->attach([$figma->id]);

        // ========================================
        // 6. COURSES
        // ========================================
        $course1 = Course::create([
            'title' => 'UI/UX Design Masterclass',
            'desc' => 'Pelajari semua tentang UI/UX Design dari dasar hingga mahir. Mulai dari wireframing, prototyping, hingga design system.',
            'type_courses_id' => $typeDesign->id,
            'price' => 299000,
            'discount_price' => 199000,
            'date_publish' => now()->subDays(30),
        ]);
        $course1->instructors()->attach([$instrDimas->id]);

        $course2 = Course::create([
            'title' => 'Laravel Full Stack Developer',
            'desc' => 'Kursus lengkap Laravel dari pemula sampai mahir. Belajar membuat web app dan REST API profesional.',
            'type_courses_id' => $typeProgramming->id,
            'price' => 399000,
            'date_publish' => now()->subDays(20),
        ]);
        $course2->instructors()->attach([$instrRina->id]);

        $course3 = Course::create([
            'title' => 'Flutter Mobile Development',
            'desc' => 'Belajar membuat aplikasi mobile cross-platform dengan Flutter dan Dart.',
            'type_courses_id' => $typeProgramming->id,
            'price' => 349000,
            'discount_price' => 249000,
            'date_publish' => now()->subDays(15),
        ]);
        $course3->instructors()->attach([$instrRina->id]);

        $course4 = Course::create([
            'title' => 'Digital Marketing Fundamentals',
            'desc' => 'Pelajari strategi digital marketing termasuk SEO, social media marketing, dan content marketing.',
            'type_courses_id' => $typeMarketing->id,
            'price' => 199000,
            'date_publish' => now()->subDays(10),
        ]);
        $course4->instructors()->attach([$instrAgus->id]);

        $course5 = Course::create([
            'title' => 'Advanced Design System',
            'desc' => 'Kursus lanjutan tentang membuat dan mengelola design system yang scalable untuk tim besar.',
            'type_courses_id' => $typeDesign->id,
            'price' => 449000,
            'discount_price' => 349000,
            'date_publish' => now()->subDays(5),
        ]);
        $course5->instructors()->attach([$instrDimas->id]);

        $course6 = Course::create([
            'title' => 'Content Marketing Strategy',
            'desc' => 'Strategi content marketing yang efektif untuk meningkatkan brand awareness.',
            'type_courses_id' => $typeMarketing->id,
            'price' => 249000,
            'date_publish' => null, // belum dipublish
        ]);
        $course6->instructors()->attach([$instrAgus->id]);

        // ========================================
        // 7. MATERIALS
        // ========================================
        // Course 1 materials
        Material::create(['name' => 'Pengenalan UI/UX', 'video_id' => $video1->id, 'course_id' => $course1->id, 'order' => 1]);
        Material::create(['name' => 'Wireframing', 'video_id' => $video2->id, 'course_id' => $course1->id, 'order' => 2]);
        Material::create(['name' => 'Prototyping', 'video_id' => $video3->id, 'course_id' => $course1->id, 'order' => 3]);

        // Course 2 materials
        Material::create(['name' => 'Intro to Laravel', 'video_id' => $video4->id, 'course_id' => $course2->id, 'order' => 1]);
        Material::create(['name' => 'CRUD Operations', 'video_id' => $video5->id, 'course_id' => $course2->id, 'order' => 2]);
        Material::create(['name' => 'Building REST API', 'video_id' => $video6->id, 'course_id' => $course2->id, 'order' => 3]);

        // Course 3 materials
        Material::create(['name' => 'Flutter Basics', 'video_id' => $video7->id, 'course_id' => $course3->id, 'order' => 1]);

        // Course 4 materials
        Material::create(['name' => 'SEO Fundamentals', 'video_id' => $video8->id, 'course_id' => $course4->id, 'order' => 1]);
        Material::create(['name' => 'Social Media Strategy', 'video_id' => $video9->id, 'course_id' => $course4->id, 'order' => 2]);

        // Course 5 materials
        Material::create(['name' => 'Design System Overview', 'video_id' => $video10->id, 'course_id' => $course5->id, 'order' => 1]);

        // ========================================
        // 8. VOUCHERS
        // ========================================
        Voucher::create([
            'code' => 'DISKON20',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'min_purchase' => 200000,
            'max_discount' => 100000,
            'quota' => 50,
            'used_count' => 2,
            'start_date' => now()->subDays(10),
            'end_date' => now()->addDays(30),
            'is_active' => true,
        ]);

        Voucher::create([
            'code' => 'HEMAT50K',
            'discount_type' => 'fixed',
            'discount_value' => 50000,
            'min_purchase' => 100000,
            'max_discount' => null,
            'quota' => 100,
            'used_count' => 5,
            'start_date' => now()->subDays(5),
            'end_date' => now()->addDays(60),
            'is_active' => true,
        ]);

        // ========================================
        // 9. TRANSACTIONS (Pembelian)
        // ========================================

        // Budi beli Course 1 (UI/UX) - tanpa voucher
        $pay1 = Payment::create(['method' => 'bank_transfer', 'amount' => 299000, 'date' => now()->subDays(25), 'status' => 'success']);
        Transaction::create([
            'user_id' => $siswa1->id, 'course_id' => $course1->id, 'payment_id' => $pay1->id,
            'date' => now()->subDays(25), 'grand_total' => 299000, 'discount_amount' => 0, 'apply_voucher' => false,
        ]);

        // Budi beli Course 2 (Laravel) - pakai voucher DISKON20
        $discount = 399000 * 0.20; // 79800
        $pay2 = Payment::create(['method' => 'ewallet', 'amount' => 399000 - $discount, 'date' => now()->subDays(20), 'status' => 'success']);
        Transaction::create([
            'user_id' => $siswa1->id, 'course_id' => $course2->id, 'payment_id' => $pay2->id,
            'voucher_id' => 1, 'date' => now()->subDays(20), 'grand_total' => 399000 - $discount,
            'discount_amount' => $discount, 'apply_voucher' => true,
        ]);

        // Siti beli Course 1 (UI/UX) - tanpa voucher
        $pay3 = Payment::create(['method' => 'bank_transfer', 'amount' => 299000, 'date' => now()->subDays(18), 'status' => 'success']);
        Transaction::create([
            'user_id' => $siswa2->id, 'course_id' => $course1->id, 'payment_id' => $pay3->id,
            'date' => now()->subDays(18), 'grand_total' => 299000, 'discount_amount' => 0, 'apply_voucher' => false,
        ]);

        // Siti beli Course 4 (Digital Marketing) - pakai voucher HEMAT50K
        $pay4 = Payment::create(['method' => 'ewallet', 'amount' => 199000 - 50000, 'date' => now()->subDays(12), 'status' => 'success']);
        Transaction::create([
            'user_id' => $siswa2->id, 'course_id' => $course4->id, 'payment_id' => $pay4->id,
            'voucher_id' => 2, 'date' => now()->subDays(12), 'grand_total' => 149000,
            'discount_amount' => 50000, 'apply_voucher' => true,
        ]);

        // Ahmad beli Course 3 (Flutter) - pending payment
        $pay5 = Payment::create(['method' => 'bank_transfer', 'amount' => 349000, 'date' => now()->subDays(2), 'status' => 'pending']);
        Transaction::create([
            'user_id' => $siswa3->id, 'course_id' => $course3->id, 'payment_id' => $pay5->id,
            'date' => now()->subDays(2), 'grand_total' => 349000, 'discount_amount' => 0, 'apply_voucher' => false,
        ]);

        // ========================================
        // 10. REVIEWS
        // ========================================
        Review::create(['user_id' => $siswa1->id, 'course_id' => $course1->id, 'rating' => 5, 'comment' => 'Kursus yang sangat bagus! Penjelasannya detail dan mudah dipahami.']);
        Review::create(['user_id' => $siswa2->id, 'course_id' => $course1->id, 'rating' => 4, 'comment' => 'Materinya lengkap, tapi bisa ditambah lebih banyak contoh kasus.']);
        Review::create(['user_id' => $siswa1->id, 'course_id' => $course2->id, 'rating' => 5, 'comment' => 'Best course untuk belajar Laravel! Recommended banget.']);
        Review::create(['user_id' => $siswa2->id, 'course_id' => $course4->id, 'rating' => 4, 'comment' => 'Bagus untuk pemula yang mau belajar digital marketing.']);

        // ========================================
        // 11. NEWS & EVENTS
        // ========================================
        NewsEvent::create([
            'title' => 'Workshop Musik Gratis untuk Pemula',
            'description' => 'Ikuti workshop musik gratis yang diadakan untuk para pemula. Belajar dasar-dasar bermain gitar, piano, dan vokal bersama instruktur berpengalaman.',
            'category' => 'event',
            'event_date' => now()->addDays(14),
            'is_published' => true,
        ]);
        NewsEvent::create([
            'title' => 'Pendaftaran Kursus Semester Baru Dibuka!',
            'description' => 'Semester baru telah dimulai! Daftarkan diri Anda sekarang untuk berbagai kursus kreatif mulai dari musik, seni rupa, hingga desain digital.',
            'category' => 'news',
            'is_published' => true,
        ]);
        NewsEvent::create([
            'title' => 'Konser Tahunan Encore 2026',
            'description' => 'Saksikan penampilan terbaik dari para siswa Encore di konser tahunan kami. Acara akan diselenggarakan di Auditorium Utama.',
            'category' => 'event',
            'event_date' => now()->addDays(45),
            'is_published' => true,
        ]);
        NewsEvent::create([
            'title' => 'Tips Belajar Musik dari Rumah',
            'description' => 'Panduan lengkap untuk memaksimalkan latihan musik di rumah. Dari mengatur jadwal latihan hingga memilih peralatan yang tepat.',
            'category' => 'news',
            'is_published' => true,
        ]);
        NewsEvent::create([
            'title' => 'Lomba Seni Rupa Anak - Tema: Alam Indonesia',
            'description' => 'Kompetisi seni rupa terbuka untuk anak usia 6-15 tahun. Kirimkan karya terbaikmu dan menangkan hadiah menarik!',
            'category' => 'event',
            'event_date' => now()->addDays(28),
            'is_published' => true,
        ]);

        // ========================================
        // SUMMARY
        // ========================================
        $this->command->newLine();
        $this->command->info('================================');
        $this->command->info('DATABASE SEEDING COMPLETED!');
        $this->command->info('================================');
        $this->command->newLine();
        $this->command->info('Data created:');
        $this->command->info('  Users: ' . User::count() . ' (1 admin, 3 siswa)');
        $this->command->info('  Type Courses: ' . TypeCourse::count());
        $this->command->info('  Instructors: ' . Instructor::count());
        $this->command->info('  Courses: ' . Course::count());
        $this->command->info('  Videos: ' . Video::count());
        $this->command->info('  Materials: ' . Material::count());
        $this->command->info('  Tools: ' . Tool::count());
        $this->command->info('  Vouchers: ' . Voucher::count());
        $this->command->info('  Transactions: ' . Transaction::count());
        $this->command->info('  Reviews: ' . Review::count());
        $this->command->info('  News & Events: ' . NewsEvent::count());
        $this->command->newLine();
        $this->command->info('LOGIN CREDENTIALS:');
        $this->command->info('  Admin Web  : admin@encore.com / password');
        $this->command->info('  Siswa API  : budi@gmail.com / password');
        $this->command->info('  Siswa API  : siti@gmail.com / password');
        $this->command->info('  Siswa API  : ahmad@gmail.com / password');
        $this->command->newLine();
    }
}
