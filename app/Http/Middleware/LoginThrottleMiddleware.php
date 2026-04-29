<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginThrottleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && $request->routeIs('login')) {
            $email = $request->input('email');
            $user = \App\Models\User::where('email', $email)->first();
            $role = $user ? $user->role : 'user';

            // Admin: 3 fails. User: 5 fails.
            $maxAttempts = $role === 'admin' ? 3 : 5;
            $decaySeconds = 180; // 3 minutes lockout as requested

            $throttleKey = \Illuminate\Support\Str::transliterate(\Illuminate\Support\Str::lower($email).'|'.$request->ip());

            if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
                $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($throttleKey);
                
                return back()->withErrors([
                    'email' => "Terlalu banyak percobaan login. Silakan tunggu $seconds detik sebelum mencoba lagi."
                ])->onlyInput('email');
            }
        }

        return $next($request);
    }
}
