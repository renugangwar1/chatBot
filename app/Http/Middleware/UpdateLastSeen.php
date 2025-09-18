<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class UpdateLastSeen
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $expiresAt = Carbon::now()->addMinutes(2); // user is "online" for 2 min inactivity
            Cache::put('user-is-online-' . Auth::id(), true, $expiresAt);

            Auth::user()->update(['last_seen' => Carbon::now()]);
        }

        return $next($request);
    }
}
