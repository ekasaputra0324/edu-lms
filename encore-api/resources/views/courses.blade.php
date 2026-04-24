<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Kursus - EduGaeni</title>
    <meta name="description" content="Jelajahi semua kursus yang tersedia di EduGaeni. Temukan kursus terbaik untuk mengembangkan kemampuanmu.">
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
            --star: #f59e0b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            color: var(--gray-700);
            line-height: 1.6;
            overflow-x: hidden;
            background: var(--white);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ==================== FOCUS STYLES ==================== */
        *:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        @include('partials.navbar-css')

        /* ==================== PAGE HEADER ==================== */
        .page-header {
            padding: 100px 0 0;
            background: linear-gradient(135deg, var(--primary-lighter) 0%, var(--white) 100%);
        }
        .page-header-inner {
            padding: 40px 0 48px;
        }
        .page-header h1 {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        .page-header p {
            font-size: 16px;
            color: var(--gray-500);
            margin-bottom: 28px;
        }
        .search-bar {
            display: flex;
            gap: 12px;
            max-width: 560px;
        }
        .search-bar input {
            flex: 1;
            padding: 14px 20px;
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            background: var(--white);
            transition: border-color 0.2s;
        }
        .search-bar input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(0,190,207,0.15);
        }
        .search-bar button {
            padding: 14px 28px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
        }
        .search-bar button:hover { background: var(--primary-dark); }
        .result-count {
            font-size: 14px;
            color: var(--gray-400);
            margin-top: 16px;
        }
        .result-count strong {
            color: var(--dark);
            font-weight: 700;
        }

        /* ==================== FILTERS ==================== */
        .filter-section {
            padding: 24px 0;
            border-bottom: 1px solid var(--gray-200);
            background: var(--white);
            position: sticky;
            top: 72px;
            z-index: 100;
        }
        .filter-inner {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .filter-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            white-space: nowrap;
        }
        .filter-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            flex: 1;
        }
        .filter-tab {
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid var(--gray-200);
            cursor: pointer;
            background: var(--white);
            color: var(--gray-500);
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .filter-tab:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .filter-tab.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }
        .filter-selects {
            display: flex;
            gap: 10px;
            margin-left: auto;
        }
        .filter-select {
            padding: 8px 16px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            font-size: 13px;
            font-family: inherit;
            color: var(--gray-700);
            background: var(--white);
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg width='10' height='6' viewBox='0 0 10 6' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L5 5L9 1' stroke='%236b7280' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
        }
        .filter-select:focus {
            outline: none;
            border-color: var(--primary);
        }

        /* ==================== COURSE GRID ==================== */
        .courses-section {
            padding: 40px 0 80px;
        }
        .course-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .course-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
        }
        .course-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.08);
        }
        .cc-thumb {
            width: 100%;
            height: 180px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .cc-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cc-thumb svg { width: 60px; height: 60px; opacity: 0.18; }
        .cc-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .cc-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        .cc-badge {
            display: inline-block;
            padding: 3px 10px;
            background: var(--primary-alpha);
            color: var(--primary-text);
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }
        .cc-level {
            display: inline-block;
            padding: 3px 10px;
            background: var(--gray-100);
            color: var(--gray-500);
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            text-transform: capitalize;
        }
        .cc-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .cc-rating {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
            font-size: 13px;
        }
        .cc-rating .stars { color: var(--star); letter-spacing: 1px; }
        .cc-rating .score { font-weight: 600; color: var(--dark); }
        .cc-rating .reviews { color: var(--gray-400); }
        .cc-desc {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.5;
            margin-bottom: 14px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .cc-author {
            font-size: 13px;
            color: var(--gray-500);
            margin-bottom: 14px;
        }
        .cc-author strong {
            color: var(--dark);
            font-weight: 600;
        }
        .cc-footer {
            border-top: 1px solid var(--gray-100);
            padding-top: 14px;
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .cc-price {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cc-price-current {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
        }
        .cc-price-original {
            font-size: 13px;
            color: var(--gray-400);
            text-decoration: line-through;
        }
        .cc-price-free {
            font-size: 18px;
            font-weight: 700;
            color: #22c55e;
        }
        .cc-link {
            padding: 8px 18px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s;
        }
        .cc-link:hover { background: var(--primary-dark); }

        /* ==================== EMPTY STATE ==================== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }
        .empty-state svg {
            width: 80px;
            height: 80px;
            color: var(--gray-300);
            margin-bottom: 20px;
        }
        .empty-state h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .empty-state p {
            font-size: 14px;
            color: var(--gray-500);
            margin-bottom: 24px;
        }
        .empty-state a {
            display: inline-flex;
            padding: 10px 24px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }
        .empty-state a:hover { background: var(--primary-dark); }

        /* ==================== INFINITE SCROLL ==================== */
        .scroll-sentinel {
            display: flex;
            justify-content: center;
            padding: 40px 0;
        }
        .scroll-spinner {
            width: 36px;
            height: 36px;
            border: 4px solid var(--gray-200);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        .scroll-end {
            text-align: center;
            padding: 32px 0;
            font-size: 14px;
            color: var(--gray-400);
        }

        /* ==================== FOOTER ==================== */
        .footer {
            background: var(--gray-100);
            padding: 60px 0 24px;
            border-top: 1px solid var(--gray-200);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer-brand img { height: 36px; margin-bottom: 12px; }
        .footer-brand .tagline {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .footer-brand p {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.6;
            max-width: 280px;
        }
        .footer-col h3 {
            font-size: 14px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 16px;
        }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 8px; }
        .footer-col ul li a {
            font-size: 13px;
            color: var(--gray-500);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-col ul li a:hover { color: var(--primary); }
        .footer-bottom {
            border-top: 1px solid var(--gray-200);
            padding-top: 20px;
            text-align: center;
            font-size: 13px;
            color: var(--gray-400);
        }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .course-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .page-header h1 { font-size: 28px; }
            .search-bar { flex-direction: column; }
            .filter-inner { flex-direction: column; align-items: stretch; }
            .filter-selects { margin-left: 0; }
            .filter-tabs { order: 2; }
            .filter-selects { order: 1; }
            .course-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
            .filter-selects { flex-direction: column; }
        }

        /* ==================== LOADING ==================== */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.6);
            backdrop-filter: blur(2px);
            z-index: 50;
            align-items: center;
            justify-content: center;
        }
        .loading-overlay.active { display: flex; }
        .loading-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid var(--gray-200);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ==================== ANIMATIONS ==================== */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

    @include('partials.navbar', ['active' => 'kursus'])

    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <div class="page-header-inner fade-up">
                <h1>Semua Kursus</h1>
                <p>Temukan kursus terbaik untuk mengembangkan kemampuanmu</p>
                <form class="search-bar" id="searchForm">
                    <input type="text" id="searchInput" value="{{ $search }}" placeholder="Cari kursus..." aria-label="Cari kursus">
                    <button type="submit">Cari</button>
                </form>
                <div id="resultCountHeader" class="result-count">
                    Menampilkan <strong>{{ $courses->total() }}</strong> kursus
                    @if($search) untuk "<strong>{{ $search }}</strong>"@endif
                </div>
            </div>
        </div>
    </section>

    <!-- FILTERS -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-inner">
                <span class="filter-label">Kategori:</span>
                <div class="filter-tabs" id="categoryTabs">
                    <button type="button" class="filter-tab {{ !$category ? 'active' : '' }}" data-category="">Semua</button>
                    @foreach($categories as $cat)
                    <button type="button" class="filter-tab {{ $category == $cat->id ? 'active' : '' }}" data-category="{{ $cat->id }}">{{ $cat->name }}</button>
                    @endforeach
                </div>
                <div class="filter-selects">
                    <select class="filter-select" id="levelFilter" aria-label="Filter level">
                        <option value="">Semua Level</option>
                        <option value="beginner" {{ $level === 'beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="intermediate" {{ $level === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="advanced" {{ $level === 'advanced' ? 'selected' : '' }}>Advanced</option>
                    </select>
                    <select class="filter-select" id="sortFilter" aria-label="Urutkan">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- LOADING OVERLAY -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- COURSE GRID -->
    <section class="courses-section">
        <div class="container" id="coursesContainer">
            @include('_courses-grid')
        </div>
        <div class="container">
            <div class="scroll-sentinel" id="scrollSentinel" style="display:none;">
                <div class="scroll-spinner"></div>
            </div>
            <div class="scroll-end" id="scrollEnd" style="display:none;">Semua kursus sudah ditampilkan</div>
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

    <script>
        // Navbar scroll
        window.addEventListener('scroll', function() {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 10);
        });

        // Fade-up observer
        var fadeObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-up').forEach(function(el) { fadeObserver.observe(el); });

        // ==================== INFINITE SCROLL ENGINE ====================
        var currentCategory = '{{ $category }}';
        var currentPage = 1;
        var lastPage = 1;
        var isLoading = false;
        var fetchController = null;

        // Read initial pagination meta from partial
        function readMeta() {
            var meta = document.getElementById('scroll-meta');
            if (meta) {
                currentPage = parseInt(meta.dataset.page) || 1;
                lastPage = parseInt(meta.dataset.lastPage) || 1;
            }
            updateSentinel();
        }

        function updateSentinel() {
            var sentinel = document.getElementById('scrollSentinel');
            var endMsg = document.getElementById('scrollEnd');
            if (currentPage >= lastPage) {
                sentinel.style.display = 'none';
                endMsg.style.display = lastPage > 1 ? 'block' : 'none';
            } else {
                sentinel.style.display = 'flex';
                endMsg.style.display = 'none';
            }
        }

        function getFilterParams(page) {
            var params = {};
            var q = document.getElementById('searchInput').value.trim();
            if (q) params.q = q;
            if (currentCategory) params.category = currentCategory;
            var level = document.getElementById('levelFilter').value;
            if (level) params.level = level;
            var sort = document.getElementById('sortFilter').value;
            if (sort && sort !== 'latest') params.sort = sort;
            if (page && page > 1) params.page = page;
            return params;
        }

        function buildQueryString(params) {
            var parts = [];
            for (var k in params) {
                if (params[k]) parts.push(encodeURIComponent(k) + '=' + encodeURIComponent(params[k]));
            }
            return parts.length ? '?' + parts.join('&') : '';
        }

        // Fetch page 1 (filter/search change) — replaces content
        function fetchCourses() {
            if (fetchController) fetchController.abort();
            fetchController = new AbortController();

            var params = getFilterParams(1);
            var qs = buildQueryString(params);
            var url = '/courses' + qs;

            history.pushState(null, '', url);
            document.getElementById('loadingOverlay').classList.add('active');

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: fetchController.signal
            })
            .then(function(res) { return res.text(); })
            .then(function(html) {
                var container = document.getElementById('coursesContainer');
                container.style.opacity = '0';
                container.style.transform = 'translateY(12px)';

                setTimeout(function() {
                    container.innerHTML = html;

                    var partialCount = container.querySelector('#result-count');
                    if (partialCount) {
                        document.getElementById('resultCountHeader').innerHTML = partialCount.innerHTML;
                        partialCount.remove();
                    }

                    container.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    container.style.opacity = '1';
                    container.style.transform = 'translateY(0)';

                    container.querySelectorAll('.fade-up:not(.visible)').forEach(function(el) {
                        fadeObserver.observe(el);
                    });

                    readMeta();
                    document.querySelector('.filter-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 50);

                document.getElementById('loadingOverlay').classList.remove('active');
                fetchController = null;
            })
            .catch(function(err) {
                if (err.name !== 'AbortError') {
                    document.getElementById('loadingOverlay').classList.remove('active');
                }
            });
        }

        // Load next page — appends cards to existing grid
        function loadMore() {
            if (isLoading || currentPage >= lastPage) return;
            isLoading = true;

            var nextPage = currentPage + 1;
            if (fetchController) fetchController.abort();
            fetchController = new AbortController();

            var params = getFilterParams(nextPage);
            var qs = buildQueryString(params);
            var url = '/courses' + qs;

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: fetchController.signal
            })
            .then(function(res) { return res.text(); })
            .then(function(html) {
                // Parse the HTML to extract only course cards
                var temp = document.createElement('div');
                temp.innerHTML = html;

                var newCards = temp.querySelectorAll('.course-card');
                var grid = document.querySelector('#coursesContainer .course-grid');

                if (grid && newCards.length) {
                    newCards.forEach(function(card) {
                        card.classList.remove('visible');
                        grid.appendChild(card);
                        fadeObserver.observe(card);
                    });
                }

                // Update meta from new partial
                var newMeta = temp.querySelector('#scroll-meta');
                if (newMeta) {
                    currentPage = parseInt(newMeta.dataset.page) || currentPage;
                    lastPage = parseInt(newMeta.dataset.lastPage) || lastPage;
                }

                updateSentinel();
                isLoading = false;
                fetchController = null;
            })
            .catch(function(err) {
                if (err.name !== 'AbortError') {
                    isLoading = false;
                }
            });
        }

        // IntersectionObserver to trigger loadMore when sentinel is visible
        var scrollObserver = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting && !isLoading) {
                loadMore();
            }
        }, { rootMargin: '200px' });
        scrollObserver.observe(document.getElementById('scrollSentinel'));

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            currentCategory = '';
            document.getElementById('levelFilter').value = '';
            document.getElementById('sortFilter').value = 'latest';
            document.querySelectorAll('#categoryTabs .filter-tab').forEach(function(tab) {
                tab.classList.toggle('active', tab.dataset.category === '');
            });
            fetchCourses();
        }

        // Search form
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetchCourses();
        });

        // Realtime search with debounce
        var searchDebounce = null;
        document.getElementById('searchInput').addEventListener('input', function() {
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(function() {
                fetchCourses();
            }, 400);
        });

        // Category tabs
        document.querySelectorAll('#categoryTabs .filter-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                currentCategory = this.dataset.category;
                document.querySelectorAll('#categoryTabs .filter-tab').forEach(function(t) { t.classList.remove('active'); });
                this.classList.add('active');
                fetchCourses();
            });
        });

        // Level & Sort dropdowns
        document.getElementById('levelFilter').addEventListener('change', function() { fetchCourses(); });
        document.getElementById('sortFilter').addEventListener('change', function() { fetchCourses(); });

        // Handle browser back/forward
        window.addEventListener('popstate', function() {
            var params = new URLSearchParams(window.location.search);
            document.getElementById('searchInput').value = params.get('q') || '';
            currentCategory = params.get('category') || '';
            document.getElementById('levelFilter').value = params.get('level') || '';
            document.getElementById('sortFilter').value = params.get('sort') || 'latest';
            document.querySelectorAll('#categoryTabs .filter-tab').forEach(function(tab) {
                tab.classList.toggle('active', tab.dataset.category === currentCategory);
            });

            if (fetchController) fetchController.abort();
            fetchController = new AbortController();
            var url = window.location.pathname + window.location.search;
            document.getElementById('loadingOverlay').classList.add('active');
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: fetchController.signal })
                .then(function(res) { return res.text(); })
                .then(function(html) {
                    var container = document.getElementById('coursesContainer');
                    container.innerHTML = html;
                    var partialCount = container.querySelector('#result-count');
                    if (partialCount) { document.getElementById('resultCountHeader').innerHTML = partialCount.innerHTML; partialCount.remove(); }
                    readMeta();
                    document.getElementById('loadingOverlay').classList.remove('active');
                })
                .catch(function(err) { if (err.name !== 'AbortError') document.getElementById('loadingOverlay').classList.remove('active'); });
        });

        // Init: read pagination meta
        readMeta();
    </script>
@include('partials.navbar-js')
@include('partials.cookie-consent')
</body>
</html>
