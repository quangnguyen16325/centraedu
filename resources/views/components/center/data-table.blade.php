@props([
    'tableClass' => '',
    'wrapperClass' => '',
    'tableId' => '',
    'minWidth' => 1400,
    'layout' => 'fixed',
    'label' => 'Bảng dữ liệu',
    'skipDatatables' => true,
])

<link rel="stylesheet" href="/css/center-data-table.css">
<script src="/js/center-data-table.js" defer></script>

<div {{ $attributes->class(['center-data-table-wrap', $wrapperClass]) }} tabindex="0" role="region" aria-label="{{ $label }}">
    <table @if($tableId) id="{{ $tableId }}" @endif class="center-data-table {{ $tableClass }}" style="--center-data-table-min-width: {{ (int)$minWidth }}px; table-layout: {{ $layout }}" @if($skipDatatables) data-skip-datatables="true" @endif>
        <thead>
            {{ $head }}
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
