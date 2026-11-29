<?php

namespace App\Controller\TrungTam;

use App\Controller\Controller;
use App\Handler\TrungTam\CenterCouponHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterCouponController extends Controller
{
    public function __construct(
        private readonly CenterCouponHandler $handler
    ) {
    }

    /**
     * Display coupon management.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        return $this->handler->indexResponse($request);
    }

    /**
     * Store a new coupon.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        return $this->handler->storeResponse($request);
    }

    /**
     * Get coupon edit prefill data via AJAX.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function edit(int $id): JsonResponse
    {
        return $this->handler->editDataResponse($id);
    }

    /**
     * Update an existing coupon.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(int $id, Request $request): RedirectResponse
    {
        return $this->handler->updateResponse($id, $request);
    }

    /**
     * Toggle coupon status.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function toggle(int $id, Request $request): RedirectResponse
    {
        return $this->handler->toggleResponse($id, $request);
    }

    /**
     * Delete a coupon.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function destroy(int $id, Request $request): RedirectResponse
    {
        return $this->handler->destroyResponse($id, $request);
    }

    /**
     * Search courses via AJAX.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchCourses(Request $request): JsonResponse
    {
        return $this->handler->searchCoursesResponse($request);
    }

    /**
     * Search categories via AJAX.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchCategories(Request $request): JsonResponse
    {
        return $this->handler->searchCategoriesResponse($request);
    }

    /**
     * Search students via AJAX.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchStudents(Request $request): JsonResponse
    {
        return $this->handler->searchStudentsResponse($request);
    }
}
