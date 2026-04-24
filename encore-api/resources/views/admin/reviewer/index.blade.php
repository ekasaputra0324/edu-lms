@extends('admin.layouts.app')
@section('title', 'Review Queue')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Review Queue</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="reviewTable">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Pending Materials</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                            <tr>
                                <td><strong>{{ $course->title }}</strong></td>
                                <td>{{ $course->instructors->pluck('name')->join(', ') ?: '-' }}</td>
                                <td><span class="badge badge-warning">{{ $course->pending_count }}</span></td>
                                <td>
                                    <a href="{{ route('reviewer.show', $course->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> Review</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Tidak ada material yang perlu di-review.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $courses->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function(){
    $('#reviewTable').DataTable({
        paging: false, searching: true, ordering: true, info: false,
        language: { search: "Cari:" }
    });
});
</script>
@endpush
