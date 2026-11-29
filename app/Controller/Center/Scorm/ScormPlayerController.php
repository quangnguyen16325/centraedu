<?php

namespace App\Controller\Center\Scorm;

use App\Handler\Center\Scorm\ScormHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScormPlayerController
{
    public function __construct(
        private readonly ScormHandler $handler
    ) {
    }

    /**
     * @param int $id
     *
     * @return View|Factory|Application|RedirectResponse|Redirector
     */
    public function player(int $id): View|Factory|Application|RedirectResponse|Redirector
    {
        return view('trungtam.scorm.player', $this->handler->getPlayerViewData($id));
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function getData(int $id): JsonResponse
    {
        return response()->json($this->handler->getAttemptPayload($id));
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function commit(Request $request, int $id): JsonResponse
    {
        $this->handler->saveProgress($id, $request);

        return response()->json(['ok' => true]);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function terminate(Request $request, int $id): JsonResponse
    {
        $this->handler->terminateSession($id, $request);

        return response()->json(['ok' => true]);
    }

    /**
     * @param int $id
     * @param string $path
     *
     * @return StreamedResponse|Response
     */
    public function content(int $id, string $path = ''): StreamedResponse|Response
    {
        return $this->handler->streamContent($id, $path);
    }
}
