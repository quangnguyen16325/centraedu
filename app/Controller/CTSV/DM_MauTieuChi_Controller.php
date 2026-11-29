<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\DMMauTieuChiHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DM_MauTieuChi_Controller extends AbstractCTSVController
{
    public function __construct(
        private readonly DMMauTieuChiHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Return all criteria templates as JSON.
     *
     * @return JsonResponse
     */
    public function getData(): JsonResponse
    {
        return response()->json($this->handler->getAllTemplates(), 200);
    }

    /**
     * Display criteria template index view.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        return view('admin.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return void
     */
    public function create(): void
    {
    }

    /**
     * Store a newly created criteria template.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'TenMauTieuChi' => 'required|max:255',
            'TongSoDiem' => 'required|numeric',
        ]);

        $mauTieuChi = $this->handler->createTemplate((string)$request->TenMauTieuChi, $request->TongSoDiem);

        return response()->json($mauTieuChi, 201);
    }

    /**
     * Display one criteria template as JSON.
     *
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function show(mixed $id): JsonResponse
    {
        return response()->json($this->handler->getTemplateById($id), 200);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return void
     */
    public function edit(Request $request, mixed $id): void
    {
    }

    /**
     * Update an existing criteria template.
     *
     * @param Request $request
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function update(Request $request, mixed $id): JsonResponse
    {
        $request->validate([
            'TenMauTieuChi' => 'required|max:255',
            'TongSoDiem' => 'required|numeric',
        ]);

        $mauTieuChi = $this->handler->updateTemplate(
            $id,
            (string)$request->TenMauTieuChi,
            $request->TongSoDiem,
            $request->PhatHanh
        );

        return response()->json($mauTieuChi, 200);
    }

    /**
     * Delete a criteria template.
     *
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function destroy(mixed $id): JsonResponse
    {
        $mauTieuChi = $this->handler->deleteTemplate($id);

        return response()->json(['message' => $mauTieuChi[1]], $mauTieuChi[0]);
    }

    /**
     * Update detailed criteria tree for a template.
     *
     * @param Request $request
     * @param mixed $idMauTieuChi
     *
     * @return mixed
     */
    public function updateChiTiet(Request $request, mixed $idMauTieuChi): mixed
    {
        return $this->handler->updateChiTiet($idMauTieuChi, $request->tree, $request->diemHocTap);
    }

    /**
     * Get detailed criteria nodes for a template.
     *
     * @param Request $request
     * @param mixed $idMauTieuChi
     *
     * @return mixed
     */
    public function getTieuChiChiTiet(Request $request, mixed $idMauTieuChi): mixed
    {
        return $this->handler->getTieuChiChiTiet($idMauTieuChi);
    }
}
