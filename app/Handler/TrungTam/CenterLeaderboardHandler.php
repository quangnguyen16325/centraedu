<?php

namespace App\Handler\TrungTam;

use App\Repository\Center\CenterLeaderboardRepository;
use App\Services\Center\CenterLeaderboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CenterLeaderboardHandler
{
    public function __construct(
        private readonly CenterLeaderboardService $leaderboardService,
        private readonly CenterLeaderboardRepository $leaderboardRepository
    ) {
    }

    /**
     * Handle admin leaderboard request.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function handleAdminRequest(Request $request): RedirectResponse|View
    {
        if (!$this->isAdminAuthorized()) {
            session()->put('url.intended_admin', $request->fullUrl());

            return redirect()->to('/admincp');
        }

        [$scope, $scopeId, $period] = $this->getRequestFilters($request);
        $data = $this->getAdminViewData($scope, $scopeId, $period);

        $ranking = collect($data['ranking']);
        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $perPage = 15;
        $currentPageItems = $ranking->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedRanking = new LengthAwarePaginator(
            $currentPageItems,
            $ranking->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()]
        );
        $paginatedRanking->withQueryString();

        $data['ranking'] = $paginatedRanking;

        return view('trungtam.hocvien_admin.leaderboard', $data);
    }

    /**
     * Handle admin leaderboard API request.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function handleApiRequest(Request $request): JsonResponse
    {
        if (!$this->isAdminAuthorized()) {
            return response()->json(['ok' => false, 'error' => 'Unauthorized'], 401);
        }

        [$scope, $scopeId, $period] = $this->getRequestFilters($request);
        $payload = $this->getApiData($scope, $scopeId, $period);

        return response()->json([
            'ok' => true,
            'data' => $payload['top'],
            'updated_at' => $payload['updated_at'],
        ]);
    }

    /**
     * Handle reward configuration request.
     *
     * @return RedirectResponse|View
     */
    public function handleRewardConfigRequest(): RedirectResponse|View
    {
        if (!$this->isAdminAuthorized()) {
            session()->put('url.intended_admin', '/admincp/center/leaderboard/rewards');

            return redirect()->to('/admincp');
        }

        return view('admincp.center.leaderboard_rewards', $this->getRewardConfigViewData());
    }

    /**
     * Handle reward configuration update.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function handleRewardConfigUpdate(Request $request): RedirectResponse
    {
        if (!$this->isAdminAuthorized()) {
            return redirect()->to('/admincp');
        }

        $this->updateRewardConfigs($request);

        return redirect('/admincp/center/leaderboard/rewards')
            ->with('flash_message', 'Đã cập nhật cấu hình thưởng!');
    }

    /**
     * Handle student leaderboard request.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function handleStudentRequest(Request $request): RedirectResponse|View
    {
        if (!session('is_center_sv') || !session('masv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view(
            'trungtam.hocvien.bang_xep_hang',
            $this->getStudentViewData((string)session('masv'), $request)
        );
    }

    /**
     * Handle student rewards request.
     *
     * @return RedirectResponse|View
     */
    public function handleStudentRewardsRequest(): RedirectResponse|View
    {
        if (!session('is_center_sv') || !session('masv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view('trungtam.hocvien.phan_thuong', $this->getStudentRewardViewData((string)session('masv')));
    }

    /**
     * Get admin leaderboard view data.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     *
     * @return array
     */
    public function getAdminViewData(string $scope, ?int $scopeId, string $period): array
    {
        $payload = $this->leaderboardService->getLeaderboard($scope, $scopeId, $period, 50);
        $ranking = $payload['top'];
        $programs = $this->getPrograms();
        $classes = $this->getClasses();
        $khoaHocList = $this->getCourses();
        $updatedAt = $payload['updated_at'];

        return compact('ranking', 'programs', 'classes', 'khoaHocList', 'scope', 'scopeId', 'period', 'updatedAt');
    }

    /**
     * Get API leaderboard data.
     *
     * @param string $scope
     * @param int|null $scopeId
     * @param string $period
     *
     * @return array
     */
    public function getApiData(string $scope, ?int $scopeId, string $period): array
    {
        return $this->leaderboardService->getLeaderboard($scope, $scopeId, $period, 50);
    }

    /**
     * Get student leaderboard view data.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return array
     */
    public function getStudentViewData(string $masv, Request $request): array
    {
        $classes = $this->leaderboardRepository->getStudentLeaderboardClasses($masv);
        $isGroupStudent = $classes->isNotEmpty();
        $selectedClass = $classes->firstWhere('id', $request->integer('class_id')) ?? $classes->first();
        $scope = 'class' === $request->query('scope') ? 'class' : 'program';
        $period = in_array($request->query('period', 'all'), ['day', 'week', 'month', 'all'], true)
            ? $request->query('period', 'all')
            : 'all';

        if (!$selectedClass) {
            return [
                'isGroupStudent' => false,
                'ranking' => [],
                'myRank' => null,
                'classes' => $classes,
                'selectedClass' => null,
                'selectedProgramName' => null,
                'scope' => $scope,
                'period' => $period,
                'updatedAt' => null,
            ];
        }

        if ('program' === $scope && empty($selectedClass->program_id)) {
            $scope = 'class';
        }

        $scopeId = 'class' === $scope ? (int)$selectedClass->id : (int)$selectedClass->program_id;
        $payload = $this->leaderboardService->getLeaderboard($scope, $scopeId, $period, 50);
        $ranking = $payload['top'];
        $myRank = $this->leaderboardService->getStudentRank($masv, $scope, $scopeId, $period);
        $selectedProgramName = $selectedClass->program_name ?: 'Chương trình đang học';
        $updatedAt = $payload['updated_at'];

        return compact('isGroupStudent', 'ranking', 'myRank', 'classes', 'selectedClass', 'selectedProgramName', 'scope', 'period', 'updatedAt');
    }

    /**
     * Get reward configuration view data.
     *
     * @return array
     */
    public function getRewardConfigViewData(): array
    {
        return [
            'configs' => $this->getRewardConfigs(),
            'achievements' => $this->getActiveAchievements(),
            'coupons' => $this->getActiveCoupons(),
            'periods' => [
                'week' => 'Thưởng tuần',
                'month' => 'Thưởng tháng',
            ],
            'ranks' => [1, 2, 3],
        ];
    }

    /**
     * Get student reward wallet view data.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentRewardViewData(string $masv): array
    {
        $coupons = $this->getStudentCoupons($masv);
        $achievements = $this->getStudentAchievements($masv);
        $rewardHistory = $this->getStudentRewardHistory($masv);
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        return compact('masv', 'coupons', 'achievements', 'rewardHistory', 'hvBase');
    }

    /**
     * Get program filters.
     *
     * @return mixed
     */
    private function getPrograms(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->select('id', 'ten')
            ->get();
    }

    /**
     * Get class filters.
     *
     * @return mixed
     */
    private function getClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->select('id', 'ten_lop', 'ma_lop')
            ->get();
    }

    /**
     * Get course filters.
     *
     * @return mixed
     */
    private function getCourses(): Collection
    {
        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->select('id', 'ten')
            ->get();
    }

    /**
     * Update reward configuration rows.
     *
     * @param Request $request
     *
     * @return void
     */
    private function updateRewardConfigs(Request $request): void
    {
        if (!Schema::hasTable('table_center_reward_configs')) {
            return;
        }

        $data = $request->validate([
            'configs' => 'required|array',
            'configs.*.*.achievement_code' => 'nullable|string|max:50',
            'configs.*.*.coupon_template_code' => 'nullable|string|max:50',
            'configs.*.*.is_active' => 'nullable|boolean',
        ]);

        foreach (['week', 'month'] as $periodType) {
            foreach ([1, 2, 3] as $rank) {
                $config = $data['configs'][$periodType][$rank] ?? [];

                DB::table('table_center_reward_configs')->updateOrInsert(
                    ['period_type' => $periodType, 'rank' => $rank],
                    [
                        'achievement_code' => ($config['achievement_code'] ?? '') ?: null,
                        'coupon_template_code' => ($config['coupon_template_code'] ?? '') ?: null,
                        'is_active' => !empty($config['is_active']) ? 1 : 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }

    /**
     * Get reward configs keyed by period and rank.
     *
     * @return Collection
     */
    private function getRewardConfigs(): Collection
    {
        if (!Schema::hasTable('table_center_reward_configs')) {
            return collect();
        }

        return DB::table('table_center_reward_configs')
            ->orderBy('period_type')
            ->orderBy('rank')
            ->get()
            ->groupBy('period_type')
            ->map(fn ($items) => $items->keyBy('rank'));
    }

    /**
     * Get active achievement options.
     *
     * @return Collection
     */
    private function getActiveAchievements(): Collection
    {
        if (!Schema::hasTable('table_center_achievements')) {
            return collect();
        }

        return DB::table('table_center_achievements')
            ->where('is_active', 1)
            ->orderBy('category')
            ->orderBy('name')
            ->select('code', 'name', 'category')
            ->get();
    }

    /**
     * Get active coupon template options.
     *
     * @return Collection
     */
    private function getActiveCoupons(): Collection
    {
        if (!Schema::hasTable('table_center_coupons')) {
            return collect();
        }

        return DB::table('table_center_coupons')
            ->where('is_active', 1)
            ->where('coupon_purpose', 'reward_template')
            ->orderBy('code')
            ->select('code', 'type', 'value', 'description')
            ->get();
    }

    /**
     * Get personal reward coupons for one student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    private function getStudentCoupons(string $masv): Collection
    {
        if (!Schema::hasTable('table_center_coupons') || !Schema::hasColumn('table_center_coupons', 'assigned_masv')) {
            return collect();
        }

        return DB::table('table_center_coupons')
            ->where('assigned_masv', $masv)
            ->orderByDesc('created_at')
            ->select('id', 'code', 'type', 'value', 'min_order', 'max_discount', 'max_uses', 'used_count', 'starts_at', 'expires_at', 'is_active', 'description', 'created_at')
            ->get()
            ->map(function ($coupon) {
                $coupon->status = $this->resolveCouponStatus($coupon);

                return $coupon;
            });
    }

    /**
     * Get achievements earned by one student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    private function getStudentAchievements(string $masv): Collection
    {
        if (!Schema::hasTable('table_center_user_achievements') || !Schema::hasTable('table_center_achievements')) {
            return collect();
        }

        return DB::table('table_center_user_achievements AS user_achievement')
            ->join('table_center_achievements AS achievement', 'achievement.id', '=', 'user_achievement.achievement_id')
            ->where('user_achievement.masv', $masv)
            ->orderByDesc('user_achievement.earned_at')
            ->select(
                'achievement.code',
                'achievement.name',
                'achievement.description',
                'achievement.icon',
                'achievement.category',
                'achievement.xp_reward',
                'user_achievement.earned_at',
                DB::raw(Schema::hasColumn('table_center_user_achievements', 'earned_count') ? 'user_achievement.earned_count' : '1 AS earned_count')
            )
            ->get();
    }

    /**
     * Get leaderboard reward history for one student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    private function getStudentRewardHistory(string $masv): Collection
    {
        if (!Schema::hasTable('table_center_leaderboard_rewards') || !Schema::hasTable('table_center_leaderboard_closings')) {
            return collect();
        }

        $query = DB::table('table_center_leaderboard_rewards AS reward')
            ->join('table_center_leaderboard_closings AS closing', 'closing.id', '=', 'reward.closing_id')
            ->where('reward.masv', $masv)
            ->orderByDesc('reward.awarded_at')
            ->select(
                'reward.rank',
                'reward.xp_total',
                'reward.achievement_code',
                'reward.coupon_code',
                'reward.reward_status',
                'reward.awarded_at',
                'closing.period_type',
                'closing.period_start',
                'closing.period_end'
            );

        return $query->get();
    }

    /**
     * Resolve coupon usage status.
     *
     * @param object $coupon
     *
     * @return array
     */
    private function resolveCouponStatus(object $coupon): array
    {
        if (!(bool)$coupon->is_active) {
            return ['label' => 'Đã tắt', 'class' => 'off'];
        }

        if ($coupon->starts_at && strtotime((string)$coupon->starts_at) > time()) {
            return ['label' => 'Chưa hiệu lực', 'class' => 'pending'];
        }

        if ($coupon->expires_at && strtotime((string)$coupon->expires_at) < time()) {
            return ['label' => 'Hết hạn', 'class' => 'expired'];
        }

        if ((int)$coupon->max_uses > 0 && (int)$coupon->used_count >= (int)$coupon->max_uses) {
            return ['label' => 'Đã dùng', 'class' => 'used'];
        }

        return ['label' => 'Có thể dùng', 'class' => 'available'];
    }

    /**
     * Get leaderboard filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    private function getRequestFilters(Request $request): array
    {
        $scope = $request->input('scope', 'all');

        if ('course' === $scope) {
            $scope = 'program';
        }

        return [
            $scope,
            $request->input('scope_id') ? (int)$request->input('scope_id') : null,
            $request->input('period', 'all'),
        ];
    }

    /**
     * Check admin access for center leaderboard.
     *
     * @return bool
     */
    private function isAdminAuthorized(): bool
    {
        return (bool)(session('emailadmin') || session('emailtrungtam'));
    }
}
