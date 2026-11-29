<?php

namespace Illuminate\Support;

/**
 * @template TKey of array-key
 *
 * @template-covariant TValue
 */
class Collection
{
    /**
     * @param callable(TValue, TKey): mixed $callback
     *
     * @return $this
     */
    public function transform(callable $callback)
    {
    }
}
