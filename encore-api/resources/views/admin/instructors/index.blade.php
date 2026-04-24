@extends('admin.layouts.app')
@section('title', 'Instructors')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Instructors</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.instructors.create') }}" class="btn btn-primary btn-sm">Tambah Instructor</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="instructorsTable">
                        <thead>
                            <tr>
                                <th>Avatar</th>
                                <th>Nama</th>
                                <th>Role</th>
                                <th>Keahlian</th>
                                <th>Courses</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($instructors as $instructor)
                            <tr>
                                <td>
                                    @if($instructor->avatar)
                                        <img src="{{ $instructor->avatar }}" alt="{{ $instructor->name }}" class="rounded-circle" width="40" height="40" style="object-fit:cover;">
                                    @else
                                        <span class="avatar-initial" style="width:40px;height:40px;font-size:16px;">{{ strtoupper(substr($instructor->name, 0, 1)) }}</span>
                                    @endif
                                </td>
                                <td><strong>{{ $instructor->name }}</strong></td>
                                <td>{{ $instructor->role }}</td>
                                <td>
                                    @if($instructor->expertise)
                                        @foreach(array_slice(explode(',', $instructor->expertise), 0, 3) as $skill)
                                            <span class="badge badge-light">{{ trim($skill) }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $instructor->courses_count }}</td>
                                <td>
                                    <a href="{{ route('admin.instructors.edit', $instructor->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.instructors.destroy', $instructor->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada instructor.</td>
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
    $('#instructorsTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
