<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLogoutInactive
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $timeout = 5 * 60; // 5 minutes idle
            $last = (int) $request->session()->get('last_activity_at', 0);
            $now = time();

            if ($last > 0 && ($now - $last) > $timeout) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Session expired.'], 401);
                }

                return redirect()->route('login')->withErrors([
                    'email' => '?? ???? ? ????? ??? ??????? ??????? ?????? ???? ????. ????? ?????? ???? ????.',
                ]);
            }

            $request->session()->put('last_activity_at', $now);
        }

        return $next($request);
    }
}
