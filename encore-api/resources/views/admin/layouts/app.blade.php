<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - EduGaeni Admin</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('focus/images/favicon.png') }}">
    <link href="{{ asset('focus/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="{{ asset('focus/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('focus/css/style.css') }}" rel="stylesheet">
    <style>
        /* Top loading bar */
        #page-loader{position:fixed;top:0;left:0;width:0;height:3px;background:linear-gradient(to right,#00BECF,#00e6fa);z-index:99999;transition:width .3s ease;pointer-events:none;}
        #page-loader.loading{width:70%;transition:width 8s cubic-bezier(.1,.05,.1,.9);}
        #page-loader.done{width:100%;transition:width .2s ease;opacity:0;transition:width .2s ease, opacity .3s ease .2s;}
    </style>
    <style>
        :root { --primary: #00BECF; --primary-hover: #00a8b8; --primary-light: rgba(0,190,207,0.1); }
        body { background-color: #f5f5f5 !important; }
        .content-body { background-color: #f5f5f5 !important; }
        .table td, .table th { color: #000 !important; }
        .table .text-muted { color: #6c757d !important; }
        .table .badge { color: #fff !important; }
        .table .badge-light { color: #000 !important; }
        .table .badge-warning { color: #000 !important; }
        /* Primary color overrides */
        .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-primary:hover, .btn-primary:focus { background-color: var(--primary-hover) !important; border-color: var(--primary-hover) !important; }
        .btn-outline-primary { color: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-outline-primary:hover { background-color: var(--primary) !important; color: #fff !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .text-primary { color: var(--primary) !important; }
        .badge-primary { background-color: var(--primary) !important; }
        a { color: var(--primary); }
        a:hover { color: var(--primary-hover); }
        .header-profile .dropdown-menu .dropdown-item:hover,
        .header-profile .dropdown-menu .dropdown-item:focus { background-color: var(--primary-light) !important; color: var(--primary) !important; }
        .header-profile .dropdown-menu .dropdown-item:hover i,
        .header-profile .dropdown-menu .dropdown-item:focus i { color: var(--primary) !important; }
        .page-item.active .page-link { background-color: var(--primary); border-color: var(--primary); }
        .custom-control-input:checked ~ .custom-control-label::before { background-color: var(--primary); border-color: var(--primary); }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(0,190,207,.25); }
        /* Select2 theme override */
        .select2-container--default .select2-selection--single { height: 40px; border: 1px solid #d7dae3; border-radius: 4px; padding: 5px 8px; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 28px; color: #333; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 38px; }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--open .select2-selection--single { border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(0,190,207,.25); }
        .select2-container--default .select2-results__option--highlighted[aria-selected] { background-color: var(--primary); }
        .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: var(--primary); outline: none; }
        .select2-dropdown { border-color: #d7dae3; }
        .select2-container--default .select2-selection--multiple { border: 1px solid #d7dae3; min-height: 40px; }
        .select2-container { z-index: 9999; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; }

        /* === Nav header - fixed, white bg so logo is visible === */
        .nav-header { background-color: #fff !important; overflow: visible !important; position: fixed !important; top: 0 !important; left: 0 !important; z-index: 11 !important; height: 5rem !important; border-right: 1px solid #e6e6e6 !important; }
        [data-nav-headerbg="color_1"] .nav-header { background-color: #fff !important; }
        [data-layout="horizontal"] .nav-header { width: 12rem !important; }
        .nav-header .brand-logo { padding: 0 0.75rem !important; justify-content: center !important; align-items: center !important; display: flex !important; height: 100% !important; }
        .nav-header .brand-logo img { max-height: 40px; display: block !important; visibility: visible !important; opacity: 1 !important; }

        /* === Header - fixed at top, above quixnav === */
        .header,
        [data-headerbg="color_1"] .header,
        [data-header-position="fixed"] .header { background-color: #fff !important; background: #fff !important; z-index: 10 !important; overflow: visible !important; position: fixed !important; top: 0 !important; width: 100% !important; }
        [data-layout="horizontal"] .header { padding-left: 12rem !important; z-index: 10 !important; }
        .header .header-content { overflow: visible !important; }
        .header .navbar { overflow: visible !important; }
        .header .navbar-collapse { overflow: visible !important; }
        .header .dropdown-menu { z-index: 9999 !important; }
        .header-profile .dropdown-menu { top: 100% !important; }

        /* === Horizontal menu bar - fixed below header === */
        .quixnav,
        [data-sibebarbg="color_1"] .quixnav,
        [data-layout="horizontal"] .quixnav,
        [data-theme-version="light"] .quixnav,
        [data-header-position="fixed"] .quixnav,
        [data-sidebar-position="fixed"] .quixnav { background-color: #fff !important; background: #fff !important; border-bottom: 1px solid #e6e6e6; position: fixed !important; top: 5rem !important; left: 0 !important; width: 100% !important; overflow: hidden !important; }
        [data-layout="horizontal"] .quixnav { z-index: 5 !important; }
        .quixnav .metismenu > li > a { color: #333 !important; white-space: nowrap !important; }
        .quixnav .metismenu > li.mm-active > a,
        .quixnav .metismenu > li:hover > a { color: var(--primary) !important; background: var(--primary-light) !important; }
        .quixnav .metismenu > li.mm-active > a::after { border-color: var(--primary) !important; }
        .quixnav .quixnav-scroll,
        .quixnav .menu-scroll-wrapper { background-color: #fff !important; }

        /* Horizontal dropdown submenus - using position:fixed to escape overflow clipping */
        .quixnav .metismenu > li.nav-group { position: relative; }
        .quixnav .metismenu > li > ul.nav-dropdown {
            position: fixed !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: 200px !important;
            background: #fff !important;
            border: 1px solid #e6e6e6;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.12);
            padding: 4px 0 !important;
            margin: 0 !important;
            z-index: 9999;
            height: auto !important;
            overflow: visible !important;
            opacity: 0;
            visibility: hidden;
            transform: translateY(2px);
            transition: opacity 0.15s ease, visibility 0.15s ease, transform 0.15s ease;
            display: block !important;
            pointer-events: none;
        }
        .quixnav .metismenu > li:hover > ul.nav-dropdown,
        .quixnav .metismenu > li.mobile-open > ul.nav-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }
        .quixnav .metismenu > li > ul.nav-dropdown > li { list-style: none; }
        .quixnav .metismenu > li > ul.nav-dropdown > li > a {
            padding: 9px 18px !important;
            color: #333 !important;
            font-size: 13px;
            display: flex !important;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .quixnav .metismenu > li > ul.nav-dropdown > li > a:hover {
            background: var(--primary-light) !important;
            color: var(--primary) !important;
        }
        .quixnav .metismenu > li > ul.nav-dropdown > li.mm-active > a {
            color: var(--primary) !important;
            font-weight: 600;
            background: var(--primary-light) !important;
        }
        /* Arrow indicator on parent items */
        .quixnav .metismenu > li > a.has-arrow::after {
            content: "" !important;
            display: inline-block !important;
            width: 0 !important; height: 0 !important;
            border-left: 4px solid transparent !important;
            border-right: 4px solid transparent !important;
            border-top: 4px solid currentColor !important;
            border-bottom: none !important;
            margin-left: 6px !important;
            vertical-align: middle !important;
            transition: transform 0.15s !important;
            position: static !important;
            right: auto !important;
        }
        .quixnav .metismenu > li:hover > a.has-arrow::after { transform: rotate(180deg) !important; }
        /* Neutralize MetisMenu collapse/show classes on submenus */
        .quixnav .metismenu > li > ul.mm-collapse { height: auto !important; }
        .quixnav .metismenu > li > ul.mm-show { height: auto !important; }

        /* Scroll wrapper for horizontal menu */
        .menu-scroll-wrapper { position: relative; display: flex; align-items: center; overflow: hidden; }
        .menu-scroll-wrapper .quixnav-scroll { overflow-x: auto; overflow-y: hidden; -webkit-overflow-scrolling: touch; scrollbar-width: none; flex: 1; }
        .menu-scroll-wrapper .quixnav-scroll::-webkit-scrollbar { display: none; }
        /* Hide ALL scrollbars in quixnav */
        .quixnav { scrollbar-width: none !important; -ms-overflow-style: none !important; }
        .quixnav::-webkit-scrollbar { display: none !important; height: 0 !important; width: 0 !important; }
        .quixnav * { scrollbar-width: none !important; }
        .quixnav *::-webkit-scrollbar { display: none !important; height: 0 !important; }
        .menu-scroll-arrow { position: absolute; top: 0; bottom: 0; width: 32px; display: flex; align-items: center; justify-content: center; background: #fff; border: none; cursor: pointer; z-index: 10; font-size: 18px; color: #666; transition: color .2s; box-shadow: 0 0 6px rgba(0,0,0,0.1); }
        .menu-scroll-arrow:hover { color: var(--primary); }
        .menu-scroll-arrow.scroll-left { left: 0; border-right: 1px solid #e6e6e6; }
        .menu-scroll-arrow.scroll-right { right: 0; border-left: 1px solid #e6e6e6; }
        .menu-scroll-arrow.hidden { display: none; }

        /* === Page title - white background === */
        .page-titles, .row.page-titles, .content-body .page-titles { background: #fff !important; background-color: #fff !important; }
        .page-titles h4 { color: #333 !important; }
        .page-titles h4 span { color: #333 !important; }

        /* === Content body - push down below fixed header + horizontal nav === */
        .content-body { padding-top: 9.5rem !important; }
        [data-layout="horizontal"] .content-body { padding-top: 9.5rem !important; margin-left: 0 !important; }
        [data-header-position="fixed"][data-layout="horizontal"][data-sidebar-position="fixed"] .content-body { padding-top: 9.5rem !important; }

        /* === Remove purple everywhere === */
        [data-primary="color_1"] { --primary: #00BECF; }
        .gradient_one { background: linear-gradient(to right, #00BECF, #00a8b8) !important; }
        .sk-three-bounce .sk-child { background-color: var(--primary) !important; }
        .card-title { color: #333 !important; }
        .welcome-text h4 { color: #333 !important; }
        .hamburger .line { background: #fff !important; }

        /* === Avatar initials - centered, primary color === */
        .avatar-initial { display: inline-flex !important; align-items: center !important; justify-content: center !important; background-color: var(--primary) !important; color: #fff !important; border-radius: 50%; font-weight: 600; }

        /* === Responsive === */
        @media (max-width: 991px) {
            [data-layout="horizontal"] .nav-header { width: 5rem !important; }
            [data-layout="horizontal"] .header { padding-left: 5rem !important; }
            .nav-header .brand-logo img { max-height: 30px; }
        }
        @media (max-width: 767px) {
            .nav-header { height: 3.5rem !important; width: 3.5rem !important; }
            [data-layout="horizontal"] .nav-header { width: 3.5rem !important; }
            .nav-header .brand-logo img { max-height: 24px; }
            .header,
            [data-header-position="fixed"] .header { height: 3.5rem !important; }
            [data-layout="horizontal"] .header { padding-left: 3.5rem !important; }
            .header .header-content { padding-left: 0.5rem !important; padding-right: 0.5rem !important; }

            /* Quixnav horizontal menu on mobile */
            .quixnav,
            [data-layout="horizontal"] .quixnav,
            [data-sidebar-position="fixed"] .quixnav { top: 3.5rem !important; height: auto !important; overflow: visible !important; }
            .quixnav .metismenu { display: flex !important; flex-wrap: nowrap !important; }
            .quixnav .metismenu > li > a { padding: 10px 12px !important; font-size: 12px !important; }
            .quixnav .metismenu > li > a i { margin-right: 4px !important; }
            .menu-scroll-arrow { width: 24px; font-size: 14px; }

            /* Mobile dropdown: tap-friendly, shown via .mobile-open class */
            .quixnav .metismenu > li > ul.nav-dropdown { max-width: 180px !important; }
            .quixnav .metismenu > li > ul.nav-dropdown > li > a { padding: 10px 14px !important; font-size: 13px !important; }

            /* Content body spacing */
            .content-body,
            [data-layout="horizontal"] .content-body,
            [data-header-position="fixed"][data-layout="horizontal"][data-sidebar-position="fixed"] .content-body { padding-top: 7rem !important; }

            .page-titles { padding: 0.5rem 0.75rem !important; }
            .page-titles h4 { font-size: 1rem !important; }
            .card { margin-bottom: 1rem !important; }
            .card-body { padding: 0.75rem !important; }

            /* Tables */
            .table-responsive { font-size: 0.8rem; overflow-x: auto !important; -webkit-overflow-scrolling: touch; }
            .table td, .table th { padding: 0.4rem 0.5rem !important; white-space: nowrap; }
            .btn-xs { padding: 2px 5px !important; font-size: 11px !important; }

            /* DataTables mobile fix */
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter { float: none !important; text-align: left !important; margin-bottom: 0.5rem !important; }
            .dataTables_wrapper .dataTables_filter input { width: 100% !important; max-width: 200px; }
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate { float: none !important; text-align: center !important; margin-top: 0.5rem !important; }
            .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 4px 8px !important; }

            /* Select2 mobile */
            .select2-container { width: 100% !important; }

            /* Container padding */
            .container-fluid { padding-left: 10px !important; padding-right: 10px !important; }

            /* Form elements */
            .form-group label { font-size: 13px; }
            .row.page-titles .col-sm-6 { flex: 0 0 100% !important; max-width: 100% !important; }
            .row.page-titles .col-sm-6.d-flex { justify-content: flex-start !important; margin-top: 0.5rem; }
        }
        @media (max-width: 575px) {
            .nav-header { width: 3rem !important; }
            [data-layout="horizontal"] .nav-header { width: 3rem !important; }
            [data-layout="horizontal"] .header { padding-left: 3rem !important; }
            .nav-header .brand-logo img { max-height: 20px; }
            .quixnav .metismenu > li > a { padding: 8px 8px !important; font-size: 11px !important; }
            .quixnav .metismenu > li > a .nav-text { display: none !important; }
            .quixnav .metismenu > li > a i { margin-right: 0 !important; font-size: 16px !important; }
            .quixnav .metismenu > li > a.has-arrow::after { display: none !important; }
            .content-body,
            [data-layout="horizontal"] .content-body { padding-top: 6.5rem !important; }
            .page-titles h4 { font-size: 0.9rem !important; }
        }

        /* === Leaflet map must stay below fixed topbar === */
        .leaflet-pane { z-index: 1 !important; }
        .leaflet-top, .leaflet-bottom { z-index: 2 !important; }
        .leaflet-control { z-index: 2 !important; }
        #userMap { position: relative; z-index: 1; }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Loading Bar -->
    <div id="page-loader"></div>

    <!--Preloader-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>

    <div id="main-wrapper">

        <!--Nav header-->
        <div class="nav-header">
            <a href="/admin/dashboard" class="brand-logo">
                <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni" style="max-height:45px;">
            </a>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>

        <!--Header-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left"></div>
                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <i class="mdi mdi-account"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <div class="dropdown-item">
                                        <i class="icon-user"></i>
                                        <span class="ml-2">{{ auth()->user()->name ?? 'EduGaeni' }}</span>
                                    </div>
                                    <a href="{{ route('admin.2fa.setup') }}" class="dropdown-item">
                                        <i class="fa fa-shield"></i>
                                        <span class="ml-2">Setup 2FA</span>
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <form action="/admin/logout" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="icon-key"></i>
                                            <span class="ml-2">Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <!--Horizontal Menu-->
        <div class="quixnav">
            <div class="menu-scroll-wrapper">
                <button type="button" class="menu-scroll-arrow scroll-left hidden" id="menuScrollLeft">&#10094;</button>
                <div class="quixnav-scroll" id="menuScrollArea">
                    <ul class="metismenu" id="menu">
                        @if(auth()->user()->isAdmin())
                        {{-- Dashboard (admin only) --}}
                        <li class="{{ request()->is('admin/dashboard') ? 'mm-active' : '' }}">
                            <a href="/admin/dashboard" aria-expanded="false"><i class="fa fa-dashboard"></i><span class="nav-text">Dashboard</span></a>
                        </li>

                        {{-- Konten (admin only) --}}
                        <li class="nav-group {{ request()->is('admin/courses*') || request()->is('admin/instructors*') || request()->is('admin/type-courses*') || request()->is('admin/tools*') ? 'mm-active' : '' }}">
                            <a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-book"></i><span class="nav-text">Konten</span></a>
                            <ul class="nav-dropdown">
                                <li class="{{ request()->is('admin/courses*') ? 'mm-active' : '' }}"><a href="/admin/courses"><i class="fa fa-book"></i> Courses</a></li>
                                <li class="{{ request()->is('admin/instructors*') ? 'mm-active' : '' }}"><a href="/admin/instructors"><i class="fa fa-user"></i> Instructors</a></li>
                                <li class="{{ request()->is('admin/type-courses*') ? 'mm-active' : '' }}"><a href="/admin/type-courses"><i class="fa fa-tags"></i> Kategori</a></li>
                                <li class="{{ request()->is('admin/tools*') ? 'mm-active' : '' }}"><a href="/admin/tools"><i class="fa fa-wrench"></i> Tools</a></li>
                            </ul>
                        </li>

                        {{-- Pengguna (admin only) --}}
                        <li class="nav-group {{ request()->is('admin/users*') || request()->is('admin/reviews*') || request()->is('admin/certificates*') || request()->is('admin/quiz-results*') ? 'mm-active' : '' }}">
                            <a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-users"></i><span class="nav-text">Pengguna</span></a>
                            <ul class="nav-dropdown">
                                <li class="{{ request()->is('admin/users*') ? 'mm-active' : '' }}"><a href="/admin/users"><i class="fa fa-users"></i> Users</a></li>
                                <li class="{{ request()->is('admin/reviews*') ? 'mm-active' : '' }}"><a href="/admin/reviews"><i class="fa fa-star"></i> Reviews</a></li>
                                <li class="{{ request()->is('admin/certificates*') ? 'mm-active' : '' }}"><a href="/admin/certificates"><i class="fa fa-certificate"></i> Sertifikat</a></li>
                                <li class="{{ request()->is('admin/quiz-results*') ? 'mm-active' : '' }}"><a href="/admin/quiz-results"><i class="fa fa-check-square-o"></i> Quiz Results</a></li>
                            </ul>
                        </li>

                        {{-- Keuangan (admin only) --}}
                        <li class="nav-group {{ request()->is('admin/transactions*') || request()->is('admin/vouchers*') ? 'mm-active' : '' }}">
                            <a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-money"></i><span class="nav-text">Keuangan</span></a>
                            <ul class="nav-dropdown">
                                <li class="{{ request()->is('admin/transactions*') ? 'mm-active' : '' }}"><a href="/admin/transactions"><i class="fa fa-shopping-cart"></i> Transaksi</a></li>
                                <li class="{{ request()->is('admin/vouchers*') ? 'mm-active' : '' }}"><a href="/admin/vouchers"><i class="fa fa-ticket"></i> Vouchers</a></li>
                            </ul>
                        </li>

                        {{-- Membership (admin only) --}}
                        <li class="{{ request()->is('admin/memberships*') ? 'mm-active' : '' }}">
                            <a href="/admin/memberships" aria-expanded="false"><i class="fa fa-id-card"></i><span class="nav-text">Membership</span></a>
                        </li>

                        {{-- Publikasi (admin only) --}}
                        <li class="nav-group {{ request()->is('admin/news-events*') || request()->is('admin/notifications*') || request()->is('admin/partner-logos*') ? 'mm-active' : '' }}">
                            <a class="has-arrow" href="javascript:void(0)" aria-expanded="false"><i class="fa fa-newspaper-o"></i><span class="nav-text">Publikasi</span></a>
                            <ul class="nav-dropdown">
                                <li class="{{ request()->is('admin/news-events*') ? 'mm-active' : '' }}"><a href="/admin/news-events"><i class="fa fa-newspaper-o"></i> Berita</a></li>
                                <li class="{{ request()->is('admin/notifications*') ? 'mm-active' : '' }}"><a href="/admin/notifications"><i class="fa fa-bell"></i> Notifikasi</a></li>
                                <li class="{{ request()->is('admin/partner-logos*') ? 'mm-active' : '' }}"><a href="/admin/partner-logos"><i class="fa fa-handshake-o"></i> Partner</a></li>
                            </ul>
                        </li>

                        {{-- Sistem (admin only) --}}
                        <li class="{{ request()->is('admin/activity-logs*') ? 'mm-active' : '' }}">
                            <a href="/admin/activity-logs" aria-expanded="false"><i class="fa fa-history"></i><span class="nav-text">Audit Log</span></a>
                        </li>
                        @endif

                        @if(auth()->user()->isInstructor())
                        {{-- Instructor menu --}}
                        <li class="{{ request()->is('admin/instructor-dashboard') ? 'mm-active' : '' }}">
                            <a href="{{ route('instructor.dashboard') }}" aria-expanded="false"><i class="fa fa-dashboard"></i><span class="nav-text">Dashboard</span></a>
                        </li>
                        <li class="{{ request()->is('admin/my-courses*') ? 'mm-active' : '' }}">
                            <a href="{{ route('instructor.courses.index') }}" aria-expanded="false"><i class="fa fa-book"></i><span class="nav-text">My Courses</span></a>
                        </li>
                        @endif

                        @if(auth()->user()->isReviewer())
                        {{-- Reviewer menu --}}
                        <li class="{{ request()->is('admin/reviewer-dashboard') ? 'mm-active' : '' }}">
                            <a href="{{ route('reviewer.dashboard') }}" aria-expanded="false"><i class="fa fa-dashboard"></i><span class="nav-text">Dashboard</span></a>
                        </li>
                        <li class="{{ request()->is('admin/content-reviews*') ? 'mm-active' : '' }}">
                            <a href="{{ route('reviewer.index') }}" aria-expanded="false"><i class="fa fa-check-circle"></i><span class="nav-text">Review Queue</span></a>
                        </li>
                        @endif
                    </ul>
                </div>
                <button type="button" class="menu-scroll-arrow scroll-right" id="menuScrollRight">&#10095;</button>
            </div>
        </div>

        <!--Content body-->
        <div class="content-body">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script src="{{ asset('focus/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('focus/js/quixnav-init.js') }}"></script>
    <script src="{{ asset('focus/js/custom.min.js') }}"></script>
    <!-- Fix: Dropdown positioning + prevent MetisMenu click toggle -->
    <script>
    $(document).ready(function(){
        var $dropdowns = $('#menu > li > ul.nav-dropdown');

        // Remove MetisMenu's classes/styles so CSS controls visibility
        $dropdowns.removeClass('mm-collapse mm-show').removeAttr('style');

        // Prevent MetisMenu from toggling submenus on click (desktop hover handles it)
        // On mobile: use tap to toggle dropdowns
        var isTouchDevice = ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);

        $('#menu > li > a.has-arrow').off('click').on('click', function(e){
            e.preventDefault();
            e.stopPropagation();
            if (isTouchDevice || window.innerWidth <= 767) {
                var $parent = $(this).parent('li');
                var wasOpen = $parent.hasClass('mobile-open');
                // Close all other open dropdowns
                $('#menu > li.mobile-open').removeClass('mobile-open');
                if (!wasOpen) {
                    $parent.addClass('mobile-open');
                    // Reposition dropdown
                    var $ul = $parent.children('ul.nav-dropdown');
                    if ($ul.length) {
                        var rect = $parent[0].getBoundingClientRect();
                        $ul.css({ top: rect.bottom + 'px', left: Math.min(rect.left, window.innerWidth - 180) + 'px' });
                    }
                }
            }
        });

        // Close mobile dropdown when tapping outside
        $(document).on('click touchstart', function(e){
            if (!$(e.target).closest('#menu').length) {
                $('#menu > li.mobile-open').removeClass('mobile-open');
            }
        });

        // Position fixed dropdowns below their parent li
        function positionDropdowns() {
            $dropdowns.each(function(){
                var $ul = $(this);
                var $li = $ul.parent('li');
                var rect = $li[0].getBoundingClientRect();
                $ul.css({
                    top: rect.bottom + 'px',
                    left: rect.left + 'px'
                });
            });
        }

        // Reposition on hover (in case of scroll)
        $('#menu > li.nav-group').on('mouseenter', function(){
            var $ul = $(this).children('ul.nav-dropdown');
            if ($ul.length) {
                var rect = this.getBoundingClientRect();
                $ul.css({
                    top: rect.bottom + 'px',
                    left: rect.left + 'px'
                });
            }
        });

        positionDropdowns();
        $(window).on('resize scroll', positionDropdowns);
        $('#menuScrollArea').on('scroll', positionDropdowns);
    });
    </script>
    <script src="{{ asset('focus/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('focus/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>if(typeof Swal==='undefined'){document.write('<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"><\/script>')}</script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Select2 global init -->
    <script>
    $(document).ready(function(){
        $('select.form-control').select2({ width: '100%', placeholder: function(){ return $(this).find('option:first').text(); }, allowClear: true });
    });
    // Re-init Select2 on dynamically added selects
    window.initSelect2 = function(container) {
        $(container).find('select.form-control').select2({ width: '100%', allowClear: true });
    };
    </script>

    <!-- SweetAlert2 Toast for flash messages -->
    <script>
    $(document).ready(function(){
        @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '{{ session("success") }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
        @endif

        @if($errors->any())
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '{!! implode("<br>", $errors->all()) !!}',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
        });
        @endif
    });

    // SweetAlert2 delete confirmation
    function confirmDelete(formEl) {
        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                formEl.submit();
            }
        });
        return false;
    }
    </script>

    <!-- Rupiah formatting -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        function formatRp(num) {
            if (!num) return '';
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        }
        function rawNum(str) {
            return (str + '').replace(/[^\d]/g, '');
        }

        document.querySelectorAll('[data-rupiah]').forEach(function(el) {
            var num = parseFloat(el.value);
            if (!isNaN(num) && num > 0) el.value = formatRp(Math.round(num));

            el.addEventListener('input', function() {
                var r = rawNum(this.value);
                var n = r ? parseInt(r) : 0;
                this.value = n > 0 ? formatRp(n) : '';
            });
        });

        document.querySelectorAll('form').forEach(function(form) {
            form.addEventListener('submit', function() {
                this.querySelectorAll('[data-rupiah]').forEach(function(el) {
                    el.value = rawNum(el.value) || '0';
                });
            });
        });
    });
    </script>
    <!-- Page loading bar on navigation -->
    <script>
    (function(){
        var loader = document.getElementById('page-loader');
        // Show loading bar when clicking any link
        document.addEventListener('click', function(e) {
            var link = e.target.closest('a[href]');
            if (link && link.href && !link.href.startsWith('javascript') && !link.href.startsWith('#') && !link.hasAttribute('data-toggle') && link.target !== '_blank') {
                loader.className = '';
                loader.style.width = '0';
                void loader.offsetWidth; // force reflow
                loader.className = 'loading';
            }
        });
        // Show on form submit
        document.addEventListener('submit', function() {
            loader.className = '';
            loader.style.width = '0';
            void loader.offsetWidth;
            loader.className = 'loading';
        });
        // Finish on page load
        window.addEventListener('load', function() {
            loader.className = 'done';
        });
    })();
    </script>
    <!-- Horizontal menu scroll arrows -->
    <script>
    (function(){
        var area = document.getElementById('menuScrollArea');
        var btnL = document.getElementById('menuScrollLeft');
        var btnR = document.getElementById('menuScrollRight');
        if (!area || !btnL || !btnR) return;

        function getMenuItems() {
            return area.querySelectorAll('.metismenu > li');
        }

        function updateArrows() {
            btnL.classList.toggle('hidden', area.scrollLeft <= 5);
            btnR.classList.toggle('hidden', area.scrollLeft + area.clientWidth >= area.scrollWidth - 5);
        }

        // Scroll right: find next hidden menu item and scroll to it
        btnR.addEventListener('click', function(){
            var items = getMenuItems();
            var areaRight = area.scrollLeft + area.clientWidth;
            for (var i = 0; i < items.length; i++) {
                var itemRight = items[i].offsetLeft + items[i].offsetWidth;
                if (itemRight > areaRight + 5) {
                    area.scrollTo({ left: items[i].offsetLeft, behavior: 'smooth' });
                    return;
                }
            }
            // Fallback: scroll to end
            area.scrollTo({ left: area.scrollWidth, behavior: 'smooth' });
        });

        // Scroll left: find previous hidden menu item and scroll to show it
        btnL.addEventListener('click', function(){
            var items = getMenuItems();
            var areaLeft = area.scrollLeft;
            for (var i = items.length - 1; i >= 0; i--) {
                if (items[i].offsetLeft < areaLeft - 5) {
                    // Scroll so this item is at the left edge
                    var targetScroll = items[i].offsetLeft - 40;
                    area.scrollTo({ left: Math.max(0, targetScroll), behavior: 'smooth' });
                    return;
                }
            }
            // Fallback: scroll to start
            area.scrollTo({ left: 0, behavior: 'smooth' });
        });

        area.addEventListener('scroll', updateArrows);
        window.addEventListener('resize', updateArrows);
        setTimeout(updateArrows, 500);
    })();
    </script>
    <!-- Global: loading spinner on all submit buttons -->
    <script>
    document.addEventListener('submit', function(e) {
        var form = e.target;
        if (form.tagName !== 'FORM') return;
        // Skip delete forms (they use SweetAlert)
        if (form.getAttribute('onsubmit')) return;
        var btn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!btn || btn.disabled) return;
        btn.disabled = true;
        var orig = btn.innerHTML;
        btn.dataset.originalText = orig;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
        // Re-enable after 15s timeout (in case of error)
        setTimeout(function() { btn.disabled = false; btn.innerHTML = orig; }, 15000);
    });
    </script>
    @stack('scripts')
</body>
</html>
