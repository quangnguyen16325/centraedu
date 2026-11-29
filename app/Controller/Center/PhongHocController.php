<?php

namespace App\Controller\Center;

use App\Constants\MeetingPlatformConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\CenterClassroomModerationHandler;
use App\Handler\Center\CenterClassroomWorkspaceHandler;
use App\Handler\Center\ClassroomSessionMediaHandler;
use App\Handler\Center\LopHocPhanHandler;
use App\Handler\Center\PhongHocHandler;
use App\Handler\Center\WebRtcRoomHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;

class PhongHocController extends AbstractAdminController
{
    public function __construct(
        private readonly PhongHocHandler $handler,
        private readonly CenterClassroomModerationHandler $moderationHandler,
        private readonly CenterClassroomWorkspaceHandler $workspaceHandler,
        private readonly LopHocPhanHandler $lhpHandler,
        private readonly ClassroomSessionMediaHandler $mediaHandler,
        private readonly WebRtcRoomHandler $webRtcRoomHandler
    ) {
        $this->middleware(function ($request, $next) {
            if (null === session()->get('emailtrungtam') && null === session()->get('emailadmin')) {
                session()->put('url.intended_admin', $request->fullUrl());

                return redirect()->to('/admincp');
            }

            return $next($request);
        })->except(['driveAuth', 'driveCallback', 'livekitWebhook']);
    }

    /**
     * Join the classroom session by session ID.
     *
     * @param int $sessionId
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return View|Factory|RedirectResponse
     */
    public function join(int $sessionId): View|Factory|RedirectResponse
    {
        $session = $this->handler->getSessionById($sessionId);

        if (!$session) {
            return back()->with('flash_error', 'Không tìm thấy buổi học.');
        }

        $lhpId = $session->center_lhp_id;
        $classInfo = $this->handler->getClassInfo($lhpId);
        $config = $this->handler->getOrCreateConfig($lhpId);

        $homeworks = $this->handler->getHomeworks($lhpId);
        $materials = $this->handler->getCurriculumMaterials($classInfo->program_id ?? null);

        $userEmail = session()->get('emailtrungtam')
            ?? session()->get('emailadmin')
            ?? session()->get('email')
            ?? 'guest';
        $userName = session()->get('ten') ?? session()->get('ho_ten') ?? $userEmail;
        $canManageRoom = true;

        if ('jitsi' === ($config->room_type ?? '')) {
            if (!$this->mediaHandler->isJitsiConfigured()) {
                return back()->with('flash_error', 'Jitsi chưa được cấu hình. Vui lòng thêm JITSI_JWT_SECRET vào file .env');
            }

            $classTitle = $classInfo->ten_lop ?? ('Lớp #' . $lhpId);
            $joinInfo = $this->mediaHandler->buildJitsiJoinInfo(
                $lhpId,
                $session->id,
                $userEmail,
                $userName,
                true,
                $classTitle,
                $config->jitsi_teacher_perms ?? null
            );

            if ($joinInfo['url']) {
                return redirect()->away($joinInfo['url']);
            }

            return back()->with('flash_error', $joinInfo['error'] ?? 'Lỗi kết nối Jitsi Meet');
        }

        $providedToken = null;

        if ($this->mediaHandler->isLiveKitConfigured()) {
            try {
                $providedToken = $this->webRtcRoomHandler->issueToken($sessionId, request())['token'];
            } catch (Exception $e) {
                return back()->with('flash_error', $e->getMessage());
            }
        }

        $connection = $this->moderationHandler->createAdminParticipantConnection(
            $sessionId,
            (string)$config->room_name,
            $userEmail,
            $userName,
            $providedToken
        );
        $token = $connection['token'];
        $wsUrl = $connection['ws_url'];
        $mediaAccess = $connection['media_access'];
        $moderationClientConfig = $connection['client_config'];
        $isTeacher = $connection['is_teacher'];
        $canModerate = $connection['can_moderate'];
        $recordingState = $this->moderationHandler->getRecordingViewState(
            $this->handler->getRecordingBySession($sessionId),
            $connection['configured']
        );
        $isRecordingBeforeJoin = $recordingState['is_recording_before_join'];
        $recordingStartedAt = $recordingState['recording_started_at'];
        $autoRecord = $recordingState['auto_record'];

        return view('trungtam.classroom.room', compact(
            'session',
            'classInfo',
            'config',
            'token',
            'wsUrl',
            'userEmail',
            'userName',
            'isTeacher',
            'canManageRoom',
            'canModerate',
            'mediaAccess',
            'moderationClientConfig',
            'isRecordingBeforeJoin',
            'recordingStartedAt',
            'autoRecord',
            'homeworks',
            'materials'
        ) + ['portalContext' => 'admin']);
    }

    /**
     * Find the current or upcoming session to join quickly by class.
     *
     * @param int $lhpId
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return View|Factory|RedirectResponse
     */
    public function joinByClass(int $lhpId): View|Factory|RedirectResponse
    {
        $classInfo = $this->handler->getClassInfo($lhpId);

        if (!$classInfo) {
            return back()->with('flash_error', 'Không tìm thấy lớp.');
        }

        $session = $this->handler->getCurrentSession($lhpId)
            ?? $this->mediaHandler->findUpcomingSessionForClass($lhpId);

        if (!$session) {
            return back()->with('flash_error', 'Chưa có buổi học nào cho lớp này.');
        }

        return $this->join($session->id);
    }

    /**
     * Classroom configuration settings page.
     *
     * @param int $lhpId
     *
     * @return View|Factory|RedirectResponse
     */
    public function configPage(int $lhpId): View|Factory|RedirectResponse
    {
        $classInfo = $this->handler->getClassInfo($lhpId);

        if (!$classInfo) {
            return back()->with('flash_error', 'Không tìm thấy lớp.');
        }

        $config = $this->handler->getOrCreateConfig($lhpId);
        $recordings = $this->handler->getRecordings($lhpId);
        $workspaceSessionSelectOptions = $this->workspaceHandler->getClassSessionSelectOptionsForAdmin($lhpId);
        $workspaceMaterialPlatforms = MeetingPlatformConstants::SESSION_MATERIAL_PLATFORMS;
        $workspaceSessionId = '';
        $workspaceBaseTemplate = '/admincp/center/classroom/{sessionId}/workspace';
        $workspaceCanManage = true;
        $workspaceCanPresent = false;
        $zoomSessions = $this->handler->getZoomSessionsForLivestream($lhpId);
        $storageUsage = $this->mediaHandler->getStorageUsage();
        $configStatCards = $this->handler->buildConfigurationStatCards($config, $storageUsage, $recordings->count());

        return view('trungtam.classroom.config', array_merge(
            compact(
                'classInfo',
                'config',
                'recordings',
                'storageUsage',
                'workspaceSessionSelectOptions',
                'workspaceMaterialPlatforms',
                'workspaceSessionId',
                'workspaceBaseTemplate',
                'workspaceCanManage',
                'workspaceCanPresent',
                'configStatCards',
                'zoomSessions',
            ),
            $this->handler->getConfigurationPresentationData()
        ));
    }

    /**
     * Save classroom configuration.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return RedirectResponse
     */
    public function saveConfig(Request $request, int $lhpId): RedirectResponse
    {
        $data = $request->only([
            'room_type', 'zoom_link', 'max_participants', 'auto_record', 'recording_quality',
            'storage_provider', 'storage_folder', 'retention_days',
            'enable_chat', 'enable_screen_share', 'enable_whiteboard',
            'youtube_rtmp_url',
        ]);

        foreach (['auto_record', 'enable_chat', 'enable_screen_share', 'enable_whiteboard'] as $bool) {
            $data[$bool] = isset($data[$bool]) ? 1 : 0;
        }

        if ($request->has('jitsi_teacher_perms')) {
            $data['jitsi_teacher_perms'] = json_encode($request->input('jitsi_teacher_perms'));
        }

        if ($request->has('jitsi_student_perms')) {
            $data['jitsi_student_perms'] = json_encode($request->input('jitsi_student_perms'));
        }

        try {
            $this->handler->updateConfigWithLivestream($lhpId, $data, $request);
        } catch (RuntimeException $exception) {
            return back()->withInput()->with('flash_error', $exception->getMessage());
        }

        $this->lhpHandler->generateSessions($lhpId);

        $returnUrl = $request->input('return_url', '/admincp/center/online/lich');

        return redirect($returnUrl)->with('flash_message', 'Đã lưu cấu hình phòng học và cập nhật lịch học');
    }

    /**
     * List of recordings for a specific class.
     *
     * @param int $lhpId
     *
     * @return View|Factory
     */
    public function recordings(int $lhpId): View|Factory
    {
        return view('trungtam.classroom.recordings', $this->handler->getClassRecordingPageData($lhpId));
    }

    /**
     * Display list of all recordings (Admin View).
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return View|Factory
     */
    public function recordingsList(Request $request): View|Factory
    {
        return view(
            'trungtam.classroom.recordings_list',
            $this->handler->getRecordingListData($request)
        );
    }

    /**
     * Open a completed classroom recording.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function streamRecording(int $recordingId): Response
    {
        return $this->handler->streamRecording($recordingId);
    }

    /**
     * Open a completed Zoom recording.
     *
     * @param int $sessionId
     *
     * @return Response
     */
    public function streamZoomRecording(int $sessionId): Response
    {
        return $this->handler->streamZoomRecording($sessionId);
    }

    /**
     * Download a completed local classroom recording.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function downloadRecording(int $recordingId): Response
    {
        return $this->handler->downloadRecording($recordingId);
    }

    /**
     * Upload presentation slide (PDF) for the session.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadSlide(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'file' => 'required',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, ['pdf', 'pptx'])) {
            return response()->json(['ok' => false, 'error' => 'Chỉ hỗ trợ tải lên tệp PDF hoặc PPTX'], 422);
        }

        $filename = 'slide_' . time() . '_' . Str::random(5) . '.' . $extension;

        $file->storeAs('public/slides', $filename);
        $url = asset('storage/slides/' . $filename);

        return response()->json([
            'ok' => true,
            'url' => $url,
            'filename' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Store browser-side recording from MediaRecorder.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadRecording(Request $request): JsonResponse
    {
        @set_time_limit(1800);

        try {
            $request->validate([
                'file' => 'required',
                'center_lhp_id' => 'required',
                'session_id' => 'nullable',
                'room_name' => 'nullable|string',
                'duration_minutes' => 'nullable',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'ok' => false,
                'error' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        }

        $file = $request->file('file');

        if (!$file->isValid()) {
            Log::error('Uploaded file is invalid in PhongHocController@uploadRecording. Error code: ' . $file->getError() . ', message: ' . $file->getErrorMessage());

            return response()->json([
                'ok' => false,
                'error' => 'File upload error: ' . $file->getErrorMessage() . ' (Code: ' . $file->getError() . '). Please check your server PHP configuration.',
            ], 400);
        }

        $result = $this->handler->handleRecordingUpload(
            $file,
            (int)$request->input('center_lhp_id'),
            $request->input('session_id') ? (int)$request->input('session_id') : null,
            $request->input('room_name'),
            (int)$request->input('duration_minutes', 0)
        );

        return response()->json($result);
    }

    /**
     * Delete a recording.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function deleteRecording(int $id): RedirectResponse
    {
        $rec = $this->handler->deleteRecording($id);

        if ($rec && $rec->file_id) {
            $this->mediaHandler->deleteStoredRecordingFile($rec->file_id, $rec->storage_provider);
        }

        return back()->with('flash_message', 'Đã xóa recording');
    }

    /**
     * Handle webhooks from LiveKit (Egress, Room Finished).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function livekitWebhook(Request $request): JsonResponse
    {
        try {
            $payload = $this->webRtcRoomHandler->verifyWebhook($request);
        } catch (Exception $e) {
            Log::warning('[WebRTC] LiveKit webhook rejected: ' . $e->getMessage());

            return response()->json(['ok' => false, 'error' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        $event = $payload['event'] ?? '';

        if ('egress_started' === $event) {
            $this->mediaHandler->handleLiveKitEgressStarted($payload);
        }

        if ('egress_ended' === $event) {
            $this->mediaHandler->handleLiveKitEgressEnded($payload);
        }

        if ('room_finished' === $event) {
            $this->webRtcRoomHandler->processRoomFinishedWebhook($payload);
        }

        if ('participant_left' === $event) {
            $this->mediaHandler->handleLiveKitParticipantLeft($payload);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Redirect to Google Drive authentication.
     *
     * @return RedirectResponse
     */
    public function driveAuth(): RedirectResponse
    {
        return redirect()->away($this->mediaHandler->getDriveAuthUrl());
    }

    /**
     * Handle callback from Google OAuth.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function driveCallback(Request $request): RedirectResponse
    {
        $code = $request->get('code');

        if (!$code) {
            return redirect('/admincp/center/online/lich')
                ->with('flash_error', 'Google Drive authorization bị hủy.');
        }

        $result = $this->mediaHandler->handleDriveCallback((string)$code);

        if ($result['ok']) {
            return redirect('/admincp/center/online/lich')
                ->with('flash_message', '✅ Google Drive đã được kết nối!');
        }

        return redirect('/admincp/center/online/lich')
            ->with('flash_error', 'Lỗi kết nối Google Drive: ' . ($result['error'] ?? 'Unknown'));
    }
}
