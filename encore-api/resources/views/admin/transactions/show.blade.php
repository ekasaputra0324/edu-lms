@extends('admin.layouts.app')
@section('title', 'Detail Transaksi')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Detail Transaksi #{{ $transaction->id }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 text-right">
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-light btn-sm">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    {{-- Left: Transaction & Payment Info --}}
    <div class="col-lg-8">
        {{-- Transaction Info --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Informasi Transaksi</h5>
                @php
                    $status = $transaction->payment->status ?? 'unknown';
                    $badgeClass = match($status) {
                        'success' => 'badge-success',
                        'pending' => 'badge-warning',
                        'failed' => 'badge-danger',
                        'expired' => 'badge-dark',
                        default => 'badge-light',
                    };
                @endphp
                <span class="badge {{ $badgeClass }}" style="font-size:13px; padding:6px 14px;">{{ ucfirst($status) }}</span>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td style="width:180px;" class="text-muted">ID Transaksi</td>
                        <td><strong>#{{ $transaction->id }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $transaction->date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Dibuat</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i:s') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Payment Detail --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Detail Pembayaran</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td style="width:180px;" class="text-muted">Metode</td>
                        <td><span class="badge badge-light" style="font-size:13px;">{{ ucfirst($transaction->payment->method ?? '-') }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Harga Course</td>
                        <td>Rp {{ number_format($transaction->course->price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                    @if($transaction->course && $transaction->course->discount_price && (float)$transaction->course->discount_price > 0)
                    <tr>
                        <td class="text-muted">Harga Diskon</td>
                        <td class="text-success">Rp {{ number_format($transaction->course->discount_price, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($transaction->discount_amount > 0)
                    <tr>
                        <td class="text-muted">Potongan Voucher</td>
                        <td class="text-success">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td colspan="2"><hr class="my-1"></td>
                    </tr>
                    <tr>
                        <td class="text-muted"><strong>Total Bayar</strong></td>
                        <td><strong style="font-size:18px; color:#333;">Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Pembayaran</td>
                        <td><span class="badge {{ $badgeClass }}" style="font-size:12px;">{{ ucfirst($status) }}</span></td>
                    </tr>
                    @if($transaction->payment->date)
                    <tr>
                        <td class="text-muted">Tanggal Bayar</td>
                        <td>{{ $transaction->payment->date->format('d F Y') }}</td>
                    </tr>
                    @endif
                    @if($transaction->payment->payment_gateway_id)
                    <tr>
                        <td class="text-muted">ID Payment Gateway</td>
                        <td><code>{{ $transaction->payment->payment_gateway_id }}</code></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Right: User, Course, Voucher --}}
    <div class="col-lg-4">
        {{-- User --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pembeli</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-initial mr-3" style="width:45px; height:45px; font-size:18px;">
                        {{ strtoupper(substr($transaction->user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $transaction->user->name ?? '-' }}</strong>
                        <br><small class="text-muted">{{ $transaction->user->email ?? '-' }}</small>
                    </div>
                </div>
                @if($transaction->user->number_phone)
                <div class="mb-1">
                    <small class="text-muted"><i class="fa fa-phone mr-1"></i> {{ $transaction->user->number_phone }}</small>
                </div>
                @endif
                @if($transaction->user->address)
                <div>
                    <small class="text-muted"><i class="fa fa-map-marker mr-1"></i> {{ $transaction->user->address }}</small>
                </div>
                @endif
            </div>
        </div>

        {{-- Course --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Course</h5>
            </div>
            <div class="card-body">
                <h6 class="mb-1" style="font-weight:600;">{{ $transaction->course->title ?? '-' }}</h6>
                @if($transaction->course && $transaction->course->typeCourse)
                    <span class="badge badge-light mb-2">{{ $transaction->course->typeCourse->name }}</span>
                @endif
                @if($transaction->course && $transaction->course->instructor)
                    <div><small class="text-muted"><i class="fa fa-user mr-1"></i> {{ $transaction->course->instructor->name }}</small></div>
                @endif
                <div class="mt-2">
                    <a href="{{ route('admin.courses.edit', $transaction->course_id) }}" class="btn btn-outline-primary btn-sm btn-block">
                        <i class="fa fa-external-link mr-1"></i> Lihat Course
                    </a>
                </div>
            </div>
        </div>

        {{-- Voucher (if applied) --}}
        @if($transaction->voucher)
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Voucher</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge badge-info" style="font-size:14px; padding:6px 12px;">{{ $transaction->voucher->code }}</span>
                    <span class="text-success font-weight-bold">
                        @if($transaction->voucher->discount_type === 'percentage')
                            {{ $transaction->voucher->discount_value }}%
                        @else
                            Rp {{ number_format($transaction->voucher->discount_value, 0, ',', '.') }}
                        @endif
                    </span>
                </div>
                <small class="text-muted">Potongan: Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</small>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
