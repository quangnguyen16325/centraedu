@once('center-searchable-select-assets')
    <link rel="stylesheet" href="/css/center-searchable-select.css?v={{ filemtime(public_path('css/center-searchable-select.css')) }}">
    <script src="/js/center-searchable-select.js?v={{ filemtime(public_path('js/center-searchable-select.js')) }}"></script>
@endonce

<div {{ $attributes->merge(['class' => 'center-ss']) }} data-center-searchable-select>
    @if(!empty($label))
        <label for="{{ $id }}" class="center-ss__label">{!! str_replace('*', '<span style="color:#ef4444;font-weight:bold;margin-left:2px;">*</span>', e($label)) !!}</label>
    @endif
    <select id="{{ $id }}" name="{{ $name }}" aria-label="{{ $label ?? $placeholder }}" @required($required)>
        @if($showPlaceholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $option)
            <option value="{{ $option['value'] }}" title="{{ $option['title'] }}" data-keywords="{{ mb_strtolower($option['keywords']) }}" @selected($option['value'] === $selected) @foreach($option['attributes'] as $attribute => $attributeValue) {{ $attribute }}="{{ $attributeValue }}" @endforeach>{{ $option['label'] }}</option>
        @endforeach
    </select>
    <button type="button" class="center-ss__button" aria-haspopup="listbox" aria-expanded="false">
        <span>{{ $selectedLabel }}</span>
        <i class="fa fa-chevron-down" aria-hidden="true"></i>
    </button>
    <div class="center-ss__menu" role="listbox" hidden>
        <div class="center-ss__search">
            <i class="fa fa-search" aria-hidden="true"></i>
            <input type="text" class="center-ss__search-input" placeholder="{{ $searchPlaceholder }}" autocomplete="off">
        </div>
        <div class="center-ss__options">
            @if($showPlaceholder)
                <button type="button" class="center-ss__option {{ '' === $selected ? 'is-selected' : '' }}" data-value="" data-keywords="{{ mb_strtolower($placeholder) }}" title="{{ $placeholder }}">{{ $placeholder }}</button>
            @endif
            @foreach($options as $option)
                <button type="button" class="center-ss__option {{ $option['value'] === $selected ? 'is-selected' : '' }}" data-value="{{ $option['value'] }}" data-keywords="{{ mb_strtolower($option['keywords']) }}" title="{{ $option['title'] }}" @foreach($option['attributes'] as $attribute => $attributeValue) {{ $attribute }}="{{ $attributeValue }}" @endforeach>{{ $option['label'] }}</button>
            @endforeach
        </div>
        <div class="center-ss__empty" hidden>{{ $emptyText }}</div>
    </div>
</div>
