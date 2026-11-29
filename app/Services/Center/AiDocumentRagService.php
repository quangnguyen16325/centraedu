<?php

namespace App\Services\Center;

use App\Repository\Center\AiTutorRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AiDocumentRagService
{
    private const STOP_WORDS = [
        'la', 'gi', 'cua', 'va', 'trong', 'cho', 'voi', 'cac', 'nhung', 'mot', 'khi', 'nao',
        'hay', 'khong', 'duoc', 'tai', 'sao', 'nhu', 'the', 've', 'toi', 'ban', 'em', 'thay',
        'co', 'bai', 'hoc', 'lop', 'giai', 'thich', 'giup', 'voi', 'xin', 'hoi', 'phan', 'biet',
        'how', 'what', 'why', 'the', 'and', 'for', 'with',
    ];

    public function __construct(
        private readonly AiTutorRepository $repository
    ) {
    }

    /**
     * Extract text from a PDF material and index its chunks in the database.
     *
     * @param object $material
     *
     * @return array
     */
    public function indexMaterial(object $material): array
    {
        $absolutePath = $this->resolveMaterialAbsolutePath($material);
        $rawText = '';

        if (null !== $absolutePath && is_file($absolutePath)) {
            $rawText = $this->extractPdfText($absolutePath);
        }

        if ('' === $rawText) {
            $fallbackParts = array_filter([
                trim((string)($material->ten ?? '')),
                trim((string)($material->mo_ta ?? '')),
            ]);
            $rawText = implode("\n\n", $fallbackParts);
        }

        $segments = $this->chunkDocumentText($rawText, (string)($material->ten ?? 'Tài liệu học tập'));
        $now = Carbon::now();
        $rows = [];

        foreach ($segments as $idx => $segment) {
            $content = trim($segment['content']);

            if ('' === $content) {
                continue;
            }

            $rows[] = [
                'tailieu_id' => (int)$material->id,
                'program_id' => !empty($material->program_id) ? (int)$material->program_id : null,
                'document_title' => mb_strimwidth((string)($material->ten ?? 'Tài liệu'), 0, 250, '...'),
                'file_name' => (string)($material->file_name ?? ''),
                'chunk_index' => $idx,
                'section_heading' => '' !== $segment['heading'] ? mb_strimwidth($segment['heading'], 0, 240, '...') : null,
                'content' => $content,
                'content_normalized' => $this->normalizeForSearch($segment['heading'] . ' ' . $content),
                'token_estimate' => max(1, (int)ceil(mb_strlen($content, 'UTF-8') / 4)),
                'content_hash' => hash('sha256', $content),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $count = $this->repository->replaceDocumentChunks((int)$material->id, $rows);

        return [
            'tailieu_id' => (int)$material->id,
            'title' => (string)($material->ten ?? ''),
            'chunks_indexed' => $count,
            'used_pdf_file' => null !== $absolutePath && is_file($absolutePath),
        ];
    }

    /**
     * Ensure all provided materials are indexed before retrieval.
     *
     * @param Collection $materials
     *
     * @return void
     */
    public function ensureMaterialsIndexed(Collection $materials): void
    {
        if ($materials->isEmpty()) {
            return;
        }

        $ids = $materials->pluck('id')->map(static fn ($id): int => (int)$id)->all();
        $counts = $this->repository->getChunkCountsByMaterialIds($ids);

        foreach ($materials as $material) {
            $materialId = (int)$material->id;

            if (($counts[$materialId]['count'] ?? 0) === 0) {
                $this->indexMaterial($material);
            }
        }
    }

    /**
     * Retrieve the most relevant document chunks for a query using hybrid BM25-style scoring.
     *
     * @param string $query
     * @param array $tailieuIds
     * @param int $topK
     *
     * @return array
     */
    public function retrieveTopChunks(string $query, array $tailieuIds, int $topK = 4): array
    {
        $chunks = $this->repository->getChunksByMaterialIds($tailieuIds);

        if ($chunks->isEmpty()) {
            return [];
        }

        $normalizedQuery = $this->normalizeForSearch($query);
        $queryTokens = $this->tokenize($normalizedQuery);
        $totalDocs = max(1, $chunks->count());

        $docFreq = [];

        foreach ($queryTokens as $token) {
            $docFreq[$token] = 0;

            foreach ($chunks as $chunk) {
                if ($this->countTokenOccurrences((string)$chunk->content_normalized, $token) > 0) {
                    $docFreq[$token]++;
                }
            }
        }

        $scored = [];

        foreach ($chunks as $chunk) {
            $haystack = (string)$chunk->content_normalized;
            $titleNorm = $this->normalizeForSearch((string)$chunk->document_title . ' ' . (string)($chunk->section_heading ?? ''));
            $score = 0.0;
            $matchedTerms = 0;

            if ('' !== $normalizedQuery && mb_strlen($normalizedQuery, 'UTF-8') >= 4 && str_contains($haystack, $normalizedQuery)) {
                $score += 6.0;
            }

            foreach ($queryTokens as $token) {
                $df = $docFreq[$token] ?? 0;

                if (0 === $df) {
                    continue;
                }

                $tf = $this->countTokenOccurrences($haystack, $token);
                $titleTf = $this->countTokenOccurrences($titleNorm, $token);

                if ($tf > 0 || $titleTf > 0) {
                    $matchedTerms++;
                    $idf = log(($totalDocs + 1) / ($df + 0.5)) + 1.0;
                    $tfWeight = ($tf * 1.8) / ($tf + 1.2);
                    $score += $idf * ($tfWeight + ($titleTf > 0 ? 1.15 : 0.0));
                }
            }

            if (count($queryTokens) > 1 && $matchedTerms > 1) {
                $score += ($matchedTerms / count($queryTokens)) * 2.0;
            }

            $scored[] = [
                'chunk_id' => (int)$chunk->id,
                'tailieu_id' => (int)$chunk->tailieu_id,
                'title' => (string)$chunk->document_title,
                'file_name' => (string)($chunk->file_name ?? ''),
                'section' => (string)($chunk->section_heading ?? ''),
                'content' => (string)$chunk->content,
                'snippet' => mb_strimwidth((string)$chunk->content, 0, 220, '...'),
                'score' => round($score, 2),
            ];
        }

        usort($scored, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);

        $relevant = array_values(array_filter($scored, static fn (array $item): bool => $item['score'] > 0));

        if (empty($relevant)) {
            return array_slice($scored, 0, min(2, $topK));
        }

        return array_slice($relevant, 0, $topK);
    }

    /**
     * Build a grounded RAG system prompt embedding retrieved PDF context and optional student quiz attempt context.
     *
     * @param string $className
     * @param array $retrievedChunks
     * @param string|null $quizAttemptContextBlock
     *
     * @return string
     */
    public function buildTutorSystemPrompt(
        string $className,
        array $retrievedChunks,
        ?string $quizAttemptContextBlock = null
    ): string {
        $contextLines = [];

        foreach ($retrievedChunks as $idx => $chunk) {
            $sourceNo = $idx + 1;
            $heading = ('' !== $chunk['section'] && $chunk['section'] !== $chunk['title']) ? ' — ' . $chunk['section'] : '';
            $contextLines[] = "[{$sourceNo}] {$chunk['title']}{$heading}:\n{$chunk['content']}";
        }

        $contextBlock = !empty($contextLines)
            ? implode("\n\n", $contextLines)
            : 'Chưa có đoạn trích PDF khớp trực tiếp; hãy hỗ trợ học viên theo kiến thức chuẩn của lớp học và nhắc học viên kiểm tra thêm giáo trình.';

        $sections = [
            "Bạn là Trợ lý AI Học tập (Centra AI Tutor) của Học viện Centra Edu, đang hỗ trợ học viên trong lớp: {$className}.",
            'Nguyên tắc trả lời:',
            '1. Ưu tiên tuyệt đối kiến thức từ các đoạn tài liệu giáo trình [1], [2]... của lớp được cung cấp bên dưới.',
            '2. Trả lời rõ ràng bằng tiếng Việt, dùng cấu trúc gạch đầu dòng, bảng so sánh hoặc ví dụ tiếng Nhật (kèm nghĩa tiếng Việt) dễ hiểu.',
            '3. Đối chiếu CHÍNH XÁC tuyệt đối công thức chia động từ và trợ từ tiếng Nhật từ giáo trình (ví dụ: Nhóm 1 thể sai khiến là cột a + seru, Nhóm 2 là bỏ ru + saseru; thể sai khiến bị động rút gọn Nhóm 1 là cột a + sareru, không được tự gõ nhầm đuôi chia). Kiểm tra kỹ tiêu đề cột bảng để không mâu thuẫn với ví dụ.',
            '4. Khi sử dụng thông tin từ nguồn nào, hãy gắn thẻ trích dẫn ngắn [1], [2]... (không viết chữ "Nguồn") ngay cuối câu hoặc mệnh đề liên quan — chỉ trích dẫn những nguồn bạn thực sự dùng.',
            '5. Không bịa đặt nội dung hoặc số nguồn ngoài danh sách; nếu câu hỏi chỉ là lời chào hoặc hoàn toàn nằm ngoài tài liệu, trả lời tự nhiên và không gắn thẻ [1].',
        ];

        if (null !== $quizAttemptContextBlock && '' !== trim($quizAttemptContextBlock)) {
            $sections[] = "=== NGỮ CẢNH BÀI LÀM QUIZ THỰC TẾ CỦA HỌC VIÊN ===\n{$quizAttemptContextBlock}";
            $sections[] = '6. Khi học viên hỏi về bài làm Quiz ở trên, hãy tập trung phân tích ĐÚNG các câu học viên thực sự làm sai (đối chiếu phương án học viên đã chọn với đáp án đúng), ghi nhận ngắn gọn phần học viên đã làm đúng, KHÔNG lan man sang phần học viên không sai, và trích dẫn đúng các mục giáo trình [1], [2]... tương ứng.';
        }

        $sections[] = "=== NGỮ CẢNH TÀI LIỆU LỚP HỌC (RAG) ===\n{$contextBlock}";

        return implode("\n\n", $sections);
    }

    /**
     * Filter and sequentially renumber grounded citations based on which retrieved chunks the LLM actually cited.
     *
     * @param string $answerContent
     * @param array $retrievedChunks
     * @param bool $isFallbackMode
     *
     * @return array
     */
    public function resolveGroundedCitations(
        string $answerContent,
        array $retrievedChunks,
        bool $isFallbackMode = false
    ): array {
        if (empty($retrievedChunks)) {
            return [
                'content' => $answerContent,
                'citations' => [],
            ];
        }

        $maxIdx = count($retrievedChunks);

        // Normalize forms like [Nguồn 1], 【1】, 【Nguồn 1, 2】, [1, 2] into individual [1] [2] tokens
        $normalized = (string)preg_replace_callback(
            '/[\[\【](?:Nguồn\s*)?(\d+(?:\s*[,、]\s*(?:Nguồn\s*)?\d+)*)[\]\】]/iu',
            static function (array $matches) use ($maxIdx): string {
                preg_match_all('/\d+/', $matches[1], $nums);
                $tokens = [];

                foreach ($nums[0] as $numStr) {
                    $num = (int)$numStr;

                    if ($num >= 1 && $num <= $maxIdx) {
                        $tokens[] = "[{$num}]";
                    }
                }

                return !empty($tokens) ? implode('', $tokens) : $matches[0];
            },
            $answerContent
        );

        // Collect unique cited chunk indices in order of appearance
        $citedOrder = [];

        if (preg_match_all('/\[(\d+)\]/', $normalized, $found)) {
            foreach ($found[1] as $numStr) {
                $num = (int)$numStr;

                if ($num >= 1 && $num <= $maxIdx && !isset($citedOrder[$num])) {
                    $citedOrder[$num] = count($citedOrder) + 1;
                }
            }
        }

        $citations = [];

        if (!empty($citedOrder)) {
            // Remap [oldNum] -> [newSequentialNum] without collisions using placeholder
            $remapped = (string)preg_replace_callback(
                '/\[(\d+)\]/',
                static function (array $m) use ($citedOrder): string {
                    $old = (int)$m[1];

                    return isset($citedOrder[$old]) ? '[' . $citedOrder[$old] . ']' : $m[0];
                },
                $normalized
            );

            foreach ($citedOrder as $oldNum => $newNum) {
                $chunk = $retrievedChunks[$oldNum - 1];
                $citations[] = $this->formatCitationPayload($chunk, $newNum);
            }

            return [
                'content' => $remapped,
                'citations' => $citations,
            ];
        }

        // If LLM did not emit explicit [N] markers:
        // - Greetings / out-of-PDF questions now score ~0 with whole-word BM25 -> zero noisy cards.
        // - Strongly grounded PDF questions (score >= 8.0) where LLM built a table without [1] still show matched references.
        $minScore = $isFallbackMode ? 0.0 : 10.5;
        $strongMatches = array_values(array_filter(
            $retrievedChunks,
            static fn (array $chunk): bool => (float)($chunk['score'] ?? 0) >= $minScore
        ));

        foreach (array_slice($strongMatches, 0, 3) as $idx => $chunk) {
            $citations[] = $this->formatCitationPayload($chunk, $idx + 1);
        }

        return [
            'content' => $normalized,
            'citations' => $citations,
        ];
    }

    /**
     * Synthesize a clean grounded fallback response directly from retrieved PDF chunks when no external API key is configured.
     *
     * @param string $question
     * @param string $className
     * @param array $retrievedChunks
     * @param string|null $fallbackReason
     *
     * @return string
     */
    public function buildLocalRagFallbackAnswer(
        string $question,
        string $className,
        array $retrievedChunks,
        ?string $fallbackReason = null
    ): string {
        if (empty($retrievedChunks)) {
            return "Trong giáo trình của lớp **{$className}** hiện chưa có đoạn nội dung nào khớp trực tiếp với câu hỏi *\"{$question}\"*.\n\nBạn hãy thử chọn đúng lớp học ở cột bên trái hoặc hỏi cụ thể hơn theo tên mẫu ngữ pháp / bài học nhé!";
        }

        $lines = [
            "Dựa trên giáo trình của lớp **{$className}**, dưới đây là phần kiến thức liên quan trực tiếp nhất tới câu hỏi của bạn:",
            '',
        ];

        foreach ($retrievedChunks as $idx => $chunk) {
            $sourceNo = $idx + 1;
            $heading = ('' !== $chunk['section'] && $chunk['section'] !== $chunk['title']) ? $chunk['section'] : $chunk['title'];
            $lines[] = "### [{$sourceNo}] {$heading}";
            $lines[] = $chunk['content'];
            $lines[] = '';
        }

        $lines[] = '---';
        $lines[] = 'Bạn có thể hỏi thêm về ví dụ đặt câu, cách phân biệt lỗi sai hay gặp, hoặc chuyển sang mục **Quiz** để luyện tập củng cố kiến thức này nhé!';

        return implode("\n", $lines);
    }

    /**
     * Normalize Vietnamese and multilingual text for accurate lexical matching.
     *
     * @param string $text
     *
     * @return string
     */
    public function normalizeForSearch(string $text): string
    {
        $lower = mb_strtolower($text, 'UTF-8');
        $asciiMap = [
            'à' => 'a', 'á' => 'a', 'ạ' => 'a', 'ả' => 'a', 'ã' => 'a',
            'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ậ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a',
            'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ặ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a',
            'è' => 'e', 'é' => 'e', 'ẹ' => 'e', 'ẻ' => 'e', 'ẽ' => 'e',
            'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ệ' => 'e', 'ể' => 'e', 'ễ' => 'e',
            'ì' => 'i', 'í' => 'i', 'ị' => 'i', 'ỉ' => 'i', 'ĩ' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ọ' => 'o', 'ỏ' => 'o', 'õ' => 'o',
            'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ộ' => 'o', 'ổ' => 'o', 'ỗ' => 'o',
            'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ợ' => 'o', 'ở' => 'o', 'ỡ' => 'o',
            'ù' => 'u', 'ú' => 'u', 'ụ' => 'u', 'ủ' => 'u', 'ũ' => 'u',
            'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ự' => 'u', 'ử' => 'u', 'ữ' => 'u',
            'ỳ' => 'y', 'ý' => 'y', 'ỵ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y',
            'đ' => 'd',
        ];
        $unaccented = strtr($lower, $asciiMap);

        return trim((string)preg_replace('/\s+/u', ' ', $unaccented));
    }

    /**
     * Resolve local filesystem path for a material record.
     *
     * @param object $material
     *
     * @return string|null
     */
    private function resolveMaterialAbsolutePath(object $material): ?string
    {
        $filePath = trim((string)($material->file_path ?? ''));

        if ('' === $filePath || filter_var($filePath, FILTER_VALIDATE_URL)) {
            return null;
        }

        $relative = ltrim($filePath, '/');
        $candidates = [
            public_path($relative),
            storage_path('app/public/' . preg_replace('#^storage/#', '', $relative)),
            base_path($relative),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Extract text from a PDF file using pdftotext.
     *
     * @param string $absolutePath
     *
     * @return string
     */
    private function extractPdfText(string $absolutePath): string
    {
        if (!function_exists('shell_exec')) {
            return '';
        }

        $cmd = 'pdftotext -enc UTF-8 ' . escapeshellarg($absolutePath) . ' - 2>/dev/null';
        $output = shell_exec($cmd);

        if (!is_string($output)) {
            return '';
        }

        $cleaned = str_replace(["\r\n", "\r", "\f"], ["\n", "\n", "\n\n"], $output);
        $cleaned = (string)preg_replace("/\n{3,}/", "\n\n", $cleaned);

        return trim($cleaned);
    }

    /**
     * Format a retrieved chunk into a clean NotebookLM-style citation payload.
     *
     * @param array $chunk
     * @param int $index
     *
     * @return array
     */
    private function formatCitationPayload(array $chunk, int $index): array
    {
        return [
            'index' => $index,
            'tailieu_id' => $chunk['tailieu_id'],
            'title' => $chunk['title'],
            'section' => $chunk['section'],
            'snippet' => $chunk['snippet'],
            'full_text' => mb_strimwidth((string)($chunk['content'] ?? $chunk['snippet']), 0, 950, '...'),
            'score' => $chunk['score'],
        ];
    }

    /**
     * Split extracted PDF text into semantic chunks preserving numbered section headings.
     *
     * @param string $text
     * @param string $fallbackHeading
     *
     * @return array
     */
    private function chunkDocumentText(string $text, string $fallbackHeading): array
    {
        $rawLines = preg_split("/\r?\n/", trim($text)) ?: [];
        $chunks = [];
        $currentHeading = $fallbackHeading;
        $buffer = '';
        $normalizedFallback = $this->normalizeForSearch($fallbackHeading);

        foreach ($rawLines as $rawLine) {
            $line = trim((string)preg_replace('/\s+/u', ' ', $rawLine));

            if ('' === $line) {
                continue;
            }

            // Skip PDF cover/footer boilerplate lines
            if (preg_match('/^(học viện đào tạo thông minh centra edu|centra edu smart learning academy|tài liệu lưu hành nội bộ)/iu', $line)) {
                continue;
            }

            // Skip top uppercase cover banner lines like "GIÁO TRÌNH JLPT N5 — TỔNG HỢP..."
            if (mb_strlen($line, 'UTF-8') <= 130 && mb_strtoupper($line, 'UTF-8') === $line && preg_match('/^(giáo trình|tài liệu|chương trình|bài giảng)/iu', $line)) {
                continue;
            }

            // Detect numbered or titled section headings on their own line
            if (preg_match('/^(\d+\.\s+|Bài\s+\d+[:.\s]|Chương\s+\d+[:.\s]|Phần\s+\d+[:.\s]|Mục\s+\d+[:.\s])/iu', $line) && mb_strlen($line, 'UTF-8') <= 140) {
                if (mb_strlen($buffer, 'UTF-8') >= 50) {
                    $chunks[] = ['heading' => $currentHeading, 'content' => trim($buffer)];
                }
                $buffer = '';
                $currentHeading = $line;
                continue;
            }

            // Skip duplicate bare document title line
            if ('' === $buffer && $this->normalizeForSearch($line) === $normalizedFallback) {
                continue;
            }

            if ('' !== $buffer && (mb_strlen($buffer, 'UTF-8') + mb_strlen($line, 'UTF-8')) > 780) {
                $chunks[] = ['heading' => $currentHeading, 'content' => trim($buffer)];
                $buffer = $line;
            } else {
                $buffer = '' === $buffer ? $line : ($buffer . ' ' . $line);
            }
        }

        if (mb_strlen(trim($buffer), 'UTF-8') >= 30 || (empty($chunks) && '' !== trim($buffer))) {
            $chunks[] = ['heading' => $currentHeading, 'content' => trim($buffer)];
        }

        return $chunks;
    }

    /**
     * Count token occurrences using word boundaries for Latin text and substring matching for Japanese/CJK.
     *
     * @param string $haystack
     * @param string $token
     *
     * @return int
     */
    private function countTokenOccurrences(string $haystack, string $token): int
    {
        if ('' === $haystack || '' === $token) {
            return 0;
        }

        if (preg_match('/[\x{3040}-\x{30FF}\x{4E00}-\x{9FFF}]/u', $token)) {
            return substr_count($haystack, $token);
        }

        $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($token, '/') . '(?![\p{L}\p{N}])/u';
        $matches = preg_match_all($pattern, $haystack);

        return false === $matches ? 0 : (int)$matches;
    }

    /**
     * Tokenize normalized search text into meaningful keywords and Japanese segments.
     *
     * @param string $normalized
     *
     * @return array
     */
    private function tokenize(string $normalized): array
    {
        $rawTokens = preg_split('/[^\p{L}\p{N}]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = [];

        foreach ($rawTokens as $token) {
            $len = mb_strlen($token, 'UTF-8');

            if ($len < 2 && !preg_match('/[\x{3040}-\x{30FF}\x{4E00}-\x{9FFF}]/u', $token)) {
                continue;
            }

            if (in_array($token, self::STOP_WORDS, true)) {
                continue;
            }

            $tokens[$token] = $token;
        }

        return array_values($tokens);
    }
}
