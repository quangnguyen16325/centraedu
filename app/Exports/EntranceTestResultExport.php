<?php

namespace App\Exports;

use App\Constants\EntranceTestResultConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use LogicException;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class EntranceTestResultExport implements FromQuery, ShouldAutoSize, WithColumnFormatting, WithHeadings, WithMapping
{
    private ?Builder $resultQuery = null;

    private string $exportType = EntranceTestResultConstants::EXPORT_ALL;

    private int $rowNumber = 0;

    /**
     * Create a configured export instance.
     *
     * @param Builder $query
     * @param string $exportType
     *
     * @return self
     */
    public function forQuery(Builder $query, string $exportType): self
    {
        $export = clone $this;
        $export->resultQuery = $query;
        $export->exportType = $exportType;
        $export->rowNumber = 0;

        return $export;
    }

    /**
     * Get the export query.
     *
     * @throws LogicException
     *
     * @return Builder
     */
    public function query(): Builder
    {
        if (!$this->resultQuery) {
            throw new LogicException('Entrance test result export query is not configured.');
        }

        return $this->resultQuery;
    }

    /**
     * Get export headings.
     *
     * @return array
     */
    public function headings(): array
    {
        if (EntranceTestResultConstants::EXPORT_NEW_CONTACTS === $this->exportType) {
            return EntranceTestResultConstants::EXPORT_NEW_CONTACT_HEADINGS;
        }

        return EntranceTestResultConstants::EXPORT_ALL_HEADINGS;
    }

    /**
     * Map one entrance test result row.
     *
     * @param mixed $row
     *
     * @return array
     */
    public function map(mixed $row): array
    {
        $this->rowNumber++;
        $score = $this->formatScore(
            (float)($row->score ?? 0),
            (float)($row->max_score ?? 0)
        );
        $submittedAt = $row->submitted_at
            ? Carbon::parse($row->submitted_at)->format('d/m/Y H:i:s')
            : '—';

        if (EntranceTestResultConstants::EXPORT_NEW_CONTACTS === $this->exportType) {
            return [
                $this->rowNumber,
                $this->sanitizeCell($row->candidate_name ?? ''),
                $this->sanitizeCell($row->candidate_email ?? ''),
                $this->sanitizeCell($row->candidate_phone ?? ''),
                $this->sanitizeCell($row->exam_title ?? ''),
                $submittedAt,
                $score,
            ];
        }

        return [
            $this->rowNumber,
            $this->sanitizeCell($row->candidate_name ?? ''),
            $this->sanitizeCell($row->candidate_email ?? ''),
            $this->sanitizeCell($row->candidate_phone ?? ''),
            $this->sanitizeCell($row->exam_title ?? ''),
            $this->formatDuration($row->started_at ?? null, $row->submitted_at ?? null),
            $submittedAt,
            $score,
        ];
    }

    /**
     * Get spreadsheet column formats.
     *
     * @return array
     */
    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_TEXT,
            'D' => NumberFormat::FORMAT_TEXT,
        ];
    }

    /**
     * Format an attempt duration.
     *
     * @param mixed $startedAt
     * @param mixed $submittedAt
     *
     * @return string
     */
    private function formatDuration(mixed $startedAt, mixed $submittedAt): string
    {
        if (!$startedAt || !$submittedAt) {
            return '—';
        }

        $seconds = (int)max(0, Carbon::parse($startedAt)->diffInSeconds(Carbon::parse($submittedAt)));
        $minutes = intdiv($seconds, 60);
        $remainingSeconds = $seconds % 60;

        return $minutes > 0
            ? $minutes . ' phút ' . $remainingSeconds . ' giây'
            : $remainingSeconds . ' giây';
    }

    /**
     * Format an entrance test score on its point scale.
     *
     * @param float $score
     * @param float $maxScore
     *
     * @return string
     */
    private function formatScore(float $score, float $maxScore): string
    {
        return $this->formatPoint($score) . ' / ' . $this->formatPoint($maxScore);
    }

    /**
     * Format one point value without redundant trailing zeroes.
     *
     * @param float $value
     *
     * @return string
     */
    private function formatPoint(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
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
        $value = trim((string)$value);

        if ('' !== $value && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
