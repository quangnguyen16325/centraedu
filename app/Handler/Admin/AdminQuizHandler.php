<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;

class AdminQuizHandler
{
    /**
     * Load quizzes and question counts for a syllabus lesson.
     *
     * @param int $lessonId
     *
     * @return array|null
     */
    public function getLessonQuizzesData(int $lessonId): ?array
    {
        $lesson = DB::table('table_hocphan_noidung')->where('id', $lessonId)->first();

        if (!$lesson) {
            return null;
        }

        $quizzes = DB::table('table_quiz')
            ->where('hocphan_noidung_id', $lessonId)
            ->orderBy('created_at', 'desc')
            ->get();

        $quizIds = $quizzes->pluck('id')->toArray();
        $qCounts = [];

        if (!empty($quizIds)) {
            $qCounts = DB::table('table_quiz_question')
                ->whereIn('quiz_id', $quizIds)
                ->groupBy('quiz_id')
                ->selectRaw('quiz_id, COUNT(*) as cnt')
                ->pluck('cnt', 'quiz_id')
                ->toArray();
        }

        return compact('lesson', 'quizzes', 'qCounts', 'lessonId');
    }

    /**
     * Find a syllabus lesson by ID.
     *
     * @param int $lessonId
     *
     * @return object|null
     */
    public function findLesson(int $lessonId): ?object
    {
        return DB::table('table_hocphan_noidung')->where('id', $lessonId)->first();
    }

    /**
     * Create a new draft quiz for a lesson.
     *
     * @param int $lessonId
     * @param array $data
     *
     * @return void
     */
    public function createQuiz(int $lessonId, array $data): void
    {
        DB::table('table_quiz')->insert([
            'hocphan_noidung_id' => $lessonId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? 10,
            'max_attempts' => $data['max_attempts'] ?? 3,
            'pass_score' => $data['pass_score'] ?? 5,
            'status' => 'draft',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Load a quiz and its parent syllabus lesson.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getQuizWithLesson(int $id): ?array
    {
        $quiz = DB::table('table_quiz')->where('id', $id)->first();

        if (!$quiz) {
            return null;
        }

        $lesson = DB::table('table_hocphan_noidung')->where('id', $quiz->hocphan_noidung_id)->first();

        return compact('quiz', 'lesson');
    }

    /**
     * Update a quiz and return its parent lesson ID.
     *
     * @param int $id
     * @param array $data
     *
     * @return int|null
     */
    public function updateQuiz(int $id, array $data): ?int
    {
        $quiz = DB::table('table_quiz')->where('id', $id)->first();

        if (!$quiz) {
            return null;
        }

        DB::table('table_quiz')->where('id', $id)->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? 10,
            'max_attempts' => $data['max_attempts'] ?? 3,
            'pass_score' => $data['pass_score'] ?? 5,
            'updated_at' => now(),
        ]);

        return (int)$quiz->hocphan_noidung_id;
    }

    /**
     * Delete a quiz and return its parent lesson ID.
     *
     * @param int $id
     *
     * @return int|null
     */
    public function deleteQuiz(int $id): ?int
    {
        $quiz = DB::table('table_quiz')->where('id', $id)->first();

        if (!$quiz) {
            return null;
        }

        $lessonId = (int)$quiz->hocphan_noidung_id;
        DB::table('table_quiz')->where('id', $id)->delete();

        return $lessonId;
    }

    /**
     * Toggle quiz status between published and draft, returning its parent lesson ID.
     *
     * @param int $id
     *
     * @return int|null
     */
    public function toggleQuizStatus(int $id): ?int
    {
        $quiz = DB::table('table_quiz')->where('id', $id)->first();

        if (!$quiz) {
            return null;
        }

        $newStatus = 'published' === $quiz->status ? 'draft' : 'published';
        DB::table('table_quiz')->where('id', $id)->update(['status' => $newStatus, 'updated_at' => now()]);

        return (int)$quiz->hocphan_noidung_id;
    }

    /**
     * Load questions and grouped answers for a quiz.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getQuizQuestionsData(int $id): ?array
    {
        $quiz = DB::table('table_quiz')->where('id', $id)->first();

        if (!$quiz) {
            return null;
        }

        $lesson = DB::table('table_hocphan_noidung')->where('id', $quiz->hocphan_noidung_id)->first();
        $questions = DB::table('table_quiz_question')
            ->where('quiz_id', $id)
            ->orderBy('sort_order')
            ->get();

        $answers = DB::table('table_quiz_answer')
            ->whereIn('question_id', $questions->pluck('id')->toArray())
            ->get()
            ->groupBy('question_id');

        return compact('quiz', 'lesson', 'questions', 'answers');
    }

    /**
     * Store a new quiz question and its answer options.
     *
     * @param int $quizId
     * @param array $data
     *
     * @return void
     */
    public function storeQuestionWithAnswers(int $quizId, array $data): void
    {
        $qId = DB::table('table_quiz_question')->insertGetId([
            'quiz_id' => $quizId,
            'type' => $data['type'],
            'content' => $data['content'],
            'explanation' => $data['explanation'] ?? null,
            'points' => $data['points'] ?? 1,
            'sort_order' => DB::table('table_quiz_question')->where('quiz_id', $quizId)->count() + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $answerTexts = $data['answers'] ?? [];
        $correctIndex = (int)($data['correct_answer'] ?? 0);

        foreach ($answerTexts as $index => $text) {
            if (empty(trim((string)$text))) {
                continue;
            }

            DB::table('table_quiz_answer')->insert([
                'question_id' => $qId,
                'content' => $text,
                'is_correct' => ($index == $correctIndex),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Delete a quiz question and return its parent quiz ID.
     *
     * @param int $id
     *
     * @return int|null
     */
    public function deleteQuestion(int $id): ?int
    {
        $question = DB::table('table_quiz_question')->where('id', $id)->first();

        if (!$question) {
            return null;
        }

        $quizId = (int)$question->quiz_id;
        DB::table('table_quiz_question')->where('id', $id)->delete();

        return $quizId;
    }

    /**
     * Load submitted student attempts for a quiz.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getQuizResultsData(int $id): ?array
    {
        $quiz = DB::table('table_quiz')->where('id', $id)->first();

        if (!$quiz) {
            return null;
        }

        $attempts = DB::table('table_quiz_attempt as qa')
            ->leftJoin('table_sinhvien as sv', 'qa.masv', '=', 'sv.masv')
            ->where('qa.quiz_id', $id)
            ->where('qa.status', 'submitted')
            ->select('qa.*', 'sv.hodem', 'sv.ten')
            ->orderBy('qa.score', 'desc')
            ->get();

        return compact('quiz', 'attempts');
    }
}
