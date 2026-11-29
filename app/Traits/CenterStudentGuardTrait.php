<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

trait CenterStudentGuardTrait
{
    protected string $masv = '';
    protected string $hvBase = '';

    /**
     * Authenticate student and set $masv and $hvBase properties, or return redirect response on failure.
     *
     * @param string $fallback
     *
     * @return RedirectResponse|null
     */
    protected function guard(string $fallback = '/admincp'): ?RedirectResponse
    {
        if (!$this->isCenterStudent()) {
            return redirect(config('app.is_center') ? '/dang-nhap' : $fallback);
        }

        $this->masv = $this->getMasv();
        $this->hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        return null;
    }

    /**
     * Authenticate student for API responses and set $masv and $hvBase properties.
     *
     * @return JsonResponse|null
     */
    protected function guardApi(): ?JsonResponse
    {
        if (!$this->isCenterStudent()) {
            return response()->json(['ok' => false], 401);
        }

        $this->masv = $this->getMasv();
        $this->hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        return null;
    }

    /**
     * Check if center student is logged in.
     *
     * @return bool
     */
    protected function isCenterStudent(): bool
    {
        return (bool)session('is_center_sv');
    }

    /**
     * Get authenticated student code (masv).
     *
     * @return string
     */
    protected function getMasv(): string
    {
        return (string)session('masv');
    }
}
