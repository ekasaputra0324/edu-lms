<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - EduGaeni Admin</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('focus/images/favicon.png') }}">
    <link href="{{ asset('focus/css/style.css') }}" rel="stylesheet">
    <style>
        body { background: #f2f2f2; margin: 0; }
        .login-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .login-card { max-width: 1100px; width: 100%; border-radius: 12px; box-shadow: 0 4px 25px rgba(0,0,0,0.1); overflow: hidden; display: flex !important; flex-direction: row !important; }
        .login-form { flex: 0 0 380px; padding: 2.5rem 2rem; display: flex; flex-direction: column; justify-content: center; background: #fff; }
        .login-image { flex: 1; background: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=80') center center / cover no-repeat; min-height: 500px; position: relative; border-radius: 0 12px 12px 0; }
        .login-image-overlay { position: absolute; inset: 0; background: linear-gradient(135deg, rgba(0,190,207,0.7) 0%, rgba(0,80,90,0.75) 100%); display: flex; align-items: flex-end; justify-content: flex-start; padding: 2.5rem; border-radius: 0 12px 12px 0; }
        .login-image-text h3 { color: #fff; font-weight: 700; font-size: 1.5rem; margin-bottom: 0.5rem; text-shadow: 0 2px 8px rgba(0,0,0,0.3); }
        .login-image-text p { color: rgba(255,255,255,0.9); font-size: 14px; line-height: 1.6; max-width: 320px; text-shadow: 0 1px 4px rgba(0,0,0,0.2); }
        .btn-login { background-color: #00BECF !important; border-color: #00BECF !important; color: #fff !important; font-size: 15px; padding: 0.6rem 1rem; border-radius: 8px; font-weight: 600; }
        .btn-login:hover { background-color: #00a8b8 !important; border-color: #00a8b8 !important; }
        .form-control { font-size: 14px; padding: 0.6rem 0.75rem; height: auto; border-radius: 8px; }
        .form-control:focus { border-color: #00BECF; box-shadow: 0 0 0 0.2rem rgba(0,190,207,.25); }
        .login-label { font-size: 14px; font-weight: 600; margin-bottom: 0.4rem; color: #333; }
        @media (max-width: 767px) {
            .login-card { flex-direction: column-reverse !important; }
            .login-form { flex: 1 1 auto; padding: 2rem 1.5rem; }
            .login-image { min-height: 200px; border-radius: 12px 12px 0 0 !important; }
            .login-image-overlay { border-radius: 12px 12px 0 0 !important; padding: 1.5rem; }
            .login-image-text h3 { font-size: 1.1rem; }
        }
    </style>
    @if(env('RECAPTCHA_SITE_KEY'))
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card card mb-0">
            {{-- Left side: Login form --}}
            <div class="login-form">
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo-app.png') }}" alt="EduGaeni" style="max-height:55px;">
                </div>
                <h5 class="text-center mb-1" style="color:#333; font-weight:700;">Selamat Datang!</h5>
                <p class="text-center text-muted mb-4" style="font-size:13px;">Masuk ke panel admin EduGaeni</p>

                @if(session('success'))
                    <div class="alert alert-success py-2 mb-3" style="font-size:13px;">
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-3" style="font-size:13px;">
                        @foreach($errors->all() as $error)<p class="mb-0">{{ $error }}</p>@endforeach
                    </div>
                @endif

                <form method="POST" action="/admin/login">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="login-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="form-control" placeholder="email@contoh.com">
                    </div>
                    <div class="form-group mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="login-label mb-0">Password</label>
                            <a href="{{ route('admin.forgot-password') }}" style="font-size:12px; color:#00BECF;">Lupa password?</a>
                        </div>
                        <input type="password" name="password" required class="form-control mt-1" placeholder="Masukkan password">
                    </div>
                    @if(env('RECAPTCHA_SITE_KEY'))
                    <div class="form-group mb-3">
                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
                    </div>
                    @endif
                    <button type="submit" class="btn btn-login btn-block mt-3" id="loginBtn">Login</button>
                </form>
            </div>

            {{-- Right side: Photo background --}}
            <div class="login-image">
                <div class="login-image-overlay">
                    <div class="login-image-text">
                        <h3>EduGaeni Admin</h3>
                        <p>Kelola kursus, siswa, dan transaksi dengan mudah melalui panel admin.</p>
                    </div>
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
        setTimeout(function() { btn.disabled = false; btn.innerHTML = 'Login'; }, 15000);
    });
    </script>
</body>
</html>
