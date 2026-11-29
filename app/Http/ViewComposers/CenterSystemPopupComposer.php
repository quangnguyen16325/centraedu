<?php

namespace App\Http\ViewComposers;

use App\Constants\CenterNotificationConstants;
use App\Handler\Center\Notification\NotificationHandler;
use Carbon\Carbon;
use Illuminate\View\View;

class CenterSystemPopupComposer
{
    public function __construct(
        private readonly NotificationHandler $handler
    ) {
    }

    /**
     * Share the active system popup with center portal layouts.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        [$viewerType, $viewerId] = $this->resolveViewer($view->getName());
        $popup = $this->handler->getActivePopupForViewer($viewerType, $viewerId);

        if ($popup) {
            $popup->type_label = CenterNotificationConstants::TYPE_LABELS[$popup->loai]
                ?? CenterNotificationConstants::TYPE_LABELS[CenterNotificationConstants::TYPE_INFO];
            $popup->icon = CenterNotificationConstants::TYPE_ICONS[$popup->loai]
                ?? CenterNotificationConstants::TYPE_ICONS[CenterNotificationConstants::TYPE_INFO];
            $popup->ends_at_label = $popup->popup_ends_at
                ? Carbon::parse($popup->popup_ends_at)->format('H:i d/m/Y')
                : null;
        }

        $view->with([
            'systemPopup' => $popup,
            'systemPopupViewerToken' => hash('sha256', $viewerType . ':' . ($viewerId ?? 'guest')),
        ]);
    }

    /**
     * Resolve the popup audience from the current center portal layout.
     *
     * @param string $viewName
     *
     * @return array
     */
    private function resolveViewer(string $viewName): array
    {
        if ('trungtam.center_sv_master' === $viewName) {
            return [CenterNotificationConstants::READER_TYPE_STUDENT, (string)session('masv')];
        }

        if ('trungtam.center_gv_master' === $viewName) {
            return [CenterNotificationConstants::READER_TYPE_TEACHER, (string)session('idgv')];
        }

        return ['staff', (string)session('emailtrungtam')];
    }
}
