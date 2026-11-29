<?php

namespace App\Services\Api;

use App\Repository\Center\SinhVienHomeWorkRepository;
use App\Services\Center\StudentCurriculumService;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class StudentHomeworkScopeService
{
    public function __construct(
        private readonly SinhVienHomeWorkRepository $repository,
        private readonly StudentCurriculumService $curriculumService
    ) {
    }

    /**
     * Resolve actual homework contexts without expanding the program library.
     *
     * @param string $studentCode
     * @param int|null $homeworkId
     * @param int|null $classId
     *
     * @return array
     */
    public function getData(string $studentCode, ?int $homeworkId = null, ?int $classId = null): array
    {
        $classes = $this->repository->getMobileEnrolledClasses($studentCode, $classId);
        $classIds = $classes->pluck('id')->map(fn ($id): int => (int)$id)->all();
        $homework = collect();

        if (empty($classIds)) {
            return ['enrolledClasses' => $classes, 'homework' => $homework];
        }

        $curriculumIds = $this->curriculumService->getHomeworkIdsByClass($classIds, true);
        $ids = collect($curriculumIds)->flatten()->map(fn ($id): int => (int)$id)
            ->when(null !== $homeworkId, fn (Collection $items): Collection => $items->filter(fn (int $id): bool => $id === $homeworkId))
            ->unique()->values()->all();
        $direct = $this->repository->getMobileDirectHomework($classIds, $homeworkId);
        $resources = $this->repository->getMobileHomeworkResources($ids);
        $programs = $this->repository->getHomeworkProgramMetadata(
            $direct->merge($resources)->pluck('program_id')->filter()->unique()->all()
        );

        $directByClass = $direct->groupBy('center_lhp_id');

        foreach ($classes as $class) {
            $id = (int)$class->id;
            $linkedIds = array_map('intval', $curriculumIds[$id] ?? []);
            $linkedIdSet = array_fill_keys($linkedIds, true);
            $items = $directByClass->get($id, collect())->keyBy('id');

            foreach ($linkedIds as $resourceId) {
                $resource = $resources->get((int)$resourceId);

                if ($resource && (empty($resource->center_lhp_id) || (int)$resource->center_lhp_id === $id)) {
                    $items->put((int)$resourceId, $resource);
                }
            }

            foreach ($items as $resource) {
                $item = clone $resource;
                $item->center_lhp_id_fk = $id;
                $item->group_key = 'class_' . $id;
                $item->khoa_hoc_id = $class->khoa_hoc_id;
                $item->ten_lop = $class->ten_lop;
                $item->ten_khoa_hoc = $class->ten_khoa_hoc;
                $item->ten_chuong_trinh = $class->ten_chuong_trinh;
                $item->ten_gv = $class->ten_gv;
                $item->tieu_de = $item->ten;
                $item->in_curriculum = isset($linkedIdSet[(int)$item->id]);
                $item->source = $item->in_curriculum ? 'curriculum' : 'direct_assignment';
                $program = $programs->get((int)($item->program_id ?? 0));
                $text = $item->ten . ' ' . ($class->ten_chuong_trinh ?? '') . ' ' . ($class->program_tags ?? '')
                    . ' ' . ($program->ten ?? '') . ' ' . ($program->tags ?? '');
                $item->is_jlpt_context = 1 === preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $text);
                $homework->push($item);
            }
        }

        return [
            'enrolledClasses' => $classes,
            'homework' => $homework->unique(fn (object $item): string => $item->center_lhp_id_fk . ':' . $item->id)
                ->sortByDesc(fn (object $item) => $item->han_nop ?? $item->created_at ?? null)->values(),
        ];
    }

    /**
     * Select one authorized class context for detail or mutation.
     *
     * @param string $studentCode
     * @param int $homeworkId
     * @param int|null $classId
     *
     * @throws InvalidArgumentException
     *
     * @return object|null
     */
    public function find(string $studentCode, int $homeworkId, ?int $classId): ?object
    {
        $items = $this->getData($studentCode, $homeworkId, $classId)['homework'];

        if (null === $classId && $items->count() > 1) {
            throw new InvalidArgumentException('Vui lòng chọn lớp trước khi xem hoặc nộp bài tập.');
        }

        return $items->first();
    }
}
