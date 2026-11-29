<?php

namespace App\DTO\TaiVu;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class StudentTuitionQueryDTO extends BaseDTO
{
    public $maSV;
    public $namhoc;
    public $hocky;

    public function __construct($maSV, $namhoc = null, $hocky = null)
    {
        $this->maSV = $maSV;
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->maSV,
            $request->namhoc,
            $request->hocky
        );
    }
}
