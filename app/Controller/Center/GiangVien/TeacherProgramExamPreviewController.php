<?php

namespace App\Controller\Center\GiangVien;

use App\Controller\Controller;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TeacherProgramExamPreviewController extends Controller
{
    public function __construct(
        private readonly KiemTraCuoiHocPhanHandler $handler
    ) {
    }

    /**
     * Show the student exam interface for an assigned teacher.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View
     */
    public function show(Request $request, int $id): View
    {
        return view(
            'trungtam.hocvien.thi_take',
            $this->handler->getTeacherProgramPreviewData($id, $request->integer('program_id'))
        );
    }

    /**
     * Show an unsaved teacher trial result.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View
     */
    public function submit(Request $request, int $id): View
    {
        return view(
            'trungtam.hocvien.thi_result',
            $this->handler->getTeacherProgramTrialResultData($request, $id)
        );
    }
}
