<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Handler\CTSV\AdTamTruHandler;

class AdTamTru extends AbstractCTSVController
{
    protected $handler;

    public function __construct(AdTamTruHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function index()
    {
        $hocky = $this->handler->getAllHocKy();

        return view('Admin.TamTru.TamTruIndex')->with([
            'hocky' => $hocky,
        ]);
    }

    public function moKhaiBao(Request $request, $hocky)
    {
        $this->handler->updateTamTruStatus($hocky, 1);

        return Redirect::back();
    }

    public function dongKhaiBao(Request $request, $hocky)
    {
        $this->handler->updateTamTruStatus($hocky, 0);

        return Redirect::back();
    }
}
