<?php

namespace App\Exports;

use App\Constants\CenterClassSetupResultConstants;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CenterClassSetupResultExport implements FromArray, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private readonly array $results
    ) {
    }

    /**
     * Build setup result export rows.
     *
     * @return array
     */
    public function array(): array
    {
        $rows = [];

        foreach ($this->results as $index => $result) {
            $sessions = $result['sessions'] ?? [];

            if (empty($sessions)) {
                $rows[] = $this->buildRow($index + 1, $result, null, true);

                continue;
            }

            foreach ($sessions as $sessionIndex => $session) {
                $rows[] = $this->buildRow(
                    $index + 1,
                    $result,
                    $session,
                    0 === $sessionIndex
                );
            }
        }

        return $rows;
    }

    /**
     * Get setup result export headings.
     *
     * @return array
     */
    public function headings(): array
    {
        return CenterClassSetupResultConstants::EXPORT_HEADINGS;
    }

    /**
     * Build an export row for a class and optional session.
     *
     * @param int $resultNumber
     * @param array $result
     * @param array|null $session
     * @param bool $includeResultInfo
     *
     * @return array
     */
    private function buildRow(
        int $resultNumber,
        array $result,
        ?array $session,
        bool $includeResultInfo
    ): array {
        $students = array_map(
            fn (array $student): string => trim(
                ($student['masv'] ?? '') . ' - ' . ($student['name'] ?? '')
            ),
            $result['students'] ?? []
        );
        $teachers = array_merge(
            array_map(fn (array $teacher): string => (string)($teacher['name'] ?? ''), $result['teachers']['primary'] ?? []),
            array_map(fn (array $teacher): string => (string)($teacher['name'] ?? ''), $result['teachers']['secondary'] ?? [])
        );

        return [
            $includeResultInfo ? $resultNumber : '',
            $includeResultInfo ? $this->sanitizeCell($result['result_label'] ?? '') : '',
            $includeResultInfo ? $this->sanitizeCell($result['class_name'] ?? '') : '',
            $includeResultInfo ? $this->sanitizeCell($result['class_code'] ?? '') : '',
            $includeResultInfo ? $this->sanitizeCell(implode('; ', $students)) : '',
            $includeResultInfo ? $this->sanitizeCell(implode('; ', $teachers)) : '',
            $includeResultInfo ? $this->sanitizeCell($result['date_label'] ?? '') : '',
            $session['number'] ?? '',
            $this->sanitizeCell($session['date'] ?? ''),
            $this->sanitizeCell($session['start_time'] ?? ''),
            $this->sanitizeCell($session['end_time'] ?? ''),
            $this->sanitizeCell($session['learning_mode'] ?? ''),
            $this->sanitizeCell($this->sessionLocation($session)),
            $includeResultInfo ? $this->sanitizeCell($result['class_status_label'] ?? '') : '',
            $this->sanitizeCell($session['status'] ?? ''),
            $includeResultInfo ? (int)($result['session_count'] ?? 0) : '',
            $includeResultInfo ? $this->sanitizeCell($result['warning'] ?? '') : '',
        ];
    }

    /**
     * Build the display location for an exported session.
     *
     * @param array|null $session
     *
     * @return string
     */
    private function sessionLocation(?array $session): string
    {
        if (!$session) {
            return '';
        }

        if ('' !== ($session['room'] ?? '')) {
            return trim(($session['platform'] ?? '') . ' - ' . $session['room']);
        }

        return (string)($session['platform'] ?? '');
    }

    /**
     * Protect an Excel cell from formula injection.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function sanitizeCell(mixed $value): string
    {
        $value = (string)$value;

        if ('' !== $value && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
