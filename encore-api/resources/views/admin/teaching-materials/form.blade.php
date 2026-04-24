@extends('admin.layouts.app')
@section('title', isset($tm) ? 'Edit Bahan Ajar' : 'Tambah Bahan Ajar')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($tm) ? 'Edit Bahan Ajar' : 'Tambah Bahan Ajar' }}</h4>
            <span class="text-muted">Video: <strong>{{ $video->name }}</strong></span>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.teaching-materials.index', $video->id) }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($tm) ? route('admin.teaching-materials.update', [$video->id, $tm->id]) : route('admin.teaching-materials.store', $video->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($tm))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ old('name', $tm->name ?? '') }}" required placeholder="Nama bahan ajar" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Tipe</label>
                        <select name="type" id="tm-type" onchange="toggleType()" class="form-control" style="width:200px;">
                            <option value="link" {{ old('type', $tm->type ?? 'link') == 'link' ? 'selected' : '' }}>Link</option>
                            <option value="file" {{ old('type', $tm->type ?? '') == 'file' ? 'selected' : '' }}>File</option>
                        </select>
                    </div>

                    <div class="form-group" id="url-field">
                        <label>URL</label>
                        <input type="url" name="url" value="{{ old('url', isset($tm) && $tm->type === 'link' ? $tm->getRawOriginal('url') : '') }}" placeholder="https://..." class="form-control">
                    </div>

                    <div class="form-group" id="file-field" style="display:none;">
                        <label>File</label>
                        @if(isset($tm) && $tm->type === 'file' && $tm->getRawOriginal('file'))
                            <div class="mb-1">
                                <small class="text-muted">File saat ini: {{ basename($tm->getRawOriginal('file')) }}</small>
                            </div>
                        @endif
                        <div class="custom-file">
                            <input type="file" name="file" class="custom-file-input" id="tmFile">
                            <label class="custom-file-label" for="tmFile">Pilih file...</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($tm) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.teaching-materials.index', $video->id) }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleType() {
    var type = document.getElementById('tm-type').value;
    document.getElementById('url-field').style.display = type === 'link' ? '' : 'none';
    document.getElementById('file-field').style.display = type === 'file' ? '' : 'none';
}
toggleType();
</script>
@endpush
