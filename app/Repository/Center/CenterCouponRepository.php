<?php

namespace App\Repository\Center;

use App\Constants\CenterCouponConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterCouponRepository
{
    /**
     * Get paginated coupons for a specific tab and filters.
     *
     * @param string $tab
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getCouponsByTab(string $tab, array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = DB::table('table_center_coupons AS c')
            ->leftJoin('table_sinhvien AS sv', 'c.assigned_masv', '=', 'sv.masv')
            ->select([
                'c.id',
                'c.code',
                'c.coupon_purpose',
                'c.type',
                'c.value',
                'c.min_order',
                'c.max_discount',
                'c.max_uses',
                'c.used_count',
                'c.starts_at',
                'c.expires_at',
                'c.is_active',
                'c.description',
                'c.apply_scope',
                'c.assigned_masv',
                'c.created_by',
                'c.created_at',
                'c.updated_at',
                DB::raw("TRIM(CONCAT(IFNULL(sv.hodem, ''), ' ', IFNULL(sv.ten, ''))) AS student_name"),
            ]);

        if (CenterCouponConstants::TAB_PERSONAL === $tab) {
            $query->where(function ($q) {
                $q->where('c.coupon_purpose', CenterCouponConstants::PURPOSE_PERSONAL_REWARD)
                    ->orWhere(function ($sub) {
                        $sub->whereNotNull('c.assigned_masv')
                            ->where('c.assigned_masv', '!=', '');
                    });
            });
        } else {
            $query->where(function ($q) {
                $q->whereIn('c.coupon_purpose', [
                    CenterCouponConstants::PURPOSE_PUBLIC,
                    CenterCouponConstants::PURPOSE_REWARD_TEMPLATE,
                ])
                ->orWhere(function ($sub) {
                    $sub->whereNull('c.coupon_purpose')
                        ->where(function ($inner) {
                            $inner->whereNull('c.assigned_masv')
                                ->orWhere('c.assigned_masv', '=', '');
                        });
                });
            });
        }

        if (!empty($filters['purpose'])) {
            $query->where('c.coupon_purpose', $filters['purpose']);
        }

        if (!empty($filters['type'])) {
            $query->where('c.type', $filters['type']);
        }

        if (!empty($filters['scope'])) {
            $query->where('c.apply_scope', $filters['scope']);
        }

        if (!empty($filters['status']) && CenterCouponConstants::STATUS_ALL !== $filters['status']) {
            $this->applyStatusFilter($query, $filters['status']);
        }

        if (!empty($filters['q'])) {
            $kw = '%' . trim((string)$filters['q']) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('c.code', 'like', $kw)
                    ->orWhere('c.description', 'like', $kw)
                    ->orWhere('c.assigned_masv', 'like', $kw)
                    ->orWhere(DB::raw("CONCAT(IFNULL(sv.hodem, ''), ' ', IFNULL(sv.ten, ''))"), 'like', $kw);
            });
        }

        return $query->orderByDesc('c.created_at')->paginate($perPage);
    }

    /**
     * Get tab record counts.
     *
     * @param array $filters
     *
     * @return array{system_count: int, personal_count: int}
     */
    public function getTabCounts(array $filters): array
    {
        $baseQuery = function () use ($filters) {
            $query = DB::table('table_center_coupons AS c')
                ->leftJoin('table_sinhvien AS sv', 'c.assigned_masv', '=', 'sv.masv');

            if (!empty($filters['purpose'])) {
                $query->where('c.coupon_purpose', $filters['purpose']);
            }

            if (!empty($filters['type'])) {
                $query->where('c.type', $filters['type']);
            }

            if (!empty($filters['scope'])) {
                $query->where('c.apply_scope', $filters['scope']);
            }

            if (!empty($filters['status']) && CenterCouponConstants::STATUS_ALL !== $filters['status']) {
                $this->applyStatusFilter($query, $filters['status']);
            }

            if (!empty($filters['q'])) {
                $kw = '%' . trim((string)$filters['q']) . '%';
                $query->where(function ($q) use ($kw) {
                    $q->where('c.code', 'like', $kw)
                        ->orWhere('c.description', 'like', $kw)
                        ->orWhere('c.assigned_masv', 'like', $kw)
                        ->orWhere(DB::raw("CONCAT(IFNULL(sv.hodem, ''), ' ', IFNULL(sv.ten, ''))"), 'like', $kw);
                });
            }

            return $query;
        };

        $systemQuery = $baseQuery()->where(function ($q) {
            $q->whereIn('c.coupon_purpose', [
                CenterCouponConstants::PURPOSE_PUBLIC,
                CenterCouponConstants::PURPOSE_REWARD_TEMPLATE,
            ])
            ->orWhere(function ($sub) {
                $sub->whereNull('c.coupon_purpose')
                    ->where(function ($inner) {
                        $inner->whereNull('c.assigned_masv')
                            ->orWhere('c.assigned_masv', '=', '');
                    });
            });
        });

        $personalQuery = $baseQuery()->where(function ($q) {
            $q->where('c.coupon_purpose', CenterCouponConstants::PURPOSE_PERSONAL_REWARD)
                ->orWhere(function ($sub) {
                    $sub->whereNotNull('c.assigned_masv')
                        ->where('c.assigned_masv', '!=', '');
                });
        });

        return [
            'system_count' => $systemQuery->count(),
            'personal_count' => $personalQuery->count(),
        ];
    }

    /**
     * Get overall coupon statistics for cards.
     *
     * @return array{total: int, active: int, system: int, personal: int}
     */
    public function getOverallStats(): array
    {
        $now = date('Y-m-d H:i:s');
        $raw = DB::table('table_center_coupons')
            ->selectRaw('
                COUNT(*) as total_count,
                SUM(CASE WHEN is_active = 1 AND (starts_at IS NULL OR starts_at <= ?) AND (expires_at IS NULL OR expires_at >= ?) AND (max_uses = 0 OR used_count < max_uses) THEN 1 ELSE 0 END) as active_count,
                SUM(CASE WHEN coupon_purpose = ? OR (coupon_purpose IS NULL AND (assigned_masv IS NULL OR assigned_masv = "")) OR coupon_purpose = ? THEN 1 ELSE 0 END) as system_count,
                SUM(CASE WHEN coupon_purpose = ? OR (assigned_masv IS NOT NULL AND assigned_masv != "") THEN 1 ELSE 0 END) as personal_count
            ', [
                $now,
                $now,
                CenterCouponConstants::PURPOSE_PUBLIC,
                CenterCouponConstants::PURPOSE_REWARD_TEMPLATE,
                CenterCouponConstants::PURPOSE_PERSONAL_REWARD,
            ])
            ->first();

        return [
            'total' => (int)($raw->total_count ?? 0),
            'active' => (int)($raw->active_count ?? 0),
            'system' => (int)($raw->system_count ?? 0),
            'personal' => (int)($raw->personal_count ?? 0),
        ];
    }

    /**
     * Get coupon course mapping.
     *
     * @param array $couponIds
     *
     * @return Collection
     */
    public function getCouponCourseMap(array $couponIds): Collection
    {
        if (empty($couponIds)) {
            return collect();
        }

        return DB::table('table_center_coupon_courses')
            ->whereIn('coupon_id', $couponIds)
            ->get()
            ->groupBy('coupon_id')
            ->map(fn ($rows) => $rows->pluck('khoa_hoc_id')->map(fn ($id) => (int)$id)->values());
    }

    /**
     * Get coupon category mapping.
     *
     * @param array $couponIds
     *
     * @return Collection
     */
    public function getCouponCategoryMap(array $couponIds): Collection
    {
        if (empty($couponIds)) {
            return collect();
        }

        return DB::table('table_center_coupon_categories')
            ->whereIn('coupon_id', $couponIds)
            ->get()
            ->groupBy('coupon_id')
            ->map(fn ($rows) => $rows->pluck('category_id')->map(fn ($id) => (int)$id)->values());
    }

    /**
     * Search active courses on demand with limit.
     *
     * @param string $keyword
     * @param int $limit
     *
     * @return Collection
     */
    public function searchCourses(string $keyword = '', int $limit = 20): Collection
    {
        $query = DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->select('id', 'ten', 'hoc_phi');

        if ('' !== $keyword) {
            $kw = '%' . trim($keyword) . '%';
            $query->where('ten', 'like', $kw);
        }

        return $query->orderBy('ten')->limit($limit)->get();
    }

    /**
     * Search active categories on demand with limit.
     *
     * @param string $keyword
     * @param int $limit
     *
     * @return Collection
     */
    public function searchCategories(string $keyword = '', int $limit = 20): Collection
    {
        $query = DB::table('table_center_category')
            ->where('is_active', 1)
            ->select('id', 'ten', 'loai');

        if ('' !== $keyword) {
            $kw = '%' . trim($keyword) . '%';
            $query->where('ten', 'like', $kw);
        }

        return $query->orderBy('ten')->limit($limit)->get();
    }

    /**
     * Search student records on demand.
     *
     * @param string $keyword
     * @param int $limit
     *
     * @return Collection
     */
    public function searchStudents(string $keyword = '', int $limit = 20): Collection
    {
        $query = DB::table('table_sinhvien')
            ->select('masv', 'hodem', 'ten', 'email');

        if ('' !== $keyword) {
            $kw = '%' . trim($keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('masv', 'like', $kw)
                    ->orWhere('email', 'like', $kw)
                    ->orWhere(DB::raw("CONCAT(IFNULL(hodem, ''), ' ', IFNULL(ten, ''))"), 'like', $kw);
            });
        }

        return $query->orderBy('masv')->limit($limit)->get();
    }

    /**
     * Create a coupon and its pivot scopes inside a DB transaction.
     *
     * @param array $couponData
     * @param string $scope
     * @param array $courseIds
     * @param array $categoryIds
     *
     * @return int
     */
    public function createCouponWithScope(array $couponData, string $scope, array $courseIds, array $categoryIds): int
    {
        return DB::transaction(function () use ($couponData, $scope, $courseIds, $categoryIds) {
            $couponId = DB::table('table_center_coupons')->insertGetId($couponData);

            if (CenterCouponConstants::SCOPE_COURSES === $scope && !empty($courseIds)) {
                $rows = collect($courseIds)
                    ->map(fn ($id) => (int)$id)
                    ->filter()
                    ->unique()
                    ->map(fn ($id) => [
                        'coupon_id' => $couponId,
                        'khoa_hoc_id' => $id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                    ->values()
                    ->all();

                if (!empty($rows)) {
                    DB::table('table_center_coupon_courses')->insert($rows);
                }
            }

            if (CenterCouponConstants::SCOPE_CATEGORIES === $scope && !empty($categoryIds)) {
                $rows = collect($categoryIds)
                    ->map(fn ($id) => (int)$id)
                    ->filter()
                    ->unique()
                    ->map(fn ($id) => [
                        'coupon_id' => $couponId,
                        'category_id' => $id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                    ->values()
                    ->all();

                if (!empty($rows)) {
                    DB::table('table_center_coupon_categories')->insert($rows);
                }
            }

            return $couponId;
        });
    }

    /**
     * Get coupon for editing with preloaded course/category IDs and student details.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getCouponForEdit(int $id): ?array
    {
        $coupon = DB::table('table_center_coupons')->where('id', $id)->first();

        if (!$coupon) {
            return null;
        }

        $courseIds = DB::table('table_center_coupon_courses')
            ->where('coupon_id', $id)
            ->pluck('khoa_hoc_id')
            ->map(fn ($cid) => (int)$cid)
            ->all();

        $categoryIds = DB::table('table_center_coupon_categories')
            ->where('coupon_id', $id)
            ->pluck('category_id')
            ->map(fn ($cid) => (int)$cid)
            ->all();

        $courses = !empty($courseIds)
            ? DB::table('table_center_khoa_hoc')
                ->whereIn('id', $courseIds)
                ->select('id', 'ten AS ten_khoa_hoc')
                ->get()
            : collect();

        $categories = !empty($categoryIds)
            ? DB::table('table_center_category')
                ->whereIn('id', $categoryIds)
                ->select('id', 'ten AS ten_danh_muc')
                ->get()
            : collect();

        $studentName = null;

        if (!empty($coupon->assigned_masv)) {
            $student = DB::table('table_sinhvien')
                ->where('masv', $coupon->assigned_masv)
                ->select(DB::raw("TRIM(CONCAT(IFNULL(hodem, ''), ' ', IFNULL(ten, ''))) as student_name"))
                ->first();

            if ($student) {
                $studentName = $student->student_name;
            }
        }

        return [
            'coupon' => $coupon,
            'course_ids' => $courseIds,
            'category_ids' => $categoryIds,
            'courses' => $courses,
            'categories' => $categories,
            'student_name' => $studentName,
        ];
    }

    /**
     * Update a coupon and its pivot scopes inside a DB transaction.
     *
     * @param int $id
     * @param array $couponData
     * @param string $scope
     * @param array $courseIds
     * @param array $categoryIds
     *
     * @return bool
     */
    public function updateCouponWithScope(int $id, array $couponData, string $scope, array $courseIds, array $categoryIds): bool
    {
        return DB::transaction(function () use ($id, $couponData, $scope, $courseIds, $categoryIds) {
            $couponData['updated_at'] = now();
            DB::table('table_center_coupons')->where('id', $id)->update($couponData);

            DB::table('table_center_coupon_courses')->where('coupon_id', $id)->delete();
            DB::table('table_center_coupon_categories')->where('coupon_id', $id)->delete();

            if (CenterCouponConstants::SCOPE_COURSES === $scope && !empty($courseIds)) {
                $rows = collect($courseIds)
                    ->map(fn ($cid) => (int)$cid)
                    ->filter()
                    ->unique()
                    ->map(fn ($cid) => [
                        'coupon_id' => $id,
                        'khoa_hoc_id' => $cid,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                    ->values()
                    ->all();

                if (!empty($rows)) {
                    DB::table('table_center_coupon_courses')->insert($rows);
                }
            }

            if (CenterCouponConstants::SCOPE_CATEGORIES === $scope && !empty($categoryIds)) {
                $rows = collect($categoryIds)
                    ->map(fn ($cid) => (int)$cid)
                    ->filter()
                    ->unique()
                    ->map(fn ($cid) => [
                        'coupon_id' => $id,
                        'category_id' => $cid,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                    ->values()
                    ->all();

                if (!empty($rows)) {
                    DB::table('table_center_coupon_categories')->insert($rows);
                }
            }

            return true;
        });
    }

    /**
     * Toggle a coupon active status.
     *
     * @param int $id
     *
     * @return bool
     */
    public function toggleStatus(int $id): bool
    {
        $coupon = DB::table('table_center_coupons')->where('id', $id)->first();

        if (!$coupon) {
            return false;
        }

        DB::table('table_center_coupons')
            ->where('id', $id)
            ->update([
                'is_active' => $coupon->is_active ? 0 : 1,
                'updated_at' => now(),
            ]);

        return true;
    }

    /**
     * Delete a coupon and its pivot records in a transaction.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteCoupon(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            DB::table('table_center_coupon_courses')->where('coupon_id', $id)->delete();
            DB::table('table_center_coupon_categories')->where('coupon_id', $id)->delete();
            $deleted = DB::table('table_center_coupons')->where('id', $id)->delete();

            return $deleted > 0;
        });
    }

    /**
     * Atomically increment coupon used count with max_uses concurrency guard.
     *
     * @param int $couponId
     *
     * @return bool
     */
    public function incrementUsedCountAtomic(int $couponId): bool
    {
        $affected = DB::table('table_center_coupons')
            ->where('id', $couponId)
            ->where(function ($q) {
                $q->where('max_uses', 0)
                    ->orWhereRaw('used_count < max_uses');
            })
            ->increment('used_count');

        return $affected > 0;
    }

    /**
     * Apply status filter logic to query.
     *
     * @param mixed $query
     * @param string $status
     *
     * @return void
     */
    private function applyStatusFilter($query, string $status): void
    {
        $now = now();

        switch ($status) {
            case CenterCouponConstants::STATUS_ACTIVE:
                $query->where('c.is_active', 1)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('c.starts_at')->orWhere('c.starts_at', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('c.expires_at')->orWhere('c.expires_at', '>=', $now);
                    })
                    ->where(function ($q) {
                        $q->where('c.max_uses', 0)->orWhereRaw('c.used_count < c.max_uses');
                    });

                break;

            case CenterCouponConstants::STATUS_INACTIVE:
                $query->where('c.is_active', 0);

                break;

            case CenterCouponConstants::STATUS_EXPIRED:
                $query->where('c.is_active', 1)
                    ->whereNotNull('c.expires_at')
                    ->where('c.expires_at', '<', $now);

                break;

            case CenterCouponConstants::STATUS_EXHAUSTED:
                $query->where('c.is_active', 1)
                    ->where('c.max_uses', '>', 0)
                    ->whereRaw('c.used_count >= c.max_uses');

                break;

            case CenterCouponConstants::STATUS_PENDING:
                $query->where('c.is_active', 1)
                    ->whereNotNull('c.starts_at')
                    ->where('c.starts_at', '>', $now);

                break;
        }
    }
}
