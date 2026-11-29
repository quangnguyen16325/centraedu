<?php

namespace App\Repository\Center;

use App\Entity\Center\CenterExam;
use App\Constants\PlacementTestConstants;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CenterEntranceTestRepository
{
    /**
     * Get filtered entrance tests.
     *
     * @param string|null $status
     * @param string $search
     * @param CarbonImmutable $now
     * @param string|null $from
     * @param string|null $to
     *
     * @return LengthAwarePaginator
     */
    public function getList(?string $status, string $search, CarbonImmutable $now, ?string $from, ?string $to): LengthAwarePaginator
    {
        $query = DB::table('table_center_kiemtra_dauvao AS kt')
            ->leftJoin('table_center_exam AS exam', 'kt.exam_id', '=', 'exam.id')
            ->select([
                'kt.id',
                'kt.exam_id',
                'kt.token',
                'kt.slug',
                'kt.image',
                'kt.status AS test_status',
                'kt.is_public',
                'kt.updated_at',
                'exam.id AS linked_exam_id',
                'exam.title AS linked_exam_title',
                'exam.updated_at AS exam_updated_at',
                DB::raw("COALESCE(NULLIF(kt.title, ''), exam.title, 'Bài kiểm tra đầu vào') AS title"),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.start_time ELSE kt.start_at END AS start_at'),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.end_time ELSE kt.end_at END AS end_at'),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.status ELSE kt.status END AS status'),
            ])
            ->selectSub(
                DB::table('table_center_kiemtra_dauvao_attempt AS attempt')
                    ->whereColumn('attempt.test_id', 'kt.id')
                    ->selectRaw('COUNT(*)'),
                'attempt_count'
            )
            ->selectSub(
                DB::table('table_center_exam_question AS question')
                    ->whereColumn('question.exam_id', 'exam.id')
                    ->selectRaw('MAX(question.updated_at)'),
                'latest_question_updated_at'
            )
            ->selectSub(
                DB::table('table_center_exam_answer AS answer')
                    ->join('table_center_exam_question AS question', 'question.id', '=', 'answer.question_id')
                    ->whereColumn('question.exam_id', 'exam.id')
                    ->selectRaw('MAX(answer.updated_at)'),
                'latest_answer_updated_at'
            );

        $this->applyAvailabilityFilter($query, $status, $now);
        $this->applyOpenPeriodFilter($query, $from, $to);

        if ('' !== $search) {
            $query->where(function (Builder $query) use ($search): void {
                $query->whereRaw('CASE WHEN exam.id IS NOT NULL THEN exam.title ELSE kt.title END LIKE ?', ['%' . $search . '%'])
                    ->orWhere('kt.title', 'LIKE', '%' . $search . '%');
            });
        }

        return $query->orderByDesc('kt.updated_at')->orderByDesc('kt.id')->paginate(20)->withQueryString();
    }

    /**
     * Get entrance test list statistics.
     *
     * @param string|null $status
     * @param string $search
     * @param CarbonImmutable $now
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function getListStatistics(?string $status, string $search, CarbonImmutable $now, ?string $from, ?string $to): array
    {
        $query = DB::table('table_center_kiemtra_dauvao AS kt')
            ->leftJoin('table_center_exam AS exam', 'kt.exam_id', '=', 'exam.id');

        $this->applyAvailabilityFilter($query, $status, $now);
        $this->applyOpenPeriodFilter($query, $from, $to);

        if ('' !== $search) {
            $query->whereRaw('CASE WHEN exam.id IS NOT NULL THEN exam.title ELSE kt.title END LIKE ?', ['%' . $search . '%']);
        }

        $statistics = $query->selectRaw(
            'COUNT(*) AS total, SUM(exam.status = ?) AS published, SUM(exam.status = ?) AS draft, SUM(exam.id IS NOT NULL) AS linked_exams',
            ['published', 'draft']
        )->first();

        return [
            'total' => (int)($statistics->total ?? 0),
            'published' => (int)($statistics->published ?? 0),
            'draft' => (int)($statistics->draft ?? 0),
            'linked_exams' => (int)($statistics->linked_exams ?? 0),
        ];
    }

    /**
     * Get one entrance test.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        return DB::table('table_center_kiemtra_dauvao AS kt')
            ->leftJoin('table_center_exam AS exam', 'kt.exam_id', '=', 'exam.id')
            ->where('kt.id', $id)
            ->select([
                'kt.id',
                'kt.exam_id',
                'kt.image',
                'kt.token',
                'kt.slug',
                'kt.is_public',
                'kt.status AS test_status',
                'kt.created_at',
                'kt.updated_at',
                'exam.id AS linked_exam_id',
                'exam.title AS exam_title',
                DB::raw("COALESCE(NULLIF(kt.title, ''), exam.title, 'Bài kiểm tra đầu vào') AS title"),
                DB::raw("COALESCE(NULLIF(kt.description, ''), exam.description) AS description"),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.start_time ELSE kt.start_at END AS start_at'),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.end_time ELSE kt.end_at END AS end_at'),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.duration_minutes ELSE kt.duration_minutes END AS duration_minutes'),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.pass_score ELSE kt.pass_score END AS pass_score'),
                DB::raw('CASE WHEN exam.id IS NOT NULL THEN exam.status ELSE kt.status END AS status'),
            ])
            ->first();
    }

    /**
     * Get entrance test attempts.
     *
     * @param int $testId
     *
     * @return array
     */
    public function getAttempts(int $testId): array
    {
        return DB::table('table_center_kiemtra_dauvao_attempt AS attempt')
            ->where('attempt.test_id', $testId)
            ->select([
                'attempt.id',
                'attempt.test_id',
                'attempt.masv',
                'attempt.score',
                'attempt.answers_json',
                'attempt.started_at',
                'attempt.finished_at',
                'attempt.created_at',
                'attempt.updated_at',
            ])
            ->orderByDesc('attempt.finished_at')
            ->get()
            ->toArray();
    }

    /**
     * Get existing placement exam choices.
     *
     * @param int|null $testId
     *
     * @return Collection
     */
    public function getPlacementExams(?int $testId): Collection
    {
        return DB::table('table_center_exam')
            ->where('exam_kind', CenterExam::MOCK_TEST_EXAM_KIND)
            ->whereNotIn('id', DB::table('table_center_kiemtra_dauvao')
                ->whereNotNull('exam_id')
                ->when($testId, static fn ($query) => $query->where('id', '!=', $testId))
                ->select('exam_id'))
            ->orderBy('title')
            ->get(['id', 'title', 'status']);
    }

    /**
     * Create an entrance test.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::transaction(function () use ($data): int {
            $exam = $this->lockAvailableExam((int)$data['exam_id']);
            $this->assertExamNotLinked((int)$exam->id);
            $this->updateExamDetails((int)$exam->id, $data);

            $status = $data['status'] ?? 'public';
            $isPublic = !in_array($status, ['private', 'draft'], true) && (!isset($data['is_public']) || (bool)$data['is_public']);

            return (int)DB::table('table_center_kiemtra_dauvao')->insertGetId([
                'program_id' => null,
                'exam_id' => $exam->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'image' => $data['image'] ?? PlacementTestConstants::DEFAULT_IMAGE,
                'token' => Str::random(32),
                'slug' => Str::slug($data['title']) . '-' . Str::random(6),
                'status' => $status,
                'is_public' => $isPublic ? 1 : 0,
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
                'duration_minutes' => $exam->duration_minutes,
                'pass_score' => $exam->pass_score,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Update an entrance test.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data): bool {
            $test = DB::table('table_center_kiemtra_dauvao')->where('id', $id)->lockForUpdate()->first();

            if (!$test) {
                return false;
            }

            $exam = $this->lockAvailableExam((int)$data['exam_id']);
            $this->assertExamNotLinked((int)$exam->id, $id);
            $this->updateExamDetails((int)$exam->id, $data);

            $status = $data['status'] ?? $test->status ?? 'public';
            $isPublic = !in_array($status, ['private', 'draft'], true) && (!isset($data['is_public']) || (bool)$data['is_public']);

            $values = [
                'program_id' => null,
                'exam_id' => $exam->id,
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status' => $status,
                'is_public' => $isPublic ? 1 : 0,
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
                'duration_minutes' => $exam->duration_minutes,
                'pass_score' => $exam->pass_score,
                'updated_at' => now(),
            ];

            if (empty($test->token)) {
                $values['token'] = Str::random(32);
                $values['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
            }

            if (array_key_exists('image', $data)) {
                $values['image'] = $data['image'];
            }

            return DB::table('table_center_kiemtra_dauvao')->where('id', $id)->update($values) >= 0;
        });
    }

    /**
     * Toggle public/private status of an entrance test.
     *
     * @param int $id
     *
     * @return array
     */
    public function toggleStatus(int $id): array
    {
        return DB::transaction(function () use ($id): array {
            $test = DB::table('table_center_kiemtra_dauvao')->where('id', $id)->lockForUpdate()->first();

            if (!$test) {
                throw new DomainException('Bài kiểm tra không tồn tại.');
            }

            $isCurrentlyPublic = !in_array($test->status, ['private', 'draft'], true) && ($test->is_public ?? 1);
            $newStatus = $isCurrentlyPublic ? 'private' : 'public';
            $newIsPublic = $isCurrentlyPublic ? 0 : 1;

            $updateData = [
                'status' => $newStatus,
                'is_public' => $newIsPublic,
                'updated_at' => now(),
            ];

            if (empty($test->token)) {
                $updateData['token'] = Str::random(32);
                $updateData['slug'] = Str::slug($test->title) . '-' . Str::random(6);
            }

            DB::table('table_center_kiemtra_dauvao')->where('id', $id)->update($updateData);

            if ($test->exam_id) {
                DB::table('table_center_exam')->where('id', $test->exam_id)->update([
                    'status' => $newIsPublic ? 'published' : 'closed',
                    'updated_at' => now(),
                ]);
                ExamRepository::forgetExamCache((int)$test->exam_id);
            }

            return [
                'id' => $id,
                'status' => $newStatus,
                'is_public' => $newIsPublic,
                'status_label' => $newIsPublic ? 'Đang mở (Public)' : 'Riêng tư (Private)',
            ];
        });
    }

    /**
     * Delete an entrance test and its legacy questions and attempts.
     *
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        DB::table('table_center_kiemtra_dauvao_answer')
            ->whereIn('question_id', DB::table('table_center_kiemtra_dauvao_question')->where('test_id', $id)->pluck('id'))
            ->delete();
        DB::table('table_center_kiemtra_dauvao_question')->where('test_id', $id)->delete();
        DB::table('table_center_kiemtra_dauvao_attempt')->where('test_id', $id)->delete();

        return DB::table('table_center_kiemtra_dauvao')->where('id', $id)->delete() > 0;
    }

    /**
     * Get entrance test questions and answers.
     *
     * @param int $testId
     *
     * @return array
     */
    public function getQuestions(int $testId): array
    {
        $questions = DB::table('table_center_kiemtra_dauvao_question')
            ->where('test_id', $testId)
            ->orderBy('sort_order')
            ->get(['id', 'test_id', 'content', 'type', 'explanation', 'points', 'sort_order', 'created_at', 'updated_at']);

        if ($questions->isEmpty()) {
            return [];
        }

        $answers = DB::table('table_center_kiemtra_dauvao_answer')
            ->whereIn('question_id', $questions->pluck('id'))
            ->orderBy('id')
            ->get(['id', 'question_id', 'content', 'is_correct', 'created_at', 'updated_at'])
            ->groupBy('question_id');

        foreach ($questions as $question) {
            $question->answers = $answers->get($question->id, collect())->all();
        }

        return $questions->all();
    }

    /**
     * Find the owning entrance test for a legacy question.
     *
     * @param int $questionId
     *
     * @return int|null
     */
    public function getQuestionTestId(int $questionId): ?int
    {
        $testId = DB::table('table_center_kiemtra_dauvao_question')
            ->where('id', $questionId)
            ->value('test_id');

        return $testId ? (int)$testId : null;
    }

    /**
     * Add a question to an entrance test.
     *
     * @param int $testId
     * @param array $data
     *
     * @return int
     */
    public function addQuestion(int $testId, array $data): int
    {
        $maxOrder = DB::table('table_center_kiemtra_dauvao_question')
            ->where('test_id', $testId)
            ->max('sort_order') ?? 0;
        $questionId = (int)DB::table('table_center_kiemtra_dauvao_question')->insertGetId([
            'test_id' => $testId,
            'type' => $data['type'] ?? 'single',
            'content' => $data['content'],
            'explanation' => $data['explanation'] ?? null,
            'points' => $data['points'] ?? 1,
            'sort_order' => $maxOrder + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $timestamp = now();
        $answers = [];

        foreach ($data['answers'] ?? [] as $answer) {
            $answers[] = [
                'question_id' => $questionId,
                'content' => $answer['content'],
                'is_correct' => $answer['is_correct'] ?? 0,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ];
        }

        if ($answers) {
            DB::table('table_center_kiemtra_dauvao_answer')->insert($answers);
        }

        return $questionId;
    }

    /**
     * Delete an entrance test question.
     *
     * @param int $questionId
     *
     * @return bool
     */
    public function deleteQuestion(int $questionId): bool
    {
        DB::table('table_center_kiemtra_dauvao_answer')->where('question_id', $questionId)->delete();

        return DB::table('table_center_kiemtra_dauvao_question')->where('id', $questionId)->delete() > 0;
    }

    /**
     * Filter by the availability status shown in the placement test list.
     *
     * @param Builder $query
     * @param string|null $status
     * @param CarbonImmutable $now
     *
     * @return void
     */
    private function applyAvailabilityFilter(Builder $query, ?string $status, CarbonImmutable $now): void
    {
        if (null === $status) {
            return;
        }

        $currentTime = $now->toDateTimeString();
        $start = 'CASE WHEN exam.id IS NOT NULL THEN exam.start_time ELSE kt.start_at END';
        $end = 'CASE WHEN exam.id IS NOT NULL THEN exam.end_time ELSE kt.end_at END';

        if ('private' === $status) {
            $query->where(function (Builder $q): void {
                $q->where('kt.status', 'private')
                    ->orWhere('kt.is_public', 0)
                    ->orWhere('exam.status', 'closed');
            });

            return;
        }

        // For non-private filters, exclude private
        $query->where(function (Builder $q): void {
            $q->whereNull('kt.is_public')->orWhere('kt.is_public', 1);
        })->where(function (Builder $q): void {
            $q->whereNull('kt.status')->orWhere('kt.status', '!=', 'private');
        });

        if ('ended' === $status) {
            $query->whereRaw("$end IS NOT NULL AND $end < ?", [$currentTime]);

            return;
        }

        if ('upcoming' === $status) {
            $query->whereRaw("$start IS NOT NULL AND $start > ?", [$currentTime]);

            return;
        }

        if ('open' === $status) {
            $query->whereRaw("($start IS NULL OR $start <= ?)", [$currentTime])
                ->whereRaw("($end IS NULL OR $end >= ?)", [$currentTime]);

            return;
        }
    }

    /**
     * Keep tests whose opening period overlaps the selected date range.
     *
     * @param Builder $query
     * @param string|null $from
     * @param string|null $to
     *
     * @return void
     */
    private function applyOpenPeriodFilter(Builder $query, ?string $from, ?string $to): void
    {
        if (null === $from && null === $to) {
            return;
        }

        $start = 'CASE WHEN exam.id IS NOT NULL THEN exam.start_time ELSE kt.start_at END';
        $end = 'CASE WHEN exam.id IS NOT NULL THEN exam.end_time ELSE kt.end_at END';
        $query->whereRaw("($start IS NOT NULL OR $end IS NOT NULL)");

        if (null !== $from) {
            $query->whereRaw("($end IS NULL OR $end >= ?)", [$from . ' 00:00:00']);
        }

        if (null !== $to) {
            $nextDay = CarbonImmutable::parse($to)->addDay()->toDateString() . ' 00:00:00';
            $query->whereRaw("($start IS NULL OR $start < ?)", [$nextDay]);
        }
    }

    /**
     * Lock a placement exam before changing its shared details.
     *
     * @param int $examId
     *
     * @return object
     */
    private function lockAvailableExam(int $examId): object
    {
        $exam = DB::table('table_center_exam')
            ->where('id', $examId)
            ->where('exam_kind', CenterExam::MOCK_TEST_EXAM_KIND)
            ->lockForUpdate()
            ->first(['id', 'status', 'duration_minutes', 'pass_score']);

        if (!$exam) {
            throw new DomainException('Đề thi thử đã chọn không còn tồn tại.');
        }

        return $exam;
    }

    /**
     * Ensure a placement exam belongs to only one entrance test.
     *
     * @param int $examId
     * @param int|null $excludeTestId
     *
     * @return void
     */
    private function assertExamNotLinked(int $examId, ?int $excludeTestId = null): void
    {
        $query = DB::table('table_center_kiemtra_dauvao')->where('exam_id', $examId);

        if (null !== $excludeTestId) {
            $query->where('id', '!=', $excludeTestId);
        }

        if ($query->exists()) {
            throw new DomainException('Đề thi thử đã được liên kết với bài kiểm tra khác.');
        }
    }

    /**
     * Save the fields consumed by the actual student exam flow.
     *
     * @param int $examId
     * @param array $data
     *
     * @return void
     */
    private function updateExamDetails(int $examId, array $data): void
    {
        $update = [
            'updated_at' => now(),
        ];

        if (!empty($data['start_at'])) {
            $update['start_time'] = $data['start_at'];
        }

        if (!empty($data['end_at'])) {
            $update['end_time'] = $data['end_at'];
        }

        DB::table('table_center_exam')->where('id', $examId)->update($update);
        ExamRepository::forgetExamCache($examId);
    }
}
