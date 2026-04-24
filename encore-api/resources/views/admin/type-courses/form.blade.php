@extends('admin.layouts.app')
@section('title', isset($type) ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($type) ? 'Edit Kategori' : 'Tambah Kategori' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.type-courses.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($type) ? route('admin.type-courses.update', $type->id) : route('admin.type-courses.store') }}" method="POST">
                    @csrf
                    @if(isset($type))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Nama Kategori</label>
                        <input type="text" name="name" value="{{ old('name', $type->name ?? '') }}" required placeholder="Nama kategori" class="form-control">
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($type) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.type-courses.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
