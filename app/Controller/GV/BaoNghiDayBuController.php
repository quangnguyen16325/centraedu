<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\GV\BaoNghiDayBuHandler;
use App\DTO\GV\ScheduleAdjustmentDTO;
use App\DTO\GV\GVAttendanceQueryDTO;

class BaoNghiDayBuController extends AbstractGVController
{
    protected $handler;

    public function __construct(BaoNghiDayBuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDSBN(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getLeaveReportClassList($dto);

        if (null === $data) {
            exit();
        }

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['ds_lopdoan'] = $data['projectClassList'];
        $data['namhoc'] = $data['academicYears'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = is_object($data['currentTerm']) ? (array) $data['currentTerm'] : $data['currentTerm'];
        $data['dsmon_chophep'] = $data['allowedSubjects'];

        return view('gv.baonghidaybu.ds_lophocphan', $data);
    }

    public function setBaoNghi(Request $request, $id)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $dto = new ScheduleAdjustmentDTO(
            id: $id,
            date: $request->ngaynghi,
            reason: $request->lydo,
            subjectName: $request->tenhocphan
        );

        $result = $this->handler->processLeaveNotification($dto);

        return redirect()->to('gv/bao-nghi');
    }

    public function setHuyBaoNghi(Request $request, $id)
    {
        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $redirect = $this->handler->cancelLeaveNotification($id, $email);

        return redirect()->to($redirect);
    }

    public function setHuyBaoBu(Request $request, $id)
    {
        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $redirect = $this->handler->cancelMakeupNotification($id, $email);

        return redirect()->to($redirect);
    }

    public function getTimPhong(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getRoomSearchData($dto);

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['namhoc'] = $data['academicYears'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = is_object($data['currentTerm']) ? (array) $data['currentTerm'] : $data['currentTerm'];

        return view('gv.baonghidaybu.timphong', $data);
    }

    public function getBaoDayBu(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getMakeupClassData($dto);

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['namhoc'] = $data['academicYears'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = is_object($data['currentTerm']) ? (array) $data['currentTerm'] : $data['currentTerm'];

        return view('gv.baonghidaybu.daybu', $data);
    }

    public function setBaoBu(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = new ScheduleAdjustmentDTO(
            id: $request->id,
            date: $request->ngaybu,
            room: $request->phong,
            period: $request->tietdau,
            email: $request->email,
            subjectName: $request->tenhocphan
        );

        $result = $this->handler->processMakeupNotification($dto);

        if (false === $result) {
            return redirect()->to('gv/day-bu');
        }

        return redirect()->to('gv/day-bu');
    }

    public function setDangKyLich(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $result = $this->handler->registerSchedule($request);

        if (!$result) {
            return redirect()->back();
        }

        return redirect()->back();
    }

    public function getDK(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getScheduleRegistrationData($dto);

        if (null === $data) {
            exit();
        }

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['namhoc'] = $data['academicYears'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = is_object($data['currentTerm']) ? (array) $data['currentTerm'] : $data['currentTerm'];

        return view('gv.baonghidaybu.dkday', $data);
    }

    public function getTimPhongTrong(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getAvailableRoomsData($dto);

        if (isset($data['logout'])) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        // Map for view compatibility
        $data['lophocphan'] = $data['classList'];
        $data['namhoc'] = $data['academicYear'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = is_object($data['currentTerm']) ? (array) $data['currentTerm'] : $data['currentTerm'];
        $data['phong'] = $data['rooms'];

        return view('gv.baonghidaybu.timphongtrong', $data);
    }

    public function getTheoDoiDon(Request $request)
    {
        if (!Auth::check() && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $data = $this->handler->getRequestMonitoringData($dto);

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['nhHienhanh'] = is_object($data['currentTerm']) ? (array) $data['currentTerm'] : $data['currentTerm'];
        $data['namhoc'] = $data['academicYears'];
        $data['isdiemdanh'] = $data['attendanceCheck'];
        $data['isdaydu'] = $data['fullAttendanceCheck'];

        return view('gv.baonghidaybu.xulydon', $data);
    }
}
