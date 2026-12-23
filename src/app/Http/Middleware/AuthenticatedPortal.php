<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticatedPortal
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user(), 401, 'Silakan masuk terlebih dahulu.');
        $response = $next($request);
        $response->headers->set('Cache-Control', 'private, no-store');
        return $response;
    }
}
