<?php

namespace App\Services\Center;

use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterProgramRatingConstants;
use App\Constants\CenterTeacherProgramConstants;
use App\Repository\Center\ChuongTrinhRepository;
use App\Repository\Center\GvCenterDashboardRepository;
use App\Validators\Request\CenterTeacherProgramValidator;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GvCenterTeachingProgramService
{
    public function __construct(
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly GvCenterDashboardRepository $dashboardRepository,
        private readonly CenterOfficePreviewService $officePreviewService,
        private readonly CenterPdfPreviewService $pdfPreviewService,
        private readonly ProgramContactService $programContactService,
        private readonly ProgramFaqService $programFaqService,
        private readonly ProgramLearningRulesService $programLearningRulesService,
        private readonly ProgramOverviewService $programOverviewService,
        private readonly ProgramVersionService $programVersionService,
        private readonly CenterTeacherProgramValidator $teacherProgramValidator
    ) {
    }

    /**
     * Get program view data.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return array
     */
    public function getProgramViewData(object|null $gv, Request $request): array
    {
        $filters = $this->teacherProgramValidator->validateListFilters($request);
        $hasActiveFilters = $this->hasActiveProgramFilters($filters);
        $emptyPayload = $this->emptyProgramViewData($filters, $hasActiveFilters);

        if (!$gv) {
            return $emptyPayload;
        }

        $classes = $this->dashboardRepository->getTeacherProgramClasses((int)$gv->id);
        $programIds = $classes->pluck('program_id')->filter()->map(fn ($id) => (int)$id)->unique()->values()->all();

        if (empty($programIds)) {
            return $emptyPayload;
        }

        $classIds = $classes->pluck('id')->map(fn ($id) => (int)$id)->all();
        $allSubjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id) => (int)$id)->unique()->values()->all();
        $programs = $this->dashboardRepository->getTeacherProgramsForCards($programIds, $filters);
        $classesByProgram = $classes->groupBy(fn ($class) => (int)$class->program_id);
        $ratingStats = $this->dashboardRepository->getProgramRatingStatsByIds($programIds);
        $durationMinutes = $this->dashboardRepository->getProgramDurationMinutesByClassIds($classIds);
        $lessonCounts = $this->dashboardRepository->getLessonCountsByClassIds($classIds);
        $materialCount = $this->dashboardRepository->countLecturesForClassesAndSubjects($classIds, $allSubjectIds)
            + $this->dashboardRepository->countDocumentsForProgramsAndSubjects($programIds, $allSubjectIds);

        $cards = $programs->map(function ($program) use ($classesByProgram, $ratingStats, $durationMinutes, $lessonCounts) {
            $programId = (int)$program->id;

            return $this->buildProgramCard(
                $program,
                $classesByProgram->get($programId, collect()),
                $ratingStats->get($programId),
                (int)($durationMinutes[$programId] ?? $durationMinutes[(string)$programId] ?? 0),
                (int)($lessonCounts[$programId] ?? $lessonCounts[(string)$programId] ?? 0)
            );
        })->values();

        return [
            'programs' => $cards,
            'categories' => $this->dashboardRepository->getTeacherProgramCategories(),
            'filters' => $filters,
            'filter_labels' => $this->buildProgramFilterLabels(),
            'stats' => $this->buildProgramStats(
                count($programIds),
                $classes->count(),
                (int)$classes->sum(fn ($class) => (int)($class->sv_count ?? 0)),
                $materialCount
            ),
            'has_active_filters' => $hasActiveFilters,
            'empty_display_message' => $hasActiveFilters
                ? CenterTeacherProgramConstants::EMPTY_FILTER_MESSAGE
                : CenterTeacherProgramConstants::EMPTY_MESSAGE,
        ];
    }

    /**
     * Get an assigned program's detail data for a teacher.
     *
     * @param object|null $gv
     * @param int $programId
     *
     * @return array
     */
    public function getTeachingProgramDetailData(object|null $gv, int $programId): array
    {
        abort_unless($gv, 403);

        $classes = $this->dashboardRepository->getTeacherProgramClasses((int)$gv->id)
            ->filter(fn ($class) => (int)$class->program_id === $programId)
            ->values();
        abort_if($classes->isEmpty(), 403);

        $program = $this->chuongTrinhRepository->getProgramDetailById($programId);
        abort_unless($program, 404);

        $subjectRows = $this->dashboardRepository->getTeacherProgramSubjects($programId);
        $sourceIds = $subjectRows->flatMap(function ($subject): array {
            $sessions = json_decode((string)($subject->sessions_json ?? '[]'), true);

            return collect(is_array($sessions) ? $sessions : [])
                ->flatMap(fn (array $session) => $session['comps'] ?? $session['items'] ?? [])
                ->map(fn (array $item) => [
                    'type' => (string)($item['type'] ?? ''),
                    'id' => (int)($item['source_id'] ?? $item['sourceId'] ?? 0),
                ])->all();
        });
        $lectures = $this->dashboardRepository->getTeacherProgramLectures($sourceIds
            ->whereIn('type', ['bg', 'video', 'audio'])->pluck('id')->filter()->unique()->all());
        $documents = $this->dashboardRepository->getTeacherProgramDocuments($sourceIds
            ->whereIn('type', ['doc', 'flashcard', 'dialogue', 'vocabulary'])->pluck('id')->filter()->unique()->all());
        $exams = $this->dashboardRepository->getTeacherProgramExams($sourceIds
            ->where('type', 'center_exam')->pluck('id')->filter()->unique()->all());
        $legacyExams = $this->dashboardRepository->getTeacherProgramLegacyExams($sourceIds
            ->whereIn('type', ['test', 'quiz', 'exam'])->pluck('id')->filter()->unique()->all());
        $materialNames = $subjectRows->flatMap(fn ($subject) => array_filter(array_map('trim', explode(',', (string)($subject->giao_trinh_files ?? '')))))
            ->unique()->values()->all();
        $materialFiles = $this->dashboardRepository->getTeacherProgramMaterialFiles($materialNames);

        $sessionNumber = 0;
        $subjects = $subjectRows
            ->map(function ($subject) use (&$sessionNumber, $programId, $lectures, $documents, $exams, $legacyExams, $materialFiles): array {
                $rawSessions = json_decode((string)($subject->sessions_json ?? '[]'), true);
                $sessions = collect(is_array($rawSessions) ? $rawSessions : [])
                    ->map(function ($session) use (&$sessionNumber, $programId, $lectures, $documents, $exams, $legacyExams): array {
                        $sessionNumber++;
                        $rawItems = $session['comps'] ?? $session['items'] ?? [];
                        $items = collect(is_array($rawItems) ? $rawItems : [])
                            ->map(function ($item) use ($programId, $lectures, $documents, $exams, $legacyExams): array {
                                $type = (string)($item['type'] ?? '');
                                $sourceId = (int)($item['source_id'] ?? $item['sourceId'] ?? 0);
                                $lecture = $lectures->get($sourceId);
                                $document = $documents->get($sourceId);
                                $exam = 'center_exam' === $type ? $exams->get($sourceId) : $legacyExams->get($sourceId);
                                $previewRoute = match ($type) {
                                    'test', 'quiz', 'exam' => 'center.gv.program.preview.legacy_exam',
                                    'center_exam' => 'center.gv.program.preview.exam',
                                    'hw' => 'center.gv.program.preview.homework',
                                    default => null,
                                };
                                $resourceSource = match ($type) {
                                    'bg', 'video', 'audio' => 'lecture',
                                    'doc', 'flashcard', 'dialogue', 'vocabulary' => 'document',
                                    default => null,
                                };
                                $itemName = trim((string)($item['name'] ?? $item['title'] ?? $lecture->ten ?? $document->ten ?? '')) ?: 'Nội dung chưa đặt tên';
                                $rawUrl = trim((string)($item['url'] ?? ''));

                                if ('' === $rawUrl) {
                                    $rawUrl = trim((string)($lecture?->url ?: ($lecture?->file_path ?? '')));
                                }

                                if (filter_var($itemName, FILTER_VALIDATE_URL)) {
                                    $rawUrl = $itemName;
                                }
                                $mediaHost = strtolower((string)parse_url($rawUrl, PHP_URL_HOST));
                                $isExternalMedia = in_array($mediaHost, [
                                    'youtu.be', 'www.youtu.be', 'youtube.com', 'www.youtube.com',
                                    'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com',
                                    'vimeo.com', 'www.vimeo.com', 'player.vimeo.com',
                                ], true);
                                $fileExtension = strtolower((string)($item['file_ext'] ?? ''));

                                if ('' === $fileExtension) {
                                    $fileExtension = strtolower(pathinfo((string)($document->file_name ?? ''), PATHINFO_EXTENSION));
                                }

                                if ('' === $fileExtension) {
                                    $fileExtension = strtolower(pathinfo(parse_url((string)($document->file_path ?? ''), PHP_URL_PATH) ?: $itemName, PATHINFO_EXTENSION));
                                }

                                if ('' === $fileExtension) {
                                    $fileExtension = strtolower(pathinfo(parse_url((string)($item['url'] ?? ''), PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
                                }
                                $contentUrl = $resourceSource && $sourceId > 0 && !filter_var($rawUrl, FILTER_VALIDATE_URL)
                                    ? route('center.gv.lectures.open', ['source' => $resourceSource, 'id' => $sourceId])
                                    : (preg_match('~^https?://~i', $rawUrl) ? $rawUrl : null);
                                $documentPreviewUrl = 'doc' === $type && 'pdf' === $fileExtension && $sourceId > 0
                                    ? route('center.gv.program.preview.document', ['id' => $sourceId, 'program_id' => $programId])
                                    : null;

                                if ('doc' === $type && in_array($fileExtension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'], true) && $sourceId > 0) {
                                    $documentPreviewUrl = route('center.gv.program.preview.office', ['id' => $sourceId, 'program_id' => $programId]);
                                }

                                return [
                                    'name' => $itemName,
                                    'type' => $type,
                                    'file_ext' => $fileExtension,
                                    'label' => match ($type) {
                                        'test', 'quiz', 'exam', 'center_exam' => 'Bài thi / Quiz',
                                        'hw' => 'Bài tập',
                                        'bg', 'video', 'audio' => 'Bài giảng',
                                        'doc', 'flashcard', 'dialogue', 'vocabulary' => 'Học liệu',
                                        default => 'Nội dung',
                                    },
                                    'description' => trim((string)($item['description'] ?? $exam->description ?? $exam->mo_ta ?? '')),
                                    'exam_meta' => $exam ? [
                                        'duration' => (int)($exam->duration_minutes ?? $exam->thoi_gian_phut ?? 0),
                                        'attempts' => (int)($exam->max_attempts ?? $exam->so_lan_thi_toi_da ?? 0),
                                        'pass_score' => (float)($exam->pass_score ?? 50),
                                        'questions' => (int)($exam->mc_count ?? $exam->so_cau ?? 0) + (int)($exam->essay_count ?? 0),
                                    ] : null,
                                    'content_url' => 'doc' === $type && !$isExternalMedia ? null : $contentUrl,
                                    'preview_url' => $previewRoute && $sourceId > 0
                                        ? route($previewRoute, ['id' => $sourceId, 'program_id' => $programId, 'iframe' => 1, 'preview' => 1])
                                        : $documentPreviewUrl,
                                ];
                            })->values()->all();

                        return [
                            'number' => $sessionNumber,
                            'title' => trim((string)($session['title'] ?? '')) ?: 'Buổi ' . $sessionNumber,
                            'items' => $items,
                        ];
                    })->values()->all();

                $materials = collect(array_filter(array_map('trim', explode(',', (string)($subject->giao_trinh_files ?? '')))))
                    ->map(function (string $file) use ($materialFiles, $programId): array {
                        $document = $materialFiles->first(fn ($row) => $file === (string)$row->file_name
                            || $file === (string)$row->file_path
                            || 'center_monhoc/' . ltrim($file, '/') === (string)$row->file_path);
                        $extension = strtolower(pathinfo(parse_url($file, PHP_URL_PATH) ?: $file, PATHINFO_EXTENSION));
                        $previewRoute = match (true) {
                            'pdf' === $extension => 'center.gv.program.preview.document',
                            in_array($extension, ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'odt', 'ods', 'odp'], true) => 'center.gv.program.preview.office',
                            default => null,
                        };

                        return [
                            'name' => (string)($document->ten ?? basename($file)),
                            'type' => 'doc',
                            'file_ext' => $extension,
                            'description' => (string)($document->mo_ta ?? ''),
                            'content_url' => null,
                            'preview_url' => $document && $previewRoute
                                ? route($previewRoute, ['id' => (int)$document->id, 'program_id' => $programId])
                                : null,
                        ];
                    })->values()->all();

                return [
                    'name' => (string)$subject->ten_monhoc,
                    'description' => (string)($subject->mo_ta ?? ''),
                    'sessions' => $sessions,
                    'materials' => $materials,
                ];
            })->values();

        $standaloneExams = $this->dashboardRepository->getTeacherProgramStandaloneExams($programId)
            ->map(fn ($exam): array => [
                'name' => (string)$exam->title,
                'type' => 'center_exam',
                'description' => (string)($exam->description ?? ''),
                'exam_meta' => [
                    'duration' => (int)($exam->duration_minutes ?? 0),
                    'attempts' => (int)($exam->max_attempts ?? 0),
                    'pass_score' => (float)($exam->pass_score ?? 50),
                    'questions' => (int)($exam->mc_count ?? 0) + (int)($exam->essay_count ?? 0),
                ],
                'preview_url' => route('center.gv.program.preview.exam', [
                    'id' => (int)$exam->id,
                    'program_id' => $programId,
                    'iframe' => 1,
                ]),
            ]);

        $programItems = $subjects->flatMap(fn (array $subject) => $subject['sessions'])
            ->flatMap(fn (array $session) => $session['items']);
        $cdrs = $this->chuongTrinhRepository->getProgramCdrsByProgramId($programId);
        $classAggregations = $this->chuongTrinhRepository->getClassAggregationsByProgramId($programId);
        $programLine = trim((string)($program->program_line ?? ''));
        $programInfo = [
            'certificate' => $program->cert_name ?: 'Chưa cập nhật',
            'time' => ($classAggregations->start_date ?? null) && ($classAggregations->end_date ?? null)
                ? Carbon::parse($classAggregations->start_date)->format('d/m/Y') . ' - ' . Carbon::parse($classAggregations->end_date)->format('d/m/Y')
                : 'Chưa cập nhật',
            'type' => '' !== $programLine
                ? ($this->chuongTrinhRepository->findProgramLineLabel($programLine) ?? 'Chưa cập nhật')
                : 'Chưa cập nhật',
            'category' => $this->chuongTrinhRepository->getCategoryNameById($program->category_id ?? null) ?: 'Chưa cập nhật',
            'duration' => $program->so_buoi_hoc ? $program->so_buoi_hoc . ' buổi' : 'Chưa cập nhật',
            'student_limit' => ($classAggregations->max_students ?? null)
                ? 'Tối đa ' . $classAggregations->max_students . ' học viên/lớp'
                : 'Chưa cập nhật',
            'tuition' => null === $program->gia_tu
                ? 'Chưa cập nhật'
                : ($program->gia_tu > 0 ? number_format((float)$program->gia_tu, 0, ',', '.') . ' VNĐ' : 'Miễn phí'),
            'rules' => $program->quy_dinh_dang_ky ?: 'Chưa cập nhật',
            'team' => $program->tac_gia ?: 'Chưa cập nhật',
            'owner' => $program->created_by ?: 'Chưa cập nhật',
        ];
        $detailStats = [
            'subjects' => $subjects->count(),
            'outcomes' => $cdrs->count(),
            'classes' => $classes->count(),
            'lectures' => $programItems->whereIn('type', ['bg', 'video', 'audio', 'scorm', 'xapi', 'doc'])->count(),
            'exercises' => $programItems->whereIn('type', ['hw', 'test', 'quiz', 'exam', 'center_exam'])->count() + $standaloneExams->count(),
            'students' => (int)$classes->sum(fn ($class) => (int)($class->sv_count ?? 0)),
        ];

        return array_merge(
            compact('program', 'classes', 'subjects', 'standaloneExams', 'sessionNumber', 'cdrs', 'programInfo', 'detailStats'),
            [
                'headerThumbnailUrl' => $this->resolveProgramThumbnailUrl($program->thumbnail),
                'headerDescription' => Str::limit(trim((string)$program->mota), 220),
                'headerCreatedAt' => $program->created_at
                    ? Carbon::parse($program->created_at)->format('d/m/Y')
                    : null,
                'headerLearnUrl' => route('center.gv.program.learn', ['id' => $programId]),
            ],
            $this->programOverviewService->getOverviewDetailData($program),
            ['overviewClassFormat' => $this->formatTeachingProgramClassModes($classes)],
            $this->programLearningRulesService->getLearningRulesData($program),
            $this->programFaqService->getFaqDetailData($programId),
            $this->programContactService->getContactDetailData($programId),
            $this->programVersionService->getRevisionHistoryData($program)
        );
    }

    /**
     * Stream a program PDF in the teacher learning view.
     *
     * @param int $documentId
     *
     * @return StreamedResponse
     */
    public function previewTeachingProgramDocument(int $documentId): StreamedResponse
    {
        return $this->pdfPreviewService->preview($documentId);
    }

    /**
     * Preview an Office document in the teacher learning view.
     *
     * @param int $documentId
     *
     * @return Response|StreamedResponse
     */
    public function previewTeachingProgramOfficeDocument(int $documentId): Response|StreamedResponse
    {
        return $this->officePreviewService->preview($documentId);
    }

    /**
     * Get history view data.
     *
     * @param object|null $gv
     *
     * @return array
     */

    /**
     * Build empty program view payload.
     *
     * @param array $filters
     * @param bool $hasActiveFilters
     *
     * @return array
     */
    private function emptyProgramViewData(array $filters, bool $hasActiveFilters): array
    {
        return [
            'programs' => collect(),
            'categories' => $this->dashboardRepository->getTeacherProgramCategories(),
            'filters' => $filters,
            'filter_labels' => $this->buildProgramFilterLabels(),
            'stats' => $this->buildProgramStats(0, 0, 0, 0),
            'has_active_filters' => $hasActiveFilters,
            'empty_display_message' => $hasActiveFilters
                ? CenterTeacherProgramConstants::EMPTY_FILTER_MESSAGE
                : CenterTeacherProgramConstants::EMPTY_MESSAGE,
        ];
    }

    /**
     * Build program list stats payload.
     *
     * @param int $programCount
     * @param int $classCount
     * @param int $studentCount
     * @param int $materialCount
     *
     * @return array
     */
    private function buildProgramStats(
        int $programCount,
        int $classCount,
        int $studentCount,
        int $materialCount
    ): array {
        return [
            'program_count' => $programCount,
            'class_count' => $classCount,
            'student_count' => $studentCount,
            'material_count' => $materialCount,
            'program_label' => CenterTeacherProgramConstants::STAT_PROGRAM_LABEL,
            'class_label' => CenterTeacherProgramConstants::STAT_CLASS_LABEL,
            'student_label' => CenterTeacherProgramConstants::STAT_STUDENT_LABEL,
            'material_label' => CenterTeacherProgramConstants::STAT_MATERIAL_LABEL,
        ];
    }

    /**
     * Build shared filter labels for program list view.
     *
     * @return array
     */
    private function buildProgramFilterLabels(): array
    {
        return [
            'page_title' => CenterTeacherProgramConstants::PAGE_TITLE,
            'page_subtitle' => CenterTeacherProgramConstants::PAGE_SUBTITLE,
            'list_title' => CenterTeacherProgramConstants::LIST_TITLE,
            'list_subtitle' => CenterTeacherProgramConstants::LIST_SUBTITLE,
            'search_placeholder' => CenterTeacherProgramConstants::SEARCH_PLACEHOLDER,
            'category_all_label' => CenterTeacherProgramConstants::CATEGORY_ALL_LABEL,
            'sort_label' => CenterTeacherProgramConstants::SORT_LABEL,
            'filter_submit_label' => CenterTeacherProgramConstants::FILTER_SUBMIT_LABEL,
            'filter_clear_label' => CenterTeacherProgramConstants::FILTER_CLEAR_LABEL,
            'sort_options' => CenterTeacherProgramConstants::SORT_LABELS,
            'empty_message' => CenterTeacherProgramConstants::EMPTY_MESSAGE,
            'empty_filter_message' => CenterTeacherProgramConstants::EMPTY_FILTER_MESSAGE,
            'empty_icon' => CenterTeacherProgramConstants::EMPTY_ICON,
            'form_action' => route(CenterTeacherProgramConstants::ROUTE_INDEX),
            'clear_url' => route(CenterTeacherProgramConstants::ROUTE_INDEX),
        ];
    }

    /**
     * Build one program card payload for the grid view.
     *
     * @param object $program
     * @param Collection $programClasses
     * @param object|null $ratingStat
     * @param int $durationMinutes
     * @param int $lessonCount
     *
     * @return array
     */
    private function buildProgramCard(
        object $program,
        Collection $programClasses,
        ?object $ratingStat,
        int $durationMinutes,
        int $lessonCount
    ): array {
        $ratingScore = (float)($ratingStat->rating_score ?? 0);
        $ratingCount = (int)($ratingStat->rating_count ?? 0);
        $firstClass = $programClasses->first();

        return [
            'id' => (int)$program->id,
            'name' => (string)$program->ten,
            'thumbnail_url' => $this->resolveProgramThumbnailUrl($program->thumbnail ?? null),
            'lesson_count' => $lessonCount,
            'duration_label' => $this->formatProgramDuration($durationMinutes),
            'version_label' => CenterTeacherProgramConstants::VERSION_LABEL_PREFIX . ' '
                . ($program->current_revision_number
                    ? 'v' . (int)$program->current_revision_number
                    : CenterTeacherProgramConstants::VERSION_EMPTY),
            'author_label' => CenterTeacherProgramConstants::AUTHOR_LABEL_PREFIX . ' '
                . ('' !== trim((string)($program->tac_gia ?? ''))
                    ? trim((string)$program->tac_gia)
                    : CenterTeacherProgramConstants::AUTHOR_EMPTY),
            'description' => Str::limit(
                '' !== trim((string)($program->mota ?? $program->muc_tieu ?? ''))
                    ? trim((string)($program->mota ?? $program->muc_tieu))
                    : CenterTeacherProgramConstants::DESCRIPTION_EMPTY,
                CenterTeacherProgramConstants::DESCRIPTION_LIMIT
            ),
            'rating_score' => $ratingScore,
            'rating_count' => $ratingCount,
            'rating_stars' => $this->buildRatingStars($ratingScore),
            'student_count' => (int)$programClasses->sum(fn ($class) => (int)($class->sv_count ?? 0)),
            'student_badge_icon' => CenterTeacherProgramConstants::STUDENT_BADGE_ICON,
            'class_count' => $programClasses->count(),
            'card_url' => $firstClass
                ? route('center.gv.program.detail', ['id' => $program->id])
                : CenterTeacherProgramConstants::CARD_FALLBACK_URL,
            'lesson_badge_icon' => CenterTeacherProgramConstants::LESSON_BADGE_ICON,
            'duration_badge_icon' => CenterTeacherProgramConstants::DURATION_BADGE_ICON,
        ];
    }

    /**
     * Resolve program thumbnail URL.
     *
     * @param string|null $thumbnail
     *
     * @return string
     */
    private function resolveProgramThumbnailUrl(?string $thumbnail): string
    {
        $thumbnail = trim((string)$thumbnail);

        if ('' === $thumbnail) {
            return config(CenterTeacherProgramConstants::DEFAULT_THUMBNAIL_CONFIG);
        }

        if (Str::startsWith($thumbnail, ['http://', 'https://', '/'])) {
            return $thumbnail;
        }

        return asset($thumbnail);
    }

    /**
     * Format the learning modes of the teacher's assigned classes.
     *
     * @param Collection $classes
     *
     * @return string
     */
    private function formatTeachingProgramClassModes(Collection $classes): string
    {
        $availableModes = [];

        foreach ($classes as $class) {
            $rawModes = $class->loai_hinh_hoc ?? null;
            $decodedModes = is_array($rawModes) ? $rawModes : json_decode((string)$rawModes, true);
            $classModes = is_array($decodedModes) ? $decodedModes : [$rawModes];

            foreach ($classModes as $mode) {
                if (is_string($mode)) {
                    $availableModes[$mode] = true;
                }
            }
        }

        $labels = [];

        foreach ([
            CenterLearningModeConstants::OFFLINE_MODE => 'trực tiếp',
            CenterLearningModeConstants::ONLINE_MODE => 'trực tuyến',
            CenterLearningModeConstants::VIDEO_MODE => 'video',
        ] as $mode => $label) {
            if (isset($availableModes[$mode])) {
                $labels[] = $label;
            }
        }

        return 'Hình thức lớp: ' . ($labels ? implode(', ', $labels) : 'Chưa cập nhật');
    }

    /**
     * Format duration minutes as H:MM:SS.
     *
     * @param int $minutes
     *
     * @return string
     */
    private function formatProgramDuration(int $minutes): string
    {
        if ($minutes <= 0) {
            return CenterTeacherProgramConstants::DURATION_EMPTY;
        }

        $hours = intdiv($minutes, 60);
        $remainMinutes = $minutes % 60;

        return sprintf('%d:%02d:00', $hours, $remainMinutes);
    }

    /**
     * Build filled/empty star string for rating score.
     *
     * @param float $ratingScore
     *
     * @return string
     */
    private function buildRatingStars(float $ratingScore): string
    {
        $filled = (int)round(min(CenterProgramRatingConstants::MAX_RATING, max(0, $ratingScore)));
        $empty = CenterProgramRatingConstants::MAX_RATING - $filled;

        return str_repeat(CenterProgramRatingConstants::STAR_FILLED, $filled)
            . str_repeat(CenterProgramRatingConstants::STAR_EMPTY, $empty);
    }

    /**
     * Check whether program list filters are active.
     *
     * @param array $filters
     *
     * @return bool
     */
    private function hasActiveProgramFilters(array $filters): bool
    {
        return '' !== ($filters['search'] ?? '')
            || !empty($filters['category_id'])
            || (($filters['sort'] ?? CenterTeacherProgramConstants::DEFAULT_SORT)
                !== CenterTeacherProgramConstants::DEFAULT_SORT);
    }
}
