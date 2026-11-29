<?php

namespace App\Repository\Center;

use App\Constants\HomepageConfigConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HomepageConfigRepository
{
    /**
     * Get homepage setting rows from database.
     *
     * @return Collection
     */
    public function getSettingRows(): Collection
    {
        return DB::table('table_settings')
            ->whereIn('key', array_keys(HomepageConfigConstants::SETTING_DEFAULTS))
            ->get(['key', 'value']);
    }

    /**
     * Persist homepage configuration settings.
     *
     * @param array $settings
     *
     * @return void
     */
    public function saveHomepageConfig(array $settings): void
    {
        $now = now();

        foreach ($settings as $key => $value) {
            if ($value === null) {
                continue;
            }

            DB::table('table_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => (string) $value,
                    'group' => HomepageConfigConstants::SETTINGS_GROUP,
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Get active course options for homepage course selection.
     *
     * @return Collection
     */
    public function getCourseOptions(): Collection
    {
        return $this->activeCourseQuery()
            ->orderBy('ten')
            ->get(['id', 'ten', 'trang_thai']);
    }

    /**
     * Get active free course options for homepage selection.
     *
     * @return Collection
     */
    public function getFreeCourseOptions(): Collection
    {
        return $this->applyFreeCourseConstraint($this->activeCourseQuery())
            ->orderBy('ten')
            ->get(['id', 'ten', 'trang_thai']);
    }

    /**
     * Get active courses by ids (selection order preserved).
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    public function getCoursesByIds(array $courseIds): Collection
    {
        if ($courseIds === []) {
            return collect();
        }

        $normalizedIds = array_values(array_unique(array_map('intval', $courseIds)));

        $query = DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereNull('kh.deleted_at')
            ->whereIn('kh.trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES)
            ->whereIn('kh.id', $normalizedIds)
            ->select([
                'kh.id',
                'kh.ten',
                'kh.thumbnail_url',
                'kh.hoc_phi',
                'kh.access_type',
                'kh.ngay_bat_dau',
                'kh.trang_thai',
                'ct.ten as program_name',
            ]);

        if ($normalizedIds !== []) {
            $placeholders = implode(',', array_fill(0, count($normalizedIds), '?'));
            $query->orderByRaw('FIELD(kh.id, ' . $placeholders . ')', $normalizedIds);
        }

        return $query->get();
    }

    /**
     * Keep only ids that still map to active courses.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function filterActiveCourseIds(array $courseIds): array
    {
        $normalizedIds = array_values(array_unique(array_filter(
            array_map('intval', $courseIds),
            fn (int $id): bool => $id > 0
        )));

        if ($normalizedIds === []) {
            return [];
        }

        $activeIds = DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES)
            ->whereIn('id', $normalizedIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $activeLookup = array_flip($activeIds);

        return array_values(array_filter(
            $normalizedIds,
            fn (int $id): bool => isset($activeLookup[$id])
        ));
    }

    /**
     * Keep only ids that still map to active free courses.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function filterFreeCourseIds(array $courseIds): array
    {
        $normalizedIds = array_values(array_unique(array_filter(
            array_map('intval', $courseIds),
            fn (int $id): bool => $id > 0
        )));

        if ($normalizedIds === []) {
            return [];
        }

        $activeIds = $this->applyFreeCourseConstraint($this->activeCourseQuery())
            ->whereIn('id', $normalizedIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $activeLookup = array_flip($activeIds);

        return array_values(array_filter(
            $normalizedIds,
            fn (int $id): bool => isset($activeLookup[$id])
        ));
    }

    /**
     * Base query for active, not-deleted courses.
     *
     * @return Builder
     */
    private function activeCourseQuery(): Builder
    {
        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', HomepageConfigConstants::COURSE_ACTIVE_STATUSES);
    }

    /**
     * Limit a course query to free courses.
     *
     * @param Builder $query
     *
     * @return Builder
     */
    private function applyFreeCourseConstraint(Builder $query): Builder
    {
        return $query->where(function ($innerQuery): void {
            $innerQuery->where('hoc_phi', 0)->orWhere('access_type', 'free');
        });
    }
}
