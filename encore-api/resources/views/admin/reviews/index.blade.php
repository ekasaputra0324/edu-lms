@extends('admin.layouts.app')
@section('title', 'Reviews')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Reviews</h4>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body py-3">
                <form action="{{ route('admin.reviews.index') }}" method="GET">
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
                            <label class="mb-1 font-weight-bold" style="font-size:13px;">Rating</label>
                            <select name="rating" class="form-control form-control-sm">
                                <option value="">Semua Rating</option>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-12 mb-2">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary btn-sm flex-fill mr-1">
                                    <i class="fa fa-filter"></i> Filter
                                </button>
                                @if(request()->hasAny(['course_id', 'rating']))
                                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-light btn-sm">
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
                    <table class="table table-striped table-responsive-sm" id="reviewsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Course</th>
                                <th>Rating</th>
                                <th>Komentar</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                            <tr>
                                <td>{{ $loop->iteration + ($reviews->currentPage() - 1) * $reviews->perPage() }}</td>
                                <td>
                                    <strong>{{ $review->user->name ?? '-' }}</strong>
                                    <br><small class="text-muted">{{ $review->user->email ?? '' }}</small>
                                </td>
                                <td>{{ $review->course->title ?? '-' }}</td>
                                <td>
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-star{{ $i <= $review->rating ? '' : '-o' }}" style="color:{{ $i <= $review->rating ? '#f5a623' : '#ccc' }};font-size:13px;"></i>
                                    @endfor
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($review->comment, 80) }}</td>
                                <td>{{ $review->created_at->format('d M Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada review.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reviews->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $reviews->links() }}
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
    $('#reviewsTable').DataTable({
        paging: false, searching: true, ordering: true, info: false,
        language: { search: "Cari:" }
    });
});
</script>
@endpush
