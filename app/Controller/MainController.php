<?php

namespace App\Controller;

class MainController extends Controller
{
    public function getIndex()
    {
        return view('gv.index');
    }
}
