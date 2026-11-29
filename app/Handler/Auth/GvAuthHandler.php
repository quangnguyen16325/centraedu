<?php

namespace App\Handler\Auth;

use App\Repository\Center\CenterPhongDTRepository;
use Exception;
use Illuminate\Support\Facades\DB;

class GvAuthHandler
{
    public function __construct(
        private readonly CenterPhongDTRepository $staffRepository
    ) {
    }

    /**
     * Find a center staff profile and active admin permission by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findStaffWithActivePermission(string $email): ?object
    {
        return $this->staffRepository->findStaffWithActivePermission($email);
    }

    /**
     * Find a teacher account by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findTeacherByEmail(string $email): ?object
    {
        return DB::table('table_giangvien')
            ->where('email', $email)
            ->first();
    }

    /**
     * Check whether the email belongs to the admin managers table.
     *
     * @param string $email
     *
     * @return bool
     */
    public function isAdminEmail(string $email): bool
    {
        try {
            $adminEmails = DB::table('table_quanly')->pluck('email')->toArray();

            return in_array($email, $adminEmails);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Find an active user permission record by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findActiveUserPermission(string $email): ?object
    {
        try {
            return DB::table('table_user_permissions')
                ->where('email', $email)
                ->where('is_active', 1)
                ->first();
        } catch (Exception $e) {
            return null;
        }
    }
}
