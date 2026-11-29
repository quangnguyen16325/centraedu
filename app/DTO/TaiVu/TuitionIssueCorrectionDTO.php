<?php

namespace App\DTO\TaiVu;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class TuitionIssueCorrectionDTO extends BaseDTO
{
    public $maSV;
    public $hocphan_id;
    public $namhoc;
    public $hocky;

    public function __construct($maSV, $hocphan_id = null, $namhoc = null, $hocky = null)
    {
        $this->maSV = $maSV;
        $this->hocphan_id = $hocphan_id;
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->input('maSV') ?? $request->input('masv'),
            $request->input('hocphan_id'),
            $request->input('namhoc'),
            $request->input('hocky')
        );
    }
}
