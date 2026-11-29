<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;

/**
 * @template TKey of array-key
 * @template TModel of Model
 *
 * @extends EloquentCollection<TKey, TModel>
 */
class NestedTreeCollection extends EloquentCollection
{
    /**
     * Fill parent and children relations for every node in the collection.
     *
     * @return $this
     */
    public function linkNodes(): static
    {
        if ($this->isEmpty()) {
            return $this;
        }

        $first = $this->first();
        $parentKey = method_exists($first, 'getParentIdName') ? $first->getParentIdName() : 'parent_id';
        $groupedNodes = $this->groupBy($parentKey);

        /** @var Model $node */
        foreach ($this->items as $node) {
            $parentId = $node->getAttribute($parentKey);

            if (!$parentId) {
                $node->setRelation('parent', null);
            }

            $children = $groupedNodes->get($node->getKey(), []);

            /** @var Model $child */
            foreach ($children as $child) {
                $child->setRelation('parent', $node);
            }

            $node->setRelation('children', EloquentCollection::make($children));
        }

        return $this;
    }

    /**
     * Build a nested tree collection from flat node records.
     *
     * @param mixed $root
     *
     * @return static<int, TModel>
     */
    public function toTree(mixed $root = false): static
    {
        if ($this->isEmpty()) {
            return new static();
        }

        $this->linkNodes();

        $first = $this->first();
        $parentKey = method_exists($first, 'getParentIdName') ? $first->getParentIdName() : 'parent_id';
        $rootId = $this->resolveRootNodeId($root, $parentKey);
        /** @var array<int, TModel> $items */
        $items = [];

        /** @var TModel $node */
        foreach ($this->items as $node) {
            if ($node->getAttribute($parentKey) == $rootId) {
                $items[] = $node;
            }
        }

        return new static($items);
    }

    /**
     * Build a flattened tree preserving parent-before-children depth order.
     *
     * @param mixed $root
     *
     * @return static
     */
    public function toFlatTree(mixed $root = false): static
    {
        $result = new static();

        if ($this->isEmpty()) {
            return $result;
        }

        $first = $this->first();
        $parentKey = method_exists($first, 'getParentIdName') ? $first->getParentIdName() : 'parent_id';
        $groupedNodes = $this->groupBy($parentKey);
        $rootId = $this->resolveRootNodeId($root, $parentKey);

        $traverse = static function (mixed $parentId) use (&$traverse, $groupedNodes, $result): void {
            foreach ($groupedNodes->get($parentId, []) as $node) {
                $result->push($node);
                $traverse($node->getKey());
            }
        };

        $traverse($rootId);

        return $result;
    }

    /**
     * Determine the root parent identifier for tree construction.
     *
     * @param mixed $root
     * @param string $parentKey
     *
     * @return mixed
     */
    protected function resolveRootNodeId(mixed $root, string $parentKey): mixed
    {
        if ($root instanceof Model) {
            return $root->getKey();
        }

        if (false !== $root) {
            return $root;
        }

        $leastLft = null;
        $resolvedRoot = null;

        /** @var Model $node */
        foreach ($this->items as $node) {
            $lft = $node->getAttribute('_lft');

            if (null === $leastLft || (null !== $lft && $lft < $leastLft)) {
                $leastLft = $lft;
                $resolvedRoot = $node->getAttribute($parentKey);
            }
        }

        return $resolvedRoot;
    }
}
