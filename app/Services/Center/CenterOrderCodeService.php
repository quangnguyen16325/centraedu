<?php

namespace App\Services\Center;

use BadMethodCallException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CenterOrderCodeService
{
    /**
     * Generate a unique order code.
     *
     * @return string
     */
    public function generate(): string
    {
        $date = now()->format('Ymd');

        do {
            $code = 'ORD-' . $date . '-' . strtoupper(Str::random(6));
        } while (DB::table('table_center_orders')->where('order_code', $code)->exists());

        return $code;
    }

    /**
     * Insert a new center order record with an atomic retry for order_code uniqueness.
     *
     * @param array $attributes
     * @param string|null $createdCode
     *
     * @throws QueryException
     * @throws RuntimeException
     *
     * @return int
     */
    public function createOrderWithUniqueCode(array $attributes, ?string &$createdCode = null): int
    {
        $maxAttempts = 5;

        try {
            $lock = Cache::lock('center_order_create_lock', 10);

            return (int)$lock->block(5, function () use ($attributes, &$createdCode, $maxAttempts) {
                return $this->insertOrderWithRetry($attributes, $createdCode, $maxAttempts);
            });
        } catch (BadMethodCallException|Throwable $e) {
            return $this->insertOrderWithRetry($attributes, $createdCode, $maxAttempts);
        }
    }

    /**
     * Insert order record with retry on duplicate key.
     *
     * @param array $attributes
     * @param string|null $createdCode
     * @param int $maxAttempts
     *
     * @throws QueryException
     * @throws RuntimeException
     *
     * @return int
     */
    private function insertOrderWithRetry(array $attributes, ?string &$createdCode, int $maxAttempts): int
    {
        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $code = $this->generate();
            $attributes['order_code'] = $code;

            try {
                $orderId = (int)DB::table('table_center_orders')->insertGetId($attributes);
                $createdCode = $code;

                return $orderId;
            } catch (QueryException $e) {
                if ($attempt < $maxAttempts && $this->isDuplicateOrderCodeException($e)) {
                    continue;
                }

                throw $e;
            }
        }

        throw new RuntimeException('Không thể tạo mã đơn hàng duy nhất.');
    }

    /**
     * Check whether exception is caused by duplicate order_code unique key.
     *
     * @param QueryException $e
     *
     * @return bool
     */
    private function isDuplicateOrderCodeException(QueryException $e): bool
    {
        $message = $e->getMessage();

        return (str_contains($message, '1062') || str_contains($message, 'Duplicate entry'))
            && (str_contains($message, 'order_code') || str_contains($message, 'uniq_order_code'));
    }
}
