<?php

namespace App\Traits;

use App\Support\NestedTreeCollection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait NestedTreeNodeTrait
{
    /**
     * Boot default nested-set column values for newly created nodes.
     *
     * @return void
     */
    public static function bootNestedTreeNodeTrait(): void
    {
        static::creating(static function ($model): void {
            if (null === $model->getAttribute('_lft')) {
                $model->setAttribute('_lft', 0);
            }

            if (null === $model->getAttribute('_rgt')) {
                $model->setAttribute('_rgt', 0);
            }
        });
    }

    /**
     * Return the parent key column name.
     *
     * @return string
     */
    public function getParentIdName(): string
    {
        return 'parent_id';
    }

    /**
     * Return the parent node relation.
     *
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(static::class, $this->getParentIdName());
    }

    /**
     * Return the child nodes relation.
     *
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(static::class, $this->getParentIdName());
    }

    /**
     * Create a tree-capable Eloquent collection instance.
     *
     * @param array<int, static> $models
     *
     * @return NestedTreeCollection<array-key, static>
     */
    public function newCollection(array $models = []): NestedTreeCollection
    {
        return new NestedTreeCollection($models);
    }
}
