<?php

namespace App\Services\Center;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CenterExamSectionRulesService
{
    private const OBJECTIVE_QUESTION_TYPES = [
        'CHON_MOT',
        'CHON_NHIEU',
        'DUNG_SAI',
        'CHON_HINH_ANH',
        'NOI',
        'DIEN_KHYET',
        'KEO_THA',
        'KEO_THA_CHU',
        'CHON_TU_DROP',
        'VUNG_NONG',
        'AUDIO_CHON_TRANH',
        'AUDIO_TRAC_NGHIEM',
        'DOC_DOAN_TRAC_NGHIEM',
    ];

    private const MANUAL_QUESTION_TYPES = [
        'TL_NGAN',
        'TL_DAI',
        'DICH_CAU',
        'DICH_DOAN',
        'VIET_LAI_CAU',
        'TAI_FILE',
        'GHI_AM',
        'VIDEO',
        'ESSAY',
        'SHORT_ANSWER',
        'LONG_ANSWER',
    ];

    private const LANGUAGE_FRAMEWORK_MAP = [
        'en' => ['internal_standard', 'custom', 'toeic_like'],
        'ja' => ['internal_standard', 'custom', 'jlpt_like', 'jft_like'],
        'ko' => ['internal_standard', 'custom', 'topik_like'],
        'zh' => ['internal_standard', 'custom', 'hsk_like'],
    ];

    private const GENERIC_FRAMEWORK_MAP = [
        'basic_quiz' => ['basic_quiz', 'practice_set', 'custom'],
        'standard_exam' => ['standard_exam', 'internal_standard', 'custom'],
        'advanced_custom' => ['advanced_custom', 'custom', 'internal_standard'],
    ];

    public function __construct(
        private readonly CenterExamLanguageFrameworkService $languageFrameworkService
    ) {
    }

    /**
     * Check whether two random selection source definitions refer to the same source.
     *
     * @param array $left
     * @param array $right
     *
     * @return bool
     */
    public function isSameRandomSelectionSource(array $left, array $right): bool
    {
        $leftType = ($left['type'] ?? 'category') === 'group' ? 'group' : 'category';
        $rightType = ($right['type'] ?? 'category') === 'group' ? 'group' : 'category';

        if ($leftType !== $rightType) {
            return false;
        }

        if ('group' === $leftType) {
            return (int)($left['group_id'] ?? 0) === (int)($right['group_id'] ?? 0);
        }

        return (int)($left['category_id'] ?? 0) === (int)($right['category_id'] ?? 0);
    }

    /**
     * Normalize random selection rules for an exam section.
     *
     * @param mixed $rawRules
     *
     * @return array
     */
    public function normalizeSectionSelectionRules(mixed $rawRules): array
    {
        if (!is_array($rawRules)) {
            return [];
        }

        $rules = $rawRules;
        $hasExplicitSources = array_key_exists('sources', $rules);

        $sources = collect($rules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source))
            ->map(function (array $source): array {
                $requestedTotal = max(0, (int)($source['requested_total'] ?? ($source['count'] ?? 0)));
                $difficultyQuota = is_array($source['difficulty_quota'] ?? null)
                    ? [
                        'de' => max(0, (int)($source['difficulty_quota']['de'] ?? 0)),
                        'trung_binh' => max(0, (int)($source['difficulty_quota']['trung_binh'] ?? 0)),
                        'kho' => max(0, (int)($source['difficulty_quota']['kho'] ?? 0)),
                    ]
                    : null;

                $type = ($source['type'] ?? 'category') === 'group' ? 'group' : 'category';
                $mondaiPointsPerQuestion = $source['mondai_points_per_question'] ?? null;

                return [
                    'type' => $type,
                    'category_id' => 'category' === $type ? max(0, (int)($source['category_id'] ?? 0)) : 0,
                    'group_id' => 'group' === $type ? max(0, (int)($source['group_id'] ?? 0)) : 0,
                    'group_name' => 'group' === $type ? (trim((string)($source['group_name'] ?? '')) ?: null) : null,
                    'mondai_id' => max(0, (int)($source['mondai_id'] ?? 0)),
                    'mondai_code' => trim((string)($source['mondai_code'] ?? '')) ?: null,
                    'mondai_name' => trim((string)($source['mondai_name'] ?? '')) ?: null,
                    'mondai_instructions' => trim((string)($source['mondai_instructions'] ?? '')) ?: null,
                    'mondai_question_count' => max(0, (int)($source['mondai_question_count'] ?? 0)),
                    'mondai_points_per_question' => null !== $mondaiPointsPerQuestion && '' !== $mondaiPointsPerQuestion
                        ? (float)$mondaiPointsPerQuestion
                        : null,
                    'count' => $requestedTotal,
                    'requested_total' => $requestedTotal,
                    'difficulty_quota' => $difficultyQuota,
                ];
            })
            ->filter(function (array $source): bool {
                if ('group' === ($source['type'] ?? 'category')) {
                    return ($source['group_id'] ?? 0) > 0;
                }

                return ($source['category_id'] ?? 0) > 0;
            })
            ->values()
            ->all();

        if (empty($sources) && !$hasExplicitSources) {
            $requestedTotal = max(0, (int)($rules['requested_total'] ?? 0));

            $categorySources = collect($rules['source_category_ids'] ?? [])
                ->map(fn ($categoryId) => max(0, (int)$categoryId))
                ->filter(fn ($categoryId) => $categoryId > 0)
                ->values()
                ->map(fn (int $categoryId, int $index): array => [
                    'type' => 'category',
                    'category_id' => $categoryId,
                    'group_id' => 0,
                    'group_name' => null,
                    'mondai_id' => 0,
                    'mondai_code' => null,
                    'mondai_name' => null,
                    'mondai_instructions' => null,
                    'mondai_question_count' => 0,
                    'mondai_points_per_question' => null,
                    'count' => 0 === $index ? $requestedTotal : 0,
                    'requested_total' => 0 === $index ? $requestedTotal : 0,
                    'difficulty_quota' => 0 === $index ? ($rules['difficulty_quota'] ?? null) : null,
                ]);

            $groupSources = collect($rules['source_group_ids'] ?? [])
                ->map(fn ($groupId) => max(0, (int)$groupId))
                ->filter(fn ($groupId) => $groupId > 0)
                ->values()
                ->map(fn (int $groupId, int $index): array => [
                    'type' => 'group',
                    'category_id' => 0,
                    'group_id' => $groupId,
                    'group_name' => null,
                    'mondai_id' => 0,
                    'mondai_code' => null,
                    'mondai_name' => null,
                    'mondai_instructions' => null,
                    'mondai_question_count' => 0,
                    'mondai_points_per_question' => null,
                    'count' => 0 === $index ? $requestedTotal : 0,
                    'requested_total' => 0 === $index ? $requestedTotal : 0,
                    'difficulty_quota' => 0 === $index ? ($rules['difficulty_quota'] ?? null) : null,
                ]);

            $sources = $categorySources->merge($groupSources)->values()->all();
        }

        $rules['sources'] = $sources;
        $rules['source_category_ids'] = collect($sources)
            ->filter(fn ($source) => 'category' === ($source['type'] ?? 'category'))
            ->map(fn ($source) => (int)($source['category_id'] ?? 0))
            ->filter(fn ($categoryId) => $categoryId > 0)
            ->unique()
            ->values()
            ->all();

        $rules['source_group_ids'] = collect($sources)
            ->filter(fn ($source) => 'group' === ($source['type'] ?? 'category'))
            ->map(fn ($source) => (int)($source['group_id'] ?? 0))
            ->filter(fn ($groupId) => $groupId > 0)
            ->unique()
            ->values()
            ->all();

        $rules['requested_total'] = collect($sources)
            ->sum(fn ($source) => max(0, (int)($source['requested_total'] ?? ($source['count'] ?? 0))));

        if (empty($sources)) {
            $rules['source_category_ids'] = [];
            $rules['source_group_ids'] = [];
            $rules['requested_total'] = 0;
        }

        if (isset($rules['difficulty_quota']) && is_array($rules['difficulty_quota'])) {
            $rules['difficulty_quota'] = [
                'de' => max(0, (int)($rules['difficulty_quota']['de'] ?? 0)),
                'trung_binh' => max(0, (int)($rules['difficulty_quota']['trung_binh'] ?? 0)),
                'kho' => max(0, (int)($rules['difficulty_quota']['kho'] ?? 0)),
            ];
        }

        if (isset($rules['difficulty_ratio']) && is_array($rules['difficulty_ratio'])) {
            $rules['difficulty_ratio'] = [
                'de' => max(0, (int)($rules['difficulty_ratio']['de'] ?? 0)),
                'trung_binh' => max(0, (int)($rules['difficulty_ratio']['trung_binh'] ?? 0)),
                'kho' => max(0, (int)($rules['difficulty_ratio']['kho'] ?? 0)),
            ];
        }

        $rules['requested_total'] = max(0, (int)($rules['requested_total'] ?? collect($sources)->sum('requested_total')));
        $rules['shuffle_questions'] = !empty($rules['shuffle_questions']);

        return $rules;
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
        $types = [];

        if (is_string($rawTypes)) {
            $types = preg_split('/[\n,|]+/', $rawTypes) ?: [];
        } elseif (is_array($rawTypes)) {
            $types = $rawTypes;
        }

        return collect($types)
            ->map(fn ($type) => trim(Str::upper((string)$type)))
            ->filter(fn ($type) => '' !== $type)
            ->unique()
            ->values()
            ->take(20)
            ->all();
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
        $duplicates = collect($sections)
            ->pluck('section_code')
            ->map(fn ($code) => trim((string)$code))
            ->filter()
            ->duplicates()
            ->unique()
            ->values();

        if ($duplicates->isNotEmpty()) {
            throw ValidationException::withMessages([
                'sections_json' => 'Mã phần thi đang bị trùng: ' . $duplicates->implode(', ') . '. Vui lòng đổi lại tên/mã phần để tránh chồng dữ liệu.',
            ]);
        }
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
        if (empty($questionTypes)) {
            return;
        }

        $allowedTypes = 'manual' === $questionBucket
            ? $this->getManualQuestionTypeCodes()
            : $this->getObjectiveQuestionTypeCodes();

        $invalidTypes = collect($questionTypes)
            ->reject(fn ($type) => in_array($type, $allowedTypes, true))
            ->values();

        if ($invalidTypes->isNotEmpty()) {
            $bucketLabel = 'manual' === $questionBucket ? 'tự luận / chấm tay' : 'trắc nghiệm / tự động';

            throw ValidationException::withMessages([
                'sections_json' => 'Phần thi "' . $sectionName . '" đang thuộc nhóm ' . $bucketLabel . ' nhưng lại chứa loại câu hỏi không phù hợp: ' . $invalidTypes->implode(', ') . '.',
            ]);
        }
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
    public function validateExamModeCompatibility(
        string $examMode,
        ?string $languageCode,
        ?string $frameworkCode,
        ?string $levelCode
    ): void {
        if ('language_exam' === $examMode && !$languageCode) {
            throw ValidationException::withMessages([
                'language_code' => 'Vui lòng chọn ngôn ngữ khi tạo đề thi ngôn ngữ.',
            ]);
        }

        if ('language_exam' === $examMode && !$levelCode) {
            throw ValidationException::withMessages([
                'level_code' => 'Vui lòng chọn cấp độ / profile khi tạo đề thi ngôn ngữ.',
            ]);
        }

        if (!$frameworkCode) {
            return;
        }

        if ('language_exam' === $examMode) {
            $allowed = self::LANGUAGE_FRAMEWORK_MAP[$languageCode] ?? ['internal_standard', 'custom'];
            $allowedLevels = $this->languageFrameworkService->getLanguageLevelCodes()[$languageCode] ?? [];
            $frameworkLevelRules = $this->languageFrameworkService->getLanguageFrameworkLevelRules()[$languageCode][$frameworkCode] ?? null;

            if (!in_array($frameworkCode, $allowed, true)) {
                throw ValidationException::withMessages([
                    'framework_code' => 'Khung đề không phù hợp với ngôn ngữ đã chọn.',
                ]);
            }

            if ($levelCode && !in_array($levelCode, $allowedLevels, true)) {
                throw ValidationException::withMessages([
                    'level_code' => 'Cấp độ / profile không phù hợp với ngôn ngữ đã chọn.',
                ]);
            }

            if ($levelCode && is_array($frameworkLevelRules) && !in_array($levelCode, $frameworkLevelRules, true)) {
                throw ValidationException::withMessages([
                    'level_code' => 'Cấp độ / profile đang không phù hợp với khung đề ngôn ngữ đã chọn.',
                ]);
            }

            return;
        }

        $allowed = self::GENERIC_FRAMEWORK_MAP[$examMode] ?? ['custom'];

        if (!in_array($frameworkCode, $allowed, true)) {
            throw ValidationException::withMessages([
                'framework_code' => 'Khung đề không phù hợp với kiểu ra đề đã chọn.',
            ]);
        }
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
        $objectiveCount = 0;
        $manualCount = 0;
        $objectiveScore = 0.0;
        $manualScore = 0.0;
        $durationMinutes = 0;

        foreach ($sections as $section) {
            $count = (int)($section['question_count'] ?? 0);
            $score = (float)($section['section_score'] ?? 0);
            $duration = (int)($section['duration_minutes'] ?? 0);

            if ('manual' === ($section['question_bucket'] ?? 'objective')) {
                $manualCount += $count;
                $manualScore += $score;
            } else {
                $objectiveCount += $count;
                $objectiveScore += $score;
            }

            $durationMinutes += max(0, $duration);
        }

        return [
            'objective_count' => $objectiveCount,
            'manual_count' => $manualCount,
            'objective_score' => round($objectiveScore, 2),
            'manual_score' => round($manualScore, 2),
            'total_score' => round($objectiveScore + $manualScore, 2),
            'duration_minutes' => $durationMinutes,
        ];
    }

    /**
     * Get objective question type codes.
     *
     * @return array
     */
    public function getObjectiveQuestionTypeCodes(): array
    {
        return self::OBJECTIVE_QUESTION_TYPES;
    }

    /**
     * Get manual grading question type codes.
     *
     * @return array
     */
    public function getManualQuestionTypeCodes(): array
    {
        return self::MANUAL_QUESTION_TYPES;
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
        if (empty($sections)) {
            throw ValidationException::withMessages([
                'sections_json' => 'Cần ít nhất một phần thi trước khi tạo đề.',
            ]);
        }

        if ('basic_quiz' === $examMode) {
            $hasManualSection = collect($sections)
                ->contains(fn ($section) => 'manual' === ($section['question_bucket'] ?? 'objective'));

            if ($hasManualSection) {
                throw ValidationException::withMessages([
                    'sections_json' => 'Bài tập trắc nghiệm nhanh chỉ nhận các phần thi chấm tự động. Vui lòng bỏ section tự luận hoặc đổi sang kiểu đề khác.',
                ]);
            }
        }

        if ('language_exam' === $examMode) {
            $hasObjectiveSection = collect($sections)
                ->contains(fn ($section) => 'objective' === ($section['question_bucket'] ?? 'objective'));

            if (!$hasObjectiveSection) {
                throw ValidationException::withMessages([
                    'sections_json' => 'Đề thi ngôn ngữ cần ít nhất một phần trắc nghiệm / tự động để ra đề nghe, đọc hoặc ngữ pháp.',
                ]);
            }

            if (!$languageCode) {
                throw ValidationException::withMessages([
                    'language_code' => 'Vui lòng chọn ngôn ngữ khi tạo đề thi ngôn ngữ.',
                ]);
            }

            if (!$levelCode) {
                throw ValidationException::withMessages([
                    'level_code' => 'Vui lòng chọn cấp độ / profile khi tạo đề thi ngôn ngữ.',
                ]);
            }

            if ('template' === $structureMode && $frameworkCode && 'custom' !== $frameworkCode) {
                $this->languageFrameworkService->validateLanguageFrameworkSections(
                    $sections,
                    $languageCode,
                    $frameworkCode,
                    $levelCode
                );
            }
        }
    }
}
