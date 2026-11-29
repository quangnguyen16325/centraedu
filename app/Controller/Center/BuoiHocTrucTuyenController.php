<?php

namespace App\Controller\Center;

use App\Constants\CenterClassSessionConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\CenterOnlineSessionLifecycleHandler;
use App\Handler\Center\Online\CenterOnlineSessionHandler;
use App\Handler\Center\PhongHocHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuoiHocTrucTuyenController extends AbstractAdminController
{
    public function __construct(
        private readonly CenterOnlineSessionHandler $handler,
        private readonly CenterOnlineSessionLifecycleHandler $sessionLifecycleHandler,
        private readonly PhongHocHandler $classroomHandler
    ) {
        parent::__construct();
    }

    /**
     * Display the multi-mode calendar view.
     *
     * @param Request $request
     *
     * @return View|JsonResponse
     */
    public function calendar(Request $request): View|JsonResponse
    {
        $filters = $this->handler->getCalendarListFilters($request);
        $schedules = $this->handler->getPaginatedSchedules($filters);

        if ($request->boolean('ajax')) {
            return response()->json([
                'html' => view('trungtam.online._calendar_list', compact('schedules'))->render(),
                'total' => $schedules->total(),
            ]);
        }

        $calendarEvents = [];
        $classes = $this->handler->getActiveClasses();
        $classSelectOptions = $this->handler->getClassSelectOptions($classes);
        $modeSelectOptions = CenterClassSessionConstants::MODE_FILTER_OPTIONS;
        $perPageSelectOptions = CenterClassSessionConstants::PER_PAGE_OPTIONS;

        return view('trungtam.online.calendar', compact(
            'calendarEvents',
            'classes',
            'schedules',
            'filters',
            'classSelectOptions',
            'modeSelectOptions',
            'perPageSelectOptions'
        ));
    }

    /**
     * Get calendar events JSON for date range (AJAX).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function calendarEvents(Request $request): JsonResponse
    {
        $start = $request->input('start');
        $end = $request->input('end');
        $mode = (string)$request->input('mode', 'all');
        $classId = $request->filled('class_id') ? (int)$request->input('class_id') : null;

        $events = $this->handler->getCalendarEvents($start, $end, $mode, $classId);

        return response()->json($events);
    }

    /**
     * Store a new teaching session.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'center_lhp_id' => 'required|integer',
            'email_gv' => 'required|email',
            'ngay' => 'required|date',
            'gio_bat_dau' => 'required',
            'gio_ket_thuc' => 'required',
        ]);

        $this->handler->createSession([
            'center_lhp_id' => $request->input('center_lhp_id'),
            'email_gv' => $request->input('email_gv'),
            'ngay' => $request->input('ngay'),
            'gio_bat_dau' => $request->input('gio_bat_dau'),
            'gio_ket_thuc' => $request->input('gio_ket_thuc'),
            'link_meeting' => $request->input('link_meeting') ?? $request->input('meeting_url'),
            'noi_dung' => $request->input('noi_dung'),
        ]);

        return back()->with('flash_message', 'Thêm buổi dạy trực tuyến thành công!');
    }

    /**
     * Delete a teaching session.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->handler->deleteSession($id);

        return back()->with('flash_message', 'Xóa buổi dạy trực tuyến thành công.');
    }

    /**
     * Finish a teaching session and close its meeting link.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function finish(int $id): RedirectResponse
    {
        $result = $this->sessionLifecycleHandler->finishForAdmin($id);

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Generate a Zoom meeting link for one session.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function createZoomMeeting(int $id): RedirectResponse
    {
        $result = $this->handler->generateZoomLinkForSession($id);

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Return a registration-free shared Zoom link.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function publicZoomLink(int $id): JsonResponse
    {
        $result = $this->handler->getPublicZoomLink($id);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Create a Zoom meeting via AJAX for the modal.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function createZoomMeetingAjax(Request $request): JsonResponse
    {
        $result = $this->handler->createZoomMeetingAjax(
            (string)$request->input('topic', 'Online Classroom'),
            $request->input('start_time'),
            (int)$request->input('duration', 60)
        );

        if ($result['error']) {
            return response()->json(['ok' => false, 'error' => $result['error']], 422);
        }

        return response()->json(['ok' => true, 'join_url' => $result['join_url']]);
    }

    /**
     * Display the weekly schedule view.
     *
     * @param Request $request
     *
     * @return View|JsonResponse
     */
    public function schedule(Request $request): View|JsonResponse
    {
        $data = $this->handler->getClassScheduleViewData(
            $request,
            (bool)session('emailtrungtam')
        );

        if ($request->boolean('ajax')) {
            return response()->json([
                'html' => view('trungtam.online._schedule_results', $data)->render(),
                'total' => $data['classes']->total(),
            ]);
        }

        return view('trungtam.online.schedule', $data);
    }

    /**
     * Return the read-only room presence snapshot.
     *
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function presence(int $sessionId): JsonResponse
    {
        return response()->json($this->handler->presence($sessionId))->header('Cache-Control', 'private, no-store');
    }

    /**
     * Return sessions for an expanded online class row.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function classSessions(Request $request, int $classId): JsonResponse
    {
        $data = $this->handler->getClassSessionsViewData(
            $classId,
            $request,
            (bool)session('emailtrungtam')
        );

        return response()->json([
            'html' => view('trungtam.online._schedule_class_sessions', $data)->render(),
        ]);
    }

    /**
     * Return students for one online class.
     *
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function classStudents(int $classId): JsonResponse
    {
        $data = $this->handler->getClassStudentsViewData($classId);

        return response()->json([
            'html' => view('trungtam.online._schedule_students', $data)->render(),
        ]);
    }
}
