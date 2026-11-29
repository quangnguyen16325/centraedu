<?php

namespace App\Services\Center;

use App\Repository\Center\ExamRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class CenterExamAttemptStateService
{
    private const ATTEMPT_REVIEW_META_KEY = '__review_meta';

    private ?bool $hasAttemptSectionStateColumnCache = null;

    public function __construct(
        private readonly ?ExamRepository $examRepository = null,
        private readonly ?JftExamService $jftExamService = null
    ) {
    }

    /**
     * @param object|null $attempt
     *
     * @return array
     */
    public function extractAttemptAnswers(?object $attempt): array
    {
        if (!$attempt || empty($attempt->answers)) {
            return [];
        }

        $answers = json_decode((string)$attempt->answers, true);

        if (!is_array($answers)) {
            return [];
        }

        $examId = (int)($attempt->exam_id ?? 0);
        $attemptId = (int)($attempt->id ?? 0);

        if ($examId <= 0 || $attemptId <= 0) {
            return $answers;
        }

        $exam = $this->findExamById($examId);

        if (($exam->question_generation_mode ?? 'fixed') !== 'random_per_student') {
            unset($answers[self::ATTEMPT_REVIEW_META_KEY]);

            return $answers;
        }

        $normalizedAnswers = $this->normalizeRandomAttemptAnswers($attemptId, $answers);
        unset($normalizedAnswers[self::ATTEMPT_REVIEW_META_KEY]);

        return $normalizedAnswers;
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
        if (!$attempt || empty($attempt->answers)) {
            return [];
        }

        $answers = json_decode((string)$attempt->answers, true);

        if (!is_array($answers)) {
            return [];
        }

        $meta = $answers[self::ATTEMPT_REVIEW_META_KEY] ?? null;

        if (!is_array($meta)) {
            return [];
        }

        return $this->normalizeAttemptReviewMeta($meta);
    }

    /**
     * Extract flagged question ids from one attempt.
     *
     * @param object|null $attempt
     *
     * @return array<int>
     */
    public function extractAttemptFlaggedQuestionIds(?object $attempt): array
    {
        $meta = $this->extractAttemptReviewMeta($attempt);

        return $meta['flagged_question_ids'] ?? [];
    }

    /**
     * Merge review metadata into one answer payload.
     *
     * @param array $answers
     * @param array $reviewMeta
     *
     * @return array
     */
    public function mergeAttemptReviewMeta(array $answers, array $reviewMeta): array
    {
        $existingMeta = $answers[self::ATTEMPT_REVIEW_META_KEY] ?? [];
        $mergedMeta = array_merge(
            is_array($existingMeta) ? $existingMeta : [],
            $reviewMeta
        );
        $normalizedMeta = $this->normalizeAttemptReviewMeta($mergedMeta);

        if (empty($normalizedMeta)) {
            unset($answers[self::ATTEMPT_REVIEW_META_KEY]);

            return $answers;
        }

        $answers[self::ATTEMPT_REVIEW_META_KEY] = $normalizedMeta;

        return $answers;
    }

    /**
     * @param int $attemptId
     * @param array $draftAnswers
     * @param array|null $sectionState
     *
     * @return object|null
     */
    public function saveDraftAttempt(int $attemptId, array $draftAnswers, ?array $sectionState = null): ?object
    {
        $attempt = DB::table('table_center_exam_attempt')->where('id', $attemptId)->first();

        if (!$attempt || 'in_progress' !== $attempt->status) {
            return null;
        }

        $examId = (int)($attempt->exam_id ?? 0);
        $exam = ($examId > 0 && isset($this->examRepository))
            ? $this->examRepository->findRuntimeMetaCached($examId)
            : null;

        if ($exam && $this->jftExamService?->hasExpired($exam, $attempt)) {
            return null;
        }

        $now = now()->toDateTimeString();
        $encodedAnswers = json_encode($draftAnswers, JSON_UNESCAPED_UNICODE);
        $updates = [
            'answers' => $encodedAnswers,
            'updated_at' => $now,
        ];

        if (null !== $sectionState && $this->hasAttemptSectionStateColumn()) {
            $updates['section_state_json'] = json_encode($sectionState, JSON_UNESCAPED_UNICODE);
        }

        DB::table('table_center_exam_attempt')->where('id', $attemptId)->update($updates);

        $attempt->answers = $encodedAnswers;
        $attempt->updated_at = $now;

        if (array_key_exists('section_state_json', $updates)) {
            $attempt->section_state_json = $updates['section_state_json'];
        }

        return $attempt;
    }

    /**
     * Pause the overall attempt timer by moving its start time forward.
     *
     * @param int $attemptId
     * @param int $pauseSeconds
     *
     * @return object|null
     */
    public function pauseAttemptTimer(int $attemptId, int $pauseSeconds): ?object
    {
        $attempt = DB::table('table_center_exam_attempt')->where('id', $attemptId)->first();

        if (!$attempt || 'in_progress' !== $attempt->status || empty($attempt->started_at)) {
            return $attempt;
        }

        $examId = (int)($attempt->exam_id ?? 0);
        $exam = ($examId > 0 && isset($this->examRepository))
            ? $this->examRepository->findRuntimeMetaCached($examId)
            : null;

        if ($exam && $this->jftExamService?->usesWholeExamTimer($exam)) {
            return $attempt;
        }

        $maxSinglePause = 300;
        $maxTotalAttemptPause = 900;
        $pauseSeconds = max(0, min($pauseSeconds, $maxSinglePause));

        if ($pauseSeconds <= 0) {
            return $attempt;
        }

        $state = $this->extractAttemptSectionState($attempt);
        $alreadyPaused = max(0, (int)($state['total_paused_seconds'] ?? 0));
        $remainingAllowance = max(0, $maxTotalAttemptPause - $alreadyPaused);
        $appliedPause = min($pauseSeconds, $remainingAllowance);

        if ($appliedPause <= 0) {
            return $attempt;
        }

        $nowCarbon = now();
        $startedAtCarbon = Carbon::parse((string)$attempt->started_at);
        $candidateStartedAt = $startedAtCarbon->copy()->addSeconds($appliedPause);

        if ($candidateStartedAt->greaterThan($nowCarbon)) {
            $appliedPause = max(0, $startedAtCarbon->diffInSeconds($nowCarbon, false));

            if ($appliedPause <= 0) {
                return $attempt;
            }

            $candidateStartedAt = $nowCarbon->copy();
        }

        $newStartedAt = $candidateStartedAt->toDateTimeString();
        $now = $nowCarbon->toDateTimeString();

        $updatePayload = [
            'started_at' => $newStartedAt,
            'updated_at' => $now,
        ];

        if ($this->hasAttemptSectionStateColumn()) {
            $state['total_paused_seconds'] = $alreadyPaused + $appliedPause;
            $state['updated_at'] = $now;
            $updatePayload['section_state_json'] = json_encode($state, JSON_UNESCAPED_UNICODE);
            $attempt->section_state_json = $updatePayload['section_state_json'];
        }

        DB::table('table_center_exam_attempt')
            ->where('id', $attemptId)
            ->update($updatePayload);

        $attempt->started_at = $newStartedAt;
        $attempt->updated_at = $now;

        return $attempt;
    }

    /**
     * @param object|null $attempt
     *
     * @return array
     */
    public function extractAttemptSectionState(?object $attempt): array
    {
        if (!$attempt || !$this->hasAttemptSectionStateColumn() || empty($attempt->section_state_json)) {
            return [];
        }

        $state = json_decode((string)$attempt->section_state_json, true);

        return is_array($state) ? $state : [];
    }

    /**
     * Sync one attempt's section timers with the current time.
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
        if (!$this->hasAttemptSectionStateColumn()) {
            return [];
        }

        $attempt = $this->findAttemptById($attemptId);

        if (!$attempt) {
            return [];
        }

        $state = $this->buildSyncedAttemptSectionState($attempt, $sections, $attemptStartedAt);

        if ($persist) {
            $this->persistAttemptSectionState($attemptId, $state);
        }

        return $state;
    }

    /**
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
        if (!$this->hasAttemptSectionStateColumn()) {
            return [];
        }

        $attempt = $this->findAttemptById($attemptId);

        if (!$attempt) {
            return [];
        }

        $state = $this->buildSyncedAttemptSectionState($attempt, $sections, $attemptStartedAt);
        $currentSection = $this->resolveCurrentAttemptSection($state);

        if (!$currentSection || !empty($state['is_finished'])) {
            $this->persistAttemptSectionState($attemptId, $state);

            return $state;
        }

        if (null !== $expectedSectionCode && trim((string)$expectedSectionCode) !== trim((string)($currentSection['section_code'] ?? ''))) {
            $this->persistAttemptSectionState($attemptId, $state);

            return $state;
        }

        $state = $this->advancePreparedAttemptSectionState($state, Carbon::now());
        $this->persistAttemptSectionState($attemptId, $state);

        return $state;
    }

    /**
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
        if (!$this->hasAttemptSectionStateColumn()) {
            return [];
        }

        $attempt = $this->findAttemptById($attemptId);

        if (!$attempt) {
            return [];
        }

        $state = $this->buildSyncedAttemptSectionState($attempt, $sections, $attemptStartedAt);
        $currentSection = $this->resolveCurrentAttemptSection($state);

        if (!$currentSection || empty($state['sections']) || !is_array($state['sections'])) {
            $this->persistAttemptSectionState($attemptId, $state);

            return $state;
        }

        if (null !== $expectedSectionCode && trim((string)$expectedSectionCode) !== trim((string)($currentSection['section_code'] ?? ''))) {
            $this->persistAttemptSectionState($attemptId, $state);

            return $state;
        }

        $targetIndex = collect($state['sections'])->search(function ($section) use ($targetSectionCode) {
            return trim((string)($section['section_code'] ?? '')) === trim($targetSectionCode);
        });

        if (false === $targetIndex) {
            $this->persistAttemptSectionState($attemptId, $state);

            return $state;
        }

        $currentIndex = max(0, (int)($state['current_section_index'] ?? 0));

        if ((int)$targetIndex <= $currentIndex) {
            $this->persistAttemptSectionState($attemptId, $state);

            return $state;
        }

        $advanceAt = Carbon::now();
        $sectionsState = collect($state['sections'])->values()->all();

        for ($index = $currentIndex; $index < (int)$targetIndex; $index++) {
            $sectionsState[$index]['status'] = 'locked';
            $sectionsState[$index]['locked_at'] = $advanceAt->copy()->toDateTimeString();
        }

        $sectionsState[$targetIndex]['status'] = 'active';
        $sectionsState[$targetIndex]['started_at'] = $sectionsState[$targetIndex]['started_at']
            ?: $advanceAt->copy()->toDateTimeString();
        $sectionsState[$targetIndex]['locked_at'] = null;

        for ($index = $targetIndex + 1; $index < count($sectionsState); $index++) {
            $sectionsState[$index]['status'] = 'pending';
        }

        $state['sections'] = $sectionsState;
        $state['current_section_index'] = (int)$targetIndex;
        $state['is_finished'] = false;
        $state['updated_at'] = now()->toDateTimeString();

        $this->persistAttemptSectionState($attemptId, $state);

        return $state;
    }

    /**
     * Pause the current section timer by moving its start time forward.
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
        if (!$this->hasAttemptSectionStateColumn()) {
            return [];
        }

        $attempt = $this->findAttemptById($attemptId);

        if (!$attempt) {
            return [];
        }

        $maxSinglePause = 300;
        $maxSectionPause = 600;
        $maxAttemptPause = 900;
        $pauseSeconds = max(0, min($pauseSeconds, $maxSinglePause));
        $blueprintSections = $this->normalizeAttemptSectionBlueprints($sections);

        if (empty($blueprintSections)) {
            return [];
        }

        $state = $this->mergeAttemptSectionStateWithBlueprint(
            $this->extractAttemptSectionState($attempt),
            $blueprintSections,
            $attemptStartedAt ?: (string)($attempt->started_at ?? now()->toDateTimeString())
        );

        $currentIndex = max(0, (int)($state['current_section_index'] ?? 0));
        $currentSection = $state['sections'][$currentIndex] ?? null;
        $sectionPaused = max(0, (int)($currentSection['paused_seconds'] ?? 0));
        $attemptPaused = max(0, (int)($state['total_paused_seconds'] ?? 0));
        $appliedPause = min(
            $pauseSeconds,
            max(0, $maxSectionPause - $sectionPaused),
            max(0, $maxAttemptPause - $attemptPaused)
        );

        if (
            $appliedPause > 0
            && is_array($currentSection)
            && 'active' === (string)($currentSection['status'] ?? '')
            && !empty($currentSection['started_at'])
            && (null === $expectedSectionCode || trim($expectedSectionCode) === trim((string)($currentSection['section_code'] ?? '')))
        ) {
            $nowCarbon = now();
            $sectionStartedAt = Carbon::parse((string)$currentSection['started_at']);
            $candidateStartedAt = $sectionStartedAt->copy()->addSeconds($appliedPause);

            if ($candidateStartedAt->greaterThan($nowCarbon)) {
                $appliedPause = max(0, $sectionStartedAt->diffInSeconds($nowCarbon, false));
                $candidateStartedAt = $nowCarbon->copy();
            }

            if ($appliedPause > 0) {
                $state['sections'][$currentIndex]['started_at'] = $candidateStartedAt->toDateTimeString();
                $state['sections'][$currentIndex]['paused_seconds'] = $sectionPaused + $appliedPause;
                $state['total_paused_seconds'] = $attemptPaused + $appliedPause;
            }
        }

        $state['updated_at'] = now()->toDateTimeString();
        $this->persistAttemptSectionState($attemptId, $state);

        return $state;
    }

    /**
     * @param array $sectionState
     *
     * @return array|null
     */
    public function resolveCurrentAttemptSection(array $sectionState): ?array
    {
        if (empty($sectionState['sections']) || !is_array($sectionState['sections'])) {
            return null;
        }

        $currentIndex = max(0, (int)($sectionState['current_section_index'] ?? 0));

        return $sectionState['sections'][$currentIndex] ?? null;
    }

    /**
     * @param array $sectionState
     *
     * @return array
     */
    public function extractAttemptScopedQuestionIds(array $sectionState): array
    {
        return collect($sectionState['sections'] ?? [])
            ->flatMap(fn ($section) => is_array($section['question_ids'] ?? null) ? $section['question_ids'] : [])
            ->map(fn ($questionId) => (int)$questionId)
            ->filter(fn (int $questionId) => $questionId > 0)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Check whether the attempt table supports one section state column.
     *
     * @return bool
     */
    private function hasAttemptSectionStateColumn(): bool
    {
        if (null !== $this->hasAttemptSectionStateColumnCache) {
            return $this->hasAttemptSectionStateColumnCache;
        }

        $this->hasAttemptSectionStateColumnCache = $this->hasColumnWithCacheAndFallback(
            'table_center_exam_attempt',
            'section_state_json'
        );

        return $this->hasAttemptSectionStateColumnCache;
    }

    /**
     * Merge one stored state with the latest section blueprint.
     *
     * @param array $state
     * @param array $blueprintSections
     * @param string $attemptStartedAt
     *
     * @return array
     */
    private function mergeAttemptSectionStateWithBlueprint(array $state, array $blueprintSections, string $attemptStartedAt): array
    {
        $existingSections = collect($state['sections'] ?? [])
            ->filter(fn ($section) => is_array($section) && !empty($section['section_code']))
            ->keyBy(fn ($section) => (string)$section['section_code']);
        $attemptStart = Carbon::parse($attemptStartedAt);
        $mergedSections = [];
        $activeIndex = 0;
        $foundActiveSection = false;

        foreach ($blueprintSections as $index => $blueprint) {
            $storedSection = $existingSections->get($blueprint['section_code'], []);
            $status = (string)($storedSection['status'] ?? (0 === $index ? 'active' : 'pending'));
            $startedAt = $storedSection['started_at'] ?? null;
            $lockedAt = $storedSection['locked_at'] ?? null;

            if (0 === $index && empty($startedAt)) {
                $startedAt = $attemptStart->copy()->toDateTimeString();
            }

            if ('active' === $status) {
                $activeIndex = $index;
                $foundActiveSection = true;
            }

            $mergedSections[] = [
                'section_code' => $blueprint['section_code'],
                'section_name' => $blueprint['section_name'],
                'duration_seconds' => $blueprint['duration_seconds'],
                'question_ids' => $blueprint['question_ids'],
                'question_count' => $blueprint['question_count'],
                'status' => in_array($status, ['pending', 'active', 'locked'], true) ? $status : 'pending',
                'started_at' => $startedAt,
                'locked_at' => $lockedAt,
                'paused_seconds' => max(0, (int)($storedSection['paused_seconds'] ?? 0)),
            ];
        }

        if (!$foundActiveSection && !empty($mergedSections)) {
            $lastUnlockedIndex = collect($mergedSections)
                ->search(fn ($section) => 'locked' !== ($section['status'] ?? 'pending'));

            if (false === $lastUnlockedIndex) {
                $activeIndex = count($mergedSections);
            } else {
                $activeIndex = (int)$lastUnlockedIndex;
                $mergedSections[$activeIndex]['status'] = 'active';
                $mergedSections[$activeIndex]['started_at'] = $mergedSections[$activeIndex]['started_at']
                    ?: $attemptStart->copy()->toDateTimeString();
            }
        }

        $isFinished = $activeIndex >= count($mergedSections);

        foreach ($mergedSections as $index => &$section) {
            if ($isFinished || $index < $activeIndex) {
                $section['status'] = 'locked';
                $section['locked_at'] = $section['locked_at'] ?: $section['started_at'];
                continue;
            }

            if ($index === $activeIndex) {
                $section['status'] = 'active';
                $section['started_at'] = $section['started_at'] ?: $attemptStart->copy()->toDateTimeString();
                continue;
            }

            $section['status'] = 'pending';
            $section['started_at'] = $section['started_at'] ?? null;
            $section['locked_at'] = $section['locked_at'] ?? null;
        }
        unset($section);

        return [
            'version' => 1,
            'is_finished' => $isFinished,
            'current_section_index' => $isFinished ? count($mergedSections) : $activeIndex,
            'total_paused_seconds' => max(0, (int)($state['total_paused_seconds'] ?? 0)),
            'sections' => $mergedSections,
            'updated_at' => now()->toDateTimeString(),
        ] + (!empty($blueprintSections[0]['shared_duration_seconds']) ? [
                'shared_deadline_at' => $attemptStart->copy()->addSeconds($blueprintSections[0]['shared_duration_seconds'])->toDateTimeString(),
            ] : []);
    }

    /**
     * Build and sync one persisted section timeline for an attempt.
     *
     * @param object $attempt
     * @param array $sections
     * @param string|null $attemptStartedAt
     *
     * @return array
     */
    private function buildSyncedAttemptSectionState(object $attempt, array $sections, ?string $attemptStartedAt = null): array
    {
        $blueprintSections = $this->normalizeAttemptSectionBlueprints($sections);

        if (empty($blueprintSections)) {
            return [];
        }

        $state = $this->mergeAttemptSectionStateWithBlueprint(
            $this->extractAttemptSectionState($attempt),
            $blueprintSections,
            $attemptStartedAt ?: (string)($attempt->started_at ?? now()->toDateTimeString())
        );

        if (empty($state['sections'])) {
            return [];
        }

        $now = Carbon::now();

        while (true) {
            $currentSection = $this->resolveCurrentAttemptSection($state);

            if (!$currentSection || !empty($state['is_finished'])) {
                break;
            }

            $durationSeconds = max(0, (int)($currentSection['duration_seconds'] ?? 0));

            if ($durationSeconds <= 0 || empty($currentSection['started_at'])) {
                break;
            }

            $deadline = Carbon::parse((string)$currentSection['started_at'])->addSeconds($durationSeconds);

            if ($now->lt($deadline)) {
                break;
            }

            $state = $this->advancePreparedAttemptSectionState($state, $deadline);
        }

        return $state;
    }

    /**
     * Advance one prepared section state at a specific timestamp.
     *
     * @param array $state
     * @param Carbon $advanceAt
     *
     * @return array
     */
    private function advancePreparedAttemptSectionState(array $state, Carbon $advanceAt): array
    {
        $sections = collect($state['sections'] ?? [])->values()->all();
        $currentIndex = max(0, (int)($state['current_section_index'] ?? 0));

        if (!isset($sections[$currentIndex])) {
            $state['is_finished'] = true;
            $state['current_section_index'] = count($sections);

            return $state;
        }

        $sections[$currentIndex]['status'] = 'locked';
        $sections[$currentIndex]['locked_at'] = $advanceAt->copy()->toDateTimeString();
        $nextIndex = $currentIndex + 1;

        if (!isset($sections[$nextIndex])) {
            $state['sections'] = $sections;
            $state['is_finished'] = true;
            $state['current_section_index'] = count($sections);
            $state['updated_at'] = now()->toDateTimeString();

            return $state;
        }

        $sections[$nextIndex]['status'] = 'active';
        $sections[$nextIndex]['started_at'] = $sections[$nextIndex]['started_at'] ?: $advanceAt->copy()->toDateTimeString();
        $sections[$nextIndex]['locked_at'] = null;

        for ($index = $nextIndex + 1; $index < count($sections); $index++) {
            $sections[$index]['status'] = 'pending';
        }

        $state['sections'] = $sections;
        $state['is_finished'] = false;
        $state['current_section_index'] = $nextIndex;
        $state['updated_at'] = now()->toDateTimeString();

        return $state;
    }

    /**
     * Normalize attempt review metadata.
     *
     * @param array $reviewMeta
     *
     * @return array
     */
    private function normalizeAttemptReviewMeta(array $reviewMeta): array
    {
        $normalizedMeta = [];
        $selectedQuestionIds = collect($reviewMeta['selected_question_ids'] ?? [])
            ->map(fn ($questionId) => (int)$questionId)
            ->filter(fn ($questionId) => $questionId > 0)
            ->unique()
            ->values()
            ->all();
        $selectedSectionCodes = collect($reviewMeta['selected_section_codes'] ?? [])
            ->map(fn ($sectionCode) => trim((string)$sectionCode))
            ->filter()
            ->unique()
            ->values()
            ->all();
        $flaggedQuestionIds = collect($reviewMeta['flagged_question_ids'] ?? [])
            ->map(fn ($questionId) => (int)$questionId)
            ->filter(fn ($questionId) => $questionId > 0)
            ->unique()
            ->values()
            ->all();

        if (!empty($selectedQuestionIds)) {
            $normalizedMeta['selected_question_ids'] = $selectedQuestionIds;
        }

        if (!empty($selectedSectionCodes)) {
            $normalizedMeta['selected_section_codes'] = $selectedSectionCodes;
        }

        if (!empty($flaggedQuestionIds)) {
            $normalizedMeta['flagged_question_ids'] = $flaggedQuestionIds;
        }

        return $normalizedMeta;
    }

    /**
     * Normalize one section blueprint payload list.
     *
     * @param array $sections
     *
     * @return array
     */
    private function normalizeAttemptSectionBlueprints(array $sections): array
    {
        return collect($sections)
            ->map(function ($section, $index) {
                if (!is_array($section)) {
                    return null;
                }

                $sectionCode = trim((string)($section['section_code'] ?? ''));

                if ('' === $sectionCode) {
                    return null;
                }

                return [
                    'section_code' => $sectionCode,
                    'section_name' => trim((string)($section['section_name'] ?? 'Section ' . ($index + 1))),
                    'duration_seconds' => max(0, (int)($section['duration_seconds'] ?? 0)),
                    'shared_duration_seconds' => max(0, (int)($section['shared_duration_seconds'] ?? 0)),
                    'question_ids' => collect($section['question_ids'] ?? [])
                        ->map(fn ($questionId) => (int)$questionId)
                        ->filter(fn (int $questionId) => $questionId > 0)
                        ->values()
                        ->all(),
                    'question_count' => max(0, (int)($section['question_count'] ?? count($section['question_ids'] ?? []))),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Remap legacy random-attempt answer keys from bank question ids to snapshot row ids.
     *
     * @param int $attemptId
     * @param array $answers
     *
     * @return array
     */
    private function normalizeRandomAttemptAnswers(int $attemptId, array $answers): array
    {
        if (empty($answers)) {
            return [];
        }

        $snapshotQuestions = DB::table('table_center_exam_attempt_question')
            ->where('attempt_id', $attemptId)
            ->select('id', 'bank_question_id')
            ->orderBy('sort_order')
            ->get();

        if ($snapshotQuestions->isEmpty()) {
            return $answers;
        }

        $normalized = [];

        foreach ($snapshotQuestions as $snapshotQuestion) {
            $runtimeKey = (string)$snapshotQuestion->id;
            $legacyKey = (string)$snapshotQuestion->bank_question_id;

            if (array_key_exists($runtimeKey, $answers)) {
                $normalized[$runtimeKey] = $answers[$runtimeKey];
                continue;
            }

            if (array_key_exists($legacyKey, $answers)) {
                $normalized[$runtimeKey] = $answers[$legacyKey];
            }
        }

        return $normalized;
    }

    /**
     * Persist one section state payload to the attempt row.
     *
     * @param int $attemptId
     * @param array $state
     *
     * @return void
     */
    private function persistAttemptSectionState(int $attemptId, array $state): void
    {
        if (!$this->hasAttemptSectionStateColumn()) {
            return;
        }

        DB::table('table_center_exam_attempt')
            ->where('id', $attemptId)
            ->update([
                'section_state_json' => json_encode($state, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
    }

    /**
     * Find one exam record by ID for attempt-state lookups.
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
     * Find one attempt record by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    private function findAttemptById(int $id): ?object
    {
        return DB::table('table_center_exam_attempt')->where('id', $id)->first();
    }

    /**
     * Check schema column existence with cache fallback.
     *
     * @param string $table
     * @param string $column
     *
     * @return bool
     */
    private function hasColumnWithCacheAndFallback(string $table, string $column): bool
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
}
