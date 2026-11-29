<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramVersionConstants;
use App\Repository\Center\ProgramRevisionRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use RuntimeException;

class ProgramVersionService
{
    public function __construct(
        private readonly ProgramRevisionRepository $revisionRepository,
        private readonly ProgramLearningRulesService $learningRulesService
    ) {
    }

    /**
     * Read the current saved version number without loading its snapshot.
     *
     * @param object $program
     *
     * @return int|null
     */
    public function getCurrentRevisionNumber(object $program): ?int
    {
        return $this->revisionRepository->currentRevisionNumber(
            (int)$program->id,
            isset($program->current_revision_id) ? (int)$program->current_revision_id : null
        );
    }

    /**
     * Build saved program revisions and a read-only historical structure.
     *
     * @param object $program
     * @param int|null $selectedRevisionId
     *
     * @throws ModelNotFoundException|RuntimeException
     *
     * @return array
     */
    public function getRevisionHistoryData(object $program, ?int $selectedRevisionId = null): array
    {
        $revisions = $this->revisionRepository->paginateForProgram((int)$program->id);
        $currentRevisionId = (int)($program->current_revision_id ?? 0);
        $latestRevisionNumber = $this->revisionRepository->latestRevisionNumber((int)$program->id);
        $selectedRevisionId ??= $currentRevisionId > 0 ? $currentRevisionId : null;
        $selected = null;

        if (null !== $selectedRevisionId) {
            $selected = $this->revisionRepository->findForProgram((int)$program->id, $selectedRevisionId);

            if (!$selected) {
                throw new ModelNotFoundException();
            }
        }

        $currentRevision = $currentRevisionId > 0
            ? ($selectedRevisionId === $currentRevisionId
                ? $selected
                : $this->revisionRepository->findForProgram((int)$program->id, $currentRevisionId))
            : null;

        $revisions->appends(['tab' => 'version', 'revision' => $selectedRevisionId]);

        return [
            'programVersionPartial' => CenterProgramConstants::VIEW_VERSION_PARTIAL,
            'programCurrentRevisionNumber' => $currentRevision ? (int)$currentRevision->revision_number : null,
            'programRevisionRows' => $revisions->getCollection()->map(fn (object $revision): array => [
                'id' => (int)$revision->id,
                'number' => (int)$revision->revision_number,
                'title' => (string)$revision->title,
                'savedAt' => $this->formatDate($revision->published_at),
                'savedBy' => (string)$revision->published_by,
                'isCurrent' => (int)$revision->id === $currentRevisionId,
                'isLatest' => (int)$revision->revision_number === $latestRevisionNumber,
                'isSelected' => (int)$revision->id === $selectedRevisionId,
            ])->all(),
            'programRevisionPagination' => $revisions,
            'programSelectedRevision' => $selected ? $this->mapSnapshot($selected) : null,
        ];
    }

    /**
     * Get a saved program revision for its standalone read-only page.
     *
     * @param int $programId
     * @param int $revisionId
     *
     * @throws ModelNotFoundException|RuntimeException
     *
     * @return array
     */
    public function getRevisionDetailData(int $programId, int $revisionId): array
    {
        $currentRevisionId = $this->revisionRepository->currentRevisionId($programId);

        if (null === $currentRevisionId) {
            throw new ModelNotFoundException();
        }

        $revision = $this->revisionRepository->findForProgram($programId, $revisionId);

        if (!$revision) {
            throw new ModelNotFoundException();
        }

        $snapshot = $this->decodeSnapshot($revision);
        $currentRevisionNumber = (int)($revision->current_revision_number
            ?? ($revisionId === $currentRevisionId ? $revision->revision_number : 0));

        return [
            'revision' => $this->mapSnapshot($revision, $snapshot),
            'snapshot' => $snapshot,
            'programId' => $programId,
            'revisionId' => $revisionId,
            'isCurrent' => $revisionId === $currentRevisionId,
            'currentRevisionId' => $currentRevisionId,
            'currentRevisionNumber' => $currentRevisionNumber,
        ];
    }

    /**
     * Convert a verified snapshot to display-only program structure.
     *
     * @param object $revision
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function mapSnapshot(object $revision, ?array $snapshot = null): array
    {
        $snapshot ??= $this->decodeSnapshot($revision);

        $subjectsById = [];

        foreach ($snapshot['subjects'] ?? [] as $subject) {
            $subjectsById[(int)$subject['id']] = $subject;
        }

        $subjects = collect($snapshot['subject_assignments'] ?? [])
            ->sortBy('thu_tu')
            ->map(function (array $assignment) use ($subjectsById): array {
                $subject = $subjectsById[(int)($assignment['id_hocphan'] ?? 0)] ?? [];
                $sessions = json_decode((string)($assignment['sessions_json'] ?? $subject['sessions_json'] ?? '[]'), true);

                return [
                    'name' => (string)($subject['ten_monhoc'] ?? 'Môn học không còn tên'),
                    'code' => (string)($subject['ma_monhoc'] ?? ''),
                    'description' => (string)($subject['mo_ta'] ?? ''),
                    'required' => (bool)($assignment['bat_buoc'] ?? true),
                    'sessions' => collect(is_array($sessions) ? $sessions : [])->filter(fn ($session): bool => is_array($session))->map(function (array $session): array {
                        $items = $session['comps'] ?? $session['items'] ?? [];

                        return [
                            'title' => (string)($session['title'] ?? $session['ten'] ?? $session['name'] ?? 'Buổi học'),
                            'items' => collect(is_array($items) ? $items : [])->filter(fn ($item): bool => is_array($item))->map(fn (array $item): array => [
                                'name' => (string)($item['name'] ?? $item['ten'] ?? ''),
                                'type' => (string)($item['type'] ?? ''),
                            ])->all(),
                        ];
                    })->all(),
                ];
            })->values()->all();

        $examsById = [];

        foreach ($snapshot['center_exams'] ?? [] as $exam) {
            $examsById[(int)$exam['id']] = $exam;
        }

        $exams = collect($snapshot['program_exams'] ?? [])
            ->sortBy('thu_tu')
            ->map(fn (array $assignment): string => (string)(
                $examsById[(int)($assignment['exam_id'] ?? 0)]['title'] ?? 'Đề thi không còn tên'
            ))->values()->all();
        $surveysById = [];

        foreach ($snapshot['surveys'] ?? [] as $survey) {
            $surveysById[(int)$survey['id']] = $survey;
        }

        $surveys = collect($snapshot['program_surveys'] ?? [])
            ->sortBy('thu_tu')
            ->map(fn (array $assignment): string => (string)(
                $surveysById[(int)($assignment['survey_id'] ?? 0)]['ten'] ?? 'Khảo sát không còn tên'
            ))->values()->all();
        $manifest = json_decode((string)$revision->files_manifest_json, true);

        return [
            'number' => (int)$revision->revision_number,
            'savedAt' => $this->formatDate($revision->published_at),
            'savedBy' => (string)$revision->published_by,
            'program' => $snapshot['program'],
            'completionConfig' => $this->learningRulesService->completionConfigForProgram((object)$snapshot['program']),
            'subjects' => $subjects,
            'exams' => $exams,
            'cdrs' => $snapshot['cdrs'] ?? [],
            'surveys' => $surveys,
            'externalUrlCount' => count($manifest['external_urls'] ?? []),
            'managedPathCount' => count($manifest['unresolved_paths'] ?? []),
            'missingReferenceCount' => (int)$revision->missing_reference_count,
        ];
    }

    /**
     * Verify and decode a saved program snapshot.
     *
     * @param object $revision
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function decodeSnapshot(object $revision): array
    {
        $json = (string)$revision->snapshot_json;

        if (!hash_equals((string)$revision->snapshot_sha256, hash('sha256', $json))) {
            throw new RuntimeException('Program revision snapshot checksum is invalid.');
        }

        $snapshot = json_decode($json, true);

        if (!is_array($snapshot) || !is_array($snapshot['program'] ?? null)) {
            throw new RuntimeException('Program revision snapshot is invalid.');
        }

        return $snapshot;
    }

    /**
     * Format date for version table.
     *
     * @param string|null $value
     *
     * @return string
     */
    private function formatDate(?string $value): string
    {
        if (!$value) {
            return '';
        }

        return Carbon::parse($value)->format(CenterProgramVersionConstants::DATETIME_FORMAT);
    }
}
