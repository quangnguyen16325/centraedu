<?php

namespace App\Handler\Center;

use App\Constants\OperationTicketConstants;
use App\Repository\Center\OperationTicketRepository;
use Carbon\Carbon;

class OperationTicketHandler
{
    public function __construct(
        private readonly OperationTicketRepository $repository
    ) {
    }

    /**
     * Get ticket index data for view.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getIndexData(array $filters): array
    {
        $rows = $this->repository->getTickets($filters);
        $rows->getCollection()->transform(function (object $ticket): object {
            $ticket->created_at_display = $this->formatDateTime($ticket->created_at ?? null);
            $ticket->resolved_at_display = $this->formatDateTime($ticket->resolved_at ?? null);
            $ticket->student_name = trim((string)($ticket->student_name ?? ''));

            return $ticket;
        });
        $statusCounts = $this->repository->countByStatus();
        $oldMasv = old('masv');
        $oldStudent = $oldMasv ? $this->repository->findStudentByMasv((string)$oldMasv) : null;

        return [
            'rows' => $rows,
            'statusCounts' => $statusCounts,
            'statusLabels' => OperationTicketConstants::STATUS_LABELS,
            'statusBadgeClasses' => OperationTicketConstants::STATUS_BADGE_CLASSES,
            'statusOpen' => OperationTicketConstants::STATUS_OPEN,
            'statusResolved' => OperationTicketConstants::STATUS_RESOLVED,
            'statuses' => OperationTicketConstants::STATUSES,
            'ticketStatusSelectOptions' => $this->buildStatusSelectOptions(),
            'filters' => $filters,
            'oldStudent' => $oldStudent,
        ];
    }

    /**
     * Build ticket status select options.
     *
     * @return array
     */
    private function buildStatusSelectOptions(): array
    {
        $options = [];

        foreach (OperationTicketConstants::STATUSES as $status) {
            $options[] = [
                'value' => $status,
                'label' => OperationTicketConstants::STATUS_LABELS[$status],
            ];
        }

        return $options;
    }

    /**
     * Create a new ticket.
     *
     * @param array $validated
     * @param string $createdBy
     *
     * @return int
     */
    public function createTicket(array $validated, string $createdBy): int
    {
        return $this->repository->create([
            'masv' => $validated['masv'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'trang_thai' => OperationTicketConstants::STATUS_OPEN,
            'created_by' => $createdBy,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Update an existing ticket.
     *
     * @param int $id
     * @param array $validated
     *
     * @return bool
     */
    public function updateTicket(int $id, array $validated): bool
    {
        if (!$this->repository->findById($id)) {
            return false;
        }

        $this->repository->update($id, [
            'masv' => $validated['masv'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'updated_at' => Carbon::now(),
        ]);

        return true;
    }

    /**
     * Delete a ticket.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteTicket(int $id): bool
    {
        return $this->repository->delete($id) > 0;
    }

    /**
     * Toggle ticket status between open and resolved.
     *
     * @param int $id
     * @param string $resolvedBy
     *
     * @return bool
     */
    public function toggleStatus(int $id, string $resolvedBy): bool
    {
        $ticket = $this->repository->findById($id);

        if (!$ticket) {
            return false;
        }

        $isResolving = $ticket->trang_thai === OperationTicketConstants::STATUS_OPEN;

        $this->repository->updateStatus($id, [
            'trang_thai' => $isResolving
                ? OperationTicketConstants::STATUS_RESOLVED
                : OperationTicketConstants::STATUS_OPEN,
            'resolved_by' => $isResolving ? $resolvedBy : null,
            'resolved_at' => $isResolving ? Carbon::now() : null,
            'updated_at' => Carbon::now(),
        ]);

        return true;
    }

    /**
     * Format a ticket timestamp for display.
     *
     * @param mixed $dateTime
     *
     * @return string
     */
    private function formatDateTime(mixed $dateTime): string
    {
        if (empty($dateTime)) {
            return '—';
        }

        return Carbon::parse($dateTime)->format('d/m/Y H:i');
    }
}
