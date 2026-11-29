@once
    <link rel="stylesheet" href="{{ asset('css/center-feedback-content.css') }}">
@endonce
@if(mb_strlen($text) > 180 || substr_count($text, "\n") > 3)
    <details class="feedback-content">
        <summary>
            <span class="feedback-content__preview">{{ mb_substr($text, 0, 180) }}…</span>
            <span class="feedback-content__more">Xem đầy đủ</span>
            <span class="feedback-content__less">Thu gọn</span>
        </summary>
        <div class="feedback-content__full" tabindex="0">{{ $text }}</div>
    </details>
@else
    <div class="feedback-content__short">{{ $text }}</div>
@endif
