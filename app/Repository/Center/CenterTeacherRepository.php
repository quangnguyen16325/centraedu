<?php

namespace App\Repository\Center;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\SessionEvaluationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use stdClass;

/**
 * Repository for center teacher data operations.
 */
class CenterTeacherRepository
{
    /**
     * Get paginated center teachers list with filter options.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getTeachersPaginated(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $query = $this->buildBaseTeachersQuery($filters);

        $sort = ($filters['sort'] ?? 'newest') === 'oldest' ? 'asc' : 'desc';
        $query->orderBy('gv.created_at', $sort);

        $teachers = $query->paginate($perPage)->appends($filters);
        $this->attachTeacherCardStatistics($teachers->getCollection());

        return $teachers;
    }

    /**
     * Get statistics for teachers matching filter parameters.
     *
     * @param array $filters
     *
     * @return array{total: int, active: int, inactive: int}
     */
    public function getTeachersStats(array $filters): array
    {
        $query = DB::table('table_giangvien AS gv')
            ->where('gv.is_center', 1);

        $this->applyFilters($query, $filters);

        $stats = $query->select([
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN gv.is_activated = 1 THEN 1 ELSE 0 END) as active'),
            DB::raw('SUM(CASE WHEN gv.is_activated = 0 THEN 1 ELSE 0 END) as inactive'),
        ])->first();

        return [
            'total' => (int)($stats->total ?? 0),
            'active' => (int)($stats->active ?? 0),
            'inactive' => (int)($stats->inactive ?? 0),
        ];
    }

    /**
     * Get center teachers with filter options (unpaginated).
     *
     * @param array $filters
     *
     * @return Collection<int, stdClass>
     */
    public function getTeachersList(array $filters): Collection
    {
        $query = $this->buildBaseTeachersQuery($filters);

        $sort = ($filters['sort'] ?? 'newest') === 'oldest' ? 'asc' : 'desc';
        $query->orderBy('gv.created_at', $sort);

        return $query->get();
    }

    /**
     * Find teacher by ID.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findTeacherById(int $id): ?stdClass
    {
        $selects = [
            'id',
            'ma_gv',
            'hodem',
            'ten',
            'username',
            'email',
            'phone',
            'chucdanh',
            'avatar_url',
            'gioitinh',
            'ngaysinh',
            'is_activated',
            'is_center',
            'is_gv',
        ];

        if (Schema::hasColumn('table_giangvien', 'don_gia_gio')) {
            $selects[] = 'don_gia_gio';
        }

        if (Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
            $selects[] = 'don_gia_jlpt';
        }

        if (Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
            $selects[] = 'don_gia_kaiwa';
        }

        return DB::table('table_giangvien')
            ->where('id', $id)
            ->select($selects)
            ->first();
    }

    /**
     * Find teacher by username.
     *
     * @param string $username
     *
     * @return stdClass|null
     */
    public function findTeacherByUsername(string $username): ?stdClass
    {
        return DB::table('table_giangvien')
            ->where('username', trim($username))
            ->select([
                'id',
                'ma_gv',
                'hodem',
                'ten',
                'username',
                'email',
                'phone',
                'chucdanh',
                'gioitinh',
                'ngaysinh',
                'is_activated',
                'is_center',
            ])
            ->first();
    }

    /**
     * Find teacher by email.
     *
     * @param string $email
     *
     * @return stdClass|null
     */
    public function findTeacherByEmail(string $email): ?stdClass
    {
        return DB::table('table_giangvien')
            ->where('email', trim($email))
            ->select([
                'id',
                'ma_gv',
                'hodem',
                'ten',
                'username',
                'email',
                'phone',
                'chucdanh',
                'gioitinh',
                'ngaysinh',
                'is_activated',
                'is_center',
            ])
            ->first();
    }

    /**
     * Find teacher by teacher code (ma_gv).
     *
     * @param string $maGv
     *
     * @return stdClass|null
     */
    public function findTeacherByMaGv(string $maGv): ?stdClass
    {
        $code = trim($maGv);

        if ('' === $code) {
            return null;
        }

        return DB::table('table_giangvien')
            ->where('ma_gv', $code)
            ->select([
                'id',
                'ma_gv',
                'hodem',
                'ten',
                'username',
                'email',
                'phone',
                'chucdanh',
                'gioitinh',
                'ngaysinh',
                'is_activated',
                'is_center',
            ])
            ->first();
    }

    /**
     * Find teacher by phone number.
     *
     * @param string $phone
     *
     * @return stdClass|null
     */
    public function findTeacherByPhone(string $phone): ?stdClass
    {
        $val = trim($phone);

        if ('' === $val) {
            return null;
        }

        return DB::table('table_giangvien')
            ->where('phone', $val)
            ->select([
                'id',
                'ma_gv',
                'hodem',
                'ten',
                'username',
                'email',
                'phone',
                'is_activated',
                'is_center',
            ])
            ->first();
    }

    /**
     * Get all existing teacher codes on the system.
     *
     * @return array
     */
    public function getAllExistingMaGvs(): array
    {
        return DB::table('table_giangvien')
            ->whereNotNull('ma_gv')
            ->where('ma_gv', '!=', '')
            ->pluck('ma_gv')
            ->map(static fn ($code): string => mb_strtolower(trim((string)$code)))
            ->values()
            ->all();
    }

    /**
     * Get all existing teacher usernames on the system.
     *
     * @return array
     */
    public function getAllExistingUsernames(): array
    {
        return DB::table('table_giangvien')
            ->whereNotNull('username')
            ->where('username', '!=', '')
            ->pluck('username')
            ->map(static fn ($username): string => mb_strtolower(trim((string)$username)))
            ->values()
            ->all();
    }

    /**
     * Get all existing teacher emails on the system.
     *
     * @return array
     */
    public function getAllExistingEmails(): array
    {
        return DB::table('table_giangvien')
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->where('email', 'NOT LIKE', 'noemail_%')
            ->pluck('email')
            ->map(static fn ($email): string => mb_strtolower(trim((string)$email)))
            ->values()
            ->all();
    }

    /**
     * Get all existing teacher phone numbers on the system.
     *
     * @return array
     */
    public function getAllExistingPhones(): array
    {
        return DB::table('table_giangvien')
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->pluck('phone')
            ->map(static fn ($phone): string => trim((string)$phone))
            ->values()
            ->all();
    }

    /**
     * Generate unique teacher code (ma_gv) in format GV-YYYY-NNNN.
     *
     * @return string
     */
    public function generateNextMaGv(): string
    {
        return DB::transaction(function () {
            $prefix = 'GV-' . date('Y') . '-';

            $lastTeacher = DB::table('table_giangvien')
                ->where('ma_gv', 'LIKE', $prefix . '%')
                ->lockForUpdate()
                ->orderByDesc('ma_gv')
                ->first();

            if ($lastTeacher) {
                $lastNum = (int)substr($lastTeacher->ma_gv, strlen($prefix));
                $nextNum = $lastNum + 1;
            } else {
                $nextNum = 1;
            }

            $maGv = $prefix . str_pad((string)$nextNum, 4, '0', STR_PAD_LEFT);

            while (DB::table('table_giangvien')->where('ma_gv', $maGv)->exists()) {
                $nextNum++;
                $maGv = $prefix . str_pad((string)$nextNum, 4, '0', STR_PAD_LEFT);
            }

            return $maGv;
        });
    }

    /**
     * Get active class assignments for a teacher.
     *
     * @param int $teacherId
     *
     * @return Collection<int, stdClass>
     */
    public function getActiveClasses(int $teacherId): Collection
    {
        return DB::table('table_center_lophocphan')
            ->where('id_gv', $teacherId)
            ->orWhere('id_gv2', $teacherId)
            ->select('id', 'ten_lop', 'ma_lop')
            ->get();
    }

    /**
     * Insert a new teacher.
     *
     * @param array $data
     *
     * @return int
     */
    public function createTeacher(array $data): int
    {
        if (array_key_exists('don_gia_gio', $data) && !Schema::hasColumn('table_giangvien', 'don_gia_gio')) {
            unset($data['don_gia_gio']);
        }

        if (array_key_exists('don_gia_jlpt', $data) && !Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
            unset($data['don_gia_jlpt']);
        }

        if (array_key_exists('don_gia_kaiwa', $data) && !Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
            unset($data['don_gia_kaiwa']);
        }

        return DB::table('table_giangvien')->insertGetId($data);
    }

    /**
     * Update an existing teacher.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateTeacher(int $id, array $data): bool
    {
        if (array_key_exists('don_gia_gio', $data) && !Schema::hasColumn('table_giangvien', 'don_gia_gio')) {
            unset($data['don_gia_gio']);
        }

        if (array_key_exists('don_gia_jlpt', $data) && !Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
            unset($data['don_gia_jlpt']);
        }

        if (array_key_exists('don_gia_kaiwa', $data) && !Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
            unset($data['don_gia_kaiwa']);
        }

        return DB::table('table_giangvien')
            ->where('id', $id)
            ->update($data) > 0;
    }

    /**
     * Soft delete teacher from center by setting is_center to 0.
     *
     * @param int $id
     *
     * @return bool
     */
    public function softDeleteTeacher(int $id): bool
    {
        return DB::table('table_giangvien')
            ->where('id', $id)
            ->update(['is_center' => 0, 'updated_at' => now()]) > 0;
    }

    /**
     * Toggle teacher active/center status.
     *
     * @param int $id
     *
     * @return bool
     */
    public function toggleTeacherStatus(int $id): bool
    {
        $teacher = $this->findTeacherById($id);

        if (!$teacher) {
            return false;
        }

        return DB::table('table_giangvien')
            ->where('id', $id)
            ->update([
                'is_activated' => $teacher->is_activated ? 0 : 1,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Build base query for teacher list.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildBaseTeachersQuery(array $filters): Builder
    {
        $selects = [
            'gv.id',
            'gv.ma_gv',
            'gv.hodem',
            'gv.ten',
            'gv.username',
            'gv.email',
            'gv.phone',
            'gv.chucdanh',
            'gv.avatar_url',
            'gv.gioitinh',
            'gv.ngaysinh',
            'gv.is_activated',
            'gv.is_center',
            'gv.is_gv',
            'gv.created_at',
            'gv.updated_at',
            'dv.tendonvi AS ten_khoa',
        ];

        if (Schema::hasColumn('table_giangvien', 'don_gia_gio')) {
            $selects[] = 'gv.don_gia_gio';
        }

        if (Schema::hasColumn('table_giangvien', 'don_gia_jlpt')) {
            $selects[] = 'gv.don_gia_jlpt';
        }

        if (Schema::hasColumn('table_giangvien', 'don_gia_kaiwa')) {
            $selects[] = 'gv.don_gia_kaiwa';
        }

        $query = DB::table('table_giangvien AS gv')
            ->leftJoin('table_donvi AS dv', 'gv.donvi_id', '=', 'dv.id')
            ->where('gv.is_center', 1)
            ->select($selects);

        $this->applyFilters($query, $filters);

        return $query;
    }

    /**
     * Attach class, completed session, and class evaluation statistics.
     *
     * @param Collection $teachers
     *
     * @return void
     */
    private function attachTeacherCardStatistics(Collection $teachers): void
    {
        $teacherIds = $teachers->pluck('id')->map(static fn ($id): int => (int)$id)->all();

        if (empty($teacherIds)) {
            return;
        }

        $classes = $this->getAssignedClassesForTeachers($teacherIds);
        $classIdsByTeacher = array_fill_keys($teacherIds, []);

        foreach ($classes as $class) {
            $assignedTeacherIds = array_values(array_unique(array_filter([
                (int)$class->id_gv,
                (int)$class->id_gv2,
                ...$this->decodeTeacherIds($class->gv_chinh_json),
                ...$this->decodeTeacherIds($class->gv_phu_json),
            ])));

            foreach (array_intersect($teacherIds, $assignedTeacherIds) as $teacherId) {
                $classIdsByTeacher[$teacherId][] = (int)$class->id;
            }
        }

        $classIds = collect($classIdsByTeacher)->flatten()->unique()->values()->all();
        $onlineSessionCounts = $this->getOnlineCompletedSessionCounts($classIds);
        $offlineSessionCounts = $this->getOfflineCompletedSessionCounts($classIds);
        $ratingStats = $this->getClassRatingStatistics($classIds);

        $teachers->each(function (object $teacher) use ($classIdsByTeacher, $onlineSessionCounts, $offlineSessionCounts, $ratingStats): void {
            $assignedClassIds = array_values(array_unique($classIdsByTeacher[(int)$teacher->id] ?? []));
            $completedSessions = 0;
            $ratingScoreSum = 0.0;
            $ratingCount = 0;

            foreach ($assignedClassIds as $classId) {
                $completedSessions += (int)($onlineSessionCounts[$classId] ?? 0);
                $completedSessions += (int)($offlineSessionCounts[$classId] ?? 0);
                $ratingScoreSum += (float)($ratingStats[$classId]->score_sum ?? 0);
                $ratingCount += (int)($ratingStats[$classId]->rating_count ?? 0);
            }

            $teacher->so_lop = count($assignedClassIds);
            $teacher->so_buoi = $completedSessions;
            $teacher->rating = $ratingCount > 0 ? round($ratingScoreSum / $ratingCount, 1) : null;
            $teacher->rating_count = $ratingCount;
        });
    }

    /**
     * Get classes assigned to teachers displayed on the current page.
     *
     * @param array $teacherIds
     *
     * @return Collection
     */
    private function getAssignedClassesForTeachers(array $teacherIds): Collection
    {
        return DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $assignment) use ($teacherIds): void {
                $assignment->whereIn('class.id_gv', $teacherIds)
                    ->orWhereIn('class.id_gv2', $teacherIds);

                foreach ($teacherIds as $teacherId) {
                    $assignment->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                        ->orWhereJsonContains('class.gv_chinh_json', $teacherId)
                        ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId)
                        ->orWhereJsonContains('class.gv_phu_json', $teacherId);
                }
            })
            ->select([
                'class.id',
                'class.id_gv',
                'class.id_gv2',
                'class.gv_chinh_json',
                'class.gv_phu_json',
            ])
            ->get();
    }

    /**
     * Decode teacher identifiers stored in a class JSON field.
     *
     * @param string|null $encodedIds
     *
     * @return array
     */
    private function decodeTeacherIds(?string $encodedIds): array
    {
        $teacherIds = json_decode((string)$encodedIds, true);

        if (!is_array($teacherIds)) {
            return [];
        }

        return array_map('intval', $teacherIds);
    }

    /**
     * Get completed online session counts keyed by class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    private function getOnlineCompletedSessionCounts(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', CenterClassSessionConstants::COMPLETED_SESSION_STATUSES)
            ->groupBy('center_lhp_id')
            ->selectRaw('center_lhp_id, COUNT(*) AS completed_count')
            ->pluck('completed_count', 'center_lhp_id');
    }

    /**
     * Get completed offline session counts keyed by class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    private function getOfflineCompletedSessionCounts(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_lich_day')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED)
            ->groupBy('center_lhp_id')
            ->selectRaw('center_lhp_id, COUNT(*) AS completed_count')
            ->pluck('completed_count', 'center_lhp_id');
    }

    /**
     * Get published student rating statistics keyed by class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    private function getClassRatingStatistics(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_danh_gia AS evaluation')
            ->whereIn('evaluation.center_lhp_id', $classIds)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->groupBy('evaluation.center_lhp_id')
            ->select('evaluation.center_lhp_id')
            ->selectRaw('SUM(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS score_sum')
            ->selectRaw('COUNT(evaluation.id) AS rating_count')
            ->get()
            ->keyBy('center_lhp_id');
    }

    /**
     * Build SQL that normalizes legacy evaluation scores to five stars.
     *
     * @param string $column
     *
     * @return string
     */
    private function normalizedEvaluationScoreSql(string $column): string
    {
        $legacyMax = CenterClassEvaluationConstants::LEGACY_SCORE_MAX;
        $scoreMax = CenterClassEvaluationConstants::SCORE_MAX;
        $scoreMin = CenterClassEvaluationConstants::SCORE_MIN;

        return "CASE WHEN {$column} > {$legacyMax} THEN {$scoreMax} "
            . "WHEN {$column} > {$scoreMax} THEN {$column} / 2.0 "
            . "WHEN {$column} < {$scoreMin} THEN {$scoreMin} ELSE {$column} END";
    }

    /**
     * Apply filter parameters to a teacher query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['q'])) {
            $kw = '%' . trim($filters['q']) . '%';
            $query->where(function ($sub) use ($kw) {
                $sub->where('gv.hodem', 'LIKE', $kw)
                    ->orWhere('gv.ten', 'LIKE', $kw)
                    ->orWhere('gv.email', 'LIKE', $kw)
                    ->orWhere('gv.phone', 'LIKE', $kw)
                    ->orWhere('gv.username', 'LIKE', $kw)
                    ->orWhere('gv.ma_gv', 'LIKE', $kw)
                    ->orWhere(DB::raw("TRIM(CONCAT(IFNULL(gv.hodem, ''), ' ', IFNULL(gv.ten, '')))"), 'LIKE', $kw)
                    ->orWhere(DB::raw("TRIM(CONCAT(IFNULL(gv.ma_gv, ''), ' ', IFNULL(gv.hodem, ''), ' ', IFNULL(gv.ten, '')))"), 'LIKE', $kw);
            });
        }

        if (isset($filters['gioitinh']) && '' !== (string)$filters['gioitinh']) {
            $query->where('gv.gioitinh', $filters['gioitinh']);
        }

        if (isset($filters['status']) && '' !== (string)$filters['status']) {
            $query->where('gv.is_activated', $filters['status']);
        }
    }
}
