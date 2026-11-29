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

class KaiwaHomeworkResultsExport implements FromCollection, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    /**
     * Create a Kaiwa homework-results export.
     *
     * @param Collection $rows
     *
     * @return void
     */
    public function __construct(private readonly Collection $rows)
    {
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
        return BaoCaoConstants::HOMEWORK_REPORT_EXPORT_COLUMNS;
    }

    /**
     * Map one student-class result to spreadsheet cells.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        return [
            $this->sanitizeCell($row->masv),
            $this->sanitizeCell($row->ho_ten ?: $row->masv),
            $this->sanitizeCell($row->email ?: '—'),
            $this->sanitizeCell($row->ten_lop),
            $this->sanitizeCell($row->ma_lop ?: '—'),
            (int)$row->so_bai_phai_lam,
            (int)$row->so_bai_da_lam,
            (int)$row->so_bai_da_cham,
            (float)$row->ti_le_hoan_thanh,
            null === $row->diem_trung_binh_percent ? null : (float)$row->diem_trung_binh_percent,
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
            'A' => 18,
            'B' => 28,
            'C' => 32,
            'D' => 34,
            'E' => 18,
            'F' => 20,
            'G' => 18,
            'H' => 18,
            'I' => 18,
            'J' => 24,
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
        $sheet->setAutoFilter('A1:J1');
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1:J' . $highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('A1:J' . $highestRow)->getAlignment()->setWrapText(true);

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
     * Protect a spreadsheet cell from formula injection.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function sanitizeCell(mixed $value): string
    {
        $value = trim((string)$value);

        if ('' !== $value && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
