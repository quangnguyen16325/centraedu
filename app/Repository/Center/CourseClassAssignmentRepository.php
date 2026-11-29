<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CourseClassAssignmentRepository
{
    /**
     * Check whether the source course still allows automatic enrollment.
     *
     * @param int $courseId
     *
     * @return bool
     */
    public function courseIsOpen(int $courseId): bool
    {
        return DB::table('table_center_khoa_hoc')->where('id', $courseId)->whereNull('deleted_at')
            ->where(fn (Builder $query) => $query->whereNull('trang_thai')->orWhere('trang_thai', '')
                ->orWhereIn('trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES))->exists();
    }

    /**
     * Read unexpired course entitlements for assignment synchronization.
     *
     * @return Collection
     */
    public function accessRecords(): Collection
    {
        return DB::table('table_center_course_access AS access')
            ->join('table_center_leads AS lead', 'lead.id', '=', 'access.lead_id')
            ->join('table_center_khoa_hoc AS course', 'course.id', '=', 'access.khoa_hoc_id')
            ->where('access.is_active', 1)->whereNotNull('lead.converted_to_masv')->whereNull('course.deleted_at')
            ->where(fn (Builder $query) => $query->whereNull('access.expires_at')->orWhere('access.expires_at', '>', now()))
            ->where(fn (Builder $query) => $query->whereNull('course.trang_thai')->orWhere('course.trang_thai', '')
                ->orWhereIn('course.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES))
            ->orderBy('access.id')
            ->get(['access.lead_id', 'access.khoa_hoc_id', 'access.order_id', 'lead.converted_to_masv AS masv']);
    }

    /**
     * Find public open classes belonging to courses eligible for automatic assignment.
     *
     * @param array $courseIds
     * @param int|null $classId
     *
     * @return Collection
     */
    public function activeClasses(array $courseIds, ?int $classId = null): Collection
    {
        return DB::table('table_center_lophocphan AS class')
            ->join('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->whereIn('class.khoa_hoc_id', $courseIds)
            ->when(null !== $classId, fn (Builder $query) => $query->where('class.id', $classId))
            ->whereNull('class.deleted_at')->whereNull('course.deleted_at')
            ->whereIn('class.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->where(fn (Builder $query) => $query->whereNull('course.trang_thai')->orWhere('course.trang_thai', '')
                ->orWhereIn('course.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES))
            ->where(fn (Builder $query) => $query->whereNull('class.participant_visibility')
                ->orWhere('class.participant_visibility', CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC))
            ->orderBy('class.id')
            ->get(['class.id', 'class.khoa_hoc_id', 'class.loai_hinh_hoc', 'class.cau_hinh_truc_tiep', 'class.cau_hinh_truc_tuyen', 'class.cau_hinh_video', 'class.lich_hoc', 'class.so_luong_toi_da']);
    }

    /**
     * Preserve withdrawal history even after a class is soft deleted.
     *
     * @param string $masv
     * @param int $courseId
     *
     * @return bool
     */
    public function hasWithdrawn(string $masv, int $courseId): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_WITHDRAWN)
            ->where('class.khoa_hoc_id', $courseId)->exists();
    }

    /**
     * Enroll only under an open class lock without reopening classes or overwriting withdrawals.
     *
     * @param string $masv
     * @param int $classId
     * @param bool $allowWithdrawn
     *
     * @return bool
     */
    public function enrollIfEligible(string $masv, int $classId, bool $allowWithdrawn = false): bool
    {
        return DB::transaction(function () use ($masv, $classId, $allowWithdrawn): bool {
            $class = DB::table('table_center_lophocphan')->where('id', $classId)
                ->lockForUpdate()->first(['id', 'khoa_hoc_id', 'trang_thai', 'deleted_at']);

            if (!$class || $class->deleted_at || !in_array($class->trang_thai, CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES, true)) {
                return false;
            }

            $eligibleClass = $this->activeClasses([(int)$class->khoa_hoc_id], $classId)->first();

            if (!$eligibleClass
                || (!$allowWithdrawn && $this->hasWithdrawn($masv, (int)$class->khoa_hoc_id))) {
                return false;
            }

            $enrollment = DB::table('table_center_sv_lophocphan')->where('center_lhp_id', $classId)
                ->where('masv', $masv)->lockForUpdate()->first(['trang_thai']);

            if ($enrollment && $allowWithdrawn) {
                return DB::table('table_center_sv_lophocphan')->where('center_lhp_id', $classId)->where('masv', $masv)
                    ->update(['trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE, 'updated_at' => now()]) >= 0;
            }

            if ($enrollment) {
                return CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE === (int)$enrollment->trang_thai;
            }

            $count = DB::table('table_center_sv_lophocphan')->where('center_lhp_id', $classId)
                ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)->count();

            if ((int)$eligibleClass->so_luong_toi_da > 0 && $count >= (int)$eligibleClass->so_luong_toi_da) {
                return false;
            }

            return DB::table('table_center_sv_lophocphan')->insert([
                'center_lhp_id' => $classId, 'masv' => $masv,
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                'ngay_dang_ky' => now()->toDateString(), 'created_at' => now(), 'updated_at' => now(),
            ]);
        });
    }
}
