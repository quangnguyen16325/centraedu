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

class StudentStatusExport implements FromGenerator, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    private int $index = 0;

    /**
     * Create a student-status export.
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
        return BaoCaoConstants::STUDENT_STATUS_TABLE_COLUMNS;
    }

    /**
     * Map one student-status row to spreadsheet cells.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        $this->index++;

        return [
            $this->index,
            $this->sanitizeCell(trim($row->ho_ten) . ' (' . $row->masv . ')'),
            $this->sanitizeCell($row->course_name_display),
            $this->sanitizeCell($row->ten_lop),
            $row->start_date_display,
            $row->end_date_display,
            $row->access_status_label,
            '—' === $row->avg_exam_score_display ? null : (float)$row->avg_exam_score_display,
            $row->result_status_label,
            $row->late_count,
            $row->leave_over_limit_count,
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
            'A' => 8,
            'B' => 30,
            'C' => 30,
            'D' => 24,
            'E' => 18,
            'F' => 18,
            'G' => 22,
            'H' => 16,
            'I' => 20,
            'J' => 20,
            'K' => 28,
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
        $sheet->setAutoFilter('A1:K1');
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1:K' . $highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('A1:K' . $highestRow)->getAlignment()->setWrapText(true);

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
