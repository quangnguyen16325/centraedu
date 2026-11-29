<?php

namespace App\Services;

use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\ZoomAccountTypeConstants;
use App\Constants\ZoomMeetingConstants;
use App\Constants\ZoomRecordingModeConstants;
use App\Jobs\PrepareZoomYouTubeLivestreamJob;
use App\Repository\Center\CenterZoomMeetingRepository;
use App\Repository\Center\ZoomAccountRepository;
use App\Repository\Center\ZoomWebhookRepository;
use App\Services\Center\ZoomMeetingConfigService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ZoomService
{
    public function __construct(
        private readonly CenterZoomMeetingRepository $meetingRepository,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly ZoomMeetingConfigService $zoomMeetingConfigService,
        private readonly ?ZoomWebhookRepository $zoomWebhookRepository = null
    ) {
    }

    /**
     * Get OAuth access token for a Zoom account.
     *
     * @param object $zoomAccount
     *
     * @return string|null
     */
    public function getAccessTokenForAccount(object $zoomAccount): ?string
    {
        $cacheKey = 'zoom_token_' . $zoomAccount->id;

        return Cache::remember($cacheKey, 3300, function () use ($zoomAccount) {
            return $this->fetchToken(
                $zoomAccount->client_id,
                $zoomAccount->client_secret,
                $zoomAccount->account_id
            );
        });
    }

    /**
     * Get OAuth access token using env credentials.
     *
     * @return string|null
     */
    public function getAccessToken(): ?string
    {
        $clientId = config('services.zoom.client_id');
        $clientSecret = config('services.zoom.client_secret');
        $accountId = config('services.zoom.account_id');

        if (!$clientId || !$clientSecret || !$accountId) {
            Log::error('Zoom: Missing env credentials', [
                'client_id' => $clientId ? 'SET' : 'MISSING',
                'client_secret' => $clientSecret ? 'SET' : 'MISSING',
                'account_id' => $accountId ? 'SET' : 'MISSING',
            ]);

            return null;
        }

        return Cache::remember('zoom_token_env', 3300, function () use ($clientId, $clientSecret, $accountId) {
            return $this->fetchToken($clientId, $clientSecret, $accountId);
        });
    }

    /**
     * Create a Zoom meeting using a DB account.
     *
     * @param object $zoomAccount
     * @param array $meetingData
     * @param bool $autoRecord
     *
     * @return array|null
     */
    public function createMeetingWithAccount(object $zoomAccount, array $meetingData, bool $autoRecord = false): ?array
    {
        $token = $this->getAccessTokenForAccount($zoomAccount);

        if (!$token) {
            return null;
        }

        if (empty($meetingData['meeting_invitees']) && !empty($meetingData['center_lhp_id'])) {
            $meetingData['meeting_invitees'] = $this->getClassMeetingInvitees((int)$meetingData['center_lhp_id']);
        }

        $meetingData['zoom_account'] = $zoomAccount;

        return $this->callCreateMeeting($token, $meetingData, $autoRecord);
    }

    /**
     * Create a Zoom meeting.
     *
     * @param string|object $topicOrAccount
     * @param string|array|null $startTimeOrData
     * @param int $duration
     * @param string $timezone
     * @param array $meetingInvitees
     * @param bool $autoRecord
     * @param bool $publicAccess
     *
     * @return array
     */
    public function createMeeting(
        $topicOrAccount = 'Lớp học trực tuyến',
        $startTimeOrData = null,
        int $duration = 60,
        string $timezone = ZoomMeetingConstants::DEFAULT_TIMEZONE,
        array $meetingInvitees = [],
        bool $autoRecord = false,
        bool $publicAccess = false
    ): array {
        if (is_object($topicOrAccount) && is_array($startTimeOrData)) {
            $result = $this->createMeetingWithAccount($topicOrAccount, $startTimeOrData, $autoRecord);

            if (!$result) {
                return ['join_url' => null, 'error' => 'Không thể tạo Zoom meeting (pool mode)'];
            }

            return array_merge($result, ['error' => null]);
        }

        $token = $this->getAccessToken();

        if (!$token) {
            $configCheck = 'account_id=' . (config('services.zoom.account_id') ? 'OK' : 'MISSING')
                . ', client_id=' . (config('services.zoom.client_id') ? 'OK' : 'MISSING')
                . ', client_secret=' . (config('services.zoom.client_secret') ? 'OK' : 'MISSING');

            return ['join_url' => null, 'error' => "Không lấy được Zoom access token. Config: [{$configCheck}]."];
        }

        $meetingData = [
            'topic' => $topicOrAccount,
            'start_time' => $startTimeOrData ?? now()->addMinutes(5)->toIso8601String(),
            'duration' => $duration,
            'timezone' => $timezone,
            'meeting_invitees' => $meetingInvitees,
            'public_access' => $publicAccess,
        ];

        $result = $this->callCreateMeeting($token, $meetingData, $autoRecord);

        if (!$result) {
            return ['join_url' => null, 'error' => 'Lỗi tạo Zoom meeting.'];
        }

        return array_merge($result, ['error' => null]);
    }

    /**
     * Delete a Zoom meeting using a DB account.
     *
     * @param object $zoomAccount
     * @param string $meetingId
     *
     * @return bool
     */
    public function deleteMeeting(object $zoomAccount, string $meetingId): bool
    {
        $token = $this->getAccessTokenForAccount($zoomAccount);

        if (!$token) {
            return false;
        }

        try {
            $response = Http::withoutVerifying()
                ->withToken($token)
                ->delete("https://api.zoom.us/v2/meetings/{$meetingId}");

            return 204 === $response->status();
        } catch (Throwable $e) {
            Log::error('Zoom: Delete meeting error', ['message' => $e->getMessage()]);

            return false;
        }
    }

    /**
     * End a Zoom meeting without deleting its recording history.
     *
     * @param object $zoomAccount
     * @param string $meetingId
     *
     * @return bool
     */
    public function endMeeting(object $zoomAccount, string $meetingId): bool
    {
        $token = $this->getAccessTokenForAccount($zoomAccount);

        if (!$token) {
            return false;
        }

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->put("https://api.zoom.us/v2/meetings/{$meetingId}/status", [
                    'action' => 'end',
                ]);

            return $response->successful();
        } catch (Throwable) {
            Log::error('Zoom: End meeting request failed.', ['meeting_id' => $meetingId]);

            return false;
        }
    }

    /**
     * Configure a custom livestream for a Zoom meeting.
     *
     * @param object $zoomAccount
     * @param string $meetingId
     * @param string $rtmpUrl
     * @param string $streamKey
     * @param string $pageUrl
     *
     * @return bool
     */
    public function configureLivestream(
        object $zoomAccount,
        string $meetingId,
        string $rtmpUrl,
        string $streamKey,
        string $pageUrl
    ): bool {
        $token = $this->getAccessTokenForAccount($zoomAccount);

        if (!$token) {
            return false;
        }

        try {
            return Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->patch("https://api.zoom.us/v2/meetings/{$meetingId}/livestream", [
                    'stream_url' => $rtmpUrl,
                    'stream_key' => $streamKey,
                    'page_url' => $pageUrl,
                    'resolution' => ZoomMeetingConstants::LIVESTREAM_RESOLUTION_720P,
                ])
                ->successful();
        } catch (Throwable) {
            Log::warning('Zoom livestream configuration request failed.', ['meeting_id' => $meetingId]);

            return false;
        }
    }

    /**
     * Change the custom livestream status for a Zoom meeting.
     *
     * @param object $zoomAccount
     * @param string $meetingId
     * @param string $action
     *
     * @return bool
     */
    public function updateLivestreamStatus(object $zoomAccount, string $meetingId, string $action): bool
    {
        $token = $this->getAccessTokenForAccount($zoomAccount);

        if (!$token) {
            return false;
        }

        try {
            return Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->patch("https://api.zoom.us/v2/meetings/{$meetingId}/livestream/status", [
                    'action' => $action,
                ])
                ->successful();
        } catch (Throwable) {
            Log::warning('Zoom livestream status request failed.', ['meeting_id' => $meetingId]);

            return false;
        }
    }

    /**
     * Verify a signed Zoom webhook request.
     *
     * @param string $timestamp
     * @param string $payload
     * @param string $signature
     *
     * @return string|null
     */
    public function verifyWebhookSignature(string $timestamp, string $payload, string $signature): ?string
    {
        if (!ctype_digit($timestamp)
            || abs(now()->timestamp - (int)$timestamp) > ZoomMeetingConstants::WEBHOOK_TIMESTAMP_TOLERANCE_SECONDS) {
            return null;
        }

        $secrets = array_filter(array_map(
            'trim',
            explode(',', (string)config('services.zoom.webhook_secret', ''))
        ));

        foreach ($secrets as $secret) {
            $message = ZoomMeetingConstants::WEBHOOK_SIGNATURE_PREFIX . ':' . $timestamp . ':' . $payload;
            $expected = ZoomMeetingConstants::WEBHOOK_SIGNATURE_PREFIX . '=' . hash_hmac(
                'sha256',
                $message,
                $secret
            );

            if (hash_equals($expected, $signature)) {
                return $secret;
            }
        }

        return null;
    }

    /**
     * Build the Zoom endpoint validation response.
     *
     * @param string $plainToken
     * @param string $secret
     *
     * @return array
     */
    public function buildWebhookValidationResponse(string $plainToken, string $secret): array
    {
        return [
            'plainToken' => $plainToken,
            'encryptedToken' => hash_hmac('sha256', $plainToken, $secret),
        ];
    }

    /**
     * Synchronize Zoom cloud recording files from a webhook payload.
     *
     * @param array $payload
     *
     * @return array
     */
    public function synchronizeCloudRecording(array $payload): array
    {
        if (!$this->zoomWebhookRepository) {
            throw new RuntimeException('Zoom webhook repository is unavailable.');
        }

        $object = $payload['payload']['object'];
        $meetingId = (string)$object['id'];
        $meetingUuid = !empty($object['uuid']) ? (string)$object['uuid'] : null;
        $accountId = !empty($payload['payload']['account_id'])
            ? (string)$payload['payload']['account_id']
            : null;
        $session = $this->zoomWebhookRepository->findRecordingSession(
            $meetingId,
            $meetingUuid,
            $accountId
        );

        if (!$session) {
            return ['ignored' => true, 'ids' => [], 'duplicate' => false];
        }

        if (!ZoomRecordingModeConstants::usesZoomCloud($session->recording_mode ?? null)) {
            return ['ignored' => true, 'ids' => [], 'duplicate' => false];
        }

        $recordings = [];

        foreach ($object['recording_files'] as $file) {
            $recording = $this->normalizeCloudRecording($file, $object, $session);

            if ($recording) {
                $recordings[] = $recording;
            }
        }

        if ([] === $recordings) {
            return ['ignored' => true, 'ids' => [], 'duplicate' => false];
        }

        return array_merge(
            ['ignored' => false],
            $this->zoomWebhookRepository->saveRecordings($session, $recordings)
        );
    }

    /**
     * Get a Zoom meeting from the owning account.
     *
     * @param string $meetingId
     * @param object|null $zoomAccount
     *
     * @return array|null
     */
    public function getMeeting(string $meetingId, ?object $zoomAccount = null): ?array
    {
        $token = $this->getTokenForMeetingAccount($zoomAccount);

        if (!$token) {
            return null;
        }

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->get("https://api.zoom.us/v2/meetings/{$meetingId}");

            if ($response->failed()) {
                Log::error('Zoom: Get meeting failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (Throwable $e) {
            Log::error('Zoom: Exception getting meeting', ['message' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Refresh and return the host start URL.
     *
     * @param string $meetingId
     * @param object|null $zoomAccount
     *
     * @return string|null
     */
    public function getStartUrl(string $meetingId, ?object $zoomAccount = null): ?string
    {
        if (!$this->ensureMeetingSecurity($meetingId, $zoomAccount)) {
            return null;
        }

        $meeting = $this->getMeeting($meetingId, $zoomAccount);

        return $meeting['start_url'] ?? null;
    }

    /**
     * Ensure an existing meeting has a passcode and no waiting room.
     *
     * @param string $meetingId
     * @param object|null $zoomAccount
     *
     * @return string|null
     */
    public function ensureMeetingSecurity(string $meetingId, ?object $zoomAccount = null): ?string
    {
        $cacheKey = ZoomMeetingConstants::SECURITY_CACHE_PREFIX
            . ($zoomAccount->id ?? 'env') . ':' . $meetingId;

        try {
            $joinUrl = Cache::get($cacheKey);

            if (is_string($joinUrl) && '' !== $joinUrl) {
                return $joinUrl;
            }

            return Cache::lock($cacheKey . ':lock', ZoomMeetingConstants::SECURITY_LOCK_SECONDS)
                ->block(ZoomMeetingConstants::SECURITY_LOCK_WAIT_SECONDS, function () use ($meetingId, $zoomAccount, $cacheKey): ?string {
                    $cachedUrl = Cache::get($cacheKey);

                    if (is_string($cachedUrl) && '' !== $cachedUrl) {
                        return $cachedUrl;
                    }

                    $meeting = $this->getMeeting($meetingId, $zoomAccount);

                    if (!$meeting) {
                        return null;
                    }

                    if (empty($meeting['password'])
                        || false !== ($meeting['settings']['waiting_room'] ?? null)
                        || false !== ($meeting['settings']['join_before_host'] ?? null)) {
                        $token = $this->getTokenForMeetingAccount($zoomAccount);

                        if (!$token) {
                            return null;
                        }

                        $response = Http::timeout(15)->connectTimeout(5)->withToken($token)
                            ->patch('https://api.zoom.us/v2/meetings/' . $meetingId, [
                                'password' => !empty($meeting['password'])
                                    ? (string)$meeting['password']
                                    : $this->generateMeetingPasscode(),
                                'settings' => [
                                    'waiting_room' => false,
                                    'join_before_host' => false,
                                ],
                            ]);

                        if (!$response->successful()) {
                            return null;
                        }

                        $meeting = $this->getMeeting($meetingId, $zoomAccount);
                    }

                    if (empty($meeting['password'])
                        || empty($meeting['join_url'])
                        || false !== ($meeting['settings']['waiting_room'] ?? null)
                        || false !== ($meeting['settings']['join_before_host'] ?? null)) {
                        return null;
                    }

                    parse_str((string)parse_url($meeting['join_url'], PHP_URL_QUERY), $query);

                    if (!is_string($query['pwd'] ?? null) || '' === $query['pwd']) {
                        return null;
                    }

                    Cache::put($cacheKey, $meeting['join_url'], ZoomMeetingConstants::SECURITY_CACHE_SECONDS);

                    return (string)$meeting['join_url'];
                });
        } catch (Throwable) {
            Log::warning('Zoom: Meeting security synchronization failed', ['meeting_id' => $meetingId]);

            return null;
        }
    }

    /**
     * Register one student to a Zoom meeting.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     * @param array $student
     *
     * @return array
     */
    public function registerMeetingRegistrant(?object $zoomAccount, string $meetingId, array $student): array
    {
        $token = $this->getTokenForMeetingAccount($zoomAccount);

        if (!$token) {
            return [
                'ok' => false,
                'duplicate' => false,
                'error' => 'Cannot get Zoom access token.',
            ];
        }

        try {
            $response = Http::withoutVerifying()
                ->withToken($token)
                ->post("https://api.zoom.us/v2/meetings/{$meetingId}/registrants", [
                    'email' => $student['email'] ?? '',
                    'first_name' => $student['first_name'] ?? ($student['full_name'] ?? ''),
                    'last_name' => $student['last_name'] ?? '',
                    'auto_approve' => true,
                ]);

            if ($response->failed()) {
                $body = $response->json();
                $body = is_array($body) ? $body : [];
                $message = (string)($body['message'] ?? $response->body());

                Log::warning('Zoom: Register meeting registrant failed', [
                    'meeting_id' => $meetingId,
                    'status' => $response->status(),
                    'code' => $body['code'] ?? null,
                    'message' => $message,
                ]);

                return [
                    'ok' => false,
                    'duplicate' => $this->isDuplicateRegistrantError($response->status(), $body, $message),
                    'status' => $response->status(),
                    'code' => $body['code'] ?? null,
                    'error' => $message,
                ];
            }

            $json = $response->json();
            $json = is_array($json) ? $json : [];

            return [
                'ok' => !empty($json['join_url']),
                'duplicate' => false,
                'registrant_id' => $json['registrant_id'] ?? null,
                'join_url' => $json['join_url'] ?? null,
                'error' => empty($json['join_url']) ? 'Zoom did not return registrant join_url.' : null,
            ];
        } catch (Throwable $e) {
            Log::error('Zoom: Exception registering meeting registrant', [
                'meeting_id' => $meetingId,
                'message' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'duplicate' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Replace invitees for all active Zoom meetings of a class.
     *
     * @param int $lhpId
     *
     * @return array
     */
    public function syncClassMeetingInvitees(int $lhpId): array
    {
        $sessions = $this->meetingRepository->getSyncableMeetings($lhpId);
        $invitees = $sessions->contains(
            fn (object $session): bool => !$this->isPublicAccessEnabled($session)
        )
            ? $this->getClassMeetingInvitees($lhpId)
            : [];
        $synced = 0;
        $failed = 0;

        foreach ($sessions as $session) {
            $account = null;
            $publicAccess = $this->isPublicAccessEnabled($session);

            if (!empty($session->zoom_account_id)) {
                $account = $this->zoomAccountRepository->findActive((int)$session->zoom_account_id);

                if (!$account) {
                    Log::warning('Zoom: Cannot sync invitees because the owning account is inactive', [
                        'meeting_id' => $session->zoom_meeting_id,
                        'zoom_account_id' => $session->zoom_account_id,
                    ]);
                    $failed++;

                    continue;
                }
            }

            if ($this->updateMeetingAccessSettings(
                $account,
                (string)$session->zoom_meeting_id,
                $publicAccess ? [] : $invitees,
                $publicAccess
            )) {
                $synced++;
            } else {
                $failed++;
            }
        }

        return compact('synced', 'failed');
    }

    /**
     * Replace the complete invitee list of one Zoom meeting.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     * @param array $invitees
     *
     * @return bool
     */
    public function updateMeetingInvitees(?object $zoomAccount, string $meetingId, array $invitees): bool
    {
        return $this->updateMeetingAccessSettings($zoomAccount, $meetingId, $invitees, false);
    }

    /**
     * Update registration and invitee settings for one Zoom meeting.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     * @param array $invitees
     * @param bool $publicAccess
     *
     * @return bool
     */
    public function updateMeetingAccessSettings(
        ?object $zoomAccount,
        string $meetingId,
        array $invitees,
        bool $publicAccess
    ): bool {
        return $this->updateMeetingAccessSettingsWithResult(
            $zoomAccount,
            $meetingId,
            $invitees,
            $publicAccess
        )['success'];
    }

    /**
     * List Zoom meeting registrants.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     *
     * @return array
     */
    public function listMeetingRegistrants(?object $zoomAccount, string $meetingId): array
    {
        $token = $this->getTokenForMeetingAccount($zoomAccount);

        if (!$token) {
            return [];
        }

        try {
            $registrants = [];
            $nextPageToken = null;

            do {
                $query = [
                    'page_size' => 300,
                    'status' => 'approved',
                ];

                if ($nextPageToken) {
                    $query['next_page_token'] = $nextPageToken;
                }

                $response = Http::withoutVerifying()
                    ->withToken($token)
                    ->get("https://api.zoom.us/v2/meetings/{$meetingId}/registrants", $query);

                if ($response->failed()) {
                    Log::warning('Zoom: List meeting registrants failed', [
                        'meeting_id' => $meetingId,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    return $registrants;
                }

                $json = $response->json();
                $json = is_array($json) ? $json : [];
                $registrants = array_merge($registrants, $json['registrants'] ?? []);
                $nextPageToken = $json['next_page_token'] ?? null;
            } while ($nextPageToken);

            return $registrants;
        } catch (Throwable $e) {
            Log::error('Zoom: Exception listing meeting registrants', [
                'meeting_id' => $meetingId,
                'message' => $e->getMessage(),
            ]);

            return [];
        }
    }

    /**
     * Find one Zoom meeting registrant by email.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     * @param string $email
     *
     * @return array|null
     */
    public function findMeetingRegistrantByEmail(?object $zoomAccount, string $meetingId, string $email): ?array
    {
        foreach ($this->listMeetingRegistrants($zoomAccount, $meetingId) as $registrant) {
            if (0 === strcasecmp((string)($registrant['email'] ?? ''), $email)) {
                return $registrant;
            }
        }

        return null;
    }

    /**
     * Cancel one Zoom meeting registrant.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     * @param string $registrantId
     * @param string $email
     *
     * @return bool
     */
    public function cancelMeetingRegistrant(?object $zoomAccount, string $meetingId, string $registrantId, string $email): bool
    {
        $token = $this->getTokenForMeetingAccount($zoomAccount);

        if (!$token) {
            return false;
        }

        try {
            $response = Http::withoutVerifying()
                ->withToken($token)
                ->put("https://api.zoom.us/v2/meetings/{$meetingId}/registrants/status", [
                    'action' => 'cancel',
                    'registrants' => [
                        [
                            'id' => $registrantId,
                            'email' => $email,
                        ],
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('Zoom: Cancel meeting registrant failed', [
                    'meeting_id' => $meetingId,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::error('Zoom: Exception cancelling meeting registrant', [
                'meeting_id' => $meetingId,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Find an available Zoom account for a given time slot.
     *
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeSessionId
     *
     * @return object|null
     */
    public function findAvailableAccount(string $date, string $startTime, string $endTime, ?int $excludeSessionId = null): ?object
    {
        return $this->getAvailableAccounts($date, $startTime, $endTime, $excludeSessionId)->first();
    }

    /**
     * Find available Zoom accounts for a given time slot.
     *
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeSessionId
     *
     * @return Collection
     */
    public function getAvailableAccounts(string $date, string $startTime, string $endTime, ?int $excludeSessionId = null): Collection
    {
        $accounts = $this->zoomAccountRepository->getActive();

        return $accounts->filter(function ($account) use ($date, $startTime, $endTime, $excludeSessionId) {
            return !$this->meetingRepository->accountHasConflict(
                (int)$account->id,
                $date,
                $startTime,
                $endTime,
                $excludeSessionId
            );
        })->values();
    }

    /**
     * Generate Zoom link for one online session.
     *
     * @param object $session
     *
     * @return bool
     */
    public function generateLinkForSession(object $session): bool
    {
        return $this->generateLinkForSessionWithResult($session)['success'];
    }

    /**
     * Generate a session link and return its user-facing result.
     *
     * @param object $session
     *
     * @return array
     */
    public function generateLinkForSessionWithResult(object $session): array
    {
        $lock = Cache::lock(
            ZoomMeetingConstants::LINK_GENERATION_LOCK_PREFIX . (int)$session->id,
            ZoomMeetingConstants::LINK_GENERATION_LOCK_SECONDS
        );

        if (!$lock->get()) {
            return ['success' => false, 'message' => 'Link Zoom đang được tạo. Vui lòng đợi một lát rồi thử lại.'];
        }

        try {
            $latestSession = $this->meetingRepository->findSessionWithClass((int)$session->id) ?? $session;

            return $this->createLinkForSession($latestSession);
        } finally {
            $lock->release();
        }
    }

    /**
     * Generate missing Zoom links for a class.
     *
     * @param int $lhpId
     *
     * @return int
     */
    public function generateLinksForClass(int $lhpId): int
    {
        $sessions = $this->meetingRepository->getSessionsMissingMeeting($lhpId);

        $created = 0;

        foreach ($sessions as $session) {
            if ($this->generateLinkForSession($session)) {
                $created++;
            }
        }

        return $created;
    }

    /**
     * Create or refresh a registration-free link for one public Zoom session.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function ensurePublicAccessForSession(int $sessionId): array
    {
        $session = $this->meetingRepository->findSessionWithClass($sessionId);

        if (!$session
            || !empty($session->class_deleted_at)
            || MeetingPlatformConstants::ZOOM !== (($session->meeting_platform ?? null) ?: ($session->room_type ?? null))
            || in_array($session->trang_thai, ZoomMeetingConstants::INACTIVE_SESSION_STATUSES, true)
            || !$this->isPublicAccessEnabled($session)) {
            return ['success' => false, 'url' => null, 'message' => 'Lớp chưa bật quyền chia sẻ Zoom cho khách.'];
        }

        if (empty($session->meeting_url) || empty($session->zoom_meeting_id)) {
            $result = $this->generateLinkForSessionWithResult($session);

            if (!$result['success']) {
                return ['success' => false, 'url' => null, 'message' => $result['message']];
            }

            $session = $this->meetingRepository->findSessionWithClass($sessionId);
        }

        if (!$session || empty($session->zoom_meeting_id)) {
            return ['success' => false, 'url' => null, 'message' => 'Chưa tạo được phòng Zoom cho buổi học.'];
        }

        $account = empty($session->zoom_account_id)
            ? null
            : $this->zoomAccountRepository->findActive((int)$session->zoom_account_id);

        if (!empty($session->zoom_account_id) && !$account) {
            return ['success' => false, 'url' => null, 'message' => 'Tài khoản Zoom của buổi học không còn hoạt động.'];
        }

        if ($this->supportsMeetingRegistration($account)) {
            $meeting = $this->getMeeting((string)$session->zoom_meeting_id, $account);

            if (!$meeting) {
                return ['success' => false, 'url' => null, 'message' => 'Không đọc được cấu hình phòng Zoom. Vui lòng thử lại.'];
            }

            if ((string)ZoomMeetingConstants::APPROVAL_TYPE_NO_REGISTRATION
                !== (string)($meeting['settings']['approval_type'] ?? '')) {
                $accessResult = $this->updateMeetingAccessSettingsWithResult(
                    $account,
                    (string)$session->zoom_meeting_id,
                    [],
                    true
                );

                if (!$accessResult['success'] && $this->isRegistrationSettingFailure($accessResult)) {
                    return $this->replacePublicMeeting($session, $account);
                }

                if (!$accessResult['success']) {
                    return ['success' => false, 'url' => null, 'message' => 'Không thể tắt biểu mẫu đăng ký Zoom lúc này.'];
                }
            }
        }

        $url = $this->ensureMeetingSecurity((string)$session->zoom_meeting_id, $account);

        return $url
            ? ['success' => true, 'url' => $url, 'message' => 'Đã sẵn sàng link Zoom cho khách.']
            : ['success' => false, 'url' => null, 'message' => 'Không lấy được link Zoom an toàn.'];
    }

    /**
     * Test connection for a Zoom account.
     *
     * @param object $zoomAccount
     *
     * @return array
     */
    public function testConnection(object $zoomAccount): array
    {
        $token = $this->getAccessTokenForAccount($zoomAccount);

        if (!$token) {
            return [
                'success' => false,
                'error' => 'Không thể lấy mã truy cập từ Zoom. Vui lòng kiểm tra Account ID, Client ID và Client Secret.',
            ];
        }

        $email = trim((string)($zoomAccount->email ?? ''));

        if ('' === $email) {
            return [
                'success' => false,
                'error' => 'Kết nối OAuth thành công nhưng chưa có email Zoom để kiểm tra loại giấy phép.',
            ];
        }

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->get('https://api.zoom.us/v2/users/' . rawurlencode($email));

            if ($response->failed()) {
                Log::warning('Zoom: User license lookup failed', [
                    'account_id' => $zoomAccount->id,
                    'status' => $response->status(),
                    'zoom_code' => $response->json('code'),
                ]);

                return [
                    'success' => false,
                    'error' => match ($response->status()) {
                        403 => 'OAuth app thiếu quyền đọc tài khoản Zoom. Hãy thêm scope user:read:admin rồi kích hoạt lại app.',
                        404 => 'Email Zoom không thuộc account của OAuth app này.',
                        default => 'Đã kết nối OAuth nhưng không đọc được loại giấy phép Zoom.',
                    },
                ];
            }

            $userType = (int)$response->json('type');

            if (!isset(ZoomAccountTypeConstants::LABELS[$userType])) {
                return [
                    'success' => false,
                    'error' => 'Zoom trả về loại tài khoản chưa được hệ thống hỗ trợ.',
                ];
            }

            return [
                'success' => true,
                'zoom_user_id' => (string)$response->json('id'),
                'user_type' => $userType,
                'license_label' => ZoomAccountTypeConstants::LABELS[$userType],
            ];
        } catch (Throwable $exception) {
            Log::warning('Zoom: User license lookup request failed', [
                'account_id' => $zoomAccount->id,
                'message' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Không thể kết nối Zoom để kiểm tra loại giấy phép lúc này.',
            ];
        }
    }

    /**
     * Fetch cloud recordings for a specific meeting.
     *
     * @param string $meetingId
     * @param object|null $zoomAccount
     *
     * @return array
     */
    public function getRecordings(string $meetingId, ?object $zoomAccount = null): array
    {
        $token = $zoomAccount
            ? $this->getAccessTokenForAccount($zoomAccount)
            : $this->getAccessToken();

        if (!$token) {
            return ['recordings' => [], 'error' => 'Cannot get token'];
        }

        try {
            $response = Http::withoutVerifying()
                ->withToken($token)
                ->get("https://api.zoom.us/v2/meetings/{$meetingId}/recordings");

            if ($response->failed()) {
                return ['recordings' => [], 'error' => 'API error: ' . $response->status()];
            }

            $files = $response->json('recording_files', []);

            return ['recordings' => $files, 'error' => null];
        } catch (Throwable $e) {
            return ['recordings' => [], 'error' => $e->getMessage()];
        }
    }

    /**
     * Create and persist a Zoom link for one online session.
     *
     * @param object $session
     *
     * @return array
     */
    private function createLinkForSession(object $session): array
    {
        if (in_array($session->trang_thai ?? null, CenterClassSessionConstants::CLOSED_SESSION_STATUSES, true)) {
            return ['success' => false, 'message' => 'Buổi học đã kết thúc hoặc bị hủy, không thể tạo phòng Zoom.'];
        }

        $platform = trim((string)($session->meeting_platform ?? ''));

        if ('' === $platform) {
            $platform = trim((string)($session->room_type ?? ''));
        }

        if (MeetingPlatformConstants::ZOOM !== $platform) {
            return ['success' => false, 'message' => 'Buổi học không sử dụng Zoom. Vui lòng kiểm tra nền tảng đã chọn.'];
        }

        if (!empty($session->meeting_url) && !empty($session->zoom_meeting_id)) {
            return ['success' => true, 'message' => 'Buổi học đã có link Zoom.'];
        }

        $legacyAutoRecord = $this->shouldAutoRecord($session);
        $publicAccess = $this->isPublicAccessEnabled($session);

        $accounts = $this->getAvailableAccounts(
            $session->ngay_hoc,
            $session->gio_bat_dau,
            $session->gio_ket_thuc,
            (int)$session->id
        );

        if ($accounts->isEmpty()) {
            if (!$this->zoomAccountRepository->hasActive()) {
                $created = $this->generateLinkForSessionUsingEnv($session, $legacyAutoRecord);

                return [
                    'success' => $created,
                    'message' => $created
                        ? 'Đã tạo link Zoom cho buổi học.'
                        : 'Không tạo được link Zoom. Vui lòng kiểm tra kết nối và cấu hình tài khoản Zoom.',
                ];
            }

            Log::warning('Zoom: No available account for session', ['session_id' => $session->id]);

            return [
                'success' => false,
                'message' => 'Các tài khoản Zoom đều đã có lịch trong khung giờ này. Mỗi tài khoản chỉ được xếp một lớp cùng lúc; vui lòng thêm tài khoản hoặc đổi giờ học.',
            ];
        }

        $startCarbon = Carbon::parse($session->ngay_hoc . 'T' . $session->gio_bat_dau);
        $endCarbon = Carbon::parse($session->ngay_hoc . 'T' . $session->gio_ket_thuc);
        $duration = $startCarbon->diffInMinutes($endCarbon);
        $classCode = $session->ma_lop ?? '';
        $className = $session->ten_lop ?? 'Lớp học trực tuyến';

        foreach ($accounts as $account) {
            $recordingMode = $this->resolveAccountRecordingMode($account, $legacyAutoRecord);
            $invitees = $publicAccess
                ? []
                : $this->getClassMeetingInvitees((int)$session->center_lhp_id);
            $meeting = $this->createMeeting($account, [
                'topic' => trim("[{$classCode}] {$className} - {$session->ngay_hoc}"),
                'start_time' => $startCarbon->toIso8601String(),
                'duration' => $duration,
                'meeting_invitees' => $invitees,
                'public_access' => $publicAccess,
            ], autoRecord: ZoomRecordingModeConstants::usesZoomCloud($recordingMode));

            if (empty($meeting['join_url'])) {
                Log::error('Zoom: Failed to generate session link', [
                    'session_id' => $session->id,
                    'account_id' => $account->id,
                    'error' => $meeting['error'] ?? null,
                ]);

                continue;
            }

            $updated = $this->meetingRepository->updateSessionMeeting(
                (int)$session->id,
                (string)$meeting['join_url'],
                (string)$meeting['meeting_id'],
                $meeting['meeting_uuid'] ?? null,
                $recordingMode,
                (int)$account->id
            );

            if (!$updated) {
                return ['success' => false, 'message' => 'Không lưu được link Zoom. Vui lòng tải lại trang và thử lại.'];
            }

            $this->dispatchAutomaticYouTubePreparation((int)$session->id, $recordingMode);

            return ['success' => true, 'message' => 'Đã tạo link Zoom cho buổi học.'];
        }

        Log::error('Zoom: Failed to generate session link with all available accounts', [
            'session_id' => $session->id,
        ]);

        return ['success' => false, 'message' => 'Không tạo được link Zoom. Vui lòng kiểm tra kết nối và cấu hình tài khoản Zoom.'];
    }

    /**
     * Fetch token via Server-to-Server OAuth.
     *
     * @param string $clientId
     * @param string $clientSecret
     * @param string $accountId
     *
     * @return string|null
     */
    private function fetchToken(string $clientId, string $clientSecret, string $accountId): ?string
    {
        try {
            $response = Http::withoutVerifying()
                ->asForm()
                ->withHeaders([
                    'Authorization' => 'Basic ' . base64_encode("{$clientId}:{$clientSecret}"),
                ])
                ->post('https://zoom.us/oauth/token', [
                    'grant_type' => 'account_credentials',
                    'account_id' => $accountId,
                ]);

            if ($response->failed()) {
                Log::error('Zoom: Token request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json('access_token');
        } catch (Throwable $e) {
            Log::error('Zoom: Exception getting token', ['message' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Call Zoom API to create one meeting.
     *
     * @param string $token
     * @param array $data
     * @param bool $autoRecord
     *
     * @return array|null
     */
    private function callCreateMeeting(string $token, array $data, bool $autoRecord = false): ?array
    {
        $topic = $data['topic'] ?? 'Buổi học trực tuyến';
        $startTime = $data['start_time'] ?? null;
        $duration = $data['duration'] ?? 60;
        $timezone = $data['timezone'] ?? ZoomMeetingConstants::DEFAULT_TIMEZONE;
        $recordingSetting = $autoRecord
            ? ZoomMeetingConstants::AUTO_RECORDING_CLOUD
            : ZoomMeetingConstants::AUTO_RECORDING_NONE;
        $publicAccess = !empty($data['public_access']);
        $registrationEnabled = !$publicAccess
            && $this->supportsMeetingRegistration($data['zoom_account'] ?? null);
        $settings = [
            'join_before_host' => false,
            'waiting_room' => false,
            'mute_upon_entry' => true,
            'auto_recording' => $recordingSetting,
            'meeting_authentication' => false,
            'authentication_domains' => '',
            'approval_type' => $registrationEnabled
                ? ZoomMeetingConstants::APPROVAL_TYPE_AUTOMATIC
                : ZoomMeetingConstants::APPROVAL_TYPE_NO_REGISTRATION,
            'allow_multiple_devices' => false,
            'show_join_info' => false,
        ];

        if ($registrationEnabled) {
            $settings['registration_type'] = 1;
            $settings['registrants_confirmation_email'] = false;
            $settings['registrants_email_notification'] = false;
            $settings['meeting_invitees'] = $this->normalizeMeetingInvitees($data['meeting_invitees'] ?? []);
        }

        $zoomAccount = $data['zoom_account'] ?? null;
        $meetingOwner = $zoomAccount->zoom_user_id ?? null;
        $meetingOwner = $meetingOwner ? rawurlencode((string)$meetingOwner) : 'me';

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->post("https://api.zoom.us/v2/users/{$meetingOwner}/meetings", [
                    'topic' => $topic,
                    'password' => $this->generateMeetingPasscode(),
                    'type' => $startTime ? 2 : 1,
                    'start_time' => $startTime,
                    'duration' => $duration,
                    'timezone' => $timezone,
                    'settings' => $settings,
                ]);

            if ($response->failed()) {
                Log::error('Zoom: Create meeting failed', [
                    'status' => $response->status(),
                ]);

                return null;
            }

            $json = $response->json();

            return [
                'meeting_id' => (string)($json['id'] ?? ''),
                'meeting_uuid' => $json['uuid'] ?? null,
                'join_url' => $json['join_url'] ?? null,
                'start_url' => $json['start_url'] ?? null,
                'password' => $json['password'] ?? null,
            ];
        } catch (Throwable) {
            Log::error('Zoom: Create meeting request failed.');

            return null;
        }
    }

    /**
     * Update meeting access settings and return the Zoom failure details.
     *
     * @param object|null $zoomAccount
     * @param string $meetingId
     * @param array $invitees
     * @param bool $publicAccess
     *
     * @return array
     */
    private function updateMeetingAccessSettingsWithResult(
        ?object $zoomAccount,
        string $meetingId,
        array $invitees,
        bool $publicAccess
    ): array {
        $token = $this->getTokenForMeetingAccount($zoomAccount);

        if (!$token) {
            return [
                'success' => false,
                'status' => null,
                'code' => null,
                'message' => 'Zoom access token is unavailable.',
            ];
        }

        $registrationEnabled = !$publicAccess && $this->supportsMeetingRegistration($zoomAccount);
        $settings = [
            'approval_type' => $registrationEnabled
                ? ZoomMeetingConstants::APPROVAL_TYPE_AUTOMATIC
                : ZoomMeetingConstants::APPROVAL_TYPE_NO_REGISTRATION,
        ];

        if ($registrationEnabled) {
            $settings['meeting_invitees'] = $this->normalizeMeetingInvitees($invitees);
        }

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->withToken($token)
                ->patch("https://api.zoom.us/v2/meetings/{$meetingId}", [
                    'settings' => $settings,
                ]);

            if ($response->failed()) {
                $body = $response->json();
                $body = is_array($body) ? $body : [];
                $message = (string)($body['message'] ?? $response->body());

                Log::warning('Zoom: Sync meeting access settings failed', [
                    'meeting_id' => $meetingId,
                    'status' => $response->status(),
                    'code' => $body['code'] ?? null,
                    'message' => $message,
                ]);

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'code' => $body['code'] ?? null,
                    'message' => $message,
                ];
            }

            return [
                'success' => true,
                'status' => $response->status(),
                'code' => null,
                'message' => null,
            ];
        } catch (Throwable $e) {
            Log::error('Zoom: Exception syncing meeting access settings', [
                'meeting_id' => $meetingId,
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => null,
                'code' => null,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Replace a future meeting that Zoom refuses to make registration-free.
     *
     * @param object $session
     * @param object|null $zoomAccount
     *
     * @return array
     */
    private function replacePublicMeeting(object $session, ?object $zoomAccount): array
    {
        if (!$zoomAccount) {
            return [
                'success' => false,
                'url' => null,
                'message' => 'Không thể tạo lại phòng Zoom dùng chung vì chưa xác định tài khoản sở hữu.',
            ];
        }

        $lock = Cache::lock(
            ZoomMeetingConstants::LINK_GENERATION_LOCK_PREFIX . (int)$session->id,
            ZoomMeetingConstants::LINK_GENERATION_LOCK_SECONDS
        );

        if (!$lock->get()) {
            return [
                'success' => false,
                'url' => null,
                'message' => 'Link Zoom đang được cập nhật. Vui lòng đợi một lát rồi thử lại.',
            ];
        }

        try {
            return $this->replacePublicMeetingWithinLock($session, $zoomAccount);
        } finally {
            $lock->release();
        }
    }

    /**
     * Replace a public meeting while holding its generation lock.
     *
     * @param object $session
     * @param object $zoomAccount
     *
     * @return array
     */
    private function replacePublicMeetingWithinLock(object $session, object $zoomAccount): array
    {
        $latestSession = $this->meetingRepository->findSessionWithClass((int)$session->id);

        if (!$latestSession
            || !$this->isPublicAccessEnabled($latestSession)
            || in_array($latestSession->trang_thai, ZoomMeetingConstants::INACTIVE_SESSION_STATUSES, true)) {
            return ['success' => false, 'url' => null, 'message' => 'Buổi học không còn đủ điều kiện chia sẻ link Zoom.'];
        }

        if ((string)$latestSession->zoom_meeting_id !== (string)$session->zoom_meeting_id
            || (int)$latestSession->zoom_account_id !== (int)$zoomAccount->id) {
            return ['success' => false, 'url' => null, 'message' => 'Buổi học vừa được cập nhật ở nơi khác. Vui lòng tải lại trang.'];
        }

        $startTime = Carbon::parse($latestSession->ngay_hoc . 'T' . $latestSession->gio_bat_dau);

        if ($startTime->isPast()) {
            return ['success' => false, 'url' => null, 'message' => 'Buổi học đã bắt đầu, không thể tự động tạo lại phòng Zoom.'];
        }

        $endTime = Carbon::parse($latestSession->ngay_hoc . 'T' . $latestSession->gio_ket_thuc);
        $recordingMode = $latestSession->recording_mode
            ?: $this->resolveAccountRecordingMode($zoomAccount, $this->shouldAutoRecord($latestSession));
        $meeting = $this->createMeeting($zoomAccount, [
            'topic' => trim("[{$latestSession->ma_lop}] {$latestSession->ten_lop} - {$latestSession->ngay_hoc}"),
            'start_time' => $startTime->toIso8601String(),
            'duration' => $startTime->diffInMinutes($endTime),
            'meeting_invitees' => [],
            'public_access' => true,
        ], autoRecord: ZoomRecordingModeConstants::usesZoomCloud($recordingMode));

        if (empty($meeting['join_url']) || empty($meeting['meeting_id'])) {
            return ['success' => false, 'url' => null, 'message' => 'Không tạo lại được phòng Zoom dùng chung.'];
        }

        $updated = $this->meetingRepository->replaceSessionMeetingIfCurrent(
            (int)$latestSession->id,
            (string)$latestSession->zoom_meeting_id,
            (int)$zoomAccount->id,
            (string)$meeting['join_url'],
            (string)$meeting['meeting_id'],
            $meeting['meeting_uuid'] ?? null,
            $recordingMode,
            (int)$zoomAccount->id
        );

        if (!$updated) {
            $this->deleteMeeting($zoomAccount, (string)$meeting['meeting_id']);

            return ['success' => false, 'url' => null, 'message' => 'Buổi học vừa được cập nhật ở nơi khác. Vui lòng tải lại trang.'];
        }

        Cache::forget(
            ZoomMeetingConstants::SECURITY_CACHE_PREFIX . $zoomAccount->id . ':' . $latestSession->zoom_meeting_id
        );

        if (!$this->deleteMeeting($zoomAccount, (string)$latestSession->zoom_meeting_id)) {
            Log::warning('Zoom: Replaced public meeting but could not delete the previous meeting', [
                'session_id' => $latestSession->id,
                'meeting_id' => $latestSession->zoom_meeting_id,
            ]);
        }

        $this->dispatchAutomaticYouTubePreparation((int)$latestSession->id, $recordingMode);

        return [
            'success' => true,
            'url' => (string)$meeting['join_url'],
            'message' => 'Đã tạo lại phòng Zoom và sẵn sàng link cho khách.',
        ];
    }

    /**
     * Determine whether Zoom rejected the registration setting itself.
     *
     * @param array $result
     *
     * @return bool
     */
    private function isRegistrationSettingFailure(array $result): bool
    {
        if (400 !== ($result['status'] ?? null)) {
            return false;
        }

        $message = strtolower((string)($result['message'] ?? ''));

        return str_contains($message, 'registr')
            || str_contains($message, 'approval_type')
            || str_contains($message, 'approval type');
    }

    /**
     * Get token for a DB Zoom account or the env fallback account.
     *
     * @param object|null $zoomAccount
     *
     * @return string|null
     */
    private function getTokenForMeetingAccount(?object $zoomAccount): ?string
    {
        return $zoomAccount
            ? $this->getAccessTokenForAccount($zoomAccount)
            : $this->getAccessToken();
    }

    /**
     * Determine whether a pooled Zoom account supports meeting registration.
     *
     * @param object|null $zoomAccount
     *
     * @return bool
     */
    private function supportsMeetingRegistration(?object $zoomAccount): bool
    {
        if (!$zoomAccount
            || !property_exists($zoomAccount, 'user_type')
            || null === $zoomAccount->user_type) {
            return true;
        }

        return ZoomAccountTypeConstants::LICENSED === (int)$zoomAccount->user_type;
    }

    /**
     * Generate a passcode satisfying standard Zoom complexity requirements.
     *
     * @return string
     */
    private function generateMeetingPasscode(): string
    {
        return 'aA1@' . Str::random(6);
    }

    /**
     * Get a Zoom meeting using an existing access token.
     *
     * @param string $meetingId
     * @param string $token
     *
     * @return array|null
     */
    private function getMeetingUsingToken(string $meetingId, string $token): ?array
    {
        try {
            $response = Http::withoutVerifying()
                ->withToken($token)
                ->get("https://api.zoom.us/v2/meetings/{$meetingId}");

            if ($response->failed()) {
                Log::error('Zoom: Get meeting failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (Throwable $e) {
            Log::error('Zoom: Exception getting meeting', ['message' => $e->getMessage()]);

            return null;
        }
    }

    /**
     * Check whether Zoom rejected a duplicate registrant email.
     *
     * @param int $status
     * @param array|null $body
     * @param string $message
     *
     * @return bool
     */
    private function isDuplicateRegistrantError(int $status, ?array $body, string $message): bool
    {
        $code = (string)($body['code'] ?? '');
        $normalizedMessage = strtolower($message);

        return 400 === $status
            && (
                '300' === $code
                || str_contains($normalizedMessage, 'already')
                || str_contains($normalizedMessage, 'exist')
                || str_contains($normalizedMessage, 'duplicate')
            );
    }

    /**
     * Get teacher and active student emails for a class.
     *
     * @param int $lhpId
     *
     * @return array
     */
    private function getClassMeetingInvitees(int $lhpId): array
    {
        $class = $this->meetingRepository->getClassTeachers($lhpId);

        if (!$class) {
            return [];
        }

        $teacherIds = array_filter(array_merge(
            [$class->id_gv, $class->id_gv2],
            json_decode($class->gv_chinh_json ?? '[]', true) ?: [],
            json_decode($class->gv_phu_json ?? '[]', true) ?: []
        ));
        $teacherEmails = $this->meetingRepository->getTeacherEmails(array_unique($teacherIds));
        $studentEmails = $this->meetingRepository->getStudentEmails($lhpId);

        return $this->normalizeMeetingInvitees(array_merge($teacherEmails, $studentEmails));
    }

    /**
     * Normalize Zoom meeting invitees and remove duplicate emails.
     *
     * @param array $invitees
     *
     * @return array
     */
    private function normalizeMeetingInvitees(array $invitees): array
    {
        $normalized = [];

        foreach ($invitees as $invitee) {
            $email = is_array($invitee) ? ($invitee['email'] ?? '') : $invitee;
            $email = strtolower(trim((string)$email));

            if ('' !== $email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $normalized[$email] = ['email' => $email];
            }
        }

        return array_values($normalized);
    }

    /**
     * Normalize a playable Zoom cloud recording file.
     *
     * @param array $file
     * @param array $meeting
     * @param object $session
     *
     * @return array|null
     */
    private function normalizeCloudRecording(array $file, array $meeting, object $session): ?array
    {
        if (ZoomMeetingConstants::RECORDING_FILE_TYPE_MP4 !== strtoupper((string)$file['file_type'])) {
            return null;
        }

        $status = strtolower((string)($file['status'] ?? ZoomMeetingConstants::RECORDING_FILE_STATUS_COMPLETED));

        if (!in_array($status, [
            ZoomMeetingConstants::RECORDING_FILE_STATUS_COMPLETED,
            ZoomMeetingConstants::RECORDING_FILE_STATUS_PROCESSING,
            ZoomMeetingConstants::RECORDING_FILE_STATUS_FAILED,
        ], true)) {
            return null;
        }

        $playUrl = $file['play_url'] ?? null;

        if (ZoomMeetingConstants::RECORDING_FILE_STATUS_COMPLETED === $status
            && (!$playUrl || !$this->isSafeZoomPlaybackUrl((string)$playUrl))) {
            return null;
        }

        $startedAt = $this->parseRecordingTime($file['recording_start'] ?? null);
        $endedAt = $this->parseRecordingTime($file['recording_end'] ?? null);
        $duration = $startedAt && $endedAt
            ? max(0, $startedAt->diffInMinutes($endedAt))
            : (int)ceil((int)($meeting['duration'] ?? 0));

        return [
            'room_name' => $meeting['topic'] ?? $session->ten_lop ?? $meeting['id'],
            'source' => CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD,
            'external_recording_id' => (string)$file['id'],
            'external_meeting_id' => (string)$meeting['id'],
            'external_meeting_uuid' => $meeting['uuid'] ?? null,
            'file_url' => ZoomMeetingConstants::RECORDING_FILE_STATUS_COMPLETED === $status
                ? (string)$playUrl
                : null,
            'file_id' => null,
            'drive_url' => null,
            'file_size_mb' => round(
                (int)($file['file_size'] ?? 0) / CenterClassroomRecordingConstants::BYTES_PER_MEGABYTE,
                2
            ),
            'duration_minutes' => $duration,
            'format' => CenterClassroomRecordingConstants::FORMAT_MP4,
            'storage_provider' => null,
            'status' => match ($status) {
                ZoomMeetingConstants::RECORDING_FILE_STATUS_COMPLETED => CenterClassroomRecordingConstants::STATUS_DONE,
                ZoomMeetingConstants::RECORDING_FILE_STATUS_FAILED => CenterClassroomRecordingConstants::STATUS_FAILED,
                default => CenterClassroomRecordingConstants::STATUS_PROCESSING,
            },
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
        ];
    }

    /**
     * Check whether a Zoom playback URL is safe.
     *
     * @param string $url
     *
     * @return bool
     */
    private function isSafeZoomPlaybackUrl(string $url): bool
    {
        $parts = parse_url($url);
        $host = strtolower((string)($parts['host'] ?? ''));

        return false !== $parts
            && 'https' === strtolower((string)($parts['scheme'] ?? ''))
            && (str_ends_with($host, ZoomMeetingConstants::RECORDING_PLAYBACK_HOST_SUFFIX)
                || 'zoom.us' === $host)
            && !isset($parts['user'], $parts['pass']);
    }

    /**
     * Parse a recording timestamp safely.
     *
     * @param mixed $value
     *
     * @return Carbon|null
     */
    private function parseRecordingTime(mixed $value): ?Carbon
    {
        if (!$value) {
            return null;
        }

        try {
            return Carbon::parse((string)$value);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Resolve automatic recording from the loaded session or its class configuration.
     *
     * @param object $session
     *
     * @return bool
     */
    private function shouldAutoRecord(object $session): bool
    {
        if (property_exists($session, 'auto_record')) {
            return (bool)$session->auto_record;
        }

        return $this->meetingRepository->isAutoRecordingEnabled((int)$session->center_lhp_id);
    }

    /**
     * Generate a session link using the env Zoom account.
     *
     * @param object $session
     * @param bool $autoRecord
     *
     * @return bool
     */
    private function generateLinkForSessionUsingEnv(object $session, bool $autoRecord): bool
    {
        $recordingMode = $this->resolveLegacyRecordingMode($autoRecord);
        $publicAccess = $this->isPublicAccessEnabled($session);
        $startCarbon = Carbon::parse($session->ngay_hoc . 'T' . $session->gio_bat_dau);
        $endCarbon = Carbon::parse($session->ngay_hoc . 'T' . $session->gio_ket_thuc);
        $duration = $startCarbon->diffInMinutes($endCarbon);
        $classCode = $session->ma_lop ?? '';
        $className = $session->ten_lop ?? 'Lớp học trực tuyến';
        $meeting = $this->createMeeting(
            trim("[{$classCode}] {$className} - {$session->ngay_hoc}"),
            $startCarbon->toIso8601String(),
            $duration,
            ZoomMeetingConstants::DEFAULT_TIMEZONE,
            $publicAccess
                ? []
                : $this->getClassMeetingInvitees((int)$session->center_lhp_id),
            $autoRecord,
            $publicAccess
        );

        if (empty($meeting['join_url'])) {
            Log::error('Zoom: Failed to generate session link using env credentials', [
                'session_id' => $session->id,
                'error' => $meeting['error'] ?? null,
            ]);

            return false;
        }

        $updated = $this->meetingRepository->updateSessionMeeting(
            (int)$session->id,
            (string)$meeting['join_url'],
            (string)$meeting['meeting_id'],
            $meeting['meeting_uuid'] ?? null,
            $recordingMode,
            null
        );

        if (!$updated) {
            return false;
        }

        $this->dispatchAutomaticYouTubePreparation((int)$session->id, $recordingMode);

        return true;
    }

    /**
     * Queue automatic YouTube preparation when enabled.
     *
     * @param int $sessionId
     * @param string $recordingMode
     *
     * @return void
     */
    private function dispatchAutomaticYouTubePreparation(int $sessionId, string $recordingMode): void
    {
        if (config('services.youtube.auto_livestream_enabled', false)
            && ZoomRecordingModeConstants::usesYouTube($recordingMode)) {
            PrepareZoomYouTubeLivestreamJob::dispatch($sessionId)->afterCommit();
        }
    }

    /**
     * Check whether a session uses direct public Zoom access.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isPublicAccessEnabled(object $session): bool
    {
        return $this->zoomMeetingConfigService->isPublicAccessEnabled($session);
    }

    /**
     * Resolve the recording mode of a pooled Zoom account.
     *
     * @param object $account
     * @param bool $legacyAutoRecord
     *
     * @return string
     */
    private function resolveAccountRecordingMode(object $account, bool $legacyAutoRecord): string
    {
        $mode = $account->recording_mode ?? null;

        if (in_array($mode, ZoomRecordingModeConstants::VALUES, true)) {
            return $mode;
        }

        return $this->resolveLegacyRecordingMode($legacyAutoRecord);
    }

    /**
     * Resolve the legacy recording settings into one recording mode.
     *
     * @param bool $autoRecord
     *
     * @return string
     */
    private function resolveLegacyRecordingMode(bool $autoRecord): string
    {
        $youtubeEnabled = (bool)config('services.youtube.auto_livestream_enabled', false);

        if ($autoRecord && $youtubeEnabled) {
            return ZoomRecordingModeConstants::BOTH;
        }

        if ($autoRecord) {
            return ZoomRecordingModeConstants::ZOOM_CLOUD;
        }

        return $youtubeEnabled
            ? ZoomRecordingModeConstants::YOUTUBE
            : ZoomRecordingModeConstants::DISABLED;
    }
}
