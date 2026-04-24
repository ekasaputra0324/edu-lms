@extends('admin.layouts.app')
@section('title', 'Detail User')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Detail User</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 text-right">
        <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    {{-- Left Column --}}
    <div class="col-lg-8">
        {{-- Stats Cards --}}
        <div class="row mb-3">
            <div class="col-sm-6 col-xl-2 mb-3">
                <div class="card mb-0">
                    <div class="card-body p-3 text-center">
                        <h3 class="mb-1">{{ $stats['total_transactions'] }}</h3>
                        <small class="text-muted">Transaksi</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-2 mb-3">
                <div class="card mb-0">
                    <div class="card-body p-3 text-center">
                        <h3 class="mb-1">{{ $stats['courses_bought'] }}</h3>
                        <small class="text-muted">Kursus</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-2 mb-3">
                <div class="card mb-0">
                    <div class="card-body p-3 text-center">
                        <h3 class="mb-1" style="font-size:1rem;">Rp {{ number_format($stats['total_paid'], 0, ',', '.') }}</h3>
                        <small class="text-muted">Total Bayar</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-2 mb-3">
                <div class="card mb-0">
                    <div class="card-body p-3 text-center">
                        <h3 class="mb-1">{{ $stats['total_reviews'] }}</h3>
                        <small class="text-muted">Review</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-2 mb-3">
                <div class="card mb-0">
                    <div class="card-body p-3 text-center">
                        <h3 class="mb-1">{{ $stats['total_certificates'] }}</h3>
                        <small class="text-muted">Sertifikat</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-2 mb-3">
                <div class="card mb-0">
                    <div class="card-body p-3 text-center">
                        <h3 class="mb-1">{{ $stats['total_quiz_attempts'] }}</h3>
                        <small class="text-muted">Quiz</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="card">
            <div class="card-header p-0 border-bottom">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-transactions">Transaksi</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-quiz">Quiz</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-certificates">Sertifikat</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-reviews">Review</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    {{-- Tab: Transaksi --}}
                    <div class="tab-pane fade show active" id="tab-transactions">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($user->transactions as $transaction)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.transactions.show', $transaction->id) }}">
                                                {{ $transaction->course->title ?? '-' }}
                                            </a>
                                            @if($transaction->course && $transaction->course->typeCourse)
                                                <br><small class="text-muted">{{ $transaction->course->typeCourse->name }}</small>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($transaction->grand_total, 0, ',', '.') }}</td>
                                        <td>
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
                                            <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                        </td>
                                        <td>{{ $transaction->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada transaksi.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Tab: Quiz --}}
                    <div class="tab-pane fade" id="tab-quiz">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Quiz</th>
                                        <th>Course</th>
                                        <th>Skor</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($quizAttempts as $attempt)
                                    <tr>
                                        <td>{{ $attempt->quiz->title ?? '-' }}</td>
                                        <td>{{ $attempt->quiz->course->title ?? '-' }}</td>
                                        <td><strong>{{ $attempt->score }}</strong></td>
                                        <td>
                                            @if($attempt->score >= 70)
                                                <span class="badge badge-success">Lulus</span>
                                            @else
                                                <span class="badge badge-danger">Gagal</span>
                                            @endif
                                        </td>
                                        <td>{{ $attempt->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada quiz attempt.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Tab: Sertifikat --}}
                    <div class="tab-pane fade" id="tab-certificates">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>No. Sertifikat</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($user->certificates as $certificate)
                                    <tr>
                                        <td>{{ $certificate->course->title ?? '-' }}</td>
                                        <td><code>{{ $certificate->certificate_number }}</code></td>
                                        <td>{{ $certificate->claimed_at?->format('d M Y') ?? $certificate->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="3" class="text-center text-muted">Belum ada sertifikat.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Tab: Review --}}
                    <div class="tab-pane fade" id="tab-reviews">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Rating</th>
                                        <th>Komentar</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($user->reviews as $review)
                                    <tr>
                                        <td>{{ $review->course->title ?? '-' }}</td>
                                        <td>
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa fa-star{{ $i <= $review->rating ? '' : '-o' }}" style="color:{{ $i <= $review->rating ? '#f5a623' : '#ccc' }};"></i>
                                            @endfor
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($review->comment, 80) }}</td>
                                        <td>{{ $review->created_at->format('d M Y') }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada review.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column --}}
    <div class="col-lg-4">
        {{-- Profil --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Profil</h5>
            </div>
            <div class="card-body text-center">
                @if($user->photo)
                    <img src="{{ $user->photo_url }}" alt="{{ $user->name }}" class="rounded-circle mb-3" width="80" height="80" style="object-fit:cover;">
                @else
                    <div class="avatar-initial mx-auto mb-3" style="width:80px; height:80px; font-size:32px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-3">{{ $user->email }}</p>

                <div class="text-left">
                    @if($user->number_phone)
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-phone mr-1"></i> {{ $user->number_phone }}</small>
                    </div>
                    @endif
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-briefcase mr-1"></i> Pekerjaan: {{ $user->occupation ?: '-' }}</small>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-birthday-cake mr-1"></i> Tanggal Lahir:
                            @if($user->birth_date)
                                {{ $user->birth_date->translatedFormat('d F Y') }} ({{ $user->birth_date->age }} tahun)
                            @else
                                -
                            @endif
                        </small>
                    </div>
                    @if($user->address)
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-map-marker mr-1"></i> {{ $user->address }}</small>
                    </div>
                    @endif
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-envelope mr-1"></i> Email
                            @if($user->email_verified_at)
                                <span class="badge badge-success ml-1">Verified</span>
                            @else
                                <span class="badge badge-warning ml-1">Unverified</span>
                            @endif
                        </small>
                    </div>
                    @if($user->google_id)
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-google mr-1"></i> Google Login <span class="badge badge-info ml-1">Connected</span></small>
                    </div>
                    @endif
                    @if($user->last_active_at)
                    <div class="mb-2">
                        <small class="text-muted"><i class="fa fa-clock-o mr-1"></i> Terakhir aktif: {{ $user->last_active_at->diffForHumans() }}</small>
                    </div>
                    @endif
                    <div class="mb-0">
                        <small class="text-muted"><i class="fa fa-calendar mr-1"></i> Bergabung: {{ $user->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Akun --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Status Akun</h5>
            </div>
            <div class="card-body">
                @if($user->is_suspended)
                    <div class="text-center mb-3">
                        <span class="badge badge-danger" style="font-size:14px; padding:8px 16px;">Suspended</span>
                    </div>
                    @if($user->suspend_reason)
                    <div class="mb-2">
                        <small class="text-muted">Alasan:</small>
                        <p class="mb-1">{{ $user->suspend_reason }}</p>
                    </div>
                    @endif
                    @if($user->suspended_at)
                    <div class="mb-3">
                        <small class="text-muted">Sejak: {{ $user->suspended_at->format('d M Y H:i') }}</small>
                    </div>
                    @endif
                    <form action="{{ route('admin.users.unsuspend', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block" onclick="return confirm('Yakin ingin unsuspend user ini?')">
                            <i class="fa fa-check mr-1"></i> Unsuspend User
                        </button>
                    </form>
                @else
                    <div class="text-center mb-3">
                        <span class="badge badge-success" style="font-size:14px; padding:8px 16px;">Aktif</span>
                    </div>
                    <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#suspendModal">
                        <i class="fa fa-ban mr-1"></i> Suspend User
                    </button>
                @endif
            </div>
        </div>

        {{-- Voucher --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Voucher</h5>
            </div>
            <div class="card-body">
                @forelse($user->vouchers as $voucher)
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <span class="badge badge-info">{{ $voucher->code }}</span>
                        <br>
                        <small class="text-muted">
                            @if($voucher->discount_type === 'percentage')
                                {{ $voucher->discount_value }}%
                            @else
                                Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}
                            @endif
                        </small>
                    </div>
                    <div>
                        @if($voucher->pivot->is_used)
                            <span class="badge badge-secondary">Terpakai</span>
                        @else
                            <span class="badge badge-success">Tersedia</span>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-center text-muted mb-0">Belum ada voucher.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Suspend Modal --}}
@if(!$user->is_suspended)
<div class="modal fade" id="suspendModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.users.suspend', $user->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Suspend User</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p>Anda akan men-suspend akun <strong>{{ $user->name }}</strong>. User yang di-suspend tidak dapat login ke aplikasi mobile.</p>
                    <div class="form-group">
                        <label>Alasan Suspend <span class="text-danger">*</span></label>
                        <textarea name="suspend_reason" class="form-control" rows="3" required placeholder="Masukkan alasan suspend..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Suspend</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
