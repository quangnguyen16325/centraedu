<?php

namespace App\Exports;

use App\Constants\BaoCaoConstants;
use Generator;
use Illuminate\Support\LazyCollection;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeacherWorkloadExport implements FromGenerator, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    /**
     * Create a teacher-workload export.
     *
     * @param LazyCollection $rows
     *
     * @return void
     */
    public function __construct(private readonly LazyCollection $rows)
    {
    }

    /**
     * Generate report rows without loading the full result into memory.
     *
     * @return Generator
     */
    public function generator(): Generator
    {
        foreach ($this->rows as $row) {
            yield $row;
        }
    }

    /**
     * Get spreadsheet headings.
     *
     * @return array
     */
    public function headings(): array
    {
        return BaoCaoConstants::TEACHER_WORKLOAD_TABLE_COLUMNS;
    }

    /**
     * Map one teacher-workload row to spreadsheet cells.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        return [
            $this->sanitizeCell($row->ho_ten_gv),
            $this->sanitizeCell(!empty($row->ma_gv) ? $row->ma_gv : ($row->username ?? '—')),
            $this->sanitizeCell($row->email_gv ?? '—'),
            $row->tong_lop,
            $row->so_buoi,
            $row->tong_gio,
        ];
    }

    /**
     * Set readable column widths for the exported report.
     *
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 18,
            'C' => 34,
            'D' => 20,
            'E' => 22,
            'F' => 26,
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
        $sheet->setAutoFilter('A1:F1');
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1:F' . $highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('A1:F' . $highestRow)->getAlignment()->setWrapText(true);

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
