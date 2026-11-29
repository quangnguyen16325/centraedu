<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for GVCN (Class Advisor) role
 *
 * Allows access for: emailgv, emailctsv, emailadmin
 * Redirects to /gv if not authenticated
 */
abstract class AbstractGVCNController extends Controller
{
    protected array $allowedRoles = ['emailgv', 'emailctsv', 'emailadmin'];
    protected string $redirectUrl = '/gv';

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
     * Get current user email from session
     */
    protected function getUserEmail(): ?string
    {
        return session()->get('email');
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
    protected function isGV(): bool
    {
        return null !== session()->get('emailgv');
    }

    protected function isCTSV(): bool
    {
        return null !== session()->get('emailctsv');
    }

    protected function isAdmin(): bool
    {
        return null !== session()->get('emailadmin');
    }
}
