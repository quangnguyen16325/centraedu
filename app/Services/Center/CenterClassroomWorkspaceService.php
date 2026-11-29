<?php

namespace App\Services\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassroomModerationRepository;
use App\Repository\Center\CenterClassroomWorkspaceRepository;
use App\Repository\Center\CenterClassroomWorkspaceStateRepository;
use App\Repository\Center\GvCenterRepository;
use DOMDocument;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class CenterClassroomWorkspaceService
{
    public function __construct(
        private readonly CenterClassroomWorkspaceRepository $repository,
        private readonly CenterClassroomWorkspaceStateRepository $stateRepository,
        private readonly CenterClassroomModerationRepository $moderationRepository,
        private readonly GvCenterRepository $curriculumRepository,
        private readonly DOMDocument $documentPrototype
    ) {
    }

    /**
     * Get the complete workspace bootstrap payload.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function getWorkspace(int $sessionId, array $actor): array
    {
        $this->authorizeSession($sessionId, $actor);
        $materials = $this->serializeMaterials($this->repository->getMaterials($sessionId));
        $presentation = $this->stateRepository->getPresentation($sessionId);
        $personalOwner = $this->personalNoteOwner($actor);
        $personalNote = $this->stateRepository->getNote(
            $sessionId,
            CenterClassroomWorkspaceConstants::NOTE_PERSONAL,
            $personalOwner
        );
        $sharedNote = $this->stateRepository->getNote(
            $sessionId,
            CenterClassroomWorkspaceConstants::NOTE_SHARED,
            CenterClassroomWorkspaceConstants::SHARED_NOTE_OWNER
        );
        $activeMaterialId = (int)($presentation->active_material_id ?? 0);
        $currentPage = (int)($presentation->current_page ?? 1);
        $annotation = $activeMaterialId
            ? $this->stateRepository->getAnnotation($sessionId, $activeMaterialId, $currentPage)
            : null;

        return [
            'session_id' => $sessionId,
            'role' => $actor['role'],
            'can_manage' => $this->canManage($actor),
            'can_annotate' => $this->canAnnotate($sessionId, $actor),
            'materials' => $materials,
            'primary_material_id' => (int)($presentation->primary_material_id ?? 0) ?: null,
            'presentation' => [
                'material_id' => $activeMaterialId ?: (int)($presentation->primary_material_id ?? 0) ?: null,
                'page' => $currentPage,
                'sequence' => (int)($presentation->sequence ?? 0),
            ],
            'annotation' => $this->serializeAnnotation($annotation),
            'notes' => [
                'personal' => $this->serializeNote($personalNote),
                'shared' => $this->serializeNote($sharedNote),
            ],
        ];
    }

    /**
     * Get workspace-material sessions available on a class configuration page.
     *
     * @param int $classId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function getClassSessions(int $classId, array $actor): array
    {
        if (CenterClassroomWorkspaceConstants::ROLE_ADMIN !== $actor['role']) {
            throw new AuthorizationException('Bạn không có quyền quản lý lớp học này.');
        }

        return $this->repository->getClassSessions($classId)->all();
    }

    /**
     * Get signed presentation documents for a BBB meeting.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function getBbbPresentationDocuments(int $sessionId): array
    {
        $primaryMaterialId = (int)($this->stateRepository->getPresentation($sessionId)?->primary_material_id ?? 0);
        $materials = $this->repository->getMaterials($sessionId)
            ->filter(fn (object $material): bool => $this->isBbbPresentationMaterial($material)
                && $this->hasAvailableMaterialFile($material))
            ->sortBy(function (object $material) use ($primaryMaterialId): array {
                return [
                    (int)$material->id === $primaryMaterialId ? 0 : 1,
                    (int)$material->sort_order,
                    (int)$material->id,
                ];
            })
            ->values();

        return $materials->map(function (object $material, int $index) use ($sessionId): array {
            $filename = $this->bbbPresentationFilename($material);
            $path = (string)$material->file_path;
            $isCurrent = 0 === $index;

            if (filter_var($path, FILTER_VALIDATE_URL)) {
                $host = strtolower((string)parse_url($path, PHP_URL_HOST));

                if ('' !== $host && !in_array($host, ['localhost', '127.0.0.1', '::1', '0.0.0.0'], true)) {
                    return [
                        'url' => $path,
                        'filename' => $filename,
                        'current' => $isCurrent,
                    ];
                }
            }

            $content = $this->getMaterialFileContent($material);

            if (null !== $content) {
                return [
                    'name' => $filename,
                    'filename' => $filename,
                    'current' => $isCurrent,
                    'base64' => base64_encode($content),
                ];
            }

            return [
                'url' => URL::temporarySignedRoute(
                    'api.internal.bbb.materials.download',
                    now()->addHour(),
                    [
                        'sessionId' => $sessionId,
                        'materialId' => $material->id,
                        'extension' => $this->bbbPresentationExtension($material),
                    ]
                ),
                'filename' => $filename,
                'current' => $isCurrent,
            ];
        })->all();
    }

    /**
     * Download a presentation document for BigBlueButton.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param string $extension
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function downloadBbbPresentationMaterial(
        int $sessionId,
        int $materialId,
        string $extension
    ): StreamedResponse|RedirectResponse {
        $material = $this->requireMaterial($sessionId, $materialId);

        if (!$this->isBbbPresentationMaterial($material)
            || $this->bbbPresentationExtension($material) !== strtolower($extension)) {
            throw new RuntimeException('Tài liệu không thể trình chiếu trong BigBlueButton.');
        }

        $path = (string)$material->file_path;

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return redirect()->away($path);
        }

        if (Storage::exists($path)) {
            return Storage::download($path, $this->bbbPresentationFilename($material));
        }

        $publicPath = ltrim(str_replace(['storage/', '/storage/'], '', $path), '/');

        if (Storage::disk('public')->exists($publicPath)) {
            return Storage::disk('public')->download($publicPath, $this->bbbPresentationFilename($material));
        }

        throw new RuntimeException('Tài liệu không còn tồn tại trên hệ thống.');
    }

    /**
     * Get resources that can be attached to a session.
     *
     * @param int $sessionId
     * @param array $actor
     * @param string $query
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function getAvailableSources(int $sessionId, array $actor, string $query = ''): array
    {
        $session = $this->authorizeManager($sessionId, $actor);
        $sources = $this->repository->getAvailableSources($session);
        $sources['library_documents'] = $this->repository->searchLibraryDocuments($actor, $query);
        $sources['documents'] = $this->curriculumRepository->getCurriculumMaterialsForSession($session)
            ->map(static fn (object $material): object => (object)[
                'id' => $material->id,
                'name' => $material->ten,
                'type' => $material->loai,
                'file_name' => $material->file_name,
            ]);

        return $sources;
    }

    /**
     * Prepare the internal whiteboard material for a session.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function prepareWhiteboard(int $sessionId, array $actor): array
    {
        $this->authorizeManager($sessionId, $actor);
        $this->repository->ensureWhiteboardMaterial($sessionId, $actor['key']);

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Upload and attach a private session material.
     *
     * @param int $sessionId
     * @param UploadedFile $file
     * @param bool $isPrimary
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function uploadMaterial(
        int $sessionId,
        UploadedFile $file,
        bool $isPrimary,
        array $actor
    ): array {
        $session = $this->authorizeManager($sessionId, $actor);
        $extension = strtolower($file->getClientOriginalExtension());
        $materialType = $this->materialTypeFromExtension($extension);

        if ($isPrimary) {
            $this->assertPresentationMaterial($materialType);
        }

        $storedName = Str::uuid() . '.' . $extension;
        $path = $file->storeAs('classroom-materials/' . $sessionId, $storedName);

        if (!$path) {
            throw new RuntimeException('Không thể lưu tài liệu phòng học.');
        }

        try {
            $materialId = $this->repository->createUploadedMaterial([
                'ten' => $file->getClientOriginalName(),
                'loai' => $this->documentType($extension),
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize() ?: 0,
                'monhoc_id' => $session->id_hocphan,
                'program_id' => $session->program_id,
                'uploaded_by' => $actor['key'],
                'is_public' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ], [
                'online_session_id' => $sessionId,
                'source_type' => CenterClassroomWorkspaceConstants::SOURCE_UPLOAD,
                'display_name' => $file->getClientOriginalName(),
                'material_type' => $materialType,
                'assigned_by' => $actor['key'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (Throwable $exception) {
            Storage::delete($path);

            throw $exception;
        }

        if ($isPrimary) {
            $this->stateRepository->setPrimaryMaterial($sessionId, $materialId);
        }

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Attach an existing resource to a session.
     *
     * @param int $sessionId
     * @param string $sourceType
     * @param int $sourceId
     * @param bool $isPrimary
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function attachMaterial(
        int $sessionId,
        string $sourceType,
        int $sourceId,
        bool $isPrimary,
        array $actor
    ): array {
        $session = $this->authorizeManager($sessionId, $actor);
        $allowedDocumentIds = CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT === $sourceType
            ? $this->curriculumRepository->getCurriculumMaterialsForSession($session)->pluck('id')->map(static fn ($id): int => (int)$id)->all()
            : [];
        $source = $this->repository->findAvailableSource($session, $sourceType, $sourceId, $allowedDocumentIds);
        $isLibraryLink = false;

        if (!$source && CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT === $sourceType) {
            $source = $this->repository->findLibraryDocument($actor, $sourceId);
            $isLibraryLink = $source && filter_var($source->file_path, FILTER_VALIDATE_URL);
        }

        if (!$source) {
            throw new AuthorizationException('Tài liệu không thuộc lớp học này.');
        }

        $materialType = $isLibraryLink ? CenterClassroomWorkspaceConstants::MATERIAL_LINK : $this->materialTypeFromFilename((string)($source->file_name ?? $source->name));
        $materialId = $this->repository->attachMaterial([
            'online_session_id' => $sessionId,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'display_name' => $source->name,
            'material_type' => $materialType,
            'assigned_by' => $actor['key'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($isPrimary) {
            $this->assertPresentationMaterial($materialType);
            $this->stateRepository->setPrimaryMaterial($sessionId, $materialId);
        }

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Attach an external link without fetching it or changing the class curriculum.
     *
     * @param int $sessionId
     * @param array $data
     * @param array $actor
     *
     * @return array
     */
    public function attachExternalLink(int $sessionId, array $data, array $actor): array
    {
        $session = $this->authorizeManager($sessionId, $actor);
        $this->repository->createUploadedMaterial([
            'ten' => $data['name'],
            'loai' => CenterClassroomWorkspaceConstants::DOCUMENT_TYPE_OTHER,
            'file_path' => $data['url'],
            'file_name' => $data['name'],
            'file_size' => 0,
            'monhoc_id' => $session->id_hocphan,
            'uploaded_by' => $actor['key'],
            'is_public' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ], [
            'online_session_id' => $sessionId,
            'source_type' => CenterClassroomWorkspaceConstants::SOURCE_UPLOAD,
            'display_name' => $data['name'],
            'material_type' => CenterClassroomWorkspaceConstants::MATERIAL_LINK,
            'assigned_by' => $actor['key'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Remove an attached session material.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function removeMaterial(int $sessionId, int $materialId, array $actor): array
    {
        $this->authorizeManager($sessionId, $actor);
        $material = $this->requireMaterial($sessionId, $materialId);
        $this->stateRepository->removeMaterial($sessionId, $materialId);

        if (CenterClassroomWorkspaceConstants::SOURCE_UPLOAD === $material->source_type) {
            if (CenterClassroomWorkspaceConstants::MATERIAL_LINK !== $material->material_type && Storage::exists($material->file_path)) {
                Storage::delete($material->file_path);
            }

            $this->repository->deleteUploadedDocument((int)$material->source_id);
        }

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Select the primary session slide.
     *
     * @param int $sessionId
     * @param int|null $materialId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function setPrimaryMaterial(int $sessionId, ?int $materialId, array $actor): array
    {
        $this->authorizeManager($sessionId, $actor);

        if ($materialId) {
            $material = $this->requireMaterial($sessionId, $materialId);
            $this->assertPresentationMaterial($material->material_type);
        }

        $this->stateRepository->setPrimaryMaterial($sessionId, $materialId);

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Reorder session materials.
     *
     * @param int $sessionId
     * @param array $materialIds
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function reorderMaterials(int $sessionId, array $materialIds, array $actor): array
    {
        $this->authorizeManager($sessionId, $actor);
        $this->repository->reorderMaterials($sessionId, $materialIds);

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Update the synchronized presentation state.
     *
     * @param int $sessionId
     * @param int|null $materialId
     * @param int $page
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function updatePresentation(
        int $sessionId,
        ?int $materialId,
        int $page,
        array $actor
    ): array {
        $this->authorizeManager($sessionId, $actor);

        if ($materialId) {
            $material = $this->requireMaterial($sessionId, $materialId);
            $this->assertPresentationMaterial($material->material_type);
        }

        $presentation = $this->stateRepository->updatePresentation($sessionId, $materialId, $page);

        return [
            'material_id' => $presentation->active_material_id ? (int)$presentation->active_material_id : null,
            'page' => (int)$presentation->current_page,
            'sequence' => (int)$presentation->sequence,
        ];
    }

    /**
     * Get one annotation snapshot.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param int $page
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function getAnnotation(int $sessionId, int $materialId, int $page, array $actor): array
    {
        $this->authorizeSession($sessionId, $actor);
        $this->requireMaterial($sessionId, $materialId);

        return $this->serializeAnnotation($this->stateRepository->getAnnotation($sessionId, $materialId, $page));
    }

    /**
     * Save one annotation snapshot.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param int $page
     * @param array $snapshot
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function saveAnnotation(
        int $sessionId,
        int $materialId,
        int $page,
        array $snapshot,
        array $actor
    ): array {
        $this->authorizeSession($sessionId, $actor);

        if (!$this->canAnnotate($sessionId, $actor)) {
            throw new AuthorizationException('Học viên chưa được cấp quyền ghi chú trên slide.');
        }

        $this->requireMaterial($sessionId, $materialId);
        $annotation = $this->stateRepository->saveAnnotation(
            $sessionId,
            $materialId,
            $page,
            json_encode($snapshot, JSON_UNESCAPED_UNICODE),
            $actor['key']
        );

        return $this->serializeAnnotation($annotation);
    }

    /**
     * Save a personal or shared note.
     *
     * @param int $sessionId
     * @param string $scope
     * @param string $content
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function saveNote(int $sessionId, string $scope, string $content, array $actor): array
    {
        $this->authorizeSession($sessionId, $actor);

        if (CenterClassroomWorkspaceConstants::NOTE_SHARED === $scope && !$this->canManage($actor)) {
            throw new AuthorizationException('Chỉ giảng viên được sửa ghi chú chung.');
        }

        $ownerKey = CenterClassroomWorkspaceConstants::NOTE_SHARED === $scope
            ? CenterClassroomWorkspaceConstants::SHARED_NOTE_OWNER
            : $this->personalNoteOwner($actor);
        $note = $this->stateRepository->saveNote(
            $sessionId,
            $scope,
            $ownerKey,
            $this->sanitizeRichText($content)
        );

        return $this->serializeNote($note);
    }

    /**
     * Update the class-level student annotation permission.
     *
     * @param int $sessionId
     * @param bool $allowed
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function updateStudentAnnotationPermission(int $sessionId, bool $allowed, array $actor): array
    {
        $session = $this->authorizeManager($sessionId, $actor);
        $this->stateRepository->updateStudentAnnotationPermission($session->center_lhp_id, $allowed);

        return $this->getWorkspace($sessionId, $actor);
    }

    /**
     * Build an authorized material download response.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return StreamedResponse|array
     */
    public function downloadMaterial(int $sessionId, int $materialId, array $actor): StreamedResponse|array
    {
        $this->authorizeSession($sessionId, $actor);
        $material = $this->requireMaterial($sessionId, $materialId);
        $path = (string)$material->file_path;

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return ['redirect' => $path];
        }

        if (Storage::exists($path)) {
            return Storage::download($path, $material->file_name ?: $material->display_name);
        }

        $publicPath = ltrim(str_replace(['storage/', '/storage/'], '', $path), '/');

        if (Storage::disk('public')->exists($publicPath)) {
            return Storage::disk('public')->download(
                $publicPath,
                $material->file_name ?: $material->display_name
            );
        }

        return [
            'message' => 'Tệp tài liệu không còn tồn tại trên hệ thống. Vui lòng chọn tệp khác hoặc xóa liên kết cũ.',
        ];
    }

    /**
     * Authorize an actor for an online session.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return object
     */
    private function authorizeSession(int $sessionId, array $actor): object
    {
        $session = $this->repository->findSessionContext($sessionId);

        if (!$session) {
            throw new AuthorizationException('Buổi học không tồn tại.');
        }

        $platform = trim((string)($session->meeting_platform ?? ''));

        if ('' === $platform) {
            $platform = trim((string)($session->room_type ?? ''));
        }

        if ('' === $platform) {
            $platform = MeetingPlatformConstants::EXTERNAL;
        }

        if (!in_array($platform, MeetingPlatformConstants::SUPPORTED_ONLINE_PLATFORMS, true)) {
            throw new AuthorizationException('Workspace chỉ hỗ trợ buổi học trực tuyến.');
        }

        if (CenterClassroomWorkspaceConstants::ROLE_ADMIN === $actor['role']) {
            return $session;
        }

        if (CenterClassroomWorkspaceConstants::ROLE_TEACHER === $actor['role']
            && $this->repository->teacherCanAccess($session, $actor['key'])) {
            return $session;
        }

        if (CenterClassroomWorkspaceConstants::ROLE_STUDENT === $actor['role']
            && $this->repository->studentCanAccess($session->center_lhp_id, $actor['key'])) {
            return $session;
        }

        throw new AuthorizationException('Bạn không có quyền truy cập buổi học này.');
    }

    /**
     * Authorize a session manager.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @throws AuthorizationException
     *
     * @return object
     */
    private function authorizeManager(int $sessionId, array $actor): object
    {
        $session = $this->authorizeSession($sessionId, $actor);

        if (!$this->canManage($actor)) {
            throw new AuthorizationException('Bạn không có quyền quản lý tài liệu buổi học.');
        }

        return $session;
    }

    /**
     * Check whether an actor can manage a session.
     *
     * @param array $actor
     *
     * @return bool
     */
    private function canManage(array $actor): bool
    {
        return in_array($actor['role'], [
            CenterClassroomWorkspaceConstants::ROLE_ADMIN,
            CenterClassroomWorkspaceConstants::ROLE_TEACHER,
        ], true);
    }

    /**
     * Check whether an actor can annotate the current session.
     *
     * @param int $sessionId
     * @param array $actor
     *
     * @return bool
     */
    private function canAnnotate(int $sessionId, array $actor): bool
    {
        if ($this->canManage($actor)) {
            return true;
        }

        $state = $this->moderationRepository->getOrCreateParticipantState($sessionId, $actor['key']);

        return !(bool)$state->annotation_blocked;
    }

    /**
     * Require a material attached to a session.
     *
     * @param int $sessionId
     * @param int $materialId
     *
     * @return object
     */
    private function requireMaterial(int $sessionId, int $materialId): object
    {
        $material = $this->repository->findMaterial($sessionId, $materialId);

        if (!$material) {
            throw new RuntimeException('Tài liệu không thuộc buổi học này.');
        }

        return $material;
    }

    /**
     * Check whether a material can be presented by BigBlueButton.
     *
     * @param object $material
     *
     * @return bool
     */
    private function isBbbPresentationMaterial(object $material): bool
    {
        if (empty($material->file_path) || CenterClassroomWorkspaceConstants::MATERIAL_LINK === $material->material_type) {
            return false;
        }

        return in_array(
            $this->bbbPresentationExtension($material),
            BbbConstants::PRESENTATION_DOCUMENT_TYPES,
            true
        );
    }

    /**
     * Resolve the BigBlueButton presentation file extension.
     *
     * @param object $material
     *
     * @return string
     */
    private function bbbPresentationExtension(object $material): string
    {
        return strtolower(pathinfo($this->bbbPresentationFilename($material), PATHINFO_EXTENSION));
    }

    /**
     * Check whether a material file is available for BigBlueButton.
     *
     * @param object $material
     *
     * @return bool
     */
    private function hasAvailableMaterialFile(object $material): bool
    {
        $path = (string)$material->file_path;

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return true;
        }

        if (Storage::exists($path)) {
            return true;
        }

        $publicPath = ltrim(str_replace(['storage/', '/storage/'], '', $path), '/');

        return Storage::disk('public')->exists($publicPath);
    }

    /**
     * Read raw file contents of a presentation material.
     *
     * @param object $material
     *
     * @return string|null
     */
    private function getMaterialFileContent(object $material): ?string
    {
        $path = (string)$material->file_path;

        if (Storage::exists($path)) {
            return Storage::get($path);
        }

        $publicPath = ltrim(str_replace(['storage/', '/storage/'], '', $path), '/');

        if (Storage::disk('public')->exists($publicPath)) {
            return Storage::disk('public')->get($publicPath);
        }

        if (file_exists($path) && is_file($path) && is_readable($path)) {
            return file_get_contents($path);
        }

        return null;
    }

    /**
     * Resolve a safe BBB presentation filename.
     *
     * @param object $material
     *
     * @return string
     */
    private function bbbPresentationFilename(object $material): string
    {
        $filename = basename((string)($material->file_name ?: $material->file_path));

        return preg_replace('/[\r\n\x00]/', '', $filename) ?: 'presentation.pdf';
    }

    /**
     * Serialize mapped materials for API clients.
     *
     * @param iterable $materials
     *
     * @return array
     */
    private function serializeMaterials(iterable $materials): array
    {
        return collect($materials)->map(function (object $material): array {
            return [
                'id' => (int)$material->id,
                'source_type' => $material->source_type,
                'source_id' => (int)$material->source_id,
                'name' => $material->display_name,
                'file_name' => $material->file_name,
                'type' => $material->material_type,
                'size' => (int)($material->file_size ?? 0),
            ];
        })->values()->all();
    }

    /**
     * Serialize an annotation record.
     *
     * @param object|null $annotation
     *
     * @return array
     */
    private function serializeAnnotation(?object $annotation): array
    {
        return [
            'snapshot' => $annotation ? (json_decode($annotation->snapshot ?: '[]', true) ?: []) : [],
            'revision' => (int)($annotation->revision ?? 0),
        ];
    }

    /**
     * Serialize a note record.
     *
     * @param object|null $note
     *
     * @return array
     */
    private function serializeNote(?object $note): array
    {
        return [
            'content' => (string)($note->content ?? ''),
            'revision' => (int)($note->revision ?? 0),
        ];
    }

    /**
     * Resolve a stable personal note owner key.
     *
     * @param array $actor
     *
     * @return string
     */
    private function personalNoteOwner(array $actor): string
    {
        return $actor['role'] . ':' . strtolower($actor['key']);
    }

    /**
     * Resolve material type from a file name.
     *
     * @param string $filename
     *
     * @return string
     */
    private function materialTypeFromFilename(string $filename): string
    {
        return $this->materialTypeFromExtension(strtolower(pathinfo($filename, PATHINFO_EXTENSION)));
    }

    /**
     * Resolve material type from a file extension.
     *
     * @param string $extension
     *
     * @return string
     */
    private function materialTypeFromExtension(string $extension): string
    {
        return CenterClassroomWorkspaceConstants::MATERIAL_TYPES_BY_EXTENSION[$extension]
            ?? CenterClassroomWorkspaceConstants::MATERIAL_FILE;
    }

    /**
     * Resolve document storage type from a file extension.
     *
     * @param string $extension
     *
     * @return string
     */
    private function documentType(string $extension): string
    {
        return CenterClassroomWorkspaceConstants::DOCUMENT_TYPES_BY_EXTENSION[$extension]
            ?? CenterClassroomWorkspaceConstants::DOCUMENT_TYPE_OTHER;
    }

    /**
     * Require a supported presentation material.
     *
     * @param string $materialType
     *
     * @return void
     */
    private function assertPresentationMaterial(string $materialType): void
    {
        if (!in_array($materialType, CenterClassroomWorkspaceConstants::PRESENTATION_TYPES, true)) {
            throw new RuntimeException('Nội dung này không thể dùng để trình chiếu.');
        }
    }

    /**
     * Sanitize the minimal rich text supported by classroom notes.
     *
     * @param string $content
     *
     * @return string
     */
    private function sanitizeRichText(string $content): string
    {
        if ('' === trim($content)) {
            return '';
        }

        $document = clone $this->documentPrototype;
        libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="utf-8" ?><div>' . $content . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        $nodes = iterator_to_array($document->getElementsByTagName('*'));

        foreach ($nodes as $node) {
            while ($node->attributes && $node->attributes->length) {
                $node->removeAttributeNode($node->attributes->item(0));
            }

            if (!in_array(strtolower($node->nodeName), CenterClassroomWorkspaceConstants::NOTE_ALLOWED_TAGS, true)) {
                $node->parentNode?->replaceChild($document->createTextNode($node->textContent), $node);
            }
        }

        $root = $document->getElementsByTagName('div')->item(0);

        if (!$root) {
            return strip_tags($content);
        }

        $result = '';

        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return $result;
    }
}
