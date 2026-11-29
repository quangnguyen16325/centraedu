<?php

namespace App\Repository\Api;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassAssignmentConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecommendationRepository
{
    public function __construct(
        private readonly MobileDiscoveryRepository $discoveryRepository
    ) {
    }

    /**
     * Get enrolled class IDs for a given student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getEnrolledClassIdsByMasv(string $masv): array
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('enrollment.center_lhp_id')
            ->toArray();
    }

    /**
     * Get program IDs for enrolled class IDs.
     *
     * @param array $enrolledClassIds
     *
     * @return array
     */
    public function getEnrolledProgramIdsByClassIds(array $enrolledClassIds): array
    {
        if (empty($enrolledClassIds)) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('id', $enrolledClassIds)
            ->pluck('program_id')
            ->unique()
            ->toArray();
    }

    /**
     * Get active available classes excluding enrolled classes.
     *
     * @param array $enrolledClassIds
     * @param int $limit
     *
     * @return Collection
     */
    public function getAvailableClasses(array $enrolledClassIds = [], int $limit = 20): Collection
    {
        $query = DB::table('table_center_lophocphan AS lhp')
            ->join('table_center_khoa_hoc AS kh', 'lhp.khoa_hoc_id', '=', 'kh.id')
            ->whereIn('lhp.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->where(function (Builder $query): void {
                $query->whereNull('lhp.visibility')->orWhere('lhp.visibility', CenterClassLifecycleConstants::VISIBILITY_PUBLIC);
            })
            ->whereIn('kh.id', $this->discoveryRepository->coursesQuery()->select('kh.id'))
            ->whereNull('lhp.deleted_at')
            ->where(fn (Builder $query) => $query->whereNull('lhp.ngay_ket_thuc')->orWhere('lhp.ngay_ket_thuc', '>=', now()->toDateString()))
            ->where(function (Builder $query): void {
                $query->whereNull('lhp.participant_visibility')
                    ->orWhere(
                        'lhp.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'lhp.id AS class_id',
                'lhp.ten_lop AS class_name',
                'lhp.ghi_chu AS description',
                'lhp.so_luong_toi_da AS max_students',
                'lhp.ngay_bat_dau',
                'lhp.ngay_ket_thuc',
                'lhp.program_id',
                'lhp.khoa_hoc_id',
                'kh.ten AS course_name',
                'kh.hoc_phi',
                'kh.thumbnail',
                'kh.video_intro'
            );

        if (!empty($enrolledClassIds)) {
            $query->whereNotIn('lhp.id', $enrolledClassIds);
        }

        return $query->orderByDesc('lhp.id')->limit($limit)->get();
    }

    /**
     * Get enrollment counts for class IDs.
     *
     * @param iterable $classIds
     *
     * @return Collection
     */
    public function getEnrollmentCountsByClassIds(iterable $classIds): Collection
    {
        return DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->groupBy('center_lhp_id')
            ->select('center_lhp_id', DB::raw('COUNT(*) as count'))
            ->pluck('count', 'center_lhp_id');
    }

    /**
     * Get approved reviews for a course.
     *
     * @param int $courseId
     * @param int $limit
     *
     * @return Collection
     */
    public function getApprovedCourseReviews(int $courseId, int $limit = 50): Collection
    {
        return DB::table('table_center_reviews AS r')
            ->leftJoin('table_center_leads AS l', 'r.masv', '=', 'l.converted_to_masv')
            ->where('r.khoa_hoc_id', $courseId)
            ->where('r.is_approved', 1)
            ->select(
                'r.id',
                'r.rating',
                'r.comment',
                'r.created_at',
                'l.ho_ten AS student_name'
            )
            ->orderBy('r.created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
