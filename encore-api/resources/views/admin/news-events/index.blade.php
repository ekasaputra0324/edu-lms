@extends('admin.layouts.app')
@section('title', 'Berita & Event')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Berita & Event</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.news-events.create') }}" class="btn btn-primary btn-sm">Tambah Berita/Event</a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-responsive-sm" id="newsTable">
                        <thead>
                            <tr>
                                <th>Thumbnail</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Tanggal Event</th>
                                <th>Link</th>
                                <th>File</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($newsEvents as $item)
                            <tr>
                                <td>
                                    @if($item->getRawOriginal('thumbnail'))
                                        <img src="{{ $item->thumbnail }}" alt="" style="width:60px;height:45px;object-fit:cover;" class="rounded">
                                    @else
                                        <small class="text-muted">No image</small>
                                    @endif
                                </td>
                                <td><strong>{{ Str::limit($item->title, 50) }}</strong></td>
                                <td>
                                    <span class="badge {{ $item->category === 'event' ? 'badge-danger' : 'badge-info' }}">
                                        {{ $item->category === 'event' ? 'Event' : 'Berita' }}
                                    </span>
                                </td>
                                <td>{{ $item->event_date ? $item->event_date->format('d M Y') : '-' }}</td>
                                <td>
                                    @if($item->link)
                                        <a href="{{ $item->link }}" target="_blank" class="btn btn-outline-primary btn-xs">{{ $item->link_name ?: 'Link' }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->getRawOriginal('file'))
                                        <a href="{{ $item->file }}" target="_blank" class="btn btn-outline-info btn-xs">{{ $item->file_name ?: 'File' }}</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $item->is_published ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $item->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.news-events.edit', $item->id) }}" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i></a>
                                    <form action="{{ route('admin.news-events.update', $item->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="title" value="{{ $item->title }}">
                                        <input type="hidden" name="category" value="{{ $item->category }}">
                                        <input type="hidden" name="event_date" value="{{ $item->event_date?->format('Y-m-d') }}">
                                        <input type="hidden" name="description" value="{{ $item->description }}">
                                        <input type="hidden" name="is_published" value="{{ $item->is_published ? '0' : '1' }}">
                                        <button type="submit" class="btn {{ $item->is_published ? 'btn-secondary' : 'btn-success' }} btn-xs">
                                            {{ $item->is_published ? 'Unpublish' : 'Publish' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.news-events.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada berita/event.</td>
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
    $('#newsTable').DataTable({
        paging: true, searching: true, ordering: true, info: true,
        language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", paginate: { previous: "Sebelumnya", next: "Selanjutnya" } }
    });
});
</script>
@endpush
