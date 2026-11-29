<?php

namespace App\Services\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\MeetingPlatformConstants;
use App\Services\MeetingAccessService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentProgressReportService
{
    private const REPORT_CLASSES_PER_PAGE = 10;

    private ?bool $attendanceHasSessionId = null;

    public function __construct(
        private readonly CourseEnrollmentSyncService $courseEnrollmentSyncService,
        private readonly StudentCurriculumService $studentCurriculumService
    ) {
    }

    /**
     * Build mixed progress report for one student.
     *
     * @param string $masv
     * @param bool $showAll
     *
     * @return array
     */
    public function buildReport(string $masv, bool $showAll = false): array
    {
        $classIds = $this->courseEnrollmentSyncService->getStudentEnrolledClassIds($masv);
        $classes = $this->getClasses($classIds);
        $allClassReports = $classes->map(fn ($class) => $this->buildClassReport($masv, $class))->values();
        $classReports = $showAll
            ? $allClassReports
            : $allClassReports->filter(fn (array $classReport): bool => $this->shouldDisplayCurrentClass($classReport))->values();

        $videoDone = $classReports->sum('video.done');
        $videoTotal = $classReports->sum('video.total');
        $liveDone = $classReports->sum('live.done');
        $liveTotal = $classReports->sum('live.total');

        $videoPercent = $this->percent($videoDone, $videoTotal);
        $livePercent = $this->percent($liveDone, $liveTotal);
        $overallPercent = $this->calculateOverallPercent($videoDone, $videoTotal, $liveDone, $liveTotal);

        return [
            'overall_percent' => $overallPercent,
            'remaining_percent' => max(0, 100 - $overallPercent),
            'video' => [
                'done' => $videoDone,
                'total' => $videoTotal,
                'percent' => $videoPercent,
            ],
            'live' => [
                'done' => $liveDone,
                'total' => $liveTotal,
                'percent' => $livePercent,
            ],
            'class_count' => $classReports->count(),
            'show_all' => $showAll,
            'classes' => $this->paginateClassReports($classReports),
        ];
    }

    /**
     * Get participant-visible classes by IDs.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    private function getClasses(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->whereNull('deleted_at')
            ->orderByRaw(
                'CASE
                    WHEN trang_thai IN (?, ?, ?) THEN 0
                    WHEN trang_thai = ? THEN 1
                    ELSE 2
                END',
                [
                    CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
                    CenterClassAssignmentConstants::CLASS_STATUS_IN_PROGRESS,
                    CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE_LEGACY,
                    CenterClassAssignmentConstants::CLASS_STATUS_UPCOMING,
                ]
            )
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Build report for one class.
     *
     * @param string $masv
     * @param object $class
     *
     * @return array
     */
    private function buildClassReport(string $masv, object $class): array
    {
        $video = $this->getVideoProgress($masv, $class);
        $live = $this->getLiveProgress($masv, $class);
        $overallPercent = $this->calculateOverallPercent(
            $video['done'],
            $video['total'],
            $live['done'],
            $live['total']
        );

        return [
            'id' => (int)$class->id,
            'ten_lop' => $class->ten_lop,
            'ma_lop' => $class->ma_lop,
            'status' => $this->classStatus((string)($class->trang_thai ?? '')),
            'overall_percent' => $overallPercent,
            'video' => $video,
            'live' => $live,
        ];
    }

    /**
     * Get VOD and exercise completion progress.
     *
     * @param string $masv
     * @param object $class
     *
     * @return array
     */
    private function getVideoProgress(string $masv, object $class): array
    {
        $curriculum = $this->studentCurriculumService->getCurriculum((int)$class->id);
        $summary = $this->studentCurriculumService->getProgressSummary(
            $this->studentCurriculumService->flattenLessons($curriculum),
            $masv,
            (int)$class->id
        );

        return [
            'done' => (int)$summary['done'],
            'total' => (int)$summary['total'],
            'percent' => (float)$summary['percent'],
            'completed_items' => $this->getCompletedLessonItems($summary['lessons'], $summary['progressIds']),
        ];
    }

    /**
     * Get live class attendance progress.
     *
     * @param string $masv
     * @param object $class
     *
     * @return array
     */
    private function getLiveProgress(string $masv, object $class): array
    {
        $sessions = DB::table('table_center_online_session AS s')
            ->leftJoin('table_center_classroom_config AS cfg', 's.center_lhp_id', '=', 'cfg.center_lhp_id')
            ->where('s.center_lhp_id', $class->id)
            ->whereIn(DB::raw("COALESCE(s.meeting_platform, cfg.room_type, 'external')"), $this->livePlatforms())
            ->where(function ($query) {
                $query->whereNull('s.trang_thai')
                    ->orWhereNotIn('s.trang_thai', ['huy', 'cancelled', 'da_huy']);
            })
            ->select(
                's.id',
                's.ngay_hoc',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.noi_dung_giang',
                's.ghi_chu',
                DB::raw("COALESCE(s.meeting_platform, cfg.room_type, 'external') AS platform")
            )
            ->orderByDesc('s.ngay_hoc')
            ->get();

        $completedItems = $this->getCompletedLiveItems($sessions, $masv, (int)$class->id);
        $attended = count($completedItems);
        $programTotal = $this->resolveProgramLiveTotal($class);
        $total = $programTotal > 0 ? $programTotal : $sessions->count();
        $done = $total > 0 ? min($attended, $total) : $attended;

        return [
            'done' => (int)$done,
            'total' => (int)$total,
            'percent' => $this->percent((int)$done, (int)$total),
            'threshold_percent' => $this->getAttendanceThreshold($class),
            'completed_items' => $completedItems,
        ];
    }

    /**
     * Resolve total live sessions from the class's configured program(s).
     *
     * @param object $class
     *
     * @return int
     */
    private function resolveProgramLiveTotal(object $class): int
    {
        $programIds = $this->studentCurriculumService->getClassProgramIds($class);

        if (!empty($programIds)) {
            $programTotal = (int)DB::table('table_center_program')
                ->whereIn('id', $programIds)
                ->whereNull('deleted_at')
                ->sum(DB::raw('COALESCE(so_buoi_hoc, 0)'));

            if ($programTotal > 0) {
                return $programTotal;
            }

            $definitions = DB::table('table_center_program_hocphan AS ph')
                ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
                ->whereIn('ph.program_id', $programIds)
                ->get([
                    'm.so_buoi',
                    DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'),
                ]);

            $definitionTotal = $definitions->sum(function (object $row): int {
                $sessions = json_decode((string)($row->sessions_json ?? ''), true);

                if (is_array($sessions) && count($sessions) > 0) {
                    return count($sessions);
                }

                return max(0, (int)($row->so_buoi ?? 0));
            });

            if ($definitionTotal > 0) {
                return (int)$definitionTotal;
            }
        }

        if (!empty($class->khoa_hoc_id)) {
            $courseTotal = (int)DB::table('table_center_khoa_hoc')
                ->where('id', (int)$class->khoa_hoc_id)
                ->value('so_bai_hoc');

            if ($courseTotal > 0) {
                return $courseTotal;
            }
        }

        if (!empty($class->id_hocphan)) {
            $subjectTotal = (int)DB::table('table_center_monhoc')
                ->where('id', (int)$class->id_hocphan)
                ->value('so_buoi');

            if ($subjectTotal > 0) {
                return $subjectTotal;
            }
        }

        return 0;
    }

    /**
     * Get completed lesson items for detail modal.
     *
     * @param Collection $lessons
     * @param array $progressIds
     *
     * @return array
     */
    private function getCompletedLessonItems(Collection $lessons, array $progressIds): array
    {
        return $lessons
            ->reject(fn ($lesson) => !empty($lesson->is_program_exam))
            ->filter(fn ($lesson) => $this->isLessonComplete($lesson, $progressIds))
            ->map(fn ($lesson) => [
                'title' => $lesson->title ?? $lesson->ten ?? $lesson->tieu_de ?? 'Nội dung học',
                'type' => $this->lessonTypeLabel((string)($lesson->content_type ?? 'lesson')),
            ])
            ->values()
            ->toArray();
    }

    /**
     * Get attended live sessions for detail modal.
     *
     * @param Collection $sessions
     * @param string $masv
     * @param int $classId
     *
     * @return array
     */
    private function getCompletedLiveItems(Collection $sessions, string $masv, int $classId): array
    {
        if ($sessions->isEmpty()) {
            return [];
        }

        $sessionIds = $sessions->pluck('id')->map(fn ($id) => (int)$id)->all();
        $sessionCountsByDate = $sessions
            ->groupBy(fn ($session) => substr((string)$session->ngay_hoc, 0, 10))
            ->map(fn ($group): int => $group->count());
        $dates = $sessions->pluck('ngay_hoc')->map(fn ($date) => substr((string)$date, 0, 10))->unique()->values();
        $hasSessionId = $this->hasAttendanceSessionId();

        $attendanceQuery = DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->whereIn('ngay', $dates->all())
            ->whereIn('trang_thai', ['present', 'late'])
            ->select(['ngay', 'trang_thai']);

        if ($hasSessionId) {
            $attendanceQuery->addSelect('session_id');
        }

        $attendances = $attendanceQuery->get();
        $attendedSessionStatuses = [];
        $legacyAttendedDates = [];

        foreach ($attendances as $attendance) {
            $attendanceSessionId = $hasSessionId ? (int)($attendance->session_id ?? 0) : 0;

            if ($attendanceSessionId > 0 && in_array($attendanceSessionId, $sessionIds, true)) {
                $attendedSessionStatuses[$attendanceSessionId] = $attendance->trang_thai;

                continue;
            }

            $legacyAttendedDates[substr((string)$attendance->ngay, 0, 10)] = $attendance->trang_thai;
        }

        return $sessions
            ->filter(function ($session) use ($attendedSessionStatuses, $legacyAttendedDates, $sessionCountsByDate): bool {
                $sessionId = (int)$session->id;
                $sessionDate = substr((string)$session->ngay_hoc, 0, 10);

                return isset($attendedSessionStatuses[$sessionId])
                    || (1 === $sessionCountsByDate->get($sessionDate, 0) && isset($legacyAttendedDates[$sessionDate]));
            })
            ->map(fn ($session) => [
                'title' => $this->liveSessionTitle($session),
                'date' => substr((string)$session->ngay_hoc, 0, 10),
                'time' => trim((string)($session->gio_bat_dau ?? '') . (!empty($session->gio_ket_thuc) ? ' - ' . $session->gio_ket_thuc : '')),
                'platform' => $this->platformLabel((string)$session->platform),
                'status' => $attendedSessionStatuses[(int)$session->id]
                    ?? ($legacyAttendedDates[substr((string)$session->ngay_hoc, 0, 10)] ?? null),
            ])
            ->values()
            ->toArray();
    }

    /**
     * Check whether a lesson is complete.
     *
     * @param object $lesson
     * @param array $progressIds
     *
     * @return bool
     */
    private function isLessonComplete(object $lesson, array $progressIds): bool
    {
        if (!empty($lesson->is_assessment_gate)) {
            return !empty($lesson->is_passed_gate);
        }

        $progressId = $lesson->id ?? $lesson->source_id ?? $lesson->baigiang_id ?? null;

        return $progressId && in_array((int)$progressId, $progressIds, true);
    }

    /**
     * Get live session title.
     *
     * @param object $session
     *
     * @return string
     */
    private function liveSessionTitle(object $session): string
    {
        $title = trim((string)($session->noi_dung_giang ?? ''));

        if ('' !== $title) {
            return $title;
        }

        $note = trim((string)($session->ghi_chu ?? ''));

        return '' !== $note ? $note : 'Buổi học trực tuyến';
    }

    /**
     * Get lesson type label.
     *
     * @param string $type
     *
     * @return string
     */
    private function lessonTypeLabel(string $type): string
    {
        return match ($type) {
            'video', 'bg' => 'Video',
            'homework' => 'Bài tập',
            'quiz' => 'Quiz',
            'center_exam' => 'Bài thi',
            'document' => 'Tài liệu',
            default => 'Bài học',
        };
    }

    /**
     * Get platform label.
     *
     * @param string $platform
     *
     * @return string
     */
    private function platformLabel(string $platform): string
    {
        return MeetingAccessService::getPlatformInfo($platform)['label'];
    }

    /**
     * Calculate mixed progress using only configured streams.
     *
     * @param int $videoDone
     * @param int $videoTotal
     * @param int $liveDone
     * @param int $liveTotal
     *
     * @return float
     */
    private function calculateOverallPercent(int $videoDone, int $videoTotal, int $liveDone, int $liveTotal): float
    {
        $total = $videoTotal + $liveTotal;

        if ($total <= 0) {
            return 0;
        }

        return round(($videoDone + $liveDone) / $total * 100, 1);
    }

    /**
     * Get attendance threshold from class online config.
     *
     * @param object $class
     *
     * @return int
     */
    private function getAttendanceThreshold(object $class): int
    {
        $config = json_decode((string)($class->cau_hinh_truc_tuyen ?? ''), true) ?: [];
        $threshold = $config['attendance_threshold_percent']
            ?? $config['ti_le_diem_danh']
            ?? $config['phan_tram_co_mat']
            ?? $config['min_attendance_percent']
            ?? 70;

        return max(1, min(100, (int)$threshold));
    }

    /**
     * Get supported live class platforms.
     *
     * @return array
     */
    private function livePlatforms(): array
    {
        return [
            MeetingPlatformConstants::ZOOM,
            MeetingPlatformConstants::WEBRTC,
            MeetingPlatformConstants::JITSI,
            MeetingPlatformConstants::BBB,
            MeetingPlatformConstants::GOOGLE_MEET,
            MeetingPlatformConstants::EXTERNAL,
            MeetingPlatformConstants::LINK,
        ];
    }

    /**
     * Calculate percent.
     *
     * @param int $done
     * @param int $total
     *
     * @return float
     */
    private function percent(int $done, int $total): float
    {
        return $total > 0 ? round($done / $total * 100, 1) : 0;
    }

    /**
     * Paginate class reports while preserving the report totals.
     *
     * @param Collection $classReports
     *
     * @return LengthAwarePaginator
     */
    private function paginateClassReports(Collection $classReports): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage('page');

        return new LengthAwarePaginator(
            $classReports->forPage($page, self::REPORT_CLASSES_PER_PAGE)->values(),
            $classReports->count(),
            self::REPORT_CLASSES_PER_PAGE,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );
    }

    /**
     * Check whether a class is currently in progress and has learning content.
     *
     * @param array $classReport
     *
     * @return bool
     */
    private function shouldDisplayCurrentClass(array $classReport): bool
    {
        return 'active' === $classReport['status']['type']
            && ((int)$classReport['video']['total'] > 0 || (int)$classReport['live']['total'] > 0);
    }

    /**
     * Check whether attendance records store their scheduled session id.
     *
     * @return bool
     */
    private function hasAttendanceSessionId(): bool
    {
        return $this->attendanceHasSessionId ??= Schema::hasColumn('table_center_diemdanh', 'session_id');
    }

    /**
     * Format a class lifecycle status for the student report.
     *
     * @param string $status
     *
     * @return array
     */
    private function classStatus(string $status): array
    {
        return match ($status) {
            CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
            CenterClassAssignmentConstants::CLASS_STATUS_IN_PROGRESS,
            CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE_LEGACY => [
                'label' => 'Đang học',
                'type' => 'active',
            ],
            CenterClassAssignmentConstants::CLASS_STATUS_UPCOMING => [
                'label' => 'Sắp diễn ra',
                'type' => 'upcoming',
            ],
            CenterClassAssignmentConstants::CLASS_STATUS_COMPLETED,
            CenterClassAssignmentConstants::CLASS_STATUS_COMPLETED_LEGACY => [
                'label' => 'Đã kết thúc',
                'type' => 'completed',
            ],
            CenterClassAssignmentConstants::CLASS_STATUS_LOCKED => [
                'label' => 'Đã khóa',
                'type' => 'locked',
            ],
            CenterClassAssignmentConstants::CLASS_STATUS_CANCELLED => [
                'label' => 'Đã hủy',
                'type' => 'cancelled',
            ],
            'draft' => [
                'label' => 'Chưa mở',
                'type' => 'upcoming',
            ],
            default => [
                'label' => 'Chưa cấu hình',
                'type' => 'unknown',
            ],
        };
    }
}
