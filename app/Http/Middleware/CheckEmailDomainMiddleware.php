<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEmailDomainMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $allowedDomains = ['gmail.com', 'yahoo.com', 'outlook.com', 'admin.com', 'user.com'];
            $email = auth()->user()->email;
            $domain = substr(strrchr($email, "@"), 1);

            if (!in_array($domain, $allowedDomains)) {
                abort(403, 'Email domain tidak diizinkan. Gunakan Gmail, Yahoo, atau Outlook.');
            }
        }

        return $next($request);
    }
}
