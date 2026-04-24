@extends('admin.layouts.app')
@section('title', 'Bahan Ajar - ' . $video->name)
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Bahan Ajar</h4>
            <span class="text-muted">Video: <strong>{{ $video->name }}</strong></span>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.teaching-materials.create', $video->id) }}" class="btn btn-primary btn-sm mr-2">Tambah Bahan Ajar</a>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-dark btn-sm">Kembali ke Videos</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="teachingTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Tipe</th>
                                <th>URL / File</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teachingMaterials as $tm)
                            <tr>
                                <td><strong>{{ $tm->name }}</strong></td>
                                <td>
                                    <span class="badge {{ $tm->type === 'link' ? 'badge-info' : 'badge-success' }}">
                                        {{ $tm->type === 'link' ? 'Link' : 'File' }}
                                    </span>
                                </td>
                                <td>
                                    @if($tm->type === 'link' && $tm->getRawOriginal('url'))
                                        <a href="{{ $tm->getRawOriginal('url') }}" target="_blank" class="text-primary">{{ Str::limit($tm->getRawOriginal('url'), 40) }}</a>
                                    @elseif($tm->type === 'file' && $tm->getRawOriginal('file'))
                                        <a href="{{ asset('storage/' . $tm->getRawOriginal('file')) }}" target="_blank" class="text-primary">{{ basename($tm->getRawOriginal('file')) }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.teaching-materials.edit', [$video->id, $tm->id]) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.teaching-materials.destroy', [$video->id, $tm->id]) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada bahan ajar untuk video ini.</td>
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
    $('#teachingTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
