<?php

namespace App\Controller\Admin;

use Illuminate\Support\Facades\Request;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\DeCuongChiTietHandler;
use App\DTO\Admin\DeCuong\CourseAssessmentDTO;
use App\DTO\Admin\DeCuong\TeachingPlanDTO;
use App\DTO\Admin\DeCuong\SyllabusBaseDTO;

class DeCuongChiTietController extends AbstractAdminController
{
    private DeCuongChiTietHandler $handler;

    public function __construct(DeCuongChiTietHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function themdecuong()
    {
        $allCdrChung = $this->handler->getCdrChung();
        $allNganh = $this->handler->getAllNganh();

        return view('admincp.decuong.them_decuong')->with('all_cdr_chung', $allCdrChung)->with('all_nganh', $allNganh);
    }

    public function editdecuong($idDecuong)
    {
        $allDecuong = $this->handler->getDecuongWithDetails($idDecuong);
        $allNganh = $this->handler->getAllNganh();

        $idGvdc1 = explode('_', $allDecuong->gv_daycung);
        $gvList = $this->handler->getGiangVienDayCung($idGvdc1);
        $listGvdc = [];

        foreach ($gvList as $gv) {
            $listGvdc[] = ['id_gv' => $gv->id, 'ten_gv' => $gv->hodem . ' ' . $gv->ten];
        }

        $allCdrNganh = $this->handler->getCdrChungByNganh($allDecuong->id_nganh);
        $allChuandaura = $this->handler->getCdrByDecuong($idDecuong);
        $allCdrChung = $this->handler->getCdrChung(PHP_INT_MAX);

        return view('admincp.decuong.edit_decuong')->with('all_cdr_chung', $allCdrChung)
            ->with('all_decuong', $allDecuong)->with('list_gvdc', $listGvdc)
            ->with('all_chuandaura', $allChuandaura)->with('all_nganh', $allNganh)
            ->with('all_cdr_nganh', $allCdrNganh);
    }

    public function danhsachdecuong($idKhoa)
    {
        if (0 == $idKhoa) {
            $allDecuong = $this->handler->getDanhSachDecuong();
            $tenKhoa = '';
        } else {
            $allDecuong = $this->handler->getDanhSachDecuongByKhoa($idKhoa);
            $tenKhoa = $this->handler->getKhoaName($idKhoa);
        }

        $allDecuong = $this->handler->attachStatusFlags($allDecuong);

        return view('admincp.decuong.danhsach_decuong')
            ->with('all_decuong', $allDecuong)
            ->with('ten_khoa', $tenKhoa)
            ->with('id_khoa', $idKhoa);
    }

    public function tao_decuong(\Illuminate\Http\Request $request)
    {
        $dto = SyllabusBaseDTO::fromRequest($request);
        $this->handler->storeDeCuongBase($dto);

        return redirect('/admin');
    }

    public function sua_decuong($idDecuong, \Illuminate\Http\Request $request)
    {
        $dto = SyllabusBaseDTO::fromRequest($request);
        $this->handler->updateDeCuongBase($idDecuong, $dto);

        return redirect('/danh-sach-de-cuong');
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
                        $pointer++;
                    }
                }
            }
        }

        return $result;
    }

    public function xoa_decuong($idDecuong)
    {
        $this->handler->deleteDeCuong($idDecuong);

        return redirect('/danh-sach-de-cuong');
    }

    public function xem_de_cuong($idDecuong)
    {
        $data = $this->handler->getDeCuongForView($idDecuong);

        return view('pages_2.xem_de_cuong')->with($data);
    }

    public function xem_decuong_khgd($string)
    {
        return explode('_', $string);
    }

    public function cau_truc_ct_dt()
    {
        return view('pages_2.cau_truc_chuong_trinh_dt');
    }

    public function danh_gia_hoc_phan($idDecuong)
    {
        $allCdr = $this->handler->getCdrByDecuong($idDecuong);
        $allTpdg = $this->handler->getDghpParent();
        $allTpdgChild = $this->handler->getAllThanhPhanDanhGiaChild();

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

        return view('admincp.decuong.danh_gia_hoc_phan')->with('all_cdr', $allCdr)->with('all_tpdg', $allTpdg)->with('all_tpdg_child', $allTpdgChild)->with('id_decuong', $idDecuong);
    }

    public function insert_danh_gia_hoc_phan($idDecuong, \Illuminate\Http\Request $request)
    {
        $dto = CourseAssessmentDTO::fromRequest($request);
        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $this->handler->saveTrongSoThanhPhan($idHocphan, $dto);
        $this->handler->saveDghpRecords($dto->baiDanhGia, $idHocphan, $dto->chuanDauRa);

        return redirect('/danh-sach-de-cuong');
    }

    public function edit_danh_gia_hoc_phan($idDecuong)
    {
        $allCdr = $this->handler->getCdrByDecuong($idDecuong);
        $allTpdg = $this->handler->getDghpParent();
        $allTpdgChild = $this->handler->getAllThanhPhanDanhGiaChild();

        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $allDanhgiahocphan = $this->handler->getAllDanhGiaHocPhanByHocPhan($idHocphan);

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

        $allTrongsothanhphan = $this->handler->getTrongSoByLhp($idHocphan);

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

        foreach ($vlDghpCdr->cdr_hocphan as $value) {
            $arrayChuandaura[] = $value;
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

        return view('admincp.decuong.edit_danh_gia_hoc_phan')->with('all_cdr', $allCdr)->with('all_tpdg', $allTpdg)
            ->with('all_tpdg_child', $allTpdgChild)->with('id_decuong', $idDecuong)
            ->with('all_danhgiahocphan', $allDanhgiahocphan)->with('all_trongsothanhphan', $allTrongsothanhphan)
            ->with('array_chuandaura', $arrayChuandaura);
    }

    public function insert_edit_danh_gia_hoc_phan($idDecuong, \Illuminate\Http\Request $request)
    {
        $dto = CourseAssessmentDTO::fromRequest($request);
        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $this->handler->deleteDghpAndTrongso($idHocphan);

        $this->handler->saveTrongSoThanhPhan($idHocphan, $dto);
        $this->handler->saveDghpRecords($dto->baiDanhGia, $idHocphan, $dto->chuanDauRa);

        return redirect('/danh-sach-de-cuong');
    }

    public function ke_hoach_giang_day($idDecuong)
    {
        $allCdr = $this->handler->getCdrByDecuong($idDecuong);
        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $allDghp = $this->handler->getDghpWithThanhPhan($idHocphan);
        $allTrongso = $this->handler->getTrongSoByLhp($idHocphan);

        foreach ($allDghp as $vlDghpBdg) {
            $allBaidanhgia[] = $vlDghpBdg->id_baidanhgia_parent;
            $vlDghpBdg->cdr_hocphan = explode('_', $vlDghpBdg->cdr_hocphan);
        }

        $dghpParent = $this->handler->getDghpParent();
        $this->attachParentNames($allDghp, $dghpParent);
        $this->processLevels($allDghp);
        $baidanhgia = $this->buildBaidanhgiaLabels($allDghp);

        return view('admincp.decuong.ke_hoach_giang_day')->with('all_cdr', $allCdr)->with('all_dghp', $allDghp)
            ->with('baidanhgia', $baidanhgia)->with('id_decuong', $idDecuong)
            ->with('all_trongso', $allTrongso);
    }

    public function data_tree_dghp($data, $parentId = 0, $level = 0, $hasChild = 0)
    {
        $result = [];

        foreach ($data as $value) {
            if ($value->id_baidanhgia_parent == $parentId) {
                $value->level = $level;
                $value->hasChild = 0;
                $result[] = $value;
                $child = $this->data_tree_dghp($data, $value->id_baidanhgia_parent, $level + 1);

                if ($child) {
                    $value->hasChild = 1;
                }
            }
        }

        return $result;
    }

    public function insert_ke_hoach_giang_day($idDecuong, \Illuminate\Http\Request $request)
    {
        $dto = TeachingPlanDTO::fromRequest($request);
        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $this->handler->saveKeHoachGiangDay($dto->keHoachGiangDay, $idHocphan, 'lythuyet', $dto->baiDanhGia, $dto->chuanDauRa, $dto->namhoc, $dto->hocky);
        $this->handler->saveKeHoachGiangDay($dto->keHoachGiangDayThuchanh, $idHocphan, 'thuchanh', $dto->baiDanhGiaThuchanh, $dto->chuanDauRaThuchanh, $dto->namhoc, $dto->hocky);

        return redirect('/danh-sach-de-cuong');
    }

    public function tach_hop_khgd($string)
    {
        $tach = explode("\n", $string);
        $gop = '';

        for ($i = 0; $i < count($tach); $i++) {
            $gop .= trim($tach[$i]) . '_';
        }

        return rtrim($gop, '_');
    }

    public function edit_ke_hoach_giang_day($idDecuong)
    {
        $allCdr = $this->handler->getCdrByDecuong($idDecuong);
        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $allDghp = $this->handler->getDghpWithThanhPhan($idHocphan);
        $allTrongso = $this->handler->getTrongSoByLhp($idHocphan);

        foreach ($allDghp as $vlDghpBdg) {
            $allBaidanhgia[] = $vlDghpBdg->id_baidanhgia_parent;
            $vlDghpBdg->cdr_hocphan = explode('_', $vlDghpBdg->cdr_hocphan);
        }

        $dghpParent = $this->handler->getDghpParent();
        $this->attachParentNames($allDghp, $dghpParent);
        $this->processLevels($allDghp);
        $baidanhgia = $this->buildBaidanhgiaLabels($allDghp);

        $allEditKhgd = $this->handler->getKeHoachGiangDay($idHocphan, 'lythuyet');
        $namhoc = null;
        $hocky = null;

        if (isset($allEditKhgd) && null != $allEditKhgd && count($allEditKhgd) > 0) {
            $namhoc = $allEditKhgd[0]->namhoc;
            $hocky = $allEditKhgd[0]->hocky;
        }

        $allEditKhgdThuchanh = $this->handler->getKeHoachGiangDay($idHocphan, 'thuchanh');

        foreach ($allEditKhgd as $value) {
            $value->noidung = $this->tach_khgd($value->noidung);
            $value->hoatdongdayhoc = $this->tach_khgd($value->hoatdongdayhoc);
            $value->baidanhgia = explode('_', $value->baidanhgia);
            $value->cdrhocphan = explode('_', $value->cdrhocphan);
        }

        foreach ($allEditKhgdThuchanh as $value) {
            $value->noidung = $this->tach_khgd($value->noidung);
            $value->hoatdongdayhoc = $this->tach_khgd($value->hoatdongdayhoc);
            $value->baidanhgia = explode('_', $value->baidanhgia);
            $value->cdrhocphan = explode('_', $value->cdrhocphan);
        }

        return view('admincp.decuong.edit_ke_hoach_giang_day')->with('all_cdr', $allCdr)->with('all_dghp', $allDghp)
            ->with('baidanhgia', $baidanhgia)->with('id_decuong', $idDecuong)->with('all_edit_khgd', $allEditKhgd)
            ->with('all_edit_khgd_thuchanh', $allEditKhgdThuchanh)->with('namhoc', $namhoc)->with('hocky', $hocky)
            ->with('all_trongso', $allTrongso);
    }

    public function tach_khgd($string)
    {
        $tach = explode('_', $string);
        $gop = '';

        for ($i = 0; $i < count($tach); $i++) {
            $gop .= trim($tach[$i]) . "\n";
        }

        return rtrim($gop, '\n');
    }

    public function insert_edit_ke_hoach_giang_day($idDecuong, \Illuminate\Http\Request $request)
    {
        $dto = TeachingPlanDTO::fromRequest($request);
        $decuongDghp = $this->handler->getDghpByDecuong($idDecuong);
        $idHocphan = $decuongDghp->id_hocphan;

        $this->handler->deleteKhgd($idHocphan);

        $this->handler->saveKeHoachGiangDay($dto->keHoachGiangDay, $idHocphan, 'lythuyet', $dto->baiDanhGia, $dto->chuanDauRa, $dto->namhoc, $dto->hocky);
        $this->handler->saveKeHoachGiangDay($dto->keHoachGiangDayThuchanh, $idHocphan, 'thuchanh', $dto->baiDanhGiaThuchanh, $dto->chuanDauRaThuchanh, $dto->namhoc, $dto->hocky);

        return redirect('/danh-sach-de-cuong');
    }

    public function mo_ta_ct_dt()
    {
        $idNganh = 1;
        $chuandaura = $this->handler->getCdrChungByNganh($idNganh);
        $allDecuong = $this->handler->getDecuongByNganh($idNganh);

        foreach ($allDecuong as $vlAllDecuong) {
            $allCdrChild = $this->handler->getCdrGroupedByChung($vlAllDecuong->id_decuong);

            foreach ($allCdrChild as $vl) {
                $vlAllDecuong->PLO[] = $vl->id_cdr_chung . '_' . $this->Tunhien2Lama($vl->tong);
            }
        }

        return view('pages_2.mo_ta_chuong_trinh_dao_tao')->with('chuandaura', $chuandaura)->with('all_decuong', $allDecuong);
    }

    public function Tunhien2Lama($number)
    {
        $map = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
            13 => 'XIII',
            14 => 'XIV',
            15 => 'XV',
            16 => 'XVI',
            17 => 'XVII',
            18 => 'XVIII',
            19 => 'XIX',
            20 => 'XX',
            21 => 'XXI',
            22 => 'XXII',
            23 => 'XXIII',
            24 => 'XXIV',
            25 => 'XXV',
            26 => 'XXVI',
            27 => 'XXVII',
            28 => 'XXVIII',
            29 => 'XXIX',
            30 => 'XXX',
        ];

        return $map[$number] ?? $number;
    }

    public function ajtenhocphan()
    {
        if (Request::ajax()) {
            $query = (string)Request::input('query');
            $data = $this->handler->searchHocPhan($query);
            $output = '<ul style="display:block; position:relative">';

            foreach ($data as $row) {
                $output .= '<li data-value="' . $row->id . '">' . $row->tenhocphan . '</li>';
            }
            $output .= '</ul>';

            return response($output);
        }

        return response('', 204);
    }

    public function ajgiangvienphutrach()
    {
        if (Request::ajax()) {
            $query = (string)Request::input('query');
            $data = $this->handler->searchGiangVien($query);
            $output = '<ul style="display:block; position:relative">';

            foreach ($data as $row) {
                $output .= '<li data-value="' . $row->id . '">' . $row->hodem . ' ' . $row->ten . '</li>';
            }
            $output .= '</ul>';

            return response($output);
        }

        return response('', 204);
    }

    public function ajgiangviendaycung()
    {
        if (Request::ajax()) {
            $query = (string)Request::input('query');
            $idGvptc = (string)Request::input('id_gvptc');
            $data = $this->handler->searchGiangVien($query);
            $output = '<ul style="display:block; position:relative">';

            foreach ($data as $row) {
                if ($row->id != $idGvptc) {
                    $output .= '<li data-value="' . $row->id . '">' . $row->hodem . ' ' . $row->ten . '</li>';
                }
            }
            $output .= '</ul>';

            return response($output);
        }

        return response('', 204);
    }

    public function ajselectnganh()
    {
        if (Request::ajax()) {
            $idNganh = (string)Request::input('id_nganh');
            $allNganh = $this->handler->getNganhWithCdr();
            $data = $this->data_chuyen_nganh($allNganh, $idNganh);

            $output = '<li>';
            $output .= '<p class="stt-1">STT</p>';
            $output .= '<h4>Chuẩn đầu ra học phần (CLO)</h4>';
            $output .= '</li>';
            $sttCdrChung = 1;

            foreach ($data as $valueCdrChung) {
                $output .= '<li>';
                $output .= '<div class="cdr-left">';
                $output .= '<p class="stt-cdr">' . $sttCdrChung . '</p>';
                $output .= '<h3 class="name-cdr11">' . $valueCdrChung->noidung_cdr_chung . '</h3>';
                $output .= '</div>';
                $output .= '<div class="cdr-right" id="add-parent-cdr-' . $valueCdrChung->id_cdr_chung . '">';
                $output .= '</div>';
                $output .= '<p id="add-cdr" data-value="' . $valueCdrChung->id_cdr_chung . '">Thêm</p>';
                $sttCdrChung++;
                $output .= '</li>';
            }

            return response($output);
        }

        return response('', 204);
    }

    public function data_chuyen_nganh($data, $parentId = 0)
    {
        $resultParent = [];
        $resultChild = [];
        $idChuyennganh = 0;

        foreach ($data as $valueChild) {
            if ($valueChild->id == $parentId) {
                $resultChild[] = $valueChild;
                $idChuyennganh = $valueChild->id_chuyennganh;
            }
        }

        foreach ($data as $valueParent) {
            if ($valueParent->id == $idChuyennganh) {
                $resultParent[] = $valueParent;
            }
        }

        return array_merge($resultParent, $resultChild);
    }

    public function converto($string)
    {
        $_convertTable = [
            '&amp;' => 'and',
            '@' => 'at',
            '©' => 'c',
            '®' => 'r',
            'À' => 'a',
            'Á' => 'a',
            'Â' => 'a',
            'Ä' => 'a',
            'Å' => 'a',
            'Æ' => 'ae',
            'Ç' => 'c',
            'È' => 'e',
            'É' => 'e',
            'Ë' => 'e',
            'Ì' => 'i',
            'Í' => 'i',
            'Î' => 'i',
            'Ï' => 'i',
            'Ò' => 'o',
            'Ó' => 'o',
            'Ô' => 'o',
            'Õ' => 'o',
            'Ö' => 'o',
            'Ø' => 'o',
            'Ù' => 'u',
            'Ú' => 'u',
            'Û' => 'u',
            'Ü' => 'u',
            'Ý' => 'y',
            'ß' => 'ss',
            'à' => 'a',
            'á' => 'a',
            'â' => 'a',
            'ä' => 'a',
            'å' => 'a',
            'æ' => 'ae',
            'ç' => 'c',
            'è' => 'e',
            'é' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'ì' => 'i',
            'í' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ò' => 'o',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ö' => 'o',
            'ø' => 'o',
            'ù' => 'u',
            'ú' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ý' => 'y',
            'þ' => 'p',
            'ÿ' => 'y',
        ];
        $str = strtr(trim($string), $_convertTable);
        $xstring = $this->stripVN(trim($str));
        $newstring = preg_replace('([\s]+)', ' ', $xstring);
        $output = str_replace(' ', '-', $newstring);

        return strtolower($output);
    }

    public function stripVN($str)
    {
        $str = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $str);
        $str = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $str);
        $str = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $str);
        $str = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $str);
        $str = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $str);
        $str = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $str);
        $str = preg_replace('/(đ)/', 'd', $str);
        $str = preg_replace('/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/', 'A', $str);
        $str = preg_replace('/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/', 'E', $str);
        $str = preg_replace('/(Ì|Í|Ị|Ỉ|Ĩ)/', 'I', $str);
        $str = preg_replace('/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/', 'O', $str);
        $str = preg_replace('/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/', 'U', $str);
        $str = preg_replace('/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/', 'Y', $str);
        $str = preg_replace('/(Đ)/', 'D', $str);

        return $str;
    }

    // ──────────────── Private Helpers ────────────────

    private function buildGvDayCungString(?array $list): string
    {
        if (!$list) {
            return '';
        }

        return rtrim(implode('_', $list), '_');
    }

    private function attachParentNames($allDghp, $dghpParent): void
    {
        foreach ($allDghp as $valueChild) {
            foreach ($dghpParent as $valueParent) {
                if ($valueChild->id_baidanhgia_parent == $valueParent->id) {
                    $valueChild->ten_thanhphandanhgia_parent = $valueParent->ten_thanhphandanhgia;
                }
            }
        }
    }

    private function processLevels($allDghp): void
    {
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
    }

    private function buildBaidanhgiaLabels($allDghp): array
    {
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

        return $baidanhgia;
    }
}
