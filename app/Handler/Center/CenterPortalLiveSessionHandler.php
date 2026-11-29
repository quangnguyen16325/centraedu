<?php

namespace App\Handler\Center;

use App\Repository\Center\CenterOnlineSessionRepository;
use Throwable;

class CenterPortalLiveSessionHandler
{
    public function __construct(
        private readonly CenterOnlineSessionRepository $repository
    ) {
    }

    /**
     * Get the current session for a teacher portal.
     *
     * @param int|null $teacherId
     *
     * @return object|null
     */
    public function getTeacherSession(?int $teacherId): ?object
    {
        if (!$teacherId) {
            return null;
        }

        try {
            return $this->repository->findCurrentForTeacher($teacherId);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Get the current session for a student portal.
     *
     * @param string|null $studentId
     *
     * @return object|null
     */
    public function getStudentSession(?string $studentId): ?object
    {
        if (!$studentId) {
            return null;
        }

        try {
            return $this->repository->findCurrentForStudent($studentId);
        } catch (Throwable) {
            return null;
        }
    }
}
