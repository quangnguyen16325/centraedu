<?php

namespace App\Repository\Center;

use App\Constants\CenterStudentTagConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CenterStudentTagRepository
{
    /**
     * Get active tags for students in a class, keyed by masv.
     *
     * @param int $classId
     *
     * @return array<string, array>
     */
    public function getActiveTagKeysByClass(int $classId): array
    {
        if (!$this->tableExists()) {
            return [];
        }

        $rows = DB::table(CenterStudentTagConstants::TABLE)
            ->where('center_lhp_id', $classId)
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->orderBy('tag_key')
            ->get(['masv', 'tag_key']);

        $grouped = [];

        foreach ($rows as $row) {
            $masv = (string) $row->masv;
            $grouped[$masv][] = (string) $row->tag_key;
        }

        return $grouped;
    }

    /**
     * Get active tags for a student grouped by class id.
     *
     * @param string $masv
     *
     * @return array<int, array>
     */
    public function getActiveTagKeysByStudent(string $masv): array
    {
        if (!$this->tableExists()) {
            return [];
        }

        $rows = DB::table(CenterStudentTagConstants::TABLE)
            ->where('masv', $masv)
            ->where('is_active', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->orderBy('tag_key')
            ->get(['center_lhp_id', 'tag_key']);

        $grouped = [];

        foreach ($rows as $row) {
            $classId = (int) $row->center_lhp_id;
            $grouped[$classId][] = (string) $row->tag_key;
        }

        return $grouped;
    }

    /**
     * Find a tag row for an enrollment.
     *
     * @param string $masv
     * @param int $classId
     * @param string $tagKey
     *
     * @return object|null
     */
    public function findEnrollmentTag(string $masv, int $classId, string $tagKey): ?object
    {
        if (!$this->tableExists()) {
            return null;
        }

        return DB::table(CenterStudentTagConstants::TABLE)
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where('tag_key', $tagKey)
            ->first();
    }

    /**
     * Insert a student tag.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertTag(array $data): int
    {
        return (int) DB::table(CenterStudentTagConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update a student tag by id.
     *
     * @param int $id
     * @param array $data
     *
     * @return void
     */
    public function updateTag(int $id, array $data): void
    {
        DB::table(CenterStudentTagConstants::TABLE)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Get class end date for course-ending tag expiry.
     *
     * @param int $classId
     *
     * @return string|null
     */
    public function getClassEndDate(int $classId): ?string
    {
        $endDate = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->value('ngay_ket_thuc');

        return $endDate ? (string) $endDate : null;
    }

    /**
     * Check whether a student is enrolled in a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    public function isEnrolled(string $masv, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->exists();
    }

    /**
     * Get tagged students in teacher classes for dashboard.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getActiveAttentionStudents(array $classIds): Collection
    {
        if (!$this->tableExists() || empty($classIds)) {
            return collect();
        }

        return DB::table(CenterStudentTagConstants::TABLE . ' AS tag')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join): void {
                $join->on('enrollment.masv', '=', 'tag.masv')
                    ->on('enrollment.center_lhp_id', '=', 'tag.center_lhp_id');
            })
            ->join('table_sinhvien AS student', 'student.masv', '=', 'tag.masv')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'tag.center_lhp_id')
            ->whereIn('tag.center_lhp_id', $classIds)
            ->where('tag.is_active', true)
            ->where(function ($query): void {
                $query->whereNull('tag.expires_at')
                    ->orWhere('tag.expires_at', '>', now());
            })
            ->where(function ($query): void {
                $query->whereNull('enrollment.trang_thai')
                    ->orWhereNotIn('enrollment.trang_thai', [2, '2']);
            })
            ->whereNull('class.deleted_at')
            ->select(
                'tag.masv',
                'tag.center_lhp_id',
                'tag.tag_key',
                'class.ten_lop',
                'class.ma_lop',
                'student.hodem',
                'student.ten',
                'student.email'
            )
            ->orderBy('class.ten_lop')
            ->orderBy('student.ten')
            ->get();
    }

    /**
     * Check whether the tags table exists.
     *
     * @return bool
     */
    private function tableExists(): bool
    {
        return Schema::hasTable(CenterStudentTagConstants::TABLE);
    }
}
