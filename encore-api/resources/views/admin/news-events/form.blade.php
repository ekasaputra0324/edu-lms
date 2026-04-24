@extends('admin.layouts.app')
@section('title', isset($newsEvent) ? 'Edit Berita/Event' : 'Tambah Berita/Event')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($newsEvent) ? 'Edit Berita/Event' : 'Tambah Berita/Event' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.news-events.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-10">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($newsEvent) ? route('admin.news-events.update', $newsEvent->id) : route('admin.news-events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($newsEvent))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Judul</label>
                                <input type="text" name="title" value="{{ old('title', $newsEvent->title ?? '') }}" required placeholder="Judul berita/event" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Kategori</label>
                                <select name="category" required class="form-control">
                                    <option value="news" {{ old('category', $newsEvent->category ?? '') == 'news' ? 'selected' : '' }}>Berita</option>
                                    <option value="event" {{ old('category', $newsEvent->category ?? '') == 'event' ? 'selected' : '' }}>Event</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Event</label>
                                <input type="date" name="event_date" value="{{ old('event_date', isset($newsEvent) && $newsEvent->event_date ? $newsEvent->event_date->format('Y-m-d') : '') }}" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" id="summernote-description" rows="5" placeholder="Deskripsi berita/event" class="form-control">{{ old('description', $newsEvent->description ?? '') }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Thumbnail</label>
                                @if(isset($newsEvent) && $newsEvent->getRawOriginal('thumbnail'))
                                    <div class="mb-2">
                                        <img src="{{ $newsEvent->thumbnail }}" alt="" style="height:60px;" class="img-thumbnail">
                                    </div>
                                @endif
                                <div class="custom-file">
                                    <input type="file" name="thumbnail" accept="image/*" class="custom-file-input" id="thumbnail">
                                    <label class="custom-file-label" for="thumbnail">Pilih gambar...</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama Link</label>
                                <input type="text" name="link_name" value="{{ old('link_name', $newsEvent->link_name ?? '') }}" placeholder="Contoh: Formulir Pendaftaran" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Link (URL)</label>
                                <input type="url" name="link" value="{{ old('link', $newsEvent->link ?? '') }}" placeholder="https://example.com" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nama File</label>
                                <input type="text" name="file_name" value="{{ old('file_name', $newsEvent->file_name ?? '') }}" placeholder="Contoh: Brosur 2026" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>File (PDF/DOC)</label>
                                @if(isset($newsEvent) && $newsEvent->getRawOriginal('file'))
                                    <div class="mb-1">
                                        <small class="text-muted">File saat ini: {{ basename($newsEvent->getRawOriginal('file')) }}</small>
                                    </div>
                                @endif
                                <div class="custom-file">
                                    <input type="file" name="file" accept=".pdf,.doc,.docx" class="custom-file-input" id="fileInput">
                                    <label class="custom-file-label" for="fileInput">Pilih file...</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input type="hidden" name="is_published" value="0">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1"
                                {{ old('is_published', $newsEvent->is_published ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label">Langsung Publish</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($newsEvent) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.news-events.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.js"></script>
<script>
$(document).ready(function(){
    $('#summernote-description').summernote({
        height: 300,
        placeholder: 'Tulis deskripsi berita/event...',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture', 'table', 'hr']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onImageUpload: function(files) {
                // Encode as base64 inline (no server upload needed)
                var reader = new FileReader();
                reader.onloadend = function(){
                    var img = $('<img>').attr('src', reader.result).css('max-width', '100%');
                    $('#summernote-description').summernote('insertNode', img[0]);
                };
                reader.readAsDataURL(files[0]);
            }
        }
    });
});
</script>
@endpush
