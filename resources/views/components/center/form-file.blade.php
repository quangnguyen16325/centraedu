@props([
    'id',
    'name',
    'accept' => 'image/*',
    'chooseLabel' => 'Chọn tệp',
    'emptyLabel' => 'Chưa chọn tệp',
    'fileName' => null,
    'filled' => false,
    'multiple' => false,
    'dropEnabled' => false,
])

@php
    $displayName = $fileName ?: $emptyLabel;
    $isFilled = (bool) $filled || ($fileName !== null && $fileName !== '' && $fileName !== $emptyLabel);
@endphp

@once('center-form-file-assets')
    <link rel="stylesheet" href="/css/center-form-file.css?v=1.3">
    <script src="/js/center-form-file.js?v=1.2"></script>
@endonce

<div
    {{ $attributes->merge(['class' => 'center-form-file']) }}
    data-center-form-file
    data-empty-label="{{ $emptyLabel }}"
    @if($dropEnabled) data-drop-enabled="true" tabindex="0" role="button" @endif
>
    <input
        id="{{ $id }}"
        class="center-form-file__input"
        type="file"
        name="{{ $name }}"
        accept="{{ $accept }}"
        data-center-form-file-input
        @if($multiple) multiple @endif
    >
    <label class="center-form-file__btn" for="{{ $id }}">{{ $chooseLabel }}</label>
    <span class="center-form-file__name{{ $isFilled ? ' is-filled' : '' }}" data-center-form-file-name>{{ $displayName }}</span>
</div>
