@extends('admin.layouts.app')
@section('title', isset($tool) ? 'Edit Tool' : 'Tambah Tool')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($tool) ? 'Edit Tool' : 'Tambah Tool' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.tools.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($tool) ? route('admin.tools.update', $tool->id) : route('admin.tools.store') }}" method="POST">
                    @csrf
                    @if(isset($tool))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label>Nama Tool</label>
                        <input type="text" name="name" value="{{ old('name', $tool->name ?? '') }}" required placeholder="Nama tool" class="form-control">
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($tool) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.tools.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
