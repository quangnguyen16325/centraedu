<?php

namespace App\Http\Middleware;

use App\Constants\CenterReferralConstants;
use App\Services\Center\CenterReferralTrackingService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class TrackCenterReferral
{
    /**
     * Create UTM tracking middleware.
     *
     * @param CenterReferralTrackingService $trackingService
     *
     * @return void
     */
    public function __construct(
        private readonly CenterReferralTrackingService $trackingService
    ) {
    }

    /**
     * Capture a complete UTM triplet on center page views.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (
            config('app.is_center')
            && $request->isMethod('GET')
            && $request->query->has(CenterReferralConstants::UTM_SOURCE)
            && $request->query->has(CenterReferralConstants::UTM_MEDIUM)
            && $request->query->has(CenterReferralConstants::UTM_CAMPAIGN)
        ) {
            try {
                $this->trackingService->captureFromRequest($request);
            } catch (Throwable $e) {
                Log::warning('UTM capture failed: ' . $e->getMessage());
            }
        }

        return $next($request);
    }
}
