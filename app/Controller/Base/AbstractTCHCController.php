<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for TCHC (Administrative Organization) role
 *
 * Allows access for: emailtchc, email
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractTCHCController extends Controller
{
    protected array $allowedRoles = ['emailtchc', 'email'];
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
     * Get current user email from session
     */
    protected function getUserEmail(): ?string
    {
        return session()->get('email');
    }

    /**
     * Check if user is TCHC
     */
    protected function isTCHC(): bool
    {
        return null !== session()->get('emailtchc');
    }
}
