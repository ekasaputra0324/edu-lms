@extends('admin.layouts.app')
@section('title', 'Quiz Results')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Quiz Results</h4>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <form action="{{ route('admin.quiz-results.index') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Course</label>
                            <select name="course_id" class="form-control form-control-sm">
                                <option value="">Semua Course</option>
                                @foreach($courses as $id => $title)
                                    <option value="{{ $id }}" {{ request('course_id') == $id ? 'selected' : '' }}>{{ $title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Status</label>
                            <select name="status" class="form-control form-control-sm">
                                <option value="">Semua Status</option>
                                <option value="passed" {{ request('status') == 'passed' ? 'selected' : '' }}>Lulus</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Gagal</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-12 mb-2">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary btn-sm flex-fill mr-1">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                                @if(request()->hasAny(['course_id', 'status']))
                                    <a href="{{ route('admin.quiz-results.index') }}" class="btn btn-light btn-sm">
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
                    <table class="table table-striped table-responsive-sm" id="quizResultsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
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
                                <td>{{ $loop->iteration + ($quizAttempts->currentPage() - 1) * $quizAttempts->perPage() }}</td>
                                <td>
                                    <strong>{{ $attempt->user->name ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $attempt->user->email ?? '' }}</small>
                                </td>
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
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada quiz attempt.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($quizAttempts->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $quizAttempts->links() }}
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
    $('#quizResultsTable').DataTable({
        paging: false, searching: true, ordering: true, info: false,
        language: { search: "Cari:" }
    });
});
</script>
@endpush
