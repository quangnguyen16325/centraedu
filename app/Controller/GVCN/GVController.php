<?php

namespace App\Controller\GVCN;

use App\Controller\Base\AbstractGVCNController;
use App\Entity\User;
use App\Handler\GVCN\GVHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GVController extends AbstractGVCNController
{
    public function __construct(
        private readonly GVHandler $gvHandler
    ) {
        parent::__construct();
    }

    /**
     * Get homeroom classes for authenticated teacher.
     *
     * @return JsonResponse|RedirectResponse|null
     */
    public function getLop(): JsonResponse|RedirectResponse|null
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $lopHoc = $this->gvHandler->getLopHocByTeacherEmail($email);

            return response()->json($lopHoc, 200);
        }

        return null;
    }

    /**
     * Get conduct score list for one class.
     *
     * @param Request $request
     *
     * @return array|JsonResponse
     */
    public function danhSachDiemRenLuyenLop(Request $request): array|JsonResponse
    {
        $idLop = $request->get('lop');

        if (null === $idLop || '' === $idLop) {
            return [];
        }

        return response()->json($this->gvHandler->getDanhSachDiemRenLuyenLop($idLop), 200);
    }

    /**
     * Render all homeroom classes conduct score view.
     *
     * @param Request $request
     *
     * @return View
     */
    public function danhSachDiemRenLuyenTatCa(Request $request): View
    {
        $lopsh = $this->gvHandler->getAllLopSinhHoat();

        return view('gv.renluyen.lopchunhiem', compact('lopsh'));
    }

    /**
     * Get active evaluation details for one student.
     *
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function GVGetDotDanhGiaHienTai(mixed $id): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $payload = $this->gvHandler->getDotDanhGiaHienTaiForStudent($id, $user->chucVu->LopHoc_Id);

        return response()->json($payload, 200);
    }

    /**
     * Save teacher comment on a student evaluation.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return mixed
     */
    public function nhanXetSV(Request $request, mixed $id): mixed
    {
        $this->validate($request, [
            'nhanXet' => 'required',
        ], [
            'nhanXet.required' => 'Nhập nhận xét',
        ]);

        return $this->gvHandler->saveTeacherNhanXet($id, (string)$request->nhanXet);
    }

    /**
     * Toggle teacher approval on a student evaluation.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function duyetSV(mixed $id): mixed
    {
        return $this->gvHandler->toggleTeacherDuyet($id);
    }

    /**
     * Get aggregated conduct scores across faculties.
     *
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function getDiemAllKhoa(Request $req): JsonResponse
    {
        $email = session()->get('email');

        if (empty($email)) {
            abort(403);
        }

        return response()->json(
            $this->gvHandler->getDiemAllKhoaData((string)$email, $req->khoa, $req->dotdanhgia),
            200
        );
    }

    /**
     * Get all evaluation periods.
     *
     * @return JsonResponse
     */
    public function getAllDotDanhGia(): JsonResponse
    {
        return response()->json($this->gvHandler->getAllDotDanhGia(), 200);
    }

    /**
     * Get all faculties.
     *
     * @return JsonResponse
     */
    public function getAllKhoa(): JsonResponse
    {
        return response()->json($this->gvHandler->getAllKhoaBasic(), 200);
    }

    /**
     * Display teacher conduct evaluation index page.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->gvHandler->getGiangVienByEmail(session()->get('email'));

        return view('gv.index', compact('ttGv'));
    }

    /**
     * Display teacher conduct evaluation page for one item.
     *
     * @param mixed $id
     *
     * @return View|RedirectResponse
     */
    public function show(mixed $id): View|RedirectResponse
    {
        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->gvHandler->getGiangVienByEmail(session()->get('email'));

        return view('gv.index', compact('ttGv'));
    }
}
