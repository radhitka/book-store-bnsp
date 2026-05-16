<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restrict admin area to users with admin flag.
 */
class AdminMiddleware
{
  /**
   * Handle an incoming request.
   */
  public function handle(Request $request, Closure $next): Response
  {
    if (! $request->user() || ! $request->user()->is_admin) {
      abort(403, 'You are not allowed to access this page.');
    }

    return $next($request);
  }
}
