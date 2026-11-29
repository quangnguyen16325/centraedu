<?php

namespace App\Handler\Center\GiangVien;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Repository\Center\GvExamOverviewRepository;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GvCenterExamHandler
{
    public function __construct(
        private readonly KiemTraCuoiHocPhanHandler $kiemTraCuoiHocPhanHandler,
        private readonly GvExamOverviewRepository $examOverviewRepository
    ) {
    }

    /**
     * Normalize class ids.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function normalizeClassIds(array $classIds): array
    {
        return array_values(array_unique(array_map('intval', $classIds)));
    }

    /**
     * Is own class.
     *
     * @param bool $isAdmin
     * @param array $classIds
     * @param int $classId
     *
     * @return bool
     */
    public function isOwnClass(bool $isAdmin, array $classIds, int $classId): bool
    {
        return $isAdmin || in_array($classId, $classIds, true);
    }

    /**
     * Get exam list view data.
     *
     * @param bool $isAdmin
     * @param array $classIds
     * @param string $classSearch
     *
     * @return array
     */
    public function getExamListViewData(bool $isAdmin, array $classIds, string $classSearch = ''): array
    {
        $classIds = $this->normalizeClassIds($classIds);
        $classes = $this->examOverviewRepository->paginateClasses($isAdmin, $classIds, trim($classSearch));
        $visibleClassIds = $classes->getCollection()->pluck('id')->map(fn ($id) => (int)$id)->all();
        $programExamIds = $this->getProgramLinkedExamIdsByClass($visibleClassIds);
        $counts = $visibleClassIds
            ? $this->examOverviewRepository->countExamsByClass($visibleClassIds, $programExamIds)
            : [];
        $classes->getCollection()->transform(function ($class) use ($counts) {
            $class->exam_count = $counts[(int)$class->id] ?? 0;

            return $class;
        });

        return [
            'classes' => $classes,
            'classSearch' => trim($classSearch),
        ];
    }

    /**
     * Get exams for one class.
     *
     * @param int $classId
     * @param bool $isAdmin
     * @param array $classIds
     * @param string $examSearch
     *
     * @return array
     */
    public function getClassExamViewData(int $classId, bool $isAdmin, array $classIds, string $examSearch = ''): array
    {
        if (!$isAdmin && !in_array($classId, $this->normalizeClassIds($classIds), true)) {
            abort(403);
        }

        $class = $this->examOverviewRepository->findClass($classId);

        if (!$class) {
            abort(404);
        }

        $programExamIds = $this->getProgramLinkedExamIdsByClass([$classId])[$classId] ?? [];
        $exams = $this->examOverviewRepository->getClassExams($classId, $programExamIds, trim($examSearch));
        $totalExamCount = '' === trim($examSearch)
            ? $exams->count()
            : $this->examOverviewRepository->getClassExams($classId, $programExamIds)->count();

        return [
            'class' => $class,
            'exams' => $exams,
            'totalExamCount' => $totalExamCount,
            'examSearch' => trim($examSearch),
        ];
    }

    /**
     * Toggle publish grade.
     *
     * @param string $type
     * @param int $id
     * @param bool $isAdmin
     * @param array $classIds
     *
     * @return void
     */
    public function togglePublishGrade(string $type, int $id, bool $isAdmin, array $classIds): void
    {
        $table = 'exam' === $type ? 'table_center_exam' : 'table_center_quiz';
        $classIds = $this->normalizeClassIds($classIds);
        $test = DB::table($table)->where('id', $id)->first();

        if (!$test) {
            abort(404);
        }

        $testClassId = (int)($test->center_lhp_id ?? 0);

        if (
            !$isAdmin
            && !$this->teacherCanAccessExam($id, $classIds, $testClassId)
        ) {
            abort(403);
        }

        DB::table($table)
            ->where('id', $id)
            ->update([
                'publish_grade' => (int)(($test->publish_grade ?? 0) == 1 ? 0 : 1),
            ]);
    }

    /**
     * Get exam attempt with student.
     *
     * @param int $examId
     * @param int $attemptId
     *
     * @return object|null
     */
    public function getExamAttemptWithStudent(int $examId, int $attemptId): ?object
    {
        return DB::table('table_center_exam_attempt AS a')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('a.masv COLLATE utf8mb4_unicode_ci')
            )
            ->where('a.id', $attemptId)
            ->where('a.exam_id', $examId)
            ->select('a.*', 'sv.hodem', 'sv.ten')
            ->first();
    }

    /**
     * Ensure attempt belongs to exam.
     *
     * @param object $attempt
     * @param int $examId
     *
     * @return void
     */
    public function ensureAttemptBelongsToExam(object $attempt, int $examId): void
    {
        if ((int)($attempt->exam_id ?? 0) !== $examId) {
            abort(404);
        }
    }

    /**
     * Update exam attempt for exam.
     *
     * @param int $examId
     * @param int $attemptId
     * @param array $updates
     *
     * @return void
     */
    public function updateExamAttemptForExam(int $examId, int $attemptId, array $updates): void
    {
        DB::table('table_center_exam_attempt')
            ->where('id', $attemptId)
            ->where('exam_id', $examId)
            ->update($updates);
    }

    /**
     * Get kiem tra results view data.
     *
     * @param string $type
     * @param int $id
     * @param bool $isAdmin
     * @param array $classIds
     * @param int|null $classId
     * @param string $studentSearch
     *
     * @return array
     */
    public function getKiemTraResultsViewData(
        string $type,
        int $id,
        bool $isAdmin,
        array $classIds,
        ?int $classId = null,
        string $studentSearch = ''
    ): array {
        if (!in_array($type, ['exam', 'quiz'], true)) {
            abort(404);
        }

        $classIds = $this->normalizeClassIds($classIds);

        $test = DB::table('exam' === $type ? 'table_center_exam' : 'table_center_quiz')
            ->where('id', $id)
            ->first();

        if (!$test) {
            abort(404);
        }

        $tableAttempt = 'exam' === $type ? 'table_center_exam_attempt' : 'table_center_quiz_attempt';
        $testIdCol = 'exam' === $type ? 'exam_id' : 'quiz_id';

        if (!$isAdmin && empty($classIds)) {
            abort(403);
        }

        $testClassId = (int)($test->center_lhp_id ?? 0);

        $relatedClassIds = $isAdmin
            ? []
            : $this->getAccessibleClassIdsForExam($id, $classIds, $testClassId);

        if ($classId) {
            if ((!$isAdmin && !in_array($classId, $relatedClassIds, true))
                || ($isAdmin && $classId !== $testClassId
                    && ('exam' !== $type
                        || !in_array($id, $this->getProgramLinkedExamIdsByClass([$classId])[$classId] ?? [], true)))) {
                abort(403);
            }

            $relatedClassIds = [$classId];
        }

        if (!$isAdmin && empty($relatedClassIds)) {
            abort(403);
        }

        $attempts = $this->examOverviewRepository->getSubmittedAttempts(
            $tableAttempt,
            $testIdCol,
            $id,
            $relatedClassIds,
            trim($studentSearch)
        );

        $attempts->transform(function ($attempt) use ($type, $test) {
            $score = null !== $attempt->score ? (float)$attempt->score : null;
            $attempt->is_pending_manual_grading = false;

            if ('exam' === $type) {
                $summary = $this->kiemTraCuoiHocPhanHandler->evaluateAttemptResult(
                    (int)$test->id,
                    $this->kiemTraCuoiHocPhanHandler->extractAttemptAnswers($attempt),
                    (int)$attempt->id,
                    $test,
                    json_decode((string)($attempt->manual_grades ?? '[]'), true) ?: []
                );
                $attempt->is_pending_manual_grading = (bool)($summary['is_pending_manual_grading'] ?? false);
                $attempt->score_percent = $summary['score_percent'] ?? $score;
                $attempt->score_points = $summary['earned_points'] ?? null;
                $attempt->total_points = $summary['total_points'] ?? null;
                $attempt->passed = $summary['is_passed'] ?? null;
            } else {
                $totalScore = (float)($test->total_score ?? 0);
                $passScore = (float)($test->pass_score ?? 0);
                $attempt->score_percent = null !== $score && $totalScore > 0 ? ($score / $totalScore) * 100 : null;
                $attempt->score_points = $score;
                $attempt->total_points = $totalScore;
                $attempt->passed = null !== $score ? $score >= $passScore : null;
            }

            return $attempt;
        });

        return [
            'test' => $test,
            'attempts' => $attempts,
            'type' => $type,
            'classId' => $classId,
            'class' => $classId ? $this->examOverviewRepository->findClass($classId) : null,
            'studentSearch' => trim($studentSearch),
        ];
    }

    /**
     * Get exam attempts view data.
     *
     * @param int $examId
     * @param bool $isAdmin
     * @param array $classIds
     * @param int|null $classId
     * @param string $studentSearch
     *
     * @return array
     */
    public function getExamAttemptsViewData(
        int $examId,
        bool $isAdmin,
        array $classIds,
        ?int $classId = null,
        string $studentSearch = ''
    ): array {
        $exam = $this->kiemTraCuoiHocPhanHandler->getById($examId);

        if (!$exam) {
            abort(404);
        }

        $examClassId = (int)($exam->center_lhp_id ?? 0);
        $classIds = $this->normalizeClassIds($classIds);
        $classNameMap = !empty($classIds)
            ? DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->pluck('ten_lop', 'id')
                ->all()
            : [];
        $classCodeMap = !empty($classIds)
            ? DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->pluck('ma_lop', 'id')
                ->all()
            : [];

        $relatedClassIds = $isAdmin
            ? []
            : $this->getAccessibleClassIdsForExam($examId, $classIds, $examClassId);

        if ($classId) {
            if ((!$isAdmin && !in_array($classId, $relatedClassIds, true))
                || ($isAdmin && $classId !== $examClassId
                    && !in_array($examId, $this->getProgramLinkedExamIdsByClass([$classId])[$classId] ?? [], true))) {
                abort(403);
            }

            $relatedClassIds = [$classId];
        }

        if (!$isAdmin) {
            if (empty($relatedClassIds)) {
                abort(403);
            }
        }

        $attempts = $this->examOverviewRepository->getSubmittedAttempts(
            'table_center_exam_attempt',
            'exam_id',
            $examId,
            $relatedClassIds,
            trim($studentSearch)
        )->map(function ($attempt) use ($examId, $exam) {
            $submittedAnswers = $this->kiemTraCuoiHocPhanHandler->extractAttemptAnswers($attempt);
            $grading = $this->kiemTraCuoiHocPhanHandler->gradeObjective($examId, $submittedAnswers, (int)$attempt->id);
            $objectiveScore = $this->buildObjectiveScoreSummary($exam, $grading);

            $attempt->is_pending_manual_grading = $this->examAttemptHasPendingManualGrading($attempt);
            $attempt->mc_earned = (float)($attempt->mc_score_earned ?? $objectiveScore['earned']);
            $attempt->mc_total = $objectiveScore['total'];

            return $attempt;
        });
        $exam = $this->hydrateExamDisplayClassData($exam, $isAdmin, $classIds, $classNameMap, $classCodeMap);

        return [
            'exam' => $exam,
            'attempts' => $attempts,
            'classId' => $classId,
            'className' => $classId ? $this->examOverviewRepository->findClass($classId)?->ten_lop : null,
            'studentSearch' => trim($studentSearch),
        ];
    }

    /**
     * Get exam attempts page data.
     *
     * @param array|false $context
     * @param int $examId
     * @param int|null $classId
     * @param string $studentSearch
     *
     * @return array
     */
    public function getExamAttemptsPageData(
        array|false $context,
        int $examId,
        ?int $classId = null,
        string $studentSearch = ''
    ): array {
        $context = $this->requireGuardContext($context);

        return $this->getExamAttemptsViewData(
            $examId,
            $context['is_admin'],
            $context['class_ids'],
            $classId,
            $studentSearch
        );
    }

    /**
     * Get exam attempt view data.
     *
     * @param int $examId
     * @param int $attemptId
     * @param bool $isAdmin
     * @param array $classIds
     * @param string|null $from
     * @param int|null $classId
     *
     * @return array
     */
    public function getExamAttemptViewData(
        int $examId,
        int $attemptId,
        bool $isAdmin,
        array $classIds,
        string|null $from,
        ?int $classId = null
    ): array {
        $attempt = $this->getExamAttemptWithStudent($examId, $attemptId);

        if (!$attempt) {
            abort(404);
        }

        $exam = $this->kiemTraCuoiHocPhanHandler->getById($examId);

        if (!$exam) {
            abort(404);
        }

        $examClassId = (int)($exam->center_lhp_id ?? 0);
        $classIds = $this->normalizeClassIds($classIds);

        $relatedClassIds = $isAdmin
            ? []
            : $this->getAccessibleClassIdsForExam($examId, $classIds, $examClassId);

        if ($classId) {
            if ((!$isAdmin && !in_array($classId, $relatedClassIds, true))
                || ($isAdmin && $classId !== $examClassId
                    && !in_array($examId, $this->getProgramLinkedExamIdsByClass([$classId])[$classId] ?? [], true))) {
                abort(403);
            }

            $relatedClassIds = [$classId];
        }

        if (!$isAdmin) {
            if (empty($relatedClassIds)) {
                abort(403);
            }

            $ownsStudent = DB::table('table_center_sv_lophocphan AS sl')
                ->where('sl.trang_thai', 0)
                ->whereIn('sl.center_lhp_id', $relatedClassIds)
                ->where('sl.masv', (string)$attempt->masv)
                ->exists();

            if (!$ownsStudent) {
                abort(403);
            }
        }

        $questions = $this->kiemTraCuoiHocPhanHandler->getQuestionsForAttempt((int)$exam->id, $attemptId);
        $submittedAnswers = $this->kiemTraCuoiHocPhanHandler->extractAttemptAnswers($attempt);

        $manualQuestions = $questions
            ->filter(function ($q) {
                $type = (string)($q->type ?? '');

                return in_array($type, KiemTraCuoiHocPhanHandler::MANUAL_GRADING_TYPES, true);
            })
            ->values();
        $objectiveQuestions = $questions
            ->filter(function ($q) {
                $type = (string)($q->type ?? '');

                return !in_array($type, KiemTraCuoiHocPhanHandler::MANUAL_GRADING_TYPES, true)
                    && !in_array($type, KiemTraCuoiHocPhanHandler::DISPLAY_ONLY_TYPES, true);
            })
            ->values();

        $grading = $this->kiemTraCuoiHocPhanHandler->gradeObjective((int)$exam->id, $submittedAnswers, $attemptId);
        $objectiveScore = $this->buildObjectiveScoreSummary($exam, $grading);
        $mcEarned = (float)($attempt->mc_score_earned ?? $objectiveScore['earned']);
        $mcTotal = $objectiveScore['total'];

        $manualGrades = json_decode($attempt->manual_grades ?? '[]', true) ?: [];
        $evaluation = $this->kiemTraCuoiHocPhanHandler->evaluateAttemptResult(
            (int)$exam->id,
            $submittedAnswers,
            $attemptId,
            $exam,
            $manualGrades
        );
        $essayEarned = 0.0;
        $essayTotalRaw = 0.0;

        foreach ($manualQuestions as $q) {
            $essayTotalRaw += (float)($q->points ?? 0);
            $raw = $manualGrades[$q->id] ?? 0;
            $val = is_numeric($raw) ? (float)$raw : 0.0;
            $max = (float)($q->points ?? 0);
            $essayEarned += max(0.0, min($val, $max));
        }

        $essayTotal = $this->resolveManualScoreTotal($exam, $essayTotalRaw);
        $isPendingManualGrading = (bool)($evaluation['is_pending_manual_grading'] ?? false);
        $pointsTotal = (float)($evaluation['total_points'] ?? $this->resolveCombinedScoreTotal($exam, $mcTotal, $essayTotal));
        $finalPercent = (float)($evaluation['score_percent'] ?? $attempt->score ?? 0);
        $backUrl = 'results' === $from
            ? route('center.gv.kiemtra.results', ['type' => 'exam', 'id' => $exam->id, 'class_id' => $classId])
            : route('center.gv.exam.attempts', ['examId' => $exam->id, 'class_id' => $classId, 'from' => $from]);

        return [
            'exam' => $exam,
            'attempt' => $attempt,
            'submittedAnswers' => $submittedAnswers,
            'manualQuestions' => $manualQuestions,
            'objectiveQuestions' => $objectiveQuestions,
            'mcEarned' => $mcEarned,
            'mcTotal' => $mcTotal,
            'essayEarned' => $essayEarned,
            'essayTotal' => $essayTotal,
            'finalPercent' => $finalPercent,
            'isPendingManualGrading' => $isPendingManualGrading,
            'passPoints' => (float)($evaluation['pass_points'] ?? 0),
            'isPassed' => $evaluation['is_passed'] ?? null,
            'sectionResults' => $evaluation['section_results'] ?? [],
            'failedSections' => $evaluation['failed_sections'] ?? [],
            'backUrl' => $backUrl,
        ];
    }

    /**
     * Get exam attempt page data.
     *
     * @param array|false $context
     * @param int $examId
     * @param int $attemptId
     * @param string|null $from
     * @param int|null $classId
     *
     * @return array
     */
    public function getExamAttemptPageData(
        array|false $context,
        int $examId,
        int $attemptId,
        string|null $from,
        ?int $classId = null
    ): array {
        $context = $this->requireGuardContext($context);

        return $this->getExamAttemptViewData(
            $examId,
            $attemptId,
            $context['is_admin'],
            $context['class_ids'],
            $from,
            $classId
        );
    }

    /**
     * Save exam attempt grade.
     *
     * @param int $examId
     * @param int $attemptId
     * @param bool $isAdmin
     * @param array $classIds
     * @param array $manualGradesInput
     * @param string|null $teacherFeedback
     *
     * @return array
     */
    public function saveExamAttemptGrade(int $examId, int $attemptId, bool $isAdmin, array $classIds, array $manualGradesInput, string|null $teacherFeedback): array
    {
        $attempt = $this->kiemTraCuoiHocPhanHandler->getAttemptById($attemptId);

        if (!$attempt) {
            abort(404);
        }

        $this->ensureAttemptBelongsToExam($attempt, $examId);

        $exam = $this->kiemTraCuoiHocPhanHandler->getById($examId);

        if (!$exam) {
            abort(404);
        }

        $examClassId = (int)($exam->center_lhp_id ?? 0);
        $classIds = $this->normalizeClassIds($classIds);

        $relatedClassIds = $isAdmin
            ? []
            : $this->getAccessibleClassIdsForExam($examId, $classIds, $examClassId);

        if (!$isAdmin) {
            if (empty($relatedClassIds)) {
                abort(403);
            }

            $ownsStudent = DB::table('table_center_sv_lophocphan AS sl')
                ->where('sl.trang_thai', 0)
                ->whereIn('sl.center_lhp_id', $relatedClassIds)
                ->where('sl.masv', (string)$attempt->masv)
                ->exists();

            if (!$ownsStudent) {
                abort(403);
            }
        }

        $submittedAnswers = $this->kiemTraCuoiHocPhanHandler->extractAttemptAnswers($attempt);
        $questions = $this->kiemTraCuoiHocPhanHandler->getQuestionsForAttempt((int)$exam->id, $attemptId);
        $manualQuestions = $questions
            ->filter(fn ($q) => in_array((string)($q->type ?? ''), KiemTraCuoiHocPhanHandler::MANUAL_GRADING_TYPES, true))
            ->values();

        $normalizedGrades = [];
        $essayEarned = 0.0;
        $essayTotalRaw = 0.0;

        foreach ($manualQuestions as $q) {
            $essayTotalRaw += (float)($q->points ?? 0);
            $raw = $manualGradesInput[$q->id] ?? 0;
            $val = is_numeric($raw) ? (float)$raw : 0.0;
            $max = (float)($q->points ?? 0);
            $val = max(0.0, min($val, $max));
            $normalizedGrades[(string)$q->id] = $val;
            $essayEarned += $val;
        }

        $evaluation = $this->kiemTraCuoiHocPhanHandler->evaluateAttemptResult(
            (int)$exam->id,
            $submittedAnswers,
            $attemptId,
            $exam,
            $normalizedGrades
        );
        $grading = $this->kiemTraCuoiHocPhanHandler->gradeObjective((int)$exam->id, $submittedAnswers, $attemptId);
        $mcEarned = (float)($evaluation['objective_earned_points'] ?? 0);
        $finalPercent = (float)($evaluation['score_percent'] ?? 0);

        $updates = [
            'score' => round($finalPercent, 2),
            'status' => 'graded',
            'correct_count' => (int)($grading['correct_count'] ?? 0),
            'total_questions' => (int)($grading['total_questions'] ?? 0),
            'updated_at' => now(),
        ];

        $missingColumns = [];

        if (Schema::hasColumn('table_center_exam_attempt', 'manual_grades')) {
            $updates['manual_grades'] = json_encode($normalizedGrades);
        } else {
            $missingColumns[] = 'manual_grades';
        }

        if (Schema::hasColumn('table_center_exam_attempt', 'teacher_feedback')) {
            $updates['teacher_feedback'] = $teacherFeedback;
        } else {
            $missingColumns[] = 'teacher_feedback';
        }

        if (Schema::hasColumn('table_center_exam_attempt', 'mc_score_earned')) {
            $updates['mc_score_earned'] = $mcEarned;
        }

        if (Schema::hasColumn('table_center_exam_attempt', 'essay_score_earned')) {
            $updates['essay_score_earned'] = $essayEarned;
        }

        if (Schema::hasColumn('table_center_exam_attempt', 'grading_status')) {
            $updates['grading_status'] = 'fully_graded';
        }

        $this->updateExamAttemptForExam($examId, $attemptId, $updates);

        return [
            'missing_columns' => $missingColumns,
        ];
    }

    /**
     * Save exam attempt grade with context.
     *
     * @param array|false $context
     * @param int $examId
     * @param int $attemptId
     * @param array $manualGradesInput
     * @param string|null $teacherFeedback
     *
     * @return array
     */
    public function saveExamAttemptGradeWithContext(
        array|false $context,
        int $examId,
        int $attemptId,
        array $manualGradesInput,
        ?string $teacherFeedback
    ): array {
        $context = $this->requireGuardContext($context);
        $result = $this->saveExamAttemptGrade(
            $examId,
            $attemptId,
            $context['is_admin'],
            $context['class_ids'],
            $manualGradesInput,
            $teacherFeedback
        );
        $missingColumns = $result['missing_columns'] ?? [];

        if (!empty($missingColumns)) {
            return [
                'flash_key' => 'error',
                'message' => 'Đã lưu điểm, nhưng DB chưa chạy migrate nên chưa lưu được: ' . implode(', ', $missingColumns) . '. Hãy chạy php artisan migrate.',
            ];
        }

        return [
            'flash_key' => 'flash_message',
            'message' => 'Đã lưu chấm điểm và feedback.',
        ];
    }

    /**
     * Get exam marking list view data.
     *
     * @param bool $isAdmin
     * @param array $classIds
     *
     * @return array
     */
    public function getExamMarkingListViewData(bool $isAdmin, array $classIds): array
    {
        $classIds = $this->normalizeClassIds($classIds);
        $accessibleExamIds = $isAdmin ? [] : $this->getAccessibleExamIdsForClasses($classIds);

        if (!$isAdmin && empty($accessibleExamIds)) {
            return ['exams' => collect()];
        }

        $query = DB::table('table_center_exam AS e')
            ->leftJoin('table_center_lophocphan AS c', 'e.center_lhp_id', '=', 'c.id')
            ->where('e.essay_count', '>', 0)
            ->select(
                'e.id',
                'e.title',
                'e.created_at',
                'e.center_lhp_id',
                'e.essay_score',
                'c.ten_lop',
                'c.ma_lop'
            )
            ->orderByDesc('e.created_at');

        if ($isAdmin) {
            $query->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('table_center_exam_attempt AS a')
                    ->whereColumn('a.exam_id', 'e.id')
                    ->where('a.status', 'submitted');
            });
        } else {
            $query->whereIn('e.id', $accessibleExamIds);
            $query->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('table_center_exam_attempt AS a')
                    ->whereColumn('a.exam_id', 'e.id')
                    ->where('a.status', 'submitted');
            });
        }

        $exams = $query->get();

        if ($isAdmin) {
            $exams->transform(function ($exam) {
                $exam = $this->hydrateExamDisplayClassData($exam, true, []);
                $exam->pending_count = DB::table('table_center_exam_attempt')
                    ->where('exam_id', $exam->id)
                    ->where('status', 'submitted')
                    ->count();

                return $exam;
            });

            return ['exams' => $exams];
        }

        $classNameMap = DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->pluck('ten_lop', 'id')
            ->all();

        $classCodeMap = DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->pluck('ma_lop', 'id')
            ->all();

        $exams->transform(function ($exam) use ($classIds, $classNameMap, $classCodeMap) {
            $exam = $this->hydrateExamDisplayClassData($exam, false, $classIds, $classNameMap, $classCodeMap);
            $relatedClassIds = $this->getAccessibleClassIdsForExam((int)$exam->id, $classIds, (int)($exam->center_lhp_id ?? 0));
            $exam->pending_count = DB::table('table_center_exam_attempt AS a')
                ->join(
                    'table_center_sv_lophocphan AS sl',
                    DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('a.masv COLLATE utf8mb4_unicode_ci')
                )
                ->where('a.exam_id', $exam->id)
                ->where('a.status', 'submitted')
                ->where('sl.trang_thai', 0)
                ->whereIn('sl.center_lhp_id', $relatedClassIds)
                ->count();

            return $exam;
        });

        $exams = $exams->filter(fn ($exam) => (int)($exam->pending_count ?? 0) > 0)->values();

        return ['exams' => $exams];
    }

    /**
     * Get exam marking list page data.
     *
     * @param array|false $context
     *
     * @return array
     */
    public function getExamMarkingListPageData(array|false $context): array
    {
        $context = $this->requireGuardContext($context);

        return $this->getExamMarkingListViewData($context['is_admin'], $context['class_ids']);
    }

    /**
     * Build one objective score summary in the exam score scale.
     *
     * @param object $exam
     * @param array $grading
     *
     * @return array
     */
    private function buildObjectiveScoreSummary(object $exam, array $grading): array
    {
        $earnedRaw = (float)($grading['earned_points'] ?? 0);
        $totalRaw = (float)($grading['total_points'] ?? 0);
        $configuredTotal = (float)($exam->multiple_choice_score ?? 0);

        if ($configuredTotal > 0 && $totalRaw > 0) {
            return [
                'earned' => round(($earnedRaw / $totalRaw) * $configuredTotal, 2),
                'total' => round($configuredTotal, 2),
            ];
        }

        return [
            'earned' => round($earnedRaw, 2),
            'total' => round($totalRaw, 2),
        ];
    }

    /**
     * Resolve the manual score total in the configured exam scale.
     *
     * @param object $exam
     * @param float $essayTotalRaw
     *
     * @return float
     */
    private function resolveManualScoreTotal(object $exam, float $essayTotalRaw): float
    {
        $configuredTotal = (float)($exam->essay_score ?? 0);

        if ($configuredTotal > 0) {
            return round($configuredTotal, 2);
        }

        return round($essayTotalRaw, 2);
    }

    /**
     * Resolve the full score total in the configured exam scale.
     *
     * @param object $exam
     * @param float $mcTotal
     * @param float $essayTotal
     *
     * @return float
     */
    private function resolveCombinedScoreTotal(object $exam, float $mcTotal, float $essayTotal): float
    {
        $configuredTotal = (float)($exam->total_score ?? 0);

        if ($configuredTotal > 0) {
            return round($configuredTotal, 2);
        }

        return round($mcTotal + $essayTotal, 2);
    }

    /**
     * Determine whether one exam attempt is still waiting for manual grading.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function examAttemptHasPendingManualGrading(object $attempt): bool
    {
        if ('fully_graded' === (string)($attempt->grading_status ?? '') || 'graded' === (string)($attempt->status ?? '')) {
            return false;
        }

        $questions = $this->kiemTraCuoiHocPhanHandler->getQuestionsForAttempt(
            (int)($attempt->exam_id ?? 0),
            (int)($attempt->id ?? 0)
        );

        return $questions->contains(fn ($question) => in_array((string)($question->type ?? ''), KiemTraCuoiHocPhanHandler::MANUAL_GRADING_TYPES, true));
    }

    /**
     * Hydrate display class data for an exam row.
     *
     * @param object $exam
     * @param bool $isAdmin
     * @param array $classIds
     * @param array $classNameMap
     * @param array $classCodeMap
     *
     * @return object
     */
    private function hydrateExamDisplayClassData(
        object $exam,
        bool $isAdmin,
        array $classIds,
        array $classNameMap = [],
        array $classCodeMap = []
    ): object {
        $displayClassId = null;

        if (!$isAdmin && !empty($classIds)) {
            $relatedClassIds = $this->getAccessibleClassIdsForExam((int)$exam->id, $classIds, (int)($exam->center_lhp_id ?? 0));
            $displayClassId = $relatedClassIds[0] ?? null;
        }

        $exam->display_ten_lop = ($exam->ten_lop ?? null) ?: ($displayClassId ? ($classNameMap[$displayClassId] ?? null) : null);
        $exam->display_ma_lop = ($exam->ma_lop ?? null) ?: ($displayClassId ? ($classCodeMap[$displayClassId] ?? null) : null);

        return $exam;
    }

    /**
     * Require guard context.
     *
     * @param array|false $context
     *
     * @return array
     */
    private function requireGuardContext(array|false $context): array
    {
        if (false === $context) {
            throw new HttpResponseException(redirect('/admincp'));
        }

        return $context;
    }

    /**
     * @param int $examId
     * @param array $classIds
     * @param int $directClassId
     *
     * @return bool
     */
    private function teacherCanAccessExam(int $examId, array $classIds, int $directClassId): bool
    {
        return !empty($this->getAccessibleClassIdsForExam($examId, $classIds, $directClassId));
    }

    /**
     * @param int $examId
     * @param array $classIds
     * @param int $directClassId
     *
     * @return array
     */
    private function getAccessibleClassIdsForExam(int $examId, array $classIds, int $directClassId = 0): array
    {
        $classIds = $this->normalizeClassIds($classIds);

        if (empty($classIds)) {
            return [];
        }

        $relatedClassIds = [];

        if ($directClassId > 0 && in_array($directClassId, $classIds, true)) {
            $relatedClassIds[] = $directClassId;
        }

        foreach ($this->getProgramLinkedExamIdsByClass($classIds) as $classId => $examIds) {
            if (in_array($examId, $examIds, true)) {
                $relatedClassIds[] = (int)$classId;
            }
        }

        return array_values(array_unique(array_map('intval', $relatedClassIds)));
    }

    /**
     * @param array $classIds
     *
     * @return array
     */
    private function getAccessibleExamIdsForClasses(array $classIds): array
    {
        $classIds = $this->normalizeClassIds($classIds);

        if (empty($classIds)) {
            return [];
        }

        $directExamIds = DB::table('table_center_exam')
            ->whereIn('center_lhp_id', $classIds)
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->all();

        $programExamIds = collect($this->getProgramLinkedExamIdsByClass($classIds))
            ->flatten()
            ->map(fn ($id) => (int)$id)
            ->all();

        return array_values(array_unique(array_merge($directExamIds, $programExamIds)));
    }

    /**
     * @param array $classIds
     *
     * @return array
     */
    private function getProgramLinkedExamIdsByClass(array $classIds): array
    {
        $classIds = $this->normalizeClassIds($classIds);

        if (empty($classIds)) {
            return [];
        }

        $classes = DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->select('id', 'program_id', 'programs_json')
            ->get();

        $classProgramIds = [];

        foreach ($classes as $class) {
            $programIds = collect(json_decode((string)($class->programs_json ?? '[]'), true) ?: [])
                ->pluck('id')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->values()
                ->all();

            if (empty($programIds) && !empty($class->program_id)) {
                $programIds = [(int)$class->program_id];
            }

            $classProgramIds[(int)$class->id] = $programIds;
        }

        $allProgramIds = collect($classProgramIds)->flatten()->unique()->values()->all();

        if (empty($allProgramIds)) {
            return [];
        }

        $sessionRows = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $allProgramIds)
            ->select('ph.program_id', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
            ->get();

        $examIdsByProgram = [];

        foreach ($sessionRows as $row) {
            $sessions = json_decode((string)($row->sessions_json ?? '[]'), true);

            if (!is_array($sessions)) {
                continue;
            }

            foreach ($sessions as $session) {
                $items = $session['comps'] ?? $session['items'] ?? null;

                if (!is_array($items)) {
                    continue;
                }

                foreach ($items as $item) {
                    if (($item['type'] ?? '') !== 'center_exam') {
                        continue;
                    }

                    $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                    if ($sourceId > 0) {
                        $examIdsByProgram[(int)$row->program_id][] = $sourceId;
                    }
                }
            }
        }

        foreach ($examIdsByProgram as $programId => $examIds) {
            $examIdsByProgram[$programId] = array_values(array_unique(array_map('intval', $examIds)));
        }

        $examIdsByClass = [];

        foreach ($classProgramIds as $classId => $programIds) {
            $examIdsByClass[$classId] = [];

            foreach ($programIds as $programId) {
                $examIdsByClass[$classId] = array_merge(
                    $examIdsByClass[$classId],
                    $examIdsByProgram[$programId] ?? []
                );
            }

            $examIdsByClass[$classId] = array_values(array_unique(array_map('intval', $examIdsByClass[$classId])));
        }

        return $examIdsByClass;
    }
}
