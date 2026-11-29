<?php

namespace App\DTO\Admin\Survey;

use Illuminate\Http\Request;

class ViecLamStatsDTO
{
    public $namhoc;
    public $hocky;
    public $coviec;

    public static function fromRequest(Request $request, ...$args): self
    {
        $dto = new self();
        $dto->namhoc = $request->input('namhoc');
        $dto->hocky = $request->input('hocky');
        $dto->coviec = $request->input('coviec');
        return $dto;
    }
}
