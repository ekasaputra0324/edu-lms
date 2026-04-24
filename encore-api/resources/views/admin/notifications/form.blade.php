@extends('admin.layouts.app')
@section('title', 'Kirim Notifikasi')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>Kirim Notifikasi Broadcast</h4>
            <p class="mb-0 text-muted">Notifikasi akan dikirim ke semua pengguna.</p>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.notifications.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.notifications.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="title" value="{{ old('title') }}" required class="form-control" placeholder="Judul notifikasi">
                    </div>

                    <div class="form-group">
                        <label>Isi Pesan</label>
                        <textarea name="body" rows="4" required class="form-control" placeholder="Isi notifikasi...">{{ old('body') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Tipe</label>
                        <select name="type" required class="form-control">
                            <option value="info" {{ old('type') === 'info' ? 'selected' : '' }}>Info</option>
                            <option value="promo" {{ old('type') === 'promo' ? 'selected' : '' }}>Promo</option>
                            <option value="course" {{ old('type') === 'course' ? 'selected' : '' }}>Course</option>
                            <option value="transaction" {{ old('type') === 'transaction' ? 'selected' : '' }}>Transaksi</option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">Kirim Notifikasi</button>
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
