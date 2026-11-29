<?php

namespace App\Exports;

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

class TeacherHistoryExport implements FromGenerator, WithColumnWidths, WithHeadings, WithMapping, WithStyles
{
    private int $rowNumber = 0;

    /**
     * Create a teacher-history export.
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
        return [
            'STT',
            'Mã GV',
            'Tên GV',
            'Email',
            'Lớp học',
            'Khóa học',
            'Ngày dạy',
            'Ca học',
            'Tên buổi',
            'Mã buổi',
            'Hình thức học',
            'Giờ vào',
            'Giờ ra',
            'Thời lượng dạy thực tế (phút)',
            'Thời lượng chuẩn (phút)',
            'Trạng thái',
            'Ghi chú',
        ];
    }

    /**
     * Map one teacher-history row to spreadsheet cells.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $this->sanitizeCell($row->teacher_code),
            $this->sanitizeCell($row->teacher_name),
            $this->sanitizeCell($row->email_label),
            $this->sanitizeCell($row->ten_lop),
            $this->sanitizeCell($row->course_name),
            $row->class_date_label,
            $row->session_slot_label,
            $this->sanitizeCell($row->session_name),
            $this->sanitizeCell($row->session_code_label),
            $this->sanitizeCell($row->platform_label),
            $row->joined_time_label,
            $row->left_time_label,
            $row->actual_duration_minutes,
            $row->standard_duration_minutes,
            $this->sanitizeCell($row->teaching_result),
            $this->sanitizeCell($row->note_label),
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
            'A' => 8,
            'B' => 14,
            'C' => 26,
            'D' => 30,
            'E' => 28,
            'F' => 32,
            'G' => 14,
            'H' => 18,
            'I' => 36,
            'J' => 14,
            'K' => 18,
            'L' => 14,
            'M' => 14,
            'N' => 24,
            'O' => 22,
            'P' => 18,
            'Q' => 36,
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
        $sheet->setAutoFilter('A1:Q1');
        $sheet->getRowDimension(1)->setRowHeight(30);
        $sheet->getStyle('A1:Q' . $highestRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('C1:Q' . $highestRow)->getAlignment()->setWrapText(true);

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
