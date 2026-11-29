<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CenterAttendanceExport implements FromArray, ShouldAutoSize, WithStyles
{
    public function __construct(
        private readonly object $class,
        private readonly string $date,
        private readonly string|null $content,
        private readonly Collection $students
    ) {
    }

    /**
     * Build attendance rows.
     *
     * @return array
     */
    public function array(): array
    {
        $rows = [
            ['DANH SÁCH ĐIỂM DANH BUỔI HỌC'],
            ['Lớp', $this->sanitizeCell($this->class->ten_lop ?? '')],
            ['Học phần', $this->sanitizeCell($this->class->tenhocphan ?? '')],
            ['Ngày', $this->sanitizeCell($this->date)],
            ['Nội dung giảng dạy', $this->sanitizeCell($this->content ?? '')],
            [],
            ['STT', 'MSSV', 'Họ tên', 'Trạng thái', 'Ghi chú'],
        ];

        foreach ($this->students as $index => $student) {
            $rows[] = [
                $index + 1,
                $this->sanitizeCell($student->masv ?? ''),
                $this->sanitizeCell(trim(($student->hodem ?? '') . ' ' . ($student->ten ?? ''))),
                $this->getStatusLabel((string)($student->trang_thai ?? 'present')),
                $this->sanitizeCell($student->ghichu ?? ''),
            ];
        }

        return $rows;
    }

    /**
     * Style attendance sheet.
     *
     * @param Worksheet $sheet
     *
     * @return array
     */
    public function styles(Worksheet $sheet): array
    {
        $lastRow = $this->students->count() + 7;
        $sheet->setTitle('Diem danh');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1:E7')->getFont()->setBold(true);
        $sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:E' . $lastRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A5:E' . $lastRow)->getAlignment()->setWrapText(true);
        $sheet->getStyle('A7:E' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D9E2EC'],
                ],
            ],
        ]);
        $sheet->getStyle('A7:E7')->applyFromArray([
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => 'D1FAE5'],
            ],
        ]);

        return [
            'A1' => ['font' => ['size' => 14]],
            'A7:E7' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'A8:A' . $lastRow => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
            'D8:D' . $lastRow => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]],
        ];
    }

    /**
     * Get status label.
     *
     * @param string $status
     *
     * @return string
     */
    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'absent' => 'Vắng',
            'excused' => 'Phép',
            'late' => 'Trễ',
            default => 'Có mặt',
        };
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
        $text = (string)$value;

        if ('' !== $text && (in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true) || 1 === preg_match('/^[\t\r\n ]+[=+\-@]/', $text))) {
            return "'" . $text;
        }

        return $text;
    }
}
