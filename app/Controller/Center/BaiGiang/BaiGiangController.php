<?php

namespace App\Controller\Center\BaiGiang;

use App\Handler\Center\BaiGiang\BaiGiangHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class BaiGiangController
{
    public function __construct(
        private readonly BaiGiangHandler $handler
    ) {
    }

    /**
     * @param Request $request
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function index(Request $request): View|Application|Factory|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $loai = $request->input('loai');
        $redirectMap = [
            'video' => '/admincp/center/video-library',
            'audio' => '/admincp/center/audio-library',
            'scorm' => '/admincp/center/scorm-library',
            'xapi' => '/admincp/center/xapi-library',
        ];

        if (isset($redirectMap[$loai])) {
            return redirect($redirectMap[$loai]);
        }

        if (!$loai) {
            return redirect('/admincp/center/video-library');
        }

        try {
            $filters = [
                'loai' => $request->input('loai'),
                'search' => $request->input('search'),
                'monhoc_id' => $request->input('monhoc_id'),
                'is_active' => $request->input('is_active', ''),
                'sort' => $request->input('sort', 'created_at'),
                'dir' => $request->input('dir', 'desc'),
                'storage_type' => $request->input('storage_type'),
                'category_id' => $request->input('category_id'),
            ];
            $viewData = $this->handler->getIndexViewData($filters, (int)$request->input('per_page', 20));

            return view('trungtam.baigiang.index', $viewData);
        } catch (Exception $e) {
            return redirect('/admincp/center')
                ->with('flash_message', 'Lỗi trang bài giảng: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }
    }

    /**
     * Show the video library list.
     *
     * @param Request $request
     *
     * @return View|Application|Factory|Redirector|RedirectResponse|JsonResponse
     */
    public function videoLibrary(Request $request): View|Application|Factory|Redirector|RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $data = $this->handler->getVideoLibraryViewData($request->except('ajax'));

            if ($request->ajax() || $request->boolean('ajax')) {
                return response()->json([
                    'html' => view('trungtam.baigiang.partials.video_library_results', $data)->render(),
                ]);
            }

            return view('trungtam.baigiang.video_library', $data);
        } catch (Exception $e) {
            return redirect('/admincp/center')
                ->with('flash_message', 'Lỗi Video Library: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }
    }

    /**
     * Repair a bounded page of missing video durations.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function repairVideoDurations(Request $request): JsonResponse
    {
        return response()->json($this->handler->repairVideoDurations($request));
    }

    /**
     * Save a duration detected by the video library browser player.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function saveDetectedVideoDuration(Request $request, int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $this->handler->saveDetectedDuration($id, $request);

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     *
     * @return View|Application|Factory|Redirector|RedirectResponse
     */
    public function audioLibrary(Request $request): View|Application|Factory|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $filters = [
                'loai' => 'audio',
                'search' => $request->input('search'),
                'monhoc_id' => $request->input('monhoc_id'),
                'is_active' => $request->input('is_active', ''),
                'sort' => $request->input('sort', 'created_at'),
                'dir' => $request->input('dir', 'desc'),
                'category_id' => $request->input('category_id'),
            ];

            $perPage = (int)$request->input('per_page', 20);
            $lectures = $this->handler->getPaginated($filters, $perPage);
            $subjects = $this->handler->getSubjects();
            $allCategories = $this->handler->getLibraryCategories('audio');

            return view('trungtam.baigiang.audio_library', compact(
                'lectures',
                'subjects',
                'filters',
                'allCategories'
            ));
        } catch (Exception $e) {
            return redirect('/admincp/center')
                ->with('flash_message', 'Lỗi Audio Library: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }
    }

    /**
     * @param Request $request
     *
     * @return View|Application|Factory|Redirector|RedirectResponse
     */
    public function scormLibrary(Request $request): View|Application|Factory|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $filters = [
                'loai' => 'scorm',
                'search' => $request->input('search'),
                'monhoc_id' => $request->input('monhoc_id'),
                'is_active' => $request->input('is_active', ''),
                'sort' => $request->input('sort', 'created_at'),
                'dir' => $request->input('dir', 'desc'),
                'category_id' => $request->input('category_id'),
            ];

            $perPage = (int)$request->input('per_page', 20);
            $lectures = $this->handler->getPaginated($filters, $perPage);
            $subjects = $this->handler->getSubjects();
            $allCategories = $this->handler->getLibraryCategories('scorm');

            return view('trungtam.baigiang.scorm_library', compact(
                'lectures',
                'subjects',
                'filters',
                'allCategories'
            ));
        } catch (Exception $e) {
            return redirect('/admincp/center')
                ->with('flash_message', 'Lỗi SCORM Library: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }
    }

    /**
     * @param Request $request
     *
     * @return View|Application|Factory|Redirector|RedirectResponse
     */
    public function xapiLibrary(Request $request): View|Application|Factory|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $filters = [
                'loai' => 'xapi',
                'search' => $request->input('search'),
                'monhoc_id' => $request->input('monhoc_id'),
                'is_active' => $request->input('is_active', ''),
                'sort' => $request->input('sort', 'created_at'),
                'dir' => $request->input('dir', 'desc'),
                'category_id' => $request->input('category_id'),
            ];

            $perPage = (int)$request->input('per_page', 20);
            $lectures = $this->handler->getPaginated($filters, $perPage);
            $subjects = $this->handler->getSubjects();
            $allCategories = $this->handler->getLibraryCategories('xapi');

            return view('trungtam.baigiang.xapi_library', compact(
                'lectures',
                'subjects',
                'filters',
                'allCategories'
            ));
        } catch (Exception $e) {
            return redirect('/admincp/center')
                ->with('flash_message', 'Lỗi xAPI Library: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }
    }

    /**
     * @param Request $request
     *
     * @return Application|Redirector|RedirectResponse|JsonResponse
     */
    public function store(Request $request): Application|Redirector|RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $request->merge([
            'ten' => $this->handler->resolveUploadedName(
                $request->input('ten'),
                $request->file('file')?->getClientOriginalName()
            ),
        ]);

        $loaiLabel = match ($request->input('loai')) {
            'video' => 'video',
            'audio' => 'audio',
            'scorm' => 'gói SCORM',
            'xapi' => 'gói xAPI',
            default => 'học liệu',
        };

        $request->validate([
            'ten' => 'required|string|max:255',
        ], [
            'ten.required' => "Vui lòng nhập tên {$loaiLabel}.",
            'ten.max' => "Tên {$loaiLabel} không được vượt quá 255 ký tự.",
        ]);

        if ('video' === $request->input('loai')) {
            $request->validate([
                'monhoc_id' => 'required|integer|exists:table_center_monhoc,id',
            ], [
                'monhoc_id.required' => 'Vui lòng chọn môn học cho video.',
                'monhoc_id.integer' => 'Môn học không hợp lệ.',
                'monhoc_id.exists' => 'Môn học đã chọn không tồn tại.',
            ]);
        }

        $hasFile = $request->hasFile('file');
        $hasUrl = filled($request->input('url'));

        if (!$hasFile && !$hasUrl) {
            $errorMsg = "Vui lòng chọn tệp {$loaiLabel} để upload.";

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMsg,
                ], 422);
            }

            return back()->withInput()
                ->with('flash_message', $errorMsg)
                ->with('flash_level', 'danger');
        }

        try {
            $data = $this->handler->prepareStoreData($request);
            $this->handler->fileUpload($request, $data);
            $this->handler->store($data);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error('BaiGiang store failed: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withInput()
                ->with('flash_message', 'Upload thất bại: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }

        $redirectTo = $request->input('_redirect', '/admincp/center/bai-giang');

        $scormInfo = '';

        if (!empty($data['scorm_version'])) {
            $scormInfo = ' (SCORM ' . $data['scorm_version'] . ')';
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'redirect' => $redirectTo]);
        }

        return redirect($redirectTo)
            ->with('flash_message', 'Đã thêm ' . $loaiLabel . ': ' . $request->ten . $scormInfo)
            ->with('flash_level', 'success');
    }

    /**
     * Upload a lecture file from AJAX and return the created item.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function uploadAjax(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $file = $request->file('file');
            $hasValidFile = $file instanceof UploadedFile && $file->isValid();
            $url = trim((string)(
                $request->input('url')
                ?: $request->input('alt_url')
                ?: $request->input('cloud_url')
            ));

            if (!$hasValidFile && '' === $url) {
                return response()->json([
                    'error' => 'Tệp không hợp lệ hoặc vượt quá giới hạn của máy chủ. ' . ($file ? $file->getErrorMessage() : 'Không tìm thấy tệp.'),
                ], 422);
            }

            $request->merge([
                'ten' => $this->handler->resolveUploadedName(
                    $request->input('ten'),
                    $hasValidFile ? $file->getClientOriginalName() : $url
                ),
                'is_active' => 1,
                'storage_type' => $request->input('storage_type', 'public'),
                'url' => $url ?: $request->input('url'),
            ]);

            $loaiLabel = match ($request->input('loai')) {
                'video' => 'video',
                'audio' => 'audio',
                'scorm' => 'gói SCORM',
                'xapi' => 'gói xAPI',
                default => 'học liệu',
            };

            $request->validate([
                'ten' => 'required|string|max:255',
                'loai' => 'required|in:video,audio,scorm,xapi',
                'url' => 'nullable|string|max:1000',
                'file' => ($hasValidFile ? 'required' : 'nullable') . '|file|max:51200',
                'monhoc_id' => 'required_if:loai,video|integer|exists:table_center_monhoc,id',
            ], [
                'ten.required' => "Vui lòng nhập tên {$loaiLabel}.",
                'loai.required' => 'Vui lòng chọn loại học liệu.',
                'loai.in' => 'Loại học liệu không hợp lệ.',
                'file.required' => 'Vui lòng chọn tệp bài giảng.',
                'file.file' => 'Tệp tải lên không hợp lệ.',
                'file.max' => 'Tệp bài giảng không được vượt quá 50 MB.',
                'monhoc_id.required_if' => 'Vui lòng chọn môn học cho video.',
                'monhoc_id.integer' => 'Môn học không hợp lệ.',
                'monhoc_id.exists' => 'Môn học đã chọn không tồn tại.',
            ]);

            $data = $this->handler->prepareStoreData($request);
            $this->handler->fileUpload($request, $data);
            $id = $this->handler->store($data);

            return response()->json([
                'success' => true,
                'id' => $id,
                'ten' => $data['ten'],
                'url' => $data['url'] ?? $data['file_path'] ?? '',
                'storage_type' => $data['storage_type'] ?? 'public',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['error' => $this->getValidationMessage($e)], 422);
        } catch (Throwable $e) {
            Log::error('BaiGiang uploadAjax failed: ' . $e->getMessage());

            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        try {
            $item = $this->handler->findById($id);

            if (!$item) {
                return response()->json(['error' => 'Not found'], 404);
            }

            return response()->json($item);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage(), 'trace' => $e->getFile() . ':' . $e->getLine()], 500);
        }
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function checkUsage(int $id): JsonResponse
    {
        try {
            $info = $this->handler->getUsageInfo($id);

            return response()->json($info);
        } catch (Throwable $e) {
            return response()->json(['error' => $e->getMessage(), 'can_delete' => true, 'usages' => []], 500);
        }
    }

    /**
     * Edit lecture view.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View|Application|Factory|Redirector|RedirectResponse
     */
    public function edit(Request $request, int $id): View|Application|Factory|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $lecture = $this->handler->findById($id);

        if (!$lecture) {
            return redirect('/admincp/center/bai-giang')
                ->with('flash_message', 'Không tìm thấy bài giảng');
        }

        $loai = $lecture->loai ?? 'video';
        $viewMap = [
            'video' => 'trungtam.baigiang.video_library',
            'audio' => 'trungtam.baigiang.audio_library',
            'scorm' => 'trungtam.baigiang.scorm_library',
            'xapi' => 'trungtam.baigiang.xapi_library',
        ];
        $viewName = $viewMap[$loai] ?? 'trungtam.baigiang.index';
        $edit_id = $id;

        $filters = [
            'loai' => $loai,
            'search' => '',
            'monhoc_id' => '',
            'is_active' => '',
            'sort' => 'created_at',
            'dir' => 'desc',
            'category_id' => '',
        ];

        $lectures = $this->handler->getPaginated($filters, 20);
        $subjects = $this->handler->getSubjects();
        $allCategories = $this->handler->getLibraryCategories($loai);

        return view($viewName, compact('lecture', 'edit_id', 'lectures', 'subjects', 'filters', 'allCategories'));
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return Application|Redirector|RedirectResponse|JsonResponse
     */
    public function update(Request $request, int $id): Application|Redirector|RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $loaiLabel = match ($request->input('loai')) {
            'video' => 'video',
            'audio' => 'audio',
            'scorm' => 'gói SCORM',
            'xapi' => 'gói xAPI',
            default => 'học liệu',
        };

        $request->validate([
            'ten' => 'required|string|max:255',
        ], [
            'ten.required' => "Vui lòng nhập tên {$loaiLabel}.",
            'ten.max' => "Tên {$loaiLabel} không được vượt quá 255 ký tự.",
        ]);

        $this->handler->processUpdate($id, $request);

        $redirectTo = $request->input('_redirect', '/admincp/center/bai-giang');

        if ($request->ajax()) {
            return response()->json(['success' => true, 'redirect' => $redirectTo]);
        }

        return redirect($redirectTo)
            ->with('flash_message', 'Cập nhật thành công')
            ->with('flash_level', 'success');
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector|JsonResponse
     */
    public function destroy(Request $request, int $id): Application|Redirector|RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $usage = $this->handler->getUsageInfo($id);

        if (!$usage['can_delete']) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Video \u0111ang \u0111\u01B0\u1EE3c s\u1EED d\u1EE5ng t\u1EA1i {$usage['usage_count']} n\u01A1i. Vui l\u00F2ng g\u1EE1 video kh\u1ECFi c\u00E1c n\u01A1i n\u00E0y tr\u01B0\u1EDBc khi x\u00F3a.",
                    'usages' => $usage['usages'],
                ], 422);
            }

            return back()->with('flash_message', "Kh\u00F4ng th\u1EC3 x\u00F3a: video \u0111ang \u0111\u01B0\u1EE3c d\u00F9ng t\u1EA1i {$usage['usage_count']} n\u01A1i.")
                ->with('flash_level', 'danger');
        }

        $this->handler->destroy($id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => '\u0110\u00E3 x\u00F3a video']);
        }

        return back()->with('flash_message', '\u0110\u00E3 x\u00F3a b\u00E0i gi\u1EA3ng');
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function versions(int $id): JsonResponse
    {
        $versions = $this->handler->getVersions($id);

        return response()->json(['versions' => $versions]);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function setVersion(Request $request, int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $versionId = (int)$request->input('version_id');
        $this->handler->setCurrentVersion($id, $versionId);

        return response()->json(['success' => true, 'message' => '\u0110\u00E3 chuy\u1EC3n version']);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function uploadVersion(Request $request, int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        try {
            $versionId = $this->handler->createVersionWithUpload($id, $request);

            return response()->json([
                'success' => true,
                'version_id' => $versionId,
                'message' => 'Upload version mới thành công',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $this->getValidationMessage($e),
            ], 422);
        } catch (Throwable $e) {
            Log::error('Version upload failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Upload thất bại: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Initiate a Google Drive resumable upload session (Step 1 of chunked upload).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function driveUploadInit(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $filename = $request->input('filename');
        $fileSize = (int)$request->input('filesize', 0);
        $mimeType = $request->input('mimetype', 'video/mp4');

        if (!$filename || $fileSize <= 0) {
            return response()->json(['success' => false, 'message' => 'Thiếu thông tin file.'], 422);
        }

        $request->validate([
            'ten' => 'required|string|max:255',
            'filename' => 'required|string|max:255',
            'filesize' => 'required|integer|min:1',
            'monhoc_id' => 'required|integer|exists:table_center_monhoc,id',
        ], [
            'ten.required' => 'Vui lòng nhập tên video.',
            'ten.max' => 'Tên video không được vượt quá 255 ký tự.',
            'monhoc_id.required' => 'Vui lòng chọn môn học cho video.',
            'monhoc_id.integer' => 'Môn học không hợp lệ.',
            'monhoc_id.exists' => 'Môn học đã chọn không tồn tại.',
        ]);

        try {
            $sessionUri = $this->handler->initDriveResumableUpload($filename, $fileSize, $mimeType, 'BaiGiang');

            return response()->json(['success' => true, 'session_uri' => $sessionUri]);
        } catch (Throwable $e) {
            Log::error('Drive resumable init failed: ' . $e->getMessage());

            $authPayload = $this->handler->getGoogleDriveAuthErrorPayload($e, '/admincp/center/video-library');

            if ($authPayload) {
                return response()->json($authPayload, 401);
            }

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Relay one chunk to the Drive resumable session; on completion, save the record (Step 2+).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function driveUploadChunk(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        set_time_limit(120);

        $sessionUri = $request->header('X-Drive-Session-Uri') ?: $request->input('session_uri', '');
        $chunkStart = (int)($request->header('X-Chunk-Start') ?? $request->input('chunk_start', 0));
        $totalSize = (int)($request->header('X-Total-Size') ?? $request->input('total_size', 0));
        $mimeType = $request->header('X-Mime-Type') ?: $request->input('mimetype', 'video/mp4');

        if (empty($sessionUri) || $totalSize <= 0) {
            return response()->json(['success' => false, 'message' => 'Thiếu session_uri hoặc total_size.'], 422);
        }

        $chunkData = $this->handler->getDriveChunkContent($request);

        if ($chunkStart + strlen($chunkData) >= $totalSize) {
            $request->validate([
                'ten' => 'required|string|max:255',
                'monhoc_id' => 'required|integer|exists:table_center_monhoc,id',
            ], [
                'ten.required' => 'Vui lòng nhập tên video.',
                'ten.max' => 'Tên video không được vượt quá 255 ký tự.',
                'monhoc_id.required' => 'Vui lòng chọn môn học cho video.',
                'monhoc_id.integer' => 'Môn học không hợp lệ.',
                'monhoc_id.exists' => 'Môn học đã chọn không tồn tại.',
            ]);
        }

        if (empty($chunkData)) {
            return response()->json(['success' => false, 'message' => 'Chunk rỗng.'], 422);
        }

        try {
            $result = $this->handler->relayDriveChunk($sessionUri, $chunkData, $chunkStart, $totalSize, $mimeType);

            if (!$result['done']) {
                return response()->json(['success' => true, 'done' => false, 'next_offset' => $result['next_offset']]);
            }

            $fileId = $result['file_id'];

            if (!$fileId) {
                return response()->json(['success' => false, 'message' => 'Drive không trả về file ID.'], 500);
            }

            $meta = [
                'ten' => $this->handler->resolveUploadedName(
                    $request->input('ten'),
                    $request->input('filename', 'Video mới')
                ),
                'mo_ta' => $request->input('mo_ta'),
                'duration_seconds' => (int)$request->input('duration_seconds', 0),
                'monhoc_id' => $request->input('monhoc_id') ?: null,
                'category_id' => $request->input('category_id') ?: null,
                'tags' => $request->input('tags'),
                'is_active' => 1,
                'created_by' => session('emailtrungtam'),
            ];

            $bgId = $this->handler->saveDriveUpload($fileId, $meta, $request);
            $redirectTo = $request->input('_redirect', '/admincp/center/video-library');

            return response()->json([
                'success' => true,
                'done' => true,
                'baigiang_id' => $bgId,
                'file_id' => $fileId,
                'redirect' => $redirectTo,
            ]);
        } catch (Throwable $e) {
            Log::error('Drive chunk relay failed: ' . $e->getMessage());

            $authPayload = $this->handler->getGoogleDriveAuthErrorPayload($e, '/admincp/center/video-library');

            if ($authPayload) {
                return response()->json($authPayload, 401);
            }

            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function toggleActive(int $id): Application|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->toggleActive($id);

        return redirect('/admincp/center/bai-giang')
            ->with('flash_message', 'Đã thay đổi trạng thái');
    }

    /**
     * @param ValidationException $exception
     *
     * @return string
     */
    private function getValidationMessage(ValidationException $exception): string
    {
        return $exception->validator->errors()->first() ?: $exception->getMessage();
    }
}
