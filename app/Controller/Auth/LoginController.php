<?php

namespace App\Controller\Auth;

use Illuminate\Support\Facades\Storage;
use App\Controller\Controller;
use Illuminate\Support\Facades\Auth;
use App\Handler\Auth\LoginHandler;

use App\Helpers\CacheHelper;
class LoginController extends Controller
{
    private $handler;

    public function __construct(LoginHandler $handler)
    {
        $this->handler = $handler;
    }
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    public function getLogin()
    {
        if (session()->get('is_center_gv')) {
            return redirect()->to('/gv/center');
        }

        $email = session()->get('email');
        $emailgv = session()->get('emailgv');

        if ('' != $emailgv && '' != $email) {
            return redirect()->to('/gv/tkb_full/');
        }

        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $today = date('D');

        if (isset($_GET['today'])) {
            $current = $_GET['today'];
            $currents = explode('-', $current);

            if (count($currents) > 2) {
                $today = date('D', strtotime($current));
                $currentDate = $currents[2] . '/' . $currents[1] . '/' . $currents[0];
            }
        }

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sat' == $today) {
            $today = 'Chủ nhật';
        }

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );
        $tuanhientai2 = $tuanhientai;

        $dsLophp = $this->handler->getDsLophpTodayKhongTinhNgoaiNgu($nhHienhanh, $today);

        $hocbuData = $this->handler->getDsHocBu($nhHienhanh, $currentDate, $today, $tuanhientai, $tuanhientai2);

        if (!empty($hocbuData['lophp_term1'])) {
            $dsLophp = $dsLophp->merge($hocbuData['lophp_term1']);
        }

        if (!empty($hocbuData['lophp_term3'])) {
            $dsLophp = $dsLophp->merge($hocbuData['lophp_term3']);
        }

        foreach ($hocbuData['hocbu'] as $b) {
            $dsLophp->push($b);
        }

        //HOI DONG
        $doan = $this->handler->getHoiDong($currentDate, $tuanhientai, $today, $tuanhientai2);

        $isdiemdanh = $this->handler->getDiemDanhStatus($currentDate);
        $isdaydu = $this->handler->getFullAttendanceStatus($currentDate);

        $preloadedData = $this->handler->getLoginPreloadedData($currentDate, $nhHienhanh);

        return view('gv.login', compact('dsLophp', 'nhHienhanh', 'isdiemdanh', 'isdaydu', 'today', 'doan', 'preloadedData'));
    }

    public function getLogin2()
    {
        $email = session()->get('email');

        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        //$nhHienhanh = Namhoc::select('id','nambatdau','namketthuc','hocky','trangthai')->where('id',2)->first();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $today = date('D');

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sat' == $today) {
            $today = 'Chủ nhật';
        }

        $dsLophp = $this->handler->getDsLophpTodayKhongTinhNgoaiNgu2($nhHienhanh, $today);

        $isdiemdanh = $this->handler->getDiemDanhStatus($currentDate);

        $isdaydu = $this->handler->getFullAttendanceStatus($currentDate);

        $preloadedData = $this->handler->getLoginPreloadedData($currentDate, $nhHienhanh);

        return view('gv.login2', compact('dsLophp', 'nhHienhanh', 'isdiemdanh', 'isdaydu', 'today', 'preloadedData'));
    }

    public function logout()
    {
        $redirect = '/gv/';

        if (session()->has('emailadmin')) {
            $redirect = '/admincp';
        }

        session()->forget([
            'email', 'emailgv', 'emailadmin', 'emailkhaothi',
            'emailtv', 'emailthanhtra', 'emailctsv', 'emailkhoa',
            'emailbgh', 'userid', 'idgv', 'tengv', 'is_center_gv',
            'emailtrungtam', 'center_user_role', 'is_center_internal_staff', 'is_trial_report_viewer',
            'center_user_name', 'center_user_role_label',
            'center_user_access_summary', 'center_mentor_student_count',
        ]);

        Auth::logout();

        return redirect()->to($redirect);
    }

    public function postLogin()
    {
        //echo bcrypt("sict12345");
        //die();
        $login = [
            'username' => request()->input('username'),
            'password' => request()->input('password'),
            'level' => 1,
        ];

        if (Auth::attempt($login)) {
            $email = request()->input('username') . '@vku.udn.vn';
            session()->put('email', $email);
            session()->put('emailgv', $email);
            session()->put('emailtv', null);
            session()->put('emailadmin', null);

            return redirect()->route('gv.getLophocphan');
        } else {
            return redirect()->back();
        }
    }

    /* use AuthenticatesUsers;


     protected $redirectTo = '/home';


     public function username()
     {
         return 'username';
     }

     public function __construct()
     {
         $this->middleware('guest')->except('logout');
     }*/
}
