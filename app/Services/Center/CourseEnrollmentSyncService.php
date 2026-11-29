<?php

namespace App\Services\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Repository\Center\HocVienKhoaHocRepository;
use Illuminate\Support\Collection;

class CourseEnrollmentSyncService
{
    /**
     * Create a course enrollment sync service instance.
     *
     * @param CourseClassAssignmentService $classAssignmentService
     * @param HocVienKhoaHocRepository $khoaHocRepository
     *
     * @return void
     */
    public function __construct(
        private readonly CourseClassAssignmentService $classAssignmentService,
        private readonly HocVienKhoaHocRepository $khoaHocRepository
    ) {
    }

    /**
     * Sync active course access into student class enrollments.
     *
     * @param string $masv
     *
     * @return array
     */
    public function syncStudentCourseAccess(string $masv): array
    {
        $ownedCourseIds = $this->getOwnedCourseIds($masv);
        $leadId = $this->khoaHocRepository->getLinkedLeadId($masv);

        if ($ownedCourseIds->isNotEmpty() && $leadId) {
            foreach ($ownedCourseIds as $courseId) {
                if ($this->classAssignmentService->hasWithdrawnEnrollmentForCourse($masv, (int)$courseId)) {
                    continue;
                }

                $this->classAssignmentService->assignOrRequest($masv, (int)$leadId, (int)$courseId);
            }
        }

        return $this->khoaHocRepository->getStudentActiveEnrolledClassIds(
            $masv,
            $this->getStudentClassStatuses()
        );
    }

    /**
     * Get active class ids for courses.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function getActiveClassIdsForCourses(array $courseIds): array
    {
        return $this->classAssignmentService
            ->getActiveClassesForCourses($courseIds)
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Get active class statuses used for student course sync.
     *
     * @return array
     */
    public function getActiveClassStatuses(): array
    {
        return $this->classAssignmentService->getActiveClassStatuses();
    }

    /**
     * Get student enrolled class statuses.
     *
     * @return array
     */
    public function getStudentClassStatuses(): array
    {
        return CenterClassAssignmentConstants::STUDENT_CLASS_STATUSES;
    }

    /**
     * Get all participant-visible classes enrolled by a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentEnrolledClassIds(string $masv): array
    {
        return $this->khoaHocRepository->getStudentEnrolledClassIds($masv);
    }

    /**
     * Get active course ids owned by the student through their converted lead.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getOwnedCourseIds(string $masv): Collection
    {
        return $this->khoaHocRepository->getOwnedCourseIds($masv);
    }
}
