<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\TKBHandler;
use App\Handler\SV\MainHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\DTO\SV\TKBScheduleQueryDTO;
use App\Helpers\CacheHelper;

class TKBController extends AbstractSVController
{
    protected TKBHandler $handler;
    protected MainHandler $mainHandler;

    public function __construct(TKBHandler $handler, MainHandler $mainHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->mainHandler = $mainHandler;
    }

    public function getTKB(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            $redirectUrl = $this->handler->handleNonVkuStudentRedirect($email);

            return redirect()->to($redirectUrl);
        }

        $data = $this->handler->prepareTkbViewData($req, $ttSv);

        return view('sv.thoikhoabieu.sv_tkb', $data);
    }

    public function getFullTKB(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dto = TKBScheduleQueryDTO::fromRequest($request);
        $term = $this->handler->applySessionOverrides($dto);
        // Special case: if no explicit DTO values but exists in settings table
        $select = $this->handler->getHocKyHienHanhSetting($email);

        if (count($select) > 0 && !$request->has('namhoc') && !$request->has('hocky')) {
            $term['id'] = $select[0]->namhoc;
            $term['hocky'] = $select[0]->hocky;
        }

        $nhHienhanh2 = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);
        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );

        $doan = $this->handler->getStringDoan();
        $doanValue2 = explode(',', $doan->values ?? '');

        $lophocphan = $this->handler->getTKBFull($ttSv['masv'], $term['id'], $term['hocky'], $doanValue2, false);
        $lopdoan = $this->handler->getTKBFull($ttSv['masv'], $term['id'], $term['hocky'], $doanValue2, true);

        if (1 == $term['hocky'] && $tuanhientai >= 21) {
            $lophocphan = $lophocphan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 2, $doanValue2, false));
            $lopdoan = $lopdoan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 2, $doanValue2, true));
        }

        if (2 == $term['hocky']) {
            $lophocphan = $lophocphan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 3, $doanValue2, false));
            $lopdoan = $lopdoan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 3, $doanValue2, true));
        }

        $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $baonghi2 = $this->handler->getBaoNghi($term['id'], $term['hocky'], $ngaythu2, $ngaythu7);

        if (2 == $term['hocky']) {
            $baonghi3 = $this->handler->getBaoNghi($term['id'], 1, $ngaythu2, $ngaythu7);
            $baonghi2 = array_merge($baonghi2, $baonghi3);
        }

        $baonghi = [];

        foreach ($baonghi2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $baonghi[] = $b;
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> NGHỈ HỌC <br/>" . $l->tenlop;
                }
            }
        }

        $baobu2 = $this->handler->getBaoBuFull($term['id'], $term['hocky'], $ngaythu2, $ngaythu7);

        if (2 == $term['hocky']) {
            $baobu3 = $this->handler->getBaoBuFull($term['id'], 3, $ngaythu2, $ngaythu7);
            $baobu2 = array_merge($baobu3, $baobu2);
        }

        $baobu = [];
        $monbitrung = [];
        $arrayId = [];

        foreach ($baobu2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $dayofweek = date('w', strtotime($b->ngaybaobu));
                    $weekdays = ['CN', 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy'];
                    $b->thu = $weekdays[$dayofweek] ?? '';
                    $b->tuan = $tuanhientai;
                    $b->tiet = str_replace(['-', '->>'], '->', $b->tiet);

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                        $tenphong = $this->handler->getPhongName($b->bid);

                        if ($tenphong) {
                            $b->phong = $tenphong;
                        }
                        $baobu[] = $b;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        foreach ($lophocphan as $key => $l) {
            $l->tuan = Helper::convert_tuan($l->tuan);

            if (1 == $tuanhientai || false === strpos(',' . $l->tuan . ',', ',' . $tuanhientai . ',')) {
                unset($lophocphan[$key]);
                continue;
            }

            if (false !== strpos($l->tenlop, 'NGHỈ HỌC')) {
                unset($lophocphan[$key]);
                continue;
            }
        }

        $trangthai = CacheHelper::get('config/hocphi_khoahethong.json');
        $thoigiankhoa = $trangthai ? strtotime($trangthai[0]->thoigiankhoa) : null;

        $namhoc = (object)$term;

        return view('sv.thoikhoabieu.fulltkb', compact('lophocphan', 'lopdoan', 'ttSv', 'namhoc', 'baonghi', 'baobu', 'monbitrung', 'tuanhientai', 'thoigiankhoa'));
    }

    public function getToanBoTKB(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );

        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->handler->applySessionOverrides($ctx);

        $select = $this->handler->getHocKyHienHanhSetting($email);

        if (count($select) > 0 && !$request->has('namhoc') && !$request->has('hocky')) {
            $term['id'] = $select[0]->namhoc;
            $term['hocky'] = $select[0]->hocky;
        }

        $doan = $this->handler->getStringDoan();
        $doanValue2 = explode(',', $doan->values ?? '');

        $lopdoan = $this->handler->getTKBFull($ttSv['masv'], $term['id'], $term['hocky'], $doanValue2, true);

        if (1 == $term['hocky'] && $tuanhientai >= 21) {
            $lopdoan = $lopdoan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 2, $doanValue2, true));
        }

        if (2 == $term['hocky']) {
            $lopdoan = $lopdoan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 1, $doanValue2, true));
        }

        $namhoc = (object)$term;

        return view('sv.thoikhoabieu.fulltkb_toanbo', compact('lopdoan', 'ttSv', 'namhoc', 'tuanhientai'));
    }

    public function getAjaxTKB(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->handler->applySessionOverrides($ctx);

        $select = $this->handler->getHocKyHienHanhSetting($email);

        if (count($select) > 0 && !$request->has('namhoc') && !$request->has('hocky')) {
            $term['id'] = $select[0]->namhoc;
            $term['hocky'] = $select[0]->hocky;
        }

        $nhHienhanh2 = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);
        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );
        $tuanhientai2 = $tuanhientai;

        $doan = $this->handler->getStringDoan();
        $doanValue2 = explode(',', $doan->values ?? '');

        $lophocphan = $this->handler->getTKBFull($ttSv['masv'], $term['id'], $term['hocky'], $doanValue2, false);
        $lopdoan = $this->handler->getTKBFull($ttSv['masv'], $term['id'], $term['hocky'], $doanValue2, true);

        if (1 == $term['hocky'] && $tuanhientai >= 21) {
            $lophocphan = $lophocphan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 2, $doanValue2, false));
            $lopdoan = $lopdoan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 2, $doanValue2, true));
        }

        if (2 == $term['hocky']) {
            $lophocphan = $lophocphan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 1, $doanValue2, false));
            $lopdoan = $lopdoan->merge($this->handler->getTKBFull($ttSv['masv'], $term['id'], 1, $doanValue2, true));
        }

        // Attach lecturer data from JSON cache
        $cacheGiangvien = $this->mainHandler->getGiangVienConfigs();

        foreach ($cacheGiangvien as $_gv) {
            foreach ($lopdoan as $l) {
                if (isset($l->id_gv) && $_gv->id == $l->id_gv) {
                    $l->hodem = $_gv->hodem;
                    $l->ten = $_gv->ten;
                    $l->chucdanh = $_gv->chucdanh;
                    break;
                }
            }

            foreach ($lophocphan as $l) {
                if (isset($l->id_gv) && $_gv->id == $l->id_gv) {
                    $l->hodem = $_gv->hodem;
                    $l->ten = $_gv->ten;
                    $l->chucdanh = $_gv->chucdanh;
                    break;
                }
            }
        }

        $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $baonghi2 = $this->handler->getBaoNghi($term['id'], $term['hocky'], $ngaythu2, $ngaythu7);

        if (2 == $term['hocky']) {
            $baonghi3 = $this->handler->getBaoNghi($term['id'], 1, $ngaythu2, $ngaythu7);
            $baonghi2 = array_merge($baonghi2, $baonghi3);
        }

        $baonghi = [];
        $baobu = [];
        $monbitrung = [];
        $arrayId = [];

        foreach ($baonghi2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $baonghi[] = $b;
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> NGHỈ HỌC <br/>" . $l->tenlop;
                }
            }
        }

        $baobu2 = $this->handler->getBaoBu($term['id'], $term['hocky'], $ngaythu2, $ngaythu7);

        if (2 == $term['hocky']) {
            $baobu3 = $this->handler->getBaoBu($term['id'], 3, $ngaythu2, $ngaythu7);
            $baobu2 = array_merge($baobu3, $baobu2);
        }

        foreach ($baobu2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $dayofweek = date('w', strtotime($b->ngaybaobu));
                    $weekdays = ['CN', 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy'];
                    $b->thu = $weekdays[$dayofweek] ?? '';
                    $b->tuan = $tuanhientai2;
                    $b->phong = $b->tenphong;
                    $b->tiet = str_replace(['-', '->>'], '->', $b->tiet);

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                        $tenphong = $this->handler->getPhongName($b->bid);

                        if ($tenphong) {
                            $b->phong = $tenphong;
                        }
                        $baobu[] = $b;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        foreach ($lophocphan as $key => $l) {
            $l->tuan = Helper::convert_tuan($l->tuan);

            if (1 == $tuanhientai || false === strpos(',' . $l->tuan . ',', ',' . $tuanhientai . ',')) {
                unset($lophocphan[$key]);
                continue;
            }

            if (false !== strpos($l->tenlop, 'NGHỈ HỌC')) {
                unset($lophocphan[$key]);
                continue;
            }
        }

        return view('sv.thoikhoabieu.sv_tkb_ajax', compact('lophocphan', 'lopdoan', 'baonghi', 'baobu', 'monbitrung', 'email'));
    }

    public function getLopHocPhan(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->handler->applySessionOverrides($ctx);

        $lophocphan = $this->handler->getLopHocPhanQuanLy($ttSv['masv'], $term['id'], $term['hocky']);

        $namhoc = $this->handler->getNamHocByIdAndHocKy($term['id'], $term['hocky']);

        if (!$namhoc) {
            $namhoc = (object)$term;
        }

        return view('sv.lophocphan.quanly', compact('lophocphan', 'ttSv', 'namhoc'));
    }

    public function getLichTrinh(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->handler->applySessionOverrides($ctx);

        $danhsachchitiet = $this->handler->getLichTrinhDetail($id);
        $lophp = $this->handler->getLopHpInfo($id);

        if (empty($lophp)) {
            abort(404);
        }

        $lichtrinh = $this->handler->getLopHpNoidung($lophp[0]->id, $lophp[0]->id_hocphan);
        $hp = $this->handler->getHocPhanInfo($lophp[0]->id_hocphan);

        $masv = session()->get('masv');
        $lessonExams = $this->handler->getPublishedLessonExams($id);

        $examIds = $lessonExams->pluck('id')->toArray();
        $myAttempts = (!empty($examIds) && $masv)
            ? $this->handler->getStudentExamAttempts((string)$masv, $examIds)
            : collect();

        $namhoc = (object)$term;

        return view('sv.lophocphan.lichtrinh', compact('ttSv', 'danhsachchitiet', 'lichtrinh', 'namhoc', 'lophp', 'id', 'hp', 'lessonExams', 'myAttempts'));
    }

    public function getTKBToanKhoa(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $namhocList = $this->handler->getNamHocList();
        $dto = TKBScheduleQueryDTO::fromRequest($req);
        $term = $this->handler->applySessionOverrides($dto);

        $now = getdate();
        $today = date('D');
        $thuMap = ['Mon' => 'Hai', 'Tue' => 'Ba', 'Wed' => 'Tư', 'Thu' => 'Năm', 'Fri' => 'Sáu', 'Sat' => 'Bảy', 'Sun' => 'Chủ nhật'];
        $today = $thuMap[$today] ?? $today;

        $dsLophp = $this->handler->getTKBToanKhoaQuery(
            $dto,
            (string)$dto->thu,
            (string)$dto->giangvien,
            (string)$dto->hocphan,
            (string)$dto->sapxep
        );

        $namhoc = (object)$term;
        $nhHienhanh = $namhoc;

        return view('sv.lophocphan.tkb_full', compact('ttSv', 'dsLophp', 'namhoc', 'namhocList', 'nhHienhanh'));
    }

    public function getLichThi(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dto = TKBScheduleQueryDTO::fromRequest($req);
        $term = $this->handler->applySessionOverrides($dto);

        $select = $this->handler->getHocKyHienHanhSetting($email);

        if (count($select) > 0 && !$req->has('namhoc') && !$req->has('hocky')) {
            $term['id'] = $select[0]->namhoc;
            $term['hocky'] = $select[0]->hocky;
        }

        $lophocphan = $this->handler->getLichThiEnhanced($ttSv['masv'], $term['id'], $term['hocky']);
        $namhocList = $this->handler->getNamHocList();

        $miengiam = [];
        $miengiam_list = $this->handler->getMienGiam($term['id'], $term['hocky']);

        foreach ($miengiam_list as $m) {
            $miengiam[] = $m->masv;
        }

        $giahan = [];
        $giahan_list = $this->handler->getGiaHan($term['id'], $term['hocky']);

        foreach ($giahan_list as $m) {
            $giahan[] = $m->masv;
        }

        $namhoc = (object)$term;

        return view('sv.lichthi.danhsach', compact('ttSv', 'lophocphan', 'namhoc', 'namhocList', 'miengiam', 'giahan'));
    }
}
