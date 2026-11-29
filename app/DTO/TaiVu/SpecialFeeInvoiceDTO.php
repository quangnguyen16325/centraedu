<?php

namespace App\DTO\TaiVu;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class SpecialFeeInvoiceDTO extends BaseDTO
{
    public $id; // Khoanthu ID
    public $online;
    public $noidung;
    public $sotien;
    public $maSV;
    public $namhoc;
    public $hocky;

    public function __construct($id, $online = null, $noidung = null, $sotien = null, $maSV = null, $namhoc = null, $hocky = null)
    {
        $this->id = $id;
        $this->online = $online;
        $this->noidung = $noidung;
        $this->sotien = $sotien;
        $this->maSV = $maSV;
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->id,
            $request->online,
            $request->noidung,
            $request->sotien,
            $request->maSV ?? $request->masv,
            $request->namhoc,
            $request->hocky
        );
    }
}
