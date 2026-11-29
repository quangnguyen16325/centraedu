<?php

namespace App\Controller\Center\KhaoSat;

use App\Handler\Center\KhaoSat\KhaoSatHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class KhaoSatController extends Controller
{
    public function __construct(private readonly KhaoSatHandler $handler)
    {
    }

    /**
     * Display survey listing page.
     *
     * @param Request $request
     *
     * @return Factory|View|RedirectResponse
     */
    public function index(Request $request): Factory|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $surveyData = $this->handler->getPaginatedSurveyListFromRequest($request);
        $stats = $this->handler->getSurveySummaryStats();
        $programs = $this->handler->getProgramList();
        $surveyStatusSelectOptions = $this->handler->getStatusSelectOptions();
        $programSelectOptions = $this->handler->getProgramSelectOptions($programs);

        return view('trungtam.survey.index', [
            'surveys' => $surveyData['surveys'],
            'filters' => $surveyData['filters'],
            'perPage' => $surveyData['perPage'],
            'stats' => $stats,
            'surveyStatusSelectOptions' => $surveyStatusSelectOptions,
            'programSelectOptions' => $programSelectOptions,
        ]);
    }

    /**
     * Display details of a single survey.
     *
     * @param int $id
     *
     * @return Factory|View|RedirectResponse
     */
    public function show(int $id): Factory|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $survey = $this->handler->getSurveyWithDetails($id);

        if (!$survey) {
            return redirect('/admincp/center/khao-sat')
                ->with('flash_message', 'Không tìm thấy khảo sát');
        }

        $questions = $this->handler->getSurveyQuestions($id);
        $responses = $this->handler->getSurveyResponseStats($id, $questions);
        $programs = $this->handler->getProgramList();

        return view('trungtam.survey.show', compact('survey', 'questions', 'responses', 'programs'));
    }

    /**
     * Display survey creation form.
     *
     * @return Factory|View|RedirectResponse
     */
    public function create(): Factory|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $programs = $this->handler->getProgramList();
        $programSelectOptions = $this->handler->getProgramSelectOptions($programs);
        $surveyStatusSelectOptions = $this->handler->getStatusSelectOptions();
        $formStyleSelectOptions = $this->handler->getFormStyleSelectOptions();

        return view('trungtam.survey.create', compact('programSelectOptions', 'surveyStatusSelectOptions', 'formStyleSelectOptions'));
    }

    /**
     * Store a newly created survey in database.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->createSurveyFromRequest($request);

        return redirect('/admincp/center/khao-sat')
            ->with('flash_message', 'Đã tạo khảo sát thành công');
    }

    /**
     * Display survey edit form.
     *
     * @param int $id
     *
     * @return Factory|View|RedirectResponse
     */
    public function edit(int $id): Factory|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $survey = $this->handler->getSurveyWithDetails($id);

        if (!$survey) {
            return redirect('/admincp/center/khao-sat')
                ->with('flash_message', 'Không tìm thấy khảo sát');
        }

        $questions = $this->handler->getSurveyQuestions($id);
        $programs = $this->handler->getProgramList();
        $programSelectOptions = $this->handler->getProgramSelectOptions($programs);
        $surveyStatusSelectOptions = $this->handler->getStatusSelectOptions();
        $formStyleSelectOptions = $this->handler->getFormStyleSelectOptions();
        $questionsForEditor = $this->handler->getSurveyQuestionEditorData($questions);

        return view('trungtam.survey.edit', compact('survey', 'questionsForEditor', 'programSelectOptions', 'surveyStatusSelectOptions', 'formStyleSelectOptions'));
    }

    /**
     * Update an existing survey in database.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $survey = $this->handler->getSurveyWithDetails($id);

        if (!$survey) {
            return redirect('/admincp/center/khao-sat')
                ->with('flash_message', 'Không tìm thấy khảo sát');
        }

        $this->handler->updateSurveyFromRequest($id, $request);

        return redirect('/admincp/center/khao-sat/' . $id . '/chi-tiet')
            ->with('flash_message', 'Đã cập nhật khảo sát thành công');
    }

    /**
     * Delete a survey.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->deleteSurvey($id);

        return redirect('/admincp/center/khao-sat')
            ->with('flash_message', 'Đã xóa khảo sát');
    }
}
