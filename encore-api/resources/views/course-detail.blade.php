<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} - EduGaeni</title>
    <meta name="description" content="{{ Str::limit(strip_tags($course->desc), 160) }}">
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

        *:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        @include('partials.navbar-css')

        /* ==================== BREADCRUMB ==================== */
        .breadcrumb {
            padding: 100px 0 0;
        }
        .breadcrumb-inner {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 16px 0;
            font-size: 14px;
            color: var(--gray-400);
        }
        .breadcrumb-inner a {
            color: var(--gray-500);
            text-decoration: none;
            transition: color 0.2s;
        }
        .breadcrumb-inner a:hover { color: var(--primary); }
        .breadcrumb-inner .separator { color: var(--gray-400); }
        .breadcrumb-inner .current { color: var(--dark); font-weight: 500; }

        /* ==================== HERO THUMBNAIL ==================== */
        .hero-thumb {
            width: 100%;
            height: 400px;
            border-radius: 20px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--gray-100) 100%);
            margin-bottom: 32px;
        }
        .hero-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hero-thumb-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero-thumb-placeholder svg { width: 120px; height: 120px; opacity: 0.15; }

        /* ==================== TWO COLUMN LAYOUT ==================== */
        .detail-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 40px;
            align-items: start;
        }

        /* ==================== MAIN CONTENT ==================== */
        .course-badges {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-category {
            background: var(--primary-alpha);
            color: var(--primary-text);
        }
        .badge-level {
            background: var(--gray-100);
            color: var(--gray-500);
            text-transform: capitalize;
        }
        .badge-certificate {
            background: #fef3c7;
            color: #92400e;
        }

        .course-title {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.3;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .course-info-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
            font-size: 14px;
            color: var(--gray-500);
        }
        .course-info-row .info-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .course-info-row .stars { color: var(--star); letter-spacing: 1px; font-size: 16px; }
        .course-info-row .score { font-weight: 700; color: var(--dark); }
        .course-info-row .divider {
            width: 1px;
            height: 16px;
            background: var(--gray-200);
        }
        .course-info-row svg { width: 16px; height: 16px; flex-shrink: 0; }

        /* Description */
        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 12px;
        }
        .course-desc {
            font-size: 15px;
            color: var(--gray-500);
            line-height: 1.8;
            margin-bottom: 32px;
        }
        .course-desc.collapsed {
            max-height: 120px;
            overflow: hidden;
            position: relative;
        }
        .course-desc.collapsed::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: linear-gradient(transparent, var(--white));
        }
        .toggle-desc {
            background: none;
            border: none;
            color: var(--primary);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            padding: 0;
            margin-bottom: 32px;
            font-family: inherit;
        }
        .toggle-desc:hover { color: var(--primary-dark); }

        /* Instructor Cards */
        .instructor-section { margin-bottom: 32px; }
        .instructor-card {
            display: flex;
            gap: 16px;
            padding: 20px;
            background: var(--gray-100);
            border-radius: 16px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: background 0.2s;
        }
        .instructor-card:hover { background: var(--primary-lighter); }
        .instructor-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            flex-shrink: 0;
            overflow: hidden;
        }
        .instructor-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .instructor-info h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 2px;
        }
        .instructor-info .role {
            font-size: 13px;
            color: var(--primary-text);
            font-weight: 500;
            margin-bottom: 4px;
        }
        .instructor-info .bio {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Tabs */
        .tabs {
            margin-bottom: 24px;
            border-bottom: 2px solid var(--gray-200);
        }
        .tab-list {
            display: flex;
            gap: 0;
        }
        .tab-btn {
            padding: 14px 24px;
            background: none;
            border: none;
            font-size: 15px;
            font-weight: 600;
            color: var(--gray-400);
            cursor: pointer;
            position: relative;
            font-family: inherit;
            transition: color 0.2s;
        }
        .tab-btn:hover { color: var(--gray-700); }
        .tab-btn.active { color: var(--primary); }
        .tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary);
            border-radius: 2px 2px 0 0;
        }
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* Material List */
        .material-section {
            margin-bottom: 24px;
        }
        .material-section-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--dark);
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-200);
            margin-bottom: 4px;
        }
        .material-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        .material-item:last-child { border-bottom: none; }
        .material-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .material-icon.video { background: #ede9fe; color: #7c3aed; }
        .material-icon.quiz { background: #fef3c7; color: #d97706; }
        .material-icon svg { width: 18px; height: 18px; }
        .material-info { flex: 1; }
        .material-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--dark);
        }
        .material-meta {
            font-size: 12px;
            color: var(--gray-400);
            margin-top: 2px;
        }
        .material-lock {
            color: var(--gray-400);
        }
        .material-lock svg { width: 16px; height: 16px; }

        /* Reviews */
        .review-card {
            padding: 20px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        .review-card:last-child { border-bottom: none; }
        .review-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
        }
        .review-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary-text);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .review-user-info { flex: 1; }
        .review-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--dark);
        }
        .review-date {
            font-size: 12px;
            color: var(--gray-400);
        }
        .review-stars {
            color: var(--star);
            font-size: 14px;
            letter-spacing: 1px;
        }
        .review-comment {
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.6;
        }
        .no-reviews {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray-400);
            font-size: 14px;
        }

        /* ==================== SIDEBAR ==================== */
        .sidebar {
            position: sticky;
            top: 96px;
        }
        .sidebar-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }
        .sidebar-thumb {
            width: 100%;
            background: var(--gray-100);
            overflow: hidden;
        }
        .sidebar-thumb:has(img), .sidebar-thumb:has(.sidebar-thumb-placeholder) {
            height: 200px;
        }
        .sidebar-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .sidebar-thumb-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-thumb-placeholder svg { width: 60px; height: 60px; opacity: 0.15; }
        .sidebar-body {
            padding: 24px;
        }
        .sidebar-price {
            margin-bottom: 20px;
        }
        .price-current {
            font-size: 32px;
            font-weight: 800;
            color: var(--dark);
        }
        .price-original {
            font-size: 16px;
            color: var(--gray-400);
            text-decoration: line-through;
            margin-left: 10px;
        }
        .price-discount {
            display: inline-block;
            padding: 3px 10px;
            background: #fef2f2;
            color: #dc2626;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            margin-left: 8px;
        }
        .price-free {
            font-size: 32px;
            font-weight: 800;
            color: #22c55e;
        }
        .btn-buy {
            display: block;
            width: 100%;
            padding: 16px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 12px;
        }
        .btn-buy:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,190,207,0.35); }
        .btn-play {
            display: block;
            width: 100%;
            padding: 14px;
            background: var(--white);
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 20px;
        }
        .btn-play:hover { background: var(--primary-lighter); }
        .sidebar-info {
            list-style: none;
        }
        .sidebar-info li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-100);
            font-size: 14px;
            color: var(--gray-500);
        }
        .sidebar-info li:last-child { border-bottom: none; }
        .sidebar-info li svg { width: 20px; height: 20px; flex-shrink: 0; color: var(--primary); }
        .sidebar-info li strong { color: var(--dark); margin-left: auto; font-weight: 600; }

        /* ==================== INSTRUCTOR MODAL ==================== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: flex-end;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal-sheet {
            background: var(--white);
            border-radius: 24px 24px 0 0;
            width: 100%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            padding: 32px 24px;
            animation: slideUp 0.3s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .modal-handle {
            width: 40px;
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            margin: 0 auto 24px;
        }
        .modal-instructor-header {
            display: flex;
            gap: 16px;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: var(--primary);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 700;
            flex-shrink: 0;
            overflow: hidden;
        }
        .modal-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .modal-instructor-name {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark);
        }
        .modal-instructor-role {
            font-size: 14px;
            color: var(--primary-text);
            font-weight: 500;
        }
        .modal-section {
            margin-bottom: 20px;
        }
        .modal-section h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .modal-section p {
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.7;
        }
        .modal-close {
            display: block;
            width: 100%;
            padding: 14px;
            background: var(--gray-100);
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            color: var(--gray-700);
            cursor: pointer;
            font-family: inherit;
            margin-top: 8px;
        }
        .modal-close:hover { background: var(--gray-200); }

        /* ==================== MOBILE STICKY BOTTOM BAR ==================== */
        .mobile-bottom-bar {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: var(--white);
            border-top: 1px solid var(--gray-200);
            padding: 12px 20px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.08);
        }
        .mobile-bottom-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .mobile-price-area .price-current { font-size: 22px; }
        .mobile-price-area .price-original { font-size: 13px; margin-left: 6px; }
        .mobile-price-area .price-free { font-size: 22px; }
        .mobile-btn-buy {
            padding: 12px 28px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
            white-space: nowrap;
            transition: background 0.2s;
        }
        .mobile-btn-buy:hover { background: var(--primary-dark); }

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
        .footer-brand .tagline { font-size: 14px; font-weight: 600; color: var(--dark); margin-bottom: 8px; }
        .footer-brand p { font-size: 13px; color: var(--gray-500); line-height: 1.6; max-width: 280px; }
        .footer-col h3 { font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom: 16px; }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 8px; }
        .footer-col ul li a { font-size: 13px; color: var(--gray-500); text-decoration: none; transition: color 0.2s; }
        .footer-col ul li a:hover { color: var(--primary); }
        .footer-bottom { border-top: 1px solid var(--gray-200); padding-top: 20px; text-align: center; font-size: 13px; color: var(--gray-400); }

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .detail-layout {
                grid-template-columns: 1fr 320px;
                gap: 28px;
            }
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .hero-thumb { height: 220px; border-radius: 16px; }
            .course-title { font-size: 24px; }
            .detail-layout {
                grid-template-columns: 1fr;
            }
            .sidebar { display: none; }
            .mobile-bottom-bar { display: block; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .footer { padding-bottom: 90px; }
        }

        @media (max-width: 480px) {
            .footer-grid { grid-template-columns: 1fr; }
            .course-info-row { gap: 12px; }
        }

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

    @php
        $rating = round($course->reviews_avg_rating ?? 0, 1);
        $fullStars = floor($rating);
        $starsHtml = str_repeat('&#9733;', $fullStars) . str_repeat('&#9734;', 5 - $fullStars);
        $totalMinutes = (int) ($course->total_duration_minutes ?? 0);
        $durationText = \App\Models\Course::formatDuration($totalMinutes);
        $materialCount = $course->materials->count();
        $sections = $course->materials->groupBy('section');
        $hasDiscount = $course->discount_price && $course->discount_price < $course->price;
        $isFree = $course->price <= 0;
        $discountPercent = $hasDiscount ? round((1 - $course->discount_price / $course->price) * 100) : 0;
    @endphp

    <!-- NAVBAR -->
    @include('partials.navbar', ['active' => 'kursus'])

    <!-- BREADCRUMB -->
    <section class="breadcrumb">
        <div class="container">
            <div class="breadcrumb-inner">
                <a href="/">Home</a>
                <span class="separator">/</span>
                <a href="/courses">Kursus</a>
                <span class="separator">/</span>
                <span class="current">{{ Str::limit($course->title, 50) }}</span>
            </div>
        </div>
    </section>

    <!-- HERO THUMBNAIL / VIDEO PREVIEW -->
    <section class="container">
        <div class="hero-thumb fade-up">
            @if($course->thumbnail)
                <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}">
            @else
                <div class="hero-thumb-placeholder">
                    <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="35" cy="45" r="20" fill="#ddd"/><circle cx="65" cy="45" r="20" fill="#e5e5e5"/><path d="M25 70 Q50 45 75 70" stroke="#ccc" fill="none" stroke-width="3"/></svg>
                </div>
            @endif
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="container" style="padding-bottom: 80px;">
        <div class="detail-layout">
            <!-- LEFT COLUMN -->
            <div class="main-content fade-up">
                <!-- Badges -->
                <div class="course-badges">
                    @if($course->typeCourse)
                        <span class="badge badge-category">{{ $course->typeCourse->name }}</span>
                    @endif
                    @if($course->level)
                        <span class="badge badge-level">{{ $course->level }}</span>
                    @endif
                    @if($course->certificate)
                        <span class="badge badge-certificate">Sertifikat</span>
                    @endif
                </div>

                <!-- Title -->
                <h1 class="course-title">{{ $course->title }}</h1>

                <!-- Info Row -->
                <div class="course-info-row">
                    <div class="info-item">
                        <span class="stars">{!! $starsHtml !!}</span>
                        <span class="score">{{ $rating > 0 ? $rating : '-' }}</span>
                        <span>({{ $course->reviews_count }} ulasan)</span>
                    </div>
                    <span class="divider"></span>
                    <div class="info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <span>{{ $durationText }}</span>
                    </div>
                    <span class="divider"></span>
                    <div class="info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" /></svg>
                        <span>{{ $materialCount }} materi</span>
                    </div>
                </div>

                <!-- Description -->
                <h2 class="section-title">Deskripsi</h2>
                <div class="course-desc collapsed" id="courseDesc">
                    {!! nl2br(e($course->desc)) !!}
                </div>
                <button class="toggle-desc" id="toggleDesc" onclick="toggleDescription()">Tampilkan selengkapnya</button>

                <!-- Instructors -->
                @if($course->instructors->count())
                <div class="instructor-section">
                    <h2 class="section-title">Instruktur</h2>
                    @foreach($course->instructors as $instructor)
                    <div class="instructor-card" onclick="openInstructorModal({{ $instructor->id }})">
                        <div class="instructor-avatar">
                            @if($instructor->avatar)
                                <img src="{{ $instructor->avatar }}" alt="{{ $instructor->name }}">
                            @else
                                {{ strtoupper(substr($instructor->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="instructor-info">
                            <h4>{{ $instructor->name }}</h4>
                            @if($instructor->role)
                                <div class="role">{{ $instructor->role }}</div>
                            @endif
                            @if($instructor->bio)
                                <div class="bio">{{ $instructor->bio }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif

                <!-- Tabs -->
                <div class="tabs">
                    <div class="tab-list">
                        <button class="tab-btn active" data-tab="materials" onclick="switchTab('materials')">Materi Kursus</button>
                        <button class="tab-btn" data-tab="reviews" onclick="switchTab('reviews')">Ulasan ({{ $course->reviews_count }})</button>
                    </div>
                </div>

                <!-- Materials Tab -->
                <div class="tab-panel active" id="tab-materials">
                    @if($sections->count())
                        @php $materialIndex = 0; $totalMaterials = $course->materials->count(); @endphp
                        @foreach($sections as $sectionName => $materials)
                        <div class="material-section">
                            @if($sectionName)
                                <div class="material-section-title">{{ $sectionName }}</div>
                            @endif
                            @foreach($materials as $material)
                            @php $materialIndex++; @endphp
                            <div class="material-item" @if($materialIndex > 5) style="display:none;" data-extra-material @endif>
                                <div class="material-icon {{ $material->type }}">
                                    @if($material->type === 'quiz')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" /></svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" /></svg>
                                    @endif
                                </div>
                                <div class="material-info">
                                    <div class="material-name">{{ $material->name }}</div>
                                    <div class="material-meta">
                                        @if($material->type === 'quiz' && $material->quiz)
                                            Kuis
                                        @elseif($material->video)
                                            {{ $material->video->duration ? \App\Models\Course::formatDuration($material->video->duration) : 'Video' }}
                                        @endif
                                    </div>
                                </div>
                                <div class="material-lock">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endforeach
                        @if($totalMaterials > 5)
                        <button id="showMoreMaterials" onclick="toggleMaterials()" style="width:100%;padding:14px;border:1.5px solid var(--gray-200);border-radius:12px;background:var(--white);font-size:14px;font-weight:600;color:var(--primary-text);cursor:pointer;margin-top:12px;font-family:inherit;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                            Lihat semua {{ $totalMaterials }} materi
                        </button>
                        @endif
                    @else
                        <div class="no-reviews">Belum ada materi untuk kursus ini.</div>
                    @endif
                </div>

                <!-- Reviews Tab -->
                <div class="tab-panel" id="tab-reviews">
                    {{-- Review Form (only for purchased users who haven't reviewed) --}}
                    @if($canReview ?? false)
                    <div style="background:var(--primary-lighter);border:1.5px solid var(--primary-light);border-radius:16px;padding:24px;margin-bottom:24px;">
                        <h3 style="font-size:16px;font-weight:700;color:var(--dark);margin-bottom:16px;">Tulis Ulasan</h3>
                        <form method="POST" action="{{ route('courses.review', $course) }}">
                            @csrf
                            <div style="margin-bottom:16px;">
                                <label style="display:block;font-size:14px;font-weight:600;color:var(--gray-700);margin-bottom:8px;">Rating</label>
                                <div id="starRating" style="display:flex;gap:6px;cursor:pointer;">
                                    @for($i = 1; $i <= 5; $i++)
                                    <span data-star="{{ $i }}" onclick="setRating({{ $i }})" onmouseover="hoverRating({{ $i }})" onmouseout="resetHover()" style="font-size:32px;color:var(--gray-200);transition:color 0.15s;user-select:none;">&#9733;</span>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="0" required>
                            </div>
                            <div style="margin-bottom:16px;">
                                <label for="reviewComment" style="display:block;font-size:14px;font-weight:600;color:var(--gray-700);margin-bottom:8px;">Komentar <span style="font-size:12px;color:var(--gray-400);font-weight:400;">(opsional)</span></label>
                                <textarea id="reviewComment" name="comment" rows="3" placeholder="Ceritakan pengalaman belajar kamu..." style="width:100%;padding:12px 16px;border:1.5px solid var(--gray-200);border-radius:12px;font-size:14px;font-family:inherit;resize:vertical;outline:none;transition:border-color 0.2s;" onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--gray-200)'"></textarea>
                            </div>
                            <button type="submit" id="submitReviewBtn" disabled style="padding:12px 28px;border-radius:12px;font-size:14px;font-weight:600;background:var(--gray-200);color:var(--gray-400);border:none;cursor:not-allowed;font-family:inherit;transition:all 0.2s;">Kirim Ulasan</button>
                        </form>
                    </div>
                    @elseif($userReview ?? false)
                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:16px;padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;gap:12px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#16a34a"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        <span style="font-size:14px;color:#16a34a;font-weight:600;">Kamu sudah memberikan ulasan untuk kursus ini</span>
                    </div>
                    @endif

                    @if($course->reviews->count())
                        @foreach($course->reviews as $review)
                        @php
                            $rStars = str_repeat('&#9733;', $review->rating) . str_repeat('&#9734;', 5 - $review->rating);
                        @endphp
                        <div class="review-card">
                            <div class="review-header">
                                <div class="review-avatar">
                                    {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="review-user-info">
                                    <div class="review-name">{{ $review->user->name ?? 'Pengguna' }}</div>
                                    <div class="review-date">{{ $review->created_at->diffForHumans() }}</div>
                                </div>
                                <div class="review-stars">{!! $rStars !!}</div>
                            </div>
                            @if($review->comment)
                                <div class="review-comment">{{ $review->comment }}</div>
                            @endif
                        </div>
                        @endforeach
                    @else
                        @if(!($canReview ?? false) && !($userReview ?? false))
                        <div class="no-reviews">Belum ada ulasan untuk kursus ini.</div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- SIDEBAR (desktop) -->
            <aside class="sidebar">
                <div class="sidebar-card">
                    <div class="sidebar-thumb">
                        @if($previewYoutubeUrl ?? null)
                            <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;background:#000;">
                                <iframe src="{{ $previewYoutubeUrl }}?rel=0&modestbranding=1&iv_load_policy=3" style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;border-radius:16px 16px 0 0;" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                            </div>
                        @elseif($course->thumbnail)
                            <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}">
                        @else
                            <div class="sidebar-thumb-placeholder">
                                <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="35" cy="45" r="20" fill="#ddd"/><circle cx="65" cy="45" r="20" fill="#e5e5e5"/><path d="M25 70 Q50 45 75 70" stroke="#ccc" fill="none" stroke-width="3"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="sidebar-body">
                        <!-- Price -->
                        <div class="sidebar-price">
                            @if($isFree)
                                <span class="price-free">Gratis</span>
                            @else
                                @if($hasDiscount)
                                    <span class="price-current">Rp {{ number_format($course->discount_price, 0, ',', '.') }}</span>
                                    <span class="price-original">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                                    <span class="price-discount">-{{ $discountPercent }}%</span>
                                @else
                                    <span class="price-current">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                                @endif
                            @endif
                        </div>

                        <!-- CTA Buttons -->
                        @if($hasPurchased ?? false)
                            <a href="{{ route('courses.play', $course) }}" class="btn-buy">Lanjutkan Belajar</a>
                        @elseif($isFree)
                            <a href="{{ route('courses.play', $course) }}" class="btn-buy">Mulai Belajar</a>
                        @else
                            <a href="{{ route('checkout', $course) }}" class="btn-buy">Beli Kursus</a>
                        @endif
                        <a href="{{ route('courses.play', $course) }}" class="btn-play">Preview Kursus</a>

                        <!-- Course Info -->
                        <ul class="sidebar-info">
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" /></svg>
                                Jumlah Materi
                                <strong>{{ $materialCount }}</strong>
                            </li>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Total Durasi
                                <strong>{{ $durationText }}</strong>
                            </li>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                                Level
                                <strong style="text-transform:capitalize;">{{ $course->level ?? '-' }}</strong>
                            </li>
                            @if($course->certificate)
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" /></svg>
                                Sertifikat
                                <strong>Tersedia</strong>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <!-- MOBILE BOTTOM BAR -->
    <div class="mobile-bottom-bar">
        <div class="mobile-bottom-inner">
            <div class="mobile-price-area">
                @if($isFree)
                    <span class="price-free">Gratis</span>
                @else
                    @if($hasDiscount)
                        <span class="price-current">Rp {{ number_format($course->discount_price, 0, ',', '.') }}</span>
                        <span class="price-original">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                    @else
                        <span class="price-current">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                    @endif
                @endif
            </div>
            @if($hasPurchased ?? false)
                <a href="{{ route('courses.play', $course) }}" class="mobile-btn-buy">Lanjutkan Belajar</a>
            @elseif($isFree)
                <a href="{{ route('courses.play', $course) }}" class="mobile-btn-buy">Mulai Belajar</a>
            @else
                <a href="{{ route('checkout', $course) }}" class="mobile-btn-buy">Beli Kursus</a>
            @endif
        </div>
    </div>

    <!-- INSTRUCTOR MODALS -->
    @foreach($course->instructors as $instructor)
    <div class="modal-overlay" id="instructor-modal-{{ $instructor->id }}">
        <div class="modal-sheet">
            <div class="modal-handle"></div>
            <div class="modal-instructor-header">
                <div class="modal-avatar">
                    @if($instructor->avatar)
                        <img src="{{ $instructor->avatar }}" alt="{{ $instructor->name }}">
                    @else
                        {{ strtoupper(substr($instructor->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <div class="modal-instructor-name">{{ $instructor->name }}</div>
                    @if($instructor->role)
                        <div class="modal-instructor-role">{{ $instructor->role }}</div>
                    @endif
                </div>
            </div>
            @if($instructor->bio)
            <div class="modal-section">
                <h4>Tentang</h4>
                <p>{{ $instructor->bio }}</p>
            </div>
            @endif
            @if($instructor->expertise)
            <div class="modal-section">
                <h4>Keahlian</h4>
                <p>{{ $instructor->expertise }}</p>
            </div>
            @endif
            @if($instructor->experience)
            <div class="modal-section">
                <h4>Pengalaman</h4>
                <p>{{ $instructor->experience }}</p>
            </div>
            @endif
            @if($instructor->education)
            <div class="modal-section">
                <h4>Pendidikan</h4>
                <p>{{ $instructor->education }}</p>
            </div>
            @endif
            <button class="modal-close" onclick="closeInstructorModal({{ $instructor->id }})">Tutup</button>
        </div>
    </div>
    @endforeach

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
        // Fade-up observer
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(e) { if (e.isIntersecting) e.target.classList.add('visible'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-up').forEach(function(el) { observer.observe(el); });

        // Description toggle
        function toggleDescription() {
            var desc = document.getElementById('courseDesc');
            var btn = document.getElementById('toggleDesc');
            if (desc.classList.contains('collapsed')) {
                desc.classList.remove('collapsed');
                btn.textContent = 'Tampilkan lebih sedikit';
            } else {
                desc.classList.add('collapsed');
                btn.textContent = 'Tampilkan selengkapnya';
            }
        }

        // Auto-hide toggle if description is short
        (function() {
            var desc = document.getElementById('courseDesc');
            if (desc && desc.scrollHeight <= 120) {
                desc.classList.remove('collapsed');
                document.getElementById('toggleDesc').style.display = 'none';
            }
        })();

        // Tabs
        // Materials toggle
        var materialsExpanded = false;
        function toggleMaterials() {
            materialsExpanded = !materialsExpanded;
            var extras = document.querySelectorAll('[data-extra-material]');
            var btn = document.getElementById('showMoreMaterials');
            extras.forEach(function(el) { el.style.display = materialsExpanded ? '' : 'none'; });
            if (btn) {
                btn.innerHTML = materialsExpanded
                    ? '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" /></svg> Tampilkan lebih sedikit'
                    : '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg> Lihat semua {{ $course->materials->count() }} materi';
            }
        }

        // Star rating
        var selectedRating = 0;
        function setRating(r) {
            selectedRating = r;
            document.getElementById('ratingInput').value = r;
            updateStars(r);
            var btn = document.getElementById('submitReviewBtn');
            if (btn) { btn.disabled = false; btn.style.background = 'var(--primary)'; btn.style.color = '#fff'; btn.style.cursor = 'pointer'; }
        }
        function hoverRating(r) { updateStars(r); }
        function resetHover() { updateStars(selectedRating); }
        function updateStars(r) {
            var stars = document.querySelectorAll('#starRating span');
            stars.forEach(function(s) {
                s.style.color = parseInt(s.dataset.star) <= r ? 'var(--star)' : 'var(--gray-200)';
            });
        }

        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(function(btn) {
                btn.classList.toggle('active', btn.dataset.tab === tab);
            });
            document.querySelectorAll('.tab-panel').forEach(function(panel) {
                panel.classList.toggle('active', panel.id === 'tab-' + tab);
            });
        }

        // Instructor modal
        function openInstructorModal(id) {
            document.getElementById('instructor-modal-' + id).classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeInstructorModal(id) {
            document.getElementById('instructor-modal-' + id).classList.remove('active');
            document.body.style.overflow = '';
        }

        // Close modal on overlay click
        document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    overlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });

    </script>

@include('partials.cookie-consent')
    @include('partials.navbar-js')
</body>
</html>
