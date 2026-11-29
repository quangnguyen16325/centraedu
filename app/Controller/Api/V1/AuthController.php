<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\AuthHandler;
use App\Validators\Request\Api\ForgotPasswordValidator;
use App\Validators\Request\Api\ResetPasswordValidator;
use App\Validators\Request\Api\SocialLoginValidator;
use App\Validators\Request\Api\VerifyOtpValidator;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends ApiController
{
    public function __construct(
        private readonly AuthHandler $handler,
        private readonly SocialLoginValidator $socialLoginValidator,
        private readonly ForgotPasswordValidator $forgotPasswordValidator,
        private readonly VerifyOtpValidator $verifyOtpValidator,
        private readonly ResetPasswordValidator $resetPasswordValidator
    ) {
    }

    /**
     * Login student or teacher.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:4',
        ]);

        $result = $this->handler->attemptLogin(
            $request->input('email'),
            $request->input('password')
        );

        if (!$result) {
            return $this->error('Email hoặc mật khẩu không đúng.', 401);
        }

        $authenticatable = $result['authenticatable'];
        $role = $result['role'];
        $abilities = ["role:{$role}"];

        $token = $authenticatable->createToken('mobile', $abilities, now()->addDays(30));

        return $this->success([
            'token' => $token->plainTextToken,
            'expires_at' => $token->accessToken->expires_at?->toIso8601String(),
            'user' => array_merge($result['profile'], [
                'role' => $role,
            ]),
        ], 'Đăng nhập thành công');
    }

    /**
     * Logout and revoke current token.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'Đăng xuất thành công');
    }

    /**
     * Refresh token — issue new, revoke old.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();
        $oldToken = $user->currentAccessToken();

        $abilities = $oldToken->abilities ?? ['*'];
        $oldToken->delete();

        $newToken = $user->createToken('mobile', $abilities, now()->addDays(30));

        return $this->success([
            'token' => $newToken->plainTextToken,
            'expires_at' => $newToken->accessToken->expires_at?->toIso8601String(),
        ], 'Token đã được làm mới');
    }

    /**
     * Get current authenticated user info.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $role = $user->currentAccessToken()->can('role:teacher') ? 'teacher' : 'student';

        return $this->success([
            'id' => $user->id,
            'name' => trim(($user->hodem ?? '') . ' ' . ($user->ten ?? '')),
            'email' => $user->email,
            'role' => $role,
            'masv' => $user->masv ?? null,
            'avatar' => $user->avatar_url ?? null,
        ]);
    }

    /**
     * Store FCM device token.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function storeDeviceToken(Request $request): JsonResponse
    {
        $request->validate([
            'device_token' => 'required|string|max:500',
            'platform' => 'required|in:android,ios',
        ]);

        $this->handler->storeDeviceToken(
            $request->user(),
            (string)$request->input('device_token'),
            (string)$request->input('platform')
        );

        return $this->success(null, 'Device token đã lưu');
    }

    /**
     * Delete FCM device token.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function deleteDeviceToken(Request $request): JsonResponse
    {
        $request->validate([
            'device_token' => 'required|string',
        ]);

        $this->handler->deleteDeviceToken(
            $request->user(),
            (string)$request->input('device_token')
        );

        return $this->success(null, 'Device token đã xóa');
    }

    /**
     * Social login (Google/Apple).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function socialLogin(Request $request): JsonResponse
    {
        $this->socialLoginValidator->validate($request);

        try {
            $result = $this->handler->socialLogin(
                $request->input('provider'),
                $request->input('token'),
                $request->input('email'),
                $request->input('name'),
                $request->input('avatar'),
                $request->input('user_identifier')
            );
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 401);
        }

        if (!$result) {
            return $this->error('Không thể đăng nhập', 422);
        }

        $authenticatable = $result['authenticatable'];
        $role = $result['role'];
        $abilities = ["role:{$role}"];

        $tokenResult = $authenticatable->createToken('mobile', $abilities, now()->addDays(30));

        return $this->success([
            'token' => $tokenResult->plainTextToken,
            'expires_at' => $tokenResult->accessToken->expires_at?->toIso8601String(),
            'user' => array_merge($result['profile'], [
                'role' => $role,
            ]),
            'is_new' => $result['is_new'] ?? false,
        ], 'Đăng nhập thành công');
    }

    /**
     * Soft delete user account.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function deleteAccount(Request $request): JsonResponse
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $result = $this->handler->deleteAccount(
            $request->user(),
            $request->input('password')
        );

        if (!$result['success']) {
            return $this->error($result['message'], $result['code'] ?? 400);
        }

        return $this->success(null, $result['message']);
    }

    /**
     * Request password reset OTP email.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $this->forgotPasswordValidator->validate($request);

        $result = $this->handler->sendPasswordResetOtp($request->input('email'), (string)$request->ip());

        return $this->success(null, $result['message']);
    }

    /**
     * Verify password reset OTP code.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $this->verifyOtpValidator->validate($request);

        $result = $this->handler->verifyPasswordResetOtp(
            $request->input('email'),
            $request->input('otp'),
            (string)$request->ip()
        );

        if (!$result['success']) {
            return $this->error($result['message'], $result['code'] ?? 422);
        }

        return $this->success(null, $result['message']);
    }

    /**
     * Reset password using OTP code.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $this->resetPasswordValidator->validate($request);

        $result = $this->handler->resetPasswordWithOtp(
            $request->input('email'),
            $request->input('otp'),
            $request->input('password'),
            (string)$request->ip()
        );

        if (!$result['success']) {
            return $this->error($result['message'], $result['code'] ?? 422);
        }

        return $this->success(null, $result['message']);
    }
}
