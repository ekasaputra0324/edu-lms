<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isAdminPanel()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('admin.auth.login');
    }

    private function redirectByRole($user)
    {
        return match ($user->role) {
            'instructor' => redirect('/admin/instructor-dashboard'),
            'reviewer' => redirect('/admin/reviewer-dashboard'),
            default => redirect('/admin/dashboard'),
        };
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Validate reCAPTCHA if configured
        if (env('RECAPTCHA_SECRET_KEY')) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            if (!$recaptchaResponse) {
                return back()->withErrors(['captcha' => 'Silakan verifikasi bahwa Anda bukan robot.'])->withInput();
            }

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => env('RECAPTCHA_SECRET_KEY'),
                'response' => $recaptchaResponse,
                'remoteip' => $request->ip(),
            ]);

            if (!$response->json('success')) {
                return back()->withErrors(['captcha' => 'Verifikasi captcha gagal. Silakan coba lagi.'])->withInput();
            }
        }

        if (Auth::attempt($request->only('email', 'password'))) {
            if (!Auth::user()->isAdminPanel()) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akses ditolak. Hanya admin, instructor, atau reviewer yang bisa login.']);
            }

            $user = Auth::user();

            // If 2FA is enabled, redirect to verification
            if ($user->hasTwoFactor()) {
                $userId = $user->id;
                Auth::logout();
                $request->session()->put('2fa_user_id', $userId);
                return redirect()->route('admin.2fa.verify');
            }

            $request->session()->regenerate();

            activity('auth')
                ->causedBy(Auth::user())
                ->withProperties(['ip' => $request->ip(), 'user_agent' => $request->userAgent()])
                ->event('login')
                ->log(ucfirst($user->role) . ' logged in');

            return $this->redirectByRole($user);
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function show2FAVerify()
    {
        if (!session('2fa_user_id')) {
            return redirect('/admin/login');
        }
        return view('admin.auth.2fa-verify');
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $userId = session('2fa_user_id');
        if (!$userId) {
            return redirect('/admin/login');
        }

        $user = User::find($userId);
        if (!$user) {
            session()->forget('2fa_user_id');
            return redirect('/admin/login');
        }

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($user->two_factor_secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Kode 2FA tidak valid. Silakan coba lagi.']);
        }

        // Code valid - log the user in
        session()->forget('2fa_user_id');
        Auth::login($user);
        $request->session()->regenerate();

        activity('auth')
            ->causedBy($user)
            ->withProperties(['ip' => $request->ip(), 'user_agent' => $request->userAgent(), '2fa' => true])
            ->event('login')
            ->log(ucfirst($user->role) . ' logged in with 2FA');

        return $this->redirectByRole($user);
    }

    public function show2FASetup()
    {
        $user = Auth::user();
        $google2fa = new Google2FA();

        if ($user->hasTwoFactor()) {
            return view('admin.auth.2fa-setup', [
                'enabled' => true,
                'qrCodeUrl' => null,
                'secret' => null,
            ]);
        }

        // Generate new secret
        $secret = $google2fa->generateSecretKey();
        session()->put('2fa_secret', $secret);

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            'EduGaeni',
            $user->email,
            $secret
        );

        // Generate QR code as SVG using BaconQrCode
        $renderer = new \BaconQrCode\Renderer\Image\SvgImageBackEnd();
        $imageRenderer = new \BaconQrCode\Renderer\ImageRenderer(
            new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
            $renderer
        );
        $writer = new \BaconQrCode\Writer($imageRenderer);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);

        return view('admin.auth.2fa-setup', [
            'enabled' => false,
            'qrCodeSvg' => $qrCodeSvg,
            'secret' => $secret,
        ]);
    }

    public function enable2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $secret = session('2fa_secret');
        if (!$secret) {
            return back()->withErrors(['code' => 'Sesi expired. Silakan refresh halaman.']);
        }

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($secret, $request->code);

        if (!$valid) {
            return back()->withErrors(['code' => 'Kode tidak valid. Pastikan Anda memasukkan kode dari Google Authenticator.']);
        }

        $user = Auth::user();
        $user->two_factor_secret = $secret;
        $user->two_factor_confirmed_at = now();
        $user->save();

        session()->forget('2fa_secret');

        return redirect()->route('admin.2fa.setup')->with('success', 'Two-Factor Authentication berhasil diaktifkan!');
    }

    public function disable2FA(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        $user->two_factor_secret = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        return redirect()->route('admin.2fa.setup')->with('success', 'Two-Factor Authentication berhasil dinonaktifkan.');
    }

    public function showForgotPassword()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->whereIn('role', ['admin', 'instructor', 'reviewer'])->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.'])->withInput();
        }

        // Generate token
        $token = Str::random(64);

        // Delete existing tokens for this email
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        // Insert new token
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($token),
            'created_at' => now(),
        ]);

        // Send email
        $resetUrl = url('/admin/reset-password/' . $token . '?email=' . urlencode($user->email));

        Mail::send([], [], function ($message) use ($user, $resetUrl) {
            $message->to($user->email)
                ->subject('Reset Password - EduGaeni Admin')
                ->html(
                    '<div style="font-family:Arial,sans-serif;max-width:500px;margin:0 auto;padding:20px;">' .
                    '<h2 style="color:#00BECF;">EduGaeni Admin</h2>' .
                    '<p>Halo <strong>' . e($user->name) . '</strong>,</p>' .
                    '<p>Kami menerima permintaan untuk mereset password akun admin Anda.</p>' .
                    '<p><a href="' . $resetUrl . '" style="display:inline-block;padding:12px 24px;background:#00BECF;color:#fff;text-decoration:none;border-radius:6px;font-weight:600;">Reset Password</a></p>' .
                    '<p style="font-size:13px;color:#666;">Link ini berlaku selama 60 menit. Jika Anda tidak meminta reset password, abaikan email ini.</p>' .
                    '<hr style="border:none;border-top:1px solid #eee;margin:20px 0;">' .
                    '<p style="font-size:12px;color:#999;">EduGaeni Admin Panel</p>' .
                    '</div>'
                );
        });

        return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
    }

    public function showResetPassword(Request $request, $token)
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->withErrors(['email' => 'Token reset tidak valid atau sudah expired.']);
        }

        // Check token validity
        if (!Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Token reset tidak valid.']);
        }

        // Check expiry (60 minutes)
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Token reset sudah expired. Silakan request ulang.']);
        }

        // Update password
        $user = User::where('email', $request->email)->whereIn('role', ['admin', 'instructor', 'reviewer'])->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        $user->password = $request->password;
        $user->save();

        // Delete used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/admin/login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    public function logout(Request $request)
    {
        activity('auth')
            ->causedBy(Auth::user())
            ->event('logout')
            ->log('Admin logged out');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/admin/login');
    }
}
