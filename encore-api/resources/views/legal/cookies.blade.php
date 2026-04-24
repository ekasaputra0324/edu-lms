<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Cookie - EduGaeni</title>
    <meta name="description" content="Kebijakan Cookie platform EduGaeni.">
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
        .legal-content h3 { font-size: 17px; font-weight: 600; color: var(--dark); margin: 24px 0 12px; }
        .legal-content p { margin-bottom: 16px; color: var(--gray-700); font-size: 15px; line-height: 1.8; }
        .legal-content ul, .legal-content ol { margin: 0 0 16px 24px; }
        .legal-content li { margin-bottom: 8px; font-size: 15px; line-height: 1.8; color: var(--gray-700); }
        .cookie-table { width: 100%; border-collapse: collapse; margin: 16px 0 24px; font-size: 14px; }
        .cookie-table th, .cookie-table td { padding: 12px 16px; text-align: left; border: 1px solid var(--gray-200); }
        .cookie-table th { background: var(--gray-100); font-weight: 600; color: var(--dark); }
        .cookie-table td { color: var(--gray-700); }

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
            .cookie-table { font-size: 13px; }
            .cookie-table th, .cookie-table td { padding: 8px 10px; }
        }
        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
            .cookie-table { display: block; overflow-x: auto; }
        }
    </style>
</head>
<body>

@include('partials.navbar')

<!-- HERO -->
<section class="legal-hero">
    <div class="container">
        <h1>Kebijakan Cookie</h1>
        <p>Terakhir diperbarui: {{ date('d F Y') }}</p>
    </div>
</section>

<!-- CONTENT -->
<section class="legal-content">
    <div class="container">
        <h2>1. Apa Itu Cookie?</h2>
        <p>Cookie adalah file teks kecil yang disimpan di perangkat Anda (komputer, tablet, atau ponsel) saat Anda mengunjungi sebuah situs web. Cookie memungkinkan situs web mengenali perangkat Anda dan menyimpan informasi tentang preferensi atau aktivitas Anda.</p>
        <p>Cookie bersifat aman dan tidak dapat digunakan untuk menjalankan program atau mengirimkan virus ke perangkat Anda.</p>

        <h2>2. Jenis Cookie yang Kami Gunakan</h2>
        <p>EduGaeni menggunakan beberapa jenis cookie untuk berbagai tujuan:</p>

        <table class="cookie-table">
            <thead>
                <tr>
                    <th>Jenis Cookie</th>
                    <th>Tujuan</th>
                    <th>Durasi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Cookie Esensial</strong></td>
                    <td>Diperlukan agar situs web berfungsi dengan baik. Termasuk cookie untuk autentikasi, keamanan sesi, dan pencegahan penipuan.</td>
                    <td>Sesi / 1 tahun</td>
                </tr>
                <tr>
                    <td><strong>Cookie Analitik</strong></td>
                    <td>Membantu kami memahami bagaimana pengunjung menggunakan situs web, halaman mana yang paling sering dikunjungi, dan mengidentifikasi masalah teknis.</td>
                    <td>Hingga 2 tahun</td>
                </tr>
                <tr>
                    <td><strong>Cookie Preferensi</strong></td>
                    <td>Menyimpan preferensi Anda seperti bahasa, wilayah, dan pengaturan tampilan untuk memberikan pengalaman yang lebih personal.</td>
                    <td>1 tahun</td>
                </tr>
            </tbody>
        </table>

        <h3>Cookie Esensial</h3>
        <p>Cookie ini mutlak diperlukan untuk pengoperasian platform EduGaeni. Tanpa cookie ini, layanan seperti login, pemrosesan pembayaran, dan keamanan akun tidak dapat berfungsi. Cookie esensial tidak dapat dinonaktifkan.</p>

        <h3>Cookie Analitik</h3>
        <p>Kami menggunakan cookie analitik untuk mengumpulkan informasi anonim tentang cara pengunjung menggunakan platform kami. Data ini membantu kami meningkatkan performa situs, mengoptimalkan konten, dan memahami kebutuhan pengguna dengan lebih baik.</p>

        <h3>Cookie Preferensi</h3>
        <p>Cookie preferensi memungkinkan platform mengingat pilihan yang Anda buat, seperti pengaturan bahasa atau tampilan. Cookie ini meningkatkan pengalaman pengguna dengan menyediakan fitur yang lebih personal dan relevan.</p>

        <h2>3. Cara Mengelola Cookie</h2>
        <p>Anda dapat mengontrol dan mengelola cookie melalui pengaturan browser Anda. Setiap browser menyediakan cara berbeda untuk mengelola cookie:</p>
        <ul>
            <li><strong>Google Chrome:</strong> Pengaturan &gt; Privasi dan keamanan &gt; Cookie dan data situs lainnya</li>
            <li><strong>Mozilla Firefox:</strong> Pengaturan &gt; Privasi &amp; Keamanan &gt; Cookie dan Data Situs</li>
            <li><strong>Safari:</strong> Preferensi &gt; Privasi &gt; Kelola Data Situs Web</li>
            <li><strong>Microsoft Edge:</strong> Pengaturan &gt; Cookie dan izin situs &gt; Cookie dan data situs</li>
        </ul>
        <p>Perlu diketahui bahwa memblokir atau menghapus cookie tertentu dapat memengaruhi fungsionalitas platform. Cookie esensial diperlukan agar Anda dapat menggunakan fitur utama seperti login dan pembayaran.</p>

        <h2>4. Cookie Pihak Ketiga</h2>
        <p>Beberapa cookie di platform kami ditetapkan oleh layanan pihak ketiga yang kami gunakan:</p>
        <ul>
            <li><strong>Google Analytics:</strong> Untuk analisis penggunaan situs web dan pelaporan statistik.</li>
            <li><strong>Midtrans/Payment Gateway:</strong> Untuk memproses pembayaran secara aman.</li>
            <li><strong>Firebase:</strong> Untuk layanan notifikasi push dan analitik aplikasi mobile.</li>
        </ul>
        <p>Pihak ketiga ini memiliki kebijakan privasi dan cookie mereka sendiri. Kami menyarankan Anda untuk meninjau kebijakan mereka untuk memahami bagaimana mereka menggunakan data Anda.</p>

        <h2>5. Pembaruan Kebijakan Cookie</h2>
        <p>Kami dapat memperbarui Kebijakan Cookie ini dari waktu ke waktu untuk mencerminkan perubahan dalam penggunaan cookie kami atau untuk alasan operasional, hukum, atau regulasi lainnya. Kami menyarankan Anda untuk meninjau halaman ini secara berkala.</p>

        <h2>6. Hubungi Kami</h2>
        <p>Jika Anda memiliki pertanyaan tentang penggunaan cookie di EduGaeni, silakan hubungi kami di <strong>support@edugaeni.com</strong>.</p>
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
