<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAgeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->age < 18) {
            abort(403, 'Akses Ditolak: Anda belum memenuhi syarat usia minimal 18 tahun untuk menggunakan NexBioData.');
        }

        return $next($request);
    }
}
