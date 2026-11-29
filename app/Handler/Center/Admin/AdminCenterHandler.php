<?php

namespace App\Handler\Center\Admin;

use App\Constants\CenterUserRoleConstants;
use App\Constants\CenterTimetableConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\ZoomAccountTypeConstants;
use App\Constants\ZoomRecordingModeConstants;
use App\Handler\Center\DashboardClassBreakdownHandler;
use App\Handler\Center\DashboardProgramBreakdownHandler;
use App\Handler\Center\DashboardRevenueHandler;
use App\Repository\Center\AdminCenterRepository;
use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\CenterZoomMeetingRepository;
use App\Repository\Center\ZoomAccountRepository;
use App\Services\MeetingAccessService;
use App\Services\ZoomService;
use App\Validators\Request\CenterZoomAccountValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AdminCenterHandler
{
    public function __construct(
        private readonly ZoomService $zoomService,
        private readonly CenterZoomMeetingRepository $zoomMeetingRepository,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly AdminCenterRepository $repository,
        private readonly CenterMentorAssignmentRepository $mentorRepository,
        private readonly DashboardProgramBreakdownHandler $programBreakdownHandler,
        private readonly DashboardClassBreakdownHandler $classBreakdownHandler,
        private readonly DashboardRevenueHandler $revenueHandler,
        private readonly CenterZoomAccountValidator $zoomAccountValidator
    ) {
    }

    /**
     * Get dashboard statistics.
     *
     * @return array
     */
    public function getDashboardStats(): array
    {
        $stats = $this->repository->getDashboardCounts();
        $programBreakdown = $this->programBreakdownHandler->resolve();
        $stats['programs'] = $programBreakdown['total'];
        $stats['program_breakdown'] = $programBreakdown;
        $classBreakdown = $this->classBreakdownHandler->resolve();
        $stats['classes'] = $classBreakdown['total'];
        $stats['class_breakdown'] = $classBreakdown;
        $stats['revenue'] = $this->revenueHandler->resolve();

        return $stats;
    }

    /**
     * Get recent activity across modules.
     *
     * @return Collection
     */
    public function getRecentActivity(): Collection
    {
        $activity = collect();
        $activity = $activity->merge($this->repository->getRecentCourses(3)->map(fn ($r) => tap($r, fn ($r) => [$r->label = "Khóa học: {$r->ten}", $r->color = '#2563eb', $r->time = Carbon::parse($r->created_at)->diffForHumans()])));
        $activity = $activity->merge($this->repository->getRecentLateEntries(3)->map(fn ($r) => tap($r, fn ($r) => [$r->label = strtoupper($r->doi_tuong) . " muộn: {$r->email_or_masv} (+{$r->muon_phut}p)", $r->color = '#ef4444', $r->time = Carbon::parse($r->created_at)->diffForHumans()])));
        $activity = $activity->merge($this->repository->getRecentLeaveRequests(3)->map(fn ($r) => tap($r, fn ($r) => [$r->label = "Đơn nghỉ: {$r->masv} ({$r->trang_thai})", $r->color = '#14b8a6', $r->time = Carbon::parse($r->created_at)->diffForHumans()])));
        $activity = $activity->merge($this->repository->getRecentLectures(3)->map(fn ($r) => tap($r, fn ($r) => [$r->label = "Bài giảng: {$r->ten}", $r->color = '#8b5cf6', $r->time = Carbon::parse($r->created_at)->diffForHumans()])));

        return $activity->sortByDesc('created_at')->take(8)->values();
    }

    /**
     * Get report summary statistics.
     *
     * @return array
     */
    public function getReportSummary(): array
    {
        $rp = $this->repository->getReportSummaryCounts();
        $rp['bg_total'] = $rp['bg_video'] + $rp['bg_audio'] + $rp['bg_scorm'] + $rp['bg_xapi'];

        $reviews = $this->repository->getReviews();
        $rp['total_reviews'] = $reviews->count();
        $rp['avg_rating'] = $rp['total_reviews'] > 0 ? number_format($reviews->avg('diem_so'), 1) : '—';

        for ($i = 1; $i <= 5; $i++) {
            $rp['rating_' . $i] = $reviews->where('diem_so', $i)->count();
        }

        return $rp;
    }

    /**
     * Get FAQ index data.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return array
     */
    public function getFaqIndexData(array $filters = [], int $perPage = 10): array
    {
        $programs = $this->repository->getActivePrograms();
        $programSelectOptions = $programs
            ->map(static fn (object $program): array => [
                'value' => (string)$program->id,
                'label' => $program->ten,
                'title' => $program->ten,
            ])
            ->all();

        return [
            'faqs' => $this->repository->getFaqsPaginated($filters, $perPage),
            'programs' => $programs,
            'stats' => $this->repository->getFaqSummaryStats(),
            'filters' => $filters,
            'perPage' => $perPage,
            'programSelectOptions' => $programSelectOptions,
        ];
    }

    /**
     * Store a new FAQ.
     *
     * @param Request $request
     *
     * @return void
     */
    public function storeFaq(Request $request): void
    {
        $this->repository->insertFaq([
            'cau_hoi' => $request->input('cau_hoi'),
            'tra_loi' => $request->input('tra_loi'),
            'program_id' => $request->input('program_id') ?: null,
            'thu_tu' => $request->input('thu_tu') ?? 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete an FAQ by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function destroyFaq(int $id): void
    {
        $this->repository->deleteFaq($id);
    }

    /**
     * Update an FAQ.
     *
     * @param Request $request
     * @param int $id
     *
     * @return void
     */
    public function updateFaq(Request $request, int $id): void
    {
        $this->repository->updateFaq($id, [
            'cau_hoi' => $request->input('cau_hoi'),
            'tra_loi' => $request->input('tra_loi'),
            'program_id' => $request->input('program_id') ?: null,
            'thu_tu' => $request->input('thu_tu') ?? 0,
            'updated_at' => now(),
        ]);
    }

    /**
     * Search students by keyword.
     *
     * @param string $q
     * @param int $limit
     *
     * @return array
     */
    public function searchStudents(string $q, int $limit = 20): array
    {
        $assignedMasvs = null;

        if (CenterUserRoleConstants::ROLE_COVAN === session('center_user_role')) {
            $assignedMasvs = $this->mentorRepository->getAssignedStudentIds((string)session('email', ''));
        }

        $rows = $this->repository->searchStudents($q, $limit, $assignedMasvs);

        return $rows->map(fn ($sv) => [
            'id' => $sv->masv,
            'text' => $sv->masv . ' — ' . trim((string)$sv->hodem . ' ' . (string)$sv->ten),
            'masv' => $sv->masv,
            'hodem' => $sv->hodem,
            'ten' => $sv->ten,
            'email' => $sv->email,
        ])->toArray();
    }

    /**
     * Store or update a Zoom account.
     *
     * @param Request $request
     *
     * @return string
     */
    public function storeZoomAccount(Request $request): string
    {
        $validated = $this->zoomAccountValidator->validateStore($request);
        $existingAccount = !empty($validated['id'])
            ? $this->zoomAccountRepository->find((int)$validated['id'])
            : null;
        $data = [
            'ten' => $validated['ten'],
            'email' => $validated['email'] ?? null,
            'account_id' => $validated['account_id'],
            'client_id' => $validated['client_id'],
            'recording_mode' => $validated['recording_mode'],
            'is_active' => $request->boolean('is_active'),
            'updated_at' => now(),
        ];

        if (!$existingAccount
            || $existingAccount->email !== ($validated['email'] ?? null)
            || $existingAccount->account_id !== $validated['account_id']
            || $existingAccount->client_id !== $validated['client_id']
            || !empty($validated['client_secret'])) {
            $data['zoom_user_id'] = null;
            $data['user_type'] = null;
            $data['license_checked_at'] = null;
        }

        if (!empty($validated['client_secret'])) {
            $data['client_secret'] = $validated['client_secret'];
        }

        if (!empty($validated['id'])) {
            $this->zoomAccountRepository->update((int)$validated['id'], $data);
        } else {
            $data['client_secret'] = $validated['client_secret'];
            $this->zoomAccountRepository->insertGetId(array_merge($data, [
                'created_at' => now(),
            ]));
        }

        $message = !empty($validated['id']) ? 'Đã cập nhật' : 'Đã thêm tài khoản Zoom';

        return $message . '. Lưu ý: tài khoản Zoom cần đặt Authentication Option mặc định là "Signed in to account associated with invited email".';
    }

    /**
     * Toggle a Zoom account active state.
     *
     * @param int $accountId
     *
     * @return string
     */
    public function toggleZoomAccount(int $accountId): string
    {
        $updated = $this->zoomAccountRepository->toggleActive($accountId);

        return $updated ? 'Đã thay đổi trạng thái' : 'Tài khoản Zoom không tồn tại';
    }

    /**
     * Delete a Zoom account.
     *
     * @param int $accountId
     *
     * @return string
     */
    public function deleteZoomAccount(int $accountId): string
    {
        $deleted = $this->zoomAccountRepository->delete($accountId);

        return $deleted ? 'Đã xóa tài khoản' : 'Tài khoản Zoom không tồn tại';
    }

    /**
     * Get Zoom account management view data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getZoomAccountIndexData(Request $request): array
    {
        $filters = $this->normalizeZoomAccountFilters($request);
        $accounts = $this->zoomAccountRepository->paginateForManagement($filters, 10);
        $meetingCounts = $this->zoomAccountRepository->getFutureMeetingCounts(now()->format('Y-m-d'));

        $this->prepareZoomAccountRows($accounts, $meetingCounts);
        $stats = $this->zoomAccountRepository->getManagementStats();

        return [
            'accounts' => $accounts,
            'zoomAccountsPayload' => $this->buildZoomAccountsPayload($accounts),
            'recordingModeSelectOptions' => $this->buildZoomRecordingModeSelectOptions(),
            'statusSelectOptions' => [
                ['value' => 'active', 'label' => 'Đang bật'],
                ['value' => 'inactive', 'label' => 'Tạm tắt'],
            ],
            'statsData' => [
                'total' => (int)($stats->total ?? 0),
                'active' => (int)($stats->active ?? 0),
                'inactive' => (int)($stats->inactive ?? 0),
                'meetings' => (int)$meetingCounts->sum('meeting_count'),
            ],
            'filters' => $filters,
        ];
    }

    /**
     * Generate Zoom link for online session.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function generateZoomMeeting(int $sessionId): array
    {
        $session = $this->zoomMeetingRepository->findSessionWithClass($sessionId);

        if (!$session) {
            return ['success' => false, 'message' => 'Buổi học không tồn tại'];
        }

        if (!empty($session->meeting_url)) {
            return ['success' => true, 'message' => 'Đã có link Zoom cho buổi học này'];
        }

        $created = $this->zoomService->generateLinkForSession($session);

        return [
            'success' => $created,
            'message' => $created ? 'Đã tạo Zoom link cho buổi học' : 'Lỗi tạo Zoom meeting',
        ];
    }

    /**
     * Test one Zoom account connection.
     *
     * @param int $accountId
     *
     * @return array
     */
    public function testZoomAccount(int $accountId): array
    {
        $account = $this->zoomAccountRepository->find($accountId);

        if (!$account) {
            return ['success' => false, 'error' => 'Không tìm thấy tài khoản Zoom.'];
        }

        $result = $this->zoomService->testConnection($account);

        if (!$result['success']) {
            return $result;
        }

        $updated = $this->zoomAccountRepository->updateLicenseMetadataIfCurrent($accountId, $account, [
            'zoom_user_id' => $result['zoom_user_id'],
            'user_type' => $result['user_type'],
            'license_checked_at' => now(),
            'updated_at' => now(),
        ]);

        if (!$updated) {
            return [
                'success' => false,
                'error' => 'Tài khoản Zoom vừa được chỉnh sửa. Vui lòng kiểm tra lại để cập nhật đúng giấy phép.',
            ];
        }

        return $result;
    }

    /**
     * Get consolidated timetable data for all center classes.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getConsolidatedTimetable(Request $request): array
    {
        $weekParam = $request->input('week');
        $weekStart = $weekParam ? Carbon::parse($weekParam)->startOfWeek(Carbon::MONDAY) : now()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);
        $prevWeek = $weekStart->copy()->subWeek()->format('Y-m-d');
        $nextWeek = $weekStart->copy()->addWeek()->format('Y-m-d');
        $viewMode = $request->input('mode', 'week');

        $selectedDate = $request->input('date');

        if (empty($selectedDate) || !Carbon::parse($selectedDate)->between($weekStart, $weekEnd)) {
            $selectedDate = now()->between($weekStart, $weekEnd) ? now()->format('Y-m-d') : $weekStart->format('Y-m-d');
        }

        $startStr = $weekStart->format('Y-m-d');
        $endStr = $weekEnd->format('Y-m-d');

        $onlineSessions = $this->repository->getOnlineSessionsBetween($startStr, $endStr);

        $offlineSessions = $this->repository->getOfflineSessionsBetween($startStr, $endStr);

        $sessions = collect();

        foreach ($onlineSessions as $s) {
            $s->learning_mode = 'online';
            $s->phong_hoc = 'Online';
            $s->room_type = $s->cfg_room_type ?? $s->meeting_platform ?? 'external';
            $s->join_url = $s->meeting_url || MeetingPlatformConstants::BBB === $s->room_type
                ? route('center.meet', ['sessionId' => $s->id], false)
                : null;

            $pInfo = MeetingAccessService::getPlatformInfo($s->room_type);
            $s->platform_label = $pInfo['label'];
            $s->platform_icon = $pInfo['icon'];
            $s->platform_color = $pInfo['color'];
            $s->platform_bg = $pInfo['bg'];

            $sessions->push($s);
        }

        foreach ($offlineSessions as $s) {
            $s->learning_mode = 'offline';
            $s->phong_hoc = $s->phong_hoc ?: ($s->phong ?: 'Phòng học');
            $s->room_type = 'offline';
            $s->join_url = null;

            $s->platform_label = 'Trực tiếp';
            $s->platform_icon = 'fa-building';
            $s->platform_color = '#475569';
            $s->platform_bg = '#f1f5f9';

            $sessions->push($s);
        }

        $gvIds = [];

        foreach ($sessions as $s) {
            $ids = !empty($s->gv_chinh_json) ? json_decode($s->gv_chinh_json, true) : ($s->id_gv ? [$s->id_gv] : []);

            if (is_array($ids)) {
                foreach ($ids as $id) {
                    $gvIds[] = (int)$id;
                }
            }
        }
        $gvIds = array_filter(array_unique($gvIds));
        $gvMap = [];

        if (!empty($gvIds)) {
            $gvMap = $this->repository->getTeachersByIds($gvIds);
        }

        foreach ($sessions as $s) {
            $ids = !empty($s->gv_chinh_json) ? json_decode($s->gv_chinh_json, true) : ($s->id_gv ? [$s->id_gv] : []);
            $names = [];

            if (is_array($ids)) {
                foreach ($ids as $id) {
                    if (isset($gvMap[$id])) {
                        $code = trim((string)($gvMap[$id]->ma_gv ?? ''));
                        $fullName = trim($gvMap[$id]->hodem . ' ' . $gvMap[$id]->ten);
                        $names[] = '' !== $code ? trim(preg_replace('/\s+/', ' ', $code . ' ' . $fullName)) : $fullName;
                    }
                }
            }
            $s->gv_name = !empty($names) ? implode(', ', $names) : '—';
        }

        $sessions = $sessions->sort(function ($first, $second) {
            $dateCompare = strcmp((string)$first->ngay, (string)$second->ngay);

            if (0 !== $dateCompare) {
                return $dateCompare;
            }

            return strcmp((string)$first->gio_bat_dau, (string)$second->gio_bat_dau);
        })->values();

        $totalSessionsWeek = $sessions->count();
        $totalClassesWeek = $sessions->unique('center_lhp_id')->count();
        $totalTodaySessions = $sessions->where('ngay', Carbon::today()->toDateString())->count();

        $weekSessions = [];
        $colorMap = [];
        $colorIdx = 0;

        foreach ($sessions as $s) {
            $dow = Carbon::parse($s->ngay)->dayOfWeekIso;
            $weekSessions[$dow][] = $s;

            if (!isset($colorMap[$s->center_lhp_id])) {
                $colorMap[$s->center_lhp_id] = 'bg' . ($colorIdx % 10);
                $colorIdx++;
            }
        }

        $timeSlots = CenterTimetableConstants::HOURLY_TIME_SLOTS;

        return [
            'sessions' => $sessions,
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'prevWeek' => $prevWeek,
            'nextWeek' => $nextWeek,
            'viewMode' => $viewMode,
            'selectedDate' => $selectedDate,
            'totalSessionsWeek' => $totalSessionsWeek,
            'totalClassesWeek' => $totalClassesWeek,
            'totalTodaySessions' => $totalTodaySessions,
            'weekSessions' => $weekSessions,
            'colorMap' => $colorMap,
            'dayNames' => CenterTimetableConstants::DAY_CODES,
            'weekDays' => $this->buildWeekDays($weekStart),
            'weekRows' => $this->buildWeekRows($timeSlots, $weekSessions),
            'dailySchedule' => $this->buildDailySchedule($sessions, $selectedDate),
            'timeSlots' => $timeSlots,
        ];
    }

    /**
     * Update session teaching content.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateSessionContent(int $id, array $data): bool
    {
        return $this->repository->updateSessionContent($id, $data);
    }

    /**
     * Get active subjects list for admin API.
     *
     * @return Collection
     */
    public function getActiveSubjects(): Collection
    {
        return $this->repository->getActiveSubjects();
    }

    /**
     * Get inline preview metadata for a program builder content item.
     *
     * @param string $type
     * @param int $id
     *
     * @return array|null
     */
    public function getContentPreview(string $type, int $id): ?array
    {
        return match ($type) {
            'exam' => $this->previewExam($id),
            'center_exam' => $this->previewCenterExam($id),
            'video', 'audio', 'scorm', 'xapi' => $this->previewBaigiang($id, $type),
            'doc' => $this->previewDoc($id),
            'hw' => $this->previewHw($id),
            default => null,
        };
    }

    /**
     * Quick-create a student record with duplicate checks.
     *
     * @param array $data
     *
     * @return array
     */
    public function quickCreateStudent(array $data): array
    {
        if ($this->repository->studentMasvExists((string)$data['masv'])) {
            return ['success' => false, 'status' => 422, 'error' => 'Mã sinh viên đã tồn tại'];
        }

        if ($this->repository->studentEmailExists((string)$data['email'])) {
            return ['success' => false, 'status' => 422, 'error' => 'Email sinh viên đã tồn tại'];
        }

        $sv = $this->repository->insertQuickStudent([
            'masv' => $data['masv'],
            'hodem' => $data['hodem'],
            'ten' => $data['ten'],
            'email' => $data['email'],
            'dienthoai' => $data['phone'] ?? null,
        ]);

        return [
            'success' => true,
            'status' => 200,
            'payload' => [
                'success' => true,
                'id' => $sv->masv,
                'label' => $sv->masv . ' - ' . $sv->hodem . ' ' . $sv->ten,
            ],
        ];
    }

    /**
     * Get all recorded sessions.
     *
     * @return Collection
     */
    public function getRecordings(): Collection
    {
        return $this->repository->getAllRecordings();
    }

    /**
     * Find one recording by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findRecording(int $id): ?object
    {
        return $this->repository->findRecordingById($id);
    }

    /**
     * Prepare Zoom account rows for the management view.
     *
     * @param LengthAwarePaginator $accounts
     * @param Collection $meetingCounts
     *
     * @return void
     */
    private function prepareZoomAccountRows(LengthAwarePaginator $accounts, Collection $meetingCounts): void
    {
        foreach ($accounts->getCollection() as $account) {
            $userType = null === $account->user_type ? null : (int)$account->user_type;
            $account->meeting_count = (int)($meetingCounts[$account->id]->meeting_count ?? 0);
            $account->account_id_short = Str::limit((string)$account->account_id, 18);
            $account->client_id_short = Str::limit((string)$account->client_id, 16);
            $account->recording_mode_label = ZoomRecordingModeConstants::LABELS[
                $account->recording_mode ?? ZoomRecordingModeConstants::DEFAULT
            ] ?? ZoomRecordingModeConstants::LABELS[ZoomRecordingModeConstants::DEFAULT];
            $account->user_type_label = null === $userType
                ? 'Chưa xác định'
                : (ZoomAccountTypeConstants::LABELS[$userType] ?? 'Chưa xác định');
            $account->user_type_class = match ($userType) {
                ZoomAccountTypeConstants::LICENSED => 'is-licensed',
                ZoomAccountTypeConstants::BASIC => 'is-basic',
                ZoomAccountTypeConstants::UNASSIGNED, ZoomAccountTypeConstants::NONE => 'is-unassigned',
                default => 'is-unknown',
            };
            $account->license_checked_label = $account->license_checked_at
                ? Carbon::parse($account->license_checked_at)->format('d/m/Y H:i')
                : 'Chưa kiểm tra';
        }
    }

    /**
     * Build the client-side Zoom account payload.
     *
     * @param LengthAwarePaginator $accounts
     *
     * @return array
     */
    private function buildZoomAccountsPayload(LengthAwarePaginator $accounts): array
    {
        return $accounts->getCollection()->mapWithKeys(function ($account) {
            return [
                $account->id => [
                    'id' => $account->id,
                    'ten' => $account->ten,
                    'email' => $account->email,
                    'account_id' => $account->account_id,
                    'client_id' => $account->client_id,
                    'recording_mode' => $account->recording_mode,
                    'is_active' => (bool)$account->is_active,
                ],
            ];
        })->all();
    }

    /**
     * Normalize Zoom account management filters.
     *
     * @param Request $request
     *
     * @return array
     */
    private function normalizeZoomAccountFilters(Request $request): array
    {
        $status = trim((string)$request->input('status'));
        $recordingMode = trim((string)$request->input('recording_mode'));

        return [
            'search' => trim((string)$request->input('search')) ?: null,
            'status' => in_array($status, ['active', 'inactive'], true) ? $status : null,
            'is_active' => 'active' === $status ? true : ('inactive' === $status ? false : null),
            'recording_mode' => in_array($recordingMode, ZoomRecordingModeConstants::VALUES, true)
                ? $recordingMode
                : null,
        ];
    }

    /**
     * Build Zoom recording mode select options.
     *
     * @return array
     */
    private function buildZoomRecordingModeSelectOptions(): array
    {
        $options = [];

        foreach (ZoomRecordingModeConstants::LABELS as $value => $label) {
            $options[] = ['value' => $value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Build day metadata for the weekly timetable.
     *
     * @param Carbon $weekStart
     *
     * @return array
     */
    private function buildWeekDays(Carbon $weekStart): array
    {
        $weekDays = [];

        foreach (CenterTimetableConstants::DAY_CODES as $index => $dayName) {
            $date = $weekStart->copy()->addDays($index);

            $weekDays[] = [
                'day_name' => $dayName,
                'date_label' => $date->format('d/m'),
                'is_today' => $date->isToday(),
            ];
        }

        return $weekDays;
    }

    /**
     * Build timetable cells for each hourly slot.
     *
     * @param array $timeSlots
     * @param array $weekSessions
     *
     * @return array
     */
    private function buildWeekRows(array $timeSlots, array $weekSessions): array
    {
        $weekRows = [];

        foreach ($timeSlots as $timeSlot) {
            [$startTime, $endTime] = explode('-', $timeSlot);
            $sessionsByDay = [];

            foreach (CenterTimetableConstants::DAY_CODES as $index => $dayName) {
                $dayOfWeek = $index + 1;
                $sessionsByDay[] = collect($weekSessions[$dayOfWeek] ?? [])
                    ->filter(static function (object $session) use ($startTime, $endTime): bool {
                        if (!$session->gio_bat_dau) {
                            return false;
                        }

                        $sessionStartTime = substr($session->gio_bat_dau, 0, 5);

                        return $sessionStartTime >= $startTime && $sessionStartTime < $endTime;
                    });
            }

            $weekRows[] = [
                'time_slot' => $timeSlot,
                'sessions_by_day' => $sessionsByDay,
            ];
        }

        return $weekRows;
    }

    /**
     * Build the selected daily timetable data.
     *
     * @param Collection $sessions
     * @param string $selectedDate
     *
     * @return array
     */
    private function buildDailySchedule(Collection $sessions, string $selectedDate): array
    {
        $date = Carbon::parse($selectedDate);
        $previousDate = $date->copy()->subDay();
        $nextDate = $date->copy()->addDay();
        $daySessions = $sessions
            ->filter(static fn (object $session): bool => $session->ngay === $selectedDate)
            ->sortBy('gio_bat_dau');

        return [
            'previous_date' => $previousDate->format('Y-m-d'),
            'previous_week' => $previousDate->startOfWeek(Carbon::MONDAY)->format('Y-m-d'),
            'next_date' => $nextDate->format('Y-m-d'),
            'next_week' => $nextDate->startOfWeek(Carbon::MONDAY)->format('Y-m-d'),
            'date_label' => CenterTimetableConstants::DAY_NAMES[$date->dayOfWeek] . ', ' . $date->format('d/m/Y'),
            'session_count' => $daySessions->count(),
            'groups' => $daySessions->groupBy(static fn (object $session): string => substr($session->gio_bat_dau ?? '00:00', 0, 5)),
        ];
    }

    /**
     * Build preview payload for a legacy center exam.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function previewExam(int $id): ?array
    {
        $exam = $this->repository->findDeThiById($id);

        if (!$exam) {
            return null;
        }

        $noidung = json_decode($exam->noi_dung_json ?? '{}', true);
        $qIds = $noidung['question_ids'] ?? [];
        $gIds = $noidung['group_ids'] ?? [];

        return [
            'id' => $exam->id,
            'ten' => $exam->ten,
            'mo_ta' => $exam->mo_ta ?? '',
            'so_cau' => $exam->so_cau ?? count($qIds),
            'thoi_gian_phut' => $exam->thoi_gian_phut ?? 0,
            'diem_toi_da' => $exam->diem_toi_da ?? 10,
            'ti_le_dat' => $exam->ti_le_dat ?? 50,
            'nguon_cau_hoi' => $exam->nguon_cau_hoi ?? 'manual',
            'questions' => $this->repository->getCauHoiPreviewByIds($qIds, 10),
            'groups' => $this->repository->getNhomCauHoiByIds($gIds),
            'total_questions' => count($qIds),
            'total_groups' => count($gIds),
        ];
    }

    /**
     * Build preview payload for a center exam.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function previewCenterExam(int $id): ?array
    {
        $exam = $this->repository->findCenterExamById($id);

        if (!$exam) {
            return null;
        }

        $questions = $this->repository->getCenterExamQuestionsPreview($id, 10)
            ->map(function (object $question): object {
                $question->noi_dung = $question->content ?? '';
                $question->dap_an_json = '[]';

                return $question;
            })
            ->toArray();

        return [
            'id' => $exam->id,
            'ten' => $exam->title,
            'mo_ta' => $exam->description ?? '',
            'so_cau' => ($exam->mc_count ?? 0) + ($exam->essay_count ?? 0),
            'thoi_gian_phut' => $exam->duration_minutes ?? 0,
            'diem_toi_da' => $exam->total_score ?? 10,
            'ti_le_dat' => $exam->pass_score ?? 50,
            'nguon_cau_hoi' => $exam->structure_mode ?? 'manual',
            'questions' => $questions,
            'groups' => [],
            'total_questions' => count($questions),
            'total_groups' => 0,
        ];
    }

    /**
     * Build preview payload for a lecture content item.
     *
     * @param int $id
     * @param string $type
     *
     * @return array|null
     */
    private function previewBaigiang(int $id, string $type): ?array
    {
        $bg = $this->repository->findBaigiangById($id);

        if (!$bg) {
            return null;
        }

        $url = $bg->url ?? '';

        if (empty($url) && !empty($bg->file_path)) {
            $url = $this->resolveStorageUrl((string)$bg->file_path);
        }

        return [
            'id' => $bg->id,
            'ten' => $bg->ten,
            'loai' => $bg->loai ?? $type,
            'url' => $url,
            'mo_ta' => $bg->mo_ta ?? '',
            'duration_seconds' => $bg->duration_seconds ?? 0,
        ];
    }

    /**
     * Build preview payload for a document item.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function previewDoc(int $id): ?array
    {
        $doc = $this->repository->findTaiLieuById($id);

        if (!$doc) {
            return null;
        }

        $url = '';

        if (!empty($doc->file_path)) {
            $url = $this->resolveStorageUrl((string)$doc->file_path);
        } elseif (!empty($doc->file_name)) {
            $url = asset('storage/center_tailieu/' . $doc->file_name);
        }

        return [
            'id' => $doc->id,
            'ten' => $doc->ten,
            'mo_ta' => $doc->mo_ta ?? '',
            'url' => $url,
            'file_name' => $doc->file_name ?? '',
        ];
    }

    /**
     * Build preview payload for a homework item.
     *
     * @param int $id
     *
     * @return array|null
     */
    private function previewHw(int $id): ?array
    {
        $hw = $this->repository->findBaiTapById($id);

        if (!$hw) {
            return null;
        }

        return [
            'id' => $hw->id,
            'ten' => $hw->ten,
            'mo_ta' => $hw->mo_ta ?? '',
            'han_nop' => $hw->han_nop ?? null,
            'ngay_giao' => $hw->ngay_giao ?? null,
            'trang_thai' => $hw->trang_thai ?? 'draft',
        ];
    }

    /**
     * Resolve a storage file path into a public URL.
     *
     * @param string $filePath
     *
     * @return string
     */
    private function resolveStorageUrl(string $filePath): string
    {
        if (str_starts_with($filePath, 'http://') || str_starts_with($filePath, 'https://')) {
            return $filePath;
        }

        $filePath = ltrim($filePath, '/');

        if (str_starts_with($filePath, 'storage/')) {
            return asset($filePath);
        }

        return asset('storage/' . $filePath);
    }
}
