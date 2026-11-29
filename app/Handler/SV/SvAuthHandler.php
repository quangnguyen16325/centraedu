<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SvAuthHandler
{
    /**
     * Look up a student by email or student code for password login.
     *
     * @param string $input
     *
     * @return array
     */
    public function findStudentForLogin(string $input): array
    {
        if (str_contains($input, '@')) {
            return [
                'student' => DB::table('table_sinhvien')->where('email', $input)->first(),
                'error_message' => 'Email không tồn tại trong hệ thống.',
            ];
        }

        return [
            'student' => DB::table('table_sinhvien')->where('masv', strtoupper($input))->first(),
            'error_message' => 'Mã sinh viên không tồn tại trong hệ thống.',
        ];
    }

    /**
     * Validate a pending activation token and mark expired tokens automatically.
     *
     * @param string $token
     *
     * @return array
     */
    public function resolvePendingInvitation(string $token): array
    {
        $invitation = DB::table('table_invitations')
            ->where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            return ['error' => 'Link kích hoạt không hợp lệ hoặc đã hết hạn.'];
        }

        if ($invitation->expires_at && now()->gt($invitation->expires_at)) {
            DB::table('table_invitations')->where('id', $invitation->id)->update(['status' => 'expired']);

            return ['error' => 'Link kích hoạt đã hết hạn. Vui lòng liên hệ quản trị viên.'];
        }

        return [
            'token' => $token,
            'email' => $invitation->email,
            'error' => null,
        ];
    }

    /**
     * Activate a student account with a new password and mark the invitation accepted.
     *
     * @param string $token
     * @param string $password
     *
     * @return bool
     */
    public function activateAccount(string $token, string $password): bool
    {
        $invitation = DB::table('table_invitations')
            ->where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            return false;
        }

        DB::table('table_sinhvien')
            ->where('email', $invitation->email)
            ->update([
                'password' => Hash::make($password),
                'is_activated' => 1,
                'activated_at' => now(),
                'activation_token' => null,
            ]);

        DB::table('table_invitations')
            ->where('id', $invitation->id)
            ->update(['status' => 'accepted']);

        return true;
    }

    /**
     * Create a password reset token for an activated student email.
     *
     * @param string $email
     *
     * @return string|null
     */
    public function createPasswordResetToken(string $email): ?string
    {
        $sv = DB::table('table_sinhvien')
            ->where('email', $email)
            ->where('is_activated', 1)
            ->first();

        if (!$sv) {
            return null;
        }

        $token = Str::random(64);
        DB::table('table_sinhvien')
            ->where('id', $sv->id)
            ->update(['activation_token' => $token]);

        return $token;
    }

    /**
     * Check whether a password reset token belongs to a student.
     *
     * @param string $token
     *
     * @return object|null
     */
    public function findStudentByResetToken(string $token): ?object
    {
        return DB::table('table_sinhvien')
            ->where('activation_token', $token)
            ->first();
    }

    /**
     * Reset a student's password using a valid reset token.
     *
     * @param string $token
     * @param string $password
     *
     * @return bool
     */
    public function resetPasswordByToken(string $token, string $password): bool
    {
        $sv = DB::table('table_sinhvien')
            ->where('activation_token', $token)
            ->first();

        if (!$sv) {
            return false;
        }

        DB::table('table_sinhvien')
            ->where('id', $sv->id)
            ->update([
                'password' => Hash::make($password),
                'activation_token' => null,
            ]);

        return true;
    }
}
