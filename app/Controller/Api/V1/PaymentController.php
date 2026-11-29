<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\PaymentApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends ApiController
{
    public function __construct(
        private readonly PaymentApiHandler $handler
    ) {
    }

    /**
     * Get cart items.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function cart(Request $request): JsonResponse
    {
        return $this->handler->cartResponse($request);
    }

    /**
     * Add course to cart.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function addToCart(Request $request): JsonResponse
    {
        return $this->handler->addToCartResponse($request);
    }

    /**
     * Remove course from cart.
     *
     * @param Request $request
     * @param int $cartItemId
     *
     * @return JsonResponse
     */
    public function removeFromCart(Request $request, int $cartItemId): JsonResponse
    {
        return $this->handler->removeFromCartResponse($request, $cartItemId);
    }

    /**
     * Apply coupon code.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function applyCoupon(Request $request): JsonResponse
    {
        return $this->handler->applyCouponResponse($request);
    }

    /**
     * Create order (checkout).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkout(Request $request): JsonResponse
    {
        return $this->handler->checkoutResponse($request);
    }

    /**
     * Get order list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function orders(Request $request): JsonResponse
    {
        return $this->handler->ordersResponse($request);
    }

    /**
     * Get order detail.
     *
     * @param Request $request
     * @param int $orderId
     *
     * @return JsonResponse
     */
    public function orderDetail(Request $request, int $orderId): JsonResponse
    {
        return $this->handler->orderDetailResponse($request, $orderId);
    }

    /**
     * Cancel an order.
     *
     * @param Request $request
     * @param int $orderId
     *
     * @return JsonResponse
     */
    public function cancelOrder(Request $request, int $orderId): JsonResponse
    {
        return $this->handler->cancelOrderResponse($request, $orderId);
    }
}
