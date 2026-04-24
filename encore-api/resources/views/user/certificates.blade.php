@extends('user.layout')
@section('title', 'Sertifikat')

@section('styles')
<style>
    /* ===== PAGE HEADER ===== */
    .page-header { margin-bottom: 48px; display: flex; align-items: center; justify-content: space-between; }
    .page-header h2 { font-size: 24px; font-weight: 800; color: var(--dark); margin-bottom: 6px; }
    .page-header p { font-size: 14px; color: var(--gray-400); }
    .header-badge {
        display: flex; align-items: center; gap: 10px;
        background: var(--primary-lighter); padding: 12px 22px; border-radius: 14px;
    }
    .header-badge-icon {
        width: 40px; height: 40px; border-radius: 50%; background: var(--primary-light);
        display: flex; align-items: center; justify-content: center;
    }
    .header-badge-icon svg { width: 20px; height: 20px; color: var(--primary-text); }
    .header-badge-value { font-size: 24px; font-weight: 800; color: var(--dark); line-height: 1; }
    .header-badge-label { font-size: 11px; color: var(--gray-400); font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; }

    /* ===== CERT GRID ===== */
    .cert-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; }
    .cert-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200);
        overflow: hidden; text-decoration: none; color: inherit; transition: all 0.3s;
        display: flex; flex-direction: column;
    }
    .cert-card:hover { box-shadow: 0 12px 36px rgba(0,0,0,0.08); transform: translateY(-4px); border-color: transparent; }

    /* Certificate Preview Thumbnail */
    .cert-thumb {
        position: relative; width: 100%; height: 200px; overflow: hidden;
        background: #f0fafa;
        display: flex; align-items: center; justify-content: center; padding: 12px 14px;
    }
    .cert-preview {
        width: 100%; height: 100%; border: 2px solid #00BECF;
        position: relative; display: flex; flex-direction: column; align-items: center;
        justify-content: center; padding: 6px 10px; text-align: center;
        background: #fff;
    }
    .cert-preview-inner {
        position: absolute; inset: 2px; border: 1px solid #B0E8ED; pointer-events: none;
    }
    .cert-preview-strip-top {
        position: absolute; top: 0; left: 0; right: 0; height: 2px; background: #00BECF;
    }
    .cert-preview-strip-bottom {
        position: absolute; bottom: 0; left: 0; right: 0; height: 2px; background: #00BECF;
    }
    .cert-side-accent {
        position: absolute; top: 50%; width: 5px; height: 16px; margin-top: -8px;
        background: #00BECF;
    }
    .cert-side-accent.left { left: -2px; border-radius: 0 2px 2px 0; }
    .cert-side-accent.right { right: -2px; border-radius: 2px 0 0 2px; }
    .cert-corner {
        position: absolute; width: 8px; height: 8px; border: 1.5px solid #00BECF; z-index: 1;
    }
    .cert-corner.tl { top: 4px; left: 4px; border-right: none; border-bottom: none; }
    .cert-corner.tr { top: 4px; right: 4px; border-left: none; border-bottom: none; }
    .cert-corner.bl { bottom: 4px; left: 4px; border-right: none; border-top: none; }
    .cert-corner.br { bottom: 4px; right: 4px; border-left: none; border-top: none; }
    .cert-p-brand {
        font-size: 6px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;
        color: #00BECF; font-style: italic;
    }
    .cert-p-line { width: 20px; height: 1.5px; background: #00BECF; margin: 2px auto; }
    .cert-p-title { font-size: 11px; font-weight: 700; color: #1F2937; }
    .cert-p-sub {
        font-size: 5px; text-transform: uppercase; letter-spacing: 1.5px; color: #9CA3AF;
        margin-bottom: 2px;
    }
    .cert-p-given { font-size: 6px; color: #6B7280; font-style: italic; margin-bottom: 1px; }
    .cert-p-name {
        font-size: 10px; font-weight: 700; color: #1F2937;
        display: inline-block; padding: 0 10px 1px; border-bottom: 1px solid #00BECF;
        max-width: 90%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .cert-p-desc {
        font-size: 5.5px; color: #4B5563; margin-top: 2px; line-height: 1.3;
        max-width: 95%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .cert-p-desc b { color: #00BECF; font-weight: 700; }
    .cert-p-meta {
        display: flex; justify-content: center; gap: 0; margin-top: 3px; width: 90%;
    }
    .cert-p-meta-col {
        flex: 1; text-align: center; padding: 0 4px;
    }
    .cert-p-meta-col + .cert-p-meta-col { border-left: 1px solid #E5E7EB; }
    .cert-p-meta-label { font-size: 4px; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.8px; }
    .cert-p-meta-val { font-size: 5.5px; font-weight: 700; color: #1F2937; }
    .cert-p-badge {
        display: inline-block; font-size: 5px; font-weight: 700; letter-spacing: 0.3px;
        background: #E0F7FA; color: #00838F; border: 1px solid #B2EBF2;
        padding: 1px 6px; border-radius: 4px; margin-top: 3px;
    }
    .cert-p-footer {
        font-size: 4px; color: #9CA3AF; margin-top: 2px;
    }

    /* Card body */
    .cert-body { padding: 20px 22px; flex: 1; display: flex; flex-direction: column; }
    .cert-title {
        font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 16px;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        line-height: 1.45;
    }
    .cert-meta { margin-top: auto; display: flex; flex-direction: column; gap: 10px; }
    .cert-meta-row {
        display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--gray-500);
    }
    .cert-meta-row svg { width: 16px; height: 16px; flex-shrink: 0; color: var(--gray-400); }

    .cert-footer {
        padding: 14px 22px; border-top: 1px solid var(--gray-100);
        display: flex; align-items: center; justify-content: space-between;
    }
    .cert-view-link {
        font-size: 13px; font-weight: 600; color: var(--primary-text);
        display: inline-flex; align-items: center; gap: 4px; transition: gap 0.2s;
    }
    .cert-card:hover .cert-view-link { gap: 8px; }
    .cert-view-link svg { width: 16px; height: 16px; }
    .cert-download-btn {
        width: 34px; height: 34px; border-radius: 10px; border: 1px solid var(--gray-200);
        background: var(--white); display: flex; align-items: center; justify-content: center;
        color: var(--gray-400); transition: all 0.2s; text-decoration: none;
    }
    .cert-download-btn:hover { background: var(--primary-lighter); color: var(--primary-text); border-color: var(--primary); }
    .cert-download-btn svg { width: 16px; height: 16px; }

    /* Pagination */
    .pagination-wrap { margin-top: 36px; display: flex; justify-content: center; }

    /* Empty state */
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
        .page-header { flex-direction: column; align-items: flex-start; gap: 16px; }
        .cert-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px;">
    <div style="display:flex;align-items:center;justify-content:space-between;">
        <div>
            <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Sertifikat</h2>
            <p style="font-size:14px;color:#9ca3af;">Pencapaian yang telah kamu raih dari kursus yang diselesaikan</p>
        </div>
        <div class="header-badge">
            <div class="header-badge-icon" style="background:var(--primary);">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="5"/><path d="M8.5 13.5 7 21l5-3 5 3-1.5-7.5"/></svg>
            </div>
            <div>
                <div class="header-badge-value">{{ $certificates->total() }}</div>
                <div class="header-badge-label">Sertifikat</div>
            </div>
        </div>
    </div>
</div>

@if($certificates->isEmpty())
<div class="empty-card">
    <div class="empty-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" /></svg>
    </div>
    <h3>Belum ada sertifikat</h3>
    <p>Selesaikan kursus untuk mendapatkan sertifikat pertama kamu.</p>
    <a href="/courses" class="btn btn-primary">Jelajahi Kursus</a>
</div>
@else
<div class="cert-grid">
    @foreach($certificates as $cert)
    <div class="cert-card">
        <a href="/user/certificates/{{ $cert->id }}" style="text-decoration:none;color:inherit;">
            <div class="cert-thumb">
                <div class="cert-preview">
                    <div class="cert-preview-inner"></div>
                    <div class="cert-preview-strip-top"></div>
                    <div class="cert-preview-strip-bottom"></div>
                    <div class="cert-corner tl"></div>
                    <div class="cert-corner tr"></div>
                    <div class="cert-corner bl"></div>
                    <div class="cert-corner br"></div>
                    <div class="cert-side-accent left"></div>
                    <div class="cert-side-accent right"></div>

                    <div class="cert-p-brand">E D U G A E N I</div>
                    <div class="cert-p-line"></div>
                    <div class="cert-p-title">Sertifikat Kelulusan</div>
                    <div class="cert-p-sub">CERTIFICATE OF COMPLETION</div>
                    <div class="cert-p-given">Diberikan kepada:</div>
                    <div class="cert-p-name">{{ auth()->user()->name }}</div>
                    <div class="cert-p-desc">Telah berhasil menyelesaikan kursus <b>"{{ $cert->course->title ?? '-' }}"</b></div>
                    <div class="cert-p-meta">
                        <div class="cert-p-meta-col">
                            <div class="cert-p-meta-label">Instruktur</div>
                            <div class="cert-p-meta-val">{{ $cert->course->instructors->first()?->name ?? '-' }}</div>
                        </div>
                        <div class="cert-p-meta-col">
                            <div class="cert-p-meta-label">Tanggal</div>
                            <div class="cert-p-meta-val">{{ $cert->claimed_at->format('d M Y') }}</div>
                        </div>
                        <div class="cert-p-meta-col">
                            <div class="cert-p-meta-label">No. Sertifikat</div>
                            <div class="cert-p-meta-val">{{ $cert->certificate_number }}</div>
                        </div>
                    </div>
                    <div class="cert-p-badge">TERVERIFIKASI</div>
                    <div class="cert-p-footer">Sertifikat ini diterbitkan oleh EduGaeni Learning Platform.</div>
                </div>
            </div>
            <div class="cert-body">
                <div class="cert-title">{{ $cert->course->title ?? '-' }}</div>
                <div class="cert-meta">
                    <div class="cert-meta-row">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" /></svg>
                        <span style="font-family:monospace;letter-spacing:0.5px;">{{ $cert->certificate_number }}</span>
                    </div>
                    <div class="cert-meta-row">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                        Diperoleh {{ $cert->claimed_at->translatedFormat('d M Y') }}
                    </div>
                </div>
            </div>
        </a>
        <div class="cert-footer">
            <a href="/user/certificates/{{ $cert->id }}" class="cert-view-link">
                Lihat Detail
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
            </a>
            <a href="/user/certificates/{{ $cert->id }}/download" class="cert-download-btn" title="Download PDF">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
            </a>
        </div>
    </div>
    @endforeach
</div>

<div class="pagination-wrap">
    {{ $certificates->links() }}
</div>
@endif
@endsection
