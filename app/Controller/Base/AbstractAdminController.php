<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for Admin role
 *
 * Automatically checks for 'emailadmin' session
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractAdminController extends Controller
{
    protected string $sessionKey = 'emailadmin';
    protected string $redirectUrl = '/admincp';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (null === session()->get($this->sessionKey)) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['error' => 'Unauthenticated.'], 401);
                }

                // Store intended URL so user is redirected back after login
                session()->put('url.intended_admin', $request->fullUrl());

                return redirect()->to($this->redirectUrl);
            }

            return $next($request);
        });
    }

    /**
     * Get current admin email from session
     */
    protected function getAdminEmail(): ?string
    {
        return session()->get($this->sessionKey);
    }

    /**
     * Check if user is admin
     */
    protected function isAdmin(): bool
    {
        return null !== session()->get($this->sessionKey);
    }
}
