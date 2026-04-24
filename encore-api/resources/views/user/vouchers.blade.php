@extends('user.layout')
@section('title', 'Voucher Saya')

@section('styles')
<style>
    /* ===== HEADER BANNER ===== */
    .page-banner {
        background: linear-gradient(135deg, #e11d48 0%, #be123c 50%, #9f1239 100%);
        border-radius: 20px; padding: 28px 32px; color: white; margin-bottom: 28px;
        position: relative; overflow: hidden;
    }
    .page-banner::before {
        content: ''; position: absolute; top: -30px; right: -30px;
        width: 160px; height: 160px; border-radius: 50%; background: rgba(255,255,255,0.08);
    }
    .page-banner::after {
        content: ''; position: absolute; bottom: -50px; right: 80px;
        width: 120px; height: 120px; border-radius: 50%; background: rgba(255,255,255,0.05);
    }
    .page-banner h1 { font-size: 22px; font-weight: 700; margin-bottom: 4px; position: relative; }
    .page-banner p { font-size: 14px; opacity: 0.8; position: relative; }

    /* ===== VOUCHER GRID ===== */
    .voucher-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px, 1fr)); gap: 16px; }

    /* Voucher ticket style */
    .voucher-ticket {
        background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200);
        display: flex; overflow: hidden; cursor: pointer; transition: all 0.25s;
        position: relative;
    }
    .voucher-ticket:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); transform: translateY(-2px); }

    .voucher-ticket-left {
        width: 100px; flex-shrink: 0; padding: 20px 16px; text-align: center;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        position: relative;
    }
    .voucher-ticket-left.active { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; }
    .voucher-ticket-left.used { background: var(--gray-100); color: var(--gray-400); }
    .voucher-ticket-left.expired { background: #fef2f2; color: #dc2626; }

    /* Notch effect */
    .voucher-ticket-left::after {
        content: ''; position: absolute; right: -10px; top: 50%; transform: translateY(-50%);
        width: 20px; height: 20px; border-radius: 50%; background: #f0f2f5;
        border: 1px solid var(--gray-200); border-left: none;
    }

    .voucher-discount-value { font-size: 28px; font-weight: 800; line-height: 1; }
    .voucher-discount-type { font-size: 12px; font-weight: 600; margin-top: 4px; opacity: 0.85; }

    .voucher-ticket-right { flex: 1; padding: 18px 20px; }
    .voucher-ticket-code {
        font-size: 16px; font-weight: 700; color: var(--dark); font-family: monospace;
        letter-spacing: 1.5px; margin-bottom: 8px;
    }
    .voucher-ticket-desc { font-size: 13px; color: var(--gray-500); margin-bottom: 10px; }
    .voucher-ticket-meta {
        display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--gray-400);
    }
    .voucher-ticket-meta svg { width: 14px; height: 14px; flex-shrink: 0; }

    .voucher-ticket-status { position: absolute; top: 14px; right: 16px; }

    /* ===== EMPTY ===== */
    .empty-state-card {
        background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200);
        text-align: center; padding: 60px 24px;
    }
    .empty-icon-wrap {
        width: 80px; height: 80px; border-radius: 20px; margin: 0 auto 20px;
        background: #ffe4e6; display: flex; align-items: center; justify-content: center;
    }
    .empty-icon-wrap svg { width: 40px; height: 40px; color: #e11d48; }
    .empty-state-card h3 { font-size: 17px; font-weight: 700; color: var(--dark); margin-bottom: 6px; }
    .empty-state-card p { font-size: 14px; color: var(--gray-400); }

    /* ===== MODAL ===== */
    .modal-overlay {
        display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5);
        z-index: 2000; align-items: center; justify-content: center; padding: 20px;
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
        background: var(--white); border-radius: 20px; max-width: 440px; width: 100%;
        padding: 0; position: relative; overflow: hidden;
    }
    .modal-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        padding: 28px 28px 24px; color: white; text-align: center;
    }
    .modal-header h2 { font-size: 14px; font-weight: 600; opacity: 0.8; margin-bottom: 8px; }
    .modal-code-display {
        font-size: 28px; font-weight: 800; font-family: monospace;
        letter-spacing: 4px; background: rgba(255,255,255,0.15);
        padding: 14px 24px; border-radius: 12px; display: inline-block;
    }
    .modal-close {
        position: absolute; top: 16px; right: 16px; background: rgba(255,255,255,0.2);
        border: none; cursor: pointer; color: white; padding: 6px; border-radius: 8px;
        transition: background 0.2s;
    }
    .modal-close:hover { background: rgba(255,255,255,0.3); }
    .modal-body { padding: 24px 28px 28px; }
    .modal-info { display: flex; flex-direction: column; gap: 14px; }
    .modal-info-item { display: flex; justify-content: space-between; align-items: center; }
    .modal-info-item .label { font-size: 13px; color: var(--gray-500); }
    .modal-info-item .value { font-size: 13px; font-weight: 600; color: var(--dark); }
    .modal-terms { margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--gray-100); }
    .modal-terms .label { font-size: 12px; font-weight: 600; color: var(--gray-400); text-transform: uppercase; margin-bottom: 6px; }
    .modal-terms p { font-size: 13px; color: var(--gray-500); line-height: 1.5; }
    .copy-btn {
        width: 100%; margin-top: 20px; padding: 14px; border-radius: 12px; font-size: 14px;
        font-weight: 700; background: var(--primary); color: var(--white); border: none;
        cursor: pointer; font-family: inherit; transition: all 0.2s;
    }
    .copy-btn:hover { background: var(--primary-dark); }
    .copy-btn.copied { background: var(--success); }

    @media (max-width: 768px) {
        .page-banner { padding: 24px 20px; }
        .voucher-grid { grid-template-columns: 1fr; }
        .voucher-ticket-left { width: 80px; padding: 16px 10px; }
        .voucher-discount-value { font-size: 22px; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px;">
    <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Voucher Saya</h2>
    <p style="font-size:14px;color:#9ca3af;">Voucher diskon yang tersedia untuk pembelian kursus</p>
</div>

@if($myVouchers->isEmpty())
<div class="empty-state-card">
    <div class="empty-icon-wrap">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" /></svg>
    </div>
    <h3>Belum ada voucher</h3>
    <p>Voucher yang diberikan akan muncul di sini.</p>
</div>
@else
<div class="voucher-grid">
    @foreach($myVouchers as $voucher)
    @php
        $isUsed = $voucher->pivot->is_used;
        $isExpired = $voucher->end_date && $voucher->end_date->isPast();
        $statusClass = $isUsed ? 'used' : ($isExpired ? 'expired' : 'active');
    @endphp
    <div class="voucher-ticket" onclick="openVoucherModal({{ json_encode($voucher) }}, {{ json_encode($isUsed) }}, {{ json_encode($isExpired) }})">
        <div class="voucher-ticket-left {{ $statusClass }}">
            @if($voucher->discount_type === 'percentage')
                <div class="voucher-discount-value">{{ (int)$voucher->discount_value }}%</div>
                <div class="voucher-discount-type">OFF</div>
            @else
                <div class="voucher-discount-value" style="font-size:16px">Rp{{ number_format($voucher->discount_value / 1000, 0) }}K</div>
                <div class="voucher-discount-type">OFF</div>
            @endif
        </div>
        <div class="voucher-ticket-right">
            <div class="voucher-ticket-code">{{ $voucher->code }}</div>
            <div class="voucher-ticket-desc">
                @if($voucher->discount_type === 'percentage')
                    Diskon {{ (int)$voucher->discount_value }}%
                    @if($voucher->max_discount)
                        (maks Rp {{ number_format($voucher->max_discount, 0, ',', '.') }})
                    @endif
                @else
                    Diskon Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}
                @endif
            </div>
            <div class="voucher-ticket-meta">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                Berlaku s/d {{ $voucher->end_date->translatedFormat('d M Y') }}
                @if($voucher->min_purchase)
                    &middot; Min. Rp {{ number_format($voucher->min_purchase, 0, ',', '.') }}
                @endif
            </div>
        </div>
        <div class="voucher-ticket-status">
            @if($isUsed)
                <span class="badge badge-gray">Digunakan</span>
            @elseif($isExpired)
                <span class="badge badge-danger">Kedaluwarsa</span>
            @else
                <span class="badge badge-success">Aktif</span>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

<!-- Voucher Detail Modal -->
<div class="modal-overlay" id="voucherModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeVoucherModal()">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
        </button>
        <div class="modal-header">
            <h2>Kode Voucher</h2>
            <div class="modal-code-display" id="modalCode"></div>
        </div>
        <div class="modal-body">
            <div class="modal-info">
                <div class="modal-info-item">
                    <span class="label">Diskon</span>
                    <span class="value" id="modalDiscount"></span>
                </div>
                <div class="modal-info-item">
                    <span class="label">Min. Pembelian</span>
                    <span class="value" id="modalMinPurchase"></span>
                </div>
                <div class="modal-info-item">
                    <span class="label">Periode</span>
                    <span class="value" id="modalPeriod"></span>
                </div>
                <div class="modal-info-item">
                    <span class="label">Status</span>
                    <span id="modalStatus"></span>
                </div>
            </div>
            <div class="modal-terms" id="modalTerms" style="display:none">
                <div class="label">Syarat & Ketentuan</div>
                <p id="modalTermsText"></p>
            </div>
            <button class="copy-btn" id="copyBtn" onclick="copyCode()">Salin Kode Voucher</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
var currentCode = '';

function openVoucherModal(voucher, isUsed, isExpired) {
    currentCode = voucher.code;
    document.getElementById('modalCode').textContent = voucher.code;

    var discountText = '';
    if (voucher.discount_type === 'percentage') {
        discountText = parseInt(voucher.discount_value) + '%';
        if (voucher.max_discount) discountText += ' (maks Rp ' + numberFormat(voucher.max_discount) + ')';
    } else {
        discountText = 'Rp ' + numberFormat(voucher.discount_value);
    }
    document.getElementById('modalDiscount').textContent = discountText;
    document.getElementById('modalMinPurchase').textContent = voucher.min_purchase ? 'Rp ' + numberFormat(voucher.min_purchase) : '-';
    document.getElementById('modalPeriod').textContent = formatDate(voucher.start_date) + ' - ' + formatDate(voucher.end_date);

    var statusEl = document.getElementById('modalStatus');
    if (isUsed) {
        statusEl.innerHTML = '<span class="badge badge-gray">Digunakan</span>';
    } else if (isExpired) {
        statusEl.innerHTML = '<span class="badge badge-danger">Kedaluwarsa</span>';
    } else {
        statusEl.innerHTML = '<span class="badge badge-success">Aktif</span>';
    }

    var termsDiv = document.getElementById('modalTerms');
    if (voucher.terms) {
        termsDiv.style.display = 'block';
        document.getElementById('modalTermsText').textContent = voucher.terms;
    } else {
        termsDiv.style.display = 'none';
    }

    var copyBtn = document.getElementById('copyBtn');
    copyBtn.textContent = 'Salin Kode Voucher';
    copyBtn.classList.remove('copied');
    if (isUsed || isExpired) {
        copyBtn.style.display = 'none';
    } else {
        copyBtn.style.display = 'block';
    }

    document.getElementById('voucherModal').classList.add('open');
}

function closeVoucherModal() {
    document.getElementById('voucherModal').classList.remove('open');
}

function copyCode() {
    navigator.clipboard.writeText(currentCode).then(function() {
        var btn = document.getElementById('copyBtn');
        btn.textContent = 'Kode Berhasil Disalin!';
        btn.classList.add('copied');
        setTimeout(function() {
            btn.textContent = 'Salin Kode Voucher';
            btn.classList.remove('copied');
        }, 2000);
    });
}

function numberFormat(n) {
    return parseInt(n).toLocaleString('id-ID');
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    var d = new Date(dateStr);
    var months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
}

document.getElementById('voucherModal').addEventListener('click', function(e) {
    if (e.target === this) closeVoucherModal();
});
</script>
@endsection
