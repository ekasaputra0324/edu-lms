@extends('user.layout')
@section('title', 'Overview')

@section('styles')
<style>
    /* ===== OVERVIEW HEADER ===== */
    .overview-header { margin-bottom: 36px; }
    .overview-header h2 { font-size: 24px; font-weight: 800; color: var(--dark); margin-bottom: 6px; }
    .overview-header p { font-size: 14px; color: var(--gray-400); }

    /* ===== STATS ===== */
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
    .stat-card {
        background: var(--primary-lighter); border-radius: 18px; padding: 24px;
        display: flex; align-items: center; gap: 20px;
        border: none; transition: all 0.25s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.07); }

    /* Illustration-style icon */
    .stat-illust {
        width: 72px; height: 72px; border-radius: 50%; flex-shrink: 0;
        background: var(--primary-light); position: relative;
        display: flex; align-items: center; justify-content: center;
    }
    .stat-illust .main-icon {
        width: 36px; height: 36px; color: var(--primary-text);
    }
    .stat-illust .badge-icon {
        position: absolute; top: 2px; right: 2px;
        width: 22px; height: 22px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        border: 2px solid var(--primary-lighter);
    }
    .stat-illust .badge-icon svg { width: 12px; height: 12px; }
    .stat-illust .badge-icon.green { background: #10b981; color: white; }
    .stat-illust .badge-icon.orange { background: #f59e0b; color: white; }
    .stat-illust .badge-icon.blue { background: var(--primary); color: white; }

    .stat-info { flex: 1; }
    .stat-value { font-size: 28px; font-weight: 800; color: var(--dark); line-height: 1.1; }
    .stat-label { font-size: 14px; color: var(--gray-500); font-weight: 500; margin-top: 2px; }


    /* ===== CATEGORY CHART ===== */
    .chart-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        padding: 28px; margin-bottom: 28px;
    }
    .chart-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .chart-title { font-size: 17px; font-weight: 700; color: var(--dark); }
    .chart-subtitle { font-size: 13px; color: var(--gray-400); }
    .chart-bars { display: flex; flex-direction: column; gap: 16px; }
    .chart-bar-item { display: flex; align-items: center; gap: 16px; }
    .chart-bar-label {
        width: 120px; flex-shrink: 0; font-size: 14px; font-weight: 600; color: var(--dark);
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .chart-bar-track { flex: 1; height: 32px; background: var(--primary-lighter); border-radius: 10px; overflow: hidden; position: relative; }
    .chart-bar-fill {
        height: 100%; border-radius: 10px; display: flex; align-items: center;
        padding: 0 14px; min-width: 40px; transition: width 0.6s ease;
    }
    .chart-bar-fill span { font-size: 13px; font-weight: 700; color: white; }
    .chart-bar-count { width: 60px; flex-shrink: 0; text-align: right; font-size: 14px; font-weight: 600; color: var(--gray-500); }

    /* Donut chart */
    .chart-layout { display: grid; grid-template-columns: 1fr 220px; gap: 32px; align-items: center; }
    .donut-wrap { position: relative; width: 180px; height: 180px; margin: 0 auto; }
    .donut-center {
        position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
        text-align: center;
    }
    .donut-center-value { font-size: 28px; font-weight: 800; color: var(--dark); }
    .donut-center-label { font-size: 12px; color: var(--gray-400); }
    .donut-legend { display: flex; flex-direction: column; gap: 12px; }
    .legend-item { display: flex; align-items: center; gap: 10px; }
    .legend-dot { width: 12px; height: 12px; border-radius: 4px; flex-shrink: 0; }
    .legend-text { flex: 1; font-size: 14px; color: var(--dark); font-weight: 500; }
    .legend-count { font-size: 14px; font-weight: 700; color: var(--dark); }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1100px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .chart-layout { grid-template-columns: 1fr; }
        .donut-wrap { width: 150px; height: 150px; }
        .chart-bar-label { width: 100px; }
    }
    @media (max-width: 768px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .stat-card { padding: 18px 16px; gap: 14px; }
        .stat-illust { width: 56px; height: 56px; }
        .stat-illust .main-icon { width: 28px; height: 28px; }
        .stat-value { font-size: 22px; }
        .stat-label { font-size: 12px; }
        .chart-card { padding: 20px; }
        .chart-bar-item { flex-wrap: wrap; }
        .chart-bar-label { width: 100%; }
        .chart-bar-count { width: auto; }
    }
    @media (max-width: 480px) {
        .stats-row { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
@php
    $overallProgress = $stats['total_courses'] > 0 ? round($courses->avg('progress')) : 0;
@endphp

<!-- Overview Header -->
<div style="margin-bottom: 48px;">
    <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Overview</h2>
    <p style="font-size:14px;color:#9ca3af;">Pantau statistik perkembangan belajar kamu</p>
</div>

<!-- Stats Row -->
<div class="stats-row">
    <!-- My Courses -->
    <div class="stat-card">
        <div class="stat-illust">
            <svg class="main-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" /></svg>
            <div class="badge-icon green"><svg fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['total_courses'] }}</div>
            <div class="stat-label">Kursus Saya</div>
        </div>
    </div>

    <!-- Lessons Finished -->
    <div class="stat-card">
        <div class="stat-illust">
            <svg class="main-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" /></svg>
            <div class="badge-icon green"><svg fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['lessons_finished'] }}</div>
            <div class="stat-label">Materi Selesai</div>
        </div>
    </div>

    <!-- Learning Time -->
    <div class="stat-card">
        <div class="stat-illust">
            <svg class="main-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            <div class="badge-icon orange"><svg fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5" /></svg></div>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['learning_minutes'] }}</div>
            <div class="stat-label">Waktu Belajar (Menit)</div>
        </div>
    </div>

    <!-- Certificates -->
    <div class="stat-card">
        <div class="stat-illust">
            <svg class="main-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
            <div class="badge-icon green"><svg fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['certificates'] }}</div>
            <div class="stat-label">Sertifikat</div>
        </div>
    </div>

    <!-- Courses Completed -->
    <div class="stat-card">
        <div class="stat-illust">
            <svg class="main-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
            <div class="badge-icon green"><svg fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['courses_completed'] }}</div>
            <div class="stat-label">Kursus Selesai</div>
        </div>
    </div>

    <!-- Quizzes Passed -->
    <div class="stat-card">
        <div class="stat-illust">
            <svg class="main-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
            <div class="badge-icon blue"><svg fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg></div>
        </div>
        <div class="stat-info">
            <div class="stat-value">{{ $stats['quizzes_passed'] }}</div>
            <div class="stat-label">Kuis Lulus</div>
        </div>
    </div>
</div>

<!-- Category Distribution Chart -->
@if($categoryStats->isNotEmpty())
@php
    $maxCount = $categoryStats->max();
    $totalForChart = $categoryStats->sum();
    // Uniform blue with opacity steps: 1.0, 0.8, 0.6, 0.45, 0.35, ...
    $opacities = [1.0, 0.78, 0.58, 0.42, 0.32, 0.24, 0.18, 0.14];
@endphp
<div class="chart-card">
    <div class="chart-layout">
        <div>
            <div class="chart-header">
                <div>
                    <div class="chart-title">Minat Belajar Berdasarkan Kategori</div>
                    <div class="chart-subtitle">Distribusi kursus yang kamu ambil</div>
                </div>
            </div>
            <div class="chart-bars">
                @foreach($categoryStats as $catName => $catCount)
                @php
                    $pct = $maxCount > 0 ? round(($catCount / $maxCount) * 100) : 0;
                    $opacity = $opacities[$loop->index] ?? 0.15;
                @endphp
                <div class="chart-bar-item">
                    <div class="chart-bar-label">{{ $catName }}</div>
                    <div class="chart-bar-track">
                        <div class="chart-bar-fill" style="width:{{ $pct }}%;background:rgba(0,190,207,{{ $opacity }})">
                            <span style="{{ $opacity < 0.5 ? 'color:var(--primary-text)' : '' }}">{{ round(($catCount / $totalForChart) * 100) }}%</span>
                        </div>
                    </div>
                    <div class="chart-bar-count">{{ $catCount }} kursus</div>
                </div>
                @endforeach
            </div>
        </div>
        <!-- Donut Chart -->
        <div>
            <div class="donut-wrap">
                <svg viewBox="0 0 36 36" style="width:100%;height:100%;transform:rotate(-90deg)">
                    @php $offset = 0; @endphp
                    @foreach($categoryStats as $catName => $catCount)
                    @php
                        $pctDonut = $totalForChart > 0 ? ($catCount / $totalForChart) * 100 : 0;
                        $opacity = $opacities[$loop->index] ?? 0.15;
                    @endphp
                    <circle cx="18" cy="18" r="14" fill="none" stroke="rgba(0,190,207,{{ $opacity }})" stroke-width="4"
                        stroke-dasharray="{{ $pctDonut }} {{ 100 - $pctDonut }}"
                        stroke-dashoffset="{{ -$offset }}" stroke-linecap="round" />
                    @php $offset += $pctDonut; @endphp
                    @endforeach
                </svg>
                <div class="donut-center">
                    <div class="donut-center-value">{{ $totalForChart }}</div>
                    <div class="donut-center-label">Total</div>
                </div>
            </div>
            <div class="donut-legend" style="margin-top:20px">
                @foreach($categoryStats as $catName => $catCount)
                @php $opacity = $opacities[$loop->index] ?? 0.15; @endphp
                <div class="legend-item">
                    <div class="legend-dot" style="background:rgba(0,190,207,{{ $opacity }})"></div>
                    <div class="legend-text">{{ $catName }}</div>
                    <div class="legend-count">{{ $catCount }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

@endsection
