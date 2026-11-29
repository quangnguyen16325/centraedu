<?php

namespace App\Validators\Request;

use App\Constants\CenterOrderConstants;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CenterOrderRequestValidator
{
    /**
     * Validate order list index filters payload.
     *
     * @param array|Request $input
     *
     * @return array
     */
    public function validateIndex(array|Request $input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;
        $statuses = [
            CenterOrderConstants::STATUS_PENDING,
            CenterOrderConstants::STATUS_PAID,
            CenterOrderConstants::STATUS_CONFIRMED,
            CenterOrderConstants::STATUS_CANCELLED,
            CenterOrderConstants::STATUS_REFUNDED,
        ];

        return Validator::make($data, [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:' . implode(',', $statuses)],
            'trang_thai' => ['nullable', 'string', 'in:' . implode(',', $statuses)],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'phuong_thuc' => ['nullable', 'string', 'max:50'],
            'checkout_type' => ['nullable', 'string', 'in:guest,internal'],
            'invoice_requested' => ['nullable', 'string', 'in:yes,no'],
            'has_proof' => ['nullable', 'string', 'in:yes,no'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'amount_min' => ['nullable', 'numeric', 'min:0'],
            'amount_max' => [
                'nullable',
                'numeric',
                'min:0',
                function (string $attribute, mixed $value, Closure $fail) use ($data): void {
                    $amountMin = $data['amount_min'] ?? null;
                    if (
                        null !== $value
                        && '' !== $value
                        && null !== $amountMin
                        && '' !== $amountMin
                        && is_numeric($amountMin)
                        && (float) $value < (float) $amountMin
                    ) {
                        $fail(CenterOrderConstants::MSG_AMOUNT_RANGE_INVALID);
                    }
                },
            ],
            'per_page' => ['nullable', 'integer', 'in:10,25,50,100'],
            'export' => ['nullable', 'string', 'in:csv'],
        ], [
            'date_to.after_or_equal' => CenterOrderConstants::MSG_DATE_RANGE_INVALID,
            'amount_min.numeric' => CenterOrderConstants::MSG_AMOUNT_MIN_INVALID,
            'amount_min.min' => CenterOrderConstants::MSG_AMOUNT_MIN_INVALID,
            'amount_max.numeric' => CenterOrderConstants::MSG_AMOUNT_MAX_INVALID,
            'amount_max.min' => CenterOrderConstants::MSG_AMOUNT_MAX_INVALID,
        ])->validate();
    }

    /**
     * Validate order ID parameter.
     *
     * @param int|string $id
     *
     * @return int
     */
    public function validateId(int|string $id): int
    {
        Validator::make(['id' => $id], [
            'id' => ['required', 'integer', 'min:1'],
        ])->validate();

        return (int)$id;
    }
}
