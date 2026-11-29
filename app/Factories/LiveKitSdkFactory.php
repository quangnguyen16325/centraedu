<?php

namespace App\Factories;

use Agence104\LiveKit\EgressServiceClient;
use Agence104\LiveKit\RoomServiceClient;
use App\Services\TlsCertificateResolver;
use GuzzleHttp\Client;
use Livekit\ParticipantPermission;

class LiveKitSdkFactory
{
    /**
     * Create an authenticated room service client.
     *
     * @return RoomServiceClient
     */
    public function createRoomClient(): RoomServiceClient
    {
        return new RoomServiceClient(
            $this->serverApiHost(),
            config('livekit.api_key', ''),
            config('livekit.api_secret', ''),
            $this->createHttpClient()
        );
    }

    /**
     * Create an authenticated egress service client.
     *
     * @return EgressServiceClient
     */
    public function createEgressClient(): EgressServiceClient
    {
        return new EgressServiceClient(
            $this->serverApiHost(),
            config('livekit.api_key', ''),
            config('livekit.api_secret', ''),
            $this->createHttpClient()
        );
    }

    /**
     * Create participant permissions for a LiveKit update.
     *
     * @return ParticipantPermission
     */
    public function createParticipantPermission(): ParticipantPermission
    {
        return new ParticipantPermission();
    }

    /**
     * Resolve the HTTP endpoint required by LiveKit server APIs.
     *
     * @return string
     */
    private function serverApiHost(): string
    {
        $host = (string)config('livekit.host', '');

        if (str_starts_with($host, 'wss://')) {
            return 'https://' . substr($host, 6);
        }

        if (str_starts_with($host, 'ws://')) {
            return 'http://' . substr($host, 5);
        }

        return $host;
    }

    /**
     * Create the HTTP client used by LiveKit server APIs.
     *
     * @return Client
     */
    private function createHttpClient(): Client
    {
        return new Client([
            'verify' => TlsCertificateResolver::verifyOption(),
            'timeout' => 30,
        ]);
    }
}
