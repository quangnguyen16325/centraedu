<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class SVTuitionQueryDTO extends BaseDTO
{
    public $namhoc;
    public $hocky;
    public $sobienlai;

    public function __construct($namhoc = null, $hocky = null, $sobienlai = null)
    {
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
        $this->sobienlai = $sobienlai;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->input('namhoc'),
            $request->input('hocky'),
            $request->input('sobienlai')
        );
    }
}
