@extends('admin.layouts.app')
@section('title', isset($partner) ? 'Edit Partner' : 'Tambah Partner')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($partner) ? 'Edit Partner' : 'Tambah Partner' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.partner-logos.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($partner) ? route('admin.partner-logos.update', $partner->id) : route('admin.partner-logos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($partner))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Nama Partner / Institusi</label>
                        <input type="text" name="name" value="{{ old('name', $partner->name ?? '') }}" required placeholder="cth: Universitas Indonesia" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Logo</label>
                        @if(isset($partner) && $partner->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $partner->image) }}" alt="{{ $partner->name }}" style="max-height:60px;max-width:160px;object-fit:contain;background:#f8f9fa;padding:8px;border-radius:8px;">
                            </div>
                        @endif
                        <div class="custom-file">
                            <input type="file" name="image" accept="image/*" class="custom-file-input" id="imageFile" {{ isset($partner) ? '' : 'required' }}>
                            <label class="custom-file-label" for="imageFile">Pilih file gambar...</label>
                        </div>
                        <small class="form-text text-muted">Format: PNG, JPG, SVG, WebP. Maks 2MB. Disarankan background transparan (PNG/SVG).</small>
                    </div>

                    <div class="form-group">
                        <label>Urutan</label>
                        <input type="number" name="order" value="{{ old('order', $partner->order ?? 0) }}" min="0" class="form-control" style="width:120px;">
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="isActive" {{ old('is_active', $partner->is_active ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="isActive">Aktif (tampilkan di landing page)</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($partner) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.partner-logos.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('imageFile').addEventListener('change', function() {
    var label = this.nextElementSibling;
    label.textContent = this.files[0] ? this.files[0].name : 'Pilih file gambar...';
});
</script>
@endpush
