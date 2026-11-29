<?php

namespace App\Controller\Api;

use App\Controller\Controller;
use App\Handler\Api\BbbPresentationMaterialHandler;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BbbPresentationMaterialController extends Controller
{
    public function __construct(
        private readonly BbbPresentationMaterialHandler $handler
    ) {
    }

    /**
     * Download a signed BigBlueButton presentation material.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param string $extension
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function download(
        int $sessionId,
        int $materialId,
        string $extension
    ): StreamedResponse|RedirectResponse {
        return $this->handler->download($sessionId, $materialId, $extension);
    }
}
