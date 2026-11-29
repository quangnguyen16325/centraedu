<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;
use App\Entity\danhgiahocphan;
use App\Entity\trongsohocphan;
use App\Entity\kehoachgiangday;
use App\Entity\HocphanNoidung;
use App\Entity\chuandauramonhoc;
use App\Entity\decuongchitiet;
use App\Entity\modeldecuongchitiet;
use App\Entity\tailieuthamkhao;
use App\Entity\moilienhecloplo;
use App\DTO\Admin\DeCuong\SyllabusDetailsDTO;
use App\DTO\Admin\DeCuong\SyllabusBaseDTO;
use App\DTO\Admin\DeCuong\CourseAssessmentDTO;

class DeCuongChiTietHandler
{
    // ──────────────── Lookup Queries ────────────────

    public function getCdrChung(int $limit = 3)
    {
        return DB::table('table_chuandaura_chung')->limit($limit)->get();
    }

    public function getAllNganh()
    {
        return DB::table('table_nganh')->get();
    }

    public function getDecuongWithDetails(int $idDecuong)
    {
        return DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)
            ->first();
    }

    public function getGiangVienDayCung(array $ids)
    {
        if (empty($ids)) {
            return collect();
        }

        return DB::table('table_giangvien')->whereIn('id', $ids)->get();
    }

    public function getDanhSachDecuong()
    {
        return DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->get();
    }

    public function getAllGiangVien()
    {
        return DB::table('table_giangvien')
            ->select('id', 'hodem', 'ten', 'email')
            ->get();
    }

    // ──────────────── Chuẩn đầu ra Queries ────────────────

    public function getCdrByDecuong(int $idDecuong)
    {
        return DB::table('table_chuandaura_monhoc')
            ->where('id_decuong', $idDecuong)
            ->get();
    }

    public function getCdrChungByNganh(int $idNganh)
    {
        return DB::table('table_chuandaura_chung')
            ->where('id_nganh', $idNganh)
            ->get();
    }

    public function getCdrGroupedByChung(int $idDecuong)
    {
        return DB::table('table_chuandaura_monhoc')
            ->where('id_decuong', $idDecuong)
            ->select('id_cdr_chung', DB::raw('count(*) as tong'))
            ->groupBy('id_cdr_chung')
            ->get();
    }

    // ──────────────── Đánh giá học phần Queries ────────────────

    public function getDghpByDecuong(int $idDecuong)
    {
        return DB::table('table_decuongchitiet')
            ->select('id_hocphan')
            ->where('id_decuong', $idDecuong)
            ->first();
    }

    public function getDghpWithThanhPhan(int $idHocphan)
    {
        return DB::table('table_danhgiahocphan')
            ->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')
            ->where('table_danhgiahocphan.id_hocphan', $idHocphan)
            ->get();
    }

    public function getDghpParent()
    {
        return DB::table('table_thanhphandanhgia')
            ->where('id_baidanhgia', 0)
            ->get();
    }

    public function getTrongSoByLhp(int $idHocphan)
    {
        return DB::table('table_trongso_lhp')
            ->where('id_lhp', $idHocphan)
            ->get();
    }

    // ──────────────── Kế hoạch giảng dạy Queries ────────────────

    public function getKeHoachGiangDay(int $idHocphan, string $loai)
    {
        return DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $idHocphan)
            ->where('thuochocphan', $loai)
            ->get();
    }

    // ──────────────── AJAX search Queries ────────────────

    public function searchHocPhan(string $query, int $limit = 7)
    {
        return DB::table('table_hocphan')
            ->where('tenhocphan', 'LIKE', "%{$query}%")
            ->limit($limit)
            ->get();
    }

    public function searchGiangVien(string $query, int $limit = 7)
    {
        return DB::table('table_giangvien')
            ->where('hodem', 'LIKE', "%{$query}%")
            ->orWhere('ten', 'LIKE', "%{$query}%")
            ->limit($limit)
            ->get();
    }

    public function getNganhWithCdr()
    {
        return DB::table('table_nganh')
            ->join('table_chuandaura_chung', 'table_nganh.id', 'table_chuandaura_chung.id_nganh')
            ->get();
    }

    // ──────────────── Mô tả CTDT Queries ────────────────

    public function getDecuongByNganh(int $idNganh)
    {
        return DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_nganh', $idNganh)
            ->get();
    }

    // ──────────────── Consolidated helpers ────────────────

    /**
     * Build baidanhgia and chuandaura strings from request arrays.
     * Shared logic between insert_ke_hoach_giang_day and insert_edit_ke_hoach_giang_day.
     */
    public function buildBdgCdrStrings(string $rowIndex, ?array $baiDanhGia, ?array $chuanDauRa): array
    {
        $bdg = '';

        if ($baiDanhGia) {
            foreach ($baiDanhGia as $valueBdg) {
                $parts = explode('_', $valueBdg);

                if ($parts[0] == $rowIndex) {
                    $bdg .= $parts[1] . '_';
                }
            }
            $bdg = rtrim($bdg, '_');
        }

        $cdr = '';

        if ($chuanDauRa) {
            foreach ($chuanDauRa as $valueCdr) {
                $parts = explode('_', $valueCdr);

                if ($parts[0] == $rowIndex) {
                    $cdr .= $parts[1] . '_';
                }
            }
            $cdr = rtrim($cdr, '_');
        }

        return ['bdg' => $bdg, 'cdr' => $cdr];
    }

    // ──────────────── Legacy Refactoring Methods (Batch 8) ────────────────

    public function data_khungchuongtrinh($data, $parentId = 0, $level = 0)
    {
        $result = [];

        foreach ($data as $item) {
            if ($item->isKhungnangcao == $parentId) {
                $item->level = $level;
                $item->hasChild = 0;
                $result[] = $item;
                $child = $this->data_khungchuongtrinh($data, $item->id, $level + 1);

                if ($child) {
                    $item->hasChild = 1;
                    $result = array_merge($result, $child);
                }
            }
        }

        return $result;
    }

    public function getThemMoiDeCuongData($idHocphan, $idKhung)
    {
        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $khungchuongtrinh = $this->data_khungchuongtrinh($khungchuongtrinh, 0);

        $hocphan = DB::table('table_hocphan')->where('id', $idHocphan)->first();
        $tenHocphan = $hocphan ? $hocphan->tenhocphan : '';

        return [
            'khungchuongtrinh' => $khungchuongtrinh,
            'ten_hocphan' => $tenHocphan,
        ];
    }

    public function getThemMoiDeCuongMoiData($idHocphan, $idKhung)
    {
        $allCdrChung = DB::table('table_chuandaura_chung')->limit(3)->get();

        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $khungchuongtrinh = $this->data_khungchuongtrinh($khungchuongtrinh, 0);

        $hocphan = DB::table('table_hocphan')->where('id', $idHocphan)->first();
        $tenHocphan = $hocphan ? $hocphan->tenhocphan : '';

        return [
            'all_cdr_chung' => $allCdrChung,
            'khungchuongtrinh' => $khungchuongtrinh,
            'ten_hocphan' => $tenHocphan,
        ];
    }

    public function checkDeCuongExists($idHocphan, $idKhung)
    {
        return DB::table('table_decuongchitiet')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $idKhung)
            ->first();
    }

    public function storeDeCuong(SyllabusDetailsDTO $dto)
    {
        $deCuong = new modeldecuongchitiet(); // Should use App\Entity\modeldecuongchitiet
        $deCuong->id_hocphan = $dto->subjectId;
        $deCuong->phanbo_lythuyet = $dto->theoryPeriods;
        $deCuong->phanbo_baitap = $dto->exercisePeriods;
        $deCuong->phanbo_thuchanh = $dto->practicePeriods;
        $deCuong->phanbo_tuhoc = $dto->selfStudyPeriods;
        $deCuong->giangvienphutrach_id = $dto->mentorId;
        $deCuong->khungchuongtrinh = $dto->curriculumId;

        $listGvdcStr = '';

        if (!empty($dto->coMentorIds)) {
            $listGvdcStr = implode('_', $dto->coMentorIds);
        }
        $deCuong->gv_daycung = $listGvdcStr;
        $deCuong->khoaphutrach = $dto->departmentId;
        $deCuong->loaihocphan = $dto->subjectType;
        $deCuong->khoikienthuc = $dto->knowledgeBlock;
        $deCuong->mota_tomtat = $dto->summaryDescription;
        $deCuong->muctieu_kienthuc = $dto->knowledgeGoals;
        $deCuong->muctieu_kynang = $dto->skillGoals;
        $deCuong->muctieu_thaido = $dto->attitudeGoals;
        $deCuong->nhiemvu = $dto->tasks;
        $deCuong->ngaypheduyet = strtotime($dto->approvalDate);

        $deCuong->save();

        // Save TMTK Giao Trinh
        $tltkGiaotrinhArr = $this->array_2d($dto->textbooks, 6);

        if (!empty($tltkGiaotrinhArr)) {
            foreach ($tltkGiaotrinhArr as $val) {
                $tk = new tailieuthamkhao();
                $tk->tentacgia = $val[0];
                $tk->namxuatban = $val[1];
                $tk->tensach = $val[2];
                $tk->noixuatban = $val[3];
                $tk->nhaxuatban = $val[4];
                $tk->url = $val[5];
                $tk->loaitailieu = 0;
                $tk->id_hocphan = $dto->subjectId;
                $tk->khungchuongtrinh = $dto->curriculumId;
                $tk->save();
            }
        }

        // Save TMTK Sach
        $tltkSachArr = $this->array_2d($dto->referenceBooks, 6);

        if (!empty($tltkSachArr)) {
            foreach ($tltkSachArr as $val) {
                $tk = new tailieuthamkhao();
                $tk->tentacgia = $val[0];
                $tk->namxuatban = $val[1];
                $tk->tensach = $val[2];
                $tk->noixuatban = $val[3];
                $tk->nhaxuatban = $val[4];
                $tk->url = $val[5];
                $tk->loaitailieu = 1;
                $tk->id_hocphan = $dto->subjectId;
                $tk->khungchuongtrinh = $dto->curriculumId;
                $tk->save();
            }
        }
    }

    public function checkDeCuongDuplicateForEdit($idHocphan, $idKhung, $currentIdDecuong)
    {
        return DB::table('table_decuongchitiet')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $idKhung)
            ->where('id_decuong', '!=', $currentIdDecuong)
            ->exists();
    }

    public function updateDeCuong($idDecuong, SyllabusDetailsDTO $dto)
    {
        $deCuong = modeldecuongchitiet::find($idDecuong);

        if (!$deCuong) {
            return false;
        }

        $deCuong->id_hocphan = $dto->subjectId;
        $deCuong->phanbo_lythuyet = $dto->theoryPeriods;
        $deCuong->phanbo_baitap = $dto->exercisePeriods;
        $deCuong->phanbo_thuchanh = $dto->practicePeriods;
        $deCuong->phanbo_tuhoc = $dto->selfStudyPeriods;
        $deCuong->giangvienphutrach_id = $dto->mentorId;
        $deCuong->khungchuongtrinh = $dto->curriculumId;

        $listGvdcStr = '';

        if (!empty($dto->coMentorIds)) {
            $listGvdcStr = implode('_', $dto->coMentorIds);
        }
        $deCuong->gv_daycung = $listGvdcStr;
        $deCuong->khoaphutrach = $dto->departmentId;
        $deCuong->loaihocphan = $dto->subjectType;
        $deCuong->khoikienthuc = $dto->knowledgeBlock;
        $deCuong->mota_tomtat = $dto->summaryDescription;
        $deCuong->muctieu_kienthuc = $dto->knowledgeGoals;
        $deCuong->muctieu_kynang = $dto->skillGoals;
        $deCuong->muctieu_thaido = $dto->attitudeGoals;
        $deCuong->nhiemvu = $dto->tasks;
        $deCuong->ngaypheduyet = strtotime($dto->approvalDate);

        $deCuong->save();

        // Delete old TMTK
        tailieuthamkhao::where('id_hocphan', $dto->subjectId)
            ->where('khungchuongtrinh', $dto->curriculumId)
            ->delete();

        // Save new TMTK Giao Trinh
        $tltkGiaotrinhArr = $this->array_2d($dto->textbooks, 6);

        if (!empty($tltkGiaotrinhArr)) {
            foreach ($tltkGiaotrinhArr as $val) {
                $tk = new tailieuthamkhao();
                $tk->tentacgia = $val[0];
                $tk->namxuatban = $val[1];
                $tk->tensach = $val[2];
                $tk->noixuatban = $val[3];
                $tk->nhaxuatban = $val[4];
                $tk->url = $val[5];
                $tk->loaitailieu = 0;
                $tk->id_hocphan = $dto->subjectId;
                $tk->khungchuongtrinh = $dto->curriculumId;
                $tk->save();
            }
        }

        // Save new TMTK Sach
        $tltkSachArr = $this->array_2d($dto->referenceBooks, 6);

        if (!empty($tltkSachArr)) {
            foreach ($tltkSachArr as $val) {
                $tk = new tailieuthamkhao();
                $tk->tentacgia = $val[0];
                $tk->namxuatban = $val[1];
                $tk->tensach = $val[2];
                $tk->noixuatban = $val[3];
                $tk->nhaxuatban = $val[4];
                $tk->url = $val[5];
                $tk->loaitailieu = 1;
                $tk->id_hocphan = $dto->subjectId;
                $tk->khungchuongtrinh = $dto->curriculumId;
                $tk->save();
            }
        }

        return true;
    }

    public function getSuaDeCuongData($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)->first();

        if (!$allDecuong) {
            return null;
        }

        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $khungchuongtrinh = $this->data_khungchuongtrinh($khungchuongtrinh, 0);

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

        $hocphan = DB::table('table_hocphan')->where('id', $allDecuong->id_hocphan)->first();
        $tenHocphan = $hocphan ? $hocphan->tenhocphan : '';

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
            'all_decuong' => $allDecuong,
            'khungchuongtrinh' => $khungchuongtrinh,
            'list_gvdc' => $listGvdc,
            'ten_hocphan' => $tenHocphan,
            'all_tltk_giaotrinh' => $allTltkGiaotrinh,
            'all_tltk_sach' => $allTltkSach,
            'id_hocphan' => $allDecuong->id_hocphan,
            'id_khung' => $allDecuong->khungchuongtrinh,
        ];
    }

    public function array_2d($array, $colCount = 2)
    {
        $result = [];

        if (!empty($array) && is_array($array)) {
            $rowCount = ceil(count($array) / $colCount);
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

    public function getThemDanhGiaHocPhanData($idDecuong)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->where('id_decuong', $idDecuong)
            ->first();

        $tenhocphan = DB::table('table_hocphan')
            ->where('id', $decuong->id_hocphan)
            ->first();

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $decuong->id_hocphan)
            ->where('khungchuongtrinh', $decuong->khungchuongtrinh)
            ->get();

        $allTpdg = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();

        $allTpdgChild = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', '!=', 0)->get();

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
                    break;
                }
            }
        }

        return [
            'all_cdr' => $allCdr,
            'all_tpdg' => $allTpdg,
            'all_tpdg_child' => $allTpdgChild,
            'id_decuong' => $idDecuong,
            'tenhocphan' => $tenhocphan,
        ];
    }

    public function storeDanhGiaHocPhan($idDecuong, $data)
    {
        $trongSoThanhPhan = $data['trong_so_thanh_phan'] ?? null;
        $dataDghp = $this->array_2d($data['bai_danh_gia'] ?? [], 4);

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)
            ->first();

        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $chuandaura = $data['chuan_dau_ra'] ?? null;

        $trongsothanhphan1 = $data['trong_so_thanh_phan_1'] ?? 0;
        $trongsothanhphan2 = $data['trong_so_thanh_phan_2'] ?? 0;
        $trongsothanhphan3 = $data['trong_so_thanh_phan_3'] ?? 0;
        $trongsothanhphan4 = $data['trong_so_thanh_phan_4'] ?? 0;

        $trongSo1 = new trongsohocphan();
        $trongSo1->id_hp = $idHocphan;
        $trongSo1->id_trongso = 1;
        $trongSo1->trongso = $trongsothanhphan1 / 100;
        $trongSo1->trangthai = 0;
        $trongSo1->khungchuongtrinh = $khungchuongtrinh;
        $trongSo1->save();

        $trongSo2 = new trongsohocphan();
        $trongSo2->id_hp = $idHocphan;
        $trongSo2->id_trongso = 2;
        $trongSo2->trongso = $trongsothanhphan2 / 100;
        $trongSo2->trangthai = 0;
        $trongSo2->khungchuongtrinh = $khungchuongtrinh;
        $trongSo2->save();

        $trongSo3 = new trongsohocphan();
        $trongSo3->id_hp = $idHocphan;
        $trongSo3->id_trongso = 3;
        $trongSo3->trongso = $trongsothanhphan3 / 100;
        $trongSo3->trangthai = 0;
        $trongSo3->khungchuongtrinh = $khungchuongtrinh;
        $trongSo3->save();

        $trongSo4 = new trongsohocphan();
        $trongSo4->id_hp = $idHocphan;
        $trongSo4->id_trongso = 4;
        $trongSo4->trongso = $trongsothanhphan4 / 100;
        $trongSo4->trangthai = 0;
        $trongSo4->khungchuongtrinh = $khungchuongtrinh;
        $trongSo4->save();

        if (null != $dataDghp) {
            foreach ($dataDghp as $valueDataDghp) {
                $danhGiaHocPhan = new danhgiahocphan();
                $danhGiaHocPhan->phuongphapdanhgia = $valueDataDghp[0];
                $danhGiaHocPhan->trongsobaidanhgia = $valueDataDghp[1];
                $danhGiaHocPhan->id_baidanhgia = $valueDataDghp[3];
                $danhGiaHocPhan->id_baidanhgia_parent = $valueDataDghp[2];
                $danhGiaHocPhan->id_hocphan = $idHocphan;
                $danhGiaHocPhan->khungchuongtrinh = $khungchuongtrinh;

                $cdrHocphan = '';

                if (isset($chuandaura) && null != $chuandaura) {
                    foreach ($chuandaura as $valueChuandaura) {
                        $valueChuandaura = explode('_', $valueChuandaura);

                        if ((int)$valueChuandaura[0] == $valueDataDghp[3]) {
                            $cdrHocphan .= $valueChuandaura[1] . '_';
                        }
                    }

                    $cdrHocphan = rtrim($cdrHocphan, '_');
                }

                $danhGiaHocPhan->cdr_hocphan = $cdrHocphan;
                $danhGiaHocPhan->save();
            }
        }

        return $khungchuongtrinh;
    }

    public function getSuaDanhGiaHocPhanData($idDecuong)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->where('id_decuong', $idDecuong)
            ->first();

        $tenhocphan = DB::table('table_hocphan')
            ->where('id', $decuong->id_hocphan)
            ->first();

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $decuong->id_hocphan)
            ->where('khungchuongtrinh', $decuong->khungchuongtrinh)
            ->get();

        $allTpdg = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();
        $allTpdgChild = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', '!=', 0)->get();

        $idHocphan = $decuong->id_hocphan;
        $khungchuongtrinh = $decuong->khungchuongtrinh;

        $allDanhgiahocphan = DB::table('table_danhgiahocphan')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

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

        $allTrongsothanhphan = DB::table('table_trongso_hp')
            ->where('id_hp', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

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

        foreach ($allDanhgiahocphan as $vlDghpCdr) {
            $vlDghpCdr->cdr_hocphan = explode('_', $vlDghpCdr->cdr_hocphan);
        }

        $arrayChuandaura = [];

        if (isset($vlDghpCdr)) {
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
            'id_decuong' => $idDecuong,
            'all_danhgiahocphan' => $allDanhgiahocphan,
            'all_trongsothanhphan' => $allTrongsothanhphan,
            'array_chuandaura' => $arrayChuandaura,
            'tenhocphan' => $tenhocphan,
        ];
    }

    public function updateDanhGiaHocPhan($idDecuong, $data)
    {
        $trongSoThanhPhan = $data['trong_so_thanh_phan'] ?? null;
        $dataDghp = $this->array_2d($data['bai_danh_gia'] ?? [], 4);

        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)
            ->first();

        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $deletedghp = danhgiahocphan::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh);
        $deletedghp->delete();

        $deletetslhp = trongsohocphan::where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh);
        $deletetslhp->delete();

        $chuandaura = $data['chuan_dau_ra'] ?? null;

        $trongsothanhphan1 = $data['trong_so_thanh_phan_1'] ?? 0;
        $trongsothanhphan2 = $data['trong_so_thanh_phan_2'] ?? 0;
        $trongsothanhphan3 = $data['trong_so_thanh_phan_3'] ?? 0;
        $trongsothanhphan4 = $data['trong_so_thanh_phan_4'] ?? 0;

        $trongSo1 = new trongsohocphan();
        $trongSo1->id_hp = $idHocphan;
        $trongSo1->id_trongso = 1;
        $trongSo1->trongso = $trongsothanhphan1 / 100;
        $trongSo1->trangthai = 0;
        $trongSo1->khungchuongtrinh = $khungchuongtrinh;
        $trongSo1->save();

        $trongSo2 = new trongsohocphan();
        $trongSo2->id_hp = $idHocphan;
        $trongSo2->id_trongso = 2;
        $trongSo2->trongso = $trongsothanhphan2 / 100;
        $trongSo2->trangthai = 0;
        $trongSo2->khungchuongtrinh = $khungchuongtrinh;
        $trongSo2->save();

        $trongSo3 = new trongsohocphan();
        $trongSo3->id_hp = $idHocphan;
        $trongSo3->id_trongso = 3;
        $trongSo3->trongso = $trongsothanhphan3 / 100;
        $trongSo3->trangthai = 0;
        $trongSo3->khungchuongtrinh = $khungchuongtrinh;
        $trongSo3->save();

        $trongSo4 = new trongsohocphan();
        $trongSo4->id_hp = $idHocphan;
        $trongSo4->id_trongso = 4;
        $trongSo4->trongso = $trongsothanhphan4 / 100;
        $trongSo4->trangthai = 0;
        $trongSo4->khungchuongtrinh = $khungchuongtrinh;
        $trongSo4->save();

        if (null != $dataDghp) {
            foreach ($dataDghp as $valueDataDghp) {
                $danhGiaHocPhan = new danhgiahocphan();
                $danhGiaHocPhan->phuongphapdanhgia = $valueDataDghp[0];
                $danhGiaHocPhan->trongsobaidanhgia = $valueDataDghp[1];
                $danhGiaHocPhan->id_baidanhgia = $valueDataDghp[3];
                $danhGiaHocPhan->id_baidanhgia_parent = $valueDataDghp[2];
                $danhGiaHocPhan->id_hocphan = $idHocphan;
                $danhGiaHocPhan->khungchuongtrinh = $khungchuongtrinh;

                $cdrHocphan = '';

                if (isset($chuandaura) && null != $chuandaura) {
                    foreach ($chuandaura as $valueChuandaura) {
                        $valueChuandaura = explode('_', $valueChuandaura);

                        if ((int)$valueChuandaura[0] == $valueDataDghp[3]) {
                            $cdrHocphan .= $valueChuandaura[1] . '_';
                        }
                    }
                    $cdrHocphan = rtrim($cdrHocphan, '_');
                }

                $danhGiaHocPhan->cdr_hocphan = $cdrHocphan;
                $danhGiaHocPhan->save();
            }
        }

        return $khungchuongtrinh;
    }

    public function getThemKeHoachGiangDayData($idDecuong)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->where('id_decuong', $idDecuong)
            ->first();

        $tenhocphan = DB::table('table_hocphan')
            ->where('id', $decuong->id_hocphan)
            ->first();

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $decuong->id_hocphan)
            ->where('khungchuongtrinh', $decuong->khungchuongtrinh)
            ->get();

        $idHocphan = $decuong->id_hocphan;
        $khungchuongtrinh = $decuong->khungchuongtrinh;

        $allDghp = DB::table('table_danhgiahocphan')
            ->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')
            ->where('table_danhgiahocphan.id_hocphan', $idHocphan)
            ->where('table_danhgiahocphan.khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allTrongso = DB::table('table_trongso_hp')
            ->where('id_hp', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allBaidanhgia = [];

        foreach ($allDghp as $vlDghpBdg) {
            $allBaidanhgia[] = $vlDghpBdg->id_baidanhgia_parent;
            $vlDghpBdg->cdr_hocphan = explode('_', $vlDghpBdg->cdr_hocphan);
        }

        $dghpParent = DB::table('table_thanhphandanhgia')
            ->where('id_baidanhgia', 0)
            ->get();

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
            'id_decuong' => $idDecuong,
            'all_trongso' => $allTrongso,
            'tenhocphan' => $tenhocphan,
        ];
    }

    public function storeKeHoachGiangDay($idDecuong, $data)
    {
        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)->first();

        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $keHoachGiangDay = $data['ke_hoach_giang_day'] ?? null;
        $dataKhgd = $this->array_2d($data['ke_hoach_giang_day'] ?? [], 3);

        $dataKhgdThuchanh = $this->array_2d($data['ke_hoach_giang_day_thuchanh'] ?? [], 3);

        $baiDanhGia = $data['bai_danh_gia'] ?? null;
        $chuanDauRa = $data['chuan_dau_ra'] ?? null;

        $baiDanhGiaThuchanh = $data['bai_danh_gia_thuchanh'] ?? null;
        $chuanDauRaThuchanh = $data['chuan_dau_ra_thuchanh'] ?? null;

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

    public function getSuaKeHoachGiangDayData($idDecuong)
    {
        $decuongDghp = DB::table('table_decuongchitiet')
            ->where('id_decuong', $idDecuong)
            ->first();

        $tenhocphan = DB::table('table_hocphan')
            ->where('id', $decuongDghp->id_hocphan)
            ->first();

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $decuongDghp->id_hocphan)
            ->where('khungchuongtrinh', $decuongDghp->khungchuongtrinh)
            ->get();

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

        $allEditKhgd = DB::table('table_decuongchitiet_noidunggiangday as m')
            ->join('table_hocphan_noidung as n', 'm.hocphan_noidung_id', '=', 'n.id')
            ->where('m.id_hocphan', $idHocphan)
            ->where('n.thuochocphan', '0')
            ->where('m.khungchuongtrinh_id', $khungchuongtrinh)
            ->orderBy('n.buoi', 'ASC')
            ->select('n.*', 'm.cdrhocphan as dcct_cdrhocphan')
            ->get();

        $allEditKhgdThuchanh = DB::table('table_decuongchitiet_noidunggiangday as m')
            ->join('table_hocphan_noidung as n', 'm.hocphan_noidung_id', '=', 'n.id')
            ->where('m.id_hocphan', $idHocphan)
            ->where('n.thuochocphan', '1')
            ->where('m.khungchuongtrinh_id', $khungchuongtrinh)
            ->orderBy('n.buoi', 'ASC')
            ->select('n.*', 'm.cdrhocphan as dcct_cdrhocphan')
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
            'id_decuong' => $idDecuong,
            'all_edit_khgd' => $allEditKhgd,
            'all_edit_khgd_thuchanh' => $allEditKhgdThuchanh,
            'all_trongso' => $allTrongso,
            'tenhocphan' => $tenhocphan,
        ];
    }

    public function tach_khgd($string)
    {
        $tach = explode('_', $string);
        $gop = '';

        for ($i = 0; $i < count($tach); $i++) {
            $gop .= trim($tach[$i]) . "\n";
        }

        $result = rtrim($gop, '\n');

        return $result;
    }

    public function updateKeHoachGiangDay($idDecuong, $data)
    {
        $decuongDghp = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)
            ->first();

        $idHocphan = $decuongDghp->id_hocphan;
        $khungchuongtrinh = $decuongDghp->khungchuongtrinh;

        $keHoachGiangDay = $data['ke_hoach_giang_day'] ?? null;
        $dataKhgd = $this->array_2d($data['ke_hoach_giang_day'] ?? [], 3);

        $dataKhgdThuchanh = $this->array_2d($data['ke_hoach_giang_day_thuchanh'] ?? [], 3);

        $baiDanhGia = $data['bai_danh_gia'] ?? null;
        $chuanDauRa = $data['chuan_dau_ra'] ?? null;

        $baiDanhGiaThuchanh = $data['bai_danh_gia_thuchanh'] ?? null;
        $chuanDauRaThuchanh = $data['chuan_dau_ra_thuchanh'] ?? null;

        $deletekhgd = kehoachgiangday::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh);
        $deletekhgd->delete();

        if (isset($dataKhgd) && null != $dataKhgd) {
            $buoiLt = 1;

            foreach ($dataKhgd as $valueDataKhgd) {
                $vlKhgd0 = $this->tach_hop_khgd($valueDataKhgd[0]);
                $vlKhgd1 = $this->tach_hop_khgd($valueDataKhgd[1]);

                $kehoachgiangday = new kehoachgiangday();
                $kehoachgiangday->buoi = $buoiLt;
                $kehoachgiangday->noidung_chuong = $vlKhgd0;
                $kehoachgiangday->hoatdongdayhoc = $vlKhgd1;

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

                $kehoachgiangday->baidanhgia = $bdg;
                $kehoachgiangday->cdrhocphan = $cdr;

                $kehoachgiangday->id_hocphan = $idHocphan;
                $kehoachgiangday->thuochocphan = '0';
                $kehoachgiangday->khungchuongtrinh = $khungchuongtrinh;

                $kehoachgiangday->save();

                $buoiLt++;
            }
        }

        if (isset($dataKhgdThuchanh) && null != $dataKhgdThuchanh) {
            $buoiTh = 1;

            foreach ($dataKhgdThuchanh as $valueDataKhgdThuchanh) {
                $vlKhgdThuchanh0 = $this->tach_hop_khgd($valueDataKhgdThuchanh[0]);
                $vlKhgdThuchanh1 = $this->tach_hop_khgd($valueDataKhgdThuchanh[1]);

                $kehoachgiangdaythuchanh = new kehoachgiangday();
                $kehoachgiangdaythuchanh->buoi = $buoiTh;
                $kehoachgiangdaythuchanh->noidung_chuong = $vlKhgdThuchanh0;
                $kehoachgiangdaythuchanh->hoatdongdayhoc = $vlKhgdThuchanh1;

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

                $kehoachgiangdaythuchanh->baidanhgia = $bdgThuchanh;
                $kehoachgiangdaythuchanh->cdrhocphan = $cdrThuchanh;

                $kehoachgiangdaythuchanh->id_hocphan = $idHocphan;
                $kehoachgiangdaythuchanh->thuochocphan = '1';
                $kehoachgiangdaythuchanh->khungchuongtrinh = $khungchuongtrinh;

                $kehoachgiangdaythuchanh->save();

                $buoiTh++;
            }
        }

        return $khungchuongtrinh;
    }

    public function duplicateDeCuong($data, $listIdGvdc, $tltkGiaotrinh, $tltkSach)
    {
        $deCuong = new decuongchitiet();
        $deCuong->id_hocphan = $data['id_ten_hoc_phan'];
        $deCuong->phanbo_lythuyet = $data['so_tiet_ly_thuyet'];
        $deCuong->phanbo_baitap = $data['so_tiet_bai_tap'];
        $deCuong->phanbo_thuchanh = $data['so_tiet_thuc_hanh'];
        $deCuong->phanbo_tuhoc = $data['so_tiet_tu_hoc'];
        $deCuong->giangvienphutrach_id = $data['id_giang_vien_phu_trach'];
        $deCuong->khungchuongtrinh = $data['khungchuongtrinh'];

        $listGvdcStr = '';

        if (!empty($listIdGvdc)) {
            $listGvdcStr = implode('_', $listIdGvdc);
        }
        $deCuong->gv_daycung = $listGvdcStr;
        $deCuong->khoaphutrach = $data['khoa_phu_trach'];
        $deCuong->loaihocphan = $data['loai_hoc_phan'];
        $deCuong->khoikienthuc = $data['khoi_kien_thuc'];
        $deCuong->mota_tomtat = $data['mota_tomtat'];
        $deCuong->muctieu_kienthuc = $data['muctieu_kienthuc'];
        $deCuong->muctieu_kynang = $data['muctiey_kynang'];
        $deCuong->muctieu_thaido = $data['muctieu_thaido'];
        $deCuong->nhiemvu = $data['nhiemvu'];
        $deCuong->ngaypheduyet = strtotime($data['ngay_phe_duyet']);
        $deCuong->save();

        if (!empty($tltkGiaotrinh)) {
            $arr = $this->array_2d($tltkGiaotrinh, 6);

            foreach ($arr as $val) {
                $obj = new tailieuthamkhao();
                $obj->tentacgia = $val[0];
                $obj->namxuatban = $val[1];
                $obj->tensach = $val[2];
                $obj->noixuatban = $val[3];
                $obj->nhaxuatban = $val[4];
                $obj->url = $val[5];
                $obj->loaitailieu = 0;
                $obj->id_hocphan = $data['id_ten_hoc_phan'];
                $obj->khungchuongtrinh = $data['khungchuongtrinh'];
                $obj->save();
            }
        }

        if (!empty($tltkSach)) {
            $arr = $this->array_2d($tltkSach, 6);

            foreach ($arr as $val) {
                $obj = new tailieuthamkhao();
                $obj->tentacgia = $val[0];
                $obj->namxuatban = $val[1];
                $obj->tensach = $val[2];
                $obj->noixuatban = $val[3];
                $obj->nhaxuatban = $val[4];
                $obj->url = $val[5];
                $obj->loaitailieu = 1;
                $obj->id_hocphan = $data['id_ten_hoc_phan'];
                $obj->khungchuongtrinh = $data['khungchuongtrinh'];
                $obj->save();
            }
        }

        $allDanhgiahocphan = danhgiahocphan::where('id_hocphan', $data['id_ten_hoc_phan'])
            ->where('khungchuongtrinh', $data['khungchuongtrinh_cu'])
            ->get();

        foreach ($allDanhgiahocphan as $val) {
            $newObj = new danhgiahocphan();
            $newObj->phuongphapdanhgia = $val->phuongphapdanhgia;
            $newObj->trongsobaidanhgia = $val->trongsobaidanhgia;
            $newObj->id_baidanhgia = $val->id_baidanhgia;
            $newObj->id_baidanhgia_parent = $val->id_baidanhgia_parent;
            $newObj->id_hocphan = $val->id_hocphan;
            $newObj->khungchuongtrinh = $data['khungchuongtrinh'];
            $newObj->cdr_hocphan = $val->cdr_hocphan;
            $newObj->save();
        }

        $allKehoachgiangday = kehoachgiangday::where('id_hocphan', $data['id_ten_hoc_phan'])
            ->where('khungchuongtrinh', $data['khungchuongtrinh_cu'])
            ->get();

        foreach ($allKehoachgiangday as $val) {
            $newObj = new kehoachgiangday();
            $newObj->buoi = $val->buoi;
            $newObj->noidung_chuong = $val->noidung_chuong;
            $newObj->hoatdongdayhoc = $val->hoatdongdayhoc;
            $newObj->baidanhgia = $val->baidanhgia;
            $newObj->cdrhocphan = $val->cdrhocphan;
            $newObj->id_hocphan = $val->id_hocphan;
            $newObj->thuochocphan = $val->thuochocphan;
            $newObj->khungchuongtrinh = $data['khungchuongtrinh'];
            $newObj->save();
        }

        $allTrongsohocphan = trongsohocphan::where('id_hp', $data['id_ten_hoc_phan'])
            ->where('khungchuongtrinh', $data['khungchuongtrinh_cu'])
            ->get();

        foreach ($allTrongsohocphan as $val) {
            $newObj = new trongsohocphan();
            $newObj->id_hp = $val->id_hp;
            $newObj->id_trongso = $val->id_trongso;
            $newObj->trongso = $val->trongso;
            $newObj->trangthai = 0;
            $newObj->khungchuongtrinh = $data['khungchuongtrinh'];
            $newObj->save();
        }

        return $data['khungchuongtrinh'];
    }

    public function deleteDeCuong($idDecuong)
    {
        $xoadecuong = DB::table('table_decuongchitiet')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('id_decuong', $idDecuong)
            ->first();

        if (!$xoadecuong) {
            return null;
        }

        $idHocphan = $xoadecuong->id_hocphan;
        $khungchuongtrinh = $xoadecuong->khungchuongtrinh;

        danhgiahocphan::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();
        trongsohocphan::where('id_hp', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();
        kehoachgiangday::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();
        chuandauramonhoc::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();
        moilienhecloplo::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();
        DB::table('table_decuongchitiet_moilienhe_clo_pi')->where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();
        tailieuthamkhao::where('id_hocphan', $idHocphan)->where('khungchuongtrinh', $khungchuongtrinh)->delete();

        decuongchitiet::destroy($idDecuong);

        return $khungchuongtrinh;
    }

    public function getNhanBanDeCuongData($idDecuong, $idKhung)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('table_decuongchitiet.id_decuong', $idDecuong)
            ->first();

        $khungchuongtrinhCu = $allDecuong->khungchuongtrinh;

        $khungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $khungchuongtrinh = $this->data_khungchuongtrinh($khungchuongtrinh, 0);

        $listGvdc = [];

        if (null != $allDecuong->gv_daycung) {
            $idGvdc1 = explode('_', $allDecuong->gv_daycung);

            foreach ($idGvdc1 as $value) {
                $gv = DB::table('table_giangvien')->where('id', $value)->first();

                if ($gv) {
                    $child = [];
                    $child['id_gv'] = $gv->id;
                    $child['ten_gv'] = $gv->hodem . ' ' . $gv->ten;
                    $listGvdc[] = $child;
                }
            }
        }

        $idHocphan = $allDecuong->id_hocphan;
        $tenHocphan = DB::table('table_hocphan')->where('id', $allDecuong->id_hocphan)->first()->tenhocphan;

        $this->processCLOCopy($idHocphan, $allDecuong->khungchuongtrinh, $idKhung);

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
            'all_decuong' => $allDecuong,
            'list_gvdc' => $listGvdc,
            'ten_hocphan' => $tenHocphan,
            'khungchuongtrinh' => $khungchuongtrinh,
            'all_tltk_giaotrinh' => $allTltkGiaotrinh,
            'all_tltk_sach' => $allTltkSach,
            'id_hocphan' => $idHocphan,
            'id_khung' => $idKhung,
            'khungchuongtrinh_cu' => $khungchuongtrinhCu,
        ];
    }

    private function processCLOCopy($idHocphan, $oldKhung, $newKhung)
    {
        $allChuandauraCu = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $oldKhung)
            ->get();

        $allChuandauraHientai = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $newKhung)
            ->get();

        foreach ($allChuandauraCu as $valueAllChuandauraCu) {
            $allClo = DB::table('table_chuandaura_monhoc')
                ->where('id_hocphan', $idHocphan)
                ->where('khungchuongtrinh', $newKhung)
                ->orderBy('stt', 'desc')
                ->first();

            $sttClo = $allClo ? $allClo->stt : 0;

            if (count($allChuandauraHientai)) {
                foreach ($allChuandauraHientai as $valueAllChuandauraHientai) {
                    if (
                        $valueAllChuandauraCu->noi_dung != $valueAllChuandauraHientai->noi_dung &&
                        $valueAllChuandauraCu->id_hocphan != $valueAllChuandauraHientai->id_hocphan &&
                        $valueAllChuandauraCu->khungchuongtrinh != $valueAllChuandauraHientai->khungchuongtrinh
                    ) {
                        $saveClo = new chuandauramonhoc();
                        $saveClo->stt = $sttClo + 1;
                        $saveClo->noi_dung = $valueAllChuandauraCu->noi_dung;
                        $saveClo->id_hocphan = $idHocphan;
                        $saveClo->khungchuongtrinh = $newKhung;
                        $saveClo->save();
                    }
                }
            } else {
                $saveClo = new chuandauramonhoc();
                $saveClo->stt = $sttClo + 1;
                $saveClo->noi_dung = $valueAllChuandauraCu->noi_dung;
                $saveClo->id_hocphan = $idHocphan;
                $saveClo->khungchuongtrinh = $newKhung;
                $saveClo->save();
            }
        }
    }

    public function getDeCuongFullDetails($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_decuongchitiet.khoaphutrach', 'table_khoa.id')
            ->join('table_khungchuongtrinh', 'table_decuongchitiet.khungchuongtrinh', 'table_khungchuongtrinh.id')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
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

        $idHocphan = $allDecuong->id_hocphan;
        $khungchuongtrinh = $allDecuong->khungchuongtrinh;

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allDghp = DB::table('table_danhgiahocphan')
            ->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')
            ->where('table_danhgiahocphan.id_hocphan', $idHocphan)
            ->where('table_danhgiahocphan.khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allTrongso = DB::table('table_trongso_hp')
            ->where('id_hp', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $processedDghp = $this->processAssessmentStructure($allDghp);
        $baidanhgia = $processedDghp['baidanhgia'];
        $allDghp = $processedDghp['all_dghp'];

        $allKehoachgiangdayLt = DB::table('table_hocphan_noidung')
            ->where('thuochocphan', '0')
            ->where('id_hocphan', $idHocphan)
            ->get();

        $allKehoachgiangdayTh = DB::table('table_hocphan_noidung')
            ->where('thuochocphan', '1')
            ->where('id_hocphan', $idHocphan)
            ->get();

        foreach ($allKehoachgiangdayLt as $vlKehoachgiangdayLt) {
            $vlKehoachgiangdayLt->noidung_chuong = array_map('trim', explode('_', $vlKehoachgiangdayLt->noidung_chuong));
            $vlKehoachgiangdayLt->hoatdongdayhoc = array_map('trim', explode('_', $vlKehoachgiangdayLt->hoatdongdayhoc));
            $vlKehoachgiangdayLt->cdrhocphan = explode('_', $vlKehoachgiangdayLt->cdrhocphan);
            $vlKehoachgiangdayLt->baidanhgia = explode('_', $vlKehoachgiangdayLt->baidanhgia);
        }

        foreach ($allKehoachgiangdayTh as $vlKehoachgiangdayTh) {
            $vlKehoachgiangdayTh->noidung_chuong = array_map('trim', explode('_', $vlKehoachgiangdayTh->noidung_chuong));
            $vlKehoachgiangdayTh->hoatdongdayhoc = array_map('trim', explode('_', $vlKehoachgiangdayTh->hoatdongdayhoc));
            $vlKehoachgiangdayTh->cdrhocphan = explode('_', $vlKehoachgiangdayTh->cdrhocphan);
            $vlKehoachgiangdayTh->baidanhgia = explode('_', $vlKehoachgiangdayTh->baidanhgia);
        }

        $allTailieuthamkhaoGiaotrinh = DB::table('table_tailieuthamkhao')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->where('loaitailieu', 0)
            ->get();

        $allTailieuthamkhaoSach = DB::table('table_tailieuthamkhao')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('loaitailieu', 1)
            ->get();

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
            'all_tailieuthamkhao_giaotrinh' => $allTailieuthamkhaoGiaotrinh,
            'all_tailieuthamkhao_sach' => $allTailieuthamkhaoSach,
        ];
    }

    private function processAssessmentStructure($allDghp)
    {
        $dghpParent = DB::table('table_thanhphandanhgia')->where('id_baidanhgia', 0)->get();

        foreach ($allDghp as $valueChild) {
            foreach ($dghpParent as $valueParent) {
                if ($valueChild->id_baidanhgia_parent == $valueParent->id) {
                    $valueChild->ten_thanhphandanhgia_parent = $valueParent->ten_thanhphandanhgia;
                }
            }
            $valueChild->cdr_hocphan = explode('_', $valueChild->cdr_hocphan);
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

        return ['all_dghp' => $allDghp, 'baidanhgia' => $baidanhgia];
    }

    public function getDanhSachDecuongByKhoa($idKhoa)
    {
        return DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('khoaphutrach', $idKhoa)
            ->get();
    }

    public function getKhoaName($idKhoa)
    {
        $khoa = DB::table('table_khoa')->where('id', $idKhoa)->first();

        return $khoa ? $khoa->tenKhoa : '';
    }

    public function attachStatusFlags($allDecuong)
    {
        $danhsachDanhgiahocphan = DB::table('table_danhgiahocphan')->select('id_hocphan')->distinct()->get();
        $danhsachKehoachgiangday = DB::table('table_hocphan_noidung')->select('id_hocphan')->distinct()->get();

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

        return $allDecuong;
    }

    public function getAllThanhPhanDanhGiaChild()
    {
        return DB::table('table_thanhphandanhgia')->where('id_baidanhgia', '!=', 0)->get();
    }

    public function getAllDanhGiaHocPhanByHocPhan($idHocphan)
    {
        return DB::table('table_danhgiahocphan')->where('id_hocphan', $idHocphan)->get();
    }

    public function getDeCuongForView($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_decuongchitiet.khoaphutrach', 'table_khoa.id')
            ->join('table_khungchuongtrinh', 'table_decuongchitiet.khungchuongtrinh', 'table_khungchuongtrinh.id')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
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

        $idHocphan = $allDecuong->id_hocphan;
        $khungchuongtrinh = $allDecuong->khungchuongtrinh;

        $allCdr = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allDghp = DB::table('table_danhgiahocphan')
            ->join('table_thanhphandanhgia', 'table_danhgiahocphan.id_baidanhgia', 'table_thanhphandanhgia.id')
            ->where('table_danhgiahocphan.id_hocphan', $idHocphan)
            ->where('table_danhgiahocphan.khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allTrongso = DB::table('table_trongso_hp')
            ->where('id_hp', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $processedDghp = $this->processAssessmentStructure($allDghp);
        $baidanhgia = $processedDghp['baidanhgia'];
        $allDghp = $processedDghp['all_dghp'];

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

        $allTailieuthamkhaoGiaotrinh = DB::table('table_tailieuthamkhao')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->where('loaitailieu', 0)
            ->get();

        $allTailieuthamkhaoSach = DB::table('table_tailieuthamkhao')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $allDecuong->khungchuongtrinh)
            ->where('loaitailieu', 1)
            ->get();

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
            'all_tailieuthamkhao_giaotrinh' => $allTailieuthamkhaoGiaotrinh,
            'all_tailieuthamkhao_sach' => $allTailieuthamkhaoSach,
        ];
    }

    public function getChonNganhDeCuongData()
    {
        $allHocphan = DB::table('table_hocphan')->get();
        $allKhoa = DB::table('table_khoa')->get();
        $allNamhoc = DB::table('table_namhoc_hocky')->orderBy('id', 'DESC')->get();

        return [
            'all_hocphan' => $allHocphan,
            'all_khoa' => $allKhoa,
            'all_namhoc' => $allNamhoc,
        ];
    }

    public function getMaTranLienKetPloPiHpData($idKhung)
    {
        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();

        $allPLO = [];

        if (0 == $khunghientai->isKhungnangcao) {
            $allPLORaw = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->get();

            foreach ($allPLORaw as $val) {
                $allPLO[] = $val;
            }
        } else {
            $chuandauraParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khunghientai->isKhungnangcao)
                ->get();

            $chuandauraChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->get();

            foreach ($chuandauraParent as $valueParent) {
                $allPLO[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $allPLO[] = $valueChild;
            }
        }

        $tongPi = 0;
        $allPI = [];

        foreach ($allPLO as $valueAllPLO) {
            $allChuandauraChungChitiet = DB::table('table_chuandaura_chung_chitiet')
                ->where('id_cdr_chung', $valueAllPLO->id_cdr_chung)
                ->orderBy('id_cdr_chung', 'ASC')
                ->get();

            $valueAllPLO->count_pli = count($allChuandauraChungChitiet);
            $sttPi = 1;

            if (count($allChuandauraChungChitiet) > 0) {
                foreach ($allChuandauraChungChitiet as $valueAllChuandauraChungChitiet) {
                    $tongPi++;
                    $valueAllChuandauraChungChitiet->stt_pi = $sttPi++;
                    $allPI[] = $valueAllChuandauraChungChitiet;
                }
            } else {
                $tongPi++;
                $object = new \stdClass();
                $object->noPI = 'no pi';
                $allPI[] = $object;
            }
        }

        $sttPI = 1;
        $checkSttPi = 0;

        foreach ($allPI as $valueAllPI) {
            if (!isset($valueAllPI->noPI)) {
                if (isset($checkSttPiVal)) { // Rename local var to avoid confusion
                    if ($checkSttPiVal != $valueAllPI->id_cdr_chung) {
                        $sttPI++;
                    }
                }
                $checkSttPiVal = $valueAllPI->id_cdr_chung;
                $valueAllPI->sothutupi = $sttPI . '.' . $valueAllPI->stt_pi;
            }
        }

        $allHocphan = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('hocky', 'ASC')
            ->get();

        $allMoilienhe = DB::table('table_decuongchitiet_moilienhe_clo_pi')
            ->where('khungchuongtrinh', $idKhung)
            ->get();

        $tongsoTC = 0;

        foreach ($allHocphan as $valueHp) {
            $tongsoTC += $valueHp->soTC;
        }

        return [
            'tong_pi' => $tongPi,
            'all_PLO' => $allPLO,
            'all_PI' => $allPI,
            'all_hocphan' => $allHocphan,
            'all_moilienhe' => $allMoilienhe,
            'tongso_TC' => $tongsoTC,
            'khungchuongtrinh' => $khunghientai,
        ];
    }

    public function getMaTranLienKetPloPiCloData($idDecuong, $idKhung)
    {
        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();

        $allPLO = [];

        if (0 == $khunghientai->isKhungnangcao) {
            $allPLORaw = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->get();

            foreach ($allPLORaw as $val) {
                $allPLO[] = $val;
            }
        } else {
            $chuandauraParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khunghientai->isKhungnangcao)
                ->get();

            $chuandauraChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->get();

            foreach ($chuandauraParent as $valueParent) {
                $allPLO[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $allPLO[] = $valueChild;
            }
        }

        $allPI = [];
        $tongPi = 0;

        foreach ($allPLO as $valueAllPLO) {
            $allChuandauraChungChitiet = DB::table('table_chuandaura_chung_chitiet')
                ->where('id_cdr_chung', $valueAllPLO->id_cdr_chung)
                ->orderBy('id_cdr_chung', 'ASC')
                ->get();

            $valueAllPLO->count_pli = count($allChuandauraChungChitiet);
            $sttPi = 1;

            if (count($allChuandauraChungChitiet) > 0) {
                foreach ($allChuandauraChungChitiet as $valueAllChuandauraChungChitiet) {
                    $tongPi++;
                    $valueAllChuandauraChungChitiet->stt_pi = $sttPi++;
                    $allPI[] = $valueAllChuandauraChungChitiet;
                }
            } else {
                $tongPi++;
                $object = new \stdClass();
                $object->noPI = 'no pi';
                $allPI[] = $object;
            }
        }

        $sttPI = 1;
        $checkSttPiVal = 0;

        foreach ($allPI as $valueAllPI) {
            if (!isset($valueAllPI->noPI)) {
                if (isset($checkSttPiVal)) {
                    if ($checkSttPiVal != $valueAllPI->id_cdr_chung) {
                        $sttPI++;
                    }
                }
                $checkSttPiVal = $valueAllPI->id_cdr_chung;
                $valueAllPI->sothutupi = $sttPI . '.' . $valueAllPI->stt_pi;
            }
        }

        $decuong = DB::table('table_decuongchitiet')
            ->where('id_decuong', $idDecuong)
            ->first();

        $allClo = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $decuong->id_hocphan)
            ->where('khungchuongtrinh', $decuong->khungchuongtrinh)
            ->get();

        $allMoilienhe = DB::table('table_decuongchitiet_moilienhe_clo_pi')
            ->where('id_hocphan', $decuong->id_hocphan)
            ->where('khungchuongtrinh', $idKhung)
            ->get();

        return [
            'tong_pi' => $tongPi,
            'all_PLO' => $allPLO,
            'all_PI' => $allPI,
            'all_clo' => $allClo,
            'all_moilienhe' => $allMoilienhe,
            'decuong' => $decuong,
        ];
    }

    public function getMaTranLienKetPoPloData($idKhung)
    {
        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();

        // PLO List
        $columnPlo = [];

        if (0 == $khunghientai->isKhungnangcao) {
            $allPLORaw = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->orderBy('ten_plo', 'ASC')
                ->get();

            foreach ($allPLORaw as $val) {
                $columnPlo[] = $val;
            }
        } else {
            $chuandauraParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khunghientai->isKhungnangcao)
                ->orderBy('ten_plo', 'ASC')
                ->get();

            $chuandauraChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->orderBy('ten_plo', 'ASC')
                ->get();

            foreach ($chuandauraParent as $valueParent) {
                $columnPlo[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $columnPlo[] = $valueChild;
            }
        }
        // Build PI list with sothutupi, grouped by PLO (matching getMaTranLienKetPloPiHpData pattern)
        $tongPi = 0;
        $allPi = [];

        foreach ($columnPlo as $plo) {
            $allChuandauraChungChitiet = DB::table('table_chuandaura_chung_chitiet')
                ->where('id_cdr_chung', $plo->id_cdr_chung)
                ->orderBy('id_cdr_chung', 'ASC')
                ->get();

            $plo->count_pli = count($allChuandauraChungChitiet);
            $sttPi = 1;

            if (count($allChuandauraChungChitiet) > 0) {
                foreach ($allChuandauraChungChitiet as $val) {
                    $tongPi++;
                    $val->stt_pi = $sttPi++;
                    $allPi[] = $val;
                }
            } else {
                $tongPi++;
                $plo->count_pli = 1; // At least 1 column span if no PIs
                $object = new \stdClass();
                $object->noPI = 'no pi';
                $allPi[] = $object;
            }
        }

        $sttPI = 1;
        $checkSttPiVal = 0;

        foreach ($allPi as $valueAllPI) {
            if (!isset($valueAllPI->noPI)) {
                if ($checkSttPiVal != 0) {
                    if ($checkSttPiVal != $valueAllPI->id_cdr_chung) {
                        $sttPI++;
                    }
                }
                $checkSttPiVal = $valueAllPI->id_cdr_chung;
                $valueAllPI->sothutupi = $sttPI . '.' . $valueAllPI->stt_pi;
            }
        }
        // PO List
        $rowPo = DB::table('table_khungchuongtrinh_muctieu')
            ->where('id_khung', $idKhung)
            ->orderBy('ten_po', 'ASC')
            ->get();

        $allMoilienhe = DB::table('table_moilienhe_po_plo')
            ->where('id_khung', $idKhung)
            ->get();

        return [
            'column_plo' => $columnPlo,
            'row_po' => $rowPo,
            'all_moilienhe' => $allMoilienhe,
            'khungchuongtrinh' => $khunghientai,
            'all_PI' => $allPi,
            'tong_pi' => $tongPi,
        ];
    }

    public function getDeCuongMoiFullDetails($idDecuong)
    {
        $data = $this->getDeCuongFullDetails($idDecuong);

        // Add Matrix Data
        $idHocphan = $data['id_hocphan'] ?? $data['all_decuong']->id_hocphan;
        $khungchuongtrinh = $data['khungchuongtrinh'] ?? $data['all_decuong']->khungchuongtrinh;
        $idKhung = $khungchuongtrinh;

        $matrixData = $this->getMaTranLienKetPloPiCloData($idDecuong, $idKhung);

        $data['column_plo'] = $matrixData['all_PLO'];
        $data['all_PI'] = $matrixData['all_PI'];
        $data['all_moilienhe'] = $matrixData['all_moilienhe'];
        $data['tong_pi'] = $matrixData['tong_pi'];

        return $data;
    }

    // ──────────────── Methods migrated from DeCuongChiTietController ────────────────

    public function storeDeCuongBase(SyllabusBaseDTO $dto): void
    {
        $deCuong = new decuongchitiet();
        $deCuong->id_hocphan = $dto->id_hocphan;
        $deCuong->phanbo_lythuyet = $dto->phanbo_lythuyet;
        $deCuong->phanbo_baitap = $dto->phanbo_baitap;
        $deCuong->phanbo_thuchanh = $dto->phanbo_thuchanh;
        $deCuong->phanbo_tuhoc = $dto->phanbo_tuhoc;
        $deCuong->giangvienphutrach_id = $dto->giangvienphutrach_id;
        $deCuong->gv_daycung = $this->buildGvDayCungString($dto->list_id_gvdc);
        $deCuong->khoaphutrach = $dto->khoaphutrach;
        $deCuong->id_nganh = $dto->id_nganh;
        $deCuong->loaihocphan = $dto->loaihocphan;
        $deCuong->khoikienthuc = $dto->khoikienthuc;
        $deCuong->mota_tomtat = $dto->mota_tomtat;
        $deCuong->muctieu = $dto->muctieu;
        $deCuong->muctieu_kienthuc = $dto->muctieu_kienthuc;
        $deCuong->muctieu_kynang = $dto->muctieu_kynang;
        $deCuong->muctieu_thaido = $dto->muctieu_thaido;
        $deCuong->nhiemvu = $dto->nhiemvu;
        $deCuong->tailieuthamkhao_giaotrinh = $dto->tailieuthamkhao_giaotrinh;
        $deCuong->tailieuthamkhao_sach = $dto->tailieuthamkhao_sach;
        $deCuong->ngaypheduyet = strtotime($dto->ngaypheduyet);
        $deCuong->save();

        $idDeCuong = $deCuong->id_decuong;

        if ($dto->list_cdr) {
            $cdrMonhoc = $this->array_2d($dto->list_cdr, 2);

            foreach ($cdrMonhoc as $value) {
                $chuandauraMonhoc = new chuandauramonhoc();
                $chuandauraMonhoc->id_cdr_chung = $value[0];
                $chuandauraMonhoc->noi_dung = $value[1];
                $chuandauraMonhoc->id_decuong = $idDeCuong;
                $chuandauraMonhoc->save();
            }
        }
    }

    public function updateDeCuongBase(int $idDecuong, SyllabusBaseDTO $dto): void
    {
        $deCuong = decuongchitiet::find($idDecuong);

        if (!$deCuong) {
            return;
        }

        $deCuong->id_hocphan = $dto->id_hocphan;
        $deCuong->phanbo_lythuyet = $dto->phanbo_lythuyet;
        $deCuong->phanbo_baitap = $dto->phanbo_baitap;
        $deCuong->phanbo_thuchanh = $dto->phanbo_thuchanh;
        $deCuong->phanbo_tuhoc = $dto->phanbo_tuhoc;
        $deCuong->giangvienphutrach_id = $dto->giangvienphutrach_id;
        $deCuong->gv_daycung = $this->buildGvDayCungString($dto->list_id_gvdc);
        $deCuong->khoaphutrach = $dto->khoaphutrach;
        $deCuong->id_nganh = $dto->id_nganh;
        $deCuong->loaihocphan = $dto->loaihocphan;
        $deCuong->khoikienthuc = $dto->khoikienthuc;
        $deCuong->mota_tomtat = $dto->mota_tomtat;
        $deCuong->muctieu = $dto->muctieu;
        $deCuong->muctieu_kienthuc = $dto->muctieu_kienthuc;
        $deCuong->muctieu_kynang = $dto->muctieu_kynang;
        $deCuong->muctieu_thaido = $dto->muctieu_thaido;
        $deCuong->nhiemvu = $dto->nhiemvu;
        $deCuong->tailieuthamkhao_giaotrinh = $dto->tailieuthamkhao_giaotrinh;
        $deCuong->tailieuthamkhao_sach = $dto->tailieuthamkhao_sach;
        $deCuong->ngaypheduyet = strtotime($dto->ngaypheduyet);
        $deCuong->save();

        chuandauramonhoc::where('id_decuong', $idDecuong)->delete();

        if ($dto->list_cdr) {
            $cdrMonhoc = $this->array_2d($dto->list_cdr, 2);

            foreach ($cdrMonhoc as $value) {
                $chuandauraMonhoc = new chuandauramonhoc();
                $chuandauraMonhoc->id_cdr_chung = $value[0];
                $chuandauraMonhoc->noi_dung = $value[1];
                $chuandauraMonhoc->id_decuong = $idDecuong;
                $chuandauraMonhoc->save();
            }
        }
    }

    public function deleteDghpAndTrongso(int $idHocphan): void
    {
        danhgiahocphan::where('id_hocphan', $idHocphan)->delete();
        trongsohocphan::where('id_lhp', $idHocphan)->delete();
    }

    public function deleteKhgd(int $idHocphan): void
    {
        kehoachgiangday::where('id_hocphan', $idHocphan)->delete();
    }

    public function saveTrongSoThanhPhan(int $idHocphan, CourseAssessmentDTO $dto): void
    {
        $fields = [
            1 => $dto->trongSoThanhPhan1,
            2 => $dto->trongSoThanhPhan2,
            3 => $dto->trongSoThanhPhan3,
            4 => $dto->trongSoThanhPhan4,
        ];

        foreach ($fields as $idTrongso => $value) {
            if ($value > 0) {
                $ts = new \App\Entity\trongsohocphan();
                $ts->id_lhp = $idHocphan;
                $ts->id_trongso = $idTrongso;
                $ts->trongso = $value / 100;
                $ts->trangthai = 0;
                $ts->save();
            }
        }
    }

    public function saveDghpRecords(?array $dataDghp, int $idHocphan, ?array $chuandaura): void
    {
        if (null == $dataDghp) {
            return;
        }

        foreach ($dataDghp as $valueDataDghp) {
            $danhGiaHocPhan = new \App\Entity\danhgiahocphan();
            $danhGiaHocPhan->phuongphapdanhgia = $valueDataDghp[0];
            $danhGiaHocPhan->trongsobaidanhgia = $valueDataDghp[1];
            $danhGiaHocPhan->id_baidanhgia = $valueDataDghp[3];
            $danhGiaHocPhan->id_baidanhgia_parent = $valueDataDghp[2];
            $danhGiaHocPhan->id_hocphan = $idHocphan;

            $cdrHocphan = '';

            if ($chuandaura) {
                foreach ($chuandaura as $valueChuandaura) {
                    $parts = explode('_', $valueChuandaura);

                    if ((int)$parts[0] == $valueDataDghp[3]) {
                        $cdrHocphan .= $parts[1] . '_';
                    }
                }
                $cdrHocphan = rtrim($cdrHocphan, '_');
            }

            $danhGiaHocPhan->cdr_hocphan = $cdrHocphan;
            $danhGiaHocPhan->save();
        }
    }

    public function saveKeHoachGiangDay(?array $data, int $idHocphan, string $loai, ?array $baiDanhGia, ?array $chuanDauRa, ?string $namhoc, ?string $hocky): void
    {
        if (!$data) {
            return;
        }

        foreach ($data as $row) {
            $strings = $this->buildBdgCdrStrings($row[2], $baiDanhGia, $chuanDauRa);

            // Create lesson content in table_hocphan_noidung
            $noidung = new HocphanNoidung();
            $noidung->noidung_chuong = $this->tach_hop_khgd($row[0]);
            $noidung->hoatdongdayhoc = $this->tach_hop_khgd($row[1]);
            $noidung->baidanhgia = $strings['bdg'];
            $noidung->cdrhocphan = $strings['cdr'];
            $noidung->id_hocphan = $idHocphan;
            $noidung->thuochocphan = $loai;
            $noidung->save();
        }
    }

    private function buildGvDayCungString(?array $list): string
    {
        if (!$list) {
            return '';
        }

        return rtrim(implode('_', $list), '_');
    }
}
