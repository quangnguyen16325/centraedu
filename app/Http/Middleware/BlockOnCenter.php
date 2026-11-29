<?php

namespace App\Http\Middleware;

use Closure;

/**
 * Middleware to block university-only routes when accessed from a center domain.
 *
 * Usage in routes:
 *   Route::middleware('block.on.center')->group(function () { ... });
 */
class BlockOnCenter
{
    public function handle($request, Closure $next)
    {
        if (config('app.is_center')) {
            abort(404);
        }

        return $next($request);
    }
}
