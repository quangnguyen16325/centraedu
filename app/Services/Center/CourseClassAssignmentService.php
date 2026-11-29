<?php

namespace App\Services\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\CourseClassAssignmentRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CourseClassAssignmentService
{
    public function __construct(private readonly CourseClassAssignmentRepository $repository)
    {
    }

    /**
     * Assign student to course classes or create pending admin request.
     *
     * @param string $masv
     * @param int $leadId
     * @param int $courseId
     * @param int|null $orderId
     * @param bool $allowWithdrawnReenrollment
     *
     * @return array
     */
    public function assignOrRequest(
        string $masv,
        int $leadId,
        int $courseId,
        ?int $orderId = null,
        bool $allowWithdrawnReenrollment = false
    ): array {
        if (!$this->repository->courseIsOpen($courseId) || (!$allowWithdrawnReenrollment && $this->hasWithdrawnEnrollmentForCourse($masv, $courseId))) {
            return [
                'assigned_class_id' => null,
                'request_id' => null,
            ];
        }

        $classes = $this->getActiveClassesForCourse($courseId);

        if ($classes->isEmpty()) {
            return [
                'assigned_class_id' => null,
                'request_id' => $this->createPendingRequest($masv, $leadId, $courseId, $orderId, $classes),
            ];
        }

        $classified = $classes->map(function (object $class) {
            $class->has_offline = $this->classHasOfflineLearning($class);
            $class->has_live = $this->classHasLiveLearning($class);
            $class->has_video = $this->classHasVideoLearning($class);
            $class->is_video_only = $class->has_video && !$class->has_live && !$class->has_offline;

            return $class;
        });

        $assignedClassId = $this->assignFirstAvailableVideoOnlyClass($masv, $classified, $allowWithdrawnReenrollment);

        if ($assignedClassId) {
            return ['assigned_class_id' => $assignedClassId, 'request_id' => null];
        }

        if ($classified->contains(fn (object $class) => $class->has_live || $class->has_offline || $class->is_video_only)) {
            return [
                'assigned_class_id' => null,
                'request_id' => $this->createPendingRequest($masv, $leadId, $courseId, $orderId, $classified),
            ];
        }

        return ['assigned_class_id' => null, 'request_id' => null];
    }

    /**
     * Get active classes for courses.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    public function getActiveClassesForCourses(array $courseIds): Collection
    {
        if (empty($courseIds)) {
            return collect();
        }

        return $this->repository->activeClasses($courseIds);
    }

    /**
     * Get active class statuses.
     *
     * @return array
     */
    public function getActiveClassStatuses(): array
    {
        return CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES;
    }

    /**
     * Check whether a student was withdrawn from any class in a course.
     *
     * @param string $masv
     * @param int $courseId
     *
     * @return bool
     */
    public function hasWithdrawnEnrollmentForCourse(string $masv, int $courseId): bool
    {
        return $this->repository->hasWithdrawn($masv, $courseId);
    }

    /**
     * Check whether course has pending assignment request.
     *
     * @param string $masv
     * @param int $courseId
     *
     * @return bool
     */
    public function hasPendingAssignmentRequest(string $masv, int $courseId): bool
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return false;
        }

        return DB::table('table_center_class_assignment_requests')
            ->where('masv', $masv)
            ->where('khoa_hoc_id', $courseId)
            ->where('trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_PENDING)
            ->exists();
    }

    /**
     * Sync purchased course access records that still need class assignment.
     *
     * @return int
     */
    public function syncMissingAssignmentRequests(): int
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return 0;
        }

        $accessRecords = $this->repository->accessRecords();
        [$studentIds, $courseIds] = $this->getAssignmentLookupScope($accessRecords);
        $activeClassLookup = $this->buildActiveClassLookup($studentIds, $courseIds);
        $assignedClassLookup = $this->buildAssignedClassLookup($studentIds, $courseIds);
        $openRequestLookup = $this->buildOpenAssignmentRequestLookup($studentIds, $courseIds);
        $synced = 0;

        foreach ($accessRecords as $access) {
            $masv = (string)$access->masv;
            $courseId = (int)$access->khoa_hoc_id;

            if ($this->studentHasActiveClassForCourse($masv, $courseId, $activeClassLookup)) {
                continue;
            }

            if ($this->hasWithdrawnEnrollmentForCourse($masv, $courseId)) {
                continue;
            }

            $assignedClassId = $this->getAssignedClassIdForCourse($masv, $courseId, $assignedClassLookup);

            if ($assignedClassId) {
                $this->ensureAssignedClassEnrollment($masv, $assignedClassId);

                continue;
            }

            if ($this->hasOpenAssignmentRequest($masv, $courseId, $openRequestLookup)) {
                continue;
            }

            $result = $this->assignOrRequest(
                $masv,
                (int)$access->lead_id,
                $courseId,
                $access->order_id ? (int)$access->order_id : null
            );

            if (!empty($result['request_id'])) {
                $synced++;
            }
        }

        return $synced;
    }

    /**
     * Check whether class has capacity for enrollment.
     *
     * @param object $class
     *
     * @return bool
     */
    public function classHasCapacity(object $class): bool
    {
        $max = (int)($class->so_luong_toi_da ?? 0);

        if ($max <= 0) {
            return true;
        }

        $current = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $class->id)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->count();

        return $current < $max;
    }

    /**
     * Get active classes for one course.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    private function getActiveClassesForCourse(int $courseId): Collection
    {
        return $this->getActiveClassesForCourses([$courseId]);
    }

    /**
     * Get student and course ids used by assignment lookup maps.
     *
     * @param Collection $accessRecords
     *
     * @return array
     */
    private function getAssignmentLookupScope(Collection $accessRecords): array
    {
        $studentIds = $accessRecords
            ->pluck('masv')
            ->map(fn ($masv) => (string)$masv)
            ->unique()
            ->values()
            ->all();
        $courseIds = $accessRecords
            ->pluck('khoa_hoc_id')
            ->map(fn ($courseId) => (int)$courseId)
            ->unique()
            ->values()
            ->all();

        return [$studentIds, $courseIds];
    }

    /**
     * Build active class lookup for student-course pairs.
     *
     * @param array $studentIds
     * @param array $courseIds
     *
     * @return array
     */
    private function buildActiveClassLookup(array $studentIds, array $courseIds): array
    {
        if (empty($studentIds) || empty($courseIds)) {
            return [];
        }

        $lookup = [];

        DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->whereIn('sv.masv', $studentIds)
            ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->select('sv.masv', 'lhp.khoa_hoc_id')
            ->get()
            ->each(function (object $record) use (&$lookup) {
                $lookup[$this->assignmentLookupKey((string)$record->masv, (int)$record->khoa_hoc_id)] = true;
            });

        return $lookup;
    }

    /**
     * Build assigned class lookup for student-course pairs.
     *
     * @param array $studentIds
     * @param array $courseIds
     *
     * @return array
     */
    private function buildAssignedClassLookup(array $studentIds, array $courseIds): array
    {
        if (empty($studentIds) || empty($courseIds)) {
            return [];
        }

        $lookup = [];

        DB::table('table_center_class_assignment_requests AS r')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'r.assigned_class_id')
            ->whereIn('r.masv', $studentIds)
            ->whereIn('r.khoa_hoc_id', $courseIds)
            ->where('r.trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED)
            ->whereColumn('lhp.khoa_hoc_id', 'r.khoa_hoc_id')
            ->whereNull('lhp.deleted_at')
            ->orderByDesc('r.handled_at')
            ->select('r.masv', 'r.khoa_hoc_id', 'r.assigned_class_id')
            ->get()
            ->each(function (object $record) use (&$lookup) {
                $key = $this->assignmentLookupKey((string)$record->masv, (int)$record->khoa_hoc_id);

                if (!isset($lookup[$key])) {
                    $lookup[$key] = (int)$record->assigned_class_id;
                }
            });

        return $lookup;
    }

    /**
     * Build open request lookup for student-course pairs.
     *
     * @param array $studentIds
     * @param array $courseIds
     *
     * @return array
     */
    private function buildOpenAssignmentRequestLookup(array $studentIds, array $courseIds): array
    {
        if (empty($studentIds) || empty($courseIds)) {
            return [];
        }

        $lookup = [];

        DB::table('table_center_class_assignment_requests')
            ->whereIn('masv', $studentIds)
            ->whereIn('khoa_hoc_id', $courseIds)
            ->whereIn('trang_thai', CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES)
            ->select('masv', 'khoa_hoc_id')
            ->get()
            ->each(function (object $record) use (&$lookup) {
                $lookup[$this->assignmentLookupKey((string)$record->masv, (int)$record->khoa_hoc_id)] = true;
            });

        return $lookup;
    }

    /**
     * Check whether student is already assigned to an active class in course.
     *
     * @param string $masv
     * @param int $courseId
     * @param array|null $activeClassLookup
     *
     * @return bool
     */
    private function studentHasActiveClassForCourse(string $masv, int $courseId, ?array $activeClassLookup = null): bool
    {
        if (null !== $activeClassLookup) {
            return isset($activeClassLookup[$this->assignmentLookupKey($masv, $courseId)]);
        }

        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('sv.masv', $masv)
            ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->where('lhp.khoa_hoc_id', $courseId)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->exists();
    }

    /**
     * Check whether student already has an open assignment request.
     *
     * @param string $masv
     * @param int $courseId
     * @param array|null $openRequestLookup
     *
     * @return bool
     */
    private function hasOpenAssignmentRequest(string $masv, int $courseId, ?array $openRequestLookup = null): bool
    {
        if (null !== $openRequestLookup) {
            return isset($openRequestLookup[$this->assignmentLookupKey($masv, $courseId)]);
        }

        return DB::table('table_center_class_assignment_requests')
            ->where('masv', $masv)
            ->where('khoa_hoc_id', $courseId)
            ->whereIn('trang_thai', CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES)
            ->exists();
    }

    /**
     * Get assigned class id for a course assignment request.
     *
     * @param string $masv
     * @param int $courseId
     * @param array|null $assignedClassLookup
     *
     * @return int|null
     */
    private function getAssignedClassIdForCourse(string $masv, int $courseId, ?array $assignedClassLookup = null): ?int
    {
        if (null !== $assignedClassLookup) {
            return $assignedClassLookup[$this->assignmentLookupKey($masv, $courseId)] ?? null;
        }

        $classId = DB::table('table_center_class_assignment_requests AS r')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'r.assigned_class_id')
            ->where('r.masv', $masv)
            ->where('r.khoa_hoc_id', $courseId)
            ->where('r.trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED)
            ->where('lhp.khoa_hoc_id', $courseId)
            ->whereNull('lhp.deleted_at')
            ->orderByDesc('r.handled_at')
            ->value('r.assigned_class_id');

        return $classId ? (int)$classId : null;
    }

    /**
     * Build lookup key for assignment checks.
     *
     * @param string $masv
     * @param int $courseId
     *
     * @return string
     */
    private function assignmentLookupKey(string $masv, int $courseId): string
    {
        return $masv . ':' . $courseId;
    }

    /**
     * Ensure assigned class is visible and student enrollment exists.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return void
     */
    private function ensureAssignedClassEnrollment(string $masv, int $classId): void
    {
        $this->repository->enrollIfEligible($masv, $classId);
    }

    /**
     * Assign the student to the first video-only class that still has capacity.
     *
     * @param string $masv
     * @param Collection $classes
     * @param bool $allowWithdrawn
     *
     * @return int|null
     */
    private function assignFirstAvailableVideoOnlyClass(string $masv, Collection $classes, bool $allowWithdrawn): ?int
    {
        foreach ($classes->where('is_video_only', true)->sortBy('id')->values() as $class) {
            $classId = (int)$class->id;

            if (!$this->classHasCapacity($class)) {
                continue;
            }

            if ($this->repository->enrollIfEligible($masv, $classId, $allowWithdrawn)) {
                return $classId;
            }
        }

        return null;
    }

    /**
     * Create a pending request for admin class assignment.
     *
     * @param string $masv
     * @param int $leadId
     * @param int $courseId
     * @param int|null $orderId
     * @param Collection $classes
     *
     * @return int|null
     */
    private function createPendingRequest(string $masv, int $leadId, int $courseId, ?int $orderId, Collection $classes): ?int
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return null;
        }

        $student = DB::table('table_sinhvien')->where('masv', $masv)->first();
        $course = DB::table('table_center_khoa_hoc')->where('id', $courseId)->first();
        $order = $orderId ? DB::table('table_center_orders')->where('id', $orderId)->first() : null;
        $studentName = trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? ''));

        $existing = DB::table('table_center_class_assignment_requests')
            ->where('masv', $masv)
            ->where('khoa_hoc_id', $courseId)
            ->whereIn('trang_thai', CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES)
            ->value('id');

        $payload = [
            'lead_id' => $leadId,
            'order_id' => $orderId,
            'order_code' => $order->order_code ?? null,
            'student_name' => $studentName ?: null,
            'course_name' => $course->ten ?? null,
            'requested_class_ids' => json_encode($classes->pluck('id')->map(fn ($id) => (int)$id)->values()->all()),
            'note' => $this->buildRequestNote($studentName, $masv, $course->ten ?? '', $order->order_code ?? null),
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('table_center_class_assignment_requests')
                ->where('id', $existing)
                ->update($payload);

            return (int)$existing;
        }

        return (int)DB::table('table_center_class_assignment_requests')->insertGetId($payload + [
            'masv' => $masv,
            'khoa_hoc_id' => $courseId,
            'trang_thai' => CenterClassAssignmentConstants::REQUEST_STATUS_PENDING,
            'created_at' => now(),
        ]);
    }

    /**
     * Check whether class has offline learning.
     *
     * @param object $class
     *
     * @return bool
     */
    private function classHasOfflineLearning(object $class): bool
    {
        $types = $this->decodeList($class->loai_hinh_hoc ?? null);

        if ($types->contains(fn ($type) => in_array($type, [CenterLearningModeConstants::OFFLINE_MODE, 'offline'], true))) {
            return true;
        }

        return $this->jsonHasData($class->cau_hinh_truc_tiep ?? null);
    }

    /**
     * Check whether class has live online learning.
     *
     * @param object $class
     *
     * @return bool
     */
    private function classHasLiveLearning(object $class): bool
    {
        $types = $this->decodeList($class->loai_hinh_hoc ?? null);

        if ($types->contains(fn ($type) => in_array($type, [CenterLearningModeConstants::ONLINE_MODE, 'online', 'live'], true))) {
            return true;
        }

        if ($this->jsonHasData($class->cau_hinh_truc_tuyen ?? null) || $this->jsonHasData($class->lich_hoc ?? null)) {
            return true;
        }

        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $class->id)
            ->exists();
    }

    /**
     * Check whether class has static video learning.
     *
     * @param object $class
     *
     * @return bool
     */
    private function classHasVideoLearning(object $class): bool
    {
        $types = $this->decodeList($class->loai_hinh_hoc ?? null);

        if ($types->contains(fn ($type) => in_array($type, [CenterLearningModeConstants::VIDEO_MODE, 'vod'], true))) {
            return true;
        }

        if ($this->jsonHasData($class->cau_hinh_video ?? null)) {
            return true;
        }

        $hasVideoContent = DB::table('table_center_lesson_contents')
            ->where('center_lhp_id', $class->id)
            ->where(function ($query) {
                $query->whereIn('content_type', ['bg', 'video', 'scorm', 'xapi']);

                if (Schema::hasColumn('table_center_lesson_contents', 'baigiang_id')) {
                    $query->orWhereNotNull('baigiang_id');
                }
            })
            ->exists();

        return $hasVideoContent;
    }

    /**
     * Decode JSON or scalar list.
     *
     * @param mixed $value
     *
     * @return Collection
     */
    private function decodeList(mixed $value): Collection
    {
        if (empty($value)) {
            return collect();
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $items = JSON_ERROR_NONE === json_last_error() && is_array($decoded) ? $decoded : [$value];
        } else {
            $items = is_array($value) ? $value : [$value];
        }

        return collect($items)
            ->flatten()
            ->map(fn ($item) => mb_strtolower(trim((string)$item)))
            ->filter()
            ->values();
    }

    /**
     * Check whether JSON/text config contains useful data.
     *
     * @param mixed $value
     *
     * @return bool
     */
    private function jsonHasData(mixed $value): bool
    {
        if (empty($value)) {
            return false;
        }

        if (is_string($value)) {
            $decoded = json_decode($value, true);

            if (JSON_ERROR_NONE !== json_last_error()) {
                return '' !== trim($value);
            }

            return !empty($decoded);
        }

        return (bool)$value;
    }

    /**
     * Build admin request note.
     *
     * @param string $studentName
     * @param string $masv
     * @param string $courseName
     * @param string|null $orderCode
     *
     * @return string
     */
    private function buildRequestNote(string $studentName, string $masv, string $courseName, ?string $orderCode): string
    {
        $studentLabel = trim($studentName . ' - ' . $masv);
        $orderLabel = $orderCode ? ' (Mã đơn: ' . $orderCode . ')' : '';

        return 'Học viên ' . $studentLabel . ' đã hoàn tất đăng ký/mua khóa học "' . $courseName . '"' . $orderLabel . '. Vui lòng kiểm tra và xếp lớp hoặc tạo lớp mới phù hợp.';
    }
}
