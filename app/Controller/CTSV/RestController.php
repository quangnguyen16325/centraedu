<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Handler\CTSV\RestHandler;

class RestController extends AbstractCTSVController
{
    protected $handler;

    public function __construct(RestHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDiem(Request $request)
    {
        $diem = $this->handler->getGrade($request->namhoc, $request->hocky, $request->masv, 'diemTB4');

        return response()->json($diem, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDiemT4(Request $request)
    {
        $diem = $this->handler->getGrade($request->namhoc, $request->hocky, $request->masv, 'diemTB4');

        return response()->json($diem, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDiemT10(Request $request)
    {
        $diem = $this->handler->getGrade($request->namhoc, $request->hocky, $request->masv, 'diemTB10');

        return response()->json($diem, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getListGVCN()
    {
        $lopsh = $this->handler->getClassList();

        return response()->json($lopsh, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getListDSSVLSH($id)
    {
        $dssvlsh = $this->handler->getListDSSVLSH($id);

        return response()->json($dssvlsh, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getFullSV()
    {
        $ds = $this->handler->getFullSV();

        return response()->json($ds, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getGVCNInfo($id)
    {
        $info = $this->handler->getTeacherInfo($id);

        if (null === $info) {
            return response()->json(null, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
        }

        return response()->json($info, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDetailSV($email)
    {
        $item = $this->handler->getStudentDetail($email);

        if (null == $item) {
            exit();
        }

        return response()->json($item, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDetailSV2($masv)
    {
        $item = $this->handler->getStudentDetailByMasv($masv);

        if (null == $item) {
            exit();
        }

        return response()->json($item, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getNamHocHocKy()
    {
        $namhoc = $this->handler->getNamHocHocKy();

        return response()->json($namhoc, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getNamHoc(Request $request)
    {
        $nhHienhanh = $this->handler->getNamHocList();

        return response()->json($nhHienhanh, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getTkbNgay(Request $req, $masv)
    {
        $data = $this->handler->getDailySchedule($masv);

        return response()->json($data, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getTkb(Request $req, $masv)
    {
        $lophocphan = $this->handler->getTKB($masv, $req->tuan);

        return response()->json($lophocphan, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getTkbTuan(Request $request, $masv)
    {
        $namhoc = $this->handler->getCurrentAcademicYearForUser(session()->get('email'));

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );

        $lophocphan2 = $this->handler->getWeeklySchedule($masv, $namhoc->id, $namhoc->hocky, $tuanhientai);

        return response()->json($lophocphan2, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function insertAPI(Request $req, $masv, $userId)
    {
        $insert = $this->handler->registerZaloConnection($masv, $userId);

        return response()->json($insert, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function updateAPI(Request $req, $masv, $userId)
    {
        $insert = $this->handler->registerZaloConnection($masv, $userId);

        return response()->json($insert, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getHocVu(Request $req, $masv)
    {
        $hocvu = $this->handler->getAcademicSummary($masv);

        return response()->json($hocvu, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function checkMaSV(Request $req, $zaloId)
    {
        $masv = $this->handler->checkMaSVByZaloID($zaloId);

        if (null == $masv) {
            exit();
        }

        return response()->json($masv, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function checkPhone(Request $req, $phone)
    {
        $siso = $this->handler->checkStudentByPhone($phone);

        return response()->json($siso, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getHocPhi(Request $req, $masv)
    {
        $result = $this->handler->getTuition($masv);

        if (null === $result) {
            exit();
        }

        return response()->json($result, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getTinTuc(Request $req)
    {
        $result = $this->handler->getNews($req->r);

        if (null === $result) {
            return response()->json(null, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
        }

        return response()->json($result, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getTinTucChiTiet(Request $req, $id)
    {
        $cms = $this->handler->getNewsDetail($id);

        if (null === $cms) {
            exit();
        }

        return response()->json($cms, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDoAn(Request $req, $masv)
    {
        $dsLophp = $this->handler->getProjectList($masv, $req->namhoc, $req->hocky);

        return response()->json($dsLophp, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDoAnTatCa(Request $request, $masv)
    {
        $dsLophp = $this->handler->getProjectList($masv, null, null, true);

        return response()->json($dsLophp, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDoAnChiTiet(Request $req, $masv)
    {
        $dsLophp = $this->handler->getProjectList($masv, $req->namhoc, $req->hocky);

        return response()->json($dsLophp, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDanhBaSinhVien(Request $request, $masv)
    {
        $db = $this->handler->getStudentContactList($masv);

        return response()->json($db, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDanhBaGiangVien(Request $request)
    {
        $ttGv = $this->handler->getTeacherContactList();

        return response()->json($ttGv, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getHocTap(Request $request, $masv)
    {
        $diem = $this->handler->getHocTap($masv);

        return response()->json($diem, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getDaNop(Request $request, $masv)
    {
        $hoadonlist = $this->handler->getPaidTuitionDetails($masv);

        return response()->json($hoadonlist, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getLichTrinh(Request $request, $id)
    {
        $lichtrinh = $this->handler->getScheduleContent($id);

        if (null === $lichtrinh) {
            exit();
        }

        return response()->json($lichtrinh, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function getLichTrinh2(Request $request, $id)
    {
        $danhsachchitiet = $this->handler->getScheduleDetailsWithAttendance($id);

        return response()->json($danhsachchitiet, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }

    public function login(Request $req)
    {
        $result = $this->handler->checkLogin($req->email);

        return response()->json($result, 200, ['Content-Type' => 'application/json;charset=UTF-8', 'Charset' => 'utf-8'], JSON_UNESCAPED_UNICODE);
    }
}
