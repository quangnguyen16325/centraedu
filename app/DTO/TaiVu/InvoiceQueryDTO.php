<?php

namespace App\DTO\TaiVu;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class InvoiceQueryDTO extends BaseDTO
{
    public $sobienlai;
    public $namhoc;
    public $hocky;
    public $maSV;
    public $list_hp; // Array or comma-separated string from postXuatHoaDon

    public function __construct($sobienlai = null, $namhoc = null, $hocky = null, $maSV = null, $list_hp = null)
    {
        $this->sobienlai = $sobienlai;
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
        $this->maSV = $maSV;
        $this->list_hp = $list_hp;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->sobienlai,
            $request->namhoc,
            $request->hocky,
            $request->maSV ?? $request->masv,
            $request->list_hp
        );
    }
}
