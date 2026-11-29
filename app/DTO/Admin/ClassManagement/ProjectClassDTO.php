<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class ProjectClassDTO
{
    public function __construct(
        public readonly string $tenlop,
        public readonly int $id_hocphan,
        public readonly ?int $id_gv,
        public readonly string $trongso,
        public readonly ?string $tuan,
        public readonly ?string $phong,
        public readonly ?string $thu,
        public readonly ?string $tiet,
        public readonly ?string $thoigianxacnhan,
        public readonly ?string $thoigiannop,
        public readonly ?string $yeucau,
        public readonly ?string $dinhhuong
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            tenlop: $request->input('tenlop', ''),
            id_hocphan: (int)$request->input('id_hocphan', 0),
            id_gv: $request->has('id_gv') ? (int)$request->input('id_gv') : null,
            trongso: $request->input('trongso', '0.5|0.5'),
            tuan: $request->input('tuan'),
            phong: $request->input('phong'),
            thu: $request->input('thu'),
            tiet: $request->input('tiet'),
            thoigianxacnhan: $request->input('thoigianxacnhan'),
            thoigiannop: $request->input('thoigiannop'),
            yeucau: $request->input('yeucau'),
            dinhhuong: $request->input('dinhhuong')
        );
    }

    public function toArray(): array
    {
        return [
            'tenlop' => $this->tenlop,
            'id_hocphan' => $this->id_hocphan,
            'id_gv' => $this->id_gv,
            'trongso' => $this->trongso,
            'tuan' => $this->tuan,
            'phong' => $this->phong,
            'thu' => $this->thu,
            'tiet' => $this->tiet,
            'thoigianxacnhan' => $this->thoigianxacnhan,
            'thoigiannop' => $this->thoigiannop,
            'yeucau' => $this->yeucau,
            'dinhhuong' => $this->dinhhuong,
        ];
    }
}
