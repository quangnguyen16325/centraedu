<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\HocVienLearningContentApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class HocVienLearningContentController extends ApiController
{
    public function __construct(
        private readonly HocVienLearningContentApiHandler $handler
    ) {
    }

    /**
     * Issue a scoped document preview launch ticket.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function previewIssue(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->handler->previewIssue($request, $classId, $contentKey);
    }

    /**
     * Serve the document WebView bootstrap.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function previewBootstrap(Request $request): Response
    {
        return $this->handler->previewBootstrap($request);
    }

    /**
     * Exchange the document launch ticket.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function previewConsume(Request $request): RedirectResponse
    {
        return $this->handler->previewConsume($request);
    }

    /**
     * Render the authorized read-only document.
     *
     * @param Request $request
     *
     * @return Response|StreamedResponse
     */
    public function previewView(Request $request): Response|StreamedResponse
    {
        return $this->handler->previewView($request);
    }

    /**
     * Record an authorized playback checkpoint.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function playback(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->handler->playback($request, $classId, $contentKey);
    }

    /**
     * Open an authorized class content file.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse|RedirectResponse|BinaryFileResponse|Response|StreamedResponse
     */
    public function file(Request $request, int $classId, string $contentKey): JsonResponse|RedirectResponse|BinaryFileResponse|Response|StreamedResponse
    {
        return $this->handler->file($request, $classId, $contentKey);
    }

    /**
     * Get class lessons.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function lessons(Request $request, int $classId): JsonResponse
    {
        return $this->handler->lessons($request, $classId);
    }

    /**
     * Get one class lesson.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function lesson(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->handler->lesson($request, $classId, $contentKey);
    }

    /**
     * Complete one class lesson.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function completeLesson(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->handler->completeLesson($request, $classId, $contentKey);
    }

    /**
     * Get class materials.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function materials(Request $request, int $classId): JsonResponse
    {
        return $this->handler->materials($request, $classId);
    }

    /**
     * Get one class material.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function material(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->handler->material($request, $classId, $contentKey);
    }

    /**
     * Get material download metadata.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function materialDownload(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->handler->materialDownload($request, $classId, $contentKey);
    }

    /**
     * Get public asset preview metadata.
     *
     * @param Request $request
     * @param int $assetId
     *
     * @return JsonResponse
     */
    public function assetPreview(Request $request, int $assetId): JsonResponse
    {
        return $this->handler->assetPreview($request, $assetId);
    }
}
