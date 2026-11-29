<?php

namespace App\Controller\Center\Admin;

use App\Constants\CenterLearningResultConstants;
use App\Controller\Controller;
use App\Handler\Center\AdminHomeworkResultHandler;
use App\Handler\Center\CenterLearningResultHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CenterLearningResultController extends Controller
{
    public function __construct(
        private readonly CenterLearningResultHandler $handler,
        private readonly AdminHomeworkResultHandler $homeworkResultHandler
    ) {
    }

    /**
     * Display classes of one program line.
     *
     * @param Request $request
     * @param string $line
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request, string $line): View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return view(CenterLearningResultConstants::VIEW_INDEX, $this->handler->getIndexData($request, $line));
    }

    /**
     * Display exam results of one class.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function exams(Request $request, int $id): View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return view(CenterLearningResultConstants::VIEW_EXAMS, $this->handler->getClassExamData($id, $request));
    }

    /**
     * Display homework results of one class.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function homework(Request $request, int $id): View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $scope = $this->handler->getClassScope($id, CenterLearningResultConstants::TAB_HOMEWORK, $request->query('line'));
        $request->merge(['lop_hoc_id' => $id]);

        return view(
            CenterLearningResultConstants::VIEW_HOMEWORK,
            $this->homeworkResultHandler->getIndexData($request) + ['learningScope' => $scope]
        );
    }
}
