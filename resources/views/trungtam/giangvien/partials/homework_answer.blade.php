@php
    $questionType = $question->loai ?? $question->type ?? null;
    $correctAnswer = $question->dap_an_dung ?? null;
    $answerValue = $answer ?? null;
    $manualTypes = ['TU_LUAN', 'ESSAY', 'TRA_LOI_NGAN', 'SHORT_ANSWER', 'TEXT', 'TL_DAI', 'TL_NGAN', 'GHI_AM', 'RECORDING', 'TAI_FILE', 'UPLOAD'];
    $audioExts = ['.mp3', '.wav', '.webm', '.ogg', '.m4a'];
@endphp

<div class="ans-box">
    <span style="font-weight:700; color:var(--text-muted)">Học viên trả lời:</span>

    @if(is_array($answerValue))
        @if(count($answerValue) > 0)
            <ul class="ans-list">
                @foreach($answerValue as $key => $value)
                    @if(filled($value))
                        <li>
                            @if(is_string($value) && filter_var($value, FILTER_VALIDATE_URL))
                                @if(\Illuminate\Support\Str::contains($value, $audioExts))
                                    <audio controls style="width:100%;max-width:360px;display:block;margin-top:6px">
                                        <source src="{{ $value }}">
                                    </audio>
                                @else
                                    <a href="{{ $value }}" target="_blank">Mở tệp đã nộp</a>
                                @endif
                            @else
                                @if(!is_numeric($key))
                                    <strong>{{ $key }}:</strong>
                                @endif
                                {{ $value }}
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        @else
            <span style="color:#94a3b8; margin-left:5px">—</span>
        @endif
    @elseif(filled($answerValue))
        @if(is_string($answerValue) && filter_var($answerValue, FILTER_VALIDATE_URL))
            @if(\Illuminate\Support\Str::contains($answerValue, $audioExts))
                <audio controls style="width:100%;max-width:360px;display:block;margin-top:10px">
                    <source src="{{ $answerValue }}">
                </audio>
            @else
                <div style="margin-top:8px">
                    <a href="{{ $answerValue }}" target="_blank">Mở tệp đã nộp</a>
                </div>
            @endif
        @else
            <div style="color:var(--accent); font-weight:800; margin-top:8px; white-space:pre-wrap">{{ $answerValue }}</div>
        @endif
    @else
        <span style="color:#94a3b8; margin-left:5px">—</span>
    @endif

    @if(filled($correctAnswer) && !in_array($questionType, $manualTypes, true))
        <div style="margin-top:8px; padding-top:8px; border-top:1px dashed #cbd5e1; font-size:12px">
            <b style="color:var(--success)">Đáp án đúng: {{ $correctAnswer }}</b>
        </div>
    @endif
</div>
