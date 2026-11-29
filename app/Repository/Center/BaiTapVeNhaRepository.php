<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BaiTapVeNhaRepository
{
    /**
     * Get participant-visible classes assigned to a teacher account.
     *
     * @param string $email
     *
     * @return Collection
     */
    public function getVisibleTeacherClasses(string $email): Collection
    {
        $teacherId = (int)(DB::table('table_giangvien')->where('email', $email)->value('id') ?? 0);

        if ($teacherId <= 0) {
            $teacherId = (int)(DB::table('table_user_permissions')
                ->where('email', $email)
                ->where('is_active', 1)
                ->value('id_gv') ?? 0);
        }

        if ($teacherId <= 0) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_khoa_hoc AS course', 'class.khoa_hoc_id', '=', 'course.id')
            ->where(function (Builder $query) use ($teacherId): void {
                $query->where('class.id_gv', $teacherId)
                    ->orWhere('class.id_gv2', $teacherId);
            })
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'class.*',
                DB::raw('COALESCE(class.program_id, course.program_id) AS resolved_program_id')
            )
            ->get();
    }

    /**
     * Find a homework snapshot owned by the class.
     *
     * @param int $id
     * @param int $classId
     *
     * @return array|null
     */
    public function findClassSnapshot(int $id, int $classId): ?array
    {
        $homework = DB::table('table_center_bai_tap')
            ->where('id', $id)
            ->where('center_lhp_id', $classId)
            ->first(['id', 'ten']);

        return $homework ? ['id' => (int)$homework->id, 'ten' => $homework->ten] : null;
    }

    /**
     * Find a homework snapshot owned by the program.
     *
     * @param int $id
     * @param int $programId
     *
     * @return array|null
     */
    public function findProgramSnapshot(int $id, int $programId): ?array
    {
        $homework = DB::table('table_center_bai_tap')
            ->where('id', $id)
            ->where('program_id', $programId)
            ->first(['id', 'ten']);

        return $homework ? ['id' => (int)$homework->id, 'ten' => $homework->ten] : null;
    }

    /**
     * Enable question overrides for a program homework.
     *
     * @param int $homeworkId
     *
     * @return bool
     */
    public function enableProgramQuestionEditing(int $homeworkId): bool
    {
        return DB::transaction(function () use ($homeworkId): bool {
            $homework = DB::table('table_center_bai_tap')
                ->where('id', $homeworkId)
                ->whereNotNull('program_id')
                ->first(['id', 'rubric']);

            if (!$homework) {
                return false;
            }

            $rubric = json_decode((string) ($homework->rubric ?? ''), true);
            $rubric = is_array($rubric) ? $rubric : [];
            $rubric['program_questions_editable'] = true;
            unset($rubric['private_question_copies']);
            DB::table('table_center_bai_tap')->where('id', $homeworkId)->update([
                'rubric' => json_encode($rubric, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);

            return true;
        });
    }

    /**
     * Save an edited question in the program homework snapshot.
     *
     * @param int $homeworkId
     * @param array $question
     *
     * @return bool
     */
    public function saveProgramQuestionOverride(int $homeworkId, array $question): bool
    {
        return DB::transaction(function () use ($homeworkId, $question): bool {
            $homework = DB::table('table_center_bai_tap')
                ->where('id', $homeworkId)
                ->whereNotNull('program_id')
                ->first(['id', 'rubric']);

            if (!$homework) {
                return false;
            }

            $rubric = json_decode((string) ($homework->rubric ?? ''), true);
            $rubric = is_array($rubric) ? $rubric : [];
            $rubric['program_questions_editable'] = true;
            unset($rubric['private_question_copies']);
            $rubric['program_question_overrides'] = is_array($rubric['program_question_overrides'] ?? null)
                ? $rubric['program_question_overrides']
                : [];
            $this->storeQuestionOverrideTree($question, $rubric['program_question_overrides']);

            DB::table('table_center_bai_tap')->where('id', $homeworkId)->update([
                'rubric' => json_encode($rubric, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);

            return true;
        });
    }

    /**
     * Copy a shared homework and its content into a program-owned record.
     *
     * @param int $sourceId
     * @param int $programId
     * @param string $createdBy
     * @param bool $keepSchedule
     *
     * @return array|null
     */
    public function copyForProgram(int $sourceId, int $programId, string $createdBy, bool $keepSchedule = false): ?array
    {
        return DB::transaction(function () use ($sourceId, $programId, $createdBy, $keepSchedule): ?array {
            $programExists = DB::table('table_center_program')
                ->where('id', $programId)
                ->whereNull('deleted_at')
                ->exists();
            $source = DB::table('table_center_bai_tap')->where('id', $sourceId)->first();

            if (!$programExists || !$source) {
                return null;
            }

            $homework = (array)$source;
            unset($homework['id']);
            $homework['program_id'] = $programId;
            $homework['is_program_snapshot'] = true;
            $homework['center_lhp_id'] = null;
            $homework['hocphan_id'] = null;
            $homework['baigiang_id'] = null;
            $homework['monhoc_id'] = null;

            if (!$keepSchedule) {
                $homework['ngay_giao'] = null;
                $homework['han_nop'] = null;
            }
            $homework['so_bai_nop'] = 0;
            $homework['created_by'] = $createdBy;
            $homework['created_at'] = now();
            $homework['updated_at'] = now();
            $copyId = DB::table('table_center_bai_tap')->insertGetId($homework);

            foreach (['table_center_bai_tap_items', 'table_center_bai_tap_files', 'table_center_bai_tap_questions'] as $table) {
                $rows = DB::table($table)->where('bai_tap_id', $sourceId)->get();

                if ($rows->isEmpty()) {
                    continue;
                }

                $copies = $rows->map(function ($row) use ($copyId): array {
                    $copy = (array)$row;
                    unset($copy['id']);
                    $copy['bai_tap_id'] = $copyId;
                    $copy['created_at'] = now();
                    $copy['updated_at'] = now();

                    return $copy;
                })->all();

                DB::table($table)->insert($copies);
            }

            return ['id' => $copyId, 'ten' => $source->ten];
        });
    }

    /**
     * Copy shared homework content into a class-owned record.
     *
     * @param int $sourceId
     * @param int $classId
     * @param string $createdBy
     *
     * @return array|null
     */
    public function copyForClass(int $sourceId, int $classId, string $createdBy): ?array
    {
        return DB::transaction(function () use ($sourceId, $classId, $createdBy): ?array {
            $classExists = DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->whereNull('deleted_at')
                ->exists();
            $source = DB::table('table_center_bai_tap')->where('id', $sourceId)->first();

            if (!$classExists || !$source) {
                return null;
            }

            $homework = (array)$source;
            unset($homework['id']);
            $homework['program_id'] = null;
            $homework['is_program_snapshot'] = false;
            $homework['center_lhp_id'] = $classId;
            $homework['hocphan_id'] = null;
            $homework['baigiang_id'] = null;
            $homework['monhoc_id'] = null;
            $homework['ngay_giao'] = null;
            $homework['han_nop'] = null;
            $homework['so_bai_nop'] = 0;
            $homework['created_by'] = $createdBy;
            $homework['created_at'] = now();
            $homework['updated_at'] = now();
            $copyId = DB::table('table_center_bai_tap')->insertGetId($homework);

            foreach (['table_center_bai_tap_items', 'table_center_bai_tap_files', 'table_center_bai_tap_questions'] as $table) {
                $rows = DB::table($table)->where('bai_tap_id', $sourceId)->get();

                if ($rows->isEmpty()) {
                    continue;
                }

                $copies = $rows->map(function (object $row) use ($copyId): array {
                    $copy = (array)$row;
                    unset($copy['id']);
                    $copy['bai_tap_id'] = $copyId;
                    $copy['created_at'] = now();
                    $copy['updated_at'] = now();

                    return $copy;
                })->all();

                DB::table($table)->insert($copies);
            }

            return ['id' => $copyId, 'ten' => $source->ten];
        });
    }

    /**
     * Find homework ownership fields.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findOwnership(int $id): ?object
    {
        return DB::table('table_center_bai_tap')
            ->where('id', $id)
            ->first(['center_lhp_id', 'program_id']);
    }

    /**
     * Get homework content items grouped by homework id.
     *
     * @param array $homeworkIds
     *
     * @return Collection
     */
    public function getItemsGroupedByHomeworkIds(array $homeworkIds): Collection
    {
        if ([] === $homeworkIds) {
            return collect();
        }

        return DB::table('table_center_bai_tap_items')
            ->select('id', 'bai_tap_id', 'noi_dung', 'ghi_chu', 'thu_tu')
            ->whereIn('bai_tap_id', $homeworkIds)
            ->orderBy('thu_tu')
            ->get()
            ->groupBy('bai_tap_id');
    }

    /**
     * Get homework attachment files grouped by homework id.
     *
     * @param array $homeworkIds
     *
     * @return Collection
     */
    public function getFilesGroupedByHomeworkIds(array $homeworkIds): Collection
    {
        if ([] === $homeworkIds) {
            return collect();
        }

        return DB::table('table_center_bai_tap_files')
            ->select('id', 'bai_tap_id', 'file_name', 'file_path', 'ghi_chu', 'thu_tu')
            ->whereIn('bai_tap_id', $homeworkIds)
            ->orderBy('thu_tu')
            ->get()
            ->groupBy('bai_tap_id');
    }

    /**
     * Get homework question refs grouped by homework id.
     *
     * @param array $homeworkIds
     *
     * @return Collection
     */
    public function getQuestionRefsGroupedByHomeworkIds(array $homeworkIds): Collection
    {
        if ([] === $homeworkIds) {
            return collect();
        }

        return DB::table('table_center_bai_tap_questions')
            ->select(
                'id',
                'bai_tap_id',
                'ref_source',
                'ref_value',
                'question_key',
                'question_id',
                'question_type',
                'score',
                'auto_gradeable',
                'thu_tu'
            )
            ->whereIn('bai_tap_id', $homeworkIds)
            ->orderBy('thu_tu')
            ->get()
            ->groupBy('bai_tap_id');
    }

    /**
     * Get homework submissions ordered with the latest attempt first.
     *
     * @param array $homeworkIds
     * @param bool $includeDetails
     *
     * @return Collection
     */
    public function getLatestOrderedSubmissions(array $homeworkIds, bool $includeDetails = false): Collection
    {
        if ([] === $homeworkIds) {
            return collect();
        }

        $columns = ['id', 'bai_tap_id', 'masv', 'center_lhp_id', 'diem'];
        $availableColumns = Schema::getColumnListing('table_center_bai_tap_nop');
        $hasAttemptNo = in_array('attempt_no', $availableColumns, true);

        if ($hasAttemptNo) {
            $columns[] = 'attempt_no';
        }

        if ($includeDetails) {
            $columns = array_values(array_intersect(array_merge($columns, [
                'grading_status',
                'is_result_published',
                'quiz_answers',
                'noi_dung_bai_lam',
                'file_dinh_kem',
                'ngay_cham',
                'ngay_nop',
                'created_at',
                'final_score',
                'auto_score',
                'manual_score',
                'max_score',
            ]), $availableColumns));
        }

        $query = DB::table('table_center_bai_tap_nop')
            ->whereIn('bai_tap_id', $homeworkIds);

        if ($hasAttemptNo) {
            $query->orderByDesc('attempt_no');
        }

        return $query->orderByDesc('id')->get($columns);
    }

    /**
     * Get students by student codes.
     *
     * @param array $studentCodes
     *
     * @return Collection
     */
    public function getStudentsByCodes(array $studentCodes): Collection
    {
        if ([] === $studentCodes) {
            return collect();
        }

        return DB::table('table_sinhvien')
            ->whereIn('masv', $studentCodes)
            ->select('masv', 'ten', 'hodem', 'email')
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get peer review dashboard homework with aggregated counts.
     *
     * @return LengthAwarePaginator
     */
    public function getPeerReviewDashboard(): LengthAwarePaginator
    {
        $homeworks = DB::table('table_center_bai_tap')
            ->where('grade_method', 'peer')
            ->orderByDesc('created_at')
            ->select('id', 'ten AS title', 'han_nop')
            ->paginate(20);
        $homeworkIds = $homeworks->getCollection()->pluck('id')->all();

        if ([] === $homeworkIds) {
            return $homeworks;
        }

        $submissionCounts = DB::table('table_center_bai_tap_nop')
            ->whereIn('bai_tap_id', $homeworkIds)
            ->select('bai_tap_id', DB::raw('COUNT(*) AS submission_count'))
            ->groupBy('bai_tap_id')
            ->pluck('submission_count', 'bai_tap_id');
        $assignmentCounts = DB::table('table_center_peer_assignment')
            ->whereIn('bai_tap_id', $homeworkIds)
            ->select('bai_tap_id', DB::raw('COUNT(*) AS assignment_count'))
            ->groupBy('bai_tap_id')
            ->pluck('assignment_count', 'bai_tap_id');
        $completedCounts = DB::table('table_center_peer_review AS pr')
            ->join('table_center_bai_tap_nop AS nop', 'nop.id', '=', 'pr.submission_id')
            ->whereIn('nop.bai_tap_id', $homeworkIds)
            ->where('pr.status', 'submitted')
            ->select('nop.bai_tap_id', DB::raw('COUNT(*) AS completed_count'))
            ->groupBy('nop.bai_tap_id')
            ->pluck('completed_count', 'nop.bai_tap_id');

        $homeworks->getCollection()->transform(function (object $homework) use ($submissionCounts, $assignmentCounts, $completedCounts): object {
            $homework->submission_count = (int)($submissionCounts[$homework->id] ?? 0);
            $homework->assignment_count = (int)($assignmentCounts[$homework->id] ?? 0);
            $homework->completed_count = (int)($completedCounts[$homework->id] ?? 0);

            return $homework;
        });

        return $homeworks;
    }

    /**
     * Store question fields recursively in the program homework snapshot.
     *
     * @param array $question
     * @param array $overrides
     *
     * @return void
     */
    private function storeQuestionOverrideTree(array $question, array &$overrides): void
    {
        $source = strtolower((string) ($question['source'] ?? 'bank'));
        $id = 'group_item' === $source
            ? (string) ($question['ref_id'] ?? '')
            : (string) ($question['id'] ?? '');
        $key = $source . ':' . $id;

        if ('' !== $id) {
            $fields = [
                'noi_dung', 'giai_thich', 'dap_an_dung', 'options', 'options_json', 'pairs', 'pairs_json',
                'attachment', 'existing_file', 'audio_url', 'audio_file', 'media_json', 'correct_answer',
            ];
            $overrides[$key] = array_intersect_key($question, array_flip($fields));
        }

        foreach ((array) ($question['children'] ?? []) as $child) {
            if (is_array($child)) {
                $this->storeQuestionOverrideTree($child, $overrides);
            }
        }
    }
}
