@extends('user.layout')
@section('title', 'Berita & Event')

@section('content')
<div style="margin-bottom: 32px;">
    <h1 style="font-size: 24px; font-weight: 800; color: var(--dark); margin-bottom: 4px;">Berita & Event</h1>
    <p style="color: var(--gray-500); font-size: 14px;">Informasi terbaru seputar kursus dan kegiatan EduGaeni.</p>
</div>

@if($newsEvents->count())
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;">
    @foreach($newsEvents as $item)
    <div style="background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); overflow: hidden; transition: box-shadow 0.2s;">
        {{-- Thumbnail --}}
        <div style="width: 100%; height: 180px; background: var(--gray-100); overflow: hidden;">
            @if($item->thumbnail)
                <img src="{{ $item->thumbnail }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            @elseif($item->file)
                <img src="{{ $item->file }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg, #e0f7fa, #00BECF);">
                    <svg style="width:40px;height:40px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6V7.5Z" />
                    </svg>
                </div>
            @endif
        </div>

        {{-- Content --}}
        <div style="padding: 20px;">
            {{-- Category badge --}}
            <div style="margin-bottom: 10px;">
                @if($item->category === 'event')
                    <span style="display:inline-block;padding:4px 10px;border-radius:99px;font-size:11px;font-weight:600;background:#FEF3C7;color:#D97706;">Event</span>
                @else
                    <span style="display:inline-block;padding:4px 10px;border-radius:99px;font-size:11px;font-weight:600;background:#DBEAFE;color:#2563EB;">News</span>
                @endif
                @if($item->event_date)
                    <span style="font-size:12px;color:var(--gray-400);margin-left:8px;">{{ \Carbon\Carbon::parse($item->event_date)->format('d M Y') }}</span>
                @endif
            </div>

            {{-- Title --}}
            <h3 style="font-size:15px;font-weight:700;color:var(--dark);margin-bottom:8px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                {{ $item->title }}
            </h3>

            {{-- Excerpt --}}
            <p style="font-size:13px;color:var(--gray-500);line-height:1.6;margin-bottom:14px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                {{ Str::limit(strip_tags($item->description), 120) }}
            </p>

            {{-- Date --}}
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="font-size:12px;color:var(--gray-400);">{{ $item->created_at->format('d M Y') }}</span>
                @if($item->link)
                    <a href="{{ $item->link }}" target="_blank" rel="noopener" style="font-size:13px;font-weight:600;color:var(--primary-text);text-decoration:none;">
                        Selengkapnya &rarr;
                    </a>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($newsEvents->hasPages())
<div style="display:flex;justify-content:center;margin-top:32px;">
    {{ $newsEvents->links() }}
</div>
@endif

@else
<div style="text-align:center;padding:80px 0;">
    <svg style="width:64px;height:64px;color:var(--gray-300);margin:0 auto 16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6V7.5Z" />
    </svg>
    <h3 style="font-size:18px;font-weight:600;color:var(--gray-500);margin-bottom:4px;">Belum ada berita & event</h3>
    <p style="color:var(--gray-400);font-size:14px;">Nantikan informasi terbaru dari kami.</p>
</div>
@endif

@push('styles')
<style>
    @media (max-width: 1024px) {
        [style*="grid-template-columns: repeat(3"] { grid-template-columns: repeat(2, 1fr) !important; }
    }
    @media (max-width: 640px) {
        [style*="grid-template-columns: repeat(3"] { grid-template-columns: 1fr !important; }
    }
</style>
@endpush
@endsection
