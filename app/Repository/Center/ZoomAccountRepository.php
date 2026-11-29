<?php

namespace App\Repository\Center;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ZoomAccountRepository
{
    /**
     * Find a Zoom account.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function find(int $id): ?object
    {
        return DB::table('table_center_zoom_accounts')
            ->select(
                'id',
                'email',
                'zoom_user_id',
                'user_type',
                'license_checked_at',
                'account_id',
                'client_id',
                'client_secret',
                'recording_mode',
                'is_active'
            )
            ->where('id', $id)
            ->first();
    }

    /**
     * Find active Zoom account.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findActive(int $id): ?object
    {
        return DB::table('table_center_zoom_accounts')
            ->select(
                'id',
                'email',
                'zoom_user_id',
                'user_type',
                'account_id',
                'client_id',
                'client_secret',
                'recording_mode'
            )
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get active Zoom accounts.
     *
     * @return Collection
     */
    public function getActive(): Collection
    {
        return DB::table('table_center_zoom_accounts')
            ->select(
                'id',
                'ten',
                'email',
                'zoom_user_id',
                'user_type',
                'account_id',
                'client_id',
                'client_secret',
                'recording_mode'
            )
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
    }

    /**
     * Check whether the Zoom account pool has an active account.
     *
     * @return bool
     */
    public function hasActive(): bool
    {
        return DB::table('table_center_zoom_accounts')
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get all Zoom accounts ordered by id.
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return DB::table('table_center_zoom_accounts')
            ->select(
                'id',
                'ten',
                'email',
                'zoom_user_id',
                'user_type',
                'license_checked_at',
                'account_id',
                'client_id',
                'recording_mode',
                'is_active',
                'created_at',
                'updated_at'
            )
            ->orderBy('id')
            ->get();
    }

    /**
     * Paginate Zoom accounts for the management page.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateForManagement(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = DB::table('table_center_zoom_accounts')
            ->select(
                'id',
                'ten',
                'email',
                'zoom_user_id',
                'user_type',
                'license_checked_at',
                'account_id',
                'client_id',
                'recording_mode',
                'is_active',
                'created_at',
                'updated_at'
            );

        if (!empty($filters['search'])) {
            $search = '%' . $filters['search'] . '%';
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->where('ten', 'like', $search)
                    ->orWhere('email', 'like', $search)
                    ->orWhere('account_id', 'like', $search)
                    ->orWhere('client_id', 'like', $search);
            });
        }

        if (null !== $filters['is_active']) {
            $query->where('is_active', $filters['is_active']);
        }

        if (!empty($filters['recording_mode'])) {
            $query->where('recording_mode', $filters['recording_mode']);
        }

        return $query
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get Zoom account management statistics.
     *
     * @return object
     */
    public function getManagementStats(): object
    {
        return DB::table('table_center_zoom_accounts')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active')
            ->selectRaw('SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) AS inactive')
            ->first();
    }

    /**
     * Count future meetings grouped by Zoom account.
     *
     * @param string $fromDate
     *
     * @return Collection
     */
    public function getFutureMeetingCounts(string $fromDate): Collection
    {
        return DB::table('table_center_online_session')
            ->select('zoom_account_id')
            ->selectRaw('COUNT(*) AS meeting_count')
            ->whereNotNull('zoom_account_id')
            ->where('ngay_hoc', '>=', $fromDate)
            ->groupBy('zoom_account_id')
            ->get()
            ->keyBy('zoom_account_id');
    }

    /**
     * Update a Zoom account.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function update(int $id, array $data): int
    {
        return DB::table('table_center_zoom_accounts')
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Update license metadata when the tested account identity is still current.
     *
     * @param int $id
     * @param object $testedAccount
     * @param array $data
     *
     * @return bool
     */
    public function updateLicenseMetadataIfCurrent(int $id, object $testedAccount, array $data): bool
    {
        $query = DB::table('table_center_zoom_accounts')
            ->where('id', $id)
            ->where('email', $testedAccount->email)
            ->where('account_id', $testedAccount->account_id)
            ->where('client_id', $testedAccount->client_id);

        if (0 < (clone $query)->update($data)) {
            return true;
        }

        return $query
            ->where('zoom_user_id', $data['zoom_user_id'])
            ->where('user_type', $data['user_type'])
            ->exists();
    }

    /**
     * Insert a new Zoom account and return its ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertGetId(array $data): int
    {
        return DB::table('table_center_zoom_accounts')
            ->insertGetId($data);
    }

    /**
     * Toggle the active state of a Zoom account.
     *
     * @param int $id
     *
     * @return bool
     */
    public function toggleActive(int $id): bool
    {
        return 0 < DB::table('table_center_zoom_accounts')
            ->where('id', $id)
            ->update([
                'is_active' => DB::raw('NOT is_active'),
                'updated_at' => now(),
            ]);
    }

    /**
     * Delete a Zoom account.
     *
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        return 0 < DB::table('table_center_zoom_accounts')
            ->where('id', $id)
            ->delete();
    }
}
