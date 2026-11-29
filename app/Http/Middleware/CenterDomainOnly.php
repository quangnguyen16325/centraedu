<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Chặn route nếu không phải center domain.
 * Dùng cho routes/center_domain.php để tránh đụng với university routes.
 */
class CenterDomainOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (!config('app.is_center')) {
            abort(404);
        }

        return $next($request);
    }
}
