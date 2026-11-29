<?php

namespace App\Repository\Admin;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AvatarModerationRepository
{
    /**
     * Get pending student avatar requests.
     *
     * @return Collection
     */
    public function getPendingStudents(): Collection
    {
        return DB::table('table_sinhvien')->whereNotNull('avatar_pending')
            ->select('masv', 'hodem', 'ten', 'email', 'anhthe', 'avatar_url', 'avatar_pending', 'avatar_pending_at')
            ->orderByDesc('avatar_pending_at')->get();
    }

    /**
     * Get pending teacher avatar requests.
     *
     * @return Collection
     */
    public function getPendingTeachers(): Collection
    {
        return DB::table('table_giangvien')->whereNotNull('avatar_pending')
            ->select('id', 'hodem', 'ten', 'email', 'avatar_url', 'avatar_pending', 'avatar_pending_at')
            ->orderByDesc('avatar_pending_at')->get();
    }

    /**
     * Find an account with a pending avatar.
     *
     * @param string $type
     * @param string $id
     *
     * @return object|null
     */
    public function findPendingAccount(string $type, string $id): ?object
    {
        $table = 'sv' === $type ? 'table_sinhvien' : 'table_giangvien';
        $key = 'sv' === $type ? 'masv' : 'id';

        return DB::table($table)->where($key, $id)->whereNotNull('avatar_pending')->first();
    }

    /**
     * Approve an account avatar.
     *
     * @param string $type
     * @param string $id
     * @param string $avatarPath
     *
     * @return bool
     */
    public function approve(string $type, string $id, string $avatarPath): bool
    {
        $table = 'sv' === $type ? 'table_sinhvien' : 'table_giangvien';
        $key = 'sv' === $type ? 'masv' : 'id';
        $data = ['avatar_pending' => null, 'avatar_pending_at' => null, 'avatar_rejected_reason' => null];
        $columns = 'sv' === $type ? ['avatar_url', 'anhthe', 'avatar'] : ['avatar_url'];

        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                $data[$column] = $avatarPath;
            }
        }

        return DB::table($table)->where($key, $id)->update($data) > 0;
    }

    /**
     * Reject an account avatar.
     *
     * @param string $type
     * @param string $id
     * @param string $reason
     *
     * @return bool
     */
    public function reject(string $type, string $id, string $reason): bool
    {
        $table = 'sv' === $type ? 'table_sinhvien' : 'table_giangvien';
        $key = 'sv' === $type ? 'masv' : 'id';

        return DB::table($table)->where($key, $id)->update([
            'avatar_pending' => null,
            'avatar_pending_at' => null,
            'avatar_rejected_reason' => $reason,
        ]) > 0;
    }
}
