<?php

namespace App\Handler\Center;

use App\Constants\CenterLeadConstants;
use App\Repository\Center\CenterLeadRepository;
use App\Services\Center\LeadConversionService;
use App\Services\Center\CenterLeadCleanupAccessService;
use App\Validators\Request\CenterLeadValidator;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterLeadHandler
{
    private const TEST_LEAD_PREVIEW_SESSION = 'test_lead_cleanup_preview';

    public function __construct(
        private readonly LeadConversionService $conversionService,
        private readonly CenterLeadRepository $leadRepository,
        private readonly CenterLeadValidator $validator,
        private readonly CenterLeadCleanupAccessService $cleanupAccess
    ) {
    }

    /**
     * Get aggregated mock-test participant data and filters.
     *
     * @param array $filters
     * @param string|null $listUrl
     *
     * @return array
     */
    public function getListData(array $filters = [], ?string $listUrl = null): array
    {
        $validatedFilters = $this->validator->validateIndex($filters);
        $normalizedFilters = $this->normalizeFilters($validatedFilters);

        return [
            'participants' => $this->leadRepository->paginateParticipants($normalizedFilters),
            'stats' => $this->leadRepository->getParticipantStats([]),
            'filters' => $normalizedFilters,
            'exams' => $this->leadRepository->getMockTestOptions(),
            'sources' => $this->leadRepository->getLeadSources(),
            'leadStatusLabels' => CenterLeadConstants::getLeadStatusLabels(),
            'leadStatusClasses' => CenterLeadConstants::getLeadStatusClasses(),
            'leadStatusSelectOptions' => [
                CenterLeadConstants::STATUS_NEW => 'Mới',
                CenterLeadConstants::STATUS_CONTACTED => 'Đã liên hệ',
                CenterLeadConstants::STATUS_REJECTED => 'Từ chối',
            ],
            'statusConverted' => CenterLeadConstants::STATUS_CONVERTED,
            'resultLabels' => CenterLeadConstants::getResultLabels(),
            'sourceLabels' => CenterLeadConstants::getSourceLabels(),
            'listUrl' => $listUrl ?: route('center.leads.index'),
        ];
    }

    /**
     * Stream CSV export payload for mock-test participants.
     *
     * @param array $filters
     *
     * @return StreamedResponse
     */
    public function exportCsv(array $filters = []): StreamedResponse
    {
        $validatedFilters = $this->validator->validateIndex($filters);
        $normalizedFilters = $this->normalizeFilters($validatedFilters);
        $filename = 'leads_thi_thu_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Loai doi tuong', 'Ho ten', 'Ma SV', 'Email', 'So dien thoai', 'Lead ID',
            'Nguon', 'Trang thai lead', 'Ma SV chuyen doi', 'So bai thi thu',
            'Danh sach bai thi', 'Tong luot', 'Luot da nop', 'Luot dat',
            'Diem cao nhat', 'Dang ky dau tien', 'Dang ky gan nhat', 'Nop bai gan nhat',
        ];

        return response()->stream(function () use ($normalizedFilters, $headers) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);

            foreach ($this->leadRepository->streamExportParticipants($normalizedFilters) as $participant) {
                fputcsv($file, $this->mapExportRow($participant));
            }

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Get detail data for a lead.
     *
     * @param int $id
     * @param mixed $returnTo
     *
     * @return array|null
     */
    public function getDetailData(int $id, mixed $returnTo = null): ?array
    {
        $lead = $this->leadRepository->getLeadById($id);

        if (!$lead) {
            return null;
        }

        return [
            'lead' => $lead,
            'orders' => $this->leadRepository->getOrdersByLeadIds([$id]),
            ...$this->buildExamAttemptPayload([$id], !empty($lead->converted_to_masv) ? (string)$lead->converted_to_masv : null),
            'isStudentParticipant' => false,
            'statusMeta' => CenterLeadConstants::getStatusMeta($lead->trang_thai),
            'genderLabel' => CenterLeadConstants::getGenderLabel($lead->gioi_tinh ?? null),
            'backUrl' => $this->resolveBackUrl($returnTo),
        ];
    }

    /**
     * Get detail data for one internal student.
     *
     * @param string $masv
     * @param mixed $returnTo
     *
     * @return array|null
     */
    public function getStudentDetailData(string $masv, mixed $returnTo = null): ?array
    {
        $student = $this->leadRepository->getStudentByMasv($masv);

        if (!$student) {
            return null;
        }

        $linkedLeads = $this->leadRepository->getLinkedLeadsByMasv($masv);

        $leadData = $this->mapStudentLeadData($student, $linkedLeads->first(), $masv);

        return [
            'lead' => $leadData,
            'orders' => $this->leadRepository->getOrdersByLeadIds($linkedLeads->pluck('id')->map(fn ($id) => (int)$id)->all()),
            ...$this->buildExamAttemptPayload($linkedLeads->pluck('id')->map(fn ($id) => (int)$id)->all(), $masv),
            'isStudentParticipant' => true,
            'statusMeta' => CenterLeadConstants::getStatusMeta($leadData->trang_thai ?? null),
            'genderLabel' => CenterLeadConstants::getGenderLabel($student->gioitinh ?? null),
            'backUrl' => $this->resolveBackUrl($returnTo),
        ];
    }

    /**
     * Update status and note of a lead.
     *
     * @param int $id
     * @param string $status
     * @param string|null $note
     *
     * @return bool
     */
    public function updateStatus(int $id, string $status, ?string $note = null): bool
    {
        $validated = $this->validator->validateUpdateStatus([
            'trang_thai' => $status,
            'ghi_chu' => $note,
        ]);

        return $this->leadRepository->updateLeadStatusAndNote(
            $id,
            (string)$validated['trang_thai'],
            $validated['ghi_chu'] ?? null
        );
    }

    /**
     * Convert a lead to a student.
     *
     * @param int $id
     *
     * @return array
     */
    public function convertLead(int $id): array
    {
        $lead = $this->leadRepository->getLeadById($id);

        if (!$lead) {
            return ['ok' => false, 'msg' => 'Không tìm thấy lead.'];
        }

        if (CenterLeadConstants::STATUS_CONVERTED === $lead->trang_thai) {
            return ['ok' => false, 'msg' => 'Lead đã được chuyển đổi trước đó.'];
        }

        $masv = $this->conversionService->convertLead($id);

        if (!$masv) {
            return ['ok' => false, 'msg' => 'Không thể chuyển đổi lead.'];
        }

        $this->conversionService->enrollInPurchasedClasses($masv, $id);

        return ['ok' => true, 'masv' => $masv];
    }

    /**
     * Delete a lead.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroy(int $id): void
    {
        $this->leadRepository->deleteLead($id);
    }

    /**
     * Prepare a session-bound preview of the cleanup.
     *
     * @param Request $request
     *
     * @return array
     */
    public function previewTestLeadCleanup(Request $request): array
    {
        abort_unless($this->cleanupAccess->canManage($request), 403);

        $registrationIds = null;
        if ($request->query->has('registration_ids')) {
            abort_unless($request->hasValidSignature(false), 403, 'Vui lòng mở lại bản xem trước từ trang Nguồn học viên.');
            $validated = $this->validator->validateRegistrationCleanupPreview($request);
            $registrationIds = array_map('intval', $validated['registration_ids']);
        }

        $batch = $this->leadRepository->previewTestLeadCleanup($registrationIds);
        $request->session()->put(self::TEST_LEAD_PREVIEW_SESSION, [
            'fingerprint' => $batch['fingerprint'],
            'expires_at' => now()->addMinutes(10)->timestamp,
            'registration_ids' => $registrationIds,
        ]);

        return [
            'leads' => $batch['leads'],
            'attemptCounts' => $batch['attempt_counts'],
            'leadCount' => $batch['leads']->count(),
            'attemptCount' => $batch['attempts']->count(),
            'blockedLeads' => $batch['blocked_leads'],
            'previewFingerprint' => $batch['fingerprint'],
            'cleanupBackUrl' => $this->testLeadCleanupBackUrl(null !== $registrationIds),
        ];
    }

    /**
     * Execute an unexpired cleanup preview for the current administrator.
     *
     * @param Request $request
     *
     * @return array
     */
    public function cleanTestLeads(Request $request): array
    {
        abort_unless($this->cleanupAccess->canManage($request), 403);

        $selection = $this->validator->validateTestLeadCleanup($request);
        $preview = $request->session()->pull(self::TEST_LEAD_PREVIEW_SESSION);
        abort_unless(
            is_array($preview)
            && now()->timestamp < $preview['expires_at']
            && $preview['fingerprint'] === $selection['preview_fingerprint'],
            409,
            'Vui lòng mở lại bản xem trước.'
        );

        $backupId = $this->leadRepository->deleteTestLeadBatch(
            $preview['fingerprint'],
            array_map('intval', $selection['lead_ids']),
            $preview['registration_ids'] ?? null
        );

        return [
            'message' => "Đã dọn hồ sơ test và các lượt thi liên quan. Mã bản sao lưu: {$backupId}.",
            'back_url' => $this->testLeadCleanupBackUrl(null !== ($preview['registration_ids'] ?? null)),
        ];
    }

    /**
     * Return to the list where the cleanup preview was opened.
     *
     * @param bool $registrations
     *
     * @return string
     */
    private function testLeadCleanupBackUrl(bool $registrations): string
    {
        return $registrations
            ? route('ad.center.referral.index', ['q' => 'test'])
            : route('center.leads.index');
    }

    /**
     * Build exam-attempt payload for a participant.
     *
     * @param array $leadIds
     * @param string|null $masv
     *
     * @return array
     */
    private function buildExamAttemptPayload(array $leadIds, ?string $masv): array
    {
        $submittedAttempts = $this->leadRepository->getSubmittedExamAttempts($leadIds, $masv);

        $previousScore = null;
        $examAttempts = $submittedAttempts->map(function (object $attempt, int $index) use (&$previousScore) {
            $attempt->attempt_number = $index + 1;

            $score = null !== $attempt->score ? (float)$attempt->score : null;
            $attempt->score_change = null !== $score && null !== $previousScore
                ? $score - $previousScore
                : null;

            $previousScore = $score;

            return $attempt;
        })->sortByDesc('attempt_number')->values();

        return [
            'examAttempts' => $examAttempts,
            'examStats' => [
                'attempt_count' => $examAttempts->count(),
                'submitted_count' => $examAttempts->count(),
                'best_score' => $examAttempts->max('score'),
                'latest_score' => $submittedAttempts->last()?->score,
            ],
        ];
    }

    /**
     * Resolve a safe list URL for the detail-page back action.
     *
     * @param mixed $returnTo
     *
     * @return string
     */
    private function resolveBackUrl(mixed $returnTo): string
    {
        $defaultUrl = route('center.leads.index');

        if (!is_string($returnTo) || !str_starts_with($returnTo, '/')) {
            return $defaultUrl;
        }

        $returnPath = parse_url($returnTo, PHP_URL_PATH);
        $allowedPaths = [
            parse_url(route('center.leads.index'), PHP_URL_PATH),
            parse_url(route('ad.center.referral.index'), PHP_URL_PATH),
        ];

        return in_array($returnPath, $allowedPaths, true) ? $returnTo : $defaultUrl;
    }

    /**
     * Normalize request filters.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeFilters(array $filters): array
    {
        $logicalOperator = strtoupper(trim((string)($filters['filter_logical_operator'] ?? CenterLeadConstants::OPERATOR_AND)));

        if (!in_array($logicalOperator, [CenterLeadConstants::OPERATOR_AND, CenterLeadConstants::OPERATOR_OR], true)) {
            $logicalOperator = CenterLeadConstants::OPERATOR_AND;
        }

        $rules = $this->parseFilterRulesJson($filters['filter_rules'] ?? '');

        if (empty($rules)) {
            $rules = $this->buildDefaultRules($filters);
        }

        $perPage = (int)($filters['per_page'] ?? CenterLeadConstants::DEFAULT_PER_PAGE);

        if (!in_array($perPage, CenterLeadConstants::ALLOWED_PER_PAGES, true)) {
            $perPage = CenterLeadConstants::DEFAULT_PER_PAGE;
        }

        return [
            'filter_rules' => json_encode($rules, JSON_UNESCAPED_UNICODE),
            'filter_logical_operator' => $logicalOperator,
            'rules_array' => $rules,
            'per_page' => $perPage,
        ];
    }

    /**
     * Parse filter rules from JSON string.
     *
     * @param string $rulesJson
     *
     * @return array
     */
    private function parseFilterRulesJson(string $rulesJson): array
    {
        if ('' === $rulesJson) {
            return [];
        }

        $decoded = json_decode($rulesJson, true);

        return is_array($decoded) ? $this->normalizeRules($decoded) : [];
    }

    /**
     * Build default rules from filters.
     *
     * @param array $filters
     *
     * @return array
     */
    private function buildDefaultRules(array $filters): array
    {
        $rules = [];

        $this->addRule($rules, CenterLeadConstants::FIELD_SEARCH, CenterLeadConstants::OPERATOR_CONTAINS, trim((string)($filters['search'] ?? '')));

        $examId = $this->normalizePositiveInt($filters['exam_id'] ?? null);
        $this->addRule($rules, CenterLeadConstants::FIELD_EXAM_ID, CenterLeadConstants::OPERATOR_EQUALS, null !== $examId ? (string)$examId : null);

        $this->addRule($rules, CenterLeadConstants::FIELD_PARTICIPANT_TYPE, CenterLeadConstants::OPERATOR_EQUALS, trim((string)($filters['participant_type'] ?? '')));
        $this->addRule($rules, CenterLeadConstants::FIELD_ATTEMPT_STATUS, CenterLeadConstants::OPERATOR_EQUALS, trim((string)($filters['attempt_status'] ?? '')));
        $this->addRule($rules, CenterLeadConstants::FIELD_LEAD_STATUS, CenterLeadConstants::OPERATOR_EQUALS, trim((string)($filters['lead_status'] ?? ($filters['trang_thai'] ?? ''))));
        $this->addRule($rules, CenterLeadConstants::FIELD_SOURCE, CenterLeadConstants::OPERATOR_EQUALS, trim((string)($filters['source'] ?? '')));
        $this->addRule($rules, CenterLeadConstants::FIELD_RESULT, CenterLeadConstants::OPERATOR_EQUALS, trim((string)($filters['result'] ?? '')));

        $dateFrom = trim((string)($filters['date_from'] ?? ''));
        $dateTo = trim((string)($filters['date_to'] ?? ''));

        if ('' !== $dateFrom && '' !== $dateTo) {
            $rules[] = ['field' => CenterLeadConstants::FIELD_REGISTERED_AT, 'operator' => CenterLeadConstants::OPERATOR_BETWEEN, 'value' => [$dateFrom, $dateTo]];
        } elseif ('' !== $dateFrom) {
            $rules[] = ['field' => CenterLeadConstants::FIELD_REGISTERED_AT, 'operator' => CenterLeadConstants::OPERATOR_GREATER_THAN_OR_EQUALS, 'value' => $dateFrom];
        } elseif ('' !== $dateTo) {
            $rules[] = ['field' => CenterLeadConstants::FIELD_REGISTERED_AT, 'operator' => CenterLeadConstants::OPERATOR_LESS_THAN_OR_EQUALS, 'value' => $dateTo];
        }

        $scoreMin = $this->normalizeNumeric($filters['score_min'] ?? null);
        $scoreMax = $this->normalizeNumeric($filters['score_max'] ?? null);

        if (null !== $scoreMin && null !== $scoreMax) {
            $rules[] = ['field' => CenterLeadConstants::FIELD_SCORE, 'operator' => CenterLeadConstants::OPERATOR_BETWEEN, 'value' => [$scoreMin, $scoreMax]];
        } elseif (null !== $scoreMin) {
            $rules[] = ['field' => CenterLeadConstants::FIELD_SCORE, 'operator' => CenterLeadConstants::OPERATOR_GREATER_THAN_OR_EQUALS, 'value' => (string)$scoreMin];
        } elseif (null !== $scoreMax) {
            $rules[] = ['field' => CenterLeadConstants::FIELD_SCORE, 'operator' => CenterLeadConstants::OPERATOR_LESS_THAN_OR_EQUALS, 'value' => (string)$scoreMax];
        }

        return $rules;
    }

    /**
     * Add a filter rule to the rules array if value is not empty.
     *
     * @param array &$rules
     * @param string $field
     * @param string $operator
     * @param mixed $value
     *
     * @return void
     */
    private function addRule(array &$rules, string $field, string $operator, mixed $value): void
    {
        if (null === $value || '' === $value) {
            return;
        }

        $rules[] = [
            'field' => $field,
            'operator' => $operator,
            'value' => $value,
        ];
    }

    /**
     * Normalize the parsed dynamic filter rules.
     *
     * @param array $rules
     *
     * @return array
     */
    private function normalizeRules(array $rules): array
    {
        $validFields = [
            CenterLeadConstants::FIELD_SEARCH,
            CenterLeadConstants::FIELD_PARTICIPANT_NAME,
            CenterLeadConstants::FIELD_PARTICIPANT_EMAIL,
            CenterLeadConstants::FIELD_PARTICIPANT_PHONE,
            CenterLeadConstants::FIELD_MASV,
            CenterLeadConstants::FIELD_EXAM_ID,
            CenterLeadConstants::FIELD_PARTICIPANT_TYPE,
            CenterLeadConstants::FIELD_ATTEMPT_STATUS,
            CenterLeadConstants::FIELD_LEAD_STATUS,
            CenterLeadConstants::FIELD_SOURCE,
            CenterLeadConstants::FIELD_RESULT,
            CenterLeadConstants::FIELD_REGISTERED_AT,
            CenterLeadConstants::FIELD_SCORE,
        ];

        $validOperators = [
            CenterLeadConstants::OPERATOR_EQUALS,
            CenterLeadConstants::OPERATOR_NOT_EQUALS,
            CenterLeadConstants::OPERATOR_CONTAINS,
            CenterLeadConstants::OPERATOR_NOT_CONTAINS,
            CenterLeadConstants::OPERATOR_STARTS_WITH,
            CenterLeadConstants::OPERATOR_ENDS_WITH,
            CenterLeadConstants::OPERATOR_GREATER_THAN,
            CenterLeadConstants::OPERATOR_GREATER_THAN_OR_EQUALS,
            CenterLeadConstants::OPERATOR_LESS_THAN,
            CenterLeadConstants::OPERATOR_LESS_THAN_OR_EQUALS,
            CenterLeadConstants::OPERATOR_BETWEEN,
            CenterLeadConstants::OPERATOR_IS_EMPTY,
            CenterLeadConstants::OPERATOR_IS_NOT_EMPTY,
        ];

        $normalized = [];

        foreach ($rules as $rule) {
            if (!is_array($rule)) {
                continue;
            }

            $field = trim((string)($rule['field'] ?? ''));
            $operator = trim((string)($rule['operator'] ?? ''));
            $value = $rule['value'] ?? null;

            if (!in_array($field, $validFields, true) || !in_array($operator, $validOperators, true)) {
                continue;
            }

            if (CenterLeadConstants::OPERATOR_BETWEEN === $operator) {
                if (!is_array($value)) {
                    $value = [$value, $value];
                }

                $val1 = trim((string)($value[0] ?? ''));
                $val2 = trim((string)($value[1] ?? ''));
                $value = [$val1, $val2];
            } elseif (CenterLeadConstants::OPERATOR_IS_EMPTY !== $operator && CenterLeadConstants::OPERATOR_IS_NOT_EMPTY !== $operator) {
                if (is_array($value)) {
                    $value = implode(',', $value);
                }

                $value = trim((string)$value);
            }

            $normalized[] = [
                'field' => $field,
                'operator' => $operator,
                'value' => $value,
            ];
        }

        return $normalized;
    }

    /**
     * Normalize positive integer filter.
     *
     * @param mixed $value
     *
     * @return int|null
     */
    private function normalizePositiveInt(mixed $value): ?int
    {
        if (null === $value || '' === $value) {
            return null;
        }

        $normalized = (int)$value;

        return $normalized > 0 ? $normalized : null;
    }

    /**
     * Normalize numeric filter.
     *
     * @param mixed $value
     *
     * @return float|null
     */
    private function normalizeNumeric(mixed $value): ?float
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        return (float)$value;
    }

    /**
     * Map participant type to a human label.
     *
     * @param string|null $participantType
     *
     * @return string
     */
    private function mapParticipantTypeLabel(?string $participantType): string
    {
        return CenterLeadConstants::PARTICIPANT_TYPE_GUEST === $participantType ? 'Khách vãng lai' : 'Học viên nội bộ';
    }

    /**
     * Map lead source to a human label.
     *
     * @param string|null $source
     * @param string|null $participantType
     *
     * @return string
     */
    private function mapLeadSourceLabel(?string $source, ?string $participantType): string
    {
        if (CenterLeadConstants::PARTICIPANT_TYPE_STUDENT === $participantType) {
            return 'Học viên nội bộ';
        }

        return match ($source) {
            CenterLeadConstants::SOURCE_PUBLIC_EXAM => 'Thi thử công khai',
            CenterLeadConstants::SOURCE_WEB => 'Website',
            default => $source ?: 'Khác',
        };
    }

    /**
     * Map lead status to a human label.
     *
     * @param string|null $status
     *
     * @return string
     */
    private function mapLeadStatusLabel(?string $status): string
    {
        return match ($status) {
            CenterLeadConstants::STATUS_NEW => 'Mới',
            CenterLeadConstants::STATUS_CONTACTED => 'Đã liên hệ',
            CenterLeadConstants::STATUS_CONVERTED => 'Đã chuyển đổi',
            CenterLeadConstants::STATUS_REJECTED => 'Từ chối',
            default => '',
        };
    }

    /**
     * Map participant object to an export row array.
     *
     * @param object $participant
     *
     * @return array
     */
    private function mapExportRow(object $participant): array
    {
        return [
            $this->mapParticipantTypeLabel($participant->participant_type),
            $participant->participant_name,
            $participant->masv ?: '',
            $participant->participant_email ?: '',
            $participant->participant_phone ?: '',
            $participant->lead_id ?: '',
            $this->mapLeadSourceLabel($participant->lead_source, $participant->participant_type),
            $this->mapLeadStatusLabel($participant->lead_status),
            $participant->converted_to_masv ?: '',
            (int)$participant->exam_count,
            trim((string)($participant->exam_titles ?? '')),
            (int)$participant->attempt_count,
            (int)$participant->submitted_count,
            (int)$participant->pass_count,
            null !== $participant->best_score ? round((float)$participant->best_score, 2) : '',
            $participant->first_registered_at,
            $participant->latest_registered_at,
            $participant->latest_submitted_at,
        ];
    }

    /**
     * Map student data to a standardized lead object.
     *
     * @param object $student
     * @param object|null $primaryLead
     * @param string $masv
     *
     * @return object
     */
    private function mapStudentLeadData(object $student, ?object $primaryLead, string $masv): object
    {
        return (object)[
            'id' => $primaryLead->id ?? null,
            'ho_ten' => trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? '')) ?: ($primaryLead->ho_ten ?? $masv),
            'email' => $student->email ?? ($primaryLead->email ?? null),
            'phone' => $student->dienthoai ?? ($primaryLead->phone ?? null),
            'gioi_tinh' => $student->gioitinh ?? ($primaryLead->gioi_tinh ?? null),
            'ngay_sinh' => $student->ngaysinh ?? ($primaryLead->ngay_sinh ?? null),
            'dia_chi' => $student->diachi ?? ($primaryLead->dia_chi ?? null),
            'created_at' => $primaryLead->created_at ?? null,
            'last_login_at' => $primaryLead->last_login_at ?? null,
            'trang_thai' => CenterLeadConstants::STATUS_CONVERTED,
            'nguon' => $primaryLead->nguon ?? CenterLeadConstants::SOURCE_INTERNAL_STUDENT,
            'ghi_chu' => $primaryLead->ghi_chu ?? null,
            'converted_to_masv' => $masv,
        ];
    }
}
