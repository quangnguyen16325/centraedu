<?php

namespace App\Handler\Center\GiangVien;

use App\Constants\CenterClassTypeConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Exports\TeacherAssessmentReportExport;
use App\Repository\Center\TeacherAssessmentReportRepository;
use App\Services\Center\StudentCurriculumService;
use DateTimeImmutable;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TeacherAssessmentReportHandler
{
    public const TEACHER_ROUTE = 'center.gv.assessment-report';

    public const ADMIN_ROUTE = 'ad.center.report.assessmentReport';

    private const LINES = [
        CenterClassTypeConstants::PROGRAM_LINE_JLPT,
        CenterClassTypeConstants::PROGRAM_LINE_KAIWA,
    ];

    private const LINE_LABELS = [
        CenterClassTypeConstants::PROGRAM_LINE_JLPT => 'JLPT',
        CenterClassTypeConstants::PROGRAM_LINE_KAIWA => 'Kaiwa',
    ];

    public function __construct(
        private readonly TeacherAssessmentReportRepository $repository,
        private readonly StudentCurriculumService $curriculumService
    ) {
    }

    /**
     * Build the teacher assessment report page.
     *
     * @param bool $isAdmin
     * @param array $classIds
     * @param array $filters
     * @param string $routeName
     * @param bool $showLineFilter
     *
     * @return array
     */
    public function getPageData(
        bool $isAdmin,
        array $classIds,
        array $filters,
        string $routeName = self::TEACHER_ROUTE,
        bool $showLineFilter = false
    ): array {
        $line = in_array($filters['line'] ?? null, self::LINES, true) ? (string)$filters['line'] : null;
        $availableClasses = $this->repository->getClasses($isAdmin, $classIds);
        $programIdsByClass = $this->curriculumService->getClassProgramIdsForClasses($availableClasses);
        $programIds = array_values(array_unique(array_merge(...array_values($programIdsByClass ?: [[]]))));
        $programs = $this->repository->getProgramsByIds($programIds);
        $scopeLine = $line ?? CenterClassTypeConstants::PROGRAM_LINE_JLPT;
        $lineProgramIdsByClass = collect($programIdsByClass)->map(
            function (array $ids) use ($programs, $scopeLine): ?array {
                $lineIds = array_values(array_filter($ids, function (int $id) use ($programs, $scopeLine): bool {
                    $program = $programs->get($id);

                    return $program && $scopeLine === CenterClassTypeConstants::resolveFromProgram($program);
                }));

                return $lineIds ?: null;
            }
        )->all();
        $classes = $availableClasses;

        if ($line) {
            $classes = $classes->filter(fn (object $item): bool => null !== ($lineProgramIdsByClass[(int)$item->id] ?? null))->values();
        }

        $classId = (int)($filters['class_id'] ?? 0);
        $class = $classes->firstWhere('id', $classId);

        if ($classId && !$class) {
            abort(403);
        }

        $classSearch = trim((string)($filters['class_search'] ?? ''));
        $visibleClasses = $classes->filter(fn ($item) => '' === $classSearch
            || false !== mb_stripos((string)$item->ten_lop, $classSearch)
            || false !== mb_stripos((string)$item->ma_lop, $classSearch))->values();
        $classPage = max(1, (int)($filters['classes_page'] ?? 1));
        $classRows = new LengthAwarePaginator(
            $visibleClasses->forPage($classPage, 10)->values(),
            $visibleClasses->count(),
            10,
            $classPage,
            ['path' => route($routeName), 'query' => array_filter($filters, fn ($value) => null !== $value && '' !== $value)]
        );

        $scopedProgramIds = $line || !$showLineFilter
            ? ($lineProgramIdsByClass[$classId] ?? null)
            : null;
        $assessments = $class ? $this->getClassAssessments($classId, $scopedProgramIds) : collect();
        $assessmentKey = (string)($filters['assessment'] ?? '');
        $assessment = $assessments->firstWhere('key', $assessmentKey);

        if ($assessmentKey && !$assessment) {
            abort(403);
        }

        $assessmentSearch = trim((string)($filters['assessment_search'] ?? ''));
        $visibleAssessments = $assessments->filter(fn ($item) => '' === $assessmentSearch
            || false !== mb_stripos((string)$item->name, $assessmentSearch))->values();
        $assessmentPage = max(1, (int)($filters['assessments_page'] ?? 1));
        $assessmentRows = new LengthAwarePaginator(
            $visibleAssessments->forPage($assessmentPage, 10)->values(),
            $visibleAssessments->count(),
            10,
            $assessmentPage,
            ['path' => route($routeName), 'query' => array_filter($filters, fn ($value) => null !== $value && '' !== $value)]
        );

        $from = $this->validDate($filters['from'] ?? null);
        $to = $this->validDate($filters['to'] ?? null);

        if ($from && $to && $from > $to) {
            abort(422, 'Ngày bắt đầu phải trước ngày kết thúc.');
        }

        $report = $assessment ? $this->buildReport($assessment, $classId, $from, $to) : null;
        $periodFrom = $from ?: ($report['first_submission_date'] ?? null);
        $periodTo = $to ?: now()->toDateString();

        if ($report) {
            $studentSearch = mb_strtolower(trim((string)($filters['student_search'] ?? '')));
            $visibleStudents = $report['students']->filter(fn ($student) => '' === $studentSearch
                || false !== mb_stripos($student['masv'], $studentSearch)
                || false !== mb_stripos($student['name'], $studentSearch))->values();
            $report['filtered_students'] = $visibleStudents;
            $page = max(1, (int)($filters['page'] ?? 1));
            $report['rows'] = new LengthAwarePaginator(
                $visibleStudents->forPage($page, 20)->values(),
                $visibleStudents->count(),
                20,
                $page,
                ['path' => route($routeName), 'query' => array_filter($filters, fn ($value) => null !== $value && '' !== $value)]
            );
        }

        $lines = self::LINE_LABELS;
        $activeLine = $line;
        $reportRoute = $routeName;

        return compact(
            'classes',
            'class',
            'classRows',
            'assessments',
            'assessment',
            'assessmentRows',
            'report',
            'from',
            'to',
            'periodFrom',
            'periodTo',
            'lines',
            'activeLine',
            'showLineFilter',
            'reportRoute'
        );
    }

    /**
     * Download the full report for the selected class and assessment.
     *
     * @param bool $isAdmin
     * @param array $classIds
     * @param array $filters
     * @param bool $showLineFilter
     *
     * @return BinaryFileResponse
     */
    public function download(bool $isAdmin, array $classIds, array $filters, bool $showLineFilter = false): BinaryFileResponse
    {
        $data = $this->getPageData($isAdmin, $classIds, $filters, self::TEACHER_ROUTE, $showLineFilter);

        if (!$data['class'] || !$data['assessment']) {
            abort(422, 'Hãy chọn lớp và bài đánh giá.');
        }

        if ('' !== trim((string)($filters['student_search'] ?? ''))) {
            $data['report']['students'] = $data['report']['filtered_students'];
        }

        $filename = 'bao-cao-ket-qua-lop-' . $data['class']->id . '-' . str_replace(':', '-', $data['assessment']->key) . '.xlsx';

        return Excel::download(
            new TeacherAssessmentReportExport(
                $data['class'],
                $data['assessment'],
                $data['report'],
                $data['from'],
                $data['to']
            ),
            $filename
        );
    }

    /**
     * Get direct and curriculum assessments for one class.
     *
     * @param int $classId
     * @param array|null $jlptProgramIds
     *
     * @return Collection
     */
    private function getClassAssessments(int $classId, ?array $jlptProgramIds): Collection
    {
        $ids = ['exam' => [], 'quiz' => [], 'homework' => []];
        $curriculum = $this->curriculumService->getCurriculaByLhpIds([$classId])[$classId] ?? collect();

        if (null !== $jlptProgramIds) {
            $curriculum = $curriculum->filter(fn (object $chapter): bool => in_array((int)($chapter->program_id ?? 0), $jlptProgramIds, true));
        }

        foreach ($this->curriculumService->flattenLessons($curriculum) as $lesson) {
            $type = match ($lesson->content_type ?? '') {
                'center_exam' => 'exam',
                'quiz' => 'quiz',
                'homework' => 'homework',
                default => null,
            };

            if ($type && (int)($lesson->source_id ?? 0) > 0) {
                $ids[$type][] = (int)$lesson->source_id;
            }
        }

        foreach ($ids as $type => $values) {
            $ids[$type] = array_values(array_unique($values));
        }

        return $this->repository->getAssessments($classId, $ids);
    }

    /**
     * Build student and question statistics for one assessment.
     *
     * @param object $assessment
     * @param int $classId
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    private function buildReport(object $assessment, int $classId, ?string $from, ?string $to): array
    {
        $type = $assessment->type;
        $attempts = $this->repository->getFirstAttempts($type, $assessment->id, $classId, $from, $to);
        $firstSubmittedAt = $attempts->min('homework' === $type ? 'ngay_nop' : 'submitted_at');
        $random = 'exam' === $type && $this->repository->isRandomExam($assessment->id);
        $fixedQuestions = $random ? collect() : $this->scorableQuestions($this->repository->getQuestions($type, $assessment->id));
        $snapshots = $random ? $this->repository->getExamSnapshots($attempts->pluck('id')->all()) : collect();
        $homeworkAnswers = 'homework' === $type
            ? $this->repository->getHomeworkAnswers($attempts->pluck('id')->all())
            : collect();
        $questions = [];
        $students = collect();

        foreach ($fixedQuestions as $index => $question) {
            $key = (string)$question->id;
            $questions[$key] = array_merge(
                ['key' => $key, 'label' => 'Câu ' . ($index + 1), 'correct' => 0, 'wrong' => 0],
                $this->questionPreview($question)
            );
        }

        foreach ($attempts as $attempt) {
            $attemptQuestions = $random
                ? $this->scorableQuestions($this->decodeSnapshots($snapshots->get($attempt->id, collect())))
                : $fixedQuestions;
            $answers = 'homework' === $type
                ? $homeworkAnswers->get($attempt->id, collect())->keyBy('bai_tap_question_id')
                : (json_decode((string)($attempt->answers ?? '{}'), true) ?: []);
            $results = [];

            foreach ($attemptQuestions as $question) {
                $key = $random ? $this->randomQuestionKey($question) : (string)$question->id;

                if (!isset($questions[$key])) {
                    $questions[$key] = [
                        'key' => $key,
                        'label' => 'Câu ' . (count($questions) + 1) . ' · #' . ($question->bank_question_id ?: $question->id),
                        'correct' => 0,
                        'wrong' => 0,
                    ] + $this->questionPreview($question);
                }

                if ('homework' === $type) {
                    $answer = $answers->get($question->id);
                    $correct = $answer && null === $answer->is_correct ? null : (bool)($answer->is_correct ?? false);
                } else {
                    $correct = $this->isCorrect($question, $answers[$question->id] ?? null);
                }

                $results[$key] = $correct;

                if (null !== $correct) {
                    $questions[$key][$correct ? 'correct' : 'wrong']++;
                }
            }

            $graded = collect($results)->filter(fn ($value) => null !== $value);
            $students->push([
                'masv' => (string)$attempt->masv,
                'name' => trim(($attempt->hodem ?? '') . ' ' . ($attempt->ten ?? '')),
                'submitted_at' => 'homework' === $type ? $attempt->ngay_nop : $attempt->submitted_at,
                'score' => 'homework' === $type ? ($attempt->final_score ?? $attempt->diem) : $attempt->score,
                'correct' => $graded->filter(fn ($value) => true === $value)->count(),
                'total' => $graded->count(),
                'results' => $results,
            ]);
        }

        $submittedStudents = $students->keyBy('masv');
        $students = $this->repository->getStudentsForClass($classId)->map(function ($student) use ($submittedStudents) {
            $masv = (string)$student->masv;

            return $submittedStudents->get($masv, [
                'masv' => $masv,
                'name' => trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')),
                'submitted_at' => null,
                'score' => null,
                'correct' => 0,
                'total' => 0,
                'results' => [],
            ]);
        });

        $classStudentCount = $students->count();

        foreach ($questions as &$question) {
            $question['correct_rate'] = $classStudentCount ? round($question['correct'] * 100 / $classStudentCount, 1) : null;
            $question['wrong_rate'] = $classStudentCount ? round(($classStudentCount - $question['correct']) * 100 / $classStudentCount, 1) : null;
            $question['needs_attention'] = null !== $question['wrong_rate'] && $question['wrong_rate'] > 40;
        }
        unset($question);

        return [
            'students' => $students,
            'questions' => array_values($questions),
            'random' => $random,
            'class_student_count' => $classStudentCount,
            'first_submission_date' => $firstSubmittedAt ? substr((string)$firstSubmittedAt, 0, 10) : null,
        ];
    }

    /**
     * Keep questions with automatic right or wrong results.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    private function scorableQuestions(Collection $questions): Collection
    {
        $children = $questions->groupBy(fn ($question) => (int)($question->parent_id ?? 0));

        return $questions->filter(function ($question) use ($children) {
            $type = (string)($question->type ?? $question->question_type ?? '');

            if (in_array($type, KiemTraCuoiHocPhanConstants::MANUAL_GRADING_TYPES, true)
                || 'group_header' === $type) {
                return false;
            }

            if (in_array($type, ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)
                && $children->has((int)$question->id)) {
                return false;
            }

            if (!in_array($type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU', 'VUNG_NONG'], true)
                && collect($question->answers ?? [])->isEmpty() && !isset($question->auto_gradeable)) {
                return false;
            }

            return true;
        })->values();
    }

    /**
     * Decode random exam snapshots without changing stored attempts.
     *
     * @param Collection $rows
     *
     * @return Collection
     */
    private function decodeSnapshots(Collection $rows): Collection
    {
        return $rows->map(function ($row) {
            $question = (object)(json_decode((string)$row->question_snapshot_json, true) ?: []);
            $originalId = (int)($question->id ?? 0);
            $question->id = $originalId ?: (int)($row->bank_question_id ?: $row->id);
            $question->bank_question_id = (int)($row->bank_question_id ?: $originalId);
            $question->type = $question->type ?? $question->loai ?? '';
            $question->answers = collect(json_decode((string)$row->answers_snapshot_json, true) ?: [])
                ->map(fn ($answer) => (object)$answer);

            return $question;
        });
    }

    /**
     * Return a stable key for questions shared across random attempts.
     *
     * @param object $question
     *
     * @return string
     */
    private function randomQuestionKey(object $question): string
    {
        return $question->bank_question_id > 0
            ? 'bank:' . $question->bank_question_id
            : 'content:' . sha1((string)($question->content ?? $question->noi_dung ?? ''));
    }

    /**
     * Prepare question content and answer choices for the report preview.
     *
     * @param object $question
     *
     * @return array
     */
    private function questionPreview(object $question): array
    {
        $answers = collect($question->answers ?? [])
            ->map(fn ($answer) => [
                'content' => (string)($answer->content ?? $answer->text ?? ''),
                'is_correct' => 1 === (int)($answer->is_correct ?? 0),
            ])
            ->filter(fn ($answer) => '' !== trim($answer['content']))
            ->values();

        return [
            'content' => (string)($question->content ?? $question->noi_dung ?? ''),
            'answers' => $answers->pluck('content')->all(),
            'correct_answers' => $answers->where('is_correct', true)->pluck('content')->all(),
        ];
    }

    /**
     * Evaluate an automatically graded answer.
     *
     * @param object $question
     * @param mixed $selected
     *
     * @return bool
     */
    private function isCorrect(object $question, mixed $selected): bool
    {
        if (null === $selected || '' === $selected) {
            return false;
        }

        $type = (string)($question->type ?? '');
        $answers = collect($question->answers ?? []);

        if ('matching' === $type) {
            return is_array($selected) && $answers->every(fn ($answer) => isset($selected[$answer->id]) && (int)$selected[$answer->id] === (int)$answer->id);
        }

        if (in_array($type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'], true)) {
            $options = json_decode((string)($question->options_json ?? '{}'), true) ?: [];
            $blanks = $options['blanks'] ?? [];

            if ($blanks) {
                return is_array($selected) && collect($blanks)->every(fn ($blank) => mb_strtolower(trim((string)($selected[$blank['id']] ?? ''))) === mb_strtolower(trim((string)($blank['correct'] ?? ''))));
            }

            $expected = $options['extracted_answers'] ?? [];

            if ($expected) {
                return is_array($selected) && collect($expected)->every(fn ($value, $index) => mb_strtolower(trim((string)($selected['b_' . $index] ?? ''))) === mb_strtolower(trim((string)$value)));
            }

            preg_match_all('/\[([^\]]+)\]/', (string)($question->content ?? $question->noi_dung ?? ''), $matches);

            return !empty($matches[1]) && is_array($selected) && collect($matches[1])->every(function ($inner, $index) use ($selected) {
                $options = explode('|', $inner);
                $answer = collect($options)->first(fn ($part) => str_starts_with(trim($part), '*')) ?? $options[0];

                return mb_strtolower(trim((string)($selected['b_' . $index] ?? ''))) === mb_strtolower(ltrim(trim($answer), '*'));
            });
        }

        if ('VUNG_NONG' === $type) {
            $options = json_decode((string)($question->options_json ?? '{}'), true) ?: [];

            return is_array($selected) && isset($selected['x'], $selected['y'])
                && collect($options['coords'] ?? [])->contains(fn ($point) => hypot($selected['x'] - $point['x'], $selected['y'] - $point['y']) <= ($point['r'] ?? 20));
        }

        $correctIds = $answers->filter(fn ($answer) => 1 === (int)($answer->is_correct ?? 0))
            ->pluck('id')->map(fn ($id) => (int)$id)->sort()->values()->all();
        $selectedIds = collect(is_array($selected) ? $selected : [$selected])
            ->map(fn ($id) => (int)$id)->sort()->values()->all();

        return $correctIds && $selectedIds === $correctIds;
    }

    /**
     * Keep valid ISO dates only.
     *
     * @param mixed $value
     *
     * @return string|null
     */
    private function validDate(mixed $value): ?string
    {
        $value = (string)$value;
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date && $date->format('Y-m-d') === $value ? $value : null;
    }
}
