<?php

namespace App\DTO\Admin\Survey;

use Illuminate\Http\Request;

class SurveyQueryDTO
{
    public $dot_id;
    public $hp_id;
    public $namhoc;
    public $hocky;
    public $gv_id;
    public $lop_id;

    public static function fromRequest(Request $request, ...$args): self
    {
        $dto = new self();
        $dto->dot_id = $request->input('dot_id');
        $dto->hp_id = $request->input('hp_id');
        $dto->namhoc = $request->input('namhoc');
        $dto->hocky = $request->input('hocky');
        $dto->gv_id = $request->input('gv_id');
        $dto->lop_id = $request->input('lop_id');
        return $dto;
    }
}
