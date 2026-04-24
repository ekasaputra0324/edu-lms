<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduGaeni - Educate to Elevate</title>
    <meta name="description" content="Platform belajar online terlengkap. Akses kursus kapan saja, di mana saja dengan EduGaeni.">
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

        .text-center { text-align: center; }

        /* ==================== SKIP LINK ==================== */
        .skip-link {
            position: absolute;
            top: -100px;
            left: 16px;
            background: var(--primary);
            color: var(--white);
            padding: 12px 24px;
            border-radius: 0 0 8px 8px;
            font-weight: 600;
            font-size: 14px;
            z-index: 9999;
            text-decoration: none;
            transition: top 0.2s;
        }
        .skip-link:focus {
            top: 0;
        }

        /* ==================== FOCUS STYLES ==================== */
        *:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }
        .btn:focus-visible,
        .store-btn:focus-visible,
        .explore-tab:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
            box-shadow: 0 0 0 4px rgba(0, 190, 207, 0.25);
        }

        @include('partials.navbar-css')
        .btn-outline {
            background: transparent;
            color: var(--primary-text);
            border: 2px solid var(--primary);
        }
        .btn-outline:hover { background: var(--primary); color: var(--white); }
        .btn-white { background: var(--white); color: var(--primary); }
        .btn-white:hover { background: var(--gray-100); }
        .btn-dark { background: var(--dark); color: var(--white); }
        .btn-dark:hover { background: #111; }

        /* ==================== HERO ==================== */
        .hero {
            padding: 100px 0 0;
            background: var(--white);
            overflow: hidden;
        }
        .hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            min-height: 520px;
        }
        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 0;
            padding-right: 48px;
        }
        .hero h1 {
            font-size: 58px;
            font-weight: 800;
            line-height: 1.08;
            color: var(--dark);
            margin-bottom: 24px;
            letter-spacing: -2px;
        }
        .hero h1 em {
            font-style: normal;
            color: var(--primary);
            position: relative;
        }
        .hero-text p {
            font-size: 16px;
            color: var(--gray-500);
            line-height: 1.7;
            margin-bottom: 36px;
            max-width: 440px;
        }
        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 0;
        }
        .hero-buttons .btn-primary {
            padding: 16px 36px;
            font-size: 16px;
            font-weight: 700;
            border-radius: 14px;
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 16px rgba(0,190,207,0.3);
        }
        .hero-buttons .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 6px 24px rgba(0,190,207,0.4);
            transform: translateY(-2px);
        }
        .hero-buttons .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border: 2px solid var(--gray-200);
            border-radius: 14px;
            color: var(--dark);
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            transition: all 0.2s;
            background: transparent;
        }
        .hero-buttons .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary);
        }
        .hero-buttons .btn-outline .play-icon {
            width: 32px; height: 32px;
            border-radius: 50%;
            border: 2px solid var(--dark);
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .hero-buttons .btn-outline:hover .play-icon {
            border-color: var(--primary);
        }
        .hero-right {
            position: relative;
            min-height: 420px;
            margin-bottom: 48px;
        }
        .hero-right img, .hero-right svg.hero-art {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 24px;
        }
        /* Abstract 3D-style SVG art */
        .hero-art-wrap {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Circular "Learn More" badge */
        .hero-scroll-badge {
            position: absolute;
            bottom: -28px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 5;
            width: 80px; height: 80px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .hero-scroll-badge svg.rotating-text {
            position: absolute;
            width: 80px; height: 80px;
            animation: spin-slow 12s linear infinite;
        }
        .hero-scroll-badge .arrow-down {
            width: 20px; height: 20px;
            color: var(--dark);
        }
        @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        /* Stats bar */
        .hero-stats {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            border-top: 1px solid var(--gray-100);
            margin-top: 16px;
        }
        .hero-stat {
            padding: 28px 0;
            text-align: center;
        }
        .hero-stat:not(:last-child) {
            border-right: 1px solid var(--gray-100);
        }
        .hero-stat-value {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            letter-spacing: -1px;
        }
        .hero-stat-label {
            font-size: 14px;
            color: var(--gray-500);
            margin-top: 4px;
        }

        /* Marquee */
        .hero-marquee {
            background: var(--primary);
            padding: 16px 0;
            overflow: hidden;
            white-space: nowrap;
        }
        .hero-marquee-track {
            display: inline-flex;
            animation: marquee-scroll 20s linear infinite;
        }
        .hero-marquee-item {
            font-size: 20px;
            font-weight: 700;
            color: var(--white);
            padding: 0 24px;
            display: inline-flex;
            align-items: center;
            gap: 24px;
        }
        .hero-marquee-item::after {
            content: '✦';
            font-size: 14px;
            opacity: 0.7;
        }
        @keyframes marquee-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ==================== LOGO BAR ==================== */
        .logo-bar {
            padding: 48px 0;
            background: var(--white);
        }
        .logo-bar p {
            text-align: center;
            font-size: 14px;
            color: var(--gray-400);
            margin-bottom: 28px;
        }
        .logo-list {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 48px;
            flex-wrap: wrap;
        }
        .logo-item {
            font-size: 22px;
            font-weight: 800;
            color: var(--gray-400);
            letter-spacing: 2px;
            text-transform: uppercase;
            white-space: nowrap;
            opacity: 0.6;
        }
        .logo-item.normal-case {
            text-transform: none;
            letter-spacing: 0;
        }
        .logo-item-img {
            height: 36px;
            max-width: 120px;
            object-fit: contain;
            opacity: 0.6;
            filter: grayscale(100%);
            transition: opacity 0.3s, filter 0.3s;
        }
        .logo-item-img:hover {
            opacity: 1;
            filter: grayscale(0%);
        }
        @media (max-width: 768px) {
            .logo-list { gap: 24px; }
            .logo-item { font-size: 16px; }
        }

        /* ==================== SECTION COMMON ==================== */
        .section { padding: 80px 0; }
        .section-alt { background: var(--primary-lighter); }

        /* Keunggulan / Experience */
        .xp-layout {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 56px;
            align-items: start;
        }
        .xp-label {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 16px;
        }
        .xp-heading {
            font-size: 38px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }
        .xp-heading span {
            color: var(--primary);
        }
        .xp-desc {
            font-size: 16px;
            color: var(--gray-500);
            line-height: 1.7;
            margin-bottom: 40px;
        }
        .xp-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 28px;
            background: var(--primary);
            color: #fff;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }
        .xp-cta:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        .xp-bento {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .xp-card {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
            border: 1px solid var(--gray-100);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .xp-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.08);
        }
        .xp-card-lg {
            grid-column: span 2;
        }
        .xp-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .xp-card h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .xp-card p {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.6;
        }
        .xp-card-visual {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
        }
        .xp-progress-bar {
            flex: 1;
            height: 8px;
            background: var(--gray-100);
            border-radius: 99px;
            overflow: hidden;
        }
        .xp-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: 99px;
        }
        .xp-card-visual span {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            white-space: nowrap;
        }
        .xp-card-platforms {
            display: flex;
            gap: 12px;
            margin-top: 14px;
        }
        .xp-platform {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-500);
            background: var(--gray-100);
            padding: 6px 12px;
            border-radius: 8px;
        }
        .section-title {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            text-align: center;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }
        .section-subtitle {
            font-size: 16px;
            color: var(--gray-500);
            text-align: center;
            max-width: 580px;
            margin: 0 auto 48px;
            line-height: 1.7;
        }

        /* ==================== EXPLORE COURSES ==================== */
        .explore-wrapper {
            position: relative;
            padding-bottom: 20px;
        }
        .explore-layout {
            position: relative;
        }
        .explore-rows {
            display: flex;
            flex-direction: column;
            gap: 18px;
            overflow: hidden;
        }
        .explore-row {
            display: flex;
            gap: 18px;
            width: max-content;
        }
        .explore-row .course-card {
            width: 320px;
            flex-shrink: 0;
        }
        .explore-row.slide-right {
            animation: slideRight 25s linear infinite;
        }
        .explore-row.slide-left {
            animation: slideLeft 25s linear infinite;
        }
        @keyframes slideRight {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }
        @keyframes slideLeft {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .explore-featured-wrap {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-3deg);
            z-index: 10;
        }
        .course-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 16px;
            position: relative;
            display: flex;
            flex-direction: column;
        }
        .course-card.side {
            opacity: 0.55;
            z-index: 1;
        }
        .course-card.featured {
            width: 380px;
            border: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            opacity: 1;
            z-index: 10;
            transition: transform 0.3s ease;
        }
        .course-card.featured.pop {
            transform: scale(1.03);
        }
        .cc-thumb {
            width: 100%;
            height: 110px;
            border-radius: 12px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .cc-thumb svg { width: 80px; height: 80px; opacity: 0.18; }
        .course-card.featured .cc-thumb {
            height: 130px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }
        .course-card.featured .cc-thumb svg { opacity: 0.25; fill: white; width: 80px; height: 80px; }
        .cc-badge {
            display: inline-block;
            padding: 3px 10px;
            background: var(--primary-alpha);
            color: var(--primary-text);
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .cc-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .course-card.featured .cc-title { font-size: 16px; }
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
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .cc-author {
            border-top: 1px solid var(--gray-200);
            padding-top: 8px;
            margin-bottom: 14px;
        }
        .cc-author-name { font-size: 13px; font-weight: 700; color: var(--dark); }
        .cc-author-role { font-size: 12px; color: var(--gray-400); }
        .cc-cta {
            display: block;
            text-align: center;
            padding: 10px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            margin-top: auto;
            transition: background 0.2s;
        }
        .cc-cta:hover { background: var(--primary-dark); }
        .explore-tabs {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 36px;
            flex-wrap: wrap;
        }
        .explore-tab {
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            background: var(--gray-100);
            color: var(--gray-500);
            transition: all 0.2s;
        }
        .explore-tab.active {
            background: var(--primary);
            color: var(--white);
        }
        @media (max-width: 768px) {
            .explore-row .course-card { width: 260px; }
            .explore-featured-wrap { position: relative; top: auto; left: auto; transform: none; margin: 18px auto; }
            .course-card.featured { width: 100%; }
            .course-card.side { opacity: 1; }
        }

        /* ==================== STEPS ==================== */
        .steps-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            border: 1px solid var(--gray-200);
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }
        .steps-badge::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--primary);
            border-radius: 50%;
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .step-card {
            background: var(--white);
            border-radius: 24px;
            border: 1px solid rgba(0,0,0,0.06);
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            padding: 32px 28px;
            text-align: left;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .step-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(0,0,0,0.08);
        }
        .step-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .step-num {
            width: 42px;
            height: 42px;
            min-width: 42px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }
        .step-header-line {
            flex: 1;
            height: 1px;
            background: var(--gray-200);
        }
        .step-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .step-card > p {
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .step-mockup {
            background: var(--primary-lighter);
            border-radius: 16px;
            border: 1px solid rgba(0,190,207,0.1);
            padding: 18px;
            margin-bottom: 16px;
            flex: 1;
        }
        .step-mockup-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .step-mockup-content {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.5;
        }
        .step-mockup-bar {
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            margin-bottom: 6px;
        }
        .step-mockup-bar.short { width: 60%; }
        .step-mockup-bar.medium { width: 80%; }
        .step-mockup-btn {
            display: block;
            text-align: center;
            padding: 10px;
            background: var(--primary);
            color: var(--white);
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 12px;
        }
        .step-note {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--gray-500);
        }
        .step-note::before {
            content: '✓';
            color: var(--primary);
            font-weight: 700;
        }

        /* ==================== FEATURES ==================== */
        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            align-items: center;
        }
        .features-left { display: flex; flex-direction: column; gap: 32px; }
        .feature-item { display: flex; gap: 16px; }
        .feature-dot {
            width: 40px;
            height: 40px;
            min-width: 40px;
            border-radius: 50%;
            background: var(--primary-alpha);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-top: 2px;
        }
        .feature-item h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }
        .feature-item p {
            font-size: 13px;
            color: var(--gray-500);
            line-height: 1.6;
        }
        .features-phone {
            display: flex;
            justify-content: center;
        }

        /* ==================== MOBILE APP ==================== */
        .mobile-app-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
            background: var(--primary-lighter);
            border-radius: 24px;
            padding: 64px;
            overflow: hidden;
            position: relative;
        }
        .mobile-app-inner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0,190,207,0.12) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .mobile-app-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(0,190,207,0.15);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .mobile-app-title {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            margin-bottom: 8px;
        }
        .mobile-app-subtitle {
            font-size: 20px;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 16px;
            letter-spacing: 0.5px;
        }
        .mobile-app-desc {
            font-size: 16px;
            color: var(--gray-500);
            line-height: 1.7;
            margin-bottom: 32px;
        }
        .mobile-app-features {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 36px;
        }
        .mobile-app-feature {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .maf-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(0,190,207,0.15);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mobile-app-feature strong {
            display: block;
            color: var(--dark);
            font-size: 15px;
            font-weight: 700;
        }
        .mobile-app-feature span {
            font-size: 13px;
            color: var(--gray-400);
        }
        .mobile-app-stores {
            display: flex;
            gap: 12px;
        }
        .store-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--dark);
            border: 1px solid var(--dark);
            color: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .store-btn:hover {
            background: #000;
            border-color: #000;
            transform: translateY(-2px);
        }
        .store-btn small {
            display: block;
            font-size: 10px;
            opacity: 0.7;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .store-btn strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
        }
        .mobile-app-phones {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 480px;
        }
        .mobile-app-phone {
            width: 220px;
            height: 440px;
            background: var(--white);
            border-radius: 28px;
            border: 5px solid var(--gray-200);
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
            overflow: hidden;
            position: absolute;
        }
        .mobile-app-phone img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top;
        }
        .phone-front {
            z-index: 2;
            transform: rotate(-3deg) translateX(-30px);
        }
        .phone-back {
            z-index: 1;
            transform: rotate(6deg) translateX(50px) translateY(20px);
            opacity: 0.85;
        }
        @media (max-width: 900px) {
            .mobile-app-inner { grid-template-columns: 1fr; padding: 40px 28px; text-align: center; }
            .mobile-app-title { font-size: 28px; }
            .mobile-app-features { align-items: center; }
            .mobile-app-feature { text-align: left; }
            .mobile-app-stores { justify-content: center; }
            .mobile-app-phones { min-height: 360px; margin-top: 20px; }
            .mobile-app-phone { width: 180px; height: 360px; }
        }
        @media (max-width: 480px) {
            .mobile-app-inner { padding: 32px 20px; }
            .mobile-app-stores { flex-direction: column; align-items: center; }
            .store-btn { width: 100%; justify-content: center; }
        }

        /* ==================== TESTIMONIALS ==================== */
        .testimonials-overflow {
            overflow: hidden;
        }
        .testimonials-slide {
            display: flex;
            gap: 24px;
            width: max-content;
            animation: slideTestimonials 30s linear infinite;
        }
        .testimonials-slide:hover {
            animation-play-state: paused;
        }
        @media (prefers-reduced-motion: reduce) {
            .testimonials-slide,
            .explore-row.slide-right,
            .explore-row.slide-left {
                animation: none;
            }
        }
        @keyframes slideTestimonials {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .testimonial-card {
            background: var(--white);
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.06);
            width: 360px;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }
        .testimonial-card:hover {
            transform: translateY(-4px);
        }
        .testimonial-card .stars {
            color: var(--star);
            font-size: 14px;
            margin-bottom: 12px;
            letter-spacing: 2px;
        }
        .testimonial-card .quote {
            font-size: 14px;
            color: var(--gray-700);
            line-height: 1.6;
            margin-bottom: 16px;
            font-style: italic;
        }
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .author-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
        }
        .author-name { font-size: 14px; font-weight: 600; color: var(--dark); }
        .author-role { font-size: 12px; color: var(--gray-400); }

        /* ==================== FAQ ==================== */
        .faq-list {
            max-width: 720px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .faq-item {
            background: var(--white);
            border: 1px solid rgba(0,0,0,0.06);
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
            overflow: hidden;
            transition: box-shadow 0.3s ease;
        }
        .faq-item:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .faq-question {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            cursor: pointer;
            gap: 16px;
            user-select: none;
        }
        .faq-question span {
            font-size: 15px;
            font-weight: 600;
            color: var(--dark);
        }
        .faq-icon {
            width: 28px;
            height: 28px;
            min-width: 28px;
            border-radius: 50%;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--gray-500);
            transition: transform 0.3s ease, background 0.3s ease;
        }
        .faq-item.open .faq-icon {
            transform: rotate(45deg);
            background: var(--primary);
            color: var(--white);
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .faq-answer-inner {
            padding: 0 24px 20px;
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.7;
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
            .hero h1 { font-size: 42px; }
            .hero-inner { min-height: 400px; }
            .features-grid { gap: 24px; }
            .xp-layout { grid-template-columns: 1fr; gap: 40px; }
            .xp-heading { font-size: 32px; }
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .xp-bento { grid-template-columns: 1fr; }
            .xp-card-lg { grid-column: span 1; }
            .xp-heading { font-size: 28px; }
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .hero { padding: 80px 0 0; }
            .hero-inner { grid-template-columns: 1fr; min-height: auto; }
            .hero-left { padding-right: 0; text-align: center; }
            .hero h1 { font-size: 36px; letter-spacing: -1px; }
            .hero-text p { font-size: 15px; margin-left: auto; margin-right: auto; }
            .hero-buttons { justify-content: center; }
            .hero-right { min-height: 300px; border-radius: 16px; margin-top: 32px; }
            .hero-scroll-badge { display: none; }
            .hero-stats { grid-template-columns: 1fr 1fr 1fr; }
            .hero-stat-value { font-size: 28px; }
            .steps-grid { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr; }
            .features-phone { order: -1; }
            .testimonial-card { width: 300px; }
            .cta-inner { flex-direction: column; text-align: center; padding: 40px 24px; }
            .cta-text p { margin-left: auto; margin-right: auto; }
            .cta-buttons { justify-content: center; flex-wrap: wrap; }
            .cta-visual { display: none; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .section-title { font-size: 28px; }
        }

        @media (max-width: 480px) {
            .hero h1 { font-size: 28px; }
            .hero-buttons { flex-direction: column; }
            .hero-buttons .btn, .hero-buttons .btn-outline { width: 100%; justify-content: center; }
            .hero-stat-value { font-size: 24px; }
            .hero-marquee-item { font-size: 16px; }
            .steps-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .cta-buttons { flex-direction: column; }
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
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    <!-- NAVBAR -->
    @include('partials.navbar', ['active' => 'beranda'])

    <main id="main-content">
    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-left">
                    <h1>Seluruh<br>Perjalanan<br><em>Belajarmu.</em></h1>
                    <div class="hero-text">
                        <p>Raih potensimu dengan kursus berkualitas, pantau progres belajar secara real-time, dan raih sertifikat &mdash; semua dalam satu aplikasi.</p>
                    </div>
                    <div class="hero-buttons">
                        <a href="#features" class="btn btn-primary">Mulai Belajar &nbsp;&rarr;</a>
                        <a href="#mobile-app" class="btn-outline">
                            <span class="play-icon">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            Lihat Kursus
                        </a>
                    </div>
                </div>
                <div class="hero-right fade-up">
                    {{-- Abstract 3D-style illustration --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 520" class="hero-art" preserveAspectRatio="xMidYMid slice">
                        <defs>
                            <linearGradient id="hg1" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#00BECF" stop-opacity="0.9"/>
                                <stop offset="100%" stop-color="#00897B" stop-opacity="0.8"/>
                            </linearGradient>
                            <linearGradient id="hg2" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#e0f7fa"/>
                                <stop offset="100%" stop-color="#b2ebf2"/>
                            </linearGradient>
                            <linearGradient id="hg3" x1="100%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" stop-color="#f59e0b" stop-opacity="0.6"/>
                                <stop offset="100%" stop-color="#00BECF" stop-opacity="0.3"/>
                            </linearGradient>
                            <radialGradient id="hg4" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#fff" stop-opacity="0.3"/>
                                <stop offset="100%" stop-color="#fff" stop-opacity="0"/>
                            </radialGradient>
                        </defs>
                        {{-- Organic flowing shapes --}}
                        <path d="M0,0 C150,80 250,20 400,60 C500,90 600,40 600,0 L600,520 L0,520Z" fill="url(#hg1)" opacity="0.3"/>
                        <path d="M0,100 C100,200 200,120 350,180 C450,220 550,160 600,200 L600,520 L0,520Z" fill="url(#hg2)" opacity="0.5"/>
                        <path d="M0,250 C80,180 200,300 300,240 C400,180 500,280 600,230 L600,520 L0,520Z" fill="url(#hg1)" opacity="0.4"/>
                        <ellipse cx="300" cy="260" rx="280" ry="200" fill="url(#hg4)"/>

                        {{-- Floating elements --}}
                        <g transform="translate(80,80)">
                            <rect width="140" height="100" rx="16" fill="white" fill-opacity="0.9" filter="drop-shadow(0 8px 24px rgba(0,0,0,0.12))"/>
                            <circle cx="36" cy="36" r="18" fill="#e0f7fa"/>
                            <path d="M30,36 L36,42 L48,30" stroke="#00BECF" stroke-width="3" fill="none" stroke-linecap="round"/>
                            <rect x="64" y="28" width="56" height="6" rx="3" fill="#e5e7eb"/>
                            <rect x="64" y="40" width="36" height="5" rx="2.5" fill="#f3f4f6"/>
                            <rect x="20" y="68" width="100" height="8" rx="4" fill="#e5e7eb"/>
                            <rect x="20" y="68" width="72" height="8" rx="4" fill="#00BECF"/>
                        </g>

                        <g transform="translate(380,60)">
                            <rect width="160" height="110" rx="16" fill="white" fill-opacity="0.92" filter="drop-shadow(0 8px 24px rgba(0,0,0,0.12))"/>
                            <circle cx="80" cy="42" r="24" fill="#fef3c7"/>
                            <text x="80" y="50" text-anchor="middle" font-size="28" font-weight="700" fill="#f59e0b">A+</text>
                            <rect x="30" y="78" width="100" height="6" rx="3" fill="#e5e7eb"/>
                            <rect x="45" y="90" width="70" height="5" rx="2.5" fill="#f3f4f6"/>
                        </g>

                        {{-- Play button circle --}}
                        <g transform="translate(240,280)">
                            <circle r="48" fill="white" fill-opacity="0.95" filter="drop-shadow(0 8px 32px rgba(0,0,0,0.15))"/>
                            <circle r="36" fill="url(#hg1)" opacity="0.9"/>
                            <polygon points="-8,-14 -8,14 14,0" fill="white" transform="translate(4,0)"/>
                        </g>

                        {{-- Bottom card --}}
                        <g transform="translate(320,380)">
                            <rect width="200" height="70" rx="14" fill="white" fill-opacity="0.92" filter="drop-shadow(0 6px 20px rgba(0,0,0,0.1))"/>
                            <circle cx="34" cy="35" r="16" fill="#e0f7fa"/>
                            <text x="34" y="40" text-anchor="middle" font-size="16" font-weight="700" fill="#00BECF">85%</text>
                            <text x="68" y="30" font-size="13" font-weight="700" fill="#1e293b">Progress Belajar</text>
                            <rect x="68" y="40" width="110" height="6" rx="3" fill="#e5e7eb"/>
                            <rect x="68" y="40" width="82" height="6" rx="3" fill="#10b981"/>
                            <text x="68" y="60" font-size="11" fill="#6b7280">12 dari 16 materi selesai</text>
                        </g>

                        {{-- Decorative dots --}}
                        <circle cx="520" cy="400" r="6" fill="#f59e0b" opacity="0.5"/>
                        <circle cx="100" cy="420" r="4" fill="#fff" opacity="0.5"/>
                        <circle cx="480" cy="200" r="5" fill="#fff" opacity="0.4"/>
                        <circle cx="150" cy="300" r="3" fill="#f59e0b" opacity="0.4"/>
                    </svg>

                    {{-- Scroll badge --}}
                    <div class="hero-scroll-badge">
                        <svg class="rotating-text" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                            <path id="circlePath" d="M50,50 m-35,0 a35,35 0 1,1 70,0 a35,35 0 1,1 -70,0" fill="none"/>
                            <text font-size="10.5" font-weight="600" fill="#1e293b" letter-spacing="3">
                                <textPath href="#circlePath">LEARN MORE . LEARN MORE .</textPath>
                            </text>
                        </svg>
                        <svg class="arrow-down" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 5v14M19 12l-7 7-7-7"/></svg>
                    </div>
                </div>
            </div>

            {{-- Stats from DB --}}
            @php
                $totalCourses = \App\Models\Course::count();
                $totalInstructors = \App\Models\Instructor::count();
                $totalUsers = \App\Models\User::where('role', 'siswa')->count();
            @endphp
            <div class="hero-stats fade-up">
                <div class="hero-stat">
                    <div class="hero-stat-value">{{ $totalCourses }}+</div>
                    <div class="hero-stat-label">Kursus Tersedia</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">{{ $totalInstructors }}+</div>
                    <div class="hero-stat-label">Instruktur Ahli</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">{{ $totalUsers >= 1000 ? number_format($totalUsers / 1000, 1) . 'K' : $totalUsers }}+</div>
                    <div class="hero-stat-label">Pelajar Aktif</div>
                </div>
            </div>
        </div>

        {{-- Marquee --}}
        <div class="hero-marquee">
            <div class="hero-marquee-track">
                @for($i = 0; $i < 2; $i++)
                <span class="hero-marquee-item">Kursus Online</span>
                <span class="hero-marquee-item">Sertifikat Resmi</span>
                <span class="hero-marquee-item">Quiz Interaktif</span>
                <span class="hero-marquee-item">Video Pembelajaran</span>
                <span class="hero-marquee-item">Akses Selamanya</span>
                <span class="hero-marquee-item">Instruktur Ahli</span>
                @endfor
            </div>
        </div>
    </section>

    <!-- LOGO BAR -->
    @php $partnerLogos = \App\Models\PartnerLogo::active()->ordered()->get(); @endphp
    @if($partnerLogos->count())
    <section class="logo-bar fade-up">
        <div class="container">
            <p>Dipercaya oleh pelajar dari berbagai institusi terkemuka</p>
            <div class="logo-list">
                @foreach($partnerLogos as $pl)
                    @if($pl->image)
                        <img src="{{ asset('storage/' . $pl->image) }}" alt="{{ $pl->name }}" class="logo-item-img" title="{{ $pl->name }}">
                    @else
                        <span class="logo-item">{{ $pl->name }}</span>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- EXPLORE COURSES -->
    <section class="section" id="features">
        <div class="container">
            <h2 class="section-title fade-up">Jelajahi Kursus Terpopuler</h2>
            <p class="section-subtitle fade-up">
                Kursus pilihan yang dipilih oleh ribuan pelajar untuk membantu kamu berkembang lebih cepat.
            </p>
            <div class="explore-wrapper fade-up">
                <div class="explore-layout">
                    <div class="explore-rows">
                    {{-- Row 1: slide right (duplicate for seamless loop) --}}
                    <div class="explore-row slide-right">
                        @for($dup = 0; $dup < 2; $dup++)
                        @foreach($courses as $course)
                        @php
                            $rating = round($course->reviews_avg_rating ?? 0, 1);
                            $fullStars = floor($rating);
                            $starsHtml = str_repeat('&#9733;', $fullStars) . str_repeat('&#9734;', 5 - $fullStars);
                        @endphp
                        <div class="course-card side" style="cursor:pointer;"
                            data-title="{{ $course->title }}"
                            data-desc="{{ $course->desc }}"
                            data-rating="{{ $rating }}"
                            data-stars="{{ $fullStars }}"
                            data-reviews="{{ $course->reviews_count }}"
                            data-badge="{{ $course->typeCourse->name ?? '' }}"
                            data-author="{{ $course->instructors->pluck('name')->join(', ') }}"
                            data-role="{{ $course->instructors->pluck('role')->filter()->join(', ') }}"
                            role="button" tabindex="0" aria-label="Lihat detail kursus {{ $course->title }}" onclick="swapFeatured(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();swapFeatured(this);}">
                            <div class="cc-thumb" style="background:var(--gray-100);">
                                <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="35" cy="45" r="20" fill="#ddd"/><circle cx="65" cy="45" r="20" fill="#e5e5e5"/><path d="M25 70 Q50 45 75 70" stroke="#ccc" fill="none" stroke-width="3"/></svg>
                            </div>
                            <div class="cc-title">{{ $course->title }}</div>
                            <div class="cc-rating">
                                <span class="stars">{!! $starsHtml !!}</span>
                                <span class="score">{{ $rating > 0 ? $rating : '-' }}</span>
                                <span class="reviews">( {{ $course->reviews_count }} Reviews )</span>
                            </div>
                            <div class="cc-desc">{{ $course->desc }}</div>
                            @if($course->instructors->count())
                            <div class="cc-author">
                                <div class="cc-author-name">{{ $course->instructors->pluck('name')->join(', ') }}</div>
                                <div class="cc-author-role">{{ $course->instructors->pluck('role')->filter()->join(', ') }}</div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                        @endfor
                    </div>

                    {{-- Row 2: slide left (duplicate for seamless loop) --}}
                    <div class="explore-row slide-left">
                        @for($dup = 0; $dup < 2; $dup++)
                        @foreach($courses->reverse() as $course)
                        @php
                            $rating = round($course->reviews_avg_rating ?? 0, 1);
                            $fullStars = floor($rating);
                            $starsHtml = str_repeat('&#9733;', $fullStars) . str_repeat('&#9734;', 5 - $fullStars);
                        @endphp
                        <div class="course-card side" style="cursor:pointer;"
                            data-title="{{ $course->title }}"
                            data-desc="{{ $course->desc }}"
                            data-rating="{{ $rating }}"
                            data-stars="{{ $fullStars }}"
                            data-reviews="{{ $course->reviews_count }}"
                            data-badge="{{ $course->typeCourse->name ?? '' }}"
                            data-author="{{ $course->instructors->pluck('name')->join(', ') }}"
                            data-role="{{ $course->instructors->pluck('role')->filter()->join(', ') }}"
                            role="button" tabindex="0" aria-label="Lihat detail kursus {{ $course->title }}" onclick="swapFeatured(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();swapFeatured(this);}">
                            <div class="cc-thumb" style="background:var(--gray-100);">
                                <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="35" cy="45" r="20" fill="#ddd"/><circle cx="65" cy="45" r="20" fill="#e5e5e5"/><path d="M25 70 Q50 45 75 70" stroke="#ccc" fill="none" stroke-width="3"/></svg>
                            </div>
                            <div class="cc-title">{{ $course->title }}</div>
                            <div class="cc-rating">
                                <span class="stars">{!! $starsHtml !!}</span>
                                <span class="score">{{ $rating > 0 ? $rating : '-' }}</span>
                                <span class="reviews">( {{ $course->reviews_count }} Reviews )</span>
                            </div>
                            <div class="cc-desc">{{ $course->desc }}</div>
                            @if($course->instructors->count())
                            <div class="cc-author">
                                <div class="cc-author-name">{{ $course->instructors->pluck('name')->join(', ') }}</div>
                                <div class="cc-author-role">{{ $course->instructors->pluck('role')->filter()->join(', ') }}</div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                        @endfor
                    </div>
                    </div>{{-- end explore-rows --}}

                    {{-- Featured card: absolutely centered overlapping both rows --}}
                    @if($courses->count() > 3)
                    @php
                        $fc = $courses[3];
                        $fcRating = round($fc->reviews_avg_rating ?? 0, 1);
                        $fcStars = floor($fcRating);
                        $fcStarsHtml = str_repeat('&#9733;', $fcStars) . str_repeat('&#9734;', 5 - $fcStars);
                    @endphp
                    <div class="explore-featured-wrap">
                        <div class="course-card featured" id="featured-card">
                            <div class="cc-thumb">
                                <svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="35" cy="45" r="20" fill="rgba(255,255,255,0.15)"/><circle cx="65" cy="45" r="20" fill="rgba(255,255,255,0.2)"/><path d="M25 70 Q50 45 75 70" stroke="rgba(255,255,255,0.15)" fill="none" stroke-width="3"/></svg>
                            </div>
                            <div class="cc-badge">{{ $fc->typeCourse->name ?? 'Popular' }}</div>
                            <div class="cc-title">{{ $fc->title }}</div>
                            <div class="cc-rating">
                                <span class="stars">{!! $fcStarsHtml !!}</span>
                                <span class="score">{{ $fcRating > 0 ? $fcRating : '-' }}</span>
                                <span class="reviews">( {{ $fc->reviews_count }} Reviews )</span>
                            </div>
                            <div class="cc-desc">{{ $fc->desc }}</div>
                            @if($fc->instructors->count())
                            <div class="cc-author">
                                <div class="cc-author-name">{{ $fc->instructors->pluck('name')->join(', ') }}</div>
                                <div class="cc-author-role">{{ $fc->instructors->pluck('role')->filter()->join(', ') }}</div>
                            </div>
                            @endif
                            <a href="#mobile-app" class="cc-cta">Gabung Kelas Sekarang</a>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Category tabs from DB --}}
                @php
                    $categories = \App\Models\TypeCourse::pluck('name');
                @endphp
                <div class="explore-tabs" role="tablist" aria-label="Kategori kursus">
                    <button class="explore-tab active" role="tab" aria-selected="true">Trending</button>
                    @foreach($categories->take(5) as $cat)
                    <button class="explore-tab" role="tab" aria-selected="false">{{ $cat }}</button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- KEUNGGULAN -->
    <section class="section section-alt" id="experience">
        <div class="container">
            <div class="xp-layout fade-up">
                <div class="xp-left">
                    <div class="xp-label">Kenapa EduGaeni?</div>
                    <h2 class="xp-heading">Skill yang relevan dengan <span>kebutuhan industri terkini</span></h2>
                    <p class="xp-desc">Kurikulum disusun berdasarkan tren industri 2025-2026 — dari AI & Data Science, Digital Marketing, hingga UI/UX Design. Belajar langsung dari praktisi yang bekerja di bidangnya.</p>
                    <a href="#features" class="xp-cta">
                        Jelajahi Kursus
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="xp-right">
                    <div class="xp-bento">
                        <div class="xp-card xp-card-lg">
                            <div class="xp-card-icon" style="background: #e0f7fa; color: #00BECF;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
                            </div>
                            <h3>Kurikulum Berbasis Industri</h3>
                            <p>Materi disusun mengikuti kebutuhan dunia kerja terkini — mulai dari tech, bisnis digital, hingga creative industry. Update berkala sesuai tren pasar.</p>
                            <div class="xp-card-visual">
                                <div class="xp-progress-bar"><div class="xp-progress-fill" style="width:72%"></div></div>
                                <span>72% selesai</span>
                            </div>
                        </div>
                        <div class="xp-card">
                            <div class="xp-card-icon" style="background: #fef3c7; color: #f59e0b;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <h3>Project-Based Learning</h3>
                            <p>Bukan hanya teori — selesaikan quiz dan project nyata untuk membangun portofolio yang siap kerja.</p>
                        </div>
                        <div class="xp-card">
                            <div class="xp-card-icon" style="background: #ede9fe; color: #8b5cf6;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                            </div>
                            <h3>Sertifikat Kompetensi</h3>
                            <p>Raih sertifikat yang diakui industri setelah menyelesaikan kursus. Tingkatkan nilai CV-mu.</p>
                        </div>
                        <div class="xp-card xp-card-lg">
                            <div class="xp-card-icon" style="background: #dcfce7; color: #22c55e;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                            </div>
                            <h3>Instruktur Praktisi</h3>
                            <p>Belajar langsung dari para profesional yang aktif bekerja di industri — bukan hanya akademisi, tapi praktisi dengan pengalaman nyata.</p>
                            <div class="xp-card-platforms">
                                <span class="xp-platform">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                    Web
                                </span>
                                <span class="xp-platform">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                                    Android
                                </span>
                                <span class="xp-platform">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                                    iOS
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="section" id="testimonials">
        <div class="container">
            <h2 class="section-title fade-up">Dipercaya Ribuan Pelajar</h2>
            <p class="section-subtitle fade-up">
                Dengarkan cerita mereka yang sudah merasakan kemudahan belajar bersama EduGaeni.
            </p>
        </div>
        <div class="testimonials-overflow fade-up" role="region" aria-label="Testimoni pelajar">
                <div class="testimonials-slide">
                    @for($t = 0; $t < 2; $t++)
                    <div class="testimonial-card">
                        <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <div class="quote">"Materinya sangat terstruktur dan mudah dipahami. Progress tracker-nya bikin saya semangat untuk terus belajar setiap hari."</div>
                        <div class="testimonial-author">
                            <div class="author-avatar">D</div>
                            <div>
                                <div class="author-name">David K.</div>
                                <div class="author-role">Mahasiswa Desain</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <div class="quote">"Aplikasinya simpel dan user-friendly. Saya bisa belajar di sela-sela kesibukan kerja. Sertifikatnya juga sangat berguna untuk portfolio."</div>
                        <div class="testimonial-author">
                            <div class="author-avatar">A</div>
                            <div>
                                <div class="author-name">Anisa R.</div>
                                <div class="author-role">Freelancer</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <div class="quote">"Kualitas videonya bagus dan instrukturnya kompeten. Fitur quiz-nya bikin saya benar-benar paham materinya, bukan cuma nonton."</div>
                        <div class="testimonial-author">
                            <div class="author-avatar">P</div>
                            <div>
                                <div class="author-name">Priya D.</div>
                                <div class="author-role">Pelajar SMA</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9734;</div>
                        <div class="quote">"Kursusnya worth it banget. Harga terjangkau tapi kualitas materi setara bootcamp mahal. Sertifikatnya juga diakui."</div>
                        <div class="testimonial-author">
                            <div class="author-avatar">R</div>
                            <div>
                                <div class="author-name">Rizky M.</div>
                                <div class="author-role">Software Developer</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                        <div class="quote">"Fitur quiz di akhir modul sangat membantu untuk memastikan saya benar-benar paham. Bukan cuma nonton video doang."</div>
                        <div class="testimonial-author">
                            <div class="author-avatar">S</div>
                            <div>
                                <div class="author-name">Sarah L.</div>
                                <div class="author-role">UI Designer</div>
                            </div>
                        </div>
                    </div>
                    @endfor
                </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section section-alt" id="faq">
        <div class="container">
            <h2 class="section-title fade-up">Pertanyaan yang Sering Ditanyakan</h2>
            <p class="section-subtitle fade-up">
                Belum yakin? Temukan jawaban dari pertanyaan yang paling sering diajukan.
            </p>
            <div class="faq-list fade-up">
                <div class="faq-item">
                    <div class="faq-question" role="button" tabindex="0" aria-expanded="false" onclick="toggleFaq(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleFaq(this);}">
                        <span>Apakah EduGaeni gratis?</span>
                        <div class="faq-icon" aria-hidden="true">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Download aplikasi EduGaeni gratis. Untuk mengakses kursus, kamu bisa memilih kursus berbayar dengan harga terjangkau. Beberapa kursus juga menyediakan harga diskon khusus.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" role="button" tabindex="0" aria-expanded="false" onclick="toggleFaq(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleFaq(this);}">
                        <span>Bagaimana cara mendapatkan sertifikat?</span>
                        <div class="faq-icon" aria-hidden="true">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Setelah menyelesaikan seluruh materi kursus, kamu akan mengikuti quiz akhir. Jika nilaimu mencapai passing score yang ditentukan, sertifikat digital akan otomatis tersedia untuk di-download.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" role="button" tabindex="0" aria-expanded="false" onclick="toggleFaq(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleFaq(this);}">
                        <span>Apakah bisa belajar offline?</span>
                        <div class="faq-icon" aria-hidden="true">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Saat ini kursus membutuhkan koneksi internet untuk streaming video. Namun, materi pendukung seperti PDF dan dokumen bisa di-download untuk dibaca secara offline.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" role="button" tabindex="0" aria-expanded="false" onclick="toggleFaq(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleFaq(this);}">
                        <span>Apakah ada batas waktu untuk menyelesaikan kursus?</span>
                        <div class="faq-icon" aria-hidden="true">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">Tidak ada batas waktu. Setelah membeli kursus, kamu memiliki akses selamanya dan bisa belajar sesuai kecepatanmu sendiri, kapan saja dan di mana saja.</div>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question" role="button" tabindex="0" aria-expanded="false" onclick="toggleFaq(this)" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();toggleFaq(this);}">
                        <span>Metode pembayaran apa saja yang tersedia?</span>
                        <div class="faq-icon" aria-hidden="true">+</div>
                    </div>
                    <div class="faq-answer">
                        <div class="faq-answer-inner">EduGaeni mendukung pembayaran melalui Virtual Account dari berbagai bank (BCA, BNI, BRI, Mandiri, Permata). Kamu juga bisa menggunakan voucher diskon jika tersedia.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MOBILE APP -->
    <section class="section" id="mobile-app">
        <div class="container">
            <div class="mobile-app-inner fade-up">
                <div class="mobile-app-content">
                    <div class="mobile-app-badge">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                        Tersedia di Mobile
                    </div>
                    <h2 class="mobile-app-title">Belajar Lebih Fleksibel dengan Aplikasi Mobile</h2>
                    <p class="mobile-app-subtitle">Dalam satu genggaman</p>
                    <p class="mobile-app-desc">Akses seluruh kursus, kerjakan quiz, dan pantau progres belajarmu langsung dari smartphone. Belajar kapan saja, di mana saja tanpa batas.</p>

                    <div class="mobile-app-features">
                        <div class="mobile-app-feature">
                            <div class="maf-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                            </div>
                            <div>
                                <strong>Streaming Video HD</strong>
                                <span>Tonton materi dengan kualitas tinggi</span>
                            </div>
                        </div>
                        <div class="mobile-app-feature">
                            <div class="maf-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div>
                                <strong>Quiz Interaktif</strong>
                                <span>Uji pemahamanmu secara langsung</span>
                            </div>
                        </div>
                        <div class="mobile-app-feature">
                            <div class="maf-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                            </div>
                            <div>
                                <strong>Notifikasi Real-time</strong>
                                <span>Update kursus & promo terbaru</span>
                            </div>
                        </div>
                    </div>

                    <div class="mobile-app-stores">
                        <a href="#" class="store-btn" aria-label="Download di Google Play">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M3.609 1.814L13.792 12 3.61 22.186a.996.996 0 01-.61-.92V2.734a1 1 0 01.609-.92zm10.89 10.893l2.302 2.302-10.937 6.333 8.635-8.635zm3.199-3.199l2.302 2.302a1 1 0 010 1.38l-2.302 2.302L15.395 12l2.303-2.492zM5.864 2.658L16.8 8.991l-2.302 2.302L5.864 2.658z"/></svg>
                            <div>
                                <small>GET IT ON</small>
                                <strong>Google Play</strong>
                            </div>
                        </a>
                        <a href="#" class="store-btn" aria-label="Download di App Store">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.8-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"/></svg>
                            <div>
                                <small>Download on the</small>
                                <strong>App Store</strong>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="mobile-app-phones">
                    <div class="mobile-app-phone phone-back">
                        <img src="{{ asset('images/landing/detail.png') }}" alt="Detail Kursus">
                    </div>
                    <div class="mobile-app-phone phone-front">
                        <img src="{{ asset('images/landing/home.png') }}" alt="Halaman Utama">
                    </div>
                </div>
            </div>
        </div>
    </section>

    </main>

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
                        <li><a href="/">Beranda</a></li>
                        <li><a href="/courses">Kursus</a></li>
                        <li><a href="/news-events">Berita & Event</a></li>
                        <li><a href="/membership">Membership</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Resources</h3>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#mobile-app">Download App</a></li>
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
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 10);
        });

        // Fade-up on scroll
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-up').forEach(function(el) {
            observer.observe(el);
        });

        // FAQ accordion
        function toggleFaq(el) {
            var item = el.parentElement;
            var answer = item.querySelector('.faq-answer');
            var isOpen = item.classList.contains('open');

            // Close all
            document.querySelectorAll('.faq-item.open').forEach(function(openItem) {
                openItem.classList.remove('open');
                openItem.querySelector('.faq-answer').style.maxHeight = null;
                openItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
            });

            // Open clicked (if was closed)
            if (!isOpen) {
                item.classList.add('open');
                answer.style.maxHeight = answer.scrollHeight + 'px';
                el.setAttribute('aria-expanded', 'true');
            }
        }

        // Swap featured card on side card click
        function swapFeatured(el) {
            var card = document.getElementById('featured-card');
            if (!card) return;

            var stars = parseInt(el.dataset.stars) || 0;
            var starsHtml = '';
            for (var i = 0; i < 5; i++) starsHtml += i < stars ? '&#9733;' : '&#9734;';

            card.querySelector('.cc-badge').textContent = el.dataset.badge || 'Popular';
            card.querySelector('.cc-title').textContent = el.dataset.title;
            card.querySelector('.cc-rating .stars').innerHTML = starsHtml;
            card.querySelector('.cc-rating .score').textContent = el.dataset.rating > 0 ? el.dataset.rating : '-';
            card.querySelector('.cc-rating .reviews').textContent = '( ' + el.dataset.reviews + ' Reviews )';
            card.querySelector('.cc-desc').textContent = el.dataset.desc;
            card.querySelector('.cc-author-name').textContent = el.dataset.author;
            card.querySelector('.cc-author-role').textContent = el.dataset.role;

            // Pop animation
            card.classList.add('pop');
            setTimeout(function() { card.classList.remove('pop'); }, 300);
        }

    </script>
@include('partials.navbar-js')
@include('partials.cookie-consent')
</body>
</html>
