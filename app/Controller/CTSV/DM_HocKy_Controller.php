<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\DMHocKyHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DM_HocKy_Controller extends AbstractCTSVController
{
    public function __construct(
        private readonly DMHocKyHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Return all evaluation periods as JSON.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getData(Request $request): JsonResponse
    {
        return response()->json($this->handler->getAllDotDanhGia(), 200);
    }

    /**
     * Toggle lock status for one evaluation period.
     *
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function updateKhoa(mixed $id): JsonResponse
    {
        $this->handler->toggleKhoa($id);

        return response()->json(['message' => 'Thành công'], 200);
    }

    /**
     * Return academic semester list.
     *
     * @return mixed
     */
    public function getHocKy(): mixed
    {
        return $this->handler->getHocKyList();
    }

    /**
     * Display semester management index view.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.index');
    }

    /**
     * Store a new evaluation period.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'HocKy_Id' => 'required|exists:table_namhoc_hocky,namhoc_key|unique:table_drl_dm_dotdanhgia,HocKy_Id,NULL,id,deleted_at,NULL',
            'MauTieuChi_Id' => 'exists:table_drl_dm_mautieuchi,id,PhatHanh,1,deleted_at,NULL',
        ]);

        $dotDanhGia = $this->handler->createDotDanhGia([
            'HocKy_Id' => $request->HocKy_Id,
            'MauTieuChi_Id' => $request->MauTieuChi_Id,
        ]);

        return response()->json($dotDanhGia, 201);
    }

    /**
     * Trigger semester synchronization.
     *
     * @return JsonResponse
     */
    public function syncHocKy(): JsonResponse
    {
        $this->handler->syncHocKy();

        return response()->json(['message' => 'Đồng bộ thành công'], 200);
    }

    /**
     * Update criteria template on an evaluation period.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return mixed
     */
    public function update(Request $request, mixed $id): mixed
    {
        return $this->handler->updateDotDanhGia($id, $request->mauTieuChi_Id);
    }

    /**
     * Set active evaluation period.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function updateHienHanh(mixed $id): mixed
    {
        return $this->handler->updateHienHanh($id);
    }
}
