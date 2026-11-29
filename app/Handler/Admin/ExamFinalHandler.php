<?php

namespace App\Handler\Admin;

use App\Entity\Exam\ExamSchema;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use ZipArchive;

class ExamFinalHandler
{
    /**
     * Load course list with question bank counts, final exam counts, and curriculum filters.
     *
     * @param string $search
     * @param mixed $khungId
     *
     * @return array
     */
    public function getIndexData(string $search, $khungId): array
    {
        $query = DB::table('table_hocphan')
            ->select('table_hocphan.id', 'table_hocphan.mahocphan', 'table_hocphan.tenhocphan', 'table_hocphan.sotc as soTC');

        $selectedKhung = null;

        if ($khungId) {
            $query->join('table_khungchuongtrinh_hocphan as kthp', 'kthp.id_hocphan', '=', 'table_hocphan.id')
                ->where('kthp.id_khung', $khungId)
                ->addSelect('kthp.hocky as hocky')
                ->orderBy('kthp.hocky', 'asc');
            $selectedKhung = DB::table('table_khungchuongtrinh')->where('id', $khungId)->first();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('table_hocphan.tenhocphan', 'LIKE', "%{$search}%")
                    ->orWhere('table_hocphan.mahocphan', 'LIKE', "%{$search}%");
            });
        }

        if (!$khungId) {
            $query->orderBy('table_hocphan.tenhocphan', 'asc');
        }

        $dshp = $query->get();
        $hpIds = $dshp->pluck('id')->toArray();

        $qbCounts = [];

        if (!empty($hpIds)) {
            $qbCounts = DB::table('table_question_bank')
                ->whereIn('hocphan_id', $hpIds)
                ->selectRaw('hocphan_id, COUNT(*) as cnt')
                ->groupBy('hocphan_id')
                ->pluck('cnt', 'hocphan_id')
                ->toArray();
        }

        $examCounts = [];

        if (!empty($hpIds)) {
            $examCounts = DB::table('table_exam_final')
                ->whereIn('hocphan_id', $hpIds)
                ->selectRaw('hocphan_id, COUNT(*) as cnt')
                ->groupBy('hocphan_id')
                ->pluck('cnt', 'hocphan_id')
                ->toArray();
        }

        $allKhung = DB::table('table_khungchuongtrinh')
            ->whereNull('deleted_at')
            ->whereNotIn('id', function ($q) {
                $q->select('isKhungnangcao')
                    ->from('table_khungchuongtrinh')
                    ->where('isKhungnangcao', '!=', 0)
                    ->whereNull('deleted_at');
            })
            ->orderBy('tenkhungchuongtrinh')
            ->select('id', 'tenkhungchuongtrinh')
            ->get();

        return compact('dshp', 'qbCounts', 'examCounts', 'search', 'khungId', 'allKhung', 'selectedKhung');
    }

    /**
     * Load question bank, syllabus chapters, CLOs, exams, sessions, and class sections for a course.
     *
     * @param int $hocphanId
     *
     * @return array|null
     */
    public function getDetailData(int $hocphanId): ?array
    {
        $hocphan = DB::table('table_hocphan')
            ->where('id', $hocphanId)
            ->select('id', 'mahocphan', 'tenhocphan', 'sotc')
            ->first();

        if (!$hocphan) {
            return null;
        }

        $questions = DB::table('table_question_bank as qb')
            ->leftJoin('table_hocphan_noidung as nd', 'qb.noidung_id', '=', 'nd.id')
            ->where('qb.hocphan_id', $hocphanId)
            ->select('qb.*', 'nd.noidung_chuong', 'nd.buoi')
            ->orderBy('qb.noidung_id')
            ->orderBy('qb.difficulty')
            ->get();

        $totalQ = $questions->count();
        $qByDifficulty = $questions->groupBy('difficulty');
        $qByChapter = $questions->groupBy('noidung_id');

        $chapters = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $hocphanId)
            ->orderBy('buoi')
            ->get();

        $clos = DB::table('table_chuandaura_monhoc')
            ->where('id_hocphan', $hocphanId)
            ->orderBy('stt')
            ->get();

        $exams = DB::table('table_exam_final')
            ->where('hocphan_id', $hocphanId)
            ->orderBy('created_at', 'desc')
            ->get();

        $examIds = $exams->pluck('id')->toArray();
        $sessions = collect();

        if (!empty($examIds)) {
            $sessions = DB::table('table_exam_final_session as s')
                ->leftJoin('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
                ->leftJoin('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
                ->whereIn('s.exam_final_id', $examIds)
                ->select('s.*', 'lhp.tenlop', 'e.title as exam_title')
                ->orderBy('s.start_time', 'desc')
                ->get();
        }

        $examQuestionCounts = [];

        if (!empty($examIds)) {
            $examQuestionCounts = DB::table('table_exam_final_question')
                ->whereIn('exam_final_id', $examIds)
                ->selectRaw('exam_final_id, COUNT(*) as cnt, SUM(score) as total_score')
                ->groupBy('exam_final_id')
                ->get()
                ->keyBy('exam_final_id')
                ->toArray();
        }

        $qInventory = DB::table('table_question_bank')
            ->where('hocphan_id', $hocphanId)
            ->selectRaw('noidung_id, clo_id, difficulty, COUNT(*) as cnt')
            ->groupBy('noidung_id', 'clo_id', 'difficulty')
            ->get();

        $lhpList = DB::table('table_lophocphan')
            ->where('id_hocphan', $hocphanId)
            ->select('id', 'tenlop')
            ->orderBy('id', 'desc')
            ->get();

        return compact(
            'hocphan',
            'questions',
            'totalQ',
            'qByDifficulty',
            'qByChapter',
            'chapters',
            'clos',
            'exams',
            'sessions',
            'examQuestionCounts',
            'qInventory',
            'lhpList'
        );
    }

    /**
     * Store a new question in the course question bank.
     *
     * @param int $hocphanId
     * @param array $data
     * @param string|null $createdBy
     *
     * @return void
     */
    public function storeQuestion(int $hocphanId, array $data, ?string $createdBy): void
    {
        $type = $data['question_type'] ?? 'multiple_choice';
        $options = null;

        if ('essay' !== $type) {
            $optTexts = $data['option_text'] ?? [];
            $correctIdx = $data['correct_option'] ?? 0;
            $opts = [];

            foreach ($optTexts as $index => $txt) {
                if ('' !== trim((string)$txt)) {
                    $opts[] = [
                        'text' => $txt,
                        'is_correct' => ($index == $correctIdx),
                    ];
                }
            }

            $options = json_encode($opts);
        }

        DB::table('table_question_bank')->insert([
            'hocphan_id' => $hocphanId,
            'noidung_id' => !empty($data['noidung_id']) ? $data['noidung_id'] : null,
            'clo_id' => !empty($data['clo_id']) ? $data['clo_id'] : null,
            'question_type' => $type,
            'difficulty' => $data['difficulty'] ?? 1,
            'question_text' => $data['question_text'] ?? null,
            'options' => $options,
            'correct_answer' => $data['correct_answer'] ?? null,
            'explanation' => $data['explanation'] ?? null,
            'default_score' => $data['default_score'] ?? 1,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete a question from the bank and return its course ID.
     *
     * @param int $questionId
     *
     * @return int|null
     */
    public function deleteQuestion(int $questionId): ?int
    {
        $question = DB::table('table_question_bank')->where('id', $questionId)->first();

        if (!$question) {
            return null;
        }

        $hocphanId = (int)$question->hocphan_id;
        DB::table('table_question_bank')->where('id', $questionId)->delete();

        return $hocphanId;
    }

    /**
     * Import questions from a CSV file path into a course question bank.
     *
     * @param int $hocphanId
     * @param string $pathname
     * @param string|null $createdBy
     *
     * @return int
     */
    public function importCsvQuestions(int $hocphanId, string $pathname, ?string $createdBy): int
    {
        $handle = fopen($pathname, 'r');
        fgetcsv($handle);
        $imported = 0;

        $chapters = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $hocphanId)
            ->pluck('id', 'buoi')
            ->toArray();

        while ($row = fgetcsv($handle)) {
            if (count($row) < 7) {
                continue;
            }

            [$qText, $qType, $optA, $optB, $optC, $optD, $correct, $diff, $chapter, $clo] =
                array_pad($row, 10, null);

            $type = match (strtolower(trim((string)($qType ?? 'MCQ')))) {
                'tf', 'true_false' => 'true_false',
                'essay' => 'essay',
                default => 'multiple_choice',
            };

            $options = null;

            if ('essay' !== $type) {
                $corr = strtoupper(trim((string)($correct ?? 'A')));
                $options = json_encode([
                    ['text' => $optA ?? '', 'is_correct' => 'A' === $corr],
                    ['text' => $optB ?? '', 'is_correct' => 'B' === $corr],
                    ['text' => $optC ?? '', 'is_correct' => 'C' === $corr],
                    ['text' => $optD ?? '', 'is_correct' => 'D' === $corr],
                ]);
            }

            $noidungId = $chapters[(int)$chapter] ?? null;

            DB::table('table_question_bank')->insert([
                'hocphan_id' => $hocphanId,
                'noidung_id' => $noidungId,
                'question_type' => $type,
                'difficulty' => (int)($diff ?? 1),
                'question_text' => $qText,
                'options' => $options,
                'correct_answer' => 'essay' === $type ? ($correct ?? '') : null,
                'default_score' => 1,
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $imported++;
        }

        fclose($handle);

        return $imported;
    }

    /**
     * Create a final exam from selected question bank IDs.
     *
     * @param int $hocphanId
     * @param array $data
     * @param bool $shuffleQuestions
     * @param bool $shuffleOptions
     * @param string|null $createdBy
     *
     * @return int
     */
    public function createExamFromQuestions(
        int $hocphanId,
        array $data,
        bool $shuffleQuestions,
        bool $shuffleOptions,
        ?string $createdBy
    ): int {
        $examId = DB::table('table_exam_final')->insertGetId([
            'hocphan_id' => $hocphanId,
            'title' => $data['title'] ?? 'Đề thi kết thúc HP',
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'total_score' => $data['total_score'] ?? 10,
            'pass_score' => $data['pass_score'] ?? 5,
            'shuffle_questions' => $shuffleQuestions,
            'shuffle_options' => $shuffleOptions,
            'status' => 'draft',
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $questionIds = $data['question_ids'] ?? [];
        $score = $data['question_score'] ?? 1;
        $now = now();
        $rows = [];

        foreach ($questionIds as $index => $qId) {
            $rows[] = [
                'exam_final_id' => $examId,
                'question_bank_id' => $qId,
                'score' => $score,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            DB::table('table_exam_final_question')->insert($chunk);
        }

        return count($questionIds);
    }

    /**
     * Save exam matrix rows for an existing or newly created draft exam.
     *
     * @param int $hocphanId
     * @param array $data
     * @param bool $shuffleQuestions
     * @param bool $shuffleOptions
     * @param string|null $createdBy
     *
     * @return void
     */
    public function saveMatrix(
        int $hocphanId,
        array $data,
        bool $shuffleQuestions,
        bool $shuffleOptions,
        ?string $createdBy
    ): void {
        $examId = $data['exam_final_id'] ?? null;

        if (!$examId) {
            $examId = DB::table('table_exam_final')->insertGetId([
                'hocphan_id' => $hocphanId,
                'title' => $data['title'] ?? 'Đề thi auto ' . date('d/m/Y'),
                'duration_minutes' => $data['duration_minutes'] ?? 60,
                'total_score' => $data['total_score'] ?? 10,
                'pass_score' => $data['pass_score'] ?? 5,
                'shuffle_questions' => $shuffleQuestions,
                'shuffle_options' => $shuffleOptions,
                'status' => 'draft',
                'created_by' => $createdBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('table_exam_final_matrix')->where('exam_final_id', $examId)->delete();

        $matrixInsert = $this->buildMatrixRows((int)$examId, $data['matrix'] ?? []);

        if (!empty($matrixInsert)) {
            DB::table('table_exam_final_matrix')->insert($matrixInsert);
        }
    }

    /**
     * Auto-generate a final exam by sampling random questions according to a matrix.
     *
     * @param int $hocphanId
     * @param array $data
     * @param bool $shuffleQuestions
     * @param bool $shuffleOptions
     * @param string|null $createdBy
     *
     * @return array
     */
    public function autoGenerateExam(
        int $hocphanId,
        array $data,
        bool $shuffleQuestions,
        bool $shuffleOptions,
        ?string $createdBy
    ): array {
        $title = $data['title'] ?? 'Đề thi tự động ' . date('d/m/Y H:i');
        $duration = $data['duration_minutes'] ?? 60;
        $totalScore = $data['total_score'] ?? 10;
        $passScore = $data['pass_score'] ?? 5;
        $matrixRows = $data['matrix'] ?? [];

        $selectedQIds = [];
        $errors = [];

        foreach ($matrixRows as $row) {
            $count = (int)($row['question_count'] ?? 0);

            if ($count <= 0) {
                continue;
            }

            $query = DB::table('table_question_bank')->where('hocphan_id', $hocphanId);

            if (!empty($row['noidung_id'])) {
                $query->where('noidung_id', $row['noidung_id']);
            }

            if (!empty($row['clo_id'])) {
                $query->where('clo_id', $row['clo_id']);
            }

            if (!empty($row['difficulty'])) {
                $query->where('difficulty', $row['difficulty']);
            }

            if (!empty($selectedQIds)) {
                $query->whereNotIn('id', $selectedQIds);
            }

            $available = $query->inRandomOrder()->limit($count)->pluck('id')->toArray();

            if (count($available) < $count) {
                $label = 'Chương ' . ($row['noidung_id'] ?? '?') . ' / CLO ' . ($row['clo_id'] ?? '?') . ' / Độ khó ' . ($row['difficulty'] ?? '?');
                $errors[] = "{$label}: cần {$count} câu, chỉ có " . count($available);
            }

            $selectedQIds = array_merge($selectedQIds, $available);
        }

        if (empty($selectedQIds)) {
            return [
                'ok' => false,
                'message' => 'Không tìm đủ câu hỏi phù hợp ma trận! ' . implode('; ', $errors),
            ];
        }

        $examId = DB::table('table_exam_final')->insertGetId([
            'hocphan_id' => $hocphanId,
            'title' => $title,
            'duration_minutes' => $duration,
            'total_score' => $totalScore,
            'pass_score' => $passScore,
            'shuffle_questions' => $shuffleQuestions,
            'shuffle_options' => $shuffleOptions,
            'status' => 'draft',
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $matrixInsert = $this->buildMatrixRows($examId, $matrixRows);

        if (!empty($matrixInsert)) {
            DB::table('table_exam_final_matrix')->insert($matrixInsert);
        }

        $scorePerQ = round($totalScore / count($selectedQIds), 2);
        $now = now();
        $questionInsert = [];

        foreach ($selectedQIds as $index => $qId) {
            $questionInsert[] = [
                'exam_final_id' => $examId,
                'question_bank_id' => $qId,
                'score' => $scorePerQ,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($questionInsert, 200) as $chunk) {
            DB::table('table_exam_final_question')->insert($chunk);
        }

        $msg = 'Đã tạo đề thi "' . $title . '" với ' . count($selectedQIds) . ' câu hỏi!';

        if (!empty($errors)) {
            $msg .= ' ⚠️ ' . implode('; ', $errors);
        }

        return [
            'ok' => true,
            'message' => $msg,
            'level' => empty($errors) ? 'success' : 'info',
        ];
    }

    /**
     * Store a new final exam session.
     *
     * @param array $data
     *
     * @return void
     */
    public function storeSession(array $data): void
    {
        DB::table('table_exam_final_session')->insert([
            'exam_final_id' => $data['exam_final_id'],
            'lophocphan_id' => !empty($data['lophocphan_id']) ? $data['lophocphan_id'] : null,
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'duration_override' => !empty($data['duration_override']) ? $data['duration_override'] : null,
            'max_attempts' => $data['max_attempts'] ?? 1,
            'grading_policy' => $data['grading_policy'] ?? ExamSchema::DEFAULT_GRADING_POLICY,
            'location' => $data['location'] ?? null,
            'password' => $data['password'] ?? null,
            'status' => ExamSchema::DEFAULT_SESSION_STATUS,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Toggle final exam session status and return course ID and next status.
     *
     * @param int $sessionId
     *
     * @return array|null
     */
    public function toggleSession(int $sessionId): ?array
    {
        $session = DB::table('table_exam_final_session')->where('id', $sessionId)->first();

        if (!$session) {
            return null;
        }

        $next = match ($session->status) {
            'scheduled' => 'open',
            'open' => 'closed',
            'closed' => 'scheduled',
            default => 'scheduled',
        };

        DB::table('table_exam_final_session')->where('id', $sessionId)->update([
            'status' => $next,
            'updated_at' => now(),
        ]);

        $exam = DB::table('table_exam_final')->where('id', $session->exam_final_id)->first();

        return [
            'hocphan_id' => (int)$exam->hocphan_id,
            'status' => $next,
        ];
    }

    /**
     * Delete a final exam session and return its course ID.
     *
     * @param int $sessionId
     *
     * @return int|null
     */
    public function deleteSession(int $sessionId): ?int
    {
        $session = DB::table('table_exam_final_session')->where('id', $sessionId)->first();

        if (!$session) {
            return null;
        }

        $exam = DB::table('table_exam_final')->where('id', $session->exam_final_id)->first();
        DB::table('table_exam_final_session')->where('id', $sessionId)->delete();

        return (int)$exam->hocphan_id;
    }

    /**
     * Delete a final exam and its related questions, matrix, and sessions.
     *
     * @param int $examId
     *
     * @return int|null
     */
    public function deleteExam(int $examId): ?int
    {
        $exam = DB::table('table_exam_final')->where('id', $examId)->first();

        if (!$exam) {
            return null;
        }

        DB::table('table_exam_final_question')->where('exam_final_id', $examId)->delete();
        DB::table('table_exam_final_matrix')->where('exam_final_id', $examId)->delete();
        DB::table('table_exam_final_session')->where('exam_final_id', $examId)->delete();
        DB::table('table_exam_final')->where('id', $examId)->delete();

        return (int)$exam->hocphan_id;
    }

    /**
     * Toggle final exam status and return course ID and next status.
     *
     * @param int $examId
     *
     * @return array|null
     */
    public function toggleExam(int $examId): ?array
    {
        $exam = DB::table('table_exam_final')->where('id', $examId)->first();

        if (!$exam) {
            return null;
        }

        $next = match ($exam->status) {
            'draft' => 'published',
            'published' => 'closed',
            'closed' => 'draft',
            default => 'draft',
        };

        DB::table('table_exam_final')->where('id', $examId)->update([
            'status' => $next,
            'updated_at' => now(),
        ]);

        return [
            'hocphan_id' => (int)$exam->hocphan_id,
            'status' => $next,
        ];
    }

    /**
     * Load course and attempts for CSV export.
     *
     * @param int $hocphanId
     *
     * @return array|null
     */
    public function getExportCsvData(int $hocphanId): ?array
    {
        $hocphan = DB::table('table_hocphan')->where('id', $hocphanId)->first();

        if (!$hocphan) {
            return null;
        }

        $attempts = DB::table('table_exam_final_attempt as a')
            ->join('table_exam_final_session as s', 'a.session_id', '=', 's.id')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_sinhvien as sv', 'a.masv', '=', 'sv.masv')
            ->leftJoin('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
            ->where('e.hocphan_id', $hocphanId)
            ->select(
                'a.masv',
                DB::raw("CONCAT(sv.hodem, ' ', sv.ten) as tensinhvien"),
                'sv.lopsh_id as lop',
                'e.title as exam_title',
                'e.total_score',
                'e.pass_score',
                'lhp.tenlop',
                'a.score',
                'a.status',
                'a.start_time',
                'a.end_time',
                's.max_attempts'
            )
            ->orderBy('a.masv')
            ->orderBy('e.title')
            ->orderBy('a.start_time')
            ->get();

        return compact('hocphan', 'attempts');
    }

    /**
     * Compute analytics metrics, score distribution, item difficulty, and anti-cheat stats.
     *
     * @param int $hocphanId
     *
     * @return array|null
     */
    public function getAnalyticsData(int $hocphanId): ?array
    {
        $hocphan = DB::table('table_hocphan')->where('id', $hocphanId)->first();

        if (!$hocphan) {
            return null;
        }

        $attempts = DB::table('table_exam_final_attempt as a')
            ->join('table_exam_final_session as s', 'a.session_id', '=', 's.id')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->where('e.hocphan_id', $hocphanId)
            ->whereIn('a.status', ['graded', 'submitted'])
            ->select('a.*', 'e.title as exam_title', 'e.total_score', 'e.pass_score')
            ->get();

        $totalAttempts = $attempts->count();
        $gradedAttempts = $attempts->where('status', 'graded');
        $passCount = $gradedAttempts->filter(fn ($a) => $a->score >= $a->pass_score)->count();
        $failCount = $gradedAttempts->count() - $passCount;
        $avgScore = $gradedAttempts->count() > 0 ? round($gradedAttempts->avg('score'), 2) : 0;
        $maxScore = $gradedAttempts->max('score') ?? 0;
        $minScore = $gradedAttempts->count() > 0 ? $gradedAttempts->min('score') : 0;

        $maxPossible = $attempts->max('total_score') ?? 10;
        $distribution = [];

        for ($i = 0; $i <= $maxPossible; $i++) {
            $distribution[$i] = $gradedAttempts->filter(fn ($a) => floor($a->score) == $i || ($i == $maxPossible && $a->score == $maxPossible))->count();
        }

        $examStats = [];

        foreach ($attempts->groupBy('exam_title') as $title => $group) {
            $graded = $group->where('status', 'graded');
            $passed = $graded->filter(fn ($a) => $a->score >= $a->pass_score)->count();
            $examStats[] = [
                'title' => $title,
                'attempts' => $group->count(),
                'avg' => $graded->count() > 0 ? round($graded->avg('score'), 2) : 0,
                'pass' => $passed,
                'fail' => $graded->count() - $passed,
            ];
        }

        $questionStats = [];

        if ($totalAttempts > 0) {
            $examIds = DB::table('table_exam_final')
                ->where('hocphan_id', $hocphanId)
                ->pluck('id')
                ->toArray();

            if (!empty($examIds)) {
                $questions = DB::table('table_exam_final_question as eq')
                    ->join('table_question_bank as qb', 'eq.question_bank_id', '=', 'qb.id')
                    ->whereIn('eq.exam_final_id', $examIds)
                    ->select(
                        'qb.id',
                        'qb.question_text',
                        'qb.question_type',
                        'qb.options',
                        'qb.correct_answer',
                        'qb.difficulty',
                        'eq.score'
                    )
                    ->get();

                foreach ($questions as $question) {
                    $correctCount = 0;
                    $totalAnswered = 0;

                    foreach ($gradedAttempts as $attempt) {
                        $answers = json_decode($attempt->answers ?? '{}', true) ?: [];

                        if (!isset($answers[$question->id])) {
                            continue;
                        }

                        $totalAnswered++;
                        $studentAnswer = $answers[$question->id];

                        if ('true_false' === $question->question_type) {
                            if (strtolower(trim((string)$studentAnswer)) === strtolower(trim($question->correct_answer ?? ''))) {
                                $correctCount++;
                            }
                        } elseif ('multiple_choice' === $question->question_type) {
                            $opts = json_decode($question->options, true) ?: [];

                            foreach ($opts as $index => $opt) {
                                if (($opt['is_correct'] ?? false) && (string)$studentAnswer === (string)$index) {
                                    $correctCount++;
                                    break;
                                }
                            }
                        }
                    }

                    $questionStats[] = [
                        'text' => Str::limit($question->question_text, 60),
                        'difficulty' => $question->difficulty,
                        'total' => $totalAnswered,
                        'correct' => $correctCount,
                        'rate' => $totalAnswered > 0 ? round($correctCount / $totalAnswered * 100, 1) : 0,
                    ];
                }

                usort($questionStats, fn ($a, $b) => $a['rate'] <=> $b['rate']);
            }
        }

        $acViolations = $attempts->filter(fn ($a) => ($a->tab_switches ?? 0) > 0)->count();
        $acMaxSwitches = $attempts->max('tab_switches') ?? 0;
        $acAvgSwitches = $totalAttempts > 0 ? round($attempts->avg('tab_switches') ?? 0, 1) : 0;
        $acUniqueIPs = $attempts->pluck('ip_address')->filter()->unique()->count();

        return compact(
            'hocphan',
            'totalAttempts',
            'passCount',
            'failCount',
            'avgScore',
            'maxScore',
            'minScore',
            'distribution',
            'examStats',
            'questionStats',
            'maxPossible',
            'acViolations',
            'acMaxSwitches',
            'acAvgSwitches',
            'acUniqueIPs'
        );
    }

    /**
     * Load submitted and graded attempts alongside essay questions for manual grading.
     *
     * @param int $hocphanId
     *
     * @return array|null
     */
    public function getEssayGradingData(int $hocphanId): ?array
    {
        $hocphan = DB::table('table_hocphan')->where('id', $hocphanId)->first();

        if (!$hocphan) {
            return null;
        }

        $attempts = DB::table('table_exam_final_attempt as a')
            ->join('table_exam_final_session as s', 'a.session_id', '=', 's.id')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_sinhvien as sv', 'a.masv', '=', 'sv.masv')
            ->where('e.hocphan_id', $hocphanId)
            ->whereIn('a.status', ['submitted', 'graded'])
            ->select(
                'a.*',
                DB::raw("CONCAT(sv.hodem, ' ', sv.ten) as tensinhvien"),
                'e.title as exam_title',
                'e.id as exam_id',
                'e.total_score'
            )
            ->orderBy('a.status')
            ->orderBy('a.end_time', 'desc')
            ->get();

        $examIds = DB::table('table_exam_final')->where('hocphan_id', $hocphanId)->pluck('id')->toArray();
        $essayQuestions = collect();

        if (!empty($examIds)) {
            $essayQuestions = DB::table('table_exam_final_question as eq')
                ->join('table_question_bank as qb', 'eq.question_bank_id', '=', 'qb.id')
                ->whereIn('eq.exam_final_id', $examIds)
                ->where('qb.question_type', 'essay')
                ->select('qb.id', 'qb.question_text', 'qb.correct_answer', 'eq.score', 'eq.exam_final_id')
                ->get();
        }

        return compact('hocphan', 'attempts', 'essayQuestions');
    }

    /**
     * Save an essay question grade and recalculate the attempt total score.
     *
     * @param int $attemptId
     * @param mixed $questionId
     * @param float $grade
     *
     * @return float|null
     */
    public function saveEssayGrade(int $attemptId, $questionId, float $grade): ?float
    {
        $attempt = DB::table('table_exam_final_attempt')->where('id', $attemptId)->first();

        if (!$attempt) {
            return null;
        }

        $answers = json_decode($attempt->answers ?? '{}', true) ?: [];
        $grades = json_decode($attempt->essay_grades ?? '{}', true) ?: [];
        $grades[$questionId] = $grade;

        $session = DB::table('table_exam_final_session as s')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->where('s.id', $attempt->session_id)
            ->select('e.id as exam_id')
            ->first();

        $questions = DB::table('table_exam_final_question as eq')
            ->join('table_question_bank as qb', 'eq.question_bank_id', '=', 'qb.id')
            ->where('eq.exam_final_id', $session->exam_id)
            ->select('qb.id as question_id', 'qb.question_type', 'qb.options', 'qb.correct_answer', 'eq.score')
            ->get();

        $totalScore = 0;

        foreach ($questions as $question) {
            if ('essay' === $question->question_type) {
                $totalScore += ($grades[$question->question_id] ?? 0);
            } else {
                $studentAnswer = $answers[$question->question_id] ?? null;

                if ('true_false' === $question->question_type) {
                    if (strtolower(trim((string)($studentAnswer ?? ''))) === strtolower(trim($question->correct_answer ?? ''))) {
                        $totalScore += $question->score;
                    }
                } else {
                    $opts = json_decode($question->options, true) ?: [];

                    foreach ($opts as $index => $opt) {
                        if (($opt['is_correct'] ?? false) && null !== $studentAnswer && (string)$studentAnswer === (string)$index) {
                            $totalScore += $question->score;
                            break;
                        }
                    }
                }
            }
        }

        $roundedScore = round($totalScore, 2);

        DB::table('table_exam_final_attempt')->where('id', $attemptId)->update([
            'essay_grades' => json_encode($grades),
            'score' => $roundedScore,
            'status' => 'graded',
            'updated_at' => now(),
        ]);

        return $roundedScore;
    }

    /**
     * Load course and attempts for HTML Excel export.
     *
     * @param int $hocphanId
     *
     * @return array|null
     */
    public function getExportExcelData(int $hocphanId): ?array
    {
        $hocphan = DB::table('table_hocphan')->where('id', $hocphanId)->first();

        if (!$hocphan) {
            return null;
        }

        $attempts = DB::table('table_exam_final_attempt as a')
            ->join('table_exam_final_session as s', 'a.session_id', '=', 's.id')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_sinhvien as sv', 'a.masv', '=', 'sv.masv')
            ->leftJoin('table_lophocphan as lhp', 's.lophocphan_id', '=', 'lhp.id')
            ->where('e.hocphan_id', $hocphanId)
            ->select(
                'a.masv',
                DB::raw("CONCAT(sv.hodem, ' ', sv.ten) as tensinhvien"),
                'sv.lopsh_id as lop',
                'e.title as exam_title',
                'e.total_score',
                'e.pass_score',
                'lhp.tenlop',
                'a.score',
                'a.status',
                'a.start_time',
                'a.end_time',
                'a.ip_address'
            )
            ->orderBy('a.masv')
            ->orderBy('a.start_time')
            ->get();

        return compact('hocphan', 'attempts');
    }

    /**
     * Import questions from a SCORM/QTI ZIP package into a course question bank.
     *
     * @param int $hocphanId
     * @param string $zipPath
     *
     * @return array
     */
    public function importScormPackage(int $hocphanId, string $zipPath): array
    {
        $hocphan = DB::table('table_hocphan')->where('id', $hocphanId)->first();

        if (!$hocphan) {
            return ['status' => 'not_found'];
        }

        $zip = new ZipArchive();

        if (true !== $zip->open($zipPath)) {
            return ['status' => 'zip_error'];
        }

        $imported = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $fname = $zip->getNameIndex($i);

            if (!preg_match('/\.(xml|qti)$/i', $fname)) {
                continue;
            }

            $content = $zip->getFromIndex($i);

            if (!$content) {
                continue;
            }

            libxml_use_internal_errors(true);
            $xml = simplexml_load_string($content);

            if (!$xml) {
                continue;
            }

            $items = $xml->xpath('//item') ?: $xml->xpath('//assessmentItem') ?: [];

            foreach ($items as $item) {
                $qText = '';
                $qType = 'multiple_choice';
                $options = [];
                $correctAnswer = '';

                $presentations = $item->xpath('.//presentation//mattext') ?: $item->xpath('.//itemBody//p');

                if (!empty($presentations)) {
                    $qText = strip_tags((string)$presentations[0]);
                }

                if (empty($qText)) {
                    $qText = (string)($item->attributes()['title'] ?? $item->attributes()['label'] ?? '');
                }

                if (empty($qText)) {
                    continue;
                }

                $responseLabels = $item->xpath('.//response_label') ?: $item->xpath('.//simpleChoice') ?: [];

                foreach ($responseLabels as $rl) {
                    $matTexts = $rl->xpath('.//mattext');
                    $optText = !empty($matTexts) ? strip_tags((string)$matTexts[0]) : strip_tags((string)$rl);
                    $ident = (string)($rl->attributes()['ident'] ?? $rl->attributes()['identifier'] ?? '');
                    $options[] = ['text' => $optText, 'is_correct' => false, 'ident' => $ident];
                }

                $correctIdents = [];
                $resProcessing = $item->xpath('.//respcondition//varequal') ?: $item->xpath('.//correctResponse//value') ?: [];

                foreach ($resProcessing as $rp) {
                    $correctIdents[] = (string)$rp;
                }

                foreach ($options as &$opt) {
                    if (in_array($opt['ident'], $correctIdents)) {
                        $opt['is_correct'] = true;
                    }

                    unset($opt['ident']);
                }
                unset($opt);

                if (empty($options)) {
                    $qType = 'essay';
                } elseif (2 === count($options)) {
                    $texts = array_map(fn ($o) => strtolower(trim($o['text'])), $options);

                    if ((in_array('true', $texts) && in_array('false', $texts))
                        || (in_array('đúng', $texts) && in_array('sai', $texts))) {
                        $qType = 'true_false';
                        $correctAnswer = $options[0]['is_correct'] ? 'true' : 'false';
                        $options = [];
                    }
                }

                DB::table('table_question_bank')->insert([
                    'hocphan_id' => $hocphanId,
                    'question_text' => $qText,
                    'question_type' => $qType,
                    'options' => !empty($options) ? json_encode($options) : null,
                    'correct_answer' => $correctAnswer ?: null,
                    'difficulty' => 2,
                    'default_score' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $imported++;
            }
        }

        $zip->close();

        return ['status' => 'ok', 'imported' => $imported];
    }

    /**
     * Send deduplicated notifications to students enrolled in a final exam session.
     *
     * @param int $sessionId
     *
     * @return array|null
     */
    public function notifySessionStudents(int $sessionId): ?array
    {
        $session = DB::table('table_exam_final_session as s')
            ->join('table_exam_final as e', 's.exam_final_id', '=', 'e.id')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->where('s.id', $sessionId)
            ->select('s.*', 'e.title as exam_title', 'hp.tenhocphan', 'e.hocphan_id')
            ->first();

        if (!$session) {
            return null;
        }

        $students = collect();

        if ($session->lophocphan_id) {
            $students = DB::table('table_svlophocphan')
                ->where('idlop', $session->lophocphan_id)
                ->pluck('masv');
        } else {
            $lhpIds = DB::table('table_lophocphan')
                ->where('id_hocphan', $session->hocphan_id)
                ->pluck('id')
                ->toArray();

            if (!empty($lhpIds)) {
                $students = DB::table('table_svlophocphan')
                    ->whereIn('idlop', $lhpIds)
                    ->distinct()
                    ->pluck('masv');
            }
        }

        $start = Carbon::parse($session->start_time)->format('d/m/Y H:i');
        $studentList = $students->filter()->unique()->values()->all();
        $notifCount = 0;

        if (!empty($studentList)) {
            $alreadyNotified = DB::table('table_notifications')
                ->whereIn('masv', $studentList)
                ->where('link', 'like', '%exam-final%')
                ->where('title', 'like', '%' . $session->exam_title . '%')
                ->pluck('masv')
                ->flip()
                ->all();

            $now = now();
            $title = '📝 Kỳ thi: ' . $session->exam_title;
            $message = 'Bạn có kỳ thi ' . ($session->tenhocphan ?? '') . ' — ' . $session->exam_title . ' vào lúc ' . $start . '. Hãy chuẩn bị!';
            $insertRows = [];

            foreach ($studentList as $masv) {
                if (isset($alreadyNotified[$masv])) {
                    continue;
                }

                $insertRows[] = [
                    'masv' => $masv,
                    'title' => $title,
                    'message' => $message,
                    'link' => '/gv/exam-final',
                    'is_read' => 0,
                    'created_at' => $now,
                ];
            }

            foreach (array_chunk($insertRows, 500) as $chunk) {
                DB::table('table_notifications')->insert($chunk);
            }

            $notifCount = count($insertRows);
        }

        return [
            'hocphan_id' => (int)$session->hocphan_id,
            'count' => $notifCount,
        ];
    }

    /**
     * Get KhaoThi exam schedules for a course.
     *
     * @param int $hocphanId
     *
     * @return Collection
     */
    public function getLichThiForCourse(int $hocphanId): Collection
    {
        return DB::table('table_lichthi as lt')
            ->join('table_hocphan as hp', 'lt.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_lichthi_hinhthuc as ht', 'lt.id_hinhthuc', '=', 'ht.id')
            ->where('lt.id_hocphan', $hocphanId)
            ->select('lt.*', 'hp.tenhocphan', 'ht.tenhinhthuc')
            ->orderBy('lt.ngaythi', 'desc')
            ->get();
    }

    /**
     * Create final exam sessions from a KhaoThi schedule record.
     *
     * @param mixed $lichThiId
     * @param mixed $examId
     *
     * @return array
     */
    public function createSessionsFromKhaoThi($lichThiId, $examId): array
    {
        $lichThi = DB::table('table_lichthi')->where('id', $lichThiId)->first();

        if (!$lichThi) {
            return ['ok' => false, 'message' => 'Lịch thi không tồn tại.'];
        }

        $exam = DB::table('table_exam_final')->where('id', $examId)->first();

        if (!$exam) {
            return ['ok' => false, 'message' => 'Đề thi không tồn tại.'];
        }

        $examDate = $lichThi->ngaythi;
        $startTime = $examDate . ' 07:00:00';
        $endTime = $examDate . ' 17:00:00';

        $rooms = DB::table('table_lichthi_chitiet')
            ->where('lichthi_id', $lichThiId)
            ->get();

        $created = 0;

        if ($rooms->count() > 0) {
            foreach ($rooms as $room) {
                $roomStart = $room->ngay_thi ?? $startTime;
                DB::table('table_exam_final_session')->insert([
                    'exam_final_id' => $examId,
                    'lophocphan_id' => null,
                    'start_time' => $roomStart,
                    'end_time' => Carbon::parse($roomStart)->addMinutes($exam->duration_minutes + 30),
                    'status' => 'scheduled',
                    'max_attempts' => 1,
                    'grading_policy' => 'highest',
                    'location' => 'Suất ' . ($room->xuat_thi ?? $room->suat ?? ''),
                    'lichthi_id' => $lichThiId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $created++;
            }
        } else {
            DB::table('table_exam_final_session')->insert([
                'exam_final_id' => $examId,
                'lophocphan_id' => null,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => 'scheduled',
                'max_attempts' => 1,
                'grading_policy' => 'highest',
                'location' => 'Từ lịch thi #' . $lichThiId,
                'lichthi_id' => $lichThiId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $created = 1;
        }

        return ['ok' => true, 'created' => $created];
    }

    /**
     * Build insertable matrix rows filtered by positive question count.
     *
     * @param int $examId
     * @param array $matrixRows
     *
     * @return array
     */
    private function buildMatrixRows(int $examId, array $matrixRows): array
    {
        $rows = [];

        foreach ($matrixRows as $row) {
            $count = (int)($row['question_count'] ?? 0);

            if ($count <= 0) {
                continue;
            }

            $rows[] = [
                'exam_final_id' => $examId,
                'noidung_id' => !empty($row['noidung_id']) ? $row['noidung_id'] : null,
                'clo_id' => !empty($row['clo_id']) ? $row['clo_id'] : null,
                'difficulty' => $row['difficulty'] ?? 1,
                'question_count' => $count,
                'total_score' => $row['total_score'] ?? $count,
            ];
        }

        return $rows;
    }
}
