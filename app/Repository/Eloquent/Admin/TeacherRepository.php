<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\TeacherRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TeacherRepository implements TeacherRepositoryInterface
{
    /**
     * Get all teachers
     */
    public function getAllTeachers(): Collection
    {
        return DB::table('table_giangvien')
            ->select('id', 'hodem', 'ten', 'chucdanh')
            ->get();
    }

    /**
     * Get teachers with email
     */
    public function getTeachersWithEmail(): Collection
    {
        return DB::table('table_giangvien')
            ->select('id', 'hodem', 'ten', 'email')
            ->get();
    }

    /**
     * Get teachers with full info including department
     */
    public function getTeachersFullInfo(): Collection
    {
        $teachers = DB::select("SELECT id, hodem, ten, chucdanh, email, phongban_id, '' AS phutrach FROM table_giangvien");
        $departments = DB::select('SELECT id, phutrach_id FROM table_donvi_phongban WHERE duplicate = 0');

        // Map department heads to teachers
        foreach ($departments as $dept) {
            $headIds = explode(',', $dept->phutrach_id);

            foreach ($headIds as $headId) {
                if (empty($headId)) {
                    continue;
                }

                foreach ($teachers as $teacher) {
                    if ($teacher->id == $headId) {
                        $teacher->phutrach = $dept->id;
                    }
                }
            }
        }

        return collect($teachers);
    }

    /**
     * Find teacher by ID
     */
    public function findById(int $id): ?object
    {
        return DB::table('table_giangvien')
            ->where('id', $id)
            ->first();
    }

    /**
     * Find teacher by email
     */
    public function findByEmail(string $email): ?object
    {
        return DB::table('table_giangvien')
            ->where('email', $email)
            ->first();
    }

    /**
     * Find teacher by username
     */
    public function findByUsername(string $username): ?object
    {
        return DB::table('table_giangvien')
            ->where('username', $username)
            ->first();
    }

    /**
     * Create new teacher
     */
    public function createTeacher(array $data): object
    {
        $id = DB::table('table_giangvien')->insertGetId($data);

        return $this->findById($id);
    }

    /**
     * Update teacher
     */
    public function updateTeacher(int $id, array $data): object
    {
        DB::table('table_giangvien')
            ->where('id', $id)
            ->update($data);

        return $this->findById($id);
    }

    /**
     * Delete teacher
     */
    public function deleteTeacher(int $id): bool
    {
        return DB::table('table_giangvien')
            ->where('id', $id)
            ->delete() > 0;
    }

    /**
     * Check if teacher has active classes
     */
    public function hasActiveClasses(int $teacherId): bool
    {
        $count = DB::table('table_lophocphan')
            ->where('id_gv', $teacherId)
            ->where('trangthai', 1) // Active status
            ->count();

        return $count > 0;
    }

    /**
     * Search teachers by name or email
     */
    public function search(string $query): Collection
    {
        return DB::table('table_giangvien')
            ->where(function ($q) use ($query) {
                $q->where('hodem', 'LIKE', "%{$query}%")
                  ->orWhere('ten', 'LIKE', "%{$query}%")
                  ->orWhere('email', 'LIKE', "%{$query}%");
            })
            ->select('id', 'hodem', 'ten', 'email', 'chucdanh')
            ->get();
    }
}
