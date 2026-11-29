<?php

namespace App\Handler\Center;

use App\Constants\CenterStudentTagConstants;
use App\Repository\Center\CenterStudentTagRepository;
use App\Services\Center\CenterStudentTagService;
use App\Validators\Request\CenterStudentTagValidator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterStudentTagHandler
{
    public function __construct(
        private readonly CenterStudentTagService $tagService,
        private readonly CenterStudentTagRepository $tagRepository,
        private readonly CenterStudentTagValidator $validator
    ) {
    }

    /**
     * Attach tag catalog and per-student keys to class show data.
     *
     * @param array $data
     * @param int $classId
     *
     * @return array
     */
    public function withClassShowTagData(array $data, int $classId): array
    {
        $data['studentTagCatalog'] = $this->tagService->getTagCatalog();
        $data['studentTagsByMasv'] = $this->mapKeysByMasv(
            $this->tagRepository->getActiveTagKeysByClass($classId)
        );
        $data['studentTagToggleUrl'] = route(CenterStudentTagConstants::ROUTE_CLASS_TOGGLE, ['id' => $classId]);

        return $data;
    }

    /**
     * Toggle a tag from class detail.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function toggleFromClass(Request $request, int $classId): array
    {
        $validated = $this->validator->validateToggle($request);
        $masv = trim((string) $validated['masv']);

        if (!$this->isEnrolled($masv, $classId)) {
            return [
                'success' => false,
                'message' => CenterStudentTagConstants::FLASH_NOT_ENROLLED,
            ];
        }

        $activeKeys = $this->tagService->toggleTag(
            $masv,
            $classId,
            (string) $validated['tag_key'],
            $this->currentActor()
        );

        return [
            'success' => true,
            'message' => CenterStudentTagConstants::FLASH_UPDATED,
            'masv' => $masv,
            'tags' => $this->tagService->mapTagKeys($activeKeys),
            'active_keys' => $activeKeys,
        ];
    }

    /**
     * Toggle a tag from student detail.
     *
     * @param Request $request
     * @param string $masv
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function toggleFromStudent(Request $request, string $masv): array
    {
        $validated = $this->validator->validateStudentToggle($request);
        $classId = (int) $validated['center_lhp_id'];

        if (!$this->isEnrolled($masv, $classId)) {
            return [
                'success' => false,
                'message' => CenterStudentTagConstants::FLASH_NOT_ENROLLED,
            ];
        }

        $activeKeys = $this->tagService->toggleTag(
            $masv,
            $classId,
            (string) $validated['tag_key'],
            $this->currentActor()
        );

        return [
            'success' => true,
            'message' => CenterStudentTagConstants::FLASH_UPDATED,
            'masv' => $masv,
            'center_lhp_id' => $classId,
            'tags' => $this->tagService->mapTagKeys($activeKeys),
            'active_keys' => $activeKeys,
        ];
    }

    /**
     * Attach active tags onto student enrollments.
     *
     * @param array $enrollments
     * @param string $masv
     *
     * @return array
     */
    public function attachEnrollmentTags(array $enrollments, string $masv): array
    {
        $keysByClass = $this->tagRepository->getActiveTagKeysByStudent($masv);

        foreach ($enrollments as $enrollment) {
            $classId = (int) ($enrollment->center_lhp_id ?? 0);
            $enrollment->attention_tags = $this->tagService->mapTagKeys($keysByClass[$classId] ?? []);
            $enrollment->attention_tag_keys = $keysByClass[$classId] ?? [];
        }

        return $enrollments;
    }

    /**
     * Get tag catalog for student detail.
     *
     * @return array
     */
    public function getTagCatalog(): array
    {
        return $this->tagService->getTagCatalog();
    }

    /**
     * Check enrollment in class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    private function isEnrolled(string $masv, int $classId): bool
    {
        return $this->tagRepository->isEnrolled($masv, $classId);
    }

    /**
     * Current PDT actor email.
     *
     * @return string
     */
    private function currentActor(): string
    {
        return (string) (session('emailtrungtam') ?: session('email') ?: session('emailadmin') ?: '');
    }

    /**
     * Map raw keys by masv to display objects.
     *
     * @param array $keysByMasv
     *
     * @return array
     */
    private function mapKeysByMasv(array $keysByMasv): array
    {
        $mapped = [];

        foreach ($keysByMasv as $masv => $keys) {
            $mapped[$masv] = $this->tagService->mapTagKeys($keys);
        }

        return $mapped;
    }
}
