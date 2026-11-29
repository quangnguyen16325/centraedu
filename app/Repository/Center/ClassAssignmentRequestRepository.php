<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as ConcretePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ClassAssignmentRequestRepository
{
    /**
     * Get server-side paginated class assignment requests with filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedRequests(array $filters, int $perPage = 25): LengthAwarePaginator
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return new ConcretePaginator([], 0, $perPage);
        }

        $query = DB::table('table_center_class_assignment_requests AS r')
            ->leftJoin('table_center_orders AS o', 'o.id', '=', 'r.order_id')
            ->leftJoin('table_center_leads AS l', 'l.id', '=', 'r.lead_id')
            ->select(
                'r.id',
                'r.masv',
                'r.khoa_hoc_id',
                'r.order_code',
                'r.student_name',
                'r.course_name',
                'r.trang_thai',
                'r.assigned_class_id',
                'r.note',
                'r.created_at',
                'o.order_code AS order_code_from_order',
                'l.email',
                'l.phone'
            );

        if (!empty($filters['status'])) {
            $query->where('r.trang_thai', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($builder) use ($search) {
                $builder->where('r.masv', 'LIKE', "%{$search}%")
                    ->orWhere('r.student_name', 'LIKE', "%{$search}%")
                    ->orWhere('r.course_name', 'LIKE', "%{$search}%")
                    ->orWhere('r.order_code', 'LIKE', "%{$search}%")
                    ->orWhere('l.email', 'LIKE', "%{$search}%")
                    ->orWhere('l.phone', 'LIKE', "%{$search}%");
            });
        }

        $statusSortOrder = "'" . implode("','", CenterClassAssignmentConstants::REQUEST_STATUS_SORT_ORDER) . "'";

        return $query
            ->orderByRaw("FIELD(r.trang_thai, {$statusSortOrder})")
            ->orderByDesc('r.created_at')
            ->paginate($perPage)
            ->appends($filters);
    }

    /**
     * Get summary counts for request statuses.
     *
     * @return array{total: int, pending: int, assigned: int}
     */
    public function getRequestSummary(): array
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return ['total' => 0, 'pending' => 0, 'assigned' => 0];
        }

        $query = DB::table('table_center_class_assignment_requests');

        return [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->where('trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_PENDING)->count(),
            'assigned' => (clone $query)->where('trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED)->count(),
        ];
    }

    /**
     * Get count of pending class assignment requests for sidebar badge composer.
     *
     * @return int
     */
    public function getPendingRequestsCount(): int
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return 0;
        }

        return DB::table('table_center_class_assignment_requests')
            ->where('trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_PENDING)
            ->count();
    }

    /**
     * Batch load available classes keyed by course id (EDU-135 N+1 optimization).
     *
     * @param array $courseIds
     *
     * @return array<int, Collection>
     */
    public function getAvailableClassesByCourseIds(array $courseIds): array
    {
        $courseIds = array_values(array_unique(array_filter(array_map('intval', $courseIds))));

        if (empty($courseIds)) {
            return [];
        }

        $enrollmentStatusActive = CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE;

        return DB::table('table_center_lophocphan AS lhp')
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->whereNull('lhp.deleted_at')
            ->whereIn('lhp.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->select(
                'lhp.id',
                'lhp.khoa_hoc_id',
                'lhp.ten_lop',
                'lhp.so_luong_toi_da',
                DB::raw(
                    '(SELECT COUNT(*) FROM table_center_sv_lophocphan'
                    . " WHERE center_lhp_id = lhp.id AND trang_thai = {$enrollmentStatusActive}) AS student_count"
                )
            )
            ->orderBy('lhp.id')
            ->get()
            ->groupBy(fn (object $class) => (int)$class->khoa_hoc_id)
            ->map(fn (Collection $classes) => $classes->values())
            ->all();
    }

    /**
     * Atomically assign student to existing class with lockForUpdate capacity guard.
     *
     * @param int $requestId
     * @param int $classId
     * @param string|null $handledBy
     *
     * @return array{ok: bool, msg: string}
     */
    public function assignStudentToClassAtomic(int $requestId, int $classId, ?string $handledBy): array
    {
        return DB::transaction(function () use ($requestId, $classId, $handledBy) {
            $request = DB::table('table_center_class_assignment_requests')
                ->where('id', $requestId)
                ->lockForUpdate()
                ->first();

            if (!$request) {
                return ['ok' => false, 'msg' => 'Không tìm thấy yêu cầu xếp lớp.'];
            }

            if (CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED === $request->trang_thai) {
                return ['ok' => false, 'msg' => 'Yêu cầu này đã được xếp lớp trước đó.'];
            }

            $class = DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->where('khoa_hoc_id', $request->khoa_hoc_id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            if (!$class) {
                return ['ok' => false, 'msg' => 'Lớp được chọn không thuộc khóa học của yêu cầu này.'];
            }

            $maxCapacity = (int)($class->so_luong_toi_da ?? 0);

            if ($maxCapacity > 0) {
                $currentStudents = DB::table('table_center_sv_lophocphan')
                    ->where('center_lhp_id', $classId)
                    ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                    ->lockForUpdate()
                    ->count();

                if ($currentStudents >= $maxCapacity) {
                    return ['ok' => false, 'msg' => 'Lớp được chọn đã đủ số lượng học viên.'];
                }
            }

            if (!in_array((string)$class->trang_thai, CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES, true)) {
                DB::table('table_center_lophocphan')
                    ->where('id', $classId)
                    ->update([
                        'trang_thai' => CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
                        'updated_at' => now(),
                    ]);
            }

            $exists = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $classId)
                ->where('masv', $request->masv)
                ->exists();

            $enrollmentValues = [
                'ngay_dang_ky' => now()->toDateString(),
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                'updated_at' => now(),
            ];

            if (!$exists) {
                $enrollmentValues['created_at'] = now();
            }

            DB::table('table_center_sv_lophocphan')->updateOrInsert(
                [
                    'center_lhp_id' => $classId,
                    'masv' => $request->masv,
                ],
                $enrollmentValues
            );

            DB::table('table_center_class_assignment_requests')
                ->where('id', $request->id)
                ->update([
                    'trang_thai' => CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED,
                    'assigned_class_id' => $classId,
                    'handled_by' => $handledBy,
                    'handled_at' => now(),
                    'updated_at' => now(),
                ]);

            DB::table('table_center_class_assignment_requests')
                ->where('id', '!=', $request->id)
                ->where('masv', $request->masv)
                ->where('khoa_hoc_id', $request->khoa_hoc_id)
                ->whereIn('trang_thai', CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES)
                ->update([
                    'trang_thai' => CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED,
                    'assigned_class_id' => $classId,
                    'handled_by' => $handledBy,
                    'handled_at' => now(),
                    'updated_at' => now(),
                ]);

            return ['ok' => true, 'msg' => 'Đã xếp học viên vào lớp ' . $class->ten_lop . '.'];
        });
    }

    /**
     * Find single assignment request by id.
     *
     * @param int $requestId
     *
     * @return object|null
     */
    public function findRequest(int $requestId): ?object
    {
        if (!Schema::hasTable('table_center_class_assignment_requests')) {
            return null;
        }

        return DB::table('table_center_class_assignment_requests')->where('id', $requestId)->first();
    }

    /**
     * Find course by id.
     *
     * @param int $courseId
     *
     * @return object|null
     */
    public function findCourse(int $courseId): ?object
    {
        return DB::table('table_center_khoa_hoc')->where('id', $courseId)->first();
    }

    /**
     * Find single assignment request for assignment workflow.
     *
     * @param int $requestId
     *
     * @return object|null
     */
    public function findForAssignment(int $requestId): ?object
    {
        return $this->findRequest($requestId);
    }

    /**
     * Mark an assignment request as assigned after class is created.
     *
     * @param object $request
     * @param int $classId
     * @param string|null $handledBy
     *
     * @return void
     */
    public function markAssigned(object $request, int $classId, ?string $handledBy): void
    {
        if (empty($request->id)) {
            return;
        }

        if (!empty($request->masv)) {
            $exists = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $classId)
                ->where('masv', $request->masv)
                ->exists();

            $enrollmentValues = [
                'ngay_dang_ky' => now()->toDateString(),
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                'updated_at' => now(),
            ];

            if (!$exists) {
                $enrollmentValues['created_at'] = now();
            }

            DB::table('table_center_sv_lophocphan')->updateOrInsert(
                [
                    'center_lhp_id' => $classId,
                    'masv' => $request->masv,
                ],
                $enrollmentValues
            );
        }

        DB::table('table_center_class_assignment_requests')
            ->where('id', $request->id)
            ->update([
                'trang_thai' => CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED,
                'assigned_class_id' => $classId,
                'handled_by' => $handledBy,
                'handled_at' => now(),
                'updated_at' => now(),
            ]);

        if (!empty($request->masv) && !empty($request->khoa_hoc_id)) {
            DB::table('table_center_class_assignment_requests')
                ->where('id', '!=', $request->id)
                ->where('masv', $request->masv)
                ->where('khoa_hoc_id', $request->khoa_hoc_id)
                ->whereIn('trang_thai', CenterClassAssignmentConstants::OPEN_REQUEST_STATUSES)
                ->update([
                    'trang_thai' => CenterClassAssignmentConstants::REQUEST_STATUS_ASSIGNED,
                    'assigned_class_id' => $classId,
                    'handled_by' => $handledBy,
                    'handled_at' => now(),
                    'updated_at' => now(),
                ]);
        }
    }
}
