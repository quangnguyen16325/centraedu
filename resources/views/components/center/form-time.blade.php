@props([
    'id',
    'name' => null,
    'value' => '00:00',
    'label' => 'Chọn giờ',
    'disabled' => false,
    'required' => false,
])

@once('center-form-time-assets')
    <link rel="stylesheet" href="{{ asset('css/center-form-time.css') }}?v={{ filemtime(public_path('css/center-form-time.css')) }}">
    <script src="{{ asset('js/center-form-time.js') }}?v={{ filemtime(public_path('js/center-form-time.js')) }}"></script>
@endonce

<div {{ $attributes->merge(['class' => 'center-form-time']) }} data-center-form-time>
    <input
        id="{{ $id }}"
        type="text"
        value="{{ $value }}"
        @if($name) name="{{ $name }}" @endif
        aria-label="{{ $label }}"
        aria-haspopup="dialog"
        inputmode="numeric"
        pattern="[0-2][0-9]:[0-5][0-9]"
        placeholder="HH:MM"
        @disabled($disabled)
        @required($required)
        data-center-form-time-input
    >
    <button type="button" aria-label="{{ $label }}" @disabled($disabled) data-center-form-time-trigger>
        <i class="fa fa-clock-o" aria-hidden="true"></i>
    </button>
</div>
