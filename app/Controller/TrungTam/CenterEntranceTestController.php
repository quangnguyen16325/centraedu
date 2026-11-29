<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\TrungTam\CenterEntranceTestHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterEntranceTestController extends AbstractAdminController
{
    public function __construct(private readonly CenterEntranceTestHandler $handler)
    {
        parent::__construct();
    }

    /**
     * Display the entrance test list.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        return view('trungtam.entrance.index', $this->handler->getIndexViewData($request));
    }

    /**
     * Display the entrance test creation form.
     *
     * @return View
     */
    public function create(): View
    {
        return view('trungtam.entrance.create', $this->handler->getCreateViewData());
    }

    /**
     * Create an entrance test.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $this->handler->createFromRequest($request);

        return redirect('/admincp/center/kiem-tra-dau-vao/quan-ly')->with('flash_message', 'Đã tạo bài kiểm tra');
    }

    /**
     * Display an entrance test.
     *
     * @param int $id
     *
     * @return View
     */
    public function show(int $id): View
    {
        return view('trungtam.entrance.show', $this->handler->getShowViewData($id));
    }

    /**
     * Update an entrance test.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $this->handler->updateFromRequest($request, $id);

        return redirect('/admincp/center/kiem-tra-dau-vao/quan-ly')->with('flash_message', 'Đã cập nhật bài kiểm tra');
    }

    /**
     * Delete an entrance test.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->handler->delete($id);

        return redirect('/admincp/center/kiem-tra-dau-vao/quan-ly')->with('flash_message', 'Đã xoá');
    }

    /**
     * Toggle public/private status of an entrance test.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function toggleStatus(int $id): JsonResponse
    {
        $result = $this->handler->toggleStatus($id);

        return response()->json([
            'success' => true,
            'data' => $result,
            'message' => 'Đã cập nhật trạng thái bài kiểm tra.',
        ]);
    }

    /**
     * Add a question to an entrance test.
     *
     * @param Request $request
     * @param int $testId
     *
     * @return RedirectResponse
     */
    public function addQuestion(Request $request, int $testId): RedirectResponse
    {
        $this->handler->addQuestionFromRequest($request, $testId);

        return back()->with('flash_message', 'Đã thêm câu hỏi');
    }

    /**
     * Delete an entrance test question.
     *
     * @param int $questionId
     *
     * @return JsonResponse
     */
    public function deleteQuestion(int $questionId): JsonResponse
    {
        $this->handler->deleteQuestion($questionId);

        return response()->json(['success' => true]);
    }
}
