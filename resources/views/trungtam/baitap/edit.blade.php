@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
@once('center-form-file-assets')
    <link rel="stylesheet" href="/css/center-form-file.css?v=1.3">
    <script src="/js/center-form-file.js?v=1.0"></script>
@endonce
@if(request('embed') == 'program')
<style>
    .col-md-3.left_col, .top_nav, footer, .page-title, .center-page-header-actions { display: none !important; }
    .right_col { margin-left: 0 !important; padding: 0 !important; background: transparent !important; min-height: auto !important; }
    body { background: transparent !important; }
</style>
@endif

@if(request('success') == 1)
<script>
    window.parent.postMessage({
        action: 'homework_updated',
        id: '{{ $homework->id }}',
        name: @json($homework->ten),
        si: '{{ request("si") }}',
        li: '{{ request("li") }}',
        ii: '{{ request("ii") }}'
    }, '*');
</script>
@endif
<style>
    .center-page-header-btn--primary {
        background: #fff !important;
        border-color: #fff !important;
        color: var(--primary-color, #1E3A8A) !important;
    }
    .center-page-header-btn--primary:hover {
        background: #f8fafc !important;
        color: var(--primary-dark, #172554) !important;
    }
    .bt-section-add-btn {
        align-items: center;
        background: #fff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        color: #334155 !important;
        display: inline-flex;
        flex: 0 0 auto;
        font-size: 13px !important;
        font-weight: 700 !important;
        gap: 6px;
        height: 36px !important;
        justify-content: center;
        line-height: 1 !important;
        margin: 0 !important;
        padding: 0 14px !important;
        white-space: nowrap;
    }
    .bt-section-add-btn:hover {
        background: #f8fafc !important;
        border-color: #94a3b8 !important;
        color: #0f172a !important;
    }
    .bt-section-heading {
        align-items: center;
        display: flex;
        gap: 12px;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .bt-section-heading label {
        min-width: 0;
    }
    .bt-form-section {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 18px;
        padding: 16px 18px;
    }
    .bt-form-section--dashed {
        border-style: dashed;
    }
    .bt-file-row > div {
        min-width: 0;
    }
    .bt-file-row > div span {
        overflow-wrap: anywhere;
    }
    .bt-file-row {
        align-items: center;
        background: #fff;
        border: 1px solid #dbe4ef;
        border-radius: 12px;
        display: grid;
        gap: 12px;
        grid-template-columns: minmax(0, 1fr) minmax(220px, 1fr) 36px;
        margin-bottom: 10px;
        padding: 10px 12px;
    }
    .bt-file-picker {
        align-items: center;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        display: flex;
        min-height: 44px;
        min-width: 0;
        padding: 6px 10px;
    }
    .bt-file-picker .center-form-file {
        width: 100%;
    }
    .bt-file-current {
        align-items: center;
        display: flex;
        gap: 10px;
        min-height: 42px;
        min-width: 0;
    }
    .bt-file-current span {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .bt-file-current a {
        flex: 0 0 auto;
        margin-left: auto;
    }
    .bt-file-row .form-control {
        margin: 0;
        width: 100%;
    }
    .bt-icon-delete-btn {
        align-items: center;
        background: #fef2f2 !important;
        border: 1px solid #fecaca !important;
        border-radius: 8px !important;
        color: #ef4444 !important;
        display: inline-flex;
        height: 32px !important;
        justify-content: center;
        margin: 0 !important;
        padding: 0 !important;
        transition: all 0.15s ease;
        width: 32px !important;
    }
    .bt-icon-delete-btn:hover {
        background: #fee2e2 !important;
        border-color: #fca5a5 !important;
        color: #b91c1c !important;
    }
    .bt-file-delete {
        align-items: center;
        align-self: center;
        display: inline-flex;
        height: 36px !important;
        justify-content: center;
        margin: 0;
        padding: 0 !important;
        width: 36px;
    }
    .bt-settings-grid {
        display: grid;
        gap: 12px;
        grid-template-columns: minmax(180px, 1fr) minmax(0, 2fr);
    }
    .bt-quiz-heading {
        align-items: center;
        display: flex;
        gap: 12px;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .bt-quiz-actions {
        align-items: center;
        display: grid;
        gap: 8px;
        grid-template-columns: repeat(2, 160px);
        justify-content: flex-end;
    }
    .bt-quiz-action {
        align-items: center;
        border-radius: 9px !important;
        display: inline-flex;
        font-size: 12px !important;
        font-weight: 700 !important;
        gap: 7px;
        height: 38px;
        justify-content: center;
        margin: 0;
        padding: 0 14px !important;
        white-space: nowrap;
        width: 100%;
    }
    .bt-quiz-action--secondary {
        background: #fff !important;
        border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), .28) !important;
        color: var(--primary-color, #1E3A8A) !important;
    }
    .bt-quiz-action--secondary:hover {
        background: rgba(var(--primary-rgb, 30, 58, 138), .05) !important;
        border-color: var(--primary-color, #1E3A8A) !important;
    }
    .bt-quiz-action--primary {
        background: #1e293b !important;
        border: 1px solid transparent !important;
        box-shadow: 0 6px 14px rgba(15, 23, 42, .14);
        color: #fff !important;
    }
    .bt-quiz-action--primary:hover {
        background: #0f172a !important;
        box-shadow: 0 8px 18px rgba(15, 23, 42, .2);
        color: #fff !important;
        transform: translateY(-1px);
    }
    .bt-question-picker {
        background: #fff;
        border: 1px solid #dbe3ee !important;
        border-radius: 12px !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, .05) !important;
        margin-top: 12px;
        padding: 16px !important;
    }
    .bt-question-picker__toolbar {
        align-items: start;
        display: grid;
        gap: 12px;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        margin-bottom: 14px;
    }
    .bt-question-picker__field label,
    .bt-question-picker__search label {
        color: #52657d;
        display: block;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .bt-question-picker__field .form-control,
    .bt-question-picker__search .form-control {
        min-height: 44px;
    }
    .bt-question-picker__search-box {
        position: relative;
    }
    .bt-question-picker__search-box i {
        color: #94a3b8;
        left: 13px;
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 1;
    }
    .bt-question-picker__search-box .form-control {
        padding-left: 38px !important;
    }
    .bt-question-picker__meta {
        align-items: center;
        display: flex;
        gap: 12px;
        justify-content: space-between;
        margin-bottom: 12px;
    }
    .bt-question-picker__summary {
        color: #64748b !important;
        font-size: 12px !important;
        font-weight: 600 !important;
    }
    .bt-question-picker__filters {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: flex-end;
    }
    .bt-question-picker__filters .btn {
        border-radius: 8px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        height: 34px;
        margin: 0;
        padding: 0 13px !important;
    }
    .bt-question-picker__results {
        border: 1px solid #e2e8f0;
        border-radius: 10px !important;
        max-height: 340px !important;
        overflow: auto !important;
    }
    .bt-question-picker__results .btn-primary {
        background: var(--primary-color, #1E3A8A) !important;
        border-color: var(--primary-color, #1E3A8A) !important;
        color: #fff !important;
    }
    .bt-question-picker__results .btn-primary:hover {
        background: var(--primary-dark, #172554) !important;
        border-color: var(--primary-dark, #172554) !important;
    }
    .bt-question-picker__load-more-wrap {
        padding-top: 14px;
        text-align: center;
    }
    .bt-question-picker__load-more {
        align-items: center;
        background: #f8fafc !important;
        border: 1px solid #dbe3ee !important;
        border-radius: 999px !important;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .07);
        color: #334155 !important;
        display: inline-flex;
        font-size: 12px !important;
        font-weight: 700 !important;
        gap: 8px;
        justify-content: center;
        min-height: 42px;
        min-width: 218px;
        padding: 0 18px !important;
        transition: background-color .18s ease, border-color .18s ease, box-shadow .18s ease, color .18s ease, transform .18s ease;
    }
    .bt-question-picker__load-more:hover:not(:disabled) {
        background: rgba(var(--primary-rgb, 30, 58, 138), .05) !important;
        border-color: rgba(var(--primary-rgb, 30, 58, 138), .3) !important;
        box-shadow: 0 5px 14px rgba(15, 23, 42, .1);
        color: var(--primary-color, #1E3A8A) !important;
        transform: translateY(-1px);
    }
    .bt-question-picker__load-more:disabled {
        box-shadow: none;
        cursor: wait;
        opacity: .7;
    }
    .bt-question-picker__load-more i {
        font-size: 11px;
        width: 12px;
    }
    .bt-question-row-actions {
        align-items: center;
        display: flex;
        flex: 0 0 auto;
        gap: 6px;
    }
    .bt-question-result-row {
        align-items: center;
        display: flex;
        gap: 12px;
        justify-content: space-between;
    }
    .bt-question-action {
        align-items: center;
        border-radius: 7px !important;
        box-shadow: none !important;
        display: inline-flex !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        gap: 6px;
        height: 32px !important;
        justify-content: center;
        line-height: 1 !important;
        margin: 0 !important;
        padding: 0 12px !important;
        white-space: nowrap;
    }
    .bt-question-action i {
        align-items: center;
        display: inline-flex;
        font-size: 12px;
        height: 14px;
        justify-content: center;
        line-height: 1;
        margin: 0;
        width: 14px;
    }
    .bt-question-action--view {
        background: #f8fafc !important;
        border: 1px solid #dbe3ee !important;
        color: #64748b !important;
        padding: 0 !important;
        width: 32px;
    }
    .bt-question-action--group {
        background: #fff !important;
        border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), .25) !important;
        color: var(--primary-color, #1E3A8A) !important;
        min-width: 130px;
    }
    .bt-question-action--choose {
        background: var(--primary-color, #1E3A8A) !important;
        border: 1px solid var(--primary-color, #1E3A8A) !important;
        color: #fff !important;
        min-width: 112px;
    }
    .bt-question-action:hover {
        transform: translateY(-1px);
    }
    .bt-question-action:focus {
        outline: 0 !important;
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .12) !important;
    }
    .center-management-responsive .form-control,
    .center-management-responsive textarea,
    .center-management-responsive input:not([type="radio"]):not([type="checkbox"]):not([type="file"]) {
        min-height: 42px;
        border-color: #dbe4ef;
        border-radius: 12px !important;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }
    .center-management-responsive .form-control:focus,
    .center-management-responsive textarea:focus,
    .center-management-responsive input:not([type="radio"]):not([type="checkbox"]):not([type="file"]):focus {
        border-color: #94a3b8 !important;
        box-shadow: 0 0 0 3px rgba(100, 116, 139, .15) !important;
        outline: 0 !important;
    }
    .center-management-responsive input[type="radio"] {
        accent-color: #475569;
    }
    .center-management-responsive textarea { min-height: 92px; }
    .center-management-responsive label { color: #52657d; font-size: 12px !important; font-weight: 700 !important; }

    @media (max-width: 640px) {
        .bt-section-heading {
            align-items: stretch !important;
            flex-direction: column !important;
        }
        .bt-section-heading .bt-section-add-btn { width: 100%; }
        .bt-file-row {
            align-items: stretch;
            grid-template-columns: minmax(0, 1fr);
        }
        .bt-file-row > div,
        .bt-file-row .form-control { width: 100% !important; }
        .bt-file-row .btn-danger { justify-self: end; }
        .bt-settings-grid { grid-template-columns: minmax(0, 1fr); }
        .bt-quiz-heading { align-items: stretch; flex-direction: column; }
        .bt-quiz-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .bt-quiz-action { padding: 0 10px !important; width: 100%; }
        .bt-question-picker { padding: 12px !important; }
        .bt-question-picker__toolbar { grid-template-columns: minmax(0, 1fr); }
        .bt-question-picker__meta { align-items: stretch; flex-direction: column; }
        .bt-question-picker__filters { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .bt-question-picker__filters .btn { padding: 0 8px !important; width: 100%; }
        .bt-question-result-row { align-items: stretch; flex-direction: column; }
        .bt-question-row-actions { display: grid; grid-template-columns: 32px minmax(0, 1fr) minmax(0, 1fr); width: 100%; }
        .bt-question-action--group,
        .bt-question-action--choose { min-width: 0; width: 100%; }
        .center-management-responsive > div[style*="padding:28px"] { padding: 18px !important; }
    }

    #btItemsContainer .ck-editor__editable_inline {
        min-height: 240px;
        border-radius: 0 0 12px 12px !important;
        color: #0f172a;
        font-size: 14px;
    }
    #btItemsContainer .ck.ck-editor__main > .ck-editor__editable:not(.ck-focused) {
        border-color: #cbd5e1 !important;
    }
    #btItemsContainer .ck.ck-editor__main > .ck-editor__editable.ck-focused {
        border-color: #94a3b8 !important;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, .25) !important;
    }
    #btItemsContainer .ck-toolbar {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        border-radius: 12px 12px 0 0 !important;
    }
    .bt-selection-toolbar { align-items: center; background: #fff; border: 1px solid #dbe4ef; border-radius: 12px; display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between; margin-bottom: 12px; padding: 10px 12px; position: sticky; top: 0; z-index: 3; }
    .bt-selection-count { color: #334155; font-size: 12px; font-weight: 700; }
    .bt-selection-count strong { color: var(--primary-color, #1E3A8A); font-size: 14px; }
    .bt-selection-tabs { display: flex; gap: 6px; }
    .bt-selection-tab { background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; color: #475569 !important; font-size: 12px !important; font-weight: 700 !important; min-height: 34px; padding: 6px 10px !important; }
    .bt-selection-tab.is-active { background: #fef2f2 !important; border-color: var(--primary-color, #1E3A8A) !important; color: var(--primary-color, #1E3A8A) !important; }
    .bt-question-picker__bulk { align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; display: flex; gap: 10px; justify-content: space-between; margin-bottom: 12px; padding: 9px 10px; }
    .bt-question-picker__bulk-summary { color: #64748b; font-size: 11px; font-weight: 600; }
    .bt-question-picker__bulk-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
    .bt-question-picker__bulk-button { align-items: center; background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; color: #334155 !important; display: inline-flex; font-size: 11px !important; font-weight: 700 !important; gap: 6px; min-height: 32px; padding: 6px 10px !important; }
    .bt-question-picker__bulk-button--select { border-color: rgba(var(--primary-rgb, 30, 58, 138), .35) !important; color: var(--primary-color, #1E3A8A) !important; }
    .bt-question-picker__bulk-button:disabled { background: #f1f5f9 !important; border-color: #e2e8f0 !important; color: #94a3b8 !important; cursor: default; opacity: 1; }
    .bt-selection-empty { border: 1px dashed #cbd5e1; border-radius: 10px; color: #64748b; font-size: 12px; padding: 20px; text-align: center; }
    .bt-selected-card.is-collapsed > :not(.q-compact-header):not(input[type="hidden"]) { display: none; }
    .bt-selected-card.is-collapsed { border-radius: 10px; box-shadow: none; margin-bottom: 8px; padding: 10px 12px; }
    .bt-selected-card.is-collapsed .q-compact-header { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }
    .bt-selected-summary { color: #334155; flex: 1; font-size: 12px; font-weight: 600; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .bt-selected-detail-toggle { background: #fff !important; border: 1px solid #cbd5e1 !important; border-radius: 7px !important; color: #475569 !important; flex: 0 0 auto; font-size: 11px !important; font-weight: 700 !important; padding: 5px 8px !important; }
    .bt-question-action--choose:disabled { background: #e2e8f0 !important; border-color: #e2e8f0 !important; color: #475569 !important; cursor: default; opacity: 1; transform: none; }
    .bt-homework-toast-host { align-items: flex-end; display: flex; flex-direction: column; gap: 10px; pointer-events: none; position: fixed; right: 24px; top: 84px; width: min(440px, calc(100vw - 32px)); z-index: 2147483000; }
    .bt-homework-toast { align-items: center; background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; box-shadow: 0 12px 30px rgba(15, 23, 42, .18); color: #166534; display: flex; font-size: 13px; font-weight: 700; gap: 12px; max-width: 100%; padding: 12px 14px; pointer-events: auto; width: max-content; }
    .bt-homework-toast--removed { background: #fff7ed; border-color: #fdba74; color: #9a3412; }
    .bt-homework-toast button { background: #fff; border: 1px solid currentColor; border-radius: 7px; color: inherit; cursor: pointer; flex: 0 0 auto; font-size: 12px; font-weight: 800; padding: 5px 8px; }
    @media (max-width: 640px) {
        .bt-selection-tabs { width: 100%; }
        .bt-selection-tab { flex: 1; }
        .bt-question-picker__bulk { align-items: stretch; flex-direction: column; }
        .bt-question-picker__bulk-actions { display: grid; grid-template-columns: minmax(0, 1fr); }
        .bt-question-picker__bulk-button { justify-content: center; width: 100%; }
        .bt-homework-toast-host { align-items: stretch; left: 12px; right: 12px; top: 72px; width: auto; }
        .bt-homework-toast { width: auto; }
    }
</style>

@php
    $pageMode = $pageMode ?? 'edit';
    $isCreateMode = $pageMode === 'create';
    $pageTitle = $isCreateMode ? 'Thêm bài tập' : 'Chỉnh sửa bài tập';
    $pageSubtitle = $isCreateMode ? 'Tạo mới bài tập và cấu hình nội dung' : 'Cập nhật thông tin và nội dung bài tập';
    $submitLabel = $isCreateMode ? 'Thêm bài tập' : 'Cập nhật';
    $submitIcon = $isCreateMode ? 'plus' : 'save';
    $formId = $isCreateMode ? 'formCreateBt' : 'formEditBt';
    $formAction = $isCreateMode ? '/admincp/center/bai-tap/them' : '/admincp/center/bai-tap/' . $homework->id . '/sua';
    $editingMode = old('loai_bai_tap', ($homework->loai_bai_tap ?? 'file')) === 'quiz' ? 'quiz' : 'file';
    $currentStatus = old('trang_thai', $homework->trang_thai ?? 'published');
    $currentProgramId = (int) old('program_id', $homework->program_id ?? 0);
    $currentResultPublishMode = old('result_publish_mode', $homework->result_publish_mode ?? 'manual_publish');
    $currentPassPercent = (int) old('ti_le_dat', $homework->ti_le_dat ?? 50);
    $currentMaxAttempts = (int) old('max_attempts', $homework->max_attempts ?? 1);
    $defaultMaxFileSizeMb = (int) ceil(config('center.upload_max_size', 10240) / 1024);
    $defaultAllowedFileTypes = \App\Helpers\CenterHomeworkFileTypeHelper::toCsv(
        $homework->allowed_file_types ?? null,
        config('center.allowed_upload_mimes', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar,pptx')
    );
    $programOptions = collect($programs)->map(fn ($program) => [
        'value' => (string) $program->id,
        'label' => $program->ten,
        'title' => $program->ten,
        'attributes' => [],
    ])->all();
    $statusOptions = [
        ['value' => 'published', 'label' => 'Public', 'title' => 'Public', 'attributes' => []],
        ['value' => 'draft', 'label' => 'Bản nháp', 'title' => 'Bản nháp', 'attributes' => []],
        ['value' => 'closed', 'label' => 'Đã đóng', 'title' => 'Đã đóng', 'attributes' => []],
    ];
    $publishModeOptions = [
        ['value' => 'manual_publish', 'label' => 'Chờ giáo viên công bố', 'title' => 'Chờ giáo viên công bố', 'attributes' => []],
        ['value' => 'immediate_auto', 'label' => 'Hiển thị ngay sau khi nộp', 'title' => 'Hiển thị ngay sau khi nộp', 'attributes' => []],
        ['value' => 'after_manual_grade', 'label' => 'Đợi chấm tay xong mới công bố', 'title' => 'Đợi chấm tay xong mới công bố', 'attributes' => []],
    ];
    $subjectOptions = collect($subjects)->map(fn ($subject) => [
        'value' => (string) $subject->id,
        'label' => $subject->ten_monhoc,
        'title' => $subject->ten_monhoc,
        'attributes' => [],
    ])->all();
@endphp

<div class="col-md-12 center-management-responsive">
    <x-center.page-header :title="$pageTitle" :description="$pageSubtitle" icon="fa-pencil">
        <x-slot:actions>
            @if(request('embed') == 'program')
                <button type="button" class="center-page-header-btn" onclick="window.parent.postMessage({action:'close_iframe', si: '{{ request('si') }}', li: '{{ request('li') }}', ii: '{{ request('ii') }}'}, '*')">
                    <i class="fa fa-times" aria-hidden="true"></i>
                    <span>Đóng</span>
                </button>
            @else
                <a href="/admincp/center/bai-tap" class="center-page-header-btn">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    <span>Quay lại</span>
                </a>
            @endif
            <button type="submit" form="{{ $formId }}" class="center-page-header-btn center-page-header-btn--primary">
                <i class="fa fa-{{ $submitIcon }}" aria-hidden="true"></i>
                <span>{{ $submitLabel }}</span>
            </button>
        </x-slot:actions>
    </x-center.page-header>

    @if(session('flash_error') || session('error'))
    <div
        style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
        ✕ {{ session('flash_error') ?: session('error') }}</div>
    @elseif(session('flash_message'))
        @php
            $isErrMsg = str_starts_with(mb_strtolower(trim((string)session('flash_message'))), 'lỗi');
        @endphp
        @if($isErrMsg)
        <div
            style="background:#fee2e2;color:#991b1b;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
            ✕ {{ session('flash_message') }}</div>
        @else
        <div
            style="background:#d1fae5;color:#065f46;padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:13px">
            ✓ {{ session('flash_message') }}</div>
        @endif
    @endif

    <div style="background:#fff;border-radius:16px;padding:28px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1)">
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" id="{{ $formId }}">
            @csrf
            @if(request('embed') == 'program')
                <input type="hidden" name="embed" value="program">
                <input type="hidden" name="si" value="{{ request('si') }}">
                <input type="hidden" name="li" value="{{ request('li') }}">
                <input type="hidden" name="ii" value="{{ request('ii') }}">
                @if(request('program_id'))
                    <input type="hidden" name="program_id" value="{{ request('program_id') }}">
                @endif
            @endif

            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;margin-bottom:18px">
                <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:10px">Hình thức giao bài</div>
                <label style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;cursor:pointer">
                    <input type="radio" name="loai_bai_tap" value="file" {{ $editingMode === 'file' ? 'checked' : '' }} onchange="syncHomeworkModeUI()">
                    <span>
                        <strong>Giao bằng File đính kèm</strong><br>
                        <span style="font-size:12px;color:#64748b">Học viên nộp nội dung/file bài làm, giáo viên chấm thủ công.</span>
                    </span>
                </label>
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer">
                    <input type="radio" name="loai_bai_tap" value="quiz" {{ $editingMode === 'quiz' ? 'checked' : '' }} onchange="syncHomeworkModeUI()">
                    <span>
                        <strong>Giao dạng Trắc nghiệm trên hệ thống</strong><br>
                        <span style="font-size:12px;color:#64748b">Cho phép mọi loại câu hỏi, hệ thống sẽ tự tách phần auto chấm và phần chấm tay.</span>
                    </span>
                </label>
            </div>

            <div class="form-group"><label style="font-size:13px;font-weight:500">Tên bài tập <span
                        style="color:#ef4444">*</span></label><input type="text" name="ten" class="form-control"
                    value="{{ old('ten', $homework->ten ?? '') }}" required style="border-radius:10px"></div>
            <div class="form-group"><label style="font-size:13px;font-weight:500">Mô tả / Hướng dẫn
                    chung</label><textarea name="mo_ta" class="form-control" rows="2"
                    style="border-radius:10px">{{ old('mo_ta', $homework->mo_ta ?? '') }}</textarea></div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
                <div class="form-group">
                    <label for="homeworkAssignedAt">Ngày giao</label>
                    <input type="datetime-local" id="homeworkAssignedAt" name="ngay_giao" class="form-control"
                        value="{{ old('ngay_giao', !empty($homework->ngay_giao) ? date('Y-m-d\TH:i', strtotime($homework->ngay_giao)) : '') }}">
                </div>
                <div class="form-group">
                    <label for="homeworkDueAt">Hạn nộp</label>
                    <input type="datetime-local" id="homeworkDueAt" name="han_nop" class="form-control"
                        value="{{ old('han_nop', !empty($homework->han_nop) ? date('Y-m-d\TH:i', strtotime($homework->han_nop)) : '') }}">
                </div>
            </div>

            <div id="modeText" class="bt-form-section bt-form-section--dashed">
                <div class="bt-section-heading">
                    <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Bài tập / Câu
                        hỏi</label>
                    <button type="button" class="btn btn-sm bt-section-add-btn" onclick="addBtItem()"><i class="fa fa-plus"></i> Thêm nội dung</button>
                </div>
                <div id="btItemsContainer">
                    @foreach($items as $idx => $item)
                    <div class="bt-item-row" id="row_item_old_{{ $item->id }}"
                        style="background:#fff;padding:16px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:12px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                            <span style="font-size:12px;font-weight:600;color:#64748b"><i class="fa fa-pencil"></i> Nội
                                dung {{ $idx + 1 }}</span>
                            <button type="button" class="bt-icon-delete-btn" title="Xóa nội dung"
                                onclick="removeBtItem('old_{{ $item->id }}')"><i class="fa fa-trash"></i></button>
                        </div>
                        <textarea name="items[old_{{ $item->id }}][noi_dung]" id="editor_old_{{ $item->id }}"
                            class="form-control" rows="3">{{ $item->noi_dung }}</textarea>
                        <input type="text" name="items[old_{{ $item->id }}][ghi_chu]" class="form-control"
                            value="{{ $item->ghi_chu }}" placeholder="Ghi chú thêm cho nội dung này (không bắt buộc)..."
                            style="margin-top:10px;border-radius:8px;font-size:12px">
                    </div>
                    @endforeach
                </div>
            </div>

            <div id="modeFile" class="bt-form-section bt-form-section--dashed">
                <div class="bt-section-heading">
                    <label style="font-size:13px;font-weight:600;margin:0;color:#334155">Danh sách Tài liệu / File đính
                        kèm</label>
                    <button type="button" class="btn btn-sm bt-section-add-btn" onclick="addBtFile()"><i class="fa fa-plus"></i> Thêm File mới</button>
                </div>
                <div id="btFilesContainer">
                    @foreach($files as $f)
                    <div class="bt-file-row old-file-row" id="row_file_old_{{ $f->id }}">
                        <input type="hidden" name="keep_file_ids[]" value="{{ $f->id }}" class="file-id-input">
                        <div class="bt-file-current">
                            <i class="fa fa-file-o"></i> <span>{{ $f->file_name }}</span>
                            <a href="{{ $f->file_path }}" target="_blank"><i
                                    class="fa fa-download"></i></a>
                        </div>
                        <input type="text" name="old_files[{{ $f->id }}][ghi_chu]" class="form-control"
                            value="{{ $f->ghi_chu }}" placeholder="Mô tả file">
                        <button type="button" class="bt-icon-delete-btn bt-file-delete" title="Xóa file"
                            onclick="document.getElementById('row_file_old_{{ $f->id }}').remove()"><i class="fa fa-trash"></i></button>
                    </div>
                    @endforeach
                </div>
            </div>

            <div id="modeQuiz"
                style="background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px dashed #fb923c">
                <div class="bt-quiz-heading">
                    <label style="font-size:13px;font-weight:600;margin:0;color:#9a3412">Danh sách Câu hỏi Trắc
                        nghiệm</label>
                    <div class="bt-quiz-actions">
                        <button type="button" class="btn bt-quiz-action bt-quiz-action--secondary"
                            onclick="openQuickAddQuestion()"><i class="fa fa-plus"></i> Tạo trực tiếp</button>
                        <button type="button" id="toggleQuestionPickerButton" class="btn bt-quiz-action bt-quiz-action--primary"
                            aria-controls="questionPicker" aria-expanded="false"
                            onclick="toggleQuestionPicker()"><i class="fa fa-search"></i> Chọn từ ngân hàng</button>
                    </div>
                </div>
                <div class="bt-selection-toolbar">
                    <div class="bt-selection-count" aria-live="polite">Đã chọn <strong id="btSelectedItemCount">0 mục</strong> · <strong id="btSelectedQuestionCount">0 câu hỏi</strong></div>
                    <div class="bt-selection-tabs" role="tablist" aria-label="Danh sách câu hỏi BTVN">
                        <button type="button" id="btQuestionBankTab" class="bt-selection-tab" role="tab" aria-controls="btQuestionBankPanel" aria-selected="false" onclick="switchHomeworkQuestionTab('bank')">Ngân hàng câu hỏi</button>
                        <button type="button" id="btQuestionSelectedTab" class="bt-selection-tab is-active" role="tab" aria-controls="btQuestionSelectedPanel" aria-selected="true" onclick="switchHomeworkQuestionTab('selected')">Đã chọn (0)</button>
                    </div>
                </div>
                <div id="btQuestionSelectedPanel" role="tabpanel" aria-labelledby="btQuestionSelectedTab">
                    <div id="btSelectedEmpty" class="bt-selection-empty">Chưa có câu hỏi nào. Chọn từ ngân hàng hoặc tạo câu hỏi trực tiếp để bắt đầu.</div>
                    <div id="btQuestionsContainer"></div>
                </div>
                <script type="application/json" id="selectedQuestionsData">@json($selectedQuestions ?? [])</script>

                <div id="btQuestionBankPanel" role="tabpanel" aria-labelledby="btQuestionBankTab" style="display:none">
                <div id="questionPicker" class="bt-question-picker" style="display:none">
                    <div class="bt-question-picker__toolbar">
                        <x-center.searchable-select
                            id="search_mon_hoc"
                            name="search_mon_hoc"
                            label="Môn học"
                            placeholder="Tất cả môn học"
                            search-placeholder="Tìm môn học..."
                            :options="$subjectOptions"
                        />
                        <x-center.searchable-select
                            id="qSearchCategory"
                            name="q_search_category"
                            label="Danh mục câu hỏi đơn"
                            :options="[]"
                            selected=""
                            placeholder="Tất cả danh mục"
                            search-placeholder="Tìm danh mục..."
                            class="bt-question-picker__field"
                        />
                        <div class="bt-question-picker__field">
                            <label for="qSearchTag">Thẻ tag câu hỏi đơn</label>
                            <input type="text" id="qSearchTag" class="form-control" placeholder="VD: toeic, reading"
                                oninput="searchQuestions(document.getElementById('qSearchInput').value)">
                        </div>
                        <div class="bt-question-picker__search">
                            <label for="qSearchInput">Tìm kiếm</label>
                            <div class="bt-question-picker__search-box">
                                <i class="fa fa-search" aria-hidden="true"></i>
                                <input type="text" id="qSearchInput" class="form-control" placeholder="Nhập nội dung câu hỏi..."
                                    oninput="searchQuestions(this.value)">
                            </div>
                        </div>
                    </div>
                    <div class="bt-question-picker__meta">
                        <div id="qSearchSummary" class="bt-question-picker__summary">
                            Chọn kiểu câu hỏi để lọc danh sách.
                        </div>
                        <div class="bt-question-picker__filters">
                            <button type="button" id="qFilter_all" class="btn btn-xs" onclick="setQuestionPickerFilter('all')"
                                style="border-radius:999px;padding:6px 12px;border:1px solid #fb923c;background:#fff7ed;color:#c2410c;font-weight:700">Tất cả</button>
                            <button type="button" id="qFilter_group" class="btn btn-xs" onclick="setQuestionPickerFilter('group')"
                                style="border-radius:999px;padding:6px 12px;border:1px solid #cbd5e1;background:#fff;color:#334155;font-weight:700">Câu hỏi nhóm</button>
                            <button type="button" id="qFilter_single" class="btn btn-xs" onclick="setQuestionPickerFilter('single')"
                                style="border-radius:999px;padding:6px 12px;border:1px solid #bae6fd;background:#fff;color:#0f766e;font-weight:700">Câu hỏi đơn</button>
                        </div>
                    </div>
                    <div class="bt-question-picker__bulk">
                        <span id="qBulkSummary" class="bt-question-picker__bulk-summary">Thao tác chỉ áp dụng cho kết quả đang hiển thị.</span>
                        <div class="bt-question-picker__bulk-actions">
                            <button type="button" id="qSelectVisible" class="btn bt-question-picker__bulk-button bt-question-picker__bulk-button--select" onclick="selectVisibleHomeworkQuestions(this)" disabled>
                                <i class="fa fa-check-square-o" aria-hidden="true"></i><span>Chọn tất cả đang hiển thị</span>
                            </button>
                            <button type="button" id="qDeselectVisible" class="btn bt-question-picker__bulk-button" onclick="deselectVisibleHomeworkQuestions()" disabled>
                                <i class="fa fa-times-circle-o" aria-hidden="true"></i><span>Bỏ chọn đang hiển thị</span>
                            </button>
                        </div>
                    </div>
                    <div id="qSearchResults" class="bt-question-picker__results">
                    </div>
                    <div id="qLoadMoreWrap" class="bt-question-picker__load-more-wrap" hidden>
                        <button type="button" id="qLoadMoreButton" class="btn bt-question-picker__load-more"
                            onclick="loadMoreHomeworkQuestions()" aria-live="polite">
                            <i id="qLoadMoreIcon" class="fa fa-arrow-down" aria-hidden="true"></i>
                            <span id="qLoadMoreLabel">Tải thêm câu hỏi</span>
                        </button>
                    </div>
                </div>
                </div>

            </div>

            <div id="scoreConfigPanel"
                style="background:#eff6ff;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #bfdbfe">
                <div style="font-size:14px;font-weight:700;color:#1d4ed8;margin-bottom:10px"><i class="fa fa-calculator"></i> Cấu hình thang điểm & điều kiện đạt</div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#1e3a8a">Tổng số điểm</label>
                        <input type="number" id="homework_total_score" name="total_score" class="form-control"
                            value="{{ old('total_score', $homework->total_score ?? 10) }}" min="0.01" step="0.01"
                            placeholder="Ví dụ: 10" style="border-radius:8px">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#1e3a8a">% đạt</label>
                        <input type="number" id="homework_pass_percent" name="ti_le_dat" class="form-control"
                            value="{{ $currentPassPercent }}" min="0" max="100" step="1"
                            placeholder="Ví dụ: 50" style="border-radius:8px">
                    </div>
                </div>
                <small id="homeworkPassHint" style="display:block;margin-top:8px;color:#1d4ed8;font-size:11px">
                    Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.
                </small>
            </div>

            <div id="quizConfigPanel"
                style="display:none;background:#fff7ed;padding:16px;border-radius:12px;margin-bottom:16px;border:1px solid #fed7aa">
                <div style="font-size:14px;font-weight:700;color:#9a3412;margin-bottom:10px"><i class="fa fa-sliders"></i> Cấu hình chấm điểm & công bố kết quả</div>
                <div id="quizConfigSummaryText" style="font-size:12px;color:#9a3412;margin-bottom:12px">
                    Hệ thống sẽ tự phân loại bài theo số câu trắc nghiệm tự động và số câu cần chấm tay.
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Tổng số câu hỏi</label>
                        <input type="number" id="quiz_total_questions" name="total_questions" class="form-control"
                            value="{{ old('total_questions', $homework->total_questions ?? 0) }}" readonly
                            style="border-radius:8px;background:#fffbeb">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số lần làm tối đa</label>
                        <input type="number" id="quiz_max_attempts" name="max_attempts" class="form-control"
                            value="{{ max(1, $currentMaxAttempts) }}" min="1" step="1"
                            placeholder="Ví dụ: 2" style="border-radius:8px">
                        <small style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                            Học viên chỉ được làm lại khi điểm tốt nhất hiện tại vẫn chưa đạt mức % pass.
                        </small>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu trắc nghiệm tự động</label>
                        <input type="number" id="quiz_auto_question_count" name="auto_question_count" class="form-control"
                            value="{{ old('auto_question_count', $homework->auto_question_count ?? 0) }}" readonly
                            style="border-radius:8px;background:#fffbeb">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần tự động</label>
                        <input type="number" id="quiz_auto_score_max" name="auto_score_max" class="form-control"
                            value="{{ old('auto_score_max', $homework->auto_score_max ?? '') }}" min="0" step="0.01"
                            placeholder="Tự động phân bổ" style="border-radius:8px">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;margin-bottom:12px">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Số câu chấm tay</label>
                        <input type="number" id="quiz_essay_question_count" name="essay_question_count" class="form-control"
                            value="{{ old('essay_question_count', $homework->essay_question_count ?? 0) }}" readonly
                            style="border-radius:8px;background:#fffbeb">
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:600;color:#7c2d12">Điểm phần chấm tay</label>
                        <input type="number" id="quiz_essay_score_max" name="essay_score_max" class="form-control"
                            value="{{ old('essay_score_max', $homework->essay_score_max ?? '') }}" min="0" step="0.01"
                            placeholder="Tự động phân bổ" style="border-radius:8px">
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:0">
                    <label style="font-size:12px;font-weight:600;color:#7c2d12">Công bố kết quả</label>
                    <x-center.form-select
                        id="quiz_result_publish_mode"
                        name="result_publish_mode"
                        placeholder="Chọn chế độ công bố"
                        :options="$publishModeOptions"
                        :selected="$currentResultPublishMode"
                    />
                    <small id="quizPublishModeHint" style="display:block;margin-top:6px;color:#9a3412;font-size:11px">
                        Với bài có câu cần chấm tay, có thể công bố khi chấm xong hoặc để giáo viên tự chọn lúc lưu điểm.
                    </small>
                </div>
            </div>

            @if(request('embed') != 'program')
            <div class="form-group"><label style="font-size:13px;font-weight:500">Chương trình</label>
                <x-center.form-select
                    id="homework_program_id"
                    name="program_id"
                    placeholder="Không chọn chương trình"
                    :options="$programOptions"
                    :selected="(string) $currentProgramId"
                />
            </div>
            @endif
            <div class="form-group"><label style="font-size:13px;font-weight:500">Trạng thái</label>
                <x-center.form-select
                    id="homework_status"
                    name="trang_thai"
                    placeholder="Chọn trạng thái"
                    :options="$statusOptions"
                    :selected="$currentStatus"
                />
            </div>

            <div class="bt-form-section">
                <h5 style="margin:0 0 12px 0;font-size:14px;font-weight:600;color:#334155"><i class="fa fa-cogs"></i> Cấu hình File Upload</h5>
                <div class="bt-settings-grid">
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:500;color:#64748b">Dung lượng tối đa (MB)</label>
                        <input type="number" name="max_file_size" class="form-control" value="{{ old('max_file_size', $homework->max_file_size ?: $defaultMaxFileSizeMb) }}" min="1" max="100" style="border-radius:8px">
                        <small style="color:#6b7280;font-size:11px">Đã nạp sẵn từ cấu hình hệ thống ({{ $defaultMaxFileSizeMb }}MB), có thể chỉnh lại nếu cần.</small>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label style="font-size:12px;font-weight:500;color:#64748b">Loại file cho phép</label>
                        <input type="text" name="allowed_file_types" class="form-control" value="{{ old('allowed_file_types', $defaultAllowedFileTypes ?: '') }}" placeholder="pdf,doc,docx,ppt,pptx,txt,jpg,jpeg,png,zip,rar" style="border-radius:8px">
                        <small style="color:#6b7280;font-size:11px">Đã nạp sẵn từ cấu hình hệ thống, ngăn cách bằng dấu phẩy và có thể chỉnh lại nếu cần.</small>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'btMessageModal',
    'type' => 'success',
    'icon' => 'fa-info-circle',
    'title' => 'Thông báo',
    'message' => '',
    'contentId' => 'btMessageContent',
    'confirmId' => 'btMessageConfirm',
    'confirmText' => 'Đã hiểu',
    'showCancel' => false,
])

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
    let btItemIndex = 0;
    let btFileIndex = 0;
    let editors = {};
    window._questionPickerFilter = 'all';
    const homeworkEditorConfig = {
        toolbar: [
            'heading', '|',
            'bold', 'italic', 'underline', 'strikethrough', '|',
            'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', '|',
            'undo', 'redo'
        ]
    };

    function showHomeworkMessage(message, title = 'Thông báo') {
        const modal = document.getElementById('btMessageModal');
        modal.querySelector('#btMessageModalTitle span:last-child').textContent = title;
        document.getElementById('btMessageContent').textContent = message;
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeHomeworkMessage() {
        const modal = document.getElementById('btMessageModal');
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('btMessageConfirm').addEventListener('click', closeHomeworkMessage);
    document.getElementById('btMessageModal').addEventListener('click', event => {
        if (event.target === event.currentTarget) {
            closeHomeworkMessage();
        }
    });

    function initEditors() {
        if (typeof ClassicEditor !== 'undefined') {
            const textareas = document.querySelectorAll('#btItemsContainer textarea');
            textareas.forEach(ta => {
                if (!editors[ta.id]) {
                    ClassicEditor.create(document.getElementById(ta.id), homeworkEditorConfig)
                        .then(editor => { editors[ta.id] = editor; })
                        .catch(error => console.error(error));
                }
            });
        }
    }

    function addBtItem() {
        const uid = Date.now() + '_' + btItemIndex++;
        const num = document.querySelectorAll('.bt-item-row').length + 1;
        const html = `
                            <div class="bt-item-row" id="row_item_${uid}" style="background:#fff;padding:16px;border-radius:10px;border:1px solid #cbd5e1;margin-bottom:12px">
                                <div style="display:flex;justify-content:space-between;margin-bottom:10px">
                                    <span style="font-size:12px;font-weight:600;color:#64748b"><i class="fa fa-pencil"></i> Nội dung mới</span>
                                    <button type="button" class="bt-icon-delete-btn" title="Xóa nội dung" onclick="removeBtItem('${uid}')"><i class="fa fa-trash"></i></button>
                                </div>
                                <textarea name="items[${uid}][noi_dung]" id="editor_${uid}" class="form-control" rows="3"></textarea>
                                <input type="text" name="items[${uid}][ghi_chu]" class="form-control" placeholder="Ghi chú thêm cho nội dung này (không bắt buộc)..." style="margin-top:10px;border-radius:8px;font-size:12px">
                            </div>
                        `;
        document.getElementById('btItemsContainer').insertAdjacentHTML('beforeend', html);

        if (typeof ClassicEditor !== 'undefined') {
            ClassicEditor.create(document.getElementById('editor_' + uid), homeworkEditorConfig)
                .then(editor => { editors['editor_' + uid] = editor; })
                .catch(error => console.error(error));
        }
    }

    function removeBtItem(uid) {
        if (editors['editor_' + uid]) {
            editors['editor_' + uid].destroy();
            delete editors['editor_' + uid];
        }

        const row = document.getElementById('row_item_' + uid);

        if (row) row.remove();
    }

    function addBtFile() {
        const uid = Date.now() + '_' + btFileIndex++;
        const filePicker = window.CenterFormFile.createHtml({
            id: `homework_file_${uid}`,
            name: `files[${uid}][file]`,
            accept: '.pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.zip,.rar,.ppt,.pptx',
            chooseLabel: 'Chọn tệp',
            emptyLabel: 'Chưa chọn tệp',
            inputAttrs: { required: 'required' },
        });
        const html = `
                            <div class="bt-file-row" id="row_file_${uid}">
                                <div class="bt-file-picker">${filePicker}</div>
                                <input type="text" name="files[${uid}][ghi_chu]" class="form-control" placeholder="Mô tả ngắn gọn về file...">
                                <button type="button" class="bt-icon-delete-btn bt-file-delete" title="Xóa file" onclick="document.getElementById('row_file_${uid}').remove()"><i class="fa fa-trash"></i></button>
                            </div>
                        `;
        document.getElementById('btFilesContainer').insertAdjacentHTML('beforeend', html);
        window.CenterFormFile.bind(document.getElementById(`row_file_${uid}`));
    }

    document.getElementById('{{ $formId }}').addEventListener('submit', function (e) {
        for (const uid in editors) {
            document.getElementById(uid).value = editors[uid].getData();
        }

        if (!validateHomeworkForm()) {
            e.preventDefault();
        } else {
            try {
                if (window.BroadcastChannel) {
                    const bc = new BroadcastChannel('vku_data_updates');
                    bc.postMessage({ type: 'item_updated', timestamp: Date.now() });
                }
                
                localStorage.setItem('vku_item_updated', Date.now().toString());
            } catch(err) {}
        }
    });

    initEditors();

    function getHomeworkMode() {
        return document.querySelector('input[name="loai_bai_tap"]:checked')?.value || 'file';
    }

    function roundQuizValue(value) {
        return Math.round((Number(value) + Number.EPSILON) * 100) / 100;
    }

    function updatePassScorePreview() {
        const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
        const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
        const hint = document.getElementById('homeworkPassHint');

        if (!hint) return;

        if (!(totalScore > 0)) {
            hint.textContent = 'Điểm đạt tối thiểu sẽ được tính theo tổng điểm và phần trăm đạt đã cấu hình.';
            return;
        }

        const passScore = roundQuizValue(totalScore * Math.max(0, Math.min(100, passPercent)) / 100);
        hint.textContent = `Điểm đạt tối thiểu: ${passScore} / ${roundQuizValue(totalScore)} điểm (${Math.max(0, Math.min(100, passPercent))}%).`;
    }

    function detectQuizQuestionTypeCounts() {
        const cards = Array.from(document.querySelectorAll('#btQuestionsContainer .q-compact-card'));
        let objective = 0;
        let essay = 0;

        cards.forEach(card => {
            const objectiveCount = parseInt(card.getAttribute('data-objective-count') || '0', 10);
            const essayCount = parseInt(card.getAttribute('data-essay-count') || '0', 10);

            objective += Number.isNaN(objectiveCount) ? 0 : objectiveCount;
            essay += Number.isNaN(essayCount) ? 0 : essayCount;
        });

        return {
            total: objective + essay,
            objective,
            essay,
        };
    }

    let homeworkSelectionToastTimer;
    const homeworkRecentlyRemovedKeys = new Set();
    let visibleHomeworkQuestions = [];
    let homeworkBulkSelectionBusy = false;

    function showHomeworkSelectionToast(message, removed = false, undo = null) {
        let toastDocument = document;

        try {
            if (window.parent !== window && window.parent.document) {
                toastDocument = window.parent.document;
            }
        } catch (_error) {
            toastDocument = document;
        }

        if (toastDocument !== document && !toastDocument.getElementById('btHomeworkToastPortalStyles')) {
            const style = toastDocument.createElement('style');
            style.id = 'btHomeworkToastPortalStyles';
            style.textContent = `
                .bt-homework-toast-host { align-items: flex-end; display: flex; flex-direction: column; gap: 10px; pointer-events: none; position: fixed; right: 24px; top: 84px; width: min(440px, calc(100vw - 32px)); z-index: 2147483000; }
                .bt-homework-toast { align-items: center; background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; box-shadow: 0 12px 30px rgba(15, 23, 42, .18); color: #166534; display: flex; font-size: 13px; font-weight: 700; gap: 12px; max-width: 100%; padding: 12px 14px; pointer-events: auto; width: max-content; }
                .bt-homework-toast--removed { background: #fff7ed; border-color: #fdba74; color: #9a3412; }
                .bt-homework-toast button { background: #fff; border: 1px solid currentColor; border-radius: 7px; color: inherit; cursor: pointer; flex: 0 0 auto; font-size: 12px; font-weight: 800; padding: 5px 8px; }
                @media (max-width: 640px) {
                    .bt-homework-toast-host { align-items: stretch; left: 12px; right: 12px; top: 72px; width: auto; }
                    .bt-homework-toast { width: auto; }
                }
            `;
            toastDocument.head.appendChild(style);
        }

        let host = toastDocument.getElementById('btHomeworkToastHost');

        if (!host) {
            host = toastDocument.createElement('div');
            host.id = 'btHomeworkToastHost';
            host.className = 'bt-homework-toast-host';
            host.setAttribute('aria-live', 'polite');
            toastDocument.documentElement.appendChild(host);
        }

        let toast = toastDocument.getElementById('btHomeworkSelectionToast');
        if (!toast) {
            toast = toastDocument.createElement('div');
            toast.id = 'btHomeworkSelectionToast';
            toast.setAttribute('role', 'status');
            host.appendChild(toast);
        }
        toast.className = `bt-homework-toast${removed ? ' bt-homework-toast--removed' : ''}`;
        toast.replaceChildren();
        const label = toastDocument.createElement('span');
        label.textContent = message;
        toast.appendChild(label);
        if (undo) {
            const button = toastDocument.createElement('button');
            button.type = 'button';
            button.textContent = 'Hoàn tác';
            button.addEventListener('click', () => { toast.remove(); undo(); }, { once: true });
            toast.appendChild(button);
        }
        clearTimeout(homeworkSelectionToastTimer);
        homeworkSelectionToastTimer = setTimeout(() => toast.remove(), 5000);
    }

    function refreshHomeworkBankStates() {
        document.querySelectorAll('#qSearchResults [data-question-source][data-question-id]').forEach(button => {
            const source = button.dataset.questionSource;
            const key = `${source}_${button.dataset.questionId}`;
            const ref = button.dataset.questionRef;
            const selectedAsChild = source === 'group_item' && ref && Array.from(document.querySelectorAll('#btQuestionsContainer [data-group-child="1"]'))
                .some(child => child.dataset.childRefId === ref);
            const selected = Boolean(document.getElementById(`q_row_${key}`)) || selectedAsChild;
            button.disabled = selected;
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            const label = button.querySelector('span');
            if (label) label.textContent = selected ? 'Đã chọn' : (homeworkRecentlyRemovedKeys.has(key) ? 'Chọn lại' : (button.classList.contains('bt-select-whole-group') ? 'Chọn cả nhóm' : (source === 'group' ? 'Chọn nhóm' : 'Chọn')));
        });

        refreshHomeworkBulkActions();
    }

    function isHomeworkQuestionSelected(question) {
        return Boolean(document.getElementById(`q_row_${getQuestionRowKey(question)}`));
    }

    function refreshHomeworkBulkActions() {
        const selectButton = document.getElementById('qSelectVisible');
        const deselectButton = document.getElementById('qDeselectVisible');
        const summary = document.getElementById('qBulkSummary');

        if (!selectButton || !deselectButton || !summary) return;

        const total = visibleHomeworkQuestions.length;
        const selected = visibleHomeworkQuestions.filter(isHomeworkQuestionSelected).length;
        const remaining = total - selected;

        selectButton.disabled = homeworkBulkSelectionBusy || remaining === 0;
        deselectButton.disabled = homeworkBulkSelectionBusy || selected === 0;
        selectButton.querySelector('span').textContent = homeworkBulkSelectionBusy
            ? 'Đang chọn câu hỏi...'
            : `Chọn tất cả đang hiển thị${remaining ? ` (${remaining})` : ''}`;
        deselectButton.querySelector('span').textContent = `Bỏ chọn đang hiển thị${selected ? ` (${selected})` : ''}`;
        summary.textContent = total
            ? `${selected}/${total} kết quả đang hiển thị đã được chọn.`
            : 'Không có kết quả đang hiển thị để thao tác.';
    }

    async function selectVisibleHomeworkQuestions() {
        const questions = visibleHomeworkQuestions.filter(question => !isHomeworkQuestionSelected(question));

        if (!questions.length || homeworkBulkSelectionBusy) return;

        homeworkBulkSelectionBusy = true;
        refreshHomeworkBulkActions();
        let added = 0;
        let failed = 0;

        for (const question of questions) {
            try {
                let selectedQuestion = question;

                if (isQuestionGroupItem(question) && (!Array.isArray(question.children) || !question.children.length)) {
                    selectedQuestion = await fetchQuestionDetails(question.id, 'group');
                }

                const result = await addQuestionToBt(selectedQuestion, { silent: true });

                if (result?.added) added++;
            } catch (error) {
                console.error(error);
                failed++;
            }
        }

        homeworkBulkSelectionBusy = false;
        refreshHomeworkSelectionUI();
        const total = detectQuizQuestionTypeCounts().total;
        const failureMessage = failed ? ` ${failed} mục không thể tải.` : '';
        showHomeworkSelectionToast(`Đã thêm ${added} mục từ kết quả đang hiển thị. Hiện có ${total} câu.${failureMessage}`);
    }

    function deselectVisibleHomeworkQuestions() {
        if (homeworkBulkSelectionBusy) return;

        const rows = visibleHomeworkQuestions
            .map(question => document.getElementById(`q_row_${getQuestionRowKey(question)}`))
            .filter(Boolean);

        if (!rows.length) return;

        const before = detectQuizQuestionTypeCounts().total;
        rows.forEach(row => row.remove());

        if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();

        updateQuizConfigSummary();
        refreshHomeworkSelectionUI();
        const total = detectQuizQuestionTypeCounts().total;
        showHomeworkSelectionToast(`Đã bỏ ${rows.length} mục (${Math.max(0, before - total)} câu) trong kết quả đang hiển thị. Hiện còn ${total} câu.`, true);
    }

    function refreshHomeworkSelectionUI() {
        const container = document.getElementById('btQuestionsContainer');
        if (!container) return;
        const cards = Array.from(container.querySelectorAll(':scope > .q-compact-card'));
        const count = cards.reduce((total, card) => total + Number(card.dataset.objectiveCount || 0) + Number(card.dataset.essayCount || 0), 0);
        document.getElementById('btSelectedItemCount').textContent = `${cards.length} mục`;
        document.getElementById('btSelectedQuestionCount').textContent = `${count} câu hỏi`;
        document.getElementById('btQuestionSelectedTab').textContent = `Đã chọn (${count})`;
        document.getElementById('btSelectedEmpty').style.display = cards.length ? 'none' : 'block';
        cards.forEach(card => {
            if (card.classList.contains('bt-selected-card')) return;
            card.classList.add('bt-selected-card', 'is-collapsed');
            const header = card.querySelector('.q-compact-header');
            const remove = header?.querySelector('.q-compact-del');
            if (!header || !remove) return;
            const summary = document.createElement('span');
            summary.className = 'bt-selected-summary';
            summary.textContent = (card.querySelector('.q-compact-content')?.textContent || '').replace(/\s+/g, ' ').trim() || 'Câu hỏi chưa có nội dung';
            summary.title = summary.textContent;
            const toggle = document.createElement('button');
            toggle.type = 'button';
            toggle.className = 'bt-selected-detail-toggle';
            toggle.textContent = 'Chi tiết';
            toggle.setAttribute('aria-expanded', 'false');
            toggle.addEventListener('click', () => {
                const expanded = !card.classList.toggle('is-collapsed');
                toggle.textContent = expanded ? 'Thu gọn' : 'Chi tiết';
                toggle.setAttribute('aria-expanded', String(expanded));
            });
            header.insertBefore(summary, remove);
            header.insertBefore(toggle, remove);
        });
        refreshHomeworkBankStates();
    }

    function switchHomeworkQuestionTab(tab) {
        const bank = tab === 'bank';
        const picker = document.getElementById('questionPicker');
        document.getElementById('btQuestionBankPanel').style.display = bank ? 'block' : 'none';
        document.getElementById('btQuestionSelectedPanel').style.display = bank ? 'none' : 'block';
        picker.style.display = bank ? 'block' : 'none';
        document.getElementById('btQuestionBankTab').classList.toggle('is-active', bank);
        document.getElementById('btQuestionSelectedTab').classList.toggle('is-active', !bank);
        document.getElementById('btQuestionBankTab').setAttribute('aria-selected', String(bank));
        document.getElementById('btQuestionSelectedTab').setAttribute('aria-selected', String(!bank));
        document.getElementById('toggleQuestionPickerButton')?.setAttribute('aria-expanded', String(bank));
        if (bank && !picker.dataset.loaded) {
            picker.dataset.loaded = '1';
            searchQuestions(document.getElementById('qSearchInput')?.value || '');
        }
    }

    function bindHomeworkSelectionUI() {
        document.getElementById('btQuestionsContainer')?.addEventListener('click', event => {
            const remove = event.target.closest('.q-compact-del');
            if (!remove) return;
            const card = remove.closest('.q-compact-card');
            const child = remove.closest('[data-group-child="1"]');
            if (!card) return;
            const cardParent = card.parentNode;
            const cardNext = card.nextSibling;
            const childParent = child?.parentNode;
            const childNext = child?.nextSibling;
            const key = child?.dataset.childRefId ? `group_item_g_${child.dataset.childRefId.replace(':', '_')}` : card.id.replace(/^q_row_/, '');
            const label = child ? (child.querySelector('.q-compact-child-title')?.textContent || 'câu con').replace(/\s+/g, ' ').trim() : (card.querySelector('.q-compact-content')?.textContent || 'câu hỏi').replace(/\s+/g, ' ').trim();
            const before = detectQuizQuestionTypeCounts().total;
            setTimeout(() => {
                if (child ? child.isConnected : card.isConnected) return;
                homeworkRecentlyRemovedKeys.add(key);
                refreshHomeworkSelectionUI();
                const removedCount = Math.max(1, before - detectQuizQuestionTypeCounts().total);
                showHomeworkSelectionToast(`Đã bỏ ${label.slice(0, 48)}${label.length > 48 ? '…' : ''} (${removedCount} câu).`, true, () => {
                    if (!card.isConnected) cardParent.insertBefore(card, cardNext?.isConnected ? cardNext : null);
                    if (child && !child.isConnected) childParent.insertBefore(child, childNext?.isConnected ? childNext : null);
                    if (child && typeof updateGroupCardCounts === 'function') updateGroupCardCounts(card);
                    if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
                    updateQuizConfigSummary();
                    homeworkRecentlyRemovedKeys.delete(key);
                    showHomeworkSelectionToast('Đã hoàn tác thao tác bỏ câu hỏi.');
                });
            }, 0);
        }, true);
        refreshHomeworkSelectionUI();
    }

    function syncQuizPublishMode(summary) {
        const publishSelect = document.getElementById('quiz_result_publish_mode');
        const hint = document.getElementById('quizPublishModeHint');

        if (!publishSelect) return;

        const hasEssay = summary.essay > 0;
        const afterManualOption = publishSelect.querySelector('option[value="after_manual_grade"]');
        const autoOption = publishSelect.querySelector('option[value="immediate_auto"]');
        const manualOption = publishSelect.querySelector('option[value="manual_publish"]');

        if (afterManualOption) {
            afterManualOption.disabled = !hasEssay;
        }

        if (autoOption) {
            autoOption.disabled = hasEssay;
        }

        if (manualOption) {
            manualOption.disabled = false;
        }

        if (hasEssay) {
            if (publishSelect.value === 'immediate_auto') publishSelect.value = 'after_manual_grade';
        } else {
            if (publishSelect.value === 'after_manual_grade') {
                publishSelect.value = 'manual_publish';
            }
        }

        if (hint) {
            hint.textContent = hasEssay
                ? 'Bài có câu chấm tay: chọn công bố sau khi chấm xong hoặc để giáo viên tự chọn lúc lưu điểm.'
                : 'Với bài chỉ có câu trắc nghiệm tự động, bạn có thể chọn hiển thị ngay sau khi nộp hoặc chờ công bố.';
        }

        if (window.CenterFormSelect) {
            window.CenterFormSelect.sync(publishSelect);
        }
    }

    function updateQuizConfigSummary(changedField = null) {
        const summary = detectQuizQuestionTypeCounts();
        refreshHomeworkSelectionUI();
        const totalQuestionsInput = document.getElementById('quiz_total_questions');
        const totalScoreInput = document.getElementById('homework_total_score');
        const autoCountInput = document.getElementById('quiz_auto_question_count');
        const essayCountInput = document.getElementById('quiz_essay_question_count');
        const autoScoreInput = document.getElementById('quiz_auto_score_max');
        const essayScoreInput = document.getElementById('quiz_essay_score_max');
        const summaryText = document.getElementById('quizConfigSummaryText');

        if (totalQuestionsInput) {
            totalQuestionsInput.value = summary.total;
        }

        if (autoCountInput) {
            autoCountInput.value = summary.objective;
        }

        if (essayCountInput) {
            essayCountInput.value = summary.essay;
        }

        if (!totalScoreInput || !autoScoreInput || !essayScoreInput) {
            updatePassScorePreview();
            syncQuizPublishMode(summary);
            return summary;
        }

        const totalScore = roundQuizValue(parseFloat(totalScoreInput.value) || 0);
        const hasMixed = summary.objective > 0 && summary.essay > 0;

        autoScoreInput.disabled = summary.objective === 0;
        essayScoreInput.disabled = summary.essay === 0;

        autoScoreInput.style.background = summary.objective === 0 ? '#f8fafc' : '#fff';
        essayScoreInput.style.background = summary.essay === 0 ? '#f8fafc' : '#fff';

        if (summary.objective === 0) {
            autoScoreInput.value = '';
        }

        if (summary.essay === 0) {
            essayScoreInput.value = '';
        }

        if (summary.total === 0) {
            autoScoreInput.value = '';
            essayScoreInput.value = '';
        } else if (!hasMixed) {
            if (summary.objective > 0) {
                autoScoreInput.value = totalScore > 0 ? totalScore : '';
                essayScoreInput.value = '';
            } else {
                autoScoreInput.value = '';
                essayScoreInput.value = totalScore > 0 ? totalScore : '';
            }
        } else {
            const totalSafe = totalScore > 0 ? totalScore : summary.total;

            if (changedField === 'auto') {
                const autoScore = roundQuizValue(parseFloat(autoScoreInput.value) || 0);
                essayScoreInput.value = autoScore <= totalSafe ? roundQuizValue(totalSafe - autoScore) : '';
            } else if (changedField === 'essay') {
                const essayScore = roundQuizValue(parseFloat(essayScoreInput.value) || 0);
                autoScoreInput.value = essayScore <= totalSafe ? roundQuizValue(totalSafe - essayScore) : '';
            } else {
                const currentAuto = parseFloat(autoScoreInput.value);
                const currentEssay = parseFloat(essayScoreInput.value);
                const shouldRedistribute = !(currentAuto > 0) || !(currentEssay > 0) || changedField === 'total';

                if (shouldRedistribute) {
                    const autoScore = roundQuizValue(totalSafe * (summary.objective / summary.total));
                    autoScoreInput.value = autoScore;
                    essayScoreInput.value = roundQuizValue(totalSafe - autoScore);
                } else if (currentAuto > 0 && !(currentEssay > 0)) {
                    essayScoreInput.value = roundQuizValue(totalSafe - currentAuto);
                } else if (currentEssay > 0 && !(currentAuto > 0)) {
                    autoScoreInput.value = roundQuizValue(totalSafe - currentEssay);
                }
            }
        }

        updatePassScorePreview();
        syncQuizPublishMode(summary);

        if (summaryText) {
            if (summary.total === 0) {
                summaryText.textContent = 'Chưa có câu hỏi nào trong bài trắc nghiệm.';
            } else if (summary.objective > 0 && summary.essay > 0) {
                summaryText.textContent = `Bài trắc nghiệm hỗn hợp gồm ${summary.objective} câu tự động và ${summary.essay} câu chấm tay.`;
            } else if (summary.objective > 0) {
                summaryText.textContent = `Bài trắc nghiệm tự động gồm ${summary.objective} câu.`;
            } else {
                summaryText.textContent = `Bài trên hệ thống gồm ${summary.essay} câu cần chấm tay.`;
            }
        }

        return summary;
    }

    function syncHomeworkModeUI() {
        const mode = getHomeworkMode();
        const quizSection = document.getElementById('modeQuiz');
        const quizConfigPanel = document.getElementById('quizConfigPanel');

        if (quizConfigPanel) {
            quizConfigPanel.style.display = mode === 'quiz' ? 'block' : 'none';
        }

        if (quizSection) {
            quizSection.style.display = mode === 'quiz' ? 'block' : 'none';
        }

        if (mode === 'quiz') {
            updateQuizConfigSummary();
        } else {
            updatePassScorePreview();
        }
    }

    function validateHomeworkForm() {
        const mode = getHomeworkMode();
        const summary = updateQuizConfigSummary();
        const totalScore = parseFloat(document.getElementById('homework_total_score')?.value || 0);
        const passPercent = parseFloat(document.getElementById('homework_pass_percent')?.value || 0);
        const autoScore = parseFloat(document.getElementById('quiz_auto_score_max')?.value || 0);
        const essayScore = parseFloat(document.getElementById('quiz_essay_score_max')?.value || 0);

        if (mode === 'file' && summary.total > 0) {
            showHomeworkMessage('Bài tập dạng file không được tạo câu hỏi trắc nghiệm trên hệ thống.');
            return false;
        }

        if (mode === 'quiz' && summary.total === 0) {
            showHomeworkMessage('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi.');
            return false;
        }

        if (!(totalScore > 0)) {
            showHomeworkMessage('Vui lòng cấu hình tổng số điểm của bài tập lớn hơn 0.');
            return false;
        }

        if (passPercent < 0 || passPercent > 100) {
            showHomeworkMessage('Phần trăm đạt phải nằm trong khoảng từ 0 đến 100.');
            return false;
        }

        if (mode === 'quiz' && summary.objective > 0 && summary.essay > 0) {
            if (!(autoScore > 0) || !(essayScore > 0)) {
                showHomeworkMessage('Bài trắc nghiệm hỗn hợp phải có điểm cho cả phần tự động và phần chấm tay.');
                return false;
            }

            if (Math.abs(roundQuizValue(autoScore + essayScore) - roundQuizValue(totalScore)) > 0.01) {
                showHomeworkMessage('Tổng điểm phần tự động và phần chấm tay phải bằng tổng số điểm toàn bài.');
                return false;
            }
        }

        return true;
    }

    function toggleQuestionPicker() {
        const bankIsOpen = document.getElementById('btQuestionBankPanel')?.style.display === 'block';
        switchHomeworkQuestionTab(bankIsOpen ? 'selected' : 'bank');
    }

    function setQuestionPickerFilter(filter) {
        window._questionPickerFilter = filter || 'all';
        updateQuestionFilterButtons();

        if (!Array.isArray(window._searchData) || window._searchData.length === 0) {
            searchQuestions(document.getElementById('qSearchInput')?.value || '');
            return;
        }
        renderQuestionSearchResults(window._searchData || []);
    }

    function updateQuestionFilterButtons() {
        const styles = {
            all: {
                active: ['rgba(30, 58, 138, .08)', '#1E3A8A', '#1E3A8A'],
                inactive: ['#fff', '#dbe3ee', '#475569']
            },
            group: {
                active: ['rgba(30, 58, 138, .08)', '#1E3A8A', '#1E3A8A'],
                inactive: ['#fff', '#dbe3ee', '#475569']
            },
            single: {
                active: ['rgba(30, 58, 138, .08)', '#1E3A8A', '#1E3A8A'],
                inactive: ['#fff', '#dbe3ee', '#475569']
            }
        };

        ['all', 'group', 'single'].forEach(key => {
            const btn = document.getElementById(`qFilter_${key}`);
            if (!btn) return;

            const mode = window._questionPickerFilter === key ? 'active' : 'inactive';
            const [bg, border, color] = styles[key][mode];
            btn.style.background = bg;
            btn.style.borderColor = border;
            btn.style.color = color;
        });
    }

    function isQuestionGroupItem(item) {
        return String(item?.source || '').toLowerCase() === 'group';
    }

    function getQuestionRowKey(item) {
        const source = String(item?.source || item?.question_source || '').toLowerCase() || 'bank';
        return `${source}_${item?.id}`;
    }

    function getQuestionPreviewText(content) {
        const holder = document.createElement('div');
        holder.innerHTML = String(content || '');

        return (holder.textContent || holder.innerText || '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function renderGroupChildren(group, idx) {
        const children = Array.isArray(group.children) ? group.children : [];

        if (!children.length) {
            return '<div style="padding:12px 16px;color:#94a3b8;font-size:12px">Bấm mở nhóm để tải danh sách câu hỏi con.</div>';
        }

        return `
            <div style="padding:0 14px 14px">
                <div style="display:flex;justify-content:flex-end;margin:8px 0 10px">
                    <button type="button" class="btn btn-xs bt-select-whole-group" data-question-source="group" data-question-id="${escHtml(group.id)}" onclick="addAllQuestionsFromGroup(window._searchData[${idx}], this)" style="border-radius:999px;padding:6px 12px;background:#334155;color:#fff;border:none;font-weight:700">
                        <i class="fa fa-object-group"></i> <span>Chọn cả nhóm</span>
                    </button>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    ${children.map((child, childIdx) => `
                        <div class="bt-question-result-row" style="padding:10px 12px;border-radius:10px;background:#fff;border:1px solid #e2e8f0">
                            <div style="flex:1;min-width:0">
                                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin-bottom:4px">
                                    <span style="font-size:10px;font-weight:800;color:#334155;background:#f1f5f9;padding:2px 6px;border-radius:999px">Câu ${childIdx + 1}</span>
                                    <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:2px 6px;border-radius:999px">${escHtml(child.loai || '')}</span>
                                </div>
                                <div style="font-size:12.5px;color:#1e293b;line-height:1.5">${escHtml(getQuestionPreviewText(child.noi_dung || ''))}</div>
                            </div>
                            <button type="button" class="btn bt-question-action bt-question-action--choose" data-question-source="group_item" data-question-id="${escHtml(child.id)}" data-question-ref="${escHtml(child.ref_id || '')}" onclick="addQuestionToBt(window._searchData[${idx}].children[${childIdx}])">
                                <i class="fa fa-plus"></i><span>Chọn</span>
                            </button>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    function renderQuestionSearchResults(data) {
        const resultsEl = document.getElementById('qSearchResults');
        const summaryEl = document.getElementById('qSearchSummary');
        if (!resultsEl) return;

        const allQuestions = Array.isArray(data) ? data : [];
        const grouped = [];
        const single = [];

        allQuestions.forEach((item, idx) => {
            const isGroup = isQuestionGroupItem(item);
            const entry = { item, idx };
            if (isGroup) grouped.push(entry);
            else single.push(entry);
        });

        const filter = window._questionPickerFilter || 'all';
        let filtered = allQuestions.map((item, idx) => ({ item, idx }));
        if (filter === 'group') filtered = grouped;
        if (filter === 'single') filtered = single;

        visibleHomeworkQuestions = filtered.map(entry => entry.item);

        if (summaryEl) {
            const summaryMap = {
                all: `Hiển thị ${filtered.length} câu hỏi: ${grouped.length} câu hỏi nhóm, ${single.length} câu hỏi đơn.`,
                group: `Đang lọc ${filtered.length} câu hỏi nhóm để chọn nhanh theo cụm.`,
                single: `Đang lọc ${filtered.length} câu hỏi đơn để lướt và chọn từng câu.`
            };
            summaryEl.textContent = summaryMap[filter] || summaryMap.all;
        }

        if (!filtered.length) {
            resultsEl.innerHTML = '<div style="font-size:12px;color:#94a3b8;padding:25px;text-align:center">Không tìm thấy câu hỏi phù hợp với bộ lọc hiện tại</div>';
            refreshHomeworkBulkActions();
            return;
        }

        const renderItem = ({ item: q, idx }) => {
            const childCount = Number(q.child_count || 0);
            const isGroup = isQuestionGroupItem(q);
            const childrenHtml = isGroup ? renderGroupChildren(q, idx) : '';
            return `
                <div style="border-bottom:1px solid #f1f5f9">
                    <div class="bt-question-result-row" style="padding:12px;border-bottom:0">
                        <div style="flex:1;min-width:0">
                            <div style="display:flex;align-items:center;gap:6px;margin-bottom:4px;flex-wrap:wrap">
                                <span style="font-size:10px;font-weight:800;color:#64748b;background:#f1f5f9;padding:1px 5px;border-radius:4px">#${q.id}</span>
                                <span style="font-size:9px;font-weight:700;text-transform:uppercase;color:#3b82f6;background:#eff6ff;padding:1px 5px;border-radius:4px">${q.loai}</span>
                                <span style="font-size:9px;font-weight:700;color:${isGroup ? '#334155' : '#0f766e'};background:${isGroup ? '#f1f5f9' : '#ecfeff'};padding:1px 5px;border-radius:4px">${isGroup ? `Nhóm ${childCount} câu` : 'Câu đơn'}</span>
                                ${q.mon_hoc_ten ? `<span style="font-size:9px;font-weight:700;color:#059669;background:#ecfdf5;padding:1px 5px;border-radius:4px">${q.mon_hoc_ten}</span>` : ''}
                            </div>
                            <div style="font-size:12.5px;color:#1e293b;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${escHtml(getQuestionPreviewText(q.noi_dung || ''))}">${escHtml(getQuestionPreviewText(q.noi_dung || ''))}</div>
                        </div>
                        <div class="bt-question-row-actions">
                            <button type="button" class="btn bt-question-action bt-question-action--view" onclick="previewHomeworkQuestion(window._searchData[${idx}])" title="Xem câu hỏi"><i class="fa fa-eye"></i></button>
                            ${isGroup ? `<button type="button" class="btn bt-question-action bt-question-action--group" onclick="toggleGroupPickerDetail(${idx})"><i class="fa fa-list"></i> Câu trong nhóm</button>` : ''}
                            <button type="button" class="btn bt-question-action bt-question-action--choose" data-question-source="${escHtml(q.source || 'bank')}" data-question-id="${escHtml(q.id)}" onclick="${isGroup ? `addAllQuestionsFromGroup(window._searchData[${idx}], this)` : `addQuestionToBt(window._searchData[${idx}])`}"><i class="fa fa-plus"></i><span>${isGroup ? 'Chọn nhóm' : 'Chọn'}</span></button>
                        </div>
                    </div>
                    ${isGroup ? `<div id="group_picker_children_${idx}" style="display:none;background:#f8fafc;border-top:1px solid #e2e8f0">${childrenHtml}</div>` : ''}
                </div>
            `;
        };

        const sections = [];
        if (filter === 'all' || filter === 'group') {
            if (grouped.length) {
                sections.push(`
                    <div style="border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;margin-bottom:${filter === 'all' && single.length ? '12px' : '0'}">
                        <div style="padding:10px 12px;background:#f8fafc;color:#334155;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                            <span><i class="fa fa-object-group"></i> Câu hỏi nhóm</span>
                            <span>${grouped.length} mục</span>
                        </div>
                        ${grouped.map(renderItem).join('')}
                    </div>
                `);
            }
        }

        if (filter === 'all' || filter === 'single') {

            if (single.length) {
                sections.push(`
                    <div style="border:1px solid #ccfbf1;border-radius:10px;overflow:hidden">
                        <div style="padding:10px 12px;background:#f0fdfa;color:#0f766e;font-size:12px;font-weight:800;display:flex;align-items:center;justify-content:space-between;gap:8px">
                            <span><i class="fa fa-list"></i> Câu hỏi đơn</span>
                            <span>${single.length} mục</span>
                        </div>
                        ${single.map(renderItem).join('')}
                    </div>
                `);
            }
        }

        resultsEl.innerHTML = sections.join('');
        refreshHomeworkBankStates();
    }

    async function fetchQuestionDetails(id, source = 'bank') {
        source = String(source || 'bank').toLowerCase();
        const url = source === 'group'
            ? `/admincp/center/nhom-cau-hoi/${id}/details`
            : `/admincp/center/ngan-hang-cau-hoi/${id}/details`;
        const res = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const data = await res.json();

        if (!res.ok || data.error || !data.question) {
            throw new Error(data.error || data.message || 'Không thể tải chi tiết câu hỏi');
        }

        return {
            ...data.question,
            source: data.question?.source || source,
            children: Array.isArray(data.children) ? data.children : []
        };
    }

    async function previewHomeworkQuestion(question) {
        let previewQuestion = question;

        try {
            if (question?.id) {
                const source = isQuestionGroupItem(question) ? 'group' : (question.source || 'bank');
                previewQuestion = await fetchQuestionDetails(question.id, source);
            }

            await previewQ(previewQuestion);

            document.querySelectorAll('#pvBody span').forEach(badge => {
                if (badge.textContent.trim().toUpperCase() === 'CUM_CAU_HOI') {
                    badge.textContent = 'Câu hỏi nhóm';
                }
            });
        } catch (error) {
            console.error(error);
            showHomeworkMessage('Không thể tải đầy đủ nội dung câu hỏi nhóm.', 'Không thể xem trước');
        }
    }

    async function addQuestionToBt(q, options = {}) {
        if (!q) {
            return null;
        }

        const rowId = `q_row_${getQuestionRowKey(q)}`;
        const existingRow = document.getElementById(rowId);
        const selectedAsChild = q.source === 'group_item' && q.ref_id && Array.from(document.querySelectorAll('#btQuestionsContainer [data-group-child="1"]'))
            .some(child => child.dataset.childRefId === String(q.ref_id));

        if (existingRow || selectedAsChild) {
            if (!options.silent) showHomeworkSelectionToast('Câu hỏi này đã có trong BTVN.');
            return { added: false, row: existingRow || null };
        }

        let question = q;

        try {
            const type = String(q.loai || q.loai_cau_hoi || '').toUpperCase();
            const isGrouped = isQuestionGroupItem(q) || type === 'CUM_CAU_HOI';
            const needsDetail = !Array.isArray(q.children)
                || isGrouped
                || (!q.pairs_json && !q.pairs && ['NOI', 'MATCHING'].includes(type))
                || (!q.options && !q.dap_an_a && ['AUDIO_CHON_TRANH', 'AUDIO_TRAC_NGHIEM', 'GHI_AM', 'TAI_FILE', 'UPLOAD', 'VUNG_NONG'].includes(type));

            if (q.id && needsDetail) {
                question = await fetchQuestionDetails(q.id, q.source);
            }
        } catch (err) {
            console.error(err);
        }

        const previousTotal = detectQuizQuestionTypeCounts().total;
        const html = renderQuestionCompact(question);
        document.getElementById('btQuestionsContainer').insertAdjacentHTML('beforeend', html);
        if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
        updateQuizConfigSummary();
        homeworkRecentlyRemovedKeys.delete(getQuestionRowKey(question));
        const total = detectQuizQuestionTypeCounts().total;
        const preview = getQuestionPreviewText(question.noi_dung || '').slice(0, 48);
        if (!options.silent) {
            showHomeworkSelectionToast(`Đã thêm ${isQuestionGroupItem(question) ? 'nhóm' : 'câu'} ${preview || `#${q.id}`}${preview.length === 48 ? '…' : ''} (${Math.max(1, total - previousTotal)} câu). Hiện có ${total} câu.`);
        }

        return {
            added: true,
            row: document.getElementById(`q_row_${getQuestionRowKey(question)}`)
        };
    }

    function toggleGroupPickerDetail(idx) {
        const box = document.getElementById(`group_picker_children_${idx}`);
        if (!box) return;
        const isHidden = box.style.display === 'none';
        box.style.display = isHidden ? 'block' : 'none';
        if (!isHidden) return;

        const group = (window._searchData || [])[idx];
        if (!group || String(group.source || '').toLowerCase() !== 'group') return;
        if (Array.isArray(group.children) && group.children.length) return;

        box.innerHTML = '<div style="padding:12px 16px;color:#334155;font-size:12px"><i class="fa fa-spinner fa-spin"></i> Đang tải câu hỏi trong nhóm...</div>';

        fetchQuestionDetails(group.id, 'group')
            .then(fullGroup => {
                if (!window._searchData || !window._searchData[idx]) return;
                window._searchData[idx] = { ...window._searchData[idx], ...fullGroup, children: fullGroup.children || [] };
                box.innerHTML = renderGroupChildren(window._searchData[idx], idx);
                refreshHomeworkBankStates();
            })
            .catch(err => {
                console.error(err);
                box.innerHTML = '<div style="padding:12px 16px;color:#dc2626;font-size:12px">Không tải được câu hỏi trong nhóm.</div>';
            });
    }

    async function addAllQuestionsFromGroup(group, button = null) {
        if (!group) return;
        const originalContent = button?.innerHTML || '';
        let fullGroup = group;

        if (button) {
            button.disabled = true;
            button.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang chọn...';
        }

        try {
            if (!Array.isArray(group.children) || !group.children.length) {
                fullGroup = await fetchQuestionDetails(group.id, 'group');
            }

            const result = await addQuestionToBt(fullGroup);
            if (result?.added) switchHomeworkQuestionTab('selected');
        } catch (error) {
            console.error(error);
            showHomeworkMessage('Không thể tải và gắn nhóm câu hỏi. Vui lòng thử lại.', 'Không thể chọn nhóm');
        } finally {
            if (button) {
                button.innerHTML = originalContent;
            }
            refreshHomeworkBankStates();
        }
    }

    function hydrateSelectedQuestions() {
        const holder = document.getElementById('selectedQuestionsData');
        const container = document.getElementById('btQuestionsContainer');
        if (!holder || !container || typeof renderQuestionCompact !== 'function') return;

        let questions = [];
        try {
            questions = JSON.parse(holder.textContent || '[]');
        } catch (e) {
            console.error('Cannot parse selected questions', e);
            return;
        }

        window._homeworkQuestionData = {};
        questions.forEach(question => {
            const source = String(question.source || 'bank').toLowerCase();
            const id = source === 'group_item' ? String(question.ref_id || '') : String(question.id || '');
            window._homeworkQuestionData[`${source}:${id}`] = question;
        });
        container.innerHTML = questions.map(q => renderQuestionCompact(q)).join('');
        if (typeof refreshCompactQuestionLabels === 'function') refreshCompactQuestionLabels();
        bindHomeworkSelectionUI();
        updateQuizConfigSummary();
    }

    function bindQuickHomeworkQuestionForm() {
        const form = document.getElementById('questionForm');

        if (!form || form.dataset.quickHomeworkBound === '1') {
            return;
        }

        form.addEventListener('submit', function (e) {
            if (this.dataset.submitMode !== 'quick-homework') {
                return;
            }

            e.preventDefault();
            if (!validateQuestionForm()) return;

            const fd = new FormData(this);
            const btn = this.querySelector('button[type="submit"]') || document.querySelector('.qb-btn-primary');
            const oldText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
            btn.disabled = true;

            if (typeof syncComplexQuestions === 'function') syncComplexQuestions();

            fetch(this.action, {
                method: 'POST',
                body: fd,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(async res => {
                    const isJson = res.headers.get('content-type')?.includes('application/json');
                    const data = isJson ? await res.json() : null;
                    if (!res.ok) throw new Error(data?.message || data?.error || 'Lỗi từ hệ thống (Status: ' + res.status + ')');
                    return data;
                })
                .then(async res => {
                    if (res.status === 'success' && res.question) {
                        this.dataset.submitMode = 'default';
                        await addQuestionToBt(res.question);
                        closeModal('m-addModal', true);
                        switchHomeworkQuestionTab('selected');
                    } else {
                        showHomeworkMessage(res.message || 'Không thể lưu câu hỏi', 'Không thể lưu câu hỏi');
                    }
                })
                .catch(err => {
                    console.error(err);
                    showHomeworkMessage(err.message, 'Không thể lưu câu hỏi');
                })
                .finally(() => {
                    btn.innerHTML = oldText;
                    btn.disabled = false;
                });
        });

        form.dataset.quickHomeworkBound = '1';
    }

    function openQuickAddQuestion() {
        bindQuickHomeworkQuestionForm();
        resetModalData();
        document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> Tạo nhanh câu hỏi';
        const form = document.getElementById('questionForm');
        form.action = '/admincp/center/ngan-hang-cau-hoi/them';
        form.dataset.submitMode = 'quick-homework';
        openModal('m-addModal');
    }
</script>

@php
    $homeworkRubricData = json_decode((string) ($homework->rubric ?? ''), true) ?: [];
    $programHomeworkQuestionsEditable = !empty($homework->program_id)
        && (!empty($homeworkRubricData['program_questions_editable']) || !empty($homeworkRubricData['private_question_copies']));
@endphp
<script>
    window.programHomeworkId = @json(!empty($homework->program_id) ? (int) $homework->id : 0);
    window.programHomeworkQuestionsEditable = @json($programHomeworkQuestionsEditable);
</script>
@include('trungtam.partials.question_modal')
<script>
    bindQuickHomeworkQuestionForm();

    function initializeHomeworkEditor() {
        hydrateSelectedQuestions();
        updateQuestionFilterButtons();
        syncHomeworkModeUI();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeHomeworkEditor);
    } else {
        initializeHomeworkEditor();
    }

    document.getElementById('search_mon_hoc').addEventListener('change', () => {
        searchQuestions(document.getElementById('qSearchInput').value);
    });

    ['homework_total_score', 'homework_pass_percent', 'quiz_auto_score_max', 'quiz_essay_score_max'].forEach(id => {
        const input = document.getElementById(id);

        if (!input) return;

        input.addEventListener('input', function () {
            const changedField = id === 'homework_total_score'
                ? 'total'
                : (id === 'quiz_auto_score_max' ? 'auto' : 'essay');

            if (id === 'homework_pass_percent') {
                updatePassScorePreview();
                return;
            }

            updateQuizConfigSummary(changedField);
        });
    });

</script>
<script src="{{ asset('js/homework-question-picker-pagination.js') }}"></script>
@endsection
