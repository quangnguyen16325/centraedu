<?php

namespace App\Services\Center;

use App\Constants\CenterStudentTagConstants;
use App\Repository\Center\CenterStudentTagRepository;
use Illuminate\Support\Collection;

class CenterStudentTagService
{
    public function __construct(
        private readonly CenterStudentTagRepository $repository
    ) {
    }

    /**
     * Toggle a tag on a class enrollment and return active keys.
     *
     * @param string $masv
     * @param int $classId
     * @param string $tagKey
     * @param string $actor
     *
     * @return array
     */
    public function toggleTag(string $masv, int $classId, string $tagKey, string $actor): array
    {
        $existing = $this->repository->findEnrollmentTag($masv, $classId, $tagKey);
        $now = now();
        $expiresAt = $this->resolveExpiresAt($classId, $tagKey);

        if (!$existing) {
            $this->repository->insertTag([
                'masv' => $masv,
                'center_lhp_id' => $classId,
                'tag_key' => $tagKey,
                'is_active' => true,
                'expires_at' => $expiresAt,
                'created_by' => $actor,
                'removed_by' => null,
                'removed_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return $this->activeKeysForStudent($masv, $classId);
        }

        $isActive = (bool) $existing->is_active && (
            empty($existing->expires_at) || $existing->expires_at > $now
        );

        if ($isActive) {
            $this->repository->updateTag((int) $existing->id, [
                'is_active' => false,
                'removed_by' => $actor,
                'removed_at' => $now,
                'updated_at' => $now,
            ]);

            return $this->activeKeysForStudent($masv, $classId);
        }

        $this->repository->updateTag((int) $existing->id, [
            'is_active' => true,
            'expires_at' => $expiresAt,
            'created_by' => $actor,
            'removed_by' => null,
            'removed_at' => null,
            'updated_at' => $now,
        ]);

        return $this->activeKeysForStudent($masv, $classId);
    }

    /**
     * Build attention list rows for teacher dashboard.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getDashboardAttentionStudents(array $classIds): Collection
    {
        $rows = $this->repository->getActiveAttentionStudents($classIds);
        $grouped = [];

        foreach ($rows as $row) {
            $key = $row->masv . ':' . $row->center_lhp_id;

            if (!isset($grouped[$key])) {
                $grouped[$key] = (object) [
                    'masv' => $row->masv,
                    'name' => trim(($row->hodem ?? '') . ' ' . ($row->ten ?? '')) ?: (string) $row->masv,
                    'class_id' => (int) $row->center_lhp_id,
                    'class_name' => $row->ten_lop ?: ($row->ma_lop ?: ('Lớp #' . $row->center_lhp_id)),
                    'class_url' => '/gv/center/lop-hoc/' . $row->center_lhp_id,
                    'tags' => [],
                ];
            }

            $grouped[$key]->tags[] = $this->mapTag((string) $row->tag_key);
        }

        return collect(array_values($grouped));
    }

    /**
     * Map tag keys to display objects.
     *
     * @param array $tagKeys
     *
     * @return array
     */
    public function mapTagKeys(array $tagKeys): array
    {
        $mapped = [];

        foreach ($tagKeys as $tagKey) {
            $mapped[] = $this->mapTag((string) $tagKey);
        }

        return $mapped;
    }

    /**
     * Get catalog of available tags for admin UI.
     *
     * @return array
     */
    public function getTagCatalog(): array
    {
        $catalog = [];

        foreach (CenterStudentTagConstants::TAGS as $tagKey) {
            $catalog[] = $this->mapTag($tagKey);
        }

        return $catalog;
    }

    /**
     * Map a single tag key to display data.
     *
     * @param string $tagKey
     *
     * @return object
     */
    public function mapTag(string $tagKey): object
    {
        $colors = CenterStudentTagConstants::TAG_COLORS[$tagKey]
            ?? ['bg' => '#f1f5f9', 'color' => '#475569'];

        return (object) [
            'key' => $tagKey,
            'label' => CenterStudentTagConstants::TAG_LABELS[$tagKey] ?? $tagKey,
            'bg' => $colors['bg'],
            'color' => $colors['color'],
        ];
    }

    /**
     * Resolve expiry for course-ending tags from class end date.
     *
     * @param int $classId
     * @param string $tagKey
     *
     * @return string|null
     */
    private function resolveExpiresAt(int $classId, string $tagKey): ?string
    {
        if (CenterStudentTagConstants::TAG_COURSE_ENDING !== $tagKey) {
            return null;
        }

        $endDate = $this->repository->getClassEndDate($classId);

        if (!$endDate) {
            return null;
        }

        return $endDate . ' 23:59:59';
    }

    /**
     * Get active tag keys for one enrollment.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return array
     */
    private function activeKeysForStudent(string $masv, int $classId): array
    {
        $byClass = $this->repository->getActiveTagKeysByClass($classId);

        return array_values($byClass[$masv] ?? []);
    }
}
