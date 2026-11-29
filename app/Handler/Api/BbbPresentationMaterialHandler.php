<?php

namespace App\Handler\Api;

use App\Services\Center\CenterClassroomWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BbbPresentationMaterialHandler
{
    public function __construct(
        private readonly CenterClassroomWorkspaceService $workspaceService
    ) {
    }

    /**
     * Download a material for BigBlueButton preloading.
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
        return $this->workspaceService->downloadBbbPresentationMaterial(
            $sessionId,
            $materialId,
            $extension
        );
    }
}
