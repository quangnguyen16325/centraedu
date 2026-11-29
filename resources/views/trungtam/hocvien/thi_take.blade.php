@php
    $defaultLayout = (session('is_center_sv') && empty($guestAccessToken) && empty($previewMode))
        ? 'trungtam.center_sv_master'
        : 'center.frontend_master';
@endphp
@extends(request()->boolean('iframe') ? 'trungtam.hocvien.iframe_exam_master' : ($layout ?? $defaultLayout))

@section("title", "Làm bài thi — " . $exam->title)
@section("page_title", "Làm bài thi — " . $exam->title)

@section("content")
@php
    $previewMode = $previewMode ?? false;
    $previewAudience = request()->routeIs('center.gv.program.preview.exam') ? 'Giảng viên' : 'Admin';
    $teacherTrial = request()->routeIs('center.gv.program.preview.exam');
    $previewBackUrl = $previewBackUrl ?? ($hvBase . '/thi');
    $iframeMode = request()->boolean('iframe');
    $hostBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
    $isJftSingleQuestion = 'jft_like' === (string) ($exam->framework_code ?? '');
    $isEduraExamTheme = !$isJftSingleQuestion && ($hostBrand['exam_theme'] ?? null) === 'edura';
    $submitUrl = $submitUrl ?? ($teacherTrial
        ? route('center.gv.program.preview.exam_submit', ['id' => $exam->id, 'program_id' => request()->integer('program_id'), 'iframe' => 1])
        : ($previewMode ? '#' : ($hvBase . '/thi/' . $exam->id . '/nop' . ($iframeMode ? '?iframe=1' : ''))));
    $examConfig = json_decode((string) ($exam->config_json ?? ''), true) ?: [];
    $audioSeekLockEnabled = array_key_exists('audio_seek_lock_enabled', $examConfig)
        ? !empty($examConfig['audio_seek_lock_enabled'])
        : false;
    $audioMaxPlays = array_key_exists('audio_max_plays', $examConfig)
        ? max(0, (int) ($examConfig['audio_max_plays'] ?? 0))
        : 0;
    $sectionRuntime = collect($sectionRuntime ?? []);
    $sectionState = is_array($sectionState ?? null) ? $sectionState : [];
    $currentSection = is_array($currentSection ?? null) ? $currentSection : null;
    $currentSectionCode = is_array($currentSection) ? (string) ($currentSection['section_code'] ?? '') : '';
    $currentSectionName = is_array($currentSection) ? (string) ($currentSection['section_name'] ?? 'Phần hiện tại') : 'Phần hiện tại';
    $currentSectionQuestionCount = is_array($currentSection) ? max(0, (int) ($currentSection['question_count'] ?? 0)) : 0;
    $currentSectionDurationSeconds = is_array($currentSection) ? max(0, (int) ($currentSection['duration_seconds'] ?? 0)) : 0;
    $lastSectionCode = (string) ($sectionRuntime->last()['section_code'] ?? '');
    $currentSectionRemainingSeconds = max(0, (int) ($currentSectionRemainingSeconds ?? 0));
    $hasSectionScreens = $sectionRuntime->isNotEmpty();
    $initialSubmitLabel = $hasSectionScreens && ($isJftSingleQuestion || $currentSectionCode !== $lastSectionCode) ? 'Nộp phần này' : 'Nộp bài';
    $resolveGroupHeaderMedia = function ($question): ?array {
        $options = json_decode((string) ($question->options_json ?? ''), true);

        if (!is_array($options)) {
            return null;
        }

        $fileUrl = trim((string) ($options['file_url'] ?? ''));

        if ('' === $fileUrl) {
            return null;
        }

        if (!str_starts_with($fileUrl, 'http') && !str_starts_with($fileUrl, '/storage/')) {
            $fileUrl = '/storage/' . ltrim($fileUrl, '/');
        }

        $path = parse_url($fileUrl, PHP_URL_PATH);
        $extension = strtolower(pathinfo($path ?: $fileUrl, PATHINFO_EXTENSION));
        $kind = match (true) {
            in_array($extension, ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'webm'], true) => 'audio',
            in_array($extension, ['mp4', 'webm', 'mov', 'm4v'], true) => 'video',
            in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true) => 'image',
            default => 'file',
        };

        return [
            'url' => $fileUrl,
            'kind' => $kind,
        ];
    };
    $normalizeQuestionGroupHeaderText = function (?string $value): string {
        $decoded = html_entity_decode(strip_tags((string) ($value ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $decoded = str_replace("\xc2\xa0", ' ', $decoded);

        return trim((string) preg_replace('/\s+/u', ' ', $decoded));
    };
    $resolveDisplayedGroupHeaderContent = function ($question) use ($normalizeQuestionGroupHeaderText): string {
        $rawContent = (string) ($question->content ?? '');

        if (trim($rawContent) === '') {
            return '';
        }

        $options = json_decode((string) ($question->options_json ?? ''), true);

        if (
            is_array($options)
            && trim((string) ($options['source'] ?? '')) === 'question_group'
        ) {
            $groupName = $normalizeQuestionGroupHeaderText($options['group_name'] ?? '');
            $contentText = $normalizeQuestionGroupHeaderText($rawContent);

            if ($groupName !== '' && $contentText !== '' && $groupName === $contentText) {
                return '';
            }
        }

        return render_safe_html(preg_replace("/\r\n|\r|\n/", '<br>', $rawContent));
    };
    $normalizeSharedAudioKey = function (?string $value): string {
        $normalizedValue = trim((string) ($value ?? ''));

        if ($normalizedValue === '') {
            return '';
        }

        if (!str_starts_with($normalizedValue, 'http') && !str_starts_with($normalizedValue, '/storage/')) {
            $normalizedValue = '/storage/' . ltrim($normalizedValue, '/');
        }

        return sha1($normalizedValue);
    };
    $shouldRenderSharedAudio = function (?string $value, ?object $registry) use ($normalizeSharedAudioKey): bool {
        $sharedKey = $normalizeSharedAudioKey($value);

        if ($sharedKey === '' || !$registry) {
            return true;
        }

        $renderedKeys = is_array($registry->rendered_keys ?? null) ? $registry->rendered_keys : [];

        if (in_array($sharedKey, $renderedKeys, true)) {
            return false;
        }

        $renderedKeys[] = $sharedKey;
        $registry->rendered_keys = $renderedKeys;

        return true;
    };
@endphp

@include('trungtam.hocvien.partials.thi_take_styles')

<div class="et-wrapper {{ $iframeMode ? 'is-embedded' : '' }} {{ $isEduraExamTheme ? 'is-edura-exam' : '' }} {{ $isJftSingleQuestion ? 'is-jft-single' : '' }} {{ $teacherTrial ? 'is-teacher-trial' : '' }}" id="examWorkspace" data-exam-workspace>
    <div class="container-ud">
        @if($previewMode && !$teacherTrial)
        <div style="margin-bottom:24px;padding:14px 18px;border-radius:14px;background:#fff7ed;border:1px solid #fdba74;color:#9a3412;font-size:13px;font-weight:600;display:flex;align-items:center;gap:10px">
            <i class="fa fa-eye"></i> CHẾ ĐỘ XEM TRƯỚC: {{ $previewAudience }} được xem và làm thử. Bài làm này không thể nộp và không được lưu vào hệ thống.
        </div>
        @endif

        <form action="{{ $submitUrl }}" method="POST" id="examForm" data-preview-mode="{{ $previewMode ? '1' : '0' }}" enctype="multipart/form-data">
            @csrf
            @if($teacherTrial)
                <input type="hidden" name="trial_question_token" value="{{ $trialQuestionToken }}">
            @endif
            <input type="hidden" name="attempt_id" value="{{ $attemptId }}">
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
            <div id="reviewMetaInputs" hidden></div>
            @if(!empty($guestAccessToken))
            <input type="hidden" name="guest_access_token" value="{{ $guestAccessToken }}">
            @endif

            @php
                $nestedStructuralTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
                $questionCollection = collect($questions);
                $questionsById = $questionCollection->keyBy(fn($question) => (int) ($question->id ?? 0));
                $childrenByParent = $questionCollection->groupBy(fn($question) => $question->parent_id ?? 0);
                $sectionSortSource = collect($sortSections ?? [])->isNotEmpty()
                    ? collect($sortSections ?? [])
                    : collect($sectionRuntime ?? []);
                $sectionDisplayOrderMap = $sectionSortSource
                    ->values()
                    ->mapWithKeys(function ($section, $index) {
                        $sectionCode = is_array($section)
                            ? (string) ($section['section_code'] ?? '')
                            : (string) ($section->section_code ?? '');

                        if ($sectionCode === '') {
                            return [];
                        }

                        return [$sectionCode => $index + 1];
                    });
                $mondaiDisplayOrderMap = collect($mondais ?? [])
                    ->values()
                    ->mapWithKeys(function ($mondai, $index) {
                        $mondaiId = (int) ($mondai->id ?? 0);

                        if ($mondaiId <= 0) {
                            return [];
                        }

                        return [$mondaiId => max(1, (int) ($mondai->sort_order ?? ($index + 1)))];
                    });
                $countableQuestions = collect($questions)->filter(function ($question) use ($childrenByParent, $nestedStructuralTypes) {
                    $type = strtoupper(trim((string) ($question->type ?? '')));
                    if ($type === 'GROUP_HEADER') return false;
                    if (in_array($type, $nestedStructuralTypes, true)) return collect($childrenByParent[$question->id] ?? [])->isEmpty();
                    return true;
                })->values();
                $topLevelQuestions = $questionCollection
                    ->filter(fn($question) => empty($question->parent_id))
                    ->sortBy(function ($question) use ($sectionDisplayOrderMap, $mondaiDisplayOrderMap) {
                        $sectionOrder = $sectionDisplayOrderMap->get((string) ($question->section_code ?? ''), 999);
                        $mondaiOrder = $mondaiDisplayOrderMap->get((int) ($question->mondai_id ?? 0), 999);
                        $sortOrder = max(0, (int) ($question->sort_order ?? 0));
                        $questionId = max(0, (int) ($question->id ?? 0));

                        return sprintf('%04d-%04d-%06d-%06d', $sectionOrder, $mondaiOrder, $sortOrder, $questionId);
                    })
                    ->values();
                $stripMondaiPrefix = function (string $content, ?string $title): string {
                    $normalizedContent = trim($content);
                    $normalizedTitle = trim((string) ($title ?? ''));

                    if ($normalizedContent === '' || $normalizedTitle === '') {
                        return $normalizedContent;
                    }

                    $pattern = '/^\s*' . preg_quote($normalizedTitle, '/') . '\s*[:：]\s*/u';

                    return preg_replace($pattern, '', $normalizedContent, 1) ?? $normalizedContent;
                };
                $resolveMondaiMeta = function ($question) use ($questionsById) {
                    $mondaiName = trim((string) ($question->mondai_name ?? ''));
                    $mondaiInstructions = trim((string) ($question->mondai_instructions ?? ''));
                    $mondaiId = (int) ($question->mondai_id ?? 0);

                    if (($mondaiName === '' || $mondaiInstructions === '' || $mondaiId <= 0) && !empty($question->parent_id)) {
                        $parentQuestion = $questionsById->get((int) $question->parent_id);

                        if ($parentQuestion) {
                            $mondaiName = $mondaiName !== '' ? $mondaiName : trim((string) ($parentQuestion->mondai_name ?? ''));
                            $mondaiInstructions = $mondaiInstructions !== '' ? $mondaiInstructions : trim((string) ($parentQuestion->mondai_instructions ?? ''));
                            $mondaiId = $mondaiId > 0 ? $mondaiId : (int) ($parentQuestion->mondai_id ?? 0);
                        }
                    }

                    $mondaiTitle = $mondaiName;
                    $mondaiDescription = $mondaiInstructions;

                    $key = null;

                    $normalizedMondaiTitle = preg_replace('/\s+/u', ' ', mb_strtolower(trim($mondaiTitle !== '' ? $mondaiTitle : $mondaiName))) ?: '';
                    $normalizedMondaiDescription = preg_replace('/\s+/u', ' ', mb_strtolower(trim($mondaiDescription))) ?: '';

                    if ($normalizedMondaiTitle !== '') {
                        $key = 'title_' . md5($normalizedMondaiTitle);
                    } elseif ($mondaiId > 0) {
                        $key = 'mondai_' . $mondaiId;
                    } elseif ($mondaiInstructions !== '') {
                        $key = 'instructions_' . md5($normalizedMondaiDescription);
                    }

                    return [
                        'key' => $key,
                        'name' => $mondaiName,
                        'title' => $mondaiTitle !== '' ? $mondaiTitle : $mondaiName,
                        'description' => $mondaiDescription,
                        'instructions' => $mondaiInstructions,
                        'has_content' => $mondaiName !== '' || $mondaiInstructions !== '',
                    ];
                };
                $sectionMetaByCode = $sectionRuntime->keyBy('section_code');
                $resolveRenderSectionCode = function ($question) use ($childrenByParent, $sectionMetaByCode) {
                    $sectionCode = trim((string) ($question->section_code ?? ''));

                    if ('' === $sectionCode) {
                        $childWithSection = collect($childrenByParent[$question->id] ?? [])
                            ->first(fn ($child) => '' !== trim((string) ($child->section_code ?? '')));
                        $sectionCode = trim((string) ($childWithSection->section_code ?? ''));
                    }

                    if ('' === $sectionCode && 1 === $sectionMetaByCode->count()) {
                        $sectionCode = (string) $sectionMetaByCode->keys()->first();
                    }

                    return $sectionCode;
                };
                $sectionQuestionGroups = [];

                if ($hasSectionScreens) {
                    foreach ($topLevelQuestions as $topLevelQuestion) {
                        $sectionCode = $resolveRenderSectionCode($topLevelQuestion);

                        if ('' === $sectionCode || !$sectionMetaByCode->has($sectionCode)) {
                            $sectionCode = (string) $sectionMetaByCode->keys()->first();
                        }

                        if ('' === $sectionCode) {
                            continue;
                        }

                        if (!array_key_exists($sectionCode, $sectionQuestionGroups)) {
                            $sectionQuestionGroups[$sectionCode] = [];
                        }

                        $sectionQuestionGroups[$sectionCode][] = $topLevelQuestion;
                    }
                }
                $collectUniqueGroupHeaderAudios = function ($questions) use ($resolveGroupHeaderMedia, $normalizeSharedAudioKey): array {
                    $audioMedias = [];
                    $renderedAudioKeys = [];

                    foreach ($questions as $question) {
                        if (strtolower((string) ($question->type ?? '')) !== 'group_header') {
                            continue;
                        }

                        $media = $resolveGroupHeaderMedia($question);

                        if (!$media || ($media['kind'] ?? '') !== 'audio') {
                            continue;
                        }

                        $audioKey = $normalizeSharedAudioKey($media['url'] ?? '');

                        if ($audioKey === '' || in_array($audioKey, $renderedAudioKeys, true)) {
                            continue;
                        }

                        $renderedAudioKeys[] = $audioKey;
                        $audioMedias[] = [
                            'key' => $audioKey,
                            'url' => $media['url'],
                            'question_id' => (int) ($question->id ?? 0),
                        ];
                    }

                    return $audioMedias;
                };
                $initialQuestionTotal = $hasSectionScreens
                    ? $currentSectionQuestionCount
                    : count($countableQuestions);
            @endphp

            @if($isJftSingleQuestion)
                <header class="jft-exam-toolbar">
                    <div class="jft-exam-heading">
                        <p class="jft-exam-kicker">JFT-Basic</p>
                        <h1 class="jft-exam-title">{{ $exam->title }}</h1>
                        <p class="jft-exam-progress" aria-live="polite" aria-atomic="true" data-jft-question-progress>
                            {{ $currentSection ? $currentSectionName : $initialQuestionTotal . ' câu hỏi' }}
                        </p>
                    </div>
                    <div class="jft-exam-controls">
                        @include('trungtam.hocvien.partials.thi_timer_submit')
                    </div>
                </header>
            @else
            <x-center.page-header
                :title="$exam->title"
                :description="!empty($exam->ten_lop) ? ('Lớp: ' . $exam->ten_lop . (!empty($exam->ten_khoa_hoc) ? ' · ' . $exam->ten_khoa_hoc : '')) : 'Bài thi chính thức'"
                icon="fa-pencil-square-o"
            >
                <x-slot:meta>
                    <span class="center-page-header-chip">
                        <i class="fa fa-question-circle" aria-hidden="true"></i>
                        {{ $initialQuestionTotal }} câu hỏi
                    </span>
                    <span class="center-page-header-chip" id="headerDurationMeta">
                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                        {{ $exam->duration_minutes }} phút
                    </span>
                    @if(!empty($exam->pass_score))
                        <span class="center-page-header-chip">
                            <i class="fa fa-bullseye" aria-hidden="true"></i>
                            Điểm đạt: {{ rtrim(rtrim(number_format((float) $exam->pass_score, 2, '.', ''), '0'), '.') }}
                        </span>
                    @endif
                    @if($hasSectionScreens && !$isJftSingleQuestion)
                        @include('trungtam.hocvien.partials.thi_section_picker')
                    @endif
                </x-slot:meta>

                <x-slot:actions>
                    @if(!$iframeMode && !$teacherTrial)
                        <div class="et-header-actions-group">
                            <a href="{{ $previewBackUrl }}" class="center-page-header-btn">
                                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                                <span>{{ $previewMode ? 'Quay lại' : 'Danh sách bài thi' }}</span>
                            </a>
                        </div>
                    @endif
                </x-slot:actions>
            </x-center.page-header>
            @endif

            @if($iframeMode)
                <button type="button" class="et-nav-drawer-toggle" id="navDrawerToggle" aria-controls="examQuestionSidebar" aria-expanded="false">
                    <i class="fa fa-list-ol"></i> Bản đồ câu hỏi
                </button>
                <div class="et-nav-drawer-backdrop" id="navDrawerBackdrop"></div>
            @endif

            <div class="et-layout">
                <div class="et-main">
                    

                    <div class="et-mobile-audio-dock is-empty" id="mobileAudioDock">
                        <div id="mobileAudioDockInner"></div>
                    </div>

                    @if($hasSectionScreens)
                        <div class="et-section-shell" id="sectionShell">
                            @foreach($sectionRuntime as $sectionIndex => $sectionMeta)
                                @php
                                    $sectionCode = (string) ($sectionMeta['section_code'] ?? '');
                                    $screenQuestions = collect($sectionQuestionGroups[$sectionCode] ?? [])->values();
                                    $sectionHeaderAudios = $collectUniqueGroupHeaderAudios($screenQuestions);
                                    $screenState = collect($sectionState['sections'] ?? [])->firstWhere('section_code', $sectionCode) ?? [];
                                    $isCurrentScreen = $sectionCode === $currentSectionCode;
                                    $isLastScreen = $sectionIndex === ($sectionRuntime->count() - 1);
                                    $sectionQuestionCount = max(0, (int) ($sectionMeta['question_count'] ?? 0));
                                @endphp
                                <section
                                    class="et-section-screen {{ $isCurrentScreen ? 'is-active' : '' }}"
                                    data-section-screen
                                    data-section-code="{{ $sectionCode }}"
                                    data-section-name="{{ $sectionMeta['section_name'] }}"
                                    data-section-index="{{ $sectionIndex }}"
                                    data-question-total="{{ $sectionQuestionCount }}"
                                    data-duration-seconds="{{ (int) ($sectionMeta['duration_seconds'] ?? 0) }}"
                                    data-is-last="{{ $isLastScreen ? '1' : '0' }}"
                                    data-status="{{ $screenState['status'] ?? ($isCurrentScreen ? 'active' : 'pending') }}"
                                    @if(!$isCurrentScreen) hidden @endif>
                                    <div class="et-questions-list">
                                        @foreach($sectionHeaderAudios as $audioIndex => $sectionHeaderAudio)
                                            <div class="et-audio-card et-audio-card--compact" style="margin-bottom:24px" data-step-group="{{ $sectionHeaderAudio['question_id'] }}">
                                                @include('trungtam.hocvien.partials.exam_audio_player', [
                                                    'audioSrc' => $sectionHeaderAudio['url'],
                                                    'playerId' => 'section-audio-' . $sectionCode . '-' . $audioIndex . '-' . $sectionHeaderAudio['question_id'],
                                                    'audioSeekLockEnabled' => $audioSeekLockEnabled,
                                                    'audioMaxPlays' => $audioMaxPlays,
                                                ])
                                            </div>
                                        @endforeach
                                        @php $sharedAudioRegistry = (object) ['rendered_keys' => []]; @endphp
                                        @php $questionSequence = 0; @endphp
                                        @php $previousMondaiKey = null; @endphp
                                        @php $isMondaiBlockOpen = false; @endphp
                                        @foreach($screenQuestions as $q)
                                            @php $children = collect($childrenByParent[$q->id] ?? [])->values(); @endphp

                                            @if(strtolower((string) ($q->type ?? '')) === 'group_header')
                                            @php
                                                $groupHeaderMedia = $resolveGroupHeaderMedia($q);
                                                $groupHeaderContent = $resolveDisplayedGroupHeaderContent($q);
                                                $groupMondaiMetas = $children->map(fn ($child) => $resolveMondaiMeta($child))->values();
                                                $groupMondaiKeys = $groupMondaiMetas->pluck('key')->filter()->unique()->values();
                                                $mergedMondaiMeta = $groupMondaiMetas->first();
                                                $shouldMergeGroupHeaderIntoMondai = $children->isNotEmpty()
                                                    && $groupMondaiKeys->count() === 1
                                                    && !empty($mergedMondaiMeta['has_content']);
                                                $isRepeatedMondaiHeading = $shouldMergeGroupHeaderIntoMondai
                                                    && !empty($mergedMondaiMeta['key'])
                                                    && $mergedMondaiMeta['key'] === $previousMondaiKey;
                                                $continuesCurrentMondai = $shouldMergeGroupHeaderIntoMondai
                                                    && !empty($mergedMondaiMeta['key'])
                                                    && $mergedMondaiMeta['key'] === $previousMondaiKey
                                                    && $isMondaiBlockOpen;
                                            @endphp
                                            @if($isMondaiBlockOpen && !$continuesCurrentMondai)
                                                </div>
                                            </div>
                                            @php $isMondaiBlockOpen = false; @endphp
                                            @endif
                                            @if($shouldMergeGroupHeaderIntoMondai)
                                                @if(!$continuesCurrentMondai && !$isRepeatedMondaiHeading && !empty($mergedMondaiMeta['title']))
                                                    <div class="et-mondai-title-box">{{ $mergedMondaiMeta['title'] }}</div>
                                                @endif
                                                @if(!$continuesCurrentMondai)
                                                <div class="et-mondai-block">
                                                @endif
                                                    @php
                                                        $mergedMondaiDescription = render_safe_html($mergedMondaiMeta['description']);
                                                        $mergedMondaiContext = $groupHeaderContent !== ''
                                                            ? render_safe_html($stripMondaiPrefix($groupHeaderContent, $mergedMondaiMeta['title'] ?? null))
                                                            : '';
                                                    @endphp
                                                    @if(!$continuesCurrentMondai && !$isRepeatedMondaiHeading && $mergedMondaiDescription !== '')
                                                        <div class="et-mondai-intro">
                                                            <div class="et-mondai-intro-content">{!! $mergedMondaiDescription !!}</div>
                                                        </div>
                                                    @endif
                                                    @if($mergedMondaiContext !== '')
                                                        <div class="et-mondai-context" data-step-group="{{ $q->id }}">
                                                            <div class="et-mondai-context-content">{!! $mergedMondaiContext !!}</div>
                                                        </div>
                                                    @endif
                                                    @if($groupHeaderMedia && ($groupHeaderMedia['kind'] ?? '') !== 'audio')
                                                        @php
                                                            $shouldRenderGroupHeaderMedia = $shouldRenderSharedAudio($groupHeaderMedia['url'], $sharedAudioRegistry);
                                                        @endphp
                                                        @if($shouldRenderGroupHeaderMedia)
                                                        <div class="et-audio-card et-audio-card--compact" data-step-group="{{ $q->id }}" style="margin-bottom:24px">
                                                            @if($groupHeaderMedia['kind'] === 'video')
                                                                <video controls preload="metadata" style="display:block;width:100%;max-width:100%;border-radius:16px;background:#000">
                                                                    <source src="{{ $groupHeaderMedia['url'] }}">
                                                                </video>
                                                            @elseif($groupHeaderMedia['kind'] === 'image')
                                                                <div class="et-audio-illustration" style="margin-top:0">
                                                                    <img src="{{ $groupHeaderMedia['url'] }}" alt="Minh hoạ nhóm câu hỏi" class="et-audio-illustration-image">
                                                                </div>
                                                            @else
                                                                <a href="{{ $groupHeaderMedia['url'] }}" target="_blank" rel="noopener" class="et-question-tool" style="width:max-content">
                                                                    <i class="fa fa-paperclip"></i>
                                                                    <span>Mở file nhóm câu hỏi</span>
                                                                </a>
                                                            @endif
                                                        </div>
                                                        @endif
                                                    @endif
                                                    @if(!$continuesCurrentMondai)
                                                    <div class="et-mondai-block-body">
                                                    @endif
                                                        @foreach($children as $child)
                                                            @php $questionSequence++; @endphp
                                                            @include('trungtam.hocvien.partials.thi_question_item', ['q' => $child, 'stepGroupId' => $q->id, 'displayNumber' => $questionSequence])
                                                        @endforeach
                                                    @if(!$continuesCurrentMondai)
                                                    </div>
                                                    @endif
                                                @if(!$continuesCurrentMondai)
                                                </div>
                                                @php $isMondaiBlockOpen = false; @endphp
                                                @endif
                                                @php $previousMondaiKey = $mergedMondaiMeta['key'] ?: $previousMondaiKey; @endphp
                                            @else
                                                <div class="et-group-block" id="group-{{ $q->id }}" style="margin-bottom:40px">
                                                    <div style="background:linear-gradient(90deg, #f8fafc, #fff);border-left:4px solid var(--to-primary);padding:16px 24px;border-radius:0 16px 16px 0;margin-bottom:24px">
                                                        <div class="et-group-header-content">{!! $groupHeaderContent !!}</div>
                                                    </div>
                                                    @if($groupHeaderMedia)
                                                        @php
                                                            $shouldRenderGroupHeaderMedia = $shouldRenderSharedAudio($groupHeaderMedia['url'], $sharedAudioRegistry);
                                                        @endphp
                                                        @if($shouldRenderGroupHeaderMedia)
                                                        <div class="et-audio-card et-audio-card--compact" style="margin-bottom:24px">
                                                            @if($groupHeaderMedia['kind'] === 'audio')
                                                                <div class="et-audio-card-head">
                                                                    <div class="et-audio-card-heading">
                                                                        <span class="et-audio-card-icon"><i class="fa fa-headphones"></i></span>
                                                                        <div>
                                                                            <div class="et-audio-title">Audio nhóm câu hỏi</div>
                                                                            <div class="et-audio-subtitle">Nghe audio chung trước khi trả lời các câu hỏi bên dưới.</div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @include('trungtam.hocvien.partials.exam_audio_player', [
                                                                    'audioSrc' => $groupHeaderMedia['url'],
                                                                    'playerId' => 'group-audio-' . $q->id,
                                                                    'audioSeekLockEnabled' => $audioSeekLockEnabled,
                                                                    'audioMaxPlays' => $audioMaxPlays,
                                                                ])
                                                            @elseif($groupHeaderMedia['kind'] === 'video')
                                                                <video controls preload="metadata" style="display:block;width:100%;max-width:100%;border-radius:16px;background:#000">
                                                                    <source src="{{ $groupHeaderMedia['url'] }}">
                                                                </video>
                                                            @elseif($groupHeaderMedia['kind'] === 'image')
                                                                <div class="et-audio-illustration" style="margin-top:0">
                                                                    <img src="{{ $groupHeaderMedia['url'] }}" alt="Minh hoạ nhóm câu hỏi" class="et-audio-illustration-image et-preview-zoomable">
                                                                </div>
                                                            @else
                                                                <a href="{{ $groupHeaderMedia['url'] }}" target="_blank" rel="noopener" class="et-question-tool" style="width:max-content">
                                                                    <i class="fa fa-paperclip"></i>
                                                                    <span>Mở file nhóm câu hỏi</span>
                                                                </a>
                                                            @endif
                                                        </div>
                                                        @endif
                                                    @endif
                                                    @if($children->isNotEmpty())
                                                        @php $groupMondaiKey = null; @endphp
                                                        @php $isGroupMondaiBlockOpen = false; @endphp
                                                        @foreach($children as $child)
                                                            @php $mondaiMeta = $resolveMondaiMeta($child); @endphp
                                                            @if(!empty($mondaiMeta['has_content']) && !empty($mondaiMeta['key']) && $mondaiMeta['key'] !== $groupMondaiKey)
                                                                @php $isRepeatedMondaiTitle = $mondaiMeta['key'] === $previousMondaiKey; @endphp
                                                                @if($isGroupMondaiBlockOpen)
                                                                    </div>
                                                                </div>
                                                                @endif
                                                                @if(!$isRepeatedMondaiTitle && !empty($mondaiMeta['title']))
                                                                    <div class="et-mondai-title-box">{{ $mondaiMeta['title'] }}</div>
                                                                @endif
                                                                <div class="et-mondai-block">
                                                                    @if(!$isRepeatedMondaiTitle && !empty($mondaiMeta['description']))
                                                                        <div class="et-mondai-intro">
                                                                            <div class="et-mondai-intro-content">{!! render_safe_html($mondaiMeta['description']) !!}</div>
                                                                        </div>
                                                                    @endif
                                                                    <div class="et-mondai-block-body">
                                                                @php $groupMondaiKey = $mondaiMeta['key']; @endphp
                                                                @php $isGroupMondaiBlockOpen = true; @endphp
                                                            @elseif(empty($mondaiMeta['key']) && $isGroupMondaiBlockOpen)
                                                                </div>
                                                            </div>
                                                            @php $isGroupMondaiBlockOpen = false; @endphp
                                                            @endif
                                                            @php $questionSequence++; @endphp
                                                            @include('trungtam.hocvien.partials.thi_question_item', ['q' => $child, 'stepGroupId' => $q->id, 'displayNumber' => $questionSequence])
                                                        @endforeach
                                                        @if($isGroupMondaiBlockOpen)
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @php $previousMondaiKey = $groupMondaiKey ?: $previousMondaiKey; @endphp
                                                    @endif
                                                </div>
                                            @endif
                                            @else
                                                @php
                                                    $audioQuestionType = strtoupper(trim((string) ($q->type ?? '')));
                                                    $audioChildCount = in_array($audioQuestionType, $nestedStructuralTypes, true) ? $children->count() : 0;
                                                    $displayNumber = $questionSequence + 1;
                                                    $questionSequence += max($audioChildCount, 1);
                                                    $mondaiMeta = $resolveMondaiMeta($q);
                                                @endphp
                                                @if(!empty($mondaiMeta['has_content']) && !empty($mondaiMeta['key']) && $mondaiMeta['key'] !== $previousMondaiKey)
                                                    @if($isMondaiBlockOpen)
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @if(!empty($mondaiMeta['title']))
                                                        <div class="et-mondai-title-box">{{ $mondaiMeta['title'] }}</div>
                                                    @endif
                                                    <div class="et-mondai-block">
                                                        @if(!empty($mondaiMeta['description']))
                                                            <div class="et-mondai-intro">
                                                                <div class="et-mondai-intro-content">{!! render_safe_html($mondaiMeta['description']) !!}</div>
                                                            </div>
                                                        @endif
                                                        <div class="et-mondai-block-body">
                                                    @php $previousMondaiKey = $mondaiMeta['key']; @endphp
                                                    @php $isMondaiBlockOpen = true; @endphp
                                                @elseif(empty($mondaiMeta['key']) && $isMondaiBlockOpen)
                                                    </div>
                                                </div>
                                                @php $isMondaiBlockOpen = false; @endphp
                                                @endif
                                                @include('trungtam.hocvien.partials.thi_question_item', ['q' => $q, 'displayNumber' => $displayNumber])
                                            @endif
                                        @endforeach
                                        @if($isMondaiBlockOpen)
                                            </div>
                                        </div>
                                        @endif
                                    </div>

                                    <div class="et-section-actions">
                                        @if(!$teacherTrial)
                                            <div class="et-section-note">
                                                <a href="{{ $previewBackUrl }}" style="color:#64748b;text-decoration:none;font-weight:700;display:inline-flex;align-items:center;gap:8px">
                                                    <i class="fa fa-arrow-left"></i> Quay lại
                                                </a>
                                            </div>
                                        @endif
                                        @if($isLastScreen)
                                            <button type="submit" class="btn-submit" {{ $previewMode && !$teacherTrial ? 'disabled' : '' }}>
                                                <i class="fa fa-paper-plane"></i> {{ $previewMode && !$teacherTrial ? $previewAudience . ' chỉ được xem' : ($isJftSingleQuestion ? 'Nộp phần này' : 'Nộp bài thi ngay') }}
                                            </button>
                                        @else
                                            <button type="button" class="et-section-next-btn" data-submit-intent="section" {{ $previewMode && !$teacherTrial ? 'disabled' : '' }}>
                                                <i class="fa fa-paper-plane"></i> {{ $teacherTrial ? 'Nộp phần này' : ($previewMode ? $previewAudience . ' chỉ được xem' : 'Nộp phần này') }}
                                            </button>
                                        @endif
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    @else
                        @php $sharedHeaderAudios = $collectUniqueGroupHeaderAudios($topLevelQuestions); @endphp
                        <div class="et-questions-list">
                            @foreach($sharedHeaderAudios as $audioIndex => $sharedHeaderAudio)
                                <div class="et-audio-card et-audio-card--compact" style="margin-bottom:24px">
                                    @include('trungtam.hocvien.partials.exam_audio_player', [
                                        'audioSrc' => $sharedHeaderAudio['url'],
                                        'playerId' => 'top-audio-' . $audioIndex . '-' . $sharedHeaderAudio['question_id'],
                                        'audioSeekLockEnabled' => $audioSeekLockEnabled,
                                        'audioMaxPlays' => $audioMaxPlays,
                                    ])
                                </div>
                            @endforeach
                            @php $sharedAudioRegistry = (object) ['rendered_keys' => []]; @endphp
                            @php $questionSequence = 0; @endphp
                            @php $previousMondaiKey = null; @endphp
                            @php $isMondaiBlockOpen = false; @endphp
                            @foreach($topLevelQuestions as $q)
                                @php $children = collect($childrenByParent[$q->id] ?? [])->values(); @endphp

                                            @if(strtolower((string) ($q->type ?? '')) === 'group_header')
                                @php
                                    $groupHeaderMedia = $resolveGroupHeaderMedia($q);
                                    $groupHeaderContent = $resolveDisplayedGroupHeaderContent($q);
                                    $groupMondaiMetas = $children->map(fn ($child) => $resolveMondaiMeta($child))->values();
                                    $groupMondaiKeys = $groupMondaiMetas->pluck('key')->filter()->unique()->values();
                                    $mergedMondaiMeta = $groupMondaiMetas->first();
                                    $shouldMergeGroupHeaderIntoMondai = $children->isNotEmpty()
                                        && $groupMondaiKeys->count() === 1
                                        && !empty($mergedMondaiMeta['has_content']);
                                    $isRepeatedMondaiHeading = $shouldMergeGroupHeaderIntoMondai
                                        && !empty($mergedMondaiMeta['key'])
                                        && $mergedMondaiMeta['key'] === $previousMondaiKey;
                                    $continuesCurrentMondai = $shouldMergeGroupHeaderIntoMondai
                                        && !empty($mergedMondaiMeta['key'])
                                        && $mergedMondaiMeta['key'] === $previousMondaiKey
                                        && $isMondaiBlockOpen;
                                @endphp
                                @if($isMondaiBlockOpen && !$continuesCurrentMondai)
                                    </div>
                                </div>
                                @php $isMondaiBlockOpen = false; @endphp
                                @endif
                                @if($shouldMergeGroupHeaderIntoMondai)
                                    @if(!$continuesCurrentMondai && !$isRepeatedMondaiHeading && !empty($mergedMondaiMeta['title']))
                                        <div class="et-mondai-title-box">{{ $mergedMondaiMeta['title'] }}</div>
                                    @endif
                                    @if(!$continuesCurrentMondai)
                                    <div class="et-mondai-block">
                                    @endif
                                        @php
                                            $mergedMondaiDescription = render_safe_html($mergedMondaiMeta['description']);
                                            $mergedMondaiContext = $groupHeaderContent !== ''
                                                ? render_safe_html($stripMondaiPrefix($groupHeaderContent, $mergedMondaiMeta['title'] ?? null))
                                                : '';
                                        @endphp
                                        @if(!$continuesCurrentMondai && !$isRepeatedMondaiHeading && $mergedMondaiDescription !== '')
                                            <div class="et-mondai-intro">
                                                <div class="et-mondai-intro-content">{!! $mergedMondaiDescription !!}</div>
                                            </div>
                                        @endif
                                        @if($mergedMondaiContext !== '')
                                            <div class="et-mondai-context">
                                                <div class="et-mondai-context-content">{!! $mergedMondaiContext !!}</div>
                                            </div>
                                        @endif
                                        @if($groupHeaderMedia && ($groupHeaderMedia['kind'] ?? '') !== 'audio')
                                            @php
                                                $shouldRenderGroupHeaderMedia = $shouldRenderSharedAudio($groupHeaderMedia['url'], $sharedAudioRegistry);
                                            @endphp
                                            @if($shouldRenderGroupHeaderMedia)
                                            <div class="et-audio-card et-audio-card--compact" style="margin-bottom:24px">
                                                @if($groupHeaderMedia['kind'] === 'video')
                                                    <video controls preload="metadata" style="display:block;width:100%;max-width:100%;border-radius:16px;background:#000">
                                                        <source src="{{ $groupHeaderMedia['url'] }}">
                                                    </video>
                                                @elseif($groupHeaderMedia['kind'] === 'image')
                                                    <div class="et-audio-illustration" style="margin-top:0">
                                                        <img src="{{ $groupHeaderMedia['url'] }}" alt="Minh hoạ nhóm câu hỏi" class="et-audio-illustration-image">
                                                    </div>
                                                @else
                                                    <a href="{{ $groupHeaderMedia['url'] }}" target="_blank" rel="noopener" class="et-question-tool" style="width:max-content">
                                                        <i class="fa fa-paperclip"></i>
                                                        <span>Mở file nhóm câu hỏi</span>
                                                    </a>
                                                @endif
                                            </div>
                                            @endif
                                        @endif
                                        @if(!$continuesCurrentMondai)
                                        <div class="et-mondai-block-body">
                                        @endif
                                            @foreach($children as $child)
                                                @php $questionSequence++; @endphp
                                                @include('trungtam.hocvien.partials.thi_question_item', ['q' => $child, 'displayNumber' => $questionSequence])
                                            @endforeach
                                        @if(!$continuesCurrentMondai)
                                        </div>
                                        @endif
                                    @if(!$continuesCurrentMondai)
                                    </div>
                                    @php $isMondaiBlockOpen = false; @endphp
                                    @endif
                                    @php $previousMondaiKey = $mergedMondaiMeta['key'] ?: $previousMondaiKey; @endphp
                                @else
                                    <div class="et-group-block" id="group-{{ $q->id }}" style="margin-bottom:40px">
                                        <div style="background:linear-gradient(90deg, #f8fafc, #fff);border-left:4px solid var(--to-primary);padding:16px 24px;border-radius:0 16px 16px 0;margin-bottom:24px">
                                            <div class="et-group-header-content">{!! $groupHeaderContent !!}</div>
                                        </div>
                                        @if($groupHeaderMedia)
                                            @php
                                                $shouldRenderGroupHeaderMedia = $shouldRenderSharedAudio($groupHeaderMedia['url'], $sharedAudioRegistry);
                                            @endphp
                                            @if($shouldRenderGroupHeaderMedia)
                                            <div class="et-audio-card et-audio-card--compact" style="margin-bottom:24px">
                                                @if($groupHeaderMedia['kind'] === 'audio')
                                                    <div class="et-audio-card-head">
                                                        <div class="et-audio-card-heading">
                                                            <span class="et-audio-card-icon"><i class="fa fa-headphones"></i></span>
                                                            <div>
                                                                <div class="et-audio-title">Audio nhóm câu hỏi</div>
                                                                <div class="et-audio-subtitle">Nghe audio chung trước khi trả lời các câu hỏi bên dưới.</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @include('trungtam.hocvien.partials.exam_audio_player', [
                                                        'audioSrc' => $groupHeaderMedia['url'],
                                                        'playerId' => 'group-audio-' . $q->id,
                                                        'audioSeekLockEnabled' => $audioSeekLockEnabled,
                                                        'audioMaxPlays' => $audioMaxPlays,
                                                    ])
                                                @elseif($groupHeaderMedia['kind'] === 'video')
                                                    <video controls preload="metadata" style="display:block;width:100%;max-width:100%;border-radius:16px;background:#000">
                                                        <source src="{{ $groupHeaderMedia['url'] }}">
                                                    </video>
                                                @elseif($groupHeaderMedia['kind'] === 'image')
                                                    <div class="et-audio-illustration" style="margin-top:0">
                                                        <img src="{{ $groupHeaderMedia['url'] }}" alt="Minh hoạ nhóm câu hỏi" class="et-audio-illustration-image et-preview-zoomable">
                                                    </div>
                                                @else
                                                    <a href="{{ $groupHeaderMedia['url'] }}" target="_blank" rel="noopener" class="et-question-tool" style="width:max-content">
                                                        <i class="fa fa-paperclip"></i>
                                                        <span>Mở file nhóm câu hỏi</span>
                                                    </a>
                                                @endif
                                            </div>
                                            @endif
                                        @endif
                                        @if($children->isNotEmpty())
                                            @php $groupMondaiKey = null; @endphp
                                            @php $isGroupMondaiBlockOpen = false; @endphp
                                            @foreach($children as $child)
                                                @php $mondaiMeta = $resolveMondaiMeta($child); @endphp
                                                @if(!empty($mondaiMeta['has_content']) && !empty($mondaiMeta['key']) && $mondaiMeta['key'] !== $groupMondaiKey)
                                                @php $isRepeatedMondaiTitle = $mondaiMeta['key'] === $previousMondaiKey; @endphp
                                                @if($isGroupMondaiBlockOpen)
                                                    </div>
                                                </div>
                                                @endif
                                                @if(!$isRepeatedMondaiTitle && !empty($mondaiMeta['title']))
                                                    <div class="et-mondai-title-box">{{ $mondaiMeta['title'] }}</div>
                                                @endif
                                                <div class="et-mondai-block">
                                                    @if(!$isRepeatedMondaiTitle && !empty($mondaiMeta['description']))
                                                        <div class="et-mondai-intro">
                                                            <div class="et-mondai-intro-content">{!! render_safe_html($mondaiMeta['description']) !!}</div>
                                                        </div>
                                                    @endif
                                                    <div class="et-mondai-block-body">
                                                    @php $groupMondaiKey = $mondaiMeta['key']; @endphp
                                                    @php $isGroupMondaiBlockOpen = true; @endphp
                                                @elseif(empty($mondaiMeta['key']) && $isGroupMondaiBlockOpen)
                                                    </div>
                                                </div>
                                                @php $isGroupMondaiBlockOpen = false; @endphp
                                                @endif
                                                @php $questionSequence++; @endphp
                                                @include('trungtam.hocvien.partials.thi_question_item', ['q' => $child, 'displayNumber' => $questionSequence])
                                            @endforeach
                                            @if($isGroupMondaiBlockOpen)
                                                </div>
                                            </div>
                                            @endif
                                            @php $previousMondaiKey = $groupMondaiKey ?: $previousMondaiKey; @endphp
                                        @endif
                                    </div>
                                @endif
                                @else
                                    @php
                                        $audioQuestionType = strtoupper(trim((string) ($q->type ?? '')));
                                        $audioChildCount = in_array($audioQuestionType, $nestedStructuralTypes, true) ? $children->count() : 0;
                                        $displayNumber = $questionSequence + 1;
                                        $questionSequence += max($audioChildCount, 1);
                                        $mondaiMeta = $resolveMondaiMeta($q);
                                    @endphp
                                    @if(!empty($mondaiMeta['has_content']) && !empty($mondaiMeta['key']) && $mondaiMeta['key'] !== $previousMondaiKey)
                                        @if($isMondaiBlockOpen)
                                            </div>
                                        </div>
                                        @endif
                                        @if(!empty($mondaiMeta['title']))
                                            <div class="et-mondai-title-box">{{ $mondaiMeta['title'] }}</div>
                                        @endif
                                        <div class="et-mondai-block">
                                            @if(!empty($mondaiMeta['description']))
                                                <div class="et-mondai-intro">
                                                    <div class="et-mondai-intro-content">{!! render_safe_html($mondaiMeta['description']) !!}</div>
                                                </div>
                                            @endif
                                            <div class="et-mondai-block-body">
                                        @php $previousMondaiKey = $mondaiMeta['key']; @endphp
                                        @php $isMondaiBlockOpen = true; @endphp
                                    @elseif(empty($mondaiMeta['key']) && $isMondaiBlockOpen)
                                        </div>
                                    </div>
                                    @php $isMondaiBlockOpen = false; @endphp
                                    @endif
                                    @include('trungtam.hocvien.partials.thi_question_item', ['q' => $q, 'displayNumber' => $displayNumber])
                                @endif
                            @endforeach
                            @if($isMondaiBlockOpen)
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="et-actions">
                            @if(!$teacherTrial)
                                <a href="{{ $previewBackUrl }}" style="color:#64748b;text-decoration:none;font-weight:700;display:flex;align-items:center;gap:8px">
                                    <i class="fa fa-arrow-left"></i> Quay lại
                                </a>
                            @endif
                            @if(!$isJftSingleQuestion)
                            <button type="submit" class="btn-submit" {{ $previewMode && !$teacherTrial ? 'disabled' : '' }}>
                                <i class="fa fa-paper-plane"></i> {{ $teacherTrial ? 'Nộp bài thi ngay' : ($previewMode ? $previewAudience . ' chỉ được xem' : 'Nộp bài thi ngay') }}
                            </button>
                            @endif
                        </div>
                    @endif
                </div>

                <aside class="et-sidebar" id="examQuestionSidebar">
                    <div class="et-nav-card">
                        @if($iframeMode)
                            <button type="button" class="et-nav-drawer-close" id="navDrawerClose" aria-label="Đóng bản đồ câu hỏi">&times;</button>
                        @endif
                        @unless($isJftSingleQuestion)
                            @include('trungtam.hocvien.partials.thi_timer_submit')
                        @endunless
                        <div class="et-nav-scroll-area{{ $isJftSingleQuestion ? ' jft-nav-panels' : '' }}">
                            @if($isJftSingleQuestion)
                                <div class="jft-section-column">
                                    @if($hasSectionScreens)
                                        <section class="jft-section-journey" aria-labelledby="jftSectionJourneyHeading">
                                            <h5 class="et-nav-title" id="jftSectionJourneyHeading">Các phần thi</h5>
                                            @include('trungtam.hocvien.partials.thi_section_picker')
                                        </section>
                                    @endif
                                    <button type="button" class="et-question-tool jft-map-trigger" aria-haspopup="dialog">
                                        <i class="fa fa-th" aria-hidden="true"></i> Danh sách câu
                                    </button>
                                </div>
                            @endif
                            @if($isJftSingleQuestion)
                                <section class="jft-question-map" aria-labelledby="jftQuestionMapHeading">
                            @endif
                            <h5 class="et-nav-title" @if($isJftSingleQuestion) id="jftQuestionMapHeading" @endif>{{ $isJftSingleQuestion ? 'Câu hỏi' : 'Bản đồ câu hỏi' }}</h5>
                            <div class="et-nav-grid" id="questionNavigator">
                                <!-- JS Renders buttons here -->
                            </div>
                            @if($isJftSingleQuestion)
                                </section>
                            @endif
                            <div class="et-nav-legend">
                                <div><i class="et-nav-dot is-answered"></i> Đã làm</div>
                                <div><i class="et-nav-dot"></i> Chưa làm</div>
                                <div><i class="et-nav-dot is-flagged"></i> Xem lại</div>
                            </div>

                            <div @if($isJftSingleQuestion) class="jft-nav-stats" @endif style="margin-top:24px;padding-top:20px;border-top:1px solid #f1f5f9">
                                <div style="font-size:11px;font-weight:800;color:#94a3b8;text-transform:uppercase;margin-bottom:12px">Thống kê nhanh</div>
                                <div style="display:flex;justify-content:space-between;align-items:center">
                                    <span style="font-weight:700;font-size:14px;color:#475569">Hoàn thành</span>
                                    <span id="navAnsweredCount" style="font-weight:800;font-size:18px;color:var(--to-primary)">0/{{ $initialQuestionTotal }}</span>
                                </div>
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px">
                                    <span style="font-weight:700;font-size:14px;color:#475569">Cần xem lại</span>
                                    <span id="navFlaggedCount" style="font-weight:800;font-size:18px;color:#d97706">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            <div class="et-mobile-submitbar">
                <div class="et-mobile-submitbar-row">
                    <div class="et-mobile-submitmeta">
                        <span>Tiến độ hiện tại</span>
                        <strong id="mobileAnsweredCount">0/{{ $initialQuestionTotal }}</strong>
                    </div>
                    <button type="{{ $hasSectionScreens && ($currentSectionCode !== $lastSectionCode) ? 'button' : 'submit' }}" class="et-mobile-submitbtn" id="mobileSubmitBtn" @if($hasSectionScreens && ($currentSectionCode !== $lastSectionCode)) data-submit-intent="section" @endif {{ $previewMode && !$teacherTrial ? 'disabled' : '' }}>
                        {{ $previewMode && !$teacherTrial ? 'Chỉ xem' : $initialSubmitLabel }}
                    </button>
                </div>
                <div class="et-mobile-timer">
                    <span class="et-mobile-timer-label">Thời gian còn lại</span>
                    <strong class="et-mobile-timer-value" data-countdown-display>
                        {{ $previewMode && !$teacherTrial ? 'PREVIEW' : sprintf('%02d:%02d', floor(($hasSectionScreens ? $currentSectionRemainingSeconds : ($exam->duration_minutes * 60)) / 60), ($hasSectionScreens ? $currentSectionRemainingSeconds : ($exam->duration_minutes * 60)) % 60) }}
                    </strong>
                </div>
            </div>
        </form>
    </div>
</div>

@include('trungtam.hocvien.partials.thi_take_modals')
@include('trungtam.hocvien.partials.thi_take_scripts')
@if($isJftSingleQuestion)
    @include('trungtam.hocvien.partials.jft_single_question')
@endif
@endsection
