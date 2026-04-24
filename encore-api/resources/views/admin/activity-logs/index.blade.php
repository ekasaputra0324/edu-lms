@extends('admin.layouts.app')
@section('title', 'Audit Log')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Audit Log</h4>
            <span class="text-muted">Log aktivitas sistem (hari ini & historis)</span>
        </div>
    </div>
</div>

{{-- Stats Cards --}}
<div class="row">
    <div class="col-xl-3 col-lg-3 col-sm-6">
        <div class="card">
            <div class="card-body px-3 py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <span class="bg-primary p-3 rounded text-white d-inline-block">
                            <i class="fa fa-list-alt"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="mb-0">{{ number_format($stats['total']) }}</h4>
                        <small class="text-muted">Total Hari Ini</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-sm-6">
        <div class="card">
            <div class="card-body px-3 py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <span class="bg-danger p-3 rounded text-white d-inline-block">
                            <i class="fa fa-exclamation-triangle"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="mb-0">{{ number_format($stats['api_errors']) }}</h4>
                        <small class="text-muted">API Errors</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-sm-6">
        <div class="card">
            <div class="card-body px-3 py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <span class="bg-warning p-3 rounded text-white d-inline-block">
                            <i class="fa fa-shield"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="mb-0">{{ number_format($stats['admin_actions']) }}</h4>
                        <small class="text-muted">Admin Actions</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-3 col-sm-6">
        <div class="card">
            <div class="card-body px-3 py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <span class="bg-info p-3 rounded text-white d-inline-block">
                            <i class="fa fa-exchange"></i>
                        </span>
                    </div>
                    <div>
                        <h4 class="mb-0">{{ number_format($stats['api_requests']) }}</h4>
                        <small class="text-muted">API Requests</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Bar --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <form method="GET" action="{{ url('/admin/activity-logs') }}" class="row align-items-end">
                    <div class="col-md-2">
                        <label class="small mb-1">Log Name</label>
                        <select name="log_name" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            @foreach($logNames as $name)
                                <option value="{{ $name }}" {{ request('log_name') === $name ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">Event</label>
                        <select name="event" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            @foreach($events as $event)
                                <option value="{{ $event }}" {{ request('event') === $event ? 'selected' : '' }}>{{ $event }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">Dari</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">Sampai</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="small mb-1">User</label>
                        <input type="text" name="user_search" class="form-control form-control-sm" placeholder="Nama / Email" value="{{ request('user_search') }}">
                    </div>
                    <div class="col-md-2 d-flex">
                        <button type="submit" class="btn btn-primary btn-sm mr-1">Filter</button>
                        <a href="{{ url('/admin/activity-logs') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>User</th>
                                <th>Log</th>
                                <th>Event</th>
                                <th>Deskripsi</th>
                                <th>Subject</th>
                                <th>Properties</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                            <tr>
                                <td class="text-nowrap">
                                    <small>{{ $activity->created_at->format('d M Y') }}</small><br>
                                    <small class="text-muted">{{ $activity->created_at->format('H:i:s') }}</small>
                                </td>
                                <td>
                                    @if($activity->causer)
                                        <strong>{{ $activity->causer->name }}</strong>
                                        <br><small class="text-muted">{{ $activity->causer->email }}</small>
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $logBadge = match($activity->log_name) {
                                            'api' => 'primary',
                                            'admin' => 'danger',
                                            'auth' => 'warning',
                                            'model' => 'success',
                                            'payment' => 'info',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge badge-{{ $logBadge }}">{{ $activity->log_name ?? 'default' }}</span>
                                </td>
                                <td><span class="text-muted">{{ $activity->event ?? '-' }}</span></td>
                                <td>{{ \Illuminate\Support\Str::limit($activity->description, 80) }}</td>
                                <td>
                                    @if($activity->subject_type)
                                        <small class="text-muted">{{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($activity->properties && $activity->properties->count() > 0)
                                        <button class="btn btn-outline-info btn-xs" onclick="toggleProps({{ $activity->id }})">Detail</button>
                                        <div id="props-{{ $activity->id }}" style="display:none;" class="mt-2">
                                            <pre class="bg-light p-2 rounded" style="font-size:11px;max-height:200px;overflow:auto;">{{ json_encode($activity->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada log aktivitas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <small class="text-muted">Menampilkan {{ $activities->firstItem() ?? 0 }}-{{ $activities->lastItem() ?? 0 }} dari {{ $activities->total() }} entries</small>
                    @if($activities->hasPages())
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            {{-- Previous --}}
                            @if($activities->onFirstPage())
                                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $activities->previousPageUrl() }}">&laquo;</a></li>
                            @endif

                            {{-- Page Numbers --}}
                            @php
                                $current = $activities->currentPage();
                                $last = $activities->lastPage();
                                $from = max(1, $current - 2);
                                $to = min($last, $current + 2);
                            @endphp

                            @if($from > 1)
                                <li class="page-item"><a class="page-link" href="{{ $activities->url(1) }}">1</a></li>
                                @if($from > 2)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                            @endif

                            @for($i = $from; $i <= $to; $i++)
                                <li class="page-item {{ $i == $current ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $activities->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            @if($to < $last)
                                @if($to < $last - 1)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                                <li class="page-item"><a class="page-link" href="{{ $activities->url($last) }}">{{ $last }}</a></li>
                            @endif

                            {{-- Next --}}
                            @if($activities->hasMorePages())
                                <li class="page-item"><a class="page-link" href="{{ $activities->nextPageUrl() }}">&raquo;</a></li>
                            @else
                                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                            @endif
                        </ul>
                    </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleProps(id) {
    var el = document.getElementById('props-' + id);
    el.style.display = el.style.display === 'none' ? '' : 'none';
}
</script>
@endpush
