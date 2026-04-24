@extends('admin.layouts.app')
@section('title', 'Membership Plans')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Membership Plans</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.memberships.create') }}" class="btn btn-primary btn-sm">+ Tambah Paket</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="membershipTable">
                        <thead>
                            <tr>
                                <th width="40">#</th>
                                <th>Nama Paket</th>
                                <th>Harga</th>
                                <th>Durasi</th>
                                <th>Featured</th>
                                <th>Status</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $i => $plan)
                            <tr>
                                <td>{{ $plans->firstItem() + $i }}</td>
                                <td>
                                    <strong>{{ $plan->name }}</strong>
                                    @if($plan->description)
                                        <br><small class="text-muted">{{ Str::limit(strip_tags($plan->description), 60) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($plan->show_price)
                                        <span class="text-success font-weight-bold">Rp {{ number_format($plan->price, 0, ',', '.') }}</span>
                                    @else
                                        <span class="badge badge-info">Hubungi Sales</span>
                                    @endif
                                </td>
                                <td>{{ $plan->getDurationLabel() }}</td>
                                <td>
                                    @if($plan->is_featured)
                                        <span class="badge badge-warning">Featured</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.memberships.toggle', $plan->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $plan->is_active ? 'btn-success' : 'btn-secondary' }}" title="{{ $plan->is_active ? 'Klik untuk nonaktifkan' : 'Klik untuk aktifkan' }}">
                                            {{ $plan->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <a href="{{ route('admin.memberships.edit', $plan->id) }}" class="btn btn-sm btn-info">Edit</a>
                                    <form action="{{ route('admin.memberships.destroy', $plan->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada paket membership</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $plans->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
