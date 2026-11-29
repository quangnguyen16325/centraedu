<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\CenterClassManagementHandler;
use App\Handler\Center\CenterClassScheduleHandler;
use App\Handler\Center\CenterClassSetupResultHandler;
use App\Handler\Center\CenterStudentTagHandler;
use App\Handler\Center\ClassAssignmentRequestHandler;
use App\Handler\Center\LopHocPhanHandler;
use App\Handler\Center\PhongHocHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CenterLopHocPhanController extends AbstractAdminController
{
    public function __construct(
        private readonly LopHocPhanHandler $handler,
        private readonly PhongHocHandler $classroomHandler,
        private readonly ClassAssignmentRequestHandler $assignmentRequestHandler,
        private readonly CenterClassManagementHandler $managementHandler,
        private readonly CenterClassScheduleHandler $scheduleHandler,
        private readonly CenterClassSetupResultHandler $setupResultHandler,
        private readonly CenterStudentTagHandler $studentTagHandler
    ) {
        parent::__construct();
    }

    /**
     * List classes.
     *
     * @param Request $request
     *
     * @return View|Factory
     */
    public function index(Request $request): View|Factory
    {
        $view = $this->managementHandler->getIndexViewData($request);

        return view($view['view'], $view['data']);
    }

    /**
     * Show detail with all related data.
     *
     * @param int $id
     * @param Request $request
     *
     * @return View|Factory
     */
    public function show(int $id, Request $request): View|Factory
    {
        $data = $this->handler->getShowData($id, $request->has('all_sessions'));

        if (!$data) {
            abort(404);
        }

        $data = $this->studentTagHandler->withClassShowTagData($data, $id);

        if ($request->boolean('session_panel')) {
            return view('trungtam.lophocphan.partials.session_panel', $data);
        }

        return view('trungtam.lophocphan.show', $data);
    }

    /**
     * Create form.
     *
     * @param Request $request
     *
     * @return View|Factory
     */
    public function create(Request $request): View|Factory
    {
        $data = $this->classroomHandler->withJitsiPermissionFormData(
            $this->handler->getCreateFormData($request)
        );
        $data = $this->assignmentRequestHandler->applyCreateClassPrefill(
            $data,
            (int)$request->input('assignment_request_id')
        );

        return view('trungtam.lophocphan.create', $data);
    }

    /**
     * Check if class code exists.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkMaLop(Request $request): JsonResponse
    {
        return response()->json([
            'exists' => $this->handler->maLopExists(
                $request->input('ma_lop'),
                $request->input('id') ? (int)$request->input('id') : null
            ),
        ]);
    }

    /**
     * Get schedules assigned to selected teachers.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function teacherAvailability(Request $request): JsonResponse
    {
        return response()->json($this->handler->getTeacherAvailabilityFromRequest($request));
    }

    /**
     * Check selected students against the configured class schedule.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function studentScheduleConflicts(Request $request): JsonResponse
    {
        return response()->json($this->handler->validateStudentScheduleFromRequest($request));
    }

    /**
     * Store new class.
     *
     * @param Request $request
     *
     * @throws AuthorizationException|ValidationException
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $result = $this->handler->createFromSetupRequest($request);
        $message = !empty($result['warning'])
            ? $result['warning']
            : 'Tạo lớp học thành công' . ($result['session_count'] > 0 ? " ({$result['session_count']} buổi học đã tạo)" : '');

        return redirect()->route('ad.center.lhp.index')
            ->with(!empty($result['warning']) ? 'flash_warning' : 'flash_message', $message);
    }

    /**
     * Show the class setup result.
     *
     * @param string $token
     *
     * @return View|Factory
     */
    public function setupResult(string $token): View|Factory
    {
        return view(
            'trungtam.lophocphan.setup_result',
            $this->setupResultHandler->getViewData($token)
        );
    }

    /**
     * Export the class setup result.
     *
     * @param string $token
     *
     * @return BinaryFileResponse
     */
    public function exportSetupResult(string $token): BinaryFileResponse
    {
        return $this->setupResultHandler->export($token);
    }

    /**
     * Edit form.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View|Factory
     */
    public function edit(Request $request, int $id): View|Factory
    {
        $data = $this->handler->getEditFormData($request, $id);

        if (!$data) {
            abort(404);
        }

        $classroomConfig = $this->classroomHandler->getOrCreateConfig($id);
        $data['classroom_config'] = $classroomConfig;
        $data = $this->classroomHandler->withJitsiPermissionFormData($data, $classroomConfig);

        return view('trungtam.lophocphan.edit', $data);
    }

    /**
     * Update class.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws QueryException|ValidationException
     *
     * @return JsonResponse|RedirectResponse
     */
    public function update(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $sessionCount = $this->handler->updateFromSetupRequest($request, $id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật lớp học ({$sessionCount} buổi học đã tạo)",
                'redirect' => route('ad.center.lhp.index'),
            ]);
        }

        return redirect()->route('ad.center.lhp.index')
            ->with('flash_message', "Đã cập nhật lớp học ({$sessionCount} buổi học đã tạo)");
    }

    /**
     * Update participant visibility from the management list.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function updateParticipantVisibility(Request $request, int $id): JsonResponse
    {
        return response()->json($this->managementHandler->updateParticipantVisibility($id, $request));
    }

    /**
     * Delete class (soft).
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $result = $this->managementHandler->delete($id);

        return redirect()->route('ad.center.lhp.index')
            ->with($result['flash_key'], $result['message']);
    }

    /**
     * Load class sessions.
     *
     * @param int $id
     * @param Request $request
     *
     * @return View|Factory
     */
    public function sessions(int $id, Request $request): View|Factory
    {
        return view(
            'trungtam.lophocphan._sessions',
            $this->managementHandler->getSessionViewData($id, $request)
        );
    }

    /**
     * Render the class program schedule fragment.
     *
     * @param int $id
     * @param Request $request
     *
     * @return View|Factory
     */
    public function programSchedule(int $id, Request $request): View|Factory
    {
        $data = $this->handler->getProgramScheduleData($id, $request);

        if (!$data) {
            abort(404);
        }

        return view('trungtam.lophocphan.partials.program_schedule', [
            'lhp' => $data['lhp'],
            'programSchedule' => $data['programSchedule'],
            'scheduleExpanded' => true,
        ]);
    }

    /**
     * Cancel a class.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function cancel(int $id): RedirectResponse
    {
        $result = $this->managementHandler->cancel($id);

        return redirect()->route('ad.center.lhp.index')
            ->with($result['flash_key'], $result['message']);
    }

    /**
     * Create a manual class session.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws ValidationException
     *
     * @return JsonResponse|RedirectResponse
     */
    public function storeSession(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $sessionId = $this->scheduleHandler->create($request, $id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã thêm buổi học thủ công.',
                'session_id' => $sessionId,
            ]);
        }

        return redirect()->route('ad.center.lhp.show', ['id' => $id, 'all_sessions' => 1])
            ->with('flash_message', 'Đã thêm buổi học thủ công.');
    }

    /**
     * Update a class session.
     *
     * @param Request $request
     * @param int $id
     * @param string $mode
     * @param int $sessionId
     *
     * @throws ValidationException
     *
     * @return JsonResponse|RedirectResponse
     */
    public function updateSession(
        Request $request,
        int $id,
        string $mode,
        int $sessionId
    ): JsonResponse|RedirectResponse {
        $this->scheduleHandler->update($request, $id, $mode, $sessionId);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật buổi học.',
            ]);
        }

        return redirect()->route('ad.center.lhp.show', ['id' => $id, 'all_sessions' => 1])
            ->with('flash_message', 'Đã cập nhật buổi học.');
    }

    /**
     * Check teacher schedule conflict for a session slot.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function checkTeacherConflict(Request $request, int $id): JsonResponse
    {
        $result = $this->scheduleHandler->checkTeacherConflict($request, $id);

        return response()->json($result);
    }

    /**
     * Cancel a class session or delete a manual session.
     *
     * @param Request $request
     * @param int $id
     * @param string $mode
     * @param int $sessionId
     *
     * @throws ValidationException
     *
     * @return JsonResponse|RedirectResponse
     */
    public function destroySession(Request $request, int $id, string $mode, int $sessionId): JsonResponse|RedirectResponse
    {
        $forceDelete = $request->boolean('force_delete') || $request->has('delete');
        $this->scheduleHandler->cancel($id, $mode, $sessionId, $forceDelete);

        $message = $forceDelete ? 'Đã xóa buổi học phát sinh.' : 'Đã hủy buổi học.';

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('ad.center.lhp.show', ['id' => $id, 'all_sessions' => 1])
            ->with('flash_message', $message);
    }

    /**
     * Download the class student assignment import template.
     *
     * @return BinaryFileResponse
     */
    public function downloadStudentImportTemplate(): BinaryFileResponse
    {
        return $this->handler->downloadStudentImportTemplate();
    }

    /**
     * Preview a student import file.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function previewStudentImport(Request $request): JsonResponse
    {
        return response()->json($this->handler->previewStudentImport($request));
    }

    /**
     * Add student to class.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function addStudent(Request $request, int $lhpId): JsonResponse
    {
        $this->handler->addStudentFromRequest($request, $lhpId);

        return response()->json(['success' => true]);
    }

    /**
     * Remove student from class.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function removeStudent(Request $request, int $lhpId): JsonResponse
    {
        $this->handler->removeStudentFromRequest($request, $lhpId);

        return response()->json(['success' => true]);
    }

    /**
     * Import students to class.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function importStudents(Request $request, int $lhpId): JsonResponse
    {
        $count = $this->handler->importStudentsFromRequest($request, $lhpId);

        return response()->json(['success' => true, 'imported' => $count]);
    }

    /**
     * Toggle an attention tag for a student in a class.
     *
     * @param Request $request
     * @param int $id
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function toggleStudentTag(Request $request, int $id): JsonResponse
    {
        $result = $this->studentTagHandler->toggleFromClass($request, $id);
        $status = !empty($result['success']) ? 200 : 422;

        return response()->json($result, $status);
    }
}
