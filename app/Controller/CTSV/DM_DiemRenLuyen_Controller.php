<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\DiemRenLuyenHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DM_DiemRenLuyen_Controller extends AbstractCTSVController
{
    public function __construct(
        private readonly DiemRenLuyenHandler $handler
    ) {
        parent::__construct();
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
        $lop = $request->get('lop');

        if (empty($lop) && '0' !== $lop && 0 !== $lop) {
            return [];
        }

        return response()->json($this->handler->getDanhSachDiemRenLuyenLop($lop), 200);
    }

    /**
     * Get student conduct evaluation details.
     *
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function getDanhGiaSV(mixed $id): JsonResponse
    {
        return response()->json($this->handler->getDanhGiaSinhVien($id), 200);
    }

    /**
     * Display conduct score management index view.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.index');
    }
}
