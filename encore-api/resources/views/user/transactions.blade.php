@extends('user.layout')
@section('title', 'Riwayat Transaksi')

@section('styles')
<style>
    /* ===== TOOLBAR ===== */
    .toolbar {
        display: flex; align-items: center; gap: 12px;
        margin-bottom: 20px;
    }
    .search-box {
        display: flex; align-items: center; gap: 10px;
        background: var(--white); border: 1.5px solid var(--gray-200); border-radius: 14px;
        padding: 0 18px; height: 46px; flex: 1; max-width: 400px; transition: all 0.2s;
    }
    .search-box:focus-within { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }
    .search-box svg { width: 20px; height: 20px; color: var(--gray-400); flex-shrink: 0; }
    .search-box input {
        flex: 1; border: none; outline: none; font-size: 14px; font-family: inherit;
        background: transparent; color: var(--dark);
    }
    .search-box input::placeholder { color: var(--gray-400); }
    .filter-select {
        height: 46px; padding: 0 40px 0 16px; border-radius: 14px;
        border: 1.5px solid var(--gray-200); background: var(--white);
        font-size: 14px; font-family: inherit; color: var(--dark);
        outline: none; cursor: pointer; transition: all 0.2s;
        appearance: none; -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' viewBox='0 0 24 24' stroke='%239ca3af' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 14px center;
    }
    .filter-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }

    /* ===== TABLE ===== */
    .table-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200); overflow: hidden;
    }
    .tx-table { width: 100%; border-collapse: collapse; }
    .tx-table thead th {
        padding: 16px 22px; text-align: left; font-size: 11px; font-weight: 700;
        color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.6px;
        background: linear-gradient(180deg, #f9fafb 0%, #f3f4f6 100%);
        border-bottom: 2px solid var(--gray-200); white-space: nowrap;
        position: sticky; top: 0;
    }
    .tx-table thead th.sortable { cursor: pointer; user-select: none; }
    .tx-table thead th.sortable:hover { color: var(--primary-text); }
    .tx-table thead th .sort-icon { display: inline-block; margin-left: 4px; opacity: 0.3; font-size: 10px; }
    .tx-table thead th.sort-asc .sort-icon,
    .tx-table thead th.sort-desc .sort-icon { opacity: 1; color: var(--primary); }
    .tx-table thead th:last-child { text-align: center; }

    .tx-table tbody tr { transition: all 0.15s; }
    .tx-table tbody tr:hover { background: var(--primary-lighter); }
    .tx-table tbody tr:not(:last-child) td { border-bottom: 1px solid var(--gray-100); }
    .tx-table tbody td { padding: 18px 22px; font-size: 14px; color: var(--dark); vertical-align: middle; }

    /* Course cell */
    .tx-course { display: flex; align-items: center; gap: 14px; }
    .tx-thumb {
        width: 52px; height: 52px; border-radius: 14px; overflow: hidden; flex-shrink: 0;
        background: var(--primary-lighter); position: relative;
    }
    .tx-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .tx-thumb-ph {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
    }
    .tx-thumb-ph svg { width: 24px; height: 24px; color: var(--primary-text); }
    .tx-name { font-weight: 700; color: var(--dark); font-size: 14px; margin-bottom: 3px; line-height: 1.3; }
    .tx-cat {
        display: inline-flex; align-items: center; gap: 4px;
        font-size: 11px; font-weight: 600; color: var(--primary-text);
        background: var(--primary-lighter); padding: 2px 10px; border-radius: 50px;
    }

    /* Date */
    .tx-date { color: var(--gray-500); white-space: nowrap; font-size: 13px; }
    .tx-date-sub { font-size: 11px; color: var(--gray-400); margin-top: 2px; }

    /* Amount */
    .tx-amount { font-size: 15px; font-weight: 800; color: var(--dark); white-space: nowrap; }

    /* Status pill */
    .status-pill {
        display: inline-flex; align-items: center; gap: 6px; padding: 6px 16px;
        border-radius: 50px; font-size: 12px; font-weight: 700; white-space: nowrap;
    }
    .status-pill .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .status-pill.success { background: #ecfdf5; color: #059669; }
    .status-pill.success .dot { background: #059669; }
    .status-pill.pending { background: #fffbeb; color: #d97706; }
    .status-pill.pending .dot { background: #d97706; }
    .status-pill.failed { background: #fef2f2; color: #dc2626; }
    .status-pill.failed .dot { background: #dc2626; }
    .status-pill.expired { background: var(--gray-100); color: var(--gray-500); }
    .status-pill.expired .dot { background: var(--gray-400); }

    /* Action buttons */
    .action-btn {
        display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px;
        border-radius: 12px; font-size: 13px; font-weight: 700; text-decoration: none;
        transition: all 0.2s; white-space: nowrap; border: none; cursor: pointer; font-family: inherit;
    }
    .action-btn svg { width: 16px; height: 16px; }
    .action-btn.invoice { background: var(--primary); color: #fff; box-shadow: 0 2px 8px rgba(0,190,207,0.25); }
    .action-btn.invoice:hover { background: var(--primary-dark); box-shadow: 0 4px 14px rgba(0,190,207,0.35); transform: translateY(-1px); }
    .action-btn.pay { background: #f59e0b; color: #fff; box-shadow: 0 2px 8px rgba(245,158,11,0.25); }
    .action-btn.pay:hover { background: #d97706; }
    .no-action { font-size: 13px; color: var(--gray-300); }

    /* Footer info */
    .table-footer {
        padding: 16px 22px; border-top: 1px solid var(--gray-100);
        display: flex; align-items: center; justify-content: space-between;
        font-size: 13px; color: var(--gray-400);
    }
    .result-count span { font-weight: 700; color: var(--dark); }

    /* No results */
    .no-results {
        text-align: center; padding: 60px 20px; color: var(--gray-400);
    }
    .no-results svg { width: 48px; height: 48px; margin-bottom: 12px; opacity: 0.4; }
    .no-results p { font-size: 14px; }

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
    .empty-card p { font-size: 14px; color: var(--gray-400); margin-bottom: 24px; }

    @media (max-width: 900px) {
        .toolbar { flex-direction: column; align-items: stretch; }
        .search-box { max-width: unset; }
        .filter-select { width: 100%; }
        .table-card { overflow-x: auto; }
        .tx-table { min-width: 750px; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px;">
    <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Transaksi</h2>
    <p style="font-size:14px;color:#9ca3af;">Riwayat pembelian kursus kamu</p>
</div>

@if($transactions->isEmpty())
<div class="empty-card">
    <div class="empty-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
    </div>
    <h3>Belum ada transaksi</h3>
    <p>Transaksi akan muncul di sini setelah kamu membeli kursus.</p>
    <a href="/courses" class="btn btn-primary">Jelajahi Kursus</a>
</div>
@else
<!-- Toolbar -->
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
    <div class="search-box" style="flex:1;max-width:400px;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        <input type="text" id="searchInput" placeholder="Cari kursus atau transaksi...">
    </div>
    <select class="filter-select" id="statusFilter">
        <option value="all">Semua Status</option>
        <option value="success">Berhasil</option>
        <option value="pending">Menunggu</option>
        <option value="failed">Gagal</option>
        <option value="expired">Kedaluwarsa</option>
    </select>
</div>

<!-- Table -->
<div class="table-card">
    <table class="tx-table">
        <thead>
            <tr>
                <th>Kursus</th>
                <th class="sortable" data-col="date">Tanggal <span class="sort-icon">&#9650;&#9660;</span></th>
                <th class="sortable" data-col="amount">Total <span class="sort-icon">&#9650;&#9660;</span></th>
                <th>Status</th>
                <th style="text-align:center">Aksi</th>
            </tr>
        </thead>
        <tbody id="txBody">
            @foreach($transactions as $tx)
            @php $payStatus = $tx->payment->status ?? 'unknown'; @endphp
            @php
                $isMembership = !$tx->course_id && $tx->membership_plan_id;
                $itemName = $isMembership ? ('Membership: ' . ($tx->membershipPlan->name ?? 'Paket tidak tersedia')) : ($tx->course->title ?? 'Kursus tidak tersedia');
            @endphp
            <tr data-status="{{ $payStatus }}" data-search="{{ strtolower($itemName . ' ' . $payStatus) }}" data-date="{{ $tx->created_at->timestamp }}" data-amount="{{ $tx->grand_total }}">
                <td>
                    <div class="tx-course">
                        <div class="tx-thumb">
                            @if($isMembership)
                                <div class="tx-thumb-ph" style="background:linear-gradient(135deg,#6366f1,#818cf8);">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" /></svg>
                                </div>
                            @elseif($tx->course && $tx->course->thumbnail)
                                <img src="{{ $tx->course->thumbnail }}" alt="">
                            @else
                                <div class="tx-thumb-ph">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" /></svg>
                                </div>
                            @endif
                        </div>
                        <div>
                            <div class="tx-name">{{ $itemName }}</div>
                            @if($isMembership)
                                <span class="tx-cat" style="background:#eef2ff;color:#6366f1;">Membership</span>
                            @elseif($tx->course && $tx->course->typeCourse)
                                <span class="tx-cat">{{ $tx->course->typeCourse->name }}</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td>
                    <div class="tx-date">{{ $tx->created_at->translatedFormat('d M Y') }}</div>
                    <div class="tx-date-sub">{{ $tx->created_at->translatedFormat('H:i') }} WIB</div>
                </td>
                <td><span class="tx-amount">Rp {{ number_format($tx->grand_total, 0, ',', '.') }}</span></td>
                <td>
                    @if($payStatus === 'success')
                        <span class="status-pill success"><span class="dot"></span>Berhasil</span>
                    @elseif($payStatus === 'pending')
                        <span class="status-pill pending"><span class="dot"></span>Menunggu</span>
                    @elseif($payStatus === 'failed')
                        <span class="status-pill failed"><span class="dot"></span>Gagal</span>
                    @elseif($payStatus === 'expired')
                        <span class="status-pill expired"><span class="dot"></span>Kedaluwarsa</span>
                    @else
                        <span class="status-pill expired"><span class="dot"></span>{{ ucfirst($payStatus) }}</span>
                    @endif
                </td>
                <td style="text-align:center">
                    @if($payStatus === 'success')
                        <a href="/user/transactions/{{ $tx->id }}/invoice" class="action-btn invoice" target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                            Invoice
                        </a>
                    @elseif($payStatus === 'pending')
                        <a href="/user/payment/{{ $tx->payment_id }}/pending" class="action-btn pay">Bayar</a>
                    @else
                        <span class="no-action">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="no-results" id="noResults" style="display:none;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        <p>Tidak ada transaksi ditemukan</p>
    </div>
    <div class="table-footer" id="tableFooter">
        <div class="result-count">Menampilkan <span id="visibleCount">{{ $transactions->count() }}</span> dari <span>{{ $transactions->count() }}</span> transaksi</div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
(function() {
    var searchInput = document.getElementById('searchInput');
    var statusFilter = document.getElementById('statusFilter');
    var rows = document.querySelectorAll('#txBody tr');
    var noResults = document.getElementById('noResults');
    var visibleCount = document.getElementById('visibleCount');

    function filterRows() {
        var search = searchInput.value.toLowerCase().trim();
        var status = statusFilter.value;
        var count = 0;
        rows.forEach(function(row) {
            var matchStatus = status === 'all' || row.dataset.status === status;
            var matchSearch = !search || row.dataset.search.indexOf(search) > -1;
            if (matchStatus && matchSearch) {
                row.style.display = '';
                count++;
            } else {
                row.style.display = 'none';
            }
        });
        visibleCount.textContent = count;
        noResults.style.display = count === 0 ? '' : 'none';
    }

    searchInput.addEventListener('input', filterRows);
    statusFilter.addEventListener('change', filterRows);

    // Sorting
    document.querySelectorAll('.sortable').forEach(function(th) {
        th.addEventListener('click', function() {
            var col = this.dataset.col;
            var asc = !this.classList.contains('sort-asc');
            document.querySelectorAll('.sortable').forEach(function(t) { t.classList.remove('sort-asc', 'sort-desc'); });
            this.classList.add(asc ? 'sort-asc' : 'sort-desc');

            var arr = Array.from(rows);
            arr.sort(function(a, b) {
                var va = parseFloat(a.dataset[col]);
                var vb = parseFloat(b.dataset[col]);
                return asc ? va - vb : vb - va;
            });
            var tbody = document.getElementById('txBody');
            arr.forEach(function(row) { tbody.appendChild(row); });
        });
    });
})();
</script>
@endsection
