<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienKhaoSatHandler;
use App\Traits\CenterStudentGuardTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HocVienKhaoSatController extends Controller
{
    use CenterStudentGuardTrait;

    public function __construct(
        private readonly HocVienKhaoSatHandler $handler
    ) {
    }

    /**
     * @return RedirectResponse|View
     */
    public function index(): RedirectResponse|View
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $surveys = $this->handler->getOpenSurveysForStudent($this->masv);

        return view('trungtam.hocvien.khao_sat', [
            'surveys' => $surveys,
            'hvBase' => $this->hvBase,
        ]);
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse|View
     */
    public function detail(int $id): RedirectResponse|View
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $survey = $this->handler->getSurveyForTaking($id, $this->masv);

        if (!$survey) {
            return redirect($this->hvBase . '/khao-sat')->with('error', 'Khảo sát không khả dụng hoặc không dành cho bạn.');
        }

        $questions = $this->handler->getSurveyQuestions($id);

        return view('trungtam.hocvien.khao_sat_detail', [
            'survey' => $survey,
            'questions' => $questions,
            'hvBase' => $this->hvBase,
        ]);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function submit(Request $request, int $id): RedirectResponse
    {
        if ($redirect = $this->guard()) {
            return $redirect;
        }

        $survey = $this->handler->getSurveyForTaking($id, $this->masv);

        if (!$survey) {
            return redirect($this->hvBase . '/khao-sat')->with('error', 'Khảo sát không khả dụng hoặc không dành cho bạn.');
        }

        $submitted = $this->handler->submitSurveyResponse($id, $this->masv, $request->input('answers', []));

        if (!$submitted) {
            return redirect($this->hvBase . '/khao-sat')->with('error', 'Bạn đã phản hồi khảo sát này rồi.');
        }

        return redirect($this->hvBase . '/khao-sat')->with('success', 'Cảm ơn bạn đã hoàn thành khảo sát!');
    }
}
