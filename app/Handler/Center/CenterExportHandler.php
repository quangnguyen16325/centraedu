<?php

namespace App\Handler\Center;

use App\Constants\CenterUserRoleConstants;
use App\Repository\Center\CenterExportRepository;
use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\CenterStudentRepository;

class CenterExportHandler
{
    public function __construct(
        private readonly CenterExportRepository $exportRepository,
        private readonly CenterMentorAssignmentRepository $mentorRepository,
        private readonly CenterStudentRepository $studentRepository
    ) {
    }

    /**
     * Get filter options for the export dashboard.
     *
     * @return array
     */
    public function getIndexData(): array
    {
        $classes = $this->exportRepository->getActiveClasses();
        $classOptions = $classes
            ->map(static fn ($c): array => ['value' => (string)$c->id, 'label' => $c->ten_lop])
            ->toArray();

        return [
            'classes' => $classes,
            'classOptions' => $classOptions,
        ];
    }

    /**
     * Build student export CSV payload.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     * @param string|null $userRole
     * @param string $userEmail
     *
     * @return array
     */
    public function buildStudentsExport(?int $classId, ?string $dateFrom, ?string $dateTo, ?string $userRole, string $userEmail): array
    {
        $assignedMasvs = null;

        if (CenterUserRoleConstants::ROLE_COVAN === $userRole) {
            $assignedMasvs = $this->mentorRepository->getAssignedStudentIds($userEmail);
        }

        $data = $this->studentRepository->getStudentsForExport($classId, $assignedMasvs, $dateFrom, $dateTo);

        $rows = $data->map(function ($s): array {
            $formattedDate = '';

            if (!empty($s->ngay_dang_ky)) {
                $time = strtotime((string)$s->ngay_dang_ky);
                $formattedDate = $time ? date('d/m/Y', $time) : (string)$s->ngay_dang_ky;
            }

            return [
                'masv' => $s->masv,
                'hodem' => $s->hodem,
                'ten' => $s->ten,
                'email' => $s->email,
                'ten_lop' => $s->ten_lop,
                'tenhocphan' => $s->tenhocphan,
                'ngay_dang_ky' => $formattedDate,
                'lessons_done' => $s->lessons_done ?? 0,
                'best_quiz' => (null !== $s->best_quiz && '' !== $s->best_quiz) ? $s->best_quiz : 0,
                'diem_cuoi_ky' => (null !== $s->diem_cuoi_ky && '' !== $s->diem_cuoi_ky) ? $s->diem_cuoi_ky : 0,
            ];
        })->toArray();

        return [
            'rows' => $rows,
            'headers' => [
                'Mã SV', 'Họ đệm', 'Tên', 'Email',
                'Lớp', 'Học phần', 'Ngày đăng ký', 'Bài đã học',
                'Điểm quiz cao nhất', 'Điểm cuối kỳ',
            ],
            'filename' => 'hocvien_' . ($classId ? "lop{$classId}_" : '') . date('Ymd_His') . '.csv',
        ];
    }

    /**
     * Build exam results export CSV payload.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return array
     */
    public function buildExamResultsExport(?int $classId, ?string $dateFrom, ?string $dateTo): array
    {
        $data = $this->exportRepository->getExamResultsForExport($classId, $dateFrom, $dateTo);
        $statusMap = [
            'submitted' => 'Đã nộp bài',
            'graded' => 'Đã chấm điểm',
            'auto_graded' => 'Đã chấm điểm',
            'in_progress' => 'Đang làm bài',
            'doing' => 'Đang làm bài',
            'abandoned' => 'Đã bỏ dở',
        ];

        $rows = $data->map(function ($row) use ($statusMap): array {
            return [
                'masv' => $row->masv,
                'ho_ten' => $row->ho_ten,
                'ten_lop' => $row->ten_lop,
                'ten_bai_thi' => $row->ten_bai_thi,
                'ngay_thi' => $this->formatDateTime($row->ngay_thi),
                'diem' => (null !== $row->diem && '' !== $row->diem) ? $row->diem : 0,
                'status' => $statusMap[$row->status] ?? $row->status,
                'started_at' => $this->formatDateTime($row->started_at),
                'submitted_at' => $this->formatDateTime($row->submitted_at),
            ];
        })->toArray();

        return [
            'rows' => $rows,
            'headers' => [
                'Mã SV', 'Họ tên', 'Lớp', 'Tên bài thi',
                'Ngày thi', 'Điểm', 'Trạng thái',
                'Bắt đầu', 'Nộp bài',
            ],
            'filename' => 'ketqua_thi_' . date('Ymd_His') . '.csv',
        ];
    }

    /**
     * Build leaderboard export CSV payload.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return array
     */
    public function buildLeaderboardExport(?int $classId, ?string $dateFrom, ?string $dateTo): array
    {
        $students = $this->exportRepository->getLeaderboardForExport($classId, $dateFrom, $dateTo);

        $ranked = $students->map(function ($s) {
            $examScore = min(($s->diem_cuoi_ky ?? 0) * 10, 100);
            $progressScore = min(($s->progress_count ?? 0) * 10, 100);
            $quizScore = min($s->avg_quiz ?? 0, 100);
            $hwScore = min(($s->hw_submitted ?? 0) * 20, 100);
            $s->composite = round($examScore * 0.4 + $progressScore * 0.3 + $quizScore * 0.2 + $hwScore * 0.1, 1);

            return $s;
        })->sortByDesc('composite')->values();

        $rank = 1;
        $rows = $ranked->map(function ($s) use (&$rank): array {
            $formattedDate = '';

            if (!empty($s->ngay_tham_gia)) {
                $time = strtotime((string)$s->ngay_tham_gia);
                $formattedDate = $time ? date('d/m/Y', $time) : (string)$s->ngay_tham_gia;
            }

            return [
                'rank' => $rank++,
                'masv' => $s->masv,
                'ho_ten' => $s->ho_ten,
                'ten_lop' => $s->ten_lop,
                'ngay_tham_gia' => $formattedDate,
                'diem_cuoi_ky' => $s->diem_cuoi_ky ?? 0,
                'progress' => $s->progress_count ?? 0,
                'avg_quiz' => round($s->avg_quiz ?? 0, 1),
                'hw_submitted' => $s->hw_submitted ?? 0,
                'composite' => $s->composite ?? 0,
            ];
        })->toArray();

        return [
            'rows' => $rows,
            'headers' => [
                'Hạng', 'Mã SV', 'Họ tên', 'Lớp', 'Ngày tham gia',
                'Điểm CK', 'Bài đã học', 'TB Quiz',
                'BT đã nộp', 'Điểm tổng hợp',
            ],
            'filename' => 'xephanghv_' . date('Ymd_His') . '.csv',
        ];
    }

    /**
     * Build attendance export CSV payload.
     *
     * @param int|null $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return array
     */
    public function buildAttendanceExport(?int $classId, ?string $dateFrom, ?string $dateTo): array
    {
        $data = $this->exportRepository->getAttendanceForExport($classId, $dateFrom, $dateTo);

        $periodLabel = 'Toàn bộ';

        if ($dateFrom && $dateTo) {
            $periodLabel = date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo));
        } elseif ($dateFrom) {
            $periodLabel = 'Từ ' . date('d/m/Y', strtotime($dateFrom));
        } elseif ($dateTo) {
            $periodLabel = 'Đến ' . date('d/m/Y', strtotime($dateTo));
        }

        $rows = $data->map(function ($s) use ($periodLabel): array {
            $total = $s->total_sessions ?: 1;

            return [
                'masv' => $s->masv,
                'ho_ten' => $s->ho_ten,
                'ten_lop' => $s->ten_lop,
                'thoi_gian' => $periodLabel,
                'total_sessions' => $s->total_sessions ?? 0,
                'present_count' => $s->present_count ?? 0,
                'absent_count' => $s->absent_count ?? 0,
                'late_count' => $s->late_count ?? 0,
                'rate' => round(($s->present_count / $total) * 100, 1) . '%',
            ];
        })->toArray();

        return [
            'rows' => $rows,
            'headers' => [
                'Mã SV', 'Họ tên', 'Lớp', 'Thời gian',
                'Tổng buổi', 'Có mặt', 'Vắng', 'Muộn', 'Tỷ lệ CC',
            ],
            'filename' => 'diemdanh_' . date('Ymd_His') . '.csv',
        ];
    }

    /**
     * Neutralize spreadsheet formula triggers in exported CSV cells.
     *
     * @param mixed $value
     *
     * @return mixed
     */
    public function sanitizeCsvCell(mixed $value): mixed
    {
        if (!is_string($value) || '' === $value) {
            return $value;
        }

        if (preg_match('/^[\t\r\n]*[=+\-@]/', $value)) {
            return "'" . $value;
        }

        return $value;
    }

    /**
     * Format a datetime string for CSV output.
     *
     * @param mixed $dateTime
     *
     * @return string
     */
    private function formatDateTime(mixed $dateTime): string
    {
        if (empty($dateTime)) {
            return '';
        }

        $timestamp = strtotime((string)$dateTime);

        return $timestamp ? date('d/m/Y H:i', $timestamp) : (string)$dateTime;
    }
}
