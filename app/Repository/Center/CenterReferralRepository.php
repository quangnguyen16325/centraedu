<?php

namespace App\Repository\Center;

use App\Constants\CenterDeviceConstants;
use App\Constants\CenterReferralConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Str;

class CenterReferralRepository
{
    private const LEAD_TABLE = 'table_center_leads';
    private const LEAD_COLUMNS = [
        'id',
        'ho_ten',
        'email',
        'phone',
        'nguon',
        'trang_thai',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_landing_url',
        'created_at',
    ];

    /**
     * List registered marketing links with a bounded page size.
     *
     * @param string $search
     *
     * @return LengthAwarePaginator
     */
    public function paginateTrackingLinks(string $search): LengthAwarePaginator
    {
        $query = DB::table(CenterReferralConstants::LINK_TABLE)->select(['id', 'landing_url', 'tracking_url', 'utm_source', 'utm_medium', 'utm_campaign']);

        if ('' !== $search) {
            $keyword = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                foreach (['utm_source', 'utm_medium', 'utm_campaign', 'tracking_url'] as $column) {
                    $builder->orWhereRaw($column . " LIKE ? ESCAPE '!'", [$keyword]);
                }
            });
        }

        return $query->orderByDesc('id')->paginate(CenterReferralConstants::DEFAULT_PER_PAGE);
    }

    /**
     * Find existing hashes in one batch for import previews.
     *
     * @param array $hashes
     *
     * @return array
     */
    public function existingTrackingLinkHashes(array $hashes): array
    {
        return DB::table(CenterReferralConstants::LINK_TABLE)->whereIn('url_hash', $hashes)->pluck('url_hash')->all();
    }

    /**
     * Insert new links while skipping concurrent duplicate inserts atomically.
     *
     * @param array $rows
     *
     * @return int
     */
    public function insertTrackingLinks(array $rows): int
    {
        return [] === $rows ? 0 : DB::transaction(fn (): int => DB::table(CenterReferralConstants::LINK_TABLE)->insertOrIgnore($rows), 3);
    }

    /**
     * Update or delete only a registered marketing link.
     *
     * @param int $id
     * @param array|null $data
     *
     * @return bool
     */
    public function mutateTrackingLink(int $id, ?array $data): bool
    {
        return DB::transaction(function () use ($id, $data): bool {
            $query = DB::table(CenterReferralConstants::LINK_TABLE)->where('id', $id);

            if (!$query->select('id')->lockForUpdate()->first()) {
                return false;
            }

            if (null === $data) {
                $query->delete();
            } else {
                $query->update(array_merge($data, ['updated_at' => now()]));
            }

            return true;
        });
    }

    /**
     * Reuse an existing guest identity without changing its original creation date.
     *
     * @param array $data
     *
     * @return array
     */
    public function upsertGuestLead(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $lead = null;

            if ('' !== $data['email']) {
                $lead = DB::table(self::LEAD_TABLE)
                    ->whereNull('deleted_at')
                    ->whereRaw('LOWER(TRIM(email)) = ?', [$data['email']])
                    ->orderBy('id')->lockForUpdate()->first(['id', 'nguon']);
            }

            if (!$lead && $data['phone']) {
                $lead = DB::table(self::LEAD_TABLE)
                    ->whereNull('deleted_at')
                    ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(phone, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$data['phone']])
                    ->orderBy('id')->lockForUpdate()->first(['id', 'nguon']);
            }

            $payload = ['ho_ten' => $data['ho_ten'], 'phone' => $data['phone'], 'updated_at' => now()];

            if ('' !== $data['email']) {
                $payload['email'] = $data['email'];
            }

            if ($lead) {
                if (empty($lead->nguon)) {
                    $payload['nguon'] = CenterLeadConstants::SOURCE_PUBLIC_EXAM;
                }

                DB::table(self::LEAD_TABLE)->where('id', $lead->id)->update($payload);

                return ['id' => (int)$lead->id, 'is_new' => false];
            }

            $payload['email'] = $payload['email'] ?? null;
            $payload['nguon'] = CenterLeadConstants::SOURCE_PUBLIC_EXAM;
            $payload['trang_thai'] = CenterLeadConstants::STATUS_NEW;
            $payload['created_at'] = now();

            return ['id' => (int)DB::table(self::LEAD_TABLE)->insertGetId($payload), 'is_new' => true];
        }, 3);
    }

    /**
     * Record a successful registration, including resuming an unfinished attempt.
     *
     * @param int $leadId
     *
     * @return void
     */
    public function recordExamRegistration(int $leadId): void
    {
        DB::table(self::LEAD_TABLE)->where('id', $leadId)->update(['last_registered_at' => now()]);
    }

    /**
     * Attach UTM parameters when the lead has no attribution yet.
     *
     * @param int $leadId
     * @param array $utm
     *
     * @return void
     */
    public function setLeadUtmIfMissing(int $leadId, array $utm): void
    {
        DB::transaction(function () use ($leadId, $utm): void {
            $lead = DB::table(self::LEAD_TABLE)->where('id', $leadId)->first(['email']);
            $email = mb_strtolower(trim((string)($lead->email ?? '')));
            $identities = DB::table(self::LEAD_TABLE)->whereNull('deleted_at');

            if ('' !== $email) {
                $identities->whereRaw('LOWER(TRIM(email)) = ?', [$email]);
            } else {
                $identities->where('id', $leadId);
            }

            $existing = $identities->orderBy('id')->lockForUpdate()->get(['id', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_landing_url']);

            foreach ($existing as $source) {
                if ('' !== trim((string)$source->utm_source) || '' !== trim((string)$source->utm_medium) || '' !== trim((string)$source->utm_campaign)) {
                    $utm = (array)$source;

                    break;
                }
            }

            DB::table(self::LEAD_TABLE)->where('id', $leadId)
                ->whereRaw("TRIM(COALESCE(utm_source, '')) = ''")
                ->whereRaw("TRIM(COALESCE(utm_medium, '')) = ''")
                ->whereRaw("TRIM(COALESCE(utm_campaign, '')) = ''")
                ->update([
                    'utm_source' => $utm[CenterReferralConstants::UTM_SOURCE],
                    'utm_medium' => $utm[CenterReferralConstants::UTM_MEDIUM],
                    'utm_campaign' => $utm[CenterReferralConstants::UTM_CAMPAIGN],
                    'utm_landing_url' => $utm[CenterReferralConstants::UTM_LANDING_URL] ?? null,
                    'updated_at' => now(),
                ]);
        }, 3);
    }

    /**
     * Get filtered UTM leads with pagination.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateUtmLeads(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->utmLeadQuery($filters);

        return $query->orderByDesc('last_registered_at')->orderByDesc('id')->paginate($perPage);
    }

    /**
     * Stream filtered UTM leads for export.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function streamUtmLeads(array $filters): LazyCollection
    {
        return $this->utmLeadQuery($filters)->orderByDesc('last_registered_at')->orderByDesc('id')->cursor();
    }

    /**
     * Get distinct captured UTM source values.
     *
     * @return array
     */
    public function getDistinctUtmSources(): array
    {
        return $this->distinctUtmValues('utm_source');
    }

    /**
     * Get distinct captured UTM medium codes for the report picker.
     *
     * @return array
     */
    public function getDistinctUtmMediums(): array
    {
        $registered = DB::table(CenterReferralConstants::LINK_TABLE)->distinct()->pluck(CenterReferralConstants::UTM_MEDIUM)->all();

        return array_values(array_unique(array_merge($this->distinctUtmValues(CenterReferralConstants::UTM_MEDIUM), $registered)));
    }

    /**
     * Get distinct captured UTM campaign values.
     *
     * @return array
     */
    public function getDistinctUtmCampaigns(): array
    {
        return $this->distinctUtmValues('utm_campaign');
    }

    /**
     * Get actual exam rounds, including private and unused rounds for historical reporting.
     *
     * @return array
     */
    public function getReportRounds(): array
    {
        return $this->reportRoundQuery()
            ->orderByDesc('c.id')
            ->pluck('c.ten', 'c.id')
            ->all();
    }

    /**
     * Get configured levels for the report rounds in one query.
     *
     * @param array $roundIds
     *
     * @return Collection
     */
    public function getReportRoundLevels(array $roundIds): Collection
    {
        return DB::table(CenterExamResultConstants::EXAM_TABLE)
            ->select('category_id', 'level_code')
            ->where('exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST)
            ->whereIn('category_id', $roundIds)
            ->distinct()
            ->get();
    }

    /**
     * Read started mock-test attempts in bounded batches with canonical lead attribution.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function reportAttempts(array $filters): LazyCollection
    {
        return $this->reportAttemptQuery($filters)->orderBy('a.id')->cursor();
    }

    /**
     * Paginate latest participant details after SQL filtering.
     *
     * @param array $filters
     * @param int $perPage
     * @param int $page
     *
     * @return LengthAwarePaginator
     */
    public function paginateReportDetails(array $filters, int $perPage, int $page): LengthAwarePaginator
    {
        $query = $this->reportDetailQuery($filters);
        $total = (clone $query)->getCountForPagination();
        $page = min($page, max(1, (int)ceil($total / $perPage)));

        return $query->paginate($perPage, pageName: 'detail_page', page: $page, total: $total);
    }

    /**
     * Stream all filtered detail rows for Excel export.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function streamReportDetails(array $filters): LazyCollection
    {
        return $this->reportDetailQuery($filters)->cursor();
    }

    /**
     * Load question and section contexts for a batch without per-attempt queries.
     *
     * @param Collection $attempts
     *
     * @return array
     */
    public function reportQuestionContext(Collection $attempts): array
    {
        $examIds = $attempts->pluck('exam_id')->unique()->all();
        $sections = DB::table('table_center_exam_section')
            ->whereIn('exam_id', $examIds)
            ->orderBy('sort_order')
            ->get(['exam_id', 'section_code', 'section_name', 'skill_code', 'question_bucket', 'question_count', 'pass_question_count', 'section_score'])
            ->groupBy('exam_id');
        $snapshots = DB::table('table_center_exam_attempt_question')
            ->whereIn('attempt_id', $attempts->pluck('id')->all())
            ->orderBy('sort_order')
            ->get(['id', 'attempt_id', 'bank_question_id', 'section_code', 'points', 'sort_order', 'question_snapshot_json', 'answers_snapshot_json'])
            ->map(fn (object $row): object => $this->reportSnapshotQuestion($row))
            ->groupBy('attempt_id');
        $fixedExamIds = $attempts->reject(fn (object $attempt): bool => $snapshots->has($attempt->id))
            ->pluck('exam_id')->unique()->all();
        $questions = DB::table('table_center_exam_question AS q')
            ->leftJoin('table_center_exam_section AS s', function ($join): void {
                $join->on('s.exam_id', '=', 'q.exam_id')->on('s.section_code', '=', 'q.section_code');
            })
            ->leftJoin('table_center_exam_mondai AS m', 'm.id', '=', 'q.mondai_id')
            ->whereIn('q.exam_id', $fixedExamIds)
            ->orderBy('q.sort_order')
            ->get([
                'q.id', 'q.exam_id', 'q.type', 'q.content', 'q.points', 'q.parent_id', 'q.options_json',
                'q.section_code', 'q.mondai_id', 'q.sort_order', 's.section_name',
                's.skill_code AS section_skill_code', 'm.mondai_name',
            ]);
        $answers = DB::table('table_center_exam_answer')
            ->whereIn('question_id', $questions->pluck('id')->all())
            ->orderBy('sort_order')
            ->get(['id', 'question_id', 'content', 'is_correct'])
            ->groupBy('question_id');

        foreach ($questions as $question) {
            $question->answers = $answers->get($question->id, collect());
        }

        return ['sections' => $sections, 'snapshots' => $snapshots, 'questions' => $questions->groupBy('exam_id')];
    }

    /**
     * Build the shared attempt scope without loading lifetime history.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function reportAttemptQuery(array $filters): Builder
    {
        $studentLeads = DB::table(self::LEAD_TABLE)
            ->whereNull('deleted_at')
            ->whereNotNull('converted_to_masv')
            ->where('converted_to_masv', '!=', '')
            ->groupBy('converted_to_masv')
            ->select('converted_to_masv')
            ->selectRaw('MIN(id) AS lead_id');
        $query = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS a')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'e.id', '=', 'a.exam_id')
            ->leftJoin(self::LEAD_TABLE . ' AS l', function ($join): void {
                $join->on('l.id', '=', 'a.lead_id')->whereNull('l.deleted_at');
            })
            ->leftJoinSub($this->emailSourcesQuery(), 'es', function ($join): void {
                $join->on('es.email_key', '=', DB::raw('LOWER(TRIM(l.email))'));
            })
            ->leftJoin(self::LEAD_TABLE . ' AS original', 'original.id', '=', 'es.source_id')
            ->leftJoinSub($studentLeads, 'sl', function ($join): void {
                $join->on('sl.converted_to_masv', '=', DB::raw("COALESCE(NULLIF(l.converted_to_masv, ''), NULLIF(a.masv, ''))"));
            })
            ->leftJoin(self::LEAD_TABLE . ' AS linked', 'linked.id', '=', 'sl.lead_id')
            ->where('e.exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST)
            ->whereIn('e.category_id', $this->reportRoundQuery()->select('c.id'))
            ->whereNotNull('a.started_at')
            ->select([
                'a.id', 'a.exam_id', 'a.status', 'a.grading_status', 'a.score', 'a.answers',
                'a.manual_grades', 'a.started_at', 'a.total_questions',
                'e.category_id', 'e.title', 'e.total_score', 'e.pass_points', 'e.pass_score',
                'e.language_code', 'e.framework_code', 'e.level_code', 'e.config_json',
            ])
            ->selectRaw("COALESCE(NULLIF(original.converted_to_masv, ''), NULLIF(l.converted_to_masv, ''), NULLIF(a.masv, '')) AS participant_masv")
            ->selectRaw('COALESCE(l.ho_ten, linked.ho_ten) AS ho_ten, COALESCE(l.email, linked.email) AS email, COALESCE(l.phone, linked.phone) AS phone')
            ->selectRaw('COALESCE(l.id, linked.id) AS participant_lead_id')
            ->selectRaw('a.user_id AS participant_user_id');

        foreach (CenterDeviceConstants::REPORT_COLUMNS as $column) {
            $query->selectRaw("COALESCE(a.{$column}, '') AS {$column}");
        }

        foreach ([CenterReferralConstants::UTM_SOURCE, CenterReferralConstants::UTM_MEDIUM, CenterReferralConstants::UTM_CAMPAIGN] as $column) {
            $query->selectRaw("COALESCE(original.{$column}, linked.{$column}, l.{$column}, '') AS {$column}");

            if (CenterReferralConstants::ATTRIBUTION_UTM === ($filters['attribution'] ?? CenterReferralConstants::ATTRIBUTION_ALL)) {
                $query->whereRaw("TRIM(COALESCE(original.{$column}, linked.{$column}, l.{$column}, '')) <> ''");
            }

            if (CenterReferralConstants::ATTRIBUTION_DIRECT === ($filters['attribution'] ?? CenterReferralConstants::ATTRIBUTION_ALL)) {
                $query->whereRaw("TRIM(COALESCE(original.{$column}, linked.{$column}, l.{$column}, '')) = ''");
            }

            if ('' !== ($filters[$column] ?? '')) {
                $operator = CenterReferralConstants::UTM_MEDIUM === $column ? 'like' : '=';
                $value = 'like' === $operator
                    ? '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $filters[$column]) . '%'
                    : $filters[$column];
                $escape = 'like' === $operator ? " ESCAPE '!'" : '';
                $query->whereRaw("COALESCE(original.{$column}, linked.{$column}, l.{$column}, '') {$operator} ?{$escape}", [$value]);
            }
        }

        if (!empty($filters['tracking_code'])) {
            $query->where(function (Builder $builder) use ($filters): void {
                foreach ($filters['tracking_code'] as $code) {
                    $suffix = '%!_' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $code);
                    $builder->orWhereRaw("(LOWER(COALESCE(original.utm_medium, linked.utm_medium, l.utm_medium, '')) = ? OR LOWER(COALESCE(original.utm_medium, linked.utm_medium, l.utm_medium, '')) LIKE ? ESCAPE '!')", [$code, $suffix]);
                }
            });
        }

        if ('' !== ($filters['utm_medium_exact'] ?? '')) {
            $query->whereRaw("COALESCE(original.utm_medium, linked.utm_medium, l.utm_medium, '') = ?", [$filters['utm_medium_exact']]);
        }

        if (!empty($filters['round_id'])) {
            $query->where('e.category_id', (int)$filters['round_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('a.started_at', '>=', $filters['date_from'] . ' 00:00:00');
        }

        if (!empty($filters['date_to'])) {
            $query->where('a.started_at', '<', date('Y-m-d', strtotime($filters['date_to'] . ' +1 day')) . ' 00:00:00');
        }

        return $query;
    }

    /**
     * Select one detail per participant or attempt using database window functions.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function reportDetailQuery(array $filters): Builder
    {
        $columns = array_merge(['id', 'exam_id', 'status', 'started_at', 'title', 'level_code', 'category_id', 'participant_masv', 'email', 'ho_ten', 'phone', 'participant_lead_id', 'participant_user_id', 'utm_source', 'utm_medium', 'utm_campaign'], CenterDeviceConstants::REPORT_COLUMNS);
        $identity = "CASE WHEN COALESCE(participant_masv, '') <> '' THEN CONCAT('student:', participant_masv) WHEN TRIM(COALESCE(email, '')) <> '' THEN CONCAT('email:', LOWER(TRIM(email))) WHEN participant_lead_id IS NOT NULL THEN CONCAT('lead:', participant_lead_id) WHEN participant_user_id IS NOT NULL THEN CONCAT('user:', participant_user_id) END";

        if ('sqlite' === DB::connection()->getDriverName()) {
            $identity = "CASE WHEN COALESCE(participant_masv, '') <> '' THEN 'student:' || participant_masv WHEN TRIM(COALESCE(email, '')) <> '' THEN 'email:' || LOWER(TRIM(email)) WHEN participant_lead_id IS NOT NULL THEN 'lead:' || participant_lead_id WHEN participant_user_id IS NOT NULL THEN 'user:' || participant_user_id END";
        }

        if (CenterReferralConstants::COUNT_ATTEMPTS === $filters['count_mode']) {
            $attemptIdentity = 'sqlite' === DB::connection()->getDriverName() ? "'attempt:' || id" : "CONCAT('attempt:', id)";
            $identity = "CASE WHEN ({$identity}) IS NOT NULL THEN {$attemptIdentity} END";
        }

        $columns = array_merge($columns, ['score', 'grading_status', 'mc_score_earned', 'essay_score_earned']);
        $attempts = $this->reportAttemptQuery($filters)->addSelect(['a.mc_score_earned', 'a.essay_score_earned']);
        $scoped = DB::query()->fromSub($attempts, 'scoped')->select($columns)->selectRaw($identity . ' AS participant_key');
        $completionExpression = 'MAX(CASE WHEN status IN (?, ?) THEN 1 ELSE 0 END) OVER (PARTITION BY participant_key)';
        $global = DB::query()->fromSub($scoped, 'identified')->whereNotNull('participant_key')
            ->select(array_merge($columns, ['participant_key']))
            ->selectRaw($completionExpression . ' AS globally_completed', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES);
        $group = DB::query()->fromSub($global, 'eligible')->select(array_merge($columns, ['participant_key', 'globally_completed']));

        if (CenterReferralConstants::COMPLETION_ALL !== $filters['completion']) {
            $group->where('globally_completed', CenterReferralConstants::COMPLETION_DONE === $filters['completion'] ? 1 : 0);
        }

        if ('' !== ($filters['detail_group'] ?? '')) {
            $prefix = 'round' === $filters['group_by'] ? 'round:' : 'source:';
            $label = substr($filters['detail_group'], strlen($prefix));
            $group->where('round' === $filters['group_by'] ? 'category_id' : $filters['group_by'], $label);
        }

        $earnedScore = 'CASE WHEN mc_score_earned IS NOT NULL OR essay_score_earned IS NOT NULL THEN COALESCE(mc_score_earned, 0) + COALESCE(essay_score_earned, 0) ELSE score + 0 END';
        $scoreOrder = 'CASE WHEN status NOT IN (?, ?) THEN 2 WHEN grading_status = ? OR score IS NULL OR (' . $earnedScore . ') > 0 THEN 0 ELSE 1 END';
        $scoreBindings = array_merge(
            BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES,
            BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES,
            [CenterExamResultConstants::GRADING_STATUS_PENDING_ESSAY]
        );
        $ranked = DB::query()->fromSub($group, 'grouped')->select($columns)
            ->selectRaw('ROW_NUMBER() OVER (PARTITION BY participant_key ORDER BY started_at DESC, id DESC) AS latest_row')
            ->selectRaw('COUNT(*) OVER (PARTITION BY participant_key) AS selected_attempts')
            ->selectRaw('FIRST_VALUE(CASE WHEN status IN (?, ?) THEN id END) OVER (PARTITION BY participant_key ORDER BY ' . $scoreOrder . ', started_at, id) AS first_completed_attempt_id', $scoreBindings)
            ->selectRaw($completionExpression . ' AS completed', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES);
        $query = DB::query()->fromSub($ranked, 'detail')
            ->joinSub($this->attemptHistoryQuery(), 'history', 'history.id', '=', 'detail.id')
            ->leftJoin('table_center_exam_attempt AS first_completed', 'first_completed.id', '=', 'detail.first_completed_attempt_id')
            ->leftJoin('table_center_exam AS score_exam', 'score_exam.id', '=', 'first_completed.exam_id')
            ->where('latest_row', 1)
            ->select(array_map(static fn (string $column): string => 'detail.' . $column, $columns))
            ->addSelect([
                'detail.selected_attempts', 'detail.completed', 'history.attempt_number',
                'detail.first_completed_attempt_id',
                'first_completed.score AS first_completed_score',
                'first_completed.grading_status AS first_completed_grading_status',
                'first_completed.mc_score_earned AS first_completed_mc_score',
                'first_completed.essay_score_earned AS first_completed_essay_score',
                'first_completed.started_at AS first_completed_started_at',
                'score_exam.total_score AS first_completed_total_score',
                'score_exam.title AS first_completed_exam',
            ]);
        $search = trim((string)($filters['detail_search'] ?? ''));

        if ('' !== $search) {
            $keyword = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search) . '%';
            $isSqlite = 'sqlite' === DB::connection()->getDriverName();

            if ($isSqlite) {
                DB::connection()->getPdo()->sqliteCreateFunction('referral_search_text', static fn (mixed $value): string => Str::lower(Str::ascii((string)$value)));
                $keyword = Str::lower(Str::ascii($keyword));
            }

            $query->where(function (Builder $builder) use ($keyword, $isSqlite): void {
                foreach (['ho_ten', 'email', 'phone'] as $column) {
                    $expression = $isSqlite ? 'referral_search_text(detail.' . $column . ')' : 'detail.' . $column;
                    $builder->orWhereRaw($expression . " LIKE ? ESCAPE '!'", [$keyword]);
                }
            });
        }

        $trackingCode = "LOWER(SUBSTRING_INDEX(COALESCE(detail.utm_medium, ''), '_', -1))";

        if ('sqlite' === DB::connection()->getDriverName()) {
            DB::connection()->getPdo()->sqliteCreateFunction('referral_tracking_code', static fn (mixed $value): string => mb_strtolower((string)substr(strrchr('_' . $value, '_'), 1)));
            $trackingCode = 'referral_tracking_code(detail.utm_medium)';
        }

        return $query->orderByRaw($trackingCode)->orderByDesc('detail.started_at')->orderByDesc('detail.id');
    }

    /**
     * Restrict report categories to actual exam rounds.
     *
     * @return Builder
     */
    private function reportRoundQuery(): Builder
    {
        return DB::table('table_center_category AS c')
            ->join('table_center_category AS parent', 'c.parent_id', '=', 'parent.id')
            ->where('c.loai', 'de_thi')
            ->where('parent.slug', KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG);
    }

    /**
     * Hydrate one immutable attempt question for report evaluation.
     *
     * @param object $row
     *
     * @return object
     */
    private function reportSnapshotQuestion(object $row): object
    {
        $data = json_decode((string)$row->question_snapshot_json, true);
        $data = is_array($data) ? $data : [];
        $question = (object)$data;
        $question->id = (int)$row->id;
        $question->attempt_id = (int)$row->attempt_id;
        $question->points = (float)$row->points;
        $question->section_code = $row->section_code;
        $question->sort_order = $row->sort_order;
        $question->content = $data['content'] ?? $data['noi_dung'] ?? '';
        $question->type = $data['type'] ?? match (strtoupper(trim((string)($data['loai'] ?? 'CHON_MOT')))) {
            'CHON_MOT' => 'single',
            'DUNG_SAI' => 'true_false',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU' => 'short_answer',
            'TL_DAI', 'DICH_DOAN' => 'long_answer',
            default => strtoupper(trim((string)$data['loai'])),
        };
        $question->answers = collect(array_map(
            static fn (array $answer): object => (object)$answer,
            json_decode((string)$row->answers_snapshot_json, true) ?: []
        ));

        return $question;
    }

    /**
     * Read lifetime mock-test ordinals with a stable participant identity.
     *
     * @return Builder
     */
    private function attemptHistoryQuery(): Builder
    {
        $identity = "CASE WHEN TRIM(COALESCE(NULLIF(original.converted_to_masv, ''), NULLIF(l.converted_to_masv, ''), a.masv, '')) <> '' THEN CONCAT('student:', COALESCE(NULLIF(original.converted_to_masv, ''), NULLIF(l.converted_to_masv, ''), a.masv)) WHEN TRIM(COALESCE(l.email, '')) <> '' THEN CONCAT('email:', LOWER(TRIM(l.email))) WHEN a.lead_id IS NOT NULL THEN CONCAT('lead:', a.lead_id) ELSE CONCAT('user:', a.user_id) END";

        if ('sqlite' === DB::connection()->getDriverName()) {
            $identity = "CASE WHEN TRIM(COALESCE(NULLIF(original.converted_to_masv, ''), NULLIF(l.converted_to_masv, ''), a.masv, '')) <> '' THEN 'student:' || COALESCE(NULLIF(original.converted_to_masv, ''), NULLIF(l.converted_to_masv, ''), a.masv) WHEN TRIM(COALESCE(l.email, '')) <> '' THEN 'email:' || LOWER(TRIM(l.email)) WHEN a.lead_id IS NOT NULL THEN 'lead:' || a.lead_id ELSE 'user:' || a.user_id END";
        }

        return DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS a')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'e.id', '=', 'a.exam_id')
            ->leftJoin(self::LEAD_TABLE . ' AS l', 'l.id', '=', 'a.lead_id')
            ->leftJoinSub($this->emailSourcesQuery(), 'es', function ($join): void {
                $join->on('es.email_key', '=', DB::raw('LOWER(TRIM(l.email))'));
            })
            ->leftJoin(self::LEAD_TABLE . ' AS original', 'original.id', '=', 'es.source_id')
            ->where('e.exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST)
            ->whereNotNull('a.started_at')
            ->select('a.id')
            ->selectRaw("ROW_NUMBER() OVER (PARTITION BY {$identity} ORDER BY a.started_at, a.id) AS attempt_number");
    }

    /**
     * Resolve the earliest captured source for legacy duplicate emails.
     *
     * @return Builder
     */
    private function emailSourcesQuery(): Builder
    {
        return DB::table(self::LEAD_TABLE)
            ->whereNull('deleted_at')
            ->whereRaw("TRIM(COALESCE(email, '')) <> ''")
            ->groupByRaw('LOWER(TRIM(email))')
            ->selectRaw('LOWER(TRIM(email)) AS email_key')
            ->selectRaw("COALESCE(MIN(CASE WHEN TRIM(COALESCE(utm_source, '')) <> '' OR TRIM(COALESCE(utm_medium, '')) <> '' OR TRIM(COALESCE(utm_campaign, '')) <> '' THEN id END), MIN(id)) AS source_id");
    }

    /**
     * Build the filtered UTM lead query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function utmLeadQuery(array $filters): Builder
    {
        $query = DB::table(self::LEAD_TABLE)
            ->select(array_map(static fn (string $column): string => self::LEAD_TABLE . '.' . $column, self::LEAD_COLUMNS))
            ->whereNull(self::LEAD_TABLE . '.deleted_at');

        $mockAttempts = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS a')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'e.id', '=', 'a.exam_id')
            ->where('e.exam_kind', BaoCaoConstants::EXAM_KIND_MOCK_TEST)
            ->whereNotNull('a.started_at')
            ->groupBy('a.lead_id')->select('a.lead_id')
            ->selectRaw('COUNT(*) AS attempt_count, MAX(a.started_at) AS last_registered_at')
            ->selectRaw('SUM(CASE WHEN a.status IN (?, ?) THEN 1 ELSE 0 END) AS completed_count', BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES);
        $latestDevices = DB::query()->fromSub(
            DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
                ->whereNotNull('lead_id')
                ->whereNotNull(CenterDeviceConstants::DEVICE_TYPE)
                ->select(array_merge(['lead_id'], CenterDeviceConstants::REPORT_COLUMNS))
                ->selectRaw('ROW_NUMBER() OVER (PARTITION BY lead_id ORDER BY started_at DESC, id DESC) AS device_row'),
            'ranked_devices'
        )->where('device_row', 1);
        $query->leftJoinSub($mockAttempts, 'history', 'history.lead_id', '=', self::LEAD_TABLE . '.id')
            ->leftJoinSub($latestDevices, 'latest_device', 'latest_device.lead_id', '=', self::LEAD_TABLE . '.id')
            ->selectRaw('COALESCE(history.attempt_count, 0) AS attempt_count, COALESCE(history.completed_count, 0) AS completed_count')
            ->selectRaw('COALESCE(table_center_leads.last_registered_at, history.last_registered_at, table_center_leads.created_at) AS last_registered_at')
            ->addSelect(array_map(static fn (string $column): string => 'latest_device.' . $column, CenterDeviceConstants::REPORT_COLUMNS));
        $query = DB::query()->fromSub($query, self::LEAD_TABLE)->select(array_merge(self::LEAD_COLUMNS, ['attempt_count', 'completed_count', 'last_registered_at'], CenterDeviceConstants::REPORT_COLUMNS));
        $this->applyUtmLeadFilters($query, $filters);

        return $query;
    }

    /**
     * Apply filters to a UTM lead query.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyUtmLeadFilters(Builder $query, array $filters): void
    {
        if (CenterReferralConstants::COMPLETION_DONE === ($filters['completion'] ?? CenterReferralConstants::COMPLETION_ALL)) {
            $query->where('completed_count', '>', 0);
        } elseif (CenterReferralConstants::COMPLETION_INCOMPLETE === ($filters['completion'] ?? CenterReferralConstants::COMPLETION_ALL)) {
            $query->where('attempt_count', '>', 0)->where('completed_count', 0);
        }

        if (!empty($filters['q'])) {
            $keyword = '%' . $filters['q'] . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('ho_ten', 'like', $keyword)
                    ->orWhere('email', 'like', $keyword)
                    ->orWhere('phone', 'like', $keyword);
            });
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('last_registered_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('last_registered_at', '<=', $filters['date_to']);
        }

        foreach (['utm_source', 'utm_campaign'] as $column) {
            if (!empty($filters[$column])) {
                $query->where($column, $filters[$column]);
            }
        }

        if (!empty($filters['utm_medium'])) {
            $query->where('utm_medium', 'like', '%' . $filters['utm_medium'] . '%');
        }

        if (CenterReferralConstants::ATTRIBUTION_UTM === $filters['attribution']) {
            foreach ([CenterReferralConstants::UTM_SOURCE, CenterReferralConstants::UTM_MEDIUM, CenterReferralConstants::UTM_CAMPAIGN] as $column) {
                $query->whereRaw("TRIM(COALESCE({$column}, '')) <> ''");
            }
        }

        if (CenterReferralConstants::ATTRIBUTION_DIRECT === $filters['attribution']) {
            foreach ([CenterReferralConstants::UTM_SOURCE, CenterReferralConstants::UTM_MEDIUM, CenterReferralConstants::UTM_CAMPAIGN] as $column) {
                $query->whereRaw("TRIM(COALESCE({$column}, '')) = ''");
            }
        }
    }

    /**
     * Get distinct non-empty values from one UTM column.
     *
     * @param string $column
     *
     * @return array
     */
    private function distinctUtmValues(string $column): array
    {
        return DB::table(self::LEAD_TABLE)
            ->whereNull('deleted_at')
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column)
            ->all();
    }
}
