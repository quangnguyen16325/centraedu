<?php

namespace App\Controller\Center\DeThi;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\DeThi\CenterDeThiHandler;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\View\Factory;

class CenterDeThiController extends AbstractAdminController
{
    protected CenterDeThiHandler $handler;

    public function __construct(CenterDeThiHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * @return Factory|View
     */
    public function index(): Factory|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $exams = $this->handler->getList();
        $subjects = $this->handler->getSubjects();
        $categories = $this->handler->getCategories();
        $questions = $this->handler->getQuestions();
        $groups = $this->handler->getQuestionGroups();

        return view('trungtam.dethi.index', compact('exams', 'subjects', 'categories', 'questions', 'groups'));
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function storeAjax(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $id = $this->handler->create($request->all());
            $exam = $this->handler->findById($id);

            return response()->json([
                'success' => true,
                'id' => $id,
                'ten' => $exam->ten,
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->create($request->all());

        return redirect('/admincp/center/de-thi')->with('flash_message', 'Đã thêm đề thi');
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

        $this->handler->delete($id);

        return redirect('/admincp/center/de-thi')->with('flash_message', 'Đã xóa đề thi');
    }
}
