<?php

namespace App\Handler\Center;

use App\Constants\CenterOrderConstants;
use App\Repository\Center\CenterStudentRepository;
use App\Services\Center\CenterCouponService;
use App\Services\Center\CenterOrderCodeService;
use App\Services\Center\LeadConversionService;
use Exception;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Throwable;

class CenterCartHandler
{
    public function __construct(
        private readonly CenterFrontendHandler $frontendHandler,
        private readonly GuestCheckoutHandler $guestCheckoutHandler,
        private readonly CenterCouponService $couponService,
        private readonly LeadConversionService $conversionService,
        private readonly CenterOrderCodeService $orderCodeService,
        private readonly CenterStudentRepository $studentRepository
    ) {
    }

    /**
     * Display cart page for current session.
     *
     * @return View
     */
    public function cartPage(): View
    {
        return $this->cart($this->getCurrentLeadId());
    }

    /**
     * Add course to cart for current session.
     *
     * @param int $courseId
     *
     * @return RedirectResponse
     */
    public function addToCartRequest(int $courseId): RedirectResponse
    {
        return $this->addToCart($courseId, $this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Remove course from cart for current session.
     *
     * @param int $courseId
     *
     * @return RedirectResponse
     */
    public function removeFromCartRequest(int $courseId): RedirectResponse
    {
        return $this->removeFromCart($courseId, $this->getCurrentLeadId());
    }

    /**
     * Create checkout order for current session.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function checkoutRequest(Request $request): RedirectResponse
    {
        return $this->checkout($request, $this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Show checkout payment page for current session.
     *
     * @param int $orderId
     *
     * @return View|RedirectResponse
     */
    public function checkoutShowRequest(int $orderId): View|RedirectResponse
    {
        return $this->checkoutShow($orderId, $this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Upload payment proof for current session.
     *
     * @param Request $request
     * @param int $orderId
     *
     * @return RedirectResponse
     */
    public function uploadProofRequest(Request $request, int $orderId): RedirectResponse
    {
        return $this->uploadProof($request, $orderId, $this->getCurrentLeadId());
    }

    /**
     * Display order history for current session.
     *
     * @return View|RedirectResponse
     */
    public function orderHistoryRequest(): View|RedirectResponse
    {
        return $this->orderHistory($this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Enroll current session in a free course.
     *
     * @param int $courseId
     *
     * @return RedirectResponse
     */
    public function enrollFreeRequest(int $courseId): RedirectResponse
    {
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        return $this->enrollFree(
            $courseId,
            $this->getCurrentLeadId(),
            $this->getCenterBase(),
            (bool)session('is_center_sv'),
            $hvBase
        );
    }

    /**
     * Validate coupon for current session cart.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function validateCouponRequest(Request $request): JsonResponse
    {
        return $this->validateCoupon($request, $this->getCurrentLeadId());
    }

    /**
     * Toggle wishlist for current session.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function toggleWishlistRequest(Request $request): JsonResponse
    {
        return response()->json(
            $this->frontendHandler->toggleWishlist((int)$request->input('khoa_hoc_id'), $this->getCurrentLeadId())
        );
    }

    /**
     * Display wishlist page for current session.
     *
     * @return View|RedirectResponse
     */
    public function wishlistPageRequest(): View|RedirectResponse
    {
        return $this->wishlistPage($this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Display quick checkout page for current session.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function guestCheckoutPageRequest(Request $request): View|RedirectResponse
    {
        return $this->guestCheckoutPage($request, $this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Check guest contact for current session.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkGuestContactRequest(Request $request): JsonResponse
    {
        return $this->checkGuestContact($request, $this->getCurrentLeadId());
    }

    /**
     * Process quick checkout for current session.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function guestCheckoutSubmitRequest(Request $request): RedirectResponse
    {
        return $this->guestCheckoutSubmit($request, $this->getCurrentLeadId(), $this->getCenterBase());
    }

    /**
     * Get cart count for the current lead or guest session.
     *
     * @param int|null $leadId
     *
     * @return int
     */
    public function getCartCount(?int $leadId): int
    {
        if (!$leadId) {
            return count(session('center_cart', []));
        }

        try {
            if (!Schema::hasTable('table_center_cart')) {
                return count(session('center_cart', []));
            }

            return DB::table('table_center_cart')->where('lead_id', $leadId)->count();
        } catch (Throwable) {
            return count(session('center_cart', []));
        }
    }

    /**
     * Get lead data for center frontend layout.
     *
     * @param int|null $leadId
     *
     * @return object|null
     */
    public function getLayoutLead(?int $leadId): ?object
    {
        if (!$leadId) {
            return null;
        }

        return DB::table('table_center_leads')->where('id', $leadId)->first();
    }

    /**
     * Display cart contents.
     *
     * @param int|null $leadId
     *
     * @return View
     */
    public function cart(?int $leadId): View
    {
        $this->migrateSessionCartToDb($leadId);
        $cartItems = $this->getCartItems($leadId);
        $courses = $this->couponService->getCoursesByIds($cartItems->pluck('khoa_hoc_id')->all());
        $total = $courses->sum('hoc_phi');

        return view('center.cart', compact('courses', 'total'));
    }

    /**
     * Add course to cart.
     *
     * @param int $courseId
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return RedirectResponse
     */
    public function addToCart(int $courseId, ?int $leadId, string $centerBase): RedirectResponse
    {
        $course = DB::table('table_center_khoa_hoc')->where('id', $courseId)->whereNull('deleted_at')->first();

        if (!$course) {
            return back()->with('flash_error', 'Khóa học không tồn tại.');
        }

        if ($this->isFreeCourse($course)) {
            return $this->enrollFree(
                $courseId,
                $leadId,
                $centerBase,
                (bool)session('is_center_sv'),
                config('app.is_center') ? '/hoc-vien' : '/sv/center'
            );
        }

        if ($leadId) {
            DB::table('table_center_cart')->insertOrIgnore([
                'lead_id' => $leadId,
                'khoa_hoc_id' => $courseId,
                'created_at' => now(),
            ]);
        } else {
            $cart = session('center_cart', []);

            if (!in_array($courseId, $cart, true)) {
                $cart[] = $courseId;
                session(['center_cart' => $cart]);
            }
        }

        if ('checkout' === request('redirect') && !$leadId) {
            return redirect($centerBase . '/mua-hang');
        }

        if ('checkout' === request('redirect')) {
            return $this->checkout(request(), $leadId, $centerBase);
        }

        return back()->with('flash_message', 'Đã thêm "' . $course->ten . '" vào giỏ hàng!');
    }

    /**
     * Remove a course from cart.
     *
     * @param int $courseId
     * @param int|null $leadId
     *
     * @return RedirectResponse
     */
    public function removeFromCart(int $courseId, ?int $leadId): RedirectResponse
    {
        if ($leadId) {
            DB::table('table_center_cart')
                ->where('lead_id', $leadId)
                ->where('khoa_hoc_id', $courseId)
                ->delete();
        } else {
            $cart = session('center_cart', []);
            $cart = array_values(array_diff($cart, [$courseId]));
            session(['center_cart' => $cart]);
        }

        return back()->with('flash_message', 'Đã xóa khỏi giỏ hàng.');
    }

    /**
     * Create checkout order from cart.
     *
     * @param Request $request
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return RedirectResponse
     */
    public function checkout(Request $request, ?int $leadId, string $centerBase): RedirectResponse
    {
        if (!$leadId) {
            return redirect($centerBase . '/mua-hang');
        }

        $this->migrateSessionCartToDb($leadId);
        $cartItemIds = DB::table('table_center_cart')
            ->where('lead_id', $leadId)
            ->pluck('khoa_hoc_id')
            ->toArray();

        if (empty($cartItemIds)) {
            return back()->with('flash_error', 'Giỏ hàng trống.');
        }

        $courses = $this->couponService->getCoursesByIds($cartItemIds);

        if ($courses->isEmpty()) {
            return back()->with('flash_error', 'Không tìm thấy khóa học.');
        }

        $couponCode = $request->input('coupon_code');
        $couponResult = $this->couponService->calculateForCourses($couponCode, $courses, false, $this->getLeadMasv($leadId));

        if ($couponCode && !$couponResult['ok']) {
            return back()->with('flash_error', $couponResult['msg']);
        }

        try {
            $orderId = DB::transaction(function () use ($leadId, $courses, $couponResult) {
                $appliedCouponCode = null;
                $discountAmount = 0;

                if (!empty($couponResult['coupon_code']) && (float)($couponResult['discount_amount'] ?? 0) > 0) {
                    $incremented = $this->couponService->markCouponUsed($couponResult['coupon_code']);

                    if (!$incremented) {
                        throw new Exception('Mã giảm giá đã hết lượt sử dụng.');
                    }

                    $appliedCouponCode = $couponResult['coupon_code'];
                    $discountAmount = (float)$couponResult['discount_amount'];
                }

                $total = $courses->sum('hoc_phi');
                $finalTotal = max(0, $total - $discountAmount);
                $isFreeOrder = $finalTotal <= 0;

                $orderId = $this->orderCodeService->createOrderWithUniqueCode([
                    'lead_id' => $leadId,
                    'tong_tien' => $total,
                    'giam_gia' => $discountAmount,
                    'thanh_toan' => $finalTotal,
                    'coupon_code' => $appliedCouponCode,
                    'discount_amount' => $discountAmount,
                    'phuong_thuc' => $isFreeOrder ? CenterOrderConstants::METHOD_FREE : CenterOrderConstants::METHOD_BANK_TRANSFER,
                    'trang_thai' => $isFreeOrder ? CenterOrderConstants::STATUS_CONFIRMED : CenterOrderConstants::STATUS_PENDING,
                    'loai_don' => CenterOrderConstants::resolveOrderType(false, $this->getLeadMasv($leadId)),
                    'confirmed_at' => $isFreeOrder ? now() : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->createOrderItems($orderId, $leadId, $courses, $isFreeOrder);
                $this->convertLeadForFreeOrder($isFreeOrder, $leadId, $orderId);

                DB::table('table_center_cart')->where('lead_id', $leadId)->delete();

                return $orderId;
            });

            session()->forget('center_cart');

            $guestOrders = (array)session('guest_orders', []);
            $guestOrders[] = (int)$orderId;
            session([
                'guest_orders' => array_values(array_unique($guestOrders)),
                'guest_order_id' => (int)$orderId,
            ]);

            return redirect($centerBase . '/thanh-toan/' . $orderId);
        } catch (Exception $e) {
            return back()->with('flash_error', $e->getMessage() ?: 'Không thể hoàn tất đặt hàng.');
        }
    }

    /**
     * Show checkout payment page.
     *
     * @param int $orderId
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return View|RedirectResponse
     */
    public function checkoutShow(int $orderId, ?int $leadId, string $centerBase): View|RedirectResponse
    {
        if (!$leadId) {
            return redirect($centerBase . '/dang-nhap');
        }

        $this->upgradeConvertedSessionIfNeeded((bool)session('is_center_sv'), $leadId);
        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('lead_id', $leadId)
            ->first();

        if (!$order) {
            abort(404);
        }

        $items = DB::table('table_center_order_items as oi')
            ->leftJoin('table_center_khoa_hoc as kh', 'kh.id', '=', 'oi.khoa_hoc_id')
            ->where('oi.order_id', $orderId)
            ->select('oi.*', 'kh.thumbnail_url')
            ->get();

        if ('confirmed' === $order->trang_thai) {
            foreach ($items as $item) {
                $item->classes = DB::table('table_center_lophocphan as lhp')
                    ->leftJoin('table_giangvien as gv', 'gv.id', '=', 'lhp.id_gv')
                    ->where('lhp.khoa_hoc_id', $item->khoa_hoc_id)
                    ->select('lhp.ten_lop', 'lhp.lich_hoc', 'lhp.phong', DB::raw("CONCAT(gv.hodem, ' ', gv.ten) as gv_name"), 'gv.email as gv_email')
                    ->get();
            }
        }

        return view('center.checkout', array_merge(
            $this->getPaymentDisplayData($order),
            [
                'order' => $order,
                'items' => $items,
                'contactInfo' => $this->getContactInfo(),
            ]
        ));
    }

    /**
     * Display order history.
     *
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return View|RedirectResponse
     */
    public function orderHistory(?int $leadId, string $centerBase): View|RedirectResponse
    {
        if (!$leadId) {
            return redirect($centerBase . '/dang-nhap');
        }

        $orders = DB::table('table_center_orders')
            ->where('lead_id', $leadId)
            ->orderByDesc('created_at')
            ->get();

        foreach ($orders as $order) {
            $order->items = DB::table('table_center_order_items')
                ->where('order_id', $order->id)
                ->get();
        }

        return view('center.orders', compact('orders'));
    }

    /**
     * Validate coupon for current cart.
     *
     * @param Request $request
     * @param int|null $leadId
     *
     * @return JsonResponse
     */
    public function validateCoupon(Request $request, ?int $leadId): JsonResponse
    {
        $this->migrateSessionCartToDb($leadId);
        $cartItems = $this->getCartItems($leadId);
        $courses = $this->couponService->getCoursesByIds($cartItems->pluck('khoa_hoc_id')->all());

        return response()->json(
            $this->couponService->calculateForCourses($request->input('code'), $courses, false, $this->getLeadMasv($leadId))
        );
    }

    /**
     * Display wishlist page.
     *
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return View|RedirectResponse
     */
    public function wishlistPage(?int $leadId, string $centerBase): View|RedirectResponse
    {
        if (!$leadId && !session('is_center_sv')) {
            return redirect($centerBase . '/dang-nhap');
        }

        $wishlistIds = $this->frontendHandler->getWishlistCourseIds($leadId);
        $courses = !empty($wishlistIds)
            ? $this->couponService->getCoursesByIds($wishlistIds)
            : collect();

        return view('center.wishlist', compact('courses', 'wishlistIds'));
    }

    /**
     * Upload payment proof for an order.
     *
     * @param Request $request
     * @param int $orderId
     * @param int|null $leadId
     *
     * @return RedirectResponse
     */
    public function uploadProof(Request $request, int $orderId, ?int $leadId): RedirectResponse
    {
        if (!$leadId) {
            abort(403);
        }

        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('lead_id', $leadId)
            ->first();

        if (!$order) {
            abort(404);
        }

        if ('pending' !== $order->trang_thai) {
            return back()->with('flash_error', 'Chỉ có thể tải lên chứng từ cho đơn hàng đang chờ thanh toán.');
        }

        $request->validate([
            'payment_proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'phuong_thuc' => 'nullable|string|in:bank_transfer,momo,vnpay,payos',
            'bank_ref' => 'nullable|string|max:100',
        ]);

        if (!$request->hasFile('payment_proof') && !$request->filled('bank_ref')) {
            return back()->with('flash_error', 'Vui lòng tải lên chứng từ hoặc nhập mã giao dịch.');
        }

        DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('trang_thai', 'pending')
            ->update(
                $this->buildPaymentProofUpdateData($request)
            );

        return back()->with('flash_message', 'Đã ghi nhận thanh toán! Chúng tôi sẽ xác nhận trong vòng 24h.');
    }

    /**
     * Convert lead for free order when needed.
     *
     * @param bool $isFreeOrder
     * @param int $leadId
     * @param int $orderId
     *
     * @return void
     */
    public function convertLeadForFreeOrder(bool $isFreeOrder, int $leadId, int $orderId): void
    {
        if (!$isFreeOrder) {
            return;
        }

        $this->convertLeadAndEnroll($leadId, $orderId);
    }

    /**
     * Upgrade session for a converted lead when needed.
     *
     * @param bool $isCenterStudentSession
     * @param int $leadId
     *
     * @return void
     */
    public function upgradeConvertedSessionIfNeeded(bool $isCenterStudentSession, int $leadId): void
    {
        if ($isCenterStudentSession) {
            return;
        }

        $lead = DB::table('table_center_leads')->where('id', $leadId)->first();

        if (!$lead || empty($lead->converted_to_masv)) {
            return;
        }

        $this->conversionService->upgradeSessionToSv($lead);
    }

    /**
     * Enroll lead in a free course.
     *
     * @param int $courseId
     * @param int|null $leadId
     * @param string $centerBase
     * @param bool $isCenterStudent
     * @param string $studentBase
     *
     * @return RedirectResponse
     */
    public function enrollFree(
        int $courseId,
        ?int $leadId,
        string $centerBase,
        bool $isCenterStudent = false,
        string $studentBase = '/hoc-vien'
    ): RedirectResponse {

        if (!$leadId) {

            if ($isCenterStudent && session('masv')) {
                $student = $this->studentRepository->findStudentByMasv((string)session('masv'));

                if ($student) {
                    $leadId = $this->studentRepository->getOrCreateConvertedLeadId($student);
                    session(['center_lead_id' => $leadId]);
                }
            }
        }

        if (!$leadId) {

            if ($isCenterStudent) {

                return redirect($studentBase . '/tat-ca-khoa-hoc')
                    ->with('flash_error', 'Tài khoản chưa liên kết hồ sơ khóa học. Vui lòng liên hệ trung tâm để được hỗ trợ đăng ký.');
            }

            return redirect($centerBase . '/dang-nhap')->with('flash_error', 'Vui lòng đăng nhập để đăng ký.');
        }

        $course = DB::table('table_center_khoa_hoc')
            ->where('id', $courseId)
            ->whereNull('deleted_at')
            ->first();

        if (!$course) {

            return back()->with('flash_error', 'Khóa học không tồn tại.');
        }

        if (!$this->isFreeCourse($course)) {

            return back()->with('flash_error', 'Khóa học này không miễn phí.');
        }

        $existing = DB::table('table_center_course_access')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $courseId)
            ->where('is_active', 1)
            ->first();

        if ($existing) {

            return back()->with('flash_message', 'Bạn đã đăng ký khóa học này rồi!');
        }

        DB::table('table_center_course_access')->insert([
            'lead_id' => $leadId,
            'khoa_hoc_id' => $courseId,
            'order_id' => null,
            'access_type' => 'free',
            'granted_at' => now(),
            'is_active' => 1,
        ]);

        $this->convertLeadAndEnroll($leadId);

        DB::table('table_center_cart')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $courseId)
            ->delete();

        return back()->with('flash_message', 'Đăng ký thành công! Bạn đã có quyền truy cập khóa học "' . $course->ten . '".');
    }

    /**
     * Display quick checkout page.
     *
     * @param Request $request
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return View|RedirectResponse
     */
    public function guestCheckoutPage(Request $request, ?int $leadId, string $centerBase): View|RedirectResponse
    {
        $isLoggedIn = (bool)$leadId;
        $lead = null;
        $courseId = $request->query('course_id');
        $lastVatOrder = null;

        if ($isLoggedIn) {
            $lead = DB::table('table_center_leads')->where('id', $leadId)->first();
            $this->addCourseToLeadCartWhenNeeded($leadId, $courseId);

            $cartIds = DB::table('table_center_cart')
                ->where('lead_id', $leadId)
                ->pluck('khoa_hoc_id')
                ->toArray();

            $lastVatOrder = DB::table('table_center_orders')
                ->where('lead_id', $leadId)
                ->where('vat_requested', 1)
                ->orderByDesc('id')
                ->first();
        } else {
            $cartIds = $this->addCourseToSessionCartWhenNeeded($courseId);
        }

        if (empty($cartIds)) {
            return redirect($centerBase . '/khoa-hoc')
                ->with('flash_error', 'Giỏ hàng trống.');
        }

        $courses = $this->getPaidCheckoutCourses($cartIds);

        if ($courses->isEmpty()) {
            return redirect($centerBase . '/khoa-hoc')
                ->with('flash_error', 'Không có khóa học nào cần thanh toán.');
        }

        $total = $courses->sum('hoc_phi');
        $couponCode = $request->query('coupon');
        $couponResult = $this->couponService->calculateForCourses($couponCode, $courses, false, $this->getLeadMasv($leadId));
        $discountAmount = $couponResult['discount_amount'];
        $finalTotal = $couponResult['final_total'];
        $couponInfo = $couponResult['coupon'] ? (object)$couponResult['coupon'] : null;

        $payosEnabled = !empty(config('services.payos.client_id'))
            && !empty(config('services.payos.api_key'))
            && !empty(config('services.payos.checksum_key'));
        $momoEnabled = setting('center.momo_enabled')
            && setting('center.momo_partner_code')
            && setting('center.momo_access_key')
            && setting('center.momo_secret_key');

        return view('center.guest_checkout', compact(
            'courses', 'total', 'payosEnabled', 'momoEnabled', 'isLoggedIn', 'lead',
            'lastVatOrder', 'discountAmount', 'finalTotal', 'couponInfo'
        ));
    }

    /**
     * Check whether guest contact can continue checkout.
     *
     * @param Request $request
     * @param int|null $leadId
     *
     * @return JsonResponse
     */
    public function checkGuestContact(Request $request, ?int $leadId): JsonResponse
    {
        if ($leadId) {
            return response()->json([
                'exists' => false,
                'fields' => [],
            ]);
        }

        $request->validate([
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        return response()->json([
            'exists' => false,
            'fields' => [],
        ]);
    }

    /**
     * Process quick checkout form submission.
     *
     * @param Request $request
     * @param int|null $leadId
     * @param string $centerBase
     *
     * @return RedirectResponse
     */
    public function guestCheckoutSubmit(Request $request, ?int $leadId, string $centerBase): RedirectResponse
    {
        $orderId = $leadId
            ? $this->createLoggedInGuestOrder($request, $leadId)
            : $this->createAnonymousGuestOrder($request);

        $guestOrders = (array)session('guest_orders', []);
        $guestOrders[] = (int)$orderId;
        session([
            'guest_orders' => array_values(array_unique($guestOrders)),
            'guest_order_id' => (int)$orderId,
        ]);

        if ('momo' === $request->phuong_thuc) {
            return redirect($centerBase . '/thanh-toan/' . $orderId . '/momo');
        }

        return redirect($centerBase . '/thanh-toan/' . $orderId . '/bank-transfer');
    }

    /**
     * Get current center lead id.
     *
     * @return int|null
     */
    private function getCurrentLeadId(): ?int
    {
        $leadId = session('center_lead_id');

        if (!$leadId && session('is_center_sv') && session('masv')) {
            $leadId = DB::table('table_center_leads')
                ->where('converted_to_masv', session('masv'))
                ->value('id');

            if ($leadId) {
                session(['center_lead_id' => (int)$leadId]);
            }
        }

        return $leadId ? (int)$leadId : null;
    }

    /**
     * Get converted student code for a lead.
     *
     * @param int|null $leadId
     *
     * @return string|null
     */
    private function getLeadMasv(?int $leadId): ?string
    {
        if (session('is_center_sv') && session('masv')) {
            return (string)session('masv');
        }

        if (!$leadId) {
            return null;
        }

        $masv = DB::table('table_center_leads')
            ->where('id', $leadId)
            ->value('converted_to_masv');

        return $masv ? (string)$masv : null;
    }

    /**
     * Get center base path.
     *
     * @return string
     */
    private function getCenterBase(): string
    {
        return config('app.is_center') ? '' : '/center';
    }

    /**
     * Get cart items.
     *
     * @param int|null $leadId
     *
     * @return Collection
     */
    private function getCartItems(?int $leadId): Collection
    {
        if ($leadId) {
            return DB::table('table_center_cart')->where('lead_id', $leadId)->get();
        }

        return collect(session('center_cart', []))
            ->map(fn ($id) => (object)['khoa_hoc_id' => $id]);
    }

    /**
     * Migrate session cart into lead cart.
     *
     * @param int|null $leadId
     *
     * @return void
     */
    private function migrateSessionCartToDb(?int $leadId): void
    {
        if (!$leadId) {
            return;
        }

        $sessionCart = session('center_cart', []);

        if (empty($sessionCart)) {
            return;
        }

        foreach ($sessionCart as $courseId) {
            DB::table('table_center_cart')->insertOrIgnore([
                'lead_id' => $leadId,
                'khoa_hoc_id' => (int)$courseId,
                'created_at' => now(),
            ]);
        }

        session()->forget('center_cart');
    }

    /**
     * Generate a unique order code.
     *
     * @return string
     */
    private function generateOrderCode(): string
    {
        return $this->orderCodeService->generate();
    }

    /**
     * Create order items and grant free access when needed.
     *
     * @param int $orderId
     * @param int $leadId
     * @param Collection $courses
     * @param bool $isFreeOrder
     *
     * @return void
     */
    private function createOrderItems(int $orderId, int $leadId, Collection $courses, bool $isFreeOrder): void
    {
        foreach ($courses as $course) {
            DB::table('table_center_order_items')->insert([
                'order_id' => $orderId,
                'khoa_hoc_id' => $course->id,
                'ten_khoa_hoc' => $course->ten,
                'don_gia' => $course->hoc_phi ?? 0,
                'so_luong' => 1,
                'thanh_tien' => $course->hoc_phi ?? 0,
                'created_at' => now(),
            ]);

            if ($isFreeOrder) {
                DB::table('table_center_course_access')->updateOrInsert(
                    ['lead_id' => $leadId, 'khoa_hoc_id' => $course->id],
                    [
                        'order_id' => $orderId,
                        'access_type' => 'free',
                        'granted_at' => now(),
                        'is_active' => 1,
                    ]
                );
            }
        }
    }

    /**
     * Get payment display data.
     *
     * @param object $order
     *
     * @return array
     */
    private function getPaymentDisplayData(object $order): array
    {
        $bankInfo = [
            'bank_name' => setting('center.bank_name', env('CENTER_BANK_NAME', 'VCB')),
            'bank_account' => setting('center.bank_account', env('CENTER_BANK_ACCOUNT', '')),
            'bank_holder' => setting('center.bank_holder', env('CENTER_BANK_HOLDER', '')),
            'bank_branch' => setting('center.bank_branch', env('CENTER_BANK_BRANCH', '')),
        ];
        $qrContent = 'Thanh toan ' . $order->order_code;
        $vietQrUrl = "https://img.vietqr.io/image/{$bankInfo['bank_name']}-{$bankInfo['bank_account']}-compact.png?amount={$order->thanh_toan}&addInfo=" . urlencode($qrContent);
        $momoPhone = setting('center.momo_phone', env('CENTER_MOMO_PHONE', ''));
        $momoName = setting('center.momo_name', env('CENTER_MOMO_NAME', ''));
        $momoQrUrl = '';

        if ($momoPhone) {
            $momoContent = "2|99|{$momoPhone}||{$momoName}|E|{$order->thanh_toan}|{$order->order_code}";
            $momoQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($momoContent);
        }

        $zalopayPhone = setting('center.zalopay_phone', env('CENTER_ZALOPAY_PHONE', ''));
        $zalopayName = setting('center.zalopay_name', env('CENTER_ZALOPAY_NAME', ''));
        $zalopayQrUrl = '';

        if ($zalopayPhone) {
            $zalopayContent = "https://social.zalopay.vn/transfer/{$zalopayPhone}?amount={$order->thanh_toan}&note={$order->order_code}";
            $zalopayQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' . urlencode($zalopayContent);
        }

        return compact(
            'bankInfo',
            'vietQrUrl',
            'momoPhone',
            'momoName',
            'momoQrUrl',
            'zalopayPhone',
            'zalopayName',
            'zalopayQrUrl'
        );
    }

    /**
     * Get contact information.
     *
     * @return array
     */
    private function getContactInfo(): array
    {
        return [
            'email' => setting('center.contact_email', ''),
            'phone' => setting('center.contact_phone', ''),
            'address' => setting('center.address', ''),
        ];
    }

    /**
     * Build payment proof update data.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildPaymentProofUpdateData(Request $request): array
    {
        $updateData = [
            'trang_thai' => 'paid',
            'updated_at' => now(),
        ];

        $allowedMethods = [
            CenterOrderConstants::METHOD_BANK_TRANSFER,
            CenterOrderConstants::METHOD_MOMO,
            CenterOrderConstants::METHOD_VNPAY,
            CenterOrderConstants::METHOD_PAYOS,
        ];

        if ($request->filled('phuong_thuc') && in_array($request->phuong_thuc, $allowedMethods, true)) {
            $updateData['phuong_thuc'] = $request->phuong_thuc;
        }

        if ($request->hasFile('payment_proof') && $request->file('payment_proof')->isValid()) {
            $updateData['payment_proof'] = $this->storePaymentProof($request);
        }

        if ($request->filled('bank_ref')) {
            $updateData['bank_ref'] = strip_tags((string)$request->bank_ref);
        }

        return $updateData;
    }

    /**
     * Store payment proof and return public URL.
     *
     * @param Request $request
     *
     * @return string
     */
    private function storePaymentProof(Request $request): string
    {
        try {
            $path = $request->file('payment_proof')->store('payment_proofs', 'r2');
            /** @var FilesystemAdapter $disk */
            $disk = Storage::disk('r2');

            return $disk->url($path);
        } catch (Exception $e) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');

            return '/storage/' . $path;
        }
    }

    /**
     * Convert lead to student and enroll purchased classes.
     *
     * @param int $leadId
     * @param int|null $orderId
     *
     * @return string|null
     */
    private function convertLeadAndEnroll(int $leadId, ?int $orderId = null): ?string
    {
        $masv = $this->conversionService->convertLead($leadId);

        if ($masv) {
            $this->conversionService->enrollInPurchasedClasses($masv, $leadId, $orderId);
        }

        return $masv;
    }

    /**
     * Check whether course is free.
     *
     * @param object $course
     *
     * @return bool
     */
    private function isFreeCourse(object $course): bool
    {
        return (($course->hoc_phi ?? 0) <= 0) || (($course->access_type ?? '') === 'free');
    }

    /**
     * Add course to lead cart when needed.
     *
     * @param int $leadId
     * @param mixed $courseId
     *
     * @return void
     */
    private function addCourseToLeadCartWhenNeeded(int $leadId, mixed $courseId): void
    {
        if (!$courseId) {
            return;
        }

        $exists = DB::table('table_center_cart')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $courseId)
            ->exists();

        if ($exists) {
            return;
        }

        DB::table('table_center_cart')->insert([
            'lead_id' => $leadId,
            'khoa_hoc_id' => (int)$courseId,
            'created_at' => now(),
        ]);
    }

    /**
     * Add course to session cart when needed.
     *
     * @param mixed $courseId
     *
     * @return array
     */
    private function addCourseToSessionCartWhenNeeded(mixed $courseId): array
    {
        $cartIds = session('center_cart', []);

        if ($courseId && !in_array((int)$courseId, $cartIds)) {
            $cartIds[] = (int)$courseId;
            session(['center_cart' => $cartIds]);
        }

        return $cartIds;
    }

    /**
     * Get paid checkout courses.
     *
     * @param array $cartIds
     *
     * @return mixed
     */
    private function getPaidCheckoutCourses(array $cartIds): Collection
    {
        return DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereIn('kh.id', $cartIds)
            ->whereNull('kh.deleted_at')
            ->where(function ($query) {
                $query->where('kh.hoc_phi', '>', 0)
                    ->where(function ($subQuery) {
                        $subQuery->whereNull('kh.access_type')
                            ->orWhere('kh.access_type', '!=', 'free');
                    });
            })
            ->select('kh.*', 'ct.ten as program_name')
            ->get();
    }

    /**
     * Create quick checkout order for a logged-in lead.
     *
     * @param Request $request
     * @param int $leadId
     *
     * @return int
     */
    private function createLoggedInGuestOrder(Request $request, int $leadId): int
    {
        $request->validate([
            'phuong_thuc' => 'required|in:momo,bank_transfer',
            'vat_company_name' => 'required_if:vat_requested,1|nullable|string|max:255',
            'vat_tax_code' => 'required_if:vat_requested,1|nullable|string|max:50',
            'vat_address' => 'required_if:vat_requested,1|nullable|string|max:1000',
            'vat_email' => 'required_if:vat_requested,1|nullable|email|max:255',
        ]);

        $cartIds = DB::table('table_center_cart')
            ->where('lead_id', $leadId)
            ->pluck('khoa_hoc_id')
            ->toArray();

        if (empty($cartIds)) {
            throw new HttpResponseException(back()->with('flash_error', 'Giỏ hàng trống.'));
        }

        $this->ensureCoursesAreNotOwned($leadId, $cartIds);

        $orderId = $this->guestCheckoutHandler->createGuestOrder($leadId, $cartIds, $this->buildGuestInfo($request), $request->input('coupon_code'));

        if (!$orderId) {
            throw new HttpResponseException(back()->with('flash_error', 'Không thể tạo đơn hàng.'));
        }

        DB::table('table_center_orders')->where('id', $orderId)->update([
            'is_guest_checkout' => 0,
            'loai_don' => CenterOrderConstants::resolveOrderType(false, $this->getLeadMasv($leadId)),
        ]);

        DB::table('table_center_cart')->where('lead_id', $leadId)->delete();

        return $orderId;
    }

    /**
     * Create quick checkout order for an anonymous guest.
     *
     * @param Request $request
     *
     * @return int
     */
    private function createAnonymousGuestOrder(Request $request): int
    {
        $request->validate([
            'ho_ten' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'phuong_thuc' => 'required|in:momo,bank_transfer',
            'vat_company_name' => 'required_if:vat_requested,1|nullable|string|max:255',
            'vat_tax_code' => 'required_if:vat_requested,1|nullable|string|max:50',
            'vat_address' => 'required_if:vat_requested,1|nullable|string|max:1000',
            'vat_email' => 'required_if:vat_requested,1|nullable|email|max:255',
        ]);

        $cartIds = session('center_cart', []);

        if (empty($cartIds)) {
            throw new HttpResponseException(back()->with('flash_error', 'Giỏ hàng trống.'));
        }

        $leadResult = $this->guestCheckoutHandler->findOrCreateLead(
            $request->ho_ten,
            $request->phone,
            $request->email
        );
        $leadId = $leadResult['lead_id'];

        $this->ensureCoursesAreNotOwned($leadId, $cartIds);

        if ($leadResult['is_new'] && $leadResult['password']) {
            session(['guest_temp_pw_' . $leadId => $leadResult['password']]);
        }

        $orderId = $this->guestCheckoutHandler->createGuestOrder($leadId, $cartIds, $this->buildGuestInfo($request), $request->input('coupon_code'));

        if (!$orderId) {
            throw new HttpResponseException(back()->with('flash_error', 'Không thể tạo đơn hàng.'));
        }

        if ($leadResult['is_new'] && $leadResult['password']) {
            DB::table('table_center_orders')->where('id', $orderId)->update([
                'guest_temp_password' => encrypt($leadResult['password']),
            ]);
        }

        session()->forget('center_cart');

        return $orderId;
    }

    /**
     * Build guest order information.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildGuestInfo(Request $request): array
    {
        return [
            'phuong_thuc' => $request->phuong_thuc,
            'ghi_chu' => $request->ghi_chu,
            'vat_requested' => $request->has('vat_requested'),
            'vat_company_name' => $request->vat_company_name,
            'vat_tax_code' => $request->vat_tax_code,
            'vat_address' => $request->vat_address,
            'vat_email' => $request->vat_email,
            'vat_phone' => $request->vat_phone,
        ];
    }

    /**
     * Ensure the requested courses are not already owned by the lead.
     *
     * @param int $leadId
     * @param array $courseIds
     *
     * @return void
     */
    private function ensureCoursesAreNotOwned(int $leadId, array $courseIds): void
    {
        $ownedCourseIds = $this->getOwnedCourseIdsForLead($leadId, $courseIds);

        if (empty($ownedCourseIds)) {
            return;
        }

        $courseNames = DB::table('table_center_khoa_hoc')
            ->whereIn('id', $ownedCourseIds)
            ->pluck('ten')
            ->filter()
            ->implode(', ');

        $message = 'Người dùng này đã sở hữu khóa học' . ($courseNames ? ': ' . $courseNames : '') . ' rồi.';

        throw new HttpResponseException(
            back()
                ->with('flash_error', $message)
                ->withInput()
        );
    }

    /**
     * Get owned course ids for a lead.
     *
     * @param int $leadId
     * @param array $courseIds
     *
     * @return array
     */
    private function getOwnedCourseIdsForLead(int $leadId, array $courseIds): array
    {
        $courseIds = collect($courseIds)
            ->map(fn ($id) => (int)$id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($courseIds)) {
            return [];
        }

        $lead = DB::table('table_center_leads')->where('id', $leadId)->first();
        $leadIds = collect([$leadId]);

        if ($lead && !empty($lead->converted_to_masv)) {
            $leadIds = DB::table('table_center_leads')
                ->where('converted_to_masv', $lead->converted_to_masv)
                ->pluck('id')
                ->push($leadId)
                ->unique()
                ->values();
        }

        $ownedByAccess = DB::table('table_center_course_access')
            ->whereIn('lead_id', $leadIds->all())
            ->whereIn('khoa_hoc_id', $courseIds)
            ->where('is_active', 1)
            ->pluck('khoa_hoc_id');

        $ownedByEnrollment = collect();

        if ($lead && !empty($lead->converted_to_masv)) {
            $ownedByEnrollment = DB::table('table_center_sv_lophocphan as sv')
                ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
                ->where('sv.masv', $lead->converted_to_masv)
                ->where('sv.trang_thai', 0)
                ->whereNull('lhp.deleted_at')
                ->whereIn('lhp.khoa_hoc_id', $courseIds)
                ->pluck('lhp.khoa_hoc_id');
        }

        return $ownedByAccess
            ->merge($ownedByEnrollment)
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Build validation errors for existing contacts.
     *
     * @param array $existingFields
     *
     * @return array
     */
    private function buildExistingContactErrors(array $existingFields): array
    {
        $errors = [];

        if (!empty($existingFields['phone'])) {
            $errors['phone'] = 'Số điện thoại đã tồn tại trong quản lý học viên.';
        }

        if (!empty($existingFields['email'])) {
            $errors['email'] = 'Email đã tồn tại trong quản lý học viên.';
        }

        return $errors;
    }

    /**
     * Get existing center student contact fields.
     *
     * @param string|null $phone
     * @param string|null $email
     *
     * @return array
     */
    private function getExistingStudentContactFields(?string $phone, ?string $email): array
    {
        $fields = [];
        $normalizedPhone = $this->frontendHandler->normalizePhone($phone);
        $normalizedEmail = $email ? mb_strtolower(trim($email)) : null;

        if ($normalizedPhone && $this->frontendHandler->centerStudentExistsByPhone($normalizedPhone)) {
            $fields['phone'] = true;
        }

        if ($normalizedEmail && $this->frontendHandler->centerStudentExistsByEmail($normalizedEmail)) {
            $fields['email'] = true;
        }

        return $fields;
    }
}
