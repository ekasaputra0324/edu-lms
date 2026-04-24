<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        if (!$user->isSiswa()) {
            auth()->logout();
            return redirect('/login')->with('error', 'Akses khusus siswa.');
        }

        if ($user->is_suspended) {
            auth()->logout();
            return redirect('/login')->with('error', 'Akun Anda telah disuspend. Hubungi admin untuk informasi lebih lanjut.');
        }

        if (!$user->email_verified_at && !$request->is('verify-email*')) {
            return redirect('/verify-email');
        }

        return $next($request);
    }
}
