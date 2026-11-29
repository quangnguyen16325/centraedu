<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QuizRepository
{
    /**
     * Get a quiz with class context for mobile access.
     *
     * @param int $quizId
     *
     * @return object|null
     */
    public function getQuizForMobile(int $quizId): ?object
    {
        return DB::table('table_center_quiz AS quiz')
            ->leftJoin('table_center_lophocphan AS class', 'quiz.center_lhp_id', '=', 'class.id')
            ->where('quiz.id', $quizId)
            ->first([
                'quiz.id',
                'quiz.center_lhp_id',
                'quiz.title',
                'quiz.quiz_type',
                'quiz.duration_minutes',
                'quiz.max_attempts',
                'quiz.pass_score',
                'quiz.total_score',
                'quiz.status',
                'quiz.publish_grade',
                'quiz.is_active',
                'quiz.start_time',
                'quiz.end_time',
                'class.ten_lop',
                'class.ma_lop',
            ]);
    }

    /**
     * Get quiz questions with answer options.
     *
     * @param int $quizId
     *
     * @return Collection
     */
    public function getQuizQuestionsForMobile(int $quizId): Collection
    {
        $questions = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'parent_id',
                'quiz_id',
                'type',
                'content',
                'explanation',
                'points',
                'options_json',
                'sort_order',
            ]);
        $questionIds = $questions->pluck('id')->all();
        $answersByQuestion = empty($questionIds)
            ? collect()
            : DB::table('table_center_quiz_answer')
                ->whereIn('question_id', $questionIds)
                ->orderBy('question_id')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get([
                    'id',
                    'question_id',
                    'content',
                    'match_content',
                    'is_correct',
                    'sort_order',
                ])
                ->groupBy('question_id');

        return $questions->each(function (object $question) use ($answersByQuestion): void {
            $question->answers = $answersByQuestion->get($question->id, collect());
        });
    }

    /**
     * Get exam questions ordered by sort_order.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getExamQuestions(int $examId): Collection
    {
        return DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->select(...$this->examQuestionColumns())
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Get a legacy program exam.
     *
     * @param int $examId
     *
     * @return object|null
     */
    public function getLegacyProgramExam(int $examId): ?object
    {
        return DB::table('table_center_de_thi')->where('id', $examId)->first();
    }

    /**
     * Get exam answers grouped by question id.
     *
     * @param array $questionIds
     *
     * @return array<int, Collection>
     */
    public function getAnswersByQuestionIds(array $questionIds): array
    {
        if (empty($questionIds)) {
            return [];
        }

        return DB::table('table_center_exam_answer')
            ->whereIn('question_id', $questionIds)
            ->select(...$this->examAnswerColumns())
            ->orderBy('question_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($answer) => (int)$answer->question_id)
            ->map(fn (Collection $items) => $items->values())
            ->toArray();
    }

    /**
     * Get active quizzes that have questions by class IDs.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getActiveQuizzesWithQuestionsByClassIds(array $classIds): Collection
    {
        return DB::table('table_center_quiz AS q')
            ->leftJoin('table_center_lophocphan AS c', 'q.center_lhp_id', '=', 'c.id')
            ->whereIn('q.center_lhp_id', $classIds)
            ->where('q.is_active', 1)
            ->where('q.status', 'published')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                      ->from('table_center_quiz_question as qq')
                      ->whereColumn('qq.quiz_id', 'q.id');
            })
            ->select([
                'q.id',
                'q.center_lhp_id',
                'q.title',
                'q.quiz_type',
                'q.duration_minutes',
                'q.total_score',
                'q.pass_score',
                'q.start_time',
                'q.end_time',
                'q.max_attempts',
                'q.publish_grade',
                'q.is_active',
                'c.ten_lop',
                DB::raw("(SELECT COUNT(*) FROM table_center_quiz_question AS question WHERE question.quiz_id = q.id AND question.type <> 'AUDIO_TRAC_NGHIEM') AS question_count"),
            ])
            ->orderBy('q.end_time', 'desc')
            ->get();
    }

    /**
     * Get enrolled class IDs for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getEnrolledClassIdsByMasv(string $masv): array
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('enrollment.center_lhp_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();
    }

    /**
     * Get question bank items for quiz import.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getQuestionBankForImport(int $limit = 200): Collection
    {
        return DB::table('table_center_question_bank')
            ->whereNull('parent_id')
            ->orderByDesc('id')
            ->limit($limit)
            ->select('id', 'noi_dung', 'loai', 'do_kho', 'dap_an_a')
            ->get();
    }

    /**
     * Get question groups for quiz import.
     *
     * @return Collection
     */
    public function getQuestionGroupsForImport(): Collection
    {
        return DB::table('table_center_question_group AS g')
            ->select(
                'g.id',
                'g.ten_nhom',
                DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) AS so_cau')
            )
            ->orderByDesc('g.created_at')
            ->get();
    }

    /**
     * Get subjects for quiz forms.
     *
     * @return Collection
     */
    public function getSubjectsForQuiz(): Collection
    {
        return DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->select('id', 'ten_monhoc')
            ->get();
    }

    /**
     * Get published quizzes for a student's active classes.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentQuizzes(string $masv): Collection
    {
        $enrolledIds = DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->pluck('center_lhp_id')
            ->all();

        if (empty($enrolledIds)) {
            return collect();
        }

        $soCauSub = DB::table('table_center_quiz_question')
            ->selectRaw('COUNT(*)')
            ->whereColumn('quiz_id', 'q.id');

        $myAttemptsSub = DB::table('table_center_quiz_attempt')
            ->selectRaw('COUNT(*)')
            ->whereColumn('quiz_id', 'q.id')
            ->where('masv', $masv);

        $bestScoreSub = DB::table('table_center_quiz_attempt')
            ->selectRaw('MAX(score)')
            ->whereColumn('quiz_id', 'q.id')
            ->where('masv', $masv)
            ->where('status', 'submitted');

        return DB::table('table_center_quiz AS q')
            ->leftJoin('table_center_lophocphan AS c', 'q.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->whereIn('q.center_lhp_id', $enrolledIds)
            ->where('q.status', 'published')
            ->select(
                'q.*',
                'c.ten_lop',
                'c.khoa_hoc_id',
                'kh.ten AS ten_khoa_hoc',
                'p.ten AS ten_chuong_trinh'
            )
            ->selectSub($soCauSub, 'so_cau')
            ->selectSub($myAttemptsSub, 'my_attempts')
            ->selectSub($bestScoreSub, 'best_score')
            ->orderBy('q.id', 'desc')
            ->get();
    }

    /**
     * Select columns needed by AJAX exam question payload.
     *
     * @return array
     */
    private function examQuestionColumns(): array
    {
        return [
            'id',
            'exam_id',
            'type',
            'content',
            'correct_answer',
            'sort_order',
        ];
    }

    /**
     * Select columns needed by AJAX exam answer payload.
     *
     * @return array
     */
    private function examAnswerColumns(): array
    {
        return [
            'id',
            'question_id',
            'content',
            'is_correct',
            'match_content',
            'sort_order',
        ];
    }
}
