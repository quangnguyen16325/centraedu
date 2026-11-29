<?php

namespace App\DTO\KhaoThi;

use App\DTO\BaseDTO;

class CourseOutlineDTO extends BaseDTO
{
    public function __construct(
        public ?int $id_ten_hoc_phan = null,
        public ?int $khungchuongtrinh = null,
        public ?int $so_tiet_ly_thuyet = 0,
        public ?int $so_tiet_bai_tap = 0,
        public ?int $so_tiet_thuc_hanh = 0,
        public ?int $so_tiet_tu_hoc = 0,
        public ?int $id_giang_vien_phu_trach = null,
        public ?array $list_id_gvdc = [],
        public ?string $khoa_phu_trach = null,
        public ?int $nganh = null,
        public ?string $loai_hoc_phan = null,
        public ?string $khoi_kien_thuc = null,
        public ?string $mota_tomtat = null,
        public ?string $muctieu = null,
        public ?string $muctieu_kienthuc = null,
        public ?string $muctieu_kynang = null,
        public ?string $muctieu_thaido = null,
        public ?string $nhiemvu = null,
        public ?string $tltk_giaotrinh = null,
        public ?string $tltk_sach = null,
        public ?string $ngay_phe_duyet = null,
        public ?array $list_cdr = [],
        public ?int $khungchuongtrinh_hientai = null,
        public ?array $tai_lieu_tham_khao_giao_trinh = [],
        public ?array $tai_lieu_tham_khao_sach = []
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(...$request->all());
    }
}
