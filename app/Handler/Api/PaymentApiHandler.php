<?php

namespace App\Handler\Api;

use App\Constants\CenterOrderConstants;
use App\Services\Center\CenterCouponService;
use App\Services\Center\CenterOrderCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentApiHandler
{
    public function __construct(
        private readonly CenterCouponService $couponService,
        private readonly CenterOrderCodeService $orderCodeService
    ) {
    }

    /**
     * Return cart response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function cartResponse(Request $request): JsonResponse
    {
        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        return $this->successResponse($this->getCart($leadId));
    }

    /**
     * Return add to cart response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function addToCartResponse(Request $request): JsonResponse
    {
        $request->validate([
            'khoa_hoc_id' => 'required|integer|exists:table_center_khoa_hoc,id',
        ]);

        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        $result = $this->addToCart($leadId, (int)$request->input('khoa_hoc_id'));

        if (!$result['success']) {
            return $this->errorResponse($result['message'], 422);
        }

        return $this->successResponse(null, $result['message']);
    }

    /**
     * Return remove from cart response.
     *
     * @param Request $request
     * @param int $cartItemId
     *
     * @return JsonResponse
     */
    public function removeFromCartResponse(Request $request, int $cartItemId): JsonResponse
    {
        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        $this->removeFromCart($leadId, $cartItemId);

        return $this->successResponse(null, 'Đã xóa khỏi giỏ hàng');
    }

    /**
     * Return apply coupon response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function applyCouponResponse(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        $result = $this->applyCoupon($request->input('code'), $leadId);

        if (!$result['valid']) {
            return $this->errorResponse($result['message'], 422);
        }

        return $this->successResponse($result);
    }

    /**
     * Return checkout response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkoutResponse(Request $request): JsonResponse
    {
        $request->validate([
            'phuong_thuc' => 'required|in:bank_transfer,vnpay,momo',
            'coupon_code' => 'nullable|string|max:50',
            'ghi_chu' => 'nullable|string|max:500',
        ]);

        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        $result = $this->checkout($leadId, $request->all());

        if (!$result['success']) {
            return $this->errorResponse($result['message'], 422);
        }

        return $this->successResponse($result['data'], 'Đặt hàng thành công');
    }

    /**
     * Return orders response.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function ordersResponse(Request $request): JsonResponse
    {
        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        return $this->successResponse($this->getOrders($leadId));
    }

    /**
     * Return order detail response.
     *
     * @param Request $request
     * @param int $orderId
     *
     * @return JsonResponse
     */
    public function orderDetailResponse(Request $request, int $orderId): JsonResponse
    {
        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        $data = $this->getOrderDetail($leadId, $orderId);

        if (!$data) {
            return $this->errorResponse('Đơn hàng không tồn tại', 404);
        }

        return $this->successResponse($data);
    }

    /**
     * Return cancel order response.
     *
     * @param Request $request
     * @param int $orderId
     *
     * @return JsonResponse
     */
    public function cancelOrderResponse(Request $request, int $orderId): JsonResponse
    {
        $leadId = $this->resolveLeadId($request);

        if (!$leadId) {
            return $this->errorResponse('Không tìm thấy tài khoản', 403);
        }

        $ok = $this->cancelOrder($leadId, $orderId);

        if (!$ok) {
            return $this->errorResponse('Không thể hủy đơn hàng', 422);
        }

        return $this->successResponse(null, 'Đã hủy đơn hàng');
    }

    /**
     * Get cart items with course info.
     *
     * @param int $leadId
     *
     * @return array
     */
    public function getCart(int $leadId): array
    {
        $items = DB::table('table_center_cart AS c')
            ->join('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->where('c.lead_id', $leadId)
            ->whereNull('kh.deleted_at')
            ->select('c.id', 'kh.id AS khoa_hoc_id', 'kh.ten', 'kh.thumbnail', 'kh.hoc_phi', 'kh.rating', 'c.created_at')
            ->orderBy('c.created_at', 'desc')
            ->get();

        $total = $items->sum(fn ($i) => (float)($i->hoc_phi ?? 0));

        return [
            'items' => $items->map(fn ($i) => [
                'id' => $i->id,
                'khoa_hoc_id' => $i->khoa_hoc_id,
                'name' => $i->ten,
                'thumbnail' => $i->thumbnail,
                'price' => (float)($i->hoc_phi ?? 0),
                'rating' => (float)($i->rating ?? 0),
            ])->values(),
            'total' => $total,
            'item_count' => $items->count(),
        ];
    }

    /**
     * Add a course to cart.
     *
     * @param int $leadId
     * @param int $khoaHocId
     *
     * @return array
     */
    public function addToCart(int $leadId, int $khoaHocId): array
    {
        $exists = DB::table('table_center_cart')
            ->where('lead_id', $leadId)
            ->where('khoa_hoc_id', $khoaHocId)
            ->exists();

        if ($exists) {
            return ['success' => false, 'message' => 'Khóa học đã có trong giỏ hàng'];
        }

        DB::table('table_center_cart')->insert([
            'lead_id' => $leadId,
            'khoa_hoc_id' => $khoaHocId,
            'created_at' => now(),
        ]);

        return ['success' => true, 'message' => 'Đã thêm vào giỏ hàng'];
    }

    /**
     * Remove a cart item.
     *
     * @param int $leadId
     * @param int $cartItemId
     *
     * @return void
     */
    public function removeFromCart(int $leadId, int $cartItemId): void
    {
        DB::table('table_center_cart')
            ->where('id', $cartItemId)
            ->where('lead_id', $leadId)
            ->delete();
    }

    /**
     * Resolve lead id from authenticated user.
     *
     * @param Request $request
     *
     * @return int|null
     */
    public function resolveLeadId(Request $request): ?int
    {
        $user = $request->user();
        $masv = $user->masv ?? null;
        $email = $user->email ?? null;

        if (!$masv && !$email) {
            return null;
        }

        $lead = DB::table('table_center_leads')
            ->where(function ($query) use ($masv, $email) {
                if ($masv) {
                    $query->where('converted_to_masv', $masv);
                }

                if ($email) {
                    $query->orWhere('email', $email);
                }
            })
            ->value('id');

        if ($lead) {
            return (int)$lead;
        }

        return (int)DB::table('table_center_leads')->insertGetId([
            'email' => $email,
            'ho_ten' => trim(($user->hodem ?? '') . ' ' . ($user->ten ?? '')),
            'phone' => $user->dienthoai ?? null,
            'converted_to_masv' => $masv,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Validate and apply coupon code.
     *
     * @param string $code
     * @param int $leadId
     *
     * @return array
     */
    public function applyCoupon(string $code, int $leadId): array
    {
        $courseIds = DB::table('table_center_cart')
            ->where('lead_id', $leadId)
            ->pluck('khoa_hoc_id')
            ->toArray();
        $result = $this->couponService->calculateForCourseIds($code, $courseIds, false, false, $this->getLeadMasv($leadId));

        return [
            'valid' => $result['ok'],
            'code' => $result['coupon_code'],
            'coupon' => $result['coupon'],
            'subtotal' => $result['subtotal'],
            'discount' => $result['discount_amount'],
            'final_total' => $result['final_total'],
            'message' => $result['message'],
        ];
    }

    /**
     * Checkout from cart and create order.
     *
     * @param int $leadId
     * @param array $data
     *
     * @return array
     */
    public function checkout(int $leadId, array $data): array
    {
        $cartItems = DB::table('table_center_cart AS c')
            ->join('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->where('c.lead_id', $leadId)
            ->select('c.id AS cart_id', 'kh.id AS khoa_hoc_id', 'kh.ten', 'kh.hoc_phi')
            ->get();

        if ($cartItems->isEmpty()) {
            return ['success' => false, 'message' => 'Giỏ hàng trống'];
        }

        $couponCode = $data['coupon_code'] ?? null;
        $courses = $this->couponService->getCoursesByIds($cartItems->pluck('khoa_hoc_id')->all());
        $couponResult = $this->couponService->calculateForCourses($couponCode, $courses, false, $this->getLeadMasv($leadId));

        if ($couponCode && !$couponResult['ok']) {
            return ['success' => false, 'message' => $couponResult['message']];
        }

        return DB::transaction(function () use ($cartItems, $couponResult, $data, $leadId) {
            $total = $cartItems->sum(fn ($i) => (float)($i->hoc_phi ?? 0));
            $discount = (float)($couponResult['discount_amount'] ?? 0);
            $appliedCouponCode = null;

            if (!empty($couponResult['coupon_code']) && $discount > 0) {
                $incremented = $this->couponService->markCouponUsed($couponResult['coupon_code']);

                if (!$incremented) {
                    return ['success' => false, 'message' => 'Mã giảm giá đã hết lượt sử dụng.'];
                }

                $appliedCouponCode = strtoupper(trim($couponResult['coupon_code']));
            }

            $finalTotal = max(0, $total - $discount);

            $orderCode = '';
            $orderId = $this->orderCodeService->createOrderWithUniqueCode([
                'lead_id' => $leadId,
                'tong_tien' => $total,
                'giam_gia' => $discount,
                'thanh_toan' => $finalTotal,
                'coupon_code' => $appliedCouponCode,
                'discount_amount' => $discount,
                'phuong_thuc' => $data['phuong_thuc'] ?? CenterOrderConstants::METHOD_BANK_TRANSFER,
                'trang_thai' => CenterOrderConstants::STATUS_PENDING,
                'loai_don' => CenterOrderConstants::resolveOrderType(false, $this->getLeadMasv($leadId)),
                'ghi_chu' => $data['ghi_chu'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ], $orderCode);

            if (empty($orderCode)) {
                $orderCode = (string)DB::table('table_center_orders')->where('id', $orderId)->value('order_code');
            }

            foreach ($cartItems as $item) {
                DB::table('table_center_order_items')->insert([
                    'order_id' => $orderId,
                    'khoa_hoc_id' => $item->khoa_hoc_id,
                    'ten_khoa_hoc' => $item->ten,
                    'don_gia' => $item->hoc_phi ?? 0,
                    'so_luong' => 1,
                    'thanh_tien' => $item->hoc_phi ?? 0,
                    'created_at' => now(),
                ]);
            }

            DB::table('table_center_cart')->where('lead_id', $leadId)->delete();

            return [
                'success' => true,
                'data' => [
                    'order_id' => $orderId,
                    'order_code' => $orderCode,
                    'total' => $total,
                    'discount' => $discount,
                    'final_total' => $finalTotal,
                    'payment_method' => $data['phuong_thuc'] ?? 'bank_transfer',
                ],
            ];
        });
    }

    /**
     * Get order list for lead.
     *
     * @param int $leadId
     *
     * @return array
     */
    public function getOrders(int $leadId): array
    {
        $orders = DB::table('table_center_orders')
            ->where('lead_id', $leadId)
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'orders' => $orders->map(fn ($o) => [
                'id' => $o->id,
                'order_code' => $o->order_code,
                'total' => (float)$o->tong_tien,
                'discount' => (float)$o->giam_gia,
                'final_total' => (float)$o->thanh_toan,
                'payment_method' => $o->phuong_thuc,
                'status' => $o->trang_thai,
                'created_at' => $o->created_at,
            ])->values(),
        ];
    }

    /**
     * Get order detail with items.
     *
     * @param int $leadId
     * @param int $orderId
     *
     * @return array|null
     */
    public function getOrderDetail(int $leadId, int $orderId): ?array
    {
        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('lead_id', $leadId)
            ->first();

        if (!$order) {
            return null;
        }

        $items = DB::table('table_center_order_items')
            ->where('order_id', $orderId)
            ->get();

        return [
            'order' => [
                'id' => $order->id,
                'order_code' => $order->order_code,
                'total' => (float)$order->tong_tien,
                'discount' => (float)$order->giam_gia,
                'final_total' => (float)$order->thanh_toan,
                'coupon_code' => $order->coupon_code,
                'payment_method' => $order->phuong_thuc,
                'status' => $order->trang_thai,
                'bank_ref' => $order->bank_ref,
                'note' => $order->ghi_chu,
                'confirmed_at' => $order->confirmed_at,
                'cancelled_at' => $order->cancelled_at,
                'created_at' => $order->created_at,
            ],
            'items' => $items->map(fn ($i) => [
                'id' => $i->id,
                'khoa_hoc_id' => $i->khoa_hoc_id,
                'name' => $i->ten_khoa_hoc,
                'price' => (float)$i->don_gia,
                'quantity' => (int)$i->so_luong,
                'subtotal' => (float)$i->thanh_tien,
            ])->values(),
        ];
    }

    /**
     * Cancel a pending order.
     *
     * @param int $leadId
     * @param int $orderId
     *
     * @return bool
     */
    public function cancelOrder(int $leadId, int $orderId): bool
    {
        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('lead_id', $leadId)
            ->where('trang_thai', 'pending')
            ->first();

        if (!$order) {
            return false;
        }

        DB::table('table_center_orders')
            ->where('id', $orderId)
            ->update([
                'trang_thai' => 'cancelled',
                'cancelled_at' => now(),
                'updated_at' => now(),
            ]);

        return true;
    }

    /**
     * Get converted student code for a lead.
     *
     * @param int $leadId
     *
     * @return string|null
     */
    private function getLeadMasv(int $leadId): ?string
    {
        if (session('is_center_sv') && session('masv')) {
            return (string)session('masv');
        }

        $masv = DB::table('table_center_leads')
            ->where('id', $leadId)
            ->value('converted_to_masv');

        return $masv ? (string)$masv : null;
    }

    /**
     * Return a success JSON response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     *
     * @return JsonResponse
     */
    private function successResponse(mixed $data = null, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param int $code
     * @param mixed $errors
     *
     * @return JsonResponse
     */
    private function errorResponse(string $message = 'Error', int $code = 400, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (null !== $errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
