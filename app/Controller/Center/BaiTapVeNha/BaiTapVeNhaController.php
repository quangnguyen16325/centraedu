<?php

namespace App\Controller\Center\BaiTapVeNha;

use App\Handler\Center\BaiTapVeNha\BaiTapVeNhaHandler;
use Exception;
use Illuminate\Console\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\View\Factory;
use Throwable;

class BaiTapVeNhaController
{
    public function __construct(
        private readonly BaiTapVeNhaHandler $handler
    ) {
    }

    /**
     * @return View|Application|RedirectResponse|Redirector
     */
    public function index(Request $request): View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $data = $this->handler->getIndexData($request);

        return view('trungtam.baitap.index', $data);
    }

    /**
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function create(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return view('trungtam.baitap.edit', $this->handler->getCreateData());
    }

    /**
     * Save program-specific question editing data.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function saveProgramQuestionOverride(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            return response()->json(['success' => true] + $this->handler->saveProgramQuestionOverride($request));
        } catch (Exception $e) {
            Log::error('Lỗi lưu câu hỏi riêng cho chương trình: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json(['error' => $e->getMessage() ?: 'Không thể lưu câu hỏi riêng cho chương trình.'], 422);
        }
    }

    /**
     * @param Request $request
     *
     * @throws Throwable
     *
     * @return JsonResponse
     */
    public function storeAjax(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            if ($request->boolean('create_program_snapshot')) {
                return response()->json(['success' => true] + $this->handler->storeForProgram($request));
            }

            $id = $this->handler->store($request);
            $homework = $this->handler->findById((int)$id);

            return response()->json([
                'success' => true,
                'id' => $id,
                'ten' => $homework->ten,
                'loai' => $homework->loai_bai_tap,
            ]);
        } catch (Exception $e) {
            Log::error('Lỗi thêm bài tập qua Ajax: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json(['error' => 'Có lỗi xảy ra khi tạo bài tập. Vui lòng thử lại.'], 500);
        }
    }

    /**
     * @param Request $request
     *
     * @throw Throwable
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function store(Request $request): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $this->handler->store($request);

            return redirect('/admincp/center/bai-tap')
                ->with('flash_message', 'Đã thêm bài tập mới');
        } catch (Exception $e) {
            Log::error('Lỗi thêm bài tập: ' . $e->getMessage(), ['exception' => $e]);

            return redirect('/admincp/center/bai-tap')
                ->with('flash_error', 'Có lỗi xảy ra khi thêm bài tập. Vui lòng thử lại.');
        }
    }

    /**
     * @param int $id
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function edit($id): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $data = $this->handler->getEditData($id);

        if (!$data) {
            return redirect('/admincp/center/bai-tap')
                ->with('flash_error', 'Không tìm thấy bài tập');
        }

        return view('trungtam.baitap.edit', $data);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @throws Throwable
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function update(Request $request, $id): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $this->handler->update($request, $id);

            if ('program' === $request->input('embed')) {
                return redirect('/admincp/center/bai-tap/' . $id . '/sua?embed=program&success=1&si=' . $request->input('si') . '&li=' . $request->input('li') . '&ii=' . $request->input('ii'));
            }

            return redirect('/admincp/center/bai-tap')
                ->with('flash_message', 'Đã cập nhật bài tập');
        } catch (Exception $e) {
            Log::error('Lỗi cập nhật bài tập: ' . $e->getMessage(), ['exception' => $e]);

            if ('program' === $request->input('embed')) {
                return redirect('/admincp/center/bai-tap/' . $id . '/sua?embed=program&error=1&si=' . $request->input('si') . '&li=' . $request->input('li') . '&ii=' . $request->input('ii'))
                    ->with('flash_error', 'Có lỗi xảy ra khi cập nhật bài tập. Vui lòng thử lại.');
            }

            return redirect('/admincp/center/bai-tap')
                ->with('flash_error', 'Có lỗi xảy ra khi cập nhật bài tập. Vui lòng thử lại.');
        }
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function showAjax($id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $data = $this->handler->getEditData($id);

            if (!$data || !isset($data['homework'])) {
                return response()->json(['error' => 'Không tìm thấy bài tập'], 404);
            }

            return response()->json(['success' => true, 'data' => $data['homework']]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function detailAjax($id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $data = $this->handler->getDetailData((int)$id);

            if (!$data) {
                return response()->json(['error' => 'Không tìm thấy bài tập'], 404);
            }

            return response()->json(['success' => true, 'data' => $data]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @throws Throwable
     *
     * @return JsonResponse
     */
    public function updateAjax(Request $request, $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $this->handler->update($request, $id);
            $homework = $this->handler->findById((int)$id);

            return response()->json([
                'success' => true,
                'id' => $id,
                'ten' => $homework->ten,
                'loai' => $homework->loai_bai_tap,
            ]);
        } catch (Exception $e) {
            Log::error('Lỗi cập nhật bài tập qua Ajax: ' . $e->getMessage(), ['exception' => $e]);

            return response()->json(['error' => 'Có lỗi xảy ra khi cập nhật bài tập. Vui lòng thử lại.'], 500);
        }
    }

    /**
     * Create a program-owned homework copy before editing shared content.
     *
     * @param int $programId
     * @param int $id
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function copyForProgram(int $programId, int $id, Request $request): JsonResponse
    {
        $copy = $this->handler->copyForProgram($id, $programId, $request);

        if (!$copy) {
            return response()->json(['error' => 'Nội dung buổi học đã thay đổi. Hãy lưu chương trình và tải lại trang trước khi tạo bản riêng.'], 409);
        }

        return response()->json(['success' => true] + $copy);
    }

    /**
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy($id): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $this->handler->destroy($id);

            return redirect('/admincp/center/bai-tap')
                ->with('flash_message', 'Đã xóa bài tập');
        } catch (Exception $e) {
            Log::error('Lỗi xóa bài tập: ' . $e->getMessage(), ['exception' => $e]);

            return redirect('/admincp/center/bai-tap')
                ->with('flash_error', 'Có lỗi xảy ra khi xóa bài tập. Vui lòng thử lại.');
        }
    }
}
