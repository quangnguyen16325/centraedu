<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\AiTutorHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HocVienAiTutorController extends Controller
{
    public function __construct(
        private readonly AiTutorHandler $handler
    ) {
    }

    /**
     * Render the Student AI Tutor workspace.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/sv');
        }

        $data = $this->handler->getWorkspaceData($ctx['masv'], $request);
        $data['hvBase'] = $ctx['hvBase'];

        return view('trungtam.hocvien.ai_tutor', $data);
    }

    /**
     * Process a student question using RAG over class PDFs and LLM.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function chat(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false, 'message' => 'Vui lòng đăng nhập lại.'], 401);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:2000'],
            'class_id' => ['nullable', 'integer', 'min:1'],
            'conversation_id' => ['nullable', 'integer', 'min:1'],
            'attempt_id' => ['nullable', 'integer', 'min:1'],
        ]);

        $result = $this->handler->sendMessage(
            $ctx['masv'],
            trim((string)$validated['message']),
            isset($validated['class_id']) ? (int)$validated['class_id'] : null,
            isset($validated['conversation_id']) ? (int)$validated['conversation_id'] : null,
            isset($validated['attempt_id']) ? (int)$validated['attempt_id'] : null
        );

        if (!empty($result['rate_limited'])) {
            return response()->json([
                'ok' => false,
                'rate_limited' => true,
                'retry_after' => (int)($result['retry_after'] ?? 10),
                'message' => $result['message'] ?? 'Vui lòng đợi giây lát trước khi gửi tiếp.',
            ], 429);
        }

        if (!empty($result['forbidden'])) {
            return response()->json([
                'ok' => false,
                'message' => $result['message'] ?? 'Bạn không có quyền truy cập lớp học này.',
            ], 403);
        }

        return response()->json([
            'ok' => true,
            'data' => $result,
        ]);
    }

    /**
     * Create a new blank conversation for the student.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function createConversation(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false, 'message' => 'Vui lòng đăng nhập lại.'], 401);
        }

        $classId = $request->integer('class_id') ?: null;
        $conversation = $this->handler->createConversation($ctx['masv'], $classId);

        return response()->json([
            'ok' => true,
            'conversation' => $conversation,
        ]);
    }

    /**
     * Fetch messages for a specific conversation.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function showConversation(int $id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false, 'message' => 'Vui lòng đăng nhập lại.'], 401);
        }

        $data = $this->handler->getConversationMessages($ctx['masv'], $id);

        if (!$data) {
            return response()->json(['ok' => false, 'message' => 'Không tìm thấy cuộc trò chuyện.'], 404);
        }

        return response()->json([
            'ok' => true,
            'data' => $data,
        ]);
    }

    /**
     * Delete a student's conversation.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function deleteConversation(int $id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false, 'message' => 'Vui lòng đăng nhập lại.'], 401);
        }

        $deleted = $this->handler->deleteConversation($ctx['masv'], $id);

        if (!$deleted) {
            return response()->json(['ok' => false, 'message' => 'Không tìm thấy cuộc trò chuyện.'], 404);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Analyze wrong answers on a submitted quiz attempt using AI + class PDFs.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function analyzeQuizAttempt(Request $request, int $id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false, 'message' => 'Vui lòng đăng nhập lại.'], 401);
        }

        $force = (bool)$request->boolean('force', false);
        $analysis = $this->handler->analyzeQuizAttempt($ctx['masv'], $id, $force);

        if (!$analysis) {
            return response()->json([
                'ok' => false,
                'message' => 'Không tìm thấy bài làm hoặc bài kiểm tra chưa công bố đáp án.',
            ], 404);
        }

        if (!empty($analysis['rate_limited'])) {
            return response()->json([
                'ok' => false,
                'rate_limited' => true,
                'limit_reached' => !empty($analysis['limit_reached']),
                'retry_after' => (int)($analysis['retry_after'] ?? 0),
                'message' => $analysis['message'] ?? 'Vui lòng đợi trước khi phân tích lại.',
            ], 429);
        }

        return response()->json([
            'ok' => true,
            'data' => $analysis,
        ]);
    }

    /**
     * Verify student session and resolve base URL.
     *
     * @return array|false
     */
    private function guard(): array|false
    {
        if (!session('is_center_sv') || !session('masv')) {
            return false;
        }

        return [
            'masv' => (string)session('masv'),
            'hvBase' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
        ];
    }
}
