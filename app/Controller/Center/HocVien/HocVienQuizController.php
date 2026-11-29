<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\AiTutorHandler;
use App\Handler\Center\Quiz\QuizHandler;
use Illuminate\Http\Request;
use InvalidArgumentException;

/**
 * HocVienQuizController
 *
 * Thay thế các inline closures Quiz trong $centerHvRoutes:
 *  GET  quiz                       → index()       (center.hv.quiz)
 *  GET  quiz/{id}                  → detail()      (center.hv.quiz.details)
 *  GET  quiz/{id}/bat-dau          → batDau()      (center.hv.quiz.take)
 *  POST quiz/{id}/nop              → nop()         (center.hv.quiz.submit)
 *  GET  quiz/attempt/{id}/review   → review()      (center.hv.quiz.review)
 */
class HocVienQuizController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param QuizHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly QuizHandler $handler,
        private readonly AiTutorHandler $aiTutorHandler
    ) {
    }

    /**
     * Get student quiz list.
     *
     * @return mixed
     */
    public function index()
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }
        ['masv' => $masv] = $ctx;

        $data = $this->handler->getStudentQuizListData($masv);

        return view('trungtam.hocvien.quiz', $data);
    }

    /**
     * Show quiz details.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function detail($id)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }
        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;

        $quiz = $this->handler->getById($id);

        if (!$quiz || 'published' !== $quiz->status) {
            return redirect($hvBase . '/quiz')->with('error', 'Quiz không khả dụng');
        }

        $now = now();

        if ($quiz->start_time && $now->lt($quiz->start_time)) {
            return redirect($hvBase . '/quiz')->with('error', 'Quiz chưa đến giờ mở (Dự kiến: ' . date('H:i d/m', strtotime($quiz->start_time)) . ')');
        }

        if ($quiz->end_time && $now->gt($quiz->end_time)) {
            return redirect($hvBase . '/quiz')->with('error', 'Quiz đã kết thúc thời gian mở');
        }

        $attempts = $this->handler->getAttempts($id, $masv);
        $questions = $this->handler->getQuestions($id);

        return view('trungtam.hocvien.quiz_details', compact('quiz', 'attempts', 'questions', 'masv'));
    }

    /**
     * Start quiz attempt.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function batDau($id)
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }
        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;

        $quiz = $this->handler->getById($id);

        if (!$quiz || 'published' !== $quiz->status) {
            return redirect($hvBase . '/quiz')->with('error', 'Quiz không khả dụng');
        }

        $now = now();

        if ($quiz->start_time && $now->lt($quiz->start_time)) {
            return redirect($hvBase . '/quiz')->with('error', 'Quiz chưa đến giờ mở (Dự kiến: ' . date('H:i d/m', strtotime($quiz->start_time)) . ')');
        }

        if ($quiz->end_time && $now->gt($quiz->end_time)) {
            return redirect($hvBase . '/quiz')->with('error', 'Quiz đã kết thúc thời gian mở');
        }

        $attemptCount = $this->handler->getAttemptCount($id, $masv);

        if ($attemptCount >= $quiz->max_attempts) {
            return redirect($hvBase . '/quiz/' . $id)->with('error', 'Bạn đã hết lượt làm quiz này');
        }

        $questions = $this->handler->getQuestions($id);
        $attemptId = $this->handler->startAttempt($id, $masv);

        return view('trungtam.hocvien.quiz_take', compact('quiz', 'questions', 'attemptId'));
    }

    /**
     * Submit quiz attempt.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return mixed
     */
    public function nop(Request $request, $id)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;

        $attemptId = (int)$request->input('attempt_id');
        $attempt = $this->handler->getStudentAttemptById($attemptId, $masv);

        if (!$attempt || (int)$attempt->quiz_id !== (int)$id || 'in_progress' !== $attempt->status) {
            return redirect($hvBase . '/quiz')->with('error', 'Lượt làm quiz không hợp lệ hoặc đã nộp');
        }

        if (!$this->handler->isAttemptWithinTimeLimit($attempt)) {
            return redirect($hvBase . '/quiz')->with('error', 'Thời gian làm bài đã kết thúc');
        }

        $uploadedFiles = [];

        if ($request->hasFile('answers')) {
            $files = $request->file('answers');
            $uploadedFiles = is_array($files) ? $files : [];
        }

        try {
            $answers = $this->handler->processSubmissionAnswers(
                (int)$id,
                $attemptId,
                $request->input('answers', []),
                $uploadedFiles
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        $result = $this->handler->submitAttempt($attemptId, $answers);
        $quiz = $this->handler->getById($id);
        $attempt = $this->handler->getStudentAttemptById($attemptId, $masv);

        return view('trungtam.hocvien.quiz_result', compact('quiz', 'result', 'attemptId', 'attempt'));
    }

    /**
     * Review submitted quiz.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function review($id)
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }
        ['masv' => $masv, 'hvBase' => $hvBase] = $ctx;

        $attempt = $this->handler->getStudentAttemptById((int)$id, $masv);

        if (!$attempt) {
            abort(404);
        }

        $quiz = $this->handler->getById($attempt->quiz_id);

        if (0 === (int)$quiz->publish_grade) {
            return redirect($hvBase . '/quiz')->with('error', 'Giảng viên chưa công bố điểm và đáp án cho Quiz này.');
        }

        $questions = $this->handler->getQuestions($attempt->quiz_id);
        $submittedAnswers = json_decode($attempt->answers, true) ?: [];
        $cachedAiAnalysis = $this->aiTutorHandler->getCachedQuizAnalysis((int)$attempt->id);

        return view('trungtam.hocvien.quiz_review', compact('quiz', 'attempt', 'questions', 'submittedAnswers', 'cachedAiAnalysis', 'hvBase'));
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

    /**
     * Get quiz base URL for current domain.
     *
     * @return string
     */
    private function quizBaseUrl(): string
    {
        return config('app.is_center') ? '/hoc-vien/quiz' : '/sv/center/quiz';
    }
}
