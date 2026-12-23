<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthenticatedPortal
{
  public function handle(Request $request, Closure $next)
  {
    if (!$request->user()) {
      if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json(['message' => 'Silakan masuk terlebih dahulu.'], 401);
      }

      return redirect()->guest(route('login'));
    }

    $response = $next($request);
    $response->headers->set('Cache-Control', 'private, no-store');

    return $response;
  }
}
