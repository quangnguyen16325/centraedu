<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\AdminQuizHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuizController extends AbstractAdminController
{
    public function __construct(
        private readonly AdminQuizHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List quizzes for a syllabus lesson.
     *
     * @param int $lessonId
     *
     * @return View
     */
    public function index(int $lessonId): View
    {
        $data = $this->handler->getLessonQuizzesData($lessonId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.quiz.index', $data);
    }

    /**
     * Show quiz creation form for a syllabus lesson.
     *
     * @param int $lessonId
     *
     * @return View
     */
    public function create(int $lessonId): View
    {
        $lesson = $this->handler->findLesson($lessonId);

        if (!$lesson) {
            abort(404);
        }

        return view('admincp.quiz.create', compact('lesson', 'lessonId'));
    }

    /**
     * Store a newly created quiz.
     *
     * @param Request $req
     * @param int $lessonId
     *
     * @return RedirectResponse
     */
    public function store(Request $req, int $lessonId): RedirectResponse
    {
        $req->validate(['title' => 'required|max:255']);
        $this->handler->createQuiz($lessonId, $req->all());

        return redirect()->route('ad.quiz.index', $lessonId)
            ->with('flash_message', 'Đã tạo quiz thành công');
    }

    /**
     * Show quiz edit form.
     *
     * @param int $id
     *
     * @return View
     */
    public function edit(int $id): View
    {
        $data = $this->handler->getQuizWithLesson($id);

        if (!$data) {
            abort(404);
        }

        return view('admincp.quiz.edit', $data);
    }

    /**
     * Update an existing quiz.
     *
     * @param Request $req
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $req, int $id): RedirectResponse
    {
        $lessonId = $this->handler->updateQuiz($id, $req->all());

        if (null === $lessonId) {
            abort(404);
        }

        return redirect()->route('ad.quiz.index', $lessonId)
            ->with('flash_message', 'Đã cập nhật quiz');
    }

    /**
     * Delete a quiz.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $lessonId = $this->handler->deleteQuiz($id);

        if (null === $lessonId) {
            abort(404);
        }

        return redirect()->route('ad.quiz.index', $lessonId)
            ->with('flash_message', 'Đã xoá quiz');
    }

    /**
     * Toggle quiz publication status.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $lessonId = $this->handler->toggleQuizStatus($id);

        if (null === $lessonId) {
            abort(404);
        }

        return redirect()->route('ad.quiz.index', $lessonId);
    }

    /**
     * Manage questions for a quiz.
     *
     * @param int $id
     *
     * @return View
     */
    public function questions(int $id): View
    {
        $data = $this->handler->getQuizQuestionsData($id);

        if (!$data) {
            abort(404);
        }

        return view('admincp.quiz.questions', $data);
    }

    /**
     * Store a new quiz question and its answer options.
     *
     * @param Request $req
     * @param int $quizId
     *
     * @return RedirectResponse
     */
    public function storeQuestion(Request $req, int $quizId): RedirectResponse
    {
        $req->validate(['content' => 'required', 'type' => 'required']);
        $this->handler->storeQuestionWithAnswers($quizId, $req->all());

        return redirect()->route('ad.quiz.questions', $quizId)->with('flash_message', 'Đã thêm câu hỏi');
    }

    /**
     * Delete a quiz question.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function deleteQuestion(int $id): RedirectResponse
    {
        $quizId = $this->handler->deleteQuestion($id);

        if (null === $quizId) {
            abort(404);
        }

        return redirect()->route('ad.quiz.questions', $quizId)->with('flash_message', 'Đã xoá câu hỏi');
    }

    /**
     * View submitted results for a quiz.
     *
     * @param int $id
     *
     * @return View
     */
    public function results(int $id): View
    {
        $data = $this->handler->getQuizResultsData($id);

        if (!$data) {
            abort(404);
        }

        return view('admincp.quiz.results', $data);
    }
}
