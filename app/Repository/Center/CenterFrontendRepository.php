<?php

namespace App\Repository\Center;

use App\Constants\CenterExamPublicationConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\HomepageConfigConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CenterFrontendRepository
{
    private const HOME_STATS_CACHE_KEY = 'center_frontend:home_stats:v1';
    private const HOME_STATS_TTL_SECONDS = 120;
    private const PUBLIC_TESTS_CACHE_PREFIX = 'center_frontend:public_tests:v1:';
    private const PUBLIC_TESTS_TTL_SECONDS = 45;
    private const EXAM_ROUNDS_CACHE_PREFIX = 'center_frontend:exam_rounds:v1:';
    private const EXAM_ROUNDS_TTL_SECONDS = 60;

    /**
     * Invalidate cached public online test lists and active exam rounds across all sites.
     *
     * @return void
     */
    public static function forgetPublicTestListCache(): void
    {
        foreach (['edura', 'kotora', 'default'] as $site) {
            Cache::forget(self::EXAM_ROUNDS_CACHE_PREFIX . $site);
            Cache::forget(self::PUBLIC_TESTS_CACHE_PREFIX . $site . ':guest');
            Cache::forget(self::PUBLIC_TESTS_CACHE_PREFIX . $site . ':student');
        }
    }

    /**
     * Get aggregate counters for the home page.
     *
     * @return array
     */
    public function getHomeStats(): array
    {
        return Cache::remember(self::HOME_STATS_CACHE_KEY, self::HOME_STATS_TTL_SECONDS, static function (): array {
            return [
                'programs' => DB::table('table_center_program')->whereNull('deleted_at')->count(),
                'courses' => DB::table('table_center_khoa_hoc')->whereNull('deleted_at')->count(),
                'classes' => DB::table('table_center_lophocphan')
                    ->whereIn('trang_thai', ['active', 'dang_dien_ra', 'sap_mo', 'draft', 1])
                    ->whereNull('deleted_at')
                    ->count(),
                'students' => DB::table('table_center_sv_lophocphan')->distinct('masv')->count('masv'),
                'teachers' => DB::table('table_giangvien')->where('is_center', 1)->count(),
            ];
        });
    }

    /**
     * Get featured programs ordered by course count.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getFeaturedPrograms(int $limit = 6): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->where('trang_thai', 'active')
            ->orderByRaw('(
                SELECT COUNT(*) FROM table_center_khoa_hoc
                WHERE program_id = table_center_program.id AND deleted_at IS NULL
            ) DESC')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get active paid courses for the home page.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getActiveCourses(int $limit = 8): Collection
    {
        return DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereIn('kh.trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES)
            ->whereNull('kh.deleted_at')
            ->where('kh.hoc_phi', '>', 0)
            ->where(function ($query) {
                $query->where('kh.access_type', '!=', 'free')->orWhereNull('kh.access_type');
            })
            ->select(...$this->homeCourseListColumns())
            ->orderByDesc('kh.created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get free courses for the home page.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getFreeCourses(int $limit = 4): Collection
    {
        return DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereNull('kh.deleted_at')
            ->whereIn('kh.trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES)
            ->where(function ($query) {
                $query->where('kh.hoc_phi', 0)->orWhere('kh.access_type', 'free');
            })
            ->select(...$this->homeCourseListColumns())
            ->orderByDesc('kh.created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Count courses grouped by program id.
     *
     * @param array $programIds
     *
     * @return array<int, int>
     */
    public function getCourseCountsByProgramIds(array $programIds): array
    {
        if (empty($programIds)) {
            return [];
        }

        return DB::table('table_center_khoa_hoc')
            ->whereIn('program_id', $programIds)
            ->whereNull('deleted_at')
            ->select('program_id')
            ->selectRaw('COUNT(*) AS course_count')
            ->groupBy('program_id')
            ->pluck('course_count', 'program_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();
    }

    /**
     * Count distinct students grouped by program id.
     *
     * @param array $programIds
     *
     * @return array<int, int>
     */
    public function getDistinctStudentCountsByProgramIds(array $programIds): array
    {
        if (empty($programIds)) {
            return [];
        }

        return DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->whereIn('lhp.program_id', $programIds)
            ->select('lhp.program_id')
            ->selectRaw('COUNT(DISTINCT sv.masv) AS student_count')
            ->groupBy('lhp.program_id')
            ->pluck('student_count', 'program_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();
    }

    /**
     * Get average approved review ratings grouped by program id.
     *
     * @param array $programIds
     *
     * @return array<int, float>
     */
    public function getAverageRatingsByProgramIds(array $programIds): array
    {
        return collect($this->getApprovedRatingStatsByProgramIds($programIds))
            ->map(fn ($row) => (float)$row->avg_rating)
            ->all();
    }

    /**
     * Get approved rating avg and count keyed by program id.
     *
     * @param array $programIds
     *
     * @return array<int, object>
     */
    public function getApprovedRatingStatsByProgramIds(array $programIds): array
    {
        if (empty($programIds)) {
            return [];
        }

        $result = [];

        foreach ($programIds as $programId) {
            $programId = (int)$programId;
            $courseIds = $this->getCourseIdsByProgramId($programId);

            $stat = DB::table('table_center_reviews as r')
                ->whereIn('r.khoa_hoc_id', $courseIds)
                ->where('r.is_approved', 1)
                ->selectRaw('ROUND(AVG(r.rating), 1) AS avg_rating')
                ->selectRaw('COUNT(r.id) AS review_count')
                ->first();

            $avgRating = round((float)($stat->avg_rating ?? 0), 1);
            $reviewCount = (int)($stat->review_count ?? 0);

            $result[$programId] = (object)[
                'avg_rating' => $avgRating,
                'avg_rating_display' => number_format($avgRating, 1),
                'review_count' => $reviewCount,
            ];
        }

        return $result;
    }

    /**
     * Get programs for the public listing page.
     *
     * @param string|null $search
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getProgramsListing(?string $search, int $perPage = 12): LengthAwarePaginator
    {
        $query = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->where('trang_thai', 'active')
            ->select('id', 'ten', 'thumbnail', 'mota', 'created_at');

        if ($search) {
            $query->where('ten', 'LIKE', '%' . $search . '%');
        }

        return $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();
    }

    /**
     * Count classes grouped by course id.
     *
     * @param array $courseIds
     *
     * @return array<int, int>
     */
    public function getClassCountsByCourseIds(array $courseIds): array
    {
        if (empty($courseIds)) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('visibility')
                    ->orWhere('visibility', CenterClassLifecycleConstants::VISIBILITY_PUBLIC);
            })
            ->select('khoa_hoc_id')
            ->selectRaw('COUNT(*) AS class_count')
            ->groupBy('khoa_hoc_id')
            ->pluck('class_count', 'khoa_hoc_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();
    }

    /**
     * Count enrolled students grouped by course id.
     *
     * @param array $courseIds
     *
     * @return array<int, int>
     */
    public function getStudentCountsByCourseIds(array $courseIds): array
    {
        if (empty($courseIds)) {
            return [];
        }

        return DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->select('lhp.khoa_hoc_id')
            ->selectRaw('COUNT(*) AS student_count')
            ->groupBy('lhp.khoa_hoc_id')
            ->pluck('student_count', 'khoa_hoc_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();
    }

    /**
     * Get one course with program info for the detail page.
     *
     * @param int $courseId
     *
     * @return object|null
     */
    public function getCourseDetail(int $courseId): ?object
    {
        return DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->where('kh.id', $courseId)
            ->whereNull('kh.deleted_at')
            ->select('kh.*', 'ct.ten as program_name', 'ct.mota as program_desc')
            ->first();
    }

    /**
     * Get homework fields displayed in a public course preview.
     *
     * @param int $homeworkId
     *
     * @return object|null
     */
    public function getPublicHomeworkPreview(int $homeworkId): ?object
    {
        return DB::table('table_center_bai_tap')
            ->where('id', $homeworkId)
            ->first(['id', 'ten', 'mo_ta', 'loai_bai_tap', 'file_path', 'file_name']);
    }

    /**
     * Get homework titles and descriptions for program sessions.
     *
     * @return Collection
     */
    public function getHomeworksForProgramSessions(): Collection
    {
        return DB::table('table_center_bai_tap')->get(['id', 'ten', 'mo_ta']);
    }

    /**
     * Get the materials attached to a homework preview.
     *
     * @param int $homeworkId
     *
     * @return Collection
     */
    public function getPublicHomeworkMaterials(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_files')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get(['file_name', 'file_path', 'ghi_chu']);
    }

    /**
     * Get the task items attached to a homework preview.
     *
     * @param int $homeworkId
     *
     * @return Collection
     */
    public function getPublicHomeworkItems(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_items')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get(['noi_dung', 'ghi_chu']);
    }

    /**
     * Get question text without grading data for a homework preview.
     *
     * @param int $homeworkId
     *
     * @return Collection
     */
    public function getPublicHomeworkQuestions(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get(['content_snapshot']);
    }

    /**
     * Get published exam information for a public course preview.
     *
     * @param int $examId
     *
     * @return object|null
     */
    public function getPublicExamInformation(int $examId): ?object
    {
        return DB::table('table_center_exam')
            ->where('id', $examId)
            ->where('status', 'published')
            ->where('is_active', 1)
            ->first(['id', 'title', 'description', 'exam_code', 'duration_minutes', 'total_score', 'question_generation_mode']);
    }

    /**
     * Get exam section structure without questions or answers.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getPublicExamSections(int $examId): Collection
    {
        return DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['section_code', 'section_name', 'question_count', 'duration_minutes', 'section_score', 'language_code', 'question_types_json', 'selection_rules_json']);
    }

    /**
     * Get stable public sample questions from one configured source.
     *
     * @param array $source
     * @param array $excludedIds
     * @param int $limit
     * @param array $allowedTypes
     * @param int|null $subjectId
     * @param string|null $languageTag
     *
     * @return Collection
     */
    public function getPublicSampleQuestionsForSource(array $source, array $excludedIds, int $limit, array $allowedTypes = [], ?int $subjectId = null, ?string $languageTag = null): Collection
    {
        if ('group' === ($source['type'] ?? 'category')) {
            $groupId = (int)($source['group_id'] ?? 0);

            if ($groupId <= 0) {
                return collect();
            }

            $query = DB::table('table_center_question_group_item')
                ->where('group_id', $groupId)
                ->whereNotNull('noi_dung')
                ->where('noi_dung', '!=', '');

            if ([] !== $excludedIds) {
                $query->whereNotIn('id', $excludedIds);
            }

            if ([] !== $allowedTypes) {
                $query->whereIn('loai_cau_hoi', $allowedTypes);
            }

            return $query->orderBy('thu_tu')->orderBy('id')->limit($limit)
                ->get(['id', 'noi_dung']);
        }

        $categoryId = (int)($source['category_id'] ?? 0);

        if ($categoryId <= 0) {
            return collect();
        }

        $query = DB::table('table_center_question_bank')
            ->where('category_id', $categoryId)
            ->whereNull('parent_id')
            ->where('trang_thai', 'active')
            ->where('is_public', 1)
            ->where('access_scope', 'public');

        if ([] !== $excludedIds) {
            $query->whereNotIn('id', $excludedIds);
        }

        if ([] !== $allowedTypes) {
            $query->whereIn('loai', $allowedTypes);
        }

        if ($subjectId) {
            $query->where('monhoc_id', $subjectId);
        }

        if ($languageTag) {
            $query->where('tag', $languageTag);
        }

        return $query->orderBy('id')->limit($limit)
            ->get(['id', 'noi_dung', 'dap_an_a', 'dap_an_b', 'dap_an_c', 'dap_an_d']);
    }

    /**
     * Get stable sample stems from fixed exam questions.
     *
     * @param int $examId
     * @param string|null $sectionCode
     * @param int $limit
     *
     * @return Collection
     */
    public function getPublicFixedExamSampleQuestions(int $examId, ?string $sectionCode, int $limit): Collection
    {
        return DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->where('section_code', $sectionCode)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit($limit)
            ->get(['id', 'content as noi_dung']);
    }

    /**
     * Get public metadata for a legacy exam without loading question references.
     *
     * @param int $examId
     *
     * @return object|null
     */
    public function getPublicLegacyExamInformation(int $examId): ?object
    {
        return DB::table('table_center_de_thi')
            ->where('id', $examId)
            ->where('is_active', 1)
            ->first([
                'id',
                'ten as title',
                'mo_ta as description',
                'thoi_gian_phut as duration_minutes',
                'so_cau as question_count',
                'diem_toi_da as total_score',
                'noi_dung_json',
            ]);
    }

    /**
     * Get public sample stems from a legacy exam's linked questions.
     *
     * @param array $questionIds
     *
     * @return Collection
     */
    public function getPublicLegacyExamSampleQuestions(array $questionIds): Collection
    {
        if ([] === $questionIds) {
            return collect();
        }

        return DB::table('table_center_question_bank')
            ->whereIn('id', $questionIds)
            ->whereNull('parent_id')
            ->where('trang_thai', 'active')
            ->where('is_public', 1)
            ->where('access_scope', 'public')
            ->get(['id', 'noi_dung', 'dap_an_a', 'dap_an_b', 'dap_an_c', 'dap_an_d'])
            ->sortBy(fn ($question) => array_search((int)$question->id, $questionIds, true))
            ->values();
    }

    /**
     * Get active classes for a course.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    public function getCourseClasses(int $courseId): Collection
    {
        return DB::table('table_center_lophocphan as lhp')
            ->leftJoin('table_giangvien as gv', 'gv.id', '=', 'lhp.id_gv')
            ->where('lhp.khoa_hoc_id', $courseId)
            ->whereNull('lhp.deleted_at')
            ->where('lhp.trang_thai', '!=', CenterClassLifecycleConstants::STATUS_CANCELLED)
            ->where(function ($query): void {
                $query->whereNull('lhp.visibility')
                    ->orWhere('lhp.visibility', CenterClassLifecycleConstants::VISIBILITY_PUBLIC);
            })
            ->select(
                'lhp.id',
                'lhp.ten_lop',
                'lhp.ma_lop',
                'lhp.program_id',
                'lhp.khoa_hoc_id',
                'lhp.ngay_bat_dau',
                'lhp.ngay_ket_thuc',
                'lhp.lich_hoc',
                'lhp.so_luong_toi_da',
                'lhp.trang_thai',
                'lhp.visibility',
                'lhp.participant_visibility',
                DB::raw("CONCAT(gv.hodem,' ',gv.ten) AS gv_name")
            )
            ->get();
    }

    /**
     * Get class statistics grouped by class id.
     *
     * @param array $classIds
     *
     * @return array<int, array{student_count: int, session_count: int, completed_sessions: int}>
     */
    public function getClassStatisticsByIds(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $studentCounts = DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 0)
            ->select('center_lhp_id')
            ->selectRaw('COUNT(*) AS student_count')
            ->groupBy('center_lhp_id')
            ->pluck('student_count', 'center_lhp_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();

        $sessionCounts = DB::table('table_center_buoihoc')
            ->whereIn('center_lhp_id', $classIds)
            ->select('center_lhp_id')
            ->selectRaw('COUNT(*) AS session_count')
            ->groupBy('center_lhp_id')
            ->pluck('session_count', 'center_lhp_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();

        $completedSessionCounts = DB::table('table_center_buoihoc')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 'completed')
            ->select('center_lhp_id')
            ->selectRaw('COUNT(*) AS completed_sessions')
            ->groupBy('center_lhp_id')
            ->pluck('completed_sessions', 'center_lhp_id')
            ->map(fn ($count) => (int)$count)
            ->toArray();

        $statistics = [];

        foreach ($classIds as $classId) {
            $statistics[$classId] = [
                'student_count' => $studentCounts[$classId] ?? 0,
                'session_count' => $sessionCounts[$classId] ?? 0,
                'completed_sessions' => $completedSessionCounts[$classId] ?? 0,
            ];
        }

        return $statistics;
    }

    /**
     * Count class enrollments for a course.
     *
     * @param int $courseId
     *
     * @return int
     */
    public function countClassEnrolledByCourse(int $courseId): int
    {
        return (int)DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('lhp.khoa_hoc_id', $courseId)
            ->count();
    }

    /**
     * Count active course access records.
     *
     * @param int $courseId
     *
     * @return int
     */
    public function countActiveCourseAccess(int $courseId): int
    {
        return (int)DB::table('table_center_course_access')
            ->where('khoa_hoc_id', $courseId)
            ->where('is_active', 1)
            ->count();
    }

    /**
     * Sum max student capacity for a course.
     *
     * @param int $courseId
     *
     * @return int|null
     */
    public function sumMaxStudentsByCourse(int $courseId): ?int
    {
        $sum = DB::table('table_center_lophocphan')
            ->where('khoa_hoc_id', $courseId)
            ->whereNull('deleted_at')
            ->sum('so_luong_toi_da');

        return $sum ? (int)$sum : null;
    }

    /**
     * Get course ids with active access for one lead.
     *
     * @param int $leadId
     * @param array $courseIds
     *
     * @return array
     */
    public function getActiveCourseAccessCourseIds(int $leadId, array $courseIds): array
    {
        if ([] === $courseIds || $leadId <= 0) {
            return [];
        }

        return DB::table('table_center_course_access')
            ->where('lead_id', $leadId)
            ->whereIn('khoa_hoc_id', $courseIds)
            ->where('is_active', 1)
            ->pluck('khoa_hoc_id')
            ->map(fn ($courseId) => (int)$courseId)
            ->all();
    }

    /**
     * Get enrolled class ids keyed by course id for one student.
     *
     * @param string $masv
     * @param array $courseIds
     *
     * @return array
     */
    public function getEnrolledClassIdsByCourseIds(string $masv, array $courseIds): array
    {
        if ([] === $courseIds || '' === $masv) {
            return [];
        }

        return DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('sv.masv', $masv)
            ->where('sv.trang_thai', 0)
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->whereNull('lhp.deleted_at')
            ->orderBy('lhp.id')
            ->select('lhp.khoa_hoc_id', 'lhp.id')
            ->get()
            ->unique('khoa_hoc_id')
            ->mapWithKeys(fn ($row) => [(int)$row->khoa_hoc_id => (int)$row->id])
            ->all();
    }

    /**
     * Get course ids with pending class assignment requests for one student.
     *
     * @param string $masv
     * @param array $courseIds
     *
     * @return array
     */
    public function getPendingAssignmentCourseIds(string $masv, array $courseIds): array
    {
        if ([] === $courseIds || '' === $masv || !Schema::hasTable('table_center_class_assignment_requests')) {
            return [];
        }

        return DB::table('table_center_class_assignment_requests')
            ->where('masv', $masv)
            ->whereIn('khoa_hoc_id', $courseIds)
            ->where('trang_thai', 'pending')
            ->pluck('khoa_hoc_id')
            ->map(fn ($courseId) => (int)$courseId)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Get first class id keyed by course id.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function getFirstClassIdsByCourseIds(array $courseIds): array
    {
        if ([] === $courseIds) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('visibility')
                    ->orWhere('visibility', CenterClassLifecycleConstants::VISIBILITY_PUBLIC);
            })
            ->orderBy('id')
            ->select('khoa_hoc_id', 'id')
            ->get()
            ->unique('khoa_hoc_id')
            ->mapWithKeys(fn ($row) => [(int)$row->khoa_hoc_id => (int)$row->id])
            ->all();
    }

    /**
     * Get programs by ids.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramsByIds(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program')
            ->whereIn('id', $programIds)
            ->whereNull('deleted_at')
            ->get();
    }

    /**
     * Get an active program for a public detail page.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function getPublicProgramById(int $programId): ?object
    {
        return DB::table('table_center_program')
            ->where('id', $programId)
            ->whereNull('deleted_at')
            ->where('trang_thai', 'active')
            ->first([
                'id', 'version_id', 'current_revision_id', 'ma', 'ten', 'tac_gia', 'mota',
                'video_intro_url', 'gia_tu', 'danh_muc_id', 'level', 'muc_tieu', 'diem_manh',
                'so_buoi_hoc', 'so_buoi_nghi_toi_da', 'so_ngay_bao_luu', 'quy_dinh_dang_ky',
                'yeu_cau_chuong_trinh', 'dieu_kien_tot_nghiep', 'cert_name', 'cert_desc',
                'cert_template_id', 'cert_required_subjects', 'coordinates_json', 'cert_bg_image',
                'tags', 'thumbnail', 'trang_thai', 'created_by', 'created_at', 'updated_at',
                'category_id', 'program_line',
            ]);
    }

    /**
     * Get first class id per program for a course.
     *
     * @param int $courseId
     * @param array $programIds
     *
     * @return array<int, int>
     */
    public function getProgramClassIdsByCourse(int $courseId, array $programIds): array
    {
        if (empty($programIds)) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->where('khoa_hoc_id', $courseId)
            ->whereIn('program_id', $programIds)
            ->whereNull('deleted_at')
            ->select('program_id')
            ->selectRaw('MIN(id) AS class_id')
            ->groupBy('program_id')
            ->pluck('class_id', 'program_id')
            ->map(fn ($classId) => (int)$classId)
            ->toArray();
    }

    /**
     * Get active lesson contents grouped by class id.
     *
     * @param array $classIds
     *
     * @return array<int, Collection>
     */
    public function getLessonContentsByClassIds(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        return DB::table('table_center_lesson_contents')
            ->whereIn('center_lhp_id', $classIds)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn ($lesson) => (int)$lesson->center_lhp_id)
            ->map(fn (Collection $items) => $items->values())
            ->toArray();
    }

    /**
     * Get lessons with chapter metadata for a class.
     *
     * @param int|null $classId
     *
     * @return Collection
     */
    public function getLessonsWithChapters(?int $classId): Collection
    {
        if (!$classId) {
            return collect();
        }

        return DB::table('table_center_lesson_contents as lc')
            ->leftJoin('table_center_lesson_chapters as ch', 'ch.id', '=', 'lc.chapter_id')
            ->where('lc.center_lhp_id', $classId)
            ->where('lc.is_active', 1)
            ->select('lc.*', 'ch.title as chapter_title', 'ch.sort_order as chapter_sort_order')
            ->orderBy('ch.sort_order')
            ->orderBy('lc.sort_order')
            ->orderBy('lc.id')
            ->get();
    }

    /**
     * Get active lessons for a class.
     *
     * @param int|null $classId
     *
     * @return Collection
     */
    public function getActiveLessonsByClassId(?int $classId): Collection
    {
        if (!$classId) {
            return collect();
        }

        return DB::table('table_center_lesson_contents')
            ->where('center_lhp_id', $classId)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get approved reviews for a course.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    public function getApprovedReviewsByCourse(int $courseId): Collection
    {
        return DB::table('table_center_reviews as r')
            ->leftJoin('table_center_leads as l', 'l.id', '=', 'r.lead_id')
            ->where('r.khoa_hoc_id', $courseId)
            ->where('r.is_approved', 1)
            ->select('r.*', 'l.ho_ten as reviewer_name', 'l.email as reviewer_email')
            ->orderByDesc('r.created_at')
            ->get();
    }

    /**
     * Get approved reviews for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getApprovedReviewsByProgramId(int $programId): Collection
    {
        return $this->approvedReviewsByProgramQuery($programId)
            ->orderByDesc('r.created_at')
            ->get();
    }

    /**
     * Get paginated approved reviews for a program.
     *
     * @param int $programId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getApprovedReviewsByProgramIdPaginated(int $programId, int $perPage): LengthAwarePaginator
    {
        return $this->approvedReviewsByProgramQuery($programId)
            ->orderByDesc('r.created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get rating summary for a program.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function getApprovedRatingSummaryByProgramId(int $programId): ?object
    {
        return $this->approvedProgramReviewsBaseQuery($programId)
            ->selectRaw('COUNT(r.id) as review_count')
            ->selectRaw('ROUND(AVG(r.rating), 1) as avg_rating')
            ->first();
    }

    /**
     * Get rating distribution counts for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getApprovedRatingDistributionByProgramId(int $programId): Collection
    {
        return $this->approvedProgramReviewsBaseQuery($programId)
            ->select('r.rating')
            ->selectRaw('COUNT(r.id) as total')
            ->groupBy('r.rating')
            ->get();
    }

    /**
     * Get active FAQs for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getActiveFaqsByProgramId(int $programId): Collection
    {
        return DB::table('table_center_faq')
            ->where('program_id', $programId)
            ->where('is_active', true)
            ->orderBy('thu_tu')
            ->select('id', 'program_id', 'cau_hoi', 'tra_loi', 'thu_tu', 'is_active')
            ->get();
    }

    /**
     * Get one class for the public detail page.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function getPublicClassDetail(int $classId): ?object
    {
        return DB::table('table_center_lophocphan AS lhp')
            ->leftJoin('table_giangvien AS gv', 'gv.id', '=', 'lhp.id_gv')
            ->leftJoin('table_center_khoa_hoc AS kh', 'kh.id', '=', 'lhp.khoa_hoc_id')
            ->leftJoin('table_center_program AS ct', 'ct.id', '=', 'lhp.program_id')
            ->where('lhp.id', $classId)
            ->whereNull('lhp.deleted_at')
            ->select(
                'lhp.id',
                'lhp.ten_lop',
                'lhp.khoa_hoc_id',
                'lhp.id_gv',
                'lhp.id_gv2',
                'lhp.gv_chinh_json',
                'lhp.gv_phu_json',
                'lhp.lich_hoc',
                'lhp.phong',
                'lhp.visibility',
                'lhp.participant_visibility',
                DB::raw("CONCAT(gv.hodem,' ',gv.ten) AS gv_name"),
                'kh.ten AS khoa_name',
                'ct.ten AS program_name'
            )
            ->first();
    }

    /**
     * Check whether a student is enrolled in a class.
     *
     * @param int $classId
     * @param string $studentCode
     *
     * @return bool
     */
    public function isStudentEnrolledInClass(int $classId, string $studentCode): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode)
            ->where(function ($query): void {
                $query->where('trang_thai', 0)
                    ->orWhere('trang_thai', 'active');
            })
            ->exists();
    }

    /**
     * Check whether a teacher is assigned to a class.
     *
     * @param object $class
     * @param string $email
     *
     * @return bool
     */
    public function isTeacherAssignedToClass(object $class, string $email): bool
    {
        $teacherId = DB::table('table_giangvien')
            ->whereRaw('LOWER(email) = ?', [strtolower(trim($email))])
            ->value('id');

        if (!$teacherId) {
            return false;
        }

        $teacherIds = array_filter([
            (int)($class->id_gv ?? 0),
            (int)($class->id_gv2 ?? 0),
            ...$this->decodeIntegerArray($class->gv_chinh_json ?? null),
            ...$this->decodeIntegerArray($class->gv_phu_json ?? null),
        ]);

        return in_array((int)$teacherId, array_unique($teacherIds), true);
    }

    /**
     * Get class sessions for the public detail page.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getPublicClassSessions(int $classId): Collection
    {
        return DB::table('table_center_buoihoc')
            ->where('center_lhp_id', $classId)
            ->select(
                'id',
                'buoi_so',
                'tieu_de',
                'ngay_hoc',
                'gio_bat_dau',
                'gio_ket_thuc',
                'trang_thai'
            )
            ->orderBy('buoi_so')
            ->get();
    }

    /**
     * Get enrolled students for the public class detail page.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getPublicClassStudents(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_sinhvien AS s', 's.masv', '=', 'sv.masv')
            ->where('sv.center_lhp_id', $classId)
            ->select(
                'sv.masv',
                's.hodem',
                's.ten'
            )
            ->get();
    }

    /**
     * Get class quizzes with aggregate result statistics.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getPublicClassQuizzes(int $classId): Collection
    {
        $resultStats = DB::table('table_center_baithi_ketqua')
            ->select('baithi_buoi_id')
            ->selectRaw('COUNT(*) AS total_took')
            ->selectRaw(
                'AVG(CASE WHEN trang_thai = ? THEN diem END) AS avg_score',
                ['graded']
            )
            ->groupBy('baithi_buoi_id');

        return DB::table('table_center_baithi_buoi AS quiz')
            ->leftJoinSub($resultStats, 'result_stats', function ($join): void {
                $join->on('result_stats.baithi_buoi_id', '=', 'quiz.id');
            })
            ->where('quiz.center_lhp_id', $classId)
            ->select(
                'quiz.id',
                'quiz.tieu_de',
                'quiz.loai',
                'quiz.thoi_gian_phut',
                'quiz.ngay_thi',
                'quiz.trang_thai'
            )
            ->selectRaw('COALESCE(result_stats.total_took, 0) AS total_took')
            ->selectRaw('result_stats.avg_score')
            ->orderBy('quiz.ngay_thi')
            ->get();
    }

    /**
     * Get class attendance counters.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getPublicClassAttendanceCounts(int $classId): array
    {
        $counts = DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->selectRaw('COUNT(*) AS total_count')
            ->selectRaw(
                'SUM(CASE WHEN trang_thai = ? THEN 1 ELSE 0 END) AS present_count',
                ['present']
            )
            ->first();

        return [
            'total' => (int)($counts->total_count ?? 0),
            'present' => (int)($counts->present_count ?? 0),
        ];
    }

    /**
     * Get one review by lead and course.
     *
     * @param int $leadId
     * @param int $courseId
     *
     * @return object|null
     */
    public function getReviewByLeadAndCourse(int $leadId, int $courseId): ?object
    {
        return DB::table('table_center_reviews')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $courseId)
            ->first();
    }

    /**
     * Get exams visible on the public online test page.
     *
     * @param bool $isStudentViewer
     * @param CarbonInterface $now
     * @param string|null $siteCode
     *
     * @return Collection
     */
    public function getPublicOnlineTests(bool $isStudentViewer, CarbonInterface $now, ?string $siteCode = null): Collection
    {
        $siteKey = $siteCode ?: 'default';
        $cacheKey = self::PUBLIC_TESTS_CACHE_PREFIX . $siteKey . ':' . ($isStudentViewer ? 'student' : 'guest');
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return collect($cached)->map(static fn (array $row): object => (object)$row);
        }

        $questionStats = DB::table('table_center_exam_question AS question')
            ->whereRaw('LOWER(TRIM(question.type)) <> ?', ['group_header'])
            ->whereNot(function ($query) {
                $query->whereIn(DB::raw('UPPER(TRIM(question.type))'), ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'])
                    ->whereExists(function ($children) {
                        $children->selectRaw('1')
                            ->from('table_center_exam_question AS child')
                            ->whereColumn('child.parent_id', 'question.id');
                    });
            })
            ->select('question.exam_id', DB::raw('COUNT(*) AS question_count'))
            ->groupBy('question.exam_id');

        $attemptStats = DB::table('table_center_exam_attempt')
            ->where('status', CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED)
            ->where('site_code', $siteCode)
            ->select('exam_id', DB::raw('COUNT(*) AS completed_count'))
            ->groupBy('exam_id');

        $results = DB::table('table_center_exam AS e')
            ->leftJoin('table_center_category AS cat', 'e.category_id', '=', 'cat.id')
            ->leftJoin('table_center_category AS parent_cat', 'cat.parent_id', '=', 'parent_cat.id')
            ->leftJoin('table_center_lophocphan AS clhp', 'e.center_lhp_id', '=', 'clhp.id')
            ->leftJoinSub($questionStats, 'qs', function ($join) {
                $join->on('qs.exam_id', '=', 'e.id');
            })
            ->leftJoinSub($attemptStats, 'ats', function ($join) {
                $join->on('ats.exam_id', '=', 'e.id');
            })
            ->where('e.status', KiemTraCuoiHocPhanConstants::STATUS_PUBLISHED)
            ->where(function ($query) use ($siteCode): void {
                $query->where(function ($kind): void {
                    $kind->whereNull('e.exam_kind')->orWhere('e.exam_kind', '<>', CenterLeadConstants::EXAM_KIND_MOCK_TEST);
                })
                    ->orWhereExists(function ($sites) use ($siteCode): void {
                        $sites->selectRaw('1')->from(CenterExamPublicationConstants::TABLE . ' AS publication')
                            ->whereColumn('publication.category_id', 'e.category_id')->where('publication.site_code', $siteCode);
                    });
            })
            ->where(function ($query) {
                $query->whereNull('e.category_id')
                    ->orWhere(function ($categoryQuery) {
                        $categoryQuery->where('cat.is_active', 1)
                            ->where(function ($parentQuery) {
                                $parentQuery->whereNull('cat.parent_id')
                                    ->orWhere('parent_cat.is_active', 1);
                            });
                    });
            })
            ->where(function ($query) use ($now) {
                $query->whereNull('e.start_time')
                    ->orWhere('e.start_time', '<=', $now)
                    ->orWhere('parent_cat.slug', KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG);
            })
            ->where(function ($query) use ($isStudentViewer) {
                $query->where('e.audience_mode', CenterLeadConstants::AUDIENCE_MODE_GUEST_ALLOWED);

                if ($isStudentViewer) {
                    $query->orWhere(function ($studentQuery) {
                        $studentQuery->where('e.exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST)
                            ->where('e.audience_mode', CenterLeadConstants::AUDIENCE_MODE_STUDENT_ONLY);
                    });
                }
            })
            ->select(
                'e.id',
                'e.title',
                'e.description',
                'e.audience_mode',
                'e.duration_minutes',
                'e.pass_score',
                'e.max_attempts',
                'e.start_time',
                'e.end_time',
                'e.updated_at',
                'e.password',
                'e.language_code',
                'e.framework_code',
                'e.level_code',
                'e.exam_kind',
                'e.question_generation_mode',
                'e.category_id',
                'cat.ten AS category_name',
                'cat.thu_tu AS category_sort_order',
                'parent_cat.slug AS category_parent_slug',
                'clhp.ten_lop',
                DB::raw('COALESCE(qs.question_count, 0) AS question_count'),
                DB::raw('COALESCE(ats.completed_count, 0) AS completed_count')
            )
            ->orderByRaw('CASE WHEN e.category_id IS NULL THEN 1 ELSE 0 END')
            ->orderBy('cat.ten')
            ->orderBy('e.title')
            ->get();

        Cache::put(
            $cacheKey,
            $results->map(static fn (object $row): array => (array)$row)->values()->all(),
            self::PUBLIC_TESTS_TTL_SECONDS
        );

        return $results;
    }

    /**
     * Get active exam round categories for the public online test page.
     *
     * @param string|null $siteCode
     *
     * @return Collection
     */
    public function getActiveExamRoundCategories(?string $siteCode = null): Collection
    {
        $cacheKey = self::EXAM_ROUNDS_CACHE_PREFIX . ($siteCode ?: 'default');
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return collect($cached)->map(static fn (array $row): object => (object)$row);
        }

        $rounds = DB::table('table_center_category AS child')
            ->join('table_center_category AS parent', 'child.parent_id', '=', 'parent.id')
            ->where('child.loai', 'de_thi')
            ->where('child.is_active', 1)
            ->where('parent.is_active', 1)
            ->where('parent.slug', KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG)
            ->whereExists(function ($sites) use ($siteCode): void {
                $sites->selectRaw('1')->from(CenterExamPublicationConstants::TABLE . ' AS publication')
                    ->whereColumn('publication.category_id', 'child.id')->where('publication.site_code', $siteCode);
            })
            ->select('child.id', 'child.ten', 'child.thu_tu')
            ->orderBy('child.thu_tu')
            ->orderBy('child.id')
            ->get();

        Cache::put(
            $cacheKey,
            $rounds->map(static fn (object $row): array => (array)$row)->values()->all(),
            self::EXAM_ROUNDS_TTL_SECONDS
        );

        return $rounds;
    }

    /**
     * Get all course IDs linked to a program ID.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getCourseIdsByProgramId(int $programId): array
    {
        $directIds = DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->where(function ($query) use ($programId): void {
                $query->where('program_id', $programId)
                    ->orWhere('program_id', (string)$programId)
                    ->orWhere('program_id', 'LIKE', '%"' . $programId . '"%')
                    ->orWhere('program_id', 'LIKE', '%:' . $programId . '%');
            })
            ->pluck('id')
            ->toArray();

        $pivotIds = DB::table('table_center_khoa_hoc_program')
            ->where('program_id', $programId)
            ->pluck('khoa_hoc_id')
            ->toArray();

        $classIds = DB::table('table_center_lophocphan')
            ->where('program_id', $programId)
            ->whereNotNull('khoa_hoc_id')
            ->whereNull('deleted_at')
            ->pluck('khoa_hoc_id')
            ->toArray();

        $courseIds = array_values(array_unique(array_filter(array_map('intval', array_merge($directIds, $pivotIds, $classIds)))));

        return !empty($courseIds) ? $courseIds : [0];
    }

    /**
     * Find one course with program metadata for preview page.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findCoursePreviewById(int $id): ?object
    {
        return DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->where('kh.id', $id)
            ->whereNull('kh.deleted_at')
            ->select('kh.*', 'ct.ten as program_name', 'ct.mota as program_desc')
            ->first();
    }

    /**
     * Get active preview lesson contents for a course.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    public function getCoursePreviewLessons(int $courseId): Collection
    {
        return DB::table('table_center_lesson_contents')
            ->where('center_lhp_id', function ($q) use ($courseId): void {
                $q->select('id')
                    ->from('table_center_lophocphan')
                    ->where('khoa_hoc_id', $courseId)
                    ->limit(1);
            })
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Check whether a lead has active purchase access to a course.
     *
     * @param int $leadId
     * @param int $courseId
     *
     * @return bool
     */
    public function leadHasCourseAccess(int $leadId, int $courseId): bool
    {
        return DB::table('table_center_course_access')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $courseId)
            ->where('is_active', 1)
            ->exists();
    }

    /**
     * Count total students enrolled in classes of a course.
     *
     * @param int $courseId
     *
     * @return int
     */
    public function countCourseClassEnrollments(int $courseId): int
    {
        return DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('lhp.khoa_hoc_id', $courseId)
            ->count();
    }

    /**
     * Count active course access records for a course.
     *
     * @param int $courseId
     *
     * @return int
     */
    public function countCourseAccessRecords(int $courseId): int
    {
        return DB::table('table_center_course_access')
            ->where('khoa_hoc_id', $courseId)
            ->where('is_active', 1)
            ->count();
    }

    /**
     * Select columns used by home course cards.
     *
     * @return array
     */
    private function homeCourseListColumns(): array
    {
        return [
            'kh.id',
            'kh.ten',
            'kh.thumbnail_url',
            'kh.hoc_phi',
            'kh.access_type',
            'kh.ngay_bat_dau',
            'kh.trang_thai',
            'ct.ten as program_name',
        ];
    }

    /**
     * Decode a JSON array of integer identifiers.
     *
     * @param string|null $value
     *
     * @return array
     */
    private function decodeIntegerArray(?string $value): array
    {
        if (!$value) {
            return [];
        }

        $decoded = json_decode($value, true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter(
            array_map('intval', $decoded),
            fn (int $id): bool => $id > 0
        ));
    }

    /**
     * Build base query for approved reviews linked to a program.
     *
     * @param int $programId
     *
     * @return Builder
     */
    private function approvedProgramReviewsBaseQuery(int $programId): Builder
    {
        $courseIds = $this->getCourseIdsByProgramId($programId);

        return DB::table('table_center_reviews as r')
            ->join('table_center_khoa_hoc as kh', 'r.khoa_hoc_id', '=', 'kh.id')
            ->whereIn('r.khoa_hoc_id', $courseIds)
            ->where('r.is_approved', 1);
    }

    /**
     * Build select query for approved program review rows.
     *
     * @param int $programId
     *
     * @return Builder
     */
    private function approvedReviewsByProgramQuery(int $programId): Builder
    {
        return $this->approvedProgramReviewsBaseQuery($programId)
            ->leftJoin('table_center_leads as l', 'r.lead_id', '=', 'l.id')
            ->leftJoin('table_sinhvien as s', 'r.masv', '=', 's.masv')
            ->select(
                'r.id',
                'r.rating',
                'r.comment',
                'r.created_at',
                'r.khoa_hoc_id',
                'kh.ten as course_name',
                'l.ho_ten as lead_name',
                'l.avatar_url as lead_avatar',
                's.anhthe as sv_avatar',
                DB::raw("CONCAT(IFNULL(s.hodem, ''), ' ', IFNULL(s.ten, '')) as sv_name")
            );
    }
}
