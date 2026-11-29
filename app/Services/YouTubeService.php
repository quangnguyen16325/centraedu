<?php

namespace App\Services;

use App\Constants\ZoomYouTubeLivestreamConstants;
use App\Constants\HocVienLearningContentConstants;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class YouTubeService
{
    /**
     * Get a server-side YouTube access token.
     *
     * @return string|null
     */
    public function getAccessToken(): ?string
    {
        $clientId = config('services.youtube.client_id');
        $clientSecret = config('services.youtube.client_secret');
        $refreshToken = config('services.youtube.refresh_token');

        if (!$clientId || !$clientSecret || !$refreshToken) {
            return null;
        }

        return Cache::remember('youtube_access_token', 3300, function () use ($clientId, $clientSecret, $refreshToken): ?string {
            try {
                $response = Http::timeout(15)->connectTimeout(5)->asForm()->post(
                    ZoomYouTubeLivestreamConstants::GOOGLE_TOKEN_URL,
                    [
                        'client_id' => $clientId,
                        'client_secret' => $clientSecret,
                        'refresh_token' => $refreshToken,
                        'grant_type' => 'refresh_token',
                    ]
                );

                return $response->successful() ? $response->json('access_token') : null;
            } catch (Throwable) {
                return null;
            }
        });
    }

    /**
     * Get the lifecycle and processing status of a YouTube video.
     *
     * @param string $videoId
     *
     * @return array|null
     */
    public function getVideoStatus(string $videoId): ?array
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return null;
        }

        try {
            $response = Http::timeout(15)->connectTimeout(5)->withToken($token)->get(
                ZoomYouTubeLivestreamConstants::YOUTUBE_API_BASE_URL . '/videos',
                [
                    'id' => $videoId,
                    'part' => 'contentDetails,processingDetails,status',
                ]
            );

            if (!$response->successful()) {
                return null;
            }

            return $response->json('items.0');
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Fetch finite video durations in provider-sized batches.
     *
     * @param array $videoIds
     *
     * @return array
     */
    public function getVideoDurations(array $videoIds): array
    {
        $result = [];
        $token = $this->getAccessToken();

        if (!$token) {
            return array_fill_keys($videoIds, ['error' => 'youtube_auth_unavailable']);
        }

        foreach (array_chunk(array_values(array_unique($videoIds)), HocVienLearningContentConstants::VIDEO_METADATA_BATCH_SIZE) as $batch) {
            try {
                $response = Http::timeout(8)->connectTimeout(3)->withToken($token)->get(
                    ZoomYouTubeLivestreamConstants::YOUTUBE_API_BASE_URL . '/videos',
                    ['id' => implode(',', $batch), 'part' => 'contentDetails,liveStreamingDetails']
                );
            } catch (Throwable) {
                $result += array_fill_keys($batch, ['error' => 'youtube_network_error']);

                continue;
            }

            if (!$response->successful()) {
                $result += array_fill_keys($batch, ['error' => 'youtube_http_' . $response->status()]);

                continue;
            }

            $result += array_fill_keys($batch, ['error' => 'youtube_video_not_available']);

            foreach ($response->json('items') ?? [] as $video) {
                $live = $video['liveStreamingDetails'] ?? [];

                if (!empty($live) && empty($live['actualEndTime'])) {
                    $result[$video['id']] = ['error' => 'youtube_live_duration_not_final'];

                    continue;
                }

                $result[$video['id']] = ['duration' => $video['contentDetails']['duration'] ?? null];
            }
        }

        return $result;
    }

    /**
     * Create a scheduled YouTube live broadcast.
     *
     * @param string $title
     * @param string $description
     * @param string $scheduledStartTime
     * @param string $scheduledEndTime
     * @param string $privacyStatus
     *
     * @return array|null
     */
    public function createLiveBroadcast(
        string $title,
        string $description,
        string $scheduledStartTime,
        string $scheduledEndTime,
        string $privacyStatus
    ): ?array {
        return $this->request('POST', '/liveBroadcasts', [
            'part' => 'id,snippet,contentDetails,status',
        ], [
            'snippet' => [
                'title' => $title,
                'description' => $description,
                'scheduledStartTime' => $scheduledStartTime,
                'scheduledEndTime' => $scheduledEndTime,
            ],
            'status' => [
                'privacyStatus' => $privacyStatus,
                'selfDeclaredMadeForKids' => false,
            ],
            'contentDetails' => [
                'enableAutoStart' => true,
                'enableAutoStop' => true,
                'enableDvr' => true,
                'recordFromStart' => true,
                'monitorStream' => [
                    'enableMonitorStream' => false,
                ],
            ],
        ]);
    }

    /**
     * Create a YouTube ingestion stream.
     *
     * @param string $title
     * @param string $description
     *
     * @return array|null
     */
    public function createLiveStream(string $title, string $description): ?array
    {
        return $this->request('POST', '/liveStreams', [
            'part' => 'id,snippet,cdn,contentDetails,status',
        ], [
            'snippet' => [
                'title' => $title,
                'description' => $description,
            ],
            'cdn' => [
                'frameRate' => ZoomYouTubeLivestreamConstants::STREAM_FRAME_RATE,
                'ingestionType' => ZoomYouTubeLivestreamConstants::STREAM_INGESTION_TYPE,
                'resolution' => ZoomYouTubeLivestreamConstants::STREAM_RESOLUTION,
            ],
            'contentDetails' => [
                'isReusable' => false,
            ],
        ]);
    }

    /**
     * Fetch one YouTube ingestion stream.
     *
     * @param string $streamId
     *
     * @return array|null
     */
    public function getLiveStream(string $streamId): ?array
    {
        $response = $this->request('GET', '/liveStreams', [
            'part' => 'id,cdn,status',
            'id' => $streamId,
        ]);

        return $response['items'][0] ?? null;
    }

    /**
     * Bind a YouTube broadcast to an ingestion stream.
     *
     * @param string $broadcastId
     * @param string $streamId
     *
     * @return bool
     */
    public function bindLiveBroadcast(string $broadcastId, string $streamId): bool
    {
        return null !== $this->request('POST', '/liveBroadcasts/bind', [
            'id' => $broadcastId,
            'streamId' => $streamId,
            'part' => 'id,contentDetails,status',
        ]);
    }

    /**
     * Delete a YouTube broadcast.
     *
     * @param string $broadcastId
     *
     * @return bool
     */
    public function deleteLiveBroadcast(string $broadcastId): bool
    {
        return $this->delete('/liveBroadcasts', $broadcastId);
    }

    /**
     * Delete a YouTube ingestion stream.
     *
     * @param string $streamId
     *
     * @return bool
     */
    public function deleteLiveStream(string $streamId): bool
    {
        return $this->delete('/liveStreams', $streamId);
    }

    /**
     * Send an authenticated YouTube API request.
     *
     * @param string $method
     * @param string $path
     * @param array $query
     * @param array|null $body
     *
     * @return array|null
     */
    private function request(string $method, string $path, array $query = [], ?array $body = null): ?array
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return null;
        }

        try {
            $options = ['query' => $query];

            if (null !== $body) {
                $options['json'] = $body;
            }

            $response = Http::timeout(20)
                ->connectTimeout(5)
                ->withToken($token)
                ->send($method, ZoomYouTubeLivestreamConstants::YOUTUBE_API_BASE_URL . $path, $options);

            if (!$response->successful()) {
                Log::warning('YouTube API request failed.', [
                    'method' => $method,
                    'path' => $path,
                    'status' => $response->status(),
                    'reason' => $response->json('error.errors.0.reason'),
                ]);

                return null;
            }

            return $response->json() ?? [];
        } catch (Throwable $exception) {
            Log::warning('YouTube API request failed.', [
                'method' => $method,
                'path' => $path,
                'exception' => $exception::class,
            ]);

            return null;
        }
    }

    /**
     * Delete one YouTube live resource.
     *
     * @param string $path
     * @param string $id
     *
     * @return bool
     */
    private function delete(string $path, string $id): bool
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return false;
        }

        try {
            return Http::timeout(20)
                ->connectTimeout(5)
                ->withToken($token)
                ->send('DELETE', ZoomYouTubeLivestreamConstants::YOUTUBE_API_BASE_URL . $path, [
                    'query' => ['id' => $id],
                ])
                ->successful();
        } catch (Throwable) {
            return false;
        }
    }
}
