<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for Khoa (Faculty/Department) role
 *
 * Allows access for: emailkhoa, emailadmin
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractKhoaController extends Controller
{
    protected array $allowedRoles = ['emailkhoa', 'emailadmin'];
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
    protected function isKhoa(): bool
    {
        return null !== session()->get('emailkhoa');
    }

    protected function isAdmin(): bool
    {
        return null !== session()->get('emailadmin');
    }
}
