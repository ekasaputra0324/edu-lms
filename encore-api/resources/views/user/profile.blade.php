@extends('user.layout')
@section('title', 'Profil')

@section('styles')
<style>
    /* ===== PROFILE HERO ===== */
    .profile-hero {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        padding: 36px; display: flex; align-items: center; gap: 28px;
        margin-bottom: 24px; position: relative;
    }
    .profile-avatar {
        width: 100px; height: 100px; border-radius: 50%; flex-shrink: 0;
        background: var(--primary-lighter); display: flex; align-items: center; justify-content: center;
        font-size: 40px; font-weight: 800; color: var(--primary-text); overflow: hidden;
        border: 3px solid var(--primary-light);
    }
    .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .profile-info { flex: 1; }
    .profile-name { font-size: 22px; font-weight: 800; color: #1a1a2e; margin-bottom: 4px; }
    .profile-email { font-size: 14px; color: var(--gray-500); margin-bottom: 12px; }
    .profile-badges { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .profile-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 50px; font-size: 12px; font-weight: 600;
        background: var(--primary-lighter); color: var(--primary-text);
    }
    .profile-badge svg { width: 14px; height: 14px; }
    .profile-badge.date { background: var(--gray-100); color: var(--gray-500); }
    .profile-actions {
        display: flex; flex-direction: column; gap: 10px; flex-shrink: 0;
    }
    .btn-edit-profile {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 24px; border-radius: 12px; font-size: 14px; font-weight: 600;
        background: #00BECF; color: #fff; text-decoration: none; transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0,190,207,0.25); border: none; cursor: pointer;
    }
    .btn-edit-profile:hover { background: #00a8b8; box-shadow: 0 4px 16px rgba(0,190,207,0.3); }
    .btn-edit-profile svg { width: 18px; height: 18px; }
    .btn-edit-photo {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 600;
        background: var(--white); color: var(--gray-700); text-decoration: none; transition: all 0.2s;
        border: 1.5px solid var(--gray-200); cursor: pointer; font-family: inherit;
    }
    .btn-edit-photo:hover { border-color: var(--primary); color: var(--primary-text); background: var(--primary-lighter); }
    .btn-edit-photo svg { width: 16px; height: 16px; }
    .btn-edit-photo input[type="file"] { display: none; }

    /* ===== INFO GRID ===== */
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    .info-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200); padding: 28px;
    }
    .info-card-header {
        display: flex; align-items: center; gap: 12px; margin-bottom: 24px;
        padding-bottom: 16px; border-bottom: 1px solid var(--gray-100);
    }
    .info-card-icon {
        width: 42px; height: 42px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
    }
    .info-card-icon svg { width: 20px; height: 20px; }
    .info-card-title { font-size: 15px; font-weight: 700; color: #1a1a2e; }

    .info-rows { display: flex; flex-direction: column; gap: 18px; }
    .info-row { display: flex; flex-direction: column; gap: 4px; }
    .info-label { font-size: 12px; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.4px; }
    .info-value { font-size: 14px; color: #1a1a2e; font-weight: 500; }
    .info-value.empty { color: var(--gray-400); font-style: italic; }

    /* ===== PHOTO HINT ===== */
    .photo-hint-text { font-size: 12px; color: var(--gray-400); margin-top: 6px; text-align: center; }
    .error-text { font-size: 12px; color: var(--danger); margin-top: 6px; }

    /* ===== LEVEL BADGE ===== */
    .level-badge-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        padding: 24px 28px; margin-bottom: 0;
        display: flex; align-items: center; gap: 24px;
        position: relative; overflow: hidden; cursor: pointer; transition: box-shadow 0.2s;
    }
    .level-badge-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.06); }
    .level-icon-wrap {
        width: 72px; height: 56px; border-radius: 14px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        color: white;
    }
    .level-info { flex: 1; min-width: 0; }
    .level-name { font-size: 20px; font-weight: 800; line-height: 1.2; }
    .level-subtitle { font-size: 13px; color: var(--gray-400); margin-top: 2px; }
    .level-progress-wrap { width: 220px; flex-shrink: 0; }
    .level-progress-label { font-size: 12px; color: var(--gray-400); margin-bottom: 6px; display: flex; justify-content: space-between; }
    .level-progress-track {
        width: 100%; height: 10px; background: var(--gray-100); border-radius: 99px; overflow: hidden;
    }
    .level-progress-fill {
        height: 100%; border-radius: 99px; transition: width 0.6s ease;
    }
    .level-toggle-hint {
        display: inline-flex; align-items: center; gap: 4px;
        color: var(--gray-400); transition: transform 0.3s;
    }
    .level-toggle-hint svg { transition: transform 0.3s; }
    .level-toggle-hint.open svg { transform: rotate(180deg); }

    /* ===== TIER ROADMAP ===== */
    .tier-roadmap-wrap {
        margin-bottom: 24px; overflow: hidden;
        max-height: 0; opacity: 0;
        transition: max-height 0.4s ease, opacity 0.3s ease;
    }
    .tier-roadmap-wrap.open { max-height: 800px; opacity: 1; }
    .tier-roadmap {
        background: var(--white); border: 1px solid var(--gray-200); border-top: none;
        border-radius: 0 0 18px 18px; padding: 24px 28px;
    }
    .tier-roadmap-title {
        font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom: 20px;
    }
    .tier-list { display: flex; flex-direction: column; gap: 0; position: relative; }
    .tier-item {
        display: flex; align-items: center; gap: 16px; padding: 12px 0; position: relative;
    }
    .tier-item::before {
        content: ''; position: absolute; left: 19px; top: 0; bottom: 0; width: 2px;
        background: var(--gray-200);
    }
    .tier-item:first-child::before { top: 50%; }
    .tier-item:last-child::before { bottom: 50%; }
    .tier-dot {
        width: 40px; height: 40px; border-radius: 50%; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        position: relative; z-index: 1; border: 3px solid var(--white);
    }
    .tier-dot svg { width: 18px; height: 18px; }
    .tier-dot.achieved { color: white; }
    .tier-dot.locked { background: var(--gray-100); color: var(--gray-400); border-color: var(--gray-200); }
    .tier-detail { flex: 1; min-width: 0; }
    .tier-detail-name { font-size: 15px; font-weight: 700; }
    .tier-detail-name.locked { color: var(--gray-400); }
    .tier-detail-req { font-size: 12px; color: var(--gray-400); margin-top: 1px; }
    .tier-current-badge {
        font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 50px;
        background: var(--primary-lighter); color: var(--primary-text); white-space: nowrap;
    }

    @media (max-width: 768px) {
        .profile-hero { flex-direction: column; text-align: center; padding: 28px 20px; }
        .profile-badges { justify-content: center; }
        .profile-actions { flex-direction: row; width: 100%; }
        .profile-actions > * { flex: 1; justify-content: center; }
        .info-grid { grid-template-columns: 1fr; }
        .level-badge-card { flex-wrap: wrap; padding: 20px; gap: 16px; }
        .level-icon-wrap { width: 60px; height: 48px; border-radius: 12px; }
        .level-name { font-size: 17px; }
        .level-progress-wrap { width: 100%; }
        .tier-roadmap { padding: 20px; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px;">
    <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Profil Saya</h2>
    <p style="font-size:14px;color:#9ca3af;">Kelola informasi profil dan akun Anda</p>
</div>

<!-- Profile Hero Card -->
<div style="background:#fff;border-radius:18px;border:1px solid #e5e7eb;padding:36px;display:flex;align-items:center;gap:28px;margin-bottom:24px;">
    <div style="width:100px;height:100px;border-radius:50%;flex-shrink:0;background:#f0fbfc;display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:800;color:#008a96;overflow:hidden;border:3px solid #e0f7fa;">
        @if($user->photo_url)
            <img src="{{ $user->photo_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
        @else
            {{ strtoupper(substr($user->name, 0, 1)) }}
        @endif
    </div>
    <div style="flex:1;">
        <div style="font-size:22px;font-weight:800;color:#1a1a2e;margin-bottom:4px;">{{ $user->name }}</div>
        <div style="font-size:14px;color:#6b7280;margin-bottom:12px;">{{ $user->email }}</div>
        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:50px;font-size:12px;font-weight:600;background:#f0fbfc;color:#008a96;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                Siswa
            </span>
            <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:50px;font-size:12px;font-weight:600;background:#f3f4f6;color:#6b7280;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                Bergabung {{ $user->created_at->translatedFormat('d M Y') }}
            </span>
        </div>
    </div>
    <a href="/user/profile/edit" style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:12px;font-size:14px;font-weight:600;background:#00BECF;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(0,190,207,0.25);flex-shrink:0;white-space:nowrap;">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
        Edit Profil
    </a>
</div>

<!-- Level Badge (clickable) -->
@php
    $allTiers = [
        ['name' => 'Pemula',      'min' => 0,  'color' => '#9ca3af', 'gradient' => 'linear-gradient(135deg, #9ca3af, #d1d5db)',  'req' => 'Mulai belajar'],
        ['name' => 'Bronze',      'min' => 1,  'color' => '#CD7F32', 'gradient' => 'linear-gradient(135deg, #CD7F32, #F59E0B)',  'req' => '1 kursus selesai'],
        ['name' => 'Silver',      'min' => 3,  'color' => '#A8A9AD', 'gradient' => 'linear-gradient(135deg, #A8A9AD, #D1D5DB)',  'req' => '3 kursus selesai'],
        ['name' => 'Gold',        'min' => 5,  'color' => '#FFD700', 'gradient' => 'linear-gradient(135deg, #FFD700, #FBBF24)',  'req' => '5 kursus selesai'],
        ['name' => 'Platinum',    'min' => 8,  'color' => '#00BECF', 'gradient' => 'linear-gradient(135deg, #00BECF, #14B8A6)',  'req' => '8 kursus selesai'],
        ['name' => 'Diamond',     'min' => 12, 'color' => '#60A5FA', 'gradient' => 'linear-gradient(135deg, #60A5FA, #38BDF8)',  'req' => '12 kursus selesai'],
        ['name' => 'Master',      'min' => 18, 'color' => '#A855F7', 'gradient' => 'linear-gradient(135deg, #A855F7, #8B5CF6)',  'req' => '18 kursus selesai'],
        ['name' => 'Grandmaster', 'min' => 25, 'color' => '#EF4444', 'gradient' => 'linear-gradient(135deg, #EF4444, #F97316)',  'req' => '25 kursus selesai'],
    ];
@endphp
<div class="level-badge-card" id="levelBadgeCard" style="border-color: {{ $level['color'] }}20; border-radius: 18px 18px 18px 18px;">
    <div style="position:absolute;top:0;left:0;width:5px;height:100%;background:{{ $level['gradient'] }};border-radius:18px 0 0 18px;"></div>
    <div class="level-icon-wrap" style="background:{{ $level['gradient'] }}">
        @switch($level['icon'])
            @case('fire')
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 0 0 .495-7.468 5.99 5.99 0 0 0-1.925 3.547 5.975 5.975 0 0 1-2.133-1.001A3.75 3.75 0 0 0 12 18Z" /></svg>
                @break
            @case('bolt')
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" /></svg>
                @break
            @case('gem')
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" /></svg>
                @break
            @case('crown')
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3-3h.75a.75.75 0 0 0 .75-.75V7.5a.75.75 0 0 0-1.28-.53l-3.72 3.72M16.5 18.75V12m-9 6.75a3 3 0 0 0-3-3h-.75a.75.75 0 0 1-.75-.75V7.5a.75.75 0 0 1 1.28-.53l3.72 3.72M7.5 18.75V12m4.5-7.5L7.5 9l4.5 3 4.5-3-4.5-4.5Z" /></svg>
                @break
            @case('trophy')
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3-3h.75a.75.75 0 0 0 .75-.75v-4.5a.75.75 0 0 0-.75-.75h-.75a3 3 0 0 0-3 3m-9 6a3 3 0 0 0-3-3h-.75a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 1 .75-.75h.75a3 3 0 0 1 3 3m0 0V3.375c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125V12m-7.5 0h7.5m-7.5 6.75V12m7.5 6.75V12" /></svg>
                @break
            @case('medal')
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                @break
            @default
                <svg width="28" height="28" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 0 0 1.5-.189m-1.5.189a6.01 6.01 0 0 1-1.5-.189m3.75 7.478a12.06 12.06 0 0 1-4.5 0m3.75 2.383a14.406 14.406 0 0 1-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 1 0-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg>
        @endswitch
    </div>
    <div class="level-info">
        <div class="level-name" style="color:{{ $level['color'] }}">{{ $level['name'] }}</div>
        <div class="level-subtitle">
            @if($level['is_max'])
                Level Tertinggi! {{ $level['courses_completed'] }} kursus selesai
            @else
                {{ $level['courses_completed'] }} kursus selesai &middot; {{ $level['courses_needed'] }} lagi ke {{ $level['next_name'] }}
            @endif
        </div>
    </div>
    <div class="level-progress-wrap">
        <div class="level-progress-label">
            <span>Progress</span>
            <span style="font-weight:600;color:{{ $level['color'] }}">{{ $level['progress'] }}%</span>
        </div>
        <div class="level-progress-track">
            <div class="level-progress-fill" style="width:{{ $level['progress'] }}%;background:{{ $level['gradient'] }}"></div>
        </div>
        <div class="level-toggle-hint" id="levelToggleIcon" style="font-size:11px;margin-top:6px;justify-content:center;">
            Lihat semua level
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
        </div>
    </div>
</div>

<!-- Tier Roadmap (hidden by default) -->
<div class="tier-roadmap-wrap" id="tierRoadmap">
    <div class="tier-roadmap">
        <div class="tier-roadmap-title">Tahapan Level</div>
        <div class="tier-list">
            @foreach($allTiers as $tier)
            @php
                $isAchieved = $level['courses_completed'] >= $tier['min'];
                $isCurrent = $level['name'] === $tier['name'];
            @endphp
            <div class="tier-item">
                <div class="tier-dot {{ $isAchieved ? 'achieved' : 'locked' }}" style="{{ $isAchieved ? 'background:'.$tier['gradient'].';box-shadow:0 2px 8px '.$tier['color'].'40;' : '' }}">
                    @if($isAchieved)
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    @else
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                    @endif
                </div>
                <div class="tier-detail">
                    <div class="tier-detail-name {{ !$isAchieved ? 'locked' : '' }}" style="{{ $isAchieved ? 'color:'.$tier['color'] : '' }}">{{ $tier['name'] }}</div>
                    <div class="tier-detail-req">{{ $tier['req'] }}</div>
                </div>
                @if($isCurrent)
                    <span class="tier-current-badge">Level Kamu</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Info Cards Grid -->
<div class="info-grid">
    <!-- Personal Info -->
    <div class="info-card">
        <div class="info-card-header">
            <div class="info-card-icon" style="background:var(--primary-lighter);color:var(--primary-text);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
            </div>
            <div class="info-card-title">Informasi Pribadi</div>
        </div>
        <div class="info-rows">
            <div class="info-row">
                <div class="info-label">Nama Lengkap</div>
                <div class="info-value">{{ $user->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $user->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Pekerjaan</div>
                <div class="info-value {{ !$user->occupation ? 'empty' : '' }}">{{ $user->occupation ?: 'Belum diisi' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Tanggal Lahir</div>
                <div class="info-value {{ !$user->birth_date ? 'empty' : '' }}">
                    @if($user->birth_date)
                        {{ \Carbon\Carbon::parse($user->birth_date)->translatedFormat('d F Y') }}
                        <span style="font-size:12px;color:var(--gray-400);font-weight:400;">({{ \Carbon\Carbon::parse($user->birth_date)->age }} tahun)</span>
                    @else
                        Belum diisi
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Bergabung Sejak</div>
                <div class="info-value">{{ $user->created_at->translatedFormat('d F Y') }}</div>
            </div>
        </div>
    </div>

    <!-- Contact Info -->
    <div class="info-card">
        <div class="info-card-header">
            <div class="info-card-icon" style="background:#ede9fe;color:#7c3aed;">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
            </div>
            <div class="info-card-title">Kontak & Alamat</div>
        </div>
        <div class="info-rows">
            <div class="info-row">
                <div class="info-label">Nomor Telepon</div>
                <div class="info-value {{ !$user->number_phone ? 'empty' : '' }}">{{ $user->number_phone ?: 'Belum diisi' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Alamat</div>
                <div class="info-value {{ !$user->address ? 'empty' : '' }}">{{ $user->address ?: 'Belum diisi' }}</div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div style="margin-top:20px;padding:14px 20px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;color:#16a34a;font-size:14px;font-weight:600;display:flex;align-items:center;gap:8px;">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
    {{ session('success') }}
</div>
@endif
@endsection

@section('scripts')
<script>
    document.getElementById('levelBadgeCard').addEventListener('click', function() {
        var roadmap = document.getElementById('tierRoadmap');
        var icon = document.getElementById('levelToggleIcon');
        var card = this;
        var isOpen = roadmap.classList.toggle('open');
        icon.classList.toggle('open', isOpen);
        card.style.borderRadius = isOpen ? '18px 18px 0 0' : '18px';
    });
</script>
@endsection
