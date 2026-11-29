<?php

namespace App\Repository\Center;

use App\Constants\CenterOrderConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CenterOrderRepository
{
    /**
     * Get paginated order list.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedList(array $filters): LengthAwarePaginator
    {
        $perPage = $filters['per_page'] ?? 25;

        return $this->buildBaseQuery($filters)
            ->orderByDesc('o.created_at')
            ->paginate($perPage)
            ->appends(array_filter($filters, static function ($val) {
                return null !== $val && '' !== $val;
            }));
    }

    /**
     * Get aggregated statistics using a single SQL query.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getStats(array $filters): array
    {
        $query = $this->buildBaseQuery($filters);

        $result = $query->selectRaw("
            COUNT(*) as total_orders,
            SUM(CASE WHEN o.trang_thai = ? THEN 1 ELSE 0 END) as pending_orders,
            SUM(CASE WHEN o.trang_thai = ? THEN 1 ELSE 0 END) as paid_orders,
            SUM(CASE WHEN o.trang_thai = ? THEN 1 ELSE 0 END) as confirmed_orders,
            SUM(CASE WHEN o.trang_thai = ? THEN 1 ELSE 0 END) as cancelled_orders,
            SUM(CASE WHEN o.is_guest_checkout = 1 THEN 1 ELSE 0 END) as guest_checkout_orders,
            SUM(CASE WHEN o.vat_requested = 1 THEN 1 ELSE 0 END) as invoice_orders,
            SUM(CASE WHEN o.trang_thai = ? THEN COALESCE(o.thanh_toan, 0) ELSE 0 END) as confirmed_revenue
        ", [
            CenterOrderConstants::STATUS_PENDING,
            CenterOrderConstants::STATUS_PAID,
            CenterOrderConstants::STATUS_CONFIRMED,
            CenterOrderConstants::STATUS_CANCELLED,
            CenterOrderConstants::STATUS_CONFIRMED,
        ])->first();

        return [
            'total_orders' => (int)($result->total_orders ?? 0),
            'pending_orders' => (int)($result->pending_orders ?? 0),
            'paid_orders' => (int)($result->paid_orders ?? 0),
            'confirmed_orders' => (int)($result->confirmed_orders ?? 0),
            'cancelled_orders' => (int)($result->cancelled_orders ?? 0),
            'guest_checkout_orders' => (int)($result->guest_checkout_orders ?? 0),
            'invoice_orders' => (int)($result->invoice_orders ?? 0),
            'confirmed_revenue' => (float)($result->confirmed_revenue ?? 0),
        ];
    }

    /**
     * Get payment stats breakdown grouped by method.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getPaymentStatsByMethod(array $filters): array
    {
        $methods = [
            CenterOrderConstants::METHOD_VNPAY => '🏦 VNPay',
            CenterOrderConstants::METHOD_MOMO => '📱 MoMo',
            CenterOrderConstants::METHOD_BANK_TRANSFER => '💳 CK Ngân hàng',
            CenterOrderConstants::METHOD_PAYOS => '⚡ PayOS',
            CenterOrderConstants::METHOD_FREE => '🎁 Miễn phí',
        ];

        $byMethod = [];
        $totalRevenue = 0;
        $totalOrders = 0;
        $pendingOrders = 0;
        $confirmedOrders = 0;

        foreach ($methods as $key => $label) {
            $baseQuery = DB::table('table_center_orders')->where('phuong_thuc', $key);

            $fromDate = trim((string)($filters['from_date'] ?? ($filters['date_from'] ?? '')));
            
            if ('' !== $fromDate) {
                $baseQuery->whereDate('created_at', '>=', $fromDate);
            }

            $toDate = trim((string)($filters['to_date'] ?? ($filters['date_to'] ?? '')));
            
            if ('' !== $toDate) {
                $baseQuery->whereDate('created_at', '<=', $toDate);
            }

            $total = (clone $baseQuery)->count();
            $confirmed = (clone $baseQuery)->where('trang_thai', CenterOrderConstants::STATUS_CONFIRMED)->count();
            $pending = (clone $baseQuery)->whereIn('trang_thai', [
                CenterOrderConstants::STATUS_PENDING,
                CenterOrderConstants::STATUS_PAID,
            ])->count();

            $revenue = (float)(clone $baseQuery)
                ->where('trang_thai', CenterOrderConstants::STATUS_CONFIRMED)
                ->sum('thanh_toan');

            $byMethod[] = [
                'key' => $key,
                'label' => $label,
                'total' => $total,
                'confirmed' => $confirmed,
                'pending' => $pending,
                'revenue' => $revenue,
                'revenue_formatted' => number_format($revenue) . '₫',
            ];

            $totalRevenue += $revenue;
            $totalOrders += $total;
            $pendingOrders += $pending;
            $confirmedOrders += $confirmed;
        }

        return [
            'total_revenue' => $totalRevenue,
            'total_revenue_formatted' => number_format($totalRevenue) . '₫',
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'confirmed_orders' => $confirmedOrders,
            'by_method' => $byMethod,
        ];
    }

    /**
     * Check whether the center orders module table is available.
     *
     * @return bool
     */
    public function isOrderModuleEnabled(): bool
    {
        return Schema::hasTable(CenterOrderConstants::TABLE)
            && Schema::hasColumn(CenterOrderConstants::TABLE, CenterOrderConstants::COLUMN_ORDER_TYPE);
    }

    /**
     * Get confirmed revenue aggregate rows grouped by order type.
     *
     * @param string|null $from
     * @param string|null $to
     *
     * @return Collection
     */
    public function getConfirmedRevenueBreakdownRows(?string $from = null, ?string $to = null): Collection
    {
        if (!$this->isOrderModuleEnabled()) {
            return collect();
        }

        $query = DB::table(CenterOrderConstants::TABLE)
            ->where('trang_thai', CenterOrderConstants::STATUS_CONFIRMED)
            ->select(
                CenterOrderConstants::COLUMN_ORDER_TYPE,
                DB::raw('COUNT(*) AS order_count'),
                DB::raw('COALESCE(SUM(thanh_toan), 0) AS revenue_amount')
            )
            ->groupBy(CenterOrderConstants::COLUMN_ORDER_TYPE);

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query->get();
    }

    /**
     * Get distinct payment method options.
     *
     * @return Collection
     */
    public function getPaymentMethodOptions(): Collection
    {
        return DB::table('table_center_orders')
            ->select('phuong_thuc')
            ->whereNotNull('phuong_thuc')
            ->where('phuong_thuc', '!=', '')
            ->distinct()
            ->orderBy('phuong_thuc')
            ->pluck('phuong_thuc');
    }

    /**
     * Get detail data for one order by ID.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getDetailData(int $id): ?array
    {
        $order = $this->buildBaseQuery([])
            ->where('o.id', $id)
            ->first();

        if (!$order) {
            return null;
        }

        $items = DB::table('table_center_order_items')
            ->where('order_id', $id)
            ->orderBy('id')
            ->get();

        return [
            'order' => $order,
            'items' => $items,
        ];
    }

    /**
     * Get export dataset via lazy database cursor.
     *
     * @param array $filters
     *
     * @return LazyCollection
     */
    public function getExportCursor(array $filters): LazyCollection
    {
        return $this->buildBaseQuery($filters)
            ->orderByDesc('o.created_at')
            ->cursor();
    }

    /**
     * Get total pending and paid orders count for sidebar badge.
     *
     * @return int
     */
    public function getPendingOrdersCount(): int
    {
        return DB::table('table_center_orders')
            ->whereIn('trang_thai', [
                CenterOrderConstants::STATUS_PENDING,
                CenterOrderConstants::STATUS_PAID,
            ])
            ->count();
    }

    /**
     * Confirm order payment using row-level transaction locking.
     *
     * @param int $id
     * @param string $confirmedBy
     *
     * @return array
     */
    public function confirmPaymentWithLock(int $id, string $confirmedBy): array
    {
        return DB::transaction(function () use ($id, $confirmedBy) {
            $order = DB::table('table_center_orders')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                return ['ok' => false, 'msg' => 'Không tìm thấy đơn hàng.'];
            }

            if (CenterOrderConstants::STATUS_CONFIRMED === $order->trang_thai) {
                return ['ok' => false, 'msg' => 'Đơn hàng đã được xác nhận trước đó.'];
            }

            if (CenterOrderConstants::STATUS_CANCELLED === $order->trang_thai) {
                return ['ok' => false, 'msg' => 'Không thể xác nhận đơn hàng đã bị hủy.'];
            }

            DB::table('table_center_orders')
                ->where('id', $id)
                ->update([
                    'trang_thai' => CenterOrderConstants::STATUS_CONFIRMED,
                    'confirmed_by' => $confirmedBy,
                    'confirmed_at' => now(),
                    'updated_at' => now(),
                ]);

            $items = DB::table('table_center_order_items')
                ->where('order_id', $id)
                ->orderBy('id')
                ->get();

            foreach ($items as $item) {
                DB::table('table_center_course_access')->updateOrInsert(
                    [
                        'lead_id' => $order->lead_id,
                        'khoa_hoc_id' => $item->khoa_hoc_id,
                    ],
                    [
                        'order_id' => $id,
                        'access_type' => 'paid',
                        'granted_at' => now(),
                        'is_active' => 1,
                    ]
                );
            }

            return [
                'ok' => true,
                'order' => $order,
                'items' => $items,
            ];
        });
    }

    /**
     * Cancel order using row-level transaction locking.
     *
     * @param int $id
     *
     * @return array
     */
    public function cancelWithLock(int $id): array
    {
        return DB::transaction(function () use ($id) {
            $order = DB::table('table_center_orders')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$order) {
                return ['ok' => false, 'msg' => 'Không tìm thấy đơn hàng.'];
            }

            if (CenterOrderConstants::STATUS_CANCELLED === $order->trang_thai) {
                return ['ok' => true, 'already_cancelled' => true, 'order' => $order];
            }

            if (CenterOrderConstants::STATUS_CONFIRMED === $order->trang_thai) {
                return ['ok' => false, 'msg' => 'Đơn hàng đã xác nhận, không thể hủy trực tiếp tại đây.'];
            }

            DB::table('table_center_orders')
                ->where('id', $id)
                ->update([
                    'trang_thai' => CenterOrderConstants::STATUS_CANCELLED,
                    'cancelled_at' => now(),
                    'updated_at' => now(),
                ]);

            $items = DB::table('table_center_order_items')
                ->where('order_id', $id)
                ->get();

            foreach ($items as $item) {
                DB::table('table_center_course_access')
                    ->where('lead_id', $order->lead_id)
                    ->where('khoa_hoc_id', $item->khoa_hoc_id)
                    ->where('order_id', $id)
                    ->update(['is_active' => 0]);
            }

            return [
                'ok' => true,
                'order' => $order,
            ];
        });
    }

    /**
     * Build base order query with joins and selection.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildBaseQuery(array $filters): Builder
    {
        $query = DB::table('table_center_orders as o')
            ->leftJoin('table_center_leads as l', 'l.id', '=', 'o.lead_id')
            ->leftJoin('table_sinhvien as sv', 'sv.masv', '=', 'l.converted_to_masv')
            ->leftJoinSub($this->buildItemSummarySubquery(), 'oi_summary', function ($join) {
                $join->on('oi_summary.order_id', '=', 'o.id');
            })
            ->select(
                'o.id',
                'o.order_code',
                'o.lead_id',
                'o.tong_tien',
                'o.giam_gia',
                'o.thanh_toan',
                'o.coupon_code',
                'o.discount_amount',
                'o.phuong_thuc',
                'o.trang_thai',
                'o.bank_ref',
                'o.payment_proof',
                'o.payos_order_code',
                'o.payos_transaction_id',
                'o.vat_requested',
                'o.vat_company_name',
                'o.vat_tax_code',
                'o.vat_address',
                'o.vat_email',
                'o.vat_phone',
                'o.ghi_chu',
                'o.is_guest_checkout',
                'o.confirmed_by',
                'o.confirmed_at',
                'o.cancelled_at',
                'o.created_at',
                'o.updated_at',
                'l.ho_ten',
                'l.email',
                'l.phone',
                'l.ho_ten as customer_name',
                'l.email as customer_email',
                'l.phone as customer_phone',
                'l.trang_thai as lead_status',
                'l.converted_to_masv',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) as student_name"),
                DB::raw('COALESCE(oi_summary.course_count, 0) as course_count'),
                DB::raw('COALESCE(oi_summary.total_quantity, 0) as total_quantity'),
                DB::raw("COALESCE(oi_summary.course_titles, '') as course_titles")
            );

        $this->applyFilters($query, $filters);

        return $query;
    }

    /**
     * Apply filter conditions to the query builder.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        $search = trim((string)($filters['search'] ?? ''));
        
        if ('' !== $search) {
            $query->where(function (Builder $builder) use ($search) {
                $builder->where('o.order_code', 'LIKE', "%{$search}%")
                    ->orWhere('o.bank_ref', 'LIKE', "%{$search}%")
                    ->orWhere('o.payos_transaction_id', 'LIKE', "%{$search}%")
                    ->orWhere('l.ho_ten', 'LIKE', "%{$search}%")
                    ->orWhere('l.email', 'LIKE', "%{$search}%")
                    ->orWhere('l.phone', 'LIKE', "%{$search}%")
                    ->orWhere('l.converted_to_masv', 'LIKE', "%{$search}%")
                    ->orWhereExists(function ($subQuery) use ($search) {
                        $subQuery->select(DB::raw(1))
                            ->from('table_center_order_items as oi')
                            ->whereColumn('oi.order_id', 'o.id')
                            ->where('oi.ten_khoa_hoc', 'LIKE', "%{$search}%");
                    });
            });
        }

        $status = trim((string)($filters['status'] ?? ($filters['trang_thai'] ?? '')));

        if ('' !== $status) {
            $query->where('o.trang_thai', $status);
        }

        $paymentMethod = trim((string)($filters['payment_method'] ?? ($filters['phuong_thuc'] ?? '')));

        if ('' !== $paymentMethod) {
            $query->where('o.phuong_thuc', $paymentMethod);
        }

        $checkoutType = trim((string)($filters['checkout_type'] ?? ''));

        if ('guest' === $checkoutType) {
            $query->where('o.is_guest_checkout', 1);
        } elseif ('internal' === $checkoutType) {
            $query->where(function (Builder $builder) {
                $builder->whereNull('o.is_guest_checkout')
                    ->orWhere('o.is_guest_checkout', 0);
            });
        }

        $invoiceRequested = trim((string)($filters['invoice_requested'] ?? ''));

        if ('yes' === $invoiceRequested) {
            $query->where('o.vat_requested', 1);
        } elseif ('no' === $invoiceRequested) {
            $query->where(function (Builder $builder) {
                $builder->whereNull('o.vat_requested')
                    ->orWhere('o.vat_requested', 0);
            });
        }

        $hasProof = trim((string)($filters['has_proof'] ?? ''));

        if ('yes' === $hasProof) {
            $query->whereNotNull('o.payment_proof')->where('o.payment_proof', '!=', '');
        } elseif ('no' === $hasProof) {
            $query->where(function (Builder $builder) {
                $builder->whereNull('o.payment_proof')
                    ->orWhere('o.payment_proof', '');
            });
        }

        $dateFrom = trim((string)($filters['date_from'] ?? ''));

        if ('' !== $dateFrom && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
            $query->whereDate('o.created_at', '>=', $dateFrom);
        }

        $dateTo = trim((string)($filters['date_to'] ?? ''));

        if ('' !== $dateTo && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
            $query->whereDate('o.created_at', '<=', $dateTo);
        }

        $amountMin = $filters['amount_min'] ?? null;

        if (null !== $amountMin && '' !== $amountMin && is_numeric($amountMin)) {
            $query->where('o.thanh_toan', '>=', (float)$amountMin);
        }

        $amountMax = $filters['amount_max'] ?? null;

        if (null !== $amountMax && '' !== $amountMax && is_numeric($amountMax)) {
            $query->where('o.thanh_toan', '<=', (float)$amountMax);
        }
    }

    /**
     * Build one-row-per-order item summary subquery.
     *
     * @return Builder
     */
    private function buildItemSummarySubquery(): Builder
    {
        return DB::table('table_center_order_items')
            ->select(
                'order_id',
                DB::raw('COUNT(*) as course_count'),
                DB::raw('SUM(COALESCE(so_luong, 1)) as total_quantity'),
                DB::raw("GROUP_CONCAT(DISTINCT ten_khoa_hoc ORDER BY ten_khoa_hoc SEPARATOR ' | ') as course_titles")
            )
            ->groupBy('order_id');
    }
}
