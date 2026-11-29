<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\BbbPrejoinHandler;
use App\Handler\Center\MeetHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;

class MeetController extends Controller
{
    public function __construct(
        private readonly MeetHandler $handler,
        private readonly BbbPrejoinHandler $prejoinHandler
    ) {
    }

    /**
     * Publish the Android association for public BBB guest links.
     *
     * @return JsonResponse
     */
    public function androidAppLinks(): JsonResponse
    {
        return $this->prejoinHandler->androidAppLinks();
    }

    /**
     * Publish the iOS association for public BBB guest links.
     *
     * @return JsonResponse
     */
    public function iosUniversalLinks(): JsonResponse
    {
        return $this->prejoinHandler->iosUniversalLinks();
    }

    /**
     * Read BBB guest sharing settings.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function publicSettings(Request $request, int $sessionId): JsonResponse
    {
        return $this->prejoinHandler->publicSettings($request, $sessionId);
    }

    /**
     * Show prejoin for a guest without an LMS account.
     *
     * @param Request $request
     * @param int $sessionId
     * @param string $token
     *
     * @return Response
     */
    public function showPublic(Request $request, int $sessionId, string $token): Response
    {
        return $this->prejoinHandler->showPublic($request, $sessionId, $token);
    }

    /**
     * Join a publicly shared BBB session.
     *
     * @param Request $request
     * @param int $sessionId
     * @param string $token
     *
     * @return JsonResponse
     */
    public function joinPublic(Request $request, int $sessionId, string $token): JsonResponse
    {
        return $this->prejoinHandler->joinPublic($request, $sessionId, $token);
    }

    /**
     * Redirect authorized user to the real meeting URL.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function __invoke(int $sessionId): RedirectResponse
    {
        return $this->handler->redirect($sessionId);
    }

    /**
     * Redirect a participant after leaving a meeting.
     *
     * @return RedirectResponse
     */
    public function finished(): RedirectResponse
    {
        return $this->handler->redirectAfterMeeting();
    }

    /**
     * Show the BBB device prejoin page.
     *
     * @param Request $request
     * @param string $token
     *
     * @return Response
     */
    public function showPrejoin(Request $request, string $token): Response
    {
        return $this->prejoinHandler->show($token, $request->query('lang'));
    }

    /**
     * Consume a prejoin token and return the BBB join URL.
     *
     * @param Request $request
     * @param string $token
     *
     * @return JsonResponse
     */
    public function joinPrejoin(Request $request, string $token): JsonResponse
    {
        return $this->prejoinHandler->join($token, $request->query('lang'), $request->only(['microphone_enabled', 'camera_enabled']));
    }
}
