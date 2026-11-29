<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterPaymentHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterPaymentController extends Controller
{
    public function __construct(
        private readonly CenterPaymentHandler $handler
    ) {
    }

    /**
     * Create VNPay payment and redirect.
     *
     * @param int|string $orderId
     *
     * @return RedirectResponse
     */
    public function createVnpayPayment(int|string $orderId): RedirectResponse
    {
        return $this->handler->createVnpayPayment((int)$orderId);
    }

    /**
     * Handle VNPay return redirect callback.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function vnpayReturn(Request $request): RedirectResponse
    {
        return $this->handler->vnpayReturn($request);
    }

    /**
     * Handle VNPay server-to-server IPN callback.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function vnpayIPN(Request $request): JsonResponse
    {
        return $this->handler->vnpayIPN($request);
    }

    /**
     * Create MoMo payment and redirect.
     *
     * @param int|string $orderId
     *
     * @return RedirectResponse
     */
    public function createMomoPayment(int|string $orderId): RedirectResponse
    {
        return $this->handler->createMomoPayment((int)$orderId);
    }

    /**
     * Handle MoMo return redirect callback.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function momoReturn(Request $request): RedirectResponse
    {
        return $this->handler->momoReturn($request);
    }

    /**
     * Handle MoMo IPN callback.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function momoIPN(Request $request): JsonResponse
    {
        return $this->handler->momoIPN($request);
    }

    /**
     * Show bank transfer payment page with VietQR code.
     *
     * @param int|string $orderId
     *
     * @return RedirectResponse|View
     */
    public function bankTransferPage(int|string $orderId): RedirectResponse|View
    {
        return $this->handler->bankTransferPage((int)$orderId);
    }

    /**
     * Create PayOS payment link and show QR page.
     *
     * @param int|string $orderId
     *
     * @return RedirectResponse|View
     */
    public function createPayosPayment(int|string $orderId): RedirectResponse|View
    {
        return $this->handler->createPayosPayment((int)$orderId);
    }

    /**
     * Handle PayOS return URL after user completes or cancels payment.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function payosReturn(Request $request): RedirectResponse
    {
        return $this->handler->payosReturn($request);
    }

    /**
     * Show payment success page before redirecting to login.
     *
     * @param Request $request
     *
     * @return View
     */
    public function paymentSuccess(Request $request): View
    {
        return $this->handler->paymentSuccess($request);
    }

    /**
     * PayOS webhook endpoint to confirm payment automatically.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function payosWebhook(Request $request): JsonResponse
    {
        return $this->handler->payosWebhook($request);
    }

    /**
     * Check payment status for QR page polling.
     *
     * @param int|string $orderId
     *
     * @return JsonResponse
     */
    public function payosCheckStatus(int|string $orderId): JsonResponse
    {
        return $this->handler->payosCheckStatus((int)$orderId);
    }
}
