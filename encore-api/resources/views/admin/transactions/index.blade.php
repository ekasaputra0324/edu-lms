@extends('admin.layouts.app')
@section('title', 'Transaksi')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Transaksi</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 text-right">
        <a href="{{ route('admin.transactions.export', request()->query()) }}" class="btn btn-outline-success btn-sm">
            <i class="fa fa-download"></i> Export CSV
        </a>
    </div>
</div>

<!-- Filter - full width -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <form action="{{ route('admin.transactions.index') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Status</label>
                            <select name="status" class="form-control form-control-sm">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="success" {{ request('status') == 'success' ? 'selected' : '' }}>Success</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Metode Pembayaran</label>
                            <select name="method" class="form-control form-control-sm">
                                <option value="">Semua Metode</option>
                                @foreach($methods as $method)
                                    <option value="{{ $method }}" {{ request('method') == $method ? 'selected' : '' }}>{{ ucfirst($method) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Dari Tanggal</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Sampai Tanggal</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 col-sm-12 mb-2">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary btn-sm flex-fill mr-1">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                                @if(request()->hasAny(['status', 'method', 'date_from', 'date_to']))
                                    <a href="{{ route('admin.transactions.index') }}" class="btn btn-light btn-sm">
                                        <i class="fa fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="transactionsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Course</th>
                                <th>Metode</th>
                                <th>Total</th>
                                <th>Diskon</th>
                                <th>Voucher</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td>{{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}</td>
                                <td>
                                    <strong>{{ $trx->user->name ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $trx->user->email ?? '' }}</small>
                                </td>
                                <td>{{ $trx->course->title ?? '-' }}</td>
                                <td><span class="badge badge-light" style="font-size:12px;">{{ ucfirst($trx->payment->method ?? '-') }}</span></td>
                                <td><strong>Rp {{ number_format($trx->grand_total, 0, ',', '.') }}</strong></td>
                                <td>
                                    @if($trx->discount_amount > 0)
                                        <span class="text-success">-Rp {{ number_format($trx->discount_amount, 0, ',', '.') }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($trx->voucher)
                                        <span class="badge badge-info">{{ $trx->voucher->code }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $status = $trx->payment->status ?? 'unknown';
                                        $badgeClass = match($status) {
                                            'success' => 'badge-success',
                                            'pending' => 'badge-warning',
                                            'failed' => 'badge-danger',
                                            'expired' => 'badge-dark',
                                            default => 'badge-light',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                </td>
                                <td>{{ $trx->date->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    @if(request()->hasAny(['status', 'method', 'date_from', 'date_to']))
                                        Tidak ada transaksi yang sesuai filter.
                                    @else
                                        Belum ada transaksi.
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $transactions->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function(){
    $('#transactionsTable').DataTable({
        paging: false,
        searching: true,
        ordering: true,
        info: false,
        language: {
            search: "Cari:",
        }
    });
});
</script>
@endpush
