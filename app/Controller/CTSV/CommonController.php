<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\CTSVCommonHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommonController extends AbstractCTSVController
{
    public function __construct(
        private readonly CTSVCommonHandler $commonHandler
    ) {
        parent::__construct();
    }

    /**
     * Return conduct score statistics by class.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function thongKeTheoLop(Request $request): JsonResponse
    {
        $lop = $request->lop ? $request->lop : -1;
        $gvDuyet = $request->duyet ? true : false;
        $result = $this->commonHandler->getThongKeTheoLop($lop, $request->dotdanhgia, $gvDuyet);

        return response()->json($result, 200);
    }

    /**
     * Export class conduct report payload.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function baoCaoExcelTheoLop(Request $request): mixed
    {
        $lopHocId = $request->lop ? $request->lop : -1;
        $gvDuyet = $request->duyet ? true : false;

        return $this->commonHandler->getBaoCaoExcelTheoLop($lopHocId, $request->dotdanhgia, $gvDuyet);
    }

    /**
     * Return all roles as JSON.
     *
     * @return JsonResponse
     */
    public function roles(): JsonResponse
    {
        return response()->json($this->commonHandler->getAllRoles(), 200);
    }
}
