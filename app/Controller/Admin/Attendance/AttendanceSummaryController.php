<?php

namespace App\Controller\Admin\Attendance;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Attendance\AttendanceSummaryHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AttendanceSummaryController extends AbstractAdminController
{
    private $handler;

    public function __construct(AttendanceSummaryHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Display attendance summary for a class
     */
    public function summary(int $id): View|RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        // Verify teacher access
        if (null != $email) {
            $teacher = $this->handler->getTeacherByEmail($email);

            if (null == $teacher) {
                session()->put('email', null);

                return redirect()->to('/gv/');
            }
        } else {
            $username = Auth::user()->username;
            $level = $this->handler->getUserLevel($username);
            $teacher = $this->handler->getTeacherByUsername($username);
        }

        $data = $this->handler->getSummaryByClass($id);

        return view('admincp.diem.diem.ad_tonghop', $data);
    }

    /**
     * Display attendance statistics
     */
    public function statistics(): View|RedirectResponse
    {
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $email = session()->get('email');
        $teacher = $this->handler->getTeacherByEmail($email);

        // Get department filter
        $departmentId = '' == session()->get('emailphutrach')
            ? null
            : session()->get('emailphutrach');

        $data = $this->handler->getStatistics($departmentId);
        $data['ttGv'] = $teacher;

        return view('admincp.diemdanh.thongketiendo', $data);
    }
}
