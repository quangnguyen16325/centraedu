<?php

namespace App\Handler\Center\HocVien;

use App\Constants\CenterNotificationConstants;
use App\Repository\Center\NotificationRepository;
use Carbon\Carbon;
use Illuminate\Support\Str;
use stdClass;

class HocVienNotificationHandler
{
    private const PREVIEW_LIMIT = 8;

    public function __construct(
        private readonly NotificationRepository $notificationRepository
    ) {
    }

    /**
     * Get recent notifications and the unread count for the header bell.
     *
     * @param string $masv
     * @param string $hvBase
     *
     * @return array
     */
    public function getPreview(string $masv, string $hvBase): array
    {
        $classIds = $this->notificationRepository->getStudentActiveClassIds($masv);
        $notifications = $this->notificationRepository->getForStudent($masv, $classIds);

        return [
            'ok' => true,
            'unreadCount' => $notifications->whereNull('read_at')->count(),
            'notifications' => $notifications
                ->take(self::PREVIEW_LIMIT)
                ->map(fn (stdClass $row): array => $this->mapPreviewItem($row, $hvBase))
                ->values()
                ->all(),
        ];
    }

    /**
     * Mark every visible notification of a student as read.
     *
     * @param string $masv
     *
     * @return void
     */
    public function markAllRead(string $masv): void
    {
        $classIds = $this->notificationRepository->getStudentActiveClassIds($masv);
        $unreadIds = $this->notificationRepository
            ->getForStudent($masv, $classIds)
            ->whereNull('read_at')
            ->pluck('id')
            ->map(static fn ($id): int => (int)$id)
            ->all();

        $this->notificationRepository->markManyRead(
            $unreadIds,
            CenterNotificationConstants::READER_TYPE_STUDENT,
            $masv
        );
    }

    /**
     * Map one notification row to the bell popup payload.
     *
     * @param stdClass $row
     * @param string $hvBase
     *
     * @return array
     */
    private function mapPreviewItem(stdClass $row, string $hvBase): array
    {
        $type = (string)($row->loai ?? CenterNotificationConstants::TYPE_INFO);
        $content = trim((string)($row->content ?? ''));
        $sender = trim((string)($row->sent_by ?? ''));

        return [
            'id' => (int)$row->id,
            'title' => (string)($row->title ?? ''),
            'content_preview' => Str::limit($content, CenterNotificationConstants::CONTENT_PREVIEW_LENGTH),
            'category_icon' => CenterNotificationConstants::TYPE_ICONS[$type]
                ?? CenterNotificationConstants::TYPE_ICONS[CenterNotificationConstants::TYPE_INFO],
            'is_unread' => empty($row->read_at),
            'sender_label' => '' === $sender || CenterNotificationConstants::SYSTEM_SENDER === $sender
                ? CenterNotificationConstants::SENDER_FALLBACK
                : $sender,
            'created_at_human' => empty($row->created_at) ? '' : Carbon::parse($row->created_at)->locale('vi')->diffForHumans(),
            'url' => empty($row->link_url) ? $hvBase . '/thong-bao' : (string)$row->link_url,
        ];
    }
}
