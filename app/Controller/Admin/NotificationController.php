<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\AdminNotificationHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends AbstractAdminController
{
    public function __construct(
        private readonly AdminNotificationHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List all notifications in admin view.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $search = $request->input('search');
        $notifications = $this->handler->paginateNotifications($search ? (string)$search : null);

        return view('admincp.notification.index', compact('notifications'));
    }

    /**
     * Show send notification form.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        return view('admincp.notification.create');
    }

    /**
     * Store manual notifications.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|string',
        ]);

        $count = $this->handler->sendManualNotifications(
            (string)$request->input('recipients', ''),
            (bool)$request->input('send_to_all'),
            (string)$request->type,
            (string)$request->title,
            (string)$request->message,
            $request->link ? (string)$request->link : null
        );

        return redirect()->route('ad.notification.index')
            ->with('flash_message', "Đã gửi {$count} thông báo.")
            ->with('flash_level', 'success');
    }

    /**
     * Generate deadline reminders for upcoming exams.
     *
     * @return RedirectResponse
     */
    public function generateReminders(): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $result = $this->handler->generateExamDeadlineReminders();

        return redirect()->route('ad.notification.index')
            ->with('flash_message', "Đã tạo {$result['count']} nhắc nhở, gửi {$result['email_count']} email.")
            ->with('flash_level', 'success');
    }
}
