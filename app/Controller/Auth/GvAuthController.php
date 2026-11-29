<?php

namespace App\Controller\Auth;

use App\Constants\CenterUserRoleConstants;
use App\Handler\Auth\GvAuthHandler;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Controller\Controller;

/**
 * GV/Admin email+password authentication using table_giangvien directly.
 */
class GvAuthController extends Controller
{
    public function __construct(private readonly GvAuthHandler $handler)
    {
    }

    /**
     * Handle email+password login for GV/Admin.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        if ('report_viewer' === $request->input('email')) {
            return $this->loginTrialReportViewer($request);
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);

        $gv = $this->handler->findTeacherByEmail((string)$request->email);

        if (!$gv) {
            return back()->withErrors(['email' => 'Email không tồn tại trong hệ thống.'])->withInput();
        }

        if (!$gv->is_activated) {
            return back()->withErrors(['email' => 'Tài khoản chưa được kích hoạt.'])->withInput();
        }

        if (!$gv->password || !Hash::check($request->password, $gv->password)) {
            return back()->withErrors(['password' => 'Mật khẩu không đúng.'])->withInput();
        }

        // Set session variables — same as Google OAuth flow
        session()->put('email', $gv->email);
        session()->put('emailgv', $gv->email);

        // Center GV detection
        if (!empty($gv->is_center)) {
            session()->put('is_center_gv', true);
            session()->put('tengv', trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')));
        }

        // Check admin roles (table may not exist in all environments)
        if ($this->handler->isAdminEmail((string)$gv->email)) {
            session()->put('emailadmin', $gv->email);
        }

        // If login came from admincp, check permissions first
        $redirectTo = $request->input('_redirect', '/gv');

        if (str_contains($redirectTo, 'admincp')) {
            $staff = $this->handler->findStaffWithActivePermission($gv->email);

            if ($staff) {
                $roles = array_keys(CenterUserRoleConstants::getRoles());

                if (
                    !$staff->permission_id
                    || !(bool)$staff->trang_thai
                    || !in_array($staff->login_role, $roles, true)
                    || $staff->profile_role !== $staff->login_role
                ) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return back()->withErrors([
                        'email' => 'Tài khoản chưa được cấp quyền hoặc đã bị khóa.',
                    ])->withInput();
                }

                // Legacy Center controllers extend AbstractAdminController and
                // still require this session key. The Center staff scope
                // middleware prevents this compatibility flag from granting
                // access to the system-admin area.
                session()->put('emailadmin', 'admin');
                session()->put('emailtrungtam', 'admin');
                session()->put('center_user_role', $staff->login_role);
                session()->put('is_center_internal_staff', true);

                // Restricted Center roles always enter an allowed landing page,
                // including accounts that still store a legacy redirect route.
                $routeName = in_array($staff->login_role, [
                    CenterUserRoleConstants::ROLE_CTV,
                    CenterUserRoleConstants::ROLE_COVAN,
                ], true)
                    ? CenterUserRoleConstants::getDefaultRoute($staff->login_role)
                    : ($staff->redirect_route ?: CenterUserRoleConstants::getDefaultRoute($staff->login_role));

                if (Route::has($routeName)) {
                    return redirect()->route($routeName);
                }

                return redirect()->to(
                    CenterUserRoleConstants::ROLE_COVAN === $staff->login_role
                        ? '/admincp/center/hoc-vien'
                        : '/admincp/center'
                );
            }

            $perm = $this->handler->findActiveUserPermission((string)$gv->email);

            if ($perm) {
                session()->put('emailadmin', 'admin');

                $flags = json_decode($perm->session_flags ?? '{}', true) ?: [];

                foreach ($flags as $key => $value) {
                    if ('email' === $value) {
                        session()->put($key, $gv->email);
                    } elseif ('admin' === $value) {
                        session()->put($key, 'admin');
                    } else {
                        session()->forget($key);
                    }
                }

                if ('hntung@ptit.ig-sol.com' === $gv->email) {
                    session()->put('ad_nav_template', 'demo1');
                } elseif ('bluestardn@gmail.com' === $gv->email) {
                    session()->put('ad_nav_template', 'demo2');
                } else {
                    session()->forget('ad_nav_template');
                }

                $intended = session()->pull('url.intended_admin');

                if ($intended) {
                    return redirect()->to($intended);
                }

                if (session('emailtrungtam')) {
                    return redirect()->to('/admincp/center');
                }

                return redirect()->to('/admincp/dashboard');
            }

            // Not authorized as admin — redirect to GV portal
            return redirect()->to(session('is_center_gv') ? '/gv/center' : '/gv');
        }

        return redirect()->to(session('is_center_gv') ? '/gv/center' : '/gv');
    }

    /**
     * Authenticate the temporary read-only trial report account.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    private function loginTrialReportViewer(Request $request): RedirectResponse
    {
        $request->validate(['password' => 'required|string|max:255']);
        $key = 'trial-report-login:' . hash('sha256', (string)$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Bạn đã thử quá nhiều lần. Vui lòng thử lại sau một phút.']);
        }

        if (!Hash::check($request->input('password'), '$2y$10$YUFiME0MHb7HSngTm40BYehddTZRzsYnMqP1522DQ4D/Vmg8DsZou')) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['password' => 'Thông tin đăng nhập không đúng.']);
        }

        RateLimiter::clear($key);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put([
            'is_trial_report_viewer' => true,
            'email' => 'report_viewer',
            'emailadmin' => 'admin',
            'emailtrungtam' => 'admin',
            'center_user_role' => 'trial_report_viewer',
            'center_user_name' => 'Quản lý thi thử',
            'center_user_role_label' => 'Quản lý thi thử',
            'center_user_access_summary' => ['Chỉ xem kết quả thi thử, nguồn học viên và xuất báo cáo.'],
        ]);

        return redirect()->route('ad.center.kqthithu.index');
    }
}
