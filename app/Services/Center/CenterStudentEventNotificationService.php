<?php

namespace App\Services\Center;

use App\Constants\CenterLeadConstants;
use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Repository\Center\CenterStudentEventNotificationRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Throwable;

class CenterStudentEventNotificationService
{
    public function __construct(
        private readonly CenterStudentEventNotificationRepository $repository,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Remind students about class sessions starting within the lead time.
     *
     * @return int
     */
    public function sendClassReminders(): int
    {
        if (!$this->isAnyChannelEnabled(CenterNotificationSettingConstants::EVENT_CLASS_REMINDER)) {
            return 0;
        }

        $now = Carbon::now();
        $sessions = $this->repository->getSessionsStartingBetween(
            $now,
            $now->copy()->addMinutes(CenterNotificationSettingConstants::CLASS_REMINDER_LEAD_MINUTES)
        );
        $sent = 0;

        foreach ($sessions as $session) {
            $className = (string)$session->ten_lop;
            $startTime = substr((string)$session->gio_bat_dau, 0, 5);
            $endTime = substr((string)$session->gio_ket_thuc, 0, 5);
            $date = Carbon::parse($session->ngay_hoc)->format(CenterNotificationSettingConstants::DATE_FORMAT);
            $title = sprintf(CenterNotificationSettingConstants::CLASS_REMINDER_TITLE, $className);
            $content = sprintf(CenterNotificationSettingConstants::CLASS_REMINDER_CONTENT, $className, $startTime, $date);

            foreach ($this->repository->getActiveClassStudents((int)$session->center_lhp_id) as $student) {
                $sent += $this->notifyOnce(
                    CenterNotificationSettingConstants::EVENT_CLASS_REMINDER,
                    (string)$student->masv,
                    $title,
                    $content,
                    $this->studentPath('center.hv.class.detail', ['id' => (int)$session->center_lhp_id]),
                    CenterNotificationConstants::TYPE_INFO,
                    [
                        'ten_lop' => $className,
                        'ngay_hoc' => $date,
                        'gio_bat_dau' => $startTime,
                        'gio_ket_thuc' => $endTime,
                    ]
                );
            }
        }

        return $sent;
    }

    /**
     * Warn students when their class is about to end.
     *
     * @return int
     */
    public function sendClassExpiringReminders(): int
    {
        if (!$this->isAnyChannelEnabled(CenterNotificationSettingConstants::EVENT_CLASS_EXPIRING)) {
            return 0;
        }

        $today = Carbon::today();
        $dates = array_map(
            fn (int $days): string => $today->copy()->addDays($days)->toDateString(),
            CenterNotificationSettingConstants::CLASS_EXPIRING_DAYS_BEFORE
        );
        $sent = 0;

        foreach ($this->repository->getClassesEndingOn($dates) as $class) {
            $className = (string)$class->ten_lop;
            $title = sprintf(CenterNotificationSettingConstants::CLASS_EXPIRING_TITLE, $className);

            foreach ($this->repository->getActiveClassStudents((int)$class->id) as $student) {
                $recipientName = trim((string)$student->hodem . ' ' . (string)$student->ten)
                    ?: CenterNotificationSettingConstants::RECIPIENT_NAME_FALLBACK;

                $sent += $this->notifyOnce(
                    CenterNotificationSettingConstants::EVENT_CLASS_EXPIRING,
                    (string)$student->masv,
                    $title,
                    sprintf(CenterNotificationSettingConstants::CLASS_EXPIRING_CONTENT, $recipientName, $className),
                    $this->studentPath('center.hv.class.detail', ['id' => (int)$class->id]),
                    CenterNotificationConstants::TYPE_WARNING,
                    [
                        'ten_lop' => $className,
                        'ngay_ket_thuc' => Carbon::parse($class->ngay_ket_thuc)->format(CenterNotificationSettingConstants::DATE_FORMAT),
                    ],
                    $today
                );
            }
        }

        return $sent;
    }

    /**
     * Remind students who have not started an exam that closes soon.
     *
     * @return int
     */
    public function sendExamReminders(): int
    {
        if (!$this->isAnyChannelEnabled(CenterNotificationSettingConstants::EVENT_EXAM_REMINDER)) {
            return 0;
        }

        $now = Carbon::now();
        $exams = $this->repository->getExamsClosingBetween(
            $now,
            $now->copy()->addHours(CenterNotificationSettingConstants::EXAM_REMINDER_LEAD_HOURS)
        );
        $sent = 0;

        foreach ($exams as $exam) {
            $examName = (string)$exam->title;
            $className = (string)$exam->ten_lop;
            $title = sprintf(CenterNotificationSettingConstants::EXAM_REMINDER_TITLE, $examName);
            $content = sprintf(CenterNotificationSettingConstants::EXAM_REMINDER_CONTENT, $examName, $className);

            foreach ($this->repository->getClassStudentsWithoutAttempt((int)$exam->center_lhp_id, (int)$exam->id) as $masv) {
                $sent += $this->notifyOnce(
                    CenterNotificationSettingConstants::EVENT_EXAM_REMINDER,
                    (string)$masv,
                    $title,
                    $content,
                    $this->studentPath('center.hv.exam.take', ['id' => (int)$exam->id]),
                    CenterNotificationConstants::TYPE_WARNING,
                    [
                        'ten_bai_thi' => $examName,
                        'ten_lop' => $className,
                        'han_lam_bai' => Carbon::parse($exam->end_time)->format(
                            CenterNotificationSettingConstants::DATE_FORMAT . ' ' . CenterNotificationSettingConstants::TIME_FORMAT
                        ),
                    ]
                );
            }
        }

        return $sent;
    }

    /**
     * Notify a student right after an exam attempt is submitted for the first time.
     *
     * @param int $attemptId
     * @param string|null $previousStatus
     *
     * @return void
     */
    public function notifyExamCompleted(int $attemptId, ?string $previousStatus): void
    {
        try {
            $attempt = $this->repository->findStudentAttempt($attemptId);

            $finishedStatuses = [CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED, CenterLeadConstants::ATTEMPT_STATUS_GRADED];

            if (!$attempt || empty($attempt->masv) || in_array($previousStatus, $finishedStatuses, true)) {
                return;
            }

            $examName = (string)$attempt->title;

            $this->autoNotificationService->notifyStudent(
                CenterNotificationSettingConstants::EVENT_EXAM_COMPLETED,
                (string)$attempt->masv,
                [
                    'title' => sprintf(CenterNotificationSettingConstants::EXAM_COMPLETED_TITLE, $examName),
                    'content' => sprintf(CenterNotificationSettingConstants::EXAM_COMPLETED_CONTENT, $examName),
                    'link_url' => $this->studentPath('center.hv.exam.review', ['id' => $attemptId]),
                    'loai' => CenterNotificationConstants::TYPE_SUCCESS,
                ],
                ['ten_bai_thi' => $examName]
            );
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /**
     * Send one student notification unless the same one was already sent.
     *
     * @param string $event
     * @param string $masv
     * @param string $title
     * @param string $content
     * @param string|null $linkUrl
     * @param string $type
     * @param array $variables
     * @param Carbon|null $since
     *
     * @return int
     */
    private function notifyOnce(
        string $event,
        string $masv,
        string $title,
        string $content,
        ?string $linkUrl,
        string $type,
        array $variables,
        ?Carbon $since = null
    ): int {
        if ($this->repository->studentNotificationExists($masv, $title, $content, $since)) {
            return 0;
        }

        $dedupKey = $this->eventDedupKey($event, $masv, $title, $content, $since);

        if (!Cache::add($dedupKey, 1, now()->addHours(24))) {
            return 0;
        }

        try {
            $this->autoNotificationService->notifyStudent($event, $masv, [
                'title' => $title,
                'content' => $content,
                'link_url' => $linkUrl,
                'loai' => $type,
            ], $variables);
        } catch (Throwable $exception) {
            Cache::forget($dedupKey);
            report($exception);

            return 0;
        }

        return 1;
    }

    /**
     * Check whether either in-app or email delivery is enabled for a student event.
     *
     * @param string $event
     *
     * @return bool
     */
    private function isAnyChannelEnabled(string $event): bool
    {
        $setting = $this->autoNotificationService->getSetting(
            $event,
            CenterNotificationSettingConstants::RECIPIENT_STUDENT
        );

        return !empty($setting['in_app']) || !empty($setting['email']);
    }

    /**
     * Build a channel-independent deduplication cache key to prevent repeat email-only sends.
     *
     * @param string $event
     * @param string $masv
     * @param string $title
     * @param string $content
     * @param Carbon|null $since
     *
     * @return string
     */
    private function eventDedupKey(
        string $event,
        string $masv,
        string $title,
        string $content,
        ?Carbon $since
    ): string {
        $window = $since ? $since->toDateString() : 'all';

        return 'center_student_event_sent:v1:' . hash('sha256', implode('|', [
            $event,
            $masv,
            $title,
            $content,
            $window,
        ]));
    }

    /**
     * Build a relative student portal path for a named route.
     *
     * @param string $routeName
     * @param array $parameters
     *
     * @return string|null
     */
    private function studentPath(string $routeName, array $parameters): ?string
    {
        try {
            return route($routeName, $parameters, false);
        } catch (Throwable) {
            return null;
        }
    }
}
