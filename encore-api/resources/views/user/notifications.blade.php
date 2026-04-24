@extends('user.layout')
@section('title', 'Notifikasi')

@section('styles')
<style>
    /* ===== TOOLBAR ===== */
    .notif-toolbar {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        margin-bottom: 20px;
    }
    .notif-search {
        display: flex; align-items: center; gap: 10px;
        background: var(--white); border: 1.5px solid var(--gray-200); border-radius: 14px;
        padding: 0 18px; height: 46px; flex: 1; max-width: 400px; transition: all 0.2s;
    }
    .notif-search:focus-within { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }
    .notif-search svg { width: 20px; height: 20px; color: var(--gray-400); flex-shrink: 0; }
    .notif-search input {
        flex: 1; border: none; outline: none; font-size: 14px; font-family: inherit;
        background: transparent; color: var(--dark);
    }
    .notif-search input::placeholder { color: var(--gray-400); }
    .notif-toolbar-right { display: flex; align-items: center; gap: 10px; }
    .mark-all-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 10px 20px; border-radius: 12px; font-size: 13px; font-weight: 600;
        background: var(--primary); color: #fff; border: none; cursor: pointer;
        font-family: inherit; transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(0,190,207,0.25);
    }
    .mark-all-btn:hover { background: var(--primary-dark); }
    .mark-all-btn svg { width: 16px; height: 16px; }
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

    /* ===== NOTIF LIST ===== */
    .notif-card {
        background: var(--white); border-radius: 18px; border: 1px solid var(--gray-200); overflow: hidden;
    }
    .notif-item {
        display: flex; align-items: flex-start; gap: 16px; padding: 20px 24px;
        text-decoration: none; color: inherit; transition: all 0.15s;
        border-bottom: 1px solid var(--gray-100); cursor: pointer;
    }
    .notif-item:last-child { border-bottom: none; }
    .notif-item:hover { background: var(--primary-lighter); }
    .notif-item.unread { background: #f0fbfc; }
    .notif-item.unread:hover { background: #e0f7fa; }

    .notif-dot-col { padding-top: 8px; flex-shrink: 0; }
    .notif-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); }
    .notif-dot.read { background: var(--gray-200); }

    .notif-icon {
        width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
    }
    .notif-icon svg { width: 22px; height: 22px; }
    .notif-icon.transaction { background: #fffbeb; color: #d97706; }
    .notif-icon.course { background: var(--primary-lighter); color: var(--primary-text); }
    .notif-icon.promo { background: #fef2f2; color: #dc2626; }
    .notif-icon.info { background: var(--gray-100); color: var(--gray-500); }

    .notif-body { flex: 1; min-width: 0; }
    .notif-title { font-size: 14px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
    .notif-item.unread .notif-title { color: var(--primary-text); }
    .notif-text {
        font-size: 13px; color: var(--gray-500); line-height: 1.5;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }

    .notif-meta { flex-shrink: 0; text-align: right; }
    .notif-time { font-size: 12px; color: var(--gray-400); white-space: nowrap; }

    /* Footer */
    .notif-footer {
        padding: 16px 24px; border-top: 1px solid var(--gray-100);
        font-size: 13px; color: var(--gray-400);
    }
    .notif-footer span { font-weight: 700; color: var(--dark); }

    /* No results */
    .no-results { text-align: center; padding: 60px 20px; color: var(--gray-400); font-size: 14px; }
    .no-results svg { width: 48px; height: 48px; margin-bottom: 12px; opacity: 0.4; }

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
    .empty-card p { font-size: 14px; color: var(--gray-400); }

    @media (max-width: 768px) {
        .notif-toolbar { flex-direction: column; align-items: stretch; }
        .notif-search { max-width: unset; }
        .notif-toolbar-right { justify-content: space-between; }
        .notif-item { padding: 16px 18px; gap: 12px; }
        .notif-icon { width: 40px; height: 40px; border-radius: 12px; }
        .notif-meta { display: none; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px; display:flex; align-items:center; justify-content:space-between;">
    <div>
        <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">
            Notifikasi
            @if($unreadCount > 0)
                <span style="font-size:14px;font-weight:700;color:#fff;background:#00BECF;padding:4px 14px;border-radius:50px;margin-left:10px;vertical-align:middle;">{{ $unreadCount }} baru</span>
            @endif
        </h2>
        <p style="font-size:14px;color:#9ca3af;">Pemberitahuan dan update terbaru</p>
    </div>
    @if($unreadCount > 0)
    <form method="POST" action="/user/notifications/read-all">
        @csrf
        <button type="submit" class="mark-all-btn">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
            Tandai Semua Dibaca
        </button>
    </form>
    @endif
</div>

@if($notifications->isEmpty())
<div class="empty-card">
    <div class="empty-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
    </div>
    <h3>Belum ada notifikasi</h3>
    <p>Notifikasi baru akan muncul di sini.</p>
</div>
@else

<!-- Toolbar -->
<div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
    <div class="notif-search" style="display:flex;align-items:center;gap:10px;background:#fff;border:1.5px solid #e5e7eb;border-radius:14px;padding:0 18px;height:46px;flex:1;max-width:400px;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        <input type="text" id="notifSearch" placeholder="Cari notifikasi...">
    </div>
    <select class="filter-select" id="notifFilter">
        <option value="all">Semua</option>
        <option value="unread">Belum Dibaca</option>
        <option value="read">Sudah Dibaca</option>
    </select>
</div>

<!-- List -->
<div class="notif-card">
    <div id="notifList">
        @foreach($notifications as $notif)
        <div class="notif-item-wrap" data-read="{{ $notif->read_at ? '1' : '0' }}" data-search="{{ strtolower(($notif->title ?? '') . ' ' . ($notif->body ?? '')) }}">
            <form method="POST" action="/user/notifications/{{ $notif->id }}/read" style="display:contents">
                @csrf
                <a href="#" onclick="this.closest('form').submit();return false;" class="notif-item {{ !$notif->read_at ? 'unread' : '' }}">
                    <div class="notif-dot-col">
                        <div class="notif-dot {{ $notif->read_at ? 'read' : '' }}"></div>
                    </div>
                    <div class="notif-icon {{ $notif->type ?? 'info' }}">
                        @if(($notif->type ?? '') === 'transaction')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" /></svg>
                        @elseif(($notif->type ?? '') === 'course')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                        @elseif(($notif->type ?? '') === 'promo')
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" /></svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" /></svg>
                        @endif
                    </div>
                    <div class="notif-body">
                        <div class="notif-title">{{ $notif->title }}</div>
                        <div class="notif-text">{{ $notif->body }}</div>
                    </div>
                    <div class="notif-meta">
                        <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                </a>
            </form>
        </div>
        @endforeach
    </div>
    <div class="no-results" id="noResults" style="display:none;">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
        <p>Tidak ada notifikasi ditemukan</p>
    </div>
    <div class="notif-footer">
        Menampilkan <span id="visibleCount">{{ $notifications->count() }}</span> dari <span>{{ $notifications->total() }}</span> notifikasi
    </div>
</div>

<div style="margin-top:24px;display:flex;justify-content:center;">
    {{ $notifications->links() }}
</div>
@endif
@endsection

@section('scripts')
<script>
(function() {
    var search = document.getElementById('notifSearch');
    var filter = document.getElementById('notifFilter');
    var wraps = document.querySelectorAll('.notif-item-wrap');
    var noResults = document.getElementById('noResults');
    var countEl = document.getElementById('visibleCount');

    function applyFilter() {
        var q = search.value.toLowerCase().trim();
        var f = filter.value;
        var count = 0;
        wraps.forEach(function(w) {
            var matchSearch = !q || w.dataset.search.indexOf(q) > -1;
            var matchFilter = f === 'all' || (f === 'unread' && w.dataset.read === '0') || (f === 'read' && w.dataset.read === '1');
            if (matchSearch && matchFilter) { w.style.display = ''; count++; }
            else { w.style.display = 'none'; }
        });
        countEl.textContent = count;
        noResults.style.display = count === 0 ? '' : 'none';
    }

    search.addEventListener('input', applyFilter);
    filter.addEventListener('change', applyFilter);
})();
</script>
@endsection
