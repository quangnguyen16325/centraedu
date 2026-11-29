<?php

namespace App\Handler\Center;

use App\Constants\CenterProgramConstants;
use App\Repository\Center\AdminCenterRepository;
use Exception;

class DashboardProgramBreakdownHandler
{
    public function __construct(
        private readonly AdminCenterRepository $repository
    ) {
    }

    /**
     * Resolve dashboard program breakdown payload.
     *
     * @return array
     */
    public function resolve(): array
    {
        try {
            return $this->buildPayload(
                $this->repository->getDashboardProgramStatusCounts()
            );
        } catch (Exception) {
            return $this->buildEmptyPayload();
        }
    }

    /**
     * Build program breakdown payload from aggregate rows.
     *
     * @param array $statusCounts
     *
     * @return array
     */
    private function buildPayload(array $statusCounts): array
    {
        $counts = $this->emptyCounts();

        foreach ($statusCounts as $status => $total) {
            $status = (string) $status;
            if (!isset($counts[$status])) {
                continue;
            }

            $counts[$status] = (int) $total;
        }

        $total = array_sum($counts);
        $payload = $this->buildEmptyPayload();
        $payload['total'] = $total;
        $payload['boxes'] = $this->buildBoxes($counts);

        return $payload;
    }

    /**
     * Build empty program breakdown payload.
     *
     * @return array
     */
    private function buildEmptyPayload(): array
    {
        return [
            'total' => 0,
            'total_label' => CenterProgramConstants::DASHBOARD_TOTAL_LABEL,
            'programs_label' => CenterProgramConstants::DASHBOARD_PROGRAMS_LABEL,
            'scope_note' => CenterProgramConstants::DASHBOARD_SCOPE_NOTE,
            'index_url' => url(CenterProgramConstants::INDEX_PATH),
            'boxes' => $this->buildBoxes($this->emptyCounts()),
        ];
    }

    /**
     * Build status boxes from counts.
     *
     * @param array $counts
     *
     * @return array
     */
    private function buildBoxes(array $counts): array
    {
        $boxes = [];

        foreach (CenterProgramConstants::DASHBOARD_STATUSES as $status) {
            $boxes[] = [
                'key' => $status,
                'label' => CenterProgramConstants::DASHBOARD_STATUS_LABELS[$status],
                'count' => $counts[$status],
                'tone' => $status,
                'url' => url(CenterProgramConstants::INDEX_PATH . '?' . http_build_query([
                    CenterProgramConstants::FILTER_PARAM_STATUS => $status,
                ])),
            ];
        }

        return $boxes;
    }

    /**
     * Build empty counts keyed by dashboard status.
     *
     * @return array
     */
    private function emptyCounts(): array
    {
        $counts = [];

        foreach (CenterProgramConstants::DASHBOARD_STATUSES as $status) {
            $counts[$status] = 0;
        }

        return $counts;
    }
}
