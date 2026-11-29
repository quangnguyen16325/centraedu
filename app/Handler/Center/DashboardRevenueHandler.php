<?php

namespace App\Handler\Center;

use App\Constants\CenterOrderConstants;
use App\Repository\Center\CenterOrderRepository;
use Exception;
use Illuminate\Support\Collection;

class DashboardRevenueHandler
{
    public function __construct(
        private readonly CenterOrderRepository $orderRepository
    ) {
    }

    /**
     * Resolve dashboard revenue payload.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return array
     */
    public function resolve(?string $from = null, ?string $to = null): array
    {
        try {
            if (!$this->orderRepository->isOrderModuleEnabled()) {
                return $this->buildDisabledPayload();
            }

            return $this->buildPayload(
                $this->buildBreakdown(
                    $this->orderRepository->getConfirmedRevenueBreakdownRows($from, $to)
                ),
                $this->isAllTimeScope($from, $to)
            );
        } catch (Exception) {
            return $this->buildDisabledPayload();
        }
    }

    /**
     * Build disabled revenue payload.
     *
     * @return array
     */
    private function buildDisabledPayload(): array
    {
        return [
            'enabled' => false,
            'title' => CenterOrderConstants::DASHBOARD_REVENUE_TITLE,
            'total_label' => CenterOrderConstants::DASHBOARD_REVENUE_TOTAL_LABEL,
            'orders_label' => CenterOrderConstants::DASHBOARD_REVENUE_ORDERS_LABEL,
            'total_amount' => 0,
            'total_amount_label' => $this->formatAmount(0),
            'total_orders' => 0,
            'total_orders_meta' => $this->formatOrdersMeta(0),
            'scope_note' => CenterOrderConstants::DASHBOARD_REVENUE_NOTE_ALL_TIME,
            'boxes' => [],
        ];
    }

    /**
     * Build enabled revenue payload for views.
     *
     * @param array $breakdown
     * @param bool $isAllTime
     *
     * @return array
     */
    private function buildPayload(array $breakdown, bool $isAllTime): array
    {
        $renewal = $breakdown['types'][CenterOrderConstants::TYPE_RENEWAL];
        $newEnrollment = $breakdown['types'][CenterOrderConstants::TYPE_NEW];

        return [
            'enabled' => true,
            'title' => CenterOrderConstants::DASHBOARD_REVENUE_TITLE,
            'total_label' => CenterOrderConstants::DASHBOARD_REVENUE_TOTAL_LABEL,
            'orders_label' => CenterOrderConstants::DASHBOARD_REVENUE_ORDERS_LABEL,
            'total_amount' => $breakdown['total_amount'],
            'total_amount_label' => $this->formatAmount($breakdown['total_amount']),
            'total_orders' => $breakdown['total_orders'],
            'total_orders_meta' => $this->formatOrdersMeta($breakdown['total_orders']),
            'scope_note' => $isAllTime
                ? CenterOrderConstants::DASHBOARD_REVENUE_NOTE_ALL_TIME
                : CenterOrderConstants::DASHBOARD_REVENUE_NOTE_PERIOD,
            'boxes' => [
                $this->buildBox(
                    CenterOrderConstants::TYPE_RENEWAL,
                    CenterOrderConstants::DASHBOARD_TONE_RENEWAL,
                    $renewal
                ),
                $this->buildBox(
                    CenterOrderConstants::TYPE_NEW,
                    CenterOrderConstants::DASHBOARD_TONE_NEW,
                    $newEnrollment
                ),
            ],
        ];
    }

    /**
     * Aggregate repository rows into revenue breakdown.
     *
     * @param Collection $rows
     *
     * @return array
     */
    private function buildBreakdown(Collection $rows): array
    {
        $types = [
            CenterOrderConstants::TYPE_RENEWAL => ['amount' => 0.0, 'orders' => 0],
            CenterOrderConstants::TYPE_NEW => ['amount' => 0.0, 'orders' => 0],
        ];
        $totalAmount = 0.0;
        $totalOrders = 0;

        foreach ($rows as $row) {
            $orderType = (string) ($row->{CenterOrderConstants::COLUMN_ORDER_TYPE} ?: CenterOrderConstants::TYPE_NEW);
            if (!isset($types[$orderType])) {
                $orderType = CenterOrderConstants::TYPE_NEW;
            }

            $amount = (float) $row->revenue_amount;
            $orders = (int) $row->order_count;
            $types[$orderType]['amount'] += $amount;
            $types[$orderType]['orders'] += $orders;
            $totalAmount += $amount;
            $totalOrders += $orders;
        }

        return [
            'total_amount' => $totalAmount,
            'total_orders' => $totalOrders,
            'types' => $types,
        ];
    }

    /**
     * Build one revenue box payload.
     *
     * @param string $orderType
     * @param string $tone
     * @param array $metrics
     *
     * @return array
     */
    private function buildBox(string $orderType, string $tone, array $metrics): array
    {
        $amount = (float) $metrics['amount'];
        $orders = (int) $metrics['orders'];

        return [
            'key' => $orderType,
            'label' => CenterOrderConstants::getOrderTypeLabel($orderType),
            'amount' => $amount,
            'amount_label' => $this->formatAmount($amount),
            'orders' => $orders,
            'orders_meta' => $this->formatOrdersMeta($orders),
            'tone' => $tone,
        ];
    }

    /**
     * Format amount for dashboard display.
     *
     * @param float $amount
     *
     * @return string
     */
    private function formatAmount(float $amount): string
    {
        return number_format($amount, 0, ',', '.') . CenterOrderConstants::DASHBOARD_CURRENCY_SUFFIX;
    }

    /**
     * Format order count meta label.
     *
     * @param int $orders
     *
     * @return string
     */
    private function formatOrdersMeta(int $orders): string
    {
        return $orders . ' ' . CenterOrderConstants::DASHBOARD_REVENUE_ORDERS_LABEL;
    }

    /**
     * Determine whether revenue is all-time (no date filter).
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return bool
     */
    private function isAllTimeScope(?string $from, ?string $to): bool
    {
        return empty($from) && empty($to);
    }
}
