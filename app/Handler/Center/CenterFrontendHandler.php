<?php

namespace App\Handler\Center;

use App\Constants\CenterLeadConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Repository\Center\CenterFrontendRepository;
use App\Services\Center\CourseClassAssignmentService;
use App\Services\Center\CourseReviewService;
use App\Services\Center\HomepageConfigService;
use App\Services\Center\LeadConversionService;
use App\Services\Center\ProgramReviewService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\ProgramContactService;
use App\Services\Center\ProgramFaqService;
use App\Services\Center\ProgramVersionService;
use Throwable;
use App\Services\Center\CenterFrontendCatalogService;
use App\Services\Center\CenterFrontendProgramSessionService;
use App\Services\Center\CenterFrontendPublicPreviewService;

class CenterFrontendHandler
{
    private const JLPT_ARENA_LEVEL_ORDER = ['n5', 'n4', 'n3', 'n2', 'n1'];

    /**
     * Redirect an explicitly migrated public image to its verified R2 object.
     *
     * @param string $path
     *
     * @return RedirectResponse
     */
    public function legacyImageResponse(string $path): RedirectResponse
    {
        $path = str_starts_with($path, 'public/') ? substr($path, 7) : $path;
        $assets = config('site_assets.legacy', []);
        $url = isset($assets[$path]) ? config('site_assets.' . $assets[$path]) : null;
        abort_unless(is_string($url) && str_starts_with($url, 'https://'), 404);

        return redirect()->away($url, 302)->header('Cache-Control', 'public, max-age=86400');
    }

    public function __construct(
        private readonly ProgramReviewService $reviewService,
        private readonly KiemTraCuoiHocPhanHandler $examHandler,
        private readonly LeadConversionService $conversionService,
        private readonly CourseClassAssignmentService $classAssignmentService,
        private readonly CenterFrontendRepository $repository,
        private readonly HomepageConfigService $homepageConfigService,
        private readonly ProgramContactService $programContactService,
        private readonly ProgramVersionService $programVersionService,
        private readonly ProgramFaqService $programFaqService,
        private readonly CenterExamSiteService $examSiteService,
        private readonly CourseReviewService $courseReviewService,
        private readonly CenterFrontendCatalogService $catalogService,
        private readonly CenterFrontendProgramSessionService $programSessionService,
        private readonly CenterFrontendPublicPreviewService $publicPreviewService
    ) {
    }

    /**
     * Convert lead to student and enroll purchased classes.
     *
     * @param int $leadId
     * @param int|null $orderId
     *
     * @return string|null
     */
    public function convertLeadAndEnroll(int $leadId, ?int $orderId = null): ?string
    {
        $masv = $this->conversionService->convertLead($leadId);

        if ($masv) {
            $this->conversionService->enrollInPurchasedClasses($masv, $leadId, $orderId);
        }

        return $masv;
    }

    /**
     * Upgrade session after lead conversion.
     *
     * @param object $lead
     *
     * @return bool
     */
    public function upgradeConvertedLeadSession(object $lead): bool
    {
        return $this->conversionService->upgradeSessionToSv($lead);
    }

    /**
     * Get data for the home page.
     *
     * @return array
     */
    public function getHomeData(): array
    {
        return $this->catalogService->getHomeData();
    }

    /**
     * Get batch listing stats for programs page.
     *
     * @param array $programIds
     *
     * @return array{course_counts: array<int, int>, student_counts: array<int, int>, average_ratings: array<int, float>}
     */
    public function getProgramListingStatsByIds(array $programIds): array
    {
        return $this->catalogService->getProgramListingStatsByIds($programIds);
    }

    /**
     * Get programs for the public listing page.
     *
     * @param string|null $search
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getProgramsListing(?string $search, int $perPage = 12): LengthAwarePaginator
    {
        return $this->catalogService->getProgramsListing($search, $perPage);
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
        return $this->publicPreviewService->getCoursePreviewData($id, $leadId);
    }

    /**
     * Get featured programs with course and student counts.
     *
     * @return Collection
     */
    private function fetchFeaturedProgramsWithCounts(): Collection
    {
        $featuredPrograms = $this->repository->getFeaturedPrograms();
        $programIds = $featuredPrograms->pluck('id')->map(fn ($id) => (int)$id)->all();
        $courseCounts = $this->repository->getCourseCountsByProgramIds($programIds);
        $studentCounts = $this->repository->getDistinctStudentCountsByProgramIds($programIds);

        foreach ($featuredPrograms as $program) {
            $programId = (int)$program->id;
            $program->course_count = $courseCounts[$programId] ?? 0;
            $program->student_count = $studentCounts[$programId] ?? 0;

            $reviews = $this->reviewService->getReviewsByProgramId($programId);
            $program->rating = count($reviews) > 0 ? round(collect($reviews)->avg('rating'), 1) : 0;
        }

        return $featuredPrograms;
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
        return $this->publicPreviewService->getCourseDetailData($id, $leadId);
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
        return $this->publicPreviewService->getPublicHomeworkPreviewData($courseId, $homeworkId);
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
        return $this->publicPreviewService->getPublicExamInformationData($courseId, $examId);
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
        return $this->publicPreviewService->getPublicLegacyExamInformationData($courseId, $examId);
    }

    /**
     * Attach owned-course action data to course listing items.
     *
     * @param Collection $courses
     * @param int|null $leadId
     * @param array|null $ownedCourseContext
     *
     * @return Collection
     */
    public function attachOwnedCourseActions(Collection $courses, ?int $leadId, ?array $ownedCourseContext = null): Collection
    {
        return $this->catalogService->attachOwnedCourseActions($courses, $leadId, $ownedCourseContext);
    }

    /**
     * Get wishlist course IDs for the current center user.
     *
     * @param int|null $leadId
     *
     * @return array
     */
    public function getWishlistCourseIds(?int $leadId): array
    {
        return $this->catalogService->getWishlistCourseIds($leadId);
    }

    /**
     * Toggle wishlist state for a course.
     *
     * @param int $courseId
     * @param int|null $leadId
     *
     * @return array
     */
    public function toggleWishlist(int $courseId, ?int $leadId): array
    {
        return $this->catalogService->toggleWishlist($courseId, $leadId);
    }

    /**
     * Get cart course IDs for the current center user.
     *
     * @param int|null $leadId
     *
     * @return array
     */
    public function getCartCourseIds(?int $leadId): array
    {
        return $this->catalogService->getCartCourseIds($leadId);
    }

    /**
     * Get data for class detail page.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getClassDetailData(int $id): ?array
    {
        return $this->catalogService->getClassDetailData($id);
    }

    /**
     * Check if the request is on an exam site domain.
     *
     * @param Request $request
     *
     * @return bool
     */
    public function isExamDomain(Request $request): bool
    {
        return (bool)config('app.is_exam') || 'exam' === config('app.site_type');
    }

    /**
     * Get data for the public online test page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getOnlineTestData(Request $request): array
    {
        $isStudentViewer = (bool)(session('is_center_sv') && session('masv'));
        $showJftExams = $this->examSiteService->canShowJftExams();
        $siteCode = $this->examSiteService->resolveRequestSiteCode();
        $exams = $this->repository->getPublicOnlineTests($isStudentViewer, now(), $siteCode)
            ->when(!$showJftExams, fn (Collection $items): Collection => $items->reject(
                fn (object $exam): bool => KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === (string)($exam->framework_code ?? '')
            )->values());
        $arenaCategories = $this->repository->getActiveExamRoundCategories($siteCode);

        $randomQuestionCounts = $this->resolveRandomOnlineExamQuestionCounts($exams);

        $exams = $exams
            ->map(function ($exam) use ($randomQuestionCounts) {
                if (array_key_exists((int)$exam->id, $randomQuestionCounts)) {
                    $exam->question_count = $randomQuestionCounts[(int)$exam->id];
                }

                $exam->group_key = $this->resolveOnlineTestGroupKey($exam);
                $exam->group_label = $this->resolveOnlineTestGroupLabel($exam->group_key, $exam);
                $exam->public_url = route('center.hv.public_exam.web_show', ['id' => $exam->id], false);
                $exam->requires_password = !empty($exam->password);
                $exam->is_student_only = ($exam->audience_mode ?? 'student_only') === 'student_only';

                return $exam;
            });

        $arenaRounds = $this->buildJlptArenaRounds($exams, $arenaCategories);

        $testGroups = $exams
            ->reject(fn (object $exam): bool => $this->isJlptArenaEligibleExam($exam))
            ->groupBy('group_key')
            ->map(function (Collection $items, string $groupKey) {
                $first = $items->first();

                return (object)[
                    'key' => $groupKey,
                    'label' => $first->group_label,
                    'exam_count' => $items->count(),
                    'items' => $items->values(),
                ];
            })
            ->values();

        return [
            'arenaRounds' => $arenaRounds,
            'arenaExamLabel' => $showJftExams ? 'JLPT/JFT' : 'JLPT',
            'testGroups' => $testGroups,
            'examCommunity' => [
                'messenger_url' => config('center_brand.exam_materials_url'),
                'facebook_url' => '#centra-edu-community',
                'logo_url' => config('site_assets.public_images_logo_edura', asset('images/centra/logo-centra-edu.webp')),
                'mascot_url' => config('site_assets.edura_exam_sticker_large'),
                'mascot_srcset' => config('site_assets.edura_exam_sticker') . ' 224w, ' . config('site_assets.edura_exam_sticker_large') . ' 440w',
            ],
            'testStats' => [
                'groups' => $testGroups->count(),
                'rounds' => $arenaRounds->count(),
                'exams' => $exams->count(),
                'attempts' => $exams->sum('completed_count'),
            ],
            'isStudentViewer' => $isStudentViewer,
        ];
    }

    /**
     * Get data for the courses listing page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getCoursesData(Request $request): array
    {
        return $this->catalogService->getCoursesData($request);
    }

    /**
     * Get data for free courses listing page.
     *
     * @param string|null $search
     *
     * @return array
     */
    public function getFreeCoursesData(?string $search = null): array
    {
        return $this->catalogService->getFreeCoursesData($search);
    }

    /**
     * Get data for program detail page.
     *
     * @param int $id
     * @param int|null $fromCourseId
     *
     * @return array|null
     */
    public function getProgramDetailData(int $id, ?int $fromCourseId): ?array
    {
        return $this->programSessionService->getProgramDetailData($id, $fromCourseId);
    }

    /**
     * Get program reviews API payload.
     *
     * @param int $id
     *
     * @return array
     */
    public function getProgramReviewsApiData(int $id): array
    {
        return $this->programSessionService->getProgramReviewsApiData($id);
    }

    /**
     * Get ordered course program IDs.
     *
     * @param object $course
     * @param object|null $classes
     *
     * @return Collection
     */
    public function getOrderedCourseProgramIds(object $course, $classes = null)
    {
        return $this->programSessionService->getOrderedCourseProgramIds($course, $classes);
    }

    /**
     * Extract program IDs from course.
     *
     * @param object $course
     *
     * @return Collection
     */
    public function extractProgramIdsFromCourse(object $course)
    {
        return $this->programSessionService->extractProgramIdsFromCourse($course);
    }

    /**
     * Build program session groups.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function buildProgramSessionGroups(int $programId)
    {
        return $this->programSessionService->buildProgramSessionGroups($programId);
    }

    /**
     * Enrich program session item with related data.
     *
     * @param array $item
     * @param Collection $allBaigiang
     * @param Collection $allBaitap
     * @param Collection $allDethi
     * @param Collection $allCenterExams
     * @param Collection $allTailieu
     *
     * @return array
     */
    public function enrichProgramSessionItem(array $item, $allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu): array
    {
        return $this->programSessionService->enrichProgramSessionItem($item, $allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu);
    }

    /**
     * Resolve grouping key for one public online test.
     *
     * @param object $exam
     *
     * @return string
     */
    private function resolveOnlineTestGroupKey(object $exam): string
    {
        $categoryName = mb_strtolower(trim((string)($exam->category_name ?? '')));
        $frameworkCode = mb_strtolower(trim((string)($exam->framework_code ?? '')));
        $title = mb_strtolower(trim((string)($exam->title ?? '')));

        if (str_contains($categoryName, 'toeic') || str_contains($frameworkCode, 'toeic') || str_contains($title, 'toeic')) {
            return 'toeic';
        }

        if (str_contains($categoryName, 'ielts') || str_contains($frameworkCode, 'ielts') || str_contains($title, 'ielts')) {
            return 'ielts';
        }

        return match ((string)($exam->language_code ?? '')) {
            'ja' => 'ja',
            'en' => 'en',
            'ko' => 'ko',
            'zh' => 'zh',
            default => '' !== $categoryName ? 'cat_' . $exam->category_id : 'other',
        };
    }

    /**
     * Resolve display label for one public online test group.
     *
     * @param string $groupKey
     * @param object $exam
     *
     * @return string
     */
    private function resolveOnlineTestGroupLabel(string $groupKey, object $exam): string
    {
        return match ($groupKey) {
            'toeic' => 'TOEIC',
            'ielts' => 'IELTS',
            'ja' => 'Tiếng Nhật',
            'en' => 'Tiếng Anh',
            'ko' => 'Tiếng Hàn',
            'zh' => 'Tiếng Trung',
            'other' => 'Đề thi khác',
            default => $exam->category_name ?: 'Đề thi công khai',
        };
    }

    /**
     * Build JLPT arena rounds from public mock tests.
     *
     * @param Collection $exams
     * @param Collection $arenaCategories
     *
     * @return Collection
     */
    private function buildJlptArenaRounds(Collection $exams, Collection $arenaCategories): Collection
    {
        $rounds = [];
        $sortOrder = 1;

        foreach ($arenaCategories as $category) {
            $rounds['category-' . (int)$category->id] = [
                'key' => 'category-' . (int)$category->id,
                'label' => trim((string)($category->ten ?? '')) ?: 'Đợt thi',
                'sort_order' => $sortOrder++,
                'title' => trim((string)($category->ten ?? '')) ?: 'Đợt thi',
                'summary' => null,
                'levels' => [],
            ];
        }

        foreach ($exams as $exam) {
            if (!$this->isJlptArenaEligibleExam($exam)) {
                continue;
            }

            $levelCode = $this->normalizeJlptArenaLevelCode($exam);

            $roundMeta = $this->extractJlptArenaRoundMeta($exam);
            $roundKey = $roundMeta['key'];

            if (!isset($rounds[$roundKey])) {
                $rounds[$roundKey] = [
                    'key' => $roundKey,
                    'label' => $roundMeta['label'],
                    'sort_order' => $roundMeta['sort_order'],
                    'title' => $roundMeta['title'],
                    'summary' => null,
                    'levels' => [],
                ];

                $sortOrder++;
            }

            $currentExam = $rounds[$roundKey]['levels'][$levelCode] ?? null;

            if (null === $currentExam || $this->shouldReplaceJlptArenaExam($currentExam, $exam)) {
                $rounds[$roundKey]['levels'][$levelCode] = $exam;
            }

            if (null === $rounds[$roundKey]['summary']) {
                $summary = trim((string)($exam->description ?? ''));
                $rounds[$roundKey]['summary'] = '' !== $summary ? $summary : null;
            }
        }

        return collect($rounds)
            ->sortBy('sort_order')
            ->values()
            ->map(function (array $round) {
                $selectedExams = collect(array_values($round['levels']));
                $jftLevel = KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE;
                $hasJftLevel = isset($round['levels'][$jftLevel]);
                $isJftOnly = $hasJftLevel && 1 === count($round['levels']);
                $levelOrder = $isJftOnly ? [] : self::JLPT_ARENA_LEVEL_ORDER;

                if ($hasJftLevel) {
                    $levelOrder[] = $jftLevel;
                }

                $levelItems = collect($levelOrder)->map(function (string $levelCode) use ($round) {
                    $exam = $round['levels'][$levelCode] ?? null;
                    $state = $this->resolveJlptArenaLevelState($exam);

                    return (object)[
                        'code' => $levelCode,
                        'label' => $this->formatJlptArenaLevelLabel($levelCode),
                        'exam_id' => $exam ? (int)$exam->id : null,
                        'exam' => $exam,
                        'url' => $exam->public_url ?? null,
                        'state' => $state['code'],
                        'state_label' => $state['label'],
                        'question_count' => (int)($exam->question_count ?? 0),
                        'duration_minutes' => (int)($exam->duration_minutes ?? 0),
                    ];
                });

                $availableLevelCount = $levelItems->filter(fn (object $level) => null !== $level->exam_id)->count();
                $readyLevel = $levelItems->first(fn (object $level) => 'ready' === $level->state);
                $fallbackLevel = $readyLevel ?: $levelItems->first(fn (object $level) => null !== $level->exam_id);
                $status = $this->resolveJlptArenaRoundStatus($selectedExams);

                return (object)[
                    'key' => $round['key'],
                    'label' => $round['label'],
                    'title' => $round['title'],
                    'summary' => $round['summary'] ?: match (true) {
                        $isJftOnly => null,
                        $hasJftLevel => 'Chọn đề JLPT hoặc JFT-Basic để bắt đầu.',
                        default => 'Mỗi đợt mở tối đa 5 level JLPT từ N5 đến N1. Chọn đúng cấp độ để vào bài thi tương ứng.',
                    },
                    'is_jft_only' => $isJftOnly,
                    'has_jft_level' => $hasJftLevel,
                    'available_levels' => $availableLevelCount,
                    'missing_levels' => count($levelOrder) - $availableLevelCount,
                    'levels' => $levelItems,
                    'status' => $status['code'],
                    'status_label' => $status['label'],
                    'window_text' => $this->formatJlptArenaRoundWindow($selectedExams),
                    'attempt_count' => (int)$selectedExams->sum('completed_count'),
                    'featured_level_code' => $fallbackLevel?->code,
                    'featured_level_url' => $fallbackLevel?->url,
                ];
            });
    }

    /**
     * Check whether a published exam belongs in the JLPT mock-test arena.
     *
     * @param object $exam
     *
     * @return bool
     */
    private function isJlptArenaEligibleExam(object $exam): bool
    {
        $languageCode = Str::lower(trim((string)($exam->language_code ?? '')));
        $frameworkCode = (string)($exam->framework_code ?? '');
        $isJapaneseFramework = in_array($frameworkCode, ['jlpt_like', KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE], true);
        $jlptText = trim((string)($exam->category_name ?? '') . ' ' . (string)($exam->title ?? ''));
        $isJapaneseExam = 'ja' === $languageCode
            || ('' === $languageCode && ($isJapaneseFramework
                || 1 === preg_match('/\bJLPT\b/iu', $jlptText)));

        return KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG === trim((string)($exam->category_parent_slug ?? ''))
            && CenterLeadConstants::EXAM_KIND_MOCK_TEST === (string)($exam->exam_kind ?? '')
            && $isJapaneseExam
            && (int)($exam->question_count ?? 0) > 0
            && null !== $this->normalizeJlptArenaLevelCode($exam);
    }

    /**
     * Prefer a currently open JLPT exam, then the most recently edited candidate.
     *
     * @param object $currentExam
     * @param object $candidate
     *
     * @return bool
     */
    private function shouldReplaceJlptArenaExam(object $currentExam, object $candidate): bool
    {
        $priority = ['ready' => 3, 'upcoming' => 2, 'closed' => 1, 'missing' => 0];
        $currentPriority = $priority[$this->resolveJlptArenaLevelState($currentExam)['code']] ?? 0;
        $candidatePriority = $priority[$this->resolveJlptArenaLevelState($candidate)['code']] ?? 0;

        if ($currentPriority !== $candidatePriority) {
            return $candidatePriority > $currentPriority;
        }

        $currentUpdatedAt = (string)($currentExam->updated_at ?? '');
        $candidateUpdatedAt = (string)($candidate->updated_at ?? '');

        return $candidateUpdatedAt !== $currentUpdatedAt
            ? $candidateUpdatedAt > $currentUpdatedAt
            : (int)$candidate->id > (int)$currentExam->id;
    }

    /**
     * Normalize JLPT level code from one exam.
     *
     * @param object $exam
     *
     * @return string|null
     */
    private function normalizeJlptArenaLevelCode(object $exam): ?string
    {
        if (KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === ($exam->framework_code ?? null)) {
            return KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE;
        }

        $levelCode = Str::lower(trim((string)($exam->level_code ?? '')));

        if (in_array($levelCode, [...self::JLPT_ARENA_LEVEL_ORDER, KiemTraCuoiHocPhanConstants::JFT_LEVEL_CODE], true)) {
            return $levelCode;
        }

        $examText = Str::lower(trim(implode(' ', array_filter([
            (string)($exam->title ?? ''),
            (string)($exam->description ?? ''),
            (string)($exam->category_name ?? ''),
        ]))));

        if (preg_match('/\b(n[1-5])\b/u', $examText, $matches)) {
            return Str::lower((string)$matches[1]);
        }

        $frameworkCode = Str::lower(trim((string)($exam->framework_code ?? '')));
        $languageCode = Str::lower(trim((string)($exam->language_code ?? '')));

        if ('jlpt_like' !== $frameworkCode && 'ja' !== $languageCode) {
            return null;
        }

        return null;
    }

    /**
     * Extract arena round meta from exam text.
     *
     * @param object $exam
     *
     * @return array
     */
    private function extractJlptArenaRoundMeta(object $exam): array
    {
        $categoryName = trim((string)($exam->category_name ?? ''));
        $categoryParentSlug = trim((string)($exam->category_parent_slug ?? ''));

        if ('' !== $categoryName && KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG === $categoryParentSlug) {
            $categoryLabel = preg_replace('/\s+/', ' ', $categoryName) ?: 'Đợt thi';

            return [
                'key' => !empty($exam->category_id) ? 'category-' . (int)$exam->category_id : 'round-category',
                'label' => $categoryLabel,
                'title' => $categoryLabel,
                'sort_order' => (int)($exam->category_sort_order ?? 0),
            ];
        }

        $text = trim(implode(' ', array_filter([
            (string)($exam->title ?? ''),
            (string)($exam->description ?? ''),
            (string)($exam->category_name ?? ''),
        ])));

        $roundNumber = 1;

        if (preg_match('/(?:đợt|dot|round|mùa|mua|season)\s*([0-9]+)/iu', $text, $matches)) {
            $roundNumber = max(1, (int)$matches[1]);
        }

        return [
            'key' => 'round-' . $roundNumber,
            'label' => 'Đợt ' . $roundNumber,
            'title' => 'Đợt ' . $roundNumber,
            'sort_order' => $roundNumber,
        ];
    }

    /**
     * Resolve state for one JLPT arena level.
     *
     * @param object|null $exam
     *
     * @return array
     */
    private function resolveJlptArenaLevelState(?object $exam): array
    {
        if (!$exam) {
            return ['code' => 'missing', 'label' => 'Chưa mở'];
        }

        $now = now();

        if (!empty($exam->start_time) && $now->lt(Carbon::parse((string)$exam->start_time))) {
            return ['code' => 'upcoming', 'label' => 'Sắp mở'];
        }

        if (!empty($exam->end_time) && $now->gt(Carbon::parse((string)$exam->end_time))) {
            return ['code' => 'closed', 'label' => 'Đã đóng'];
        }

        return ['code' => 'ready', 'label' => 'Vào thi'];
    }

    /**
     * Resolve one arena round status from linked exams.
     *
     * @param Collection $exams
     *
     * @return array
     */
    private function resolveJlptArenaRoundStatus(Collection $exams): array
    {
        if ($exams->isEmpty()) {
            return ['code' => 'planned', 'label' => 'Chờ cấu hình'];
        }

        $states = $exams->map(fn ($exam) => $this->resolveJlptArenaLevelState($exam)['code']);

        if ($states->contains('ready')) {
            return ['code' => 'active', 'label' => 'Đang mở'];
        }

        if ($states->every(fn ($state) => 'upcoming' === $state)) {
            return ['code' => 'upcoming', 'label' => 'Sắp diễn ra'];
        }

        if ($states->every(fn ($state) => 'closed' === $state)) {
            return ['code' => 'closed', 'label' => 'Đã kết thúc'];
        }

        return ['code' => 'partial', 'label' => 'Mở một phần'];
    }

    /**
     * Format level label for arena view.
     *
     * @param string $levelCode
     *
     * @return string
     */
    private function formatJlptArenaLevelLabel(string $levelCode): string
    {
        return Str::upper($levelCode);
    }

    /**
     * Format time window for one arena round.
     *
     * @param Collection $exams
     *
     * @return string
     */
    private function formatJlptArenaRoundWindow(Collection $exams): string
    {
        if ($exams->isEmpty()) {
            return 'Chưa có đề đang công bố';
        }

        $startTimes = $exams
            ->pluck('start_time')
            ->filter()
            ->map(fn ($value) => Carbon::parse((string)$value));
        $endTimes = $exams
            ->pluck('end_time')
            ->filter()
            ->map(fn ($value) => Carbon::parse((string)$value));

        if ($startTimes->isEmpty() && $endTimes->isEmpty()) {
            return 'Mở tự do';
        }

        if ($startTimes->isNotEmpty() && $endTimes->isNotEmpty()) {
            return $startTimes->min()->format('d/m/Y') . ' - ' . $endTimes->max()->format('d/m/Y');
        }

        if ($startTimes->isNotEmpty()) {
            return 'Mở từ ' . $startTimes->min()->format('d/m/Y');
        }

        return 'Đến ' . $endTimes->max()->format('d/m/Y');
    }

    /**
     * Resolve playback URL for a lecture.
     *
     * @param object $lecture
     *
     * @return string
     */
    public function resolveLecturePlaybackUrl(object $lecture): string
    {
        if (in_array(($lecture->storage_type ?? 'public'), ['r2_protected', 'r2'])) {
            $r2Key = $lecture->r2_key ?? $lecture->file_path ?? '';

            if (empty($r2Key)) {
                return '';
            }

            try {
                /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
                $disk = Storage::disk('r2');

                return $disk->temporaryUrl($r2Key, now()->addMinutes(30));
            } catch (Throwable $e) {
                return '';
            }
        }

        return $this->resolveStorageUrl($lecture->url ?? $lecture->file_path ?? '');
    }

    /**
     * Resolve playback URL for a document.
     *
     * @param object $document
     *
     * @return string
     */
    public function resolveDocumentPlaybackUrl(object $document): string
    {
        if (!empty($document->file_path)) {
            return $this->resolveStorageUrl($document->file_path);
        }

        if (!empty($document->file_name)) {
            return $this->resolveStorageUrl('center_tailieu/' . ltrim($document->file_name, '/'));
        }

        return '';
    }

    /**
     * Resolve owned-course CTA state and learning workspace URL.
     *
     * @param int $courseId
     * @param int|null $leadId
     * @param array|null $ownedCourseContext
     *
     * @return array
     */
    public function resolveOwnedCourseAction(int $courseId, ?int $leadId, ?array $ownedCourseContext = null): array
    {
        return $this->catalogService->resolveOwnedCourseAction($courseId, $leadId, $ownedCourseContext);
    }

    /**
     * Resolve general storage URL.
     *
     * @param string|null $filePath
     *
     * @return string
     */
    public function resolveStorageUrl(?string $filePath): string
    {
        if (empty($filePath)) {
            return '';
        }

        if (str_starts_with($filePath, 'http://') || str_starts_with($filePath, 'https://')) {
            return $filePath;
        }

        $filePath = ltrim($filePath, '/');

        if (str_starts_with($filePath, 'storage/')) {
            return asset($filePath);
        }

        return asset('storage/' . $filePath);
    }

    /**
     * Check whether a center student exists by phone.
     *
     * @param string $phone
     *
     * @return bool
     */
    public function centerStudentExistsByPhone(string $phone): bool
    {
        return DB::table('table_sinhvien as s')
            ->leftJoin('table_sinhvien_chitiet as sc', 'sc.masv', '=', 's.masv')
            ->where(function ($query) {
                $query->where('s.is_center', 1)
                    ->orWhereExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan as csv')
                            ->whereRaw('csv.masv = s.masv');
                    });
            })
            ->where(function ($query) use ($phone) {
                $query->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(s.dienthoai, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$phone])
                    ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(sc.dienthoai, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$phone]);
            })
            ->exists();
    }

    /**
     * Check whether a center student exists by email.
     *
     * @param string $email
     *
     * @return bool
     */
    public function centerStudentExistsByEmail(string $email): bool
    {
        return DB::table('table_sinhvien as s')
            ->where(function ($query) {
                $query->where('s.is_center', 1)
                    ->orWhereExists(function ($subQuery) {
                        $subQuery->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan as csv')
                            ->whereRaw('csv.masv = s.masv');
                    });
            })
            ->whereRaw('LOWER(s.email) = ?', [$email])
            ->exists();
    }

    /**
     * Normalize phone.
     *
     * @param string|null $phone
     *
     * @return string|null
     */
    public function normalizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $normalized = preg_replace('/\D+/', '', $phone);

        return '' !== $normalized ? $normalized : null;
    }

    /**
     * Resolve public exam question counts for random-per-student exams.
     *
     * @param Collection $exams
     *
     * @return array<int, int>
     */
    /**
     * Resolve random online exam question counts.
     *
     * @param Collection $exams
     *
     * @return array
     */
    private function resolveRandomOnlineExamQuestionCounts(Collection $exams): array
    {
        $randomExamIds = $exams
            ->filter(fn ($exam) => ($exam->question_generation_mode ?? 'fixed') === 'random_per_student')
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->all();

        if (empty($randomExamIds)) {
            return [];
        }

        $sectionsList = $this->fetchBatchExamSections($randomExamIds);
        $questionsList = $this->fetchBatchExamQuestions($randomExamIds);

        $counts = [];

        foreach ($randomExamIds as $examId) {
            $counts[$examId] = $this->calculateExamQuestionCount(
                $examId,
                $sectionsList->get($examId, collect()),
                $questionsList->get($examId, collect())
            );
        }

        return $counts;
    }

    /**
     * Fetch exam sections for multiple exams.
     *
     * @param array $examIds
     *
     * @return Collection
     */
    private function fetchBatchExamSections(array $examIds): Collection
    {
        return DB::table('table_center_exam_section')
            ->whereIn('exam_id', $examIds)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('exam_id');
    }

    /**
     * Fetch exam questions for multiple exams.
     *
     * @param array $examIds
     *
     * @return Collection
     */
    private function fetchBatchExamQuestions(array $examIds): Collection
    {
        return DB::table('table_center_exam_question')
            ->whereIn('exam_id', $examIds)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->select('id', 'exam_id', 'type', 'section_code', 'sort_order', 'parent_id')
            ->get()
            ->groupBy('exam_id');
    }

    /**
     * Calculate question count for a single exam.
     *
     * @param int $examId
     * @param Collection $examSections
     * @param Collection $examQuestions
     *
     * @return int
     */
    private function calculateExamQuestionCount(int $examId, Collection $examSections, Collection $examQuestions): int
    {
        $sections = $this->mapAuditSections($examSections);
        $countableQuestions = $this->filterAuditCountableQuestions($examQuestions);

        if (!empty($sections)) {
            return $this->calculateCountForSections($sections, $countableQuestions);
        }

        return $this->calculateCountsWithoutSections($countableQuestions);
    }

    /**
     * Calculate counts when there are no sections defined.
     *
     * @param Collection $countableQuestions
     *
     * @return int
     */
    private function calculateCountsWithoutSections(Collection $countableQuestions): int
    {
        $currentObjective = 0;
        $currentManual = 0;

        foreach ($countableQuestions as $question) {
            if ('manual' === $this->questionBucketForType((string)($question->type ?? ''))) {
                $currentManual++;
            } else {
                $currentObjective++;
            }
        }

        return max(0, $currentObjective + $currentManual);
    }

    /**
     * Map raw exam sections to audit structure.
     *
     * @param Collection $examSections
     *
     * @return array
     */
    private function mapAuditSections(Collection $examSections): array
    {
        return $examSections
            ->map(fn ($section) => $this->parseAuditSection($section))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Parse a single raw section into audit format.
     *
     * @param mixed $section
     *
     * @return array|null
     */
    private function parseAuditSection($section): ?array
    {
        $sectionCode = trim((string)data_get($section, 'section_code'));

        if ('' === $sectionCode) {
            return null;
        }

        $questionTypes = data_get($section, 'question_types');

        if (!is_array($questionTypes)) {
            $questionTypes = json_decode((string)data_get($section, 'question_types_json', '[]'), true) ?: [];
        }

        return [
            'section_code' => $sectionCode,
            'section_name' => trim((string)data_get($section, 'section_name', $sectionCode)),
            'question_bucket' => in_array(data_get($section, 'question_bucket', 'objective'), ['objective', 'manual'], true)
                ? (string)data_get($section, 'question_bucket', 'objective')
                : 'objective',
            'question_count' => max(0, (int)data_get($section, 'question_count', 0)),
            'selection_rules' => is_array(data_get($section, 'selection_rules')) ? data_get($section, 'selection_rules') : null,
            'selection_rules_json' => data_get($section, 'selection_rules_json'),
            'question_types' => collect($questionTypes)
                ->map(fn ($type) => strtoupper(trim((string)$type)))
                ->filter()
                ->values()
                ->all(),
            'current_count' => 0,
        ];
    }

    /**
     * Filter countable questions by removing nested parent structures and display-only questions.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    private function filterAuditCountableQuestions(Collection $questions): Collection
    {
        $nestedStructuralParentIds = $this->getNestedStructuralParentIds($questions);
        $nestedStructuralParentIdsFlip = array_flip($nestedStructuralParentIds);

        return $questions
            ->filter(function ($q) use ($nestedStructuralParentIdsFlip) {
                if (in_array(strtolower(trim((string)($q->type ?? ''))), KiemTraCuoiHocPhanConstants::DISPLAY_ONLY_TYPES, true)) {
                    return false;
                }

                return !isset($nestedStructuralParentIdsFlip[(int)$q->id]);
            })
            ->values();
    }

    /**
     * Identify IDs of questions that serve as nested parent structures.
     *
     * @param Collection $questions
     *
     * @return array
     */
    private function getNestedStructuralParentIds(Collection $questions): array
    {
        $childCounts = $questions
            ->filter(fn ($q) => !empty($q->parent_id))
            ->countBy(fn ($q) => (int)$q->parent_id);

        return $questions
            ->filter(function ($q) use ($childCounts) {
                return in_array(strtoupper(trim((string)($q->type ?? ''))), ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)
                    && (int)($childCounts[(int)$q->id] ?? 0) > 0;
            })
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->values()
            ->all();
    }

    /**
     * Calculate random exam question count for exam with sections.
     *
     * @param array $sections
     * @param Collection $countableQuestions
     *
     * @return int
     */
    private function calculateCountForSections(array $sections, Collection $countableQuestions): int
    {
        $sectionIndexByCode = [];

        foreach ($sections as $index => $section) {
            $sectionIndexByCode[$section['section_code']] = $index;
        }

        $sections = $this->allocateQuestions($sections, $countableQuestions, $sectionIndexByCode);
        $sections = $this->applySectionCapacityLimits($sections);

        return $this->sumSectionQuestionCounts($sections);
    }

    /**
     * Allocate questions to sections based on section code or fallback logic.
     *
     * @param array $sections
     * @param Collection $countableQuestions
     * @param array $sectionIndexByCode
     *
     * @return array
     */
    private function allocateQuestions(array $sections, Collection $countableQuestions, array $sectionIndexByCode): array
    {
        foreach ($countableQuestions as $question) {
            $sectionCode = trim((string)($question->section_code ?? ''));

            if ('' === $sectionCode || !array_key_exists($sectionCode, $sectionIndexByCode)) {
                continue;
            }

            $sectionIndex = $sectionIndexByCode[$sectionCode];

            if (($sections[$sectionIndex]['question_bucket'] ?? 'objective') === 'objective') {
                continue;
            }

            $sections[$sectionIndex]['current_count']++;
        }

        foreach ($countableQuestions as $question) {
            $sectionCode = trim((string)($question->section_code ?? ''));

            if ('' !== $sectionCode && array_key_exists($sectionCode, $sectionIndexByCode)) {
                continue;
            }

            if ('manual' !== $this->questionBucketForType((string)($question->type ?? ''))) {
                continue;
            }

            $fallbackIndex = $this->findQuestionStructureAuditSectionIndex($sections, (string)($question->type ?? ''));

            if (null === $fallbackIndex) {
                continue;
            }

            if (($sections[$fallbackIndex]['question_bucket'] ?? 'objective') === 'objective') {
                continue;
            }

            $sections[$fallbackIndex]['current_count']++;
        }

        return $sections;
    }

    /**
     * Apply configured random capacity limits to sections.
     *
     * @param array $sections
     *
     * @return array
     */
    private function applySectionCapacityLimits(array $sections): array
    {
        foreach ($sections as $index => $section) {
            $configuredRandomCount = $this->countRandomConfiguredQuestionsForSection($section);

            if ($configuredRandomCount <= 0) {
                continue;
            }

            $sections[$index]['current_count'] = $configuredRandomCount;
        }

        return $sections;
    }

    /**
     * Sum the total question counts across all sections.
     *
     * @param array $sections
     *
     * @return int
     */
    private function sumSectionQuestionCounts(array $sections): int
    {
        $currentManual = 0;
        $currentObjective = 0;

        foreach ($sections as $section) {
            if (($section['question_bucket'] ?? 'objective') === 'manual') {
                $currentManual += max(0, (int)($section['current_count'] ?? 0));
            } else {
                $currentObjective += max(0, (int)($section['current_count'] ?? 0));
            }
        }

        return $currentObjective + $currentManual;
    }

    /**
     * Normalize question type key.
     *
     * @param string $questionType
     *
     * @return string
     */
    private function normalizeQuestionTypeKey(string $questionType): string
    {
        $type = strtoupper(trim($questionType));

        return KiemTraCuoiHocPhanConstants::QUESTION_TYPE_MAPPINGS[$type] ?? $type;
    }

    /**
     * Determine question bucket for a type.
     *
     * @param string $questionType
     *
     * @return string
     */
    private function questionBucketForType(string $questionType): string
    {
        if (in_array(strtolower(trim($questionType)), KiemTraCuoiHocPhanConstants::DISPLAY_ONLY_TYPES, true)) {
            return 'display';
        }

        return in_array($this->normalizeQuestionTypeKey($questionType), KiemTraCuoiHocPhanConstants::MANUAL_QUESTION_TYPES, true)
            ? 'manual'
            : 'objective';
    }

    /**
     * Get aliases for a question type.
     *
     * @param string $questionType
     *
     * @return array
     */
    private function questionTypeAliases(string $questionType): array
    {
        $type = $this->normalizeQuestionTypeKey($questionType);

        return KiemTraCuoiHocPhanConstants::QUESTION_TYPE_ALIASES[$type] ?? [$type];
    }

    /**
     * Check if section accepts a question type.
     *
     * @param array $section
     * @param string $questionType
     *
     * @return bool
     */
    private function sectionAcceptsQuestionType(array $section, string $questionType): bool
    {
        if ($this->questionBucketForType($questionType) !== ($section['question_bucket'] ?? 'objective')) {
            return false;
        }

        $allowedTypes = $section['question_types'] ?? [];

        if (empty($allowedTypes)) {
            return true;
        }

        $aliases = $this->questionTypeAliases($questionType);

        foreach ($allowedTypes as $allowedType) {
            if (in_array(strtoupper((string)$allowedType), $aliases, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if section has capacity.
     *
     * @param array $section
     *
     * @return bool
     */
    private function sectionHasCapacity(array $section): bool
    {
        $targetCount = (int)($section['question_count'] ?? 0);

        if ($targetCount <= 0) {
            return true;
        }

        return (int)($section['current_count'] ?? 0) < $targetCount;
    }

    /**
     * Find fallback section index for a question type.
     *
     * @param array $sections
     * @param string $questionType
     *
     * @return int|null
     */
    private function findQuestionStructureAuditSectionIndex(array $sections, string $questionType): ?int
    {
        foreach ([true, false] as $enforceType) {
            foreach ([true, false] as $requireCapacity) {
                foreach ($sections as $index => $section) {
                    if ($this->questionBucketForType($questionType) !== ($section['question_bucket'] ?? 'objective')) {
                        continue;
                    }

                    if ($requireCapacity && !$this->sectionHasCapacity($section)) {
                        continue;
                    }

                    if ($enforceType && !$this->sectionAcceptsQuestionType($section, $questionType)) {
                        continue;
                    }

                    return $index;
                }
            }
        }

        return null;
    }

    /**
     * Count configured random questions for a section.
     *
     * @param array $section
     *
     * @return int
     */
    private function countRandomConfiguredQuestionsForSection(array $section): int
    {
        $selectionRules = $section['selection_rules'] ?? null;

        if (!is_array($selectionRules)) {
            $selectionRules = json_decode((string)($section['selection_rules_json'] ?? '{}'), true) ?: [];
        }

        $sources = collect($selectionRules['sources'] ?? [])
            ->filter(fn ($source) => is_array($source))
            ->values();

        if ($sources->isEmpty()) {
            return 0;
        }

        return (int)$sources->sum(function (array $source) {
            return max(0, (int)($source['requested_total'] ?? ($source['count'] ?? 0)));
        });
    }
}
