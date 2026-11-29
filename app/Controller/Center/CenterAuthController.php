<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterAuthHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class CenterAuthController extends Controller
{
    /**
     * Create center auth controller.
     *
     * @param CenterAuthHandler $authHandler
     *
     * @return void
     */
    public function __construct(
        private readonly CenterAuthHandler $authHandler
    ) {
    }

    /**
     * Show center registration form.
     *
     * @return mixed
     */
    public function registerForm(): mixed
    {
        if (session('center_lead_id')) {
            return redirect($this->centerBase() . '/ho-so');
        }

        $this->rememberIntendedUrl();

        return view('center.register');
    }

    /**
     * Register a new center lead account.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function register(Request $request): mixed
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($this->authHandler->leadEmailExists($request->email)) {
            return back()->withErrors(['email' => 'Email đã được đăng ký. Vui lòng đăng nhập.'])->withInput();
        }

        $id = $this->authHandler->createLeadAccount([
            'ho_ten' => $request->ho_ten,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
        ]);
        $this->authHandler->attributeNewLeadUtm((int)$id, $request);

        session(['center_lead_id' => $id]);

        return redirect()->intended($this->centerBase() ?: '/')
            ->with('flash_message', 'Đăng ký thành công!');
    }

    /**
     * Show center login form.
     *
     * @return mixed
     */
    public function loginForm(): mixed
    {
        if (session('is_center_sv') && session('masv')) {
            return $this->redirectAfterStudentLogin($this->currentStudent());
        }

        if (session('center_lead_id')) {
            $lead = $this->authHandler->getLeadById((int)session('center_lead_id'));

            if ($lead && !empty($lead->converted_to_masv)) {
                if ($this->authHandler->upgradeLeadSessionToStudent($lead)) {
                    return $this->redirectAfterStudentLogin($this->currentStudent());
                }
            }

            return redirect($this->centerBase() . '/ho-so');
        }

        $this->rememberIntendedUrl();

        return view('center.login');
    }

    /**
     * Authenticate a center lead or student.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function login(Request $request): mixed
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $lead = $this->authHandler->getLeadByEmail($request->email);

        if ($lead && Hash::check($request->password, $lead->password)) {
            $request->session()->regenerate();
            session(['center_lead_id' => $lead->id]);
            $this->authHandler->markLeadLoggedIn((int)$lead->id);
            $this->migrateSessionCart((int)$lead->id);

            if (!empty($lead->converted_to_masv)) {
                $student = $this->authHandler->getStudentByMasv($lead->converted_to_masv);

                if ($student) {
                    $student = $this->authHandler->syncStudentPasswordIfMissing($student, $lead->password);

                    $this->setStudentSession($student);

                    return $this->redirectAfterStudentLogin($student);
                }
            }

            return redirect()->intended($this->centerBase() ?: '/')
                ->with('flash_message', 'Đăng nhập thành công!');
        }

        $student = $this->authHandler->getCenterStudentByLogin($request->email);

        if ($student && $student->password && Hash::check($request->password, $student->password)) {
            if (empty($student->is_activated) && empty($student->temp_password_active)) {
                return back()->withErrors(['email' => 'Tài khoản chưa được kích hoạt.'])->withInput();
            }

            $request->session()->regenerate();
            $this->setStudentSession($student);

            $linkedLead = $this->authHandler->getLeadByConvertedMasv($student->masv);

            if ($linkedLead) {
                session(['center_lead_id' => $linkedLead->id]);
            }

            return $this->redirectAfterStudentLogin($student);
        }

        return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])->withInput();
    }

    /**
     * Log out current center user.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function logout(Request $request): mixed
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect($this->centerBase() ?: '/');
    }

    /**
     * Show center lead profile.
     *
     * @return mixed
     */
    public function profile(): mixed
    {
        $leadId = session('center_lead_id');

        if (!$leadId) {
            return redirect($this->centerBase() . '/dang-nhap');
        }

        $lead = $this->authHandler->getLeadById((int)$leadId);

        if (!$lead) {
            session()->forget('center_lead_id');

            return redirect($this->centerBase() . '/dang-nhap');
        }

        if (!empty($lead->converted_to_masv) && !session('is_center_sv')) {
            $this->authHandler->upgradeLeadSessionToStudent($lead);
        }

        $tab = request('tab', 'learning');
        $profileData = $this->authHandler->getProfileData($lead);

        return view('center.profile', array_merge($profileData, compact('lead', 'tab')));
    }

    /**
     * Update center lead profile.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function updateProfile(Request $request): mixed
    {
        $leadId = session('center_lead_id');

        if (!$leadId) {
            return redirect($this->centerBase() . '/dang-nhap');
        }

        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'ngay_sinh' => 'nullable|date',
            'gioi_tinh' => 'nullable|in:0,1',
            'dia_chi' => 'nullable|string|max:500',
            'current_password' => 'required_with:password',
            'password' => 'nullable|string|min:8',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'ho_ten.required' => 'Họ và tên không được để trống.',
            'current_password.required_with' => 'Vui lòng nhập mật khẩu hiện tại để đổi mật khẩu.',
            'password.min' => 'Mật khẩu mới phải có tối thiểu 8 ký tự.',
            'avatar.image' => 'File tải lên phải là hình ảnh.',
            'avatar.mimes' => 'Ảnh đại diện chỉ chấp nhận định dạng JPG, PNG, WEBP.',
            'avatar.max' => 'Dung lượng ảnh tối đa là 2MB.',
        ]);

        $data = [
            'ho_ten' => $request->ho_ten,
            'phone' => $request->phone,
            'ngay_sinh' => $request->ngay_sinh,
            'gioi_tinh' => $request->gioi_tinh,
            'dia_chi' => $request->dia_chi,
            'current_password' => $request->current_password,
            'password' => $request->filled('password') ? $request->password : null,
        ];

        $this->authHandler->updateLeadProfile(
            (int)$leadId,
            $data,
            $request->file('avatar')
        );

        return back()->with('flash_message', 'Cập nhật thông tin thành công!');
    }

    /**
     * Show email OTP verification form.
     *
     * @return mixed
     */
    public function otpForm(): mixed
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect($this->centerBase() . '/dang-nhap');
        }

        if (!$this->requiresOtp($student)) {
            return redirect($this->studentBase() . '/doi-mat-khau-bat-buoc');
        }

        return view('center.auth_otp', [
            'student' => $student,
            'postUrl' => $this->studentBase() . '/xac-thuc-otp',
        ]);
    }

    /**
     * Verify student email OTP.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function verifyOtp(Request $request): mixed
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect($this->centerBase() . '/dang-nhap');
        }

        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $cacheKey = 'center_otp_attempts:' . $student->masv;
        Cache::add($cacheKey, 0, now()->addHours(24));
        $attempts = (int)Cache::increment($cacheKey);

        if ($attempts > 5) {
            $this->authHandler->lockStudentOtp($student->masv);

            return back()->withErrors(['otp' => 'Mã OTP đã bị khóa do nhập sai quá 5 lần. Vui lòng liên hệ trung tâm để được cấp lại mã mới.'])->withInput();
        }

        if ($student->email_otp_expires_at && now()->greaterThan($student->email_otp_expires_at)) {
            return back()->withErrors(['otp' => 'Mã OTP đã hết hạn. Vui lòng liên hệ trung tâm để được cấp lại.'])->withInput();
        }

        if (!$student->email_otp_hash || !Hash::check($request->input('otp'), $student->email_otp_hash)) {
            if ($attempts >= 5) {
                $this->authHandler->lockStudentOtp($student->masv);

                return back()->withErrors(['otp' => 'Mã OTP đã bị khóa do nhập sai quá 5 lần. Vui lòng liên hệ trung tâm để được cấp lại mã mới.'])->withInput();
            }

            $remaining = max(0, 5 - $attempts);

            return back()->withErrors(['otp' => "Mã OTP không đúng. Bạn còn {$remaining} lần thử."])->withInput();
        }

        Cache::forget($cacheKey);
        $this->authHandler->activateStudent($student->masv);

        return redirect($this->studentBase() . '/doi-mat-khau-bat-buoc')
            ->with('flash_message', 'Xác thực email thành công. Vui lòng đổi mật khẩu để tiếp tục.');
    }

    /**
     * Show forced password change form.
     *
     * @return mixed
     */
    public function forcePasswordForm(): mixed
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect($this->centerBase() . '/dang-nhap');
        }

        if ($this->requiresOtp($student)) {
            return redirect($this->studentBase() . '/xac-thuc-otp');
        }

        if (!$this->requiresForcedPasswordChange($student)) {
            return redirect($this->studentBase());
        }

        return view('center.force_password_change', [
            'student' => $student,
            'postUrl' => $this->studentBase() . '/doi-mat-khau-bat-buoc',
        ]);
    }

    /**
     * Update forced student password.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function updateForcedPassword(Request $request): mixed
    {
        $student = $this->currentStudent();

        if (!$student) {
            return redirect($this->centerBase() . '/dang-nhap');
        }

        if ($this->requiresOtp($student)) {
            return redirect($this->studentBase() . '/xac-thuc-otp');
        }

        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $hashedPassword = Hash::make($request->input('password'));

        $this->authHandler->updateForcedPassword($student->masv, $hashedPassword);

        return redirect($this->studentBase())
            ->with('flash_message', 'Mật khẩu đã được thiết lập. Bạn có thể bắt đầu học ngay.');
    }

    /**
     * Get public center base path.
     *
     * @return string
     */
    private function centerBase(): string
    {
        return config('app.is_center') ? '' : '/center';
    }

    /**
     * Get student portal base path.
     *
     * @return string
     */
    private function studentBase(): string
    {
        return config('app.is_center') ? '/hoc-vien' : '/sv/center';
    }

    /**
     * Get current logged-in center student.
     *
     * @return object|null
     */
    private function currentStudent(): ?object
    {
        if (!session('is_center_sv') || !session('masv')) {
            return null;
        }

        return $this->authHandler->getStudentByMasv(session('masv'));
    }

    /**
     * Store student auth data in session.
     *
     * @param object $student
     *
     * @return void
     */
    private function setStudentSession(object $student): void
    {
        session([
            'email' => $student->email,
            'masv' => $student->masv,
            'is_center_sv' => true,
            'hodem_sv' => $student->hodem ?? '',
            'ten_sv' => $student->ten ?? '',
        ]);
    }

    /**
     * Redirect student after successful login.
     *
     * @param object|null $student
     *
     * @return mixed
     */
    private function redirectAfterStudentLogin(?object $student): mixed
    {
        if ($this->requiresOtp($student)) {
            return redirect($this->studentBase() . '/xac-thuc-otp');
        }

        if ($this->requiresForcedPasswordChange($student)) {
            return redirect($this->studentBase() . '/doi-mat-khau-bat-buoc');
        }

        return redirect()->intended($this->studentBase())
            ->with('flash_message', 'Đăng nhập thành công!');
    }

    /**
     * Determine whether student must verify OTP.
     *
     * @param object|null $student
     *
     * @return bool
     */
    private function requiresOtp(?object $student): bool
    {
        return $student
            && 1 === (int)($student->temp_password_active ?? 0)
            && empty($student->email_verified_at);
    }

    /**
     * Determine whether student must change password.
     *
     * @param object|null $student
     *
     * @return bool
     */
    private function requiresForcedPasswordChange(?object $student): bool
    {
        return $student && 1 === (int)($student->force_password_change ?? 0);
    }

    /**
     * Move session cart courses into lead cart.
     *
     * @param int $leadId
     *
     * @return void
     */
    private function migrateSessionCart(int $leadId): void
    {
        $this->authHandler->migrateSessionCart($leadId, session('center_cart', []));

        session()->forget('center_cart');
    }

    /**
     * Remember previous URL for post-login redirect.
     *
     * @return void
     */
    private function rememberIntendedUrl(): void
    {
        if (session()->has('url.intended')) {
            return;
        }

        $previous = url()->previous();

        if ($previous !== url()->current()
            && false === strpos($previous, 'dang-nhap')
            && false === strpos($previous, 'dang-ky')
        ) {
            session()->put('url.intended', $previous);
        }
    }
}
