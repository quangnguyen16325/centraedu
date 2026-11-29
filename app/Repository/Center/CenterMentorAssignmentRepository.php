<?php

namespace App\Repository\Center;

use App\Constants\CenterUserRoleConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

/**
 * Repository for Center mentor assignment data operations.
 */
class CenterMentorAssignmentRepository
{
    /**
     * Get list of student IDs assigned to mentor email.
     *
     * @param string $mentorEmail
     *
     * @return array
     */
    public function getAssignedStudentIds(string $mentorEmail): array
    {
        if (empty($mentorEmail)) {
            return [];
        }

        return DB::table('table_center_mentor_assignment')
            ->where('mentor_email', $mentorEmail)
            ->where('trang_thai', 'active')
            ->pluck('masv')
            ->unique()
            ->toArray();
    }

    /**
     * Count students assigned to a mentor email.
     *
     * @param string $mentorEmail
     *
     * @return int
     */
    public function countAssignedStudents(string $mentorEmail): int
    {
        if (empty($mentorEmail)) {
            return 0;
        }

        return DB::table('table_center_mentor_assignment')
            ->where('mentor_email', $mentorEmail)
            ->where('trang_thai', 'active')
            ->distinct()
            ->count('masv');
    }

    /**
     * Check whether student is assigned to mentor email.
     *
     * @param string $masv
     * @param string $mentorEmail
     *
     * @return bool
     */
    public function isStudentAssignedToMentor(string $masv, string $mentorEmail): bool
    {
        if (empty($masv) || empty($mentorEmail)) {
            return false;
        }

        return DB::table('table_center_mentor_assignment')
            ->where('masv', $masv)
            ->where('mentor_email', $mentorEmail)
            ->where('trang_thai', 'active')
            ->exists();
    }

    /**
     * Get active mentors for a student.
     *
     * @param string $masv
     *
     * @return Collection<int, stdClass>
     */
    public function getMentorsForStudent(string $masv): Collection
    {
        return DB::table('table_center_mentor_assignment AS ma')
            ->leftJoin('table_center_phong_dt AS p', 'ma.mentor_email', '=', 'p.email')
            ->leftJoin('table_giangvien AS gv', 'ma.mentor_email', '=', 'gv.email')
            ->where('ma.masv', $masv)
            ->where('ma.trang_thai', 'active')
            ->select([
                'ma.id',
                'ma.masv',
                'ma.mentor_email',
                'ma.center_lhp_id',
                'ma.assigned_at',
                DB::raw("COALESCE(p.ho_ten, CONCAT(IFNULL(gv.hodem,''), ' ', IFNULL(gv.ten,'')), ma.mentor_email) AS ho_ten"),
            ])
            ->get();
    }

    /**
     * Get available mentor options from staff roles and active permissions.
     *
     * @return Collection<int, stdClass>
     */
    public function getAvailableMentors(): Collection
    {
        return DB::table('table_center_phong_dt AS staff')
            ->join('table_user_permissions AS permission', function ($join): void {
                $join->on('permission.email', '=', 'staff.email')
                    ->where('permission.login_role', CenterUserRoleConstants::ROLE_COVAN)
                    ->where('permission.is_active', 1);
            })
            ->where('staff.trang_thai', 1)
            ->where('staff.role', CenterUserRoleConstants::ROLE_COVAN)
            ->whereNotNull('staff.email')
            ->select([
                'staff.email',
                'staff.ho_ten',
                'staff.sdt',
            ])
            ->distinct()
            ->get()
            ->sortBy('ho_ten', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * Assign mentor to student.
     *
     * @param string $masv
     * @param string $mentorEmail
     * @param int|null $lhpId
     * @param string $assignedBy
     *
     * @return bool
     */
    public function assignMentor(string $masv, string $mentorEmail, ?int $lhpId = null, string $assignedBy = ''): bool
    {
        if (empty($masv) || empty($mentorEmail)) {
            return false;
        }

        DB::transaction(function () use ($masv, $mentorEmail, $lhpId, $assignedBy): void {
            // Lock the stable student row so two requests assigning the same
            // student cannot both insert a NULL-scoped assignment.
            DB::table('table_sinhvien')->where('masv', $masv)->lockForUpdate()->first();

            $assignment = DB::table('table_center_mentor_assignment')
                ->where('masv', $masv)
                ->where('mentor_email', $mentorEmail)
                ->when(
                    null === $lhpId,
                    fn ($query) => $query->whereNull('center_lhp_id'),
                    fn ($query) => $query->where('center_lhp_id', $lhpId)
                )
                ->lockForUpdate()
                ->first();

            if ($assignment) {
                DB::table('table_center_mentor_assignment')
                    ->where('id', $assignment->id)
                    ->update([
                        'trang_thai' => 'active',
                        'assigned_at' => now(),
                        'assigned_by' => $assignedBy,
                        'updated_at' => now(),
                    ]);

                return;
            }

            DB::table('table_center_mentor_assignment')->insert([
                'masv' => $masv,
                'mentor_email' => $mentorEmail,
                'center_lhp_id' => $lhpId,
                'loai' => 'mentor',
                'trang_thai' => 'active',
                'assigned_at' => now(),
                'assigned_by' => $assignedBy,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return true;
    }

    /**
     * Unassign mentor from student.
     *
     * @param string $masv
     * @param string $mentorEmail
     *
     * @return bool
     */
    public function unassignMentor(string $masv, string $mentorEmail): bool
    {
        if (empty($masv) || empty($mentorEmail)) {
            return false;
        }

        DB::table('table_center_mentor_assignment')
            ->where('masv', $masv)
            ->where('mentor_email', $mentorEmail)
            ->delete();

        return true;
    }

    /**
     * Delete all mentor assignments for a student.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function removeAllMentorAssignments(string $masv): bool
    {
        if (empty($masv)) {
            return false;
        }

        DB::table('table_center_mentor_assignment')
            ->where('masv', $masv)
            ->delete();

        return true;
    }

    /**
     * Get paginated mentor assignments filtered by keyword and type.
     *
     * @param string|null $search
     * @param string|null $type
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getAssignmentsPaginated(?string $search = null, ?string $type = null, int $perPage = 30): LengthAwarePaginator
    {
        $query = DB::table('table_center_mentor_assignment AS ma')
            ->leftJoin('table_sinhvien AS sv', 'sv.masv', '=', 'ma.masv')
            ->leftJoin('table_center_lophocphan AS lhp', 'lhp.id', '=', 'ma.center_lhp_id')
            ->select(
                'ma.*',
                DB::raw("CONCAT(IFNULL(sv.hodem,''), ' ', IFNULL(sv.ten,'')) AS sv_hoten"),
                'sv.email AS sv_email',
                'lhp.ten_lop',
                'lhp.ma_lop'
            );

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('ma.masv', 'LIKE', "%{$search}%")
                    ->orWhere('ma.mentor_email', 'LIKE', "%{$search}%")
                    ->orWhere('sv.ten', 'LIKE', "%{$search}%");
            });
        }

        if ($type) {
            $query->where('ma.loai', $type);
        }

        return $query->orderByDesc('ma.created_at')->paginate($perPage);
    }

    /**
     * Get active center classes for mentor assignment dropdown.
     *
     * @return Collection
     */
    public function getActiveClassOptions(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->orderBy('ten_lop')
            ->get(['id', 'ten_lop', 'ma_lop']);
    }

    /**
     * Get teachers with email for mentor dropdown.
     *
     * @return Collection
     */
    public function getTeacherOptions(): Collection
    {
        return DB::table('table_giangvien')
            ->whereNotNull('email')
            ->orderBy('ten')
            ->get(['email', 'hodem', 'ten']);
    }

    /**
     * Check whether a duplicate active assignment already exists.
     *
     * @param string $masv
     * @param string $mentorEmail
     * @param int|null $classId
     *
     * @return bool
     */
    public function hasActiveAssignment(string $masv, string $mentorEmail, ?int $classId = null): bool
    {
        $query = DB::table('table_center_mentor_assignment')
            ->where('masv', $masv)
            ->where('mentor_email', $mentorEmail)
            ->where('trang_thai', 'active');

        if ($classId) {
            $query->where('center_lhp_id', $classId);
        }

        return $query->exists();
    }

    /**
     * Insert a new mentor assignment row.
     *
     * @param array $data
     *
     * @return void
     */
    public function createAssignment(array $data): void
    {
        DB::table('table_center_mentor_assignment')->insert($data);
    }

    /**
     * Update status of a mentor assignment.
     *
     * @param int $id
     * @param string $status
     *
     * @return void
     */
    public function updateAssignmentStatus(int $id, string $status): void
    {
        DB::table('table_center_mentor_assignment')
            ->where('id', $id)
            ->update([
                'trang_thai' => $status,
                'updated_at' => now(),
            ]);
    }

    /**
     * Delete a mentor assignment by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteAssignmentById(int $id): void
    {
        DB::table('table_center_mentor_assignment')->where('id', $id)->delete();
    }

    /**
     * Find one mentor assignment with student and class info.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findAssignmentDetail(int $id): ?object
    {
        return DB::table('table_center_mentor_assignment AS ma')
            ->leftJoin('table_sinhvien AS sv', 'sv.masv', '=', 'ma.masv')
            ->leftJoin('table_center_lophocphan AS lhp', 'lhp.id', '=', 'ma.center_lhp_id')
            ->where('ma.id', $id)
            ->select(
                'ma.*',
                DB::raw("CONCAT(IFNULL(sv.hodem,''), ' ', IFNULL(sv.ten,'')) AS sv_hoten"),
                'sv.email AS sv_email',
                'lhp.ten_lop',
                'lhp.ma_lop'
            )
            ->first();
    }

    /**
     * Get notes for a mentor assignment.
     *
     * @param int $assignmentId
     *
     * @return Collection
     */
    public function getAssignmentNotes(int $assignmentId): Collection
    {
        return DB::table('table_center_mentor_notes')
            ->where('assignment_id', $assignmentId)
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Get messages for a mentor assignment.
     *
     * @param int $assignmentId
     *
     * @return Collection
     */
    public function getAssignmentMessages(int $assignmentId): Collection
    {
        return DB::table('table_center_mentor_messages')
            ->where('assignment_id', $assignmentId)
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Insert a new note for a mentor assignment.
     *
     * @param array $data
     *
     * @return void
     */
    public function createAssignmentNote(array $data): void
    {
        DB::table('table_center_mentor_notes')->insert($data);
    }
}
