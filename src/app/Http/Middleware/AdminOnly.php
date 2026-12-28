<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
  public function handle(Request $request, Closure $next)
  {
    abort_unless($request->user()?->role === 'ADMIN', 403, 'Halaman ini hanya untuk Admin.');

    return $next($request);
  }
}
