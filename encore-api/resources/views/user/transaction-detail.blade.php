@extends('user.layout')
@section('title', 'Detail Transaksi')

@section('styles')
<style>
    .back-link {
        display: inline-flex; align-items: center; gap: 6px; font-size: 14px;
        color: var(--gray-500); text-decoration: none; margin-bottom: 20px; transition: color 0.2s;
    }
    .back-link:hover { color: var(--primary-text); }
    .back-link svg { width: 18px; height: 18px; }

    .detail-layout { display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px; max-width: 900px; }

    /* Status banner */
    .status-banner {
        border-radius: 20px; padding: 32px; color: white; text-align: center;
        position: relative; overflow: hidden;
    }
    .status-banner::before {
        content: ''; position: absolute; top: -30px; right: -30px;
        width: 140px; height: 140px; border-radius: 50%; background: rgba(255,255,255,0.08);
    }
    .status-banner.success { background: linear-gradient(135deg, #059669, #047857); }
    .status-banner.pending { background: linear-gradient(135deg, #d97706, #b45309); }
    .status-banner.failed { background: linear-gradient(135deg, #dc2626, #b91c1c); }
    .status-banner.expired { background: linear-gradient(135deg, #6b7280, #4b5563); }

    .status-icon-lg {
        width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 14px;
        background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center;
        position: relative;
    }
    .status-icon-lg svg { width: 32px; height: 32px; }
    .status-title { font-size: 20px; font-weight: 700; margin-bottom: 4px; position: relative; }
    .status-date { font-size: 13px; opacity: 0.75; position: relative; }
    .status-amount {
        font-size: 28px; font-weight: 800; margin-top: 16px; position: relative;
    }

    /* Info cards */
    .info-card {
        background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); padding: 24px;
    }
    .info-card-label {
        font-size: 11px; font-weight: 700; color: var(--gray-400);
        text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 16px;
    }

    .course-block { display: flex; gap: 14px; align-items: center; }
    .course-block-thumb {
        width: 72px; height: 54px; border-radius: 10px; overflow: hidden; flex-shrink: 0;
        background: var(--primary-light);
    }
    .course-block-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .course-block-info { flex: 1; min-width: 0; }
    .course-block-cat { font-size: 11px; font-weight: 600; color: var(--primary-text); margin-bottom: 2px; }
    .course-block-title { font-size: 14px; font-weight: 700; color: var(--dark); }
    .course-block-instructor { font-size: 12px; color: var(--gray-400); margin-top: 2px; }

    .detail-rows { display: flex; flex-direction: column; gap: 14px; }
    .detail-row { display: flex; justify-content: space-between; align-items: center; }
    .detail-row .dlabel { font-size: 13px; color: var(--gray-500); }
    .detail-row .dvalue { font-size: 13px; font-weight: 600; color: var(--dark); }

    .summary-divider { border: none; border-top: 1px dashed var(--gray-200); margin: 4px 0; }
    .summary-total .dvalue { font-size: 17px; color: var(--primary-text); font-weight: 800; }

    .info-stack { display: flex; flex-direction: column; gap: 20px; }

    .action-bar { margin-top: 24px; display: flex; gap: 12px; }

    @media (max-width: 768px) {
        .detail-layout { grid-template-columns: 1fr; }
        .status-banner { padding: 24px 20px; }
        .status-amount { font-size: 24px; }
    }
</style>
@endsection

@section('content')
<a href="/user/transactions" class="back-link">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
    Kembali ke Transaksi
</a>

@php $payStatus = $transaction->payment->status ?? 'unknown'; @endphp

<div class="detail-layout">
    <!-- Left column -->
    <div>
        <!-- Status Banner -->
        <div class="status-banner {{ $payStatus }}" style="margin-bottom: 20px;">
            <div class="status-icon-lg">
                @if($payStatus === 'success')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                @elseif($payStatus === 'pending')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                @elseif($payStatus === 'failed')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                @endif
            </div>
            <div class="status-title">
                {{ $payStatus === 'success' ? 'Pembayaran Berhasil' : ($payStatus === 'pending' ? 'Menunggu Pembayaran' : ($payStatus === 'failed' ? 'Pembayaran Gagal' : 'Pembayaran Kedaluwarsa')) }}
            </div>
            <div class="status-date">{{ $transaction->created_at->translatedFormat('d F Y, H:i') }}</div>
            <div class="status-amount">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</div>
        </div>

        <!-- Course -->
        @if($transaction->course)
        <div class="info-card">
            <div class="info-card-label">Kursus</div>
            <div class="course-block">
                @if($transaction->course->thumbnail)
                <div class="course-block-thumb">
                    <img src="{{ $transaction->course->thumbnail }}" alt="">
                </div>
                @endif
                <div class="course-block-info">
                    @if($transaction->course->typeCourse)
                        <div class="course-block-cat">{{ $transaction->course->typeCourse->name }}</div>
                    @endif
                    <div class="course-block-title">{{ $transaction->course->title }}</div>
                    @if($transaction->course->instructors->isNotEmpty())
                        <div class="course-block-instructor">{{ $transaction->course->instructors->pluck('name')->join(', ') }}</div>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Right column -->
    <div class="info-stack">
        <!-- Payment Info -->
        <div class="info-card">
            <div class="info-card-label">Info Pembayaran</div>
            <div class="detail-rows">
                <div class="detail-row">
                    <span class="dlabel">Metode</span>
                    <span class="dvalue">{{ ucfirst($transaction->payment->method ?? '-') }}</span>
                </div>
                <div class="detail-row">
                    <span class="dlabel">Tanggal</span>
                    <span class="dvalue">{{ $transaction->date?->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                @if($transaction->voucher)
                <div class="detail-row">
                    <span class="dlabel">Voucher</span>
                    <span class="dvalue" style="font-family:monospace;letter-spacing:0.5px">{{ $transaction->voucher->code }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Summary -->
        <div class="info-card">
            <div class="info-card-label">Ringkasan Pembayaran</div>
            <div class="detail-rows">
                @php
                    $originalPrice = $transaction->course ? ($transaction->course->getRawOriginal('price') ?? 0) : 0;
                    $discount = $transaction->discount_amount ?? 0;
                @endphp
                <div class="detail-row">
                    <span class="dlabel">Harga Kursus</span>
                    <span class="dvalue">Rp {{ number_format($originalPrice, 0, ',', '.') }}</span>
                </div>
                @if($discount > 0)
                <div class="detail-row">
                    <span class="dlabel">Diskon</span>
                    <span class="dvalue" style="color:var(--success)">- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                </div>
                @endif
                <hr class="summary-divider">
                <div class="detail-row summary-total">
                    <span class="dlabel" style="font-weight:600;color:var(--dark)">Total</span>
                    <span class="dvalue">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="action-bar">
            @if($payStatus === 'pending' && $transaction->payment && $transaction->payment->payment_gateway_id)
                <a href="/user/payment/{{ $transaction->payment->id }}/pending" class="btn btn-primary" style="flex:1;justify-content:center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                    Bayar Sekarang
                </a>
            @elseif($payStatus === 'success' && $transaction->course)
                <a href="{{ route('courses.play', $transaction->course) }}" class="btn btn-primary" style="flex:1;justify-content:center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" /></svg>
                    Lihat Kursus
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
