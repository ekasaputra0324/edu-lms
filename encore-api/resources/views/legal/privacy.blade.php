<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi - EduGaeni</title>
    <meta name="description" content="Kebijakan Privasi platform EduGaeni.">
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00BECF;
            --primary-dark: #00a8b8;
            --primary-text: #008a96;
            --primary-light: #e0f7fa;
            --primary-lighter: #f0fbfc;
            --dark: #1a1a2e;
            --gray-700: #374151;
            --gray-500: #6b7280;
            --gray-400: #9ca3af;
            --gray-200: #e5e7eb;
            --gray-100: #f3f4f6;
            --white: #ffffff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--white); }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        @include('partials.navbar-css')

        /* CONTENT */
        .legal-hero {
            padding: 120px 0 40px;
            background: var(--primary-lighter);
            border-bottom: 1px solid var(--gray-200);
        }
        .legal-hero h1 { font-size: 36px; font-weight: 900; color: var(--dark); margin-bottom: 8px; }
        .legal-hero p { font-size: 15px; color: var(--gray-500); }
        .legal-content { padding: 48px 0 80px; }
        .legal-content .container { max-width: 800px; }
        .legal-content h2 { font-size: 22px; font-weight: 700; color: var(--dark); margin: 40px 0 16px; }
        .legal-content h2:first-child { margin-top: 0; }
        .legal-content p { margin-bottom: 16px; color: var(--gray-700); font-size: 15px; line-height: 1.8; }
        .legal-content ul, .legal-content ol { margin: 0 0 16px 24px; }
        .legal-content li { margin-bottom: 8px; font-size: 15px; line-height: 1.8; color: var(--gray-700); }

        /* FOOTER */
        .footer { background: var(--gray-100); padding: 60px 0 24px; border-top: 1px solid var(--gray-200); }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .footer-brand img { height: 36px; margin-bottom: 12px; }
        .footer-brand .tagline { font-size: 14px; font-weight: 600; color: var(--dark); margin-bottom: 8px; }
        .footer-brand p { font-size: 13px; color: var(--gray-500); line-height: 1.6; max-width: 280px; }
        .footer-col h3 { font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom: 16px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 8px; }
        .footer-col ul li a { font-size: 13px; color: var(--gray-500); text-decoration: none; transition: color 0.2s; }
        .footer-col ul li a:hover { color: var(--primary); }
        .footer-bottom { border-top: 1px solid var(--gray-200); padding-top: 20px; text-align: center; font-size: 13px; color: var(--gray-400); }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .legal-hero h1 { font-size: 28px; }
        }
        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

@include('partials.navbar')

<!-- HERO -->
<section class="legal-hero">
    <div class="container">
        <h1>Kebijakan Privasi</h1>
        <p>Terakhir diperbarui: {{ date('d F Y') }}</p>
    </div>
</section>

<!-- CONTENT -->
<section class="legal-content">
    <div class="container">
        <h2>1. Pendahuluan</h2>
        <p>EduGaeni berkomitmen untuk melindungi privasi pengguna. Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi pribadi Anda saat menggunakan platform kami.</p>

        <h2>2. Data yang Kami Kumpulkan</h2>
        <p>Kami mengumpulkan beberapa jenis informasi untuk menyediakan dan meningkatkan layanan kami:</p>
        <ul>
            <li><strong>Informasi Akun:</strong> Nama lengkap, alamat email, nomor telepon, dan kata sandi saat Anda mendaftar.</li>
            <li><strong>Informasi Profil:</strong> Foto profil, tanggal lahir, dan informasi tambahan yang Anda berikan.</li>
            <li><strong>Data Transaksi:</strong> Riwayat pembelian kursus, metode pembayaran, dan informasi tagihan.</li>
            <li><strong>Data Penggunaan:</strong> Progres kursus, hasil kuis, waktu akses, dan interaksi dengan platform.</li>
            <li><strong>Data Teknis:</strong> Alamat IP, jenis perangkat, sistem operasi, dan jenis browser yang digunakan.</li>
        </ul>

        <h2>3. Penggunaan Data</h2>
        <p>Informasi yang kami kumpulkan digunakan untuk:</p>
        <ul>
            <li>Menyediakan, mengoperasikan, dan memelihara layanan platform.</li>
            <li>Memproses transaksi dan mengirimkan konfirmasi pembelian.</li>
            <li>Mengirimkan notifikasi terkait kursus, progres belajar, dan pembaruan platform.</li>
            <li>Menerbitkan sertifikat penyelesaian kursus.</li>
            <li>Meningkatkan dan mempersonalisasi pengalaman pengguna.</li>
            <li>Mendeteksi dan mencegah aktivitas penipuan atau penyalahgunaan.</li>
            <li>Memenuhi kewajiban hukum yang berlaku.</li>
        </ul>

        <h2>4. Penyimpanan & Keamanan Data</h2>
        <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasi yang sesuai untuk melindungi data pribadi Anda, termasuk:</p>
        <ul>
            <li>Enkripsi data saat transit menggunakan protokol HTTPS/TLS.</li>
            <li>Penyimpanan kata sandi dalam bentuk hash yang aman.</li>
            <li>Pembatasan akses data hanya kepada personel yang berwenang.</li>
            <li>Audit keamanan berkala terhadap sistem kami.</li>
        </ul>
        <p>Data Anda disimpan selama akun Anda aktif atau selama diperlukan untuk menyediakan layanan. Setelah penghapusan akun, data akan dihapus dalam jangka waktu yang wajar, kecuali jika penyimpanan diperlukan oleh hukum.</p>

        <h2>5. Hak Pengguna atas Data</h2>
        <p>Anda memiliki hak berikut terkait data pribadi Anda:</p>
        <ul>
            <li><strong>Hak Akses:</strong> Anda dapat meminta salinan data pribadi yang kami simpan tentang Anda.</li>
            <li><strong>Hak Koreksi:</strong> Anda dapat memperbarui atau memperbaiki informasi yang tidak akurat melalui halaman profil.</li>
            <li><strong>Hak Penghapusan:</strong> Anda dapat meminta penghapusan data pribadi Anda dengan menghubungi kami.</li>
            <li><strong>Hak Pembatasan:</strong> Anda dapat meminta kami membatasi pemrosesan data Anda dalam kondisi tertentu.</li>
            <li><strong>Hak Portabilitas:</strong> Anda dapat meminta data Anda dalam format yang terstruktur dan dapat dibaca mesin.</li>
        </ul>

        <h2>6. Cookie & Teknologi Pelacakan</h2>
        <p>Kami menggunakan cookie dan teknologi serupa untuk meningkatkan pengalaman Anda di platform. Untuk informasi lebih lengkap, silakan baca <a href="/cookies" style="color: var(--primary-text); text-decoration: underline;">Kebijakan Cookie</a> kami.</p>

        <h2>7. Berbagi Data dengan Pihak Ketiga</h2>
        <p>Kami tidak menjual data pribadi Anda kepada pihak ketiga. Namun, kami dapat membagikan data Anda dalam situasi berikut:</p>
        <ul>
            <li><strong>Penyedia Layanan:</strong> Kami bekerja sama dengan pihak ketiga untuk pemrosesan pembayaran, hosting, dan analitik.</li>
            <li><strong>Kewajiban Hukum:</strong> Jika diwajibkan oleh hukum atau proses hukum yang berlaku.</li>
            <li><strong>Perlindungan Hak:</strong> Untuk melindungi hak, properti, atau keselamatan EduGaeni dan penggunanya.</li>
        </ul>

        <h2>8. Perubahan Kebijakan</h2>
        <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Perubahan material akan diberitahukan melalui email atau notifikasi di platform. Kami menyarankan Anda untuk meninjau halaman ini secara berkala.</p>

        <h2>9. Hubungi Kami</h2>
        <p>Jika Anda memiliki pertanyaan atau permintaan terkait data pribadi Anda, silakan hubungi kami di <strong>support@edugaeni.com</strong>.</p>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni">
                <div class="tagline">Educate to Elevate</div>
                <p>Akses kursus berkualitas, pantau progres, dan raih sertifikat &mdash; semua dalam satu aplikasi yang dirancang untukmu.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/courses">Kursus</a></li>
                    <li><a href="/news-events">Berita & Event</a></li>
                    <li><a href="/#mobile-app">Download</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Resources</h3>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="/membership">Membership</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Community</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Social Media</h3>
                <ul>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">LinkedIn</a></li>
                    <li><a href="#">Twitter / X</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Legal</h3>
                <ul>
                    <li><a href="/terms">Terms & Conditions</a></li>
                    <li><a href="/privacy">Privacy Policy</a></li>
                    <li><a href="/cookies">Cookie Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.
        </div>
    </div>
</footer>

@include('partials.navbar-js')
@include('partials.cookie-consent')
</body>
</html>
