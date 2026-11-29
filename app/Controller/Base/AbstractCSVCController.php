<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for CSVC (Facilities) role
 *
 * Allows access for: emailcsvc, emailadmin
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractCSVCController extends Controller
{
    protected array $allowedRoles = ['emailcsvc', 'emailadmin'];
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
     * Check specific roles
     */
    protected function isCSVC(): bool
    {
        return null !== session()->get('emailcsvc');
    }

    protected function isAdmin(): bool
    {
        return null !== session()->get('emailadmin');
    }
}
