<?php

namespace App\DTO\Admin\DeCuong;

use Illuminate\Http\Request;

class SyllabusBaseDTO
{
    public int $id_hocphan;
    public int $phanbo_lythuyet;
    public int $phanbo_baitap;
    public int $phanbo_thuchanh;
    public int $phanbo_tuhoc;
    public int $giangvienphutrach_id;
    public array $list_id_gvdc;
    public ?int $khoaphutrach;
    public ?int $id_nganh;
    public ?int $loaihocphan;
    public ?int $khoikienthuc;
    public ?string $mota_tomtat;
    public ?string $muctieu;
    public ?string $muctieu_kienthuc;
    public ?string $muctieu_kynang;
    public ?string $muctieu_thaido;
    public ?string $nhiemvu;
    public ?string $tailieuthamkhao_giaotrinh;
    public ?string $tailieuthamkhao_sach;
    public ?string $ngaypheduyet;
    public array $list_cdr;

    public static function fromRequest(Request $request, ...$args): self
    {
        $dto = new self();
        $dto->id_hocphan = (int)$request->input('id_ten_hoc_phan');
        $dto->phanbo_lythuyet = (int)$request->input('so_tiet_ly_thuyet', 0);
        $dto->phanbo_baitap = (int)$request->input('so_tiet_bai_tap', 0);
        $dto->phanbo_thuchanh = (int)$request->input('so_tiet_thuc_hanh', 0);
        $dto->phanbo_tuhoc = (int)$request->input('so_tiet_tu_hoc', 0);
        $dto->giangvienphutrach_id = (int)$request->input('id_giang_vien_phu_trach', 0);
        $dto->list_id_gvdc = (array)$request->input('list_id_gvdc', []);
        $dto->khoaphutrach = $request->input('khoa_phu_trach') ? (int)$request->input('khoa_phu_trach') : null;
        $dto->id_nganh = $request->input('nganh') ? (int)$request->input('nganh') : null;
        $dto->loaihocphan = $request->input('loai_hoc_phan') ? (int)$request->input('loai_hoc_phan') : null;
        $dto->khoikienthuc = $request->input('khoi_kien_thuc') ? (int)$request->input('khoi_kien_thuc') : null;
        $dto->mota_tomtat = $request->input('mota_tomtat');
        $dto->muctieu = $request->input('muctieu');
        $dto->muctieu_kienthuc = $request->input('muctieu_kienthuc');
        $dto->muctieu_kynang = $request->input('muctiey_kynang');
        $dto->muctieu_thaido = $request->input('muctieu_thaido');
        $dto->nhiemvu = $request->input('nhiemvu');
        $dto->tailieuthamkhao_giaotrinh = $request->input('tltk_giaotrinh');
        $dto->tailieuthamkhao_sach = $request->input('tltk_sach');
        $dto->ngaypheduyet = $request->input('ngay_phe_duyet');
        $dto->list_cdr = (array)$request->input('list_cdr', []);

        return $dto;
    }
}
