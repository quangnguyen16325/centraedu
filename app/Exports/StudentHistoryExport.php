<?php

namespace App\Exports;

use Carbon\Carbon;
use Generator;
use Illuminate\Support\LazyCollection;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentHistoryExport implements FromGenerator, WithColumnWidths, WithHeadings, WithMapping
{
    private int $rowNumber = 0;

    /**
     * Create a student learning-history export.
     *
     * @param LazyCollection $rows
     */
    public function __construct(private readonly LazyCollection $rows)
    {
    }

    /**
     * Generate rows without loading the whole report into memory.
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
     * Get the spreadsheet headings.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'STT',
            'Học viên',
            'Lớp học',
            'Thời gian bắt đầu',
            'Thời gian kết thúc',
            'Tên bài học',
            'Loại nội dung',
            'Lịch học',
            'Tham gia',
            'Đơn vị',
            'Tiến độ (%)',
            'Giờ tham gia thực tế',
        ];
    }

    /**
     * Map one learning-history row to spreadsheet cells.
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
            $this->sanitizeCell(trim(($row->student_code ?? '') . ' - ' . ($row->student_name ?? ''))),
            $this->sanitizeCell($row->class_name ?? ''),
            $this->formatDateTime($row->start_at ?? null),
            $this->formatDateTime($row->end_at ?? null),
            $this->sanitizeCell($row->lesson_name ?? ''),
            $this->sanitizeCell($row->lesson_type ?? ''),
            $this->sanitizeCell($row->schedule ?? ''),
            $row->participation_value ?? '',
            $this->sanitizeCell($row->unit ?? ''),
            $row->progress_pct ?? 0,
            $row->participation_hours ?? 0,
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
            'B' => 30,
            'C' => 30,
            'D' => 20,
            'E' => 20,
            'F' => 36,
            'G' => 20,
            'H' => 24,
            'I' => 14,
            'J' => 14,
            'K' => 14,
            'L' => 24,
        ];
    }

    /**
     * Format a date-time value for spreadsheet output.
     *
     * @param string|null $value
     *
     * @return string
     */
    private function formatDateTime(?string $value): string
    {
        return $value ? Carbon::parse($value)->format('H:i d/m/Y') : '';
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
