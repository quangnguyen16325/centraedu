<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class GoogleMeetService
{
    /**
     * Get a configured Google Client for Calendar + Meet scopes.
     */
    public function getClient(): \Google_Client
    {
        // Use the project's existing google API library
        require_once base_path('google/googleAPI/vendor/autoload.php');

        $client = new \Google_Client();
        $client->setClientId(env('GOOGLE_MEET_CLIENT_ID', env('GOOGLE_CLIENT_ID')));
        $client->setClientSecret(env('GOOGLE_MEET_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET')));
        $client->setRedirectUri(env('GOOGLE_MEET_REDIRECT_URI', env('APP_URL') . '/admincp/center/online/google-callback'));
        $client->addScope(\Google_Service_Calendar::CALENDAR);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return $client;
    }

    /**
     * Create a Google Calendar event with auto-generated Meet link.
     *
     * @param array $token OAuth access token array
     * @param string $topic Event summary/title
     * @param string|null $startTime ISO 8601 start time
     * @param int $duration Duration in minutes
     * @return array{meet_link: string|null, error: string|null}
     */
    public function createMeetViaCalendar(
        array $token,
        string $topic = 'Lớp học trực tuyến',
        ?string $startTime = null,
        int $duration = 60
    ): array {
        try {
            $client = $this->getClient();
            $client->setAccessToken($token);

            // Refresh token if expired
            if ($client->isAccessTokenExpired() && $client->getRefreshToken()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            }

            $calendarService = new \Google_Service_Calendar($client);

            $start = $startTime ? new \DateTime($startTime) : new \DateTime('+5 minutes');
            $end = clone $start;
            $end->modify("+{$duration} minutes");

            $event = new \Google_Service_Calendar_Event([
                'summary' => $topic,
                'description' => 'Buổi học trực tuyến - Tạo từ hệ thống Trung tâm Đào tạo',
                'start' => [
                    'dateTime' => $start->format(\DateTime::ATOM),
                    'timeZone' => 'Asia/Ho_Chi_Minh',
                ],
                'end' => [
                    'dateTime' => $end->format(\DateTime::ATOM),
                    'timeZone' => 'Asia/Ho_Chi_Minh',
                ],
                'conferenceData' => [
                    'createRequest' => [
                        'requestId' => 'meet-' . uniqid(),
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet',
                        ],
                    ],
                ],
            ]);

            $createdEvent = $calendarService->events->insert('primary', $event, [
                'conferenceDataVersion' => 1,
            ]);

            $meetLink = null;
            if ($createdEvent->getConferenceData() && $createdEvent->getConferenceData()->getEntryPoints()) {
                foreach ($createdEvent->getConferenceData()->getEntryPoints() as $ep) {
                    if ($ep->getEntryPointType() === 'video') {
                        $meetLink = $ep->getUri();
                        break;
                    }
                }
            }

            // Fallback: use hangoutLink
            if (!$meetLink) {
                $meetLink = $createdEvent->getHangoutLink();
            }

            return [
                'meet_link' => $meetLink,
                'event_id' => $createdEvent->getId(),
                'event_link' => $createdEvent->getHtmlLink(),
                'error' => null,
            ];
        } catch (\Exception $e) {
            Log::error('GoogleMeet: Exception creating meeting', ['message' => $e->getMessage()]);
            return [
                'meet_link' => null,
                'error' => 'Lỗi tạo Google Meet: ' . $e->getMessage(),
            ];
        }
    }
}
