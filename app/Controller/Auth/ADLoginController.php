<?php

namespace App\Controller\Auth;

use App\Controller\Controller;
use App\Handler\Admin\DashboardHandler;
use App\Handler\Auth\ADLoginHandler;
use App\Helpers\CacheHelper;
use App\Helpers\NamHocHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ADLoginController extends Controller
{
    public function __construct(
        private readonly ADLoginHandler $handler,
        private readonly ?DashboardHandler $dashboardHandler = null
    ) {
    }

    /**
     * Render admin login page or redirect authenticated admin.
     *
     * @param Request $req
     *
     * @return RedirectResponse|View
     */
    public function getLoginAD(Request $req): RedirectResponse|View
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if ('' != $emailadmin && '' != $email) {
            $intended = session()->pull('url.intended_admin');

            if ($intended) {
                return redirect()->to($intended);
            }

            if (session('emailtrungtam')) {
                return redirect()->to('/admincp/center');
            }

            return redirect()->to('/admincp/dashboard');
        }

        if (!session()->has('url.intended_admin')) {
            $referer = request()->headers->get('referer');

            if ($referer && str_contains($referer, '/admincp/') && !str_ends_with((string)parse_url($referer, PHP_URL_PATH), '/admincp')) {
                session()->put('url.intended_admin', $referer);
            }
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

        $dsLophp = $this->handler->getDsLophpToday($nhHienhanh, $today);

        $tuanhientai = NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );
        $tuanhientai2 = $tuanhientai;

        $hocbuData = $this->handler->getDsHocBuToday($nhHienhanh, $currentDate, $today, $tuanhientai, $tuanhientai2);

        if (!empty($hocbuData['lophp2'])) {
            $dsLophp = $dsLophp->merge($hocbuData['lophp2']);
        }

        foreach ($hocbuData['hocbu'] as $b) {
            $dsLophp->push($b);
        }

        $doan = $this->handler->getHoiDongToday($nhHienhanh, $currentDate, $today, $tuanhientai, $tuanhientai2);

        foreach ($doan as $b) {
            $dsLophp->push($b);
        }

        $isdiemdanh = $this->handler->getDiemDanhStatus($currentDate);
        $isdaydu = $this->handler->getFullAttendanceStatus($currentDate);

        $option = CacheHelper::get('config/option.json');
        $dashboardHandler = $this->dashboardHandler ?? app(DashboardHandler::class);
        $preloadedData = $dashboardHandler->getAdminLoginPreloadedData($option, $dsLophp, $nhHienhanh, $currentDate);
        $namhoc = $preloadedData['namhoc'];

        return view('admincp.login', compact('dsLophp', 'nhHienhanh', 'isdiemdanh', 'isdaydu', 'today', 'preloadedData', 'namhoc'));
    }

    /**
     * Authenticate legacy admin login with user-supplied credentials.
     *
     * @param Request $req
     *
     * @return RedirectResponse
     */
    public function postLoginAD(Request $req): RedirectResponse
    {
        $username = trim((string)$req->input('username', ''));
        $password = (string)$req->input('password', '');

        if ('' === $username || '' === $password) {
            return redirect()->back()->withErrors(['username' => 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.']);
        }

        $login = [
            'username' => $username,
            'password' => $password,
            'level' => 3,
        ];

        if (Auth::attempt($login)) {
            $req->session()->regenerate();
            $user = Auth::user();
            $email = $user && !empty($user->email) ? (string)$user->email : $username;

            session()->put('email', $email);
            session()->put('emailadmin', $email);

            $intended = session()->pull('url.intended_admin');

            return redirect()->to($intended ?: route('ad.getDSLopHPDiemdanh'));
        }

        return redirect()->back()->withErrors(['username' => 'Tên đăng nhập hoặc mật khẩu không đúng.']);
    }

    /**
     * Impersonate a teacher account (strictly restricted to authenticated admins).
     *
     * @param Request $req
     *
     * @return RedirectResponse
     */
    public function doiemail(Request $req): RedirectResponse
    {
        $actor = $this->requireAuthorizedActor(['emailadmin']);

        if (null === $actor) {
            return redirect()->to('/admincp');
        }

        $targetEmail = trim((string)$req->input('email', ''));

        if ('' === $targetEmail) {
            return redirect()->to('/admincp/dashboard');
        }

        if (str_contains($targetEmail, '@')) {
            $fullEmail = $targetEmail;
        } else {
            $fullEmail = $targetEmail . '@' . setting('email.domain', 'vku.udn.vn');
        }

        Log::warning('[Audit][Impersonation] Admin switched to teacher session.', [
            'actor' => $actor,
            'action' => 'doiemail',
            'target' => $fullEmail,
            'ip' => $req->ip(),
        ]);

        session()->put('email', $fullEmail);
        session()->put('emailgv', $fullEmail);
        session()->put('flash_message', null);

        return redirect()->route('gv.getTKBFull');
    }

    /**
     * Disabled legacy impersonation endpoint.
     *
     * @param Request $req
     *
     * @return Response
     */
    public function doiemail2(Request $req): Response
    {
        abort(403, 'Unauthorized.');
    }

    /**
     * Impersonate a student session (restricted to authorized admin/CTSV/KhaoThi staff).
     *
     * @param Request $req
     *
     * @return RedirectResponse|Response
     */
    public function nhapvai(Request $req): RedirectResponse|Response
    {
        $actor = $this->requireAuthorizedActor(['emailadmin', 'emailctsv', 'emailkhaothi']);

        if (null === $actor) {
            return redirect()->to('/admincp');
        }

        $masv = trim((string)$req->input('masv', ''));

        if ('' === $masv) {
            return response('Thiếu mã sinh viên.', 422);
        }

        $dacosv = $this->handler->findSinhVienByMasvOrEmail($masv);

        if (count($dacosv) > 0) {
            $email = $dacosv[0]->email;

            Log::warning('[Audit][Impersonation] Staff impersonated student session.', [
                'actor' => $actor,
                'action' => 'nhapvai',
                'target_masv' => $masv,
                'target_email' => $email,
                'ip' => $req->ip(),
            ]);

            session()->put('email', $email);
            session()->put('emailgv', $email);
            session()->put('flash_message', null);

            if ($this->handler->checkXuLyHocVu($masv)) {
                $error = "<span style='color: red'><b>Lỗi: </b>Mã SV " . e($masv) . ' đã bị xử lý học vụ.</span><br/>';

                return response($error, 403);
            }

            return redirect()->route('sv.dangkyTinChi');
        }

        return response('Không tìm thấy sinh viên này', 404);
    }

    /**
     * Redirect authorized staff to student registration impersonation server.
     *
     * @param Request $req
     *
     * @return RedirectResponse|Response
     */
    public function nhapvaidangky(Request $req): RedirectResponse|Response
    {
        $actor = $this->requireAuthorizedActor(['emailadmin', 'emailctsv', 'emailkhaothi']);

        if (null === $actor) {
            return redirect()->to('/admincp');
        }

        $masv = trim((string)$req->input('masv', ''));

        if ('' === $masv) {
            return response('Thiếu mã sinh viên.', 422);
        }

        Log::warning('[Audit][Impersonation] Staff triggered registration impersonation.', [
            'actor' => $actor,
            'action' => 'nhapvaidangky',
            'target_masv' => $masv,
            'ip' => $req->ip(),
        ]);

        $option = CacheHelper::get('config/option.json');
        $dangkyEnabled = isset($option[4]) ? $option[4]->value1 : '0';

        if ('0' == $dangkyEnabled) {
            return redirect()->to('/admincp/nhapvai?masv=' . rawurlencode($masv));
        }

        $nganhs = $this->handler->getNganhThongTin($masv);

        if (empty($nganhs)) {
            return response('Không tìm thấy thông tin ngành của sinh viên.', 404);
        }

        $dacosv = $this->handler->getDangKyServer($nganhs[0]->khoahoc_id, $nganhs[0]->nganh_id);
        $server = isset($dacosv[0]->server) ? trim((string)$dacosv[0]->server) : '';

        if (!$this->isValidServerHost($server)) {
            return response('Cấu hình máy chủ đăng ký không hợp lệ.', 400);
        }

        return redirect()->away('https://' . $server . '/admincp/nhapvai?masv=' . rawurlencode($masv));
    }

    /**
     * Redirect authorized staff to secondary student registration impersonation server.
     *
     * @param Request $req
     *
     * @return RedirectResponse|Response
     */
    public function nhapvaidangky2(Request $req): RedirectResponse|Response
    {
        $actor = $this->requireAuthorizedActor(['emailadmin', 'emailctsv', 'emailkhaothi']);

        if (null === $actor) {
            return redirect()->to('/admincp');
        }

        $masv = trim((string)$req->input('masv', ''));

        if ('' === $masv) {
            return response('Thiếu mã sinh viên.', 422);
        }

        Log::warning('[Audit][Impersonation] Staff triggered registration impersonation (mode 2).', [
            'actor' => $actor,
            'action' => 'nhapvaidangky2',
            'target_masv' => $masv,
            'ip' => $req->ip(),
        ]);

        $option = CacheHelper::get('config/option.json');
        $dangkyEnabled = isset($option[4]) ? $option[4]->value1 : '0';

        if ('0' == $dangkyEnabled) {
            return redirect()->to('/admincp/nhapvai?masv=' . rawurlencode($masv));
        }

        $nganhs = $this->handler->getNganhThongTin($masv);

        if (empty($nganhs)) {
            return response('Không tìm thấy thông tin ngành của sinh viên.', 404);
        }

        $dacosv = $this->handler->getDangKyServer($nganhs[0]->khoahoc_id, $nganhs[0]->nganh_id);
        $server = isset($dacosv[0]->server) ? trim((string)$dacosv[0]->server) : '';

        if (!$this->isValidServerHost($server)) {
            return response('Cấu hình máy chủ đăng ký không hợp lệ.', 400);
        }

        return redirect()->away('https://' . $server . '/admincp/nhapvai2?masv=' . rawurlencode($masv));
    }

    /**
     * Open parent portal view for a student (restricted to authorized admin/CTSV/KhaoThi staff).
     *
     * @param Request $req
     *
     * @return RedirectResponse|Response
     */
    public function phuhuynh(Request $req): RedirectResponse|Response
    {
        $actor = $this->requireAuthorizedActor(['emailadmin', 'emailctsv', 'emailkhaothi']);

        if (null === $actor) {
            return redirect()->to('/admincp');
        }

        $masv = trim((string)$req->input('masv', ''));

        if ('' === $masv) {
            return response('Thiếu mã sinh viên.', 422);
        }

        $dacosv = $this->handler->findSinhVienChiTietByMasvOrEmail($masv);

        if (count($dacosv) > 0) {
            $email = $dacosv[0]->email;

            Log::warning('[Audit][Impersonation] Staff opened parent portal view.', [
                'actor' => $actor,
                'action' => 'phuhuynh',
                'target_masv' => $masv,
                'ip' => $req->ip(),
            ]);

            session()->put('email', $email);
            session()->put('emailgv', $email);
            session()->put('flash_message', null);

            if ($this->handler->checkXuLyHocVu($masv)) {
                $error = "<span style='color: red'><b>Lỗi: </b>Mã SV " . e($masv) . ' đã bị xử lý học vụ.</span><br/>';

                return response($error, 403);
            }

            return redirect()->to('/phuhuynh/' . rawurlencode((string)$dacosv[0]->masv) . '/' . rawurlencode((string)$dacosv[0]->cmnd));
        }

        return response('Không tìm thấy sinh viên này', 404);
    }

    /**
     * Logout admin and clear session state.
     *
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        session()->flush();

        return redirect('/admincp');
    }

    /**
     * Resolve currently authenticated staff actor from allowed session keys.
     *
     * @param array $allowedKeys
     *
     * @return string|null
     */
    private function requireAuthorizedActor(array $allowedKeys): ?string
    {
        foreach ($allowedKeys as $key) {
            $value = session()->get($key);

            if (is_string($value) && '' !== trim($value)) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Validate external server host before redirecting.
     *
     * @param string $server
     *
     * @return bool
     */
    private function isValidServerHost(string $server): bool
    {
        return '' !== $server && 1 === preg_match('/^[a-zA-Z0-9.-]+(:[0-9]{1,5})?$/', $server);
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
