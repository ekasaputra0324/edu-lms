<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Event - EduGaeni</title>
    <meta name="description" content="Informasi terbaru seputar kursus dan kegiatan EduGaeni.">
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

        /* PAGE HEADER */
        .page-header { padding: 100px 0 0; background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--white) 100%); }
        .page-header-inner { padding: 40px 0 48px; }
        .page-header h1 { font-size: 36px; font-weight: 800; color: var(--dark); margin-bottom: 8px; letter-spacing: -0.5px; }
        .page-header p { font-size: 16px; color: var(--gray-500); }

        /* NEWS GRID */
        .news-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; padding: 40px 0 60px; }
        .news-card { background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); overflow: hidden; transition: box-shadow 0.2s, transform 0.2s; text-decoration: none; display: flex; flex-direction: column; }
        .news-card:hover { box-shadow: 0 8px 30px rgba(0,0,0,0.08); transform: translateY(-2px); }
        .news-thumb { width: 100%; height: 200px; background: var(--gray-100); overflow: hidden; }
        .news-thumb img { width: 100%; height: 100%; object-fit: cover; }
        .news-thumb-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e0f7fa, #00BECF); }
        .news-body { padding: 20px; display: flex; flex-direction: column; flex: 1; }
        .news-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
        .badge-event { display: inline-block; padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; background: #FEF3C7; color: #D97706; }
        .badge-news { display: inline-block; padding: 4px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; background: #DBEAFE; color: #2563EB; }
        .news-date-sm { font-size: 12px; color: var(--gray-400); }
        .news-title { font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 8px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .news-excerpt { font-size: 13px; color: var(--gray-500); line-height: 1.6; margin-bottom: 14px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .news-footer { display: flex; align-items: center; justify-content: space-between; margin-top: auto; }
        .news-link { font-size: 13px; font-weight: 600; color: var(--primary-text); text-decoration: none; }
        .news-link:hover { text-decoration: underline; }

        /* FILTER */
        .filter-bar { display: flex; align-items: center; gap: 8px; padding: 24px 0 0; flex-wrap: wrap; }
        .filter-btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 20px; border-radius: 50px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid var(--gray-200); color: var(--gray-700); background: var(--white); cursor: pointer; transition: all 0.2s; }
        .filter-btn:hover { border-color: var(--primary); color: var(--primary-text); }
        .filter-btn.active { background: var(--primary); color: var(--white); border-color: var(--primary); }

        /* EMPTY STATE */
        .empty-state { text-align: center; padding: 80px 0; }
        .empty-state svg { width: 64px; height: 64px; color: var(--gray-400); margin: 0 auto 16px; display: block; }
        .empty-state h3 { font-size: 18px; font-weight: 600; color: var(--gray-500); margin-bottom: 4px; }
        .empty-state p { color: var(--gray-400); font-size: 14px; }

        /* PAGINATION */
        .pagination-wrap { display: flex; justify-content: center; padding-bottom: 60px; gap: 4px; }
        .pagination-wrap a, .pagination-wrap span { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px; padding: 0 12px; border-radius: 10px; font-size: 14px; font-weight: 500; text-decoration: none; color: var(--gray-700); border: 1px solid var(--gray-200); transition: all 0.2s; }
        .pagination-wrap a:hover { border-color: var(--primary); color: var(--primary-text); }
        .pagination-wrap .active { background: var(--primary); color: var(--white); border-color: var(--primary); }
        .pagination-wrap .disabled { opacity: 0.4; pointer-events: none; }

        /* FOOTER — light style matching landing page */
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
            .news-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .page-header h1 { font-size: 28px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 640px) {
            .news-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    @include('partials.navbar', ['active' => 'berita'])

    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-inner">
                <h1>Berita & Event</h1>
                <p>Informasi terbaru seputar kursus dan kegiatan EduGaeni.</p>
            </div>
        </div>
    </section>

    <!-- FILTER -->
    <section>
        <div class="container">
            <div class="filter-bar">
                <a href="{{ route('news-events') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">Semua</a>
                <a href="{{ route('news-events', ['category' => 'news']) }}" class="filter-btn {{ request('category') === 'news' ? 'active' : '' }}">News</a>
                <a href="{{ route('news-events', ['category' => 'event']) }}" class="filter-btn {{ request('category') === 'event' ? 'active' : '' }}">Event</a>
            </div>
        </div>
    </section>

    <!-- NEWS GRID -->
    <section>
        <div class="container">
            @if($newsEvents->count())
            <div class="news-grid">
                @foreach($newsEvents as $item)
                <a href="{{ route('news-events.show', $item->id) }}" class="news-card">
                    <div class="news-thumb">
                        @if($item->thumbnail)
                            <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}">
                        @elseif($item->file)
                            <img src="{{ $item->file }}" alt="{{ $item->title }}">
                        @else
                            <div class="news-thumb-placeholder">
                                <svg style="width:40px;height:40px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6V7.5Z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="news-body">
                        <div class="news-meta">
                            @if($item->category === 'event')
                                <span class="badge-event">Event</span>
                            @else
                                <span class="badge-news">News</span>
                            @endif
                            @if($item->event_date)
                                <span class="news-date-sm">{{ $item->event_date->format('d M Y') }}</span>
                            @endif
                        </div>
                        <h3 class="news-title">{{ $item->title }}</h3>
                        <p class="news-excerpt">{{ Str::limit(strip_tags($item->description), 120) }}</p>
                        <div class="news-footer">
                            <span class="news-date-sm">{{ $item->created_at->format('d M Y') }}</span>
                            <span class="news-link">Selengkapnya &rarr;</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>

            @if($newsEvents->hasPages())
            <div class="pagination-wrap">
                @if($newsEvents->onFirstPage())
                    <span class="disabled">&laquo;</span>
                @else
                    <a href="{{ $newsEvents->previousPageUrl() }}">&laquo;</a>
                @endif

                @foreach($newsEvents->getUrlRange(1, $newsEvents->lastPage()) as $page => $url)
                    @if($page == $newsEvents->currentPage())
                        <span class="active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($newsEvents->hasMorePages())
                    <a href="{{ $newsEvents->nextPageUrl() }}">&raquo;</a>
                @else
                    <span class="disabled">&raquo;</span>
                @endif
            </div>
            @endif

            @else
            <div class="empty-state">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6V7.5Z" />
                </svg>
                <h3>Belum ada berita & event</h3>
                <p>Nantikan informasi terbaru dari kami.</p>
            </div>
            @endif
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
