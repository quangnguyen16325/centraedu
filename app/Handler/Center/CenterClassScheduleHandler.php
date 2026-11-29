<?php

namespace App\Handler\Center;

use App\Services\Center\CenterClassScheduleService;
use App\Validators\Request\CenterClassSessionValidator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterClassScheduleHandler
{
    public function __construct(
        private readonly CenterClassSessionValidator $validator,
        private readonly CenterClassScheduleService $scheduleService
    ) {
    }

    /**
     * Create a manual class session from request data.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function create(Request $request, int $classId): int
    {
        return $this->scheduleService->create(
            $classId,
            $this->validator->validate($request),
            session('emailtrungtam') ?: session('email') ?: 'system'
        );
    }

    /**
     * Update a class session from request data.
     *
     * @param Request $request
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function update(
        Request $request,
        int $classId,
        string $learningMode,
        int $sessionId
    ): void {
        $this->scheduleService->update(
            $classId,
            $learningMode,
            $sessionId,
            $this->validator->validate($request)
        );
    }

    /**
     * Cancel a class session or delete a manual session.
     *
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     * @param bool $forceDelete
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function cancel(
        int $classId,
        string $learningMode,
        int $sessionId,
        bool $forceDelete = false
    ): void {
        $this->scheduleService->cancel($classId, $learningMode, $sessionId, $forceDelete);
    }

    /**
     * Check teacher schedule conflict for a session slot.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return array
     */
    public function checkTeacherConflict(Request $request, int $classId): array
    {
        return $this->scheduleService->checkTeacherConflict($request->all(), $classId);
    }
}
