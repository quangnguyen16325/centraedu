<?php

namespace App\Services\Center;

use App\Constants\BbbConstants;
use App\Constants\ZoomMeetingConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterClassScheduleConstants;
use Illuminate\Http\Request;

class CenterClassLearningConfigService
{
    public function __construct(
        private readonly VideoDurationService $videoDurationService
    ) {
    }

    /**
     * Get training facility options for offline class setup.
     *
     * @return array
     */
    public function getTrainingFacilities(): array
    {
        return [
            ['id' => 'vku_main', 'ten' => 'Cơ sở chính - VKU'],
            ['id' => 'vku_quang_trung', 'ten' => 'Cơ sở Quang Trung'],
            ['id' => 'vku_branch', 'ten' => 'Cơ sở liên kết'],
        ];
    }

    /**
     * Get attendance rule options for offline classes.
     *
     * @return array
     */
    public function getAttendanceRuleOptions(): array
    {
        return [
            'qr' => 'Điểm danh QR tại lớp',
            'manual' => 'Giáo viên điểm danh thủ công',
            'strict' => 'Đúng giờ (cửa sổ thời gian)',
            'flexible' => 'Linh hoạt',
        ];
    }

    /**
     * Build learning configuration payload from request input.
     *
     * @param Request $request
     * @param int|null $classId
     *
     * @return array
     */
    public function buildFromRequest(Request $request, ?int $classId = null): array
    {
        $modes = $this->normalizeModes($request->input('loai_hinh_hoc', []));
        $lichHoc = $this->buildScheduleJson($request, $modes);

        if (in_array(CenterLearningModeConstants::VIDEO_MODE, $modes, true) && 'strict' === $request->input('vd_video_completion_mode', 'strict')) {
            $this->videoDurationService->validateConfiguration((array)$request->input('selected_programs', []), $classId);
        }

        return [
            'loai_hinh_hoc' => !empty($modes) ? json_encode($modes) : null,
            'lich_hoc' => !empty($lichHoc) ? json_encode($lichHoc) : null,
            'phong' => $this->resolveOfflineClassroomName($request, $modes),
            'cau_hinh_truc_tiep' => in_array(CenterLearningModeConstants::OFFLINE_MODE, $modes, true)
                ? json_encode($this->buildOfflineConfig($request))
                : null,
            'cau_hinh_truc_tuyen' => in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true)
                ? json_encode($this->buildOnlineConfig($request))
                : null,
            'cau_hinh_video' => in_array(CenterLearningModeConstants::VIDEO_MODE, $modes, true)
                ? json_encode($this->buildVideoConfig($request))
                : null,
        ];
    }

    /**
     * Resolve learning mode summary for API and views.
     *
     * @param object $class
     *
     * @return array
     */
    public function resolveLearningModes(object $class): array
    {
        $modes = $this->decodeModes($class->loai_hinh_hoc ?? null);
        $offline = $this->decodeConfig($class->cau_hinh_truc_tiep ?? null);
        $online = $this->decodeConfig($class->cau_hinh_truc_tuyen ?? null);
        $video = $this->decodeConfig($class->cau_hinh_video ?? null);

        return [
            'enabled_modes' => $modes,
            'offline' => [
                'enabled' => in_array(CenterLearningModeConstants::OFFLINE_MODE, $modes, true),
                'label' => 'Trực tiếp',
                'co_so' => $offline['co_so'] ?? null,
                'co_so_id' => $offline['co_so_id'] ?? null,
                'phong_hoc' => $offline['phong_hoc'] ?? ($class->phong ?? null),
                'quy_che_diem_danh' => $offline['quy_che_diem_danh'] ?? null,
                'quy_che_label' => $this->getAttendanceRuleOptions()[$offline['quy_che_diem_danh'] ?? ''] ?? null,
                'lich_thu_gio' => $offline['lich_thu_gio'] ?? [],
                'schedule_mode' => $offline['schedule_mode'] ?? CenterClassScheduleConstants::MODE_AUTOMATIC,
                'effective_date' => $offline['effective_date'] ?? ($class->ngay_bat_dau ?? null),
                'recurrence_weeks' => (int)($offline['recurrence_weeks'] ?? 1),
                'max_sessions' => (int)($offline['max_sessions'] ?? 0),
                'schedule_layout' => $offline['schedule_layout'] ?? CenterClassScheduleConstants::LAYOUT_RECURRING,
                'detailed_sessions' => $offline['detailed_sessions'] ?? [],
            ],
            'online' => [
                'enabled' => in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true),
                'label' => 'Trực tuyến',
                'lich_thu_gio' => $online['lich_thu_gio'] ?? [],
                'sv_vao_truoc' => $online['sv_vao_truoc'] ?? null,
                'sv_hoan_thanh' => $online['sv_hoan_thanh'] ?? null,
                'schedule_mode' => $online['schedule_mode'] ?? CenterClassScheduleConstants::MODE_AUTOMATIC,
                'effective_date' => $online['effective_date'] ?? ($class->ngay_bat_dau ?? null),
                'recurrence_weeks' => (int)($online['recurrence_weeks'] ?? 1),
                'max_sessions' => (int)($online['max_sessions'] ?? 0),
                'schedule_layout' => $online['schedule_layout'] ?? CenterClassScheduleConstants::LAYOUT_RECURRING,
                'detailed_sessions' => $online['detailed_sessions'] ?? [],
            ],
            'video' => [
                'enabled' => in_array(CenterLearningModeConstants::VIDEO_MODE, $modes, true),
                'label' => 'Video',
                'thoi_gian_hoc' => $video['thoi_gian_hoc'] ?? null,
                'phan_tram_hoan_thanh' => $video['phan_tram_hoan_thanh'] ?? null,
                'learning_flow' => $video['learning_flow'] ?? null,
            ],
        ];
    }

    /**
     * Normalize learning mode list.
     *
     * @param mixed $modes
     *
     * @return array
     */
    public function normalizeModes(mixed $modes): array
    {
        $items = is_array($modes) ? $modes : [];

        return array_values(array_unique(array_filter(
            $items,
            fn ($mode) => in_array($mode, CenterLearningModeConstants::ALLOWED_MODES, true)
        )));
    }

    /**
     * Decode learning modes from stored JSON.
     *
     * @param string|null $value
     *
     * @return array
     */
    private function decodeModes(?string $value): array
    {
        if (!$value) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $this->normalizeModes($decoded) : [];
    }

    /**
     * Decode JSON config safely.
     *
     * @param string|null $value
     *
     * @return array
     */
    private function decodeConfig(?string $value): array
    {
        if (!$value) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Build offline configuration JSON payload.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildOfflineConfig(Request $request): array
    {
        $facilityId = trim((string)$request->input('of_co_so_id', ''));
        $facilityName = trim((string)$request->input('of_co_so', ''));
        $scheduleLayout = $this->normalizeScheduleLayout($request->input('of_schedule_layout'));

        foreach ($this->getTrainingFacilities() as $facility) {
            if ($facilityId === $facility['id']) {
                $facilityName = $facility['ten'];
                break;
            }
        }

        return [
            'co_so_id' => $facilityId ?: null,
            'co_so' => $facilityName ?: null,
            'phong_hoc' => trim((string)$request->input('of_phong_hoc', '')) ?: null,
            'quy_che_diem_danh' => $request->input('of_quy_che_diem_danh', 'strict'),
            'lich_thu' => $request->input('of_lich_thu', []),
            'lich_thu_gio' => $this->buildConfigScheduleSlots(
                $request->input('of_lich_thu', []),
                $request->input('of_lich_thu_gio', []),
                $request->input('of_extra_slots', [])
            ),
            'schedule_mode' => $request->input('of_schedule_mode', CenterClassScheduleConstants::MODE_AUTOMATIC),
            'effective_date' => $request->input('of_effective_date') ?: $request->input('ngay_bat_dau'),
            'recurrence_weeks' => (int)$request->input('of_recurrence_weeks', 1),
            'max_sessions' => (int)$request->input('of_max_sessions', 0),
            'schedule_layout' => $scheduleLayout,
            'detailed_sessions' => in_array($scheduleLayout, [
                CenterClassScheduleConstants::LAYOUT_DETAILED,
                CenterClassScheduleConstants::LAYOUT_CYCLE,
            ], true)
                ? $this->normalizeDetailedSessions($request->input('of_detailed_sessions', []))
                : [],
            'sv_vao_truoc' => (int)$request->input('of_sv_vao_truoc', 10),
            'sv_hoan_thanh' => (int)$request->input('of_sv_hoan_thanh', 30),
            'gv_vao_truoc' => (int)$request->input('of_gv_vao_truoc', 15),
            'gv_hoan_thanh' => (int)$request->input('of_gv_hoan_thanh', 30),
        ];
    }

    /**
     * Build online configuration JSON payload.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildOnlineConfig(Request $request): array
    {
        $scheduleLayout = $this->normalizeScheduleLayout($request->input('tt_schedule_layout'));

        return [
            'lich_thu' => $request->input('tt_lich_thu', []),
            'lich_thu_gio' => $this->buildConfigScheduleSlots(
                $request->input('tt_lich_thu', []),
                $request->input('tt_lich_thu_gio', []),
                $request->input('tt_extra_slots', [])
            ),
            'schedule_mode' => $request->input('tt_schedule_mode', CenterClassScheduleConstants::MODE_AUTOMATIC),
            'effective_date' => $request->input('tt_effective_date') ?: $request->input('ngay_bat_dau'),
            'recurrence_weeks' => (int)$request->input('tt_recurrence_weeks', 1),
            'max_sessions' => (int)$request->input('tt_max_sessions', 0),
            'schedule_layout' => $scheduleLayout,
            'detailed_sessions' => in_array($scheduleLayout, [
                CenterClassScheduleConstants::LAYOUT_DETAILED,
                CenterClassScheduleConstants::LAYOUT_CYCLE,
            ], true)
                ? $this->normalizeDetailedSessions($request->input('tt_detailed_sessions', []))
                : [],
            'sv_vao_truoc' => (int)$request->input('tt_sv_vao_truoc', 10),
            'sv_hoan_thanh' => (int)$request->input('tt_sv_hoan_thanh', 30),
            'gv_vao_truoc' => (int)$request->input('tt_gv_vao_truoc', 15),
            'gv_hoan_thanh' => (int)$request->input('tt_gv_hoan_thanh', 30),
            ZoomMeetingConstants::CONFIG_PUBLIC_ACCESS => MeetingPlatformConstants::ZOOM === $request->input('room_type')
                && $request->boolean('tt_zoom_public'),
            BbbConstants::CONFIG_TEACHER_CAN_STOP_RECORDING => $request->boolean('tt_gv_dung_ghi_hinh'),
            BbbConstants::CONFIG_PUBLIC_ENABLED => MeetingPlatformConstants::BBB === $request->input('room_type')
                && $request->boolean('tt_bbb_public'),
            BbbConstants::CONFIG_GUEST_POLICY => $request->input('tt_bbb_guest_policy', BbbConstants::GUEST_POLICY_ACCEPT),
            BbbConstants::CONFIG_GUEST_LIMIT => $request->integer('tt_bbb_guest_limit', BbbConstants::DEFAULT_GUEST_LIMIT),
        ];
    }

    /**
     * Build video configuration JSON payload.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildVideoConfig(Request $request): array
    {
        return [
            'thoi_gian_hoc' => $request->input(
                'vd_thoi_gian_hoc',
                CenterLearningModeConstants::VIDEO_TIME_SCHEDULED
            ),
            'phan_tram_hoan_thanh' => (int)$request->input('vd_phan_tram_hoan_thanh', 80),
            'lich_mo' => $request->input(
                'vd_lich_mo',
                CenterLearningModeConstants::VIDEO_OPEN_ALWAYS
            ),
            'completion_rules_enabled' => true,
            'learning_flow' => $request->input('vd_learning_flow', 'free_flow'),
            'video_completion_mode' => $request->input('vd_video_completion_mode', 'strict'),
            'hoc_ngay_le' => (bool)$request->input('vd_hoc_ngay_le', 1),
        ];
    }

    /**
     * Build merged class schedule JSON from enabled learning modes.
     *
     * @param Request $request
     * @param array $modes
     *
     * @return array
     */
    private function buildScheduleJson(Request $request, array $modes): array
    {
        $slots = [];

        if (in_array(CenterLearningModeConstants::OFFLINE_MODE, $modes, true)) {
            if (in_array($this->normalizeScheduleLayout($request->input('of_schedule_layout')), [
                CenterClassScheduleConstants::LAYOUT_DETAILED,
                CenterClassScheduleConstants::LAYOUT_CYCLE,
            ], true)) {
                $slots = array_merge(
                    $slots,
                    $this->buildLegacySlotsFromDetailedSessions(
                        $this->normalizeDetailedSessions($request->input('of_detailed_sessions', []))
                    )
                );
            } else {
                $slots = array_merge($slots, $this->buildScheduleSlots(
                    $request->input('of_lich_thu', []),
                    $request->input('of_lich_thu_gio', []),
                    $request->input('of_extra_slots', [])
                ));
            }
        }

        if (in_array(CenterLearningModeConstants::ONLINE_MODE, $modes, true)) {
            if (in_array($this->normalizeScheduleLayout($request->input('tt_schedule_layout')), [
                CenterClassScheduleConstants::LAYOUT_DETAILED,
                CenterClassScheduleConstants::LAYOUT_CYCLE,
            ], true)) {
                $slots = array_merge(
                    $slots,
                    $this->buildLegacySlotsFromDetailedSessions(
                        $this->normalizeDetailedSessions($request->input('tt_detailed_sessions', []))
                    )
                );
            } else {
                $slots = array_merge($slots, $this->buildScheduleSlots(
                    $request->input('tt_lich_thu', []),
                    $request->input('tt_lich_thu_gio', []),
                    $request->input('tt_extra_slots', [])
                ));
            }
        }

        if (!empty($slots)) {
            return $this->uniqueScheduleSlots($slots);
        }

        return $this->buildLegacyScheduleJson($request);
    }

    /**
     * Build config schedule slots with bat_dau/ket_thuc keys.
     *
     * @param array $days
     * @param array $timeMap
     * @param array $extraSlots
     *
     * @return array
     */
    private function buildConfigScheduleSlots(array $days, array $timeMap, array $extraSlots = []): array
    {
        $slots = [];

        foreach ($days as $day) {
            $slots[] = [
                'thu' => $day,
                'bat_dau' => $timeMap[$day]['bat_dau'] ?? '08:00',
                'ket_thuc' => $timeMap[$day]['ket_thuc'] ?? '10:00',
            ];
        }

        foreach ($this->normalizeExtraSlots($extraSlots) as $slot) {
            $slots[] = [
                'thu' => $slot['thu'],
                'bat_dau' => $slot['bat_dau'],
                'ket_thuc' => $slot['ket_thuc'],
            ];
        }

        return $this->uniqueConfigScheduleSlots($slots);
    }

    /**
     * Build schedule slots from weekday and time map.
     *
     * @param array $days
     * @param array $timeMap
     * @param array $extraSlots
     *
     * @return array
     */
    private function buildScheduleSlots(array $days, array $timeMap, array $extraSlots = []): array
    {
        $slots = [];

        foreach ($days as $day) {
            $slots[] = [
                'thu' => $day,
                'gio_bat_dau' => $timeMap[$day]['bat_dau'] ?? '08:00',
                'gio_ket_thuc' => $timeMap[$day]['ket_thuc'] ?? '10:00',
            ];
        }

        foreach ($this->normalizeExtraSlots($extraSlots) as $slot) {
            $slots[] = [
                'thu' => $slot['thu'],
                'gio_bat_dau' => $slot['bat_dau'],
                'gio_ket_thuc' => $slot['ket_thuc'],
            ];
        }

        return $slots;
    }

    /**
     * Normalize additional same-day schedule slots.
     *
     * @param array $slots
     *
     * @return array
     */
    private function normalizeExtraSlots(array $slots): array
    {
        return array_values(array_filter($slots, function (mixed $slot): bool {
            return is_array($slot)
                && isset(CenterLearningModeConstants::WEEKDAY_ISO_MAP[$slot['thu'] ?? ''])
                && !empty($slot['bat_dau'])
                && !empty($slot['ket_thuc']);
        }));
    }

    /**
     * Deduplicate stored configuration slots.
     *
     * @param array $slots
     *
     * @return array
     */
    private function uniqueConfigScheduleSlots(array $slots): array
    {
        $unique = [];

        foreach ($slots as $slot) {
            $key = $slot['thu'] . '|' . $slot['bat_dau'] . '|' . $slot['ket_thuc'];
            $unique[$key] = $slot;
        }

        return array_values($unique);
    }

    /**
     * Build schedule from legacy hidden lich fields.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildLegacyScheduleJson(Request $request): array
    {
        $lichHoc = [];
        $thuArr = $request->input('lich_thu', []);
        $batDauArr = $request->input('lich_bat_dau', []);
        $ketThucArr = $request->input('lich_ket_thuc', []);

        foreach ($thuArr as $index => $thu) {
            if (!empty($thu)) {
                $lichHoc[] = [
                    'thu' => $thu,
                    'gio_bat_dau' => $batDauArr[$index] ?? '08:00',
                    'gio_ket_thuc' => $ketThucArr[$index] ?? '10:00',
                ];
            }
        }

        return $lichHoc;
    }

    /**
     * Deduplicate schedule slots by weekday and start time.
     *
     * @param array $slots
     *
     * @return array
     */
    private function uniqueScheduleSlots(array $slots): array
    {
        $unique = [];

        foreach ($slots as $slot) {
            $key = ($slot['thu'] ?? '') . '|' . ($slot['gio_bat_dau'] ?? '') . '|' . ($slot['gio_ket_thuc'] ?? '');
            $unique[$key] = $slot;
        }

        return array_values($unique);
    }

    /**
     * Normalize a schedule layout.
     *
     * @param mixed $layout
     *
     * @return string
     */
    private function normalizeScheduleLayout(mixed $layout): string
    {
        return in_array($layout, CenterClassScheduleConstants::ALLOWED_LAYOUTS, true)
            ? $layout
            : CenterClassScheduleConstants::LAYOUT_RECURRING;
    }

    /**
     * Normalize detailed sessions.
     *
     * @param mixed $sessions
     *
     * @return array
     */
    private function normalizeDetailedSessions(mixed $sessions): array
    {
        if (!is_array($sessions)) {
            return [];
        }

        $normalized = [];

        foreach ($sessions as $session) {
            if (!is_array($session)) {
                continue;
            }

            $date = trim((string)($session['date'] ?? ''));
            $startTime = substr(trim((string)($session['bat_dau'] ?? '')), 0, 5);
            $endTime = substr(trim((string)($session['ket_thuc'] ?? '')), 0, 5);

            if ('' === $date || '' === $startTime || '' === $endTime) {
                continue;
            }

            $key = $date . '|' . $startTime . '|' . $endTime;
            $normalized[$key] = [
                'date' => $date,
                'bat_dau' => $startTime,
                'ket_thuc' => $endTime,
            ];
        }

        ksort($normalized);

        return array_values($normalized);
    }

    /**
     * Build legacy weekday slots from detailed sessions.
     *
     * @param array $sessions
     *
     * @return array
     */
    private function buildLegacySlotsFromDetailedSessions(array $sessions): array
    {
        $weekdayKeys = array_flip(CenterLearningModeConstants::WEEKDAY_ISO_MAP);
        $slots = [];

        foreach ($sessions as $session) {
            $timestamp = strtotime($session['date']);
            $weekday = false === $timestamp ? null : ($weekdayKeys[(int)date('N', $timestamp)] ?? null);

            if (null === $weekday) {
                continue;
            }

            $slots[] = [
                'thu' => $weekday,
                'gio_bat_dau' => $session['bat_dau'],
                'gio_ket_thuc' => $session['ket_thuc'],
            ];
        }

        return $slots;
    }

    /**
     * Resolve the legacy classroom name from offline learning configuration.
     *
     * @param Request $request
     * @param array $modes
     *
     * @return string|null
     */
    private function resolveOfflineClassroomName(Request $request, array $modes): ?string
    {
        if (!in_array(CenterLearningModeConstants::OFFLINE_MODE, $modes, true)) {
            return null;
        }

        $classroomName = trim((string)$request->input('of_phong_hoc', ''));

        return '' === $classroomName ? null : $classroomName;
    }
}
