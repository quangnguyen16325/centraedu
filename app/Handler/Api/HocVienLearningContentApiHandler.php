<?php

namespace App\Handler\Api;

use App\Constants\HocVienLearningContentConstants;
use App\Entity\AppUser;
use App\Repository\Center\CenterStudentRepository;
use App\Services\Api\HomeworkWebviewService;
use App\Services\Center\CenterOfficePreviewService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use App\Repository\Api\HocVienLearningContentApiRepository;
use App\Repository\Center\CenterClassRepository;
use App\Services\Api\HocVienAssetService;
use App\Services\Api\CloudworksHlsService;
use Illuminate\Http\Response;
use App\Services\Center\StudentCurriculumService;
use App\Services\Center\StudentLearningAccessService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Validators\Request\Api\HocVienLearningContentValidator;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class HocVienLearningContentApiHandler
{
    public function __construct(
        private readonly StudentCurriculumService $curriculumService,
        private readonly HocVienLearningContentApiRepository $repository,
        private readonly CenterClassRepository $classRepository,
        private readonly HocVienLearningContentValidator $validator,
        private readonly HocVienAssetService $assetService,
        private readonly StudentLearningAccessService $accessService,
        private readonly CloudworksHlsService $hlsService,
        private readonly HomeworkWebviewService $previewTickets,
        private readonly CenterStudentRepository $students,
        private readonly CenterOfficePreviewService $officePreview
    ) {
    }

    /**
     * Return a paginated class lesson list.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function lessons(Request $request, int $classId): JsonResponse
    {
        $filters = $this->validator->validateList($request);
        $context = $this->resolveContext($request->user(), $classId);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $items = $this->buildItems(
            $classId,
            $context['items'],
            $context['public_materials']
        )
            ->where('category', HocVienLearningContentConstants::CATEGORY_LESSON)
            ->when(
                !empty($filters['type']),
                fn (Collection $collection) => $collection->where('type', strtolower($filters['type']))
            )
            ->values();

        return $this->success($this->paginate($items, $filters));
    }

    /**
     * Return one class lesson.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function lesson(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->findContentResponse(
            $request->user(),
            $classId,
            $contentKey,
            HocVienLearningContentConstants::CATEGORY_LESSON
        );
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
        $context = $this->resolveContext($request->user(), $classId);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $item = $this->findItem(
            $classId,
            $context['items'],
            $context['public_materials'],
            $contentKey
        );

        if (!$item) {
            return $this->error('Không tìm thấy bài giảng trong lớp học này.', 404);
        }

        if (null === $item['progress_id']) {
            return $this->error('Bài giảng này chưa hỗ trợ ghi nhận tiến độ.', 422);
        }

        if (empty($item['can_complete_manually'])) {
            return $this->error($item['is_locked'] ? 'Bạn cần hoàn thành buổi trước.' : 'Nội dung này chưa cho phép đánh dấu hoàn thành thủ công.', 409);
        }

        $completion = $this->validator->validateCompletion($request);
        $completed = (bool)($completion['completed'] ?? true);
        $this->curriculumService->setLessonCompletion($context['student_code'], $classId, $item['progress_id'], $completed);
        $item['is_completed'] = $completed;

        $summary = $this->curriculumService->getProgressSummary($this->curriculumService->flattenLessons($context['curriculum']), $context['student_code'], $classId);
        $item['progress_summary'] = ['total' => $summary['total'], 'completed' => $summary['done'], 'percent' => $summary['percent']];

        return $this->success($item, $completed ? 'Đã đánh dấu hoàn thành nội dung.' : 'Đã bỏ đánh dấu hoàn thành.');
    }

    /**
     * Return a paginated class material list.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function materials(Request $request, int $classId): JsonResponse
    {
        $filters = $this->validator->validateList($request);
        $context = $this->resolveContext($request->user(), $classId);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $items = $this->buildItems(
            $classId,
            $context['items'],
            $context['public_materials']
        )
            ->where('category', HocVienLearningContentConstants::CATEGORY_MATERIAL)
            ->when(
                !empty($filters['type']),
                fn (Collection $collection) => $collection->where('type', strtolower($filters['type']))
            )
            ->values();

        return $this->success($this->paginate($items, $filters));
    }

    /**
     * Return one class material.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function material(Request $request, int $classId, string $contentKey): JsonResponse
    {
        return $this->findContentResponse(
            $request->user(),
            $classId,
            $contentKey,
            HocVienLearningContentConstants::CATEGORY_MATERIAL
        );
    }

    /**
     * Return authorized material download metadata.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function materialDownload(Request $request, int $classId, string $contentKey): JsonResponse
    {
        $context = $this->resolveContext($request->user(), $classId);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $item = $this->findItem(
            $classId,
            $context['items'],
            $context['public_materials'],
            $contentKey
        );

        if (!$item || HocVienLearningContentConstants::CATEGORY_MATERIAL !== $item['category']) {
            return $this->error('Không tìm thấy tài liệu trong lớp học này.', 404);
        }

        if (empty($item['can_open']) || empty($item['can_download'])) {
            return $this->error('Tài liệu đang khóa hoặc không được phép tải.', 403);
        }

        if (empty($item['content_url']) && empty($item['download_url'])) {
            return $this->error('Tài liệu chưa có tệp để tải xuống.', 422);
        }

        return $this->success([
            'content_key' => $item['content_key'],
            'file_name' => $item['file_name'],
            'extension' => $item['extension'],
            'mime_type' => $item['mime_type'],
            'download_url' => $item['download_url'],
            'preview_url' => $item['preview_url'],
            'url_expires_at' => $item['url_expires_at'],
        ]);
    }

    /**
     * Deliver an expiring file with current enrollment and chapter authorization.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse|RedirectResponse|BinaryFileResponse|Response|StreamedResponse
     */
    public function file(Request $request, int $classId, string $contentKey): JsonResponse|RedirectResponse|BinaryFileResponse|Response|StreamedResponse
    {
        if (!$request->hasValidSignature()) {
            return response()->json(['success' => false, 'code' => 'CONTENT_URL_INVALID', 'message' => 'Link đã hết hạn hoặc không hợp lệ. Vui lòng tải lại nội dung.'], 403);
        }

        $context = $this->resolveContext($request->user(), $classId);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $item = $this->findItem($classId, $context['items'], $context['public_materials'], $contentKey);

        if (!$item) {
            return $this->error('Không tìm thấy nội dung.', 404);
        }

        if (empty($item['can_open'])) {
            return $this->error('Bạn cần hoàn thành buổi trước.', 403);
        }

        if ('ready' !== $item['file_status']) {
            return $this->error('Tệp chưa sẵn sàng hoặc không còn tồn tại.', 404);
        }

        if ('hls' === $item['renderer']) {
            try {
                return $this->hlsService->playlist(
                    $this->assetService->contentSource($contentKey),
                    $request->query('playlist'),
                    $classId,
                    $contentKey,
                    (int)$request->query('expires')
                );
            } catch (HttpExceptionInterface $exception) {
                return $this->hlsError($exception);
            }
        }

        if ('office' === $item['renderer'] && 'docx' === $item['extension']) {
            return $this->officePreview->previewReadOnlyFile($this->assetService->contentSource($contentKey), $item['file_name'], $item['storage_type']);
        }

        return $this->assetService->deliver($contentKey);
    }

    /**
     * Record server-timed playback checkpoints for a scoped class lesson.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function playback(Request $request, int $classId, string $contentKey): JsonResponse
    {
        $data = $this->validator->validatePlayback($request);
        $context = $this->resolveContext($request->user(), $classId);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $item = $context['items']->firstWhere('content_key', $contentKey);

        if (!$item) {
            return $this->error('Không tìm thấy nội dung.', 404);
        }

        if (!$item['can_open'] || !$item['counts_toward_progress'] || 'ready' !== $item['file_status'] || !in_array($item['renderer'], ['video', 'audio', 'youtube', 'hls'], true)) {
            return $this->error('Nội dung không cho phép cập nhật tiến độ phát.', 403);
        }

        $item = $this->withVerifiedHlsDuration($item);

        if ($item['duration_seconds'] <= 0 || null === $item['progress_id']) {
            return $this->error('Nội dung chưa có thời lượng để kiểm tra hoàn thành.', 422);
        }

        $key = HocVienLearningContentConstants::PLAYBACK_CACHE_PREFIX . hash('sha256', $context['student_code'] . '|' . $classId . '|' . $contentKey . '|' . $item['playback_revision']);
        $result = Cache::lock($key . ':lock', 5)->block(2, function () use ($key, $item, $data, $context, $classId): array {
            $now = now()->getTimestampMs() / 1000;
            $position = min((float)$data['position_seconds'], $item['duration_seconds']);
            $state = Cache::get($key, ['at' => $now, 'position' => 0, 'watched' => 0]);
            $elapsed = max(0, min(HocVienLearningContentConstants::PLAYBACK_MAX_INTERVAL_SECONDS, $now - $state['at']));
            $advance = max(0, $position - $state['position']);

            if ($advance <= $elapsed + 1 && $state['position'] <= $state['watched'] + 1) {
                $state['watched'] = max($state['watched'], min($position, $state['watched'] + $elapsed));
            }
            $state['at'] = $now;
            $state['position'] = $position;
            Cache::put($key, $state, now()->addHours(HocVienLearningContentConstants::PLAYBACK_CACHE_HOURS));
            $completed = !empty($data['ended']) && $position >= $item['duration_seconds'] && $state['watched'] >= $item['duration_seconds'] * HocVienLearningContentConstants::PLAYBACK_COMPLETION_RATIO;

            if ($completed && !$item['is_completed']) {
                $this->curriculumService->setLessonCompletion($context['student_code'], $classId, $item['progress_id'], true);
            }

            return ['content_key' => $item['content_key'], 'watched_seconds' => round($state['watched'], 2), 'duration_seconds' => $item['duration_seconds'], 'is_completed' => $completed || $item['is_completed']];
        });

        return $this->success($result);
    }

    /**
     * Return preview metadata for a public asset.
     *
     * @param Request $request
     * @param int $assetId
     *
     * @return JsonResponse
     */
    public function assetPreview(Request $request, int $assetId): JsonResponse
    {
        if (!$request->user()?->masv) {
            return $this->error('Endpoint này chỉ dành cho học viên.', 403);
        }

        $asset = $this->repository->findPublicDocument($assetId);

        if (!$asset) {
            return $this->error('Không tìm thấy tài liệu công khai.', 404);
        }

        return $this->success($this->assetService->buildPreview($asset));
    }

    /**
     * Issue an origin-bound ticket for one authorized DOCX content item.
     *
     * @param Request $request
     * @param int $classId
     * @param string $contentKey
     *
     * @return JsonResponse
     */
    public function previewIssue(Request $request, int $classId, string $contentKey): JsonResponse
    {
        $this->requirePreviewTransport($request);
        $user = $request->user();
        abort_unless($user instanceof AppUser && $request->bearerToken(), 403);
        $token = $user->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 403);
        $student = $this->students->findHomeworkWebviewStudent((int)$user->id, (int)$token->id);
        abort_unless($student, 403);
        $this->authorizedDocx($student->masv, $classId, $contentKey);
        $origin = $request->getSchemeAndHttpHost();
        $ticket = $this->previewTickets->issue([
            'student_id' => (int)$student->id,
            'student_code' => $student->masv,
            'token_id' => (int)$token->id,
            'class_id' => $classId,
            'content_key' => $contentKey,
            'origin' => $origin,
        ], HocVienLearningContentConstants::DOCX_PREVIEW_TICKET_SCOPE);

        return $this->success([
            'class_id' => $classId,
            'content_key' => $contentKey,
            'renderer' => 'office',
            'preview_mode' => 'webview',
            'can_download' => false,
            'launch' => [
                'url' => $origin . route(HocVienLearningContentConstants::DOCX_PREVIEW_CONSUME_ROUTE, [], false),
                'method' => 'POST',
                'content_type' => 'application/x-www-form-urlencoded',
                'body' => ['ticket' => $ticket['ticket']],
                'expires_at' => $ticket['expires_at'],
                'single_use' => true,
                'bootstrap' => [
                    'url' => $origin . route(HocVienLearningContentConstants::DOCX_PREVIEW_BOOTSTRAP_ROUTE, [], false),
                    'method' => 'GET',
                    'ticket_function' => 'ContentPreviewLaunch',
                ],
            ],
        ])->header('Cache-Control', 'private, no-store');
    }

    /**
     * Serve a same-origin document bootstrap without URL credentials.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function previewBootstrap(Request $request): Response
    {
        $this->requirePreviewTransport($request);
        $nonce = Str::random(32);

        return response()->view('trungtam.hocvien.homework_webview_bootstrap', [
            'nonce' => $nonce,
            'consumeUrl' => route(HocVienLearningContentConstants::DOCX_PREVIEW_CONSUME_ROUTE, [], false),
            'launchFunction' => 'ContentPreviewLaunch',
            'title' => 'Xem tài liệu',
            'status' => 'Đang chuẩn bị mở tài liệu…',
        ], 200, [
            'Cache-Control' => 'private, no-store',
            'Referrer-Policy' => 'same-origin',
            'X-Frame-Options' => 'DENY',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; script-src 'nonce-{$nonce}'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'",
        ]);
    }

    /**
     * Exchange a document ticket for a narrowly scoped preview session.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function previewConsume(Request $request): RedirectResponse
    {
        $this->requirePreviewTransport($request);
        $origin = rtrim($request->getSchemeAndHttpHost(), '/');

        if (!$this->isSameOriginPreviewRequest($request, $origin)) {
            $this->previewReject('PREVIEW_REQUEST_BLOCKED', 403);
        }

        $data = $this->validator->validatePreviewTicket($request);
        $context = $this->previewTickets->consume($data['ticket'], $origin, HocVienLearningContentConstants::DOCX_PREVIEW_TICKET_SCOPE);

        if (!$context) {
            $this->previewReject('PREVIEW_TICKET_INVALID', 410);
        }

        $this->verifiedPreviewStudent($context);
        $this->authorizedDocx($context['student_code'], $context['class_id'], $context['content_key']);
        $context['expires_at'] = now()->addSeconds(HocVienLearningContentConstants::DOCX_PREVIEW_SESSION_SECONDS)->timestamp;
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put(HocVienLearningContentConstants::DOCX_PREVIEW_SESSION_KEY, $context);

        return redirect($origin . route(HocVienLearningContentConstants::DOCX_PREVIEW_VIEW_ROUTE, [], false), 303)
            ->withHeaders(['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer']);
    }

    /**
     * Recheck token and class access before streaming the read-only document.
     *
     * @param Request $request
     *
     * @return Response|StreamedResponse
     */
    public function previewView(Request $request): Response|StreamedResponse
    {
        $this->requirePreviewTransport($request);
        $context = $request->session()->get(HocVienLearningContentConstants::DOCX_PREVIEW_SESSION_KEY);

        if (!is_array($context) || ($context['expires_at'] ?? 0) <= now()->timestamp || ($context['origin'] ?? '') !== $request->getSchemeAndHttpHost()) {
            $this->previewReject('PREVIEW_SESSION_EXPIRED', 410);
        }

        $this->verifiedPreviewStudent($context);
        $item = $this->authorizedDocx($context['student_code'], $context['class_id'], $context['content_key']);

        return $this->officePreview->previewReadOnlyFile($this->assetService->contentSource($item['content_key']), $item['file_name'], $item['storage_type']);
    }

    /**
     * Return a bounded HLS error contract without exposing upstream URLs.
     *
     * @param HttpExceptionInterface $exception
     *
     * @return JsonResponse
     */
    private function hlsError(HttpExceptionInterface $exception): JsonResponse
    {
        $code = preg_match('/^hls_[a-z_]+$/D', $exception->getMessage()) ? strtoupper($exception->getMessage()) : 'HLS_UNAVAILABLE';

        return response()->json([
            'success' => false, 'code' => $code, 'message' => 'Chưa thể phát video. Vui lòng tải lại nội dung hoặc báo giảng viên.',
        ], $exception->getStatusCode(), ['Cache-Control' => 'private, no-store']);
    }

    /**
     * Resolve only an available DOCX from the student's current class curriculum.
     *
     * @param string $studentCode
     * @param int $classId
     * @param string $contentKey
     *
     * @return array
     */
    private function authorizedDocx(string $studentCode, int $classId, string $contentKey): array
    {
        $context = $this->resolveStudentContext($studentCode, $classId);

        if ($context instanceof JsonResponse) {
            $this->previewReject('PREVIEW_ACCESS_DENIED', $context->getStatusCode());
        }

        $item = $this->findItem($classId, $context['items'], $context['public_materials'], $contentKey);

        if (!$item) {
            $this->previewReject('PREVIEW_CONTENT_NOT_FOUND', 404);
        }

        if (empty($item['can_open'])) {
            $this->previewReject('PREVIEW_CONTENT_LOCKED', 403);
        }

        if ('docx' !== $item['extension'] || 'office' !== $item['renderer'] || 'ready' !== $item['file_status']) {
            $this->previewReject('PREVIEW_NOT_AVAILABLE', 422);
        }

        return $item;
    }

    /**
     * Recheck the original account and mobile token without storing a bearer token.
     *
     * @param array $context
     *
     * @return void
     */
    private function verifiedPreviewStudent(array $context): void
    {
        $student = $this->students->findHomeworkWebviewStudent($context['student_id'], $context['token_id']);

        if (!$student || $student->masv !== $context['student_code']) {
            $this->previewReject('PREVIEW_ACCOUNT_UNAVAILABLE', 403);
        }
    }

    /**
     * Return a stable preview failure without exposing document locations.
     *
     * @param string $code
     * @param int $status
     *
     * @throws HttpResponseException
     *
     * @return never
     */
    private function previewReject(string $code, int $status): never
    {
        throw new HttpResponseException(response()->json([
            'success' => false, 'code' => $code, 'message' => 'Không thể mở tài liệu. Vui lòng mở lại từ ứng dụng.',
        ], $status, ['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer']));
    }

    /**
     * Refuse clear-text preview ticket exchange outside local tests.
     *
     * @param Request $request
     *
     * @return void
     */
    private function requirePreviewTransport(Request $request): void
    {
        abort_unless($request->isSecure() || in_array(config('app.env'), ['local', 'testing'], true), 400, 'HTTPS required.');
    }

    /**
     * Require explicit same-origin headers for document preview consumption.
     *
     * @param Request $request
     * @param string $expectedOrigin
     *
     * @return bool
     */
    private function isSameOriginPreviewRequest(Request $request, string $expectedOrigin): bool
    {
        $fetchSite = strtolower(trim((string)$request->header('Sec-Fetch-Site', '')));

        if ('' !== $fetchSite && 'same-origin' !== $fetchSite) {
            return false;
        }

        $requestOrigin = rtrim((string)$request->header('Origin', ''), '/');

        if ('' !== $requestOrigin) {
            return hash_equals($expectedOrigin, $requestOrigin);
        }

        $referer = (string)$request->header('Referer', '');

        if ('' === $referer) {
            return false;
        }

        $parts = parse_url($referer);

        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        $refererOrigin = strtolower((string)$parts['scheme']) . '://' . strtolower((string)$parts['host'])
            . (isset($parts['port']) ? ':' . $parts['port'] : '');

        return hash_equals(strtolower($expectedOrigin), $refererOrigin);
    }

    /**
     * Resolve and authorize a student's class curriculum.
     *
     * @param Authenticatable|null $user
     * @param int $classId
     * @param string|null $studyContentKey
     *
     * @return array|JsonResponse
     */
    private function resolveContext(?Authenticatable $user, int $classId, ?string $studyContentKey = null): array|JsonResponse
    {
        return $this->resolveStudentContext((string)($user->masv ?? ''), $classId, $studyContentKey);
    }

    /**
     * Resolve current curriculum access for a verified student identity.
     *
     * @param string $studentCode
     * @param int $classId
     * @param string|null $studyContentKey
     *
     * @return array|JsonResponse
     */
    private function resolveStudentContext(string $studentCode, int $classId, ?string $studyContentKey = null): array|JsonResponse
    {
        if (!$studentCode) {
            return $this->error('Endpoint này chỉ dành cho học viên.', 403);
        }

        if (!$this->repository->isStudentEnrolled($studentCode, $classId)) {
            return $this->error('Bạn chưa được đăng ký lớp học này.', 403);
        }

        $class = $this->classRepository->findClassProgramContext($classId);

        if (!$class) {
            return $this->error('Không tìm thấy lớp học.', 404);
        }

        $programIds = $this->curriculumService->getClassProgramIds($class);
        $publicMaterials = $this->classRepository
            ->getPublicMaterialsForPrograms($programIds)
            ->concat($this->curriculumService->getClassSubjectMaterials($classId))
            ->unique(fn (object $material): string => (string)($material->file_path ?? $material->id ?? ''))
            ->values();

        $curriculum = $this->curriculumService->getCurriculum($classId);
        $summary = $this->curriculumService->getProgressSummary($this->curriculumService->flattenLessons($curriculum), $studentCode, $classId);
        $items = collect();
        $normalizedByGate = $summary['lessons']->filter(fn ($lesson): bool => !empty($lesson->gate_key))->keyBy('gate_key');

        foreach ($curriculum as $chapter) {
            foreach ($chapter->lessons ?? [] as $lesson) {
                $normalized = !empty($lesson->gate_key) ? $normalizedByGate->get($lesson->gate_key) : null;
                $items->push($this->assetService->buildContentItem($classId, $chapter, $normalized ?? $lesson, $summary['progressIds'], $studyContentKey));
            }
        }

        $items = $this->accessService->apply($items, $this->accessService->rules($class));

        return [
            'items' => $items,
            'student_code' => $studentCode,
            'curriculum' => $curriculum,
            'public_materials' => $publicMaterials,
        ];
    }

    /**
     * Return a content detail response.
     *
     * @param Authenticatable|null $user
     * @param int $classId
     * @param string $contentKey
     * @param string $category
     *
     * @return JsonResponse
     */
    private function findContentResponse(
        ?Authenticatable $user,
        int $classId,
        string $contentKey,
        string $category
    ): JsonResponse {
        $context = $this->resolveContext($user, $classId, $contentKey);

        if ($context instanceof JsonResponse) {
            return $context;
        }

        $item = $this->findItem(
            $classId,
            $context['items'],
            $context['public_materials'],
            $contentKey
        );

        if (!$item || $category !== $item['category']) {
            $label = HocVienLearningContentConstants::CATEGORY_MATERIAL === $category ? 'tài liệu' : 'bài giảng';

            return $this->error("Không tìm thấy {$label} trong lớp học này.", 404);
        }

        return $this->success($this->withVerifiedHlsDuration($item));
    }

    /**
     * Verify one authorized HLS duration before playback or detail delivery.
     *
     * @param array $item
     *
     * @throws HttpResponseException
     *
     * @return array
     */
    private function withVerifiedHlsDuration(array $item): array
    {
        if ('hls' === $item['renderer'] && $item['can_open'] && 'ready' === $item['file_status']) {
            $source = $this->assetService->contentSource($item['content_key']);

            try {
                $item['duration_seconds'] = $this->hlsService->duration($source);
            } catch (HttpExceptionInterface $exception) {
                throw new HttpResponseException($this->hlsError($exception));
            }
            $item['hls']['duration_verified'] = true;
            $item['duration_minutes'] = (int)ceil($item['duration_seconds'] / 60);
            $item['playback_revision'] = hash('sha256', $source . '|' . $item['duration_seconds']);
        }

        return $item;
    }

    /**
     * Build normalized learning content items.
     *
     * @param int $classId
     * @param Collection $curriculum
     * @param Collection $publicMaterials
     *
     * @return Collection
     */
    private function buildItems(
        int $classId,
        Collection $curriculum,
        Collection $publicMaterials
    ): Collection {
        $items = $curriculum->values();

        foreach ($publicMaterials as $material) {
            $library = $this->assetService->buildPublicMaterialItem($classId, $material);
            $items->push($library);
        }

        return $items
            ->unique('content_key')
            ->values();
    }

    /**
     * Find one normalized content item.
     *
     * @param int $classId
     * @param Collection $curriculum
     * @param Collection $publicMaterials
     * @param string $contentKey
     *
     * @return array|null
     */
    private function findItem(
        int $classId,
        Collection $curriculum,
        Collection $publicMaterials,
        string $contentKey
    ): ?array {
        $curriculumMatch = $curriculum->firstWhere('content_key', $contentKey);

        if (is_array($curriculumMatch)) {
            return $curriculumMatch;
        }

        foreach ($publicMaterials as $material) {
            $library = $this->assetService->buildPublicMaterialItem($classId, $material);

            if (($library['content_key'] ?? null) === $contentKey) {
                return $library;
            }
        }

        return null;
    }

    /**
     * Paginate an in-memory content collection.
     *
     * @param Collection $items
     * @param array $filters
     *
     * @return array
     */
    private function paginate(Collection $items, array $filters): array
    {
        $page = (int)($filters['page'] ?? 1);
        $perPage = (int)($filters['per_page'] ?? HocVienLearningContentConstants::DEFAULT_PER_PAGE);
        $total = $items->count();

        return [
            'items' => $items->forPage($page, $perPage)->values(),
            'pagination' => [
                'current_page' => $page,
                'last_page' => max(1, (int)ceil($total / $perPage)),
                'per_page' => $perPage,
                'total' => $total,
            ],
        ];
    }

    /**
     * Build a success response.
     *
     * @param mixed $data
     * @param string $message
     *
     * @return JsonResponse
     */
    private function success(mixed $data, string $message = 'OK'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Build an error response.
     *
     * @param string $message
     * @param int $status
     *
     * @return JsonResponse
     */
    private function error(string $message, int $status): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }
}
