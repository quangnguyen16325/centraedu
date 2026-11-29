<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterCertificateConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\JlptCertificateLeaderboardConstants;
use App\Constants\JlptExamLeaderboardConstants;
use App\Repository\Center\JlptCertificateLeaderboardRepository;
use App\Repository\Center\JlptExamLeaderboardRepository;
use Illuminate\Support\Collection;

class JlptCertificateLeaderboardService
{
    public function __construct(
        private readonly JlptExamLeaderboardRepository $examRepository,
        private readonly JlptExamLeaderboardService $examLeaderboardService,
        private readonly JlptCertificateLeaderboardRepository $certificateRepository
    ) {
    }

    /**
     * Build certificate ranking payload for a class.
     *
     * @param object $class
     *
     * @return array
     */
    public function build(object $class): array
    {
        if (!$this->examLeaderboardService->classIsJlpt($class)) {
            return [
                'available' => false,
                'message' => JlptCertificateLeaderboardConstants::MESSAGE_NOT_JLPT,
                'ranking' => [],
            ];
        }

        $students = $this->examRepository->getActiveStudents((int)$class->id);

        if ($students->isEmpty()) {
            return $this->emptyPayload($class, false, JlptExamLeaderboardConstants::MESSAGE_NO_STUDENTS);
        }

        $masvList = $students->pluck('masv')->map(fn ($masv): string => (string)$masv)->all();
        $programIds = $this->examLeaderboardService->resolveClassProgramIds($class);
        $certificateRows = $this->certificateRepository->getCertificateRows(
            (int)$class->id,
            $programIds,
            $masvList
        );
        $ranking = $this->rankStudents($students, $certificateRows);
        $hasCertificates = [] !== $ranking;

        return [
            'available' => true,
            'class_name' => (string)($class->ten_lop ?? ''),
            'has_students' => true,
            'has_certificates' => $hasCertificates,
            'empty_message' => $hasCertificates ? '' : JlptCertificateLeaderboardConstants::MESSAGE_NO_CERTIFICATES,
            'formula_note' => $this->formulaNote(),
            'ranking' => $ranking,
        ];
    }

    /**
     * Build certificate leaderboard copy for class-detail views.
     *
     * @return array
     */
    public function getViewCopy(): array
    {
        return [
            'title' => JlptCertificateLeaderboardConstants::TITLE,
            'formula_note' => $this->formulaNote(),
            'message_loading' => JlptCertificateLeaderboardConstants::MESSAGE_LOADING,
            'message_load_error' => JlptCertificateLeaderboardConstants::MESSAGE_LOAD_ERROR,
            'columns' => [
                JlptExamLeaderboardConstants::COL_RANK,
                JlptExamLeaderboardConstants::COL_STUDENT,
                JlptCertificateLeaderboardConstants::COL_TYPE,
                JlptCertificateLeaderboardConstants::COL_TITLE,
                JlptCertificateLeaderboardConstants::COL_DATE,
                JlptExamLeaderboardConstants::COL_POINTS,
            ],
            'you_badge' => JlptExamLeaderboardConstants::YOU_BADGE,
            'message_no_scores' => JlptCertificateLeaderboardConstants::MESSAGE_NO_CERTIFICATES,
            'empty_score' => BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE,
            'tab_key' => JlptCertificateLeaderboardConstants::TAB_KEY,
            'trophy_icon' => CenterExamResultConstants::ICON_CHECK_CIRCLE,
            'css_path' => JlptExamLeaderboardConstants::CSS_PATH,
            'script_path' => JlptExamLeaderboardConstants::SCRIPT_PATH,
            'top_rank_limit' => JlptExamLeaderboardConstants::TOP_RANK_LIMIT,
            'variant' => JlptCertificateLeaderboardConstants::VARIANT,
        ];
    }

    /**
     * Rank students who have class certificates.
     *
     * @param Collection $students
     * @param Collection $certificateRows
     *
     * @return array
     */
    private function rankStudents(Collection $students, Collection $certificateRows): array
    {
        $certificatesByStudent = $certificateRows->groupBy(fn (object $row): string => (string)$row->masv);
        $ranking = [];

        foreach ($students as $student) {
            $masv = (string)$student->masv;
            $certificates = $certificatesByStudent->get($masv);

            if (null === $certificates || $certificates->isEmpty()) {
                continue;
            }

            $ranking[] = $this->buildStudentRow($student, $certificates);
        }

        usort(
            $ranking,
            static function (array $left, array $right): int {
                return $right['ranking_points'] <=> $left['ranking_points']
                    ?: $right['type_points'] <=> $left['type_points']
                    ?: strcmp((string)$right['issue_date_sort'], (string)$left['issue_date_sort'])
                    ?: strcmp((string)$left['masv'], (string)$right['masv']);
            }
        );

        foreach ($ranking as $index => &$row) {
            $row['rank'] = $index + 1;
            unset($row['type_points'], $row['issue_date_sort']);
        }
        unset($row);

        return $ranking;
    }

    /**
     * Build one ranking row from a student's certificates.
     *
     * @param object $student
     * @param Collection $certificates
     *
     * @return array
     */
    private function buildStudentRow(object $student, Collection $certificates): array
    {
        $best = $certificates->sortByDesc(
            fn (object $certificate): int => $this->typePoints((string)($certificate->loai ?? ''))
        )->first();
        $type = (string)($best->loai ?? CenterCertificateConstants::TYPE_COMPLETION);
        $typePoints = $this->typePoints($type);
        $certificateCount = $certificates->count();

        return [
            'masv' => (string)$student->masv,
            'name' => trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? '')),
            'cert_type' => CenterCertificateConstants::TYPE_LABELS[$type]
                ?? CenterCertificateConstants::TYPE_LABELS[CenterCertificateConstants::TYPE_COMPLETION],
            'cert_title' => (string)($best->title ?? ''),
            'certificate_no' => (string)($best->certificate_no ?? ''),
            'issue_date' => $this->formatIssueDate((string)($best->issue_date ?? '')),
            'issue_date_sort' => (string)($best->issue_date ?? ''),
            'cert_count' => $certificateCount,
            'type_points' => $typePoints,
            'ranking_points' => $typePoints + ($certificateCount * JlptCertificateLeaderboardConstants::CERT_COUNT_BONUS),
        ];
    }

    /**
     * Get ranking points for a certificate type.
     *
     * @param string $type
     *
     * @return int
     */
    private function typePoints(string $type): int
    {
        return CenterCertificateConstants::TYPE_POINTS[$type]
            ?? CenterCertificateConstants::TYPE_POINTS[CenterCertificateConstants::TYPE_COMPLETION];
    }

    /**
     * Format an issue date for display.
     *
     * @param string $issueDate
     *
     * @return string
     */
    private function formatIssueDate(string $issueDate): string
    {
        if ('' === $issueDate) {
            return BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        }

        $timestamp = strtotime($issueDate);

        if (false === $timestamp) {
            return BaoCaoConstants::TEACHER_HISTORY_EMPTY_VALUE;
        }

        return date(JlptCertificateLeaderboardConstants::DATE_FORMAT, $timestamp);
    }

    /**
     * Build ranking formula copy from certificate type points.
     *
     * @return string
     */
    private function formulaNote(): string
    {
        $typeParts = [];

        foreach (CenterCertificateConstants::TYPE_POINTS as $type => $points) {
            $typeParts[] = CenterCertificateConstants::TYPE_LABELS[$type] . ' ' . $points;
        }

        return 'Điểm xếp hạng = điểm loại chứng chỉ ('
            . implode(', ', $typeParts)
            . ') + số chứng chỉ × '
            . JlptCertificateLeaderboardConstants::CERT_COUNT_BONUS
            . ', lấy loại cao nhất.';
    }

    /**
     * Build an empty ranking payload.
     *
     * @param object $class
     * @param bool $hasStudents
     * @param string $emptyMessage
     *
     * @return array
     */
    private function emptyPayload(object $class, bool $hasStudents, string $emptyMessage): array
    {
        return [
            'available' => true,
            'class_name' => (string)($class->ten_lop ?? ''),
            'has_students' => $hasStudents,
            'has_certificates' => false,
            'empty_message' => $emptyMessage,
            'formula_note' => $this->formulaNote(),
            'ranking' => [],
        ];
    }
}
