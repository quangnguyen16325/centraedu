<?php

namespace Illuminate\Database\Eloquent;

use Closure;

/**
 * @template TModel of Model
 *
 * @method $this select(mixed ...$columns)
 * @method $this addSelect(mixed ...$column)
 * @method $this selectRaw(string $expression, array<mixed> $bindings = [])
 * @method $this distinct(mixed ...$args)
 * @method $this where(Closure|string|array<mixed> $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method $this orWhere(Closure|string|array<mixed> $column, mixed $operator = null, mixed $value = null)
 * @method $this whereIn(string $column, mixed $values, string $boolean = 'and', bool $not = false)
 * @method $this whereNotIn(string $column, mixed $values, string $boolean = 'and')
 * @method $this whereNull(string|array<mixed> $columns, string $boolean = 'and', bool $not = false)
 * @method $this whereNotNull(string|array<mixed> $columns, string $boolean = 'and')
 * @method $this whereRaw(string $sql, mixed $bindings = [], string $boolean = 'and')
 * @method $this orderBy(string $column, string $direction = 'asc')
 * @method $this orderByDesc(string $column)
 * @method $this latest(string|null $column = null)
 * @method $this oldest(string|null $column = null)
 * @method $this groupBy(array<mixed>|string ...$groups)
 * @method $this having(string $column, string|null $operator = null, string|null $value = null, string $boolean = 'and')
 * @method $this join(string $table, Closure|string $first, string|null $operator = null, string|null $second = null, string $type = 'inner', bool $where = false)
 * @method $this leftJoin(string $table, Closure|string $first, string|null $operator = null, string|null $second = null)
 * @method $this rightJoin(string $table, Closure|string $first, string|null $operator = null, string|null $second = null)
 * @method $this limit(int $value)
 * @method $this take(int $value)
 * @method $this offset(int $value)
 * @method $this skip(int $value)
 * @method TModel|null first(array<mixed>|string $columns = ['*'])
 * @method TModel firstOrFail(array<mixed>|string $columns = ['*'])
 * @method Collection<int, TModel> get(array<mixed>|string $columns = ['*'])
 */
class Builder
{
}
