<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\ExamCourseHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExamCourseController extends AbstractAdminController
{
    public function __construct(
        private readonly ExamCourseHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List courses with syllabus content counts and exam counts.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getIndexData(
            (string)$request->input('search', ''),
            $request->input('khung_id', '')
        );

        return view('admincp.examcourse.index', $data);
    }

    /**
     * Show per-lesson syllabus exams and attempt statistics for a course.
     *
     * @param int $hocphanId
     *
     * @return View|RedirectResponse
     */
    public function detail(int $hocphanId): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getDetailData($hocphanId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examcourse.detail', $data);
    }
}
