<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizOption;
use App\Models\QuizQuestion;
use App\Models\TeachingMaterial;
use App\Models\Video;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SeedTechnopreneurCourse extends Command
{
    protected $signature = 'course:seed-technopreneur {--source=/tmp/technopreneur : Path to extracted zip}';
    protected $description = 'Seed the Technopreneur course with videos, quizzes, and teaching materials';

    public function handle(): int
    {
        $source = rtrim($this->option('source'), '/');

        $this->info('=== Seeding Technopreneur Course ===');
        $this->newLine();

        // 1. Create the course
        $this->info('[1/5] Creating course...');
        $course = Course::create([
            'title' => 'Technopreneur',
            'desc' => 'Mata kuliah Technopreneur membahas keterampilan kewirausahaan berbasis teknologi, mulai dari Business Model Canvas (BMC), pencatatan omset digital dengan Aplikasi OMZETKU & QRIS, legalitas usaha (NPWP & NIB), hingga pemasaran buku digital melalui platform G-Book.',
            'type_courses_id' => 4, // Business
            'price' => 0,
            'date_publish' => now()->toDateString(),
            'status' => 'published',
            'certificate' => true,
        ]);
        $this->info("   Course created: ID #{$course->id}");

        // 2. Create video records (YouTube URLs can be added later via admin)
        $this->info('[2/5] Creating video records...');
        $videos = $this->createVideos();

        // 3. Create quizzes
        $this->info('[3/5] Creating quizzes...');
        $quizzes = $this->createQuizzes();

        // 4. Create materials (sections + order)
        $this->info('[4/5] Creating materials...');
        $this->createMaterials($course, $videos, $quizzes);

        // 5. Create teaching materials (PDF/DOCX attached to videos)
        if (is_dir($source)) {
            $this->info('[5/5] Uploading teaching materials...');
            $this->createTeachingMaterials($source, $videos);
        } else {
            $this->info('[5/5] Source directory not found, skipping teaching materials.');
        }

        $this->newLine();
        $this->info('=== Done! Course "Technopreneur" created successfully ===');
        $this->info("   Course ID: {$course->id}");
        $this->info("   Videos: " . count($videos));
        $this->info("   Quizzes: " . count($quizzes));

        return 0;
    }

    /**
     * Create video records (without file uploads).
     */
    private function createVideos(): array
    {
        $videoData = [
            'modul1_materi'     => ['name' => 'Materi BMC - Business Model Canvas'],
            'modul1_praktikum'  => ['name' => 'Praktikum BMC - Business Model Canvas'],
            'modul2_materi'     => ['name' => 'Materi Aplikasi OMZETKU & QRIS'],
            'modul2_praktikum'  => ['name' => 'Praktik Aplikasi OMZETKU'],
            'modul3_npwp_materi'    => ['name' => 'Materi NPWP - Nomor Pokok Wajib Pajak'],
            'modul3_npwp_praktikum' => ['name' => 'Praktikum NPWP'],
            'modul3_nib_materi'     => ['name' => 'Materi NIB - Nomor Induk Berusaha'],
            'modul3_nib_praktikum'  => ['name' => 'Praktikum NIB'],
            'modul4_buku_materi'    => ['name' => 'Materi Buku Digital'],
            'modul4_buku_praktikum' => ['name' => 'Praktikum Buku Digital'],
            'modul4_gbook_materi'   => ['name' => 'Materi Pemasaran G-Book'],
        ];

        $videos = [];
        $total = count($videoData);
        $current = 0;

        foreach ($videoData as $key => $info) {
            $current++;
            $video = Video::create([
                'name' => $info['name'],
                'desc' => null,
            ]);
            $videos[$key] = $video;
            $this->info("   [{$current}/{$total}] Created: {$info['name']} (ID: #{$video->id})");
        }

        return $videos;
    }

    /**
     * Create all 6 quizzes with questions and options.
     */
    private function createQuizzes(): array
    {
        $quizData = [
            'quiz_modul1' => [
                'title' => 'Quiz Modul 1 - Business Model Canvas',
                'description' => 'Quiz tentang pengenalan Business Model Canvas (BMC)',
                'time_limit_minutes' => 15,
                'questions' => [
                    [
                        'question' => 'Apa yang dimaksud dengan Value Proposition dalam Business Model Canvas?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Cara perusahaan mengelola biaya produksinya', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Nilai yang dijanjikan perusahaan kepada pelanggan', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Hubungan antara perusahaan dengan mitra kunci', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Proses distribusi barang kepada pelanggan', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Elemen Customer Segments dalam BMC menjawab pertanyaan:',
                        'options' => [
                            ['label' => 'A', 'text' => 'Siapa pengguna dan siapa pelanggan yang membayar', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Bagaimana perusahaan memperoleh keuntungan', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Masalah apa yang perlu diselesaikan', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Dari mana sumber daya perusahaan berasal', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Dalam contoh perbandingan Trans Luxury dan Ibis, perbedaan utama model bisnis keduanya terletak pada:',
                        'options' => [
                            ['label' => 'A', 'text' => 'Tingkat kemewahan bangunan dan interior saja', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Cara mereka merekrut karyawan', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Nilai yang dihargai pelanggan dan logika bisnis pendapatan', 'is_correct' => true],
                            ['label' => 'D', 'text' => 'Lokasi hotel yang strategis', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Channel (saluran) dalam BMC digunakan untuk menjelaskan:',
                        'options' => [
                            ['label' => 'A', 'text' => 'Bagaimana pelanggan menemukan, membeli, dan menggunakan produk', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Dari mana pendapatan utama perusahaan diperoleh', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Siapa saja mitra kunci perusahaan', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Bagaimana struktur biaya perusahaan disusun', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Mengapa Business Model Canvas dianggap mempermudah dalam merancang ide bisnis?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Karena hanya fokus pada keuntungan perusahaan', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Karena disusun dalam bentuk visual yang ringkas dan mudah dipahami', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Karena hanya menggambarkan struktur biaya dan pendapatan', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Karena tidak membutuhkan analisis pelanggan', 'is_correct' => false],
                        ],
                    ],
                ],
            ],
            'quiz_modul2' => [
                'title' => 'Quiz Modul 2 - Aplikasi OMZETKU',
                'description' => 'Quiz tentang Aplikasi OMZETKU dan QRIS',
                'time_limit_minutes' => 15,
                'questions' => [
                    [
                        'question' => 'Apa tujuan utama dari Aplikasi OMZETKU?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Menjual produk secara online di marketplace', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Mempermudah pencatatan dan monitoring omset secara digital', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Menggantikan peran instruktur atau guru dalam membimbing', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Menentukan harga produk yang dijual', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Apa keunggulan Aplikasi OMZETKU dibandingkan pencatatan manual?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Data lebih cepat hilang', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Tidak bisa diakses kapan saja', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Lebih efisien, akurat, dan mudah dipantau', 'is_correct' => true],
                            ['label' => 'D', 'text' => 'Hanya bisa digunakan di satu perangkat tertentu', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Fitur apa yang membantu pengguna mencatat transaksi penjualan secara detail, mulai dari produk hingga jumlah pendapatan?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Pencatatan Omset', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Pemantauan Target', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Monitoring Perkembangan', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Validasi Transaksi', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Mengapa integrasi QRIS BNI penting dalam Aplikasi OMZETKU?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Agar pengguna bisa berjualan ke luar negeri', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Untuk validasi otomatis transaksi penjualan yang tercatat', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Supaya aplikasi tidak bisa digunakan tanpa internet', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Untuk mengganti semua jenis pembayaran tunai', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Bagaimana Omsetku App dapat membantu instruktur atau dosen dalam proses pembelajaran kewirausahaan?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Memberikan data omset yang akurat untuk memantau perkembangan peserta', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Menggantikan peran instruktur sepenuhnya', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Membatasi transaksi agar tidak terlalu banyak', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Hanya menampilkan grafik tanpa data detail', 'is_correct' => false],
                        ],
                    ],
                ],
            ],
            'quiz_modul3_npwp' => [
                'title' => 'Quiz Modul 3 - NPWP',
                'description' => 'Quiz tentang Nomor Pokok Wajib Pajak (NPWP)',
                'time_limit_minutes' => 10,
                'questions' => [
                    [
                        'question' => 'NPWP digunakan untuk...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Administrasi perpajakan', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Mengurus SIM', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Pendaftaran sekolah', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Semua benar', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Syarat utama pembuatan NPWP pribadi untuk WNI adalah...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Kartu Keluarga', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'KTP', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Akta Lahir', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Ijazah', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'NPWP badan wajib dimiliki oleh...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Pegawai negeri', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Perusahaan atau organisasi', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Mahasiswa', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Anak di bawah umur', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Salah satu kewajiban pemilik NPWP adalah...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Membuat laporan ke RT', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Membayar zakat', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Melaporkan SPT tahunan', 'is_correct' => true],
                            ['label' => 'D', 'text' => 'Membayar retribusi parkir', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'NPWP pertama kali diterbitkan oleh lembaga...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Bank Indonesia', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Direktorat Jenderal Pajak', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Kementerian Keuangan Daerah', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Badan Pemeriksa Keuangan', 'is_correct' => false],
                        ],
                    ],
                ],
            ],
            'quiz_modul3_nib' => [
                'title' => 'Quiz Modul 3 - NIB',
                'description' => 'Quiz tentang Nomor Induk Berusaha (NIB)',
                'time_limit_minutes' => 10,
                'questions' => [
                    [
                        'question' => 'Apa yang dimaksud dengan NIB (Nomor Induk Berusaha)?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Nomor pajak usaha yang diberikan oleh Kementerian Keuangan', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Identitas resmi usaha yang diterbitkan melalui sistem OSS', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Nomor izin perdagangan dari Dinas Perdagangan', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Nomor registrasi koperasi di Kementerian Koperasi', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'NIB sering disebut sebagai "KTP Usaha" karena...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Memiliki masa berlaku seumur hidup', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Menjadi identitas resmi usaha dan dasar untuk izin lain', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Hanya digunakan untuk usaha besar', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Menjadi syarat untuk membayar pajak usaha', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Dokumen apa saja yang digantikan oleh NIB?',
                        'options' => [
                            ['label' => 'A', 'text' => 'TDP, API, dan Akses Kepabeanan', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'NPWP, SIUP, dan SITU', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Surat Izin Lokasi dan Surat Domisili', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'IMB dan izin lingkungan', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Manfaat utama memiliki NIB bagi pelaku usaha adalah...',
                        'options' => [
                            ['label' => 'A', 'text' => 'Membebaskan dari kewajiban pajak', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Memberikan akses ke permodalan, program pemerintah, dan legalitas usaha', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Menggantikan laporan keuangan tahunan', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Menjamin keuntungan usaha setiap bulan', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Bagaimana prosedur penerbitan NIB melalui OSS berbasis risiko?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Registrasi -> Verifikasi data -> Bayar retribusi -> Terbit NIB', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Registrasi -> Perjanjian usaha -> Tanda tangan pejabat -> Terbit NIB', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Registrasi -> Pengisian Data Usaha -> Penentuan KBLI -> Klasifikasi Risiko Usaha -> Terbit NIB', 'is_correct' => true],
                            ['label' => 'D', 'text' => 'Registrasi -> Mengajukan proposal usaha -> Menunggu persetujuan -> Terbit NIB', 'is_correct' => false],
                        ],
                    ],
                ],
            ],
            'quiz_modul4_buku' => [
                'title' => 'Quiz Modul 4 - Buku Digital',
                'description' => 'Quiz tentang Buku Digital (E-Book)',
                'time_limit_minutes' => 10,
                'questions' => [
                    [
                        'question' => 'Apa yang dimaksud dengan buku digital (e-book)?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Buku yang hanya bisa dibaca di perpustakaan', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Buku elektronik yang dapat dibaca melalui perangkat digital', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Buku cetak dengan kertas khusus', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Buku yang hanya berisi gambar', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Salah satu keunggulan buku digital dibandingkan buku cetak adalah?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Lebih berat untuk dibawa', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Tidak bisa disalin atau diunduh', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Hemat ruang penyimpanan dan mudah diakses', 'is_correct' => true],
                            ['label' => 'D', 'text' => 'Hanya bisa dibaca di komputer', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Fitur apa yang biasanya tersedia dalam buku digital?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Bookmark, pencarian cepat, dan highlight', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Halaman robek dan kertas kusut', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Hanya teks tanpa gambar', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Hanya bisa dibaca sekali', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Fungsi utama buku digital dalam pembelajaran adalah?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Menambah biaya pendidikan', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Menyediakan sumber belajar yang praktis dan interaktif', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Menggantikan guru sepenuhnya', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Mengurangi minat baca siswa', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Mengapa buku digital dianggap ramah lingkungan?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Karena hanya bisa dipakai di sekolah', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Karena mengurangi penggunaan kertas dan percetakan', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Karena tidak memerlukan internet', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Karena tidak bisa dihapus', 'is_correct' => false],
                        ],
                    ],
                ],
            ],
            'quiz_modul4_gbook' => [
                'title' => 'Quiz Modul 4 - G-Book',
                'description' => 'Quiz tentang platform GEMA Book (G-Book)',
                'time_limit_minutes' => 10,
                'questions' => [
                    [
                        'question' => 'Apa itu GEMA Book (G-Book.com)?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Platform belanja online', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Platform buku digital', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Media sosial', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Aplikasi game', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Fitur manakah yang berisi koleksi buku digital yang bisa diakses pengguna?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Home', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Perpustakaan', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Berita', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Contact', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Sebutkan salah satu event yang tersedia di G-Book!',
                        'options' => [
                            ['label' => 'A', 'text' => 'Lomba olahraga', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Web cloud event', 'is_correct' => true],
                            ['label' => 'C', 'text' => 'Pasar malam', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Festival kuliner', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Bagian mana di G-Book yang berfungsi untuk menampilkan berita atau informasi kegiatan?',
                        'options' => [
                            ['label' => 'A', 'text' => 'About', 'is_correct' => false],
                            ['label' => 'B', 'text' => 'Events', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Berita', 'is_correct' => true],
                            ['label' => 'D', 'text' => 'Perpustakaan', 'is_correct' => false],
                        ],
                    ],
                    [
                        'question' => 'Apa peran penting G-Book dalam literasi digital?',
                        'options' => [
                            ['label' => 'A', 'text' => 'Membantu pembaca menemukan buku baru', 'is_correct' => true],
                            ['label' => 'B', 'text' => 'Menyediakan game edukasi', 'is_correct' => false],
                            ['label' => 'C', 'text' => 'Menjual peralatan sekolah', 'is_correct' => false],
                            ['label' => 'D', 'text' => 'Menyediakan jasa kurir', 'is_correct' => false],
                        ],
                    ],
                ],
            ],
        ];

        $quizzes = [];

        foreach ($quizData as $key => $data) {
            $quiz = Quiz::create([
                'title' => $data['title'],
                'description' => $data['description'],
                'time_limit_minutes' => $data['time_limit_minutes'],
            ]);

            foreach ($data['questions'] as $qOrder => $qData) {
                $question = QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => $qData['question'],
                    'order' => $qOrder + 1,
                ]);

                foreach ($qData['options'] as $oOrder => $oData) {
                    QuizOption::create([
                        'quiz_question_id' => $question->id,
                        'label' => $oData['label'],
                        'text' => $oData['text'],
                        'is_correct' => $oData['is_correct'],
                        'order' => $oOrder + 1,
                    ]);
                }
            }

            $quizzes[$key] = $quiz;
            $this->info("   Quiz created: {$data['title']} (ID #{$quiz->id}, {$quiz->questions()->count()} questions)");
        }

        return $quizzes;
    }

    /**
     * Create all materials organized by section.
     */
    private function createMaterials(Course $course, array $videos, array $quizzes): void
    {
        $order = 0;
        $materials = [
            // Modul 1 - BMC
            ['name' => 'Materi BMC - Business Model Canvas', 'section' => 'Modul 1 - Business Model Canvas', 'type' => 'video', 'video_key' => 'modul1_materi'],
            ['name' => 'Praktikum BMC - Business Model Canvas', 'section' => 'Modul 1 - Business Model Canvas', 'type' => 'video', 'video_key' => 'modul1_praktikum'],
            ['name' => 'Quiz Modul 1 - BMC', 'section' => 'Modul 1 - Business Model Canvas', 'type' => 'quiz', 'quiz_key' => 'quiz_modul1'],

            // Modul 2 - OMZETKU
            ['name' => 'Materi Aplikasi OMZETKU & QRIS', 'section' => 'Modul 2 - Aplikasi OMZETKU & QRIS', 'type' => 'video', 'video_key' => 'modul2_materi'],
            ['name' => 'Praktik Aplikasi OMZETKU', 'section' => 'Modul 2 - Aplikasi OMZETKU & QRIS', 'type' => 'video', 'video_key' => 'modul2_praktikum'],
            ['name' => 'Quiz Modul 2 - OMZETKU', 'section' => 'Modul 2 - Aplikasi OMZETKU & QRIS', 'type' => 'quiz', 'quiz_key' => 'quiz_modul2'],

            // Modul 3 - NPWP & NIB
            ['name' => 'Materi NPWP - Nomor Pokok Wajib Pajak', 'section' => 'Modul 3 - NPWP & NIB', 'type' => 'video', 'video_key' => 'modul3_npwp_materi'],
            ['name' => 'Praktikum NPWP', 'section' => 'Modul 3 - NPWP & NIB', 'type' => 'video', 'video_key' => 'modul3_npwp_praktikum'],
            ['name' => 'Quiz Modul 3 - NPWP', 'section' => 'Modul 3 - NPWP & NIB', 'type' => 'quiz', 'quiz_key' => 'quiz_modul3_npwp'],
            ['name' => 'Materi NIB - Nomor Induk Berusaha', 'section' => 'Modul 3 - NPWP & NIB', 'type' => 'video', 'video_key' => 'modul3_nib_materi'],
            ['name' => 'Praktikum NIB', 'section' => 'Modul 3 - NPWP & NIB', 'type' => 'video', 'video_key' => 'modul3_nib_praktikum'],
            ['name' => 'Quiz Modul 3 - NIB', 'section' => 'Modul 3 - NPWP & NIB', 'type' => 'quiz', 'quiz_key' => 'quiz_modul3_nib'],

            // Modul 4 - Buku Digital & G-Book
            ['name' => 'Materi Buku Digital', 'section' => 'Modul 4 - Buku Digital & G-Book', 'type' => 'video', 'video_key' => 'modul4_buku_materi'],
            ['name' => 'Praktikum Buku Digital', 'section' => 'Modul 4 - Buku Digital & G-Book', 'type' => 'video', 'video_key' => 'modul4_buku_praktikum'],
            ['name' => 'Quiz Modul 4 - Buku Digital', 'section' => 'Modul 4 - Buku Digital & G-Book', 'type' => 'quiz', 'quiz_key' => 'quiz_modul4_buku'],
            ['name' => 'Materi Pemasaran G-Book', 'section' => 'Modul 4 - Buku Digital & G-Book', 'type' => 'video', 'video_key' => 'modul4_gbook_materi'],
            ['name' => 'Quiz Modul 4 - G-Book', 'section' => 'Modul 4 - Buku Digital & G-Book', 'type' => 'quiz', 'quiz_key' => 'quiz_modul4_gbook'],
        ];

        foreach ($materials as $mat) {
            $order++;
            $data = [
                'name' => $mat['name'],
                'section' => $mat['section'],
                'type' => $mat['type'],
                'course_id' => $course->id,
                'order' => $order,
                'video_id' => null,
                'quiz_id' => null,
            ];

            if ($mat['type'] === 'video' && isset($mat['video_key'], $videos[$mat['video_key']])) {
                $data['video_id'] = $videos[$mat['video_key']]->id;
            }
            if ($mat['type'] === 'quiz' && isset($mat['quiz_key'], $quizzes[$mat['quiz_key']])) {
                $data['quiz_id'] = $quizzes[$mat['quiz_key']]->id;
            }

            Material::create($data);
        }

        $this->info("   {$order} materials created across 4 sections");
    }

    /**
     * Copy teaching materials (PDF/DOCX) to storage and attach to videos.
     */
    private function createTeachingMaterials(string $source, array $videos): void
    {
        $tmFiles = [
            'modul1_materi' => [
                ['file' => 'Modul 1/01 Pengenalan Business Model Canvas (BMC).docx', 'name' => 'Pengenalan Business Model Canvas (BMC)'],
                ['file' => 'Modul 1/Tujuan Pembelajaran - Business Model Canvas (BMC).docx', 'name' => 'Tujuan Pembelajaran BMC'],
                ['file' => 'Modul 1/BMC Business Model Canvas.pdf', 'name' => 'BMC Business Model Canvas (PDF)'],
                ['file' => 'Modul 1/Mind Mapping BMC.png', 'name' => 'Mind Mapping BMC'],
                ['file' => 'Modul 1/Additional Resources Lesson.pdf', 'name' => 'Additional Resources'],
                ['file' => 'Introduction/Mind Map Technopreneur Course X ICE Institute.pdf', 'name' => 'Mind Map Technopreneur Course'],
                ['file' => 'Introduction/Pengantar Mata Kuliah.docx', 'name' => 'Pengantar Mata Kuliah'],
                ['file' => 'Introduction/Capaian Mata Kuliah.docx', 'name' => 'Capaian Mata Kuliah'],
                ['file' => 'Introduction/Rencana Mata Kuliah.docx', 'name' => 'Rencana Mata Kuliah'],
                ['file' => 'Introduction/Dosen Pengajar.docx', 'name' => 'Dosen Pengajar'],
                ['file' => 'Introduction/Referensi.docx', 'name' => 'Referensi'],
                ['file' => 'Introduction/Informasi Kontak.docx', 'name' => 'Informasi Kontak'],
            ],
            'modul2_materi' => [
                ['file' => 'Modul 2/Tujuan Pembelajaran - Aplikasi OMZETKU dan QRIS.docx', 'name' => 'Tujuan Pembelajaran OMZETKU & QRIS'],
                ['file' => 'Modul 2/Pengenalan Aplikasi Omsetku.docx', 'name' => 'Pengenalan Aplikasi OMZETKU'],
                ['file' => 'Modul 2/Aplikasi OMZETKU.pdf', 'name' => 'Materi Aplikasi OMZETKU (PDF)'],
                ['file' => 'Modul 2/Mind Mapping Aplikasi OMZETKU.pdf', 'name' => 'Mind Mapping OMZETKU'],
            ],
            'modul3_npwp_materi' => [
                ['file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Pengenalan Nomor Pokok Wajib Pajak (NPWP).pdf', 'name' => 'Pengenalan NPWP'],
                ['file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Tujuan Pembelajaran Nomor Pokok Wajib Pajak (NPWP) .pdf', 'name' => 'Tujuan Pembelajaran NPWP'],
                ['file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Praktik Pembuatan Nomor Pokok Wajib Pajak (NPWP) .pdf', 'name' => 'Praktik Pembuatan NPWP'],
                ['file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /Mind Mapping NPWP.png', 'name' => 'Mind Mapping NPWP'],
                ['file' => 'Modul 3/Nomor Pokok Wajib Pajak (NPWP) /adminjurnal,+06+Oyok+Abuyamin.pdf', 'name' => 'Jurnal Referensi NPWP'],
            ],
            'modul3_nib_materi' => [
                ['file' => 'Modul 3/NIB (Nomor Induk Berwirausaha)/Pengenalan Nomor Induk Berusaha (NIB).docx', 'name' => 'Pengenalan NIB'],
                ['file' => 'Modul 3/NIB (Nomor Induk Berwirausaha)/PPT_Materi_NIB (Nomor Induk Berusaha).pdf', 'name' => 'PPT Materi NIB'],
                ['file' => 'Modul 3/NIB (Nomor Induk Berwirausaha)/ambrosleonangungedu,+14.+Ika+Wulandari+(386-394).pdf', 'name' => 'Jurnal Referensi NIB'],
            ],
            'modul4_buku_materi' => [
                ['file' => 'Modul 4/Buku Digital/Pengenalan Buku Digital.pdf', 'name' => 'Pengenalan Buku Digital'],
                ['file' => 'Modul 4/Buku Digital/Tujuan Pembelajaran Buku Digital.pdf', 'name' => 'Tujuan Pembelajaran Buku Digital'],
                ['file' => 'Modul 4/Buku Digital/Mind Mapping Buku Digital.png', 'name' => 'Mind Mapping Buku Digital'],
                ['file' => 'Modul 4/Buku Digital/429-905-1-SM.pdf', 'name' => 'Jurnal Referensi Buku Digital'],
            ],
            'modul4_gbook_materi' => [
                ['file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Pengenalan G-Book.pdf', 'name' => 'Pengenalan G-Book'],
                ['file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Tujuan Pembelajaran G-BOOK.pdf', 'name' => 'Tujuan Pembelajaran G-Book'],
                ['file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Mind Mapping G-Book.png', 'name' => 'Mind Mapping G-Book'],
                ['file' => 'Modul 4/Praktik Pemasaran di Aplikasi G-Book/Materi_GEMA BOOK.pdf', 'name' => 'Materi GEMA BOOK (PDF)'],
            ],
        ];

        $count = 0;

        foreach ($tmFiles as $videoKey => $files) {
            if (!isset($videos[$videoKey])) {
                $this->warn("   Skip teaching materials for {$videoKey} (video not found)");
                continue;
            }

            $videoId = $videos[$videoKey]->id;

            foreach ($files as $tmInfo) {
                $filePath = "{$source}/{$tmInfo['file']}";

                if (!file_exists($filePath)) {
                    $this->warn("   File not found: {$tmInfo['file']}");
                    continue;
                }

                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                $storageName = 'teaching_materials/' . uniqid('tm_') . '.' . $ext;
                Storage::disk('public')->put($storageName, file_get_contents($filePath));

                TeachingMaterial::create([
                    'video_id' => $videoId,
                    'name' => $tmInfo['name'],
                    'type' => 'file',
                    'file' => $storageName,
                ]);

                $count++;
            }
        }

        $this->info("   {$count} teaching materials uploaded");
    }
}
