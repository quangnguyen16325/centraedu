<?php

namespace App\Controller\Base;

use App\Controller\Controller;

/**
 * Abstract base controller for PhuHuynh (Parent) role
 *
 * Checks for 'masv' session (set by postLogin)
 * Redirects to /phuhuynh if not authenticated
 */
abstract class AbstractPhuHuynhController extends Controller
{
    protected string $sessionKey = 'masv';
    protected string $redirectUrl = '/phuhuynh';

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
        })->except(['getLogin', 'postLogin']);
    }

    protected function getPhuHuynhEmail(): ?string
    {
        return session()->get($this->sessionKey);
    }
}
