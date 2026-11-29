<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for Tai Vu (Finance) role
 *
 * Allows access for: emailtv, emailadmin, emailctsv
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractTaiVuController extends Controller
{
    protected array $allowedRoles = ['emailtv', 'emailadmin', 'emailctsv'];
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

    /**
     * Check if user has any of the allowed roles
     */
    protected function hasAnyRole(): bool
    {
        foreach ($this->allowedRoles as $role) {
            if (null !== session()->get($role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get current user email from any allowed role
     */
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

    /**
     * Get current user role
     */
    protected function getCurrentRole(): ?string
    {
        foreach ($this->allowedRoles as $role) {
            if (null !== session()->get($role)) {
                return $role;
            }
        }

        return null;
    }

    /**
     * Check specific roles
     */
    protected function isTaiVu(): bool
    {
        return null !== session()->get('emailtv');
    }

    protected function isAdmin(): bool
    {
        return null !== session()->get('emailadmin');
    }

    protected function isCTSV(): bool
    {
        return null !== session()->get('emailctsv');
    }
}
