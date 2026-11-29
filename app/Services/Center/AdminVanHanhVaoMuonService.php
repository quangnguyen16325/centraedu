<?php

namespace App\Services\Center;

use App\Constants\CenterVaoMuonConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\AdminVanHanhRepository;
use App\Validators\Request\AdminVanHanhValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use stdClass;

class AdminVanHanhVaoMuonService
{
    public function __construct(
        private readonly AdminVanHanhRepository $repository,
        private readonly AdminVanHanhValidator $validator
    ) {
    }

    /**
     * Process online entry list page or CSV export (student/teacher).
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array|StreamedResponse
     */
    public function processVaoMuonIndex(Request $request): array|StreamedResponse
    {
        $filters = $this->resolveVaoMuonFilters($request);
        $isTeacher = $this->isTeacherTarget($filters);

        if (!empty($filters['export'])) {
            return $this->exportVaoMuonCsv($filters, $isTeacher);
        }

        $recordsRaw = $this->repository->getVaoMuonOnlineEntryRows($filters, true);
        $records = $this->mapOnlineEntryRows($recordsRaw);
        $stats = (object)[];

        return $this->buildVaoMuonIndexViewData(
            $records,
            $this->repository->getVaoMuonClasses(),
            $filters,
            $stats,
            $isTeacher
        );
    }

    /**
     * Store a manual late-entry record.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function storeVaoMuon(Request $request): void
    {
        $validated = $this->validator->validateVaoMuonManualEntry($request);
        $data = $this->prepareManualVaoMuonData($validated);

        $this->repository->insertVaoMuonRecord($data + [
            'reported_by' => session('emailtrungtam'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update a manual late-entry record.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function updateVaoMuon(Request $request, int $id): void
    {
        $validated = $this->validator->validateVaoMuonManualEntry($request);
        $data = $this->prepareManualVaoMuonData($validated, $id);

        $this->repository->updateVaoMuonRecord($id, $data + [
            'updated_at' => now(),
        ]);
    }

    /**
     * Get online-session options for a manual late entry.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getVaoMuonSessionOptions(Request $request): array
    {
        $validated = $this->validator->validateVaoMuonSessionOptions($request);
        $sessions = $this->repository->getVaoMuonSessions(
            (int)$validated['center_lhp_id'],
            $validated['ngay']
        );

        return [
            'sessions' => $sessions->map(function (object $session): array {
                $platform = MeetingPlatformConstants::LABELS[$session->meeting_platform]
                    ?? MeetingPlatformConstants::LABEL_DEFAULT;
                $start = Carbon::parse($session->gio_bat_dau)->format(CenterVaoMuonConstants::TIME_FORMAT);
                $end = $session->gio_ket_thuc
                    ? Carbon::parse($session->gio_ket_thuc)->format(CenterVaoMuonConstants::TIME_FORMAT)
                    : null;

                return [
                    'value' => (string)$session->id,
                    'label' => $start . ($end ? ' - ' . $end : '') . ' · ' . $platform,
                    'start_time' => $start,
                ];
            })->values()->all(),
        ];
    }

    /**
     * Delete a manual late-entry record.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyVaoMuon(int $id): void
    {
        $this->repository->deleteVaoMuonRecord($id);
    }

    /**
     * Validate and normalize a manual late-entry record.
     *
     * @param array $validated
     * @param int|null $recordId
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function prepareManualVaoMuonData(array $validated, ?int $recordId = null): array
    {
        $classId = (int)$validated['center_lhp_id'];
        $sessionId = (int)$validated['online_session_id'];
        $target = (string)$validated[CenterVaoMuonConstants::FILTER_PARAM_TARGET];
        $identifier = trim((string)$validated['email_or_masv']);
        $date = (string)$validated['ngay'];
        $session = $this->repository->findVaoMuonSession($sessionId, $classId, $date);

        if (!$session) {
            throw ValidationException::withMessages([
                'online_session_id' => 'Buổi học không tồn tại, đã bị hủy hoặc không thuộc lớp và ngày đã chọn.',
            ]);
        }

        $isAssigned = CenterVaoMuonConstants::TARGET_STUDENT === $target
            ? $this->repository->isVaoMuonStudentAssigned($classId, $identifier)
            : $this->repository->isVaoMuonTeacherAssigned($classId, $identifier);

        if (!$isAssigned) {
            throw ValidationException::withMessages([
                'email_or_masv' => 'Người học hoặc giảng viên không thuộc lớp đã chọn.',
            ]);
        }

        if ($recordId
            && $this->repository->vaoMuonRecordExists($sessionId, $target, $identifier, $recordId)) {
            throw ValidationException::withMessages([
                'online_session_id' => 'Người này đã có bản ghi vào muộn trong buổi học đã chọn.',
            ]);
        }

        $scheduledStart = Carbon::parse($date . ' ' . $session->gio_bat_dau);
        $actualJoin = Carbon::parse($date . ' ' . $validated['gio_vao']);
        $graceMinutes = (int)config(
            'center.late_entry_grace_minutes',
            CenterVaoMuonConstants::DEFAULT_LATE_GRACE_MINUTES
        );

        if ($actualJoin->lte($scheduledStart->copy()->addMinutes($graceMinutes))) {
            throw ValidationException::withMessages([
                'gio_vao' => 'Thời gian vào chưa vượt quá thời gian bắt đầu và số phút cho phép.',
            ]);
        }

        return [
            'center_lhp_id' => $classId,
            'online_session_id' => $sessionId,
            CenterVaoMuonConstants::FILTER_PARAM_TARGET => $target,
            'email_or_masv' => $identifier,
            'ngay' => $date,
            'gio_vao' => $actualJoin->format('H:i:s'),
            'gio_bat_dau' => $scheduledStart->format('H:i:s'),
            'muon_phut' => min(999, $scheduledStart->diffInMinutes($actualJoin)),
            'ly_do' => $validated['ly_do'] ?? null,
        ];
    }

    /**
     * Resolve and normalize vao-muon list filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function resolveVaoMuonFilters(Request $request): array
    {
        $validated = $this->validator->validateVaoMuonFilters($request);

        $from = $validated['tu_ngay'] ?? null;
        $to = $validated['den_ngay'] ?? null;

        if (!$from && !$to) {
            $to = Carbon::today()->toDateString();
            $from = Carbon::today()
                ->subDays(CenterVaoMuonConstants::DEFAULT_DATE_RANGE_DAYS)
                ->toDateString();
        } elseif (!$to) {
            $to = Carbon::today()->toDateString();
        } elseif (!$from) {
            $from = Carbon::parse($to)
                ->subDays(CenterVaoMuonConstants::DEFAULT_DATE_RANGE_DAYS)
                ->toDateString();
        }

        $target = isset($validated[CenterVaoMuonConstants::FILTER_PARAM_TARGET])
            ? (string)$validated[CenterVaoMuonConstants::FILTER_PARAM_TARGET]
            : '';

        return [
            CenterVaoMuonConstants::FILTER_PARAM_TARGET => $target,
            'tu_ngay' => $from,
            'den_ngay' => $to,
            'status' => isset($validated['status']) ? (string)$validated['status'] : '',
            'center_lhp_id' => isset($validated['center_lhp_id']) ? (int)$validated['center_lhp_id'] : null,
            'q' => isset($validated['q']) ? trim((string)$validated['q']) : null,
            'sort' => $validated['sort'] ?? CenterVaoMuonConstants::DEFAULT_SORT,
            'dir' => $validated['dir'] ?? CenterVaoMuonConstants::DEFAULT_SORT_DIR,
            'export' => $validated['export'] ?? null,
        ];
    }

    /**
     * Check whether current filters target teachers.
     *
     * @param array $filters
     *
     * @return bool
     */
    private function isTeacherTarget(array $filters): bool
    {
        return ($filters[CenterVaoMuonConstants::FILTER_PARAM_TARGET] ?? null)
            === CenterVaoMuonConstants::TARGET_TEACHER;
    }

    /**
     * Map raw online entry rows for display.
     *
     * @param LengthAwarePaginator|Collection $rowsRaw
     *
     * @return LengthAwarePaginator|Collection
     */
    private function mapOnlineEntryRows(
        LengthAwarePaginator|Collection $rowsRaw
    ): LengthAwarePaginator|Collection {
        $prepareRow = fn (stdClass $row) => $this->prepareOnlineEntryRow($row);

        if ($rowsRaw instanceof LengthAwarePaginator) {
            $rowsRaw->setCollection($rowsRaw->getCollection()->map($prepareRow));

            return $rowsRaw;
        }

        return collect($rowsRaw)->map($prepareRow);
    }

    /**
     * Build view payload for online entry index page.
     *
     * @param LengthAwarePaginator|Collection $records
     * @param Collection $classes
     * @param array $filters
     * @param object $stats
     * @param bool $isTeacher
     *
     * @return array
     */
    private function buildVaoMuonIndexViewData(
        LengthAwarePaginator|Collection $records,
        Collection $classes,
        array $filters,
        object $stats,
        bool $isTeacher
    ): array {
        $currentTarget = $filters[CenterVaoMuonConstants::FILTER_PARAM_TARGET];
        $exportQuery = array_filter(
            $filters,
            static fn ($value, $key) => 'export' !== $key && null !== $value && '' !== $value,
            ARRAY_FILTER_USE_BOTH
        );

        $studentsRaw = $this->repository->getDonNghiStudents();
        $studentClassMap = $this->repository->getStudentClassMap();
        $studentsOptions = $studentsRaw->map(function ($s) use ($studentClassMap) {
            $identifier = !empty($s->masv) ? $s->masv : $s->email;
            $classIds = $studentClassMap[$s->masv]
                ?? ($studentClassMap[mb_strtolower((string)$s->email)] ?? []);

            $codeLabel = !empty($s->masv) ? $s->masv : $s->email;
            $name = trim($s->ho_ten ?? '');

            return [
                'value' => $identifier,
                'label' => $codeLabel . ($name ? ' — ' . $name : ''),
                'code' => $codeLabel,
                'name' => $name,
                'email' => $s->email ?? '',
                'search' => mb_strtolower($codeLabel . ' ' . $name . ' ' . ($s->email ?? '')),
                'class_ids' => $classIds,
            ];
        })->values()->toArray();

        $teachersRaw = $this->repository->getDonNghiTeachers();
        $teacherClassMap = $this->repository->getTeacherClassMap();
        $teachersOptions = $teachersRaw->map(function ($t) use ($teacherClassMap) {
            $identifier = !empty($t->ma_gv) ? $t->ma_gv : $t->email;
            $classIds = $teacherClassMap[$t->ma_gv]
                ?? ($teacherClassMap[mb_strtolower((string)$t->email)] ?? ($teacherClassMap['id_' . $t->id] ?? []));

            $codeLabel = !empty($t->ma_gv) ? $t->ma_gv : $t->email;
            $name = trim($t->ho_ten ?? '');

            return [
                'value' => $identifier,
                'label' => $codeLabel . ($name ? ' — ' . $name : ''),
                'code' => $codeLabel,
                'name' => $name,
                'email' => $t->email ?? '',
                'search' => mb_strtolower($codeLabel . ' ' . $name . ' ' . ($t->email ?? '')),
                'class_ids' => $classIds,
            ];
        })->values()->toArray();

        $summary = $this->repository->getVaoMuonOnlineEntrySummary($filters);
        $statTotal = (int)$summary->total;
        $statManual = (int)$summary->manual_count;
        $statAuto = (int)$summary->automatic_count;
        $statClasses = (int)$summary->class_count;

        $classOptions = $classes->map(fn ($c) => ['value' => (string)$c->id, 'label' => $c->ten_lop])->toArray();

        $fromDateDisplay = !empty($filters['tu_ngay'])
            ? Carbon::parse($filters['tu_ngay'])->format(CenterVaoMuonConstants::DATE_FORMAT)
            : CenterVaoMuonConstants::EMPTY_VALUE;
        $toDateDisplay = !empty($filters['den_ngay'])
            ? Carbon::parse($filters['den_ngay'])->format(CenterVaoMuonConstants::DATE_FORMAT)
            : CenterVaoMuonConstants::EMPTY_VALUE;

        return [
            'records' => $records,
            'classes' => $classes,
            'classOptions' => $classOptions,
            'filters' => $filters,
            'statTotal' => $statTotal,
            'statManual' => $statManual,
            'statAuto' => $statAuto,
            'statClasses' => $statClasses,
            'vaoMuonFromDateDisplay' => $fromDateDisplay,
            'vaoMuonToDateDisplay' => $toDateDisplay,
            'vaoMuonPageTitle' => CenterVaoMuonConstants::PAGE_TITLE,
            'vaoMuonPageSubtitle' => CenterVaoMuonConstants::PAGE_SUBTITLE,
            'vaoMuonEmptyData' => CenterVaoMuonConstants::EMPTY_DATA,
            'vaoMuonEmptyValue' => CenterVaoMuonConstants::EMPTY_VALUE,
            'vaoMuonTableColumns' => $isTeacher
                ? CenterVaoMuonConstants::TABLE_COLUMNS_TEACHER
                : CenterVaoMuonConstants::TABLE_COLUMNS,
            'vaoMuonStatusOptions' => CenterVaoMuonConstants::STATUS_FILTER_OPTIONS,
            'vaoMuonSortOptions' => $isTeacher
                ? CenterVaoMuonConstants::SORT_OPTIONS_TEACHER
                : CenterVaoMuonConstants::SORT_OPTIONS,
            'vaoMuonSortDirOptions' => CenterVaoMuonConstants::SORT_DIR_OPTIONS,
            'vaoMuonDefaultSort' => CenterVaoMuonConstants::DEFAULT_SORT,
            'vaoMuonDefaultSortDir' => CenterVaoMuonConstants::DEFAULT_SORT_DIR,
            'vaoMuonDefaultStatus' => '',
            'vaoMuonClassFilterAllLabel' => CenterVaoMuonConstants::CLASS_FILTER_ALL_LABEL,
            'vaoMuonStatTotalLabel' => CenterVaoMuonConstants::STAT_TOTAL,
            'vaoMuonStatOnTimeLabel' => CenterVaoMuonConstants::STATUS_LABELS[CenterVaoMuonConstants::STATUS_ON_TIME],
            'vaoMuonStatLateLabel' => CenterVaoMuonConstants::STATUS_LABELS[CenterVaoMuonConstants::STATUS_LATE],
            'vaoMuonStatNotStartedLabel' => CenterVaoMuonConstants::STATUS_LABELS[CenterVaoMuonConstants::STATUS_NOT_STARTED],
            'vaoMuonExportLabel' => CenterVaoMuonConstants::EXPORT_LABEL,
            'vaoMuonFilterLabel' => CenterVaoMuonConstants::FILTER_LABEL,
            'vaoMuonResetLabel' => CenterVaoMuonConstants::RESET_LABEL,
            'vaoMuonSearchPlaceholder' => $isTeacher
                ? CenterVaoMuonConstants::SEARCH_PLACEHOLDER_TEACHER
                : CenterVaoMuonConstants::SEARCH_PLACEHOLDER,
            'vaoMuonIndexUrl' => CenterVaoMuonConstants::INDEX_PATH,
            'vaoMuonStoreUrl' => CenterVaoMuonConstants::STORE_PATH,
            'vaoMuonSessionsUrl' => CenterVaoMuonConstants::SESSIONS_PATH,
            'vaoMuonUpdatePathPrefix' => CenterVaoMuonConstants::UPDATE_PATH_PREFIX,
            'vaoMuonUpdatePathSuffix' => CenterVaoMuonConstants::UPDATE_PATH_SUFFIX,
            'vaoMuonExportUrl' => route(CenterVaoMuonConstants::ROUTE_EXPORT, $exportQuery),
            'vaoMuonResetUrl' => CenterVaoMuonConstants::INDEX_PATH,
            'vaoMuonTargetTabs' => $this->buildTargetTabs($currentTarget),
            'vaoMuonTargetOptions' => CenterVaoMuonConstants::TARGET_FORM_OPTIONS,
            'vaoMuonTargetParam' => CenterVaoMuonConstants::FILTER_PARAM_TARGET,
            'vaoMuonCurrentTarget' => $currentTarget,
            'vaoMuonRecordButtonLabel' => CenterVaoMuonConstants::RECORD_BUTTON_LABEL,
            'vaoMuonRecordModalTitle' => CenterVaoMuonConstants::RECORD_MODAL_TITLE,
            'vaoMuonEditModalTitle' => CenterVaoMuonConstants::EDIT_MODAL_TITLE,
            'vaoMuonSaveButtonLabel' => CenterVaoMuonConstants::SAVE_BUTTON_LABEL,
            'vaoMuonFieldTargetLabel' => CenterVaoMuonConstants::FIELD_TARGET_LABEL,
            'vaoMuonFieldEmailOrCodeLabel' => CenterVaoMuonConstants::FIELD_EMAIL_OR_CODE_LABEL,
            'vaoMuonFieldClassLabel' => CenterVaoMuonConstants::FIELD_CLASS_LABEL,
            'vaoMuonFieldSessionLabel' => CenterVaoMuonConstants::FIELD_SESSION_LABEL,
            'vaoMuonFieldDateLabel' => CenterVaoMuonConstants::FIELD_DATE_LABEL,
            'vaoMuonFieldJoinTimeLabel' => CenterVaoMuonConstants::FIELD_JOIN_TIME_LABEL,
            'vaoMuonFieldLateMinutesLabel' => CenterVaoMuonConstants::FIELD_LATE_MINUTES_LABEL,
            'vaoMuonFieldReasonLabel' => CenterVaoMuonConstants::FIELD_REASON_LABEL,
            'vaoMuonPaginationItemLabel' => CenterVaoMuonConstants::PAGINATION_ITEM_LABEL,
            'vaoMuonTodayDate' => Carbon::today()->format(CenterVaoMuonConstants::DATE_INPUT_FORMAT),
            'vaoMuonStudentsOptions' => $studentsOptions,
            'vaoMuonTeachersOptions' => $teachersOptions,
        ];
    }

    /**
     * Build target tabs with URLs and active state.
     *
     * @param string $currentTarget
     *
     * @return array
     */
    private function buildTargetTabs(string $currentTarget): array
    {
        $tabs = [];

        foreach (CenterVaoMuonConstants::TARGET_TABS as $tab) {
            $tabs[] = [
                'value' => $tab['value'],
                'label' => $tab['label'],
                'url' => CenterVaoMuonConstants::INDEX_PATH . '?' . http_build_query([
                    CenterVaoMuonConstants::FILTER_PARAM_TARGET => $tab['value'],
                ]),
                'is_active' => $currentTarget === $tab['value'],
            ];
        }

        return $tabs;
    }

    /**
     * Prepare shared online entry display fields.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function prepareOnlineEntryRow(stdClass $row): stdClass
    {
        $scheduledStart = $this->resolveScheduledStart($row);
        $actualJoinedAt = $this->resolveActualJoinedAt($row);
        $status = !empty($row->entry_status)
            ? (string)$row->entry_status
            : CenterVaoMuonConstants::STATUS_NO_DATA;

        $isTeacher = ($row->target_role ?? $row->doi_tuong ?? '') === 'gv';

        $name = !empty($row->person_name)
            ? $row->person_name
            : trim(($row->hodem ?? '') . ' ' . ($row->ten ?? ''));

        $email = !empty($row->person_email)
            ? $row->person_email
            : (string)($isTeacher ? ($row->teacher_email ?? '') : ($row->student_email ?? ''));

        $personCode = trim((string)($row->person_code ?? ''));
        $row->class_id_label = $row->ma_lop ?: (string)$row->class_id;
        $row->person_code_label = '' !== $personCode ? $personCode : '';
        $row->person_name = '' !== trim($name) ? trim($name) : CenterVaoMuonConstants::EMPTY_VALUE;
        $row->person_email = '' !== trim($email) ? trim($email) : CenterVaoMuonConstants::EMPTY_VALUE;
        $row->target_role_label = $isTeacher ? 'Giảng viên' : 'Học viên';
        $row->target_badge_class = $isTeacher ? 'vm-gv' : 'vm-hv';
        $row->class_name = $row->ten_lop ?: CenterVaoMuonConstants::EMPTY_VALUE;
        $row->scheduled_entry_label = $scheduledStart
            ? $scheduledStart->format(CenterVaoMuonConstants::DATETIME_FORMAT)
            : CenterVaoMuonConstants::EMPTY_VALUE;
        $reportedBy = (string)($row->vm_reported_by ?? $row->reported_by ?? '');
        $vmId = $row->vm_id ?? null;

        if (CenterVaoMuonConstants::REPORTER_TEACHER === $reportedBy) {
            $row->source_label = 'GV điểm danh';
            $row->source_badge_class = 'vm-source-gv';
            $row->actual_entry_label = CenterVaoMuonConstants::EMPTY_VALUE;
        } elseif (!empty($vmId)) {
            $row->source_label = 'Trung tâm nhập tay';
            $row->source_badge_class = 'vm-source-system';
            $row->actual_entry_label = $actualJoinedAt
                ? $actualJoinedAt->format(CenterVaoMuonConstants::DATETIME_FORMAT)
                : CenterVaoMuonConstants::EMPTY_VALUE;
        } else {
            $row->source_label = MeetingPlatformConstants::LABELS[$row->meeting_platform ?? '']
                ?? MeetingPlatformConstants::LABEL_DEFAULT;
            $row->source_badge_class = 'vm-source-zoom';
            $row->actual_entry_label = $actualJoinedAt
                ? $actualJoinedAt->format(CenterVaoMuonConstants::DATETIME_FORMAT)
                : CenterVaoMuonConstants::EMPTY_VALUE;
        }

        $row->status = $status;
        $row->status_label = CenterVaoMuonConstants::STATUS_LABELS[$status]
            ?? CenterVaoMuonConstants::STATUS_LABELS[CenterVaoMuonConstants::STATUS_NOT_STARTED];
        $row->status_badge_class = CenterVaoMuonConstants::STATUS_BADGE_CLASSES[$status]
            ?? CenterVaoMuonConstants::STATUS_BADGE_CLASSES[CenterVaoMuonConstants::STATUS_NOT_STARTED];
        $row->ly_do = !empty($row->vao_muon_ly_do)
            ? (string)$row->vao_muon_ly_do
            : CenterVaoMuonConstants::EMPTY_VALUE;

        return $row;
    }

    /**
     * Resolve scheduled session start datetime.
     *
     * @param stdClass $row
     *
     * @return Carbon|null
     */
    private function resolveScheduledStart(stdClass $row): ?Carbon
    {
        if (empty($row->ngay_hoc) || empty($row->gio_bat_dau)) {
            return null;
        }

        return Carbon::parse($row->ngay_hoc . ' ' . $row->gio_bat_dau);
    }

    /**
     * Resolve actual join datetime from attendance, session start, or late log.
     *
     * @param stdClass $row
     *
     * @return Carbon|null
     */
    private function resolveActualJoinedAt(stdClass $row): ?Carbon
    {
        if (!empty($row->actual_joined_at)) {
            return Carbon::parse($row->actual_joined_at);
        }

        if (!empty($row->first_joined_at)) {
            return Carbon::parse($row->first_joined_at);
        }

        if (!empty($row->email_first_joined_at)) {
            return Carbon::parse($row->email_first_joined_at);
        }

        if (!empty($row->vao_muon_ngay) && !empty($row->vao_muon_gio_vao)) {
            return Carbon::parse($row->vao_muon_ngay . ' ' . $row->vao_muon_gio_vao);
        }

        return null;
    }

    /**
     * Export online entry rows as CSV.
     *
     * @param array $filters
     * @param bool $isTeacher
     *
     * @return StreamedResponse
     */
    private function exportVaoMuonCsv(array $filters, bool $isTeacher = false): StreamedResponse
    {
        $rowsRaw = $this->repository->getVaoMuonOnlineEntryRows($filters, false);
        $rows = $this->mapOnlineEntryRows($rowsRaw);

        $columns = CenterVaoMuonConstants::TABLE_COLUMNS;
        $target = $filters[CenterVaoMuonConstants::FILTER_PARAM_TARGET] ?? 'all';
        $filename = CenterVaoMuonConstants::EXPORT_FILENAME_PREFIX
            . ($target ?: 'tat_ca') . '_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows, $columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $columns);

            foreach ($rows as $row) {
                fputcsv($file, [
                    $row->class_id_label,
                    $row->target_role_label,
                    $row->person_name,
                    $row->person_email,
                    $row->class_name,
                    $row->scheduled_entry_label,
                    $row->actual_entry_label,
                    $row->source_label,
                    $row->status_label,
                    $row->ly_do,
                ]);
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
