<?php

namespace App\Handler\Center\Admin;

use App\Constants\CenterCourseRatingConstants;
use App\Constants\CenterProgramRatingConstants;
use App\Repository\Center\ProgramEvaluationRepository;
use App\Services\Center\ProgramEvaluationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use stdClass;

class ProgramEvaluationHandler
{
    public function __construct(
        private readonly ProgramEvaluationRepository $repository,
        private readonly ProgramEvaluationService $service
    ) {
    }

    /**
     * Get program evaluation detail data.
     *
     * @param int $programId
     * @param array $filters
     *
     * @return array
     */
    public function getProgramShowData(int $programId, array $filters): array
    {
        $program = $this->repository->findProgram($programId);
        abort_unless($program, 404, 'Không tìm thấy chương trình.');

        $perPage = $this->resolvePerPage($filters, CenterProgramRatingConstants::ALLOWED_PER_PAGES, CenterProgramRatingConstants::DEFAULT_PER_PAGE);
        $reviews = $this->mapReviews($this->repository->getProgramEvaluations($programId, $perPage), 'program');
        $summary = $this->repository->getProgramEvaluationSummary($programId);

        return [
            'program' => $program,
            'reviews' => $reviews,
            'filters' => $filters,
            'pageTitle' => $program->ten,
            'pageSubtitle' => ($program->ma ?: CenterProgramRatingConstants::NO_CODE_LABEL)
                . ' · ' . (int)$summary->evaluation_count . ' ' . CenterProgramRatingConstants::RATING_COUNT_LABEL,
            'backUrl' => route(CenterProgramRatingConstants::ROUTE_INDEX),
            'backLabel' => CenterProgramRatingConstants::BACK_LABEL,
            'badge' => CenterProgramRatingConstants::DETAIL_BADGE,
            'emptyTitle' => CenterProgramRatingConstants::DETAIL_EMPTY_TITLE,
            'emptyMessage' => CenterProgramRatingConstants::DETAIL_EMPTY_MESSAGE,
            'panelTitle' => CenterProgramRatingConstants::LIST_PANEL_TITLE,
            'panelNote' => CenterProgramRatingConstants::LIST_PANEL_NOTE,
            'itemLabel' => CenterProgramRatingConstants::STUDENT_REVIEWS_ITEM_LABEL,
            'statCards' => $this->detailStatCards($summary, 'Khóa học liên quan', 'course_count', 'fa-book'),
        ];
    }

    /**
     * Get course evaluation index data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getCourseIndexData(array $filters): array
    {
        $keyword = isset($filters['keyword']) ? trim((string)$filters['keyword']) : '';
        $perPage = $this->resolvePerPage($filters, CenterCourseRatingConstants::ALLOWED_PER_PAGES, CenterCourseRatingConstants::DEFAULT_PER_PAGE);
        $resolved = [
            'keyword' => '' !== $keyword ? $keyword : null,
            'per_page' => $perPage,
        ];
        $courses = $this->repository->getCoursesWithRatingStats($resolved, $perPage);
        $courses->getCollection()->transform(fn (stdClass $course) => $this->enrichCourseRow($course));
        $stats = $this->repository->getCourseRatingStats($resolved);
        $avgScore = $this->service->normalizeScore((float)($stats['avg_score'] ?? 0));
        $hasActiveFilters = !empty($resolved['keyword']);

        return [
            'courses' => $courses,
            'filters' => $resolved,
            'hasActiveFilters' => $hasActiveFilters,
            'pageTitle' => CenterCourseRatingConstants::PAGE_TITLE,
            'pageSubtitle' => CenterCourseRatingConstants::PAGE_SUBTITLE,
            'searchPlaceholder' => CenterCourseRatingConstants::SEARCH_PLACEHOLDER,
            'indexRoute' => CenterCourseRatingConstants::ROUTE_INDEX,
            'emptyStateMessage' => $hasActiveFilters
                ? CenterCourseRatingConstants::EMPTY_FILTER_MESSAGE
                : CenterCourseRatingConstants::EMPTY_MESSAGE,
            'clearFilterLabel' => CenterCourseRatingConstants::CLEAR_FILTER_LABEL,
            'detailButton' => CenterCourseRatingConstants::DETAIL_BUTTON,
            'statCards' => [
                ['count' => number_format($courses->total()), 'label' => CenterCourseRatingConstants::TOTAL_COURSES_LABEL, 'icon' => 'fa-book', 'type' => 'primary'],
                ['count' => $avgScore > 0 ? number_format($avgScore, 1) . '/5' : CenterCourseRatingConstants::EMPTY_VALUE, 'label' => CenterCourseRatingConstants::AVG_SCORE_LABEL, 'icon' => 'fa-star', 'type' => 'warning'],
                ['count' => number_format((int)($stats['total_reviews'] ?? 0)), 'label' => 'Tổng lượt đánh giá', 'icon' => 'fa-comments', 'type' => 'success'],
            ],
        ];
    }

    /**
     * Get course evaluation detail data.
     *
     * @param int $courseId
     * @param array $filters
     *
     * @return array
     */
    public function getCourseShowData(int $courseId, array $filters): array
    {
        $course = $this->repository->findCourse($courseId);
        abort_unless($course, 404, 'Không tìm thấy khóa học.');

        $perPage = $this->resolvePerPage($filters, CenterCourseRatingConstants::ALLOWED_PER_PAGES, CenterCourseRatingConstants::DEFAULT_PER_PAGE);
        $reviews = $this->mapReviews($this->repository->getCourseEvaluations($courseId, $perPage), 'course');
        $summary = $this->repository->getCourseEvaluationSummary($courseId);

        return [
            'course' => $course,
            'reviews' => $reviews,
            'filters' => $filters,
            'pageTitle' => $course->ten,
            'pageSubtitle' => ($course->ma_khoa_hoc ?: CenterCourseRatingConstants::NO_CODE_LABEL)
                . ' · ' . (int)$summary->evaluation_count . ' ' . CenterCourseRatingConstants::RATING_COUNT_LABEL,
            'backUrl' => route(CenterCourseRatingConstants::ROUTE_INDEX),
            'backLabel' => CenterCourseRatingConstants::BACK_LABEL,
            'badge' => CenterCourseRatingConstants::DETAIL_BADGE,
            'emptyTitle' => CenterCourseRatingConstants::DETAIL_EMPTY_TITLE,
            'emptyMessage' => CenterCourseRatingConstants::DETAIL_EMPTY_MESSAGE,
            'panelTitle' => CenterCourseRatingConstants::LIST_PANEL_TITLE,
            'panelNote' => CenterCourseRatingConstants::LIST_PANEL_NOTE,
            'itemLabel' => CenterProgramRatingConstants::STUDENT_REVIEWS_ITEM_LABEL,
            'statCards' => $this->detailStatCards($summary, 'Chương trình liên quan', 'program_count', 'fa-graduation-cap'),
        ];
    }

    /**
     * Map paginated evaluations with student names and context.
     *
     * @param LengthAwarePaginator $reviews
     * @param string $scope
     *
     * @return LengthAwarePaginator
     */
    private function mapReviews(LengthAwarePaginator $reviews, string $scope): LengthAwarePaginator
    {
        $studentRows = [];

        foreach ($this->repository->studentsByEvaluationIdentifiersQuery(
            $reviews->getCollection()->pluck('email_or_masv')
        )->cursor() as $student) {
            $studentRows[] = $student;
        }

        $students = $this->service->buildStudentIdentityMap(collect($studentRows));
        $reviews->getCollection()->transform(function (stdClass $evaluation) use ($students, $scope) {
            $evaluation = $this->service->formatEvaluation($evaluation, $students);

            if ('program' === $scope) {
                $evaluation->program_name = '';
            }

            if ('course' === $scope) {
                $evaluation->course_name = '';
            }

            return $evaluation;
        });

        return $reviews;
    }

    /**
     * Enrich a course list row for display.
     *
     * @param stdClass $course
     *
     * @return stdClass
     */
    private function enrichCourseRow(stdClass $course): stdClass
    {
        $soDg = (int)($course->so_dg ?? 0);
        $avg = null !== $course->avg_diem ? $this->service->normalizeScore((float)$course->avg_diem) : null;
        $course->so_dg = $soDg;
        $course->avg_diem = $avg;
        $course->avg_diem_display = null !== $avg ? number_format($avg, 1) : CenterCourseRatingConstants::EMPTY_VALUE;
        $course->rating_count_display = $soDg > 0
            ? $soDg . ' ' . CenterCourseRatingConstants::RATING_COUNT_LABEL
            : CenterCourseRatingConstants::NO_RATING_LABEL;
        $course->class_count_display = ((int)($course->class_count ?? 0)) . ' ' . CenterCourseRatingConstants::CLASS_COUNT_LABEL;
        $course->latest_evaluation_display = $this->service->formatLatestDate($course->latest_evaluation_at ?? null);
        $course->detail_url = route(CenterCourseRatingConstants::ROUTE_SHOW, $course->id);
        $course->code_display = $course->ma_khoa_hoc ?: CenterCourseRatingConstants::NO_CODE_LABEL;

        return $course;
    }

    /**
     * Resolve a safe per-page value.
     *
     * @param array $filters
     * @param array $allowed
     * @param int $default
     *
     * @return int
     */
    private function resolvePerPage(array $filters, array $allowed, int $default): int
    {
        $perPage = (int)($filters['per_page'] ?? $default);

        return in_array($perPage, $allowed, true) ? $perPage : $default;
    }

    /**
     * Build detail stat cards from a summary row.
     *
     * @param object $summary
     * @param string $relatedLabel
     * @param string $relatedField
     * @param string $relatedIcon
     *
     * @return array
     */
    private function detailStatCards(object $summary, string $relatedLabel, string $relatedField, string $relatedIcon): array
    {
        $avg = (float)($summary->average_score ?? 0);

        return [
            ['count' => number_format((int)$summary->evaluation_count), 'label' => 'Phản hồi học viên', 'icon' => 'fa-comments', 'type' => 'primary'],
            ['count' => $avg > 0 ? number_format($avg, 1) . '/5' : CenterProgramRatingConstants::EMPTY_VALUE, 'label' => CenterProgramRatingConstants::AVG_SCORE_LABEL, 'icon' => 'fa-star', 'type' => 'warning'],
            ['count' => number_format((int)$summary->class_count), 'label' => 'Lớp liên quan', 'icon' => 'fa-users', 'type' => 'info'],
            ['count' => number_format((int)($summary->{$relatedField} ?? 0)), 'label' => $relatedLabel, 'icon' => $relatedIcon, 'type' => 'success'],
        ];
    }
}
