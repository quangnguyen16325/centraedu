<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\DiemDTHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\DTO\Admin\Academic\ExamGradeQueryDTO;

class DiemDTController extends AbstractAdminController
{
    private $handler;

    public function __construct(DiemDTHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function xuatDanhsachthi($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getExamListData(ExamGradeQueryDTO::fromRequest(request(), (int)$id));

        return view('admincp.bangdiem.chonbangdiem', $data);
    }

    public function xuatDanhsachthi2($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getExamListData2(ExamGradeQueryDTO::fromRequest(request(), (int)$id));

        return view('admincp.bangdiem.chonbangdiem2', $data);
    }

    public function bangDiemgiuaky($id, Request $Request)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getBangDiemGiuaKy(ExamGradeQueryDTO::fromRequest($Request, (int)$id));

        return view('admincp.bangdiem.dsthi', array_merge($data, [
            'loai' => $Request->loaibangdiem,
            'lopthi' => $Request->lopthi,
            'ngaythi' => $Request->ngaythi,
            'giothi' => $Request->giothi,
            'phongthi' => $Request->phongthi,
            'soluongsv' => $Request->soluongsv,
            'solop' => $Request->solop,
            'Request' => $Request,
        ]));
    }

    public function bangDiemcuoiky($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getBangDiemCuoiKy(ExamGradeQueryDTO::fromRequest(request(), (int)$id));

        return view('admincp.bangdiem.bangdiemcuoiky', $data);
    }

    public function bangDiemcuoiky2($id, Request $Request)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getBangDiemCuoiKy2(ExamGradeQueryDTO::fromRequest($Request, (int)$id));

        // Sync students into exam schedule detail (moved from dsthi.blade.php)
        if ($Request->lichthi_id && $Request->solop && $Request->soluongsv) {
            $this->handler->syncExamStudents(
                $Request->lichthi_id,
                $data['dssvlhp'],
                (int)$Request->solop,
                $Request->soluongsv
            );
            // Re-fetch student list after sync (since syncExamStudents modifies $dssvlhp by reference-like unsetting)
            $data = $this->handler->getBangDiemCuoiKy2(ExamGradeQueryDTO::fromRequest($Request, (int)$id));
        }

        return view('admincp.bangdiem.dsthi', array_merge($data, [
            'loai' => $Request->loaibangdiem,
            'lopthi' => $Request->lopthi,
            'ngaythi' => $Request->ngaythi,
            'giothi' => $Request->giothi,
            'phongthi' => $Request->phongthi,
            'soluongsv' => $Request->soluongsv,
            'solop' => $Request->solop,
            'lichthi' => $Request->lichthi_id,
            'Request' => $Request,
        ]));
    }

    public function indsthi($id, Request $Request)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getExamSchedulePrintData(ExamGradeQueryDTO::fromRequest($Request, (int)$id));

        if (null === $data) {
            abort(404);
        }

        return view('admincp.bangdiem.dsthi_pdf', array_merge($data, ['Request' => $Request]));
    }

    public function indsthiHome($id, Request $Request)
    {
        if (null == $id) {
            exit();
        }
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $data = $this->handler->getExamSchedulePrintData(ExamGradeQueryDTO::fromRequest($Request, (int)$id));

        if (null === $data) {
            exit();
        }

        return view('home.lichthi.dsthi', array_merge($data, ['Request' => $Request]));
    }

    public function xoadanhsach($id, Request $Request)
    {
        $this->handler->deleteExamDetail($id);
        Session::flash('flash_message', 'Đã xóa thành công suất/ca thi');

        return redirect()->back();
    }

    public function rutdanhsach($id, Request $Request)
    {
        $this->handler->removeExamStudents($id);
        Session::flash('flash_message', 'Đã rút thành công suất/ca thi');

        return redirect()->back();
    }
}
