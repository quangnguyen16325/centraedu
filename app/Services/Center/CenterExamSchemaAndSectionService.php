<?php

namespace App\Services\Center;

use App\Common\Constant;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Entity\Center\CenterExam;
use App\Repository\Center\ExamRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class CenterExamSchemaAndSectionService
{
    private ?bool $hasQuestionSectionColumnCache = null;
    private ?bool $hasQuestionParentColumnCache = null;
    private ?bool $hasExamSectionTableCache = null;
    private array $sectionsCache = [];
    public const DISPLAY_ONLY_TYPES = ['group_header'];
    public const PUBLIC_PRACTICE_MODES = CenterExam::PUBLIC_PRACTICE_MODES;
    public const DEFAULT_PUBLIC_PRACTICE_MODE = CenterExam::DEFAULT_PUBLIC_PRACTICE_MODE;
    public const EXPLANATION_VISIBILITY_MODES = CenterExam::EXPLANATION_VISIBILITY_MODES;
    public const DEFAULT_EXPLANATION_VISIBILITY_MODE = CenterExam::DEFAULT_EXPLANATION_VISIBILITY_MODE;
    public const DEFAULT_AUDIO_SEEK_LOCK_ENABLED = false;
    public const DEFAULT_AUDIO_MAX_PLAYS = 0;
    private const JLPT_PASS_POINTS = KiemTraCuoiHocPhanConstants::JLPT_PASS_POINTS;
    private const JLPT_SECTION_MIN_POINTS = KiemTraCuoiHocPhanConstants::JLPT_SECTION_MIN_POINTS;

    public function __construct(
        private readonly CenterExamJlptResultService $jlptResultService,
        private readonly JftExamService $jftExamService
    ) {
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
        return DB::table('table_center_exam AS e')
            ->leftJoin('table_center_lophocphan AS clhp', 'e.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_category AS cat', 'e.category_id', '=', 'cat.id')
            ->where('e.id', $id)
            ->select('e.*', 'clhp.ten_lop', 'clhp.ma_lop', 'cat.ten AS category_name')
            ->first();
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
        if (null === $this->hasExamSectionTableCache) {
            $this->hasExamSectionTableCache = $this->hasTableWithCache('table_center_exam_section');
        }

        if (!$this->hasExamSectionTableCache) {
            return collect();
        }

        if (!isset($this->sectionsCache[$examId])) {
            $cacheKey = ExamRepository::publishedSectionsCacheKey($examId);
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                $this->sectionsCache[$examId] = collect($cached)
                    ->map(static fn (array $row): object => (object)$row);
            } else {
                $sections = DB::table('table_center_exam_section')
                    ->where('exam_id', $examId)
                    ->orderBy('sort_order')
                    ->get();

                Cache::put(
                    $cacheKey,
                    $sections->map(static fn (object $row): array => (array)$row)->values()->all(),
                    ExamRepository::CACHE_TTL_SECONDS
                );

                $this->sectionsCache[$examId] = $sections;
            }
        }

        return $this->sectionsCache[$examId];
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
        if (null === $this->hasExamSectionTableCache) {
            $this->hasExamSectionTableCache = DB::getSchemaBuilder()->hasTable('table_center_exam_section');
        }

        if (!$this->hasExamSectionTableCache) {
            return;
        }

        $missingIds = array_values(array_filter(
            array_unique(array_map('intval', $examIds)),
            fn (int $examId) => $examId > 0 && !isset($this->sectionsCache[$examId])
        ));

        if (empty($missingIds)) {
            return;
        }

        $grouped = DB::table('table_center_exam_section')
            ->whereIn('exam_id', $missingIds)
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn (object $row) => (int)$row->exam_id);

        foreach ($missingIds as $examId) {
            $this->sectionsCache[$examId] = $grouped->get($examId, collect());
        }
    }

    public function normalizeChildrenPayload(mixed $children): array
    {
        if (!is_array($children)) {
            return [];
        }

        return collect($children)
            ->filter(function ($child) {
                if (!is_array($child)) {
                    return false;
                }

                if ('' !== trim((string)($child['content'] ?? ''))) {
                    return true;
                }

                return is_array($child['answers'] ?? null) && count($child['answers']) > 0;
            })
            ->map(function (array $child) {
                return [
                    'content' => (string)($child['content'] ?? ''),
                    'type' => (string)($child['type'] ?? 'single'),
                    'explanation' => $child['explanation'] ?? null,
                    'points' => $this->normalizeQuestionPointValue($child['points'] ?? null),
                    'points_locked' => $this->normalizeBooleanValue($child['points_locked'] ?? false),
                    'options_json' => $child['options_json'] ?? null,
                    'answers' => collect($child['answers'] ?? [])
                        ->filter(fn ($answer) => is_array($answer) && array_key_exists('content', $answer))
                        ->map(fn ($answer) => [
                            'content' => (string)($answer['content'] ?? ''),
                            'match_content' => $answer['match_content'] ?? null,
                            'is_correct' => !empty($answer['is_correct']) ? 1 : 0,
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->values()
            ->all();
    }

    public function questionUsesNestedChildren(string $questionType, array $children): bool
    {
        return in_array(strtoupper(trim($questionType)), ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)
            && !empty($children)
            && $this->hasQuestionParentColumn();
    }

    public function resolveNestedChildPoints(?object $exam, ?array $sectionAllocation, ?string $sectionCode, array $children, float $fallbackPoints): float
    {
        if (empty($children)) {
            return $fallbackPoints;
        }

        if ($exam && DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            $hasMondais = DB::table('table_center_exam_mondai')->where('exam_id', $exam->id)->exists();

            if ($hasMondais) {
                return $fallbackPoints;
            }
        }

        return $this->resolveQuestionPoints(
            $exam,
            $sectionAllocation,
            $sectionCode,
            (string)($children[0]['type'] ?? 'single')
        );
    }

    /**
     * @param mixed $optionsJson
     *
     * @return array
     */
    public function decodeOptionsJson(mixed $optionsJson): array
    {
        if (is_array($optionsJson)) {
            return $optionsJson;
        }

        if (!is_string($optionsJson) || '' === trim($optionsJson)) {
            return [];
        }

        $decoded = json_decode($optionsJson, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Filter one question list down to the items that students actually answer.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    public function filterScorableAttemptQuestions(Collection $questions): Collection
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
     * @return bool
     */
    public function hasQuestionSectionColumn(): bool
    {
        if (null !== $this->hasQuestionSectionColumnCache) {
            return $this->hasQuestionSectionColumnCache;
        }

        $this->hasQuestionSectionColumnCache = $this->hasColumnWithCacheAndFallback('table_center_exam_question', 'section_code');

        return $this->hasQuestionSectionColumnCache;
    }

    /**
     * @return bool
     */
    public function hasQuestionParentColumn(): bool
    {
        if (null !== $this->hasQuestionParentColumnCache) {
            return $this->hasQuestionParentColumnCache;
        }

        $this->hasQuestionParentColumnCache = $this->hasColumnWithCacheAndFallback('table_center_exam_question', 'parent_id');

        return $this->hasQuestionParentColumnCache;
    }

    /**
     * Check if a table exists, caching only positive results.
     *
     * @param string $table
     *
     * @return bool
     */
    public function hasTableWithCache(string $table): bool
    {
        $cacheKey = "schema_has_table_{$table}";

        try {
            if (Cache::get($cacheKey)) {
                return true;
            }

            $exists = DB::getSchemaBuilder()->hasTable($table);

            if ($exists) {
                Cache::put($cacheKey, true, 86400);
            }

            return $exists;
        } catch (Throwable $e) {
            return DB::getSchemaBuilder()->hasTable($table);
        }
    }

    /**
     * Check if a table has a specific column with caching and fallback.
     *
     * @param string $table
     * @param string $column
     *
     * @return bool
     */
    public function hasColumnWithCacheAndFallback(string $table, string $column): bool
    {
        $cacheKey = "schema_{$table}_has_{$column}";

        try {
            return (bool)Cache::remember(
                $cacheKey,
                86400,
                function () use ($table, $column) {
                    try {
                        return DB::getSchemaBuilder()->hasTable($table)
                            && DB::getSchemaBuilder()->hasColumn($table, $column);
                    } catch (Throwable $e) {
                        return true;
                    }
                }
            );
        } catch (Throwable $e) {
            return true;
        }
    }

    /**
     * @param array $payload
     * @param string|null $sectionCode
     *
     * @return array
     */
    public function withQuestionSectionCode(array $payload, ?string $sectionCode): array
    {
        if (!$this->hasQuestionSectionColumn()) {
            return $payload;
        }

        $payload['section_code'] = $sectionCode;

        return $payload;
    }

    /**
     * @param array $payload
     * @param int|null $parentId
     *
     * @return array
     */
    public function withQuestionParentId(array $payload, ?int $parentId): array
    {
        if (!$this->hasQuestionParentColumn()) {
            return $payload;
        }

        $payload['parent_id'] = $parentId;

        return $payload;
    }

    /**
     * @param int|null $questionId
     *
     * @return int[]
     */
    public function expandIgnoredQuestionIds(?int $questionId): array
    {
        if (!$questionId) {
            return [];
        }

        $ignoredIds = [$questionId];

        if ($this->hasQuestionParentColumn()) {
            $childIds = DB::table('table_center_exam_question')
                ->where('parent_id', $questionId)
                ->pluck('id')
                ->map(fn ($id) => (int)$id)
                ->all();

            $ignoredIds = array_merge($ignoredIds, $childIds);
        }

        return array_values(array_unique($ignoredIds));
    }

    /**
     * @param Collection $questions
     *
     * @return int[]
     */
    public function collectNestedStructuralParentIds(Collection $questions): array
    {
        if (!$this->hasQuestionParentColumn()) {
            return [];
        }

        $childCounts = $questions
            ->filter(fn ($question) => !empty($question->parent_id))
            ->countBy(fn ($question) => (int)$question->parent_id);

        return $questions
            ->filter(function ($question) use ($childCounts) {
                return in_array(strtoupper(trim((string)($question->type ?? ''))), ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)
                    && (int)($childCounts[(int)$question->id] ?? 0) > 0;
            })
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->values()
            ->all();
    }

    /**
     * @param Collection $questions
     *
     * @return Collection
     */
    public function filterCountableQuestions(Collection $questions): Collection
    {
        $nestedStructuralParentIds = array_flip($this->collectNestedStructuralParentIds($questions));

        return $questions
            ->filter(function ($question) use ($nestedStructuralParentIds) {
                if ($this->isDisplayOnlyQuestionType((string)($question->type ?? ''))) {
                    return false;
                }

                return !isset($nestedStructuralParentIds[(int)$question->id]);
            })
            ->values();
    }

    /**
     * @param mixed $value
     *
     * @return float|null
     */
    public function normalizeQuestionPointValue(mixed $value): ?float
    {
        if (null === $value) {
            return null;
        }

        if (is_string($value) && '' === trim($value)) {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        return round(max(0, (float)$value), 4);
    }

    /**
     * @param mixed $value
     *
     * @return bool
     */
    public function normalizeBooleanValue(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return 1 === (int)$value;
        }

        if (is_string($value)) {
            return in_array(strtolower(trim($value)), ['1', 'true', 'on', 'yes'], true);
        }

        return false;
    }

    /**
     * @param mixed $question
     *
     * @return bool
     */
    public function isNestedChildPointLocked(mixed $question): bool
    {
        if (is_array($question)) {
            if (array_key_exists('points_locked', $question)) {
                return $this->normalizeBooleanValue($question['points_locked']);
            }

            $optionsJson = $question['options_json'] ?? null;
        } else {
            if (isset($question->points_locked)) {
                return $this->normalizeBooleanValue($question->points_locked);
            }

            $optionsJson = $question->options_json ?? null;
        }

        $options = $this->decodeOptionsJson($optionsJson);

        return $this->normalizeBooleanValue($options['points_locked'] ?? false);
    }

    /**
     * @param int $examId
     * @param object|null $exam
     * @param string $questionType
     * @param int|null $ignoreQuestionId
     * @param int $requiredUnits
     *
     * @return bool
     */
    public function fitsLegacyQuestionLimit(int $examId, ?object $exam, string $questionType, ?int $ignoreQuestionId = null, int $requiredUnits = 1): bool
    {
        if (!$exam) {
            return false;
        }

        $isManual = 'manual' === $this->questionBucketForType($questionType);
        $ignoredIds = $this->expandIgnoredQuestionIds($ignoreQuestionId);
        $currentCountQuery = DB::table('table_center_exam_question')
            ->where('exam_id', $examId);

        if (!empty($ignoredIds)) {
            $currentCountQuery->whereNotIn('id', $ignoredIds);
        }

        if ($this->hasQuestionParentColumn()) {
            $currentCountQuery->addSelect('id', 'type', 'parent_id');
        } else {
            $currentCountQuery->addSelect('id', 'type')
                ->selectRaw('NULL AS parent_id');
        }

        $currentQuestions = $this->filterCountableQuestions($currentCountQuery->get());

        if ($isManual) {
            $currentCount = $currentQuestions
                ->filter(fn ($question) => 'manual' === $this->questionBucketForType((string)($question->type ?? '')))
                ->count();
            $limit = (int)($exam->essay_count ?? 0);
        } else {
            $currentCount = $currentQuestions
                ->filter(fn ($question) => 'manual' !== $this->questionBucketForType((string)($question->type ?? '')))
                ->count();
            $limit = (int)($exam->mc_count ?? 0);
        }

        if ($limit <= 0) {
            return true;
        }

        return ($currentCount + max(1, $requiredUnits)) <= $limit;
    }

    /**
     * @param string $questionType
     *
     * @return string
     */
    public function questionBucketForType(string $questionType): string
    {
        if ($this->isDisplayOnlyQuestionType($questionType)) {
            return 'display';
        }

        return in_array($this->normalizeQuestionTypeKey($questionType), ['SHORT_ANSWER', 'LONG_ANSWER', 'GHI_AM', 'TAI_FILE', 'VIDEO'], true)
            ? 'manual'
            : 'objective';
    }

    /**
     * @param string $questionType
     *
     * @return string
     */
    public function normalizeQuestionTypeKey(string $questionType): string
    {
        $type = strtoupper(trim($questionType));

        return match ($type) {
            'TRAC_NGHIEM', 'CHON_MOT', 'TN1', '1_LUA_CHON', 'SINGLE' => 'SINGLE',
            'TRUE_FALSE', 'DUNG_SAI' => 'DUNG_SAI',
            'CHON_NHIEU', 'TN2', 'NHIEU_LUA_CHON', 'MULTIPLE' => 'MULTIPLE',
            'NOI', 'MATCHING' => 'MATCHING',
            'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU', 'SHORT_ANSWER', 'TU_LUAN_NGAN' => 'SHORT_ANSWER',
            'TL_DAI', 'DICH_DOAN', 'LONG_ANSWER', 'ESSAY', 'TU_LUAN', 'TU_LUAN_DAI' => 'LONG_ANSWER',
            'GROUP_HEADER' => 'GROUP_HEADER',
            default => $type,
        };
    }

    /**
     * @param object|null $exam
     * @param array|null $sectionAllocation
     * @param string|null $sectionCode
     * @param string $questionType
     *
     * @return float
     */
    public function resolveQuestionPoints(?object $exam, ?array $sectionAllocation, ?string $sectionCode, string $questionType): float
    {
        if ($this->isDisplayOnlyQuestionType($questionType)) {
            return 0.0;
        }

        if (null !== $sectionAllocation && $sectionCode) {
            foreach ($sectionAllocation['sections'] as $section) {
                if (($section['section_code'] ?? null) !== $sectionCode) {
                    continue;
                }

                $questionCount = max(1, (int)($section['question_count'] ?? 0));

                return round((float)($section['section_score'] ?? 0) / $questionCount, 4);
            }
        }

        if (!$exam) {
            return 1.0;
        }

        if ('manual' === $this->questionBucketForType($questionType)) {
            return $exam->essay_count > 0 ? round((float)$exam->essay_score / $exam->essay_count, 4) : 0.0;
        }

        return $exam->mc_count > 0 ? round((float)$exam->multiple_choice_score / $exam->mc_count, 4) : 0.0;
    }

    /**
     * @param string $questionType
     *
     * @return bool
     */
    public function isDisplayOnlyQuestionType(string $questionType): bool
    {
        return in_array(strtolower(trim($questionType)), self::DISPLAY_ONLY_TYPES, true);
    }

    /**
     * Merge exam config payload with overrides.
     *
     * @param mixed $configJson
     * @param array $overrides
     *
     * @return string
     */
    public function mergeExamConfig(mixed $configJson, array $overrides): string
    {
        return json_encode(
            array_merge($this->decodeExamConfig($configJson), $overrides),
            JSON_UNESCAPED_UNICODE
        );
    }

    /**
     * Normalize public practice mode value.
     *
     * @param mixed $mode
     *
     * @return string
     */
    public function normalizePublicPracticeMode(mixed $mode): string
    {
        if (!is_string($mode) || !in_array($mode, self::PUBLIC_PRACTICE_MODES, true)) {
            return self::DEFAULT_PUBLIC_PRACTICE_MODE;
        }

        return $mode;
    }

    /**
     * Normalize explanation visibility mode value.
     *
     * @param mixed $mode
     *
     * @return string
     */
    public function normalizeExplanationVisibilityMode(mixed $mode): string
    {
        if (!is_string($mode) || !in_array($mode, self::EXPLANATION_VISIBILITY_MODES, true)) {
            return self::DEFAULT_EXPLANATION_VISIBILITY_MODE;
        }

        return $mode;
    }

    /**
     * Normalize exam audio seek lock flag.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function normalizeAudioSeekLockEnabled(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return 1 === (int)$value;
        }

        if (is_string($value)) {
            return in_array(Str::lower(trim($value)), ['1', 'true', 'on', 'yes'], true);
        }

        return self::DEFAULT_AUDIO_SEEK_LOCK_ENABLED;
    }

    /**
     * Normalize exam audio max plays limit.
     *
     * @param mixed $value
     *
     * @return int
     */
    public function normalizeAudioMaxPlays(mixed $value): int
    {
        if (null === $value || '' === $value) {
            return self::DEFAULT_AUDIO_MAX_PLAYS;
        }

        return max(0, min(20, (int)$value));
    }

    /**
     * Normalize the total pass points for one exam.
     *
     * @param mixed $passPoints
     * @param mixed $passPercent
     * @param float $totalScore
     *
     * @return float
     */
    public function normalizeExamPassPoints(mixed $passPoints, mixed $passPercent, float $totalScore): float
    {
        $normalizedTotal = round(max(0, $totalScore), 2);

        if ($normalizedTotal <= 0) {
            return 0.0;
        }

        if (null !== $passPoints && '' !== $passPoints) {
            return round(min($normalizedTotal, max(0, (float)$passPoints)), 2);
        }

        $percent = max(0, min(100, (float)$passPercent));

        return round(($normalizedTotal * $percent) / 100, 2);
    }

    /**
     * Resolve JLPT pass and sectional minimum-score standards.
     *
     * @param array $data
     *
     * @return array
     */
    public function resolveJlptStandards(array $data): array
    {
        if (
            ($data['exam_mode'] ?? null) !== 'language_exam'
            || ($data['language_code'] ?? null) !== 'ja'
            || ($data['framework_code'] ?? null) !== 'jlpt_like'
        ) {
            return [];
        }

        $levelCode = Str::lower((string)($data['level_code'] ?? ''));
        $passPoints = self::JLPT_PASS_POINTS[$levelCode] ?? null;
        $minimumSections = self::JLPT_SECTION_MIN_POINTS[$levelCode] ?? null;

        if (null === $passPoints || null === $minimumSections) {
            return [];
        }

        return [
            'level_code' => $levelCode,
            'total_score' => Constant::JLPT_TOTAL_SCORE,
            'pass_points' => $passPoints,
            'minimum_sections' => $minimumSections,
        ];
    }

    /**
     * Convert one pass-point threshold to percentage.
     *
     * @param float $passPoints
     * @param float $totalScore
     *
     * @return float
     */
    public function convertPassPointsToPercent(float $passPoints, float $totalScore): float
    {
        $normalizedTotal = round(max(0, $totalScore), 2);

        if ($normalizedTotal <= 0) {
            return 0.0;
        }

        return round((max(0, $passPoints) / $normalizedTotal) * 100, 2);
    }

    /**
     * Clear exam sections cache.
     *
     * @param int|null $examId
     *
     * @return void
     */
    public function clearSectionsCache(?int $examId = null): void
    {
        if (null === $examId) {
            $this->sectionsCache = [];
        } else {
            unset($this->sectionsCache[$examId]);
            ExamRepository::forgetExamCache($examId);
        }
    }

    /**
     * Validate the selected prompt language without replacing the source content.
     *
     * @param object $exam
     * @param string|null $sectionCode
     * @param array $data
     *
     * @return array
     */
    public function resolveJftPrompt(object $exam, ?string $sectionCode, array $data): array
    {
        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE !== ($exam->framework_code ?? null)) {
            return $data;
        }

        $section = $this->getSections((int)$exam->id)->firstWhere('section_code', $sectionCode);
        $this->jftExamService->prompt(
            $data['content_translations_json'] ?? null,
            $section->prompt_language_code ?? null,
            (string)($data['content'] ?? ''),
            (string)($data['source_id'] ?? 'mới')
        );

        return $data;
    }

    /**
     * Resolve JLPT standards from persisted exam metadata.
     *
     * @param object $exam
     *
     * @return array
     */
    private function resolveJlptStandardsForExam(object $exam): array
    {
        if (!$this->jlptResultService->isJlptLikeExam($exam)) {
            return [];
        }

        $config = $this->decodeExamConfig($exam->config_json ?? null);
        $storedStandards = $config['jlpt_scoring'] ?? null;

        if (is_array($storedStandards) && !empty($storedStandards['minimum_sections'])) {
            return $storedStandards;
        }

        return $this->resolveJlptStandards([
            'exam_mode' => 'language_exam',
            'language_code' => 'ja',
            'framework_code' => 'jlpt_like',
            'level_code' => $exam->level_code ?? null,
        ]);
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
}
