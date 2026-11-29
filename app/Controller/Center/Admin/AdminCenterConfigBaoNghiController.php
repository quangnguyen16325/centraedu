<?php

namespace App\Controller\Center\Admin;

use App\Controller\Controller;
use App\Handler\Center\Admin\CenterConfigBaoNghiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCenterConfigBaoNghiController extends Controller
{
    public function __construct(
        private readonly CenterConfigBaoNghiHandler $handler
    ) {
    }

    /**
     * Display leave configuration list.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        return $this->handler->index($request);
    }

    /**
     * Display leave configuration details.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        return $this->handler->show($id);
    }

    /**
     * Store or update leave configuration.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        return $this->handler->store($request);
    }

    /**
     * Archive or delete leave configuration.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        return $this->handler->destroy($id);
    }

    /**
     * Archive leave configuration.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function archive(Request $request, int $id): JsonResponse
    {
        return $this->handler->archive($id);
    }
}
