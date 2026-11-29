<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Entity\Exam\ExamSchema;
use App\Handler\Admin\AdminExamHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExamController extends AbstractAdminController
{
    public function __construct(
        private readonly AdminExamHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List class sections that have exams deployed.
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

        $search = $request->input('search');
        $classes = $this->handler->paginateClassesWithExams($search ? (string)$search : null);

        return view('admincp.exam.index', compact('classes', 'search'));
    }

    /**
     * Show lesson exams and attempt stats for a class section.
     *
     * @param int $lhpId
     *
     * @return View|RedirectResponse
     */
    public function lhpDetail(int $lhpId): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getLhpDetailData($lhpId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.exam.lhp_detail', $data);
    }

    /**
     * Show exam creation form.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function create(Request $request): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $hocphanId = $request->input('hocphan_id');
        $noidungId = $request->input('hocphan_noidung_id');
        $lhpId = $request->input('lhp_id');
        $formData = $this->handler->getCreateFormData($hocphanId);

        return view('admincp.exam.create', [
            'hocphans' => $formData['hocphans'],
            'lessons' => $formData['lessons'],
            'hocphanId' => $hocphanId,
            'noidungId' => $noidungId,
            'lhpId' => $lhpId,
        ]);
    }

    /**
     * Store a new exam.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'hocphan_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:5',
            'pass_score' => 'required|numeric|min:0|max:10',
        ]);

        $createdBy = session()->get('email') ?? session()->get('emailadmin');
        $examId = $this->handler->createExam($request->all(), $createdBy ? (string)$createdBy : null);

        if ($request->lhp_id) {
            return redirect()->route('ad.exam.lhpDetail', $request->lhp_id)
                ->with('flash_message', 'Đã tạo đề kiểm tra. Vào quản lý câu hỏi để thêm câu.')
                ->with('flash_level', 'success');
        }

        return redirect()->route('ad.exam.questions', $examId)
            ->with('flash_message', 'Đã tạo đề kiểm tra. Bây giờ thêm câu hỏi.')
            ->with('flash_level', 'success');
    }

    /**
     * Manage questions for an exam.
     *
     * @param int $examId
     *
     * @return View|RedirectResponse
     */
    public function questions(int $examId): View|RedirectResponse
    {
        $data = $this->handler->getExamQuestionsData($examId);

        if (!$data) {
            return back()->withErrors(['exam' => 'Đề kiểm tra không tồn tại.']);
        }

        return view('admincp.exam.questions', $data);
    }

    /**
     * Add a question to an exam.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function storeQuestion(Request $request, int $examId): RedirectResponse
    {
        $request->validate([
            'content' => 'required|string',
            'type' => ['required', Rule::in(ExamSchema::QUESTION_TYPES)],
            'points' => 'required|numeric|min:0.1',
        ]);

        $this->handler->storeQuestion($examId, $request->all());

        return redirect()->route('ad.exam.questions', $examId)
            ->with('flash_message', 'Đã thêm câu hỏi.')
            ->with('flash_level', 'success');
    }

    /**
     * Delete a question from an exam.
     *
     * @param int $questionId
     *
     * @return RedirectResponse
     */
    public function deleteQuestion(int $questionId): RedirectResponse
    {
        $examId = $this->handler->deleteQuestion($questionId);

        if (null === $examId) {
            return back()->withErrors(['error' => 'Câu hỏi không tồn tại.']);
        }

        return redirect()->route('ad.exam.questions', $examId)
            ->with('flash_message', 'Đã xóa câu hỏi.')
            ->with('flash_level', 'success');
    }

    /**
     * Toggle exam lifecycle status.
     *
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function toggleStatus(int $examId): RedirectResponse
    {
        $newStatus = $this->handler->toggleStatus($examId);

        if (null === $newStatus) {
            return back()->withErrors(['error' => 'Đề kiểm tra không tồn tại.']);
        }

        $statusLabels = ['draft' => 'Bản nháp', 'published' => 'Đã mở', 'closed' => 'Đã đóng'];

        return back()
            ->with('flash_message', "Trạng thái: {$statusLabels[$newStatus]}")
            ->with('flash_level', 'success');
    }

    /**
     * View exam attempts and results.
     *
     * @param int $examId
     *
     * @return View|RedirectResponse
     */
    public function results(int $examId): View|RedirectResponse
    {
        $data = $this->handler->getExamResultsData($examId);

        if (!$data) {
            return back()->withErrors(['error' => 'Đề kiểm tra không tồn tại.']);
        }

        return view('admincp.exam.results', $data);
    }

    /**
     * Show edit exam form.
     *
     * @param int $examId
     *
     * @return View
     */
    public function edit(int $examId): View
    {
        $data = $this->handler->getEditFormData($examId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.exam.edit', $data);
    }

    /**
     * Update an exam.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $examId): RedirectResponse
    {
        $request->validate(['title' => 'required|max:255', 'duration_minutes' => 'required|integer|min:5']);
        $this->handler->updateExam($examId, $request->all());

        return redirect()->route('ad.exam.index')->with('flash_message', 'Đã cập nhật đề kiểm tra');
    }

    /**
     * Delete an exam.
     *
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function destroy(int $examId): RedirectResponse
    {
        $this->handler->deleteExam($examId);

        return redirect()->route('ad.exam.index')->with('flash_message', 'Đã xoá đề kiểm tra');
    }

    /**
     * Return syllabus lessons for a course as JSON.
     *
     * @param int $hocphanId
     *
     * @return JsonResponse
     */
    public function getLessons(int $hocphanId): JsonResponse
    {
        return response()->json($this->handler->getLessonsByHocphan($hocphanId));
    }

    /**
     * Show manual essay grading page for an attempt.
     *
     * @param int $attemptId
     *
     * @return View
     */
    public function gradeEssay(int $attemptId): View
    {
        $data = $this->handler->getEssayGradingData($attemptId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.exam.grade_essay', $data);
    }

    /**
     * Save manual essay grades and recalculate attempt score.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function saveGrades(Request $request, int $attemptId): RedirectResponse
    {
        $result = $this->handler->saveEssayGrades($attemptId, (array)$request->input('essay_scores', []));

        if (!$result) {
            abort(404);
        }

        return redirect()->route('ad.exam.results', $result['exam_id'])
            ->with('flash_message', "Đã chấm bài cho SV {$result['masv']}. Điểm: {$result['score']}/10");
    }
}
