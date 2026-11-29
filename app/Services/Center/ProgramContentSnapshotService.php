<?php

namespace App\Services\Center;

use App\Repository\Center\BaiTapVeNhaRepository;
use App\Repository\Center\ExamRepository;
use App\Repository\Center\ProgramContentSnapshotRepository;
use Illuminate\Support\Facades\DB;

class ProgramContentSnapshotService
{
    public function __construct(
        private readonly ProgramContentSnapshotRepository $snapshotRepository,
        private readonly BaiTapVeNhaRepository $homeworkRepository,
        private readonly ExamRepository $examRepository
    ) {
    }

    /**
     * Create and attach a program-owned homework snapshot.
     *
     * @param int $sourceId
     * @param int $programId
     * @param array $position
     * @param string $createdBy
     *
     * @return array|null
     */
    public function createHomework(int $sourceId, int $programId, array $position, string $createdBy): ?array
    {
        return $this->create($sourceId, $programId, $position, $createdBy, 'homework');
    }

    /**
     * Create and attach a program-owned exam snapshot.
     *
     * @param int $sourceId
     * @param int $programId
     * @param array $position
     * @param string $createdBy
     *
     * @return array|null
     */
    public function createExam(int $sourceId, int $programId, array $position, string $createdBy): ?array
    {
        return $this->create($sourceId, $programId, $position, $createdBy, 'exam');
    }

    /**
     * Copy content and persist its program lesson link in one transaction.
     *
     * @param int $sourceId
     * @param int $programId
     * @param array $position
     * @param string $createdBy
     * @param string $kind
     *
     * @return array|null
     */
    private function create(int $sourceId, int $programId, array $position, string $createdBy, string $kind): ?array
    {
        return DB::transaction(function () use ($sourceId, $programId, $position, $createdBy, $kind): ?array {
            $lessonIndex = (int)$position['lesson_index'];
            $itemIndex = (int)$position['item_index'];
            $target = $this->snapshotRepository->findForUpdate(
                $programId,
                (int)$position['subject_id'],
                $lessonIndex,
                $itemIndex
            );

            if (!$target) {
                return null;
            }

            $item = $target['item'];
            $allowedTypes = 'homework' === $kind ? ['hw', 'homework'] : ['center_exam'];

            if (!in_array($item['type'] ?? null, $allowedTypes, true)) {
                return null;
            }

            $currentId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

            if (!empty($item['program_copy'])) {
                if ($sourceId !== $currentId && $sourceId !== (int)($item['snapshot_source_id'] ?? 0)) {
                    return null;
                }

                $existing = 'homework' === $kind
                    ? $this->homeworkRepository->findProgramSnapshot($currentId, $programId)
                    : $this->examRepository->findProgramSnapshot($currentId, $programId);

                return $existing;
            }

            if ($currentId !== $sourceId) {
                return null;
            }

            $copy = 'homework' === $kind
                ? $this->homeworkRepository->copyForProgram($sourceId, $programId, $createdBy)
                : $this->examRepository->copyForProgram($sourceId, $programId, $createdBy);

            if (!$copy) {
                return null;
            }

            $this->snapshotRepository->attach(
                $target,
                $lessonIndex,
                $itemIndex,
                $sourceId,
                (int)$copy['id'],
                (string)($copy['ten'] ?? $copy['title'])
            );

            return $copy;
        });
    }
}
