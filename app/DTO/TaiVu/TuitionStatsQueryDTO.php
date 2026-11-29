<?php

namespace App\DTO\TaiVu;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class TuitionStatsQueryDTO extends BaseDTO
{
    public $namhoc;
    public $hocky;
    public $tenlop;
    public $ngaythu;
    public $cache;
    public $lopsh_id;
    public $masv;
    public $mota;
    public $id;

    public function __construct(array $data = [])
    {
        $this->namhoc = $data['namhoc'] ?? null;
        $this->hocky = $data['hocky'] ?? null;
        $this->tenlop = $data['tenlop'] ?? null;
        $this->ngaythu = $data['ngaythu'] ?? null;
        $this->cache = $data['cache'] ?? null;
        $this->lopsh_id = $data['lopsh_id'] ?? null;
        $this->masv = $data['masv'] ?? null;
        $this->mota = $data['mota'] ?? null;
        $this->id = $data['id'] ?? null;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self($request->all());
    }
}
