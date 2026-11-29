<?php

namespace App\Service;

use App\Constants\CenterNotificationConstants;
use App\Jobs\SendNotificationEmailJob;
use App\Repository\Center\NotificationRepository;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepository $notificationRepository,
        private readonly FcmService $fcmService
    ) {
    }

    /**
     * Deliver a notification across the specified channels.
     *
     * @param int $notificationId
     * @param string $hinhThuc
     * @param string $target
     * @param array $params
     * @param string $title
     * @param string $content
     *
     * @return array
     */
    public function deliver(
        int $notificationId,
        string $hinhThuc,
        string $target,
        array $params,
        string $title,
        string $content
    ): array {
        $channels = array_map('trim', explode(',', $hinhThuc));
        $result = ['web' => true, 'email_count' => 0, 'app_push_count' => 0];

        if (in_array(CenterNotificationConstants::CHANNEL_EMAIL, $channels, true)) {
            $emails = $this->notificationRepository->resolveNotificationEmails(
                $target,
                $params['class_id'] ?? null,
                $params['gv_id'] ?? null,
                $params['masv'] ?? null,
                $params['staff_email'] ?? null
            );

            if (!empty($emails)) {
                $result['email_count'] = count($emails);
                $this->dispatchEmailBatch(
                    $emails,
                    $title,
                    $content,
                    $notificationId,
                    $params['email_subject'] ?? null,
                    $params['email_body'] ?? null
                );
            }
        }

        if (in_array(CenterNotificationConstants::CHANNEL_APP, $channels, true)) {
            $result['app_push_count'] = $this->sendAppPushNotification(
                $target,
                $params,
                $title,
                $content,
                $notificationId
            );

            $this->notificationRepository->updateAppPushCount(
                $notificationId,
                $result['app_push_count']
            );
        }

        return $result;
    }

    /**
     * Send push notifications to mobile app devices.
     *
     * @param string $target
     * @param array $params
     * @param string $title
     * @param string $content
     * @param int $notificationId
     *
     * @return int
     */
    private function sendAppPushNotification(
        string $target,
        array $params,
        string $title,
        string $content,
        int $notificationId
    ): int {
        $tokens = $this->resolveDeviceTokens($target, $params);

        if (empty($tokens)) {
            return 0;
        }

        $pushResult = $this->fcmService->sendToTokens($tokens, $title, $content, [
            'notification_id' => (string) $notificationId,
            'target' => $target,
        ]);

        return (int) ($pushResult['sent'] ?? 0);
    }

    /**
     * Resolve FCM device tokens for a notification target.
     *
     * @param string $target
     * @param array $params
     *
     * @return array
     */
    private function resolveDeviceTokens(string $target, array $params): array
    {
        $tokens = [];

        if (in_array($target, [
            CenterNotificationConstants::TARGET_ALL,
            CenterNotificationConstants::TARGET_ALL_STUDENTS,
        ], true)) {
            $tokens = array_merge($tokens, $this->notificationRepository->getStudentDeviceTokens());
        } elseif (
            $target === CenterNotificationConstants::TARGET_CLASS
            && !empty($params['class_id'])
        ) {
            $tokens = array_merge(
                $tokens,
                $this->notificationRepository->getStudentDeviceTokens((int) $params['class_id'])
            );
        } elseif (
            $target === CenterNotificationConstants::TARGET_STUDENT
            && !empty($params['masv'])
        ) {
            $tokens = array_merge(
                $tokens,
                $this->notificationRepository->getStudentDeviceTokens(null, $params['masv'])
            );
        }

        if (in_array($target, [
            CenterNotificationConstants::TARGET_ALL,
            CenterNotificationConstants::TARGET_ALL_TEACHERS,
        ], true)) {
            $tokens = array_merge($tokens, $this->notificationRepository->getTeacherDeviceTokens());
        } elseif (
            $target === CenterNotificationConstants::TARGET_TEACHER_SINGLE
            && !empty($params['gv_id'])
        ) {
            $tokens = array_merge(
                $tokens,
                $this->notificationRepository->getTeacherDeviceTokens([(int) $params['gv_id']])
            );
        }

        return array_values(array_unique(array_filter($tokens)));
    }

    /**
     * Dispatch email jobs in batches of 50.
     *
     * @param array $emails
     * @param string $title
     * @param string $content
     * @param int $notificationId
     *
     * @return void
     */
    private function dispatchEmailBatch(
        array $emails,
        string $title,
        string $content,
        int $notificationId,
        ?string $emailSubject,
        ?string $emailBody
    ): void {
        $chunks = array_chunk($emails, 50);

        foreach ($chunks as $i => $chunk) {
            SendNotificationEmailJob::dispatch(
                $chunk,
                $title,
                $content,
                $notificationId,
                $emailSubject,
                $emailBody
            )
                ->delay(now()->addSeconds($i * 10));
        }
    }
}
