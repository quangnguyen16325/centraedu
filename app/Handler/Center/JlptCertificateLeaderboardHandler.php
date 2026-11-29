<?php

namespace App\Handler\Center;

use App\Constants\JlptCertificateLeaderboardConstants;
use App\Services\Center\JlptCertificateLeaderboardService;
use App\Services\Center\JlptLeaderboardSupportService;
use Illuminate\Http\Request;

class JlptCertificateLeaderboardHandler
{
    public function __construct(
        private readonly JlptCertificateLeaderboardService $service,
        private readonly JlptLeaderboardSupportService $support
    ) {
    }

    /**
     * Build certificate leaderboard JSON for a class viewer.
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
            JlptCertificateLeaderboardConstants::HAS_ROWS_KEY,
            JlptCertificateLeaderboardConstants::MESSAGE_LOAD_ERROR
        );
    }
}
