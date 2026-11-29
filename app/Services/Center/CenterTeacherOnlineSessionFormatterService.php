<?php

namespace App\Services\Center;

use App\Repository\Center\GvCenterRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Throwable;

class CenterTeacherOnlineSessionFormatterService
{
    public function __construct(
        private readonly GvCenterRepository $repository,
        private readonly SessionTeachingHourService $teachingHourService,
        private readonly OnlineSessionEvaluationService $onlineSessionEvaluationService
    ) {
    }

    /**
     * Format teacher online session history rows with participant evaluations.
     *
     * @param Collection $sessions
     * @param array $filters
     * @param object $gv
     *
     * @return Collection
     */
    public function format(Collection $sessions, array $filters, object $gv): Collection
    {
        if ($sessions->isEmpty()) {
            return collect();
        }

        $sessionIds = $sessions->pluck('id')->unique()->all();
        $classIds = $sessions->pluck('center_lhp_id')->unique()->all();
        $studentsByClass = $this->repository->getTeacherStudentsByClassIds($classIds)->groupBy('center_lhp_id');
        $attendanceLogs = $this->repository->getAttendanceLogsForSessions($sessionIds)->groupBy('online_session_id');
        $recordingsBySession = $this->repository->getRecordingsForSessions($sessionIds)->keyBy('session_id');

        $now = Carbon::now();
        $participantType = $filters['participant_type'] ?? null;
        $includeTeacher = empty($participantType) || 'teacher' === $participantType;
        $includeStudent = empty($participantType) || 'student' === $participantType;

        return $sessions->map(function (object $s) use (
            $studentsByClass,
            $attendanceLogs,
            $recordingsBySession,
            $now,
            $includeTeacher,
            $includeStudent,
            $gv
        ): object {
            $sessionId = (int)$s->id;
            $classId = (int)$s->center_lhp_id;
            $sessionDate = $s->ngay_hoc;
            $className = trim((string)($s->ten_lop ?: ($s->class_name ?? '')));
            $classCode = trim((string)($s->ma_lop ?: ($s->class_code ?? '')));

            $sLogs = $attendanceLogs->get($sessionId, collect())->filter(function ($l) use ($sessionDate): bool {
                if (empty($l->joined_at)) {
                    return false;
                }

                return str_starts_with((string)$l->joined_at, (string)$sessionDate);
            });

            $slotStart = substr((string)($s->gio_bat_dau ?? ''), 0, 5);
            $slotEnd = substr((string)($s->gio_ket_thuc ?? ''), 0, 5);
            $sessionSlot = ($slotStart && $slotEnd) ? "{$slotStart} - {$slotEnd}" : ($slotStart ?: '—');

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
                } catch (Throwable) {
                }
            }

            $rec = $recordingsBySession->get($sessionId);
            $hasRecording = !empty($s->recording_url) || ($rec && !empty($rec->id));
            $recordingUrl = $hasRecording ? route('center.gv.history.recording', $sessionId) : null;

            $teacherLogs = $sLogs->filter(function ($l) use ($gv): bool {
                $isEmailMatch = !empty($l->participant_email) && !empty($gv->email) && strtolower((string)$l->participant_email) === strtolower((string)$gv->email);
                $isIdMatch = !empty($l->participant_id) && ((string)$l->participant_id === (string)($gv->id ?? '') || (string)$l->participant_id === (string)($gv->ma_gv ?? ''));
                $isNameMatch = !empty($l->participant_name) && !empty($gv->ten) && str_contains(mb_strtolower((string)$l->participant_name), mb_strtolower((string)$gv->ten));

                return $isEmailMatch || $isIdMatch || (empty($l->masv) && $isNameMatch);
            });

            $firstTeacherJoin = $teacherLogs->min('joined_at');
            $lastTeacherLeave = $teacherLogs->max('left_at');
            $totalTeacherSeconds = (int)$teacherLogs->sum(function ($l) {
                if (!empty($l->duration_seconds) && (int)$l->duration_seconds > 0) {
                    return (int)$l->duration_seconds;
                }

                if (!empty($l->joined_at) && !empty($l->left_at)) {
                    try {
                        return max(0, Carbon::parse($l->joined_at)->diffInSeconds(Carbon::parse($l->left_at)));
                    } catch (Throwable) {
                        return 0;
                    }
                }

                return 0;
            });

            if ($firstTeacherJoin) {
                try {
                    if (Carbon::parse($firstTeacherJoin)->isFuture()) {
                        $firstTeacherJoin = null;
                    }
                } catch (Throwable) {
                    $firstTeacherJoin = null;
                }
            }

            if ($lastTeacherLeave) {
                try {
                    if (Carbon::parse($lastTeacherLeave)->isFuture()) {
                        $lastTeacherLeave = null;
                    }
                } catch (Throwable) {
                    $lastTeacherLeave = null;
                }
            }

            $hasTeacherJoin = !empty($firstTeacherJoin) || $totalTeacherSeconds > 0;
            $hasTeacherOpenLog = $teacherLogs->contains(fn ($l) => empty($l->left_at));
            $isTeacherActivelyInRoom = $hasTeacherJoin && $hasTeacherOpenLog;
            $isTeacherExited = $hasTeacherJoin && !$hasTeacherOpenLog;

            $isClassEnded = in_array((string)($s->class_status ?? ''), ['locked', 'da_khoa', 'khoa', 'da_ket_thuc', 'completed', 'da_hoan_thanh', 'closed', 'da_dong'], true)
                || (!empty($s->class_end_date) && Carbon::parse($s->class_end_date)->endOfDay()->isPast());
            $isSessionCancelled = in_array($s->trang_thai, ['huy', 'cancelled', 'da_huy'], true);
            $isCompletedSession = in_array($s->trang_thai, ['da_hoc', 'completed', 'thanh_cong'], true)
                || !empty($s->actual_end_at)
                || $isTeacherExited
                || $isClassEnded;

            $isSameDay = $sessionStart && $now->isSameDay($sessionStart);
            $isSessionInProgress = !$isSessionCancelled && (
                $isTeacherActivelyInRoom
                || (!$isCompletedSession && (
                    ($sessionStart && $sessionEnd && $now->between($sessionStart, $sessionEnd))
                    || (!$isPast && in_array($s->trang_thai, ['dang_hoc', 'in_progress'], true))
                    || ($isSameDay && in_array($s->trang_thai, ['dang_hoc', 'in_progress'], true) && $sessionEnd && $now->diffInHours($sessionEnd, false) > -3)
                ))
            );

            if ($isTeacherActivelyInRoom) {
                $isSessionInProgress = true;
                $lastTeacherLeave = null;
            } elseif ($isTeacherExited) {
                $isSessionInProgress = false;

                if (empty($s->actual_end_at) && $lastTeacherLeave) {
                    $s->actual_end_at = $lastTeacherLeave;
                }
            }

            $isSessionEnded = !$isSessionCancelled && !$isSessionInProgress && ($isPast || $isCompletedSession || $isClassEnded || $isTeacherExited);

            if ($isTeacherActivelyInRoom) {
                $totalTeacherSeconds += (int)$teacherLogs
                    ->filter(fn ($log) => empty($log->left_at) && empty($log->duration_seconds) && !empty($log->joined_at))
                    ->sum(function ($log) use ($now): int {
                        try {
                            return max(0, Carbon::parse($log->joined_at)->diffInSeconds($now));
                        } catch (Throwable) {
                            return 0;
                        }
                    });
            } elseif ($isSessionEnded && !$lastTeacherLeave && $firstTeacherJoin) {
                if (!empty($s->actual_end_at)) {
                    $lastTeacherLeave = $s->actual_end_at;
                } elseif ($sessionEnd) {
                    $lastTeacherLeave = !empty($s->gio_ket_thuc) ? ($sessionDate . ' ' . $s->gio_ket_thuc) : $sessionEnd->toDateTimeString();
                }

                if ($totalTeacherSeconds <= 0 && $lastTeacherLeave) {
                    try {
                        $totalTeacherSeconds = max(0, Carbon::parse($firstTeacherJoin)->diffInSeconds(Carbon::parse($lastTeacherLeave)));
                    } catch (Throwable) {
                    }
                }
            }

            $teacherEvaluation = $this->onlineSessionEvaluationService->evaluateParticipant(
                $hasTeacherJoin,
                $firstTeacherJoin ? Carbon::parse($firstTeacherJoin) : null,
                $lastTeacherLeave ? Carbon::parse($lastTeacherLeave) : null,
                $totalTeacherSeconds,
                $teacherRequiredMinutes,
                $scheduledMinutes,
                $sessionStart,
                $sessionEnd,
                $isSessionEnded,
                $isSessionInProgress,
                $teacherAllowedLateMinutes
            );
            $teacherStatus = $teacherEvaluation['attendance_status'];
            $teacherResult = $teacherEvaluation['learning_result'];

            $teacherDurationMinutes = (int)ceil($totalTeacherSeconds / 60);
            $teacherDurationLabel = $hasTeacherJoin
                ? $teacherDurationMinutes . '/' . $this->onlineSessionEvaluationService->effectiveRequiredMinutes($teacherRequiredMinutes, $scheduledMinutes) . ' phút'
                : '—';

            $participants = collect();

            if ($includeTeacher) {
                $teacherCode = trim((string)($s->gv_code ?: (($gv->ma_gv ?? '') ?: ('GV' . (int)($s->gv_id ?? $gv->id ?? 0)))));
                $teacherName = trim((string)($s->gv_name ?: (($gv->hodem ?? '') . ' ' . ($gv->ten ?? ''))));
                $teacherName = $teacherName ?: 'Giảng viên';
                $teacherDisplayName = ('' !== $teacherCode && !str_starts_with($teacherName, $teacherCode))
                    ? ($teacherCode . ' - ' . $teacherName)
                    : $teacherName;

                $participants->push((object)[
                    'role' => 'Giảng viên',
                    'code' => $teacherCode,
                    'email' => $s->gv_email ?: ($gv->email ?? ''),
                    'account_name' => $teacherDisplayName,
                    'attendance_status' => $teacherStatus,
                    'joined_at' => ($hasTeacherJoin && $firstTeacherJoin) ? Carbon::parse($firstTeacherJoin)->format('H:i:s') : '—',
                    'left_at' => ($hasTeacherJoin && $lastTeacherLeave && !$isSessionInProgress) ? Carbon::parse($lastTeacherLeave)->format('H:i:s') : '—',
                    'duration_label' => $teacherDurationLabel,
                    'duration_minutes' => $teacherDurationMinutes,
                    'duration_seconds' => $totalTeacherSeconds,
                    'joined_at_is_estimated' => false,
                    'left_at_is_estimated' => false,
                    'duration_is_estimated' => false,
                    'learning_result' => $teacherResult,
                ]);
            }

            $enrolledStudents = $studentsByClass->get($classId, collect());
            $presentStudentCount = 0;
            $completedStudentCount = 0;

            foreach ($enrolledStudents as $st) {
                $masv = (string)$st->masv;
                $stLogs = $sLogs->filter(function ($l) use ($masv, $st): bool {
                    return (!empty($l->masv) && (string)$l->masv === $masv)
                        || (!empty($l->participant_id) && (string)$l->participant_id === $masv)
                        || (!empty($l->participant_email) && !empty($st->email) && strtolower((string)$l->participant_email) === strtolower((string)$st->email));
                });

                $firstJoin = $stLogs->min('joined_at');
                $lastLeave = $stLogs->max('left_at');
                $hasStudentOpenLog = $stLogs->contains(fn ($l) => empty($l->left_at));

                if ($hasStudentOpenLog && !$isCompletedSession) {
                    $lastLeave = null;
                }

                $totalSeconds = (int)$stLogs->sum(function ($l) {
                    if (!empty($l->duration_seconds) && (int)$l->duration_seconds > 0) {
                        return (int)$l->duration_seconds;
                    }

                    if (!empty($l->joined_at) && !empty($l->left_at)) {
                        try {
                            return max(0, Carbon::parse($l->joined_at)->diffInSeconds(Carbon::parse($l->left_at)));
                        } catch (Throwable) {
                            return 0;
                        }
                    }

                    return 0;
                });

                if ($firstJoin) {
                    try {
                        if (Carbon::parse($firstJoin)->isFuture()) {
                            $firstJoin = null;
                        }
                    } catch (Throwable) {
                        $firstJoin = null;
                    }
                }

                if ($lastLeave) {
                    try {
                        if (Carbon::parse($lastLeave)->isFuture()) {
                            $lastLeave = null;
                        }
                    } catch (Throwable) {
                        $lastLeave = null;
                    }
                }

                if ($isSessionInProgress && $hasStudentOpenLog) {
                    $totalSeconds += (int)$stLogs
                        ->filter(fn ($log) => empty($log->left_at) && empty($log->duration_seconds) && !empty($log->joined_at))
                        ->sum(function ($log) use ($now): int {
                            try {
                                return max(0, Carbon::parse($log->joined_at)->diffInSeconds($now));
                            } catch (Throwable) {
                                return 0;
                            }
                        });
                } elseif ($isSessionEnded && !$lastLeave && $firstJoin) {
                    if (!empty($s->actual_end_at)) {
                        $lastLeave = $s->actual_end_at;
                    } elseif ($lastTeacherLeave) {
                        $lastLeave = $lastTeacherLeave;
                    } elseif ($sessionEnd) {
                        $lastLeave = !empty($s->gio_ket_thuc) ? ($sessionDate . ' ' . $s->gio_ket_thuc) : $sessionEnd->toDateTimeString();
                    }

                    if ($totalSeconds <= 0 && $lastLeave) {
                        try {
                            $totalSeconds = max(0, Carbon::parse($firstJoin)->diffInSeconds(Carbon::parse($lastLeave)));
                        } catch (Throwable) {
                        }
                    }
                }

                $overlapSeconds = $this->onlineSessionEvaluationService->overlapWithTeacherSeconds(
                    $stLogs,
                    $teacherLogs,
                    $isSessionInProgress ? $now : (!empty($s->actual_end_at) ? Carbon::parse($s->actual_end_at) : $sessionEnd)
                );

                if (null !== $overlapSeconds) {
                    $totalSeconds = $overlapSeconds;
                }

                $hasStudentJoin = !empty($firstJoin) || $totalSeconds > 0;

                $studentEvaluation = $this->onlineSessionEvaluationService->evaluateParticipant(
                    $hasStudentJoin,
                    $firstJoin ? Carbon::parse($firstJoin) : null,
                    $lastLeave ? Carbon::parse($lastLeave) : null,
                    $totalSeconds,
                    $studentRequiredMinutes,
                    $scheduledMinutes,
                    $sessionStart,
                    $sessionEnd,
                    $isSessionEnded,
                    $isSessionInProgress,
                    $studentAllowedLateMinutes
                );
                $stStatus = $studentEvaluation['attendance_status'];
                $stResult = $studentEvaluation['learning_result'];

                if ($hasStudentJoin) {
                    $presentStudentCount++;
                }

                if ('Hoàn thành' === $stResult) {
                    $completedStudentCount++;
                }

                $studentDurationMinutes = (int)ceil($totalSeconds / 60);
                $studentDurationLabel = $hasStudentJoin
                    ? $studentDurationMinutes . '/' . $this->onlineSessionEvaluationService->effectiveRequiredMinutes($studentRequiredMinutes, $scheduledMinutes) . ' phút'
                    : '—';

                if ($includeStudent) {
                    $studentCode = trim($masv);
                    $studentName = trim((string)(($st->hodem ?? '') . ' ' . ($st->ten ?? '')));
                    $studentDisplayName = ('' !== $studentCode && '' !== $studentName)
                        ? ($studentCode . ' - ' . $studentName)
                        : ($studentCode ?: $studentName);

                    $participants->push((object)[
                        'role' => 'Học viên',
                        'code' => $studentCode,
                        'email' => $st->email ?? '',
                        'account_name' => $studentDisplayName,
                        'attendance_status' => $stStatus,
                        'joined_at' => ($hasStudentJoin && $firstJoin) ? Carbon::parse($firstJoin)->format('H:i:s') : '—',
                        'left_at' => ($hasStudentJoin && $lastLeave && !$isSessionInProgress) ? Carbon::parse($lastLeave)->format('H:i:s') : '—',
                        'duration_label' => $studentDurationLabel,
                        'duration_minutes' => $studentDurationMinutes,
                        'duration_seconds' => $totalSeconds,
                        'joined_at_is_estimated' => false,
                        'left_at_is_estimated' => false,
                        'duration_is_estimated' => false,
                        'learning_result' => $stResult,
                    ]);
                }
            }

            $sessionResult = $this->onlineSessionEvaluationService->evaluateSession(
                $isSessionCancelled,
                $isSessionInProgress,
                $isCompletedSession || $isSessionEnded,
                $teacherResult,
                count($enrolledStudents),
                $completedStudentCount
            );

            foreach ($participants as $p) {
                $p->session_result = $sessionResult;
            }

            $s->class_date = $sessionDate ? Carbon::parse($sessionDate)->format('d-m-Y') : '—';
            $s->session_slot = $sessionSlot;
            $s->class_name = $className ?: $classCode;
            $s->scheduled_minutes = $scheduledMinutes;
            $s->recording_url = $hasRecording ? $recordingUrl : null;
            $s->session_result = $sessionResult;
            $s->participants = $participants;
            $s->present_count = $presentStudentCount;
            $s->total_students = count($enrolledStudents);

            return $s;
        });
    }
}
