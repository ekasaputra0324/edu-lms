@extends('admin.layouts.app')
@section('title', 'Videos')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Videos</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary btn-sm">Tambah Video</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="videosTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Link</th>
                                <th>Materials</th>
                                <th>Tools</th>
                                <th>Bahan Ajar</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($videos as $video)
                            <tr>
                                <td><strong>{{ $video->name }}</strong></td>
                                <td>
                                    @if($video->link)
                                        <a href="{{ $video->link }}" target="_blank" class="badge badge-info">YouTube</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $video->materials_count }}</td>
                                <td>{{ $video->tools_count }}</td>
                                <td>
                                    <a href="{{ route('admin.teaching-materials.index', $video->id) }}" class="btn btn-info btn-xs">{{ $video->teaching_materials_count }} Bahan Ajar</a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.videos.edit', $video->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada video.</td>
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
    $('#videosTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
