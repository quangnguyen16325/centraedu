<?php

namespace App\Controller\Center\HocVien;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Controller\Controller;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use InvalidArgumentException;
use RuntimeException;

class HocVienThiController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param KiemTraCuoiHocPhanHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly KiemTraCuoiHocPhanHandler $handler
    ) {
    }

    /**
     * Get student exam list.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function index(Request $request)
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            return redirect(config('app.is_center') ? '/dang-nhap' : '/sv/auth/login');
        }

        ['masv' => $masv] = $ctx;

        if ($request->ajax() || $request->wantsJson() || $request->has('ajax')) {
            $filters = [
                'search' => trim((string)$request->query('search', '')),
                'khoahoc' => trim((string)$request->query('khoahoc', '')),
                'status' => trim((string)$request->query('status', '')),
            ];

            return response()->json($this->handler->getStudentExamListDataForAjax($masv, $filters));
        }

        return view('trungtam.hocvien.thi', $this->handler->getStudentExamListData($masv));
    }

    /**
     * View exam details and start attempt.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return mixed
     */
    public function chiTiet(Request $request, $id)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/sv/auth/login');
        }

        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;
        $exam = $this->handler->getById($id);
        $classId = $request->integer('class_id') ?: null;
        $hasAccess = $this->handler->canStudentAccessExam((int)$id, $masv, $classId);
        $isMobileApi = $request->bearerToken() || $request->input('token');

        if (!$exam || KiemTraCuoiHocPhanConstants::STATUS_PUBLISHED !== $exam->status || !$hasAccess) {
            return $isMobileApi ? $this->mobileErrorResponse('Bài thi không khả dụng') : redirect($hvBase . '/thi')->with('error', 'Bài thi không khả dụng');
        }

        $now = now();

        if ($exam->start_time && $now->lt($exam->start_time)) {
            $msg = 'Bài thi chưa đến giờ mở đề (Dự kiến: ' . date('H:i d/m', strtotime($exam->start_time)) . ')';

            return $isMobileApi ? $this->mobileErrorResponse($msg) : redirect($hvBase . '/thi')->with('error', $msg);
        }

        if ($exam->end_time && $now->gt($exam->end_time)) {
            $msg = 'Bài thi đã kết thúc thời gian mở đề';

            return $isMobileApi ? $this->mobileErrorResponse($msg) : redirect($hvBase . '/thi')->with('error', $msg);
        }

        $layout = 'trungtam.center_sv_master';

        if (!empty($exam->password) && $request->input('exam_password') !== $exam->password) {
            return view('trungtam.hocvien.thi_password', compact('exam', 'hvBase', 'layout'));
        }

        $attempt = $this->handler->getInProgressAttempt((int)$id, $masv);

        if ($attempt && !$this->handler->isAttemptWithinTimeLimit($attempt)) {
            $answers = $this->handler->extractAttemptAnswers($attempt);
            $this->handler->submitAttempt($attempt->id, $answers);
            $attempt = null;
        }

        $submittedAttemptCount = $this->handler->getSubmittedAttemptCount((int)$id, $masv);

        if (
            !$attempt
            && (int)($exam->max_attempts ?? 0) > 0
            && $submittedAttemptCount >= (int)$exam->max_attempts
        ) {
            $msg = 'Bạn đã hết lượt thi';

            return $isMobileApi ? $this->mobileErrorResponse($msg) : redirect($hvBase . '/thi')->with('error', $msg);
        }

        if (!$attempt) {
            try {
                $attemptId = $this->handler->startAttempt($id, $masv);
                $attempt = $this->handler->getAttemptById($attemptId);
            } catch (RuntimeException $exception) {
                $msg = 'Bài thi đang thiếu cấu hình nguồn câu hỏi ngẫu nhiên. Vui lòng liên hệ quản trị viên.';

                return $isMobileApi ? $this->mobileErrorResponse($msg) : redirect($hvBase . '/thi')->with('error', $msg);
            }
        }

        $attemptId = (int)($attempt->id ?? 0);
        $questions = $this->handler->getQuestionsForAttempt((int)$id, $attemptId);
        $savedAnswers = $this->handler->extractAttemptAnswers($attempt);
        $flaggedQuestionIds = $this->handler->extractAttemptFlaggedQuestionIds($attempt);

        $view = $request->boolean('iframe') && null !== $classId
            ? 'trungtam.hocvien.class_exam_take'
            : 'trungtam.hocvien.thi_take';

        return view($view, compact(
            'exam',
            'questions',
            'attemptId',
            'attempt',
            'savedAnswers',
            'flaggedQuestionIds',
            'hvBase',
            'layout'
        ));
    }

    /**
     * Submit exam attempt.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return mixed
     */
    public function nop(Request $request, $id)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/sv/auth/login');
        }

        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;

        $attemptId = (int)$request->input('attempt_id');
        $attempt = $this->handler->getStudentAttemptById($attemptId, $masv);

        if (!$attempt || (int)$attempt->exam_id !== (int)$id || 'in_progress' !== $attempt->status) {
            return redirect($hvBase . '/thi')->with('error', 'Lượt thi không hợp lệ hoặc đã nộp');
        }

        if (!$this->handler->isAttemptWithinTimeLimit($attempt)) {
            return redirect($hvBase . '/thi')->with('error', 'Thời gian làm bài đã kết thúc');
        }

        try {
            $answers = $this->handler->prepareSubmittedAnswers($request, $attemptId);
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
        $result = $this->handler->submitAttempt($attemptId, $answers);
        $exam = $this->handler->getById($id);
        $canShowImmediateResult = $this->handler->canShowImmediateResult($exam, $attempt);
        $savedAttempt = $this->handler->getAttemptById($attemptId);
        $attempt = $savedAttempt ?: $attempt;
        $questions = $this->handler->getQuestionsForAttempt((int)$id, $attemptId);
        $submittedAnswers = $this->handler->extractAttemptAnswers($savedAttempt);
        $canShowExplanation = $this->handler->canShowExplanationsAfterSubmit($exam);
        $resultPresentation = $this->handler->buildResultPresentationData(
            $exam,
            $result,
            $questions,
            $submittedAnswers,
            $attemptId
        );
        $reviewUrl = route('center.hv.exam.review', ['id' => $attemptId]);

        $resultView = $request->boolean('iframe') && $request->integer('class_id') > 0
            ? 'trungtam.hocvien.class_exam_result'
            : 'trungtam.hocvien.thi_result';

        return view($resultView, compact(
            'exam',
            'result',
            'attempt',
            'attemptId',
            'hvBase',
            'canShowImmediateResult',
            'canShowExplanation',
            'questions',
            'submittedAnswers',
            'resultPresentation',
            'reviewUrl'
        ));
    }

    /**
     * Save exam draft in the background.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function luuNhap(Request $request, $id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        ['masv' => $masv] = $ctx;

        $attemptId = (int)$request->input('attempt_id');
        $attempt = $this->handler->getStudentAttemptById($attemptId, $masv);

        if (!$attempt || (int)$attempt->exam_id !== (int)$id || 'in_progress' !== $attempt->status) {
            return response()->json(['message' => 'Attempt not found'], 404);
        }

        if (!$this->handler->isAttemptWithinTimeLimit($attempt)) {
            return response()->json(['message' => 'Time limit exceeded'], 422);
        }

        try {
            $answers = $this->handler->prepareSubmittedAnswers($request, $attemptId);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        $savedAttempt = $this->handler->saveDraftAttempt($attemptId, $answers);

        if (!$savedAttempt) {
            return response()->json(['message' => 'Unable to save draft'], 422);
        }

        return response()->json([
            'saved' => true,
            'attempt_id' => $attemptId,
            'saved_at' => $savedAttempt->updated_at,
            'answers' => $this->handler->extractAttemptAnswers($savedAttempt),
            'flagged_question_ids' => $this->handler->extractAttemptFlaggedQuestionIds($savedAttempt),
        ]);
    }

    /**
     * Review submitted exam.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function review($id)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/sv/auth/login');
        }

        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;

        $attempt = $this->handler->getStudentAttemptById((int)$id, $masv);

        if (!$attempt) {
            abort(404);
        }

        if (!in_array((string)($attempt->status ?? ''), ['submitted', 'graded'], true)) {
            return redirect($hvBase . '/thi/' . $attempt->exam_id)
                ->with('error', 'Bạn chỉ có thể xem lại kết quả sau khi đã nộp bài thi.');
        }

        $exam = $this->handler->getById($attempt->exam_id);

        if (!$this->handler->canShowImmediateResult($exam, $attempt)) {
            return redirect($hvBase . '/thi')->with('error', 'Kết quả chi tiết hiện đang chờ công bố');
        }

        $questions = $this->handler->getQuestionsForAttempt(
            (int)$attempt->exam_id,
            (int)$attempt->id
        );
        $submittedAnswers = $this->handler->extractAttemptAnswers($attempt);
        $canShowExplanation = $this->handler->canShowExplanationsAfterSubmit($exam);
        $result = (object)$this->handler->evaluateAttemptResult(
            (int)$attempt->exam_id,
            $submittedAnswers,
            (int)$attempt->id,
            $exam,
            json_decode((string)($attempt->manual_grades ?? '[]'), true) ?: []
        );
        $canShowImmediateResult = true;

        return view('trungtam.hocvien.thi_review', compact(
            'exam',
            'attempt',
            'result',
            'canShowImmediateResult',
            'questions',
            'submittedAnswers',
            'canShowExplanation',
            'hvBase'
        ));
    }

    /**
     * Render a mobile-friendly error response.
     *
     * @param string $message
     *
     * @return Response
     */
    private function mobileErrorResponse(string $message): Response
    {
        return response("<html><head><meta name='viewport' content='width=device-width, initial-scale=1'><style>body{font-family:sans-serif;padding:20px;text-align:center;}</style></head><body><div style='color:red;'>$message</div></body></html>");
    }

    /**
     * Guard route and get context.
     *
     * @return array|false
     */
    private function guard(): array|false
    {
        if (!session('is_center_sv')) {
            return false;
        }

        return [
            'masv' => session('masv'),
            'hvBase' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
        ];
    }
}
