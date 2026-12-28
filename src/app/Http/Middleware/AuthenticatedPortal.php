<?php

namespace App\Http\Middleware;

use App\Support\Backup;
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

  /** Cadangan harian dibuat setelah halaman petugas selesai dikirim. */
  public function terminate(Request $request, $response): void
  {
    if (in_array($request->user()?->role, ['BAAK', 'HRD', 'ADMIN'], true)) {
      try {
        Backup::runIfDue();
      } catch (\Throwable $error) {
        report($error);
      }
    }
  }
}
