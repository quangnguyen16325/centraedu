<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Handler\GV\NghienCuuKhoaHocHandler;
use App\DTO\GV\Research\JournalArticleDTO;
use App\DTO\GV\Research\ResearchBookDTO;
use App\DTO\GV\Research\ResearchEvidenceDTO;
use App\DTO\GV\Research\ResearchActivityDTO;
use App\DTO\GV\Research\ResearchActionDTO;
use App\DTO\GV\GVAttendanceQueryDTO;

class NghienCuuKhoaHocController extends AbstractGVController
{
    private $handler;

    public function __construct(NghienCuuKhoaHocHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function index(Request $request, $idNamhoc = null)
    {
        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);

        if (null == $idNamhoc) {
            $idNamhoc = $dto->namhoc ?? session()->get('namnckh');
            if (null == $idNamhoc) {
                return redirect()->to('/gv/nckh/');
            }
        }

        $email = session()->get('email');
        $data = $this->handler->getIndexData($idNamhoc, $email, $dto);

        return view('gv.nghiencuukhoahoc.danhmuc_nckh', $data);
    }

    public function ChonNamHocNckhSession(Request $req, $id)
    {
        session()->put('namnckh', $id);

        return redirect()->to('/gv/nckh/');
    }

    public function ChonNamHocNckh()
    {
        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $namnckh = session()->get('namnckh');

        if (null != $namnckh) {
            return Redirect::to('gv/nckh/nghien-cuu-khoa-hoc');
        }

        $allNamhoc = $this->handler->getAllAcademicYears();

        return view('gv.nghiencuukhoahoc.chonnamhoc_nckh')
            ->with('all_namhoc', $allNamhoc);
    }

    public function getListGiangVien(Request $request)
    {
        if ($request->ajax()) {
            $allGv = $this->handler->searchTeachers($request->name_gv);

            $output = '<ul>';

            foreach ($allGv as $valueAllGv) {
                $output .= '<li data-value="' . $valueAllGv->id . '">' . $valueAllGv->chucdanh . '. ' . $valueAllGv->hodem . ' ' . $valueAllGv->ten . '</li>';
            }
            $output .= '</ul>';
            echo $output;
        }
    }

    public function getThemDeTaiNghienCuuKhoaHoc($view, $idHoatdong, $idNamhoc)
    {
        $tenhoatdong = $this->handler->getTopicName($idHoatdong, $idNamhoc);

        $views = [
            1 => 'gv.nghiencuukhoahoc.them_nckh_view_1',
            2 => 'gv.nghiencuukhoahoc.them_nckh_view_2',
            3 => 'gv.nghiencuukhoahoc.them_nckh_view_3',
            4 => 'gv.nghiencuukhoahoc.them_nckh_view_4',
        ];

        if (isset($views[$view])) {
            return view($views[$view])
                ->with('tenhoatdong', $tenhoatdong)
                ->with('id_hoatdong', $idHoatdong)
                ->with('id_namhoc', $idNamhoc);
        }
    }

    public function postThemDeTaiNCKHLoai1(Request $request)
    {
        $namhoc = $this->handler->storeLoai1(JournalArticleDTO::fromRequest($request));

        return Redirect::to('/gv/nckh/nghien-cuu-khoa-hoc/' . $namhoc);
    }

    public function postThemDeTaiNCKHLoai2(Request $request)
    {
        $namhoc = $this->handler->storeLoai2(ResearchBookDTO::fromRequest($request));

        return Redirect::to('/gv/nckh/nghien-cuu-khoa-hoc/' . $namhoc);
    }

    public function postThemDeTaiNCKHLoai3(Request $request)
    {
        $namhoc = $this->handler->storeLoai3(ResearchEvidenceDTO::fromRequest($request));

        return Redirect::to('/gv/nckh/nghien-cuu-khoa-hoc/' . $namhoc);
    }

    public function getSuaDeTaiNCKHLoai1($idHoatdongLoai1, $idNamhoc)
    {
        $data = $this->handler->getEditLoai1Data($idHoatdongLoai1, $idNamhoc);

        return view('gv.nghiencuukhoahoc.sua_nckh_view_1')
            ->with('tenhoatdong', $data['tenhoatdong'])
            ->with('id_hoatdong', $data['hoatdong_loai1']->id_hoatdong)
            ->with('id_namhoc', $data['id_namhoc'])
            ->with('hoatdong_loai1', $data['hoatdong_loai1'])
            ->with('id_hoatdong_loai1', $idHoatdongLoai1);
    }

    public function PostSuaDeTaiNCKHLoai1(Request $request)
    {
        $namhoc = $this->handler->updateLoai1(JournalArticleDTO::fromRequest($request));

        return Redirect::to('/gv/nckh/nghien-cuu-khoa-hoc/' . $namhoc);
    }

    public function getSuaDeTaiNCKHLoai2($idHoatdongLoai2, $idNamhoc)
    {
        $data = $this->handler->getEditLoai2Data($idHoatdongLoai2, $idNamhoc);

        return view('gv.nghiencuukhoahoc.sua_nckh_view_2')
            ->with('tenhoatdong', $data['tenhoatdong'])
            ->with('id_hoatdong', $data['hoatdong_loai2']->id_hoatdong)
            ->with('id_namhoc', $data['id_namhoc'])
            ->with('hoatdong_loai2', $data['hoatdong_loai2'])
            ->with('id_hoatdong_loai2', $idHoatdongLoai2);
    }

    public function PostSuaDeTaiNCKHLoai2(Request $request)
    {
        $namhoc = $this->handler->updateLoai2(ResearchBookDTO::fromRequest($request));

        return Redirect::to('/gv/nckh/nghien-cuu-khoa-hoc/' . $namhoc);
    }

    public function getSuaDeTaiNCKHLoai3($idHoatdongLoai3, $idNamhoc)
    {
        $data = $this->handler->getEditLoai3Data($idHoatdongLoai3, $idNamhoc);

        return view('gv.nghiencuukhoahoc.sua_nckh_view_3')
            ->with('tenhoatdong', $data['tenhoatdong'])
            ->with('id_hoatdong', $data['hoatdong_loai3']->id_hoatdong)
            ->with('id_namhoc', $data['id_namhoc'])
            ->with('hoatdong_loai3', $data['hoatdong_loai3'])
            ->with('id_hoatdong_loai3', $idHoatdongLoai3);
    }

    public function PostSuaDeTaiNCKHLoai3(Request $request)
    {
        $namhoc = $this->handler->updateLoai3(ResearchEvidenceDTO::fromRequest($request));

        return Redirect::to('/gv/nckh/nghien-cuu-khoa-hoc/' . $namhoc);
    }

    public function ChonNamHocQuanLyHoatDongNckh()
    {
        $allNamhoc = $this->handler->getAllAcademicYears();

        return view('gv.nghiencuukhoahoc.chonnamhoc_quanlyhoatdong_nckh')
            ->with('all_namhoc', $allNamhoc);
    }

    public function QuanLyHoatDongNghienCuuKhoaHoc($idNamhoc)
    {
        $data = $this->handler->getActivityManagementData($idNamhoc);

        return view('gv.nghiencuukhoahoc.quanlyhoatdong_nckh', $data);
    }

    public function LoadHoatDongNghienCuuKhoaHoc(Request $request)
    {
        if ($request->ajax()) {
            $allHoatdong = $this->handler->loadActivities($request->id_namhoc);

            $output = '';
            $stt = 1;

            foreach ($allHoatdong as $value) {
                $output .= '<tr class="click-hoatdong" data-value="' . $value->id . '">';
                $output .= '<td>' . $stt++ . '</td>';
                $output .= '<td style="text-align: left;width: 60%;" >' . $value->tenhoatdongnghiencuu . '</td>';
                $output .= '<td>' . $value->diemcongtrinh . '</td>';
                $output .= '<td>' . $value->giokhoahoc . '</td>';
                $output .= '<td>' . $value->loai_hoatdong . '</td>';
                $output .= '</tr>';
            }

            echo $output;
        }
    }

    public function getSuaHoatDongNghienCuuKhoaHoc(Request $request)
    {
        if ($request->ajax()) {
            $hoatdong = $this->handler->getActivityEditData($request->id_hoatdong, $request->id_namhoc);
            echo json_encode($hoatdong);
        }
    }

    public function PostSuaHoatDongNghienCuuKhoaHoc(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->updateHoatDong(ResearchActivityDTO::fromRequest($request));
            echo 'Successfull';
        }
    }

    public function PostThemHoatDongNghienCuuKhoaHoc(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->storeHoatDong(ResearchActivityDTO::fromRequest($request));
            echo 'Successfull';
        }
    }

    public function ChonNamHocThongKeNCKHCuaToi()
    {
        $allNamhoc = $this->handler->getAllAcademicYears();

        return view('gv.nghiencuukhoahoc.chonnamhoc_thongke_nckhcuatoi')
            ->with('all_namhoc', $allNamhoc);
    }

    public function ThongKeNghienCuuKhoaHocCuaToi(Request $request, $idNamhoc = null)
    {
        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);

        if (null == $idNamhoc) {
            $idNamhoc = $dto->namhoc ?? session()->get('namnckh');
            if (null == $idNamhoc) {
                return redirect()->to('/gv/nckh/');
            }
        }

        $email = session()->get('email');
        $data = $this->handler->getStatisticsData($idNamhoc, $email, $dto);

        return view('gv.nghiencuukhoahoc.thongke_nckhcuatoi', $data);
    }

    public function getDuyetNghienCuuKhoaHoc($idNamhoc)
    {
        $data = $this->handler->getApprovalPageData($idNamhoc);

        return view('gv.nghiencuukhoahoc.duyet_nckh', $data);
    }

    public function getGuiXetDuyetNCKH(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->submitForApproval(ResearchActionDTO::fromRequest($request));
            echo 'Successfull';
        }
    }

    public function getDuyetNCKHChiTiet($idTacgia, $idNamhoc)
    {
        $data = $this->handler->getApprovalDetailPageData($idTacgia, $idNamhoc);

        return view('gv.nghiencuukhoahoc.duyet_nckh_chitiet', $data);
    }

    public function getXetDuyetNCKH(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->approveTopic(ResearchActionDTO::fromRequest($request));
            echo 'Successfull';
        }
    }

    public function getChoDuyetNCKH(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->revertToPending(ResearchActionDTO::fromRequest($request));
            echo 'Successfull';
        }
    }

    public function getSuaDuyetNCKH(Request $request)
    {
        if ($request->ajax()) {
            $this->handler->requestEditTopic(ResearchActionDTO::fromRequest($request));
            echo 'Successfull';
        }
    }

    public function getXemNoiDungSuaDuyetNCKH(Request $request)
    {
        if ($request->ajax()) {
            $allNoidungSua = $this->handler->getEditContent(ResearchActionDTO::fromRequest($request));

            $output = '';
            $stt = 1;

            foreach ($allNoidungSua as $value) {
                $output .= '<p> Nội dung cần sửa ' . $stt++ . '</p>';
                $output .= '<textarea disabled="true">';
                $output .= $value->noidung_sua;
                $output .= '</textarea>';
            }

            echo $output;
        }
    }
}
