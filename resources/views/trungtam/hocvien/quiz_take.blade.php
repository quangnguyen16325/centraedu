@extends(request()->boolean('iframe') ? 'trungtam.hocvien.iframe_exam_master' : 'trungtam.center_sv_master')
@section("page_title", "Làm bài Quiz")
@section("content")
@php
    $previewMode = $previewMode ?? false;
    $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
    $previewBackUrl = $previewBackUrl ?? ($hvBase . '/quiz');
    $iframeMode = request()->boolean('iframe');
    $submitUrl = $previewMode ? '#' : ($hvBase . '/quiz/' . $quiz->id . '/nop' . ($iframeMode ? '?iframe=1' : ''));
@endphp
<style>
    .et-header {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.2);
    }

    .et-timer {
        background: rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 24px;
        font-weight: 700;
        font-family: 'JetBrains Mono', 'Courier New', monospace;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .et-timer.warning {
        background: rgba(239, 68, 68, 0.3);
        animation: pulse 1s infinite;
        border-color: #ef4444;
    }

    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    .et-question {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        padding: 30px;
        margin-bottom: 24px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .et-question:hover {
        border-color: #cbd5e1;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .et-question.answered {
        border-left: 6px solid #8b5cf6;
        border-color: #c4b5fd;
    }

    .et-question-num {
        display: inline-flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        background: #8b5cf6;
        color: #fff;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        margin-right: 12px;
    }

    .et-question-text {
        font-size: 17px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .et-option {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.2s;
        gap: 14px;
        position: relative;
        overflow: hidden;
    }

    .et-option:hover {
        background: #f8fafc;
        border-color: #8b5cf6;
        transform: translateX(4px);
    }

    .et-option.selected {
        background: #f5f3ff;
        border-color: #8b5cf6;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1);
    }

    .et-option input[type="radio"],
    .et-option input[type="checkbox"] {
        width: 20px;
        height: 20px;
        accent-color: #8b5cf6;
        cursor: pointer;
    }

    .et-option-label {
        font-size: 15px;
        color: #334155;
        flex: 1;
    }

    .matching-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 20px;
    }

    .match-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: stretch;
        background: #f8fafc;
        padding: 16px;
        border-radius: 14px;
        border: 1.5px dashed #e2e8f0;
    }

    .match-left {
        padding: 12px 16px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        color: #1e293b;
        display: flex;
        align-items: center;
    }

    .match-drop-zone {
        min-height: 50px;
        background: #fff;
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 8px;
        transition: all 0.2s;
        position: relative;
    }

    .match-drop-zone.dragover {
        background: #f5f3ff;
        border-color: #8b5cf6;
    }

    .match-pool {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding: 20px;
        background: #f1f5f9;
        border-radius: 14px;
        margin-bottom: 24px;
        min-height: 60px;
    }

    .match-item {
        padding: 10px 18px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        cursor: grab;
        font-size: 14px;
        font-weight: 500;
        color: #334155;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        user-select: none;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .match-item.sortable-ghost {
        opacity: 0.4;
        background: #8b5cf6;
        color: #fff;
    }

    .et-progress {
        background: #e2e8f0;
        border-radius: 20px;
        height: 8px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .et-progress-bar {
        background: linear-gradient(90deg, #8b5cf6, #d946ef);
        height: 100%;
        border-radius: 20px;
        transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .blank-input {
        border: none;
        border-bottom: 2px solid #cbd5e1;
        outline: none;
        padding: 0 8px;
        width: 120px;
        text-align: center;
        color: #8b5cf6;
        font-weight: 600;
        background: #f8fafc;
        border-radius: 4px;
        transition: all 0.2s;
    }

    .blank-input:focus {
        border-bottom-color: #8b5cf6;
        background: #f5f3ff;
    }

    .blank-select {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 2px 8px;
        outline: none;
        margin: 0 4px;
        background: #fff;
        cursor: pointer;
        color: #8b5cf6;
        font-weight: 600;
        transition: all 0.2s;
    }

    .blank-select:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.1);
    }

    .blank-drop-zone {
        display: inline-flex;
        min-width: 100px;
        min-height: 28px;
        border: 2px dashed #cbd5e1;
        border-radius: 6px;
        margin: 0 4px;
        vertical-align: middle;
        align-items: center;
        justify-content: center;
        background: #f8fafc;
        padding: 0 10px;
        transition: all 0.2s;
    }

    .blank-drop-zone.dragover {
        border-color: #8b5cf6;
        background: #f5f3ff;
    }

    .complex-content {
        line-height: 2.2;
        font-size: 16px;
        color: #1e293b;
    }

    .complex-pool {
        min-height: 50px;
        margin-top: 16px;
        border: 1.5px dashed #e2e8f0;
    }

    .hotspot-container {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
</style>

@if($previewMode)
<div style="margin-bottom:24px;padding:14px 18px;border-radius:14px;background:#fff7ed;border:1px solid #fdba74;color:#9a3412;font-size:13px;font-weight:600;display:flex;align-items:center;gap:10px">
    <i class="fa fa-eye"></i> CHẾ ĐỘ XEM TRƯỚC: Admin chỉ được xem và làm thử. Bài làm này không thể nộp và không được lưu vào hệ thống.
</div>
@endif

<form action="{{ $submitUrl }}" method="POST" id="quizForm" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="attempt_id" value="{{ $attemptId }}">

    <div class="et-header">
        <div>
            <h4 style="margin:0 0 4px;font-weight:700">{{ $quiz->title }}</h4>
            <p style="margin:0;opacity:.75;font-size:13px">{{ $quiz->ten_lop }} · {{ count($questions) }} câu · Đang làm
                quiz</p>
        </div>
        <div class="et-timer" id="timer">{{ $previewMode ? 'PREVIEW' : sprintf('%02d:%02d', floor($quiz->duration_minutes), 0) }}</div>
    </div>

    <div class="et-progress">
        <div class="et-progress-bar" id="progressBar" style="width:0%"></div>
    </div>
    <div style="font-size:12px;color:#64748b;margin-bottom:16px;text-align:right" id="progressText">Hoàn thành: 0/{{
        $questions->where('type', '!=', 'AUDIO_TRAC_NGHIEM')->count() }}</div>

    @php
    $topLevelQuestions = $questions->whereNull('parent_id');
    @endphp
    @foreach($topLevelQuestions as $i => $q)
    <div class="et-question" id="q-{{ $q->id }}">
        <div class="et-question-text">
            <span class="et-question-num">{{ $i + 1 }}</span>

            @if(!in_array($q->type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU']))
            {!! $q->content !!}
            @endif

        </div>

        @if($q->type === 'AUDIO_TRAC_NGHIEM')
        @php
        $opts = json_decode($q->options_json, true) ?: [];
        $audio = $opts['audio'] ?? null;
        $image = $opts['image'] ?? null;

        if ($image && !str_starts_with($image, 'http') && !str_starts_with($image, '/storage/')) {
            $image = '/storage/' . ltrim($image, '/');
        }

        $children = $questions->where('parent_id', $q->id);
        @endphp

        @if($image)
        <div
            style="margin-bottom:18px;background:#fff7ed;padding:18px;border-radius:16px;border:2px solid #fde68a;box-shadow:inset 0 2px 4px rgba(0,0,0,0.03);text-align:center">
            <div style="font-weight:700;margin-bottom:12px;color:#9a3412;display:flex;align-items:center;justify-content:center;gap:8px">
                <i class="fas fa-image" style="color:#f59e0b"></i>
                <span>Ảnh minh hoạ bài nghe</span>
            </div>
            <img src="{{ $image }}" alt="Ảnh minh hoạ câu nghe"
                style="max-width:100%;max-height:320px;border-radius:14px;object-fit:contain">
        </div>
        @endif

        @if($audio)
        <div
            style="margin-bottom:24px;background:#f1f5f9;padding:24px;border-radius:16px;border:2px solid #e2e8f0;box-shadow:inset 0 2px 4px rgba(0,0,0,0.03)">
            <div style="font-weight:700;margin-bottom:12px;color:#475569;display:flex;align-items:center;gap:8px">
                <i class="fas fa-volume-up" style="color:#8b5cf6"></i>
                <span>Trình phát Audio bài nghe:</span>
            </div>
            <audio src="{{ $audio }}" controls style="width:100%;height:45px"></audio>
        </div>
        @endif

        <div class="audio-children-container" style="display:flex;flex-direction:column;gap:20px">
            @foreach($children as $cIdx => $child)
            <div class="et-child-question" id="q-{{ $child->id }}"
                style="padding:20px;background:#fff;border-radius:14px;border:1px solid #f1f5f9;box-shadow:0 2px 10px rgba(0,0,0,0.02)">
                <div style="font-weight:700;margin-bottom:15px;color:#334155;font-size:16px;display:flex;gap:10px">
                    <span
                        style="background:#8b5cf6;color:#fff;width:24px;height:24px;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;font-size:12px;flex-shrink:0">{{
                        $cIdx + 1 }}</span>
                    <div style="flex:1">{!! $child->content !!}</div>
                </div>

                <div class="options-grid"
                    style="display:grid;grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));gap:12px">
                    @if($child->type === 'single' || $child->type === 'true_false' || $child->type === 'CHON_MOT')
                    @foreach($child->answers as $a)
                    <label class="et-option" onclick="selectOption(this, {{ $child->id }})" style="margin-bottom:0">
                        <input type="radio" name="answers[{{ $child->id }}]" value="{{ $a->id }}">
                        <span class="et-option-label">{{ $a->content }}</span>
                    </label>
                    @endforeach
                    @elseif($child->type === 'multiple' || $child->type === 'multiple_choice' || $child->type ===
                    'CHON_NHIEU')
                    @foreach($child->answers as $a)
                    <label class="et-option" onclick="selectOption(this, {{ $child->id }})" style="margin-bottom:0">
                        <input type="checkbox" name="answers[{{ $child->id }}][]" value="{{ $a->id }}">
                        <span class="et-option-label">{{ $a->content }}</span>
                    </label>
                    @endforeach
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @elseif($q->type === 'AUDIO_CHON_TRANH')
        @php
            $opts = json_decode($q->options_json, true) ?: [];
            $audio = $opts['audio'] ?? null;
            $pictureOptions = $opts['options'] ?? [];

            if ($audio && !str_starts_with($audio, 'http') && !str_starts_with($audio, '/storage/')) {
                $audio = '/storage/' . ltrim($audio, '/');
            }
        @endphp

        @if($audio)
        <div
            style="margin-bottom:24px;background:#f1f5f9;padding:24px;border-radius:16px;border:2px solid #e2e8f0;box-shadow:inset 0 2px 4px rgba(0,0,0,0.03)">
            <div style="font-weight:700;margin-bottom:12px;color:#475569;display:flex;align-items:center;gap:8px">
                <i class="fas fa-volume-up" style="color:#8b5cf6"></i>
                <span>Nghe audio rồi chọn bức tranh đúng:</span>
            </div>
            <audio src="{{ $audio }}" controls style="width:100%;height:45px"></audio>
        </div>
        @endif

        <div class="options-grid" style="display:grid;grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));gap:12px">
            @foreach($q->answers as $a)
                @php
                    $pictureOption = $pictureOptions[$loop->index] ?? [];
                    $image = $pictureOption['image'] ?? null;

                    if ($image && !str_starts_with($image, 'http') && !str_starts_with($image, '/storage/')) {
                        $image = '/storage/' . ltrim($image, '/');
                    }
                @endphp
                <label class="et-option" onclick="selectOption(this, {{ $q->id }})" style="margin-bottom:0;align-items:flex-start">
                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
                    <span class="et-option-label" style="display:block;width:100%">
                        @if($image)
                            <img src="{{ $image }}" alt="Phương án {{ $pictureOption['label'] ?? $loop->iteration }}" style="display:block;width:100%;max-height:170px;object-fit:cover;border-radius:12px;border:1px solid #e2e8f0;margin-bottom:10px;background:#fff">
                        @endif
                        {!! $a->content !!}
                    </span>
                </label>
            @endforeach
        </div>

        @elseif($q->type === 'single' || $q->type === 'true_false')
        @foreach($q->answers as $a)
        <label class="et-option" onclick="selectOption(this, {{ $q->id }})">
            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
            <span class="et-option-label">{{ $a->content }}</span>
        </label>
        @endforeach

        @elseif($q->type === 'multiple' || $q->type === 'multiple_choice')
        @foreach($q->answers as $a)
        <label class="et-option" onclick="selectOption(this, {{ $q->id }})">
            <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $a->id }}">
            <span class="et-option-label">{{ $a->content }}</span>
        </label>
        @endforeach

        @elseif($q->type === 'short_answer')
        <div style="margin-top:8px">
            <input type="text" name="answers[{{ $q->id }}]" class="form-control" placeholder="Nhập câu trả lời ngắn..."
                style="border-radius:12px;border:1.5px solid #e2e8f0;padding:14px 20px;font-size:15px"
                oninput="checkInputAnswered({{ $q->id }}, this)">
        </div>

        @elseif($q->type === 'long_answer')
        <div style="margin-top:8px">
            <textarea name="answers[{{ $q->id }}]" class="form-control" rows="4"
                placeholder="Nhập câu trả lời chi tiết..."
                style="border-radius:12px;border:1.5px solid #e2e8f0;padding:14px 20px;font-size:15px;resize:vertical"
                oninput="checkInputAnswered({{ $q->id }}, this)"></textarea>
        </div>

        @elseif($q->type === 'matching')
        @php
        $leftItems = $q->answers;
        $rightPool = $q->answers->shuffle();
        @endphp
        <div class="matching-wrapper" id="matching-{{ $q->id }}">
            <p style="font-size:13px;color:#64748b;margin-bottom:12px;font-style:italic"><i
                    class="fa fa-info-circle"></i> Kéo các đáp án ở ô bên dưới và thả vào vị trí tương ứng bên phải của
                mỗi câu hỏi.</p>
            <div class="match-pool" id="pool-{{ $q->id }}" data-question="{{ $q->id }}">
                @foreach($rightPool as $rp)
                <div class="match-item" data-id="{{ $rp->id }}">{{ $rp->match_content ?? $rp->content }}</div>
                @endforeach
            </div>
            <div class="matching-container">
                @foreach($leftItems as $a)
                <div class="match-row">
                    <div class="match-left">{{ $a->content }}</div>
                    <div class="match-drop-zone" id="drop-{{ $q->id }}-{{ $a->id }}" data-answer-id="{{ $a->id }}"
                        data-question="{{ $q->id }}">
                        <span style="color:#94a3b8;font-size:12px">Thả đáp án ở đây</span>
                        <input type="hidden" name="answers[{{ $q->id }}][{{ $a->id }}]"
                            id="input-{{ $q->id }}-{{ $a->id }}" value="">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        @elseif($q->type === 'DIEN_KHYET' || $q->type === 'KEO_THA' || $q->type === 'CHON_TU_DROP' || $q->type ===
        'KEO_THA_CHU')
        @php
        $opts = json_decode($q->options_json, true);
        $content = $opts['content'] ?? $q->content;
        $blanks = $opts['blanks'] ?? [];
        $poolOptions = [];

        if (empty($blanks) && preg_match_all('/\[([^\]]+)\]/', $content, $matches, PREG_OFFSET_CAPTURE)) {
        $offsetShift = 0;
        foreach ($matches[0] as $idx => $match) {
        $fullMatch = $match[0];
        $inner = $matches[1][$idx][0];
        $bid = "b_" . $idx;
        $replacement = '';

        $isChoice = str_contains($inner, '|');
        $parts = $isChoice ? array_map('trim', explode('|', $inner)) : [$inner];
        $currentBlankOptions = [];

        foreach($parts as $p) {
        $isCorrect = str_starts_with($p, '*');
        $val = $isCorrect ? substr($p, 1) : $p;
        $currentBlankOptions[] = $val;
        $poolOptions[] = $val;
        }

        if ($q->type === 'CHON_TU_DROP' || ($isChoice && ($q->type === 'DIEN_KHYET'))) {
        $replacement = '<select name="answers['.$q->id.']['.$bid.']" class="blank-select"
            onchange="checkComplexAnswered('.$q->id.')">
            <option value="">Chọn...</option>';
            foreach($currentBlankOptions as $o) $replacement .= '<option value="'.e($o).'">'.e($o).'</option>';
            $replacement .= '
        </select>';
        } elseif ($q->type === 'KEO_THA' || $q->type === 'KEO_THA_CHU') {
        $replacement = '<div class="blank-drop-zone" data-bid="'.$bid.'" data-qid="'.$q->id.'"><span
                style="font-size:10px;color:#94a3b8">Thả...</span></div><input type="hidden"
            name="answers['.$q->id.']['.$bid.']" id="blank-input-'.$bid.'">';
        } else {
        $replacement = '<input type="text" name="answers['.$q->id.']['.$bid.']" class="blank-input"
            oninput="checkComplexAnswered('.$q->id.')" placeholder="...">';
        }

        $content = substr_replace($content, $replacement, $match[1] + $offsetShift, strlen($fullMatch));
        $offsetShift += strlen($replacement) - strlen($fullMatch);
        }
        } else {
        foreach($blanks as $b) {
        $bid = $b['id'];
        $replacement = '';
        $currentBlankOptions = $b['options'] ?? [$b['correct'] ?? ''];
        foreach($currentBlankOptions as $o) $poolOptions[] = $o;

        if ($q->type === 'DIEN_KHYET') {
        $replacement = '<input type="text" name="answers['.$q->id.']['.$bid.']" class="blank-input"
            oninput="checkComplexAnswered('.$q->id.')" placeholder="...">';
        } elseif ($q->type === 'CHON_TU_DROP') {
        $replacement = '<select name="answers['.$q->id.']['.$bid.']" class="blank-select"
            onchange="checkComplexAnswered('.$q->id.')">
            <option value="">Chọn...</option>';
            foreach($currentBlankOptions as $o) $replacement .= '<option value="'.e($o).'">'.e($o).'</option>';
            $replacement .= '
        </select>';
        } else {
        $replacement = '<div class="blank-drop-zone" data-bid="'.$bid.'" data-qid="'.$q->id.'"><span
                style="font-size:10px;color:#94a3b8">Thả...</span></div><input type="hidden"
            name="answers['.$q->id.']['.$bid.']" id="blank-input-'.$bid.'">';
        }
        $content = str_replace($b['placeholder'] ?? "[placeholder]", $replacement, $content);
        }
        }

        if (isset($opts['extra_distractors'])) {
        $dist = explode('|', $opts['extra_distractors']);
        foreach($dist as $d) if(trim($d)) $poolOptions[] = trim($d);
        }

        $poolOptions = array_unique($poolOptions);
        shuffle($poolOptions);
        @endphp
        <div class="complex-content">{!! $content !!}</div>
        @if($q->type === 'KEO_THA' || $q->type === 'KEO_THA_CHU')
        <div class="match-pool complex-pool" data-qid="{{ $q->id }}">
            @foreach($poolOptions as $ao) <div class="match-item">{{ $ao }}</div> @endforeach
        </div>
        @endif

        @elseif($q->type === 'VUNG_NONG')
        @php $opts = json_decode($q->options_json, true); @endphp
        <div class="hotspot-container" style="position:relative;display:inline-block;cursor:crosshair"
            onclick="markHotspot(event, {{ $q->id }})">
            <img src="{{ $opts['image'] ?? '' }}" style="max-width:100%;border-radius:12px">
            <div id="hotspot-marker-{{ $q->id }}"
                style="position:absolute;width:20px;height:20px;border:3px solid #ef4444;border-radius:50%;display:none;transform:translate(-50%,-50%);pointer-events:none">
            </div>
            <input type="hidden" name="answers[{{ $q->id }}][x]" id="hs-x-{{ $q->id }}">
            <input type="hidden" name="answers[{{ $q->id }}][y]" id="hs-y-{{ $q->id }}">
        </div>

        @elseif($q->type === 'TAI_FILE')
        <input type="file" name="answers[{{ $q->id }}]" class="form-control"
            onchange="checkInputAnswered({{ $q->id }}, this)">

        @elseif($q->type === 'GHI_AM')

        @php
            $opts = json_decode($q->options_json, true) ?: [];
            $sampleAudio = $opts['sample_audio'] ?? null;

            if ($sampleAudio && !str_starts_with($sampleAudio, 'http') && !str_starts_with($sampleAudio, '/storage/')) {
                $sampleAudio = '/storage/' . ltrim($sampleAudio, '/');
            }

        @endphp

        @if($sampleAudio)
        <div style="margin-bottom:12px;background:#fff7ed;border:1px solid #fdba74;border-radius:12px;padding:12px 14px">
            <div style="font-size:12px;font-weight:700;color:#9a3412;margin-bottom:8px"><i class="fa fa-headphones"></i> Audio mẫu</div>
            <audio src="{{ $sampleAudio }}" controls style="width:100%;height:40px"></audio>
        </div>
        @endif
        <div class="audio-recorder" data-qid="{{ $q->id }}">
            <button type="button" class="btn btn-default" onclick="startRecording({{ $q->id }})"><i
                    class="fa fa-microphone"></i> Ghi âm</button>
            <div class="recording-status" style="display:none">Đang ghi...</div>
        </div>
        @endif
    </div>
    @endforeach

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:24px;padding:20px 0">
        <a href="{{ $previewBackUrl }}" style="color:#64748b;text-decoration:none;font-size:14px">← Quay lại danh sách</a>
        <button type="submit" {{ $previewMode ? 'disabled' : '' }}
            style="padding:14px 32px;border-radius:12px;font-size:15px;font-family:Arial,'Helvetica Neue',sans-serif;font-weight:700;letter-spacing:0;border:none;cursor:pointer;background:linear-gradient(135deg,#8b5cf6,#7c3aed);color:#fff;box-shadow:0 10px 15px -3px rgba(139, 92, 246, 0.3);transition:all .2s"
            onclick="return confirm('Bạn chắc chắn muốn nộp bài quiz?')">
            <i class="fa fa-paper-plane" style="margin-right:8px"></i> {{ $previewMode ? 'Admin chỉ được xem' : 'Nộp bài làm' }}
        </button>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
    @php
    $startTime = isset($attempt) ? strtotime($attempt -> started_at) : time();
    $now = time();
    $elapsed = $now - $startTime;
    $durationSeconds = $quiz -> duration_minutes * 60;
    $remaining = $durationSeconds - $elapsed;

    if ($remaining < 0) $remaining = 0;
    @endphp

    let totalSeconds = {{ $previewMode ? 0 : $remaining }};
    const timerEl = document.getElementById('timer');
    @if(!$previewMode)
    const interval = setInterval(function () {
        if (totalSeconds <= 0) {
            clearInterval(interval);
            alert('⏰ Hết giờ! Bài làm sẽ được tự động nộp.');
            document.getElementById('quizForm').submit();
            return;
        }
        totalSeconds--;
        const m = Math.floor(totalSeconds / 60);
        const s = totalSeconds % 60;
        timerEl.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;

        if (totalSeconds <= 60) timerEl.classList.add('warning');
    }, 1000);
    @endif

    const totalQ = {{ $questions-> where('type', '!=', 'AUDIO_TRAC_NGHIEM') -> count() }};

    function selectOption(el, qId) {
        const questionDiv = document.getElementById('q-' + qId);
        const input = el.querySelector('input');

        if (input.type === 'radio') {
            questionDiv.querySelectorAll('.et-option').forEach(opt => opt.classList.remove('selected'));
        }

        el.classList.add('selected');

        setTimeout(function () {
            questionDiv.classList.add('answered');
            updateProgress();
        }, 50);
    }

    function updateProgress() {
        const answeredCount = document.querySelectorAll('.et-question.answered, [id^="q-"].answered').length;
        document.getElementById('progressBar').style.width = (answeredCount / totalQ * 100) + '%';
        document.getElementById('progressText').textContent = 'Hoàn thành: ' + answeredCount + '/' + totalQ;
    }

    function checkInputAnswered(qId, el) {
        const qDiv = document.getElementById('q-' + qId);
        if (el.value.trim().length > 0) qDiv.classList.add('answered');
        else qDiv.classList.remove('answered');
        updateProgress();
    }

    function checkComplexAnswered(qId) {
        const qDiv = document.getElementById('q-' + qId);
        let answered = true;
        qDiv.querySelectorAll('.blank-input').forEach(i => { if (!i.value.trim()) answered = false; });
        qDiv.querySelectorAll('.blank-select').forEach(s => { if (!s.value) answered = false; });
        qDiv.querySelectorAll('input[id^="blank-input-"]').forEach(i => { if (!i.value) answered = false; });
        if (answered) qDiv.classList.add('answered'); else qDiv.classList.remove('answered');
        updateProgress();
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if($previewMode)
        document.getElementById('quizForm').addEventListener('submit', function (event) {
            event.preventDefault();
            alert('Admin chỉ được xem và làm thử, không thể nộp bài.');
        });
        @endif

        // Sortable for matching
        document.querySelectorAll('.match-pool:not(.complex-pool)').forEach(pool => {
            new Sortable(pool, {
                group: { name: 'match-' + pool.dataset.question, pull: 'clone', put: true },
                animation: 150,
                ghostClass: 'sortable-ghost',
                sort: false
            });
        });

        document.querySelectorAll('.match-drop-zone:not(.blank-drop-zone)').forEach(zone => {
            new Sortable(zone, {
                group: 'match-' + zone.dataset.question, animation: 150, maxItems: 1,
                onAdd: function (evt) {
                    if (zone.children.length > 3) {
                        zone.querySelectorAll('.match-item').forEach((item, idx) => { if (item !== evt.item) item.remove(); });
                    }
                    const answerId = evt.item.dataset.id;
                    const qId = zone.dataset.question;
                    const rowId = zone.dataset.answerId;
                    document.getElementById('input-' + qId + '-' + rowId).value = answerId;
                    checkMatchingAnswered(qId);
                    if (zone.querySelector('span')) zone.querySelector('span').style.display = 'none';
                },
                onRemove: function (evt) {
                    const qId = zone.dataset.question;
                    const rowId = zone.dataset.answerId;
                    document.getElementById('input-' + qId + '-' + rowId).value = '';
                    checkMatchingAnswered(qId);
                    if (zone.querySelectorAll('.match-item').length === 0) if (zone.querySelector('span')) zone.querySelector('span').style.display = 'block';
                }
            });
        });

        // Sortable for complex blanks
        document.querySelectorAll('.complex-pool').forEach(pool => {
            new Sortable(pool, {
                group: { name: 'complex-' + pool.dataset.qid, pull: 'clone', put: true },
                animation: 150,
                ghostClass: 'sortable-ghost',
                sort: false
            });
        });

        document.querySelectorAll('.blank-drop-zone').forEach(zone => {
            new Sortable(zone, {
                group: 'complex-' + zone.dataset.qid, animation: 150, maxItems: 1,
                onAdd: function (evt) {
                    if (zone.children.length > 2) {
                        const firstItem = zone.querySelector('.match-item');
                        if (firstItem && firstItem !== evt.item) firstItem.remove();
                    }
                    const text = evt.item.textContent.trim();
                    const bid = zone.dataset.bid;
                    document.getElementById('blank-input-' + bid).value = text;
                    checkComplexAnswered(zone.dataset.qid);
                    if (zone.querySelector('span')) zone.querySelector('span').style.display = 'none';
                },
                onRemove: function (evt) {
                    const bid = zone.dataset.bid;
                    document.getElementById('blank-input-' + bid).value = '';
                    checkComplexAnswered(zone.dataset.qid);
                    if (zone.querySelectorAll('.match-item').length === 0) {
                        if (zone.querySelector('span')) zone.querySelector('span').style.display = 'block';
                    }
                }
            });
        });
    });

    function checkMatchingAnswered(qId) {
        const qDiv = document.getElementById('q-' + qId);
        const hiddens = qDiv.querySelectorAll('input[type="hidden"]');
        const all = Array.from(hiddens).every(i => i.value !== '');
        if (all) qDiv.classList.add('answered'); else qDiv.classList.remove('answered');
        updateProgress();
    }

    // Audio recording
    let mediaRecorder;
    let audioChunks = [];
    async function startRecording(qId) {
        const btn = event.currentTarget;
        const status = btn.nextElementSibling;

        if (mediaRecorder && mediaRecorder.state === "recording") {
            mediaRecorder.stop();
            btn.innerHTML = '<i class="fa fa-microphone"></i> Ghi âm lại';
            btn.classList.remove('btn-danger'); btn.classList.add('btn-default');
            status.style.display = 'none';
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            mediaRecorder = new MediaRecorder(stream);
            audioChunks = [];
            mediaRecorder.ondataavailable = (e) => { audioChunks.push(e.data); };
            mediaRecorder.onstop = async () => {
                const audioBlob = new Blob(audioChunks, { type: 'audio/wav' });
                const reader = new FileReader();
                reader.readAsDataURL(audioBlob);
                reader.onloadend = () => {
                    const base64Audio = reader.result;
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden'; hiddenInput.name = `answers[${qId}]`;
                    hiddenInput.value = base64Audio;
                    const existing = document.querySelector(`input[name="answers[${qId}]"]`);
                    if (existing) existing.remove();
                    btn.closest('.audio-recorder').appendChild(hiddenInput);
                    document.getElementById('q-' + qId).classList.add('answered');
                    updateProgress();
                };
            };
            mediaRecorder.start();
            btn.innerHTML = '<i class="fa fa-stop"></i> Dừng ghi';
            btn.classList.remove('btn-default'); btn.classList.add('btn-danger');
            status.style.display = 'inline-block';
            status.innerHTML = '<span class="text-danger"><i class="fa fa-circle fa-beat"></i> Đang ghi...</span>';
        } catch (err) { alert("Không thể truy cập micro."); }
    }

    function markHotspot(event, qId) {
        const container = event.currentTarget;
        const rect = container.getBoundingClientRect();
        const x = ((event.clientX - rect.left) / rect.width) * 100;
        const y = ((event.clientY - rect.top) / rect.height) * 100;
        document.getElementById('hs-x-' + qId).value = x.toFixed(2);
        document.getElementById('hs-y-' + qId).value = y.toFixed(2);
        const marker = document.getElementById('hotspot-marker-' + qId);
        marker.style.left = x + '%'; marker.style.top = y + '%'; marker.style.display = 'block';
        document.getElementById('q-' + qId).classList.add('answered');
        updateProgress();
    }
</script>
@endsection
