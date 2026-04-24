<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - EduGaeni</title>
    <meta name="description" content="Syarat dan Ketentuan penggunaan platform EduGaeni.">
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
        <h1>Syarat & Ketentuan</h1>
        <p>Terakhir diperbarui: {{ date('d F Y') }}</p>
    </div>
</section>

<!-- CONTENT -->
<section class="legal-content">
    <div class="container">
        <h2>1. Ketentuan Umum</h2>
        <p>Selamat datang di EduGaeni. Dengan mengakses dan menggunakan platform kami, Anda menyetujui untuk terikat dengan syarat dan ketentuan berikut. Jika Anda tidak menyetujui ketentuan ini, mohon untuk tidak menggunakan layanan kami.</p>
        <p>EduGaeni adalah platform kursus online yang menyediakan berbagai materi pembelajaran dalam bidang kreatif dan pengembangan keterampilan. Platform ini dikelola dan dioperasikan oleh tim EduGaeni.</p>

        <h2>2. Akun Pengguna & Keamanan</h2>
        <p>Untuk mengakses layanan penuh EduGaeni, Anda perlu membuat akun dengan informasi yang akurat dan lengkap. Anda bertanggung jawab untuk:</p>
        <ul>
            <li>Menjaga kerahasiaan kata sandi dan informasi akun Anda.</li>
            <li>Semua aktivitas yang terjadi di bawah akun Anda.</li>
            <li>Memberitahu kami segera jika terjadi penggunaan tidak sah atas akun Anda.</li>
        </ul>
        <p>Kami berhak menangguhkan atau menutup akun yang melanggar ketentuan ini tanpa pemberitahuan sebelumnya.</p>

        <h2>3. Pembelian Kursus & Pembayaran</h2>
        <p>Dengan membeli kursus di EduGaeni, Anda menyetujui ketentuan berikut:</p>
        <ul>
            <li>Harga kursus ditampilkan dalam mata uang Rupiah (IDR) dan sudah termasuk pajak yang berlaku.</li>
            <li>Pembayaran dilakukan melalui metode pembayaran yang tersedia di platform.</li>
            <li>Akses kursus diberikan setelah pembayaran berhasil dikonfirmasi.</li>
            <li>Pembelian kursus bersifat final dan tidak dapat dikembalikan, kecuali dalam kondisi tertentu yang diatur oleh kebijakan pengembalian kami.</li>
        </ul>
        <p>Voucher dan kode promo hanya berlaku sesuai dengan syarat yang tertera dan tidak dapat digabungkan kecuali dinyatakan lain.</p>

        <h2>4. Hak Kekayaan Intelektual</h2>
        <p>Seluruh konten yang tersedia di platform EduGaeni, termasuk namun tidak terbatas pada video, materi pembelajaran, teks, grafik, logo, dan perangkat lunak, dilindungi oleh hak cipta dan hak kekayaan intelektual lainnya.</p>
        <ul>
            <li>Anda diberikan lisensi terbatas untuk mengakses dan menggunakan konten kursus yang telah Anda beli untuk keperluan pembelajaran pribadi.</li>
            <li>Anda dilarang menyalin, mendistribusikan, menjual kembali, atau membagikan konten kursus kepada pihak lain tanpa izin tertulis.</li>
            <li>Pelanggaran terhadap hak kekayaan intelektual dapat mengakibatkan penutupan akun dan tuntutan hukum.</li>
        </ul>

        <h2>5. Sertifikat</h2>
        <p>EduGaeni menerbitkan sertifikat penyelesaian kursus bagi pengguna yang telah memenuhi seluruh persyaratan yang ditetapkan, termasuk menyelesaikan seluruh materi dan kuis yang tersedia.</p>
        <ul>
            <li>Sertifikat bersifat digital dan dapat diunduh melalui platform.</li>
            <li>Sertifikat dikeluarkan atas nama pengguna yang terdaftar dan tidak dapat dipindahtangankan.</li>
            <li>EduGaeni berhak mencabut sertifikat jika ditemukan adanya kecurangan dalam proses penyelesaian kursus.</li>
        </ul>

        <h2>6. Pembatasan Tanggung Jawab</h2>
        <p>EduGaeni menyediakan layanan "sebagaimana adanya" dan tidak memberikan jaminan bahwa:</p>
        <ul>
            <li>Layanan akan selalu tersedia tanpa gangguan atau bebas dari kesalahan.</li>
            <li>Konten kursus selalu akurat, lengkap, atau terkini.</li>
            <li>Hasil pembelajaran tertentu akan tercapai melalui penggunaan platform.</li>
        </ul>
        <p>EduGaeni tidak bertanggung jawab atas kerugian langsung, tidak langsung, insidental, atau konsekuensial yang timbul dari penggunaan atau ketidakmampuan menggunakan layanan kami.</p>

        <h2>7. Perubahan Ketentuan</h2>
        <p>EduGaeni berhak mengubah syarat dan ketentuan ini sewaktu-waktu. Perubahan akan berlaku efektif segera setelah dipublikasikan di halaman ini. Kami akan memberitahukan perubahan material melalui email atau notifikasi di platform.</p>
        <p>Dengan terus menggunakan layanan setelah perubahan dipublikasikan, Anda dianggap menyetujui ketentuan yang telah diperbarui.</p>

        <h2>8. Hukum yang Berlaku</h2>
        <p>Syarat dan ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum yang berlaku di Republik Indonesia. Setiap sengketa yang timbul akan diselesaikan melalui musyawarah mufakat terlebih dahulu sebelum ditempuh jalur hukum.</p>

        <h2>9. Hubungi Kami</h2>
        <p>Jika Anda memiliki pertanyaan mengenai syarat dan ketentuan ini, silakan hubungi kami melalui email di <strong>support@edugaeni.com</strong>.</p>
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
