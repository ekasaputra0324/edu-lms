@extends('admin.layouts.app')
@section('title', isset($plan) ? 'Edit Membership Plan' : 'Tambah Membership Plan')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($plan) ? 'Edit Membership Plan' : 'Tambah Membership Plan' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.memberships.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-10">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($plan) ? route('admin.memberships.update', $plan->id) : route('admin.memberships.store') }}" method="POST">
                    @csrf
                    @if(isset($plan))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nama Paket <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $plan->name ?? '') }}" required placeholder="Contoh: Basic, Premium, Enterprise" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Urutan Tampil</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $plan->sort_order ?? 0) }}" min="0" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" id="summernote-desc" rows="3" placeholder="Deskripsi singkat paket membership" class="form-control">{{ old('description', $plan->description ?? '') }}</textarea>
                    </div>

                    {{-- Benefits --}}
                    <div class="form-group">
                        <label>Benefits</label>
                        <div id="benefits-container">
                            @php $benefits = old('benefits', $plan->benefits ?? ['']); @endphp
                            @foreach($benefits as $benefit)
                            <div class="input-group mb-2 benefit-row">
                                <input type="text" name="benefits[]" value="{{ $benefit }}" placeholder="Contoh: Akses semua kursus" class="form-control">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-danger btn-remove-benefit" title="Hapus"><i class="fa fa-times"></i></button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-benefit"><i class="fa fa-plus"></i> Tambah Benefit</button>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="text" name="price" value="{{ old('price', isset($plan) ? $plan->price : '') }}" required placeholder="0" class="form-control" data-rupiah>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tipe Durasi <span class="text-danger">*</span></label>
                                <select name="duration_type" id="duration_type" required class="form-control">
                                    <option value="monthly" {{ old('duration_type', $plan->duration_type ?? '') == 'monthly' ? 'selected' : '' }}>Bulanan (30 hari)</option>
                                    <option value="yearly" {{ old('duration_type', $plan->duration_type ?? '') == 'yearly' ? 'selected' : '' }}>Tahunan (365 hari)</option>
                                    <option value="lifetime" {{ old('duration_type', $plan->duration_type ?? '') == 'lifetime' ? 'selected' : '' }}>Selamanya</option>
                                    <option value="custom" {{ old('duration_type', $plan->duration_type ?? '') == 'custom' ? 'selected' : '' }}>Custom (atur hari)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" id="duration-days-group" style="{{ old('duration_type', $plan->duration_type ?? '') == 'custom' ? '' : 'display:none;' }}">
                            <div class="form-group">
                                <label>Jumlah Hari</label>
                                <input type="number" name="duration_days" value="{{ old('duration_days', $plan->duration_days ?? '') }}" min="1" placeholder="90" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tampilkan Harga?</label>
                                <div class="form-check mt-2">
                                    <input type="hidden" name="show_price" value="0">
                                    <input class="form-check-input" type="checkbox" name="show_price" value="1" id="show_price"
                                        {{ old('show_price', $plan->show_price ?? true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="show_price">Ya, tampilkan harga</label>
                                </div>
                                <small class="text-muted">Jika tidak dicentang, tombol "Hubungi Sales" akan ditampilkan</small>
                            </div>
                        </div>
                        <div class="col-md-4" id="wa-number-group" style="{{ old('show_price', $plan->show_price ?? true) ? 'display:none;' : '' }}">
                            <div class="form-group">
                                <label>Nomor WhatsApp</label>
                                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $plan->whatsapp_number ?? '') }}" placeholder="6281234567890" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4" id="wa-message-group" style="{{ old('show_price', $plan->show_price ?? true) ? 'display:none;' : '' }}">
                            <div class="form-group">
                                <label>Template Pesan WA</label>
                                <input type="text" name="whatsapp_message" value="{{ old('whatsapp_message', $plan->whatsapp_message ?? '') }}" placeholder="Halo, saya tertarik paket..." class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured"
                                {{ old('is_featured', $plan->is_featured ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Tandai sebagai Featured (highlight di halaman publik)</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($plan) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.memberships.index') }}" class="btn btn-light">Batal</a>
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
    // Summernote for description
    $('#summernote-desc').summernote({
        height: 150,
        placeholder: 'Deskripsi singkat paket...',
        toolbar: [
            ['font', ['bold', 'italic', 'underline']],
            ['para', ['ul', 'ol']],
            ['insert', ['link']],
            ['view', ['codeview']]
        ]
    });

    // Duration type toggle
    $('#duration_type').on('change', function(){
        $('#duration-days-group').toggle($(this).val() === 'custom');
    });

    // Show price toggle
    $('#show_price').on('change', function(){
        var hidden = $(this).is(':checked');
        $('#wa-number-group').toggle(!hidden);
        $('#wa-message-group').toggle(!hidden);
    });

    // Dynamic benefits
    $('#btn-add-benefit').on('click', function(){
        var row = '<div class="input-group mb-2 benefit-row">' +
            '<input type="text" name="benefits[]" placeholder="Contoh: Akses semua kursus" class="form-control">' +
            '<div class="input-group-append">' +
            '<button type="button" class="btn btn-outline-danger btn-remove-benefit" title="Hapus"><i class="fa fa-times"></i></button>' +
            '</div></div>';
        $('#benefits-container').append(row);
    });

    $(document).on('click', '.btn-remove-benefit', function(){
        if ($('.benefit-row').length > 1) {
            $(this).closest('.benefit-row').remove();
        } else {
            $(this).closest('.benefit-row').find('input').val('');
        }
    });
});
</script>
@endpush
