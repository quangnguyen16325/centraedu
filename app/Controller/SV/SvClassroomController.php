<?php

namespace App\Controller\SV;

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
use Illuminate\Validation\ValidationException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class SvClassroomController extends Controller
{
    public function __construct(
        private readonly PhongHocHandler $handler,
        private readonly CenterClassroomModerationHandler $moderationHandler,
        private readonly ClassroomSessionMediaHandler $mediaHandler,
        private readonly WebRtcRoomHandler $webRtcRoomHandler
    ) {
    }

    /**
     * Join the classroom session as a student.
     *
     * @param int $sessionId
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return View|Factory|RedirectResponse
     */
    public function join(int $sessionId): View|Factory|RedirectResponse
    {
        $masv = session()->get('masv');
        $svEmail = session()->get('email') ?? session()->get('emailgv');

        if (!$masv && !$svEmail) {
            return redirect()->to('/sv/auth/login')->with('flash_error', 'Vui lòng đăng nhập.');
        }

        $session = $this->handler->getSessionById($sessionId);

        if (!$session) {
            return back()->with('flash_error', 'Không tìm thấy buổi học.');
        }

        $lhpId = $session->center_lhp_id;
        $userEmail = $masv ?: ($svEmail ?: 'anonymous');

        if (!$this->handler->isParticipant($lhpId, $userEmail, 'student')) {
            return back()->with('flash_error', 'Bạn không được phép tham gia lớp học này.');
        }

        $classInfo = $this->handler->getClassInfo($lhpId);
        $config = $this->handler->getOrCreateConfig($lhpId);

        $homeworks = $this->handler->getHomeworks($lhpId);
        $materials = $this->handler->getCurriculumMaterials($classInfo->program_id ?? null);
        $userName = $this->handler->resolveStudentName($masv);

        $accessStatus = $this->mediaHandler->getMeetingAccessStatus($session);

        if (!$accessStatus['accessible']) {
            return back()->with('flash_error', $accessStatus['message']);
        }

        if ('jitsi' === ($config->room_type ?? '')) {
            if (!$this->mediaHandler->isJitsiConfigured()) {
                return back()->with('flash_error', 'Jitsi chưa được cấu hình. Vui lòng liên hệ quản trị viên.');
            }

            $classTitle = $classInfo->ten_lop ?? ('Lớp #' . $lhpId);
            $joinInfo = $this->mediaHandler->buildJitsiJoinInfo(
                $lhpId,
                $session->id,
                $userEmail,
                $userName,
                false,
                $classTitle,
                $config->jitsi_student_perms ?? null
            );

            if ($joinInfo['url']) {
                $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

                return view('trungtam.classroom.jitsi_bridge', [
                    'joinInfo' => $joinInfo,
                    'session' => $session,
                    'classTitle' => $classTitle,
                    'displayName' => $userName,
                    'email' => $userEmail,
                    'joinedUrl' => $hvBase . '/classroom/' . $session->id . '/joined',
                    'leftUrl' => $hvBase . '/classroom/' . $session->id . '/left',
                    'backUrl' => $hvBase . '/hoc-tap',
                ]);
            }

            return back()->with('flash_error', $joinInfo['error'] ?? 'Lỗi kết nối Jitsi Meet');
        }

        $portalContext = 'sv';
        $canManageRoom = false;
        $providedToken = null;

        try {
            $providedToken = $this->webRtcRoomHandler->issueToken($sessionId, request())['token'];
        } catch (Exception $e) {
            return back()->with('flash_error', $e->getMessage());
        }

        $connection = $this->moderationHandler->createStudentParticipantConnection(
            $sessionId,
            (string)$config->room_name,
            $userEmail,
            $userName . ' (' . $masv . ')',
            $providedToken
        );
        $token = $connection['token'];
        $wsUrl = $connection['ws_url'];
        $mediaAccess = $connection['media_access'];
        $moderationClientConfig = $connection['client_config'];
        $isTeacher = $connection['is_teacher'];
        $canModerate = $connection['can_moderate'];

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
            'homeworks',
            'materials'
        ));
    }

    /**
     * Mark student as joined after classroom connection succeeds.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function markJoined(Request $request, int $sessionId): JsonResponse
    {
        $masv = session()->get('masv');
        $email = session()->get('email') ?? session()->get('emailgv');
        $name = $this->handler->resolveStudentName($masv);
        $ok = $this->handler->recordStudentJoined($sessionId, $masv, $email, $name);

        return response()->json(['ok' => $ok], $ok ? 200 : 403);
    }

    /**
     * Mark student as left and close the current attendance segment.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function markLeft(Request $request, int $sessionId): JsonResponse
    {
        $masv = session()->get('masv');
        $email = session()->get('email') ?? session()->get('emailgv');
        $name = $this->handler->resolveStudentName($masv);
        $ok = $this->handler->recordStudentLeft($sessionId, $masv, $email, $name);

        return response()->json(['ok' => $ok], $ok ? 200 : 403);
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
        $masv = session()->get('masv');
        $svEmail = session()->get('email');

        if (!$masv && !$svEmail) {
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
}
