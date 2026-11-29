<?php

namespace App\Controller\Admin\Attendance;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Attendance\AttendanceHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AttendanceController extends AbstractAdminController
{
    private $handler;

    public function __construct(AttendanceHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Get attendance summary for a class
     *
     * @param int $id Class ID
     * @return \Illuminate\Contracts\View\View
     */
    public function getClassSummary($id): View|RedirectResponse
    {
        // Authorization check
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        // Verify teacher
        if (null != $email) {
            $ttGv = $this->handler->getTeacherByEmail($email);

            if (null == $ttGv) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            $user = Auth::user()->username;
            $level = $this->handler->getUserLevel($user);
            $ttGv = $this->handler->getTeacherByUsername($user);
        }

        // Get data from handler
        $data = $this->handler->getClassSummary($id);

        return view('admincp.diem.diem.ad_tonghop', [
            'dsSv' => $data['students'],
            'lop' => $data['class'],
        ]);
    }

    /**
     * Get attendance statistics for all classes
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function getStatistics(): View|RedirectResponse
    {
        ini_set('max_execution_time', 0);

        // Authorization check
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getTeacherByEmail($email);

        // Get department filter
        $departmentId = '' == session()->get('emailphutrach')
            ? null
            : session()->get('emailphutrach');

        // Get data from handler
        $data = $this->handler->getAttendanceStatistics($departmentId);

        return view('admincp.diemdanh.thongketiendo', [
            'dsLophp' => $data['classes'],
            'namhoc' => $data['academic_years'],
            'ttGv' => $ttGv,
            'nhHienhanh' => $data['current_academic_year'],
            'khoa' => $departmentId,
        ]);
    }
}
