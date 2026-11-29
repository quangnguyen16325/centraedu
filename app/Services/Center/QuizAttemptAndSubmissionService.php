<?php

namespace App\Services\Center;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class QuizAttemptAndSubmissionService
{
    public const MANUAL_GRADING_TYPES = ['long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE', 'VIDEO', 'essay'];
    public const ALLOWED_AUDIO_EXTENSIONS = ['webm', 'mp3', 'm4a', 'ogg', 'wav'];
    public const ALLOWED_FILE_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        'txt', 'zip', 'rar', '7z',
        'png', 'jpg', 'jpeg', 'gif', 'webp',
    ];
    public const ALLOWED_VIDEO_EXTENSIONS = ['mp4', 'webm', 'mov'];
    public const ALLOWED_MIMES_BY_EXTENSION = [
        'pdf' => ['application/pdf', 'application/x-pdf', 'application/acrobat'],
        'doc' => ['application/msword', 'application/vnd.ms-word', 'application/x-msword'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/x-zip',
        ],
        'xls' => ['application/vnd.ms-excel', 'application/msexcel', 'application/x-msexcel'],
        'xlsx' => [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/x-zip',
        ],
        'ppt' => ['application/vnd.ms-powerpoint', 'application/mspowerpoint', 'application/powerpoint', 'application/x-mspowerpoint'],
        'pptx' => [
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'application/x-zip',
        ],
        'txt' => ['text/plain'],
        'zip' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed', 'multipart/x-zip'],
        'rar' => ['application/x-rar-compressed', 'application/vnd.rar', 'application/x-rar', 'application/rar', 'application/octet-stream'],
        '7z' => ['application/x-7z-compressed', 'application/octet-stream'],
        'png' => ['image/png', 'image/apng', 'image/vnd.mozilla.apng'],
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'webm' => ['audio/webm', 'video/webm'],
        'mp3' => ['audio/mpeg', 'audio/mp3', 'audio/x-mp3', 'audio/x-mpeg', 'audio/x-mpg'],
        'm4a' => ['audio/mp4', 'audio/m4a', 'audio/x-m4a', 'audio/aac'],
        'ogg' => ['audio/ogg', 'application/ogg', 'video/ogg'],
        'wav' => ['audio/wav', 'audio/vnd.wave', 'audio/wave', 'audio/x-wav'],
        'mp4' => ['video/mp4'],
        'mov' => ['video/quicktime'],
    ];
    public const DISALLOWED_SUBMISSION_MIMES = [
        'text/html',
        'text/javascript',
        'application/javascript',
        'application/x-javascript',
        'application/x-php',
        'text/x-php',
        'image/svg+xml',
        'application/x-executable',
        'application/x-msdownload',
        'application/x-sh',
        'application/x-bat',
        'application/x-msdos-program',
    ];
    public const MAX_SUBMISSION_FILE_SIZE = 26214400;

    private const AUDIO_DATA_URI_EXT_MAP = [
        'webm' => 'webm',
        'wav' => 'wav',
        'x-wav' => 'wav',
        'mp3' => 'mp3',
        'mpeg' => 'mp3',
        'ogg' => 'ogg',
        'm4a' => 'm4a',
        'x-m4a' => 'm4a',
        'aac' => 'm4a',
        '3gpp' => 'm4a',
    ];

    /**
     * Get attempts.
     *
     * @param int $quizId
     * @param string|null $masv
     *
     * @return array
     */
    public function getAttempts(int $quizId, ?string $masv = null): array
    {
        $query = DB::table('table_center_quiz_attempt AS a')
            ->join('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->where('a.quiz_id', $quizId)
            ->select('a.*', 'sv.hodem', 'sv.ten');

        if ($masv) {
            $query->where('a.masv', $masv);
        }

        return $query->orderBy('a.submitted_at', 'desc')->get()->toArray();
    }

    /**
     * Get attempt count.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return int
     */
    public function getAttemptCount(int $quizId, string $masv): int
    {
        return DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)->where('masv', $masv)->count();
    }

    /**
     * Start attempt.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return int
     */
    public function startAttempt(int $quizId, string $masv): int
    {
        return DB::table('table_center_quiz_attempt')->insertGetId([
            'quiz_id' => $quizId,
            'masv' => $masv,
            'answers' => json_encode([]),
            'score' => 0,
            'correct_count' => 0,
            'total_questions' => 0,
            'status' => 'in_progress',
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get student quiz attempt by id and student code.
     *
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentAttemptById(int $id, string $masv): ?object
    {
        return DB::table('table_center_quiz_attempt')
            ->where('id', $id)
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Check if quiz attempt is within time limit.
     *
     * @param object $attempt
     *
     * @return bool
     */
    public function isAttemptWithinTimeLimit(object $attempt): bool
    {
        $quiz = $this->getById((int)$attempt->quiz_id);

        if (!$quiz) {
            return false;
        }

        $now = now();

        if ($quiz->end_time && $now->gt(Carbon::parse($quiz->end_time)->addSeconds(120))) {
            return false;
        }

        $duration = (int)($quiz->duration_minutes ?? 0);

        if ($duration > 0) {
            $deadline = Carbon::parse($attempt->started_at)->addMinutes($duration)->addSeconds(120);

            if ($now->gt($deadline)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Process and validate quiz submission answers and files.
     *
     * @param int $quizId
     * @param int $attemptId
     * @param array $answers
     * @param array $files
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function processSubmissionAnswers(int $quizId, int $attemptId, array $answers, array $files): array
    {
        $questions = $this->getQuestions($quizId);
        $questionsById = collect($questions)->keyBy('id');

        foreach ($files as $qid => $file) {
            if (is_array($file) || !$file instanceof UploadedFile) {
                continue;
            }

            if (!$file->isValid()) {
                throw new InvalidArgumentException('Tệp tải lên không hợp lệ hoặc lỗi truyền tải.');
            }

            $question = $questionsById->get($qid);

            if (!$question || !in_array($question->type, ['TAI_FILE', 'GHI_AM', 'VIDEO'], true)) {
                throw new InvalidArgumentException("Câu hỏi #{$qid} không nhận tệp tải lên.");
            }

            if ($file->getSize() > self::MAX_SUBMISSION_FILE_SIZE) {
                throw new InvalidArgumentException('Dung lượng tệp vượt quá giới hạn 25MB.');
            }

            $ext = strtolower($file->getClientOriginalExtension());
            $mime = strtolower((string)($file->getMimeType() ?: $file->getClientMimeType()));

            $this->validateQuestionUploadFile($question->type, $ext, $mime);

            $path = $file->store('quiz/submissions', 'r2');
            $answers[$qid] = Storage::disk('r2')->url($path);
        }

        foreach ($answers as $qid => $content) {
            if (!is_string($content) || !str_starts_with($content, 'data:audio/')) {
                continue;
            }

            $question = $questionsById->get($qid);

            if (!$question || 'GHI_AM' !== $question->type) {
                throw new InvalidArgumentException("Câu hỏi #{$qid} không nhận dữ liệu ghi âm.");
            }

            $answers[$qid] = $this->storeAudioDataUri($attemptId, (int)$qid, $content);
        }

        foreach ($questions as $q) {
            if (in_array($q->type, ['TAI_FILE', 'GHI_AM', 'VIDEO'], true)) {
                $val = $answers[$q->id] ?? null;

                if ($val && !is_array($val) && !str_starts_with($val, 'http')) {
                    unset($answers[$q->id]);
                }
            }
        }

        return $answers;
    }

    /**
     * Submit attempt.
     *
     * @param int $attemptId
     * @param array $submittedAnswers
     *
     * @return object
     */
    public function submitAttempt(int $attemptId, array $submittedAnswers): object
    {
        $attempt = DB::table('table_center_quiz_attempt')->where('id', $attemptId)->first();

        if (!$attempt) {
            abort(404);
        }

        if ('in_progress' !== $attempt->status) {
            return (object)[
                'score' => (float)($attempt->score ?? 0),
                'correct' => (int)($attempt->correct_count ?? 0),
                'total' => (int)($attempt->total_questions ?? 0),
                'has_essay' => false,
                'essay_count' => 0,
                'mc_count' => (int)($attempt->total_questions ?? 0),
            ];
        }

        $quiz = DB::table('table_center_quiz')->find($attempt->quiz_id);
        $questions = $this->getQuestions($attempt->quiz_id);

        $correctCount = 0;
        $totalQuestions = count($questions);

        $totalMcPointsBase = 0;
        $earnedMcPointsBase = 0;
        $hasEssay = false;
        $essayCount = 0;

        foreach ($questions as $q) {
            $isEssay = in_array($q->type, self::MANUAL_GRADING_TYPES);

            if ($isEssay) {
                $hasEssay = true;
                $essayCount++;
                continue;
            }

            $totalMcPointsBase += $q->points;
            $selected = $submittedAnswers[$q->id] ?? null;

            if (null === $selected) {
                continue;
            }

            $isCorrect = false;

            if ('matching' === $q->type) {
                $matchOk = true;

                if (!is_array($selected)) {
                    $matchOk = false;
                } else {
                    foreach ($q->answers as $a) {
                        if (!isset($selected[$a->id]) || (int)$selected[$a->id] !== $a->id) {
                            $matchOk = false;
                            break;
                        }
                    }
                }

                if ($matchOk) {
                    $isCorrect = true;
                }
            } elseif ('short_answer' === $q->type) {
                $val = trim(mb_strtolower($selected));

                foreach ($q->answers as $a) {
                    if (1 === (int)$a->is_correct && trim(mb_strtolower($a->content)) === $val) {
                        $isCorrect = true;
                        break;
                    }
                }
            } elseif (in_array($q->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'])) {
                $isCorrect = $this->gradeFillInBlanks($q, $selected);
            } elseif ('VUNG_NONG' === $q->type) {
                $isCorrect = $this->gradeHotspot($q, $selected);
            } else {
                $selectedIds = is_array($selected) ? $selected : [$selected];
                $correctIds = [];

                foreach ($q->answers as $a) {
                    if (1 === (int)$a->is_correct) {
                        $correctIds[] = $a->id;
                    }
                }
                $selectedInts = array_map('intval', $selectedIds);
                sort($selectedInts);
                sort($correctIds);

                if (!empty($correctIds) && $selectedInts === $correctIds) {
                    $isCorrect = true;
                }
            }

            if ($isCorrect) {
                $correctCount++;
                $earnedMcPointsBase += $q->points;
            }
        }

        $mcScoreInScale = $totalMcPointsBase > 0
            ? ($earnedMcPointsBase / $totalMcPointsBase) * $quiz->multiple_choice_score
            : 0;

        $finalScore = $mcScoreInScale;
        $gradingStatus = $hasEssay ? 'pending_essay' : 'fully_graded';

        DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->where('status', 'in_progress')
            ->update([
            'answers' => json_encode($submittedAnswers),
            'score' => $finalScore,
            'mc_score_earned' => $mcScoreInScale,
            'essay_score_earned' => 0,
            'correct_count' => $correctCount,
            'total_questions' => $totalQuestions,
            'status' => 'submitted',
            'grading_status' => $gradingStatus,
            'submitted_at' => now(),
            'updated_at' => now(),
        ]);

        return (object)[
            'score' => $finalScore,
            'correct' => $correctCount,
            'total' => $totalQuestions,
            'has_essay' => $hasEssay,
            'essay_count' => $essayCount,
            'mc_count' => $totalQuestions - $essayCount,
        ];
    }

    /**
     * Get attempt by id.
     *
     * @param int $id
     * @return object|null
     */
    public function getAttemptById(int $id): ?object
    {
        return DB::table('table_center_quiz_attempt AS a')
            ->join('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->join('table_center_quiz AS q', 'a.quiz_id', '=', 'q.id')
            ->where('a.id', $id)
            ->select('a.*', 'sv.hodem', 'sv.ten', 'q.title as quiz_title', 'q.multiple_choice_score', 'q.essay_score', 'q.total_score', 'q.center_lhp_id AS quiz_center_lhp_id')
            ->first();
    }

    /**
     * Grade hotspot.
     *
     * @param object $q
     * @param mixed $selected
     *
     * @return bool
     */
    private function gradeHotspot($q, $selected): bool
    {
        $options = json_decode($q->options_json, true);
        $coords = $options['coords'] ?? [];

        if (empty($coords) && !empty($options['coords_text'])) {
            $coords = $this->parseHotspotCoordinates((string)$options['coords_text']);
        }

        if (isset($coords['x'], $coords['y'])) {
            $coords = [$coords];
        }

        if (is_array($selected) && isset($selected['x'], $selected['y'])) {
            foreach ($coords as $c) {
                if (sqrt(pow($selected['x'] - $c['x'], 2) + pow($selected['y'] - $c['y'], 2)) <= ($c['r'] ?? 20)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Parse stored hotspot coordinates into normalized regions.
     *
     * @param string $coordinates
     *
     * @return array
     */
    private function parseHotspotCoordinates(string $coordinates): array
    {
        if (!preg_match_all(
            '/x\s*=\s*(-?\d+(?:\.\d+)?)\s*,\s*y\s*=\s*(-?\d+(?:\.\d+)?)(?:\s*,\s*r\s*=\s*(\d+(?:\.\d+)?))?/i',
            $coordinates,
            $matches,
            PREG_SET_ORDER
        )) {
            return [];
        }

        return array_map(fn (array $match): array => [
            'x' => (float)$match[1],
            'y' => (float)$match[2],
            'r' => isset($match[3]) && '' !== $match[3] ? (float)$match[3] : 20.0,
        ], $matches);
    }

    /**
     * Grade fill in blanks.
     *
     * @param object $q
     * @param mixed $selected
     *
     * @return bool
     */
    private function gradeFillInBlanks($q, $selected): bool
    {
        if (!is_array($selected)) {
            return false;
        }

        $options = json_decode($q->options_json, true);
        $blanks = $options['blanks'] ?? [];

        if (empty($blanks)) {
            $extracted = $options['extracted_answers'] ?? [];

            if (count($extracted) > 0) {
                foreach ($extracted as $idx => $correct) {
                    $bid = 'b_' . $idx;

                    if (trim(mb_strtolower($selected[$bid] ?? '')) !== trim(mb_strtolower($correct))) {
                        return false;
                    }
                }

                return true;
            } elseif (preg_match_all('/\[([^\]]+)\]/', $q->content, $matches)) {
                foreach ($matches[1] as $idx => $inner) {
                    $bid = 'b_' . $idx;
                    $submitted = trim(mb_strtolower($selected[$bid] ?? ''));
                    $correct = '';

                    if (str_contains($inner, '|')) {
                        $parts = explode('|', $inner);

                        foreach ($parts as $p) {
                            if (str_starts_with(trim($p), '*')) {
                                $correct = trim(substr(trim($p), 1));
                                break;
                            }
                        }
                    } else {
                        $correct = trim($inner);
                    }

                    if ($submitted !== trim(mb_strtolower($correct))) {
                        return false;
                    }
                }

                return true;
            }
        } else {
            foreach ($blanks as $b) {
                if (trim(mb_strtolower($selected[$b['id']] ?? '')) !== trim(mb_strtolower($b['correct'] ?? ''))) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    /**
     * Store base64 audio data URI to R2 storage.
     *
     * @param int $attemptId
     * @param int $qid
     * @param string $content
     *
     * @throws InvalidArgumentException
     *
     * @return string
     */
    private function storeAudioDataUri(int $attemptId, int $qid, string $content): string
    {
        if (1 !== preg_match('/^data:audio\/([a-zA-Z0-9\-_]+);base64,/', $content, $m)) {
            throw new InvalidArgumentException('Dữ liệu ghi âm không đúng định dạng base64.');
        }

        $subType = strtolower($m[1]);

        if (!isset(self::AUDIO_DATA_URI_EXT_MAP[$subType])) {
            throw new InvalidArgumentException('Định dạng ghi âm không được hỗ trợ (chỉ chấp nhận webm, mp3, m4a, ogg, wav).');
        }

        $ext = self::AUDIO_DATA_URI_EXT_MAP[$subType];
        $payload = substr($content, strpos($content, ',') + 1);
        $data = base64_decode($payload, true);

        if (false === $data) {
            throw new InvalidArgumentException('Dữ liệu ghi âm không hợp lệ.');
        }

        if (strlen($data) > self::MAX_SUBMISSION_FILE_SIZE) {
            throw new InvalidArgumentException('Dung lượng tệp ghi âm vượt quá giới hạn 25MB.');
        }

        $path = "quiz/submissions/audio_{$attemptId}_{$qid}.{$ext}";
        Storage::disk('r2')->put($path, $data);

        return Storage::disk('r2')->url($path);
    }

    /**
     * Validate uploaded file by question type.
     *
     * @param string $questionType
     * @param string $ext
     * @param string $mime
     *
     * @throws InvalidArgumentException
     *
     * @return void
     */
    private function validateQuestionUploadFile(string $questionType, string $ext, string $mime): void
    {
        if (in_array($mime, self::DISALLOWED_SUBMISSION_MIMES, true)) {
            throw new InvalidArgumentException('Loại tệp không được phép tải lên.');
        }

        if ('GHI_AM' === $questionType) {
            if (!in_array($ext, self::ALLOWED_AUDIO_EXTENSIONS, true)) {
                throw new InvalidArgumentException('Tệp ghi âm chỉ chấp nhận các định dạng: webm, mp3, m4a, ogg, wav.');
            }

            $expectedMimes = self::ALLOWED_MIMES_BY_EXTENSION[$ext] ?? [];

            if (!in_array($mime, $expectedMimes, true)) {
                throw new InvalidArgumentException('Định dạng MIME không khớp với tệp âm thanh được tải lên.');
            }
        } elseif ('TAI_FILE' === $questionType) {
            $allowed = array_merge(self::ALLOWED_FILE_EXTENSIONS, self::ALLOWED_AUDIO_EXTENSIONS);

            if (!in_array($ext, $allowed, true)) {
                throw new InvalidArgumentException('Định dạng tệp không được hỗ trợ.');
            }

            $expectedMimes = self::ALLOWED_MIMES_BY_EXTENSION[$ext] ?? [];

            if (!in_array($mime, $expectedMimes, true)) {
                throw new InvalidArgumentException('Định dạng MIME không hợp lệ đối với tệp tải lên.');
            }
        } elseif ('VIDEO' === $questionType) {
            if (!in_array($ext, self::ALLOWED_VIDEO_EXTENSIONS, true)) {
                throw new InvalidArgumentException('Tệp video chỉ chấp nhận các định dạng: mp4, webm, mov.');
            }

            $expectedMimes = self::ALLOWED_MIMES_BY_EXTENSION[$ext] ?? [];

            if (!in_array($mime, $expectedMimes, true)) {
                throw new InvalidArgumentException('Định dạng MIME không khớp với tệp video được tải lên.');
            }
        }
    }

    /**
     * Get by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    private function getById(int $id): ?object
    {
        return DB::table('table_center_quiz AS q')
            ->leftJoin('table_center_lophocphan AS clhp', 'q.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_monhoc AS mh', 'q.hocphan_id', '=', 'mh.id')
            ->leftJoin('table_center_baigiang AS bg', 'q.baigiang_id', '=', 'bg.id')
            ->leftJoin('table_giangvien AS gv', 'clhp.id_gv', '=', 'gv.id')
            ->where('q.id', $id)
            ->select('q.*', 'clhp.ten_lop', 'clhp.ma_lop', 'mh.ten_monhoc',
                'bg.ten AS ten_baigiang',
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ten_gv"))
            ->first();
    }

    /**
     * Get questions.
     *
     * @param int $quizId
     *
     * @return Collection
     */
    private function getQuestions(int $quizId): Collection
    {
        $questions = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->orderBy('sort_order')
            ->get();

        $ids = $questions->pluck('id')->toArray();
        $answers = DB::table('table_center_quiz_answer')
            ->whereIn('question_id', $ids)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('question_id');

        foreach ($questions as $q) {
            $q->answers = $answers->get($q->id) ?? collect();
        }

        return $questions;
    }
}
