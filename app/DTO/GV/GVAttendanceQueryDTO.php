<?php

namespace App\DTO\GV;

use Illuminate\Http\Request;

class GVAttendanceQueryDTO
{
    public function __construct(
        public readonly ?int $namhoc = null,
        public readonly ?int $hocky = null,
        public readonly ?int $tuan = null,
        public readonly ?string $thu = '',
        public readonly ?string $sapxep = '',
        public readonly ?string $giangvien = '',
        public readonly ?string $hocphan = ''
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            namhoc: $request->input('namhoc') ? (int)$request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int)$request->input('hocky') : null,
            tuan: $request->input('tuan') ? (int)$request->input('tuan') : null,
            thu: $request->input('thu') ?? '',
            sapxep: $request->input('sapxep') ?? '',
            giangvien: $request->input('giangvien') ?? '',
            hocphan: $request->input('hocphan') ?? ''
        );
    }

    public function toArray(): array
    {
        return [
            'namhoc' => $this->namhoc,
            'hocky' => $this->hocky,
            'tuan' => $this->tuan,
            'thu' => $this->thu,
            'sapxep' => $this->sapxep,
            'giangvien' => $this->giangvien,
            'hocphan' => $this->hocphan,
        ];
    }
}
