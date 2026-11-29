<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for Doan Thanh Nien (Youth Union) role
 *
 * Allows access for: emaildtn, emailadmin
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractDoanThanhNienController extends Controller
{
    protected array $allowedRoles = ['emaildtn', 'emailadmin'];
    protected string $redirectUrl = '/admincp';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!$this->hasAnyRole()) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['error' => 'Unauthenticated.'], 401);
                }

                return redirect()->to($this->redirectUrl);
            }

            return $next($request);
        });
    }

    protected function hasAnyRole(): bool
    {
        foreach ($this->allowedRoles as $role) {
            if (null !== session()->get($role)) {
                return true;
            }
        }

        return false;
    }

    protected function getUserEmail(): ?string
    {
        foreach ($this->allowedRoles as $role) {
            $email = session()->get($role);

            if (null !== $email) {
                return $email;
            }
        }

        return null;
    }
}
