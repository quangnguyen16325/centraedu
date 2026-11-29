<?php

namespace App\Http\Middleware;

use App\Entity\AppUser;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class EnsureCenterStudentActivation
{
    /**
     * Ensure temporary center student accounts finish activation first.
     *
     * @param mixed $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $tokenStr = $request->bearerToken();

        if (!session('is_center_sv') && $tokenStr) {
            $accessToken = $this->findAccessToken($tokenStr);

            if ($accessToken && !$this->isAccessTokenExpired($accessToken) && $accessToken->tokenable instanceof AppUser) {
                $user = $accessToken->tokenable;

                $student = DB::table('table_sinhvien')
                    ->where('masv', $user->masv)
                    ->where('is_center', 1)
                    ->whereNull('deleted_at')
                    ->first();

                if ($student && (!empty($student->is_activated) || !empty($student->temp_password_active))) {
                    $request->session()->regenerate();
                    session()->put('is_center_sv', true);
                    session()->put('masv', $student->masv);
                    session()->save();
                }
            }
        }

        return $this->resolveResponse($request, $next);
    }

    /**
     * Find personal access token instance by token string.
     *
     * @param string $tokenStr
     *
     * @return PersonalAccessToken|null
     */
    protected function findAccessToken(string $tokenStr): ?PersonalAccessToken
    {
        return PersonalAccessToken::findToken($tokenStr);
    }

    /**
     * Determine whether a Sanctum token has expired.
     *
     * @param PersonalAccessToken $accessToken
     *
     * @return bool
     */
    private function isAccessTokenExpired(PersonalAccessToken $accessToken): bool
    {
        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            return true;
        }

        $expirationMinutes = config('sanctum.expiration');

        if ($expirationMinutes && $accessToken->created_at) {
            return $accessToken->created_at->copy()->addMinutes((int)$expirationMinutes)->isPast();
        }

        return false;
    }

    /**
     * Resolve the request response with activation checks.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    private function resolveResponse(Request $request, Closure $next)
    {
        if (!session('is_center_sv') || !session('masv')) {
            return $next($request);
        }

        $path = trim($request->path(), '/');

        if ($this->isAllowedPath($path)) {
            return $next($request);
        }

        $student = DB::table('table_sinhvien')
            ->where('masv', session('masv'))
            ->first();

        if (
            !$student
            || !empty($student->deleted_at)
            || 1 !== (int)($student->is_center ?? 0)
            || (empty($student->is_activated) && empty($student->temp_password_active))
        ) {
            session()->forget(['is_center_sv', 'masv', 'hodem_sv', 'ten_sv', 'email']);

            $centerBase = config('app.is_center') ? '' : '/center';

            return redirect($centerBase . '/dang-nhap')
                ->withErrors(['email' => 'Tài khoản không tồn tại hoặc đã bị vô hiệu hóa.']);
        }

        $hvBase = config('app.is_center')
            ? '/hoc-vien'
            : '/sv/center';

        if (
            1 === (int)($student->temp_password_active ?? 0)
            && empty($student->email_verified_at)
        ) {
            return redirect($hvBase . '/xac-thuc-otp');
        }

        if (1 === (int)($student->force_password_change ?? 0)) {
            return redirect($hvBase . '/doi-mat-khau-bat-buoc');
        }

        return $next($request);
    }

    /**
     * Determine whether current route can bypass activation checks.
     *
     * @param string $path
     *
     * @return bool
     */
    private function isAllowedPath(string $path): bool
    {
        return in_array(
            $path,
            [
                'hoc-vien/xac-thuc-otp',
                'hoc-vien/doi-mat-khau-bat-buoc',
                'hoc-vien/dang-xuat',
                'sv/center/xac-thuc-otp',
                'sv/center/doi-mat-khau-bat-buoc',
                'sv/center/dang-xuat',
            ],
            true
        );
    }
}
