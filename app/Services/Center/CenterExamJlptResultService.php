<?php

namespace App\Services\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Repository\Center\ExamRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class CenterExamJlptResultService
{
    public const MANUAL_GRADING_TYPES = KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES;
    public const DISPLAY_ONLY_TYPES = ['group_header'];
    private const JLPT_PASS_POINTS = KiemTraCuoiHocPhanConstants::JLPT_PASS_POINTS;
    private const JLPT_SECTION_MIN_POINTS = KiemTraCuoiHocPhanConstants::JLPT_SECTION_MIN_POINTS;

    public const ALLOWED_MIMES_BY_EXTENSION = [
        'pdf' => ['application/pdf', 'application/x-pdf', 'application/acrobat'],
        'doc' => ['application/msword', 'application/vnd.ms-word', 'application/x-msword'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/x-zip',
        ],
        'xls' => ['application/vnd.ms-excel', 'application/msexcel', 'application/x-msexcel'],
        'xlsx' => [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/x-zip',
        ],
        'ppt' => ['application/vnd.ms-powerpoint', 'application/mspowerpoint', 'application/powerpoint', 'application/x-mspowerpoint'],
        'pptx' => [
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'application/x-zip',
        ],
        'txt' => ['text/plain'],
        'zip' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed', 'multipart/x-zip'],
        'rar' => ['application/x-rar-compressed', 'application/vnd.rar', 'application/x-rar', 'application/rar', 'application/octet-stream'],
        '7z' => ['application/x-7z-compressed', 'application/octet-stream'],
        'png' => ['image/png', 'image/apng', 'image/vnd.mozilla.apng'],
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'webm' => ['audio/webm', 'video/webm'],
        'mp3' => ['audio/mpeg', 'audio/mp3', 'audio/x-mp3', 'audio/x-mpeg', 'audio/x-mpg'],
        'm4a' => ['audio/mp4', 'audio/m4a', 'audio/x-m4a', 'audio/aac'],
        'ogg' => ['audio/ogg', 'application/ogg', 'video/ogg'],
        'wav' => ['audio/wav', 'audio/vnd.wave', 'audio/wave', 'audio/x-wav'],
        'mp4' => ['video/mp4'],
        'mov' => ['video/quicktime'],
    ];

    public function __construct(
        private readonly ExamRepository $examRepository,
        private readonly CenterExamOutcomeService $outcomeService,
        private readonly CenterExamAttemptStateService $attemptStateService
    ) {
    }

    /**
     * Prepare submitted answers from request.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return array
     */
    public function prepareSubmittedAnswers(Request $request, int $attemptId): array
    {
        $answers = $request->input('answers', []);
        $reviewMeta = $request->input('review_meta', []);

        $uploadedFiles = [];

        if ($request->hasFile('answer_files')) {
            $uploadedFiles = $request->file('answer_files');
        } elseif ($request->hasFile('answers')) {
            $uploadedFiles = $request->file('answers');
        }

        foreach ($uploadedFiles as $questionId => $file) {
            if (is_array($file)) {
                continue;
            }

            if (!$file instanceof UploadedFile || !$file->isValid()) {
                throw new InvalidArgumentException("Tệp tải lên cho câu hỏi #{$questionId} không hợp lệ hoặc lỗi truyền tải.");
            }

            if ($file->getSize() > 26214400) {
                throw new InvalidArgumentException("Dung lượng tệp cho câu hỏi #{$questionId} vượt quá giới hạn 25MB.");
            }

            $ext = strtolower($file->getClientOriginalExtension());
            $mime = strtolower((string)($file->getMimeType() ?: $file->getClientMimeType()));

            if (!$this->isAllowedExamSubmissionFile($ext, $mime)) {
                throw new InvalidArgumentException("Tệp cho câu hỏi #{$questionId} không đúng định dạng cho phép hoặc MIME không khớp.");
            }

            $path = $file->store('exam/submissions', 'r2');
            $answers[$questionId] = Storage::disk('r2')->url($path);
        }

        foreach ($answers as $questionId => $content) {
            if (!is_string($content) || !str_starts_with($content, 'data:')) {
                continue;
            }

            $storedUrl = $this->storeDataUriAnswer($attemptId, (string)$questionId, $content);

            if (null !== $storedUrl) {
                $answers[$questionId] = $storedUrl;
            }
        }

        if (is_array($reviewMeta)) {
            $answers = $this->attemptStateService->mergeAttemptReviewMeta($answers, $reviewMeta);
        }

        return $answers;
    }

    /**
     * Build presentation data for one result screen.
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
        ?int $attemptId = null,
        ?Collection $sections = null
    ): array {
        $participantProfile = $attemptId ? $this->loadAttemptParticipantProfile($attemptId) : null;
        $participantName = trim((string)($participantProfile->participant_name ?? ''));
        $submittedAt = (string)($participantProfile->submitted_at ?? $participantProfile->started_at ?? now()->toDateTimeString());
        $isJlptLike = $this->isJlptLikeExam($exam);
        $isJftLike = $this->outcomeService->isJftExam($exam);

        $presentation = [
            'participant_name' => '' !== $participantName ? $participantName : 'Học viên',
            'submitted_at' => $submittedAt,
            'submitted_at_text' => Carbon::parse($submittedAt)->format('d/m/Y'),
            'is_jlpt_like' => $isJlptLike,
            'is_jft_like' => $isJftLike,
            'jlpt' => [],
        ];

        if (!$isJlptLike && !$isJftLike) {
            return $presentation;
        }

        $scorableQuestions = $this->filterScorableAttemptQuestions($questions)
            ->filter(fn ($question) => !in_array((string)($question->type ?? ''), self::MANUAL_GRADING_TYPES, true))
            ->values();
        $mondaiRows = $this->buildJlptMondaiRows($exam, $scorableQuestions, $submittedAnswers, $attemptId, $sections);
        $skillSummary = $this->buildJlptSkillSummary($mondaiRows);
        $sectionSummary = $this->buildJlptSectionSummary($exam, $mondaiRows, $sections);
        $prediction = $this->buildJlptPrediction($exam, $result, $attemptId);
        $status = $this->buildJlptStatus($result, $prediction, $skillSummary);
        $recommendations = $this->buildJlptRecommendations($skillSummary);
        $safeRequirements = $this->buildJlptSafeRequirements($result, $skillSummary);

        $presentation['jlpt'] = [
            'level_label' => $isJftLike
                ? KiemTraCuoiHocPhanConstants::JFT_EXAM_LABEL
                : Str::upper((string)($exam->level_code ?? 'JLPT')),
            'band' => $isJftLike
                ? (array)($result->jft_band ?? $this->outcomeService->resolveJftBand(
                    (float)($result->earned_points ?? 0),
                    $this->outcomeService->jftStandards($exam)
                ))
                : null,
            'status' => $status,
            'prediction' => $prediction,
            'section_summary' => $sectionSummary,
            'skill_summary' => $skillSummary,
            'focus_labels' => $recommendations['focus_labels'],
            'study_tips' => $recommendations['study_tips'],
            'mondai_rows' => $mondaiRows,
            'safe_requirements' => $safeRequirements,
        ];

        return $presentation;
    }

    /**
     * Map a JLPT question to its scoring skill.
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
    public function resolveJlptSkillKey(
        string $sectionCode,
        string $mondaiLabel,
        int $mondaiSortOrder,
        string $levelCode,
        string $sectionSkillCode = '',
        string $sectionName = ''
    ): string {
        return CenterExamOutcomeService::resolveJlptSkillKey($sectionCode, $mondaiLabel, $mondaiSortOrder, $levelCode, $sectionSkillCode, $sectionName);
    }

    /**
     * @param Collection $mondaiRows
     *
     * @return array
     */
    public function buildJlptSkillSummary(Collection|array $mondaiRows): array
    {
        return collect($mondaiRows)
            ->groupBy(fn (array $row) => (string)($row['skill_key'] ?? 'knowledge'))
            ->map(function (Collection $rows, string $skillKey) {
                $totalPoints = (float)$rows->sum('total_points');
                $earnedPoints = (float)$rows->sum('earned_points');

                return [
                    'skill_key' => $skillKey,
                    'skill_label' => $this->getJlptSkillLabel($skillKey),
                    'earned_points' => round($earnedPoints, 2),
                    'total_points' => round($totalPoints, 2),
                    'ratio' => $totalPoints > 0 ? round($earnedPoints / $totalPoints, 4) : 0,
                ];
            })
            ->sortBy(fn (array $item) => ['knowledge' => 1, 'reading' => 2, 'listening' => 3][$item['skill_key']] ?? 99)
            ->values()
            ->all();
    }

    /**
     * Check whether an exam follows a JLPT-like framework.
     *
     * @param object $exam
     *
     * @return bool
     */
    public function isJlptLikeExam(object $exam): bool
    {
        return 'ja' === (string)($exam->language_code ?? '')
            && 'jlpt_like' === (string)($exam->framework_code ?? '');
    }

    /**
     * Resolve one exact section-count combination.
     *
     * @param array<int, string> $sectionCodes
     * @param array<string, int> $sectionCounts
     * @param int $target
     *
     * @return array<int, string>
     */
    public function resolveSectionCombination(array $sectionCodes, array $sectionCounts, int $target): array
    {
        if ($target <= 0) {
            return [];
        }

        $resolved = $this->searchSectionCombination($sectionCodes, $sectionCounts, $target, 0);

        return is_array($resolved) ? $resolved : [];
    }

    /**
     * Check if uploaded file is safe and allowed for exam submission.
     *
     * @param string $ext
     * @param string $mime
     *
     * @return bool
     */
    private function isAllowedExamSubmissionFile(string $ext, string $mime): bool
    {
        if (
            in_array($mime, [
                'text/html',
                'text/javascript',
                'application/javascript',
                'application/x-javascript',
                'application/x-php',
                'text/x-php',
                'image/svg+xml',
                'application/x-executable',
                'application/x-msdownload',
                'application/x-sh',
                'application/x-bat',
                'application/x-msdos-program',
            ], true)
        ) {
            return false;
        }

        $allowedExtensions = [
            'pdf',
            'doc',
            'docx',
            'xls',
            'xlsx',
            'ppt',
            'pptx',
            'txt',
            'zip',
            'rar',
            '7z',
            'png',
            'jpg',
            'jpeg',
            'gif',
            'webp',
            'mp3',
            'wav',
            'ogg',
            'm4a',
            'mp4',
            'webm',
            'mov',
        ];

        if (!in_array($ext, $allowedExtensions, true)) {
            return false;
        }

        $expectedMimes = self::ALLOWED_MIMES_BY_EXTENSION[$ext] ?? [];

        return in_array($mime, $expectedMimes, true);
    }

    /**
     * @param int $attemptId
     * @param string $questionId
     * @param string $content
     *
     * @return string|null
     */
    private function storeDataUriAnswer(int $attemptId, string $questionId, string $content): ?string
    {
        if (1 !== preg_match('/^data:([^;]+);base64,/', $content, $matches)) {
            throw new InvalidArgumentException("Dữ liệu cho câu hỏi #{$questionId} không đúng định dạng base64.");
        }

        $mimeType = strtolower(trim($matches[1]));

        if (
            in_array($mimeType, [
                'text/html',
                'text/javascript',
                'application/javascript',
                'application/x-javascript',
                'application/x-php',
                'text/x-php',
                'image/svg+xml',
                'application/x-executable',
                'application/x-msdownload',
                'application/x-sh',
                'application/x-bat',
                'application/x-msdos-program',
            ], true)
        ) {
            throw new InvalidArgumentException("Loại tệp cho câu hỏi #{$questionId} không được phép tải lên.");
        }

        $extension = $this->guessExtensionFromMimeType($mimeType);

        if ('bin' === $extension && !in_array($mimeType, ['application/octet-stream'], true)) {
            throw new InvalidArgumentException("Định dạng dữ liệu cho câu hỏi #{$questionId} không được hỗ trợ.");
        }

        $payload = base64_decode(substr($content, strpos($content, ',') + 1), true);

        if (false === $payload) {
            throw new InvalidArgumentException("Dữ liệu cho câu hỏi #{$questionId} không hợp lệ.");
        }

        if (strlen($payload) > 26214400) {
            throw new InvalidArgumentException("Dung lượng tệp cho câu hỏi #{$questionId} vượt quá giới hạn 25MB.");
        }

        $prefix = str_starts_with($mimeType, 'audio/') ? 'audio' : 'file';
        $path = "exam/submissions/{$prefix}_{$attemptId}_{$questionId}.{$extension}";

        Storage::disk('r2')->put($path, $payload);

        return Storage::disk('r2')->url($path);
    }

    /**
     * @param string $mimeType
     *
     * @return string
     */
    private function guessExtensionFromMimeType(string $mimeType): string
    {
        return match ($mimeType) {
            'audio/webm' => 'webm',
            'audio/wav', 'audio/x-wav' => 'wav',
            'audio/mp3', 'audio/mpeg' => 'mp3',
            'audio/ogg' => 'ogg',
            'audio/x-m4a', 'audio/m4a', 'audio/mp4', 'audio/aac', 'audio/3gpp' => 'm4a',
            'image/png' => 'png',
            'image/jpeg' => 'jpg',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
            'application/zip' => 'zip',
            'text/plain' => 'txt',
            default => 'bin',
        };
    }

    /**
     * @param int $attemptId
     *
     * @return object|null
     */
    private function loadAttemptParticipantProfile(int $attemptId): ?object
    {
        return DB::table('table_center_exam_attempt AS a')
            ->leftJoin('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->leftJoin('table_center_leads AS l', 'a.lead_id', '=', 'l.id')
            ->where('a.id', $attemptId)
            ->select(
                'a.id',
                'a.submitted_at',
                'a.started_at',
                'a.masv',
                DB::raw("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))), ''), l.ho_ten, a.masv, 'Học viên') AS participant_name")
            )
            ->first();
    }

    /**
     * @param object $exam
     * @param Collection $questions
     * @param array $submittedAnswers
     * @param int|null $attemptId
     * @param Collection|null $sections
     *
     * @return array
     */
    private function buildJlptMondaiRows(
        object $exam,
        Collection $questions,
        array $submittedAnswers,
        ?int $attemptId = null,
        ?Collection $sections = null
    ): array {
        $mondaiStats = $this->collectJlptMondaiStats($exam, $questions, $submittedAnswers, $sections);
        $benchmarkMap = $this->buildJlptMondaiBenchmarkMap($exam, $questions, $attemptId);
        $sectionMondaiIndex = [];

        $rows = collect($mondaiStats)
            ->sortBy([
                ['section_sort_order', 'asc'],
                ['mondai_sort_order', 'asc'],
            ])
            ->values()
            ->map(function (array $row) use (&$sectionMondaiIndex, $benchmarkMap, $exam) {
                $sectionCode = (string)$row['section_code'];
                $sectionMondaiIndex[$sectionCode] = ($sectionMondaiIndex[$sectionCode] ?? 0) + 1;
                $skillKey = $this->resolveJlptSkillKey(
                    $sectionCode,
                    (string)$row['mondai_label'],
                    (int)$row['mondai_sort_order'],
                    (string)($exam->level_code ?? ''),
                    (string)($row['section_skill_code'] ?? ''),
                    (string)($row['section_name'] ?? '')
                );
                $benchmarkCorrect = $benchmarkMap[$row['group_key']]['benchmark_correct_count'] ?? $this->fallbackJlptBenchmarkCorrectCount((int)$row['question_count']);

                $row['skill_key'] = $skillKey;
                $row['skill_label'] = $this->getJlptSkillLabel($skillKey);
                $row['benchmark_correct_count'] = min((int)$row['question_count'], max(1, (int)$benchmarkCorrect));
                $row['needs_focus'] = (int)$row['correct_count'] < (int)$row['benchmark_correct_count'];
                $row['total_points'] = round((float)$row['total_points'], 2);
                $row['earned_points'] = round((float)$row['earned_points'], 2);

                return $row;
            })
            ->all();

        return $rows;
    }

    /**
     * Collect per-mondai answer counts and points without per-question logging.
     *
     * @param object $exam
     * @param Collection $questions
     * @param array $submittedAnswers
     *
     * @return array
     */
    private function collectJlptMondaiStats(object $exam, Collection $questions, array $submittedAnswers, ?Collection $sections = null): array
    {
        $examSections = ($sections ?? $this->loadExamSections((int)$exam->id))->values();
        $sectionOrderMap = $examSections
            ->mapWithKeys(fn ($section, $index) => [trim((string)($section->section_code ?? '')) => $index])
            ->all();
        $genericNames = ['phần thi', 'phần', 'section', ''];
        $sectionNameMap = $examSections
            ->mapWithKeys(function ($section) use ($genericNames) {
                $code = trim((string)($section->section_code ?? ''));
                $name = trim((string)($section->section_name ?? ''));
                $skillCode = trim((string)($section->skill_code ?? ''));

                if ('' === $name || in_array(mb_strtolower($name), $genericNames, true)) {
                    $name = '' !== $skillCode
                        ? $this->getJlptSkillLabel($skillCode)
                        : '';
                }

                return [$code => $name];
            })
            ->filter()
            ->all();
        $mondaiStats = [];

        foreach ($questions as $question) {
            $sectionCode = trim((string)($question->section_code ?? ''));
            $mondaiId = (int)($question->mondai_id ?? 0);
            $mondaiName = trim((string)($question->mondai_name ?? ''));
            $groupKey = $sectionCode . '::' . ($mondaiId > 0 ? 'id_' . $mondaiId : md5($mondaiName));
            $sortOrder = (int)($question->sort_order ?? 0);

            $mondaiSortOrder = $this->extractMondaiSortOrder($mondaiName, $sortOrder);

            if (!isset($mondaiStats[$groupKey])) {
                $mondaiStats[$groupKey] = [
                    'group_key' => $groupKey,
                    'section_code' => $sectionCode,
                    'section_name' => $sectionNameMap[$sectionCode] ?? trim((string)($question->section_name ?? 'Phần thi')),
                    'section_skill_code' => trim((string)($question->section_skill_code ?? '')),
                    'section_sort_order' => $sectionOrderMap[$sectionCode] ?? 999,
                    'mondai_label' => '' !== $mondaiName ? $mondaiName : 'Mondai',
                    'mondai_sort_order' => $mondaiSortOrder,
                    'question_count' => 0,
                    'correct_count' => 0,
                    'total_points' => 0.0,
                    'earned_points' => 0.0,
                ];
            }

            $questionPoints = (float)($question->points ?? 0);
            $isCorrect = $this->isQuestionAnsweredCorrectlyForPresentation($question, $submittedAnswers);

            $mondaiStats[$groupKey]['question_count']++;
            $mondaiStats[$groupKey]['total_points'] += $questionPoints;

            if ($isCorrect) {
                $mondaiStats[$groupKey]['correct_count']++;
                $mondaiStats[$groupKey]['earned_points'] += $questionPoints;
            }
        }

        return $mondaiStats;
    }

    /**
     * Reuse cached sample counts while excluding the current attempt from its benchmark.
     *
     * @param object $exam
     * @param Collection $questions
     * @param int|null $attemptId
     *
     * @return array
     */
    private function buildJlptMondaiBenchmarkMap(object $exam, Collection $questions, ?int $attemptId = null): array
    {
        if (($exam->question_generation_mode ?? 'fixed') !== 'fixed') {
            return [];
        }

        $passScore = (float)($exam->pass_score ?? 0);
        $revision = hash('sha256', serialize([$passScore, $exam->updated_at ?? null, $questions->all()]));
        $cacheKey = KiemTraCuoiHocPhanConstants::JLPT_BENCHMARK_CACHE_PREFIX . (int)$exam->id . ':' . $revision;
        $attemptSamples = Cache::remember(
            $cacheKey,
            KiemTraCuoiHocPhanConstants::JLPT_BENCHMARK_CACHE_SECONDS,
            function () use ($exam, $questions, $passScore): array {
                $samples = [];

                foreach ($this->examRepository->getJlptBenchmarkAttempts((int)$exam->id, $passScore) as $attempt) {
                    $answers = json_decode((string)($attempt->answers ?? '{}'), true);
                    $counts = [];

                    if (is_array($answers)) {
                        foreach ($this->collectJlptMondaiStats($exam, $questions, $answers) as $row) {
                            $counts[$row['group_key']] = (int)$row['correct_count'];
                        }
                    }

                    $samples[(int)$attempt->id] = $counts;
                }

                return $samples;
            }
        );
        $samples = [];
        $selectedSamples = collect($attemptSamples)
            ->reject(fn (array $counts, int $id): bool => $id === $attemptId)
            ->take(KiemTraCuoiHocPhanConstants::JLPT_BENCHMARK_SAMPLE_LIMIT);

        foreach ($selectedSamples as $counts) {
            foreach ($counts as $groupKey => $correctCount) {
                $samples[$groupKey][] = $correctCount;
            }
        }

        $benchmarkMap = [];

        foreach ($samples as $groupKey => $counts) {
            sort($counts);
            $sampleSize = count($counts);
            $benchmarkMap[$groupKey] = [
                'sample_size' => $sampleSize,
                'benchmark_correct_count' => $counts[(int)floor(($sampleSize - 1) / 2)] ?? 0,
            ];
        }

        return $benchmarkMap;
    }

    /**
     * @param object $exam
     * @param Collection|array $mondaiRows
     *
     * @return array
     */
    private function buildJlptSectionSummary(object $exam, Collection|array $mondaiRows, ?Collection $sections = null): array
    {
        $sectionMetaMap = ($sections ?? $this->loadExamSections((int)$exam->id))
            ->mapWithKeys(function ($section) {
                $sectionCode = trim((string)($section->section_code ?? ''));

                if ('' === $sectionCode) {
                    return [];
                }

                return [
                    $sectionCode => [
                        'section_name' => (string)($section->section_name ?? 'Phần thi'),
                        'section_score' => round((float)($section->section_score ?? 0), 2),
                    ],
                ];
            })
            ->all();

        return collect($mondaiRows)
            ->groupBy(fn (array $row) => (string)($row['section_code'] ?? 'general'))
            ->map(function (Collection $rows, string $sectionCode) use ($sectionMetaMap) {
                $firstRow = $rows->first() ?? [];
                $configuredSection = $sectionMetaMap[$sectionCode] ?? [];
                $configuredTotal = (float)($configuredSection['section_score'] ?? 0);

                return [
                    'section_code' => $sectionCode,
                    'section_name' => (string)($configuredSection['section_name'] ?? ($firstRow['section_name'] ?? 'Phần thi')),
                    'earned_points' => round((float)$rows->sum('earned_points'), 2),
                    'total_points' => $configuredTotal > 0
                        ? $configuredTotal
                        : round((float)$rows->sum('total_points'), 2),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @param object $exam
     * @param object $result
     * @param int|null $attemptId
     *
     * @return array
     */
    private function buildJlptPrediction(object $exam, object $result, ?int $attemptId = null): array
    {
        $currentScore = (float)($result->score_percent ?? $result->score ?? 0);
        $query = DB::table('table_center_exam_attempt')
            ->where('exam_id', (int)$exam->id)
            ->whereIn('status', ['submitted', 'graded'])
            ->when($attemptId, fn ($builder) => $builder->where('id', '!=', $attemptId));
        $allAttempts = $query->get(['score']);

        $bandSize = 5;
        $sample = collect();

        while ($bandSize <= 20 && $sample->count() < 12) {
            $sample = $allAttempts->filter(function ($attempt) use ($currentScore, $bandSize) {
                return abs((float)($attempt->score ?? 0) - $currentScore) <= $bandSize;
            })->values();
            $bandSize += 5;
        }

        if ($sample->isEmpty()) {
            $sample = $allAttempts->values();
        }

        $sampleSize = $sample->count();
        $passScore = (float)($exam->pass_score ?? 0);
        $estimatedPercent = $sampleSize > 0
            ? (int)round(($sample->filter(fn ($attempt) => (float)($attempt->score ?? 0) >= $passScore)->count() / $sampleSize) * 100)
            : (int)round(min(95, max(5, $currentScore)));
        $failedSectionPenalty = min(20, count((array)($result->failed_sections ?? [])) * 6);
        $estimatedPercent = max(5, min(95, $estimatedPercent - $failedSectionPenalty));

        return [
            'estimated_percent' => $estimatedPercent,
            'sample_size' => $sampleSize,
            'is_historical' => $sampleSize > 0,
        ];
    }

    /**
     * @param object $result
     * @param array $prediction
     * @param array $skillSummary
     *
     * @return array
     */
    private function buildJlptStatus(object $result, array $prediction, array $skillSummary): array
    {
        if ((bool)($result->is_pending_manual_grading ?? false)) {
            return [
                'label' => 'Chờ chấm',
                'tone' => 'wait',
                'summary' => 'Bài làm đang chờ hoàn tất chấm điểm.',
            ];
        }

        if (true === ($result->is_passed ?? null)) {
            return [
                'label' => 'An toàn',
                'tone' => 'safe',
                'summary' => 'Điểm hiện tại đã đáp ứng ngưỡng đạt của đề.',
            ];
        }

        $lowestSkillRatio = collect($skillSummary)->min('ratio') ?? 0;
        $predictionPercent = (int)($prediction['estimated_percent'] ?? 0);

        if ($predictionPercent < 40 || $lowestSkillRatio < 0.25) {
            return [
                'label' => 'SOS',
                'tone' => 'danger',
                'summary' => 'Bạn đang ở nhóm điểm cần ưu tiên luyện tập thêm.',
            ];
        }

        return [
            'label' => 'Cảnh báo',
            'tone' => 'warn',
            'summary' => 'Bạn đang ở gần ngưỡng đạt nhưng vẫn còn phần cần bù đắp.',
        ];
    }

    /**
     * @param array $skillSummary
     *
     * @return array
     */
    private function buildJlptRecommendations(array $skillSummary): array
    {
        $weakSkills = collect($skillSummary)
            ->sortBy('ratio')
            ->take(2)
            ->values();
        $focusLabels = $weakSkills->pluck('skill_label')->all();
        $tips = [];

        foreach ($weakSkills as $skill) {
            switch ($skill['skill_key']) {
                case 'knowledge':
                    $tips[] = 'Tăng thời gian học KJ - TV - NP và ôn lại các mẫu thường sai.';
                    $tips[] = 'Mỗi mục từ vựng hoặc ngữ pháp nên học kèm 1 - 2 ví dụ sử dụng thực tế.';
                    break;
                case 'reading':
                    $tips[] = 'Tăng thời gian luyện đọc hiểu và bấm giờ để quen tốc độ khi thi.';
                    $tips[] = 'Sau mỗi bài đọc, phân tích kỹ vì sao đáp án đúng và các đáp án còn lại sai.';
                    break;
                case 'listening':
                    $tips[] = 'Luyện nghe ngắn theo từng mondai, nghe lại và ghi chú từ khóa quan trọng.';
                    $tips[] = 'Tập phản xạ với tốc độ đề thật bằng các bài nghe bấm giờ và nghe lặp lại.';
                    break;
            }
        }

        return [
            'focus_labels' => array_values(array_unique(array_filter($focusLabels))),
            'study_tips' => array_values(array_unique($tips)),
        ];
    }

    /**
     * @param object $result
     * @param array $skillSummary
     *
     * @return array
     */
    private function buildJlptSafeRequirements(object $result, array $skillSummary): array
    {
        $requirements = [];
        $passPoints = (float)($result->pass_points ?? 0);

        if ($passPoints > 0) {
            $requirements[] = 'Tổng điểm >= ' . rtrim(rtrim(number_format($passPoints, 2, '.', ''), '0'), '.') . 'đ';
        }

        foreach ((array)($result->section_results ?? []) as $section) {
            $requiredPoints = (float)($section['required_points'] ?? 0);
            $sectionTotalPoints = (float)($section['total_points'] ?? $section['section_score'] ?? 0);

            if (($section['is_applicable'] ?? false) && $requiredPoints > 0 && $sectionTotalPoints > 0) {
                $requirements[] = ($section['section_name'] ?? 'Phần thi')
                    . ': đạt tối thiểu '
                    . rtrim(rtrim(number_format($requiredPoints, 2, '.', ''), '0'), '.')
                    . '/'
                    . rtrim(rtrim(number_format($sectionTotalPoints, 2, '.', ''), '0'), '.')
                    . ' điểm';
                continue;
            }

            $required = (int)($section['required_correct_count'] ?? 0);
            $total = (int)($section['objective_question_count'] ?? 0);

            if (($section['is_applicable'] ?? false) && $required > 0 && $total > 0) {
                $requirements[] = ($section['section_name'] ?? 'Phần thi') . ': đạt ít nhất ' . $required . '/' . $total . ' câu đúng';
            }
        }

        if (empty($requirements)) {
            foreach ($skillSummary as $skill) {
                $requirements[] = $skill['skill_label'] . ': cải thiện thêm để vượt ngưỡng an toàn.';
            }
        }

        return $requirements;
    }

    /**
     * @param string $mondaiName
     * @param int $fallbackSortOrder
     *
     * @return int
     */
    private function extractMondaiSortOrder(string $mondaiName, int $fallbackSortOrder): int
    {
        if (preg_match('/(\d+)/', $mondaiName, $matches)) {
            return (int)$matches[1];
        }

        return max(1, $fallbackSortOrder);
    }

    /**
     * @param int $questionCount
     *
     * @return int
     */
    private function fallbackJlptBenchmarkCorrectCount(int $questionCount): int
    {
        return max(1, min($questionCount, (int)ceil($questionCount * 0.6)));
    }

    /**
     * @param string $skillKey
     *
     * @return string
     */
    private function getJlptSkillLabel(string $skillKey): string
    {
        return match ($skillKey) {
            'reading' => 'Đọc hiểu',
            'listening' => 'Nghe hiểu',
            default => 'Kiến thức ngôn ngữ',
        };
    }

    /**
     * Determine whether one selected answer is correct for a question.
     *
     * @param object $question
     * @param mixed $selected
     *
     * @return bool
     */
    private function isQuestionAnswerCorrect(object $question, mixed $selected): bool
    {
        return $this->outcomeService->isQuestionAnswerCorrect($question, $selected);
    }

    /**
     * @param object $question
     * @param array $submittedAnswers
     *
     * @return bool
     */
    private function isQuestionAnsweredCorrectlyForPresentation(object $question, array $submittedAnswers): bool
    {
        $selected = $submittedAnswers[$question->id] ?? $submittedAnswers[(string)$question->id] ?? null;

        if (null === $selected || '' === $selected || [] === $selected) {
            return false;
        }

        return $this->isQuestionAnswerCorrect($question, $selected);
    }

    /**
     * Search for a matching section-count combination.
     *
     * @param array<int, string> $sectionCodes
     * @param array<string, int> $sectionCounts
     * @param int $target
     * @param int $index
     *
     * @return array<int, string>|null
     */
    private function searchSectionCombination(array $sectionCodes, array $sectionCounts, int $target, int $index): ?array
    {
        if (0 === $target) {
            return [];
        }

        if ($target < 0 || $index >= count($sectionCodes)) {
            return null;
        }

        $sectionCode = $sectionCodes[$index];
        $count = (int)($sectionCounts[$sectionCode] ?? 0);

        if ($count > 0) {
            $withCurrent = $this->searchSectionCombination($sectionCodes, $sectionCounts, $target - $count, $index + 1);

            if (is_array($withCurrent)) {
                array_unshift($withCurrent, $sectionCode);

                return $withCurrent;
            }
        }

        return $this->searchSectionCombination($sectionCodes, $sectionCounts, $target, $index + 1);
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

    /**
     * Fallback query for exam sections when not supplied by caller.
     *
     * @param int $examId
     *
     * @return Collection
     */
    private function loadExamSections(int $examId): Collection
    {
        try {
            return DB::table('table_center_exam_section')
                ->where('exam_id', $examId)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        } catch (Throwable $e) {
            return collect();
        }
    }
}
