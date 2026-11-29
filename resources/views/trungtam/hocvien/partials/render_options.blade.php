@php 
    $decodedOptions = json_decode($q->options_json ?? '[]', true) ?: [];
    $questionType = $q->loai ?? $q->type ?? null;
    $audioSrc = null;

    if ($questionType === 'AUDIO_CHON_TRANH' && isset($decodedOptions['options']) && is_array($decodedOptions['options'])) {
        $audioSrc = $decodedOptions['audio'] ?? null;
        $opts = $decodedOptions['options'];
    } else {
        $opts = $decodedOptions;
    }

    if(!is_array($opts) || empty($opts)) {
        // Fallback to legacy columns
        $opts = [];
        if(!empty($q->dap_an_a)) $opts[] = ['label' => 'A', 'text' => $q->dap_an_a];
        if(!empty($q->dap_an_b)) $opts[] = ['label' => 'B', 'text' => $q->dap_an_b];
        if(!empty($q->dap_an_c)) $opts[] = ['label' => 'C', 'text' => $q->dap_an_c];
        if(!empty($q->dap_an_d)) $opts[] = ['label' => 'D', 'text' => $q->dap_an_d];
    }

    if($audioSrc && !str_starts_with($audioSrc, 'http') && !str_starts_with($audioSrc, '/storage/')) {
        $audioSrc = '/storage/' . ltrim($audioSrc, '/');
    }
@endphp
@if($audioSrc && empty($hideAudio))
    <div style="margin-bottom:14px;background:#fff7ed;border:1px solid #fdba74;border-radius:12px;padding:12px 14px">
        <div style="font-size:12px;font-weight:700;color:#9a3412;margin-bottom:8px"><i class="fa fa-volume-up"></i> Nghe audio</div>
        <audio src="{{ $audioSrc }}" controls style="width:100%;height:40px"></audio>
    </div>
@endif
<div class="opt-grid">
    @foreach($opts as $optIdx => $opt)
        @if(!isset($opt['text'])) @continue @endif
        @php 
            $letter = $opt['label'] ?? chr(65 + $optIdx);
            $image = $opt['image'] ?? null;

            if($image && !str_starts_with($image, 'http') && !str_starts_with($image, '/storage/')) {
                $image = '/storage/' . ltrim($image, '/');
            }

            $ans = $myAnswers[$q->id] ?? null;
            $checked = false;
            if(is_array($ans)) $checked = in_array($letter, $ans);
            else $checked = ($ans == $letter);
        @endphp
        <label class="opt-label {{ $checked ? 'is-selected' : '' }}">
            <input type="{{ in_array($q->loai, ['CHON_NHIEU', 'NHIEU_LUA_CHON']) ? 'checkbox' : 'radio' }}" 
                   name="quiz_answers[{{ $q->id }}]{{ in_array($q->loai, ['CHON_NHIEU', 'NHIEU_LUA_CHON']) ? '[]' : '' }}" 
                   value="{{ $letter }}" 
                   {{ $checked ? 'checked' : '' }}
                   form="submitForm">
            <div class="opt-box"></div>
            <span class="opt-letter">{{ $letter }}.</span>
            <span class="opt-text">
                @if($image)
                    <img src="{{ $image }}" alt="Phương án {{ $letter }}" style="display:block;max-width:min(220px, 100%);max-height:150px;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:8px;object-fit:cover">
                @endif
                {!! $opt['text'] ?? '' !!}
            </span>
        </label>
    @endforeach
</div>
