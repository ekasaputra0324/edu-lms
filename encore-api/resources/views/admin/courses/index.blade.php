@extends('admin.layouts.app')
@section('title', 'Courses')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Courses</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary btn-sm">Tambah Course</a>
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
                                <th>Instructor</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Reviews</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                            <tr>
                                <td><strong>{{ $course->title }}</strong></td>
                                <td>{{ $course->instructors->pluck('name')->join(', ') ?: '-' }}</td>
                                <td>{{ $course->typeCourse->name ?? '-' }}</td>
                                <td>
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                    @if($course->discount_price && $course->discount_price > 0 && $course->discount_price < $course->price)
                                        <br><span class="text-success font-weight-bold">Rp {{ number_format($course->discount_price, 0, ',', '.') }}</span>
                                    @endif
                                </td>
                                <td>{{ $course->reviews_count }}</td>
                                <td>
                                    @if($course->status === 'published')
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-warning">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada course.</td>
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
    $('#coursesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
