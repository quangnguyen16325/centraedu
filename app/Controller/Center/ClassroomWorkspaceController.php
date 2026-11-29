<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterClassroomWorkspaceHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClassroomWorkspaceController extends Controller
{
    public function __construct(
        private readonly CenterClassroomWorkspaceHandler $handler
    ) {
    }

    /**
     * Return classroom workspace data.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function show(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->getWorkspace($sessionId, $request));
    }

    /**
     * Return attachable classroom resources.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function sources(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->getAvailableSources($sessionId, $request));
    }

    /**
     * Attach a validated external material link.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function externalLink(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->attachExternalLink($sessionId, $request));
    }

    /**
     * Prepare a shared whiteboard for the session.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function whiteboard(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->prepareWhiteboard($sessionId, $request));
    }

    /**
     * Upload a classroom material.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function upload(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->uploadMaterial($sessionId, $request));
    }

    /**
     * Attach an existing classroom resource.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function attach(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->attachMaterial($sessionId, $request));
    }

    /**
     * Remove a classroom material.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function destroy(int $sessionId, int $materialId, Request $request): JsonResponse
    {
        return response()->json($this->handler->removeMaterial($sessionId, $materialId, $request));
    }

    /**
     * Select the primary classroom slide.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function primary(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->setPrimaryMaterial($sessionId, $request));
    }

    /**
     * Reorder classroom materials.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function reorder(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->reorderMaterials($sessionId, $request));
    }

    /**
     * Update presentation state.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function presentation(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->updatePresentation($sessionId, $request));
    }

    /**
     * Return a page annotation snapshot.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param int $page
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function annotation(
        int $sessionId,
        int $materialId,
        int $page,
        Request $request
    ): JsonResponse {
        return response()->json(
            $this->handler->getAnnotation($sessionId, $materialId, $page, $request)
        );
    }

    /**
     * Save a page annotation snapshot.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function saveAnnotation(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->saveAnnotation($sessionId, $request));
    }

    /**
     * Save a classroom note.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function note(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->saveNote($sessionId, $request));
    }

    /**
     * Update student annotation permission.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function permission(int $sessionId, Request $request): JsonResponse
    {
        return response()->json($this->handler->updatePermission($sessionId, $request));
    }

    /**
     * Download an authorized classroom material.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param Request $request
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function download(
        int $sessionId,
        int $materialId,
        Request $request
    ): StreamedResponse|RedirectResponse {
        return $this->handler->downloadMaterial($sessionId, $materialId, $request);
    }
}
