<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvNotificationHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class SvNotificationController extends AbstractSVController
{
    public function __construct(
        private readonly SvNotificationHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List notifications for current student.
     *
     * @return View
     */
    public function index(): View
    {
        $masv = session()->get('masv');
        $notifications = $this->handler->getPaginatedForStudent($masv ? (string)$masv : null);

        return view('sv.notification.index', compact('notifications'));
    }

    /**
     * Mark a notification as read and redirect to its link.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function read(int $id): RedirectResponse
    {
        $masv = session()->get('masv');
        $link = $this->handler->markAsReadAndGetLink($id, $masv ? (string)$masv : null);

        if ($link) {
            return redirect()->to($link);
        }

        return redirect()->route('sv.notification.index');
    }

    /**
     * Mark all notifications as read.
     *
     * @return RedirectResponse
     */
    public function readAll(): RedirectResponse
    {
        $masv = session()->get('masv');
        $this->handler->markAllAsRead($masv ? (string)$masv : null);

        return redirect()->route('sv.notification.index')
            ->with('flash_message', 'Đã đánh dấu tất cả là đã đọc.')
            ->with('flash_level', 'success');
    }

    /**
     * Return unread notification count for the notification bell.
     *
     * @return JsonResponse
     */
    public function unreadCount(): JsonResponse
    {
        $masv = session()->get('masv');
        $count = $this->handler->getUnreadCount($masv ? (string)$masv : null);

        return response()->json(['count' => $count]);
    }
}
