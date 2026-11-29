<?php

namespace App\Repository\Center;

use App\Constants\SupportRequestConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SupportRequestRepository
{
    /**
     * Get paginated support request list.
     *
     * @param string|array|null $createdBy
     * @param string|null $category
     * @param string|null $priority
     * @param string|null $status
     * @param string|null $search
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getRequests(
        string|array|null $createdBy = null,
        ?string $category = null,
        ?string $priority = null,
        ?string $status = null,
        ?string $search = null,
        int $perPage = SupportRequestConstants::LIST_PER_PAGE
    ): LengthAwarePaginator {
        $query = DB::table(SupportRequestConstants::TABLE . ' AS sr')
            ->select($this->requestColumns());

        if ($createdBy) {
            if (is_array($createdBy)) {
                $query->whereIn('sr.created_by', $createdBy);
            } else {
                $query->where('sr.created_by', $createdBy);
            }
        }

        if ($category && isset(SupportRequestConstants::CATEGORIES[$category])) {
            $query->where('sr.category', $category);
        }

        if ($priority && in_array($priority, SupportRequestConstants::PRIORITIES, true)) {
            $query->where('sr.priority', $priority);
        }

        if ($status && in_array($status, SupportRequestConstants::STATUSES, true)) {
            $query->where('sr.status', $status);
        }

        if ($search) {
            $keyword = '%' . trim($search) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('sr.title', 'like', $keyword)
                    ->orWhere('sr.ticket_code', 'like', $keyword)
                    ->orWhere('sr.description', 'like', $keyword)
                    ->orWhere('sr.created_by_name', 'like', $keyword)
                    ->orWhere('sr.requester_name', 'like', $keyword)
                    ->orWhere('sr.requester_email', 'like', $keyword)
                    ->orWhere('sr.requester_phone', 'like', $keyword)
                    ->orWhere('sr.created_by', 'like', $keyword);
            });
        }

        return $query->orderBy('sr.id', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get support requests created by any student identifier.
     *
     * @param array $createdByValues
     * @param string|null $category
     * @param string|null $status
     * @param string|null $search
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getStudentRequests(
        array $createdByValues,
        ?string $category = null,
        ?string $status = null,
        ?string $search = null,
        int $perPage = SupportRequestConstants::LIST_PER_PAGE
    ): LengthAwarePaginator {
        $query = DB::table(SupportRequestConstants::TABLE . ' AS sr')
            ->where('sr.created_by_role', SupportRequestConstants::ROLE_STUDENT)
            ->whereIn('sr.created_by', $createdByValues)
            ->select($this->requestColumns());

        if ($category && isset(SupportRequestConstants::CATEGORIES[$category])) {
            $query->where('sr.category', $category);
        }

        if ($status && in_array($status, SupportRequestConstants::STATUSES, true)) {
            $query->where('sr.status', $status);
        }

        if ($search) {
            $keyword = '%' . trim($search) . '%';
            $query->where(function ($builder) use ($keyword) {
                $builder->where('sr.title', 'like', $keyword)
                    ->orWhere('sr.ticket_code', 'like', $keyword)
                    ->orWhere('sr.description', 'like', $keyword);
            });
        }

        return $query->orderByDesc('sr.id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a student support request by ID and creator identifiers.
     *
     * @param int $id
     * @param array $createdByValues
     *
     * @return object|null
     */
    public function findStudentRequest(int $id, array $createdByValues): ?object
    {
        return DB::table(SupportRequestConstants::TABLE . ' AS sr')
            ->where('sr.id', $id)
            ->where('sr.created_by_role', SupportRequestConstants::ROLE_STUDENT)
            ->whereIn('sr.created_by', $createdByValues)
            ->select($this->requestColumns())
            ->first();
    }

    /**
     * Find a student support request by its idempotency key.
     *
     * @param array $createdByValues
     * @param string $idempotencyKey
     *
     * @return object|null
     */
    public function findStudentRequestByIdempotencyKey(array $createdByValues, string $idempotencyKey): ?object
    {
        return DB::table(SupportRequestConstants::TABLE)
            ->where('created_by_role', SupportRequestConstants::ROLE_STUDENT)
            ->whereIn('created_by', $createdByValues)
            ->where('idempotency_key', $idempotencyKey)
            ->select('id', 'ticket_code')
            ->first();
    }

    /**
     * Find support request by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        return DB::table(SupportRequestConstants::TABLE)
            ->where('id', $id)
            ->first();
    }

    /**
     * Insert a new support request.
     *
     * @param array $data
     *
     * @return int
     */
    public function insert(array $data): int
    {
        return DB::table(SupportRequestConstants::TABLE)->insertGetId($data);
    }

    /**
     * Insert a support request and assign its ticket code atomically.
     *
     * @param array $data
     * @param string $ticketDate
     *
     * @return array
     */
    public function insertWithTicketCode(array $data, string $ticketDate): array
    {
        return DB::transaction(function () use ($data, $ticketDate): array {
            $id = DB::table(SupportRequestConstants::TABLE)->insertGetId($data);
            $ticketCode = 'HT-' . $ticketDate . '-' . str_pad((string)$id, 4, '0', STR_PAD_LEFT);

            DB::table(SupportRequestConstants::TABLE)
                ->where('id', $id)
                ->update([
                    'ticket_code' => $ticketCode,
                    'updated_at' => now(),
                ]);

            return [
                'id' => $id,
                'ticket_code' => $ticketCode,
            ];
        });
    }

    /**
     * Update support request ticket code.
     *
     * @param int $id
     * @param string $code
     *
     * @return bool
     */
    public function updateTicketCode(int $id, string $code): bool
    {
        return DB::table(SupportRequestConstants::TABLE)
            ->where('id', $id)
            ->update([
                'ticket_code' => $code,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Update support request status, priority and response note.
     *
     * @param int $id
     * @param string $status
     * @param string|null $priority
     * @param string|null $responseNote
     * @param string $resolvedBy
     *
     * @return bool
     */
    public function updateStatusAndNote(int $id, string $status, ?string $priority, ?string $responseNote, string $resolvedBy): bool
    {
        $updateData = [
            'status' => $status,
            'response_note' => $responseNote,
            'resolved_by' => $resolvedBy,
            'resolved_at' => now(),
            'updated_at' => now(),
        ];

        if ($priority && in_array($priority, SupportRequestConstants::PRIORITIES, true)) {
            $updateData['priority'] = $priority;
        }

        return DB::table(SupportRequestConstants::TABLE)
            ->where('id', $id)
            ->update($updateData) > 0;
    }

    /**
     * Delete support request by ID.
     *
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        return DB::table(SupportRequestConstants::TABLE)
            ->where('id', $id)
            ->delete() > 0;
    }

    /**
     * Get support request columns required by consumers.
     *
     * @return array
     */
    private function requestColumns(): array
    {
        return [
            'sr.id',
            'sr.ticket_code',
            'sr.title',
            'sr.category',
            'sr.priority',
            'sr.description',
            'sr.attachments_json',
            'sr.status',
            'sr.response_note',
            'sr.resolved_by',
            'sr.resolved_at',
            'sr.created_by',
            'sr.created_by_name',
            'sr.created_by_role',
            'sr.requester_name',
            'sr.requester_email',
            'sr.requester_phone',
            'sr.source_channel',
            'sr.created_at',
            'sr.updated_at',
        ];
    }
}
