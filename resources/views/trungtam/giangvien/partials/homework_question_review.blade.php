@php
    $type = $question->loai ?? $question->type ?? '';
    $numberLabel = $number ?? null;
    $depth = $depth ?? 0;
    $answerValue = $answerMap[$question->id] ?? $answerMap[(string) $question->id] ?? null;

    $singleChoiceTypes = ['CHON_MOT', '1_LUA_CHON', 'AUDIO_CHON_TRANH'];
    $multiChoiceTypes = ['CHON_NHIEU', 'NHIEU_LUA_CHON'];
    $matchingTypes = ['MATCHING', 'NOI'];
    $essayTypes = ['TU_LUAN', 'ESSAY', 'TRA_LOI_NGAN', 'SHORT_ANSWER', 'TEXT', 'TL_DAI', 'TL_NGAN'];
    $audioTypes = ['GHI_AM', 'RECORDING'];
    $fileTypes = ['TAI_FILE', 'UPLOAD'];
    $complexTypes = ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'];
    $hotspotTypes = ['VUNG_NONG'];
    $displayQuestionText = in_array($type, $complexTypes, true)
        ? 'Hoàn thành nội dung câu hỏi bên dưới.'
        : ($question->noi_dung ?? '');

    $normalizeChoice = function ($value) {
        return strtoupper(trim((string) $value));
    };
    $normalizeText = function ($value) {
        return trim(mb_strtolower((string) $value));
    };

    $rawOptions = json_decode($question->options_json ?? '[]', true);
    $options = [];
    $rawChoiceOptions = is_array($rawOptions['options'] ?? null) ? $rawOptions['options'] : $rawOptions;
    $isListArray = is_array($rawChoiceOptions) && ($rawChoiceOptions === [] || array_keys($rawChoiceOptions) === range(0, count($rawChoiceOptions) - 1));

    if ($isListArray) {
        foreach ($rawChoiceOptions as $idx => $opt) {
            if (!is_array($opt) || !isset($opt['text'])) {
                continue;
            }

            $options[] = [
                'label' => $opt['label'] ?? chr(65 + $idx),
                'text' => $opt['text'] ?? '',
                'image' => $opt['image'] ?? '',
                'is_correct' => !empty($opt['is_correct']),
            ];
        }
    }

    if (empty($options)) {
        foreach (['a', 'b', 'c', 'd'] as $idx => $suffix) {
            $text = $question->{'dap_an_' . $suffix} ?? null;

            if (!filled($text)) {
                continue;
            }

            $label = chr(65 + $idx);
            $options[] = [
                'label' => $label,
                'text' => $text,
                'image' => '',
                'is_correct' => \Illuminate\Support\Str::contains(strtoupper((string) ($question->dap_an_dung ?? '')), $label),
            ];
        }
    }

    $selectedChoices = [];

    if (is_array($answerValue)) {
        $selectedChoices = collect($answerValue)
            ->filter(fn ($item) => filled($item))
            ->map($normalizeChoice)
            ->values()
            ->all();
    } elseif (filled($answerValue) && !is_array($answerValue)) {
        $selectedChoices = [$normalizeChoice($answerValue)];
    }

    $correctChoices = collect($options)
        ->filter(fn ($opt) => !empty($opt['is_correct']))
        ->pluck('label')
        ->map($normalizeChoice)
        ->values()
        ->all();

    if (empty($correctChoices) && filled($question->dap_an_dung ?? null)) {
        preg_match_all('/[A-Z]/', strtoupper((string) $question->dap_an_dung), $matches);
        $correctChoices = array_values(array_unique($matches[0] ?? []));
    }

    $audioConfig = json_decode($question->options_json ?? '{}', true) ?: [];
    $audioUrl = $audioConfig['audio'] ?? null;
    $answerRow = !empty($question->question_row_id)
        ? (($answerRows ?? collect())->get($question->question_row_id) ?: null)
        : null;
    $hasChildren = collect($question->children ?? [])->isNotEmpty();
    $isScoredQuestion = !$hasChildren && (!empty($question->resolved_submission_key) || !empty($question->question_row_id));
    $maxScore = (float) ($question->resolved_score ?? $question->score ?? 1);
    $isAutoQuestion = (int) ($question->resolved_auto_gradeable ?? $question->auto_gradeable ?? 0) === 1;
    $storedAutoScore = $question->resolved_awarded_score ?? $answerRow->final_score ?? $answerRow->auto_score ?? null;
    $displayScore = $isAutoQuestion
        ? ($storedAutoScore !== null ? (float) $storedAutoScore : 0.0)
        : ($question->resolved_manual_score ?? $answerRow->manual_score ?? '');

    $status = 'neutral';
    $badge = '';
    $complexContent = null;
    $hotspotData = null;

    if (in_array($type, array_merge($singleChoiceTypes, $multiChoiceTypes), true)) {
        $left = $selectedChoices;
        $right = $correctChoices;
        sort($left);
        sort($right);
        $status = ($left === $right && !empty($right)) ? 'correct' : 'incorrect';
        $badge = $status === 'correct' ? 'Chính xác' : 'Chưa đúng';
    } elseif (in_array($type, $matchingTypes, true)) {
        $pairs = json_decode($question->pairs_json ?? '[]', true) ?: [];
        $isCorrect = !empty($pairs);

        foreach ($pairs as $pairIdx => $pair) {
            $submitted = is_array($answerValue) ? ($answerValue[$pairIdx] ?? null) : null;

            if (($submitted ?? null) !== ($pair['right'] ?? null)) {
                $isCorrect = false;
                break;
            }
        }

        $status = $isCorrect ? 'correct' : 'incorrect';
        $badge = $status === 'correct' ? 'Chính xác' : 'Chưa đúng';
    } elseif (in_array($type, $complexTypes, true)) {
        $content = $question->noi_dung ?? '';
        $extracted = $audioConfig['extracted_answers'] ?? [];
        $isCorrect = true;
        $hasSubmitted = is_array($answerValue) && collect($answerValue)->contains(fn($item) => filled($item));

        if (preg_match_all('/\[([^\]]+)\]/', $content, $matches, PREG_OFFSET_CAPTURE)) {
            $offsetShift = 0;

            foreach ($matches[0] as $idx => $match) {
                $fullMatch = $match[0];
                $inner = $matches[1][$idx][0];
                $bid = 'b_' . $idx;
                $submitted = is_array($answerValue) ? trim((string) ($answerValue[$bid] ?? '')) : '';
                $correct = isset($extracted[$idx]) ? trim((string) $extracted[$idx]) : '';

                if ($correct === '') {
                    if (str_contains($inner, '|')) {
                        foreach (explode('|', $inner) as $piece) {
                            $piece = trim($piece);

                            if (str_starts_with($piece, '*')) {
                                $correct = trim(substr($piece, 1));
                                break;
                            }
                        }
                    } else {
                        $correct = trim($inner);
                    }
                }

                $rowCorrect = $normalizeText($submitted) === $normalizeText($correct);

                if (!$rowCorrect) {
                    $isCorrect = false;
                }

                $color = $rowCorrect ? '#059669' : '#dc2626';
                $replacement = '<span style="border-bottom:2px solid '.$color.';font-weight:700;color:'.$color.';padding:0 4px" title="Đáp án đúng: '.e($correct).'">'.e($submitted ?: '___').'</span>';

                if (!$rowCorrect && $correct !== '') {
                    $replacement .= ' <small style="color:#059669">('.e($correct).')</small>';
                }

                $content = substr_replace($content, $replacement, $match[1] + $offsetShift, strlen($fullMatch));
                $offsetShift += strlen($replacement) - strlen($fullMatch);
            }
        } else {
            $isCorrect = false;
        }

        $complexContent = $content;

        if (!$hasSubmitted) {
            $status = 'missing';
            $badge = 'Chưa trả lời';
        } else {
            $status = $isCorrect ? 'correct' : 'incorrect';
            $badge = $status === 'correct' ? 'Chính xác' : 'Chưa đúng';
        }
    } elseif (in_array($type, $hotspotTypes, true)) {
        $coords = $audioConfig['coords'] ?? [];
        $selectedX = is_array($answerValue) ? ($answerValue['x'] ?? null) : null;
        $selectedY = is_array($answerValue) ? ($answerValue['y'] ?? null) : null;
        $isCorrect = false;
        $hasSelection = $selectedX !== null && $selectedY !== null && $selectedX !== '' && $selectedY !== '';

        if ($hasSelection) {
            foreach ($coords as $coord) {
                if (sqrt(pow($selectedX - ($coord['x'] ?? 0), 2) + pow($selectedY - ($coord['y'] ?? 0), 2)) <= ($coord['r'] ?? 20)) {
                    $isCorrect = true;
                    break;
                }
            }
        }

        $hotspotData = [
            'image' => $audioConfig['image'] ?? null,
            'coords' => $coords,
            'selected_x' => $selectedX,
            'selected_y' => $selectedY,
        ];

        if (!$hasSelection) {
            $status = 'missing';
            $badge = 'Chưa chọn';
        } else {
            $status = $isCorrect ? 'correct' : 'incorrect';
            $badge = $isCorrect ? 'Đúng vùng' : 'Sai vùng';
        }
    } elseif ($type === 'AUDIO_TRAC_NGHIEM') {
        $badge = 'Audio';
    } elseif (in_array($type, $essayTypes, true)) {
        $status = filled($answerValue) ? 'submitted' : 'missing';
        $badge = filled($answerValue) ? 'Đã nộp tự luận' : 'Chưa trả lời';
    } elseif (in_array($type, $audioTypes, true)) {
        $status = filled($answerValue) ? 'submitted' : 'missing';
        $badge = filled($answerValue) ? 'Đã nộp ghi âm' : 'Chưa có ghi âm';
    } elseif (in_array($type, $fileTypes, true)) {
        $status = filled($answerValue) ? 'submitted' : 'missing';
        $badge = filled($answerValue) ? 'Đã nộp file' : 'Chưa có file';
    } else {
        $status = filled($answerValue) ? 'submitted' : 'missing';
        $badge = filled($answerValue) ? 'Đã trả lời' : 'Chưa trả lời';
    }

    if ($isAutoQuestion && $storedAutoScore === null) {
        $displayScore = $status === 'correct' ? $maxScore : 0.0;
    }
@endphp

<div class="review-question review-question-{{ $status }} {{ $depth > 0 ? 'is-child' : '' }}">
    <div class="review-question-head">
        <div class="review-question-title">
            @if($numberLabel !== null)
                <span class="review-q-num">{{ $numberLabel }}</span>
            @endif
            <div class="review-q-text">{!! $displayQuestionText !!}</div>
        </div>
        @if($badge)
            <span class="review-badge review-badge-{{ $status }}">{{ $badge }}</span>
        @endif
    </div>

    @if($type === 'AUDIO_CHON_TRANH' && $audioUrl)
        <div class="review-audio-wrap">
            <audio controls class="review-audio-player">
                <source src="{{ $audioUrl }}">
            </audio>
        </div>
    @endif

    @if($type === 'AUDIO_TRAC_NGHIEM')
        <div class="review-audio-wrap">
            @if($audioUrl)
                <audio controls class="review-audio-player">
                    <source src="{{ $audioUrl }}">
                </audio>
            @else
                <div class="review-empty">Không có file audio.</div>
            @endif
        </div>

        @foreach(($question->children ?? collect()) as $childIdx => $child)
            @include('trungtam.giangvien.partials.homework_question_review', [
                'question' => $child,
                'answerMap' => $answerMap,
                'number' => ($numberLabel !== null ? $numberLabel . '.' . ($childIdx + 1) : 'Câu con ' . ($childIdx + 1)),
                'depth' => $depth + 1,
            ])
        @endforeach

    @elseif(collect($question->children ?? [])->isNotEmpty())
        <div class="review-empty">Câu hỏi nhóm gồm {{ collect($question->children ?? [])->count() }} câu con.</div>

        @foreach(($question->children ?? collect()) as $childIdx => $child)
            @include('trungtam.giangvien.partials.homework_question_review', [
                'question' => $child,
                'answerMap' => $answerMap,
                'number' => ($numberLabel !== null ? $numberLabel . '.' . ($childIdx + 1) : 'Câu con ' . ($childIdx + 1)),
                'depth' => $depth + 1,
            ])
        @endforeach

    @elseif(in_array($type, array_merge($singleChoiceTypes, $multiChoiceTypes), true))
        <div class="review-options">
            @foreach($options as $opt)
                @php
                    $isSelected = in_array($normalizeChoice($opt['label']), $selectedChoices, true);
                    $isCorrectOption = !empty($opt['is_correct']);
                    $optionState = 'neutral';
                    if ($isSelected && $isCorrectOption) {
                        $optionState = 'correct';
                    } elseif ($isSelected && !$isCorrectOption) {
                        $optionState = 'wrong';
                    } elseif (!$isSelected && $isCorrectOption) {
                        $optionState = 'correct-outline';
                    }
                @endphp
                <div class="review-option review-option-{{ $optionState }}">
                    <div class="review-option-main">
                        <span class="review-option-icon">
                            @if(in_array($type, $multiChoiceTypes, true))
                                <i class="fa {{ $isSelected ? 'fa-check-square-o' : 'fa-square-o' }}"></i>
                            @else
                                <i class="fa {{ $isSelected ? 'fa-dot-circle-o' : 'fa-circle-o' }}"></i>
                            @endif
                        </span>
                        <span class="review-option-label">{{ $opt['label'] }}.</span>
                        <div class="review-option-text">
                            @if(!empty($opt['image']))
                                <img src="{{ $opt['image'] }}" alt="Phương án {{ $opt['label'] }}" style="display:block;max-width:220px;max-height:150px;border-radius:10px;border:1px solid #e2e8f0;margin-bottom:8px;object-fit:cover;background:#fff">
                            @endif
                            {!! $opt['text'] !!}
                        </div>
                    </div>
                    <div class="review-option-flags">
                        @if($isSelected && !$isCorrectOption)
                            <span class="flag-wrong"><i class="fa fa-times-circle"></i> Bạn chọn</span>
                        @endif
                        @if($isCorrectOption)
                            <span class="flag-correct"><i class="fa fa-check-circle"></i> Đáp án đúng</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    @elseif(in_array($type, $matchingTypes, true))
        @php $pairs = json_decode($question->pairs_json ?? '[]', true) ?: []; @endphp
        <div class="review-matching-grid">
            @foreach($pairs as $pairIdx => $pair)
                @php
                    $submitted = is_array($answerValue) ? ($answerValue[$pairIdx] ?? null) : null;
                    $rowCorrect = ($submitted ?? null) === ($pair['right'] ?? null);
                @endphp
                <div class="review-match-row {{ $rowCorrect ? 'is-correct' : 'is-wrong' }}">
                    <div class="review-match-left">{!! $pair['left'] ?? '' !!}</div>
                    <div class="review-match-arrow"><i class="fa fa-long-arrow-right"></i></div>
                    <div class="review-match-right">
                        <div>{{ $submitted ?: '(Chưa chọn)' }}</div>
                        @if(!$rowCorrect)
                            <small>Đúng: {!! $pair['right'] ?? '' !!}</small>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    @elseif(in_array($type, $complexTypes, true))
        <div class="review-manual-box" style="line-height:2.1;font-size:15px">
            {!! $complexContent ?: '<span class="review-empty">Không có dữ liệu để đối chiếu.</span>' !!}
        </div>

    @elseif(in_array($type, $hotspotTypes, true))
        <div class="review-manual-box">
            @if(!empty($hotspotData['image']))
                <div style="position:relative;display:inline-block;max-width:100%">
                    <img src="{{ $hotspotData['image'] }}" style="max-width:100%;border-radius:12px;border:1px solid #e2e8f0">
                    @foreach($hotspotData['coords'] as $coord)
                        <div style="position:absolute;left:{{ $coord['x'] ?? 0 }}%;top:{{ $coord['y'] ?? 0 }}%;width:{{ (($coord['r'] ?? 5) * 2) }}%;height:{{ (($coord['r'] ?? 5) * 2) }}%;border:2px dashed #10b981;border-radius:50%;transform:translate(-50%,-50%);pointer-events:none"></div>
                    @endforeach
                    @if($hotspotData['selected_x'] !== null && $hotspotData['selected_y'] !== null)
                        <div style="position:absolute;left:{{ $hotspotData['selected_x'] }}%;top:{{ $hotspotData['selected_y'] }}%;width:22px;height:22px;border:3px solid #2563eb;border-radius:50%;background:rgba(37,99,235,.25);transform:translate(-50%,-50%);pointer-events:none"></div>
                    @endif
                </div>
                <div style="margin-top:10px;font-size:12px;color:#64748b">
                    @if($hotspotData['selected_x'] !== null && $hotspotData['selected_y'] !== null)
                        Học viên chọn tại: X={{ $hotspotData['selected_x'] }}%, Y={{ $hotspotData['selected_y'] }}%
                    @else
                        Học viên chưa chọn điểm trên ảnh.
                    @endif
                </div>
            @else
                <div class="review-empty">Không có ảnh hotspot.</div>
            @endif
        </div>

    @elseif(in_array($type, $essayTypes, true))
        <div class="review-manual-box">
            {!! nl2br(e($answerValue ?: 'Học viên chưa nộp nội dung tự luận.')) !!}
        </div>

    @elseif(in_array($type, $audioTypes, true))
        <div class="review-manual-box">
            @if(filled($answerValue))
                <audio controls class="review-audio-player">
                    <source src="{{ $answerValue }}">
                </audio>
            @else
                <div class="review-empty">Học viên chưa nộp bản ghi âm.</div>
            @endif
        </div>

    @elseif(in_array($type, $fileTypes, true))
        <div class="review-manual-box">
            @if(filled($answerValue))
                <a href="{{ $answerValue }}" target="_blank" class="review-file-link">
                    <i class="fa fa-paperclip"></i> Mở file học viên đã nộp
                </a>
            @else
                <div class="review-empty">Học viên chưa nộp file.</div>
            @endif
        </div>

    @else
        <div class="review-manual-box">
            @if(is_array($answerValue))
                {{ json_encode($answerValue, JSON_UNESCAPED_UNICODE) }}
            @else
                {!! nl2br(e($answerValue ?: 'Học viên chưa trả lời.')) !!}
            @endif
        </div>
    @endif

    @if($isScoredQuestion)
        <div class="review-manual-box review-score-box {{ $isAutoQuestion ? 'is-auto' : '' }}">
            <div class="review-score-head">
                <div class="review-score-title">
                    Điểm câu {{ $numberLabel ?? '?' }}
                </div>
                <div class="review-score-status {{ $isAutoQuestion ? (((float) $displayScore > 0) ? 'is-positive' : 'is-negative') : '' }}">
                    {{ $isAutoQuestion ? (((float) $displayScore > 0) ? 'Tự chấm: đủ điểm' : 'Tự chấm: chưa có điểm') : 'Giáo viên chấm tay' }}
                </div>
            </div>

            <div class="review-score-row">
                <input
                    type="number"
                    form="homework-grade-form"
                    step="0.1"
                    min="0"
                    max="{{ $maxScore }}"
                    @if(!$isAutoQuestion && empty($readOnly))
                        name="manual_scores[{{ $question->resolved_submission_key ?? $question->submission_key ?? $question->id }}]"
                    @endif
                    value="{{ $displayScore }}"
                    class="form-control review-score-input {{ $isAutoQuestion ? (((float) $displayScore > 0) ? 'is-auto-success' : 'is-auto-empty') : '' }}"
                    @if(!$isAutoQuestion)
                        data-manual-score-input="1"
                        data-max-score="{{ $maxScore }}"
                    @endif
                    @if($isAutoQuestion || !empty($readOnly))
                        readonly
                    @endif
                    placeholder="0 - {{ $maxScore }}">
                <div class="review-score-meta">
                    Tối đa {{ number_format($maxScore, 2) }} điểm
                </div>
            </div>
        </div>
    @endif
</div>
