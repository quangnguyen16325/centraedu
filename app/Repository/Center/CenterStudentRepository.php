<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Entity\AppUser;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Helpers\VietnameseNameHelper;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CenterStudentRepository
{
    /**
     * Revalidate a center student and the bearer token used to issue a WebView ticket.
     *
     * @param int $studentId
     * @param int $tokenId
     *
     * @return object|null
     */
    public function findHomeworkWebviewStudent(int $studentId, int $tokenId): ?object
    {
        $query = DB::table('table_sinhvien AS student')
            ->join('personal_access_tokens AS token', 'token.tokenable_id', '=', 'student.id')
            ->where('student.id', $studentId)->where('token.id', $tokenId)
            ->where('token.tokenable_type', AppUser::class)
            ->whereNull('student.deleted_at')->where('student.is_center', 1)
            ->where(fn (Builder $query) => $query->whereNull('token.expires_at')->orWhere('token.expires_at', '>', now()))
            ->where(fn (Builder $query) => $query->where('student.is_activated', 1)->orWhere('student.temp_password_active', 1))
            ->where(fn (Builder $query) => $query->whereNull('student.force_password_change')->orWhere('student.force_password_change', 0))
            ->where(function (Builder $query): void {
                $query->whereNull('student.temp_password_active')->orWhere('student.temp_password_active', 0)
                    ->orWhereNotNull('student.email_verified_at');
            });

        if ($expiration = config('sanctum.expiration')) {
            $query->where('token.created_at', '>', now()->subMinutes((int)$expiration));
        }

        return $query->first(['student.id', 'student.masv', 'student.hodem', 'student.ten', 'student.email']);
    }

    /**
     * Update the avatar of an active authenticated mobile profile.
     *
     * @param int $profileId
     * @param string $url
     *
     * @return bool
     */
    public function updateMobileAvatar(int $profileId, string $url): bool
    {
        return DB::table('table_sinhvien')->where('id', $profileId)->whereNull('deleted_at')
            ->update(['avatar_url' => $url]) > 0;
    }

    /**
     * Resolve a participant-visible class for a student's course.
     *
     * @param string $masv
     * @param int $courseId
     *
     * @return int|null
     */
    public function findVisibleEnrolledClassIdByCourse(string $masv, int $courseId): ?int
    {
        $classId = DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $masv)
            ->where('class.khoa_hoc_id', $courseId)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->value('class.id');

        return $classId ? (int)$classId : null;
    }

    /**
     * Get participant-visible classes for a student's attendance page.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getVisibleAttendanceClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'enrollment.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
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
            ->select(
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.so_luong_toi_da',
                'enrollment.ngay_dang_ky',
                DB::raw("TRIM(CONCAT(IFNULL(teacher.hodem,''),' ',IFNULL(teacher.ten,''))) AS ten_gv")
            )
            ->orderByDesc('class.id')
            ->get();
    }

    /**
     * Get elapsed class sessions from schedules and recorded attendance.
     *
     * @param array $classIds
     * @param Carbon $now
     *
     * @return Collection
     */
    public function getElapsedAttendanceDates(array $classIds, Carbon $now): Collection
    {
        if ([] === $classIds) {
            return collect();
        }

        $onlineSessions = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
            })
            ->where(function (Builder $query) use ($now): void {
                $query->where(function (Builder $actualEndQuery) use ($now): void {
                    $actualEndQuery->whereNotNull('actual_end_at')
                        ->where('actual_end_at', '<=', $now->toDateTimeString());
                })->orWhereRaw(
                    "TIMESTAMP(ngay_hoc, COALESCE(gio_ket_thuc, '23:59:59')) <= ?",
                    [$now->toDateTimeString()]
                );
            })
            ->select(
                'center_lhp_id',
                'ngay_hoc AS ngay',
                'id AS session_id',
                'gio_bat_dau',
                'gio_ket_thuc',
                DB::raw("'online' AS session_type")
            );

        $offlineSessions = DB::table('table_center_lich_day')
            ->whereIn('center_lhp_id', $classIds)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->whereRaw(
                "TIMESTAMP(ngay, COALESCE(gio_ket_thuc, '23:59:59')) <= ?",
                [$now->toDateTimeString()]
            )
            ->select(
                'center_lhp_id',
                'ngay',
                'id AS session_id',
                'gio_bat_dau',
                'gio_ket_thuc',
                DB::raw("'offline' AS session_type")
            );

        $sessions = DB::query()
            ->fromSub($onlineSessions->unionAll($offlineSessions), 'scheduled_sessions')
            ->select('center_lhp_id', 'ngay', 'session_id', 'gio_bat_dau', 'gio_ket_thuc', 'session_type')
            ->get();

        $recordedSessions = DB::table('table_center_diemdanh')
            ->whereIn('center_lhp_id', $classIds)
            ->where('ngay', '<=', $now->toDateString())
            ->select('center_lhp_id', 'ngay', 'session_id')
            ->distinct()
            ->get();

        $scheduledKeys = $sessions->mapWithKeys(static fn (object $session): array => [
            $session->center_lhp_id . '|' . $session->ngay . '|' . $session->session_id => true,
        ]);

        foreach ($recordedSessions as $recordedSession) {
            $key = $recordedSession->center_lhp_id . '|' . $recordedSession->ngay . '|' . ($recordedSession->session_id ?? '');

            if ($recordedSession->session_id && $scheduledKeys->has($key)) {
                continue;
            }

            if (!$recordedSession->session_id && $sessions->contains(static function (object $session) use ($recordedSession): bool {
                return (int)$session->center_lhp_id === (int)$recordedSession->center_lhp_id
                    && $session->ngay === $recordedSession->ngay;
            })) {
                continue;
            }

            $sessions->push((object)[
                'center_lhp_id' => $recordedSession->center_lhp_id,
                'ngay' => $recordedSession->ngay,
                'session_id' => $recordedSession->session_id,
                'gio_bat_dau' => null,
                'gio_ket_thuc' => null,
                'session_type' => null,
            ]);
        }

        return $sessions->unique(static function (object $session): string {
            return $session->center_lhp_id . '|' . $session->ngay . '|' . ($session->session_type ?? '') . '|' . ($session->session_id ?? '');
        })->sortByDesc('ngay')->values();
    }

    /**
     * Get the latest attendance record for each class session of a student.
     *
     * @param string $masv
     * @param array $classIds
     *
     * @return Collection
     */
    public function getLatestAttendanceRecords(string $masv, array $classIds): Collection
    {
        if ([] === $classIds) {
            return collect();
        }

        $latestRecords = DB::table('table_center_diemdanh')
            ->where('masv', $masv)
            ->whereIn('center_lhp_id', $classIds)
            ->groupBy('center_lhp_id', 'ngay', 'session_id')
            ->select('center_lhp_id', 'ngay', 'session_id', DB::raw('MAX(id) AS latest_id'));

        return DB::table('table_center_diemdanh AS attendance')
            ->joinSub($latestRecords, 'latest_attendance', function (JoinClause $join): void {
                $join->on('latest_attendance.latest_id', '=', 'attendance.id');
            })
            ->select(
                'attendance.id',
                'attendance.center_lhp_id',
                'attendance.ngay',
                'attendance.session_id',
                'attendance.trang_thai',
                'attendance.ghi_chu'
            )
            ->get();
    }

    /**
     * Get the latest lesson content for each class date.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getLatestAttendanceLessonContents(array $classIds): Collection
    {
        if ([] === $classIds) {
            return collect();
        }

        $latestContents = DB::table('table_center_lhp_noidung')
            ->whereIn('center_lhp_id', $classIds)
            ->whereNotNull('ngay_day')
            ->groupBy('center_lhp_id', DB::raw('DATE(ngay_day)'))
            ->select(
                'center_lhp_id',
                DB::raw('DATE(ngay_day) AS ngay'),
                DB::raw('MAX(id) AS latest_id')
            );

        return DB::table('table_center_lhp_noidung AS content')
            ->joinSub($latestContents, 'latest_content', function (JoinClause $join): void {
                $join->on('latest_content.latest_id', '=', 'content.id');
            })
            ->select(
                'content.id',
                'content.center_lhp_id',
                DB::raw('DATE(content.ngay_day) AS ngay'),
                'content.noidung',
                'content.ghi_chu'
            )
            ->get();
    }

    /**
     * Get approved leave requests for a student's class sessions.
     *
     * @param string $masv
     * @param array $classIds
     *
     * @return Collection
     */
    public function getApprovedAttendanceLeaveRequests(string $masv, array $classIds): Collection
    {
        if ([] === $classIds) {
            return collect();
        }

        return DB::table('table_center_don_nghi')
            ->where('masv', $masv)
            ->whereIn('center_lhp_id', $classIds)
            ->whereIn('trang_thai', ['da_duyet', 'approved', 'dong_y'])
            ->select('center_lhp_id', 'ngay_nghi', 'online_session_id', 'lich_day_id', 'ly_do')
            ->get();
    }

    /**
     * Get participant-visible mentor assignments for a student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getVisibleMentorAssignments(string $masv): Collection
    {
        return DB::table('table_center_mentor_assignment AS assignment')
            ->leftJoin('table_center_lophocphan AS class', 'class.id', '=', 'assignment.center_lhp_id')
            ->where('assignment.masv', $masv)
            ->where('assignment.trang_thai', 'active')
            ->where(function (Builder $query): void {
                $query->whereNull('class.id')
                    ->orWhereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'assignment.id',
                'assignment.masv',
                'assignment.mentor_email',
                'assignment.loai',
                'assignment.center_lhp_id',
                'assignment.assigned_at',
                'assignment.trang_thai',
                'class.ten_lop',
                'class.ma_lop'
            )
            ->get();
    }

    /**
     * Get student detail records.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getDetailRecords(string $masv): array
    {
        $get = static function (callable $callback): array {
            try {
                return $callback()->toArray();
            } catch (Exception $exception) {
                report($exception);

                return [];
            }
        };

        return [
            'sv' => $this->findStudentByMasv($masv),
            'enrollments' => $get(fn () => DB::table('table_center_sv_lophocphan AS e')
                ->leftJoin('table_center_lophocphan AS lhp', 'e.center_lhp_id', '=', 'lhp.id')
                ->leftJoin('table_center_program AS p', 'lhp.program_id', '=', 'p.id')
                ->where(DB::raw('e.masv COLLATE utf8mb4_unicode_ci'), $masv)
                ->select('e.*', 'lhp.ten_lop', 'lhp.ma_lop', 'lhp.trang_thai AS class_status', 'lhp.cau_hinh_truc_tiep', 'p.ten AS program_name', 'p.so_buoi_hoc AS planned_sessions')->get()),
            'registeredCourses' => $this->getRegisteredCoursesForStudentDetail($masv),
            'progress' => $get(fn () => DB::table('table_center_progress')->where(DB::raw('masv COLLATE utf8mb4_unicode_ci'), $masv)->get()),
            'quizAttempts' => $get(fn () => DB::table('table_center_quiz_attempt AS qa')->leftJoin('table_center_quiz AS q', 'qa.quiz_id', '=', 'q.id')->where(DB::raw('qa.masv COLLATE utf8mb4_unicode_ci'), $masv)->select('qa.*', 'q.title AS ten_quiz')->orderByDesc('qa.submitted_at')->limit(20)->get()),
            'examAttempts' => $get(fn () => DB::table('table_center_exam_attempt AS ea')->leftJoin('table_center_exam AS ex', 'ea.exam_id', '=', 'ex.id')->where(DB::raw('ea.masv COLLATE utf8mb4_unicode_ci'), $masv)->select('ea.*', 'ex.title AS ten_exam')->orderByDesc('ea.submitted_at')->limit(20)->get()),
            'hwSubmissions' => $get(fn () => DB::table('table_center_baitap_nop')->where(DB::raw('masv COLLATE utf8mb4_unicode_ci'), $masv)->orderByDesc('ngay_nop')->limit(20)->get()),
            'attendance' => $get(fn () => DB::table('table_center_diemdanh AS d')
                ->leftJoin('table_center_lophocphan AS lhp', 'd.center_lhp_id', '=', 'lhp.id')
                ->where(DB::raw('d.masv COLLATE utf8mb4_unicode_ci'), $masv)
                ->select(
                    'd.id',
                    'd.masv',
                    'd.center_lhp_id',
                    'd.ngay',
                    'd.trang_thai',
                    'd.ghi_chu',
                    'lhp.ten_lop',
                    'lhp.ma_lop'
                )
                ->orderByDesc('d.ngay')
                ->limit(30)
                ->get()),
        ];
    }

    /**
     * Load class sessions and student attendance in batches.
     *
     * @param string $masv
     * @param array $classIds
     *
     * @return array
     */
    public function getSessionProgressRecords(string $masv, array $classIds): array
    {
        $onlineQuery = DB::table('table_center_online_session')
            ->whereIn('center_lhp_id', $classIds)
            ->where(function ($query): void {
                $query->whereNull('trang_thai')->orWhereNotIn('trang_thai', ['cancelled', 'huy', 'da_huy']);
            });

        if (Schema::hasColumn('table_center_online_session', 'deleted_at')) {
            $onlineQuery->whereNull('deleted_at');
        }

        $online = $onlineQuery->get();
        $offline = DB::table('table_center_lich_day')
            ->whereIn('center_lhp_id', $classIds)
            ->where(function ($query): void {
                $query->whereNull('trang_thai')->orWhereNotIn('trang_thai', ['cancelled', 'huy', 'da_huy']);
            })
            ->get();
        $attendance = DB::table('table_center_diemdanh')
            ->where(DB::raw('masv COLLATE utf8mb4_unicode_ci'), $masv)
            ->whereIn('center_lhp_id', $classIds)
            ->get();
        $platforms = Schema::hasTable('table_center_classroom_config')
            ? DB::table('table_center_classroom_config')->whereIn('center_lhp_id', $classIds)
                ->orderBy('id')->get(['center_lhp_id', 'room_type'])->keyBy('center_lhp_id') : collect();
        $logs = collect();

        if (Schema::hasTable('table_center_online_attendance_log')) {
            $logQuery = DB::table('table_center_online_attendance_log')->where('masv', $masv)
                ->whereIn('center_lhp_id', $classIds)->whereIn('online_session_id', $online->pluck('id'));

            if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
                $logQuery->whereNull('deleted_at');
            }

            $logs = $logQuery->get()->groupBy('online_session_id');
        }

        $results = [];

        foreach ([
            'quiz' => ['table_center_quiz_attempt', 'table_center_quiz', 'quiz_id'],
            'center_exam' => ['table_center_exam_attempt', 'table_center_exam', 'exam_id'],
            'homework' => ['table_center_bai_tap_nop', 'table_center_bai_tap', 'bai_tap_id'],
        ] as $type => [$table, $contentTable, $foreignKey]) {
            $results[$type] = collect();

            if (!Schema::hasTable($table)) {
                continue;
            }

            $query = DB::table($table . ' AS result')->where('result.masv', $masv);

            if (Schema::hasColumn($table, 'center_lhp_id')) {
                $query->whereIn('result.center_lhp_id', $classIds)->select('result.*');
            } elseif (Schema::hasTable($contentTable) && Schema::hasColumn($contentTable, 'center_lhp_id')) {
                $query->join($contentTable . ' AS content', 'result.' . $foreignKey, '=', 'content.id')
                    ->whereIn('content.center_lhp_id', $classIds)->select('result.*', 'content.center_lhp_id');
            } else {
                continue;
            }

            $results[$type] = $query->orderByDesc('result.id')->get()->groupBy('center_lhp_id');
        }

        return compact('online', 'offline', 'attendance', 'platforms', 'logs', 'results');
    }

    /**
     * Get student progress percent in a program.
     *
     * @param string $masv
     * @param int $programId
     *
     * @return float
     */
    public function getProgressPercent(string $masv, int $programId): float
    {
        $total = DB::table('table_center_baigiang AS b')->join('table_center_program_hocphan AS ph', 'b.monhoc_id', '=', 'ph.id_hocphan')->where('ph.program_id', $programId)->where('b.is_active', true)->distinct()->count('b.id');

        if (0 === $total) {
            return 0;
        }
        $completed = DB::table('table_center_progress AS pr')->join('table_center_lophocphan AS l', 'pr.center_lhp_id', '=', 'l.id')->where('pr.masv', $masv)->where('l.program_id', $programId)->where('pr.completed', true)->distinct()->count('pr.content_id');

        return round(($completed / $total) * 100, 1);
    }

    /**
     * Get class options.
     *
     * @return Collection
     */
    public function getClassOptions(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->get(['id', 'ten_lop', 'ma_lop', 'program_id', 'trang_thai']);
    }

    /**
     * Get program options.
     *
     * @return Collection
     */
    public function getProgramOptions(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get(['id', 'ma AS ma_chuong_trinh', 'ten']);
    }

    /**
     * Get course options.
     *
     * @return Collection
     */
    public function getCourseOptions(): Collection
    {
        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get(['id', 'ma_khoa_hoc', 'ten']);
    }

    /**
     * Find student record by masv.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findStudentByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Find the student fields used by class selection controls.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findStudentSelectionByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->first(['masv', 'hodem', 'ten', 'email']);
    }

    /**
     * Get the classes a student has participated in.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentClassHistory(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
            ->leftJoin('table_center_program AS program', 'program.id', '=', 'class.program_id')
            ->where('enrollment.masv', $masv)
            ->select(
                'class.id',
                'class.ma_lop',
                'class.ten_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'enrollment.ngay_dang_ky',
                'enrollment.created_at AS enrollment_created_at',
                'enrollment.trang_thai AS enrollment_status',
                'course.ten AS course_name',
                'program.ten AS program_name'
            )
            ->orderByDesc('enrollment.ngay_dang_ky')
            ->orderByDesc('class.id')
            ->get();
    }

    /**
     * Get courses available for manual student registration.
     *
     * @return Collection
     */
    public function getAvailableRegistrationCourses(): Collection
    {
        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('ngay_ket_thuc')
                    ->orWhereDate('ngay_ket_thuc', '>=', now()->toDateString());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', ['da_ket_thuc', 'completed', 'cancelled', 'da_huy']);
            })
            ->orderBy('ten')
            ->get(['id', 'ma_khoa_hoc', 'ten', 'ngay_bat_dau', 'ngay_ket_thuc']);
    }

    /**
     * Get classes belonging to courses shown on the registration page.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    public function getClassesForRegistrationCourses(array $courseIds): Collection
    {
        if (empty($courseIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_program AS program', 'program.id', '=', 'class.program_id')
            ->whereIn('class.khoa_hoc_id', $courseIds)
            ->whereNull('class.deleted_at')
            ->select('class.id', 'class.khoa_hoc_id AS course_id', 'class.ma_lop', 'class.ten_lop', 'class.trang_thai', 'class.ngay_bat_dau', 'class.ngay_ket_thuc', 'program.ten AS program_name')
            ->orderBy('class.ngay_bat_dau')
            ->orderBy('class.ten_lop')
            ->get();
    }

    /**
     * Get valid course IDs for manual student registration.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function getValidRegistrationCourseIds(array $courseIds): array
    {
        $ids = array_values(array_unique(array_map('intval', $courseIds)));

        if (empty($ids)) {
            return [];
        }

        return $this->getAvailableRegistrationCourses()
            ->whereIn('id', $ids)
            ->pluck('id')
            ->map(static fn ($id): int => (int)$id)
            ->values()
            ->all();
    }

    /**
     * Get active course access IDs for a student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getActiveCourseAccessIds(string $masv): array
    {
        return DB::table('table_center_course_access AS access')
            ->join('table_center_leads AS lead', 'lead.id', '=', 'access.lead_id')
            ->where('lead.converted_to_masv', $masv)
            ->where('access.is_active', 1)
            ->pluck('access.khoa_hoc_id')
            ->map(static fn ($id): int => (int)$id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Get or create the converted lead linked to a student.
     *
     * @param object $student
     *
     * @return int
     */
    public function getOrCreateConvertedLeadId(object $student): int
    {
        $leadId = DB::table('table_center_leads')
            ->where('converted_to_masv', $student->masv)
            ->value('id');

        if ($leadId) {
            return (int)$leadId;
        }

        return (int)DB::table('table_center_leads')->insertGetId([
            'ho_ten' => trim((string)($student->hodem ?? '') . ' ' . (string)($student->ten ?? '')),
            'email' => $student->email ?? null,
            'phone' => $student->sdt_zalo_line ?? $student->dienthoai ?? null,
            'nguon' => 'system',
            'trang_thai' => 'converted',
            'converted_to_masv' => $student->masv,
            'converted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Grant a course to a converted student lead.
     *
     * @param int $leadId
     * @param int $courseId
     *
     * @return void
     */
    public function grantManualCourseAccess(int $leadId, int $courseId): void
    {
        $accessQuery = DB::table('table_center_course_access')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $courseId);

        if ($accessQuery->exists()) {
            $accessQuery->update([
                'granted_at' => now(),
                'is_active' => 1,
            ]);

            return;
        }

        DB::table('table_center_course_access')->insert([
            'lead_id' => $leadId,
            'khoa_hoc_id' => $courseId,
            'order_id' => null,
            'access_type' => 'manual',
            'granted_at' => now(),
            'is_active' => 1,
        ]);
    }

    /**
     * Determine whether a center class exists.
     *
     * @param int $classId
     *
     * @return bool
     */
    public function classExists(int $classId): bool
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->exists();
    }

    /**
     * Get existing student emails from a candidate list.
     *
     * @param array $emails
     *
     * @return array
     */
    public function getExistingEmails(array $emails): array
    {
        if (empty($emails)) {
            return [];
        }

        return DB::table('table_sinhvien')
            ->whereIn('email', array_unique($emails))
            ->pluck('email')
            ->mapWithKeys(static fn (string $email): array => [strtolower($email) => true])
            ->toArray();
    }

    /**
     * Get existing student phone identifiers from a candidate list.
     *
     * @param array $phones
     *
     * @return array
     */
    public function getExistingPhones(array $phones): array
    {
        if (empty($phones)) {
            return [];
        }

        return DB::table('table_sinhvien')
            ->where(function (Builder $query) use ($phones): void {
                $query->whereIn('dienthoai', array_unique($phones))
                    ->orWhereIn('sdt_zalo_line', array_unique($phones));
            })
            ->get(['dienthoai', 'sdt_zalo_line'])
            ->flatMap(static fn (object $student): array => array_filter([
                $student->dienthoai,
                $student->sdt_zalo_line,
            ]))
            ->mapWithKeys(static fn (string $phone): array => [$phone => true])
            ->toArray();
    }

    /**
     * Get existing student codes from a candidate list.
     *
     * @param array $masvs
     *
     * @return array
     */
    public function getExistingMasvs(array $masvs): array
    {
        if (empty($masvs)) {
            return [];
        }

        $cleanedMasvs = array_values(array_filter(array_map('trim', $masvs)));

        if (empty($cleanedMasvs)) {
            return [];
        }

        return DB::table('table_sinhvien')
            ->whereIn('masv', array_unique($cleanedMasvs))
            ->pluck('masv')
            ->mapWithKeys(static fn (string $masv): array => [mb_strtolower(trim($masv)) => true])
            ->toArray();
    }

    /**
     * Get students available in the class setup form.
     *
     * @param string|null $search
     * @param string $scope
     * @param string $period
     * @param int $offset
     * @param int $limit
     * @param array|null $assignedMasvs
     * @param array $excludedMasvs
     *
     * @return array
     */
    public function getClassSetupStudents(
        ?string $search,
        string $scope,
        string $period,
        int $offset,
        int $limit,
        ?array $assignedMasvs = null,
        array $excludedMasvs = []
    ): array {
        $query = DB::table('table_sinhvien AS student')
            ->where('student.is_center', 1)
            ->select(
                'student.masv',
                'student.hodem',
                'student.ten',
                'student.email',
                'student.dienthoai',
                'student.sdt_zalo_line',
                'student.created_at'
            );

        if (null !== $assignedMasvs) {
            empty($assignedMasvs)
                ? $query->whereRaw('1 = 0')
                : $query->whereIn('student.masv', $assignedMasvs);
        }

        if (!empty($excludedMasvs)) {
            $query->whereNotIn('student.masv', $excludedMasvs);
        }

        if ($search) {
            $like = '%' . $search . '%';
            $query->where(function (Builder $studentQuery) use ($like): void {
                $studentQuery->where('student.masv', 'LIKE', $like)
                    ->orWhereRaw("TRIM(CONCAT_WS(' ', NULLIF(TRIM(student.hodem), ''), NULLIF(TRIM(student.ten), ''))) LIKE ?", [$like])
                    ->orWhere('student.email', 'LIKE', $like)
                    ->orWhere('student.dienthoai', 'LIKE', $like)
                    ->orWhere('student.sdt_zalo_line', 'LIKE', $like);
            });
        }

        if ('unassigned' === $scope) {
            $query->whereNotExists(function (Builder $enrollmentQuery): void {
                $enrollmentQuery->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS enrollment')
                    ->whereColumn('enrollment.masv', 'student.masv')
                    ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            });
        }

        if ('today' === $period) {
            $query->whereDate('student.created_at', now()->toDateString());
        } elseif (in_array($period, ['7', '30'], true)) {
            $query->where('student.created_at', '>=', now()->subDays((int)$period)->startOfDay());
        }

        $students = $query->orderByDesc('student.created_at')
            ->orderBy('student.masv')
            ->offset($offset)
            ->limit($limit + 1)
            ->get();
        $hasMore = $students->count() > $limit;

        return [
            'students' => $students->take($limit)->values(),
            'has_more' => $hasMore,
        ];
    }

    /**
     * Create students and enroll them in a center class atomically.
     *
     * @param array $rows
     * @param int $classId
     *
     * @return int
     */
    public function importStudentsIntoClass(array $rows, int $classId): int
    {
        return DB::transaction(function () use ($rows, $classId): int {
            $courseId = DB::table('table_center_lophocphan AS class')
                ->join('table_center_khoa_hoc AS course', 'course.id', '=', 'class.khoa_hoc_id')
                ->where('class.id', $classId)
                ->whereNull('class.deleted_at')
                ->whereNull('course.deleted_at')
                ->value('class.khoa_hoc_id');
            $imported = 0;

            foreach ($rows as $row) {
                $masv = $this->createStudent($row);
                DB::table('table_center_sv_lophocphan')->updateOrInsert(
                    [
                        'center_lhp_id' => $classId,
                        'masv' => $masv,
                    ],
                    [
                        'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                        'ngay_dang_ky' => now(),
                        'updated_at' => now(),
                            'created_at' => now(),
                    ]
                );

                if ($courseId) {
                    $student = $this->findStudentByMasv($masv);

                    if ($student) {
                        $leadId = $this->getOrCreateConvertedLeadId($student);
                        $this->grantManualCourseAccess($leadId, (int)$courseId);
                    }
                }

                $imported++;
            }

            return $imported;
        });
    }

    /**
     * Generate unique student code (masv).
     *
     * @return string
     */
    public function generateNextMasv(): string
    {
        return DB::transaction(function () {
            $prefix = 'TT-' . date('Y') . '-';

            $lastStudent = DB::table('table_sinhvien')
                ->where('masv', 'LIKE', $prefix . '%')
                ->lockForUpdate()
                ->orderByDesc('masv')
                ->first();

            if ($lastStudent) {
                $lastNum = (int)substr($lastStudent->masv, strlen($prefix));
                $nextNum = $lastNum + 1;
            } else {
                $nextNum = 1;
            }

            $masv = $prefix . str_pad((string)$nextNum, 4, '0', STR_PAD_LEFT);

            while (DB::table('table_sinhvien')->where('masv', $masv)->exists()) {
                $nextNum++;
                $masv = $prefix . str_pad((string)$nextNum, 4, '0', STR_PAD_LEFT);
            }

            return $masv;
        });
    }

    /**
     * Create new student record in table_sinhvien.
     *
     * @param array $data
     *
     * @return string
     */
    public function createStudent(array $data): string
    {
        $masv = !empty($data['masv']) ? trim($data['masv']) : $this->generateNextMasv();

        $fullName = !empty($data['ho_ten'])
            ? trim($data['ho_ten'])
            : trim(($data['hodem'] ?? '') . ' ' . ($data['ten'] ?? ''));

        $parsedName = VietnameseNameHelper::parseFullName($fullName);
        $hodem = isset($data['hodem']) ? trim($data['hodem']) : $parsedName['hodem'];
        $ten = isset($data['ten']) ? trim($data['ten']) : $parsedName['ten'];

        $displayName = !empty($data['ten_hien_thi'])
            ? trim($data['ten_hien_thi'])
            : trim($masv . ' ' . $fullName);

        $gender = isset($data['gioitinh']) && '' !== trim((string)$data['gioitinh'])
            ? (in_array($data['gioitinh'], [1, '1', 'Nam'], true) ? 1 : 0)
            : 1;

        $country = !empty($data['quoc_gia']) ? trim($data['quoc_gia']) : 'Việt Nam';

        $insertData = [
            'masv' => $masv,
            'hodem' => $hodem,
            'ten' => $ten,
            'ten_hien_thi' => $displayName,
            'username' => $masv,
            'email' => trim($data['email']),
            'password' => Hash::make($data['password']),
            'dienthoai' => !empty($data['sdt_zalo_line']) ? trim($data['sdt_zalo_line']) : null,
            'sdt_zalo_line' => !empty($data['sdt_zalo_line']) ? trim($data['sdt_zalo_line']) : null,
            'link_facebook' => !empty($data['link_facebook']) ? trim($data['link_facebook']) : null,
            'link_qr_ket_ban' => !empty($data['link_qr_ket_ban']) ? trim($data['link_qr_ket_ban']) : null,
            'ngaysinh' => !empty($data['ngaysinh']) ? $data['ngaysinh'] : null,
            'gioitinh' => $gender,
            'quoc_gia' => $country,
            'thong_tin_ban_giao' => trim($data['thong_tin_ban_giao'] ?? ''),
            'trinh_do_dau_vao' => !empty($data['trinh_do_dau_vao']) ? trim($data['trinh_do_dau_vao']) : null,
            'is_center' => 1,
            'is_activated' => 1,
            'trangthai' => 1,
            'khoahoc_id' => 0,
            'lopsh_id' => 0,
            'nganh_id' => 0,
            'ctdt_id' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (!empty($data['avatar_base64'])) {
            $avatarPath = $this->saveAvatarFromBase64($masv, $data['avatar_base64']);

            if ($avatarPath) {
                if (Schema::hasColumn('table_sinhvien', 'anhthe')) {
                    $insertData['anhthe'] = $avatarPath;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar_url')) {
                    $insertData['avatar_url'] = $avatarPath;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar')) {
                    $insertData['avatar'] = $avatarPath;
                }
            }
        }

        try {
            DB::table('table_sinhvien')->insert($insertData);
        } catch (QueryException $e) {
            if ('23000' === (string)$e->getCode() || ($e->errorInfo[1] ?? null) === 1062) {
                $msg = $e->getMessage();

                if (str_contains($msg, 'masv') || str_contains($msg, 'idx_sv_masv_unique') || str_contains($msg, 'username')) {
                    throw ValidationException::withMessages([
                        'masv' => 'Mã học viên này vừa được tạo bởi một người dùng khác trên hệ thống. Vui lòng chọn mã khác.',
                    ]);
                }

                if (str_contains($msg, 'email')) {
                    throw ValidationException::withMessages([
                        'email' => 'Email này vừa được sử dụng bởi một học viên khác trên hệ thống.',
                    ]);
                }
            }

            throw $e;
        }

        return $masv;
    }

    /**
     * Update student record in table_sinhvien.
     *
     * @param string $masv
     * @param array $data
     *
     * @return bool
     */
    public function updateStudent(string $masv, array $data): bool
    {
        $fullName = !empty($data['ho_ten'])
            ? trim($data['ho_ten'])
            : trim(($data['hodem'] ?? '') . ' ' . ($data['ten'] ?? ''));

        $parsedName = VietnameseNameHelper::parseFullName($fullName);
        $hodem = isset($data['hodem']) ? trim($data['hodem']) : $parsedName['hodem'];
        $ten = isset($data['ten']) ? trim($data['ten']) : $parsedName['ten'];

        $displayName = !empty($data['ten_hien_thi'])
            ? trim($data['ten_hien_thi'])
            : trim($masv . ' ' . $fullName);

        $updateData = [
            'hodem' => $hodem,
            'ten' => $ten,
            'ten_hien_thi' => $displayName,
            'email' => trim($data['email']),
            'dienthoai' => !empty($data['sdt_zalo_line']) ? trim($data['sdt_zalo_line']) : null,
            'sdt_zalo_line' => !empty($data['sdt_zalo_line']) ? trim($data['sdt_zalo_line']) : null,
            'link_facebook' => !empty($data['link_facebook']) ? trim($data['link_facebook']) : null,
            'link_qr_ket_ban' => !empty($data['link_qr_ket_ban']) ? trim($data['link_qr_ket_ban']) : null,
            'thong_tin_ban_giao' => trim($data['thong_tin_ban_giao'] ?? ''),
            'trinh_do_dau_vao' => !empty($data['trinh_do_dau_vao']) ? trim($data['trinh_do_dau_vao']) : null,
            'updated_at' => now(),
        ];

        if (isset($data['gioitinh']) && '' !== trim((string)$data['gioitinh'])) {
            $updateData['gioitinh'] = in_array($data['gioitinh'], [1, '1', 'Nam'], true) ? 1 : 0;
        }

        if (!empty($data['quoc_gia'])) {
            $updateData['quoc_gia'] = trim($data['quoc_gia']);
        }

        if (!empty($data['ngaysinh'])) {
            $updateData['ngaysinh'] = $data['ngaysinh'];
        }

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        if (!empty($data['avatar_base64'])) {
            $avatarPath = $this->saveAvatarFromBase64($masv, $data['avatar_base64']);

            if ($avatarPath) {
                if (Schema::hasColumn('table_sinhvien', 'anhthe')) {
                    $updateData['anhthe'] = $avatarPath;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar_url')) {
                    $updateData['avatar_url'] = $avatarPath;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar')) {
                    $updateData['avatar'] = $avatarPath;
                }
            }
        }

        try {
            DB::table('table_sinhvien')->where('masv', $masv)->update($updateData);
        } catch (QueryException $e) {
            if ('23000' === (string)$e->getCode() || ($e->errorInfo[1] ?? null) === 1062) {
                $msg = $e->getMessage();

                if (str_contains($msg, 'email')) {
                    throw ValidationException::withMessages([
                        'email' => 'Email này vừa được sử dụng bởi một học viên khác trên hệ thống.',
                    ]);
                }
            }

            throw $e;
        }

        return true;
    }

    /**
     * Toggle student status (active/disabled).
     *
     * @param string $masv
     *
     * @return bool
     */
    public function toggleStudentStatus(string $masv): bool
    {
        $student = $this->findStudentByMasv($masv);

        if (!$student) {
            return false;
        }

        $newStatus = (1 == ($student->is_activated ?? 1)) ? 0 : 1;

        DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->update([
                'is_activated' => $newStatus,
                'trangthai' => $newStatus,
                'updated_at' => now(),
            ]);

        return true;
    }

    /**
     * Delete student center enrollments and record.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function deleteStudent(string $masv): bool
    {
        DB::table('table_center_sv_lophocphan')->where('masv', $masv)->delete();
        DB::table('table_center_mentor_assignment')->where('masv', $masv)->delete();
        DB::table('table_sinhvien')->where('masv', $masv)->delete();

        return true;
    }

    /**
     * Get paginated student list by class/program/search and mentor scope.
     *
     * @param int|null $lhpId
     * @param int|null $programId
     * @param int|null $courseId
     * @param string|null $search
     * @param string|null $accountStatus
     * @param string|null $scoreSort
     * @param array|null $assignedMasvs
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedList(?int $lhpId = null, ?int $programId = null, ?int $courseId = null, ?string $search = null, ?string $accountStatus = null, ?string $scoreSort = null, ?array $assignedMasvs = null, int $perPage = 20): LengthAwarePaginator
    {
        $query = DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_sinhvien AS s', 'sv.masv', '=', 's.masv')
            ->leftJoin('table_center_lophocphan AS lhp', 'sv.center_lhp_id', '=', 'lhp.id')
            ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->select(
                's.masv',
                's.hodem',
                's.ten',
                's.ten_hien_thi',
                's.email',
                's.dienthoai',
                's.sdt_zalo_line',
                's.anhthe',
                's.avatar_url',
                's.quoc_gia',
                's.is_activated',
                'sv.center_lhp_id',
                'sv.trang_thai',
                'sv.diem_cuoi_ky',
                'sv.diem_cuoi_ky AS diem_tb',
                'sv.ngay_dang_ky',
                'lhp.ten_lop',
                'lhp.ma_lop',
                'lhp.program_id'
            );

        if ($lhpId) {
            $query->where('sv.center_lhp_id', $lhpId);
        }

        if ($programId) {
            $query->where('lhp.program_id', $programId);
        }

        if ($courseId) {
            $query->where('lhp.khoa_hoc_id', $courseId);
        }

        if ('active' === $accountStatus) {
            $query->where(function (Builder $statusQuery): void {
                $statusQuery->where('s.is_activated', 1)
                    ->orWhereNull('s.is_activated');
            });
        }

        if ('inactive' === $accountStatus) {
            $query->where('s.is_activated', 0);
        }

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('s.masv', 'LIKE', "%{$search}%")
                  ->orWhereRaw("TRIM(CONCAT_WS(' ', NULLIF(TRIM(s.hodem), ''), NULLIF(TRIM(s.ten), ''))) LIKE ?", ["%{$search}%"])
                  ->orWhere('s.ten', 'LIKE', "%{$search}%")
                  ->orWhere('s.hodem', 'LIKE', "%{$search}%")
                  ->orWhere('s.ten_hien_thi', 'LIKE', "%{$search}%")
                  ->orWhere('s.email', 'LIKE', "%{$search}%")
                  ->orWhere('s.dienthoai', 'LIKE', "%{$search}%");
            });
        }

        if (null !== $assignedMasvs) {
            empty($assignedMasvs)
                ? $query->whereRaw('1 = 0')
                : $query->whereIn('s.masv', $assignedMasvs);
        }

        if (in_array($scoreSort, ['name_asc', 'name_desc'], true)) {
            $direction = 'name_asc' === $scoreSort ? 'asc' : 'desc';
            $query->orderByRaw("COALESCE(NULLIF(TRIM(s.ten), ''), NULLIF(TRIM(s.hodem), ''), s.masv) {$direction}")
                ->orderBy('s.hodem', $direction);
        } elseif (in_array($scoreSort, ['score_desc', 'score_asc'], true)) {
            $direction = 'score_desc' === $scoreSort ? 'desc' : 'asc';
            $query->orderByRaw('sv.diem_cuoi_ky IS NULL')
                ->orderBy('sv.diem_cuoi_ky', $direction);
        }

        return $query->orderBy('s.masv')->paginate($perPage)->appends(request()->query());
    }

    /**
     * Get paginated unique student list with aggregated stats and mentor scope.
     *
     * @param string|null $search
     * @param string|null $classStatus
     * @param string|null $accountStatus
     * @param string|null $scoreSort
     * @param int|null $programId
     * @param int|null $courseId
     * @param array|null $assignedMasvs
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedUniqueStudents(?string $search = null, ?string $classStatus = null, ?string $accountStatus = null, ?string $scoreSort = null, ?int $programId = null, ?int $courseId = null, ?array $assignedMasvs = null, int $perPage = 20): LengthAwarePaginator
    {
        $query = DB::table('table_sinhvien AS s')
            ->where('s.is_center', 1)
            ->leftJoin('table_center_sv_lophocphan AS sv', function (JoinClause $join): void {
                $join->on('s.masv', '=', 'sv.masv')
                    ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            })
            ->select(
                's.masv',
                's.hodem',
                's.ten',
                's.ten_hien_thi',
                's.email',
                's.dienthoai',
                's.sdt_zalo_line',
                's.link_facebook',
                's.link_qr_ket_ban',
                's.quoc_gia',
                's.thong_tin_ban_giao',
                's.trinh_do_dau_vao',
                's.gioitinh',
                's.is_activated',
                's.anhthe',
                's.avatar_url',
                DB::raw('COUNT(sv.center_lhp_id) as lop_count'),
                DB::raw('AVG(sv.diem_cuoi_ky) as diem_tb')
            )
            ->groupBy(
                's.masv',
                's.hodem',
                's.ten',
                's.ten_hien_thi',
                's.email',
                's.dienthoai',
                's.sdt_zalo_line',
                's.link_facebook',
                's.link_qr_ket_ban',
                's.quoc_gia',
                's.thong_tin_ban_giao',
                's.trinh_do_dau_vao',
                's.gioitinh',
                's.is_activated',
                's.anhthe',
                's.avatar_url'
            );

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('s.masv', 'LIKE', "%{$search}%")
                  ->orWhereRaw("TRIM(CONCAT_WS(' ', NULLIF(TRIM(s.hodem), ''), NULLIF(TRIM(s.ten), ''))) LIKE ?", ["%{$search}%"])
                  ->orWhere('s.ten', 'LIKE', "%{$search}%")
                  ->orWhere('s.hodem', 'LIKE', "%{$search}%")
                  ->orWhere('s.ten_hien_thi', 'LIKE', "%{$search}%")
                  ->orWhere('s.email', 'LIKE', "%{$search}%")
                  ->orWhere('s.dienthoai', 'LIKE', "%{$search}%");
            });
        }

        if ('assigned' === $classStatus) {
            $query->whereExists(function (Builder $subQuery): void {
                $subQuery->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS assigned_enrollment')
                    ->whereColumn('assigned_enrollment.masv', 's.masv')
                    ->where('assigned_enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            });
        }

        if ('unassigned' === $classStatus) {
            $query->whereNotExists(function (Builder $subQuery): void {
                $subQuery->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS assigned_enrollment')
                    ->whereColumn('assigned_enrollment.masv', 's.masv')
                    ->where('assigned_enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            });
        }

        if ($programId) {
            $query->where(function (Builder $programQuery) use ($programId): void {
                $programQuery->whereExists(function (Builder $enrollmentQuery) use ($programId): void {
                    $enrollmentQuery->selectRaw('1')
                        ->from('table_center_sv_lophocphan AS program_enrollment')
                        ->join('table_center_lophocphan AS program_class', 'program_class.id', '=', 'program_enrollment.center_lhp_id')
                        ->whereColumn('program_enrollment.masv', 's.masv')
                        ->where('program_enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                        ->whereNull('program_class.deleted_at')
                        ->where(function (Builder $classProgramQuery) use ($programId): void {
                            $classProgramQuery->where('program_class.program_id', $programId)
                                ->orWhereExists(function (Builder $courseProgramQuery) use ($programId): void {
                                    $courseProgramQuery->selectRaw('1')
                                        ->from('table_center_khoa_hoc_program AS enrollment_course_program')
                                        ->whereColumn('enrollment_course_program.khoa_hoc_id', 'program_class.khoa_hoc_id')
                                        ->where('enrollment_course_program.program_id', $programId);
                                });
                        });
                })->orWhereExists(function (Builder $accessQuery) use ($programId): void {
                    $accessQuery->selectRaw('1')
                        ->from('table_center_course_access AS program_access')
                        ->join('table_center_leads AS program_lead', 'program_lead.id', '=', 'program_access.lead_id')
                        ->join('table_center_khoa_hoc_program AS access_course_program', 'access_course_program.khoa_hoc_id', '=', 'program_access.khoa_hoc_id')
                        ->whereColumn('program_lead.converted_to_masv', 's.masv')
                        ->where('program_access.is_active', 1)
                        ->where('access_course_program.program_id', $programId);
                });
            });
        }

        if ($courseId) {
            $query->where(function (Builder $courseQuery) use ($courseId): void {
                $courseQuery->whereExists(function (Builder $enrollmentQuery) use ($courseId): void {
                    $enrollmentQuery->selectRaw('1')
                        ->from('table_center_sv_lophocphan AS course_enrollment')
                        ->join('table_center_lophocphan AS enrolled_class', 'enrolled_class.id', '=', 'course_enrollment.center_lhp_id')
                        ->whereColumn('course_enrollment.masv', 's.masv')
                        ->where('course_enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                        ->where('enrolled_class.khoa_hoc_id', $courseId)
                        ->whereNull('enrolled_class.deleted_at');
                })->orWhereExists(function (Builder $accessQuery) use ($courseId): void {
                    $accessQuery->selectRaw('1')
                        ->from('table_center_course_access AS filtered_access')
                        ->join('table_center_leads AS filtered_lead', 'filtered_lead.id', '=', 'filtered_access.lead_id')
                        ->whereColumn('filtered_lead.converted_to_masv', 's.masv')
                        ->where('filtered_access.khoa_hoc_id', $courseId)
                        ->where('filtered_access.is_active', 1);
                });
            });
        }

        if ('active' === $accountStatus) {
            $query->where(function (Builder $statusQuery): void {
                $statusQuery->where('s.is_activated', 1)
                    ->orWhereNull('s.is_activated');
            });
        }

        if ('inactive' === $accountStatus) {
            $query->where('s.is_activated', 0);
        }

        if (null !== $assignedMasvs) {
            empty($assignedMasvs)
            ? $query->whereRaw('1 = 0')
            : $query->whereIn('s.masv', $assignedMasvs);
        }

        if (in_array($scoreSort, ['name_asc', 'name_desc'], true)) {
            $direction = 'name_asc' === $scoreSort ? 'asc' : 'desc';
            $query->orderByRaw("COALESCE(NULLIF(TRIM(s.ten), ''), NULLIF(TRIM(s.hodem), ''), s.masv) {$direction}")
                ->orderBy('s.hodem', $direction);
        } elseif (in_array($scoreSort, ['score_desc', 'score_asc'], true)) {
            $direction = 'score_desc' === $scoreSort ? 'desc' : 'asc';
            $query->orderByRaw('AVG(sv.diem_cuoi_ky) IS NULL')
                ->orderByRaw("AVG(sv.diem_cuoi_ky) {$direction}");
        }

        return $query->orderBy('s.masv')->paginate($perPage)->appends(request()->query());
    }

    /**
     * Get accurate student counts (total and activated).
     *
     * @param int|null $lhpId
     * @param int|null $programId
     * @param string|null $search
     * @param array|null $assignedMasvs
     *
     * @return array
     */
    public function getStudentCounts(?int $lhpId = null, ?int $programId = null, ?string $search = null, ?array $assignedMasvs = null): array
    {
        $query = DB::table('table_sinhvien AS s')
            ->where('s.is_center', 1);

        if ($lhpId || $programId) {
            $query->join('table_center_sv_lophocphan AS sv', function (JoinClause $join): void {
                $join->on('s.masv', '=', 'sv.masv')
                    ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            });
        }

        if ($lhpId) {
            $query->where('sv.center_lhp_id', $lhpId);
        }

        if ($programId) {
            $lhpIds = DB::table('table_center_lophocphan')->where('program_id', $programId)->pluck('id')->toArray();
            $query->whereIn('sv.center_lhp_id', $lhpIds ?: [0]);
        }

        if ($search) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('s.masv', 'LIKE', "%{$search}%")
                  ->orWhereRaw("TRIM(CONCAT_WS(' ', NULLIF(TRIM(s.hodem), ''), NULLIF(TRIM(s.ten), ''))) LIKE ?", ["%{$search}%"])
                  ->orWhere('s.ten', 'LIKE', "%{$search}%")
                  ->orWhere('s.hodem', 'LIKE', "%{$search}%")
                  ->orWhere('s.ten_hien_thi', 'LIKE', "%{$search}%")
                  ->orWhere('s.email', 'LIKE', "%{$search}%")
                  ->orWhere('s.dienthoai', 'LIKE', "%{$search}%");
            });
        }

        if (null !== $assignedMasvs) {
            empty($assignedMasvs)
                ? $query->whereRaw('1 = 0')
                : $query->whereIn('s.masv', $assignedMasvs);
        }

        $total = (clone $query)->distinct('s.masv')->count('s.masv');
        $activated = (clone $query)->where(function (Builder $b) {
            $b->where('s.is_activated', 1)
              ->orWhereNull('s.is_activated');
        })->distinct('s.masv')->count('s.masv');

        $enrolledQuery = clone $query;

        if (!$lhpId && !$programId) {
            $enrolledQuery->join('table_center_sv_lophocphan AS sv_enr', function (JoinClause $join): void {
                $join->on('s.masv', '=', 'sv_enr.masv')
                    ->where('sv_enr.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE);
            });
        }

        $enrolled = $enrolledQuery->distinct('s.masv')->count('s.masv');
        $disabled = max(0, $total - $activated);

        return [
            'totalCount' => $total,
            'activatedCount' => $activated,
            'enrolledCount' => $enrolled,
            'disabledCount' => $disabled,
        ];
    }

    /**
     * Get enrolled courses data for student profile.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getEnrolledCoursesForProfile(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'sv.center_lhp_id', '=', 'lhp.id')
            ->leftJoin('table_center_program AS p', 'lhp.program_id', '=', 'p.id')
            ->where('sv.masv', $masv)
            ->where('sv.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNull('lhp.deleted_at')
            ->select('lhp.id AS class_id', 'lhp.khoa_hoc_id AS course_id', 'lhp.ten_lop', 'lhp.ma_lop', 'lhp.trang_thai AS class_status', 'p.id AS program_id', 'p.ma AS program_code', 'p.ten AS program_name', 'sv.trang_thai')
            ->get();
    }

    /**
     * Get registered courses from student course access records.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getRegisteredCoursesForProfile(string $masv): Collection
    {
        return DB::table('table_center_course_access AS access')
            ->join('table_center_leads AS lead', 'lead.id', '=', 'access.lead_id')
            ->join('table_center_khoa_hoc AS course', 'course.id', '=', 'access.khoa_hoc_id')
            ->where('lead.converted_to_masv', $masv)
            ->whereNull('course.deleted_at')
            ->select('access.id AS access_id', 'access.khoa_hoc_id AS course_id', 'access.is_active', 'access.access_type', 'access.granted_at', 'course.ma_khoa_hoc AS course_code', 'course.ten AS course_name', 'course.program_id AS course_program_ids')
            ->orderByDesc('access.is_active')
            ->orderByDesc('access.id')
            ->get()
            ->unique('course_id')
            ->values();
    }

    /**
     * Get program links for courses.
     *
     * @param array $courseIds
     *
     * @return Collection
     */
    public function getProgramsForProfileCourses(array $courseIds): Collection
    {
        if (empty($courseIds)) {
            return collect();
        }

        return DB::table('table_center_khoa_hoc_program AS course_program')
            ->join('table_center_program AS program', 'program.id', '=', 'course_program.program_id')
            ->whereIn('course_program.khoa_hoc_id', $courseIds)
            ->select('course_program.khoa_hoc_id AS course_id', 'program.id', 'program.ma AS code', 'program.ten AS name')
            ->orderBy('course_program.thu_tu')
            ->get();
    }

    /**
     * Get pending class assignment course IDs for student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getPendingAssignmentCourseIds(string $masv): array
    {
        return DB::table('table_center_class_assignment_requests')
            ->where('masv', $masv)
            ->where('trang_thai', CenterClassAssignmentConstants::REQUEST_STATUS_PENDING)
            ->pluck('khoa_hoc_id')
            ->map(static fn ($id): int => (int)$id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Get registered courses with assigned classes and assignment requests for student detail.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getRegisteredCoursesForStudentDetail(string $masv): Collection
    {
        $leadIds = DB::table('table_center_leads')
            ->where('converted_to_masv', $masv)
            ->pluck('id')
            ->all();

        $accessCourses = collect();

        if (!empty($leadIds)) {
            $accessCourses = DB::table('table_center_course_access AS ca')
                ->join('table_center_khoa_hoc AS k', 'k.id', '=', 'ca.khoa_hoc_id')
                ->leftJoin('table_center_program AS p', 'p.id', '=', 'k.program_id')
                ->whereIn('ca.lead_id', $leadIds)
                ->where('ca.is_active', 1)
                ->where(function ($q) {
                    $q->whereNull('ca.expires_at')
                        ->orWhere('ca.expires_at', '>', now());
                })
                ->whereNull('k.deleted_at')
                ->select(
                    'ca.id AS access_id',
                    'ca.khoa_hoc_id AS course_id',
                    'ca.access_type',
                    'ca.granted_at',
                    'ca.expires_at',
                    'ca.is_active',
                    'k.ma_khoa_hoc AS course_code',
                    'k.ten AS course_name',
                    'k.thumbnail AS course_thumbnail',
                    'k.thumbnail_url AS course_thumbnail_url',
                    DB::raw("COALESCE(NULLIF(p.thumbnail, ''), (SELECT p2.thumbnail FROM table_center_program p2 JOIN table_center_khoa_hoc_program kp2 ON p2.id = kp2.program_id WHERE kp2.khoa_hoc_id = k.id AND p2.thumbnail IS NOT NULL AND p2.thumbnail != '' LIMIT 1)) AS program_thumbnail"),
                    'k.trang_thai AS course_status',
                    'k.program_id',
                    DB::raw('COALESCE(p.ten, (SELECT p3.ten FROM table_center_program p3 JOIN table_center_khoa_hoc_program kp3 ON p3.id = kp3.program_id WHERE kp3.khoa_hoc_id = k.id ORDER BY kp3.thu_tu LIMIT 1)) AS program_name')
                )
                ->orderByDesc('ca.id')
                ->get();
        }

        $enrolledClassCourses = DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->join('table_center_khoa_hoc AS k', 'k.id', '=', 'lhp.khoa_hoc_id')
            ->leftJoin('table_center_program AS p', 'p.id', '=', 'k.program_id')
            ->where('sv.masv', $masv)
            ->where('sv.trang_thai', 0)
            ->whereNull('lhp.deleted_at')
            ->whereNull('k.deleted_at')
            ->select(
                DB::raw('NULL AS access_id'),
                'k.id AS course_id',
                DB::raw("'class_enrollment' AS access_type"),
                'sv.ngay_dang_ky AS granted_at',
                DB::raw('NULL AS expires_at'),
                DB::raw('1 AS is_active'),
                'k.ma_khoa_hoc AS course_code',
                'k.ten AS course_name',
                'k.thumbnail AS course_thumbnail',
                'k.thumbnail_url AS course_thumbnail_url',
                DB::raw("COALESCE(NULLIF(p.thumbnail, ''), (SELECT p2.thumbnail FROM table_center_program p2 JOIN table_center_khoa_hoc_program kp2 ON p2.id = kp2.program_id WHERE kp2.khoa_hoc_id = k.id AND p2.thumbnail IS NOT NULL AND p2.thumbnail != '' LIMIT 1)) AS program_thumbnail"),
                'k.trang_thai AS course_status',
                'k.program_id',
                DB::raw('COALESCE(p.ten, (SELECT p3.ten FROM table_center_program p3 JOIN table_center_khoa_hoc_program kp3 ON p3.id = kp3.program_id WHERE kp3.khoa_hoc_id = k.id ORDER BY kp3.thu_tu LIMIT 1)) AS program_name')
            )
            ->get();

        $courses = $accessCourses->merge($enrolledClassCourses)->unique('course_id')->values();

        if ($courses->isEmpty()) {
            return collect();
        }

        $courseIds = $courses->pluck('course_id')->map(static fn ($id): int => (int)$id)->all();

        $assignedClasses = DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('sv.masv', $masv)
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->whereNull('lhp.deleted_at')
            ->where('sv.trang_thai', 0)
            ->select(
                'sv.id AS enrollment_id',
                'sv.center_lhp_id AS class_id',
                'sv.ngay_dang_ky',
                'sv.trang_thai AS enrollment_status',
                'lhp.khoa_hoc_id AS course_id',
                'lhp.ma_lop AS class_code',
                'lhp.ten_lop AS class_name',
                'lhp.trang_thai AS class_status'
            )
            ->orderByDesc('sv.id')
            ->get()
            ->groupBy('course_id');

        $assignmentRequests = collect();

        if (Schema::hasTable('table_center_class_assignment_requests')) {
            $assignmentRequests = DB::table('table_center_class_assignment_requests')
                ->where('masv', $masv)
                ->whereIn('khoa_hoc_id', $courseIds)
                ->select(
                    'id AS request_id',
                    'khoa_hoc_id AS course_id',
                    'trang_thai AS request_status',
                    'created_at AS requested_at',
                    'note'
                )
                ->orderByDesc('id')
                ->get()
                ->groupBy('course_id');
        }

        return $courses->map(function ($course) use ($assignedClasses, $assignmentRequests) {
            $courseId = (int)$course->course_id;
            $course->assigned_classes = $assignedClasses->get($courseId, collect())->values();
            $course->assignment_requests = $assignmentRequests->get($courseId, collect())->values();

            return $course;
        });
    }

    /**
     * Get profile activity counts for student.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getProfileActivityCounts(string $masv): array
    {
        $enrolledCount = DB::table('table_center_sv_lophocphan')->where('masv', $masv)->where('trang_thai', 0)->count();
        $completedLessons = DB::table('table_center_progress')->where('masv', $masv)->where('content_type', 'lesson')->where('completed', 1)->count();
        $quizAttempts = DB::table('table_center_quiz_attempt')->where('masv', $masv)->count();

        return compact('enrolledCount', 'completedLessons', 'quizAttempts');
    }

    /**
     * Get the student rows consumed by the Center CSV export.
     *
     * @param int|null $classId
     * @param array|null $assignedMasvs
     * @param string|null $dateFrom
     * @param string|null $dateTo
     *
     * @return Collection
     */
    public function getStudentsForExport(?int $classId = null, ?array $assignedMasvs = null, ?string $dateFrom = null, ?string $dateTo = null): Collection
    {
        if (null !== $assignedMasvs && empty($assignedMasvs)) {
            return collect();
        }

        $query = DB::table('table_center_sv_lophocphan AS svl')
            ->join('table_sinhvien AS sv', DB::raw('svl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->leftJoin('table_center_lophocphan AS lhp', 'svl.center_lhp_id', '=', 'lhp.id')
            ->leftJoin('table_hocphan AS hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->select(
                'sv.masv',
                'sv.hodem',
                'sv.ten',
                'sv.email',
                'lhp.ten_lop',
                'hp.tenhocphan',
                DB::raw('COALESCE(svl.ngay_dang_ky, svl.created_at) AS ngay_dang_ky'),
                DB::raw("(SELECT COUNT(*) FROM table_center_progress WHERE masv COLLATE utf8mb4_unicode_ci=sv.masv COLLATE utf8mb4_unicode_ci AND content_type='lesson' AND completed=1) AS lessons_done"),
                DB::raw("(SELECT MAX(score) FROM table_center_quiz_attempt WHERE masv COLLATE utf8mb4_unicode_ci=sv.masv COLLATE utf8mb4_unicode_ci AND status='submitted') AS best_quiz"),
                'svl.diem_cuoi_ky'
            )
            ->where('svl.trang_thai', 0);

        if ($classId) {
            $query->where('svl.center_lhp_id', $classId);
        }

        if ($dateFrom) {
            $query->whereDate(DB::raw('COALESCE(svl.ngay_dang_ky, svl.created_at)'), '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate(DB::raw('COALESCE(svl.ngay_dang_ky, svl.created_at)'), '<=', $dateTo);
        }

        if (null !== $assignedMasvs) {
            $query->whereIn('sv.masv', $assignedMasvs);
        }

        return $query->orderBy('sv.masv')->get();
    }

    /**
     * Update student avatar path.
     *
     * @param string $masv
     * @param string $avatarPath
     *
     * @return int
     */
    public function updateStudentAvatar(string $masv, string $avatarPath): int
    {
        $data = [];

        if (Schema::hasColumn('table_sinhvien', 'avatar_url')) {
            $data['avatar_url'] = $avatarPath;
        }

        if (Schema::hasColumn('table_sinhvien', 'anhthe')) {
            $data['anhthe'] = $avatarPath;
        }

        if (Schema::hasColumn('table_sinhvien', 'avatar')) {
            $data['avatar'] = $avatarPath;
        }

        if (empty($data)) {
            return 0;
        }

        return DB::table('table_sinhvien')->where('masv', $masv)->update($data);
    }

    /**
     * Update fields that students are allowed to change in their own profile.
     *
     * @param string $masv
     * @param array $data
     *
     * @return int
     */
    public function updateSelfProfile(string $masv, array $data): int
    {
        $allowedFields = [
            'hodem',
            'ten',
            'ten_hien_thi',
            'email',
            'dienthoai',
            'sdt_zalo_line',
            'ngaysinh',
            'diachi',
            'gioitinh',
            'quoc_gia',
            'link_facebook',
            'link_qr_ket_ban',
            'password',
        ];
        $updateData = [];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data) && Schema::hasColumn('table_sinhvien', $field)) {
                $updateData[$field] = $data[$field];
            }
        }

        if (Schema::hasColumn('table_sinhvien', 'updated_at')) {
            $updateData['updated_at'] = now();
        }

        if (empty($updateData)) {
            return 0;
        }

        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->update($updateData);
    }

    /**
     * Find lead by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findLeadByEmail(string $email)
    {
        return DB::table('table_center_leads')->where('email', $email)->first();
    }

    /**
     * Find lead by phone.
     *
     * @param string $phone
     *
     * @return object|null
     */
    public function findLeadByPhone(string $phone)
    {
        return DB::table('table_center_leads')->where('phone', $phone)->first();
    }

    /**
     * Update lead status to converted.
     *
     * @param int $leadId
     * @param string $masv
     *
     * @return void
     */
    public function updateLeadConversion(int $leadId, string $masv): void
    {
        DB::table('table_center_leads')->where('id', $leadId)->update([
            'trang_thai' => 'converted',
            'converted_to_masv' => $masv,
            'converted_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Insert a new converted lead.
     *
     * @param array $data
     * @param string $masv
     *
     * @return void
     */
    public function insertConvertedLead(array $data, string $masv): void
    {
        DB::table('table_center_leads')->insert([
            'ho_ten' => !empty($data['ho_ten']) ? trim($data['ho_ten']) : trim(($data['hodem'] ?? '') . ' ' . ($data['ten'] ?? '')),
            'email' => trim($data['email']),
            'phone' => trim($data['sdt_zalo_line'] ?? ''),
            'nguon' => 'system',
            'trang_thai' => 'converted',
            'converted_to_masv' => $masv,
            'converted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update or insert center learning progress for a student.
     *
     * @param array $data
     *
     * @return void
     */
    public function markProgress(array $data): void
    {
        $values = [
            'center_lhp_id' => !empty($data['center_lhp_id']) ? (int)$data['center_lhp_id'] : null,
            'completed' => 1,
            'updated_at' => now(),
        ];

        DB::table('table_center_progress')->updateOrInsert(
            [
                'masv' => $data['masv'],
                'content_type' => $data['content_type'],
                'content_id' => (int)$data['item_id'],
            ],
            $values
        );
    }

    /**
     * Save base64 cropped avatar image to disk.
     *
     * @param string $masv
     * @param string $base64
     *
     * @return string|null
     */
    private function saveAvatarFromBase64(string $masv, string $base64): ?string
    {
        if (empty($base64) || !preg_match('#^data:(image/(?:jpeg|png|gif|webp));base64,(.+)$#s', $base64, $matches)) {
            return null;
        }

        try {
            $decoded = base64_decode(str_replace(' ', '+', $matches[2]), true);
            $imageInfo = false !== $decoded ? getimagesizefromstring($decoded) : false;

            if (false === $imageInfo || ($imageInfo['mime'] ?? '') !== $matches[1]) {
                return null;
            }

            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];
            $extension = $extensions[$matches[1]] ?? null;

            if (null === $extension) {
                return null;
            }
            $fileName = preg_replace('/[^a-zA-Z0-9]/', '', $masv) . '_' . uniqid() . '.' . $extension;
            $path = 'center/students/avatars/' . $fileName;
            $r2Url = trim((string)config('filesystems.disks.r2.url'));

            if ('' !== $r2Url) {
                try {
                    Storage::disk('r2')->put($path, $decoded, 'public');

                    return rtrim($r2Url, '/') . '/' . $path;
                } catch (Exception $exception) {
                    Log::warning('Student avatar R2 upload failed: ' . $exception->getMessage());
                }
            }

            Storage::disk('public')->put($path, $decoded);

            return '/storage/' . $path;
        } catch (Exception $exception) {
            Log::error('Student avatar upload failed: ' . $exception->getMessage());

            throw new RuntimeException('Không thể tải ảnh đại diện học viên lên hệ thống.', 0, $exception);
        }
    }
}
