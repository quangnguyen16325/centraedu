<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\DanhGiaHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DanhGiaController extends AbstractSVController
{
    public function __construct(
        private readonly DanhGiaHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display student conduct self-evaluation page.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse|null
     */
    public function index(Request $request): View|RedirectResponse|null
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null != $email) {
            $ttSv = $this->handler->getStudentByEmail((string)$email);

            if (null == $ttSv) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $loptruong = $this->handler->checkIsLopTruong((int)$ttSv->id);

            if (!empty($loptruong)) {
                session()->put('loptruong', true);
            }

            return view('sv.index', compact('ttSv'));
        }

        return null;
    }

    /**
     * Submit student conduct self-evaluation.
     *
     * @param Request $request
     *
     * @return array|JsonResponse|RedirectResponse|null
     */
    public function store(Request $request): array|JsonResponse|RedirectResponse|null
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null != $email) {
            $ttSv = $this->handler->getStudentByEmail((string)$email);

            if (null == $ttSv) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $outcome = $this->handler->submitStudentEvaluation((string)$email, $request->all());

            if (200 !== $outcome['status']) {
                return response()->json($outcome['body'], $outcome['status']);
            }

            return $outcome['result'];
        }

        return null;
    }

    /**
     * Get active evaluation period details for authenticated student.
     *
     * @return JsonResponse|RedirectResponse|null
     */
    public function sinhVienGetDotDanhGiaHienTai(): JsonResponse|RedirectResponse|null
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $payload = $this->handler->getDotDanhGiaHienTaiForStudentEmail((string)$email);

            return response()->json($payload, 200);
        }

        return null;
    }
}
