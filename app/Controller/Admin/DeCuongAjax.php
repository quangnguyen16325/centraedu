<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\DeCuongAjaxHandler;
use App\DTO\Admin\DeCuong\SyllabusQueryDTO;
use App\DTO\Admin\DeCuong\CourseLearningOutcomeDTO;

class DeCuongAjax extends AbstractAdminController
{
    protected $handler;

    public function __construct(DeCuongAjaxHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function ajtenhocphan(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchHocPhan($request->input('query'));
        }
    }

    public function ajgiangvienphutrach(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchGiangVien($request->input('query'));
        }
    }

    public function ajgiangvieldaycung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchGiangVienDayCung($request->input('query'), $request->input('id_gvptc'));
        }
    }

    public function ajselectnganh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->getNganhInfo(
                $request->input('id_nganh'),
                $request->input('id_hocphan'),
                $request->input('khungchuongtrinh')
            );
        }
    }

    public function timkiemdecuong(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchDeCuong(SyllabusQueryDTO::fromRequest($request));
        }
    }

    public function timkiemdecuongthemmoi(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchDeCuongThemMoi(SyllabusQueryDTO::fromRequest($request));
        }
    }

    public function update_nganh_so_khop_du_lieu(Request $request)
    {
        if ($request->ajax()) {
            // Note: Handler expects scalar values, ensuring correct inputs from frontend
            echo $this->handler->addMoiLienHeCLOPLO(
                $request->input('id_cdr_chung'),
                $request->input('id_chuandaura'),
                $request->input('mucdo'),
                $request->input('id_hocphan'),
                $request->input('id_khung'),
                $request->input('id_nganh')
            );
        }
    }

    public function update_noidung_cdr_chung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->updateCDRChung($request->input('id'), $request->input('content'));
        }
    }

    public function delete_cdr_chung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->deleteCDRChung($request->input('id'));
        }
    }

    public function add_cdr_chung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->addCDRChung($request->input('id_nganh'), $request->input('content'));
        }
    }

    public function update_nganh_so_khop_du_lieu_cdr(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->editMoiLienHeCLOPLO_CDR($request->input('id_moilienhe'), $request->input('value'));
        }
    }

    public function update_nganh_so_khop_du_lieu_mucdo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->editMoiLienHeCLOPLO_MucDo($request->input('id_moilienhe'), $request->input('value'));
        }
    }

    public function delete_moilienhe(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->deleteMoiLienHeCLOPLO($request->input('id_moilienhe'));
        }
    }

    public function up_khgd(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->moveKHGD(
                $request->input('id_khgd'),
                $request->input('id_hocphan'),
                $request->input('thuochocphan'),
                $request->input('khungchuongtrinh'),
                'up'
            );
        }
    }

    public function down_khgd(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->moveKHGD(
                $request->input('id_khgd'),
                $request->input('id_hocphan'),
                $request->input('thuochocphan'),
                $request->input('khungchuongtrinh'),
                'down'
            );
        }
    }

    public function load_hocphan_khungchuongtrinh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadHocPhanKhungChuongTrinh(
                $request->input('hocky'),
                $request->input('id_khung')
            );
        }
    }

    public function ajtenhocphan_kct(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchHocPhanKCT($request->input('query'));
        }
    }

    public function add_moiquanhe_hocphan(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->addMoiQuanHeHocPhan(
                $request->input('tenmoiquanhe'),
                $request->input('id_hocphan'),
                $request->input('id_khung'),
                $request->input('id_hocphan_add')
            );
        }
    }

    public function load_moiquanhe_hocphan(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadMoiQuanHeHocPhan(
                $request->input('id_hocphan'),
                $request->input('id_khung')
            );
        }
    }

    public function delete_moiquanhe_hocphan(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->deleteMoiQuanHeHocPhan(
                $request->input('tenmoiquanhe'),
                $request->input('id_hocphan'),
                $request->input('id_khung'),
                $request->input('id_hocphan_delete')
            );
        }
    }

    public function up_kct_hp(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->moveKCT($request->input('id_kct_hp'), $request->input('id_khung'), 'up');
        }
    }

    public function down_kct_hp(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->moveKCT($request->input('id_kct_hp'), $request->input('id_khung'), 'down');
        }
    }

    public function load_decuong_khungchuongtrinh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->getDeCuongKCT($request->input('id_decuong'));
        }
    }

    public function load_nhanban_decuong_khungchuongtrinh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->getNhanBanDeCuongKCT($request->input('id_hocphan'), $request->input('id_khung'));
        }
    }

    public function addclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->addCLO(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function loadclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->getCLOList(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function editclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->editCLO(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function deleteclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->deleteCLO(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function load_list_khoiluongkienthuc(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadListKLKT();
        }
    }

    public function load_khoiluongkienthuc_cuakhung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadKLKTCuaKhung($request->input('id_khung'));
        }
    }

    public function load_khoiluongkienthuc_cuakhung_theonhom(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadHocPhanKhungChuongTrinhTheoNhom($request->input('id_khung'));
        }
    }

    public function load_khoiluongkienthucchuyennganh_cuakhung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadKLKTChuyenNganhCuaKhung($request->input('id_khung'));
        }
    }

    public function add_khoiluongkienthuc_cuakhung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->addKLKTCuaKhung($request->input('id_khung'), $request->input('id_klkt'));
        }
    }

    public function capnhat_khoiluongkienthuc_cuakhung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->updateKLKTCuaKhung(
                $request->input('id_khung'),
                $request->input('id_klkt'),
                $request->input('field'),
                $request->input('value')
            );
        }
    }

    public function delete_khoiluongkienthuc_cuakhung(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->deleteKLKTCuaKhung($request->input('id_khung'), $request->input('id_klkt'));
        }
    }

    public function delete_khoiluongkienthucchuyennganh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->deleteKLKTChuyenNganh($request->input('id'));
        }
    }

    public function load_danhsachhocphan_khoiluongkienthuc(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadDSHocPhanKLKT($request->input('id_khung'), $request->input('id_klkt'));
        }
    }

    public function load_danhsachhocphan_khoiluongkienthuc_chuyennganh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadDSHocPhanKLKTChuyenNganh(
                $request->input('id_khung'),
                $request->input('id_klkt'),
                $request->input('id_chuyennganh')
            );
        }
    }

    public function load_danhsachhocphan_chuathem_khoiluongkienthuc(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadListKLKTChuaThem($request->input('id_khung'), $request->input('id_hocphan'));
        }
    }

    public function load_them_khoiluongkienthuc_hocphan(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadThemKLKTHocPhan($request->input('id_khung'), $request->input('id_hocphan'));
        }
    }

    public function them_khoiluongkienthuc_hocphan(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->themKLKTHocPhan(
                $request->input('id_khung'),
                $request->input('id_hocphan'),
                $request->input('id_klkt_them')
            );
        }
    }

    public function get_hocphan_kcthp(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->searchHocPhan($request->input('query'));
        }
    }

    public function them_khoiluongkienthucchuyennganh(Request $request)
    {
        $this->handler->themKLKTChuyenNganh($request->input('idkhung'), $request->input('ten'));

        return redirect()->back();
    }

    public function khoiluongkienthuc_chuyennganh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->loadKLKTChuyenNganhOptions(
                $request->input('id_khung'),
                $request->input('id_hocphan_clicked')
            );
        }
    }

    public function sua_khoiluongkienthuc_chuyennganh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->handler->updateKLKTChuyenNganhHocPhan(
                $request->input('id_khung'),
                $request->input('id_hocphan'),
                $request->input('id_klkt_sua')
            );
        }
    }
}
