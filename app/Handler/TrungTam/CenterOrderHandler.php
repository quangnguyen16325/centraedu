<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterOrderConstants;
use App\Repository\Center\CenterOrderRepository;
use App\Services\Center\LeadConversionService;
use App\Services\Center\CenterInvoiceService;
use App\Validators\Request\CenterOrderRequestValidator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CenterOrderHandler
{
    public function __construct(
        private readonly CenterOrderRepository $orderRepository,
        private readonly CenterInvoiceService $invoiceService,
        private readonly LeadConversionService $conversionService,
        private readonly CenterOrderRequestValidator $validator
    ) {
    }

    /**
     * Get order list data with stats and filters.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getListData(array $filters): array
    {
        $validatedFilters = $this->validator->validateIndex($filters);
        $normalizedFilters = $this->normalizeFilters($validatedFilters);
        $orders = $this->orderRepository->getPaginatedList($normalizedFilters);

        $orders->getCollection()->transform(static function (object $order): object {
            $order->can_confirm = CenterOrderConstants::STATUS_PAID === $order->trang_thai;
            $order->can_cancel = in_array($order->trang_thai, [
                CenterOrderConstants::STATUS_PENDING,
                CenterOrderConstants::STATUS_PAID,
            ], true);
            $order->status_label = CenterOrderConstants::getStatusLabel((string)$order->trang_thai);
            $order->status_class = CenterOrderConstants::getStatusClass((string)$order->trang_thai);

            return $order;
        });

        $hasFilters = collect($normalizedFilters)
            ->except(['per_page'])
            ->filter(static fn ($v) => null !== $v && '' !== $v)
            ->isNotEmpty();

        $activeFilters = [];

        if (!empty($normalizedFilters['search'])) {
            $activeFilters[] = ['icon' => 'fa-search', 'text' => '"' . Str::limit($normalizedFilters['search'], 20) . '"'];
        }

        if (!empty($normalizedFilters['status'])) {
            $activeFilters[] = ['icon' => 'fa-tag', 'text' => CenterOrderConstants::getStatusLabel($normalizedFilters['status'])];
        }

        if (!empty($normalizedFilters['payment_method'])) {
            $activeFilters[] = ['icon' => 'fa-credit-card', 'text' => strtoupper($normalizedFilters['payment_method'])];
        }

        if (!empty($normalizedFilters['checkout_type'])) {
            $activeFilters[] = ['icon' => 'fa-user', 'text' => CenterOrderConstants::CHECKOUT_TYPE_GUEST === $normalizedFilters['checkout_type'] ? 'Khách vãng lai' : 'Học viên nội bộ'];
        }

        if (!empty($normalizedFilters['invoice_requested'])) {
            $activeFilters[] = ['icon' => 'fa-file-text-o', 'text' => CenterOrderConstants::INVOICE_YES === $normalizedFilters['invoice_requested'] ? 'Có HĐ' : 'Không HĐ'];
        }

        if (!empty($normalizedFilters['has_proof'])) {
            $activeFilters[] = ['icon' => 'fa-picture-o', 'text' => CenterOrderConstants::PROOF_YES === $normalizedFilters['has_proof'] ? 'Có chứng từ' : 'Chưa có chứng từ'];
        }

        if (null !== $normalizedFilters['date_from'] || null !== $normalizedFilters['date_to']) {
            $activeFilters[] = ['icon' => 'fa-calendar', 'text' => ($normalizedFilters['date_from'] ?? '...') . ' → ' . ($normalizedFilters['date_to'] ?? '...')];
        }

        if (null !== $normalizedFilters['amount_min'] || null !== $normalizedFilters['amount_max']) {
            $activeFilters[] = [
                'icon' => 'fa-money',
                'text' => number_format($normalizedFilters['amount_min'] ?? 0) . 'đ - '
                    . (null !== $normalizedFilters['amount_max'] ? number_format($normalizedFilters['amount_max']) . 'đ' : '...'),
            ];
        }

        $hasAdvancedFilters = !empty($normalizedFilters['invoice_requested'])
            || !empty($normalizedFilters['has_proof'])
            || null !== $normalizedFilters['date_from']
            || null !== $normalizedFilters['date_to']
            || null !== $normalizedFilters['amount_min']
            || null !== $normalizedFilters['amount_max'];

        $stats = $this->orderRepository->getStats($normalizedFilters);
        $paymentMethods = $this->orderRepository->getPaymentMethodOptions();

        return [
            'orders' => $orders,
            'stats' => $stats,
            'statCards' => $this->buildStatCards($stats, $normalizedFilters),
            'filters' => $normalizedFilters,
            'hasFilters' => $hasFilters,
            'hasAdvancedFilters' => $hasAdvancedFilters,
            'activeFilters' => $activeFilters,
            'paymentMethods' => $paymentMethods,
            'statusLabels' => CenterOrderConstants::STATUS_LABELS,
            'statusClasses' => CenterOrderConstants::STATUS_CLASSES,
            'paymentMethodLabels' => CenterOrderConstants::PAYMENT_METHOD_LABELS,
            'statusOptions' => CenterOrderConstants::getStatusOptions(),
            'statusSelectOptions' => $this->buildStatusSelectOptions(),
            'paymentMethodSelectOptions' => $this->buildPaymentMethodSelectOptions($paymentMethods),
            'checkoutTypeSelectOptions' => $this->buildCheckoutTypeSelectOptions(),
            'invoiceSelectOptions' => $this->buildInvoiceSelectOptions(),
            'proofSelectOptions' => $this->buildProofSelectOptions(),
        ];
    }

    /**
     * Get export configuration and cursor dataset for CSV streaming.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getExportData(array $filters): array
    {
        $validatedFilters = $this->validator->validateIndex($filters);
        $normalizedFilters = $this->normalizeFilters($validatedFilters);

        return [
            'filename' => 'center_orders_' . now()->format('Ymd_His') . '.csv',
            'headers' => [
                'Ma don',
                'Trang thai',
                'Loai checkout',
                'Khach hang',
                'Email',
                'SDT',
                'Lead ID',
                'Ma sinh vien',
                'Trang thai Lead',
                'Phuong thuc',
                'Bank Ref',
                'PayOS Trans ID',
                'Ma Coupon',
                'Tong tien',
                'Giam gia',
                'Thanh toan',
                'So khoa hoc',
                'Danh sach khoa hoc',
                'Yeu cau VAT',
                'Ten cong ty VAT',
                'MST VAT',
                'Email VAT',
                'Ngay tao',
                'Ngay xac nhan',
                'Ngay huy',
                'Nguoi xac nhan',
                'Ghi chu',
            ],
            'cursor' => $this->orderRepository->getExportCursor($normalizedFilters),
        ];
    }

    /**
     * Map order data object to CSV export row.
     *
     * @param object $order
     *
     * @return array
     */
    public function mapExportRow(object $order): array
    {
        return [
            $order->order_code,
            CenterOrderConstants::getStatusLabel((string)$order->trang_thai),
            CenterOrderConstants::getCheckoutTypeLabel((int)($order->is_guest_checkout ?? 0)),
            $order->customer_name ?: '',
            $order->customer_email ?: '',
            $order->customer_phone ?: '',
            $order->lead_id ?: '',
            $order->converted_to_masv ?: '',
            CenterOrderConstants::getLeadStatusLabel($order->lead_status),
            CenterOrderConstants::getPaymentMethodLabel($order->phuong_thuc),
            $order->bank_ref ?: '',
            $order->payos_transaction_id ?: '',
            $order->coupon_code ?: '',
            (float)($order->tong_tien ?? 0),
            (float)($order->giam_gia ?? 0),
            (float)($order->thanh_toan ?? 0),
            (int)($order->course_count ?? 0),
            trim((string)($order->course_titles ?? '')),
            !empty($order->vat_requested) ? 'Có' : 'Không',
            $order->vat_company_name ?: '',
            $order->vat_tax_code ?: '',
            $order->vat_email ?: '',
            $order->created_at ?: '',
            $order->confirmed_at ?: '',
            $order->cancelled_at ?: '',
            $order->confirmed_by ?: '',
            $order->ghi_chu ?: '',
        ];
    }

    /**
     * Get detail data for one order.
     *
     * @param int|string $id
     *
     * @return array|null
     */
    public function getDetailData(int|string $id): ?array
    {
        $orderId = $this->validator->validateId($id);
        $data = $this->orderRepository->getDetailData($orderId);

        if (!$data) {
            return null;
        }

        $order = $data['order'];
        $order->can_confirm = CenterOrderConstants::STATUS_PAID === $order->trang_thai;
        $order->can_cancel = in_array($order->trang_thai, [
            CenterOrderConstants::STATUS_PENDING,
            CenterOrderConstants::STATUS_PAID,
        ], true);

        $data['status'] = CenterOrderConstants::getStatusMeta($order->trang_thai ?? null);
        $data['discountAmount'] = (float)($order->discount_amount ?? $order->giam_gia ?? 0);
        $data['customerName'] = $order->customer_name ?? $order->ho_ten ?? 'Chưa có thông tin';
        $data['customerEmail'] = $order->customer_email ?? $order->email ?? 'Chưa có email';
        $data['customerPhone'] = $order->customer_phone ?? $order->phone ?? 'Chưa có SĐT';

        return $data;
    }

    /**
     * Confirm one order and grant course access.
     *
     * @param int|string $id
     *
     * @return array
     */
    public function confirmPayment(int|string $id): array
    {
        $orderId = $this->validator->validateId($id);
        $confirmedBy = (string)(session('emailtrungtam') ?: session('email') ?: 'system');

        $result = $this->orderRepository->confirmPaymentWithLock($orderId, $confirmedBy);

        if (!$result['ok']) {
            return $result;
        }

        $order = $result['order'];
        $items = $result['items'];

        $masv = $this->conversionService->convertLead(
            (int)$order->lead_id,
            (bool)($order->is_guest_checkout ?? false)
        );

        if ($masv) {
            $this->conversionService->enrollInPurchasedClasses($masv, (int)$order->lead_id, $orderId);
        }

        $this->schedulePaymentEmails($orderId, $items);
        $this->scheduleGuestWelcomeEmail($orderId);

        return [
            'ok' => true,
            'order_code' => $order->order_code,
            'masv' => $masv,
        ];
    }

    /**
     * Cancel one order.
     *
     * @param int|string $id
     *
     * @return array
     */
    public function cancel(int|string $id): array
    {
        $orderId = $this->validator->validateId($id);
        $result = $this->orderRepository->cancelWithLock($orderId);

        if (!$result['ok']) {
            return $result;
        }

        return [
            'ok' => true,
            'order_code' => $result['order']->order_code,
            'already_cancelled' => !empty($result['already_cancelled']),
        ];
    }

    /**
     * Normalize list filters.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeFilters(array $filters): array
    {
        $status = trim((string)($filters['status'] ?? ($filters['trang_thai'] ?? '')));
        $paymentMethod = trim((string)($filters['payment_method'] ?? ($filters['phuong_thuc'] ?? '')));
        $checkoutType = trim((string)($filters['checkout_type'] ?? ''));
        $invoiceRequested = trim((string)($filters['invoice_requested'] ?? ''));
        $hasProof = trim((string)($filters['has_proof'] ?? ''));

        return [
            'search' => trim((string)($filters['search'] ?? '')),
            'status' => $status,
            'payment_method' => $paymentMethod,
            'checkout_type' => in_array($checkoutType, [CenterOrderConstants::CHECKOUT_TYPE_GUEST, CenterOrderConstants::CHECKOUT_TYPE_INTERNAL], true) ? $checkoutType : '',
            'invoice_requested' => in_array($invoiceRequested, [CenterOrderConstants::INVOICE_YES, CenterOrderConstants::INVOICE_NO], true) ? $invoiceRequested : '',
            'has_proof' => in_array($hasProof, [CenterOrderConstants::PROOF_YES, CenterOrderConstants::PROOF_NO], true) ? $hasProof : '',
            'date_from' => $this->normalizeDate($filters['date_from'] ?? null),
            'date_to' => $this->normalizeDate($filters['date_to'] ?? null),
            'amount_min' => $this->normalizeNumeric($filters['amount_min'] ?? null),
            'amount_max' => $this->normalizeNumeric($filters['amount_max'] ?? null),
            'per_page' => $this->normalizePerPage($filters['per_page'] ?? null),
        ];
    }

    /**
     * Normalize a date string.
     *
     * @param mixed $value
     *
     * @return string|null
     */
    private function normalizeDate(mixed $value): ?string
    {
        $date = trim((string)$value);

        if ('' === $date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return null;
        }

        return $date;
    }

    /**
     * Normalize a numeric filter.
     *
     * @param mixed $value
     *
     * @return float|null
     */
    private function normalizeNumeric(mixed $value): ?float
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        return (float)$value;
    }

    /**
     * Normalize one per-page value.
     *
     * @param mixed $value
     *
     * @return int
     */
    private function normalizePerPage(mixed $value): int
    {
        $perPage = (int)$value;

        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            return 25;
        }

        return $perPage;
    }

    /**
     * Schedule payment emails after the response is returned.
     *
     * @param int $orderId
     * @param Collection $items
     *
     * @return void
     */
    private function schedulePaymentEmails(int $orderId, Collection $items): void
    {
        app()->terminating(function () use ($orderId, $items): void {
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }

            $order = DB::table('table_center_orders')->where('id', $orderId)->first();

            if (!$order) {
                return;
            }

            $this->sendConfirmationEmail($order, $items);
            $this->sendInvoiceRequestEmail($order, $items);
            $this->invoiceService->sendInvoiceForOrder($orderId, $items);
        });
    }

    /**
     * Send the order confirmation email.
     *
     * @param object $order
     * @param Collection $items
     *
     * @return void
     */
    private function sendConfirmationEmail(object $order, Collection $items): void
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
                'classInfo' => $this->buildClassInfo($items),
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
        } catch (\Exception $e) {
            Log::warning('Order confirmation email failed: ' . $e->getMessage());
        }
    }

    /**
     * Send the VAT invoice request email.
     *
     * @param object $order
     * @param Collection $items
     *
     * @return void
     */
    private function sendInvoiceRequestEmail(object $order, Collection $items): void
    {
        if (empty($order->vat_requested) || empty($order->vat_email)) {
            return;
        }

        try {
            $lead = DB::table('table_center_leads')->where('id', $order->lead_id)->first();
            $centerName = setting('center.name', 'Trung tâm Đào tạo');

            Mail::send('center.emails.invoice_request', [
                'order' => DB::table('table_center_orders')->where('id', $order->id)->first(),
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
        } catch (\Exception $e) {
            Log::warning('Order invoice request email failed: ' . $e->getMessage());
        }
    }

    /**
     * Schedule guest account email after the response is returned.
     *
     * @param int $orderId
     *
     * @return void
     */
    private function scheduleGuestWelcomeEmail(int $orderId): void
    {
        app()->terminating(function () use ($orderId): void {
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }

            $order = DB::table('table_center_orders')->where('id', $orderId)->first();

            if (!$order || empty($order->is_guest_checkout)) {
                return;
            }

            $this->sendGuestWelcomeEmail($order);
        });
    }

    /**
     * Send guest login credentials for a confirmed order.
     *
     * @param object $order
     *
     * @return void
     */
    private function sendGuestWelcomeEmail(object $order): void
    {
        try {
            $lead = DB::table('table_center_leads')->where('id', $order->lead_id)->first();

            if (!$lead || !$lead->email) {
                return;
            }

            $credentials = $this->resolveGuestCredentials($order, (int)$lead->id);

            if (!$credentials) {
                return;
            }

            $student = !empty($lead->converted_to_masv)
                ? DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->first()
                : null;
            $items = DB::table('table_center_order_items')->where('order_id', $order->id)->get();
            $centerName = setting('center.name', 'Trung tâm Đào tạo');
            $loginUrl = config('app.url') . (config('app.is_center') ? '/dang-nhap' : '/center/dang-nhap');

            Mail::send('center.emails.guest_welcome', [
                'leadName' => $lead->ho_ten,
                'email' => $student->email ?? $lead->email,
                'password' => $credentials['password'],
                'otp' => $credentials['otp'] ?? '',
                'order' => $order,
                'items' => $items,
                'centerName' => $centerName,
                'loginUrl' => $loginUrl,
                'primaryColor' => setting('center.primary_color', '#0D1B3D'),
                'contactEmail' => setting('center.contact_email', ''),
                'contactPhone' => setting('center.contact_phone', ''),
            ], function ($message) use ($lead, $student, $order, $centerName) {
                $message->to($student->email ?? $lead->email, $lead->ho_ten)
                    ->bcc('support@edura.edu.vn')
                    ->subject("Khóa học đã được thêm vào tài khoản của bạn - {$order->order_code}");

                $this->setSender($message, $centerName);
            });

            DB::table('table_center_orders')->where('id', $order->id)->update([
                'guest_temp_password' => null,
                'updated_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::warning('Guest welcome email failed: ' . $e->getMessage());
        }
    }

    /**
     * Resolve or issue guest temporary credentials.
     *
     * @param object $order
     * @param int $leadId
     *
     * @return array|null
     */
    private function resolveGuestCredentials(object $order, int $leadId): ?array
    {
        $credentials = $this->conversionService->issueTemporaryLoginCredentials($leadId);

        if ($credentials) {
            return $credentials;
        }

        if (!empty($order->guest_temp_password)) {
            try {
                return [
                    'password' => decrypt($order->guest_temp_password),
                    'otp' => '',
                ];
            } catch (\Exception $e) {
                Log::warning('Guest temp password decrypt failed: ' . $e->getMessage());
            }
        }

        return null;
    }

    /**
     * Build class info for the confirmation email.
     *
     * @param Collection $items
     *
     * @return array
     */
    private function buildClassInfo(Collection $items): array
    {
        $classInfo = [];

        foreach ($items as $item) {
            $classes = DB::table('table_center_lophocphan as lhp')
                ->leftJoin('table_giangvien as gv', 'gv.id', '=', 'lhp.id_gv')
                ->where('lhp.khoa_hoc_id', $item->khoa_hoc_id)
                ->select(
                    'lhp.ten_lop',
                    'lhp.lich_hoc',
                    'lhp.phong',
                    DB::raw("CONCAT(gv.hodem, ' ', gv.ten) as gv_name")
                )
                ->get();

            if ($classes->isNotEmpty()) {
                $classInfo[] = [
                    'course_name' => $item->ten_khoa_hoc,
                    'classes' => $classes,
                ];
            }
        }

        return $classInfo;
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
     * Build stat card items for the view.
     *
     * @param array $stats
     * @param array $filters
     *
     * @return array
     */
    private function buildStatCards(array $stats, array $filters): array
    {
        return [
            [
                'count' => number_format($stats['confirmed_revenue'] ?? 0) . 'đ',
                'label' => 'Doanh thu đã xác nhận',
                'icon' => 'fa-money',
                'type' => 'success',
                'numberColor' => '#10b981',
            ],
            [
                'count' => $stats['total_orders'] ?? 0,
                'label' => 'Tổng số đơn hàng',
                'icon' => 'fa-shopping-bag',
                'type' => 'primary',
                'url' => route('center.orders.index'),
            ],
            [
                'count' => $stats['paid_orders'] ?? 0,
                'label' => 'Chờ xác nhận',
                'icon' => 'fa-credit-card',
                'type' => 'info',
                'url' => route('center.orders.index', array_merge($filters, ['status' => CenterOrderConstants::STATUS_PAID])),
            ],
            [
                'count' => $stats['pending_orders'] ?? 0,
                'label' => 'Chờ thanh toán',
                'icon' => 'fa-clock-o',
                'type' => 'warning',
                'url' => route('center.orders.index', array_merge($filters, ['status' => CenterOrderConstants::STATUS_PENDING])),
            ],
        ];
    }

    /**
     * Build status select options for filter bar.
     *
     * @return array
     */
    private function buildStatusSelectOptions(): array
    {
        $options = [['value' => '', 'label' => 'Tất cả trạng thái']];

        foreach (CenterOrderConstants::STATUS_LABELS as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Build payment method select options for filter bar.
     *
     * @param iterable $paymentMethods
     *
     * @return array
     */
    private function buildPaymentMethodSelectOptions(iterable $paymentMethods): array
    {
        $options = [['value' => '', 'label' => 'Tất cả phương thức']];

        foreach ($paymentMethods as $method) {
            $val = (string)$method;
            $options[] = [
                'value' => $val,
                'label' => CenterOrderConstants::getPaymentMethodLabel($val),
            ];
        }

        return $options;
    }

    /**
     * Build checkout type select options for filter bar.
     *
     * @return array
     */
    private function buildCheckoutTypeSelectOptions(): array
    {
        return [
            ['value' => '', 'label' => 'Tất cả đối tượng'],
            ['value' => CenterOrderConstants::CHECKOUT_TYPE_GUEST, 'label' => 'Khách vãng lai'],
            ['value' => CenterOrderConstants::CHECKOUT_TYPE_INTERNAL, 'label' => 'Học viên nội bộ'],
        ];
    }

    /**
     * Build invoice select options for filter bar.
     *
     * @return array
     */
    private function buildInvoiceSelectOptions(): array
    {
        return [
            ['value' => '', 'label' => 'Tất cả HĐ'],
            ['value' => CenterOrderConstants::INVOICE_YES, 'label' => 'Yêu cầu xuất HĐ'],
            ['value' => CenterOrderConstants::INVOICE_NO, 'label' => 'Không yêu cầu HĐ'],
        ];
    }

    /**
     * Build proof select options for filter bar.
     *
     * @return array
     */
    private function buildProofSelectOptions(): array
    {
        return [
            ['value' => '', 'label' => 'Tất cả chứng từ'],
            ['value' => CenterOrderConstants::PROOF_YES, 'label' => 'Đã tải lên chứng từ'],
            ['value' => CenterOrderConstants::PROOF_NO, 'label' => 'Chưa tải chứng từ'],
        ];
    }
}
