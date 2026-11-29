<?php

namespace App\Controller\Center\Notification;

use App\Constants\CenterNotificationSettingConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\Notification\NotificationSettingHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NotificationSettingController extends AbstractAdminController
{
    public function __construct(
        private readonly NotificationSettingHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display the mail and notification settings page.
     *
     * @return View
     */
    public function index(): View
    {
        return view(CenterNotificationSettingConstants::VIEW_INDEX, $this->handler->getIndexViewData());
    }

    /**
     * Save the mail and notification settings.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        $this->handler->updateFromRequest($request);

        return redirect()
            ->route(CenterNotificationSettingConstants::ROUTE_INDEX)
            ->with('flash_message', CenterNotificationSettingConstants::MESSAGE_SAVED);
    }

    /**
     * Send a test email for one setting.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function sendTest(Request $request): JsonResponse
    {
        return $this->handler->sendTestFromRequest($request);
    }
}
