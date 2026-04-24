<?php

namespace Database\Seeders;

use App\Models\NewsEvent;
use Illuminate\Database\Seeder;

class NewsEventSeeder extends Seeder
{
    public function run(): void
    {
        $newsEvents = [
            [
                'title' => 'Workshop Musik Gratis untuk Pemula',
                'description' => 'Ikuti workshop musik gratis yang diadakan untuk para pemula. Belajar dasar-dasar bermain gitar, piano, dan vokal bersama instruktur berpengalaman.',
                'category' => 'event',
                'event_date' => '2026-04-05',
                'is_published' => true,
            ],
            [
                'title' => 'Pendaftaran Kursus Semester Baru Dibuka!',
                'description' => 'Semester baru telah dimulai! Daftarkan diri Anda sekarang untuk berbagai kursus kreatif mulai dari musik, seni rupa, hingga desain digital.',
                'category' => 'news',
                'event_date' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Konser Tahunan Encore 2026',
                'description' => 'Saksikan penampilan terbaik dari para siswa Encore di konser tahunan kami. Acara akan diselenggarakan di Auditorium Utama.',
                'category' => 'event',
                'event_date' => '2026-05-15',
                'is_published' => true,
            ],
            [
                'title' => 'Tips Belajar Musik dari Rumah',
                'description' => 'Panduan lengkap untuk memaksimalkan latihan musik di rumah. Dari mengatur jadwal latihan hingga memilih peralatan yang tepat.',
                'category' => 'news',
                'event_date' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Lomba Seni Rupa Anak - Tema: Alam Indonesia',
                'description' => 'Kompetisi seni rupa terbuka untuk anak usia 6-15 tahun. Kirimkan karya terbaikmu dan menangkan hadiah menarik!',
                'category' => 'event',
                'event_date' => '2026-04-20',
                'is_published' => true,
            ],
        ];

        foreach ($newsEvents as $item) {
            NewsEvent::create($item);
        }
    }
}
