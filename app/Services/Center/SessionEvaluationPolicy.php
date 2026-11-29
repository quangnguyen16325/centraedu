<?php

namespace App\Services\Center;

use App\Constants\SessionEvaluationConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use Carbon\Carbon;

class SessionEvaluationPolicy
{
    /**
     * Resolve the submission window from the effective session end.
     *
     * @param object $session
     * @param bool $participated
     *
     * @return array
     */
    public function eligibility(object $session, bool $participated = false): array
    {
        return $this->evaluate($session, $participated, true);
    }

    /**
     * Resolve the teacher submission window without attendance gating.
     *
     * @param object $session
     *
     * @return array
     */
    public function teacherEligibility(object $session): array
    {
        return $this->evaluate($session, true, false);
    }

    /**
     * Resolve the shared session evaluation window.
     *
     * @param object $session
     * @param bool $participated
     * @param bool $requiresParticipation
     *
     * @return array
     */
    private function evaluate(object $session, bool $participated, bool $requiresParticipation): array
    {
        if (in_array($session->trang_thai, [
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            'canceled',
        ], true)) {
            return ['allowed' => false, 'message' => 'Buổi học đã hủy.'];
        }

        if (!$session->gio_bat_dau || !$session->gio_ket_thuc) {
            return ['allowed' => false, 'message' => 'Buổi học chưa có đủ thông tin thời gian.'];
        }

        if (in_array($session->trang_thai, [CenterClassSessionConstants::SESSION_STATUS_LIVE, CenterClassSessionConstants::VIEW_STATUS_LIVE], true)) {
            return ['allowed' => false, 'message' => 'Buổi học đang diễn ra. Vui lòng đánh giá sau khi kết thúc.'];
        }

        $completed = in_array($session->trang_thai, [
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
            CenterClassSessionConstants::VIEW_STATUS_ENDED,
        ], true);

        $start = Carbon::parse($session->ngay . ' ' . $session->gio_bat_dau);
        $end = Carbon::parse($session->ngay . ' ' . $session->gio_ket_thuc);

        if ($end->lt($start)) {
            $end->addDay();
        }

        if (!empty($session->actual_end_at) && $completed) {
            $end = Carbon::parse($session->actual_end_at);
        }

        $deadline = $end->copy()->addDays(SessionEvaluationConstants::WINDOW_DAYS);
        $now = Carbon::now();

        if (!$completed && $now->lt($start)) {
            return ['allowed' => false, 'message' => 'Buổi học chưa diễn ra. Bạn có thể đánh giá sau khi buổi học kết thúc.'];
        }

        if ($now->lt($end)) {
            return ['allowed' => false, 'message' => 'Có thể đánh giá sau khi buổi học kết thúc.'];
        }

        if (CenterLearningModeConstants::ONLINE_MODE === ($session->learning_mode ?? null) && !$completed) {
            return ['allowed' => false, 'message' => 'Đã qua giờ học dự kiến, nhưng hệ thống chưa ghi nhận buổi học kết thúc. Vui lòng liên hệ giảng viên hoặc trung tâm để kiểm tra và kết thúc buổi học.'];
        }

        if ($now->gt($deadline)) {
            return ['allowed' => false, 'message' => 'Đã hết thời hạn đánh giá (30 ngày sau buổi học).'];
        }

        if ($requiresParticipation && !$participated) {
            return ['allowed' => false, 'message' => 'Chưa có ghi nhận tham gia hoặc điểm danh có mặt/trễ. Vui lòng liên hệ giảng viên để kiểm tra.'];
        }

        return ['allowed' => true, 'message' => 'Có thể gửi hoặc sửa đến ' . $deadline->format('H:i d/m/Y') . '.'];
    }
}
