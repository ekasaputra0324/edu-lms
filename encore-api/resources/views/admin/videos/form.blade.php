@extends('admin.layouts.app')
@section('title', isset($video) ? 'Edit Video' : 'Tambah Video')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($video) ? 'Edit Video' : 'Tambah Video' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.videos.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($video) ? route('admin.videos.update', $video->id) : route('admin.videos.store') }}" method="POST" id="videoForm">
                    @csrf
                    @if(isset($video))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="name" value="{{ old('name', $video->name ?? '') }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label>YouTube URL</label>
                        <input type="url" name="link" value="{{ old('link', $video->link ?? '') }}" placeholder="https://www.youtube.com/watch?v=..." class="form-control">
                        <small class="form-text text-muted">Masukkan URL video YouTube. Format: youtube.com/watch?v=xxx, youtu.be/xxx, atau youtube.com/embed/xxx</small>
                    </div>

                    <div class="form-group">
                        <label>Durasi (menit)</label>
                        <input type="number" name="duration" value="{{ old('duration', $video->duration ?? '') }}" min="0" placeholder="Contoh: 15" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="desc" rows="4" class="form-control">{{ old('desc', $video->desc ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Tools</label>
                        @php
                            $selectedTools = old('tools', isset($video) ? $video->tools->pluck('id')->toArray() : []);
                        @endphp
                        <div class="row border rounded p-3" style="max-height:200px;overflow-y:auto;">
                            @forelse($tools as $tool)
                                <div class="col-md-4 col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tools[]" value="{{ $tool->id }}"
                                            {{ in_array($tool->id, $selectedTools) ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $tool->name }}</label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12"><p class="text-muted mb-0">Belum ada tools.</p></div>
                            @endforelse
                        </div>
                    </div>

                    @if(isset($video))
                    <div class="form-group">
                        <label>Bahan Ajar</label><br>
                        <a href="{{ route('admin.teaching-materials.index', $video->id) }}" class="btn btn-info btn-sm">
                            Kelola Bahan Ajar ({{ $video->teachingMaterials->count() }})
                        </a>
                    </div>
                    @endif

                    <div class="mt-4">
                        <button type="submit" id="submitBtn" class="btn btn-primary mr-2">{{ isset($video) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.videos.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
