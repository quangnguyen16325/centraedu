<?php

namespace App\Handler\Center\KiemTraCuoiHocPhan;

use App\Constants\CenterExamPublicationConstants;
use App\Constants\CenterDeviceConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Entity\Center\CenterExam;
use App\Entity\Exam\ExamSchema;
use App\Repository\Center\ExamRepository;
use App\Services\Center\ProgramContentSnapshotService;
use App\Validators\Request\CenterProgramContentSnapshotValidator;
use App\Services\Center\CenterLeadSyncService;
use App\Services\Center\CenterExamLanguageFrameworkService;
use App\Services\Center\CenterExamOutcomeService;
use App\Services\Center\CenterExamAttemptStateService;
use App\Services\Center\CenterExamEditorInventoryService;
use App\Services\Center\CenterExamJlptResultService;
use App\Services\Center\CenterExamSessionAndExportService;
use App\Services\Center\CenterExamAttemptExecutionService;
use App\Services\Center\CenterExamBankImportAndRandomService;
use App\Services\Center\CenterExamQuestionAuthoringService;
use App\Services\Center\CenterExamSchemaAndSectionService;
use App\Services\Center\CenterExamStructureAndScoringService;
use App\Services\Center\CenterExamStudentAccessService;
use App\Services\Center\CenterExamSectionRulesService;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterStudentEventNotificationService;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\JftExamService;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class KiemTraCuoiHocPhanHandler
{
    private ?bool $hasAttemptDeviceColumnsCache = null;
    private ?CenterExamSchemaAndSectionService $fallbackSchemaAndSectionService = null;

    public const MANUAL_GRADING_TYPES = KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES;
    public const MANUAL_BANK_TYPES = ['TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'TAI_FILE', 'GHI_AM', 'VIDEO', 'essay', 'short_answer', 'long_answer'];
    public const DISPLAY_ONLY_TYPES = ['group_header'];
    public const EXAM_MODES = CenterExam::EXAM_MODES;
    public const LANGUAGE_CODES = CenterExam::LANGUAGE_CODES;
    public const STRUCTURE_MODES = CenterExam::STRUCTURE_MODES;
    public const QUESTION_BUCKETS = ['objective', 'manual'];
    public const GENERATION_MODES = CenterExam::GENERATION_MODES;
    public const MOCK_TEST_EXAM_KIND = CenterExam::MOCK_TEST_EXAM_KIND;
    public const PUBLIC_PRACTICE_MODES = CenterExam::PUBLIC_PRACTICE_MODES;
    public const DEFAULT_PUBLIC_PRACTICE_MODE = CenterExam::DEFAULT_PUBLIC_PRACTICE_MODE;
    public const LEGACY_PUBLIC_PRACTICE_MODE = 'flexible_parts';
    public const EXPLANATION_VISIBILITY_MODES = CenterExam::EXPLANATION_VISIBILITY_MODES;
    public const DEFAULT_EXPLANATION_VISIBILITY_MODE = CenterExam::DEFAULT_EXPLANATION_VISIBILITY_MODE;
    public const LEGACY_EXPLANATION_VISIBILITY_MODE = 'show';
    public const DEFAULT_AUDIO_SEEK_LOCK_ENABLED = false;
    public const DEFAULT_AUDIO_MAX_PLAYS = 0;
    public const ALLOWED_MIMES_BY_EXTENSION = CenterExamJlptResultService::ALLOWED_MIMES_BY_EXTENSION;
    private const JLPT_PASS_POINTS = KiemTraCuoiHocPhanConstants::JLPT_PASS_POINTS;
    private const JLPT_SECTION_MIN_POINTS = KiemTraCuoiHocPhanConstants::JLPT_SECTION_MIN_POINTS;

    public function __construct(
        private readonly RandomExamHandler $randomExamHandler,
        private readonly CenterLeadSyncService $leadSyncService,
        private readonly ExamRepository $examRepository,
        private readonly CenterExamOutcomeService $outcomeService,
        private readonly CenterExamSiteService $examSiteService,
        private readonly ?ProgramContentSnapshotService $programContentSnapshotService = null,
        private readonly ?CenterProgramContentSnapshotValidator $programContentSnapshotValidator = null,
        private readonly ?JftExamService $jftExamService = null,
        private readonly ?CenterAutoNotificationService $autoNotificationService = null,
        private readonly ?CenterStudentEventNotificationService $studentEventNotificationService = null,
        private readonly ?CenterExamLanguageFrameworkService $languageFrameworkService = null,
        private readonly ?CenterExamSectionRulesService $sectionRulesService = null,
        private readonly ?CenterExamEditorInventoryService $editorInventoryService = null,
        private readonly ?CenterExamAttemptStateService $attemptStateService = null,
        private readonly ?CenterExamJlptResultService $jlptResultService = null,
        private readonly ?CenterExamSessionAndExportService $sessionAndExportService = null,
        private readonly ?CenterExamStudentAccessService $studentAccessService = null,
        private readonly ?CenterExamSchemaAndSectionService $schemaAndSectionService = null,
        private readonly ?CenterExamStructureAndScoringService $structureAndScoringService = null,
        private readonly ?CenterExamQuestionAuthoringService $questionAuthoringService = null,
        private readonly ?CenterExamBankImportAndRandomService $bankImportAndRandomService = null,
        private readonly ?CenterExamAttemptExecutionService $attemptExecutionService = null
    ) {
    }

    /**
     * Create an independent exam copy for program editing.
     *
     * @param int $sourceId
     * @param int $programId
     * @param Request $request
     *
     * @return array|null
     */
    public function copyForProgram(int $sourceId, int $programId, Request $request): ?array
    {
        $position = $this->programContentSnapshotValidator->validate($request);

        return $this->programContentSnapshotService->createExam($sourceId, $programId, $position, (string)session('emailtrungtam'));
    }

    /**
     * Build shared select options for the exam list filters.
     *
     * @param Collection $categories
     *
     * @return array
     */
    public function getFilterSelectOptions(Collection $categories): array
    {
        return [
            'categories' => $categories
                ->map(fn (object $category): array => [
                    'value' => (string)$category->id,
                    'label' => (string)$category->ten,
                    'title' => (string)$category->ten,
                ])
                ->push([
                    'value' => 'none',
                    'label' => 'Chưa phân loại',
                ])
                ->values()
                ->all(),
            'kinds' => [
                ['value' => 'test', 'label' => 'Kiểm tra'],
                ['value' => 'practice', 'label' => 'Thực hành'],
                ['value' => 'mock_test', 'label' => 'Thi thử - test kiến thức'],
            ],
            'doingStatuses' => [
                ['value' => 'lam_truoc', 'label' => 'Làm trước'],
                ['value' => 'lam_sau', 'label' => 'Làm sau'],
                ['value' => 'btvn', 'label' => 'BTVN'],
            ],
            'statuses' => [
                ['value' => 'published', 'label' => 'Công khai'],
                ['value' => 'draft', 'label' => 'Bản nháp'],
            ],
            'sorts' => [
                ['value' => 'desc', 'label' => 'Mới nhất'],
                ['value' => 'asc', 'label' => 'Cũ nhất'],
            ],
        ];
    }

    /**
     * Get statistics of total, published, and draft exams.
     *
     * @return array
     */
    public function getExamStatistics(): array
    {
        return [
            'totalExams' => DB::table('table_center_exam')->count(),
            'publishedExams' => DB::table('table_center_exam')->where('status', 'published')->count(),
            'draftExams' => DB::table('table_center_exam')->where('status', 'draft')->count(),
        ];
    }

    /**
     * Get active exam categories.
     *
     * @return Collection
     */
    public function getCategories(): Collection
    {
        return $this->resolveBankImportAndRandomService()->getCategories();
    }

    /**
     * Get question bank categories with difficulty stats.
     *
     * @param int|null $categoryId
     *
     * @return Collection
     */
    public function getBankCategoriesWithStats(?int $categoryId = null): Collection
    {
        return $this->resolveBankImportAndRandomService()->getBankCategoriesWithStats($categoryId);
    }

    /**
     * Get importable bank questions for one category.
     *
     * @param int $categoryId
     *
     * @return Collection
     */
    public function getBankQuestionsByCategoryForImport(int $categoryId): Collection
    {
        return $this->resolveBankImportAndRandomService()->getBankQuestionsByCategoryForImport($categoryId);
    }

    /**
     * Get exam list.
     *
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    public function getList(Request $request): LengthAwarePaginator
    {
        return $this->examRepository->getList($request, 12);
    }

    /**
     * Build student exam list view data.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentExamListData(string $masv): array
    {
        return $this->resolveStudentAccessService()->getStudentExamListData(
            $masv,
            fn (array $ids) => $this->preloadSections($ids),
            fn (int $examId) => $this->getQuestions($examId),
            fn (int $examId, array $answers, ?int $attemptId = null, ?object $exam = null, ?array $manualGrades = null, ?Collection $questions = null) => $this->evaluateAttemptResult($examId, $answers, $attemptId, $exam, $manualGrades, $questions)
        );
    }

    /**
     * Build student exam list AJAX payload.
     *
     * @param string $masv
     * @param array $filters
     *
     * @return array
     */
    public function getStudentExamListDataForAjax(string $masv, array $filters = []): array
    {
        return $this->resolveStudentAccessService()->getStudentExamListDataForAjax(
            $masv,
            $filters,
            fn (array $ids) => $this->preloadSections($ids),
            fn (int $examId) => $this->getQuestions($examId),
            fn (int $examId, array $answers, ?int $attemptId = null, ?object $exam = null, ?array $manualGrades = null, ?Collection $questions = null) => $this->evaluateAttemptResult($examId, $answers, $attemptId, $exam, $manualGrades, $questions)
        );
    }

    /**
     * Get published exams accessible to a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getPublishedExamsForStudent(string $masv): Collection
    {
        return $this->resolveStudentAccessService()->getPublishedExamsForStudent(
            $masv,
            fn (array $ids) => $this->preloadSections($ids),
            fn (int $examId) => $this->getQuestions($examId),
            fn (int $examId, array $answers, ?int $attemptId = null, ?object $exam = null, ?array $manualGrades = null, ?Collection $questions = null) => $this->evaluateAttemptResult($examId, $answers, $attemptId, $exam, $manualGrades, $questions)
        );
    }

    /**
     * Get exam details.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        return $this->resolveSchemaAndSectionService()->getById($id);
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
        return $this->resolveStudentAccessService()->getJftTimingMode($exam);
    }

    /**
     * Determine whether immediate results may be shown.
     *
     * @param object $exam
     * @param object|null $attempt
     *
     * @return bool
     */
    public function canShowImmediateResult(object $exam, ?object $attempt = null): bool
    {
        return $this->resolveStudentAccessService()->canShowImmediateResult($exam, $attempt);
    }

    /**
     * Determine whether immediate result visibility is forced.
     *
     * @param object $exam
     * @param object|null $attempt
     *
     * @return bool
     */
    public function shouldForceImmediateResultVisibility(object $exam, ?object $attempt = null): bool
    {
        return $this->resolveStudentAccessService()->shouldForceImmediateResultVisibility($exam, $attempt);
    }

    /**
     * Resolve public practice mode for an exam.
     *
     * @param object|array|null $exam
     *
     * @return string
     */
    public function resolvePublicPracticeMode(object|array|null $exam): string
    {
        return $this->resolveStudentAccessService()->resolvePublicPracticeMode($exam);
    }

    /**
     * Check whether an exam allows flexible public practice.
     *
     * @param object|array|null $exam
     *
     * @return bool
     */
    public function allowsFlexiblePublicPractice(object|array|null $exam): bool
    {
        return $this->resolveStudentAccessService()->allowsFlexiblePublicPractice($exam);
    }

    /**
     * Resolve explanation visibility mode for an exam.
     *
     * @param object|array|null $exam
     *
     * @return string
     */
    public function resolveExplanationVisibilityMode(object|array|null $exam): string
    {
        return $this->resolveStudentAccessService()->resolveExplanationVisibilityMode($exam);
    }

    /**
     * Determine whether explanations may be displayed after submission.
     *
     * @param object|array|null $exam
     *
     * @return bool
     */
    public function canShowExplanationsAfterSubmit(object|array|null $exam): bool
    {
        return $this->resolveStudentAccessService()->canShowExplanationsAfterSubmit($exam);
    }

    /**
     * Check whether a student can access an exam.
     *
     * @param int $examId
     * @param string $masv
     * @param int|null $classId
     *
     * @return bool
     */
    public function canStudentAccessExam(int $examId, string $masv, ?int $classId = null): bool
    {
        return $this->resolveStudentAccessService()->canStudentAccessExam($examId, $masv, $classId);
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
    public function canStudentAccessClassExam(int $examId, string $masv, ?int $classId = null): bool
    {
        return $this->resolveStudentAccessService()->canStudentAccessClassExam($examId, $masv, $classId);
    }

    /**
     * Create a new exam.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::transaction(function () use ($data) {
            $examCode = 'RAND-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            $maxAttempts = $this->resolveExamMaxAttempts($data);
            $examData = [
                'exam_code' => $examCode,
                'center_lhp_id' => $data['center_lhp_id'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'duration_minutes' => $data['duration_minutes'] ?? 60,
                'max_attempts' => $maxAttempts,
                'pass_score' => $data['pass_score'] ?? 50,
                'start_time' => $data['start_time'] ?? null,
                'end_time' => $data['end_time'] ?? null,
                'status' => $data['status'] ?? ExamSchema::DEFAULT_LIFECYCLE_STATUS,
                'exam_type' => $data['exam_type'] ?? CenterExam::DEFAULT_EXAM_TYPE,
                'exam_kind' => $data['exam_kind'] ?? CenterExam::DEFAULT_EXAM_KIND,
                'exam_mode' => $data['exam_mode'] ?? CenterExam::DEFAULT_EXAM_MODE,
                'question_generation_mode' => $data['question_generation_mode'] ?? CenterExam::DEFAULT_GENERATION_MODE,
                'language_code' => $data['language_code'] ?? null,
                'framework_code' => $data['framework_code'] ?? null,
                'level_code' => $data['level_code'] ?? null,
                'structure_mode' => $data['structure_mode'] ?? CenterExam::DEFAULT_STRUCTURE_MODE,
                'config_json' => $data['config_json'] ?? null,
                'doing_status' => $data['doing_status'] ?? CenterExam::DEFAULT_DOING_STATUS,
                'audience_mode' => $data['audience_mode'] ?? CenterExam::DEFAULT_AUDIENCE_MODE,
                'publish_grade' => $data['publish_grade'] ?? 0,
                'multiple_choice_score' => $data['multiple_choice_score'] ?? 10,
                'essay_score' => $data['essay_score'] ?? 0,
                'mc_count' => $data['mc_count'] ?? 0,
                'essay_count' => $data['essay_count'] ?? 0,
                'total_score' => $data['total_score'] ?? 10,
                'pct_easy' => $data['pct_easy'] ?? 0,
                'pct_medium' => $data['pct_medium'] ?? 0,
                'pct_hard' => $data['pct_hard'] ?? 0,
                'password' => $data['password'] ?? null,
                'created_by' => $data['created_by'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (DB::getSchemaBuilder()->hasColumn('table_center_exam', 'pass_points')) {
                $examData['pass_points'] = $data['pass_points'] ?? null;
            }

            $examId = DB::table('table_center_exam')->insertGetId($examData);

            $this->resolveStructureAndScoringService()->syncSections($examId, $data['sections'] ?? []);

            return $examId;
        });
    }

    /**
     * Process complete exam update payload and return redirect URL and flash message.
     *
     * @param int $id
     * @param array $data
     * @param string $status
     * @param bool $isEmbed
     * @param bool $isNewProgramExam
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function handleExamUpdate(int $id, array $data, string $status = '', bool $isEmbed = false, bool $isNewProgramExam = false): array
    {
        $previousStatus = $this->examRepository->find($id, ['status'])?->status;

        if ($isEmbed) {
            $exam = $this->examRepository->find($id, ['center_lhp_id']);

            if ($exam?->center_lhp_id) {
                $data['center_lhp_id'] = (int)$exam->center_lhp_id;
            }
        }

        if (array_key_exists('sections_json', $data)) {
            $sections = $this->parseSectionsInput((string)($data['sections_json'] ?? ''));
            $data['sections'] = $sections;
            $data = $this->prepareExamPayload($data, $sections);
        }

        if (CenterExam::STATUS_PUBLISHED === $status) {
            $structureOverride = array_intersect_key($data, array_flip(['sections', 'mc_count', 'essay_count']));

            if (null !== $this->getQuestionStructureBlockingMessage($id, $structureOverride)) {
                throw new InvalidArgumentException('Số câu của đề chưa khớp cấu hình. Vui lòng điều chỉnh trước khi phát hành.');
            }
        }

        $pendingTime = null;

        if (
            !$isEmbed && CenterExam::STATUS_PUBLISHED === $previousStatus && CenterExam::STATUS_PUBLISHED === $status
            && (array_key_exists('start_time', $data) || array_key_exists('end_time', $data))
        ) {
            $pendingTime = [
                'start_time' => !empty($data['start_time']) ? Carbon::parse((string)$data['start_time'])->format('Y-m-d H:i:s') : null,
                'end_time' => !empty($data['end_time']) ? Carbon::parse((string)$data['end_time'])->format('Y-m-d H:i:s') : null,
            ];
            unset($data['start_time'], $data['end_time']);
        }

        $this->update($id, $data);

        if (null !== $pendingTime) {
            $currentTime = $this->examRepository->find($id, ['start_time', 'end_time']);
            $hasTimeChange = (string)($pendingTime['start_time'] ?? '') !== (string)($currentTime->start_time ?? '')
                || (string)($pendingTime['end_time'] ?? '') !== (string)($currentTime->end_time ?? '');

            if ($hasTimeChange) {
                session()->put('exam_pending_time.' . $id, $pendingTime);
            } else {
                session()->forget('exam_pending_time.' . $id);
            }
        } elseif (CenterExam::STATUS_PUBLISHED !== $status) {
            session()->forget('exam_pending_time.' . $id);
        }

        $embedQuery = $isEmbed ? '?embed=program' . ($isNewProgramExam ? '&program_exam_new=1' : '') : '';

        if (CenterExam::STATUS_PUBLISHED === $status && CenterExam::STATUS_PUBLISHED !== $previousStatus) {
            return [
                'redirect_url' => $isEmbed && $isNewProgramExam
                    ? "/admincp/center/thi/{$id}/finish{$embedQuery}&published=1"
                    : "/admincp/center/thi/{$id}" . $embedQuery,
                'flash_message' => 'Đã công khai & phát hành đề thi thành công.',
            ];
        }

        return [
            'redirect_url' => "/admincp/center/thi/{$id}" . $embedQuery,
            'flash_message' => null !== $pendingTime && session()->has('exam_pending_time.' . $id)
                ? 'Đã cập nhật thiết lập. Thời gian công bố sẽ áp dụng khi bấm Hoàn thành.'
                : 'Cập nhật thông tin thành công.',
        ];
    }

    /**
     * Apply a pending publication time when the exam editing step is completed.
     *
     * @param int $id
     *
     * @return void
     */
    public function completePendingExamTime(int $id): void
    {
        $pendingTime = session('exam_pending_time.' . $id);

        if (!is_array($pendingTime)) {
            return;
        }

        $exam = $this->examRepository->find($id, ['status']);

        if (!$exam || CenterExam::STATUS_PUBLISHED !== $exam->status) {
            session()->forget('exam_pending_time.' . $id);

            return;
        }

        if (null !== $this->getQuestionStructureBlockingMessage($id)) {
            throw new InvalidArgumentException('Số câu của đề chưa khớp cấu hình. Vui lòng điều chỉnh trước khi hoàn thành.');
        }

        $this->update($id, $pendingTime);
        session()->forget('exam_pending_time.' . $id);
    }

    /**
     * Update exam metadata.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $allowed = [
            'title',
            'description',
            'duration_minutes',
            'max_attempts',
            'pass_score',
            'pass_points',
            'start_time',
            'end_time',
            'status',
            'password',
            'multiple_choice_score',
            'essay_score',
            'mc_count',
            'essay_count',
            'exam_type',
            'exam_kind',
            'doing_status',
            'publish_grade',
            'total_score',
            'center_lhp_id',
            'category_id',
            'pct_easy',
            'pct_medium',
            'pct_hard',
            'exam_mode',
            'language_code',
            'framework_code',
            'level_code',
            'structure_mode',
            'config_json',
            'question_generation_mode',
            'audience_mode',
        ];

        $updateData = array_intersect_key($data, array_flip($allowed));
        $currentExam = null;

        if (array_key_exists('pass_points', $updateData) || array_key_exists('pass_score', $updateData) || array_key_exists('total_score', $updateData)) {
            $currentExam = $this->examRepository->find($id, ['total_score', 'pass_score', 'pass_points', 'config_json']);
            $totalScore = (float)($updateData['total_score'] ?? $currentExam?->total_score ?? 0);
            $updateData['pass_points'] = $this->resolveSchemaAndSectionService()->normalizeExamPassPoints(
                $updateData['pass_points'] ?? $currentExam?->pass_points ?? null,
                $updateData['pass_score'] ?? $currentExam?->pass_score ?? null,
                $totalScore
            );
            $updateData['pass_score'] = $this->resolveSchemaAndSectionService()->convertPassPointsToPercent(
                (float)($updateData['pass_points'] ?? 0),
                $totalScore
            );
        }

        if (
            array_key_exists('public_practice_mode', $data)
            || array_key_exists('explanation_visibility_mode', $data)
            || array_key_exists('audio_seek_lock_enabled', $data)
            || array_key_exists('audio_max_plays', $data)
            || array_key_exists('shuffle_questions', $data)
            || array_key_exists('correct_points', $data)
            || array_key_exists('wrong_points', $data)
        ) {
            $configOverrides = [];

            if (array_key_exists('public_practice_mode', $data)) {
                $configOverrides['public_practice_mode'] = $this->resolveSchemaAndSectionService()->normalizePublicPracticeMode($data['public_practice_mode'] ?? null);
            }

            if (array_key_exists('explanation_visibility_mode', $data)) {
                $configOverrides['explanation_visibility_mode'] = $this->resolveSchemaAndSectionService()->normalizeExplanationVisibilityMode($data['explanation_visibility_mode'] ?? null);
            }

            if (array_key_exists('audio_seek_lock_enabled', $data)) {
                $configOverrides['audio_seek_lock_enabled'] = $this->resolveSchemaAndSectionService()->normalizeAudioSeekLockEnabled($data['audio_seek_lock_enabled'] ?? null);
            }

            if (array_key_exists('audio_max_plays', $data)) {
                $configOverrides['audio_max_plays'] = $this->resolveSchemaAndSectionService()->normalizeAudioMaxPlays($data['audio_max_plays'] ?? null);
            }

            if (array_key_exists('shuffle_questions', $data)) {
                $configOverrides['shuffle_questions'] = !empty($data['shuffle_questions']);
            }

            if (array_key_exists('correct_points', $data)) {
                $configOverrides['correct_points'] = isset($data['correct_points']) && '' !== trim((string)$data['correct_points']) ? (float)$data['correct_points'] : null;
            }

            if (array_key_exists('wrong_points', $data)) {
                $configOverrides['wrong_points'] = isset($data['wrong_points']) && '' !== trim((string)$data['wrong_points']) ? (float)$data['wrong_points'] : 0.0;
            }

            $fallbackConfigJson = $currentExam?->config_json ?? ($this->examRepository->find($id, ['config_json'])?->config_json);
            $updateData['config_json'] = $this->resolveSchemaAndSectionService()->mergeExamConfig(
                $updateData['config_json'] ?? $fallbackConfigJson,
                $configOverrides
            );
        }

        if (array_key_exists('audience_mode', $updateData) || array_key_exists('max_attempts', $updateData)) {
            $updateData['max_attempts'] = $this->resolveExamMaxAttempts($data);
        }

        $updateData['updated_at'] = now();

        return $this->examRepository->updateExam($id, $updateData, function () use ($id, $data) {
            if (array_key_exists('sections', $data)) {
                $this->resolveStructureAndScoringService()->syncSections($id, $data['sections'] ?? []);
            }

            if (
                array_key_exists('pct_easy', $data)
                || array_key_exists('pct_medium', $data)
                || array_key_exists('pct_hard', $data)
            ) {
                $exam = $this->examRepository->find($id);

                if ($exam) {
                    $this->syncSectionDifficultyRatio($id, $this->resolveStructureAndScoringService()->buildExamDifficultyRatio($exam));
                }
            }

            $finalExam = $this->examRepository->find($id);

            if ($finalExam && CenterExam::STATUS_PUBLISHED === $finalExam->status) {
                $this->resolveStructureAndScoringService()->validateExamScoringStructure($id);
            }
        });
    }

    /**
     * Resolve max attempts for one exam payload.
     *
     * @param array $data
     *
     * @return int
     */
    private function resolveExamMaxAttempts(array $data): int
    {
        if (($data['exam_kind'] ?? 'test') === self::MOCK_TEST_EXAM_KIND) {
            return 0;
        }

        if (($data['audience_mode'] ?? 'student_only') === 'guest_allowed') {
            return 0;
        }

        return max(0, (int)($data['max_attempts'] ?? 0));
    }

    /**
     * Recalculate question points for an exam.
     *
     * @param int $examId
     *
     * @return void
     */
    public function recalculatePoints(int $examId): void
    {
        $this->resolveStructureAndScoringService()->recalculatePoints($examId);
    }

    /**
     * Delete an exam and related records.
     *
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        DB::transaction(function () use ($id) {
            $questionIds = DB::table('table_center_exam_question')
                ->where('exam_id', $id)
                ->pluck('id');

            DB::table('table_center_exam_answer')->whereIn('question_id', $questionIds)->delete();
            DB::table('table_center_exam_question')->where('exam_id', $id)->delete();

            if (DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
                DB::table('table_center_exam_section')->where('exam_id', $id)->delete();
            }

            DB::table('table_center_exam_attempt')->where('exam_id', $id)->delete();
            DB::table('table_center_exam_session')->where('exam_id', $id)->delete();
            DB::table('table_center_exam')->where('id', $id)->delete();
        });

        $this->resolveSchemaAndSectionService()->clearSectionsCache($id);

        return true;
    }

    /**
     * Prepare compact validation warnings for the exam form.
     *
     * @param int|null $examId
     *
     * @return array
     */
    public function getExamFormErrors(?int $examId = null): array
    {
        $messages = session('errors')?->getBag('default')->all() ?? [];

        return $this->jftExamService?->groupPromptErrors($messages, $examId) ?? ['groups' => [], 'other' => $messages];
    }

    /**
     * Get the publication sites available in the quick round modal.
     *
     * @return array
     */
    public function getPublicationSiteOptions(): array
    {
        return CenterExamPublicationConstants::SITES;
    }

    /**
     * Get exam questions.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getQuestions(int $examId): Collection
    {
        return $this->resolveQuestionAuthoringService()->getQuestions($examId);
    }

    /**
     * Get exam sections.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getSections(int $examId): Collection
    {
        return $this->resolveSchemaAndSectionService()->getSections($examId);
    }

    /**
     * Preload exam sections for multiple exams.
     *
     * @param array $examIds
     *
     * @return void
     */
    public function preloadSections(array $examIds): void
    {
        $this->resolveSchemaAndSectionService()->preloadSections($examIds);
    }

    /**
     * Add a question to an exam.
     *
     * @param int $examId
     * @param array $data
     *
     * @return int
     */
    public function addQuestion(int $examId, array $data): int
    {
        return $this->resolveQuestionAuthoringService()->addQuestion($examId, $data);
    }

    /**
     * Build data for the exam detail screen.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getShowViewData(int $id): ?array
    {
        $exam = $this->getById($id);

        if (!$exam) {
            return null;
        }

        $pendingExamTime = session('exam_pending_time.' . $id);
        $questions = $this->getQuestions($id);
        $sections = $this->getSections($id);
        $questionDisplayContents = $this->jftExamService?->authoringPromptContents($exam, $questions, $sections) ?? [];
        $structureAudit = $this->inspectQuestionStructure($id);
        $qbStats = $this->getQuestionBankStats();
        $subjects = DB::table('table_center_monhoc')->orderBy('ten_monhoc')->get();
        $categories = $this->getCategories();
        $initialEditSections = $this->buildInitialEditSections($sections);
        $bankQuestions = $this->getRecentBankQuestions();
        $questionGroups = $this->getQuestionGroupsForImport();
        $questionBankCategories = DB::table('table_center_category AS c')
            ->join('table_center_question_bank AS qb', function ($join) {
                $join->on('qb.category_id', '=', 'c.id')
                    ->whereNull('qb.parent_id');
            })
            ->select('c.id', 'c.ten', 'c.loai', 'c.thu_tu')
            ->where('c.is_active', 1)
            ->groupBy('c.id', 'c.ten', 'c.loai', 'c.thu_tu')
            ->orderBy('c.thu_tu')
            ->orderBy('c.ten')
            ->get();
        $categoryQuestionInventory = DB::table('table_center_question_bank AS qb')
            ->join('table_center_category AS c', 'qb.category_id', '=', 'c.id')
            ->select(
                'qb.category_id',
                'c.ten AS category_name',
                DB::raw('COUNT(*) AS total'),
                DB::raw("SUM(CASE WHEN qb.do_kho = 'de' THEN 1 ELSE 0 END) AS easy"),
                DB::raw("SUM(CASE WHEN qb.do_kho = 'trung_binh' THEN 1 ELSE 0 END) AS medium"),
                DB::raw("SUM(CASE WHEN qb.do_kho = 'kho' THEN 1 ELSE 0 END) AS hard")
            )
            ->whereNotNull('qb.category_id')
            ->whereNull('qb.parent_id')
            ->whereNotIn('qb.loai', self::MANUAL_BANK_TYPES)
            ->groupBy('qb.category_id', 'c.ten')
            ->get()
            ->keyBy('category_id');
        $editBankCategories = $this->buildEditBankCategories($questionBankCategories, $categoryQuestionInventory);
        $editQuestionGroups = $this->buildEditQuestionGroups();
        $jftWholeExamTimer = $this->jftExamService?->usesWholeExamTimer($exam) ?? false;
        $jftPromptLanguages = JftExamService::LANGUAGES;
        $randomSectionSummaries = $this->buildRandomSectionSummaries($initialEditSections, $editBankCategories, $editQuestionGroups);
        $mcCountLoaded = 0;
        $essayCountLoaded = 0;

        if (is_array($structureAudit)) {
            $mcCountLoaded = max(0, (int)($structureAudit['current_objective'] ?? 0));
            $essayCountLoaded = max(0, (int)($structureAudit['current_manual'] ?? 0));
        } else {
            foreach ($questions as $question) {
                if (in_array($question->type, self::DISPLAY_ONLY_TYPES, true)) {
                    continue;
                }

                if (in_array($question->type, self::MANUAL_GRADING_TYPES, true)) {
                    $essayCountLoaded++;
                } else {
                    $mcCountLoaded++;
                }
            }
        }

        $mondais = [];

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            $mondais = DB::table('table_center_exam_mondai')
                ->where('exam_id', $id)
                ->orderBy('sort_order')
                ->get();
        }

        $groupHeaderSourceIds = collect($questions)
            ->filter(static fn (object $question): bool => 'group_header' === ($question->type ?? null))
            ->map(static function (object $question): int {
                $options = is_string($question->options_json ?? null)
                    ? (json_decode($question->options_json, true) ?: [])
                    : (is_array($question->options_json ?? null) ? $question->options_json : []);

                return (int)($options['group_id'] ?? 0);
            })
            ->filter(static fn (int $groupId): bool => $groupId > 0)
            ->unique()
            ->values();

        $groupHeaderFileMap = $groupHeaderSourceIds->isNotEmpty()
            ? DB::table('table_center_question_group')
                ->whereIn('id', $groupHeaderSourceIds->all())
                ->pluck('file_dinh_kem', 'id')
                ->toArray()
            : [];

        return compact(
            'exam',
            'pendingExamTime',
            'questions',
            'questionDisplayContents',
            'sections',
            'mondais',
            'structureAudit',
            'qbStats',
            'subjects',
            'categories',
            'bankQuestions',
            'questionGroups',
            'questionBankCategories',
            'categoryQuestionInventory',
            'initialEditSections',
            'jftWholeExamTimer',
            'jftPromptLanguages',
            'editBankCategories',
            'editQuestionGroups',
            'randomSectionSummaries',
            'mcCountLoaded',
            'essayCountLoaded',
            'groupHeaderFileMap'
        );
    }

    /**
     * Add a question from request input.
     *
     * @param int $examId
     * @param Request $request
     *
     * @return array
     */
    public function addQuestionFromRequest(int $examId, Request $request): array
    {
        return $this->resolveQuestionAuthoringService()->addQuestionFromRequest($examId, $request);
    }

    /**
     * Update a question from request input.
     *
     * @param int $questionId
     * @param Request $request
     *
     * @return array
     */
    public function updateQuestionFromRequest(int $questionId, Request $request): array
    {
        return $this->resolveQuestionAuthoringService()->updateQuestionFromRequest($questionId, $request);
    }

    /**
     * Import selected questions from another exam.
     *
     * @param int $examId
     * @param array $examQuestionIds
     * @param string|null $targetSectionCode
     *
     * @return int
     */
    public function importQuestionsFromExam(int $examId, array $examQuestionIds, ?string $targetSectionCode = null, ?int $targetMondaiId = null): int
    {
        return $this->resolveBankImportAndRandomService()->importQuestionsFromExam($examId, $examQuestionIds, $targetSectionCode, $targetMondaiId);
    }

    /**
     * Get students of the exam class.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getClassStudents(int $examId): Collection
    {
        $exam = $this->getById($examId);

        if (!$exam || empty($exam->center_lhp_id)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS csv')
            ->join('table_sinhvien AS s', 'csv.masv', '=', 's.masv')
            ->where('csv.center_lhp_id', $exam->center_lhp_id)
            ->select('s.masv', 's.hodem', 's.ten')
            ->get();
    }

    /**
     * @param int $questionId
     * @param array $data
     *
     * @return bool
     */
    public function updateQuestion(int $questionId, array $data): bool
    {
        return $this->resolveQuestionAuthoringService()->updateQuestion($questionId, $data);
    }

    /**
     * Apply an exact point distribution across questions.
     *
     * @param Collection $questions
     * @param int $totalUnits
     *
     * @return void
     */
    private function applyDistributedPointsToQuestions(Collection $questions, int $totalUnits): void
    {
        $this->resolveStructureAndScoringService()->applyDistributedPointsToQuestions($questions, $totalUnits);
    }

    /**
     * @param int $questionId
     *
     * @return bool
     */
    public function deleteQuestion(int $questionId): bool
    {
        return $this->resolveQuestionAuthoringService()->deleteQuestion($questionId);
    }

    /**
     * @param int $examId
     *
     * @return void
     */
    public function shuffleQuestions(int $examId): void
    {
        $this->resolveQuestionAuthoringService()->shuffleQuestions($examId);
    }

    /**
     * @param int $examId
     * @param array $qbIds
     *
     * @return int
     */
    public function importQuestions(int $examId, array $qbIds, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        return $this->resolveBankImportAndRandomService()->importQuestions($examId, $qbIds, $preferredSectionCode, $targetMondaiId);
    }

    /**
     * Import questions from a group and prepare feedback.
     *
     * @param int $examId
     * @param int $groupId
     * @param int $requestedCount
     * @param string|null $preferredSectionCode
     * @param int|null $targetMondaiId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function handleGroupImport(int $examId, int $groupId, int $requestedCount, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): array
    {
        return $this->resolveBankImportAndRandomService()->handleGroupImport($examId, $groupId, $requestedCount, $preferredSectionCode, $targetMondaiId);
    }

    /**
     * Import a random subset of a question group.
     *
     * @param int $examId
     * @param int $groupId
     * @param string|null $preferredSectionCode
     * @param int|null $targetMondaiId
     * @param int $requestedCount
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function importGroup(int $examId, int $groupId, ?string $preferredSectionCode = null, ?int $targetMondaiId = null, int $requestedCount = 0): int
    {
        return $this->resolveBankImportAndRandomService()->importGroup($examId, $groupId, $preferredSectionCode, $targetMondaiId, $requestedCount);
    }

    /**
     * @param int $examId
     * @param array $refs
     *
     * @return int
     */
    public function importGroupItems(int $examId, array $refs, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        return $this->resolveBankImportAndRandomService()->importGroupItems($examId, $refs, $preferredSectionCode, $targetMondaiId);
    }

    /**
     * @param int $examId
     * @param string $masv
     *
     * @return int
     */
    public function getAttemptCount(int $examId, string $masv): int
    {
        return $this->resolveAttemptExecutionService()->getAttemptCount($examId, $masv);
    }

    /**
     * @param int $examId
     * @param string $masv
     *
     * @return int
     */
    public function getSubmittedAttemptCount(int $examId, string $masv): int
    {
        return $this->resolveAttemptExecutionService()->getSubmittedAttemptCount($examId, $masv);
    }

    /**
     * Check if an attempt is still within the valid time limit.
     *
     * @param object $attempt
     *
     * @return bool
     */
    public function isAttemptWithinTimeLimit(object $attempt): bool
    {
        return $this->resolveAttemptExecutionService()->isAttemptWithinTimeLimit($attempt);
    }

    /**
     * @param int $examId
     * @param string $masv
     *
     * @return object|null
     */
    public function getInProgressAttempt(int $examId, string $masv): ?object
    {
        return $this->resolveAttemptExecutionService()->getInProgressAttempt($examId, $masv);
    }

    /**
     * Start or resume an attempt, generating a random question snapshot when needed.
     *
     * @param int $examId
     * @param string $masv
     * @param int|null $userId
     * @param array $device
     *
     * @return int
     */
    public function startAttempt(int $examId, string $masv, ?int $userId = null, array $device = []): int
    {
        return DB::transaction(function () use ($examId, $masv, $userId, $device) {
            $existing = DB::table('table_center_exam_attempt')
                ->where('exam_id', $examId)
                ->where('masv', $masv)
                ->where('status', 'in_progress')
                ->lockForUpdate()
                ->first();

            $exam = $this->getById($examId);
            $isRandom = ($exam->question_generation_mode ?? 'fixed') === 'random_per_student';

            if ($existing) {
                if ($userId) {
                    DB::table('table_center_exam_attempt')
                        ->where('id', $existing->id)
                        ->update([
                            'user_id' => $userId,
                            'updated_at' => now(),
                        ]);
                }

                if ($isRandom) {
                    $this->randomExamHandler->generateAndSnapshot($existing->id, $examId);
                }

                return $existing->id;
            }

            $insertData = [
                'exam_id' => $examId,
                'masv' => $masv,
                'participant_type' => 'student',
                'site_code' => $this->examSiteService->resolveRequestSiteCode(),
                'answers' => json_encode([]),
                'score' => 0,
                'correct_count' => 0,
                'total_questions' => 0,
                'status' => ExamSchema::DEFAULT_ATTEMPT_STATUS,
                'started_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($userId) {
                $insertData['user_id'] = $userId;
            }

            $attemptId = DB::table('table_center_exam_attempt')->insertGetId($this->withAttemptDevice($insertData, $device));

            if ($isRandom) {
                $this->randomExamHandler->generateAndSnapshot($attemptId, $examId);
            }

            return $attemptId;
        });
    }

    /**
     * Get questions for an attempt: snapshot for random mode, live for fixed mode.
     *
     * @param int $examId
     * @param int|null $attemptId
     *
     * @return Collection
     */
    public function getQuestionsForAttempt(int $examId, ?int $attemptId = null): Collection
    {
        /** @phpstan-ignore isset.initializedProperty */
        $exam = isset($this->examRepository)
            ? $this->examRepository->findRuntimeMetaCached($examId)
            : $this->getById($examId);

        if ($attemptId) {
            if (($exam->question_generation_mode ?? 'fixed') === 'random_per_student') {
                $questions = $this->randomExamHandler->getSnapshotQuestions($attemptId);

                if ($questions->isEmpty()) {
                    $this->randomExamHandler->generateAndSnapshot($attemptId, $examId);
                    $questions = $this->randomExamHandler->getSnapshotQuestions($attemptId);
                }

                return $questions;
            }
        }

        $questions = 'published' === ($exam->status ?? null)
            ? $this->getPublishedQuestionsCached($examId)
            : $this->getQuestions($examId);

        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== ($exam->framework_code ?? null)) {
            return $questions;
        }

        return $this->jftExamService?->localizeQuestions($exam, $questions, $this->getSections($examId)) ?? $questions;
    }

    /**
     * Load fixed-mode published exam questions and answers via Redis cache.
     *
     * @param int $examId
     *
     * @return Collection
     */
    private function getPublishedQuestionsCached(int $examId): Collection
    {
        $cacheKey = ExamRepository::publishedQuestionsCacheKey($examId);
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return collect($cached)->map(static function (array $row): object {
                $answers = $row['answers'] ?? [];
                unset($row['answers']);
                $question = (object)$row;
                $question->answers = collect($answers)
                    ->map(static fn (array $answer): object => (object)$answer);

                return $question;
            });
        }

        $questions = $this->getQuestions($examId);

        $payload = $questions->map(static function (object $question): array {
            $row = (array)$question;
            $answers = $question->answers ?? collect();
            $row['answers'] = $answers instanceof Collection
                ? $answers->map(static fn (object $answer): array => (array)$answer)->values()->all()
                : [];

            return $row;
        })->values()->all();

        Cache::put($cacheKey, $payload, ExamRepository::CACHE_TTL_SECONDS);

        return $questions;
    }

    /**
     * Build preview questions for the admin student-preview screen.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getPreviewQuestions(int $examId): Collection
    {
        $exam = $this->getById($examId);

        if (($exam->question_generation_mode ?? 'fixed') === 'random_per_student') {
            return $this->randomExamHandler->buildPreviewQuestions($examId);
        }

        $questions = $this->getQuestions($examId);

        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== ($exam->framework_code ?? null)) {
            return $questions;
        }

        return $this->jftExamService?->localizeQuestions($exam, $questions, $this->getSections($examId)) ?? $questions;
    }

    /**
     * Build a teacher's unsaved program exam preview.
     *
     * @param int $examId
     * @param int $programId
     *
     * @return array
     */
    public function getTeacherProgramPreviewData(int $examId, int $programId): array
    {
        return $this->resolveAttemptExecutionService()->getTeacherProgramPreviewData($examId, $programId, fn (int $eId) => $this->getPreviewQuestions($eId));
    }

    /**
     * Evaluate a teacher's program exam trial without saving an attempt.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return array
     */
    public function getTeacherProgramTrialResultData(Request $request, int $examId): array
    {
        return $this->resolveAttemptExecutionService()->getTeacherProgramTrialResultData($request, $examId, fn (int $eId) => $this->getPreviewQuestions($eId));
    }

    /**
     * Get the Mondai list for an exam.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getExamMondais(int $examId): Collection
    {
        return $this->resolveQuestionAuthoringService()->getExamMondais($examId);
    }

    /**
     * Check whether the bank pool is sufficient for a random exam.
     *
     * @param int $examId
     *
     * @return array
     */
    public function checkPoolSufficiency(int $examId): array
    {
        return $this->randomExamHandler->checkPoolSufficiency($examId);
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function getAttemptById(int $id): ?object
    {
        return $this->resolveAttemptExecutionService()->getAttemptById($id);
    }

    /**
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentAttemptById(int $id, string $masv): ?object
    {
        return $this->resolveAttemptExecutionService()->getStudentAttemptById($id, $masv);
    }

    /**
     * Extract normalized student answers from one attempt.
     *
     * @param object|null $attempt
     *
     * @return array
     */
    public function extractAttemptAnswers(?object $attempt): array
    {
        return $this->resolveAttemptStateService()->extractAttemptAnswers($attempt);
    }

    /**
     * Extract stored review metadata from one attempt.
     *
     * @param object|null $attempt
     *
     * @return array
     */
    public function extractAttemptReviewMeta(?object $attempt): array
    {
        return $this->resolveAttemptStateService()->extractAttemptReviewMeta($attempt);
    }

    /**
     * Extract flagged question IDs from one attempt.
     *
     * @param object|null $attempt
     *
     * @return array
     */
    public function extractAttemptFlaggedQuestionIds(?object $attempt): array
    {
        return $this->resolveAttemptStateService()->extractAttemptFlaggedQuestionIds($attempt);
    }

    /**
     * Merge review metadata into an attempt answers payload.
     *
     * @param array $answers
     * @param array $reviewMeta
     *
     * @return array
     */
    public function mergeAttemptReviewMeta(array $answers, array $reviewMeta): array
    {
        return $this->resolveAttemptStateService()->mergeAttemptReviewMeta($answers, $reviewMeta);
    }

    /**
     * Save draft answers and optional section state for an in-progress attempt.
     *
     * @param int $attemptId
     * @param array $answers
     * @param array|null $sectionState
     *
     * @return object|null
     */
    public function saveDraftAttempt(int $attemptId, array $answers, ?array $sectionState = null): ?object
    {
        return $this->resolveAttemptStateService()->saveDraftAttempt($attemptId, $answers, $sectionState);
    }

    /**
     * Pause timer metadata for an attempt.
     *
     * @param int $attemptId
     * @param int $pauseSeconds
     *
     * @return object|null
     */
    public function pauseAttemptTimer(int $attemptId, int $pauseSeconds): ?object
    {
        return $this->resolveAttemptStateService()->pauseAttemptTimer($attemptId, $pauseSeconds);
    }

    /**
     * Extract decoded section timer state from one attempt.
     *
     * @param object|null $attempt
     *
     * @return array|null
     */
    public function extractAttemptSectionState(?object $attempt): ?array
    {
        return $this->resolveAttemptStateService()->extractAttemptSectionState($attempt);
    }

    /**
     * Synchronize section timer state for one attempt.
     *
     * @param int $attemptId
     * @param array $sections
     * @param string|null $attemptStartedAt
     * @param bool $persist
     *
     * @return array
     */
    public function syncAttemptSectionState(int $attemptId, array $sections, ?string $attemptStartedAt = null, bool $persist = true): array
    {
        return $this->resolveAttemptStateService()->syncAttemptSectionState($attemptId, $sections, $attemptStartedAt, $persist);
    }

    /**
     * Advance attempt section state to the next section.
     *
     * @param int $attemptId
     * @param array $sections
     * @param string|null $expectedSectionCode
     * @param string|null $attemptStartedAt
     *
     * @return array
     */
    public function advanceAttemptSectionState(
        int $attemptId,
        array $sections,
        ?string $expectedSectionCode = null,
        ?string $attemptStartedAt = null
    ): array {
        return $this->resolveAttemptStateService()->advanceAttemptSectionState(
            $attemptId,
            $sections,
            $expectedSectionCode,
            $attemptStartedAt
        );
    }

    /**
     * Jump attempt section state to a target section.
     *
     * @param int $attemptId
     * @param array $sections
     * @param string $targetSectionCode
     * @param string|null $expectedSectionCode
     * @param string|null $attemptStartedAt
     *
     * @return array
     */
    public function jumpAttemptSectionState(
        int $attemptId,
        array $sections,
        string $targetSectionCode,
        ?string $expectedSectionCode = null,
        ?string $attemptStartedAt = null
    ): array {
        return $this->resolveAttemptStateService()->jumpAttemptSectionState(
            $attemptId,
            $sections,
            $targetSectionCode,
            $expectedSectionCode,
            $attemptStartedAt
        );
    }

    /**
     * Pause current section timer for one attempt.
     *
     * @param int $attemptId
     * @param array $sections
     * @param string|null $expectedSectionCode
     * @param int $pauseSeconds
     * @param string|null $attemptStartedAt
     *
     * @return array
     */
    public function pauseAttemptCurrentSectionTimer(
        int $attemptId,
        array $sections,
        ?string $expectedSectionCode,
        int $pauseSeconds,
        ?string $attemptStartedAt = null
    ): array {
        return $this->resolveAttemptStateService()->pauseAttemptCurrentSectionTimer(
            $attemptId,
            $sections,
            $expectedSectionCode,
            $pauseSeconds,
            $attemptStartedAt
        );
    }

    /**
     * Resolve the active section entry from an attempt section state.
     *
     * @param array $sectionState
     *
     * @return array|null
     */
    public function resolveCurrentAttemptSection(array $sectionState): ?array
    {
        return $this->resolveAttemptStateService()->resolveCurrentAttemptSection($sectionState);
    }

    /**
     * Extract scoped question IDs from an attempt section state.
     *
     * @param array $sectionState
     *
     * @return array
     */
    public function extractAttemptScopedQuestionIds(array $sectionState): array
    {
        return $this->resolveAttemptStateService()->extractAttemptScopedQuestionIds($sectionState);
    }

    /**
     * @param int $examId
     *
     * @return array
     */
    public function getAttempts(int $examId): array
    {
        return $this->resolveAttemptExecutionService()->getAttempts($examId);
    }

    /**
     * @param int $examId
     * @param int $leadId
     * @param string $guestAccessToken
     * @param array $device
     *
     * @return int
     */
    public function startGuestAttempt(int $examId, int $leadId, string $guestAccessToken, array $device = []): int
    {
        $existing = DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->where('lead_id', $leadId)
            ->where('participant_type', 'guest')
            ->where('status', 'in_progress')
            ->first();
        $exam = $this->getById($examId);
        $isRandom = ($exam->question_generation_mode ?? 'fixed') === 'random_per_student';

        if ($existing) {
            DB::table('table_center_exam_attempt')
                ->where('id', $existing->id)
                ->update([
                    'guest_access_token' => $guestAccessToken,
                    'updated_at' => now(),
                ]);

            if ($isRandom) {
                $this->randomExamHandler->generateAndSnapshot($existing->id, $examId);
            }

            return $existing->id;
        }

        $attemptId = DB::table('table_center_exam_attempt')->insertGetId($this->withAttemptDevice([
            'exam_id' => $examId,
            'user_id' => null,
            'participant_type' => 'guest',
            'site_code' => $this->examSiteService->resolveRequestSiteCode(),
            'masv' => null,
            'lead_id' => $leadId,
            'guest_access_token' => $guestAccessToken,
            'answers' => json_encode([]),
            'score' => 0,
            'correct_count' => 0,
            'total_questions' => 0,
            'status' => ExamSchema::DEFAULT_ATTEMPT_STATUS,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ], $device));

        if ($isRandom) {
            $this->randomExamHandler->generateAndSnapshot($attemptId, $examId);
        }

        return $attemptId;
    }

    /**
     * @param int $id
     * @param string $guestAccessToken
     *
     * @return object|null
     */
    public function getGuestAttemptById(int $id, string $guestAccessToken): ?object
    {
        return $this->resolveAttemptExecutionService()->getGuestAttemptById($id, $guestAccessToken);
    }

    /**
     * Validate and store submitted answers including uploaded files and data URIs.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return array
     */
    public function prepareSubmittedAnswers(Request $request, int $attemptId): array
    {
        return $this->resolveJlptResultService()->prepareSubmittedAnswers($request, $attemptId);
    }

    /**
     * @param int $attemptId
     * @param array $submittedAnswers
     *
     * @return object|null
     */
    public function submitAttempt(int $attemptId, array $submittedAnswers): object
    {
        return $this->resolveAttemptExecutionService()->submitAttempt($attemptId, $submittedAnswers, fn (int $eId, int $aId) => $this->getQuestionsForAttempt($eId, $aId));
    }

    /**
     * Submit one attempt and score only the selected question ids.
     *
     * @param int $attemptId
     * @param array $submittedAnswers
     * @param array<int> $questionIds
     *
     * @return object
     */
    public function submitAttemptByQuestionIds(int $attemptId, array $submittedAnswers, array $questionIds): object
    {
        return $this->resolveAttemptExecutionService()->submitAttemptByQuestionIds($attemptId, $submittedAnswers, $questionIds, fn (int $eId, int $aId) => $this->getQuestionsForAttempt($eId, $aId));
    }

    /**
     * @param int $examId
     * @param array $submittedAnswers
     *
     * @return array
     */
    public function gradeObjective(int $examId, array $submittedAnswers, ?int $attemptId = null): array
    {
        return $this->resolveAttemptExecutionService()->gradeObjective($examId, $submittedAnswers, $attemptId, fn (int $eId, int $aId) => $this->getQuestionsForAttempt($eId, $aId));
    }

    /**
     * Evaluate one attempt against total-score and sectional pass thresholds.
     *
     * @param int $examId
     * @param array $submittedAnswers
     * @param int|null $attemptId
     * @param object|null $exam
     * @param array|null $manualGrades
     * @param Collection|null $questions
     *
     * @return array
     */
    public function evaluateAttemptResult(
        int $examId,
        array $submittedAnswers,
        ?int $attemptId = null,
        ?object $exam = null,
        ?array $manualGrades = null,
        ?Collection $questions = null
    ): array {
        return $this->resolveAttemptExecutionService()->evaluateAttemptResult($examId, $submittedAnswers, $attemptId, $exam, $manualGrades, $questions, fn (int $eId, int $aId) => $this->getQuestionsForAttempt($eId, $aId));
    }

    /**
     * Build exam result presentation payload including JLPT/JFT breakdowns.
     *
     * @param object $exam
     * @param object $result
     * @param Collection $questions
     * @param array $submittedAnswers
     * @param int|null $attemptId
     *
     * @return array
     */
    public function buildResultPresentationData(
        object $exam,
        object $result,
        Collection $questions,
        array $submittedAnswers,
        ?int $attemptId = null
    ): array {
        return $this->resolveJlptResultService()->buildResultPresentationData(
            $exam,
            $result,
            $questions,
            $submittedAnswers,
            $attemptId,
            $this->getSections((int)$exam->id)
        );
    }

    /**
     * Build JLPT skill summary from mondai rows.
     *
     * @param Collection|array $mondaiRows
     *
     * @return array
     */
    private function buildJlptSkillSummary(Collection|array $mondaiRows): array
    {
        return $this->resolveJlptResultService()->buildJlptSkillSummary($mondaiRows);
    }

    /**
     * Resolve JLPT skill group key for a section/mondai row.
     *
     * @param string $sectionCode
     * @param string $mondaiLabel
     * @param int $mondaiSortOrder
     * @param string $levelCode
     * @param string $sectionSkillCode
     * @param string $sectionName
     *
     * @return string
     */
    private function resolveJlptSkillKey(
        string $sectionCode,
        string $mondaiLabel,
        int $mondaiSortOrder,
        string $levelCode,
        string $sectionSkillCode = '',
        string $sectionName = ''
    ): string {
        return $this->resolveJlptResultService()->resolveJlptSkillKey(
            $sectionCode,
            $mondaiLabel,
            $mondaiSortOrder,
            $levelCode,
            $sectionSkillCode,
            $sectionName
        );
    }

    /**
     * Add device details to a new attempt row when the schema supports them.
     *
     * @param array $attempt
     * @param array $device
     *
     * @return array
     */
    private function withAttemptDevice(array $attempt, array $device): array
    {
        if ([] === $device) {
            return $attempt;
        }

        $this->hasAttemptDeviceColumnsCache ??= $this->resolveSchemaAndSectionService()->hasColumnWithCacheAndFallback(
            CenterDeviceConstants::ATTEMPT_TABLE,
            CenterDeviceConstants::USER_AGENT
        );

        if (!$this->hasAttemptDeviceColumnsCache) {
            return $attempt;
        }

        return array_merge($attempt, array_intersect_key($device, array_flip([
            CenterDeviceConstants::DEVICE_TYPE,
            CenterDeviceConstants::OS_NAME,
            CenterDeviceConstants::BROWSER_NAME,
            CenterDeviceConstants::USER_AGENT,
        ])));
    }

    /**
     * Get aggregated exam results summary.
     *
     * @param int $examId
     *
     * @return array
     */
    public function getResultsSummary(int $examId): array
    {
        return $this->resolveSessionAndExportService()->getResultsSummary($this->getById($examId), $this->getAttempts($examId));
    }

    /**
     * Get exam sessions for an exam.
     *
     * @param int $examId
     *
     * @return array
     */
    public function getSessions(int $examId): array
    {
        return $this->resolveSessionAndExportService()->getSessions($examId);
    }

    /**
     * Create a new exam session and notify relevant users.
     *
     * @param int $examId
     * @param array $data
     *
     * @return int
     */
    public function createSession(int $examId, array $data): int
    {
        return $this->resolveSessionAndExportService()->createSession($examId, $data);
    }

    /**
     * Delete an exam session.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function deleteSession(int $sessionId): bool
    {
        return $this->resolveSessionAndExportService()->deleteSession($sessionId);
    }

    /**
     * Get students registered for an exam session.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function getSessionStudents(int $sessionId): array
    {
        return $this->resolveSessionAndExportService()->getSessionStudents($sessionId);
    }

    /**
     * Register a student in an exam session.
     *
     * @param int $sessionId
     * @param string $masv
     *
     * @return bool
     */
    public function registerStudentSession(int $sessionId, string $masv): bool
    {
        return $this->resolveSessionAndExportService()->registerStudentSession($sessionId, $masv);
    }

    /**
     * Sync registered students for an exam session.
     *
     * @param int $sessionId
     * @param array $masvs
     *
     * @return void
     */
    public function syncSessionStudents(int $sessionId, array $masvs): void
    {
        $this->resolveSessionAndExportService()->syncSessionStudents($sessionId, $masvs);
    }

    /**
     * Process import by category requests and handle business logic validations.
     *
     * @param int $examId
     * @param int $categoryId
     * @param array $params
     * @param string|null $targetSectionCode
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function processImportByCategory(int $examId, int $categoryId, array $params, ?string $targetSectionCode, ?int $targetMondaiId = null): int
    {
        return $this->resolveBankImportAndRandomService()->processImportByCategory($examId, $categoryId, $params, $targetSectionCode, $targetMondaiId);
    }

    /**
     * Import câu hỏi từ ngân hàng theo danh mục và số lượng từng mức độ khó.
     *
     * @param int $examId
     * @param int $categoryId
     * @param int $easyCount
     * @param int $mediumCount
     * @param int $hardCount
     * @param int $totalCount Dùng cho chế độ auto
     * @param string $mode 'auto' | 'manual'
     *
     * @return int
     */
    public function importByCategory(
        int $examId,
        int $categoryId,
        int $easyCount = 0,
        int $mediumCount = 0,
        int $hardCount = 0,
        int $totalCount = 0,
        string $mode = 'manual',
        ?string $preferredSectionCode = null,
        ?int $targetMondaiId = null
    ): int {
        return $this->resolveBankImportAndRandomService()->importByCategory($examId, $categoryId, $easyCount, $mediumCount, $hardCount, $totalCount, $mode, $preferredSectionCode, $targetMondaiId);
    }

    /**
     * @param int $examId
     * @param int $count
     * @param int|null $monhocId
     * @param string|null $doKho
     * @param int|null $categoryId
     * @param string|null $chuong
     *
     * @return int
     */
    public function generateRandomExam(int $examId, int $count, ?int $monhocId = null, ?string $doKho = null, ?int $categoryId = null, ?string $chuong = null, ?string $preferredSectionCode = null, ?int $targetMondaiId = null): int
    {
        return $this->resolveBankImportAndRandomService()->generateRandomExam($examId, $count, $monhocId, $doKho, $categoryId, $chuong, $preferredSectionCode, $targetMondaiId);
    }

    /**
     * @return array
     */
    public function getQuestionBankStats(): array
    {
        return $this->resolveBankImportAndRandomService()->getQuestionBankStats();
    }

    /**
     * Save category-based random source rules for one exam section.
     *
     * @param int $examId
     * @param string $sectionCode
     * @param int $categoryId
     * @param array $ruleOverrides
     * @param int|null $targetMondaiId
     *
     * @return void
     */
    public function configureRandomSectionCategorySource(int $examId, string $sectionCode, int $categoryId, array $ruleOverrides = [], ?int $targetMondaiId = null): void
    {
        $this->resolveBankImportAndRandomService()->configureRandomSectionCategorySource($examId, $sectionCode, $categoryId, $ruleOverrides, $targetMondaiId);
    }

    /**
     * Save group-based random source rules for one exam section.
     *
     * @param int $examId
     * @param string $sectionCode
     * @param int $groupId
     * @param array $ruleOverrides
     * @param int|null $targetMondaiId
     *
     * @return void
     */
    public function configureRandomSectionGroupSource(int $examId, string $sectionCode, int $groupId, array $ruleOverrides = [], ?int $targetMondaiId = null): void
    {
        $this->resolveBankImportAndRandomService()->configureRandomSectionGroupSource($examId, $sectionCode, $groupId, $ruleOverrides, $targetMondaiId);
    }

    /**
     * Build CSV export rows for an exam.
     *
     * @param int $examId
     *
     * @return array
     */
    public function exportResultsCsv(int $examId): array
    {
        return $this->resolveSessionAndExportService()->exportResultsCsv($this->getAttempts($examId));
    }

    /**
     * @param int $attemptId
     * @return array|null
     */
    public function getAttemptReview(int $attemptId): ?array
    {
        return $this->resolveAttemptExecutionService()->getAttemptReview($attemptId, fn (int $eId, int $aId) => $this->getQuestionsForAttempt($eId, $aId));
    }

    /**
     * Sync difficulty ratio into section selection rules.
     *
     * @param int $examId
     * @param array $difficultyRatio
     *
     * @return void
     */
    private function syncSectionDifficultyRatio(int $examId, array $difficultyRatio): void
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            return;
        }

        $normalizedRatio = [
            'de' => max(0, (int)($difficultyRatio['de'] ?? 0)),
            'trung_binh' => max(0, (int)($difficultyRatio['trung_binh'] ?? 0)),
            'kho' => max(0, (int)($difficultyRatio['kho'] ?? 0)),
        ];

        DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->where('question_bucket', 'objective')
            ->orderBy('id')
            ->get(['id', 'selection_rules_json'])
            ->each(function (object $section) use ($normalizedRatio) {
                $selectionRules = json_decode((string)($section->selection_rules_json ?? '{}'), true);

                if (!is_array($selectionRules)) {
                    $selectionRules = [];
                }

                $selectionRules['difficulty_ratio'] = $normalizedRatio;

                DB::table('table_center_exam_section')
                    ->where('id', $section->id)
                    ->update([
                        'selection_rules_json' => json_encode($selectionRules, JSON_UNESCAPED_UNICODE),
                    ]);
            });

        $this->resolveSchemaAndSectionService()->clearSectionsCache($examId);
    }

    /**
     * @param Collection $questions
     *
     * @return int[]
     */
    private function collectNestedStructuralChildIds(Collection $questions): array
    {
        if (!$this->resolveSchemaAndSectionService()->hasQuestionParentColumn()) {
            return [];
        }

        $structuralParentIds = array_flip($this->resolveSchemaAndSectionService()->collectNestedStructuralParentIds($questions));

        return $questions
            ->filter(fn ($question) => !empty($question->parent_id) && isset($structuralParentIds[(int)$question->parent_id]))
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->values()
            ->all();
    }

    /**
     * @param int $examId
     *
     * @return int[]
     */
    private function getNestedStructuralParentIdsForExam(int $examId): array
    {
        if (!$this->resolveSchemaAndSectionService()->hasQuestionParentColumn()) {
            return [];
        }

        $questions = DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->select('id', 'type', 'parent_id')
            ->get();

        return $this->resolveSchemaAndSectionService()->collectNestedStructuralParentIds($questions);
    }

    /**
     * @param int $examId
     * @param array $overrideConfig
     *
     * @return array
     */
    public function inspectQuestionStructure(int $examId, array $overrideConfig = []): array
    {
        return $this->resolveStructureAndScoringService()->inspectQuestionStructure($examId, $overrideConfig);
    }

    /**
     * @param int $examId
     * @param string $questionType
     * @param string|null $preferredSectionCode
     * @param int|null $ignoreQuestionId
     *
     * @return array{ok: bool, code: string, message: ?string, resolved_section_code: ?string}
     */
    public function validateQuestionPlacement(int $examId, string $questionType, ?string $preferredSectionCode = null, ?int $ignoreQuestionId = null): array
    {
        return $this->resolveStructureAndScoringService()->validateQuestionPlacement($examId, $questionType, $preferredSectionCode, $ignoreQuestionId);
    }

    /**
     * Get target section selection error message.
     *
     * @param int $examId
     * @param string|null $sectionCode
     *
     * @return string|null
     */
    public function getTargetSectionSelectionError(int $examId, ?string $sectionCode): ?string
    {
        return $this->resolveStructureAndScoringService()->getTargetSectionSelectionError($examId, $sectionCode);
    }

    /**
     * Get question section selection error message.
     *
     * @param int $examId
     * @param string|null $sectionCode
     * @param int|null $parentId
     *
     * @return string|null
     */
    public function getQuestionSectionSelectionError(int $examId, ?string $sectionCode, ?int $parentId = null): ?string
    {
        return $this->resolveStructureAndScoringService()->getQuestionSectionSelectionError($examId, $sectionCode, $parentId);
    }

    /**
     * Get question placement error message.
     *
     * @param int $examId
     * @param string $questionType
     * @param string|null $sectionCode
     * @param int|null $parentId
     * @param int|null $ignoreQuestionId
     *
     * @return string|null
     */
    public function getQuestionPlacementError(
        int $examId,
        string $questionType,
        ?string $sectionCode,
        ?int $parentId = null,
        ?int $ignoreQuestionId = null
    ): ?string {
        return $this->resolveStructureAndScoringService()->getQuestionPlacementError($examId, $questionType, $sectionCode, $parentId, $ignoreQuestionId);
    }

    /**
     * Get question structure blocking message.
     *
     * @param int $examId
     * @param array $overrideConfig
     *
     * @return string|null
     */
    public function getQuestionStructureBlockingMessage(int $examId, array $overrideConfig = []): ?string
    {
        return $this->resolveStructureAndScoringService()->getQuestionStructureBlockingMessage($examId, $overrideConfig);
    }

    /**
     * @param array $data
     * @param array $sections
     *

     * @return array
     */
    public function prepareExamPayload(array $data, array $sections): array
    {
        return $this->resolveStructureAndScoringService()->prepareExamPayload($data, $sections);
    }

    /**
     * @param array $sections
     * @param string $examMode
     * @param string|null $languageCode
     *

     * @return array
     */
    public function alignSectionsWithExamMeta(array $sections, string $examMode, ?string $languageCode): array
    {
        return $this->resolveStructureAndScoringService()->alignSectionsWithExamMeta($sections, $examMode, $languageCode);
    }

    /**
     * @param string $examMode
     * @param string|null $languageCode
     *

     * @return string|null
     */
    public function resolveDefaultFrameworkCode(string $examMode, ?string $languageCode): ?string
    {
        return $this->resolveStructureAndScoringService()->resolveDefaultFrameworkCode($examMode, $languageCode);
    }

    /**
     * @param string|null $rawJson
     *

     * @return array
     */
    public function parseSectionsInput(?string $rawJson): array
    {
        return $this->resolveStructureAndScoringService()->parseSectionsInput($rawJson);
    }

    public function normalizeSection(mixed $section, int $index): ?array
    {
        return $this->resolveStructureAndScoringService()->normalizeSection($section, $index);
    }

    /**
     * Normalize question type filter rules to unique uppercase codes.
     *
     * @param mixed $rawTypes
     *
     * @return array
     */
    public function normalizeQuestionTypeRules(mixed $rawTypes): array
    {
        return $this->resolveSectionRulesService()->normalizeQuestionTypeRules($rawTypes);
    }

    /**
     * Ensure section codes are unique within an exam definition.
     *
     * @param array $sections
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateSectionCodeUniqueness(array $sections): void
    {
        $this->resolveSectionRulesService()->validateSectionCodeUniqueness($sections);
    }

    /**
     * Validate that section question types match the objective or manual grading bucket.
     *
     * @param string $sectionName
     * @param string $questionBucket
     * @param array $questionTypes
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateSectionQuestionTypes(string $sectionName, string $questionBucket, array $questionTypes): void
    {
        $this->resolveSectionRulesService()->validateSectionQuestionTypes($sectionName, $questionBucket, $questionTypes);
    }

    /**
     * Validate compatibility between exam mode, language, framework, and level.
     *
     * @param string $examMode
     * @param string|null $languageCode
     * @param string|null $frameworkCode
     * @param string|null $levelCode
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateExamModeCompatibility(string $examMode, ?string $languageCode, ?string $frameworkCode, ?string $levelCode): void
    {
        $this->resolveSectionRulesService()->validateExamModeCompatibility($examMode, $languageCode, $frameworkCode, $levelCode);
    }

    /**
     * Summarize counts, scores, and duration across exam sections.
     *
     * @param array $sections
     *
     * @return array
     */
    public function summarizeSections(array $sections): array
    {
        return $this->resolveSectionRulesService()->summarizeSections($sections);
    }

    /**
     * Get objective question type codes.
     *
     * @return array
     */
    public function getObjectiveQuestionTypeCodes(): array
    {
        return $this->resolveSectionRulesService()->getObjectiveQuestionTypeCodes();
    }

    /**
     * Get manual grading question type codes.
     *
     * @return array
     */
    public function getManualQuestionTypeCodes(): array
    {
        return $this->resolveSectionRulesService()->getManualQuestionTypeCodes();
    }

    /**
     * Validate a complete set of sections against the selected exam mode and language framework.
     *
     * @param array $sections
     * @param string $examMode
     * @param string|null $languageCode
     * @param string|null $frameworkCode
     * @param string|null $levelCode
     * @param string|null $structureMode
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function validateSectionSetForExamMode(
        array $sections,
        string $examMode,
        ?string $languageCode = null,
        ?string $frameworkCode = null,
        ?string $levelCode = null,
        ?string $structureMode = null
    ): void {
        $this->resolveSectionRulesService()->validateSectionSetForExamMode(
            $sections,
            $examMode,
            $languageCode,
            $frameworkCode,
            $levelCode,
            $structureMode
        );
    }

    /**
     * Resolve exam section rules service lazily for backward-compatible construction.
     *
     * @return CenterExamSectionRulesService
     */
    private function resolveSectionRulesService(): CenterExamSectionRulesService
    {
        return $this->sectionRulesService ?? new CenterExamSectionRulesService($this->resolveLanguageFrameworkService());
    }

    /**
     * Validate language framework sections.
     *
     * @param array $sections
     * @param string $languageCode
     * @param string $frameworkCode
     * @param string|null $levelCode
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateLanguageFrameworkSections(
        array $sections,
        string $languageCode,
        string $frameworkCode,
        ?string $levelCode = null
    ): void {
        $this->resolveLanguageFrameworkService()->validateLanguageFrameworkSections($sections, $languageCode, $frameworkCode, $levelCode);
    }

    /**
     * Get language framework section rules.
     *
     * @return array<string, array<string, array{label: string, allow_extra_sections: bool, sections: array<string, array{bucket: string, requires_any_types?: array<int, string>}>}>>
     */
    private function getLanguageFrameworkSectionRules(): array
    {
        return $this->resolveLanguageFrameworkService()->getLanguageFrameworkSectionRules();
    }

    /**
     * Get language framework section rule.
     *
     * @param string $languageCode
     * @param string $frameworkCode
     * @param string|null $levelCode
     *
     * @return array|null
     */
    private function getLanguageFrameworkSectionRule(string $languageCode, string $frameworkCode, ?string $levelCode = null): ?array
    {
        return $this->resolveLanguageFrameworkService()->getLanguageFrameworkSectionRule($languageCode, $frameworkCode, $levelCode);
    }

    /**
     * Get supported level codes grouped by language.
     *
     * @return array<string, array<int, string>>
     */
    public function getLanguageLevelCodes(): array
    {
        return $this->resolveLanguageFrameworkService()->getLanguageLevelCodes();
    }

    /**
     * Get supported level codes grouped by language and framework.
     *
     * @return array<string, array<string, array<int, string>>>
     */
    public function getLanguageFrameworkLevelRules(): array
    {
        return $this->resolveLanguageFrameworkService()->getLanguageFrameworkLevelRules();
    }

    /**
     * Resolve the language framework rules service.
     *
     * @return CenterExamLanguageFrameworkService
     */
    private function resolveLanguageFrameworkService(): CenterExamLanguageFrameworkService
    {
        return $this->languageFrameworkService ?? new CenterExamLanguageFrameworkService();
    }

    /**
     * Build initial section payload for the editor.
     *
     * @param Collection $sections
     *
     * @return array
     */
    public function buildInitialEditSections(Collection $sections): array
    {
        return $this->resolveEditorInventoryService()->buildInitialEditSections($sections);
    }

    /**
     * Get recent standalone questions from the question bank.
     *
     * @return Collection
     */
    private function getRecentBankQuestions(): Collection
    {
        return $this->resolveEditorInventoryService()->getRecentBankQuestions();
    }

    /**
     * Get question groups available for import.
     *
     * @return Collection
     */
    private function getQuestionGroupsForImport(): Collection
    {
        return $this->resolveEditorInventoryService()->getQuestionGroupsForImport();
    }

    /**
     * Normalize random section selection rules for editor display.
     *
     * @param mixed $rules
     *
     * @return array
     */
    private function normalizeSelectionRulesForEditor($rules): array
    {
        return $this->resolveEditorInventoryService()->normalizeSelectionRulesForEditor($rules);
    }

    /**
     * Build bank category metadata for the exam editor.
     *
     * @param Collection $categories
     * @param Collection $inventory
     *
     * @return array
     */
    private function buildEditBankCategories(Collection $categories, Collection $inventory): array
    {
        return $this->resolveEditorInventoryService()->buildEditBankCategories($categories, $inventory);
    }

    /**
     * Build question group metadata for the exam editor.
     *
     * @return array
     */
    private function buildEditQuestionGroups(): array
    {
        return $this->resolveEditorInventoryService()->buildEditQuestionGroups();
    }

    /**
     * Build random section availability summaries.
     *
     * @param array $sections
     * @param array $bankCategories
     * @param array $questionGroups
     *
     * @return Collection
     */
    private function buildRandomSectionSummaries(array $sections, array $bankCategories, array $questionGroups): Collection
    {
        return $this->resolveEditorInventoryService()->buildRandomSectionSummaries($sections, $bankCategories, $questionGroups);
    }

    /**
     * Resolve the delegated editor inventory service.
     *
     * @return CenterExamEditorInventoryService
     */
    private function resolveEditorInventoryService(): CenterExamEditorInventoryService
    {
        return $this->editorInventoryService ?? new CenterExamEditorInventoryService($this->examRepository, $this->jftExamService);
    }

    /**
     * Resolve the attempt-state service instance.
     *
     * @return CenterExamAttemptStateService
     */
    private function resolveAttemptStateService(): CenterExamAttemptStateService
    {
        return $this->attemptStateService ?? new CenterExamAttemptStateService(
            $this->resolveExamRepository(),
            $this->jftExamService ?? null
        );
    }

    /**
     * Resolve the JLPT result presentation service instance.
     *
     * @return CenterExamJlptResultService
     */
    private function resolveJlptResultService(): CenterExamJlptResultService
    {
        return $this->jlptResultService ?? new CenterExamJlptResultService(
            $this->resolveExamRepository(),
            $this->resolveOutcomeService(),
            $this->resolveAttemptStateService()
        );
    }

    /**
     * Resolve the session and export service instance.
     *
     * @return CenterExamSessionAndExportService
     */
    private function resolveSessionAndExportService(): CenterExamSessionAndExportService
    {
        return $this->sessionAndExportService ?? new CenterExamSessionAndExportService(
            $this->autoNotificationService ?? null
        );
    }

    /**
     * Resolve the student access service instance.
     *
     * @return CenterExamStudentAccessService
     */
    private function resolveStudentAccessService(): CenterExamStudentAccessService
    {
        return $this->studentAccessService ?? new CenterExamStudentAccessService(
            $this->resolveExamRepository(),
            $this->jftExamService ?? app(JftExamService::class),
            $this->resolveAttemptStateService()
        );
    }

    /**
     * Resolve the schema and section catalog service instance.
     *
     * @return CenterExamSchemaAndSectionService
     */
    private function resolveSchemaAndSectionService(): CenterExamSchemaAndSectionService
    {
        if (isset($this->schemaAndSectionService)) {
            return $this->schemaAndSectionService;
        }

        return $this->fallbackSchemaAndSectionService ??= new CenterExamSchemaAndSectionService(
            $this->resolveJlptResultService(),
            $this->jftExamService ?? app(JftExamService::class)
        );
    }

    /**
     * Resolve the structure and scoring service instance.
     *
     * @return CenterExamStructureAndScoringService
     */
    private function resolveStructureAndScoringService(): CenterExamStructureAndScoringService
    {
        return $this->structureAndScoringService ?? new CenterExamStructureAndScoringService(
            $this->resolveSchemaAndSectionService(),
            $this->resolveSectionRulesService(),
            $this->resolveLanguageFrameworkService(),
            $this->resolveExamRepository(),
            $this->resolveOutcomeService(),
            $this->jftExamService ?? app(JftExamService::class)
        );
    }

    /**
     * Resolve the question authoring service instance.
     *
     * @return CenterExamQuestionAuthoringService
     */
    private function resolveQuestionAuthoringService(): CenterExamQuestionAuthoringService
    {
        return $this->questionAuthoringService ?? new CenterExamQuestionAuthoringService(
            $this->resolveSchemaAndSectionService(),
            $this->resolveStructureAndScoringService(),
            $this->resolveExamRepository(),
            $this->jftExamService ?? app(JftExamService::class)
        );
    }

    /**
     * Resolve the bank import and random exam service instance.
     *
     * @return CenterExamBankImportAndRandomService
     */
    private function resolveBankImportAndRandomService(): CenterExamBankImportAndRandomService
    {
        return $this->bankImportAndRandomService ?? new CenterExamBankImportAndRandomService(
            $this->resolveSchemaAndSectionService(),
            $this->resolveStructureAndScoringService(),
            $this->resolveQuestionAuthoringService(),
            $this->resolveEditorInventoryService(),
            $this->resolveSectionRulesService(),
            $this->resolveExamRepository()
        );
    }

    /**
     * Resolve the attempt execution and grading service instance.
     *
     * @return CenterExamAttemptExecutionService
     */
    private function resolveAttemptExecutionService(): CenterExamAttemptExecutionService
    {
        return $this->attemptExecutionService ?? new CenterExamAttemptExecutionService(
            $this->resolveSchemaAndSectionService(),
            $this->resolveQuestionAuthoringService(),
            $this->resolveAttemptStateService(),
            $this->resolveJlptResultService(),
            $this->resolveStudentAccessService(),
            $this->resolveExamRepository(),
            $this->resolveOutcomeService(),
            $this->studentEventNotificationService ?? app(CenterStudentEventNotificationService::class),
            $this->jftExamService ?? app(JftExamService::class),
            $this->resolveLeadSyncService()
        );
    }

    /**
     * Resolve the exam repository safely even when instantiated without constructor in tests.
     *
     * @return ExamRepository
     */
    private function resolveExamRepository(): ExamRepository
    {
        /* @phpstan-ignore isset.initializedProperty */
        return isset($this->examRepository) ? $this->examRepository : app(ExamRepository::class);
    }

    /**
     * Resolve the outcome service safely even when instantiated without constructor in tests.
     *
     * @return CenterExamOutcomeService
     */
    private function resolveOutcomeService(): CenterExamOutcomeService
    {
        /* @phpstan-ignore isset.initializedProperty */
        return isset($this->outcomeService) ? $this->outcomeService : app(CenterExamOutcomeService::class);
    }

    /**
     * Resolve the lead sync service safely even when instantiated without constructor in tests.
     *
     * @return CenterLeadSyncService
     */
    private function resolveLeadSyncService(): CenterLeadSyncService
    {
        /* @phpstan-ignore isset.initializedProperty */
        return isset($this->leadSyncService) ? $this->leadSyncService : app(CenterLeadSyncService::class);
    }
}
