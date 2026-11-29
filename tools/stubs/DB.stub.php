<?php

namespace Illuminate\Support\Facades;

use Closure;
use Illuminate\Database\Query\Builder;

/**
 * @method static Builder table(string $table, string|null $as = null)
 * @method static mixed select(string $query, array<mixed> $bindings = [])
 * @method static int insert(string $query, array<mixed> $bindings = [])
 * @method static int update(string $query, array<mixed> $bindings = [])
 * @method static int delete(string $query, array<mixed> $bindings = [])
 * @method static bool statement(string $query, array<mixed> $bindings = [])
 * @method static mixed transaction(Closure $callback, int $attempts = 1)
 * @method static void beginTransaction()
 * @method static void commit()
 * @method static void rollBack(int|null $toLevel = null)
 * @method static mixed raw(string $value)
 */
class DB
{
}
