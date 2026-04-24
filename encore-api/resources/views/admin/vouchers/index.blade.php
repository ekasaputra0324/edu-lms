@extends('admin.layouts.app')
@section('title', 'Vouchers')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Vouchers</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.vouchers.create') }}" class="btn btn-primary btn-sm">Tambah Voucher</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="vouchersTable">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Type</th>
                                <th>Value</th>
                                <th>Visibility</th>
                                <th>Quota</th>
                                <th>Used</th>
                                <th>Periode</th>
                                <th>Active</th>
                                <th>Assigned</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($vouchers as $voucher)
                            <tr>
                                <td>
                                    <strong class="text-monospace">{{ $voucher->code }}</strong>
                                    @if($voucher->is_new_user_only)
                                        <span class="badge badge-warning badge-sm ml-1">New User</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $voucher->discount_type === 'percentage' ? 'badge-primary' : 'badge-info' }}">
                                        {{ $voucher->discount_type === 'percentage' ? 'Persen' : 'Nominal' }}
                                    </span>
                                </td>
                                <td>
                                    @if($voucher->discount_type === 'percentage')
                                        {{ number_format($voucher->discount_value, 0) }}%
                                    @else
                                        Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $voucher->visibility === 'public' ? 'badge-success' : 'badge-info' }}">
                                        {{ ucfirst($voucher->visibility) }}
                                    </span>
                                </td>
                                <td>{{ $voucher->quota }}</td>
                                <td>{{ $voucher->used_count ?? 0 }}</td>
                                <td>
                                    <small>{{ $voucher->start_date->format('d M Y') }} - {{ $voucher->end_date->format('d M Y') }}</small>
                                </td>
                                <td>
                                    <span class="badge {{ $voucher->is_active ? 'badge-success' : 'badge-danger' }}">
                                        {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    @if($voucher->visibility === 'private')
                                        <span class="badge badge-light">{{ $voucher->users_count ?? 0 }} user</span>
                                    @else
                                        <small class="text-muted">Semua</small>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.vouchers.edit', $voucher->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.vouchers.update', $voucher->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="code" value="{{ $voucher->code }}">
                                        <input type="hidden" name="discount_type" value="{{ $voucher->discount_type }}">
                                        <input type="hidden" name="discount_value" value="{{ $voucher->discount_value }}">
                                        <input type="hidden" name="quota" value="{{ $voucher->quota }}">
                                        <input type="hidden" name="start_date" value="{{ $voucher->start_date->format('Y-m-d') }}">
                                        <input type="hidden" name="end_date" value="{{ $voucher->end_date->format('Y-m-d') }}">
                                        <input type="hidden" name="visibility" value="{{ $voucher->visibility }}">
                                        <input type="hidden" name="is_active" value="{{ $voucher->is_active ? '0' : '1' }}">
                                        <button type="submit" class="btn {{ $voucher->is_active ? 'btn-secondary' : 'btn-success' }} btn-xs">
                                            {{ $voucher->is_active ? 'Off' : 'On' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.vouchers.destroy', $voucher->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">Belum ada voucher.</td>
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
    $('#vouchersTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
