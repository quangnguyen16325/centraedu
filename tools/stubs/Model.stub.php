<?php

namespace Illuminate\Database\Eloquent;

use Closure;

/**
 * @method static Builder<static> query()
 * @method static Builder<static> select(mixed ...$columns)
 * @method static Builder<static> where(string|array<mixed>|Closure $column, mixed $operator = null, mixed $value = null, string $boolean = 'and')
 * @method static static|null find(mixed $id, array<mixed> $columns = ['*'])
 * @method static static findOrFail(mixed $id, array<mixed> $columns = ['*'])
 * @method static static create(array<string, mixed> $attributes = [])
 * @method static Builder<static> orderBy(string $column, string $direction = 'asc')
 */
abstract class Model
{
}
