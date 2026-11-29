<?php

namespace App\Controller\Center\Notification;

use App\Controller\Controller;
use App\Handler\Center\Notification\CenterHeaderNotificationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CenterHeaderNotificationController extends Controller
{
    public function __construct(
        private readonly CenterHeaderNotificationHandler $handler
    ) {
    }

    /**
     * Get header notifications with unread count.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json($this->handler->getNotifications($request));
    }

    /**
     * Mark one header notification as read.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function markRead(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $this->handler->markRead($request);

        return response()->json(['success' => true]);
    }

    /**
     * Mark all header notifications as read.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function markAllRead(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $this->handler->markAllRead($request);

        return response()->json(['success' => true]);
    }

    /**
     * Check the center admin session.
     *
     * @return bool
     */
    private function guard(): bool
    {
        return (bool)session('emailtrungtam');
    }
}
