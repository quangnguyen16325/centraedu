<?php

namespace App\Services\Api;

use App\Constants\CenterClassAssignmentConstants;
use App\Repository\Api\MobileDiscoveryRepository;
use App\Repository\Center\HocVienKhoaHocRepository;
use App\Services\Center\StudentCurriculumService;
use App\Services\Center\CenterClassStatusHelper;
use Illuminate\Support\Collection;

class MobileDiscoveryService
{
    public function __construct(
        private readonly MobileDiscoveryRepository $repository,
        private readonly HocVienKhoaHocRepository $studentRepository,
        private readonly StudentCurriculumService $curriculumService,
        private readonly CenterClassStatusHelper $statusHelper
    ) {
    }

    /**
     * Resolve class programs through the same access policy as the class list.
     *
     * @param string $studentCode
     *
     * @return Collection
     */
    public function classContexts(string $studentCode): Collection
    {
        $ids = $this->studentRepository->getStudentActiveEnrolledClassIds($studentCode, CenterClassAssignmentConstants::STUDENT_CLASS_STATUSES);
        $classes = $this->repository->getClassContexts($ids)->reject(function (object $class): bool {
            $status = $this->statusHelper->resolveClassStatus($class);

            return in_array($status['status'], [CenterClassAssignmentConstants::CLASS_STATUS_LOCKED, CenterClassAssignmentConstants::CLASS_STATUS_CANCELLED], true)
                || in_array($class->trang_thai, [CenterClassAssignmentConstants::CLASS_STATUS_LOCKED, CenterClassAssignmentConstants::CLASS_STATUS_CANCELLED], true);
        })->values();
        $programs = $this->curriculumService->getClassProgramIdsForClasses($classes);

        return $classes->map(function (object $class) use ($programs): object {
            $snapshot = json_decode((string)($class->curriculum_override_json ?? ''), true);
            $class->program_ids = is_array($snapshot) && isset($snapshot['program_ids'], $snapshot['subjects'], $snapshot['exams'], $snapshot['surveys'])
                ? array_values(array_unique(array_filter(array_map('intval', $snapshot['program_ids']))))
                : ($programs[(int)$class->id] ?? []);

            return $class;
        });
    }

    /**
     * Return program filters backed by the student's keyword-free search scope.
     *
     * @param string $studentCode
     *
     * @return Collection
     */
    public function categories(string $studentCode): Collection
    {
        $classes = $this->classContexts($studentCode);
        $searchableIds = $this->repository->searchableClassIds($classes->pluck('id')->all());
        $programIds = $classes->whereIn('id', $searchableIds)->pluck('program_ids')
            ->flatten()->unique()->values()->all();

        return $this->repository->searchablePrograms($programIds);
    }

    /**
     * Resolve labels for authorized class program IDs.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function programMetadata(array $ids): Collection
    {
        return $this->repository->programMetadata($ids);
    }

    /**
     * Search courses and authorized student content with one class context map.
     *
     * @param string $studentCode
     * @param string $term
     * @param int|null $programId
     *
     * @return array
     */
    public function search(string $studentCode, string $term, ?int $programId): array
    {
        $classes = $this->classContexts($studentCode)
            ->filter(fn (object $class): bool => null === $programId || in_array($programId, $class->program_ids, true));
        $ids = $classes->pluck('id')->all();
        $courses = $this->repository->searchCourses($term, $programId)->map(fn (object $row): array => ['type' => 'course'] + (array)$row);
        $classRows = $this->repository->searchClasses($ids, $term)->map(fn (object $row): array => ['type' => 'class'] + (array)$row);
        $homework = $this->repository->searchHomework($ids, $term)->map(fn (object $row): array => ['type' => 'homework'] + (array)$row);

        return ['results' => $courses->concat($classRows)->concat($homework)->values()];
    }
}
