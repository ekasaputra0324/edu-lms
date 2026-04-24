<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - EduGaeni</title>
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --sidebar-width: 280px;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { overflow-x: hidden; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: #f0f2f5; }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-200); height: 72px;
        }
        .navbar .nav-container {
            max-width: 100%; margin: 0; padding: 0 24px;
            display: flex; align-items: center; justify-content: space-between; height: 72px;
        }
        .nav-left { display: flex; align-items: center; gap: 16px; }
        .navbar-logo { display: flex; align-items: center; gap: 4px; text-decoration: none; }
        .navbar-logo img { height: 40px; }
        .nav-links { display: flex; align-items: center; gap: 24px; margin-left: 32px; }
        .nav-links a { text-decoration: none; color: var(--gray-500); font-size: 14px; font-weight: 500; transition: color 0.2s; }
        .nav-links a:hover { color: var(--primary-text); }

        .nav-right { display: flex; align-items: center; gap: 16px; }
        .nav-user { position: relative; }
        .nav-user-btn {
            display: flex; align-items: center; gap: 10px; cursor: pointer;
            background: none; border: 1px solid var(--gray-200); border-radius: 50px;
            padding: 6px 16px 6px 6px; transition: all 0.2s;
        }
        .nav-user-btn:hover { border-color: var(--primary); }
        .nav-user-avatar {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover;
            background: var(--primary-light); display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: 700; color: var(--primary-text); overflow: hidden;
        }
        .nav-user-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        .nav-user-name { font-size: 14px; font-weight: 500; color: var(--gray-700); }
        .nav-user-dropdown {
            position: absolute; top: calc(100% + 8px); right: 0;
            background: var(--white); border-radius: 12px; box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            border: 1px solid var(--gray-200); min-width: 200px;
            display: none; overflow: hidden; z-index: 100;
        }
        .nav-user-dropdown.open { display: block; }
        .nav-user-dropdown a {
            display: flex; align-items: center; gap: 10px; padding: 12px 16px;
            text-decoration: none; color: var(--gray-700); font-size: 14px; transition: background 0.15s;
        }
        .nav-user-dropdown a:hover { background: var(--gray-100); }
        .nav-user-dropdown a svg { width: 18px; height: 18px; color: var(--gray-400); }
        .nav-user-dropdown .nav-divider { height: 1px; background: var(--gray-200); margin: 4px 0; }
        .nav-user-dropdown .nav-logout { color: var(--danger); }
        .nav-user-dropdown .nav-logout svg { color: var(--danger); }

        /* Notification bell */
        .nav-notif { position: relative; }
        .nav-notif-btn {
            width: 42px; height: 42px; border-radius: 50%; border: 1px solid var(--gray-200);
            background: var(--white); display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s; position: relative;
        }
        .nav-notif-btn:hover { border-color: var(--primary); background: var(--primary-lighter); }
        .nav-notif-btn svg { width: 22px; height: 22px; color: #EF4444; }
        .nav-notif-btn:hover svg { color: #DC2626; }
        .notif-badge {
            position: absolute; top: -4px; right: -4px; min-width: 20px; height: 20px;
            background: var(--danger); color: #fff; font-size: 11px; font-weight: 700;
            border-radius: 50px; display: flex; align-items: center; justify-content: center;
            padding: 0 5px; border: 2px solid var(--white);
        }
        .notif-dropdown {
            position: absolute; top: calc(100% + 10px); right: 0; width: 380px;
            background: var(--white); border-radius: 16px; box-shadow: 0 12px 40px rgba(0,0,0,0.14);
            border: 1px solid var(--gray-200); display: none; z-index: 100; overflow: hidden;
        }
        .notif-dropdown.open { display: block; }
        .notif-dropdown-header {
            padding: 16px 20px; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
        }
        .notif-dropdown-header h4 { font-size: 15px; font-weight: 700; color: var(--dark); }
        .notif-dropdown-header a { font-size: 12px; color: var(--primary-text); text-decoration: none; font-weight: 600; }
        .notif-dropdown-header a:hover { text-decoration: underline; }
        .notif-dropdown-list { max-height: 340px; overflow-y: auto; }
        .notif-dropdown-item {
            display: flex; gap: 12px; padding: 14px 20px; transition: background 0.15s;
            text-decoration: none; color: inherit; border-bottom: 1px solid var(--gray-50);
        }
        .notif-dropdown-item:hover { background: var(--primary-lighter); }
        .notif-dropdown-item.unread { background: #f0fbfc; }
        .notif-dropdown-item.unread:hover { background: #e0f7fa; }
        .notif-item-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--primary); flex-shrink: 0; margin-top: 6px; }
        .notif-item-dot.read { background: transparent; }
        .notif-item-content { flex: 1; min-width: 0; }
        .notif-item-title {
            font-size: 13px; color: var(--dark); font-weight: 500; margin-bottom: 3px;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .notif-item-time { font-size: 11px; color: var(--gray-400); }
        .notif-dropdown-footer {
            padding: 12px 20px; border-top: 1px solid var(--gray-100); text-align: center;
        }
        .notif-dropdown-footer a {
            font-size: 13px; font-weight: 600; color: var(--primary-text); text-decoration: none;
        }
        .notif-dropdown-footer a:hover { text-decoration: underline; }
        .notif-empty { padding: 40px 20px; text-align: center; color: var(--gray-400); font-size: 13px; }

        .hamburger { display: none; background: none; border: none; cursor: pointer; padding: 8px; }
        .hamburger span { display: block; width: 24px; height: 2px; background: var(--dark); margin: 5px 0; transition: 0.3s; }

        /* ===== LAYOUT ===== */
        .layout { display: flex; min-height: 100vh; padding-top: 72px; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-width); background: var(--white); border-right: 1px solid var(--gray-200);
            position: fixed; top: 72px; bottom: 0; left: 0; overflow-y: auto; z-index: 900;
            padding: 24px 0;
        }

        /* Nav items */
        .sidebar-nav { list-style: none; padding: 0 12px; }
        .sidebar-nav li { margin-bottom: 2px; }
        .sidebar-nav li a {
            display: flex; align-items: center; gap: 14px; padding: 12px 16px;
            text-decoration: none; color: var(--gray-500); font-size: 14px; font-weight: 500;
            transition: all 0.15s; border-radius: 10px;
        }
        .sidebar-nav li a:hover { background: var(--gray-100); color: var(--gray-700); }
        .sidebar-nav li a.active {
            background: var(--primary-light); color: var(--primary-text); font-weight: 600;
        }
        .sidebar-nav li a svg { width: 20px; height: 20px; flex-shrink: 0; }
        .sidebar-section {
            padding: 16px 16px 8px; font-size: 11px; font-weight: 700;
            color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.5px;
        }
        .sidebar-badge {
            margin-left: auto; background: var(--danger); color: var(--white);
            font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 50px; min-width: 20px; text-align: center;
        }

        /* ===== CONTENT ===== */
        .content { flex: 1; margin-left: var(--sidebar-width); padding: 40px 32px 32px; min-height: calc(100vh - 72px); overflow-x: hidden; min-width: 0; }
        .content-header { margin-bottom: 40px; }
        .content-header h1 { font-size: 24px; font-weight: 700; color: var(--dark); }
        .content-header p { font-size: 14px; color: var(--gray-500); margin-top: 4px; }

        /* ===== ALERTS ===== */
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-info { background: var(--primary-light); color: var(--primary-text); border: 1px solid #b2ebf2; }

        /* ===== COMMON COMPONENTS ===== */
        .card { background: var(--white); border-radius: 14px; border: 1px solid var(--gray-200); padding: 24px; }
        .badge { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #f0fdf4; color: #16a34a; }
        .badge-warning { background: #fffbeb; color: #d97706; }
        .badge-danger { background: #fef2f2; color: #dc2626; }
        .badge-gray { background: var(--gray-100); color: var(--gray-500); }
        .badge-primary { background: var(--primary-light); color: var(--primary-text); }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; border-radius: 10px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; transition: all 0.2s; font-family: inherit; }
        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; color: var(--primary-text); border: 1px solid var(--primary); }
        .btn-outline:hover { background: var(--primary); color: var(--white); }
        .btn-sm { padding: 6px 14px; font-size: 13px; }
        .btn-danger { background: var(--danger); color: var(--white); }
        .empty-state { text-align: center; padding: 60px 20px; color: var(--gray-400); }
        .empty-state svg { width: 64px; height: 64px; margin-bottom: 16px; opacity: 0.5; }
        .empty-state h3 { font-size: 16px; color: var(--gray-500); margin-bottom: 8px; }
        .empty-state p { font-size: 14px; }

        /* ===== MOBILE OVERLAY ===== */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 899; }

        /* ===== FOOTER ===== */
        .page-footer {
            background: transparent; padding: 20px 0; border-top: 1px solid var(--gray-200);
            text-align: center; font-size: 13px; color: var(--gray-400); margin-left: var(--sidebar-width);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hamburger { display: block; }
            .nav-user-name { display: none; }
            .sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.open { display: block; }
            .content { margin-left: 0; padding: 20px 16px; }
            .page-footer { margin-left: 0; }
        }

        @yield('styles')
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
                <a href="/" class="navbar-logo"><img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni"></a>
            </div>
            <div class="nav-right">
                <!-- Notification Bell -->
                @php
                    $navNotifCount = \App\Models\Notification::forUser(auth()->id())->unread()->count();
                    $navNotifs = \App\Models\Notification::forUser(auth()->id())->latest()->take(5)->get();
                @endphp
                <div class="nav-notif">
                    <button class="nav-notif-btn" id="notifBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" /></svg>
                        @if($navNotifCount > 0)
                            <span class="notif-badge">{{ $navNotifCount > 99 ? '99+' : $navNotifCount }}</span>
                        @endif
                    </button>
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-dropdown-header">
                            <h4>Notifikasi</h4>
                            @if($navNotifCount > 0)
                                <a href="#" onclick="event.preventDefault();document.getElementById('markAllReadForm').submit();">Tandai semua dibaca</a>
                                <form method="POST" action="/user/notifications/read-all" id="markAllReadForm" style="display:none;">@csrf</form>
                            @endif
                        </div>
                        <div class="notif-dropdown-list">
                            @if($navNotifs->isEmpty())
                                <div class="notif-empty">Belum ada notifikasi</div>
                            @else
                                @foreach($navNotifs as $notif)
                                <a href="/user/notifications/{{ $notif->id }}/read" class="notif-dropdown-item {{ !$notif->read_at ? 'unread' : '' }}" onclick="event.preventDefault();document.getElementById('notifRead{{ $notif->id }}').submit();">
                                    <div class="notif-item-dot {{ $notif->read_at ? 'read' : '' }}"></div>
                                    <div class="notif-item-content">
                                        <div class="notif-item-title">{{ $notif->data['title'] ?? ($notif->data['message'] ?? 'Notifikasi baru') }}</div>
                                        <div class="notif-item-time">{{ $notif->created_at->diffForHumans() }}</div>
                                    </div>
                                </a>
                                <form method="POST" action="/user/notifications/{{ $notif->id }}/read" id="notifRead{{ $notif->id }}" style="display:none;">@csrf</form>
                                @endforeach
                            @endif
                        </div>
                        <div class="notif-dropdown-footer">
                            <a href="/user/notifications">Lihat semua notifikasi</a>
                        </div>
                    </div>
                </div>

                @include('partials.nav-user')
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <!-- Navigation -->
            <ul class="sidebar-nav">
                <li><a href="/courses" class="{{ request()->is('courses*') && !request()->is('user/*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" /></svg>
                    Explore Course
                </a></li>
                <div class="sidebar-section">Dashboard</div>
                <li><a href="/user/overview" class="{{ request()->is('user/overview') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" /></svg>
                    Overview
                </a></li>
                <li><a href="/user/my-classes" class="{{ request()->is('user/my-classes') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                    Kelas Saya
                </a></li>
                <li><a href="/user/certificates" class="{{ request()->is('user/certificates*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                    Sertifikat
                </a></li>
                <li><a href="/user/transactions" class="{{ request()->is('user/transactions*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                    Transaksi
                </a></li>
                <li><a href="/user/vouchers" class="{{ request()->is('user/vouchers*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" /></svg>
                    Voucher Saya
                </a></li>
                <div class="sidebar-section">Akun</div>
                <li><a href="/user/profile" class="{{ request()->is('user/profile*') ? 'active' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    Profil
                </a></li>
                <li>
                    <form method="POST" action="/logout" id="sidebarLogoutForm">@csrf</form>
                    <a href="#" onclick="document.getElementById('sidebarLogoutForm').submit();return false;" style="color:var(--danger)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="color:var(--danger)"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                        Keluar
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Content -->
        <main class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    <footer class="page-footer">
        Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.
    </footer>

    <script>
        // User dropdown
        document.getElementById('navUserBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('navUserDropdown').classList.toggle('open');
            document.getElementById('notifDropdown').classList.remove('open');
        });
        // Notification dropdown
        document.getElementById('notifBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            document.getElementById('notifDropdown').classList.toggle('open');
            document.getElementById('navUserDropdown').classList.remove('open');
        });
        document.addEventListener('click', function() {
            document.getElementById('navUserDropdown').classList.remove('open');
            document.getElementById('notifDropdown').classList.remove('open');
        });
        document.getElementById('notifDropdown').addEventListener('click', function(e) { e.stopPropagation(); });

        // Mobile sidebar
        document.getElementById('hamburgerBtn').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('open');
        });
        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            document.getElementById('sidebar').classList.remove('open');
            this.classList.remove('open');
        });
    </script>
    @yield('scripts')
@include('partials.cookie-consent')
</body>
</html>
