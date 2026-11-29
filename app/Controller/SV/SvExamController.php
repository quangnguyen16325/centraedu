<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvExamHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SvExamController extends AbstractSVController
{
    public function __construct(
        private readonly SvExamHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List published exams for the current student's classes.
     *
     * @return View
     */
    public function index(): View
    {
        $masv = session()->get('masv');
        $data = $this->handler->getStudentExamsData($masv ? (string)$masv : null);

        return view('sv.exam.index', $data);
    }

    /**
     * Show exam via session with enrollment, time-gating, and attempt checks.
     *
     * @param int $sessionId
     *
     * @return View|RedirectResponse
     */
    public function showSession(int $sessionId): View|RedirectResponse
    {
        $masv = session()->get('masv');
        $result = $this->handler->startOrResumeSession($sessionId, $masv ? (string)$masv : null);

        if (!empty($result['error'])) {
            return redirect()->route('sv.exam.index')->withErrors(['error' => $result['error']]);
        }

        return view('sv.exam.take', $result['data']);
    }

    /**
     * Show exam to take directly by exam ID.
     *
     * @param int $examId
     *
     * @return View|RedirectResponse
     */
    public function show(int $examId): View|RedirectResponse
    {
        $masv = session()->get('masv');
        $result = $this->handler->startOrResumeExam($examId, $masv ? (string)$masv : null);

        if (!empty($result['error'])) {
            return redirect()->route('sv.exam.index')->withErrors(['error' => $result['error']]);
        }

        return view('sv.exam.take', $result['data']);
    }

    /**
     * Auto-save an individual answer or submit and grade the exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse|RedirectResponse
     */
    public function submit(Request $request, int $attemptId): JsonResponse|RedirectResponse
    {
        $masv = session()->get('masv');
        $status = $this->handler->saveOrSubmitAttempt(
            $attemptId,
            $masv ? (string)$masv : null,
            (bool)$request->input('_save_only'),
            $request->input('question_id'),
            $request->input('answer')
        );

        if ('not_found' === $status) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Lượt thi không hợp lệ.']);
            }

            return redirect()->route('sv.exam.index')->withErrors(['error' => 'Lượt thi không hợp lệ.']);
        }

        if ('saved' === $status) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('sv.exam.result', $attemptId);
    }

    /**
     * View graded exam attempt results.
     *
     * @param int $attemptId
     *
     * @return View|RedirectResponse
     */
    public function result(int $attemptId): View|RedirectResponse
    {
        $masv = session()->get('masv');
        $data = $this->handler->getAttemptResultData($attemptId, $masv ? (string)$masv : null);

        if (!$data) {
            return redirect()->route('sv.exam.index')->withErrors(['error' => 'Không tìm thấy kết quả.']);
        }

        return view('sv.exam.result', $data);
    }
}
