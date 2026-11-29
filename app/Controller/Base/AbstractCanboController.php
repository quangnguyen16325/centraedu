<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for Canbo (Staff) role
 *
 * Checks for 'emailcb' session
 * Redirects to /admincp if not authenticated
 */
abstract class AbstractCanboController extends Controller
{
    protected string $sessionKey = 'emailcb';
    protected string $redirectUrl = '/admincp';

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

    protected function getCanboEmail(): ?string
    {
        return session()->get($this->sessionKey);
    }
}
