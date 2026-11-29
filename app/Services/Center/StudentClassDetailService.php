<?php

namespace App\Services\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterStudentRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StudentClassDetailService
{
    public function __construct(
        private readonly CenterStudentRepository $repository,
        private readonly StudentCurriculumService $curriculumService,
        private readonly CenterClassLearningConfigService $learningConfigService
    ) {
    }

    /**
     * Attach class-specific attendance, learning progress and results.
     *
     * @param string $masv
     * @param array $enrollments
     * @param array $progress
     *
     * @return array
     */
    public function attach(string $masv, array $enrollments, array $progress): array
    {
        $ids = collect($enrollments)->pluck('center_lhp_id')->unique()->all();

        if (!$ids) {
            return $enrollments;
        }

        $records = $this->repository->getSessionProgressRecords($masv, $ids);
        $curricula = $this->curriculumService->getCurriculaByLhpIds($ids);
        $curriculumSummaries = $this->curriculumService->getProgressSummariesByCurricula($curricula, $masv);
        $progressByClass = collect($progress)->where('completed', true)->where('content_type', 'lesson')->groupBy('center_lhp_id');
        $attendanceByClass = $records['attendance']->groupBy('center_lhp_id');
        $sessions = $records['online']->map(static function ($session) {
            $session->history_type = 'online';
            $session->history_date = substr((string)$session->ngay_hoc, 0, 10);

            return $session;
        })->merge($records['offline']->map(static function ($session) {
            $session->history_type = 'offline';
            $session->history_date = substr((string)$session->ngay, 0, 10);

            return $session;
        }))->groupBy('center_lhp_id');

        $attendanceRules = $this->learningConfigService->getAttendanceRuleOptions();

        $details = array_map(function ($enrollment) use ($curriculumSummaries, $progressByClass, $attendanceByClass, $sessions, $records, $attendanceRules) {
            $enrollment = (object)$enrollment;
            $id = (int)$enrollment->center_lhp_id;
            $offlineConfig = json_decode((string)($enrollment->cau_hinh_truc_tiep ?? ''), true) ?: [];
            $enrollment->offline_attendance_rule = $attendanceRules[$offlineConfig['quy_che_diem_danh'] ?? ''] ?? null;
            $classSessions = $sessions->get($id, collect());
            $dates = $classSessions->groupBy('history_date');
            $marks = $attendanceByClass->get($id, collect());
            $rows = [];
            $attended = 0;

            foreach ($classSessions->sortByDesc('history_date') as $session) {
                $online = 'online' === $session->history_type;
                $platform = $online ? (trim((string)($session->meeting_platform ?? '')) ?: (string)($records['platforms']->get($id)->room_type ?? '')) : '';
                $linked = $marks->filter(static fn ($mark) => $online
                    ? !empty($mark->online_session_id) && (int)$mark->online_session_id === (int)$session->id
                    : !empty($mark->lich_day_id) && (int)$mark->lich_day_id === (int)$session->id);
                $dayMarks = $marks->filter(static fn ($mark) => substr((string)$mark->ngay, 0, 10) === $session->history_date
                    && empty($mark->online_session_id) && empty($mark->lich_day_id));
                $ambiguous = $linked->isEmpty() && $dayMarks->isNotEmpty() && $dates->get($session->history_date)->count() > 1;
                $mark = $linked->first() ?? (!$ambiguous ? $dayMarks->first() : null);
                $present = $mark && in_array((string)$mark->trang_thai, ['present', 'late', '1'], true);
                $attended += (int)$present;
                $sessionLogs = $online ? $records['logs']->get($session->id, collect()) : collect();
                $metric = $online ? $this->onlineDuration($session, $sessionLogs)
                    : ['seconds' => $present ? $this->scheduledDuration($session) : 0, 'known' => null !== $mark, 'joined' => null, 'left' => null];
                $finished = Carbon::parse($session->history_date . ' ' . ($session->gio_ket_thuc ?? '23:59:59'))->isPast();
                $platformLabel = match ($platform) {
                    MeetingPlatformConstants::ZOOM => 'Zoom',
                    MeetingPlatformConstants::BBB => 'BB',
                    default => null,
                };

                $rows[] = array_merge($metric, [
                    'date' => $session->history_date,
                    'start' => $session->gio_bat_dau ?? null,
                    'end' => $session->gio_ket_thuc ?? null,
                    'type' => $online ? 'Trực tuyến' : 'Trực tiếp',
                    'platform' => $platformLabel,
                    'basis' => $online ? 'Thực tế' : 'Theo lịch',
                    'missing_data' => $finished && !$metric['known'],
                    'duration_label' => $finished ? 'Chưa đủ dữ liệu' : 'Chưa diễn ra',
                    'status' => $mark->trang_thai ?? ($ambiguous ? 'Chưa xác định buổi' : ($finished ? 'Chưa có dữ liệu' : 'Chưa diễn ra')),
                ]);
            }

            $lessons = collect($curriculumSummaries[$id]['lessons'] ?? collect())
                ->reject(static fn ($lesson) => !empty($lesson->is_program_exam))
                ->unique(static fn ($lesson) => ($lesson->content_type ?? 'lesson') . ':' . (($lesson->source_id ?? 0) ?: ($lesson->baigiang_id ?? $lesson->id ?? 0)));
            $completedIds = $progressByClass->get($id, collect())->pluck('content_id')->map(static fn ($value) => (int)$value)->all();
            $items = [];
            $results = [];

            foreach ($lessons as $lesson) {
                $type = (string)($lesson->content_type ?? 'lesson');
                $source = (int)($lesson->source_id ?? $lesson->baigiang_id ?? $lesson->id ?? 0);

                if (empty($lesson->source_id) && preg_match('~/bai-tap/(\d+)~', (string)($lesson->content_url ?? ''), $matches)) {
                    $type = 'homework';
                    $source = (int)$matches[1];
                }
                $attempts = isset($records['results'][$type]) ? $records['results'][$type]->get($id, collect())
                    ->filter(static fn ($result) => (int)($result->bai_tap_id ?? $result->quiz_id ?? $result->exam_id ?? 0) === $source) : collect();
                $done = !empty($lesson->is_assessment_gate)
                    ? !empty($lesson->is_passed_gate)
                    : in_array((int)($lesson->id ?? $source), $completedIds, true);

                foreach ($attempts as $attempt) {
                    $submitted = 'homework' === $type || in_array($attempt->status ?? '', ['submitted', 'graded'], true);
                    $published = 'homework' !== $type || !empty($attempt->is_result_published);
                    $score = $published ? ($attempt->final_score ?? $attempt->diem ?? $attempt->score ?? null) : null;
                    $results[] = [
                        'title' => $lesson->title ?? 'Bài học',
                        'type' => $type,
                        'score' => $score,
                        'date' => $attempt->submitted_at ?? $attempt->ngay_nop ?? $attempt->created_at ?? null,
                        'status' => !$submitted ? 'Đang làm' : ($published ? 'Đã nộp' : 'Chờ công bố điểm'),
                    ];
                }

                $items[] = ['title' => $lesson->title ?? $lesson->ten ?? 'Bài học', 'type' => $type, 'done' => $done];
            }

            $enrollment->attended_sessions = $attended;
            $enrollment->total_sessions = max($classSessions->count(), (int)($enrollment->planned_sessions ?? 0));
            $enrollment->session_progress_percent = $enrollment->total_sessions ? round($attended / $enrollment->total_sessions * 100) : 0;
            $enrollment->learning_items = $items;
            $enrollment->learning_results = $results;
            $enrollment->session_details = $rows;
            $enrollment->completed_items = collect($items)->where('done', true)->count();
            $enrollment->total_items = count($items);
            $enrollment->content_percent = count($items) ? round($enrollment->completed_items / count($items) * 100) : 0;
            $configuredTotal = $enrollment->total_sessions + $enrollment->total_items;
            $enrollment->overall_progress_percent = $configuredTotal
                ? round(($attended + $enrollment->completed_items) / $configuredTotal * 100) : 0;
            $enrollment->participation_hours = round(collect($rows)->sum('seconds') / 3600, 2);
            $enrollment->incomplete_hours = collect($rows)->contains('missing_data', true);
            $enrollment->homework_total = collect($items)->where('type', 'homework')->count();
            $enrollment->homework_done = collect($items)->where('type', 'homework')->where('done', true)->count();

            return $enrollment;
        }, $enrollments);

        return collect($details)->sortBy(fn ($enrollment) => $this->classPriority($enrollment))->values()->all();
    }

    /**
     * Merge participation intervals without estimating unknown leave times.
     *
     * @param object $session
     * @param Collection $logs
     *
     * @return array
     */
    public function onlineDuration(object $session, Collection $logs): array
    {
        if (in_array($session->meeting_platform ?? '', [MeetingPlatformConstants::WEBRTC, MeetingPlatformConstants::JITSI], true)) {
            return ['seconds' => 0, 'known' => false, 'joined' => null, 'left' => null];
        }

        $scheduledEnd = !empty($session->gio_ket_thuc) ? Carbon::parse($session->history_date . ' ' . $session->gio_ket_thuc)->timestamp : null;
        $cap = !empty($session->actual_end_at) ? Carbon::parse($session->actual_end_at)->timestamp
            : ($scheduledEnd && $scheduledEnd <= time() ? $scheduledEnd : null);
        $known = $logs->isNotEmpty();
        $ranges = [];

        foreach ($logs as $log) {
            if (empty($log->joined_at) || (empty($log->left_at) && null === $cap)) {
                $known = false;
                continue;
            }

            $start = Carbon::parse($log->joined_at)->timestamp;
            $end = min(!empty($log->left_at) ? Carbon::parse($log->left_at)->timestamp : $cap, $cap ?? PHP_INT_MAX, time());

            if ($end > $start) {
                $ranges[] = [$start, $end];
            }
        }

        usort($ranges, static fn ($a, $b) => $a[0] <=> $b[0]);
        $merged = [];

        foreach ($ranges as [$start, $end]) {
            $last = count($merged) - 1;

            if ($last >= 0 && $start <= $merged[$last][1]) {
                $merged[$last][1] = max($end, $merged[$last][1]);
            } else {
                $merged[] = [$start, $end];
            }
        }

        return [
            'seconds' => array_sum(array_map(static fn ($range) => $range[1] - $range[0], $merged)),
            'known' => $known,
            'joined' => $merged ? date('H:i:s', $merged[0][0]) : null,
            'left' => $merged ? date('H:i:s', $merged[count($merged) - 1][1]) : null,
        ];
    }

    /**
     * Calculate the scheduled duration for an attended offline session.
     *
     * @param object $session
     *
     * @return int
     */
    private function scheduledDuration(object $session): int
    {
        if (empty($session->gio_bat_dau) || empty($session->gio_ket_thuc)) {
            return 0;
        }

        return max(0, Carbon::parse($session->history_date . ' ' . $session->gio_ket_thuc)->timestamp
            - Carbon::parse($session->history_date . ' ' . $session->gio_bat_dau)->timestamp);
    }

    /**
     * Put current classes before upcoming and completed classes.
     *
     * @param object $enrollment
     *
     * @return int
     */
    private function classPriority(object $enrollment): int
    {
        if (CenterClassAssignmentConstants::ENROLLMENT_STATUS_WITHDRAWN === (int)($enrollment->trang_thai ?? 0)) {
            return 3;
        }

        return match ((string)($enrollment->class_status ?? '')) {
            CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE,
            CenterClassAssignmentConstants::CLASS_STATUS_IN_PROGRESS,
            CenterClassAssignmentConstants::CLASS_STATUS_ACTIVE_LEGACY,
            'dang_day' => 0,
            CenterClassAssignmentConstants::CLASS_STATUS_UPCOMING,
            CenterClassLifecycleConstants::STATUS_DRAFT => 1,
            CenterClassAssignmentConstants::CLASS_STATUS_COMPLETED,
            CenterClassAssignmentConstants::CLASS_STATUS_COMPLETED_LEGACY,
            CenterClassAssignmentConstants::CLASS_STATUS_LOCKED => 2,
            default => 3,
        };
    }
}
