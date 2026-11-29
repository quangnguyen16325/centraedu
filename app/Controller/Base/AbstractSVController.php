<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for SV (Student) role
 *
 * Checks for 'email' session (student email)
 * Redirects to /sv if not authenticated
 */
abstract class AbstractSVController extends Controller
{
    protected string $sessionKey = 'email';
    protected string $redirectUrl = '/sv';

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (null === session()->get($this->sessionKey)) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['error' => 'Unauthenticated.'], 401);
                }

                return redirect()->to($this->redirectUrl);
            }

            return $next($request);
        });
    }

    /**
     * Get current student email from session
     */
    protected function getStudentEmail(): ?string
    {
        return session()->get($this->sessionKey);
    }

    /**
     * Check if user is student
     */
    protected function isStudent(): bool
    {
        return null !== session()->get($this->sessionKey);
    }
}
