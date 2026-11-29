@props([
    'type' => 'button',
    'variant' => 'secondary',
    'href' => null,
])

@once('center-form-button-assets')
    <link rel="stylesheet" href="/css/center-form-button.css?v=2">
@endonce

@if($href !== null)
    <a href="{{ $href }}" {{ $attributes->class(['center-form-button', 'center-form-button--'.$variant]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class(['center-form-button', 'center-form-button--'.$variant]) }}>{{ $slot }}</button>
@endif
