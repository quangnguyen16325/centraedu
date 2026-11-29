<?php

namespace App\Exports;

use App\Constants\BaoCaoConstants;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UserAccountsExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    /**
     * Create a user-accounts export.
     *
     * @param Collection $rows
     * @param string $period
     *
     * @return void
     */
    public function __construct(
        private readonly Collection $rows,
        private readonly string $period
    ) {
    }

    /**
     * Get export rows.
     *
     * @return Collection
     */
    public function collection(): Collection
    {
        return $this->rows;
    }

    /**
     * Get spreadsheet headings.
     *
     * @return array
     */
    public function headings(): array
    {
        return BaoCaoConstants::USER_ACCOUNTS_EXPORT_COLUMNS;
    }

    /**
     * Map one timeline row to spreadsheet cells.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        return [
            $this->formatPeriod((string)$row->period_label),
            (int)$row->cumulative_total,
            (int)$row->new_count,
            (int)$row->inactive_count,
        ];
    }

    /**
     * Set readable spreadsheet column widths.
     *
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 24,
            'B' => 26,
            'C' => 20,
            'D' => 34,
        ];
    }

    /**
     * Style and freeze the spreadsheet heading row.
     *
     * @param Worksheet $sheet
     *
     * @return array
     */
    public function styles(Worksheet $sheet): array
    {
        $highestRow = $sheet->getHighestRow();
        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:D1');
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1:D' . $highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '801C1C'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ],
        ];
    }

    /**
     * Format one period label for display.
     *
     * @param string $label
     *
     * @return string
     */
    private function formatPeriod(string $label): string
    {
        if (BaoCaoConstants::PERIOD_DAY === $this->period) {
            return date('d/m/Y', strtotime($label));
        }

        if (BaoCaoConstants::PERIOD_MONTH === $this->period) {
            return 'Tháng ' . date('m/Y', strtotime($label . '-01'));
        }

        if (BaoCaoConstants::PERIOD_YEAR === $this->period) {
            return 'Năm ' . $label;
        }

        return 'Tuần ' . substr($label, -2) . ' / ' . substr($label, 0, 4);
    }
}
