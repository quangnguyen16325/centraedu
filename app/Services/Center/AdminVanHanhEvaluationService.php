<?php

namespace App\Services\Center;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\SessionEvaluationConstants;
use App\Repository\Center\AdminVanHanhRepository;
use App\Repository\Center\SessionEvaluationRepository;
use App\Validators\Request\AdminVanHanhValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use stdClass;

class AdminVanHanhEvaluationService
{
    public function __construct(
        private readonly AdminVanHanhRepository $repository,
        private readonly SessionEvaluationRepository $sessionEvaluationRepository,
        private readonly AdminVanHanhValidator $validator
    ) {
    }

    /**
     * Get evaluations index data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getEvaluationsIndexData(array $filters): array
    {
        $filters = $this->validator->validateEvaluationOverviewFilters($filters);

        if (!empty($filters['date_from']) && !empty($filters['date_to']) && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages(['date_to' => 'Đến ngày phải bằng hoặc sau Từ ngày.']);
        }

        $data = $this->repository->getEvaluationsIndexData($filters);
        $reviews = $data['reviews'];
        $data['classOptions'] = $data['classes']->map(fn (object $class): array => [
            'value' => (string)$class->id,
            'label' => $class->ten_lop,
        ])->all();
        $data['starOptions'] = collect(range(5, 1))->map(fn (int $star): array => [
            'value' => (string)$star,
            'label' => $star . ' sao',
        ])->all();
        $data['reviewerOptions'] = [
            ['value' => CenterClassEvaluationConstants::REVIEWER_TEACHER, 'label' => 'Giảng viên'],
            ['value' => CenterClassEvaluationConstants::REVIEWER_STUDENT, 'label' => 'Học viên'],
        ];
        $data['moderationOptions'] = collect(SessionEvaluationConstants::LABELS)
            ->map(fn (string $label, string $value): array => compact('value', 'label'))->values()->all();
        $data['feedbackContentOptions'] = collect(SessionEvaluationConstants::CONTENT_LABELS)
            ->map(fn (string $label, string $value): array => compact('value', 'label'))->values()->all();
        $data['moderationActionOptions'] = collect(SessionEvaluationConstants::ACTION_LABELS)
            ->map(fn (string $label, string $value): array => compact('value', 'label'))->values()->all();

        $reviews->setCollection(
            $reviews->getCollection()->map(function (stdClass $review): stdClass {
                $fullName = $review->sv_fullname ?: ($review->gv_fullname ?: null);
                $displayName = $fullName ?: $review->email_or_masv;

                $rawDiem = (float)$review->diem_so;
                $score5 = $rawDiem > 5.0 ? $rawDiem / 2.0 : $rawDiem;
                $review->diem_so_5 = min(5, max(1, $score5));

                $review->display_name = $displayName;
                $review->display_initial = mb_strtoupper(mb_substr($displayName, 0, 1));
                $review->has_distinct_full_name = $fullName && $fullName !== $review->email_or_masv;
                $review->avatar_style = CenterClassEvaluationConstants::REVIEWER_TEACHER === $review->nguoi_danh_gia
                    ? 'background:#dbeafe;color:#2563eb;'
                    : 'background:#fef3c7;color:#d97706;';
                $review->created_at_display = Carbon::parse($review->created_at)->format('H:i · d/m/Y');
                $review->reviewer_label = CenterClassEvaluationConstants::REVIEWER_TEACHER === $review->nguoi_danh_gia ? 'Giảng viên' : 'Học viên';

                if ($review->sv_fullname && CenterClassEvaluationConstants::REVIEWER_TEACHER === $review->nguoi_danh_gia) {
                    $review->reviewer_label = 'Đánh giá học viên';
                    $review->avatar_style = 'background:#ecfdf5;color:#047857;';
                }
                $review->moderation_label = SessionEvaluationConstants::LABELS[$review->moderation_status];
                $review->criteria = $this->parseEvaluationCriteria($review->nhan_xet ?? null);

                return $review;
            })
        );

        $data['activeTab'] = 'overview';

        return $data;
    }

    /**
     * Get classes that have student evaluations.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getStudentEvaluationClassIndexData(Request $request): array
    {
        $filters = $this->validator->validateStudentEvaluationClassFilters($request);
        $filters['search'] = trim((string)($filters['search'] ?? ''));
        $filters['sort'] = $filters['sort'] ?? CenterClassEvaluationConstants::SORT_LATEST;
        $classes = $this->repository->getStudentEvaluationClassPage($filters);

        $classes->setCollection($classes->getCollection()->map(function (stdClass $class): stdClass {
            $class->average_score_display = number_format((float)$class->average_score, 1);
            $class->latest_evaluation_display = $class->latest_evaluation_at
                ? Carbon::parse($class->latest_evaluation_at)->format('H:i · d/m/Y')
                : '—';
            $class->date_range_display = $this->formatClassDateRange($class);

            return $class;
        }));

        $statistics = $this->repository->getStudentEvaluationStatistics();

        return [
            'classes' => $classes,
            'filters' => $filters,
            'statistics' => [
                'class_count' => (int)($statistics->class_count ?? 0),
                'evaluation_count' => (int)($statistics->evaluation_count ?? 0),
                'reviewed_session_count' => (int)($statistics->reviewed_session_count ?? 0),
                'average_score' => (float)($statistics->average_score ?? 0),
            ],
            'sortOptions' => CenterClassEvaluationConstants::SORT_OPTIONS,
        ];
    }

    /**
     * Get student evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return array
     */
    public function getStudentEvaluationClassDetailData(Request $request, int $classId): array
    {
        $filters = $this->validator->validateStudentEvaluationSessionFilters($request);

        if (!empty($filters['date_from']) && !empty($filters['date_to']) && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages(['date_to' => 'Đến ngày phải bằng hoặc sau Từ ngày.']);
        }

        $class = $this->repository->findStudentEvaluationClass($classId);
        abort_unless($class, 404, 'Không tìm thấy lớp có đánh giá từ học viên.');

        $sessions = $this->sessionEvaluationRepository->sessions($classId, $filters);
        $feedbackData = $this->repository->getStudentEvaluationSessionPages($classId, $sessions->getCollection(), $filters['feedback_pages'] ?? []);
        $linkedEvaluations = $feedbackData['paginators']->flatMap(fn (LengthAwarePaginator $paginator): array => $paginator->items());
        $unlinkedData = $this->repository->getUnlinkedStudentEvaluations($classId, (int)($filters['unlinked_page'] ?? 1));
        $allEvaluations = $linkedEvaluations->concat($unlinkedData['items']);
        $students = $this->buildStudentEvaluationIdentityMap(
            $this->repository->getStudentsByEvaluationIdentifiers($allEvaluations->pluck('email_or_masv'))
        );
        $sessions->setCollection($sessions->getCollection()->map(function (stdClass $session) use ($feedbackData, $students): stdClass {
            $key = $session->learning_mode . ':' . $session->id;
            $session->feedback_anchor = 'session-' . $key;
            $session->evaluations = $feedbackData['paginators'][$key];
            $session->evaluations->setCollection($session->evaluations->getCollection()
                ->map(fn (stdClass $evaluation): stdClass => $this->formatStudentEvaluation($evaluation, $students)));
            $session->mode_label = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode ? 'Trực tuyến' : 'Trực tiếp';
            $session->evaluation_count = $session->evaluations->total();
            $session->average_score = $feedbackData['stats']->get($key)->average_score ?? null;
            $session->date_display = Carbon::parse($session->ngay)->format('d/m/Y');
            $session->weekday_display = $this->formatWeekday($session->ngay);
            $session->time_display = substr((string)$session->gio_bat_dau, 0, 5)
                . ' - ' . substr((string)$session->gio_ket_thuc, 0, 5);
            [$session->status_label, $session->status_class] = $this->formatEvaluationSessionStatus(
                $session
            );

            return $session;
        }));

        $unlinkedEvaluations = $unlinkedData['items'];
        $unlinkedEvaluations->setCollection($unlinkedEvaluations->getCollection()
            ->map(fn (stdClass $evaluation): stdClass => $this->formatStudentEvaluation($evaluation, $students)));
        $class->average_score_display = null === $class->average_score ? '—' : number_format((float)$class->average_score, 1);
        $class->evaluation_count = (int)$class->evaluation_count;
        $class->reviewed_session_count = (int)$class->reviewed_session_count;
        $class->date_range_display = $this->formatClassDateRange($class);

        return [
            'class' => $class,
            'sessions' => $sessions,
            'filters' => $filters,
            'unlinkedEvaluations' => $unlinkedEvaluations,
            'unlinkedEvaluationTotal' => (int)$unlinkedData['total'],
        ];
    }

    /**
     * Get classes assigned to teachers with their evaluation statistics.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getTeacherEvaluationClassIndexData(Request $request): array
    {
        $filters = $this->validator->validateStudentEvaluationClassFilters($request);
        $filters['search'] = trim((string)($filters['search'] ?? ''));
        $filters['sort'] = $filters['sort'] ?? CenterClassEvaluationConstants::SORT_LATEST;
        $classes = $this->repository->getTeacherEvaluationClassPage($filters);

        $classes->setCollection($classes->getCollection()->map(function (stdClass $class): stdClass {
            $class->average_score_display = null === $class->average_score
                ? '—'
                : number_format((float)$class->average_score, 1);
            $class->latest_evaluation_display = $class->latest_evaluation_at
                ? Carbon::parse($class->latest_evaluation_at)->format('H:i · d/m/Y')
                : '—';
            $class->date_range_display = $this->formatClassDateRange($class);

            return $class;
        }));

        $statistics = $this->repository->getTeacherEvaluationStatistics();

        return [
            'classes' => $classes,
            'filters' => $filters,
            'statistics' => [
                'class_count' => (int)($statistics->class_count ?? 0),
                'evaluation_count' => (int)($statistics->evaluation_count ?? 0),
                'reviewed_session_count' => (int)($statistics->reviewed_session_count ?? 0),
                'average_score' => (float)($statistics->average_score ?? 0),
            ],
            'sortOptions' => CenterClassEvaluationConstants::SORT_OPTIONS,
        ];
    }

    /**
     * Get teacher evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getTeacherEvaluationClassDetailData(Request $request, int $classId): array
    {
        $filters = $this->validator->validateStudentEvaluationSessionFilters($request);

        if (!empty($filters['date_from']) && !empty($filters['date_to']) && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages(['date_to' => 'Đến ngày phải bằng hoặc sau Từ ngày.']);
        }

        $class = $this->repository->findTeacherEvaluationClass($classId);
        abort_unless($class, 404, 'Không tìm thấy lớp được phân công giảng viên.');

        $sessions = $this->sessionEvaluationRepository->sessions($classId, $filters);
        $feedbackData = $this->repository->getTeacherEvaluationSessionPages(
            $classId,
            $sessions->getCollection(),
            $filters['feedback_pages'] ?? []
        );
        $linkedEvaluations = $feedbackData['paginators']
            ->flatMap(fn (LengthAwarePaginator $paginator): array => $paginator->items());
        $unlinkedData = $this->repository->getUnlinkedTeacherEvaluations(
            $classId,
            (int)($filters['unlinked_page'] ?? 1)
        );
        $allEvaluations = $linkedEvaluations->concat($unlinkedData['items']);
        $teachers = $this->buildTeacherEvaluationIdentityMap(
            $this->repository->getTeachersByEvaluationIdentifiers($allEvaluations->pluck('email_or_masv'))
        );
        $students = $this->buildStudentEvaluationIdentityMap(
            $this->repository->getStudentsByEvaluationIdentifiers($allEvaluations->pluck('email_or_masv'))
        );
        $identities = array_merge($teachers, $students);
        $sessions->setCollection($sessions->getCollection()->map(function (stdClass $session) use ($feedbackData, $identities): stdClass {
            $key = $session->learning_mode . ':' . $session->id;
            $session->feedback_anchor = 'session-' . $key;
            $session->evaluations = $feedbackData['paginators'][$key];
            $session->evaluations->setCollection($session->evaluations->getCollection()
                ->map(fn (stdClass $evaluation): stdClass => $this->formatTeacherEvaluation($evaluation, $identities)));
            $session->mode_label = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode ? 'Trực tuyến' : 'Trực tiếp';
            $session->evaluation_count = $session->evaluations->total();
            $session->average_score = $feedbackData['stats']->get($key)->average_score ?? null;
            $session->date_display = Carbon::parse($session->ngay)->format('d/m/Y');
            $session->weekday_display = $this->formatWeekday($session->ngay);
            $session->time_display = substr((string)$session->gio_bat_dau, 0, 5)
                . ' - ' . substr((string)$session->gio_ket_thuc, 0, 5);
            [$session->status_label, $session->status_class] = $this->formatEvaluationSessionStatus($session);

            return $session;
        }));

        $unlinkedEvaluations = $unlinkedData['items'];
        $unlinkedEvaluations->setCollection($unlinkedEvaluations->getCollection()
            ->map(fn (stdClass $evaluation): stdClass => $this->formatTeacherEvaluation($evaluation, $identities)));
        $class->average_score_display = null === $class->average_score
            ? '—'
            : number_format((float)$class->average_score, 1);
        $class->evaluation_count = (int)$class->evaluation_count;
        $class->reviewed_session_count = (int)$class->reviewed_session_count;
        $class->date_range_display = $this->formatClassDateRange($class);

        return [
            'class' => $class,
            'sessions' => $sessions,
            'filters' => $filters,
            'unlinkedEvaluations' => $unlinkedEvaluations,
            'unlinkedEvaluationTotal' => (int)$unlinkedData['total'],
        ];
    }

    /**
     * Get unified classes evaluation index data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getClassEvaluationIndexData(Request $request): array
    {
        $filters = $this->validator->validateStudentEvaluationClassFilters($request);
        $filters['search'] = trim((string)($filters['search'] ?? ''));
        $filters['sort'] = $filters['sort'] ?? CenterClassEvaluationConstants::SORT_LATEST;
        $filters['doi_tuong'] = $this->normalizeReviewerType($filters['doi_tuong'] ?? null);

        $classes = $this->repository->getClassEvaluationPage($filters);

        $classes->setCollection($classes->getCollection()->map(function (stdClass $class): stdClass {
            $class->average_score_display = null === $class->average_score
                ? '—'
                : number_format((float)$class->average_score, 1);
            $class->latest_evaluation_display = $class->latest_evaluation_at
                ? Carbon::parse($class->latest_evaluation_at)->format('H:i · d/m/Y')
                : '—';
            $class->date_range_display = $this->formatClassDateRange($class);

            return $class;
        }));

        $statistics = $this->repository->getClassEvaluationStatistics($filters['doi_tuong']);

        return [
            'classes' => $classes,
            'filters' => $filters,
            'statistics' => [
                'class_count' => (int)($statistics->class_count ?? 0),
                'evaluation_count' => (int)($statistics->evaluation_count ?? 0),
                'student_evaluation_count' => (int)($statistics->student_evaluation_count ?? 0),
                'teacher_evaluation_count' => (int)($statistics->teacher_evaluation_count ?? 0),
                'reviewed_session_count' => (int)($statistics->reviewed_session_count ?? 0),
                'average_score' => (float)($statistics->average_score ?? 0),
            ],
            'sortOptions' => CenterClassEvaluationConstants::SORT_OPTIONS,
            'reviewerOptions' => [
                ['value' => 'all', 'label' => 'Tất cả đối tượng'],
                ['value' => CenterClassEvaluationConstants::REVIEWER_STUDENT, 'label' => 'Từ học viên'],
                ['value' => CenterClassEvaluationConstants::REVIEWER_TEACHER, 'label' => 'Từ giảng viên'],
            ],
            'activeTab' => 'classes',
        ];
    }

    /**
     * Get unified class evaluations grouped by session.
     *
     * @param Request $request
     * @param int $classId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getClassEvaluationDetailData(Request $request, int $classId): array
    {
        $filters = $this->validator->validateStudentEvaluationSessionFilters($request);

        if (!empty($filters['date_from']) && !empty($filters['date_to']) && $filters['date_to'] < $filters['date_from']) {
            throw ValidationException::withMessages(['date_to' => 'Đến ngày phải bằng hoặc sau Từ ngày.']);
        }

        $filters['doi_tuong'] = $this->normalizeReviewerType($filters['doi_tuong'] ?? null);

        $class = $this->repository->findClassEvaluation($classId, $filters['doi_tuong']);
        abort_unless($class, 404, 'Không tìm thấy lớp học.');

        $sessions = $this->sessionEvaluationRepository->sessions($classId, $filters);
        $feedbackData = $this->repository->getClassEvaluationSessionPages(
            $classId,
            $sessions->getCollection(),
            $filters['feedback_pages'] ?? [],
            $filters['doi_tuong']
        );

        $linkedEvaluations = $feedbackData['paginators']
            ->flatMap(fn (LengthAwarePaginator $paginator): array => $paginator->items());
        $unlinkedData = $this->repository->getUnlinkedClassEvaluations(
            $classId,
            (int)($filters['unlinked_page'] ?? 1),
            $filters['doi_tuong']
        );
        $allEvaluations = $linkedEvaluations->concat($unlinkedData['items']);

        $teachers = $this->buildTeacherEvaluationIdentityMap(
            $this->repository->getTeachersByEvaluationIdentifiers($allEvaluations->pluck('email_or_masv'))
        );
        $students = $this->buildStudentEvaluationIdentityMap(
            $this->repository->getStudentsByEvaluationIdentifiers($allEvaluations->pluck('email_or_masv'))
        );
        $identities = array_merge($teachers, $students);

        $sessions->setCollection($sessions->getCollection()->map(function (stdClass $session) use ($feedbackData, $identities): stdClass {
            $key = $session->learning_mode . ':' . $session->id;
            $session->feedback_anchor = 'session-' . $key;
            $session->evaluations = $feedbackData['paginators'][$key];
            $session->evaluations->setCollection($session->evaluations->getCollection()
                ->map(fn (stdClass $evaluation): stdClass => $this->formatClassEvaluation($evaluation, $identities)));
            $session->mode_label = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode ? 'Trực tuyến' : 'Trực tiếp';
            $session->evaluation_count = $session->evaluations->total();
            $session->average_score = $feedbackData['stats']->get($key)->average_score ?? null;
            $session->date_display = Carbon::parse($session->ngay)->format('d/m/Y');
            $session->weekday_display = $this->formatWeekday($session->ngay);
            $session->time_display = substr((string)$session->gio_bat_dau, 0, 5)
                . ' - ' . substr((string)$session->gio_ket_thuc, 0, 5);
            [$session->status_label, $session->status_class] = $this->formatEvaluationSessionStatus($session);

            return $session;
        }));

        $unlinkedEvaluations = $unlinkedData['items'];
        $unlinkedEvaluations->setCollection($unlinkedEvaluations->getCollection()
            ->map(fn (stdClass $evaluation): stdClass => $this->formatClassEvaluation($evaluation, $identities)));

        $class->average_score_display = null === $class->average_score
            ? '—'
            : number_format((float)$class->average_score, 1);
        $class->evaluation_count = (int)($class->evaluation_count ?? 0);
        $class->student_evaluation_count = (int)($class->student_evaluation_count ?? 0);
        $class->teacher_evaluation_count = (int)($class->teacher_evaluation_count ?? 0);
        $class->reviewed_session_count = (int)($class->reviewed_session_count ?? 0);
        $class->date_range_display = $this->formatClassDateRange($class);

        return [
            'class' => $class,
            'sessions' => $sessions,
            'filters' => $filters,
            'unlinkedEvaluations' => $unlinkedEvaluations,
            'unlinkedEvaluationTotal' => (int)$unlinkedData['total'],
            'reviewerOptions' => [
                ['value' => 'all', 'label' => 'Tất cả đối tượng'],
                ['value' => CenterClassEvaluationConstants::REVIEWER_STUDENT, 'label' => 'Từ học viên'],
                ['value' => CenterClassEvaluationConstants::REVIEWER_TEACHER, 'label' => 'Từ giảng viên'],
            ],
            'activeTab' => 'classes',
        ];
    }

    /**
     * Build a student identity lookup for evaluation presentation.
     *
     * @param Collection $students
     *
     * @return array
     */
    private function buildStudentEvaluationIdentityMap(Collection $students): array
    {
        $identityMap = [];

        foreach ($students as $student) {
            $fullName = trim((string)$student->hodem . ' ' . (string)$student->ten);

            foreach ([$student->masv, $student->email] as $identifier) {
                if ($identifier) {
                    $identityMap[mb_strtolower(trim((string)$identifier))] = $fullName;
                }
            }
        }

        return $identityMap;
    }

    /**
     * Build a teacher identity lookup for evaluation presentation.
     *
     * @param Collection $teachers
     *
     * @return array
     */
    private function buildTeacherEvaluationIdentityMap(Collection $teachers): array
    {
        $identityMap = [];

        foreach ($teachers as $teacher) {
            $fullName = trim((string)$teacher->hodem . ' ' . (string)$teacher->ten);

            foreach ([$teacher->email, $teacher->ma_gv, $teacher->username] as $identifier) {
                if ($identifier) {
                    $identityMap[mb_strtolower(trim((string)$identifier))] = $fullName;
                }
            }
        }

        return $identityMap;
    }

    /**
     * Format one student evaluation for display.
     *
     * @param stdClass $evaluation
     * @param array $students
     *
     * @return stdClass
     */
    private function formatStudentEvaluation(stdClass $evaluation, array $students): stdClass
    {
        $identifier = trim((string)$evaluation->email_or_masv);
        $displayName = $students[mb_strtolower($identifier)] ?? $identifier;
        $evaluation->score = $this->normalizeEvaluationScore((float)$evaluation->diem_so);
        $evaluation->display_name = $displayName;
        $evaluation->display_initial = mb_strtoupper(mb_substr($displayName, 0, 1));
        $evaluation->has_distinct_name = $displayName !== $identifier;
        $evaluation->created_at_display = $evaluation->created_at
            ? Carbon::parse($evaluation->created_at)->format('H:i · d/m/Y')
            : '—';
        $evaluation->criteria = $this->parseEvaluationCriteria($evaluation->nhan_xet ?? null);

        return $evaluation;
    }

    /**
     * Format one teacher evaluation for display.
     *
     * @param stdClass $evaluation
     * @param array $teachers
     *
     * @return stdClass
     */
    private function formatTeacherEvaluation(stdClass $evaluation, array $teachers): stdClass
    {
        $identifier = trim((string)$evaluation->email_or_masv);
        $displayName = $teachers[mb_strtolower($identifier)] ?? $identifier;
        $evaluation->score = $this->normalizeEvaluationScore((float)$evaluation->diem_so);
        $evaluation->display_name = $displayName;
        $evaluation->display_initial = mb_strtoupper(mb_substr($displayName, 0, 1));
        $evaluation->has_distinct_name = $displayName !== $identifier;
        $evaluation->created_at_display = $evaluation->created_at
            ? Carbon::parse($evaluation->created_at)->format('H:i · d/m/Y')
            : '—';
        $evaluation->criteria = $this->parseEvaluationCriteria($evaluation->nhan_xet ?? null);

        return $evaluation;
    }

    /**
     * Format an evaluation item for unified class view.
     *
     * @param stdClass $evaluation
     * @param array $identities
     *
     * @return stdClass
     */
    private function formatClassEvaluation(stdClass $evaluation, array $identities): stdClass
    {
        $identifier = trim((string)$evaluation->email_or_masv);
        $displayName = $identities[mb_strtolower($identifier)] ?? $identifier;
        $isTeacher = CenterClassEvaluationConstants::REVIEWER_TEACHER === ($evaluation->nguoi_danh_gia ?? null);

        $evaluation->score = $this->normalizeEvaluationScore((float)$evaluation->diem_so);
        $evaluation->display_name = $displayName;
        $evaluation->display_initial = mb_strtoupper(mb_substr($displayName, 0, 1));
        $evaluation->has_distinct_name = $displayName !== $identifier;
        $evaluation->created_at_display = $evaluation->created_at
            ? Carbon::parse($evaluation->created_at)->format('H:i · d/m/Y')
            : '—';
        $evaluation->criteria = $this->parseEvaluationCriteria($evaluation->nhan_xet ?? null);
        $evaluation->is_teacher = $isTeacher;
        $evaluation->reviewer_label = $isTeacher ? 'Giảng viên' : 'Học viên';
        $evaluation->avatar_style = $isTeacher
            ? 'background:#dbeafe;color:#2563eb;'
            : 'background:#fef3c7;color:#d97706;';

        return $evaluation;
    }

    /**
     * Normalize reviewer type to standard code.
     *
     * @param string|null $reviewer
     *
     * @return string
     */
    private function normalizeReviewerType(?string $reviewer): string
    {
        return match ($reviewer) {
            'student', CenterClassEvaluationConstants::REVIEWER_STUDENT => CenterClassEvaluationConstants::REVIEWER_STUDENT,
            'teacher', CenterClassEvaluationConstants::REVIEWER_TEACHER => CenterClassEvaluationConstants::REVIEWER_TEACHER,
            default => 'all',
        };
    }

    /**
     * Parse teacher evaluation criteria.
     *
     * @param string|null $nhanXet
     *
     * @return array|null
     */
    private function parseEvaluationCriteria(?string $nhanXet): ?array
    {
        if (!$nhanXet) {
            return null;
        }

        $parsed = json_decode($nhanXet, true);

        if (!is_array($parsed) || empty($parsed)) {
            return null;
        }

        $labels = [
            'prep' => 'Chuẩn bị bài',
            'interaction' => 'Tương tác',
            'vocab' => 'Từ vựng',
            'grammar' => 'Ngữ pháp',
            'pronounce' => 'Phát âm',
            'reflex' => 'Phản xạ',
            'comprehension' => 'Tiếp thu',
        ];

        $criteria = [];

        foreach ($labels as $key => $label) {
            if (isset($parsed[$key])) {
                $criteria[] = [
                    'key' => $key,
                    'label' => $label,
                    'score' => (float)$parsed[$key],
                ];
            }
        }

        return !empty($criteria) ? $criteria : null;
    }

    /**
     * Normalize legacy evaluation scores to five stars.
     *
     * @param float $score
     *
     * @return float
     */
    private function normalizeEvaluationScore(float $score): float
    {
        if ($score > CenterClassEvaluationConstants::LEGACY_SCORE_MAX) {
            return CenterClassEvaluationConstants::SCORE_MAX;
        }

        if ($score > CenterClassEvaluationConstants::SCORE_MAX) {
            $score /= 2;
        }

        return max(
            CenterClassEvaluationConstants::SCORE_MIN,
            min(CenterClassEvaluationConstants::SCORE_MAX, round($score, 1))
        );
    }

    /**
     * Format a class date range.
     *
     * @param stdClass $class
     *
     * @return string
     */
    private function formatClassDateRange(stdClass $class): string
    {
        if (!$class->ngay_bat_dau && !$class->ngay_ket_thuc) {
            return 'Chưa cập nhật thời gian';
        }

        $start = $class->ngay_bat_dau ? Carbon::parse($class->ngay_bat_dau)->format('d/m/Y') : '—';
        $end = $class->ngay_ket_thuc ? Carbon::parse($class->ngay_ket_thuc)->format('d/m/Y') : '—';

        return $start . ' - ' . $end;
    }

    /**
     * Format a Vietnamese weekday label.
     *
     * @param string $date
     *
     * @return string
     */
    private function formatWeekday(string $date): string
    {
        return [
            0 => 'Chủ nhật',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
        ][Carbon::parse($date)->dayOfWeek];
    }

    /**
     * Format a session status label and CSS class.
     *
     * @param stdClass $session
     *
     * @return array
     */
    private function formatEvaluationSessionStatus(stdClass $session): array
    {
        $status = match ((string)$session->trang_thai) {
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::VIEW_STATUS_ENDED,
            CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY => ['Đã kết thúc', 'is-completed'],
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            'canceled',
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY => ['Đã hủy', 'is-cancelled'],
            CenterClassSessionConstants::SESSION_STATUS_LIVE => ['Đang diễn ra', 'is-upcoming'],
            default => null,
        };

        if (null !== $status) {
            return $status;
        }

        if (!$session->gio_bat_dau || !$session->gio_ket_thuc) {
            return ['Chưa cập nhật giờ học', 'is-upcoming'];
        }

        $start = Carbon::parse($session->ngay . ' ' . $session->gio_bat_dau);
        $end = Carbon::parse($session->ngay . ' ' . $session->gio_ket_thuc);

        if ($end->lt($start)) {
            $end->addDay();
        }

        if (now()->gte($end)) {
            return ['Đã qua giờ học', 'is-completed'];
        }

        return now()->gte($start) ? ['Trong giờ học', 'is-upcoming'] : ['Sắp diễn ra', 'is-upcoming'];
    }
}
