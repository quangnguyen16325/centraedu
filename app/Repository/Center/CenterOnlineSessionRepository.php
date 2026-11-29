<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\MeetingPlatformConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use stdClass;

class CenterOnlineSessionRepository
{
    /**
     * Find an online session for manual Zoom link generation.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findSessionForZoomLink(int $id): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->where('session.id', $id)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->first(['session.id']);
    }

    /**
     * Set the meeting platform for manual Zoom link generation.
     *
     * @param int $id
     *
     * @return void
     */
    public function markSessionAsZoom(int $id): void
    {
        DB::table('table_center_online_session')
            ->where('id', $id)
            ->update([
                'meeting_platform' => MeetingPlatformConstants::ZOOM,
                'updated_at' => now(),
            ]);
    }

    /**
     * Get unfiltered statistics for the online schedule page.
     *
     * @return array
     */
    public function getOnlineScheduleStatistics(): array
    {
        $classQuery = DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->whereExists(function (Builder $query): void {
                $query->select(DB::raw(1))
                    ->from('table_center_online_session AS session')
                    ->whereColumn('session.center_lhp_id', 'class.id')
                    ->whereNull('session.deleted_at');
            });
        $sessionQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at');
        $studentQuery = DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'enrollment.center_lhp_id', '=', 'class.id')
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->whereExists(function (Builder $query): void {
                $query->select(DB::raw(1))
                    ->from('table_center_online_session AS session')
                    ->whereColumn('session.center_lhp_id', 'enrollment.center_lhp_id')
                    ->whereNull('session.deleted_at');
            });

        $liveSessionQuery = clone $sessionQuery;
        $this->applyOnlineSessionStatusFilter(
            $liveSessionQuery,
            CenterClassSessionConstants::LIST_FILTER_LIVE
        );

        return [
            'class_count' => (clone $classQuery)->count(),
            'session_count' => (clone $sessionQuery)->count(),
            'live_count' => $liveSessionQuery->count(),
            'student_count' => $studentQuery->distinct()->count('enrollment.masv'),
        ];
    }

    /**
     * Get paginated classes that have online sessions.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getOnlineClassPage(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->whereExists(function (Builder $sessionQuery) use ($filters): void {
                $sessionQuery->select(DB::raw(1))
                    ->from('table_center_online_session AS session')
                    ->whereColumn('session.center_lhp_id', 'class.id')
                    ->whereNull('session.deleted_at')
                    ->when($filters['from'] ?? null, function (Builder $query, string $from): void {
                        $query->where('session.ngay_hoc', '>=', $from);
                    })
                    ->when($filters['to'] ?? null, function (Builder $query, string $to): void {
                        $query->where('session.ngay_hoc', '<=', $to);
                    });

                $this->applyOnlineSessionStatusFilter(
                    $sessionQuery,
                    $filters['status'] ?? CenterClassSessionConstants::LIST_FILTER_ALL
                );

                $this->excludeHolidays(
                    $sessionQuery,
                    'session.ngay_hoc',
                    'session.center_lhp_id'
                );
            });

        if (!empty($filters['q'])) {
            $keyword = '%' . $filters['q'] . '%';
            $query->where(function (Builder $classQuery) use ($keyword): void {
                $classQuery->where('class.ten_lop', 'like', $keyword)
                    ->orWhere('class.ma_lop', 'like', $keyword)
                    ->orWhereExists(function (Builder $teacherQuery) use ($keyword): void {
                        $teacherQuery->select(DB::raw(1))
                            ->from('table_giangvien AS teacher')
                            ->where(function (Builder $nameQuery) use ($keyword): void {
                                $nameQuery->where('teacher.hodem', 'like', $keyword)
                                    ->orWhere('teacher.ten', 'like', $keyword)
                                    ->orWhere('teacher.email', 'like', $keyword);
                            })
                            ->where(function (Builder $assignmentQuery): void {
                                $assignmentQuery->whereColumn('teacher.id', 'class.id_gv')
                                    ->orWhereColumn('teacher.id', 'class.id_gv2');
                            });
                    });
            });
        }

        if (!empty($filters['class_id'])) {
            $query->where('class.id', $filters['class_id']);
        }

        $sort = $filters['sort'] ?? CenterClassSessionConstants::LIST_SORT_NEWEST;
        $query->select([
            'class.id',
            'class.ten_lop',
            'class.ma_lop',
            'class.ngay_bat_dau',
            'class.ngay_ket_thuc',
            'class.trang_thai',
            'class.id_gv',
            'class.id_gv2',
            'class.gv_chinh_json',
            'class.gv_phu_json',
            'class.cau_hinh_truc_tuyen',
            'class.phong',
            'class.so_luong_toi_da',
        ]);

        if (CenterClassSessionConstants::LIST_SORT_NEXT === $sort) {
            $nextSessionQuery = DB::table('table_center_online_session AS next_session')
                ->whereColumn('next_session.center_lhp_id', 'class.id')
                ->whereNull('next_session.deleted_at')
                ->when($filters['from'] ?? null, function (Builder $query, string $from): void {
                    $query->where('next_session.ngay_hoc', '>=', $from);
                })
                ->when($filters['to'] ?? null, function (Builder $query, string $to): void {
                    $query->where('next_session.ngay_hoc', '<=', $to);
                });

            $this->applyOnlineSessionStatusFilter(
                $nextSessionQuery,
                $filters['status'] ?? CenterClassSessionConstants::LIST_FILTER_ALL,
                'next_session'
            );
            $this->excludeHolidays(
                $nextSessionQuery,
                'next_session.ngay_hoc',
                'next_session.center_lhp_id'
            );

            $query->selectSub(
                $nextSessionQuery->selectRaw(
                    "MIN(CONCAT(next_session.ngay_hoc, ' ', COALESCE(next_session.gio_bat_dau, '00:00:00')))"
                ),
                'next_session_at'
            )
                ->orderByRaw('next_session_at IS NULL')
                ->orderBy('next_session_at')
                ->orderBy('class.id');
        } elseif (CenterClassSessionConstants::LIST_SORT_OLDEST === $sort) {
            $query->orderBy('class.ngay_bat_dau')->orderBy('class.id');
        } else {
            $query->orderByDesc('class.ngay_bat_dau')->orderByDesc('class.id');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get online sessions for a set of classes.
     *
     * @param array $classIds
     * @param string|null $from
     * @param string|null $to
     * @param string $status
     *
     * @return Collection
     */
    public function getOnlineClassSessions(
        array $classIds,
        ?string $from = null,
        ?string $to = null,
        string $status = CenterClassSessionConstants::LIST_FILTER_ALL
    ): Collection {
        if (empty($classIds)) {
            return collect();
        }

        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->when($from, function (Builder $builder, string $date): void {
                $builder->where('session.ngay_hoc', '>=', $date);
            })
            ->when($to, function (Builder $builder, string $date): void {
                $builder->where('session.ngay_hoc', '<=', $date);
            });

        $this->applyOnlineSessionStatusFilter($query, $status);

        return $this->excludeHolidays(
            $query,
            'session.ngay_hoc',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc AS ngay',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_url',
                'session.meeting_url AS link_meeting',
                'session.meeting_platform',
                'session.zoom_meeting_id',
                'session.noi_dung_giang',
                'session.schedule_source',
                'session.ghi_chu',
                'class.ten_lop',
                'class.ma_lop',
                'class.cau_hinh_truc_tuyen',
                'class.phong AS phong_hoc',
                'config.room_type',
            ])
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->orderBy('session.id')
            ->get()
            ->each(function (object $session): void {
                $session->is_bu = CenterClassScheduleConstants::SOURCE_MANUAL === ($session->schedule_source ?? null)
                    || str_contains((string)($session->ghi_chu ?? ''), '[is_bu]');
            });
    }

    /**
     * Find an online class with the fields required by its list view.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findOnlineClass(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan AS class')
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->whereExists(function (Builder $query): void {
                $query->select(DB::raw(1))
                    ->from('table_center_online_session AS session')
                    ->whereColumn('session.center_lhp_id', 'class.id')
                    ->whereNull('session.deleted_at');

                $this->excludeHolidays(
                    $query,
                    'session.ngay_hoc',
                    'session.center_lhp_id'
                );
            })
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
                'class.id_gv',
                'class.id_gv2',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                'class.cau_hinh_truc_tuyen',
                'class.phong',
                'class.so_luong_toi_da',
            ])
            ->first();
    }

    /**
     * Get compact student summaries grouped by class.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function getOnlineClassStudentSummaries(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $rows = DB::table('table_center_sv_lophocphan AS enrollment')
            ->leftJoin('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->whereIn('enrollment.center_lhp_id', $classIds)
            ->where('enrollment.trang_thai', 0)
            ->select([
                'enrollment.center_lhp_id',
                'enrollment.masv',
                'student.hodem',
                'student.ten',
                'student.email',
            ])
            ->orderBy('student.hodem')
            ->orderBy('student.ten')
            ->get();

        $summaries = [];

        foreach ($rows as $row) {
            $classId = (int)$row->center_lhp_id;
            $summaries[$classId] ??= ['count' => 0, 'students' => []];
            $summaries[$classId]['count']++;

            if (count($summaries[$classId]['students']) >= 8) {
                continue;
            }

            $summaries[$classId]['students'][] = [
                'masv' => (string)$row->masv,
                'name' => trim((string)$row->hodem . ' ' . (string)$row->ten),
                'email' => $row->email,
            ];
        }

        return $summaries;
    }

    /**
     * Get all active students for one online class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getOnlineClassStudents(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->leftJoin('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->select([
                'enrollment.masv',
                'student.hodem',
                'student.ten',
                'student.email',
            ])
            ->orderBy('student.hodem')
            ->orderBy('student.ten')
            ->orderBy('enrollment.masv')
            ->get();
    }

    /**
     * Get teacher profiles by identifier.
     *
     * @param array $teacherIds
     *
     * @return Collection
     */
    public function getOnlineClassTeacherProfiles(array $teacherIds): Collection
    {
        if (empty($teacherIds)) {
            return collect();
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $teacherIds)
            ->select(['id', 'ma_gv', 'chucdanh', 'hodem', 'ten', 'email'])
            ->get()
            ->keyBy('id');
    }

    /**
     * Get classes that have at least one online session.
     *
     * @return Collection
     */
    public function getOnlineClassOptions(): Collection
    {
        return DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->whereExists(function (Builder $query): void {
                $query->select(DB::raw(1))
                    ->from('table_center_online_session AS session')
                    ->whereColumn('session.center_lhp_id', 'class.id')
                    ->whereNull('session.deleted_at');

                $this->excludeHolidays(
                    $query,
                    'session.ngay_hoc',
                    'session.center_lhp_id'
                );
            })
            ->select(['class.id', 'class.ten_lop', 'class.ma_lop'])
            ->orderBy('class.ten_lop')
            ->get();
    }

    /**
     * Get class sessions for a meeting view.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassSessionsForView(int $classId): Collection
    {
        $onlineQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->where('session.center_lhp_id', $classId)
            ->whereNull('session.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->where('session.center_lhp_id', $classId);

        $onlineSessions = $this->excludeHolidays($onlineQuery)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung_giang',
                'session.ghi_chu',
                'session.trang_thai',
                'session.meeting_url',
                'session.meeting_url AS link_meeting',
                'session.meeting_platform',
                'session.zoom_meeting_id',
                'session.recording_url',
                'session.ngay_hoc AS ngay',
                'class.cau_hinh_truc_tuyen',
                'config.room_type',
                DB::raw('NULL AS phong_hoc'),
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
            ])
            ->get();
        $offlineSessions = $this->excludeHolidays(
            $offlineQuery,
            'session.ngay',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung AS noi_dung_giang',
                DB::raw('NULL AS ghi_chu'),
                'session.trang_thai',
                DB::raw('NULL AS meeting_url'),
                DB::raw('NULL AS link_meeting'),
                DB::raw('NULL AS meeting_platform'),
                DB::raw('NULL AS zoom_meeting_id'),
                DB::raw('NULL AS recording_url'),
                'session.ngay',
                'class.cau_hinh_truc_tuyen',
                DB::raw('NULL AS room_type'),
                'session.phong_hoc',
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
            ])
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'desc'],
                ['gio_bat_dau', 'desc'],
            ])
            ->values();
    }

    /**
     * Get next sessions for timetable classes.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getNextTimetableSessions(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $nextOnlineSessionsQuery = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at');
        $nextOfflineSessionsQuery = DB::table('table_center_lich_day AS session')
            ->whereIn('session.center_lhp_id', $classIds);

        $this->applyUpcomingCalendarSessionFilter(
            $nextOnlineSessionsQuery,
            'session.ngay_hoc',
            'session.gio_ket_thuc'
        );
        $this->applyUpcomingCalendarSessionFilter(
            $nextOfflineSessionsQuery,
            'session.ngay',
            'session.gio_ket_thuc'
        );

        $nextOnlineSessions = $this->excludeHolidays($nextOnlineSessionsQuery)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_url',
                'session.meeting_platform',
                DB::raw('NULL AS phong'),
                'config.room_type',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
            ])
            ->get();
        $nextOfflineSessions = $this->excludeHolidays(
            $nextOfflineSessionsQuery,
            'session.ngay',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                DB::raw('NULL AS meeting_url'),
                DB::raw('NULL AS meeting_platform'),
                'session.phong_hoc AS phong',
                DB::raw('NULL AS room_type'),
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
            ])
            ->get();

        return $nextOnlineSessions
            ->merge($nextOfflineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->unique('center_lhp_id')
            ->keyBy('center_lhp_id');
    }

    /**
     * Get timetable classes assigned to a teacher.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getTeacherTimetableClasses(int $teacherId): Collection
    {
        $query = DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_khoa_hoc AS course', 'class.khoa_hoc_id', '=', 'course.id')
            ->leftJoin('table_center_program AS program', function (JoinClause $join): void {
                $join->on('program.id', '=', DB::raw('COALESCE(class.program_id, course.program_id)'));
            })
            ->leftJoin('table_center_monhoc AS subject', 'class.id_hocphan', '=', 'subject.id')
            ->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassLifecycleConstants::OPEN_STATUSES);

        $this->applyParticipantVisibility($query);

        $this->applyTeacherAssignment($query, $teacherId);

        return $query
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.loai_hinh_hoc',
                'class.cau_hinh_truc_tuyen',
                'class.lich_hoc',
                'class.phong',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.trang_thai',
                'course.ten AS course_name',
                'program.so_buoi_hoc AS planned_session_count',
                'program.so_buoi_hoc AS program_session_count',
                'course.so_bai_hoc AS course_session_count',
                'subject.so_buoi AS subject_session_count',
            ])
            ->orderBy('class.ten_lop')
            ->get();
    }

    /**
     * Get completed session counts for a set of classes.
     *
     * @param array<int, int> $classIds
     *
     * @return array<int, int>
     */
    public function getClassCompletedSessionCounts(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $attendanceQuery = DB::table('table_center_diemdanh')
            ->whereIn('center_lhp_id', $classIds)
            ->select(['center_lhp_id', 'ngay']);

        $hasSessionId = Schema::hasColumn('table_center_diemdanh', 'session_id');

        if ($hasSessionId) {
            $attendanceQuery->addSelect('session_id');
        }

        $attendanceRecords = $attendanceQuery->distinct()->get();

        $sessionKeysByClass = [];

        foreach ($attendanceRecords as $attendance) {
            $classId = (int)$attendance->center_lhp_id;
            $sessionId = $hasSessionId ? (int)($attendance->session_id ?? 0) : 0;
            $sessionKey = $sessionId > 0
                ? 'session:' . $sessionId
                : 'date:' . (string)$attendance->ngay;

            $sessionKeysByClass[$classId][$sessionKey] = true;
        }

        $result = [];

        foreach ($classIds as $classId) {
            $result[$classId] = count($sessionKeysByClass[$classId] ?? []);
        }

        return $result;
    }

    /**
     * Get the session count configured on the class program.
     *
     * @param int $classId
     *
     * @return int
     */
    public function getClassProgramSessionCount(int $classId): int
    {
        return (int)DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_program AS program', 'program.id', '=', DB::raw('COALESCE(class.program_id, course.program_id)'))
            ->where('class.id', $classId)
            ->value('program.so_buoi_hoc');
    }

    /**
     * Get total scheduled session counts in database for a set of classes.
     *
     * @param array $classIds
     * @param bool $excludeCancelled
     *
     * @return array
     */
    public function getClassTotalSessionCounts(array $classIds, bool $excludeCancelled = false): array
    {
        if (empty($classIds)) {
            return [];
        }

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->when($excludeCancelled, function (Builder $query): void {
                $query->where(function (Builder $status): void {
                    $status->whereNull('session.trang_thai')->orWhereNotIn('session.trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
                });
            });

        $onlineCounts = $this->excludeHolidays($onlineQuery, 'session.ngay_hoc', 'session.center_lhp_id')
            ->groupBy('session.center_lhp_id')
            ->select('session.center_lhp_id', DB::raw('COUNT(*) as total'))
            ->pluck('total', 'center_lhp_id')
            ->all();

        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->whereIn('session.center_lhp_id', $classIds)
            ->when($excludeCancelled, function (Builder $query): void {
                $query->where(function (Builder $status): void {
                    $status->whereNull('session.trang_thai')->orWhereNotIn('session.trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
                });
            });

        $offlineCounts = $this->excludeHolidays($offlineQuery, 'session.ngay', 'session.center_lhp_id')
            ->groupBy('session.center_lhp_id')
            ->select('session.center_lhp_id', DB::raw('COUNT(*) as total'))
            ->pluck('total', 'center_lhp_id')
            ->all();

        $result = [];

        foreach ($classIds as $classId) {
            $result[$classId] = (int)($onlineCounts[$classId] ?? 0) + (int)($offlineCounts[$classId] ?? 0);
        }

        return $result;
    }

    /**
     * Get class sessions within a date range.
     *
     * @param array<int, int> $classIds
     * @param string $from
     * @param string $to
     *
     * @return Collection
     */
    public function getScheduleSessions(array $classIds, string $from, string $to): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_monhoc AS subject', 'class.id_hocphan', '=', 'subject.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereBetween('session.ngay_hoc', [$from, $to])
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_monhoc AS subject', 'class.id_hocphan', '=', 'subject.id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereBetween('session.ngay', [$from, $to])
            ->whereNull('class.deleted_at');

        $onlineSessions = $this->excludeHolidays($onlineQuery)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung_giang',
                'session.trang_thai',
                'session.meeting_url',
                'session.meeting_url AS link_meeting',
                'session.meeting_platform',
                'session.zoom_meeting_id',
                'session.recording_url',
                'class.ten_lop',
                'class.phong',
                'class.phong AS phong_lop',
                'class.cau_hinh_truc_tuyen',
                'subject.ten_monhoc AS tenhocphan',
                'config.room_type',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
                DB::raw('0 AS is_bu'),
            ])
            ->get();
        $offlineSessions = $this->excludeHolidays(
            $offlineQuery,
            'session.ngay',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung AS noi_dung_giang',
                'session.trang_thai',
                DB::raw('NULL AS meeting_url'),
                DB::raw('NULL AS link_meeting'),
                DB::raw('NULL AS meeting_platform'),
                DB::raw('NULL AS zoom_meeting_id'),
                DB::raw('NULL AS recording_url'),
                'class.ten_lop',
                'session.phong_hoc AS phong',
                'session.phong_hoc AS phong_lop',
                'class.cau_hinh_truc_tuyen',
                'subject.ten_monhoc AS tenhocphan',
                DB::raw('NULL AS room_type'),
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
                'session.is_bu AS is_bu',
            ])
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
     * Get active classes assigned to a teacher for calendar filters.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getTeacherCalendarClasses(int $teacherId): Collection
    {
        $query = DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassLifecycleConstants::OPEN_STATUSES);

        $this->applyParticipantVisibility($query);

        $this->applyTeacherAssignment($query, $teacherId);

        return $query
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
            ])
            ->orderBy('class.ten_lop')
            ->get();
    }

    /**
     * Get assigned teacher sessions in a date range.
     *
     * @param int $teacherId
     * @param string $from
     * @param string $to
     * @param string|null $search
     * @param int|null $classId
     *
     * @return Collection
     */
    public function getTeacherCalendarSessions(
        int $teacherId,
        string $from,
        string $to,
        ?string $search = null,
        ?int $classId = null
    ): Collection {
        $onlineQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_monhoc AS subject', 'class.id_hocphan', '=', 'subject.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereNull('session.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_monhoc AS subject', 'class.id_hocphan', '=', 'subject.id');

        $this->applyTeacherCalendarFilters(
            $onlineQuery,
            $teacherId,
            $from,
            $to,
            'session.ngay_hoc',
            $search,
            $classId
        );
        $this->applyTeacherCalendarFilters(
            $offlineQuery,
            $teacherId,
            $from,
            $to,
            'session.ngay',
            $search,
            $classId
        );

        $onlineSessions = $onlineQuery
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_url',
                'session.meeting_platform',
                'class.ten_lop',
                'class.ma_lop',
                'class.phong',
                'class.cau_hinh_truc_tuyen',
                'subject.ten_monhoc AS tenhocphan',
                'config.room_type',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
                DB::raw("CASE WHEN session.ghi_chu LIKE '%[is_bu]%' THEN 1 ELSE 0 END AS is_bu"),
            ])
            ->get();
        $offlineSessions = $offlineQuery
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                DB::raw('NULL AS meeting_url'),
                DB::raw('NULL AS meeting_platform'),
                'class.ten_lop',
                'class.ma_lop',
                'session.phong_hoc AS phong',
                'class.cau_hinh_truc_tuyen',
                'subject.ten_monhoc AS tenhocphan',
                DB::raw('NULL AS room_type'),
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
                'session.is_bu AS is_bu',
            ])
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
     * Get active students grouped by class identifiers.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getActiveStudentsByClassIds(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->whereIn('enrollment.center_lhp_id', $classIds)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select([
                'enrollment.center_lhp_id',
                'student.masv',
                'student.hodem',
                'student.ten',
            ])
            ->orderBy('student.hodem')
            ->orderBy('student.ten')
            ->get()
            ->groupBy('center_lhp_id');
    }

    /**
     * Get active class identifiers for a student.
     *
     * @param string $studentId
     *
     * @return array<int, int>
     */
    public function getStudentClassIds(string $studentId): array
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $studentId)
            ->where('enrollment.trang_thai', 0)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('enrollment.center_lhp_id')
            ->map(static fn ($id) => (int)$id)
            ->all();
    }

    /**
     * Get today's sessions grouped by class.
     *
     * @param array<int, int> $classIds
     *
     * @return Collection<int, Collection<int, stdClass>>
     */
    public function getTodaySessionsByClass(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $query = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereDate('session.ngay_hoc', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            });

        return $this->excludeHolidays($query)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.meeting_url',
                'session.meeting_platform',
                'config.room_type',
            ])
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->get()
            ->groupBy('center_lhp_id');
    }

    /**
     * Get pending or approved teacher leaves for online sessions of classes.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getActiveTeacherLeavesForClasses(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_gv_baonghi')
            ->whereIn('center_lhp_id', $classIds)
            ->where('huy', false)
            ->whereIn('trang_thai', [
                CenterTeacherLeaveConstants::STATUS_PENDING,
                ...CenterTeacherLeaveConstants::APPROVED_STATUSES,
            ])
            ->get(['center_lhp_id', 'ngay_nghi', 'session_type', 'session_id', 'ly_do']);
    }

    /**
     * Get non-rejected leave requests of a student in classes.
     *
     * @param string $studentId
     * @param array $classIds
     *
     * @return Collection
     */
    public function getActiveStudentLeavesForClasses(string $studentId, array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_don_nghi')
            ->where('masv', $studentId)
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->get(['center_lhp_id', 'ngay_nghi', 'online_session_id', 'lich_day_id', 'trang_thai']);
    }

    /**
     * Get student online sessions with related class, teacher, subject, and room configuration details.
     *
     * @param array<int, int> $classIds
     *
     * @return Collection<int, stdClass>
     */
    public function getStudentOnlineSessions(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_giangvien AS gv', 'class.id_gv', '=', 'gv.id')
            ->leftJoin('table_hocphan AS hp', 'class.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_center_program AS program', 'class.program_id', '=', 'program.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at');

        return $this->excludeHolidays($query)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.ghi_chu',
                'session.tai_lieu',
                'session.meeting_url',
                'session.meeting_platform',
                'class.id AS class_id',
                'class.ten_lop',
                'class.ma_lop',
                'class.so_luong_toi_da',
                'class.cau_hinh_truc_tuyen',
                'class.id_gv',
                'hp.tenhocphan',
                'program.ten AS ten_chuong_trinh',
                'config.room_type',
                'gv.ma_gv',
                'gv.avatar_url AS avatar_gv',
                'gv.email AS email_gv',
                DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"),
            ])
            ->get();
    }

    /**
     * Get all sessions for classes.
     *
     * @param array<int, int> $classIds
     *
     * @return Collection<int, stdClass>
     */
    public function getSessionsForClasses(array $classIds, ?string $from = null, ?string $to = null): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('class.deleted_at');

        if ($from) {
            $onlineQuery->whereDate('session.ngay_hoc', '>=', $from);
            $offlineQuery->whereDate('session.ngay', '>=', $from);
        }

        if ($to) {
            $onlineQuery->whereDate('session.ngay_hoc', '<=', $to);
            $offlineQuery->whereDate('session.ngay', '<=', $to);
        }

        $onlineSessions = $this->excludeHolidays($onlineQuery)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.ghi_chu',
                'session.meeting_url',
                'session.meeting_platform',
                'class.ten_lop',
                DB::raw('NULL AS phong_hoc'),
                'config.room_type',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
            ])
            ->get();
        $offlineSessions = $this->excludeHolidays(
            $offlineQuery,
            'session.ngay',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.noi_dung AS ghi_chu',
                DB::raw('NULL AS meeting_url'),
                DB::raw('NULL AS meeting_platform'),
                'class.ten_lop',
                'session.phong_hoc',
                DB::raw('NULL AS room_type'),
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
            ])
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortByDesc(fn (stdClass $session): string => $session->ngay_hoc . ' ' . $session->gio_bat_dau)
            ->values();
    }

    /**
     * Get visible online sessions for a mobile student schedule.
     *
     * @param array<int, int> $classIds
     * @param string $from
     * @param string $to
     *
     * @return Collection<int, stdClass>
     */
    public function getMobileStudentScheduleSessions(array $classIds, string $from, string $to): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $cancelledSessionStatuses = [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ];

        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereBetween('session.ngay_hoc', [$from, $to])
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->where(function (Builder $query) use ($cancelledSessionStatuses): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn(DB::raw('LOWER(TRIM(session.trang_thai))'), $cancelledSessionStatuses);
            })
            ->where(function (Builder $query): void {
                $query->whereNull('class.trang_thai')
                    ->orWhere('class.trang_thai', '!=', CenterClassLifecycleConstants::STATUS_CANCELLED);
            })
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.ghi_chu',
                'session.meeting_url',
                'session.meeting_platform',
                'session.trang_thai',
                'class.ten_lop',
                'class.phong AS phong_hoc',
                'class.cau_hinh_truc_tuyen',
                'config.room_type',
                DB::raw("TRIM(CONCAT(COALESCE(teacher.hodem, ''), ' ', COALESCE(teacher.ten, ''))) AS teacher_name"),
            ])
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->get();
    }

    /**
     * Find session with class data.
     *
     * @param int $sessionId
     *
     * @return stdClass|null
     */
    public function findWithClass(int $sessionId): ?object
    {
        /** @var stdClass|null $session */
        $session = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'cfg.center_lhp_id', '=', 'c.id')
            ->where('s.id', $sessionId)
            ->whereNull('c.deleted_at')
            ->select(
                's.*',
                'c.id_gv',
                'c.id_gv2',
                'c.ten_lop',
                'c.cau_hinh_truc_tuyen',
                'cfg.room_type'
            )
            ->first();

        return $session;
    }

    /**
     * Find the current supported session for a teacher portal.
     *
     * @param int $teacherId
     *
     * @return stdClass|null
     */
    public function findCurrentForTeacher(int $teacherId): ?object
    {
        $now = now();

        /** @var stdClass|null $session */
        $session = DB::table('table_center_online_session AS online_session')
            ->join('table_center_lophocphan AS class', 'online_session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->where(function ($query) use ($teacherId) {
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
            ->whereDate('online_session.ngay_hoc', $now->toDateString())
            ->where('online_session.gio_bat_dau', '<=', $now->format('H:i'))
            ->where('online_session.gio_ket_thuc', '>=', $now->format('H:i'))
            ->where(function ($query) {
                $query->where(function ($zoomQuery) {
                    $zoomQuery->whereNotNull('online_session.meeting_url')
                        ->where(function ($platformQuery) {
                            $platformQuery->where('config.room_type', MeetingPlatformConstants::ZOOM)
                                ->orWhere('online_session.meeting_platform', MeetingPlatformConstants::ZOOM);
                        });
                })->orWhere('config.room_type', MeetingPlatformConstants::BBB)
                    ->orWhere('online_session.meeting_platform', MeetingPlatformConstants::BBB);
            });

        $session = $this->excludeHolidays(
            $session,
            'online_session.ngay_hoc',
            'online_session.center_lhp_id'
        )
            ->select(
                'online_session.id',
                'online_session.meeting_url',
                'online_session.gio_bat_dau',
                'online_session.gio_ket_thuc',
                'class.ten_lop'
            )
            ->first();

        return $session;
    }

    /**
     * Find the current supported session for a student portal.
     *
     * @param string $studentId
     *
     * @return stdClass|null
     */
    public function findCurrentForStudent(string $studentId): ?object
    {
        $now = now();

        /** @var stdClass|null $session */
        $session = DB::table('table_center_online_session AS online_session')
            ->join('table_center_lophocphan AS class', 'online_session.center_lhp_id', '=', 'class.id')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join) use ($studentId) {
                $join->on('enrollment.center_lhp_id', '=', 'class.id')
                    ->where('enrollment.masv', $studentId)
                    ->where('enrollment.trang_thai', 0);
            })
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassLifecycleConstants::ACTIVE_SESSION_CLASS_STATUSES)
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->whereDate('online_session.ngay_hoc', $now->toDateString())
            ->where('online_session.gio_bat_dau', '<=', $now->format('H:i'))
            ->where('online_session.gio_ket_thuc', '>=', $now->format('H:i'))
            ->where(function ($query) {
                $query->whereNotNull('online_session.meeting_url')
                    ->orWhere('config.room_type', MeetingPlatformConstants::BBB)
                    ->orWhere('online_session.meeting_platform', MeetingPlatformConstants::BBB);
            });

        $session = $this->excludeHolidays(
            $session,
            'online_session.ngay_hoc',
            'online_session.center_lhp_id'
        )
            ->select(
                'online_session.id',
                'online_session.meeting_url',
                'class.ten_lop',
                DB::raw("CONCAT(COALESCE(teacher.hodem,''),' ',COALESCE(teacher.ten,'')) AS ten_gv")
            )
            ->first();

        return $session;
    }

    /**
     * Check student enrollment for a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    public function studentCanAccess(string $masv, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.center_lhp_id', $classId)
            ->where(function ($query) {
                $query->where('enrollment.trang_thai', 0)
                    ->orWhere('enrollment.trang_thai', 'active');
            })
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Find an enrolled student and their profile.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findEnrolledStudent(string $masv, int $classId): ?object
    {
        /** @var stdClass|null $student */
        $student = DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.center_lhp_id', $classId)
            ->where(function ($query) {
                $query->where('enrollment.trang_thai', 0)
                    ->orWhere('enrollment.trang_thai', 'active');
            })
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->first([
                'student.masv',
                'student.email',
                'student.hodem',
                'student.ten',
            ]);

        return $student;
    }

    /**
     * Check teacher ownership for a class.
     *
     * @param string $email
     * @param int $classId
     *
     * @return bool
     */
    public function teacherCanAccess(string $email, int $classId): bool
    {
        /** @var object{id: int}|null $teacher */
        $teacher = DB::table('table_giangvien')
            ->where('email', $email)
            ->first();

        if (!$teacher) {
            return false;
        }

        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->where(function ($query) use ($teacher) {
                $query->where('id_gv', $teacher->id)
                    ->orWhere('id_gv2', $teacher->id);
            })
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Find an assigned teacher and their profile.
     *
     * @param string $email
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findAssignedTeacher(string $email, int $classId): ?object
    {
        /** @var stdClass|null $teacher */
        $teacher = DB::table('table_giangvien AS teacher')
            ->join('table_center_lophocphan AS class', function ($join) {
                $join->on('class.id_gv', '=', 'teacher.id')
                    ->orOn('class.id_gv2', '=', 'teacher.id')
                    ->orWhereRaw(
                        'JSON_CONTAINS(IF(JSON_VALID(class.gv_chinh_json), '
                        . "class.gv_chinh_json, '[]'), JSON_ARRAY(teacher.id))"
                    )
                    ->orWhereRaw(
                        'JSON_CONTAINS(IF(JSON_VALID(class.gv_phu_json), '
                        . "class.gv_phu_json, '[]'), JSON_ARRAY(teacher.id))"
                    )
                    ->orWhereRaw('LOWER(class.created_by) = LOWER(teacher.email)');
            })
            ->where('teacher.email', $email)
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->first([
                'teacher.id',
                'teacher.email',
                'teacher.chucdanh',
                'teacher.hodem',
                'teacher.ten',
            ]);

        return $teacher;
    }

    /**
     * Mark teacher join time for an online session.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function markTeacherJoined(int $sessionId): bool
    {
        /** @var object{id: int, trang_thai: string}|null $session */
        $session = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->first(['id', 'trang_thai']);

        if (!$session) {
            return false;
        }

        if (CenterClassSessionConstants::SESSION_STATUS_CANCELLED === $session->trang_thai) {
            return true;
        }

        return DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'actual_start_at' => DB::raw('COALESCE(actual_start_at, NOW())'),
                'actual_end_at' => null,
                'trang_thai' => 'dang_hoc',
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Mark teacher leave time for an online session.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function markTeacherLeft(int $sessionId): bool
    {
        /** @var object{id: int, trang_thai: string}|null $session */
        $session = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->first(['id', 'trang_thai']);

        if (!$session) {
            return false;
        }

        if (CenterClassSessionConstants::SESSION_STATUS_CANCELLED === $session->trang_thai) {
            return true;
        }

        return DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'actual_start_at' => DB::raw('COALESCE(actual_start_at, NOW())'),
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Get the latest session platform for a class.
     *
     * @param int $classId
     *
     * @return string|null
     */
    public function getLatestPlatformByClassId(int $classId): ?string
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->whereNotNull('meeting_platform')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->value('meeting_platform');
    }

    /**
     * Get the latest meeting URL for a class.
     *
     * @param int $classId
     *
     * @return string|null
     */
    public function getLatestMeetingUrlByClassId(int $classId): ?string
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->whereNotNull('meeting_url')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->value('meeting_url');
    }

    /**
     * Count upcoming sessions within days for given classes.
     *
     * @param array<int, int> $classIds
     * @param int $days
     *
     * @return int
     */
    public function countUpcomingSessionsForClasses(array $classIds, int $days = 7): int
    {
        if (empty($classIds)) {
            return 0;
        }

        $endDate = now()->addDays($days)->toDateString();
        $onlineQuery = DB::table('table_center_online_session AS session')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->whereDate('session.ngay_hoc', '<=', $endDate);
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereDate('session.ngay', '<=', $endDate);

        $this->applyUpcomingCalendarSessionFilter(
            $onlineQuery,
            'session.ngay_hoc',
            'session.gio_ket_thuc'
        );
        $this->applyUpcomingCalendarSessionFilter(
            $offlineQuery,
            'session.ngay',
            'session.gio_ket_thuc'
        );

        return $this->excludeHolidays($onlineQuery)->count()
            + $this->excludeHolidays(
                $offlineQuery,
                'session.ngay',
                'session.center_lhp_id'
            )->count();
    }

    /**
     * Get completed session counts from confirmed teacher attendance.
     *
     * @param array<int, int> $classIds
     *
     * @return array<int, int>
     */
    public function getCompletedOnlineSessionCounts(array $classIds): array
    {
        $classIds = array_values(array_unique(array_filter(array_map('intval', $classIds))));

        if (empty($classIds)) {
            return [];
        }

        $hasSoBaiDay = Schema::hasColumn('table_center_online_session', 'so_bai_day');
        $sumExpr = $hasSoBaiDay ? 'SUM(COALESCE(session.so_bai_day, 1))' : 'COUNT(*)';

        return DB::table('table_center_online_session AS session')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at')
            ->where('session.diem_danh_status', 'da_diem_danh')
            ->groupBy('session.center_lhp_id')
            ->select('session.center_lhp_id', DB::raw("{$sumExpr} AS total"))
            ->pluck('total', 'session.center_lhp_id')
            ->map(fn ($total): int => (int)$total)
            ->all();
    }

    /**
     * Get upcoming session details for given classes.
     *
     * @param array<int, int> $classIds
     * @param int $limit
     *
     * @return Collection<int, stdClass>
     */
    public function getUpcomingSessionDetailsForClasses(array $classIds, int $limit = 5): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->leftJoin('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->whereIn('session.center_lhp_id', $classIds);

        $this->applyUpcomingCalendarSessionFilter(
            $onlineQuery,
            'session.ngay_hoc',
            'session.gio_ket_thuc',
            true
        );
        $this->applyUpcomingCalendarSessionFilter(
            $offlineQuery,
            'session.ngay',
            'session.gio_ket_thuc',
            true
        );

        $onlineSessions = $this->excludeHolidays($onlineQuery)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.meeting_url',
                'session.meeting_url AS link_meeting',
                DB::raw('NULL AS google_meet_link'),
                'class.ten_lop',
                'class.cau_hinh_truc_tuyen',
                'session.meeting_platform',
                'session.trang_thai',
                'config.room_type',
                DB::raw('NULL AS phong_hoc'),
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
            ])
            ->get();
        $offlineSessions = $this->excludeHolidays(
            $offlineQuery,
            'session.ngay',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                DB::raw('NULL AS meeting_url'),
                DB::raw('NULL AS link_meeting'),
                DB::raw('NULL AS google_meet_link'),
                'class.ten_lop',
                DB::raw('NULL AS cau_hinh_truc_tuyen'),
                DB::raw('NULL AS meeting_platform'),
                'session.trang_thai',
                DB::raw("'offline' AS room_type"),
                'session.phong_hoc',
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
            ])
            ->get();

        $sessions = $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->values();

        $hasTeacherLeaveSessionColumns = Schema::hasColumns('table_center_gv_baonghi', ['session_type', 'session_id']);
        $teacherLeaveSelect = $hasTeacherLeaveSessionColumns
            ? ['center_lhp_id', 'ngay_nghi', 'session_type', 'session_id']
            : ['center_lhp_id', 'ngay_nghi'];

        $teacherLeaves = DB::table('table_center_gv_baonghi')
            ->whereIn('center_lhp_id', $classIds)
            ->where('huy', false)
            ->whereIn('trang_thai', CenterTeacherLeaveConstants::APPROVED_STATUSES)
            ->get($teacherLeaveSelect);

        $sessions = $sessions->filter(function (stdClass $session) use ($teacherLeaves): bool {
            $sessionType = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode ? 'online' : 'offline';
            $leave = $teacherLeaves->first(function (stdClass $leave) use ($session, $sessionType): bool {
                if ((int)$leave->center_lhp_id !== (int)$session->center_lhp_id) {
                    return false;
                }

                if (!empty($leave->session_id)) {
                    return ($leave->session_type ?? null) === $sessionType
                        && (int)$leave->session_id === (int)$session->id;
                }

                return substr((string)$leave->ngay_nghi, 0, 10) === substr((string)$session->ngay_hoc, 0, 10);
            });

            $isCancelled = in_array($session->trang_thai, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ], true);

            if ($isCancelled && !$leave) {
                return false;
            }

            $session->is_teacher_leave = (bool)$leave;
            $session->access_message = $leave ? 'Giảng viên đã báo nghỉ buổi học này.' : null;

            return true;
        })->values();

        return $sessions->take($limit)->values();
    }

    /**
     * Get the next upcoming session for each class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getNextUpcomingSessionForClasses(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $onlineQuery = DB::table('table_center_online_session AS session')
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNull('session.deleted_at');
        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->whereIn('session.center_lhp_id', $classIds);

        $this->applyUpcomingCalendarSessionFilter(
            $onlineQuery,
            'session.ngay_hoc',
            'session.gio_ket_thuc'
        );
        $this->applyUpcomingCalendarSessionFilter(
            $offlineQuery,
            'session.ngay',
            'session.gio_ket_thuc'
        );

        $onlineSessions = $this->excludeHolidays($onlineQuery)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
            ])
            ->get();
        $offlineSessions = $this->excludeHolidays(
            $offlineQuery,
            'session.ngay',
            'session.center_lhp_id'
        )
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
            ])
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
     * Exclude sessions that fall on configured holidays.
     *
     * @param Builder $query
     * @param string $dateColumn
     * @param string $classIdColumn
     *
     * @return Builder
     */
    private function excludeHolidays(
        Builder $query,
        string $dateColumn = 'session.ngay_hoc',
        string $classIdColumn = 'session.center_lhp_id'
    ): Builder {
        return $query->whereNotExists(function (Builder $subquery) use ($dateColumn, $classIdColumn): void {
            $subquery->select(DB::raw(1))
                ->from('table_center_holiday AS hol')
                ->whereColumn('hol.ngay_bat_dau', '<=', $dateColumn)
                ->whereColumn('hol.ngay_ket_thuc', '>=', $dateColumn)
                ->where(function (Builder $q) use ($classIdColumn): void {
                    $q->whereNull('hol.center_lhp_id')
                        ->orWhereColumn('hol.center_lhp_id', '=', $classIdColumn);
                });
        });
    }

    /**
     * Apply all supported teacher assignment fields.
     *
     * @param Builder $query
     * @param int $teacherId
     *
     * @return void
     */
    private function applyTeacherAssignment(Builder $query, int $teacherId): void
    {
        $teacherEmail = DB::table('table_giangvien')->where('id', $teacherId)->value('email');

        $hasSessionAlias = ('table_center_online_session' === $query->from || 'table_center_lich_day' === $query->from);

        if (!$hasSessionAlias && !empty($query->joins)) {
            foreach ($query->joins as $join) {
                if (is_string($join->table) && (str_contains($join->table, 'session') || str_contains($join->table, 'table_center_lich_day'))) {
                    $hasSessionAlias = true;
                    break;
                }
            }
        }

        $query->where(function (Builder $query) use ($teacherId, $teacherEmail, $hasSessionAlias): void {
            $query->where('class.id_gv', $teacherId)
                ->orWhere('class.id_gv2', $teacherId)
                ->orWhereJsonContains('class.gv_chinh_json', $teacherId)
                ->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                ->orWhereJsonContains('class.gv_phu_json', $teacherId)
                ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId);

            if ($teacherEmail) {
                if ($hasSessionAlias) {
                    $query->orWhere('session.email_gv', $teacherEmail);
                } else {
                    $query->orWhereIn('class.id', function ($sub) use ($teacherEmail): void {
                        $sub->select('center_lhp_id')
                            ->from('table_center_lich_day')
                            ->where('email_gv', $teacherEmail);
                    });
                }
            }
        });
    }

    /**
     * Apply shared teacher calendar filters.
     *
     * @param Builder $query
     * @param int $teacherId
     * @param string $from
     * @param string $to
     * @param string $dateColumn
     * @param string|null $search
     * @param int|null $classId
     *
     * @return void
     */
    private function applyTeacherCalendarFilters(
        Builder $query,
        int $teacherId,
        string $from,
        string $to,
        string $dateColumn,
        ?string $search,
        ?int $classId
    ): void {
        $query->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassLifecycleConstants::OPEN_STATUSES)
            ->whereBetween($dateColumn, [$from, $to]);

        $this->applyParticipantVisibility($query);

        $this->applyTeacherAssignment($query, $teacherId);
        $this->excludeHolidays($query, $dateColumn, 'session.center_lhp_id');

        if (null !== $classId) {
            $query->where('class.id', $classId);
        }

        if ($search) {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('class.ten_lop', 'like', '%' . $search . '%')
                    ->orWhere('class.ma_lop', 'like', '%' . $search . '%')
                    ->orWhere('subject.ten_monhoc', 'like', '%' . $search . '%');
            });
        }
    }

    /**
     * Restrict a participant-facing class query to visible classes.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyParticipantVisibility(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->whereNull('class.participant_visibility')
                ->orWhere(
                    'class.participant_visibility',
                    CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                );
        });
    }

    /**
     * Restrict a session query to active upcoming rows.
     *
     * @param Builder $query
     * @param string $dateColumn
     * @param string $endColumn
     *
     * @return void
     */
    private function applyUpcomingCalendarSessionFilter(
        Builder $query,
        string $dateColumn,
        string $endColumn,
        bool $includeCancelled = false
    ): void {
        $query->where(function (Builder $query) use ($dateColumn, $endColumn): void {
            $query->where($dateColumn, '>', now()->toDateString())
                ->orWhere(function (Builder $query) use ($dateColumn, $endColumn): void {
                    $query->whereDate($dateColumn, now()->toDateString())
                        ->where($endColumn, '>=', now()->format('H:i:s'));
                });
        })->where(function (Builder $query) use ($includeCancelled): void {
            $closedStatuses = CenterClassSessionConstants::CLOSED_SESSION_STATUSES;

            if ($includeCancelled) {
                $closedStatuses = array_values(array_diff($closedStatuses, [
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                ]));
            }

            $query->whereNull('session.trang_thai')
                ->orWhereNotIn('session.trang_thai', $closedStatuses);
        });
    }

    /**
     * Apply a status filter to an online session query.
     *
     * @param Builder $query
     * @param string $status
     * @param string $sessionAlias
     *
     * @return void
     */
    private function applyOnlineSessionStatusFilter(
        Builder $query,
        string $status,
        string $sessionAlias = 'session'
    ): void {
        if (CenterClassSessionConstants::LIST_FILTER_ALL === $status) {
            return;
        }

        $now = now();
        $today = $now->toDateString();
        $time = $now->format('H:i:s');
        $closedStatuses = CenterClassSessionConstants::CLOSED_SESSION_STATUSES;
        $dateColumn = $sessionAlias . '.ngay_hoc';
        $startColumn = $sessionAlias . '.gio_bat_dau';
        $endColumn = $sessionAlias . '.gio_ket_thuc';
        $statusColumn = $sessionAlias . '.trang_thai';

        if (CenterClassSessionConstants::LIST_FILTER_LIVE === $status) {
            $query->where($dateColumn, $today)
                ->where($startColumn, '<=', $time)
                ->where($endColumn, '>=', $time)
                ->where(function (Builder $statusQuery) use ($closedStatuses, $statusColumn): void {
                    $statusQuery->whereNull($statusColumn)
                        ->orWhereNotIn($statusColumn, $closedStatuses);
                });

            return;
        }

        if (CenterClassSessionConstants::LIST_FILTER_SCHEDULED === $status) {
            $query->where(function (Builder $statusQuery) use ($closedStatuses, $statusColumn): void {
                $statusQuery->whereNull($statusColumn)
                    ->orWhereNotIn($statusColumn, $closedStatuses);
            })
                ->where(function (Builder $statusQuery) use ($dateColumn, $startColumn, $today, $time): void {
                    $statusQuery->where($dateColumn, '>', $today)
                        ->orWhere(function (Builder $todayQuery) use ($dateColumn, $startColumn, $today, $time): void {
                            $todayQuery->where($dateColumn, $today)
                                ->where($startColumn, '>', $time);
                        });
                });

            return;
        }

        if (CenterClassSessionConstants::LIST_FILTER_CANCELLED === $status) {
            $query->whereIn($statusColumn, [
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            ]);

            return;
        }

        if (CenterClassSessionConstants::LIST_FILTER_COMPLETED === $status) {
            $query->where(function (Builder $statusQuery) use ($closedStatuses, $statusColumn, $dateColumn, $endColumn, $today, $time): void {
                $statusQuery->whereIn($statusColumn, $closedStatuses)
                    ->orWhere($dateColumn, '<', $today)
                    ->orWhere(function (Builder $todayQuery) use ($dateColumn, $endColumn, $today, $time): void {
                        $todayQuery->where($dateColumn, $today)
                            ->where($endColumn, '<', $time);
                    });
            });
        }
    }
}
