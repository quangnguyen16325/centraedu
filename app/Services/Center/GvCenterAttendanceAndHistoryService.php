<?php

namespace App\Services\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterAttendanceConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Exports\CenterAttendanceExport;
use App\Repository\Center\CenterAttendanceRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterReservationRepository;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Repository\Center\GvCenterRepository;
use App\Repository\Center\TeacherLeaveRepository;
use App\Services\BbbService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class GvCenterAttendanceAndHistoryService
{
    public function __construct(
        private readonly CenterAttendanceRepository $attendanceRepository,
        private readonly GvCenterAttendanceScheduleService $attendanceScheduleService,
        private readonly BbbService $bbbService,
        private readonly ClassroomRecordingAccessService $classroomRecordingAccessService,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly GvCenterRepository $repository,
        private readonly CenterReservationRepository $reservationRepository,
        private readonly TeacherLeaveRepository $teacherLeaveRepository,
        private readonly CenterTeacherOnlineSessionFormatterService $teacherOnlineSessionFormatterService
    ) {
    }

    /**
     * Get teaching history view data for a teacher.
     *
     * @param object|null $gv
     * @param array|null $requestFilters
     *
     * @return array
     */
    public function getHistoryViewData(object|null $gv, ?array $requestFilters = null): array
    {
        if (!$gv) {
            return [
                'rows' => new LengthAwarePaginator(collect(), 0, 5, 1),
                'summary' => ['total' => 0, 'students' => 0, 'teachers' => 0, 'participated' => 0],
                'classes' => collect(),
                'classSelectOptions' => [],
                'participantTypeOptions' => [],
                'statusSelectOptions' => [],
                'sortSelectOptions' => [],
                'filters' => [],
                'gv' => null,
            ];
        }

        $teacherId = (int)$gv->id;
        $filters = $this->resolveHistoryFilters($requestFilters ?? request()->query());

        $teacherClasses = Cache::remember("center_teacher_assigned_classes_{$teacherId}", 60, function () use ($teacherId) {
            return $this->repository->getTeacherAssignedClasses($teacherId);
        });

        $classSelectOptions = $teacherClasses->map(fn ($c): array => [
            'value' => (string)$c->id,
            'label' => $c->ten_lop . ' (' . $c->ma_lop . ')',
        ])->values()->all();

        $participantTypeOptions = [
            ['value' => 'student', 'label' => 'Học viên'],
            ['value' => 'teacher', 'label' => 'Giảng viên'],
        ];

        $statusSelectOptions = [
            ['value' => 'dang_hoc', 'label' => 'Đang diễn ra'],
            ['value' => 'da_hoc', 'label' => 'Đã hoàn thành'],
            ['value' => 'chua_hoc', 'label' => 'Chưa học'],
        ];

        $sortSelectOptions = [
            ['value' => 'recent', 'label' => 'Gần nhất'],
            ['value' => 'oldest', 'label' => 'Cũ nhất'],
        ];

        $summary = Cache::remember("center_teacher_history_summary_{$teacherId}", 60, function () use ($teacherId) {
            return $this->repository->getTeacherOnlineSessionsSummary($teacherId, []);
        });
        $sessionsPaginator = $this->repository->getTeacherOnlineSessions($teacherId, $filters, true, 5);

        $this->reconcileActiveBbbSessions($sessionsPaginator->getCollection());
        $formattedSessions = $this->formatTeacherOnlineSessions($sessionsPaginator->getCollection(), $filters, $gv);

        $rows = $sessionsPaginator->setCollection($formattedSessions);
        $classes = $teacherClasses;

        return compact(
            'rows',
            'summary',
            'classes',
            'teacherClasses',
            'classSelectOptions',
            'participantTypeOptions',
            'statusSelectOptions',
            'sortSelectOptions',
            'filters',
            'gv'
        );
    }

    /**
     * Export teaching history to Excel CSV format.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return mixed
     */
    public function exportHistoryExcel(object|null $gv, Request $request): mixed
    {
        if (!$gv) {
            return redirect('/admincp');
        }

        $teacherId = (int)$gv->id;
        $filters = $this->resolveHistoryFilters($request->query->all());
        $sessions = $this->repository->getTeacherOnlineSessions($teacherId, $filters, false);

        $this->reconcileActiveBbbSessions($sessions);
        $formattedSessions = $this->formatTeacherOnlineSessions($sessions, $filters, $gv);

        $headers = [
            'STT',
            'Mã buổi',
            'Ngày học',
            'Ca học',
            'Lớp học',
            'Vai trò',
            'Họ và tên',
            'Email / Mã',
            'Trạng thái vào lớp',
            'Giờ vào',
            'Giờ ra',
            'Thời gian tham gia',
            'Kết quả học',
            'Kết quả buổi học',
        ];

        $rows = [];
        $stt = 1;

        foreach ($formattedSessions as $s) {
            foreach ($s->participants as $p) {
                $rows[] = [
                    'stt' => $stt++,
                    'session_id' => '#' . $s->id,
                    'class_date' => $s->class_date,
                    'session_slot' => $s->session_slot,
                    'class_name' => $s->class_name,
                    'role' => $p->role,
                    'name' => $p->account_name,
                    'identifier' => $p->email ?: $p->code,
                    'attendance_status' => $p->attendance_status,
                    'joined_at' => $p->joined_at,
                    'left_at' => $p->left_at,
                    'duration' => $p->duration_label,
                    'learning_result' => $p->learning_result,
                    'session_result' => $s->session_result,
                ];
            }
        }

        $filename = 'lich-su-giang-day-' . date('Ymd_His') . '.csv';

        return $this->csvStreamResponse($rows, $headers, $filename);
    }

    /**
     * Get a student evaluation for an assigned class session.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return array
     */
    public function getStudentEvaluation(object|null $gv, Request $request): array
    {
        $classId = (int)$request->input('center_lhp_id');
        $sessionId = (int)$request->input('online_session_id');
        $masv = trim((string)$request->input('masv'));

        if (!$classId || !$sessionId || '' === $masv) {
            return [
                'ok' => false,
                'error' => 'Thiếu thông tin tra cứu đánh giá.',
            ];
        }

        if (!$this->canManageStudentEvaluation($gv, $classId, $sessionId, $masv)) {
            return [
                'ok' => false,
                'error' => 'Bạn không có quyền xem đánh giá này.',
            ];
        }

        $record = DB::table('table_center_danh_gia')
            ->where('center_lhp_id', $classId)
            ->where('online_session_id', $sessionId)
            ->whereIn('nguoi_danh_gia', ['gv', 'teacher'])
            ->where('email_or_masv', $masv)
            ->orderByDesc('id')
            ->first();

        if ($record) {
            $criteria = json_decode($record->nhan_xet ?? '{}', true) ?: [];
            $calcScore = count($criteria) ? round(array_sum($criteria) / count($criteria), 1) : (float)$record->diem_so;

            return [
                'ok' => true,
                'has_data' => true,
                'diem_so' => $calcScore,
                'prep_rating' => (int)($criteria['prep'] ?? 0),
                'interaction_rating' => (int)($criteria['interaction'] ?? 0),
                'vocab_rating' => (int)($criteria['vocab'] ?? 0),
                'grammar_rating' => (int)($criteria['grammar'] ?? 0),
                'pronounce_rating' => (int)($criteria['pronounce'] ?? 0),
                'reflex_rating' => (int)($criteria['reflex'] ?? 0),
                'comprehension_rating' => (int)($criteria['comprehension'] ?? 0),
                'remarks' => (string)($record->gop_y ?? ''),
            ];
        }

        return [
            'ok' => true,
            'has_data' => false,
            'prep_rating' => 0,
            'interaction_rating' => 0,
            'vocab_rating' => 0,
            'grammar_rating' => 0,
            'pronounce_rating' => 0,
            'reflex_rating' => 0,
            'comprehension_rating' => 0,
            'remarks' => '',
        ];
    }

    /**
     * Save a student evaluation for an assigned class session.
     *
     * @param object|null $gv
     * @param Request $request
     *
     * @return array
     */
    public function saveStudentEvaluation(object|null $gv, Request $request): array
    {
        $classId = (int)$request->input('center_lhp_id');
        $sessionId = (int)$request->input('online_session_id');
        $masv = trim((string)$request->input('masv'));

        if (!$classId || !$sessionId || '' === $masv) {
            return [
                'ok' => false,
                'error' => 'Thiếu dữ liệu để lưu đánh giá.',
            ];
        }

        if (!$this->canManageStudentEvaluation($gv, $classId, $sessionId, $masv)) {
            return [
                'ok' => false,
                'error' => 'Bạn không có quyền đánh giá học viên này.',
            ];
        }

        $criteria = [
            'prep' => max(1, min(5, (int)$request->input('prep_rating', 5))),
            'interaction' => max(1, min(5, (int)$request->input('interaction_rating', 5))),
            'vocab' => max(1, min(5, (int)$request->input('vocab_rating', 5))),
            'grammar' => max(1, min(5, (int)$request->input('grammar_rating', 5))),
            'pronounce' => max(1, min(5, (int)$request->input('pronounce_rating', 5))),
            'reflex' => max(1, min(5, (int)$request->input('reflex_rating', 5))),
            'comprehension' => max(1, min(5, (int)$request->input('comprehension_rating', 5))),
        ];

        $diemSo = round(array_sum($criteria) / count($criteria), 1);
        $submissionKey = hash('sha256', "teacher:{$classId}:{$sessionId}:{$masv}");

        $existing = DB::table('table_center_danh_gia')
            ->where('center_lhp_id', $classId)
            ->where('online_session_id', $sessionId)
            ->whereIn('nguoi_danh_gia', ['gv', 'teacher'])
            ->where('email_or_masv', $masv)
            ->first();

        $values = [
            'submission_key' => $submissionKey,
            'nguoi_danh_gia' => 'gv',
            'diem_so' => $diemSo,
            'nhan_xet' => json_encode($criteria),
            'gop_y' => (string)$request->input('remarks', ''),
            'moderation_status' => 'published',
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('table_center_danh_gia')->where('id', $existing->id)->update($values);
        } else {
            DB::table('table_center_danh_gia')->insert($values + [
                'center_lhp_id' => $classId,
                'online_session_id' => $sessionId,
                'email_or_masv' => $masv,
                'created_at' => now(),
            ]);
        }

        return [
            'ok' => true,
            'message' => 'Đã lưu đánh giá học viên thành công!',
            'diem_so' => $diemSo,
        ];
    }

    /**
     * Stream or redirect to a class session recording.
     *
     * @param object|null $gv
     * @param int $sessionId
     *
     * @return mixed
     */
    public function streamRecording(object|null $gv, int $sessionId): mixed
    {
        if (!$gv) {
            return redirect('/admincp');
        }

        $session = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->first();

        if (!$session) {
            abort(404, 'Không tìm thấy buổi học.');
        }

        if (!$this->isTeacherAssignedToClass($gv, (int)$session->center_lhp_id)) {
            abort(403, 'Bạn không có quyền truy cập bản ghi của buổi học này.');
        }

        $now = Carbon::now();
        $isCancelled = in_array($session->trang_thai, ['huy', 'cancelled', 'da_huy'], true);

        if ($isCancelled) {
            return back()->with('error', 'Buổi học đã bị hủy, không có bản ghi.');
        }

        $meetingId = BbbConstants::MEETING_ID_PREFIX . $sessionId;
        $isMeetingRunning = false;

        if ('bbb' === ($session->meeting_platform ?? 'bbb') || empty($session->meeting_platform)) {
            try {
                if ($this->bbbService->isConfigured()) {
                    $isMeetingRunning = $this->bbbService->isMeetingRunning($meetingId);
                }
            } catch (Throwable) {
            }
        }

        $hasTeacherOpenLog = false;
        $hasTeacherEverJoined = !empty($session->actual_start_at);

        if (Schema::hasTable('table_center_online_attendance_log')) {
            $hasRoleCol = Schema::hasColumn('table_center_online_attendance_log', 'participant_role');
            $teacherLogQuery = DB::table('table_center_online_attendance_log')
                ->where('online_session_id', $sessionId)
                ->where(function ($q) use ($gv, $hasRoleCol): void {
                    if ($hasRoleCol) {
                        $q->whereIn(DB::raw('LOWER(COALESCE(participant_role, ""))'), ['teacher', 'giang_vien', 'gv', 'host']);
                    }

                    if (!empty($gv->email)) {
                        $q->orWhere('participant_email', $gv->email);
                    }

                    if (!empty($gv->id)) {
                        $q->orWhere('participant_id', (string)$gv->id);
                    }

                    if (!empty($gv->ma_gv)) {
                        $q->orWhere('participant_id', (string)$gv->ma_gv);
                    }
                });

            $hasTeacherEverJoined = $hasTeacherEverJoined || (clone $teacherLogQuery)->exists();
            $hasTeacherOpenLog = (clone $teacherLogQuery)->whereNull('left_at')->exists();
        }

        $isTeacherActivelyInRoom = $isMeetingRunning && $hasTeacherOpenLog;

        if ($isTeacherActivelyInRoom) {
            return back()->with('error', 'Buổi học chưa kết thúc, chưa thể xem bản ghi.');
        }

        if (!$hasTeacherEverJoined && empty($session->recording_url) && !in_array($session->trang_thai, ['da_hoc', 'completed', 'thanh_cong'], true)) {
            return back()->with('error', 'Buổi học chưa diễn ra, chưa có bản ghi video.');
        }

        $recording = $this->classroomRecordingRepository
            ->getCompletedByClass($session->center_lhp_id)
            ->firstWhere('session_id', $sessionId);

        if ($recording && !empty($recording->id)) {
            return $this->classroomRecordingAccessService->openForAdmin((int)$recording->id);
        }

        if ('bbb' === ($session->meeting_platform ?? 'bbb') || empty($session->meeting_platform)) {
            try {
                if ($this->bbbService->isConfigured()) {
                    $bbbRes = $this->bbbService->getRecordings($meetingId);
                    $records = collect($bbbRes[BbbConstants::RESPONSE_RECORDINGS] ?? [])
                        ->filter(fn ($r) => 'published' === ($r['state'] ?? ''))
                        ->sort(function ($a, $b) {
                            $fmtA = $a['playback']['format'] ?? null;
                            $lenA = (int)(is_array($fmtA) ? ($fmtA['length'] ?? ($fmtA[0]['length'] ?? 0)) : 0);
                            $fmtB = $b['playback']['format'] ?? null;
                            $lenB = (int)(is_array($fmtB) ? ($fmtB['length'] ?? ($fmtB[0]['length'] ?? 0)) : 0);

                            if ($lenA !== $lenB) {
                                return $lenB <=> $lenA;
                            }

                            return (int)($b['startTime'] ?? 0) <=> (int)($a['startTime'] ?? 0);
                        })
                        ->values();

                    $latestRec = $records->first();

                    if ($latestRec) {
                        $playback = $latestRec['playback']['format'] ?? null;
                        $url = null;

                        if (is_array($playback)) {
                            $url = $playback['url'] ?? ($playback[0]['url'] ?? null);
                        }

                        if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
                            DB::table('table_center_online_session')
                                ->where('id', $sessionId)
                                ->update(['recording_url' => $url]);

                            return redirect()->away($url);
                        }
                    }
                }
            } catch (Throwable) {
            }
        }

        if (!empty($session->recording_url)) {
            if (str_contains((string)$session->recording_url, 'BigBuckBunny') || str_contains((string)$session->recording_url, 'commondatastorage.googleapis.com')) {
                return redirect()->away('https://vjs.zencdn.net/v/oceans.mp4');
            }

            return $this->classroomRecordingAccessService->openZoomForAdmin($sessionId);
        }

        if (!app()->isProduction()) {
            return redirect()->away('https://vjs.zencdn.net/v/oceans.mp4');
        }

        return back()->with('error', 'Buổi học chưa có bản ghi.');
    }

    /**
     * Get attendance view data.
     *
     * @param object|null $gv
     *
     * @return array
     */
    public function getAttendanceViewData(object|null $gv): array
    {
        $targetClassId = (int)request('class_id', request('lhp_id', 0));
        $targetDate = (string)request('date', request('ngay', ''));

        $classes = $gv
            ? DB::table('table_center_lophocphan AS c')
                ->leftJoin('table_center_program AS program', 'program.id', '=', 'c.program_id')
                ->leftJoin('table_center_khoa_hoc AS course', 'course.id', '=', 'c.khoa_hoc_id')
                ->where(fn ($query) => $query->where('c.id_gv', $gv->id)->orWhere('c.id_gv2', $gv->id))
                ->whereNull('c.deleted_at')
                ->whereIn('c.trang_thai', [CenterClassLifecycleConstants::STATUS_ACTIVE, CenterClassLifecycleConstants::STATUS_LOCKED])
                ->whereIn('c.id', $this->teacherLeaveRepository->getTeacherClassIds((int)$gv->id))
                ->select(
                    'c.*',
                    'program.ten AS program_name',
                    'course.ten AS course_name',
                    DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS sv_count')
                )
                ->orderByRaw("CASE WHEN c.trang_thai = 'locked' THEN 1 ELSE 0 END, c.id DESC")
                ->get()
            : collect();

        $classes->transform(function (object $class) use ($targetClassId, $targetDate): object {
            $isTargetClass = ($targetClassId === (int)$class->id);
            $schedule = $this->buildAttendanceScheduleOptions((int)$class->id, $isTargetClass ? $targetDate : null);
            $meta = $this->resolveClassAttendanceMeta($class, $schedule);

            $class->attendance_schedule_options = $schedule['options'];
            $class->attendance_priority_sessions = $schedule['prioritySessions'];
            $class->attendance_active_sessions = $schedule['activeSessions'];
            $class->attendance_expired_sessions = $schedule['expiredSessions'];
            $class->attendance_total_sessions = $schedule['totalSessions'];
            $class->attendance_default_date = $schedule['defaultDate'];

            $class->attendance_learning_mode_key = $meta['mode_key'];
            $class->attendance_mode_label = $meta['mode_label'];
            $class->attendance_mode_badge_class = $meta['mode_badge_class'];
            $class->attendance_mode_icon = $meta['mode_icon'];

            $class->attendance_status_key = $meta['status_key'];
            $class->attendance_status_label = $meta['status_label'];
            $class->attendance_status_badge_class = $meta['status_badge_class'];
            $class->attendance_status_icon = $meta['status_icon'];
            $class->attendance_filter_key = $meta['filter_key'];

            $class->is_ended = $meta['is_ended'];
            $class->has_no_sessions = $meta['has_no_sessions'];
            $class->can_take_attendance = $meta['can_take_attendance'];

            return $class;
        });

        $filterCounts = [
            'all' => $classes->count(),
            'active' => $classes->where('can_take_attendance', true)->count(),
            'no_sessions' => $classes->where('has_no_sessions', true)->count(),
            'ended' => $classes->where('is_ended', true)->count(),
            'online' => $classes->whereIn('attendance_learning_mode_key', ['online', 'hybrid'])->count(),
            'offline' => $classes->whereIn('attendance_learning_mode_key', ['offline', 'hybrid'])->count(),
        ];

        $lessonCountOptions = range(CenterAttendanceConstants::LESSON_COUNT_MIN, CenterAttendanceConstants::LESSON_COUNT_MAX);

        return compact('classes', 'targetClassId', 'targetDate', 'filterCounts', 'lessonCountOptions');
    }

    /**
     * Get attendance data.
     *
     * @param int $lhpId
     * @param string $ngay
     * @param int|null $sessionId
     *
     * @return array
     */
    public function getAttendanceData(int $lhpId, string $ngay, ?int $sessionId = null): array
    {
        if (str_contains($ngay, '|')) {
            [$datePart, $idPart] = explode('|', $ngay, 2);
            $ngay = $datePart;

            if (!$sessionId && is_numeric($idPart)) {
                $sessionId = (int)$idPart;
            }
        }

        $session = $this->resolveAttendanceSession($lhpId, $ngay, $sessionId);

        if ($session) {
            $sessionId = (int)$session->id;
        }

        $students = $this->repository->getAttendanceStudents($lhpId);
        $existing = $this->repository->getAttendanceRecords($lhpId, $ngay, $sessionId)
            ->keyBy('masv');
        $leaveRequests = $this->repository->getAttendanceLeaveRequests($lhpId, $ngay, $sessionId)
            ->keyBy('masv');

        $reservations = $this->reservationRepository->getActiveReservationsForDate($lhpId, $ngay);

        $students->transform(function ($student) use ($existing, $leaveRequests, $reservations) {
            $attendance = $existing->get($student->masv);
            $leaveReq = $leaveRequests->get($student->masv);
            $resReq = $reservations->get($student->masv);

            $student->leave_status = null;
            $student->leave_reason = null;
            $student->is_reserved = false;
            $student->reservation_period = null;
            $student->reservation_reason = null;

            if ($resReq) {
                $student->is_reserved = true;
                $student->reservation_period = date('d/m/Y', strtotime($resReq->ngay_bat_dau)) . ' - ' . date('d/m/Y', strtotime($resReq->ngay_ket_thuc));
                $student->reservation_reason = $resReq->ly_do ?? null;
            }

            if ($leaveReq) {
                if (in_array($leaveReq->trang_thai, ['cho_duyet', 'pending'])) {
                    $student->leave_status = 'pending';
                    $student->leave_reason = $leaveReq->ly_do ?? null;
                } elseif (in_array($leaveReq->trang_thai, ['da_duyet', 'approved', 'dong_y'])) {
                    $student->leave_status = 'approved';
                    $student->leave_reason = $leaveReq->ly_do ?? null;
                }
            }

            if ($student->is_reserved) {
                $student->trang_thai = 'excused';
                $student->ghichu = ($attendance && !empty($attendance->ghi_chu))
                    ? $attendance->ghi_chu
                    : ('Đang bảo lưu (' . $student->reservation_period . ($student->reservation_reason ? ': ' . $student->reservation_reason : '') . ')');
            } elseif ($attendance) {
                $student->trang_thai = $attendance->trang_thai;
                $student->ghichu = $attendance->ghi_chu ?? '';
            } else {
                if ('approved' === $student->leave_status) {
                    $student->trang_thai = 'absent_excused';
                    $student->ghichu = $student->leave_reason ? ('Xin nghỉ: ' . $student->leave_reason) : 'Có đơn xin nghỉ đã duyệt';
                } else {
                    $student->trang_thai = null;
                    $student->ghichu = '';
                }
            }

            return $student;
        });

        $content = null;

        if ($session && !empty($session->noi_dung_giang)) {
            $content = (string)$session->noi_dung_giang;
        } elseif (!$sessionId) {
            $content = $this->repository->getAttendanceTeachingContent($lhpId, $ngay);
        } elseif ($session) {
            $sessionsOnDate = $this->attendanceRepository->getOnlineSessionSlots($lhpId)
                ->where('ngay_hoc', $ngay)
                ->count();

            if (1 === $sessionsOnDate) {
                $content = $this->repository->getAttendanceTeachingContent($lhpId, $ngay);
            }
        }

        $class = DB::table('table_center_lophocphan')
            ->where('id', $lhpId)
            ->whereNull('deleted_at')
            ->first(['trang_thai']);

        $isClassLocked = $class && in_array((string)$class->trang_thai, [CenterClassLifecycleConstants::STATUS_LOCKED, 'completed'], true);
        $deadlineInfo = $this->calculateAttendanceDeadlineInfo($session, $ngay);
        $isExpired = $isClassLocked || $deadlineInfo['is_expired'];

        return [
            'students' => $students,
            'content' => $content,
            'session_id' => $sessionId,
            'lesson_session_ids' => $session && !empty($session->attendance_lesson_ids)
                ? json_decode((string)$session->attendance_lesson_ids, true)
                : ($sessionId ? [$sessionId] : []),
            'so_bai_day' => $session ? max(CenterAttendanceConstants::LESSON_COUNT_MIN, (int)($session->so_bai_day ?? 1)) : 1,
            'is_expired' => $isExpired,
            'is_class_locked' => $isClassLocked,
            'start_time' => $deadlineInfo['start_time'],
            'deadline' => $deadlineInfo['deadline'],
            'session_title' => $session ? ($session->noi_dung_giang ?: 'Buổi học trực tuyến') : null,
        ];
    }

    /**
     * Ensure the teacher is assigned to the attendance class.
     *
     * @param object|null $gv
     * @param int $classId
     *
     * @return void
     */
    public function authorizeAttendanceAccess(object|null $gv, int $classId): void
    {
        if (!$this->isTeacherAssignedToClass($gv, $classId)) {
            abort(403, 'Bạn không có quyền điểm danh lớp học này.');
        }
    }

    /**
     * Download attendance list.
     *
     * @param int $lhpId
     * @param string $ngay
     * @param bool $isAdmin
     * @param array $classIds
     * @param int|null $sessionId
     *
     * @return BinaryFileResponse
     */
    public function downloadAttendance(int $lhpId, string $ngay, bool $isAdmin, array $classIds, ?int $sessionId = null): BinaryFileResponse
    {
        if (!$isAdmin && !in_array($lhpId, $classIds, true)) {
            abort(403);
        }

        $class = DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->where('c.id', $lhpId)
            ->whereNull('c.deleted_at')
            ->select('c.*', 'hp.tenhocphan')
            ->first();

        if (!$class) {
            abort(404);
        }

        if (str_contains($ngay, '|')) {
            [$datePart, $idPart] = explode('|', $ngay, 2);
            $ngay = $datePart;

            if (!$sessionId && is_numeric($idPart)) {
                $sessionId = (int)$idPart;
            }
        }

        $attendanceData = $this->getAttendanceData($lhpId, $ngay, $sessionId);
        $students = collect($attendanceData['students']);
        $fileName = 'diem-danh-' . Str::slug($class->ten_lop ?? 'lop') . '-' . $ngay . ($sessionId ? ('-buoi-' . $sessionId) : '') . '.xlsx';

        return Excel::download(
            new CenterAttendanceExport($class, $ngay, $attendanceData['content'], $students),
            $fileName
        );
    }

    /**
     * Save attendance.
     *
     * @param array $data
     *
     * @return array
     */
    public function saveAttendance(array $data): array
    {
        $classId = (int)$data['center_lhp_id'];
        $studentCode = (string)$data['masv'];
        $date = (string)$data['ngay'];
        $sessionId = !empty($data['session_id']) ? (int)$data['session_id'] : null;

        if (str_contains($date, '|')) {
            [$datePart, $idPart] = explode('|', $date, 2);
            $date = $datePart;
            $data['ngay'] = $date;

            if (!$sessionId && is_numeric($idPart)) {
                $sessionId = (int)$idPart;
                $data['session_id'] = $sessionId;
            }
        }

        $class = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->first(['trang_thai']);

        if ($class && in_array((string)$class->trang_thai, [CenterClassLifecycleConstants::STATUS_LOCKED, 'completed'], true)) {
            return [
                'success' => false,
                'message' => 'Lớp học đã kết thúc và khóa dữ liệu, không thể thay đổi thông tin điểm danh.',
            ];
        }

        if ($this->isAttendanceExpired($classId, $date, $sessionId)) {
            return [
                'success' => false,
                'message' => 'Buổi học đã quá thời hạn điểm danh (giới hạn trong vòng 24 giờ kể từ giờ bắt đầu học).',
            ];
        }

        if (!$this->repository->isAttendanceStudentEnrolled($classId, $studentCode)) {
            return [
                'success' => false,
                'message' => 'Học viên không thuộc lớp học này.',
            ];
        }

        $isReserved = $this->reservationRepository->isStudentReservedOnDate(
            $classId,
            $studentCode,
            $date
        );

        if ($isReserved) {
            return [
                'success' => false,
                'message' => 'Học viên đang trong thời gian bảo lưu.',
            ];
        }

        $this->repository->saveAttendance($data);

        return [
            'success' => true,
            'message' => 'Lưu điểm danh thành công.',
        ];
    }

    /**
     * Save attendance note.
     *
     * @param array $data
     *
     * @return array
     */
    public function saveAttendanceNote(array $data): array
    {
        $classId = (int)$data['center_lhp_id'];
        $studentCode = (string)$data['masv'];
        $date = (string)$data['ngay'];
        $sessionId = !empty($data['session_id']) ? (int)$data['session_id'] : null;

        if (str_contains($date, '|')) {
            [$datePart, $idPart] = explode('|', $date, 2);
            $date = $datePart;
            $data['ngay'] = $date;

            if (!$sessionId && is_numeric($idPart)) {
                $sessionId = (int)$idPart;
                $data['session_id'] = $sessionId;
            }
        }

        $class = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->first(['trang_thai']);

        if ($class && in_array((string)$class->trang_thai, [CenterClassLifecycleConstants::STATUS_LOCKED, 'completed'], true)) {
            return [
                'success' => false,
                'message' => 'Lớp học đã kết thúc và khóa dữ liệu, không thể thêm hoặc sửa ghi chú.',
            ];
        }

        if ($this->isAttendanceExpired($classId, $date, $sessionId)) {
            return [
                'success' => false,
                'message' => 'Buổi học đã quá thời hạn điểm danh (giới hạn trong vòng 24 giờ kể từ giờ bắt đầu học).',
            ];
        }

        if (!$this->repository->isAttendanceStudentEnrolled($classId, $studentCode)) {
            return [
                'success' => false,
                'message' => 'Học viên không thuộc lớp học này.',
            ];
        }

        $updated = $this->repository->updateAttendanceNote(
            $classId,
            $studentCode,
            $date,
            isset($data['ghichu']) ? (string)$data['ghichu'] : null,
            $sessionId
        );

        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Vui lòng chọn trạng thái điểm danh trước khi thêm ghi chú.',
            ];
        }

        return [
            'success' => true,
            'message' => 'Lưu ghi chú thành công.',
        ];
    }

    /**
     * Save teaching content.
     *
     * @param array $data
     *
     * @return array
     */
    public function saveTeachingContent(array $data): array
    {
        $classId = (int)($data['center_lhp_id'] ?? 0);
        $date = (string)($data['ngay'] ?? '');
        $sessionId = !empty($data['session_id']) ? (int)$data['session_id'] : null;

        if (str_contains($date, '|')) {
            [$datePart, $idPart] = explode('|', $date, 2);
            $date = $datePart;
            $data['ngay'] = $date;

            if (!$sessionId && is_numeric($idPart)) {
                $sessionId = (int)$idPart;
                $data['session_id'] = $sessionId;
            }
        }

        $class = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->first(['trang_thai']);

        if ($class && in_array((string)$class->trang_thai, [CenterClassLifecycleConstants::STATUS_LOCKED, 'completed'], true)) {
            return [
                'success' => false,
                'message' => 'Lớp học đã kết thúc và khóa dữ liệu, không thể thay đổi nội dung giảng dạy.',
            ];
        }

        if ($this->isAttendanceExpired($classId, $date, $sessionId)) {
            return [
                'success' => false,
                'message' => 'Buổi học đã quá thời hạn điểm danh (giới hạn trong vòng 24 giờ kể từ giờ bắt đầu học).',
            ];
        }

        if ($sessionId) {
            $sessionQuery = DB::table('table_center_online_session')
                ->where('id', $sessionId)
                ->where('center_lhp_id', $classId)
                ->where('ngay_hoc', $date)
                ->whereNull('deleted_at');

            if (!$sessionQuery->exists()) {
                return [
                    'success' => false,
                    'message' => 'Không tìm thấy buổi học đã chọn.',
                ];
            }

            $lessonIds = array_values(array_unique(array_map('intval', $data['lesson_session_ids'] ?? [$sessionId])));
            $availableIds = $this->attendanceRepository->getOnlineSessionSlots($classId)
                ->pluck('id')
                ->map(fn ($id): int => (int)$id)
                ->all();

            if (!$lessonIds || array_diff($lessonIds, $availableIds)) {
                return [
                    'success' => false,
                    'message' => 'Vui lòng chọn các bài học thuộc lịch của lớp.',
                ];
            }

            $updates = [
                'noi_dung_giang' => $data['noi_dung'] ?? '',
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('table_center_online_session', 'attendance_lesson_ids')) {
                $updates['attendance_lesson_ids'] = json_encode($lessonIds);
            }

            if (array_key_exists('so_bai_day', $data) && Schema::hasColumn('table_center_online_session', 'so_bai_day')) {
                $lessonCount = filter_var($data['so_bai_day'], FILTER_VALIDATE_INT);

                if (false === $lessonCount
                    || $lessonCount < CenterAttendanceConstants::LESSON_COUNT_MIN
                    || $lessonCount > CenterAttendanceConstants::LESSON_COUNT_MAX
                ) {
                    return [
                        'success' => false,
                        'message' => CenterAttendanceConstants::LESSON_COUNT_INVALID_MESSAGE,
                    ];
                }

                $updates['so_bai_day'] = $lessonCount;
            }

            $sessionQuery->update($updates);

            try {
                $warning = $this->buildLessonOverflowWarning($classId);
            } catch (Throwable $exception) {
                report($exception);
                $warning = null;
            }
        } else {
            DB::table('table_center_noidung_giangday')->updateOrInsert(
                ['center_lhp_id' => $classId, 'ngay' => $date],
                ['noi_dung' => $data['noi_dung'] ?? '', 'updated_at' => now()]
            );
        }

        return [
            'success' => true,
            'message' => 'Lưu nội dung giảng dạy thành công.',
            'warning' => $warning ?? null,
        ];
    }

    /**
     * Save zoom link.
     *
     * @param array $data
     *
     * @return void
     */
    public function saveZoomLink(array $data): void
    {
        $session = DB::table('table_center_online_session')
            ->where('center_lhp_id', $data['center_lhp_id'])
            ->where('ngay_hoc', '>=', date('Y-m-d'))
            ->orderBy('ngay_hoc')
            ->first();

        if ($session) {
            DB::table('table_center_online_session')
                ->where('id', $session->id)
                ->update(['meeting_url' => $data['meeting_url']]);

            return;
        }

        DB::table('table_center_online_session')->insert([
            'center_lhp_id' => $data['center_lhp_id'],
            'ngay_hoc' => date('Y-m-d'),
            'gio_bat_dau' => date('H:i:s'),
            'gio_ket_thuc' => date('H:i:s', strtotime('+2 hours')),
            'meeting_url' => $data['meeting_url'],
            'trang_thai' => 'chua_hoc',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get session dates.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getSessionDates(int $lhpId): Collection
    {
        return $this->teacherLeaveRepository->getSessionDatesByClassId($lhpId);
    }

    /**
     * Build online attendance schedule options and structured sessions for a class.
     *
     * @param int $classId
     * @param string|null $targetDate
     *
     * @return array
     */
    private function buildAttendanceScheduleOptions(int $classId, ?string $targetDate = null): array
    {
        return $this->attendanceScheduleService->buildAttendanceScheduleOptions($classId, $targetDate);
    }

    /**
     * Resolve attendance session for a target date and optional session ID.
     *
     * @param int $classId
     * @param string $targetDate
     * @param int|null $sessionId
     *
     * @return object|null
     */
    private function resolveAttendanceSession(int $classId, string $targetDate, ?int $sessionId = null): ?object
    {
        return $this->attendanceScheduleService->resolveAttendanceSession($classId, $targetDate, $sessionId);
    }

    /**
     * Calculate attendance deadline metadata for a session.
     *
     * @param object|null $session
     * @param string $date
     *
     * @return array
     */
    private function calculateAttendanceDeadlineInfo(?object $session, string $date): array
    {
        return $this->attendanceScheduleService->calculateAttendanceDeadlineInfo($session, $date);
    }

    /**
     * Check whether attendance window for a class session has expired.
     *
     * @param int $classId
     * @param string $targetDate
     * @param int|null $sessionId
     *
     * @return bool
     */
    private function isAttendanceExpired(int $classId, string $targetDate, ?int $sessionId = null): bool
    {
        return $this->attendanceScheduleService->isAttendanceExpired($classId, $targetDate, $sessionId);
    }

    /**
     * Resolve attendance presentation metadata for a class card.
     *
     * @param object $class
     * @param array $scheduleData
     *
     * @return array
     */
    private function resolveClassAttendanceMeta(object $class, array $scheduleData): array
    {
        return $this->attendanceScheduleService->resolveClassAttendanceMeta($class, $scheduleData);
    }

    /**
     * Check whether a teacher is assigned to a class.
     *
     * @param object|null $gv
     * @param int $classId
     *
     * @return bool
     */
    private function isTeacherAssignedToClass(object|null $gv, int $classId): bool
    {
        if (!$gv || !$classId) {
            return false;
        }

        return in_array(
            $classId,
            $this->teacherLeaveRepository->getTeacherClassIds((int)$gv->id),
            true
        );
    }

    /**
     * Check whether a teacher can evaluate a student in a class session.
     *
     * @param object|null $gv
     * @param int $classId
     * @param int $sessionId
     * @param string $masv
     *
     * @return bool
     */
    private function canManageStudentEvaluation(object|null $gv, int $classId, int $sessionId, string $masv): bool
    {
        if (!$this->isTeacherAssignedToClass($gv, $classId)) {
            return false;
        }

        return DB::table('table_center_online_session AS session')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join): void {
                $join->on('enrollment.center_lhp_id', '=', 'session.center_lhp_id');
            })
            ->where('session.id', $sessionId)
            ->where('session.center_lhp_id', $classId)
            ->whereNull('session.deleted_at')
            ->where('enrollment.masv', $masv)
            ->where('enrollment.trang_thai', 0)
            ->exists();
    }

    /**
     * Stream CSV data as a download.
     *
     * @param array $data
     * @param array $headers
     * @param string $filename
     *
     * @return mixed
     */
    private function csvStreamResponse(array $data, array $headers, string $filename): mixed
    {
        $callback = function () use ($data, $headers): void {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);

            foreach ($data as $row) {
                fputcsv($file, array_values((array)$row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Reconcile active BBB sessions that have stopped running.
     *
     * @param Collection $sessions
     *
     * @return void
     */
    private function reconcileActiveBbbSessions(Collection $sessions): void
    {
        if (!$this->bbbService->isConfigured()) {
            return;
        }

        foreach ($sessions as $session) {
            $platform = $session->meeting_platform ?? 'bbb';

            if ('bbb' !== $platform && !empty($platform)) {
                continue;
            }

            $isToday = !empty($session->ngay_hoc) && Carbon::parse($session->ngay_hoc)->isToday();
            $isActiveState = in_array($session->trang_thai, ['dang_hoc', 'started'], true)
                || !empty($session->is_active)
                || (!empty($session->actual_start_at) && empty($session->actual_end_at))
                || ($isToday && !empty($session->actual_start_at));

            if (!$isActiveState) {
                continue;
            }

            try {
                $meetingId = BbbConstants::MEETING_ID_PREFIX . $session->id;
                $isRunning = Cache::remember("bbb_meeting_running_{$meetingId}", 20, fn () => $this->bbbService->isMeetingRunning($meetingId));

                if ($isRunning) {
                    continue;
                }

                $recordingsRes = $this->bbbService->getRecordings($meetingId);
                $recordings = collect($recordingsRes[BbbConstants::RESPONSE_RECORDINGS] ?? [])
                    ->filter(fn ($r) => 'published' === ($r['state'] ?? ''))
                    ->sort(function ($a, $b) {
                        $fmtA = $a['playback']['format'] ?? null;
                        $lenA = (int)(is_array($fmtA) ? ($fmtA['length'] ?? ($fmtA[0]['length'] ?? 0)) : 0);
                        $fmtB = $b['playback']['format'] ?? null;
                        $lenB = (int)(is_array($fmtB) ? ($fmtB['length'] ?? ($fmtB[0]['length'] ?? 0)) : 0);

                        if ($lenA !== $lenB) {
                            return $lenB <=> $lenA;
                        }

                        return (int)($b['startTime'] ?? 0) <=> (int)($a['startTime'] ?? 0);
                    })
                    ->values();

                $latestRec = $recordings->first();
                $actualEndAt = null;
                $recordingUrl = null;

                if ($latestRec) {
                    if (!empty($latestRec['endTime'])) {
                        $recEnd = Carbon::createFromTimestampMs((int)$latestRec['endTime'], config('app.timezone', 'Asia/Ho_Chi_Minh'));

                        if ($recEnd->toDateString() >= $session->ngay_hoc) {
                            $actualEndAt = $recEnd->toDateTimeString();
                        }
                    }
                    $playback = $latestRec['playback']['format'] ?? null;

                    if (is_array($playback)) {
                        $recordingUrl = $playback['url'] ?? ($playback[0]['url'] ?? null);
                    }
                }

                if (!$actualEndAt) {
                    $sessionEnd = !empty($session->gio_ket_thuc)
                        ? Carbon::parse($session->ngay_hoc . ' ' . $session->gio_ket_thuc)
                        : null;
                    $actualEndAt = ($sessionEnd && $sessionEnd->isPast()) ? $sessionEnd->toDateTimeString() : now()->toDateTimeString();
                }

                $updateData = [
                    'trang_thai' => 'da_hoc',
                    'actual_end_at' => $actualEndAt,
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('table_center_online_session', 'is_active')) {
                    $updateData['is_active'] = 0;
                }

                if ($recordingUrl && filter_var($recordingUrl, FILTER_VALIDATE_URL)) {
                    $updateData['recording_url'] = $recordingUrl;

                    if (Schema::hasColumn('table_center_online_session', 'has_recording')) {
                        $updateData['has_recording'] = 1;
                    }
                    $session->recording_url = $recordingUrl;
                    $session->has_recording = 1;
                }

                DB::table('table_center_online_session')
                    ->where('id', $session->id)
                    ->update($updateData);

                $session->trang_thai = 'da_hoc';
                $session->actual_end_at = $actualEndAt;

                if (isset($session->is_active)) {
                    $session->is_active = 0;
                }

                $this->onlineAttendanceService->finalizeSession($session);
            } catch (Throwable) {
            }
        }
    }

    /**
     * Resolve history query filters.
     *
     * @param array $raw
     *
     * @return array
     */
    private function resolveHistoryFilters(array $raw): array
    {
        $from = !empty($raw['from']) ? trim((string)$raw['from']) : null;
        $to = !empty($raw['to']) ? trim((string)$raw['to']) : null;
        $lhpId = isset($raw['lhp_id']) && '' !== (string)$raw['lhp_id'] ? (int)$raw['lhp_id'] : (isset($raw['lop_id']) && '' !== (string)$raw['lop_id'] ? (int)$raw['lop_id'] : null);
        $participantType = !empty($raw['participant_type']) && in_array($raw['participant_type'], ['teacher', 'student'], true) ? $raw['participant_type'] : null;
        $trangThai = !empty($raw['trang_thai']) ? trim((string)$raw['trang_thai']) : null;
        $classSearch = !empty($raw['class_search']) ? trim((string)$raw['class_search']) : null;
        $search = !empty($raw['search']) ? trim((string)$raw['search']) : null;
        $sort = isset($raw['sort']) && in_array($raw['sort'], ['oldest', 'date_asc'], true) ? 'oldest' : 'recent';

        return [
            'from' => $from,
            'to' => $to,
            'lhp_id' => $lhpId,
            'participant_type' => $participantType,
            'trang_thai' => $trangThai,
            'class_search' => $classSearch,
            'search' => $search,
            'sort' => $sort,
        ];
    }

    /**
     * Format teacher online sessions with attendance tracking metrics.
     *
     * @param Collection $sessions
     * @param array $filters
     * @param object $gv
     *
     * @return Collection
     */
    private function formatTeacherOnlineSessions(Collection $sessions, array $filters, object $gv): Collection
    {
        return $this->teacherOnlineSessionFormatterService->format($sessions, $filters, $gv);
    }

    /**
     * Warn when lessons taught exceed the class total session count.
     *
     * @param int $classId
     *
     * @return string|null
     */
    private function buildLessonOverflowWarning(int $classId): ?string
    {
        $programCount = $this->onlineSessionRepository->getClassProgramSessionCount($classId);
        $total = $programCount > 0
            ? $programCount
            : (int)($this->onlineSessionRepository->getClassTotalSessionCounts([$classId])[$classId] ?? 0);
        $taught = (int)($this->onlineSessionRepository->getCompletedOnlineSessionCounts([$classId])[$classId] ?? 0);

        if ($total <= 0 || $taught <= $total) {
            return null;
        }

        return sprintf(
            CenterAttendanceConstants::LESSON_OVERFLOW_WARNING,
            $taught,
            $total,
            $programCount > 0 ? '' : CenterAttendanceConstants::LESSON_OVERFLOW_NO_PROGRAM_COUNT
        );
    }
}
