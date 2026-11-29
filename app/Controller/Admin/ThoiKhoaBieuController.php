<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\ThoiKhoaBieuHandler;
use Illuminate\Http\Request;
use App\Helpers\NamHocHelper;
use App\Helpers\Helper;
use App\Handler\SharedHandler;
use App\DTO\Admin\Timetable\TimetableFilterDTO;

class ThoiKhoaBieuController extends AbstractAdminController
{
    private $handler;

    private SharedHandler $sharedHandler;

    public function __construct(ThoiKhoaBieuHandler $handler, SharedHandler $sharedHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->sharedHandler = $sharedHandler;
    }

    public function getTKBToanKhoa(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->getGiangVienOrRedirect();

        if (null == $ttGv) {
            return redirect()->to('/gv/');
        }

        $namhoc = $this->handler->getAcademicYears();
        $nhHienhanh = NamHocHelper::getPreferredNamHoc($req->namhoc, $req->hocky);

        $dto = TimetableFilterDTO::fromRequest($req);
        $dsLophp = $this->handler->buildScheduleQuery($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        $doan_ids = $this->handler->getCachedDoanIds();
        $gdtc_ids = [8, 18, 33, 50];
        [$trongso_map, $sv_count_map] = $this->handler->loadTimetableClassMetrics($dsLophp);

        $subjectIds = $this->handler->getCachedSubjectIds();
        $namhoc2 = $this->handler->getCurrentTermStartDates();

        return view('admincp.thoikhoabieu.tkb_toankhoa', compact('ttGv', 'dsLophp', 'nhHienhanh', 'namhoc', 'namhoc2', 'doan_ids', 'gdtc_ids', 'trongso_map', 'sv_count_map') + $subjectIds);
    }

    public function getTKBNMN(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->handler->getTeacherByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            /** @var \App\Entity\User $user */
            $user = \Illuminate\Support\Facades\Auth::user();
            $ttGv = $this->handler->getTeacherByUsername($user->username);
        }

        $namhoc = $this->handler->getAcademicYears();
        $nhHienhanh = NamHocHelper::getPreferredNamHoc($req->namhoc, $req->hocky);

        $dto = TimetableFilterDTO::fromRequest($req);
        $dsLophp = $this->handler->buildScheduleQuery($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : [], 'tuan');

        $doan_ids = $this->handler->getCachedDoanIds();
        $gdtc_ids = [8, 18, 33, 50];
        [$trongso_map, $sv_count_map] = $this->handler->loadTimetableClassMetrics($dsLophp);

        $hp_map = [];

        if ('' != $req->lhp_id) {
            $hp = $this->handler->getSubClassesByParentLhpId($req->lhp_id);

            if (count($hp) > 0) {
                $hp_map[$req->lhp_id] = $hp;
            }
        }

        return view('admincp.thoikhoabieu.tkb_nmn', compact('req', 'ttGv', 'dsLophp', 'nhHienhanh', 'namhoc', 'doan_ids', 'gdtc_ids', 'trongso_map', 'sv_count_map', 'hp_map'));
    }

    public function getTKBLopChuNhiem(Request $req)
    {
        if (null == session()->get('emailadmin') && '' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $ttGv = $this->getGiangVienOrRedirect();

        if (null == $ttGv) {
            return redirect()->to('/gv/');
        }

        $namhoc = $this->handler->getAcademicYears();
        $nhHienhanh = NamHocHelper::getPreferredNamHoc($req->namhoc, $req->hocky);
        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');

        $dto = TimetableFilterDTO::fromRequest($req);
        $dto->hocphanId = 166;
        $dto->khoa = $khoa;

        $dsLophp = $this->handler->buildScheduleQuery($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        $doan_ids = $this->handler->getCachedDoanIds();
        $gdtc_ids = [8, 18, 33, 50];
        [$trongso_map, $sv_count_map] = $this->handler->loadTimetableClassMetrics($dsLophp);

        return view('admincp.thoikhoabieu.tkb_chunhiem', compact('ttGv', 'dsLophp', 'nhHienhanh', 'namhoc', 'doan_ids', 'gdtc_ids', 'trongso_map', 'sv_count_map'));
    }

    public function getTKBSeminar(Request $req)
    {
        if (null == session()->get('emailadmin') && '' == session()->get('emailphutrach')) {
            return redirect()->to('/admincp');
        }

        $ttGv = $this->getGiangVienOrRedirect();

        if (null == $ttGv) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getAcademicYears();
        $nhHienhanh = NamHocHelper::getPreferredNamHoc($req->namhoc, $req->hocky);
        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');

        $dto = TimetableFilterDTO::fromRequest($req);
        $dto->hocphanId = 167;
        $dto->khoa = $khoa;

        $dsLophp = $this->handler->buildScheduleQuery($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        $doan_ids = $this->handler->getCachedDoanIds();
        $gdtc_ids = [8, 18, 33, 50];
        [$trongso_map, $sv_count_map] = $this->handler->loadTimetableClassMetrics($dsLophp);

        return view('admincp.thoikhoabieu.tkb_seminar', compact('ttGv', 'dsLophp', 'nhHienhanh', 'namhoc', 'doan_ids', 'gdtc_ids', 'trongso_map', 'sv_count_map'));
    }

    public function getTKBGV(Request $req)
    {
        if (null == session()->get('emailadmin') && '' == session()->get('emailphutrach')) {
            return redirect()->to('/admincp');
        }

        $ttGv = $this->getGiangVienOrRedirect();

        $namhoc = $this->handler->getAcademicYears();
        $nhHienhanh = NamHocHelper::getPreferredNamHoc($req->namhoc, $req->hocky);
        $hk = $req->hocky;
        $nh = $req->namhoc;
        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');

        $dto = TimetableFilterDTO::fromRequest($req);
        $dto->khoa = $khoa;

        $dsLophp = $this->handler->buildScheduleQueryWithGvId($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        // Get make-up class data
        $today = $this->handler->translateDay(date('D'));
        $baobu2 = $this->handler->getMakeupClassData($khoa, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        foreach ($baobu2 as $b) {
            $b->thu = $today;
            $b->tuan = 44;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);
            $b->tenlop = 'HỌC BÙ<br/>' . $b->tenlop;
            $dsLophp[] = $b;
        }

        $gvs = $this->handler->extractUniqueGVs($dsLophp);

        $filterEmpty = $req->filter_empty ?? 0;

        if (1 == $filterEmpty) {
            $tuanhientai = isset($_GET['tuan']) ? $_GET['tuan'] : $this->handler->getCurrentWeek();

            $gvsWithClasses = [];

            foreach ($dsLophp as $item) {
                $tuans = Helper::convert_tuan($item->tuan);

                if (false !== strpos(',' . $tuans . ',', ',' . $tuanhientai . ',')) {
                    $gvKey = $item->id_gv . '_' . $item->hodem . ' ' . $item->ten;

                    if (!in_array($gvKey, $gvsWithClasses)) {
                        $gvsWithClasses[] = $gvKey;
                    }
                }
            }
            $gvs = $gvsWithClasses;
        }

        return view('admincp.thoikhoabieu.tkb_gv', compact('ttGv', 'gvs', 'dsLophp', 'nhHienhanh', 'namhoc', 'hk', 'nh', 'filterEmpty'));
    }

    public function getTinhHinhPhongMay(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->handler->getTeacherByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            /** @var \App\Entity\User $user */
            $user = \Illuminate\Support\Facades\Auth::user();
            $ttGv = $this->handler->getTeacherByUsername($user->username);
        }

        $namhoc = $this->handler->getAcademicYears();
        $nhHienhanh = NamHocHelper::getPreferredNamHoc($req->namhoc, $req->hocky);

        $dto = TimetableFilterDTO::fromRequest($req);
        $dsLophpRaw = $this->handler->buildScheduleQueryWithGvId($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
        $dsLophp = $dsLophpRaw; // For extractUniqueGVs
        $gvs = $this->handler->extractUniqueGVs($dsLophp);

        $roomStatus = $this->handler->getRoomStatusData($dto, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
        $phong = $roomStatus['phong'];
        $phong_map = $roomStatus['phong_map'];
        $weekday = $roomStatus['weekday'];

        return view('admincp.thoikhoabieu.cosovatchat.tinhhinhphongmay', compact('ttGv', 'gvs', 'dsLophp', 'nhHienhanh', 'namhoc', 'phong', 'phong_map', 'weekday', 'req'));
    }

    public function getNoiDungGiangDay($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->getGiangVienOrRedirect();

        $nhHienhanh = $this->handler->getCurrentAcademicYear();

        if (session()->get('hocky')) {
            if ($nhHienhanh) {
                $nhHienhanh->hocky = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if ($nhHienhanh) {
                $nhHienhanh->id = session()->get('namhoc');
            }
        }

        $data = $this->handler->getNoiDungGiangDayData($id);

        if (null === $data) {
            return redirect()->to('/admincp/thoi-khoa-bieu');
        }

        $preloadedData = $this->sharedHandler->getNoiDungGiangDayPreloadedData($data['lophp'], $nhHienhanh, $data['danhsachchitiet'], $data['lichtrinh'], true);

        return view('admincp.thoikhoabieu.view_noidunggiangday', [
            'danhsachchitiet' => $data['danhsachchitiet'],
            'lichtrinh' => $data['lichtrinh'],
            'nhHienhanh' => $nhHienhanh,
            'lophp' => $data['lophp'],
            'id' => $id,
            'hp' => $data['hp'],
            'tuanhientai' => $data['tuanhientai'],
            'preloadedData' => $preloadedData,
        ]);
    }

    public function checkAttendanceStatus(Request $req)
    {
        $lhpIds = $req->input('lhp_ids');
        $startDate = $req->input('start_date');
        $endDate = $req->input('end_date');

        if (empty($lhpIds) || empty($startDate) || empty($endDate)) {
            return response()->json([]);
        }

        return response()->json($this->handler->checkAttendanceStatus($lhpIds, $startDate, $endDate));
    }

    /**
     * Resolve the current teacher from session email or authenticated username.
     *
     * @return mixed
     */
    private function getGiangVienOrRedirect()
    {
        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->handler->getTeacherByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return null;
            }

            return $ttGv;
        }

        $user = \Illuminate\Support\Facades\Auth::user();

        if ($user) {
            $ttGv = $this->handler->getTeacherByUsername($user->username);

            if ($ttGv) {
                return $ttGv;
            }
        }

        return null;
    }
}
