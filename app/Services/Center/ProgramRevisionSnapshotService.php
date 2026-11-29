<?php

namespace App\Services\Center;

use App\Repository\Center\ProgramRevisionSourceRepository;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use JsonException;
use RuntimeException;

class ProgramRevisionSnapshotService
{
    /**
     * Prepare a reader for program learning content.
     *
     * @param ProgramRevisionSourceRepository $sourceRepository
     *
     * @return void
     */
    public function __construct(
        private readonly ProgramRevisionSourceRepository $sourceRepository
    ) {
    }

    /**
     * Capture the current program and its related learning content.
     *
     * @param int $programId
     * @param bool $strict
     *
     * @throws JsonException|ModelNotFoundException|RuntimeException
     *
     * @return array
     */
    public function capture(int $programId, bool $strict = true): array
    {
        $program = $this->sourceRepository->find('program', $programId);

        if (null === $program) {
            throw new ModelNotFoundException();
        }

        $assignments = $this->sourceRepository->listByIds(
            'program_subject', 'program_id', [$programId]
        );
        $subjectIds = $this->ids($assignments, 'id_hocphan');
        $subjects = $this->sourceRepository->listByIds('subject', 'id', $subjectIds);

        $subjectsById = array_column($subjects, null, 'id');
        $missingReferences = [];
        $this->checkReferences(
            'subject', $subjectIds, $subjects, $strict, $missingReferences
        );
        $sourceIds = [
            'lesson' => [],
            'document' => [],
            'homework' => [],
            'template_exam' => [],
            'center_exam' => [],
            'survey' => [],
        ];

        foreach ($assignments as $assignment) {
            $subject = $subjectsById[(int)$assignment['id_hocphan']] ?? null;

            if (null === $subject) {
                continue;
            }

            $sessionsJson = $assignment['sessions_json'] ?? $subject['sessions_json'] ?? null;
            $sessions = null === $sessionsJson || '' === $sessionsJson
                ? []
                : json_decode((string)$sessionsJson, true);

            if (!is_array($sessions)) {
                if ($strict) {
                    throw new RuntimeException('A program subject has invalid session data.');
                }

                $missingReferences[] = [
                    'type' => 'sessions_json',
                    'id' => (int)$assignment['id'],
                ];

                continue;
            }

            foreach ($sessions as $session) {
                if (!is_array($session)) {
                    continue;
                }

                $items = $session['comps'] ?? $session['items'] ?? [];

                if (!is_array($items)) {
                    if ($strict) {
                        throw new RuntimeException('A program session has invalid content data.');
                    }

                    $missingReferences[] = [
                        'type' => 'session_items',
                        'id' => (int)$assignment['id'],
                    ];

                    continue;
                }

                foreach ($items as $item) {
                    if (!is_array($item)) {
                        continue;
                    }

                    $type = $this->sourceTypeForItem((string)($item['type'] ?? ''));
                    $sourceId = $item['sourceId'] ?? null;

                    if (null !== $type && is_numeric($sourceId) && (int)$sourceId > 0) {
                        $sourceIds[$type][] = (int)$sourceId;
                    }
                }
            }
        }

        $programExams = $this->sourceRepository->listByIds(
            'program_exam', 'program_id', [$programId]
        );
        $programSurveys = $this->sourceRepository->listByIds(
            'program_survey', 'program_id', [$programId]
        );
        $sourceIds['center_exam'] = array_merge(
            $sourceIds['center_exam'],
            $this->ids($programExams, 'exam_id')
        );
        $sourceIds['survey'] = array_merge(
            $sourceIds['survey'],
            $this->ids($programSurveys, 'survey_id')
        );

        $lessons = array_values(array_filter(
            $this->sourceRepository->listByIds('lesson', 'id', $sourceIds['lesson']),
            static fn (array $lesson): bool => empty($lesson['center_lhp_id'])
        ));
        $documents = $this->mergeRows(
            $this->sourceRepository->listByIds('document', 'id', $sourceIds['document']),
            $this->sourceRepository->listByIds('document', 'program_id', [$programId])
        );
        $homeworks = $this->mergeRows(
            $this->sourceRepository->listByIds('homework', 'id', $sourceIds['homework']),
            $this->sourceRepository->listByIds('homework', 'program_id', [$programId])
        );
        $templateExams = $this->sourceRepository->listByIds('template_exam', 'id', $sourceIds['template_exam']);
        $centerExams = $this->sourceRepository->listByIds(
            'center_exam', 'id', $sourceIds['center_exam']
        );
        $surveys = $this->mergeRows(
            $this->sourceRepository->listByIds('survey', 'id', $sourceIds['survey']),
            $this->sourceRepository->listByIds('survey', 'program_id', [$programId])
        );

        foreach ([
            'lesson' => $lessons,
            'document' => $documents,
            'homework' => $homeworks,
            'template_exam' => $templateExams,
            'center_exam' => $centerExams,
            'survey' => $surveys,
        ] as $type => $rows) {
            $this->checkReferences(
                $type, $sourceIds[$type], $rows, $strict, $missingReferences
            );
        }
        $questionIds = [];
        $groupIds = [];

        foreach ($templateExams as $exam) {
            $content = json_decode((string)($exam['noi_dung_json'] ?? ''), true);

            if (is_array($content)) {
                $questionIds = array_merge($questionIds, $content['question_ids'] ?? []);
                $groupIds = array_merge($groupIds, $content['group_ids'] ?? []);
            }
        }

        $homeworkIds = $this->ids($homeworks, 'id');
        $homeworkQuestions = $this->sourceRepository->listByIds(
            'homework_question', 'bai_tap_id', $homeworkIds
        );

        foreach ($homeworkQuestions as $question) {
            $questionId = $question['question_id'] ?? null;

            if (is_numeric($questionId)) {
                $questionIds[] = (int)$questionId;
            }
        }

        $groups = $this->sourceRepository->listByIds('question_group', 'id', $groupIds);
        $groupItems = $this->sourceRepository->listByIds(
            'question_group_item', 'group_id', $this->ids($groups, 'id')
        );
        $questions = $this->mergeRows(
            $this->sourceRepository->listByIds('question', 'id', $questionIds),
            $this->sourceRepository->listByIds('question', 'id', $this->ids($groupItems, 'question_id'))
        );
        $questions = $this->mergeRows(
            $questions,
            $this->sourceRepository->listByIds('question', 'parent_id', $this->ids($questions, 'id'))
        );
        $centerExamQuestions = $this->sourceRepository->listByIds(
            'center_exam_question', 'exam_id', $this->ids($centerExams, 'id')
        );

        return [
            'program' => $program,
            'cdrs' => $this->sourceRepository->listByIds('program_cdr', 'program_id', [$programId]),
            'faqs' => $this->mergeRows(
                $this->sourceRepository->listByIds('faq', 'program_id', [$programId]),
                $this->sourceRepository->listByIds('faq', 'monhoc_id', $subjectIds)
            ),
            'certificate_template' => !empty($program['cert_template_id'])
                ? $this->sourceRepository->find(
                    'certificate_template', (int)$program['cert_template_id']
                )
                : null,
            'subject_assignments' => $assignments,
            'subjects' => $subjects,
            'lessons' => $lessons,
            'lesson_versions' => $this->sourceRepository->listByIds(
                'lesson_version', 'baigiang_id', $this->ids($lessons, 'id')
            ),
            'documents' => $documents,
            'homeworks' => $homeworks,
            'homework_items' => $this->sourceRepository->listByIds(
                'homework_item', 'bai_tap_id', $homeworkIds
            ),
            'homework_files' => $this->sourceRepository->listByIds(
                'homework_file', 'bai_tap_id', $homeworkIds
            ),
            'homework_questions' => $homeworkQuestions,
            'template_exams' => $templateExams,
            'questions' => $questions,
            'question_groups' => $groups,
            'question_group_items' => $groupItems,
            'program_exams' => $programExams,
            'center_exams' => $centerExams,
            'center_exam_questions' => $centerExamQuestions,
            'center_exam_answers' => $this->sourceRepository->listByIds(
                'center_exam_answer', 'question_id', $this->ids($centerExamQuestions, 'id')
            ),
            'program_surveys' => $programSurveys,
            'surveys' => $surveys,
            'survey_questions' => $this->sourceRepository->listByIds(
                'survey_question', 'survey_id', $this->ids($surveys, 'id')
            ),
            'missing_references' => $missingReferences,
        ];
    }

    /**
     * Match a session item to its content table.
     *
     * @param string $type
     *
     * @return string|null
     */
    private function sourceTypeForItem(string $type): ?string
    {
        return match ($type) {
            'video', 'audio', 'scorm', 'xapi' => 'lesson',
            'doc' => 'document',
            'hw' => 'homework',
            'exam' => 'template_exam',
            'center_exam' => 'center_exam',
            'survey' => 'survey',
            default => null,
        };
    }

    /**
     * Collect unique positive identifiers from snapshot rows.
     *
     * @param array $rows
     * @param string $key
     *
     * @return array
     */
    private function ids(array $rows, string $key): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn (array $row): int => (int)($row[$key] ?? 0),
            $rows
        ))));
    }

    /**
     * Merge content rows by identifier in deterministic order.
     *
     * @param array ...$groups
     *
     * @return array
     */
    private function mergeRows(array ...$groups): array
    {
        $rowsById = [];

        foreach ($groups as $rows) {
            foreach ($rows as $row) {
                $rowsById[(int)$row['id']] = $row;
            }
        }

        ksort($rowsById);

        return array_values($rowsById);
    }

    /**
     * Record missing legacy references or reject an incomplete publication.
     *
     * @param string $type
     * @param array $expectedIds
     * @param array $rows
     * @param bool $strict
     * @param array $missingReferences
     *
     * @return void
     */
    private function checkReferences(
        string $type,
        array $expectedIds,
        array $rows,
        bool $strict,
        array &$missingReferences
    ): void {
        $missingIds = array_diff(
            array_unique(array_map('intval', $expectedIds)),
            $this->ids($rows, 'id')
        );

        if ($strict && !empty($missingIds)) {
            throw new RuntimeException('A program content reference is missing: ' . $type);
        }

        foreach ($missingIds as $id) {
            $missingReferences[] = ['type' => $type, 'id' => (int)$id];
        }
    }
}
