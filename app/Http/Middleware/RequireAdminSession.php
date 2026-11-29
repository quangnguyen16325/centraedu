<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAdminSession
{
    /**
     * Ensure the current session holds at least one required admin/staff role key.
     *
     * @param Request $request
     * @param Closure $next
     * @param string ...$allowedKeys
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$allowedKeys): Response
    {
        $keys = empty($allowedKeys) ? ['emailadmin'] : $allowedKeys;

        foreach ($keys as $key) {
            $value = session()->get($key);

            if (is_string($value) && '' !== trim($value)) {
                return $next($request);
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        session()->put('url.intended_admin', $request->fullUrl());

        return redirect()->to('/admincp');
    }
}
