<?php

namespace App\Handler\Center\LopHoc;

use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\CenterReservationRepository;
use App\Services\Api\HocVienAssetService;
use App\Services\Center\LiveSessionCardService;
use App\Services\Center\CenterClassLearningConfigService;
use App\Services\Center\CenterClassStatusHelper;
use App\Services\Center\CourseEnrollmentSyncService;
use App\Services\Center\JlptCertificateLeaderboardService;
use App\Services\Center\JlptExamLeaderboardService;
use App\Services\Center\StudentCurriculumService;
use App\Services\MeetingAccessService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class SinhVienLopHocHandler
{
    public function __construct(
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly CenterClassLearningConfigService $learningConfigService,
        private readonly CourseEnrollmentSyncService $courseEnrollmentSyncService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly CenterReservationRepository $reservationRepository,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly CenterClassroomWorkspaceRepository $classroomWorkspaceRepository,
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassStatusHelper $statusHelper,
        private readonly HocVienAssetService $assetService,
        private readonly JlptExamLeaderboardService $examLeaderboardService,
        private readonly JlptCertificateLeaderboardService $certificateLeaderboardService,
        private readonly LiveSessionCardService $liveSessionCardService
    ) {
    }

    /**
     * Build the join card of the student's current or next session today.
     *
     * @param Collection $sessions
     * @param object|null $lhp
     *
     * @return array|null
     */
    public function getTodayJoinCard(Collection $sessions, ?object $lhp): ?array
    {
        $sessions->each(static function (object $session) use ($lhp): void {
            $session->ten_lop ??= $lhp->ten_lop ?? '';
            $session->cau_hinh_truc_tuyen ??= $lhp->cau_hinh_truc_tuyen ?? null;
        });

        return collect($this->liveSessionCardService->buildTodayCards(
            $sessions,
            null,
            CenterMeetingAccessConstants::ROLE_STUDENT
        ))->first(static fn (array $card): bool => !$card['is_final']);
    }

    /**
     * Get exam leaderboard copy for the class detail view.
     *
     * @return array
     */
    public function getExamLeaderboardViewCopy(): array
    {
        return $this->examLeaderboardService->getViewCopy();
    }

    /**
     * Get certificate leaderboard copy for the class detail view.
     *
     * @return array
     */
    public function getCertificateLeaderboardViewCopy(): array
    {
        return $this->certificateLeaderboardService->getViewCopy();
    }

    /**
     * Get teaching documents for the configured programs.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getTaiLieuForPrograms(array $programIds): Collection
    {
        $programIds = array_values(array_unique(array_filter(array_map('intval', $programIds))));

        if (empty($programIds)) {
            return collect();
        }

        return $this->classRepository
            ->getPublicMaterialsForPrograms($programIds)
            ->map(static function (object $material): object {
                $material->ten_monhoc = CenterClassroomWorkspaceConstants::PROGRAM_LIBRARY_MATERIAL_LABEL;

                return $material;
            })
            ->values();
    }

    /**
     * Get learning materials from the class program sessions.
     *
     * @param object $lhp
     *
     * @return Collection
     */
    public function getLearningMaterialsForClass(object $lhp): Collection
    {
        return $this->getLearningContentGroupsForClass($lhp)['materials'];
    }

    /**
     * Get materials attached to individual online sessions in a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getSessionMaterialsForClass(int $classId): Collection
    {
        return $this->classroomWorkspaceRepository
            ->getMaterialsForClass($classId)
            ->map(function (object $material): object {
                $material->ten = $material->file_name ?: $material->display_name;
                $material->loai = $material->material_type;
                $material->session_context = $this->formatSessionMaterialContext($material);
                $material->url = $this->studentBaseUrl()
                    . '/classroom/' . (int)$material->online_session_id
                    . '/workspace/materials/' . (int)$material->id . '/download';

                return $material;
            })
            ->values();
    }

    /**
     * Get learning contents grouped by content type.
     *
     * @param object $lhp
     *
     * @return array
     */
    public function getLearningContentGroupsForClass(object $lhp): array
    {
        $groups = [
            'lectures' => collect(),
            'materials' => collect(),
            'tests' => collect(),
            'homework' => collect(),
        ];
        $classId = (int)($lhp->id ?? 0);

        if (!$classId) {
            return $groups;
        }

        foreach ($this->studentCurriculumService->getCurriculum($classId) as $chapter) {
            foreach (collect($chapter->lessons ?? []) as $lesson) {
                $content = $this->mapCurriculumLessonToContentGroupItem(
                    $lesson,
                    (string)($chapter->subject_name ?? $chapter->program_name ?? 'Chương trình')
                );

                if ($content) {
                    $groups[$content->group]->push($content);
                }
            }
        }

        $groups['materials'] = $groups['materials']
            ->concat($this->studentCurriculumService->getClassSubjectMaterials($classId))
            ->concat($this->getTaiLieuForPrograms(
                $this->studentCurriculumService->getClassProgramIds($lhp)
            ))
            ->unique(fn (object $item): string => (string)($item->file_path ?? $item->url ?? $item->id ?? ''))
            ->map(function (object $item): object {
                $item->download_url = $this->assetService->buildMaterialDownloadUrl($item);

                return $item;
            })
            ->values();

        return $groups;
    }

    /**
     * Get programs configured for the class.
     *
     * @param object $lhp
     *
     * @return Collection
     */
    public function getProgramsForClass(object $lhp): Collection
    {
        $programIds = $this->studentCurriculumService->getClassProgramIds($lhp);
        $snapshot = !empty($lhp->id)
            ? $this->classRepository->getClassCurriculumSnapshot((int)$lhp->id)
            : null;

        if (is_array($snapshot) && array_key_exists('program_ids', $snapshot)) {
            $programIds = array_values(array_unique(array_filter(array_map(
                'intval',
                $snapshot['program_ids']
            ))));
        }

        if (empty($programIds)) {
            return collect();
        }

        $programs = $this->classRepository->getCurriculumPrograms($programIds);
        $sessionCounts = $this->classRepository->getProgramSessionDefinitions($programIds)
            ->groupBy('program_id')
            ->map(fn (Collection $subjects): int => $subjects->sum(
                function (object $subject): int {
                    $sessions = json_decode((string)$subject->sessions_json, true);

                    return is_array($sessions) ? count($sessions) : 0;
                }
            ));

        return collect($programIds)
            ->map(function (int $id) use ($programs, $sessionCounts): ?object {
                $program = $programs->get($id);

                if ($program) {
                    $program->session_count = (int)($sessionCounts->get($id) ?? 0);
                }

                return $program;
            })
            ->filter()
            ->values();
    }

    /**
     * Build mobile join metadata for a class session.
     *
     * @param object $session
     *
     * @return array
     */
    public function getMobileSessionAccess(object $session): array
    {
        if (CenterLearningModeConstants::OFFLINE_MODE === ($session->learning_mode ?? null)) {
            $access = $this->meetingAccessService->getAccessStatus(
                $session,
                CenterMeetingAccessConstants::ROLE_STUDENT
            );
            $access['accessible'] = false;

            return [
                'learning_mode' => CenterLearningModeConstants::OFFLINE_MODE,
                'room_name' => trim((string)($session->phong_hoc ?? $session->phong ?? '')) ?: null,
                'room_type' => 'offline',
                'platform' => 'offline',
                'meeting_url' => null,
                'join_endpoint' => null,
                'access' => $access,
            ];
        }

        $platform = trim((string)($session->meeting_platform ?? $session->room_type ?? ''));

        if ('' === $platform) {
            $platform = MeetingPlatformConstants::EXTERNAL;
        }

        $metadata = [
            'learning_mode' => $session->learning_mode ?? CenterLearningModeConstants::ONLINE_MODE,
            'platform' => $platform,
            'join_endpoint' => route('api.v1.live-sessions.join', ['id' => (int)$session->id], false),
            'access' => $this->meetingAccessService->getAccessStatus(
                $session,
                CenterMeetingAccessConstants::ROLE_STUDENT
            ),
        ];

        if (MeetingPlatformConstants::BBB === $platform) {
            $metadata['meeting_url'] = null;
        }

        return $metadata;
    }

    /**
     * Get detailed information for a specific class.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getClassDetail(int $id): ?object
    {
        $lhp = DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->where('c.id', $id)
            ->whereNull('c.deleted_at')
            ->select(
                'c.*',
                'hp.tenhocphan',
                'hp.mahocphan',
                DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv")
            )
            ->first();

        if (!$lhp) {
            return null;
        }

        $config = DB::table('table_center_classroom_config')
            ->where('center_lhp_id', $id)
            ->first(['room_type']);

        $lhp->room_type = $config->room_type ?? 'other';
        $lhp->ten_khoa_hoc = null;
        $lhp->khoa_hoc_id_val = $lhp->khoa_hoc_id ?? null;

        if (!empty($lhp->khoa_hoc_id)) {
            $kh = DB::table('table_center_khoa_hoc')->where('id', $lhp->khoa_hoc_id)->first();

            if ($kh) {
                $lhp->ten_khoa_hoc = $kh->ten;
            }
        }

        $programNames = $this->getProgramsForClass($lhp)->pluck('ten')->filter()->values();
        $lhp->ten_chuong_trinh = $programNames->isNotEmpty() ? $programNames->implode(', ') : null;
        $lhp->learning_modes = $this->learningConfigService->resolveLearningModes($lhp);
        $lhp->company = $this->classRepository->getClassCompany($id);

        return $lhp;
    }

    /**
     * Get a class detail when the student is enrolled in that class.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentClassDetail(int $classId, string $masv): ?object
    {
        $enrolledClassIds = $this->courseEnrollmentSyncService->syncStudentCourseAccess($masv);

        if (!in_array($classId, $enrolledClassIds, true)) {
            return null;
        }

        return $this->getClassDetail($classId);
    }

    /**
     * Get the student's active reservation for a class.
     *
     * @param int $classId
     * @param string $studentCode
     *
     * @return object|null
     */
    public function getActiveStudentReservation(int $classId, string $studentCode): ?object
    {
        return $this->reservationRepository->getActiveReservationsForStudentClasses(
            $studentCode,
            [$classId],
            Carbon::today()->toDateString()
        )->get($classId);
    }

    /**
     * Get program details by ID.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function getProgram(int $programId): ?object
    {
        return DB::table('table_center_program')
            ->where('id', $programId)
            ->first();
    }

    /**
     * Get curriculum for a class.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getCurriculum(int $lhpId): Collection
    {
        return $this->studentCurriculumService->getCurriculum($lhpId);
    }

    /**
     * Get all teaching sessions for a class.
     *
     * @param int $lhpId
     * @param object|null $lhp
     *
     * @return Collection<int, stdClass>
     */
    public function getSessions(int $lhpId, ?object $lhp = null): Collection
    {
        $lhp = $lhp ?: $this->getClassDetail($lhpId);
        $recordingsBySession = $this->classroomRecordingRepository
            ->getLatestCompletedBySessionForClass($lhpId);

        $sessions = $this->onlineSessionRepository
            ->getClassSessionsForView($lhpId)
            ->reject(static function (stdClass $session): bool {
                $status = strtolower(trim((string)($session->trang_thai ?? '')));

                return in_array($status, [
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                ], true);
            })
            ->values();

        if ($lhp && !empty($lhp->ngay_ket_thuc)) {
            $statusInfo = $this->statusHelper->resolveClassStatus($lhp);

            if (!empty($statusInfo['is_ended'])) {
                $sessions = $sessions->filter(static function (stdClass $session) use ($lhp) {
                    $sessionDate = $session->ngay_hoc ?? $session->ngay ?? '';

                    return $sessionDate <= $lhp->ngay_ket_thuc;
                });
            }
        }

        return $sessions
            ->sortBy('ngay_hoc')
            ->values()
            ->map(function (stdClass $session) use ($recordingsBySession) {
                $isOnline = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode;
                $session->meeting_view = $isOnline
                    ? $this->meetingAccessService->getSessionViewData(
                        $session,
                        CenterMeetingAccessConstants::ROLE_STUDENT,
                        null,
                        false,
                        'sv.center.classroom.join'
                    )
                    : $this->buildOfflineSessionView($session);
                $session->recording_view = $isOnline
                    ? $this->resolveRecordingView(
                        $session,
                        $recordingsBySession->get((int)$session->id)
                    )
                    : $this->emptyRecordingView();

                return $session;
            });
    }

    /**
     * Get student progress information.
     *
     * @param int $lhpId
     * @param string $maSV
     *
     * @return array
     */
    public function getProgress(int $lhpId, string $maSV): array
    {
        $curriculum = $this->studentCurriculumService->getCurriculum($lhpId);
        $summary = $this->studentCurriculumService->getProgressSummary(
            $this->studentCurriculumService->flattenLessons($curriculum),
            $maSV,
            $lhpId
        );

        return [
            'total' => $summary['total'],
            'done' => $summary['done'],
            'percent' => $summary['percent'],
        ];
    }

    /**
     * Build the course context for the classroom UI.
     *
     * @param int $lhpId
     * @param string $maSV
     * @param object $lhp
     * @param Collection<int, stdClass> $sessions
     *
     * @return array<string, mixed>
     */
    public function getCourseContext(int $lhpId, string $maSV, object $lhp, Collection $sessions): array
    {
        $curriculum = $this->studentCurriculumService->getCurriculum($lhpId);
        $summary = $this->studentCurriculumService->getProgressSummary(
            $this->studentCurriculumService->flattenLessons($curriculum),
            $maSV,
            $lhpId
        );
        $lessons = $summary['lessons'];
        $nextSession = $sessions
            ->filter(fn ($s) => $this->isUpcomingOrLiveSession($s))
            ->sortBy(fn ($s) => sprintf(
                '%s %s',
                $s->ngay ?? $s->ngay_hoc ?? '',
                $s->gio_bat_dau ?? '00:00:00'
            ))
            ->first();

        if ($nextSession) {
            $nextSession->is_live = $this->isLiveSession($nextSession);
            $lhp->next_session = $nextSession;
        }

        $lhp->resolved_status = $this->statusHelper->resolveClassStatus($lhp);

        return [
            'lhp' => $lhp,
            'lessons' => $lessons,
            'progressIds' => $summary['progressIds'],
            'totalL' => $summary['total'],
            'doneL' => $summary['done'],
            'pctL' => $summary['percent'],
            'nextSession' => $nextSession,
        ];
    }

    /**
     * Get published teacher evaluations for a student.
     *
     * @param int $classId
     * @param string $maSV
     *
     * @return Collection
     */
    public function getTeacherEvaluationsForStudent(int $classId, string $maSV): Collection
    {
        $rows = DB::table('table_center_danh_gia AS dg')
            ->leftJoin('table_center_online_session AS os', 'dg.online_session_id', '=', 'os.id')
            ->leftJoin('table_center_lich_day AS ld', 'dg.lich_day_id', '=', 'ld.id')
            ->leftJoin('table_center_lophocphan AS l', 'dg.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->where('dg.center_lhp_id', $classId)
            ->where('dg.email_or_masv', $maSV)
            ->where('dg.nguoi_danh_gia', 'gv')
            ->where('dg.moderation_status', 'published')
            ->select([
                'dg.id',
                'dg.diem_so',
                'dg.nhan_xet',
                'dg.gop_y',
                'dg.created_at',
                'dg.online_session_id',
                'dg.lich_day_id',
                DB::raw('COALESCE(os.ngay_hoc, ld.ngay) AS session_date'),
                DB::raw('COALESCE(os.gio_bat_dau, ld.gio_bat_dau) AS gio_bat_dau'),
                DB::raw('COALESCE(os.gio_ket_thuc, ld.gio_ket_thuc) AS gio_ket_thuc'),
                DB::raw("COALESCE(os.noi_dung_giang, ld.noi_dung, 'Buổi học') AS session_title"),
                DB::raw("TRIM(CONCAT_WS(' ', gv.hodem, gv.ten)) AS gv_name"),
            ])
            ->orderByDesc(DB::raw('COALESCE(os.ngay_hoc, ld.ngay)'))
            ->orderByDesc('dg.id')
            ->get();

        return $rows->map(function (stdClass $row): stdClass {
            $rawDiem = (float)$row->diem_so;
            $score5 = $rawDiem > 5.0 ? $rawDiem / 2.0 : $rawDiem;
            $row->score = number_format(min(5, max(1, $score5)), 1);
            $row->date_display = $row->session_date ? Carbon::parse($row->session_date)->format('d/m/Y') : '—';
            $row->time_display = ($row->gio_bat_dau && $row->gio_ket_thuc)
                ? (substr($row->gio_bat_dau, 0, 5) . ' – ' . substr($row->gio_ket_thuc, 0, 5))
                : '';
            $row->created_at_display = $row->created_at ? Carbon::parse($row->created_at)->format('H:i · d/m/Y') : '—';
            $row->criteria = $this->parseEvaluationCriteria($row->nhan_xet ?? null);
            $row->session_lookup_id = (int)($row->online_session_id ?: $row->lich_day_id);

            return $row;
        })->keyBy('session_lookup_id');
    }

    /**
     * Get student's own course review and approved review summary.
     *
     * @param int $courseId
     * @param string $masv
     *
     * @return array
     */
    public function getCourseReviewSummary(int $courseId, string $masv): array
    {
        $mySvReview = DB::table('table_center_reviews')
            ->where('masv', $masv)
            ->where('khoa_hoc_id', $courseId)
            ->first();
        $courseAvg = DB::table('table_center_reviews')
            ->where('khoa_hoc_id', $courseId)
            ->where('is_approved', 1)
            ->avg('rating');
        $courseReviewCount = DB::table('table_center_reviews')
            ->where('khoa_hoc_id', $courseId)
            ->where('is_approved', 1)
            ->count();

        return compact('mySvReview', 'courseAvg', 'courseReviewCount');
    }

    /**
     * Check whether a session should be shown as the current or next session.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isUpcomingOrLiveSession(object $session): bool
    {
        if ($this->isClosedSessionStatus($session->trang_thai ?? null)) {
            return false;
        }

        $sessionDate = $session->ngay ?? $session->ngay_hoc ?? '';
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        if ($sessionDate < $today) {
            return false;
        }

        if ($sessionDate === $today && ($session->gio_ket_thuc ?? '23:59:59') < $nowTime) {
            return false;
        }

        return true;
    }

    /**
     * Check whether a session is live now.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isLiveSession(object $session): bool
    {
        if ($this->isClosedSessionStatus($session->trang_thai ?? null)) {
            return false;
        }

        $sessionDate = $session->ngay ?? $session->ngay_hoc ?? '';
        $today = now()->toDateString();
        $nowTime = now()->format('H:i:s');

        return $sessionDate === $today
            && ($session->gio_bat_dau ?? '00:00:00') <= $nowTime
            && ($session->gio_ket_thuc ?? '23:59:59') >= $nowTime;
    }

    /**
     * Check whether a session status is closed.
     *
     * @param string|null $status
     *
     * @return bool
     */
    private function isClosedSessionStatus(?string $status): bool
    {
        return in_array($status, ['da_hoc', 'completed', 'da_ket_thuc', 'huy', 'cancelled', 'da_huy'], true);
    }

    /**
     * Get the base URL for student pages.
     *
     * @return string
     */
    private function studentBaseUrl(): string
    {
        return config('app.is_center') ? '/hoc-vien' : '/sv/center';
    }

    /**
     * Format the session context for a session material.
     *
     * @param object $material
     *
     * @return string
     */
    private function formatSessionMaterialContext(object $material): string
    {
        $date = $material->ngay_hoc ?: 'Chưa xếp ngày';
        $start = $material->gio_bat_dau ? substr((string)$material->gio_bat_dau, 0, 5) : null;
        $end = $material->gio_ket_thuc ? substr((string)$material->gio_ket_thuc, 0, 5) : null;
        $time = $start && $end ? " · {$start}–{$end}" : '';

        return "Buổi {$date}{$time}";
    }

    /**
     * Map a normalized curriculum lesson to its student content group.
     *
     * @param object $lesson
     * @param string $subjectName
     *
     * @return object|null
     */
    private function mapCurriculumLessonToContentGroupItem(object $lesson, string $subjectName): ?object
    {
        $type = strtolower((string)($lesson->content_type ?? ''));
        $group = match ($type) {
            'video', 'audio', 'scorm', 'xapi' => 'lectures',
            'document', 'doc', 'docx', 'pdf', 'ppt', 'pptx', 'word', 'excel', 'xls', 'xlsx', 'zip', 'file' => 'materials',
            'quiz', 'center_exam', 'exam', 'test' => 'tests',
            'homework', 'hw', 'bai_tap', 'center_hw' => 'homework',
            default => null,
        };

        if (!$group) {
            return null;
        }

        $sourceId = $lesson->source_id ?? $lesson->baigiang_id ?? $lesson->id ?? null;
        $url = (string)($lesson->content_url ?? $lesson->start_url ?? '');
        $durationSeconds = (int)($lesson->duration_seconds ?? 0);

        return (object)[
            'id' => is_numeric($sourceId) ? (int)$sourceId : null,
            'source_id' => is_numeric($sourceId) ? (int)$sourceId : null,
            'group' => $group,
            'ten' => (string)($lesson->title ?? 'Nội dung học'),
            'loai' => $type,
            'title' => (string)($lesson->title ?? 'Nội dung học'),
            'content_type' => $type,
            'ten_monhoc' => $subjectName,
            'url' => $url,
            'content_url' => $url,
            'file_path' => $url,
            'file_name' => $lesson->file_name ?? null,
            'file_size' => (int)($lesson->file_size ?? 0),
            'mo_ta' => $lesson->description ?? null,
            'description' => $lesson->description ?? null,
            'duration_minutes' => $durationSeconds > 0 ? (int)ceil($durationSeconds / 60) : null,
            'duration_seconds' => $durationSeconds,
            'storage_type' => $lesson->bg_storage_type ?? null,
        ];
    }

    /**
     * Resolve the student recording playback link for a session.
     *
     * @param stdClass $session
     * @param stdClass|null $recording
     *
     * @return array{has_recording: bool, url: string|null, label: string}
     */
    private function resolveRecordingView(stdClass $session, ?stdClass $recording): array
    {
        $url = null;

        if ($recording && !empty($recording->id)) {
            $url = route('center.hv.recordings.stream', (int)$recording->id);
        } elseif (!empty($session->recording_url)) {
            $url = (string)$session->recording_url;
        }

        return [
            'has_recording' => null !== $url && '' !== $url,
            'url' => $url,
            'label' => CenterClassroomRecordingConstants::STUDENT_PLAYBACK_LABEL,
        ];
    }

    /**
     * Build non-interactive display data for an offline class session.
     *
     * @param stdClass $session
     *
     * @return array
     */
    private function buildOfflineSessionView(stdClass $session): array
    {
        return [
            'access' => [
                'accessible' => false,
                'message' => '',
            ],
            'has_meeting_link' => false,
            'is_closed' => $this->meetingAccessService->isClosed($session),
            'join_url' => null,
            'platform' => CenterLearningModeConstants::OFFLINE_MODE,
            'platform_info' => [
                'label' => 'Trực tiếp',
                'icon' => 'fa-map-marker',
                'color' => '#2563eb',
                'bg' => '#eff6ff',
            ],
        ];
    }

    /**
     * Build an empty recording payload for an offline class session.
     *
     * @return array
     */
    private function emptyRecordingView(): array
    {
        return [
            'has_recording' => false,
            'url' => null,
            'label' => CenterClassroomRecordingConstants::STUDENT_PLAYBACK_LABEL,
        ];
    }

    /**
     * Parse teacher evaluation criteria.
     *
     * @param string|null $nhanXet
     *
     * @return array|null
     */
    private function parseEvaluationCriteria(?string $nhanXet): ?array
    {
        if (!$nhanXet) {
            return null;
        }

        $parsed = json_decode($nhanXet, true);

        if (!is_array($parsed) || empty($parsed)) {
            return null;
        }

        $labels = [
            'prep' => 'Chuẩn bị bài',
            'interaction' => 'Tương tác',
            'vocab' => 'Từ vựng',
            'grammar' => 'Ngữ pháp',
            'pronounce' => 'Phát âm',
            'reflex' => 'Phản xạ',
            'comprehension' => 'Tiếp thu',
        ];

        $criteria = [];

        foreach ($labels as $key => $label) {
            if (isset($parsed[$key])) {
                $criteria[] = [
                    'key' => $key,
                    'label' => $label,
                    'score' => (float)$parsed[$key],
                ];
            }
        }

        return !empty($criteria) ? $criteria : null;
    }
}
