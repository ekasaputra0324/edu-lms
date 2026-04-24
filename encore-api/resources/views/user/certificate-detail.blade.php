@extends('user.layout')
@section('title', 'Detail Sertifikat')

@section('styles')
<style>
    .back-btn {
        display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600;
        color: var(--white); text-decoration: none; margin-bottom: 32px; transition: all 0.2s;
        background: var(--primary); border: none; padding: 12px 24px; border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,190,207,0.25);
    }
    .back-btn:hover { background: var(--primary-dark); box-shadow: 0 4px 14px rgba(0,190,207,0.35); }
    .back-btn svg { width: 18px; height: 18px; }

    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }

    /* Certificate card */
    .cert-main-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        padding: 36px; text-align: center;
    }
    .cert-icon-wrap {
        width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 20px;
        background: var(--primary-lighter); display: flex; align-items: center; justify-content: center;
    }
    .cert-icon-wrap svg { width: 36px; height: 36px; color: var(--primary-text); }
    .cert-main-title { font-size: 20px; font-weight: 800; color: var(--dark); margin-bottom: 8px; }
    .cert-number-box {
        display: inline-block; font-size: 14px; font-family: monospace; letter-spacing: 1.5px;
        background: var(--primary-lighter); color: var(--primary-text); font-weight: 600;
        padding: 10px 24px; border-radius: 10px; margin-bottom: 10px;
    }
    .cert-date { font-size: 13px; color: var(--gray-400); margin-bottom: 28px; }
    .cert-status {
        display: inline-flex; align-items: center; gap: 6px;
        background: #f0fdf4; color: #16a34a; padding: 8px 18px; border-radius: 50px;
        font-size: 13px; font-weight: 600; margin-bottom: 28px;
    }
    .cert-status svg { width: 16px; height: 16px; }
    .cert-actions { display: flex; gap: 12px; justify-content: center; }

    /* Info cards */
    .info-stack { display: flex; flex-direction: column; gap: 20px; }
    .info-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200); padding: 24px;
    }
    .info-card-header {
        display: flex; align-items: center; gap: 12px; margin-bottom: 20px;
    }
    .info-card-icon {
        width: 40px; height: 40px; border-radius: 12px;
        background: var(--primary-lighter); display: flex; align-items: center; justify-content: center;
    }
    .info-card-icon svg { width: 20px; height: 20px; color: var(--primary-text); }
    .info-card-title { font-size: 15px; font-weight: 700; color: var(--dark); }

    /* Course block */
    .course-row { display: flex; gap: 16px; align-items: center; }
    .course-row-thumb {
        width: 80px; height: 60px; border-radius: 12px; overflow: hidden; flex-shrink: 0;
        background: var(--primary-lighter);
    }
    .course-row-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .course-row-info { flex: 1; min-width: 0; }
    .course-row-cat { font-size: 11px; font-weight: 700; color: var(--primary-text); text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 3px; }
    .course-row-title { font-size: 15px; font-weight: 700; color: var(--dark); margin-bottom: 2px; }
    .course-row-instructor { font-size: 13px; color: var(--gray-400); }

    /* Detail rows */
    .detail-rows { display: flex; flex-direction: column; gap: 16px; }
    .detail-row { display: flex; justify-content: space-between; align-items: center; }
    .detail-row .dlabel { font-size: 13px; color: var(--gray-400); }
    .detail-row .dvalue { font-size: 13px; font-weight: 600; color: var(--dark); }
    .detail-row .dvalue.mono { font-family: monospace; letter-spacing: 0.5px; }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
        .cert-main-card { padding: 28px 20px; }
        .cert-actions { flex-direction: column; }
    }
</style>
@endsection

@section('content')
<a href="/user/certificates" style="display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#fff;text-decoration:none;margin-bottom:32px;background:#00BECF;padding:12px 24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,190,207,0.25);transition:all 0.2s;">
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
    Kembali ke Sertifikat
</a>

<div class="detail-grid">
    <!-- Left: Certificate Card -->
    <div class="cert-main-card">
        <div class="cert-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
        </div>
        <div class="cert-main-title">Sertifikat Kelulusan</div>
        <div class="cert-number-box">{{ $certificate->certificate_number }}</div>
        <div class="cert-date">Diperoleh {{ $certificate->claimed_at->translatedFormat('d F Y') }}</div>
        <div class="cert-status">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            Terverifikasi
        </div>
        <div class="cert-actions">
            <a href="/user/certificates/{{ $certificate->id }}/download" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                Download PDF
            </a>
        </div>
    </div>

    <!-- Right: Info -->
    <div class="info-stack">
        @if($certificate->course)
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                </div>
                <div class="info-card-title">Kursus</div>
            </div>
            <div class="course-row">
                @if($certificate->course->thumbnail)
                <div class="course-row-thumb">
                    <img src="{{ $certificate->course->thumbnail }}" alt="">
                </div>
                @endif
                <div class="course-row-info">
                    @if($certificate->course->typeCourse)
                        <div class="course-row-cat">{{ $certificate->course->typeCourse->name }}</div>
                    @endif
                    <div class="course-row-title">{{ $certificate->course->title }}</div>
                    @if($certificate->course->instructors->isNotEmpty())
                        <div class="course-row-instructor">{{ $certificate->course->instructors->pluck('name')->join(', ') }}</div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <div class="info-card">
            <div class="info-card-header">
                <div class="info-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                </div>
                <div class="info-card-title">Detail Informasi</div>
            </div>
            <div class="detail-rows">
                <div class="detail-row">
                    <span class="dlabel">Nomor Sertifikat</span>
                    <span class="dvalue mono">{{ $certificate->certificate_number }}</span>
                </div>
                <div class="detail-row">
                    <span class="dlabel">Tanggal Klaim</span>
                    <span class="dvalue">{{ $certificate->claimed_at->translatedFormat('d F Y') }}</span>
                </div>
                @if($certificate->course)
                <div class="detail-row">
                    <span class="dlabel">Total Materi</span>
                    <span class="dvalue">{{ $certificate->course->materials->count() }} materi</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
