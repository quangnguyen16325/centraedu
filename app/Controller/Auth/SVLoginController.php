<?php

namespace App\Controller\Auth;

use App\Controller\Controller;
use App\Handler\Auth\SVLoginHandler;
use App\Helpers\NamHocHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SVLoginController extends Controller
{
    public function __construct(
        private readonly SVLoginHandler $handler
    ) {
    }

    /**
     * Disabled legacy student impersonation endpoint.
     *
     * @param Request $req
     *
     * @return Response
     */
    public function doiemail(Request $req): Response
    {
        abort(403, 'Unauthorized.');
    }

    /**
     * Render student login page or redirect authenticated student.
     *
     * @return RedirectResponse|View
     */
    public function getLoginsv(): RedirectResponse|View
    {
        $email = session()->get('email');

        if ('' != $email) {
            return redirect()->to('/sv/lich-hoc');
        }

        $nhHienhanh = NamHocHelper::getPreferredNamHoc();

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

        $today = $this->mapDayName($today);

        $tuanhientai = NamHocHelper::getCurrentWeek(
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

        $doan = $this->handler->getHoiDong($currentDate, $tuanhientai, $today, $tuanhientai2);
        $isdiemdanh = $this->handler->getDiemDanhStatus($currentDate);
        $isdaydu = $this->handler->getFullAttendanceStatus($currentDate);
        $preloadedData = $this->handler->getLoginPreloadedData($currentDate);

        return view('sv.login', compact('dsLophp', 'nhHienhanh', 'isdiemdanh', 'isdaydu', 'today', 'doan', 'preloadedData'));
    }

    /**
     * Logout student and clear session state.
     *
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        session()->put('email', null);
        Auth::logout();

        return redirect()->to('/sv/');
    }

    /**
     * Authenticate legacy student login with user-supplied credentials.
     *
     * @param Request $req
     *
     * @return RedirectResponse
     */
    public function postLoginsv(Request $req): RedirectResponse
    {
        $username = trim((string)$req->input('username', ''));
        $password = (string)$req->input('password', '');

        if ('' === $username || '' === $password) {
            return redirect()->back()->withErrors(['username' => 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.']);
        }

        $login = [
            'username' => $username,
            'password' => $password,
            'level' => 2,
        ];

        if (Auth::attempt($login)) {
            $req->session()->regenerate();

            if ('17IT044' === $username) {
                session()->put('sv_nav_template', 'demo1');
            } elseif ('20IT046' === $username) {
                session()->put('sv_nav_template', 'demo2');
            } else {
                session()->forget('sv_nav_template');
            }

            return redirect()->route('sv.getIndex');
        }

        return redirect()->back()->withErrors(['username' => 'Tên đăng nhập hoặc mật khẩu không đúng.']);
    }

    /**
     * Check class monitor / youth union role for current authenticated student.
     *
     * @return RedirectResponse
     */
    public function nhapvai(): RedirectResponse
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->findSinhVienByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $loptruong = $this->handler->checkLopTruong($ttSv->id);
        $bithu = $this->handler->checkBiThu($ttSv->id);

        if (!empty($loptruong) || !empty($bithu)) {
            session()->put('loptruong', true);
        }

        return redirect()->to('/sv/hoplop/danh-sach');
    }

    /**
     * Map English short weekday string to Vietnamese label.
     *
     * @param string $today
     *
     * @return string
     */
    private function mapDayName(string $today): string
    {
        return match ($today) {
            'Mon' => 'Hai',
            'Tue' => 'Ba',
            'Wed' => 'Tư',
            'Thu' => 'Năm',
            'Fri' => 'Sáu',
            'Sat' => 'Bảy',
            'Sun' => 'Chủ nhật',
            default => $today,
        };
    }
}
