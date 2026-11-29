<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Entity\Center\CenterExam;
use App\Repository\Center\ExamRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CenterExamStudentAccessService
{
    public const DISPLAY_ONLY_TYPES = ['group_header'];
    public const MOCK_TEST_EXAM_KIND = CenterExam::MOCK_TEST_EXAM_KIND;
    public const PUBLIC_PRACTICE_MODES = CenterExam::PUBLIC_PRACTICE_MODES;
    public const DEFAULT_PUBLIC_PRACTICE_MODE = CenterExam::DEFAULT_PUBLIC_PRACTICE_MODE;
    public const LEGACY_PUBLIC_PRACTICE_MODE = 'flexible_parts';
    public const EXPLANATION_VISIBILITY_MODES = CenterExam::EXPLANATION_VISIBILITY_MODES;
    public const DEFAULT_EXPLANATION_VISIBILITY_MODE = CenterExam::DEFAULT_EXPLANATION_VISIBILITY_MODE;
    public const LEGACY_EXPLANATION_VISIBILITY_MODE = 'show';

    public function __construct(
        private readonly ExamRepository $examRepository,
        private readonly JftExamService $jftExamService,
        private readonly CenterExamAttemptStateService $attemptStateService
    ) {
    }

    /**
     * Get formatted student exam list data for view.
     *
     * @param string $masv
     * @param callable $preloadSections
     * @param callable $getQuestions
     * @param callable $evaluateAttemptResult
     *
     * @return array
     */
    public function getStudentExamListData(string $masv, callable $preloadSections, callable $getQuestions, callable $evaluateAttemptResult): array
    {
        $exams = $this->getPublishedExamsForStudent($masv, $preloadSections, $getQuestions, $evaluateAttemptResult)
            ->filter(fn ($e) => !empty($e->ten_khoa_hoc) && 'Lớp độc lập' !== $e->ten_khoa_hoc);
        $grouped = $exams->groupBy('ten_khoa_hoc');

        return compact('exams', 'grouped');
    }

    /**
     * Get filtered student exam list data for AJAX response.
     *
     * @param string $masv
     * @param array $filters
     * @param callable $preloadSections
     * @param callable $getQuestions
     * @param callable $evaluateAttemptResult
     *
     * @return array
     */
    public function getStudentExamListDataForAjax(string $masv, array $filters, callable $preloadSections, callable $getQuestions, callable $evaluateAttemptResult): array
    {
        $exams = $this->getPublishedExamsForStudent($masv, $preloadSections, $getQuestions, $evaluateAttemptResult)
            ->filter(fn ($e) => !empty($e->ten_khoa_hoc) && 'Lớp độc lập' !== $e->ten_khoa_hoc);

        $search = trim((string)($filters['search'] ?? ''));
        $khoahoc = mb_strtolower(trim((string)($filters['khoahoc'] ?? '')), 'UTF-8');
        $status = trim((string)($filters['status'] ?? ''));

        if ('' !== $search) {
            $searchAscii = Str::lower(Str::ascii($search));
            $exams = $exams->filter(function ($e) use ($searchAscii) {
                $title = Str::lower(Str::ascii((string)($e->title ?? '')));
                $kh = Str::lower(Str::ascii((string)($e->ten_khoa_hoc ?? '')));
                $lop = Str::lower(Str::ascii((string)($e->ten_lop ?? '')));

                return str_contains($title . ' ' . $kh . ' ' . $lop, $searchAscii);
            });
        }

        if ('' !== $khoahoc) {
            $exams = $exams->filter(fn ($e) => mb_strtolower((string)($e->ten_khoa_hoc ?? ''), 'UTF-8') === $khoahoc);
        }

        if ('' !== $status) {
            $exams = $exams->filter(function ($e) use ($status) {
                $isEnded = !empty($e->end_time) && now()->gt($e->end_time);

                if (null !== $e->best_score) {
                    if (!empty($e->can_show_result) || 1 === (int)$e->publish_grade) {
                        $stKey = !empty($e->best_attempt_passed)
                            ? KiemTraCuoiHocPhanConstants::RESULT_STATUS_PASS
                            : KiemTraCuoiHocPhanConstants::RESULT_STATUS_FAIL;
                    } else {
                        $stKey = KiemTraCuoiHocPhanConstants::RESULT_STATUS_PENDING;
                    }
                } else {
                    $stKey = $isEnded ? 'ended' : KiemTraCuoiHocPhanConstants::RESULT_STATUS_NEW;
                }

                return $stKey === $status;
            });
        }

        return [
            'success' => true,
            'total' => $exams->count(),
            'exams' => $exams->values(),
        ];
    }

    /**
     * Get published exams for student.
     *
     * @param string $masv
     * @param callable $preloadSections
     * @param callable $getQuestions
     * @param callable $evaluateAttemptResult
     *
     * @return Collection
     */
    public function getPublishedExamsForStudent(string $masv, callable $preloadSections, callable $getQuestions, callable $evaluateAttemptResult): Collection
    {
        $classes = $this->examRepository->getStudentEnrolledClasses($masv);

        if ($classes->isEmpty()) {
            return collect();
        }

        $enrolledIds = $classes->pluck('id')->filter()->values()->toArray();
        $examToClassMap = [];
        $directExams = $this->examRepository->getPublishedExamsByClassIds($enrolledIds);

        foreach ($directExams as $de) {
            $class = $classes->firstWhere('id', $de->center_lhp_id);

            if ($class) {
                $examToClassMap[$de->id] = $class;
            }
        }

        $courseIds = $classes->pluck('khoa_hoc_id')->filter()->unique()->values()->toArray();
        $extractProgramIds = function ($value): array {
            $ids = [];
            $decoded = json_decode((string)$value, true);

            if (is_array($decoded)) {
                foreach ($decoded as $program) {
                    if (is_array($program) && isset($program['id'])) {
                        $ids[] = (int)$program['id'];
                    } elseif (is_numeric($program)) {
                        $ids[] = (int)$program;
                    }
                }
            } elseif (is_numeric($value)) {
                $ids[] = (int)$value;
            }

            return $ids;
        };

        $programMap = $this->examRepository->getProgramMappingByCourseIds($courseIds);
        $khProgramByCourse = $programMap['khProgram'];
        $courseProgramByCourse = $programMap['courseProgram'];
        $courseNames = $programMap['courseNames'];

        $classProgramIds = [];
        $allProgramIds = [];

        foreach ($classes as $lhp) {
            $programIds = [];

            if (!empty($lhp->programs_json)) {
                $programIds = array_merge($programIds, $extractProgramIds($lhp->programs_json));
            }

            if (!empty($lhp->khoa_hoc_id)) {
                $courseId = (int)$lhp->khoa_hoc_id;
                $programIds = array_merge($programIds, $khProgramByCourse[$courseId] ?? []);
                $programIds = array_merge($programIds, $extractProgramIds($courseProgramByCourse[$courseId] ?? null));
            }

            if (!empty($lhp->program_id)) {
                $programIds[] = (int)$lhp->program_id;
            }

            $programIds = array_values(array_unique(array_filter($programIds)));
            $classProgramIds[(int)$lhp->id] = $programIds;
            $allProgramIds = array_merge($allProgramIds, $programIds);
        }

        $allProgramIds = array_values(array_unique(array_filter($allProgramIds)));
        $programData = $this->examRepository->getProgramExamsAndSessions($allProgramIds);
        $standaloneExamByProgram = $programData['standalone'];
        $sessionRowsByProgram = $programData['sessions'];

        foreach ($classes as $lhp) {
            $programIds = $classProgramIds[(int)$lhp->id] ?? [];

            if (empty($programIds)) {
                continue;
            }

            $standaloneExamIds = [];
            $sessionRows = [];

            foreach ($programIds as $programId) {
                $standaloneExamIds = array_merge($standaloneExamIds, $standaloneExamByProgram[$programId] ?? []);
                $sessionRows = array_merge($sessionRows, $sessionRowsByProgram[$programId] ?? []);
            }

            $standaloneExamIds = array_values(array_unique(array_filter($standaloneExamIds)));

            foreach ($standaloneExamIds as $eid) {
                if (!isset($examToClassMap[$eid])) {
                    $examToClassMap[$eid] = $lhp;
                }
            }

            foreach ($sessionRows as $row) {
                $sessions = json_decode((string)($row->sessions_json ?? '[]'), true);

                if (is_array($sessions)) {
                    foreach ($sessions as $session) {
                        $items = $session['comps'] ?? $session['items'] ?? null;

                        if (is_array($items)) {
                            foreach ($items as $item) {
                                $type = strtolower((string)($item['type'] ?? ''));
                                $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                                if ('center_exam' === $type && $sourceId > 0) {
                                    if (!isset($examToClassMap[$sourceId])) {
                                        $examToClassMap[$sourceId] = $lhp;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        $allExamIds = array_keys($examToClassMap);

        if (empty($allExamIds)) {
            return collect();
        }

        $exams = $this->examRepository->getStudentExamsWithStats($allExamIds, $masv);

        $enrolledClassIds = array_map('intval', $enrolledIds);

        $exams = $exams->filter(function ($exam) use ($enrolledClassIds) {
            if (!empty($exam->center_lhp_id) && !in_array((int)$exam->center_lhp_id, $enrolledClassIds, true)) {
                return false;
            }

            return true;
        });

        foreach ($exams as $exam) {
            $mappedClass = $examToClassMap[$exam->id] ?? null;

            if ($mappedClass) {
                if (empty($exam->center_lhp_id)) {
                    $exam->center_lhp_id = $mappedClass->id;
                }

                if (empty($exam->ten_lop)) {
                    $exam->ten_lop = $mappedClass->ten_lop;
                }

                if (empty($exam->ma_lop)) {
                    $exam->ma_lop = $mappedClass->ma_lop;
                }

                if (empty($exam->ten_khoa_hoc)) {
                    $exam->ten_khoa_hoc = $courseNames[$mappedClass->khoa_hoc_id] ?? 'Lớp độc lập';
                }

                if (empty($exam->ten_chuong_trinh)) {
                    $exam->ten_chuong_trinh = $mappedClass->ten_chuong_trinh ?? null;
                }
            }
        }

        $submittedAttempts = $this->examRepository->getSubmittedAttemptsForExams($allExamIds, $masv)->groupBy('exam_id');

        $preloadSections($allExamIds);

        foreach ($exams as $exam) {
            $attempts = collect($submittedAttempts[$exam->id] ?? []);
            $exam->best_attempt_passed = false;
            $exam->best_passed_score = null;
            $exam->latest_attempt_passed = null;
            $exam->latest_attempt_pending_manual = false;
            $exam->best_attempt_id = null;
            $exam->latest_attempt_id = null;
            $exam->best_correct_count = null;
            $exam->best_total_questions = null;
            $exam->best_earned_points = null;
            $exam->best_total_points = null;
            $exam->can_show_result = false;

            if ($attempts->isEmpty()) {
                continue;
            }

            $fixedModeQuestions = null;

            if (($exam->question_generation_mode ?? 'fixed') !== 'random_per_student') {
                $fixedModeQuestions = $this->filterScorableAttemptQuestions($getQuestions((int)$exam->id));
            }

            $attemptEvaluations = $attempts->map(function (object $attempt) use ($exam, $fixedModeQuestions, $evaluateAttemptResult) {
                $summary = $evaluateAttemptResult(
                    (int)$exam->id,
                    $this->attemptStateService->extractAttemptAnswers($attempt),
                    (int)$attempt->id,
                    $exam,
                    json_decode((string)($attempt->manual_grades ?? '[]'), true) ?: [],
                    $fixedModeQuestions
                );

                return [
                    'attempt' => $attempt,
                    'summary' => $summary,
                ];
            })->values();

            $summaries = $attemptEvaluations->pluck('summary');
            $latestEval = $attemptEvaluations->first();
            $bestEval = $attemptEvaluations
                ->sortByDesc(function (array $item) {
                    $isPassed = true === ($item['summary']['is_passed'] ?? null) ? 1 : 0;
                    $scorePercent = (float)($item['summary']['score_percent'] ?? $item['attempt']->score ?? 0);
                    $earnedPoints = (float)($item['summary']['earned_points'] ?? 0);

                    return ($isPassed * 1000000) + ($scorePercent * 1000) + $earnedPoints;
                })
                ->first();

            $bestAttempt = $bestEval['attempt'] ?? $latestEval['attempt'] ?? null;
            $bestSummary = $bestEval['summary'] ?? $latestEval['summary'] ?? [];

            $exam->best_score = $attempts->max(fn (object $attempt) => (float)($attempt->score ?? 0));
            $exam->best_attempt_passed = $summaries->contains(fn (array $summary) => true === ($summary['is_passed'] ?? null));
            $exam->best_passed_score = $summaries
                ->filter(fn (array $summary) => true === ($summary['is_passed'] ?? null))
                ->max('score_percent');
            $exam->latest_attempt_passed = $latestEval['summary']['is_passed'] ?? null;
            $exam->latest_attempt_pending_manual = (bool)($latestEval['summary']['is_pending_manual_grading'] ?? false);
            $exam->best_attempt_id = $bestAttempt ? (int)$bestAttempt->id : null;
            $exam->latest_attempt_id = !empty($latestEval['attempt']) ? (int)$latestEval['attempt']->id : null;
            $exam->best_correct_count = isset($bestSummary['correct']) ? (int)$bestSummary['correct'] : null;
            $exam->best_total_questions = isset($bestSummary['total']) ? (int)$bestSummary['total'] : null;
            $exam->best_earned_points = isset($bestSummary['earned_points']) ? (float)$bestSummary['earned_points'] : null;
            $exam->best_total_points = isset($bestSummary['total_points']) ? (float)$bestSummary['total_points'] : null;
            $exam->can_show_result = $bestAttempt ? $this->canShowImmediateResult($exam, $bestAttempt) : false;
        }

        return $exams;
    }

    /**
     * Resolve the saved JFT timer option for the authoring form.
     *
     * @param object $exam
     *
     * @return string
     */
    public function getJftTimingMode(object $exam): string
    {
        return $this->jftExamService?->usesWholeExamTimer($exam) ? 'whole_exam' : 'sections';
    }

    /**
     * Determine whether one attempt can view results immediately.
     *
     * @param object|null $exam
     * @param object|null $attempt
     *
     * @return bool
     */
    public function canShowImmediateResult(?object $exam, ?object $attempt = null): bool
    {
        if (!$exam) {
            return false;
        }

        if (1 === (int)($exam->publish_grade ?? 0)) {
            return true;
        }

        return $this->shouldForceImmediateResultVisibility($exam, $attempt);
    }

    /**
     * Determine whether one attempt bypasses the manual result publish flag.
     *
     * @param object|null $exam
     * @param object|null $attempt
     *
     * @return bool
     */
    public function shouldForceImmediateResultVisibility(?object $exam, ?object $attempt = null): bool
    {
        if (!$exam || !$attempt) {
            return false;
        }

        $participantType = (string)($attempt->participant_type ?? 'student');

        if ('guest' === $participantType) {
            return true;
        }

        if ('student' !== $participantType) {
            return false;
        }

        if ('guest_allowed' === (string)($exam->audience_mode ?? 'student_only')) {
            return true;
        }

        return self::MOCK_TEST_EXAM_KIND === (string)($exam->exam_kind ?? 'test');
    }

    /**
     * Resolve public practice mode for one exam.
     *
     * @param object|null $exam
     *
     * @return string
     */
    public function resolvePublicPracticeMode(?object $exam): string
    {
        if (!$exam) {
            return self::DEFAULT_PUBLIC_PRACTICE_MODE;
        }

        $config = $this->decodeExamConfig($exam->config_json ?? null);
        $mode = $config['public_practice_mode'] ?? null;

        if (!is_string($mode) || !in_array($mode, self::PUBLIC_PRACTICE_MODES, true)) {
            return self::LEGACY_PUBLIC_PRACTICE_MODE;
        }

        return $mode;
    }

    /**
     * Determine whether one exam allows section-based practice.
     *
     * @param object|null $exam
     *
     * @return bool
     */
    public function allowsFlexiblePublicPractice(?object $exam): bool
    {
        return 'flexible_parts' === $this->resolvePublicPracticeMode($exam);
    }

    /**
     * Resolve answer explanation visibility for one exam.
     *
     * @param object|null $exam
     *
     * @return string
     */
    public function resolveExplanationVisibilityMode(?object $exam): string
    {
        if (!$exam) {
            return self::DEFAULT_EXPLANATION_VISIBILITY_MODE;
        }

        $config = $this->decodeExamConfig($exam->config_json ?? null);
        $mode = $config['explanation_visibility_mode'] ?? null;

        if (!is_string($mode) || !in_array($mode, self::EXPLANATION_VISIBILITY_MODES, true)) {
            return self::LEGACY_EXPLANATION_VISIBILITY_MODE;
        }

        return $mode;
    }

    /**
     * Determine whether one exam allows students to view explanations after submit.
     *
     * @param object|null $exam
     *
     * @return bool
     */
    public function canShowExplanationsAfterSubmit(?object $exam): bool
    {
        return 'show' === $this->resolveExplanationVisibilityMode($exam);
    }

    /**
     * Check if a student has access to an exam.
     *
     * @param int $examId
     * @param string $masv
     * @param int|null $classId
     *
     * @return bool
     */
    public function canStudentAccessExam(int $examId, string $masv, ?int $classId = null): bool
    {
        $exam = $this->findExamById($examId);

        if (!$exam) {
            return false;
        }

        if ($exam->center_lhp_id) {
            $isEnrolled = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $exam->center_lhp_id)
                ->where('masv', $masv)
                ->where('trang_thai', 0)
                ->exists();

            if ($isEnrolled) {
                return true;
            }
        }

        if ($classId && $this->canStudentAccessClassExam($examId, $masv, $classId)) {
            return true;
        }

        if (!$classId) {
            $studentClassIds = DB::table('table_center_sv_lophocphan')
                ->where('masv', $masv)
                ->where('trang_thai', 0)
                ->pluck('center_lhp_id')
                ->toArray();

            foreach ($studentClassIds as $scId) {
                if ($this->canStudentAccessClassExam($examId, $masv, $scId)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Check whether a student can open a class program exam.
     *
     * @param int $examId
     * @param string $masv
     * @param int|null $classId
     *
     * @return bool
     */
    public function canStudentAccessClassExam(int $examId, string $masv, ?int $classId): bool
    {
        if ($examId <= 0 || '' === trim($masv) || !$classId) {
            return false;
        }

        $isEnrolled = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->exists();

        if (!$isEnrolled) {
            return false;
        }

        $lhp = DB::table('table_center_lophocphan')->where('id', $classId)->first();

        if (!$lhp) {
            return false;
        }

        $isClassExam = DB::table('table_center_exam')
            ->where('id', $examId)
            ->where('center_lhp_id', $classId)
            ->exists();

        if ($isClassExam) {
            return true;
        }

        $programIds = [];

        if (!empty($lhp->programs_json)) {
            $programs = json_decode($lhp->programs_json, true) ?: [];

            usort($programs, function ($a, $b) {
                $orderA = is_array($a) ? (int)($a['thu_tu'] ?? 0) : 0;
                $orderB = is_array($b) ? (int)($b['thu_tu'] ?? 0) : 0;

                return $orderA <=> $orderB;
            });

            foreach ($programs as $program) {
                if (is_array($program) && isset($program['id'])) {
                    $programIds[] = (int)$program['id'];
                } elseif (is_numeric($program)) {
                    $programIds[] = (int)$program;
                }
            }
        }

        if (empty($programIds) && !empty($lhp->khoa_hoc_id)) {
            $programIds = DB::table('table_center_khoa_hoc_program')
                ->where('khoa_hoc_id', $lhp->khoa_hoc_id)
                ->orderBy('thu_tu')
                ->pluck('program_id')
                ->map(fn ($id) => (int)$id)
                ->toArray();
        }

        if (empty($programIds) && !empty($lhp->khoa_hoc_id)) {
            $courseProgram = DB::table('table_center_khoa_hoc')
                ->where('id', $lhp->khoa_hoc_id)
                ->value('program_id');
            $coursePrograms = json_decode((string)$courseProgram, true);

            if (is_array($coursePrograms)) {
                foreach ($coursePrograms as $program) {
                    if (is_array($program) && isset($program['id'])) {
                        $programIds[] = (int)$program['id'];
                    } elseif (is_numeric($program)) {
                        $programIds[] = (int)$program;
                    }
                }
            } elseif (is_numeric($courseProgram)) {
                $programIds[] = (int)$courseProgram;
            }
        }

        if (empty($programIds) && !empty($lhp->program_id)) {
            $programIds[] = (int)$lhp->program_id;
        }

        $programIds = array_values(array_unique(array_filter($programIds)));

        if (empty($programIds)) {
            return false;
        }

        $isStandaloneProgramExam = DB::table('table_center_program_exam')
            ->whereIn('program_id', $programIds)
            ->where('exam_id', $examId)
            ->exists();

        if ($isStandaloneProgramExam) {
            return true;
        }

        $sessionRows = DB::table('table_center_program_hocphan AS ph')
            ->leftJoin('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $programIds)
            ->select(DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
            ->get();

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
                    $type = strtolower((string)($item['type'] ?? ''));
                    $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                    if ('center_exam' === $type && $sourceId === $examId) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    /**
     * Decode exam config payload.
     *
     * @param mixed $configJson
     *
     * @return array
     */
    private function decodeExamConfig(mixed $configJson): array
    {
        if (!is_string($configJson) || '' === trim($configJson)) {
            return [];
        }

        $decoded = json_decode($configJson, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Filter one question list down to the items that students actually answer.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    private function filterScorableAttemptQuestions(Collection $questions): Collection
    {
        $nestedStructuralTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
        $childrenByParent = $questions->groupBy(fn ($question) => (int)($question->parent_id ?? 0));

        return $questions
            ->filter(function ($question) use ($childrenByParent, $nestedStructuralTypes) {
                $type = strtoupper(trim((string)($question->type ?? '')));

                if ($this->isDisplayOnlyQuestionType($type)) {
                    return false;
                }

                if (!in_array($type, $nestedStructuralTypes, true)) {
                    return true;
                }

                return collect($childrenByParent[(int)($question->id ?? 0)] ?? [])->isEmpty();
            })
            ->values();
    }

    /**
     * Find one exam record by ID for access verification.
     *
     * @param int $id
     *
     * @return object|null
     */
    private function findExamById(int $id): ?object
    {
        return DB::table('table_center_exam AS e')
            ->leftJoin('table_center_lophocphan AS clhp', 'e.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_category AS cat', 'e.category_id', '=', 'cat.id')
            ->where('e.id', $id)
            ->select('e.*', 'clhp.ten_lop', 'clhp.ma_lop', 'cat.ten AS category_name')
            ->first();
    }

    /**
     * Check whether a question type is display-only.
     *
     * @param string $type
     *
     * @return bool
     */
    private function isDisplayOnlyQuestionType(string $type): bool
    {
        return in_array(strtolower(trim($type)), self::DISPLAY_ONLY_TYPES, true);
    }
}
