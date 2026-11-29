<?php

namespace App\DTO\Admin\Exam;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class ExamRoomDTO extends BaseDTO
{
    public function __construct(
        public int $lichthiId,
        public int $phongId,
        public ?int $suat = null,
        public ?int $xuatThi = null,
        public ?string $tenDanhSach = null,
        public ?string $ngayThi = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $lichthiId = (int)($args[0] ?? $request->input('lichthi_id', 0));

        return new self(
            lichthiId: $lichthiId,
            phongId: (int)$request->input('phong'),
            suat: $request->input('suat') ? (int)$request->input('suat') : null,
            xuatThi: $request->input('xuat_thi') ? (int)$request->input('xuat_thi') : null,
            tenDanhSach: $request->input('ten_danh_sach'),
            ngayThi: $request->input('ngay_thi')
        );
    }

    public function toArray(): array
    {
        return [
            'suat' => $this->suat,
            'lichthi_id' => $this->lichthiId,
            'phong_id' => $this->phongId,
            'xuat_thi' => $this->xuatThi,
            'ten_danh_sach' => $this->tenDanhSach,
            'ngay_thi' => $this->ngayThi,
        ];
    }
}
