<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\Center\Quiz\SvVodQuizHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SvVodQuizController extends AbstractSVController
{
    public function __construct(
        private readonly SvVodQuizHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Show inline quiz for a VOD lesson.
     *
     * @param int $quizId
     *
     * @return View|RedirectResponse
     */
    public function show(int $quizId): View|RedirectResponse
    {
        $masv = (string)session('masv', '');
        $hvBase = (string)session('hvBase', '/hoc-vien');
        $result = $this->handler->prepareQuizSession($quizId, $masv, $hvBase, request()->boolean('inline'));

        if ('unavailable' === $result['status']) {
            return back()->with('error', $result['error']);
        }

        if ('redirect_result' === $result['status']) {
            return redirect($result['redirect'])->with('error', $result['error']);
        }

        return view('trungtam.hocvien.vod_quiz_take', $result['data']);
    }

    /**
     * Submit a VOD quiz attempt and return grade result.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse|RedirectResponse
     */
    public function submit(Request $request, int $attemptId): JsonResponse|RedirectResponse
    {
        $masv = (string)session('masv', '');
        $hvBase = (string)session('hvBase', '/hoc-vien');
        $payload = $this->handler->submitAttempt(
            $attemptId,
            $masv,
            (array)$request->input('answers', []),
            $hvBase
        );

        if (!$payload['ok']) {
            return $request->expectsJson()
                ? response()->json($payload, 422)
                : back()->with('error', $payload['error'] . '.');
        }

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return redirect($payload['redirect']);
    }

    /**
     * Show quiz result with per-question breakdown.
     *
     * @param int $attemptId
     *
     * @return View
     */
    public function result(int $attemptId): View
    {
        $masv = (string)session('masv', '');
        $hvBase = (string)session('hvBase', '/hoc-vien');
        $data = $this->handler->getResultViewData($attemptId, $masv, $hvBase);

        if (null === $data) {
            abort(404);
        }

        return view('trungtam.hocvien.vod_quiz_result', $data);
    }

    /**
     * Return JSON of published quizzes attached to a specific lesson.
     *
     * @param int $baigiangId
     *
     * @return JsonResponse
     */
    public function forLesson(int $baigiangId): JsonResponse
    {
        $masv = (string)session('masv', '');
        $hvBase = (string)session('hvBase', '/hoc-vien');

        return response()->json([
            'ok' => true,
            'quizzes' => $this->handler->getQuizzesForLesson($baigiangId, $masv),
            'hvBase' => $hvBase,
        ]);
    }
}
