<?php

namespace App\Controller\TrungTam;

use App\Controller\Controller;
use App\Handler\TrungTam\CenterLeaderboardHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterLeaderboardController extends Controller
{
    public function __construct(
        private readonly CenterLeaderboardHandler $handler
    ) {
    }

    /**
     * Show admin leaderboard view.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function index(Request $request): RedirectResponse|View
    {
        return $this->handler->handleAdminRequest($request);
    }

    /**
     * Return leaderboard API data.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function api(Request $request): JsonResponse
    {
        return $this->handler->handleApiRequest($request);
    }

    /**
     * Show leaderboard reward configuration.
     *
     * @return RedirectResponse|View
     */
    public function rewards(): RedirectResponse|View
    {
        return $this->handler->handleRewardConfigRequest();
    }

    /**
     * Update leaderboard reward configuration.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function updateRewards(Request $request): RedirectResponse
    {
        return $this->handler->handleRewardConfigUpdate($request);
    }

    /**
     * Show student leaderboard view.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function studentView(Request $request): RedirectResponse|View
    {
        return $this->handler->handleStudentRequest($request);
    }

    /**
     * Show student reward wallet.
     *
     * @return RedirectResponse|View
     */
    public function studentRewards(): RedirectResponse|View
    {
        return $this->handler->handleStudentRewardsRequest();
    }
}
