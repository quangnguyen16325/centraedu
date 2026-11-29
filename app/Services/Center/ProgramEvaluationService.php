<?php

namespace App\Services\Center;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterProgramRatingConstants;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use stdClass;

class ProgramEvaluationService
{
    /**
     * Build a student identity lookup for evaluation presentation.
     *
     * @param Collection $students
     *
     * @return array
     */
    public function buildStudentIdentityMap(Collection $students): array
    {
        $identityMap = [];

        foreach ($students as $student) {
            $fullName = trim((string)$student->hodem . ' ' . (string)$student->ten);

            foreach ([$student->masv, $student->email] as $identifier) {
                if ($identifier) {
                    $identityMap[mb_strtolower(trim((string)$identifier))] = $fullName;
                }
            }
        }

        return $identityMap;
    }

    /**
     * Format one student evaluation for catalog detail pages.
     *
     * @param stdClass $evaluation
     * @param array $students
     *
     * @return stdClass
     */
    public function formatEvaluation(stdClass $evaluation, array $students): stdClass
    {
        $identifier = trim((string)$evaluation->email_or_masv);
        $displayName = $students[mb_strtolower($identifier)] ?? $identifier;
        $evaluation->score = $this->normalizeScore((float)$evaluation->diem_so);
        $evaluation->display_name = $displayName !== ''
            ? $displayName
            : CenterProgramRatingConstants::STUDENT_REVIEWS_ANONYMOUS_NAME;
        $evaluation->display_initial = mb_strtoupper(mb_substr($evaluation->display_name, 0, 1));
        $evaluation->has_distinct_name = $evaluation->display_name !== $identifier && '' !== $identifier;
        $evaluation->created_at_display = $evaluation->created_at
            ? Carbon::parse($evaluation->created_at)->format(CenterProgramRatingConstants::STUDENT_REVIEWS_DATETIME_FORMAT)
            : CenterProgramRatingConstants::EMPTY_VALUE;
        $evaluation->criteria = $this->parseCriteria($evaluation->nhan_xet ?? null);
        $evaluation->class_name = trim((string)($evaluation->ten_lop ?? ''));
        $evaluation->class_code = trim((string)($evaluation->ma_lop ?? ''));
        $evaluation->course_name = trim((string)($evaluation->course_name ?? ''));
        $evaluation->program_name = trim((string)($evaluation->program_name ?? ''));
        $evaluation->class_url = !empty($evaluation->center_lhp_id)
            ? route('ad.center.student_evaluations.show', (int)$evaluation->center_lhp_id)
            : '';

        return $evaluation;
    }

    /**
     * Format a latest evaluation timestamp.
     *
     * @param string|null $date
     *
     * @return string
     */
    public function formatLatestDate(?string $date): string
    {
        if (!$date) {
            return CenterProgramRatingConstants::EMPTY_VALUE;
        }

        return Carbon::parse($date)->format(CenterProgramRatingConstants::STUDENT_REVIEWS_DATETIME_FORMAT);
    }

    /**
     * Normalize legacy evaluation scores to five stars.
     *
     * @param float $score
     *
     * @return float
     */
    public function normalizeScore(float $score): float
    {
        if ($score > CenterClassEvaluationConstants::LEGACY_SCORE_MAX) {
            return (float)CenterClassEvaluationConstants::SCORE_MAX;
        }

        if ($score > CenterClassEvaluationConstants::SCORE_MAX) {
            $score /= 2;
        }

        return max(
            CenterClassEvaluationConstants::SCORE_MIN,
            min(CenterClassEvaluationConstants::SCORE_MAX, round($score, 1))
        );
    }

    /**
     * Parse teacher/student evaluation criteria JSON.
     *
     * @param string|null $nhanXet
     *
     * @return array|null
     */
    private function parseCriteria(?string $nhanXet): ?array
    {
        if (!$nhanXet) {
            return null;
        }

        $parsed = json_decode($nhanXet, true);

        if (!is_array($parsed) || empty($parsed)) {
            return null;
        }

        $labels = [
            'prep' => 'Chuẩn bị bài',
            'interaction' => 'Tương tác',
            'vocab' => 'Từ vựng',
            'grammar' => 'Ngữ pháp',
            'pronounce' => 'Phát âm',
            'reflex' => 'Phản xạ',
            'comprehension' => 'Tiếp thu',
        ];
        $criteria = [];

        foreach ($labels as $key => $label) {
            if (isset($parsed[$key])) {
                $criteria[] = [
                    'key' => $key,
                    'label' => $label,
                    'score' => (float)$parsed[$key],
                ];
            }
        }

        return !empty($criteria) ? $criteria : null;
    }
}
