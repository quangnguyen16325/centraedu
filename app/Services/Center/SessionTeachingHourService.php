<?php

namespace App\Services\Center;

use Carbon\Carbon;
use stdClass;
use Throwable;

class SessionTeachingHourService
{
    public const TYPE_KAIWA = 'kaiwa';
    public const TYPE_JLPT = 'jlpt';
    public const TYPE_OTHER = 'other';

    public const MIN_MINUTES_KAIWA_30 = 28;
    public const MIN_MINUTES_JLPT_1ON1_60 = 56;
    public const MIN_MINUTES_JLPT_1ON1_90 = 88;
    public const MIN_MINUTES_JLPT_GROUP_120 = 118;

    /**
     * Detect course/class type: kaiwa, jlpt, or other.
     *
     * @param object $session
     *
     * @return string
     */
    public function detectClassType(object $session): string
    {
        $cfgName = mb_strtolower(trim((string)($session->completion_config_name ?? '')));
        if (str_contains($cfgName, 'kaiwa')) {
            return self::TYPE_KAIWA;
        }
        if (str_contains($cfgName, 'jlpt')) {
            return self::TYPE_JLPT;
        }

        $pLine = mb_strtolower(trim((string)($session->program_line ?? '')));
        if (str_contains($pLine, 'kaiwa')) {
            return self::TYPE_KAIWA;
        }
        if (str_contains($pLine, 'jlpt')) {
            return self::TYPE_JLPT;
        }

        $pName = mb_strtolower(trim((string)($session->program_name ?? '')));
        if (str_contains($pName, 'kaiwa')) {
            return self::TYPE_KAIWA;
        }
        if (str_contains($pName, 'jlpt') || preg_match('/\bn[1-5]\b/i', $pName)) {
            return self::TYPE_JLPT;
        }

        $cName = mb_strtolower(trim((string)($session->ten_lop ?? '')));
        if (str_contains($cName, 'kaiwa')) {
            return self::TYPE_KAIWA;
        }
        if (str_contains($cName, 'jlpt') || preg_match('/\bn[1-5]\b/i', $cName)) {
            return self::TYPE_JLPT;
        }

        return self::TYPE_OTHER;
    }

    /**
     * Check if class is 1-on-1 (1 kèm 1).
     *
     * @param object $session
     *
     * @return bool
     */
    public function isOneOnOne(object $session): bool
    {
        $maxStudents = (int)($session->so_luong_toi_da ?? 0);
        if (1 === $maxStudents) {
            return true;
        }

        $className = mb_strtolower(trim((string)($session->ten_lop ?? '')));
        if (str_contains($className, '1:1') || str_contains($className, '1-1') || str_contains($className, '1 - 1') || str_contains($className, '1 kèm 1')) {
            return true;
        }

        $programName = mb_strtolower(trim((string)($session->program_name ?? '')));
        if (str_contains($programName, '1:1') || str_contains($programName, '1-1') || str_contains($programName, '1 - 1') || str_contains($programName, '1 kèm 1')) {
            return true;
        }

        return false;
    }

    /**
     * Calculate scheduled duration in minutes set by PDT.
     *
     * @param object $session
     *
     * @return int
     */
    public function getScheduledMinutes(object $session): int
    {
        if (isset($session->duration_minutes) && is_numeric($session->duration_minutes) && (int)$session->duration_minutes > 0) {
            return (int)$session->duration_minutes;
        }

        $start = trim((string)($session->gio_bat_dau ?? ''));
        $end = trim((string)($session->gio_ket_thuc ?? ''));
        if ('' === $start || '' === $end) {
            return 0;
        }

        $date = (string)($session->ngay_hoc ?? $session->ngay ?? date('Y-m-d'));
        try {
            $startDate = Carbon::parse($date . ' ' . $start);
            $endDate = Carbon::parse($date . ' ' . $end);
            if ($endDate->lt($startDate)) {
                $endDate->addDay();
            }

            return max(0, (int)$startDate->diffInMinutes($endDate));
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Calculate actual duration taught by teacher in minutes.
     *
     * @param object $session
     *
     * @return float
     */
    public function getActualMinutes(object $session): float
    {
        if (isset($session->actual_seconds) && is_numeric($session->actual_seconds) && (int)$session->actual_seconds > 0) {
            return round((int)$session->actual_seconds / 60, 2);
        }

        $start = $session->actual_start_at ?? null;
        $end = $session->actual_end_at ?? null;
        if ($start && $end) {
            try {
                $sDate = Carbon::parse($start);
                $eDate = Carbon::parse($end);

                return round(max(0, $sDate->diffInSeconds($eDate)) / 60, 2);
            } catch (Throwable) {
                return 0.0;
            }
        }

        return 0.0;
    }

    /**
     * Get required minimum teaching minutes to qualify for a full session.
     *
     * @param object $session
     *
     * @return int
     */
    public function getRequiredMinimumMinutes(object $session): int
    {
        $classType = $this->detectClassType($session);
        $is1on1 = $this->isOneOnOne($session);
        $scheduledMin = $this->getScheduledMinutes($session);

        if (self::TYPE_KAIWA === $classType) {
            if ($scheduledMin <= 35) {
                return self::MIN_MINUTES_KAIWA_30;
            }

            return max(1, $scheduledMin - 2);
        }

        if ($is1on1) {
            if ($scheduledMin <= 65) {
                return self::MIN_MINUTES_JLPT_1ON1_60;
            }
            if ($scheduledMin <= 95) {
                return self::MIN_MINUTES_JLPT_1ON1_90;
            }

            return max(1, $scheduledMin - 4);
        }

        if ($scheduledMin >= 110 && $scheduledMin <= 130) {
            return self::MIN_MINUTES_JLPT_GROUP_120;
        }

        return max(1, $scheduledMin - 2);
    }

    /**
     * Determine if teacher taught enough minutes to complete session.
     *
     * @param object $session
     *
     * @return bool
     */
    public function isQualifiedSession(object $session): bool
    {
        if (!empty($session->dieu_chinh_boi)) {
            return true;
        }

        $actualMin = $this->getActualMinutes($session);
        if ($actualMin <= 0) {
            return true;
        }

        $requiredMin = $this->getRequiredMinimumMinutes($session);

        return $actualMin >= $requiredMin;
    }

    /**
     * Calculate standardized completed hours based on PDT scheduled duration.
     *
     * @param object $session
     *
     * @return float
     */
    public function getCompletedHours(object $session): float
    {
        if (!$this->isQualifiedSession($session)) {
            return 0.0;
        }

        $scheduledMinutes = $this->getScheduledMinutes($session);
        $soBuoi = isset($session->so_buoi_tinh_cong) && (float)$session->so_buoi_tinh_cong > 0
            ? (float)$session->so_buoi_tinh_cong
            : 1.0;

        return round(($scheduledMinutes / 60) * $soBuoi, 2);
    }
}
