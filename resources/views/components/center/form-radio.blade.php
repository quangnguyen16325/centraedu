@props([
    'name',
    'options' => [],
    'selected' => null,
    'label' => null,
    'required' => false,
])

@php
    $selectedValue = (string) ($selected ?? '');
    $normalizedOptions = [];

    foreach ($options as $option) {
        $value = (string) data_get($option, 'value', '');
        $optionLabel = (string) data_get($option, 'label', '');

        $normalizedOptions[] = [
            'value' => $value,
            'label' => $optionLabel,
        ];
    }
@endphp

@once('center-form-radio-assets')
    <link rel="stylesheet" href="/css/center-form-radio.css?v=1.0">
@endonce

<div {{ $attributes->merge(['class' => 'center-form-radio']) }} data-center-form-radio>
    @if(!empty($label))
        <div class="center-form-radio__label">{{ $label }}</div>
    @endif
    <div class="center-form-radio__group" role="radiogroup" @if(!empty($label)) aria-label="{{ $label }}" @endif>
        @foreach($normalizedOptions as $index => $option)
            @php
                $optionId = $name . '-' . $index . '-' . md5($option['value']);
                $isChecked = $option['value'] === $selectedValue;
            @endphp
            <label class="center-form-radio__item{{ $isChecked ? ' is-checked' : '' }}" for="{{ $optionId }}">
                <input
                    id="{{ $optionId }}"
                    class="center-form-radio__input"
                    type="radio"
                    name="{{ $name }}"
                    value="{{ $option['value'] }}"
                    @checked($isChecked)
                    @required($required && $index === 0)
                >
                <span class="center-form-radio__control" aria-hidden="true"></span>
                <span class="center-form-radio__text">{{ $option['label'] }}</span>
            </label>
        @endforeach
    </div>
</div>
