<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassSessionRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class CenterClassLifecycleService
{
    private const SYNC_THROTTLE_KEY = 'center_class_lifecycle_sync';
    private const SYNC_THROTTLE_SECONDS = 60;

    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly CenterClassSessionRepository $sessionRepository
    ) {
    }

    /**
     * Cancel a class and its pending sessions.
     *
     * @param int $classId
     *
     * @throws RuntimeException
     *
     * @return void
     */
    public function cancel(int $classId): void
    {
        $this->classRepository->transaction(function () use ($classId): void {
            $class = $this->classRepository->findActiveForUpdate($classId);

            if (!$class) {
                throw new RuntimeException('Không tìm thấy lớp học.');
            }

            if (CenterClassLifecycleConstants::STATUS_CANCELLED === $class->trang_thai) {
                return;
            }

            if (CenterClassLifecycleConstants::STATUS_LOCKED === $class->trang_thai) {
                throw new RuntimeException('Lớp đã hoàn thành không thể hủy.');
            }

            $updated = $this->classRepository->updateLifecycleStatus(
                $classId,
                [
                    CenterClassLifecycleConstants::STATUS_DRAFT,
                    CenterClassLifecycleConstants::STATUS_ACTIVE,
                ],
                CenterClassLifecycleConstants::STATUS_CANCELLED
            );

            if (!$updated) {
                throw new RuntimeException('Trạng thái lớp đã thay đổi. Vui lòng tải lại trang.');
            }

            $timestamp = Carbon::now();
            $this->sessionRepository->cancelPendingOnlineSessions($classId, $timestamp);
            $this->sessionRepository->cancelPendingOfflineSessions($classId, $timestamp);
        });
    }

    /**
     * Synchronize class lifecycle statuses from their sessions, at most once per throttle window.
     *
     * @return void
     */
    public function synchronizeStatuses(): void
    {
        if (!Cache::add(self::SYNC_THROTTLE_KEY, true, self::SYNC_THROTTLE_SECONDS)) {
            return;
        }

        $this->classRepository->synchronizeLifecycleStatuses(Carbon::now());
    }

    /**
     * Soft delete a class and cancel its pending sessions.
     *
     * @param int $classId
     *
     * @throws RuntimeException
     *
     * @return void
     */
    public function delete(int $classId): void
    {
        $this->classRepository->transaction(function () use ($classId): void {
            $class = $this->classRepository->findActiveForUpdate($classId);

            if (!$class) {
                throw new RuntimeException('Không tìm thấy lớp học.');
            }

            $timestamp = Carbon::now();
            $this->sessionRepository->cancelPendingOnlineSessions($classId, $timestamp);
            $this->sessionRepository->cancelPendingOfflineSessions($classId, $timestamp);

            if (!$this->classRepository->softDeleteActive($classId)) {
                throw new RuntimeException('Không thể xóa lớp học. Vui lòng tải lại trang.');
            }
        });
    }
}
