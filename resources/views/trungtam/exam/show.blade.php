@php
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Support\Facades\DB;
@endphp
@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('disable_auto_refresh', '1')
@section('content')
<link rel="stylesheet" href="{{ asset('css/jft-exam-config.css') }}">
<script src="{{ asset('js/jft-exam-config.js') }}"></script>
@if(request('embed') === 'program')
<style>
    .col-md-3.left_col, .top_nav, footer { display: none !important; }
    .right_col { margin-left: 0 !important; padding-top: 20px !important; }
    .nav-md .container.body .right_col { margin-left: 0 !important; }
</style>
@if(request('created_from_modal') === '1')
<script>
    if (window.parent && window.parent !== window) {
        window.parent.postMessage({
            type: 'program-exam-created',
            id: {{ $exam->id }},
            title: @json($exam->title)
        }, window.location.origin);
    }
</script>
@endif
@endif
@include('trungtam.exam.partials.show_styles')

@php
    $nestedStructuralTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
    $nestedAudioParentIds = collect($questions)
        ->filter(fn ($question) => !empty($question->parent_id))
        ->countBy(fn ($question) => (int) $question->parent_id);

    $totalConfiguredQuestions = (int) $exam->mc_count + (int) $exam->essay_count;
    $countableQuestions = collect($questions)
        ->filter(function ($question) use ($nestedAudioParentIds, $nestedStructuralTypes) {

            if (in_array(strtolower((string) ($question->type ?? '')), \App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler::DISPLAY_ONLY_TYPES, true)) {
                return false;
            }

            return !(
                in_array(strtoupper(trim((string) ($question->type ?? ''))), $nestedStructuralTypes, true)
                && (int) ($nestedAudioParentIds[(int) ($question->id ?? 0)] ?? 0) > 0
            );
        })
        ->values();
    $currentQuestionCount = count($countableQuestions);
    $mondaiImportCounts = $countableQuestions
        ->filter(fn ($question) => !empty($question->mondai_id))
        ->countBy(fn ($question) => (int) $question->mondai_id)
        ->map(fn ($count) => (int) $count)
        ->all();

    $sectionTypeAliases = function (string $questionType): array {
        $type = strtoupper(trim($questionType));

        return match ($type) {
            'SINGLE' => ['SINGLE', 'CHON_MOT', 'DUNG_SAI', 'TN1', '1_LUA_CHON', 'TRAC_NGHIEM'],
            'MULTIPLE' => ['MULTIPLE', 'CHON_NHIEU', 'TN2', 'NHIEU_LUA_CHON'],
            'MATCHING' => ['MATCHING', 'NOI'],
            'SHORT_ANSWER' => ['SHORT_ANSWER', 'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU'],
            'LONG_ANSWER' => ['LONG_ANSWER', 'TL_DAI', 'DICH_DOAN', 'ESSAY'],
            default => [$type],
        };
    };

    $questionBucketForType = function (string $questionType): string {
        return in_array($questionType, \App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler::MANUAL_GRADING_TYPES, true) ? 'manual' : 'objective';
    };

    $runtimeSections = collect($sections ?? [])
        ->map(function ($section) {
            return [
                'section_code' => (string) ($section->section_code ?? ''),
                'question_bucket' => (string) ($section->question_bucket ?? 'objective'),
                'question_count' => max(0, (int) ($section->question_count ?? 0)),
                'question_types' => collect(json_decode($section->question_types_json ?? '[]', true) ?: [])
                    ->map(fn ($type) => strtoupper(trim((string) $type)))
                    ->filter()
                    ->values()
                    ->all(),
                'current_count' => 0,
            ];
        })
        ->filter(fn ($section) => $section['section_code'] !== '')
        ->values()
        ->all();
    $loadedSectionCounts = [];
    $fallbackSectionCount = 0;
    $resolvedQuestionSectionCodes = [];

    foreach ($countableQuestions as $question) {
        $sectionCode = trim((string) ($question->section_code ?? ''));
        $sectionIndex = collect($runtimeSections)->search(fn ($section) => $section['section_code'] === $sectionCode);

        if ($sectionCode !== '' && $sectionIndex !== false) {
            $runtimeSections[$sectionIndex]['current_count']++;
            $loadedSectionCounts[$sectionCode] = ($loadedSectionCounts[$sectionCode] ?? 0) + 1;
            $resolvedQuestionSectionCodes[(int) ($question->id ?? 0)] = $sectionCode;
        }
    }

    foreach ($countableQuestions as $question) {
        $sectionCode = trim((string) ($question->section_code ?? ''));
        $sectionIndex = collect($runtimeSections)->search(fn ($section) => $section['section_code'] === $sectionCode);

        if ($sectionCode !== '' && $sectionIndex !== false) {
            continue;
        }

        $questionType = (string) ($question->type ?? '');
        $questionBucket = $questionBucketForType($questionType);
        $aliases = $sectionTypeAliases($questionType);
        $fallbackIndex = null;

        foreach ([true, false] as $enforceType) {
            foreach ([true, false] as $requireCapacity) {
                foreach ($runtimeSections as $index => $section) {
                    if (($section['question_bucket'] ?? 'objective') !== $questionBucket) {
                        continue;
                    }

                    if ($requireCapacity && (int) ($section['question_count'] ?? 0) > 0 && (int) ($section['current_count'] ?? 0) >= (int) ($section['question_count'] ?? 0)) {
                        continue;
                    }

                    if ($enforceType && !empty($section['question_types'])) {
                        $matched = false;

                        foreach ($section['question_types'] as $allowedType) {
                            if (in_array(strtoupper((string) $allowedType), $aliases, true)) {
                                $matched = true;
                                break;
                            }
                        }

                        if (!$matched) {
                            continue;
                        }
                    }

                    $fallbackIndex = $index;
                    break 3;
                }
            }
        }

        if ($fallbackIndex === null) {
            continue;
        }

        $fallbackCode = $runtimeSections[$fallbackIndex]['section_code'];
        $runtimeSections[$fallbackIndex]['current_count']++;
        $loadedSectionCounts[$fallbackCode] = ($loadedSectionCounts[$fallbackCode] ?? 0) + 1;
        $fallbackSectionCount++;
        $resolvedQuestionSectionCodes[(int) ($question->id ?? 0)] = $fallbackCode;
    }

    $childrenByParent = collect($questions)->groupBy(fn($question) => $question->parent_id ?? 0);
    $sectionDisplayOrderMap = collect($sections ?? [])
        ->values()
        ->mapWithKeys(fn ($section, $index) => [(string) ($section->section_code ?? '') => $index + 1]);
    $sectionDisplayNameMap = collect($sections ?? [])
        ->mapWithKeys(fn ($section) => [(string) ($section->section_code ?? '') => (string) ($section->section_name ?? '')]);
    $sectionRomanNumerals = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X'];
    $mondaiDisplayOrderMap = collect($mondais ?? [])
        ->values()
        ->mapWithKeys(fn ($mondai, $index) => [(int) ($mondai->id ?? 0) => max(1, (int) ($mondai->sort_order ?? ($index + 1)))]);
    $topLevelQuestions = collect($questions)
        ->filter(fn ($question) => empty($question->parent_id))
        ->sortBy(function ($question) use ($sectionDisplayOrderMap, $mondaiDisplayOrderMap) {
            $sectionOrder = $sectionDisplayOrderMap->get((string) ($question->section_code ?? ''), 999);
            $mondaiOrder = $mondaiDisplayOrderMap->get((int) ($question->mondai_id ?? 0), 999);
            $sortOrder = max(0, (int) ($question->sort_order ?? 0));
            $questionId = max(0, (int) ($question->id ?? 0));

            return sprintf('%04d-%04d-%06d-%06d', $sectionOrder, $mondaiOrder, $sortOrder, $questionId);
        })
        ->values();
    $renderExamHtml = function ($content): string {
        $value = html_entity_decode(trim((string) $content), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if ($value === '') {
            return '';
        }

        return $value !== strip_tags($value) ? $value : nl2br(e($value));
    };
    $renderExamInlineHtml = function ($content) use ($renderExamHtml): string {
        $value = html_entity_decode(trim((string) $content), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if ($value === '') {
            return '';
        }

        $processed = '';

        if ($value === strip_tags($value)) {
            $processed = nl2br(e($value));
        } else {
            $value = preg_replace('/\s*<\/p>\s*<p\b[^>]*>\s*/i', '<br>', $value);
            $value = preg_replace('/^\s*<p\b[^>]*>/i', '', $value);
            $value = preg_replace('/<\/p>\s*$/i', '', $value);
            $processed = $value ?: $renderExamHtml($content);
        }

        return preg_replace_callback('/\[([^\]]+)\]/', function($m) {
            $inner = $m[1];
            $display = '';

            if (str_contains($inner, '|')) {
                $parts = array_map('trim', explode('|', $inner));
                $partsHtml = [];
                foreach($parts as $p) {
                    if (str_starts_with($p, '*')) {
                        $partsHtml[] = '<b style="text-decoration:underline">'.substr($p, 1).'</b>';
                    } else {
                        $partsHtml[] = '<span style="opacity:0.6;font-weight:400">'.$p.'</span>';
                    }
                }
                $display = implode(' <span style="opacity:0.3">/</span> ', $partsHtml);
            } else {
                $display = $inner;
            }

            return '<span style="display:inline-block;padding:0 8px;background:#fef3c7;color:#92400e;border:1px solid #fcd34d;border-radius:6px;font-weight:700;font-size:0.95em;margin:0 4px;box-shadow:inset 0 1px 2px rgba(0,0,0,0.05)">'.$display.'</span>';
        }, $processed);
    };
    $answerLabel = function (int $index): string {
        return chr(65 + $index) . '.';
    };
    $serializeQuestionForEditor = function ($question, $children = null) use ($resolvedQuestionSectionCodes, $questionDisplayContents) {
        $children = collect($children ?? []);
        $questionId = (int) ($question->id ?? 0);
        $resolvedSectionCode = trim((string) ($question->section_code ?? ''));

        if ($resolvedSectionCode === '' && $questionId > 0) {
            $resolvedSectionCode = trim((string) ($resolvedQuestionSectionCodes[$questionId] ?? ''));
        }

        return [
            'id' => $questionId,
            'source' => 'exam',
            'parent_id' => !empty($question->parent_id) ? (int) $question->parent_id : null,
            'mondai_id' => !empty($question->mondai_id) ? (int) $question->mondai_id : null,
            'content' => (string) ($question->content ?? ''),
            'preview_content' => $questionDisplayContents[$questionId] ?? (string) ($question->content ?? ''),
            'content_translations_json' => $question->content_translations_json ?? null,
            'type' => (string) ($question->type ?? ''),
            'section_code' => $resolvedSectionCode,
            'points' => (float) ($question->points ?? 0),
            'explanation' => (string) ($question->explanation ?? ''),
            'options_json' => $question->options_json ?? null,
            'answers' => collect($question->answers ?? [])->map(function ($answer) {
                return [
                    'id' => (int) ($answer->id ?? 0),
                    'content' => (string) ($answer->content ?? ''),
                    'is_correct' => (int) ($answer->is_correct ?? 0),
                    'match_content' => (string) ($answer->match_content ?? ''),
                ];
            })->values()->all(),
            'children' => $children->map(function ($child) use ($questionDisplayContents) {
                return [
                    'id' => (int) ($child->id ?? 0),
                    'parent_id' => !empty($child->parent_id) ? (int) $child->parent_id : null,
                    'mondai_id' => !empty($child->mondai_id) ? (int) $child->mondai_id : null,
                    'content' => (string) ($child->content ?? ''),
                    'preview_content' => $questionDisplayContents[$child->id] ?? (string) ($child->content ?? ''),
                    'type' => (string) ($child->type ?? ''),
                    'section_code' => trim((string) ($child->section_code ?? '')) !== ''
                        ? (string) $child->section_code
                        : (string) ($resolvedQuestionSectionCodes[(int) ($child->id ?? 0)] ?? ''),
                    'points' => (float) ($child->points ?? 0),
                    'explanation' => (string) ($child->explanation ?? ''),
                    'options_json' => $child->options_json ?? null,
                    'answers' => collect($child->answers ?? [])->map(function ($answer) {
                        return [
                            'id' => (int) ($answer->id ?? 0),
                            'content' => (string) ($answer->content ?? ''),
                            'is_correct' => (int) ($answer->is_correct ?? 0),
                            'match_content' => (string) ($answer->match_content ?? ''),
                        ];
                    })->values()->all(),
                ];
            })->values()->all(),
        ];
    };
    $questionTypeDisplayNames = [
        'CHON_MOT' => '1 đáp án đúng',
        'CHON_NHIEU' => 'Nhiều đáp án đúng',
        'DUNG_SAI' => 'Đúng / Sai',
        'NOI' => 'Câu hỏi nối',
        'DIEN_KHYET' => 'Điền chỗ trống',
        'KEO_THA' => 'Kéo thả',
        'KEO_THA_CHU' => 'Sắp xếp câu / từ',
        'CHON_TU_DROP' => 'Chọn từ dropdown',
        'VUNG_NONG' => 'Hotspot',
        'CHON_HINH_ANH' => 'Chọn hình ảnh',
        'AUDIO_CHON_TRANH' => 'Nghe audio chọn tranh',
        'AUDIO_TRAC_NGHIEM' => 'Nghe audio chọn câu trắc nghiệm',
        'DOC_DOAN_TRAC_NGHIEM' => 'Đọc đoạn văn + trắc nghiệm',
        'TL_NGAN' => 'Tự luận ngắn',
        'TL_DAI' => 'Tự luận dài',
        'DICH_CAU' => 'Dịch câu',
        'DICH_DOAN' => 'Dịch đoạn',
        'VIET_LAI_CAU' => 'Viết lại câu',
        'TAI_FILE' => 'Tải file',
        'GHI_AM' => 'Ghi âm',
    ];
    $formatQuestionTypeNames = function ($types) use ($questionTypeDisplayNames): string {
        return collect($types)
            ->map(function ($type) use ($questionTypeDisplayNames) {
                $code = strtoupper(trim((string) $type));
                return $questionTypeDisplayNames[$code] ?? $code;
            })
            ->filter()
            ->implode(', ');
    };
    $initialEditSections = is_array($initialEditSections ?? null) ? $initialEditSections : [];
    $editBankCategories = is_array($editBankCategories ?? null) ? $editBankCategories : [];
    $editQuestionGroups = is_array($editQuestionGroups ?? null) ? $editQuestionGroups : [];
    $randomSectionSummaries = $randomSectionSummaries instanceof \Illuminate\Support\Collection
        ? $randomSectionSummaries
        : collect($randomSectionSummaries ?? []);
    $structureAudit = is_array($structureAudit ?? null) ? $structureAudit : [];
    $auditSectionMap = collect($structureAudit['sections'] ?? [])->keyBy('section_code');
    $totalConfiguredQuestions = (int) ($structureAudit['configured_total'] ?? $totalConfiguredQuestions);
    $currentQuestionCount = (int) ($structureAudit['current_total'] ?? $currentQuestionCount);
    $loadedSectionCounts = collect($structureAudit['sections'] ?? [])->pluck('current_count', 'section_code')->all();
    $fallbackSectionCount = (int) ($structureAudit['fallback_count'] ?? $fallbackSectionCount);
    $questionStructureIsExact = (bool) ($structureAudit['is_exact_match'] ?? false);
    $remainingQuestionCount = max((int) ($structureAudit['missing_total'] ?? max($totalConfiguredQuestions - $currentQuestionCount, 0)), 0);
    $extraQuestionCount = max((int) ($structureAudit['extra_total'] ?? max($currentQuestionCount - $totalConfiguredQuestions, 0)), 0);
    $completionPercent = $totalConfiguredQuestions > 0 ? min(100, round(($currentQuestionCount / $totalConfiguredQuestions) * 100)) : ($currentQuestionCount > 0 ? 100 : 0);
    $isRandomPerStudent = ($exam->question_generation_mode ?? 'fixed') === 'random_per_student';
    $randomSectionSourceCounts = [];
    $randomMondaiSourceCounts = [];

    if ($isRandomPerStudent) {
        foreach ($initialEditSections as $editSection) {
            $sectionCode = (string) ($editSection['section_code'] ?? '');
            $sources = collect(data_get($editSection, 'selection_rules.sources', []))
                ->filter(fn ($source) => is_array($source));

            if ($sectionCode !== '') {
                $randomSectionSourceCounts[$sectionCode] = $sources
                    ->sum(fn ($source) => max(0, (int) ($source['requested_total'] ?? $source['count'] ?? 0)));
            }

            foreach ($sources as $source) {
                $mondaiId = max(0, (int) ($source['mondai_id'] ?? 0));

                if ($mondaiId <= 0) {
                    continue;
                }

                $randomMondaiSourceCounts[$mondaiId] = ($randomMondaiSourceCounts[$mondaiId] ?? 0)
                    + max(0, (int) ($source['requested_total'] ?? $source['count'] ?? 0));
            }
        }
    }

    $importTabs = $isRandomPerStudent
        ? ['category', 'group']
        : ['random', 'category', 'bank', 'group'];
    $textResponseQuestionTypes = ['short_answer', 'long_answer', 'TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU'];
    $isTextResponseQuestion = function ($type) use ($textResponseQuestionTypes): bool {
        return in_array((string) $type, $textResponseQuestionTypes, true);
    };
    $formatManualDuration = function (int $seconds): string {

        if ($seconds <= 0) {
            return 'Không giới hạn';
        }

        $minutes = intdiv($seconds, 60);
        $remain = $seconds % 60;

        if ($minutes > 0 && $remain > 0) {
            return $minutes . ' phút ' . $remain . ' giây';
        }

        if ($minutes > 0) {
            return $minutes . ' phút';
        }

        return $seconds . ' giây';
    };
    $extractQuestionOptions = function ($question): array {
        $decoded = json_decode($question->options_json ?? '[]', true);
        return is_array($decoded) ? $decoded : [];
    };
    $groupHeaderFileMap = $groupHeaderFileMap ?? [];
    $resolveGroupHeaderMedia = function ($question) use ($extractQuestionOptions, $groupHeaderFileMap): ?array {
        $options = $extractQuestionOptions($question);
        $fileUrl = trim((string) ($options['file_url'] ?? ''));
        $groupId = (int) ($options['group_id'] ?? 0);

        if ('' === $fileUrl && $groupId > 0) {
            $fileUrl = trim((string) ($groupHeaderFileMap[$groupId] ?? ''));
        }

        if ('' === $fileUrl) {
            return null;
        }

        $path = parse_url($fileUrl, PHP_URL_PATH);
        $extension = strtolower(pathinfo($path ?: $fileUrl, PATHINFO_EXTENSION));
        $kind = match (true) {
            in_array($extension, ['mp3', 'wav', 'ogg', 'm4a', 'aac'], true) => 'audio',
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
    $shouldHideQuestionGroupHeaderName = function ($question) use ($extractQuestionOptions, $normalizeQuestionGroupHeaderText): bool {
        $options = $extractQuestionOptions($question);

        if (trim((string) ($options['source'] ?? '')) !== 'question_group') {
            return false;
        }

        $groupName = $normalizeQuestionGroupHeaderText($options['group_name'] ?? '');
        $contentText = $normalizeQuestionGroupHeaderText($question->content ?? '');

        return $groupName !== '' && $contentText !== '' && $groupName === $contentText;
    };
    $resolveQuestionSupportMedia = function ($question) use ($extractQuestionOptions): array {
        $options = $extractQuestionOptions($question);
        $image = trim((string) ($question->group_file ?? ''));
        $audio = null;

        if ('' === $image && isset($options['image']) && is_string($options['image'])) {
            $image = trim($options['image']);
        }

        if (isset($options['audio']) && is_string($options['audio'])) {
            $audio = trim($options['audio']);
        }

        return [
            'image' => '' !== $image ? $image : null,
            'audio' => '' !== trim((string) $audio) ? trim((string) $audio) : null,
        ];
    };
    $getQuestionDisplayAnswers = function($q) {
        if ($q->type === 'AUDIO_CHON_TRANH' || $q->type === 'CHON_HINH_ANH') {
            $opts = json_decode($q->options_json ?? '[]', true) ?: [];
            $optionItems = [];

            if (isset($opts['options']) && is_array($opts['options'])) {
                $optionItems = $opts['options'];
            } elseif (array_is_list($opts)) {
                $optionItems = $opts;
            }

            if (!empty($optionItems)) {
                return collect($optionItems)->map(function($opt, $idx) {
                    $image = $opt['image'] ?? null;

                    if($image && !str_starts_with($image, 'http') && !str_starts_with($image, '/storage/')) {
                        $image = '/storage/' . ltrim($image, '/');
                    }
                    return (object)[
                        'id' => $idx,
                        'content' => $opt['text'] ?? '',
                        'is_correct' => !empty($opt['is_correct']),
                        'image' => $image
                    ];
                });
            }
        }

        return $q->answers;
    };
    $statusText = $exam->status === 'published' ? 'Đang phát hành' : ($exam->status === 'closed' ? 'Đã kết thúc' : 'Bản nháp');
    $statusIcon = $exam->status === 'published' ? 'fa-check-circle' : ($exam->status === 'closed' ? 'fa-lock' : 'fa-pencil-square-o');
    $examTypeText = match($exam->exam_type ?? 'multiple_choice') {
        'essay' => 'Tự luận',
        'mixed' => 'Trắc nghiệm + Tự luận',
        default => 'Trắc nghiệm',
    };
    $examKindText = match($exam->exam_kind ?? 'test') {
        'practice' => 'Thực hành',
        'mock_test' => 'Thi thử - test kiến thức',
        default => 'Kiểm tra',
    };
    $examCategoryText = $exam->category_name ?: 'Chưa gắn danh mục';
    $examModeText = [
        'basic_quiz' => 'Bài tập trắc nghiệm nhanh',
        'standard_exam' => 'Đề kiểm tra thông thường',
        'language_exam' => 'Đề thi ngôn ngữ',
        'advanced_custom' => 'Đề tùy chỉnh nâng cao',
    ][$exam->exam_mode ?? 'standard_exam'] ?? 'Đề kiểm tra thông thường';
    $languageText = [
        'en' => 'Tiếng Anh',
        'ko' => 'Tiếng Hàn',
        'ja' => 'Tiếng Nhật',
        'zh' => 'Tiếng Trung',
    ][$exam->language_code ?? ''] ?? null;
    $frameworkText = $exam->framework_code ? strtoupper(str_replace('_', ' ', $exam->framework_code)) : null;
    $levelText = $exam->level_code ? strtoupper(str_replace('_', ' ', $exam->level_code)) : null;
@endphp

<div class="col-md-12 exam-show-shell">
    <x-center.page-header
        :title="$exam->title"
        description="Chọn phần thi và thêm câu hỏi cho đề."
        icon="fa-file-text-o"
        badge="Bước 2"
    >
        <x-slot name="actions">
            <form action="/admincp/center/thi/{{ $exam->id }}/shuffle" method="POST" style="display:inline;margin:0">
                @csrf
                <button type="submit" class="center-page-header-btn" title="Xáo trộn câu hỏi">
                    <i class="fa fa-random" aria-hidden="true"></i>
                    <span>Xáo đề</span>
                </button>
            </form>
            <a href="/admincp/center/thi" class="center-page-header-btn">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Danh sách đề</span>
            </a>
        </x-slot>
    </x-center.page-header>

    @include('trungtam.partials._exam_wizard', ['step' => 2, 'exam' => $exam])
    <script>
        if (window.setThreeStepWizard) setThreeStepWizard(2);

        window.__examWizardBeforeUnload = true;
    </script>
    @if(session('error_message'))
    <div class="alert alert-danger" style="border-radius:10px">{{ session('error_message') }}</div>
    @endif

    @if(session('flash_error'))
    <div class="alert alert-danger" style="border-radius:10px">{{ session('flash_error') }}</div>
    @endif

    <div class="ex-page-nav">
        <button type="button" class="ex-page-nav-link" onclick="focusExamSurface('structure')">
            <i class="fa fa-sitemap"></i> Chọn phần thi
        </button>
        <button type="button" class="ex-page-nav-link" onclick="focusExamSurface('settings')">
            <i class="fa fa-sliders"></i> Cấu hình đề
        </button>
        <button type="button" class="ex-page-nav-link" onclick="focusExamSurface('import')">
            <i class="fa fa-database"></i> Nguồn nhập
        </button>
        <button type="button" class="ex-page-nav-link" onclick="focusExamSurface('questions')">
            <i class="fa fa-list-ol"></i> Danh sách câu hỏi
        </button>
        <button type="button" class="ex-page-nav-link" onclick="focusExamSurface('finish')">
            <i class="fa fa-flag-checkered"></i> Hoàn tất bước 2
        </button>
    </div>

@include('trungtam.exam.partials.show_settings_board')
@include('trungtam.exam.partials.show_structure_board')
@include('trungtam.exam.partials.show_import_board')
@include('trungtam.exam.partials.show_question_board')
@include('trungtam.exam.partials.show_scripts')
</div>
@stop
