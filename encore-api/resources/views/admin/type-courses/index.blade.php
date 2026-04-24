@extends('admin.layouts.app')
@section('title', 'Kategori Course')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Kategori Course</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.type-courses.create') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="typesTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Jumlah Course</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($types as $type)
                            <tr>
                                <td><strong>{{ $type->name }}</strong></td>
                                <td>{{ $type->courses_count }}</td>
                                <td>
                                    <a href="{{ route('admin.type-courses.edit', $type->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.type-courses.destroy', $type->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Belum ada kategori.</td>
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
    $('#typesTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
