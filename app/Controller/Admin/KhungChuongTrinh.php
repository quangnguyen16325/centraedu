<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\KhungChuongTrinhHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class KhungChuongTrinh extends AbstractAdminController
{
    private $handler;

    public function __construct(KhungChuongTrinhHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function chuongtrinhdaotao_layout()
    {
        return view('chuongtrinhdaotao')->with('all_khoa', $this->handler->getAllKhoa());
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
        $data = $this->handler->getProgramManagementInfo($idKhung);

        $allKhungchuongtrinh = $this->handler->processTreeData($data['all_khungchuongtrinh'], 0, 0, 'isKhungnangcao');

        return view('admin.decuong.quanlychuongtrinhdaotao.quanlychuongtrinhdaotao')
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('id_khung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('list_hocky', $data['list_hocky']);
    }

    public function getSuaHocPhanKhungChuongTrinh($idHocphan, $idKhung)
    {
        $data = $this->handler->getSuaHocPhanData($idHocphan, $idKhung);

        return view('admin.decuong.quanlychuongtrinhdaotao.sua_hocphan_khungchuongtrinh')
            ->with('all_khungchuongtrinh', $data['all_khungchuongtrinh'])
            ->with('all_khoiluongkienthuc', $data['all_khoiluongkienthuc'])
            ->with('all_kct', $data['all_kct'])
            ->with('list_hptt', $data['list_hptt'])
            ->with('list_hptq', $data['list_hptq'])
            ->with('list_hptd', $data['list_hptd'])
            ->with('list_hpht', $data['list_hpht'])
            ->with('list_hpsh', $data['list_hpsh'])
            ->with('list_hphg', $data['list_hphg']);
    }

    public function postSuaHocPhanKhungChuongTrinh(Request $request)
    {
        $data = $request->all();
        $idKhung = $data['khungchuongtrinh'];
        $idHocphan = $data['id_ten_hoc_phan'];

        $dataUpdate = [
            'hocky' => (string)$request->hocky,
            'id_khung' => $idKhung,
            'id_hocphan' => $idHocphan,
            'id_hocphan_thaythe' => $this->handler->buildListFromRequest($request->list_id_hptt),
            'tienquyet' => $this->handler->buildListFromRequest($request->list_id_hptq),
            'hoctruoc' => $this->handler->buildListFromRequest($request->list_id_hpht),
            'songhanh' => $this->handler->buildListFromRequest($request->list_id_hpsh),
            'tuongduong' => $this->handler->buildListFromRequest($request->list_id_hptd),
            'hocghep' => $this->handler->buildListFromRequest($request->list_id_hphg),
            'tuchon' => (int)$request->tuchon,
            'khoikienthuc' => (string)$request->khoiluongkienthuc,
        ];

        $this->handler->updateSubjectInFramework($idKhung, $idHocphan, $dataUpdate);

        return Redirect::to('/admincp/decuong/quan-ly-chuong-trinh-dao-tao/' . $data['khungchuongtrinh']);
    }

    public function getThemKhoiLuongKienThucKhungChuongTrinh($idKhung)
    {
        $khungchuongtrinh = $this->handler->getKhungById($idKhung);

        return view('admin.decuong.quanlychuongtrinhdaotao.them_khoiluongkienthuc_khungchuongtrinh')
            ->with('khungchuongtrinh', $khungchuongtrinh);
    }

    public function QuanLyKhungChuongTrinh($idKhung)
    {
        $data = $this->handler->getQuanLyKhungChuongTrinhDetail($idKhung);

        $allKhungchuongtrinh = $this->handler->processTreeData($data['all_khungchuongtrinh'], 0, 0, 'isKhungnangcao');

        return view('admincp.decuong.khungchuongtrinh.quanlykhungchuongtrinh')
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('all_kct_hocphan', $data['all_kct_hocphan'])
            ->with('all_hocphan_thaythe', $data['all_hocphan_thaythe']);
    }

    public function getModalSuaDeCuong(Request $request)
    {
        if (!$request->ajax()) {
            return;
        }

        $data = $this->handler->getDecuongEditInfo((string)$request->id_decuong);
        $allDecuong = $data['decuong'];
        $getnamhocHientai = $data['nambatdau'];

        $output = '<table class="table table-bordered table-sua-de-cuong">';
        $output .= '<thead><tr><td>#</td><td>Tên đề cương</td><td>Giảng viên phụ trách</td><td></td><td></td><td>Xem</td><td>Sửa</td><td>Xoá</td></tr></thead>';
        $output .= '<tbody><tr>';
        $output .= '<td>1</td>';
        $output .= '<td>' . $allDecuong->tenhocphan . '</td>';
        $output .= '<td>' . $allDecuong->hodem . ' ' . $allDecuong->ten . '</td>';

        if (0 == $allDecuong->has_dghp) {
            $output .= "<td><a href='" . url("admincp/quan-ly/them-danh-gia-hoc-phan/{$allDecuong->id_decuong}") . "' class='add-dsdc'>Thêm đánh giá học phần</a></td>";
        } else {
            $output .= "<td><a href='" . url("admincp/quan-ly/sua-danh-gia-hoc-phan/{$allDecuong->id_decuong}") . "' class='edit-dsdc'>Sửa đánh giá học phần</a></td>";
        }

        if (0 == $allDecuong->has_khgd) {
            $output .= "<td><a href='" . url("admincp/quan-ly/them-ke-hoach-giang-day/{$allDecuong->id_decuong}") . "' class='add-dsdc'>Thêm Kế hoạch giảng dạy và học</a></td>";
        } else {
            $output .= "<td><a href='" . url("admincp/quan-ly/sua-ke-hoach-giang-day/{$allDecuong->id_decuong}") . "' class='edit-dsdc'>Sửa Kế hoạch giảng dạy và học</a></td>";
        }

        $viewUrl = (int)$getnamhocHientai < 2020
            ? url("admincp/quan-ly/xem-de-cuong/{$allDecuong->id_decuong}")
            : url("admincp/quan-ly/xem-de-cuong-moi/{$allDecuong->id_decuong}");
        $editUrl = (int)$getnamhocHientai < 2020
            ? url("admincp/quan-ly/sua-de-cuong/{$allDecuong->id_decuong}")
            : url("admincp/quan-ly/sua-de-cuong-moi/{$allDecuong->id_decuong}");

        $output .= "<td class='list-icon l-icon-views'><a href='{$viewUrl}' target='_blank'><img src='" . url('./public/Images/icons/views.png') . "' ></a></td>";
        $output .= "<td class='list-icon'><a href='{$editUrl}'><img src='" . url('./public/Images/icons/edit.png') . "' ></a></td>";
        $output .= '<td class="list-icon" id="xoa-de-cuong-chi-tiet" data-value="' . url('admincp/quan-ly/xoa-de-cuong/' . $allDecuong->id_decuong) . '">';
        $output .= "<img src='" . url('./public/Images/icons/delete.png') . "' ></td>";
        $output .= '</tr></tbody></table>';

        echo $output;
    }

    public function test()
    {
        $decuong = $this->handler->getTestDecuong();
        echo '<pre>';
        print_r($decuong);
    }

    public function getModalNhanBanDeCuong(Request $request)
    {
        if (!$request->ajax()) {
            return;
        }

        $idHocphan = (string)$request->id_hocphan;
        $idKhung = (string)$request->id_khung;

        $data = $this->handler->getOutlineCloningInfo($idHocphan, $idKhung);
        $decuong = $data['decuong'];
        $getnamhocHientai = $data['getnamhoc_hientai'];
        $versionHientai = ($getnamhocHientai < 2020) ? 'cu' : 'moi';

        $output = '<p style="text-align:center;">';

        if ((int)$getnamhocHientai < 2020) {
            $output .= "<a href='" . url('admincp/quan-ly/them-moi-de-cuong/' . $idHocphan . '/' . $idKhung) . "' style='color:#f64e60;'>Thêm mới đề cương</a>";
        } else {
            $output .= "<a href='" . url('admincp/quan-ly/them-moi-de-cuong-moi/' . $idHocphan . '/' . $idKhung) . "' style='color:#f64e60;'>Thêm mới đề cương</a>";
        }
        $output .= ' hoặc chọn đề cương để nhân bản</p>';

        if ($decuong->count()) {
            $output .= '<table class="table table-bordered"><thead><tr><td>#</td><td>Mã học phần</td><td>Tên học phần</td><td>Giảng viên phụ trách</td><td>Khoa</td><td>Khung chương trình</td><td></td></tr></thead>';
            $output .= '<tbody>';
            $stt = 1;

            foreach ($decuong as $v) {
                if ($v->version == $versionHientai) {
                    $linkUrl = (int)$getnamhocHientai < 2020
                        ? url("admincp/quan-ly/nhan-ban-de-cuong/{$v->id_decuong}/{$idKhung}")
                        : url("admincp/quan-ly/nhan-ban-de-cuong-moi/{$v->id_decuong}/{$idKhung}");
                    $output .= '<tr><td>' . $stt++ . "</td><td>{$v->mahocphan}</td><td>{$v->tenhocphan}</td><td>{$v->hodem} {$v->ten}</td><td>{$v->tenKhoa}</td><td>{$v->tenkhungchuongtrinh}</td>";
                    $output .= "<td><a href='{$linkUrl}' style='color:#f64e60;'>Chỉnh sửa và nhân bản</a></td></tr>";
                }
            }
            $output .= '</tbody></table>';
        }

        echo $output;
    }
}
