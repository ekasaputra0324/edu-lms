@extends('admin.layouts.app')
@section('title', isset($voucher) ? 'Edit Voucher' : 'Tambah Voucher')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($voucher) ? 'Edit Voucher' : 'Tambah Voucher' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-10">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($voucher) ? route('admin.vouchers.update', $voucher->id) : route('admin.vouchers.store') }}" method="POST">
                    @csrf
                    @if(isset($voucher))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kode Voucher</label>
                                <input type="text" name="code" value="{{ old('code', $voucher->code ?? '') }}" required placeholder="DISKON50" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tipe Diskon</label>
                                <select name="discount_type" id="discount_type" required class="form-control">
                                    <option value="percentage" {{ old('discount_type', $voucher->discount_type ?? '') == 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                                    <option value="fixed" {{ old('discount_type', $voucher->discount_type ?? '') == 'fixed' ? 'selected' : '' }}>Nominal (Rp)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai Diskon</label>
                                <input type="text" inputmode="numeric" name="discount_value" id="discount_value" required value="{{ old('discount_value', $voucher->discount_value ?? '') }}" class="form-control">
                                <small id="discount_value_hint" class="form-text text-muted">Masukkan nominal dalam Rupiah</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Min. Pembelian</label>
                                <input type="text" inputmode="numeric" name="min_purchase" value="{{ old('min_purchase', $voucher->min_purchase ?? '') }}" placeholder="Opsional" data-rupiah class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Maks. Diskon</label>
                                <input type="text" inputmode="numeric" name="max_discount" value="{{ old('max_discount', $voucher->max_discount ?? '') }}" placeholder="Opsional" data-rupiah class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kuota</label>
                                <input type="number" name="quota" required min="1" value="{{ old('quota', $voucher->quota ?? '') }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" required value="{{ old('start_date', isset($voucher) ? $voucher->start_date->format('Y-m-d') : '') }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Tanggal Berakhir</label>
                                <input type="date" name="end_date" required value="{{ old('end_date', isset($voucher) ? $voucher->end_date->format('Y-m-d') : '') }}" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Visibility</label>
                                <select name="visibility" required class="form-control">
                                    <option value="public" {{ old('visibility', $voucher->visibility ?? '') == 'public' ? 'selected' : '' }}>Public</option>
                                    <option value="private" {{ old('visibility', $voucher->visibility ?? '') == 'private' ? 'selected' : '' }}>Private</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Syarat & Ketentuan</label>
                                <textarea name="terms" rows="3" placeholder="Opsional: tulis syarat & ketentuan voucher" class="form-control">{{ old('terms', $voucher->terms ?? '') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center pt-3">
                            <div class="form-check mr-4">
                                <input type="hidden" name="is_new_user_only" value="0">
                                <input class="form-check-input" type="checkbox" name="is_new_user_only" value="1" {{ old('is_new_user_only', $voucher->is_new_user_only ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label">Khusus Pengguna Baru</label>
                            </div>
                            @if(isset($voucher))
                            <div class="form-check">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', $voucher->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label">Aktif</label>
                            </div>
                            @endif
                        </div>
                    </div>

                    @if(isset($voucher) && $voucher->visibility === 'private')
                    <hr>
                    <h5>Assign ke User</h5>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form action="{{ route('admin.vouchers.assign', $voucher->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <select name="user_id" required class="form-control form-control-sm mr-2">
                                    <option value="">Pilih User...</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-info btn-sm">Assign</button>
                            </form>
                        </div>
                    </div>
                    @if($voucher->users->count() > 0)
                    <div class="d-flex flex-wrap">
                        @foreach($voucher->users as $assignedUser)
                        <span class="badge {{ $assignedUser->pivot->is_used ? 'badge-danger' : 'badge-success' }} mr-1 mb-1 p-2">
                            {{ $assignedUser->name }}
                            @if($assignedUser->pivot->is_used) (Sudah Digunakan) @endif
                            <form action="{{ route('admin.vouchers.unassign', $voucher->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                                @csrf @method('DELETE')
                                <input type="hidden" name="user_id" value="{{ $assignedUser->id }}">
                                <button type="submit" class="ml-1 text-white" style="background:none;border:none;cursor:pointer;">&times;</button>
                            </form>
                        </span>
                        @endforeach
                    </div>
                    @else
                    <small class="text-muted">Belum ada user yang di-assign</small>
                    @endif
                    @endif

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($voucher) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.vouchers.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function(){
    var typeSelect = document.getElementById('discount_type');
    var valueInput = document.getElementById('discount_value');
    var hint = document.getElementById('discount_value_hint');

    function formatRp(num) {
        if (!num) return '';
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    }
    function rawNum(str) {
        return (str + '').replace(/[^\d]/g, '');
    }

    function applyMode() {
        var isFixed = typeSelect.value === 'fixed';
        var raw = rawNum(valueInput.value);
        if (isFixed) {
            hint.textContent = 'Masukkan nominal dalam Rupiah';
            if (raw && parseInt(raw) > 0) valueInput.value = formatRp(parseInt(raw));
        } else {
            hint.textContent = 'Masukkan angka persentase (contoh: 50 untuk 50%)';
            valueInput.value = raw || '';
        }
    }

    valueInput.addEventListener('input', function() {
        if (typeSelect.value === 'fixed') {
            var r = rawNum(this.value);
            var n = r ? parseInt(r) : 0;
            this.value = n > 0 ? formatRp(n) : '';
        } else {
            this.value = this.value.replace(/[^\d.]/g, '');
        }
    });

    typeSelect.addEventListener('change', applyMode);

    valueInput.closest('form').addEventListener('submit', function() {
        valueInput.value = rawNum(valueInput.value) || '0';
    });

    applyMode();
})();
</script>
@endpush
