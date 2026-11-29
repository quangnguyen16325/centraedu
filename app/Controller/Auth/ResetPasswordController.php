<?php

namespace App\Controller\Auth;

use App\Controller\Controller;

class ResetPasswordController extends Controller
{
    protected string $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }
}
