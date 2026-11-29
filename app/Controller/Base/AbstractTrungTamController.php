<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for Trung Tam (Center) role
 *
 * Allows access for: emailtt, emailgv
 * Redirects to /gv if not authenticated
 */
abstract class AbstractTrungTamController extends Controller
{
    protected array $allowedRoles = ['emailtt', 'emailgv'];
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
        return session()->get('email');
    }
}
