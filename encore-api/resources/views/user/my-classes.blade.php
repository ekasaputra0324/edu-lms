@extends('user.layout')
@section('title', 'Kelas Saya')

@section('styles')
<style>
    .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 380px)); gap: 24px; }
    .course-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        overflow: hidden; transition: all 0.3s; display: flex; flex-direction: column;
    }
    .course-card:hover { box-shadow: 0 12px 36px rgba(0,0,0,0.08); transform: translateY(-4px); border-color: transparent; }

    .course-thumb { position: relative; width: 100%; height: 180px; overflow: hidden; }
    .course-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .course-card:hover .course-thumb img { transform: scale(1.08); }
    .course-thumb::after {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(180deg, transparent 50%, rgba(0,0,0,0.45) 100%);
    }
    .course-thumb-placeholder {
        width: 100%; height: 100%;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        display: flex; align-items: center; justify-content: center;
    }
    .course-thumb-placeholder svg { width: 52px; height: 52px; color: rgba(255,255,255,0.3); }

    .course-cat-tag {
        position: absolute; top: 14px; left: 14px; z-index: 1;
        font-size: 11px; font-weight: 600; color: white;
        background: rgba(255,255,255,0.2); backdrop-filter: blur(8px);
        padding: 5px 14px; border-radius: 50px; letter-spacing: 0.2px;
    }
    .course-completed-badge {
        position: absolute; top: 14px; right: 14px; z-index: 1;
        display: inline-flex; align-items: center; gap: 4px;
        background: rgba(255,255,255,0.92); backdrop-filter: blur(8px);
        padding: 6px 12px; border-radius: 50px; font-size: 12px; font-weight: 700; color: #059669;
    }
    .course-completed-badge svg { width: 14px; height: 14px; }

    .course-body { padding: 20px 22px; flex: 1; display: flex; flex-direction: column; }
    .course-title {
        font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 8px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        line-height: 1.45;
    }
    .course-instructor { font-size: 13px; color: var(--gray-500); margin-bottom: 16px; }
    .course-instructor svg { width: 14px; height: 14px; vertical-align: -2px; margin-right: 4px; }

    /* Progress bar */
    .progress-section { margin-top: auto; }
    .progress-info { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; }
    .progress-label { font-size: 12px; color: var(--gray-500); }
    .progress-percent { font-size: 13px; font-weight: 700; color: var(--primary-text); }
    .progress-bar-track {
        width: 100%; height: 8px; background: var(--gray-100); border-radius: 50px; overflow: hidden;
    }
    .progress-bar-fill {
        height: 100%; border-radius: 50px; transition: width 0.6s ease;
        background: linear-gradient(90deg, #00BECF, #00a8b8);
    }
    .progress-bar-fill.completed { background: linear-gradient(90deg, #10b981, #059669); }

    .course-footer {
        padding: 14px 22px; border-top: 1px solid var(--gray-100);
        display: flex; align-items: center; justify-content: space-between;
    }
    .course-stats { display: flex; align-items: center; gap: 16px; font-size: 12px; color: var(--gray-400); }
    .course-stats span { display: flex; align-items: center; gap: 4px; }
    .course-stats svg { width: 14px; height: 14px; }
    .course-play-btn {
        display: inline-flex; align-items: center; gap: 6px;
        font-size: 13px; font-weight: 600; color: var(--primary-text);
        text-decoration: none; transition: gap 0.2s;
    }
    .course-card:hover .course-play-btn { gap: 10px; }
    .course-play-btn svg { width: 16px; height: 16px; }

    /* Empty */
    .empty-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        text-align: center; padding: 80px 24px;
    }
    .empty-icon {
        width: 88px; height: 88px; border-radius: 50%; margin: 0 auto 24px;
        background: var(--primary-lighter); display: flex; align-items: center; justify-content: center;
    }
    .empty-icon svg { width: 40px; height: 40px; color: var(--primary-text); }
    .empty-card h3 { font-size: 18px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .empty-card p { font-size: 14px; color: var(--gray-400); margin-bottom: 24px; max-width: 340px; margin-left: auto; margin-right: auto; }

    @media (max-width: 768px) {
        .course-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px;">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <div>
            <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Kelas Saya</h2>
            <p style="font-size:14px;color:#9ca3af;">Kursus yang sudah kamu beli dan sedang dipelajari</p>
        </div>
        @if($courses->isNotEmpty())
        <div style="display:flex;align-items:center;gap:10px;background:#f0fbfc;padding:12px 22px;border-radius:14px;">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
            </div>
            <div>
                <div style="font-size:24px;font-weight:800;color:#1a1a2e;line-height:1;">{{ $courses->count() }}</div>
                <div style="font-size:11px;color:#9ca3af;font-weight:600;text-transform:uppercase;letter-spacing:0.3px;">Kursus</div>
            </div>
        </div>
        @endif
    </div>
</div>

@if($courses->isEmpty())
<div class="empty-card">
    <div class="empty-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
    </div>
    <h3>Belum ada kelas</h3>
    <p>Kamu belum membeli kursus apapun. Jelajahi kursus yang tersedia dan mulai belajar!</p>
    <a href="/courses" style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:12px;font-size:14px;font-weight:600;background:#00BECF;color:#fff;text-decoration:none;box-shadow:0 2px 8px rgba(0,190,207,0.25);">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        Jelajahi Kursus
    </a>
</div>
@else
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,380px));gap:24px;">
    @foreach($courses as $course)
    <div class="course-card">
        <a href="{{ route('courses.play', $course) }}" style="text-decoration:none;color:inherit;">
            <div class="course-thumb">
                @if($course->thumbnail)
                    <img src="{{ $course->thumbnail }}" alt="">
                @else
                    <div class="course-thumb-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                    </div>
                @endif
                @if($course->typeCourse)
                    <span class="course-cat-tag">{{ $course->typeCourse->name }}</span>
                @endif
                @if($course->progress >= 100)
                    <span class="course-completed-badge">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                        Selesai
                    </span>
                @endif
            </div>
            <div class="course-body">
                <div class="course-title">{{ $course->title }}</div>
                @if($course->instructors->isNotEmpty())
                <div class="course-instructor">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    {{ $course->instructors->pluck('name')->join(', ') }}
                </div>
                @endif
                <div class="progress-section">
                    <div class="progress-info">
                        <span class="progress-label">{{ $course->completed_count }}/{{ $course->total_materials }} materi</span>
                        <span class="progress-percent">{{ $course->progress }}%</span>
                    </div>
                    <div class="progress-bar-track">
                        <div class="progress-bar-fill {{ $course->progress >= 100 ? 'completed' : '' }}" style="width: {{ $course->progress }}%"></div>
                    </div>
                </div>
            </div>
        </a>
        <div class="course-footer">
            <div class="course-stats">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776" /></svg>
                    {{ $course->total_materials }} materi
                </span>
                @if($course->user_certificate)
                <span style="color:#059669;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
                    Bersertifikat
                </span>
                @endif
            </div>
            <a href="{{ route('courses.play', $course) }}" class="course-play-btn">
                {{ $course->progress >= 100 ? 'Lihat Kursus' : 'Lanjutkan' }}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
            </a>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
