<?php

namespace App\DTO\CTSV;

use Illuminate\Http\Request;

class TrainingEvaluationDTO
{
    public $namhoc;
    public $hocky;
    public $lop_id;
    public $capnhat;

    public static function fromRequest(Request $request, ...$args): self
    {
        $dto = new self();
        $dto->namhoc = $request->input('namhoc');
        $dto->hocky = $request->input('hocky');
        $dto->lop_id = $request->input('lop_id');
        $dto->capnhat = $request->has('capnhat') ? (bool) $request->input('capnhat') : false;
        return $dto;
    }
}
