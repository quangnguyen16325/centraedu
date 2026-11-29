<?php

namespace App\Handler\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\ClassAssignmentRequestRepository;
use App\Services\Center\ClassAssignmentRequestService;
use App\Services\Center\CourseClassAssignmentService;
use App\Validators\Request\ClassAssignmentRequestValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ClassAssignmentRequestHandler
{
    public function __construct(
        private readonly ClassAssignmentRequestRepository $repository,
        private readonly ClassAssignmentRequestValidator $validator,
        private readonly CourseClassAssignmentService $classAssignmentService,
        private readonly ClassAssignmentRequestService $assignmentRequestService
    ) {
    }

    /**
     * Validate request data for creating class from assignment request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCreateClassRequest(Request $request): array
    {
        return $this->validator->validateCreateClass($request);
    }

    /**
     * Get pending class assignment request list data.
     *
     * @param array $rawFilters
     *
     * @return array
     */
    public function getListData(array $rawFilters): array
    {
        $filters = $this->validator->validateFilters($rawFilters);
        $requests = $this->repository->getPaginatedRequests($filters, CenterClassAssignmentConstants::LIST_PER_PAGE);

        $statusLabels = [
            CenterClassAssignmentConstants::REQUEST_STATUS_PENDING => 'Chờ xếp lớp',
            CenterClassAssignmentConstants::REQUEST_STATUS_PROCESSING => 'Đang xử lý',
            CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED => 'Đã xếp lớp',
            CenterClassAssignmentConstants::REQUEST_STATUS_CANCELLED => 'Đã hủy',
        ];

        $statusBadgeClasses = [
            CenterClassAssignmentConstants::REQUEST_STATUS_PENDING => 'rpt-badge-yellow',
            CenterClassAssignmentConstants::REQUEST_STATUS_PROCESSING => 'rpt-badge-blue',
            CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED => 'rpt-badge-green',
            CenterClassAssignmentConstants::REQUEST_STATUS_CANCELLED => 'rpt-badge-red',
        ];

        $openStatuses = CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES;

        if ($requests->getCollection()->isNotEmpty()) {
            $courseIds = $requests->getCollection()
                ->pluck('khoa_hoc_id')
                ->map(fn ($courseId) => (int)$courseId)
                ->unique()
                ->values()
                ->all();

            $classesByCourseId = $this->repository->getAvailableClassesByCourseIds($courseIds);

            $requests->getCollection()->transform(function (object $request) use ($classesByCourseId, $statusLabels, $statusBadgeClasses, $openStatuses) {
                $statusCode = $request->trang_thai ?: CenterClassAssignmentConstants::REQUEST_STATUS_PENDING;
                $request->status_code = $statusCode;
                $request->status_label = $statusLabels[$statusCode] ?? $statusCode;
                $request->status_badge_class = $statusBadgeClasses[$statusCode] ?? 'rpt-badge-yellow';
                $request->can_assign = in_array($statusCode, $openStatuses, true);

                $rawClasses = $classesByCourseId[(int)$request->khoa_hoc_id] ?? collect();
                $request->available_classes = $rawClasses->map(function (object $cls) {
                    $maxSeats = (int)($cls->so_luong_toi_da ?? 0);
                    $studentCount = (int)($cls->student_count ?? 0);
                    $cls->remaining_seats = max(0, $maxSeats - $studentCount);
                    $cls->is_full = $cls->remaining_seats <= 0 && $maxSeats > 0;
                    $cls->option_label = $cls->ten_lop . ' (' . $studentCount . '/' . ($maxSeats ?: '∞') . ')';

                    return $cls;
                });

                $request->class_select_options = $request->available_classes->map(function (object $cls) {
                    $label = $cls->option_label . ($cls->is_full ? ' (Đủ sĩ số)' : '');

                    return [
                        'value' => (string)$cls->id,
                        'label' => $label,
                        'title' => $label,
                        'attributes' => $cls->is_full ? ['disabled' => 'disabled'] : [],
                    ];
                })->all();

                return $request;
            });
        }

        $summary = $this->repository->getRequestSummary();

        $statCards = [
            [
                'count' => $summary['total'] ?? 0,
                'label' => 'Tổng yêu cầu',
                'icon' => 'fa-list-check',
                'type' => 'primary',
                'url' => route('ad.center.class_assignment_requests.index'),
            ],
            [
                'count' => $summary['pending'] ?? 0,
                'label' => 'Chờ xếp lớp',
                'icon' => 'fa-clock-o',
                'type' => 'warning',
                'url' => route('ad.center.class_assignment_requests.index', array_merge($filters, ['status' => CenterClassAssignmentConstants::REQUEST_STATUS_PENDING])),
            ],
            [
                'count' => $summary['assigned'] ?? 0,
                'label' => 'Đã xếp lớp',
                'icon' => 'fa-check-circle',
                'type' => 'success',
                'url' => route('ad.center.class_assignment_requests.index', array_merge($filters, ['status' => CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED])),
            ],
        ];

        $statusOptions = [
            ['value' => '', 'label' => 'Tất cả trạng thái'],
            ['value' => CenterClassAssignmentConstants::REQUEST_STATUS_PENDING, 'label' => 'Chờ xếp lớp'],
            ['value' => CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED, 'label' => 'Đã xếp lớp'],
            ['value' => CenterClassAssignmentConstants::REQUEST_STATUS_PROCESSING, 'label' => 'Đang xử lý'],
            ['value' => CenterClassAssignmentConstants::REQUEST_STATUS_CANCELLED, 'label' => 'Đã hủy'],
        ];

        return [
            'requests' => $requests,
            'filters' => $filters,
            'summary' => $summary,
            'statCards' => $statCards,
            'statusOptions' => $statusOptions,
            'jsConstants' => [
                'syncUrl' => route('ad.center.class_assignment_requests.sync'),
            ],
        ];
    }

    /**
     * Assign request student to an existing class atomically.
     *
     * @param int $requestId
     * @param int $classId
     * @param string|null $handledBy
     *
     * @return array
     */
    public function assignToExistingClass(int $requestId, int $classId, ?string $handledBy): array
    {
        $result = $this->repository->assignStudentToClassAtomic($requestId, $classId, $handledBy);
        $result['summary'] = $this->repository->getRequestSummary();

        return $result;
    }

    /**
     * Explicitly sync missing course assignment requests.
     *
     * @return array{ok: bool, synced_count: int, msg: string}
     */
    public function syncMissingRequestsResponse(): array
    {
        $synced = $this->classAssignmentService->syncMissingAssignmentRequests();

        return [
            'ok' => true,
            'synced_count' => $synced,
            'msg' => $synced > 0 ? "Đã đồng bộ {$synced} yêu cầu xếp lớp còn thiếu." : 'Tất cả học viên đã được xếp lớp đầy đủ.',
        ];
    }

    /**
     * Get prefill data for standard class creation form.
     *
     * @param int $requestId
     *
     * @return array|null
     */
    public function getCreateClassPrefill(int $requestId): ?array
    {
        $request = $this->repository->findRequest($requestId);

        if (!$request) {
            return null;
        }

        $student = DB::table('table_sinhvien')->where('masv', $request->masv)->first();

        return [
            'assignmentRequest' => $request,
            'assignmentStudent' => $student,
            'assignmentCourseId' => (int)$request->khoa_hoc_id,
            'defaultCreateClassStatus' => CenterClassLifecycleConstants::STATUS_ACTIVE,
        ];
    }

    /**
     * Apply assignment request values to class creation data.
     *
     * @param array $data
     * @param int $requestId
     *
     * @return array
     */
    public function applyCreateClassPrefill(array $data, int $requestId): array
    {
        if ($requestId <= 0) {
            return $data;
        }

        $prefill = $this->getCreateClassPrefill($requestId);

        return $prefill ? array_merge($data, $prefill) : $data;
    }

    /**
     * Mark request assigned after creating a class through standard form.
     *
     * @param int $requestId
     * @param int $classId
     * @param string|null $handledBy
     *
     * @return void
     */
    public function markAssignedAfterClassCreated(int $requestId, int $classId, ?string $handledBy): void
    {
        $this->assignmentRequestService->markAssignedAfterClassCreated($requestId, $classId, $handledBy);
    }

    /**
     * Create a new class and assign request student to it.
     *
     * @param int $requestId
     * @param array $data
     * @param string|null $handledBy
     *
     * @return array
     */
    public function createClassAndAssign(int $requestId, array $data, ?string $handledBy): array
    {
        $request = $this->repository->findRequest($requestId);

        if (!$request) {
            return ['ok' => false, 'msg' => 'Không tìm thấy yêu cầu xếp lớp.'];
        }

        $course = $this->repository->findCourse((int)$request->khoa_hoc_id);

        if (!$course) {
            return ['ok' => false, 'msg' => 'Không tìm thấy khóa học của yêu cầu này.'];
        }

        $templateClass = DB::table('table_center_lophocphan')
            ->where('khoa_hoc_id', $request->khoa_hoc_id)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->first();

        $learningTypes = $this->normalizeLearningTypes($data['loai_hinh_hoc'] ?? CenterLearningModeConstants::ONLINE_MODE);
        $lichHoc = $this->buildScheduleJson($data);

        $classId = DB::transaction(function () use ($request, $data, $handledBy, $course, $templateClass, $learningTypes, $lichHoc) {
            $newClassId = DB::table('table_center_lophocphan')->insertGetId([
                'ten_lop' => trim((string)$data['ten_lop']),
                'ma_lop' => trim((string)($data['ma_lop'] ?? '')) ?: null,
                'khoa_hoc_id' => $request->khoa_hoc_id,
                'program_id' => $templateClass->program_id ?? $this->resolveCourseProgramId($course),
                'id_hocphan' => $templateClass->id_hocphan ?? null,
                'id_gv' => $data['id_gv'] ?? ($templateClass->id_gv ?? null),
                'ngay_bat_dau' => $data['ngay_bat_dau'] ?? null,
                'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?? null,
                'lich_hoc' => $lichHoc,
                'phong' => trim((string)($data['phong'] ?? '')) ?: null,
                'so_luong_toi_da' => max(1, (int)($data['so_luong_toi_da'] ?? 30)),
                'trang_thai' => CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
                'ghi_chu' => trim((string)($data['ghi_chu'] ?? '')) ?: null,
                'loai_hinh_hoc' => json_encode($learningTypes),
                'cau_hinh_truc_tiep' => in_array(CenterLearningModeConstants::OFFLINE_MODE, $learningTypes, true) ? $this->buildOfflineConfigJson($data) : null,
                'cau_hinh_truc_tuyen' => in_array(CenterLearningModeConstants::ONLINE_MODE, $learningTypes, true) ? $this->buildOnlineConfigJson($data) : null,
                'cau_hinh_video' => in_array(CenterLearningModeConstants::VIDEO_MODE, $learningTypes, true) ? $this->buildVideoConfigJson() : null,
                'created_by' => $handledBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->repository->assignStudentToClassAtomic((int)$request->id, $newClassId, $handledBy);

            return $newClassId;
        });

        return ['ok' => true, 'msg' => 'Đã tạo lớp mới và xếp học viên vào lớp.', 'class_id' => $classId];
    }

    /**
     * Normalize learning types.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function normalizeLearningTypes(mixed $value): array
    {
        $types = is_array($value) ? $value : [$value];
        $types = collect($types)
            ->map(fn ($type) => (string)$type)
            ->filter(fn ($type) => in_array($type, CenterLearningModeConstants::ALLOWED_MODES, true))
            ->unique()
            ->values()
            ->all();

        return !empty($types) ? $types : [CenterLearningModeConstants::ONLINE_MODE];
    }

    /**
     * Build schedule JSON.
     *
     * @param array $data
     *
     * @return string|null
     */
    private function buildScheduleJson(array $data): ?string
    {
        $thu = trim((string)($data['lich_thu'] ?? ''));

        if ('' === $thu) {
            return null;
        }

        return json_encode([[
            'thu' => $thu,
            'gio_bat_dau' => $data['gio_bat_dau'] ?? '08:00',
            'gio_ket_thuc' => $data['gio_ket_thuc'] ?? '10:00',
        ]]);
    }

    /**
     * Build offline config JSON.
     *
     * @param array $data
     *
     * @return string
     */
    private function buildOfflineConfigJson(array $data): string
    {
        $thu = trim((string)($data['lich_thu'] ?? ''));

        return json_encode([
            'co_so' => trim((string)($data['co_so'] ?? '')) ?: null,
            'phong_hoc' => trim((string)($data['phong'] ?? '')) ?: null,
            'quy_che_diem_danh' => $data['quy_che_diem_danh'] ?? 'strict',
            'lich_thu' => '' !== $thu ? [$thu] : [],
            'lich_thu_gio' => '' !== $thu ? [[
                'thu' => $thu,
                'bat_dau' => $data['gio_bat_dau'] ?? '08:00',
                'ket_thuc' => $data['gio_ket_thuc'] ?? '10:00',
            ]] : [],
            'sv_vao_truoc' => 10,
            'sv_hoan_thanh' => 30,
            'gv_vao_truoc' => 15,
            'gv_hoan_thanh' => 30,
        ]);
    }

    /**
     * Build online config JSON.
     *
     * @param array $data
     *
     * @return string
     */
    private function buildOnlineConfigJson(array $data): string
    {
        $thu = trim((string)($data['lich_thu'] ?? ''));

        return json_encode([
            'lich_thu' => '' !== $thu ? [$thu] : [],
            'lich_thu_gio' => '' !== $thu ? [[
                'thu' => $thu,
                'bat_dau' => $data['gio_bat_dau'] ?? '08:00',
                'ket_thuc' => $data['gio_ket_thuc'] ?? '10:00',
            ]] : [],
            'sv_vao_truoc' => 10,
            'sv_hoan_thanh' => 30,
            'gv_vao_truoc' => 15,
            'gv_hoan_thanh' => 30,
        ]);
    }

    /**
     * Build video config JSON.
     *
     * @return string
     */
    private function buildVideoConfigJson(): string
    {
        return json_encode([
            'thoi_gian_hoc' => 'luon_mo',
            'phan_tram_hoan_thanh' => 80,
            'lich_mo' => 'luan_mo',
            'completion_rules_enabled' => true,
            'learning_flow' => 'free_flow',
            'video_completion_mode' => 'strict',
            'hoc_ngay_le' => true,
        ]);
    }

    /**
     * Resolve course program id.
     *
     * @param object $course
     *
     * @return int|null
     */
    private function resolveCourseProgramId(object $course): ?int
    {
        if (empty($course->program_id)) {
            return null;
        }

        $decoded = json_decode($course->program_id, true);

        if (JSON_ERROR_NONE === json_last_error() && is_array($decoded)) {
            $first = collect($decoded)->first();

            return is_array($first) ? (int)($first['id'] ?? 0) ?: null : (int)$first;
        }

        return (int)$course->program_id ?: null;
    }
}
