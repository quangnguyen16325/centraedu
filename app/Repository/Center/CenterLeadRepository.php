<?php

namespace App\Repository\Center;

use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\CenterOrderConstants;
use App\Entity\AppUser;
use Generator;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CenterLeadRepository
{
    private const TEST_LEAD_IDS = [31, 57, 64, 74, 85, 96, 123, 448, 455, 458, 472, 731, 743, 744, 746, 747, 749, 755, 756, 761];

    /**
     * Get count of new public exam leads for sidebar badge.
     *
     * @return int
     */
    public function countNewPublicExamLeads(): int
    {
        return DB::table('table_center_leads')
            ->where('nguon', CenterLeadConstants::SOURCE_PUBLIC_EXAM)
            ->where('trang_thai', CenterLeadConstants::STATUS_NEW)
            ->count();
    }

    /**
     * Get orders by lead ids and eager load items.
     *
     * @param array $leadIds
     *
     * @return Collection
     */
    public function getOrdersByLeadIds(array $leadIds): Collection
    {
        if (empty($leadIds)) {
            return collect();
        }

        $orders = DB::table('table_center_orders')
            ->whereIn('lead_id', $leadIds)
            ->select(...$this->orderColumns())
            ->orderByDesc('created_at')
            ->get();

        if ($orders->isEmpty()) {
            return $orders;
        }

        $orderIds = $orders->pluck('id')->map(fn ($id) => (int)$id)->all();
        $itemsByOrder = DB::table('table_center_order_items')
            ->whereIn('order_id', $orderIds)
            ->select(...$this->orderItemColumns())
            ->orderBy('id')
            ->get()
            ->groupBy('order_id');

        foreach ($orders as $order) {
            $order->items = ($itemsByOrder[(int)$order->id] ?? collect())->values();
        }

        return $orders;
    }

    /**
     * Paginate mock-test participants.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function paginateParticipants(array $filters): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage('page');
        $perPage = (int)($filters['per_page'] ?? CenterLeadConstants::DEFAULT_PER_PAGE);
        if (!in_array($perPage, CenterLeadConstants::ALLOWED_PER_PAGES, true)) {
            $perPage = CenterLeadConstants::DEFAULT_PER_PAGE;
        }
        $offset = ($currentPage - 1) * $perPage;

        $items = $this->buildParticipantSummaryQuery($filters)
            ->orderByRaw('COALESCE(MAX(submitted_at), MAX(registered_at)) DESC')
            ->offset($offset)
            ->limit($perPage)
            ->get();

        $total = $this->countSummaryRows($filters);

        $paginator = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ]
        );

        return $paginator->appends($this->buildAppendFilters($filters));
    }

    /**
     * Stream participants query for CSV export using cursor.
     *
     * @param array $filters
     *
     * @return Generator
     */
    public function streamExportParticipants(array $filters): Generator
    {
        $query = $this->buildParticipantSummaryQuery($filters)
            ->orderByRaw('COALESCE(MAX(submitted_at), MAX(registered_at)) DESC');

        foreach ($query->cursor() as $participant) {
            yield $participant;
        }
    }

    /**
     * Build summary cards for mock-test participants dashboard.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getParticipantStats(array $filters): array
    {
        $participantQuery = $this->buildParticipantSummaryQuery($filters);
        $stats = DB::query()
            ->fromSub($participantQuery, 'participants')
            ->selectRaw('COUNT(*) AS total_people')
            ->selectRaw(
                'SUM(CASE WHEN participant_type = ? THEN 1 ELSE 0 END) AS guest_people',
                [CenterLeadConstants::PARTICIPANT_TYPE_GUEST]
            )
            ->selectRaw(
                'SUM(CASE WHEN participant_type = ? THEN 1 ELSE 0 END) AS student_people',
                [CenterLeadConstants::PARTICIPANT_TYPE_STUDENT]
            )
            ->selectRaw(
                'SUM(CASE WHEN participant_type = ? AND lead_status = ? THEN 1 ELSE 0 END) AS new_leads',
                [CenterLeadConstants::PARTICIPANT_TYPE_GUEST, CenterLeadConstants::STATUS_NEW]
            )
            ->selectRaw(
                'SUM(CASE WHEN participant_type = ? AND lead_status = ? THEN 1 ELSE 0 END) AS contacted_leads',
                [CenterLeadConstants::PARTICIPANT_TYPE_GUEST, CenterLeadConstants::STATUS_CONTACTED]
            )
            ->selectRaw(
                'SUM(CASE WHEN participant_type = ? AND lead_status = ? THEN 1 ELSE 0 END) AS rejected_leads',
                [CenterLeadConstants::PARTICIPANT_TYPE_GUEST, CenterLeadConstants::STATUS_REJECTED]
            )
            ->selectRaw('COALESCE(SUM(submitted_count), 0) AS submitted_attempts')
            ->selectRaw(
                'SUM(CASE WHEN participant_type = ? AND converted_to_masv IS NOT NULL THEN 1 ELSE 0 END) AS converted_leads',
                [CenterLeadConstants::PARTICIPANT_TYPE_GUEST]
            )
            ->first();

        return array_map('intval', (array)$stats);
    }

    /**
     * Get mock-test options for filter form.
     *
     * @return Collection
     */
    public function getMockTestOptions(): Collection
    {
        return DB::table('table_center_exam AS e')
            ->leftJoin('table_center_lophocphan AS lhp', 'e.center_lhp_id', '=', 'lhp.id')
            ->where('e.exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST)
            ->select('e.id', 'e.title', 'lhp.ten_lop')
            ->orderByDesc('e.created_at')
            ->get();
    }

    /**
     * Get lead sources for filter form.
     *
     * @return Collection
     */
    public function getLeadSources(): Collection
    {
        return DB::table('table_center_leads')
            ->whereNotNull('nguon')
            ->distinct()
            ->orderBy('nguon')
            ->pluck('nguon');
    }

    /**
     * Find a lead record by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getLeadById(int $id): ?object
    {
        return DB::table('table_center_leads')
            ->where('id', $id)
            ->select(
                'id',
                'ho_ten',
                'email',
                'phone',
                'gioi_tinh',
                'ngay_sinh',
                'dia_chi',
                'trang_thai',
                'nguon',
                'ghi_chu',
                'converted_to_masv',
                'created_at',
                'last_login_at'
            )
            ->first();
    }

    /**
     * Find a student record by masv.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->select(
                'masv',
                'hodem',
                'ten',
                'email',
                'dienthoai',
                'gioitinh',
                'ngaysinh',
                'diachi'
            )
            ->first();
    }

    /**
     * Find center student by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findCenterStudentByEmail(string $email): ?object
    {
        return DB::table('table_sinhvien')
            ->where('email', $email)
            ->where('is_center', 1)
            ->first();
    }

    /**
     * Get linked leads by student masv.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getLinkedLeadsByMasv(string $masv): Collection
    {
        return DB::table('table_center_leads')
            ->where('converted_to_masv', $masv)
            ->select(
                'id',
                'ho_ten',
                'email',
                'phone',
                'gioi_tinh',
                'ngay_sinh',
                'dia_chi',
                'trang_thai',
                'nguon',
                'ghi_chu',
                'converted_to_masv',
                'created_at'
            )
            ->orderBy('id')
            ->get();
    }

    /**
     * Get submitted exam attempts for specific leads or student.
     *
     * @param array $leadIds
     * @param string|null $masv
     *
     * @return Collection
     */
    public function getSubmittedExamAttempts(array $leadIds, ?string $masv): Collection
    {
        return DB::table('table_center_exam_attempt AS a')
            ->leftJoin('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->where(function (Builder $query) use ($leadIds, $masv) {
                if (!empty($leadIds)) {
                    $query->whereIn('a.lead_id', $leadIds);
                }

                if (!empty($masv)) {
                    if (!empty($leadIds)) {
                        $query->orWhere('a.masv', $masv);
                    } else {
                        $query->where('a.masv', $masv);
                    }
                }
            })
            ->where('e.status', CenterLeadConstants::EXAM_STATUS_PUBLISHED)
            ->where(function (Builder $query) use ($masv) {
                $query->where('e.audience_mode', CenterLeadConstants::AUDIENCE_MODE_GUEST_ALLOWED);

                if (!empty($masv)) {
                    $query->orWhere(function (Builder $studentQuery) {
                        $studentQuery->where('e.exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST)
                            ->where('e.audience_mode', CenterLeadConstants::AUDIENCE_MODE_STUDENT_ONLY);
                    });
                }
            })
            ->whereIn('a.status', [CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED, CenterLeadConstants::ATTEMPT_STATUS_GRADED])
            ->select(
                'a.id',
                'a.exam_id',
                'a.lead_id',
                'a.masv',
                'a.status',
                'a.score',
                'a.submitted_at',
                'a.created_at',
                'e.title AS exam_title',
                'e.pass_score',
                'e.publish_grade',
                'e.exam_kind'
            )
            ->orderByRaw('COALESCE(a.submitted_at, a.created_at) ASC')
            ->orderBy('a.id')
            ->get();
    }

    /**
     * Update lead status and note.
     *
     * @param int $id
     * @param string $status
     * @param string|null $note
     *
     * @return bool
     */
    public function updateLeadStatusAndNote(int $id, string $status, ?string $note): bool
    {
        $lead = $this->getLeadById($id);

        if (!$lead) {
            return false;
        }

        DB::table('table_center_leads')->where('id', $id)->update([
            'trang_thai' => $status,
            'ghi_chu' => $note ?? $lead->ghi_chu,
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * Delete a lead by id.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteLead(int $id): void
    {
        DB::table('table_center_leads')->where('id', $id)->delete();
    }

    /**
     * Preview the reviewed leads or signed registration selection.
     *
     * @param array|null $registrationIds
     *
     * @return array
     */
    public function previewTestLeadCleanup(?array $registrationIds = null): array
    {
        return $this->readTestLeadCleanup(false, $registrationIds);
    }

    /**
     * Back up and delete the confirmed batch atomically.
     *
     * @param string $fingerprint
     * @param array $selectedLeadIds
     * @param array|null $registrationIds
     *
     * @return string
     */
    public function deleteTestLeadBatch(string $fingerprint, array $selectedLeadIds, ?array $registrationIds = null): string
    {
        return DB::transaction(function () use ($fingerprint, $selectedLeadIds, $registrationIds): string {
            $batch = $this->readTestLeadCleanup(true, $registrationIds);
            abort_unless(hash_equals($batch['fingerprint'], $fingerprint), 409, 'Danh sách đã thay đổi. Vui lòng xem lại trước khi xóa.');

            $leadIds = $batch['leads']->whereIn('id', $selectedLeadIds)->pluck('id')->all();
            abort_unless([] !== $leadIds && count($leadIds) === count($selectedLeadIds), 409, 'Lựa chọn chứa hồ sơ không đủ điều kiện xóa.');

            $attemptIds = $batch['attempts']->whereIn('lead_id', $leadIds)->pluck('id')->all();
            $backup = [
                'table_center_leads' => DB::table('table_center_leads')
                    ->whereIn('id', $leadIds)->lockForUpdate()->get(),
                CenterExamResultConstants::ATTEMPT_TABLE => DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
                    ->whereIn('id', $attemptIds)->lockForUpdate()->get(),
            ];
            $childTables = ['table_center_exam_attempt_question'];

            if (Schema::hasTable('table_center_exam_attempt_detail')) {
                $childTables[] = 'table_center_exam_attempt_detail';
            }

            foreach ($childTables as $table) {
                $backup[$table] = DB::table($table)->whereIn('attempt_id', $attemptIds)->lockForUpdate()->get();
            }

            $backupId = (string)Str::uuid();
            $path = "private/test-lead-cleanup/{$backupId}.enc";
            $payload = Crypt::encryptString(json_encode($backup, JSON_THROW_ON_ERROR));
            $disk = Storage::disk('local');
            abort_unless($disk->put($path, $payload, 'private') && $disk->get($path) === $payload, 503, 'Không thể xác minh bản sao lưu.');

            foreach ($childTables as $table) {
                DB::table($table)->whereIn('attempt_id', $attemptIds)->delete();
            }

            $deletedAttempts = DB::table(CenterExamResultConstants::ATTEMPT_TABLE)->whereIn('id', $attemptIds)->delete();
            $deletedLeads = DB::table('table_center_leads')->whereIn('id', $leadIds)->delete();
            abort_unless(count($attemptIds) === $deletedAttempts && count($leadIds) === $deletedLeads, 409, 'Dữ liệu vừa thay đổi. Giao dịch xóa đã được hoàn tác.');

            return $backupId;
        });
    }

    /**
     * Resolve and verify the exact lead and attempt scope.
     *
     * @param bool $lock
     * @param array|null $registrationIds
     *
     * @return array
     */
    private function readTestLeadCleanup(bool $lock, ?array $registrationIds): array
    {
        $candidateIds = $registrationIds ?? self::TEST_LEAD_IDS;
        $sources = null === $registrationIds
            ? [CenterLeadConstants::SOURCE_PUBLIC_EXAM]
            : [CenterLeadConstants::SOURCE_PUBLIC_EXAM, CenterLeadConstants::SOURCE_WEB];
        $leads = DB::table('table_center_leads')
            ->whereIn('id', $candidateIds)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->when($lock, fn (Builder $query) => $query->lockForUpdate())
            ->get(['id', 'ho_ten', 'email', 'nguon', 'trang_thai', 'converted_to_masv']);

        $blocked = array_fill_keys(array_diff($candidateIds, $leads->pluck('id')->all()), 'Hồ sơ không còn tồn tại.');
        foreach ($leads as $lead) {
            if (CenterLeadConstants::STATUS_CONVERTED === $lead->trang_thai || '' !== trim((string)$lead->converted_to_masv)) {
                $blocked[$lead->id] = 'Đã liên kết với học viên chính thức.';
            } elseif (!in_array($lead->nguon, $sources, true)) {
                $blocked[$lead->id] = 'Nguồn hồ sơ không thuộc phạm vi được dọn.';
            } elseif (false === stripos((string)$lead->ho_ten, 'test') && false === stripos((string)$lead->email, 'test')) {
                $blocked[$lead->id] = 'Họ tên và email không chứa chữ test.';
            }
        }

        $leads = $leads->reject(fn (object $lead): bool => isset($blocked[$lead->id]))->values();
        $leadIds = $leads->pluck('id')->all();

        if (null !== $registrationIds && $leads->isNotEmpty()) {
            $emails = $leads->pluck('email')->filter()->unique()->all();
            $studentEmails = DB::table('table_sinhvien')->whereIn('email', $emails)
                ->when($lock, fn (Builder $query) => $query->lockForUpdate())
                ->pluck('email')->map(fn (string $email): string => Str::lower(trim($email)))->flip();

            foreach ($leads as $lead) {
                if ($studentEmails->has(Str::lower(trim((string)$lead->email)))) {
                    $blocked[$lead->id] = 'Email trùng với tài khoản học viên chính thức.';
                }
            }
        }

        $linkedTables = [
            CenterOrderConstants::TABLE => 'Có đơn hàng.',
            'table_center_class_assignment_requests' => 'Có yêu cầu xếp lớp.',
            'table_center_course_access' => 'Có quyền truy cập khóa học.',
            'table_center_wishlist' => 'Có khóa học đã lưu.',
            'table_center_cart' => 'Có giỏ hàng.',
            'table_center_reviews' => 'Có đánh giá khóa học.',
        ];

        foreach ($linkedTables as $table => $reason) {
            if ([] === $leadIds || !Schema::hasTable($table)) {
                continue;
            }

            $linkedIds = DB::table($table)->whereIn('lead_id', $leadIds)
                ->when($lock, fn (Builder $query) => $query->lockForUpdate())
                ->pluck('lead_id');

            foreach ($linkedIds as $leadId) {
                $blocked[$leadId] ??= $reason;
            }
        }

        $attempts = DB::table(CenterExamResultConstants::ATTEMPT_TABLE)
            ->whereIn('lead_id', $leadIds)
            ->orderBy('id')
            ->when($lock, fn (Builder $query) => $query->lockForUpdate())
            ->get(['id', 'lead_id', 'exam_id', 'participant_type', 'masv']);

        $mockExamIds = DB::table(CenterExamResultConstants::EXAM_TABLE)
            ->whereIn('id', $attempts->pluck('exam_id')->unique()->all())
            ->where('exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST)
            ->when($lock, fn (Builder $query) => $query->lockForUpdate())
            ->pluck('id');

        foreach ($attempts as $attempt) {
            if (!in_array($attempt->participant_type, [null, CenterLeadConstants::PARTICIPANT_TYPE_GUEST], true)
                || '' !== trim((string)$attempt->masv)
                || !$mockExamIds->contains($attempt->exam_id)) {
                $blocked[$attempt->lead_id] ??= 'Có lượt thi không thuộc phạm vi khách thi thử.';
            }
        }

        if ($attempts->isNotEmpty() && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'exam_attempt_id')) {
            $linkedAttempts = DB::table('table_center_kiemtra_dauvao_attempt')
                ->whereIn('exam_attempt_id', $attempts->pluck('id')->all())
                ->when($lock, fn (Builder $query) => $query->lockForUpdate())
                ->pluck('exam_attempt_id')
                ->flip();

            foreach ($attempts as $attempt) {
                if ($linkedAttempts->has($attempt->id)) {
                    $blocked[$attempt->lead_id] ??= 'Có lượt thi liên kết với hồ sơ kiểm tra đầu vào.';
                }
            }
        }

        $leads = $leads->reject(fn (object $lead): bool => isset($blocked[$lead->id]))->values();
        $attempts = $attempts->reject(fn (object $attempt): bool => isset($blocked[$attempt->lead_id]))->values();
        ksort($blocked);

        return [
            'leads' => $leads,
            'attempts' => $attempts,
            'attempt_counts' => $attempts->countBy('lead_id'),
            'blocked_leads' => $blocked,
            'fingerprint' => hash('sha256', json_encode([$leads, $attempts], JSON_THROW_ON_ERROR)),
        ];
    }

    /**
     * Build one row per participant summary query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildParticipantSummaryQuery(array $filters): Builder
    {
        $attemptQuery = $this->buildMockAttemptQuery($filters);

        return DB::query()
            ->fromSub($attemptQuery, 'attempts')
            ->select($this->getParticipantSummarySelectColumns())
            ->groupBy('participant_key', 'participant_type');
    }

    /**
     * Get select columns for participant summary query.
     *
     * @return array
     */
    private function getParticipantSummarySelectColumns(): array
    {
        return [
            'participant_key',
            'participant_type',
            DB::raw('MAX(lead_id) AS lead_id'),
            DB::raw('MAX(masv) AS masv'),
            DB::raw('MAX(participant_name) AS participant_name'),
            DB::raw('MAX(participant_email) AS participant_email'),
            DB::raw('MAX(participant_phone) AS participant_phone'),
            DB::raw('MAX(lead_source) AS lead_source'),
            DB::raw('MAX(lead_status) AS lead_status'),
            DB::raw('MAX(converted_to_masv) AS converted_to_masv'),
            DB::raw('MAX(latest_attempt_id) AS latest_attempt_id'),
            DB::raw('COUNT(*) AS attempt_count'),
            DB::raw("SUM(CASE WHEN attempt_status IN ('" . CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED . "', '" . CenterLeadConstants::ATTEMPT_STATUS_GRADED . "') THEN 1 ELSE 0 END) AS submitted_count"),
            DB::raw("SUM(CASE WHEN attempt_status IN ('" . CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED . "', '" . CenterLeadConstants::ATTEMPT_STATUS_GRADED . "') AND score IS NOT NULL AND score >= pass_score THEN 1 ELSE 0 END) AS pass_count"),
            DB::raw('COUNT(DISTINCT exam_id) AS exam_count'),
            DB::raw('MAX(score) AS best_score'),
            DB::raw('MIN(registered_at) AS first_registered_at'),
            DB::raw('MAX(registered_at) AS latest_registered_at'),
            DB::raw('MAX(submitted_at) AS latest_submitted_at'),
            DB::raw("GROUP_CONCAT(DISTINCT exam_title ORDER BY exam_title SEPARATOR ' | ') AS exam_titles"),
            DB::raw("GROUP_CONCAT(DISTINCT COALESCE(class_name, 'Không gắn lớp') ORDER BY class_name SEPARATOR ' | ') AS class_titles"),
        ];
    }

    /**
     * Build attempt-level query for mock-test registrations.
     *
     * @param array $filters
     * @param array|null $selectColumns
     *
     * @return Builder
     */
    private function buildMockAttemptQuery(array $filters, ?array $selectColumns = null): Builder
    {
        $participantTypeExpr = $this->participantTypeExpression('a');
        $participantNameExpr = $this->participantNameExpression('a');
        $participantEmailExpr = $this->participantEmailExpression('a');
        $participantPhoneExpr = $this->participantPhoneExpression('a');

        $query = DB::table('table_center_exam_attempt AS a')
            ->join('table_center_exam AS e', 'a.exam_id', '=', 'e.id')
            ->leftJoin('table_center_leads AS l', 'a.lead_id', '=', 'l.id')
            ->leftJoin('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->leftJoin('table_center_lophocphan AS lhp', 'e.center_lhp_id', '=', 'lhp.id')
            ->where('e.exam_kind', CenterLeadConstants::EXAM_KIND_MOCK_TEST);

        if (null !== $selectColumns) {
            $query->select($selectColumns);
        } else {
            $query->select($this->getMockAttemptSelectColumns(
                $participantTypeExpr,
                $participantNameExpr,
                $participantEmailExpr,
                $participantPhoneExpr
            ));
        }

        $this->applyAttemptFilters($query, $filters, [
            'participant_type' => $participantTypeExpr,
            'participant_name' => $participantNameExpr,
            'participant_email' => $participantEmailExpr,
            'participant_phone' => $participantPhoneExpr,
        ]);

        return $query;
    }

    /**
     * Get select columns for mock attempt query.
     *
     * @param string $participantTypeExpr
     * @param string $participantNameExpr
     * @param string $participantEmailExpr
     * @param string $participantPhoneExpr
     *
     * @return array
     */
    private function getMockAttemptSelectColumns(
        string $participantTypeExpr,
        string $participantNameExpr,
        string $participantEmailExpr,
        string $participantPhoneExpr
    ): array {
        return [
            DB::raw("CASE WHEN {$participantTypeExpr} = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' THEN CONCAT('guest-', COALESCE(a.lead_id, 0)) ELSE CONCAT('student-', COALESCE(a.masv, '')) END AS participant_key"),
            DB::raw("{$participantTypeExpr} AS participant_type"),
            'a.id AS latest_attempt_id',
            'a.exam_id',
            'a.lead_id',
            'a.masv',
            'a.status AS attempt_status',
            'a.score',
            'a.submitted_at',
            'a.created_at AS registered_at',
            'e.pass_score',
            'e.title AS exam_title',
            'lhp.ten_lop AS class_name',
            DB::raw("{$participantNameExpr} AS participant_name"),
            DB::raw("{$participantEmailExpr} AS participant_email"),
            DB::raw("{$participantPhoneExpr} AS participant_phone"),
            'l.nguon AS lead_source',
            'l.trang_thai AS lead_status',
            'l.converted_to_masv',
        ];
    }

    /**
     * Apply advanced filters on mock-test registrations.
     *
     * @param Builder $query
     * @param array $filters
     * @param array $expressions
     *
     * @return void
     */
    private function applyAttemptFilters(Builder $query, array $filters, array $expressions): void
    {
        $rules = $filters['rules_array'] ?? [];
        $logicalOperator = $filters['filter_logical_operator'] ?? CenterLeadConstants::OPERATOR_AND;

        $this->applyDynamicRules($query, $rules, $logicalOperator, $expressions);

        if (!empty($filters['participant_type_override'])) {
            $query->whereRaw($expressions['participant_type'] . ' = ?', [$filters['participant_type_override']]);
        }
    }

    /**
     * Apply dynamic rules to the builder query.
     *
     * @param Builder $query
     * @param array $rules
     * @param string $logicalOperator
     * @param array $expressions
     *
     * @return void
     */
    private function applyDynamicRules(Builder $query, array $rules, string $logicalOperator, array $expressions): void
    {
        if (empty($rules)) {
            return;
        }

        $logicalOperator = CenterLeadConstants::OPERATOR_OR === strtoupper($logicalOperator) ? CenterLeadConstants::OPERATOR_OR : CenterLeadConstants::OPERATOR_AND;

        $query->where(function (Builder $q) use ($rules, $logicalOperator, $expressions) {
            foreach ($rules as $index => $rule) {
                $boolean = (0 === $index)
                    ? CenterLeadConstants::SQL_BOOLEAN_AND
                    : (CenterLeadConstants::OPERATOR_OR === $logicalOperator
                        ? CenterLeadConstants::SQL_BOOLEAN_OR
                        : CenterLeadConstants::SQL_BOOLEAN_AND);
                $field = $rule['field'];
                $operator = $rule['operator'];
                $value = $rule['value'];

                $sqlField = $this->getSqlFieldExpression($field, $expressions);
                $this->compileRule($q, $sqlField, $operator, $value, $boolean, $field, $expressions);
            }
        });
    }

    /**
     * Compile a single rule and add to where query.
     *
     * @param Builder $q
     * @param string $sqlField
     * @param string $operator
     * @param mixed $value
     * @param string $boolean
     * @param string $field
     * @param array $expressions
     *
     * @return void
     */
    private function compileRule(
        Builder $q,
        string $sqlField,
        string $operator,
        mixed $value,
        string $boolean,
        string $field,
        array $expressions
    ): void {
        if (CenterLeadConstants::FIELD_SEARCH === $field) {
            $this->compileSearchRule($q, $operator, (string)$value, $boolean, $expressions);

            return;
        }

        if (CenterLeadConstants::FIELD_RESULT === $field) {
            $this->compileResultRule($q, $operator, (string)$value, $boolean);

            return;
        }

        if (CenterLeadConstants::FIELD_SOURCE === $field && CenterLeadConstants::SOURCE_INTERNAL_STUDENT === $value) {
            $this->compileInternalStudentSourceRule($q, $operator, $boolean, $expressions['participant_type']);

            return;
        }

        $this->compileStandardOperator($q, $sqlField, $operator, $value, $boolean);
    }

    /**
     * Compile search filter rule.
     *
     * @param Builder $q
     * @param string $operator
     * @param string $value
     * @param string $boolean
     * @param array $expressions
     *
     * @return void
     */
    private function compileSearchRule(
        Builder $q,
        string $operator,
        string $value,
        string $boolean,
        array $expressions
    ): void {
        $keyword = "%{$value}%";
        $searchSql = '(' . $expressions['participant_name'] . ' LIKE ? ' .
                     'OR ' . $expressions['participant_email'] . ' LIKE ? ' .
                     'OR ' . $expressions['participant_phone'] . ' LIKE ? ' .
                     'OR a.masv LIKE ? ' .
                     'OR e.title LIKE ? ' .
                     'OR lhp.ten_lop LIKE ?)';

        if (CenterLeadConstants::OPERATOR_NOT_CONTAINS === $operator) {
            $searchSql = "NOT {$searchSql}";
        }

        $q->whereRaw($searchSql, [$keyword, $keyword, $keyword, $keyword, $keyword, $keyword], $boolean);
    }

    /**
     * Compile result filter rule.
     *
     * @param Builder $q
     * @param string $operator
     * @param string $value
     * @param string $boolean
     *
     * @return void
     */
    private function compileResultRule(Builder $q, string $operator, string $value, string $boolean): void
    {
        $submittedStatuses = "'" . CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED . "', '" . CenterLeadConstants::ATTEMPT_STATUS_GRADED . "'";

        $conditionSql = match ($value) {
            CenterLeadConstants::RESULT_PASSED => "(a.status IN ({$submittedStatuses}) AND a.score IS NOT NULL AND a.score >= e.pass_score)",
            CenterLeadConstants::RESULT_FAILED => "(a.status IN ({$submittedStatuses}) AND a.score IS NOT NULL AND a.score < e.pass_score)",
            CenterLeadConstants::RESULT_NOT_SUBMITTED => "(a.status NOT IN ({$submittedStatuses}))",
            default => '',
        };

        if ('' === $conditionSql) {
            return;
        }

        if (CenterLeadConstants::OPERATOR_NOT_EQUALS === $operator) {
            $conditionSql = "NOT {$conditionSql}";
        }

        $q->whereRaw($conditionSql, [], $boolean);
    }

    /**
     * Compile internal student lead source rule.
     *
     * @param Builder $q
     * @param string $operator
     * @param string $boolean
     * @param string $participantTypeExpr
     *
     * @return void
     */
    private function compileInternalStudentSourceRule(
        Builder $q,
        string $operator,
        string $boolean,
        string $participantTypeExpr
    ): void {
        $comparison = (CenterLeadConstants::OPERATOR_EQUALS === $operator) ? '=' : '!=';
        $q->whereRaw("{$participantTypeExpr} {$comparison} '" . CenterLeadConstants::PARTICIPANT_TYPE_STUDENT . "'", [], $boolean);
    }

    /**
     * Compile standard field operator rule.
     *
     * @param Builder $q
     * @param string $sqlField
     * @param string $operator
     * @param mixed $value
     * @param string $boolean
     *
     * @return void
     */
    private function compileStandardOperator(
        Builder $q,
        string $sqlField,
        string $operator,
        mixed $value,
        string $boolean
    ): void {
        [$sql, $bindings] = match ($operator) {
            CenterLeadConstants::OPERATOR_EQUALS => ["{$sqlField} = ?", [$value]],
            CenterLeadConstants::OPERATOR_NOT_EQUALS => ["{$sqlField} != ?", [$value]],
            CenterLeadConstants::OPERATOR_CONTAINS => ["{$sqlField} LIKE ?", ["%{$value}%"]],
            CenterLeadConstants::OPERATOR_NOT_CONTAINS => ["{$sqlField} NOT LIKE ?", ["%{$value}%"]],
            CenterLeadConstants::OPERATOR_STARTS_WITH => ["{$sqlField} LIKE ?", ["{$value}%"]],
            CenterLeadConstants::OPERATOR_ENDS_WITH => ["{$sqlField} LIKE ?", ["%{$value}"]],
            CenterLeadConstants::OPERATOR_GREATER_THAN => ["{$sqlField} > ?", [$value]],
            CenterLeadConstants::OPERATOR_GREATER_THAN_OR_EQUALS => ["{$sqlField} >= ?", [$value]],
            CenterLeadConstants::OPERATOR_LESS_THAN => ["{$sqlField} < ?", [$value]],
            CenterLeadConstants::OPERATOR_LESS_THAN_OR_EQUALS => ["{$sqlField} <= ?", [$value]],
            CenterLeadConstants::OPERATOR_BETWEEN => ["({$sqlField} BETWEEN ? AND ?)", [(string)($value[0] ?? ''), (string)($value[1] ?? '')]],
            CenterLeadConstants::OPERATOR_IS_EMPTY => ["({$sqlField} IS NULL OR {$sqlField} = '')", []],
            CenterLeadConstants::OPERATOR_IS_NOT_EMPTY => ["({$sqlField} IS NOT NULL AND {$sqlField} != '')", []],
            default => [null, []],
        };

        if ($sql) {
            $q->whereRaw($sql, $bindings, $boolean);
        }
    }

    /**
     * Map field to table column expression.
     *
     * @param string $field
     * @param array $expressions
     *
     * @return string
     */
    private function getSqlFieldExpression(string $field, array $expressions): string
    {
        return match ($field) {
            CenterLeadConstants::FIELD_PARTICIPANT_NAME => $expressions['participant_name'],
            CenterLeadConstants::FIELD_PARTICIPANT_EMAIL => $expressions['participant_email'],
            CenterLeadConstants::FIELD_PARTICIPANT_PHONE => $expressions['participant_phone'],
            CenterLeadConstants::FIELD_PARTICIPANT_TYPE => $expressions['participant_type'],
            CenterLeadConstants::FIELD_MASV => 'a.masv',
            CenterLeadConstants::FIELD_EXAM_ID => 'a.exam_id',
            CenterLeadConstants::FIELD_ATTEMPT_STATUS => 'a.status',
            CenterLeadConstants::FIELD_LEAD_STATUS => 'l.trang_thai',
            CenterLeadConstants::FIELD_SOURCE => 'l.nguon',
            CenterLeadConstants::FIELD_REGISTERED_AT => 'a.created_at',
            CenterLeadConstants::FIELD_SCORE => 'a.score',
            default => 'a.id',
        };
    }

    /**
     * Count summary rows after filters.
     *
     * @param array $filters
     *
     * @return int
     */
    private function countSummaryRows(array $filters): int
    {
        return $this->countDistinctParticipants($filters);
    }

    /**
     * Count distinct participants.
     *
     * @param array $filters
     * @param array $additionalSelects
     * @param \Closure|null $queryModifier
     *
     * @return int
     */
    private function countDistinctParticipants(array $filters, array $additionalSelects = [], ?\Closure $queryModifier = null): int
    {
        $participantTypeExpr = $this->participantTypeExpression('a');
        $keyExpr = "CASE WHEN {$participantTypeExpr} = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' THEN CONCAT('guest-', COALESCE(a.lead_id, 0)) ELSE CONCAT('student-', COALESCE(a.masv, '')) END";

        $selects = [DB::raw("{$keyExpr} AS participant_key")];

        if (!empty($additionalSelects)) {
            $selects = array_merge($selects, $additionalSelects);
        }

        $attemptQuery = $this->buildMockAttemptQuery($filters, $selects);

        $query = DB::query()->fromSub($attemptQuery, 'attempts');

        if (null !== $queryModifier) {
            $queryModifier($query);
        }

        return $query->count(DB::raw('DISTINCT participant_key'));
    }

    /**
     * Build participant type SQL expression.
     *
     * @param string $attemptAlias
     *
     * @return string
     */
    private function participantTypeExpression(string $attemptAlias): string
    {
        return "CASE WHEN ({$attemptAlias}.participant_type = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' OR ({$attemptAlias}.participant_type IS NULL AND {$attemptAlias}.lead_id IS NOT NULL)) THEN '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' ELSE '" . CenterLeadConstants::PARTICIPANT_TYPE_STUDENT . "' END";
    }

    /**
     * Build participant name SQL expression.
     *
     * @param string $attemptAlias
     *
     * @return string
     */
    private function participantNameExpression(string $attemptAlias): string
    {
        $participantTypeExpr = $this->participantTypeExpression($attemptAlias);

        return "CASE WHEN {$participantTypeExpr} = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' THEN COALESCE(NULLIF(l.ho_ten, ''), 'Khách vãng lai') ELSE COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))), ''), {$attemptAlias}.masv, 'Học viên nội bộ') END";
    }

    /**
     * Build participant email SQL expression.
     *
     * @param string $attemptAlias
     *
     * @return string
     */
    private function participantEmailExpression(string $attemptAlias): string
    {
        $participantTypeExpr = $this->participantTypeExpression($attemptAlias);

        return "CASE WHEN {$participantTypeExpr} = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' THEN l.email ELSE sv.email END";
    }

    /**
     * Build participant phone SQL expression.
     *
     * @param string $attemptAlias
     *
     * @return string
     */
    private function participantPhoneExpression(string $attemptAlias): string
    {
        $participantTypeExpr = $this->participantTypeExpression($attemptAlias);

        return "CASE WHEN {$participantTypeExpr} = '" . CenterLeadConstants::PARTICIPANT_TYPE_GUEST . "' THEN l.phone ELSE sv.dienthoai END";
    }

    /**
     * Build query-string filters for paginator links.
     *
     * @param array $filters
     *
     * @return array
     */
    private function buildAppendFilters(array $filters): array
    {
        return array_filter($filters, function ($value, string $key) {
            return 'rules_array' !== $key && null !== $value && '' !== $value;
        }, ARRAY_FILTER_USE_BOTH);
    }

    /**
     * Select columns used by the lead order list.
     *
     * @return array
     */
    private function orderColumns(): array
    {
        return [
            'id',
            'lead_id',
            'order_code',
            'trang_thai',
            'thanh_toan',
            'created_at',
        ];
    }

    /**
     * Select columns used by the lead order item table.
     *
     * @return array
     */
    private function orderItemColumns(): array
    {
        return [
            'id',
            'order_id',
            'khoa_hoc_id',
            'ten_khoa_hoc',
            'don_gia',
            'created_at',
        ];
    }

    /**
     * Attempt password login via table_center_leads and return student.
     *
     * @param object $lead
     *
     * @return AppUser
     */
    public function resolveStudentFromLead(object $lead): AppUser
    {
        return $this->findOrCreateStudentFromLead($lead);
    }

    /**
     * Find or create student from lead.
     *
     * @param object $lead
     *
     * @return AppUser
     */
    private function findOrCreateStudentFromLead(object $lead): AppUser
    {
        $student = AppUser::where('email', $lead->email)->first();

        if ($student) {
            DB::table('table_center_leads')->where('id', $lead->id)->update([
                'converted_to_masv' => $student->masv,
                'converted_at' => now(),
                'trang_thai' => 'converted',
            ]);

            /** @var AppUser $student */
            return $student;
        }

        $student = AppUser::create([
            'masv' => 'LEAD_' . $lead->id,
            'email' => $lead->email,
            'hodem' => $this->extractHodem($lead->ho_ten),
            'ten' => $this->extractTen($lead->ho_ten),
            'password' => $lead->password,
            'is_center' => 1,
            'is_activated' => 1,
            'dienthoai' => $lead->phone,
        ]);

        DB::table('table_center_leads')->where('id', $lead->id)->update([
            'converted_to_masv' => $student->masv,
            'converted_at' => now(),
            'trang_thai' => 'converted',
        ]);

        return $student;
    }

    /**
     * Attempt social login and return auth attributes.
     *
     * @param string $provider
     * @param string $socialId
     * @param string|null $email
     * @param string|null $name
     * @param string|null $avatar
     *
     * @return array|null
     */
    public function attemptSocialLogin(string $provider, string $socialId, ?string $email, ?string $name, ?string $avatar): ?array
    {
        $socialColumn = 'google' === $provider ? 'google_id' : 'apple_id';
        $normalizedEmail = null !== $email ? trim($email) : '';

        $lead = DB::table('table_center_leads')
            ->where($socialColumn, $socialId)
            ->first();

        if (!$lead && '' !== $normalizedEmail) {
            $lead = DB::table('table_center_leads')
                ->where('email', $normalizedEmail)
                ->first();
        }

        $isNew = false;

        if ($lead) {
            DB::table('table_center_leads')->where('id', $lead->id)->update([
                $socialColumn => $socialId,
                'social_provider' => $provider,
                'last_login_at' => now(),
                'avatar_url' => $avatar ?: $lead->avatar_url,
            ]);
        } else {
            if ('' === $normalizedEmail) {
                return null;
            }

            $isNew = true;
            $leadId = DB::table('table_center_leads')->insertGetId([
                'email' => $normalizedEmail,
                'ho_ten' => $name,
                $socialColumn => $socialId,
                'social_provider' => $provider,
                'avatar_url' => $avatar,
                'nguon' => 'mobile_' . $provider,
                'trang_thai' => 'active',
                'last_login_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $lead = DB::table('table_center_leads')->find($leadId);
        }

        if (!empty($lead->converted_to_masv)) {
            $student = AppUser::where('masv', $lead->converted_to_masv)->first();

            if ($student) {
                $student->update([
                    'google_id' => 'google' === $provider ? $socialId : $student->google_id,
                    'social_provider' => $provider,
                    'avatar_url' => $avatar ?: $student->avatar_url,
                ]);

                return [
                    'authenticatable' => $student,
                    'role' => 'student',
                    'profile' => $this->buildStudentProfile($student, $lead),
                    'is_new' => false,
                ];
            }
        }

        $student = $this->findOrCreateStudentFromLead($lead);

        $student->update([
            'google_id' => 'google' === $provider ? $socialId : $student->google_id,
            'social_provider' => $provider,
            'avatar_url' => $avatar ?: $student->avatar_url,
        ]);

        return [
            'authenticatable' => $student,
            'role' => 'student',
            'profile' => $this->buildStudentProfile($student, $lead),
            'is_new' => $isNew,
        ];
    }

    /**
     * Build student profile array.
     *
     * @param AppUser $student
     * @param object|null $lead
     *
     * @return array
     */
    public function buildStudentProfile(AppUser $student, ?object $lead = null): array
    {
        return [
            'id' => $student->id,
            'masv' => $student->masv,
            'name' => $student->full_name,
            'email' => $student->email,
            'phone' => $student->dienthoai,
            'avatar' => $student->avatar_url,
            'lead_id' => $lead->id ?? null,
        ];
    }

    /**
     * Extract hodem from full name.
     *
     * @param string|null $fullName
     *
     * @return string
     */
    private function extractHodem(?string $fullName): string
    {
        if (!$fullName) {
            return '';
        }

        $parts = explode(' ', trim($fullName));
        array_pop($parts);

        return implode(' ', $parts);
    }

    /**
     * Extract ten (last word) from full name.
     *
     * @param string|null $fullName
     *
     * @return string
     */
    private function extractTen(?string $fullName): string
    {
        if (!$fullName) {
            return '';
        }

        $parts = explode(' ', trim($fullName));

        return end($parts);
    }
}
