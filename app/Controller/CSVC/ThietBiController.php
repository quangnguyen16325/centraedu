<?php

namespace App\Controller\CSVC;

use App\Controller\Base\AbstractCSVCController;
use Illuminate\Http\Request;
use App\Handler\CSVC\ThietBiHandler;

class ThietBiController extends AbstractCSVCController
{
    private $handler;

    public function __construct(ThietBiHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function danhmuc(Request $request)
    {
        if (null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp/');
        }

        $this->handler->getDanhMuc();

        return view('csvc.danhmuc');
    }
}
