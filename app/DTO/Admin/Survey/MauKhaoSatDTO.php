<?php

namespace App\DTO\Admin\Survey;

use Illuminate\Http\Request;

class MauKhaoSatDTO
{
    public string $tenmau;
    public ?string $mota;
    public string $slug;
    public ?array $noidungcauhoi;
    public ?array $loai;
    public ?array $cauhoi_id;
    public ?string $delete_key;
    public ?array $noidungcauhoi_add;
    public ?array $loai_add;

    public function __construct(
        string $tenmau,
        ?string $mota,
        string $slug,
        ?array $noidungcauhoi,
        ?array $loai,
        ?array $cauhoi_id,
        ?string $delete_key,
        ?array $noidungcauhoi_add,
        ?array $loai_add
    ) {
        $this->tenmau = $tenmau;
        $this->mota = $mota ?? '';
        $this->slug = $slug;
        $this->noidungcauhoi = $noidungcauhoi;
        $this->loai = $loai;
        $this->cauhoi_id = $cauhoi_id;
        $this->delete_key = $delete_key;
        $this->noidungcauhoi_add = $noidungcauhoi_add;
        $this->loai_add = $loai_add;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            $request->input('tenmau', ''),
            $request->input('mota'),
            $request->input('slug', ''),
            $request->input('noidungcauhoi'),
            $request->input('loai'),
            $request->input('cauhoi_id'),
            $request->input('delete_key'),
            $request->input('noidungcauhoi_add'),
            $request->input('loai_add')
        );
    }
}
