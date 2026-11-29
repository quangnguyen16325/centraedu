<?php

namespace App\Handler\Center;

use App\Constants\CenterClassTypeConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\ChuongTrinhRepository;
use Exception;

class DashboardClassBreakdownHandler
{
    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly ChuongTrinhRepository $chuongTrinhRepository
    ) {
    }

    /**
     * Resolve dashboard class breakdown payload.
     *
     * @return array
     */
    public function resolve(): array
    {
        try {
            return $this->buildPayload(
                $this->classRepository->countDashboardClasses(),
                $this->classRepository->getDashboardClassBreakdownCounts()
            );
        } catch (Exception) {
            return $this->buildEmptyPayload();
        }
    }

    /**
     * Build class breakdown payload from aggregate rows.
     *
     * @param int $total
     * @param array $breakdownCounts
     *
     * @return array
     */
    private function buildPayload(int $total, array $breakdownCounts): array
    {
        $activeLines = $this->getActiveLineDefinitions();
        $counts = [];

        foreach (array_keys($activeLines) as $key) {
            $counts[$key] = [
                CenterClassTypeConstants::ONE_ON_ONE => 0,
                CenterClassTypeConstants::GROUP => 0,
            ];
        }

        foreach ($breakdownCounts as $breakdownKey => $rowTotal) {
            [$programLine, $sizeType] = array_pad(explode('|', (string)$breakdownKey, 2), 2, null);
            if (null === $programLine || null === $sizeType) {
                continue;
            }

            if (!isset($counts[$programLine])) {
                $counts[$programLine] = [
                    CenterClassTypeConstants::ONE_ON_ONE => 0,
                    CenterClassTypeConstants::GROUP => 0,
                ];
                $activeLines[$programLine] = $this->chuongTrinhRepository->findProgramLineLabel($programLine) ?? ucfirst($programLine);
            }

            $counts[$programLine][$sizeType] = (int)$rowTotal;
        }

        $payload = $this->buildEmptyPayload();
        $payload['total'] = $total;
        $payload['lines'] = $this->buildLines($counts, $activeLines);

        return $payload;
    }

    /**
     * Build empty class breakdown payload.
     *
     * @return array
     */
    private function buildEmptyPayload(): array
    {
        $activeLines = $this->getActiveLineDefinitions();
        $emptyCounts = [];

        foreach (array_keys($activeLines) as $key) {
            $emptyCounts[$key] = [
                CenterClassTypeConstants::ONE_ON_ONE => 0,
                CenterClassTypeConstants::GROUP => 0,
            ];
        }

        return [
            'total' => 0,
            'total_label' => CenterClassTypeConstants::DASHBOARD_TOTAL_LABEL,
            'classes_label' => CenterClassTypeConstants::DASHBOARD_CLASSES_LABEL,
            'one_on_one_label' => CenterClassTypeConstants::SIZE_LABELS[CenterClassTypeConstants::ONE_ON_ONE],
            'group_label' => CenterClassTypeConstants::SIZE_LABELS[CenterClassTypeConstants::GROUP],
            'scope_note' => CenterClassTypeConstants::DASHBOARD_SCOPE_NOTE,
            'index_url' => url(CenterClassTypeConstants::INDEX_PATH),
            'lines' => $this->buildLines($emptyCounts, $activeLines),
        ];
    }

    /**
     * Build matrix lines from counts.
     *
     * @param array $counts
     * @param array $lineDefinitions
     *
     * @return array
     */
    private function buildLines(array $counts, array $lineDefinitions): array
    {
        $lines = [];

        foreach ($lineDefinitions as $programLine => $label) {
            $oneOnOne = $counts[$programLine][CenterClassTypeConstants::ONE_ON_ONE] ?? 0;
            $group = $counts[$programLine][CenterClassTypeConstants::GROUP] ?? 0;
            $subTotal = $oneOnOne + $group;

            if (CenterClassTypeConstants::PROGRAM_LINE_OTHER === $programLine && 0 === $subTotal) {
                continue;
            }

            $lines[] = [
                'key' => $programLine,
                'label' => $label,
                'one_on_one' => $oneOnOne,
                'group' => $group,
                'total' => $subTotal,
            ];
        }

        return $lines;
    }

    /**
     * Get active program line key-label mapping.
     *
     * @return array
     */
    private function getActiveLineDefinitions(): array
    {
        $definitions = [];
        $active = $this->chuongTrinhRepository->getActiveProgramLines();

        foreach ($active as $line) {
            $key = strtolower(trim((string)($line->slug ?: $line->id)));
            $definitions[$key] = (string)$line->ten;
        }

        if (empty($definitions)) {
            $definitions = CenterClassTypeConstants::PROGRAM_LINE_LABELS;
        }

        return $definitions;
    }
}
