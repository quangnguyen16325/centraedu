<?php

namespace Illuminate\Database\Eloquent;

use Illuminate\Support\Collection as BaseCollection;

/**
 * @template TKey of array-key
 * @template TModel of Model
 *
 * @extends BaseCollection<TKey, TModel>
 *
 * @method array<int, mixed> toTree()
 */
class Collection extends BaseCollection
{
}
