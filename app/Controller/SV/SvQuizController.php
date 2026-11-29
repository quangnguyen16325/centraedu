<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvQuizHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SvQuizController extends AbstractSVController
{
    public function __construct(
        private readonly SvQuizHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Show quiz taking page to start or resume an attempt.
     *
     * @param int $quizId
     *
     * @return View|RedirectResponse
     */
    public function show(int $quizId): View|RedirectResponse
    {
        $masv = session()->get('masv');
        $result = $this->handler->startOrResumeQuiz($quizId, $masv ? (string)$masv : null);

        if (!empty($result['error'])) {
            return back()->withErrors(['error' => $result['error']]);
        }

        return view('sv.quiz.take', $result['data']);
    }

    /**
     * Submit a student quiz attempt.
     *
     * @param Request $req
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function submit(Request $req, int $attemptId): RedirectResponse
    {
        $masv = session()->get('masv');
        $submitted = $this->handler->submitQuizAttempt(
            $attemptId,
            $masv ? (string)$masv : null,
            (array)$req->input('answers', [])
        );

        if (!$submitted) {
            return redirect()->route('sv.exam.index')->withErrors(['error' => 'Lượt làm không hợp lệ']);
        }

        return redirect()->route('sv.quiz.result', $attemptId);
    }

    /**
     * View graded quiz attempt results.
     *
     * @param int $attemptId
     *
     * @return View
     */
    public function result(int $attemptId): View
    {
        $masv = session()->get('masv');
        $data = $this->handler->getAttemptResult($attemptId, $masv ? (string)$masv : null);

        if (!$data) {
            abort(404);
        }

        return view('sv.quiz.result', $data);
    }
}
