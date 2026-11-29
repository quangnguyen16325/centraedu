<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class BatchRegistrationDTO extends BaseDTO
{
    /** @var RegistrationItemDTO[] */
    public array $items = [];
    public $masv;

    public function __construct(array $items = [], $masv = null)
    {
        $this->items = $items;
        $this->masv = $masv;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        $chuoi = $request->input('chuoi', '');
        $items = [];
        $temp = explode('|', $chuoi);
        $masv = $request->session()->get('masv');

        foreach ($temp as $t) {
            if (empty($t)) {
                continue;
            }
            $t2 = explode('_', $t);
            if (count($t2) >= 3) {
                $items[] = new RegistrationItemDTO(
                    $t2[0], // hocphan_id
                    $t2[1], // idlop
                    $t2[2]  // max
                );
            }
        }

        return new self($items, $masv);
    }
}

class RegistrationItemDTO extends BaseDTO
{
    public $hocphan_id;
    public $idlop;
    public $max;

    public function __construct($hocphan_id, $idlop, $max)
    {
        $this->hocphan_id = $hocphan_id;
        $this->idlop = $idlop;
        $this->max = $max;
    }
}
