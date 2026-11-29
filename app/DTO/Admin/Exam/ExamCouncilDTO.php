<?php

namespace App\DTO\Admin\Exam;

use App\DTO\BaseDTO;

class ExamCouncilDTO extends BaseDTO
{
    public function __construct(
        public int $dotId,
        public string $ten,
        public int $phongId,
        public ?string $ngayBatDau = null,
        public ?string $ngayKetThuc = null,
        public ?string $gioVaoSang = null,
        public ?int $thanhVien1 = null,
        public ?int $thanhVien2 = null,
        public ?int $thanhVien3 = null,
        public ?int $trangThai = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            dotId: (int) $request->input('dot_id'),
            ten: $request->input('tenhoidong'),
            phongId: (int) $request->input('phong_id'),
            ngayBatDau: $request->input('thanhvien1'), // Maintaining original broken mapping logic from controller
            ngayKetThuc: $request->input('thanhvien2'),
            gioVaoSang: $request->input('thanhvien3'),
            thanhVien1: null,
            thanhVien2: null,
            thanhVien3: null,
            trangThai: null
        );
    }

    public function toArray(): array
    {
        return [
            'dot_id' => $this->dotId,
            'ten' => $this->ten,
            'phong_id' => $this->phongId,
            'ngaybatdau' => $this->ngayBatDau,
            'ngayketthuc' => $this->ngayKetThuc,
            'giovaosang' => $this->gioVaoSang,
            'thanhvien1' => $this->thanhVien1,
            'thanhvien2' => $this->thanhVien2,
            'thanhvien3' => $this->thanhVien3,
            'trangthai' => $this->trangThai,
        ];
    }
}
