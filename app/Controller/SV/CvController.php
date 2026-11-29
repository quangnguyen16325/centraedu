<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\CvHandler;

class CvController extends AbstractSVController
{
    protected $handler;

    public function __construct(CvHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function cvIndex()
    {
        $sinhvienCv = $this->handler->getCvWithStudentInfo('19IT195');
        $sinhvienCv->sothich = explode(';', $sinhvienCv->sothich);
        $sinhvienCv->tomtat = explode(';', $sinhvienCv->tomtat);
        $sinhvienCv->ngoaingu = explode(';', $sinhvienCv->ngoaingu);

        return view('cv')->with('sinhvienCv', $sinhvienCv);
    }

    public function cvIndexV2()
    {
        return view('cvIndexV2');
    }

    public function suacvIndex()
    {
        return view('cvEdit');
    }
}
