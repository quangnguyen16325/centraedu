<?php

namespace App\Handler\Center\Notification;

use App\Constants\CenterDonNghiConstants;
use App\Repository\Center\AdminVanHanhRepository;
use App\Repository\Center\CenterHeaderNotificationReadRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CenterHeaderNotificationHandler
{
    private const FETCH_LIMIT = 100;
    private const DISPLAY_LIMIT = 10;
    private const WINDOW_DAYS = 14;
    private const ITEMS_CACHE_KEY = 'center_header_notifications:items:v1';
    private const ITEMS_CACHE_TTL_SECONDS = 45;
    private const MAKEUP_SENDER_EMAIL = 'pdt@kotota.vn';
    private const ALLOWED_TYPES = ['leave_student', 'leave_teacher', 'makeup_offline', 'makeup_online'];

    public function __construct(
        private readonly AdminVanHanhRepository $repository,
        private readonly CenterHeaderNotificationReadRepository $readRepository
    ) {
    }

    /**
     * Get header notifications with unread count for the current user.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getNotifications(Request $request): array
    {
        $userEmail = $this->resolveUser($request);
        $available = $this->readRepository->isAvailable();
        $allReadAt = $available ? $this->readRepository->getAllReadTimestamp($userEmail) : 0;
        $readKeys = $available ? array_flip($this->readRepository->getReadKeys($userEmail)) : [];
        $windowStart = now()->subDays(self::WINDOW_DAYS)->timestamp;

        $items = $this->getCachedItems()
            ->map(function (array $item) use ($allReadAt, $readKeys, $windowStart) {
                $isRead = $item['sort_at'] <= $allReadAt
                    || $item['sort_at'] < $windowStart
                    || isset($readKeys[$item['type_key'] . ':' . $item['id']]);

                $item['is_read'] = $isRead;

                return $item;
            });

        $displayItems = $items->take(self::DISPLAY_LIMIT)
            ->map(static function (array $item): array {
                if (!empty($item['sort_at'])) {
                    $item['time_ago'] = Carbon::createFromTimestamp((int)$item['sort_at'])
                        ->locale('vi')
                        ->diffForHumans();
                }

                return $item;
            })
            ->values()
            ->all();

        return [
            'items' => $displayItems,
            'unread_count' => $items->where('is_read', false)->count(),
        ];
    }

    /**
     * Clear the shared header notification items cache.
     *
     * @return void
     */
    public static function forgetItemsCache(): void
    {
        Cache::forget(self::ITEMS_CACHE_KEY);
    }

    /**
     * Load header notification items from Redis cache for high-frequency header polling.
     *
     * @return Collection
     */
    private function getCachedItems(): Collection
    {
        $cached = Cache::get(self::ITEMS_CACHE_KEY);

        if (is_array($cached)) {
            return collect($cached);
        }

        $items = $this->buildItems()->all();
        Cache::put(self::ITEMS_CACHE_KEY, $items, self::ITEMS_CACHE_TTL_SECONDS);

        return collect($items);
    }

    /**
     * Mark one notification as read.
     *
     * @param Request $request
     *
     * @return void
     */
    public function markRead(Request $request): void
    {
        $type = (string)$request->input('type_key');
        $id = (int)$request->input('id');

        if (!in_array($type, self::ALLOWED_TYPES, true) || $id <= 0 || !$this->readRepository->isAvailable()) {
            return;
        }

        $this->readRepository->markRead($this->resolveUser($request), $type, $id);
    }

    /**
     * Mark all notifications as read.
     *
     * @param Request $request
     *
     * @return void
     */
    public function markAllRead(Request $request): void
    {
        if (!$this->readRepository->isAvailable()) {
            return;
        }

        $this->readRepository->markAllRead($this->resolveUser($request));
    }

    /**
     * Build the merged leave and make-up notification list.
     *
     * @return Collection
     */
    private function buildItems(): Collection
    {
        $leaveItems = $this->repository->getRecentDonNghi(self::FETCH_LIMIT)->map(function ($row) {
            $isTeacher = 'teacher' === $row->role;
            $createdAt = Carbon::parse($row->created_at);

            return [
                'type' => 'leave',
                'type_key' => $isTeacher ? 'leave_teacher' : 'leave_student',
                'id' => (int)$row->id,
                'role' => $row->role,
                'name' => trim((string)$row->ho_ten),
                'email' => (string)($row->email ?? ''),
                'class_name' => (string)($row->ten_lop ?? ''),
                'leave_date' => $row->ngay_nghi ? Carbon::parse($row->ngay_nghi)->format('d/m/Y') : '',
                'label' => $isTeacher ? 'Giảng viên' : 'Học viên',
                'is_pending' => CenterDonNghiConstants::STATUS_PENDING === $row->trang_thai,
                'time_ago' => $createdAt->locale('vi')->diffForHumans(),
                'sort_at' => $createdAt->timestamp,
            ];
        });

        $makeupItems = $this->repository->getRecentDayBu(self::FETCH_LIMIT)->map(function ($row) {
            $createdAt = Carbon::parse($row->created_at ?? $row->ngay);

            return [
                'type' => 'makeup',
                'type_key' => 'online' === $row->source ? 'makeup_online' : 'makeup_offline',
                'source' => $row->source,
                'id' => (int)$row->id,
                'role' => 'makeup',
                'name' => trim((string)$row->ho_ten),
                'email' => self::MAKEUP_SENDER_EMAIL,
                'class_name' => (string)($row->ten_lop ?? ''),
                'leave_date' => $row->ngay ? Carbon::parse($row->ngay)->format('d/m/Y') : '',
                'time_range' => substr((string)$row->gio_bat_dau, 0, 5) . ' - ' . substr((string)$row->gio_ket_thuc, 0, 5),
                'label' => 'Dạy bù',
                'is_pending' => false,
                'time_ago' => $createdAt->locale('vi')->diffForHumans(),
                'sort_at' => $createdAt->timestamp,
            ];
        });

        return $leaveItems->concat($makeupItems)->sortByDesc('sort_at')->values();
    }

    /**
     * Resolve the identity key of the logged-in center user.
     *
     * @param Request $request
     *
     * @return string
     */
    private function resolveUser(Request $request): string
    {
        return (string)($request->session()->get('email') ?: $request->session()->get('emailtrungtam'));
    }
}
