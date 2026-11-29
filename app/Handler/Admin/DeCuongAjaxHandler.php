<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Entity\chuandaurachung;
use App\Entity\chuandauramonhoc;
use App\Entity\moilienhecloplo;
use App\Entity\khungchuongtrinh_khoiluongkienthuc_chitiet;
use App\DTO\Admin\DeCuong\SyllabusQueryDTO;
use App\DTO\Admin\DeCuong\CourseLearningOutcomeDTO;

class DeCuongAjaxHandler
{
    public function searchHocPhan($query)
    {
        $data = DB::table('table_hocphan')->where('tenhocphan', 'LIKE', "%{$query}%")->limit(7)->get();
        $output = '<ul>';
        $temp = 0;

        foreach ($data as $row) {
            $class = (0 == $temp) ? 'class="active"' : '';
            $output .= '<li data-value="' . $row->id . '" ' . $class . ' >' . $row->tenhocphan . '</li>';
            $temp++;
        }
        $output .= '</ul>';

        return $output;
    }

    public function searchGiangVien($query)
    {
        $data = DB::table('table_giangvien')->where('hodem', 'LIKE', "%{$query}%")->orwhere('ten', 'LIKE', "%{$query}%")->limit(7)->get();
        $output = '<ul>';
        $temp = 0;

        foreach ($data as $row) {
            $class = (0 == $temp) ? 'class="active"' : '';
            $output .= '<li data-value="' . $row->id . '" ' . $class . ' >' . $row->chucdanh . '. ' . $row->hodem . ' ' . $row->ten . '</li>';
            $temp++;
        }
        $output .= '</ul>';

        return $output;
    }

    public function searchGiangVienDayCung($query, $idGvptc)
    {
        $data = DB::table('table_giangvien')
            ->where('hodem', 'LIKE', "%{$query}%")
            ->orwhere('ten', 'LIKE', "%{$query}%")
            ->limit(7)->get();

        $output = '<ul>';
        $temp = 0;

        foreach ($data as $row) {
            if ($row->id != $idGvptc) {
                $class = (0 == $temp) ? 'class="active"' : '';
                $output .= '<li data-value="' . $row->id . '" ' . $class . ' >' . $row->chucdanh . '. ' . $row->hodem . ' ' . $row->ten . '</li>';
                $temp++;
            }
        }
        $output .= '</ul>';

        return $output;
    }

    public function getNganhInfo($idNganh, $idHocphan, $khungchuongtrinh)
    {
        $allChuandauraChung = DB::table('table_nganh')->where('id', $idNganh)->first();
        $data = [];

        if (0 == $allChuandauraChung->id_chuyennganh) {
            $data = DB::table('table_chuandaura_chung')->where('id_nganh', $allChuandauraChung->id)->get();
        } else {
            $data1 = DB::table('table_chuandaura_chung')->where('id_nganh', $allChuandauraChung->id_chuyennganh)->get();
            $data2 = DB::table('table_chuandaura_chung')->where('id_nganh', $allChuandauraChung->id)->get();

            foreach ($data1 as $value) {
                $data[] = $value;
            }

            foreach ($data2 as $value) {
                $data[] = $value;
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

        $output = '';
        $sttCdrChung = 1;

        foreach ($data as $valueCdrChung) {
            $output .= '<tr>';
            $output .= '<td class="stt-cdr">' . $sttCdrChung++ . '</td>';
            $output .= '<td class="noi-cdr-chung">' . $valueCdrChung->noidung_cdr_chung . '</td>';
            $output .= '<td class="list-cdr-hoc-phan" id="ds-cdr" >';
            $output .= '<div id="add-parent-cdr-' . $valueCdrChung->id_cdr_chung . '">';

            foreach ($allMoilienhe as $valueAllMoilienhe) {
                if ($valueAllMoilienhe->id_chuandaura_chung == $valueCdrChung->id_cdr_chung) {
                    $output .= '<div class="line-add-cdr">';
                    $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
                    $output .= '<select name="list_cdr[]" multiple="multiple" required size="4" id="select_chuandaura">';

                    foreach ($allChuandaura as $valueAllChuandaura) {
                        $selected = ($valueAllChuandaura->stt == $valueAllMoilienhe->id_chuandaura_monhoc) ? 'selected' : '';
                        $output .= '<option value="' . $valueAllChuandaura->stt . '" ' . $selected . '>' . $valueAllChuandaura->noi_dung . '</option>';
                    }
                    $output .= '</select>';
                    $output .= '<select name="list_cdr[]" multiple="multiple" required id="select_mucdo">';
                    $options = [0 => 'I', 1 => 'R', 2 => 'M'];

                    foreach ($options as $val => $text) {
                        $selected = ($val == $valueAllMoilienhe->mucdo) ? 'selected' : '';
                        $output .= '<option value="' . $val . '" ' . $selected . '>' . $text . '</option>';
                    }
                    $output .= ' </select>';
                    $output .= '<span id="delete-moilienhe" data-value="' . $valueAllMoilienhe->id . '" >Xóa</span>';
                    $output .= '</div>';
                }
            }

            $output .= '<div class="line-add-cdr">';
            $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
            $output .= '<select name="list_cdr[]" multiple="multiple" size="4" id="select_chuandaura">';

            foreach ($allChuandaura as $valueAllChuandaura) {
                $output .= '<option value="' . $valueAllChuandaura->stt . '" >' . $valueAllChuandaura->noi_dung . '</option>';
            }
            $output .= '</select>';
            $output .= '<select name="list_cdr[]" multiple="multiple" id="select_mucdo">';
            $output .= '<option value="0" selected>I</option>';
            $output .= '<option value="1">R</option>';
            $output .= '<option value="2">M</option>';
            $output .= ' </select>';
            $output .= '<h5 id="add-moilienhe" data-value="' . $valueCdrChung->id_cdr_chung . '" >Thêm</h5>';
            $output .= '</div>';
            $output .= '</div>';
            $output .= '</td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function searchDeCuong(SyllabusQueryDTO $dto)
    {
        $queryBuilder = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id');

        if ($dto->departmentId && 0 != $dto->departmentId) {
            $queryBuilder->where('khoaphutrach', $dto->departmentId);
        }

        if ($dto->query) {
            $queryBuilder->where(function ($q) use ($dto) {
                $q->where('tenhocphan', 'LIKE', "%{$dto->query}%")
                    ->orWhere('hodem', 'LIKE', "%{$dto->query}%")
                    ->orWhere('ten', 'LIKE', "%{$dto->query}%");
            });
        }

        $queryBuilder->where('table_decuongchitiet.namhoc', $dto->academicYearId);

        $allDecuong = $queryBuilder->get();

        // Check for has_dghp and has_khgd
        $danhsachDanhgiahocphan = DB::table('table_danhgiahocphan')->select('id_hocphan')->where('namhoc', $dto->academicYearId)->distinct()->pluck('id_hocphan')->toArray();
        $danhsachKehoachgiangday = DB::table('table_hocphan_noidung')->select('id_hocphan')->where('namhoc', $dto->academicYearId)->distinct()->pluck('id_hocphan')->toArray();

        foreach ($allDecuong as $dc) {
            $dc->has_dghp = in_array($dc->id_hocphan, $danhsachDanhgiahocphan) ? 1 : 0;
            $dc->has_khgd = in_array($dc->id_hocphan, $danhsachKehoachgiangday) ? 1 : 0;
        }

        $output = '';
        $stt = 1;

        foreach ($allDecuong as $valueDecuong) {
            $output .= '<tr>';
            $output .= '<td>' . $stt++ . '</td>';
            $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
            $output .= '<td>' . $valueDecuong->hodem . ' ' . $valueDecuong->ten . '</td>';

            $linkDghp = (0 == $valueDecuong->has_dghp) ? "admincp/decuong/danh-gia-hoc-phan/{$valueDecuong->id_decuong}" : "admincp/decuong/edit-danh-gia-hoc-phan/{$valueDecuong->id_decuong}";
            $textDghp = (0 == $valueDecuong->has_dghp) ? 'Thêm đánh giá học phần' : 'Sửa đánh giá học phần';
            $classDghp = (0 == $valueDecuong->has_dghp) ? 'add-dsdc' : 'edit-dsdc';
            $output .= '<td><a href="' . url($linkDghp) . '" class="' . $classDghp . '">' . $textDghp . '</a></td>';

            $linkKhgd = (0 == $valueDecuong->has_khgd) ? "admincp/decuong/ke-hoach-giang-day/{$valueDecuong->id_decuong}" : "admincp/decuong/edit-ke-hoach-giang-day/{$valueDecuong->id_decuong}";
            $textKhgd = (0 == $valueDecuong->has_khgd) ? 'Thêm Kế hoạch giảng dạy và học' : 'Sửa Kế hoạch giảng dạy và học';
            $classKhgd = (0 == $valueDecuong->has_khgd) ? 'add-dsdc' : 'edit-dsdc';
            $output .= '<td><a href="' . url($linkKhgd) . '" class="' . $classKhgd . '">' . $textKhgd . '</a></td>';

            $output .= '<td class="list-icon l-icon-views"><a href="' . url("admincp/quan-ly/xem-de-cuong/{$valueDecuong->id_decuong}") . '"><img src="' . url('./public/Images/icons/views.png') . '"></a></td>';
            $output .= '<td class="list-icon"><a href="' . url("admincp/decuong/edit-de-cuong/{$valueDecuong->id_decuong}") . '"><img src="' . url('./public/Images/icons/edit.png') . '"></a></td>';
            $output .= '<td class="list-icon"><a href="' . url("admincp/decuong/delete-de-cuong/{$valueDecuong->id_decuong}") . '"><img src="' . url('./public/Images/icons/delete.png') . '"></a></td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function searchDeCuongThemMoi(SyllabusQueryDTO $dto)
    {
        $queryBuilder = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach');

        if ($dto->query) {
            $queryBuilder->where(function ($q) use ($dto) {
                $q->where('tenhocphan', 'LIKE', "%{$dto->query}%")
                    ->orWhere('hodem', 'LIKE', "%{$dto->query}%")
                    ->orWhere('ten', 'LIKE', "%{$dto->query}%");
            });
        }

        // Filter by namhoc
        $queryBuilder->where('table_decuongchitiet.namhoc', $dto->academicYearId);

        $allDecuong = $queryBuilder->get();
        $currentNamhoc = DB::table('table_namhoc_hocky')->where('id', $dto->academicYearId)->first();
        $tennamhoc = $currentNamhoc ? $currentNamhoc->namhoc : '';

        $output = '';
        $stt = 1;

        foreach ($allDecuong as $valueDecuong) {
            $output .= '<tr>';
            $output .= '<td>' . $stt++ . '</td>';
            $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
            $output .= '<td>' . $valueDecuong->hodem . ' ' . $valueDecuong->ten . '</td>';
            $output .= '<td>' . $valueDecuong->tenKhoa . '</td>';
            $output .= '<td>' . $tennamhoc . '</td>';
            $output .= '<td><a href="' . url("admincp/decuong/chinh-sua-them-moi-de-cuong/{$valueDecuong->id_decuong}/{$valueDecuong->id_decuong}") . '" style="color:#f64e60;">Chỉnh sửa và nhân bản</a></td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function updateCDRChung($id, $content)
    {
        $cdr = chuandaurachung::find($id);

        if ($cdr) {
            $cdr->noidung_cdr_chung = $content;
            $cdr->save();

            return 'Successfull';
        }

        return 'Not Found';
    }

    public function deleteCDRChung($id)
    {
        $cdr = chuandaurachung::find($id);

        if ($cdr) {
            $cdr->delete();

            return 'Successfull';
        }

        return 'Not Found';
    }

    public function addCDRChung($idNganh, $content)
    {
        $cdr = new chuandaurachung();
        $cdr->noidung_cdr_chung = $content;
        $cdr->id_nganh = $idNganh;
        $cdr->save();

        return 'Successfull';
    }

    public function searchHocPhanKCT($query)
    {
        $data = DB::table('table_hocphan')->where('tenhocphan', 'LIKE', "%{$query}%")->limit(7)->get();
        $output = '<ul>';

        foreach ($data as $row) {
            $output .= '<li data-value="' . $row->id . '">' . $row->tenhocphan . '</li>';
        }
        $output .= '</ul>';

        return $output;
    }

    public function moveKCT($idKctHp, $idKhung, $direction)
    {
        $allkct = DB::table('table_khungchuongtrinh_hocphan')->where('id', $idKctHp)->first();

        if (!$allkct) {
            return 'Not Found';
        }

        $sttHt = $allkct->stt;
        $hockyHt = $allkct->hocky;

        $targetStt = ('up' == $direction) ? $sttHt - 1 : $sttHt + 1;

        $allkctSua = DB::table('table_khungchuongtrinh_hocphan')
            ->where('hocky', $hockyHt)
            ->where('id_khung', $idKhung)
            ->where('stt', $targetStt)
            ->first();

        if ($allkctSua) {
            $newSttCurrent = $targetStt;
            $newSttTarget = $sttHt;

            DB::table('table_khungchuongtrinh_hocphan')->where('id', $allkct->id)->update(['stt' => $newSttCurrent]);
            DB::table('table_khungchuongtrinh_hocphan')->where('id', $allkctSua->id)->update(['stt' => $newSttTarget]);

            return 'Successfull';
        }

        return 'Cannot move';
    }

    public function moveKHGD($idKhgd, $idHocphanKhgd, $thuochocphanKhgd, $khungchuongtrinhKhgd, $direction)
    {
        $allkhgd = DB::table('table_hocphan_noidung')->where('id', $idKhgd)->first();

        if (!$allkhgd) {
            return 'Not Found';
        }

        $buoiHt = $allkhgd->buoi;
        $targetBuoi = ('up' == $direction) ? $buoiHt - 1 : $buoiHt + 1;

        $allkhgdSua = DB::table('table_hocphan_noidung')
            ->where('buoi', $targetBuoi)
            ->where('id_hocphan', $idHocphanKhgd)
            ->where('thuochocphan', $thuochocphanKhgd)
            ->where('khungchuongtrinh', $khungchuongtrinhKhgd)
            ->first();

        if ($allkhgdSua) {
            DB::table('table_hocphan_noidung')->where('id', $allkhgd->id)->update(['buoi' => $targetBuoi]);
            DB::table('table_hocphan_noidung')->where('id', $allkhgdSua->id)->update(['buoi' => $buoiHt]);

            return 'Successfull';
        }

        return 'Cannot move';
    }

    public function getDeCuongKCT($idDecuong)
    {
        $allDecuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('id_decuong', $idDecuong)
            ->first();

        if (!$allDecuong) {
            return '';
        }

        $idKhungchuongtrinh = $allDecuong->khungchuongtrinh;

        // Check has_dghp/khgd for this specific decuong/khung
        $hasDghp = DB::table('table_danhgiahocphan')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $idKhungchuongtrinh)
            ->exists();

        $hasKhgd = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $allDecuong->id_hocphan)
            ->where('khungchuongtrinh', $idKhungchuongtrinh)
            ->exists();

        $output = '';
        $output .= '<table class="table-danh-sach"><thead><tr><td>#</td><td>Tên đề cương</td><td>Giảng viên phụ trách</td><td></td><td></td><td>Xem</td><td>Sửa</td><td>Xoá</td></tr></thead><tbody><tr>';
        $output .= '<td>1</td>';
        $output .= '<td>' . $allDecuong->tenhocphan . '</td>';
        $output .= '<td>' . $allDecuong->hodem . ' ' . $allDecuong->ten . '</td>';

        // DGHP
        $linkDghp = (!$hasDghp) ? "admincp/decuong/danh-gia-hoc-phan/{$allDecuong->id_decuong}" : "admincp/decuong/edit-danh-gia-hoc-phan/{$allDecuong->id_decuong}";
        $textDghp = (!$hasDghp) ? 'Thêm đánh giá học phần' : 'Sửa đánh giá học phần';
        $classDghp = (!$hasDghp) ? 'add-dsdc' : 'edit-dsdc';
        $output .= '<td><a href="' . url($linkDghp) . '" class="' . $classDghp . '" >' . $textDghp . '</a></td>';

        // KHGD
        $linkKhgd = (!$hasKhgd) ? "admincp/decuong/ke-hoach-giang-day/{$allDecuong->id_decuong}" : "admincp/decuong/edit-ke-hoach-giang-day/{$allDecuong->id_decuong}";
        $textKhgd = (!$hasKhgd) ? 'Thêm Kế hoạch giảng dạy và học' : 'Sửa Kế hoạch giảng dạy và học';
        $classKhgd = (!$hasKhgd) ? 'add-dsdc' : 'edit-dsdc';
        $output .= '<td><a href="' . url($linkKhgd) . '" class="' . $classKhgd . '" >' . $textKhgd . '</a></td>';

        // Icons
        $output .= '<td class="list-icon l-icon-views"><a href="' . url("admincp/quan-ly/xem-de-cuong/{$allDecuong->id_decuong}") . '" target="_blank"><img src="' . url('./public/Images/icons/views.png') . '"></a></td>';
        $output .= '<td class="list-icon"><a href="' . url("admincp/decuong/edit-de-cuong/{$allDecuong->id_decuong}") . '"><img src="' . url('./public/Images/icons/edit.png') . '"></a></td>';
        $output .= '<td class="list-icon"><a href="' . url("admincp/decuong/delete-de-cuong/{$allDecuong->id_decuong}") . '"><img src="' . url('./public/Images/icons/delete.png') . '"></a></td>';
        $output .= '</tr></tbody></table>';

        return $output;
    }

    public function getNhanBanDeCuongKCT($idHocphan, $idKhung)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh.id', 'table_decuongchitiet.khungchuongtrinh')
            ->where('table_decuongchitiet.id_hocphan', $idHocphan)
            ->get();

        $output = '';
        $output .= '<p style="text-align:center;"><a href="' . url("admincp/decuong/them-moi-de-cuong/{$idHocphan}/{$idKhung}") . '" style="color:#f64e60;" >Thêm mới đề cương </a>hoặc chọn đề cương để nhân bản</p>';

        if ($decuong->count()) {
            $output .= '<table class="table-danh-sach dsdc-them"><thead><tr><td>#</td><td>Mã học phần</td><td>Tên học phần</td><td>Giảng viên phụ trách</td><td>Khoa</td><td>Khung chương trình</td><td></td></tr></thead><tbody>';
            $stt = 1;

            foreach ($decuong as $value) {
                $output .= '<tr>';
                $output .= '<td>' . $stt++ . '</td>';
                $output .= '<td>' . $value->mahocphan . '</td>';
                $output .= '<td>' . $value->tenhocphan . '</td>';
                $output .= '<td>' . $value->hodem . ' ' . $value->ten . '</td>';
                $output .= '<td>' . $value->tenKhoa . '</td>';
                $output .= '<td>' . $value->tenkhungchuongtrinh . '</td>';
                $output .= '<td><a href="' . url("admincp/decuong/chinh-sua-them-moi-de-cuong/{$value->id_decuong}/{$idKhung}") . '" style="color:#f64e60;" >Chỉnh sửa và nhân bản</a></td>';
                $output .= '</tr>';
            }
            $output .= '</tbody></table>';
        }

        return $output;
    }

    public function addCLO(CourseLearningOutcomeDTO $dto)
    {
        $allClo = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $dto->subjectId)
            ->where('khungchuongtrinh', $dto->curriculumId)
            ->orderBy('stt', 'desc')
            ->first();

        $sttClo = $allClo ? $allClo->stt : 0;

        $saveClo = new chuandauramonhoc();
        $saveClo->stt = $sttClo + 1;
        $saveClo->noi_dung = $dto->content;
        $saveClo->id_hocphan = $dto->subjectId;
        $saveClo->khungchuongtrinh = $dto->curriculumId;
        $saveClo->save();

        return 'Sucessfully';
    }

    public function getCLOList(CourseLearningOutcomeDTO $dto)
    {
        $allClo = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $dto->subjectId)
            ->where('khungchuongtrinh', $dto->curriculumId)
            ->orderBy('stt', 'ASC')
            ->get();

        $output = '';

        foreach ($allClo as $valueAllClo) {
            $output .= '<tr>';
            $output .= '<td class="align-middle">' . $valueAllClo->stt . '</td>';
            $output .= '<td class="align-middle"><textarea name="" id="noidung_clo" cols="70" rows="2" placeholder="Nhập chuẩn đầu ra học phần">' . $valueAllClo->noi_dung . '</textarea></td>';
            $output .= '<td class="align-middle"><p id="edit-clo" data-value="' . $valueAllClo->id . '" >Sửa</p><p id="delete-clo" data-value="' . $valueAllClo->id . '" >Xóa</p></td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function editCLO(CourseLearningOutcomeDTO $dto)
    {
        chuandauramonhoc::where('id', $dto->id)->update(['noi_dung' => $dto->content]);

        return 'Sucessfully';
    }

    public function deleteCLO(CourseLearningOutcomeDTO $dto)
    {
        $currentClo = chuandauramonhoc::find($dto->id);

        if ($currentClo) {
            $updateClo = chuandauramonhoc::where('id_hocphan', $currentClo->id_hocphan)
                ->where('khungchuongtrinh', $currentClo->khungchuongtrinh)
                ->where('stt', '>', $currentClo->stt)
                ->get();

            foreach ($updateClo as $val) {
                // Determine if we need to call update on table or model. Using model.
                $val->stt = $val->stt - 1;
                $val->save();
            }
            $currentClo->delete();
        }

        return 'Sucessfully';
    }

    public function addMoiLienHeCLOPLO($idCdrChung, $idChuandaura, $mucdo, $idHocphan, $idKhung, $idNganh)
    {
        $moilienhe = new moilienhecloplo();
        $moilienhe->id_chuandaura_chung = $idCdrChung;
        $moilienhe->id_chuandaura_monhoc = $idChuandaura;
        $moilienhe->mucdo = $mucdo;
        $moilienhe->id_hocphan = $idHocphan;
        $moilienhe->khungchuongtrinh = $idKhung;
        $moilienhe->save();

        return 'Successfull';
    }

    public function editMoiLienHeCLOPLO_CDR($idMoilienhe, $idChuandaura)
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id', $idMoilienhe)
            ->update(['id_chuandaura_monhoc' => $idChuandaura]);

        return 'Successfull';
    }

    public function editMoiLienHeCLOPLO_MucDo($idMoilienhe, $mucdo)
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')
            ->where('id', $idMoilienhe)
            ->update(['mucdo' => $mucdo]);

        return 'Successfull';
    }

    public function deleteMoiLienHeCLOPLO($idMoilienhe)
    {
        DB::table('table_decuongchitiet_moilienhe_clo_plo')->where('id', $idMoilienhe)->delete();

        return 'Successfull';
    }

    public function addMoiQuanHeHocPhan($tenmoiquanhe, $idHocphan, $idKhung, $idHocphanAdd)
    {
        $columns = ['tienquyet', 'hoctruoc', 'tuongduong', 'songhanh', 'id_hocphan_thaythe', 'hocghep'];

        if (!in_array($tenmoiquanhe, $columns)) {
            return 'Invalid relationship type';
        }

        $columnName = $tenmoiquanhe;

        if ('thaythe' == $tenmoiquanhe) {
            $columnName = 'id_hocphan_thaythe';
        }

        $record = DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $idKhung)
            ->where('id_hocphan', $idHocphan)
            ->first();

        if (!$record) {
            return 'Hoc phan not found in KCT';
        }

        $currentVal = $record->$columnName;
        $checkArr = explode('_', $currentVal);

        if (in_array($idHocphanAdd, $checkArr)) {
            return 'Thêm mối quan hệ thất bại!!! Mối quan hệ với học phần này đã tồn tại';
        }

        $newVal = (null === $currentVal || '' === $currentVal) ? $idHocphanAdd : $currentVal . '_' . $idHocphanAdd;

        DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $idKhung)
            ->where('id_hocphan', $idHocphan)
            ->update([$columnName => $newVal]);

        return 'Thêm mối quan hệ thành công !!!';
    }

    public function loadMoiQuanHeHocPhan($idHocphan, $idKhung)
    {
        $listquanhe = DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $idKhung)
            ->where('id_hocphan', $idHocphan)
            ->first();

        if (!$listquanhe) {
            return '';
        }

        $output = '';
        $relationships = [
            'tienquyet' => ['col' => 4, 'label' => 'tienquyet'],
            'hoctruoc' => ['col' => 5, 'label' => 'hoctruoc'],
            'tuongduong' => ['col' => 6, 'label' => 'tuongduong'],
            'songhanh' => ['col' => 7, 'label' => 'songhanh'],
            'id_hocphan_thaythe' => ['col' => 8, 'label' => 'thaythe'],
            'hocghep' => ['col' => 9, 'label' => 'hocghep'],
        ];

        foreach ($relationships as $dbCol => $meta) {
            if (!empty($listquanhe->$dbCol)) {
                $ids = explode('_', $listquanhe->$dbCol);
                $hps = DB::table('table_hocphan')->whereIn('id', $ids)->get();

                foreach ($hps as $hp) {
                    $output .= '<tr class="clicked-remove" data-value="' . $meta['label'] . '_' . $hp->id . '" >';
                    $output .= '<td>' . $hp->mahocphan . '</td>';
                    $output .= '<td>' . $hp->tenhocphan . '</td>';
                    $output .= '<td>' . $hp->soTC . '</td>';

                    for ($i = 0; $i < 6; $i++) {
                        if (($i + 4) == $meta['col']) {
                            $output .= '<td> <i class="fa fa-check-circle"></i> </td>';
                        } else {
                            $output .= '<td></td>';
                        }
                    }
                    $output .= '</tr>';
                }
            }
        }

        return $output;
    }

    public function deleteMoiQuanHeHocPhan($tenmoiquanhe, $idHocphan, $idKhung, $idHocphanDelete)
    {
        $columnName = $tenmoiquanhe;

        if ('thaythe' == $tenmoiquanhe) {
            $columnName = 'id_hocphan_thaythe';
        }

        $record = DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $idKhung)
            ->where('id_hocphan', $idHocphan)
            ->first();

        if ($record && !empty($record->$columnName)) {
            $currentArr = explode('_', $record->$columnName);
            $newArr = array_filter($currentArr, function ($v) use ($idHocphanDelete) {
                return $v != $idHocphanDelete;
            });
            $newVal = implode('_', $newArr);

            DB::table('table_khungchuongtrinh_hocphan')
                ->where('id_khung', $idKhung)
                ->where('id_hocphan', $idHocphan)
                ->update([$columnName => $newVal]);
        }

        return 'Xóa mối quan hệ thành công!!!';
    }

    public function loadHocPhanKhungChuongTrinh($hocky, $idKhung)
    {
        $query = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('id_khung', $idKhung)
            ->orderBy('hocky', 'asc')
            ->orderBy('tuchon', 'asc');

        if (0 != $hocky) {
            $query->where('hocky', $hocky);
        }

        $allHocphanKhungchuongtrinh = $query->get();

        $output = '';
        $stt = 1;

        foreach ($allHocphanKhungchuongtrinh as $value) {
            $color = (0 == $value->hocky % 2) ? '#DDD' : '#FFF';
            $batbuoc = $value->tuchon ? '  ' : ' checked ';
            $tichluy = !$value->tichluy ? '  ' : ' checked ';

            $output .= '<tr style="background: ' . $color . '" class="click-hocphan" data-value="' . $value->id_hocphan . '">';
            $output .= '<td>' . $stt++ . '</td>';
            $output .= '<td style="text-align: left;" >' . $value->mahocphan . '</td>';
            $output .= '<td style="text-align: left;" >' . $value->tenhocphan . '</td>';
            $output .= '<td>' . $value->soTC . '</td>';
            $output .= '<td>' . $value->hocky . '</td>';
            $output .= '<td> <input type="checkbox" name="" ' . $batbuoc . ' disabled></td>'; // Assuming read-only in this view? Original had id="" which is bad.
            $output .= '<td> <input type="checkbox" name="" ' . $tichluy . ' disabled> </td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function data_khoiluongkienthuc($data, $parentId = 0, $level = 0)
    {
        $result = [];

        foreach ($data as $item) {
            if ($item->isKhoiluongkienthuc == $parentId) {
                $item->level = $level;
                $result[] = $item;
                $child = $this->data_khoiluongkienthuc($data, $item->id, $level + 1);

                if ($child) {
                    $item->hasChild = 1;
                    $result = array_merge($result, $child);
                }
            }
        }

        return $result;
    }

    public function loadHocPhanKhungChuongTrinhTheoNhom($idKhung)
    {
        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->join('table_khungchuongtrinh_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc.id')
            ->where('table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khung', $idKhung)
            ->GET(); // Collection

        // Identify parents not explicitly in list but needed?
        // Original code logic seems complex about parents.
        // Simpler approach: Get all KLKT definitions and build tree.
        // But here we rely on what's saved in `table_khungchuongtrinh_khoiluongkienthuc_chitiet`.

        // Logic to add parents if missing:
        // Note: The original code iterates and adds parents if strict condition met.
        // Let's preserve original logic structure for safety.

        $additionalParents = [];

        foreach ($allKhoiluongkienthuc as $item) {
            if (0 != $item->isKhoiluongkienthuc) {
                $parent = DB::table('table_khungchuongtrinh_khoiluongkienthuc')->where('id', $item->isKhoiluongkienthuc)->first();

                if ($parent) {
                    $exists = false;

                    foreach ($allKhoiluongkienthuc as $existing) {
                        if ($existing->id == $parent->id) {
                            $exists = true;
                            break;
                        }
                    }

                    if (!$exists) {
                        // Check if already added to additionalParents
                        foreach ($additionalParents as $p) {
                            if ($p->id == $parent->id) {
                                $exists = true;
                                break;
                            }
                        }
                    }

                    if (!$exists) {
                        $additionalParents[] = $parent;
                    }
                }
            }
        }

        foreach ($additionalParents as $p) {
            $allKhoiluongkienthuc[] = $p;
        }

        $allKhoiluongkienthuc = collect($allKhoiluongkienthuc)->sortBy('id');
        $tree = $this->data_khoiluongkienthuc($allKhoiluongkienthuc, 0);

        foreach ($tree as $node) {
            $node->hp_klkt = DB::table('table_khungchuongtrinh_hocphan')
                ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
                ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
                ->where('table_khungchuongtrinh_hocphan.khoikienthuc', $node->id)
                ->orderBy('table_khungchuongtrinh_hocphan.tuchon', 'asc')
                ->get();
        }

        $output = '';
        $sttParent = 0;
        $array = ['I', 'II', 'III', 'IV', 'V'];
        $stt = 1;

        foreach ($tree as $node) {
            $sttL2 = '';

            if (isset($node->hasChild)) {
                $l2 = 1;
                $sttL2 = isset($array[$sttParent]) ? $array[$sttParent] : '';
                $sttParent++;
                $output .= '<tr style="background:#f6caad; font-weight: 600;"><td>' . $sttL2 . '</td><td colspan="6" style="text-align: left;">' . $node->tenkhoiluongkienthuc . '</td></tr>';
            } elseif (0 == $node->level) {
                $val = isset($array[$sttParent]) ? $array[$sttParent] : '';
                $sttParent++;
                $output .= '<tr style="background:#f6caad; font-weight: 600;"><td>' . $val . '</td><td colspan="6" style="text-align: left;">' . $node->tenkhoiluongkienthuc . '</td></tr>';
            } elseif (1 == $node->level) {
                // Assuming parent index was stored or logic implies order. Original code uses $sttL2 from previous loop iteration?
                // In PHP loop scope, $sttL2 persists? Yes.
                // But wait, $sttL2 is set inside `if (isset($node->hasChild))`.
                // If the parent came before, $sttL2 is set.
                $l2 = isset($l2) ? $l2 : 1;
                $output .= '<tr style="background:#f6caad; font-weight: 600;"><td>' . $sttL2 . '.' . $l2++ . '</td><td colspan="6" style="text-align: left;">|____' . $node->tenkhoiluongkienthuc . '</td></tr>';
            }

            // Output subjects
            if (isset($node->hp_klkt)) {
                foreach ($node->hp_klkt as $hp) {
                    $batbuoc = $hp->tuchon ? '  ' : ' checked ';
                    $tichluy = !$hp->tichluy ? '  ' : ' checked ';

                    $output .= '<tr class="click-hocphan" data-value="' . $hp->id_hocphan . '">';
                    $output .= '<td>' . $stt++ . '</td>';

                    // Special handling for id_khoiluongkienthuc == 6 (likely specialized major electives)
                    if (6 != $node->id) {
                        $output .= '<td style="text-align: left;">' . $hp->mahocphan . '</td>';
                    } else {
                        // Logic for specialized orientation
                        if (isset($hp->khoikienthuc_chuyennganh)) {
                            if (false !== strpos($hp->khoikienthuc_chuyennganh, '_')) {
                                // Multiple
                                $parts = explode('_', $hp->khoikienthuc_chuyennganh);
                                $output .= '<td style="text-align: left;">';

                                foreach ($parts as $pId) {
                                    if ($pId) {
                                        $name = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chuyennganh')->where('id', $pId)->value('tendinhhuongchuyennganh');

                                        if ($name) {
                                            $output .= 'Định hướng ' . $name . '<br/>';
                                        }
                                    }
                                }
                                $output .= '</td>';
                            } else {
                                $name = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chuyennganh')->where('id', $hp->khoikienthuc_chuyennganh)->value('tendinhhuongchuyennganh');
                                $output .= '<td style="text-align: left;">' . ($name ? 'Định hướng ' . $name : '') . '</td>';
                            }
                        } else {
                            $output .= '<td style="text-align: left;"> </td>';
                        }
                    }

                    $output .= '<td style="text-align: left;">' . $hp->tenhocphan . '</td>';
                    $output .= '<td>' . $hp->soTC . '</td>';
                    $output .= '<td>' . $hp->hocky . '</td>';
                    $output .= '<td> <input type="checkbox" ' . $batbuoc . ' disabled> </td>';
                    $output .= '<td> <input type="checkbox" ' . $tichluy . ' disabled> </td>';
                    $output .= '</tr>';
                }
            }
        }

        return $output;
    }

    public function loadListKLKT()
    {
        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc')
            ->orderBy('stt', 'asc')
            ->get();

        $allKhoiluongkienthuc = collect($allKhoiluongkienthuc)->sortBy('id');
        $allKhoiluongkienthuc = $this->data_khoiluongkienthuc($allKhoiluongkienthuc, 0);

        $output = '';

        foreach ($allKhoiluongkienthuc as $value) {
            if (isset($value->hasChild)) {
                $output .= '<option disabled >' . $value->tenkhoiluongkienthuc . '</option>';
            } elseif (0 == $value->level) {
                $output .= '<option value="' . $value->id . '" >' . $value->tenkhoiluongkienthuc . '</option>';
            } elseif (1 == $value->level) {
                $output .= '<option value="' . $value->id . '" >|____' . $value->tenkhoiluongkienthuc . '</option>';
            }
        }

        return $output;
    }

    public function loadKLKTCuaKhung($idKhung)
    {
        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->join('table_khungchuongtrinh_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc.id')
            ->where('table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khung', $idKhung)
            ->get();

        $additionalParents = [];

        foreach ($allKhoiluongkienthuc as $item) {
            if (0 != $item->isKhoiluongkienthuc) {
                $parent = DB::table('table_khungchuongtrinh_khoiluongkienthuc')->where('id', $item->isKhoiluongkienthuc)->first();

                if ($parent) {
                    $exists = false;

                    foreach ($allKhoiluongkienthuc as $existing) {
                        if ($existing->id == $parent->id) {
                            $exists = true;
                            break;
                        }
                    }

                    if (!$exists) {
                        foreach ($additionalParents as $p) {
                            if ($p->id == $parent->id) {
                                $exists = true;
                                break;
                            }
                        }
                    }

                    if (!$exists) {
                        $additionalParents[] = $parent;
                    }
                }
            }
        }

        foreach ($additionalParents as $p) {
            $allKhoiluongkienthuc[] = $p;
        }

        $allKhoiluongkienthuc = collect($allKhoiluongkienthuc)->sortBy('id');
        $tree = $this->data_khoiluongkienthuc($allKhoiluongkienthuc, 0);

        $output = '';

        foreach ($tree as $value) {
            $deleteButton = '';

            $canDelete = false;

            if (1 == $value->level) {
                $canDelete = true;
            }

            if (0 == $value->level && !isset($value->hasChild)) {
                $canDelete = true;
            }

            if ($canDelete) {
                $deleteButton = '<td style="text-align:center"><span class="delete-klkt" data-value="' . $value->id . '" style="color:#dc2626;cursor:pointer;font-size:16px" title="Xóa"><i class="fa fa-trash"></i></span></td>';
            } else {
                $deleteButton = '<td></td>';
            }

            if (isset($value->hasChild)) {
                $output .= '<tr style="background:#e0edff;font-weight:600;color:#1e3a5f;font-size:13px">';
                $output .= '<td colspan="2" style="text-align:left;padding:10px 14px">' . $value->tenkhoiluongkienthuc . '</td>';
                $output .= '<td style="padding:6px 8px"><input type="number" class="tinchi_lt form-control form-control-sm" style="width:80px" data-value="' . $value->id . '" value="' . ($value->sotinchi_lt ?? 0) . '"></td>';
                $output .= '<td style="padding:6px 8px"><input type="number" class="tinchi_th form-control form-control-sm" style="width:80px" data-value="' . $value->id . '" value="' . ($value->sotinchi_th ?? 0) . '"></td>';
                $output .= '<td></td>';
                $output .= '<td></td>';
                $output .= '</tr>';
            } elseif (0 == $value->level) {
                $output .= '<tr style="background:#e0edff;font-weight:600;color:#1e3a5f;font-size:13px">';
                $output .= '<td colspan="2" style="text-align:left;padding:10px 14px">' . $value->tenkhoiluongkienthuc . '</td>';
                $output .= '<td style="padding:6px 8px"><input type="number" class="tinchi_lt form-control form-control-sm" style="width:80px" data-value="' . $value->id . '" value="' . ($value->sotinchi_lt ?? 0) . '"></td>';
                $output .= '<td style="padding:6px 8px"><input type="number" class="tinchi_th form-control form-control-sm" style="width:80px" data-value="' . $value->id . '" value="' . ($value->sotinchi_th ?? 0) . '"></td>';
                $checked = ($value->batbuoc ?? 0) ? 'checked' : '';
                $output .= '<td style="text-align:center"><input type="checkbox" class="batbuoc" data-value="' . $value->id . '" ' . $checked . '></td>';
                $output .= $deleteButton;
                $output .= '</tr>';
            } elseif (1 == $value->level) {
                $output .= '<tr style="background:#f1f5f9;font-size:13px">';
                $output .= '<td colspan="2" style="text-align:left;padding:10px 14px 10px 32px;color:#475569">|____' . $value->tenkhoiluongkienthuc . '</td>';
                $output .= '<td style="padding:6px 8px"><input type="number" class="tinchi_lt form-control form-control-sm" style="width:80px" data-value="' . $value->id . '" value="' . ($value->sotinchi_lt ?? 0) . '"></td>';
                $output .= '<td style="padding:6px 8px"><input type="number" class="tinchi_th form-control form-control-sm" style="width:80px" data-value="' . $value->id . '" value="' . ($value->sotinchi_th ?? 0) . '"></td>';
                $checked = ($value->batbuoc ?? 0) ? 'checked' : '';
                $output .= '<td style="text-align:center"><input type="checkbox" class="batbuoc" data-value="' . $value->id . '" ' . $checked . '></td>';
                $output .= $deleteButton;
                $output .= '</tr>';
            }
        }

        return $output;
    }

    public function loadKLKTChuyenNganhCuaKhung($idKhung)
    {
        $data = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chuyennganh')
            ->where('idkhung', $idKhung)
            ->get();
        $output = '';
        $stt = 1;

        foreach ($data as $value) {
            $output .= '<tr>';
            $output .= '<td>' . $stt++ . '</td>';
            $output .= '<td style="text-align:left;">' . $value->tendinhhuongchuyennganh . '</td>';
            $output .= '<td style="text-align:center"><span class="delete-klkt-cn" data-value="' . $value->id . '" style="color:#dc2626;cursor:pointer;font-size:16px" title="Xóa"><i class="fa fa-trash"></i></span></td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function addKLKTCuaKhung($idKhung, $idKlkt)
    {
        $exists = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->where('id_khung', $idKhung)
            ->where('id_khoiluongkienthuc', $idKlkt)
            ->first();

        if ($exists) {
            return 'Exists';
        }

        $new = new khungchuongtrinh_khoiluongkienthuc_chitiet();
        $new->id_khung = $idKhung;
        $new->id_khoiluongkienthuc = $idKlkt;
        $new->save();

        return 'Successfull';
    }

    public function updateKLKTCuaKhung($idKhung, $idKlkt, $field, $value)
    {
        $allowed = ['sotinchi_lt', 'sotinchi_th', 'batbuoc'];

        if (!in_array($field, $allowed)) {
            return 'Invalid field';
        }

        DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->where('id_khung', $idKhung)
            ->where('id_khoiluongkienthuc', $idKlkt)
            ->update([$field => $value]);

        return 'Successfull';
    }

    public function deleteKLKTCuaKhung($idKhung, $idKlkt)
    {
        DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->where('id_khung', $idKhung)
            ->where('id_khoiluongkienthuc', $idKlkt)
            ->delete();

        return 'Successfull';
    }

    public function deleteKLKTChuyenNganh($id)
    {
        DB::table('table_khungchuongtrinh_khoiluongkienthuc_chuyennganh')->where('id', $id)->delete();

        return 'Successfull';
    }

    public function loadDSHocPhanKLKT($idKhung, $idKlkt)
    {
        $data = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->where('table_khungchuongtrinh_hocphan.khoikienthuc', $idKlkt)
            ->orderBy('table_khungchuongtrinh_hocphan.tuchon', 'asc')
            ->select('table_hocphan.*', 'table_khungchuongtrinh_hocphan.tuchon', 'table_khungchuongtrinh_hocphan.tichluy', 'table_khungchuongtrinh_hocphan.hocky', 'table_khungchuongtrinh_hocphan.khoikienthuc_chuyennganh')
            ->get();

        $output = '';
        $stt = 1;

        foreach ($data as $value) {
            $batbuoc = $value->tuchon ? '  ' : ' checked ';
            $tichluy = !$value->tichluy ? '  ' : ' checked ';

            $output .= '<tr>';
            $output .= '<td>' . $stt++ . '</td>';
            $output .= '<td>' . $value->mahocphan . '</td>';
            $output .= '<td>' . $value->tenhocphan . '</td>';
            $output .= '<td>' . $value->soTC . '</td>';
            $output .= '<td><input type="number" class="hocky_hp" data-value="' . $value->id . '" value="' . $value->hocky . '"></td>';
            $output .= '<td><input type="checkbox" class="batbuoc_hp" data-value="' . $value->id . '" ' . $batbuoc . '></td>';
            $output .= '<td><input type="checkbox" class="tichluy_hp" data-value="' . $value->id . '" ' . $tichluy . '></td>';
            $output .= '<td class="list-icon"><a class="delete-hp-klkt" data-value="' . $value->id . '"><img src="' . url('./public/Images/icons/delete.png') . '"></a></td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function loadDSHocPhanKLKTChuyenNganh($idKhung, $idKlkt, $idChuyennganh)
    {
        $data = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->where('table_khungchuongtrinh_hocphan.khoikienthuc', $idKlkt)
            ->get();

        $output = '';
        $stt = 1;

        foreach ($data as $value) {
            $pass = false;

            if (!empty($value->khoikienthuc_chuyennganh)) {
                $arr = explode('_', $value->khoikienthuc_chuyennganh);

                if (in_array($idChuyennganh, $arr)) {
                    $pass = true;
                }
            }

            if ($pass) {
                $batbuoc = $value->tuchon ? '  ' : ' checked ';
                $tichluy = !$value->tichluy ? '  ' : ' checked ';

                $output .= '<tr>';
                $output .= '<td>' . $stt++ . '</td>';
                $output .= '<td>' . $value->mahocphan . '</td>';
                $output .= '<td>' . $value->tenhocphan . '</td>';
                $output .= '<td>' . $value->soTC . '</td>';
                $output .= '<td><input type="number" class="hocky_hp" data-value="' . $value->id . '" value="' . $value->hocky . '"></td>';
                $output .= '<td><input type="checkbox" class="batbuoc_hp" data-value="' . $value->id . '" ' . $batbuoc . '></td>';
                $output .= '<td><input type="checkbox" class="tichluy_hp" data-value="' . $value->id . '" ' . $tichluy . '></td>';
                $output .= '<td class="list-icon"><a class="delete-hp-klkt" data-value="' . $value->id . '"><img src="' . url('./public/Images/icons/delete.png') . '"></a></td>';
                $output .= '</tr>';
            }
        }

        return $output;
    }

    public function loadListKLKTChuaThem($idKhung, $idKlkt)
    {
        $added = DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $idKhung)
            ->select('id_hocphan')->pluck('id_hocphan')->toArray();

        $allHp = DB::table('table_hocphan')->whereNotIn('id', $added)->limit(100)->get();

        $output = '';
        $stt = 1;

        foreach ($allHp as $value) {
            $output .= '<tr class="click-hocphan" data-value="' . $value->id . '" >';
            $output .= '<td>' . $stt++ . '</td>';
            $output .= '<td>' . $value->mahocphan . '</td>';
            $output .= '<td>' . $value->tenhocphan . '</td>';
            $output .= '<td>' . $value->soTC . '</td>';
            $output .= '</tr>';
        }

        if (0 == count($allHp)) {
            $output .= '<tr><td colspan="4">Không có học phần nào chưa thêm Khối lượng kiến thức</td></tr>';
        }

        return $output;
    }

    public function loadThemKLKTHocPhan($idKhung, $idHocphan)
    {
        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->join('table_khungchuongtrinh_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc.id')
            ->where('table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khung', $idKhung)
            ->get();

        $additionalParents = [];

        foreach ($allKhoiluongkienthuc as $item) {
            if (0 != $item->isKhoiluongkienthuc) {
                $parent = DB::table('table_khungchuongtrinh_khoiluongkienthuc')->where('id', $item->isKhoiluongkienthuc)->first();

                if ($parent) {
                    $exists = false;

                    foreach ($allKhoiluongkienthuc as $existing) {
                        if ($existing->id == $parent->id) {
                            $exists = true;
                            break;
                        }
                    }

                    if (!$exists) {
                        foreach ($additionalParents as $p) {
                            if ($p->id == $parent->id) {
                                $exists = true;
                                break;
                            }
                        }
                    }

                    if (!$exists) {
                        $additionalParents[] = $parent;
                    }
                }
            }
        }

        foreach ($additionalParents as $p) {
            $allKhoiluongkienthuc[] = $p;
        }

        $allKhoiluongkienthuc = collect($allKhoiluongkienthuc)->sortBy('id');
        $tree = $this->data_khoiluongkienthuc($allKhoiluongkienthuc, 0);

        $output = '<select multiple data-value="' . $idHocphan . '">';

        foreach ($tree as $value) {
            if (isset($value->hasChild)) {
                $output .= '<option disabled >' . $value->tenkhoiluongkienthuc . '</option>';
            } elseif (0 == $value->level) {
                $output .= '<option value="' . $value->id . '"> ' . $value->tenkhoiluongkienthuc . '</option>';
            } elseif (1 == $value->level) {
                $output .= '<option value="' . $value->id . '" >|____' . $value->tenkhoiluongkienthuc . '</option>';
            }
        }
        $output .= '</select>';

        return $output;
    }

    public function themKLKTHocPhan($idKhung, $idHocphan, $idKlktThem)
    {
        DB::table('table_khungchuongtrinh_hocphan')
            ->where('id_khung', $idKhung)
            ->where('id_hocphan', $idHocphan)
            ->update(['khoikienthuc' => $idKlktThem]);

        return 'Successfull';
    }

    public function themKLKTChuyenNganh($idKhung, $ten)
    {
        DB::insert('INSERT INTO table_khungchuongtrinh_khoiluongkienthuc_chuyennganh(tendinhhuongchuyennganh, idkhung) VALUES(?, ?)', [$ten, $idKhung]);

        return 'Successfull';
    }

    public function loadKLKTChuyenNganhOptions($idKhung, $idHocphanClicked)
    {
        // Get the HP entry from table_khungchuongtrinh_hocphan
        $hp = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id', $idHocphanClicked)
            ->select('table_khungchuongtrinh_hocphan.*', 'table_hocphan.tenhocphan', 'table_hocphan.mahocphan')
            ->first();

        $currentCN = $hp ? ($hp->khoikienthuc_chuyennganh ?? '') : '';
        $hpName = $hp ? $hp->tenhocphan : '';
        $hpMa = $hp ? $hp->mahocphan : '';

        // Get all chuyên ngành definitions for this khung
        $allCN = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chuyennganh')
            ->where('idkhung', $idKhung)
            ->get();

        $output = '<div style="margin-bottom:16px;padding:10px 14px;background:#f0f9ff;border-radius:8px;border-left:3px solid #2563eb">';
        $output .= '<span style="font-size:12px;color:#64748b">Học phần đã chọn:</span><br>';
        $output .= '<strong style="color:#1e3a5f;font-size:14px">' . $hpMa . ' — ' . $hpName . '</strong>';
        $output .= '</div>';

        $output .= '<p style="font-size:13px;color:#475569;margin-bottom:12px;font-weight:600">Chọn định hướng chuyên ngành:</p>';

        foreach ($allCN as $cn) {
            $checked = '';
            if ($currentCN == $cn->id || strpos('_' . $currentCN . '_', '_' . $cn->id . '_') !== false) {
                $checked = 'checked';
            }
            $output .= '<label style="display:flex;align-items:center;padding:10px 14px;background:' . ($checked ? '#f0fdf4' : '#f8fafc') . ';border:1px solid ' . ($checked ? '#86efac' : '#e2e8f0') . ';border-radius:8px;margin-bottom:6px;cursor:pointer;transition:all .2s">';
            $output .= '<input type="checkbox" class="cn-option" value="' . $cn->id . '" ' . $checked . ' style="margin-right:10px;width:16px;height:16px">';
            $output .= '<span style="font-size:13px;color:#1e293b;font-weight:500"><i class="fa fa-bookmark mr-2" style="color:#2563eb"></i>' . $cn->tendinhhuongchuyennganh . '</span>';
            $output .= '</label>';
        }

        if ($allCN->isEmpty()) {
            $output .= '<p style="color:#94a3b8;font-size:13px;font-style:italic">Chưa có định hướng chuyên ngành nào. Vui lòng thêm trước.</p>';
        }

        $output .= '<button class="capnhat btn btn-sm btn-success mt-3" data-value="' . $idHocphanClicked . '" style="border-radius:20px;padding:8px 24px;font-weight:600"><i class="fa fa-check mr-1"></i>Cập nhật</button>';

        return $output;
    }

    public function updateKLKTChuyenNganhHocPhan($idKhung, $idHocphan, $idKlktSua)
    {
        DB::table('table_khungchuongtrinh_hocphan')
            ->where('id', $idHocphan)
            ->where('id_khung', $idKhung)
            ->update(['khoikienthuc_chuyennganh' => $idKlktSua]);

        return 'Successfull';
    }

    public function getNganhInfoMoi($idHocphan, $khungchuongtrinh)
    {
        $data = [];

        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $khungchuongtrinh)
            ->first();

        if (0 == $khunghientai->isKhungnangcao) {
            $data = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khungchuongtrinh)
                ->get();
        } else {
            $chuandauraParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khunghientai->isKhungnangcao)
                ->get();

            $chuandauraChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khungchuongtrinh)
                ->get();

            foreach ($chuandauraParent as $valueParent) {
                $data[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $data[] = $valueChild;
            }
        }

        foreach ($data as $valueData) {
            $allChuandauraChungChitiet = DB::table('table_chuandaura_chung_chitiet')
                ->where('id_cdr_chung', $valueData->id_cdr_chung)
                ->get();
            $valueData->pli = $allChuandauraChungChitiet;
            $valueData->count_pli = count($allChuandauraChungChitiet);
        }

        $allMoilienheCloPi = DB::table('table_decuongchitiet_moilienhe_clo_pi')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $allChuandaura = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $idHocphan)
            ->where('khungchuongtrinh', $khungchuongtrinh)
            ->get();

        $output = '';

        $sttCdrChung = 0;

        foreach ($data as $valueCdrChung) {
            $sttCdrChung++;

            $output .= '<tr>';
            $output .= '<td rowspan="' . ($valueCdrChung->count_pli + 1) . '" class="stt-cdr">' . $sttCdrChung . '</td>';
            $output .= '<td rowspan="' . ($valueCdrChung->count_pli + 1) . '" class="noi-cdr-chung">PLO' . $sttCdrChung . ' ' . $valueCdrChung->noidung_cdr_chung . '</td>';
            $output .= '</tr>';

            $sttPi = 0;

            foreach ($valueCdrChung->pli as $valuePli) {
                $sttPi++;

                $output .= '<tr>';
                $output .= '<td>PI' . $sttCdrChung . '.' . $sttPi . ' ' . $valuePli->noidung_cdr_chitiet . '</td>';
                $output .= '<td>';

                $output .= '<div id="add-parent-cdr-' . $valuePli->id_cdr_chitiet . '">';

                foreach ($allMoilienheCloPi as $valueAllMoilienhe) {
                    if ($valueAllMoilienhe->id_chuandaura_chung_chitiet == $valuePli->id_cdr_chitiet) {
                        $output .= '<div class="line-add-cdr">';
                        $output .= '<select multiple="multiple" required size="4" id="select_chuandaura">';

                        foreach ($allChuandaura as $valueAllChuandaura) {
                            $output .= '<option value="' . $valueAllChuandaura->stt . '" ';

                            if ($valueAllChuandaura->id == $valueAllMoilienhe->id_chuandaura_monhoc) {
                                $output .= 'selected';
                            }
                            $output .= '>CLO' . $valueAllChuandaura->stt . ' ' . $valueAllChuandaura->noi_dung . '</option>';
                        }

                        $output .= '</select>';
                        $output .= '<select multiple="multiple" required id="select_mucdo">';
                        $output .= '<option value="0" ';

                        if (0 == $valueAllMoilienhe->mucdo) {
                            $output .= 'selected';
                        }
                        $output .= '>I</option>';

                        $output .= '<option value="1" ';

                        if (1 == $valueAllMoilienhe->mucdo) {
                            $output .= 'selected';
                        }
                        $output .= '>R</option>';

                        $output .= '<option value="2" ';

                        if (2 == $valueAllMoilienhe->mucdo) {
                            $output .= 'selected';
                        }
                        $output .= '>M</option>';

                        $output .= ' </select>';
                        $output .= '<span id="delete-moilienhe" data-value="' . $valueAllMoilienhe->id . '" >Xóa</span>';
                        $output .= '</div>';
                    }
                }

                $output .= '<div class="line-add-cdr">';
                $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
                $output .= '<select name="list_cdr[]" multiple="multiple" size="4" id="select_chuandaura">';

                foreach ($allChuandaura as $valueAllChuandaura) {
                    $output .= '<option value="' . $valueAllChuandaura->id . '" >CLO' . $valueAllChuandaura->stt . ' ' . $valueAllChuandaura->noi_dung . '</option>';
                }

                $output .= '</select>';
                $output .= '<select name="list_cdr[]" multiple="multiple" id="select_mucdo">';
                $output .= '<option value="0" selected>I</option>';
                $output .= '<option value="1">R</option>';
                $output .= '<option value="2">M</option>';
                $output .= ' </select>';
                $output .= '<h5 id="add-moilienhe" data-value="' . $valuePli->id_cdr_chitiet . '" >Thêm</h5>';
                $output .= '</div>';

                $output .= '</div>';

                $output .= '</td>';
                $output .= '</tr>';
            }
        }

        return $output;
    }

    public function addMoiLienHeCLOPI($idCdrChungChitiet, $idChuandaura, $mucdo, $idHocphan, $idKhung)
    {
        $moilienhe = new \App\Entity\moilienheclopi();
        $moilienhe->id_chuandaura_chung_chitiet = $idCdrChungChitiet;
        $moilienhe->id_chuandaura_monhoc = $idChuandaura;
        $moilienhe->mucdo = $mucdo;
        $moilienhe->id_hocphan = $idHocphan;
        $moilienhe->khungchuongtrinh = $idKhung;
        $moilienhe->save();

        return 'Successfull';
    }

    public function deleteMoiLienHeCLOPI($idMoilienhe)
    {
        $deleteMoilienhe = DB::table('table_decuongchitiet_moilienhe_clo_pi')
            ->where('id', $idMoilienhe);

        if (isset($deleteMoilienhe)) {
            $deleteMoilienhe->delete();
        }

        return 'Successfull';
    }

    public function editMoiLienHeCLOPI_CDR($idMoilienhe, $idChuandaura)
    {
        DB::table('table_decuongchitiet_moilienhe_clo_pi')
            ->where('id', $idMoilienhe)
            ->update(['id_chuandaura_monhoc' => $idChuandaura]);

        return 'Successfull';
    }

    public function editMoiLienHeCLOPI_MucDo($idMoilienhe, $mucdo)
    {
        DB::table('table_decuongchitiet_moilienhe_clo_pi')
            ->where('id', $idMoilienhe)
            ->update(['mucdo' => $mucdo]);

        return 'Successfull';
    }

    public function editPO($idMuctieu, $sttMuctieu, $noidung)
    {
        $chuandaurachung = \App\Entity\khungchuongtrinh_muctieu::find($idMuctieu);
        $chuandaurachung->ten_po = $sttMuctieu;
        $chuandaurachung->noidung_po = $noidung;
        $chuandaurachung->save();

        return 'Sửa Thành Công !!!';
    }

    public function deletePO($idMuctieu)
    {
        $chuandaurachung = \App\Entity\khungchuongtrinh_muctieu::find($idMuctieu);
        $chuandaurachung->delete();

        return 'Xóa Thành Công !!!';
    }

    public function loadMoiLienHePoPlo($idKhung)
    {
        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();

        $data = DB::table('table_chuandaura_chung')
            ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
            ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
            ->get();

        if (0 != $khunghientai->isKhungnangcao) {
            $chuandauraParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khunghientai->isKhungnangcao)
                ->get();

            $chuandauraChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->get();

            foreach ($chuandauraParent as $valueParent) {
                $data[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $data[] = $valueChild;
            }
        }

        $allMuctieuCtdt = DB::table('table_khungchuongtrinh_muctieu')
            ->where('id_khung', $idKhung)
            ->orderBy('ten_po', 'ASC')
            ->get();

        $allMoilienhePoPlo = DB::table('table_moilienhe_po_plo')
            ->where('id_khung', $idKhung)
            ->get();

        $output = '';

        $sttMuctieuCtdt = 0;

        foreach ($allMuctieuCtdt as $valueAllMuctieuCtdt) {
            $sttMuctieuCtdt++;

            $output .= '<tr>';
            $output .= '<td class="align-middle" >' . $sttMuctieuCtdt . '</td>';
            $output .= '<td class="align-middle" >PO' . $valueAllMuctieuCtdt->ten_po . ' ' . $valueAllMuctieuCtdt->noidung_po . '</td>';

            $output .= '<td class="align-middle" >';

            foreach ($allMoilienhePoPlo as $valueAllMoilienhePoPlo) {
                if ($valueAllMoilienhePoPlo->id_po == $valueAllMuctieuCtdt->id) {
                    $output .= '<div class="line-sua-moi-lien-he" style="border-bottom:1px solid #ccc;">';

                    $output .= '<select name="" multiple="multiple" id="select_sua_plo" >';

                    foreach ($data as $valueData) {
                        $output .= '<option value="' . $valueAllMoilienhePoPlo->id . '_' . $valueAllMuctieuCtdt->id . '_' . $valueData->id_cdr_chung . '" ';

                        if ($valueAllMoilienhePoPlo->id_plo == $valueData->id_cdr_chung) {
                            $output .= 'selected';
                        }
                        $output .= ' >PLO' . $valueData->ten_plo . ' ' . $valueData->noidung_cdr_chung . '</option>';
                    }
                    $output .= ' </select>';

                    $output .= '<div>';
                    $output .= '<span data-value="' . $valueAllMoilienhePoPlo->id . '" id="xoa-moi-lien-he-po-plo" >Xóa</span>';
                    $output .= '</div>';

                    $output .= '</div>';
                }
            }

            $output .= '<div class="line-them-moi-lien-he">';
            $output .= '<select name="" multiple="multiple" id="select_plo" >';

            foreach ($data as $valueData) {
                $output .= '<option value="' . $valueData->id_cdr_chung . '" >PLO' . $valueData->ten_plo . ' ' . $valueData->noidung_cdr_chung . '</option>';
            }
            $output .= ' </select>';

            $output .= '<div>';
            $output .= '<input type="hidden">';
            $output .= '<span data-value="' . $valueAllMuctieuCtdt->id . '" id="them-moilienhe-po-plo" >Thêm</span>';
            $output .= '</div>';

            $output .= '</div>';

            $output .= '</td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function addMoiLienHePoPlo($idPo, $idPloThem, $idKhung)
    {
        $check = DB::table('table_moilienhe_po_plo')
            ->where('id_po', $idPo)
            ->where('id_plo', $idPloThem)
            ->where('id_khung', $idKhung)
            ->first();

        if ($check) {
            return 'Chuẩn đầu ra học phần này đã thêm rồi !!!';
        }

        $moilienhepoplo = new \App\Entity\moilienhepoplo();
        $moilienhepoplo->id_po = $idPo;
        $moilienhepoplo->id_plo = $idPloThem;
        $moilienhepoplo->id_khung = $idKhung;
        $moilienhepoplo->save();

        return 'Thêm Thành Công !!!';
    }

    public function editMoiLienHePoPlo($idMoilienhe, $idPo, $idPlo, $idKhung)
    {
        $check = DB::table('table_moilienhe_po_plo')
            ->where('id_po', $idPo)
            ->where('id_plo', $idPlo)
            ->where('id_khung', $idKhung)
            ->first();

        if ($check) {
            return 'Chuẩn đầu ra học phần này đã thêm rồi !!!';
        }

        DB::table('table_moilienhe_po_plo')
            ->where('id', $idMoilienhe)
            ->update(['id_plo' => $idPlo]);

        return 'Sửa thành công';
    }

    public function deleteMoiLienHePoPlo($idMoilienhe)
    {
        $chuandaurachung = \App\Entity\moilienhepoplo::find($idMoilienhe);

        if ($chuandaurachung) {
            $chuandaurachung->delete();
        }

        return 'Xóa Thành Công !!!';
    }

    public function addPI($idCdrChung, $noidungPi)
    {
        $chuandaurachungchitiet = new \App\Entity\chuandaurachungchitiet();
        $chuandaurachungchitiet->noidung_cdr_chitiet = $noidungPi;
        $chuandaurachungchitiet->id_cdr_chung = $idCdrChung;
        $chuandaurachungchitiet->save();

        return 'Successfull';
    }

    public function getPI($idCdrChitiet)
    {
        $chuandaurachungChitietSua = DB::table('table_chuandaura_chung_chitiet')
            ->where('id_cdr_chitiet', $idCdrChitiet)
            ->first();

        return json_encode($chuandaurachungChitietSua);
    }

    public function editPI($idCdrChitiet, $noidungPi)
    {
        $chuandaurachungchitiet = \App\Entity\chuandaurachungchitiet::find($idCdrChitiet);
        $chuandaurachungchitiet->noidung_cdr_chitiet = $noidungPi;
        $chuandaurachungchitiet->save();

        return 'Successfull';
    }

    public function deletePI($idCdrChitiet)
    {
        $chuandaurachungchitiet = \App\Entity\chuandaurachungchitiet::find($idCdrChitiet);
        $chuandaurachungchitiet->delete();

        return 'Successfull';
    }

    public function getPOListHTML($idKhung)
    {
        $allMuctieuCtdt = DB::table('table_khungchuongtrinh_muctieu')
            ->where('id_khung', $idKhung)
            ->orderBy('ten_po', 'ASC')
            ->get();

        if ($allMuctieuCtdt->isEmpty()) {
            return '';
        }

        $output = '';
        $stt = 1;

        foreach ($allMuctieuCtdt as $valueAllMuctieuCtdt) {
            $output .= '<tr class="click-plo" data-value="' . $valueAllMuctieuCtdt->id . '">';
            $output .= '<td style="width:5%;" class="align-middle" >' . $stt++ . '</td>';
            $output .= '<td style="width:10%;" class="align-middle" >PO ' . $valueAllMuctieuCtdt->ten_po . '</td>';
            $output .= '<td style="text-align: left;" class="align-middle" >' . $valueAllMuctieuCtdt->noidung_po . '</td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function addPO($idKhung, $noidung)
    {
        $maxPo = DB::table('table_khungchuongtrinh_muctieu')
            ->where('id_khung', $idKhung)
            ->max('ten_po');

        $sttTenPo = $maxPo ? $maxPo + 1 : 1;

        $chuandaura = new \App\Entity\khungchuongtrinh_muctieu();
        $chuandaura->ten_po = $sttTenPo;
        $chuandaura->noidung_po = $noidung;
        $chuandaura->id_khung = $idKhung;
        $chuandaura->save();

        return 'Thêm Thành Công !!!';
    }

    public function getPO($idPo)
    {
        $po = DB::table('table_khungchuongtrinh_muctieu')->where('id', $idPo)->first();

        return json_encode($po);
    }

    public function getLoadPLO($idKhung)
    {
        return $this->buildPLOListHTML($idKhung);
    }

    // Helper to build PLO list (extracted from controller logic)
    public function buildPLOListHTML($idKhung)
    {
        $khung = DB::table('table_khungchuongtrinh')->where('id', $idKhung)->first();

        if (!$khung) {
            return '';
        }

        if (0 == $khung->isKhungnangcao) {
            $data = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->orderBy('ten_plo', 'ASC')
                ->select('table_chuandaura_chung.*')
                ->get();
        } else {
            $dataParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khung->isKhungnangcao)
                ->orderBy('ten_plo', 'ASC')
                ->select('table_chuandaura_chung.*')
                ->get();

            $dataChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->orderBy('ten_plo', 'ASC')
                ->select('table_chuandaura_chung.*')
                ->get();

            $data = $dataParent->merge($dataChild);
        }

        $output = '';
        $stt = 1;

        foreach ($data as $value) {
            $output .= '<tr class="click-plo" data-value="' . $value->id_cdr_chung . '">';
            $output .= '<td style="width:5%;" class="align-middle">' . $stt++ . '</td>';
            $output .= '<td style="width:10%;" class="align-middle">PLO ' . $value->ten_plo . '</td>';
            $output .= '<td style="text-align: left;" class="align-middle">' . $value->noidung_cdr_chung . '</td>';
            $output .= '<td style="width:12%;white-space:nowrap;" class="align-middle">';
            $output .= '<span class="btn-inline-edit" data-id="' . $value->id_cdr_chung . '" style="cursor:pointer;color:#f59e0b;margin-right:8px;" title="Sửa"><i class="fa fa-pencil"></i></span>';
            $output .= '<span class="btn-inline-delete" data-id="' . $value->id_cdr_chung . '" style="cursor:pointer;color:#ef4444;" title="Xóa"><i class="fa fa-trash"></i></span>';
            $output .= '</td>';
            $output .= '</tr>';
        }

        return $output;
    }

    public function addPLO($idKhung, $noidung)
    {
        // Calculate next PLO number
        // Logic from controller 681
        $currentPlo = 0;

        $khung = DB::table('table_khungchuongtrinh')->where('id', $idKhung)->first();

        if (0 == $khung->isKhungnangcao) {
            $max = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $idKhung)->max('ten_plo');
            $currentPlo = $max ? $max + 1 : 1;
        } else {
            $max1 = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $khung->isKhungnangcao)->max('ten_plo');
            $max2 = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $idKhung)->max('ten_plo');
            $currentPlo = max($max1 ?? 0, $max2 ?? 0) + 1;
        }

        $cdr = new chuandaurachung();
        $cdr->ten_plo = $currentPlo;
        $cdr->noidung_cdr_chung = $noidung;
        $cdr->id_khungchuongtrinh = $idKhung;
        $cdr->save();

        return 'Thêm Thành Công !!!';
    }

    public function getPLO($idPlo)
    {
        $plo = DB::table('table_chuandaura_chung')->where('id_cdr_chung', $idPlo)->first();

        return json_encode($plo);
    }

    public function updatePLO($idPlo, $tenPlo, $noidung)
    {
        $cdr = chuandaurachung::find($idPlo);

        if ($cdr) {
            $cdr->ten_plo = $tenPlo;
            $cdr->noidung_cdr_chung = $noidung;
            $cdr->save();

            return 'Sửa Thành Công !!!';
        }

        return 'Not Found';
    }

    public function checkDeletePLOImpact($idPlo)
    {
        // Count PIs under this PLO
        $piCount = DB::table('table_chuandaura_chung_chitiet')
            ->where('id_cdr_chung', $idPlo)
            ->count();

        // Count PO-PLO links
        $poPloCount = DB::table('table_moilienhe_po_plo')
            ->where('id_cdr_chung', $idPlo)
            ->count();

        // Count CLO-PI links (via PIs of this PLO)
        $piIds = DB::table('table_chuandaura_chung_chitiet')
            ->where('id_cdr_chung', $idPlo)
            ->pluck('id_cdr_chitiet');

        $cloPiCount = 0;
        if ($piIds->count() > 0) {
            $cloPiCount = DB::table('table_decuongchitiet_moilienhe_clo_pi')
                ->whereIn('id_cdr_chitiet', $piIds)
                ->count();
        }

        return [
            'pi_count' => $piCount,
            'po_plo_count' => $poPloCount,
            'clo_pi_count' => $cloPiCount,
        ];
    }

    public function deletePLO($idPlo)
    {
        $cdr = chuandaurachung::find($idPlo);

        if ($cdr) {
            $cdr->delete();

            return 'Xóa Thành Công !!!';
        }

        return 'Not Found';
    }

    public function getLoadPI($idPlo)
    {
        // Note: Controller calls it `getLoadPI($idPlo)` but logic uses `$idPlo` as `id_cdr_chung`.
        $data = DB::table('table_chuandaura_chung_chitiet')
            ->where('id_cdr_chung', $idPlo)
            ->orderBy('id_cdr_chitiet', 'ASC')
            ->get();

        $plo = DB::table('table_chuandaura_chung')->where('id_cdr_chung', $idPlo)->first();
        $tenPlo = $plo ? $plo->ten_plo : '';

        $output = '';
        $stt = 1;

        if ($data->isEmpty()) {
            $output .= '<tr><td colspan="4">Chưa có chỉ số PI</td></tr>';
        } else {
            foreach ($data as $value) {
                $output .= '<tr>';
                $output .= '<td style="width:5%;" class="align-middle">' . $stt++ . '</td>';
                $output .= '<td style="width:10%;" class="align-middle">PI ' . $tenPlo . '.' . ($stt - 1) . '</td>';
                $output .= '<td style="text-align: left;" class="align-middle">' . $value->noidung_cdr_chitiet . '</td>';
                $output .= '<td style="width:15%;" class="align-middle">';
                $output .= '<span class="edit-pi" data-value="' . $value->id_cdr_chitiet . '"><img src="' . url('./public/Images/icons/edit.png') . '"></span>';
                $output .= '<span class="delete-pi" data-value="' . $value->id_cdr_chitiet . '"><img src="' . url('./public/Images/icons/delete.png') . '"></span>';
                $output .= '</td>';
                $output .= '</tr>';
            }
        }

        return $output;
    }

    public function getChonNganhDeCuongListHTML($idHocphan, $khungchuongtrinh)
    {
        $data = [];

        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $khungchuongtrinh)
            ->first();

        if (0 == $khunghientai->isKhungnangcao) {
            $data = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khungchuongtrinh)
                ->get();
        } else {
            $chuandauraParent = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khunghientai->isKhungnangcao)
                ->get();

            $chuandauraChild = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $khungchuongtrinh)
                ->get();

            foreach ($chuandauraParent as $valueParent) {
                $data[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $data[] = $valueChild;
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

        $output = '';

        $sttCdrChung = 0;

        foreach ($data as $valueCdrChung) {
            $sttCdrChung++;

            $output .= '<tr>';
            $output .= '<td class="stt-cdr">' . $sttCdrChung . '</td>';
            $output .= '<td class="noi-cdr-chung">PLO' . $sttCdrChung . ' ' . $valueCdrChung->noidung_cdr_chung . '</td>';
            $output .= '<td class="list-cdr-hoc-phan" id="ds-cdr" >';
            $output .= '<div id="add-parent-cdr-' . $valueCdrChung->id_cdr_chung . '">';

            foreach ($allMoilienhe as $valueAllMoilienhe) {
                if ($valueAllMoilienhe->id_chuandaura_chung == $valueCdrChung->id_cdr_chung) {
                    $output .= '<div class="line-add-cdr">';
                    $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
                    $output .= '<select name="list_cdr[]" multiple="multiple" required size="4" id="select_chuandaura">';

                    foreach ($allChuandaura as $valueAllChuandaura) {
                        $output .= '<option value="' . $valueAllChuandaura->stt . '" ';

                        if ($valueAllChuandaura->id == $valueAllMoilienhe->id_chuandaura_monhoc) {
                            $output .= 'selected';
                        }
                        $output .= '>' . $valueAllChuandaura->noi_dung . '</option>';
                    }

                    $output .= '</select>';
                    $output .= '<select name="list_cdr[]" multiple="multiple" required id="select_mucdo">';
                    $output .= '<option value="0" ';

                    if (0 == $valueAllMoilienhe->mucdo) {
                        $output .= 'selected';
                    }
                    $output .= '>I</option>';

                    $output .= '<option value="1" ';

                    if (1 == $valueAllMoilienhe->mucdo) {
                        $output .= 'selected';
                    }
                    $output .= '>R</option>';

                    $output .= '<option value="2" ';

                    if (2 == $valueAllMoilienhe->mucdo) {
                        $output .= 'selected';
                    }
                    $output .= '>M</option>';

                    $output .= ' </select>';
                    $output .= '<span id="delete-moilienhe" data-value="' . $valueAllMoilienhe->id . '" >Xóa</span>';
                    $output .= '</div>';
                }
            }

            $output .= '<div class="line-add-cdr">';
            $output .= '<input type="hidden" name="list_cdr[]" value="' . $valueCdrChung->id_cdr_chung . '">';
            $output .= '<select name="list_cdr[]" multiple="multiple" size="4" id="select_chuandaura">';

            foreach ($allChuandaura as $valueAllChuandaura) {
                $output .= '<option value="' . $valueAllChuandaura->id . '" >' . $valueAllChuandaura->noi_dung . '</option>';
            }

            $output .= '</select>';
            $output .= '<select name="list_cdr[]" multiple="multiple" id="select_mucdo">';
            $output .= '<option value="0" selected>I</option>';
            $output .= '<option value="1">R</option>';
            $output .= '<option value="2">M</option>';
            $output .= ' </select>';
            $output .= '<h5 id="add-moilienhe" data-value="' . $valueCdrChung->id_cdr_chung . '" >Thêm</h5>';
            $output .= '</div>';

            $output .= '</div>';
            $output .= '</td>';

            $output .= '</tr>';
        }

        return $output;
    }

    public function buildPIListHTML($idKhung)
    {
        $khunghientai = DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();

        $data = [];

        if (0 == $khunghientai->isKhungnangcao) {
            $data = DB::table('table_chuandaura_chung')
                ->join('table_khungchuongtrinh', 'table_chuandaura_chung.id_khungchuongtrinh', 'table_khungchuongtrinh.id')
                ->where('table_chuandaura_chung.id_khungchuongtrinh', $idKhung)
                ->get();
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
                $valueParent->isParent = 1;
                $data[] = $valueParent;
            }

            foreach ($chuandauraChild as $valueChild) {
                $data[] = $valueChild;
            }
        }

        foreach ($data as $valueData) {
            $allChuandauraChungChitiet = DB::table('table_chuandaura_chung_chitiet')
                ->where('id_cdr_chung', $valueData->id_cdr_chung)
                ->get();

            $valueData->pi = $allChuandauraChungChitiet;
            $valueData->count_pi = count($allChuandauraChungChitiet);
        }

        $output = '';

        $sttCdrChung = 1;

        foreach ($data as $valueCdrChung) {
            if (isset($valueCdrChung->isParent)) {
                $output .= '<tr class="disabled" >';
            } else {
                $output .= '<tr class="click-plo" data-value="' . $valueCdrChung->id_cdr_chung . '" >';
            }

            $output .= '<td style="width:2%;" class="align-middle" rowspan="' . ($valueCdrChung->count_pi + 1) . '" >' . $sttCdrChung++ . '</td>';
            $output .= '<td style="width:30%;" class="align-middle" rowspan="' . ($valueCdrChung->count_pi + 1) . '" >' . $valueCdrChung->noidung_cdr_chung . '</td>';
            $output .= '</tr>';

            if (isset($valueCdrChung->pi)) {
                foreach ($valueCdrChung->pi as $valuePi) {
                    if (isset($valueCdrChung->isParent)) {
                        $output .= '<tr class="disabled">';
                    } else {
                        $output .= '<tr class="click-pi" data-value="' . $valuePi->id_cdr_chitiet . '" >';
                    }
                    $output .= '<td class="align-middle" style="text-align:left;">';
                    $output .= '<p>' . $valuePi->noidung_cdr_chitiet . '</p>';
                    $output .= '<div class="action-pi">';
                    $output .= '</div>';
                    $output .= '</td>';
                    $output .= '</tr>';
                }
            }
        }

        return $output;
    }

    public function searchTaiLieuThamKhao($tentailieu)
    {
        $data = DB::table('table_tailieuthamkhao')
            ->where('tentacgia', 'LIKE', "%{$tentailieu}%")
            ->Orwhere('tensach', 'LIKE', "%{$tentailieu}%")
            ->Orwhere('noixuatban', 'LIKE', "%{$tentailieu}%")
            ->Orwhere('nhaxuatban', 'LIKE', "%{$tentailieu}%")
            ->limit(7)
            ->get();

        $output = '<ul>';

        foreach ($data as $row) {
            $output .= '<li data-value="' . $row->id . '" >' . $row->tensach . '</li>';
        }
        $output .= '</ul>';

        return $output;
    }

    public function getTaiLieuThamKhaoInfo($id)
    {
        $thongtin = DB::table('table_tailieuthamkhao')->where('id', $id)->first();

        return json_encode($thongtin);
    }
}
