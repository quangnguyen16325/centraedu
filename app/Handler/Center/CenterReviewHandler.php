<?php

namespace App\Handler\Center;

use App\Services\Center\CourseReviewService;
use Illuminate\Auth\Access\AuthorizationException;

class CenterReviewHandler
{
    public function __construct(
        private readonly CourseReviewService $courseReviewService
    ) {
    }

    /**
     * Store or update an eligible student's course review.
     *
     * @param int $leadId
     * @param int $khoaHocId
     * @param int $rating
     * @param string|null $comment
     *
     * @throws AuthorizationException
     *
     * @return void
     */
    public function upsertReview(int $leadId, int $khoaHocId, int $rating, ?string $comment): void
    {
        $this->courseReviewService->submitLeadReview(
            $leadId,
            $khoaHocId,
            $rating,
            $comment
        );
    }

    /**
     * Store or update a public program review.
     *
     * @param int $programId
     * @param int $rating
     * @param string|null $comment
     *
     * @return void
     */
    public function storeProgramReviewFromFrontend(int $programId, int $rating, ?string $comment): void
    {
        $this->courseReviewService->submitProgramReview(
            $programId,
            $rating,
            $comment,
            session('center_lead_id'),
            session('masv') ?? session('user')
        );
    }
}
