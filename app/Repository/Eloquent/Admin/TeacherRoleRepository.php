<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\TeacherRoleRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TeacherRoleRepository implements TeacherRoleRepositoryInterface
{
    /**
     * Create teacher role assignment
     */
    public function createRole(array $data): bool
    {
        $now = gmdate('Y-m-d H:i:s');

        return (bool)DB::insert(
            'INSERT INTO table_giangvien_chucnang(id_gv, chucnangquanly, chucnanggiangday, chucnangnghiencuukhoahoc, chucnangphucvucongdong, dateUpdated) VALUES(?,?,?,?,?,?)',
            [
                $data['id_gv'],
                $data['chucnangquanly'] ?? null,
                $data['chucnanggiangday'] ?? null,
                $data['chucnangnghiencuukhoahoc'] ?? null,
                $data['chucnangphucvucongdong'] ?? null,
                $now,
            ]
        );
    }

    /**
     * Update teacher role assignment
     */
    public function updateRole(int $teacherId, array $data): bool
    {
        $now = gmdate('Y-m-d H:i:s');

        return DB::update(
            'UPDATE table_giangvien_chucnang SET chucnangquanly = ?, chucnanggiangday = ?, chucnangnghiencuukhoahoc = ?, chucnangphucvucongdong = ?, dateUpdated = ? WHERE id_gv = ?',
            [
                $data['chucnangquanly'] ?? null,
                $data['chucnanggiangday'] ?? null,
                $data['chucnangnghiencuukhoahoc'] ?? null,
                $data['chucnangphucvucongdong'] ?? null,
                $now,
                $teacherId,
            ]
        ) > 0;
    }

    /**
     * Get teacher role by teacher ID
     */
    public function getRoleByTeacherId(int $teacherId): ?object
    {
        return DB::table('table_giangvien_chucnang')
            ->where('id_gv', $teacherId)
            ->first();
    }

    /**
     * Delete teacher role
     */
    public function deleteRole(int $teacherId): bool
    {
        return DB::table('table_giangvien_chucnang')
            ->where('id_gv', $teacherId)
            ->delete() > 0;
    }
}
