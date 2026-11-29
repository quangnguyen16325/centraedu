<?php

namespace App\Controller\KhaoThi;

use Illuminate\Http\Request;
use App\Controller\Base\AbstractKhaoThiController;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Handler\KhaoThi\DeCuongHandler;
use App\DTO\KhaoThi\CourseOutlineDTO;
use App\DTO\KhaoThi\GradingPlanDTO;
use App\DTO\KhaoThi\TeachingPlanDTO;
use App\DTO\KhaoThi\TeachingPlanThugonDTO;

class DeCuongController extends AbstractKhaoThiController
{
    private $handler;

    public function __construct(DeCuongHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function danhsachdecuongthem($idKhungchuongtrinh)
    {
        $data = $this->handler->getCurriculumAddData($idKhungchuongtrinh);

        return view('khaothi.decuongchitiet.danhsach_decuong_them', $data);
    }

    public function chinhsuathemmoi($idDecuong)
    {
        $data = $this->handler->getDecuongEditBaseData($idDecuong);
        $data['id_decuong_hientai'] = $idDecuong;
        $data['khungchuongtrinhhientai'] = $data['all_decuong']->khungchuongtrinh;

        return view('khaothi.decuongchitiet.chinhsua_themmoi', $data);
    }

    public function insert_chinhsuathemmoi(Request $request)
    {
        $dto = CourseOutlineDTO::fromRequest($request);
        $result = $this->handler->createFromExisting($dto);

        if (!$result) {
            return Redirect::to('/admincp/decuong/danh-sach-de-cuong/0/146');
        }

        return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $dto->khungchuongtrinh);
    }

    public function themdecuong()
    {
        $data = $this->handler->getCurriculumCreateData();

        return view('khaothi.decuongchitiet.them_decuong', $data);
    }

    public function editdecuong($idDecuong)
    {
        $data = $this->handler->getDecuongEditBaseData($idDecuong);

        return view('khaothi.decuongchitiet.sua_decuong', $data);
    }

    public function danhsachdecuong($idKhoa, $khungchuongtrinh)
    {
        $data = $this->handler->getDecuongListData($idKhoa, $khungchuongtrinh);

        return view('khaothi.decuongchitiet.danhsach_decuong', $data);
    }

    public function tao_decuong(Request $request)
    {
        $dto = CourseOutlineDTO::fromRequest($request);
        $result = $this->handler->create($dto);

        if (!$result) {
            return Redirect::to('/admincp/decuong/danh-sach-de-cuong/0/146');
        }

        return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $dto->khungchuongtrinh);
    }

    public function sua_decuong($idDecuong, Request $request)
    {
        $dto = CourseOutlineDTO::fromRequest($request);
        $result = $this->handler->update($idDecuong, $dto);

        if (!$result) {
            Session::put('response_faild', 'Chỉnh sửa thất bại !!! Đề cương chỉnh sửa đã tồn tại');

            return Redirect::to('/admincp/decuong/danh-sach-de-cuong/0/146');
        }

        Session::put('response_succ', 'Chỉnh sửa thành công');

        return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $dto->khungchuongtrinh);
    }

    public function xoa_decuong($idDecuong)
    {
        $this->handler->delete($idDecuong);

        return Redirect::to('admincp/decuong/danh-sach-de-cuong/0');
    }

    public function xem_de_cuong($idDecuong)
    {
        $data = $this->handler->getDecuongViewData($idDecuong);

        return view('khaothi.decuongchitiet.xem_de_cuong', $data);
    }

    public function cau_truc_ct_dt()
    {
        return view('pages_2.cau_truc_chuong_trinh_dt');
    }

    public function danh_gia_hoc_phan($idDecuong)
    {
        $data = $this->handler->getGradingPlan($idDecuong);
        $data['id_decuong'] = $idDecuong;

        return view('khaothi.decuongchitiet.danh_gia_hoc_phan', $data);
    }

    public function insert_danh_gia_hoc_phan($idDecuong, Request $request)
    {
        $dto = GradingPlanDTO::fromRequest($request);
        $khungchuongtrinh = $this->handler->storeGradingPlan($idDecuong, $dto);

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function edit_danh_gia_hoc_phan($idDecuong)
    {
        $data = $this->handler->getEditGradingPlan($idDecuong);
        $data['id_decuong'] = $idDecuong;

        return view('khaothi.decuongchitiet.sua_danh_gia_hoc_phan', $data);
    }

    public function insert_edit_danh_gia_hoc_phan($idDecuong, Request $request)
    {
        $dto = GradingPlanDTO::fromRequest($request);
        $khungchuongtrinh = $this->handler->updateGradingPlan($idDecuong, $dto);

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function ke_hoach_giang_day($idDecuong)
    {
        $data = $this->handler->getTeachingPlan($idDecuong);
        $data['id_decuong'] = $idDecuong;

        return view('khaothi.decuongchitiet.ke_hoach_giang_day', $data);
    }

    public function insert_ke_hoach_giang_day($idDecuong, Request $request)
    {
        $dto = TeachingPlanDTO::fromRequest($request);
        $khungchuongtrinh = $this->handler->storeTeachingPlan($idDecuong, $dto);

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function edit_ke_hoach_giang_day($idDecuong)
    {
        $data = $this->handler->getEditTeachingPlan($idDecuong);
        $data['id_decuong'] = $idDecuong;

        return view('khaothi.decuongchitiet.sua_ke_hoach_giang_day', $data);
    }

    public function insert_edit_ke_hoach_giang_day($idDecuong, Request $request)
    {
        $dto = TeachingPlanDTO::fromRequest($request);
        $khungchuongtrinh = $this->handler->updateTeachingPlan($idDecuong, $dto);

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function mo_ta_ct_dt()
    {
        $idNganh = 1;
        $data = $this->handler->getProgramDescriptionData($idNganh);

        return view('pages_2.mo_ta_chuong_trinh_dao_tao', $data);
    }

    public function chuan_dau_ra_chung($idNganh)
    {
        $data = $this->handler->getPLOData($idNganh);

        return view('khaothi.decuongchitiet.chuan_dau_ra_chung', $data);
    }

    public function khungchuongtrinh($idKhungchuongtrinh)
    {
        $data = $this->handler->getCurriculumSummaryData($idKhungchuongtrinh);

        return view('khaothi.decuongchitiet.khung_chuong_trinh', $data);
    }

    public function khgd_khungchuongtrinh($idKhungchuongtrinh)
    {
        $data = $this->handler->getCurriculumTeachingPlanData($idKhungchuongtrinh);

        return view('khaothi.decuongchitiet.khgd_khungchuongtrinh', $data);
    }

    public function khungchuongtrinhhocphan($idKhungchuongtrinh)
    {
        $data = $this->handler->getCurriculumCourseListData($idKhungchuongtrinh);

        return view('khaothi.decuongchitiet.khung_chuong_trinh_hoc_phan', $data);
    }

    public function themhocphankhungchuongtrinh(Request $req)
    {
        $allKhungchuongtrinh = $this->handler->getAllKhungChuongTrinh();

        return view('khaothi.decuongchitiet.them_hocphan_khungchuongtrinh')
            ->with('id', $req->id)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh);
    }

    public function insert_themhocphankhungchuongtrinh(Request $req)
    {
        $result = $this->handler->storeHocPhanKCT($req);

        if (!$result) {
            Session::put('response_faild', 'Thêm thất bại! Học phần đã tồn tại trong khung chương trình.');

            return Redirect::back();
        }

        Session::put('response_succ', 'Thêm học phần thành công');

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $result);
    }

    public function suahocphankhungchuongtrinh($idKctHp)
    {
        $data = $this->handler->getEditHocPhanKCT($idKctHp);
        $data['id_kct_hp'] = $idKctHp;

        return view('khaothi.decuongchitiet.sua_hocphan_khungchuongtrinh', $data);
    }

    public function insert_suahocphankhungchuongtrinh($idKctHp, Request $request)
    {
        $this->handler->updateHocPhanKCT($idKctHp, $request);

        Session::put('response_succ', 'Chỉnh sửa học phần thành công');

        return Redirect::back();
    }

    public function xoahocphankhungchuongtrinh($idKctHp, $idKhung)
    {
        $this->handler->deleteHocPhanKCT($idKctHp, $idKhung);

        Session::put('response_succ', 'Xóa học phần khung chương trình thành công');

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $idKhung);
    }

    public function them_kehoachgiangday_thugon($idHocphan, $idKhung)
    {
        $hocphan = $this->handler->getHocPhanInfo($idHocphan);
        $khung = $this->handler->getKhungInfo($idKhung);

        $tenHocphan = $hocphan->tenhocphan;
        $tenKhungchuongtrinh = $khung->tenkhungchuongtrinh;

        return view('khaothi.decuongchitiet.them_kehoachgiangday_thugon')
            ->with('id_hocphan', $idHocphan)
            ->with('id_khung', $idKhung)
            ->with('ten_hocphan', $tenHocphan)
            ->with('ten_khungchuongtrinh', $tenKhungchuongtrinh);
    }

    public function insert_them_kehoachgiangday_thugon(Request $request)
    {
        $dto = TeachingPlanThugonDTO::fromRequest($request);
        $idKhung = $this->handler->storeTeachingPlanThugon($dto);

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $idKhung);
    }

    public function sua_kehoachgiangday_thugon($idHocphan, $idKhung)
    {
        $data = $this->handler->getEditTeachingPlanThugon($idHocphan, $idKhung);

        return view('khaothi.decuongchitiet.sua_kehoachgiangday_thugon', $data);
    }

    public function insert_sua_kehoachgiangday_thugon(Request $request)
    {
        $dto = TeachingPlanThugonDTO::fromRequest($request);
        $idKhung = $this->handler->updateTeachingPlanThugon($dto);

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $idKhung);
    }

    public function khoikienthuc($idKhung)
    {
        $data = $this->handler->getKnowledgeBlocks($idKhung);

        return view('khaothi.decuongchitiet.khoikienthuc', $data);
    }

    public function matran_chuandaura($idKhungchuongtrinh)
    {
        $data = $this->handler->getMatrix($idKhungchuongtrinh);

        return view('khaothi.decuongchitiet.matran_chuandaura', $data);
    }

    public function thongkekhung()
    {
        $data = $this->handler->getStatistics();

        return view('khaothi.decuongchitiet.thongkekhung', $data);
    }

    public function thongkekhungchitiet($idKhungchuongtrinh)
    {
        $data = $this->handler->getStatisticsDetail($idKhungchuongtrinh);

        return view('khaothi.decuongchitiet.thongkekhungchitiet', $data);
    }
}
