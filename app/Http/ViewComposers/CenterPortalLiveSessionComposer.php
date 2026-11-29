<?php

namespace App\Http\ViewComposers;

use App\Constants\CenterNotificationConstants;
use App\Handler\Center\CenterPortalLiveSessionHandler;
use App\Handler\Center\CenterStudentSidebarHandler;
use App\Handler\Center\GiangVien\GvCenterHandler;
use Illuminate\View\View;

class CenterPortalLiveSessionComposer
{
    public function __construct(
        private readonly CenterPortalLiveSessionHandler $handler,
        private readonly GvCenterHandler $gvCenterHandler,
        private readonly CenterStudentSidebarHandler $studentSidebarHandler
    ) {
    }

    /**
     * Share the current session with center portal layouts.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        if ('trungtam.center_gv_master' === $view->getName()) {
            $teacherId = session('idgv') ? (int)session('idgv') : null;
            $teacherEmail = (string)session('emailgv', session('tengv', ''));
            $teacherName = (string)session('tengv', $teacherEmail);
            $centerFavicon = (string)(setting('center.favicon_url') ?: '/images/logo_site.png');
            $hasExternalFavicon = false !== filter_var($centerFavicon, FILTER_VALIDATE_URL);
            $isTimetable = request()->is('*/thoi-khoa-bieu*')
                || request()->is('*/tkb-tuan*')
                || request()->is('*/tkb-thang*');

            $view->with([
                'todaySession' => $this->handler->getTeacherSession($teacherId),
                'teacherNotificationMenuUrl' => route(CenterNotificationConstants::ROUTE_NOTIFICATION_LIST),
                'teacherNotificationMenuLabel' => CenterNotificationConstants::MENU_LABEL,
                'teacherNotificationMenuActive' => request()->is('gv/center/thong-bao*'),
                'faviconUrl' => $hasExternalFavicon
                    ? $centerFavicon
                    : asset(ltrim($centerFavicon, '/')) . '?v=2',
                'faviconFallbackUrl' => $hasExternalFavicon
                    ? null
                    : asset('public/' . ltrim($centerFavicon, '/')) . '?v=2',
            ] + $this->gvCenterHandler->getSidebarViewData(
                $teacherId,
                $teacherEmail,
                $teacherName,
                $isTimetable
            ));

            return;
        }

        $masv = session('masv') ? (string)session('masv') : null;

        $view->with(array_merge(
            ['liveSession' => $this->handler->getStudentSession($masv)],
            $this->studentSidebarHandler->getSidebarViewData($masv)
        ));
    }
}
