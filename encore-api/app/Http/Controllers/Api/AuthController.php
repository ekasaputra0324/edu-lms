<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Google\Auth\AccessToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6|confirmed',
                'number_phone' => 'nullable|string|max:20',
                'address' => 'nullable|string',
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 'siswa',
                'number_phone' => $request->number_phone,
                'address' => $request->address,
            ]);

            // Send email verification code (don't fail registration if mail fails)
            try {
                $this->sendVerificationEmail($user);
            } catch (\Exception $e) {
                \Log::warning('Failed to send verification email: ' . $e->getMessage());
            }

            return $this->successResponse([
                'email' => $user->email,
                'needs_verification' => true,
            ], 'Registrasi berhasil. Silakan verifikasi email Anda.', 201);
        });
    }

    public function login(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $credentials = $request->only('email', 'password');
            $credentials['role'] = 'siswa';

            if (!$token = JWTAuth::attempt($credentials)) {
                return $this->errorResponse('Email atau password salah', null, 401);
            }

            $user = JWTAuth::user();

            // Check if user is suspended
            if ($user->is_suspended) {
                try { JWTAuth::setToken($token)->invalidate(); } catch (\Exception $e) {}
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda telah di-suspend. Hubungi admin untuk informasi lebih lanjut.',
                    'data' => ['is_suspended' => true],
                ], 403);
            }

            // Check email verification
            if (!$user->email_verified_at) {
                try { JWTAuth::setToken($token)->invalidate(); } catch (\Exception $e) {}
                try {
                    $this->sendVerificationEmail($user);
                } catch (\Exception $e) {
                    \Log::warning('Failed to send verification email on login: ' . $e->getMessage());
                }
                return response()->json([
                    'success' => false,
                    'message' => 'Email belum diverifikasi. Kode verifikasi telah dikirim ulang.',
                    'data' => [
                        'email' => $user->email,
                        'needs_verification' => true,
                    ],
                ], 403);
            }

            return $this->successResponse([
                'user' => $user,
                'token' => $token,
                'token_type' => 'bearer',
            ], 'Login berhasil');
        });
    }

    public function logout(): JsonResponse
    {
        return $this->handleTryCatch(function () {
            JWTAuth::invalidate(JWTAuth::getToken());
            return $this->successResponse(null, 'Logout berhasil');
        });
    }

    public function googleAuth(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'id_token' => 'required|string',
            ]);

            $tokenVerifier = new AccessToken();
            $payload = $tokenVerifier->verify($request->id_token, [
                'certsLocation' => AccessToken::FEDERATED_SIGNON_CERT_URL,
                'audience' => config('services.google.client_id'),
            ]);

            if (!$payload) {
                return $this->errorResponse('Token Google tidak valid', null, 401);
            }

            $googleId = $payload['sub'];
            $email = $payload['email'] ?? null;
            $name = $payload['name'] ?? ($email ? explode('@', $email)[0] : 'User');

            if (!$email) {
                return $this->errorResponse('Email tidak tersedia dari akun Google', null, 400);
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

            // Check if user is suspended
            if ($user->is_suspended) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda telah di-suspend. Hubungi admin untuk informasi lebih lanjut.',
                    'data' => ['is_suspended' => true],
                ], 403);
            }

            $token = JWTAuth::fromUser($user);

            return $this->successResponse([
                'user' => $user,
                'token' => $token,
                'token_type' => 'bearer',
            ], 'Login berhasil');
        });
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate(['email' => 'required|email|exists:users,email']);

            $user = User::where('email', $request->email)->first();

            // Generate 6-digit OTP code
            $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Store hashed code in password_reset_tokens
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
            DB::table('password_reset_tokens')->insert([
                'email' => $user->email,
                'token' => Hash::make($code),
                'created_at' => now(),
            ]);

            // Send OTP email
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
                        '<p style="font-size:13px;color:#666;">Jika Anda tidak meminta reset password, abaikan email ini.</p>' .
                        '<hr style="border:none;border-top:1px solid #eee;margin:20px 0;">' .
                        '<p style="font-size:12px;color:#999;">EduGaeni App</p>' .
                        '</div>'
                    );
            });

            return $this->successResponse(null, 'Kode reset password telah dikirim ke email');
        });
    }

    public function verifyResetCode(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'code' => 'required|string|size:6',
            ]);

            $record = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if (!$record) {
                return $this->errorResponse('Kode tidak valid atau sudah expired', null, 400);
            }

            if (!Hash::check($request->code, $record->token)) {
                return $this->errorResponse('Kode verifikasi salah', null, 400);
            }

            // Check expiry (15 minutes)
            if (now()->diffInMinutes($record->created_at) > 15) {
                DB::table('password_reset_tokens')->where('email', $request->email)->delete();
                return $this->errorResponse('Kode sudah expired. Silakan request ulang.', null, 400);
            }

            return $this->successResponse(null, 'Kode valid');
        });
    }

    public function resetPassword(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'code' => 'required|string|size:6',
                'password' => 'required|string|min:6|confirmed',
            ]);

            $record = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->first();

            if (!$record) {
                return $this->errorResponse('Kode tidak valid atau sudah expired', null, 400);
            }

            if (!Hash::check($request->code, $record->token)) {
                return $this->errorResponse('Kode verifikasi salah', null, 400);
            }

            if (now()->diffInMinutes($record->created_at) > 15) {
                DB::table('password_reset_tokens')->where('email', $request->email)->delete();
                return $this->errorResponse('Kode sudah expired. Silakan request ulang.', null, 400);
            }

            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return $this->errorResponse('User tidak ditemukan', null, 404);
            }

            $user->password = $request->password;
            $user->save();

            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return $this->successResponse(null, 'Password berhasil direset');
        });
    }

    public function verifyEmail(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
                'code' => 'required|string|size:6',
            ]);

            $record = DB::table('email_verification_codes')
                ->where('email', $request->email)
                ->first();

            if (!$record) {
                return $this->errorResponse('Kode tidak valid atau sudah expired', null, 400);
            }

            if (!Hash::check($request->code, $record->code)) {
                return $this->errorResponse('Kode verifikasi salah', null, 400);
            }

            if (now()->diffInMinutes($record->created_at) > 15) {
                DB::table('email_verification_codes')->where('email', $request->email)->delete();
                return $this->errorResponse('Kode sudah expired. Silakan kirim ulang.', null, 400);
            }

            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return $this->errorResponse('User tidak ditemukan', null, 404);
            }

            $user->email_verified_at = now();
            $user->save();

            DB::table('email_verification_codes')->where('email', $request->email)->delete();

            // Check if user is suspended
            if ($user->is_suspended) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun Anda telah di-suspend. Hubungi admin untuk informasi lebih lanjut.',
                    'data' => ['is_suspended' => true],
                ], 403);
            }

            $token = JWTAuth::fromUser($user);

            return $this->successResponse([
                'user' => $user,
                'token' => $token,
                'token_type' => 'bearer',
            ], 'Email berhasil diverifikasi');
        });
    }

    public function resendVerificationCode(Request $request): JsonResponse
    {
        return $this->handleTryCatch(function () use ($request) {
            $request->validate([
                'email' => 'required|email',
            ]);

            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return $this->errorResponse('Email tidak ditemukan', null, 404);
            }

            if ($user->email_verified_at) {
                return $this->errorResponse('Email sudah diverifikasi', null, 400);
            }

            // Rate limit: check if last code was sent less than 60 seconds ago
            $lastCode = DB::table('email_verification_codes')
                ->where('email', $request->email)
                ->first();

            if ($lastCode && now()->diffInSeconds($lastCode->created_at) < 60) {
                return $this->errorResponse('Mohon tunggu sebelum mengirim ulang kode', null, 429);
            }

            $this->sendVerificationEmail($user);

            return $this->successResponse(null, 'Kode verifikasi telah dikirim ulang');
        });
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
