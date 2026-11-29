<?php

namespace App\Services\Center;

use App\Constants\CenterReferralConstants;
use App\Repository\Center\CenterReferralRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use JsonException;
use Throwable;

class CenterReferralTrackingService
{
    private const ATTRIBUTE_UTM = 'center_lead_utm';

    /**
     * Create UTM tracking service.
     *
     * @param CenterReferralRepository $repository
     *
     * @return void
     */
    public function __construct(
        private readonly CenterReferralRepository $repository
    ) {
    }

    /**
     * Capture the latest complete UTM triplet.
     *
     * @param Request $request
     *
     * @return void
     */
    public function captureFromRequest(Request $request): void
    {
        $utm = $this->normalizeUtm([
            CenterReferralConstants::UTM_SOURCE => $request->query(CenterReferralConstants::UTM_SOURCE),
            CenterReferralConstants::UTM_MEDIUM => $request->query(CenterReferralConstants::UTM_MEDIUM),
            CenterReferralConstants::UTM_CAMPAIGN => $request->query(CenterReferralConstants::UTM_CAMPAIGN),
        ]);

        if (null === $utm) {
            return;
        }

        $landingUrl = $this->buildLandingUrl($request, $utm);

        if (null !== $landingUrl) {
            $utm[CenterReferralConstants::UTM_LANDING_URL] = $landingUrl;
        }

        $request->attributes->set(self::ATTRIBUTE_UTM, $utm);
        Cookie::queue(
            CenterReferralConstants::UTM_COOKIE,
            json_encode($utm, JSON_THROW_ON_ERROR),
            CenterReferralConstants::UTM_COOKIE_MINUTES,
            '/',
            null,
            config('session.secure'),
            true,
            false,
            'lax'
        );
    }

    /**
     * Attach captured UTM parameters to a newly created lead.
     *
     * @param int $leadId
     * @param Request $request
     *
     * @return void
     */
    public function attributeNewLead(int $leadId, Request $request): void
    {
        $utm = $this->resolveAttribution($request);

        if (null === $utm) {
            return;
        }

        try {
            $this->repository->setLeadUtmIfMissing($leadId, $utm);
        } catch (Throwable $e) {
            Log::warning('Lead UTM attribution failed: ' . $e->getMessage());
        }
    }

    /**
     * Fill missing attribution without replacing the first captured source.
     *
     * @param int $leadId
     * @param Request $request
     *
     * @return void
     */
    public function attributeExamRegistration(int $leadId, Request $request): void
    {
        $utm = $this->resolveAttribution($request);

        if (null === $utm) {
            return;
        }

        try {
            $this->repository->setLeadUtmIfMissing($leadId, $utm);
        } catch (Throwable $e) {
            Log::warning('Exam registration UTM attribution failed: ' . $e->getMessage());
        }
    }

    /**
     * Resolve the latest complete UTM triplet for the visitor.
     *
     * @param Request $request
     *
     * @return array|null
     */
    public function resolveAttribution(Request $request): ?array
    {
        $captured = $request->attributes->get(self::ATTRIBUTE_UTM);

        if (is_array($captured)) {
            return $this->normalizeUtm($captured);
        }

        $cookie = $request->cookie(CenterReferralConstants::UTM_COOKIE);

        if (!is_string($cookie) || '' === $cookie) {
            return null;
        }

        try {
            $decoded = json_decode($cookie, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        return is_array($decoded) ? $this->normalizeUtm($decoded) : null;
    }

    /**
     * Normalize and validate a complete UTM triplet.
     *
     * @param array $values
     *
     * @return array|null
     */
    private function normalizeUtm(array $values): ?array
    {
        $limits = [
            CenterReferralConstants::UTM_SOURCE => CenterReferralConstants::UTM_SOURCE_MAX_LENGTH,
            CenterReferralConstants::UTM_MEDIUM => CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH,
            CenterReferralConstants::UTM_CAMPAIGN => CenterReferralConstants::UTM_CAMPAIGN_MAX_LENGTH,
        ];
        $utm = [];

        foreach ($limits as $key => $maxLength) {
            $value = $values[$key] ?? null;

            if (!is_string($value)) {
                return null;
            }

            $value = trim($value);

            if ('' === $value || mb_strlen($value) > $maxLength || preg_match('/[\x00-\x1F\x7F]/u', $value)) {
                return null;
            }

            $utm[$key] = $value;
        }

        $landingUrl = $values[CenterReferralConstants::UTM_LANDING_URL] ?? null;

        if ($this->isValidLandingUrl($landingUrl)) {
            $utm[CenterReferralConstants::UTM_LANDING_URL] = $landingUrl;
        }

        return $utm;
    }

    /**
     * Build the inbound landing URL with only the tracked UTM parameters.
     *
     * @param Request $request
     * @param array $utm
     *
     * @return string|null
     */
    private function buildLandingUrl(Request $request, array $utm): ?string
    {
        $landingUrl = $request->url() . '?' . http_build_query([
            CenterReferralConstants::UTM_SOURCE => $utm[CenterReferralConstants::UTM_SOURCE],
            CenterReferralConstants::UTM_MEDIUM => $utm[CenterReferralConstants::UTM_MEDIUM],
            CenterReferralConstants::UTM_CAMPAIGN => $utm[CenterReferralConstants::UTM_CAMPAIGN],
        ], '', '&', PHP_QUERY_RFC3986);

        return $this->isValidLandingUrl($landingUrl) ? $landingUrl : null;
    }

    /**
     * Check whether a landing URL is safe to persist and render.
     *
     * @param mixed $value
     *
     * @return bool
     */
    private function isValidLandingUrl(mixed $value): bool
    {
        if (!is_string($value) || mb_strlen($value) > CenterReferralConstants::UTM_LANDING_URL_MAX_LENGTH) {
            return false;
        }

        $scheme = parse_url($value, PHP_URL_SCHEME);

        return in_array($scheme, ['http', 'https'], true) && false !== filter_var($value, FILTER_VALIDATE_URL);
    }
}
