<?php

namespace App\Services\Center;

use App\Repository\Center\BaiTapVeNhaRepository;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\ExamRepository;
use Illuminate\Support\Facades\DB;

class ClassContentSnapshotService
{
    /**
     * Create a class content snapshot service.
     *
     * @param CenterClassRepository $classRepository
     * @param BaiTapVeNhaRepository $homeworkRepository
     * @param ExamRepository $examRepository
     *
     * @return void
     */
    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly BaiTapVeNhaRepository $homeworkRepository,
        private readonly ExamRepository $examRepository
    ) {
    }

    /**
     * Create and attach a class-owned homework snapshot.
     *
     * @param int $sourceId
     * @param int $classId
     * @param array $position
     * @param string $createdBy
     *
     * @return array|null
     */
    public function createHomework(int $sourceId, int $classId, array $position, string $createdBy): ?array
    {
        return $this->create($sourceId, $classId, $position, $createdBy, 'homework');
    }

    /**
     * Create and attach a class-owned exam snapshot.
     *
     * @param int $sourceId
     * @param int $classId
     * @param array $position
     * @param string $createdBy
     *
     * @return array|null
     */
    public function createExam(int $sourceId, int $classId, array $position, string $createdBy): ?array
    {
        return $this->create($sourceId, $classId, $position, $createdBy, 'exam');
    }

    /**
     * Copy content and persist its class lesson link in one transaction.
     *
     * @param int $sourceId
     * @param int $classId
     * @param array $position
     * @param string $createdBy
     * @param string $kind
     *
     * @return array|null
     */
    private function create(int $sourceId, int $classId, array $position, string $createdBy, string $kind): ?array
    {
        return DB::transaction(function () use ($sourceId, $classId, $position, $createdBy, $kind): ?array {
            $target = $this->classRepository->findClassCurriculumContentForUpdate(
                $classId,
                (int)$position['program_id'],
                (int)$position['subject_id'],
                (int)$position['lesson_index'],
                (int)$position['item_index']
            );

            if (!$target) {
                return null;
            }

            $item = $target['item'];
            $allowedTypes = 'homework' === $kind ? ['hw', 'homework'] : ['center_exam', 'exam'];

            if (!in_array($item['type'] ?? null, $allowedTypes, true)) {
                return null;
            }

            $currentId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

            if ($currentId !== $sourceId && $sourceId !== (int)($item['snapshot_source_id'] ?? 0)) {
                return null;
            }

            $existing = 'homework' === $kind
                ? $this->homeworkRepository->findClassSnapshot($currentId, $classId)
                : $this->examRepository->findClassSnapshot($currentId, $classId);

            if ($existing) {
                if (empty($item['class_copy'])) {
                    $this->classRepository->attachClassCurriculumContent(
                        $target,
                        $sourceId,
                        $currentId,
                        (string)($existing['ten'] ?? $existing['title'])
                    );
                }

                return $existing;
            }

            if (!empty($item['class_copy'])) {
                return null;
            }

            $copy = 'homework' === $kind
                ? $this->homeworkRepository->copyForClass($currentId, $classId, $createdBy)
                : $this->examRepository->copyForClass($currentId, $classId, $createdBy);

            if (!$copy) {
                return null;
            }

            $this->classRepository->attachClassCurriculumContent(
                $target,
                $currentId,
                (int)$copy['id'],
                (string)($copy['ten'] ?? $copy['title'])
            );

            return $copy;
        });
    }
}
