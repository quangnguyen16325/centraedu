<?php

namespace App\Services\Center;

use App\Constants\EntranceTestResultConstants;
use App\Exports\EntranceTestResultExport;
use App\Repository\Center\EntranceTestResultRepository;
use Maatwebsite\Excel\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EntranceTestResultService
{
    public function __construct(
        private readonly EntranceTestResultRepository $repository,
        private readonly EntranceTestResultExport $export,
        private readonly Excel $excel
    ) {
    }

    /**
     * Download an entrance test result workbook.
     *
     * @param array $filters
     * @param string $exportType
     *
     * @return BinaryFileResponse
     */
    public function download(array $filters, string $exportType): BinaryFileResponse
    {
        $filenamePrefix = EntranceTestResultConstants::EXPORT_NEW_CONTACTS === $exportType
            ? 'contact_moi_kiem_tra_dau_vao_'
            : 'ket_qua_kiem_tra_dau_vao_';
        $configuredExport = $this->export->forQuery(
            $this->repository->getExportQuery($filters, $exportType),
            $exportType
        );

        return $this->excel->download(
            $configuredExport,
            $filenamePrefix . now()->format('Ymd_His') . '.xlsx',
            Excel::XLSX
        );
    }
}
