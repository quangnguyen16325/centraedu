<?php

namespace App\Handler\Admin;

use App\Entity\Exam\ExamSchema;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminExamHandler
{
    /**
     * Paginate class sections that have exams deployed for their courses.
     *
     * @param string|null $search
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateClassesWithExams(?string $search = null, int $perPage = 20): LengthAwarePaginator
    {
        $query = DB::table('table_lophocphan as lhp')
            ->join('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('table_exam')
                    ->whereColumn('table_exam.hocphan_id', 'hp.id');
            })
            ->select(
                'lhp.id',
                'lhp.tenlop',
                'hp.id as hocphan_id',
                'hp.tenhocphan',
                'hp.mahocphan',
                DB::raw('(SELECT COUNT(*) FROM table_exam WHERE table_exam.hocphan_id = hp.id) as exam_count'),
                DB::raw('(SELECT COUNT(DISTINCT a.masv) FROM table_exam_attempt a JOIN table_exam e ON a.exam_id = e.id WHERE e.hocphan_id = hp.id) as student_count')
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('lhp.tenlop', 'LIKE', "%{$search}%")
                    ->orWhere('hp.tenhocphan', 'LIKE', "%{$search}%")
                    ->orWhere('hp.mahocphan', 'LIKE', "%{$search}%");
            });
        }

        return $query->orderBy('lhp.id', 'desc')->paginate($perPage);
    }

    /**
     * Load lesson exams, general exams, attempt stats, and enrollment count for a class section.
     *
     * @param int $lhpId
     *
     * @return array|null
     */
    public function getLhpDetailData(int $lhpId): ?array
    {
        $lhp = DB::table('table_lophocphan as lhp')
            ->join('table_hocphan as hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->where('lhp.id', $lhpId)
            ->select('lhp.id', 'lhp.tenlop', 'hp.id as hocphan_id', 'hp.tenhocphan', 'hp.mahocphan')
            ->first();

        if (!$lhp) {
            return null;
        }

        $lessons = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $lhp->hocphan_id)
            ->orderBy('buoi')
            ->get();

        $exams = DB::table('table_exam')
            ->where('hocphan_id', $lhp->hocphan_id)
            ->get()
            ->keyBy('hocphan_noidung_id');

        $examIds = DB::table('table_exam')
            ->where('hocphan_id', $lhp->hocphan_id)
            ->pluck('id')
            ->toArray();

        $attemptStats = [];

        if (!empty($examIds)) {
            $stats = DB::table('table_exam_attempt')
                ->whereIn('exam_id', $examIds)
                ->select(
                    'exam_id',
                    DB::raw('COUNT(*) as total_attempts'),
                    DB::raw('COUNT(DISTINCT masv) as student_count'),
                    DB::raw('AVG(score) as avg_score'),
                    DB::raw('MAX(score) as max_score'),
                    DB::raw('MIN(score) as min_score')
                )
                ->groupBy('exam_id')
                ->get();

            foreach ($stats as $stat) {
                $attemptStats[$stat->exam_id] = $stat;
            }
        }

        $generalExams = DB::table('table_exam')
            ->where('hocphan_id', $lhp->hocphan_id)
            ->whereNull('hocphan_noidung_id')
            ->get();

        $enrolledCount = DB::table('table_svlophocphan')
            ->where('idlop', $lhpId)
            ->count();

        return compact('lhp', 'lessons', 'exams', 'attemptStats', 'generalExams', 'enrolledCount');
    }

    /**
     * Load courses and optional syllabus lessons for creating an exam.
     *
     * @param mixed $hocphanId
     *
     * @return array
     */
    public function getCreateFormData($hocphanId): array
    {
        $hocphans = DB::table('table_hocphan')
            ->orderBy('tenhocphan')
            ->select('id', 'mahocphan', 'tenhocphan')
            ->get();

        $lessons = $hocphanId ? $this->getLessonsByHocphan((int)$hocphanId) : collect();

        return compact('hocphans', 'lessons');
    }

    /**
     * Create a new exam record and return its ID.
     *
     * @param array $data
     * @param string|null $createdBy
     *
     * @return int
     */
    public function createExam(array $data, ?string $createdBy): int
    {
        return DB::table('table_exam')->insertGetId([
            'hocphan_id' => $data['hocphan_id'],
            'hocphan_noidung_id' => !empty($data['hocphan_noidung_id']) ? $data['hocphan_noidung_id'] : null,
            'lophocphan_id' => null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'max_attempts' => $data['max_attempts'] ?? 1,
            'pass_score' => $data['pass_score'],
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'status' => ExamSchema::DEFAULT_LIFECYCLE_STATUS,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Load an exam with its questions and grouped answers.
     *
     * @param int $examId
     *
     * @return array|null
     */
    public function getExamQuestionsData(int $examId): ?array
    {
        $exam = DB::table('table_exam as e')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->leftJoin('table_hocphan_noidung as nd', 'e.hocphan_noidung_id', '=', 'nd.id')
            ->select('e.*', 'hp.tenhocphan', 'hp.mahocphan', 'nd.noidung_chuong as ten_baihoc')
            ->where('e.id', $examId)
            ->first();

        if (!$exam) {
            return null;
        }

        $questions = DB::table('table_exam_question')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        $questionIds = $questions->pluck('id')->toArray();
        $answers = DB::table('table_exam_answer')
            ->whereIn('question_id', $questionIds)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('question_id');

        return compact('exam', 'questions', 'answers');
    }

    /**
     * Store a new question and answer options for an exam.
     *
     * @param int $examId
     * @param array $data
     *
     * @return void
     */
    public function storeQuestion(int $examId, array $data): void
    {
        $maxOrder = DB::table('table_exam_question')->where('exam_id', $examId)->max('sort_order') ?? 0;

        $qId = DB::table('table_exam_question')->insertGetId([
            'exam_id' => $examId,
            'type' => $data['type'],
            'content' => $data['content'],
            'explanation' => $data['explanation'] ?? null,
            'points' => $data['points'],
            'sort_order' => $maxOrder + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!empty($data['answers']) && is_array($data['answers'])) {
            foreach ($data['answers'] as $index => $ans) {
                if (empty(trim((string)($ans['content'] ?? '')))) {
                    continue;
                }

                DB::table('table_exam_answer')->insert([
                    'question_id' => $qId,
                    'content' => $ans['content'],
                    'is_correct' => isset($ans['is_correct']) ? 1 : 0,
                    'sort_order' => $index,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Delete a question and return its parent exam ID.
     *
     * @param int $questionId
     *
     * @return int|null
     */
    public function deleteQuestion(int $questionId): ?int
    {
        $question = DB::table('table_exam_question')->where('id', $questionId)->first();

        if (!$question) {
            return null;
        }

        $examId = (int)$question->exam_id;
        DB::table('table_exam_question')->where('id', $questionId)->delete();

        return $examId;
    }

    /**
     * Cycle exam lifecycle status between draft, published, and closed.
     *
     * @param int $examId
     *
     * @return string|null
     */
    public function toggleStatus(int $examId): ?string
    {
        $exam = DB::table('table_exam')->where('id', $examId)->first();

        if (!$exam) {
            return null;
        }

        $newStatus = match ($exam->status) {
            'draft' => 'published',
            'published' => 'closed',
            'closed' => 'draft',
            default => 'draft',
        };

        DB::table('table_exam')->where('id', $examId)->update([
            'status' => $newStatus,
            'updated_at' => now(),
        ]);

        return $newStatus;
    }

    /**
     * Load exam metadata and student attempts for results display.
     *
     * @param int $examId
     *
     * @return array|null
     */
    public function getExamResultsData(int $examId): ?array
    {
        $exam = DB::table('table_exam as e')
            ->leftJoin('table_hocphan as hp', 'e.hocphan_id', '=', 'hp.id')
            ->select('e.*', 'hp.tenhocphan', 'hp.mahocphan')
            ->where('e.id', $examId)
            ->first();

        if (!$exam) {
            return null;
        }

        $attempts = DB::table('table_exam_attempt as a')
            ->leftJoin('table_sinhvien as sv', 'a.masv', '=', 'sv.masv')
            ->where('a.exam_id', $examId)
            ->select('a.*', 'sv.hodem', 'sv.ten', 'sv.email')
            ->orderBy('a.submitted_at', 'desc')
            ->get();

        return compact('exam', 'attempts');
    }

    /**
     * Load exam, courses, and lessons for editing an exam.
     *
     * @param int $examId
     *
     * @return array|null
     */
    public function getEditFormData(int $examId): ?array
    {
        $exam = DB::table('table_exam')->where('id', $examId)->first();

        if (!$exam) {
            return null;
        }

        $hocphans = DB::table('table_hocphan')
            ->orderBy('tenhocphan')
            ->select('id', 'mahocphan', 'tenhocphan')
            ->get();

        $lessons = $exam->hocphan_id ? $this->getLessonsByHocphan((int)$exam->hocphan_id) : collect();

        return compact('exam', 'hocphans', 'lessons');
    }

    /**
     * Update an exam record.
     *
     * @param int $examId
     * @param array $data
     *
     * @return void
     */
    public function updateExam(int $examId, array $data): void
    {
        DB::table('table_exam')->where('id', $examId)->update([
            'hocphan_id' => $data['hocphan_id'] ?? null,
            'hocphan_noidung_id' => !empty($data['hocphan_noidung_id']) ? $data['hocphan_noidung_id'] : null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'],
            'max_attempts' => $data['max_attempts'] ?? 1,
            'pass_score' => $data['pass_score'] ?? 5,
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete an exam record.
     *
     * @param int $examId
     *
     * @return void
     */
    public function deleteExam(int $examId): void
    {
        DB::table('table_exam')->where('id', $examId)->delete();
    }

    /**
     * Get ordered syllabus lessons for a course.
     *
     * @param int $hocphanId
     *
     * @return Collection
     */
    public function getLessonsByHocphan(int $hocphanId): Collection
    {
        return DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $hocphanId)
            ->orderBy('buoi')
            ->select('id', 'buoi', 'noidung_chuong as noidung')
            ->get();
    }

    /**
     * Load an attempt and its essay questions for manual grading.
     *
     * @param int $attemptId
     *
     * @return array|null
     */
    public function getEssayGradingData(int $attemptId): ?array
    {
        $attempt = DB::table('table_exam_attempt as a')
            ->leftJoin('table_sinhvien as sv', 'a.masv', '=', 'sv.masv')
            ->where('a.id', $attemptId)
            ->select('a.*', 'sv.hodem', 'sv.ten')
            ->first();

        if (!$attempt) {
            return null;
        }

        $exam = DB::table('table_exam')->where('id', $attempt->exam_id)->first();
        $essayQuestions = DB::table('table_exam_question')
            ->where('exam_id', $exam->id)
            ->where('type', 'essay')
            ->orderBy('sort_order')
            ->get();
        $savedAnswers = $attempt->answers ? json_decode($attempt->answers, true) : [];

        return compact('attempt', 'exam', 'essayQuestions', 'savedAnswers');
    }

    /**
     * Recalculate total exam score with essay grades and mark attempt graded.
     *
     * @param int $attemptId
     * @param array $essayScores
     *
     * @return array|null
     */
    public function saveEssayGrades(int $attemptId, array $essayScores): ?array
    {
        $attempt = DB::table('table_exam_attempt')->where('id', $attemptId)->first();

        if (!$attempt) {
            return null;
        }

        $exam = DB::table('table_exam')->where('id', $attempt->exam_id)->first();
        $questions = DB::table('table_exam_question')->where('exam_id', $exam->id)->get();
        $savedAnswers = $attempt->answers ? json_decode($attempt->answers, true) : [];

        $totalPoints = 0;
        $earnedPoints = 0;
        $correctCount = 0;

        foreach ($questions as $question) {
            $totalPoints += $question->points;

            if (in_array($question->type, ['multiple_choice', 'true_false'], true)) {
                $selectedId = $savedAnswers[$question->id] ?? null;

                if ($selectedId) {
                    $answer = DB::table('table_exam_answer')
                        ->where('id', $selectedId)
                        ->where('question_id', $question->id)
                        ->first();

                    if ($answer && $answer->is_correct) {
                        $correctCount++;
                        $earnedPoints += $question->points;
                    }
                }
            } elseif ('essay' === $question->type) {
                $essayPts = min((float)($essayScores[$question->id] ?? 0), $question->points);
                $earnedPoints += $essayPts;

                if ($essayPts >= $question->points * 0.5) {
                    $correctCount++;
                }
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 10, 1) : 0;

        DB::table('table_exam_attempt')->where('id', $attemptId)->update([
            'score' => $score,
            'correct_count' => $correctCount,
            'status' => 'graded',
            'updated_at' => now(),
        ]);

        return [
            'exam_id' => (int)$exam->id,
            'masv' => $attempt->masv,
            'score' => $score,
        ];
    }
}
