<?php

namespace App\DTO\TaiVu;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class TuitionPaymentDTO extends BaseDTO
{
    public $maSV;
    public $hocphiIDList; // Array of IDs like "masv_hocphanid_lanhoc_idlop_namhoc_hocky"
    public $namhoc;
    public $hocky;
    public $online;

    public function __construct($maSV, array $hocphiIDList, $namhoc = null, $hocky = null, $online = null)
    {
        $this->maSV = $maSV;
        $this->hocphiIDList = $hocphiIDList;
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
        $this->online = $online;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        // Extraction logic from original controller:
        // The maSV is usually part of the first ID in hocphiIDList if coming from POST
        $hocphiIDList = $request->hocphiIDList ?? [];
        $maSV = $request->maSV;

        if (empty($maSV) && !empty($hocphiIDList)) {
            $temp = explode('_', $hocphiIDList[0]);
            $maSV = $temp[0];
        }

        return new self(
            $maSV,
            $hocphiIDList,
            $request->namhoc,
            $request->hocky,
            $request->online
        );
    }
}
