<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for KhaoThi (Examination) role
 *
 * Allows access for: emailkhaothi, emailadmin
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractKhaoThiController extends Controller
{
    protected array $allowedRoles = ['emailkhaothi', 'emailadmin'];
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
    protected function isKhaoThi(): bool
    {
        return null !== session()->get('emailkhaothi');
    }

    protected function isAdmin(): bool
    {
        return null !== session()->get('emailadmin');
    }
}
