<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackLastActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $cacheKey = 'user_active_' . $user->id;

            if (!Cache::has($cacheKey)) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['last_active_at' => now()]);

                Cache::put($cacheKey, true, 60); // throttle: 1 minute
            }
        }

        return $next($request);
    }
}
