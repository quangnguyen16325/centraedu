<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\GV\DiemdanhHandler;
use App\Handler\SharedHandler;
use App\DTO\GV\AttendanceRecordDTO;
use App\DTO\GV\GVAttendanceQueryDTO;

class DiemdanhController extends AbstractGVController
{
    protected $handler;

    private SharedHandler $sharedHandler;

    public function __construct(DiemdanhHandler $handler, SharedHandler $sharedHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->sharedHandler = $sharedHandler;
    }

    public function getLophocphan(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $weekOverride = $dto->tuan;
        $data = $this->handler->getScheduleWithAttendance($weekOverride, $dto);

        if (isset($data['logout'])) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['namhoc'] = $data['academicYears'];
        $data['nhHienhanh'] = $data['currentTerm'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['baonghi'] = $data['leaveList'];
        $data['baobu'] = $data['makeupList'];
        $data['tuanhientai'] = $data['currentWeek'];
        $data['namhh'] = $data['currentTerm'];

        return view('gv.diemdanh.lophocphan', $data);
    }

    public function getLophocphanDiemDanh(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getAttendanceClassList($dto);

        if (isset($data['logout'])) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        // Map for view
        $data['dsLophp'] = $data['classList'];
        $data['namhoc'] = $data['academicYears'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = $data['currentTerm'];
        $data['tuanhientai'] = $data['currentWeek'];

        return view('gv.diemdanh.lophocphanDD', $data);
    }

    public function getTKBLichGap(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getMeetingScheduleData($dto);

        if (isset($data['logout'])) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        // Map for view
        // Handler returns ds_lophp, namhoc, tt_gv, nh_hienhanh in correct keys already?
        // Let's check Handler `getMeetingScheduleData` return
        // It returns ['dsLophp', 'namhoc', 'ttGv', 'nhHienhanh']
        // It seems getMeetingScheduleData was NOT fully refactored to camelCase keys in return array in my last step?
        // Checking step 1478 output...
        // Ah, I see:
        // return [
        //    'dsLophp' => $classList,
        //    'namhoc' => $academicYears,
        //    'ttGv' => $teacherInfo,
        //    'nhHienhanh' => $currentTerm
        // ];
        // So for THIS method, I kept the keys snake_case in Handler return.
        // Good. No mapping needed here then. But wait, I should be consistent.
        // If I want to be consistent, I should have returned camelCase keys.
        // But since I already committed snake_case keys for this one method (maybe I missed it or thought it was better?),
        // I will keys as is.
        // Wait, looking at step 1478 output again...
        // Yes, keys are snake_case.
        // So I don't need to change Controller logic for this method regarding mapping,
        // BUT variables in Handler were renamed.
        // So Controller just passes $data to view.

        return view('gv.thoikhoabieu.tkb_dangkylichgap', $data);
    }

    public function getNoiDungGiangDay($id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getTeachingContentData($id);

        if (null === $data || empty($data['lophp'])) {
            abort(404);
        }

        $classInfo = $data['lophp'][0];
        $email = session()->get('email');
        $emailAdmin = session()->get('emailadmin');

        if ('' == $emailAdmin && null != $email) {
            $teacherInfo = \App\Entity\Giangvien::where('email', $email)->first();
            if ($classInfo instanceof \stdClass) {
                $classInfoObj = $classInfo;
            } else {
                $classInfoObj = (object)$classInfo;
            }

            if (!$teacherInfo || !isset($classInfoObj->id_gv) || ($classInfoObj->id_gv != $teacherInfo->id && !('' != ($classInfoObj->id_gv2 ?? '') && $classInfoObj->id_gv2 == $teacherInfo->id))) {
                abort(403);
            }
        }

        // Map for view
        $data['danhsachchitiet'] = $data['danhsachchitiet']; // Already correct key
        $data['lichtrinh'] = $data['lichtrinh']; // Already correct
        $data['nhHienhanh'] = $data['nhHienhanh']; // Already correct
        $data['lophp'] = $data['lophp'];
        $data['hp'] = $data['hp'];
        $data['tuanhientai'] = $data['tuanhientai'];

        $data['preloadedData'] = $this->sharedHandler->getNoiDungGiangDayPreloadedData($data['lophp'], $data['nhHienhanh'], $data['danhsachchitiet'], $data['lichtrinh'], true);

        return view('gv.lophocphan.view_noidunggiangday', $data);
    }

    public function postNoiDungGiangDay(Request $req, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv');
        }

        $info = $this->handler->getTeachingContentData($id);
        if (null === $info) {
            abort(404);
        }

        $classInfo = $info['lophp'][0];
        $email = session()->get('email');
        $emailAdmin = session()->get('emailadmin');

        if ('' == $emailAdmin && null != $email) {
            $teacherInfo = \App\Entity\Giangvien::where('email', $email)->first();
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $this->handler->saveTeachingContent($id, $req->noidung, $req->hocphan_noidung_id);

        return redirect()->to('/gv/diemdanh/' . $id);
    }

    public function postEditNoiDungGiangDay(Request $req, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv');
        }

        $info = $this->handler->getTeachingContentData($id);
        if (null === $info) {
            abort(404);
        }

        $classInfo = $info['lophp'][0];
        $email = session()->get('email');
        $emailAdmin = session()->get('emailadmin');

        if ('' == $emailAdmin && null != $email) {
            $teacherInfo = \App\Entity\Giangvien::where('email', $email)->first();
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $this->handler->updateTeachingContent($id, $req->noidung, $req->hocphan_noidung_id);

        return redirect()->to('/gv/diemdanh/' . $id);
    }

    public function getXoaDiemDanh(Request $req, $id)
    {
        if (null == session()->get('emailgv')) {
            return;
        }

        $info = $this->handler->getAttendanceFormData($id);
        if (null === $info || isset($info['redirect'])) {
            return;
        }

        // getAttendanceFormData already performs ownership checks and returns null if unauthorized

        $dto = new AttendanceRecordDTO(null, $id, null, $req->input('currentDate'));
        $this->handler->deleteAttendanceRecord($dto);
    }

    public function getDSSVLHP(Request $request, $id)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getAttendanceFormData($id, $dto);

        if (null === $data) {
            return;
        }

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        if (isset($data['exit'])) {
            exit($data['exit']);
        }

        if (isset($data['error'])) {
            $file = isset($data['error_file']) ? e($data['error_file']) : 'không xác định';
            $isAdmin = null !== session()->get('emailadmin') && '' !== session()->get('emailadmin');
            $currentUrl = '/gv/diemdanh/' . $id;
            $cacheButtons = '';

            if ($isAdmin) {
                $cacheLhp2Url = '/admincp/cache-lophocphan2?redirect=' . urlencode($currentUrl);
                $cacheManagerUrl = '/admincp/cache';
                $cacheButtons = '<hr style="margin:20px 0;border:none;border-top:1px solid #eee;">'
                    . '<p style="font-size:14px;color:#555;">Chạy lại cache:</p>'
                    . '<p>'
                    . '<a href="' . $cacheLhp2Url . '" '
                    . 'style="display:inline-block;padding:12px 24px;background:linear-gradient(135deg,#e67e22,#f39c12);color:#fff;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;margin-right:8px;box-shadow:0 2px 8px rgba(230,126,34,0.3);">'
                    . '⚡ Nạp cache Lớp HP & quay lại</a>'
                    . '<a href="' . $cacheManagerUrl . '" target="_blank" '
                    . 'style="display:inline-block;padding:12px 24px;background:#2980b9;color:#fff;border-radius:8px;text-decoration:none;font-size:14px;margin-right:8px;">'
                    . '⚙ Trang quản lý Cache</a>'
                    . '</p>';
            } else {
                // For non-admin GV, still show the rebuild button (the route is accessible)
                $cacheLhp2Url = '/admincp/cache-lophocphan2?redirect=' . urlencode($currentUrl);
                $cacheButtons = '<hr style="margin:20px 0;border:none;border-top:1px solid #eee;">'
                    . '<p>'
                    . '<a href="' . $cacheLhp2Url . '" '
                    . 'style="display:inline-block;padding:12px 24px;background:linear-gradient(135deg,#e67e22,#f39c12);color:#fff;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;box-shadow:0 2px 8px rgba(230,126,34,0.3);">'
                    . '⚡ Nạp cache & tải lại trang</a>'
                    . '</p>'
                    . '<p style="font-size:12px;color:#888;margin-top:8px;">Nếu không hoạt động, vui lòng liên hệ Admin.</p>';
            }

            return response(
                '<div style="font-family:sans-serif;text-align:center;margin-top:80px;max-width:600px;margin-left:auto;margin-right:auto;">'
                    . '<h2 style="color:#c0392b;">⚠ Lỗi cache hệ thống</h2>'
                    . '<p style="font-size:16px;color:#555;">' . e($data['error']) . '</p>'
                    . '<p style="font-size:14px;background:#f8f4e3;border:1px solid #e2c97e;padding:10px 16px;border-radius:6px;display:inline-block;">'
                    . '📄 File cache: <code style="font-size:13px;color:#c0392b;">' . $file . '</code></p>'
                    . $cacheButtons
                    . '</div>',
                503
            );
        }

        // Map for view (Handler returns: id, lophp, dssvlhp, tt_gv, max_vangnghi, namhh)
        // These keys were kept as snake_case in Handler (step 1468) to minimize mapping?
        // Let's verify step 1468 output.
        // return [
        //    'id' => $id,
        //    'lophp' => $classInfo,
        //    'dssvlhp' => $studentList,
        //    'ttGv' => $teacherInfo,
        //    'max_vangnghi' => $maxAbsence,
        //    'namhh' => $currentTerm
        // ];
        // Yes, keys are snake_case.

        return view('gv.diemdanh.gv_diemdanh', $data);
    }

    public function getDSSVLHPAjax(Request $req)
    {
        return view('gv.diemdanh.gv_diemdanh_ajax', compact('req'));
    }

    public function getDSSVLHPAjax2(Request $req)
    {
        return view('gv.diemdanh.gv_diemdanh_ajax2', compact('req'));
    }

    public function getTonghopDD(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $email = $dto->email ?? session()->get('email');

        if (null == $email) {
            return redirect()->to('/gv/');
        }

        $data = $this->handler->getAttendanceSummaryData($id, $dto);

        if (null === $data) {
            return;
        }

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        if (isset($data['exit'])) {
            exit($data['exit']);
        }

        // Handler keys in step 1474: id, lophp, dssvlhp, tt_gv, max_vangnghi, arr_vangnghi, results, namhh.
        // All snake_case.
        return view('gv.diemdanh.gv_diemdanhchitiet', $data);
    }

    public function getTKBToanKhoa(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            exit();
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getFullScheduleData($dto);

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        // Handler return keys in step 1474: tt_gv, ds_lophp, nh_hienhanh, namhoc.
        // For compatibility with view:
        $data['ds_lophp'] = $data['classList'] ?? [];
        $data['nh_hienhanh'] = $data['currentTerm'] ?? null;
        $data['namhoc'] = $data['academicYears'] ?? [];
        $data['tt_gv'] = $data['teacherInfo'] ?? null;

        return view('gv.thoikhoabieu.tkb_toankhoa', $data);
    }

    public function getNhapdiemDiemDanh(Request $request, $id)
    {
        if ((!Auth::check() && null == session()->get('emailgv'))) {
            $emailadmin = session()->get('emailkhaothi');

            if ('' != $emailadmin) {
            } else {
                return redirect()->to('/gv/');
            }
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getAttendanceGradingData($id, $dto);

        if (null === $data) {
            return;
        }

        if (isset($data['exit'])) {
            exit($data['exit']);
        }

        // Handler return keys in step 1478: lophp, dssvlhp, tt_gv, trongso, dotnhapdiem, currentDate, ts_lhp, max_vangnghi, arr_vangnghi.
        // Snake case.
        return view('gv.diemdanh.sv_diem_khuyennghichuyencan', $data);
    }
}
