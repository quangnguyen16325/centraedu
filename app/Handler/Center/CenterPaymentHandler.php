<?php

namespace App\Handler\Center;

use App\Service\Center\PayOsService;
use App\Services\Center\CenterInvoiceService;
use App\Services\Center\LeadConversionService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CenterPaymentHandler
{
    public function __construct(
        private readonly PayOsService $payOsService,
        private readonly CenterInvoiceService $invoiceService,
        private readonly LeadConversionService $conversionService,
        private readonly GuestCheckoutHandler $guestCheckoutHandler
    ) {
    }

    /**
     * Show PayOS payment page for the bank transfer URL.
     *
     * @param int $orderId
     *
     * @return RedirectResponse|View
     */
    public function bankTransferPage(int $orderId): RedirectResponse|View
    {
        return $this->createPayosPayment($orderId);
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
        $centerBase = config('app.is_center') ? '' : '/center';

        return view('center.payment_success', [
            'centerBase' => $centerBase,
            'loginUrl' => $centerBase . '/dang-nhap',
            'orderCode' => $request->query('order_code'),
        ]);
    }

    /**
     * Create PayOS payment link and show QR page.
     *
     * @param int $orderId
     *
     * @return RedirectResponse|View
     */
    public function createPayosPayment(int $orderId): RedirectResponse|View
    {
        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            abort(404, 'Don hang khong ton tai.');
        }

        if (!$this->canAccessOrder($order)) {
            abort(403, 'Bạn không có quyền truy cập đơn hàng này.');
        }

        $centerBase = config('app.is_center') ? '' : '/center';

        if ('confirmed' === $order->trang_thai) {
            return redirect($centerBase . '/thanh-toan/payos-return?order_id=' . $orderId);
        }

        if ('pending' !== $order->trang_thai) {
            return redirect($centerBase . '/gio-hang')
                ->with('flash_error', 'Don hang khong o trang thai cho thanh toan.');
        }

        if (!$this->payOsService->isConfigured()) {
            return back()->with('flash_error', 'PayOS chua duoc cau hinh. Vui long lien he admin.');
        }

        $items = DB::table('table_center_order_items')
            ->where('order_id', $orderId)
            ->get();
        $payosData = $this->ensurePayOsPaymentLink($order, $items, $centerBase, 'payos');

        if (!$payosData) {
            return back()->with('flash_error', 'Khong the tao link thanh toan PayOS. Vui long kiem tra cau hinh PayOS.');
        }

        if ($this->isPayOsPaid($payosData, (int)$order->thanh_toan)) {
            $this->markPayOsOrderConfirmed($order, $this->getPayOsTransactionId($payosData));

            return redirect($centerBase . '/thanh-toan/payos-return?order_id=' . $orderId);
        }

        $order = DB::table('table_center_orders')->where('id', $orderId)->first();

        $bankInfo = [
            'bank_id' => setting('center.bank_name', env('CENTER_BANK_NAME', 'VCB')),
            'bank_account' => setting('center.bank_account', env('CENTER_BANK_ACCOUNT', '')),
            'bank_holder' => setting('center.bank_holder', env('CENTER_BANK_HOLDER', '')),
            'bank_branch' => setting('center.bank_branch', env('CENTER_BANK_BRANCH', '')),
        ];

        $bankNames = [
            'VCB' => 'Vietcombank', 'TCB' => 'Techcombank', 'MB' => 'MB Bank',
            'ACB' => 'ACB', 'VPB' => 'VPBank', 'TPB' => 'TPBank',
            'STB' => 'Sacombank', 'HDB' => 'HDBank', 'VIB' => 'VIB',
            'SHB' => 'SHBank', 'MSB' => 'MSB', 'OCB' => 'OCB',
            'BIDV' => 'BIDV', 'CTG' => 'VietinBank', 'AGR' => 'Agribank',
        ];
        $bankInfo['bank_name'] = $bankNames[$bankInfo['bank_id']] ?? $bankInfo['bank_id'];

        // Use PayOS provided info if available (first time creation), otherwise fallback to default config
        $finalBankId = $payosData['bin'] ?? $bankInfo['bank_id'];
        $finalBankAccount = $payosData['accountNumber'] ?? $bankInfo['bank_account'];
        $finalBankHolder = $payosData['accountName'] ?? $bankInfo['bank_holder'];
        $transferContent = $payosData['description'] ?? ('DH ' . $order->order_code);

        return view('center.payos_qr', [
            'order' => $order,
            'payosData' => $payosData,
            'payosOrderCode' => $order->payos_order_code,
            'items' => $items,
            'centerBase' => $centerBase,
            'bankInfo' => $bankInfo,
            'finalBankId' => $finalBankId,
            'finalBankAccount' => $finalBankAccount,
            'finalBankHolder' => $finalBankHolder,
            'transferContent' => $transferContent,
        ]);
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
        $orderId = $request->query('order_id');
        $centerBase = config('app.is_center') ? '' : '/center';

        if ($request->query('cancel')) {
            return redirect($centerBase . '/gio-hang')
                ->with('flash_error', 'Ban da huy thanh toan.');
        }

        $order = DB::table('table_center_orders')->where('id', $orderId)->first();

        if ($order && !$this->canAccessOrder($order)) {
            abort(403, 'Bạn không có quyền truy cập đơn hàng này.');
        }

        if ($order && 'confirmed' !== $order->trang_thai && $order->payos_order_code) {
            $info = $this->payOsService->getPaymentInfo((int)$order->payos_order_code);

            if ($this->isPayOsPaid($info, (int)$order->thanh_toan)) {
                $this->markPayOsOrderConfirmed($order, $this->getPayOsTransactionId($info));
                $order = DB::table('table_center_orders')->where('id', $orderId)->first();
            }
        }

        if ($order && 'confirmed' === $order->trang_thai) {
            if ($order->is_guest_checkout && !empty($order->guest_temp_password)) {
                $items = DB::table('table_center_order_items')
                    ->where('order_id', $order->id)
                    ->get();

                $this->sendPaymentEmailsAfterResponse($order->id, $items);
                $this->sendGuestWelcomeEmailAfterResponse($order);
            }

            if ($order->is_guest_checkout) {
                return redirect($centerBase . '/thanh-toan/thanh-cong?order_code=' . urlencode($order->order_code));
            }

            return redirect($centerBase . '/thanh-toan/thanh-cong?order_code=' . urlencode($order->order_code));
        }

        return redirect($centerBase . '/ho-so?tab=orders')
            ->with('flash_message', 'Don hang dang cho xac nhan thanh toan.');
    }

    /**
     * Confirm payment from PayOS webhook.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function payosWebhook(Request $request): JsonResponse
    {
        Log::info('[PayOS Webhook] Received', $request->all());

        $webhookData = $this->payOsService->verifyWebhookData($request->all());

        if (!$webhookData) {
            Log::warning('[PayOS Webhook] Signature verification failed');

            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $orderCode = $webhookData['orderCode'] ?? null;
        $code = $webhookData['code'] ?? null;
        $transactionId = $webhookData['reference'] ?? ($webhookData['transactionReference'] ?? null);

        if ('00' !== $code || !$orderCode) {
            Log::info('[PayOS Webhook] Payment not successful', compact('orderCode', 'code'));

            return response()->json(['success' => true]);
        }

        $order = DB::table('table_center_orders')
            ->where('payos_order_code', $orderCode)
            ->first();

        if (!$order) {
            Log::warning('[PayOS Webhook] Order not found for code: ' . $orderCode);

            return response()->json(['success' => true]);
        }

        $paidAmount = (int)($webhookData['amount'] ?? 0);

        if ($paidAmount < (int)$order->thanh_toan) {
            Log::warning("[PayOS Webhook] Amount mismatch for order {$order->id}: expected {$order->thanh_toan}, got {$paidAmount}");

            return response()->json(['success' => true]);
        }

        if ('confirmed' === $order->trang_thai) {
            if ($order->is_guest_checkout && !empty($order->guest_temp_password)) {
                $this->sendGuestWelcomeEmailAfterResponse($order);
            }

            return response()->json(['success' => true]);
        }

        $this->markPayOsOrderConfirmed($order, $transactionId);

        Log::info('[PayOS Webhook] Order confirmed: ' . $order->order_code);

        return response()->json(['success' => true]);
    }

    /**
     * Check PayOS payment status.
     *
     * @param int $orderId
     *
     * @return JsonResponse
     */
    public function payosCheckStatus(int $orderId): JsonResponse
    {
        $order = DB::table('table_center_orders')->where('id', $orderId)->first();

        if (!$order) {
            return response()->json(['status' => 'not_found'], 404);
        }

        if (!$this->canAccessOrder($order)) {
            return response()->json(['status' => 'forbidden'], 403);
        }

        if ('confirmed' === $order->trang_thai) {
            if ($order->is_guest_checkout && !empty($order->guest_temp_password)) {
                $this->sendGuestWelcomeEmailAfterResponse($order);
            }

            return response()->json(['status' => 'confirmed']);
        }

        if ($order->payos_order_code) {
            $info = $this->payOsService->getPaymentInfo((int)$order->payos_order_code);

            if ($this->isPayOsPaid($info, (int)$order->thanh_toan)) {
                $this->markPayOsOrderConfirmed($order, $this->getPayOsTransactionId($info));

                return response()->json(['status' => 'confirmed']);
            }
        }

        return response()->json(['status' => 'pending']);
    }

    /**
     * Confirm gateway order and grant course access.
     *
     * @param int $orderId
     *
     * @return void
     */
    public function confirmGatewayOrder(int $orderId): void
    {
        $this->confirmOrder($orderId);
    }

    /**
     * Create VNPay payment link and redirect.
     *
     * @param int $orderId
     *
     * @return RedirectResponse
     */
    public function createVnpayPayment(int $orderId): RedirectResponse
    {
        $leadId = session('center_lead_id');

        if (!$leadId) {
            return redirect('/dang-nhap');
        }

        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('lead_id', $leadId)
            ->where('trang_thai', 'pending')
            ->first();

        if (!$order) {
            abort(404, 'Đơn hàng không tồn tại hoặc đã thanh toán.');
        }

        $vnpTmnCode = setting('center.vnpay_tmn_code', '');
        $vnpHashSecret = setting('center.vnpay_hash_secret', '');
        $isSandbox = setting('center.vnpay_sandbox', '1');

        if (!$vnpTmnCode || !$vnpHashSecret) {
            return back()->with('flash_error', 'VNPay chưa được cấu hình. Vui lòng liên hệ admin.');
        }

        $vnpUrl = $isSandbox
            ? 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'
            : 'https://pay.vnpay.vn/vpcpay.html';

        $base = request()->getSchemeAndHttpHost();

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnpTmnCode,
            'vnp_Amount' => (int)round((float)$order->thanh_toan * 100),
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => date('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_IpAddr' => request()->ip(),
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => "Thanh toan {$order->order_code}",
            'vnp_OrderType' => 'billpayment',
            'vnp_ReturnUrl' => $base . '/thanh-toan/vnpay-return',
            'vnp_TxnRef' => $order->order_code . '_' . time(),
            'vnp_ExpireDate' => date('YmdHis', strtotime('+30 minutes')),
        ];

        ksort($inputData);
        $query = '';
        $i = 0;

        foreach ($inputData as $key => $value) {
            if (1 == $i) {
                $query .= '&';
            }
            $query .= urlencode($key) . '=' . urlencode((string)$value);
            $i = 1;
        }

        $vnpSecureHash = hash_hmac('sha512', $query, $vnpHashSecret);
        $vnpUrl .= '?' . $query . '&vnp_SecureHash=' . $vnpSecureHash;

        DB::table('table_center_orders')->where('id', $orderId)->update([
            'phuong_thuc' => 'vnpay',
            'updated_at' => now(),
        ]);

        return redirect($vnpUrl);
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
        $vnpHashSecret = setting('center.vnpay_hash_secret', '');
        $vnpTmnCode = setting('center.vnpay_tmn_code', '');
        $inputData = $request->all();
        $vnpSecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHash'], $inputData['vnp_SecureHashType']);

        ksort($inputData);
        $hashData = '';
        $i = 0;

        foreach ($inputData as $key => $value) {
            if (1 == $i) {
                $hashData .= '&';
            }
            $hashData .= urlencode($key) . '=' . urlencode((string)$value);
            $i = 1;
        }
        $calculatedHash = hash_hmac('sha512', $hashData, $vnpHashSecret);

        $isValid = !empty($vnpHashSecret) && !empty($vnpSecureHash) && hash_equals($calculatedHash, $vnpSecureHash);
        $responseCode = $request->vnp_ResponseCode;
        $txnRef = $request->vnp_TxnRef;

        $orderCode = explode('_', (string)$txnRef)[0] ?? '';
        $order = DB::table('table_center_orders')
            ->where('order_code', $orderCode)
            ->first();

        $base = config('app.is_center') ? '' : '/center';

        if (!$order) {
            return redirect('/khoa-hoc')->with('flash_error', 'Giao dịch không hợp lệ.');
        }

        if (!$isValid) {
            Log::warning('VNPay Return invalid checksum for order: ' . ($request->vnp_TxnRef ?? ''));

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_error', 'Chữ ký không hợp lệ.');
        }

        if (empty($vnpTmnCode) || (string)$request->vnp_TmnCode !== (string)$vnpTmnCode) {
            Log::warning('VNPay Return invalid TmnCode for order: ' . ($request->vnp_TxnRef ?? ''));

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_error', 'Mã định danh đơn vị không hợp lệ.');
        }

        $expectedAmount = (int)round((float)$order->thanh_toan * 100);

        if ((int)$request->vnp_Amount !== $expectedAmount) {
            Log::warning("VNPay Return amount mismatch for order {$order->id}: expected {$expectedAmount}, got {$request->vnp_Amount}");

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_error', 'Số tiền thanh toán không khớp.');
        }

        if ('00' == $responseCode) {
            if ('confirmed' !== $order->trang_thai) {
                $this->confirmOrder((int)$order->id);
            }

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_message', 'Thanh toán VNPay thành công!');
        }

        return redirect($base . '/thanh-toan/' . $order->id)
            ->with('flash_error', 'Thanh toán VNPay thất bại. Mã lỗi: ' . $responseCode);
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
        $vnpHashSecret = setting('center.vnpay_hash_secret', '');
        $vnpTmnCode = setting('center.vnpay_tmn_code', '');
        $inputData = $request->all();
        $vnpSecureHash = $inputData['vnp_SecureHash'] ?? '';
        unset($inputData['vnp_SecureHash'], $inputData['vnp_SecureHashType']);

        ksort($inputData);
        $hashData = '';
        $i = 0;

        foreach ($inputData as $key => $value) {
            if (1 == $i) {
                $hashData .= '&';
            }
            $hashData .= urlencode($key) . '=' . urlencode((string)$value);
            $i = 1;
        }
        $calculatedHash = hash_hmac('sha512', $hashData, $vnpHashSecret);

        if (empty($vnpHashSecret) || empty($vnpSecureHash) || !hash_equals($calculatedHash, $vnpSecureHash)) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid Checksum']);
        }

        if (empty($vnpTmnCode) || (string)$request->vnp_TmnCode !== (string)$vnpTmnCode) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid TmnCode']);
        }

        $txnRef = $request->vnp_TxnRef;
        $orderCode = explode('_', (string)$txnRef)[0] ?? '';
        $order = DB::table('table_center_orders')
            ->where('order_code', $orderCode)
            ->first();

        if (!$order) {
            return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
        }

        $expectedAmount = (int)round((float)$order->thanh_toan * 100);

        if ((int)$request->vnp_Amount !== $expectedAmount) {
            return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
        }

        if ('confirmed' === $order->trang_thai) {
            return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
        }

        $responseCode = $request->vnp_ResponseCode;

        if ('00' == $responseCode) {
            $this->confirmOrder((int)$order->id);

            return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
        }

        return response()->json(['RspCode' => '99', 'Message' => 'Payment failed: ' . $responseCode]);
    }

    /**
     * Create MoMo payment and redirect.
     *
     * @param int $orderId
     *
     * @return RedirectResponse
     */
    public function createMomoPayment(int $orderId): RedirectResponse
    {
        $leadId = session('center_lead_id');

        if (!$leadId) {
            return redirect('/dang-nhap');
        }

        $order = DB::table('table_center_orders')
            ->where('id', $orderId)
            ->where('lead_id', $leadId)
            ->where('trang_thai', 'pending')
            ->first();

        if (!$order) {
            abort(404);
        }

        $partnerCode = setting('center.momo_partner_code', '');
        $accessKey = setting('center.momo_access_key', '');
        $secretKey = setting('center.momo_secret_key', '');
        $isSandbox = setting('center.momo_sandbox', '1');

        if (!$partnerCode || !$accessKey || !$secretKey) {
            return back()->with('flash_error', 'MoMo chưa được cấu hình. Vui lòng liên hệ admin.');
        }

        $endpoint = $isSandbox
            ? 'https://test-payment.momo.vn/v2/gateway/api/create'
            : 'https://payment.momo.vn/v2/gateway/api/create';

        $base = request()->getSchemeAndHttpHost();
        $momoOrderId = $order->order_code . '_' . time();
        $amount = (int)$order->thanh_toan;
        $orderInfo = "Thanh toan {$order->order_code}";
        $redirectUrl = $base . '/thanh-toan/momo-return';
        $ipnUrl = $base . '/api/center/momo-ipn';
        $requestId = $momoOrderId;
        $extraData = base64_encode((string)json_encode(['orderId' => $order->id]));
        $requestType = 'payWithMethod';

        $rawSignature = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}&orderId={$momoOrderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";
        $signature = hash_hmac('sha256', $rawSignature, $secretKey);

        $data = [
            'partnerCode' => $partnerCode,
            'partnerName' => setting('center.name', 'Edura'),
            'storeId' => $partnerCode,
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $momoOrderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,
            'requestType' => $requestType,
            'signature' => $signature,
        ];

        try {
            $ch = curl_init($endpoint);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            curl_close($ch);

            $result = json_decode((string)$response, true);

            if (isset($result['payUrl']) && 0 == $result['resultCode']) {
                DB::table('table_center_orders')->where('id', $order->id)->update([
                    'phuong_thuc' => 'momo',
                    'updated_at' => now(),
                ]);

                return redirect($result['payUrl']);
            }

            $errorMsg = $result['message'] ?? 'Không thể tạo giao dịch MoMo.';

            return back()->with('flash_error', "MoMo: {$errorMsg}");
        } catch (Exception $e) {
            Log::error('MoMo payment error: ' . $e->getMessage());

            return back()->with('flash_error', 'Lỗi kết nối đến MoMo. Vui lòng thử lại.');
        }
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
        $secretKey = setting('center.momo_secret_key', '');
        $accessKey = setting('center.momo_access_key', '');

        $rawData = "accessKey={$accessKey}&amount={$request->amount}&extraData={$request->extraData}&message={$request->message}&orderId={$request->orderId}&orderInfo={$request->orderInfo}&orderType={$request->orderType}&partnerCode={$request->partnerCode}&payType={$request->payType}&requestId={$request->requestId}&responseTime={$request->responseTime}&resultCode={$request->resultCode}&transId={$request->transId}";
        $signature = hash_hmac('sha256', $rawData, $secretKey);
        $isValid = !empty($secretKey) && !empty($request->signature) && hash_equals($signature, (string)$request->signature);

        $resultCode = $request->resultCode;
        $orderCode = explode('_', (string)$request->orderId)[0] ?? '';
        $order = DB::table('table_center_orders')
            ->where('order_code', $orderCode)
            ->first();
        $base = config('app.is_center') ? '' : '/center';

        if (!$order) {
            return redirect('/khoa-hoc')->with('flash_error', 'Giao dịch không hợp lệ.');
        }

        if (!$isValid) {
            Log::warning('MoMo Return invalid signature for order: ' . ($request->orderId ?? ''));

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_error', 'Chữ ký không hợp lệ.');
        }

        $partnerCode = setting('center.momo_partner_code', '');

        if (empty($partnerCode) || (string)$request->partnerCode !== (string)$partnerCode) {
            Log::warning('MoMo Return invalid partnerCode for order: ' . ($request->orderId ?? ''));

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_error', 'Mã đối tác không hợp lệ.');
        }

        $isAmountMatching = (int)$request->amount === (int)round((float)$order->thanh_toan);

        if (!$isAmountMatching) {
            Log::warning("MoMo Return amount mismatch for order {$order->id}: expected {$order->thanh_toan}, got {$request->amount}");

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_error', 'Số tiền thanh toán không khớp.');
        }

        if (0 == $resultCode) {
            if ('confirmed' !== $order->trang_thai) {
                $this->confirmOrder((int)$order->id);
            }

            return redirect($base . '/thanh-toan/' . $order->id)
                ->with('flash_message', 'Thanh toán MoMo thành công!');
        }

        return redirect($base . '/thanh-toan/' . $order->id)
            ->with('flash_error', 'Thanh toán MoMo thất bại. Mã lỗi: ' . $resultCode);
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
        $secretKey = setting('center.momo_secret_key', '');
        $accessKey = setting('center.momo_access_key', '');
        $partnerCode = setting('center.momo_partner_code', '');

        $rawData = "accessKey={$accessKey}&amount={$request->amount}&extraData={$request->extraData}&message={$request->message}&orderId={$request->orderId}&orderInfo={$request->orderInfo}&orderType={$request->orderType}&partnerCode={$request->partnerCode}&payType={$request->payType}&requestId={$request->requestId}&responseTime={$request->responseTime}&resultCode={$request->resultCode}&transId={$request->transId}";
        $signature = hash_hmac('sha256', $rawData, $secretKey);

        if (empty($secretKey) || empty($request->signature) || !hash_equals($signature, (string)($request->signature ?? ''))) {
            return response()->json(['resultCode' => 1, 'message' => 'Invalid signature']);
        }

        if (empty($partnerCode) || (string)$request->partnerCode !== (string)$partnerCode) {
            return response()->json(['resultCode' => 1, 'message' => 'Invalid partnerCode']);
        }

        $orderCode = explode('_', (string)$request->orderId)[0] ?? '';
        $order = DB::table('table_center_orders')
            ->where('order_code', $orderCode)
            ->first();

        if (!$order) {
            return response()->json(['resultCode' => 1, 'message' => 'Order not found']);
        }

        if ((int)$request->amount !== (int)round((float)$order->thanh_toan)) {
            return response()->json(['resultCode' => 1, 'message' => 'Invalid amount']);
        }

        if (0 == $request->resultCode) {
            if ('confirmed' !== $order->trang_thai) {
                $this->confirmOrder((int)$order->id);
            }

            return response()->json(['resultCode' => 0, 'message' => 'OK']);
        }

        return response()->json(['resultCode' => 1, 'message' => 'Payment failed: ' . $request->resultCode]);
    }

    /**
     * Create PayOS link when an order does not have one.
     *
     * @param object $order
     * @param iterable $items
     * @param string $centerBase
     * @param string|null $paymentMethod
     *
     * @return array|null
     */
    private function ensurePayOsPaymentLink(object $order, iterable $items, string $centerBase, ?string $paymentMethod = null): ?array
    {
        if ($order->payos_order_code && $order->payos_checkout_url) {
            $info = $this->payOsService->getPaymentInfo((int)$order->payos_order_code);
            $parsed = parse_url($order->payos_checkout_url);
            parse_str($parsed['query'] ?? '', $query);
            $qrCode = $order->payos_qr_code ?? ($info['qrCode'] ?? null);

            if (!$qrCode && !$this->isPayOsPaid($info, (int)$order->thanh_toan)) {
                $this->payOsService->cancelPayment((int)$order->payos_order_code);
            } else {
                return [
                    'checkoutUrl' => $info['checkoutUrl'] ?? $order->payos_checkout_url,
                    'qrCode' => $qrCode,
                    'paymentLinkId' => null,
                    'bin' => $info['bin'] ?? ($query['bin'] ?? null),
                    'accountNumber' => $info['accountNumber'] ?? ($query['acc'] ?? null),
                    'accountName' => $info['accountName'] ?? urldecode($query['name'] ?? ''),
                    'description' => $query['desc'] ?? ($info['description'] ?? ('DH ' . $order->order_code)),
                    'status' => $info['status'] ?? null,
                    'amountPaid' => $info['amountPaid'] ?? 0,
                    'transactions' => $info['transactions'] ?? [],
                ];
            }

            DB::table('table_center_orders')->where('id', $order->id)->update([
                'payos_order_code' => null,
                'payos_checkout_url' => null,
                'payos_qr_code' => null,
                'updated_at' => now(),
            ]);
        }

        $payosOrderCode = (int)(substr((string)time(), -8) . $order->id);
        $base = request()->getSchemeAndHttpHost();
        $payosItems = [];

        foreach ($items as $item) {
            $payosItems[] = [
                'name' => mb_substr($item->ten_khoa_hoc, 0, 25),
                'quantity' => (int)($item->so_luong ?? 1),
                'price' => (int)($item->don_gia ?? $item->thanh_tien),
            ];
        }

        $description = 'DH ' . $order->order_code;
        $result = $this->payOsService->createPaymentLink(
            $payosOrderCode,
            (int)$order->thanh_toan,
            $description,
            $base . $centerBase . '/thanh-toan/payos-return?order_id=' . $order->id,
            $base . $centerBase . '/thanh-toan/payos-return?order_id=' . $order->id . '&cancel=1',
            $payosItems
        );

        if (!$result) {
            return null;
        }

        $appendedCheckoutUrl = $result['checkoutUrl'];

        if (false === strpos($appendedCheckoutUrl, '?')) {
            $appendedCheckoutUrl .= '?';
        } else {
            $appendedCheckoutUrl .= '&';
        }
        $appendedCheckoutUrl .= 'bin=' . urlencode($result['bin'] ?? '')
            . '&acc=' . urlencode($result['accountNumber'] ?? '')
            . '&name=' . urlencode($result['accountName'] ?? '')
            . '&desc=' . urlencode($result['description'] ?? $description);

        $updateData = [
            'payos_order_code' => $payosOrderCode,
            'payos_checkout_url' => $appendedCheckoutUrl,
            'payos_qr_code' => $result['qrCode'] ?? null,
            'updated_at' => now(),
        ];

        if ($paymentMethod) {
            $updateData['phuong_thuc'] = $paymentMethod;
        }

        DB::table('table_center_orders')->where('id', $order->id)->update($updateData);

        $result['description'] = $result['description'] ?? $description;

        return $result;
    }

    /**
     * Build display bank info from PayOS response.
     *
     * @param array $payosData
     * @param array $fallback
     *
     * @return array
     */
    private function buildBankInfoFromPayOs(array $payosData, array $fallback): array
    {
        $bankNames = [
            '970436' => 'Vietcombank',
            '970415' => 'VietinBank',
            '970418' => 'BIDV',
            '970405' => 'Agribank',
            '970448' => 'OCB',
            '970422' => 'MBBank',
            '970407' => 'Techcombank',
            '970416' => 'ACB',
            '970432' => 'VPBank',
            '970423' => 'TPBank',
            '970403' => 'Sacombank',
            '970437' => 'HDBank',
            '970441' => 'VIB',
            '970443' => 'SHB',
            '970426' => 'MSB',
            '970431' => 'Eximbank',
            '970406' => 'DongA',
        ];
        $bankId = $payosData['bin'] ?? $fallback['bank_id'];

        return [
            'bank_id' => $bankId,
            'bank_name' => $bankNames[$bankId] ?? $fallback['bank_name'],
            'bank_account' => $payosData['accountNumber'] ?? $fallback['bank_account'],
            'bank_holder' => $payosData['accountName'] ?? $fallback['bank_holder'],
            'bank_branch' => $fallback['bank_branch'],
        ];
    }

    /**
     * Confirm a paid PayOS order and send guest credentials when needed.
     *
     * @param object $order
     * @param string|null $transactionId
     *
     * @return void
     */
    private function markPayOsOrderConfirmed(object $order, ?string $transactionId = null): void
    {
        DB::table('table_center_orders')->where('id', $order->id)->update([
            'payos_transaction_id' => $transactionId ?: $order->payos_transaction_id,
            'updated_at' => now(),
        ]);

        $this->confirmOrder($order->id);

        if ($order->is_guest_checkout && !empty($order->guest_temp_password)) {
            $freshOrder = DB::table('table_center_orders')->where('id', $order->id)->first();

            if ($freshOrder && !empty($freshOrder->guest_temp_password)) {
                $this->sendGuestWelcomeEmailAfterResponse($freshOrder);
            }
        }
    }

    /**
     * Determine whether PayOS reports an order as paid.
     *
     * @param array|null $info
     * @param int $amount
     *
     * @return bool
     */
    private function isPayOsPaid(?array $info, int $amount): bool
    {
        if (!$info) {
            return false;
        }

        $isPaid = 'PAID' === ($info['status'] ?? null);
        $amountPaid = (int)($info['amountPaid'] ?? 0);

        return $isPaid && ($amountPaid >= $amount || 0 === $amount);
    }

    /**
     * Read the transaction reference from PayOS payment info.
     *
     * @param array|null $info
     *
     * @return string|null
     */
    private function getPayOsTransactionId(?array $info): ?string
    {
        $transaction = $info['transactions'][0] ?? null;

        if (!is_array($transaction)) {
            return null;
        }

        return $transaction['reference'] ?? $transaction['transactionReference'] ?? null;
    }

    /**
     * Confirm order and grant course access.
     *
     * @param int $orderId
     *
     * @return void
     */
    private function confirmOrder(int $orderId): void
    {
        $result = DB::transaction(function () use ($orderId) {
            $order = DB::table('table_center_orders')
                ->where('id', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$order || 'confirmed' === $order->trang_thai) {
                return null;
            }

            $affected = DB::table('table_center_orders')
                ->where('id', $orderId)
                ->where('trang_thai', '<>', 'confirmed')
                ->update([
                    'trang_thai' => 'confirmed',
                    'confirmed_at' => now(),
                    'confirmed_by' => 'gateway_auto',
                    'updated_at' => now(),
                ]);

            if (0 === $affected) {
                return null;
            }

            $items = DB::table('table_center_order_items')
                ->where('order_id', $orderId)
                ->get();

            foreach ($items as $item) {
                DB::table('table_center_course_access')->updateOrInsert(
                    ['lead_id' => $order->lead_id, 'khoa_hoc_id' => $item->khoa_hoc_id],
                    [
                        'order_id' => $orderId,
                        'access_type' => 'paid',
                        'granted_at' => now(),
                        'is_active' => 1,
                    ]
                );
            }

            $masv = $this->conversionService->convertLead($order->lead_id, (bool)$order->is_guest_checkout);

            if ($masv) {
                $this->conversionService->enrollInPurchasedClasses($masv, $order->lead_id, $orderId);
            }

            return ['order' => $order, 'items' => $items];
        });

        if (null !== $result) {
            $this->sendPaymentEmailsAfterResponse($orderId, $result['items']);
        }
    }

    /**
     * Send payment emails after the HTTP response is returned.
     *
     * @param int $orderId
     * @param iterable $items
     *
     * @return void
     */
    private function sendPaymentEmailsAfterResponse(int $orderId, iterable $items): void
    {
        app()->terminating(function () use ($orderId, $items): void {
            $order = DB::table('table_center_orders')->where('id', $orderId)->first();

            if (!$order) {
                return;
            }

            $this->sendConfirmationEmail($order, $items);
            $this->invoiceService->sendInvoiceForOrder($orderId, $items);
        });
    }

    /**
     * Send guest welcome email after the HTTP response is returned.
     *
     * @param object $order
     * @param bool $createPasswordWhenMissing
     *
     * @return void
     */
    private function sendGuestWelcomeEmailAfterResponse(object $order, bool $createPasswordWhenMissing = false): void
    {
        $orderId = (int)$order->id;

        app()->terminating(function () use ($orderId, $createPasswordWhenMissing): void {
            $freshOrder = DB::table('table_center_orders')->where('id', $orderId)->first();

            if ($freshOrder) {
                $this->sendGuestWelcomeEmail($freshOrder, $createPasswordWhenMissing);
            }
        });
    }

    /**
     * Send order confirmation email.
     *
     * @param object $order
     * @param iterable $items
     *
     * @return void
     */
    private function sendConfirmationEmail(object $order, iterable $items): void
    {
        try {
            $lead = DB::table('table_center_leads')->where('id', $order->lead_id)->first();

            if (!$lead || !$lead->email) {
                return;
            }

            $centerName = setting('center.name', 'Trung tâm Đào tạo');

            Mail::send('center.emails.order_confirmed', [
                'order' => DB::table('table_center_orders')->where('id', $order->id)->first(),
                'items' => $items,
                'classInfo' => [],
                'leadName' => $lead->ho_ten,
                'centerName' => $centerName,
                'primaryColor' => setting('center.primary_color', '#0D1B3D'),
                'primaryDark' => setting('center.primary_dark', '#991b1b'),
                'portalUrl' => config('app.url'),
                'contactEmail' => setting('center.contact_email', ''),
                'contactPhone' => setting('center.contact_phone', ''),
                'contactAddress' => setting('center.address', ''),
            ], function ($message) use ($lead, $order, $centerName) {
                $message->to($lead->email, $lead->ho_ten)
                    ->bcc('support@edura.edu.vn')
                    ->subject("Xác nhận đơn hàng {$order->order_code} - {$centerName}");

                $this->setSender($message, $centerName);
            });
        } catch (Exception $e) {
            Log::warning('Payment confirmation email failed: ' . $e->getMessage());
        }
    }

    /**
     * Send VAT invoice request email to the provided invoice email.
     *
     * @param object $order
     * @param iterable $items
     *
     * @return void
     */
    private function sendInvoiceRequestEmail(object $order, iterable $items): void
    {
        if (empty($order->vat_requested) || empty($order->vat_email)) {
            return;
        }

        try {
            $lead = DB::table('table_center_leads')->where('id', $order->lead_id)->first();
            $freshOrder = DB::table('table_center_orders')->where('id', $order->id)->first();
            $centerName = setting('center.name', 'Trung tâm Đào tạo');

            Mail::send('center.emails.invoice_request', [
                'order' => $freshOrder ?: $order,
                'items' => $items,
                'leadName' => $lead->ho_ten ?? 'Học viên',
                'leadEmail' => $lead->email ?? '',
                'centerName' => $centerName,
                'primaryColor' => setting('center.primary_color', '#0D1B3D'),
                'primaryDark' => setting('center.primary_dark', '#991b1b'),
                'contactEmail' => setting('center.contact_email', ''),
                'contactPhone' => setting('center.contact_phone', ''),
                'contactAddress' => setting('center.address', ''),
            ], function ($message) use ($order, $centerName) {
                $message->to($order->vat_email)
                    ->bcc('support@edura.edu.vn')
                    ->subject("Thông tin xuất hóa đơn cho đơn hàng {$order->order_code} - {$centerName}");

                $this->setSender($message, $centerName);
            });
        } catch (Exception $e) {
            Log::warning('Invoice request email failed: ' . $e->getMessage());
        }
    }

    /**
     * Send welcome email with auto-generated credentials for guest checkout orders.
     *
     * @param object $order
     * @param bool $createPasswordWhenMissing
     *
     * @return void
     */
    private function sendGuestWelcomeEmail(object $order, bool $createPasswordWhenMissing = false): void
    {
        $lead = DB::table('table_center_leads')->where('id', $order->lead_id)->first();

        if (!$lead || !$lead->email) {
            return;
        }

        $tempPassword = null;

        if (!empty($order->guest_temp_password)) {
            try {
                $tempPassword = decrypt($order->guest_temp_password);
            } catch (Exception $e) {
                Log::warning('[GuestCheckout] Failed to decrypt temp password: ' . $e->getMessage());
            }
        }

        if (!$tempPassword) {
            $rawPassword = session('guest_temp_pw_' . $lead->id);

            if ($rawPassword) {
                $tempPassword = $rawPassword;
                session()->forget('guest_temp_pw_' . $lead->id);
            }
        }

        if (!$tempPassword && $createPasswordWhenMissing) {
            $hasExistingStudent = !empty($lead->converted_to_masv)
                && DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->whereNotNull('password')->where('password', '<>', '')->exists();

            if ($hasExistingStudent || (!empty($lead->password) && empty($order->guest_temp_password))) {
                return;
            }

            $tempPassword = Str::random(10);
            $hashedPassword = Hash::make($tempPassword);

            DB::table('table_center_leads')->where('id', $lead->id)->update([
                'password' => $hashedPassword,
                'updated_at' => now(),
            ]);

            if (!empty($lead->converted_to_masv)) {
                DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->update([
                    'password' => $hashedPassword,
                    'temp_password_active' => 1,
                    'force_password_change' => 1,
                    'updated_at' => now(),
                ]);
            }

            DB::table('table_center_orders')->where('id', $order->id)->update([
                'guest_temp_password' => encrypt($tempPassword),
                'updated_at' => now(),
            ]);
        }

        if ($tempPassword) {
            if ($this->guestCheckoutHandler->sendWelcomeEmail($lead->id, $tempPassword, $order->id)) {
                DB::table('table_center_orders')->where('id', $order->id)->update([
                    'guest_temp_password' => null,
                ]);
            }
        }
    }

    /**
     * Set the verified sender and reply-to the center contact email.
     *
     * @param Message $message
     * @param string $centerName
     *
     * @return void
     */
    private function setSender(Message $message, string $centerName): void
    {
        $message->from(config('mail.from.address'), $centerName);

        $contactEmail = setting('center.contact_email', '');
        if (filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
            $message->replyTo($contactEmail, $centerName);
        }
    }

    /**
     * Determine whether the current session can access the order.
     *
     * @param object $order
     *
     * @return bool
     */
    private function canAccessOrder(object $order): bool
    {
        $currentLeadId = session('center_lead_id');

        if ($currentLeadId && (int)$order->lead_id === (int)$currentLeadId) {
            return true;
        }

        $guestOrders = (array)session('guest_orders', []);

        if (in_array((int)$order->id, $guestOrders, true) || (int)session('guest_order_id') === (int)$order->id) {
            return true;
        }

        if (session('emailadmin') || session('emailtrungtam')) {
            return true;
        }

        $currentMasv = session('masv');

        if ($currentMasv && session('is_center_sv')) {
            return DB::table('table_center_leads')
                ->where('id', $order->lead_id)
                ->where('converted_to_masv', $currentMasv)
                ->exists();
        }

        return false;
    }
}
