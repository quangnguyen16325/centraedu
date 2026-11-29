@php
    $renderTakeHtml = function ($value): string {
        return render_safe_html((string) ($value ?? ''));
    };
    $answerLabel = function (int $index): string {
        return (string) ($index + 1);
    };
    $qAnswers = collect($q->answers ?? []);
    if ($qAnswers->isEmpty() && is_string($q->content ?? null) && str_starts_with(trim($q->content), '{')) {
        $decodedContent = json_decode($q->content, true);
        if (is_array($decodedContent) && isset($decodedContent['question'], $decodedContent['options']) && is_array($decodedContent['options'])) {
            $q->content = (string) $decodedContent['question'];
            $correctIdx = isset($decodedContent['answer']) ? (int) $decodedContent['answer'] : -1;
            $qAnswers = collect(array_values($decodedContent['options']))->map(fn ($optText, $idx) => (object) [
                'id' => $idx + 1,
                'question_id' => $q->id,
                'content' => (string) $optText,
                'match_content' => null,
                'is_correct' => ($idx === $correctIdx ? 1 : 0),
                'sort_order' => $idx + 1,
            ]);
            $q->answers = $qAnswers;
        }
    }
    $rawQType = trim((string) ($q->type ?? ''));
    $qType = match (strtoupper($rawQType)) {
        'SINGLE', 'CHON_MOT', 'TRAC_NGHIEM', 'TN1', '1_LUA_CHON' => 'single',
        'TRUE_FALSE', 'DUNG_SAI' => 'true_false',
        'MULTIPLE', 'CHON_NHIEU', 'TN2', 'NHIEU_LUA_CHON' => 'multiple',
        'MULTIPLE_CHOICE' => ($qAnswers->where('is_correct', 1)->count() > 1 ? 'multiple' : 'single'),
        'MATCHING', 'NOI' => 'matching',
        'SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU', 'TU_LUAN_NGAN' => 'short_answer',
        'LONG_ANSWER', 'ESSAY', 'TL_DAI', 'DICH_DOAN', 'TU_LUAN', 'TU_LUAN_DAI' => 'long_answer',
        '' => ($qAnswers->isNotEmpty() ? ($qAnswers->where('is_correct', 1)->count() > 1 ? 'multiple' : 'single') : 'long_answer'),
        default => $rawQType,
    };
    $questionContent = $renderTakeHtml($q->content ?? '');
    $audioSeekLockEnabled = $audioSeekLockEnabled ?? false;
    $audioMaxPlays = $audioMaxPlays ?? 0;
    $nestedChildren = in_array($qType, ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true)
        ? collect($childrenByParent[$q->id] ?? [])->values()
        : collect();
    $isNestedParent = in_array($qType, ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'], true) && $nestedChildren->isNotEmpty();
    $supportsClearSelection = in_array($qType, ['single', 'true_false', 'AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true);
    $normalizeTakeMediaUrl = function ($value): ?string {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return null;
        }

        if (!str_starts_with($value, 'http') && !str_starts_with($value, '/storage/')) {
            return '/storage/' . ltrim($value, '/');
        }

        return $value;
    };
    $resolveQuestionSupportMedia = function ($question) use ($normalizeTakeMediaUrl): array {
        $opts = json_decode($question->options_json ?? '[]', true) ?: [];
        $image = trim((string) ($question->group_file ?? ''));
        $audio = isset($opts['audio']) && is_string($opts['audio']) ? trim($opts['audio']) : '';

        if ($image === '' && isset($opts['image']) && is_string($opts['image'])) {
            $image = trim($opts['image']);
        }

        return [
            'image' => $normalizeTakeMediaUrl($image),
            'audio' => $normalizeTakeMediaUrl($audio),
        ];
    };
    $sharedAudioRegistry = $sharedAudioRegistry ?? null;
    $orderedGroupMedia = json_decode((string) ($q->group_media_files ?? '[]'), true) ?: [];
    $defaultSupportMedia = $resolveQuestionSupportMedia($q);
    $defaultSupportImage = empty($orderedGroupMedia) ? ($defaultSupportMedia['image'] ?? null) : null;

    $getDisplayAnswers = function($q) use ($qType) {
        $opts = json_decode($q->options_json ?? '[]', true) ?: [];
        $fallbackOptions = [];
        
        if (in_array($qType, ['AUDIO_CHON_TRANH', 'CHON_HINH_ANH'], true)) {
            if (isset($opts['options']) && is_array($opts['options'])) {
                $fallbackOptions = $opts['options'];
            } elseif (is_array($opts) && !isset($opts['audio'])) {
                $fallbackOptions = $opts;
            }
        }

        if (!empty($fallbackOptions) && ($q->answers->isEmpty() || count($fallbackOptions) > 0)) {
            $answers = $q->answers->values();
            return collect($fallbackOptions)->map(function($opt, $idx) use ($answers) {
                $ans = $answers->get($idx);
                return (object)[
                    'id' => $ans->id ?? $idx,
                    'content' => $ans->content ?? $opt['text'] ?? $opt['content'] ?? '',
                    'is_correct' => $ans->is_correct ?? !empty($opt['is_correct']),
                    'image' => $opt['image'] ?? null
                ];
            });
        }
        
        return $q->answers;
    };
@endphp
<div class="et-question{{ $isNestedParent ? ' et-audio-group' : '' }}" id="q-{{ $q->id }}" @if(!empty($stepGroupId)) data-step-group-member="{{ $stepGroupId }}" @endif @unless($isNestedParent) data-question-number="{{ $displayNumber }}" @endunless @if(in_array($qType, ['AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH'], true)) data-audio-sticky-root @endif>
    @unless($isNestedParent)
    <div class="et-question-text">
        <span class="et-question-num">{{ $displayNumber }}</span>
        <div class="et-question-content">
            @if(!in_array($qType, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU']))
                @if($isJftSingleQuestion ?? false)
                    @include('trungtam.hocvien.partials.jft_question_prompt', ['promptQuestion' => $q, 'promptHtml' => $questionContent])
                @else
                    {!! $questionContent !!}
                @endif
            @endif
            @if($qType === 'AUDIO_TRAC_NGHIEM')<span style="display:inline-block;background:#ede9fe;color:#6d28d9;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Audio trắc nghiệm</span>@endif
            @if($qType === 'DOC_DOAN_TRAC_NGHIEM')<span style="display:inline-block;background:#dbeafe;color:#1d4ed8;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Đọc đoạn văn</span>@endif
            @if($qType === 'short_answer')<span style="display:inline-block;background:#fef3c7;color:#b45309;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Trả lời ngắn</span>
            @elseif(in_array($qType, ['long_answer', 'essay'], true))<span style="display:inline-block;background:#fce7f3;color:#be185d;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Tự luận</span>
            @elseif($qType === 'multiple')<span style="display:inline-block;background:#e0e7ff;color:#4338ca;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Chọn nhiều</span>
            @elseif($qType === 'DIEN_KHYET' || $qType === 'KEO_THA' || $qType === 'CHON_TU_DROP' || $qType === 'KEO_THA_CHU')<span style="display:inline-block;background:#dcfce7;color:#15803d;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Điền khuyết/Kéo thả</span>
            @elseif($qType === 'VUNG_NONG')<span style="display:inline-block;background:#fee2e2;color:#b91c1c;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-left:8px">Vùng nóng</span>
            @endif
        </div>
    </div>
    <div class="et-question-tools">
        <button type="button" class="et-question-tool" data-flag-toggle data-question-id="{{ $q->id }}" aria-pressed="false">
            <i class="fa fa-flag"></i>
            <span data-flag-label>Đánh dấu xem lại</span>
        </button>
        @if($supportsClearSelection)
        <button type="button" class="et-question-tool" data-clear-answer data-question-id="{{ $q->id }}">
            <i class="fa fa-eraser"></i>
            <span>Bỏ chọn</span>
        </button>
        @endif
    </div>
    @endunless

    @foreach($orderedGroupMedia as $mediaIndex => $media)
        @php
            $mediaPath = (string) ($media['path'] ?? '');
            $mediaUrl = $normalizeTakeMediaUrl($mediaPath);
            $mediaExt = strtolower(pathinfo(parse_url($mediaPath, PHP_URL_PATH) ?: $mediaPath, PATHINFO_EXTENSION));
        @endphp
        @if($mediaUrl)
            <div class="et-question-support-media et-question-support-media--ordered" style="margin:12px 0">
                @if(in_array($mediaExt, ['jpg', 'jpeg', 'png'], true))
                    <img src="{{ $mediaUrl }}" alt="Tệp minh họa {{ $mediaIndex + 1 }}" class="et-question-support-media-image et-preview-zoomable">
                @elseif($mediaExt === 'mp3')
                    @include('trungtam.hocvien.partials.exam_audio_player', [
                        'audioSrc' => $mediaUrl,
                        'playerId' => 'exam-group-media-' . $q->id . '-' . $mediaIndex,
                        'audioSeekLockEnabled' => $audioSeekLockEnabled,
                        'audioMaxPlays' => $audioMaxPlays,
                    ])
                @elseif($mediaExt === 'mp4')
                    <video controls src="{{ $mediaUrl }}" style="max-width:100%;max-height:320px"></video>
                @endif
            </div>
        @endif
    @endforeach

    @if($qType === 'AUDIO_TRAC_NGHIEM')
        @php
            $opts = json_decode($q->options_json ?? '[]', true) ?: [];
            $audioSrc = $opts['audio'] ?? null;
            $imageSrc = $opts['image'] ?? null;
            $shouldRenderAudioCard = true;

            if ($imageSrc && !str_starts_with($imageSrc, 'http') && !str_starts_with($imageSrc, '/storage/')) {
                $imageSrc = '/storage/' . ltrim($imageSrc, '/');
            }

            if ($audioSrc && !str_starts_with($audioSrc, 'http') && !str_starts_with($audioSrc, '/storage/')) {
                $audioSrc = '/storage/' . ltrim($audioSrc, '/');
            }

            if ($audioSrc && isset($shouldRenderSharedAudio) && is_callable($shouldRenderSharedAudio)) {
                $shouldRenderAudioCard = $shouldRenderSharedAudio($audioSrc, $sharedAudioRegistry);
            }
        @endphp

        @if($shouldRenderAudioCard)
            <div class="et-audio-sticky-placeholder" data-audio-sticky-placeholder hidden></div>
            <div class="et-audio-card et-audio-sticky-media" data-audio-sticky-media style="margin-top:{{ $isNestedParent ? '0' : '18px' }}">
                <div class="et-audio-card-head">
                    <div class="et-audio-card-heading">
                        <span class="et-audio-card-icon"><i class="fa fa-headphones"></i></span>
                        <div>
                            <div class="et-audio-title">{!! $questionContent !!}</div>
                            <div class="et-audio-subtitle">Nghe audio rồi trả lời các câu hỏi bên dưới.</div>
                        </div>
                    </div>
                    @if($nestedChildren->isNotEmpty())
                    <span class="et-audio-count">{{ $nestedChildren->count() }} câu con</span>
                    @endif
                </div>

                @if($imageSrc)
                <div class="et-audio-illustration">
                    <img src="{{ $imageSrc }}" alt="Minh hoạ câu nghe" class="et-audio-illustration-image et-preview-zoomable">
                </div>
                @endif

                @if($audioSrc)
                <div class="et-audio-player-card">
                    <div class="et-audio-player-label">
                        <i class="fa fa-volume-up"></i>
                        <span>Trình phát audio</span>
                    </div>
                    @include('trungtam.hocvien.partials.exam_audio_player', [
                        'audioSrc' => $audioSrc,
                        'playerId' => 'exam-audio-' . $q->id,
                        'audioSeekLockEnabled' => $audioSeekLockEnabled,
                        'audioMaxPlays' => $audioMaxPlays,
                    ])
                </div>
                @endif
            </div>
        @endif

        @if($nestedChildren->isNotEmpty())
            <div style="display:flex;flex-direction:column;gap:16px">
                @foreach($nestedChildren as $audioChildIndex => $child)
                    @php
                        $childAnswers = collect($child->answers ?? []);
                        $isChildMultiple = in_array($child->type, ['multiple', 'CHON_NHIEU'], true)
                            || ($child->type === 'multiple_choice' && $childAnswers->where('is_correct', 1)->count() > 1);
                    @endphp
                    <div class="et-question et-child-question" id="q-{{ $child->id }}" data-question-number="{{ $displayNumber + $audioChildIndex }}" style="margin:0;border:1px solid #e2e8f0;border-radius:16px;padding:18px 18px 14px;background:#fff;box-shadow:none">
                        <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:14px">
                            <span style="width:32px;height:32px;border-radius:10px;background:var(--to-primary, #0D1830);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">{{ $displayNumber + $audioChildIndex }}</span>
                            <div style="font-size:16px;font-weight:500;line-height:1.75;color:#111827;flex:1;font-family:inherit">
                                @if($isJftSingleQuestion ?? false)
                                    @include('trungtam.hocvien.partials.jft_question_prompt', ['promptQuestion' => $child, 'promptHtml' => $renderTakeHtml($child->content ?? '')])
                                @else
                                    {!! $renderTakeHtml($child->content ?? '') !!}
                                @endif
                                <div class="et-question-tools">
                                    <button type="button" class="et-question-tool" data-flag-toggle data-question-id="{{ $child->id }}" aria-pressed="false">
                                        <i class="fa fa-flag"></i>
                                        <span data-flag-label>Đánh dấu xem lại</span>
                                    </button>
                                    @if(!$isChildMultiple)
                                    <button type="button" class="et-question-tool" data-clear-answer data-question-id="{{ $child->id }}">
                                        <i class="fa fa-eraser"></i>
                                        <span>Bỏ chọn</span>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($isChildMultiple)
                            <div class="et-option-list">
                                @foreach($childAnswers as $answerIndex => $a)
                                <label class="et-option" onclick="selectOption(this, {{ $child->id }})" style="margin-bottom:0">
                                    <input type="checkbox" name="answers[{{ $child->id }}][]" value="{{ $a->id }}">
                                    <div class="et-option-label">
                                        <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                                        <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        @else
                            <div class="et-option-list">
                                @foreach($childAnswers as $answerIndex => $a)
                                <label class="et-option" onclick="selectOption(this, {{ $child->id }})" style="margin-bottom:0">
                                    <input type="radio" name="answers[{{ $child->id }}]" value="{{ $a->id }}">
                                    <div class="et-option-label">
                                        <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                                        <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            @elseif($q->answers->isNotEmpty())
            <div class="et-option-list">
                @foreach($q->answers as $answerIndex => $a)
                <label class="et-option" onclick="selectOption(this, {{ $q->id }})" style="margin-bottom:0">
                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
                    <div class="et-option-label">
                        <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                        <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
                    </div>
                </label>
                @endforeach
            </div>
            @else
            <div style="font-size:13px;color:#7c2d12;background:#fff7ed;border:1px dashed #fdba74;border-radius:14px;padding:12px 14px">
                <i class="fa fa-exclamation-triangle"></i> Câu audio này hiện chưa có lựa chọn hoặc câu con kèm theo để hiển thị.
            </div>
        @endif

    @elseif($qType === 'DOC_DOAN_TRAC_NGHIEM')
        <div style="margin-top:{{ $isNestedParent ? '0' : '18px' }};border-radius:18px;border:1px solid var(--to-primary-border, #e2e8f0);background:linear-gradient(180deg,var(--to-primary-soft, #f8fafc),#ffffff);padding:18px 18px 16px;box-shadow:0 10px 24px rgba(13,24,48,.05)">
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;flex-wrap:wrap;margin-bottom:14px">
                @if($nestedChildren->isNotEmpty())
                <span style="font-size:11px;font-weight:800;padding:6px 10px;border-radius:999px;background:var(--to-primary-soft, #f1f5f9);color:var(--to-primary, #0D1830)">{{ $nestedChildren->count() }} câu con</span>
                @endif
            </div>

            <div class="et-rich-content" style="margin-bottom:16px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:16px">
                {!! $questionContent !!}
            </div>

            @if($nestedChildren->isNotEmpty())
            <div style="display:flex;flex-direction:column;gap:16px">
                @foreach($nestedChildren as $passageChildIndex => $child)
                    @php
                        $childAnswers = collect($child->answers ?? []);
                        $isChildMultiple = in_array($child->type, ['multiple', 'CHON_NHIEU'], true)
                            || ($child->type === 'multiple_choice' && $childAnswers->where('is_correct', 1)->count() > 1);
                    @endphp
                    <div class="et-question et-child-question" id="q-{{ $child->id }}" data-question-number="{{ $displayNumber + $passageChildIndex }}" style="margin:0;border:1px solid #e2e8f0;border-radius:16px;padding:18px 18px 14px;background:#fff;box-shadow:none">
                        <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:14px">
                            <span style="width:32px;height:32px;border-radius:10px;background:var(--to-primary, #0D1830);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">{{ $displayNumber + $passageChildIndex }}</span>
                            <div style="font-size:16px;font-weight:500;line-height:1.75;color:#111827;flex:1;font-family:inherit">
                                @if($isJftSingleQuestion ?? false)
                                    @include('trungtam.hocvien.partials.jft_question_prompt', ['promptQuestion' => $child, 'promptHtml' => $renderTakeHtml($child->content ?? '')])
                                @else
                                    {!! $renderTakeHtml($child->content ?? '') !!}
                                @endif
                                <div class="et-question-tools">
                                    <button type="button" class="et-question-tool" data-flag-toggle data-question-id="{{ $child->id }}" aria-pressed="false">
                                        <i class="fa fa-flag"></i>
                                        <span data-flag-label>Đánh dấu xem lại</span>
                                    </button>
                                    @if(!$isChildMultiple)
                                    <button type="button" class="et-question-tool" data-clear-answer data-question-id="{{ $child->id }}">
                                        <i class="fa fa-eraser"></i>
                                        <span>Bỏ chọn</span>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($isChildMultiple)
                            <div class="et-option-list">
                                @foreach($childAnswers as $answerIndex => $a)
                                <label class="et-option" onclick="selectOption(this, {{ $child->id }})" style="margin-bottom:0">
                                    <input type="checkbox" name="answers[{{ $child->id }}][]" value="{{ $a->id }}">
                                    <div class="et-option-label">
                                        <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                                        <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        @else
                            <div class="et-option-list">
                                @foreach($childAnswers as $answerIndex => $a)
                                <label class="et-option" onclick="selectOption(this, {{ $child->id }})" style="margin-bottom:0">
                                    <input type="radio" name="answers[{{ $child->id }}]" value="{{ $a->id }}">
                                    <div class="et-option-label">
                                        <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                                        <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            @endif
        </div>

    @elseif($qType === 'AUDIO_CHON_TRANH' || $qType === 'CHON_HINH_ANH')
        @php
            $supportMedia = $resolveQuestionSupportMedia($q);
            $audioSrc = $supportMedia['audio'] ?? null;
            $supportImage = empty($orderedGroupMedia) ? ($supportMedia['image'] ?? null) : null;
            $shouldRenderAudioCard = true;

            if ($qType === 'AUDIO_CHON_TRANH' && $audioSrc && isset($shouldRenderSharedAudio) && is_callable($shouldRenderSharedAudio)) {
                $shouldRenderAudioCard = $shouldRenderSharedAudio($audioSrc, $sharedAudioRegistry);
            }
        @endphp

        @if($qType === 'AUDIO_CHON_TRANH' && $audioSrc && $shouldRenderAudioCard)
            <div class="et-audio-sticky-placeholder" data-audio-sticky-placeholder hidden></div>
            <div class="et-audio-card et-audio-card--compact et-audio-sticky-media" data-audio-sticky-media style="margin-bottom:30px">
                <div class="et-audio-card-head">
                    <div class="et-audio-card-heading">
                        <span class="et-audio-card-icon"><i class="fa fa-headphones"></i></span>
                        <div>
                            <div class="et-audio-title">{!! $questionContent !!}</div>
                            <div class="et-audio-subtitle">Nghe audio rồi chọn hình đúng.</div>
                        </div>
                    </div>
                </div>
                @include('trungtam.hocvien.partials.exam_audio_player', [
                    'audioSrc' => $audioSrc,
                    'playerId' => 'exam-audio-' . $q->id,
                    'audioSeekLockEnabled' => $audioSeekLockEnabled,
                    'audioMaxPlays' => $audioMaxPlays,
                ])
            </div>
        @endif

        @if($supportImage)
        <div class="et-question-support-media{{ $qType === 'CHON_HINH_ANH' ? ' et-question-support-media--centered' : '' }}">
            <img src="{{ $supportImage }}" alt="Hình ảnh mô tả câu hỏi" class="et-question-support-media-image et-preview-zoomable{{ $qType === 'CHON_HINH_ANH' ? ' et-question-support-media-image--large' : '' }}">
        </div>
        @endif

        <div class="et-picture-options{{ $qType === 'CHON_HINH_ANH' ? ' et-picture-options--four-up' : '' }}">
            @foreach($getDisplayAnswers($q) as $answerIndex => $a)
                @php
                    $imageSrc = $a->image ?? null;

                    if ($imageSrc && !str_starts_with($imageSrc, 'http') && !str_starts_with($imageSrc, '/storage/')) {
                        $imageSrc = '/storage/' . ltrim($imageSrc, '/');
                    }
                @endphp
                <label class="et-picture-option" for="q-{{ $q->id }}-{{ $a->id }}" onclick="selectOption(this, {{ $q->id }})">
                    <input type="radio" name="answers[{{ $q->id }}]" id="q-{{ $q->id }}-{{ $a->id }}" value="{{ $a->id }}" @if(($submittedAnswers[$q->id] ?? null) == $a->id) checked @endif>
                    <div class="et-picture-card{{ $qType === 'CHON_HINH_ANH' ? ' et-picture-card--compact' : '' }}">
                        @if($imageSrc)
                            <div class="et-picture-img-wrap">
                                <img src="{{ $imageSrc }}" alt="Option {{ $answerIndex + 1 }}">
                            </div>
                        @endif
                        <div class="et-picture-footer">
                            <span class="et-option-letter">{{ $answerIndex + 1 }}</span>
                            <span class="et-option-text">{!! $renderTakeHtml($a->content) !!}</span>
                        </div>
                    </div>
                </label>
            @endforeach
        </div>

    @elseif($qType === 'single' || $qType === 'true_false')
        @if($defaultSupportImage)
        <div class="et-question-support-media et-question-support-media--centered">
            <img src="{{ $defaultSupportImage }}" alt="Hình ảnh mô tả câu hỏi" class="et-question-support-media-image et-question-support-media-image--large et-preview-zoomable">
        </div>
        @endif
        <div class="et-option-list">
        @foreach($q->answers as $answerIndex => $a)
        <label class="et-option" onclick="selectOption(this, {{ $q->id }})">
            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
            <div class="et-option-label">
                <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
            </div>
        </label>
        @endforeach
        </div>

    @elseif($qType === 'multiple')
        @if($defaultSupportImage)
        <div class="et-question-support-media et-question-support-media--centered">
            <img src="{{ $defaultSupportImage }}" alt="Hình ảnh mô tả câu hỏi" class="et-question-support-media-image et-question-support-media-image--large et-preview-zoomable">
        </div>
        @endif
        <div class="et-option-list">
        @foreach($q->answers as $answerIndex => $a)
        <label class="et-option" onclick="selectOption(this, {{ $q->id }})">
            <input type="checkbox" name="answers[{{ $q->id }}][]" value="{{ $a->id }}">
            <div class="et-option-label">
                <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
            </div>
        </label>
        @endforeach
        </div>

    @elseif($qType === 'short_answer')
        <div style="margin-top:8px">
            <textarea name="answers[{{ $q->id }}]" class="form-control" rows="2" placeholder="Nhập câu trả lời ngắn..." style="border-radius:12px;border:1.5px solid #e2e8f0;padding:12px 16px;font-size:15px;resize:vertical" oninput="checkInputAnswered({{ $q->id }}, this)"></textarea>
        </div>

    @elseif(in_array($qType, ['long_answer', 'essay'], true))
        <div style="margin-top:8px">
            <div class="et-editor-shell">
                <div class="et-editor-toolbar">
                    <span class="et-editor-label">Vùng soạn thảo</span>
                    <span class="et-editor-tip">Viết câu trả lời chi tiết</span>
                </div>
                <textarea name="answers[{{ $q->id }}]" class="et-editor-input" rows="8" placeholder="Nhập câu trả lời chi tiết..." oninput="checkInputAnswered({{ $q->id }}, this)"></textarea>
            </div>
        </div>

    @elseif($qType === 'matching')
        @php
            $leftItems = $q->answers;
            $rightPool = $q->answers->shuffle();
        @endphp
        <div class="matching-wrapper" id="matching-{{ $q->id }}">
            <p style="font-size:13px;color:#64748b;margin-bottom:12px;font-style:italic"><i class="fa fa-info-circle"></i> Kéo các đáp án ở ô bên dưới và thả vào vị trí tương ứng bên phải của mỗi câu hỏi.</p>

            <div class="match-pool" id="pool-{{ $q->id }}" data-question="{{ $q->id }}">
                @foreach($rightPool as $rp)
                    <div class="match-item" data-id="{{ $rp->id }}">{!! $renderTakeHtml($rp->match_content ?? $rp->content) !!}</div>
                @endforeach
            </div>

            <div class="matching-container">
                @foreach($leftItems as $a)
                <div class="match-row">
                    <div class="match-left">{!! $renderTakeHtml($a->content) !!}</div>
                    <div class="match-drop-zone" id="drop-{{ $q->id }}-{{ $a->id }}" data-answer-id="{{ $a->id }}" data-question="{{ $q->id }}">
                        <span class="drop-placeholder" style="color:#94a3b8;font-size:12px">Thả đáp án ở đây</span>
                        <input type="hidden" name="answers[{{ $q->id }}][{{ $a->id }}]" id="input-{{ $q->id }}-{{ $a->id }}" value="">
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    @elseif($qType === 'DIEN_KHYET' || $qType === 'KEO_THA' || $qType === 'CHON_TU_DROP' || $qType === 'KEO_THA_CHU')
        @php
            $opts = json_decode($q->options_json ?? '[]', true) ?: [];
            $content = render_safe_html($opts['content'] ?? $q->content);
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
                        $val = html_entity_decode($isCorrect ? substr($p, 1) : $p, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $currentBlankOptions[] = $val;
                        $poolOptions[] = $val;
                    }

                    if ($qType === 'CHON_TU_DROP' || ($isChoice && ($qType === 'DIEN_KHYET'))) {
                        $replacement = '<select name="answers['.$q->id.']['.$bid.']" class="blank-select" onchange="checkComplexAnswered('.$q->id.')"><option value="">Chọn...</option>';
                        foreach($currentBlankOptions as $o) $replacement .= '<option value="'.e($o).'">'.e($o).'</option>';
                        $replacement .= '</select>';
                    } elseif ($qType === 'KEO_THA' || $qType === 'KEO_THA_CHU') {
                        $replacement = '<div class="blank-drop-zone" data-bid="'.$bid.'" data-qid="'.$q->id.'"><span class="drop-placeholder" style="font-size:11px;color:#94a3b8">Thả...</span></div><input type="hidden" name="answers['.$q->id.']['.$bid.']" id="blank-input-'.$q->id.'-'.$bid.'" data-blank-id="'.$bid.'">';
                    } else {
                        $replacement = '<input type="text" name="answers['.$q->id.']['.$bid.']" class="blank-input" oninput="checkComplexAnswered('.$q->id.')" placeholder="...">';
                    }

                    $content = substr_replace($content, $replacement, $match[1] + $offsetShift, strlen($fullMatch));
                    $offsetShift += strlen($replacement) - strlen($fullMatch);
                }
            } else {
                foreach($blanks as $b) {
                    $bid = $b['id'];
                    $replacement = '';
                    $currentBlankOptions = array_map(fn($o) => html_entity_decode((string) $o, ENT_QUOTES | ENT_HTML5, 'UTF-8'), $b['options'] ?? [$b['correct'] ?? '']);
                    foreach($currentBlankOptions as $o) $poolOptions[] = $o;

                    if ($qType === 'DIEN_KHYET') {
                        $replacement = '<input type="text" name="answers['.$q->id.']['.$bid.']" class="blank-input" oninput="checkComplexAnswered('.$q->id.')" placeholder="...">';
                    } elseif ($qType === 'CHON_TU_DROP') {
                        $replacement = '<select name="answers['.$q->id.']['.$bid.']" class="blank-select" onchange="checkComplexAnswered('.$q->id.')"><option value="">Chọn...</option>';
                        foreach($currentBlankOptions as $o) $replacement .= '<option value="'.e($o).'">'.e($o).'</option>';
                        $replacement .= '</select>';
                    } else {
                        $replacement = '<div class="blank-drop-zone" data-bid="'.$bid.'" data-qid="'.$q->id.'"><span class="drop-placeholder" style="font-size:11px;color:#94a3b8">Thả...</span></div><input type="hidden" name="answers['.$q->id.']['.$bid.']" id="blank-input-'.$q->id.'-'.$bid.'" data-blank-id="'.$bid.'">';
                    }
                    $content = str_replace($b['placeholder'] ?? "[placeholder]", $replacement, $content);
                }
            }

            if (isset($opts['extra_distractors'])) {
                $dist = explode('|', $opts['extra_distractors']);
                foreach($dist as $d) {
                    $decodedDist = trim(html_entity_decode($d, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    if($decodedDist !== '') $poolOptions[] = $decodedDist;
                }
            }

            $poolOptions = array_unique($poolOptions);
            shuffle($poolOptions);
        @endphp
        <div class="complex-content">{!! $content !!}</div>
        @if($qType === 'KEO_THA' || $qType === 'KEO_THA_CHU')
            <div class="match-pool complex-pool" data-qid="{{ $q->id }}">
                @foreach($poolOptions as $ao) <div class="match-item">{{ $ao }}</div> @endforeach
            </div>
        @endif

    @elseif($qType === 'VUNG_NONG')
        @php $opts = json_decode($q->options_json, true); @endphp
        <div class="hotspot-container" style="position:relative;display:inline-block;cursor:crosshair" onclick="markHotspot(event, {{ $q->id }})">
            <img src="{{ $opts['image'] ?? '' }}" style="max-width:100%;border-radius:12px">
            <div id="hotspot-marker-{{ $q->id }}" style="position:absolute;width:20px;height:20px;border:3px solid #ef4444;border-radius:50%;display:none;transform:translate(-50%,-50%);pointer-events:none"></div>
            <input type="hidden" name="answers[{{ $q->id }}][x]" id="hs-x-{{ $q->id }}">
            <input type="hidden" name="answers[{{ $q->id }}][y]" id="hs-y-{{ $q->id }}">
        </div>

    @elseif($qType === 'TAI_FILE')
        <div style="display:flex;flex-direction:column;gap:10px">
            <input type="hidden" name="answers[{{ $q->id }}]" id="file-hidden-{{ $q->id }}" value="">
            <input type="file" name="answer_files[{{ $q->id }}]" class="form-control" onchange="handleFileAnswerChange({{ $q->id }}, this)">
            <div id="file-status-{{ $q->id }}" style="display:none;font-size:12px;color:#0f766e;background:#ecfeff;border:1px solid #a5f3fc;border-radius:10px;padding:10px 12px;line-height:1.6"></div>
        </div>

    @elseif($qType === 'GHI_AM')
        @php
            $opts = json_decode($q->options_json, true) ?: [];
            $sampleAudio = $opts['sample_audio'] ?? null;
            $maxDuration = max(15, (int) ($opts['max_duration'] ?? 300));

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

        <div class="audio-recorder et-recorder-card" data-qid="{{ $q->id }}" data-max-duration="{{ $maxDuration }}">
            <div class="et-recorder-actions">
                <button type="button" class="et-recorder-btn is-primary" id="btn_rec_{{ $q->id }}" onclick="startRecording({{ $q->id }})"><i class="fa fa-microphone"></i> Bắt đầu ghi âm</button>
                <button type="button" class="et-recorder-btn is-danger" id="btn_stop_{{ $q->id }}" onclick="stopRecording({{ $q->id }})" disabled><i class="fa fa-stop"></i> Dừng</button>
                <span class="et-recorder-timer" id="timer_{{ $q->id }}" style="display:none"><i class="fa fa-circle fa-beat"></i><span>00:00 / {{ sprintf('%02d:%02d', intdiv($maxDuration, 60), $maxDuration % 60) }}</span></span>
            </div>
            <div class="et-recorder-note" id="recording_status_{{ $q->id }}">
                Thời lượng tối đa: <strong>{{ $maxDuration }} giây</strong>. Bạn có thể dừng sớm và ghi âm lại trước khi nộp bài.
            </div>
            <div class="et-recorder-preview" id="preview_container_{{ $q->id }}" style="display:none">
                <audio id="audio_preview_{{ $q->id }}" controls></audio>
                <input type="hidden" name="answers[{{ $q->id }}]" id="ans_input_{{ $q->id }}" value="">
                <div style="font-size:12px;color:#059669;margin-top:8px;font-weight:600"><i class="fa fa-check-circle"></i> Đã có bản ghi, bạn có thể nghe lại hoặc ghi âm lại.</div>
            </div>
        </div>

    @elseif($q->answers->isNotEmpty())
        <div class="et-option-list">
        @foreach($q->answers as $answerIndex => $a)
        <label class="et-option" onclick="selectOption(this, {{ $q->id }})">
            <input type="radio" name="answers[{{ $q->id }}]" value="{{ $a->id }}">
            <div class="et-option-label">
                <span class="et-option-letter">{{ $answerLabel($answerIndex) }}</span>
                <div class="et-option-text">{!! $renderTakeHtml($a->content ?? '') !!}</div>
            </div>
        </label>
        @endforeach
        </div>
    @endif
</div>
