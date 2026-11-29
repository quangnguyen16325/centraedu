<?php

namespace App\Services\Center;

use App\Constants\CenterCouponConstants;
use App\Repository\Center\CenterCouponRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterCouponService
{
    public function __construct(
        private readonly CenterCouponRepository $repository
    ) {
    }

    /**
     * Normalize coupon code.
     *
     * @param string|null $code
     *
     * @return string
     */
    public function normalizeCode(?string $code): string
    {
        return strtoupper(trim((string)$code));
    }

    /**
     * Calculate coupon totals for course ids.
     *
     * @param string|null $code
     * @param array $courseIds
     * @param bool $incrementUsage
     * @param bool $paidOnly
     * @param string|null $masv
     *
     * @return array
     */
    public function calculateForCourseIds(?string $code, array $courseIds, bool $incrementUsage = false, bool $paidOnly = false, ?string $masv = null): array
    {
        return $this->calculateForCourses(
            $code,
            $this->getCoursesByIds($courseIds, $paidOnly),
            $incrementUsage,
            $masv
        );
    }

    /**
     * Calculate coupon totals for courses.
     *
     * @param string|null $code
     * @param Collection $courses
     * @param bool $incrementUsage
     * @param string|null $masv
     *
     * @return array
     */
    public function calculateForCourses(?string $code, Collection $courses, bool $incrementUsage = false, ?string $masv = null): array
    {
        $subtotal = (float)$courses->sum(fn ($course) => (float)($course->hoc_phi ?? 0));
        $normalizedCode = $this->normalizeCode($code);
        $masv = $this->normalizeMasv($masv);

        if ('' === $normalizedCode) {
            return $this->buildResult(false, 'Vui lòng nhập mã giảm giá', null, $subtotal, 0);
        }

        if ($courses->isEmpty()) {
            return $this->buildResult(false, 'Giỏ hàng trống', null, $subtotal, 0);
        }

        $coupon = DB::table('table_center_coupons')
            ->where('code', $normalizedCode)
            ->where('is_active', 1)
            ->first();

        if (!$coupon) {
            return $this->buildResult(false, 'Mã không hợp lệ hoặc đã hết hạn', null, $subtotal, 0);
        }

        $invalidMessage = $this->getInvalidCouponMessage($coupon, $subtotal, $masv);

        if ($invalidMessage) {
            return $this->buildResult(false, $invalidMessage, $coupon, $subtotal, 0);
        }

        $applicableSubtotal = $this->getApplicableSubtotal($coupon, $courses);

        if ($applicableSubtotal <= 0) {
            return $this->buildResult(false, 'Mã không áp dụng cho khóa học trong giỏ', $coupon, $subtotal, 0);
        }

        $discountAmount = $this->calculateDiscountAmount($coupon, $applicableSubtotal);

        if ($incrementUsage && $discountAmount > 0) {
            $this->repository->incrementUsedCountAtomic((int)$coupon->id);
        }

        return $this->buildResult(true, 'Áp dụng mã giảm giá thành công', $coupon, $subtotal, $discountAmount);
    }

    /**
     * Get courses by ids.
     *
     * @param array $courseIds
     * @param bool $paidOnly
     *
     * @return Collection
     */
    public function getCoursesByIds(array $courseIds, bool $paidOnly = false): Collection
    {
        $courseIds = collect($courseIds)
            ->map(fn ($id) => (int)$id)
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($courseIds)) {
            return collect();
        }

        $query = DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereIn('kh.id', $courseIds)
            ->whereNull('kh.deleted_at')
            ->select('kh.*', 'ct.ten as program_name');

        if ($paidOnly) {
            $query->where(function ($query) {
                $query->where('kh.hoc_phi', '>', 0)
                    ->where(function ($subQuery) {
                        $subQuery->whereNull('kh.access_type')
                            ->orWhere('kh.access_type', '!=', 'free');
                    });
            });
        }

        return $query->get();
    }

    /**
     * Build a public coupon payload.
     *
     * @param object|null $coupon
     *
     * @return array|null
     */
    public function buildCouponPayload(?object $coupon): ?array
    {
        if (!$coupon) {
            return null;
        }

        return [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => (float)$coupon->value,
            'max_discount' => $coupon->max_discount ? (float)$coupon->max_discount : null,
            'min_order' => (float)$coupon->min_order,
            'apply_scope' => $coupon->apply_scope ?? CenterCouponConstants::SCOPE_ALL,
            'assigned_masv' => $coupon->assigned_masv ?? null,
            'description' => $coupon->description,
        ];
    }

    /**
     * Mark coupon usage.
     *
     * @param string|null $code
     *
     * @return bool
     */
    public function markCouponUsed(?string $code): bool
    {
        $normalizedCode = $this->normalizeCode($code);

        if ('' === $normalizedCode) {
            return false;
        }

        $coupon = DB::table('table_center_coupons')
            ->where('code', $normalizedCode)
            ->first();

        if ($coupon) {
            return $this->repository->incrementUsedCountAtomic((int)$coupon->id);
        }

        return false;
    }

    /**
     * Calculate the discount amount.
     *
     * @param object $coupon
     * @param float $applicableSubtotal
     *
     * @return float
     */
    private function calculateDiscountAmount(object $coupon, float $applicableSubtotal): float
    {
        if (CenterCouponConstants::TYPE_PERCENT === $coupon->type) {
            $discountAmount = round($applicableSubtotal * (float)$coupon->value / 100);

            if ($coupon->max_discount && $discountAmount > (float)$coupon->max_discount) {
                return (float)$coupon->max_discount;
            }

            return min($discountAmount, $applicableSubtotal);
        }

        return min((float)$coupon->value, $applicableSubtotal);
    }

    /**
     * Get the invalid coupon message.
     *
     * @param object $coupon
     * @param float $subtotal
     * @param string|null $masv
     *
     * @return string|null
     */
    private function getInvalidCouponMessage(object $coupon, float $subtotal, ?string $masv): ?string
    {
        $now = now();
        $assignedMasv = $this->normalizeMasv($coupon->assigned_masv ?? null);
        $purpose = $coupon->coupon_purpose ?? CenterCouponConstants::PURPOSE_PUBLIC;

        if (CenterCouponConstants::PURPOSE_REWARD_TEMPLATE === $purpose) {
            return 'Mã này chỉ dùng làm template phát thưởng BXH';
        }

        if ($assignedMasv && $assignedMasv !== $masv) {
            return 'Mã không áp dụng cho tài khoản này';
        }

        if ($coupon->starts_at && $now->lt($coupon->starts_at)) {
            return 'Mã chưa bắt đầu hiệu lực';
        }

        if ($coupon->expires_at && $now->gt($coupon->expires_at)) {
            return 'Mã đã hết hạn';
        }

        if ($coupon->max_uses > 0 && $coupon->used_count >= $coupon->max_uses) {
            return 'Mã đã hết lượt sử dụng';
        }

        if ($coupon->min_order > 0 && $subtotal < (float)$coupon->min_order) {
            return 'Đơn hàng chưa đạt giá trị tối thiểu';
        }

        return null;
    }

    /**
     * Normalize student code.
     *
     * @param string|null $masv
     *
     * @return string|null
     */
    private function normalizeMasv(?string $masv): ?string
    {
        $masv = strtoupper(trim((string)$masv));

        return '' === $masv ? null : $masv;
    }

    /**
     * Get the subtotal eligible for a coupon.
     *
     * @param object $coupon
     * @param Collection $courses
     *
     * @return float
     */
    private function getApplicableSubtotal(object $coupon, Collection $courses): float
    {
        $scope = $coupon->apply_scope ?? CenterCouponConstants::SCOPE_ALL;

        if (CenterCouponConstants::SCOPE_ALL === $scope) {
            return (float)$courses->sum(fn ($course) => (float)($course->hoc_phi ?? 0));
        }

        $applicableCourseIds = CenterCouponConstants::SCOPE_COURSES === $scope
            ? $this->getCouponCourseIds((int)$coupon->id)
            : $this->getCourseIdsByCouponCategories((int)$coupon->id, $courses);

        return (float)$courses
            ->filter(fn ($course) => in_array((int)$course->id, $applicableCourseIds, true))
            ->sum(fn ($course) => (float)($course->hoc_phi ?? 0));
    }

    /**
     * Get course ids attached to a coupon.
     *
     * @param int $couponId
     *
     * @return array
     */
    private function getCouponCourseIds(int $couponId): array
    {
        return DB::table('table_center_coupon_courses')
            ->where('coupon_id', $couponId)
            ->pluck('khoa_hoc_id')
            ->map(fn ($id) => (int)$id)
            ->all();
    }

    /**
     * Get course ids matched by coupon categories.
     *
     * @param int $couponId
     * @param Collection $courses
     *
     * @return array
     */
    private function getCourseIdsByCouponCategories(int $couponId, Collection $courses): array
    {
        $categoryIds = DB::table('table_center_coupon_categories')
            ->where('coupon_id', $couponId)
            ->pluck('category_id')
            ->map(fn ($id) => (int)$id)
            ->all();

        if (empty($categoryIds)) {
            return [];
        }

        $programIdsByCourse = $this->getProgramIdsByCourse($courses);
        $programCategoryMap = DB::table('table_center_program')
            ->whereIn('id', collect($programIdsByCourse)->flatten()->unique()->values()->all())
            ->whereIn('category_id', $categoryIds)
            ->pluck('category_id', 'id');

        return collect($programIdsByCourse)
            ->filter(fn ($programIds) => collect($programIds)->contains(fn ($programId) => $programCategoryMap->has($programId)))
            ->keys()
            ->map(fn ($courseId) => (int)$courseId)
            ->all();
    }

    /**
     * Get program ids by course.
     *
     * @param Collection $courses
     *
     * @return array
     */
    private function getProgramIdsByCourse(Collection $courses): array
    {
        return $courses->mapWithKeys(function ($course) {
            return [(int)$course->id => $this->extractProgramIds($course->program_id ?? null)];
        })->all();
    }

    /**
     * Extract program ids from the course program payload.
     *
     * @param mixed $programPayload
     *
     * @return array
     */
    private function extractProgramIds(mixed $programPayload): array
    {
        if (empty($programPayload)) {
            return [];
        }

        $decoded = json_decode((string)$programPayload, true);
        $items = is_array($decoded) ? $decoded : [$programPayload];

        return collect($items)
            ->map(function ($item) {
                if (is_array($item)) {
                    return $item['id'] ?? null;
                }

                return $item;
            })
            ->map(fn ($id) => (int)$id)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Build a coupon calculation result.
     *
     * @param bool $ok
     * @param string $message
     * @param object|null $coupon
     * @param float $subtotal
     * @param float $discountAmount
     *
     * @return array
     */
    private function buildResult(bool $ok, string $message, ?object $coupon, float $subtotal, float $discountAmount): array
    {
        return [
            'ok' => $ok,
            'msg' => $message,
            'message' => $message,
            'coupon' => $this->buildCouponPayload($coupon),
            'coupon_code' => $ok && $coupon ? $coupon->code : null,
            'subtotal' => $subtotal,
            'discount_amount' => $ok ? $discountAmount : 0,
            'final_total' => max(0, $subtotal - ($ok ? $discountAmount : 0)),
        ];
    }
}
