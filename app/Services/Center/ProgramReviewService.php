<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramContactConstants;
use App\Constants\CenterProgramRatingConstants;
use App\Constants\CenterProgramVersionConstants;
use App\Repository\Center\CenterFrontendRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ProgramReviewService
{
    public function __construct(
        private readonly CenterFrontendRepository $repository
    ) {
    }

    /**
     * Get rating display data for program list cards.
     *
     * @param array $programIds
     *
     * @return array<int, object>
     */
    public function getProgramListRatingData(array $programIds): array
    {
        $stats = $this->repository->getApprovedRatingStatsByProgramIds($programIds);
        $result = [];

        foreach ($programIds as $programId) {
            $programId = (int) $programId;
            $stat = $stats[$programId] ?? null;
            $avgRating = round((float) ($stat->avg_rating ?? 0), 1);
            $reviewCount = (int) ($stat->review_count ?? 0);

            $result[$programId] = (object) [
                'avg_rating' => $avgRating,
                'avg_rating_display' => number_format($avgRating, 1),
                'review_count' => $reviewCount,
                'rating_stars' => $this->buildRatingStars($avgRating),
                'rating_label' => $reviewCount > 0
                    ? number_format($avgRating, 1) . ' (' . $reviewCount . ')'
                    : '(' . $reviewCount . ')',
            ];
        }

        return $result;
    }

    /**
     * Get approved reviews mapped for a program.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getReviewsByProgramId(int $programId): array
    {
        return $this->repository->getApprovedReviewsByProgramId($programId)
            ->map(fn ($review) => $this->mapReview($review, false))
            ->all();
    }

    /**
     * Get student review data for program detail views.
     *
     * @param int $programId
     * @param string|null $tab
     * @param int $page
     *
     * @return array
     */
    public function getStudentReviewsDetailData(int $programId, ?string $tab = null, int $page = 1): array
    {
        $summary = $this->repository->getApprovedRatingSummaryByProgramId($programId);
        $reviewCount = (int) ($summary->review_count ?? 0);
        $avgRating = round((float) ($summary->avg_rating ?? 0), 1);

        $reviews = $this->repository->getApprovedReviewsByProgramIdPaginated(
            $programId,
            CenterProgramRatingConstants::STUDENT_REVIEWS_PER_PAGE
        );

        $reviews->getCollection()->transform(
            fn ($review) => $this->mapReview($review, true)
        );

        $reviews->appends([
            'tab' => CenterProgramConstants::TAB_CONTENT,
        ]);

        $activeTab = $this->resolveActiveTab($tab, $page);

        return [
            'studentReviews' => $reviews,
            'avgRating' => $avgRating,
            'avgRatingDisplay' => number_format($avgRating, 1),
            'reviewCount' => $reviewCount,
            'ratingDistRows' => $this->buildRatingDistributionRows(
                $this->repository->getApprovedRatingDistributionByProgramId($programId),
                $reviewCount
            ),
            'ratingStars' => $this->buildRatingStars($avgRating),
            'learningOutcomesTitle' => CenterProgramRatingConstants::LEARNING_OUTCOMES_TITLE,
            'learningOutcomesOpenClass' => CenterProgramRatingConstants::LEARNING_OUTCOMES_OPEN_CLASS,
            'ratingBreakdownTotalLabel' => CenterProgramRatingConstants::RATING_BREAKDOWN_TOTAL_LABEL,
            'studentReviewsTitle' => CenterProgramRatingConstants::STUDENT_REVIEWS_TITLE,
            'studentReviewsEmptyMessage' => CenterProgramRatingConstants::STUDENT_REVIEWS_EMPTY_MESSAGE,
            'studentReviewsItemLabel' => CenterProgramRatingConstants::STUDENT_REVIEWS_ITEM_LABEL,
            'ratingCountLabel' => CenterProgramRatingConstants::RATING_COUNT_LABEL,
            'studentReviewsPartial' => CenterProgramConstants::VIEW_STUDENT_REVIEWS_PARTIAL,
            'activeTab' => $activeTab,
            'isOverviewTab' => $activeTab === CenterProgramConstants::TAB_OVERVIEW,
            'isContentTab' => $activeTab === CenterProgramConstants::TAB_CONTENT,
            'isRulesTab' => $activeTab === CenterProgramConstants::TAB_RULES,
            'isFaqTab' => $activeTab === CenterProgramConstants::TAB_FAQ,
            'isContactTab' => $activeTab === CenterProgramConstants::TAB_CONTACT,
            'isVersionTab' => $activeTab === CenterProgramConstants::TAB_VERSION,
            'tabOverview' => CenterProgramConstants::TAB_OVERVIEW,
            'tabContent' => CenterProgramConstants::TAB_CONTENT,
            'tabRules' => CenterProgramConstants::TAB_RULES,
            'tabFaq' => CenterProgramConstants::TAB_FAQ,
            'tabContact' => CenterProgramConstants::TAB_CONTACT,
            'tabVersion' => CenterProgramConstants::TAB_VERSION,
            'contactTabLabel' => CenterProgramContactConstants::TAB_LABEL,
            'versionTabLabel' => CenterProgramVersionConstants::TAB_LABEL,
        ];
    }

    /**
     * Build rating distribution map.
     *
     * @param array $reviews
     *
     * @return array
     */
    public function getRatingDistribution(array $reviews): array
    {
        $dist = $this->emptyRatingDistribution();

        foreach ($reviews as $review) {
            $rating = (int) ($review->rating ?? 0);
            if (isset($dist[$rating])) {
                $dist[$rating]++;
            }
        }

        return $dist;
    }

    /**
     * Resolve active tab for program detail page.
     *
     * @param string|null $tab
     * @param int $page
     *
     * @return string
     */
    private function resolveActiveTab(?string $tab, int $page): string
    {
        if ($tab && in_array($tab, CenterProgramConstants::DETAIL_TABS, true)) {
            return $tab;
        }

        if ($page > 1) {
            return CenterProgramConstants::TAB_CONTENT;
        }

        return CenterProgramConstants::TAB_OVERVIEW;
    }

    /**
     * Map a raw review row into display object.
     *
     * @param object $review
     * @param bool $useAbsoluteDate
     *
     * @return object
     */
    private function mapReview(object $review, bool $useAbsoluteDate): object
    {
        $studentName = trim((string) ($review->sv_name ?? ''));
        $name = $review->lead_name
            ?: ($studentName !== '' ? $studentName : CenterProgramRatingConstants::STUDENT_REVIEWS_ANONYMOUS_NAME);
        $rating = (int) ($review->rating ?? 0);

        $rawAvatar = $review->lead_avatar ?: ($review->sv_avatar ?: null);
        $avatar = null;

        if ($rawAvatar) {
            if (str_starts_with($rawAvatar, 'http://') || str_starts_with($rawAvatar, 'https://')) {
                $avatar = $rawAvatar;
            } else {
                $avatar = url($rawAvatar);
            }
        }

        return (object) [
            'id' => $review->id,
            'rating' => $rating,
            'text' => $review->comment,
            'course' => $review->course_name,
            'name' => $name,
            'initial' => mb_strtoupper(mb_substr($name, 0, 1)),
            'avatar' => $avatar,
            'date' => $useAbsoluteDate
                ? $this->formatAbsoluteDate($review->created_at)
                : $this->formatDate($review->created_at),
            'created_at' => $review->created_at,
            'stars' => $this->buildRatingStars((float) $rating),
            'hasAvatar' => !empty($avatar),
            'hasCourse' => !empty($review->course_name),
            'hasText' => !empty($review->comment),
        ];
    }

    /**
     * Build distribution rows ready for blade rendering.
     *
     * @param Collection $rows
     * @param int $reviewCount
     *
     * @return array
     */
    private function buildRatingDistributionRows(Collection $rows, int $reviewCount): array
    {
        $dist = $this->buildRatingDistribution($rows);
        $result = [];

        foreach ($dist as $star => $count) {
            $star = (int) $star;
            $count = (int) $count;
            $percent = $reviewCount > 0 ? (int) round(($count / $reviewCount) * 100) : 0;

            $result[] = (object) [
                'star' => $star,
                'count' => $count,
                'percent' => $percent,
                'label' => CenterProgramRatingConstants::RATING_LEVEL_LABELS[$star]
                    ?? ($star . ' ' . CenterProgramRatingConstants::STAR_FILLED),
                'percentLabel' => $percent . '%',
                'countLabel' => $count . ' ' . CenterProgramRatingConstants::STUDENT_REVIEWS_ITEM_LABEL,
            ];
        }

        return $result;
    }

    /**
     * Build distribution from grouped query rows.
     *
     * @param Collection $rows
     *
     * @return array
     */
    private function buildRatingDistribution(Collection $rows): array
    {
        $dist = $this->emptyRatingDistribution();

        foreach ($rows as $row) {
            $rating = (int) ($row->rating ?? 0);
            if (isset($dist[$rating])) {
                $dist[$rating] = (int) $row->total;
            }
        }

        return $dist;
    }

    /**
     * Build empty rating distribution.
     *
     * @return array
     */
    private function emptyRatingDistribution(): array
    {
        $dist = [];

        for ($rating = CenterProgramRatingConstants::MAX_RATING; $rating >= 1; $rating--) {
            $dist[$rating] = 0;
        }

        return $dist;
    }

    /**
     * Build filled/empty star string for rating score.
     *
     * @param float $ratingScore
     *
     * @return string
     */
    private function buildRatingStars(float $ratingScore): string
    {
        $filled = (int) round(min(CenterProgramRatingConstants::MAX_RATING, max(0, $ratingScore)));
        $empty = CenterProgramRatingConstants::MAX_RATING - $filled;

        return str_repeat(CenterProgramRatingConstants::STAR_FILLED, $filled)
            . str_repeat(CenterProgramRatingConstants::STAR_EMPTY, $empty);
    }

    /**
     * Format review date for relative display.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatDate(?string $date): string
    {
        if (!$date) {
            return '';
        }

        $carbon = Carbon::parse($date);
        Carbon::setLocale(CenterProgramRatingConstants::STUDENT_REVIEWS_LOCALE);

        if ($carbon->diffInDays() < CenterProgramRatingConstants::STUDENT_REVIEWS_RELATIVE_DAY_LIMIT) {
            return $carbon->diffForHumans();
        }

        return $carbon->format(CenterProgramRatingConstants::STUDENT_REVIEWS_DATE_FORMAT);
    }

    /**
     * Format review date for absolute display.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatAbsoluteDate(?string $date): string
    {
        if (!$date) {
            return '';
        }

        return Carbon::parse($date)->format(CenterProgramRatingConstants::STUDENT_REVIEWS_DATETIME_FORMAT);
    }
}
