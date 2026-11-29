@props([
    'id',
    'name',
    'value' => null,
    'label' => null,
    'min' => null,
    'max' => null,
    'required' => false,
    'disabled' => false,
])

@php
    $visibleValue = '';
    if ($value) {
        $date = DateTime::createFromFormat('Y-m-d', $value);
        if ($date) {
            $visibleValue = $date->format('d/m/Y');
        } else {
            $visibleValue = $value;
        }
    }
@endphp

@once('center-form-date-assets')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.css">
    <link rel="stylesheet" href="/css/center-form-date.css?v=6.0">
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.5.3/air-datepicker.min.js"></script>
    <script src="/js/center-form-date.js?v=6.0"></script>
@endonce

<div {{ $attributes->merge(['class' => 'center-form-date']) }}>
    <input
        id="{{ $id }}_visible"
        type="text"
        class="center-form-date-visible"
        value="{{ $visibleValue }}"
        placeholder="dd/mm/yyyy"
        @disabled($disabled)
        aria-label="{{ $label ?? $name }}"
    >
    <input
        id="{{ $id }}"
        type="hidden"
        name="{{ $name }}"
        value="{{ $value }}"
        @required($required)
        @disabled($disabled)
        data-center-form-date-input
        @if($min) data-min="{{ $min }}" @endif
        @if($max) data-max="{{ $max }}" @endif
    >
    <i class="fa fa-calendar" aria-hidden="true"></i>
</div>
