<?php

namespace App\Handler\Api;

use App\Entity\AppTeacher;
use App\Entity\AppUser;
use App\Repository\Api\AuthApiRepository;
use App\Repository\Center\CenterLeadRepository;
use App\Services\Api\MobilePasswordResetService;
use App\Services\AppleTokenVerifier;
use App\Services\GoogleTokenVerifier;
use Exception;
use Illuminate\Support\Facades\Hash;

class AuthHandler
{
    public function __construct(
        private readonly CenterLeadRepository $leadRepository,
        private readonly GoogleTokenVerifier $googleVerifier,
        private readonly AppleTokenVerifier $appleVerifier,
        private readonly AuthApiRepository $authRepository,
        private readonly MobilePasswordResetService $passwordResetService
    ) {
    }

    /**
     * Attempt login and return authenticatable model with role.
     *
     * @param string $email
     * @param string $password
     *
     * @return array|null
     */
    public function attemptLogin(string $email, string $password): ?array
    {
        $teacher = $this->attemptTeacherLogin($email, $password);

        if ($teacher) {
            return $teacher;
        }

        $student = $this->attemptStudentLeadLogin($email, $password);

        if ($student) {
            return $student;
        }

        return $this->attemptStudentDirectLogin($email, $password);
    }

    /**
     * Verify Google/Apple SSO token and login.
     *
     * @param string $provider
     * @param string $token
     * @param string|null $email
     * @param string|null $name
     * @param string|null $avatar
     * @param string|null $userIdentifier
     *
     * @throws Exception
     *
     * @return array|null
     */
    public function socialLogin(
        string $provider,
        string $token,
        ?string $email,
        ?string $name,
        ?string $avatar,
        ?string $userIdentifier
    ): ?array {
        if ('google' === $provider) {
            $claims = $this->googleVerifier->verify($token);
            $socialId = (string)$claims['google_id'];
            $verifiedEmail = (string)$claims['email'];
            $name = $claims['name'] ?: $name;
            $avatar = $claims['avatar'] ?: $avatar;

            return $this->attemptSocialLogin(
                $provider,
                $socialId,
                $verifiedEmail,
                $name,
                $avatar
            );
        }

        if ('apple' === $provider) {
            $claims = $this->appleVerifier->verify($token, $userIdentifier);
            $socialId = (string)$claims['apple_id'];
            $verifiedEmail = '' !== ($claims['email'] ?? '') ? (string)$claims['email'] : null;

            return $this->attemptSocialLogin(
                $provider,
                $socialId,
                $verifiedEmail,
                $name,
                $avatar
            );
        }

        throw new Exception('Nhà cung cấp đăng nhập không được hỗ trợ.');
    }

    /**
     * Attempt social login (Google/Apple).
     *
     * @param string $provider
     * @param string $socialId
     * @param string|null $email
     * @param string|null $name
     * @param string|null $avatar
     *
     * @return array|null
     */
    public function attemptSocialLogin(string $provider, string $socialId, ?string $email, ?string $name, ?string $avatar): ?array
    {
        return $this->leadRepository->attemptSocialLogin($provider, $socialId, $email, $name, $avatar);
    }

    /**
     * Delete user account by soft deleting user record and revoking tokens.
     *
     * @param object $user
     * @param string $password
     *
     * @return array
     */
    public function deleteAccount(object $user, string $password): array
    {
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';

        if (empty($user->password) || !Hash::check($password, (string)$user->password)) {
            return [
                'success' => false,
                'message' => 'Mật khẩu không đúng',
                'code' => 422,
            ];
        }

        $this->authRepository->softDeleteUserAccount($user, $role);

        return [
            'success' => true,
            'message' => 'Tài khoản đã được xóa',
        ];
    }

    /**
     * Send a password recovery code synchronously.
     *
     * @param string $email
     * @param string $ip
     *
     * @return array
     */
    public function sendPasswordResetOtp(string $email, string $ip): array
    {
        return $this->passwordResetService->request($email, $ip);
    }

    /**
     * Verify a password recovery code.
     *
     * @param string $email
     * @param string $otp
     * @param string $ip
     *
     * @return array
     */
    public function verifyPasswordResetOtp(string $email, string $otp, string $ip): array
    {
        return $this->passwordResetService->verify($email, $otp, $ip);
    }

    /**
     * Atomically reset the password and consume the recovery code.
     *
     * @param string $email
     * @param string $otp
     * @param string $newPassword
     * @param string $ip
     *
     * @return array
     */
    public function resetPasswordWithOtp(string $email, string $otp, string $newPassword, string $ip): array
    {
        return $this->passwordResetService->verify($email, $otp, $ip, $newPassword);
    }

    /**
     * Save or update a mobile FCM device token.
     *
     * @param object $user
     * @param string $deviceToken
     * @param string $platform
     *
     * @return void
     */
    public function storeDeviceToken(object $user, string $deviceToken, string $platform): void
    {
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';
        $this->authRepository->upsertDeviceToken($role, (int)$user->id, $deviceToken, $platform);
    }

    /**
     * Remove a mobile FCM device token.
     *
     * @param object $user
     * @param string $deviceToken
     *
     * @return void
     */
    public function deleteDeviceToken(object $user, string $deviceToken): void
    {
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';
        $this->authRepository->deleteDeviceToken($role, (int)$user->id, $deviceToken);
    }

    /**
     * Attempt teacher login.
     *
     * @param string $email
     * @param string $password
     *
     * @return array|null
     */
    private function attemptTeacherLogin(string $email, string $password): ?array
    {
        $teacher = AppTeacher::where('email', $email)
            ->where('is_center', 1)
            ->first();

        if (!$teacher || !$teacher->is_activated) {
            return null;
        }

        if (!$teacher->password || !Hash::check($password, $teacher->password)) {
            return null;
        }

        return [
            'authenticatable' => $teacher,
            'role' => 'teacher',
            'profile' => [
                'id' => $teacher->id,
                'ma_gv' => $teacher->ma_gv,
                'name' => $teacher->full_name,
                'email' => $teacher->email,
                'phone' => $teacher->phone,
                'avatar' => $teacher->avatar_url,
                'chucdanh' => $teacher->chucdanh,
            ],
        ];
    }

    /**
     * Attempt student login via table_center_leads.
     *
     * @param string $email
     * @param string $password
     *
     * @return array|null
     */
    private function attemptStudentLeadLogin(string $email, string $password): ?array
    {
        $lead = $this->authRepository->findActiveLeadByEmail($email);

        if (!$lead || !Hash::check($password, $lead->password)) {
            return null;
        }

        if ($this->authRepository->isStudentSoftDeleted($email, $lead->converted_to_masv ?? null)) {
            return null;
        }

        if (!empty($lead->converted_to_masv)) {
            $student = $this->authRepository->findActiveStudentByMasv($lead->converted_to_masv);

            if ($student) {
                $this->authRepository->syncStudentLeadCredentials($student, $lead->password);
                $this->authRepository->updateLeadLastLogin((int)$lead->id);

                return [
                    'authenticatable' => $student,
                    'role' => 'student',
                    'profile' => $this->leadRepository->buildStudentProfile($student, $lead),
                ];
            }
        }

        $student = $this->leadRepository->resolveStudentFromLead($lead);

        if (!$student || $student->trashed()) {
            return null;
        }

        $this->authRepository->updateLeadLastLogin((int)$lead->id);

        return [
            'authenticatable' => $student,
            'role' => 'student',
            'profile' => $this->leadRepository->buildStudentProfile($student, $lead),
        ];
    }

    /**
     * Attempt student login via table_sinhvien directly.
     *
     * @param string $email
     * @param string $password
     *
     * @return array|null
     */
    private function attemptStudentDirectLogin(string $email, string $password): ?array
    {
        $student = AppUser::where('is_center', 1)
            ->where(function ($q) use ($email) {
                $q->where('email', $email)
                    ->orWhere('masv', strtoupper($email));
            })
            ->first();

        if (!$student || !$student->password || !Hash::check($password, $student->password)) {
            return null;
        }

        return [
            'authenticatable' => $student,
            'role' => 'student',
            'profile' => $this->leadRepository->buildStudentProfile($student),
        ];
    }
}
