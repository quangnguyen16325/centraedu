<?php

namespace App\Handler\Center\HocVien;

use App\Services\Center\StudentProgressReportService;

class HocVienBaoCaoHandler
{
    public function __construct(
        private readonly StudentProgressReportService $reportService
    ) {
    }

    /**
     * Get student report screen data.
     *
     * @param string $masv
     * @param bool $showAll
     *
     * @return array
     */
    public function getReportData(string $masv, bool $showAll): array
    {
        return [
            'report' => $this->reportService->buildReport($masv, $showAll),
        ];
    }
}
