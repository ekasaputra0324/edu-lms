{{-- Public navbar partial - Usage: @include('partials.navbar', ['active' => 'beranda']) --}}
{{-- $active options: 'beranda', 'kursus', 'berita', 'membership', 'corporate' --}}
<nav class="navbar" id="navbar" aria-label="Navigasi utama">
    <div class="container">
        <a href="/" class="navbar-logo">
            <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni">
        </a>
        <div class="navbar-links">
            <a href="/" @class(['active' => ($active ?? '') === 'beranda'])>Beranda</a>
            <a href="/courses" @class(['active' => ($active ?? '') === 'kursus'])>Kursus</a>
            <a href="/news-events" @class(['active' => ($active ?? '') === 'berita'])>Berita & Event</a>
            <a href="/membership" @class(['active' => ($active ?? '') === 'membership'])>Membership</a>
            <a href="/corporate" @class(['active' => ($active ?? '') === 'corporate'])>Corporate</a>
            @auth
                @include('partials.nav-user')
            @else
                <a href="/login" style="font-weight:600;color:var(--primary-text)">Masuk</a>
                <a href="/register" class="btn btn-primary">Daftar</a>
            @endauth
        </div>
        <button class="hamburger" aria-label="Buka menu navigasi" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
