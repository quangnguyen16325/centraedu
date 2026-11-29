<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class ProjectCouncilDTO
{
    public function __construct(
        public readonly int $dotId,
        public readonly string $ten,
        public readonly int $phongId,
        public readonly string $ngaybatdau,
        public readonly string $ngayketthuc,
        public readonly ?string $tiet = null,
        public readonly ?string $giovaosang = null,
        public readonly int $thanhvien1 = 0,
        public readonly int $thanhvien2 = 0,
        public readonly int $thanhvien3 = 0,
        public readonly int $thanhvien4 = 0,
        public readonly int $thanhvien5 = 0
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            dotId: (int)$request->input('dot_id', 0),
            ten: $request->input('tenhoidong') ?? $request->input('ten', ''),
            phongId: (int)$request->input('phong', 0),
            ngaybatdau: $request->input('ngaybatdau', ''),
            ngayketthuc: $request->input('ngayketthuc', ''),
            tiet: $request->input('tiet'),
            giovaosang: $request->input('giovaosang'),
            thanhvien1: (int)$request->input('thanhvien1', 0),
            thanhvien2: (int)$request->input('thanhvien2', 0),
            thanhvien3: (int)$request->input('thanhvien3', 0),
            thanhvien4: (int)$request->input('thanhvien4', 0),
            thanhvien5: (int)$request->input('thanhvien5', 0)
        );
    }

    public function toArray(): array
    {
        return [
            'dot_id' => $this->dotId,
            'ten' => $this->ten,
            'phong_id' => $this->phongId,
            'ngaybatdau' => $this->ngaybatdau,
            'ngayketthuc' => $this->ngayketthuc,
            'tiet' => $this->tiet,
            'giovaosang' => $this->giovaosang,
            'thanhvien1' => $this->thanhvien1,
            'thanhvien2' => $this->thanhvien2,
            'thanhvien3' => $this->thanhvien3,
            'thanhvien4' => $this->thanhvien4,
            'thanhvien5' => $this->thanhvien5,
        ];
    }
}
