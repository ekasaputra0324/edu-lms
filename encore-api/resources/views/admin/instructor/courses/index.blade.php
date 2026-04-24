@extends('admin.layouts.app')
@section('title', 'My Courses')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>My Courses</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary btn-sm">Tambah Course</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="coursesTable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Kategori</th>
                                <th>Materials</th>
                                <th>Review Progress</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                            <tr>
                                <td><strong>{{ $course->title }}</strong></td>
                                <td>{{ $course->typeCourse->name ?? '-' }}</td>
                                <td>{{ $course->materials_count }}</td>
                                <td>
                                    @if($course->materials_count > 0)
                                        <div class="d-flex align-items-center flex-wrap" style="gap:4px">
                                            @if($course->approved_count > 0)<span class="badge badge-success">{{ $course->approved_count }} approved</span>@endif
                                            @if($course->pending_count > 0)<span class="badge badge-warning">{{ $course->pending_count }} pending</span>@endif
                                            @if($course->rejected_count > 0)<span class="badge badge-danger">{{ $course->rejected_count }} rejected</span>@endif
                                            @if($course->draft_count > 0)<span class="badge badge-secondary">{{ $course->draft_count }} draft</span>@endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($course->approved_count > 0 && $course->approved_count == $course->materials_count)
                                        <span class="badge badge-success">Fully Approved</span>
                                    @elseif($course->pending_count > 0)
                                        <span class="badge badge-warning">On Review</span>
                                    @elseif($course->rejected_count > 0)
                                        <span class="badge badge-danger">Needs Revision</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('instructor.courses.edit', $course->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('instructor.courses.submit-review', $course->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-info btn-xs" title="Submit for Review"><i class="fa fa-paper-plane"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada course.</td>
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
    $('#coursesTable').DataTable({
        paging: false,
        searching: true,
        ordering: true,
        info: false,
        language: { search: "Cari:" }
    });
});
</script>
@endpush
