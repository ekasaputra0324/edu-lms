@extends('admin.layouts.app')
@section('title', isset($instructor) ? 'Edit Instructor' : 'Tambah Instructor')
@section('content')
<div class="row page-titles mx-0">
    <div class="col-sm-6 p-md-0">
        <div class="welcome-text">
            <h4>{{ isset($instructor) ? 'Edit Instructor' : 'Tambah Instructor' }}</h4>
        </div>
    </div>
    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
        <a href="{{ route('admin.instructors.index') }}" class="btn btn-dark btn-sm">Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header"><h4 class="card-title">Informasi Dasar</h4></div>
            <div class="card-body">
                <form action="{{ isset($instructor) ? route('admin.instructors.update', $instructor->id) : route('admin.instructors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($instructor))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $instructor->name ?? '') }}" required class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Role / Specialty <span class="text-danger">*</span></label>
                                <input type="text" name="role" value="{{ old('role', $instructor->role ?? '') }}" required placeholder="cth: Instruktur Design, Mentor Music" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="{{ old('email', $instructor->email ?? '') }}" placeholder="email@contoh.com" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="text" name="phone" value="{{ old('phone', $instructor->phone ?? '') }}" placeholder="08xxxxxxxxxx" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Keahlian / Expertise</label>
                        <input type="text" name="expertise" value="{{ old('expertise', $instructor->expertise ?? '') }}" placeholder="cth: UI/UX Design, Adobe Illustrator, Figma, Photography" class="form-control">
                        <small class="form-text text-muted">Pisahkan dengan koma</small>
                    </div>

                    <div class="form-group">
                        <label>Bio / Tentang</label>
                        <textarea name="bio" rows="3" class="form-control" placeholder="Deskripsi singkat tentang instruktur...">{{ old('bio', $instructor->bio ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Pengalaman</label>
                        <textarea name="experience" rows="3" class="form-control" placeholder="cth: 5 tahun mengajar desain grafis, pernah bekerja di studio X...">{{ old('experience', $instructor->experience ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Pendidikan</label>
                        <textarea name="education" rows="2" class="form-control" placeholder="cth: S1 Desain Komunikasi Visual - Universitas X">{{ old('education', $instructor->education ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Avatar</label>
                        @if(isset($instructor) && $instructor->getRawOriginal('avatar'))
                            <div class="mb-2">
                                <img src="{{ $instructor->avatar }}" alt="Avatar" class="rounded-circle" width="64" height="64" style="object-fit:cover;">
                            </div>
                        @endif
                        <div class="custom-file">
                            <input type="file" name="avatar" accept="image/*" class="custom-file-input" id="avatar">
                            <label class="custom-file-label" for="avatar">Pilih file...</label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary mr-2">{{ isset($instructor) ? 'Perbarui' : 'Simpan' }}</button>
                        <a href="{{ route('admin.instructors.index') }}" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
