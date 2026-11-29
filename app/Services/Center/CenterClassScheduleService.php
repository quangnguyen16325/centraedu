<?php

namespace App\Services\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterClassSessionRepository;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class CenterClassScheduleService
{
    public function __construct(
        private readonly CenterClassSessionRepository $sessionRepository
    ) {
    }

    /**
     * Create a manual class session.
     *
     * @param int $classId
     * @param array $data
     * @param string $createdBy
     *
     * @throws ValidationException
     *
     * @return int
     */
    public function create(int $classId, array $data, string $createdBy): int
    {
        return $this->sessionRepository->transaction(function () use ($classId, $data, $createdBy): int {
            $class = $this->sessionRepository->findClassForUpdate($classId);
            $this->validateClassAndSession($class, $data);

            if (empty($data['email_gv'])) {
                $data['email_gv'] = $this->resolveClassTeacherEmail($class);
            }

            $this->validateCapacityAndDuplicate($classId, $class, $data);
            $platform = !empty($data['meeting_platform'])
                ? (string)$data['meeting_platform']
                : $this->resolvePlatform($classId);

            return $this->sessionRepository->insertManualSession(
                $classId,
                $data,
                $platform,
                $createdBy
            );
        });
    }

    /**
     * Update a class session.
     *
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     * @param array $data
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function update(int $classId, string $learningMode, int $sessionId, array $data): void
    {
        $learningMode = $this->normalizeLearningMode($learningMode);
        $this->validateLearningMode($learningMode);

        $this->sessionRepository->transaction(function () use (
            $classId,
            $learningMode,
            $sessionId,
            $data
        ): void {
            $class = $this->sessionRepository->findClassForUpdate($classId);
            $session = CenterLearningModeConstants::ONLINE_MODE === $learningMode
                ? $this->sessionRepository->findSessionForUpdate($classId, $learningMode, $sessionId)
                : $this->sessionRepository->findManualSessionForUpdate($classId, $learningMode, $sessionId);
            $this->validateMutableSession($session);
            $data['learning_mode'] = $learningMode;

            if ((!array_key_exists('is_bu', $data) || null === $data['is_bu']) && $session) {
                $data['is_bu'] = !empty($session->is_bu);
            }

            $this->validateClassAndSession($class, $data);

            $data['email_gv'] = $this->resolveClassTeacherEmail($class);

            $this->validateCapacityAndDuplicate($classId, $class, $data, $sessionId);
            $convertToManual = CenterLearningModeConstants::ONLINE_MODE === $learningMode
                && CenterClassScheduleConstants::SOURCE_AUTOMATIC === ($session->schedule_source ?? null)
                && ($session->session_date !== $data['session_date']
                    || substr((string)$session->start_time, 0, 5) !== $data['start_time']
                    || substr((string)$session->end_time, 0, 5) !== $data['end_time']);

            if ($convertToManual) {
                $this->sessionRepository->preserveAutomaticOnlineScheduleSlot($classId, $session);
            }

            $this->sessionRepository->updateSession(
                $learningMode,
                $sessionId,
                $data,
                $convertToManual
            );
        });
    }

    /**
     * Cancel a class session or delete a manual session.
     *
     * @param int $classId
     * @param string $learningMode
     * @param int $sessionId
     * @param bool $forceDelete
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function cancel(int $classId, string $learningMode, int $sessionId, bool $forceDelete = false): void
    {
        $learningMode = $this->normalizeLearningMode($learningMode);
        $this->validateLearningMode($learningMode);

        $this->sessionRepository->transaction(function () use ($classId, $learningMode, $sessionId, $forceDelete): void {
            $class = $this->sessionRepository->findClassForUpdate($classId);

            if (!$class) {
                $this->throwValidationError('Lớp học không tồn tại hoặc đã bị xóa.');
            }

            if ($forceDelete) {
                $session = $this->sessionRepository->findManualSessionForUpdate(
                    $classId,
                    $learningMode,
                    $sessionId
                );
                $this->validateMutableManualSession($session, true);
                $this->sessionRepository->deleteManualSession($learningMode, $sessionId);
            } else {
                $session = $this->sessionRepository->findSessionForCancellationForUpdate(
                    $classId,
                    $learningMode,
                    $sessionId
                );
                $this->validateCancellableSession($session);
                $this->sessionRepository->cancelSession(
                    $learningMode,
                    $sessionId,
                    Carbon::now(),
                    CenterClassScheduleConstants::SOURCE_AUTOMATIC === ($session->schedule_source ?? null)
                );
            }
        });
    }

    /**
     * Check teacher schedule conflict for a proposed session.
     *
     * @param array $input
     * @param int $classId
     *
     * @return array
     */
    public function checkTeacherConflict(array $input, int $classId): array
    {
        $emailGv = trim((string)($input['email_gv'] ?? ''));
        $date = trim((string)($input['session_date'] ?? ''));
        $start = substr(trim((string)($input['start_time'] ?? '')), 0, 5);
        $end = substr(trim((string)($input['end_time'] ?? '')), 0, 5);
        $excludeSessionId = !empty($input['exclude_session_id']) ? (int)$input['exclude_session_id'] : null;
        $excludeMode = !empty($input['mode']) ? (string)$input['mode'] : null;

        if (empty($emailGv) || empty($date) || empty($start) || empty($end) || $end <= $start) {
            return [
                'has_conflict' => false,
                'message' => '',
            ];
        }

        $conflict = $this->sessionRepository->findTeacherConflict(
            $emailGv,
            $date,
            $start,
            $end,
            $excludeSessionId,
            $excludeMode
        );

        if ($conflict) {
            return [
                'has_conflict' => true,
                'conflict' => $conflict,
                'message' => "Giảng viên {$conflict->teacher_name} đã có lịch tại lớp '{$conflict->class_name}' ngày "
                    . Carbon::parse($date)->format('d/m/Y')
                    . " ({$conflict->start} - {$conflict->end}).",
            ];
        }

        return [
            'has_conflict' => false,
            'message' => '',
        ];
    }

    /**
     * Validate class and session date constraints.
     *
     * @param object|null $class
     * @param array $data
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateClassAndSession(?object $class, array $data): void
    {
        if (!$class) {
            $this->throwValidationError('Lớp học không tồn tại hoặc đã bị xóa.');
        }

        $isExtraSession = !empty($data['is_bu']);
        $modes = json_decode((string)($class->loai_hinh_hoc ?? ''), true);

        if (!$isExtraSession) {
            if (empty($modes)) {
                $modes = CenterLearningModeConstants::SESSION_MODES;
            }

            if (!in_array($data['learning_mode'], (array)$modes, true)) {
                $this->throwValidationError('Loại buổi học chưa được bật trong cấu hình lớp.');
            }
        }

        if (in_array($class->trang_thai, CenterClassLifecycleConstants::STATUSES_WITHOUT_FUTURE_SESSIONS, true)) {
            $this->throwValidationError('Không thể thêm hoặc sửa buổi học của lớp đã khóa hoặc đã hủy.');
        }

        if (empty($class->ngay_bat_dau)) {
            $this->throwValidationError('Lớp chưa có khoảng ngày học hợp lệ.');
        }

        if (!$isExtraSession) {
            if (empty($class->ngay_ket_thuc)) {
                $this->throwValidationError('Lớp chưa có khoảng ngày học hợp lệ.');
            }

            if ($data['session_date'] < $class->ngay_bat_dau
                || $data['session_date'] > $class->ngay_ket_thuc) {
                $this->throwValidationError('Ngày học phải nằm trong thời gian của lớp.');
            }
        } else {
            if ($data['session_date'] < $class->ngay_bat_dau) {
                $this->throwValidationError('Ngày học bù/phát sinh không được trước ngày bắt đầu của lớp.');
            }
        }

        if ($data['end_time'] <= $data['start_time']) {
            $this->throwValidationError('Giờ kết thúc phải sau giờ bắt đầu.');
        }

        if (Carbon::parse($data['session_date'] . ' ' . $data['start_time'])->lte(Carbon::now())) {
            $this->throwValidationError('Chỉ có thể thêm hoặc sửa buổi học chưa bắt đầu.');
        }
    }

    /**
     * Validate session capacity and duplicate slot constraints.
     *
     * @param int $classId
     * @param object $class
     * @param array $data
     * @param int|null $excludeSessionId
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateCapacityAndDuplicate(
        int $classId,
        object $class,
        array $data,
        ?int $excludeSessionId = null
    ): void {
        $conflict = $this->sessionRepository->findConflictingSession(
            $classId,
            $data['session_date'],
            $data['start_time'],
            $data['end_time'],
            $data['learning_mode'],
            $excludeSessionId
        );

        if ($conflict) {
            $conflictStart = substr((string)$conflict->gio_bat_dau, 0, 5);
            $conflictEnd = substr((string)$conflict->gio_ket_thuc, 0, 5);
            $message = "Thời gian buổi học bị trùng với một buổi học khác của lớp ({$conflictStart} - {$conflictEnd}).";

            if (CenterLearningModeConstants::ONLINE_MODE !== $data['learning_mode']) {
                $this->throwValidationError($message);
            }

            if (empty($data['allow_schedule_conflicts'])) {
                throw ValidationException::withMessages(['schedule_conflict' => $message]);
            }
        }

        if (!empty($data['email_gv']) && empty($data['allow_schedule_conflicts'])) {
            $teacherConflict = $this->sessionRepository->findTeacherConflict(
                (string)$data['email_gv'],
                (string)$data['session_date'],
                (string)$data['start_time'],
                (string)$data['end_time'],
                $excludeSessionId,
                $data['learning_mode'] ?? null
            );

            if ($teacherConflict) {
                throw ValidationException::withMessages([
                    'schedule_conflict' => "Giảng viên {$teacherConflict->teacher_name} đã có lịch tại lớp "
                        . "'{$teacherConflict->class_name}' ngày "
                        . Carbon::parse($data['session_date'])->format('d/m/Y')
                        . " ({$teacherConflict->start} - {$teacherConflict->end}).",
                ]);
            }
        }

        if (!empty($data['is_bu'])) {
            return;
        }

        $configValue = CenterLearningModeConstants::ONLINE_MODE === $data['learning_mode']
            ? $class->cau_hinh_truc_tuyen
            : $class->cau_hinh_truc_tiep;
        $config = json_decode((string)$configValue, true) ?: [];
        $maximum = (int)($config['max_sessions'] ?? 0);

        if ($maximum > 0
            && $this->sessionRepository->countActiveSessions($classId, $data['learning_mode']) >= $maximum
            && null === $excludeSessionId) {
            $this->throwValidationError('Số buổi học đã đạt giới hạn cấu hình.');
        }
    }

    /**
     * Validate that a manual session can be changed.
     *
     * @param object|null $session
     * @param bool $forceDelete
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateMutableManualSession(?object $session, bool $forceDelete = false): void
    {
        if (!$session) {
            $this->throwValidationError('Không tìm thấy buổi học thủ công.');
        }

        if (!empty($session->actual_start_at ?? null)
            || in_array($session->trang_thai, CenterClassSessionConstants::IMMUTABLE_SESSION_STATUSES, true)) {
            $this->throwValidationError('Không thể thay đổi hoặc xóa buổi học đã diễn ra hoặc đã có lịch sử.');
        }

        if (!$forceDelete && Carbon::parse($session->session_date . ' ' . $session->start_time)->lte(Carbon::now())) {
            $this->throwValidationError('Không thể thay đổi hoặc hủy buổi học đã đến giờ bắt đầu.');
        }
    }

    /**
     * Validate that a class session can be changed.
     *
     * @param object|null $session
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateMutableSession(?object $session): void
    {
        if (!$session) {
            $this->throwValidationError('Không tìm thấy buổi học.');
        }

        if (!empty($session->actual_start_at ?? null)
            || in_array($session->trang_thai, CenterClassSessionConstants::IMMUTABLE_SESSION_STATUSES, true)) {
            $this->throwValidationError('Không thể thay đổi buổi học đã diễn ra hoặc đã có lịch sử.');
        }

        if (Carbon::parse($session->session_date . ' ' . $session->start_time)->lte(Carbon::now())) {
            $this->throwValidationError('Không thể thay đổi buổi học đã đến giờ bắt đầu.');
        }
    }

    /**
     * Validate that a class session can be cancelled.
     *
     * @param object|null $session
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateCancellableSession(?object $session): void
    {
        if (!$session) {
            $this->throwValidationError('Không tìm thấy buổi học.');
        }

        if (!empty($session->actual_start_at ?? null)
            || in_array($session->trang_thai, CenterClassSessionConstants::IMMUTABLE_SESSION_STATUSES, true)) {
            $this->throwValidationError('Không thể xóa buổi học đã diễn ra hoặc đã có lịch sử.');
        }

        if (Carbon::parse($session->session_date . ' ' . $session->start_time)->lte(Carbon::now())) {
            $this->throwValidationError('Không thể xóa buổi học đã đến giờ bắt đầu.');
        }
    }

    /**
     * Validate a route-provided learning mode.
     *
     * @param string $learningMode
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function validateLearningMode(string $learningMode): void
    {
        if (!in_array($learningMode, CenterLearningModeConstants::SESSION_MODES, true)) {
            $this->throwValidationError('Loại buổi học không hợp lệ.');
        }
    }

    /**
     * Resolve the configured online platform.
     *
     * @param int $classId
     *
     * @return string
     */
    private function resolvePlatform(int $classId): string
    {
        $config = $this->sessionRepository->findClassroomConfig($classId);

        return $config->room_type ?? MeetingPlatformConstants::EXTERNAL;
    }

    /**
     * Throw a session validation error.
     *
     * @param string $message
     *
     * @throws ValidationException
     *
     * @return never
     */
    private function throwValidationError(string $message): never
    {
        throw ValidationException::withMessages(['session' => $message]);
    }

    /**
     * Resolve default teacher email for a class.
     *
     * @param object $class
     *
     * @return string
     */
    private function resolveClassTeacherEmail(object $class): string
    {
        if (!empty($class->id_gv)) {
            $email = $this->sessionRepository->findTeacherEmail((int)$class->id_gv);

            if (!empty($email)) {
                return $email;
            }
        }

        if (!empty($class->gv_chinh_json)) {
            $primaryIds = json_decode((string)$class->gv_chinh_json, true);

            if (is_array($primaryIds) && !empty($primaryIds[0])) {
                $email = $this->sessionRepository->findTeacherEmail((int)$primaryIds[0]);

                if (!empty($email)) {
                    return $email;
                }
            }
        }

        return '';
    }

    /**
     * Normalize incoming learning mode to standard constants.
     *
     * @param string $learningMode
     *
     * @return string
     */
    private function normalizeLearningMode(string $learningMode): string
    {
        if (CenterClassSessionConstants::MODE_ONLINE === $learningMode) {
            return CenterLearningModeConstants::ONLINE_MODE;
        }

        if (CenterClassSessionConstants::MODE_OFFLINE === $learningMode) {
            return CenterLearningModeConstants::OFFLINE_MODE;
        }

        return $learningMode;
    }
}
