<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterOrderConstants;
use App\Constants\CenterPaymentConfigConstants;
use App\Repository\Center\CenterOrderRepository;
use App\Repository\Center\CenterPaymentConfigRepository;
use Carbon\Carbon;

class CenterPaymentConfigHandler
{
    public function __construct(
        private readonly CenterPaymentConfigRepository $paymentConfigRepository,
        private readonly CenterOrderRepository $orderRepository
    ) {}

    /**
     * Get complete payment configuration page data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getPaymentConfigPageData(array $filters): array
    {
        $normalizedFilters = $this->normalizeFilters($filters);
        $rawSettings = $this->paymentConfigRepository->getSettings();

        $settings = $this->buildSettingsData($rawSettings);
        $stats = $this->buildPaymentStatsData($normalizedFilters);
        $paginatedOrders = $this->buildPaginatedOrders($normalizedFilters);
        $filterOptions = $this->buildFilterOptions($normalizedFilters);

        $activeGatewaysCount = 0;

        if (!empty($settings['vnpay']['enabled'])) {
            $activeGatewaysCount++;
        }

        if (!empty($settings['momo']['enabled'])) {
            $activeGatewaysCount++;
        }

        if (!empty($settings['bank']['enabled'])) {
            $activeGatewaysCount++;
        }

        if (!empty($settings['payos']['configured'])) {
            $activeGatewaysCount++;
        }

        $statCards = [
            [
                'count' => $stats['total_revenue_formatted'],
                'label' => 'Doanh thu xác nhận',
                'icon' => 'fa-money',
                'type' => 'success',
                'numberColor' => '#10b981',
            ],
            [
                'count' => $stats['total_orders'],
                'label' => 'Tổng số đơn hàng',
                'icon' => 'fa-shopping-cart',
                'type' => 'info',
                'numberColor' => '#3b82f6',
            ],
            [
                'count' => $stats['confirmed_orders'],
                'label' => 'Đã xác nhận',
                'icon' => 'fa-check-circle',
                'type' => 'primary',
                'numberColor' => 'var(--primary-color, #801c1c)',
            ],
            [
                'count' => $stats['pending_orders'],
                'label' => 'Chờ xử lý',
                'icon' => 'fa-clock-o',
                'type' => 'warning',
                'numberColor' => '#f59e0b',
            ],
        ];

        return [
            'settings' => $settings,
            'stats' => $stats,
            'stat_cards' => $statCards,
            'orders' => $paginatedOrders['items'],
            'pagination' => $paginatedOrders['meta'],
            'orders_paginator' => $paginatedOrders['paginator'],
            'filters' => $filterOptions,
            'active_gateways_count' => $activeGatewaysCount,
            'js_constants' => [
                'api_url' => url('/admincp/center/cau-hinh-thanh-toan'),
                'copy_success_msg' => CenterPaymentConfigConstants::COPY_SUCCESS,
            ],
        ];
    }

    /**
     * Save payment settings to DB preserving unedited secrets.
     *
     * @param array $requestData
     *
     * @return void
     */
    public function saveSettings(array $requestData): void
    {
        $existingSettings = $this->paymentConfigRepository->getSettings();

        $vnpaySecret = $existingSettings[CenterPaymentConfigConstants::KEY_VNPAY_HASH_SECRET] ?? '';
        $shouldChangeVnpay = !empty($requestData['change_vnpay_secret']);
        $newVnpaySecret = trim((string)($requestData['vnpay_hash_secret'] ?? ''));
        
        if ($shouldChangeVnpay || ('' !== $newVnpaySecret && !str_contains($newVnpaySecret, '••••'))) {
            $vnpaySecret = $newVnpaySecret;
        }

        $momoSecret = $existingSettings[CenterPaymentConfigConstants::KEY_MOMO_SECRET_KEY] ?? '';
        $shouldChangeMomo = !empty($requestData['change_momo_secret']);
        $newMomoSecret = trim((string)($requestData['momo_secret_key'] ?? ''));
        
        if ($shouldChangeMomo || ('' !== $newMomoSecret && !str_contains($newMomoSecret, '••••'))) {
            $momoSecret = $newMomoSecret;
        }

        $settings = [
            CenterPaymentConfigConstants::KEY_VNPAY_ENABLED => !empty($requestData['vnpay_enabled']) ? '1' : '0',
            CenterPaymentConfigConstants::KEY_VNPAY_TMN_CODE => trim((string)($requestData['vnpay_tmn_code'] ?? '')),
            CenterPaymentConfigConstants::KEY_VNPAY_HASH_SECRET => $vnpaySecret,
            CenterPaymentConfigConstants::KEY_VNPAY_SANDBOX => !empty($requestData['vnpay_sandbox']) ? '1' : '0',

            CenterPaymentConfigConstants::KEY_MOMO_ENABLED => !empty($requestData['momo_enabled']) ? '1' : '0',
            CenterPaymentConfigConstants::KEY_MOMO_PARTNER_CODE => trim((string)($requestData['momo_partner_code'] ?? '')),
            CenterPaymentConfigConstants::KEY_MOMO_ACCESS_KEY => trim((string)($requestData['momo_access_key'] ?? '')),
            CenterPaymentConfigConstants::KEY_MOMO_SECRET_KEY => $momoSecret,
            CenterPaymentConfigConstants::KEY_MOMO_SANDBOX => !empty($requestData['momo_sandbox']) ? '1' : '0',

            CenterPaymentConfigConstants::KEY_BANK_ENABLED => isset($requestData['bank_enabled']) ? (!empty($requestData['bank_enabled']) ? '1' : '0') : '1',
            CenterPaymentConfigConstants::KEY_BANK_NAME => trim((string)($requestData['bank_name'] ?? '')),
            CenterPaymentConfigConstants::KEY_BANK_ACCOUNT => trim((string)($requestData['bank_account'] ?? '')),
            CenterPaymentConfigConstants::KEY_BANK_HOLDER => trim((string)($requestData['bank_holder'] ?? '')),
            CenterPaymentConfigConstants::KEY_BANK_BRANCH => trim((string)($requestData['bank_branch'] ?? '')),
        ];

        $this->paymentConfigRepository->saveSettings($settings);
    }

    private function normalizeFilters(array $filters): array
    {
        $fromDate = trim((string)($filters['from_date'] ?? ($filters['date_from'] ?? '')));
        $toDate = trim((string)($filters['to_date'] ?? ($filters['date_to'] ?? '')));
        $phuongThuc = trim((string)($filters['phuong_thuc'] ?? ($filters['payment_method'] ?? '')));
        $trangThai = trim((string)($filters['trang_thai'] ?? ($filters['status'] ?? '')));
        $search = trim((string)($filters['search'] ?? ''));
        $page = max(1, (int)($filters['page'] ?? 1));
        $perPage = max(5, min(100, (int)($filters['per_page'] ?? 15)));

        return [
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'date_from' => $fromDate,
            'date_to' => $toDate,
            'phuong_thuc' => $phuongThuc,
            'payment_method' => $phuongThuc,
            'trang_thai' => $trangThai,
            'status' => $trangThai,
            'search' => $search,
            'page' => $page,
            'per_page' => $perPage,
        ];
    }

    private function buildSettingsData(array $raw): array
    {
        $vnpaySecret = $raw[CenterPaymentConfigConstants::KEY_VNPAY_HASH_SECRET] ?? '';
        $momoSecret = $raw[CenterPaymentConfigConstants::KEY_MOMO_SECRET_KEY] ?? '';

        $payosClientId = (string) env('PAYOS_CLIENT_ID', '');
        $payosApiKey = (string) env('PAYOS_API_KEY', '');
        $payosChecksumKey = (string) env('PAYOS_CHECKSUM_KEY', '');

        return [
            'vnpay' => [
                'enabled' => '1' === (string)($raw[CenterPaymentConfigConstants::KEY_VNPAY_ENABLED] ?? '0'),
                'tmn_code' => $raw[CenterPaymentConfigConstants::KEY_VNPAY_TMN_CODE] ?? '',
                'hash_secret_masked' => $this->maskSecret($vnpaySecret),
                'has_secret' => '' !== trim($vnpaySecret),
                'sandbox' => '1' === (string)($raw[CenterPaymentConfigConstants::KEY_VNPAY_SANDBOX] ?? '1'),
            ],
            'momo' => [
                'enabled' => '1' === (string)($raw[CenterPaymentConfigConstants::KEY_MOMO_ENABLED] ?? '0'),
                'partner_code' => $raw[CenterPaymentConfigConstants::KEY_MOMO_PARTNER_CODE] ?? '',
                'access_key' => $raw[CenterPaymentConfigConstants::KEY_MOMO_ACCESS_KEY] ?? '',
                'secret_key_masked' => $this->maskSecret($momoSecret),
                'has_secret' => '' !== trim($momoSecret),
                'sandbox' => '1' === (string)($raw[CenterPaymentConfigConstants::KEY_MOMO_SANDBOX] ?? '1'),
            ],
            'bank' => [
                'enabled' => '1' === (string)($raw[CenterPaymentConfigConstants::KEY_BANK_ENABLED] ?? '1'),
                'bank_name' => $raw[CenterPaymentConfigConstants::KEY_BANK_NAME] ?? '',
                'bank_account' => $raw[CenterPaymentConfigConstants::KEY_BANK_ACCOUNT] ?? '',
                'bank_holder' => $raw[CenterPaymentConfigConstants::KEY_BANK_HOLDER] ?? '',
                'bank_branch' => $raw[CenterPaymentConfigConstants::KEY_BANK_BRANCH] ?? '',
            ],
            'payos' => [
                'configured' => '' !== trim($payosClientId),
                'client_id_masked' => $this->maskSecret($payosClientId),
                'api_key_masked' => $this->maskSecret($payosApiKey),
                'checksum_key_masked' => $this->maskSecret($payosChecksumKey),
                'webhook_url' => url(CenterPaymentConfigConstants::PAYOS_WEBHOOK_PATH),
            ],
        ];
    }

    private function buildPaymentStatsData(array $filters): array
    {
        return $this->orderRepository->getPaymentStatsByMethod($filters);
    }

    private function buildPaginatedOrders(array $filters): array
    {
        $paginator = $this->orderRepository->getPaginatedList($filters);

        $items = [];
        
        foreach ($paginator->items() as $ro) {
            $statusMeta = CenterOrderConstants::getStatusMeta($ro->trang_thai ?? '');
            $methodLabel = CenterOrderConstants::getPaymentMethodLabel($ro->phuong_thuc ?? '');
            $discount = (float)($ro->discount_amount ?? $ro->giam_gia ?? 0);

            $customerName = '—';
            
            if (!empty($ro->ho_ten)) {
                $customerName = $ro->ho_ten;
            } elseif (!empty($ro->email)) {
                $customerName = $ro->email;
            }

            $items[] = [
                'id' => (int) $ro->id,
                'order_code' => $ro->order_code ?? ('#' . $ro->id),
                'customer_name' => $customerName,
                'customer_email' => $ro->email ?? '',
                'method_key' => $ro->phuong_thuc ?? '',
                'method_label' => $methodLabel,
                'amount' => (float)($ro->thanh_toan ?? 0),
                'amount_formatted' => number_format((float)($ro->thanh_toan ?? 0)) . '₫',
                'discount_amount' => $discount,
                'discount_formatted' => $discount > 0 ? number_format($discount) . '₫' : '',
                'coupon_code' => $ro->coupon_code ?? '',
                'status_key' => $ro->trang_thai ?? '',
                'status_label' => $statusMeta['label'],
                'status_bg' => $statusMeta['bg'],
                'status_color' => $statusMeta['color'],
                'status_border' => $statusMeta['border'],
                'created_at_formatted' => !empty($ro->created_at) ? Carbon::parse($ro->created_at)->format('d/m/Y H:i') : '—',
                'detail_url' => route('center.orders.show', ['id' => $ro->id]),
            ];
        }

        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $startPage = max($currentPage - 2, 1);
        $endPage = min($startPage + 4, $lastPage);
        
        if ($endPage - $startPage < 4) {
            $startPage = max($endPage - 4, 1);
        }

        return [
            'items' => $items,
            'paginator' => $paginator,
            'meta' => [
                'current_page' => $currentPage,
                'last_page' => $lastPage,
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
                'has_pages' => $paginator->hasPages(),
                'start_page' => $startPage,
                'end_page' => $endPage,
                'links' => $paginator->linkCollection()->toArray(),
            ],
        ];
    }

    private function buildFilterOptions(array $filters): array
    {
        return [
            'from_date' => $filters['from_date'],
            'to_date' => $filters['to_date'],
            'phuong_thuc' => $filters['phuong_thuc'],
            'trang_thai' => $filters['trang_thai'],
            'search' => $filters['search'],
            'method_options' => [
                '' => 'Tất cả phương thức',
                CenterOrderConstants::METHOD_VNPAY => 'VNPay',
                CenterOrderConstants::METHOD_MOMO => 'MoMo',
                CenterOrderConstants::METHOD_BANK_TRANSFER => 'Chuyển khoản VietQR',
                CenterOrderConstants::METHOD_PAYOS => 'PayOS',
                CenterOrderConstants::METHOD_FREE => 'Miễn phí',
            ],
            'method_select_options' => [
                ['value' => '', 'label' => 'Tất cả phương thức'],
                ['value' => CenterOrderConstants::METHOD_VNPAY, 'label' => 'VNPay'],
                ['value' => CenterOrderConstants::METHOD_MOMO, 'label' => 'MoMo'],
                ['value' => CenterOrderConstants::METHOD_BANK_TRANSFER, 'label' => 'Chuyển khoản VietQR'],
                ['value' => CenterOrderConstants::METHOD_PAYOS, 'label' => 'PayOS'],
                ['value' => CenterOrderConstants::METHOD_FREE, 'label' => 'Miễn phí'],
            ],
            'status_options' => [
                '' => 'Tất cả trạng thái',
                CenterOrderConstants::STATUS_CONFIRMED => 'Đã xác nhận',
                CenterOrderConstants::STATUS_PAID => 'Chờ duyệt',
                CenterOrderConstants::STATUS_PENDING => 'Chờ thanh toán',
                CenterOrderConstants::STATUS_CANCELLED => 'Đã hủy',
            ],
            'status_select_options' => [
                ['value' => '', 'label' => 'Tất cả trạng thái'],
                ['value' => CenterOrderConstants::STATUS_CONFIRMED, 'label' => 'Đã xác nhận'],
                ['value' => CenterOrderConstants::STATUS_PAID, 'label' => 'Chờ duyệt'],
                ['value' => CenterOrderConstants::STATUS_PENDING, 'label' => 'Chờ thanh toán'],
                ['value' => CenterOrderConstants::STATUS_CANCELLED, 'label' => 'Đã hủy'],
            ],
        ];
    }

    private function maskSecret(?string $secret): string
    {
        $secret = trim((string) $secret);
        
        if ('' === $secret) {
            return '';
        }

        $length = strlen($secret);
        
        if ($length <= 4) {
            return '••••••••';
        }

        return '••••••••' . substr($secret, -4);
    }
}
