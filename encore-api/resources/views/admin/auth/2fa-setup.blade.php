@extends('admin.layouts.app')

@section('title', 'Setup Two-Factor Authentication')

@section('content')
<div class="row page-titles mx-0">
    <div class="col p-md-0">
        <h4><span>Setup Two-Factor Authentication</span></h4>
    </div>
</div>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card" style="border-radius:12px;">
                <div class="card-body p-4">
                    @if($enabled)
                        {{-- 2FA is currently ACTIVE --}}
                        <div class="text-center mb-4">
                           
                            <h5 class="mt-2" style="font-weight:700; color:#333;">Two-Factor Authentication Aktif</h5>
                            <p class="text-muted" style="font-size:13px;">Akun Anda dilindungi dengan verifikasi dua langkah.<br>Setiap login akan memerlukan kode dari Google Authenticator.</p>
                        </div>

                        <hr>

                        <h6 class="mb-3" style="font-weight:600; color:#333;">Nonaktifkan 2FA</h6>
                        <p class="text-muted" style="font-size:13px;">Untuk menonaktifkan 2FA, masukkan password Anda sebagai konfirmasi.</p>

                        <form method="POST" action="{{ route('admin.2fa.disable') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label class="font-weight-bold" style="font-size:14px;">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required style="border-radius:8px;">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-danger" style="border-radius:8px;" onclick="return confirm('Yakin ingin menonaktifkan Two-Factor Authentication?')">
                                Nonaktifkan 2FA
                            </button>
                        </form>
                    @else
                        {{-- 2FA setup --}}
                        <div class="text-center mb-4">
                          
                            <h5 class="mt-2" style="font-weight:700; color:#333;">Setup Two-Factor Authentication</h5>
                            <p class="text-muted" style="font-size:13px;">Scan QR code di bawah menggunakan aplikasi <strong>Google Authenticator</strong> di smartphone Anda.</p>
                        </div>

                        {{-- QR Code --}}
                        <div class="text-center mb-4 p-3" style="background:#f8f9fa; border-radius:12px;">
                            {!! $qrCodeSvg !!}
                        </div>

                        {{-- Manual secret key --}}
                        <div class="mb-4">
                            <p class="text-muted mb-1" style="font-size:12px;">Atau masukkan kode ini secara manual di aplikasi:</p>
                            <div class="p-2 text-center" style="background:#f8f9fa; border-radius:8px; font-family:monospace; font-size:16px; font-weight:700; letter-spacing:3px; color:#333; word-break:break-all;">
                                {{ $secret }}
                            </div>
                        </div>

                        <hr>

                        {{-- Verify & enable --}}
                        <h6 class="mb-2" style="font-weight:600; color:#333;">Verifikasi & Aktifkan</h6>
                        <p class="text-muted mb-3" style="font-size:13px;">Setelah scan QR code, masukkan 6 digit kode yang muncul di Google Authenticator untuk mengkonfirmasi setup.</p>

                        <form method="POST" action="{{ route('admin.2fa.enable') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <input type="text" name="code" class="form-control text-center" maxlength="6" placeholder="000000" autofocus autocomplete="one-time-code" inputmode="numeric" pattern="[0-9]*" required style="font-size:24px; letter-spacing:8px; font-weight:700; border-radius:8px;">
                                @error('code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-block" style="border-radius:8px; padding:0.6rem;">
                                Aktifkan Two-Factor Authentication
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
