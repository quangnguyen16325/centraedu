<?php

namespace App\Repository\Center;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminLmsConfigRepository
{
    /**
     * Get paginated LMS configurations with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getLmsConfigsPaginated(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = DB::table('table_center_lms_config as cfg')
            ->leftJoin('table_center_lophocphan as lhp', 'cfg.center_lhp_id', '=', 'lhp.id')
            ->select([
                'cfg.id',
                'cfg.ten_he_thong',
                'cfg.loai',
                'cfg.api_url',
                'cfg.center_lhp_id',
                'cfg.is_active',
                'cfg.ghi_chu',
                'cfg.created_at',
                'lhp.ten_lop',
                'lhp.ma_lop',
            ]);

        if (!empty($filters['loai'])) {
            $query->where('cfg.loai', $filters['loai']);
        }

        if (isset($filters['trang_thai']) && '' !== (string)$filters['trang_thai']) {
            $query->where('cfg.is_active', (int)$filters['trang_thai']);
        }

        if (!empty($filters['keyword'])) {
            $keyword = trim((string)$filters['keyword']);
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('cfg.ten_he_thong', 'like', '%' . $keyword . '%')
                    ->orWhere('cfg.api_url', 'like', '%' . $keyword . '%')
                    ->orWhere('lhp.ten_lop', 'like', '%' . $keyword . '%');
            });
        }

        return $query->orderByDesc('cfg.created_at')->orderByDesc('cfg.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get list of center classes for select dropdowns.
     *
     * @return Collection
     */
    public function getClassesList(): Collection
    {
        if (!Schema::hasTable('table_center_lophocphan')) {
            return collect();
        }

        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->select(['id', 'ten_lop', 'ma_lop'])
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Check whether a linked class is available.
     *
     * @param int $id
     *
     * @return bool
     */
    public function classExists(int $id): bool
    {
        return DB::table('table_center_lophocphan')->where('id', $id)->whereNull('deleted_at')->exists();
    }

    /**
     * Update an existing connection atomically, including unchanged payloads.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateLmsConfig(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data): bool {
            $record = DB::table('table_center_lms_config')->where('id', $id)->lockForUpdate()->first(['id']);

            if (!$record) {
                return false;
            }

            DB::table('table_center_lms_config')->where('id', $id)->update($data);

            return true;
        });
    }

    /**
     * Insert a new LMS configuration record.
     *
     * @param array $data
     *
     * @return int
     */
    public function createLmsConfig(array $data): int
    {
        return DB::table('table_center_lms_config')->insertGetId($data);
    }

    /**
     * Toggle active state of LMS configuration.
     *
     * @param int $id
     *
     * @return bool
     */
    public function toggleLmsConfigStatus(int $id): bool
    {
        return (bool)DB::table('table_center_lms_config')
            ->where('id', $id)
            ->update([
                'is_active' => DB::raw('CASE WHEN is_active = 1 THEN 0 ELSE 1 END'),
                'updated_at' => now(),
            ]);
    }

    /**
     * Delete LMS configuration record by ID.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteLmsConfig(int $id): bool
    {
        return (bool)DB::table('table_center_lms_config')->where('id', $id)->delete();
    }
}
