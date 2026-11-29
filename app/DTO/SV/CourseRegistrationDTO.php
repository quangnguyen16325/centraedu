<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class CourseRegistrationDTO extends BaseDTO
{
    public $hocphan_id;
    public $idlop;
    public $max;
    public $masv;
    public $caithien;

    public function __construct(
        $hocphan_id = null,
        $idlop = null,
        $max = null,
        $masv = null,
        $caithien = null
    ) {
        $this->hocphan_id = $hocphan_id;
        $this->idlop = $idlop;
        $this->max = $max;
        $this->masv = $masv;
        $this->caithien = $caithien;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->input('hocphan_id'),
            $request->input('idlop'),
            $request->input('m'), // 'm' is used for max in the controller
            $request->session()->get('masv'),
            $request->input('caithien')
        );
    }
}
