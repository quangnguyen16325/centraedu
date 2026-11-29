<?php

namespace App\Controller\GV;

use App\Controller\Controller;
use App\Handler\Center\CenterClassroomModerationHandler;
use App\Handler\Center\ClassroomSessionMediaHandler;
use App\Handler\Center\PhongHocHandler;
use App\Handler\Center\WebRtcRoomHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class GvClassroomController extends Controller
{
    public function __construct(
        private readonly PhongHocHandler $handler,
        private readonly CenterClassroomModerationHandler $moderationHandler,
        private readonly ClassroomSessionMediaHandler $mediaHandler,
        private readonly WebRtcRoomHandler $webRtcRoomHandler
    ) {
    }

    /**
     * Join the classroom session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return View|Factory|RedirectResponse
     */
    public function join(Request $request, int $sessionId): View|Factory|RedirectResponse
    {
        $isRecordingMode = '1' == $request->query('recording');

        if (!$isRecordingMode) {
            $gvEmail = session()->get('emailgv') ?? session()->get('email');

            if (!$gvEmail) {
                return redirect()->to('/gv')->with('flash_error', 'Vui lòng đăng nhập.');
            }

            $userEmail = $gvEmail;
            $userName = $this->mediaHandler->resolveTeacherDisplayName((string)$gvEmail);
        } else {
            $userEmail = 'recorder@system';
            $userName = 'Hệ thống ghi hình';
        }

        $session = $this->handler->getSessionById($sessionId);

        if (!$session) {
            return back()->with('flash_error', 'Không tìm thấy buổi học.');
        }

        $lhpId = $session->center_lhp_id;
        $classInfo = $this->handler->getClassInfo($lhpId);
        $config = $this->handler->getOrCreateConfig($lhpId);

        $homeworks = $this->handler->getHomeworks($lhpId);
        $materials = $this->handler->getCurriculumMaterials($classInfo->program_id ?? null);

        if (!$isRecordingMode && !$this->handler->isParticipant($lhpId, $userEmail, 'teacher')) {
            return back()->with('flash_error', 'Bạn không có quyền truy cập lớp học này.');
        }

        if (!$isRecordingMode) {
            $accessStatus = $this->mediaHandler->getMeetingAccessStatus($session, 'teacher');

            if (!$accessStatus['accessible']) {
                return back()->with('flash_error', $accessStatus['message']);
            }
        }

        if (!$isRecordingMode && 'jitsi' === ($config->room_type ?? '')) {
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
                $this->handler->recordTeacherJoined($sessionId, $userEmail);

                return redirect()->away($joinInfo['url']);
            }

            return back()->with('flash_error', $joinInfo['error'] ?? 'Lỗi kết nối Jitsi Meet');
        }

        $portalContext = 'gv';
        $canManageRoom = true;
        $providedToken = null;

        if ($this->mediaHandler->isLiveKitConfigured()) {
            try {
                if ($isRecordingMode) {
                    $tokenData = $this->mediaHandler->issueRecorderToken($sessionId, $userEmail, $userName);
                } else {
                    $tokenData = $this->webRtcRoomHandler->issueToken($sessionId, $request);
                }

                $providedToken = $tokenData['token'];
            } catch (Exception $e) {
                return back()->with('flash_error', $e->getMessage());
            }
        }

        $connection = $this->moderationHandler->createTeacherParticipantConnection(
            $sessionId,
            (string)$config->room_name,
            $userEmail,
            $userName,
            $providedToken,
            $isRecordingMode
        );
        $token = $connection['token'];
        $wsUrl = $connection['ws_url'];
        $mediaAccess = $connection['media_access'];
        $moderationClientConfig = $connection['client_config'];
        $isTeacher = $connection['is_teacher'];
        $canModerate = $connection['can_moderate'];
        $recordingState = $this->moderationHandler->getRecordingViewState(
            $this->handler->getRecordingBySession($sessionId),
            $connection['configured'],
            (bool)($config->auto_record ?? false)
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
            'portalContext',
            'isRecordingBeforeJoin',
            'recordingStartedAt',
            'autoRecord',
            'isRecordingMode',
            'homeworks',
            'materials'
        ));
    }

    /**
     * Mark teacher as joined after classroom connection succeeds.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function markJoined(Request $request, int $sessionId): JsonResponse
    {
        $email = session()->get('emailgv') ?? session()->get('email');
        $ok = $this->handler->recordTeacherJoined($sessionId, $email);

        return response()->json(['ok' => $ok], $ok ? 200 : 403);
    }

    /**
     * Mark teacher as left and finish actual teaching duration.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function markLeft(Request $request, int $sessionId): JsonResponse
    {
        $email = session()->get('emailgv') ?? session()->get('email');
        $ok = $this->handler->recordTeacherLeft($sessionId, $email);

        return response()->json(['ok' => $ok], $ok ? 200 : 403);
    }

    /**
     * Start server-side recording manually.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function startRecording(Request $request, int $sessionId): JsonResponse
    {
        $recordingUrl = route('gv.center.classroom.join', ['sessionId' => $sessionId]) . '?recording=1';

        return response()->json($this->mediaHandler->startServerRecording($sessionId, $recordingUrl));
    }

    /**
     * Stop server-side recording manually.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function stopRecording(Request $request, int $sessionId): JsonResponse
    {
        return response()->json($this->mediaHandler->stopServerRecording($sessionId));
    }

    /**
     * Upload and save recording file.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return JsonResponse
     */
    public function uploadRecording(Request $request, int $sessionId): JsonResponse
    {
        @set_time_limit(1800);

        $gvEmail = session()->get('emailgv');

        if (!$gvEmail) {
            return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        $session = $this->handler->getSessionById($sessionId);

        if (!$session) {
            return response()->json(['ok' => false, 'error' => 'Session not found'], 404);
        }

        $file = $request->file('recording');

        if (!$file) {
            return response()->json(['ok' => false, 'error' => 'No file uploaded'], 400);
        }

        if (!$file->isValid()) {
            Log::error('Uploaded file is invalid in uploadRecording. Error code: ' . $file->getError() . ', message: ' . $file->getErrorMessage());

            return response()->json([
                'ok' => false,
                'error' => 'File upload error: ' . $file->getErrorMessage() . ' (Code: ' . $file->getError() . '). Please check your server PHP configuration.',
            ], 400);
        }

        $result = $this->handler->handleRecordingUpload(
            $file,
            (int)$session->center_lhp_id,
            $sessionId,
            $session->room_name ?? null,
            (int)$request->input('duration_minutes', 0)
        );

        return response()->json($result);
    }

    /**
     * Upload slide PDF for the classroom.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadSlide(Request $request): JsonResponse
    {
        $gvEmail = session()->get('emailgv');

        if (!$gvEmail) {
            return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        try {
            $request->validate(['file' => 'required']);
        } catch (ValidationException $e) {
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 422);
        }

        $result = $this->handler->uploadSlide($request->file('file'));

        return response()->json($result);
    }

    /**
     * Set LiveKit room recording metadata for sync status.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function setRecordingMetadata(Request $request, int $sessionId): JsonResponse
    {
        $gvEmail = session()->get('emailgv');

        if (!$gvEmail) {
            return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        $recording = (bool)$request->input('recording', false);

        return response()->json($this->mediaHandler->updateRoomRecordingMetadata($sessionId, $recording));
    }
}
