<?php

namespace App\Controller\TrungTam;

use App\Constants\CenterProgramConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\TrungTam\CenterProgramDetailHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CenterProgramDetailController extends AbstractAdminController
{
    public function __construct(
        private readonly CenterProgramDetailHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Full page detail view for a program.
     *
     * @param int $id
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function show(
        int $id,
        Request $request
    ): View|RedirectResponse {
        $data = $this->handler->getShowPageData($id, $request);

        if (!$data) {
            return redirect()
                ->route(CenterProgramConstants::ROUTE_INDEX)
                ->with(CenterProgramConstants::FLASH_KEY, CenterProgramConstants::MESSAGE_NOT_FOUND);
        }

        return view(CenterProgramConstants::VIEW_DETAIL_PAGE, $data);
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function hocphanJson(int $id): JsonResponse
    {
        return response()->json($this->handler->getHocPhans($id));
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function cdrJson(int $id): JsonResponse
    {
        return response()->json($this->handler->getCdrs($id));
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function classesJson(int $id): JsonResponse
    {
        return response()->json($this->handler->getClasses($id));
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function lessonsJson(int $id): JsonResponse
    {
        return response()->json($this->handler->getLessons($id));
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function studentsJson(int $id): JsonResponse
    {
        return response()->json($this->handler->getStudents($id));
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function exercisesJson(int $id): JsonResponse
    {
        return response()->json($this->handler->getExercises($id));
    }

    /**
     * Download one material attached to a program subject.
     *
     * @param int $id
     * @param int $subjectId
     * @param int $fileIndex
     *
     * @return mixed
     */
    public function downloadSubjectMaterial(int $id, int $subjectId, int $fileIndex)
    {
        $download = $this->handler->getSubjectMaterialDownload($id, $subjectId, $fileIndex);

        abort_unless($download, 404);

        return response()->download($download['path'], $download['name']);
    }

}
