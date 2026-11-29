<?php

namespace App\Controller\Admin\Exam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Exam\ExamPostponementHandler;
use App\DTO\Admin\Exam\CheckExamPostponementDTO;
use App\DTO\Admin\Exam\SaveExamPostponementDTO;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class ExamPostponementController extends AbstractAdminController
{
    private $handler;

    public function __construct(ExamPostponementHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Display form to check student exam postponement
     */
    public function checkForm(): View|RedirectResponse
    {
        // Authorization check
        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
                // Exam office can access
            } elseif (null != session()->get('emailphutrach')) {
                // Department head can access
            } else {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getCheckFormData();

        return view('admincp.hoanthi.checksv', $data);
    }

    /**
     * Process check student exam postponement
     */
    public function checkStudent(Request $request): View|RedirectResponse
    {
        // Authorization check
        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
                // Exam office can access
            } elseif (null != session()->get('emailphutrach')) {
                // Department head can access
            } else {
                return redirect()->to('/admincp');
            }
        }

        $dto = new CheckExamPostponementDTO(
            maSV: $request->maSV,
            namhoc: $request->namhoc,
            hocky: $request->hocky
        );

        $data = $this->handler->checkStudentPostponement($dto);

        return view('admincp.hoanthi.list_lhp', $data);
    }

    /**
     * Save exam postponement (AJAX)
     */
    public function save(Request $request): JsonResponse
    {
        $dto = new SaveExamPostponementDTO(
            masv: $request->input('masv'),
            lop: $request->input('lop'),
            thongtin: $request->input('thongtin'),
            type: $request->input('type')
        );

        $result = $this->handler->savePostponement($dto);

        return response()->json(['success' => $result ? 1 : 0]);
    }
}
