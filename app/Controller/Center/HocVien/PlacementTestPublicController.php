<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\PlacementTestPublicHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PlacementTestPublicController extends Controller
{
    public function __construct(
        private readonly PlacementTestPublicHandler $handler
    ) {
    }

    /**
     * Display public landing screen for a placement test.
     *
     * @param Request $request
     * @param string $token
     *
     * @return View
     */
    public function show(Request $request, string $token): View
    {
        return view('trungtam.entrance.public_show', $this->handler->getShowData($token, $request));
    }

    /**
     * Start a placement test attempt from candidate input.
     *
     * @param Request $request
     * @param string $token
     *
     * @return RedirectResponse
     */
    public function start(Request $request, string $token): RedirectResponse
    {
        $result = $this->handler->startAttempt($token, $request);

        if (empty($result['success'])) {
            return back()->withInput()->with('error', $result['error'] ?? 'Không thể bắt đầu bài kiểm tra.');
        }

        return redirect($result['redirect']);
    }

    /**
     * Display placement test examination screen.
     *
     * @param Request $request
     * @param string $token
     * @param int $attemptId
     *
     * @return View|RedirectResponse
     */
    public function take(Request $request, string $token, int $attemptId): View|RedirectResponse
    {
        $data = $this->handler->getTakeData($token, $attemptId, $request);

        if (!empty($data['is_finished']) && !empty($data['redirect'])) {
            return redirect($data['redirect']);
        }

        return view('trungtam.hocvien.thi_take', $data);
    }

    /**
     * Save attempt answers draft.
     *
     * @param Request $request
     * @param string $token
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function draft(Request $request, string $token, int $attemptId): JsonResponse
    {
        $result = $this->handler->saveDraft($token, $attemptId, $request);
        $status = (int)($result['status_code'] ?? ($result['success'] ? 200 : 422));

        return response()->json($result, $status);
    }

    /**
     * Submit placement test attempt.
     *
     * @param Request $request
     * @param string $token
     * @param int $attemptId
     *
     * @return JsonResponse|RedirectResponse
     */
    public function submit(Request $request, string $token, int $attemptId): JsonResponse|RedirectResponse
    {
        $result = $this->handler->submitAttempt($token, $attemptId, $request);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect_url' => $result['redirect'],
            ]);
        }

        return redirect($result['redirect']);
    }

    /**
     * Display result page for a completed placement test.
     *
     * @param Request $request
     * @param string $token
     * @param int $attemptId
     *
     * @return View
     */
    public function result(Request $request, string $token, int $attemptId): View
    {
        return view('trungtam.entrance.public_result', $this->handler->getResultData($token, $attemptId, $request));
    }
}
