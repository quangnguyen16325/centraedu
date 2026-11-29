<?php

namespace App\Handler\Center;

use App\Constants\CenterClassroomWorkspaceConstants;
use App\Services\Center\CenterClassroomWorkspaceService;
use App\Validators\Request\CenterClassroomWorkspaceValidator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterClassroomWorkspaceHandler
{
    public function __construct(
        private readonly CenterClassroomWorkspaceService $service,
        private readonly CenterClassroomWorkspaceValidator $validator
    ) {
    }

    /**
     * Get workspace bootstrap data.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function getWorkspace(int $sessionId, Request $request): array
    {
        return $this->service->getWorkspace($sessionId, $this->actor($request));
    }

    /**
     * Get workspace-material sessions for the admin configuration page.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getClassSessionsForAdmin(int $classId): array
    {
        $key = session('emailtrungtam') ?? session('emailadmin');

        if (!$key) {
            throw new AuthorizationException('Phiên đăng nhập không hợp lệ.');
        }

        return $this->service->getClassSessions($classId, [
            'role' => CenterClassroomWorkspaceConstants::ROLE_ADMIN,
            'key' => (string)$key,
        ]);
    }

    /**
     * Get display-ready workspace session select options.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getClassSessionSelectOptionsForAdmin(int $classId): array
    {
        return array_map(static function (object $session): array {
            $startTime = substr((string)$session->gio_bat_dau, 0, 5);
            $endTime = substr((string)$session->gio_ket_thuc, 0, 5);
            $title = $session->title ?: 'Buổi học #' . $session->id;
            $label = $session->ngay_hoc . ' · ' . $startTime . ' - ' . $endTime . ' · ' . $title;

            return [
                'value' => (string)$session->id,
                'label' => $label,
                'title' => $label,
            ];
        }, $this->getClassSessionsForAdmin($classId));
    }

    /**
     * Get resources available for attachment.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function getAvailableSources(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateSources($request);

        return $this->service->getAvailableSources($sessionId, $this->actor($request), trim((string)($data['q'] ?? '')));
    }

    /**
     * Validate and attach an external document link.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function attachExternalLink(int $sessionId, Request $request): array
    {
        return $this->service->attachExternalLink($sessionId, $this->validator->validateExternalLink($request), $this->actor($request));
    }

    /**
     * Prepare the internal whiteboard material.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function prepareWhiteboard(int $sessionId, Request $request): array
    {
        return $this->service->prepareWhiteboard($sessionId, $this->actor($request));
    }

    /**
     * Upload a session material.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function uploadMaterial(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateUpload($request);

        return $this->service->uploadMaterial(
            $sessionId,
            $data['file'],
            (bool)($data['is_primary'] ?? false),
            $this->actor($request)
        );
    }

    /**
     * Attach an existing session material.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function attachMaterial(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateAttach($request);

        return $this->service->attachMaterial(
            $sessionId,
            $data['source_type'],
            (int)$data['source_id'],
            (bool)($data['is_primary'] ?? false),
            $this->actor($request)
        );
    }

    /**
     * Remove an attached material.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param Request $request
     *
     * @return array
     */
    public function removeMaterial(int $sessionId, int $materialId, Request $request): array
    {
        return $this->service->removeMaterial($sessionId, $materialId, $this->actor($request));
    }

    /**
     * Select a primary slide.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function setPrimaryMaterial(int $sessionId, Request $request): array
    {
        $data = $this->validator->validatePrimary($request);

        return $this->service->setPrimaryMaterial(
            $sessionId,
            isset($data['material_id']) ? (int)$data['material_id'] : null,
            $this->actor($request)
        );
    }

    /**
     * Reorder attached materials.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function reorderMaterials(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateOrder($request);

        return $this->service->reorderMaterials(
            $sessionId,
            $data['material_ids'],
            $this->actor($request)
        );
    }

    /**
     * Update synchronized presentation state.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function updatePresentation(int $sessionId, Request $request): array
    {
        $data = $this->validator->validatePresentation($request);

        return $this->service->updatePresentation(
            $sessionId,
            !empty($data['closed']) ? null : ($data['material_id'] ?? null),
            (int)$data['page'],
            $this->actor($request)
        );
    }

    /**
     * Get an annotation snapshot.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param int $page
     * @param Request $request
     *
     * @return array
     */
    public function getAnnotation(
        int $sessionId,
        int $materialId,
        int $page,
        Request $request
    ): array {
        return $this->service->getAnnotation(
            $sessionId,
            $materialId,
            $page,
            $this->actor($request)
        );
    }

    /**
     * Save an annotation snapshot.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function saveAnnotation(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateAnnotation($request);

        return $this->service->saveAnnotation(
            $sessionId,
            (int)$data['material_id'],
            (int)$data['page'],
            $data['snapshot'],
            $this->actor($request)
        );
    }

    /**
     * Save a session note.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function saveNote(int $sessionId, Request $request): array
    {
        $data = $this->validator->validateNote($request);

        return $this->service->saveNote(
            $sessionId,
            $data['scope'],
            (string)($data['content'] ?? ''),
            $this->actor($request)
        );
    }

    /**
     * Update the student annotation permission.
     *
     * @param int $sessionId
     * @param Request $request
     *
     * @return array
     */
    public function updatePermission(int $sessionId, Request $request): array
    {
        $data = $this->validator->validatePermission($request);

        return $this->service->updateStudentAnnotationPermission(
            $sessionId,
            (bool)$data[CenterClassroomWorkspaceConstants::PERMISSION_STUDENT_ANNOTATE],
            $this->actor($request)
        );
    }

    /**
     * Download an authorized session material.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param Request $request
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function downloadMaterial(
        int $sessionId,
        int $materialId,
        Request $request
    ): StreamedResponse|RedirectResponse {
        $response = $this->service->downloadMaterial(
            $sessionId,
            $materialId,
            $this->actor($request)
        );

        if (is_array($response)) {
            if (!empty($response['message'])) {
                return redirect()->back()->with('flash_error', $response['message']);
            }

            return redirect()->away($response['redirect']);
        }

        return $response;
    }

    /**
     * Resolve the authenticated actor from a server-controlled route role.
     *
     * @param Request $request
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    private function actor(Request $request): array
    {
        $role = (string)$request->route('workspace_role');
        $key = match ($role) {
            CenterClassroomWorkspaceConstants::ROLE_ADMIN => session('emailtrungtam')
                ?? session('emailadmin'),
            CenterClassroomWorkspaceConstants::ROLE_TEACHER => session('emailgv')
                ?? session('email'),
            CenterClassroomWorkspaceConstants::ROLE_STUDENT => session('masv'),
            default => null,
        };

        if (!$key) {
            throw new AuthorizationException('Phiên đăng nhập không hợp lệ.');
        }

        return ['role' => $role, 'key' => (string)$key];
    }
}
