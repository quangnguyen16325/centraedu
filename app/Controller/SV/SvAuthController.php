<?php

namespace App\Controller\SV;

use App\Controller\Controller;
use App\Handler\SV\SvAuthHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SvAuthController extends Controller
{
    public function __construct(
        private readonly SvAuthHandler $handler
    ) {
    }

    /**
     * Show student email/password login form.
     *
     * @return View|RedirectResponse
     */
    public function loginForm(): View|RedirectResponse
    {
        if (session()->get('email')) {
            return redirect()->to('/sv/lich-hoc');
        }

        return view('sv.auth.login');
    }

    /**
     * Handle student email/student-code login.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|min:6',
        ]);

        $lookup = $this->handler->findStudentForLogin(trim((string)$request->email));
        $sv = $lookup['student'];

        if (!$sv) {
            return back()->withErrors(['email' => $lookup['error_message']])->withInput();
        }

        if (!$sv->is_activated) {
            return back()->withErrors(['email' => 'Tài khoản chưa được kích hoạt. Vui lòng kiểm tra email.'])->withInput();
        }

        if (!$sv->password || !Hash::check($request->password, $sv->password)) {
            return back()->withErrors(['password' => 'Mật khẩu không đúng.'])->withInput();
        }

        session()->put('email', $sv->email);
        session()->put('masv', $sv->masv);

        if (!empty($sv->is_center)) {
            session()->put('is_center_sv', true);
            session()->put('hodem_sv', $sv->hodem ?? '');
            session()->put('ten_sv', $sv->ten ?? '');
        }

        if ('17IT044' === $sv->masv) {
            session()->put('sv_nav_template', 'demo1');
        } elseif ('20IT046' === $sv->masv) {
            session()->put('sv_nav_template', 'demo2');
        } else {
            session()->forget('sv_nav_template');
        }

        return redirect()->to(session('is_center_sv') ? '/center/hocvien' : '/sv/lich-hoc');
    }

    /**
     * Show account activation form from invite token.
     *
     * @param string $token
     *
     * @return View
     */
    public function activateForm($token): View
    {
        $data = $this->handler->resolvePendingInvitation((string)$token);

        return view('sv.auth.activate', $data);
    }

    /**
     * Handle student account activation.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function activate(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if (!$this->handler->activateAccount((string)$request->token, (string)$request->password)) {
            return back()->withErrors(['token' => 'Token không hợp lệ.']);
        }

        return redirect()->to('/sv/auth/login')->with('success', 'Tài khoản đã được kích hoạt thành công! Vui lòng đăng nhập.');
    }

    /**
     * Show forgot password form.
     *
     * @return View
     */
    public function forgotForm(): View
    {
        return view('sv.auth.forgot');
    }

    /**
     * Generate password reset link for an activated student.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function forgot(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email']);

        $token = $this->handler->createPasswordResetToken((string)$request->email);

        if (!$token) {
            return back()->withErrors(['email' => 'Email không tồn tại hoặc tài khoản chưa kích hoạt.']);
        }

        $resetLink = url('/sv/auth/reset/' . $token);

        return back()->with('success', 'Link đặt lại mật khẩu: ' . $resetLink);
    }

    /**
     * Show password reset form.
     *
     * @param string $token
     *
     * @return View
     */
    public function resetForm($token): View
    {
        $sv = $this->handler->findStudentByResetToken((string)$token);

        if (!$sv) {
            return view('sv.auth.reset', ['error' => 'Link đặt lại mật khẩu không hợp lệ.', 'token' => null]);
        }

        return view('sv.auth.reset', ['token' => $token, 'error' => null]);
    }

    /**
     * Handle student password reset submission.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        if (!$this->handler->resetPasswordByToken((string)$request->token, (string)$request->password)) {
            return back()->withErrors(['token' => 'Token không hợp lệ.']);
        }

        return redirect()->to('/sv/auth/login')->with('success', 'Mật khẩu đã được đặt lại thành công!');
    }
}
