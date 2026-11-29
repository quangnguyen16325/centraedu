<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class CTSVHocphiFilterDTO extends BaseDTO
{
    public $today;
    public $tuan;

    public function __construct($today = null, $tuan = null)
    {
        $this->today = $today;
        $this->tuan = $tuan;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->input('today'),
            $request->input('tuan')
        );
    }
}
