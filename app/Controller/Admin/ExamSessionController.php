<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Entity\Exam\ExamSchema;
use App\Handler\Admin\ExamSessionHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExamSessionController extends AbstractAdminController
{
    public function __construct(
        private readonly ExamSessionHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Show create form for a new exam session.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return View|RedirectResponse
     */
    public function create(Request $request, int $examId): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getCreateFormData($examId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examcourse.session_create', $data);
    }

    /**
     * Store a new exam session.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'exam_id' => 'required|integer',
            'lophocphan_id' => 'required|integer',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'max_attempts' => 'required|integer|min:1',
            'grading_policy' => ['nullable', Rule::in(ExamSchema::GRADING_POLICIES)],
        ]);

        $createdBy = session()->get('email') ?? session()->get('emailadmin');
        $hocphanId = $this->handler->createSession($request->all(), $createdBy ? (string)$createdBy : null);

        if ($hocphanId) {
            return redirect()->route('ad.examcourse.detail', $hocphanId)
                ->with('flash_message', 'Đã tạo đợt thi thành công!')
                ->with('flash_level', 'success');
        }

        return redirect()->route('ad.examcourse.index')
            ->with('flash_message', 'Đã tạo đợt thi thành công!');
    }

    /**
     * Show edit form for an exam session.
     *
     * @param int $sessionId
     *
     * @return View|RedirectResponse
     */
    public function edit(int $sessionId): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getEditFormData($sessionId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examcourse.session_edit', $data);
    }

    /**
     * Update an existing exam session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $sessionId): RedirectResponse
    {
        $request->validate([
            'lophocphan_id' => 'required|integer',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'max_attempts' => 'required|integer|min:1',
            'grading_policy' => ['nullable', Rule::in(ExamSchema::GRADING_POLICIES)],
            'status' => ['nullable', Rule::in(ExamSchema::SESSION_STATUSES)],
        ]);

        $hocphanId = $this->handler->updateSession($sessionId, $request->all());

        return redirect()->route('ad.examcourse.detail', $hocphanId)
            ->with('flash_message', 'Đã cập nhật đợt thi.')
            ->with('flash_level', 'success');
    }

    /**
     * Delete an exam session.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function destroy(int $sessionId): RedirectResponse
    {
        $hocphanId = $this->handler->deleteSession($sessionId);

        return redirect()->route('ad.examcourse.detail', $hocphanId)
            ->with('flash_message', 'Đã xóa đợt thi.')
            ->with('flash_level', 'success');
    }

    /**
     * Cycle exam session status.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function toggleStatus(int $sessionId): RedirectResponse
    {
        $newStatus = $this->handler->toggleSessionStatus($sessionId);

        if (null === $newStatus) {
            abort(404);
        }

        $labels = ['scheduled' => 'Đã lên lịch', 'open' => 'Đang mở', 'closed' => 'Đã đóng'];

        return back()
            ->with('flash_message', "Trạng thái đợt thi: {$labels[$newStatus]}")
            ->with('flash_level', 'success');
    }

    /**
     * Show enrolled students and their attempts for a session.
     *
     * @param int $sessionId
     *
     * @return View|RedirectResponse
     */
    public function students(int $sessionId): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getSessionStudentsData($sessionId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examcourse.session_students', $data);
    }
}
