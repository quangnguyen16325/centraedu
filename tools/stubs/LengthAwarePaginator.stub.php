<?php

namespace Illuminate\Contracts\Pagination;

use Illuminate\Support\Collection;
use IteratorAggregate;

/**
 * @template TItem
 * @extends IteratorAggregate<int, TItem>
 *
 * @method Collection<int, TItem> getCollection()
 * @method $this setCollection(Collection<int, TItem> $collection)
 * @method $this through(callable $callback)
 * @method Collection<int, mixed> pluck(string $column, ?string $key = null)
 * @method Collection<int, array<string, mixed>> linkCollection()
 */
interface LengthAwarePaginator extends IteratorAggregate
{
}
