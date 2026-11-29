<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SinhvienHandler;

class SinhvienController extends AbstractSVController
{
    protected $handler;

    public function __construct(SinhvienHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getSinhvien()
    {
        $user = \Illuminate\Support\Facades\Auth::user()->username;
        $ttGv = $this->handler->getTeacherByUsername($user);
        $namhoc = $this->handler->getAcademicYears();
        $dsLophp = $this->handler->getAllClassSections();

        return view('gv.lophocphan.diem_lophocphan', compact('dsLophp', 'namhoc', 'ttGv'));
    }

    public function getNhapdiem($id)
    {
        $user = \Illuminate\Support\Facades\Auth::user()->username;
        $ttGv = $this->handler->getTeacherByUsername($user);
        $lophp = $this->handler->getClassSectionById($id);

        $dssvlhp = $this->handler->getStudentsInClass($id);

        return view('gv.lophocphan.sv_diem_lophocphan', compact('lophp', 'dssvlhp', 'ttGv'));
    }
}
