<?php

namespace App\Services;

use App\Constants\CenterClassroomModerationConstants;
use App\Factories\LiveKitSdkFactory;
use Agence104\LiveKit\AccessToken;
use Agence104\LiveKit\AccessTokenOptions;
use Agence104\LiveKit\EgressServiceClient;
use Agence104\LiveKit\RoomCreateOptions;
use Agence104\LiveKit\RoomServiceClient;
use Agence104\LiveKit\VideoGrant;
use Livekit\DataPacket\Kind as DataPacketKind;
use Livekit\S3Upload;
use Livekit\EncodedFileOutput;
use Livekit\EncodedFileType;
use Livekit\TrackSource;
use Illuminate\Support\Facades\Log;
use Exception;
use Throwable;

class LiveKitService
{
    protected string $host;
    protected string $apiKey;
    protected string $apiSecret;

    /**
     * Initialize the LiveKit integration.
     *
     * @param LiveKitSdkFactory $liveKitSdkFactory
     *
     * @return void
     */
    public function __construct(
        private readonly LiveKitSdkFactory $liveKitSdkFactory
    ) {
        $this->host = config('livekit.host', '');
        $this->apiKey = config('livekit.api_key', '');
        $this->apiSecret = config('livekit.api_secret', '');
    }

    /**
     * Check if LiveKit is configured.
     */
    public function isConfigured(): bool
    {
        return !empty($this->host) && !empty($this->apiKey) && !empty($this->apiSecret);
    }

    /**
     * Generate a JWT access token for a participant to join a room.
     *
     * @param string $roomName
     * @param string $identity
     * @param string $name
     * @param bool $canPublish
     * @param string $metadata
     * @param int $ttl
     * @param array|null $publishSources
     *
     * @return string
     */
    public function generateToken(
        string $roomName,
        string $identity,
        string $name = '',
        bool $canPublish = true,
        string $metadata = '',
        int $ttl = 21600,
        ?array $publishSources = null
    ): string {
        return $this->generateParticipantToken(
            $roomName,
            $identity,
            $name,
            $canPublish,
            true,
            $metadata,
            $ttl,
            $publishSources
        );
    }

    /**
     * Generate a scoped LiveKit participant token.
     *
     * @param string $roomName
     * @param string $identity
     * @param string $name
     * @param bool $canPublish
     * @param bool $canPublishData
     * @param string $metadata
     * @param int $ttl
     * @param array|null $publishSources
     *
     * @return string
     */
    public function generateParticipantToken(
        string $roomName,
        string $identity,
        string $name = '',
        bool $canPublish = true,
        bool $canPublishData = true,
        string $metadata = '',
        int $ttl = 21600,
        ?array $publishSources = null
    ): string {
        $tokenOptions = (new AccessTokenOptions())
            ->setIdentity($identity)
            ->setName($name ?: $identity)
            ->setTtl($ttl);

        if (!empty($metadata)) {
            $tokenOptions->setMetadata($metadata);
        }

        $videoGrant = (new VideoGrant())
            ->setRoomJoin(true)
            ->setRoomName($roomName)
            ->setCanPublish($canPublish)
            ->setCanSubscribe(true)
            ->setCanPublishData($canPublishData);

        if (null !== $publishSources) {
            $videoGrant->setCanPublishSources($this->tokenPublishSources($publishSources));
        }

        $token = (new AccessToken($this->apiKey, $this->apiSecret))
            ->init($tokenOptions)
            ->setGrant($videoGrant);

        return $token->toJwt();
    }

    /**
     * Create a room on LiveKit server.
     */
    public function createRoom(string $roomName, int $maxParticipants = 50, int $emptyTimeout = 300): array
    {
        try {
            $client = $this->getRoomClient();
            $room = $client->createRoom((new RoomCreateOptions())
                ->setName($roomName)
                ->setMaxParticipants($maxParticipants)
                ->setEmptyTimeout($emptyTimeout));

            return ['ok' => true, 'room' => $room, 'error' => null];
        } catch (Exception $e) {
            return ['ok' => false, 'room' => null, 'error' => $e->getMessage()];
        }
    }

    /**
     * List all active rooms.
     */
    public function listRooms(): array
    {
        try {
            $client = $this->getRoomClient();
            $rooms = $client->listRooms();

            return ['ok' => true, 'rooms' => $rooms, 'error' => null];
        } catch (Exception $e) {
            return ['ok' => false, 'rooms' => [], 'error' => $e->getMessage()];
        }
    }

    /**
     * List participants in a room.
     */
    public function listParticipants(string $roomName): array
    {
        try {
            $client = $this->getRoomClient();
            $participants = $client->listParticipants($roomName);

            return ['ok' => true, 'participants' => $participants, 'error' => null];
        } catch (Exception $e) {
            return ['ok' => false, 'participants' => [], 'error' => $e->getMessage()];
        }
    }

    /**
     * Update the track sources a participant may publish.
     *
     * @param string $roomName
     * @param string $identity
     * @param array $sources
     *
     * @return array
     */
    public function updateParticipantPublishSources(string $roomName, string $identity, array $sources): array
    {
        try {
            $permission = $this->liveKitSdkFactory
                ->createParticipantPermission()
                ->setCanSubscribe(true)
                ->setCanPublish(!empty($sources))
                ->setCanPublishData(true)
                ->setCanPublishSources($this->participantTrackSources($sources));
            $participant = $this->getRoomClient()->updateParticipant(
                $roomName,
                $identity,
                null,
                $permission
            );

            return ['ok' => true, 'participant' => $participant, 'error' => null];
        } catch (Exception $exception) {
            Log::warning('LiveKit participant permission update failed.', [
                'room' => $roomName,
                'identity' => $identity,
                'error' => $exception->getMessage(),
            ]);

            return ['ok' => false, 'participant' => null, 'error' => $exception->getMessage()];
        }
    }

    /**
     * Mute participant tracks by their LiveKit identifiers.
     *
     * @param string $roomName
     * @param string $identity
     * @param array $trackSids
     *
     * @return array
     */
    public function muteParticipantTracks(string $roomName, string $identity, array $trackSids): array
    {
        try {
            $client = $this->getRoomClient();

            foreach (array_unique($trackSids) as $trackSid) {
                $client->mutePublishedTrack($roomName, $identity, $trackSid, true);
            }

            return ['ok' => true, 'error' => null];
        } catch (Exception $exception) {
            return ['ok' => false, 'error' => $exception->getMessage()];
        }
    }

    /**
     * Remove a participant from a LiveKit room.
     *
     * @param string $roomName
     * @param string $identity
     *
     * @return array
     */
    public function removeRoomParticipant(string $roomName, string $identity): array
    {
        try {
            $this->getRoomClient()->removeParticipant($roomName, $identity);

            return ['ok' => true, 'error' => null];
        } catch (Exception $exception) {
            return ['ok' => false, 'error' => $exception->getMessage()];
        }
    }

    /**
     * Send a reliable server message to selected room participants.
     *
     * @param string $roomName
     * @param array $payload
     * @param array $identities
     * @param string $topic
     *
     * @return array
     */
    public function sendRoomData(
        string $roomName,
        array $payload,
        array $identities,
        string $topic
    ): array {
        try {
            $this->getRoomClient()->sendData(
                $roomName,
                json_encode($payload, JSON_THROW_ON_ERROR),
                DataPacketKind::RELIABLE,
                $identities,
                $topic
            );

            return ['ok' => true, 'error' => null];
        } catch (Throwable $exception) {
            Log::warning('LiveKit room data delivery failed.', [
                'room' => $roomName,
                'topic' => $topic,
                'error' => $exception->getMessage(),
            ]);

            return ['ok' => false, 'error' => $exception->getMessage()];
        }
    }

    /**
     * Delete (end) a room.
     */
    public function deleteRoom(string $roomName): array
    {
        try {
            $client = $this->getRoomClient();
            $client->deleteRoom($roomName);

            return ['ok' => true, 'error' => null];
        } catch (Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Get the WebSocket URL for client connection.
     */
    public function getWsUrl(): string
    {
        return $this->host;
    }

    /**
     * Start a Web Egress (record the whole web UI).
     *
     * @param string $roomName
     * @param string $url
     *
     * @return array
     */
    public function startRoomRecording(string $roomName, string $url): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'LiveKit not configured'];
        }

        try {
            $client = $this->getEgressClient();

            $s3 = new S3Upload();
            $s3->setAccessKey(env('CLOUDFLARE_R2_ACCESS_KEY_ID'));
            $s3->setSecret(env('CLOUDFLARE_R2_SECRET_ACCESS_KEY'));
            $s3->setBucket(env('CLOUDFLARE_R2_BUCKET'));
            $s3->setEndpoint(env('CLOUDFLARE_R2_ENDPOINT'));
            $s3->setRegion('auto');
            $s3->setForcePathStyle(true);

            $fileOutput = new EncodedFileOutput();
            $fileOutput->setFileType(EncodedFileType::MP4);
            $fileOutput->setFilepath('recordings/' . $roomName . '_' . date('Ymd_His') . '.mp4');
            $fileOutput->setS3($s3);

            $egress = $client->startWebEgress($url, $fileOutput);

            return ['ok' => true, 'egress_id' => $egress->getEgressId()];
        } catch (Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Fallback to Room Composite (media only) for local testing.
     *
     * @param string $roomName
     *
     * @return array
     */
    public function startRoomRecordingFallback(string $roomName): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'LiveKit not configured'];
        }

        try {
            $client = $this->getEgressClient();

            $s3 = new S3Upload();
            $s3->setAccessKey(env('CLOUDFLARE_R2_ACCESS_KEY_ID'));
            $s3->setSecret(env('CLOUDFLARE_R2_SECRET_ACCESS_KEY'));
            $s3->setBucket(env('CLOUDFLARE_R2_BUCKET'));
            $s3->setEndpoint(env('CLOUDFLARE_R2_ENDPOINT'));
            $s3->setRegion('auto');
            $s3->setForcePathStyle(true);

            $fileOutput = new EncodedFileOutput();
            $fileOutput->setFileType(EncodedFileType::MP4);
            $fileOutput->setFilepath('recordings/' . $roomName . '_' . date('Ymd_His') . '.mp4');
            $fileOutput->setS3($s3);

            $egress = $client->startRoomCompositeEgress($roomName, 'speaker', $fileOutput);

            return ['ok' => true, 'egress_id' => $egress->getEgressId()];
        } catch (Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Stop an active Egress.
     */
    public function stopRoomRecording(string $egressId): array
    {
        if (!$this->isConfigured()) {
            return ['ok' => false, 'error' => 'LiveKit not configured'];
        }

        try {
            $client = $this->getEgressClient();
            $client->stopEgress($egressId);

            return ['ok' => true];
        } catch (Exception $e) {
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Update room metadata to notify participants (e.g., recording status).
     */
    public function updateRoomMetadata(string $roomName, string $metadata): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        try {
            $this->getRoomClient()->updateRoomMetadata($roomName, $metadata);

            return true;
        } catch (Exception $e) {
            Log::error('LiveKit Metadata Error: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Get an authenticated RoomServiceClient instance.
     *
     * @return RoomServiceClient
     */
    public function getRoomClient(): RoomServiceClient
    {
        return $this->liveKitSdkFactory->createRoomClient();
    }

    /**
     * Get an authenticated EgressServiceClient instance.
     *
     * @return EgressServiceClient
     */
    public function getEgressClient(): EgressServiceClient
    {
        return $this->liveKitSdkFactory->createEgressClient();
    }

    /**
     * Convert source names to LiveKit participant permission values.
     *
     * @param array $sources
     *
     * @return array
     */
    private function participantTrackSources(array $sources): array
    {
        $sources = $this->tokenPublishSources($sources);
        $sourceMap = [
            CenterClassroomModerationConstants::MEDIA_CAMERA => TrackSource::CAMERA,
            CenterClassroomModerationConstants::MEDIA_MICROPHONE => TrackSource::MICROPHONE,
            CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE => TrackSource::SCREEN_SHARE,
            CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE_AUDIO => TrackSource::SCREEN_SHARE_AUDIO,
        ];

        return array_values(array_filter(array_map(
            static fn (string $source): ?int => $sourceMap[$source] ?? null,
            $sources
        ), static fn (?int $source): bool => null !== $source));
    }

    /**
     * Add dependent LiveKit token sources.
     *
     * @param array $sources
     *
     * @return array
     */
    private function tokenPublishSources(array $sources): array
    {
        if (in_array(CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE, $sources, true)) {
            $sources[] = CenterClassroomModerationConstants::MEDIA_SCREEN_SHARE_AUDIO;
        }

        return array_values(array_unique($sources));
    }
}
