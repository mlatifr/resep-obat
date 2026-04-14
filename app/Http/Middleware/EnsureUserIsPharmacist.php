<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsPharmacist
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isPharmacist()) {
            return $next($request);
        }

        abort(403, 'Only pharmacists can access this resource.');
    }
}
