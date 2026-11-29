<?php

namespace App\Handler\Center\BaiTapVeNha;

use App\Constants\HocVienAssessmentConstants;
use App\Constants\HocVienLearningContentConstants;
use App\Services\Api\HocVienAssetService;
use App\Helpers\CenterHomeworkFileTypeHelper;
use App\Repository\Center\SinhVienHomeWorkRepository;
use App\Services\Api\StudentHomeworkScopeService;
use App\Services\Center\HomeworkFileUrlGuard;
use App\Services\Center\StudentCurriculumService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use HTMLPurifier;
use RuntimeException;
use stdClass;
use Throwable;

class SinhVienHomeWorkHandler
{
    private const PUBLISH_MODE_MANUAL = 'manual_publish';

    private const NESTED_CHILD_TYPES = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];

    public function __construct(
        private readonly SinhVienHomeWorkRepository $repository,
        private readonly StudentCurriculumService $curriculumService,
        private readonly StudentHomeworkScopeService $mobileScope,
        private readonly HocVienAssetService $homeworkAssetService,
        private readonly HomeworkFileUrlGuard $fileUrlGuard = new HomeworkFileUrlGuard()
    ) {
    }

    /**
     * Verify whether a student is authorized to access or submit a given homework item.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $classId
     *
     * @return bool
     */
    public function studentCanAccessHomework(int $homeworkId, string $masv, ?int $classId = null): bool
    {
        if ('__admin_preview__' === $masv) {
            return true;
        }

        if ('' === trim($masv)) {
            return false;
        }

        try {
            $scoped = $this->mobileScope->find($masv, $homeworkId, $classId);

            if (null !== $scoped) {
                return true;
            }
        } catch (InvalidArgumentException) {
            // Multiple matching classes means the student IS enrolled in at least two classes containing this homework.
            return true;
        }

        $enrolledClasses = $this->repository->getEnrolledClasses($masv);

        if ($enrolledClasses->isEmpty()) {
            return false;
        }

        $hw = $this->repository->getHomeworkDetail($homeworkId);

        if (!$hw) {
            return false;
        }

        $enrolledIds = $enrolledClasses->pluck('id')->map(static fn ($v): int => (int)$v)->all();

        if (!empty($hw->center_lhp_id)) {
            $hwClassId = (int)$hw->center_lhp_id;

            return in_array($hwClassId, $enrolledIds, true)
                && (null === $classId || $hwClassId === $classId);
        }

        $classProgramIds = $this->buildClassProgramIds($enrolledClasses);

        if (!empty($hw->program_id)) {
            $programId = (int)$hw->program_id;

            if (null !== $classId) {
                return in_array($programId, $classProgramIds[$classId] ?? [], true);
            }

            return in_array($programId, $this->resolveEnrolledProgramIds($classProgramIds), true);
        }

        $curriculumByClass = $this->curriculumService->getHomeworkIdsByClass($enrolledIds);

        if (null !== $classId) {
            return in_array($homeworkId, array_map('intval', $curriculumByClass[$classId] ?? []), true);
        }

        foreach ($curriculumByClass as $ids) {
            if (in_array($homeworkId, array_map('intval', $ids), true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve a submitted file URL to a trusted disk download target without outbound SSRF.
     *
     * @param string $fileUrl
     * @param int $homeworkId
     *
     * @return array|null
     */
    public function resolveSubmittedFileDownload(string $fileUrl, int $homeworkId): ?array
    {
        $target = $this->fileUrlGuard->resolveTrustedStorageTarget($fileUrl);

        if (null === $target) {
            return null;
        }

        $target['download_name'] = $this->fileUrlGuard->sanitizeDownloadFilename($target['path'], $homeworkId);

        return $target;
    }

    /**
     * @param string $masv
     *
     * @return array
     */
    public function getIndexData(string $masv): array
    {
        $enrolledClasses = $this->repository->getEnrolledClasses($masv);
        $enrolledIds = $enrolledClasses->pluck('id')->values()->toArray();
        $classProgramIds = $this->buildClassProgramIds($enrolledClasses);
        $curriculumHomeworkIdsByClass = $this->curriculumService->getHomeworkIdsByClass($enrolledIds);

        $homework = $this->fetchClassHomework($enrolledIds, $masv);
        $enrolledProgramIds = $this->resolveEnrolledProgramIds($classProgramIds);
        $curriculumHomework = $this->buildCurriculumHomeworkList($enrolledClasses, $curriculumHomeworkIdsByClass, $masv);
        $programHomework = $this->buildProgramHomeworkList($enrolledClasses, $classProgramIds, $masv);
        $homework = $this->mergeHomeworkCollections($homework, $curriculumHomework);
        $homework = $this->mergeHomeworkCollections($homework, $programHomework);

        $vodHomework = $this->fetchVodHomework($enrolledProgramIds, $masv);
        $homework = $homework->map(fn ($item) => $this->hydrateStudentHomeworkState($item))->values();
        $vodHomework = $vodHomework->map(fn ($item) => $this->hydrateStudentHomeworkState($item))->values();

        $today = now()->toDateString();
        $urgentHomework = $this->buildUrgentHomeworkList($homework, $today);
        $grouped = $homework->groupBy(fn ($h) => $h->group_key ?? ('class_' . ($h->center_lhp_id ?? '0')));
        $vodGrouped = $vodHomework->groupBy('ten_monhoc');

        return compact('homework', 'grouped', 'vodHomework', 'vodGrouped', 'urgentHomework', 'today', 'enrolledClasses');
    }

    /**
     * Load mobile homework and class-isolated submission state in batches.
     *
     * @param string $studentCode
     *
     * @return array
     */
    public function getMobileIndexData(string $studentCode): array
    {
        $data = $this->mobileScope->getData($studentCode);
        $submissions = $this->repository->bulkLoadSubmissions(
            $studentCode,
            $data['homework']->pluck('id')->unique()->all(),
            $data['enrolledClasses']->pluck('id')->all()
        )->groupBy(fn (object $item): string => (int)($item->center_lhp_id ?? 0) . ':' . $item->bai_tap_id);
        $data['homework'] = $data['homework']->map(function (object $item) use ($studentCode, $submissions): object {
            $classId = (int)$item->center_lhp_id_fk;
            $context = $submissions->get($classId . ':' . $item->id, collect());
            $this->attachStudentSubmissionStateForClass($item, $studentCode, $classId, $context);

            return $this->hydrateStudentHomeworkState($item);
        });

        return $data;
    }

    /**
     * Find a single permitted mobile homework context.
     *
     * @param string $studentCode
     * @param int $homeworkId
     * @param int|null $classId
     *
     * @throws InvalidArgumentException
     *
     * @return object|null
     */
    public function findMobileHomework(string $studentCode, int $homeworkId, ?int $classId): ?object
    {
        return $this->mobileScope->find($studentCode, $homeworkId, $classId);
    }

    /**
     * Select homework from the student's available class contexts.
     *
     * @param Collection $homework
     * @param int $homeworkId
     * @param int|null $classId
     *
     * @throws InvalidArgumentException
     *
     * @return object|null
     */
    public function selectAvailableHomework(Collection $homework, int $homeworkId, ?int $classId = null): ?object
    {
        $matches = $homework->filter(fn (object $item): bool => (int)$item->id === $homeworkId);

        if (null !== $classId) {
            return $matches->first(fn (object $item): bool => (int)($item->center_lhp_id_fk ?? $item->center_lhp_id ?? 0) === $classId);
        }

        if ($matches->pluck('center_lhp_id_fk')->filter()->unique()->count() > 1) {
            throw new InvalidArgumentException('Vui lòng chọn lớp trước khi xem hoặc nộp bài tập.');
        }

        return $matches->first();
    }

    /**
     * @param int $id
     * @param string $masv
     * @param int|null $centerLhpId
     * @param bool $isRetake
     * @param object|null $mobileContext
     *
     * @return array|null
     */
    public function getDetail(int $id, string $masv, ?int $centerLhpId = null, bool $isRetake = false, ?object $mobileContext = null): ?array
    {
        $hw = $this->repository->getHomeworkDetail($id);

        if (!$hw) {
            return null;
        }

        if (null !== $mobileContext) {
            $hw->ten_lop = $mobileContext->ten_lop;
            $hw->ten_chuong_trinh = $mobileContext->ten_chuong_trinh;
            $hw->is_jlpt_context = $mobileContext->is_jlpt_context;
        }

        if (
            null === $mobileContext
            && empty($hw->center_lhp_id)
            && empty($hw->program_id)
            && (empty($hw->ten_lop) || str_starts_with((string)$hw->ten_lop, 'Chương trình: '))
        ) {
            $linkedClass = $this->resolveCurriculumLinkedClass($id, $masv);

            if ($linkedClass) {
                $hw->ten_lop = $linkedClass->ten_lop;
                $hw->ten_chuong_trinh = $linkedClass->ten_chuong_trinh;
            }
        }

        $attemptState = $this->getSubmissionAttemptState($id, $masv, $hw, $centerLhpId);
        $submission = $attemptState['latest_submission'];
        $resultSubmission = $attemptState['result_submission'];
        $canViewResult = $attemptState['can_view_result'];
        $isSubmissionReadOnly = !$attemptState['can_submit'];
        $isSubmissionLocked = $attemptState['is_result_locked'];

        if ($isRetake && $attemptState['can_retake']) {
            $isSubmissionReadOnly = false;
            $isSubmissionLocked = false;
            $canViewResult = false;
            $submission = null;
        } elseif ($canViewResult && $submission) {
            $isSubmissionLocked = true;
            $isSubmissionReadOnly = !$attemptState['can_submit'];
        }

        $questions = $this->loadHomeworkQuestions($id);

        $files = $this->repository->getHomeworkFiles($id);
        $assignmentFiles = $this->buildAssignmentFiles($hw, $files, $id, $centerLhpId, '__admin_preview__' !== $masv);
        $assignmentItems = 'quiz' !== ($hw->loai_bai_tap ?? 'file') ? $this->buildAssignmentItems($id) : [];

        $maxFileSize = $hw->max_file_size ? ($hw->max_file_size * 1024) : config('center.upload_max_size', 10240); // KB
        $allowedTypes = CenterHomeworkFileTypeHelper::toCsv(
            $hw->allowed_file_types,
            config('center.allowed_upload_mimes', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar')
        ) ?? '';
        $allowedTypesArray = CenterHomeworkFileTypeHelper::toArray($allowedTypes);
        $allowedFileAccept = CenterHomeworkFileTypeHelper::toAccept($allowedTypesArray);
        $submittedFiles = $this->buildSubmittedFiles($submission, $questions, $id, $centerLhpId);

        return compact(
            'hw',
            'submission',
            'resultSubmission',
            'attemptState',
            'questions',
            'files',
            'assignmentFiles',
            'assignmentItems',
            'maxFileSize',
            'allowedTypes',
            'allowedTypesArray',
            'allowedFileAccept',
            'isSubmissionLocked',
            'isSubmissionReadOnly',
            'canViewResult',
            'submittedFiles'
        );
    }

    /**
     * Resolve and validate the class context for a homework request.
     *
     * @param object $homework
     * @param int|null $classId
     * @param Collection $enrolledClasses
     *
     * @throws InvalidArgumentException|ModelNotFoundException
     *
     * @return int|null
     */
    public function resolveHomeworkClassContext(object $homework, ?int $classId, Collection $enrolledClasses): ?int
    {
        if (null !== $classId && $classId < 1) {
            throw new InvalidArgumentException('Mã lớp học không hợp lệ.');
        }

        $homeworkClassId = (int)($homework->center_lhp_id_fk ?? $homework->center_lhp_id ?? 0);

        if ($homeworkClassId > 0) {
            if (null !== $classId && $classId !== $homeworkClassId) {
                throw new ModelNotFoundException('Bài tập không thuộc lớp đã chọn.');
            }

            if (!$enrolledClasses->contains(fn ($class) => (int)$class->id === $homeworkClassId)) {
                throw new ModelNotFoundException('Bạn không thuộc lớp của bài tập.');
            }

            return $homeworkClassId;
        }

        $classProgramIds = $this->buildClassProgramIds($enrolledClasses);
        $programId = (int)($homework->program_id ?? 0);

        if (null !== $classId) {
            $class = $enrolledClasses->firstWhere('id', $classId);

            if (!$class) {
                throw new ModelNotFoundException('Bạn không thuộc lớp đã chọn.');
            }

            if ($programId > 0 && !in_array($programId, $classProgramIds[$classId] ?? [], true)) {
                throw new ModelNotFoundException('Bài tập không thuộc lớp đã chọn.');
            }

            return $classId;
        }

        if ($programId <= 0) {
            return null;
        }

        $matchingClassIds = $enrolledClasses
            ->filter(fn ($class) => in_array($programId, $classProgramIds[(int)$class->id] ?? [], true))
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->values();

        if ($matchingClassIds->count() > 1) {
            throw new InvalidArgumentException('Vui lòng chọn lớp trước khi xem hoặc nộp bài tập.');
        }

        return $matchingClassIds->first();
    }

    /**
     * Submit or update a homework attempt.
     *
     * @param Request $request
     * @param int $id
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @throws RuntimeException|ValidationException
     *
     * @return int
     */
    public function submit(Request $request, int $id, string $masv, ?int $centerLhpId = null): int
    {
        $disk = null;
        $filePath = null;
        $homework = $this->findHomework($id);

        if (!$homework) {
            throw new RuntimeException('Không tìm thấy bài tập.');
        }

        if (null === $centerLhpId && !empty($homework->center_lhp_id)) {
            $centerLhpId = (int)$homework->center_lhp_id;
        }

        $this->validateSubmissionFiles($request, $homework);

        $idempotencyKey = trim((string)$request->input('idempotency_key', ''));

        if ('' !== $idempotencyKey) {
            $idempotentSubmission = $this->repository->findSubmissionByIdempotencyKey($id, $masv, $idempotencyKey, $centerLhpId);

            if ($idempotentSubmission) {
                $this->storeMobileSubmissionAttachments($request, $id, $masv, (int)$idempotentSubmission->id);

                return (int)$idempotentSubmission->id;
            }
        }

        if ($request->hasFile('file_dinh_kem')) {
            $disk = $this->getStorageDisk();
            $file = $request->file('file_dinh_kem');
            $safeName = $this->fileUrlGuard->buildSafeUploadFilename($file->getClientOriginalName(), 'hw_' . $id);
            $path = $file->storeAs('center/homework/' . $id . '/' . $masv, $safeName, $this->resolveStorageDiskName());
            $filePath = $disk->url($path);
        }

        $attemptState = $this->getSubmissionAttemptState($id, $masv, $homework, $centerLhpId);
        $existing = $attemptState['latest_submission'];

        $quizAnswers = $request->input('quiz_answers') ?? [];

        if ($request->hasFile('quiz_answers') && is_array($request->file('quiz_answers'))) {
            $disk ??= $this->getStorageDisk();
            $diskName = $this->resolveStorageDiskName();

            foreach ($request->file('quiz_answers') as $qid => $file) {
                if ($file instanceof UploadedFile) {
                    $safeName = $this->fileUrlGuard->buildSafeUploadFilename($file->getClientOriginalName(), 'q_' . $qid);
                    $path = $file->storeAs('center/homework/q/' . $id . '/' . $masv . '_' . $qid, $safeName, $diskName);
                    $quizAnswers[$qid] = $disk->url($path);
                }
            }
        }

        foreach ($quizAnswers as $qid => $content) {
            if (is_string($content) && str_starts_with($content, 'data:audio/')) {
                $parsedAudio = $this->fileUrlGuard->parseAllowedAudioDataUri($content);
                $disk ??= $this->getStorageDisk();
                $filename = 'rec_' . $id . '_' . Str::uuid()->toString() . '.' . $parsedAudio['extension'];
                $savePath = "center/homework/recordings/{$filename}";
                $disk->put($savePath, $parsedAudio['binary']);
                $quizAnswers[$qid] = $disk->url($savePath);
            }
        }

        $data = [
            'noi_dung_bai_lam' => $request->input('noi_dung_bai_lam'),
            'quiz_answers' => !empty($quizAnswers) ? json_encode($quizAnswers, JSON_UNESCAPED_UNICODE) : (isset($existing->quiz_answers) ? $existing->quiz_answers : null),
            'ngay_nop' => now(),
            'submit_status' => 'submitted',
            'submission_type' => 'quiz' === $homework->loai_bai_tap ? 'quiz' : 'file',
            'grading_status' => 'pending',
            'diem' => null,
            'auto_score' => null,
            'manual_score' => null,
            'final_score' => null,
            'auto_grades' => null,
            'manual_grades' => null,
            'is_result_published' => 0,
            'published_scope' => null,
            'result_published_at' => null,
            'published_by' => null,
            'grader_email' => null,
            'ngay_cham' => null,
            'nhan_xet' => null,
            'max_score' => $homework->total_score ?? 0,
            'updated_at' => now(),
        ];

        if ('' !== $idempotencyKey) {
            $data['idempotency_key'] = $idempotencyKey;
        }

        if (null !== $centerLhpId && in_array('center_lhp_id', $this->repository->getSubmissionColumns(), true)) {
            $data['center_lhp_id'] = $centerLhpId;
        }

        if ($filePath) {
            $data['file_dinh_kem'] = $filePath;
        } elseif ($request->boolean('delete_file_dinh_kem')) {
            $data['file_dinh_kem'] = null;
        }

        $createNewAttempt = ($homework->loai_bai_tap ?? 'file') === 'quiz'
            && !empty($existing)
            && !$attemptState['can_edit_latest_attempt'];
        $submissionId = $this->upsertSubmission(
            $id,
            $masv,
            $data,
            $createNewAttempt ? (((int)($existing->attempt_no ?? 1)) + 1) : null,
            $centerLhpId
        );

        if ('quiz' === $homework->loai_bai_tap) {
            $this->syncSubmissionAnswersFromPayload($id, $submissionId, $quizAnswers);
            $this->autoGradeSubmission($submissionId);
        }

        $this->storeMobileSubmissionAttachments($request, $id, $masv, $submissionId);

        return $submissionId;
    }

    /**
     * Save a homework draft without consuming an attempt.
     *
     * @param Request $request
     * @param int $id
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @throws RuntimeException
     *
     * @return int
     */
    public function saveDraft(Request $request, int $id, string $masv, ?int $centerLhpId = null): int
    {
        $homework = $this->findHomework($id);

        if (!$homework) {
            throw new RuntimeException('Không tìm thấy bài tập.');
        }

        $attemptState = $this->getSubmissionAttemptState($id, $masv, $homework, $centerLhpId);

        if (!$attemptState['can_submit']) {
            throw new RuntimeException('Bài tập không còn cho phép lưu nháp.');
        }

        $existing = $attemptState['latest_submission'];
        $quizAnswers = $request->input('quiz_answers');
        $data = [
            'noi_dung_bai_lam' => $request->input('noi_dung_bai_lam'),
            'quiz_answers' => is_array($quizAnswers) ? json_encode($quizAnswers, JSON_UNESCAPED_UNICODE) : null,
            'submit_status' => HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT,
            'grading_status' => HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT,
            'updated_at' => now(),
        ];

        if (null !== $centerLhpId && in_array('center_lhp_id', $this->repository->getSubmissionColumns(), true)) {
            $data['center_lhp_id'] = $centerLhpId;
        }

        $createNewAttempt = ($homework->loai_bai_tap ?? 'file') === 'quiz'
            && !empty($existing)
            && !$attemptState['can_edit_latest_attempt'];

        return $this->upsertSubmission(
            $id,
            $masv,
            $data,
            $createNewAttempt ? (((int)($existing->attempt_no ?? 1)) + 1) : null,
            $centerLhpId
        );
    }

    /**
     * Get submission attempt state.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param object|null $homework
     * @param int|null $centerLhpId
     * @param Collection|null $submissions
     *
     * @return array
     */
    public function getSubmissionAttemptState(int $homeworkId, string $masv, ?object $homework = null, ?int $centerLhpId = null, ?Collection $submissions = null): array
    {
        $homework ??= $this->findHomework($homeworkId);
        $isJlpt = $homework ? $this->isJlptHomework($homework) : false;
        $latestSubmission = $this->findSubmission($homeworkId, $masv, $centerLhpId, $submissions);
        $resultSubmission = $this->findBestPublishedSubmission($homeworkId, $masv, $centerLhpId, $submissions);

        if ($latestSubmission
            && null === $resultSubmission
            && $this->isResultVisibleToStudent($latestSubmission)
            && null !== ($latestSubmission->final_score ?? $latestSubmission->diem ?? $latestSubmission->auto_score ?? null)) {
            $resultSubmission = $latestSubmission;
        }

        $attemptCount = $this->countAttempts($homeworkId, $masv, $centerLhpId, $submissions);
        $maxAttempts = max(1, (int)($homework->max_attempts ?? 1));
        $bestScore = $resultSubmission ? (float)($resultSubmission->final_score ?? $resultSubmission->diem ?? $resultSubmission->auto_score ?? 0) : null;
        $passScore = $homework ? $this->resolveHomeworkPassScore($homework) : 0.0;
        $deadlinePassed = !empty($homework->han_nop) && Carbon::parse($homework->han_nop)->isPast();
        $latestFinalized = $latestSubmission && $this->isSubmissionFinalized($latestSubmission);
        $waitingForResult = $latestFinalized && 1 !== (int)($latestSubmission->is_result_published ?? 0);

        if (null !== $bestScore) {
            $waitingForResult = false;
        }

        $isPassed = null !== $bestScore && $bestScore >= $passScore;
        $hasRetakeQuota = $attemptCount < $maxAttempts;
        $isQuizHomework = ($homework->loai_bai_tap ?? 'file') === 'quiz';
        $isDraft = $latestSubmission
            && HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT === ($latestSubmission->submit_status ?? null);
        $canEditLatestAttempt = $latestSubmission
            && !$this->isSubmissionFinalized($latestSubmission);
        $canRetake = $isQuizHomework
            && !$deadlinePassed
            && $attemptCount > 0
            && !$isPassed
            && !$waitingForResult
            && $hasRetakeQuota;
        $canSubmit = !$homework
            ? false
            : (
                !in_array((string)($homework->trang_thai ?? 'published'), ['draft', 'closed'], true)
                && !$deadlinePassed
                && (
                    !$latestSubmission
                    || $canEditLatestAttempt
                    || $canRetake
                )
            );

        $canViewResult = ($resultSubmission && $this->isResultVisibleToStudent($resultSubmission) && (1 === (int)($resultSubmission->is_result_published ?? 0) || null !== ($resultSubmission->final_score ?? $resultSubmission->diem ?? $resultSubmission->auto_score ?? null)))
            || ($latestSubmission && $this->isResultVisibleToStudent($latestSubmission) && null !== ($latestSubmission->final_score ?? $latestSubmission->diem ?? $latestSubmission->auto_score ?? null));

        return [
            'latest_submission' => $latestSubmission,
            'result_submission' => $resultSubmission,
            'attempt_count' => $attemptCount,
            'max_attempts' => $maxAttempts,
            'remaining_attempts' => max(0, $maxAttempts - $attemptCount),
            'pass_score' => $passScore,
            'best_score' => $bestScore,
            'is_passed' => $isPassed,
            'deadline_passed' => $deadlinePassed,
            'waiting_for_result' => $waitingForResult,
            'can_retake' => $canRetake,
            'can_submit' => $canSubmit,
            'can_edit_latest_attempt' => $canEditLatestAttempt,
            'is_draft' => $isDraft,
            'can_view_result' => $canViewResult,
            'is_result_locked' => $canViewResult && null !== $bestScore,
        ];
    }

    /**
     * Check if a homework belongs to a JLPT curriculum.
     *
     * @param object $homework
     *
     * @return bool
     */
    public function isJlptHomework(object $homework): bool
    {
        if (isset($homework->is_jlpt_context)) {
            return (bool)$homework->is_jlpt_context;
        }

        $title = (string)($homework->ten ?? $homework->tieu_de ?? '');

        if (preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $title)) {
            return true;
        }

        $programName = (string)($homework->ten_chuong_trinh ?? $homework->program_name ?? '');

        if (preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $programName)) {
            return true;
        }

        $programId = (int)($homework->program_id ?? 0);

        if ($programId <= 0 && !empty($homework->center_lhp_id)) {
            $programId = (int)(DB::table('table_center_lophocphan')->where('id', $homework->center_lhp_id)->value('program_id') ?? 0);
        }

        if ($programId > 0) {
            $program = DB::table('table_center_program')->where('id', $programId)->select('ten', 'tags')->first();

            if ($program) {
                $text = ($program->ten ?? '') . ' ' . ($program->tags ?? '');

                if (preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $text)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Find a homework assignment record by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findHomeworkById(int $id): ?object
    {
        return DB::table('table_center_bai_tap')->where('id', $id)->first();
    }

    /**
     * Find the latest submission for a student on a homework assignment.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $classId
     *
     * @return object|null
     */
    public function findLatestStudentSubmission(int $homeworkId, string $masv, ?int $classId = null): ?object
    {
        $submissionQuery = DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $homeworkId)
            ->where('masv', $masv);

        if (null !== $classId && Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
            $submissionQuery->where('center_lhp_id', $classId);
        }

        if (Schema::hasColumn('table_center_bai_tap_nop', 'attempt_no')) {
            $submissionQuery->orderByDesc('attempt_no');
        }

        return $submissionQuery->orderByDesc('id')->first();
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    public function isStudentEnrolledInClass(string $masv, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 0)
            ->exists();
    }

    /**
     * Fetch class-scoped homework.
     *
     * @param array $enrolledIds
     * @param string $masv
     *
     * @return Collection
     */
    private function fetchClassHomework(array $enrolledIds, string $masv): Collection
    {
        return $this->repository->getClassHomework($enrolledIds, $masv);
    }

    /**
     * Resolve unique enrolled program ids.
     *
     * @param array $classProgramIds
     *
     * @return array
     */
    private function resolveEnrolledProgramIds(array $classProgramIds): array
    {
        return collect($classProgramIds)
            ->flatten()
            ->filter()
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Build curriculum homework list mapped to enrolled classes.
     *
     * @param Collection $enrolledClasses
     * @param array $curriculumHomeworkIdsByClass
     * @param string $masv
     *
     * @return Collection
     */
    private function buildCurriculumHomeworkList(Collection $enrolledClasses, array $curriculumHomeworkIdsByClass, string $masv): Collection
    {
        $curriculumHomeworkIds = collect($curriculumHomeworkIdsByClass)
            ->flatten()
            ->filter()
            ->unique()
            ->values()
            ->toArray();
        $curriculumHomeworkMap = $this->repository->getCurriculumHomeworkByIds($curriculumHomeworkIds, $masv);
        $allCurriculumHomeworkIds = [];
        $allCenterLhpIds = [];

        foreach ($enrolledClasses as $class) {
            $classId = (int)$class->id;
            $allCenterLhpIds[] = $classId;

            foreach ($curriculumHomeworkIdsByClass[$classId] ?? [] as $homeworkId) {
                $allCurriculumHomeworkIds[] = (int)$homeworkId;
            }
        }

        $bulkSubmissions = $this->repository->bulkLoadSubmissions(
            $masv,
            array_unique($allCurriculumHomeworkIds),
            array_unique($allCenterLhpIds)
        );
        $curriculumHomework = collect();

        foreach ($enrolledClasses as $class) {
            foreach ($curriculumHomeworkIdsByClass[(int)$class->id] ?? [] as $homeworkId) {
                $homeworkItem = $curriculumHomeworkMap->get((int)$homeworkId);

                if (!$homeworkItem) {
                    continue;
                }

                $mappedHomework = clone $homeworkItem;
                $mappedHomework->ten_lop = $class->ten_lop;
                $mappedHomework->center_lhp_id_fk = $class->id;
                $mappedHomework->group_key = 'class_' . $class->id;
                $mappedHomework->khoa_hoc_id = $class->khoa_hoc_id;
                $mappedHomework->ten_khoa_hoc = $class->ten_khoa_hoc;
                $mappedHomework->ten_chuong_trinh = $class->ten_chuong_trinh;
                $mappedHomework->ten_gv = trim((string)($class->ten_gv ?? ''));
                $this->attachStudentSubmissionStateForClass($mappedHomework, $masv, (int)$class->id, $bulkSubmissions);
                $curriculumHomework->push($mappedHomework);
            }
        }

        return $curriculumHomework;
    }

    /**
     * Build program homework list mapped to enrolled classes.
     *
     * @param Collection $enrolledClasses
     * @param array $classProgramIds
     * @param string $masv
     *
     * @return Collection
     */
    private function buildProgramHomeworkList(Collection $enrolledClasses, array $classProgramIds, string $masv): Collection
    {
        $programIds = $this->resolveEnrolledProgramIds($classProgramIds);

        if (empty($programIds)) {
            return collect();
        }

        $programHomeworks = $this->repository->getProgramHomeworkByProgramIds($programIds)->groupBy('program_id');
        $allHomeworkIds = $programHomeworks->flatten()->pluck('id')->map(fn ($id) => (int)$id)->unique()->values()->all();
        $allClassIds = $enrolledClasses->pluck('id')->map(fn ($id) => (int)$id)->unique()->values()->all();

        $bulkSubmissions = $this->repository->bulkLoadSubmissions($masv, $allHomeworkIds, $allClassIds);
        $result = collect();

        foreach ($enrolledClasses as $class) {
            $classId = (int)$class->id;

            foreach ($classProgramIds[$classId] ?? [] as $progId) {
                if (!$programHomeworks->has($progId)) {
                    continue;
                }

                foreach ($programHomeworks->get($progId) as $homeworkItem) {
                    $mapped = clone $homeworkItem;
                    $mapped->ten_lop = $class->ten_lop;
                    $mapped->center_lhp_id_fk = $classId;
                    $mapped->group_key = 'class_' . $classId;
                    $mapped->khoa_hoc_id = $class->khoa_hoc_id;
                    $mapped->ten_khoa_hoc = $class->ten_khoa_hoc;
                    $mapped->ten_chuong_trinh = $class->ten_chuong_trinh ?? $homeworkItem->ten_chuong_trinh;
                    $mapped->ten_gv = trim((string)($class->ten_gv ?? ''));
                    $mapped->tieu_de = $homeworkItem->ten;
                    $mapped->noi_dung = $homeworkItem->mo_ta;
                    $mapped->file_dinh_kem = $homeworkItem->file_path;

                    $this->attachStudentSubmissionStateForClass($mapped, $masv, $classId, $bulkSubmissions);
                    $result->push($mapped);
                }
            }
        }

        return $result;
    }

    /**
     * Merge and sort homework collections.
     *
     * @param Collection $homework
     * @param Collection $curriculumHomework
     *
     * @return Collection
     */
    private function mergeHomeworkCollections(Collection $homework, Collection $curriculumHomework): Collection
    {
        return $homework
            ->merge($curriculumHomework)
            ->unique(fn ($item) => ($item->group_key ?? 'global') . '_' . $item->id)
            ->sortByDesc(fn ($h) => $h->han_nop ?? $h->created_at ?? null)
            ->values();
    }

    /**
     * Fetch VOD homework for enrolled programs.
     *
     * @param array $enrolledProgramIds
     * @param string $masv
     *
     * @return Collection
     */
    private function fetchVodHomework(array $enrolledProgramIds, string $masv): Collection
    {
        $enrolledMonhocIds = $this->repository->getEnrolledMonhocIds($enrolledProgramIds);

        return $this->repository->getVodHomework($enrolledMonhocIds, $masv);
    }

    /**
     * Build urgent homework list due today or tomorrow.
     *
     * @param Collection $homework
     * @param string $today
     *
     * @return Collection
     */
    private function buildUrgentHomeworkList(Collection $homework, string $today): Collection
    {
        $tomorrow = now()->addDay()->toDateString();

        return $homework
            ->filter(function ($h) use ($today, $tomorrow) {
                if (empty($h->han_nop) || (!empty($h->my_sub_id) && empty($h->my_can_retry))) {
                    return false;
                }

                $dueDate = Carbon::parse($h->han_nop)->toDateString();

                return $dueDate >= $today && $dueDate <= $tomorrow;
            })
            ->sortBy('han_nop')
            ->values();
    }

    /**
     * @param string $masv
     *
     * @return Collection
     */
    private function getEnrolledClasses(string $masv): Collection
    {
        return $this->repository->getEnrolledClasses($masv);
    }

    /**
     * @param Collection $classes
     *
     * @return array<int, array<int>>
     */
    private function buildClassProgramIds(Collection $classes): array
    {
        $result = [];

        foreach ($classes as $class) {
            $programIds = collect(json_decode((string)($class->programs_json ?? '[]'), true) ?: [])
                ->pluck('id')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->values()
                ->all();

            if (empty($programIds) && !empty($class->resolved_program_id)) {
                $programIds = [(int)$class->resolved_program_id];
            }

            $result[(int)$class->id] = array_values(array_unique(array_map('intval', $programIds)));
        }

        return $result;
    }

    /**
     * @param int $homeworkId
     * @param string $masv
     *
     * @return object|null
     */
    private function resolveCurriculumLinkedClass(int $homeworkId, string $masv): ?object
    {
        $classes = $this->getEnrolledClasses($masv);
        $curriculumHomeworkIdsByClass = $this->curriculumService->getHomeworkIdsByClass($classes->pluck('id')->all());

        foreach ($classes as $class) {
            if (in_array($homeworkId, $curriculumHomeworkIdsByClass[(int)$class->id] ?? [], true)) {
                return $class;
            }
        }

        return null;
    }

    /**
     * @param int $homeworkId
     *
     * @return object|null
     */
    private function findHomework(int $homeworkId): ?object
    {
        return $this->repository->findHomework($homeworkId);
    }

    /**
     * Find latest submission.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $centerLhpId
     * @param Collection|null $submissions
     *
     * @return object|null
     */
    private function findSubmission(int $homeworkId, string $masv, ?int $centerLhpId = null, ?Collection $submissions = null): ?object
    {
        if (null !== $submissions) {
            $filtered = $this->filterSubmissionsByContext($submissions, $homeworkId, $centerLhpId);

            if ($this->repository->hasAttemptNoColumn()) {
                return $filtered->sortByDesc(function ($item) {
                    return sprintf('%010d-%010d', $item->attempt_no ?? 0, $item->id);
                })->first();
            }

            return $filtered->sortByDesc('id')->first();
        }

        return $this->repository->findLatestSubmission($homeworkId, $masv, $centerLhpId);
    }

    /**
     * Find best published submission.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $centerLhpId
     * @param Collection|null $submissions
     *
     * @return object|null
     */
    private function findBestPublishedSubmission(int $homeworkId, string $masv, ?int $centerLhpId = null, ?Collection $submissions = null): ?object
    {
        if (null !== $submissions) {
            $filtered = $this->filterSubmissionsByContext($submissions, $homeworkId, $centerLhpId, true);

            return $filtered->sort(function ($a, $b) {
                $scoreA = (float)($a->final_score ?? $a->diem ?? 0);
                $scoreB = (float)($b->final_score ?? $b->diem ?? 0);
                $scoreDiff = $scoreB <=> $scoreA;

                if (0 !== $scoreDiff) {
                    return $scoreDiff;
                }

                if ($this->repository->hasAttemptNoColumn()) {
                    $attemptDiff = ((int)($b->attempt_no ?? 0)) <=> ((int)($a->attempt_no ?? 0));

                    if (0 !== $attemptDiff) {
                        return $attemptDiff;
                    }
                }

                return ((int)($b->id ?? 0)) <=> ((int)($a->id ?? 0));
            })->first();
        }

        return $this->repository->findBestPublishedSubmission($homeworkId, $masv, $centerLhpId);
    }

    /**
     * Count total attempts.
     *
     * @param int $homeworkId
     * @param string $masv
     * @param int|null $centerLhpId
     * @param Collection|null $submissions
     *
     * @return int
     */
    private function countAttempts(int $homeworkId, string $masv, ?int $centerLhpId = null, ?Collection $submissions = null): int
    {
        if (null !== $submissions) {
            return $this->filterSubmissionsByContext($submissions, $homeworkId, $centerLhpId)
                ->reject(
                    fn ($submission) => HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT
                        === ($submission->submit_status ?? null)
                )
                ->count();
        }

        return $this->repository->countSubmissionAttempts($homeworkId, $masv, $centerLhpId);
    }

    /**
     * @param Collection $submissions
     * @param int $homeworkId
     * @param int|null $centerLhpId
     * @param bool $publishedOnly
     *
     * @return Collection
     */
    private function filterSubmissionsByContext(Collection $submissions, int $homeworkId, ?int $centerLhpId = null, bool $publishedOnly = false): Collection
    {
        return $submissions->filter(function ($sub) use ($homeworkId, $centerLhpId, $publishedOnly) {
            if ((int)$sub->bai_tap_id !== $homeworkId) {
                return false;
            }

            if (null !== $centerLhpId && isset($sub->center_lhp_id) && (int)$sub->center_lhp_id !== $centerLhpId) {
                return false;
            }

            if ($publishedOnly && 1 !== (int)($sub->is_result_published ?? 0)) {
                return false;
            }

            return true;
        });
    }

    /**
     * @param int $submissionId
     *
     * @return object|null
     */
    private function findSubmissionById(int $submissionId): ?object
    {
        return $this->repository->findSubmissionById($submissionId);
    }

    /**
     * @param int $homeworkId
     * @param string $masv
     * @param array $data
     * @param int|null $forcedAttemptNo
     * @param int|null $centerLhpId
     *
     * @return int
     */
    private function upsertSubmission(int $homeworkId, string $masv, array $data, ?int $forcedAttemptNo = null, ?int $centerLhpId = null): int
    {
        $existing = null === $forcedAttemptNo ? $this->findSubmission($homeworkId, $masv, $centerLhpId) : null;
        $data = $this->filterSubmissionData($data);

        if ($existing) {
            if (empty($data)) {
                return (int)$existing->id;
            }

            $this->repository->updateSubmissionById((int)$existing->id, $data);

            return (int)$existing->id;
        }

        $data['bai_tap_id'] = $homeworkId;
        $data['masv'] = $masv;

        if ($this->repository->hasAttemptNoColumn()) {
            $data['attempt_no'] = max(1, (int)($forcedAttemptNo ?? 1));
        }

        $data['created_at'] = now();

        return $this->repository->insertSubmission($data);
    }

    /**
     * @param int $submissionId
     * @param array $data
     *
     * @return void
     */
    private function updateSubmission(int $submissionId, array $data): void
    {
        $data = $this->filterSubmissionData($data);

        if (empty($data)) {
            return;
        }

        $this->repository->updateSubmissionById($submissionId, $data);
    }

    /**
     * @param int $homeworkId
     *
     * @return Collection
     */
    private function getHomeworkQuestionRows(int $homeworkId): Collection
    {
        return $this->repository->getHomeworkQuestionRows($homeworkId);
    }

    /**
     * @param int $submissionId
     * @param array $rows
     *
     * @return void
     */
    private function replaceSubmissionAnswers(int $submissionId, array $rows): void
    {
        $this->repository->replaceSubmissionAnswers($submissionId, $rows);
    }

    /**
     * @param int $submissionId
     *
     * @return Collection
     */
    private function getSubmissionAnswers(int $submissionId): Collection
    {
        return $this->repository->getSubmissionAnswers($submissionId);
    }

    /**
     * @param int $answerId
     * @param array $data
     *
     * @return void
     */
    private function updateSubmissionAnswer(int $answerId, array $data): void
    {
        $this->repository->updateSubmissionAnswer($answerId, $data);
    }

    /**
     * @param int $homeworkId
     * @param int $submissionId
     * @param array $quizAnswers
     *
     * @return void
     */
    private function syncSubmissionAnswersFromPayload(int $homeworkId, int $submissionId, array $quizAnswers): void
    {
        $questionRows = $this->getHomeworkQuestionRows($homeworkId);
        $rows = [];

        foreach ($questionRows as $questionRow) {
            $questionKey = (string)(data_get($questionRow, 'question_key') ?: data_get($questionRow, 'question_id') ?: data_get($questionRow, 'id'));
            $rawAnswer = $quizAnswers[$questionKey] ?? null;

            $rows[] = [
                'submission_id' => $submissionId,
                'bai_tap_question_id' => $questionRow->id,
                'answer_text' => $this->extractAnswerText($rawAnswer),
                'selected_options_json' => $this->extractSelectedOptions($rawAnswer),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->replaceSubmissionAnswers($submissionId, $rows);
    }

    /**
     * @param int $submissionId
     *
     * @return void
     */
    private function autoGradeSubmission(int $submissionId): void
    {
        $submission = $this->findSubmissionById($submissionId);

        if (!$submission) {
            return;
        }

        $homework = $this->findHomework((int)$submission->bai_tap_id);

        if (!$homework) {
            return;
        }

        $questionRows = $this->getHomeworkQuestionRows((int)$submission->bai_tap_id)->keyBy('id');
        $answerRows = $this->getSubmissionAnswers($submissionId);
        $autoScore = 0;
        $hasManualQuestion = false;
        $autoGrades = [];

        foreach ($answerRows as $answerRow) {
            $questionRow = $questionRows->get($answerRow->bai_tap_question_id);

            if (!$questionRow) {
                continue;
            }

            if (!(int)$questionRow->auto_gradeable) {
                $hasManualQuestion = true;
                continue;
            }

            [$isCorrect, $earnedScore, $normalizedAnswer] = $this->gradeObjectiveQuestion($questionRow, $answerRow);
            $autoScore += $earnedScore;
            $gradeKey = (string)(data_get($questionRow, 'question_key') ?: data_get($questionRow, 'question_id') ?: data_get($questionRow, 'id'));
            $autoGrades[$gradeKey] = [
                'is_correct' => $isCorrect,
                'score' => $earnedScore,
                'max_score' => (float)data_get($questionRow, 'score', 1),
                'answer' => $normalizedAnswer,
            ];

            $this->updateSubmissionAnswer((int)$answerRow->id, [
                'is_correct' => $isCorrect ? 1 : 0,
                'auto_score' => $earnedScore,
                'final_score' => $earnedScore,
                'updated_at' => now(),
            ]);
        }

        $isPublished = !$hasManualQuestion && self::PUBLISH_MODE_MANUAL !== ($homework->result_publish_mode ?? null) ? 1 : 0;
        $gradingStatus = $hasManualQuestion ? 'pending_manual' : ($isPublished ? 'published' : 'auto_graded');
        $submitStatus = $gradingStatus;
        $finalScore = $hasManualQuestion ? null : $autoScore;
        $publishedScope = $isPublished ? 'full' : null;
        $publishedAt = $isPublished ? now() : null;

        $this->updateSubmission($submissionId, [
            'auto_score' => $autoScore,
            'final_score' => $finalScore,
            'max_score' => $homework->total_score ?? 0,
            'auto_grades' => !empty($autoGrades) ? json_encode($autoGrades, JSON_UNESCAPED_UNICODE) : null,
            'grading_status' => $gradingStatus,
            'submit_status' => $submitStatus,
            'diem' => $finalScore,
            'auto_graded_at' => now(),
            'ngay_cham' => $isPublished ? now() : null,
            'is_result_published' => $isPublished,
            'published_scope' => $publishedScope,
            'result_published_at' => $publishedAt,
            'updated_at' => now(),
        ]);
    }

    /**
     * @param mixed $rawAnswer
     *
     * @return string|null
     */
    private function extractAnswerText(mixed $rawAnswer): ?string
    {
        if (is_array($rawAnswer)) {
            return null;
        }

        $value = trim((string)$rawAnswer);

        return '' === $value ? null : $value;
    }

    /**
     * @param mixed $rawAnswer
     *
     * @return string|null
     */
    private function extractSelectedOptions(mixed $rawAnswer): ?string
    {
        if (!is_array($rawAnswer)) {
            return null;
        }

        return json_encode($rawAnswer, JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param object $questionRow
     * @param object $answerRow
     *
     * @return array
     */
    private function gradeObjectiveQuestion(object $questionRow, object $answerRow): array
    {
        $questionType = (string)data_get($questionRow, 'question_type', '');
        $answerKey = json_decode((string)data_get($questionRow, 'answer_key_json', '[]'), true) ?: [];
        $submittedJson = json_decode((string)($answerRow->selected_options_json ?? 'null'), true);
        $normalizedAnswer = null;
        $isCorrect = false;

        if ('multiple_choice_single' === $questionType) {
            $submitted = is_array($submittedJson) ? ($submittedJson[0] ?? null) : ($answerRow->answer_text ?? null);
            $normalizedAnswer = is_string($submitted) ? strtoupper(trim($submitted)) : $submitted;
            $expected = strtoupper(trim((string)($answerKey['correct_label'] ?? '')));
            $isCorrect = '' !== $expected && $normalizedAnswer === $expected;
        } elseif ('multiple_choice_multi' === $questionType) {
            $submitted = is_array($submittedJson) ? $submittedJson : [];
            $expected = collect($answerKey['correct_labels'] ?? [])
                ->map(fn ($item) => strtoupper(trim((string)$item)))
                ->filter()
                ->values()
                ->all();
            $normalizedAnswer = collect($submitted)
                ->map(fn ($item) => strtoupper(trim((string)$item)))
                ->filter()
                ->values()
                ->all();
            sort($expected);
            sort($normalizedAnswer);
            $isCorrect = !empty($expected) && $expected === $normalizedAnswer;
        }

        $earnedScore = $isCorrect ? (float)data_get($questionRow, 'score', 1) : 0.0;

        return [$isCorrect, $earnedScore, $normalizedAnswer];
    }

    /**
     * @param array $data
     *
     * @return array
     */
    private function filterSubmissionData(array $data): array
    {
        $columns = $this->repository->getSubmissionColumns();

        return array_filter(
            $data,
            fn (string $column) => in_array($column, $columns, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    /**
     * Validate uploaded homework files against the homework configuration.
     *
     * @param Request $request
     * @param object $homework
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateSubmissionFiles(Request $request, object $homework): void
    {
        $maxSizeKb = $homework->max_file_size
            ? (int)$homework->max_file_size * 1024
            : (int)config('center.upload_max_size', 10240);
        $allowedTypes = array_map(
            fn (string $type): string => ltrim($type, '.'),
            CenterHomeworkFileTypeHelper::toArray(
                $homework->allowed_file_types,
                config('center.allowed_upload_mimes', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar')
            )
        );
        $files = [];

        if ($request->hasFile('file_dinh_kem')) {
            $files['file_dinh_kem'] = [$request->file('file_dinh_kem')];
        }

        $submissionFiles = $request->file('files', []);

        foreach (is_array($submissionFiles) ? $submissionFiles : [] as $index => $file) {
            $files['files.' . $index] = [$file];
        }

        $quizAnswerFiles = $request->file('quiz_answers', []);

        foreach (is_array($quizAnswerFiles) ? $quizAnswerFiles : [] as $questionId => $file) {
            $files['quiz_answers.' . $questionId] = [$file];
        }

        foreach ($files as $field => $fieldFiles) {
            foreach ($fieldFiles as $file) {
                if (!$file instanceof UploadedFile) {
                    continue;
                }

                if ((int)$file->getSize() > $maxSizeKb * 1024) {
                    throw ValidationException::withMessages([
                        $field => 'Tệp không được vượt quá ' . ($maxSizeKb / 1024) . ' MB.',
                    ]);
                }

                $extension = strtolower(ltrim((string)$file->getClientOriginalExtension(), '.'));

                if ('' !== $extension && !in_array($extension, $allowedTypes, true)) {
                    throw ValidationException::withMessages([
                        $field => 'Tệp phải có định dạng: ' . implode(', ', $allowedTypes) . '.',
                    ]);
                }
            }
        }

        $quizAnswers = $request->input('quiz_answers', []);

        foreach (is_array($quizAnswers) ? $quizAnswers : [] as $questionId => $answer) {
            if (!is_string($answer) || !str_starts_with($answer, 'data:audio/')) {
                continue;
            }

            $sizeKb = (strlen($answer) * 0.75) / 1024;

            if ($sizeKb > $maxSizeKb) {
                throw ValidationException::withMessages([
                    'quiz_answers.' . $questionId => 'File ghi âm không được vượt quá ' . ($maxSizeKb / 1024) . ' MB.',
                ]);
            }
        }
    }

    /**
     * @param object $homework
     *
     * @return float
     */
    private function resolveHomeworkPassScore(object $homework): float
    {
        $totalScore = round((float)($homework->total_score ?? 0), 2);
        $passPercent = max(0, min(100, (int)round((float)($homework->ti_le_dat ?? 50))));

        if ($totalScore <= 0) {
            return 0.0;
        }

        return round(($totalScore * $passPercent) / 100, 2);
    }

    /**
     * @param object $submission
     *
     * @return bool
     */
    private function isSubmissionFinalized(object $submission): bool
    {
        if (1 === (int)($submission->is_result_published ?? 0)) {
            return true;
        }

        return in_array(
            (string)($submission->grading_status ?? ''),
            ['auto_graded', 'pending_manual', 'fully_graded', 'published'],
            true
        ) || (null !== $submission->diem || null !== $submission->final_score || !empty($submission->ngay_cham));
    }

    /**
     * @param object $item
     *
     * @return object
     */
    private function hydrateStudentHomeworkState(object $item): object
    {
        $isJlpt = $this->isJlptHomework($item);
        $explicitPublished = $item->my_is_result_published ?? null;
        $gradingStatus = (string)($item->my_grading_status ?? '');
        $isPublished = 1 === (int)($explicitPublished ?? 0);

        if (
            null === $explicitPublished
            && !in_array($gradingStatus, ['pending_manual', 'auto_graded'], true)
            && !empty($item->my_sub_id)
            && null !== ($item->my_final_score ?? $item->my_diem ?? $item->my_auto_score ?? null)
        ) {
            $isPublished = true;
        }

        $visibleScore = $isPublished ? ($item->my_final_score ?? $item->my_diem ?? $item->my_auto_score) : null;
        $visibleComment = $isPublished ? ($item->my_nhan_xet ?? null) : null;
        $attemptCount = (int)($item->my_attempt_count ?? 0);
        $maxAttempts = max(1, (int)($item->max_attempts ?? 1));
        $passScore = $this->resolveHomeworkPassScore($item);
        $bestScore = null !== $visibleScore ? (float)$visibleScore : null;
        $isPassed = null !== $bestScore && $bestScore >= $passScore;
        $waitingForResult = !empty($item->my_sub_id)
            && !$isPublished
            && in_array((string)($item->my_grading_status ?? ''), ['auto_graded', 'pending_manual', 'fully_graded', 'published'], true);

        if ($isPublished) {
            $waitingForResult = false;
        }

        $deadlinePassed = !empty($item->han_nop) && Carbon::parse($item->han_nop)->isPast();
        $canRetry = ($item->loai_bai_tap ?? 'file') === 'quiz'
            && $attemptCount > 0
            && $attemptCount < $maxAttempts
            && !$isPassed
            && !$waitingForResult
            && !$deadlinePassed;

        $item->my_visible_score = $visibleScore;
        $item->my_visible_comment = $visibleComment;
        $item->my_result_visible = $isPublished;
        $item->my_is_draft = !empty($item->my_sub_id)
            && HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT === ($item->my_submit_status ?? null);
        $item->my_has_submission = !empty($item->my_sub_id) && !$item->my_is_draft;
        $item->my_attempt_count = $attemptCount;
        $item->my_remaining_attempts = max(0, $maxAttempts - $attemptCount);
        $item->my_pass_score = $passScore;
        $item->my_is_passed = $isPassed;
        $item->my_can_retry = $canRetry;
        $item->my_waiting_result = $waitingForResult;

        return $item;
    }

    /**
     * Attach submission state for a class-scoped homework item.
     *
     * @param object $item
     * @param string $masv
     * @param int $centerLhpId
     * @param Collection|null $submissions
     *
     * @return void
     */
    private function attachStudentSubmissionStateForClass(object $item, string $masv, int $centerLhpId, ?Collection $submissions = null): void
    {
        $attemptState = $this->getSubmissionAttemptState((int)$item->id, $masv, $item, $centerLhpId, $submissions);
        $latestSubmission = $attemptState['latest_submission'];
        $resultSubmission = $attemptState['result_submission'];

        if (
            empty($resultSubmission)
            && !empty($latestSubmission)
            && $this->isResultVisibleToStudent($latestSubmission)
            && null !== ($latestSubmission->final_score ?? $latestSubmission->diem ?? $latestSubmission->auto_score ?? null)
        ) {
            $resultSubmission = $latestSubmission;
        }

        $canShowLatest = !empty($latestSubmission) && $this->isResultVisibleToStudent($latestSubmission);
        $visibleSource = $resultSubmission ?: ($canShowLatest ? $latestSubmission : null);

        $item->my_sub_id = $latestSubmission->id ?? null;
        $item->my_ngay_nop = $latestSubmission->ngay_nop ?? null;
        $item->my_grading_status = $latestSubmission->grading_status ?? null;
        $item->my_submit_status = $latestSubmission->submit_status ?? null;
        $item->my_diem = $visibleSource->diem ?? null;
        $item->my_final_score = $visibleSource ? ($visibleSource->final_score ?? $visibleSource->auto_score ?? null) : null;
        $item->my_nhan_xet = $visibleSource->nhan_xet ?? null;
        $item->my_is_result_published = $resultSubmission
            ? (int)($resultSubmission->is_result_published ?? 1)
            : ($latestSubmission ? (int)($latestSubmission->is_result_published ?? ($canShowLatest && null !== $item->my_final_score ? 1 : 0)) : 0);
        $item->my_attempt_count = $attemptState['attempt_count'];
    }

    /**
     * Prepare sanitized file-assignment instructions for web and mobile.
     *
     * @param int $homeworkId
     *
     * @return array
     */
    private function buildAssignmentItems(int $homeworkId): array
    {
        return $this->repository->getHomeworkItems($homeworkId)->map(fn (object $item): array => [
            'id' => (int)$item->id,
            'content' => HTMLPurifier::instance()->purify((string)$item->noi_dung),
            'content_format' => 'html',
            'note' => (string)($item->ghi_chu ?? ''),
            'sort_order' => (int)$item->thu_tu,
        ])->all();
    }

    /**
     * Prepare viewing metadata for assignment files after checking homework access.
     *
     * @param object $homework
     * @param Collection $files
     * @param int|null $homeworkId
     * @param int|null $classId
     * @param bool $protectPdf
     *
     * @return array
     */
    private function buildAssignmentFiles(object $homework, Collection $files, ?int $homeworkId = null, ?int $classId = null, bool $protectPdf = true): array
    {
        $items = $files->values();
        $path = $homework->file_dinh_kem_path ?? $homework->file_path ?? null;

        if ($path && !$items->contains(fn ($file): bool => ($file->file_path ?? null) === $path)) {
            $items->prepend((object)[
                'id' => 0, 'file_path' => $path,
                'file_name' => $homework->file_dinh_kem_name ?? $homework->file_name ?? basename($path),
            ]);
        }

        return $items->map(function (object $file) use ($homeworkId, $classId, $protectPdf): array {
            $name = $file->file_name ?? basename((string)($file->file_path ?? ''));
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $metadata = $this->homeworkAssetService->buildMetadata($extension, (int)($file->id ?? 0), $name, $file->file_path ?? null, (int)($file->size_bytes ?? $file->file_size ?? 0), false);
            $url = $metadata['preview_url'];
            $safeUrl = $url && in_array($metadata['renderer'], ['pdf', 'image', 'audio', 'video', 'text', 'office'], true)
                && (str_starts_with($url, 'https://') || (in_array(config('app.env'), ['local', 'testing'], true) && str_starts_with($url, 'http://')));
            $metadata['preview_url'] = $safeUrl ? $url : null;

            if ($protectPdf && 'pdf' === $metadata['renderer'] && null !== $homeworkId) {
                $safeUrl = true;
                $metadata['preview_url'] = route('center.hv.homework.pdf', [
                    'id' => $homeworkId, 'fileId' => (int)($file->id ?? 0), 'class_id' => $classId,
                ]);
                $metadata['url_expires_at'] = null;
            }

            if ('office' === $metadata['renderer'] && null !== $homeworkId) {
                $safeUrl = in_array($extension, ['docx', 'xlsx', 'xls'], true);
                $metadata['preview_url'] = $safeUrl ? route('center.hv.homework.assignment_preview', [
                    'id' => $homeworkId, 'fileId' => (int)($file->id ?? 0), 'class_id' => $classId,
                ]) : null;
                $metadata['url_expires_at'] = null;
            }

            return ['id' => (int)($file->id ?? 0), 'name' => $name,
                'mime_type' => $file->mime_type ?? HocVienLearningContentConstants::MIME_TYPES[$extension] ?? null,
                'can_preview' => (bool)$safeUrl,
                'status' => $safeUrl ? 'ready' : 'preview_unavailable',
            ] + $metadata;
        })->all();
    }

    /**
     * @param Collection $questions
     *
     * @return void
     */
    private function attachQuestionChildren(Collection $questions): void
    {
        $parentIds = $questions->pluck('id')->filter()->values();

        if ($parentIds->isEmpty()) {
            return;
        }

        $childrenByParent = $this->repository->getQuestionBankChildrenByParentIds($parentIds);

        foreach ($questions as $question) {
            $children = ($childrenByParent[$question->id] ?? collect())->values();

            if ($children->isEmpty() && $this->usesNestedChildQuestions((string)($question->loai ?? ''))) {
                $children = collect($this->extractEmbeddedNestedChildren($question))
                    ->map(fn (array $child) => $this->normalizeEmbeddedNestedChild($child))
                    ->values();
            }

            $question->children = $children;
        }
    }

    /**
     * @param string $questionType
     *
     * @return bool
     */
    private function usesNestedChildQuestions(string $questionType): bool
    {
        return in_array(strtoupper(trim($questionType)), self::NESTED_CHILD_TYPES, true);
    }

    /**
     * @param object $question
     *
     * @return array
     */
    private function extractEmbeddedNestedChildren(object $question): array
    {
        if (is_array($question->children ?? null)) {
            return $question->children;
        }

        $options = json_decode((string)($question->options_json ?? ''), true);

        return is_array($options['children'] ?? null) ? $options['children'] : [];
    }

    /**
     * @param array $child
     *
     * @return stdClass
     */
    private function normalizeEmbeddedNestedChild(array $child): stdClass
    {
        $question = new stdClass();
        $question->noi_dung = $child['noi_dung'] ?? $child['content'] ?? '';
        $question->loai = strtoupper((string)($child['loai'] ?? $child['type'] ?? 'CHON_MOT'));
        $question->giai_thich = $child['giai_thich'] ?? $child['explanation'] ?? null;
        $question->dap_an_dung = null;
        $question->options_json = null;
        $question->pairs_json = null;

        $options = collect($child['options'] ?? $child['answers'] ?? [])
            ->map(function ($option, int $index) use (&$question) {
                $label = strtoupper((string)($option['label'] ?? chr(65 + $index)));

                if (!empty($option['is_correct'])) {
                    $question->dap_an_dung = trim(($question->dap_an_dung ? $question->dap_an_dung . ',' : '') . $label, ',');
                }

                return [
                    'label' => $label,
                    'text' => $option['text'] ?? $option['content'] ?? '',
                    'is_correct' => !empty($option['is_correct']),
                ];
            })
            ->filter(fn (array $option) => '' !== trim((string)($option['text'] ?? '')))
            ->values()
            ->all();

        $question->options_json = !empty($options) ? json_encode($options, JSON_UNESCAPED_UNICODE) : null;

        return $question;
    }

    /**
     * @param int $homeworkId
     *
     * @return Collection
     */
    private function loadHomeworkQuestions(int $homeworkId): Collection
    {
        $refs = $this->repository->getHomeworkQuestionRows($homeworkId);
        $rubric = json_decode((string)($this->repository->getHomeworkRubric($homeworkId) ?? ''), true);
        $selectedRefs = collect(is_array($rubric['selected_question_refs'] ?? null) ? $rubric['selected_question_refs'] : []);
        $normalizedRefs = $this->normalizeStoredHomeworkRefs($selectedRefs);
        $groupIds = collect(is_array($rubric['question_group_ids'] ?? null) ? $rubric['question_group_ids'] : [])
            ->filter()
            ->map(fn ($id) => (int)$id)
            ->values();

        if ($refs->isEmpty() && $groupIds->isEmpty() && $selectedRefs->isEmpty()) {
            return collect();
        }

        $bankIds = $refs->pluck('question_id')->filter()->values();

        if ($normalizedRefs->isNotEmpty()) {
            $bankIds = $normalizedRefs->filter(fn ($ref) => ($ref['source'] ?? 'bank') === 'bank')
                ->pluck('id')->map(fn ($id) => (int)$id)->filter()->values();
            $groupIds = $groupIds
                ->merge($this->extractGroupIdsFromNormalizedRefs($normalizedRefs))
                ->filter()
                ->unique()
                ->values();
        }

        $bankQuestions = $bankIds->isNotEmpty()
            ? $this->repository->getQuestionBankByIds($bankIds)
            : collect();

        if ($bankQuestions->isNotEmpty()) {
            $this->attachQuestionChildren($bankQuestions);
        }

        $groupQuestions = $this->loadQuestionGroups($groupIds)->keyBy('id');
        $groupItemQuestions = $groupQuestions->flatMap(function ($group) {
            return collect($group->children ?? [])->mapWithKeys(function ($child) {
                $key = (string)($child->ref_id ?? (($child->group_id ?? '') . ':' . ($child->item_id ?? '')));

                return ':' !== $key ? [$key => $child] : [];
            });
        });
        $ordered = collect();

        if ($normalizedRefs->isNotEmpty()) {
            $order = 1;

            foreach ($normalizedRefs as $ref) {
                $source = strtolower((string)($ref['source'] ?? 'bank'));
                $id = $ref['id'] ?? 0;

                if ('group' === $source && isset($groupQuestions[$id])) {
                    $question = clone $groupQuestions[$id];
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                } elseif ('group_item' === $source && isset($groupItemQuestions[(string)$id])) {
                    $question = clone $groupItemQuestions[(string)$id];
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                } elseif ('bank' === $source && isset($bankQuestions[$id])) {
                    $question = clone $bankQuestions[$id];
                    $question->source = 'bank';
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                }
            }
        } else {
            foreach ($refs as $ref) {
                if ($ref->question_id && isset($bankQuestions[$ref->question_id])) {
                    $question = clone $bankQuestions[$ref->question_id];
                    $question->source = 'bank';
                    $question->thu_tu = $ref->thu_tu;
                    $ordered->push($question);
                }
            }

            $nextOrder = $ordered->count();

            foreach ($groupIds as $groupId) {
                if (isset($groupQuestions[$groupId])) {
                    $question = clone $groupQuestions[$groupId];
                    $question->thu_tu = ++$nextOrder;
                    $ordered->push($question);
                }
            }
        }

        return $ordered->sortBy('thu_tu')->values();
    }

    /**
     * @param Collection $selectedRefs
     *
     * @return Collection
     */
    private function normalizeStoredHomeworkRefs(Collection $selectedRefs): Collection
    {
        return $selectedRefs->map(function ($ref) {
            if (is_array($ref)) {
                $source = strtolower((string)($ref['source'] ?? 'bank'));
                $id = $ref['id'] ?? null;

                if ('group_item' === $source) {
                    $id = (string)($id ?? $ref['ref_id'] ?? '');

                    return '' !== $id ? ['source' => 'group_item', 'id' => $id] : null;
                }

                if ('group' === $source) {
                    $id = (int)($id ?? $ref['group_id'] ?? 0);

                    return $id > 0 ? ['source' => 'group', 'id' => $id] : null;
                }

                $id = (int)($id ?? $ref['question_id'] ?? 0);

                return $id > 0 ? ['source' => 'bank', 'id' => $id] : null;
            }

            if (is_numeric($ref)) {
                $id = (int)$ref;

                return $id > 0 ? ['source' => 'bank', 'id' => $id] : null;
            }

            if (is_string($ref)) {
                $value = trim($ref);

                if ('' === $value) {
                    return null;
                }

                if (preg_match('/^\d+:\d+$/', $value)) {
                    return ['source' => 'group_item', 'id' => $value];
                }

                if (ctype_digit($value)) {
                    return ['source' => 'bank', 'id' => (int)$value];
                }
            }

            return null;
        })->filter()->values();
    }

    /**
     * @param Collection $normalizedRefs
     *
     * @return Collection
     */
    private function extractGroupIdsFromNormalizedRefs(Collection $normalizedRefs): Collection
    {
        return $normalizedRefs->map(function ($ref) {
            $source = strtolower((string)($ref['source'] ?? 'bank'));
            $id = $ref['id'] ?? null;

            if ('group' === $source) {
                return (int)$id;
            }

            if ('group_item' === $source && is_string($id) && preg_match('/^(\d+):\d+$/', $id, $matches)) {
                return (int)$matches[1];
            }

            return null;
        })->filter()->values();
    }

    /**
     * @param Collection $groupIds
     *
     * @return Collection
     */
    private function loadQuestionGroups(Collection $groupIds): Collection
    {
        if ($groupIds->isEmpty()) {
            return collect();
        }

        $groups = $this->repository->getQuestionGroups($groupIds);
        $itemsByGroup = $this->repository->getQuestionGroupItems($groupIds);

        return $groups->map(function ($group) use ($itemsByGroup) {
            $children = collect($itemsByGroup[$group->id] ?? [])
                ->map(fn ($item) => $this->mapGroupItemToQuestion($item, $group->id))
                ->values();

            $question = new stdClass();
            $question->id = $group->id;
            $question->source = 'group';
            $question->loai = 'CUM_CAU_HOI';
            $question->noi_dung = $group->tieu_de ?: $group->ten_nhom;
            $question->giai_thich = $group->mo_ta;
            $question->children = $children;
            $question->child_count = $children->count();
            $question->mon_hoc_ten = $group->mon_hoc_ten ?? null;

            return $question;
        });
    }

    /**
     * @param object $item
     * @param int $groupId
     *
     * @return stdClass
     */
    private function mapGroupItemToQuestion(object $item, int $groupId): stdClass
    {
        $question = new stdClass();
        $question->id = 'g_' . $groupId . '_' . $item->id;
        $question->source = 'group_item';
        $question->group_id = $groupId;
        $question->item_id = (int)$item->id;
        $question->ref_id = $groupId . ':' . $item->id;
        $question->loai = strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI'));
        $question->noi_dung = $item->noi_dung;
        $question->giai_thich = null;
        $question->options_json = null;
        $question->pairs_json = null;
        $question->dap_an_dung = null;

        $decoded = json_decode($item->dap_an ?? '[]', true);
        $isRich = is_array($decoded) && isset($decoded['schema']) && 'group_question_rich_v1' === $decoded['schema'];
        $answers = $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []);
        $question->giai_thich = $isRich ? ($decoded['giai_thich'] ?? null) : null;
        $question->options_json = $isRich ? ($decoded['options_json'] ?? null) : null;
        $question->pairs_json = $isRich ? ($decoded['pairs_json'] ?? null) : null;
        $question->dap_an_dung = $isRich ? ($decoded['dap_an_dung'] ?? null) : null;

        if (in_array($question->loai, ['CHON_MOT', 'CHON_NHIEU'], true) && !$question->options_json) {
            $options = [];

            foreach (array_values($answers) as $idx => $answer) {
                $options[] = [
                    'label' => chr(65 + $idx),
                    'text' => $answer['text'] ?? '',
                    'is_correct' => !empty($answer['is_correct']),
                ];
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        } elseif ('NOI' === $question->loai && !$question->pairs_json) {
            $pairs = [];

            foreach ($answers as $answer) {
                $pairs[] = [
                    'left' => $answer['text'] ?? '',
                    'right' => $answer['match_key'] ?? '',
                ];
            }

            $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
        } elseif (!$question->dap_an_dung && !empty($answers)) {
            $question->dap_an_dung = collect($answers)
                ->filter(fn ($answer) => !empty($answer['is_correct']))
                ->pluck('text')
                ->filter()
                ->implode("\n");
        }

        if ('VUNG_NONG' === $question->loai) {
            $options = is_string($question->options_json) ? (json_decode($question->options_json, true) ?: []) : (is_array($question->options_json) ? $question->options_json : []);

            if ($item->file_dinh_kem && empty($options['image'])) {
                $options['image'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        }

        if ('AUDIO_TRAC_NGHIEM' === $question->loai) {
            $options = is_string($question->options_json) ? (json_decode($question->options_json, true) ?: []) : (is_array($question->options_json) ? $question->options_json : []);

            if ($item->file_dinh_kem && empty($options['audio'])) {
                $options['audio'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            $question->children = $options['children'] ?? [];
        }

        return $question;
    }

    /**
     * Store mobile homework submission attachments.
     *
     * @param Request $request
     * @param int $homeworkId
     * @param string $studentCode
     * @param int $submissionId
     *
     * @return void
     */
    private function storeMobileSubmissionAttachments(Request $request, int $homeworkId, string $studentCode, int $submissionId): void
    {
        $files = collect($request->file('files', []))->filter(fn ($file) => $file instanceof UploadedFile);

        if ($files->isEmpty()) {
            return;
        }

        $disk = $this->getStorageDisk();
        $diskName = $this->resolveStorageDiskName();
        $now = now();
        $attachments = $files->map(function (UploadedFile $file) use ($disk, $diskName, $homeworkId, $studentCode, $submissionId, $now): array {
            $hash = hash_file('sha256', $file->getRealPath());
            $extension = strtolower((string)$file->getClientOriginalExtension());
            $storedName = $hash . ('' !== $extension ? '.' . $extension : '');
            $path = $file->storeAs('center/homework/' . $homeworkId . '/' . $studentCode, $storedName, $diskName);

            return [
                'submission_id' => $submissionId,
                'file_path' => $disk->url($path),
                'file_name' => $file->getClientOriginalName(),
                'file_hash' => $hash,
                'mime_type' => $file->getClientMimeType(),
                'size_bytes' => $file->getSize(),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        })->all();

        $this->repository->insertSubmissionAttachments($attachments);
    }

    /**
     * Build submitted file items.
     *
     * @param mixed $submission
     * @param Collection $questions
     * @param int $homeworkId
     * @param int|null $centerLhpId
     *
     * @return array
     */
    private function buildSubmittedFiles($submission, Collection $questions, int $homeworkId, ?int $centerLhpId = null): array
    {
        if (!$submission) {
            return [];
        }

        $submittedFiles = [];

        if (!empty($submission->file_dinh_kem)) {
            $submittedFiles[] = $this->makeSubmittedFileItem(
                label: 'Tệp đính kèm bài làm',
                fileUrl: $submission->file_dinh_kem,
                downloadUrl: route('center.hv.homework.download_submitted_file', ['id' => $homeworkId, 'type' => 'main', 'class_id' => $centerLhpId]),
                sourceType: 'MAIN'
            );
        }

        $quizAnswers = json_decode($submission->quiz_answers ?? '{}', true) ?: [];

        foreach ($questions as $question) {
            $answerValue = $quizAnswers[$question->id] ?? null;

            if (!is_string($answerValue) || !filter_var($answerValue, FILTER_VALIDATE_URL)) {
                continue;
            }

            $questionType = strtoupper((string)($question->loai ?? ''));

            if (!in_array($questionType, ['TAI_FILE', 'UPLOAD', 'GHI_AM', 'RECORDING', 'AUDIO_TRAC_NGHIEM'], true)) {
                continue;
            }

            $submittedFiles[] = $this->makeSubmittedFileItem(
                label: 'Câu ' . ($question->thu_tu ?? $question->id ?? '?'),
                fileUrl: $answerValue,
                downloadUrl: route('center.hv.homework.download_submitted_file', [
                    'id' => $homeworkId,
                    'type' => 'question',
                    'question_id' => $question->id,
                    'class_id' => $centerLhpId,
                ]),
                sourceType: $questionType,
                questionText: $question->noi_dung ?? null
            );
        }

        return $submittedFiles;
    }

    /**
     * @param string $label
     * @param string $fileUrl
     * @param string $downloadUrl
     * @param string $sourceType
     * @param string|null $questionText
     *
     * @return array
     */
    private function makeSubmittedFileItem(string $label, string $fileUrl, string $downloadUrl, string $sourceType, ?string $questionText = null): array
    {
        $path = parse_url($fileUrl, PHP_URL_PATH) ?: $fileUrl;
        $fileName = urldecode(basename($path)) ?: 'tap-tin-da-nop';
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) ?: 'file';

        return [
            'label' => $label,
            'name' => $fileName,
            'extension' => $extension,
            'icon' => $this->resolveFileIcon($extension, $sourceType),
            'download_url' => $downloadUrl,
            'question_text' => $questionText ? Str::limit(trim(strip_tags($questionText)), 110) : null,
        ];
    }

    /**
     * @param string $extension
     * @param string $sourceType
     *
     * @return string
     */
    private function resolveFileIcon(string $extension, string $sourceType): string
    {
        if (in_array($sourceType, ['GHI_AM', 'RECORDING', 'AUDIO_TRAC_NGHIEM'], true)) {
            return 'fa-file-audio-o';
        }

        return match ($extension) {
            'pdf' => 'fa-file-pdf-o',
            'doc', 'docx' => 'fa-file-word-o',
            'xls', 'xlsx', 'csv' => 'fa-file-excel-o',
            'ppt', 'pptx' => 'fa-file-powerpoint-o',
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg' => 'fa-file-image-o',
            'zip', 'rar', '7z', 'tar', 'gz' => 'fa-file-archive-o',
            'mp3', 'wav', 'ogg', 'm4a', 'webm' => 'fa-file-audio-o',
            'mp4', 'mov', 'avi', 'mkv' => 'fa-file-video-o',
            'txt', 'md' => 'fa-file-text-o',
            default => 'fa-file-o',
        };
    }

    /**
     * Get storage disk with fallback when R2 is unconfigured.
     *
     * @return FilesystemAdapter
     */
    private function getStorageDisk(): FilesystemAdapter
    {
        try {
            if (!empty(config('filesystems.disks.r2.bucket')) || 'local' === config('filesystems.disks.r2.driver')) {
                /** @var FilesystemAdapter $disk */
                $disk = Storage::disk('r2');

                return $disk;
            }
        } catch (Throwable $e) {
            // Fall back to default disk
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(config('filesystems.default', 'public'));

        return $disk;
    }

    /**
     * Resolve disk name for storing files.
     *
     * @return string
     */
    private function resolveStorageDiskName(): string
    {
        return (!empty(config('filesystems.disks.r2.bucket')) || 'local' === config('filesystems.disks.r2.driver'))
            ? 'r2'
            : (string)config('filesystems.default', 'public');
    }

    /**
     * Check whether a submission result may be shown to the student.
     *
     * @param object $submission
     *
     * @return bool
     */
    private function isResultVisibleToStudent(object $submission): bool
    {
        if (!property_exists($submission, 'is_result_published') || null === $submission->is_result_published) {
            return true;
        }

        return 1 === (int)$submission->is_result_published;
    }
}
