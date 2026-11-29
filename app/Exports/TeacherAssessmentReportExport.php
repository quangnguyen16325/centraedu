<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeacherAssessmentReportExport implements FromArray, WithDrawings, WithStyles
{
    public function __construct(
        private readonly object $class,
        private readonly object $assessment,
        private readonly array $report,
        private readonly ?string $from,
        private readonly ?string $to
    ) {
    }

    /**
     * Build the report rows from the same data shown on the page.
     *
     * @return array
     */
    public function array(): array
    {
        $questions = $this->report['questions'];
        $students = $this->report['students'];
        $rows = [
            ['KOTORA NJES'],
            ['Japanese for Working Life'],
            ['', '', 'BÁO CÁO KẾT QUẢ HỌC TẬP CỦA HỌC VIÊN'],
            ['', '', 'Lớp: ' . $this->safeText($this->class->ten_lop) . ' (' . $this->safeText($this->class->ma_lop) . ') · ' . $this->safeText($this->assessment->type_label ?? 'Bài đánh giá') . ': ' . $this->safeText($this->assessment->name) . ($this->from || $this->to ? ' · ' . ($this->from ?: 'Đầu kỳ') . ' đến ' . ($this->to ?: 'Hiện tại') : '')],
            [''],
            array_merge(['Mã học viên', 'Họ và tên', 'Số câu đúng / tổng số câu'], array_column($questions, 'label')),
        ];

        foreach ($students as $student) {
            $row = [
                $this->safeText($student['masv']),
                $this->safeText($student['name']),
                $student['correct'] . '/' . $student['total'],
            ];

            foreach ($questions as $question) {
                $value = $student['results'][$question['key']] ?? null;
                $row[] = null === $value ? '' : ($value ? 'Đ' : 'S');
            }

            $rows[] = $row;
        }

        $rows[] = ['Tổng kết'];
        $classStudentCount = $this->report['class_student_count'];

        foreach (['Số lượng học viên đúng', 'Số lượng học viên sai', 'Tỷ lệ học viên đúng', 'Tỷ lệ học viên sai'] as $metric) {
            $row = [$metric, '', ''];

            foreach ($questions as $question) {
                $row[] = match ($metric) {
                    'Số lượng học viên đúng' => $question['correct'] . '/' . $classStudentCount,
                    'Số lượng học viên sai' => $question['wrong'] . '/' . $classStudentCount,
                    'Tỷ lệ học viên đúng' => round(($question['correct_rate'] ?? 0) / 100, 3),
                    default => round(($question['wrong_rate'] ?? 0) / 100, 3),
                };
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Add the Kotora logo to the report header.
     *
     * @return Drawing
     */
    public function drawings(): Drawing
    {
        $drawing = new Drawing();
        $drawing->setName('Kotora logo');
        $drawing->setPath(public_path('images/logo_kotora.png'));
        $drawing->setHeight(50);
        $drawing->setCoordinates('A3');
        $drawing->setOffsetX(6);
        $drawing->setOffsetY(4);

        return $drawing;
    }

    /**
     * Style the report to match the class results template.
     *
     * @param Worksheet $sheet
     *
     * @return array
     */
    public function styles(Worksheet $sheet): array
    {
        $studentCount = $this->report['students']->count();
        $lastColumn = Coordinate::stringFromColumnIndex(count($this->report['questions']) + 3);
        $summaryHeaderRow = 7 + $studentCount;
        $lastRow = $summaryHeaderRow + 4;
        $sheet->setTitle('Bao cao ket qua hoc tap');
        $sheet->mergeCells('C3:' . $lastColumn . '3');
        $sheet->mergeCells('C4:' . $lastColumn . '4');
        $sheet->getColumnDimension('A')->setWidth(27);
        $sheet->getColumnDimension('B')->setWidth(35);
        $sheet->getColumnDimension('C')->setWidth(28);

        for ($index = 4; $index <= count($this->report['questions']) + 3; $index++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($index))->setWidth(13);
        }

        $sheet->getRowDimension(3)->setRowHeight(29);
        $sheet->getRowDimension(4)->setRowHeight(29);
        $sheet->getRowDimension(5)->setRowHeight(12);
        $sheet->getRowDimension(6)->setRowHeight(48);
        $sheet->freezePane('D7');
        $sheet->getStyle('A1:' . $lastColumn . $lastRow)->getFont()->setName('Arial')->setSize(11);
        $sheet->getStyle('A1:A2')->getFont()->setBold(true)->setSize(12)->getColor()->setRGB('A64216');
        $sheet->getStyle('C3:' . $lastColumn . '3')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'A64216']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('C4:' . $lastColumn . '4')->applyFromArray([
            'font' => ['color' => ['rgb' => '475569']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'shrinkToFit' => true],
        ]);
        $sheet->getStyle('A6:' . $lastColumn . $lastRow)->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '111827']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A6:' . $lastColumn . '6')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '111827']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F8FAFC']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        if ($this->report['questions']) {
            $sheet->getStyle('D6:' . $lastColumn . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        if ($studentCount > 0) {
            $sheet->getStyle('A7:' . $lastColumn . ($summaryHeaderRow - 1))->getFont()->getColor()->setRGB('A64216');
        }

        $sheet->mergeCells('A' . $summaryHeaderRow . ':C' . $summaryHeaderRow);
        $sheet->getStyle('A' . $summaryHeaderRow . ':' . $lastColumn . $summaryHeaderRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'A64216']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FFF4E8']],
        ]);

        for ($row = $summaryHeaderRow + 1; $row <= $lastRow; $row++) {
            $sheet->mergeCells('A' . $row . ':C' . $row);
        }

        $sheet->getStyle('A' . ($summaryHeaderRow + 1) . ':' . $lastColumn . $lastRow)->getFont()->getColor()->setRGB('A64216');
        $sheet->getStyle('A' . ($summaryHeaderRow + 1) . ':C' . $lastRow)->getFont()->setBold(true);

        if ($this->report['questions']) {
            $sheet->getStyle('D' . ($lastRow - 1) . ':' . $lastColumn . $lastRow)->getNumberFormat()->setFormatCode('0.0%');
        }

        foreach ($this->report['students'] as $index => $student) {
            $sheet->getCell('A' . ($index + 7))->setValueExplicit($student['masv'], DataType::TYPE_STRING);
        }

        foreach ($this->report['questions'] as $index => $question) {
            $column = Coordinate::stringFromColumnIndex($index + 4);
            $comment = $sheet->getComment($column . '6');
            $comment->setAuthor('KOTORA');
            $comment->setWidth('300pt');
            $comment->setHeight('160pt');
            $comment->getText()->createTextRun($this->questionComment($question));

            if ($question['needs_attention']) {
                $sheet->getStyle($column . $lastRow)->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '111827']],
                    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FF3B30']],
                ]);
            }
        }

        return [];
    }

    /**
     * Build the question note shown on the Excel header cell.
     *
     * @param array $question
     *
     * @return string
     */
    private function questionComment(array $question): string
    {
        $content = trim(strip_tags(html_entity_decode((string)($question['content'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $answers = array_map(
            fn ($answer) => trim(strip_tags(html_entity_decode((string)$answer, ENT_QUOTES | ENT_HTML5, 'UTF-8'))),
            $question['answers'] ?? []
        );
        $correct = array_map(
            fn ($answer) => trim(strip_tags(html_entity_decode((string)$answer, ENT_QUOTES | ENT_HTML5, 'UTF-8'))),
            $question['correct_answers'] ?? []
        );

        return $question['label'] . ': ' . $content
            . ($answers ? "\n\nLựa chọn:\n" . implode("\n", $answers) : '')
            . ($correct ? "\n\nĐáp án đúng: " . implode(', ', $correct) : '');
    }

    /**
     * Prevent spreadsheet formula execution from user-entered text.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function safeText(mixed $value): string
    {
        $value = (string)$value;

        return '' !== $value && in_array($value[0], ['=', '+', '-', '@'], true) ? "'" . $value : $value;
    }
}
