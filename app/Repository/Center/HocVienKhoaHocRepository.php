<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HocVienKhoaHocRepository
{
    /**
     * @param array<int, int> $enrolledClassIds
     *
     * @return array<int, int>
     */
    public function getEnrolledCourseIds(array $enrolledClassIds, array $activeStatuses = []): array
    {
        if (empty($enrolledClassIds)) {
            return [];
        }

        $query = DB::table('table_center_lophocphan')
            ->whereIn('id', $enrolledClassIds)
            ->whereNotNull('khoa_hoc_id')
            ->whereNull('deleted_at');

        if (!empty($activeStatuses)) {
            $query->whereIn('trang_thai', $activeStatuses);
        }

        return $query->pluck('khoa_hoc_id')
            ->unique()
            ->toArray();
    }

    /**
     * @param array<int, int> $visibleCourseIds
     *
     * @return Collection
     */
    public function getVisibleCoursesWithProgramNamesAndRating(array $visibleCourseIds): Collection
    {
        if (empty($visibleCourseIds)) {
            return collect();
        }

        return DB::table('table_center_khoa_hoc AS kh')
            ->leftJoin('table_center_khoa_hoc_program AS kp', 'kp.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', 'kp.program_id', '=', 'p.id')
            ->whereIn('kh.id', $visibleCourseIds)
            ->whereNull('kh.deleted_at')
            ->select('kh.*',
                DB::raw("GROUP_CONCAT(DISTINCT p.ten ORDER BY kp.thu_tu SEPARATOR ', ') AS program_names"),
                DB::raw("COALESCE(NULLIF(kh.thumbnail, ''), (SELECT p1.thumbnail FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.thumbnail IS NOT NULL AND p1.thumbnail != '' LIMIT 1), (SELECT p2.thumbnail FROM table_center_program p2 JOIN table_center_khoa_hoc_program kp2 ON p2.id = kp2.program_id WHERE kp2.khoa_hoc_id = kh.id AND p2.thumbnail IS NOT NULL AND p2.thumbnail != '' LIMIT 1)) AS resolved_thumbnail"),
                DB::raw("COALESCE(NULLIF(kh.video_intro_url, ''), NULLIF(kh.video_intro, ''), (SELECT p1.video_intro_url FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.video_intro_url IS NOT NULL AND p1.video_intro_url != '' LIMIT 1), (SELECT p3.video_intro_url FROM table_center_program p3 JOIN table_center_khoa_hoc_program kp3 ON p3.id = kp3.program_id WHERE kp3.khoa_hoc_id = kh.id AND p3.video_intro_url IS NOT NULL AND p3.video_intro_url != '' LIMIT 1)) AS resolved_video_intro"),
                DB::raw('(SELECT ROUND(AVG(rating),1) FROM table_center_reviews WHERE khoa_hoc_id=kh.id AND is_approved=1) AS avg_rating')
            )
            ->groupBy('kh.id')
            ->orderByDesc('kh.id')
            ->get();
    }

    /**
     * @param array<int, int> $courseIds
     *
     * @return Collection
     */
    public function getProgramsByCourseIds(array $courseIds): Collection
    {
        if (empty($courseIds)) {
            return collect();
        }

        return DB::table('table_center_khoa_hoc_program AS kp')
            ->join('table_center_program AS p', 'kp.program_id', '=', 'p.id')
            ->whereIn('kp.khoa_hoc_id', $courseIds)
            ->select('p.*', 'kp.khoa_hoc_id', 'kp.thu_tu')
            ->orderBy('kp.thu_tu')
            ->get()
            ->groupBy('khoa_hoc_id');
    }

    /**
     * @param int $courseId
     * @param array<int, string> $activeStatuses
     *
     * @return int
     */
    public function countActiveClassesForCourse(int $courseId, array $activeStatuses): int
    {
        return DB::table('table_center_lophocphan')
            ->where('khoa_hoc_id', $courseId)
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', $activeStatuses)
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->count();
    }

    /**
     * @param array<int, int> $enrolledClassIds
     *
     * @return Collection
     */
    public function getOrphanClasses(array $enrolledClassIds): Collection
    {
        if (empty($enrolledClassIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->whereIn('c.id', $enrolledClassIds)
            ->whereNull('c.deleted_at')
            ->whereNull('c.khoa_hoc_id')
            ->select(
                'c.*',
                'p.ten AS ten_chuong_trinh',
                'hp.tenhocphan',
                DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"),
                DB::raw('(SELECT COUNT(*) FROM table_center_lesson_contents WHERE center_lhp_id=c.id) AS lesson_count')
            )
            ->orderByDesc('c.id')
            ->get();
    }

    /**
     * @param int $courseId
     *
     * @return object|null
     */
    public function getCourseById(int $courseId): ?object
    {
        return DB::table('table_center_khoa_hoc AS kh')
            ->where('kh.id', $courseId)
            ->whereNull('kh.deleted_at')
            ->select(
                'kh.*',
                DB::raw("COALESCE(NULLIF(kh.thumbnail, ''), (SELECT p1.thumbnail FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.thumbnail IS NOT NULL AND p1.thumbnail != '' LIMIT 1), (SELECT p2.thumbnail FROM table_center_program p2 JOIN table_center_khoa_hoc_program kp2 ON p2.id = kp2.program_id WHERE kp2.khoa_hoc_id = kh.id AND p2.thumbnail IS NOT NULL AND p2.thumbnail != '' LIMIT 1)) AS resolved_thumbnail"),
                DB::raw("COALESCE(NULLIF(kh.video_intro_url, ''), NULLIF(kh.video_intro, ''), (SELECT p1.video_intro_url FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.video_intro_url IS NOT NULL AND p1.video_intro_url != '' LIMIT 1), (SELECT p3.video_intro_url FROM table_center_program p3 JOIN table_center_khoa_hoc_program kp3 ON p3.id = kp3.program_id WHERE kp3.khoa_hoc_id = kh.id AND p3.video_intro_url IS NOT NULL AND p3.video_intro_url != '' LIMIT 1)) AS resolved_video_intro")
            )
            ->first();
    }

    /**
     * @param int $courseId
     *
     * @return Collection
     */
    public function getCoursePrograms(int $courseId): Collection
    {
        return DB::table('table_center_khoa_hoc_program AS kp')
            ->join('table_center_program AS p', 'kp.program_id', '=', 'p.id')
            ->where('kp.khoa_hoc_id', $courseId)
            ->select('p.*', 'kp.thu_tu')
            ->orderBy('kp.thu_tu')
            ->get();
    }

    /**
     * @param string $masv
     * @param array<int, string> $activeStatuses
     *
     * @return array<int, int>
     */
    public function getStudentActiveEnrolledClassIds(string $masv, array $activeStatuses): array
    {
        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('sv.masv', $masv)
            ->where('sv.trang_thai', 0)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', $activeStatuses)
            ->where(function (Builder $query): void {
                $query->whereNull('lhp.participant_visibility')
                    ->orWhere(
                        'lhp.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('sv.center_lhp_id')
            ->toArray();
    }

    /**
     * Get participant-visible classes assigned to a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentLearningClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'enrollment.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_program AS program', 'class.program_id', '=', 'program.id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'class.id',
                'class.program_id',
                'class.programs_json',
                'class.id_hocphan',
                'program.ten AS program_name'
            )
            ->get();
    }

    /**
     * @param int $courseId
     * @param array<int, string> $activeStatuses
     *
     * @return int
     */
    public function countCourseStudents(int $courseId, array $activeStatuses): int
    {
        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('lhp.khoa_hoc_id', $courseId)
            ->where('sv.trang_thai', 0)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', $activeStatuses)
            ->distinct('sv.masv')
            ->count('sv.masv');
    }

    /**
     * @param int $courseId
     *
     * @return Collection
     */
    public function getCourseReviews(int $courseId): Collection
    {
        return DB::table('table_center_reviews AS r')
            ->leftJoin('table_center_leads AS l', 'r.lead_id', '=', 'l.id')
            ->leftJoin('table_sinhvien AS sv', DB::raw('r.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->where('r.khoa_hoc_id', $courseId)
            ->where('r.is_approved', 1)
            ->select(
                'r.*',
                DB::raw("COALESCE(TRIM(CONCAT(IFNULL(sv.hodem,''),' ',IFNULL(sv.ten,''))), l.ho_ten, 'Học viên') AS reviewer_name")
            )
            ->orderByDesc('r.created_at')
            ->get();
    }

    /**
     * @param string $masv
     *
     * @return int|null
     */
    public function getLinkedLeadId(string $masv): ?int
    {
        $val = DB::table('table_center_leads')->where('converted_to_masv', $masv)->value('id');

        return $val ? (int)$val : null;
    }

    /**
     * Get active course identifiers owned by a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getOwnedCourseIds(string $masv): Collection
    {
        return DB::table('table_center_course_access AS access')
            ->join('table_center_leads AS lead', 'lead.id', '=', 'access.lead_id')
            ->where('lead.converted_to_masv', $masv)
            ->where('access.is_active', 1)
            ->where(function (Builder $query): void {
                $query->whereNull('access.expires_at')
                    ->orWhere('access.expires_at', '>', now());
            })
            ->pluck('access.khoa_hoc_id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values();
    }

    /**
     * @param int $courseId
     * @param string $masv
     * @param int|null $linkedLeadId
     *
     * @return object|null
     */
    public function getMyReview(int $courseId, string $masv, ?int $linkedLeadId): ?object
    {
        return DB::table('table_center_reviews')
            ->where('khoa_hoc_id', $courseId)
            ->where(function ($q) use ($masv, $linkedLeadId) {
                $q->where('masv', $masv);

                if ($linkedLeadId) {
                    $q->orWhere('lead_id', $linkedLeadId);
                }
            })
            ->first();
    }

    /**
     * @param int $courseId
     * @param string $masv
     * @param int|null $linkedLeadId
     *
     * @return bool
     */
    public function isCourseWishlisted(int $courseId, string $masv, ?int $linkedLeadId): bool
    {
        return DB::table('table_center_wishlist')
            ->where('khoa_hoc_id', $courseId)
            ->where(function ($q) use ($masv, $linkedLeadId) {
                $q->where('masv', $masv);

                if ($linkedLeadId) {
                    $q->orWhere('lead_id', $linkedLeadId);
                }
            })
            ->exists();
    }

    /**
     * @param string $masv
     * @param int $classId
     * @param array<int, string> $activeStatuses
     *
     * @return bool
     */
    public function isStudentActiveInClass(string $masv, int $classId, array $activeStatuses): bool
    {
        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('sv.masv', $masv)
            ->where('sv.center_lhp_id', $classId)
            ->where('sv.trang_thai', 0)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', $activeStatuses)
            ->where(function (Builder $query): void {
                $query->whereNull('lhp.participant_visibility')
                    ->orWhere(
                        'lhp.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * @param int $classId
     *
     * @return object|null
     */
    public function getClassDetailWithTeacher(int $classId): ?object
    {
        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->where('c.id', $classId)
            ->whereNull('c.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select('c.*', 'p.ten AS ten_chuong_trinh', DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"))
            ->first();
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramTailieu(int $programId): Collection
    {
        return DB::table('table_center_tailieu')
            ->where('program_id', $programId)
            ->where('is_public', 1)
            ->orderBy('id')
            ->get();
    }

    /**
     * Get active FAQs for a program, including general FAQs (no program assigned).
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getFaqsForProgram(int $programId): Collection
    {
        return DB::table('table_center_faq')
            ->where('is_active', true)
            ->where(function ($query) use ($programId) {
                $query->where('program_id', $programId)
                    ->orWhereNull('program_id');
            })
            ->orderBy('thu_tu')
            ->select('id', 'program_id', 'cau_hoi', 'tra_loi', 'thu_tu')
            ->get();
    }

    /**
     * Get active general and program-specific FAQs.
     *
     * @param array<int, int> $programIds
     *
     * @return Collection
     */
    public function getFaqsForPrograms(array $programIds): Collection
    {
        return DB::table('table_center_faq')
            ->where('is_active', true)
            ->where(function (Builder $query) use ($programIds): void {
                $query->whereNull('program_id');

                if (!empty($programIds)) {
                    $query->orWhereIn('program_id', $programIds);
                }
            })
            ->orderBy('program_id')
            ->orderBy('thu_tu')
            ->select('id', 'program_id', 'cau_hoi', 'tra_loi', 'thu_tu')
            ->get();
    }

    /**
     * @param string $masv
     * @param string $contentType
     * @param int $contentId
     * @param int|null $classId
     *
     * @return object|null
     */
    public function getProgressRecord(string $masv, string $contentType, int $contentId, ?int $classId = null): ?object
    {
        return DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', $contentType)
            ->where('content_id', $contentId)
            ->where('center_lhp_id', $classId)
            ->first(['id', 'completed']);
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updateProgressRecord(int $id, array $data): int
    {
        return DB::table('table_center_progress')->where('id', $id)->update($data);
    }

    /**
     * @param array $data
     *
     * @return bool
     */
    public function insertProgressRecord(array $data): bool
    {
        return DB::table('table_center_progress')->insert($data);
    }

    /**
     * @param array<int, int> $enrolledIds
     *
     * @return Collection
     */
    public function getEnrolledClassesSummary(array $enrolledIds): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('id', $enrolledIds)
            ->whereNull('deleted_at')
            ->select('id', 'ten_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * @param array<int, int> $enrolledIds
     * @param string $search
     * @param int $classFilter
     * @param string $sortBy
     *
     * @return Collection
     */
    public function searchLessonContents(array $enrolledIds, string $search, int $classFilter, string $sortBy): Collection
    {
        $q = DB::table('table_center_lesson_contents AS lc')->join('table_center_lophocphan AS c', 'lc.center_lhp_id', '=', 'c.id');

        if (!empty($enrolledIds)) {
            $q->whereIn('lc.center_lhp_id', $enrolledIds);
        } else {
            $q->whereRaw('1=0');
        }

        if ($search) {
            $q->where(fn ($sq) => $sq->where('lc.title', 'LIKE', "%{$search}%")->orWhere('c.ten_lop', 'LIKE', "%{$search}%"));
        }

        if ($classFilter) {
            $q->where('lc.center_lhp_id', $classFilter);
        }

        $q->select('lc.*', 'c.ten_lop');
        match ($sortBy) {
            'oldest' => $q->orderBy('lc.id', 'asc'),
            'class' => $q->orderBy('c.ten_lop')->orderBy('lc.sort_order')->orderBy('lc.id'),
            default => $q->orderBy('lc.id', 'desc'),
        };

        return $q->get();
    }

    /**
     * @param string $masv
     * @param array<int, int> $lessonIds
     *
     * @return array<int, int>
     */
    public function getCompletedLessonIdsByContentIds(string $masv, array $lessonIds): array
    {
        return DB::table('table_center_progress')
            ->where('masv', $masv)->where('content_type', 'lesson')->where('completed', 1)
            ->whereIn('content_id', empty($lessonIds) ? [0] : $lessonIds)
            ->pluck('content_id')->map(fn ($id) => (int)$id)->toArray();
    }

    /**
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getClassChapters(int $lhpId): Collection
    {
        return DB::table('table_center_lesson_chapters')
            ->where('center_lhp_id', $lhpId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getClassLessonContentsGroupedByChapter(int $lhpId): Collection
    {
        return DB::table('table_center_lesson_contents AS lc')
            ->leftJoin('table_center_baigiang AS bg', 'lc.baigiang_id', '=', 'bg.id')
            ->where('lc.center_lhp_id', $lhpId)
            ->where('lc.is_active', 1)
            ->orderBy('lc.sort_order')
            ->orderBy('lc.id')
            ->select(
                'lc.*',
                'bg.storage_type AS bg_storage_type',
                'bg.r2_key AS bg_r2_key',
                'bg.url AS bg_url',
                'bg.file_path AS bg_file_path',
                'bg.loai AS bg_loai',
                'bg.ten AS bg_ten'
            )
            ->get()
            ->groupBy('chapter_id');
    }

    /**
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getClassLessonContentsFlat(int $lhpId): Collection
    {
        return DB::table('table_center_lesson_contents AS lc')
            ->leftJoin('table_center_baigiang AS bg', 'lc.baigiang_id', '=', 'bg.id')
            ->where('lc.center_lhp_id', $lhpId)
            ->orderBy('lc.sort_order')
            ->orderBy('lc.id')
            ->select(
                'lc.*',
                'bg.storage_type AS bg_storage_type',
                'bg.r2_key AS bg_r2_key',
                'bg.url AS bg_url',
                'bg.file_path AS bg_file_path',
                'bg.loai AS bg_loai',
                'bg.ten AS bg_ten'
            )
            ->get();
    }

    /**
     * @param int $programId
     *
     * @return array<int, int>
     */
    public function getProgramMonhocIds(int $programId): array
    {
        return DB::table('table_center_program_hocphan')->where('program_id', $programId)->pluck('id_hocphan')->toArray();
    }

    /**
     * @param array<int, int> $monhocIds
     *
     * @return Collection
     */
    public function getBaigiangByMonhocIdsForCurriculum(array $monhocIds): Collection
    {
        if (empty($monhocIds)) {
            return collect();
        }

        return DB::table('table_center_baigiang AS bg')
            ->leftJoin('table_center_monhoc AS m', 'bg.monhoc_id', '=', 'm.id')
            ->whereIn('bg.monhoc_id', $monhocIds)->where('bg.is_active', 1)
            ->select(
                'bg.id', 'bg.ten AS title', 'bg.url AS content_url',
                DB::raw("'video' as content_type"), 'bg.mo_ta AS description', 'bg.sort_order',
                'bg.id AS baigiang_id',
                'bg.storage_type AS bg_storage_type',
                'bg.r2_key AS bg_r2_key',
                'bg.url AS bg_url',
                'bg.file_path AS bg_file_path',
                'bg.loai AS bg_loai',
                'bg.ten AS bg_ten'
            )
            ->orderBy('bg.sort_order')->orderBy('bg.id')
            ->get();
    }

    /**
     * @param int $programId
     *
     * @return object|null
     */
    public function getProgramById(int $programId): ?object
    {
        return DB::table('table_center_program')->where('id', $programId)->first();
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramHocphansWithMonhoc(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->leftJoin('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->select('ph.*', 'm.ten_monhoc', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS lesson_sessions_json'))
            ->get();
    }

    /**
     * @return Collection
     */
    public function getAllActiveBaigiangKeyed(): Collection
    {
        return DB::table('table_center_baigiang')->where('is_active', 1)->get()->keyBy('id');
    }

    /**
     * @return Collection
     */
    public function getAllActiveBaitapKeyed(): Collection
    {
        return DB::table('table_center_bai_tap')->get()->keyBy('id');
    }

    /**
     * @return Collection
     */
    public function getAllActiveDethiKeyed(): Collection
    {
        return DB::table('table_center_de_thi')->get()->keyBy('id');
    }

    /**
     * @return Collection
     */
    public function getAllCenterExamsKeyed(): Collection
    {
        return DB::table('table_center_exam')
            ->leftJoin(
                DB::raw('(SELECT exam_id, COUNT(*) AS real_question_count FROM table_center_exam_question GROUP BY exam_id) AS q'),
                'table_center_exam.id',
                '=',
                'q.exam_id'
            )
            ->select('table_center_exam.*', 'q.real_question_count')
            ->get()
            ->keyBy('id');
    }

    /**
     * @return Collection
     */
    public function getAllTailieuKeyed(): Collection
    {
        return DB::table('table_center_tailieu')->get()->keyBy('id');
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getStandaloneExamsForProgram(int $programId): Collection
    {
        return DB::table('table_center_program_exam AS pe')
            ->join('table_center_exam AS dt', 'pe.exam_id', '=', 'dt.id')
            ->where('pe.program_id', $programId)
            ->orderBy('pe.thu_tu')
            ->orderBy('pe.id')
            ->select('dt.*')
            ->get();
    }

    /**
     * @param int $courseId
     *
     * @return array<int, int>
     */
    public function getCourseProgramPivotIds(int $courseId): array
    {
        return DB::table('table_center_khoa_hoc_program')
            ->where('khoa_hoc_id', $courseId)
            ->orderBy('thu_tu')
            ->pluck('program_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();
    }

    /**
     * @param int $courseId
     *
     * @return mixed
     */
    public function getCourseProgramIdValue(int $courseId): mixed
    {
        return DB::table('table_center_khoa_hoc')->where('id', $courseId)->value('program_id');
    }

    /**
     * @param int $classId
     *
     * @return object|null
     */
    public function getClassById(int $classId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->first();
    }

    /**
     * Get class with exclusive lock for enrollment.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function getClassForEnrollmentLock(int $classId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->lockForUpdate()
            ->first();
    }

    /**
     * Check whether student has active access to a course.
     *
     * @param string $masv
     * @param int $courseId
     *
     * @return bool
     */
    public function hasActiveCourseAccess(string $masv, int $courseId): bool
    {
        return DB::table('table_center_course_access AS ca')
            ->join('table_center_leads AS l', 'l.id', '=', 'ca.lead_id')
            ->where('l.converted_to_masv', $masv)
            ->where('ca.khoa_hoc_id', $courseId)
            ->where('ca.is_active', 1)
            ->where(function ($q) {
                $q->whereNull('ca.expires_at')
                    ->orWhere('ca.expires_at', '>', now());
            })
            ->exists();
    }

    /**
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    public function isStudentEnrolledInClass(string $masv, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Get enrolled class IDs for a student.
     *
     * @param string $masv
     *
     * @return array<int, int>
     */
    public function getStudentEnrolledClassIds(string $masv): array
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('enrollment.center_lhp_id')
            ->map(static fn ($id): int => (int)$id)
            ->all();
    }

    /**
     * Build query for active courses on the student catalog page.
     *
     * @return Builder
     */
    public function getCatalogCoursesQuery(): Builder
    {
        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->orderBy('ten');
    }

    /**
     * Build query for catalog classes linked to a course.
     *
     * @return Builder
     */
    public function getCatalogClassesQuery(): Builder
    {
        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->whereNotNull('c.khoa_hoc_id')
            ->whereNull('c.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'c.*',
                DB::raw("TRIM(CONCAT(IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS so_hv')
            )
            ->orderByDesc('c.id');
    }

    /**
     * Build query for catalog classes that are not linked to any course.
     *
     * @return Builder
     */
    public function getCatalogOrphanClassesQuery(): Builder
    {
        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->whereNull('c.khoa_hoc_id')
            ->whereNull('c.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'c.*',
                DB::raw("TRIM(CONCAT(IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS so_hv')
            )
            ->orderByDesc('c.id');
    }

    /**
     * Enroll a student into a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return void
     */
    public function enrollStudentInClass(string $masv, int $classId): void
    {
        DB::table('table_center_sv_lophocphan')->insert([
            'masv' => $masv,
            'center_lhp_id' => $classId,
            'trang_thai' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete course review for a student and update average rating.
     *
     * @param string $masv
     * @param int $khoaHocId
     *
     * @return bool
     */
    public function deleteCourseReview(string $masv, int $khoaHocId): bool
    {
        $deleted = DB::table('table_center_reviews')
            ->where('khoa_hoc_id', $khoaHocId)
            ->where('masv', $masv)
            ->delete();

        if ($deleted > 0) {
            $this->recalculateCourseRating($khoaHocId);

            return true;
        }

        return false;
    }

    /**
     * Recalculate and update average rating of a course.
     *
     * @param int $khoaHocId
     *
     * @return void
     */
    public function recalculateCourseRating(int $khoaHocId): void
    {
        $avg = DB::table('table_center_reviews')
            ->where('khoa_hoc_id', $khoaHocId)
            ->where('is_approved', 1)
            ->avg('rating');

        DB::table('table_center_khoa_hoc')
            ->where('id', $khoaHocId)
            ->update(['rating' => $avg ? round($avg, 1) : 0]);
    }
}
