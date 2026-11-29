<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\StudentRequestApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentRequestController extends ApiController
{
    public function __construct(
        private readonly StudentRequestApiHandler $handler
    ) {
    }

    /**
     * Get leave request form options.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function leaveOptions(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->getLeaveOptions($request));
    }

    /**
     * Get student leave requests.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function leaveRequests(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->getLeaveRequests($request));
    }

    /**
     * Get sessions available for a leave request.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function leaveSessions(Request $request, int $classId): JsonResponse
    {
        return $this->handlerResult($this->handler->getLeaveSessions($request, $classId));
    }

    /**
     * Store a student leave request.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function storeLeaveRequest(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->storeLeaveRequest($request));
    }

    /**
     * Cancel a pending student leave request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function cancelLeaveRequest(Request $request, int $id): JsonResponse
    {
        return $this->handlerResult($this->handler->cancelLeaveRequest($request, $id));
    }

    /**
     * Get support request form options.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function supportOptions(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->getSupportOptions($request));
    }

    /**
     * Get student support requests.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function supportRequests(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->getSupportRequests($request));
    }

    /**
     * Get a student support request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function supportRequest(Request $request, int $id): JsonResponse
    {
        return $this->handlerResult($this->handler->getSupportRequest($request, $id));
    }

    /**
     * Store a student support request.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function storeSupportRequest(Request $request): JsonResponse
    {
        return $this->handlerResult($this->handler->storeSupportRequest($request));
    }
}
