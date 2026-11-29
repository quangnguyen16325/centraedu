<?php

namespace App\Services\Center;

use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\StudentCurriculumRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentCurriculumService
{
    private static ?bool $baiTapNopHasClassScope = null;

    private array $programCurriculaById = [];

    private array $scopedProgramCurriculaById = [];

    private ?array $programCurriculumResources = null;

    public function __construct(
        private readonly StudentCurriculumRepository $curriculumRepository,
        private readonly CenterClassRepository $classRepository,
        private readonly StudentLearningAccessService $learningAccessService
    ) {
    }

    /**
     * Persist the shared class-scoped completion record.
     *
     * @param string $studentCode
     * @param int $classId
     * @param int $contentId
     * @param bool $completed
     *
     * @return void
     */
    public function setLessonCompletion(string $studentCode, int $classId, int $contentId, bool $completed): void
    {
        $this->curriculumRepository->setLessonCompletion($studentCode, $classId, $contentId, $completed);
    }

    /**
     * Count curriculum sessions without standalone final-program exam chapters.
     *
     * @param Collection $curriculum
     *
     * @return int
     */
    public function countCurriculumSessions(Collection $curriculum): int
    {
        return $curriculum->reject(fn (object $chapter): bool => !empty($chapter->is_program_exam))->count();
    }

    /**
     * Return chapters, each with a nested 'lessons' collection.
     * Falls back to one virtual chapter when none are configured.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getCurriculum(int $lhpId): Collection
    {
        return $this->getCurriculaByLhpIds([$lhpId])[$lhpId] ?? collect();
    }

    /**
     * Get homework IDs from each class's effective curriculum.
     *
     * @param array $lhpIds
     * @param bool $normalizeContent
     *
     * @return array
     */
    public function getHomeworkIdsByClass(array $lhpIds, bool $normalizeContent = false): array
    {
        $homeworkIdsByClass = [];

        $curricula = $normalizeContent
            ? $this->getCurriculaByLhpIds($lhpIds, true)
            : $this->getCurriculaByLhpIds($lhpIds);

        foreach ($curricula as $lhpId => $curriculum) {
            $lessons = $this->flattenLessons($curriculum);

            if ($normalizeContent) {
                $lessons = $this->normalizeAssessmentLessons($lessons)
                    ->filter(fn ($lesson): bool => (bool)($lesson->is_active ?? true));
            }

            $homeworkIdsByClass[(int)$lhpId] = $lessons
                ->filter(fn ($lesson) => ($lesson->content_type ?? '') === 'homework' && (int)($lesson->source_id ?? 0) > 0)
                ->pluck('source_id')
                ->map(fn ($id) => (int)$id)
                ->unique()
                ->values()
                ->all();
        }

        return $homeworkIdsByClass;
    }

    /**
     * Preload curricula for many classes with batch queries.
     *
     * @param array $lhpIds
     * @param bool $scopeResources
     *
     * @return array<int, Collection>
     */
    public function getCurriculaByLhpIds(array $lhpIds, bool $scopeResources = false): array
    {
        $lhpIds = array_values(array_unique(array_filter(array_map('intval', $lhpIds))));

        if (empty($lhpIds)) {
            return [];
        }

        $lhps = DB::table('table_center_lophocphan')
            ->whereIn('id', $lhpIds)
            ->get(['id', 'program_id', 'programs_json', 'khoa_hoc_id'])
            ->keyBy('id');

        $chaptersByLhp = DB::table('table_center_lesson_chapters')
            ->whereIn('center_lhp_id', $lhpIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'center_lhp_id', 'title', 'sort_order'])
            ->groupBy('center_lhp_id');

        $activeContentsByLhp = DB::table('table_center_lesson_contents')
            ->whereIn('center_lhp_id', $lhpIds)
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'center_lhp_id',
                'chapter_id',
                'baigiang_id',
                'title',
                'content_type',
                'content_url',
                'content_body',
                'duration_seconds',
                'sort_order',
                'is_active',
            ])
            ->groupBy('center_lhp_id');

        $allContentsByLhp = DB::table('table_center_lesson_contents')
            ->whereIn('center_lhp_id', $lhpIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get([
                'id',
                'center_lhp_id',
                'chapter_id',
                'baigiang_id',
                'title',
                'content_type',
                'content_url',
                'content_body',
                'duration_seconds',
                'sort_order',
                'is_active',
            ])
            ->groupBy('center_lhp_id');

        $programIdsByLhpId = [];
        $map = [];
        $overridesByLhpId = $this->classRepository->getClassCurriculumOverrides($lhpIds);
        $courseIds = $lhps->pluck('khoa_hoc_id')->filter()->unique()->values()->all();
        $courseProgramFallbacks = $this->curriculumRepository->getCourseProgramFallbacks($courseIds);

        foreach ($lhpIds as $lhpId) {
            $lhp = $lhps->get($lhpId);

            if ($lhp) {
                $programIdsByLhpId[$lhpId] = $this->getClassProgramIds($lhp, $courseProgramFallbacks);
            }
        }

        $fallbackProgramsByClass = $programIdsByLhpId;

        if ($scopeResources) {
            foreach ($lhpIds as $lhpId) {
                $hasLocalContents = ($chaptersByLhp->get($lhpId) ?? collect())->isEmpty()
                    && ($allContentsByLhp->get($lhpId) ?? collect())->isNotEmpty();

                if ($overridesByLhpId->has($lhpId) || $hasLocalContents) {
                    unset($fallbackProgramsByClass[$lhpId]);
                }
            }
        }

        $allProgramIds = array_merge(...array_values($fallbackProgramsByClass ?: [[]]));
        $scopedResources = null;

        if ($scopeResources) {
            $scopedResources = $this->preloadScopedProgramCurricula($allProgramIds, $overridesByLhpId);
        } else {
            $this->preloadProgramCurricula($allProgramIds);
        }
        $overrideProgramIds = $overridesByLhpId
            ->flatMap(fn (array $snapshot): array => $snapshot['program_ids'] ?? [])
            ->map(fn ($id): int => (int)$id)
            ->unique()
            ->values()
            ->all();
        $overrideSubjectIds = $overridesByLhpId
            ->flatMap(fn (array $snapshot): array => $snapshot['subjects'] ?? [])
            ->pluck('subject_id')
            ->map(fn ($id): int => (int)$id)
            ->unique()
            ->values()
            ->all();
        $overridePrograms = $this->classRepository->getCurriculumPrograms($overrideProgramIds);
        $overrideSubjects = $this->classRepository->getCurriculumSubjects($overrideSubjectIds);

        foreach ($lhpIds as $lhpId) {
            $lhp = $lhps->get($lhpId);
            $override = $overridesByLhpId->get($lhpId);

            if (is_array($override)) {
                $map[$lhpId] = $this->buildClassOverrideCurriculum(
                    $override,
                    $overridePrograms,
                    $overrideSubjects,
                    $scopedResources
                );

                continue;
            }

            $chapters = collect(($chaptersByLhp->get($lhpId) ?? collect())->values());
            $lessonsByChapter = collect($activeContentsByLhp->get($lhpId) ?? collect())
                ->groupBy('chapter_id');

            foreach ($chapters as $chapter) {
                $chapter->lessons = $lessonsByChapter->get($chapter->id, collect());
            }

            if ($chapters->isEmpty()) {
                $allLessons = collect(($allContentsByLhp->get($lhpId) ?? collect())->values());

                if ($allLessons->isNotEmpty()) {
                    $map[$lhpId] = collect([(object)[
                        'id' => null,
                        'title' => 'Nội dung học',
                        'sort_order' => 1,
                        'lessons' => $allLessons,
                    ]]);

                    continue;
                }
            }

            if ($lhp) {
                $programCurriculum = $this->buildProgramsCurriculum(
                    $programIdsByLhpId[$lhpId] ?? [],
                    $scopeResources
                );

                if ($programCurriculum->isNotEmpty()) {
                    $map[$lhpId] = $programCurriculum;

                    continue;
                }
            }

            $map[$lhpId] = $chapters;
        }

        $linkedLessons = collect($map)
            ->flatMap(fn (Collection $chapters): Collection => $chapters->flatMap(fn (object $chapter): Collection => collect($chapter->lessons ?? [])))
            ->filter(fn (object $lesson): bool => !empty($lesson->id) && !empty($lesson->baigiang_id));
        $lectureAssets = $this->curriculumRepository->getLectureAssetMetadata($linkedLessons->pluck('baigiang_id')->unique()->all());

        foreach ($linkedLessons as $lesson) {
            $asset = $lectureAssets->get($lesson->baigiang_id);

            if ($asset) {
                $lesson->bg_url = $asset->url;
                $lesson->bg_file_path = $asset->file_path;
                $lesson->file_name = $asset->file_name;
                $lesson->r2_key = $asset->r2_key;
                $lesson->bg_storage_type = $asset->storage_type;
                $lesson->hls_status = $asset->hls_status;

                if (in_array($lesson->content_type ?? '', ['video', 'bg'], true)) {
                    $lesson->duration_seconds = (int)$asset->duration_seconds;
                    $lesson->content_url = $asset->url ?: $asset->file_path;
                } else {
                    $lesson->duration_seconds = $lesson->duration_seconds ?: $asset->duration_seconds;
                }
            }
        }

        return $map;
    }

    /**
     * Get curriculum for a course based on its programs.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    public function getCourseCurriculum(int $courseId): Collection
    {
        $programIds = DB::table('table_center_khoa_hoc_program')
            ->where('khoa_hoc_id', $courseId)
            ->orderBy('thu_tu')
            ->pluck('program_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();

        return $this->buildProgramsCurriculum($programIds);
    }

    /**
     * Get program IDs configured for a class.
     *
     * @param object $lhp
     * @param array|null $courseProgramFallbacks
     *
     * @return array
     */
    public function getClassProgramIds(object $lhp, ?array $courseProgramFallbacks = null): array
    {
        $programIds = [];

        if (!empty($lhp->programs_json)) {
            $programs = json_decode($lhp->programs_json, true) ?: [];

            usort($programs, function ($a, $b) {
                $orderA = is_array($a) ? (int)($a['thu_tu'] ?? 0) : 0;
                $orderB = is_array($b) ? (int)($b['thu_tu'] ?? 0) : 0;

                return $orderA <=> $orderB;
            });

            foreach ($programs as $program) {
                if (is_array($program) && isset($program['id'])) {
                    $programIds[] = (int)$program['id'];
                } elseif (is_numeric($program)) {
                    $programIds[] = (int)$program;
                }
            }
        }

        if (empty($programIds) && !empty($lhp->khoa_hoc_id)) {
            $courseProgramFallbacks ??= $this->curriculumRepository->getCourseProgramFallbacks([(int)$lhp->khoa_hoc_id]);
            $courseProgramData = $courseProgramFallbacks[(int)$lhp->khoa_hoc_id] ?? [];
            $programIds = $courseProgramData['pivots'] ?? [];
        }

        if (empty($programIds) && !empty($lhp->khoa_hoc_id)) {
            $courseProgram = $courseProgramData['program_id'] ?? null;
            $coursePrograms = json_decode((string)$courseProgram, true);

            if (is_array($coursePrograms)) {
                foreach ($coursePrograms as $program) {
                    if (is_array($program) && isset($program['id'])) {
                        $programIds[] = (int)$program['id'];
                    } elseif (is_numeric($program)) {
                        $programIds[] = (int)$program;
                    }
                }
            } elseif (is_numeric($courseProgram)) {
                $programIds[] = (int)$courseProgram;
            }
        }

        if (empty($programIds) && !empty($lhp->program_id)) {
            $programIds[] = (int)$lhp->program_id;
        }

        return array_values(array_unique(array_filter($programIds)));
    }

    /**
     * Get program IDs for classes with course fallbacks loaded once.
     *
     * @param Collection $classes
     *
     * @return array
     */
    public function getClassProgramIdsForClasses(Collection $classes): array
    {
        $courseIds = $classes->pluck('khoa_hoc_id')->filter()->unique()->values()->all();
        $courseProgramFallbacks = $this->curriculumRepository->getCourseProgramFallbacks($courseIds);

        return $classes->mapWithKeys(fn (object $class): array => [
            (int)$class->id => $this->getClassProgramIds($class, $courseProgramFallbacks),
        ])->all();
    }

    /**
     * Flatten lessons from curriculum chapters.
     *
     * @param Collection $curriculum
     *
     * @return Collection
     */
    public function flattenLessons(Collection $curriculum): Collection
    {
        $lessons = collect();

        foreach ($curriculum as $chapter) {
            $chapterLessons = collect($chapter->lessons ?? collect())->map(function ($lesson) use ($chapter) {
                if (!empty($chapter->is_program_exam)) {
                    $lesson->is_program_exam = true;
                }

                return $lesson;
            });
            $lessons = $lessons->merge($chapterLessons);
        }

        return $lessons;
    }

    /**
     * Get student progress summary for a lesson list.
     *
     * @param Collection $lessons
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @return array
     */
    public function getProgressSummary(Collection $lessons, string $masv, ?int $centerLhpId = null): array
    {
        if (null !== $centerLhpId) {
            $summaries = $this->getProgressSummariesByCurricula([
                $centerLhpId => collect([(object)[
                    'lessons' => $lessons,
                ]]),
            ], $masv);

            return $summaries[$centerLhpId] ?? [
                'lessons' => $lessons,
                'lessonIds' => [],
                'progressIds' => [],
                'total' => 0,
                'done' => 0,
                'percent' => 0,
            ];
        }

        $lessons = $this->attachAssessmentStatuses($lessons, $masv, $centerLhpId);
        $countableLessons = $lessons->filter(fn ($lesson): bool => (bool)($lesson->counts_toward_progress ?? empty($lesson->is_program_exam)))->values();
        $lessonIds = $this->getProgressLessonIds($countableLessons);
        $progressIds = DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', 'lesson')
            ->where('completed', 1)
            ->whereIn('content_id', empty($lessonIds) ? [0] : $lessonIds)
            ->pluck('content_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();
        $total = $countableLessons->count();
        $done = $this->countCompletedLessons($countableLessons, $progressIds);

        return [
            'lessons' => $lessons,
            'lessonIds' => $lessonIds,
            'progressIds' => $progressIds,
            'total' => $total,
            'done' => $done,
            'percent' => $total > 0 ? round($done / $total * 100) : 0,
        ];
    }

    /**
     * Batch progress summaries for many class curricula in one request.
     *
     * @param array<int, Collection> $curriculaByLhpId
     * @param string $masv
     *
     * @return array<int, array>
     */
    public function getProgressSummariesByCurricula(array $curriculaByLhpId, string $masv): array
    {
        if (empty($curriculaByLhpId)) {
            return [];
        }

        $lessonsByLhpId = [];
        $allLessonIds = [];
        $quizIds = [];
        $examIds = [];
        $homeworkIds = [];

        foreach ($curriculaByLhpId as $lhpId => $curriculum) {
            $lhpId = (int)$lhpId;
            $lessons = $this->normalizeAssessmentLessons(
                $this->flattenLessons(collect($curriculum))
            );
            $lessonsByLhpId[$lhpId] = $lessons;

            foreach ($lessons as $lesson) {
                $type = (string)($lesson->content_type ?? '');
                $sourceId = (int)($lesson->source_id ?? 0);

                if ('quiz' === $type && $sourceId > 0) {
                    $quizIds[] = $sourceId;
                } elseif ('center_exam' === $type && $sourceId > 0) {
                    $examIds[] = $sourceId;
                } elseif ('homework' === $type && $sourceId > 0) {
                    $homeworkIds[] = $sourceId;
                }
            }

            $allLessonIds = array_merge(
                $allLessonIds,
                $this->getProgressLessonIds(
                    $lessons->filter(fn ($lesson): bool => (bool)($lesson->counts_toward_progress ?? empty($lesson->is_program_exam)))->values()
                )
            );
        }

        $quizIds = array_values(array_unique($quizIds));
        $examIds = array_values(array_unique($examIds));
        $homeworkIds = array_values(array_unique($homeworkIds));
        $allLessonIds = array_values(array_unique(array_filter($allLessonIds)));
        $attemptData = $this->loadAssessmentAttemptData(
            $masv,
            $quizIds,
            $examIds,
            $homeworkIds,
            array_keys($curriculaByLhpId)
        );
        $progressByClass = $this->curriculumRepository->completedProgressByClass($masv, array_keys($curriculaByLhpId), $allLessonIds);

        $summaries = [];

        foreach ($lessonsByLhpId as $lhpId => $lessons) {
            $progressIds = $progressByClass[$lhpId] ?? [];
            $attemptScores = [
                'quiz' => $attemptData['exam_scores'],
                'center_exam' => $attemptData['exam_scores'],
                'homework' => $attemptData['homework_scores'][$lhpId]
                    ?? $attemptData['homework_scores_global'],
            ];
            $attemptCounts = [
                'quiz' => $attemptData['exam_counts'],
                'center_exam' => $attemptData['exam_counts'],
                'homework' => $attemptData['homework_counts'][$lhpId]
                    ?? $attemptData['homework_counts_global'],
            ];
            $lessons = $this->applyAssessmentAttemptData($lessons, $attemptScores, $attemptCounts);
            $countableLessons = $lessons->filter(fn ($lesson): bool => (bool)($lesson->counts_toward_progress ?? empty($lesson->is_program_exam)))->values();
            $lessonIds = $this->getProgressLessonIds($countableLessons);
            $total = $countableLessons->count();
            $done = $this->countCompletedLessons($countableLessons, $progressIds);

            $summaries[$lhpId] = [
                'lessons' => $lessons,
                'lessonIds' => $lessonIds,
                'progressIds' => $progressIds,
                'total' => $total,
                'done' => $done,
                'percent' => $total > 0 ? round($done / $total * 100) : 0,
            ];
        }

        return $summaries;
    }

    /**
     * @param Collection $lessons
     * @param string $masv
     * @param int|null $centerLhpId
     *
     * @return Collection
     */
    public function attachAssessmentStatuses(Collection $lessons, string $masv, ?int $centerLhpId = null): Collection
    {
        $lessons = $this->normalizeAssessmentLessons($lessons);
        $quizIds = $lessons
            ->filter(fn ($lesson) => ($lesson->content_type ?? '') === 'quiz' && !empty($lesson->source_id))
            ->pluck('source_id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->all();
        $examIds = $lessons
            ->filter(fn ($lesson) => ($lesson->content_type ?? '') === 'center_exam' && !empty($lesson->source_id))
            ->pluck('source_id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->all();
        $homeworkIds = $lessons
            ->filter(fn ($lesson) => ($lesson->content_type ?? '') === 'homework' && !empty($lesson->source_id))
            ->pluck('source_id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->all();

        $attemptData = $this->loadAssessmentAttemptData(
            $masv,
            $quizIds,
            $examIds,
            $homeworkIds,
            null !== $centerLhpId ? [$centerLhpId] : []
        );

        $attemptScores = [
            'quiz' => $attemptData['exam_scores'],
            'center_exam' => $attemptData['exam_scores'],
            'homework' => null !== $centerLhpId
                ? ($attemptData['homework_scores'][$centerLhpId] ?? collect())
                : $attemptData['homework_scores_global'],
        ];
        $attemptCounts = [
            'quiz' => $attemptData['exam_counts'],
            'center_exam' => $attemptData['exam_counts'],
            'homework' => null !== $centerLhpId
                ? ($attemptData['homework_counts'][$centerLhpId] ?? collect())
                : $attemptData['homework_counts_global'],
        ];

        return $this->applyAssessmentAttemptData($lessons, $attemptScores, $attemptCounts);
    }

    /**
     * Get subject-level curriculum materials for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassSubjectMaterials(int $classId): Collection
    {
        $snapshot = $this->classRepository->getClassCurriculumSnapshot($classId);

        if (!$snapshot) {
            return collect();
        }

        $assignments = collect($snapshot['subjects'] ?? []);
        $subjects = $this->classRepository->getCurriculumSubjects(
            $assignments->pluck('subject_id')->map(fn ($id): int => (int)$id)->all()
        );
        $documents = $this->getProgramCurriculumResources()['tailieu'];

        return $assignments
            ->flatMap(function (array $assignment) use ($subjects, $documents): array {
                $subject = $subjects->get((int)$assignment['subject_id']);

                if (!$subject) {
                    return [];
                }

                return collect($assignment['giao_trinh_files'] ?? [])
                    ->filter(fn ($path): bool => '' !== trim((string)$path))
                    ->map(function ($path) use ($assignment, $subject, $documents): object {
                        $path = trim((string)$path);
                        $document = $documents->first(
                            fn (object $item): bool => $path === trim((string)($item->file_path ?? ''))
                        );
                        $fileName = $document->file_name ?? $this->fileNameFromPath($path);
                        $extension = strtolower(pathinfo((string)$fileName, PATHINFO_EXTENSION));

                        return (object)[
                            'id' => $document ? (int)$document->id : null,
                            'ten' => $document->ten ?? $fileName,
                            'loai' => $document->loai ?? $this->materialTypeFromExtension($extension),
                            'ten_monhoc' => $subject->ten_monhoc,
                            'file_path' => $path,
                            'file_name' => $fileName,
                            'file_size' => (int)($document->file_size ?? 0),
                            'mo_ta' => $document->mo_ta ?? null,
                            'program_id' => (int)$assignment['program_id'],
                            'subject_id' => (int)$assignment['subject_id'],
                        ];
                    })
                    ->all();
            })
            ->unique(fn (object $material): string => (string)$material->file_path)
            ->values();
    }

    /**
     * Build curriculum for configured programs.
     *
     * @param array $programIds
     * @param bool $scopeResources
     *
     * @return Collection
     */
    private function buildProgramsCurriculum(array $programIds, bool $scopeResources = false): Collection
    {
        $programIds = array_values(array_unique(array_filter(array_map('intval', $programIds))));

        if (empty($programIds)) {
            return collect();
        }

        if (!$scopeResources) {
            $this->preloadProgramCurricula($programIds);
        }

        $programCurricula = $scopeResources ? $this->scopedProgramCurriculaById : $this->programCurriculaById;
        $curriculum = collect();
        $sessionCounter = 1;

        foreach ($programIds as $programId) {
            $programCurriculum = $this->cloneCurriculum(
                $programCurricula[$programId] ?? collect()
            );
            $curriculum = $curriculum->merge(
                $this->renumberProgramCurriculum($programCurriculum, $sessionCounter)
            );
        }

        return $curriculum->values();
    }

    /**
     * Build curriculum from a class-scoped override snapshot.
     *
     * @param array $snapshot
     * @param Collection $programs
     * @param Collection $subjects
     * @param array|null $resources
     *
     * @return Collection
     */
    private function buildClassOverrideCurriculum(
        array $snapshot,
        Collection $programs,
        Collection $subjects,
        ?array $resources = null
    ): Collection {
        $resources ??= $this->getProgramCurriculumResources();
        $curriculum = collect();
        $sessionCounter = 1;

        foreach (array_map('intval', $snapshot['program_ids'] ?? []) as $programId) {
            $programSubjects = collect($snapshot['subjects'] ?? [])
                ->where('program_id', $programId)
                ->sortBy('sort_order')
                ->map(function (array $assignment) use ($subjects): ?object {
                    $subject = $subjects->get((int)$assignment['subject_id']);

                    if (!$subject) {
                        return null;
                    }

                    return (object)[
                        'id_hocphan' => (int)$subject->id,
                        'ten_monhoc' => $subject->ten_monhoc,
                        'lesson_sessions_json' => json_encode(
                            $assignment['sessions'] ?? [],
                            JSON_UNESCAPED_UNICODE
                        ),
                    ];
                })
                ->filter()
                ->values();
            $programExams = collect($snapshot['exams'] ?? [])
                ->where('program_id', $programId)
                ->sortBy('sort_order')
                ->map(fn (array $assignment): object => (object)[
                    'exam_id' => (int)$assignment['exam_id'],
                ])
                ->values();
            $programCurriculum = $this->buildProgramCurriculum(
                $programId,
                $programs->get($programId),
                $programSubjects,
                $programExams,
                $resources
            );
            $curriculum = $curriculum->merge(
                $this->renumberProgramCurriculum($programCurriculum, $sessionCounter)
            );
        }

        return $curriculum->values();
    }

    /**
     * Extract a decoded file name from a stored path or URL.
     *
     * @param string $path
     *
     * @return string
     */
    private function fileNameFromPath(string $path): string
    {
        $urlPath = parse_url($path, PHP_URL_PATH);
        $fileName = basename(is_string($urlPath) ? $urlPath : $path);

        return '' !== $fileName ? urldecode($fileName) : 'Tài liệu';
    }

    /**
     * Resolve a material type from its file extension.
     *
     * @param string $extension
     *
     * @return string
     */
    private function materialTypeFromExtension(string $extension): string
    {
        return match ($extension) {
            'pdf' => 'pdf',
            'doc', 'docx' => 'word',
            'ppt', 'pptx' => 'ppt',
            'xls', 'xlsx', 'csv' => 'excel',
            'png', 'jpg', 'jpeg', 'gif', 'webp' => 'image',
            'zip', 'rar', '7z' => 'file',
            default => 'file',
        };
    }

    /**
     * Preload program curricula and shared learning resources.
     *
     * @param array $programIds
     *
     * @return void
     */
    private function preloadProgramCurricula(array $programIds): void
    {
        $missingProgramIds = array_values(array_filter(
            array_unique(array_map('intval', $programIds)),
            fn (int $programId) => $programId > 0 && !array_key_exists($programId, $this->programCurriculaById)
        ));

        if (empty($missingProgramIds)) {
            return;
        }

        $programsById = $this->curriculumRepository->getProgramsByIds($missingProgramIds);
        $programHocphansByProgramId = $this->curriculumRepository
            ->getProgramHocphansByProgramIds($missingProgramIds);
        $standaloneExamsByProgramId = $this->curriculumRepository
            ->getStandaloneExamIdsByProgramIds($missingProgramIds);

        $resources = null;

        foreach ($missingProgramIds as $programId) {
            $programHocphans = $programHocphansByProgramId->get($programId, collect());
            $standaloneExams = $standaloneExamsByProgramId->get($programId, collect());

            if ($programHocphans->isEmpty() && $standaloneExams->isEmpty()) {
                $this->programCurriculaById[$programId] = collect();

                continue;
            }

            $resources ??= $this->getProgramCurriculumResources();
            $this->programCurriculaById[$programId] = $this->buildProgramCurriculum(
                $programId,
                $programsById->get($programId),
                $programHocphans,
                $standaloneExams,
                $resources
            );
        }
    }

    /**
     * Batch-load referenced resources without expanding the global catalog.
     *
     * @param array $programIds
     * @param Collection $overrides
     *
     * @return array
     */
    private function preloadScopedProgramCurricula(array $programIds, Collection $overrides): array
    {
        $programs = $this->curriculumRepository->getProgramsByIds($programIds);
        $subjectsByProgram = $this->curriculumRepository->getProgramHocphansByProgramIds($programIds);
        $examsByProgram = $this->curriculumRepository->getStandaloneExamIdsByProgramIds($programIds);
        $overrideSubjects = $overrides
            ->flatMap(fn (array $snapshot): array => $snapshot['subjects'] ?? [])
            ->map(fn (array $assignment): object => (object)[
                'lesson_sessions_json' => json_encode($assignment['sessions'] ?? []),
            ]);
        $overrideExams = $overrides
            ->flatMap(fn (array $snapshot): array => $snapshot['exams'] ?? [])
            ->map(fn (array $assignment): object => (object)$assignment);
        $resources = $this->loadScopedProgramResources(
            $subjectsByProgram->flatten(1)->concat($overrideSubjects),
            $examsByProgram->flatten(1)->concat($overrideExams)
        );

        foreach (array_unique($programIds) as $programId) {
            $this->scopedProgramCurriculaById[$programId] = $this->buildProgramCurriculum(
                $programId,
                $programs->get($programId),
                $subjectsByProgram->get($programId, collect()),
                $examsByProgram->get($programId, collect()),
                $resources
            );
        }

        return $resources;
    }

    /**
     * Load only resources referenced by the requested program assignments.
     *
     * @param Collection $subjects
     * @param Collection $exams
     *
     * @return array
     */
    private function loadScopedProgramResources(Collection $subjects, Collection $exams): array
    {
        $ids = ['baigiang' => [], 'baitap' => [], 'dethi' => [], 'centerExams' => [], 'tailieu' => []];

        foreach ($subjects as $subject) {
            $sessions = json_decode($subject->lesson_sessions_json ?: '[]', true) ?: [];

            foreach ($sessions as $session) {
                foreach ($session['comps'] ?? $session['items'] ?? [] as $item) {
                    $sourceId = (int)($item['source_id'] ?? $item['sourceId'] ?? 0);
                    $type = strtolower((string)($item['type'] ?? ''));
                    $key = match (true) {
                        in_array($type, ['bg', 'video', 'audio', 'scorm', 'xapi'], true) => 'baigiang',
                        in_array($type, ['hw', 'homework', 'bai_tap', 'center_hw'], true) => 'baitap',
                        in_array($type, ['test', 'quiz', 'exam', 'trac_nghiem'], true) => 'dethi',
                        'center_exam' === $type => 'centerExams',
                        default => 'tailieu',
                    };

                    if ($sourceId > 0) {
                        $ids[$key][] = $sourceId;
                    }
                }
            }
        }

        $ids['centerExams'] = array_merge($ids['centerExams'], $exams->pluck('exam_id')->all());

        $ids = array_map(
            fn (array $values): array => array_values(array_unique(array_filter(array_map('intval', $values)))),
            $ids
        );

        return $this->curriculumRepository->getProgramCurriculumResourcesByIds($ids);
    }

    /**
     * Build a single program curriculum from preloaded data.
     *
     * @param int $programId
     * @param object|null $program
     * @param Collection $programHocphans
     * @param Collection $standaloneExams
     * @param array $resources
     *
     * @return Collection
     */
    private function buildProgramCurriculum(
        int $programId,
        ?object $program,
        Collection $programHocphans,
        Collection $standaloneExams,
        array $resources
    ): Collection {
        if ($programHocphans->isEmpty() && $standaloneExams->isEmpty()) {
            return collect();
        }

        $curriculum = collect();
        $sessionCounter = 1;

        foreach ($programHocphans as $hocphan) {
            $chapterOccurrences = [];
            $sessions = json_decode($hocphan->lesson_sessions_json ?: '[]', true) ?: [];

            foreach ($sessions as $session) {
                $items = $session['comps'] ?? $session['items'] ?? [];
                $virtualLessons = collect();

                foreach ($items as $item) {
                    $virtualLesson = $this->mapProgramItemToLesson(
                        $item,
                        $resources['baigiang'],
                        $resources['baitap'],
                        $resources['dethi'],
                        $resources['centerExams'],
                        $resources['tailieu']
                    );

                    if ($virtualLesson) {
                        $virtualLesson->sort_order = $virtualLessons->count() + 1;
                        $virtualLessons->push($virtualLesson);
                    }
                }

                if ($virtualLessons->isEmpty()) {
                    continue;
                }

                $origTitle = trim((string)($session['title'] ?? ''));

                if (preg_match('/^Buổi\s*\d+(.*)$/iu', $origTitle, $matches)) {
                    $title = 'Buổi ' . $sessionCounter . $matches[1];
                } else {
                    $title = 'Buổi ' . $sessionCounter . ('' !== $origTitle ? ': ' . $origTitle : '');
                }

                $chapterIdentity = $session['id'] ?? $session['key'] ?? sha1($origTitle);
                $chapterOccurrences[$chapterIdentity] = ($chapterOccurrences[$chapterIdentity] ?? 0) + 1;

                $curriculum->push((object)[
                    'id' => null,
                    'title' => $title,
                    'source_key' => 'program-session:' . ($hocphan->id ?? $hocphan->id_hocphan) . ':' . $chapterIdentity . ':' . $chapterOccurrences[$chapterIdentity],
                    'sort_order' => $sessionCounter,
                    'lessons' => $virtualLessons,
                    'is_virtual' => true,
                    'program_id' => $programId,
                    'program_name' => $program->ten ?? null,
                    'subject_id' => (int)$hocphan->id_hocphan,
                    'subject_name' => $hocphan->ten_monhoc,
                ]);
                $sessionCounter++;
            }
        }

        $programExamChapter = $this->buildProgramExamChapter(
            $programId,
            $program,
            $standaloneExams,
            $resources['centerExams']
        );

        if ($programExamChapter) {
            $curriculum->push($programExamChapter);
        }

        return $curriculum;
    }

    /**
     * Build the standalone exam chapter for a program.
     *
     * @param int $programId
     * @param object|null $program
     * @param Collection $standaloneExams
     * @param Collection $allCenterExams
     *
     * @return object|null
     */
    private function buildProgramExamChapter(
        int $programId,
        ?object $program,
        Collection $standaloneExams,
        Collection $allCenterExams
    ): ?object {
        $examLessons = collect();

        foreach ($standaloneExams as $assignment) {
            $exam = $allCenterExams->get((int)$assignment->exam_id);

            if (!$exam) {
                continue;
            }

            $examLesson = $this->mapProgramItemToLesson(
                [
                    'type' => 'center_exam',
                    'sourceId' => $exam->id,
                    'name' => $exam->title ?? 'Bài thi',
                ],
                collect(),
                collect(),
                collect(),
                $allCenterExams,
                collect()
            );

            if ($examLesson) {
                $examLesson->sort_order = $examLessons->count() + 1;
                $examLessons->push($examLesson);
            }
        }

        if ($examLessons->isEmpty()) {
            return null;
        }

        $programName = trim((string)($program->ten ?? 'Chương trình'));

        return (object)[
            'id' => null,
            'title' => 'Bài thi kết thúc: ' . $programName,
            'sort_order' => 9999,
            'lessons' => $examLessons,
            'is_virtual' => true,
            'is_program_exam' => true,
            'program_id' => $programId,
            'program_name' => $programName,
            'subject_id' => null,
            'subject_name' => 'Bài thi kết thúc',
        ];
    }

    /**
     * Load shared learning resources once for the current service instance.
     *
     * @return array
     */
    private function getProgramCurriculumResources(): array
    {
        if (null !== $this->programCurriculumResources) {
            return $this->programCurriculumResources;
        }

        $this->programCurriculumResources = $this->curriculumRepository
            ->getProgramCurriculumResources();

        return $this->programCurriculumResources;
    }

    /**
     * Renumber virtual program sessions for the requested program order.
     *
     * @param Collection $curriculum
     * @param int $sessionCounter
     *
     * @return Collection
     */
    private function renumberProgramCurriculum(Collection $curriculum, int &$sessionCounter): Collection
    {
        foreach ($curriculum as $chapter) {
            if (!empty($chapter->is_program_exam)) {
                continue;
            }

            $originalTitle = trim((string)($chapter->title ?? ''));

            if (preg_match('/^Buổi\s*\d+(.*)$/iu', $originalTitle, $matches)) {
                $chapter->title = 'Buổi ' . $sessionCounter . $matches[1];
            } else {
                $chapter->title = 'Buổi ' . $sessionCounter . ('' !== $originalTitle ? ': ' . $originalTitle : '');
            }

            $chapter->sort_order = $sessionCounter;
            $sessionCounter++;
        }

        return $curriculum;
    }

    /**
     * @param array $item
     * @param Collection $allBaigiang
     * @param Collection $allBaitap
     * @param Collection $allDethi
     * @param Collection $allCenterExams
     * @param Collection $allTailieu
     *
     * @return object|null
     */
    private function mapProgramItemToLesson(
        array $item,
        Collection $allBaigiang,
        Collection $allBaitap,
        Collection $allDethi,
        Collection $allCenterExams,
        Collection $allTailieu
    ): ?object {
        $type = strtolower((string)($item['type'] ?? ''));
        $sourceId = $item['source_id'] ?? $item['sourceId'] ?? null;
        $title = trim((string)($item['name'] ?? ''));
        $url = trim((string)($item['url'] ?? $item['cloudUrl'] ?? ''));

        if ('' === $url && filter_var($title, FILTER_VALIDATE_URL)) {
            $url = $title;
        }

        $description = '';
        $duration = 0;
        $baigiangId = null;
        $storageType = 'public';
        $r2Key = null;
        $hlsStatus = null;
        $fileName = null;
        $fileSize = 0;
        $flashcardsPayload = null;
        $dialoguePayload = null;
        $vocabularyPayload = null;
        $meta = [
            'question_count' => 0,
            'max_attempts' => 0,
            'pass_score' => 0,
            'max_score' => 0,
            'wrong_score' => 0,
            'start_url' => '',
        ];

        if (in_array($type, ['bg', 'video', 'audio', 'scorm', 'xapi'], true)) {
            $lecture = $allBaigiang->get($sourceId);

            if (!$lecture) {
                if ('' === $url) {
                    return null;
                }

                $type = in_array($type, ['bg', 'video'], true) ? 'video' : $type;
                $title = '' !== $title ? $title : 'Video bài học';
                $baigiangId = is_numeric($sourceId) ? (int)$sourceId : null;
                $fileName = $this->fileNameFromPath($url);
            } else {
                $type = strtolower((string)($lecture->loai ?: 'video'));
                $title = '' !== $title ? $title : (string)$lecture->ten;
                $url = '' !== $url
                    ? $url
                    : (string)(
                        ($lecture->url ?? null)
                        ?: ($lecture->file_path ?? null)
                        ?: ($lecture->scorm_package_url ?? null)
                        ?: ''
                    );
                $description = (string)($item['mo_ta'] ?? $lecture->mo_ta ?? '');
                $duration = (int)($lecture->duration_seconds ?? 0);

                $baigiangId = (int)$lecture->id;
                $storageType = (string)($lecture->storage_type ?? 'public');
                $fileName = $lecture->file_name ?? null;
                $r2Key = $lecture->r2_key ?? null;
                $hlsStatus = $lecture->hls_status ?? null;
            }
        } elseif (in_array($type, ['hw', 'homework', 'bai_tap', 'center_hw'], true)) {
            $homework = $allBaitap->get($sourceId);
            $type = 'homework';
            $title = '' !== $title ? $title : (string)($homework->ten ?? 'Bài tập');
            $description = (string)($homework->mo_ta ?? '');
            $url = '' !== $url ? $url : ($homework ? $this->studentBaseUrl() . '/bai-tap/' . $homework->id : '');
            $meta['pass_score'] = (int)($homework->ti_le_dat ?? 50);
            $meta['max_score'] = (float)($homework->total_score ?? 10);
            $meta['max_attempts'] = (int)($homework->max_attempts ?? 1);
            $meta['start_url'] = $url;
        } elseif (in_array($type, ['test', 'quiz', 'exam', 'trac_nghiem'], true)) {
            $quiz = $allDethi->get($sourceId);
            $type = 'quiz';
            $title = '' !== $title ? $title : (string)($quiz->ten ?? 'Bài kiểm tra');
            $description = (string)($quiz->mo_ta ?? '');
            $url = '' !== $url ? $url : ($sourceId ? $this->studentBaseUrl() . '/quiz/' . $sourceId : '');
            $duration = (int)(($quiz->thoi_gian_phut ?? 0) * 60);
            $meta['question_count'] = (int)($quiz->so_cau ?? 0);
            $meta['max_attempts'] = (int)($quiz->so_lan_thi_toi_da ?? 0);
            $meta['pass_score'] = (int)($quiz->ti_le_dat ?? 50);
            $meta['max_score'] = (float)($quiz->diem_toi_da ?? 10);
            $meta['wrong_score'] = (float)($quiz->diem_sai ?? 0);
            $meta['start_url'] = $url;
        } elseif ('center_exam' === $type) {
            $exam = $allCenterExams->get($sourceId);
            $title = '' !== $title ? $title : (string)($exam->title ?? 'Bài thi');
            $description = (string)($exam->description ?? '');
            $duration = (int)(($exam->duration_minutes ?? 0) * 60);
            $url = '' !== $url ? $url : ($sourceId ? $this->studentBaseUrl() . '/thi/' . $sourceId : '');
            $meta['question_count'] = !empty($exam->real_question_count) ? (int)$exam->real_question_count : (int)(($exam->mc_count ?? 0) + ($exam->essay_count ?? 0));
            $meta['max_attempts'] = (int)($exam->max_attempts ?? 0);
            $meta['pass_score'] = (int)($exam->pass_score ?? 50);
            $meta['max_score'] = (float)($exam->total_score ?? 10);
            $meta['wrong_score'] = 0.0;
            $meta['start_url'] = $url;
        } elseif ('dialogue' === $type) {
            $doc = $allTailieu->get((int)$sourceId);
            $privatePayload = !empty($item['class_dialogue_copy'])
                ? ($item['dialogue_payload'] ?? null)
                : (!empty($item['program_dialogue_copy'])
                    ? ($item['program_dialogue_payload'] ?? $item['dialogue_payload'] ?? null)
                    : null);

            if ((!$doc || 'dialogue' !== $doc->loai) && empty($privatePayload)) {
                return null;
            }

            $title = '' !== $title ? $title : (string)($doc->ten ?? 'Mẫu hội thoại');
            $description = (string)($doc->mo_ta ?? '');
            $url = '' !== $url ? $url : (string)($doc->file_path ?? '');
            $dialoguePayload = $privatePayload ?: ($doc->payload ?? null);
        } elseif ('flashcard' === $type) {
            $doc = $allTailieu->get((int)$sourceId);
            $privatePayload = (!empty($item['class_copy']) || !empty($item['program_flashcard_copy'])) && !empty($item['flashcards_payload'])
                ? $item['flashcards_payload']
                : null;

            if ((!$doc || 'flashcard' !== $doc->loai) && null === $privatePayload) {
                return null;
            }

            $title = '' !== $title ? $title : (string)($doc->ten ?? 'Flashcard');
            $description = (string)($doc->mo_ta ?? '');
            $url = '' !== $url ? $url : (string)($doc->file_path ?? '');
            $flashcardsPayload = $privatePayload ?? ($doc->payload ?? null);
        } elseif ('vocabulary' === $type) {
            $doc = $allTailieu->get((int)$sourceId);
            $privatePayload = !empty($item['class_vocabulary_copy'])
                ? ($item['vocabulary_payload'] ?? null)
                : (!empty($item['program_vocabulary_copy'])
                    ? ($item['program_vocabulary_payload'] ?? $item['vocabulary_payload'] ?? null)
                    : null);

            if ((!$doc || 'vocabulary' !== $doc->loai) && empty($privatePayload)) {
                return null;
            }

            $title = '' !== $title ? $title : (string)($doc->ten ?? 'Từ vựng');
            $description = (string)($doc->mo_ta ?? '');
            $url = '' !== $url ? $url : (string)($doc->file_path ?? '');
            $fileName = $doc->file_name ?? null;
            $vocabularyPayload = $privatePayload ?: ($doc->payload ?? null);
        } elseif (in_array($type, ['doc', 'document', 'docx', 'pdf', 'ppt', 'pptx', 'word', 'excel', 'xls', 'xlsx', 'zip', 'file'], true)) {
            $doc = $allTailieu->get((int)$sourceId);
            $type = in_array($doc->loai ?? null, ['flashcard', 'dialogue', 'vocabulary'], true) ? $doc->loai : 'document';
            $title = '' !== $title ? $title : (string)($doc->ten ?? 'Tài liệu');
            $description = (string)($doc->mo_ta ?? '');
            $url = '' !== $url ? $url : (string)($doc->file_path ?? '');
            $fileName = $doc->file_name ?? null;
            $fileSize = (int)($doc->file_size ?? 0);
            $flashcardsPayload = 'flashcard' === $type
                ? ((!empty($item['class_copy']) || !empty($item['program_flashcard_copy'])) && !empty($item['flashcards_payload'])
                    ? $item['flashcards_payload']
                    : ($doc->payload ?? null))
                : null;
            $dialoguePayload = 'dialogue' === $type
                ? ((!empty($item['class_dialogue_copy']) || !empty($item['program_dialogue_copy'])) && !empty($item['dialogue_payload'])
                    ? $item['dialogue_payload']
                    : ($doc->payload ?? null))
                : null;
            $vocabularyPayload = 'vocabulary' === $type
                ? (!empty($item['class_vocabulary_copy'])
                    ? ($item['vocabulary_payload'] ?? $doc->payload ?? null)
                    : (!empty($item['program_vocabulary_copy'])
                        ? ($item['program_vocabulary_payload'] ?? $item['vocabulary_payload'] ?? $doc->payload ?? null)
                        : ($doc->payload ?? null)))
                : null;
        } else {
            return null;
        }

        return (object)[
            'id' => null,
            'title' => '' !== $title ? $title : 'Nội dung học',
            'content_type' => $type,
            'content_url' => $url,
            'flashcards_payload' => $flashcardsPayload,
            'dialogue_payload' => $dialoguePayload,
            'vocabulary_payload' => $vocabularyPayload,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'description' => $description,
            'duration_seconds' => $duration,
            'baigiang_id' => $baigiangId,
            'source_id' => $sourceId ? (int)$sourceId : null,
            'gate_key' => strtolower($type) . ':' . ($sourceId ?: md5($title . '|' . $url)),
            'bg_storage_type' => $storageType,
            'r2_key' => $r2Key,
            'hls_status' => $hlsStatus,
            'start_url' => $meta['start_url'],
            'question_count' => $meta['question_count'],
            'max_attempts' => $meta['max_attempts'],
            'pass_score' => $meta['pass_score'],
            'max_score' => $meta['max_score'],
            'wrong_score' => $meta['wrong_score'],
            'is_assessment_gate' => in_array($type, ['quiz', 'center_exam', 'homework'], true),
            'is_passed_gate' => false,
        ];
    }

    /**
     * @return string
     */
    private function studentBaseUrl(): string
    {
        return config('app.is_center') ? '/hoc-vien' : '/sv/center';
    }

    /**
     * Resolve assessment source ID from lesson URLs.
     *
     * @param object $lesson
     * @param string $normalizedType
     *
     * @return int|null
     */
    private function resolveAssessmentSourceIdFromUrl(object $lesson, string $normalizedType): ?int
    {
        $url = (string)($lesson->start_url ?? $lesson->content_url ?? '');

        if ('' === trim($url)) {
            return null;
        }

        $patterns = match ($normalizedType) {
            'homework' => ['~/bai-tap/(\d+)~'],
            'quiz' => ['~/quiz/(\d+)~'],
            'center_exam' => ['~/thi/(\d+)~', '~/exam/(\d+)~'],
            default => [],
        };

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return (int)$matches[1];
            }
        }

        return null;
    }

    /**
     * Resolve assessment type from lesson URLs.
     *
     * @param object $lesson
     *
     * @return string|null
     */
    private function resolveAssessmentTypeFromUrl(object $lesson): ?string
    {
        $url = (string)($lesson->start_url ?? $lesson->content_url ?? '');

        if (str_contains($url, '/bai-tap/')) {
            return 'homework';
        }

        if (str_contains($url, '/quiz/')) {
            return 'quiz';
        }

        if (str_contains($url, '/thi/') || str_contains($url, '/exam/')) {
            return 'center_exam';
        }

        return null;
    }

    /**
     * Get IDs that can be stored in the progress table.
     *
     * @param Collection $lessons
     *
     * @return array
     */
    private function getProgressLessonIds(Collection $lessons): array
    {
        return $lessons
            ->pluck('id')
            ->merge($lessons->pluck('source_id'))
            ->merge($lessons->pluck('baigiang_id'))
            ->filter()
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Count completed lessons using the learning page rules.
     *
     * @param Collection $lessons
     * @param array $progressIds
     *
     * @return int
     */
    private function countCompletedLessons(Collection $lessons, array $progressIds): int
    {
        return $lessons->filter(function ($lesson) use ($progressIds) {
            if (!empty($lesson->is_assessment_gate)) {
                return !empty($lesson->is_passed_gate);
            }

            $progressId = $lesson->id ?? $lesson->source_id ?? $lesson->baigiang_id ?? null;

            return $progressId && in_array((int)$progressId, $progressIds, true);
        })->count();
    }

    /**
     * @param string $type
     *
     * @return bool
     */
    private function isAssessmentType(string $type): bool
    {
        return null !== $this->normalizeAssessmentType($type);
    }

    /**
     * @param string $type
     *
     * @return string|null
     */
    private function normalizeAssessmentType(string $type): ?string
    {
        $type = strtolower(trim($type));

        if ('quiz' === $type) {
            return 'quiz';
        }

        if (in_array($type, ['center_exam', 'exam', 'test', 'trac_nghiem', 'trac-nghiem'], true)) {
            return 'center_exam';
        }

        if (in_array($type, ['homework', 'bai_tap', 'bai-tap', 'hw', 'center_hw'], true)) {
            return 'homework';
        }

        return null;
    }

    /**
     * Cache Schema::hasColumn for homework submissions class scope.
     *
     * @return bool
     */
    private function baiTapNopHasClassScope(): bool
    {
        if (null === self::$baiTapNopHasClassScope) {
            self::$baiTapNopHasClassScope = Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id');
        }

        return self::$baiTapNopHasClassScope;
    }

    /**
     * Normalize lesson assessment metadata without querying the database.
     *
     * @param Collection $lessons
     *
     * @return Collection
     */
    private function normalizeAssessmentLessons(Collection $lessons): Collection
    {
        return $lessons->map(function ($lesson) {
            $type = strtolower((string)($lesson->content_type ?? ''));
            $normalizedType = $this->normalizeAssessmentType($type)
                ?? $this->resolveAssessmentTypeFromUrl($lesson)
                ?? $type;
            $sourceId = $lesson->source_id
                ?? $lesson->baigiang_id
                ?? null;

            if (null === $sourceId) {
                $sourceId = $this->resolveAssessmentSourceIdFromUrl($lesson, $normalizedType);
            }

            if (null !== $sourceId) {
                $sourceId = (int)$sourceId;
            }

            $lesson->content_type = $normalizedType;
            $lesson->source_id = $sourceId;
            $lesson->gate_key = $lesson->gate_key ?? ($normalizedType . ':' . ($sourceId ?: ($lesson->id ?? md5($lesson->title ?? ''))));
            $lesson->is_assessment_gate = $this->isAssessmentType($normalizedType);
            $lesson->is_passed_gate = (bool)($lesson->is_passed_gate ?? false);

            foreach ($this->learningAccessService->progressPolicy($lesson) as $field => $value) {
                $lesson->{$field} = $value;
            }

            return $lesson;
        });
    }

    /**
     * Load assessment attempt aggregates for many classes in few queries.
     *
     * @param string $masv
     * @param array $quizIds
     * @param array $examIds
     * @param array $homeworkIds
     * @param array $lhpIds
     *
     * @return array
     */
    private function loadAssessmentAttemptData(
        string $masv,
        array $quizIds,
        array $examIds,
        array $homeworkIds,
        array $lhpIds
    ): array {
        $examAttemptIds = array_values(array_unique(array_merge($quizIds, $examIds)));
        $examScores = collect();
        $examCounts = collect();

        if (!empty($examAttemptIds)) {
            $examScores = DB::table('table_center_exam_attempt')
                ->where('masv', $masv)
                ->whereIn('status', ['submitted', 'graded'])
                ->whereIn('exam_id', $examAttemptIds)
                ->select('exam_id', DB::raw('MAX(score) as best_score'))
                ->groupBy('exam_id')
                ->get()
                ->keyBy('exam_id');

            $examCounts = DB::table('table_center_exam_attempt')
                ->where('masv', $masv)
                ->whereIn('status', ['submitted', 'graded'])
                ->whereIn('exam_id', $examAttemptIds)
                ->select('exam_id', DB::raw('COUNT(*) as attempt_count'))
                ->groupBy('exam_id')
                ->get()
                ->keyBy('exam_id');
        }

        $homeworkScores = [];
        $homeworkCounts = [];
        $homeworkScoresGlobal = collect();
        $homeworkCountsGlobal = collect();
        $lhpIds = array_values(array_unique(array_filter(array_map('intval', $lhpIds))));

        if (!empty($homeworkIds)) {
            $submissionHasClassScope = $this->baiTapNopHasClassScope();

            if ($submissionHasClassScope && !empty($lhpIds)) {
                $scoreRows = DB::table('table_center_bai_tap_nop AS sub')
                    ->join('table_center_bai_tap AS hw', 'hw.id', '=', 'sub.bai_tap_id')
                    ->where('sub.masv', $masv)
                    ->whereIn('sub.bai_tap_id', $homeworkIds)
                    ->whereIn('sub.center_lhp_id', $lhpIds)
                    ->where('sub.is_result_published', 1)
                    ->select(
                        'sub.center_lhp_id',
                        'sub.bai_tap_id',
                        DB::raw('MAX(COALESCE(sub.final_score, sub.diem, 0)) AS best_score'),
                        DB::raw('MAX(COALESCE(hw.total_score, 0)) AS max_score')
                    )
                    ->groupBy('sub.center_lhp_id', 'sub.bai_tap_id')
                    ->get();

                foreach ($scoreRows as $row) {
                    $classId = (int)$row->center_lhp_id;

                    if (!isset($homeworkScores[$classId])) {
                        $homeworkScores[$classId] = collect();
                    }
                    $homeworkScores[$classId][(int)$row->bai_tap_id] = $row;
                }

                foreach ($homeworkScores as $classId => $rows) {
                    $homeworkScores[$classId] = collect($rows);
                }

                $countRows = DB::table('table_center_bai_tap_nop')
                    ->where('masv', $masv)
                    ->whereIn('bai_tap_id', $homeworkIds)
                    ->whereIn('center_lhp_id', $lhpIds)
                    ->select(
                        'center_lhp_id',
                        'bai_tap_id',
                        DB::raw('COUNT(*) as attempt_count')
                    )
                    ->groupBy('center_lhp_id', 'bai_tap_id')
                    ->get();

                foreach ($countRows as $row) {
                    $classId = (int)$row->center_lhp_id;

                    if (!isset($homeworkCounts[$classId])) {
                        $homeworkCounts[$classId] = collect();
                    }
                    $homeworkCounts[$classId][(int)$row->bai_tap_id] = $row;
                }

                foreach ($homeworkCounts as $classId => $rows) {
                    $homeworkCounts[$classId] = collect($rows);
                }
            } else {
                $homeworkScoresGlobal = DB::table('table_center_bai_tap_nop AS sub')
                    ->join('table_center_bai_tap AS hw', 'hw.id', '=', 'sub.bai_tap_id')
                    ->where('sub.masv', $masv)
                    ->whereIn('sub.bai_tap_id', $homeworkIds)
                    ->where('sub.is_result_published', 1)
                    ->select(
                        'sub.bai_tap_id',
                        DB::raw('MAX(COALESCE(sub.final_score, sub.diem, 0)) AS best_score'),
                        DB::raw('MAX(COALESCE(hw.total_score, 0)) AS max_score')
                    )
                    ->groupBy('sub.bai_tap_id')
                    ->get()
                    ->keyBy('bai_tap_id');

                $homeworkCountsGlobal = DB::table('table_center_bai_tap_nop')
                    ->where('masv', $masv)
                    ->whereIn('bai_tap_id', $homeworkIds)
                    ->select('bai_tap_id', DB::raw('COUNT(*) as attempt_count'))
                    ->groupBy('bai_tap_id')
                    ->get()
                    ->keyBy('bai_tap_id');
            }
        }

        return [
            'exam_scores' => $examScores,
            'exam_counts' => $examCounts,
            'homework_scores' => $homeworkScores,
            'homework_counts' => $homeworkCounts,
            'homework_scores_global' => $homeworkScoresGlobal,
            'homework_counts_global' => $homeworkCountsGlobal,
        ];
    }

    /**
     * Apply preloaded assessment aggregates onto lessons.
     *
     * @param Collection $lessons
     * @param array $attemptScores
     * @param array $attemptCounts
     *
     * @return Collection
     */
    private function applyAssessmentAttemptData(
        Collection $lessons,
        array $attemptScores,
        array $attemptCounts
    ): Collection {
        return $lessons->map(function ($lesson) use ($attemptScores, $attemptCounts) {
            $type = strtolower((string)($lesson->content_type ?? ''));
            $normalizedType = $this->normalizeAssessmentType($type) ?? $type;

            $lesson->content_type = $normalizedType;
            $lesson->gate_key = $lesson->gate_key ?? ($normalizedType . ':' . ($lesson->source_id ?? $lesson->id ?? md5($lesson->title ?? '')));
            $lesson->is_assessment_gate = $this->isAssessmentType($normalizedType);
            $lesson->is_passed_gate = false;

            if (!$lesson->is_assessment_gate || empty($lesson->source_id)) {
                return $lesson;
            }

            $storedBestScore = (float)data_get($attemptScores, $normalizedType . '.' . (int)$lesson->source_id . '.best_score', 0);
            $attemptCount = (int)data_get($attemptCounts, $normalizedType . '.' . (int)$lesson->source_id . '.attempt_count', 0);
            $maxScore = (float)($lesson->max_score ?? 0);
            $maxAttempts = (int)($lesson->max_attempts ?? 0);
            $percent = $storedBestScore;
            $bestScore = $storedBestScore;

            if ('center_exam' === $normalizedType) {
                $percent = max(0, min(100, $storedBestScore));
                $bestScore = $maxScore > 0 ? round(($percent / 100) * $maxScore, 2) : 0;
            } elseif ('homework' === $normalizedType) {
                $resolvedMaxScore = (float)data_get($attemptScores, $normalizedType . '.' . (int)$lesson->source_id . '.max_score', $maxScore);
                $maxScore = $resolvedMaxScore > 0 ? $resolvedMaxScore : $maxScore;
                $percent = $maxScore > 0 ? ($storedBestScore / $maxScore) * 100 : 0;
                $bestScore = $storedBestScore;
            } elseif ($maxScore > 0) {
                $percent = ($storedBestScore / $maxScore) * 100;
            }

            $lesson->best_score = $bestScore;
            $lesson->best_score_percent = $percent;
            $lesson->attempt_count = $attemptCount;
            $lesson->remaining_attempts = $maxAttempts > 0 ? max(0, $maxAttempts - $attemptCount) : null;
            $lesson->can_start_assessment = $maxAttempts <= 0 || $attemptCount < $maxAttempts;
            $lesson->is_passed_gate = $attemptCount > 0;

            return $lesson;
        });
    }

    /**
     * Deep-clone curriculum chapters/lessons for safe per-class mutation.
     *
     * @param Collection $curriculum
     *
     * @return Collection
     */
    private function cloneCurriculum(Collection $curriculum): Collection
    {
        return $curriculum->map(function ($chapter) {
            $clonedChapter = clone $chapter;
            $clonedChapter->lessons = collect($chapter->lessons ?? [])->map(
                fn ($lesson) => clone $lesson
            );

            return $clonedChapter;
        })->values();
    }
}
