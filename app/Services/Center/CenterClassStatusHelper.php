<?php

namespace App\Services\Center;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class CenterClassStatusHelper
{
    /**
     * Resolve real-time status and labels for a class item.
     *
     * @param object|array $class
     *
     * @return array<string, mixed>
     */
    public function resolveClassStatus(object|array $class): array
    {
        $data = is_array($class) ? $class : (array)$class;
        $today = Carbon::today()->toDateString();

        $rawStatus = strtolower(trim((string)($data['trang_thai'] ?? '')));
        $startDate = !empty($data['ngay_bat_dau']) ? Carbon::parse($data['ngay_bat_dau'])->toDateString() : null;
        $endDate = !empty($data['ngay_ket_thuc']) ? Carbon::parse($data['ngay_ket_thuc'])->toDateString() : null;

        $courseStatus = strtolower(trim((string)($data['kh_trang_thai'] ?? '')));
        $courseEndDate = !empty($data['kh_ngay_ket_thuc']) ? Carbon::parse($data['kh_ngay_ket_thuc'])->toDateString() : null;

        $hasUpcomingSession = !empty($data['next_session']) || !empty($data['has_upcoming_session']);

        $isCancelled = in_array($rawStatus, ['cancelled', 'da_huy', 'huy'], true);
        $isLocked = in_array($rawStatus, ['locked', 'da_khoa', 'khoa'], true);
        $isExplicitCompleted = in_array($rawStatus, ['da_ket_thuc', 'completed', 'da_hoan_thanh', 'closed', 'da_dong'], true);
        $isDateExpired = null !== $endDate && $endDate < $today;
        $isCourseEnded = in_array($courseStatus, ['da_ket_thuc', 'completed', 'da_hoan_thanh', 'closed', 'da_dong'], true)
            || (null !== $courseEndDate && $courseEndDate < $today);

        if ($isCancelled) {
            return [
                'status' => 'cancelled',
                'label' => 'Đã hủy',
                'css_class' => 'lh-status-cancelled',
                'badge_class' => 'badge-cancelled',
                'is_ended' => true,
                'is_in_progress' => false,
                'is_upcoming' => false,
            ];
        }

        if ($isLocked) {
            return [
                'status' => 'locked',
                'label' => 'Đã khóa',
                'css_class' => 'lh-status-locked',
                'badge_class' => 'badge-pending',
                'is_ended' => true,
                'is_in_progress' => false,
                'is_upcoming' => false,
            ];
        }

        if ($isExplicitCompleted || $isDateExpired || $isCourseEnded) {
            return [
                'status' => 'da_ket_thuc',
                'label' => 'Đã kết thúc',
                'css_class' => 'lh-status-ended',
                'badge_class' => 'badge-completed',
                'is_ended' => true,
                'is_in_progress' => false,
                'is_upcoming' => false,
            ];
        }

        if (null !== $startDate && $startDate > $today && !in_array($rawStatus, ['active', 'dang_dien_ra'], true)) {
            return [
                'status' => 'sap_mo',
                'label' => 'Sắp mở',
                'css_class' => 'lh-status-draft',
                'badge_class' => 'badge-pending',
                'is_ended' => false,
                'is_in_progress' => false,
                'is_upcoming' => true,
            ];
        }

        return [
            'status' => 'dang_dien_ra',
            'label' => 'Đang diễn ra',
            'css_class' => 'lh-status-active',
            'badge_class' => 'badge-active',
            'is_ended' => false,
            'is_in_progress' => true,
            'is_upcoming' => false,
        ];
    }

    /**
     * Resolve unified status and labels for a course based on its enrolled classes.
     *
     * @param object|array $course
     * @param Collection|array $classes
     *
     * @return array<string, mixed>
     */
    public function resolveCourseStatus(object|array $course, Collection|array $classes = []): array
    {
        $courseData = is_array($course) ? $course : (array)$course;
        $today = Carbon::today()->toDateString();
        $classCollection = $classes instanceof Collection ? $classes : collect($classes);

        $rawStatus = strtolower(trim((string)($courseData['trang_thai'] ?? $courseData['kh_trang_thai'] ?? '')));
        $courseEndDate = !empty($courseData['ngay_ket_thuc']) ? Carbon::parse($courseData['ngay_ket_thuc'])->toDateString() : null;

        if (in_array($rawStatus, ['da_ket_thuc', 'completed', 'da_hoan_thanh'], true) || (null !== $courseEndDate && $courseEndDate < $today)) {
            return [
                'status' => 'da_ket_thuc',
                'label' => 'Đã kết thúc',
                'css_class' => 'lh-status-ended',
                'badge_class' => 'badge-completed',
                'is_ended' => true,
            ];
        }

        if ($classCollection->isNotEmpty()) {
            $classStatuses = $classCollection->map(function ($c) {
                return $this->resolveClassStatus($c);
            });

            $allEnded = $classStatuses->every(fn ($st) => $st['is_ended']);

            if ($allEnded) {
                return [
                    'status' => 'da_ket_thuc',
                    'label' => 'Đã kết thúc',
                    'css_class' => 'lh-status-ended',
                    'badge_class' => 'badge-completed',
                    'is_ended' => true,
                ];
            }

            $hasInProgress = $classStatuses->contains(fn ($st) => $st['is_in_progress']);

            if ($hasInProgress) {
                return [
                    'status' => 'dang_dien_ra',
                    'label' => 'Đang diễn ra',
                    'css_class' => 'lh-status-active',
                    'badge_class' => 'badge-active',
                    'is_ended' => false,
                ];
            }

            $allUpcoming = $classStatuses->every(fn ($st) => $st['is_upcoming']);

            if ($allUpcoming) {
                return [
                    'status' => 'sap_mo',
                    'label' => 'Sắp mở',
                    'css_class' => 'lh-status-draft',
                    'badge_class' => 'badge-pending',
                    'is_ended' => false,
                ];
            }
        }

        if ('sap_mo' === $rawStatus) {
            return [
                'status' => 'sap_mo',
                'label' => 'Sắp mở',
                'css_class' => 'lh-status-draft',
                'badge_class' => 'badge-pending',
                'is_ended' => false,
            ];
        }

        return [
            'status' => 'dang_dien_ra',
            'label' => 'Đang diễn ra',
            'css_class' => 'lh-status-active',
            'badge_class' => 'badge-active',
            'is_ended' => false,
        ];
    }
}
