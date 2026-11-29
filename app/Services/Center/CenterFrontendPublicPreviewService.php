<?php

namespace App\Services\Center;

use App\Repository\Center\CenterFrontendRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class CenterFrontendPublicPreviewService
{
    public function __construct(
        private readonly CourseReviewService $courseReviewService,
        private readonly CenterFrontendRepository $repository,
        private readonly CenterFrontendCatalogService $catalogService,
        private readonly CenterFrontendProgramSessionService $programSessionService
    ) {
    }

    /**
     * Get course preview view data.
     *
     * @param int $id
     * @param int|null $leadId
     *
     * @return array|null
     */
    public function getCoursePreviewData(int $id, ?int $leadId = null): ?array
    {
        $course = $this->repository->findCoursePreviewById($id);

        if (!$course) {
            return null;
        }

        $lessons = $this->repository->getCoursePreviewLessons($id);
        $isFree = 0 == ($course->hoc_phi ?? 0) || 'free' === ($course->access_type ?? 'paid');
        $hasAccess = $leadId ? $this->repository->leadHasCourseAccess($leadId, $id) : false;

        $classEnrolled = $this->repository->countCourseClassEnrollments($id);
        $courseAccessCount = $this->repository->countCourseAccessRecords($id);
        $course->total_students = max($classEnrolled, $courseAccessCount);

        return compact('course', 'lessons', 'isFree', 'hasAccess');
    }

    /**
     * Get data for course detail page.
     *
     * @param int $id
     * @param int|null $leadId
     *
     * @return array|null
     */
    public function getCourseDetailData(int $id, ?int $leadId): ?array
    {
        $course = $this->repository->getCourseDetail($id);

        if (!$course) {
            return null;
        }

        $classes = $this->repository->getCourseClasses($id);
        $classes = $this->mapClassesWithStatistics($classes);
        $primaryClassId = $classes->first()->id ?? null;

        $this->applyCourseEnrollmentSummary($course, $id);

        $programIds = $this->programSessionService->getOrderedCourseProgramIds($course, $classes);
        $programs = $this->fetchProgramsWithCurriculum($id, $programIds);

        $lessons = $this->repository->getLessonsWithChapters($primaryClassId);
        $lessonGroups = $this->buildLessonGroups($lessons);
        $lessons = $this->repository->getActiveLessonsByClassId($primaryClassId);

        $isFreeCourse = (($course->hoc_phi ?? 0) == 0) || (($course->access_type ?? '') === 'free');
        $previewProgram = $programs->first(fn ($program) => ($program->curriculum ?? collect())->isNotEmpty());
        $previewProgramId = $previewProgram ? (int)$previewProgram->id : null;
        [$demoGroup, $demoLesson] = $this->buildDemoPreviewData(
            $programs,
            $lessonGroups,
            $isFreeCourse
        );

        $reviewData = $this->buildCourseReviewData($id, $leadId);
        $ownedCourseAction = $this->catalogService->resolveOwnedCourseAction($id, $leadId);
        $inCart = in_array($id, $this->catalogService->getCartCourseIds($leadId), true);

        return array_merge(
            $reviewData,
            compact(
                'course',
                'classes',
                'programs',
                'lessons',
                'previewProgramId',
                'lessonGroups',
                'demoGroup',
                'demoLesson',
                'ownedCourseAction',
                'inCart'
            )
        );
    }

    /**
     * Get a read-only homework preview from a course's public curriculum.
     *
     * @param int $courseId
     * @param int $homeworkId
     *
     * @return array|null
     */
    public function getPublicHomeworkPreviewData(int $courseId, int $homeworkId): ?array
    {
        $courseData = $this->getCourseDetailData($courseId, null);

        if (!$courseData) {
            return null;
        }

        if (!$this->canPreviewCourseContent($courseData, $homeworkId, ['hw', 'homework'])) {
            return null;
        }

        $homework = $this->repository->getPublicHomeworkPreview($homeworkId);

        if (!$homework) {
            return null;
        }

        $materials = $this->repository->getPublicHomeworkMaterials($homeworkId)
            ->map(fn ($file) => [
                'name' => $file->file_name ?: basename((string)$file->file_path),
                'note' => $file->ghi_chu,
                'url' => $this->resolvePublicHomeworkFileUrl($file->file_path),
            ])
            ->filter(fn (array $file) => null !== $file['url'])
            ->values();

        if (!empty($homework->file_path)) {
            $primaryUrl = $this->resolvePublicHomeworkFileUrl($homework->file_path);

            if ($primaryUrl) {
                $materials->prepend([
                    'name' => $homework->file_name ?: basename((string)$homework->file_path),
                    'note' => null,
                    'url' => $primaryUrl,
                ]);
            }
        }

        return [
            'course' => $courseData['course'],
            'homework' => $homework,
            'items' => $this->repository->getPublicHomeworkItems($homeworkId),
            'questions' => $this->repository->getPublicHomeworkQuestions($homeworkId),
            'materials' => $materials,
        ];
    }

    /**
     * Get public exam metadata and section structure without creating an attempt.
     *
     * @param int $courseId
     * @param int $examId
     *
     * @return array|null
     */
    public function getPublicExamInformationData(int $courseId, int $examId): ?array
    {
        $courseData = $this->getCourseDetailData($courseId, null);

        if (!$courseData || !$this->canPreviewCourseContent($courseData, $examId, ['center_exam'])) {
            return null;
        }

        $exam = $this->repository->getPublicExamInformation($examId);

        if (!$exam) {
            return null;
        }

        $sections = $this->repository->getPublicExamSections($examId);
        $usedSampleIds = ['category' => [], 'group' => []];

        foreach ($sections as $section) {
            $section->sampleQuestions = $this->getPublicExamSectionSamples($exam, $section, $usedSampleIds);
        }

        return [
            'course' => $courseData['course'],
            'exam' => $exam,
            'sections' => $sections,
            'questionCount' => $sections->sum(fn ($section) => (int)$section->question_count),
        ];
    }

    /**
     * Get legacy exam metadata without exposing question references.
     *
     * @param int $courseId
     * @param int $examId
     *
     * @return array|null
     */
    public function getPublicLegacyExamInformationData(int $courseId, int $examId): ?array
    {
        $courseData = $this->getCourseDetailData($courseId, null);

        if (!$courseData || !$this->canPreviewCourseContent($courseData, $examId, ['quiz', 'test', 'exam'])) {
            return null;
        }

        $exam = $this->repository->getPublicLegacyExamInformation($examId);

        if (!$exam) {
            return null;
        }

        $linkedQuestionIds = collect((json_decode((string)$exam->noi_dung_json, true) ?: [])['question_ids'] ?? [])
            ->map(fn ($id) => (int)$id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->take(5)
            ->all();

        return [
            'course' => $courseData['course'],
            'exam' => $exam,
            'sections' => collect(),
            'questionCount' => (int)$exam->question_count,
            'standaloneSamples' => $this->repository->getPublicLegacyExamSampleQuestions($linkedQuestionIds)
                ->map(fn ($question) => $this->formatPublicExamSampleQuestion($question)),
        ];
    }

    /**
     * Attach class statistics to class rows.
     *
     * @param Collection $classes
     *
     * @return Collection
     */
    private function mapClassesWithStatistics(Collection $classes): Collection
    {
        $classIds = $classes->pluck('id')->map(fn ($classId) => (int)$classId)->all();
        $statistics = $this->repository->getClassStatisticsByIds($classIds);

        foreach ($classes as $class) {
            $classStats = $statistics[(int)$class->id] ?? [
                'student_count' => 0,
                'session_count' => 0,
                'completed_sessions' => 0,
            ];

            $class->student_count = $classStats['student_count'];
            $class->session_count = $classStats['session_count'];
            $class->completed_sessions = $classStats['completed_sessions'];
        }

        return $classes;
    }

    /**
     * Apply enrollment summary fields to a course.
     *
     * @param object $course
     * @param int $courseId
     *
     * @return void
     */
    private function applyCourseEnrollmentSummary(object $course, int $courseId): void
    {
        $classEnrolled = $this->repository->countClassEnrolledByCourse($courseId);
        $courseAccessCount = $this->repository->countActiveCourseAccess($courseId);

        $course->total_students = max($classEnrolled, $courseAccessCount);
        $course->so_luong_toi_da = $this->repository->sumMaxStudentsByCourse($courseId);
    }

    /**
     * Fetch programs with curriculum and statistics.
     *
     * @param int $courseId
     * @param Collection $programIds
     *
     * @return Collection
     */
    private function fetchProgramsWithCurriculum(int $courseId, Collection $programIds): Collection
    {
        if ($programIds->isEmpty()) {
            return collect();
        }

        $programIdList = $programIds->map(fn ($programId) => (int)$programId)->all();
        $programs = $this->repository->getProgramsByIds($programIdList)
            ->sortBy(fn ($program) => $programIds->search((int)$program->id))
            ->values();

        $courseCounts = $this->repository->getCourseCountsByProgramIds($programIdList);
        $studentCounts = $this->repository->getDistinctStudentCountsByProgramIds($programIdList);
        $programClassIds = $this->repository->getProgramClassIdsByCourse($courseId, $programIdList);
        $curriculumByClass = $this->repository->getLessonContentsByClassIds(array_values($programClassIds));

        foreach ($programs as $program) {
            $programId = (int)$program->id;
            $program->course_count = $courseCounts[$programId] ?? 0;
            $program->student_count = $studentCounts[$programId] ?? 0;

            $programClassId = $programClassIds[$programId] ?? null;
            $program->curriculum = $curriculumByClass[$programClassId] ?? collect();

            if ($program->curriculum->isEmpty()) {
                $program->curriculum = $this->programSessionService->buildProgramSessionGroups($programId);
            }

            foreach ($program->curriculum as $group) {
                $group->previewLessons = collect($group->lessons ?? [])
                    ->filter(fn ($item) => !empty($item->cho_phep_xem_truoc))
                    ->values();
            }
        }

        return $programs;
    }

    /**
     * Build grouped lesson rows for the course detail page.
     *
     * @param Collection $lessons
     *
     * @return Collection
     */
    private function buildLessonGroups(Collection $lessons): Collection
    {
        return $lessons
            ->groupBy(fn ($lesson) => $lesson->chapter_id ?: 'lesson-' . $lesson->id)
            ->values()
            ->map(function ($items, $index) {
                $first = $items->first();

                return (object)[
                    'title' => $first->chapter_title ?: 'Buổi ' . ($index + 1),
                    'lessons' => $items->values(),
                    'is_demo' => $items->contains(fn ($lesson) => !empty($lesson->cho_phep_xem_truoc)),
                ];
            });
    }

    /**
     * Build demo preview group and lesson for the course detail page.
     *
     * @param Collection $programs
     * @param Collection $lessonGroups
     * @param bool $isFreeCourse
     *
     * @return array{0: object, 1: object|null}
     */
    private function buildDemoPreviewData(Collection $programs, Collection $lessonGroups, bool $isFreeCourse): array
    {
        $demoGroup = null;
        $demoLesson = null;

        $previewLessons = $programs
            ->flatMap(fn ($program) => $program->curriculum ?? collect())
            ->flatMap(fn ($group) => collect($group->lessons ?? [$group]))
            ->filter(fn ($lesson) => $isFreeCourse || !empty($lesson->cho_phep_xem_truoc))
            ->values();

        if ($previewLessons->isNotEmpty()) {
            $demoGroup = (object)[
                'title' => $isFreeCourse
                    ? $previewLessons->count() . ' buổi miễn phí trong khóa học'
                    : 'Nội dung xem thử miễn phí',
                'lessons' => $previewLessons,
            ];
            $demoLesson = $previewLessons->first();
        }

        if (!$demoGroup && $programs->isEmpty()) {
            $previewLessons = $lessonGroups
                ->flatMap(fn ($group) => collect($group->lessons ?? [$group]))
                ->filter(fn ($lesson) => $isFreeCourse || !empty($lesson->cho_phep_xem_truoc))
                ->values();

            if ($previewLessons->isNotEmpty()) {
                $demoGroup = (object)[
                    'title' => $isFreeCourse
                        ? $previewLessons->count() . ' buổi miễn phí trong khóa học'
                        : 'Nội dung xem thử miễn phí',
                    'lessons' => $previewLessons,
                ];
                $demoLesson = $previewLessons->first();
            }
        }

        if (!$demoGroup) {
            $demoGroup = (object)[
                'title' => 'Nội dung xem thử miễn phí',
                'lessons' => collect(),
            ];

            if ($isFreeCourse) {
                $demoGroup->title = 'Nội dung miễn phí trong khóa học';
            }
        }

        return [$demoGroup, $demoLesson];
    }

    /**
     * Build review summary data for the course detail page.
     *
     * @param int $courseId
     * @param int|null $leadId
     *
     * @return array
     */
    private function buildCourseReviewData(int $courseId, ?int $leadId): array
    {
        $reviews = $this->repository->getApprovedReviewsByCourse($courseId);
        $avgRating = $reviews->avg('rating') ?: 0;
        $ratingCounts = [];

        for ($i = 5; $i >= 1; $i--) {
            $ratingCounts[$i] = $reviews->where('rating', $i)->count();
        }

        $myReview = null;
        $canReview = false;

        if ($leadId) {
            $canReview = $this->courseReviewService->canLeadReviewCourse($leadId, $courseId);
            $myReview = $canReview
                ? $this->repository->getReviewByLeadAndCourse($leadId, $courseId)
                : null;
        }

        return compact('reviews', 'avgRating', 'ratingCounts', 'myReview', 'canReview');
    }

    /**
     * Check whether a course exposes a content item for preview.
     *
     * @param array $courseData
     * @param int $sourceId
     * @param array $types
     *
     * @return bool
     */
    private function canPreviewCourseContent(array $courseData, int $sourceId, array $types): bool
    {
        $programs = $courseData['programs'];
        $groups = $programs->isNotEmpty()
            ? $programs->flatMap(fn ($program) => $program->curriculum ?? collect())
            : $courseData['lessonGroups'];

        return $groups
            ->flatMap(fn ($group) => $group->previewLessons ?? collect($group->lessons ?? [])->filter(fn ($item) => !empty($item->cho_phep_xem_truoc)))
            ->contains(fn ($item) => in_array($item->content_type ?? '', $types, true)
                && (int)($item->source_id ?? 0) === $sourceId);
    }

    /**
     * Get a small, stable read-only sample for one exam section.
     *
     * @param object $exam
     * @param object $section
     * @param array $usedSampleIds
     *
     * @return Collection
     */
    private function getPublicExamSectionSamples(object $exam, object $section, array &$usedSampleIds): Collection
    {
        $limit = min(3, max(0, (int)$section->question_count));

        if (0 === $limit) {
            return collect();
        }

        if ('random_per_student' !== ($exam->question_generation_mode ?? '')) {
            return $this->repository->getPublicFixedExamSampleQuestions((int)$exam->id, $section->section_code, $limit)
                ->map(fn ($question) => $this->formatPublicExamSampleQuestion($question));
        }

        $rules = json_decode((string)$section->selection_rules_json, true) ?: [];
        $sources = collect($rules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source) && (int)($source['count'] ?? 1) > 0)
            ->values();

        if ($sources->isEmpty()) {
            $sources = collect($rules['source_category_ids'] ?? [])
                ->map(fn ($id) => ['type' => 'category', 'category_id' => $id])
                ->merge(collect($rules['source_group_ids'] ?? [])->map(fn ($id) => ['type' => 'group', 'group_id' => $id]));
        }

        $allowedTypes = json_decode((string)$section->question_types_json, true) ?: [];
        $subjectId = !empty($rules['source_subject_id']) ? (int)$rules['source_subject_id'] : null;
        $languageTag = match (strtolower((string)$section->language_code)) {
            'ja' => 'japanese',
            'en' => 'english',
            'ko' => 'korean',
            'it' => 'it',
            default => null,
        };
        $samples = collect();

        while ($samples->count() < $limit) {
            $found = false;

            foreach ($sources as $source) {
                $type = 'group' === ($source['type'] ?? 'category') ? 'group' : 'category';
                $question = $this->repository->getPublicSampleQuestionsForSource(
                    $source,
                    $usedSampleIds[$type],
                    1,
                    $allowedTypes,
                    $subjectId,
                    $languageTag
                )->first();

                if (!$question) {
                    continue;
                }

                $usedSampleIds[$type][] = (int)$question->id;
                $samples->push($this->formatPublicExamSampleQuestion($question));
                $found = true;

                if ($samples->count() >= $limit) {
                    break;
                }
            }

            if (!$found) {
                break;
            }
        }

        return $samples;
    }

    /**
     * Keep only public question text and choices for a read-only sample.
     *
     * @param object $question
     *
     * @return array
     */
    private function formatPublicExamSampleQuestion(object $question): array
    {
        $choices = collect(['a', 'b', 'c', 'd'])
            ->map(fn ($letter) => [
                'label' => strtoupper($letter),
                'text' => trim((string)($question->{'dap_an_' . $letter} ?? '')),
            ])
            ->filter(fn (array $choice) => '' !== $choice['text'])
            ->values();

        return [
            'content' => (string)($question->noi_dung ?? ''),
            'choices' => $choices,
        ];
    }

    /**
     * Resolve a stored homework material path to a safe public URL.
     *
     * @param string|null $path
     *
     * @return string|null
     */
    private function resolvePublicHomeworkFileUrl(?string $path): ?string
    {
        $path = trim((string)$path);

        if ('' === $path) {
            return null;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return in_array(parse_url($path, PHP_URL_SCHEME), ['http', 'https'], true) ? $path : null;
        }

        if (str_starts_with($path, '/storage/')) {
            return url($path);
        }

        if (str_starts_with($path, '/') || str_contains($path, '..')) {
            return null;
        }

        return Storage::disk('r2')->url($path);
    }
}
