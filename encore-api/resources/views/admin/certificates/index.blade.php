@extends('admin.layouts.app')
@section('title', 'Sertifikat')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Sertifikat</h4>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <form action="{{ route('admin.certificates.index') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-5 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Course</label>
                            <select name="course_id" class="form-control form-control-sm">
                                <option value="">Semua Course</option>
                                @foreach($courses as $id => $title)
                                    <option value="{{ $id }}" {{ request('course_id') == $id ? 'selected' : '' }}>{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-12 mb-2">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary btn-sm flex-fill mr-1">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                                @if(request('course_id'))
                                    <a href="{{ route('admin.certificates.index') }}" class="btn btn-light btn-sm">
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
                    <table class="table table-striped table-responsive-sm" id="certificatesTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Course</th>
                                <th>No. Sertifikat</th>
                                <th>Tanggal Klaim</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($certificates as $cert)
                            <tr>
                                <td>{{ $loop->iteration + ($certificates->currentPage() - 1) * $certificates->perPage() }}</td>
                                <td>
                                    <strong>{{ $cert->user->name ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $cert->user->email ?? '' }}</small>
                                </td>
                                <td>{{ $cert->course->title ?? '-' }}</td>
                                <td><code>{{ $cert->certificate_number }}</code></td>
                                <td>{{ $cert->claimed_at?->format('d M Y') ?? $cert->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada sertifikat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($certificates->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $certificates->links() }}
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
    $('#certificatesTable').DataTable({
        paging: false, searching: true, ordering: true, info: false,
        language: { search: "Cari:" }
    });
});
</script>
@endpush
