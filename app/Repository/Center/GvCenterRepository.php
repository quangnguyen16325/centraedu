<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterAttendanceConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\CenterVaoMuonConstants;
use App\Constants\GvCenterConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class GvCenterRepository
{
    private array $curriculumCatalogCache = [];
    private array $classProgramIdsCache = [];

    public function __construct(
        private readonly ?GvCenterQuestionBankRepository $questionBankRepository = null
    ) {
    }

    /**
     * Find a teacher by portal email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findTeacherByEmail(string $email): ?object
    {
        return DB::table('table_giangvien')
            ->whereRaw('LOWER(email) = ?', [strtolower(trim($email))])
            ->select('id', 'email', 'ma_gv', 'username', 'hodem', 'ten')
            ->first();
    }

    /**
     * Paginate classes assigned to a teacher.
     *
     * @param int $teacherId
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function paginateAssignedClasses(int $teacherId, array $filters): LengthAwarePaginator
    {
        $query = $this->assignedClassQuery($teacherId);

        $this->applyFilters($query, $filters);

        if (GvCenterConstants::SORT_CLASS_NAME === ($filters['sort'] ?? null)) {
            $query->orderBy('class.ten_lop')->orderBy('class.id');
        } else {
            $query->orderByDesc('class.ngay_bat_dau')->orderByDesc('class.id');
        }

        return $query->paginate(GvCenterConstants::LIST_PER_PAGE)
            ->withQueryString();
    }

    /**
     * Find an assigned class for teacher detail.
     *
     * @param int $teacherId
     * @param int $classId
     *
     * @return object|null
     */
    public function findAssignedClass(int $teacherId, int $classId): ?object
    {
        return $this->assignedClassQuery($teacherId)
            ->where('class.id', $classId)
            ->first();
    }

    /**
     * Get non-rejected student leaves for online sessions grouped by session id.
     *
     * @param Collection $sessions
     *
     * @return Collection
     */
    public function getStudentLeavesForOnlineSessions(Collection $sessions): Collection
    {
        if ($sessions->isEmpty()) {
            return collect();
        }

        $sessionIds = $sessions->pluck('id')->map(fn ($id): int => (int)$id)->unique()->values()->all();
        $classIds = $sessions->pluck('class_id')->map(fn ($id): int => (int)$id)->unique()->values()->all();
        $dates = $sessions->pluck('ngay_hoc')->map(fn ($date): string => Carbon::parse($date)->toDateString())->unique()->values()->all();

        $leaves = DB::table('table_center_don_nghi AS leave_request')
            ->leftJoin('table_sinhvien AS student', 'student.masv', '=', 'leave_request.masv')
            ->where('leave_request.trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->where(function (Builder $query) use ($sessionIds, $classIds, $dates): void {
                $query->whereIn('leave_request.online_session_id', $sessionIds)
                    ->orWhere(function (Builder $legacy) use ($classIds, $dates): void {
                        $legacy->whereNull('leave_request.online_session_id')
                            ->whereNull('leave_request.lich_day_id')
                            ->whereIn('leave_request.center_lhp_id', $classIds)
                            ->whereIn(DB::raw('DATE(leave_request.ngay_nghi)'), $dates);
                    });
            })
            ->select(
                'leave_request.masv',
                'leave_request.center_lhp_id',
                'leave_request.online_session_id',
                'leave_request.ngay_nghi',
                'leave_request.trang_thai',
                'student.hodem',
                'student.ten'
            )
            ->get();

        return $sessions->mapWithKeys(function (object $session) use ($leaves): array {
            $sessionDate = Carbon::parse($session->ngay_hoc)->toDateString();
            $matched = $leaves->filter(function (object $leave) use ($session, $sessionDate): bool {
                if (null !== $leave->online_session_id) {
                    return (int)$leave->online_session_id === (int)$session->id;
                }

                return (int)$leave->center_lhp_id === (int)$session->class_id
                    && Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDate;
            })->unique('masv')->values();

            return [(int)$session->id => $matched];
        });
    }

    /**
     * Get active students grouped by class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getStudentsByClassIds(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->whereIn('enrollment.center_lhp_id', $classIds)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select(
                'enrollment.center_lhp_id',
                'student.masv',
                'student.hodem',
                'student.ten',
                'student.email'
            )
            ->orderBy('student.hodem')
            ->orderBy('student.ten')
            ->get()
            ->groupBy('center_lhp_id');
    }

    /**
     * Get current and upcoming sessions grouped by class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getCurrentAndUpcomingSessions(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $now = now();

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'session.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->whereIn('session.center_lhp_id', $classIds);

        $this->applyUpcomingSessionFilter($onlineQuery, 'session.ngay_hoc', $now);
        $this->applyUpcomingSessionFilter($offlineQuery, 'session.ngay', $now);

        $onlineSessions = $this->excludeHolidays($onlineQuery, 'session.ngay_hoc')
            ->where(function (Builder $query) use ($now): void {
                $query->where(function (Builder $todayQuery) use ($now): void {
                    $todayQuery->whereDate('session.ngay_hoc', $now->toDateString())
                        ->whereNotIn('session.trang_thai', ['huy', 'cancelled', 'da_huy']);
                })->orWhere(function (Builder $futureQuery): void {
                    $futureQuery->whereNull('session.trang_thai')
                        ->orWhereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
                });
            })
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_platform',
                'session.meeting_url',
                'session.noi_dung_giang',
                DB::raw('NULL AS room'),
                'config.room_type',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode")
            )
            ->get();
        $offlineSessions = $this->excludeHolidays($offlineQuery, 'session.ngay')
            ->whereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES)
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                DB::raw('NULL AS meeting_platform'),
                DB::raw('NULL AS meeting_url'),
                'session.noi_dung AS noi_dung_giang',
                'session.phong_hoc AS room',
                DB::raw('NULL AS room_type'),
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode")
            )
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->groupBy('center_lhp_id')
            ->map(static fn (Collection $sessions): object => $sessions->first());
    }

    /**
     * Get sessions for an assigned class in a date range.
     *
     * @param int $classId
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return Collection
     */
    public function getClassSessions(int $classId, ?string $dateFrom, ?string $dateTo): Collection
    {
        $onlineQuery = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'session.center_lhp_id')
            ->where('session.center_lhp_id', $classId)
            ->whereNull('session.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->where('session.center_lhp_id', $classId);

        $this->applySessionDateRange($onlineQuery, 'session.ngay_hoc', $dateFrom, $dateTo);
        $this->applySessionDateRange($offlineQuery, 'session.ngay', $dateFrom, $dateTo);

        $onlineSessions = $this->excludeHolidays($onlineQuery, 'session.ngay_hoc')
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_platform',
                'session.meeting_url',
                'session.noi_dung_giang',
                'session.diem_danh_status',
                DB::raw('NULL AS room'),
                'config.room_type',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode")
            )
            ->get();
        $offlineSessions = $this->excludeHolidays($offlineQuery, 'session.ngay')
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                DB::raw('NULL AS meeting_platform'),
                DB::raw('NULL AS meeting_url'),
                'session.noi_dung AS noi_dung_giang',
                DB::raw('NULL AS diem_danh_status'),
                'session.phong_hoc AS room',
                DB::raw('NULL AS room_type'),
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode")
            )
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->values();
    }

    /**
     * Get active classes for the teacher portal sidebar.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getActiveClassesForSidebar(int $teacherId): Collection
    {
        return DB::table('table_center_lophocphan AS class')
            ->where(function (Builder $query) use ($teacherId): void {
                $query->where('class.id_gv', $teacherId)
                    ->orWhere('class.id_gv2', $teacherId);
            })
            ->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassLifecycleConstants::ACTIVE_SESSION_CLASS_STATUSES)
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select('class.id', 'class.so_luong_toi_da')
            ->get();
    }

    /**
     * Count homework submissions pending grading for classes.
     *
     * @param array $classIds
     *
     * @return int
     */
    public function countPendingHomeworkForClassIds(array $classIds): int
    {
        if (empty($classIds)) {
            return 0;
        }

        return (int)DB::table('table_center_bai_tap_nop AS n')
            ->join('table_center_bai_tap AS bt', 'n.bai_tap_id', '=', 'bt.id')
            ->whereIn('bt.center_lhp_id', $classIds)
            ->whereNull('n.diem')
            ->count();
    }

    /**
     * Get completed teaching sessions for a teacher.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getCompletedTeachingHistory(int $teacherId): Collection
    {
        $onlineSessions = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_hocphan AS subject', 'class.id_hocphan', '=', 'subject.id')
            ->whereNull('class.deleted_at')
            ->whereNull('session.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->whereIn('session.trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
            ])
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.ghi_chu',
                'session.noi_dung_giang',
                'session.trang_thai',
                'class.ten_lop',
                'subject.tenhocphan',
                DB::raw('NULL AS phong_hoc'),
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode")
            );
        $this->applyTeacherAssignment($onlineSessions, $teacherId);

        $offlineSessions = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_hocphan AS subject', 'class.id_hocphan', '=', 'subject.id')
            ->whereNull('class.deleted_at')
            ->where('session.trang_thai', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED)
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'session.id',
                'session.center_lhp_id',
                DB::raw('session.ngay AS ngay_hoc'),
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                DB::raw('NULL AS ghi_chu'),
                'session.noi_dung AS noi_dung_giang',
                'session.trang_thai',
                'class.ten_lop',
                'subject.tenhocphan',
                'session.phong_hoc',
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode")
            );
        $this->applyTeacherAssignment($offlineSessions, $teacherId);

        return $onlineSessions
            ->get()
            ->merge($offlineSessions->get())
            ->sortByDesc(fn (object $session): string => sprintf(
                '%s %s',
                $session->ngay_hoc ?? '',
                $session->gio_bat_dau ?? ''
            ))
            ->values();
    }

    /**
     * Get teaching profile statistics for classes.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function getTeachingProfileStatistics(array $classIds): array
    {
        if (empty($classIds)) {
            return [
                'student_count' => 0,
                'session_count' => 0,
                'homework_count' => 0,
            ];
        }

        $studentCount = DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->distinct('masv')
            ->count('masv');
        $onlineSessionCount = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
            ])
            ->count();
        $offlineSessionCount = DB::table('table_center_lich_day')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED)
            ->count();
        $homeworkCount = DB::table('table_center_homework')
            ->whereIn('center_lhp_id', $classIds)
            ->count();

        return [
            'student_count' => $studentCount,
            'session_count' => $onlineSessionCount + $offlineSessionCount,
            'homework_count' => $homeworkCount,
        ];
    }

    /**
     * Update teacher personal profile fields by email.
     *
     * @param string $email
     * @param array $payload
     *
     * @return void
     */
    public function updateTeacherProfileByEmail(string $email, array $payload): void
    {
        if (empty($payload)) {
            return;
        }

        DB::table('table_giangvien')
            ->where('email', $email)
            ->update($payload);
    }

    /**
     * Get active regulations for teachers with optional filters.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getActiveQuyDinhGvList(array $filters = []): LengthAwarePaginator
    {
        $query = DB::table('table_center_quy_dinh_gv')
            ->where('is_active', 1)
            ->select('id', 'tieu_de', 'noi_dung', 'loai', 'is_active', 'file_path', 'file_name', 'created_by', 'created_at', 'updated_at');

        if (!empty($filters['loai'])) {
            $query->where('loai', $filters['loai']);
        }

        if (!empty($filters['search'])) {
            $search = trim((string)$filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('tieu_de', 'like', '%' . $search . '%')
                    ->orWhere('noi_dung', 'like', '%' . $search . '%');
            });
        }

        $sort = $filters['sort'] ?? 'sequence';

        if ('sequence' === $sort) {
            $rules = $query->get()->sort(function (object $left, object $right): int {
                preg_match('/^[^\pL\pN]*([0-9]+)[.)]/u', (string)$left->tieu_de, $leftMatches);
                preg_match('/^[^\pL\pN]*([0-9]+)[.)]/u', (string)$right->tieu_de, $rightMatches);
                $leftNumber = isset($leftMatches[1]) ? (int)$leftMatches[1] : null;
                $rightNumber = isset($rightMatches[1]) ? (int)$rightMatches[1] : null;

                if (null === $leftNumber || null === $rightNumber) {
                    if ($leftNumber !== $rightNumber) {
                        return null === $leftNumber ? 1 : -1;
                    }
                } elseif ($leftNumber !== $rightNumber) {
                    return $leftNumber <=> $rightNumber;
                }

                return strnatcasecmp((string)$left->tieu_de, (string)$right->tieu_de)
                    ?: ((int)$left->id <=> (int)$right->id);
            })->values();
            $page = LengthAwarePaginator::resolveCurrentPage();

            return (new LengthAwarePaginator(
                $rules->forPage($page, 10)->values(),
                $rules->count(),
                10,
                $page,
                ['path' => LengthAwarePaginator::resolveCurrentPath()]
            ))->withQueryString();
        }

        if ('oldest' === $sort) {
            $query->orderBy('created_at');
        } elseif ('name' === $sort) {
            $query->orderBy('tieu_de');
        } else {
            $query->orderByDesc('created_at');
        }

        return $query->paginate(10)->withQueryString();
    }

    /**
     * Save attendance and synchronize an unambiguous teacher-reported late entry.
     *
     * @param array $data
     *
     * @return void
     */
    public function saveAttendance(array $data): void
    {
        $classId = (int)$data['center_lhp_id'];
        $date = (string)$data['ngay'];
        $studentCode = (string)$data['masv'];
        $status = (string)$data['trang_thai'];
        $sessionId = !empty($data['session_id']) ? (int)$data['session_id'] : null;

        DB::transaction(function () use ($classId, $date, $studentCode, $status, $sessionId): void {
            $match = [
                'masv' => $studentCode,
                'center_lhp_id' => $classId,
            ];

            if ($sessionId) {
                $match['session_id'] = $sessionId;
            } else {
                $match['ngay'] = $date;
            }

            $values = [
                'ngay' => $date,
                'trang_thai' => $status,
                'updated_at' => now(),
            ];

            if ($sessionId) {
                $values['session_id'] = $sessionId;
            }

            DB::table('table_center_diemdanh')->updateOrInsert($match, $values);

            if ($sessionId) {
                $presentCount = DB::table('table_center_diemdanh')
                    ->where('center_lhp_id', $classId)
                    ->where('session_id', $sessionId)
                    ->whereIn('trang_thai', ['present', 'late'])
                    ->count();

                $absentCount = DB::table('table_center_diemdanh')
                    ->where('center_lhp_id', $classId)
                    ->where('session_id', $sessionId)
                    ->whereIn('trang_thai', ['absent', 'excused'])
                    ->count();

                DB::table('table_center_online_session')
                    ->where('id', $sessionId)
                    ->update([
                        'diem_danh_status' => 'da_diem_danh',
                        'so_sv_co_mat' => $presentCount,
                        'so_sv_vang' => $absentCount,
                        'updated_at' => now(),
                    ]);
            }

            $lateEntryQuery = DB::table('table_center_vao_muon')
                ->where('center_lhp_id', $classId)
                ->where('doi_tuong', CenterVaoMuonConstants::TARGET_STUDENT)
                ->where('email_or_masv', $studentCode)
                ->whereDate('ngay', $date)
                ->where('reported_by', CenterVaoMuonConstants::REPORTER_TEACHER);

            if (CenterAttendanceConstants::STATUS_LATE !== $status) {
                $lateEntryQuery->delete();

                return;
            }

            $sessions = DB::table('table_center_online_session')
                ->where('center_lhp_id', $classId)
                ->whereDate('ngay_hoc', $date)
                ->whereNull('deleted_at')
                ->whereNotNull('gio_bat_dau')
                ->whereNotIn('trang_thai', [
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                ])
                ->select(['id', 'gio_bat_dau'])
                ->limit(2)
                ->get();

            if (1 !== $sessions->count()) {
                return;
            }

            $session = $sessions->first();
            (clone $lateEntryQuery)->whereNull('online_session_id')->delete();

            DB::table('table_center_vao_muon')->upsert(
                [[
                    'center_lhp_id' => $classId,
                    'online_session_id' => $session->id,
                    'doi_tuong' => CenterVaoMuonConstants::TARGET_STUDENT,
                    'email_or_masv' => $studentCode,
                    'ngay' => $date,
                    'gio_bat_dau' => $session->gio_bat_dau,
                    'ly_do' => CenterVaoMuonConstants::TEACHER_ATTENDANCE_REASON,
                    'reported_by' => CenterVaoMuonConstants::REPORTER_TEACHER,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]],
                ['online_session_id', 'doi_tuong', 'email_or_masv'],
                ['center_lhp_id', 'ngay', 'gio_bat_dau', 'ly_do', 'reported_by', 'updated_at']
            );
        });
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param int $classId
     * @param string $studentCode
     *
     * @return bool
     */
    public function isAttendanceStudentEnrolled(int $classId, string $studentCode): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode)
            ->where('trang_thai', 0)
            ->exists();
    }

    /**
     * Get students assigned to an attendance class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getAttendanceStudents(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join(
                'table_sinhvien AS student',
                DB::raw('enrollment.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('student.masv COLLATE utf8mb4_unicode_ci')
            )
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->select(
                'student.masv',
                'student.hodem',
                'student.ten',
                'enrollment.trang_thai AS sl_status'
            )
            ->orderBy('student.ten')
            ->get();
    }

    /**
     * Get attendance records for a class date.
     *
     * @param int $classId
     * @param string $date
     * @param int|null $sessionId
     *
     * @return Collection
     */
    public function getAttendanceRecords(int $classId, string $date, ?int $sessionId = null): Collection
    {
        $query = DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId);

        if ($sessionId) {
            $sessionRecords = (clone $query)->where('session_id', $sessionId)
                ->select('masv', 'trang_thai', 'ghi_chu')
                ->get();

            if ($sessionRecords->isNotEmpty()) {
                return $sessionRecords;
            }
        }

        return $query->where('ngay', $date)
            ->where(function ($q) use ($sessionId) {
                $q->whereNull('session_id');

                if ($sessionId) {
                    $q->orWhere('session_id', $sessionId);
                }
            })
            ->select('masv', 'trang_thai', 'ghi_chu')
            ->get();
    }

    /**
     * Get student leave requests for a class date.
     *
     * @param int $classId
     * @param string $date
     * @param int|null $sessionId
     *
     * @return Collection
     */
    public function getAttendanceLeaveRequests(int $classId, string $date, ?int $sessionId = null): Collection
    {
        $query = DB::table('table_center_don_nghi')
            ->where('center_lhp_id', $classId)
            ->where('ngay_nghi', $date)
            ->select('masv', 'trang_thai', 'ly_do');

        if ($sessionId) {
            $query->where('online_session_id', $sessionId);
        }

        return $query->get();
    }

    /**
     * Get teaching content for a class date.
     *
     * @param int $classId
     * @param string $date
     *
     * @return string|null
     */
    public function getAttendanceTeachingContent(int $classId, string $date): ?string
    {
        return DB::table('table_center_noidung_giangday')
            ->where('center_lhp_id', $classId)
            ->where('ngay', $date)
            ->value('noi_dung');
    }

    /**
     * Update the note of an existing attendance record.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     * @param string|null $note
     * @param int|null $sessionId
     *
     * @return bool
     */
    public function updateAttendanceNote(
        int $classId,
        string $studentCode,
        string $date,
        ?string $note,
        ?int $sessionId = null
    ): bool {
        $query = DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode);

        if ($sessionId) {
            $query->where('session_id', $sessionId);
        } else {
            $query->where('ngay', $date);
        }

        $existing = (clone $query)->first();

        if (!$existing && $sessionId) {
            $existing = DB::table('table_center_diemdanh')
                ->where('center_lhp_id', $classId)
                ->where('masv', $studentCode)
                ->where('ngay', $date)
                ->first();
        }

        if (!$existing) {
            return false;
        }

        DB::table('table_center_diemdanh')
            ->where('id', $existing->id)
            ->update([
                'ghi_chu' => $note,
                'updated_at' => now(),
            ]);

        return true;
    }

    /**
     * Get online class sessions for teacher schedule with filters.
     *
     * @param int $teacherId
     * @param array $filters
     *
     * @return Collection
     */
    public function getOnlineSessionsForTeacherSchedule(int $teacherId, array $filters = []): Collection
    {
        $sessionData = $this->resolveTargetOnlineSessionData($teacherId, $filters);
        $targetSessionIds = $sessionData['target_ids'] ?? [];
        $sessionCounts = $sessionData['session_counts'] ?? [];

        if (empty($targetSessionIds)) {
            return collect();
        }

        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_program AS program', 'program.id', '=', 'class.program_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_monhoc AS subject', 'subject.id', '=', 'class.id_hocphan')
            ->leftJoin('table_giangvien AS primary_teacher', 'primary_teacher.id', '=', 'class.id_gv')
            ->leftJoin('table_giangvien AS secondary_teacher', 'secondary_teacher.id', '=', 'class.id_gv2')
            ->whereIn('session.id', $targetSessionIds);

        $today = Carbon::today()->format('Y-m-d');

        $sessions = $query->select(
            'session.id',
            'session.center_lhp_id',
            'session.ngay_hoc',
            'session.gio_bat_dau',
            'session.gio_ket_thuc',
            'session.trang_thai',
            'session.meeting_platform',
            'session.meeting_url',
            'session.noi_dung_giang',
            'session.tai_lieu',
            'config.room_type',
            'class.id AS class_id',
            'class.cau_hinh_truc_tuyen',
            'class.ten_lop',
            'class.ma_lop',
            'class.ngay_bat_dau AS class_ngay_bat_dau',
            'class.ngay_ket_thuc AS class_ngay_ket_thuc',
            'class.program_id',
            'class.programs_json',
            'class.khoa_hoc_id',
            'class.id_hocphan',
            'class.id_gv',
            'class.id_gv2',
            'program.ten AS program_name',
            'course.ten AS course_name',
            'course.program_id AS course_program_id',
            'subject.ten_monhoc AS subject_name',
            DB::raw("TRIM(CONCAT(COALESCE(primary_teacher.hodem, ''), ' ', COALESCE(primary_teacher.ten, ''))) AS primary_teacher_name"),
            DB::raw("TRIM(CONCAT(COALESCE(secondary_teacher.hodem, ''), ' ', COALESCE(secondary_teacher.ten, ''))) AS secondary_teacher_name"),
            'primary_teacher.ma_gv AS primary_teacher_code'
        )
        ->orderByRaw('CASE WHEN session.ngay_hoc = ? THEN 1 WHEN session.ngay_hoc > ? THEN 2 ELSE 3 END', [$today, $today])
        ->orderBy('session.ngay_hoc', 'asc')
        ->orderBy('session.gio_bat_dau', 'asc')
        ->get();

        $nextSessions = $sessionData['next_sessions'] ?? [];

        return $sessions->map(function ($s) use ($sessionCounts, $nextSessions) {
            $s->total_sessions_in_filter = $sessionCounts[(int)$s->center_lhp_id] ?? 1;

            $nextSession = $nextSessions[(int)$s->center_lhp_id] ?? null;

            if ($nextSession && (int)$nextSession->id !== (int)$s->id) {
                $s->next_session_date = Carbon::parse($nextSession->ngay_hoc)->format('d/m/Y');
                $s->next_session_time = substr($nextSession->gio_bat_dau, 0, 5) . ' - ' . substr($nextSession->gio_ket_thuc, 0, 5);
                $s->next_session_id = (int)$nextSession->id;
            } else {
                $s->next_session_date = null;
                $s->next_session_time = null;
                $s->next_session_id = null;
            }

            return $s;
        });
    }

    /**
     * Load online access configuration for a batch of classes.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getClassOnlineConfigs(array $classIds): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->pluck('cau_hinh_truc_tuyen', 'id');
    }

    /**
     * Get available curriculum materials for an online session.
     *
     * @param object $session
     *
     * @return Collection
     */
    public function getCurriculumMaterialsForSession(object $session): Collection
    {
        $programIds = $this->resolveSessionProgramIds($session);

        if (!$programIds) {
            return collect();
        }

        sort($programIds);
        $cacheKey = implode(',', $programIds);
        $materials = $this->curriculumCatalogCache[$cacheKey] ??= $this->loadCurriculumMaterials($programIds);

        $currentSelectedMaterialId = $this->getCurrentSessionMaterialId((int)$session->id);

        return $materials->map(function ($material) use ($currentSelectedMaterialId, $session) {
            $material = clone $material;
            $material->is_selected = ($currentSelectedMaterialId && (int)$material->id === (int)$currentSelectedMaterialId)
                || (!$currentSelectedMaterialId && !empty($session->tai_lieu) && (int)$material->id === (int)$session->tai_lieu);

            return $material;
        });
    }

    /**
     * Get current presentation material id for an online session.
     *
     * @param int $sessionId
     *
     * @return int|null
     */
    public function getCurrentSessionMaterialId(int $sessionId): ?int
    {
        $sourceId = DB::table('table_center_online_session_presentations AS presentation')
            ->join(
                'table_center_online_session_materials AS mapping',
                'mapping.id',
                '=',
                DB::raw('COALESCE(NULLIF(presentation.primary_material_id, 0), presentation.active_material_id)')
            )
            ->where('presentation.online_session_id', $sessionId)
            ->where('mapping.source_type', 'document')
            ->value('mapping.source_id');

        return $sourceId ? (int)$sourceId : null;
    }

    /**
     * Set a document as the primary presentation for an online session.
     *
     * @param int $sessionId
     * @param int $documentId
     * @param string $actorEmail
     *
     * @return bool
     */
    public function setSessionPresentationMaterial(int $sessionId, int $documentId, string $actorEmail): bool
    {
        $session = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->where('session.id', $sessionId)
            ->whereNull('session.deleted_at')
            ->first([
                'session.id',
                'class.program_id',
                'class.programs_json',
                'class.khoa_hoc_id',
                'course.program_id AS course_program_id',
            ]);

        if (!$session) {
            return false;
        }

        $availableMaterials = $this->getCurriculumMaterialsForSession($session);
        $document = $availableMaterials->firstWhere('id', $documentId);

        if (!$document) {
            return false;
        }

        $filename = (string)($document->file_name ?: $document->ten);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $materialType = in_array($ext, ['ppt', 'pptx', 'odp'], true) ? 'presentation' : ('pdf' === $ext ? 'pdf' : 'document');

        return DB::transaction(function () use ($sessionId, $document, $materialType, $actorEmail): bool {
            $existing = DB::table('table_center_online_session_materials')
                ->where('online_session_id', $sessionId)
                ->where('source_type', 'document')
                ->where('source_id', $document->id)
                ->first();

            if ($existing) {
                $materialId = (int)$existing->id;
                DB::table('table_center_online_session_materials')
                    ->where('id', $materialId)
                    ->update([
                        'sort_order' => 0,
                        'updated_at' => now(),
                    ]);
            } else {
                $materialId = (int)DB::table('table_center_online_session_materials')->insertGetId([
                    'online_session_id' => $sessionId,
                    'source_type' => 'document',
                    'source_id' => $document->id,
                    'display_name' => (string)($document->ten ?: $document->file_name),
                    'material_type' => $materialType,
                    'assigned_by' => $actorEmail,
                    'sort_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $presentation = DB::table('table_center_online_session_presentations')
                ->where('online_session_id', $sessionId)
                ->first();

            if ($presentation) {
                DB::table('table_center_online_session_presentations')
                    ->where('id', $presentation->id)
                    ->update([
                        'primary_material_id' => $materialId,
                        'active_material_id' => $materialId,
                        'current_page' => 1,
                        'sequence' => (int)($presentation->sequence ?? 0) + 1,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('table_center_online_session_presentations')->insert([
                    'online_session_id' => $sessionId,
                    'primary_material_id' => $materialId,
                    'active_material_id' => $materialId,
                    'current_page' => 1,
                    'sequence' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('table_center_online_session')
                ->where('id', $sessionId)
                ->update([
                    'tai_lieu' => $document->id,
                    'updated_at' => now(),
                ]);

            return true;
        });
    }

    /**
     * Clear presentation material for an online session.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function clearSessionPresentationMaterial(int $sessionId): bool
    {
        DB::table('table_center_online_session_presentations')
            ->where('online_session_id', $sessionId)
            ->update([
                'primary_material_id' => null,
                'active_material_id' => null,
                'updated_at' => now(),
            ]);

        DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'tai_lieu' => null,
                'updated_at' => now(),
            ]);

        return true;
    }

    /**
     * Check if a teacher is assigned to an online session.
     *
     * @param int $teacherId
     * @param int $sessionId
     *
     * @return bool
     */
    public function isTeacherAssignedToSession(int $teacherId, int $sessionId): bool
    {
        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->where('session.id', $sessionId)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at');

        $this->applyTeacherAssignment($query, $teacherId);

        return $query->exists();
    }

    /**
     * Get question bank view data with filters and pagination.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getQuestionBankViewData(array $ctx, array $filters = []): array
    {
        return $this->questionBankRepo()->getQuestionBankViewData($ctx, $filters);
    }

    /**
     * Get question bank item detail.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getQuestionBankDetail(int $id): ?object
    {
        return $this->questionBankRepo()->getQuestionBankDetail($id);
    }

    /**
     * Save a new question bank item.
     *
     * @param array $data
     *
     * @return int
     */
    public function saveQuestionBankItem(array $data): int
    {
        return $this->questionBankRepo()->saveQuestionBankItem($data);
    }

    /**
     * Update an existing question bank item.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateQuestionBankItem(int $id, array $data): bool
    {
        return $this->questionBankRepo()->updateQuestionBankItem($id, $data);
    }

    /**
     * Delete a question bank item.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteQuestionBankItem(int $id): bool
    {
        return $this->questionBankRepo()->deleteQuestionBankItem($id);
    }

    /**
     * Count single questions matching filters.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return int
     */
    public function getSingleQuestionsCount(array $ctx, array $filters = []): int
    {
        return $this->questionBankRepo()->getSingleQuestionsCount($ctx, $filters);
    }

    /**
     * Count question groups matching filters.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return int
     */
    public function getQuestionGroupsCount(array $ctx, array $filters = []): int
    {
        return $this->questionBankRepo()->getQuestionGroupsCount($ctx, $filters);
    }

    /**
     * Get question groups view data.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getQuestionGroupsViewData(array $ctx, array $filters = []): array
    {
        return $this->questionBankRepo()->getQuestionGroupsViewData($ctx, $filters);
    }

    /**
     * Get question group detail.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getQuestionGroupDetail(int $id): ?object
    {
        return $this->questionBankRepo()->getQuestionGroupDetail($id);
    }

    /**
     * Save a new question group.
     *
     * @param array $groupData
     * @param array $questions
     *
     * @return int
     */
    public function saveQuestionGroup(array $groupData, array $questions = []): int
    {
        return $this->questionBankRepo()->saveQuestionGroup($groupData, $questions);
    }

    /**
     * Update an existing question group.
     *
     * @param int $id
     * @param array $groupData
     * @param array $questions
     *
     * @return bool
     */
    public function updateQuestionGroup(int $id, array $groupData, array $questions = []): bool
    {
        return $this->questionBankRepo()->updateQuestionGroup($id, $groupData, $questions);
    }

    /**
     * Delete a question group.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteQuestionGroup(int $id): bool
    {
        return $this->questionBankRepo()->deleteQuestionGroup($id);
    }

    /**
     * Create a new question category.
     *
     * @param array $data
     *
     * @return object
     */
    public function createCategory(array $data): object
    {
        return $this->questionBankRepo()->createCategory($data);
    }

    /**
     * Get active subjects.
     *
     * @return Collection
     */
    public function getActiveSubjects(): Collection
    {
        return $this->questionBankRepo()->getActiveSubjects();
    }

    /**
     * Get normalized group items.
     *
     * @param int $id
     *
     * @return Collection
     */
    public function getNormalizedGroupItems(int $id): Collection
    {
        return $this->questionBankRepo()->getNormalizedGroupItems($id);
    }

    /**
     * Search standalone questions for group picker.
     *
     * @param string $search
     * @param array $monhocIds
     *
     * @return array
     */
    public function searchStandaloneQuestionsForGroup(string $search, array $monhocIds = []): array
    {
        return $this->questionBankRepo()->searchStandaloneQuestionsForGroup($search, $monhocIds);
    }

    /**
     * Preview bank questions for group picker.
     *
     * @param array $ids
     *
     * @return array
     */
    public function previewBankQuestionsForGroup(array $ids): array
    {
        return $this->questionBankRepo()->previewBankQuestionsForGroup($ids);
    }

    /**
     * Search source groups for group picker.
     *
     * @param string $search
     * @param int|null $exceptId
     *
     * @return array
     */
    public function searchSourceGroupsForGroup(string $search, ?int $exceptId = null): array
    {
        return $this->questionBankRepo()->searchSourceGroupsForGroup($search, $exceptId);
    }

    /**
     * Get source group items.
     *
     * @param int $groupId
     *
     * @return array
     */
    public function getSourceGroupItems(int $groupId): array
    {
        return $this->questionBankRepo()->getSourceGroupItems($groupId);
    }

    /**
     * Preview group items.
     *
     * @param int $groupId
     * @param array $ids
     *
     * @return array
     */
    public function previewGroupItems(int $groupId, array $ids): array
    {
        return $this->questionBankRepo()->previewGroupItems($groupId, $ids);
    }

    /**
     * Get all assigned classes for a teacher.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getTeacherAssignedClasses(int $teacherId): Collection
    {
        return $this->assignedClassQuery($teacherId)->get();
    }

    /**
     * Get teacher online sessions with pagination or collection.
     *
     * @param int $teacherId
     * @param array $filters
     * @param bool $paginate
     * @param int $perPage
     *
     * @return LengthAwarePaginator|Collection
     */
    public function getTeacherOnlineSessions(
        int $teacherId,
        array $filters,
        bool $paginate = true,
        int $perPage = 5
    ): LengthAwarePaginator|Collection {
        $teacherClassIds = $this->assignedClassQuery($teacherId)->pluck('class.id')->all();

        if (empty($teacherClassIds)) {
            return $paginate
                ? new LengthAwarePaginator(collect(), 0, $perPage, 1, ['path' => LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()])
                : collect();
        }

        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $lhpId = isset($filters['lhp_id']) && '' !== (string)$filters['lhp_id'] ? (int)$filters['lhp_id'] : null;
        $classSearch = trim((string)($filters['class_search'] ?? ''));
        $search = trim((string)($filters['search'] ?? ''));
        $status = $filters['trang_thai'] ?? null;
        $sort = $filters['sort'] ?? 'recent';

        $query = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->whereIn('s.center_lhp_id', $teacherClassIds)
            ->whereNull('s.deleted_at')
            ->whereNull('l.deleted_at')
            ->where(function (Builder $builder): void {
                $builder->whereNotIn('s.trang_thai', ['huy', 'cancelled', 'da_huy'])
                    ->orWhereNotNull('s.actual_start_at');
            })
            ->select([
                's.id',
                's.center_lhp_id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.trang_thai',
                's.meeting_url',
                's.recording_url',
                's.actual_start_at',
                's.actual_end_at',
                's.so_sv_co_mat',
                's.so_sv_vang',
                'l.ten_lop AS class_name',
                'l.ten_lop',
                'l.ma_lop AS class_code',
                'l.ma_lop',
                'l.so_luong_toi_da',
                'l.trang_thai AS class_status',
                'l.ngay_ket_thuc AS class_end_date',
                'l.cau_hinh_truc_tuyen',
                'l.cau_hinh_truc_tiep',
                'l.id_gv',
                'gv.id AS gv_id',
                'gv.ma_gv AS gv_code',
                'gv.email AS gv_email',
                DB::raw("TRIM(CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))) AS gv_name"),
            ]);

        if ($lhpId) {
            $query->where('s.center_lhp_id', $lhpId);
        }

        if ($from) {
            try {
                $fromDate = str_contains($from, '/') ? Carbon::createFromFormat('d/m/Y', $from)->format('Y-m-d') : Carbon::parse($from)->format('Y-m-d');
                $query->where('s.ngay_hoc', '>=', $fromDate);
            } catch (Throwable) {
                $query->where('s.ngay_hoc', '>=', $from);
            }
        }

        if ($to) {
            try {
                $toDate = str_contains($to, '/') ? Carbon::createFromFormat('d/m/Y', $to)->format('Y-m-d') : Carbon::parse($to)->format('Y-m-d');
                $query->where('s.ngay_hoc', '<=', $toDate);
            } catch (Throwable) {
                $query->where('s.ngay_hoc', '<=', $to);
            }
        } elseif (!$from) {
            $query->where('s.ngay_hoc', '<=', Carbon::now()->toDateString());
        }

        if ('' !== $classSearch) {
            $query->where(function (Builder $b) use ($classSearch): void {
                $b->where('l.ten_lop', 'LIKE', "%{$classSearch}%")
                    ->orWhere('l.ma_lop', 'LIKE', "%{$classSearch}%");
            });
        }

        if ('' !== $search) {
            $query->where(function (Builder $b) use ($search): void {
                $b->where('l.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('l.ma_lop', 'LIKE', "%{$search}%")
                    ->orWhere('gv.email', 'LIKE', "%{$search}%")
                    ->orWhere('gv.ma_gv', 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))"), 'LIKE', "%{$search}%")
                    ->orWhereExists(function ($sub) use ($search): void {
                        $sub->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan AS sl')
                            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
                            ->whereColumn('sl.center_lhp_id', 'l.id')
                            ->where(function ($svBuilder) use ($search): void {
                                $svBuilder->where('sv.masv', 'LIKE', "%{$search}%")
                                    ->orWhere('sv.email', 'LIKE', "%{$search}%")
                                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))"), 'LIKE', "%{$search}%");
                            });
                    });
            });
        }

        if ($status) {
            $query->where('s.trang_thai', $status);
        }

        if ('oldest' === $sort) {
            $query->orderBy('s.ngay_hoc', 'ASC')
                ->orderBy('s.gio_bat_dau', 'ASC')
                ->orderBy('s.id', 'ASC');
        } else {
            $query->orderBy('s.ngay_hoc', 'DESC')
                ->orderBy('s.gio_bat_dau', 'DESC')
                ->orderBy('s.id', 'DESC');
        }

        if ($paginate) {
            return $query->paginate($perPage)->withQueryString();
        }

        return $query->get();
    }

    /**
     * Get summary statistics for teacher online teaching history.
     *
     * @param int $teacherId
     * @param array $filters
     *
     * @return array
     */
    public function getTeacherOnlineSessionsSummary(int $teacherId, array $filters): array
    {
        $teacherClassIds = $this->assignedClassQuery($teacherId)->pluck('class.id')->all();

        if (empty($teacherClassIds)) {
            return [
                'total' => 0,
                'students' => 0,
                'teachers' => 0,
                'participated' => 0,
            ];
        }

        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $lhpId = isset($filters['lhp_id']) && '' !== (string)$filters['lhp_id'] ? (int)$filters['lhp_id'] : null;
        $classSearch = trim((string)($filters['class_search'] ?? ''));
        $search = trim((string)($filters['search'] ?? ''));
        $status = $filters['trang_thai'] ?? null;

        $baseQuery = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS l', 's.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->whereIn('s.center_lhp_id', $teacherClassIds)
            ->whereNull('s.deleted_at')
            ->whereNull('l.deleted_at')
            ->where(function (Builder $builder): void {
                $builder->whereNotIn('s.trang_thai', ['huy', 'cancelled', 'da_huy'])
                    ->orWhereNotNull('s.actual_start_at');
            });

        if ($lhpId) {
            $baseQuery->where('s.center_lhp_id', $lhpId);
        }

        if ($from) {
            try {
                $fromDate = str_contains($from, '/') ? Carbon::createFromFormat('d/m/Y', $from)->format('Y-m-d') : Carbon::parse($from)->format('Y-m-d');
                $baseQuery->where('s.ngay_hoc', '>=', $fromDate);
            } catch (Throwable) {
                $baseQuery->where('s.ngay_hoc', '>=', $from);
            }
        }

        if ($to) {
            try {
                $toDate = str_contains($to, '/') ? Carbon::createFromFormat('d/m/Y', $to)->format('Y-m-d') : Carbon::parse($to)->format('Y-m-d');
                $baseQuery->where('s.ngay_hoc', '<=', $toDate);
            } catch (Throwable) {
                $baseQuery->where('s.ngay_hoc', '<=', $to);
            }
        } elseif (!$from) {
            $baseQuery->where('s.ngay_hoc', '<=', Carbon::now()->toDateString());
        }

        if ('' !== $classSearch) {
            $baseQuery->where(function (Builder $b) use ($classSearch): void {
                $b->where('l.ten_lop', 'LIKE', "%{$classSearch}%")
                    ->orWhere('l.ma_lop', 'LIKE', "%{$classSearch}%");
            });
        }

        if ('' !== $search) {
            $baseQuery->where(function (Builder $b) use ($search): void {
                $b->where('l.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('l.ma_lop', 'LIKE', "%{$search}%")
                    ->orWhere('gv.email', 'LIKE', "%{$search}%")
                    ->orWhere('gv.ma_gv', 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))"), 'LIKE', "%{$search}%")
                    ->orWhereExists(function ($sub) use ($search): void {
                        $sub->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan AS sl')
                            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
                            ->whereColumn('sl.center_lhp_id', 'l.id')
                            ->where(function ($svBuilder) use ($search): void {
                                $svBuilder->where('sv.masv', 'LIKE', "%{$search}%")
                                    ->orWhere('sv.email', 'LIKE', "%{$search}%")
                                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))"), 'LIKE', "%{$search}%");
                            });
                    });
            });
        }

        if ($status) {
            $baseQuery->where('s.trang_thai', $status);
        }

        $sessionRows = (clone $baseQuery)->get(['s.id', 's.center_lhp_id', 's.ngay_hoc']);
        $totalSessions = $sessionRows->count();
        $classIds = $sessionRows->pluck('center_lhp_id')->unique()->all();
        $sessionIds = $sessionRows->pluck('id')->all();
        $dates = $sessionRows->pluck('ngay_hoc')->filter()->unique()->all();
        $classDates = $sessionRows->map(fn ($s) => $s->center_lhp_id . '_' . $s->ngay_hoc)->unique()->all();

        $studentCount = empty($classIds) ? 0 : DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->distinct('masv')
            ->count('masv');

        $logStudents = empty($sessionIds) ? collect() : DB::table('table_center_online_attendance_log')
            ->whereIn('online_session_id', $sessionIds)
            ->whereNull('deleted_at')
            ->whereNotNull('masv')
            ->where('masv', '!=', '')
            ->distinct()
            ->pluck('masv');

        $manualStudents = empty($classIds) ? collect() : DB::table('table_center_diemdanh')
            ->whereIn('center_lhp_id', $classIds)
            ->where(function ($q) use ($sessionIds, $dates) {
                $q->whereIn('session_id', $sessionIds);

                if (!empty($dates)) {
                    $q->orWhere(function ($sub) use ($dates) {
                        $sub->whereNull('session_id')->whereIn('ngay', $dates);
                    });
                }
            })
            ->whereIn('trang_thai', ['present', 'late', 'co_mat', 'muon', '1'])
            ->get(['center_lhp_id', 'ngay', 'session_id', 'masv'])
            ->filter(function ($d) use ($sessionIds, $classDates) {
                if (!empty($d->session_id) && in_array($d->session_id, $sessionIds)) {
                    return true;
                }

                return in_array($d->center_lhp_id . '_' . $d->ngay, $classDates);
            })
            ->pluck('masv');

        $participatedCount = $logStudents->merge($manualStudents)->filter()->unique()->count();

        return [
            'total' => $totalSessions,
            'students' => $studentCount,
            'teachers' => 1,
            'participated' => $participatedCount,
        ];
    }

    /**
     * Get attendance logs for specified session ids.
     *
     * @param array $sessionIds
     *
     * @return Collection
     */
    public function getAttendanceLogsForSessions(array $sessionIds): Collection
    {
        if (empty($sessionIds) || !$this->hasTable('table_center_online_attendance_log')) {
            return collect();
        }

        return DB::table('table_center_online_attendance_log')
            ->whereIn('online_session_id', $sessionIds)
            ->whereNull('deleted_at')
            ->get();
    }

    /**
     * Get manual attendance and late arrivals for online sessions.
     *
     * @param array $sessionIds
     * @param array $classIds
     * @param array $dates
     *
     * @return array
     */
    public function getManualAttendanceForSessions(array $sessionIds, array $classIds, array $dates): array
    {
        $diemdanh = collect();
        $vaoMuon = collect();

        if (!empty($classIds) && !empty($dates)) {
            if ($this->hasTable('table_center_diemdanh')) {
                $diemDanhQuery = DB::table('table_center_diemdanh')
                    ->whereIn('center_lhp_id', $classIds)
                    ->whereIn('ngay', $dates);

                if ($this->hasColumn('table_center_diemdanh', 'session_id') && !empty($sessionIds)) {
                    $diemDanhQuery->where(function (Builder $query) use ($sessionIds): void {
                        $query->whereIn('session_id', $sessionIds)
                            ->orWhereNull('session_id');
                    });
                }

                $diemdanh = $diemDanhQuery->get();
            }

            if ($this->hasTable('table_center_vao_muon')) {
                $vaoMuonQuery = DB::table('table_center_vao_muon')
                    ->whereIn('center_lhp_id', $classIds)
                    ->whereIn('ngay', $dates);

                if ($this->hasColumn('table_center_vao_muon', 'online_session_id') && !empty($sessionIds)) {
                    $vaoMuonQuery->where(function (Builder $query) use ($sessionIds): void {
                        $query->whereIn('online_session_id', $sessionIds)
                            ->orWhereNull('online_session_id');
                    });
                }

                $vaoMuon = $vaoMuonQuery->get();
            }
        }

        return ['diemdanh' => $diemdanh, 'vao_muon' => $vaoMuon];
    }

    /**
     * Count non-cancelled online sessions by class and date.
     *
     * @param array $classIds
     * @param array $dates
     *
     * @return Collection
     */
    public function getOnlineSessionCountsByClassAndDates(array $classIds, array $dates): Collection
    {
        if (empty($classIds) || empty($dates)) {
            return collect();
        }

        return DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereIn('ngay_hoc', $dates)
            ->whereNull('deleted_at')
            ->whereNotIn('trang_thai', ['huy', 'cancelled', 'da_huy'])
            ->selectRaw('center_lhp_id, ngay_hoc, COUNT(*) AS session_count')
            ->groupBy('center_lhp_id', 'ngay_hoc')
            ->get();
    }

    /**
     * Get classroom recordings for sessions.
     *
     * @param array $sessionIds
     *
     * @return Collection
     */
    public function getRecordingsForSessions(array $sessionIds): Collection
    {
        if (empty($sessionIds) || !$this->hasTable('table_center_classroom_recordings')) {
            return collect();
        }

        return DB::table('table_center_classroom_recordings')
            ->whereIn('session_id', $sessionIds)
            ->where('status', 'completed')
            ->get();
    }

    /**
     * Get active students for specified class ids.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getTeacherStudentsByClassIds(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS sl')
            ->join(
                'table_sinhvien AS sv',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->whereIn('sl.center_lhp_id', $classIds)
            ->where('sl.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select(
                'sl.center_lhp_id',
                'sv.masv',
                'sv.hodem',
                'sv.ten',
                'sv.email'
            )
            ->get();
    }

    /**
     * Load documents explicitly referenced by the assigned programs.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    private function loadCurriculumMaterials(array $programIds): Collection
    {
        $programSubjects = DB::table('table_center_program_hocphan AS ph')
            ->leftJoin('table_center_monhoc AS m', 'm.id', '=', 'ph.id_hocphan')
            ->whereIn('ph.program_id', $programIds)
            ->get([
                'ph.program_id',
                'ph.id_hocphan',
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'),
            ]);

        $curriculumFiles = [];
        $documentIds = [];

        foreach ($programSubjects as $row) {
            foreach (explode(',', (string)$row->giao_trinh_files) as $file) {
                $file = trim($file);

                if ('' !== $file && !isset($curriculumFiles[$file])) {
                    $curriculumFiles[$file] = [
                        'program_id' => (int)$row->program_id,
                        'monhoc_id' => (int)$row->id_hocphan,
                    ];
                }
            }

            $lessons = json_decode((string)$row->sessions_json, true);

            foreach (is_array($lessons) ? $lessons : [] as $lesson) {
                $components = is_array($lesson) ? ($lesson['comps'] ?? $lesson['items'] ?? []) : [];

                foreach (is_array($components) ? $components : [] as $component) {
                    if (!is_array($component)) {
                        continue;
                    }

                    $type = strtolower(trim((string)($component['type'] ?? '')));
                    $sourceId = $component['sourceId'] ?? $component['source_id'] ?? null;

                    if (!in_array($type, ['doc', 'document', 'pdf', 'ppt', 'slide_ppt', 'word', 'excel', 'file'], true)) {
                        continue;
                    }

                    if (is_numeric($sourceId) && (int)$sourceId > 0) {
                        $documentIds[] = (int)$sourceId;
                    } else {
                        $url = trim((string)($component['url'] ?? ''));

                        if ('' !== $url && !isset($curriculumFiles[$url])) {
                            $curriculumFiles[$url] = [
                                'program_id' => (int)$row->program_id,
                                'monhoc_id' => (int)$row->id_hocphan,
                                'name' => trim((string)($component['name'] ?? '')),
                            ];
                        }
                    }
                }
            }
        }

        $documentIds = array_values(array_unique($documentIds));
        $filePaths = array_keys($curriculumFiles);

        if (!$documentIds && !$filePaths) {
            return collect();
        }

        $materials = DB::table('table_center_tailieu')
            ->where(function (Builder $query) use ($documentIds, $filePaths): void {
                if ($documentIds) {
                    $query->whereIn('id', $documentIds);
                }

                if ($filePaths) {
                    $query->orWhereIn('file_path', $filePaths);
                }
            })
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->get(['id', 'ten', 'file_name', 'file_path', 'loai', 'program_id']);

        $existingPaths = $materials->pluck('file_path')->all();

        foreach (array_diff($filePaths, $existingPaths) as $filePath) {
            $owner = $curriculumFiles[$filePath];
            $filename = basename((string)parse_url($filePath, PHP_URL_PATH)) ?: 'giao-trinh';
            $displayName = $owner['name'] ?? $filename;
            $newId = DB::table('table_center_tailieu')->insertGetId([
                'ten' => $displayName,
                'file_name' => $filename,
                'file_path' => $filePath,
                'program_id' => $owner['program_id'],
                'monhoc_id' => $owner['monhoc_id'],
                'is_public' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $materials->push((object)[
                'id' => $newId,
                'ten' => $displayName,
                'file_name' => $filename,
                'file_path' => $filePath,
                'loai' => 'other',
                'program_id' => $owner['program_id'],
            ]);
        }

        return $materials
            ->sort(static fn (object $first, object $second): int => strnatcasecmp(
                (string)($first->file_name ?: $first->ten),
                (string)($second->file_name ?: $second->ten)
            ))
            ->values();
    }

    /**
     * Resolve all programs assigned to an online class.
     *
     * @param object $session
     *
     * @return array
     */
    private function resolveSessionProgramIds(object $session): array
    {
        $classId = (int)($session->class_id ?? $session->center_lhp_id ?? 0);

        if ($classId > 0 && isset($this->classProgramIdsCache[$classId])) {
            return $this->classProgramIdsCache[$classId];
        }

        if ($classId > 0 && !property_exists($session, 'programs_json')) {
            $class = DB::table('table_center_lophocphan AS class')
                ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
                ->where('class.id', $classId)
                ->first([
                    'class.program_id',
                    'class.programs_json',
                    'class.khoa_hoc_id',
                    'course.program_id AS course_program_id',
                ]);

            if ($class) {
                $session->programs_json = $class->programs_json;
                $session->khoa_hoc_id = $session->khoa_hoc_id ?? $class->khoa_hoc_id;
                $session->course_program_id = $session->course_program_id ?? $class->course_program_id;
                $session->program_id = $session->program_id ?? $class->program_id;
            }
        }

        $programIds = [];
        $classPrograms = json_decode((string)($session->programs_json ?? ''), true);

        foreach (is_array($classPrograms) ? $classPrograms : [] as $program) {
            $id = is_array($program) ? ($program['id'] ?? null) : $program;

            if (is_numeric($id) && (int)$id > 0) {
                $programIds[] = (int)$id;
            }
        }

        $courseId = (int)($session->khoa_hoc_id ?? 0);

        if (!$programIds && $courseId > 0) {
            $programIds = DB::table('table_center_khoa_hoc_program')
                ->where('khoa_hoc_id', $courseId)
                ->orderBy('thu_tu')
                ->pluck('program_id')
                ->map(fn ($id): int => (int)$id)
                ->all();
        }

        if (!$programIds) {
            $coursePrograms = json_decode((string)($session->course_program_id ?? ''), true);
            $coursePrograms = is_array($coursePrograms) ? $coursePrograms : [$session->course_program_id ?? null];

            foreach ($coursePrograms as $program) {
                $id = is_array($program) ? ($program['id'] ?? null) : $program;

                if (is_numeric($id) && (int)$id > 0) {
                    $programIds[] = (int)$id;
                }
            }
        }

        if (!$programIds && is_numeric($session->program_id ?? null) && (int)$session->program_id > 0) {
            $programIds[] = (int)$session->program_id;
        }

        $programIds = array_values(array_unique(array_filter($programIds)));

        if ($classId > 0) {
            $this->classProgramIdsCache[$classId] = $programIds;
        }

        return $programIds;
    }

    /**
     * Build the assigned class query.
     *
     * @param int $teacherId
     *
     * @return Builder
     */
    private function assignedClassQuery(int $teacherId): Builder
    {
        $query = DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_program AS program', 'program.id', '=', 'class.program_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_monhoc AS subject', 'subject.id', '=', 'class.id_hocphan')
            ->leftJoin('table_giangvien AS primary_teacher', 'primary_teacher.id', '=', 'class.id_gv')
            ->leftJoin('table_giangvien AS secondary_teacher', 'secondary_teacher.id', '=', 'class.id_gv2')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.trang_thai',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.id_gv',
                'class.id_gv2',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                'class.loai_hinh_hoc',
                'class.cau_hinh_truc_tuyen',
                'program.ten AS program_name',
                'program.so_buoi_hoc AS program_session_count',
                'course.ten AS course_name',
                'course.so_bai_hoc AS course_session_count',
                'subject.ten_monhoc AS subject_name',
                'subject.so_buoi AS subject_session_count',
                DB::raw("TRIM(CONCAT(COALESCE(primary_teacher.hodem, ''), ' ', COALESCE(primary_teacher.ten, ''))) AS primary_teacher_name"),
                DB::raw("TRIM(CONCAT(COALESCE(secondary_teacher.hodem, ''), ' ', COALESCE(secondary_teacher.ten, ''))) AS secondary_teacher_name")
            );

        $this->applyTeacherAssignment($query, $teacherId);

        return $query;
    }

    /**
     * Apply class filters.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        $search = trim((string)($filters['search'] ?? ''));
        $status = $filters['status'] ?? GvCenterConstants::FILTER_STATUS_ALL;
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        if ('' !== $search) {
            $query->where(function (Builder $nestedQuery) use ($search): void {
                $nestedQuery->where('class.ten_lop', 'like', "%{$search}%")
                    ->orWhere('class.ma_lop', 'like', "%{$search}%")
                    ->orWhere('program.ten', 'like', "%{$search}%")
                    ->orWhere('course.ten', 'like', "%{$search}%")
                    ->orWhere('subject.ten_monhoc', 'like', "%{$search}%");
            });
        }

        if (GvCenterConstants::FILTER_STATUS_ALL !== $status) {
            $query->where('class.trang_thai', $status);
        }

        if ($dateFrom) {
            $query->where(function (Builder $dateQuery) use ($dateFrom): void {
                $dateQuery->whereNull('class.ngay_ket_thuc')
                    ->orWhereDate('class.ngay_ket_thuc', '>=', $dateFrom);
            });
        }

        if ($dateTo) {
            $query->where(function (Builder $dateQuery) use ($dateTo): void {
                $dateQuery->whereNull('class.ngay_bat_dau')
                    ->orWhereDate('class.ngay_bat_dau', '<=', $dateTo);
            });
        }
    }

    /**
     * Apply teacher assignment constraints.
     *
     * @param Builder $query
     * @param int $teacherId
     *
     * @return void
     */
    private function applyTeacherAssignment(Builder $query, int $teacherId): void
    {
        $query->where(function (Builder $assignmentQuery) use ($teacherId): void {
            $assignmentQuery->where('class.id_gv', $teacherId)
                ->orWhere('class.id_gv2', $teacherId)
                ->orWhereJsonContains('class.gv_chinh_json', $teacherId)
                ->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                ->orWhereJsonContains('class.gv_phu_json', $teacherId)
                ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId);
        });
    }

    /**
     * Apply the current and upcoming session constraint.
     *
     * @param Builder $query
     * @param string $dateColumn
     * @param Carbon $now
     *
     * @return void
     */
    private function applyUpcomingSessionFilter(Builder $query, string $dateColumn, Carbon $now): void
    {
        $query->where(function (Builder $sessionQuery) use ($dateColumn, $now): void {
            $sessionQuery->where($dateColumn, '>', $now->toDateString())
                ->orWhere(function (Builder $todayQuery) use ($dateColumn, $now): void {
                    $todayQuery->whereDate($dateColumn, $now->toDateString())
                        ->where(function (Builder $timeQuery) use ($now): void {
                            $timeQuery->where('session.gio_ket_thuc', '>=', $now->format('H:i:s'))
                                ->orWhereIn('session.trang_thai', ['dang_hoc', 'in_progress', 'live']);
                        });
                });
        });
    }

    /**
     * Apply an optional session date range.
     *
     * @param Builder $query
     * @param string $dateColumn
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return void
     */
    private function applySessionDateRange(
        Builder $query,
        string $dateColumn,
        ?string $dateFrom,
        ?string $dateTo
    ): void {
        if ($dateFrom) {
            $query->whereDate($dateColumn, '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate($dateColumn, '<=', $dateTo);
        }
    }

    /**
     * Exclude sessions on configured holidays.
     *
     * @param Builder $query
     * @param string $dateColumn
     *
     * @return Builder
     */
    private function excludeHolidays(Builder $query, string $dateColumn): Builder
    {
        return $query->whereNotExists(function (Builder $holidayQuery) use ($dateColumn): void {
            $holidayQuery->select(DB::raw(1))
                ->from('table_center_holiday AS holiday')
                ->whereColumn('holiday.ngay_bat_dau', '<=', $dateColumn)
                ->whereColumn('holiday.ngay_ket_thuc', '>=', $dateColumn)
                ->where(function (Builder $scopeQuery): void {
                    $scopeQuery->whereNull('holiday.center_lhp_id')
                        ->orWhereColumn('holiday.center_lhp_id', 'session.center_lhp_id');
                });
        });
    }

    /**
     * Resolve target online session data for each online class of the teacher.
     *
     * @param int $teacherId
     * @param array $filters
     *
     * @return array
     */
    private function resolveTargetOnlineSessionData(int $teacherId, array $filters): array
    {
        $onlineClassQuery = DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_classroom_config AS config', 'config.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_program AS program', 'program.id', '=', 'class.program_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_monhoc AS subject', 'subject.id', '=', 'class.id_hocphan')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->whereNotIn('class.trang_thai', [
                CenterClassLifecycleConstants::STATUS_LOCKED,
                CenterClassLifecycleConstants::STATUS_CANCELLED,
                'completed',
                'da_ket_thuc',
            ])
            ->where(function (Builder $query): void {
                $query->where('class.loai_hinh_hoc', 'like', '%' . CenterLearningModeConstants::ONLINE_MODE . '%')
                    ->orWhereNotNull('config.id')
                    ->orWhereExists(function (Builder $subQuery): void {
                        $subQuery->select(DB::raw(1))
                            ->from('table_center_online_session AS s')
                            ->whereColumn('s.center_lhp_id', 'class.id')
                            ->whereNull('s.deleted_at');
                    });
            });

        $this->applyTeacherAssignment($onlineClassQuery, $teacherId);

        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $onlineClassQuery->where(function (Builder $nestedQuery) use ($search): void {
                $nestedQuery->where('class.ten_lop', 'like', "%{$search}%")
                    ->orWhere('class.ma_lop', 'like', "%{$search}%")
                    ->orWhere('program.ten', 'like', "%{$search}%")
                    ->orWhere('course.ten', 'like', "%{$search}%")
                    ->orWhere('subject.ten_monhoc', 'like', "%{$search}%");
            });
        }

        $student = trim((string)($filters['student'] ?? ''));

        if ('' !== $student) {
            $onlineClassQuery->whereExists(function (Builder $sub) use ($student): void {
                $sub->select(DB::raw(1))
                    ->from('table_center_sv_lophocphan AS sl')
                    ->join('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
                    ->whereColumn('sl.center_lhp_id', 'class.id')
                    ->where(function (Builder $sq) use ($student): void {
                        $sq->where('sv.masv', 'like', "%{$student}%")
                            ->orWhere('sv.ten', 'like', "%{$student}%")
                            ->orWhere('sv.hodem', 'like', "%{$student}%")
                            ->orWhereRaw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) LIKE ?", ["%{$student}%"]);
                    });
            });
        }

        $classIds = $onlineClassQuery->pluck('class.id')->map(static fn ($id): int => (int)$id)->all();

        if (empty($classIds)) {
            return ['target_ids' => [], 'session_counts' => []];
        }

        $sessionQuery = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNull('deleted_at');

        $date = trim((string)($filters['date'] ?? ''));
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;

        if ('' !== $date && 'all' !== $date) {
            $sessionQuery->whereDate('ngay_hoc', '=', $date);
        } else {
            if ($dateFrom) {
                $sessionQuery->whereDate('ngay_hoc', '>=', $dateFrom);
            }

            if ($dateTo) {
                $sessionQuery->whereDate('ngay_hoc', '<=', $dateTo);
            }
        }

        $status = $filters['status'] ?? 'all';
        $today = Carbon::today()->format('Y-m-d');
        $nowTime = Carbon::now()->format('H:i:s');

        if ('today' === $status) {
            $sessionQuery->whereDate('ngay_hoc', $today)
                ->whereNotIn('trang_thai', ['huy', 'cancelled', 'da_huy']);
        } elseif ('live' === $status) {
            $sessionQuery->whereDate('ngay_hoc', $today)
                ->where(function (Builder $q) use ($nowTime): void {
                    $q->where(function (Builder $sub) use ($nowTime): void {
                        $sub->where('gio_bat_dau', '<=', $nowTime)
                            ->where('gio_ket_thuc', '>=', $nowTime);
                    })->orWhere(function (Builder $sub) use ($nowTime): void {
                        $sub->whereIn('trang_thai', ['dang_hoc', 'in_progress', 'live'])
                            ->where('gio_ket_thuc', '>=', $nowTime);
                    });
                });
        } elseif ('upcoming' === $status) {
            $sessionQuery->whereNotIn('trang_thai', ['huy', 'cancelled', 'da_huy', 'da_hoc', 'completed', 'ended'])
                ->where(function (Builder $q) use ($today, $nowTime): void {
                    $q->whereDate('ngay_hoc', '>', $today)
                        ->orWhere(function (Builder $sub) use ($today, $nowTime): void {
                            $sub->whereDate('ngay_hoc', $today)
                                ->where('gio_bat_dau', '>', $nowTime);
                        });
                });
        } elseif ('ended' === $status) {
            $sessionQuery->where(function (Builder $q) use ($today, $nowTime): void {
                $q->whereIn('trang_thai', ['da_hoc', 'completed', 'ended'])
                    ->orWhereDate('ngay_hoc', '<', $today)
                    ->orWhere(function (Builder $sub) use ($today, $nowTime): void {
                        $sub->whereDate('ngay_hoc', $today)
                            ->where('gio_ket_thuc', '<', $nowTime);
                    });
            });
        } elseif ('cancelled' === $status) {
            $sessionQuery->whereIn('trang_thai', ['huy', 'cancelled', 'da_huy']);
        } else {
            $sessionQuery->where(function (Builder $query): void {
                $query->whereNotIn('trang_thai', ['huy', 'cancelled', 'da_huy'])
                    ->orWhereExists(function (Builder $leaveQuery): void {
                        $leaveQuery->select(DB::raw(1))
                            ->from('table_center_gv_baonghi AS teacher_leave')
                            ->whereColumn('teacher_leave.session_id', 'table_center_online_session.id')
                            ->where('teacher_leave.session_type', CenterClassSessionConstants::MODE_ONLINE)
                            ->where('teacher_leave.huy', false)
                            ->whereIn('teacher_leave.trang_thai', CenterTeacherLeaveConstants::APPROVED_STATUSES);
                    })
                    ->orWhereExists(function (Builder $leaveQuery): void {
                        $leaveQuery->select(DB::raw(1))
                            ->from('table_center_don_nghi AS student_leave')
                            ->whereColumn('student_leave.online_session_id', 'table_center_online_session.id')
                            ->whereIn('student_leave.trang_thai', CenterDonNghiConstants::APPROVED_STATUSES);
                    });
            });
        }

        $sessions = $sessionQuery
            ->orderBy('ngay_hoc', 'asc')
            ->orderBy('gio_bat_dau', 'asc')
            ->get();

        $sessionsByClass = $sessions->groupBy('center_lhp_id');

        $futureSessions = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNull('deleted_at')
            ->whereNotIn('trang_thai', ['huy', 'cancelled', 'da_huy'])
            ->whereDate('ngay_hoc', '>=', $today)
            ->orderBy('ngay_hoc', 'asc')
            ->orderBy('gio_bat_dau', 'asc')
            ->get()
            ->groupBy('center_lhp_id');

        $targetIds = [];
        $sessionCounts = [];
        $nextSessions = [];

        $hasDateFilter = (!empty($filters['date']) && 'all' !== $filters['date']) || !empty($filters['date_from']) || !empty($filters['date_to']);

        foreach ($classIds as $classId) {
            $classSessions = $sessionsByClass->get($classId);

            if (!$classSessions || $classSessions->isEmpty()) {
                continue;
            }

            $sessionCounts[$classId] = $hasDateFilter ? $classSessions->count() : 1;
            $targetSession = $this->pickTargetSessionForClass($classSessions);

            if ($targetSession) {
                $targetIds[] = (int)$targetSession->id;

                $classFuture = $futureSessions->get($classId, collect());
                $nextSession = $classFuture->first(function ($s) use ($targetSession): bool {
                    if ((int)$s->id === (int)$targetSession->id) {
                        return false;
                    }

                    if ($s->ngay_hoc > $targetSession->ngay_hoc) {
                        return true;
                    }

                    if ($s->ngay_hoc === $targetSession->ngay_hoc) {
                        return $s->gio_bat_dau > $targetSession->gio_bat_dau;
                    }

                    return false;
                });

                $nextSessions[$classId] = $nextSession;
            }
        }

        return [
            'target_ids' => $targetIds,
            'session_counts' => $sessionCounts,
            'next_sessions' => $nextSessions,
        ];
    }

    /**
     * Pick the target session for a class from a list of sessions.
     *
     * @param Collection $sessions
     *
     * @return object|null
     */
    private function pickTargetSessionForClass(Collection $sessions): ?object
    {
        if ($sessions->isEmpty()) {
            return null;
        }

        $today = Carbon::today()->format('Y-m-d');
        $now = Carbon::now();

        $todaySessions = $sessions->filter(static fn ($s): bool => $s->ngay_hoc === $today);

        if ($todaySessions->isNotEmpty()) {
            $activeOrUpcomingToday = $todaySessions->filter(function ($s) use ($now): bool {
                $endTime = $s->gio_ket_thuc ? substr($s->gio_ket_thuc, 0, 8) : '23:59:59';
                $endDt = Carbon::parse($s->ngay_hoc . ' ' . $endTime);
                $isLive = in_array($s->trang_thai, ['dang_hoc', 'in_progress', 'live'], true);

                return $isLive || $now->lte($endDt);
            });

            return $activeOrUpcomingToday->isNotEmpty()
                ? $activeOrUpcomingToday->first()
                : $todaySessions->last();
        }

        $upcomingSessions = $sessions->filter(static fn ($s): bool => $s->ngay_hoc > $today);

        if ($upcomingSessions->isNotEmpty()) {
            return $upcomingSessions->first();
        }

        $pastSessions = $sessions->filter(static fn ($s): bool => $s->ngay_hoc < $today);

        if ($pastSessions->isNotEmpty()) {
            return $pastSessions->last();
        }

        return $sessions->first();
    }

    /**
     * Resolve the delegated teacher question bank repository.
     *
     * @return GvCenterQuestionBankRepository
     */
    private function questionBankRepo(): GvCenterQuestionBankRepository
    {
        return $this->questionBankRepository ?? new GvCenterQuestionBankRepository();
    }

    private static array $schemaTableCache = [];
    private static array $schemaColumnCache = [];

    /**
     * Check if a database table exists (cached).
     *
     * @param string $table
     *
     * @return bool
     */
    private function hasTable(string $table): bool
    {
        return self::$schemaTableCache[$table] ??= Schema::hasTable($table);
    }

    /**
     * Check if a database column exists (cached).
     *
     * @param string $table
     * @param string $column
     *
     * @return bool
     */
    private function hasColumn(string $table, string $column): bool
    {
        $key = "{$table}.{$column}";

        return self::$schemaColumnCache[$key] ??= Schema::hasColumn($table, $column);
    }
}
