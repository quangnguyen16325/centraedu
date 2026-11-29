<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassSessionConstants;
use App\Repository\Center\BaoCaoRepository;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;

class CenterClassHistoryFormatterService
{
    public function __construct(
        private readonly BaoCaoRepository $repository,
        private readonly SessionTeachingHourService $teachingHourService,
        private readonly OnlineSessionEvaluationService $onlineSessionEvaluationService
    ) {
    }

    /**
     * Format class history session rows with teacher and student attendance evaluations.
     *
     * @param Collection $sessions
     * @param array $filters
     *
     * @return Collection
     */
    public function formatClassHistorySessions(Collection $sessions, array $filters): Collection
    {
        if ($sessions->isEmpty()) {
            return collect();
        }

        $sessionIds = $sessions->pluck('id')->unique()->all();
        $classIds = $sessions->pluck('center_lhp_id')->unique()->all();
        $dates = $sessions->pluck('ngay_hoc')->filter()->unique()->all();

        $studentsByClass = $this->repository->getClassHistoryStudentsByClassIds($classIds)->groupBy('center_lhp_id');
        $attendanceLogs = $this->repository->getClassHistoryAttendanceLogsForSessions($sessionIds)->groupBy('online_session_id');
        $recordingsBySession = $this->repository->getClassHistoryRecordingsForSessions($sessionIds)->keyBy('session_id');
        $manualAttendance = $this->repository->getClassHistoryManualAttendance($sessionIds, $classIds, $dates);
        $sessionCountsByClassDate = $this->repository
            ->getClassHistorySessionCountsByClassAndDates($classIds, $dates)
            ->keyBy(fn ($session) => $session->center_lhp_id . '_' . $session->ngay_hoc);

        $diemdanhBySessionKey = $manualAttendance['diemdanh']
            ->filter(fn ($attendance) => !empty($attendance->session_id))
            ->groupBy(fn ($attendance) => $attendance->session_id . '_' . $attendance->masv);
        $diemdanhByLegacyKey = $manualAttendance['diemdanh']
            ->filter(fn ($attendance) => empty($attendance->session_id))
            ->groupBy(fn ($attendance) => $attendance->center_lhp_id . '_' . $attendance->ngay . '_' . $attendance->masv);
        $vaoMuonBySessionKey = $manualAttendance['vao_muon']
            ->filter(fn ($lateEntry) => !empty($lateEntry->online_session_id))
            ->groupBy(fn ($lateEntry) => $lateEntry->online_session_id . '_' . ($lateEntry->email_or_masv ?? ''));
        $vaoMuonByLegacyKey = $manualAttendance['vao_muon']
            ->filter(fn ($lateEntry) => empty($lateEntry->online_session_id))
            ->groupBy(fn ($lateEntry) => $lateEntry->center_lhp_id . '_' . $lateEntry->ngay . '_' . ($lateEntry->email_or_masv ?? ''));

        $now = Carbon::now();
        $participantType = $filters['participant_type'] ?? null;

        return $sessions->map(function (object $s) use (
            $studentsByClass,
            $attendanceLogs,
            $recordingsBySession,
            $diemdanhBySessionKey,
            $diemdanhByLegacyKey,
            $vaoMuonBySessionKey,
            $vaoMuonByLegacyKey,
            $sessionCountsByClassDate,
            $now,
            $participantType,
            $filters
        ): object {
            $sessionId = (int)$s->id;
            $classId = (int)$s->center_lhp_id;
            $sessionDate = $s->ngay_hoc;
            $classDateKey = $classId . '_' . $sessionDate;
            $hasSingleSessionOnDate = 1 === (int)($sessionCountsByClassDate->get($classDateKey)->session_count ?? 0);
            $className = trim((string)($s->ten_lop ?: ($s->class_name ?? '')));
            $sLogs = $attendanceLogs->get($sessionId, collect());

            $slotStart = substr((string)($s->gio_bat_dau ?? ''), 0, 5);
            $slotEnd = substr((string)($s->gio_ket_thuc ?? ''), 0, 5);
            $sessionSlot = ($slotStart && $slotEnd) ? ($slotStart . ' - ' . $slotEnd) : ($slotStart ?: '—');

            $sObj = (object)[
                'duration_minutes' => $s->duration_minutes ?? null,
                'gio_bat_dau' => $s->gio_bat_dau,
                'gio_ket_thuc' => $s->gio_ket_thuc,
                'ngay_hoc' => $s->ngay_hoc,
                'ten_lop' => $className,
                'so_luong_toi_da' => $s->so_luong_toi_da ?? 0,
            ];
            $scheduledMinutes = $this->teachingHourService->getScheduledMinutes($sObj);

            if ($scheduledMinutes <= 0) {
                $scheduledMinutes = ($slotStart && $slotEnd)
                    ? max(1, (int)round(Carbon::parse($s->gio_bat_dau)->diffInMinutes(Carbon::parse($s->gio_ket_thuc))))
                    : 45;
            }
            $onlineConfig = is_string($s->cau_hinh_truc_tuyen ?? null)
                ? (json_decode($s->cau_hinh_truc_tuyen, true) ?: [])
                : (is_array($s->cau_hinh_truc_tuyen ?? null) ? $s->cau_hinh_truc_tuyen : []);
            $offlineConfig = is_string($s->cau_hinh_truc_tiep ?? null)
                ? (json_decode($s->cau_hinh_truc_tiep, true) ?: [])
                : (is_array($s->cau_hinh_truc_tiep ?? null) ? $s->cau_hinh_truc_tiep : []);

            $teacherRequiredMinutes = isset($onlineConfig['gv_hoan_thanh']) && is_numeric($onlineConfig['gv_hoan_thanh']) && (int)$onlineConfig['gv_hoan_thanh'] > 0
                ? (int)$onlineConfig['gv_hoan_thanh']
                : (isset($offlineConfig['gv_hoan_thanh']) && is_numeric($offlineConfig['gv_hoan_thanh']) && (int)$offlineConfig['gv_hoan_thanh'] > 0
                    ? (int)$offlineConfig['gv_hoan_thanh']
                    : 30);
            $studentRequiredMinutes = isset($onlineConfig['sv_hoan_thanh']) && is_numeric($onlineConfig['sv_hoan_thanh']) && (int)$onlineConfig['sv_hoan_thanh'] > 0
                ? (int)$onlineConfig['sv_hoan_thanh']
                : (isset($offlineConfig['sv_hoan_thanh']) && is_numeric($offlineConfig['sv_hoan_thanh']) && (int)$offlineConfig['sv_hoan_thanh'] > 0
                    ? (int)$offlineConfig['sv_hoan_thanh']
                    : 30);
            $teacherAllowedLateMinutes = isset($onlineConfig['gv_vao_truoc']) && is_numeric($onlineConfig['gv_vao_truoc'])
                ? max(0, (int)$onlineConfig['gv_vao_truoc'])
                : (isset($offlineConfig['gv_vao_truoc']) && is_numeric($offlineConfig['gv_vao_truoc'])
                    ? max(0, (int)$offlineConfig['gv_vao_truoc'])
                    : 15);
            $studentAllowedLateMinutes = isset($onlineConfig['sv_vao_truoc']) && is_numeric($onlineConfig['sv_vao_truoc'])
                ? max(0, (int)$onlineConfig['sv_vao_truoc'])
                : (isset($offlineConfig['sv_vao_truoc']) && is_numeric($offlineConfig['sv_vao_truoc'])
                    ? max(0, (int)$offlineConfig['sv_vao_truoc'])
                    : 10);

            $sessionStart = null;
            $sessionEnd = null;
            $isPast = false;

            if (!empty($sessionDate)) {
                try {
                    $startStr = $s->gio_bat_dau ? ($sessionDate . ' ' . $s->gio_bat_dau) : ($sessionDate . ' 00:00:00');
                    $sessionStart = Carbon::parse($startStr);

                    if ($s->gio_ket_thuc) {
                        $sessionEnd = Carbon::parse($sessionDate . ' ' . $s->gio_ket_thuc);
                    } elseif ($s->gio_bat_dau) {
                        $sessionEnd = $sessionStart->copy()->addMinutes($scheduledMinutes > 0 ? $scheduledMinutes : 45);
                    } else {
                        $sessionEnd = Carbon::parse($sessionDate . ' 23:59:59');
                    }

                    if ($now->gt($sessionEnd)) {
                        $isPast = true;
                    }
                } catch (Exception) {
                }
            }

            $rec = $recordingsBySession->get($sessionId);
            $hasRecording = !empty($s->recording_url) || ($rec && !empty($rec->id));
            $recordingUrl = $s->recording_url ?: ($rec ? ($rec->drive_url ?: ($rec->file_url ?: url('/admincp/center/recordings/stream/' . $rec->id))) : null);

            $isClassEnded = in_array((string)($s->class_status ?? ''), ['locked', 'da_khoa', 'khoa', 'da_ket_thuc', 'completed', 'da_hoan_thanh', 'closed', 'da_dong'], true)
                || (!empty($s->class_end_date) && Carbon::parse($s->class_end_date)->endOfDay()->isPast());
            $isSessionEnded = $isPast
                || !empty($s->actual_end_at)
                || in_array($s->trang_thai, ['da_hoc', 'completed', 'thanh_cong', 'da_ket_thuc'], true);
            $isCompleted = $isSessionEnded || $isClassEnded;
            $isSessionCancelled = in_array($s->trang_thai, ['huy', 'cancelled', 'da_huy'], true);
            $isStarted = $sessionStart ? $now->gte($sessionStart) : false;
            $isSessionLive = !$isCompleted && !$isSessionCancelled && (
                in_array($s->trang_thai, ['dang_hoc', 'in_progress'], true)
                || !empty($s->actual_start_at)
                || ($isStarted && !$isPast)
            );
            $effectiveEnd = $s->actual_end_at ? Carbon::parse($s->actual_end_at) : ($isPast ? $sessionEnd : $now);

            $participants = collect();
            $completedStudentCount = 0;
            $teacherLearnResult = '—';
            $lastTeacherLeave = null;

            $includeTeacher = empty($participantType) || 'all' === $participantType || BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER === $participantType;

            $sessionTeacherLogs = $sLogs->filter(function ($l) use ($s): bool {
                $isEmailMatch = !empty($l->participant_email) && !empty($s->gv_email) && strtolower((string)$l->participant_email) === strtolower((string)$s->gv_email);
                $isIdMatch = !empty($l->participant_id) && ((string)$l->participant_id === (string)$s->gv_id || (string)$l->participant_id === (string)$s->gv_code);
                $isNameMatch = !empty($l->participant_name) && !empty($s->gv_name) && str_contains(mb_strtolower((string)$l->participant_name), mb_strtolower((string)$s->gv_name));

                return $isEmailMatch || $isIdMatch || $isNameMatch;
            });

            if ($includeTeacher && (!empty($s->gv_id) || !empty($s->gv_email) || !empty($s->gv_name))) {
                $teacherLogs = $sessionTeacherLogs;

                $firstJoin = $teacherLogs->min('joined_at');
                $lastLeave = $teacherLogs->max('left_at');

                $durationSeconds = (int)$teacherLogs->sum(function ($l) use ($effectiveEnd) {
                    if (!empty($l->duration_seconds) && (int)$l->duration_seconds > 0) {
                        return (int)$l->duration_seconds;
                    }

                    if (!empty($l->joined_at)) {
                        try {
                            $leave = !empty($l->left_at) ? Carbon::parse($l->left_at) : $effectiveEnd;

                            if ($leave) {
                                return max(0, Carbon::parse($l->joined_at)->diffInSeconds($leave));
                            }
                        } catch (Exception) {
                            return 0;
                        }
                    }

                    return 0;
                });

                if (!$durationSeconds && $firstJoin && $lastLeave) {
                    try {
                        $durationSeconds = max(0, Carbon::parse($firstJoin)->diffInSeconds(Carbon::parse($lastLeave)));
                    } catch (Exception) {
                    }
                }

                $lastTeacherLeave = $lastLeave;
                $hasTeacherJoin = !empty($firstJoin) || $durationSeconds > 0;
                $durationMinutes = (int)ceil($durationSeconds / 60);

                $teacherEvaluation = $this->onlineSessionEvaluationService->evaluateParticipant(
                    $hasTeacherJoin,
                    $firstJoin ? Carbon::parse($firstJoin) : null,
                    $lastLeave ? Carbon::parse($lastLeave) : null,
                    $durationSeconds,
                    $teacherRequiredMinutes,
                    $scheduledMinutes,
                    $sessionStart,
                    $sessionEnd,
                    $isCompleted,
                    $isSessionLive,
                    $teacherAllowedLateMinutes
                );
                $teacherAttStatus = $teacherEvaluation['attendance_status'];
                $teacherLearnResult = $teacherEvaluation['learning_result'];

                $teacherCode = trim((string)($s->gv_code ?: ('GV' . $s->gv_id)));
                $teacherName = trim((string)($s->gv_name ?: 'Giảng viên'));
                $teacherDisplayName = ('' !== $teacherCode && !str_starts_with($teacherName, $teacherCode))
                    ? ($teacherCode . ' - ' . $teacherName)
                    : $teacherName;

                $participants->push((object)[
                    'role' => 'Giảng viên',
                    'code' => $teacherCode,
                    'email' => $s->gv_email,
                    'account_identifier' => $s->gv_email ?: $teacherCode,
                    'account_name' => $teacherDisplayName,
                    'account_detail_url' => $this->buildClassHistoryTeacherDetailUrl(
                        $filters['from'] ?? null,
                        $filters['to'] ?? null,
                        $classId,
                        (int)$s->gv_id
                    ),
                    'attendance_status' => $teacherAttStatus,
                    'joined_at' => ($hasTeacherJoin && $firstJoin) ? Carbon::parse($firstJoin)->format('H:i:s') : '—',
                    'left_at' => ($hasTeacherJoin && $lastLeave && !$isSessionLive) ? Carbon::parse($lastLeave)->format('H:i:s') : '—',
                    'duration_label' => $hasTeacherJoin
                        ? $durationMinutes . '/' . $this->onlineSessionEvaluationService->effectiveRequiredMinutes($teacherRequiredMinutes, $scheduledMinutes) . ' phút'
                        : '—',
                    'duration_minutes' => $durationMinutes,
                    'learning_result' => $teacherLearnResult,
                    'attended' => $hasTeacherJoin,
                ]);
            }

            $enrolledStudents = $studentsByClass->get($classId, collect());
            $includeStudent = empty($participantType) || 'all' === $participantType || BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT === $participantType;

            if ($includeStudent) {
                foreach ($enrolledStudents as $sv) {
                    $masv = (string)$sv->masv;
                    $stLogs = $sLogs->filter(function ($l) use ($masv, $sv): bool {
                        return (string)($l->masv ?? '') === $masv
                            || (!empty($l->participant_email) && !empty($sv->email) && strtolower((string)$l->participant_email) === strtolower((string)$sv->email));
                    });

                    $stDiemDanh = $diemdanhBySessionKey->get($sessionId . '_' . $masv)?->first();
                    $stVaoMuon = $vaoMuonBySessionKey->get($sessionId . '_' . $masv)?->first();

                    if (!$stDiemDanh && $hasSingleSessionOnDate) {
                        $stDiemDanh = $diemdanhByLegacyKey->get($classDateKey . '_' . $masv)?->first();
                    }

                    if (!$stVaoMuon && $hasSingleSessionOnDate) {
                        $stVaoMuon = $vaoMuonByLegacyKey->get($classDateKey . '_' . $masv)?->first();
                    }
                    $stHasManualAttendance = $stDiemDanh && in_array((string)$stDiemDanh->trang_thai, ['1', 'co_mat', 'muon'], true);

                    $firstJoin = $stLogs->min('joined_at');

                    if (!$firstJoin && $stVaoMuon?->gio_vao) {
                        $firstJoin = $sessionDate . ' ' . $stVaoMuon->gio_vao;
                    } elseif (!$firstJoin && $stHasManualAttendance) {
                        if ('muon' === (string)$stDiemDanh->trang_thai && $slotStart) {
                            $firstJoin = $sessionDate . ' ' . Carbon::parse($slotStart)->addMinutes($studentAllowedLateMinutes + 1)->format('H:i:s');
                        } else {
                            $firstJoin = !empty($s->gio_bat_dau) ? ($sessionDate . ' ' . $s->gio_bat_dau) : ($sessionStart?->toDateTimeString());
                        }
                    }

                    $lastLeave = $stLogs->max('left_at');

                    if (!$lastLeave && !empty($s->actual_end_at)) {
                        $lastLeave = $s->actual_end_at;
                    } elseif (!$lastLeave && $lastTeacherLeave) {
                        $lastLeave = $lastTeacherLeave;
                    } elseif (!$lastLeave && $isPast && $sessionEnd) {
                        $lastLeave = !empty($s->gio_ket_thuc) ? ($sessionDate . ' ' . $s->gio_ket_thuc) : $sessionEnd->toDateTimeString();
                    }

                    $durationSeconds = (int)$stLogs->sum(function ($l) use ($effectiveEnd) {
                        if (!empty($l->duration_seconds) && (int)$l->duration_seconds > 0) {
                            return (int)$l->duration_seconds;
                        }

                        if (!empty($l->joined_at)) {
                            try {
                                $leave = !empty($l->left_at) ? Carbon::parse($l->left_at) : $effectiveEnd;

                                if ($leave) {
                                    return max(0, Carbon::parse($l->joined_at)->diffInSeconds($leave));
                                }
                            } catch (Exception) {
                                return 0;
                            }
                        }

                        return 0;
                    });

                    if (!$durationSeconds && $firstJoin && $lastLeave) {
                        try {
                            $durationSeconds = max(0, Carbon::parse($firstJoin)->diffInSeconds(Carbon::parse($lastLeave)));
                        } catch (Exception) {
                        }
                    }

                    $overlapSeconds = $this->onlineSessionEvaluationService->overlapWithTeacherSeconds($stLogs, $sessionTeacherLogs, $effectiveEnd);

                    if (null !== $overlapSeconds) {
                        $durationSeconds = $overlapSeconds;
                    }

                    if ($stHasManualAttendance && $durationSeconds <= 0) {
                        $durationSeconds = $scheduledMinutes * 60;
                    }

                    $hasStudentJoin = !empty($firstJoin) || $durationSeconds > 0 || $stHasManualAttendance;
                    $durationMinutes = (int)ceil($durationSeconds / 60);

                    $studentEvaluation = $this->onlineSessionEvaluationService->evaluateParticipant(
                        $hasStudentJoin,
                        $firstJoin ? Carbon::parse($firstJoin) : null,
                        $lastLeave ? Carbon::parse($lastLeave) : null,
                        $durationSeconds,
                        $studentRequiredMinutes,
                        $scheduledMinutes,
                        $sessionStart,
                        $sessionEnd,
                        $isCompleted,
                        $isSessionLive,
                        $studentAllowedLateMinutes
                    );
                    $studentAttStatus = $studentEvaluation['attendance_status'];
                    $studentLearnResult = $studentEvaluation['learning_result'];

                    if ('Hoàn thành' === $studentLearnResult) {
                        $completedStudentCount++;
                    }

                    $studentCode = trim($masv);
                    $studentName = trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? ''));
                    $studentDisplayName = ('' !== $studentCode && '' !== $studentName)
                        ? ($studentCode . ' - ' . $studentName)
                        : ($studentCode ?: $studentName);

                    $participants->push((object)[
                        'role' => 'Học viên',
                        'code' => $studentCode,
                        'email' => $sv->email,
                        'account_identifier' => $sv->email ?: $studentCode,
                        'account_name' => $studentDisplayName,
                        'account_detail_url' => $this->buildClassHistoryStudentDetailUrl(
                            $filters['from'] ?? null,
                            $filters['to'] ?? null,
                            $classId,
                            $masv
                        ),
                        'attendance_status' => $studentAttStatus,
                        'joined_at' => ($hasStudentJoin && $firstJoin) ? Carbon::parse($firstJoin)->format('H:i:s') : '—',
                        'left_at' => ($hasStudentJoin && $lastLeave && !$isSessionLive) ? Carbon::parse($lastLeave)->format('H:i:s') : '—',
                        'duration_label' => $hasStudentJoin
                            ? $durationMinutes . '/' . $this->onlineSessionEvaluationService->effectiveRequiredMinutes($studentRequiredMinutes, $scheduledMinutes) . ' phút'
                            : '—',
                        'duration_minutes' => $durationMinutes,
                        'learning_result' => $studentLearnResult,
                        'attended' => $hasStudentJoin,
                    ]);
                }
            }

            $sessionResult = $this->onlineSessionEvaluationService->evaluateSession(
                $isSessionCancelled,
                $isSessionLive,
                $isCompleted,
                $teacherLearnResult,
                $enrolledStudents->count(),
                $completedStudentCount
            );

            foreach ($participants as $p) {
                $p->session_result = $sessionResult;
            }

            $s->class_date = $sessionDate ? Carbon::parse($sessionDate)->format('d-m-Y') : '—';
            $s->session_slot = $sessionSlot;
            $s->class_name = $className;
            $s->scheduled_minutes = $scheduledMinutes;
            $s->recording_url = $hasRecording ? $recordingUrl : null;
            $s->evaluation_url = null;
            $s->session_result = $sessionResult;
            $s->participants = $participants;

            return $s;
        });
    }

    /**
     * Format class history flat database rows into presentation-friendly structures.
     *
     * @param Collection $items
     * @param array $attendanceSummary
     * @param array $filters
     *
     * @return Collection
     */
    public function formatClassHistoryRows(Collection $items, array $attendanceSummary, array $filters): Collection
    {
        $flatRows = collect();

        foreach ($items as $item) {
            $joined = false;
            $joinedAtLabel = BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
            $leftAtLabel = BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
            $durationLabel = BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;

            if (BaoCaoConstants::CLASS_HISTORY_ROLE_STUDENT === $item->role) {
                $key = $item->session_id . '|' . $item->participant_id;
                $attendance = $attendanceSummary[$key] ?? null;

                if ($attendance) {
                    $joined = true;
                    $joinedAtLabel = $attendance['joined_at'] ? Carbon::parse($attendance['joined_at'])->format('H:i') : BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
                    $leftAtLabel = $attendance['left_at'] ? Carbon::parse($attendance['left_at'])->format('H:i') : BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
                    $durationLabel = $this->formatMinutes((int)ceil($attendance['duration_seconds'] / 60));
                }

                $enteredLabel = $joined ? BaoCaoConstants::CLASS_HISTORY_ENTERED_LABEL : BaoCaoConstants::CLASS_HISTORY_NOT_ENTERED_LABEL;
                $learningResult = $this->resolveStudentParticipationResult($item, $joined);
                $detailUrl = $this->buildClassHistoryStudentDetailUrl(
                    $filters['from'] ?? null,
                    $filters['to'] ?? null,
                    (int)$item->center_lhp_id,
                    (string)$item->participant_id
                );
            } else {
                $joined = !empty($item->joined_at);
                $enteredLabel = $joined ? BaoCaoConstants::CLASS_HISTORY_ENTERED_LABEL : BaoCaoConstants::CLASS_HISTORY_NOT_ENTERED_LABEL;
                $joinedAtLabel = $joined ? Carbon::parse($item->joined_at)->format('H:i') : BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
                $leftAtLabel = !empty($item->left_at) ? Carbon::parse($item->left_at)->format('H:i') : BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
                $durationLabel = (!empty($item->joined_at) && !empty($item->left_at))
                    ? $this->formatMinutes(Carbon::parse($item->joined_at)->diffInMinutes(Carbon::parse($item->left_at)))
                    : BaoCaoConstants::CLASS_HISTORY_EMPTY_VALUE_LABEL;
                $learningResult = $this->resolveTeacherParticipationResult($item, $joined);
                $detailUrl = $this->buildClassHistoryTeacherDetailUrl(
                    $filters['from'] ?? null,
                    $filters['to'] ?? null,
                    (int)$item->center_lhp_id,
                    (int)$item->participant_id
                );
            }

            $participantCode = trim((string)($item->participant_code ?? $item->participant_id ?? ''));
            $participantName = trim(($item->participant_hodem ?? '') . ' ' . ($item->participant_ten ?? ''));
            $participantDisplayName = ('' !== $participantCode && '' !== $participantName && !str_starts_with($participantName, $participantCode))
                ? ($participantCode . ' - ' . $participantName)
                : ($participantName ?: $participantCode);

            $flatRows->push((object)[
                'session_id' => (int)$item->session_id,
                'id' => $item->ma_lop ?? $item->session_id,
                'class_time' => Carbon::parse($item->ngay_hoc)->format('d-m-Y'),
                'session_slot' => substr($item->gio_bat_dau ?? '', 0, 5) . ' - ' . substr($item->gio_ket_thuc ?? '', 0, 5),
                'class_name' => $item->ten_lop,
                'role' => $item->role,
                'account_name' => $participantDisplayName,
                'account_identifier' => $item->participant_email ?: $item->participant_id,
                'account_detail_url' => $detailUrl,
                'attendance_status' => $enteredLabel,
                'joined_at' => $joinedAtLabel,
                'left_at' => $leftAtLabel,
                'participation_duration' => $durationLabel,
                'learning_result' => $learningResult,
                'learning_result_badge_class' => $this->resolveParticipationBadgeClass($learningResult),
                'session_result' => $this->classHistorySessionResultLabel($item),
            ]);
        }

        return $flatRows;
    }

    /**
     * Format minutes as hours and minutes.
     *
     * @param int $minutes
     *
     * @return string
     */
    public function formatMinutes(int $minutes): string
    {
        $hours = intdiv(max($minutes, 0), 60);
        $remainingMinutes = max($minutes, 0) % 60;

        return $hours . 'h ' . str_pad((string)$remainingMinutes, 2, '0', STR_PAD_LEFT) . 'm';
    }

    /**
     * Build student history detail URL.
     *
     * @param string|null $from
     * @param string|null $to
     * @param int $classId
     * @param string $masv
     *
     * @return string
     */
    private function buildClassHistoryStudentDetailUrl(?string $from, ?string $to, int $classId, string $masv): string
    {
        return $this->buildClassHistoryDetailUrl(
            BaoCaoConstants::CLASS_HISTORY_STUDENT_DETAIL_PATH,
            [
                BaoCaoConstants::CLASS_HISTORY_FILTER_FROM => $from,
                BaoCaoConstants::CLASS_HISTORY_FILTER_TO => $to,
                BaoCaoConstants::CLASS_HISTORY_FILTER_CLASS_ID => $classId,
                BaoCaoConstants::CLASS_HISTORY_FILTER_STUDENT_ID => $masv,
            ]
        );
    }

    /**
     * Build teacher history detail URL.
     *
     * @param string|null $from
     * @param string|null $to
     * @param int $classId
     * @param int $teacherId
     *
     * @return string|null
     */
    private function buildClassHistoryTeacherDetailUrl(?string $from, ?string $to, int $classId, int $teacherId): ?string
    {
        if ($teacherId <= 0) {
            return null;
        }

        return $this->buildClassHistoryDetailUrl(
            BaoCaoConstants::CLASS_HISTORY_TEACHER_DETAIL_PATH,
            [
                BaoCaoConstants::CLASS_HISTORY_FILTER_FROM => $from,
                BaoCaoConstants::CLASS_HISTORY_FILTER_TO => $to,
                BaoCaoConstants::CLASS_HISTORY_FILTER_CLASS_ID => $classId,
                BaoCaoConstants::CLASS_HISTORY_FILTER_TEACHER_ID => $teacherId,
            ]
        );
    }

    /**
     * Build detail URL for class history report links.
     *
     * @param string $path
     * @param array $queryParams
     *
     * @return string
     */
    private function buildClassHistoryDetailUrl(string $path, array $queryParams): string
    {
        return $path . '?' . http_build_query($queryParams);
    }

    /**
     * Resolve class history result label for a student.
     *
     * @param object $session
     * @param bool $joined
     *
     * @return string
     */
    private function resolveStudentParticipationResult(object $session, bool $joined): string
    {
        if ($joined) {
            if (($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_COMPLETED) {
                return BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_LEARNED;
            }

            return BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_LEARNING;
        }

        $isLive = ($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_LIVE;

        if ($isLive || !empty($session->actual_start_at)) {
            return BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_NOT_ENTERED;
        }

        if (($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_COMPLETED) {
            return BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_ABSENT;
        }

        return BaoCaoConstants::CLASS_HISTORY_RESULT_CLASS_NOT_STARTED;
    }

    /**
     * Resolve class history result label for a teacher.
     *
     * @param object $session
     * @param bool $joined
     *
     * @return string
     */
    private function resolveTeacherParticipationResult(object $session, bool $joined): string
    {
        if ($joined) {
            if (($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_COMPLETED) {
                return BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_TAUGHT;
            }

            return BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_TEACHING;
        }

        $isLive = ($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_LIVE;

        if ($isLive || !empty($session->actual_start_at)) {
            return BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_NOT_ENTERED;
        }

        if (($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_COMPLETED) {
            return BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_NOT_TAUGHT;
        }

        return BaoCaoConstants::CLASS_HISTORY_RESULT_CLASS_NOT_STARTED;
    }

    /**
     * Resolve badge CSS class for participation result.
     *
     * @param string $result
     *
     * @return string
     */
    private function resolveParticipationBadgeClass(string $result): string
    {
        return match ($result) {
            BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_TAUGHT,
            BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_LEARNED => 'rpt-badge-green',

            BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_TEACHING,
            BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_LEARNING => 'rpt-badge-blue',

            BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_NOT_ENTERED,
            BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_NOT_ENTERED => 'rpt-badge-yellow',

            BaoCaoConstants::CLASS_HISTORY_RESULT_TEACHER_NOT_TAUGHT,
            BaoCaoConstants::CLASS_HISTORY_RESULT_STUDENT_ABSENT => 'rpt-badge-red',

            default => '',
        };
    }

    /**
     * Resolve class history session result label.
     *
     * @param object $session
     *
     * @return string
     */
    private function classHistorySessionResultLabel(object $session): string
    {
        return BaoCaoConstants::CLASS_HISTORY_STATUS_LABELS[$session->trang_thai] ?? (string)($session->trang_thai ?? '');
    }
}
