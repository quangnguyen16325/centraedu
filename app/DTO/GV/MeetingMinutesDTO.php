<?php

namespace App\DTO\GV;

use Illuminate\Http\Request;

class MeetingMinutesDTO
{
    public function __construct(
        public ?int $id = null,
        public ?int $lopsh = null,
        public ?int $namhoc = null,
        public ?int $hocky = null,
        public ?int $thang = null,
        public ?string $thoigianhop = null,
        public ?string $chuongtrinh = null,
        public ?string $noidung = null,
        public ?string $gopy = null,
        public ?string $gvcn_nhanxet = null,
        public ?string $nguoilapbienban = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
        public ?int $xacnhan_loptruong = null
    ) {
    }

    public static function fromRequest(Request $request, ?int $id = null, ...$args): self
    {
        return new self(
            $id ?? $request->input('id'),
            $request->input('lopsh') ?? $request->input('lopsh_id'),
            $request->input('namhoc') ?? session()->get('namhoc'),
            $request->input('hocky') ?? session()->get('hocky'),
            $request->input('thang'),
            $request->input('thoigianhop'),
            $request->input('chuongtrinh'),
            $request->input('noidung'),
            $request->input('gopy'),
            $request->input('gvcn_nhanxet'),
            $request->input('nguoilapbienban'),
            $request->input('created_at'),
            $request->input('updated_at')
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'lopsh' => $this->lopsh,
            'namhoc' => $this->namhoc,
            'hocky' => $this->hocky,
            'thang' => $this->thang,
            'thoigianhop' => $this->thoigianhop,
            'chuongtrinh' => $this->chuongtrinh,
            'noidung' => $this->noidung,
            'gopy' => $this->gopy,
            'gvcn_nhanxet' => $this->gvcn_nhanxet,
            'nguoilapbienban' => $this->nguoilapbienban,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ], fn($value) => !is_null($value));
    }
}
