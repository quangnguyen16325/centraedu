<?php

namespace App\Repository\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterSurveyConstants;
use Exception;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BaoCaoAnalyticsRepository
{
    /**
     * Get survey query for list.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public function getSurveysQuery(array $filters = []): Builder
    {
        $search = $filters['search'] ?? $filters['q'] ?? null;

        $questionsQuery = DB::table('table_center_survey_question')
            ->select('survey_id', DB::raw('COUNT(id) AS total_questions'))
            ->groupBy('survey_id');

        $responsesQuery = DB::table('table_center_survey_response')
            ->select('survey_id', DB::raw('COUNT(DISTINCT masv) AS total_responses'))
            ->groupBy('survey_id');

        $q = DB::table('table_center_survey AS s')
            ->leftJoin('table_center_program AS p', 'p.id', '=', 's.program_id')
            ->leftJoinSub($questionsQuery, 'qc', 'qc.survey_id', '=', 's.id')
            ->leftJoinSub($responsesQuery, 'rc', 'rc.survey_id', '=', 's.id')
            ->whereNull('s.center_lhp_id')
            ->select([
                's.id',
                's.ten',
                's.mo_ta',
                's.trang_thai',
                's.ngay_bat_dau',
                's.ngay_ket_thuc',
                's.created_at',
                'p.ten AS program_name',
                DB::raw('COALESCE(qc.total_questions, 0) AS so_cau'),
                DB::raw('COALESCE(rc.total_responses, 0) AS so_phanhoi'),
            ]);

        if (!empty($search)) {
            $kw = '%' . trim($search) . '%';
            $q->where(function ($sub) use ($kw) {
                $sub->where('s.ten', 'LIKE', $kw)
                    ->orWhere('s.mo_ta', 'LIKE', $kw)
                    ->orWhere('p.ten', 'LIKE', $kw);
            });
        }

        if ('program' === ($filters['scope'] ?? null)) {
            $q->whereNotNull('s.program_id');
        } elseif ('general' === ($filters['scope'] ?? null)) {
            $q->whereNull('s.program_id');
        }

        if (!empty($filters['status'])) {
            $q->where('s.trang_thai', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $q->whereDate('s.created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $q->whereDate('s.created_at', '<=', $filters['date_to']);
        }

        return $q->orderByDesc('s.created_at');
    }

    /**
     * Get summary stats for survey results dashboard.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSurveyStats(array $filters = []): array
    {
        $baseQuery = DB::table('table_center_survey AS s')
            ->leftJoin('table_center_program AS p', 'p.id', '=', 's.program_id')
            ->whereNull('s.center_lhp_id');

        $search = $filters['search'] ?? $filters['q'] ?? null;

        if (!empty($search)) {
            $kw = '%' . trim($search) . '%';
            $baseQuery->where(function ($sub) use ($kw) {
                $sub->where('s.ten', 'LIKE', $kw)
                    ->orWhere('s.mo_ta', 'LIKE', $kw)
                    ->orWhere('p.ten', 'LIKE', $kw);
            });
        }

        if ('program' === ($filters['scope'] ?? null)) {
            $baseQuery->whereNotNull('s.program_id');
        } elseif ('general' === ($filters['scope'] ?? null)) {
            $baseQuery->whereNull('s.program_id');
        }

        if (!empty($filters['date_from'])) {
            $baseQuery->whereDate('s.created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $baseQuery->whereDate('s.created_at', '<=', $filters['date_to']);
        }

        $allMatchingSurveys = (clone $baseQuery)->pluck('s.id');

        $totalSurveys = count($allMatchingSurveys);
        $activeSurveys = (clone $baseQuery)->where('s.trang_thai', CenterSurveyConstants::STATUS_ACTIVE)->count();
        $draftSurveys = (clone $baseQuery)->where('s.trang_thai', CenterSurveyConstants::STATUS_DRAFT)->count();
        $closedSurveys = (clone $baseQuery)->where('s.trang_thai', CenterSurveyConstants::STATUS_CLOSED)->count();

        $totalQuestions = 0;
        $totalResponses = 0;

        if ($totalSurveys > 0) {
            $totalQuestions = DB::table('table_center_survey_question')
                ->whereIn('survey_id', $allMatchingSurveys)
                ->count();

            $totalResponses = DB::table('table_center_survey_response')
                ->whereIn('survey_id', $allMatchingSurveys)
                ->distinct('masv')
                ->count('masv');
        }

        return [
            'total_surveys' => $totalSurveys,
            'active_surveys' => $activeSurveys,
            'draft_surveys' => $draftSurveys,
            'closed_surveys' => $closedSurveys,
            'total_questions' => $totalQuestions,
            'total_responses' => $totalResponses,
        ];
    }

    /**
     * Get dashboard mock-exam overview metrics and JLPT level counts.
     *
     * @param string|null $from
     * @param string|null $to
     * @param string $siteCode
     *
     * @return array
     */
    public function getDashboardMockExamOverviewMetrics(?string $from, ?string $to, string $siteCode = ''): array
    {
        $participantKeyExpr = $this->mockExamParticipantKeyExpression('a');

        $participantQuery = DB::table('table_center_exam_attempt AS a')
            ->join('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->where('e.exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST);
        $this->applyDateRange($participantQuery, $from, $to, 'a.created_at');
        $this->applyMockExamSiteFilter($participantQuery, $siteCode);
        $participantsCount = (int)$participantQuery->count(DB::raw("DISTINCT {$participantKeyExpr}"));

        $submittedQuery = DB::table('table_center_exam_attempt AS a')
            ->join('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->where('e.exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST)
            ->whereIn('a.status', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES);
        $this->applyDateRange($submittedQuery, $from, $to, 'a.created_at');
        $this->applyMockExamSiteFilter($submittedQuery, $siteCode);
        $submissionsCount = (int)$submittedQuery->count();

        $jlptUpperList = implode(',', array_map(fn ($c) => "'" . strtoupper($c) . "'", BaoCaoConstants::MOCK_EXAM_LEVEL_CODES));

        $levelQuery = DB::table('table_center_exam_attempt AS a')
            ->join('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->where('e.exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST)
            ->whereIn('a.status', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES)
            ->whereRaw("UPPER(e.level_code) IN ({$jlptUpperList})")
            ->select(DB::raw('UPPER(e.level_code) AS level_code_upper'), DB::raw('COUNT(*) AS total'))
            ->groupBy(DB::raw('UPPER(e.level_code)'));
        $this->applyDateRange($levelQuery, $from, $to, 'a.created_at');
        $this->applyMockExamSiteFilter($levelQuery, $siteCode);

        $rawLevelCounts = $levelQuery
            ->pluck('total', 'level_code_upper')
            ->map(fn ($count) => (int)$count)
            ->toArray();

        $levelCounts = [];

        foreach (BaoCaoConstants::MOCK_EXAM_LEVEL_CODES as $levelCode) {
            $levelCounts[$levelCode] = (int)($rawLevelCounts[strtoupper($levelCode)] ?? 0);
        }

        return [
            BaoCaoConstants::DASHBOARD_MOCK_EXAM_PARTICIPANTS_COUNT => $participantsCount,
            BaoCaoConstants::DASHBOARD_MOCK_EXAM_SUBMISSIONS_COUNT => $submissionsCount,
            BaoCaoConstants::DASHBOARD_MOCK_EXAM_LEVEL_COUNTS => $levelCounts,
        ];
    }

    /**
     * Get dashboard homework overview metrics.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function getDashboardHomeworkOverviewMetrics(?string $from, ?string $to): array
    {
        $assignedQuery = DB::table('table_center_bai_tap AS bt')
            ->where(function (Builder $query) {
                $query->whereNull('bt.trang_thai')
                    ->orWhere('bt.trang_thai', '!=', BaoCaoConstants::HOMEWORK_STATUS_DRAFT);
            });
        $this->applyDateRange($assignedQuery, $from, $to, 'bt.created_at');
        $assignedCount = (int)$assignedQuery->count();

        $assignedStudentsQuery = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->whereExists(function (Builder $sub) use ($from, $to) {
                $sub->select(DB::raw(1))
                    ->from('table_center_bai_tap AS bt')
                    ->where(function (Builder $statusQuery) {
                        $statusQuery->whereNull('bt.trang_thai')
                            ->orWhere('bt.trang_thai', '!=', BaoCaoConstants::HOMEWORK_STATUS_DRAFT);
                    })
                    ->where(function (Builder $scopeQuery) {
                        $scopeQuery->whereColumn('bt.center_lhp_id', 'sl.center_lhp_id')
                            ->orWhere(function (Builder $programScope) {
                                $programScope->whereNull('bt.center_lhp_id')
                                    ->whereNotNull('bt.program_id')
                                    ->whereRaw('bt.program_id = COALESCE(l.program_id, kh.program_id)');
                            });
                    });

                if ($from) {
                    $sub->whereDate('bt.created_at', '>=', $from);
                }

                if ($to) {
                    $sub->whereDate('bt.created_at', '<=', $to);
                }
            });
        $assignedStudentsCount = (int)$assignedStudentsQuery->distinct('sl.masv')->count('sl.masv');

        $doneStudentsQuery = DB::table('table_center_bai_tap_nop AS n')
            ->join('table_center_bai_tap AS bt', 'n.bai_tap_id', '=', 'bt.id')
            ->where(function (Builder $statusQuery) {
                $statusQuery->whereNull('bt.trang_thai')
                    ->orWhere('bt.trang_thai', '!=', BaoCaoConstants::HOMEWORK_STATUS_DRAFT);
            });
        $this->applyDateRange($doneStudentsQuery, $from, $to, 'bt.created_at');
        $doneStudentsCount = (int)$doneStudentsQuery->distinct('n.masv')->count('n.masv');

        $submissionsQuery = DB::table('table_center_bai_tap_nop AS n')
            ->join('table_center_bai_tap AS bt', 'n.bai_tap_id', '=', 'bt.id')
            ->where(function (Builder $query) {
                $query->whereNull('bt.trang_thai')
                    ->orWhere('bt.trang_thai', '!=', BaoCaoConstants::HOMEWORK_STATUS_DRAFT);
            });
        $this->applyDateRange($submissionsQuery, $from, $to, 'n.created_at');
        $submissionsCount = (int)$submissionsQuery->count();

        if ($assignedStudentsCount < $doneStudentsCount) {
            $assignedStudentsCount = $doneStudentsCount;
        }

        return [
            BaoCaoConstants::DASHBOARD_HOMEWORK_ASSIGNED_COUNT => $assignedCount,
            BaoCaoConstants::DASHBOARD_HOMEWORK_DONE_STUDENTS_COUNT => $doneStudentsCount,
            BaoCaoConstants::DASHBOARD_HOMEWORK_ASSIGNED_STUDENTS_COUNT => $assignedStudentsCount,
            BaoCaoConstants::DASHBOARD_HOMEWORK_SUBMISSIONS_COUNT => $submissionsCount,
        ];
    }

    /**
    /**
     * Get aggregated user accounts statistics with server-side pagination for timeline table.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getUserAccountsStats(array $filters): array
    {
        try {
            $period = $filters['period'] ?? BaoCaoConstants::USER_ACCOUNTS_DEFAULT_PERIOD;

            if (!in_array($period, BaoCaoConstants::USER_ACCOUNTS_ALLOWED_PERIODS, true)) {
                $period = BaoCaoConstants::USER_ACCOUNTS_DEFAULT_PERIOD;
            }

            $sv = DB::table('table_sinhvien')
                ->where('is_center', 1)
                ->select(
                    'id',
                    'created_at',
                    DB::raw("'student' AS user_type"),
                    DB::raw('IF(deleted_at IS NOT NULL OR COALESCE(is_activated, 0) = 0, 1, 0) AS is_inactive')
                );
            $gv = DB::table('table_giangvien')
                ->where('is_center', 1)
                ->select(
                    'id',
                    'created_at',
                    DB::raw("'teacher' AS user_type"),
                    DB::raw('IF(deleted_at IS NOT NULL OR COALESCE(is_activated, 0) = 0, 1, 0) AS is_inactive')
                );

            $baseQ = DB::query()->fromSub($sv->unionAll($gv), 'u');

            $totalAccounts = (int)(clone $baseQ)->count();
            $totalActive = (int)(clone $baseQ)->where('is_inactive', 0)->count();
            $totalInactive = $totalAccounts - $totalActive;
            $totalStudents = (int)(clone $baseQ)->where('user_type', 'student')->count();
            $totalTeachers = (int)(clone $baseQ)->where('user_type', 'teacher')->count();
            $baseTotalQ = (clone $baseQ)->whereNotNull('created_at');

            if (!empty($filters['from'])) {
                $baseTotalQ->whereDate('created_at', '<', $filters['from']);
            }

            $baseTotalCount = !empty($filters['from']) ? (int)$baseTotalQ->count() : 0;
            $q = (clone $baseQ)->whereNotNull('created_at');

            if (!empty($filters['from'])) {
                $q->whereDate('created_at', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $q->whereDate('created_at', '<=', $filters['to']);
            }

            $format = BaoCaoConstants::PERIOD_SQL_FORMATS[$period] ?? '%Y-%m';

            $periodData = $q->select(
                DB::raw("DATE_FORMAT(created_at, '{$format}') as period_label"),
                DB::raw('COUNT(*) as new_count'),
                DB::raw('CAST(SUM(is_inactive) AS UNSIGNED) as inactive_count')
            )
            ->groupBy('period_label')
            ->orderBy('period_label', 'asc')
            ->get();

            $runningTotal = $baseTotalCount;
            $items = [];

            foreach ($periodData as $row) {
                $runningTotal += (int)$row->new_count;
                $row->cumulative_total = $runningTotal;
                $row->deleted_count = $row->inactive_count;
                $items[] = $row;
            }

            $totalNew = (int)collect($items)->sum('new_count');
            $chartLabels = collect($items)->pluck('period_label')->toArray();
            $chartDataArr = collect($items)->pluck('cumulative_total')->toArray();
            $chartNewData = collect($items)->pluck('new_count')->map(fn ($value): int => (int)$value)->toArray();
            $reversedItems = collect($items)->reverse()->values();

            $page = max(1, (int)($filters['page'] ?? 1));
            $perPage = BaoCaoConstants::USER_ACCOUNTS_PER_PAGE;
            $totalItems = $reversedItems->count();
            $pagedSlice = $reversedItems->slice(($page - 1) * $perPage, $perPage)->values();

            $tablePaginator = new LengthAwarePaginator(
                $pagedSlice,
                $totalItems,
                $perPage,
                $page,
                [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ]
            );

            $periodOptions = [
                ['value' => 'day', 'label' => 'Ngày', 'title' => 'Nhóm theo Ngày', 'attributes' => []],
                ['value' => 'week', 'label' => 'Tuần', 'title' => 'Nhóm theo Tuần', 'attributes' => []],
                ['value' => 'month', 'label' => 'Tháng', 'title' => 'Nhóm theo Tháng', 'attributes' => []],
                ['value' => 'year', 'label' => 'Năm', 'title' => 'Nhóm theo Năm', 'attributes' => []],
            ];

            $labels = [
                'title' => BaoCaoConstants::USER_ACCOUNTS_TITLE,
                'subtitle' => BaoCaoConstants::USER_ACCOUNTS_SUBTITLE,
                'total' => BaoCaoConstants::USER_ACCOUNTS_STAT_TOTAL_LABEL,
                'new' => BaoCaoConstants::USER_ACCOUNTS_STAT_NEW_LABEL,
                'deleted' => BaoCaoConstants::USER_ACCOUNTS_STAT_INACTIVE_LABEL,
                'active' => BaoCaoConstants::USER_ACCOUNTS_STAT_ACTIVE_LABEL,
                'inactive' => BaoCaoConstants::USER_ACCOUNTS_STAT_INACTIVE_LABEL,
                'chart_title' => BaoCaoConstants::USER_ACCOUNTS_CHART_TITLE,
                'table_title' => BaoCaoConstants::USER_ACCOUNTS_TABLE_TITLE,
            ];

            $uiMessages = [
                'empty' => BaoCaoConstants::USER_ACCOUNTS_EMPTY_MESSAGE,
                'error' => BaoCaoConstants::USER_ACCOUNTS_ERROR_MESSAGE,
            ];

            return [
                'summary' => [
                    'total' => $totalAccounts,
                    'total_active' => $totalActive,
                    'total_new' => $totalNew,
                    'total_inactive' => $totalInactive,
                    'total_deleted' => $totalInactive,
                    'total_students' => $totalStudents,
                    'total_teachers' => $totalTeachers,
                ],
                'chart' => [
                    'labels' => $chartLabels,
                    'data' => $chartDataArr,
                    'new_data' => $chartNewData,
                ],
                'table' => $tablePaginator,
                'exportRows' => collect($items),
                'periodOptions' => $periodOptions,
                'labels' => $labels,
                'uiMessages' => $uiMessages,
            ];
        } catch (Exception $e) {
            Log::error('Error fetching user accounts stats: ' . $e->getMessage(), [
                'exception' => $e,
                'filters' => $filters,
            ]);

            return [
                'summary' => [
                    'total' => 0,
                    'total_active' => 0,
                    'total_new' => 0,
                    'total_inactive' => 0,
                    'total_deleted' => 0,
                    'total_students' => 0,
                    'total_teachers' => 0,
                ],
                'chart' => ['labels' => [], 'data' => [], 'new_data' => []],
                'table' => new LengthAwarePaginator(
                    collect(),
                    0,
                    BaoCaoConstants::USER_ACCOUNTS_PER_PAGE,
                    1,
                    ['path' => request()->url(), 'query' => request()->query()]
                ),
                'exportRows' => collect(),
                'periodOptions' => [
                    ['value' => 'day', 'label' => 'Ngày', 'title' => 'Nhóm theo Ngày', 'attributes' => []],
                    ['value' => 'week', 'label' => 'Tuần', 'title' => 'Nhóm theo Tuần', 'attributes' => []],
                    ['value' => 'month', 'label' => 'Tháng', 'title' => 'Nhóm theo Tháng', 'attributes' => []],
                    ['value' => 'year', 'label' => 'Năm', 'title' => 'Nhóm theo Năm', 'attributes' => []],
                ],
                'labels' => [
                    'title' => BaoCaoConstants::USER_ACCOUNTS_TITLE,
                    'subtitle' => BaoCaoConstants::USER_ACCOUNTS_SUBTITLE,
                    'total' => BaoCaoConstants::USER_ACCOUNTS_STAT_TOTAL_LABEL,
                    'new' => BaoCaoConstants::USER_ACCOUNTS_STAT_NEW_LABEL,
                    'active' => BaoCaoConstants::USER_ACCOUNTS_STAT_ACTIVE_LABEL,
                    'inactive' => BaoCaoConstants::USER_ACCOUNTS_STAT_INACTIVE_LABEL,
                    'chart_title' => BaoCaoConstants::USER_ACCOUNTS_CHART_TITLE,
                    'table_title' => BaoCaoConstants::USER_ACCOUNTS_TABLE_TITLE,
                ],
                'uiMessages' => [
                    'empty' => BaoCaoConstants::USER_ACCOUNTS_EMPTY_MESSAGE,
                    'error' => BaoCaoConstants::USER_ACCOUNTS_ERROR_MESSAGE,
                ],
            ];
        }
    }

    /**
     * Get filtered and paginated AI alerts data with overall stats.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getAiAlertsData(array $filters): array
    {
        try {
            $query = DB::table('table_center_ai_alerts');

            if (!empty($filters['severity']) && 'all' !== $filters['severity']) {
                $query->where('severity', $filters['severity']);
            }

            if (!empty($filters['alert_type']) && 'all' !== $filters['alert_type']) {
                $query->where('alert_type', $filters['alert_type']);
            }

            if (!empty($filters['status']) && 'all' !== $filters['status']) {
                switch ($filters['status']) {
                    case BaoCaoConstants::AI_STATUS_UNRESOLVED:
                        $query->where('is_resolved', false);
                        break;
                    case BaoCaoConstants::AI_STATUS_RESOLVED:
                        $query->where('is_resolved', true);
                        break;
                    case BaoCaoConstants::AI_STATUS_UNREAD:
                        $query->where('is_read', false);
                        break;
                    case BaoCaoConstants::AI_STATUS_READ:
                        $query->where('is_read', true);
                        break;
                }
            }

            if (!empty($filters['from'])) {
                $query->whereDate('created_at', '>=', $filters['from']);
            }

            if (!empty($filters['to'])) {
                $query->whereDate('created_at', '<=', $filters['to']);
            }

            if (!empty($filters['search'])) {
                $search = $filters['search'];
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('title', 'LIKE', "%{$search}%")
                        ->orWhere('description', 'LIKE', "%{$search}%")
                        ->orWhere('target_id', 'LIKE', "%{$search}%");
                });
            }

            $statsQuery = clone $query;
            $rawStats = $statsQuery->select(
                DB::raw('COUNT(*) as total_count'),
                DB::raw('SUM(CASE WHEN severity = "critical" THEN 1 ELSE 0 END) as critical_count'),
                DB::raw('SUM(CASE WHEN severity = "warning" THEN 1 ELSE 0 END) as warning_count'),
                DB::raw('SUM(CASE WHEN severity = "info" THEN 1 ELSE 0 END) as info_count'),
                DB::raw('SUM(CASE WHEN is_resolved = 0 THEN 1 ELSE 0 END) as unresolved_count')
            )->first();

            $stats = [
                'critical' => (int)($rawStats->critical_count ?? 0),
                'warning' => (int)($rawStats->warning_count ?? 0),
                'info' => (int)($rawStats->info_count ?? 0),
                'unresolved' => (int)($rawStats->unresolved_count ?? 0),
                'total' => (int)($rawStats->total_count ?? 0),
            ];

            $perPage = BaoCaoConstants::AI_INSIGHTS_PER_PAGE;
            $alerts = $query->orderByDesc('created_at')
                ->orderByDesc('id')
                ->paginate($perPage)
                ->appends($filters);

            $alerts->getCollection()->transform(function ($alert) {
                if (!empty($alert->data_snapshot) && is_string($alert->data_snapshot)) {
                    $decoded = json_decode($alert->data_snapshot, true);
                    $alert->parsed_snapshot = is_array($decoded) ? $decoded : [];
                } else {
                    $alert->parsed_snapshot = is_array($alert->data_snapshot) ? $alert->data_snapshot : [];
                }

                $alert->severity_label = BaoCaoConstants::AI_SEVERITY_LABELS[$alert->severity] ?? strtoupper($alert->severity);
                $alert->severity_badge = BaoCaoConstants::AI_SEVERITY_BADGES[$alert->severity] ?? 'rpt-badge-blue';
                $alert->type_label = BaoCaoConstants::AI_ALERT_TYPE_LABELS[$alert->alert_type] ?? str_replace('_', ' ', $alert->alert_type);

                return $alert;
            });

            $severityOptions = [
                ['value' => 'all', 'label' => 'Tất cả mức độ', 'title' => 'Tất cả mức độ', 'attributes' => []],
                ['value' => 'critical', 'label' => 'Nghiêm trọng', 'title' => 'Nghiêm trọng', 'attributes' => []],
                ['value' => 'warning', 'label' => 'Cảnh báo', 'title' => 'Cảnh báo', 'attributes' => []],
                ['value' => 'info', 'label' => 'Thông tin', 'title' => 'Thông tin', 'attributes' => []],
            ];

            $alertTypeOptions = [
                ['value' => 'all', 'label' => 'Tất cả loại cảnh báo', 'title' => 'Tất cả loại cảnh báo', 'attributes' => []],
            ];

            foreach (BaoCaoConstants::AI_ALERT_TYPE_LABELS as $typeKey => $typeLabel) {
                $alertTypeOptions[] = [
                    'value' => $typeKey,
                    'label' => $typeLabel,
                    'title' => $typeLabel,
                    'attributes' => [],
                ];
            }

            $statusOptions = [
                ['value' => 'all', 'label' => 'Tất cả trạng thái', 'title' => 'Tất cả trạng thái', 'attributes' => []],
                ['value' => 'unresolved', 'label' => 'Chờ xử lý', 'title' => 'Chờ xử lý', 'attributes' => []],
                ['value' => 'resolved', 'label' => 'Đã xử lý', 'title' => 'Đã xử lý', 'attributes' => []],
                ['value' => 'unread', 'label' => 'Chưa đọc', 'title' => 'Chưa đọc', 'attributes' => []],
            ];

            $labels = [
                'critical' => BaoCaoConstants::AI_INSIGHTS_STAT_CRITICAL,
                'warning' => BaoCaoConstants::AI_INSIGHTS_STAT_WARNING,
                'info' => BaoCaoConstants::AI_INSIGHTS_STAT_INFO,
                'unresolved' => BaoCaoConstants::AI_INSIGHTS_STAT_UNRESOLVED,
            ];

            $uiMessages = [
                'empty' => BaoCaoConstants::AI_INSIGHTS_EMPTY_MESSAGE,
                'error' => BaoCaoConstants::AI_INSIGHTS_ERROR_MESSAGE,
            ];

            return [
                'stats' => $stats,
                'alerts' => $alerts,
                'filters' => $filters,
                'severityOptions' => $severityOptions,
                'alertTypeOptions' => $alertTypeOptions,
                'statusOptions' => $statusOptions,
                'labels' => $labels,
                'uiMessages' => $uiMessages,
            ];
        } catch (Exception $e) {
            Log::error('Error fetching AI insights report data: ' . $e->getMessage(), [
                'exception' => $e,
                'filters' => $filters,
            ]);

            throw $e;
        }
    }

    /**
     * Update AI alert status (mark read/unread, resolve/reopen).
     *
     * @param int $id
     * @param string $action
     *
     * @return bool
     */
    public function updateAiAlertStatus(int $id, string $action): bool
    {
        $updateData = ['updated_at' => now()];

        switch ($action) {
            case 'mark_read':
                $updateData['is_read'] = true;
                break;
            case 'mark_unread':
                $updateData['is_read'] = false;
                break;
            case 'resolve':
                $updateData['is_resolved'] = true;
                $updateData['is_read'] = true;
                break;
            case 'reopen':
                $updateData['is_resolved'] = false;
                break;
            default:
                return false;
        }

        return DB::table('table_center_ai_alerts')
            ->where('id', $id)
            ->update($updateData) > 0;
    }

    /**
     * Apply optional date range to a query.
     *
     * @param Builder $query
     * @param string|null $from
     * @param string|null $to
     * @param string $column
     *
     * @return void
     */
    private function applyDateRange(Builder $query, ?string $from, ?string $to, string $column = 'created_at'): void
    {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }

        if ($to) {
            $query->whereDate($column, '<=', $to);
        }
    }

    /**
     * Limit mock-exam attempts to one site, counting attempts without a site as the default site.
     *
     * @param Builder $query
     * @param string $siteCode
     *
     * @return void
     */
    private function applyMockExamSiteFilter(Builder $query, string $siteCode): void
    {
        if ('' === $siteCode) {
            return;
        }

        $query->where(function (Builder $builder) use ($siteCode): void {
            $builder->where('a.site_code', $siteCode);

            if (config('center_brand.default_site') === $siteCode) {
                $builder->orWhereNull('a.site_code');
            }
        });
    }

    /**
     * Build mock exam participant key expression.
     *
     * @param string $attemptAlias
     *
     * @return string
     */
    private function mockExamParticipantKeyExpression(string $attemptAlias): string
    {
        $participantTypeExpr = "CASE WHEN ({$attemptAlias}.participant_type = 'guest' OR ({$attemptAlias}.participant_type IS NULL AND {$attemptAlias}.lead_id IS NOT NULL)) THEN 'guest' ELSE 'student' END";

        return "CASE WHEN {$participantTypeExpr} = 'guest' THEN CONCAT('guest-', COALESCE({$attemptAlias}.lead_id, 0)) ELSE CONCAT('student-', COALESCE({$attemptAlias}.masv, '')) END";
    }
}
