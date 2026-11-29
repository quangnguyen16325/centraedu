<?php

namespace App\Handler\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterUserRoleConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\LiveSessionRepository;
use App\Services\BbbPrejoinService;
use App\Services\BbbPrejoinLocaleService;
use App\Services\BbbService;
use App\Services\Center\CenterClassroomWorkspaceService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\MeetingAccessService;
use App\Validators\Request\BbbPrejoinValidator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class BbbPrejoinHandler
{
    public function __construct(
        private readonly BbbPrejoinService $prejoinService,
        private readonly BbbService $bbbService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly CenterClassroomWorkspaceService $workspaceService,
        private readonly LiveSessionRepository $liveSessionRepository,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly BbbPrejoinLocaleService $localeService,
        private readonly BbbPrejoinValidator $validator
    ) {
    }

    /**
     * Publish the Android association for public BBB guest links.
     *
     * @return JsonResponse
     */
    public function androidAppLinks(): JsonResponse
    {
        $package = trim((string)config('services.kotora_app.android_package'));
        $fingerprints = config('services.kotora_app.android_sha256_fingerprints', []);
        $fingerprints = is_array($fingerprints) ? array_values(array_filter($fingerprints, 'is_string')) : [];
        $associations = [];

        if ('' !== $package && [] !== $fingerprints) {
            $associations[] = [
                'relation' => ['delegate_permission/common.handle_all_urls'],
                'target' => [
                    'namespace' => 'android_app',
                    'package_name' => $package,
                    'sha256_cert_fingerprints' => $fingerprints,
                ],
            ];
        }

        return response()->json($associations)
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Publish the iOS association for public BBB guest links.
     *
     * @return JsonResponse
     */
    public function iosUniversalLinks(): JsonResponse
    {
        $teamId = trim((string)config('services.kotora_app.ios_team_id'));
        $bundleId = trim((string)config('services.kotora_app.ios_bundle_id'));
        $details = [];

        if ('' !== $teamId && '' !== $bundleId) {
            $details[] = [
                'appID' => $teamId . '.' . $bundleId,
                'paths' => ['/bbb/public/*'],
            ];
        }

        return response()->json([
            'applinks' => [
                'apps' => [],
                'details' => $details,
            ],
        ])->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * Read public access settings for an administrator.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function publicSettings(Request $request, int $sessionId): JsonResponse
    {
        $this->authorizePublicManagement($request);
        $session = $this->requireBbbSession($this->liveSessionRepository->getBbbPrejoinSessionById($sessionId));

        return $this->publicSettingsResponse($session);
    }

    /**
     * Show the shared prejoin page without exposing enrolled participants.
     *
     * @param Request $request
     * @param int $sessionId
     * @param string $token
     *
     * @return Response
     */
    public function showPublic(Request $request, int $sessionId, string $token): Response
    {
        $locale = $this->localeService->normalize($request->query('lang'));

        try {
            $session = $this->resolvePublicSession($sessionId, $token);

            return $this->prejoinView([
                'error' => null,
                'participantName' => null,
                'participantRole' => null,
                'className' => $session->ten_lop,
                'teacherName' => $session->teacher_name,
                'sessionTime' => $this->formatSessionTime($session),
                'alreadyJoined' => false,
                'publicGuest' => true,
                'guestApproval' => BbbConstants::GUEST_POLICY_APPROVAL === $session->bbb_guest_policy,
                'guestNameMaxLength' => BbbConstants::PUBLIC_NAME_MAX_LENGTH,
            ] + $this->sessionSummary($session, $locale), HttpResponse::HTTP_OK, $locale);
        } catch (HttpException $exception) {
            return $this->prejoinView(['error' => $this->localeService->translate($exception->getMessage(), $locale)], $exception->getStatusCode(), $locale);
        }
    }

    /**
     * Issue a browser-specific guest identity before using the existing join flow.
     *
     * @param Request $request
     * @param int $sessionId
     * @param string $token
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function joinPublic(Request $request, int $sessionId, string $token): JsonResponse
    {
        $locale = $this->localeService->normalize($request->query('lang'));

        try {
            $session = $this->resolvePublicSession($sessionId, $token);
            $data = $this->validator->validateGuest($request->all());
            $browserHash = hash('sha256', $token . ':' . $request->session()->getId());
            $key = BbbConstants::PUBLIC_SESSION_CACHE_KEY . $browserHash;
            $guestId = BbbConstants::PUBLIC_GUEST_ID_PREFIX . substr($browserHash, 0, BbbConstants::PREJOIN_TOKEN_BYTES * 2);

            $this->enforceGuestIpQuota($sessionId, $guestId, (string)$request->ip());

            if (!$this->liveSessionRepository->canAdmitBbbGuest($sessionId, $guestId, $session->bbb_guest_limit)) {
                throw $this->guestLimitReached();
            }

            return Cache::lock($key . ':lock', BbbConstants::MEETING_LOCK_SECONDS)
                ->block(BbbConstants::MEETING_LOCK_WAIT_SECONDS, function () use ($key, $guestId, $session, $data, $locale): JsonResponse {
                    $identity = Cache::get($key);
                    $nameChanged = is_array($identity) && (($identity['name'] ?? '') !== $data['name']);

                    if (!is_array($identity) || $identity['expires_at'] <= now()->getTimestamp() || $nameChanged) {
                        $prejoinUrl = $this->prejoinService->issue($session, [
                            'id' => $guestId,
                            'name' => $data['name'],
                            'role' => BbbConstants::PUBLIC_GUEST_ROLE,
                        ]);
                        $identity = [
                            'token' => basename($prejoinUrl),
                            'name' => $data['name'],
                            'expires_at' => now()->addMinutes(BbbConstants::PREJOIN_TTL_MINUTES)->getTimestamp(),
                        ];
                        Cache::put($key, $identity, now()->addMinutes(BbbConstants::PREJOIN_TTL_MINUTES));
                    }

                    return $this->join($identity['token'], $locale, $data);
                });
        } catch (LockTimeoutException) {
            return $this->joinError('Yêu cầu vào lớp đang được xử lý. Vui lòng chờ trong giây lát.', HttpResponse::HTTP_CONFLICT, 'join_in_progress', $locale);
        } catch (HttpException $exception) {
            return $this->joinError($exception->getMessage(), $exception->getStatusCode(), null, $locale);
        }
    }

    /**
     * Render the device prejoin page without joining BBB.
     *
     * @param string $token
     * @param mixed $lang
     *
     * @return Response
     */
    public function show(string $token, mixed $lang = null): Response
    {
        $locale = $this->localeService->normalize($lang);

        try {
            [$record, $session] = $this->resolveAuthorizedContext($token);

            return $this->prejoinView([
                'error' => null,
                'participantName' => (string)$record->participant_name,
                'participantRole' => $this->roleLabel((string)$record->participant_role, $locale),
                'className' => (string)$session->ten_lop,
                'teacherName' => '' !== trim((string)$session->teacher_name)
                    ? (string)$session->teacher_name
                    : $this->localeService->messages($locale)['unassigned'],
                'sessionTime' => $this->formatSessionTime($session),
                'alreadyJoined' => $this->prejoinService->isJoined($record),
            ] + $this->sessionSummary($session, $locale), HttpResponse::HTTP_OK, $locale);
        } catch (HttpException $exception) {
            return $this->prejoinView([
                'error' => $this->localeService->translate($exception->getMessage(), $locale),
                'participantName' => null,
                'participantRole' => null,
                'className' => null,
                'teacherName' => null,
                'sessionTime' => null,
                'alreadyJoined' => false,
            ], $exception->getStatusCode(), $locale);
        }
    }

    /**
     * Create or recover the BBB meeting and return its join URL.
     *
     * @param string $token
     * @param mixed $lang
     * @param array $media
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function join(string $token, mixed $lang = null, array $media = []): JsonResponse
    {
        $locale = $this->localeService->normalize($lang);
        $media = $this->validator->validateMedia($media);
        $record = null;
        $claimed = false;

        try {
            [$record, $session] = $this->resolveAuthorizedContext($token);

            if (!$this->bbbService->isConfigured()) {
                throw new HttpException(
                    HttpResponse::HTTP_SERVICE_UNAVAILABLE,
                    MeetingPlatformConstants::LABEL_BBB . ' chưa được cấu hình.'
                );
            }

            if ($this->prejoinService->isJoined($record)) {
                return $this->joinResponse($this->buildJoinUrl($session, $record, $locale, $media));
            }

            if ($this->prejoinService->isJoining($record)) {
                return $this->joinError(
                    'Yêu cầu vào lớp đang được xử lý. Vui lòng chờ trong giây lát.',
                    HttpResponse::HTTP_CONFLICT,
                    'join_in_progress',
                    $locale
                );
            }

            $claimed = $this->prejoinService->claimJoin($record);

            if (!$claimed) {
                $latestRecord = $this->prejoinService->resolve($token);

                if ($this->prejoinService->isJoined($latestRecord)) {
                    return $this->joinResponse($this->buildJoinUrl($session, $latestRecord, $locale, $media));
                }

                return $this->joinError(
                    'Yêu cầu vào lớp đang được xử lý. Vui lòng chờ trong giây lát.',
                    HttpResponse::HTTP_CONFLICT,
                    'join_in_progress',
                    $locale
                );
            }

            $isManager = in_array(
                $record->participant_role,
                CenterMeetingAccessConstants::MANAGER_ROLES,
                true
            );
            $meeting = $this->createMeeting($session, $isManager, $record);
            $createTime = trim((string)($meeting[BbbConstants::RESPONSE_CREATE_TIME] ?? ''));

            if ('' === $createTime) {
                throw new HttpException(
                    HttpResponse::HTTP_SERVICE_UNAVAILABLE,
                    MeetingPlatformConstants::LABEL_BBB . ' chưa tạo được phòng học.'
                );
            }

            if (BbbConstants::PUBLIC_GUEST_ROLE === $record->participant_role) {
                $this->liveSessionRepository->markBbbPublicRoomCreated((int)$session->id);
            }

            $record->bbb_create_time = $createTime;
            $joinUrl = $this->buildJoinUrl($session, $record, $locale, $media);
            $this->prejoinService->completeJoin($record, $createTime);

            $isTeacher = in_array(
                $record->participant_role,
                CenterMeetingAccessConstants::MANAGER_ROLES,
                true
            );

            if ($isTeacher) {
                $this->onlineSessionRepository->markTeacherJoined((int)$session->id);
            }

            try {
                if (BbbConstants::PUBLIC_GUEST_ROLE !== $record->participant_role) {
                    $this->onlineAttendanceService->recordJoin($session, [
                        'participant_id' => $record->participant_id,
                        'email' => $record->participant_email,
                        'user_name' => $record->participant_name,
                        'role' => $record->participant_role,
                    ]);
                }
            } catch (Throwable $attendanceException) {
                Log::warning('BBB online attendance recording failed.', [
                    'session_id' => $session->id ?? null,
                    'participant_id' => $record->participant_id ?? null,
                    'role' => $record->participant_role ?? null,
                    'error' => $attendanceException->getMessage(),
                ]);
            }

            return $this->joinResponse($joinUrl);
        } catch (HttpException $exception) {
            if ($claimed && $record) {
                $this->prejoinService->releaseJoin($record);
            }

            return $this->joinError($exception->getMessage(), $exception->getStatusCode(), null, $locale);
        } catch (LockTimeoutException) {
            if ($claimed && $record) {
                $this->prejoinService->releaseJoin($record);
            }

            return $this->joinError('Yêu cầu vào lớp đang được xử lý. Vui lòng chờ trong giây lát.', HttpResponse::HTTP_CONFLICT, 'join_in_progress', $locale);
        } catch (Throwable $exception) {
            if ($claimed && $record) {
                $this->prejoinService->releaseJoin($record);
            }

            Log::error('BBB prejoin join failed.', [
                'session_id' => $record->session_id ?? null,
                'role' => $record->participant_role ?? null,
                'bbb_host' => parse_url((string)config('bbb.url', ''), PHP_URL_HOST),
                'error' => $exception->getMessage(),
            ]);

            return $this->joinError(
                'Không thể kết nối ' . MeetingPlatformConstants::LABEL_BBB . '. Vui lòng thử lại.',
                HttpResponse::HTTP_SERVICE_UNAVAILABLE,
                null,
                $locale
            );
        }
    }

    /**
     * Render a localized prejoin throttle response with retry headers.
     *
     * @param Request $request
     * @param array $headers
     *
     * @return Response|JsonResponse
     */
    public function rateLimited(Request $request, array $headers): Response|JsonResponse
    {
        $locale = $this->localeService->normalize($request->query('lang'));
        $message = $this->localeService->messages(BbbConstants::PREJOIN_DEFAULT_LOCALE)['rate_limit'];
        $response = $request->isMethod('POST') || $request->expectsJson()
            ? $this->joinError($message, HttpResponse::HTTP_TOO_MANY_REQUESTS, 'rate_limited', $locale)
            : $this->prejoinView(['error' => $this->localeService->translate($message, $locale)], HttpResponse::HTTP_TOO_MANY_REQUESTS, $locale);

        return $response->withHeaders($headers);
    }

    /**
     * Require an administrator for changing public entry points.
     *
     * @param Request $request
     *
     * @return void
     */
    private function authorizePublicManagement(Request $request): void
    {
        abort_unless(($request->session()->get('emailadmin') || CenterUserRoleConstants::ROLE_ADMIN === $request->session()->get('center_user_role'))
            && !$request->session()->get('is_trial_report_viewer'), HttpResponse::HTTP_FORBIDDEN);
    }

    /**
     * Validate a session's existence and BBB platform.
     *
     * @param object|null $session
     *
     * @return object
     */
    private function requireBbbSession(?object $session): object
    {
        abort_unless($session, HttpResponse::HTTP_NOT_FOUND, 'Buổi học không còn tồn tại hoặc đã bị đóng.');
        abort_unless(MeetingPlatformConstants::BBB === trim((string)($session->meeting_platform ?: $session->room_type)), HttpResponse::HTTP_BAD_REQUEST, 'Buổi học không sử dụng BigBlueButton.');

        $settings = $this->prejoinService->publicSettings($session);
        $session->bbb_public_enabled = $settings['enabled'];
        $session->bbb_guest_policy = $settings['guest_policy'];
        $session->bbb_guest_limit = $settings['guest_limit'];
        $session->bbb_public_token = $settings['enabled'] ? $this->prejoinService->publicToken($session) : null;

        return $session;
    }

    /**
     * Revalidate opt-in access and the student opening window on each request.
     *
     * @param int $sessionId
     * @param string $token
     *
     * @return object
     */
    private function resolvePublicSession(int $sessionId, string $token): object
    {
        $session = $this->requireBbbSession($this->liveSessionRepository->getBbbPrejoinSessionById($sessionId));
        abort_unless($session->bbb_public_enabled && hash_equals($session->bbb_public_token, $token), HttpResponse::HTTP_NOT_FOUND, 'Link khách đã bị tắt hoặc thay đổi.');
        abort_unless($this->meetingAccessService->isAccessible($session, CenterMeetingAccessConstants::ROLE_STUDENT), HttpResponse::HTTP_FORBIDDEN,
            $this->meetingAccessService->isClosed($session) ? 'Buổi học đã kết thúc hoặc đã đóng.' : 'Chưa đến thời gian vào lớp.');

        return $session;
    }

    /**
     * Return only the administrator-facing public settings.
     *
     * @param object $session
     *
     * @return JsonResponse
     */
    private function publicSettingsResponse(object $session): JsonResponse
    {
        $closed = $this->meetingAccessService->isClosed($session);

        return response()->json([
            'enabled' => (bool)$session->bbb_public_enabled,
            'guest_policy' => $session->bbb_guest_policy,
            'url' => !$closed && $session->bbb_public_token
                ? route('bbb.public.show', ['sessionId' => $session->id, 'token' => $session->bbb_public_token])
                : null,
            'closed' => $closed,
        ])->header('Cache-Control', 'no-store, private');
    }

    /**
     * Resolve the token, session, participant and access window.
     *
     * @param string $token
     *
     * @throws HttpException
     *
     * @return array
     */
    private function resolveAuthorizedContext(string $token): array
    {
        $record = $this->prejoinService->resolve($token);
        $session = $this->liveSessionRepository->getBbbPrejoinSessionById((int)$record->session_id);

        if (!$session || (int)$session->center_lhp_id !== (int)$record->class_id) {
            throw new HttpException(
                HttpResponse::HTTP_NOT_FOUND,
                'Buổi học không còn tồn tại hoặc đã bị đóng.'
            );
        }

        $session = $this->requireBbbSession($session);

        if (!$this->participantCanAccess($record, $session)) {
            throw new HttpException(
                HttpResponse::HTTP_FORBIDDEN,
                'Bạn không còn quyền tham gia buổi học này.'
            );
        }

        $hasAccess = $this->meetingAccessService->isAccessible($session, (string)$record->participant_role);

        if (!$hasAccess) {
            throw new HttpException(
                HttpResponse::HTTP_FORBIDDEN,
                $this->meetingAccessService->isClosed($session)
                    ? 'Buổi học đã kết thúc hoặc đã đóng.'
                    : 'Chưa đến thời gian vào lớp.'
            );
        }

        return [$record, $session];
    }

    /**
     * Check whether the token participant still belongs to the class.
     *
     * @param object $record
     * @param object $session
     *
     * @return bool
     */
    private function participantCanAccess(object $record, object $session): bool
    {
        if (BbbConstants::PUBLIC_GUEST_ROLE === $record->participant_role) {
            return $session->bbb_public_token
                && hash_equals(hash('sha256', $session->bbb_public_token), (string)$record->public_token_hash);
        }

        if (CenterMeetingAccessConstants::ROLE_ADMIN === $record->participant_role) {
            return '' !== trim((string)$record->participant_id);
        }

        if (CenterMeetingAccessConstants::ROLE_TEACHER === $record->participant_role) {
            return $this->liveSessionRepository->isTeacherAssignedToClass(
                (int)$record->class_id,
                (string)$record->participant_email
            );
        }

        if (CenterMeetingAccessConstants::ROLE_STUDENT === $record->participant_role) {
            return $this->liveSessionRepository->isStudentEnrolledInClass(
                (int)$record->class_id,
                (string)$record->participant_id
            );
        }

        return false;
    }

    /**
     * Create the BBB meeting only after an authorized join request.
     *
     * @param object $session
     * @param bool $isManager
     * @param object $record
     *
     * @return array
     */
    private function createMeeting(object $session, bool $isManager, object $record): array
    {
        return Cache::lock(BbbConstants::MEETING_LOCK_PREFIX . (int)$session->id, BbbConstants::MEETING_LOCK_SECONDS)
            ->block(BbbConstants::MEETING_LOCK_WAIT_SECONDS, function () use ($session, $isManager, $record): array {
                $session = $this->requireBbbSession($this->liveSessionRepository->getBbbPrejoinSessionById((int)$session->id));
                abort_unless($this->meetingAccessService->isAccessible($session, (string)$record->participant_role), HttpResponse::HTTP_FORBIDDEN, 'Buổi học đã kết thúc hoặc đã đóng.');

                if (BbbConstants::PUBLIC_GUEST_ROLE === $record->participant_role) {
                    abort_unless($session->bbb_public_enabled && $session->bbb_public_token
                        && hash_equals(hash('sha256', $session->bbb_public_token), (string)$record->public_token_hash),
                        HttpResponse::HTTP_FORBIDDEN, 'Link khách đã bị tắt hoặc thay đổi.');
                }

                $meetingId = BbbConstants::MEETING_ID_PREFIX . (int)$session->id;
                $meetingName = trim((string)$session->ten_lop);
                $meetingEndedCallbackUrl = $this->bbbService->buildMeetingEndedCallbackUrl((int)$session->id);

                // Restarting a public room would discard guests waiting for approval.
                if ($isManager && !$session->bbb_public_enabled && $this->bbbService->isMeetingEmpty($meetingId)) {
                    $this->bbbService->endMeeting($meetingId);
                }

                return $this->bbbService->createMeeting(
                    $meetingId,
                    '' !== $meetingName ? $meetingName : 'LMS session ' . (int)$session->id,
                    [
                        BbbConstants::PARAM_LOGOUT_URL => $this->bbbService->buildMeetingFinishedUrl(),
                        BbbConstants::PARAM_MEETING_ENDED_URL => $meetingEndedCallbackUrl,
                        BbbConstants::PARAM_META_END_CALLBACK_URL => $meetingEndedCallbackUrl,
                        BbbConstants::PARAM_GUEST_POLICY => $session->bbb_guest_policy ?? BbbConstants::GUEST_POLICY_ACCEPT,
                        BbbConstants::PARAM_ALLOW_PROMOTE_GUEST => BbbConstants::VALUE_FALSE,
                        BbbConstants::PARAM_RECORD => BbbConstants::VALUE_TRUE,
                        BbbConstants::PARAM_AUTO_START_RECORDING => BbbConstants::VALUE_TRUE,
                        BbbConstants::PARAM_ALLOW_START_STOP_RECORDING => $this->teacherCanStopRecording($session)
                            ? BbbConstants::VALUE_TRUE
                            : BbbConstants::VALUE_FALSE,
                    ],
                    $this->workspaceService->getBbbPresentationDocuments((int)$session->id)
                );
            });
    }

    /**
     * Check whether the class lets teachers pause or stop the BBB recording.
     *
     * @param object $session
     *
     * @return bool
     */
    private function teacherCanStopRecording(object $session): bool
    {
        $config = json_decode((string)($session->cau_hinh_truc_tuyen ?? ''), true);

        return is_array($config) && !empty($config[BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING]);
    }

    /**
     * Build a role-aware BBB join URL from a consumed token.
     *
     * @param object $session
     * @param object $record
     * @param string $locale
     * @param array $media
     *
     * @throws HttpException
     *
     * @return string
     */
    private function buildJoinUrl(object $session, object $record, string $locale, array $media): string
    {
        $bbbRole = in_array(
            $record->participant_role,
            CenterMeetingAccessConstants::MANAGER_ROLES,
            true
        ) ? BbbConstants::ROLE_MODERATOR : BbbConstants::ROLE_VIEWER;
        $returnUrl = trim((string)($record->return_url ?? ''));

        if ('' === $returnUrl) {
            $returnUrl = $this->prejoinService->buildReturnUrl((string)$record->participant_role);
        }

        $options = [
            BbbConstants::PARAM_CREATE_TIME => (string)$record->bbb_create_time,
            BbbConstants::PARAM_LOGOUT_URL => $this->localeService->withLocale($returnUrl, $locale),
            BbbConstants::PARAM_USER_LOCALE => $locale,
        ];

        if (BbbConstants::PUBLIC_GUEST_ROLE === $record->participant_role) {
            $options[BbbConstants::PARAM_GUEST] = BbbConstants::VALUE_TRUE;
        }

        if (array_key_exists('microphone_enabled', $media)) {
            $microphoneEnabled = (bool)$media['microphone_enabled'];
            $options[BbbConstants::PARAM_AUTO_JOIN_AUDIO] = $microphoneEnabled ? BbbConstants::VALUE_TRUE : BbbConstants::VALUE_FALSE;
            $options[BbbConstants::PARAM_SKIP_CHECK_AUDIO] = $microphoneEnabled ? BbbConstants::VALUE_TRUE : BbbConstants::VALUE_FALSE;

            if ($microphoneEnabled) {
                $options[BbbConstants::PARAM_LISTEN_ONLY_MODE] = BbbConstants::VALUE_FALSE;
            }
        }

        if (array_key_exists('camera_enabled', $media)) {
            $cameraEnabled = (bool)$media['camera_enabled'];
            $options[BbbConstants::PARAM_AUTO_SHARE_WEBCAM] = $cameraEnabled ? BbbConstants::VALUE_TRUE : BbbConstants::VALUE_FALSE;
            $options[BbbConstants::PARAM_SKIP_VIDEO_PREVIEW] = $cameraEnabled
                ? BbbConstants::VALUE_TRUE
                : BbbConstants::VALUE_FALSE;
            $options[BbbConstants::PARAM_SKIP_VIDEO_PREVIEW_IF_PREVIOUS_DEVICE] = $cameraEnabled
                ? BbbConstants::VALUE_TRUE
                : BbbConstants::VALUE_FALSE;
        }

        $joinUrl = $this->bbbService->getJoinUrl(
            BbbConstants::MEETING_ID_PREFIX . (int)$session->id,
            (string)$record->participant_name,
            $bbbRole,
            (string)$record->participant_id,
            $options
        );

        if (!$this->prejoinService->isAllowedJoinUrl($joinUrl)) {
            throw new HttpException(
                HttpResponse::HTTP_SERVICE_UNAVAILABLE,
                'BigBlueButton trả về đường dẫn vào lớp không hợp lệ.'
            );
        }

        if (BbbConstants::PUBLIC_GUEST_ROLE === $record->participant_role
            && !$this->liveSessionRepository->admitBbbGuest((int)$session->id, (string)$record->participant_id, $session->bbb_guest_limit)) {
            throw $this->guestLimitReached();
        }

        return $joinUrl;
    }

    /**
     * Describe a full guest quota using the prejoin message catalogue.
     *
     * @return HttpException
     */
    private function guestLimitReached(): HttpException
    {
        return new HttpException(
            HttpResponse::HTTP_CONFLICT,
            $this->localeService->messages(BbbConstants::PREJOIN_DEFAULT_LOCALE)['guest_limit_reached']
        );
    }

    /**
     * Format a session time for the prejoin page.
     *
     * @param object $session
     *
     * @return string
     */
    private function formatSessionTime(object $session): string
    {
        $date = Carbon::parse((string)$session->ngay_hoc)->format('d/m/Y');
        $start = '' !== trim((string)$session->gio_bat_dau)
            ? Carbon::parse((string)$session->gio_bat_dau)->format('H:i')
            : null;
        $end = '' !== trim((string)$session->gio_ket_thuc)
            ? Carbon::parse((string)$session->gio_ket_thuc)->format('H:i')
            : null;

        return $start && $end ? $date . ' · ' . $start . ' - ' . $end : $date;
    }

    /**
     * Prepare compact class context without calling the meeting server.
     *
     * @param object $session
     * @param string $locale
     *
     * @return array
     */
    private function sessionSummary(object $session, string $locale): array
    {
        $copy = $this->localeService->messages($locale);
        $host = strtolower((string)parse_url((string)($session->link_meeting ?? ''), PHP_URL_HOST));
        $serverLabels = ['online.kotora.edu.vn' => $copy['server_one'], 'online2.kotora.edu.vn' => $copy['server_two']];

        if ('' === $host) {
            $host = strtolower((string)parse_url((string)config('bbb.url'), PHP_URL_HOST));
        }

        $state = 'scheduled';

        if (!empty($session->actual_start_at)) {
            $state = 'started';
        } elseif (!empty($session->ngay_hoc) && !empty($session->gio_bat_dau)
            && now()->greaterThanOrEqualTo(Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau))) {
            $state = 'due';
        }

        return [
            'serverLabel' => $serverLabels[$host] ?? $copy['server_unknown'],
            'sessionStatus' => $copy['session_' . $state],
            'sessionStatusKind' => $state,
        ];
    }

    /**
     * Resolve a participant role label.
     *
     * @param string $role
     * @param string $locale
     *
     * @return string
     */
    private function roleLabel(string $role, string $locale): string
    {
        $copy = $this->localeService->messages($locale);

        return match ($role) {
            CenterMeetingAccessConstants::ROLE_ADMIN => $copy['admin'],
            CenterMeetingAccessConstants::ROLE_TEACHER => $copy['teacher'],
            BbbConstants::PUBLIC_GUEST_ROLE => $copy['guest'],
            default => $copy['student'],
        };
    }

    /**
     * Build a no-store prejoin page response.
     *
     * @param array $data
     * @param int $status
     * @param string $locale
     *
     * @return Response
     */
    private function prejoinView(array $data, int $status, string $locale): Response
    {
        return response()
            ->view('bbb.prejoin', array_merge([
                'publicGuest' => false,
                'guestApproval' => false,
                'guestNameMaxLength' => BbbConstants::PUBLIC_NAME_MAX_LENGTH,
                'locale' => $locale,
                'copy' => $this->localeService->messages($locale),
                'serverLabel' => $this->localeService->messages($locale)['server_unknown'],
                'sessionStatus' => null,
                'sessionStatusKind' => 'scheduled',
            ], $data), $status)
            ->header('Cache-Control', 'no-store, private')
            ->header('Content-Language', $locale)
            ->header('Pragma', 'no-cache')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('Permissions-Policy', 'camera=(self), microphone=(self)');
    }

    /**
     * Build a successful join response.
     *
     * @param string $joinUrl
     *
     * @return JsonResponse
     */
    private function joinResponse(string $joinUrl): JsonResponse
    {
        return response()->json(['join_url' => $joinUrl])
            ->header('Cache-Control', 'no-store, private');
    }

    /**
     * Build a safe join error response.
     *
     * @param string $message
     * @param int $status
     * @param string|null $code
     * @param string $locale
     *
     * @return JsonResponse
     */
    private function joinError(string $message, int $status, ?string $code, string $locale): JsonResponse
    {
        return response()->json([
            'message' => $this->localeService->translate($message, $locale),
            'code' => $code,
        ], $status)->header('Cache-Control', 'no-store, private')
            ->header('Content-Language', $locale);
    }

    /**
     * Limit distinct public guest identities admitted per IP for a session to prevent seat-exhaustion DoS.
     *
     * @param int $sessionId
     * @param string $guestId
     * @param string $ip
     *
     * @throws HttpException
     *
     * @return void
     */
    private function enforceGuestIpQuota(int $sessionId, string $guestId, string $ip): void
    {
        $normalizedIp = '' !== trim($ip) ? trim($ip) : 'unknown';
        $quotaKey = BbbConstants::PUBLIC_GUEST_IP_CACHE_PREFIX . $sessionId . ':' . hash('sha256', $normalizedIp);

        $admitted = Cache::lock($quotaKey . ':lock', 5)->block(3, function () use ($quotaKey, $guestId): bool {
            $guestIds = Cache::get($quotaKey, []);
            $guestIds = is_array($guestIds) ? array_values(array_unique(array_filter($guestIds, 'is_string'))) : [];

            if (in_array($guestId, $guestIds, true)) {
                return true;
            }

            if (count($guestIds) >= BbbConstants::PUBLIC_GUEST_MAX_PER_IP) {
                return false;
            }

            $guestIds[] = $guestId;
            Cache::put($quotaKey, $guestIds, now()->addMinutes(BbbConstants::PUBLIC_GUEST_IP_WINDOW_MINUTES));

            return true;
        });

        if (!$admitted) {
            throw new HttpException(
                HttpResponse::HTTP_TOO_MANY_REQUESTS,
                'Quá nhiều khách vào lớp từ cùng một địa chỉ mạng. Vui lòng thử lại sau.'
            );
        }
    }
}
