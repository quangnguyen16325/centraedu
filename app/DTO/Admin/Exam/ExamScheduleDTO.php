<?php

namespace App\DTO\Admin\Exam;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class ExamScheduleDTO extends BaseDTO
{
    public function __construct(
        public int $idHocphan,
        public int $namhoc,
        public int $hocky,
        public int $idHinhthuc,
        public ?string $ngaythi = null,
        public ?int $tuanthi = null,
        public ?string $yeucau = null,
        public ?int $maxPhong = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $nhHienhanh = is_array($args[0] ?? null) ? $args[0] : [];

        return new self(
            idHocphan: (int)$request->input('id_hocphan'),
            namhoc: (int)($nhHienhanh['id'] ?? 0),
            hocky: (int)($nhHienhanh['hocky'] ?? 0),
            idHinhthuc: (int)$request->input('id_hinhthuc'),
            ngaythi: $request->input('ngay_thi') ?? $request->input('ngaythi'),
            tuanthi: $request->input('tuanthi') ? (int)$request->input('tuanthi') : null,
            yeucau: $request->input('yeucau'),
            maxPhong: $request->input('maxphong') ? (int)$request->input('maxphong') : null
        );
    }

    public function toArray(): array
    {
        return [
            'id_hocphan' => $this->idHocphan,
            'namhoc' => $this->namhoc,
            'hocky' => $this->hocky,
            'ngaythi' => $this->ngaythi,
            'tuanthi' => $this->tuanthi,
            'id_hinhthuc' => $this->idHinhthuc,
            'yeucau' => $this->yeucau,
            'max_phong' => $this->maxPhong,
        ];
    }
}
