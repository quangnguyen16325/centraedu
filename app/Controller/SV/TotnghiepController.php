<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\TotnghiepHandler;
use App\DTO\Admin\Graduation\GraduationQueryDTO;

class TotnghiepController extends AbstractSVController
{
    protected $handler;

    public function __construct(TotnghiepHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getchungchiSV()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv');
        }
        $email = session()->get('email');

        $ttSv = $this->handler->getStudentBasicByEmail($email);

        $dsSv = $this->handler->getStudentCertificates(new GraduationQueryDTO(masv: $ttSv->masv));

        return view('sv.totnghiep.chungchi', compact('dsSv', 'ttSv'));
    }
}
