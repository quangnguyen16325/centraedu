<?php

namespace App\Handler\Center;

use App\Constants\WebRtcRoomConstants;
use App\Jobs\SyncRecordingToDrive;
use App\Repository\Center\ClassroomSessionMediaRepository;
use App\Services\Center\WebRtcAccessTokenService;
use App\Services\CloudStorageService;
use App\Services\JitsiService;
use App\Services\LiveKitService;
use App\Services\MeetingAccessService;
use Exception;
use Illuminate\Support\Facades\Log;

class ClassroomSessionMediaHandler
{
    public function __construct(
        private readonly PhongHocHandler $phongHocHandler,
        private readonly CenterClassroomModerationHandler $moderationHandler,
        private readonly ClassroomSessionMediaRepository $mediaRepository,
        private readonly CloudStorageService $storageService,
        private readonly JitsiService $jitsiService,
        private readonly LiveKitService $liveKitService,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly WebRtcAccessTokenService $webRtcAccessTokenService
    ) {
    }

    /**
     * Check whether Jitsi integration is configured.
     *
     * @return bool
     */
    public function isJitsiConfigured(): bool
    {
        return $this->jitsiService->isConfigured();
    }

    /**
     * Build Jitsi join metadata for a classroom participant.
     *
     * @param int $classId
     * @param int $sessionId
     * @param string $userEmail
     * @param string $userName
     * @param bool $isTeacher
     * @param string $classTitle
     * @param mixed $rawPermissions
     *
     * @return array
     */
    public function buildJitsiJoinInfo(
        int $classId,
        int $sessionId,
        string $userEmail,
        string $userName,
        bool $isTeacher,
        string $classTitle,
        mixed $rawPermissions
    ): array {
        $permissions = JitsiService::resolvePermissions($rawPermissions, $isTeacher);

        return $this->jitsiService->getJoinInfo(
            $classId,
            $sessionId,
            $userEmail,
            $userName,
            $isTeacher,
            $classTitle,
            $permissions
        );
    }

    /**
     * Evaluate meeting join access status for a session and role.
     *
     * @param object $session
     * @param string $role
     *
     * @return array
     */
    public function getMeetingAccessStatus(object $session, string $role = 'student'): array
    {
        return $this->meetingAccessService->getAccessStatus($session, $role);
    }

    /**
     * Check whether LiveKit integration is configured.
     *
     * @return bool
     */
    public function isLiveKitConfigured(): bool
    {
        return $this->liveKitService->isConfigured();
    }

    /**
     * Issue a WebRTC recorder access token for server-side recording.
     *
     * @param int $sessionId
     * @param string $userEmail
     * @param string $userName
     *
     * @return array
     */
    public function issueRecorderToken(int $sessionId, string $userEmail, string $userName): array
    {
        return $this->webRtcAccessTokenService->issueToken(
            $sessionId,
            ['role' => WebRtcRoomConstants::ROLE_TEACHER, 'key' => $userEmail, 'name' => $userName],
            WebRtcRoomConstants::TOKEN_SCOPE_RECORDER
        );
    }

    /**
     * Find the next upcoming session for a class.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findUpcomingSessionForClass(int $classId): ?object
    {
        return $this->mediaRepository->findUpcomingSessionForClass($classId, now()->toDateString());
    }

    /**
     * Resolve display name for a teacher email.
     *
     * @param string $email
     *
     * @return string
     */
    public function resolveTeacherDisplayName(string $email): string
    {
        $teacher = $this->mediaRepository->findTeacherByEmail($email);

        if (!$teacher) {
            return $email;
        }

        $displayName = trim(($teacher->chucdanh ?? '') . ' ' . ($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));

        return '' !== $displayName ? $displayName : $email;
    }

    /**
     * Get cloud storage usage statistics.
     *
     * @return array
     */
    public function getStorageUsage(): array
    {
        return $this->storageService->getUsage();
    }

    /**
     * Delete a stored recording file if present.
     *
     * @param string|null $fileId
     * @param string|null $storageProvider
     *
     * @return void
     */
    public function deleteStoredRecordingFile(?string $fileId, ?string $storageProvider): void
    {
        if (!$fileId) {
            return;
        }

        $this->storageService->delete($fileId, $storageProvider);
    }

    /**
     * Get Google Drive OAuth authorization URL.
     *
     * @return string
     */
    public function getDriveAuthUrl(): string
    {
        return CloudStorageService::getDriveAuthUrl();
    }

    /**
     * Process Google Drive OAuth callback code.
     *
     * @param string $code
     *
     * @return array
     */
    public function handleDriveCallback(string $code): array
    {
        return CloudStorageService::handleDriveCallback($code);
    }

    /**
     * Start server-side LiveKit recording for a session.
     *
     * @param int $sessionId
     * @param string $recordingUrl
     *
     * @return array
     */
    public function startServerRecording(int $sessionId, string $recordingUrl): array
    {
        $session = $this->phongHocHandler->getSessionById($sessionId);

        if (!$session) {
            return ['ok' => false, 'error' => 'Phiên học không tồn tại.'];
        }

        $classId = (int)$session->center_lhp_id;
        $config = $this->phongHocHandler->getOrCreateConfig($classId);
        $activeRec = $this->phongHocHandler->getRecordingBySession($sessionId);

        if ($activeRec && 'recording' === $activeRec->status) {
            return ['ok' => true, 'egress_id' => $activeRec->livekit_egress_id];
        }

        $appUrl = (string)config('app.url', 'http://localhost');
        $isLocal = str_contains($appUrl, 'localhost') || str_contains($appUrl, '127.0.0.1');

        $res = $isLocal
            ? $this->liveKitService->startRoomRecordingFallback($config->room_name)
            : $this->liveKitService->startRoomRecording($config->room_name, $recordingUrl);

        if ($res['ok']) {
            $this->phongHocHandler->saveRecording([
                'center_lhp_id' => $classId,
                'session_id' => $sessionId,
                'room_name' => $config->room_name,
                'livekit_egress_id' => $res['egress_id'],
                'status' => 'recording',
                'storage_provider' => 'r2',
                'started_at' => now(),
                'created_at' => now(),
            ]);

            $this->liveKitService->updateRoomMetadata($config->room_name, json_encode(['recording' => true]));

            return ['ok' => true, 'egress_id' => $res['egress_id']];
        }

        Log::error('[Recording] Start failed:', ['error' => $res['error'] ?? 'Unknown']);

        return ['ok' => false, 'error' => $res['error'] ?? 'Không thể bắt đầu ghi hình.'];
    }

    /**
     * Stop server-side LiveKit recording for a session.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function stopServerRecording(int $sessionId): array
    {
        $session = $this->phongHocHandler->getSessionById($sessionId);

        if (!$session) {
            return ['ok' => false, 'error' => 'Phiên học không tồn tại.'];
        }

        $classId = (int)$session->center_lhp_id;
        $config = $this->phongHocHandler->getOrCreateConfig($classId);
        $activeRec = $this->phongHocHandler->getRecordingBySession($sessionId);

        try {
            $this->liveKitService->updateRoomMetadata($config->room_name, json_encode(['recording' => false]));
        } catch (Exception $e) {
        }

        if (!$activeRec) {
            return ['ok' => false, 'error' => 'Không tìm thấy bản ghi cho phiên này.'];
        }

        $stopError = null;

        if ($activeRec->livekit_egress_id && 'recording' === $activeRec->status) {
            try {
                $res = $this->liveKitService->stopRoomRecording($activeRec->livekit_egress_id);

                if (!$res['ok']) {
                    $stopError = $res['error'] ?? 'Unknown';
                }
            } catch (Exception $e) {
                $stopError = $e->getMessage();
                Log::error('[StopRecording] Exception during stop: ' . $stopError);
            }
        }

        $this->phongHocHandler->updateRecording($activeRec->id, [
            'status' => 'processing',
            'ended_at' => now(),
        ]);

        if ($stopError) {
            Log::warning("[StopRecording] LiveKit stop failed: $stopError");
        } else {
            Log::info("[StopRecording] Successfully transitioned record #$activeRec->id to processing.");
        }

        return ['ok' => true];
    }

    /**
     * Update LiveKit room recording metadata state.
     *
     * @param int $sessionId
     * @param bool $recording
     *
     * @return array
     */
    public function updateRoomRecordingMetadata(int $sessionId, bool $recording): array
    {
        $session = $this->phongHocHandler->getSessionById($sessionId);

        if (!$session) {
            return ['ok' => false, 'error' => 'Phiên học không tồn tại.'];
        }

        $config = $this->phongHocHandler->getOrCreateConfig((int)$session->center_lhp_id);

        try {
            $this->liveKitService->updateRoomMetadata($config->room_name, json_encode(['recording' => $recording]));

            return ['ok' => true];
        } catch (Exception $e) {
            Log::error('[Recording] Failed to update room metadata:', ['error' => $e->getMessage()]);

            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Process egress_started event from LiveKit webhook.
     *
     * @param array $payload
     *
     * @return void
     */
    public function handleLiveKitEgressStarted(array $payload): void
    {
        $egress = $payload['egressInfo'] ?? [];
        $egressId = $egress['egressId'] ?? null;
        $rawStartedAt = $egress['startedAt'] ?? 0;
        $startedAtSec = intval($rawStartedAt / 1000000000);

        if ($egressId && $startedAtSec > 0) {
            $existing = $this->phongHocHandler->getRecordingByEgressId($egressId);

            if ($existing) {
                $this->phongHocHandler->updateRecording($existing->id, [
                    'started_at' => date('Y-m-d H:i:s', $startedAtSec),
                ]);
            }
        }
    }

    /**
     * Process egress_ended event from LiveKit webhook.
     *
     * @param array $payload
     *
     * @return void
     */
    public function handleLiveKitEgressEnded(array $payload): void
    {
        $egress = $payload['egressInfo'] ?? [];
        $roomName = $egress['roomName'] ?? null;
        $egressId = $egress['egressId'] ?? null;
        $config = $roomName ? $this->phongHocHandler->getRoomConfigByName($roomName) : null;

        if (!$config) {
            return;
        }

        $fileResults = $egress['fileResults'] ?? $egress['file_results'] ?? [];
        $fileUrl = null;
        $fileSizeMb = 0;

        $rawStartedAt = $egress['startedAt'] ?? 0;
        $rawEndedAt = $egress['endedAt'] ?? 0;
        $startedAtSec = intval($rawStartedAt / 1000000000);
        $endedAtSec = intval($rawEndedAt / 1000000000);
        $durationSec = ($startedAtSec > 0 && $endedAtSec > 0) ? ($endedAtSec - $startedAtSec) : 0;

        if (!empty($fileResults)) {
            $first = is_array($fileResults) ? reset($fileResults) : $fileResults;
            $fileUrl = $first['filename'] ?? $first['downloadUrl'] ?? null;
            $fileSizeMb = round(($first['size'] ?? 0) / 1048576, 2);
        }

        $data = [
            'file_url' => $fileUrl,
            'file_size_mb' => $fileSizeMb,
            'duration_minutes' => max(1, (int)round($durationSec / 60)),
            'format' => 'mp4',
            'status' => 'done',
            'ended_at' => $endedAtSec > 0 ? date('Y-m-d H:i:s', $endedAtSec) : now(),
        ];

        $existing = $this->phongHocHandler->getRecordingByEgressId($egressId);

        if ($existing) {
            $this->phongHocHandler->updateRecording($existing->id, $data);

            if ($fileUrl) {
                SyncRecordingToDrive::dispatch($existing->id, $fileUrl);
            }

            $this->liveKitService->updateRoomMetadata($roomName, json_encode(['recording' => false]));
        } else {
            $this->phongHocHandler->saveRecording(array_merge($data, [
                'center_lhp_id' => $config->center_lhp_id,
                'room_name' => $roomName,
                'livekit_egress_id' => $egressId,
                'storage_provider' => $config->storage_provider ?? 'local',
                'started_at' => $startedAtSec > 0 ? date('Y-m-d H:i:s', $startedAtSec) : now(),
            ]));
        }
    }

    /**
     * Handle a LiveKit participant_left webhook event.
     *
     * @param array $payload
     *
     * @return void
     */
    public function handleLiveKitParticipantLeft(array $payload): void
    {
        $room = $payload['room'] ?? [];
        $roomName = $room['name'] ?? null;
        $participant = $payload['participant'] ?? [];
        $identity = $participant['identity'] ?? null;
        $metadataStr = $participant['metadata'] ?? null;

        $this->moderationHandler->releaseScreenShareAfterLeave($roomName, $identity);

        if (!$roomName || !$metadataStr) {
            return;
        }

        try {
            $data = json_decode($metadataStr, true);
            $isTeacher = $data['isTeacher'] ?? false;

            if ($isTeacher) {
                Log::info("[Webhook] Teacher ($identity) left room $roomName. Checking for active recordings...");
                $config = $this->phongHocHandler->getRoomConfigByName($roomName);

                if ($config) {
                    $activeRec = $this->mediaRepository->findActiveRecordingByClassId((int)$config->center_lhp_id);

                    if ($activeRec) {
                        Log::info("[Webhook] Found active recording #$activeRec->id (Egress: $activeRec->livekit_egress_id). Stopping now...");
                        $this->liveKitService->stopRoomRecording($activeRec->livekit_egress_id);
                    } else {
                        Log::info("[Webhook] No active recording found for room $roomName.");
                    }
                }
            }
        } catch (Exception $e) {
            Log::error("[Webhook] Error processing participant_left for $roomName: " . $e->getMessage());
        }
    }
}
