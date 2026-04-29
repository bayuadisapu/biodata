<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDeviceMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = $request->header('User-Agent');

        if (str_contains($userAgent, 'MSIE') || str_contains($userAgent, 'Trident')) {
            abort(403, 'Browser Anda sudah usang. Silakan gunakan Google Chrome atau Mozilla Firefox.');
        }

        return $next($request);
    }
}
