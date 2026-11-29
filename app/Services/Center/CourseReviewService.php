<?php

namespace App\Services\Center;

use App\Repository\Center\CourseReviewRepository;
use Illuminate\Auth\Access\AuthorizationException;

class CourseReviewService
{
    public function __construct(
        private readonly CourseReviewRepository $repository
    ) {
    }

    /**
     * Check whether a student can review a course.
     *
     * @param string $studentCode
     * @param int $courseId
     *
     * @return bool
     */
    public function canStudentReviewCourse(string $studentCode, int $courseId): bool
    {
        return $this->repository->studentCanReviewCourse($studentCode, $courseId);
    }

    /**
     * Submit a public program review.
     *
     * @param int $programId
     * @param int $rating
     * @param string|null $comment
     * @param int|null $leadId
     * @param string|null $studentCode
     *
     * @return void
     */
    public function submitProgramReview(
        int $programId,
        int $rating,
        ?string $comment,
        ?int $leadId,
        ?string $studentCode
    ): void {
        $this->repository->upsertProgramReview(
            $programId,
            $rating,
            $comment,
            $leadId,
            $studentCode
        );
    }

    /**
     * Check whether a converted lead can review a course.
     *
     * @param int $leadId
     * @param int $courseId
     *
     * @return bool
     */
    public function canLeadReviewCourse(int $leadId, int $courseId): bool
    {
        $studentCode = $this->repository->getStudentCodeByLeadId($leadId);

        return null !== $studentCode
            && $this->canStudentReviewCourse($studentCode, $courseId);
    }

    /**
     * Submit a course review for an eligible student.
     *
     * @param string $studentCode
     * @param int $courseId
     * @param int $rating
     * @param string|null $comment
     *
     * @throws AuthorizationException
     *
     * @return void
     */
    public function submitStudentReview(
        string $studentCode,
        int $courseId,
        int $rating,
        ?string $comment
    ): void {
        if (!$this->canStudentReviewCourse($studentCode, $courseId)) {
            throw new AuthorizationException('Bạn chưa được đăng ký lớp học thuộc khóa học này.');
        }

        $this->repository->upsertStudentReview(
            $studentCode,
            $courseId,
            $rating,
            $comment
        );
    }

    /**
     * Submit a course review for an eligible converted lead.
     *
     * @param int $leadId
     * @param int $courseId
     * @param int $rating
     * @param string|null $comment
     *
     * @throws AuthorizationException
     *
     * @return void
     */
    public function submitLeadReview(
        int $leadId,
        int $courseId,
        int $rating,
        ?string $comment
    ): void {
        $studentCode = $this->repository->getStudentCodeByLeadId($leadId);

        if (null === $studentCode || !$this->canStudentReviewCourse($studentCode, $courseId)) {
            throw new AuthorizationException('Bạn chưa được đăng ký lớp học thuộc khóa học này.');
        }

        $this->repository->upsertStudentReview(
            $studentCode,
            $courseId,
            $rating,
            $comment,
            $leadId
        );
    }
}
