@php
    use App\Services\Center\JftExamService;

    $translations = json_decode((string) ($promptQuestion->content_translations_json ?? ''), true);
    $languages = JftExamService::LANGUAGES;
    $available = [];

    foreach ($languages as $code => $label) {
        if (isset($translations[$code]) && is_string($translations[$code]) && trim($translations[$code]) !== '') {
            $available[$code] = render_safe_html($translations[$code]);
        }
    }

    $original = $promptQuestion->jft_original_prompt ?? null;
    $legacyPrompt = is_string($original) && str_starts_with(ltrim($original), '{') ? json_decode($original, true) : null;
    $originalHtml = $original === null ? $promptHtml : render_safe_html((string) ($legacyPrompt['question'] ?? $original));
@endphp
@if($available)
    <div data-jft-prompt data-default-language="{{ $promptQuestion->jft_prompt_language ?? 'original' }}">
        <div data-jft-prompt-default>{!! $promptHtml !!}</div>
        <div data-jft-prompt-selected hidden></div>
        <button type="button" class="et-question-tool" data-jft-open-languages aria-haspopup="dialog">
            <i class="fa fa-language" aria-hidden="true"></i> Ngôn ngữ câu hỏi
        </button>
        <template data-jft-language="original" data-label="Nội dung gốc">{!! $originalHtml !!}</template>
        @foreach($available as $code => $html)
            <template data-jft-language="{{ $code }}" data-label="{{ $languages[$code] }}">{!! $html !!}</template>
        @endforeach
    </div>
@else
    {!! $promptHtml !!}
@endif
