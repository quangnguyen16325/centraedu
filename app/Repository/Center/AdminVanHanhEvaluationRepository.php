<?php

namespace App\Repository\Center;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\SessionEvaluationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator as FeedbackPaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminVanHanhEvaluationRepository
{
    /**
     * Get classes that have student evaluations.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getStudentEvaluationClassPage(array $filters): LengthAwarePaginator
    {
        $evaluationStats = $this->buildStudentEvaluationClassStatsQuery();
        $query = DB::table('table_center_lophocphan AS class')
            ->joinSub($evaluationStats, 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->whereNull('class.deleted_at')
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
                'evaluation_stats.evaluation_count',
                'evaluation_stats.reviewed_session_count',
                'evaluation_stats.average_score',
                'evaluation_stats.latest_evaluation_at',
            ]);

        if (!empty($filters['search'])) {
            $keyword = '%' . $filters['search'] . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('class.ten_lop', 'LIKE', $keyword)
                    ->orWhere('class.ma_lop', 'LIKE', $keyword);
            });
        }

        switch ($filters['sort'] ?? CenterClassEvaluationConstants::SORT_LATEST) {
            case CenterClassEvaluationConstants::SORT_OLDEST:
                $query->orderByRaw('evaluation_stats.latest_evaluation_at IS NULL')
                    ->orderBy('evaluation_stats.latest_evaluation_at')
                    ->orderBy('class.id');
                break;
            case CenterClassEvaluationConstants::SORT_HIGHEST:
                $query->orderByRaw('evaluation_stats.average_score IS NULL')
                    ->orderByDesc('evaluation_stats.average_score')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at');
                break;
            case CenterClassEvaluationConstants::SORT_LOWEST:
                $query->orderByRaw('evaluation_stats.average_score IS NULL')
                    ->orderBy('evaluation_stats.average_score')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at');
                break;
            default:
                $query->orderByDesc('evaluation_stats.latest_evaluation_at')->orderByDesc('class.id');
        }

        return $query->paginate(CenterClassEvaluationConstants::CLASS_PAGE_SIZE)->withQueryString();
    }

    /**
     * Get student evaluation overview statistics.
     *
     * @return object
     */
    public function getStudentEvaluationStatistics(): object
    {
        return DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'evaluation.center_lhp_id')
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereNull('class.deleted_at')
            ->selectRaw('COUNT(DISTINCT evaluation.center_lhp_id) AS class_count')
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw('COUNT(DISTINCT evaluation.lich_day_id) + COUNT(DISTINCT evaluation.online_session_id) AS reviewed_session_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->first();
    }

    /**
     * Find one class with student evaluations.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findStudentEvaluationClass(int $classId): ?object
    {
        return DB::table('table_center_lophocphan AS class')
            ->leftJoinSub($this->buildStudentEvaluationClassStatsQuery(), 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->first([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
                'evaluation_stats.evaluation_count',
                'evaluation_stats.reviewed_session_count',
                'evaluation_stats.average_score',
                'evaluation_stats.latest_evaluation_at',
            ]);
    }

    /**
     * Fetch bounded feedback pages for all displayed lessons in two queries.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $requestedPages
     *
     * @return array
     */
    public function getStudentEvaluationSessionPages(int $classId, Collection $sessions, array $requestedPages): array
    {
        $base = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.center_lhp_id', $classId)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->where(function (Builder $query) use ($sessions): void {
                $query->whereIn('evaluation.online_session_id', $sessions->where('learning_mode', CenterLearningModeConstants::ONLINE_MODE)->pluck('id'))
                    ->orWhere(function (Builder $offline) use ($sessions): void {
                        $offline->whereNull('evaluation.online_session_id')
                            ->whereIn('evaluation.lich_day_id', $sessions->where('learning_mode', CenterLearningModeConstants::OFFLINE_MODE)->pluck('id'));
                    });
            });
        $stats = (clone $base)->select(['evaluation.online_session_id', 'evaluation.lich_day_id'])
            ->selectRaw('COUNT(*) AS evaluation_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->groupBy('evaluation.online_session_id', 'evaluation.lich_day_id')->get()
            ->keyBy(fn (object $row): string => $row->online_session_id
                ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
                : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id);
        $ranked = $base->select([
            'evaluation.id', 'evaluation.online_session_id', 'evaluation.lich_day_id',
            'evaluation.email_or_masv', 'evaluation.diem_so', 'evaluation.nhan_xet', 'evaluation.gop_y', 'evaluation.created_at',
        ])->selectRaw('ROW_NUMBER() OVER (PARTITION BY evaluation.online_session_id, evaluation.lich_day_id ORDER BY evaluation.created_at DESC, evaluation.id DESC) AS feedback_rank');
        $pageSize = SessionEvaluationConstants::FEEDBACK_PAGE_SIZE;
        $pages = $stats->map(fn (object $row, string $key): int => min(
            max(1, (int)($requestedPages[$key] ?? 1)),
            max(1, (int)ceil($row->evaluation_count / $pageSize))
        ));
        $items = DB::query()->fromSub($ranked, 'feedback')
            ->where(function (Builder $query) use ($stats, $pages, $pageSize): void {
                $query->whereRaw('1 = 0');

                foreach ($stats as $key => $row) {
                    $query->orWhere(function (Builder $lesson) use ($row, $pages, $pageSize, $key): void {
                        $lesson->where('feedback.online_session_id', $row->online_session_id)
                            ->where('feedback.lich_day_id', $row->lich_day_id)
                            ->whereBetween('feedback.feedback_rank', [($pages[$key] - 1) * $pageSize + 1, $pages[$key] * $pageSize]);
                    });
                }
            })->orderBy('feedback.feedback_rank')->get([
                'feedback.id', 'feedback.online_session_id', 'feedback.lich_day_id', 'feedback.email_or_masv',
                'feedback.diem_so', 'feedback.nhan_xet', 'feedback.gop_y', 'feedback.created_at',
            ])->groupBy(fn (object $row): string => $row->online_session_id
                ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
                : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id);
        $paginators = $sessions->mapWithKeys(function (object $session) use ($items, $stats, $pages, $pageSize): array {
            $key = $session->learning_mode . ':' . $session->id;
            $paginator = new FeedbackPaginator($items->get($key, collect()), $stats->get($key)->evaluation_count ?? 0, $pageSize, $pages->get($key, 1), [
                'path' => FeedbackPaginator::resolveCurrentPath(),
                'pageName' => 'feedback_pages[' . $key . ']',
            ]);
            $paginator->fragment('session-' . $key);

            return [$key => $paginator];
        });

        return ['paginators' => $paginators, 'stats' => $stats];
    }

    /**
     * Get student evaluations that no longer reference a class session.
     *
     * @param int $classId
     * @param int $page
     *
     * @return array
     */
    public function getUnlinkedStudentEvaluations(int $classId, int $page = 1): array
    {
        $query = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.center_lhp_id', $classId)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereNull('evaluation.lich_day_id')
            ->whereNull('evaluation.online_session_id');

        $total = (clone $query)->count();
        $size = SessionEvaluationConstants::FEEDBACK_PAGE_SIZE;
        $page = min(max(1, $page), max(1, (int)ceil($total / $size)));
        $items = $query
            ->orderByDesc('evaluation.created_at')->orderByDesc('evaluation.id')
            ->offset(($page - 1) * $size)->limit($size)
            ->get([
                'evaluation.id',
                'evaluation.lich_day_id',
                'evaluation.online_session_id',
                'evaluation.email_or_masv',
                'evaluation.diem_so',
                'evaluation.nhan_xet',
                'evaluation.gop_y',
                'evaluation.created_at',
            ]);
        $paginator = new FeedbackPaginator($items, $total, $size, $page, [
            'path' => FeedbackPaginator::resolveCurrentPath(), 'pageName' => 'unlinked_page',
        ]);
        $paginator->fragment('unlinked-feedback');

        return ['total' => $total, 'items' => $paginator];
    }

    /**
     * Get student identities by code or email.
     *
     * @param Collection $identifiers
     *
     * @return Collection
     */
    public function getStudentsByEvaluationIdentifiers(Collection $identifiers): Collection
    {
        $identifiers = $identifiers
            ->filter()
            ->map(fn ($identifier): string => trim((string)$identifier))
            ->unique()
            ->values();

        if ($identifiers->isEmpty()) {
            return collect();
        }

        return DB::table('table_sinhvien')
            ->where(function (Builder $query) use ($identifiers): void {
                $query->whereIn('masv', $identifiers->all())
                    ->orWhereIn('email', $identifiers->all());
            })
            ->get(['masv', 'email', 'hodem', 'ten']);
    }

    /**
     * Get classes assigned to teachers with evaluation statistics.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getTeacherEvaluationClassPage(array $filters): LengthAwarePaginator
    {
        $evaluationStats = $this->buildTeacherEvaluationClassStatsQuery();
        $query = DB::table('table_center_lophocphan AS class')
            ->leftJoinSub($evaluationStats, 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->whereNull('class.deleted_at')
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
            ])
            ->selectRaw('COALESCE(evaluation_stats.evaluation_count, 0) AS evaluation_count')
            ->selectRaw('COALESCE(evaluation_stats.reviewed_session_count, 0) AS reviewed_session_count')
            ->selectRaw('evaluation_stats.average_score')
            ->selectRaw('evaluation_stats.latest_evaluation_at');
        $this->applyClassHasTeacher($query, 'evaluation_stats');

        if (!empty($filters['search'])) {
            $keyword = '%' . $filters['search'] . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('class.ten_lop', 'LIKE', $keyword)
                    ->orWhere('class.ma_lop', 'LIKE', $keyword);
            });
        }

        switch ($filters['sort'] ?? CenterClassEvaluationConstants::SORT_LATEST) {
            case CenterClassEvaluationConstants::SORT_OLDEST:
                $query->orderByRaw('evaluation_stats.latest_evaluation_at IS NULL')
                    ->orderBy('evaluation_stats.latest_evaluation_at')
                    ->orderBy('class.id');
                break;
            case CenterClassEvaluationConstants::SORT_HIGHEST:
                $query->orderByRaw('evaluation_stats.average_score IS NULL')
                    ->orderByDesc('evaluation_stats.average_score')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at');
                break;
            case CenterClassEvaluationConstants::SORT_LOWEST:
                $query->orderByRaw('evaluation_stats.average_score IS NULL')
                    ->orderBy('evaluation_stats.average_score')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at');
                break;
            default:
                $query->orderByRaw('evaluation_stats.latest_evaluation_at IS NULL')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at')
                    ->orderByDesc('class.id');
        }

        return $query->paginate(CenterClassEvaluationConstants::CLASS_PAGE_SIZE)->withQueryString();
    }

    /**
     * Get teacher evaluation overview statistics.
     *
     * @return object
     */
    public function getTeacherEvaluationStatistics(): object
    {
        $statistics = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'evaluation.center_lhp_id')
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_TEACHER)
            ->whereNull('class.deleted_at')
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw('COUNT(DISTINCT evaluation.lich_day_id) + COUNT(DISTINCT evaluation.online_session_id) AS reviewed_session_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->first();
        $classQuery = DB::table('table_center_lophocphan AS class')
            ->leftJoinSub($this->buildTeacherEvaluationClassStatsQuery(), 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->whereNull('class.deleted_at');
        $this->applyClassHasTeacher($classQuery, 'evaluation_stats');
        $statistics->class_count = $classQuery->count();

        return $statistics;
    }

    /**
     * Find one class assigned to at least one teacher.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findTeacherEvaluationClass(int $classId): ?object
    {
        $query = DB::table('table_center_lophocphan AS class')
            ->leftJoinSub($this->buildTeacherEvaluationClassStatsQuery(), 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
            ])
            ->selectRaw('COALESCE(evaluation_stats.evaluation_count, 0) AS evaluation_count')
            ->selectRaw('COALESCE(evaluation_stats.reviewed_session_count, 0) AS reviewed_session_count')
            ->selectRaw('evaluation_stats.average_score')
            ->selectRaw('evaluation_stats.latest_evaluation_at');
        $this->applyClassHasTeacher($query, 'evaluation_stats');

        return $query->first();
    }

    /**
     * Fetch bounded teacher feedback pages for displayed sessions.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $requestedPages
     *
     * @return array
     */
    public function getTeacherEvaluationSessionPages(int $classId, Collection $sessions, array $requestedPages): array
    {
        $base = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.center_lhp_id', $classId)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_TEACHER)
            ->where(function (Builder $query) use ($sessions): void {
                $query->whereIn('evaluation.online_session_id', $sessions->where('learning_mode', CenterLearningModeConstants::ONLINE_MODE)->pluck('id'))
                    ->orWhere(function (Builder $offline) use ($sessions): void {
                        $offline->whereNull('evaluation.online_session_id')
                            ->whereIn('evaluation.lich_day_id', $sessions->where('learning_mode', CenterLearningModeConstants::OFFLINE_MODE)->pluck('id'));
                    });
            });
        $stats = (clone $base)->select(['evaluation.online_session_id', 'evaluation.lich_day_id'])
            ->selectRaw('COUNT(*) AS evaluation_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->groupBy('evaluation.online_session_id', 'evaluation.lich_day_id')->get()
            ->keyBy(fn (object $row): string => $row->online_session_id
                ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
                : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id);
        $ranked = $base->select([
            'evaluation.id', 'evaluation.online_session_id', 'evaluation.lich_day_id',
            'evaluation.email_or_masv', 'evaluation.diem_so', 'evaluation.nhan_xet', 'evaluation.gop_y', 'evaluation.created_at',
        ])->selectRaw('ROW_NUMBER() OVER (PARTITION BY evaluation.online_session_id, evaluation.lich_day_id ORDER BY evaluation.created_at DESC, evaluation.id DESC) AS feedback_rank');
        $pageSize = SessionEvaluationConstants::FEEDBACK_PAGE_SIZE;
        $pages = $stats->map(fn (object $row, string $key): int => min(
            max(1, (int)($requestedPages[$key] ?? 1)),
            max(1, (int)ceil($row->evaluation_count / $pageSize))
        ));
        $items = DB::query()->fromSub($ranked, 'feedback')
            ->where(function (Builder $query) use ($stats, $pages, $pageSize): void {
                $query->whereRaw('1 = 0');

                foreach ($stats as $key => $row) {
                    $query->orWhere(function (Builder $session) use ($row, $pages, $pageSize, $key): void {
                        $session->where('feedback.online_session_id', $row->online_session_id)
                            ->where('feedback.lich_day_id', $row->lich_day_id)
                            ->whereBetween('feedback.feedback_rank', [($pages[$key] - 1) * $pageSize + 1, $pages[$key] * $pageSize]);
                    });
                }
            })->orderBy('feedback.feedback_rank')->get([
                'feedback.id', 'feedback.online_session_id', 'feedback.lich_day_id', 'feedback.email_or_masv',
                'feedback.diem_so', 'feedback.nhan_xet', 'feedback.gop_y', 'feedback.created_at',
            ])->groupBy(fn (object $row): string => $row->online_session_id
                ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
                : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id);
        $paginators = $sessions->mapWithKeys(function (object $session) use ($items, $stats, $pages, $pageSize): array {
            $key = $session->learning_mode . ':' . $session->id;
            $paginator = new FeedbackPaginator($items->get($key, collect()), $stats->get($key)->evaluation_count ?? 0, $pageSize, $pages->get($key, 1), [
                'path' => FeedbackPaginator::resolveCurrentPath(),
                'pageName' => 'feedback_pages[' . $key . ']',
            ]);
            $paginator->fragment('session-' . $key);

            return [$key => $paginator];
        });

        return ['paginators' => $paginators, 'stats' => $stats];
    }

    /**
     * Get teacher evaluations no longer linked to a session.
     *
     * @param int $classId
     * @param int $page
     *
     * @return array
     */
    public function getUnlinkedTeacherEvaluations(int $classId, int $page = 1): array
    {
        $query = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.center_lhp_id', $classId)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_TEACHER)
            ->whereNull('evaluation.lich_day_id')
            ->whereNull('evaluation.online_session_id');
        $total = (clone $query)->count();
        $size = SessionEvaluationConstants::FEEDBACK_PAGE_SIZE;
        $page = min(max(1, $page), max(1, (int)ceil($total / $size)));
        $items = $query->orderByDesc('evaluation.created_at')->orderByDesc('evaluation.id')
            ->offset(($page - 1) * $size)->limit($size)
            ->get([
                'evaluation.id', 'evaluation.lich_day_id', 'evaluation.online_session_id',
                'evaluation.email_or_masv', 'evaluation.diem_so', 'evaluation.nhan_xet',
                'evaluation.gop_y', 'evaluation.created_at',
            ]);
        $paginator = new FeedbackPaginator($items, $total, $size, $page, [
            'path' => FeedbackPaginator::resolveCurrentPath(), 'pageName' => 'unlinked_page',
        ]);
        $paginator->fragment('unlinked-feedback');

        return ['total' => $total, 'items' => $paginator];
    }

    /**
     * Get paginated list of classes with evaluations.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getClassEvaluationPage(array $filters): LengthAwarePaginator
    {
        $doiTuong = $filters['doi_tuong'] ?? 'all';
        $evaluationStats = $this->buildClassEvaluationStatsQuery($doiTuong);
        $query = DB::table('table_center_lophocphan AS class')
            ->joinSub($evaluationStats, 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->whereNull('class.deleted_at')
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
                'evaluation_stats.evaluation_count',
                'evaluation_stats.student_evaluation_count',
                'evaluation_stats.teacher_evaluation_count',
                'evaluation_stats.reviewed_session_count',
                'evaluation_stats.average_score',
                'evaluation_stats.latest_evaluation_at',
            ]);

        if (!empty($filters['search'])) {
            $keyword = '%' . $filters['search'] . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('class.ten_lop', 'LIKE', $keyword)
                    ->orWhere('class.ma_lop', 'LIKE', $keyword);
            });
        }

        switch ($filters['sort'] ?? CenterClassEvaluationConstants::SORT_LATEST) {
            case CenterClassEvaluationConstants::SORT_OLDEST:
                $query->orderByRaw('evaluation_stats.latest_evaluation_at IS NULL')
                    ->orderBy('evaluation_stats.latest_evaluation_at')
                    ->orderBy('class.id');
                break;
            case CenterClassEvaluationConstants::SORT_HIGHEST:
                $query->orderByRaw('evaluation_stats.average_score IS NULL')
                    ->orderByDesc('evaluation_stats.average_score')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at');
                break;
            case CenterClassEvaluationConstants::SORT_LOWEST:
                $query->orderByRaw('evaluation_stats.average_score IS NULL')
                    ->orderBy('evaluation_stats.average_score')
                    ->orderByDesc('evaluation_stats.latest_evaluation_at');
                break;
            default:
                $query->orderByDesc('evaluation_stats.latest_evaluation_at')->orderByDesc('class.id');
        }

        return $query->paginate(CenterClassEvaluationConstants::CLASS_PAGE_SIZE)->withQueryString();
    }

    /**
     * Get class evaluation overview statistics.
     *
     * @param string $doiTuong
     *
     * @return object
     */
    public function getClassEvaluationStatistics(string $doiTuong = 'all'): object
    {
        $query = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'evaluation.center_lhp_id')
            ->whereNull('class.deleted_at');

        if ('all' !== $doiTuong) {
            $query->where('evaluation.nguoi_danh_gia', $doiTuong);
        }

        return $query->selectRaw('COUNT(DISTINCT evaluation.center_lhp_id) AS class_count')
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw("SUM(CASE WHEN evaluation.nguoi_danh_gia = 'hv' THEN 1 ELSE 0 END) AS student_evaluation_count")
            ->selectRaw("SUM(CASE WHEN evaluation.nguoi_danh_gia = 'gv' THEN 1 ELSE 0 END) AS teacher_evaluation_count")
            ->selectRaw('COUNT(DISTINCT evaluation.lich_day_id) + COUNT(DISTINCT evaluation.online_session_id) AS reviewed_session_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->first();
    }

    /**
     * Find one class with aggregated evaluation statistics.
     *
     * @param int $classId
     * @param string $doiTuong
     *
     * @return object|null
     */
    public function findClassEvaluation(int $classId, string $doiTuong = 'all'): ?object
    {
        return DB::table('table_center_lophocphan AS class')
            ->leftJoinSub($this->buildClassEvaluationStatsQuery($doiTuong), 'evaluation_stats', function ($join): void {
                $join->on('evaluation_stats.center_lhp_id', '=', 'class.id');
            })
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->first([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
                'evaluation_stats.evaluation_count',
                'evaluation_stats.student_evaluation_count',
                'evaluation_stats.teacher_evaluation_count',
                'evaluation_stats.reviewed_session_count',
                'evaluation_stats.average_score',
                'evaluation_stats.latest_evaluation_at',
            ]);
    }

    /**
     * Get paginated evaluations by class session.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param array $requestedPages
     * @param string $doiTuong
     *
     * @return array
     */
    public function getClassEvaluationSessionPages(int $classId, Collection $sessions, array $requestedPages, string $doiTuong = 'all'): array
    {
        $base = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.center_lhp_id', $classId)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where(function (Builder $query) use ($sessions): void {
                $query->whereIn('evaluation.online_session_id', $sessions->where('learning_mode', CenterLearningModeConstants::ONLINE_MODE)->pluck('id'))
                    ->orWhere(function (Builder $offline) use ($sessions): void {
                        $offline->whereNull('evaluation.online_session_id')
                            ->whereIn('evaluation.lich_day_id', $sessions->where('learning_mode', CenterLearningModeConstants::OFFLINE_MODE)->pluck('id'));
                    });
            });

        if ('all' !== $doiTuong) {
            $base->where('evaluation.nguoi_danh_gia', $doiTuong);
        }

        $stats = (clone $base)->select(['evaluation.online_session_id', 'evaluation.lich_day_id'])
            ->selectRaw('COUNT(*) AS evaluation_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->groupBy('evaluation.online_session_id', 'evaluation.lich_day_id')->get()
            ->keyBy(fn (object $row): string => $row->online_session_id
                ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
                : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id);

        $ranked = $base->select([
            'evaluation.id', 'evaluation.online_session_id', 'evaluation.lich_day_id',
            'evaluation.email_or_masv', 'evaluation.diem_so', 'evaluation.nhan_xet', 'evaluation.gop_y', 'evaluation.created_at',
            'evaluation.nguoi_danh_gia',
        ])->selectRaw('ROW_NUMBER() OVER (PARTITION BY evaluation.online_session_id, evaluation.lich_day_id ORDER BY evaluation.created_at DESC, evaluation.id DESC) AS feedback_rank');

        $pageSize = SessionEvaluationConstants::FEEDBACK_PAGE_SIZE;
        $pages = $stats->map(fn (object $row, string $key): int => min(
            max(1, (int)($requestedPages[$key] ?? 1)),
            max(1, (int)ceil($row->evaluation_count / $pageSize))
        ));

        $items = DB::query()->fromSub($ranked, 'feedback')
            ->where(function (Builder $query) use ($stats, $pages, $pageSize): void {
                $query->whereRaw('1 = 0');

                foreach ($stats as $key => $row) {
                    $query->orWhere(function (Builder $lesson) use ($row, $pages, $pageSize, $key): void {
                        $lesson->where('feedback.online_session_id', $row->online_session_id)
                            ->where('feedback.lich_day_id', $row->lich_day_id)
                            ->whereBetween('feedback.feedback_rank', [($pages[$key] - 1) * $pageSize + 1, $pages[$key] * $pageSize]);
                    });
                }
            })->orderBy('feedback.feedback_rank')->get([
                'feedback.id', 'feedback.online_session_id', 'feedback.lich_day_id', 'feedback.email_or_masv',
                'feedback.diem_so', 'feedback.nhan_xet', 'feedback.gop_y', 'feedback.created_at',
                'feedback.nguoi_danh_gia',
            ])->groupBy(fn (object $row): string => $row->online_session_id
                ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
                : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id);

        $paginators = $sessions->mapWithKeys(function (object $session) use ($items, $stats, $pages, $pageSize): array {
            $key = $session->learning_mode . ':' . $session->id;
            $paginator = new FeedbackPaginator($items->get($key, collect()), $stats->get($key)->evaluation_count ?? 0, $pageSize, $pages->get($key, 1), [
                'path' => FeedbackPaginator::resolveCurrentPath(),
                'pageName' => 'feedback_pages[' . $key . ']',
            ]);
            $paginator->fragment('session-' . $key);

            return [$key => $paginator];
        });

        return ['paginators' => $paginators, 'stats' => $stats];
    }

    /**
     * Get evaluations that no longer reference a class session.
     *
     * @param int $classId
     * @param int $page
     * @param string $doiTuong
     *
     * @return array
     */
    public function getUnlinkedClassEvaluations(int $classId, int $page = 1, string $doiTuong = 'all'): array
    {
        $query = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.center_lhp_id', $classId)
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->whereNull('evaluation.lich_day_id')
            ->whereNull('evaluation.online_session_id');

        if ('all' !== $doiTuong) {
            $query->where('evaluation.nguoi_danh_gia', $doiTuong);
        }

        $total = (clone $query)->count();
        $size = SessionEvaluationConstants::FEEDBACK_PAGE_SIZE;
        $page = min(max(1, $page), max(1, (int)ceil($total / $size)));
        $items = $query->orderByDesc('evaluation.created_at')->orderByDesc('evaluation.id')
            ->offset(($page - 1) * $size)->limit($size)
            ->get([
                'evaluation.id',
                'evaluation.lich_day_id',
                'evaluation.online_session_id',
                'evaluation.email_or_masv',
                'evaluation.diem_so',
                'evaluation.nhan_xet',
                'evaluation.gop_y',
                'evaluation.created_at',
                'evaluation.nguoi_danh_gia',
            ]);
        $paginator = new FeedbackPaginator($items, $total, $size, $page, [
            'path' => FeedbackPaginator::resolveCurrentPath(),
            'pageName' => 'unlinked_page',
        ]);
        $paginator->fragment('unlinked-feedback');

        return ['total' => $total, 'items' => $paginator];
    }

    /**
     * Get teacher identities by email, code, or username.
     *
     * @param Collection $identifiers
     *
     * @return Collection
     */
    public function getTeachersByEvaluationIdentifiers(Collection $identifiers): Collection
    {
        $identifiers = $identifiers->filter()
            ->map(fn ($identifier): string => trim((string)$identifier))
            ->unique()->values();

        if ($identifiers->isEmpty()) {
            return collect();
        }

        return DB::table('table_giangvien')
            ->where(function (Builder $query) use ($identifiers): void {
                $query->whereIn('email', $identifiers->all())
                    ->orWhereIn('ma_gv', $identifiers->all())
                    ->orWhereIn('username', $identifiers->all());
            })
            ->get(['email', 'ma_gv', 'username', 'hodem', 'ten']);
    }

    /**
     * Get evaluations index data including paginated reviews, classes, and statistics.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getEvaluationsIndexData(array $filters): array
    {
        $q = DB::table('table_center_danh_gia AS dg')
            ->join('table_center_lophocphan AS l', 'dg.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_sinhvien AS sv', function (JoinClause $join): void {
                $join->on(function (JoinClause $identity): void {
                    $identity->on(DB::raw('TRIM(dg.email_or_masv) COLLATE utf8mb4_unicode_ci'), '=', DB::raw('TRIM(sv.masv) COLLATE utf8mb4_unicode_ci'))
                        ->orOn(DB::raw('TRIM(dg.email_or_masv) COLLATE utf8mb4_unicode_ci'), '=', DB::raw('TRIM(sv.email) COLLATE utf8mb4_unicode_ci'));
                });
            })
            ->leftJoin('table_giangvien AS gv', function (JoinClause $join): void {
                $join->on(function (JoinClause $identity): void {
                    $identity->on(DB::raw('TRIM(dg.email_or_masv) COLLATE utf8mb4_unicode_ci'), '=', DB::raw('TRIM(gv.email) COLLATE utf8mb4_unicode_ci'))
                        ->orOn(DB::raw('TRIM(dg.email_or_masv) COLLATE utf8mb4_unicode_ci'), '=', DB::raw('TRIM(gv.ma_gv) COLLATE utf8mb4_unicode_ci'))
                        ->orOn(DB::raw('TRIM(dg.email_or_masv) COLLATE utf8mb4_unicode_ci'), '=', DB::raw('TRIM(gv.username) COLLATE utf8mb4_unicode_ci'));
                });
            })
            ->select([
                'dg.id',
                'dg.moderation_status',
                'dg.center_lhp_id',
                'dg.nguoi_danh_gia',
                'dg.email_or_masv',
                'dg.diem_so',
                'dg.nhan_xet',
                'dg.gop_y',
                'dg.created_at',
                'l.ten_lop',
                DB::raw("TRIM(CONCAT_WS(' ', sv.hodem, sv.ten)) AS sv_fullname"),
                DB::raw("TRIM(CONCAT_WS(' ', gv.hodem, gv.ten)) AS gv_fullname"),
            ]);

        if (!empty($filters['lhp_id'])) {
            $q->where('dg.center_lhp_id', $filters['lhp_id']);
        }

        if (!empty($filters['diem_so'])) {
            $star = (int)$filters['diem_so'];
            $q->where(function ($sub) use ($star) {
                $sub->where(DB::raw('ROUND(IF(dg.diem_so > 5, dg.diem_so / 2, dg.diem_so))'), '=', $star)
                    ->orWhere('dg.diem_so', '=', $star);
            });
        }

        if (!empty($filters['loai'])) {
            $q->where('dg.nguoi_danh_gia', $filters['loai']);
        }

        if (!empty($filters['q'])) {
            $rawKw = trim($filters['q']);
            $kw = '%' . $rawKw . '%';
            $kwCompact = '%' . str_replace(' ', '', $rawKw) . '%';

            $q->where(function ($sub) use ($kw, $kwCompact) {
                $sub->where('dg.email_or_masv', 'LIKE', $kw)
                    ->orWhere('dg.nhan_xet', 'LIKE', $kw)
                    ->orWhere('dg.gop_y', 'LIKE', $kw)
                    ->orWhere('l.ten_lop', 'LIKE', $kw)
                    ->orWhere('sv.masv', 'LIKE', $kw)
                    ->orWhere('sv.email', 'LIKE', $kw)
                    ->orWhere('sv.hodem', 'LIKE', $kw)
                    ->orWhere('sv.ten', 'LIKE', $kw)
                    ->orWhere(DB::raw("TRIM(CONCAT_WS(' ', sv.hodem, sv.ten))"), 'LIKE', $kw)
                    ->orWhere(DB::raw("TRIM(CONCAT(IFNULL(sv.hodem, ''), ' ', IFNULL(sv.ten, '')))"), 'LIKE', $kw)
                    ->orWhere(DB::raw("REPLACE(CONCAT(IFNULL(sv.hodem, ''), IFNULL(sv.ten, '')), ' ', '')"), 'LIKE', $kwCompact)
                    ->orWhere('gv.email', 'LIKE', $kw)
                    ->orWhere('gv.ma_gv', 'LIKE', $kw)
                    ->orWhere('gv.username', 'LIKE', $kw)
                    ->orWhere('gv.hodem', 'LIKE', $kw)
                    ->orWhere('gv.ten', 'LIKE', $kw)
                    ->orWhere(DB::raw("TRIM(CONCAT_WS(' ', gv.hodem, gv.ten))"), 'LIKE', $kw)
                    ->orWhere(DB::raw("TRIM(CONCAT(IFNULL(gv.hodem, ''), ' ', IFNULL(gv.ten, '')))"), 'LIKE', $kw)
                    ->orWhere(DB::raw("REPLACE(CONCAT(IFNULL(gv.hodem, ''), IFNULL(gv.ten, '')), ' ', '')"), 'LIKE', $kwCompact);
            });
        }

        if (!empty($filters['date_from'])) {
            $q->whereDate('dg.created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $q->whereDate('dg.created_at', '<=', $filters['date_to']);
        }

        if (SessionEvaluationConstants::CONTENT_WRITTEN === ($filters['feedback_content'] ?? null)) {
            $q->where(function (Builder $query): void {
                $query->whereRaw("NULLIF(TRIM(dg.nhan_xet), '') IS NOT NULL")
                    ->orWhereRaw("NULLIF(TRIM(dg.gop_y), '') IS NOT NULL");
            });
        }

        if (SessionEvaluationConstants::CONTENT_SCORE_ONLY === ($filters['feedback_content'] ?? null)) {
            $q->whereRaw("NULLIF(TRIM(dg.nhan_xet), '') IS NULL")
                ->whereRaw("NULLIF(TRIM(dg.gop_y), '') IS NULL");
        }

        if (!empty($filters['moderation_status'])) {
            $q->where('dg.moderation_status', $filters['moderation_status']);
        }

        $statsSource = (clone $q)
            ->select(['dg.id', 'dg.diem_so', 'dg.nguoi_danh_gia', 'dg.moderation_status'])->distinct();
        $stats = DB::query()->fromSub($statsSource, 'rating')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('AVG(CASE WHEN rating.moderation_status = ? THEN ' . $this->normalizedEvaluationScoreSql('rating.diem_so') . ' END) AS average_score', [SessionEvaluationConstants::PUBLISHED])
            ->selectRaw("COUNT(CASE WHEN rating.nguoi_danh_gia = 'gv' THEN 1 END) AS teacher_count")
            ->selectRaw("COUNT(CASE WHEN rating.nguoi_danh_gia = 'hv' THEN 1 END) AS student_count")
            ->first();
        $statTotal = (int)$stats->total;
        $statAvg = null === $stats->average_score ? null : round((float)$stats->average_score, 1);
        $statGv = (int)$stats->teacher_count;
        $statHv = (int)$stats->student_count;

        $reviews = $q->orderBy('dg.created_at', 'desc')->paginate(15)->withQueryString();

        $classes = DB::table('table_center_lophocphan')->orderBy('ten_lop')->get(['id', 'ten_lop']);

        return [
            'reviews' => $reviews,
            'classes' => $classes,
            'statTotal' => $statTotal,
            'statAvg' => $statAvg,
            'statGv' => $statGv,
            'statHv' => $statHv,
        ];
    }

    /**
     * Build aggregated student evaluation statistics by class.
     *
     * @return Builder
     */
    private function buildStudentEvaluationClassStatsQuery(): Builder
    {
        return DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->groupBy('evaluation.center_lhp_id')
            ->select('evaluation.center_lhp_id')
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw('COUNT(DISTINCT evaluation.lich_day_id) + COUNT(DISTINCT evaluation.online_session_id) AS reviewed_session_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->selectRaw('MAX(evaluation.created_at) AS latest_evaluation_at');
    }

    /**
     * Build aggregated teacher evaluation statistics by class.
     *
     * @return Builder
     */
    private function buildTeacherEvaluationClassStatsQuery(): Builder
    {
        return DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('evaluation.nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_TEACHER)
            ->groupBy('evaluation.center_lhp_id')
            ->select('evaluation.center_lhp_id')
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw('COUNT(DISTINCT evaluation.lich_day_id) + COUNT(DISTINCT evaluation.online_session_id) AS reviewed_session_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->selectRaw('MAX(evaluation.created_at) AS latest_evaluation_at');
    }

    /**
     * Build aggregated evaluation statistics by class.
     *
     * @param string|null $reviewerType
     *
     * @return Builder
     */
    private function buildClassEvaluationStatsQuery(?string $reviewerType = null): Builder
    {
        $query = DB::table('table_center_danh_gia AS evaluation')
            ->where('evaluation.moderation_status', SessionEvaluationConstants::PUBLISHED);

        if ($reviewerType && 'all' !== $reviewerType) {
            $query->where('evaluation.nguoi_danh_gia', $reviewerType);
        }

        return $query->groupBy('evaluation.center_lhp_id')
            ->select('evaluation.center_lhp_id')
            ->selectRaw('COUNT(evaluation.id) AS evaluation_count')
            ->selectRaw("SUM(CASE WHEN evaluation.nguoi_danh_gia = 'hv' THEN 1 ELSE 0 END) AS student_evaluation_count")
            ->selectRaw("SUM(CASE WHEN evaluation.nguoi_danh_gia = 'gv' THEN 1 ELSE 0 END) AS teacher_evaluation_count")
            ->selectRaw('COUNT(DISTINCT evaluation.lich_day_id) + COUNT(DISTINCT evaluation.online_session_id) AS reviewed_session_count')
            ->selectRaw('AVG(' . $this->normalizedEvaluationScoreSql('evaluation.diem_so') . ') AS average_score')
            ->selectRaw('MAX(evaluation.created_at) AS latest_evaluation_at');
    }

    /**
     * Limit a class query to classes assigned to a teacher.
     *
     * @param Builder $query
     * @param string|null $evaluationStatsAlias
     *
     * @return void
     */
    private function applyClassHasTeacher(Builder $query, ?string $evaluationStatsAlias = null): void
    {
        $query->where(function (Builder $assignment) use ($evaluationStatsAlias): void {
            $assignment->whereNotNull('class.id_gv')
                ->orWhereNotNull('class.id_gv2')
                ->orWhereRaw("COALESCE(NULLIF(TRIM(class.gv_chinh_json), ''), '[]') <> '[]'")
                ->orWhereRaw("COALESCE(NULLIF(TRIM(class.gv_phu_json), ''), '[]') <> '[]'");

            if ($evaluationStatsAlias) {
                $assignment->orWhereNotNull($evaluationStatsAlias . '.center_lhp_id');
            }
        });
    }

    /**
     * Build SQL that normalizes legacy ratings to five stars.
     *
     * @param string $column
     *
     * @return string
     */
    private function normalizedEvaluationScoreSql(string $column): string
    {
        $legacyMax = CenterClassEvaluationConstants::LEGACY_SCORE_MAX;
        $scoreMax = CenterClassEvaluationConstants::SCORE_MAX;
        $scoreMin = CenterClassEvaluationConstants::SCORE_MIN;

        return "CASE WHEN {$column} > {$legacyMax} THEN {$scoreMax} "
            . "WHEN {$column} > {$scoreMax} THEN {$column} / 2.0 "
            . "WHEN {$column} < {$scoreMin} THEN {$scoreMin} ELSE {$column} END";
    }
}
