<?php

namespace App\Repository\Center;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TeacherAssessmentReportRepository
{
    /**
     * Get classes visible to the teacher.
     *
     * @param bool $isAdmin
     * @param array $classIds
     *
     * @return Collection
     */
    public function getClasses(bool $isAdmin, array $classIds): Collection
    {
        $query = DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->select('id', 'ten_lop', 'ma_lop', 'program_id', 'programs_json', 'khoa_hoc_id');

        if (!$isAdmin) {
            $query->whereIn('id', $classIds ?: [0]);
        }

        return $query->orderBy('ten_lop')->orderBy('id')->get();
    }

    /**
     * Get program types for the available classes.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramsByIds(array $programIds): Collection
    {
        if (!$programIds) {
            return collect();
        }

        return DB::table('table_center_program')
            ->whereIn('id', $programIds)
            ->whereNull('deleted_at')
            ->get(['id', 'ten', 'tags', 'program_line'])
            ->keyBy('id');
    }

    /**
     * Get enrolled students for one class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getStudentsForClass(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', function ($join) {
                $join->on(DB::raw('student.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'));
            })
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->select('student.masv', 'student.hodem', 'student.ten')
            ->distinct()
            ->orderBy('student.hodem')
            ->orderBy('student.ten')
            ->get();
    }

    /**
     * Get class assessments from direct and curriculum assignments.
     *
     * @param int $classId
     * @param array $curriculumIds
     *
     * @return Collection
     */
    public function getAssessments(int $classId, array $curriculumIds): Collection
    {
        $sources = [
            'exam' => ['table_center_exam', 'title'],
            'quiz' => ['table_center_quiz', 'title'],
            'homework' => ['table_center_bai_tap', 'ten'],
        ];
        $assessments = collect();

        foreach ($sources as $type => [$table, $nameColumn]) {
            $query = DB::table($table)
                ->where(function ($query) use ($classId, $curriculumIds, $type) {
                    $query->where('center_lhp_id', $classId);

                    if (!empty($curriculumIds[$type])) {
                        $query->orWhereIn('id', $curriculumIds[$type]);
                    }
                });

            if ('homework' === $type) {
                $query->where(function ($query) {
                    $query->whereNull('trang_thai')->orWhere('trang_thai', '<>', 'draft');
                });
            }

            foreach ($query->get(['id', $nameColumn . ' AS name']) as $row) {
                $assessments->push((object)[
                    'key' => $type . ':' . $row->id,
                    'type' => $type,
                    'type_label' => match ($type) {
                        'homework' => 'Bài tập',
                        'quiz' => 'Bài kiểm tra',
                        default => 'Bài thi',
                    },
                    'id' => (int)$row->id,
                    'name' => $row->name,
                ]);
            }
        }

        return $assessments->sortBy(fn ($row) => [$row->type, mb_strtolower((string)$row->name)])->values();
    }

    /**
     * Get the first completed attempt per student within the date range.
     *
     * @param string $type
     * @param int $assessmentId
     * @param int $classId
     * @param string|null $from
     * @param string|null $to
     *
     * @return Collection
     */
    public function getFirstAttempts(string $type, int $assessmentId, int $classId, ?string $from, ?string $to): Collection
    {
        $table = match ($type) {
            'exam' => 'table_center_exam_attempt',
            'quiz' => 'table_center_quiz_attempt',
            default => 'table_center_bai_tap_nop',
        };
        $idColumn = match ($type) {
            'exam' => 'exam_id',
            'quiz' => 'quiz_id',
            default => 'bai_tap_id',
        };
        $dateColumn = 'homework' === $type ? 'ngay_nop' : 'submitted_at';
        $toExclusive = $to ? Carbon::parse($to)->addDay()->toDateString() . ' 00:00:00' : null;
        $query = DB::table($table . ' AS attempt')
            ->join('table_sinhvien AS student', function ($join) {
                $join->on(DB::raw('student.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('attempt.masv COLLATE utf8mb4_unicode_ci'));
            })
            ->where('attempt.' . $idColumn, $assessmentId)
            ->whereNotNull('attempt.' . $dateColumn)
            ->whereExists(function ($query) use ($classId) {
                $query->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS enrollment')
                    ->whereRaw('enrollment.masv COLLATE utf8mb4_unicode_ci = attempt.masv COLLATE utf8mb4_unicode_ci')
                    ->where('enrollment.center_lhp_id', $classId)
                    ->where('enrollment.trang_thai', 0);
            })
            ->select('attempt.*', 'student.hodem', 'student.ten')
            ->orderBy('attempt.' . $dateColumn)
            ->orderBy('attempt.id');

        if ('homework' === $type) {
            $query->where('attempt.submit_status', '<>', 'draft')
                ->where(function ($query) use ($classId) {
                    $query->whereNull('attempt.center_lhp_id')->orWhere('attempt.center_lhp_id', $classId);
                });
        }

        if ($from) {
            $query->where('attempt.' . $dateColumn, '>=', $from . ' 00:00:00');
        }

        if ($toExclusive) {
            $query->where('attempt.' . $dateColumn, '<', $toExclusive);
        }

        $query->whereNotExists(function ($query) use ($table, $idColumn, $dateColumn, $classId, $from, $toExclusive, $type) {
            $query->selectRaw('1')
                ->from($table . ' AS previous')
                ->whereColumn('previous.' . $idColumn, 'attempt.' . $idColumn)
                ->whereColumn('previous.masv', 'attempt.masv')
                ->where(function ($query) use ($dateColumn) {
                    $query->whereColumn('previous.' . $dateColumn, '<', 'attempt.' . $dateColumn)
                        ->orWhere(function ($query) use ($dateColumn) {
                            $query->whereColumn('previous.' . $dateColumn, 'attempt.' . $dateColumn)
                                ->whereColumn('previous.id', '<', 'attempt.id');
                        });
                });

            if ('homework' === $type) {
                $query->where('previous.submit_status', '<>', 'draft')
                    ->where(function ($query) use ($classId) {
                        $query->whereNull('previous.center_lhp_id')->orWhere('previous.center_lhp_id', $classId);
                    });
            }

            if ($from) {
                $query->where('previous.' . $dateColumn, '>=', $from . ' 00:00:00');
            }

            if ($toExclusive) {
                $query->where('previous.' . $dateColumn, '<', $toExclusive);
            }
        });

        return $query->get();
    }

    /**
     * Get fixed questions and their correct answer options.
     *
     * @param string $type
     * @param int $assessmentId
     *
     * @return Collection
     */
    public function getQuestions(string $type, int $assessmentId): Collection
    {
        if ('homework' === $type) {
            return DB::table('table_center_bai_tap_questions')
                ->where('bai_tap_id', $assessmentId)
                ->where('auto_gradeable', 1)
                ->orderBy('thu_tu')
                ->orderBy('id')
                ->get();
        }

        $questionTable = 'exam' === $type ? 'table_center_exam_question' : 'table_center_quiz_question';
        $answerTable = 'exam' === $type ? 'table_center_exam_answer' : 'table_center_quiz_answer';
        $questions = DB::table($questionTable)
            ->where('exam' === $type ? 'exam_id' : 'quiz_id', $assessmentId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $answers = $questions->isEmpty()
            ? collect()
            : DB::table($answerTable)->whereIn('question_id', $questions->pluck('id'))->get()->groupBy('question_id');

        return $questions->each(function ($question) use ($answers) {
            $question->answers = $answers->get($question->id, collect());
        });
    }

    /**
     * Get random exam question snapshots for selected attempts.
     *
     * @param array $attemptIds
     *
     * @return Collection
     */
    public function getExamSnapshots(array $attemptIds): Collection
    {
        if (!$attemptIds) {
            return collect();
        }

        return DB::table('table_center_exam_attempt_question')
            ->whereIn('attempt_id', $attemptIds)
            ->orderBy('attempt_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy('attempt_id');
    }

    /**
     * Get stored per-question homework grading results.
     *
     * @param array $submissionIds
     *
     * @return Collection
     */
    public function getHomeworkAnswers(array $submissionIds): Collection
    {
        if (!$submissionIds) {
            return collect();
        }

        return DB::table('table_center_bai_tap_submission_answers')
            ->whereIn('submission_id', $submissionIds)
            ->get()
            ->groupBy('submission_id');
    }

    /**
     * Check whether an exam uses a different question set per attempt.
     *
     * @param int $examId
     *
     * @return bool
     */
    public function isRandomExam(int $examId): bool
    {
        return 'random_per_student' === DB::table('table_center_exam')->where('id', $examId)->value('question_generation_mode');
    }
}
