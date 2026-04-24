<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Verifikasi 2FA - EduGaeni Admin</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('focus/images/favicon.png') }}">
    <link href="{{ asset('focus/css/style.css') }}" rel="stylesheet">
    <style>
        body { background: #f2f2f2; }
        .login-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .login-card { max-width: 1100px; width: 100%; border-radius: 12px; box-shadow: 0 4px 25px rgba(0,0,0,0.1); overflow: hidden; display: flex !important; flex-direction: row !important; }
        .login-image { flex: 1; background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=80') center center / cover no-repeat; min-height: 500px; position: relative; }
        .login-image-overlay { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,190,207,0.7) 0%, rgba(0,80,90,0.75) 100%); }
        .login-form { flex: 0 0 380px; padding: 2.5rem 2rem; display: flex; flex-direction: column; justify-content: center; background: #fff; }
        .btn-login { background-color: #00BECF !important; border-color: #00BECF !important; color: #fff !important; font-size: 15px; padding: 0.6rem 1rem; border-radius: 8px; }
        .btn-login:hover { background-color: #00a8b8 !important; border-color: #00a8b8 !important; }
        .form-control { font-size: 14px; padding: 0.6rem 0.75rem; height: auto; border-radius: 8px; }
        .form-control:focus { border-color: #00BECF; box-shadow: 0 0 0 0.2rem rgba(0,190,207,.25); }
        .login-label { font-size: 14px; font-weight: 600; margin-bottom: 0.4rem; color: #333; }
        .otp-input { font-size: 24px; letter-spacing: 8px; text-align: center; font-weight: 700; }
        .shield-icon { font-size: 48px; color: #00BECF; margin-bottom: 1rem; }
        @media (max-width: 767px) {
            .login-card { flex-direction: column !important; }
            .login-form { flex: 1 1 auto; padding: 2rem 1.5rem; }
            .login-image { min-height: 180px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card card mb-0">
            <div class="login-image">
                <div class="login-image-overlay"></div>
            </div>
            <div class="login-form">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni" style="max-height:50px;">
                </div>
                <div class="text-center mb-3">
                   
                    <h5 class="mb-1" style="color:#333; font-weight:700;">Verifikasi Two-Factor</h5>
                    <p class="text-muted" style="font-size:13px;">Masukkan 6 digit kode dari aplikasi Google Authenticator Anda</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                        @foreach($errors->all() as $error)<p class="mb-0">{{ $error }}</p>@endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.2fa.verify') }}">
                    @csrf
                    <div class="form-group mb-4">
                        <input type="text" name="code" class="form-control otp-input" maxlength="6" placeholder="000000" autofocus autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]*" required>
                    </div>
                    <button type="submit" class="btn btn-login btn-block" id="verifyBtn">Verifikasi</button>
                </form>

                <div class="text-center mt-3">
                    <a href="/admin/login" style="font-size:13px; color:#999;">&#8592; Kembali ke halaman login</a>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('submit', function(e) {
        var btn = e.target.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) return;
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
        setTimeout(function() { btn.disabled = false; btn.innerHTML = 'Verifikasi'; }, 15000);
    });
    </script>
</body>
</html>
