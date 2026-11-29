<?php

namespace App\Constants;

class CenterOrderConstants
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_MOMO = 'momo';
    public const METHOD_VNPAY = 'vnpay';
    public const METHOD_PAYOS = 'payos';
    public const METHOD_FREE = 'free';

    public const PAYMENT_METHOD_BANK_TRANSFER = self::METHOD_BANK_TRANSFER;
    public const PAYMENT_METHOD_MOMO = self::METHOD_MOMO;
    public const PAYMENT_METHOD_VNPAY = self::METHOD_VNPAY;
    public const PAYMENT_METHOD_PAYOS = self::METHOD_PAYOS;
    public const PAYMENT_METHOD_FREE = self::METHOD_FREE;

    public const CHECKOUT_GUEST = 'guest';
    public const CHECKOUT_INTERNAL = 'internal';
    public const CHECKOUT_TYPE_GUEST = self::CHECKOUT_GUEST;
    public const CHECKOUT_TYPE_INTERNAL = self::CHECKOUT_INTERNAL;

    public const INVOICE_YES = 'yes';
    public const INVOICE_NO = 'no';

    public const PROOF_YES = 'yes';
    public const PROOF_NO = 'no';

    public const TYPE_NEW = 'tuyen_moi';
    public const TYPE_RENEWAL = 'tai_tuc';

    public const COLUMN_ORDER_TYPE = 'loai_don';

    public const ORDER_TYPES = [
        self::TYPE_NEW,
        self::TYPE_RENEWAL,
    ];

    public const ORDER_TYPE_LABELS = [
        self::TYPE_NEW => 'Tuyển mới',
        self::TYPE_RENEWAL => 'Tái tục',
    ];

    public const TABLE = 'table_center_orders';

    public const MSG_AMOUNT_MIN_INVALID = 'Khoảng tiền từ phải là số không âm.';
    public const MSG_AMOUNT_MAX_INVALID = 'Khoảng tiền đến phải là số không âm.';
    public const MSG_AMOUNT_RANGE_INVALID = 'Khoảng tiền đến phải lớn hơn hoặc bằng khoảng tiền từ.';
    public const MSG_DATE_RANGE_INVALID = 'Ngày tạo đến không được nhỏ hơn ngày tạo từ.';

    public const DASHBOARD_REVENUE_TITLE = 'Tổng doanh thu';
    public const DASHBOARD_REVENUE_TOTAL_LABEL = 'Tổng doanh thu đã xác nhận';
    public const DASHBOARD_REVENUE_ORDERS_LABEL = 'đơn';
    public const DASHBOARD_REVENUE_NOTE_ALL_TIME = 'Doanh thu đã xác nhận toàn thời gian, không phụ thuộc bộ lọc ngày';
    public const DASHBOARD_REVENUE_NOTE_PERIOD = 'Doanh thu đã xác nhận theo kỳ đang xem';
    public const DASHBOARD_CURRENCY_SUFFIX = 'đ';
    public const DASHBOARD_TONE_RENEWAL = 'renewal';
    public const DASHBOARD_TONE_NEW = 'new';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ thanh toán',
        self::STATUS_PAID => 'Chờ xác nhận',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_CANCELLED => 'Đã hủy',
        self::STATUS_REFUNDED => 'Đã hoàn tiền',
    ];

    public const STATUS_CLASSES = [
        self::STATUS_PENDING => 'order-badge order-badge-pending',
        self::STATUS_PAID => 'order-badge order-badge-paid',
        self::STATUS_CONFIRMED => 'order-badge order-badge-confirmed',
        self::STATUS_CANCELLED => 'order-badge order-badge-cancelled',
        self::STATUS_REFUNDED => 'order-badge order-badge-refunded',
    ];

    public const PAYMENT_METHOD_LABELS = [
        self::METHOD_BANK_TRANSFER => 'Chuyển khoản',
        self::METHOD_MOMO => 'MoMo',
        self::METHOD_VNPAY => 'VNPay',
        self::METHOD_PAYOS => 'PayOS',
        self::METHOD_FREE => 'Miễn phí',
    ];

    /**
     * Map order status to human readable label.
     *
     * @param string|null $status
     *
     * @return string
     */
    public static function getStatusLabel(?string $status): string
    {
        return self::STATUS_LABELS[(string)$status] ?? ((string)$status ?: 'N/A');
    }

    /**
     * Map order status to CSS badge class.
     *
     * @param string|null $status
     *
     * @return string
     */
    public static function getStatusClass(?string $status): string
    {
        return self::STATUS_CLASSES[(string)$status] ?? 'order-badge order-badge-refunded';
    }

    /**
     * Map payment method to human readable label.
     *
     * @param string|null $method
     *
     * @return string
     */
    public static function getPaymentMethodLabel(?string $method): string
    {
        return self::PAYMENT_METHOD_LABELS[(string)$method] ?? (strtoupper((string)$method) ?: 'N/A');
    }

    /**
     * Map lead status to human readable label.
     *
     * @param string|null $status
     *
     * @return string
     */
    public static function getLeadStatusLabel(?string $status): string
    {
        $labels = CenterLeadConstants::getLeadStatusLabels();

        return $labels[(string)$status] ?? ((string)$status ?: '');
    }

    /**
     * Map checkout type to human readable label.
     *
     * @param int|bool $isGuestCheckout
     *
     * @return string
     */
    public static function getCheckoutTypeLabel(int|bool $isGuestCheckout): string
    {
        return $isGuestCheckout ? 'Khách checkout' : 'Nội bộ';
    }

    /**
     * Resolve order type from checkout context.
     *
     * @param bool $isGuestCheckout
     * @param string|null $existingMasv
     *
     * @return string
     */
    public static function resolveOrderType(bool $isGuestCheckout, ?string $existingMasv = null): string
    {
        if ($isGuestCheckout) {
            return self::TYPE_NEW;
        }

        $masv = trim((string) $existingMasv);

        return '' !== $masv ? self::TYPE_RENEWAL : self::TYPE_NEW;
    }

    /**
     * Map order type to human readable label.
     *
     * @param string|null $orderType
     *
     * @return string
     */
    public static function getOrderTypeLabel(?string $orderType): string
    {
        return self::ORDER_TYPE_LABELS[(string) $orderType] ?? ((string) $orderType ?: 'N/A');
    }

    /**
     * Get list of all order status options.
     *
     * @return array
     */
    public static function getStatusOptions(): array
    {
        return self::STATUS_LABELS;
    }

    /**
     * Get detail status pill metadata (label, bg, color, border).
     *
     * @param string|null $status
     *
     * @return array
     */
    public static function getStatusMeta(?string $status): array
    {
        $map = [
            self::STATUS_PENDING => ['label' => 'Chờ thanh toán', 'bg' => '#fff7ed', 'color' => '#c2410c', 'border' => '#fed7aa'],
            self::STATUS_PAID => ['label' => 'Chờ xác nhận', 'bg' => '#eff6ff', 'color' => '#1d4ed8', 'border' => '#bfdbfe'],
            self::STATUS_CONFIRMED => ['label' => 'Đã xác nhận', 'bg' => '#ecfdf5', 'color' => '#047857', 'border' => '#a7f3d0'],
            self::STATUS_CANCELLED => ['label' => 'Đã hủy', 'bg' => '#fef2f2', 'color' => '#b91c1c', 'border' => '#fecaca'],
            self::STATUS_REFUNDED => ['label' => 'Đã hoàn tiền', 'bg' => '#f8fafc', 'color' => '#475569', 'border' => '#e2e8f0'],
        ];

        return $map[(string)$status] ?? ['label' => (string)$status, 'bg' => '#f8fafc', 'color' => '#475569', 'border' => '#e2e8f0'];
    }
}
