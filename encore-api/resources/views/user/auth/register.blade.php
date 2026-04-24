<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - EduGaeni</title>
    <link rel="icon" href="{{ asset('images/logo-app.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #00BECF;
            --primary-dark: #00a8b8;
            --primary-text: #008a96;
            --primary-light: #e0f7fa;
            --dark: #1a1a2e;
            --gray-700: #374151;
            --gray-500: #6b7280;
            --gray-400: #9ca3af;
            --gray-200: #e5e7eb;
            --gray-100: #f3f4f6;
            --white: #ffffff;
            --danger: #ef4444;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--gray-100); min-height: 100vh; display: flex; flex-direction: column; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        .navbar { background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--gray-200); }
        .navbar .container { display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .navbar-logo { display: flex; align-items: center; gap: 4px; text-decoration: none; }
        .navbar-logo img { height: 40px; }
        .navbar-links { display: flex; align-items: center; gap: 24px; }
        .navbar-links a { text-decoration: none; color: var(--gray-700); font-size: 14px; font-weight: 500; transition: color 0.2s; }
        .navbar-links a:hover { color: var(--primary-text); }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 24px; border-radius: 50px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-primary:hover { background: var(--primary-dark); }

        .auth-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-card { background: var(--white); border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); padding: 40px; width: 100%; max-width: 480px; }
        .auth-card h1 { font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .auth-card .subtitle { color: var(--gray-500); font-size: 14px; margin-bottom: 32px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 16px; border: 1px solid var(--gray-200); border-radius: 10px; font-size: 14px; font-family: inherit; transition: border-color 0.2s; outline: none; }
        .form-group input:focus, .form-group textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-group .optional { font-size: 12px; color: var(--gray-400); font-weight: 400; }
        .form-group .required { color: var(--danger); margin-left: 2px; }
        .form-group select { width: 100%; padding: 12px 16px; border: 1px solid var(--gray-200); border-radius: 10px; font-size: 14px; font-family: inherit; transition: border-color 0.2s; outline: none; background: var(--white); appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 16px center; }
        .form-group select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }

        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .btn-submit { width: 100%; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; background: var(--primary); color: var(--white); border: none; cursor: pointer; transition: background 0.2s; margin-top: 8px; }
        .btn-submit:hover { background: var(--primary-dark); }

        .auth-footer { text-align: center; margin-top: 24px; font-size: 14px; color: var(--gray-500); }
        .auth-footer a { color: var(--primary-text); text-decoration: none; font-weight: 600; }
        .auth-footer a:hover { text-decoration: underline; }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .error-text { font-size: 12px; color: var(--danger); margin-top: 4px; }

        .footer { background: var(--gray-100); padding: 24px 0; border-top: 1px solid var(--gray-200); text-align: center; font-size: 13px; color: var(--gray-400); }

        @media (max-width: 480px) {
            .auth-card { padding: 24px; }
            .form-row-2 { grid-template-columns: 1fr; }
            .navbar-links { display: none; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/" class="navbar-logo"><img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni"></a>
            <div class="navbar-links">
                <a href="/courses">Kursus</a>
                <a href="/login" class="btn btn-primary">Masuk</a>
            </div>
        </div>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Buat Akun</h1>
            <p class="subtitle">Daftar untuk mulai belajar di EduGaeni</p>

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <form method="POST" action="/register">
                @csrf
                <div class="form-group">
                    <label for="name">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    @error('name') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" placeholder="Min. 6 karakter" required>
                        @error('password') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password <span class="required">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </div>
                <div class="form-row-2">
                    <div class="form-group">
                        <label for="occupation">Pekerjaan <span class="optional">(opsional)</span></label>
                        <select id="occupation" name="occupation">
                            <option value="">Pilih pekerjaan</option>
                            <option value="Pelajar/Mahasiswa" {{ old('occupation') == 'Pelajar/Mahasiswa' ? 'selected' : '' }}>Pelajar/Mahasiswa</option>
                            <option value="Karyawan Swasta" {{ old('occupation') == 'Karyawan Swasta' ? 'selected' : '' }}>Karyawan Swasta</option>
                            <option value="PNS/ASN" {{ old('occupation') == 'PNS/ASN' ? 'selected' : '' }}>PNS/ASN</option>
                            <option value="Wiraswasta" {{ old('occupation') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                            <option value="Freelancer" {{ old('occupation') == 'Freelancer' ? 'selected' : '' }}>Freelancer</option>
                            <option value="Guru/Dosen" {{ old('occupation') == 'Guru/Dosen' ? 'selected' : '' }}>Guru/Dosen</option>
                            <option value="Ibu Rumah Tangga" {{ old('occupation') == 'Ibu Rumah Tangga' ? 'selected' : '' }}>Ibu Rumah Tangga</option>
                            <option value="Lainnya" {{ old('occupation') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('occupation') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="birth_date">Tanggal Lahir <span class="optional">(opsional)</span></label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" max="{{ date('Y-m-d') }}">
                        @error('birth_date') <div class="error-text">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label for="number_phone">Nomor Telepon <span class="optional">(opsional)</span></label>
                    <input type="text" id="number_phone" name="number_phone" value="{{ old('number_phone') }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label for="address">Alamat <span class="optional">(opsional)</span></label>
                    <textarea id="address" name="address" placeholder="Masukkan alamat">{{ old('address') }}</textarea>
                </div>
                <button type="submit" class="btn-submit">Daftar</button>
            </form>

            <!-- Divider -->
            <div style="display:flex;align-items:center;gap:16px;margin:24px 0;">
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
                <span style="font-size:13px;color:#9ca3af;white-space:nowrap;">atau daftar dengan</span>
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
            </div>

            <!-- Google Sign-In -->
            <div id="g_id_onload"
                 data-client_id="{{ config('services.google.client_id') }}"
                 data-context="signup"
                 data-ux_mode="popup"
                 data-callback="handleGoogleCredential"
                 data-auto_prompt="false">
            </div>
            <div style="display:flex;justify-content:center;">
                <div class="g_id_signin"
                     data-type="standard"
                     data-shape="rectangular"
                     data-theme="outline"
                     data-text="signup_with"
                     data-size="large"
                     data-logo_alignment="left"
                     data-width="440">
                </div>
            </div>
            <form id="googleAuthForm" method="POST" action="/auth/google" style="display:none;">
                @csrf
                <input type="hidden" name="credential" id="googleCredential">
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="/login">Masuk</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.</div>
    </footer>

    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
    function handleGoogleCredential(response) {
        document.getElementById('googleCredential').value = response.credential;
        document.getElementById('googleAuthForm').submit();
    }
    </script>
@include('partials.cookie-consent')
</body>
</html>
