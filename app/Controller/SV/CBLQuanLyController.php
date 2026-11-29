<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\CBLQuanLyHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class CBLQuanLyController extends AbstractSVController
{
    public function __construct(
        private readonly CBLQuanLyHandler $cblQuanLyHandler
    ) {
        parent::__construct();
    }

    /**
     * Build class Excel conduct report payload.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function baoCaoExcelTheoLop(Request $request): JsonResponse
    {
        $lopHocId = $request->lop ? $request->lop : -1;
        $payload = $this->cblQuanLyHandler->getBaoCaoExcelTheoLopData($lopHocId, $request->dotdanhgia);

        return response()->json($payload, 200);
    }

    /**
     * Return class conduct statistics.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function thongKeTheoLop(Request $request): JsonResponse
    {
        $lop = $request->lop ? $request->lop : -1;
        $gvDuyet = $request->duyet ? true : false;
        $result = $this->cblQuanLyHandler->getThongKeTheoLop($lop, $request->dotdanhgia, $gvDuyet);

        return response()->json($result, 200);
    }

    /**
     * Return class evaluation list for authenticated class monitor.
     *
     * @return JsonResponse|RedirectResponse
     */
    public function getDSDanhGia(): JsonResponse|RedirectResponse
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $payload = $this->cblQuanLyHandler->getDSDanhGiaByStudentEmail(session()->get('email'));

        return response()->json($payload, 200);
    }

    /**
     * Return active evaluation details for one student.
     *
     * @param mixed $id
     *
     * @return JsonResponse|RedirectResponse
     */
    public function sinhVienGetDotDanhGiaHienTai(mixed $id): JsonResponse|RedirectResponse
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $payload = $this->cblQuanLyHandler->getSinhVienDotDanhGiaHienTai($id);

        return response()->json($payload, 200);
    }

    /**
     * Store class monitor evaluation for one student.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return array|JsonResponse|RedirectResponse
     */
    public function sinhVienDanhGiaDotDanhGiaHienTai(Request $request, mixed $id): array|JsonResponse|RedirectResponse
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $outcome = $this->cblQuanLyHandler->submitCanBoLopDanhGia($request->all(), session()->get('email'), $id);

        if (!$outcome['valid']) {
            return response()->json($outcome['errors'], 422);
        }

        return $outcome['result'];
    }

    /**
     * Display class monitor conduct evaluation index page.
     *
     * @return View|RedirectResponse|Response
     */
    public function index(): View|RedirectResponse|Response
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null != $email) {
            $ttSv = $this->cblQuanLyHandler->getSinhVienByEmailForIndex($email);

            if (null == $ttSv) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $loptruong = $this->cblQuanLyHandler->checkIsLopTruong($ttSv->id);
            $bithu = $this->cblQuanLyHandler->checkIsBiThu($ttSv->id);

            if (empty($loptruong) && empty($bithu)) {
                exit('Khu vực của ban cán sự lớp, vui lòng quay lại');
            }

            return view('sv.index', ['ttSv' => $ttSv]);
        }

        return response()->view('sv.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(): Response
    {
        return response()->noContent();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function store(Request $request): Response
    {
        return response()->noContent();
    }

    /**
     * Display the specified resource.
     *
     * @param mixed $id
     *
     * @return View|RedirectResponse|Response
     */
    public function show(mixed $id): View|RedirectResponse|Response
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null != $email) {
            $ttSv = $this->cblQuanLyHandler->getSinhVienByEmailForIndex($email);

            if (null == $ttSv) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }

            $loptruong = $this->cblQuanLyHandler->checkIsLopTruong($ttSv->id);
            $bithu = $this->cblQuanLyHandler->checkIsBiThu($ttSv->id);

            if (!empty($loptruong) && !empty($bithu)) {
                exit('Khu vực của ban cán sự lớp, vui lòng quay lại');
            }

            return view('sv.index', ['ttSv' => $ttSv]);
        }

        return response()->view('sv.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param mixed $id
     *
     * @return Response
     */
    public function edit(mixed $id): Response
    {
        return response()->noContent();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return Response
     */
    public function update(Request $request, mixed $id): Response
    {
        return response()->noContent();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param mixed $id
     *
     * @return Response
     */
    public function destroy(mixed $id): Response
    {
        return response()->noContent();
    }
}
