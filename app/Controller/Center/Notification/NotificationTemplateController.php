<?php

namespace App\Controller\Center\Notification;

use App\Constants\CenterNotificationTemplateConstants;
use App\Controller\Controller;
use App\Handler\Center\Notification\NotificationTemplateHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NotificationTemplateController extends Controller
{
    public function __construct(
        private readonly NotificationTemplateHandler $handler
    ) {
    }

    /**
     * Store a notification template.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $template = $this->handler->storeFromRequest($request);

        return $this->redirectToTemplateList(
            sprintf(CenterNotificationTemplateConstants::MESSAGE_CREATED, $template['name']),
            $template['id']
        );
    }

    /**
     * Update a notification template.
     *
     * @param int $id
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function update(int $id, Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $template = $this->handler->updateFromRequest($id, $request);

        return $this->redirectToTemplateList(
            sprintf(CenterNotificationTemplateConstants::MESSAGE_UPDATED, $template['name']),
            $template['id']
        );
    }

    /**
     * Delete a notification template.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $name = $this->handler->destroy($id);

        return $this->redirectToTemplateList(
            sprintf(CenterNotificationTemplateConstants::MESSAGE_DELETED, $name)
        );
    }

    /**
     * Redirect to the notification page with the template list reopened.
     *
     * @param string $message
     * @param int|null $highlightId
     *
     * @return RedirectResponse
     */
    private function redirectToTemplateList(string $message, ?int $highlightId = null): RedirectResponse
    {
        return redirect(CenterNotificationTemplateConstants::REDIRECT_PATH)
            ->with('flash_message', $message)
            ->with(CenterNotificationTemplateConstants::FLASH_OPEN_LIST, true)
            ->with(CenterNotificationTemplateConstants::FLASH_HIGHLIGHT_ID, $highlightId);
    }

    /**
     * Determine whether the current session belongs to a center administrator.
     *
     * @return bool
     */
    private function guard(): bool
    {
        return (bool)session('emailtrungtam');
    }
}
