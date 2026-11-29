<?php

namespace App\Services\Center;

use App\Repository\Center\AiTutorRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AiQuizAnalysisService
{
    public const REANALYZE_COOLDOWN_SECONDS = 180;

    public const MAX_REGENERATIONS = 2;

    private const MANUAL_TYPES = ['long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE', 'VIDEO'];

    public function __construct(
        private readonly AiTutorRepository $repository,
        private readonly AiDocumentRagService $ragService,
        private readonly AiLlmClientService $llmClient
    ) {
    }

    /**
     * Build structured quiz-mistake context for grounding the Student AI Tutor chat.
     *
     * @param object $attemptContext
     * @param Collection $questions
     *
     * @return array
     */
    public function buildAttemptTutorContext(object $attemptContext, Collection $questions): array
    {
        $submittedAnswers = json_decode((string)$attemptContext->answers, true) ?: [];
        $wrongItems = $this->extractWrongQuestions($questions, $submittedAnswers);
        $totalQuestions = $questions->count();
        $wrongCount = count($wrongItems);
        $correctCount = max(0, $totalQuestions - $wrongCount);

        $wrongNumbers = array_column($wrongItems, 'number');
        $correctItems = [];

        foreach ($questions as $idx => $q) {
            $num = $idx + 1;

            if (!in_array($num, $wrongNumbers, true)) {
                $correctItems[] = "Câu {$num}: " . mb_strimwidth(trim((string)$q->content), 0, 90, '...');
            }
        }

        $promptLines = [
            sprintf(
                'Bài kiểm tra: %s | Điểm số: %s / %s | Đúng %d/%d câu, Sai %d câu.',
                (string)$attemptContext->quiz_title,
                number_format((float)$attemptContext->score, 2),
                number_format((float)$attemptContext->quiz_total_score, 2),
                $correctCount,
                $totalQuestions,
                $wrongCount
            ),
        ];

        $retrievalParts = [];

        if (!empty($wrongItems)) {
            $promptLines[] = 'Danh sách các câu học viên LÀM SAI (trọng tâm cần ôn):';

            foreach ($wrongItems as $item) {
                $promptLines[] = sprintf(
                    '- Câu %d: %s | Học viên chọn SAI: "%s" | Đáp án ĐÚNG: "%s"%s',
                    $item['number'],
                    $item['question'],
                    $item['student_answer'],
                    $item['correct_answer'],
                    '' !== $item['explanation'] ? ' | Ghi chú đáp án: ' . $item['explanation'] : ''
                );
                $retrievalParts[] = $item['question'];
                $retrievalParts[] = $item['explanation'];
            }
        } else {
            $promptLines[] = 'Học viên đã làm ĐÚNG toàn bộ các câu trắc nghiệm trong bài này.';
        }

        if (!empty($correctItems)) {
            $promptLines[] = 'Các câu học viên ĐÃ LÀM ĐÚNG (không cần liệt kê vào danh sách lỗi sai): ' . implode('; ', $correctItems);
        }

        return [
            'attempt_id' => (int)$attemptContext->id,
            'quiz_title' => (string)$attemptContext->quiz_title,
            'score' => (float)$attemptContext->score,
            'total_score' => (float)$attemptContext->quiz_total_score,
            'wrong_count' => $wrongCount,
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions,
            'wrong_items' => $wrongItems,
            'retrieval_query' => trim(implode(' ', $retrievalParts)),
            'prompt_block' => implode("\n", $promptLines),
        ];
    }

    /**
     * Analyze a student's submitted quiz attempt and diagnose mistakes using AI + class PDFs.
     *
     * @param object $attemptContext
     * @param Collection $questions
     * @param bool $forceRegenerate
     *
     * @return array
     */
    public function analyzeAttempt(object $attemptContext, Collection $questions, bool $forceRegenerate = false): array
    {
        $existing = $this->repository->findQuizAnalysis((int)$attemptContext->id);

        if (!$forceRegenerate && $existing) {
            return $this->formatStoredAnalysis($existing);
        }

        $nextRegenCount = 0;

        if ($existing) {
            $prevCount = (int)($existing->regeneration_count ?? 0);
            $wasFallback = 'local_rag' === (string)($existing->provider_used ?? 'local_rag');
            $nextRegenCount = ($forceRegenerate && !$wasFallback) ? ($prevCount + 1) : $prevCount;
        }

        $submittedAnswers = json_decode((string)$attemptContext->answers, true) ?: [];
        $wrongItems = $this->extractWrongQuestions($questions, $submittedAnswers);
        $totalQuestions = $questions->count();
        $wrongCount = count($wrongItems);

        $recommendedDocs = $this->findRecommendedClassDocs($attemptContext, $wrongItems);

        if (0 === $wrongCount) {
            $stored = $this->repository->upsertQuizAnalysis([
                'attempt_id' => (int)$attemptContext->id,
                'quiz_id' => (int)$attemptContext->quiz_id,
                'masv' => (string)$attemptContext->masv,
                'wrong_count' => 0,
                'total_questions' => $totalQuestions,
                'summary_markdown' => 'Xuất sắc! Bạn đã trả lời chính xác toàn bộ câu hỏi trắc nghiệm trong bài kiểm tra này. Hãy tiếp tục duy trì phong độ và ôn tập nâng cao trong giáo trình lớp học.',
                'weak_topics' => [],
                'question_feedback' => [],
                'recommended_docs' => $recommendedDocs,
                'provider_used' => 'local_rag',
                'model_used' => 'centra-quiz-coach',
                'regeneration_count' => $nextRegenCount,
            ]);

            return $this->formatStoredAnalysis($stored);
        }

        $llmAnalysis = $this->requestLlmDiagnosis($attemptContext, $wrongItems, $recommendedDocs);

        if (null !== $llmAnalysis) {
            $stored = $this->repository->upsertQuizAnalysis([
                'attempt_id' => (int)$attemptContext->id,
                'quiz_id' => (int)$attemptContext->quiz_id,
                'masv' => (string)$attemptContext->masv,
                'wrong_count' => $wrongCount,
                'total_questions' => $totalQuestions,
                'summary_markdown' => $llmAnalysis['summary'],
                'weak_topics' => $llmAnalysis['weak_topics'],
                'question_feedback' => $llmAnalysis['question_feedback'],
                'recommended_docs' => $recommendedDocs,
                'provider_used' => $llmAnalysis['provider'],
                'model_used' => $llmAnalysis['model'],
                'regeneration_count' => $nextRegenCount,
            ]);

            return $this->formatStoredAnalysis($stored);
        }

        $fallback = $this->buildDeterministicDiagnosis($attemptContext, $wrongItems, $recommendedDocs);
        $stored = $this->repository->upsertQuizAnalysis([
            'attempt_id' => (int)$attemptContext->id,
            'quiz_id' => (int)$attemptContext->quiz_id,
            'masv' => (string)$attemptContext->masv,
            'wrong_count' => $wrongCount,
            'total_questions' => $totalQuestions,
            'summary_markdown' => $fallback['summary'],
            'weak_topics' => $fallback['weak_topics'],
            'question_feedback' => $fallback['question_feedback'],
            'recommended_docs' => $recommendedDocs,
            'provider_used' => 'local_rag',
            'model_used' => 'centra-quiz-coach',
            'regeneration_count' => $existing ? (int)($existing->regeneration_count ?? 0) : 0,
        ]);

        return $this->formatStoredAnalysis($stored);
    }

    /**
     * Format a persisted analysis record for JSON/Blade rendering with anti-spam metadata.
     *
     * @param object $record
     *
     * @return array
     */
    public function formatStoredAnalysis(object $record): array
    {
        $regenCount = (int)($record->regeneration_count ?? 0);
        $regenerationsLeft = max(0, self::MAX_REGENERATIONS - $regenCount);
        $providerUsed = (string)($record->provider_used ?? 'local_rag');
        $cooldownRemaining = 0;

        if ('local_rag' !== $providerUsed && !empty($record->updated_at)) {
            $elapsed = Carbon::now()->diffInSeconds(Carbon::parse((string)$record->updated_at), false);
            $secondsSince = (int)floor(abs(min(0, $elapsed)));

            if ($elapsed <= 0 && $secondsSince < self::REANALYZE_COOLDOWN_SECONDS) {
                $cooldownRemaining = max(1, self::REANALYZE_COOLDOWN_SECONDS - $secondsSince);
            }
        }

        return [
            'attempt_id' => (int)$record->attempt_id,
            'wrong_count' => (int)$record->wrong_count,
            'total_questions' => (int)$record->total_questions,
            'summary' => (string)$record->summary_markdown,
            'weak_topics' => json_decode((string)$record->weak_topics_json, true) ?: [],
            'question_feedback' => json_decode((string)$record->question_feedback_json, true) ?: [],
            'recommended_docs' => json_decode((string)$record->recommended_docs_json, true) ?: [],
            'provider_used' => $providerUsed,
            'model_used' => (string)($record->model_used ?? 'centra-quiz-coach'),
            'regeneration_count' => $regenCount,
            'regenerations_left' => $regenerationsLeft,
            'max_regenerations' => self::MAX_REGENERATIONS,
            'cooldown_remaining' => $cooldownRemaining,
            'limit_reached' => $regenerationsLeft <= 0 && 'local_rag' !== $providerUsed,
            'updated_at' => (string)$record->updated_at,
        ];
    }

    /**
     * Identify all incorrectly answered auto-graded questions.
     *
     * @param Collection $questions
     * @param array $submittedAnswers
     *
     * @return array
     */
    private function extractWrongQuestions(Collection $questions, array $submittedAnswers): array
    {
        $wrong = [];

        foreach ($questions as $index => $q) {
            if (in_array((string)$q->type, self::MANUAL_TYPES, true)) {
                continue;
            }

            if (!in_array((string)$q->type, ['single', 'true_false', 'multiple', 'multiple_choice'], true)) {
                continue;
            }

            $submitted = $submittedAnswers[$q->id] ?? null;
            $correctAnswers = $q->answers->filter(static fn ($a): bool => (bool)$a->is_correct);
            $correctIds = $correctAnswers->pluck('id')->map(static fn ($id): int => (int)$id)->sort()->values()->all();

            if (is_array($submitted)) {
                $pickedIds = array_map('intval', $submitted);
                sort($pickedIds);
                $isCorrect = $pickedIds === $correctIds;
            } else {
                $pickedIds = null !== $submitted && '' !== $submitted ? [(int)$submitted] : [];
                $isCorrect = !empty($pickedIds) && in_array($pickedIds[0], $correctIds, true);
            }

            if ($isCorrect) {
                continue;
            }

            $pickedText = $q->answers
                ->whereIn('id', $pickedIds)
                ->pluck('content')
                ->implode(', ');
            $correctText = $correctAnswers->pluck('content')->implode(', ');

            $wrong[] = [
                'number' => $index + 1,
                'question_id' => (int)$q->id,
                'question' => trim((string)$q->content),
                'student_answer' => '' !== $pickedText ? $pickedText : '(Chưa chọn đáp án)',
                'correct_answer' => $correctText,
                'explanation' => trim((string)($q->explanation ?? '')),
            ];
        }

        return $wrong;
    }

    /**
     * Find class PDF sections related to the student's wrong questions via RAG.
     *
     * @param object $attemptContext
     * @param array $wrongItems
     *
     * @return array
     */
    private function findRecommendedClassDocs(object $attemptContext, array $wrongItems): array
    {
        $classId = (int)($attemptContext->center_lhp_id ?? 0);
        $programId = !empty($attemptContext->program_id) ? (int)$attemptContext->program_id : null;

        if ($classId <= 0 && !$programId) {
            return [];
        }

        $materials = $this->repository->getMaterialsForClass($classId, $programId);

        if ($materials->isEmpty()) {
            return [];
        }

        $this->ragService->ensureMaterialsIndexed($materials);
        $tailieuIds = $materials->pluck('id')->map(static fn ($id): int => (int)$id)->all();

        $queryParts = [(string)($attemptContext->quiz_title ?? '')];

        foreach ($wrongItems as $item) {
            $queryParts[] = $item['question'];
            $queryParts[] = $item['explanation'];
        }

        $chunks = $this->ragService->retrieveTopChunks(implode(' ', $queryParts), $tailieuIds, 3);

        return array_map(static fn (array $chunk): array => [
            'tailieu_id' => $chunk['tailieu_id'],
            'title' => $chunk['title'],
            'section' => $chunk['section'],
            'snippet' => $chunk['snippet'],
            'score' => $chunk['score'],
        ], $chunks);
    }

    /**
     * Ask the configured LLM for structured JSON error analysis.
     *
     * @param object $attemptContext
     * @param array $wrongItems
     * @param array $recommendedDocs
     *
     * @return array|null
     */
    private function requestLlmDiagnosis(object $attemptContext, array $wrongItems, array $recommendedDocs): ?array
    {
        $cfg = $this->llmClient->getEffectiveConfig();

        if (!$cfg['has_api_key']) {
            return null;
        }

        $systemPrompt = implode("\n", [
            'Bạn là giảng viên AI chấm chữa bài của Học viện Centra Edu.',
            'Hãy phân tích các câu làm sai của học viên bằng tiếng Việt thật rõ ràng, sư phạm và chính xác tuyệt đối về ngữ pháp tiếng Nhật (đối chiếu kỹ đuôi chia như Nhóm 1 thể sai khiến: cột a + seru, Nhóm 2: bỏ ru + saseru; thể sai khiến bị động rút gọn Nhóm 1: cột a + sareru).',
            'Chỉ trả về JSON hợp lệ đúng cấu trúc sau (không bọc markdown ```):',
            '{"summary":"Nhận xét tổng quan 2-3 câu về lỗi sai chính và hướng cải thiện","weak_topics":["Chủ điểm 1","Chủ điểm 2"],"question_feedback":[{"number":1,"reason":"Giải thích vì sao đáp án học viên chọn bị sai và vì sao đáp án đúng là chính xác","tip":"Mẹo ghi nhớ nhanh 1 câu"}]}',
        ]);

        $userPayload = [
            'quiz_title' => (string)$attemptContext->quiz_title,
            'score' => (float)$attemptContext->score . '/' . (float)$attemptContext->quiz_total_score,
            'wrong_questions' => $wrongItems,
            'class_pdf_references' => array_map(static fn (array $d): string => $d['title'] . ('' !== $d['section'] ? ' - ' . $d['section'] : '') . ': ' . $d['snippet'], $recommendedDocs),
        ];

        $response = $this->llmClient->chat(
            $systemPrompt,
            [['role' => 'user', 'content' => json_encode($userPayload, JSON_UNESCAPED_UNICODE)]],
            ['json_mode' => true, 'temperature' => 0.25, 'max_tokens' => 2400]
        );

        if (!$response['ok']) {
            return null;
        }

        $decoded = $this->parseJsonFromLlm($response['content']);

        if (!is_array($decoded) || empty($decoded['summary'])) {
            return null;
        }

        $feedbackByNum = [];

        foreach ((array)($decoded['question_feedback'] ?? []) as $fb) {
            $num = (int)($fb['number'] ?? 0);

            if ($num > 0) {
                $feedbackByNum[$num] = $fb;
            }
        }

        $mergedFeedback = [];

        foreach ($wrongItems as $item) {
            $aiItem = $feedbackByNum[$item['number']] ?? null;
            $mergedFeedback[] = [
                'number' => $item['number'],
                'question' => $item['question'],
                'student_answer' => $item['student_answer'],
                'correct_answer' => $item['correct_answer'],
                'reason' => trim((string)($aiItem['reason'] ?? '')) ?: ($item['explanation'] ?: 'Cần đối chiếu lại cấu trúc ngữ pháp của câu hỏi với đáp án đúng.'),
                'tip' => trim((string)($aiItem['tip'] ?? '')) ?: 'Ghi chú lại mẫu câu này vào sổ tay và đặt thêm 2 câu ví dụ tương tự.',
            ];
        }

        return [
            'summary' => trim((string)$decoded['summary']),
            'weak_topics' => array_values(array_filter(array_map('strval', (array)($decoded['weak_topics'] ?? [])))),
            'question_feedback' => $mergedFeedback,
            'provider' => $response['provider'],
            'model' => $response['model'],
        ];
    }

    /**
     * Build a structured deterministic diagnosis when running in local RAG mode.
     *
     * @param object $attemptContext
     * @param array $wrongItems
     * @param array $recommendedDocs
     *
     * @return array
     */
    private function buildDeterministicDiagnosis(object $attemptContext, array $wrongItems, array $recommendedDocs): array
    {
        $weakTopics = [];
        $questionFeedback = [];

        foreach ($wrongItems as $item) {
            $combined = mb_strtolower($item['question'] . ' ' . $item['explanation'], 'UTF-8');

            if (str_contains($combined, 'bị động') && str_contains($combined, 'sai khiến')) {
                $weakTopics['Thể Sai khiến Bị động (使役受身形)'] = true;
            } elseif (str_contains($combined, 'bị động')) {
                $weakTopics['Thể Bị động & Bị động phiền toái (受身形)'] = true;
            } elseif (str_contains($combined, 'sai khiến')) {
                $weakTopics['Thể Sai khiến & Trợ từ に/を (使役形)'] = true;
            } elseif (str_contains($combined, 'trợ từ')) {
                $weakTopics['Hệ thống trợ từ cơ bản (は・が・を・に・で)'] = true;
            } elseif (str_contains($combined, 'おかげで') || str_contains($combined, 'せいで')) {
                $weakTopics['Cấu trúc nguyên nhân おかげで / せいで'] = true;
            } elseif (str_contains($combined, 'うちに')) {
                $weakTopics['Cấu trúc thời gian うちに / あいだに'] = true;
            }

            $reason = '' !== $item['explanation']
                ? $item['explanation']
                : "Bạn đã chọn \"{$item['student_answer']}\", tuy nhiên đáp án chính xác phải là \"{$item['correct_answer']}\".";

            $tip = 'So sánh kỹ dấu hiệu trợ từ và ngữ cảnh trong câu để tránh nhầm giữa các dạng chia gần giống nhau.';

            if (str_contains($combined, 'bị động') && !str_contains($combined, 'sai khiến')) {
                $tip = 'Thấy mẫu "N に + V" mang sắc thái bị tác động hoặc gặp phiền toái (như 雨に降られる) thì chia sang thể Bị động (-られる), không dùng thể Sai khiến (-させる).';
            } elseif (str_contains($combined, 'sai khiến bị động')) {
                $tip = 'Động từ nhóm 1 khi chia Sai khiến Bị động thường rút gọn thành cột a + される (vd: 飲む → 飲まされる).';
            } elseif (str_contains($combined, 'sai khiến')) {
                $tip = 'Trong câu Sai khiến có sẵn tân ngữ đi với を, người bị sai khiến luôn đi với trợ từ に (tránh lặp 2 trợ từ を).';
            }

            $questionFeedback[] = [
                'number' => $item['number'],
                'question' => $item['question'],
                'student_answer' => $item['student_answer'],
                'correct_answer' => $item['correct_answer'],
                'reason' => $reason,
                'tip' => $tip,
            ];
        }

        if (empty($weakTopics)) {
            $weakTopics['Ngữ pháp trọng tâm của bài kiểm tra'] = true;
        }

        $topicList = array_keys($weakTopics);
        $wrongCount = count($wrongItems);
        $docHint = !empty($recommendedDocs)
            ? ' Hệ thống đã đối chiếu và gợi ý sẵn các mục giáo trình PDF liên quan ngay bên dưới để bạn ôn lại nhanh.'
            : '';

        $summary = sprintf(
            'Bạn còn nhầm lẫn ở %d câu hỏi, tập trung vào nhóm kiến thức: %s. Hãy xem kỹ phân tích từng câu bên dưới và ôn lại quy tắc chia động từ / trợ từ trước khi làm lại bài.%s',
            $wrongCount,
            implode(', ', $topicList),
            $docHint
        );

        return [
            'summary' => $summary,
            'weak_topics' => $topicList,
            'question_feedback' => $questionFeedback,
        ];
    }

    /**
     * Safely extract and decode a JSON object from LLM text output.
     *
     * @param string $content
     *
     * @return array|null
     */
    private function parseJsonFromLlm(string $content): ?array
    {
        $trimmed = trim($content);
        $trimmed = (string)preg_replace('/^```(?:json)?\s*/i', '', $trimmed);
        $trimmed = (string)preg_replace('/\s*```$/', '', $trimmed);

        $decoded = json_decode($trimmed, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($trimmed, '{');
        $end = strrpos($trimmed, '}');

        if (false !== $start && false !== $end && $end > $start) {
            $slice = substr($trimmed, $start, $end - $start + 1);
            $decoded = json_decode($slice, true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }
}
