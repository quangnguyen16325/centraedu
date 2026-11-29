<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\ProgressHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgressController extends AbstractAdminController
{
    public function __construct(
        private readonly ProgressHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Show progress overview by class section or by student.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $result = $this->handler->getIndexData(
            (string)$request->input('mode', 'lhp'),
            (string)$request->input('search', ''),
            $request->input('namhoc', null)
        );

        if ('not_found' === $result['view']) {
            return back()->withErrors(['search' => 'Không tìm thấy SV: ' . $result['masv']]);
        }

        return view($result['view'], $result['data']);
    }

    /**
     * Show detailed progress for all students in a class section.
     *
     * @param int $lhpId
     *
     * @return View|RedirectResponse
     */
    public function detail(int $lhpId): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getClassDetailData($lhpId);

        if (!$data) {
            return back()->withErrors(['error' => 'Lớp không tồn tại']);
        }

        return view('admincp.progress.detail', $data);
    }

    /**
     * Return merged syllabus lessons and delivered sessions as JSON.
     *
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function sessionsJson(int $lhpId): JsonResponse
    {
        $payload = $this->handler->getSessionsPayload($lhpId);

        if (!$payload) {
            return response()->json(['error' => 'LHP not found'], 404);
        }

        return response()->json($payload);
    }
}
