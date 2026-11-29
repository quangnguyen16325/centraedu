<?php

namespace App\Validators\Request;

use App\Constants\CenterReferralConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CenterReferralSourceValidator
{
    /**
     * Validate and normalize UTM lead filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateFilters(Request $request): array
    {
        $input = [
            'q' => $this->scalarQuery($request, 'q'),
            'date_from' => $this->scalarQuery($request, 'date_from'),
            'date_to' => $this->scalarQuery($request, 'date_to'),
            'utm_source' => $this->scalarQuery($request, 'utm_source'),
            'utm_medium' => $this->scalarQuery($request, 'utm_medium'),
            'utm_campaign' => $this->scalarQuery($request, 'utm_campaign'),
            'completion' => $this->scalarQuery($request, 'completion', CenterReferralConstants::COMPLETION_ALL),
            'attribution' => $this->scalarQuery($request, 'attribution', CenterReferralConstants::ATTRIBUTION_ALL),
            'per_page' => $this->scalarQuery($request, 'per_page', (string)CenterReferralConstants::DEFAULT_PER_PAGE),
        ];

        return Validator::make($input, [
            'q' => ['nullable', 'string', 'max:100'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'utm_source' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_SOURCE_MAX_LENGTH],
            'utm_medium' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH],
            'utm_campaign' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_CAMPAIGN_MAX_LENGTH],
            'completion' => ['required', Rule::in(array_keys(CenterReferralConstants::COMPLETION_OPTIONS))],
            'attribution' => ['required', Rule::in([
                CenterReferralConstants::ATTRIBUTION_ALL,
                CenterReferralConstants::ATTRIBUTION_UTM,
                CenterReferralConstants::ATTRIBUTION_DIRECT,
            ])],
            'per_page' => ['required', 'integer', Rule::in(CenterReferralConstants::PER_PAGE_OPTIONS)],
        ], [
            'date_from.date_format' => 'Từ ngày không hợp lệ.',
            'date_to.date_format' => 'Đến ngày không hợp lệ.',
            'date_to.after_or_equal' => 'Đến ngày phải bằng hoặc sau Từ ngày.',
        ])->validate();
    }

    /**
     * Validate the report dimensions and exam participation filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateReportFilters(Request $request): array
    {
        $input = [
            'completion' => $this->scalarQuery($request, 'completion', CenterReferralConstants::COMPLETION_ALL),
            'attribution' => $this->scalarQuery($request, 'attribution', CenterReferralConstants::ATTRIBUTION_ALL),
            'date_from' => $this->scalarQuery($request, 'date_from'),
            'date_to' => $this->scalarQuery($request, 'date_to'),
            'round_id' => $this->scalarQuery($request, 'round_id'),
            'utm_source' => $this->scalarQuery($request, 'utm_source'),
            'utm_medium' => $this->scalarQuery($request, 'utm_medium'),
            'utm_medium_exact' => $this->scalarQuery($request, 'utm_medium_exact'),
            'tracking_code' => is_string($request->query('tracking_code', [])) ? array_filter([$request->query('tracking_code')], static fn (string $code): bool => '' !== trim($code)) : $request->query('tracking_code', []),
            'utm_campaign' => $this->scalarQuery($request, 'utm_campaign'),
            'detail_group' => $this->scalarQuery($request, 'detail_group'),
            'detail_search' => $this->scalarQuery($request, 'detail_search'),
            'count_mode' => $this->scalarQuery($request, 'count_mode', CenterReferralConstants::COUNT_PEOPLE),
            'group_by' => $this->scalarQuery($request, 'group_by', CenterReferralConstants::UTM_SOURCE),
            'per_page' => $this->scalarQuery($request, 'per_page', (string)CenterReferralConstants::DEFAULT_PER_PAGE),
        ];

        return Validator::make($input, [
            'completion' => ['required', Rule::in(array_keys(CenterReferralConstants::COMPLETION_OPTIONS))],
            'attribution' => ['required', Rule::in(array_keys(CenterReferralConstants::ATTRIBUTION_OPTIONS))],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'round_id' => ['nullable', 'integer', 'min:1'],
            'utm_source' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_SOURCE_MAX_LENGTH],
            'utm_medium' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH],
            'utm_medium_exact' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH],
            'tracking_code' => ['array', 'max:' . CenterReferralConstants::TRACKING_SELECTION_LIMIT],
            'tracking_code.*' => ['required', 'string', 'max:' . CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH],
            'utm_campaign' => ['nullable', 'string', 'max:' . CenterReferralConstants::UTM_CAMPAIGN_MAX_LENGTH],
            'detail_group' => ['nullable', 'string', 'max:520'],
            'detail_search' => ['nullable', 'string', 'max:191'],
            'count_mode' => ['required', Rule::in(array_keys(CenterReferralConstants::COUNT_MODES))],
            'group_by' => ['required', Rule::in(array_keys(CenterReferralConstants::REPORT_DIMENSIONS))],
            'per_page' => ['required', 'integer', Rule::in(CenterReferralConstants::PER_PAGE_OPTIONS)],
        ], [
            'date_from.date_format' => 'Từ ngày không hợp lệ.',
            'date_to.date_format' => 'Đến ngày không hợp lệ.',
            'round_id.integer' => 'Đợt thi không hợp lệ.',
            'group_by.in' => 'Chiều báo cáo không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate a bounded batch of pasted marketing links.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateLinkImport(Request $request): array
    {
        return Validator::make($request->only(['links', 'mode']), [
            'links' => ['required', 'string', 'max:200000'],
            'mode' => ['required', Rule::in(['preview', 'import'])],
        ])->validate();
    }

    /**
     * Validate a tracking link mutation request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateLinkMutation(Request $request): array
    {
        return Validator::make($request->only(['id', 'action', 'links']), [
            'id' => ['required', 'integer', 'min:1'],
            'action' => ['required', Rule::in(['update', 'delete'])],
            'links' => ['required_if:action,update', 'nullable', 'string', 'max:2048'],
        ])->validate();
    }

    /**
     * Read one scalar query value safely.
     *
     * @param Request $request
     * @param string $key
     * @param string $default
     *
     * @return string
     */
    private function scalarQuery(Request $request, string $key, string $default = ''): string
    {
        $value = $request->query($key, $default);

        return is_string($value) || is_numeric($value) ? trim((string)$value) : $default;
    }
}
