<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterCouponConstants;
use App\Repository\Center\CenterCouponRepository;
use App\Services\Center\CenterCouponService;
use App\Validators\Request\CenterCouponValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterCouponHandler
{
    public function __construct(
        private readonly CenterCouponRepository $repository,
        private readonly CenterCouponValidator $validator,
        private readonly CenterCouponService $couponService
    ) {
    }

    /**
     * Return coupon management view response.
     *
     * @param Request $request
     *
     * @return View
     */
    public function indexResponse(Request $request): View
    {
        $filters = $this->validator->validateFilters($request);
        $tab = $filters['tab'];

        $coupons = $this->repository->getCouponsByTab($tab, $filters, 15);
        $coupons->appends($request->query());

        $tabCounts = $this->repository->getTabCounts($filters);

        $couponIds = collect($coupons->items())->pluck('id')->all();
        $courseMap = $this->repository->getCouponCourseMap($couponIds);
        $categoryMap = $this->repository->getCouponCategoryMap($couponIds);

        $this->prepareCouponsForView($coupons, $courseMap, $categoryMap);

        $courses = $this->repository->searchCourses('', 50);
        $categories = $this->repository->searchCategories('', 50);

        $this->prepareCoursesAndCategoriesForView($courses, $categories);

        $stats = $this->repository->getOverallStats();
        $statCards = [
            ['count' => $stats['total'], 'label' => 'Tổng voucher', 'icon' => 'fa-tags', 'type' => 'primary'],
            ['count' => $stats['system'], 'label' => 'Voucher hệ thống', 'icon' => 'fa-globe', 'type' => 'info', 'url' => route('ad.center.coupons.index', ['tab' => CenterCouponConstants::TAB_SYSTEM])],
            ['count' => $stats['personal'], 'label' => 'Thưởng học viên', 'icon' => 'fa-user-graduate', 'type' => 'purple', 'url' => route('ad.center.coupons.index', ['tab' => CenterCouponConstants::TAB_PERSONAL])],
            ['count' => $stats['active'], 'label' => 'Đang hiệu lực', 'icon' => 'fa-check-circle', 'type' => 'success'],
        ];

        $purposeOptions = [
            CenterCouponConstants::PURPOSE_PUBLIC => 'Công khai - dùng ở giỏ hàng',
            CenterCouponConstants::PURPOSE_REWARD_TEMPLATE => 'Mẫu phát thưởng BXH',
            CenterCouponConstants::PURPOSE_PERSONAL_REWARD => 'Thưởng riêng học viên',
        ];

        $typeOptions = [
            CenterCouponConstants::TYPE_PERCENT => 'Theo phần trăm (%)',
            CenterCouponConstants::TYPE_FIXED => 'Số tiền cố định (VNĐ)',
        ];

        $statusFilterSelectOptions = [
            ['value' => CenterCouponConstants::STATUS_ALL, 'label' => '-- Tất cả trạng thái --'],
            ['value' => CenterCouponConstants::STATUS_ACTIVE, 'label' => 'Hoạt động'],
            ['value' => CenterCouponConstants::STATUS_INACTIVE, 'label' => 'Đã tắt'],
            ['value' => CenterCouponConstants::STATUS_EXPIRED, 'label' => 'Hết hạn'],
            ['value' => CenterCouponConstants::STATUS_EXHAUSTED, 'label' => 'Hết lượt'],
            ['value' => CenterCouponConstants::STATUS_PENDING, 'label' => 'Chưa hiệu lực'],
        ];

        $typeFilterSelectOptions = [
            ['value' => '', 'label' => '-- Tất cả loại giảm --'],
            ['value' => CenterCouponConstants::TYPE_PERCENT, 'label' => 'Theo phần trăm (%)'],
            ['value' => CenterCouponConstants::TYPE_FIXED, 'label' => 'Số tiền cố định (VNĐ)'],
        ];

        $scopeFilterSelectOptions = [
            ['value' => '', 'label' => '-- Tất cả phạm vi --'],
            ['value' => CenterCouponConstants::SCOPE_ALL, 'label' => 'Toàn hệ thống'],
            ['value' => CenterCouponConstants::SCOPE_COURSES, 'label' => 'Khóa học'],
            ['value' => CenterCouponConstants::SCOPE_CATEGORIES, 'label' => 'Danh mục'],
        ];

        $scopeRadioOptions = [
            CenterCouponConstants::SCOPE_ALL => [
                'label' => 'Toàn hệ thống',
                'desc' => 'Áp dụng cho mọi khóa học trong giỏ',
            ],
            CenterCouponConstants::SCOPE_COURSES => [
                'label' => 'Chọn khóa học',
                'desc' => 'Chỉ giảm phần tiền của khóa được chọn',
            ],
            CenterCouponConstants::SCOPE_CATEGORIES => [
                'label' => 'Chọn danh mục',
                'desc' => 'Áp dụng theo danh mục chương trình',
            ],
        ];

        $jsConstants = [
            'SCOPE_COURSES' => CenterCouponConstants::SCOPE_COURSES,
            'SCOPE_CATEGORIES' => CenterCouponConstants::SCOPE_CATEGORIES,
            'PURPOSE_REWARD_TEMPLATE' => CenterCouponConstants::PURPOSE_REWARD_TEMPLATE,
            'PURPOSE_PERSONAL_REWARD' => CenterCouponConstants::PURPOSE_PERSONAL_REWARD,
        ];

        $purposeSelectOptions = [
            ['value' => CenterCouponConstants::PURPOSE_PUBLIC, 'label' => 'Công khai - dùng ở giỏ hàng'],
            ['value' => CenterCouponConstants::PURPOSE_REWARD_TEMPLATE, 'label' => 'Mẫu phát thưởng BXH'],
            ['value' => CenterCouponConstants::PURPOSE_PERSONAL_REWARD, 'label' => 'Thưởng riêng học viên'],
        ];

        $typeModalSelectOptions = [
            ['value' => CenterCouponConstants::TYPE_PERCENT, 'label' => 'Theo phần trăm (%)'],
            ['value' => CenterCouponConstants::TYPE_FIXED, 'label' => 'Số tiền cố định (VNĐ)'],
        ];

        return view('admincp.center.coupons', [
            'coupons' => $coupons,
            'tab' => $tab,
            'statCards' => $statCards,
            'systemCount' => $tabCounts['system_count'],
            'personalCount' => $tabCounts['personal_count'],
            'filters' => $filters,
            'courses' => $courses,
            'categories' => $categories,
            'purposeOptions' => $purposeOptions,
            'typeOptions' => $typeOptions,
            'purposeSelectOptions' => $purposeSelectOptions,
            'typeModalSelectOptions' => $typeModalSelectOptions,
            'statusFilterSelectOptions' => $statusFilterSelectOptions,
            'typeFilterSelectOptions' => $typeFilterSelectOptions,
            'scopeFilterSelectOptions' => $scopeFilterSelectOptions,
            'scopeRadioOptions' => $scopeRadioOptions,
            'defaultPurpose' => CenterCouponConstants::PURPOSE_PUBLIC,
            'defaultType' => CenterCouponConstants::TYPE_PERCENT,
            'defaultScope' => CenterCouponConstants::SCOPE_ALL,
            'defaultStatus' => CenterCouponConstants::STATUS_ALL,
            'systemTab' => CenterCouponConstants::TAB_SYSTEM,
            'personalTab' => CenterCouponConstants::TAB_PERSONAL,
            'jsConstants' => $jsConstants,
        ]);
    }

    /**
     * Store coupon response.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function storeResponse(Request $request): RedirectResponse
    {
        $data = $this->validator->validateStore($request);
        $scope = $data['apply_scope'];
        $purpose = $data['coupon_purpose'];

        $startsAt = !empty($data['starts_at']) ? (strlen($data['starts_at']) === 10 ? $data['starts_at'] . ' 00:00:00' : $data['starts_at']) : null;
        $expiresAt = !empty($data['expires_at']) ? (strlen($data['expires_at']) === 10 ? $data['expires_at'] . ' 23:59:59' : $data['expires_at']) : null;

        $couponData = [
            'code' => $this->couponService->normalizeCode($data['code']),
            'coupon_purpose' => $purpose,
            'type' => $data['type'],
            'value' => $data['value'],
            'min_order' => $data['min_order'] ?? 0,
            'max_discount' => $data['max_discount'] ?? null,
            'max_uses' => $data['max_uses'] ?? 0,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'is_active' => $request->boolean('is_active', true) ? 1 : 0,
            'description' => $data['description'] ?? null,
            'assigned_masv' => !empty($data['assigned_masv']) ? strtoupper(trim((string)$data['assigned_masv'])) : null,
            'apply_scope' => $scope,
            'created_by' => session('admin_name', session('emailtrungtam', 'Admin')),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $courseIds = $data['course_ids'] ?? [];
        $categoryIds = $data['category_ids'] ?? [];

        $this->repository->createCouponWithScope($couponData, $scope, $courseIds, $categoryIds);

        $targetTab = (CenterCouponConstants::PURPOSE_PERSONAL_REWARD === $purpose || !empty($couponData['assigned_masv']))
            ? CenterCouponConstants::TAB_PERSONAL
            : CenterCouponConstants::TAB_SYSTEM;

        return redirect()->route('ad.center.coupons.index', ['tab' => $targetTab])
            ->with('flash_message', 'Đã tạo mã giảm giá!');
    }

    /**
     * Return JSON coupon edit prefill data response.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function editDataResponse(int $id): JsonResponse
    {
        $data = $this->repository->getCouponForEdit($id);

        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy mã giảm giá.'], 404);
        }

        return response()->json(['success' => true, 'data' => $data]);
    }

    /**
     * Update coupon response.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function updateResponse(int $id, Request $request): RedirectResponse
    {
        $data = $this->validator->validateUpdate($request, $id);
        $scope = $data['apply_scope'];
        $purpose = $data['coupon_purpose'];

        $startsAt = !empty($data['starts_at']) ? (strlen($data['starts_at']) === 10 ? $data['starts_at'] . ' 00:00:00' : $data['starts_at']) : null;
        $expiresAt = !empty($data['expires_at']) ? (strlen($data['expires_at']) === 10 ? $data['expires_at'] . ' 23:59:59' : $data['expires_at']) : null;

        $couponData = [
            'code' => $this->couponService->normalizeCode($data['code']),
            'coupon_purpose' => $purpose,
            'type' => $data['type'],
            'value' => $data['value'],
            'min_order' => $data['min_order'] ?? 0,
            'max_discount' => $data['max_discount'] ?? null,
            'max_uses' => $data['max_uses'] ?? 0,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'is_active' => $request->boolean('is_active', true) ? 1 : 0,
            'description' => $data['description'] ?? null,
            'assigned_masv' => !empty($data['assigned_masv']) ? strtoupper(trim((string)$data['assigned_masv'])) : null,
            'apply_scope' => $scope,
        ];

        $courseIds = $data['course_ids'] ?? [];
        $categoryIds = $data['category_ids'] ?? [];

        $this->repository->updateCouponWithScope($id, $couponData, $scope, $courseIds, $categoryIds);

        $targetTab = (CenterCouponConstants::PURPOSE_PERSONAL_REWARD === $purpose || !empty($couponData['assigned_masv']))
            ? CenterCouponConstants::TAB_PERSONAL
            : CenterCouponConstants::TAB_SYSTEM;

        return redirect()->route('ad.center.coupons.index', ['tab' => $targetTab])
            ->with('flash_message', 'Đã cập nhật thông tin mã giảm giá!');
    }

    /**
     * Toggle coupon status response.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function toggleResponse(int $id, Request $request): RedirectResponse
    {
        $this->repository->toggleStatus($id);

        return redirect()->to($request->header('referer', route('ad.center.coupons.index')))
            ->with('flash_message', 'Đã cập nhật trạng thái mã!');
    }

    /**
     * Delete coupon response.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function destroyResponse(int $id, Request $request): RedirectResponse
    {
        $this->repository->deleteCoupon($id);

        return redirect()->to($request->header('referer', route('ad.center.coupons.index')))
            ->with('flash_message', 'Đã xóa mã giảm giá!');
    }

    /**
     * Search courses AJAX response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchCoursesResponse(Request $request): JsonResponse
    {
        $q = trim((string)$request->query('q', ''));
        $courses = $this->repository->searchCourses($q, 30);

        return response()->json($courses);
    }

    /**
     * Search categories AJAX response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchCategoriesResponse(Request $request): JsonResponse
    {
        $q = trim((string)$request->query('q', ''));
        $categories = $this->repository->searchCategories($q, 30);

        return response()->json($categories);
    }

    /**
     * Search students AJAX response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchStudentsResponse(Request $request): JsonResponse
    {
        $q = trim((string)$request->query('q', ''));
        $students = $this->repository->searchStudents($q, 20);

        return response()->json($students);
    }

    /**
     * Prepare coupon items for view presentation.
     *
     * @param mixed $coupons
     * @param object $courseMap
     * @param object $categoryMap
     *
     * @return void
     */
    private function prepareCouponsForView(mixed $coupons, object $courseMap, object $categoryMap): void
    {
        $now = time();

        foreach ($coupons as $coupon) {
            $coupon->course_ids = $courseMap->get($coupon->id, collect())->all();
            $coupon->category_ids = $categoryMap->get($coupon->id, collect())->all();

            $scope = $coupon->apply_scope ?? CenterCouponConstants::SCOPE_ALL;
            $purpose = $coupon->coupon_purpose ?? CenterCouponConstants::PURPOSE_PUBLIC;

            $coupon->is_scope_courses = (CenterCouponConstants::SCOPE_COURSES === $scope);
            $coupon->is_scope_categories = (CenterCouponConstants::SCOPE_CATEGORIES === $scope);

            $coupon->scope_label = match ($scope) {
                CenterCouponConstants::SCOPE_COURSES => 'Theo khóa học',
                CenterCouponConstants::SCOPE_CATEGORIES => 'Theo danh mục',
                default => 'Toàn hệ thống',
            };

            $coupon->purpose_label = match ($purpose) {
                CenterCouponConstants::PURPOSE_REWARD_TEMPLATE => 'Mẫu thưởng BXH',
                CenterCouponConstants::PURPOSE_PERSONAL_REWARD => 'Riêng học viên',
                default => 'Công khai',
            };

            $coupon->purpose_class = match ($purpose) {
                CenterCouponConstants::PURPOSE_REWARD_TEMPLATE => 'coupon-badge-template',
                CenterCouponConstants::PURPOSE_PERSONAL_REWARD => 'coupon-badge-personal',
                default => 'coupon-badge-purpose',
            };

            $startsAt = $coupon->starts_at ? strtotime($coupon->starts_at) : null;
            $expiresAt = $coupon->expires_at ? strtotime($coupon->expires_at) : null;
            $isExhausted = (int)$coupon->max_uses > 0 && (int)$coupon->used_count >= (int)$coupon->max_uses;
            $isPending = $startsAt && $startsAt > $now;
            $isExpired = $expiresAt && $expiresAt < $now;

            if (!$coupon->is_active) {
                $coupon->status_class = 'coupon-badge-inactive';
                $coupon->status_label = 'Đã tắt';
            } elseif ($isPending) {
                $coupon->status_class = 'coupon-badge-pending';
                $coupon->status_label = 'Chưa hiệu lực';
            } elseif ($isExpired) {
                $coupon->status_class = 'coupon-badge-expired';
                $coupon->status_label = 'Hết hạn';
            } elseif ($isExhausted) {
                $coupon->status_class = 'coupon-badge-used';
                $coupon->status_label = 'Hết lượt';
            } else {
                $coupon->status_class = 'coupon-badge-active';
                $coupon->status_label = 'Hoạt động';
            }

            $coupon->formatted_value = CenterCouponConstants::TYPE_PERCENT === $coupon->type
                ? rtrim(rtrim((string)$coupon->value, '0'), '.') . '%'
                : number_format((float)$coupon->value) . 'đ';

            $coupon->formatted_starts_at = $coupon->starts_at ? date('d/m/Y H:i', strtotime($coupon->starts_at)) : 'Bắt đầu ngay';
            $coupon->formatted_expires_at = $coupon->expires_at ? date('d/m/Y H:i', strtotime($coupon->expires_at)) : 'Không hết hạn';
        }
    }

    /**
     * Prepare course and category models for picker list presentation.
     *
     * @param mixed $courses
     * @param mixed $categories
     *
     * @return void
     */
    private function prepareCoursesAndCategoriesForView(mixed $courses, mixed $categories): void
    {
        foreach ($courses as $course) {
            $priceLabel = $course->hoc_phi > 0 ? number_format($course->hoc_phi) . 'đ' : 'Miễn phí';
            $course->price_label = $priceLabel;
            $course->search_text = mb_strtolower($course->ten . ' ' . $priceLabel);
        }

        foreach ($categories as $category) {
            $typeLabel = $category->loai ?: 'Không phân loại';
            $category->type_label = $typeLabel;
            $category->search_text = mb_strtolower($category->ten . ' ' . $typeLabel);
        }
    }
}
