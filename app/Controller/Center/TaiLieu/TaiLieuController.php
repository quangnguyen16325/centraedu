<?php

namespace App\Controller\Center\TaiLieu;

use App\Handler\Center\TaiLieu\TaiLieuHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class TaiLieuController
{
    public function __construct(
        private readonly TaiLieuHandler $handler
    ) {
    }

    /**
     * Render the document library, or return the list HTML for ajax filters.
     *
     * @param Request $request
     *
     * @return Factory|View|Redirector|RedirectResponse|JsonResponse
     */
    public function index(Request $request): Factory|View|Redirector|RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $data = $this->handler->getIndexViewData($request->except('ajax'));

            if ($request->ajax() || $request->boolean('ajax')) {
                return response()->json([
                    'html' => view('trungtam.tailieu.partials.results', $data)->render(),
                    'total' => $data['materials']->total(),
                    'loai' => $data['loai'],
                ]);
            }

            return view('trungtam.tailieu.index', $data);
        } catch (Exception $e) {
            return redirect('/admincp/center')
                ->with('flash_message', 'Lỗi trang tài liệu: ' . $e->getMessage())
                ->with('flash_level', 'danger');
        }
    }

    /**
     * @param Request $request
     *
     * @return Redirector|RedirectResponse
     */
    public function upload(Request $request): Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $file = $request->file('file');
            $confirmThresholdBytes = 100 * 1024 * 1024;

            if ($file && $file->getSize() > $confirmThresholdBytes && !$request->boolean('confirm_large_file')) {
                return redirect('/admincp/center/tai-lieu')
                    ->withInput()
                    ->with('flash_message', 'File vượt quá 100MB. Vui lòng xác nhận trước khi tiếp tục upload.')
                    ->with('flash_level', 'danger');
            }

            $result = $this->handler->processUpload($file, $request->all());

            return redirect('/admincp/center/tai-lieu')
                ->with('flash_message', 'Đã thêm tài liệu: ' . $request->ten)
                ->with('public_link', $result['url']);
        } catch (ValidationException $e) {
            return redirect('/admincp/center/tai-lieu')
                ->withErrors($e->validator)
                ->with('upload_form_failed', true)
                ->withInput();
        } catch (Throwable $e) {
            report($e);

            return redirect('/admincp/center/tai-lieu')
                ->with('upload_form_failed', true)
                ->with('upload_error', 'Không thể lưu học liệu. Vui lòng thử lại hoặc kiểm tra cấu hình lưu trữ file.')
                ->withInput();
        }
    }

    /**
     * Upload a document from AJAX and return the created item.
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
            $ten = $request->input('ten') ?: ($file ? $file->getClientOriginalName() : '');
            if ('curriculum_material' === $request->input('upload_context') && $file && 'zip' === strtolower($file->getClientOriginalExtension())) {
                $items = $this->handler->importCurriculumArchive($file, array_merge($request->all(), ['ten' => $ten]));

                return response()->json(['success' => true, 'items' => $items]);
            }

            $result = $this->handler->processUpload($file, array_merge($request->all(), [
                'ten' => $ten,
            ]));

            return response()->json([
                'success' => true,
                'id' => $result['id'],
                'ten' => $ten,
                'url' => $result['url'],
            ]);
        } catch (ValidationException $e) {
            return response()->json(['error' => $e->validator->errors()->first()], 422);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Create a direct R2 upload for a curriculum ZIP.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function initiateCurriculumArchive(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $result = $this->handler->initiateCurriculumArchive((string)$request->input('name'), (int)$request->input('size'));

            return response()->json($result);
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }
    }

    /**
     * Queue extraction of an uploaded curriculum ZIP.
     *
     * @param string $id
     *
     * @return JsonResponse
     */
    public function completeCurriculumArchive(string $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $this->handler->enqueueCurriculumArchive($id);

            return response()->json(['status' => 'queued']);
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 422);
        }
    }

    /**
     * Read the curriculum ZIP extraction status.
     *
     * @param string $id
     *
     * @return JsonResponse
     */
    public function curriculumArchiveStatus(string $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            return response()->json($this->handler->curriculumArchiveStatus($id));
        } catch (Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 404);
        }
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->destroy($id);

        return redirect('/admincp/center/tai-lieu')
            ->with('flash_message', 'Đã xóa tài liệu');
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $file = $request->file('file');
            $this->handler->processUpdate($id, $request->all(), $file);

            return redirect('/admincp/center/tai-lieu')
                ->with('flash_message', 'Đã cập nhật thông tin tài liệu: ' . $request->ten);
        } catch (ValidationException $e) {
            return redirect('/admincp/center/tai-lieu')
                ->withErrors($e->validator)
                ->withInput();
        }
    }

    /**
     * @param int $id
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function download(int $id): StreamedResponse|RedirectResponse
    {
        return $this->handler->getDownloadResponse($id);
    }

    /**
     * Stream a PDF for the in-app reader.
     *
     * @param int $id
     *
     * @return StreamedResponse
     */
    public function previewPdf(int $id): StreamedResponse
    {
        return $this->handler->getPdfPreviewResponse($id);
    }

    /**
     * Render an Office document for in-app reading.
     *
     * @param int $id
     *
     * @return Response|StreamedResponse
     */
    public function previewOffice(int $id): Response|StreamedResponse
    {
        return $this->handler->getOfficePreviewResponse($id);
    }
}
