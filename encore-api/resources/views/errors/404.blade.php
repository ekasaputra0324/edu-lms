<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan - EduGaeni</title>
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00BECF;
            --primary-dark: #00a8b8;
            --primary-text: #008a96;
            --primary-light: #e0f7fa;
            --primary-lighter: #f0fbfc;
            --primary-alpha: rgba(0, 190, 207, 0.12);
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
        *:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

        @include('partials.navbar-css')

        /* 404 CONTENT */
        .error-section { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 120px 24px 80px; background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--white) 100%); }
        .error-content { text-align: center; max-width: 520px; }
        .error-code { font-size: 120px; font-weight: 900; color: var(--primary); line-height: 1; letter-spacing: -4px; margin-bottom: 8px; }
        .error-icon { margin-bottom: 24px; }
        .error-icon svg { width: 80px; height: 80px; color: var(--primary); opacity: 0.6; }
        .error-title { font-size: 28px; font-weight: 700; color: var(--dark); margin-bottom: 12px; }
        .error-desc { font-size: 16px; color: var(--gray-500); margin-bottom: 32px; line-height: 1.7; }
        .error-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .btn-outline { background: transparent; color: var(--gray-700); border: 1px solid var(--gray-200); }
        .btn-outline:hover { border-color: var(--primary); color: var(--primary-text); }

        /* FOOTER */
        .footer { background: var(--gray-100); padding: 24px 0; border-top: 1px solid var(--gray-200); }
        .footer-bottom { text-align: center; font-size: 13px; color: var(--gray-400); }

        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .error-code { font-size: 80px; }
            .error-title { font-size: 22px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    @include('partials.navbar')

    <!-- 404 CONTENT -->
    <section class="error-section">
        <div class="error-content">
            <div class="error-code">404</div>
            <div class="error-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>
            <h1 class="error-title">Halaman Tidak Ditemukan</h1>
            <p class="error-desc">Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan. Silakan kembali ke beranda atau gunakan menu navigasi di atas.</p>
            <div class="error-actions">
                <a href="/" class="btn btn-primary">
                    <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Kembali ke Beranda
                </a>
                <a href="/courses" class="btn btn-outline">Jelajahi Kursus</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>
