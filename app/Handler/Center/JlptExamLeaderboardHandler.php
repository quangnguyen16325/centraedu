<?php

namespace App\Handler\Center;

use App\Constants\JlptExamLeaderboardConstants;
use App\Services\Center\JlptExamLeaderboardService;
use App\Services\Center\JlptLeaderboardSupportService;
use Illuminate\Http\Request;

class JlptExamLeaderboardHandler
{
    public function __construct(
        private readonly JlptExamLeaderboardService $service,
        private readonly JlptLeaderboardSupportService $support
    ) {
    }

    /**
     * Build exam leaderboard JSON for a class viewer.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return array
     */
    public function getLeaderboard(Request $request, int $classId): array
    {
        return $this->support->loadForViewer(
            $request,
            $classId,
            fn (object $class): array => $this->service->build($class),
            JlptExamLeaderboardConstants::HAS_ROWS_KEY,
            JlptExamLeaderboardConstants::MESSAGE_LOAD_ERROR
        );
    }
}
