<?php

namespace App\Repository\Center;

use App\Constants\CommonConstants;
use App\Constants\CompanyPolicyConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use stdClass;

class CompanyPolicyRepository
{
    /**
     * Get paginated company policy list with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPolicies(
        array $filters,
        int $perPage = CommonConstants::DEFAULT_PAGINATION_LIMIT
    ): LengthAwarePaginator {
        $query = $this->basePolicyQuery();

        $status = $filters['status'] ?? null;
        $type = $filters['type'] ?? null;
        $search = $filters['search'] ?? null;

        if ($status) {
            $query->where('status', $status);
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($search) {
            $keyword = '%' . trim((string) $search) . '%';
            $query->where('title', 'LIKE', $keyword);
        }

        return $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Count policies grouped by status.
     *
     * @return array
     */
    public function countByStatus(): array
    {
        return DB::table(CompanyPolicyConstants::TABLE)
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Find one company policy by id.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findById(int $id): ?stdClass
    {
        $row = DB::table(CompanyPolicyConstants::TABLE)
            ->select(CompanyPolicyConstants::DETAIL_COLUMNS)
            ->where('id', $id)
            ->first();

        return $row ?: null;
    }

    /**
     * Find the latest active company policy by type.
     *
     * @param string $type
     *
     * @return stdClass|null
     */
    public function findActiveByType(string $type): ?stdClass
    {
        $row = DB::table(CompanyPolicyConstants::TABLE)
            ->select(CompanyPolicyConstants::DETAIL_COLUMNS)
            ->where('type', $type)
            ->where('status', CompanyPolicyConstants::STATUS_ACTIVE)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();

        return $row ?: null;
    }

    /**
     * Insert a new company policy row.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertPolicy(array $data): int
    {
        return (int) DB::table(CompanyPolicyConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update an existing company policy row.
     *
     * @param int $id
     * @param array $data
     *
     * @return void
     */
    public function updatePolicy(int $id, array $data): void
    {
        DB::table(CompanyPolicyConstants::TABLE)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Delete a company policy row by id.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deletePolicy(int $id): bool
    {
        return (bool) DB::table(CompanyPolicyConstants::TABLE)
            ->where('id', $id)
            ->delete();
    }

    /**
     * Build base query for company policy list columns.
     *
     * @return Builder
     */
    private function basePolicyQuery(): Builder
    {
        return DB::table(CompanyPolicyConstants::TABLE)
            ->select(CompanyPolicyConstants::LIST_COLUMNS);
    }
}
