<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\HomeworkWebviewHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HomeworkWebviewController extends ApiController
{
    public function __construct(private readonly HomeworkWebviewHandler $handler)
    {
    }

    /**
     * Return a short-lived WebView launch contract.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function issue(Request $request, int $id): JsonResponse
    {
        return $this->success($this->handler->issue($request, $id))->header('Cache-Control', 'private, no-store');
    }

    /**
     * Serve the same-origin native WebView bootstrap page.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function bootstrap(Request $request): Response
    {
        return $this->handler->bootstrap($request);
    }

    /**
     * Exchange a single-use ticket for a student session and redirect.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function consume(Request $request): RedirectResponse
    {
        return $this->handler->consume($request);
    }
}
