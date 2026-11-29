<?php

namespace App\Services\Center;

use App\Constants\CenterProgramVersionConstants;
use App\Repository\Center\ProgramRevisionRepository;
use App\Repository\Center\ProgramRevisionRestoreRepository;
use Illuminate\Support\Collection;
use JsonException;
use RuntimeException;
use Throwable;

class ProgramRevisionRestoreService
{
    public function __construct(
        private readonly ProgramRevisionRepository $revisionRepository,
        private readonly ProgramRevisionRestoreRepository $restoreRepository
    ) {
    }

    /**
     * Restore a historical revision and make it current.
     *
     * @param int $programId
     * @param int $sourceRevisionId
     * @param int $expectedCurrentRevisionId
     * @param string $actor
     *
     * @throws JsonException|RuntimeException
     *
     * @return array
     */
    public function restore(
        int $programId,
        int $sourceRevisionId,
        int $expectedCurrentRevisionId,
        string $actor
    ): array {
        $source = $this->revisionRepository->findForProgram($programId, $sourceRevisionId);

        if (!$source) {
            throw new RuntimeException('Không tìm thấy phiên bản nguồn của chương trình.');
        }

        $snapshot = $this->decodeSnapshot($source);

        return $this->restoreRepository->restore(
            $programId,
            $sourceRevisionId,
            $expectedCurrentRevisionId,
            $snapshot,
            $actor
        );
    }

    /**
     * Build class selection data for one restored revision.
     *
     * @param int $programId
     * @param int $revisionId
     * @param string|null $keyword
     *
     * @return array
     */
    public function getSynchronizationData(
        int $programId,
        int $revisionId,
        ?string $keyword = null
    ): array {
        $revision = $this->requireCurrentRevision($programId, $revisionId);
        $classes = $this->annotateClassVersionStatuses(
            $this->restoreRepository->listEligibleClasses($programId, $revisionId),
            $programId,
            (int)$revision->revision_number
        );
        $keyword = trim((string)$keyword);

        if ('' !== $keyword) {
            $needle = mb_strtolower($keyword);
            $classes = $classes->filter(function (object $class) use ($needle): bool {
                return str_contains(mb_strtolower((string)$class->ma_lop), $needle)
                    || str_contains(mb_strtolower((string)$class->ten_lop), $needle);
            })->values();
        }

        return [
            'programId' => $programId,
            'revisionId' => $revisionId,
            'revisionNumber' => (int)$revision->revision_number,
            'programTitle' => (string)$revision->title,
            'classes' => $classes,
            'eligibleClassCount' => $classes->count(),
            'eligibleStudentCount' => $classes->sum('student_count'),
            'keyword' => $keyword,
        ];
    }

    /**
     * Synchronize a restored revision into selected classes.
     *
     * @param int $programId
     * @param int $revisionId
     * @param array $classIds
     * @param string $mode
     * @param string $idempotencyKey
     * @param bool $overwriteCustomConfirmed
     * @param string $actor
     *
     * @throws JsonException|RuntimeException
     *
     * @return array
     */
    public function synchronize(
        int $programId,
        int $revisionId,
        array $classIds,
        string $mode,
        string $idempotencyKey,
        bool $overwriteCustomConfirmed,
        string $actor
    ): array {
        $revision = $this->requireCurrentRevision($programId, $revisionId);
        $snapshot = $this->decodeSnapshot($revision);
        $fragment = $this->buildClassFragment($programId, $snapshot);
        $eligibleClasses = $this->annotateClassVersionStatuses(
            $this->restoreRepository->listEligibleClasses($programId, $revisionId),
            $programId,
            (int)$revision->revision_number
        )
            ->keyBy(fn (object $class): int => (int)$class->id);
        $eligibleIds = $eligibleClasses
            ->keys()
            ->map(fn ($id): int => (int)$id)
            ->all();
        $classIds = array_values(array_unique(array_map('intval', $classIds)));

        if (!empty(array_diff($classIds, $eligibleIds))) {
            throw new RuntimeException('Một hoặc nhiều lớp không còn đủ điều kiện đồng bộ.');
        }

        $customClassIds = array_values(array_filter(
            $classIds,
            fn (int $classId): bool => (bool)$eligibleClasses->get($classId)->has_class_customizations
        ));

        if (!empty($customClassIds) && !$overwriteCustomConfirmed) {
            throw new RuntimeException(
                'Một hoặc nhiều lớp có cấu trúc tùy chỉnh riêng. Vui lòng xác nhận ghi đè trước khi đồng bộ.'
            );
        }

        $claim = $this->restoreRepository->claimOperation(
            $idempotencyKey,
            $programId,
            $revisionId,
            $mode,
            $actor
        );
        $operation = $claim['operation'];

        if (!$claim['claimed']) {
            return $this->existingOperationResult($operation);
        }

        $completed = [];
        $failed = [];
        $studentCount = 0;
        $restartLearning = CenterProgramVersionConstants::SYNC_MODE_RESTART === $mode;

        foreach ($classIds as $classId) {
            $class = $eligibleClasses->get($classId);

            try {
                $result = $this->restoreRepository->synchronizeClass(
                    (int)$operation->id,
                    $classId,
                    $programId,
                    $revisionId,
                    (int)$revision->revision_number,
                    (string)$class->curriculum_snapshot_sha256,
                    $fragment,
                    $restartLearning
                );
                $result['class_code'] = (string)$class->ma_lop;
                $result['class_name'] = (string)$class->ten_lop;
                $result['customizations_overwritten'] = (bool)$class->has_class_customizations;
                $completed[] = $result;
                $studentCount += (int)$result['student_count'];
            } catch (Throwable $exception) {
                $failed[] = [
                    'class_id' => $classId,
                    'class_code' => (string)$class->ma_lop,
                    'class_name' => (string)$class->ten_lop,
                    'reason' => $exception->getMessage(),
                ];
                $this->restoreRepository->recordClassFailure(
                    (int)$operation->id,
                    $classId,
                    $exception->getMessage()
                );
            }
        }

        $status = empty($failed)
            ? CenterProgramVersionConstants::SYNC_STATUS_COMPLETED
            : (empty($completed)
                ? CenterProgramVersionConstants::SYNC_STATUS_FAILED
                : CenterProgramVersionConstants::SYNC_STATUS_PARTIAL);
        $result = [
            'operation_id' => (int)$operation->id,
            'status' => $status,
            'completed' => $completed,
            'failed' => $failed,
            'class_count' => count($completed),
            'student_count' => $studentCount,
        ];
        $this->restoreRepository->completeOperation(
            (int)$operation->id,
            $status,
            count($completed),
            $studentCount,
            $result
        );

        return $result;
    }

    /**
     * Require the selected revision to be the program's current revision.
     *
     * @param int $programId
     * @param int $revisionId
     *
     * @return object
     */
    private function requireCurrentRevision(int $programId, int $revisionId): object
    {
        if ($this->revisionRepository->currentRevisionId($programId) !== $revisionId) {
            throw new RuntimeException('Chỉ phiên bản đang sử dụng mới có thể đồng bộ xuống lớp.');
        }

        $revision = $this->revisionRepository->findForProgram($programId, $revisionId);

        if (!$revision) {
            throw new RuntimeException('Không tìm thấy phiên bản chương trình.');
        }

        return $revision;
    }

    /**
     * Verify and decode one revision snapshot.
     *
     * @param object $revision
     *
     * @throws JsonException|RuntimeException
     *
     * @return array
     */
    private function decodeSnapshot(object $revision): array
    {
        $json = (string)$revision->snapshot_json;

        if (!hash_equals((string)$revision->snapshot_sha256, hash('sha256', $json))) {
            throw new RuntimeException('Dữ liệu phiên bản không còn toàn vẹn.');
        }

        $snapshot = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($snapshot) || !is_array($snapshot['program'] ?? null)) {
            throw new RuntimeException('Dữ liệu phiên bản không hợp lệ.');
        }

        return $snapshot;
    }

    /**
     * Convert a revision snapshot to the class curriculum format.
     *
     * @param int $programId
     * @param array $snapshot
     *
     * @return array
     */
    private function buildClassFragment(int $programId, array $snapshot): array
    {
        $subjectsById = [];

        foreach ($snapshot['subjects'] ?? [] as $subject) {
            $subjectsById[(int)($subject['id'] ?? 0)] = $subject;
        }

        $subjects = collect($snapshot['subject_assignments'] ?? [])
            ->sortBy('thu_tu')
            ->map(function (array $assignment) use ($programId, $subjectsById): array {
                $subject = $subjectsById[(int)($assignment['id_hocphan'] ?? 0)] ?? [];
                $sessions = json_decode(
                    (string)($assignment['sessions_json'] ?? $subject['sessions_json'] ?? '[]'),
                    true
                );

                return [
                    'program_id' => $programId,
                    'subject_id' => (int)($assignment['id_hocphan'] ?? 0),
                    'sort_order' => (int)($assignment['thu_tu'] ?? 0),
                    'sessions' => is_array($sessions) ? $sessions : [],
                    'giao_trinh_files' => array_values(array_filter(array_map(
                        'trim',
                        explode(',', (string)($assignment['giao_trinh_files'] ?? $subject['giao_trinh_files'] ?? ''))
                    ))),
                ];
            })->values()->all();
        $exams = collect($snapshot['program_exams'] ?? [])
            ->sortBy('thu_tu')
            ->map(fn (array $row): array => [
                'program_id' => $programId,
                'exam_id' => (int)($row['exam_id'] ?? 0),
                'sort_order' => (int)($row['thu_tu'] ?? 0),
            ])->values()->all();
        $surveys = collect($snapshot['program_surveys'] ?? [])
            ->sortBy('thu_tu')
            ->map(fn (array $row): array => [
                'program_id' => $programId,
                'survey_id' => (int)($row['survey_id'] ?? 0),
                'sort_order' => (int)($row['thu_tu'] ?? 0),
            ])->values()->all();

        return compact('subjects', 'exams', 'surveys');
    }

    /**
     * Add effective revision and class customization state.
     *
     * @param Collection $classes
     * @param int $programId
     * @param int $currentRevisionNumber
     *
     * @return Collection
     */
    private function annotateClassVersionStatuses(
        Collection $classes,
        int $programId,
        int $currentRevisionNumber
    ): Collection {
        $classSnapshots = [];
        $classProgramRevisions = [];
        $revisionIds = [];

        foreach ($classes as $class) {
            $snapshot = json_decode((string)$class->curriculum_override_json, true);
            $classSnapshots[(int)$class->id] = is_array($snapshot) ? $snapshot : null;

            foreach ($snapshot['program_revisions'] ?? [] as $revision) {
                if ((int)($revision['program_id'] ?? 0) !== $programId) {
                    continue;
                }

                $classProgramRevisions[(int)$class->id] = $revision;

                if (!empty($revision['revision_id'])) {
                    $revisionIds[] = (int)$revision['revision_id'];
                }
            }
        }

        $revisionFragments = [];

        foreach ($this->revisionRepository->findManyForProgram($programId, $revisionIds) as $sourceRevision) {
            try {
                $revisionFragments[(int)$sourceRevision->id] = $this->buildClassFragment(
                    $programId,
                    $this->decodeSnapshot($sourceRevision)
                );
            } catch (Throwable) {
                $revisionFragments[(int)$sourceRevision->id] = null;
            }
        }

        return $classes->map(function (object $class) use (
            $programId,
            $currentRevisionNumber,
            $classSnapshots,
            $classProgramRevisions,
            $revisionFragments
        ): object {
            $snapshot = $classSnapshots[(int)$class->id];
            $class->curriculum_snapshot_sha256 = hash('sha256', (string)$class->curriculum_override_json);
            unset($class->curriculum_override_json);

            if (!is_array($snapshot)) {
                $class->class_revision_state = 'follows_current';
                $class->class_revision_number = $currentRevisionNumber;
                $class->has_class_customizations = false;

                return $class;
            }

            $programRevision = $classProgramRevisions[(int)$class->id] ?? null;

            if (!$programRevision || empty($programRevision['revision_id'])) {
                $class->class_revision_state = 'unknown';
                $class->class_revision_number = null;
                $class->has_class_customizations = true;

                return $class;
            }

            $sourceRevisionId = (int)$programRevision['revision_id'];
            $class->class_revision_state = 'versioned';
            $class->class_revision_number = (int)($programRevision['revision_number'] ?? 0) ?: null;

            $sourceFragment = $revisionFragments[$sourceRevisionId] ?? null;
            $class->has_class_customizations = null === $sourceFragment
                || $this->classFragmentSignature($snapshot, $programId)
                    !== $this->classFragmentSignature($sourceFragment, $programId);

            return $class;
        });
    }

    /**
     * Build a stable signature for one program fragment in a class snapshot.
     *
     * @param array $fragment
     * @param int $programId
     *
     * @return string
     */
    private function classFragmentSignature(array $fragment, int $programId): string
    {
        $subjects = collect($fragment['subjects'] ?? [])
            ->filter(fn (array $row): bool => (int)($row['program_id'] ?? 0) === $programId)
            ->map(fn (array $row): array => [
                'program_id' => $programId,
                'subject_id' => (int)($row['subject_id'] ?? 0),
                'sort_order' => (int)($row['sort_order'] ?? 0),
                'sessions' => is_array($row['sessions'] ?? null) ? $row['sessions'] : [],
                'giao_trinh_files' => is_array($row['giao_trinh_files'] ?? null)
                    ? array_values($row['giao_trinh_files'])
                    : array_values(array_filter(array_map(
                        'trim',
                        explode(',', (string)($row['giao_trinh_files'] ?? ''))
                    ))),
            ])
            ->sortBy(fn (array $row): string => sprintf(
                '%010d-%010d',
                $row['sort_order'],
                $row['subject_id']
            ))
            ->values()
            ->all();
        $exams = collect($fragment['exams'] ?? [])
            ->filter(fn (array $row): bool => (int)($row['program_id'] ?? 0) === $programId)
            ->map(fn (array $row): array => [
                'program_id' => $programId,
                'exam_id' => (int)($row['exam_id'] ?? 0),
                'sort_order' => (int)($row['sort_order'] ?? 0),
            ])
            ->sortBy(fn (array $row): string => sprintf('%010d-%010d', $row['sort_order'], $row['exam_id']))
            ->values()
            ->all();
        $surveys = collect($fragment['surveys'] ?? [])
            ->filter(fn (array $row): bool => (int)($row['program_id'] ?? 0) === $programId)
            ->map(fn (array $row): array => [
                'program_id' => $programId,
                'survey_id' => (int)($row['survey_id'] ?? 0),
                'sort_order' => (int)($row['sort_order'] ?? 0),
            ])
            ->sortBy(fn (array $row): string => sprintf('%010d-%010d', $row['sort_order'], $row['survey_id']))
            ->values()
            ->all();

        return hash('sha256', serialize(compact('subjects', 'exams', 'surveys')));
    }

    /**
     * Return a prior idempotent synchronization result.
     *
     * @param object $operation
     *
     * @return array
     */
    private function existingOperationResult(object $operation): array
    {
        $result = json_decode((string)$operation->result_json, true);

        if (is_array($result)) {
            $result['replayed'] = true;

            return $result;
        }

        return [
            'operation_id' => (int)$operation->id,
            'status' => (string)$operation->status,
            'completed' => [],
            'failed' => [],
            'class_count' => (int)$operation->class_count,
            'student_count' => (int)$operation->student_count,
            'replayed' => true,
        ];
    }
}
