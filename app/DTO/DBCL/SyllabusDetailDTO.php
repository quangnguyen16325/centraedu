<?php

namespace App\DTO\DBCL;

use Illuminate\Http\Request;

class SyllabusDetailDTO
{
    public function __construct(
        public readonly int $id_hocphan,
        public readonly int $phanbo_lythuyet,
        public readonly int $phanbo_baitap,
        public readonly int $phanbo_thuchanh,
        public readonly int $phanbo_tuhoc,
        public readonly int $giangvienphutrach_id,
        public readonly string $gv_daycung,
        public readonly int $khoaphutrach,
        public readonly int $id_nganh,
        public readonly int $loaihocphan,
        public readonly int $khoikienthuc,
        public readonly string $mota_tomtat,
        public readonly string $muctieu,
        public readonly string $muctieu_kienthuc,
        public readonly string $muctieu_kynang,
        public readonly string $muctieu_thaido,
        public readonly string $nhiemvu,
        public readonly string $tailieuthamkhao_giaotrinh,
        public readonly string $tailieuthamkhao_sach,
        public readonly string $ngaypheduyet
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $listIdGvdc = $request->input('id_giang_vien_day_chung', []);
        $gvDayCung = implode('_', $listIdGvdc);

        return new self(
            id_hocphan: (int)$request->input('id_ten_hoc_phan'),
            phanbo_lythuyet: (int)$request->input('so_tiet_ly_thuyet'),
            phanbo_baitap: (int)$request->input('so_tiet_bai_tap'),
            phanbo_thuchanh: (int)$request->input('so_tiet_thuc_hanh'),
            phanbo_tuhoc: (int)$request->input('so_tiet_tu_hoc'),
            giangvienphutrach_id: (int)$request->input('id_giang_vien_phu_trach'),
            gv_daycung: $gvDayCung,
            khoaphutrach: (int)$request->input('khoa_phu_trach'),
            id_nganh: (int)$request->input('nganh'),
            loaihocphan: (int)$request->input('loai_hoc_phan'),
            khoikienthuc: (int)$request->input('khoi_kien_thuc'),
            mota_tomtat: $request->input('mota_tomtat', ''),
            muctieu: $request->input('muctieu', ''),
            muctieu_kienthuc: $request->input('muctieu_kienthuc', ''),
            muctieu_kynang: $request->input('muctiey_kynang', ''),
            muctieu_thaido: $request->input('muctieu_thaido', ''),
            nhiemvu: $request->input('nhiemvu', ''),
            tailieuthamkhao_giaotrinh: $request->input('tltk_giaotrinh', ''),
            tailieuthamkhao_sach: $request->input('tltk_sach', ''),
            ngaypheduyet: $request->input('ngay_phe_duyet', '')
        );
    }

    public function toArray(): array
    {
        return [
            'id_hocphan' => $this->id_hocphan,
            'phanbo_lythuyet' => $this->phanbo_lythuyet,
            'phanbo_baitap' => $this->phanbo_baitap,
            'phanbo_thuchanh' => $this->phanbo_thuchanh,
            'phanbo_tuhoc' => $this->phanbo_tuhoc,
            'giangvienphutrach_id' => $this->giangvienphutrach_id,
            'gv_daycung' => $this->gv_daycung,
            'khoaphutrach' => $this->khoaphutrach,
            'id_nganh' => $this->id_nganh,
            'loaihocphan' => $this->loaihocphan,
            'khoikienthuc' => $this->khoikienthuc,
            'mota_tomtat' => $this->mota_tomtat,
            'muctieu' => $this->muctieu,
            'muctieu_kienthuc' => $this->muctieu_kienthuc,
            'muctieu_kynang' => $this->muctieu_kynang,
            'muctieu_thaido' => $this->muctieu_thaido,
            'nhiemvu' => $this->nhiemvu,
            'tailieuthamkhao_giaotrinh' => $this->tailieuthamkhao_giaotrinh,
            'tailieuthamkhao_sach' => $this->tailieuthamkhao_sach,
            'ngaypheduyet' => strtotime($this->ngaypheduyet),
        ];
    }
}
