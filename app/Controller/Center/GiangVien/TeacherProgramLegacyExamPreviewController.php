<?php

namespace App\Controller\Center\GiangVien;

use App\Controller\Controller;
use App\Handler\Center\Quiz\QuizHandler;
use Illuminate\Contracts\View\View;

class TeacherProgramLegacyExamPreviewController extends Controller
{
    public function __construct(
        private readonly QuizHandler $handler
    ) {
    }

    /**
     * Preview a legacy exam from an assigned teaching program.
     *
     * @param int $id
     *
     * @return View
     */
    public function show(int $id): View
    {
        return view('trungtam.giangvien.chuong_trinh_legacy_preview', $this->handler->getLegacyProgramPreviewData($id));
    }
}
