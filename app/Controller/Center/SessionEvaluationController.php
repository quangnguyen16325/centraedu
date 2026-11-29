<?php

namespace App\Controller\Center;

use App\Handler\Center\SessionEvaluationHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SessionEvaluationController
{
    public function __construct(private readonly SessionEvaluationHandler $handler)
    {
    }

    /**
     * Display student evaluations for a class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return View
     */
    public function show(Request $request, int $classId): View
    {
        return $this->handler->show($request, $classId);
    }

    /**
     * Save student session feedback.
     *
     * @param Request $request
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     *
     * @return RedirectResponse
     */
    public function submit(Request $request, int $classId, int $sessionId, string $mode): RedirectResponse
    {
        return $this->handler->submit($request, $classId, $sessionId, $mode);
    }

    /**
     * Apply a moderation action.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function moderate(Request $request): RedirectResponse
    {
        return $this->handler->moderate($request);
    }

    /**
     * Display moderation history.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View
     */
    public function history(Request $request, int $id): View
    {
        return $this->handler->history($request, $id);
    }
}
