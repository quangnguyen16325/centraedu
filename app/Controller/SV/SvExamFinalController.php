<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvExamFinalHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SvExamFinalController extends AbstractSVController
{
    public function __construct(
        private readonly SvExamFinalHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List available final exam sessions for the current student.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getAvailableSessionsData((string)$masv);

        return view('sv.examfinal.index', $data);
    }

    /**
     * Start or resume a final exam attempt for a session.
     *
     * @param int $sessionId
     *
     * @return View|RedirectResponse
     */
    public function take(int $sessionId): View|RedirectResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return redirect()->to('/gv');
        }

        $result = $this->handler->startOrResumeAttempt($sessionId, (string)$masv, request()->ip());

        if ('not_found' === $result['status']) {
            abort(404);
        }

        if ('error' === $result['status']) {
            return redirect()->route('sv.examfinal.index')
                ->with('flash_message', $result['message'])
                ->with('flash_level', 'danger');
        }

        return view('sv.examfinal.take', $result['data']);
    }

    /**
     * Auto-save a single answer on an active final exam attempt.
     *
     * @param int $attemptId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function saveAnswer(int $attemptId, Request $request): JsonResponse
    {
        $masv = session()->get('masv');
        $result = $this->handler->saveAttemptAnswer(
            $attemptId,
            $masv ? (string)$masv : null,
            $request->input('question_id'),
            $request->input('answer')
        );

        if (!$result) {
            return response()->json(['error' => 'Attempt not found or already submitted'], 404);
        }

        return response()->json($result);
    }

    /**
     * Submit and auto-grade a final exam attempt.
     *
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function submit(int $attemptId): RedirectResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return redirect()->to('/gv');
        }

        $status = $this->handler->submitAttempt(
            $attemptId,
            (string)$masv,
            (int)request()->input('tab_switches', 0)
        );

        if ('not_found' === $status) {
            return redirect()->route('sv.examfinal.index')
                ->with('flash_message', 'Bài thi không tồn tại.')
                ->with('flash_level', 'danger');
        }

        return redirect()->route('sv.examfinal.result', $attemptId);
    }

    /**
     * View student final exam attempt results.
     *
     * @param int $attemptId
     *
     * @return View|RedirectResponse
     */
    public function result(int $attemptId): View|RedirectResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getAttemptResultData($attemptId, (string)$masv);

        if (!$data) {
            abort(404);
        }

        return view('sv.examfinal.result', $data);
    }
}
