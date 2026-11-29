<?php

namespace App\Handler\Center;

use App\Repository\Center\AiTutorRepository;
use App\Services\Center\AiDocumentRagService;
use App\Services\Center\AiLlmClientService;
use App\Services\Center\AiQuizAnalysisService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class AiTutorHandler
{
    private const CHAT_LIMIT_PER_MINUTE = 10;

    private const CHAT_LIMIT_PER_DAY = 80;

    public function __construct(
        private readonly AiTutorRepository $repository,
        private readonly AiDocumentRagService $ragService,
        private readonly AiLlmClientService $llmClient,
        private readonly AiQuizAnalysisService $quizAnalysisService
    ) {
    }

    /**
     * Prepare workspace view data for the Student AI Tutor page.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return array
     */
    public function getWorkspaceData(string $masv, Request $request): array
    {
        $classes = $this->repository->getStudentClasses($masv);
        $requestedClassId = (int)$request->query('class_id', 0);

        $activeClass = $classes->firstWhere('id', $requestedClassId) ?? $classes->first();
        $activeClassId = $activeClass ? (int)$activeClass->id : null;
        $activeProgramId = ($activeClass && !empty($activeClass->program_id)) ? (int)$activeClass->program_id : null;

        $materials = $activeClassId
            ? $this->repository->getMaterialsForClass($activeClassId, $activeProgramId)
            : collect();

        if ($materials->isNotEmpty()) {
            $this->ragService->ensureMaterialsIndexed($materials);
        }

        $materialIds = $materials->pluck('id')->map(static fn ($id): int => (int)$id)->all();
        $chunkCounts = $this->repository->getChunkCountsByMaterialIds($materialIds);

        $materialsList = $materials->map(static function ($mat) use ($chunkCounts): array {
            $meta = $chunkCounts[(int)$mat->id] ?? ['count' => 0, 'last_indexed_at' => null];

            return [
                'id' => (int)$mat->id,
                'title' => (string)$mat->ten,
                'file_name' => (string)($mat->file_name ?? ''),
                'chunks' => $meta['count'],
            ];
        })->values()->all();

        $conversations = $this->repository->getConversations($masv, $activeClassId);
        $requestedConvId = (int)$request->query('conversation_id', 0);
        $activeConversation = $requestedConvId > 0
            ? $conversations->firstWhere('id', $requestedConvId)
            : $conversations->first();

        $messages = [];

        if ($activeConversation) {
            $messages = $this->formatMessages($this->repository->getMessages((int)$activeConversation->id));
        }

        $llmConfig = $this->llmClient->getEffectiveConfig();
        $requestedAttemptId = (int)$request->query('attempt_id', 0);
        $activeQuizContext = $requestedAttemptId > 0
            ? $this->resolveQuizContextForStudent($masv, $requestedAttemptId)
            : null;

        if ($activeQuizContext && $requestedConvId <= 0) {
            $activeConversation = null;
            $messages = [];
        }

        return [
            'classes' => $classes,
            'activeClass' => $activeClass,
            'materials' => $materialsList,
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'messages' => $messages,
            'suggestedPrompts' => $this->buildSuggestedPrompts($activeClass, $materialsList),
            'prefillPrompt' => trim((string)$request->query('prompt', '')),
            'activeQuizContext' => $activeQuizContext ? [
                'attempt_id' => $activeQuizContext['attempt_id'],
                'quiz_title' => $activeQuizContext['quiz_title'],
                'score' => $activeQuizContext['score'],
                'total_score' => $activeQuizContext['total_score'],
                'wrong_count' => $activeQuizContext['wrong_count'],
                'total_questions' => $activeQuizContext['total_questions'],
            ] : null,
            'llmStatus' => [
                'has_api_key' => $llmConfig['has_api_key'],
                'provider' => $llmConfig['has_api_key'] ? $llmConfig['provider'] : 'local_rag',
                'provider_label' => $llmConfig['has_api_key'] ? $llmConfig['provider_label'] : 'RAG Nội bộ (PDF Giáo trình)',
                'model' => $llmConfig['has_api_key'] ? $llmConfig['model'] : 'centra-rag-engine',
            ],
        ];
    }

    /**
     * Handle a student question with RAG retrieval over class PDFs, optional quiz attempt context, and anti-spam protection.
     *
     * @param string $masv
     * @param string $question
     * @param int|null $classId
     * @param int|null $conversationId
     * @param int|null $attemptId
     *
     * @return array
     */
    public function sendMessage(
        string $masv,
        string $question,
        ?int $classId = null,
        ?int $conversationId = null,
        ?int $attemptId = null
    ): array {
        $minuteKey = 'ai_chat_min:' . $masv;
        $dayKey = 'ai_chat_day:' . $masv;

        if (RateLimiter::tooManyAttempts($minuteKey, self::CHAT_LIMIT_PER_MINUTE)) {
            $retryAfter = RateLimiter::availableIn($minuteKey);

            return [
                'rate_limited' => true,
                'retry_after' => $retryAfter,
                'message' => "Bạn đang gửi câu hỏi hơi nhanh. Vui lòng đợi {$retryAfter} giây rồi hỏi tiếp nhé!",
            ];
        }

        if (RateLimiter::tooManyAttempts($dayKey, self::CHAT_LIMIT_PER_DAY)) {
            return [
                'rate_limited' => true,
                'retry_after' => RateLimiter::availableIn($dayKey),
                'message' => 'Bạn đã sử dụng hết giới hạn ' . self::CHAT_LIMIT_PER_DAY . ' câu hỏi AI trong hôm nay. Hãy quay lại vào ngày mai nhé!',
            ];
        }

        $lock = Cache::lock('ai_chat_lock:' . $masv, 20);

        if (!$lock->get()) {
            return [
                'rate_limited' => true,
                'retry_after' => 3,
                'message' => 'Trợ lý AI đang xử lý câu hỏi trước đó của bạn, vui lòng đợi vài giây nhé!',
            ];
        }

        try {
            $classes = $this->repository->getStudentClasses($masv);

            if ($classId && $classId > 0) {
                $activeClass = $classes->firstWhere('id', $classId);

                if (!$activeClass) {
                    return [
                        'forbidden' => true,
                        'message' => 'Bạn chưa ghi danh vào lớp học này.',
                    ];
                }
            } else {
                $activeClass = $classes->first();
            }

            RateLimiter::hit($minuteKey, 60);
            RateLimiter::hit($dayKey, 86400);

            $resolvedClassId = $activeClass ? (int)$activeClass->id : null;
            $resolvedProgramId = ($activeClass && !empty($activeClass->program_id)) ? (int)$activeClass->program_id : null;
            $className = $activeClass ? (string)$activeClass->ten_lop : 'Centra Edu';

            $conversation = null;

            if ($conversationId && $conversationId > 0) {
                $conversation = $this->repository->findConversation($conversationId, $masv);
            }

            $isNewConversation = false;

            if (!$conversation) {
                $title = mb_strimwidth($question, 0, 72, '...');
                $conversation = $this->repository->createConversation($masv, $resolvedClassId, $title);
                $isNewConversation = true;
            }

            $previousRows = $this->repository->getMessages((int)$conversation->id, 10);
            $userMessage = $this->repository->addMessage((int)$conversation->id, 'user', $question);

            $materials = $resolvedClassId
                ? $this->repository->getMaterialsForClass($resolvedClassId, $resolvedProgramId)
                : collect();

            if ($materials->isNotEmpty()) {
                $this->ragService->ensureMaterialsIndexed($materials);
            }

            $quizContext = ($attemptId && $attemptId > 0)
                ? $this->resolveQuizContextForStudent($masv, $attemptId)
                : null;

            // Prioritize student's real wrong questions for RAG retrieval when reviewing a quiz attempt
            if ($quizContext && '' !== $quizContext['retrieval_query']) {
                $retrievalQuery = $quizContext['retrieval_query'];
            } else {
                $retrievalQuery = $question;

                if (mb_strlen($question, 'UTF-8') < 100 && $previousRows->isNotEmpty()) {
                    $lastUserMsg = $previousRows->where('role', 'user')->last();

                    if ($lastUserMsg) {
                        $retrievalQuery = trim((string)$lastUserMsg->content) . ' ' . $question;
                    }
                }
            }

            $materialIds = $materials->pluck('id')->map(static fn ($id): int => (int)$id)->all();
            $retrievedChunks = $this->ragService->retrieveTopChunks($retrievalQuery, $materialIds, 4);

            // Keep LLM history concise (last 6 messages, capped) to stay fast & within free-tier TPM
            $llmMessages = [];

            foreach ($previousRows->slice(-5) as $row) {
                $text = (string)$row->content;

                if ('assistant' === $row->role && mb_strlen($text, 'UTF-8') > 900) {
                    $text = mb_strimwidth($text, 0, 900, '...');
                }

                $llmMessages[] = [
                    'role' => (string)$row->role,
                    'content' => $text,
                ];
            }

            $llmMessages[] = [
                'role' => 'user',
                'content' => $question,
            ];

            $systemPrompt = $this->ragService->buildTutorSystemPrompt(
                $className,
                $retrievedChunks,
                $quizContext['prompt_block'] ?? null
            );
            $llmResult = $this->llmClient->chat($systemPrompt, $llmMessages);

            $isFallback = !$llmResult['ok'];

            if ($llmResult['ok']) {
                $rawAnswer = $llmResult['content'];
                $providerUsed = $llmResult['provider'];
                $modelUsed = $llmResult['model'];
                $latencyMs = $llmResult['latency_ms'];
            } else {
                $rawAnswer = $this->ragService->buildLocalRagFallbackAnswer($question, $className, $retrievedChunks);
                $providerUsed = 'local_rag';
                $modelUsed = 'centra-rag-engine';
                $latencyMs = $llmResult['latency_ms'];
            }

            $resolved = $this->ragService->resolveGroundedCitations($rawAnswer, $retrievedChunks, $isFallback);
            $answerContent = $resolved['content'];
            $citations = $resolved['citations'];

            $assistantMessage = $this->repository->addMessage(
                (int)$conversation->id,
                'assistant',
                $answerContent,
                $citations,
                $providerUsed,
                $modelUsed,
                $latencyMs
            );

            $newTitle = (!$isNewConversation && 'Cuộc trò chuyện mới' === $conversation->title)
                ? mb_strimwidth($question, 0, 72, '...')
                : null;
            $this->repository->touchConversation((int)$conversation->id, $newTitle);

            return [
                'conversation' => [
                    'id' => (int)$conversation->id,
                    'title' => $newTitle ?? (string)$conversation->title,
                    'center_lhp_id' => $resolvedClassId,
                ],
                'user_message' => $userMessage,
                'assistant_message' => $assistantMessage,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Create a blank conversation for a student in a class.
     *
     * @param string $masv
     * @param int|null $classId
     *
     * @return object
     */
    public function createConversation(string $masv, ?int $classId = null): object
    {
        return $this->repository->createConversation($masv, $classId, 'Cuộc trò chuyện mới');
    }

    /**
     * Fetch a conversation and its messages for a student.
     *
     * @param string $masv
     * @param int $conversationId
     *
     * @return array|null
     */
    public function getConversationMessages(string $masv, int $conversationId): ?array
    {
        $conversation = $this->repository->findConversation($conversationId, $masv);

        if (!$conversation) {
            return null;
        }

        return [
            'conversation' => $conversation,
            'messages' => $this->formatMessages($this->repository->getMessages($conversationId)),
        ];
    }

    /**
     * Delete a student's conversation.
     *
     * @param string $masv
     * @param int $conversationId
     *
     * @return bool
     */
    public function deleteConversation(string $masv, int $conversationId): bool
    {
        return $this->repository->deleteConversation($conversationId, $masv);
    }

    /**
     * Get cached quiz analysis for a student's attempt if available.
     *
     * @param int $attemptId
     *
     * @return array|null
     */
    public function getCachedQuizAnalysis(int $attemptId): ?array
    {
        $record = $this->repository->findQuizAnalysis($attemptId);

        if (!$record) {
            return null;
        }

        return $this->quizAnalysisService->formatStoredAnalysis($record);
    }

    /**
     * Generate or retrieve AI error analysis for a student's submitted quiz attempt with 3-layer anti-spam protection.
     *
     * @param string $masv
     * @param int $attemptId
     * @param bool $forceRegenerate
     *
     * @return array|null
     */
    public function analyzeQuizAttempt(string $masv, int $attemptId, bool $forceRegenerate = false): ?array
    {
        $attemptContext = $this->repository->getQuizAttemptContext($attemptId, $masv);

        if (!$attemptContext || 0 === (int)$attemptContext->publish_grade) {
            return null;
        }

        $existing = $this->repository->findQuizAnalysis($attemptId);

        if (!$forceRegenerate && $existing) {
            return $this->quizAnalysisService->formatStoredAnalysis($existing);
        }

        if ($forceRegenerate && $existing && 'local_rag' !== (string)($existing->provider_used ?? 'local_rag')) {
            $regenCount = (int)($existing->regeneration_count ?? 0);

            if ($regenCount >= AiQuizAnalysisService::MAX_REGENERATIONS) {
                return [
                    'rate_limited' => true,
                    'limit_reached' => true,
                    'retry_after' => 0,
                    'message' => 'Bài làm này đã đạt giới hạn tối đa ' . AiQuizAnalysisService::MAX_REGENERATIONS . ' lượt phân tích lại bằng AI. Bạn có thể bấm "Hỏi thêm Trợ lý AI" để trao đổi sâu hơn từng câu nhé!',
                ];
            }

            if (!empty($existing->updated_at)) {
                $elapsed = Carbon::now()->diffInSeconds(Carbon::parse((string)$existing->updated_at), false);
                $secondsSince = (int)floor(abs(min(0, $elapsed)));

                if ($elapsed <= 0 && $secondsSince < AiQuizAnalysisService::REANALYZE_COOLDOWN_SECONDS) {
                    $waitSeconds = max(1, AiQuizAnalysisService::REANALYZE_COOLDOWN_SECONDS - $secondsSince);

                    return [
                        'rate_limited' => true,
                        'limit_reached' => false,
                        'retry_after' => $waitSeconds,
                        'message' => "Bài làm này vừa được AI phân tích xong. Vui lòng đợi {$waitSeconds} giây trước khi phân tích lại.",
                    ];
                }
            }
        }

        $lock = Cache::lock('ai_quiz_analyze:' . $attemptId, 25);

        if (!$lock->get()) {
            return [
                'rate_limited' => true,
                'limit_reached' => false,
                'retry_after' => 5,
                'message' => 'Hệ thống đang phân tích bài làm của bạn, vui lòng đợi vài giây nhé!',
            ];
        }

        try {
            $questions = $this->repository->getQuizQuestionsWithAnswers((int)$attemptContext->quiz_id);

            return $this->quizAnalysisService->analyzeAttempt($attemptContext, $questions, $forceRegenerate);
        } finally {
            $lock->release();
        }
    }

    /**
     * Resolve quiz attempt mistake context if the attempt belongs to the logged-in student.
     *
     * @param string $masv
     * @param int $attemptId
     *
     * @return array|null
     */
    private function resolveQuizContextForStudent(string $masv, int $attemptId): ?array
    {
        $attemptContext = $this->repository->getQuizAttemptContext($attemptId, $masv);

        if (!$attemptContext || 0 === (int)$attemptContext->publish_grade) {
            return null;
        }

        $questions = $this->repository->getQuizQuestionsWithAnswers((int)$attemptContext->quiz_id);

        return $this->quizAnalysisService->buildAttemptTutorContext($attemptContext, $questions);
    }

    /**
     * Format stored messages with decoded citations.
     *
     * @param iterable $rows
     *
     * @return array
     */
    private function formatMessages(iterable $rows): array
    {
        $formatted = [];

        foreach ($rows as $row) {
            $formatted[] = [
                'id' => (int)$row->id,
                'role' => (string)$row->role,
                'content' => (string)$row->content,
                'citations' => json_decode((string)($row->citations_json ?? '[]'), true) ?: [],
                'provider_used' => (string)($row->provider_used ?? ''),
                'model_used' => (string)($row->model_used ?? ''),
                'latency_ms' => null !== $row->latency_ms ? (int)$row->latency_ms : null,
                'created_at' => $row->created_at ? date('H:i d/m', strtotime((string)$row->created_at)) : '',
            ];
        }

        return $formatted;
    }

    /**
     * Generate tailored starter prompt chips based on the active class.
     *
     * @param object|null $activeClass
     * @param array $materialsList
     *
     * @return array
     */
    private function buildSuggestedPrompts(?object $activeClass, array $materialsList): array
    {
        $className = mb_strtolower((string)($activeClass->ten_lop ?? ''), 'UTF-8');

        if (str_contains($className, 'n3')) {
            return [
                'Phân biệt thể Bị động (受身形), Sai khiến (使役形) và Sai khiến Bị động (使役受身形)?',
                'Khi nào dùng trợ từ に và khi nào dùng を trong câu sai khiến?',
                'Sự khác nhau giữa おかげで và せいで trong đề JLPT N3 là gì?',
                'Giải thích cách phân biệt うちに và あいだに kèm ví dụ dễ nhớ.',
            ];
        }

        if (str_contains($className, 'n5')) {
            return [
                'Phân biệt cách dùng trợ từ は và が trong tiếng Nhật N5?',
                'Khi nào dùng trợ từ に và khi nào dùng で chỉ địa điểm?',
                'Cho ví dụ minh họa đầy đủ 5 trợ từ cốt lõi は・が・を・に・で.',
                'Tóm tắt những lỗi sai trợ từ hay gặp nhất ở trình độ N5.',
            ];
        }

        if (str_contains($className, 'kaiwa') || str_contains($className, 'it')) {
            return [
                'Nguyên tắc Horenso (報連相) trong doanh nghiệp Nhật gồm những gì?',
                'Cho mẫu câu báo cáo tiến độ công việc chuẩn trong Daily Standup.',
                'Khi dự án phát sinh sự cố (trouble), nên báo cáo theo thứ tự nào?',
                'Mẫu câu xin ý kiến cấp trên lịch sự bằng tiếng Nhật công sở.',
            ];
        }

        $firstDoc = $materialsList[0]['title'] ?? 'tài liệu lớp học';

        return [
            "Tóm tắt nội dung trọng tâm của {$firstDoc}.",
            'Giải thích các cấu trúc ngữ pháp dễ nhầm nhất trong lớp này.',
            'Cho mình 3 câu bài tập luyện tập nhanh dựa trên giáo trình lớp.',
            'Mình nên ôn tập theo lộ trình nào để đạt điểm cao bài kiểm tra sắp tới?',
        ];
    }
}
