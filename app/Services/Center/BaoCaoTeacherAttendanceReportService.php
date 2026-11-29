<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Repository\Center\BaoCaoRepository;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BaoCaoTeacherAttendanceReportService
{
    public function __construct(
        private readonly BaoCaoRepository $repository,
        private readonly CenterClassHistoryFormatterService $classHistoryFormatterService
    ) {
    }

    /**
     * Normalize teacher-attendance filters.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveTeacherAttendanceFilters(array $validated): array
    {
        return [
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'gv_id' => isset($validated['gv_id']) ? (int)$validated['gv_id'] : null,
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
            'search' => trim((string)($validated['search'] ?? '')) ?: null,
            'page' => isset($validated['page']) ? (int)$validated['page'] : 1,
            'export' => $validated['export'] ?? null,
        ];
    }

    /**
     * Format teacher-attendance rows for display and export.
     *
     * @param Collection $rows
     *
     * @return Collection
     */
    public function formatTeacherAttendanceRows(Collection $rows): Collection
    {
        return $rows->map(function (object $row): object {
            $row->teacher_name = trim((string)($row->ho_ten_gv ?? '')) ?: BaoCaoConstants::TEACHER_ATTENDANCE_EMPTY_VALUE;
            $row->teacher_code = trim((string)($row->ma_gv ?? '')) ?: BaoCaoConstants::TEACHER_ATTENDANCE_EMPTY_VALUE;
            $row->class_code = trim((string)($row->ma_lop ?? '')) ?: BaoCaoConstants::TEACHER_ATTENDANCE_EMPTY_VALUE;
            $row->scheduled_duration_label = $this->formatSeconds((int)($row->scheduled_seconds ?? 0));
            $row->actual_duration_label = $this->formatSeconds((int)($row->actual_seconds ?? 0));
            $row->actual_duration_source = $this->resolveTeacherAttendanceDurationSource($row);

            foreach ([
                'tong_buoi',
                'so_buoi_that_bai',
                'gv_vao_hv_khong_vao',
                'gv_khong_vao',
                'hv_nghi_dung',
                'hv_nghi_sai',
                'gv_nghi_dung',
                'gv_nghi_sai',
            ] as $field) {
                $row->{$field} = (int)($row->{$field} ?? 0);
            }
            $row->so_buoi_hoan_thanh = round((float)($row->so_buoi_hoan_thanh ?? 0), 2);

            return $row;
        });
    }

    /**
     * Format teacher-attendance summary.
     *
     * @param array $summary
     *
     * @return array
     */
    public function formatTeacherAttendanceSummary(array $summary): array
    {
        return [
            'total_classes' => (int)($summary['total_classes'] ?? 0),
            'total_completed' => round((float)($summary['total_completed'] ?? 0), 2),
            'total_failed' => (int)($summary['total_failed'] ?? 0),
            'scheduled_duration' => $this->formatSeconds((int)($summary['scheduled_seconds'] ?? 0)),
            'actual_duration' => $this->formatSeconds((int)($summary['actual_seconds'] ?? 0)),
        ];
    }

    /**
     * Build teacher options for the attendance filter.
     *
     * @param Collection $teachers
     *
     * @return array
     */
    public function buildTeacherAttendanceTeacherOptions(Collection $teachers): array
    {
        return $teachers->map(function (object $teacher): array {
            $name = trim((string)($teacher->display_name ?? ''));
            $email = trim((string)($teacher->email ?? ''));
            $label = $name ?: $email;

            if ('' !== $email && $email !== $label) {
                $label .= ' (' . $email . ')';
            }

            return [
                'value' => (string)$teacher->id,
                'label' => $label,
                'title' => $label,
                'keywords' => trim($label . ' ' . ($teacher->ma_gv ?? '')),
                'attributes' => [],
            ];
        })->values()->all();
    }

    /**
     * Build class options for the attendance filter.
     *
     * @param Collection $classes
     *
     * @return array
     */
    public function buildTeacherAttendanceClassOptions(Collection $classes): array
    {
        return $classes->map(function (object $class): array {
            $code = trim((string)($class->ma_lop ?? ''));
            $name = trim((string)($class->ten_lop ?? ''));
            $label = '' !== $code ? $code . ' - ' . $name : $name;

            return [
                'value' => (string)$class->id,
                'label' => $label,
                'title' => $label,
                'keywords' => $label,
                'attributes' => [],
            ];
        })->values()->all();
    }

    /**
     * Stream filtered teacher-attendance rows as CSV.
     *
     * @param array $filters
     *
     * @return StreamedResponse
     */
    public function streamTeacherAttendanceCsv(array $filters): StreamedResponse
    {
        $filename = BaoCaoConstants::TEACHER_ATTENDANCE_EXPORT_FILENAME_PREFIX . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($filters): void {
            $file = fopen('php://output', 'w');

            if (false === $file) {
                return;
            }

            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'STT',
                'Mã giảng viên',
                'Giảng viên',
                'Email',
                'Mã lớp',
                'Lớp học',
                'Thời lượng theo lịch',
                'Thời lượng thực tế',
                'Nguồn thời lượng thực tế',
                'Buổi hoàn thành',
                'Buổi thất bại',
                'GV vào, HV không vào',
                'GV không vào',
                'HV nghỉ đúng quy định',
                'HV nghỉ sai quy định',
                'GV nghỉ đúng quy định',
                'GV nghỉ sai quy định',
            ]);

            $index = 0;
            $this->repository->chunkTeacherAttendanceForExport(
                $filters,
                BaoCaoConstants::TEACHER_ATTENDANCE_EXPORT_BATCH_SIZE,
                function (Collection $chunk) use ($file, &$index): void {
                    foreach ($this->formatTeacherAttendanceRows($chunk) as $row) {
                        $index++;
                        fputcsv($file, array_map(
                            fn ($value): string => $this->sanitizeTeacherAttendanceCsvValue($value),
                            [
                                $index,
                                $row->teacher_code,
                                $row->teacher_name,
                                $row->email_gv ?? '',
                                $row->class_code,
                                $row->ten_lop ?? '',
                                $row->scheduled_duration_label,
                                $row->actual_duration_label,
                                $row->actual_duration_source,
                                $row->so_buoi_hoan_thanh,
                                $row->so_buoi_that_bai,
                                $row->gv_vao_hv_khong_vao,
                                $row->gv_khong_vao,
                                $row->hv_nghi_dung,
                                $row->hv_nghi_sai,
                                $row->gv_nghi_dung,
                                $row->gv_nghi_sai,
                            ]
                        ));
                    }

                    fflush($file);
                }
            );
            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    /**
     * Resolve the source label for actual attendance duration.
     *
     * @param object $row
     *
     * @return string
     */
    private function resolveTeacherAttendanceDurationSource(object $row): string
    {
        $logSessions = (int)($row->log_duration_sessions ?? 0);
        $legacySessions = (int)($row->legacy_duration_sessions ?? 0);

        if ($logSessions > 0 && $legacySessions > 0) {
            return BaoCaoConstants::TEACHER_ATTENDANCE_DURATION_MIXED_SOURCE;
        }

        if ($logSessions > 0) {
            return BaoCaoConstants::TEACHER_ATTENDANCE_DURATION_LOG_SOURCE;
        }

        if ($legacySessions > 0) {
            return BaoCaoConstants::TEACHER_ATTENDANCE_DURATION_LEGACY_SOURCE;
        }

        return BaoCaoConstants::TEACHER_ATTENDANCE_DURATION_UNAVAILABLE_SOURCE;
    }

    /**
     * Format a duration from seconds.
     *
     * @param int $seconds
     *
     * @return string
     */
    private function formatSeconds(int $seconds): string
    {
        return $this->formatMinutes((int)round(max(0, $seconds) / 60));
    }

    /**
     * Sanitize a CSV cell value.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function sanitizeTeacherAttendanceCsvValue(mixed $value): string
    {
        $cell = (string)$value;

        if (preg_match('/^[=+\-@]/', $cell)) {
            return "'" . $cell;
        }

        return $cell;
    }

    /**
     * Format duration in minutes into readable hours and minutes.
     *
     * @param int $minutes
     *
     * @return string
     */
    private function formatMinutes(int $minutes): string
    {
        return $this->classHistoryFormatterService->formatMinutes($minutes);
    }
}
