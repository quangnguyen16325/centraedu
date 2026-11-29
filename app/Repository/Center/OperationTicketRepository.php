<?php

namespace App\Repository\Center;

use App\Constants\OperationTicketConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class OperationTicketRepository
{
    /**
     * Get paginated ticket list with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getTickets(array $filters, int $perPage = OperationTicketConstants::LIST_PER_PAGE): LengthAwarePaginator
    {
        $query = $this->baseTicketQuery();
        $this->applyFilters($query, $filters);

        return $query->orderByDesc('t.created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a ticket by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        return DB::table(OperationTicketConstants::TABLE)
            ->where('id', $id)
            ->first();
    }

    /**
     * Find a student by student code.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findStudentByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->select('masv', 'hodem', 'ten', 'email')
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Insert a new ticket record.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::table(OperationTicketConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update a ticket record.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function update(int $id, array $data): int
    {
        return DB::table(OperationTicketConstants::TABLE)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Update ticket status.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updateStatus(int $id, array $data): int
    {
        return $this->update($id, $data);
    }

    /**
     * Delete a ticket by ID.
     *
     * @param int $id
     *
     * @return int
     */
    public function delete(int $id): int
    {
        return DB::table(OperationTicketConstants::TABLE)
            ->where('id', $id)
            ->delete();
    }

    /**
     * Count tickets by status.
     *
     * @return array
     */
    public function countByStatus(): array
    {
        $rows = DB::table(OperationTicketConstants::TABLE)
            ->select('trang_thai', DB::raw('COUNT(*) AS total'))
            ->groupBy('trang_thai')
            ->pluck('total', 'trang_thai')
            ->toArray();

        $counts = [];
        foreach (OperationTicketConstants::STATUSES as $status) {
            $counts[$status] = (int)($rows[$status] ?? 0);
        }

        return $counts;
    }

    /**
     * Build base query with student join.
     *
     * @return Builder
     */
    private function baseTicketQuery(): Builder
    {
        return DB::table(OperationTicketConstants::TABLE . ' AS t')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('t.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->select(
                't.*',
                DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')) AS student_name"),
                'sv.email AS student_email'
            );
    }

    /**
     * Apply list filters to the ticket query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        $status = $filters['trang_thai'] ?? null;
        $search = $filters['search'] ?? null;

        if ($status && in_array($status, OperationTicketConstants::STATUSES, true)) {
            $query->where('t.trang_thai', $status);
        }

        if ($search) {
            $keyword = "%{$search}%";
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('t.title', 'LIKE', $keyword)
                    ->orWhere('t.masv', 'LIKE', $keyword)
                    ->orWhere('t.description', 'LIKE', $keyword)
                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))"), 'LIKE', $keyword);
            });
        }

        $this->applyDateRange($query, 't.created_at', $filters['created_from'] ?? null, $filters['created_to'] ?? null);
        $this->applyDateRange($query, 't.resolved_at', $filters['resolved_from'] ?? null, $filters['resolved_to'] ?? null);
    }

    /**
     * Apply an inclusive date range to a timestamp column.
     *
     * @param Builder $query
     * @param string $column
     * @param string|null $from
     * @param string|null $to
     *
     * @return void
     */
    private function applyDateRange(Builder $query, string $column, ?string $from, ?string $to): void
    {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }

        if ($to) {
            $query->whereDate($column, '<=', $to);
        }
    }
}
