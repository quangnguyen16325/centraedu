<?php

namespace App\Controller\Center\Admin;

use App\Controller\Controller;
use App\Handler\Center\NganHangCauHoi\NganHangCauHoiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\ValidationException;
use Illuminate\View\Factory;
use Illuminate\View\View;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * AdminNhomCauHoiController — quản lý nhóm câu hỏi (bộ đề)
 */
class AdminNhomCauHoiController extends Controller
{
    public function __construct(
        private readonly NganHangCauHoiHandler $handler
    ) {
    }

    /**
     * Index.
     *
     * @param Request $request
     *
     * @return Factory|View|RedirectResponse
     */
    public function index(Request $request): Factory|View|RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return view('trungtam.questionbank.groups', $this->handler->getGroupIndexViewData($request));
    }

    public function create()
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return view('trungtam.questionbank.group_create', $this->handler->getGroupCreateViewData());
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse|Redirector
     */
    public function store(Request $r): RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        try {
            $this->handler->createGroup($r);
        } catch (InvalidArgumentException $exception) {
            $message = trim((string)$exception->getMessage());

            return redirect()->back()
                ->withInput($r->input())
                ->withErrors(preg_split('/\r\n|\r|\n/', $message) ?: ['Không thể lưu bộ đề lúc này.']);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->back()
                ->withInput($r->input())
                ->withErrors(['Không thể lưu bộ đề lúc này. Vui lòng thử lại.']);
        }

        return redirect('/admincp/center/nhom-cau-hoi')
            ->with('flash_message', 'Đã tạo bộ đề câu hỏi nhóm: ' . $r->ten_nhom);
    }

    /**
     * Import question groups from a spreadsheet.
     *
     * @param Request $request
     *
     * @return RedirectResponse|Redirector
     */
    public function import(Request $request): RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        try {
            $result = $this->handler->importGroup($request);
        } catch (InvalidArgumentException $exception) {
            $message = trim((string)$exception->getMessage());

            return redirect('/admincp/center/nhom-cau-hoi')
                ->withInput($request->except('file'))
                ->withErrors(preg_split('/\r\n|\r|\n/', $message) ?: ['File import chưa hợp lệ.']);
        } catch (Throwable $exception) {
            report($exception);

            return redirect('/admincp/center/nhom-cau-hoi')
                ->withInput($request->except('file'))
                ->withErrors(['Không thể import file lúc này. Vui lòng thử lại.']);
        }

        return redirect('/admincp/center/nhom-cau-hoi')
            ->with('question_group_import_result', $result);
    }

    /**
     * Download the question group import template.
     *
     * @return BinaryFileResponse|RedirectResponse|Redirector
     */
    public function downloadImportTemplate(): BinaryFileResponse|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return $this->handler->downloadGroupImportTemplate();
    }

    public function show(Request $request, $id)
    {
        if (!$this->guard()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        if ($request->expectsJson() || $request->ajax()) {
            $data = $this->handler->getQuestionDetails((int)$id, 'group');

            if (!$data) {
                return response()->json(['error' => 'Không tìm thấy bộ đề'], 404);
            }

            return response()->json($data);
        }

        $data = $this->handler->getGroupShowViewData((int)$id);

        if (!$data) {
            return redirect('/admincp/center/nhom-cau-hoi')->with('flash_message', 'Không tìm thấy bộ đề');
        }

        return view('trungtam.questionbank.group_show', $data);
    }

    public function edit($id)
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $data = $this->handler->getGroupEditViewData((int)$id);

        if (!$data) {
            return redirect('/admincp/center/nhom-cau-hoi');
        }

        return view('trungtam.questionbank.group_edit', $data);
    }

    /**
     * Preview bank questions selected for a question group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function previewBankQuestions(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['required', 'integer', 'min:1'],
        ]);

        try {
            return response()->json(['questions' => $this->handler->previewBankQuestionsForGroup($validated['ids'])]);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Search standalone bank questions for a question group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchBankQuestions(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'monhoc_ids' => ['array', 'max:100'],
            'monhoc_ids.*' => ['integer', 'min:1', 'distinct'],
        ]);

        return response()->json($this->handler->searchBankQuestionsForGroup(
            trim((string)($validated['q'] ?? '')),
            $validated['monhoc_ids'] ?? []
        ));
    }

    /**
     * Search source groups for the question picker.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchSourceGroups(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json($this->handler->searchGroupsForGroup(
            trim((string)$request->query('q', '')),
            $request->filled('except_id') ? (int)$request->query('except_id') : null
        ));
    }

    /**
     * List questions in a source group for the picker.
     *
     * @param int $groupId
     *
     * @return JsonResponse
     */
    public function sourceGroupItems(int $groupId): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        try {
            return response()->json($this->handler->getGroupPickerItems($groupId));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 404);
        }
    }

    /**
     * Preview selected questions from a source group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function previewGroupItems(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'source_group_id' => ['required', 'integer', 'min:1'],
            'target_group_id' => ['nullable', 'integer', 'min:1'],
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['required', 'integer', 'min:1'],
        ]);

        try {
            return response()->json(['questions' => $this->handler->previewGroupItemsForGroup(
                $validated['source_group_id'],
                $validated['ids'],
                $validated['target_group_id'] ?? null
            )]);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    /**
     * @param Request $r
     * @param mixed $id
     *
     * @return RedirectResponse|Redirector
     */
    public function update(Request $r, $id): RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        try {
            $this->handler->updateGroup((int)$id, $r);
        } catch (InvalidArgumentException $exception) {
            $message = trim((string)$exception->getMessage());

            return redirect()->back()
                ->withInput($r->input())
                ->withErrors(preg_split('/\r\n|\r|\n/', $message) ?: ['Không thể cập nhật bộ đề lúc này.']);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->back()
                ->withInput($r->input())
                ->withErrors(['Không thể cập nhật bộ đề lúc này. Vui lòng thử lại.']);
        }

        return redirect('/admincp/center/nhom-cau-hoi/' . $id)
            ->with('flash_message', 'Đã cập nhật bộ đề');
    }

    /**
     * @param mixed $id
     *
     * @return RedirectResponse|Redirector
     */
    public function destroy($id): RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->deleteGroup((int)$id);

        return redirect('/admincp/center/nhom-cau-hoi')
            ->with('flash_message', 'Đã xóa bộ đề');
    }

    /**
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function tron($id): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $this->handler->shuffleGroupItems((int)$id);

        return response()->json(['success' => true, 'message' => 'Đã trộn câu hỏi']);
    }

    private function guard(): bool
    {
        return (bool)session('emailtrungtam');
    }
}
