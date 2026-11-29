<?php

namespace App\Exports;

use App\Constants\BaoCaoConstants;
use Generator;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeacherClassHoursExport implements FromGenerator, WithColumnWidths, WithHeadings, WithMapping
{
    /**
     * Create a teacher class-hours export.
     *
     * @param Collection|LazyCollection $rows
     */
    public function __construct(private readonly Collection|LazyCollection $rows)
    {
    }

    /**
     * Generate report rows without loading the whole result into memory.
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
        return BaoCaoConstants::TEACHER_CLASS_HOURS_TABLE_COLUMNS;
    }

    /**
     * Map one teacher class-hours row to spreadsheet cells.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        $finishLabel = $row->show_finish_time
            ? $row->status_label . ' (' . $row->finish_time_label . ')'
            : $row->status_label;

        return [
            $row->row_number,
            $this->sanitizeCell($row->teacher_name),
            $this->sanitizeCell($row->course_name),
            $this->sanitizeCell($row->class_name),
            $row->start_time_label,
            $finishLabel,
            $row->teaching_duration_label,
            $row->actual_access_duration_label,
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
            'B' => 28,
            'C' => 32,
            'D' => 30,
            'E' => 22,
            'F' => 28,
            'G' => 24,
            'H' => 30,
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
