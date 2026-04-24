<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corporate Service - EduGaeni</title>
    <meta name="description" content="Solusi pembelajaran untuk sekolah dan instansi. Daftarkan seluruh siswa atau karyawan ke platform EduGaeni.">
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            --accent: #6366f1;
            --accent-light: #eef2ff;
            --warning: #f59e0b;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--white); overflow-x: hidden; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        *:focus-visible { outline: 2px solid var(--primary); outline-offset: 2px; }

        @include('partials.navbar-css')

        /* ==================== HERO ==================== */
        .hero {
            padding: 140px 0 80px;
            background: linear-gradient(135deg, #0f172a 0%, #1a1a2e 40%, #0c2a3e 100%);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -100px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0,190,207,0.15) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -150px;
            left: -80px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99,102,241,0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-30px) scale(1.05); }
        }
        .hero-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        .hero-content { text-align: left; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: rgba(0,190,207,0.15);
            color: var(--primary);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 28px;
            border: 1px solid rgba(0,190,207,0.25);
        }
        .hero h1 {
            font-size: 48px;
            font-weight: 900;
            color: var(--white);
            line-height: 1.15;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }
        .hero h1 span {
            background: linear-gradient(135deg, var(--primary), #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero p {
            font-size: 17px;
            color: rgba(255,255,255,0.65);
            line-height: 1.8;
            margin-bottom: 36px;
            max-width: 500px;
        }
        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            font-family: 'Roboto', sans-serif;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #0ea5c7);
            color: var(--white);
            box-shadow: 0 4px 20px rgba(0,190,207,0.35);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,190,207,0.45);
        }
        .btn-ghost {
            border: 2px solid rgba(255,255,255,0.2);
            color: var(--white);
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(4px);
        }
        .btn-ghost:hover {
            border-color: rgba(255,255,255,0.4);
            background: rgba(255,255,255,0.1);
        }

        /* Hero visual - floating cards */
        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 380px;
        }
        .float-card {
            position: absolute;
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            padding: 20px 24px;
            color: var(--white);
            animation: floatCard 6s ease-in-out infinite;
        }
        .float-card:nth-child(1) {
            top: 10px;
            right: 20px;
            animation-delay: 0s;
        }
        .float-card:nth-child(2) {
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            animation-delay: 2s;
        }
        .float-card:nth-child(3) {
            bottom: 20px;
            right: 40px;
            animation-delay: 4s;
        }
        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        .float-card .fc-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .float-card .fc-number {
            font-size: 28px;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 4px;
        }
        .float-card .fc-label {
            font-size: 12px;
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ==================== STATS BAR ==================== */
        .stats-bar {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 0;
            position: relative;
            z-index: 3;
        }
        .stats-inner {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            max-width: 900px;
            margin: 0 auto;
        }
        .stat-item {
            text-align: center;
            padding: 36px 20px;
            position: relative;
        }
        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 1px;
            height: 50px;
            background: var(--gray-200);
        }
        .stat-number {
            font-size: 36px;
            font-weight: 900;
            color: var(--primary-text);
            line-height: 1;
            margin-bottom: 6px;
        }
        .stat-label {
            font-size: 13px;
            color: var(--gray-400);
            font-weight: 500;
        }

        .section-header {
            text-align: center;
            margin-bottom: 64px;
        }
        .section-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            background: var(--primary-alpha);
            color: var(--primary-text);
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 16px;
        }
        .section-title {
            font-size: 36px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
            margin-bottom: 12px;
        }
        .section-subtitle {
            font-size: 16px;
            color: var(--gray-500);
            max-width: 520px;
            margin: 0 auto;
        }

        /* ==================== HOW IT WORKS ==================== */
        .how-it-works {
            padding: 100px 0;
            background: linear-gradient(180deg, var(--gray-100) 0%, var(--white) 100%);
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0;
            max-width: 960px;
            margin: 0 auto;
        }
        .step-card {
            text-align: center;
            padding: 0 28px;
            position: relative;
        }
        .step-card:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 36px;
            right: -4px;
            width: 40px;
            height: 2px;
            background: var(--gray-200);
        }
        .step-card:not(:last-child)::before {
            content: '';
            position: absolute;
            top: 32px;
            right: -8px;
            width: 10px;
            height: 10px;
            border-top: 2px solid var(--gray-300);
            border-right: 2px solid var(--gray-300);
            transform: rotate(45deg);
        }
        .step-top {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            position: relative;
        }
        .step-card:nth-child(1) .step-top { background: linear-gradient(135deg, var(--primary), #0ea5c7); box-shadow: 0 8px 28px rgba(0,190,207,0.3); }
        .step-card:nth-child(2) .step-top { background: linear-gradient(135deg, var(--accent), #8b5cf6); box-shadow: 0 8px 28px rgba(99,102,241,0.3); }
        .step-card:nth-child(3) .step-top { background: linear-gradient(135deg, var(--warning), #f97316); box-shadow: 0 8px 28px rgba(245,158,11,0.3); }
        .step-num {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--white);
            color: var(--dark);
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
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
            line-height: 1.7;
            max-width: 240px;
            margin: 0 auto;
        }

        /* ==================== BENEFITS ==================== */
        .benefits {
            padding: 100px 0;
            background: var(--white);
        }
        .benefits-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .benefit-card {
            padding: 32px 28px;
            border-radius: 20px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            border: 1px solid var(--gray-200);
            background: var(--white);
        }
        .benefit-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
        }
        .benefit-card.featured {
            grid-column: span 2;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            border: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
            padding: 48px 44px;
        }
        .benefit-card.featured h3,
        .benefit-card.featured p { color: var(--white); }
        .benefit-card.featured p { opacity: 0.75; }
        .benefit-card.featured .benefit-icon {
            background: rgba(0,190,207,0.2);
        }
        .featured-visual {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .mini-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            padding: 14px 18px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .mini-stat-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mini-stat-text {
            font-size: 13px;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
        }
        .mini-stat-text strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: var(--white);
        }
        .benefit-icon {
            width: 52px;
            height: 52px;
            background: var(--primary-alpha);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .benefit-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .benefit-card p {
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.7;
        }

        /* ==================== USE CASES ==================== */
        .use-cases {
            padding: 100px 0;
            background: var(--gray-100);
        }
        .use-cases-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .uc-card {
            background: var(--white);
            border-radius: 20px;
            padding: 36px 28px;
            text-align: center;
            border: 1px solid var(--gray-200);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .uc-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            border-radius: 20px 20px 0 0;
        }
        .uc-card:nth-child(1)::before { background: linear-gradient(90deg, var(--primary), #38bdf8); }
        .uc-card:nth-child(2)::before { background: linear-gradient(90deg, var(--accent), #a78bfa); }
        .uc-card:nth-child(3)::before { background: linear-gradient(90deg, var(--warning), #fb923c); }
        .uc-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 48px rgba(0,0,0,0.08);
        }
        .uc-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .uc-card:nth-child(1) .uc-icon { background: var(--primary-alpha); }
        .uc-card:nth-child(2) .uc-icon { background: var(--accent-light); }
        .uc-card:nth-child(3) .uc-icon { background: rgba(245,158,11,0.12); }
        .uc-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }
        .uc-card p {
            font-size: 14px;
            color: var(--gray-500);
            line-height: 1.7;
            margin-bottom: 20px;
        }
        .uc-list {
            list-style: none;
            text-align: left;
        }
        .uc-list li {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--gray-700);
            padding: 6px 0;
        }
        .uc-list li svg {
            width: 16px;
            height: 16px;
            color: var(--primary);
            flex-shrink: 0;
        }

        /* ==================== CTA ==================== */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #0f172a 0%, #1a1a2e 50%, #0c2a3e 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(0,190,207,0.08) 0%, transparent 60%);
            border-radius: 50%;
        }
        .cta-inner { position: relative; z-index: 2; }
        .cta-section h2 {
            font-size: 40px;
            font-weight: 900;
            color: var(--white);
            margin-bottom: 16px;
            line-height: 1.2;
        }
        .cta-section p {
            font-size: 17px;
            color: rgba(255,255,255,0.6);
            max-width: 520px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }
        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .cta-note {
            margin-top: 24px;
            font-size: 13px;
            color: rgba(255,255,255,0.4);
        }

        /* ==================== FOOTER ==================== */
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

        /* ==================== RESPONSIVE ==================== */
        @media (max-width: 1024px) {
            .hero-inner { grid-template-columns: 1fr; text-align: center; }
            .hero-content { order: 1; }
            .hero p { margin-left: auto; margin-right: auto; }
            .hero-buttons { justify-content: center; }
            .hero-visual { min-height: 280px; order: 2; }
            .benefits-grid { grid-template-columns: 1fr 1fr; }
            .benefit-card.featured { grid-column: span 2; }
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .navbar-links { display: none; }
            .hamburger { display: block; }
            .hero { padding: 120px 0 60px; }
            .hero h1 { font-size: 32px; }
            .hero p { font-size: 15px; }
            .stats-inner { grid-template-columns: repeat(2, 1fr); }
            .stat-item:nth-child(2)::after { display: none; }
            .stat-number { font-size: 28px; }
            .section-title { font-size: 28px; }
            .steps-grid { grid-template-columns: 1fr; max-width: 320px; margin: 0 auto; gap: 40px; }
            .step-card:not(:last-child)::after,
            .step-card:not(:last-child)::before { display: none; }
            .benefits-grid { grid-template-columns: 1fr; }
            .benefit-card.featured {
                grid-column: span 1;
                grid-template-columns: 1fr;
                padding: 32px 24px;
            }
            .use-cases-grid { grid-template-columns: 1fr; max-width: 420px; margin: 0 auto; }
            .cta-section h2 { font-size: 28px; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .float-card:nth-child(2) { display: none; }
        }
        @media (max-width: 640px) {
            .stats-inner { grid-template-columns: repeat(2, 1fr); }
            .stat-item::after { display: none; }
            .footer-grid { grid-template-columns: 1fr; }
            .hero-buttons { flex-direction: column; align-items: center; }
            .btn { width: 100%; max-width: 280px; justify-content: center; }
        }
    </style>
</head>
<body>

    @include('partials.navbar', ['active' => 'corporate'])

    <!-- ==================== HERO ==================== -->
    <section class="hero">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-content">
                    <div class="hero-badge">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        Corporate Service
                    </div>
                    <h1>Tingkatkan SDM<br>Organisasi dengan<br><span>Platform EduGaeni</span></h1>
                    <p>Satu platform untuk seluruh kebutuhan pelatihan. Daftarkan tim Anda dan mulai belajar tanpa perlu bangun sistem sendiri.</p>
                    <div class="hero-buttons">
                        <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20layanan%20Corporate%20EduGaeni.%20Mohon%20info%20lebih%20lanjut." class="btn btn-primary" target="_blank" rel="noopener">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Konsultasi Gratis
                        </a>
                        <a href="/membership" class="btn btn-ghost">
                            Lihat Paket
                        </a>
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="float-card" style="animation-delay: 0s;">
                        <div class="fc-icon" style="background:rgba(0,190,207,0.2);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                        </div>
                        <div class="fc-number">500+</div>
                        <div class="fc-label">Pengguna Aktif</div>
                    </div>
                    <div class="float-card" style="animation-delay: 2s;">
                        <div class="fc-icon" style="background:rgba(99,102,241,0.2);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                        </div>
                        <div class="fc-number">{{ $totalCourses }}+</div>
                        <div class="fc-label">Kursus Tersedia</div>
                    </div>
                    <div class="float-card" style="animation-delay: 4s;">
                        <div class="fc-icon" style="background:rgba(245,158,11,0.2);">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        </div>
                        <div class="fc-number">98%</div>
                        <div class="fc-label">Tingkat Kepuasan</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== STATS BAR ==================== -->
    <section class="stats-bar">
        <div class="container">
            <div class="stats-inner">
                <div class="stat-item fade-up">
                    <div class="stat-number">0</div>
                    <div class="stat-label">Biaya Setup</div>
                </div>
                <div class="stat-item fade-up">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Akses Belajar</div>
                </div>
                <div class="stat-item fade-up">
                    <div class="stat-number">CDN</div>
                    <div class="stat-label">Global Server</div>
                </div>
                <div class="stat-item fade-up">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Cloud-Based</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== HOW IT WORKS ==================== -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-header fade-up">
                <div class="section-tag">Cara Kerja</div>
                <h2 class="section-title">Mulai dalam 3 Langkah Mudah</h2>
                <p class="section-subtitle">Proses sederhana tanpa ribet, langsung bisa digunakan</p>
            </div>
            <div class="steps-grid">
                <div class="step-card fade-up">
                    <div class="step-top">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <div class="step-num">1</div>
                    </div>
                    <h3>Konsultasi & Registrasi</h3>
                    <p>Hubungi tim kami, tentukan paket yang sesuai, dan daftarkan organisasi Anda</p>
                </div>
                <div class="step-card fade-up">
                    <div class="step-top">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                        <div class="step-num">2</div>
                    </div>
                    <h3>Tambahkan Peserta</h3>
                    <p>Daftarkan seluruh siswa atau karyawan ke platform, bisa satu per satu atau massal</p>
                </div>
                <div class="step-card fade-up">
                    <div class="step-top">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <div class="step-num">3</div>
                    </div>
                    <h3>Mulai Belajar</h3>
                    <p>Peserta langsung akses semua kursus dan Anda bisa pantau progress dari dashboard</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== BENEFITS ==================== -->
    <section class="benefits">
        <div class="container">
            <div class="section-header fade-up">
                <div class="section-tag">Keunggulan</div>
                <h2 class="section-title">Kenapa Pilih EduGaeni?</h2>
                <p class="section-subtitle">Fitur lengkap yang dirancang khusus untuk kebutuhan organisasi</p>
            </div>
            <div class="benefits-grid">
                <!-- Featured card -->
                <div class="benefit-card featured fade-up">
                    <div>
                        <div class="benefit-icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        </div>
                        <h3>Dashboard Monitoring Real-time</h3>
                        <p>Pantau progress belajar, nilai kuis, dan sertifikat seluruh peserta. Lihat siapa yang aktif, siapa yang perlu perhatian lebih.</p>
                    </div>
                    <div class="featured-visual">
                        <div class="mini-stat">
                            <div class="mini-stat-icon" style="background:rgba(0,190,207,0.2);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                            </div>
                            <div class="mini-stat-text">
                                <strong>{{ $completionRate }}% Completion Rate</strong>
                                Rata-rata penyelesaian kursus
                            </div>
                        </div>
                        <div class="mini-stat">
                            <div class="mini-stat-icon" style="background:rgba(99,102,241,0.2);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div class="mini-stat-text">
                                <strong>{{ $totalCertificates }} Sertifikat</strong>
                                Diterbitkan bulan ini
                            </div>
                        </div>
                        <div class="mini-stat">
                            <div class="mini-stat-icon" style="background:rgba(245,158,11,0.2);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            </div>
                            <div class="mini-stat-text">
                                <strong>{{ $activeLearnersToday }} Peserta Aktif</strong>
                                Belajar hari ini
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Regular cards -->
                <div class="benefit-card fade-up">
                    <div class="benefit-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </div>
                    <h3>Akses Semua Kursus</h3>
                    <p>Peserta bebas akses seluruh katalog kursus yang tersedia tanpa batasan</p>
                </div>
                <div class="benefit-card fade-up">
                    <div class="benefit-icon" style="background:rgba(99,102,241,0.12);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    </div>
                    <h3>Upload Konten Sendiri</h3>
                    <p>Guru atau trainer bebas upload video pembelajaran sendiri tanpa biaya tambahan</p>
                </div>
                <div class="benefit-card fade-up">
                    <div class="benefit-icon" style="background:rgba(245,158,11,0.12);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--warning)" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h3>Sertifikat Digital</h3>
                    <p>Setiap peserta yang lulus mendapat sertifikat bernomor unik secara otomatis</p>
                </div>
                <div class="benefit-card fade-up">
                    <div class="benefit-icon" style="background:rgba(16,185,129,0.12);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    </div>
                    <h3>Skalabel Tanpa Batas</h3>
                    <p>50 atau 5.000 peserta? Platform tetap stabil dengan CDN global</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== USE CASES ==================== -->
    <section class="use-cases">
        <div class="container">
            <div class="section-header fade-up">
                <div class="section-tag">Untuk Siapa</div>
                <h2 class="section-title">Cocok untuk Berbagai Organisasi</h2>
                <p class="section-subtitle">Dari sekolah hingga perusahaan, EduGaeni siap mendukung pertumbuhan tim Anda</p>
            </div>
            <div class="use-cases-grid">
                <div class="uc-card fade-up">
                    <div class="uc-icon">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--primary)" stroke-width="1.8"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
                    </div>
                    <h3>Sekolah & Madrasah</h3>
                    <p>Platform e-learning siap pakai untuk melengkapi pembelajaran di kelas</p>
                    <ul class="uc-list">
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Guru bisa upload materi sendiri
                        </li>
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Quiz & penilaian otomatis
                        </li>
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Sertifikat untuk siswa berprestasi
                        </li>
                    </ul>
                </div>
                <div class="uc-card fade-up">
                    <div class="uc-icon">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/><line x1="12" y1="12" x2="12" y2="12.01"/></svg>
                    </div>
                    <h3>Perusahaan</h3>
                    <p>Training karyawan yang efektif tanpa perlu sewa tempat atau jadwal khusus</p>
                    <ul class="uc-list">
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Onboarding karyawan baru
                        </li>
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Upskilling & sertifikasi
                        </li>
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Tracking progress per divisi
                        </li>
                    </ul>
                </div>
                <div class="uc-card fade-up">
                    <div class="uc-icon">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="1.8"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-4h6v4"/><line x1="9" y1="10" x2="9" y2="10.01"/><line x1="15" y1="10" x2="15" y2="10.01"/><line x1="9" y1="14" x2="9" y2="14.01"/><line x1="15" y1="14" x2="15" y2="14.01"/></svg>
                    </div>
                    <h3>Instansi Pemerintah</h3>
                    <p>Pelatihan ASN dan pegawai dengan sistem yang terstandar dan terukur</p>
                    <ul class="uc-list">
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Pelatihan mandiri & terjadwal
                        </li>
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Laporan & dokumentasi lengkap
                        </li>
                        <li>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            Bukti sertifikasi kompetensi
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CTA ==================== -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-inner fade-up">
                <h2>Siap Meningkatkan<br>Kompetensi Tim Anda?</h2>
                <p>Konsultasi gratis dengan tim kami untuk menentukan solusi terbaik bagi organisasi Anda.</p>
                <div class="cta-buttons">
                    <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20tertarik%20dengan%20layanan%20Corporate%20EduGaeni.%20Mohon%20info%20lebih%20lanjut." class="btn btn-primary" target="_blank" rel="noopener">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Hubungi Sales via WhatsApp
                    </a>
                    <a href="/membership" class="btn btn-ghost">
                        Lihat Paket Membership
                    </a>
                </div>
                <div class="cta-note">Konsultasi gratis &bull; Tanpa komitmen &bull; Respon cepat</div>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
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
                        <li><a href="/corporate">Corporate</a></li>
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

    <script>
    // Scroll fade-in animation
    (function() {
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.15 });

        document.querySelectorAll('.fade-up').forEach(function(el) {
            observer.observe(el);
        });
    })();
    </script>
</body>
</html>
