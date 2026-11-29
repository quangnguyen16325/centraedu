<?php

namespace App\Handler\SV;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SvNotificationHandler
{
    /**
     * Paginate notifications for a student.
     *
     * @param string|null $masv
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedForStudent(?string $masv, int $perPage = 20): LengthAwarePaginator
    {
        return DB::table('table_notifications')
            ->where('recipient_masv', $masv)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Mark a single notification as read and return its redirect link if available.
     *
     * @param int $id
     * @param string|null $masv
     *
     * @return string|null
     */
    public function markAsReadAndGetLink(int $id, ?string $masv): ?string
    {
        $notif = DB::table('table_notifications')
            ->where('id', $id)
            ->where('recipient_masv', $masv)
            ->first();

        if (!$notif) {
            return null;
        }

        DB::table('table_notifications')
            ->where('id', $id)
            ->update(['is_read' => true, 'read_at' => now()]);

        return $notif->link ?: null;
    }

    /**
     * Mark all unread notifications for a student as read.
     *
     * @param string|null $masv
     *
     * @return void
     */
    public function markAllAsRead(?string $masv): void
    {
        DB::table('table_notifications')
            ->where('recipient_masv', $masv)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);
    }

    /**
     * Count unread notifications for a student.
     *
     * @param string|null $masv
     *
     * @return int
     */
    public function getUnreadCount(?string $masv): int
    {
        return DB::table('table_notifications')
            ->where('recipient_masv', $masv)
            ->where('is_read', false)
            ->count();
    }
}
