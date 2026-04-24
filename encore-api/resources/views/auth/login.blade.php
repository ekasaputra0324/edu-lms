<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Encore Creative Center</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595">
    <link rel="shortcut icon" type="image/png" href="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595">
    <link rel="apple-touch-icon" href="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- AdminLTE Theme style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <style>
        .login-page {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-box {
            width: 400px;
        }
        
        .login-card-body {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            border: 1px solid #e9ecef;
        }
        
        .login-logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .login-logo a {
            color: #343a40;
            font-size: 1.8rem;
            font-weight: 700;
            text-decoration: none;
        }
        
        .login-logo p {
            color: #6c757d;
            font-size: 1rem;
            margin-top: 0.5rem;
        }
        
        .input-group-text {
            background: #007bff;
            color: white;
            border: 1px solid #007bff;
            border-right: none;
        }
        
        .form-control {
            border: 1px solid #ced4da;
            border-left: none;
            padding: 0.75rem;
            font-size: 1rem;
        }
        
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            border-left: 1px solid #dc3545;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .input-group.has-error .input-group-text {
            background: #dc3545;
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            margin-top: 0.25rem;
            font-size: 0.875rem;
        }
        
        .btn-primary {
            background: #007bff;
            border: 1px solid #007bff;
            padding: 0.75rem;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #0056b3;
            border-color: #0056b3;
        }
        
        .alert {
            border-radius: 5px;
        }
        
        .welcome-text {
            color: #6c757d;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .input-group {
            margin-bottom: 1rem;
        }
        
        .brand-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 6px;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="hold-transition login-page">
    <div class="login-box">
        <!-- Login logo and title -->
        <div class="login-logo">
            <img src="https://www.encorecreativecenter.com/uploads/1/2/1/7/121731220/published/encore-creative-center-logo.png?1663636595" 
                 alt="Encore Creative Center" 
                 class="brand-logo">
            <h3 class="mb-0">Encore Creative Center</h3>
            <p>Instructor & Admin Panel</p>
        </div>

        <!-- Login card -->
        <div class="card">
            <div class="card-body login-card-body">
                <p class="welcome-text">
                    Sign in to your account
                </p>

                @if (session('login_error') || session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <strong>Login Failed!</strong> {{ session('login_error') ?? session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Error:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                    @csrf

                    <!-- Hidden FCM Token Input -->
                    <input type="hidden" name="fcm_token" id="fcmTokenInput" value="">

                    <!-- Email Input -->
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Email Address"
                               name="email"
                               value="{{ old('email', $old_email ?? '') }}"
                               required
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <div class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </div>
                        </div>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Password"
                               name="password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Login Button -->
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">
                                Sign In
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Forgot Password Link -->
                <p class="mt-3 mb-1 text-center">
                    <a href="{{ route('instructor.password.request') }}">
                        <i class="fas fa-key mr-1"></i>Forgot your password?
                    </a>
                </p>

                <div class="login-footer">
                    <small>&copy; 2024 Encore Creative Center</small>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <!-- Firebase SDK (v9 Compat) -->
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.23.0/firebase-messaging-compat.js"></script>

    <!-- Load Firebase Config -->
    <script src="{{ asset('js/firebase.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Add loading state to submit button
            $('form').on('submit', function() {
                const submitBtn = $(this).find('button[type="submit"]');
                const originalText = submitBtn.html();

                submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Signing In...').prop('disabled', true);

                // Re-enable button after 10 seconds if form hasn't submitted (fallback)
                setTimeout(function() {
                    submitBtn.html(originalText).prop('disabled', false);
                }, 10000);
            });

            // Add focus effects to inputs
            $('.form-control').on('focus', function() {
                $(this).parent().find('.input-group-text').addClass('shadow-sm');
            }).on('blur', function() {
                $(this).parent().find('.input-group-text').removeClass('shadow-sm');
            });

            // Auto-hide success alerts after 5 seconds (keep error alerts visible)
            $('.alert-success').delay(5000).fadeOut();

            // Add error state to input groups with errors
            $('.form-control.is-invalid').each(function() {
                $(this).closest('.input-group').addClass('has-error');
            });

            // Request FCM token and store in hidden input
            if (typeof requestPermission === 'function') {
                requestPermission().then(token => {
                    if (token) {
                        console.log('FCM Token obtained:', token);
                        // Store token in hidden input to send with login form
                        $('#fcmTokenInput').val(token);
                        console.log('FCM Token stored in form input');
                    } else {
                        console.log('No FCM token obtained');
                    }
                }).catch(error => {
                    console.error('Error requesting FCM permission:', error);
                });
            }

        });
    </script>
</body>
</html>
