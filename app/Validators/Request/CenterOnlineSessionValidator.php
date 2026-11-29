<?php

namespace App\Validators\Request;

use App\Constants\CenterClassSessionConstants;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class CenterOnlineSessionValidator
{
    /**
     * Validate online class list filters.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateListFilters(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'q' => ['nullable', 'string', 'max:100'],
            'class_id' => ['nullable', 'integer', 'min:1'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'status' => ['nullable', Rule::in(CenterClassSessionConstants::LIST_FILTER_STATUSES)],
            'hinh_thuc' => ['nullable', Rule::in(['all', 'online', 'offline'])],
            'sort' => ['nullable', Rule::in(CenterClassSessionConstants::LIST_SORT_OPTIONS)],
            'per_page' => ['nullable', 'integer', Rule::in([10, 20, 50])],
        ], [
            'to.after_or_equal' => 'Ngày kết thúc không thể trước ngày bắt đầu.',
        ]);

        $validator->after(function ($validator) use ($request): void {
            if (!$request->filled('from') || !$request->filled('to')) {
                return;
            }

            try {
                $from = Carbon::createFromFormat('Y-m-d', (string)$request->input('from'))->startOfDay();
                $to = Carbon::createFromFormat('Y-m-d', (string)$request->input('to'))->startOfDay();
            } catch (Throwable) {
                return;
            }

            if ($to->gte($from) && $from->diffInDays($to) > CenterClassSessionConstants::LIST_MAX_RANGE_DAYS) {
                $validator->errors()->add(
                    'to',
                    sprintf('Khoảng ngày lọc không được vượt quá %d ngày.', CenterClassSessionConstants::LIST_MAX_RANGE_DAYS)
                );
            }
        });

        $validated = $validator->validate();

        return $validated;
    }
}
