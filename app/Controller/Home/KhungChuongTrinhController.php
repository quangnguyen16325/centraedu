<?php

namespace App\Controller\Home;

use Illuminate\Support\Facades\Storage;
use App\Controller\Controller;
use App\Handler\Home\KhungChuongTrinhHandler;
use Illuminate\Http\Request;

use App\Helpers\CacheHelper;

class KhungChuongTrinhController extends Controller
{
    protected KhungChuongTrinhHandler $handler;

    public function __construct(KhungChuongTrinhHandler $handler)
    {
        $this->handler = $handler;
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');
    }

    public function getKhung($id)
    {
        if (!is_numeric($id)) {
            exit();
        }

        $resultsNoibat = CacheHelper::get('home/noibat.json');
        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();
        $thongke = $this->handler->getKhungByKhoa((int)$id);

        $results_noibat = $resultsNoibat;

        return view('home.chuongtrinhdaotao.khung', compact('thongke', 'nhHienhanh', 'namhoc', 'results_noibat'));
    }

    public function getKhungChiTiet($id)
    {
        if (!is_numeric($id)) {
            exit();
        }

        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();
        $resultsNoibat = CacheHelper::get('home/noibat.json');
        $thongke = $this->handler->getKhungById((int)$id);

        $results_noibat = $resultsNoibat;

        return view('home.chuongtrinhdaotao.ad_khung', compact('thongke', 'nhHienhanh', 'namhoc', 'results_noibat'));
    }

    public function getChuongTrinhDaoTao()
    {
        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();
        $resultsNoibat = CacheHelper::get('home/noibat.json');
        $thongke = $this->handler->getAllKhoa();

        $results_noibat = $resultsNoibat;

        return view('home.chuongtrinhdaotao.khoa', compact('thongke', 'nhHienhanh', 'namhoc', 'results_noibat'));
    }

    public function getChuongTrinhDaoTaoAPI()
    {
        $thongke = $this->handler->getAllKhoa();

        return response()->json($thongke, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getThongKeMoLop()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null == $email) {
            $user = \Illuminate\Support\Facades\Auth::user()->username;
            $ttGv = $this->handler->getGiangVienByUsername($user);
            $email = $ttGv->email;
        }

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();
        $thongke = $this->handler->getSurveyStats();

        return view('admincp.khaosat.get_thongke_molop', compact('thongke', 'nhHienhanh', 'namhoc'));
    }

    public function getDSMaSV($id)
    {
        $thongke = $this->handler->getSurveyStudentList((int)$id);

        foreach ($thongke as $k) {
            echo $k->masv . '<br/>';
        }
    }

    public function getTimThoiGian($id)
    {
        $studentList = $this->handler->getSurveyStudentList((int)$id);
        $namhoc = $this->handler->getNhHienHanh();

        $hoc = $this->handler->getAggregatedStudentTkbSlots($studentList, $namhoc->id, $namhoc->hocky);

        return response()->json($hoc);
    }

    public function chuongtrinhdaotao_layout()
    {
        $allKhoa = $this->handler->getAllKhoaTable();

        return view('chuongtrinhdaotao')->with('all_khoa', $allKhoa);
    }

    public function nganh_chuongtrinhdaotao($idKhoa)
    {
        if (!is_numeric($idKhoa)) {
            exit();
        }

        $khoa = $this->handler->getKhoaById((int)$idKhoa);

        $nameKhoa = $khoa ? $khoa->tenKhoa : '';

        $allNganh = $this->handler->getAllNganh((int)$idKhoa);

        return view('nganh_chuongtrinhdaotao')
            ->with('name_khoa', $nameKhoa)
            ->with('all_nganh', $allNganh);
    }

    public function quanly_chuongtrinhdaotao($idKhung)
    {
        if (!is_numeric($idKhung)) {
            exit();
        }

        $resultsNoibat = CacheHelper::get('home/noibat.json');
        $khungchuongtrinh = $this->handler->getKhungDetail((int)$idKhung);

        if (null == $khungchuongtrinh) {
            exit();
        }

        $listHocky = $this->handler->getListHocky((int)$idKhung);
        $allKhungchuongtrinh = $this->handler->getAllKhungList();
        $allKhungchuongtrinh = $this->handler->data_khungchuongtrinh($allKhungchuongtrinh, 0);

        return view('home.chuongtrinhdaotao.quanlychuongtrinhdaotao')
            ->with('khungchuongtrinh', $khungchuongtrinh)
            ->with('id_khung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('results_noibat', $resultsNoibat)
            ->with('list_hocky', $listHocky);
    }

    public function quanly_chuongtrinhdaotao_mota($idKhung)
    {
        if (!is_numeric($idKhung)) {
            exit();
        }

        $resultsNoibat = CacheHelper::get('home/noibat.json');
        $khungchuongtrinh = $this->handler->getKhungDetail((int)$idKhung);

        if (null == $khungchuongtrinh) {
            exit();
        }

        $listHocky = $this->handler->getListHocky((int)$idKhung);
        $allKhungchuongtrinh = $this->handler->getAllKhungList();
        $allKhungchuongtrinh = $this->handler->data_khungchuongtrinh($allKhungchuongtrinh, 0);

        return view('home.chuongtrinhdaotao.quanlychuongtrinhdaotao')
            ->with('khungchuongtrinh', $khungchuongtrinh)
            ->with('id_khung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('results_noibat', $resultsNoibat)
            ->with('list_hocky', $listHocky);
    }

    public function getSuaHocPhanKhungChuongTrinh($idHocphan, $idKhung)
    {
        if (!is_numeric($idHocphan)) {
            exit();
        }

        $allKct = $this->handler->getHocPhanInKhung((int)$idHocphan, (int)$idKhung);
        $allKhungchuongtrinh = $this->handler->getAllKhungList();
        $allKhungchuongtrinh = $this->handler->data_khungchuongtrinh($allKhungchuongtrinh, 0);

        $listHptt = [];

        if (isset($allKct->id_hocphan_thaythe) && null != $allKct->id_hocphan_thaythe) {
            $listHptt = $this->handler->getHocPhanListByIds(explode('_', $allKct->id_hocphan_thaythe));
        }

        $listHptq = [];

        if (isset($allKct->tienquyet) && null != $allKct->tienquyet) {
            $listHptq = $this->handler->getHocPhanListByIds(explode('_', $allKct->tienquyet));
        }

        $listHpht = [];

        if (isset($allKct->hoctruoc) && null != $allKct->hoctruoc) {
            $listHpht = $this->handler->getHocPhanListByIds(explode('_', $allKct->hoctruoc));
        }

        $listHptd = [];

        if (isset($allKct->tuongduong) && null != $allKct->tuongduong) {
            $listHptd = $this->handler->getHocPhanListByIds(explode('_', $allKct->tuongduong));
        }

        $listHpsh = [];

        if (isset($allKct->songhanh) && null != $allKct->songhanh) {
            $listHpsh = $this->handler->getHocPhanListByIds(explode('_', $allKct->songhanh));
        }

        $listHphg = [];

        if (isset($allKct->hocghep) && null != $allKct->hocghep) {
            $listHphg = $this->handler->getHocPhanListByIds(explode('_', $allKct->hocghep));
        }

        $allKhoiluongkienthuc = $this->handler->getKhoiLuongKienThuc((int)$idKhung);
        $allKhoiluongkienthuc = $this->handler->data_khoiluongkienthuc($allKhoiluongkienthuc, 0);

        return view('admincp.decuong.quanlychuongtrinhdaotao.sua_hocphan_khungchuongtrinh')
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('all_khoiluongkienthuc', $allKhoiluongkienthuc)
            ->with('all_kct', $allKct)
            ->with('list_hptt', $listHptt)
            ->with('list_hptq', $listHptq)
            ->with('list_hptd', $listHptd)
            ->with('list_hpht', $listHpht)
            ->with('list_hpsh', $listHpsh)
            ->with('list_hphg', $listHphg);
    }

    public function postSuaHocPhanKhungChuongTrinh(Request $request)
    {
        if (!is_numeric($request->hocky)) {
            exit();
        }

        if (!is_numeric($request->khungchuongtrinh)) {
            exit();
        }

        if (!is_numeric($request->id_ten_hoc_phan)) {
            exit();
        }

        $data = $request->all();
        $hocky = $data['hocky'];
        $idKhung = $data['khungchuongtrinh'];
        $idHocphan = $data['id_ten_hoc_phan'];

        $rsListHptt = null;

        if (isset($request->list_id_hptt) && null != $request->list_id_hptt) {
            $rsListHptt = rtrim(implode('_', $request->list_id_hptt) . '_', '_');
        }

        $rsListHptq = null;

        if (isset($request->list_id_hptq) && null != $request->list_id_hptq) {
            $rsListHptq = rtrim(implode('_', $request->list_id_hptq) . '_', '_');
        }

        $rsListHpht = null;

        if (isset($request->list_id_hpht) && null != $request->list_id_hpht) {
            $rsListHpht = rtrim(implode('_', $request->list_id_hpht) . '_', '_');
        }

        $rsListHptd = null;

        if (isset($request->list_id_hptd) && null != $request->list_id_hptd) {
            $rsListHptd = rtrim(implode('_', $request->list_id_hptd) . '_', '_');
        }

        $rsListHpsh = null;

        if (isset($request->list_id_hpsh) && null != $request->list_id_hpsh) {
            $rsListHpsh = rtrim(implode('_', $request->list_id_hpsh) . '_', '_');
        }

        $rsListHphg = null;

        if (isset($request->list_id_hphg) && null != $request->list_id_hphg) {
            $rsListHphg = rtrim(implode('_', $request->list_id_hphg) . '_', '_');
        }

        $this->handler->updateHocPhanKhung((int)$idKhung, (int)$idHocphan, [
            'hocky' => $hocky,
            'id_hocphan_thaythe' => $rsListHptt,
            'tienquyet' => $rsListHptq,
            'hoctruoc' => $rsListHpht,
            'songhanh' => $rsListHpsh,
            'tuongduong' => $rsListHptd,
            'hocghep' => $rsListHphg,
            'tuchon' => (int)$data['tuchon'],
            'khoikienthuc' => $data['khoiluongkienthuc'],
        ]);

        return redirect()->to('/admincp/quan-ly/chuong-trinh-dao-tao/' . $idKhung);
    }

    public function getThemKhoiLuongKienThucKhungChuongTrinh($idKhung)
    {
        $khungchuongtrinh = $this->handler->getKhungSimple((int)$idKhung);

        return view('admincp.decuong.quanlychuongtrinhdaotao.them_khoiluongkienthuc_khungchuongtrinh')
            ->with('khungchuongtrinh', $khungchuongtrinh);
    }

    public function QuanLyKhungChuongTrinh($idKhung)
    {
        $khungchuongtrinh = $this->handler->getKhungForManage((int)$idKhung);
        $allKhungchuongtrinh = $this->handler->getAllKhungList();
        $allKhungchuongtrinh = $this->handler->data_khungchuongtrinh($allKhungchuongtrinh, 0);
        $allKctHocphan = $this->handler->getKhungHocphanList((int)$idKhung);
        $allDecuong = $this->handler->getAllDecuong();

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

            $checkKhgd = $this->handler->checkKehoachgiangday((int)$valueKctHocphan->id_hocphan, (int)$valueKctHocphan->id_khung);

            if ($checkKhgd->count()) {
                $valueKctHocphan->has_khgd = 1;
            }
        }

        foreach ($allKctHocphan as $valueAllKctHocphan) {
            $dsHocphanLienquan = '';

            if (null != $valueAllKctHocphan->tienquyet) {
                foreach (explode('_', $valueAllKctHocphan->tienquyet) as $value) {
                    $hp = $this->handler->getHocPhanById((int)$value);

                    if (null != $hp->mahocphan) {
                        $dsHocphanLienquan .= $hp->mahocphan . '<span style="color:#3e64ff;">(a)</span>, ';
                    }
                }
            }

            if (null != $valueAllKctHocphan->hoctruoc) {
                foreach (explode('_', $valueAllKctHocphan->hoctruoc) as $value) {
                    $hp = $this->handler->getHocPhanById((int)$value);

                    if (null != $hp->mahocphan) {
                        $dsHocphanLienquan .= $hp->mahocphan . '<span style="color:#ffc000;">(b)</span>, ';
                    }
                }
            }

            if (null != $valueAllKctHocphan->songhanh) {
                foreach (explode('_', $valueAllKctHocphan->songhanh) as $value) {
                    $hp = $this->handler->getHocPhanById((int)$value);

                    if (null != $hp->mahocphan) {
                        $dsHocphanLienquan .= $hp->mahocphan . '<span style="color:red;">(c)</span>, ';
                    }
                }
            }

            $valueAllKctHocphan->ds_hocphan_lienquan = rtrim($dsHocphanLienquan, ', ');
        }

        $allHocphanThaythe = $this->handler->getHocphanThaythe((int)$idKhung);

        foreach ($allHocphanThaythe as $valueAllHocphanThaythe) {
            $hocphanthaythe = $this->handler->getHocPhanById((int)$valueAllHocphanThaythe->id_hocphan_thaythe);

            if ($hocphanthaythe) {
                $valueAllHocphanThaythe->mahocphan_thaythe = $hocphanthaythe->mahocphan;
                $valueAllHocphanThaythe->tenhocphan_thaythe = $hocphanthaythe->tenhocphan;
                $valueAllHocphanThaythe->soTC_thaythe = $hocphanthaythe->soTC;
            }
        }

        return view('admincp.decuong.khungchuongtrinh.quanlykhungchuongtrinh')
            ->with('khungchuongtrinh', $khungchuongtrinh)
            ->with('id_khung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('all_kct_hocphan', $allKctHocphan)
            ->with('all_hocphan_thaythe', $allHocphanThaythe);
    }

    public function getModalSuaDeCuong(Request $request)
    {
        if ($request->ajax()) {
            $idDecuong = (string)$request->id_decuong;

            $allDecuong = $this->handler->getDecuongDetails($idDecuong);
            $idKhungchuongtrinh = $allDecuong->khungchuongtrinh;

            $danhsachDanhgiahocphan = $this->handler->getDanhsachDanhgiahocphan((int)$idKhungchuongtrinh);
            $danhsachKehoachgiangday = $this->handler->getDanhsachKehoachgiangday((int)$idKhungchuongtrinh);
            $getnamhocHientai = $this->handler->getNamhocHientai((int)$idKhungchuongtrinh);

            $allDecuong->has_dghp = 0;

            foreach ($danhsachDanhgiahocphan as $valueDsDghp) {
                if (
                    $valueDsDghp->id_hocphan == $allDecuong->id_hocphan
                    && $valueDsDghp->khungchuongtrinh == $idKhungchuongtrinh
                ) {
                    $allDecuong->has_dghp = 1;
                    break;
                } else {
                    $allDecuong->has_dghp = 0;
                }
            }

            $allDecuong->has_khgd = 0;

            foreach ($danhsachKehoachgiangday as $valueDsKhgd) {
                if (
                    $valueDsKhgd->id_hocphan == $allDecuong->id_hocphan
                    && $valueDsKhgd->khungchuongtrinh == $idKhungchuongtrinh
                ) {
                    $allDecuong->has_khgd = 1;
                    break;
                } else {
                    $allDecuong->has_khgd = 0;
                }
            }

            $output = '';

            $output .= '<table class="table table-bordered table-sua-de-cuong">';
            $output .= '<thead>';
            $output .= '<tr>';
            $output .= '<td>#</td>';
            $output .= '<td>Tên đề cương</td>';
            $output .= '<td>Giảng viên phụ trách</td>';
            $output .= '<td></td>';
            $output .= '<td></td>';
            $output .= '<td>Xem</td>';
            $output .= '<td>Sửa</td>';
            $output .= '<td>Xoá</td>';
            $output .= '</tr>';
            $output .= '</thead>';

            $output .= '<tbody >';
            $output .= '<tr>';
            $output .= '<td>1</td>';
            $output .= '<td>' . $allDecuong->tenhocphan . '</td>';
            $output .= '<td>' . $allDecuong->hodem . ' ' . $allDecuong->ten . '</td>';

            if (0 == $allDecuong->has_dghp) {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/quan-ly/them-danh-gia-hoc-phan/{$allDecuong->id_decuong}") . "' class='add-dsdc' >";
                $output .= 'Thêm đánh giá học phần';
                $output .= '</a>';
                $output .= '</td>';
            } else {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/quan-ly/sua-danh-gia-hoc-phan/{$allDecuong->id_decuong}") . "' class='edit-dsdc' >";
                $output .= 'Sửa đánh giá học phần';
                $output .= '</a>';
                $output .= '</td>';
            }

            if (0 == $allDecuong->has_khgd) {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/quan-ly/them-ke-hoach-giang-day/{$allDecuong->id_decuong}") . "' class='add-dsdc' >";
                $output .= 'Thêm Kế hoạch giảng dạy và học';
                $output .= '</a>';
                $output .= '</td>';
            } else {
                $output .= '<td>';
                $output .= "<a href='" . url("admincp/quan-ly/sua-ke-hoach-giang-day/{$allDecuong->id_decuong}") . "' class='edit-dsdc' >";
                $output .= 'Sửa Kế hoạch giảng dạy và học';
                $output .= '</a>';
                $output .= '</td>';
            }

            $output .= '<td class="list-icon l-icon-views">';

            if ((int)$getnamhocHientai < 2020) {
                $output .= "<a href='" . url("admincp/quan-ly/xem-de-cuong/{$allDecuong->id_decuong}") . "' target='_blank' >";
            } else {
                $output .= "<a href='" . url("admincp/quan-ly/xem-de-cuong-moi/{$allDecuong->id_decuong}") . "' target='_blank' >";
            }

            $output .= "<img src='" . url('./public/Images/icons/views.png') . "' >";
            $output .= '</a>';
            $output .= '</td>';

            $output .= '<td class="list-icon">';

            if ((int)$getnamhocHientai < 2020) {
                $output .= "<a href='" . url("admincp/quan-ly/sua-de-cuong/{$allDecuong->id_decuong}") . "'>";
            } else {
                $output .= "<a href='" . url("admincp/quan-ly/sua-de-cuong-moi/{$allDecuong->id_decuong}") . "'>";
            }

            $output .= "<img src='" . url('./public/Images/icons/edit.png') . "' >";
            $output .= '</a>';
            $output .= '</td>';

            $output .= '<td class="list-icon" id="xoa-de-cuong-chi-tiet" data-value="' . url('admincp/quan-ly/xoa-de-cuong/' . $allDecuong->id_decuong) . '" >';
            $output .= "<img src='" . url('./public/Images/icons/delete.png') . "' >";
            $output .= '</td>';

            $output .= '</tr>';
            $output .= '</tbody>';
            $output .= '</table>';

            echo $output;
        }
    }

    public function test()
    {
        $decuong = $this->handler->getDecuongForHocphan(7);

        foreach ($decuong as $valueDecuong) {
            if ($valueDecuong->nambatdau < 2020) {
                $valueDecuong->version = 'cu';
            } else {
                $valueDecuong->version = 'moi';
            }
        }

        echo '<pre>';
        print_r($decuong);
    }

    public function getModalNhanBanDeCuong(Request $request)
    {
        if ($request->ajax()) {
            $idHocphan = (string)$request->id_hocphan;
            $idKhung = (string)$request->id_khung;

            $decuong = $this->handler->getDecuongForHocphan((int)$idHocphan);
            $getnamhocHientai = $this->handler->getNamhocHientai((int)$idKhung);

            if ($getnamhocHientai < 2020) {
                $versionHientai = 'cu';
            } else {
                $versionHientai = 'moi';
            }

            $output = '';

            $output .= '<p style="text-align:center;">';

            if ((int)$getnamhocHientai < 2020) {
                $output .= "<a href='" . url('admincp/quan-ly/them-moi-de-cuong/' . $idHocphan . '/' . $idKhung . '') . "' style='color:#f64e60;' >";
            } else {
                $output .= "<a href='" . url('admincp/quan-ly/them-moi-de-cuong-moi/' . $idHocphan . '/' . $idKhung . '') . "' style='color:#f64e60;' >";
            }

            $output .= 'Thêm mới đề cương ';
            $output .= '</a>';
            $output .= 'hoặc chọn đề cương để nhân bản</p>';

            foreach ($decuong as $valueVersion) {
                if ($valueVersion->nambatdau < 2020) {
                    $valueVersion->version = 'cu';
                } else {
                    $valueVersion->version = 'moi';
                }
            }

            if ($decuong->count()) {
                $output .= '<table class="table table-bordered">';
                $output .= '<thead>';
                $output .= '<tr>';
                $output .= '<td>#</td>';
                $output .= '<td>Mã học phần</td>';
                $output .= '<td>Tên học phần</td>';
                $output .= '<td>Giảng viên phụ trách</td>';
                $output .= '<td>Khoa</td>';
                $output .= '<td>Khung chương trình</td>';
                $output .= '<td></td>';
                $output .= '</tr>';
                $output .= '</thead>;';
                $output .= '<tbody>';

                $sttDsdc = 1;

                foreach ($decuong as $valueDecuong) {
                    if ($valueDecuong->version == $versionHientai) {
                        $output .= '<tr>';
                        $output .= '<td>' . $sttDsdc++ . '</td>';
                        $output .= '<td>' . $valueDecuong->mahocphan . '</td>';
                        $output .= '<td>' . $valueDecuong->tenhocphan . '</td>';
                        $output .= '<td>' . $valueDecuong->hodem . ' ' . $valueDecuong->ten . '</td>';
                        $output .= '<td>' . $valueDecuong->tenKhoa . '</td>';
                        $output .= '<td>' . $valueDecuong->tenkhungchuongtrinh . '</td>';
                        $output .= '<td>';

                        if ((int)$getnamhocHientai < 2020) {
                            $output .= "<a href='" . url("admincp/quan-ly/nhan-ban-de-cuong/{$valueDecuong->id_decuong}/{$idKhung}") . "' style='color:#f64e60;' >";
                        } else {
                            $output .= "<a href='" . url("admincp/quan-ly/nhan-ban-de-cuong-moi/{$valueDecuong->id_decuong}/{$idKhung}") . "' style='color:#f64e60;' >";
                        }

                        $output .= 'Chỉnh sửa và nhân bản';
                        $output .= '</a>';
                        $output .= '</td>';
                        $output .= '</tr>';
                    }
                }

                $output .= '</tbody>';

                $output .= '</table>';
            }

            echo $output;
        }
    }
}
