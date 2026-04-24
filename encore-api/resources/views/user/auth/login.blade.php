<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - EduGaeni</title>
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
            --success: #10b981;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--gray-100); min-height: 100vh; display: flex; flex-direction: column; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* Navbar */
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

        /* Auth Card */
        .auth-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-card { background: var(--white); border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); padding: 40px; width: 100%; max-width: 440px; }
        .auth-card h1 { font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .auth-card .subtitle { color: var(--gray-500); font-size: 14px; margin-bottom: 32px; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 12px 16px; border: 1px solid var(--gray-200); border-radius: 10px; font-size: 14px; font-family: inherit; transition: border-color 0.2s; outline: none; }
        .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }

        .form-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .checkbox-label { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--gray-500); cursor: pointer; }
        .checkbox-label input { width: auto; }
        .form-row a { font-size: 13px; color: var(--primary-text); text-decoration: none; font-weight: 500; }
        .form-row a:hover { text-decoration: underline; }

        .btn-submit { width: 100%; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; background: var(--primary); color: var(--white); border: none; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background: var(--primary-dark); }

        .auth-footer { text-align: center; margin-top: 24px; font-size: 14px; color: var(--gray-500); }
        .auth-footer a { color: var(--primary-text); text-decoration: none; font-weight: 600; }
        .auth-footer a:hover { text-decoration: underline; }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-info { background: var(--primary-light); color: var(--primary-text); border: 1px solid #b2ebf2; }

        .error-text { font-size: 12px; color: var(--danger); margin-top: 4px; }

        /* Footer */
        .footer { background: var(--gray-100); padding: 24px 0; border-top: 1px solid var(--gray-200); text-align: center; font-size: 13px; color: var(--gray-400); }

        @media (max-width: 480px) {
            .auth-card { padding: 24px; }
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
                <a href="/register" class="btn btn-primary">Daftar</a>
            </div>
        </div>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Masuk</h1>
            <p class="subtitle">Masuk ke akun EduGaeni Anda</p>

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                    @error('password') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <div class="form-row">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="/forgot-password">Lupa password?</a>
                </div>
                <button type="submit" class="btn-submit">Masuk</button>
            </form>

            <!-- Divider -->
            <div style="display:flex;align-items:center;gap:16px;margin:24px 0;">
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
                <span style="font-size:13px;color:#9ca3af;white-space:nowrap;">atau masuk dengan</span>
                <div style="flex:1;height:1px;background:#e5e7eb;"></div>
            </div>

            <!-- Google Sign-In -->
            <div id="g_id_onload"
                 data-client_id="{{ config('services.google.client_id') }}"
                 data-context="signin"
                 data-ux_mode="popup"
                 data-callback="handleGoogleCredential"
                 data-auto_prompt="false">
            </div>
            <div style="display:flex;justify-content:center;">
                <div class="g_id_signin"
                     data-type="standard"
                     data-shape="rectangular"
                     data-theme="outline"
                     data-text="signin_with"
                     data-size="large"
                     data-logo_alignment="left"
                     data-width="400">
                </div>
            </div>
            <form id="googleAuthForm" method="POST" action="/auth/google" style="display:none;">
                @csrf
                <input type="hidden" name="credential" id="googleCredential">
            </form>

            <div class="auth-footer">
                Belum punya akun? <a href="/register">Daftar sekarang</a>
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
