<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterHomeworkConstants;
use App\Constants\HocVienAssessmentConstants;
use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SinhVienHomeWorkRepository
{
    /**
     * Read enrolled class metadata for mobile homework in one query.
     *
     * @param string $studentCode
     * @param int|null $classId
     *
     * @return Collection
     */
    public function getMobileEnrolledClasses(string $studentCode, ?int $classId = null): Collection
    {
        return DB::table('table_center_sv_lophocphan AS membership')
            ->join('table_center_lophocphan AS class', 'membership.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_khoa_hoc AS course', 'class.khoa_hoc_id', '=', 'course.id')
            ->leftJoin('table_center_program AS program', DB::raw('COALESCE(class.program_id, course.program_id)'), '=', 'program.id')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->where('membership.masv', $studentCode)
            ->where('membership.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere('class.participant_visibility', CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC);
            })
            ->when(null !== $classId, fn (Builder $query) => $query->where('class.id', $classId))
            ->select([
                'class.id', 'class.ten_lop', 'class.khoa_hoc_id',
                'course.ten AS ten_khoa_hoc', 'program.ten AS ten_chuong_trinh', 'program.tags AS program_tags',
                DB::raw("CONCAT(COALESCE(teacher.hodem, ''), ' ', COALESCE(teacher.ten, '')) AS ten_gv"),
            ])
            ->distinct()
            ->get();
    }

    /**
     * Read only direct homework for the permitted classes.
     *
     * @param array $classIds
     * @param int|null $homeworkId
     *
     * @return Collection
     */
    public function getMobileDirectHomework(array $classIds, ?int $homeworkId = null): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->whereIn('bt.center_lhp_id', $classIds)
            ->where(fn (Builder $query) => $query->whereNull('bt.trang_thai')->orWhere('bt.trang_thai', '<>', CenterHomeworkConstants::STATUS_DRAFT))
            ->when(null !== $homeworkId, fn (Builder $query) => $query->where('bt.id', $homeworkId))
            ->select($this->getMobileHomeworkSelectColumns())
            ->get();
    }

    /**
     * Read non-draft homework referenced by effective class curricula.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getMobileHomeworkResources(array $ids): Collection
    {
        if (empty($ids)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->whereIn('bt.id', $ids)
            ->where(fn (Builder $query) => $query->whereNull('bt.trang_thai')->orWhere('bt.trang_thai', '<>', CenterHomeworkConstants::STATUS_DRAFT))
            ->select($this->getMobileHomeworkSelectColumns())
            ->get()
            ->keyBy('id');
    }

    /**
     * Load program classification once instead of per homework item.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getHomeworkProgramMetadata(array $ids): Collection
    {
        if (empty($ids)) {
            return collect();
        }

        return DB::table('table_center_program')
            ->whereIn('id', $ids)
            ->get(['id', 'ten', 'tags'])
            ->keyBy('id');
    }

    /**
     * Get enrolled classes for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getEnrolledClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS svl')
            ->join('table_center_lophocphan AS lhp', 'svl.center_lhp_id', '=', 'lhp.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'lhp.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS pc', 'lhp.program_id', '=', 'pc.id')
            ->leftJoin('table_center_program AS pk', 'kh.program_id', '=', 'pk.id')
            ->leftJoin('table_giangvien AS gv', 'lhp.id_gv', '=', 'gv.id')
            ->where('svl.masv', $masv)
            ->where('svl.trang_thai', 0)
            ->whereNull('lhp.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('lhp.participant_visibility')
                    ->orWhere(
                        'lhp.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'lhp.*',
                'kh.ten AS ten_khoa_hoc',
                DB::raw('COALESCE(lhp.program_id, kh.program_id) AS resolved_program_id'),
                DB::raw('COALESCE(pc.ten, pk.ten) AS ten_chuong_trinh'),
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ten_gv")
            )
            ->get();
    }

    /**
     * Get class-scoped homework for enrolled classes.
     *
     * @param array $enrolledIds
     * @param string $masv
     *
     * @return Collection
     */
    public function getClassHomework(array $enrolledIds, string $masv): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->join('table_center_lophocphan AS c', 'bt.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS pc', 'c.program_id', '=', 'pc.id')
            ->leftJoin('table_center_program AS pk', 'kh.program_id', '=', 'pk.id')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->whereIn('bt.center_lhp_id', $enrolledIds)
            ->where(fn (Builder $query) => $query->whereNull('bt.trang_thai')->orWhere('bt.trang_thai', '<>', 'draft'))
            ->select(array_merge(
                $this->getBaseHomeworkSelectColumns(),
                [
                    'c.ten_lop',
                    'c.id AS center_lhp_id_fk',
                    DB::raw("CONCAT('class_', c.id) AS group_key"),
                    'c.khoa_hoc_id',
                    'kh.ten AS ten_khoa_hoc',
                    DB::raw('COALESCE(pc.ten, pk.ten) AS ten_chuong_trinh'),
                    DB::raw('bt.ten AS tieu_de'),
                    DB::raw('bt.mo_ta AS noi_dung'),
                    DB::raw('bt.file_path AS file_dinh_kem'),
                    DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ten_gv"),
                ],
                $this->buildStudentSubmissionSelects($masv, 'c.id')
            ))
            ->orderBy('bt.han_nop', 'desc')
            ->get();
    }

    /**
     * Get program-scoped homework.
     *
     * @param array $enrolledProgramIds
     * @param string $masv
     *
     * @return Collection
     */
    public function getProgramHomework(array $enrolledProgramIds, string $masv): Collection
    {
        if (empty($enrolledProgramIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->join('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->whereIn('bt.program_id', $enrolledProgramIds)
            ->whereNotNull('bt.program_id')
            ->select(array_merge(
                $this->getBaseHomeworkSelectColumns(),
                [
                    DB::raw("CONCAT('Chương trình: ', p.ten) AS ten_lop"),
                    DB::raw('NULL AS center_lhp_id_fk'),
                    DB::raw("CONCAT('program_', p.id) AS group_key"),
                    DB::raw('NULL AS khoa_hoc_id'),
                    DB::raw('NULL AS ten_khoa_hoc'),
                    'p.ten AS ten_chuong_trinh',
                    DB::raw('bt.ten AS tieu_de'),
                    DB::raw('bt.mo_ta AS noi_dung'),
                    DB::raw('bt.file_path AS file_dinh_kem'),
                    DB::raw('NULL AS ten_gv'),
                ],
                $this->buildStudentSubmissionSelects($masv)
            ))
            ->orderBy('bt.han_nop', 'desc')
            ->get();
    }

    /**
     * Get unassigned program homework by program ids.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramHomeworkByProgramIds(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->join('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->whereIn('bt.program_id', $programIds)
            ->whereNull('bt.center_lhp_id')
            ->where(fn (Builder $query) => $query->whereNull('bt.trang_thai')->orWhere('bt.trang_thai', '<>', 'draft'))
            ->select('bt.*', 'p.ten AS ten_chuong_trinh')
            ->orderBy('bt.id', 'desc')
            ->get();
    }

    /**
     * Get curriculum homework rows by homework ids.
     *
     * @param array $curriculumHomeworkIds
     * @param string $masv
     *
     * @return Collection
     */
    public function getCurriculumHomeworkByIds(array $curriculumHomeworkIds, string $masv): Collection
    {
        if (empty($curriculumHomeworkIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->whereIn('bt.id', $curriculumHomeworkIds)
            ->where(fn (Builder $query) => $query->whereNull('bt.trang_thai')->orWhere('bt.trang_thai', '<>', 'draft'))
            ->select(array_merge(
                $this->getBaseHomeworkSelectColumns(),
                [
                    DB::raw('NULL AS ten_lop'),
                    DB::raw('NULL AS center_lhp_id_fk'),
                    DB::raw('NULL AS group_key'),
                    DB::raw('NULL AS khoa_hoc_id'),
                    DB::raw('NULL AS ten_khoa_hoc'),
                    DB::raw('NULL AS ten_chuong_trinh'),
                    DB::raw('bt.ten AS tieu_de'),
                    DB::raw('bt.mo_ta AS noi_dung'),
                    DB::raw('bt.file_path AS file_dinh_kem'),
                    DB::raw('NULL AS ten_gv'),
                ],
                $this->buildStudentSubmissionSelects($masv)
            ))
            ->get()
            ->keyBy('id');
    }

    /**
     * Get program session rows for curriculum homework mapping.
     *
     * @param array $allProgramIds
     *
     * @return Collection
     */
    public function getProgramSessionRows(array $allProgramIds): Collection
    {
        if (empty($allProgramIds)) {
            return collect();
        }

        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $allProgramIds)
            ->select('ph.program_id', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
            ->get();
    }

    /**
     * Get enrolled module ids for program ids.
     *
     * @param array $enrolledProgramIds
     *
     * @return array
     */
    public function getEnrolledMonhocIds(array $enrolledProgramIds): array
    {
        if (empty($enrolledProgramIds)) {
            return [];
        }

        return DB::table('table_center_program_hocphan')
            ->whereIn('program_id', $enrolledProgramIds)
            ->pluck('id_hocphan')
            ->unique()
            ->toArray();
    }

    /**
     * Get VOD homework for enrolled modules.
     *
     * @param array $enrolledMonhocIds
     * @param string $masv
     *
     * @return Collection
     */
    public function getVodHomework(array $enrolledMonhocIds, string $masv): Collection
    {
        if (empty($enrolledMonhocIds)) {
            return collect();
        }

        return DB::table('table_center_bai_tap AS bt')
            ->leftJoin('table_center_monhoc AS mh', 'bt.hocphan_id', '=', 'mh.id')
            ->leftJoin('table_center_baigiang AS bg', 'bt.baigiang_id', '=', 'bg.id')
            ->whereIn('bt.hocphan_id', $enrolledMonhocIds)
            ->whereNotNull('bt.hocphan_id')
            ->where(fn (Builder $query) => $query->whereNull('bt.trang_thai')->orWhere('bt.trang_thai', '<>', 'draft'))
            ->select(array_merge(
                $this->getBaseHomeworkSelectColumns(),
                [
                    'mh.ten_monhoc',
                    'bg.ten AS ten_baigiang',
                    DB::raw('bt.ten AS tieu_de'),
                    DB::raw('bt.mo_ta AS noi_dung'),
                    DB::raw('NULL AS ten_lop'),
                    DB::raw('NULL AS ten_gv'),
                    DB::raw('NULL AS ten_khoa_hoc'),
                ],
                $this->buildStudentSubmissionSelects($masv)
            ))
            ->orderBy('bt.id', 'desc')
            ->get();
    }

    /**
     * Bulk load submissions for curriculum homework.
     *
     * @param string $masv
     * @param array $homeworkIds
     * @param array $centerLhpIds
     *
     * @return Collection
     */
    public function bulkLoadSubmissions(string $masv, array $homeworkIds, array $centerLhpIds): Collection
    {
        if (empty($homeworkIds)) {
            return collect();
        }

        $columns = [
            'id',
            'bai_tap_id',
            'masv',
            'ngay_nop',
            'diem',
            'nhan_xet',
            'grading_status',
            'submit_status',
            'created_at',
        ];

        $allColumns = $this->getSubmissionColumns();

        if (in_array('center_lhp_id', $allColumns, true)) {
            $columns[] = 'center_lhp_id';
        }

        if (in_array('is_result_published', $allColumns, true)) {
            $columns[] = 'is_result_published';
        }

        if (in_array('final_score', $allColumns, true)) {
            $columns[] = 'final_score';
        }

        if ($this->hasAttemptNoColumn()) {
            $columns[] = 'attempt_no';
        }

        $query = DB::table('table_center_bai_tap_nop')
            ->where('masv', $masv)
            ->whereIn('bai_tap_id', $homeworkIds);

        if (!empty($centerLhpIds) && in_array('center_lhp_id', $allColumns, true)) {
            $query->whereIn('center_lhp_id', $centerLhpIds);
        }

        return $query->select($columns)->get();
    }

    /**
     * Get homework detail with related joins.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getHomeworkDetail(int $id): ?object
    {
        return DB::table('table_center_bai_tap AS bt')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_monhoc AS m', 'bt.monhoc_id', '=', 'm.id')
            ->leftJoin('table_center_monhoc AS mhp', 'bt.hocphan_id', '=', 'mhp.id')
            ->leftJoin('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->leftJoin('table_center_program AS lp', 'l.program_id', '=', 'lp.id')
            ->leftJoin('table_center_program AS kp', 'kh.program_id', '=', 'kp.id')
            ->where('bt.id', $id)
            ->select(array_merge(
                $this->getBaseHomeworkSelectColumns(),
                [
                    DB::raw("COALESCE(l.ten_lop, CONCAT('Chương trình: ', COALESCE(p.ten, lp.ten, kp.ten))) AS ten_lop"),
                    DB::raw('COALESCE(p.ten, lp.ten, kp.ten) AS ten_chuong_trinh'),
                    'm.ten_monhoc',
                    'mhp.ten_monhoc AS ten_hocphan',
                    DB::raw('bt.ten AS tieu_de'),
                    DB::raw('bt.mo_ta AS noi_dung'),
                    DB::raw('bt.file_path AS file_dinh_kem_path'),
                    DB::raw('bt.file_name AS file_dinh_kem_name'),
                    'bt.mo_ta',
                    'bt.file_path',
                    'bt.file_name',
                ]
            ))
            ->first();
    }

    /**
     * Read configured assignment instructions in their display order.
     *
     * @param int $homeworkId
     *
     * @return Collection
     */
    public function getHomeworkItems(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_items')->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')->orderBy('id')->get(['id', 'noi_dung', 'ghi_chu', 'thu_tu']);
    }

    /**
     * Resolve one attachment without loading the homework's complete file list.
     *
     * @param int $homeworkId
     * @param int $fileId
     *
     * @return object|null
     */
    public function findHomeworkFile(int $homeworkId, int $fileId): ?object
    {
        return DB::table('table_center_bai_tap_files')->where('bai_tap_id', $homeworkId)->where('id', $fileId)
            ->first(['id', 'file_path', 'file_name']);
    }

    /**
     * Get homework attachment files.
     *
     * @param int $homeworkId
     *
     * @return Collection
     */
    public function getHomeworkFiles(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_files')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get();
    }

    /**
     * Find homework by id.
     *
     * @param int $homeworkId
     *
     * @return object|null
     */
    public function findHomework(int $homeworkId): ?object
    {
        return DB::table('table_center_bai_tap')
            ->where('id', $homeworkId)
            ->first();
    }

    /**
     * Find latest submission record.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @return object|null
     */
    public function findLatestSubmission(int $homeworkId, string $masv, ?int $centerLhpId = null): ?object
    {
        $query = DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $homeworkId)
            ->where('masv', $masv);

        $this->applyClassSubmissionScope($query, $centerLhpId);

        if ($this->hasAttemptNoColumn()) {
            $query->orderByDesc('attempt_no');
        }

        return $query
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Find best published submission record.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @return object|null
     */
    public function findBestPublishedSubmission(int $homeworkId, string $masv, ?int $centerLhpId = null): ?object
    {
        if (!in_array('is_result_published', $this->getSubmissionColumns(), true)) {
            return null;
        }

        $query = DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $homeworkId)
            ->where('masv', $masv);

        $this->applyClassSubmissionScope($query, $centerLhpId);

        if (in_array('is_result_published', $this->getSubmissionColumns(), true)) {
            $query->where('is_result_published', 1);
        }

        $query->orderByRaw('COALESCE(final_score, diem, 0) DESC');

        if ($this->hasAttemptNoColumn()) {
            $query->orderByDesc('attempt_no');
        }

        return $query
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Count submission attempts.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @return int
     */
    public function countSubmissionAttempts(int $homeworkId, string $masv, ?int $centerLhpId = null): int
    {
        $query = DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $homeworkId)
            ->where('masv', $masv);

        $this->applyClassSubmissionScope($query, $centerLhpId);

        if (in_array('submit_status', $this->getSubmissionColumns(), true)) {
            $query->where(function (Builder $statusQuery) {
                $statusQuery->whereNull('submit_status')
                    ->orWhere(
                        'submit_status',
                        '<>',
                        HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT
                    );
            });
        }

        return (int)$query->count();
    }

    /**
     * Find submission by id.
     *
     * @param int $submissionId
     *
     * @return object|null
     */
    public function findSubmissionById(int $submissionId): ?object
    {
        return DB::table('table_center_bai_tap_nop')
            ->where('id', $submissionId)
            ->first();
    }

    /**
     * Update submission by id.
     *
     * @param int $submissionId
     * @param array $data
     *
     * @return void
     */
    public function updateSubmissionById(int $submissionId, array $data): void
    {
        if (empty($data)) {
            return;
        }

        DB::table('table_center_bai_tap_nop')
            ->where('id', $submissionId)
            ->update($data);
    }

    /**
     * Insert a new submission and return its id.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertSubmission(array $data): int
    {
        return (int)DB::table('table_center_bai_tap_nop')->insertGetId($data);
    }

    /**
     * Get homework question rows.
     *
     * @param int $homeworkId
     *
     * @return Collection
     */
    public function getHomeworkQuestionRows(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get();
    }

    /**
     * Replace submission answers.
     *
     * @param int $submissionId
     * @param array $rows
     *
     * @return void
     */
    public function replaceSubmissionAnswers(int $submissionId, array $rows): void
    {
        DB::table('table_center_bai_tap_submission_answers')
            ->where('submission_id', $submissionId)
            ->delete();

        if (!empty($rows)) {
            DB::table('table_center_bai_tap_submission_answers')->insert($rows);
        }
    }

    /**
     * Get submission answers.
     *
     * @param int $submissionId
     *
     * @return Collection
     */
    public function getSubmissionAnswers(int $submissionId): Collection
    {
        return DB::table('table_center_bai_tap_submission_answers')
            ->where('submission_id', $submissionId)
            ->orderBy('bai_tap_question_id')
            ->get();
    }

    /**
     * Update one submission answer.
     *
     * @param int $answerId
     * @param array $data
     *
     * @return void
     */
    public function updateSubmissionAnswer(int $answerId, array $data): void
    {
        DB::table('table_center_bai_tap_submission_answers')
            ->where('id', $answerId)
            ->update($data);
    }

    /**
     * Get question bank children by parent ids.
     *
     * @param Collection $parentIds
     *
     * @return Collection
     */
    public function getQuestionBankChildrenByParentIds(Collection $parentIds): Collection
    {
        if ($parentIds->isEmpty()) {
            return collect();
        }

        return DB::table('table_center_question_bank')
            ->whereIn('parent_id', $parentIds)
            ->orderBy('id')
            ->get()
            ->groupBy('parent_id');
    }

    /**
     * Get homework rubric JSON.
     *
     * @param int $homeworkId
     *
     * @return string|null
     */
    public function getHomeworkRubric(int $homeworkId): ?string
    {
        return DB::table('table_center_bai_tap')->where('id', $homeworkId)->value('rubric');
    }

    /**
     * Get question bank rows by ids.
     *
     * @param Collection $bankIds
     *
     * @return Collection
     */
    public function getQuestionBankByIds(Collection $bankIds): Collection
    {
        if ($bankIds->isEmpty()) {
            return collect();
        }

        return DB::table('table_center_question_bank')->whereIn('id', $bankIds)->get()->keyBy('id');
    }

    /**
     * Get question groups with module name.
     *
     * @param Collection $groupIds
     *
     * @return Collection
     */
    public function getQuestionGroups(Collection $groupIds): Collection
    {
        if ($groupIds->isEmpty()) {
            return collect();
        }

        return DB::table('table_center_question_group AS g')
            ->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id')
            ->select('g.*', 'm.ten_monhoc AS mon_hoc_ten')
            ->whereIn('g.id', $groupIds)
            ->get();
    }

    /**
     * Get question group items.
     *
     * @param Collection $groupIds
     *
     * @return Collection
     */
    public function getQuestionGroupItems(Collection $groupIds): Collection
    {
        if ($groupIds->isEmpty()) {
            return collect();
        }

        return DB::table('table_center_question_group_item')
            ->whereIn('group_id', $groupIds)
            ->orderBy('thu_tu')
            ->get()
            ->groupBy('group_id');
    }

    /**
     * Get submission table columns.
     *
     * @return array
     */
    public function getSubmissionColumns(): array
    {
        static $columns = null;

        if (null === $columns) {
            $columns = Schema::hasTable('table_center_bai_tap_nop')
                ? Schema::getColumnListing('table_center_bai_tap_nop')
                : [];
        }

        return $columns;
    }

    /**
     * Check whether attempt_no column exists.
     *
     * @return bool
     */
    public function hasAttemptNoColumn(): bool
    {
        return in_array('attempt_no', $this->getSubmissionColumns(), true);
    }

    /**
     * Find a submission by its mobile idempotency key.
     *
     * @param int $homeworkId
     * @param string $studentCode
     * @param string $idempotencyKey
     * @param int|null $classId
     *
     * @return object|null
     */
    public function findSubmissionByIdempotencyKey(int $homeworkId, string $studentCode, string $idempotencyKey, ?int $classId = null): ?object
    {
        if (!in_array('idempotency_key', $this->getSubmissionColumns(), true)) {
            return null;
        }

        return DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $homeworkId)
            ->where('masv', $studentCode)
            ->where('idempotency_key', $idempotencyKey)
            ->when(null !== $classId, fn (Builder $query) => $query->where('center_lhp_id', $classId))
            ->first(['id', 'bai_tap_id', 'center_lhp_id', 'submit_status', 'ngay_nop']);
    }

    /**
     * Insert attachment metadata for a homework submission.
     *
     * @param array $attachments
     *
     * @return void
     */
    public function insertSubmissionAttachments(array $attachments): void
    {
        if (!empty($attachments) && Schema::hasTable('table_center_bai_tap_nop_attachment')) {
            DB::table('table_center_bai_tap_nop_attachment')->insertOrIgnore($attachments);
        }
    }

    /**
     * Get attachments for a homework submission.
     *
     * @param int $submissionId
     *
     * @return Collection
     */
    public function getSubmissionAttachments(int $submissionId): Collection
    {
        if (!Schema::hasTable('table_center_bai_tap_nop_attachment')) {
            return collect();
        }

        return DB::table('table_center_bai_tap_nop_attachment')
            ->where('submission_id', $submissionId)
            ->orderBy('id')
            ->get(['id', 'submission_id', 'file_path', 'file_name', 'file_hash', 'mime_type', 'size_bytes']);
    }

    /**
     * Build student submission select expressions.
     *
     * @param string $masv
     * @param string|null $classExpression
     *
     * @return array
     */
    private function buildStudentSubmissionSelects(string $masv, ?string $classExpression = null): array
    {
        $escapedMasv = $this->escapeMasvForSql($masv);
        $draftStatus = HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT;
        $draftFilter = in_array('submit_status', $this->getSubmissionColumns(), true)
            ? " AND (submit_status IS NULL OR submit_status <> '{$draftStatus}')"
            : '';

        return [
            $this->buildSubmissionSubSelect('id', 'my_sub_id', $escapedMasv, 'latest', $classExpression),
            $this->buildSubmissionSubSelect('diem', 'my_diem', $escapedMasv, 'best_published', $classExpression),
            $this->buildSubmissionSubSelect('final_score', 'my_final_score', $escapedMasv, 'best_published', $classExpression),
            $this->buildSubmissionSubSelect('nhan_xet', 'my_nhan_xet', $escapedMasv, 'best_published', $classExpression),
            $this->buildSubmissionSubSelect('ngay_nop', 'my_ngay_nop', $escapedMasv, 'latest', $classExpression),
            $this->buildSubmissionSubSelect('grading_status', 'my_grading_status', $escapedMasv, 'latest', $classExpression),
            $this->buildSubmissionSubSelect('submit_status', 'my_submit_status', $escapedMasv, 'latest', $classExpression),
            $this->buildSubmissionSubSelect('is_result_published', 'my_is_result_published', $escapedMasv, 'best_published', $classExpression),
            DB::raw("(SELECT COUNT(*) FROM table_center_bai_tap_nop WHERE bai_tap_id = bt.id AND masv = '{$escapedMasv}'{$this->buildSubmissionClassWhere($classExpression)}{$draftFilter}) AS my_attempt_count"),
        ];
    }

    /**
     * Select only fields consumed by mobile scope and submission summaries.
     *
     * @return array
     */
    private function getMobileHomeworkSelectColumns(): array
    {
        return [
            'bt.id', 'bt.ten', 'bt.center_lhp_id', 'bt.program_id', 'bt.loai_bai_tap',
            'bt.total_score', 'bt.ti_le_dat', 'bt.max_attempts', 'bt.trang_thai',
            'bt.han_nop', 'bt.created_at',
        ];
    }

    /**
     * Get base homework select columns.
     *
     * @return array<string>
     */
    private function getBaseHomeworkSelectColumns(): array
    {
        return [
            'bt.id',
            'bt.ten',
            'bt.ngay_giao',
            'bt.center_lhp_id',
            'bt.program_id',
            'bt.monhoc_id',
            'bt.hocphan_id',
            'bt.max_file_size',
            'bt.allowed_file_types',
            'bt.loai_bai_tap',
            'bt.total_score',
            'bt.ti_le_dat',
            'bt.max_attempts',
            'bt.trang_thai',
            'bt.han_nop',
            'bt.created_at',
        ];
    }

    /**
     * Escape student id before embedding into raw SQL.
     *
     * @param string $masv
     *
     * @return string
     */
    private function escapeMasvForSql(string $masv): string
    {
        return str_replace(['\\', "'"], ['\\\\', "''"], $masv);
    }

    /**
     * Build one submission sub-select expression.
     *
     * @param string $column
     * @param string $alias
     * @param string $escapedMasv
     * @param string $mode
     * @param string|null $classExpression
     *
     * @return Expression
     */
    private function buildSubmissionSubSelect(string $column, string $alias, string $escapedMasv, string $mode = 'latest', ?string $classExpression = null): Expression
    {
        if (!in_array($column, $this->getSubmissionColumns(), true)) {
            return DB::raw("NULL AS {$alias}");
        }

        $where = "bai_tap_id = bt.id AND masv = '{$escapedMasv}'" . $this->buildSubmissionClassWhere($classExpression);

        if ('best_published' === $mode && !in_array('is_result_published', $this->getSubmissionColumns(), true)) {
            return DB::raw("NULL AS {$alias}");
        }

        if ('best_published' === $mode) {
            $where .= ' AND is_result_published = 1';
            $orderBy = 'COALESCE(final_score, diem, 0) DESC'
                . ($this->hasAttemptNoColumn() ? ', COALESCE(attempt_no, 1) DESC' : '')
                . ', id DESC';
        } else {
            $orderBy = ($this->hasAttemptNoColumn() ? 'COALESCE(attempt_no, 1) DESC, ' : '') . 'id DESC';
        }

        return DB::raw("(SELECT {$column} FROM table_center_bai_tap_nop WHERE {$where} ORDER BY {$orderBy} LIMIT 1) AS {$alias}");
    }

    /**
     * Build class condition for submission subqueries.
     *
     * @param string|null $classExpression
     *
     * @return string
     */
    private function buildSubmissionClassWhere(?string $classExpression): string
    {
        if (null === $classExpression || !in_array('center_lhp_id', $this->getSubmissionColumns(), true)) {
            return '';
        }

        return " AND center_lhp_id = {$classExpression}";
    }

    /**
     * Apply class scope to a homework submission query.
     *
     * @param Builder $query
     * @param int|null $centerLhpId
     *
     * @return void
     */
    private function applyClassSubmissionScope(Builder $query, ?int $centerLhpId): void
    {
        if (null === $centerLhpId || !in_array('center_lhp_id', $this->getSubmissionColumns(), true)) {
            return;
        }

        $query->where(function ($scopeQuery) use ($centerLhpId) {
            $scopeQuery->where('center_lhp_id', $centerLhpId);
        });
    }
}
