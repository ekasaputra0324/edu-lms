<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - EduGaeni</title>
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
        .navbar-links a { text-decoration: none; color: var(--gray-700); font-size: 14px; font-weight: 500; }

        .auth-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-card { background: var(--white); border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); padding: 40px; width: 100%; max-width: 440px; }
        .auth-card h1 { font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .auth-card .subtitle { color: var(--gray-500); font-size: 14px; margin-bottom: 32px; }

        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 12px 16px; border: 1px solid var(--gray-200); border-radius: 10px; font-size: 14px; font-family: inherit; transition: border-color 0.2s; outline: none; }
        .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }

        .btn-submit { width: 100%; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; background: var(--primary); color: var(--white); border: none; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background: var(--primary-dark); }

        .back-link { display: block; text-align: center; margin-top: 24px; font-size: 14px; color: var(--primary-text); text-decoration: none; font-weight: 500; }
        .back-link:hover { text-decoration: underline; }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .error-text { font-size: 12px; color: var(--danger); margin-top: 4px; }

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
                <a href="/login">Masuk</a>
            </div>
        </div>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-card">
            <h1>Lupa Password</h1>
            <p class="subtitle">Masukkan email Anda dan kami akan mengirimkan kode untuk mereset password.</p>

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="/forgot-password">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn-submit">Kirim Kode Reset</button>
            </form>

            <a href="/login" class="back-link">&larr; Kembali ke halaman masuk</a>
        </div>
    </div>

    <footer class="footer">
        <div class="container">Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.</div>
    </footer>
@include('partials.cookie-consent')
</body>
</html>
