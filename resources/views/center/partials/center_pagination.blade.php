@props([
    'paginator',
    'query' => request()->query(),
    'itemLabel' => 'mục',
])

<x-center.pagination :paginator="$paginator" :query="$query" :item-label="$itemLabel" />
