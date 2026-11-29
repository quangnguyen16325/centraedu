<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvBaiGiangHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SvBaiGiangController extends AbstractSVController
{
    public function __construct(
        private readonly SvBaiGiangHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List lessons for a class section.
     *
     * @param mixed $lhp_id
     *
     * @return View|RedirectResponse
     */
    public function index($lhp_id): View|RedirectResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return redirect()->to('/sv');
        }

        $data = $this->handler->getClassLessonsData($lhp_id, (string)$masv);

        if (!$data) {
            abort(404);
        }

        return view('sv.baigiang.index', $data);
    }

    /**
     * Show lesson detail and attachments.
     *
     * @param mixed $lhp_id
     * @param mixed $id
     *
     * @return View|RedirectResponse
     */
    public function detail($lhp_id, $id): View|RedirectResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return redirect()->to('/sv');
        }

        $data = $this->handler->getLessonDetailData($lhp_id, $id, (string)$masv);

        if (!$data) {
            abort(404);
        }

        return view('sv.baigiang.detail', $data);
    }

    /**
     * Toggle lesson completion status for the current student.
     *
     * @param Request $req
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function markComplete(Request $req, $id): JsonResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $status = $this->handler->toggleLessonCompletion((string)$masv, $id);

        return response()->json(['success' => true, 'status' => $status]);
    }
}
