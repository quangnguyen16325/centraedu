<?php

namespace App\Repository\Api;

use App\Entity\AppTeacher;
use App\Entity\AppUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthApiRepository
{
    /**
     * Soft delete user record and clear associated device tokens.
     *
     * @param object $user
     * @param string $role
     *
     * @return void
     */
    public function softDeleteUserAccount(object $user, string $role): void
    {
        $user->tokens()->delete();

        DB::table('table_center_device_tokens')
            ->where('user_type', $role)
            ->where('user_id', $user->id)
            ->delete();

        if (method_exists($user, 'delete')) {
            $user->delete();
        } else {
            DB::table('teacher' === $role ? 'table_giangvien' : 'table_sinhvien')
                ->where('id', $user->id)
                ->update(['deleted_at' => now()]);
        }
    }

    /**
     * Find active center lead by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findActiveLeadByEmail(string $email): ?object
    {
        $query = DB::table('table_center_leads')->where('email', $email);

        if (Schema::hasColumn('table_center_leads', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->first();
    }

    /**
     * Check if a student user is soft deleted.
     *
     * @param string $email
     * @param string|null $masv
     *
     * @return bool
     */
    public function isStudentSoftDeleted(string $email, ?string $masv = null): bool
    {
        $query = AppUser::withTrashed()
            ->where(function ($q) use ($email, $masv) {
                $q->where('email', $email);

                if (!empty($masv)) {
                    $q->orWhere('masv', $masv);
                }
            })
            ->whereNotNull('deleted_at');

        return $query->exists();
    }

    /**
     * Find active student model by masv.
     *
     * @param string $masv
     *
     * @return AppUser|null
     */
    public function findActiveStudentByMasv(string $masv): ?AppUser
    {
        /** @var AppUser|null $student */
        $student = AppUser::where('masv', $masv)->first();

        return $student;
    }

    /**
     * Sync password and activation status for student converted from lead.
     *
     * @param AppUser $student
     * @param string $leadPassword
     *
     * @return void
     */
    public function syncStudentLeadCredentials(AppUser $student, string $leadPassword): void
    {
        if (!$student->password) {
            $student->update([
                'password' => $leadPassword,
                'is_activated' => 1,
            ]);
        }
    }

    /**
     * Update last_login_at timestamp for a lead.
     *
     * @param int $leadId
     *
     * @return void
     */
    public function updateLeadLastLogin(int $leadId): void
    {
        DB::table('table_center_leads')
            ->where('id', $leadId)
            ->update(['last_login_at' => now()]);
    }

    /**
     * Find user (student, lead, or teacher) for password reset.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findUserForPasswordReset(string $email): ?object
    {
        $student = DB::table('table_sinhvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->whereNull('deleted_at')
            ->first();

        if ($student) {
            return (object)[
                'name' => trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')),
                'email' => $student->email,
                'type' => 'student',
            ];
        }

        $lead = $this->findActiveLeadByEmail($email);

        if ($lead) {
            return (object)[
                'name' => $lead->ho_ten ?? $lead->ten ?? 'Học viên',
                'email' => $lead->email,
                'type' => 'lead',
            ];
        }

        $teacher = DB::table('table_giangvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->whereNull('deleted_at')
            ->first();

        if ($teacher) {
            return (object)[
                'name' => trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? '')),
                'email' => $teacher->email,
                'type' => 'teacher',
            ];
        }

        return null;
    }

    /**
     * Save or update OTP password reset token.
     *
     * @param string $email
     * @param string $otp
     *
     * @return void
     */
    public function savePasswordResetOtp(string $email, string $otp): void
    {
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($otp),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Get password reset token record.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function getPasswordResetRecord(string $email): ?object
    {
        return DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();
    }

    /**
     * Update user password in student, lead, and teacher tables.
     *
     * @param string $email
     * @param string $hashedPassword
     *
     * @return void
     */
    public function updateUserPassword(string $email, string $hashedPassword): void
    {
        $studentIds = DB::table('table_sinhvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->pluck('id')
            ->all();

        DB::table('table_sinhvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->update(['password' => $hashedPassword]);

        DB::table('table_center_leads')
            ->where('email', $email)
            ->update(['password' => $hashedPassword]);

        $teacherIds = DB::table('table_giangvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->pluck('id')
            ->all();

        DB::table('table_giangvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->update(['password' => $hashedPassword]);

        if (Schema::hasTable('personal_access_tokens')) {
            if (!empty($studentIds)) {
                DB::table('personal_access_tokens')
                    ->where('tokenable_type', AppUser::class)
                    ->whereIn('tokenable_id', $studentIds)
                    ->delete();
            }

            if (!empty($teacherIds)) {
                DB::table('personal_access_tokens')
                    ->where('tokenable_type', AppTeacher::class)
                    ->whereIn('tokenable_id', $teacherIds)
                    ->delete();
            }
        }
    }

    /**
     * Delete password reset record.
     *
     * @param string $email
     *
     * @return void
     */
    public function deletePasswordResetRecord(string $email): void
    {
        DB::table('password_reset_tokens')
            ->where('email', $email)
            ->delete();
    }

    /**
     * Upsert FCM device token for an authenticated user.
     *
     * @param string $role
     * @param int $userId
     * @param string $deviceToken
     * @param string $platform
     *
     * @return void
     */
    public function upsertDeviceToken(string $role, int $userId, string $deviceToken, string $platform): void
    {
        DB::table('table_center_device_tokens')->updateOrInsert(
            [
                'user_type' => $role,
                'user_id' => $userId,
                'device_token' => $deviceToken,
            ],
            [
                'platform' => $platform,
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Delete FCM device token for an authenticated user.
     *
     * @param string $role
     * @param int $userId
     * @param string $deviceToken
     *
     * @return void
     */
    public function deleteDeviceToken(string $role, int $userId, string $deviceToken): void
    {
        DB::table('table_center_device_tokens')
            ->where('user_type', $role)
            ->where('user_id', $userId)
            ->where('device_token', $deviceToken)
            ->delete();
    }
}
