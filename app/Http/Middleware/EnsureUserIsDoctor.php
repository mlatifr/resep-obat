<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsDoctor
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->isDoctor()) {
            return $next($request);
        }

        abort(403, 'Only doctors can access this resource.');
    }
}
