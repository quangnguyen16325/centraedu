<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\HocVienExamApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HocVienExamController extends ApiController
{
    public function __construct(
        private readonly HocVienExamApiHandler $handler
    ) {
    }

    /**
     * Return an exam contract.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $examId): JsonResponse
    {
        return $this->handler->exam($request, $examId);
    }

    /**
     * Start or resume an exam attempt.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return JsonResponse
     */
    public function start(Request $request, int $examId): JsonResponse
    {
        return $this->handler->startAttemptForMobile($request, $examId);
    }

    /**
     * Return an owned exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function attempt(Request $request, int $attemptId): JsonResponse
    {
        return $this->handler->attempt($request, $attemptId);
    }

    /**
     * Save answers for an active attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function saveAnswers(Request $request, int $attemptId): JsonResponse
    {
        return $this->handler->saveAnswers($request, $attemptId);
    }

    /**
     * Submit an exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function submit(Request $request, int $attemptId): JsonResponse
    {
        return $this->handler->submitForMobile($request, $attemptId);
    }

    /**
     * Return an owned exam result.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function result(Request $request, int $attemptId): JsonResponse
    {
        return $this->handler->result($request, $attemptId);
    }
}
