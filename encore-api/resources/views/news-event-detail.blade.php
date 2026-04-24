<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $newsEvent->title }} - EduGaeni</title>
    <meta name="description" content="{{ Str::limit(strip_tags($newsEvent->description), 160) }}">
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

        /* ARTICLE */
        .article-header { padding: 100px 0 0; background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--white) 100%); }
        .article-header-inner { padding: 40px 0 32px; max-width: 800px; }
        .article-breadcrumb { display: flex; align-items: center; gap: 8px; margin-bottom: 20px; font-size: 13px; }
        .article-breadcrumb a { color: var(--primary-text); text-decoration: none; }
        .article-breadcrumb a:hover { text-decoration: underline; }
        .article-breadcrumb span { color: var(--gray-400); }
        .article-meta { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
        .badge-event { display: inline-block; padding: 5px 14px; border-radius: 99px; font-size: 12px; font-weight: 600; background: #FEF3C7; color: #D97706; }
        .badge-news { display: inline-block; padding: 5px 14px; border-radius: 99px; font-size: 12px; font-weight: 600; background: #DBEAFE; color: #2563EB; }
        .article-date { font-size: 13px; color: var(--gray-400); }
        .article-title { font-size: 36px; font-weight: 800; color: var(--dark); line-height: 1.25; letter-spacing: -0.5px; }

        .article-content { padding: 40px 0 60px; }
        .article-content .content-wrap { max-width: 800px; }
        .article-thumb { width: 100%; max-height: 460px; border-radius: 16px; overflow: hidden; margin-bottom: 32px; background: var(--gray-100); }
        .article-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .article-body { font-size: 16px; color: var(--gray-700); line-height: 1.8; }
        .article-body p { margin-bottom: 16px; }
        .article-body h2, .article-body h3 { color: var(--dark); margin: 24px 0 12px; font-weight: 700; }
        .article-body img { max-width: 100%; height: auto; border-radius: 12px; margin: 16px 0; }
        .article-body a { color: var(--primary-text); text-decoration: underline; }

        .article-file { display: flex; align-items: center; gap: 12px; margin-top: 24px; padding: 16px 20px; background: var(--gray-100); border-radius: 12px; }
        .article-file-icon { width: 40px; height: 40px; background: var(--primary-alpha); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .article-file-info { flex: 1; }
        .article-file-info strong { font-size: 14px; color: var(--dark); display: block; margin-bottom: 2px; }
        .article-file-info span { font-size: 12px; color: var(--gray-400); }
        .article-file a { font-size: 13px; font-weight: 600; color: var(--primary-text); text-decoration: none; }
        .article-file a:hover { text-decoration: underline; }

        .article-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 24px; padding: 12px 24px; background: var(--primary); color: var(--white); border-radius: 50px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.2s; }
        .article-link:hover { background: var(--primary-dark); transform: translateY(-1px); }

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

        @media (max-width: 1024px) {
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .article-title { font-size: 28px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    @include('partials.navbar', ['active' => 'berita'])

    <!-- ARTICLE HEADER -->
    <section class="article-header">
        <div class="container">
            <div class="article-header-inner">
                <div class="article-breadcrumb">
                    <a href="/">Home</a>
                    <span>/</span>
                    <a href="{{ route('news-events') }}">Berita & Event</a>
                    <span>/</span>
                    <span style="color: var(--gray-700);">{{ Str::limit($newsEvent->title, 40) }}</span>
                </div>
                <div class="article-meta">
                    @if($newsEvent->category === 'event')
                        <span class="badge-event">Event</span>
                    @else
                        <span class="badge-news">News</span>
                    @endif
                    @if($newsEvent->event_date)
                        <span class="article-date">{{ $newsEvent->event_date->format('d F Y') }}</span>
                    @endif
                    <span class="article-date">Diposting {{ $newsEvent->created_at->format('d F Y') }}</span>
                </div>
                <h1 class="article-title">{{ $newsEvent->title }}</h1>
            </div>
        </div>
    </section>

    <!-- ARTICLE CONTENT -->
    <section class="article-content">
        <div class="container">
            <div class="content-wrap">
                {{-- Thumbnail --}}
                @if($newsEvent->thumbnail)
                <div class="article-thumb">
                    <img src="{{ $newsEvent->thumbnail }}" alt="{{ $newsEvent->title }}">
                </div>
                @endif

                {{-- Body --}}
                <div class="article-body">
                    {!! $newsEvent->description !!}
                </div>

                {{-- File attachment --}}
                @if($newsEvent->file)
                <div class="article-file">
                    <div class="article-file-icon">
                        <svg style="width:20px;height:20px;color:var(--primary-text);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                        </svg>
                    </div>
                    <div class="article-file-info">
                        <strong>{{ $newsEvent->file_name ?? 'Lampiran' }}</strong>
                        <span>File terlampir</span>
                    </div>
                    <a href="{{ $newsEvent->file }}" target="_blank" rel="noopener">Download</a>
                </div>
                @endif

                {{-- External link --}}
                @if($newsEvent->link)
                <a href="{{ $newsEvent->link }}" target="_blank" rel="noopener" class="article-link">
                    {{ $newsEvent->link_name ?? 'Kunjungi Link' }}
                    <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>
                @endif

                {{-- Back button --}}
                <div style="margin-top: 48px; padding-top: 24px; border-top: 1px solid var(--gray-200);">
                    <a href="{{ route('news-events') }}" class="btn btn-outline">
                        <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali ke Berita & Event
                    </a>
                </div>
            </div>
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
                        <li><a href="/news-events">Berita & Event</a></li>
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
</body>
</html>
