<?php

namespace App\Handler\Api;

use App\Repository\Api\RecommendationRepository;
use App\Services\Api\MobileDiscoveryService;

class RecommendationHandler
{
    public function __construct(
        private readonly RecommendationRepository $repository,
        private readonly MobileDiscoveryService $discoveryService
    ) {
    }

    /**
     * Get personalized recommendations for student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getRecommendationsForStudent(string $masv): array
    {
        $enrolledClassIds = $this->repository->getEnrolledClassIdsByMasv($masv);
        $enrolledProgramIds = $this->discoveryService->classContexts($masv)->flatMap(fn (object $class): array => $class->program_ids)->unique()->all();
        $available = $this->repository->getAvailableClasses($enrolledClassIds, 20);

        $sameProgramRecs = $available->filter(function ($c) use ($enrolledProgramIds) {
            return in_array($c->program_id, $enrolledProgramIds);
        })->values();

        $otherRecs = $available->filter(function ($c) use ($enrolledProgramIds) {
            return !in_array($c->program_id, $enrolledProgramIds);
        })->values();

        $recommended = $sameProgramRecs->merge($otherRecs);
        $enrollmentCounts = $this->repository->getEnrollmentCountsByClassIds($recommended->pluck('class_id'));

        return [
            'recommendations' => $recommended->map(function ($c) use ($enrollmentCounts, $enrolledProgramIds) {
                return [
                    'id' => $c->khoa_hoc_id ?? $c->class_id,
                    'class_id' => $c->class_id,
                    'class_name' => $c->course_name ?? $c->class_name,
                    'description' => $c->description,
                    'max_students' => $c->max_students,
                    'enrolled_count' => $enrollmentCounts->get($c->class_id, 0),
                    'hoc_phi' => (float)($c->hoc_phi ?? 0),
                    'price' => (float)($c->hoc_phi ?? 0),
                    'thumbnail_url' => $c->thumbnail,
                    'thumbnail' => $c->thumbnail,
                    'video_preview' => $c->video_intro,
                    'video_intro' => $c->video_intro,
                    'ngay_bat_dau' => $c->ngay_bat_dau,
                    'start_date' => $c->ngay_bat_dau,
                    'ngay_ket_thuc' => $c->ngay_ket_thuc,
                    'end_date' => $c->ngay_ket_thuc,
                    'reason' => in_array($c->program_id, $enrolledProgramIds)
                        ? 'Cùng chương trình bạn đang học'
                        : 'Phổ biến tại trung tâm',
                ];
            })->values(),
        ];
    }

    /**
     * Get approved course reviews with average rating and star breakdown.
     *
     * @param int $courseId
     *
     * @return array
     */
    public function getCourseReviews(int $courseId): array
    {
        $reviews = $this->repository->getApprovedCourseReviews($courseId);
        $breakdown = [];

        for ($i = 5; $i >= 1; $i--) {
            $breakdown[$i] = $reviews->where('rating', $i)->count();
        }

        $avg = $reviews->count() > 0
            ? round((float)$reviews->avg('rating'), 1)
            : 0;

        return [
            'average_rating' => $avg,
            'total_reviews' => $reviews->count(),
            'breakdown' => $breakdown,
            'reviews' => $reviews,
        ];
    }
}
