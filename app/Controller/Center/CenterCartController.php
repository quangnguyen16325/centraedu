<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterCartHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CenterCartController extends Controller
{
    public function __construct(
        private readonly CenterCartHandler $cartHandler
    ) {
    }

    /**
     * Display cart contents.
     *
     * @return View
     */
    public function cart(): View
    {
        return $this->cartHandler->cartPage();
    }

    /**
     * Add course to cart.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function addToCart(int $id): RedirectResponse
    {
        return $this->cartHandler->addToCartRequest($id);
    }

    /**
     * Remove course from cart.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function removeFromCart(int $id): RedirectResponse
    {
        return $this->cartHandler->removeFromCartRequest($id);
    }

    /**
     * Create checkout order.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function checkout(Request $request): RedirectResponse
    {
        return $this->cartHandler->checkoutRequest($request);
    }

    /**
     * Show checkout payment page.
     *
     * @param int $orderId
     *
     * @return View|RedirectResponse
     */
    public function checkoutShow(int $orderId): View|RedirectResponse
    {
        return $this->cartHandler->checkoutShowRequest($orderId);
    }

    /**
     * Upload payment proof.
     *
     * @param Request $request
     * @param int $orderId
     *
     * @return RedirectResponse
     */
    public function uploadProof(Request $request, int $orderId): RedirectResponse
    {
        return $this->cartHandler->uploadProofRequest($request, $orderId);
    }

    /**
     * Display order history.
     *
     * @return View|RedirectResponse
     */
    public function orderHistory(): View|RedirectResponse
    {
        return $this->cartHandler->orderHistoryRequest();
    }

    /**
     * Enroll in a free course.
     *
     * @param int $courseId
     *
     * @return RedirectResponse
     */
    public function enrollFree(int $courseId): RedirectResponse
    {
        return $this->cartHandler->enrollFreeRequest($courseId);
    }

    /**
     * Validate coupon for current cart.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function validateCoupon(Request $request): JsonResponse
    {
        return $this->cartHandler->validateCouponRequest($request);
    }

    /**
     * Toggle wishlist state.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function toggleWishlist(Request $request): JsonResponse
    {
        return $this->cartHandler->toggleWishlistRequest($request);
    }

    /**
     * Display wishlist page.
     *
     * @return View|RedirectResponse
     */
    public function wishlistPage(): View|RedirectResponse
    {
        return $this->cartHandler->wishlistPageRequest();
    }

    /**
     * Display the quick checkout page with 2-tab form.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function guestCheckoutPage(Request $request): View|RedirectResponse
    {
        return $this->cartHandler->guestCheckoutPageRequest($request);
    }

    /**
     * Check whether guest contact already belongs to a center student.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkGuestContact(Request $request): JsonResponse
    {
        return $this->cartHandler->checkGuestContactRequest($request);
    }

    /**
     * Process quick checkout form submission.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function guestCheckoutSubmit(Request $request): RedirectResponse
    {
        return $this->cartHandler->guestCheckoutSubmitRequest($request);
    }
}
