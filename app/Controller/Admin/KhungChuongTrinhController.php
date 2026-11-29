<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\KhungChuongTrinhHandler;
use App\DTO\Admin\Curriculum\CurriculumSubjectDTO;
use App\DTO\Admin\Curriculum\CurriculumCopyDTO;

class KhungChuongTrinhController extends AbstractAdminController
{
    protected $handler;

    public function __construct(KhungChuongTrinhHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getKhung($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $thongke = $this->handler->getKhungByKhoa($id);

        return view('admincp.khungchuongtrinh.ad_khung', compact('thongke') + $ctx);
    }

    public function getKhungAPI($id)
    {
        $thongke = $this->handler->getKhungByKhoa($id);

        return response()->json($thongke, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getKhungChiTiet($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $thongke = $this->handler->getKhungInfo($id);

        return view('admincp.khungchuongtrinh.ad_khung', compact('thongke') + $ctx);
    }

    public function getChuongTrinhDaoTao()
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $thongke = $this->handler->getAllKhoa();

        return view('admincp.khungchuongtrinh.khoa', compact('thongke') + $ctx);
    }

    public function getThongKeMoLop()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->handler->resolveTeacherForThongKe();
        $ctx = $this->handler->getAdminContext();
        $thongke = $this->handler->getSurveyStats();

        return view('admincp.khaosat.get_thongke_molop', compact('thongke') + $ctx);
    }

    public function getDSMaSV($id)
    {
        $thongke = $this->handler->getStudentListForModule($id);

        foreach ($thongke as $k) {
            echo $k->masv . '<br/>';
        }
    }

    public function getTimThoiGian($id)
    {
        $hoc = $this->handler->findFreeScheduleForModule($id);

        return response()->json($hoc);
        // exit();
    }

    public function chuongtrinhdaotao_layout()
    {
        $allKhoa = $this->handler->getAllKhoaForLayout();

        return view('chuongtrinhdaotao')->with('all_khoa', $allKhoa);
    }

    public function nganh_chuongtrinhdaotao($idKhoa)
    {
        $data = $this->handler->getNganhByKhoa($idKhoa);

        return view('nganh_chuongtrinhdaotao')
            ->with('name_khoa', $data['name_khoa'])
            ->with('all_nganh', $data['all_nganh']);
    }

    public function quanly_chuongtrinhdaotao($idKhung)
    {
        $info = $this->handler->getProgramManagementInfo($idKhung);

        $allKhungchuongtrinh = $this->handler->processTreeData($info['all_khungchuongtrinh'], 0, 0, 'isKhungnangcao');

        return view('admincp.decuong.quanlychuongtrinhdaotao.quanlychuongtrinhdaotao')
            ->with('khungchuongtrinh', $info['khungchuongtrinh'])
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('list_hocky', $info['list_hocky'])
            ->with('cackhungkhac', $info['cackhungkhac'])
            ->with('nambatdau', $info['nambatdau']);
    }

    public function getSuaHocPhanKhungChuongTrinh($idHocphan, $idKhung)
    {
        $info = $this->handler->getSuaHocPhanData($idHocphan, $idKhung);

        $allKhungchuongtrinh = $this->handler->processTreeData($info['all_khungchuongtrinh'], 0, 0, 'isKhungnangcao');

        $lists = $info['relatedLists'];

        $allKhoiluongkienthuc = collect($info['all_khoiluongkienthuc'])->sortBy('id');
        $allKhoiluongkienthuc = $this->handler->processTreeData($allKhoiluongkienthuc, 0, 0, 'isKhoiluongkienthuc');

        return view('admincp.decuong.quanlychuongtrinhdaotao.sua_hocphan_khungchuongtrinh')
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('all_khoiluongkienthuc', $allKhoiluongkienthuc)
            ->with('all_kct', $info['all_kct'])
            ->with('list_hptt', $lists['hptt'])
            ->with('list_hptq', $lists['hptq'])
            ->with('list_hptd', $lists['hptd'])
            ->with('list_hpht', $lists['hpht'])
            ->with('list_hpsh', $lists['hpsh'])
            ->with('list_hphg', $lists['hphg']);
    }

    public function postSuaHocPhanKhungChuongTrinh(Request $request)
    {
        $this->handler->updateSubjectInFramework(CurriculumSubjectDTO::fromRequest($request));
        echo 'Cập Nhật Thành Công';
    }

    public function getThemKhoiLuongKienThucKhungChuongTrinh($idKhung)
    {
        $khungchuongtrinh = $this->handler->getKhungById($idKhung);

        return view('admincp.decuong.quanlychuongtrinhdaotao.them_khoiluongkienthuc_khungchuongtrinh')->with('khungchuongtrinh', $khungchuongtrinh);
    }

    public function getThemKhoiLuongKienThucChuyenNganhKhungChuongTrinh($idKhung)
    {
        $khungchuongtrinh = $this->handler->getKhungById($idKhung);

        return view('admincp.decuong.quanlychuongtrinhdaotao.them_khoiluongkienthucchuyennganh_khungchuongtrinh')->with('khungchuongtrinh', $khungchuongtrinh);
    }

    public function QuanLyKhungChuongTrinh($idKhung)
    {
        $info = $this->handler->getQuanLyKhungChuongTrinhDetail($idKhung);

        $allKhungchuongtrinh = $this->handler->processTreeData($info['all_khungchuongtrinh'], 0, 0, 'isKhungnangcao');

        return view('admincp.decuong.khungchuongtrinh.quanlykhungchuongtrinh')
            ->with('khungchuongtrinh', $info['khungchuongtrinh'])
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('all_kct_hocphan', $info['all_kct_hocphan'])
            ->with('all_hocphan_thaythe', $info['all_hocphan_thaythe']);
    }

    public function getModalSuaDeCuong(Request $request)
    {
        if ($request->ajax()) {
            $idDecuong = (string)$request->id_decuong;

            $info = $this->handler->getDecuongEditInfo($idDecuong);

            if (!$info) {
                return '';
            }

            $allDecuong = $info['decuong'];
            $getnamhocHientai = $info['nambatdau'];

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
        $decuong = $this->handler->getTestDecuong();
        echo '<pre>';
        print_r($decuong);
    }

    public function getModalNhanBanDeCuong(Request $request)
    {
        if ($request->ajax()) {
            $idHocphan = (string)$request->id_hocphan;
            $idKhung = (string)$request->id_khung;

            $info = $this->handler->getOutlineCloningInfo($idHocphan, $idKhung);
            $decuong = $info['decuong'];
            $getnamhocHientai = $info['getnamhoc_hientai'];
            $versionHientai = ($getnamhocHientai < 2020) ? 'cu' : 'moi';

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

    public function getTiepTucSaoChepCacHangMucKhungChuongTrinh(Request $request)
    {
        if ($request->ajax()) {
            $result = $this->handler->getCopyFrameworkPreview(CurriculumCopyDTO::fromRequest($request));

            $output = 'Hiện truy vấn có: ';
            $output .= ($result['po'] > 0) ? $result['po'] . ' PO, ' : '0 PO, ';
            $output .= ($result['plo'] > 0) ? $result['plo'] . ' PLO, ' : '0 PLO, ';
            $output .= ($result['hocphan'] > 0) ? $result['hocphan'] . ' học phần, ' : '0 học phần, ';
            $output .= ($result['decuong'] > 0) ? $result['decuong'] . ' Đề cương.' : '0 Đề cương.';

            echo $output;
        }
    }

    public function getTienHanhSaoChepCacHangMucKhungChuongTrinh(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->copyKhungChuongTrinh(CurriculumCopyDTO::fromRequest($request));
            echo 'Sao chép Thành Công';
        }
    }

    public function getXoaNoiDungCTDT(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->deleteKhungContent($request->id_khung_hien_tai);
            echo 'Xóa Thành Công';
        }
    }

    public function getXoaCTDT(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->deleteKhungFull($request->id_khung_hien_tai);
            echo 'Xóa Thành Công';
        }
    }
}
