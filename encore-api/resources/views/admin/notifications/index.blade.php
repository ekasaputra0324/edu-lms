@extends('admin.layouts.app')
@section('title', 'Notifikasi')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Notifikasi Broadcast</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary btn-sm">Kirim Notifikasi</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="notificationsTable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Body</th>
                                <th>Type</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notifications as $notif)
                            <tr>
                                <td><strong>{{ $notif->title }}</strong></td>
                                <td>{{ Str::limit($notif->body, 80) }}</td>
                                <td>
                                    @php
                                        $typeBadge = match($notif->type) {
                                            'info' => 'badge-info',
                                            'promo' => 'badge-success',
                                            'transaction' => 'badge-warning',
                                            default => 'badge-primary',
                                        };
                                    @endphp
                                    <span class="badge {{ $typeBadge }}">{{ ucfirst($notif->type) }}</span>
                                </td>
                                <td>{{ $notif->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada notifikasi broadcast.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function(){
    $('#notificationsTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
