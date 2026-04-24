<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Google\Auth\AccessToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class StudentAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isSiswa()) {
            return redirect('/user/overview');
        }
        return view('user.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()->withInput()->with('error', 'Email atau password salah.');
        }

        $user = Auth::user();

        // Must be siswa
        if (!$user->isSiswa()) {
            Auth::logout();
            return back()->withInput()->with('error', 'Akses khusus siswa.');
        }

        // Check suspended
        if ($user->is_suspended) {
            Auth::logout();
            return back()->with('error', 'Akun Anda telah disuspend. Hubungi admin untuk informasi lebih lanjut.');
        }

        $request->session()->regenerate();

        // Check email verification
        if (!$user->email_verified_at) {
            try {
                $this->sendVerificationEmail($user);
            } catch (\Exception $e) {
                \Log::warning('Failed to send verification email on login: ' . $e->getMessage());
            }
            return redirect('/verify-email')->with('info', 'Email belum diverifikasi. Kode verifikasi telah dikirim.');
        }

        return redirect()->intended('/user/overview');
    }

    public function showRegister()
    {
        if (Auth::check() && Auth::user()->isSiswa()) {
            return redirect('/user/overview');
        }
        return view('user.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'number_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'occupation' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date|before:today',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => 'siswa',
            'number_phone' => $request->number_phone,
            'address' => $request->address,
            'occupation' => $request->occupation,
            'birth_date' => $request->birth_date,
        ]);

        // Login the user
        Auth::login($user);

        // Send verification email
        try {
            $this->sendVerificationEmail($user);
        } catch (\Exception $e) {
            \Log::warning('Failed to send verification email: ' . $e->getMessage());
        }

        return redirect('/verify-email')->with('success', 'Registrasi berhasil! Silakan verifikasi email Anda.');
    }

    public function showVerifyEmail()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }
        if (Auth::user()->email_verified_at) {
            return redirect('/user/overview');
        }
        return view('user.auth.verify-email', ['email' => Auth::user()->email]);
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        $record = DB::table('email_verification_codes')
            ->where('email', $user->email)
            ->first();

        if (!$record) {
            return back()->with('error', 'Kode tidak valid atau sudah expired.');
        }

        if (!Hash::check($request->code, $record->code)) {
            return back()->with('error', 'Kode verifikasi salah.');
        }

        if (now()->diffInMinutes($record->created_at) > 15) {
            DB::table('email_verification_codes')->where('email', $user->email)->delete();
            return back()->with('error', 'Kode sudah expired. Silakan kirim ulang.');
        }

        $user->email_verified_at = now();
        $user->save();

        DB::table('email_verification_codes')->where('email', $user->email)->delete();

        return redirect('/user/overview')->with('success', 'Email berhasil diverifikasi!');
    }

    public function resendCode(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect('/login');
        }

        if ($user->email_verified_at) {
            return redirect('/user/overview');
        }

        // Rate limit: 60 seconds
        $lastCode = DB::table('email_verification_codes')
            ->where('email', $user->email)
            ->first();

        if ($lastCode && now()->diffInSeconds($lastCode->created_at) < 60) {
            return back()->with('error', 'Mohon tunggu sebelum mengirim ulang kode.');
        }

        try {
            $this->sendVerificationEmail($user);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim kode. Silakan coba lagi.');
        }

        return back()->with('success', 'Kode verifikasi telah dikirim ulang.');
    }

    public function showForgotPassword()
    {
        return view('user.auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->where('role', 'siswa')->first();

        if (!$user) {
            return back()->withInput()->with('error', 'Email tidak ditemukan.');
        }

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        DB::table('password_reset_tokens')->insert([
            'email' => $user->email,
            'token' => Hash::make($code),
            'created_at' => now(),
        ]);

        Mail::send([], [], function ($message) use ($user, $code) {
            $message->to($user->email)
                ->subject('Kode Reset Password - EduGaeni')
                ->html(
                    '<div style="font-family:Arial,sans-serif;max-width:500px;margin:0 auto;padding:20px;">' .
                    '<h2 style="color:#00BECF;">EduGaeni</h2>' .
                    '<p>Halo <strong>' . e($user->name) . '</strong>,</p>' .
                    '<p>Berikut adalah kode verifikasi untuk mereset password Anda:</p>' .
                    '<div style="text-align:center;margin:24px 0;">' .
                        '<span style="font-size:32px;font-weight:700;letter-spacing:8px;background:#f5f5f5;padding:16px 32px;border-radius:8px;display:inline-block;">' . $code . '</span>' .
                    '</div>' .
                    '<p style="font-size:13px;color:#666;">Kode ini berlaku selama <strong>15 menit</strong>. Jangan berikan kode ini kepada siapapun.</p>' .
                    '<hr style="border:none;border-top:1px solid #eee;margin:20px 0;">' .
                    '<p style="font-size:12px;color:#999;">EduGaeni App</p>' .
                    '</div>'
                );
        });

        return redirect('/reset-password')->with('success', 'Kode reset password telah dikirim ke email.')->with('reset_email', $user->email);
    }

    public function showResetPassword()
    {
        return view('user.auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->withInput()->with('error', 'Kode tidak valid atau sudah expired.');
        }

        if (!Hash::check($request->code, $record->token)) {
            return back()->withInput()->with('error', 'Kode verifikasi salah.');
        }

        if (now()->diffInMinutes($record->created_at) > 15) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withInput()->with('error', 'Kode sudah expired. Silakan request ulang.');
        }

        $user = User::where('email', $request->email)->where('role', 'siswa')->first();
        if (!$user) {
            return back()->withInput()->with('error', 'User tidak ditemukan.');
        }

        $user->password = $request->password;
        $user->save();

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect('/login')->with('success', 'Password berhasil direset. Silakan login.');
    }

    public function googleAuth(Request $request)
    {
        $request->validate([
            'credential' => 'required|string',
        ]);

        try {
            $tokenVerifier = new AccessToken();
            $payload = $tokenVerifier->verify($request->credential, [
                'certsLocation' => AccessToken::FEDERATED_SIGNON_CERT_URL,
                'audience' => config('services.google.client_id'),
            ]);

            if (!$payload) {
                return back()->with('error', 'Token Google tidak valid.');
            }

            $googleId = $payload['sub'];
            $email = $payload['email'] ?? null;
            $name = $payload['name'] ?? ($email ? explode('@', $email)[0] : 'User');

            if (!$email) {
                return back()->with('error', 'Email tidak tersedia dari akun Google.');
            }

            // Find user by google_id or email
            $user = User::where('google_id', $googleId)->first()
                ?? User::where('email', $email)->first();

            if ($user) {
                $updateData = [];
                if (!$user->google_id) {
                    $updateData['google_id'] = $googleId;
                }
                if (!$user->email_verified_at) {
                    $updateData['email_verified_at'] = now();
                }
                if (!empty($updateData)) {
                    $user->update($updateData);
                }

                // Check role
                if (!$user->isSiswa()) {
                    return back()->with('error', 'Akses khusus siswa.');
                }

                if ($user->is_suspended) {
                    return back()->with('error', 'Akun Anda telah disuspend.');
                }
            } else {
                // Create new user
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'password' => null,
                    'role' => 'siswa',
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended('/user/overview');
        } catch (\Exception $e) {
            \Log::error('Google Auth Web Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal login dengan Google. Silakan coba lagi.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    private function sendVerificationEmail(User $user): void
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('email_verification_codes')->where('email', $user->email)->delete();
        DB::table('email_verification_codes')->insert([
            'email' => $user->email,
            'code' => Hash::make($code),
            'created_at' => now(),
        ]);

        Mail::send([], [], function ($message) use ($user, $code) {
            $message->to($user->email)
                ->subject('Verifikasi Email - EduGaeni')
                ->html(
                    '<div style="font-family:Arial,sans-serif;max-width:500px;margin:0 auto;padding:20px;">' .
                    '<h2 style="color:#00BECF;">EduGaeni</h2>' .
                    '<p>Halo <strong>' . e($user->name) . '</strong>,</p>' .
                    '<p>Terima kasih telah mendaftar! Berikut adalah kode verifikasi email Anda:</p>' .
                    '<div style="text-align:center;margin:24px 0;">' .
                        '<span style="font-size:32px;font-weight:700;letter-spacing:8px;background:#f5f5f5;padding:16px 32px;border-radius:8px;display:inline-block;">' . $code . '</span>' .
                    '</div>' .
                    '<p style="font-size:13px;color:#666;">Kode ini berlaku selama <strong>15 menit</strong>. Jangan berikan kode ini kepada siapapun.</p>' .
                    '<hr style="border:none;border-top:1px solid #eee;margin:20px 0;">' .
                    '<p style="font-size:12px;color:#999;">EduGaeni App</p>' .
                    '</div>'
                );
        });
    }
}
