<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - EduGaeni</title>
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

        .auth-wrapper { flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px 24px; }
        .auth-card { background: var(--white); border-radius: 16px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); padding: 40px; width: 100%; max-width: 440px; text-align: center; }
        .auth-card h1 { font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
        .auth-card .subtitle { color: var(--gray-500); font-size: 14px; margin-bottom: 8px; }
        .email-highlight { color: var(--primary-text); font-weight: 600; }

        .icon-wrapper { width: 64px; height: 64px; background: var(--primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .icon-wrapper svg { width: 32px; height: 32px; color: var(--primary); }

        .form-group { margin-bottom: 20px; margin-top: 24px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; color: var(--gray-700); margin-bottom: 6px; text-align: left; }
        .otp-input { width: 100%; padding: 16px; border: 2px solid var(--gray-200); border-radius: 12px; font-size: 24px; font-weight: 700; font-family: monospace; text-align: center; letter-spacing: 12px; transition: border-color 0.2s; outline: none; }
        .otp-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(0,190,207,0.1); }

        .btn-submit { width: 100%; padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 600; background: var(--primary); color: var(--white); border: none; cursor: pointer; transition: background 0.2s; }
        .btn-submit:hover { background: var(--primary-dark); }

        .resend-section { margin-top: 24px; font-size: 13px; color: var(--gray-500); }
        .resend-btn { background: none; border: none; color: var(--primary-text); font-weight: 600; cursor: pointer; font-size: 13px; font-family: inherit; }
        .resend-btn:hover { text-decoration: underline; }
        .resend-btn:disabled { color: var(--gray-400); cursor: not-allowed; text-decoration: none; }

        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; text-align: left; }
        .alert-error { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-info { background: var(--primary-light); color: var(--primary-text); border: 1px solid #b2ebf2; }

        .error-text { font-size: 12px; color: var(--danger); margin-top: 4px; text-align: left; }

        .footer { background: var(--gray-100); padding: 24px 0; border-top: 1px solid var(--gray-200); text-align: center; font-size: 13px; color: var(--gray-400); }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/" class="navbar-logo"><img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni"></a>
        </div>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
            </div>
            <h1>Verifikasi Email</h1>
            <p class="subtitle">Kode verifikasi telah dikirim ke</p>
            <p class="email-highlight">{{ $email ?? '' }}</p>

            @if(session('error'))
                <div class="alert alert-error" style="margin-top:16px">{{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success" style="margin-top:16px">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="alert alert-info" style="margin-top:16px">{{ session('info') }}</div>
            @endif

            <form method="POST" action="/verify-email">
                @csrf
                <div class="form-group">
                    <label for="code">Kode Verifikasi (6 digit)</label>
                    <input type="text" id="code" name="code" class="otp-input" maxlength="6" placeholder="000000" required autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]{6}">
                    @error('code') <div class="error-text">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn-submit">Verifikasi</button>
            </form>

            <div class="resend-section">
                Tidak menerima kode?
                <form method="POST" action="/resend-code" style="display:inline">
                    @csrf
                    <button type="submit" class="resend-btn" id="resendBtn">Kirim Ulang</button>
                </form>
                <span id="countdown" style="display:none"></span>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">Copyright &copy; {{ date('Y') }} EduGaeni. All rights reserved.</div>
    </footer>

    <script>
        // Countdown for resend button (60 seconds)
        var resendBtn = document.getElementById('resendBtn');
        var countdown = document.getElementById('countdown');
        var timer = 60;
        var stored = sessionStorage.getItem('resendTimer');
        if (stored) {
            var elapsed = Math.floor((Date.now() - parseInt(stored)) / 1000);
            if (elapsed < 60) {
                timer = 60 - elapsed;
                startCountdown();
            }
        }

        resendBtn.addEventListener('click', function() {
            sessionStorage.setItem('resendTimer', Date.now().toString());
        });

        function startCountdown() {
            resendBtn.disabled = true;
            resendBtn.style.display = 'none';
            countdown.style.display = 'inline';
            var interval = setInterval(function() {
                countdown.textContent = '(' + timer + ' detik)';
                timer--;
                if (timer < 0) {
                    clearInterval(interval);
                    resendBtn.disabled = false;
                    resendBtn.style.display = 'inline';
                    countdown.style.display = 'none';
                    sessionStorage.removeItem('resendTimer');
                }
            }, 1000);
        }
    </script>
@include('partials.cookie-consent')
</body>
</html>
