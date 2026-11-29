<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireCenterTeacherSession
{
    /**
     * Ensure the current session belongs to an authenticated center teacher or admin staff member.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->routeIs('gv.center.classroom.join')
            && '1' === (string)$request->query('recording', '')
        ) {
            return $next($request);
        }

        if ($this->hasAuthorizedTeacherSession()) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('*/api/*')) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        $loginUrl = config('app.is_center') ? '/dang-nhap' : '/gv';

        return redirect()->to($loginUrl)->with('flash_error', 'Vui lòng đăng nhập giảng viên.');
    }

    /**
     * Check whether the current session holds a valid teacher or admin identity.
     *
     * @return bool
     */
    private function hasAuthorizedTeacherSession(): bool
    {
        if ((bool)session('is_center_gv')) {
            return true;
        }

        foreach (['emailgv', 'emailtrungtam', 'emailadmin'] as $key) {
            $value = session()->get($key);

            if (is_string($value) && '' !== trim($value)) {
                return true;
            }
        }

        return false;
    }
}
