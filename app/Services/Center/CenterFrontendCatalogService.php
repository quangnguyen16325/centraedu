<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\HomepageConfigConstants;
use App\Repository\Center\CenterFrontendRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CenterFrontendCatalogService
{
    public function __construct(
        private readonly CourseClassAssignmentService $classAssignmentService,
        private readonly HomepageConfigService $homepageConfigService,
        private readonly CenterFrontendRepository $repository
    ) {
    }

    /**
     * Get data for the home page.
     *
     * @return array
     */
    public function getHomeData(): array
    {
        $stats = $this->repository->getHomeStats();
        $homepage = $this->homepageConfigService->getPublicConfig();

        if ([] !== $homepage['courses']['ids']) {
            $activeCourses = $this->attachCourseStudentCounts(
                $this->homepageConfigService->getConfiguredCourses($homepage['courses']['ids'])
            );
        } else {
            $activeCourses = $this->fetchActiveCoursesWithCounts($homepage['courses']['limit']);
        }

        if ([] !== $homepage['free_courses']['ids']) {
            $freeCourses = $this->attachCourseStudentCounts(
                $this->homepageConfigService->getConfiguredFreeCourses($homepage['free_courses']['ids'])
            );
        } else {
            $freeCourses = $this->attachCourseStudentCounts(
                $this->repository->getFreeCourses($homepage['free_courses']['limit'])
            );
        }
        $themeColors = $this->buildThemeColors();
        $statItems = $this->buildHomeStatItems($stats);
        $featureItems = $this->buildHomeFeatureItems();
        $homepage['banner']['badge_text'] = str_replace(
            '{classes}',
            (string)($stats['classes'] ?? 0),
            $homepage['banner']['badge_text']
        );
        $whyUsTitle = str_replace(
            '{center}',
            setting('center.name', 'Edura'),
            HomepageConfigConstants::WHY_US_TITLE
        );
        $activeCourses = $this->formatHomeCourseCards($activeCourses);
        $freeCourses = $this->formatHomeCourseCards($freeCourses);

        return [
            'stats' => $stats,
            'activeCourses' => $activeCourses,
            'freeCourses' => $freeCourses,
            'homepage' => $homepage,
            'themeColors' => $themeColors,
            'statItems' => $statItems,
            'featureItems' => $featureItems,
            'freeCoursesTitle' => $homepage['free_courses']['title'],
            'freeCoursesSubtitle' => $homepage['free_courses']['subtitle'],
            'freeBadgeLabel' => HomepageConfigConstants::FREE_BADGE_LABEL,
            'freePriceLabel' => HomepageConfigConstants::FREE_PRICE_LABEL,
            'freeCardPriceLabel' => HomepageConfigConstants::FREE_CARD_PRICE_LABEL,
            'registerNowLabel' => HomepageConfigConstants::REGISTER_NOW_LABEL,
            'dateTbdLabel' => HomepageConfigConstants::DATE_TBD_LABEL,
            'whyUsTitle' => $whyUsTitle,
            'whyUsSubtitle' => HomepageConfigConstants::WHY_US_SUBTITLE,
            'isLeadLoggedIn' => (bool)session('center_lead_id'),
        ];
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
        return [
            'course_counts' => $this->repository->getCourseCountsByProgramIds($programIds),
            'student_counts' => $this->repository->getDistinctStudentCountsByProgramIds($programIds),
            'average_ratings' => $this->repository->getAverageRatingsByProgramIds($programIds),
        ];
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
        return $this->repository->getProgramsListing($search, $perPage);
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
        if ($courses->isEmpty()) {
            return $courses;
        }

        if (null === $ownedCourseContext) {
            $courseIds = $courses->pluck('id')->map(fn ($courseId) => (int)$courseId)->all();
            $ownedCourseContext = $this->buildOwnedCourseActionContext($courseIds, $leadId);
        }

        return $courses->map(function ($course) use ($leadId, $ownedCourseContext) {
            $course->owned_action = $this->resolveOwnedCourseAction(
                (int)$course->id,
                $leadId,
                $ownedCourseContext
            );

            return $course;
        });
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
        [$leadId, $masv] = $this->resolveWishlistIdentity($leadId);

        if (!$leadId && !$masv) {
            return [];
        }

        return DB::table('table_center_wishlist')
            ->where(function ($query) use ($leadId, $masv) {
                if ($leadId) {
                    $query->where('lead_id', $leadId);
                }

                if ($masv) {
                    $leadId
                        ? $query->orWhere('masv', $masv)
                        : $query->where('masv', $masv);
                }
            })
            ->pluck('khoa_hoc_id')
            ->unique()
            ->values()
            ->toArray();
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
        [$leadId, $masv] = $this->resolveWishlistIdentity($leadId);

        if (!$leadId && !$masv) {
            return ['ok' => false, 'msg' => 'Chưa đăng nhập'];
        }

        if (!$courseId) {
            return ['ok' => false, 'msg' => 'Thiếu ID'];
        }

        $query = DB::table('table_center_wishlist')
            ->where('khoa_hoc_id', $courseId)
            ->where(function ($query) use ($leadId, $masv) {
                if ($leadId) {
                    $query->where('lead_id', $leadId);
                }

                if ($masv) {
                    $leadId
                        ? $query->orWhere('masv', $masv)
                        : $query->where('masv', $masv);
                }
            });

        if ($query->exists()) {
            $query->delete();

            return ['ok' => true, 'action' => 'removed'];
        }

        DB::table('table_center_wishlist')->insert([
            'lead_id' => $leadId,
            'masv' => $masv,
            'khoa_hoc_id' => $courseId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['ok' => true, 'action' => 'added'];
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
        if ($leadId) {
            try {
                if (Schema::hasTable('table_center_cart')) {
                    return DB::table('table_center_cart')
                        ->where('lead_id', $leadId)
                        ->pluck('khoa_hoc_id')
                        ->map(fn ($courseId) => (int)$courseId)
                        ->toArray();
                }
            } catch (Throwable) {
                // Fallback to session
            }
        }

        return collect(session('center_cart', []))
            ->map(fn ($courseId) => (int)$courseId)
            ->toArray();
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
        $lhp = $this->repository->getPublicClassDetail($id);

        if (!$lhp) {
            return null;
        }

        if (!$this->canViewClass($lhp)) {
            abort(403);
        }

        $sessions = $this->repository->getPublicClassSessions($id);
        $students = $this->repository->getPublicClassStudents($id);
        $quizzes = $this->repository->getPublicClassQuizzes($id);
        $attendance = $this->repository->getPublicClassAttendanceCounts($id);
        $attendRate = $attendance['total'] > 0
            ? round(($attendance['present'] / $attendance['total']) * 100)
            : 0;

        return compact('lhp', 'sessions', 'students', 'quizzes', 'attendRate');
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
        $search = $request->input('search');
        $status = $request->input('status');
        $programId = $request->input('program_id');
        $courseId = $request->input('course_id');
        $sortBy = $request->input('sort_by', 'newest');

        $coursesQuery = $this->buildCoursesQuery($request);
        $courses = $coursesQuery->get();

        $courseIds = $courses->pluck('id')->all();

        if (!empty($courseIds)) {
            $classes = $this->fetchBatchCourseClasses($courseIds);
            $reviews = $this->fetchBatchCourseReviews($courseIds);
            $this->attachClassesAndReviewsToCourses($courses, $classes, $reviews);
        }

        $leadId = session('center_lead_id');
        $ownedCourseContext = !empty($courseIds)
            ? $this->buildOwnedCourseActionContext($courseIds, $leadId)
            : null;
        $courses = $this->attachOwnedCourseActions($courses, $leadId, $ownedCourseContext);
        $matchedPrograms = $this->fetchMatchedPrograms($search);

        $programs = DB::table('table_center_program')->whereNull('deleted_at')->orderBy('ten')->get();
        $courseOptions = DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get(['id', 'ten']);

        $wishlistIds = $this->getWishlistCourseIds(session('center_lead_id'));
        $cartIds = $this->getCartCourseIds(session('center_lead_id'));

        return compact(
            'courses',
            'programs',
            'courseOptions',
            'search',
            'status',
            'programId',
            'courseId',
            'matchedPrograms',
            'sortBy',
            'wishlistIds',
            'cartIds'
        );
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
        $query = DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereNull('kh.deleted_at')
            ->where(function ($q) {
                $q->where('kh.hoc_phi', 0)->orWhere('kh.access_type', 'free');
            })
            ->select('kh.*', 'ct.ten as program_name');

        if ($search) {
            $query->where('kh.ten', 'LIKE', "%{$search}%");
        }

        $courses = $query->orderByDesc('kh.created_at')->get();
        $courseIds = $courses->pluck('id')->all();

        if (!empty($courseIds)) {
            $classes = $this->fetchBatchCourseClasses($courseIds);
            $reviews = $this->fetchBatchCourseReviews($courseIds);
            $this->attachClassesAndReviewsToCourses($courses, $classes, $reviews);
        }

        $leadId = session('center_lead_id');
        $ownedCourseContext = !empty($courseIds)
            ? $this->buildOwnedCourseActionContext($courseIds, $leadId)
            : null;
        $courses = $this->attachOwnedCourseActions($courses, $leadId, $ownedCourseContext);

        $programs = DB::table('table_center_program')->whereNull('deleted_at')->orderBy('ten')->get();
        $courseOptions = DB::table('table_center_khoa_hoc')->whereNull('deleted_at')->orderBy('ten')->get(['id', 'ten']);
        $matchedPrograms = collect();
        $wishlistIds = $this->getWishlistCourseIds($leadId);
        $cartIds = $this->getCartCourseIds($leadId);

        return [
            'courses' => $courses,
            'programs' => $programs,
            'courseOptions' => $courseOptions,
            'matchedPrograms' => $matchedPrograms,
            'search' => $search,
            'status' => null,
            'programId' => null,
            'courseId' => null,
            'pageTitle' => 'Khóa học miễn phí',
            'isFree' => true,
            'wishlistIds' => $wishlistIds,
            'cartIds' => $cartIds,
        ];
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
        $hasPreloadedContext = null !== $ownedCourseContext;

        if (null === $ownedCourseContext) {
            $ownedCourseContext = $this->buildOwnedCourseActionContext([$courseId], $leadId);
        }

        $masv = $ownedCourseContext['masv'] ?? null;
        $hasCourseAccess = $leadId
            && in_array($courseId, $ownedCourseContext['accessible_course_ids'] ?? [], true);

        if (!$hasPreloadedContext && $hasCourseAccess && $masv && $leadId) {
            $this->classAssignmentService->assignOrRequest($masv, (int)$leadId, $courseId);
        }

        $enrolledClassId = $ownedCourseContext['enrolled_class_ids'][$courseId] ?? null;
        $hasPendingAssignment = in_array($courseId, $ownedCourseContext['pending_course_ids'] ?? [], true);
        $hasOwned = $hasCourseAccess || !empty($enrolledClassId) || $hasPendingAssignment;

        if (!$hasOwned) {
            return [
                'has_owned' => false,
                'workspace_url' => null,
                'class_id' => null,
                'status' => 'none',
                'message' => null,
            ];
        }

        if (!$enrolledClassId && $hasPendingAssignment) {
            return [
                'has_owned' => true,
                'workspace_url' => null,
                'class_id' => null,
                'status' => 'pending_assignment',
                'message' => 'Bạn đang chờ admin xếp lịch/lớp.',
            ];
        }

        $classId = $enrolledClassId ?: ($ownedCourseContext['first_class_ids'][$courseId] ?? null);
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        return [
            'has_owned' => true,
            'workspace_url' => $hvBase . '/khoa-hoc/' . $courseId,
            'class_id' => $classId,
            'status' => 'ready',
            'message' => null,
        ];
    }

    /**
     * Get active courses with class and student counts.
     *
     * @param int $limit
     *
     * @return Collection
     */
    private function fetchActiveCoursesWithCounts(int $limit = 8): Collection
    {
        return $this->attachCourseStudentCounts($this->repository->getActiveCourses($limit));
    }

    /**
     * Attach class and student counts to course cards.
     *
     * @param Collection $courses
     *
     * @return Collection
     */
    private function attachCourseStudentCounts(Collection $courses): Collection
    {
        $courseIds = $courses->pluck('id')->map(fn ($id) => (int)$id)->all();
        $classCounts = $this->repository->getClassCountsByCourseIds($courseIds);
        $studentCounts = $this->repository->getStudentCountsByCourseIds($courseIds);

        foreach ($courses as $course) {
            $courseId = (int)$course->id;
            $course->class_count = $classCounts[$courseId] ?? 0;
            $course->student_count = $studentCounts[$courseId] ?? 0;
        }

        return $courses;
    }

    /**
     * Format course card display fields for the homepage.
     *
     * @param Collection $courses
     *
     * @return Collection
     */
    private function formatHomeCourseCards(Collection $courses): Collection
    {
        foreach ($courses as $course) {
            $course->start_date_label = !empty($course->ngay_bat_dau)
                ? Carbon::parse($course->ngay_bat_dau)->format('d/m/Y')
                : HomepageConfigConstants::DATE_TBD_LABEL;
            $course->price_label = (($course->hoc_phi ?? 0) > 0)
                ? number_format((float)$course->hoc_phi) . '₫'
                : HomepageConfigConstants::FREE_CARD_PRICE_LABEL;
            $course->is_free = (($course->hoc_phi ?? 0) == 0)
                || (($course->access_type ?? '') === 'free');
        }

        return $courses;
    }

    /**
     * Build theme colors for the public homepage.
     *
     * @return array
     */
    private function buildThemeColors(): array
    {
        return [
            'primary' => setting('center.primary_color', '#0D1B3D'),
            'primary_dark' => setting('center.primary_dark', '#071026'),
            'accent' => setting('center.accent_color', '#E60012'),
        ];
    }

    /**
     * Build homepage stats bar items.
     *
     * @param array $stats
     *
     * @return array
     */
    private function buildHomeStatItems(array $stats): array
    {
        return [
            [
                'value' => $stats['courses'] ?? 0,
                'label' => HomepageConfigConstants::STAT_LABEL_COURSES,
                'icon' => 'fa-play-circle',
                'color' => '#E60012',
            ],
            [
                'value' => $stats['students'] ?? 0,
                'label' => HomepageConfigConstants::STAT_LABEL_STUDENTS,
                'icon' => 'fa-users',
                'color' => '#0D1B3D',
            ],
            [
                'value' => $stats['teachers'] ?? 0,
                'label' => HomepageConfigConstants::STAT_LABEL_TEACHERS,
                'icon' => 'fa-chalkboard-teacher',
                'color' => '#55708F',
            ],
            [
                'value' => $stats['classes'] ?? 0,
                'label' => HomepageConfigConstants::STAT_LABEL_CLASSES,
                'icon' => 'fa-chalkboard',
                'color' => '#0D1B3D',
            ],
        ];
    }

    /**
     * Build homepage feature cards.
     *
     * @return array
     */
    private function buildHomeFeatureItems(): array
    {
        return [
            [
                'icon' => 'fa-laptop',
                'title' => HomepageConfigConstants::FEATURE_ONLINE_TITLE,
                'desc' => HomepageConfigConstants::FEATURE_ONLINE_DESC,
                'color' => '#0D1B3D',
            ],
            [
                'icon' => 'fa-chalkboard-teacher',
                'title' => HomepageConfigConstants::FEATURE_TEACHER_TITLE,
                'desc' => HomepageConfigConstants::FEATURE_TEACHER_DESC,
                'color' => '#55708F',
            ],
            [
                'icon' => 'fa-certificate',
                'title' => HomepageConfigConstants::FEATURE_CERT_TITLE,
                'desc' => HomepageConfigConstants::FEATURE_CERT_DESC,
                'color' => '#E60012',
            ],
        ];
    }

    /**
     * Resolve current center wishlist identity.
     *
     * @param int|null $leadId
     *
     * @return array
     */
    private function resolveWishlistIdentity(?int $leadId): array
    {
        $masv = session('is_center_sv') ? session('masv') : null;

        if (!$masv && $leadId) {
            $masv = DB::table('table_center_leads')
                ->where('id', $leadId)
                ->value('converted_to_masv');
        }

        return [$leadId, $masv];
    }

    /**
     * Build preloaded owned-course action lookup data for course listings.
     *
     * @param array $courseIds
     * @param int|null $leadId
     *
     * @return array
     */
    private function buildOwnedCourseActionContext(array $courseIds, ?int $leadId): array
    {
        $courseIds = array_values(array_unique(array_map('intval', $courseIds)));
        $masv = $this->resolveOwnedCourseMasv($leadId);

        $accessibleCourseIds = [];
        $enrolledClassIds = [];
        $pendingCourseIds = [];
        $firstClassIds = [];

        if ([] !== $courseIds) {
            if ($leadId) {
                $accessibleCourseIds = $this->repository->getActiveCourseAccessCourseIds($leadId, $courseIds);
            }

            if ($masv) {
                $enrolledClassIds = $this->repository->getEnrolledClassIdsByCourseIds($masv, $courseIds);
                $pendingCourseIds = $this->repository->getPendingAssignmentCourseIds($masv, $courseIds);
            }

            $firstClassIds = $this->repository->getFirstClassIdsByCourseIds($courseIds);
        }

        return [
            'masv' => $masv,
            'accessible_course_ids' => $accessibleCourseIds,
            'enrolled_class_ids' => $enrolledClassIds,
            'pending_course_ids' => $pendingCourseIds,
            'first_class_ids' => $firstClassIds,
        ];
    }

    /**
     * Resolve current student code for owned-course actions.
     *
     * @param int|null $leadId
     *
     * @return string|null
     */
    private function resolveOwnedCourseMasv(?int $leadId): ?string
    {
        $masv = session('is_center_sv') ? session('masv') : null;

        if (!$masv && $leadId) {
            $masv = DB::table('table_center_leads')
                ->where('id', $leadId)
                ->value('converted_to_masv');

            if ($masv && !session('is_center_sv')) {
                $student = DB::table('table_sinhvien')
                    ->where('masv', $masv)
                    ->first();

                if ($student) {
                    session([
                        'email' => $student->email,
                        'masv' => $student->masv,
                        'is_center_sv' => true,
                        'hodem_sv' => $student->hodem ?? '',
                        'ten_sv' => $student->ten ?? '',
                    ]);
                }
            }
        }

        return $masv ? (string)$masv : null;
    }

    /**
     * Build the courses query with search, filter, and sorting.
     *
     * @param Request $request
     *
     * @return object
     */
    private function buildCoursesQuery(Request $request): object
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $programId = $request->input('program_id');
        $courseId = $request->input('course_id');
        $sortBy = $request->input('sort_by', 'newest');

        $query = DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereNull('kh.deleted_at')
            ->select('kh.*', 'ct.ten as program_name');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kh.ten', 'LIKE', "%{$search}%")
                  ->orWhere('ct.ten', 'LIKE', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('kh.trang_thai', $status);
        }

        if ($programId) {
            $query->where('kh.program_id', $programId);
        }

        if ($courseId) {
            $query->where('kh.id', $courseId);
        }

        switch ($sortBy) {
            case 'price_asc':  $query->orderBy('kh.hoc_phi', 'asc');
                break;
            case 'price_desc': $query->orderByDesc('kh.hoc_phi');
                break;
            case 'popular':    $query->orderByDesc('kh.enrolled_count');
                break;
            case 'rating':     $query->orderByDesc('kh.rating');
                break;
            default:           $query->orderByDesc('kh.ngay_bat_dau');
                break;
        }

        return $query;
    }

    /**
     * Fetch active classes for multiple courses in a batch query.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    private function fetchBatchCourseClasses(array $courseIds): Collection
    {
        return DB::table('table_center_lophocphan as lhp')
            ->leftJoin('table_giangvien as gv', 'gv.id', '=', 'lhp.id_gv')
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', ['active', 'dang_dien_ra', 'sap_mo', '1'])
            ->select(
                'lhp.id',
                'lhp.khoa_hoc_id',
                'lhp.ten_lop',
                'lhp.lich_hoc',
                'lhp.phong',
                'lhp.so_luong_toi_da',
                DB::raw("CONCAT(gv.hodem, ' ', gv.ten) as gv_name"),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = lhp.id) as student_count')
            )
            ->get()
            ->groupBy('khoa_hoc_id');
    }

    /**
     * Fetch approved reviews stats for multiple courses in a batch query.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    private function fetchBatchCourseReviews(array $courseIds): Collection
    {
        return DB::table('table_center_reviews')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->where('is_approved', 1)
            ->select(
                'khoa_hoc_id',
                DB::raw('AVG(rating) as avg_rating'),
                DB::raw('COUNT(*) as review_count')
            )
            ->groupBy('khoa_hoc_id')
            ->get()
            ->keyBy('khoa_hoc_id');
    }

    /**
     * Attach classes and reviews stats back to courses collection.
     *
     * @param Collection $courses
     * @param Collection $classes
     * @param Collection $reviews
     *
     * @return void
     */
    private function attachClassesAndReviewsToCourses(Collection $courses, Collection $classes, Collection $reviews): void
    {
        foreach ($courses as $c) {
            $courseClasses = $classes->get($c->id, collect());
            $c->classes = $courseClasses;
            $c->class_count = $courseClasses->count();
            $c->student_count = $courseClasses->sum('student_count');

            $courseReview = $reviews->get($c->id);
            $c->rating = $courseReview ? round((float)$courseReview->avg_rating, 1) : 0;
            $c->review_count = $courseReview ? (int)$courseReview->review_count : 0;
        }
    }

    /**
     * Fetch programs matching search term.
     *
     * @param string|null $search
     *
     * @return Collection
     */
    private function fetchMatchedPrograms(?string $search): Collection
    {
        if (empty($search)) {
            return collect();
        }

        return DB::table('table_center_program as ct')
            ->whereNull('ct.deleted_at')
            ->where(function ($q) use ($search) {
                $q->where('ct.ten', 'LIKE', "%{$search}%")
                  ->orWhere('ct.mota', 'LIKE', "%{$search}%");
            })
            ->select(
                'ct.*',
                DB::raw('(SELECT COUNT(*) FROM table_center_khoa_hoc WHERE program_id = ct.id AND deleted_at IS NULL) as course_count'),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan sv
                    JOIN table_center_lophocphan lhp ON lhp.id = sv.center_lhp_id
                    JOIN table_center_khoa_hoc kh ON kh.id = lhp.khoa_hoc_id
                    WHERE kh.program_id = ct.id AND kh.deleted_at IS NULL) as student_count')
            )
            ->orderBy('ct.ten')
            ->get();
    }

    /**
     * Check whether the current viewer can access a class.
     *
     * @param object $class
     *
     * @return bool
     */
    private function canViewClass(object $class): bool
    {
        if (
            CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PRIVATE
            === ($class->participant_visibility ?? CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC)
        ) {
            return (bool)(session('emailtrungtam') || session('emailadmin'));
        }

        if (
            CenterClassLifecycleConstants::VISIBILITY_PRIVATE
            !== ($class->visibility ?? CenterClassLifecycleConstants::VISIBILITY_PUBLIC)
        ) {
            return true;
        }

        if (session('emailtrungtam') || session('emailadmin')) {
            return true;
        }

        $teacherEmail = trim((string)session('emailgv'));

        if (
            session('is_center_gv')
            && '' !== $teacherEmail
            && $this->repository->isTeacherAssignedToClass($class, $teacherEmail)
        ) {
            return true;
        }

        $studentCode = trim((string)session('masv'));

        return session('is_center_sv')
            && '' !== $studentCode
            && $this->repository->isStudentEnrolledInClass((int)$class->id, $studentCode);
    }
}
