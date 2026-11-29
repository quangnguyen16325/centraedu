<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\TeacherSessionEvaluationHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TeacherSessionEvaluationController extends Controller
{
    public function __construct(private readonly TeacherSessionEvaluationHandler $handler)
    {
    }

    /**
     * Display teacher evaluations for an assigned class.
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
     * Save teacher session feedback.
     *
     * @param Request $request
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function submit(Request $request, int $classId, int $sessionId, string $mode): RedirectResponse
    {
        return $this->handler->submit($request, $classId, $sessionId, $mode);
    }
}
