<?php

namespace App\Repository\Center;

use App\Constants\CenterOrderConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HocVienGiaoDichRepository
{
    /**
     * Get payment history for a student.
     *
     * @param string $masv
     * @param array $filters
     *
     * @return array
     */
    public function getPaymentHistory(string $masv, array $filters = []): array
    {
        $leadIds = $this->resolveLeadIdsByStudent($masv);

        $allOrders = $leadIds->isNotEmpty() ? $this->getTransactionsByLeadIds($leadIds) : collect();
        $this->attachTransactionItems($allOrders);

        $existingOrderCourseIds = $allOrders
            ->pluck('items')
            ->flatten(1)
            ->pluck('khoa_hoc_id')
            ->filter()
            ->unique()
            ->values();

        $allFreeAccess = $this->getFreeCourseTransactions($masv, $leadIds, [], $existingOrderCourseIds);
        $allTransactions = $allOrders->concat($allFreeAccess);

        if ($allTransactions->isEmpty()) {
            return [
                'transactions' => collect(),
                'stats' => $this->emptyStats(),
            ];
        }

        $filteredOrders = $leadIds->isNotEmpty() ? $this->getTransactionsByLeadIds($leadIds, $filters) : collect();
        $this->attachTransactionItems($filteredOrders);

        $filteredFreeAccess = $this->getFreeCourseTransactions($masv, $leadIds, $filters, $existingOrderCourseIds);

        $transactions = $filteredOrders
            ->concat($filteredFreeAccess)
            ->sortByDesc('created_at')
            ->values();

        return [
            'transactions' => $transactions,
            'stats' => $this->buildStats($allTransactions),
        ];
    }

    /**
     * Resolve all lead ids linked to the student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    private function resolveLeadIdsByStudent(string $masv): Collection
    {
        $email = DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->value('email');

        return DB::table('table_center_leads')
            ->where(function ($query) use ($masv, $email) {
                $query->where('converted_to_masv', $masv);

                if ($email) {
                    $query->orWhere('email', $email);
                }
            })
            ->pluck('id')
            ->unique()
            ->values();
    }

    /**
     * Get transactions by linked lead ids.
     *
     * @param Collection $leadIds
     * @param array $filters
     *
     * @return Collection
     */
    private function getTransactionsByLeadIds(Collection $leadIds, array $filters = []): Collection
    {
        $query = DB::table('table_center_orders AS o')
            ->leftJoin('table_center_leads AS l', 'l.id', '=', 'o.lead_id')
            ->whereIn('o.lead_id', $leadIds->all())
            ->select(
                'o.id',
                'o.order_code',
                'o.tong_tien',
                'o.giam_gia',
                'o.thanh_toan',
                'o.coupon_code',
                'o.discount_amount',
                'o.phuong_thuc',
                'o.trang_thai',
                'o.bank_ref',
                'o.payos_transaction_id',
                'o.confirmed_at',
                'o.cancelled_at',
                'o.created_at',
                'o.updated_at',
                'l.ho_ten AS customer_name',
                'l.email AS customer_email'
            );

        if (!empty($filters['trang_thai'])) {
            $query->where('o.trang_thai', $filters['trang_thai']);
        }

        if (!empty($filters['phuong_thuc'])) {
            $query->where('o.phuong_thuc', $filters['phuong_thuc']);
        }

        if (!empty($filters['tu_ngay'])) {
            $query->whereDate('o.created_at', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $query->whereDate('o.created_at', '<=', $filters['den_ngay']);
        }

        if (!empty($filters['search'])) {
            $search = trim((string)$filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('o.order_code', 'LIKE', "%{$search}%")
                    ->orWhere('o.bank_ref', 'LIKE', "%{$search}%")
                    ->orWhere('o.payos_transaction_id', 'LIKE', "%{$search}%")
                    ->orWhereExists(function ($subQuery) use ($search) {
                        $subQuery->select(DB::raw(1))
                            ->from('table_center_order_items AS oi')
                            ->whereColumn('oi.order_id', 'o.id')
                            ->where('oi.ten_khoa_hoc', 'LIKE', "%{$search}%");
                    });
            });
        }

        return $query->orderByDesc('o.created_at')->get();
    }

    /**
     * Attach order items and display fields to transactions.
     *
     * @param Collection $transactions
     *
     * @return void
     */
    private function attachTransactionItems(Collection $transactions): void
    {
        $itemsByOrder = $this->getItemsByOrder($transactions->pluck('id'));

        $transactions->transform(function (object $transaction) use ($itemsByOrder) {
            $transaction->items = $itemsByOrder->get($transaction->id, collect());
            $transaction->course_names = $transaction->items->pluck('ten_khoa_hoc')->filter()->implode(', ');
            $transaction->transaction_code = $this->resolveTransactionCode($transaction);

            return $transaction;
        });
    }

    /**
     * Get order items grouped by order id.
     *
     * @param Collection $orderIds
     *
     * @return Collection
     */
    private function getItemsByOrder(Collection $orderIds): Collection
    {
        if ($orderIds->isEmpty()) {
            return collect();
        }

        return DB::table('table_center_order_items')
            ->whereIn('order_id', $orderIds->all())
            ->orderBy('id')
            ->get()
            ->groupBy('order_id');
    }

    /**
     * Build transaction summary stats.
     *
     * @param Collection $transactions
     *
     * @return array
     */
    private function buildStats(Collection $transactions): array
    {
        return [
            'total' => $transactions->count(),
            'confirmed' => $transactions->where('trang_thai', CenterOrderConstants::STATUS_CONFIRMED)->count(),
            'pending' => $transactions->whereIn('trang_thai', [
                CenterOrderConstants::STATUS_PENDING,
                CenterOrderConstants::STATUS_PAID,
            ])->count(),
            'cancelled' => $transactions->whereIn('trang_thai', [
                CenterOrderConstants::STATUS_CANCELLED,
                CenterOrderConstants::STATUS_REFUNDED,
            ])->count(),
            'paid_amount' => $transactions
                ->where('trang_thai', CenterOrderConstants::STATUS_CONFIRMED)
                ->sum('thanh_toan'),
        ];
    }

    /**
     * Resolve the full transaction code for display.
     *
     * @param object $transaction
     *
     * @return string
     */
    private function resolveTransactionCode(object $transaction): string
    {
        return $transaction->payos_transaction_id
            ?: ($transaction->bank_ref ?: $transaction->order_code);
    }

    /**
     * Get free course registration transactions from course access and student class enrollments.
     *
     * @param string $masv
     * @param Collection $leadIds
     * @param array $filters
     * @param Collection|null $excludeCourseIds
     *
     * @return Collection
     */
    private function getFreeCourseTransactions(
        string $masv,
        Collection $leadIds,
        array $filters = [],
        ?Collection $excludeCourseIds = null
    ): Collection {
        if (!empty($filters['phuong_thuc']) && $filters['phuong_thuc'] !== 'free') {
            return collect();
        }

        if (!empty($filters['trang_thai']) && $filters['trang_thai'] !== CenterOrderConstants::STATUS_CONFIRMED) {
            return collect();
        }

        $excludeIds = $excludeCourseIds ?: collect();

        $caList = collect();
        if ($leadIds->isNotEmpty()) {
            $caList = DB::table('table_center_course_access AS ca')
                ->join('table_center_khoa_hoc AS kh', 'kh.id', '=', 'ca.khoa_hoc_id')
                ->leftJoin('table_center_leads AS l', 'l.id', '=', 'ca.lead_id')
                ->whereIn('ca.lead_id', $leadIds->all())
                ->whereNull('ca.order_id')
                ->where('ca.access_type', 'free')
                ->select(
                    'ca.id AS ref_id',
                    'ca.khoa_hoc_id',
                    'ca.granted_at AS created_at',
                    'kh.ten AS course_name',
                    'kh.ma_khoa_hoc',
                    'kh.hoc_phi',
                    'l.ho_ten AS customer_name',
                    'l.email AS customer_email'
                )
                ->get();
        }

        $student = DB::table('table_sinhvien')->where('masv', $masv)->first();
        $studentName = $student ? ($student->ten_hien_thi ?: trim($student->hodem . ' ' . $student->ten)) : null;
        $studentEmail = $student ? $student->email : null;

        $svLhpList = DB::table('table_center_sv_lophocphan AS svl')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'svl.center_lhp_id')
            ->join('table_center_khoa_hoc AS kh', 'kh.id', '=', 'lhp.khoa_hoc_id')
            ->where('svl.masv', $masv)
            ->where(function ($q) {
                $q->where('kh.hoc_phi', '<=', 0)
                    ->orWhereNull('kh.hoc_phi')
                    ->orWhere('kh.access_type', 'free');
            })
            ->select(
                'svl.id AS ref_id',
                'kh.id AS khoa_hoc_id',
                DB::raw('COALESCE(svl.created_at, svl.ngay_dang_ky) AS created_at'),
                'kh.ten AS course_name',
                'kh.ma_khoa_hoc',
                'kh.hoc_phi'
            )
            ->orderBy('created_at')
            ->get()
            ->map(function ($item) use ($studentName, $studentEmail) {
                $item->customer_name = $studentName;
                $item->customer_email = $studentEmail;
                return $item;
            });

        $freeCourses = $caList
            ->concat($svLhpList)
            ->reject(function ($item) use ($excludeIds) {
                return $excludeIds->contains($item->khoa_hoc_id);
            })
            ->unique('khoa_hoc_id')
            ->values();

        if (!empty($filters['tu_ngay'])) {
            $freeCourses = $freeCourses->filter(function ($item) use ($filters) {
                return !empty($item->created_at) && date('Y-m-d', strtotime($item->created_at)) >= $filters['tu_ngay'];
            });
        }

        if (!empty($filters['den_ngay'])) {
            $freeCourses = $freeCourses->filter(function ($item) use ($filters) {
                return !empty($item->created_at) && date('Y-m-d', strtotime($item->created_at)) <= $filters['den_ngay'];
            });
        }

        if (!empty($filters['search'])) {
            $search = mb_strtolower(trim((string)$filters['search']), 'UTF-8');
            $freeCourses = $freeCourses->filter(function ($item) use ($search) {
                $code = 'free-' . str_pad((string)$item->khoa_hoc_id, 4, '0', STR_PAD_LEFT);
                return str_contains(mb_strtolower((string)$item->course_name, 'UTF-8'), $search)
                    || str_contains(mb_strtolower((string)$item->ma_khoa_hoc, 'UTF-8'), $search)
                    || str_contains(mb_strtolower($code, 'UTF-8'), $search);
            });
        }

        return $freeCourses->map(function (object $row) {
            $time = $row->created_at ?: now()->toDateTimeString();
            $code = 'FREE-' . str_pad((string)$row->khoa_hoc_id, 4, '0', STR_PAD_LEFT);
            $item = (object)[
                'id' => null,
                'order_id' => 'free_' . $row->khoa_hoc_id,
                'khoa_hoc_id' => $row->khoa_hoc_id,
                'ten_khoa_hoc' => $row->course_name,
                'don_gia' => 0,
                'so_luong' => 1,
                'thanh_tien' => 0,
                'created_at' => $time,
            ];

            return (object)[
                'id' => 'free_' . $row->khoa_hoc_id,
                'order_code' => $code,
                'tong_tien' => (float)($row->hoc_phi ?? 0),
                'giam_gia' => (float)($row->hoc_phi ?? 0),
                'thanh_toan' => 0,
                'coupon_code' => null,
                'discount_amount' => 0,
                'phuong_thuc' => 'free',
                'trang_thai' => CenterOrderConstants::STATUS_CONFIRMED,
                'bank_ref' => null,
                'payos_transaction_id' => null,
                'confirmed_at' => $time,
                'cancelled_at' => null,
                'created_at' => $time,
                'updated_at' => $time,
                'customer_name' => $row->customer_name,
                'customer_email' => $row->customer_email,
                'items' => collect([$item]),
                'course_names' => $row->course_name,
                'transaction_code' => $code,
                'is_free' => true,
            ];
        });
    }

    /**
     * Get empty transaction summary stats.
     *
     * @return array
     */
    private function emptyStats(): array
    {
        return [
            'total' => 0,
            'confirmed' => 0,
            'pending' => 0,
            'cancelled' => 0,
            'paid_amount' => 0,
        ];
    }
}
