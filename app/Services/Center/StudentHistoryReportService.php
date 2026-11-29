<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterUserRoleConstants;
use App\Exports\StudentHistoryExport;
use App\Repository\Center\BaoCaoRepository;
use App\Repository\Center\CenterMentorAssignmentRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class StudentHistoryReportService
{
    /**
     * Create the student-history report service.
     *
     * @param BaoCaoRepository $repository
     * @param CenterMentorAssignmentRepository $mentorRepository
     */
    public function __construct(
        private readonly BaoCaoRepository $repository,
        private readonly CenterMentorAssignmentRepository $mentorRepository
    ) {
    }

    /**
     * Add the current operator scope to report filters.
     *
     * @param array $filters
     *
     * @return array
     */
    public function applyOperatorScope(array $filters): array
    {
        $filters['mentor_email'] = $this->getMentorEmail();

        return $filters;
    }

    /**
     * Build data for the student learning-history report.
     *
     * @param array $filters
     *
     * @return array
     *
     * @throws AuthorizationException
     */
    public function getReport(array $filters): array
    {
        $student = null;
        $class = null;
        $classGroups = $this->emptyPaginator();
        $teachers = $this->repository->getTeachers();
        $students = $this->repository->searchStudentsForHistory(null, $this->getMentorEmail());
        $stats = $this->emptyStats();

        $studentCode = trim((string)($filters['masv'] ?? ''));
        $classId = isset($filters['lhp_id']) ? (int)$filters['lhp_id'] : null;
        $mentorEmail = $this->getMentorEmail();

        if (
            '' !== $studentCode
            &&
            $mentorEmail
            && !$this->mentorRepository->isStudentAssignedToMentor(
                $studentCode,
                $mentorEmail
            )
        ) {
            throw new AuthorizationException(
                'Cố vấn học tập không có quyền xem báo cáo của học viên chưa được phân công.'
            );
        }

        if ('' !== $studentCode) {
            $student = $this->repository->findStudentForHistory($studentCode, $mentorEmail);
        }

        if ($classId) {
            $class = '' !== $studentCode
                ? $this->repository->findStudentHistoryClass($studentCode, $classId)
                : $this->repository->findHistoryClass($classId, $mentorEmail);
        }

        $classGroups = $this->repository->getStudentHistoryClassGroups($filters);
        $stats = $this->normalizeStats($this->repository->getStudentHistoryStats($filters));

        return compact('student', 'class', 'classGroups', 'teachers', 'students', 'stats');
    }

    /**
     * Build data for one class learning-history page.
     *
     * @param int $classId
     * @param array $filters
     *
     * @return array
     */
    public function getClassReport(int $classId, array $filters): array
    {
        $mentorEmail = $this->getMentorEmail();
        $studentCode = trim((string)($filters['masv'] ?? ''));

        if (
            '' !== $studentCode
            && $mentorEmail
            && !$this->mentorRepository->isStudentAssignedToMentor($studentCode, $mentorEmail)
        ) {
            throw new AuthorizationException(
                'Cố vấn học tập không có quyền xem báo cáo của học viên chưa được phân công.'
            );
        }

        $class = $this->repository->findHistoryClass($classId, $mentorEmail);

        if (!$class) {
            abort(404);
        }

        $filters['lhp_id'] = $classId;
        $rows = $this->repository->getStudentHistoryRowsForClass($filters);
        $stats = $this->normalizeStats($this->repository->getStudentHistoryStats($filters));
        $lessonTypes = $this->repository->getStudentHistoryLessonTypes($classId);
        $students = $this->repository->searchStudentsForHistory(null, $mentorEmail);
        $student = '' !== $studentCode
            ? $this->repository->findStudentForHistory($studentCode, $mentorEmail)
            : null;

        return compact('class', 'rows', 'stats', 'lessonTypes', 'students', 'student', 'filters');
    }

    /**
     * Search students for the asynchronous select input.
     *
     * @param string|null $search
     *
     * @return Collection
     */
    public function searchStudents(?string $search): Collection
    {
        return $this->repository->searchStudentsForHistory($search, $this->getMentorEmail());
    }

    /**
     * Get class options belonging to a selected student.
     *
     * @param string|null $studentCode
     *
     * @return Collection
     *
     * @throws AuthorizationException
     */
    public function getStudentClasses(?string $studentCode): Collection
    {
        $mentorEmail = $this->getMentorEmail();

        if ($studentCode && $mentorEmail && !$this->mentorRepository->isStudentAssignedToMentor($studentCode, $mentorEmail)) {
            throw new AuthorizationException('Cố vấn học tập không có quyền xem lớp của học viên chưa được phân công.');
        }

        return $this->repository->getStudentClassesForHistory($studentCode, $mentorEmail);
    }

    /**
     * Get available content types for a selected class.
     *
     * @param int|null $classId
     *
     * @return Collection
     */
    public function getLessonTypes(?int $classId): Collection
    {
        return $this->repository->getStudentHistoryLessonTypes($classId);
    }

    /**
     * Build the student learning-history Excel export.
     *
     * @param array $filters
     *
     * @return StudentHistoryExport
     */
    public function buildExcelExport(array $filters): StudentHistoryExport
    {
        return new StudentHistoryExport(
            $this->repository->getStudentHistoryRowsCursor($filters)
        );
    }

    /**
     * Resolve the authenticated mentor scope.
     *
     * @return string|null
     */
    private function getMentorEmail(): ?string
    {
        if (CenterUserRoleConstants::ROLE_COVAN !== session('center_user_role')) {
            return null;
        }

        return (string)session('email', '');
    }

    /**
     * Create an empty paginator for the initial report state.
     *
     * @return LengthAwarePaginator
     */
    private function emptyPaginator(): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            collect(),
            0,
            BaoCaoConstants::STUDENT_HISTORY_PER_PAGE,
            1,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * Create default statistics for the initial report state.
     *
     * @return array
     */
    private function emptyStats(): array
    {
        return [
            'total' => 0,
            'completed' => 0,
            'avg_progress' => 0,
            'participation_sessions' => 0,
            'participation_hours' => 0,
        ];
    }

    /**
     * Normalize aggregate values for the report view.
     *
     * @param object $stats
     *
     * @return array
     */
    private function normalizeStats(object $stats): array
    {
        return [
            'total' => (int)($stats->total ?? 0),
            'completed' => (int)($stats->completed ?? 0),
            'avg_progress' => (int)($stats->avg_progress ?? 0),
            'participation_sessions' => (int)($stats->participation_sessions ?? 0),
            'participation_hours' => round((float)($stats->participation_hours ?? 0), 2),
        ];
    }

}
