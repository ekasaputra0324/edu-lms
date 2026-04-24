@extends('user.layout')
@section('title', 'Edit Profil')

@section('styles')
<style>
    .back-link {
        display: inline-flex; align-items: center; gap: 6px; font-size: 14px;
        color: var(--gray-500); text-decoration: none; margin-bottom: 20px; transition: color 0.2s;
    }
    .back-link:hover { color: var(--primary-text); }
    .back-link svg { width: 18px; height: 18px; }

    .edit-layout { display: grid; grid-template-columns: 280px 1fr; gap: 24px; max-width: 800px; }

    /* Photo Card */
    .photo-card {
        background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200);
        padding: 32px 24px; text-align: center; height: fit-content;
    }
    .photo-preview-lg {
        width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 16px; overflow: hidden;
        background: var(--primary-light); display: flex; align-items: center; justify-content: center;
        font-size: 44px; font-weight: 700; color: var(--primary-text);
        border: 3px solid var(--gray-200); transition: border-color 0.2s;
    }
    .photo-preview-lg:hover { border-color: var(--primary); }
    .photo-preview-lg img { width: 100%; height: 100%; object-fit: cover; }
    .photo-name { font-size: 16px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
    .photo-email { font-size: 13px; color: var(--gray-400); margin-bottom: 20px; }
    .photo-upload-btn {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 22px; border-radius: 10px; font-size: 13px; font-weight: 600;
        cursor: pointer; border: 1px solid var(--primary); color: var(--primary-text);
        background: var(--white); transition: all 0.2s; font-family: inherit;
    }
    .photo-upload-btn:hover { background: var(--primary-light); }
    .photo-upload-btn svg { width: 16px; height: 16px; }
    .photo-upload-btn input[type="file"] { display: none; }
    .photo-hint { font-size: 12px; color: var(--gray-400); margin-top: 10px; }

    /* Form Card */
    .form-card {
        background: var(--white); border-radius: 16px; border: 1px solid var(--gray-200); padding: 32px;
    }
    .form-card-title { font-size: 18px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
    .form-card-desc { font-size: 13px; color: var(--gray-400); margin-bottom: 28px; }

    .form-group { margin-bottom: 22px; }
    .form-group label {
        display: block; font-size: 13px; font-weight: 600; color: var(--gray-700);
        margin-bottom: 8px;
    }
    .form-group input, .form-group textarea, .form-group select {
        width: 100%; padding: 12px 16px; border: 1.5px solid var(--gray-200); border-radius: 12px;
        font-size: 14px; font-family: inherit; transition: all 0.2s; outline: none;
        background: var(--white);
    }
    .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
        border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1);
    }
    .form-group select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 16px center;
    }
    .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .form-group input:read-only {
        background: var(--gray-100); color: var(--gray-500); cursor: not-allowed;
    }
    .form-group textarea { resize: vertical; min-height: 90px; }
    .form-hint { font-size: 12px; color: var(--gray-400); margin-top: 6px; }
    .error-text { font-size: 12px; color: var(--danger); margin-top: 6px; }

    .form-actions { display: flex; gap: 12px; margin-top: 28px; padding-top: 24px; border-top: 1px solid var(--gray-100); }

    @media (max-width: 768px) {
        .edit-layout { grid-template-columns: 1fr; }
        .photo-card { display: flex; align-items: center; gap: 20px; text-align: left; padding: 20px; }
        .photo-preview-lg { width: 80px; height: 80px; font-size: 28px; margin: 0; flex-shrink: 0; }
        .photo-name, .photo-email { display: none; }
        .form-card { padding: 24px 20px; }
        .form-row-2 { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<!-- Header -->
<div style="margin-bottom: 48px;">
    <a href="/user/profile" style="display:inline-flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#fff;text-decoration:none;margin-bottom:20px;background:#00BECF;padding:10px 20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,190,207,0.25);transition:all 0.2s;">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" /></svg>
        Kembali ke Profil
    </a>
    <h2 style="font-size:24px;font-weight:800;color:#1a1a2e;margin-bottom:6px;">Edit Profil</h2>
    <p style="font-size:14px;color:#9ca3af;">Perbarui informasi pribadi dan foto profil Anda</p>
</div>

<div class="edit-layout">
    <!-- Photo Card -->
    <div class="photo-card">
        <form method="POST" action="/user/profile/photo" enctype="multipart/form-data" id="photoForm">
            @csrf
            <div class="photo-preview-lg" id="photoPreview">
                @if($user->photo_url)
                    <img src="{{ $user->photo_url }}" alt="" id="previewImg">
                @else
                    <span id="previewInitial">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                @endif
            </div>
            <div class="photo-name">{{ $user->name }}</div>
            <div class="photo-email">{{ $user->email }}</div>
            <label class="photo-upload-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" /></svg>
                Ganti Foto
                <input type="file" name="photo" accept="image/jpeg,image/png,image/jpg" onchange="previewPhoto(this)">
            </label>
            <div class="photo-hint">JPG, PNG. Maksimal 2MB.</div>
            @error('photo') <div class="error-text" style="margin-top:8px">{{ $message }}</div> @enderror
        </form>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-card-title">Edit Informasi Profil</div>
        <div class="form-card-desc">Perbarui informasi pribadi Anda di bawah ini</div>

        <form method="POST" action="/user/profile?_method=PUT">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" value="{{ $user->email }}" readonly>
                <div class="form-hint">Email tidak dapat diubah.</div>
            </div>
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required placeholder="Masukkan nama lengkap">
                @error('name') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="occupation">Pekerjaan</label>
                    <select id="occupation" name="occupation">
                        <option value="">Pilih pekerjaan</option>
                        @foreach(['Pelajar/Mahasiswa', 'Karyawan Swasta', 'PNS/ASN', 'Wiraswasta', 'Freelancer', 'Guru/Dosen', 'Ibu Rumah Tangga', 'Lainnya'] as $occ)
                            <option value="{{ $occ }}" {{ old('occupation', $user->occupation) == $occ ? 'selected' : '' }}>{{ $occ }}</option>
                        @endforeach
                    </select>
                    @error('occupation') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="birth_date">Tanggal Lahir</label>
                    <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d') ?? ($user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('Y-m-d') : '')) }}" max="{{ date('Y-m-d') }}">
                    @error('birth_date') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="form-group">
                <label for="number_phone">Nomor Telepon</label>
                <input type="text" id="number_phone" name="number_phone" value="{{ old('number_phone', $user->number_phone) }}" placeholder="08xxxxxxxxxx">
                @error('number_phone') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="address">Alamat</label>
                <textarea id="address" name="address" placeholder="Masukkan alamat lengkap">{{ old('address', $user->address) }}</textarea>
                @error('address') <div class="error-text">{{ $message }}</div> @enderror
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                    Simpan Perubahan
                </button>
                <a href="/user/profile" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('photoPreview');
            var initial = document.getElementById('previewInitial');
            if (initial) initial.remove();
            var img = document.getElementById('previewImg');
            if (!img) {
                img = document.createElement('img');
                img.id = 'previewImg';
                preview.appendChild(img);
            }
            img.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
        document.getElementById('photoForm').submit();
    }
}
</script>
@endsection
