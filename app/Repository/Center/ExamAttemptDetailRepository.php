<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use stdClass;

class ExamAttemptDetailRepository
{
    /**
     * Get one submitted attempt with its candidate and exam context.
     *
     * @param int $attemptId
     * @param string|null $examKind
     *
     * @return object|null
     */
    public function getAttempt(int $attemptId, ?string $examKind = null): ?object
    {
        $query = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'ea.exam_id', '=', 'e.id')
            ->leftJoin(
                CenterExamResultConstants::STUDENT_TABLE . ' AS sv',
                DB::raw('ea.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoin(CenterExamResultConstants::LEAD_TABLE . ' AS lead', 'ea.lead_id', '=', 'lead.id')
            ->where('ea.id', $attemptId)
            ->whereIn('ea.status', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES)
            ->select([
                'ea.id',
                'ea.exam_id',
                'ea.masv',
                'ea.answers',
                'ea.score',
                'ea.mc_score_earned',
                'ea.essay_score_earned',
                'ea.status',
                'ea.grading_status',
                'ea.manual_grades',
                'ea.teacher_feedback',
                'ea.participant_type',
                'ea.site_code',
                'ea.lead_id',
                'ea.started_at',
                'ea.submitted_at',
                'ea.created_at',
                'e.title',
                'e.description',
                'e.exam_kind',
                'e.language_code',
                'e.framework_code',
                'e.level_code',
                'e.config_json',
                'e.pass_score',
                'e.pass_points',
                'e.total_score',
                'e.center_lhp_id',
                'sv.hodem',
                'sv.ten AS ten_sv',
                'sv.email AS student_email',
                'sv.dienthoai AS student_phone',
                'lead.ho_ten AS lead_ho_ten',
                'lead.email AS lead_email',
                'lead.phone AS lead_phone',
            ]);

        if (null !== $examKind) {
            $query->where('e.exam_kind', $examKind);
        }

        return $query->first();
    }

    /**
     * Get the immutable snapshot questions or the fixed exam questions.
     *
     * @param int $examId
     * @param int $attemptId
     *
     * @return Collection
     */
    public function getQuestions(int $examId, int $attemptId): Collection
    {
        $snapshotRows = DB::table('table_center_exam_attempt_question')
            ->where('attempt_id', $attemptId)
            ->orderBy('sort_order')
            ->get([
                'id',
                'bank_question_id',
                'section_code',
                'sort_order',
                'points',
                'question_snapshot_json',
                'answers_snapshot_json',
            ]);

        if ($snapshotRows->isNotEmpty()) {
            return $snapshotRows->map(fn (object $row): object => $this->hydrateSnapshotQuestion($row));
        }

        return $this->getFixedQuestions($examId);
    }

    /**
     * Get ordered exam section configuration.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getSections(int $examId): Collection
    {
        return DB::table('table_center_exam_section')->where('exam_id', $examId)
            ->orderBy('sort_order')->get([
                'section_code', 'section_name', 'question_bucket', 'question_count',
                'pass_question_count', 'section_score',
            ]);
    }

    /**
     * Hydrate one question snapshot for the detail service.
     *
     * @param object $row
     *
     * @return object
     */
    private function hydrateSnapshotQuestion(object $row): object
    {
        $question = json_decode((string)($row->question_snapshot_json ?? '{}')) ?: new stdClass();
        $originalQuestionId = (int)($question->id ?? $row->bank_question_id ?? 0);
        $question->id = (int)$row->id;
        $question->original_question_id = $originalQuestionId;
        $question->bank_question_id = (int)($row->bank_question_id ?? 0);
        $question->content = (string)($question->content ?? $question->noi_dung ?? '');
        $question->type = (string)($question->type ?? $question->loai ?? 'multiple_choice');
        $question->explanation = $question->explanation ?? $question->giai_thich ?? null;
        $question->points = (float)$row->points;
        $question->section_code = $row->section_code;
        $question->answers = collect(array_map(
            static fn (mixed $answer): object => (object)$answer,
            json_decode((string)($row->answers_snapshot_json ?? '[]'), true) ?: []
        ));

        return $question;
    }

    /**
     * Get fixed questions and answers in two bounded queries.
     *
     * @param int $examId
     *
     * @return Collection
     */
    private function getFixedQuestions(int $examId): Collection
    {
        $questionColumns = [
            'q.id',
            'q.exam_id',
            'q.type',
            'q.content',
            'q.explanation',
            'q.points',
            'q.sort_order',
        ];

        foreach ([
            'parent_id',
            'options_json',
            'group_ref_id',
            'group_file',
            'group_media_files',
            'section_code',
            'mondai_id',
        ] as $column) {
            if (Schema::hasColumn('table_center_exam_question', $column)) {
                $questionColumns[] = 'q.' . $column;
            }
        }

        $query = DB::table('table_center_exam_question AS q')
            ->where('q.exam_id', $examId)
            ->orderBy('q.sort_order')
            ->orderBy('q.id');

        if (Schema::hasTable('table_center_exam_section') && Schema::hasColumn('table_center_exam_question', 'section_code')) {
            $query->leftJoin('table_center_exam_section AS s', function ($join): void {
                $join->on('s.exam_id', '=', 'q.exam_id')
                    ->on('s.section_code', '=', 'q.section_code');
            });
            $questionColumns[] = 's.section_name';
            $questionColumns[] = 's.skill_code AS section_skill_code';
        }

        if (Schema::hasTable('table_center_exam_mondai') && Schema::hasColumn('table_center_exam_question', 'mondai_id')) {
            $query->leftJoin('table_center_exam_mondai AS m', 'm.id', '=', 'q.mondai_id');
            $questionColumns[] = 'm.mondai_name';
            $questionColumns[] = 'm.instructions AS mondai_instructions';
        }

        $questions = $query->select($questionColumns)->get();
        $questionIds = $questions->pluck('id')->map(static fn (mixed $id): int => (int)$id)->all();

        if (empty($questionIds)) {
            return collect();
        }

        $answers = DB::table('table_center_exam_answer')
            ->whereIn('question_id', $questionIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'question_id',
                'content',
                'is_correct',
                'sort_order',
                'match_content',
            ])
            ->groupBy('question_id');

        return $questions->map(function (object $question) use ($answers): object {
            $question->answers = $answers->get($question->id, collect());

            return $question;
        });
    }
}
