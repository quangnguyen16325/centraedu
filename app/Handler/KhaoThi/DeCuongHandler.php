<?php

namespace App\Handler\KhaoThi;

use App\Entity\chuandauramonhoc;
use App\Entity\kehoachgiangday;
use App\Entity\HocphanNoidung;
use App\Entity\tailieuthamkhao;
use Illuminate\Support\Facades\DB;

use App\DTO\KhaoThi\CourseOutlineDTO;
use App\DTO\KhaoThi\GradingPlanDTO;
use App\DTO\KhaoThi\TeachingPlanDTO;
use App\DTO\KhaoThi\TeachingPlanThugonDTO;

class DeCuongHandler
{
    public function createFromExisting(CourseOutlineDTO $dto)
    {
        $data = $dto->toArray();

        $decuongCheck = DB::table('table_decuongchitiet')
            ->where('id_hocphan', $data['id_ten_hoc_phan'])
            ->where('khungchuongtrinh', $data['khungchuongtrinh'])
            ->first();

        if ($decuongCheck) {
            return false;
        } else {
            $listGvdc = '';
            $rsListGvdc = '';

            if (isset($dto->list_id_gvdc) && null != $dto->list_id_gvdc) {
                foreach ($dto->list_id_gvdc as $valueListgvdc) {
                    $listGvdc .= $valueListgvdc . '_';
                }
                $rsListGvdc = rtrim($listGvdc, '_');
            }

            $idDeCuong = DB::table('table_decuongchitiet')->insertGetId([
                'id_hocphan' => $data['id_ten_hoc_phan'],
                'phanbo_lythuyet' => $data['so_tiet_ly_thuyet'],
                'phanbo_baitap' => $data['so_tiet_bai_tap'],
                'phanbo_thuchanh' => $data['so_tiet_thuc_hanh'],
                'phanbo_tuhoc' => $data['so_tiet_tu_hoc'],
                'giangvienphutrach_id' => $data['id_giang_vien_phu_trach'],
                'khungchuongtrinh' => $data['khungchuongtrinh'],
                'gv_daycung' => $rsListGvdc,
                'khoaphutrach' => $data['khoa_phu_trach'],
                'id_nganh' => $data['nganh'],
                'loaihocphan' => $data['loai_hoc_phan'],
                'khoikienthuc' => $data['khoi_kien_thuc'],
                'mota_tomtat' => $data['mota_tomtat'],
                'muctieu' => $data['muctieu'],
                'muctieu_kienthuc' => $data['muctieu_kienthuc'],
                'muctieu_kynang' => $data['muctiey_kynang'],
                'muctieu_thaido' => $data['muctieu_thaido'],
                'nhiemvu' => $data['nhiemvu'],
                'tailieuthamkhao_giaotrinh' => $data['tltk_giaotrinh'],
                'tailieuthamkhao_sach' => $data['tltk_sach'],
                'ngaypheduyet' => strtotime($data['ngay_phe_duyet']),
            ]);

            $cdrMonhoc = $dto->list_cdr ? $this->array_2d($dto->list_cdr, 2) : [];

            foreach ($cdrMonhoc as $valueCdrMonhoc) {
                if (isset($valueCdrMonhoc[1])) {
                    if ('' != trim($valueCdrMonhoc[1])) {
                        DB::table('table_chuandaura_monhoc')->insert([
                            'id_cdr_chung' => $valueCdrMonhoc[0],
                            'noi_dung' => $valueCdrMonhoc[1],
                            'id_decuong' => $idDeCuong,
                        ]);
                    }
                }
            }

            $khungchuongtrinh = $data['khungchuongtrinh'];

            $khungchuongtrinhHientai = $data['khungchuongtrinh_hientai'];
            $idHocphanHientai = $data['id_ten_hoc_phan'];

            $allDanhgiahocphan = DB::table('table_danhgiahocphan')->where('id_hocphan', $idHocphanHientai)->where('khungchuongtrinh', $khungchuongtrinhHientai)->get();

            foreach ($allDanhgiahocphan as $valueAllDanhgiahocphan) {
                DB::table('table_danhgiahocphan')->insert([
                    'phuongphapdanhgia' => $valueAllDanhgiahocphan->phuongphapdanhgia,
                    'trongsobaidanhgia' => $valueAllDanhgiahocphan->trongsobaidanhgia,
                    'id_baidanhgia' => $valueAllDanhgiahocphan->id_baidanhgia,
                    'id_baidanhgia_parent' => $valueAllDanhgiahocphan->id_baidanhgia_parent,
                    'id_hocphan' => $idHocphanHientai,
                    'khungchuongtrinh' => $khungchuongtrinh,
                    'cdr_hocphan' => $valueAllDanhgiahocphan->cdr_hocphan,
                ]);
            }

            // Clone ĐCCT mappings from source khung to new khung
            $sourceMappings = DB::table('table_decuongchitiet_noidunggiangday')
                ->where('id_hocphan', $idHocphanHientai)
                ->where('khungchuongtrinh_id', $khungchuongtrinhHientai)->get();

            foreach ($sourceMappings as $mapping) {
                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $mapping->hocphan_noidung_id,
                    'khungchuongtrinh_id' => $khungchuongtrinh,
                    'id_hocphan' => $idHocphanHientai,
                    'cdrhocphan' => $mapping->cdrhocphan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $allTrongsohocphan = DB::table('table_trongso_hp')->where('id_hp', $idHocphanHientai)->where('khungchuongtrinh', $khungchuongtrinhHientai)->get();

            foreach ($allTrongsohocphan as $valueAllTrongsohocphan) {
                DB::table('table_trongso_hp')->insert([
                    'id_hp' => $valueAllTrongsohocphan->id_hp,
                    'id_trongso' => $valueAllTrongsohocphan->id_trongso,
                    'trongso' => $valueAllTrongsohocphan->trongso,
                    'trangthai' => 0,
                    'khungchuongtrinh' => $khungchuongtrinh,
                ]);
            }

            return true;
        }
    }

    public function create(CourseOutlineDTO $dto)
    {
        $data = $dto->toArray();

        $decuongCheck = DB::table('table_decuongchitiet')
            ->where('id_hocphan', $data['id_ten_hoc_phan'])
            ->where('khungchuongtrinh', $data['khungchuongtrinh'])
            ->first();

        if ($decuongCheck) {
            return false;
        } else {
            $listGvdc = '';
            $rsListGvdc = '';

            if (isset($dto->list_id_gvdc) && null != $dto->list_id_gvdc) {
                foreach ($dto->list_id_gvdc as $valueListgvdc) {
                    $listGvdc .= $valueListgvdc . '_';
                }
                $rsListGvdc = rtrim($listGvdc, '_');
            }

            $idDeCuong = DB::table('table_decuongchitiet')->insertGetId([
                'id_hocphan' => $data['id_ten_hoc_phan'],
                'phanbo_lythuyet' => $data['so_tiet_ly_thuyet'],
                'phanbo_baitap' => $data['so_tiet_bai_tap'],
                'phanbo_thuchanh' => $data['so_tiet_thuc_hanh'],
                'phanbo_tuhoc' => $data['so_tiet_tu_hoc'],
                'giangvienphutrach_id' => $data['id_giang_vien_phu_trach'],
                'khungchuongtrinh' => $data['khungchuongtrinh'],
                'gv_daycung' => $rsListGvdc,
                'khoaphutrach' => $data['khoa_phu_trach'],
                'id_nganh' => $data['nganh'],
                'loaihocphan' => $data['loai_hoc_phan'],
                'khoikienthuc' => $data['khoi_kien_thuc'],
                'mota_tomtat' => $data['mota_tomtat'],
                'muctieu' => $data['muctieu'],
                'muctieu_kienthuc' => $data['muctieu_kienthuc'],
                'muctieu_kynang' => $data['muctiey_kynang'],
                'muctieu_thaido' => $data['muctieu_thaido'],
                'nhiemvu' => $data['nhiemvu'],
                'tailieuthamkhao_giaotrinh' => $data['tltk_giaotrinh'],
                'tailieuthamkhao_sach' => $data['tltk_sach'],
                'ngaypheduyet' => strtotime($data['ngay_phe_duyet']),
            ]);

            $cdrMonhoc = $dto->list_cdr ? $this->array_2d($dto->list_cdr, 2) : [];

            foreach ($cdrMonhoc as $valueCdrMonhoc) {
                if (isset($valueCdrMonhoc[1])) {
                    if ('' != trim($valueCdrMonhoc[1])) {
                        DB::table('table_chuandaura_monhoc')->insert([
                            'id_cdr_chung' => $valueCdrMonhoc[0],
                            'noi_dung' => $valueCdrMonhoc[1],
                            'id_decuong' => $idDeCuong,
                        ]);
                    }
                }
            }

            return true;
        }
    }

    public function update($idDecuong, CourseOutlineDTO $dto)
    {
        $data = $dto->toArray();

        $check = true;

        $decuongCheck = DB::table('table_decuongchitiet')->get();

        foreach ($decuongCheck as $valueDecuongCheck) {
            if (
                $valueDecuongCheck->id_hocphan == $data['id_ten_hoc_phan']
                && $valueDecuongCheck->khungchuongtrinh == $data['khungchuongtrinh']
                && $valueDecuongCheck->id_decuong != $idDecuong
            ) {
                $check = false;
                break;
            }
        }

        $listGvdc = '';
        $rsListGvdc = '';

        if (isset($dto->list_id_gvdc) && null != $dto->list_id_gvdc) {
            foreach ($dto->list_id_gvdc as $valueListgvdc) {
                $listGvdc .= $valueListgvdc . '_';
            }
            $rsListGvdc = rtrim($listGvdc, '_');
        }

        $listGvdc = '';
        $rsListGvdc = '';

        if (isset($dto->list_id_gvdc) && null != $dto->list_id_gvdc) {
            foreach ($dto->list_id_gvdc as $valueListgvdc) {
                $listGvdc .= $valueListgvdc . '_';
            }
            $rsListGvdc = rtrim($listGvdc, '_');
        }

        if (false == $check) {
            return false;
        } else {
            DB::table('table_decuongchitiet')->where('id_decuong', $idDecuong)->update([
                'id_hocphan' => $data['id_ten_hoc_phan'],
                'phanbo_lythuyet' => $data['so_tiet_ly_thuyet'],
                'phanbo_baitap' => $data['so_tiet_bai_tap'],
                'phanbo_thuchanh' => $data['so_tiet_thuc_hanh'],
                'phanbo_tuhoc' => $data['so_tiet_tu_hoc'],
                'giangvienphutrach_id' => $data['id_giang_vien_phu_trach'],
                'khungchuongtrinh' => $data['khungchuongtrinh'],
                'gv_daycung' => $rsListGvdc,
                'khoaphutrach' => $data['khoa_phu_trach'],
                //'id_nganh' => $data['nganh'],
                'loaihocphan' => $data['loai_hoc_phan'],
                'khoikienthuc' => $data['khoi_kien_thuc'],
                'mota_tomtat' => $data['mota_tomtat'],
                'muctieu_kienthuc' => $data['muctieu_kienthuc'],
                'muctieu_kynang' => $data['muctiey_kynang'],
                'muctieu_thaido' => $data['muctieu_thaido'],
                'nhiemvu' => $data['nhiemvu'],
                //'tailieuthamkhao_giaotrinh' => $data['tltk_giaotrinh'],
                //'tailieuthamkhao_sach' => $data['tltk_sach'],
                'ngaypheduyet' => strtotime($data['ngay_phe_duyet']),
            ]);

            DB::table('table_tailieuthamkhao')->where('id_hocphan', $data['id_ten_hoc_phan'])->where('khungchuongtrinh', $data['khungchuongtrinh'])->delete();

            $tltkGiaotrinh = $this->array_2d($dto->tai_lieu_tham_khao_giao_trinh, 6);

            if (!empty($tltkGiaotrinh)) {
                foreach ($tltkGiaotrinh as $valueTltkGiaotrinh) {
                    DB::table('table_tailieuthamkhao')->insert([
                        'tentacgia' => $valueTltkGiaotrinh[0],
                        'namxuatban' => $valueTltkGiaotrinh[1],
                        'tensach' => $valueTltkGiaotrinh[2],
                        'noixuatban' => $valueTltkGiaotrinh[3],
                        'nhaxuatban' => $valueTltkGiaotrinh[4],
                        'url' => $valueTltkGiaotrinh[5],
                        'loaitailieu' => 0,
                        'id_hocphan' => $data['id_ten_hoc_phan'],
                        'khungchuongtrinh' => $data['khungchuongtrinh'],
                    ]);
                }
            }

            $tltkSach = $this->array_2d($dto->tai_lieu_tham_khao_sach, 6);

            if (!empty($tltkSach)) {
                foreach ($tltkSach as $valueTltkSach) {
                    DB::table('table_tailieuthamkhao')->insert([
                        'tentacgia' => $valueTltkSach[0],
                        'namxuatban' => $valueTltkSach[1],
                        'tensach' => $valueTltkSach[2],
                        'noixuatban' => $valueTltkSach[3],
                        'nhaxuatban' => $valueTltkSach[4],
                        'url' => $valueTltkSach[5],
                        'loaitailieu' => 1,
                        'id_hocphan' => $data['id_ten_hoc_phan'],
                        'khungchuongtrinh' => $data['khungchuongtrinh'],
                    ]);
                }
            }

            return true;
        }
    }

    public function delete($idDecuong)
    {
        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();

        if ($decuongDghp) {
            $idHocphan = $decuongDghp->id_hocphan;
            $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

            DB::table('table_danhgiahocphan')->where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();

            DB::table('table_trongso_hp')->where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();

            // Delete ĐCCT mappings (new table)
            DB::table('table_decuongchitiet_noidunggiangday')
                ->where('id_hocphan', $idHocphan)
                ->where('khungchuongtrinh_id', $khungchuongtrinh)
                ->delete();

            DB::table('table_decuongchitiet')->where('id_decuong', $idDecuong)->delete();

            DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->delete();

            return true;
        }

        return false;
    }

    public function storeGradingPlan($idDecuong, GradingPlanDTO $dto)
    {
        $trongSoThanhPhan = $dto->trong_so_thanh_phan;
        $dataDghp = $this->array_2d($dto->bai_danh_gia, 4);

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $chuandaura = $dto->chuan_dau_ra;

        $trongsothanhphan1 = $dto->trong_so_thanh_phan_1;
        $trongsothanhphan2 = $dto->trong_so_thanh_phan_2;
        $trongsothanhphan3 = $dto->trong_so_thanh_phan_3;
        $trongsothanhphan4 = $dto->trong_so_thanh_phan_4;

        DB::table('table_trongso_hp')->insert([
            ['id_hp' => $idHocphan, 'id_trongso' => 1, 'trongso' => $trongsothanhphan1 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
            ['id_hp' => $idHocphan, 'id_trongso' => 2, 'trongso' => $trongsothanhphan2 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
            ['id_hp' => $idHocphan, 'id_trongso' => 3, 'trongso' => $trongsothanhphan3 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
            ['id_hp' => $idHocphan, 'id_trongso' => 4, 'trongso' => $trongsothanhphan4 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
        ]);

        if (null != $dataDghp) {
            foreach ($dataDghp as $valueDataDghp) {
                $cdrHocphan = '';

                if (isset($chuandaura) && null != $chuandaura) {
                    foreach ($chuandaura as $valueCdr) {
                        $valueCdrParts = explode('_', $valueCdr);

                        if ($valueCdrParts[0] == $valueDataDghp[3]) {
                            $cdrHocphan .= $valueCdrParts[1] . '_';
                        }
                    }
                    $cdrHocphan = rtrim($cdrHocphan, '_');
                }

                DB::table('table_danhgiahocphan')->insert([
                    'phuongphapdanhgia' => $valueDataDghp[0],
                    'trongsobaidanhgia' => $valueDataDghp[1],
                    'id_baidanhgia' => $valueDataDghp[3],
                    'id_baidanhgia_parent' => $valueDataDghp[2],
                    'id_hocphan' => $idHocphan,
                    'khungchuongtrinh' => $khungchuongtrinh,
                    'cdr_hocphan' => $cdrHocphan,
                ]);
            }
        }

        return $khungchuongtrinh;
    }

    public function updateGradingPlan($idDecuong, GradingPlanDTO $dto)
    {
        $trongSoThanhPhan = $dto->trong_so_thanh_phan;
        $dataDghp = $this->array_2d($dto->bai_danh_gia, 4);

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        DB::table('table_danhgiahocphan')->where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();

        DB::table('table_trongso_hp')->where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();

        $chuandaura = $dto->chuan_dau_ra;

        $trongsothanhphan1 = $dto->trong_so_thanh_phan_1;
        $trongsothanhphan2 = $dto->trong_so_thanh_phan_2;
        $trongsothanhphan3 = $dto->trong_so_thanh_phan_3;
        $trongsothanhphan4 = $dto->trong_so_thanh_phan_4;

        DB::table('table_trongso_hp')->insert([
            ['id_hp' => $idHocphan, 'id_trongso' => 1, 'trongso' => $trongsothanhphan1 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
            ['id_hp' => $idHocphan, 'id_trongso' => 2, 'trongso' => $trongsothanhphan2 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
            ['id_hp' => $idHocphan, 'id_trongso' => 3, 'trongso' => $trongsothanhphan3 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
            ['id_hp' => $idHocphan, 'id_trongso' => 4, 'trongso' => $trongsothanhphan4 / 100, 'trangthai' => 0, 'khungchuongtrinh' => $khungchuongtrinh],
        ]);

        if (null != $dataDghp) {
            foreach ($dataDghp as $valueDataDghp) {
                $cdrHocphan = '';

                if (isset($chuandaura) && null != $chuandaura) {
                    foreach ($chuandaura as $valueCdr) {
                        $valueCdrParts = explode('_', $valueCdr);

                        if ($valueCdrParts[0] == $valueDataDghp[3]) {
                            $cdrHocphan .= $valueCdrParts[1] . '_';
                        }
                    }
                    $cdrHocphan = rtrim($cdrHocphan, '_');
                }

                DB::table('table_danhgiahocphan')->insert([
                    'phuongphapdanhgia' => $valueDataDghp[0],
                    'trongsobaidanhgia' => $valueDataDghp[1],
                    'id_baidanhgia' => $valueDataDghp[3],
                    'id_baidanhgia_parent' => $valueDataDghp[2],
                    'id_hocphan' => $idHocphan,
                    'khungchuongtrinh' => $khungchuongtrinh,
                    'cdr_hocphan' => $cdrHocphan,
                ]);
            }
        }

        return $khungchuongtrinh;
    }

    public function storeTeachingPlan($idDecuong, TeachingPlanDTO $dto)
    {
        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $keHoachGiangDay = $dto->ke_hoach_giang_day;
        $dataKhgd = $this->array_2d($dto->ke_hoach_giang_day, 3);

        $dataKhgdThuchanh = $this->array_2d($dto->ke_hoach_giang_day_thuchanh, 3);

        $baiDanhGia = $dto->bai_danh_gia;
        $chuanDauRa = $dto->chuan_dau_ra;

        $baiDanhGiaThuchanh = $dto->bai_danh_gia_thuchanh;
        $chuanDauRaThuchanh = $dto->chuan_dau_ra_thuchanh;

        if (isset($dataKhgd) && null != $dataKhgd) {
            $buoiLt = 1;

            foreach ($dataKhgd as $valueDataKhgd) {
                $vlKhgd0 = $this->tach_hop_khgd($valueDataKhgd[0]);
                $vlKhgd1 = $this->tach_hop_khgd($valueDataKhgd[1]);

                // Step 1: Create lesson content in table_hocphan_noidung
                $bdg = '';
                if (isset($baiDanhGia) && null != $baiDanhGia) {
                    foreach ($baiDanhGia as $valueBdg) {
                        $valueBdg = explode('_', $valueBdg);
                        if ($valueBdg[0] == $valueDataKhgd[2]) {
                            $bdg .= $valueBdg[1] . '_';
                        }
                    }
                    $bdg = rtrim($bdg, '_');
                }

                $cdr = '';
                if (isset($chuanDauRa) && null != $chuanDauRa) {
                    foreach ($chuanDauRa as $valueCdr) {
                        $valueCdr = explode('_', $valueCdr);
                        if ($valueCdr[0] == $valueDataKhgd[2]) {
                            $cdr .= $valueCdr[1] . '_';
                        }
                    }
                    $cdr = rtrim($cdr, '_');
                }

                $noidung = new HocphanNoidung();
                $noidung->buoi = $buoiLt;
                $noidung->noidung_chuong = $vlKhgd0;
                $noidung->hoatdongdayhoc = $vlKhgd1;
                $noidung->baidanhgia = $bdg;
                $noidung->cdrhocphan = $cdr;
                $noidung->id_hocphan = $idHocphan;
                $noidung->thuochocphan = '0';
                $noidung->save();

                // Step 2: Create ĐCCT mapping
                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidung->id,
                    'khungchuongtrinh_id' => $khungchuongtrinh,
                    'id_hocphan' => $idHocphan,
                    'cdrhocphan' => $cdr,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $buoiLt++;
            }
        }

        if (isset($dataKhgdThuchanh) && null != $dataKhgdThuchanh) {
            $buoiTh = 1;

            foreach ($dataKhgdThuchanh as $valueDataKhgdThuchanh) {
                $vlKhgdThuchanh0 = $this->tach_hop_khgd($valueDataKhgdThuchanh[0]);
                $vlKhgdThuchanh1 = $this->tach_hop_khgd($valueDataKhgdThuchanh[1]);

                $bdgThuchanh = '';
                if (isset($baiDanhGiaThuchanh) && null != $baiDanhGiaThuchanh) {
                    foreach ($baiDanhGiaThuchanh as $valueBdgThuchanh) {
                        $valueBdgThuchanh = explode('_', $valueBdgThuchanh);
                        if ($valueBdgThuchanh[0] == $valueDataKhgdThuchanh[2]) {
                            $bdgThuchanh .= $valueBdgThuchanh[1] . '_';
                        }
                    }
                    $bdgThuchanh = rtrim($bdgThuchanh, '_');
                }

                $cdrThuchanh = '';
                if (isset($chuanDauRaThuchanh) && null != $chuanDauRaThuchanh) {
                    foreach ($chuanDauRaThuchanh as $valueCdrThuchanh) {
                        $valueCdrThuchanh = explode('_', $valueCdrThuchanh);
                        if ($valueCdrThuchanh[0] == $valueDataKhgdThuchanh[2]) {
                            $cdrThuchanh .= $valueCdrThuchanh[1] . '_';
                        }
                    }
                    $cdrThuchanh = rtrim($cdrThuchanh, '_');
                }

                $noidungTh = new HocphanNoidung();
                $noidungTh->buoi = $buoiTh;
                $noidungTh->noidung_chuong = $vlKhgdThuchanh0;
                $noidungTh->hoatdongdayhoc = $vlKhgdThuchanh1;
                $noidungTh->baidanhgia = $bdgThuchanh;
                $noidungTh->cdrhocphan = $cdrThuchanh;
                $noidungTh->id_hocphan = $idHocphan;
                $noidungTh->thuochocphan = '1';
                $noidungTh->save();

                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidungTh->id,
                    'khungchuongtrinh_id' => $khungchuongtrinh,
                    'id_hocphan' => $idHocphan,
                    'cdrhocphan' => $cdrThuchanh,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $buoiTh++;
            }
        }

        return $khungchuongtrinh;
    }

    public function updateTeachingPlan($idDecuong, TeachingPlanDTO $dto)
    {
        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $keHoachGiangDay = $dto->ke_hoach_giang_day;
        $dataKhgd = $this->array_2d($dto->ke_hoach_giang_day, 3);

        $dataKhgdThuchanh = $this->array_2d($dto->ke_hoach_giang_day_thuchanh, 3);

        $baiDanhGia = $dto->bai_danh_gia;
        $chuanDauRa = $dto->chuan_dau_ra;

        $baiDanhGiaThuchanh = $dto->bai_danh_gia_thuchanh;
        $chuanDauRaThuchanh = $dto->chuan_dau_ra_thuchanh;

        // Delete ĐCCT mappings (new table)
        DB::table('table_decuongchitiet_noidunggiangday')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh_id', $khungchuongtrinh)
            ->delete();

        if (isset($dataKhgd) && null != $dataKhgd) {
            $buoiLt = 1;

            foreach ($dataKhgd as $valueDataKhgd) {
                $vlKhgd0 = $this->tach_hop_khgd($valueDataKhgd[0]);
                $vlKhgd1 = $this->tach_hop_khgd($valueDataKhgd[1]);

                // Step 1: Create lesson content
                $bdg = '';
                if (isset($baiDanhGia) && null != $baiDanhGia) {
                    foreach ($baiDanhGia as $valueBdg) {
                        $valueBdg = explode('_', $valueBdg);
                        if ($valueBdg[0] == $valueDataKhgd[2]) {
                            $bdg .= $valueBdg[1] . '_';
                        }
                    }
                    $bdg = rtrim($bdg, '_');
                }

                $cdr = '';
                if (isset($chuanDauRa) && null != $chuanDauRa) {
                    foreach ($chuanDauRa as $valueCdr) {
                        $valueCdr = explode('_', $valueCdr);
                        if ($valueCdr[0] == $valueDataKhgd[2]) {
                            $cdr .= $valueCdr[1] . '_';
                        }
                    }
                    $cdr = rtrim($cdr, '_');
                }

                $noidung = new HocphanNoidung();
                $noidung->buoi = $buoiLt;
                $noidung->noidung_chuong = $vlKhgd0;
                $noidung->hoatdongdayhoc = $vlKhgd1;
                $noidung->baidanhgia = $bdg;
                $noidung->cdrhocphan = $cdr;
                $noidung->id_hocphan = $idHocphan;
                $noidung->thuochocphan = '0';
                $noidung->save();

                // Step 2: Create ĐCCT mapping
                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidung->id,
                    'khungchuongtrinh_id' => $khungchuongtrinh,
                    'id_hocphan' => $idHocphan,
                    'cdrhocphan' => $cdr,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $buoiLt++;
            }
        }

        if (isset($dataKhgdThuchanh) && null != $dataKhgdThuchanh) {
            $buoiTh = 1;

            foreach ($dataKhgdThuchanh as $valueDataKhgdThuchanh) {
                $vlKhgdThuchanh0 = $this->tach_hop_khgd($valueDataKhgdThuchanh[0]);
                $vlKhgdThuchanh1 = $this->tach_hop_khgd($valueDataKhgdThuchanh[1]);

                $bdgThuchanh = '';
                if (isset($baiDanhGiaThuchanh) && null != $baiDanhGiaThuchanh) {
                    foreach ($baiDanhGiaThuchanh as $valueBdgThuchanh) {
                        $valueBdgThuchanh = explode('_', $valueBdgThuchanh);
                        if ($valueBdgThuchanh[0] == $valueDataKhgdThuchanh[2]) {
                            $bdgThuchanh .= $valueBdgThuchanh[1] . '_';
                        }
                    }
                    $bdgThuchanh = rtrim($bdgThuchanh, '_');
                }

                $cdrThuchanh = '';
                if (isset($chuanDauRaThuchanh) && null != $chuanDauRaThuchanh) {
                    foreach ($chuanDauRaThuchanh as $valueCdrThuchanh) {
                        $valueCdrThuchanh = explode('_', $valueCdrThuchanh);
                        if ($valueCdrThuchanh[0] == $valueDataKhgdThuchanh[2]) {
                            $cdrThuchanh .= $valueCdrThuchanh[1] . '_';
                        }
                    }
                    $cdrThuchanh = rtrim($cdrThuchanh, '_');
                }

                $noidungTh = new HocphanNoidung();
                $noidungTh->buoi = $buoiTh;
                $noidungTh->noidung_chuong = $vlKhgdThuchanh0;
                $noidungTh->hoatdongdayhoc = $vlKhgdThuchanh1;
                $noidungTh->baidanhgia = $bdgThuchanh;
                $noidungTh->cdrhocphan = $cdrThuchanh;
                $noidungTh->id_hocphan = $idHocphan;
                $noidungTh->thuochocphan = '1';
                $noidungTh->save();

                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidungTh->id,
                    'khungchuongtrinh_id' => $khungchuongtrinh,
                    'id_hocphan' => $idHocphan,
                    'cdrhocphan' => $cdrThuchanh,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $buoiTh++;
            }
        }

        return $khungchuongtrinh;
    }

    public function getEditGradingPlan($idDecuong)
    {
        $allCdr = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->get();

        $allTpdg = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();
        $allTpdgChild = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', '!=', 0)->get();

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $allDanhgiahocphan = DB::table('table_danhgiahocphan')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)->get();

        foreach ($allTpdgChild as $value) {
            foreach ($allTpdg as $value2) {
                if ($value2->id == $value->id_baidanhgia) {
                    $value->parent = $value2->ten_thanhphandanhgia;
                }
            }
        }
        $lenght = count($allTpdgChild);

        for ($i = 0; $i < $lenght; $i++) {
            $temp = $allTpdgChild[$i];

            for ($k = $i + 1; $k < $lenght; $k++) {
                if ($allTpdgChild[$k]->id_baidanhgia == $temp->id_baidanhgia) {
                    $temp->has_child = 1;
                    $allTpdgChild[$i + 1]->child = 1;
                    $temp->has_child_exits = 1;
                    $allTpdgChild[$i + 1]->has_child_exits = 1;
                    break;
                }
            }

            if (!isset($temp->has_child_exits)) {
                $temp->has_child_exits = 0;
            }
        }

        $allTrongsothanhphan = DB::table('table_trongso_hp')->where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->get();

        foreach ($allTpdg as $vlAllTpdg) {
            $vlAllTpdg->has_id_tstp = 0;

            foreach ($allTrongsothanhphan as $vlAllTrongsothanhphan) {
                if ($vlAllTpdg->id == $vlAllTrongsothanhphan->id_trongso) {
                    $vlAllTpdg->has_id_tstp = 1;
                    $vlAllTpdg->trongso = $vlAllTrongsothanhphan->trongso;
                    break;
                } else {
                    $vlAllTpdg->has_id_tstp = 0;
                }
            }
        }

        $arrayChuandaura = [];

        foreach ($allDanhgiahocphan as $vlDghpCdr) {
            $vlDghpCdr->cdr_hocphan = explode('_', $vlDghpCdr->cdr_hocphan);

            foreach ($vlDghpCdr->cdr_hocphan as $value) {
                $arrayChuandaura[] = $value;
            }
        }

        $sttCdr = 1;

        foreach ($allCdr as $vl) {
            $vl->has_cdr = 0;
            $vl->stt = $sttCdr;

            for ($i = 0; $i < count($arrayChuandaura); $i++) {
                if ($arrayChuandaura[$i] == $sttCdr) {
                    $vl->has_cdr = 1;
                }
            }
            $sttCdr++;
        }

        foreach ($allTpdgChild as $valueResult) {
            $valueResult->has_exits = 0;

            foreach ($allDanhgiahocphan as $valueResult2) {
                if ($valueResult->id == $valueResult2->id_baidanhgia) {
                    $valueResult->phuongphapdanhgia = $valueResult2->phuongphapdanhgia;
                    $valueResult->trongsobaidanhgia = $valueResult2->trongsobaidanhgia;
                    $valueResult->cdr_hocphan = $valueResult2->cdr_hocphan;
                    $valueResult->has_exits = 1;
                }
            }
        }

        foreach ($allTpdgChild as $value) {
            foreach ($allTpdg as $value2) {
                if ($value->parent == $value2->ten_thanhphandanhgia) {
                    if (isset($value2->trongso)) {
                        $value->trongso = $value2->trongso;
                    }
                }
            }
        }

        return [
            'all_cdr' => $allCdr,
            'all_tpdg' => $allTpdg,
            'all_tpdg_child' => $allTpdgChild,
            'all_danhgiahocphan' => $allDanhgiahocphan,
            'all_trongsothanhphan' => $allTrongsothanhphan,
            'array_chuandaura' => $arrayChuandaura,
        ];
    }

    public function getEditTeachingPlan($idDecuong)
    {
        $allCdr = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->get();

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $allDghp = DB::table('table_danhgiahocphan')->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')->where('table_danhgiahocphan.id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->get();

        $allTrongso = DB::table('table_trongso_hp')->where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->get();

        $allBaidanhgia = [];

        foreach ($allDghp as $vlDghpBdg) {
            $allBaidanhgia[] = $vlDghpBdg->id_baidanhgia_parent;
            $vlDghpBdg->cdr_hocphan = explode('_', $vlDghpBdg->cdr_hocphan);
        }

        $dghpParent = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();

        foreach ($allDghp as $valueChild) {
            foreach ($dghpParent as $valueParent) {
                if ($valueChild->id_baidanhgia_parent == $valueParent->id) {
                    $valueChild->ten_thanhphandanhgia_parent = $valueParent->ten_thanhphandanhgia;
                }
            }
        }

        $len = count($allDghp);

        for ($i = 0; $i < $len; $i++) {
            $temp = $allDghp[$i];
            $j = $i;

            for ($k = 0; $k < $len; $k++) {
                if ($k != $j) {
                    if ($temp->id_baidanhgia_parent == $allDghp[$k]->id_baidanhgia_parent) {
                        $allDghp[$k - 1]->id_baidanhgia_parent = 100;
                        $allDghp[$k - 1]->Level = 0;
                        $allDghp[$k]->id_baidanhgia_parent = 111;
                        $allDghp[$k]->Level = 1;
                    }
                }
            }
        }

        $baidanhgia = [];
        $i = 1;

        foreach ($allDghp as $vlBdg) {
            if (isset($vlBdg->Level)) {
                if (1 == $vlBdg->Level) {
                    $baidanhgia[] = 'A' . $i . '.2';
                    $i++;
                } else {
                    $baidanhgia[] = 'A' . $i . '.1';
                }
            } else {
                $baidanhgia[] = 'A' . $i . '.1';
                $i++;
            }
        }

        $allEditKhgd = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $idHocphan)
            ->where('thuochocphan', '0')
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->orderBy('buoi', 'ASC')
            ->get();

        $allEditKhgdThuchanh = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $idHocphan)
            ->where('thuochocphan', '1')
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->orderBy('buoi', 'ASC')
            ->get();

        foreach ($allEditKhgd as $valueAllEditKhgd) {
            $valueAllEditKhgd->noidung_chuong = $this->tach_khgd($valueAllEditKhgd->noidung_chuong);
            $valueAllEditKhgd->hoatdongdayhoc = $this->tach_khgd($valueAllEditKhgd->hoatdongdayhoc);
            $valueAllEditKhgd->baidanhgia = explode('_', $valueAllEditKhgd->baidanhgia);
            $valueAllEditKhgd->cdrhocphan = explode('_', $valueAllEditKhgd->cdrhocphan);
        }

        foreach ($allEditKhgdThuchanh as $valueAllEditKhgdThuchanh) {
            $valueAllEditKhgdThuchanh->noidung_chuong = $this->tach_khgd($valueAllEditKhgdThuchanh->noidung_chuong);
            $valueAllEditKhgdThuchanh->hoatdongdayhoc = $this->tach_khgd($valueAllEditKhgdThuchanh->hoatdongdayhoc);
            $valueAllEditKhgdThuchanh->baidanhgia = explode('_', $valueAllEditKhgdThuchanh->baidanhgia);
            $valueAllEditKhgdThuchanh->cdrhocphan = explode('_', $valueAllEditKhgdThuchanh->cdrhocphan);
        }

        return [
            'all_cdr' => $allCdr,
            'all_dghp' => $allDghp,
            'baidanhgia' => $baidanhgia,
            'all_edit_khgd' => $allEditKhgd,
            'all_edit_khgd_thuchanh' => $allEditKhgdThuchanh,
            'all_trongso' => $allTrongso,
        ];
    }

    public function getGradingPlan($idDecuong)
    {
        $allCdr = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->get();

        $allTpdg = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();
        $allTpdgChild = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', '!=', 0)->get();

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        foreach ($allTpdgChild as $value) {
            foreach ($allTpdg as $value2) {
                if ($value2->id == $value->id_baidanhgia) {
                    $value->parent = $value2->ten_thanhphandanhgia;
                }
            }
        }
        $lenght = count($allTpdgChild);

        for ($i = 0; $i < $lenght; $i++) {
            $temp = $allTpdgChild[$i];

            for ($k = $i + 1; $k < $lenght; $k++) {
                if ($allTpdgChild[$k]->id_baidanhgia == $temp->id_baidanhgia) {
                    $temp->has_child = 1;
                    $allTpdgChild[$i + 1]->child = 1;
                    $temp->has_child_exits = 1;
                    $allTpdgChild[$i + 1]->has_child_exits = 1;
                    break;
                }
            }

            if (!isset($temp->has_child_exits)) {
                $temp->has_child_exits = 0;
            }
        }

        $allTrongsothanhphan = DB::table('table_trongso_hp')->where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->get();

        foreach ($allTpdg as $vlAllTpdg) {
            $vlAllTpdg->has_id_tstp = 0;

            foreach ($allTrongsothanhphan as $vlAllTrongsothanhphan) {
                if ($vlAllTpdg->id == $vlAllTrongsothanhphan->id_trongso) {
                    $vlAllTpdg->has_id_tstp = 1;
                    $vlAllTpdg->trongso = $vlAllTrongsothanhphan->trongso;
                    break;
                } else {
                    $vlAllTpdg->has_id_tstp = 0;
                }
            }
        }

        foreach ($allTpdgChild as $value) {
            foreach ($allTpdg as $value2) {
                if ($value->parent == $value2->ten_thanhphandanhgia) {
                    if (isset($value2->trongso)) {
                        $value->trongso = $value2->trongso;
                    }
                }
            }
        }

        return [
            'all_cdr' => $allCdr,
            'all_tpdg' => $allTpdg,
            'all_tpdg_child' => $allTpdgChild,
            'all_trongsothanhphan' => $allTrongsothanhphan,
        ];
    }

    public function getTeachingPlan($idDecuong)
    {
        $allCdr = DB::table('table_chuandaura_monhoc')->where('id_decuong', $idDecuong)->get();

        $decuongDghp = DB::table('table_decuongchitiet')->select('id_hocphan')->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;

        $allDghp = DB::table('table_danhgiahocphan')->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')->where('table_danhgiahocphan.id_hocphan', $idHocphan)->get();

        $allTrongso = DB::table('table_trongso_hp')->where('id_hp', $idHocphan)->get();

        $allBaidanhgia = [];

        foreach ($allDghp as $vlDghpBdg) {
            $allBaidanhgia[] = $vlDghpBdg->id_baidanhgia_parent;
            $vlDghpBdg->cdr_hocphan = explode('_', $vlDghpBdg->cdr_hocphan);
        }

        $dghpParent = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();

        foreach ($allDghp as $valueChild) {
            foreach ($dghpParent as $valueParent) {
                if ($valueChild->id_baidanhgia_parent == $valueParent->id) {
                    $valueChild->ten_thanhphandanhgia_parent = $valueParent->ten_thanhphandanhgia;
                }
            }
        }

        $len = count($allDghp);

        for ($i = 0; $i < $len; $i++) {
            $temp = $allDghp[$i];
            $j = $i;

            for ($k = 0; $k < $len; $k++) {
                if ($k != $j) {
                    if ($temp->id_baidanhgia_parent == $allDghp[$k]->id_baidanhgia_parent) {
                        $allDghp[$k - 1]->id_baidanhgia_parent = 100;
                        $allDghp[$k - 1]->Level = 0;
                        $allDghp[$k]->id_baidanhgia_parent = 111;
                        $allDghp[$k]->Level = 1;
                    }
                }
            }
        }

        $baidanhgia = [];
        $i = 1;

        foreach ($allDghp as $vlBdg) {
            if (isset($vlBdg->Level)) {
                if (1 == $vlBdg->Level) {
                    $baidanhgia[] = 'A' . $i . '.2';
                    $i++;
                } else {
                    $baidanhgia[] = 'A' . $i . '.1';
                }
            } else {
                $baidanhgia[] = 'A' . $i . '.1';
                $i++;
            }
        }

        return [
            'all_cdr' => $allCdr,
            'all_dghp' => $allDghp,
            'baidanhgia' => $baidanhgia,
            'all_trongso' => $allTrongso,
        ];
    }

    /**
     * @param string $string
     * @return string
     */
    public function tach_khgd($string)
    {
        $tach = explode('_', $string);
        $gop = '';

        for ($i = 0; $i < count($tach); $i++) {
            $gop .= trim($tach[$i]) . "\n";
        }

        $result = rtrim($gop, "\n");

        return $result;
    }

    /**
     * @param string $string
     * @return string
     */
    public function tach_hop_khgd($string)
    {
        $tach = explode("\n", $string);
        $gop = '';

        for ($i = 0; $i < count($tach); $i++) {
            $gop .= trim($tach[$i]) . '_';
        }

        $result = rtrim($gop, '_');

        return $result;
    }

    /**
     * @param array $array
     * @param int $colCount
     * @return array|false
     */
    public function array_2d($array, $colCount = 2)
    {
        $result = false;

        if (!empty($array) && is_array($array)) {
            $rowCount = (int)ceil(count($array) / $colCount);
            $pointer = 0;

            for ($row = 0; $row < $rowCount; $row++) {
                for ($col = 0; $col < $colCount; $col++) {
                    if (isset($array[$pointer])) {
                        $result[$row][$col] = $array[$pointer];
                    }
                    $pointer++;
                }
            }
        }

        return $result;
    }

    public function storeHocPhanKCT($request)
    {
        $data = $request->all();

        // Validate required fields
        if (empty($data['id_ten_hoc_phan']) || empty($data['khungchuongtrinh'])) {
            return false;
        }

        $kctCheck = DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_hocphan', $data['id_ten_hoc_phan'])
            ->where('id_khung', $data['khungchuongtrinh'])
            ->first();

        if ($kctCheck) {
            return false;
        }

        $allKct = DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $data['khungchuongtrinh'])
            ->where('hocky', $data['hocky'])
            ->orderBy('stt', 'DESC')
            ->first();

        $oldStt = $allKct ? $allKct->stt : 0;

        $rsListHptt = $this->formatList($request->list_id_hptt);
        $rsListHptq = $this->formatList($request->list_id_hptq);
        $rsListHpht = $this->formatList($request->list_id_hpht);
        $rsListHpsh = $this->formatList($request->list_id_hpsh);

        // tuchon comes from a multiple select → may be array; take first value
        $tuchon = $data['tuchon'];
        if (is_array($tuchon)) {
            $tuchon = (int)($tuchon[0] ?? 0);
        } else {
            $tuchon = (int)$tuchon;
        }

        DB::table('table_khungchuongtrinh_hocphan')->insert([
            'stt' => $oldStt + 1,
            'hocky' => $data['hocky'],
            'id_khung' => $data['khungchuongtrinh'],
            'id_hocphan' => $data['id_ten_hoc_phan'],
            'id_hocphan_thaythe' => $rsListHptt,
            'tienquyet' => $rsListHptq,
            'hoctruoc' => $rsListHpht,
            'songhanh' => $rsListHpsh,
            'tuchon' => $tuchon,
        ]);

        return $data['khungchuongtrinh'];
    }

    public function getEditHocPhanKCT($idKctHp)
    {
        $allKct = DB::table('table_hocphan')
            ->Join('table_khungchuongtrinh_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', '=', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id', $idKctHp)
            ->first();

        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();

        return [
            'all_kct' => $allKct,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'list_hptt' => $this->getHocPhanList($allKct->id_hocphan_thaythe),
            'list_hptq' => $this->getHocPhanList($allKct->tienquyet),
            'list_hpht' => $this->getHocPhanList($allKct->hoctruoc),
            'list_hpsh' => $this->getHocPhanList($allKct->songhanh),
        ];
    }

    public function updateHocPhanKCT($idKctHp, $request)
    {
        $data = $request->all();

        $rsListHptt = $this->formatList($request->list_id_hptt);
        $rsListHptq = $this->formatList($request->list_id_hptq);
        $rsListHpht = $this->formatList($request->list_id_hpht);
        $rsListHpsh = $this->formatList($request->list_id_hpsh);

        DB::table('table_khungchuongtrinh_hocphan')->where('id', $idKctHp)->update([
            'hocky' => $data['hocky'],
            'id_khung' => $data['khungchuongtrinh'],
            'id_hocphan' => $data['id_ten_hoc_phan'],
            'id_hocphan_thaythe' => $rsListHptt,
            'tienquyet' => $rsListHptq,
            'hoctruoc' => $rsListHpht,
            'songhanh' => $rsListHpsh,
            'tuchon' => (int)$data['tuchon'],
        ]);

        return true;
    }

    public function deleteHocPhanKCT($idKctHp, $idKhung)
    {
        return DB::update('DELETE FROM table_khungchuongtrinh_hocphan WHERE id_khung = ? AND id_hocphan = ?', [$idKhung, $idKctHp]);
    }

    private function formatList($list)
    {
        if (isset($list) && null != $list) {
            return rtrim(implode('_', $list), '_');
        }

        return null;
    }

    private function getHocPhanList($field)
    {
        $list = [];

        if (isset($field) && null != $field) {
            $ids = explode('_', $field);

            foreach ($ids as $id) {
                $hp = DB::table('table_hocphan')->where('id', $id)->first();

                if ($hp) {
                    $list[] = [
                        'id_hp' => $hp->id,
                        'ten_hp' => $hp->tenhocphan,
                    ];
                }
            }
        }

        return $list;
    }

    public function storeTeachingPlanThugon(TeachingPlanThugonDTO $dto)
    {
        $dataKhgd = $this->array_2d($dto->ke_hoach_giang_day, 2);
        $dataKhgdThuchanh = $this->array_2d($dto->ke_hoach_giang_day_thuchanh, 2);

        if (isset($dataKhgd) && null != $dataKhgd) {
            $buoiLt = 1;

            foreach ($dataKhgd as $valueDataKhgd) {
                $noidung = new HocphanNoidung();
                $noidung->buoi = $buoiLt;
                $noidung->noidung_chuong = $this->tach_hop_khgd($valueDataKhgd[0]);
                $noidung->id_hocphan = $dto->id_hocphan;
                $noidung->thuochocphan = '0';
                $noidung->save();

                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidung->id,
                    'khungchuongtrinh_id' => $dto->id_khung,
                    'id_hocphan' => $dto->id_hocphan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $buoiLt++;
            }
        }

        if (isset($dataKhgdThuchanh) && null != $dataKhgdThuchanh) {
            $buoiTh = 1;

            foreach ($dataKhgdThuchanh as $valueDataKhgdThuchanh) {
                $noidungTh = new HocphanNoidung();
                $noidungTh->buoi = $buoiTh;
                $noidungTh->noidung_chuong = $this->tach_hop_khgd($valueDataKhgdThuchanh[0]);
                $noidungTh->id_hocphan = $dto->id_hocphan;
                $noidungTh->thuochocphan = '1';
                $noidungTh->save();

                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidungTh->id,
                    'khungchuongtrinh_id' => $dto->id_khung,
                    'id_hocphan' => $dto->id_hocphan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $buoiTh++;
            }
        }

        return $dto->id_khung;
    }

    public function getEditTeachingPlanThugon($idHocphan, $idKhung)
    {
        $tenHocphan = DB::table('table_hocphan')->where('id', $idHocphan)->first()->tenhocphan;
        $tenKhungchuongtrinh = DB::table('table_khungchuongtrinh')->where('id', $idKhung)->first()->tenkhungchuongtrinh;

        $allEditKhgd = DB::table('table_decuongchitiet_noidunggiangday as m')
            ->join('table_hocphan_noidung as n', 'm.hocphan_noidung_id', '=', 'n.id')
            ->where('m.id_hocphan', $idHocphan)
            ->where('m.khungchuongtrinh_id', $idKhung)
            ->where('n.thuochocphan', 0)
            ->orderBy('m.buoi', 'ASC')
            ->select('n.*', 'm.buoi as dcct_buoi', 'm.cdrhocphan as dcct_cdrhocphan')
            ->get();

        $allEditKhgdThuchanh = DB::table('table_decuongchitiet_noidunggiangday as m')
            ->join('table_hocphan_noidung as n', 'm.hocphan_noidung_id', '=', 'n.id')
            ->where('m.id_hocphan', $idHocphan)
            ->where('m.khungchuongtrinh_id', $idKhung)
            ->where('n.thuochocphan', 1)
            ->orderBy('m.buoi', 'ASC')
            ->select('n.*', 'm.buoi as dcct_buoi', 'm.cdrhocphan as dcct_cdrhocphan')
            ->get();

        foreach ($allEditKhgd as $value) {
            $value->noidung_chuong = $this->tach_khgd($value->noidung_chuong);
        }

        foreach ($allEditKhgdThuchanh as $value) {
            $value->noidung_chuong = $this->tach_khgd($value->noidung_chuong);
        }
        // Available lesson content for selection
        $availableNoidungLt = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $idHocphan)
            ->where('thuochocphan', '0')
            ->orderBy('buoi', 'ASC')
            ->get();

        $availableNoidungTh = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $idHocphan)
            ->where('thuochocphan', '1')
            ->orderBy('buoi', 'ASC')
            ->get();

        return [
            'id_hocphan' => $idHocphan,
            'id_khung' => $idKhung,
            'ten_hocphan' => $tenHocphan,
            'ten_khungchuongtrinh' => $tenKhungchuongtrinh,
            'all_edit_khgd' => $allEditKhgd,
            'all_edit_khgd_thuchanh' => $allEditKhgdThuchanh,
            'available_noidung_lt' => $availableNoidungLt,
            'available_noidung_th' => $availableNoidungTh,
        ];
    }

    public function updateTeachingPlanThugon(TeachingPlanThugonDTO $dto)
    {
        // Delete old ĐCCT mappings
        DB::table('table_decuongchitiet_noidunggiangday')
            ->where('id_hocphan', $dto->id_hocphan)
            ->where('khungchuongtrinh_id', $dto->id_khung)
            ->delete();

        $dataKhgd = $dto->ke_hoach_giang_day;
        $dataKhgdThuchanh = $dto->ke_hoach_giang_day_thuchanh;

        // ke_hoach_giang_day[] now contains hocphan_noidung IDs
        // buoi is stored on the mapping table, NOT on table_hocphan_noidung
        if (!empty($dataKhgd)) {
            $thuTu = 1;
            foreach ($dataKhgd as $noidungId) {
                if (empty($noidungId)) continue;

                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidungId,
                    'khungchuongtrinh_id' => $dto->id_khung,
                    'id_hocphan' => $dto->id_hocphan,
                    'buoi' => $thuTu,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $thuTu++;
            }
        }

        if (!empty($dataKhgdThuchanh)) {
            $thuTu = 1;
            foreach ($dataKhgdThuchanh as $noidungId) {
                if (empty($noidungId)) continue;

                DB::table('table_decuongchitiet_noidunggiangday')->insert([
                    'hocphan_noidung_id' => $noidungId,
                    'khungchuongtrinh_id' => $dto->id_khung,
                    'id_hocphan' => $dto->id_hocphan,
                    'buoi' => $thuTu,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $thuTu++;
            }
        }

        return $dto->id_khung;
    }

    public function getKnowledgeBlocks($idKhung)
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $allKhungchuongtrinh = $this->getCurriculumTree($allKhungchuongtrinh, 0);

        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc')->get();
        $allKhoiluongkienthuc = $this->getKnowledgeBlockTree($allKhoiluongkienthuc, 0);

        foreach ($allKhoiluongkienthuc as $valueAllKlkt) {
            $allHpKlkt = DB::table('table_khungchuongtrinh_hocphan')
                ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
                ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
                ->where('table_khungchuongtrinh_hocphan.khoikienthuc', $valueAllKlkt->id)
                ->get();

            foreach ($allHpKlkt as $valueAllHpKlkt) {
                $hpKlkt = new \stdClass();
                $hpKlkt->id_hocphan = $valueAllHpKlkt->id_hocphan;
                $hpKlkt->hocky = $valueAllHpKlkt->hocky;
                $hpKlkt->tenhocphan = $valueAllHpKlkt->tenhocphan;
                $hpKlkt->soTC = $valueAllHpKlkt->soTC;

                $valueAllKlkt->hp_klkt[] = $hpKlkt;
            }
        }

        return [
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'id_khung' => $idKhung,
            'all_khoiluongkienthuc' => $allKhoiluongkienthuc,
        ];
    }

    public function getMatrix($idKhung)
    {
        $chuandaura = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $idKhung)->get();
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.khungchuongtrinh', $idKhung)
            ->get();

        foreach ($allDecuong as $vlAllDecuong) {
            $allCdrChild = DB::table('table_chuandaura_monhoc')
                ->where('id_decuong', $vlAllDecuong->id_decuong)
                ->select('id_cdr_chung', DB::raw('count(*) as tong'))
                ->groupBy('id_cdr_chung')
                ->get();

            foreach ($allCdrChild as $vl) {
                $vlAllDecuong->PLO[] = $vl->id_cdr_chung . '_' . $this->Tunhien2Lama($vl->tong);
            }
        }

        return [
            'chuandaura' => $chuandaura,
            'all_decuong' => $allDecuong,
        ];
    }

    public function getStatistics()
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $allKhungchuongtrinh = $this->getCurriculumTree($allKhungchuongtrinh, 0);

        $allDecuong = DB::table('table_decuongchitiet')->get();

        foreach ($allKhungchuongtrinh as $value) {
            $kctHocphan = DB::table('table_khungchuongtrinh_hocphan')
                ->where('id_khung', $value->id)
                ->distinct()
                ->count();
            $value->tongsohocphan = $kctHocphan;

            $allKctHocphan = DB::table('table_khungchuongtrinh_hocphan')
                ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
                ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
                ->join('table_khoahoc', 'table_khungchuongtrinh.id_khoahoc', 'table_khoahoc.id')
                ->where('table_khungchuongtrinh_hocphan.id_khung', $value->id)
                ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
                ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC')
                ->get();

            $kctDcct = 0;
            $kctLtgd = 0;

            foreach ($allKctHocphan as $valueKctHocphan) {
                foreach ($allDecuong as $valueDecuong) {
                    if (
                        $valueKctHocphan->id_khung == $valueDecuong->khungchuongtrinh
                        && $valueKctHocphan->id_hocphan == $valueDecuong->id_hocphan
                    ) {
                        $valueKctHocphan->has_decuong = 1;
                        $kctDcct++;
                    }
                }

                $checkKhgd = DB::table('table_hocphan_noidung')
                    ->where('id_hocphan', $valueKctHocphan->id_hocphan)
                    ->where('khungchuongtrinh', $valueKctHocphan->id_khung)
                    ->get();

                if ($checkKhgd->count()) {
                    $valueKctHocphan->has_khgd = 1;
                    $kctLtgd++;
                }
            }

            $value->hocphanthieudecuong = $kctHocphan - $kctDcct;
            $value->hocphanthieukhgd = $kctHocphan - $kctLtgd;
        }

        return [
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
        ];
    }

    public function getStatisticsDetail($idKhung)
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $allKhungchuongtrinh = $this->getCurriculumTree($allKhungchuongtrinh, 0);

        $tenKhung = DB::table('table_khungchuongtrinh')->where('id', $idKhung)->first()->tenkhungchuongtrinh;

        $infoKct = [];

        $kctHocphan = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $idKhung)->distinct()->count();

        $allKctHocphan = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->join('table_khoahoc', 'table_khungchuongtrinh.id_khoahoc', 'table_khoahoc.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC')
            ->get();

        $allDecuong = DB::table('table_decuongchitiet')->get();

        $kctDcct = 0;
        $kctLtgd = 0;

        foreach ($allKctHocphan as $valueKctHocphan) {
            foreach ($allDecuong as $valueDecuong) {
                if (
                    $valueKctHocphan->id_khung == $valueDecuong->khungchuongtrinh
                    && $valueKctHocphan->id_hocphan == $valueDecuong->id_hocphan
                ) {
                    $valueKctHocphan->has_decuong = 1;
                    $kctDcct++;
                }
            }

            $checkKhgd = DB::table('table_hocphan_noidung')
                ->where('id_hocphan', $valueKctHocphan->id_hocphan)
                ->where('khungchuongtrinh', $valueKctHocphan->id_khung)
                ->get();

            if ($checkKhgd->count()) {
                $valueKctHocphan->has_khgd = 1;
                $kctLtgd++;
            }
        }

        $infoKct['tongsohocphan'] = $kctHocphan;
        $infoKct['hocphanthieudecuong'] = $kctHocphan - $kctDcct;
        $infoKct['hocphanthieukhgd'] = $kctHocphan - $kctLtgd;

        return [
            'ten_khung' => $tenKhung,
            'info_kct' => $infoKct,
            'all_kct_hocphan' => $allKctHocphan,
        ];
    }

    public function getKnowledgeBlockTree($data, $parentId = 0, $level = 0)
    {
        $result = [];

        foreach ($data as $item) {
            if ($item->isKhoiluongkienthuc == $parentId) {
                $item->level = $level;
                $result[] = $item;
                $child = $this->getKnowledgeBlockTree($data, $item->id, $level + 1);

                if ($child) {
                    $item->hasChild = 1;
                    $result = array_merge($result, $child);
                }
            }
        }

        return $result;
    }

    public function getCurriculumTree($data, $parentId = 0, $level = 0)
    {
        $result = [];

        foreach ($data as $item) {
            if ($item->isKhungnangcao == $parentId) {
                $item->level = $level;
                $result[] = $item;
                $child = $this->getCurriculumTree($data, $item->id, $level + 1);
                $result = array_merge($result, $child);
            }
        }

        return $result;
    }

    public function Tunhien2Lama($number)
    {
        switch ($number) {
            case 1:
                return 'I';
            case 2:
                return 'II';
            case 3:
                return 'III';
            case 4:
                return 'IV';
            case 5:
                return 'V';
            case 6:
                return 'VI';
            case 7:
                return 'VII';
            case 8:
                return 'VIII';
            case 9:
                return 'IX';
            case 10:
                return 'X';
            case 11:
                return 'XI';
            case 12:
                return 'XII';
            case 13:
                return 'XIII';
            case 14:
                return 'XIV';
            case 15:
                return 'XV';
            case 16:
                return 'XVI';
            case 17:
                return 'XVII';
            case 18:
                return 'XVIII';
            case 19:
                return 'XIX';
            case 20:
                return 'XX';
            case 21:
                return 'XXI';
            case 22:
                return 'XXII';
            case 23:
                return 'XXIII';
            case 24:
                return 'XXIV';
            case 25:
                return 'XXV';
            case 26:
                return 'XXVI';
            case 27:
                return 'XXVII';
            case 28:
                return 'XXVIII';
            case 29:
                return 'XXIX';
            case 30:
                return 'XXX';
            default:
                return $number;
        }
    }

    public function getCurriculumCourseListData($idKhung)
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();

        $allKctHocphan = DB::table('table_hocphan')
            ->join('table_khungchuongtrinh_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', '=', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('hocky', 'ASC')
            ->orderBy('stt', 'ASC')
            ->get();

        $allKctHocphan2 = DB::table('table_hocphan')
            ->join('table_khungchuongtrinh_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', '=', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->select('hocky', DB::raw('count(*) as total'))
            ->groupBy('hocky')
            ->get();

        foreach ($allKctHocphan as $valueAllKctHocphan) {
            foreach ($allKctHocphan2 as $value) {
                if ($valueAllKctHocphan->hocky == $value->hocky) {
                    $valueAllKctHocphan->totalhocky = $value->total;
                }
            }

            $dsHocphanLienquan = '';

            if (null != $valueAllKctHocphan->tienquyet) {
                $idHptq = explode('_', $valueAllKctHocphan->tienquyet);

                foreach ($idHptq as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp && null != $hp->mahocphan) {
                        $dsHocphanLienquan .= '<p>' . $hp->mahocphan . '</p> <p class="dshp dshp-tq">(a), </p>';
                    }
                }
            }

            if (null != $valueAllKctHocphan->hoctruoc) {
                $idHpht = explode('_', $valueAllKctHocphan->hoctruoc);

                foreach ($idHpht as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp && null != $hp->mahocphan) {
                        $dsHocphanLienquan .= '<p>' . $hp->mahocphan . '</p> <p class="dshp dshp-ht">(b), </p>';
                    }
                }
            }

            if (null != $valueAllKctHocphan->songhanh) {
                $idHpsh = explode('_', $valueAllKctHocphan->songhanh);

                foreach ($idHpsh as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp && null != $hp->mahocphan) {
                        $dsHocphanLienquan .= '<p>' . $hp->mahocphan . '</p> <p class="dshp dshp-sh">(c), </p>';
                    }
                }
            }

            $valueAllKctHocphan->ds_hocphan_lienquan = $dsHocphanLienquan;
        }

        return [
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'id_khungchuongtrinh' => $idKhung,
            'all_kct_hocphan' => $allKctHocphan,
        ];
    }

    public function getCurriculumTeachingPlanData($idKhung)
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();

        $allKctHocphan = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->join('table_khoahoc', 'table_khungchuongtrinh.id_khoahoc', 'table_khoahoc.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC')
            ->get();

        $allDecuong = DB::table('table_decuongchitiet')->get();

        foreach ($allKctHocphan as $valueKctHocphan) {
            foreach ($allDecuong as $valueDecuong) {
                if (
                    $valueKctHocphan->id_khung == $valueDecuong->khungchuongtrinh
                    && $valueKctHocphan->id_hocphan == $valueDecuong->id_hocphan
                ) {
                    $valueKctHocphan->has_decuong = 1;
                    $valueKctHocphan->id_decuong = $valueDecuong->id_decuong;
                }
            }

            $checkKhgd = DB::table('table_decuongchitiet_noidunggiangday')
                ->where('id_hocphan', $valueKctHocphan->id_hocphan)
                ->where('khungchuongtrinh_id', $valueKctHocphan->id_khung)
                ->get();

            if ($checkKhgd->count()) {
                $valueKctHocphan->has_khgd = 1;
            }
        }

        return [
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'id_khungchuongtrinh' => $idKhung,
            'all_kct_hocphan' => $allKctHocphan,
        ];
    }

    public function getCurriculumSummaryData($idKhung)
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();

        $allKctHocphan = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->join('table_khoahoc', 'table_khungchuongtrinh.id_khoahoc', 'table_khoahoc.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC')
            ->get();

        $allDecuong = DB::table('table_decuongchitiet')->get();

        foreach ($allKctHocphan as $valueKctHocphan) {
            foreach ($allDecuong as $valueDecuong) {
                if (
                    $valueKctHocphan->id_khung == $valueDecuong->khungchuongtrinh
                    && $valueKctHocphan->id_hocphan == $valueDecuong->id_hocphan
                ) {
                    $valueKctHocphan->has_decuong = 1;
                    $valueKctHocphan->id_decuong = $valueDecuong->id_decuong;
                }
            }

            $checkKhgd = DB::table('table_decuongchitiet_noidunggiangday')
                ->where('id_hocphan', $valueKctHocphan->id_hocphan)
                ->where('khungchuongtrinh_id', $valueKctHocphan->id_khung)
                ->get();

            if ($checkKhgd->count()) {
                $valueKctHocphan->has_khgd = 1;
            }
        }

        foreach ($allKctHocphan as $valueAllKctHocphan) {
            $dsHocphanLienquan = '';

            if (null != $valueAllKctHocphan->tienquyet) {
                $idHptq = explode('_', $valueAllKctHocphan->tienquyet);

                foreach ($idHptq as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp && null != $hp->mahocphan) {
                        $dsHocphanLienquan .= '<p>' . $hp->mahocphan . '</p> <p class="dshp dshp-tq">(a), </p>';
                    }
                }
            }

            if (null != $valueAllKctHocphan->hoctruoc) {
                $idHpht = explode('_', $valueAllKctHocphan->hoctruoc);

                foreach ($idHpht as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp && null != $hp->mahocphan) {
                        $dsHocphanLienquan .= '<p>' . $hp->mahocphan . '</p> <p class="dshp dshp-ht">(b), </p>';
                    }
                }
            }

            if (null != $valueAllKctHocphan->songhanh) {
                $idHpsh = explode('_', $valueAllKctHocphan->songhanh);

                foreach ($idHpsh as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp && null != $hp->mahocphan) {
                        $dsHocphanLienquan .= '<p>' . $hp->mahocphan . '</p> <p class="dshp dshp-sh">(c), </p>';
                    }
                }
            }
            $valueAllKctHocphan->ds_hocphan_lienquan = $dsHocphanLienquan;
        }

        $allHocphanThaythe = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->where('table_khungchuongtrinh_hocphan.id_hocphan_thaythe', '!=', '')
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->get();

        foreach ($allHocphanThaythe as $valueAllHocphanThaythe) {
            $hocphanthaythe = DB::table('table_hocphan')
                ->where('id', $valueAllHocphanThaythe->id_hocphan_thaythe)
                ->first();

            if ($hocphanthaythe) {
                $valueAllHocphanThaythe->mahocphan_thaythe = $hocphanthaythe->mahocphan;
                $valueAllHocphanThaythe->tenhocphan_thaythe = $hocphanthaythe->tenhocphan;
                $valueAllHocphanThaythe->soTC_thaythe = $hocphanthaythe->soTC;
            }
        }

        return [
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'id_khungchuongtrinh' => $idKhung,
            'all_hocphan_thaythe' => $allHocphanThaythe,
            'all_kct_hocphan' => $allKctHocphan,
        ];
    }

    public function getDecuongListData($idKhoa, $idKhung)
    {
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $tenKhungchuongtrinh = DB::table('table_khungchuongtrinh')->where('id', $idKhung)->first()->tenkhungchuongtrinh;

        if (0 == $idKhoa) {
            $allDecuong = DB::table('table_decuongchitiet')
                ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
                ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
                ->where('table_decuongchitiet.khungchuongtrinh', $idKhung)
                ->get();
            $tenKhoa = '';
        } else {
            $allDecuong = DB::table('table_decuongchitiet')
                ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
                ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
                ->where('khoaphutrach', $idKhoa)
                ->where('table_decuongchitiet.khungchuongtrinh', $idKhung)
                ->get();
            $listDsKhoa = DB::table('table_khoa')->where('id', $idKhoa)->first();
            $tenKhoa = $listDsKhoa->tenKhoa;
        }

        $danhsachDanhgiahocphan = DB::table('table_danhgiahocphan')->select('id_hocphan')->where('khungchuongtrinh', $idKhung)->distinct()->get();
        $danhsachKehoachgiangday = DB::table('table_decuongchitiet_noidunggiangday')->select('id_hocphan')->where('khungchuongtrinh_id', $idKhung)->distinct()->get();

        foreach ($allDecuong as $valueAllDecuong) {
            $valueAllDecuong->has_dghp = 0;

            foreach ($danhsachDanhgiahocphan as $valueDsDghp) {
                if ($valueDsDghp->id_hocphan == $valueAllDecuong->id_hocphan) {
                    $valueAllDecuong->has_dghp = 1;
                    break;
                }
            }

            $valueAllDecuong->has_khgd = 0;

            foreach ($danhsachKehoachgiangday as $valueDsKhgd) {
                if ($valueDsKhgd->id_hocphan == $valueAllDecuong->id_hocphan) {
                    $valueAllDecuong->has_khgd = 1;
                    break;
                }
            }
        }

        return [
            'all_decuong' => $allDecuong,
            'ten_khoa' => $tenKhoa,
            'id_khoa' => $idKhoa,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'khungchuongtrinh' => $idKhung,
            'ten_khungchuongtrinh' => $tenKhungchuongtrinh,
        ];
    }

    public function getDecuongViewData($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_decuongchitiet.khoaphutrach', 'table_khoa.id')
            ->join('table_nganh', 'table_decuongchitiet.id_nganh', 'table_nganh.id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)->first();

        $listGvdc = [];

        if (null != $allDecuong->gv_daycung) {
            $idGvdc1 = explode('_', $allDecuong->gv_daycung);

            foreach ($idGvdc1 as $value) {
                $gv = DB::table('table_giangvien')->where('id', $value)->first();

                if ($gv) {
                    $listGvdc[] = $gv->hodem . ' ' . $gv->ten;
                }
            }
        }

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_decuong', $idDecuong)
            ->get();

        $decuongDghp = DB::table('table_decuongchitiet')->select('id_hocphan', 'khungchuongtrinh')->where('id_decuong', $idDecuong)->first();
        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $allDghp = DB::table('table_danhgiahocphan')
            ->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')
            ->where('table_danhgiahocphan.id_hocphan', $idHocphan)
            ->where('table_danhgiahocphan.khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allTrongso = DB::table('table_trongso_hp')
            ->where('id_hp', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        foreach ($allDghp as $vlDghpBdg) {
            $vlDghpBdg->cdr_hocphan = explode('_', $vlDghpBdg->cdr_hocphan);
        }

        $dghpParent = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();

        foreach ($allDghp as $valueChild) {
            foreach ($dghpParent as $valueParent) {
                if ($valueChild->id_baidanhgia_parent == $valueParent->id) {
                    $valueChild->ten_thanhphandanhgia_parent = $valueParent->ten_thanhphandanhgia;
                }
            }
        }

        $len = count($allDghp);

        for ($i = 0; $i < $len; $i++) {
            $temp = $allDghp[$i];

            for ($k = 0; $k < $len; $k++) {
                if ($k != $i) {
                    if ($temp->id_baidanhgia_parent == $allDghp[$k]->id_baidanhgia_parent) {
                        $allDghp[$k - 1]->id_baidanhgia_parent = 100;
                        $allDghp[$k - 1]->Level = 0;
                        $allDghp[$k]->id_baidanhgia_parent = 111;
                        $allDghp[$k]->Level = 1;
                    }
                }
            }
        }

        $baidanhgia = [];
        $idx = 1;

        foreach ($allDghp as $vlBdg) {
            if (isset($vlBdg->Level)) {
                if (1 == $vlBdg->Level) {
                    $baidanhgia[] = 'A' . $idx . '.2';
                    $idx++;
                } else {
                    $baidanhgia[] = 'A' . $idx . '.1';
                }
            } else {
                $baidanhgia[] = 'A' . $idx . '.1';
                $idx++;
            }
        }

        $allKehoachgiangdayLt = DB::table('table_hocphan_noidung')
            ->where('thuochocphan', '0')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allKehoachgiangdayTh = DB::table('table_hocphan_noidung')
            ->where('thuochocphan', '1')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        foreach ($allKehoachgiangdayLt as $vl) {
            $vl->noidung_chuong = explode('_', $vl->noidung_chuong);
            $vl->hoatdongdayhoc = explode('_', $vl->hoatdongdayhoc);
            $vl->cdrhocphan = explode('_', $vl->cdrhocphan);
            $vl->baidanhgia = explode('_', $vl->baidanhgia);
        }

        foreach ($allKehoachgiangdayTh as $vl) {
            $vl->noidung_chuong = explode('_', $vl->noidung_chuong);
            $vl->hoatdongdayhoc = explode('_', $vl->hoatdongdayhoc);
            $vl->cdrhocphan = explode('_', $vl->cdrhocphan);
            $vl->baidanhgia = explode('_', $vl->baidanhgia);
        }

        return [
            'all_decuong' => $allDecuong,
            'list_gvdc' => $listGvdc,
            'all_cdr' => $allCdr,
            'all_dghp' => $allDghp,
            'baidanhgia' => $baidanhgia,
            'id_decuong' => $idDecuong,
            'all_kehoachgiangday_lt' => $allKehoachgiangdayLt,
            'all_kehoachgiangday_th' => $allKehoachgiangdayTh,
            'all_trongso' => $allTrongso,
        ];
    }

    public function getDecuongEditBaseData($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)->first();

        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $khungchuongtrinh = $this->getCurriculumTree($khungchuongtrinh, 0);

        $allNganh = DB::table('table_nganh')->get();

        $listGvdc = [];

        if (null != $allDecuong->gv_daycung) {
            $idGvdc1 = explode('_', $allDecuong->gv_daycung);

            foreach ($idGvdc1 as $value) {
                $gv = DB::table('table_giangvien')->where('id', $value)->first();

                if ($gv) {
                    $listGvdc[] = [
                        'id_gv' => $gv->id,
                        'ten_gv' => $gv->hodem . ' ' . $gv->ten,
                    ];
                }
            }
        }

        $tenHocphan = DB::table('table_hocphan')->where('id', $allDecuong->id_hocphan)->first()->tenhocphan;
        $allCdrNganh = DB::table('table_chuandaura_chung')->where('id_nganh', $allDecuong->id_nganh)->get();
        $allCdrChung = DB::table('table_chuandaura_chung')->get();

        $allMoilienhe = DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->get();

        $allChuandaura = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->get();

        $allTltkGiaotrinh = DB::table('table_tailieuthamkhao')
            ->where('loaitailieu', 0)
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->get();

        $allTltkSach = DB::table('table_tailieuthamkhao')
            ->where('loaitailieu', 1)
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->get();

        return [
            'all_cdr_chung' => $allCdrChung,
            'all_decuong' => $allDecuong,
            'list_gvdc' => $listGvdc,
            'ten_hocphan' => $tenHocphan,
            'all_nganh' => $allNganh,
            'all_cdr_nganh' => $allCdrNganh,
            'khungchuongtrinh' => $khungchuongtrinh,
            'all_tltk_giaotrinh' => $allTltkGiaotrinh,
            'all_tltk_sach' => $allTltkSach,
            'id_hocphan' => $allDecuong->id_hocphan,
            'id_khung' => $allDecuong->khungchuongtrinh,
            'all_moilienhe' => $allMoilienhe,
            'all_chuandaura' => $allChuandaura,
        ];
    }

    public function getCurriculumAddData($idKhung)
    {
        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $khungchuongtrinhSelect = DB::table('table_khungchuongtrinh')->where('id', $idKhung)->first();
        $tenKhungchuongtrinh = $khungchuongtrinhSelect->tenkhungchuongtrinh;

        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh.id', 'table_decuongchitiet.khungchuongtrinh')
            ->where('table_decuongchitiet.khungchuongtrinh', $idKhung)
            ->get();

        return [
            'khungchuongtrinh' => $khungchuongtrinh,
            'id_khungchuongtrinh' => $idKhung,
            'ten_khungchuongtrinh' => $tenKhungchuongtrinh,
            'all_decuong' => $allDecuong,
        ];
    }

    public function getCurriculumCreateData()
    {
        $allCdrChung = DB::table('table_chuandaura_chung')->limit(3)->get();
        $allNganh = DB::table('table_nganh')->get();
        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();

        return [
            'all_cdr_chung' => $allCdrChung,
            'all_nganh' => $allNganh,
            'khungchuongtrinh' => $khungchuongtrinh,
        ];
    }

    public function getProgramDescriptionData($idNganh)
    {
        $chuandaura = DB::table('table_chuandaura_chung')->where('id_nganh', $idNganh)->get();

        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_nganh', $idNganh)
            ->get();

        foreach ($allDecuong as $vl) {
            $allCdrChild = DB::table('table_chuandaura_monhoc')
                ->where('id_decuong', $vl->id_decuong)
                ->select('id_cdr_chung', DB::raw('count(*) as tong'))
                ->groupBy('id_cdr_chung')
                ->get();

            foreach ($allCdrChild as $childCdr) {
                $vl->PLO[] = $childCdr->id_cdr_chung . '_' . $this->Tunhien2Lama($childCdr->tong);
            }
        }

        return [
            'chuandaura' => $chuandaura,
            'all_decuong' => $allDecuong,
        ];
    }

    public function getPLOData($idNganh)
    {
        $allNganh = DB::table('table_nganh')->get();
        $allChuandauraChungNganh = DB::table('table_nganh')->where('id', $idNganh)->first();

        $dataChuandauChung = [];
        $tenNganh = '';

        if (null === $allChuandauraChungNganh) {
            return [
                'all_nganh' => $allNganh,
                'data_chuandau_chung' => [],
                'id_nganh' => $idNganh,
                'ten_nganh' => '',
            ];
        }

        // Find khungchuongtrinh IDs for this nganh (table_chuandaura_chung uses id_khungchuongtrinh, not id_nganh)
        $khungIds = DB::table('table_khungchuongtrinh')->where('id_nganh', $idNganh)->pluck('id')->toArray();

        if (0 == $allChuandauraChungNganh->id_chuyennganh) {
            $tenNganh = 'Ngành ' . $allChuandauraChungNganh->tennganh;
            $data0 = count($khungIds) > 0
                ? DB::table('table_chuandaura_chung')->whereIn('id_khungchuongtrinh', $khungIds)->get()
                : collect([]);

            foreach ($data0 as $val) {
                $val->change = 1;
                $dataChuandauChung[] = $val;
            }
        } else {
            $tenNganh = $allChuandauraChungNganh->tennganh;
            // Get parent nganh khung IDs
            $parentKhungIds = DB::table('table_khungchuongtrinh')->where('id_nganh', $allChuandauraChungNganh->id_chuyennganh)->pluck('id')->toArray();

            $data1 = count($parentKhungIds) > 0
                ? DB::table('table_chuandaura_chung')->whereIn('id_khungchuongtrinh', $parentKhungIds)->get()
                : collect([]);
            $data2 = count($khungIds) > 0
                ? DB::table('table_chuandaura_chung')->whereIn('id_khungchuongtrinh', $khungIds)->get()
                : collect([]);

            foreach ($data1 as $val) {
                $val->change = 0;
                $dataChuandauChung[] = $val;
            }

            foreach ($data2 as $val) {
                $val->change = 1;
                $dataChuandauChung[] = $val;
            }
        }

        return [
            'all_nganh' => $allNganh,
            'data_chuandau_chung' => $dataChuandauChung,
            'id_nganh' => $idNganh,
            'ten_nganh' => $tenNganh,
        ];
    }

    // ---------------------------------------------------------------------------
    // Ajax helper methods (used by DeCuongAjax controller)
    // ---------------------------------------------------------------------------

    /**
     * Tìm kiếm học phần theo tên (autocomplete)
     */
    public function searchHocPhan(string $query, int $limit = 7)
    {
        return DB::table('table_hocphan')
            ->where('tenhocphan', 'LIKE', "%{$query}%")
            ->limit($limit)
            ->get();
    }

    /**
     * Tìm kiếm giảng viên theo họ đệm hoặc tên (autocomplete)
     */
    public function searchGiangVien(string $query, int $limit = 7)
    {
        return DB::table('table_giangvien')
            ->where('hodem', 'LIKE', "%{$query}%")
            ->orWhere('ten', 'LIKE', "%{$query}%")
            ->limit($limit)
            ->get();
    }

    /**
     * Lấy dữ liệu select ngành (chuẩn đầu ra chung, mối liên hệ CLO-PLO, chuẩn đầu ra môn học)
     */
    public function getNganhCdrData(string $idNganh, string $idHocphan, string $khungchuongtrinh): array
    {
        $nganh = DB::table('table_nganh')->where('id', $idNganh)->first();

        if (0 == $nganh->id_chuyennganh) {
            $data = DB::table('table_chuandaura_chung')->where('id_nganh', $nganh->id)->get();
        } else {
            $data = [];
            $data1 = DB::table('table_chuandaura_chung')->where('id_nganh', $nganh->id_chuyennganh)->get();
            $data2 = DB::table('table_chuandaura_chung')->where('id_nganh', $nganh->id)->get();

            foreach ($data1 as $v) {
                $data[] = $v;
            }

            foreach ($data2 as $v) {
                $data[] = $v;
            }
        }

        $allMoilienhe = DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allChuandaura = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        return [
            'data_cdr_chung' => $data,
            'all_moilienhe' => $allMoilienhe,
            'all_chuandaura' => $allChuandaura,
        ];
    }

    /**
     * Tìm kiếm đề cương (cho màn hình danh sách)
     */
    public function searchDecuong(string $query, string $idKhoa, string $namhoc): array
    {
        $baseQuery = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id');

        if ('' != $query) {
            $baseQuery->where(function ($q) use ($query) {
                $q->where('tenhocphan', 'LIKE', "%{$query}%")
                    ->orWhere('hodem', 'LIKE', "%{$query}%")
                    ->orWhere('ten', 'LIKE', "%{$query}%");
            });
        } else {
            if (0 != $idKhoa) {
                $baseQuery->where('khoaphutrach', $idKhoa);
            } else {
                $baseQuery->where('table_decuongchitiet.namhoc', $namhoc);
            }
        }

        $allDecuong1 = $baseQuery->get();

        $tenKhoa = '';

        if (0 != $idKhoa) {
            $listDsKhoa = DB::table('table_khoa')->where('id', $idKhoa)->first();
            $tenKhoa = $listDsKhoa ? $listDsKhoa->tenKhoa : '';
        }

        $allDecuong = array_filter((array)$allDecuong1, fn ($d) => $d->namhoc == $namhoc);

        if (0 != $idKhoa) {
            $allDecuong = array_filter($allDecuong, fn ($d) => $d->khoaphutrach == $idKhoa);
        }

        $danhsachDanhgiahocphan = DB::table('table_danhgiahocphan')
            ->select('id_hocphan')
            ->where('namhoc', $namhoc)
            ->distinct()
            ->get();
        $danhsachKehoachgiangday = DB::table('table_hocphan_noidung')
            ->select('id_hocphan')
            ->where('namhoc', $namhoc)
            ->distinct()
            ->get();

        foreach ($allDecuong as $d) {
            $d->has_dghp = 0;

            foreach ($danhsachDanhgiahocphan as $dghp) {
                if ($dghp->id_hocphan == $d->id_hocphan) {
                    $d->has_dghp = 1;
                    break;
                }
            }
            $d->has_khgd = 0;

            foreach ($danhsachKehoachgiangday as $khgd) {
                if ($khgd->id_hocphan == $d->id_hocphan) {
                    $d->has_khgd = 1;
                    break;
                }
            }
        }

        return [
            'all_decuong' => array_values($allDecuong),
            'ten_khoa' => $tenKhoa,
        ];
    }

    /**
     * Tìm kiếm đề cương để thêm mới / nhân bản
     */
    public function searchDecuongThemMoi(string $query, string $namhoc): array
    {
        $baseQuery = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach');

        if ('' != $query) {
            $baseQuery->where(function ($q) use ($query) {
                $q->where('tenhocphan', 'LIKE', "%{$query}%")
                    ->orWhere('hodem', 'LIKE', "%{$query}%")
                    ->orWhere('ten', 'LIKE', "%{$query}%");
            });
        }

        $allDecuong1 = $baseQuery->get();
        $currentNamhoc = DB::table('table_namhoc_hocky')->where('id', $namhoc)->first();

        $allDecuong = [];

        foreach ($allDecuong1 as $d) {
            if ($d->namhoc == $namhoc) {
                $d->tennamhoc = $currentNamhoc ? $currentNamhoc->namhoc : '';
                $allDecuong[] = $d;
            }
        }

        return $allDecuong;
    }

    /**
     * Hoán đổi thứ tự kế hoạch giảng dạy (lên/xuống)
     * $direction: -1 = lên (up), +1 = xuống (down)
     */
    public function swapKhgd(string $idKhgd, string $idHocphan, string $thuochocphan, string $khungchuongtrinh, int $direction): void
    {
        $current = DB::table('table_hocphan_noidung')->where('id', $idKhgd)->first();
        $buoiHt = $current->buoi;

        $other = DB::table('table_hocphan_noidung')
            ->where('buoi', $buoiHt + $direction)
            ->where('id_hocphan', $idHocphan)
            ->where('thuochocphan', $thuochocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->first();

        DB::table('table_hocphan_noidung')->where('id', $current->id)->update(['buoi' => $buoiHt + $direction]);
        DB::table('table_hocphan_noidung')->where('id', $other->id)->update(['buoi' => $other->buoi - $direction]);
    }

    /**
     * Lấy thông tin đề cương + trạng thái dghp/khgd cho ajax một đề cương
     */
    public function getDecuongChiTietAjax(string $idDecuong): object
    {
        $decuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('id_decuong', $idDecuong)
            ->first();

        $idKhung = $decuong->khungchuongtrinh;

        $danhsachDghp = DB::table('table_danhgiahocphan')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('khungchuongtrinh', $idKhung)
            ->distinct()
            ->get();

        $danhsachKhgd = DB::table('table_hocphan_noidung')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('khungchuongtrinh', $idKhung)
            ->distinct()
            ->get();

        $decuong->has_dghp = 0;

        foreach ($danhsachDghp as $v) {
            if ($v->id_hocphan == $decuong->id_hocphan && $v->khungchuongtrinh == $idKhung) {
                $decuong->has_dghp = 1;
                break;
            }
        }

        $decuong->has_khgd = 0;

        foreach ($danhsachKhgd as $v) {
            if ($v->id_hocphan == $decuong->id_hocphan && $v->khungchuongtrinh == $idKhung) {
                $decuong->has_khgd = 1;
                break;
            }
        }

        return $decuong;
    }

    /**
     * Lấy danh sách đề cương để nhân bản (theo học phần)
     */
    public function getDecuongListForClone(string $idHocphan, string $idKhung)
    {
        return DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh.id', 'table_decuongchitiet.khungchuongtrinh')
            ->where('table_decuongchitiet.id_hocphan', $idHocphan)
            ->get();
    }

    /**
     * Hoán đổi thứ tự học phần trong khung chương trình (lên/xuống)
     * $direction: -1 = lên, +1 = xuống
     */
    public function swapKctHp(string $idKctHp, string $idKhung, int $direction): void
    {
        $current = DB::table('table_khungchuongtrinh_hocphan')->where('id', $idKctHp)->first();
        $sttHt = $current->stt;
        $hockyHt = $current->hocky;

        $other = DB::table('table_khungchuongtrinh_hocphan')
            ->where('hocky', $hockyHt)
            ->where('id_khung', $idKhung)
            ->where('stt', $sttHt + $direction)
            ->first();

        DB::table('table_khungchuongtrinh_hocphan')->where('id', $current->id)->update(['stt' => $sttHt + $direction]);
        DB::table('table_khungchuongtrinh_hocphan')->where('id', $other->id)->update(['stt' => $other->stt - $direction]);
    }

    /**
     * Tìm kiếm học phần trong khung chương trình (ajax)
     */
    public function searchHocPhanKCT(string $query, string $idKhung)
    {
        $q = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->distinct()
            ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC');

        if ('' !== $query) {
            $q->where('table_hocphan.tenhocphan', 'LIKE', "%{$query}%");
        }

        return $q->get();
    }

    /**
     * Thêm chuẩn đầu ra học phần (CLO)
     */
    public function addClo(string $idHocphan, string $idKhung, string $noidung): void
    {
        $last = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $idKhung)
            ->orderBy('stt', 'desc')
            ->first();

        $sttMoi = $last ? $last->stt + 1 : 1;

        $clo = new chuandauramonhoc();
        $clo->stt = $sttMoi;
        $clo->noi_dung = $noidung;
        $clo->id_hocphan = $idHocphan;
        $clo->khungchuongtrinh = $idKhung;
        $clo->save();
    }

    /**
     * Load danh sách CLO theo học phần và khung
     */
    public function loadClo(string $idHocphan, string $idKhung)
    {
        return DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $idKhung)
            ->orderBy('stt', 'ASC')
            ->get();
    }

    /**
     * Sửa nội dung CLO
     */
    public function editClo(string $idHocphan, string $idKhung, string $idClo, string $noidung): void
    {
        DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $idKhung)
            ->where('id', $idClo)
            ->update(['noi_dung' => $noidung]);
    }

    /**
     * Xóa CLO và cập nhật lại stt
     */
    public function deleteClo(string $idClo): void
    {
        $current = DB::table('table_chuandaura_monhoc')->where('id', $idClo)->first();

        $following = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $current->id_hocphan)
            ->where('khungchuongtrinh', $current->khungchuongtrinh)
            ->where('stt', '>', $current->stt)
            ->get();

        foreach ($following as $row) {
            DB::table('table_chuandaura_monhoc')
                ->where('id', $row->id)
                ->update(['stt' => $row->stt - 1]);
        }

        DB::table('table_chuandaura_monhoc')->where('id', $idClo)->delete();
    }

    /**
     * Sửa mối liên hệ CLO-PLO (cập nhật id_chuandaura_monhoc)
     */
    public function editMoilienhecloplo_cdr(string $idMoilienhe, string $idChuandaura): void
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id', $idMoilienhe)
            ->update(['id_chuandaura_monhoc' => $idChuandaura]);
    }

    /**
     * Sửa mức độ mối liên hệ CLO-PLO
     */
    public function editMoilienhecloplo_mucdo(string $idMoilienhe, string $mucdo): void
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id', $idMoilienhe)
            ->update(['mucdo' => $mucdo]);
    }

    /**
     * Xóa mối liên hệ CLO-PLO
     */
    public function deleteMoilienhecloplo(string $idMoilienhe): void
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id', $idMoilienhe)
            ->delete();
    }

    /**
     * Cập nhật nội dung chuẩn đầu ra chung
     */
    public function updateChuandaurachung(string $id, string $noidung): void
    {
        DB::table('table_chuandaura_chung')
            ->where('id', $id)
            ->update(['noidung_cdr_chung' => $noidung]);
    }

    /**
     * Xóa chuẩn đầu ra chung
     */
    public function deleteChuandaurachung(string $id): void
    {
        DB::table('table_chuandaura_chung')
            ->where('id', $id)
            ->delete();
    }

    /**
     * Thêm chuẩn đầu ra chung mới
     */
    public function createChuandaurachung(string $idNganh, string $noidung): void
    {
        DB::table('table_chuandaura_chung')->insert([
            'noidung_cdr_chung' => $noidung,
            'id_nganh' => $idNganh,
        ]);
    }

    /**
     * Thêm mối liên hệ CLO-PLO mới
     */
    public function addMoilienhecloplo(array $data): void
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')->insert([
            'id_chuandaura_chung' => $data['id_chuandaura_chung'],
            'id_chuandaura_monhoc' => $data['id_chuandaura'],
            'mucdo' => $data['mucdo'],
            'id_hocphan' => $data['id_hocphan'],
            'khungchuongtrinh' => $data['id_khung'],
        ]);
    }

    /**
     * Tìm kiếm học phần khung chương trình với thông tin chi tiết (đề cương, học phần liên quan)
     */
    public function searchHocPhanKCTDetailed(string $query, string $kct)
    {
        $allKctHocphan = $this->searchHocPhanKCT($query, $kct);
        $allDecuong = DB::table('table_decuongchitiet')->get();

        foreach ($allKctHocphan as $valueKctHocphan) {
            foreach ($allDecuong as $valueDecuong) {
                if (
                    $valueKctHocphan->id_khung == $valueDecuong->khungchuongtrinh
                    && $valueKctHocphan->id_hocphan == $valueDecuong->id_hocphan
                ) {
                    $valueKctHocphan->has_decuong = 1;
                    $valueKctHocphan->id_decuong = $valueDecuong->id_decuong;
                }
            }
        }

        foreach ($allKctHocphan as $valueAllKctHocphan) {
            $valueAllKctHocphan->ds_hptt = '';
            $valueAllKctHocphan->ds_hptq = '';
            $valueAllKctHocphan->ds_hpht = '';
            $valueAllKctHocphan->ds_hpsh = '';

            if (null != $valueAllKctHocphan->id_hocphan_thaythe) {
                foreach (explode('_', $valueAllKctHocphan->id_hocphan_thaythe) as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp) {
                        $valueAllKctHocphan->ds_hptt .= $hp->tenhocphan . ', ';
                    }
                }
            }

            if (null != $valueAllKctHocphan->tienquyet) {
                foreach (explode('_', $valueAllKctHocphan->tienquyet) as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp) {
                        $valueAllKctHocphan->ds_hptq .= $hp->tenhocphan . ', ';
                    }
                }
            }

            if (null != $valueAllKctHocphan->hoctruoc) {
                foreach (explode('_', $valueAllKctHocphan->hoctruoc) as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp) {
                        $valueAllKctHocphan->ds_hpht .= $hp->tenhocphan . ', ';
                    }
                }
            }

            if (null != $valueAllKctHocphan->songhanh) {
                foreach (explode('_', $valueAllKctHocphan->songhanh) as $value) {
                    $hp = DB::table('table_hocphan')->where('id', $value)->first();

                    if ($hp) {
                        $valueAllKctHocphan->ds_hpsh .= $hp->tenhocphan . ', ';
                    }
                }
            }
        }

        return $allKctHocphan;
    }

    public function getAllKhungChuongTrinh()
    {
        return DB::table('table_khungchuongtrinh')->get();
    }

    public function getHocPhanInfo($id)
    {
        $result = DB::select('SELECT * FROM table_hocphan WHERE id=?', [$id]);

        return count($result) > 0 ? $result[0] : null;
    }

    public function getKhungInfo($id)
    {
        $sql = 'SELECT DISTINCT(a.id), a.*, b.tenKhoa, c.tennganh, d.trinhdo, e.tenHinhThuc, f.khoahoc, g.nambatdau, g.namketthuc 
                FROM table_khungchuongtrinh AS a, table_khoa AS b, table_nganh AS c, table_khungchuongtrinh_trinhdo AS d, table_khungchuongtrinh_htdaotao AS e, table_khoahoc AS f, table_namhoc_hocky AS g 
                WHERE a.id_khoa = b.id AND a.id_nganh = c.id AND a.id_trinhdo = d.id AND a.id_htdaotao = e.id AND a.id_khoahoc = f.id AND a.id_namapdung = g.id AND a.id = ?';

        $result = DB::select($sql, [$id]);

        return count($result) > 0 ? $result[0] : null;
    }
}
