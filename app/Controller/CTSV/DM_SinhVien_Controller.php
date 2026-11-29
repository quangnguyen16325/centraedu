<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\DMSinhVienHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class DM_SinhVien_Controller extends AbstractCTSVController
{
    public function __construct(
        private readonly DMSinhVienHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display student management index view.
     *
     * @return View
     */
    public function index(): View
    {
        return view('admin.index');
    }

    /**
     * Display one student record as JSON.
     *
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function show(mixed $id): JsonResponse
    {
        return response()->json($this->handler->getStudentById($id), 200);
    }
}
