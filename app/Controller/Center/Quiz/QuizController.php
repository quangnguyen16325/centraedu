<?php

namespace App\Controller\Center\Quiz;

use App\Controller\Controller;
use App\Handler\Center\BaiTapVeNha\PeerReviewHandler;
use App\Handler\Center\Online\CenterOnlineSessionHandler;
use App\Handler\Center\Quiz\QuizHandler;
use App\Jobs\GradeEssayJob;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\View\Factory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuizController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param QuizHandler $handler
     * @param CenterOnlineSessionHandler $centerOnlineSessionHandler
     * @param PeerReviewHandler $peerReviewHandler
     *
     * @return void
     */
    public function __construct(
        private readonly QuizHandler $handler,
        private readonly CenterOnlineSessionHandler $centerOnlineSessionHandler,
        private readonly PeerReviewHandler $peerReviewHandler
    ) {
        $this->middleware(function ($request, $next) {
            if (!session('emailadmin') && !session('emailtrungtam') && !session('is_center_gv')) {
                if (str_contains($request->getPathInfo(), 'gv/center') || str_contains($request->getPathInfo(), 'cham-thi')) {
                    return redirect('/gv/dang-nhap')->with('flash_error', 'Vui lòng đăng nhập giảng viên.');
                }

                session()->put('url.intended_admin', $request->fullUrl());

                return redirect('/admincp');
            }

            return $next($request);
        });
    }

    /**
     * Index.
     *
     * @param Request $request
     *
     * @return Factory|View
     */
    public function index(Request $request): Factory|View
    {
        $lhpId = $request->input('lhp_id') ?: $request->input('center_lhp_id');
        $status = $request->input('status');
        $search = $request->input('q') ?: $request->input('search');

        $quizzes = $this->handler->getList($lhpId ? (int)$lhpId : null, $status, null, $search);
        $classes = $this->centerOnlineSessionHandler->getActiveClasses();
        $stats = $this->handler->getIndexStats($lhpId ? (int)$lhpId : null, $search ? (string)$search : null);

        return view('trungtam.quiz.index', compact('quizzes', 'classes', 'lhpId', 'status', 'stats'));
    }

    /**
     * Create.
     *
     * @param Request $request
     *
     * @return Factory|View
     */
    public function create(Request $request): Factory|View
    {
        $viewData = $this->handler->getCreateViewData();
        $viewData['classes'] = $this->centerOnlineSessionHandler->getActiveClasses();

        return view('trungtam.quiz.create', $viewData);
    }

    /**
     * Store.
     *
     * @param Request $request
     *
     * @return RedirectResponse|Redirector
     */
    public function store(Request $request): RedirectResponse|Redirector
    {
        $request->validate([
            'center_lhp_id' => 'nullable|integer',
            'hocphan_id' => 'nullable|integer',
            'baigiang_id' => 'nullable|integer',
            'title' => 'required|string',
            'quiz_type' => 'required|in:multiple_choice,essay,mixed',
            'grade_method' => 'nullable|in:auto,gv,ai,peer',
            'total_score' => 'required|numeric|min:0',
            'multiple_choice_score' => 'required|numeric|min:0',
            'essay_score' => 'required|numeric|min:0',
            'mc_count' => 'nullable|integer|min:0',
            'essay_count' => 'nullable|integer|min:0',
        ]);

        $this->handler->validateQuizBusinessRules($request->all());

        $id = $this->handler->create($request->all());

        return redirect("/admincp/center/quiz/{$id}")->with('flash_message', 'Đã tạo quiz thành công');
    }

    /**
     * Show.
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function show(int $id): Factory|View
    {
        $viewData = $this->handler->getShowViewData($id);

        if (!$viewData) {
            abort(404);
        }

        return view('trungtam.quiz.show', $viewData);
    }

    /**
     * Preview the student quiz screen.
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function previewStudentView(int $id): Factory|View
    {
        $quiz = $this->handler->getById($id);

        if (!$quiz) {
            abort(404);
        }

        $questions = $this->handler->getQuestions($id);
        $attempt = (object)[
            'id' => 0,
            'started_at' => now()->toDateTimeString(),
        ];
        $attemptId = 0;
        $hvBase = '/admincp/center';
        $previewMode = true;
        $previewBackUrl = "/admincp/center/quiz/{$id}";

        return view('trungtam.hocvien.quiz_take', compact(
            'quiz',
            'questions',
            'attempt',
            'attemptId',
            'hvBase',
            'previewMode',
            'previewBackUrl'
        ));
    }

    /**
     * Update.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $request->only([
            'duration_minutes', 'max_attempts', 'pass_score', 'status',
            'mc_count', 'essay_count', 'publish_grade', 'start_time', 'end_time',
        ]);

        $this->handler->update($id, $data);
        $this->handler->recalculatePoints($id);

        return back()->with('flash_message', 'Đã cập nhật thông tin quiz.');
    }

    /**
     * Destroy.
     *
     * @param int $id
     *
     * @return RedirectResponse|Redirector
     */
    public function destroy(int $id): RedirectResponse|Redirector
    {
        $this->handler->delete($id);

        return redirect('/admincp/center/quiz')->with('flash_message', 'Đã xoá quiz vĩnh viễn.');
    }

    /**
     * Recalculate.
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function recalculate(int $id): RedirectResponse
    {
        $this->handler->recalculatePoints($id);

        return back()->with('flash_message', 'Đã đồng bộ lại điểm số cho toàn bộ câu hỏi.');
    }

    /**
     * Add question.
     *
     * @param Request $request
     *
     * @param int $quizId
     *
     * @return RedirectResponse
     */
    public function addQuestion(Request $request, int $quizId): RedirectResponse
    {
        $quiz = $this->handler->getById($quizId);

        if (!$quiz) {
            abort(404);
        }

        $request->validate([
            'content' => 'required_without:noi_dung|string',
            'noi_dung' => 'required_without:content|string',
        ]);

        $idCreated = $this->handler->addQuestionFromRequest($quizId, $request);

        if (!$idCreated) {
            return back()->with('error', 'Không thể thêm câu hỏi do đã đạt giới hạn số câu (Trắc nghiệm/Tự luận) của Quiz này.');
        }

        return back()->with('flash_message', 'Đã thêm câu hỏi mới.');
    }

    /**
     * Update question.
     *
     * @param Request $request
     * @param int $questionId
     *
     * @return RedirectResponse
     */
    public function updateQuestion(Request $request, int $questionId): RedirectResponse
    {
        $request->validate([
            'content' => 'required_without:noi_dung|string',
            'noi_dung' => 'required_without:content|string',
        ]);

        $this->handler->updateQuestionFromRequest($questionId, $request);

        return back()->with('flash_message', 'Đã cập nhật câu hỏi.');
    }

    /**
     * Delete question.
     *
     * @param int $questionId
     *
     * @return JsonResponse
     */
    public function deleteQuestion(int $questionId): JsonResponse
    {
        $this->handler->deleteQuestion($questionId);

        return response()->json(['success' => true]);
    }

    /**
     * Generate random.
     *
     * @param Request $request
     * @param int $quizId
     *
     * @return RedirectResponse
     */
    public function generateRandom(Request $request, int $quizId): RedirectResponse
    {
        $request->validate(['count' => 'required|integer|min:1|max:100']);

        $added = $this->handler->generateRandomQuiz(
            $quizId,
            (int)$request->input('count'),
            $request->input('monhoc_id') ? (int)$request->input('monhoc_id') : null,
            $request->input('do_kho') ?: null,
            $request->input('category_id') ? (int)$request->input('category_id') : null
        );

        return back()->with('flash_message', "Đã thêm thành công {$added} câu hỏi ngẫu nhiên.");
    }

    /**
     * Shuffle.
     *
     * @param int $quizId
     * @return RedirectResponse
     */
    public function shuffle(int $quizId): RedirectResponse
    {
        $this->handler->shuffleQuestions($quizId);

        return back()->with('flash_message', 'Đã xáo trộn thứ tự câu hỏi.');
    }

    /**
     * Import manual.
     *
     * @param Request $request
     * @param int $quizId
     *
     * @return RedirectResponse
     */
    public function importManual(Request $request, int $quizId): RedirectResponse
    {
        $mixedIds = $request->input('qb_ids', []);

        if (empty($mixedIds)) {
            return back()->with('error', 'Chưa chọn câu hỏi nào để nhập.');
        }

        $qbIds = collect($mixedIds)->filter(fn ($id) => is_numeric($id))->map(fn ($id) => (int)$id)->values()->all();
        $groupItemRefs = collect($mixedIds)
            ->filter(fn ($id) => is_string($id) && str_starts_with($id, 'group_item:'))
            ->values()
            ->all();

        $added = 0;

        if (!empty($qbIds)) {
            $added += $this->handler->importQuestions($quizId, $qbIds);
        }

        if (!empty($groupItemRefs)) {
            $added += $this->handler->importGroupItems($quizId, $groupItemRefs);
        }

        return back()->with('flash_message', "Đã nhập thành công {$added}/" . count($mixedIds) . ' câu hỏi đã chọn.');
    }

    /**
     * Import group.
     *
     * @param Request $request
     * @param int $quizId
     *
     * @return RedirectResponse
     */
    public function importGroup(Request $request, int $quizId): RedirectResponse
    {
        $groupId = $request->input('group_id');

        if (!$groupId) {
            return back()->with('error', 'Vui lòng chọn bộ đề nhóm.');
        }

        $added = $this->handler->importGroup($quizId, (int)$groupId);

        return back()->with('flash_message', "Đã nhập {$added} câu hỏi từ bộ đề nhóm.");
    }

    /**
     * Import from exam.
     *
     * @param Request $request
     * @param int $quizId
     *
     * @return RedirectResponse
     */
    public function importFromExam(Request $request, int $quizId): RedirectResponse
    {
        $examQIds = $request->input('exam_q_ids', []);

        if (empty($examQIds)) {
            return back()->with('error', 'Chưa chọn câu hỏi từ đề thi.');
        }

        $addedCount = $this->handler->importQuestionsFromExam($quizId, $examQIds);

        return back()->with('flash_message', "Đã nhập {$addedCount} câu hỏi từ đề thi.");
    }

    /**
     * Show attempt.
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function showAttempt(int $id): Factory|View
    {
        return view(
            'trungtam.quiz.attempt',
            $this->handler->getAttemptMarkingViewData(
                $id,
                (bool)session('emailtrungtam'),
                (string)session('emailgv')
            )
        );
    }

    /**
     * Marking list.
     *
     * @param Request $request
     *
     * @return Factory|View
     */
    public function markingList(Request $request): Factory|View
    {
        return view(
            'trungtam.giangvien.cham_thi',
            $this->handler->getMarkingListViewData(
                (bool)session('emailtrungtam'),
                (string)session('emailgv'),
                $request->all()
            )
        );
    }

    /**
     * Send a quiz submission reminder.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function sendSubmissionReminder(Request $request, int $id): RedirectResponse
    {
        $result = $this->handler->sendSubmissionReminder(
            $id,
            $request->filled('masv') ? (string)$request->input('masv') : null,
            (bool)session('emailtrungtam'),
            (string)session('emailgv'),
            (string)(session('emailtrungtam') ?: session('emailgv'))
        );

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Marking detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Factory|View
     */
    public function markingDetail(Request $request, int $id): Factory|View
    {
        return view(
            'trungtam.giangvien.marking_detail',
            $this->handler->getMarkingDetailViewData(
                $id,
                (bool)session('emailtrungtam'),
                (string)session('emailgv'),
                $request->all()
            )
        );
    }

    /**
     * Grade attempt.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function gradeAttempt(Request $request, int $id): RedirectResponse
    {
        $result = $this->handler->saveManualGradeFromActor(
            $id,
            (array)$request->input('manual_grades', []),
            $request->input('teacher_feedback'),
            (bool)session('emailtrungtam'),
            (string)session('emailgv')
        );

        if ('save_and_next' === $request->input('action') && $request->filled('next_attempt_id')) {
            $nextId = (int)$request->input('next_attempt_id');
            $isChapter = str_contains($request->url(), 'cham-bai-chapter');
            $redirectUrl = $isChapter
                ? route('center.gv.marking_chapter_attempt', $nextId)
                : route('center.gv.marking_attempt', $nextId);

            return redirect($redirectUrl)->with($result['flash_key'], $result['message']);
        }

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Publish grades.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function publishGrades(Request $request, int $id): RedirectResponse
    {
        $publish = (int)$request->input('publish', 1);
        $result = $this->handler->togglePublishGrades(
            $id,
            $publish,
            (bool)session('emailtrungtam'),
            (string)session('emailgv')
        );

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Export marking CSV.
     *
     * @param int $id
     *
     * @return StreamedResponse
     */
    public function exportMarkingExcel(int $id): StreamedResponse
    {
        $data = $this->handler->exportMarkingCsv(
            $id,
            (bool)session('emailtrungtam'),
            (string)session('emailgv')
        );

        $filename = 'bang_diem_' . ($data['quiz_title'] ?? $id) . '_' . date('Ymd_His') . '.csv';

        return response()->stream(function () use ($data) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            foreach ($data['rows'] as $row) {
                fputcsv($file, $row);
            }

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Ajax quiz preview.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function ajaxQuizPreview(int $id): JsonResponse
    {
        return response()->json($this->handler->getQuizPreviewData(
            $id,
            (bool)session('emailtrungtam'),
            (string)session('emailgv')
        ));
    }

    /**
     * Ajax group items.
     *
     * @param int $groupId
     *
     * @return JsonResponse
     */
    public function ajaxGroupItems(int $groupId): JsonResponse
    {
        return response()->json($this->handler->getAjaxGroupItems($groupId));
    }

    /**
     * Ajax exams.
     *
     * @return JsonResponse
     */
    public function ajaxExams(): JsonResponse
    {
        return response()->json($this->handler->getAjaxExams());
    }

    /**
     * Ajax exam questions.
     *
     * @param string $examId
     *
     * @return JsonResponse
     */
    public function ajaxExamQuestions(string $examId): JsonResponse
    {
        return response()->json($this->handler->getAjaxExamQuestions($examId));
    }

    /** ------------------------------------------------------------------ */
    /** AI GRADING ADMIN                                                     */
    /** ------------------------------------------------------------------ */

    /**
     * GET /admincp/center/quiz/ai-grade
     * List all quiz attempts graded (or pending) by AI.
     */
    public function aiGradeList(Request $request): Factory|View
    {
        return view('trungtam.quiz.ai_grade_list', $this->handler->getAiGradeViewData($request->input('status')));
    }

    /**
     * POST /admincp/center/quiz/ai-grade/{attemptId}/override
     * Admin manually overrides the AI score.
     */
    public function aiGradeOverride(Request $request, int $attemptId): RedirectResponse
    {
        $request->validate(['override_score' => 'required|numeric|min:0|max:10']);

        $this->handler->overrideAiGrade($attemptId, (float)$request->input('override_score'));

        return back()->with('flash_message', 'Da ghi de diem cho attempt #' . $attemptId);
    }

    /**
     * POST /admincp/center/quiz/ai-grade/{attemptId}/retry
     * Re-dispatch AI grading for a failed attempt.
     */
    public function aiGradeRetry(int $attemptId): RedirectResponse
    {
        GradeEssayJob::dispatch($attemptId);

        return back()->with('flash_message', 'Da gui yeu cau AI cham lai cho attempt #' . $attemptId);
    }

    /** ------------------------------------------------------------------ */
    /** PEER REVIEW ADMIN (Phase 4)                                          */
    /** ------------------------------------------------------------------ */

    /**
     * Show the peer review dashboard.
     *
     * @param Request $request
     *
     * @return Factory|View
     */
    public function peerReviewDashboard(Request $request): Factory|View
    {
        return view('trungtam.quiz.peer_review_dashboard', [
            'baiTaps' => $this->peerReviewHandler->getDashboardBaiTaps(),
        ]);
    }

    /**
     * Assign peer reviewers for a homework.
     *
     * @param Request $request
     * @param int $baiTapId
     *
     * @return RedirectResponse
     */
    public function assignPeerReviewers(Request $request, int $baiTapId): RedirectResponse
    {
        $num = (int)$request->input('num_reviewers', 2);
        $created = $this->peerReviewHandler->assignReviewers($baiTapId, $num);

        return back()->with('flash_message', "Da phan cong {$created} nhiem vu review.");
    }

    /**
     * Aggregate a peer review score.
     *
     * @param int $subId
     *
     * @return RedirectResponse
     */
    public function aggregatePeerScore(int $subId): RedirectResponse
    {
        $this->peerReviewHandler->tryAggregateScore($subId);

        return back()->with('flash_message', 'Da tong hop diem peer review.');
    }
}
