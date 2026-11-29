<?php

namespace App\Controller\Auth;

use App\Controller\Controller;

class ForgotPasswordController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }
}
