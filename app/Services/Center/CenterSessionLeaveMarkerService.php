<?php

namespace App\Services\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\HocVienDonNghiRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Throwable;

class CenterSessionLeaveMarkerService
{
    public function __construct(
        private readonly HocVienDonNghiRepository $leaveRepository
    ) {
    }

    /**
     * Mark sessions that the given student has requested leave for.
     *
     * @param iterable $sessions
     * @param string $masv
     * @param string $defaultMode
     *
     * @return void
     */
    public function markOwnLeaves(iterable $sessions, string $masv, string $defaultMode = CenterClassSessionConstants::MODE_ONLINE): void
    {
        $sessions = collect($sessions);
        $leaves = $this->loadLeaves($sessions, $masv);

        foreach ($sessions as $session) {
            $leave = $this->matchLeaves($leaves, $session, $defaultMode)->first();
            $session->is_student_leave = null !== $leave;
            $session->student_leave_approved = null !== $leave
                && in_array($leave->trang_thai, CenterDonNghiConstants::APPROVED_STATUSES, true);
            $session->student_leave_label = null === $leave
                ? null
                : ($session->student_leave_approved ? 'Bạn đã báo nghỉ' : 'Bạn đã báo nghỉ (chờ duyệt)');
        }
    }

    /**
     * Mark sessions with the number and names of students who requested leave.
     *
     * @param iterable $sessions
     * @param string $defaultMode
     *
     * @return void
     */
    public function markClassLeaves(iterable $sessions, string $defaultMode = CenterClassSessionConstants::MODE_ONLINE): void
    {
        $sessions = collect($sessions);
        $leaves = $this->loadLeaves($sessions);

        foreach ($sessions as $session) {
            $matched = $this->matchLeaves($leaves, $session, $defaultMode)->unique('masv')->values();
            $session->student_leave_count = $matched->count();
            $session->student_leave_label = $matched->isEmpty() ? null : $matched->count() . ' HV đã báo nghỉ';
            $session->student_leave_title = $matched->isEmpty()
                ? null
                : 'Học viên báo nghỉ: ' . $matched->map(function (object $leave): string {
                    $status = in_array($leave->trang_thai, CenterDonNghiConstants::APPROVED_STATUSES, true) ? 'đã duyệt' : 'chờ duyệt';

                    return trim($leave->masv . ' ' . trim(($leave->hodem ?? '') . ' ' . ($leave->ten ?? ''))) . ' (' . $status . ')';
                })->implode(', ');
        }
    }

    /**
     * Load leaves for the classes of the given sessions.
     *
     * @param Collection $sessions
     * @param string|null $masv
     *
     * @return Collection
     */
    private function loadLeaves(Collection $sessions, ?string $masv = null): Collection
    {
        $classIds = $sessions
            ->map(fn (object $session): int => $this->classIdOf($session))
            ->filter()
            ->unique()
            ->values()
            ->all();

        try {
            return $this->leaveRepository->getActiveLeavesForClasses($classIds, $masv);
        } catch (Throwable $exception) {
            report($exception);

            return collect();
        }
    }

    /**
     * Find leaves that cover one session.
     *
     * @param Collection $leaves
     * @param object $session
     * @param string $defaultMode
     *
     * @return Collection
     */
    private function matchLeaves(Collection $leaves, object $session, string $defaultMode): Collection
    {
        $classId = $this->classIdOf($session);
        $sessionId = (int)($session->id ?? 0);
        $date = $session->ngay_hoc ?? $session->ngay ?? null;
        $sessionDate = $date ? Carbon::parse($date)->toDateString() : null;
        $mode = $this->modeOf($session, $defaultMode);

        return $leaves->filter(function (object $leave) use ($classId, $sessionId, $sessionDate, $mode): bool {
            if ((int)$leave->center_lhp_id !== $classId) {
                return false;
            }

            if (!empty($leave->online_session_id)) {
                return CenterClassSessionConstants::MODE_ONLINE === $mode && (int)$leave->online_session_id === $sessionId;
            }

            if (!empty($leave->lich_day_id)) {
                return CenterClassSessionConstants::MODE_OFFLINE === $mode && (int)$leave->lich_day_id === $sessionId;
            }

            return null !== $sessionDate && Carbon::parse($leave->ngay_nghi)->toDateString() === $sessionDate;
        });
    }

    /**
     * Resolve the class id of a session row.
     *
     * @param object $session
     *
     * @return int
     */
    private function classIdOf(object $session): int
    {
        return (int)($session->center_lhp_id ?? $session->class_id ?? 0);
    }

    /**
     * Resolve the online/offline mode of a session row.
     *
     * @param object $session
     * @param string $defaultMode
     *
     * @return string
     */
    private function modeOf(object $session, string $defaultMode): string
    {
        $mode = (string)($session->session_type ?? $session->learning_mode ?? '');

        return match ($mode) {
            CenterLearningModeConstants::ONLINE_MODE, CenterClassSessionConstants::MODE_ONLINE => CenterClassSessionConstants::MODE_ONLINE,
            CenterLearningModeConstants::OFFLINE_MODE, CenterClassSessionConstants::MODE_OFFLINE => CenterClassSessionConstants::MODE_OFFLINE,
            default => $defaultMode,
        };
    }
}
