@once('center-form-select-assets')
    <link rel="stylesheet" href="/css/center-form-select.css?v=3">
    <script src="/js/center-form-select.js?v=3"></script>
@endonce

<div {{ $attributes->merge(['class' => 'center-form-select']) }} data-center-form-select>
    @if(!empty($label))
        <label class="center-form-select__label">{!! str_replace('*', '<span style="color:#ef4444;font-weight:bold;margin-left:2px;">*</span>', e($label)) !!}</label>
    @endif
    <select id="{{ $id }}" name="{{ $name }}" aria-label="{{ $label ?? $placeholder }}" @required($required)>
        @if($showPlaceholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $option)
            <option value="{{ $option['value'] }}" title="{{ $option['title'] }}" @selected($option['value'] === $selected) @foreach($option['attributes'] as $attribute => $attributeValue) {{ $attribute }}="{{ $attributeValue }}" @endforeach>{{ $option['label'] }}</option>
        @endforeach
    </select>
    <button type="button" class="center-form-select__button" aria-haspopup="listbox" aria-expanded="false">
        <span>{{ $selectedLabel }}</span>
        <i class="fa fa-chevron-down" aria-hidden="true"></i>
    </button>
    <div class="center-form-select__menu" role="listbox" hidden>
        @if($showPlaceholder)
            <button type="button" class="center-form-select__option {{ '' === $selected ? 'is-selected' : '' }}" data-value="" title="{{ $placeholder }}">{{ $placeholder }}</button>
        @endif
        @foreach($options as $option)
            <button type="button" class="center-form-select__option {{ $option['value'] === $selected ? 'is-selected' : '' }}" data-value="{{ $option['value'] }}" title="{{ $option['title'] }}" @foreach($option['attributes'] as $attribute => $attributeValue) {{ $attribute }}="{{ $attributeValue }}" @endforeach>{{ $option['label'] }}</button>
        @endforeach
    </div>
</div>
