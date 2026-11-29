@extends('trungtam.center_admin_master')
@section('title', $pageTitle)
@section('content')
@once('center-form-file-assets')
    <link rel="stylesheet" href="/css/center-form-file.css?v=1.3">
    <script src="/js/center-form-file.js?v=1.0"></script>
@endonce
<style>
    .hpc-page{width:100%;max-width:100%;min-width:0;padding:0}
    .hpc-wrap{width:100%;max-width:100%;min-width:0;box-sizing:border-box;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:18px;overflow:visible}
    .hpc-subtitle{color:#64748b;margin-bottom:14px;word-break:break-word}
    .hpc-section{width:100%;max-width:100%;min-width:0;box-sizing:border-box;border:1px solid #e2e8f0;border-radius:10px;padding:14px;margin-bottom:14px;overflow:visible}
    .hpc-section-title{font-size:15px;font-weight:700;color:#1e293b;margin-bottom:12px;word-break:break-word}
    .hpc-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;width:100%;min-width:0}
    .hpc-grid > *{min-width:0;max-width:100%}
    .hpc-col-2{grid-column:1 / -1}
    .hpc-field{display:flex;flex-direction:column;min-width:0;max-width:100%}
    .hpc-label .hpc-req{color:#dc2626;margin-left:2px}
    .hpc-input,.hpc-textarea{display:block;width:100%;max-width:100%;min-width:0;border:1px solid #e2e8f0 !important;border-radius:8px;padding:9px 11px;font-size:13px;color:#334155;background:#fff !important;outline:none;box-shadow:none;box-sizing:border-box;transition:border-color .15s,box-shadow .15s;-webkit-appearance:none;appearance:none}
    .hpc-input:focus,.hpc-textarea:focus{border-color:#cbd5e1 !important;box-shadow:0 0 0 3px rgba(148,163,184,.15);outline:none}
    .hpc-textarea{min-height:90px;resize:vertical;line-height:1.5;overflow-wrap:anywhere;word-break:break-word}
    .hpc-hint{font-size:12px;color:#64748b;margin-top:4px}
    .hpc-badge-field{position:relative;display:flex;align-items:center}
    .hpc-badge-field .hpc-input{padding-right:40px}
    .hpc-badge-lock{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:14px;pointer-events:none;line-height:1}
    .hpc-badge-hint{display:flex;align-items:flex-start;gap:6px;margin-top:8px;line-height:1.45}
    .hpc-badge-hint i{margin-top:2px;color:#64748b;font-size:13px;flex-shrink:0}
    .hpc-badge-hint span{flex:1}
    .hpc-partner{width:100%;max-width:100%;min-width:0;box-sizing:border-box;border:1px dashed #cbd5e1;border-radius:8px;padding:10px;margin-bottom:10px;overflow:hidden}
    .hpc-actions{display:flex;justify-content:center;gap:10px;align-items:center;flex-wrap:wrap}
    .hpc-btn{border:none;border-radius:8px;padding:9px 14px;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s}
    .hpc-btn-primary{background:linear-gradient(135deg,#172554,#1E3A8A);color:#fff;box-shadow:0 6px 16px rgba(30, 58, 138,.25)}
    .hpc-btn-primary:hover{opacity:.92;color:#fff}
    .hpc-btn-secondary{background:#e2e8f0;color:#334155}
    .hpc-btn-danger{display:inline-flex;align-items:center;gap:6px;background:#fef2f2;color:#ef4444;border:1px solid #fecaca}
    .hpc-btn-danger:hover{background:#fee2e2;color:#b91c1c}
    .hpc-btn-danger i{font-size:13px}
    .hpc-error{font-size:12px;color:#dc2626;margin-top:4px}
    .hpc-course-search{margin-bottom:8px}
    .hpc-course-list{max-height:220px;overflow:auto;border:1px solid #cbd5e1;border-radius:8px;padding:8px;background:#fff}
    .hpc-course-item{display:flex;align-items:center;gap:8px;padding:6px 4px;border-radius:6px;background:transparent}
    .hpc-course-item:hover{background:#f8fafc}
    .hpc-course-item input[type=checkbox]{-webkit-appearance:none;appearance:none;width:16px;height:16px;margin:0;flex-shrink:0;border:1.5px solid #cbd5e1;border-radius:4px;background:#fff;cursor:pointer;position:relative;accent-color:#64748b}
    .hpc-course-item input[type=checkbox]:checked{background:#64748b;border-color:#64748b}
    .hpc-course-item input[type=checkbox]:checked::after{content:'';position:absolute;left:4px;top:1px;width:5px;height:9px;border:solid #fff;border-width:0 2px 2px 0;transform:rotate(45deg)}
    .hpc-course-item input[type=checkbox]:focus{outline:none;box-shadow:0 0 0 3px rgba(100,116,139,.18)}
    .hpc-course-item-main{flex:1;min-width:0;display:flex;align-items:center;justify-content:space-between;gap:8px}
    .hpc-course-item-name{color:#334155;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .hpc-course-item-status{flex-shrink:0;font-size:11px;font-weight:700;border-radius:999px;padding:2px 8px;white-space:nowrap;border:1px solid #e2e8f0;color:#475569;background:#f1f5f9}
    .hpc-course-item-status.is-dang_dien_ra{color:#065f46;background:#d1fae5;border-color:#a7f3d0}
    .hpc-course-item-status.is-sap_mo{color:#1d4ed8;background:#dbeafe;border-color:#bfdbfe}
    .hpc-course-item-status.is-active{color:#0f766e;background:#ccfbf1;border-color:#99f6e4}
    .hpc-course-empty{font-size:12px;color:#64748b;padding:6px 4px;display:none}
    .hpc-file-box{width:100%;max-width:100%;min-width:0;box-sizing:border-box;display:flex;align-items:center;align-content:flex-start;gap:10px;padding:8px 10px;border:1px dashed #cbd5e1;border-radius:10px;background:#f8fafc;flex-wrap:nowrap}
    .hpc-file-box-main{display:flex;align-items:center;gap:8px;flex:1 1 auto;min-width:0;max-width:100%}
    .hpc-file-box-main .center-form-file{flex:1;width:100%;min-width:0;max-width:100%;flex-wrap:nowrap}
    .hpc-file-box-side{display:flex;align-items:center;gap:8px;margin-left:0;flex:0 0 auto;flex-wrap:nowrap}
    .hpc-partner-preview{height:36px;max-height:36px;max-width:64px;width:auto;object-fit:contain;margin:0;display:none;border-radius:6px;border:1px solid #e2e8f0;background:#fff;padding:2px}
    .hpc-partner-preview.is-visible{display:block}
    .hpc-file-box .hpc-btn-danger{margin:0;padding:0;width:34px;height:34px;justify-content:center;flex-shrink:0;border-radius:8px}
    .hpc-file-box .hpc-btn-danger i{font-size:14px;margin:0}
    .hpc-submit-wrap{margin-top:8px;margin-bottom:4px;text-align:right}
    .hpc-btn-save{display:inline-flex;align-items:center;gap:8px;height:42px;padding:0 32px;border:none;border-radius:12px;background:linear-gradient(135deg,#172554,#1E3A8A);color:#fff;font-size:14px;font-weight:700;cursor:pointer;box-shadow:0 6px 16px rgba(30, 58, 138,.25);transition:opacity .15s,box-shadow .15s}
    .hpc-btn-save:hover{opacity:.92;color:#fff;box-shadow:0 8px 20px rgba(30, 58, 138,.35)}
    .hpc-btn-save i{font-size:14px}
    .hpc-hero{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A),var(--primary-light,#3B82F6));border-radius:20px;padding:32px 36px;color:#fff;margin-bottom:24px;position:relative;overflow:hidden;box-shadow:0 10px 30px rgba(30, 58, 138,.15);width:100%;box-sizing:border-box}
    .hpc-hero::after{content:'';position:absolute;top:-50%;right:-10%;width:300px;height:300px;background:rgba(255,255,255,.08);border-radius:50%;pointer-events:none}
    .hpc-hero-top{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
    .hpc-hero h1{font-size:28px;font-weight:800;margin:0 0 6px;font-family:Inter,sans-serif;color:#fff!important}
    .hpc-hero p{opacity:.85;margin:0;font-size:14px;color:rgba(255,255,255,.9)!important}
    .hpc-ck-wrap .ck-editor__editable{min-height:110px;font-size:13px}
    .hpc-ck-wrap .ck.ck-editor{border-radius:8px;border:1px solid #e2e8f0!important;overflow:hidden}
    .hpc-ck-wrap .ck.ck-toolbar{border-bottom:1px solid #e2e8f0!important;background:#f8fafc!important;padding:4px 6px!important}
    .hpc-ck-wrap .ck.ck-editor__main>.ck-editor__editable{border:none!important;box-shadow:none!important;padding:9px 11px}
    @media(max-width:992px){
        .hpc-wrap{padding:16px}
        .hpc-section{padding:12px}
        .hpc-grid{grid-template-columns:1fr}
    }
    @media(max-width:768px){
        .hpc-hero{padding:22px 18px!important;border-radius:16px!important;margin-bottom:16px!important}
        .hpc-hero h1{font-size:21px!important}
        .hpc-wrap{padding:12px;border-radius:10px}
        .hpc-section{padding:10px;border-radius:8px}
        .hpc-grid{grid-template-columns:1fr;gap:10px}
        .hpc-file-box{align-items:center;align-content:flex-start;gap:8px;padding:8px;flex-wrap:nowrap}
        .hpc-file-box-main{flex:1 1 auto;width:auto;max-width:100%;margin-left:0}
        .hpc-file-box-main .center-form-file{width:100%;flex-wrap:nowrap}
        .hpc-file-box-side{flex:0 0 auto;width:auto;max-width:none;margin-left:0;justify-content:flex-end}
        .hpc-file-box .hpc-btn-danger{width:32px;height:32px;padding:0;justify-content:center;font-size:12px}
        .hpc-partner-preview{height:32px;max-height:32px;max-width:56px}
        .hpc-submit-wrap{text-align:center}
        .hpc-btn-save{width:100%;justify-content:center}
        .hpc-badge-hint{align-items:flex-start}
    }
</style>

<div class="col-md-12 hpc-page">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-home"
    />
    <div class="hpc-wrap">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route($formActionRoute) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="hpc-section">
                <div class="hpc-section-title">{{ $sectionLabels['banner'] }}</div>
                <div class="hpc-grid">
                    <div>
                        <label class="hpc-label">{{ $labels['banner_title'] }}</label>
                        <input class="hpc-input" name="banner_title" value="{{ old('banner_title', $config['banner_title']) }}">
                        @error('banner_title')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['banner_badge_text'] }}</label>
                        <div class="hpc-badge-field">
                            <input class="hpc-input" name="banner_badge_text" value="{{ old('banner_badge_text', $config['banner_badge_text']) }}">
                            <span class="hpc-badge-lock" title="{{ $badgeHint }}" aria-hidden="true">
                                <i class="fa fa-lock"></i>
                            </span>
                        </div>
                        <div class="hpc-hint hpc-badge-hint">
                            <i class="fa fa-info-circle" aria-hidden="true"></i>
                            <span>{{ $badgeHint }}</span>
                        </div>
                        @error('banner_badge_text')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['banner_description'] }}</label>
                        <div class="hpc-ck-wrap">
                            <textarea class="hpc-textarea" id="ck_banner_description" name="banner_description">{{ old('banner_description', $config['banner_description']) }}</textarea>
                        </div>
                        @error('banner_description')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['banner_search_placeholder'] }}</label>
                        <input class="hpc-input" name="banner_search_placeholder" value="{{ old('banner_search_placeholder', $config['banner_search_placeholder']) }}">
                        @error('banner_search_placeholder')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['banner_primary_cta'] }}</label>
                        <input class="hpc-input" name="banner_primary_cta" value="{{ old('banner_primary_cta', $config['banner_primary_cta']) }}">
                        @error('banner_primary_cta')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['banner_secondary_cta'] }}</label>
                        <input class="hpc-input" name="banner_secondary_cta" value="{{ old('banner_secondary_cta', $config['banner_secondary_cta']) }}">
                        @error('banner_secondary_cta')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hpc-section">
                <div class="hpc-section-title">{{ $sectionLabels['free_courses'] }}</div>
                <div class="hpc-grid">
                    <div>
                        <label class="hpc-label">{{ $labels['free_courses_title'] }}</label>
                        <input class="hpc-input" name="free_courses_title" value="{{ old('free_courses_title', $config['free_courses_title']) }}">
                        @error('free_courses_title')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['free_courses_limit'] }}</label>
                        <input class="hpc-input" type="number" min="{{ $coursesLimitMin }}" max="{{ $coursesLimitMax }}" name="free_courses_limit" value="{{ old('free_courses_limit', $config['free_courses_limit']) }}">
                        <div class="hpc-hint">{{ $freeCoursesLimitHint }}</div>
                        @error('free_courses_limit')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['free_courses_subtitle'] }}</label>
                        <div class="hpc-ck-wrap">
                            <textarea class="hpc-textarea" id="ck_free_courses_subtitle" name="free_courses_subtitle">{{ old('free_courses_subtitle', $config['free_courses_subtitle']) }}</textarea>
                        </div>
                        @error('free_courses_subtitle')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['free_courses_ids'] }}</label>
                        <input id="freeCourseSearchInput" class="hpc-input hpc-course-search" type="text" autocomplete="off" placeholder="{{ $courseSearchPlaceholder }}">
                        <div id="freeCourseList" class="hpc-course-list">
                            @forelse($freeCourseOptions as $courseOption)
                                <label class="hpc-course-item" data-course-name="{{ $courseOption['searchName'] }}">
                                    <input type="checkbox" name="free_courses_ids[]" value="{{ $courseOption['id'] }}" {{ in_array($courseOption['id'], $selectedFreeCourseIds, true) ? 'checked' : '' }}>
                                    <span class="hpc-course-item-main">
                                        <span class="hpc-course-item-name">{{ $courseOption['name'] }}</span>
                                        <span class="hpc-course-item-status is-{{ $courseOption['status'] }}">{{ $courseOption['statusLabel'] }}</span>
                                    </span>
                                </label>
                            @empty
                                <div class="hpc-hint">Không có khóa học miễn phí đang hoạt động để chọn.</div>
                            @endforelse
                            <div id="freeCourseEmptyMessage" class="hpc-course-empty">{{ $courseSearchEmptyMessage }}</div>
                        </div>
                        <div class="hpc-hint">{{ $freeCoursesHint }}</div>
                        @error('free_courses_ids')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hpc-section">
                <div class="hpc-section-title">{{ $sectionLabels['courses'] }}</div>
                <div class="hpc-grid">
                    <div>
                        <label class="hpc-label">{{ $labels['courses_title'] }}</label>
                        <input class="hpc-input" name="courses_title" value="{{ old('courses_title', $config['courses_title']) }}">
                        @error('courses_title')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['courses_view_all_label'] }}</label>
                        <input class="hpc-input" name="courses_view_all_label" value="{{ old('courses_view_all_label', $config['courses_view_all_label']) }}">
                        @error('courses_view_all_label')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['courses_subtitle'] }}</label>
                        <div class="hpc-ck-wrap">
                            <textarea class="hpc-textarea" id="ck_courses_subtitle" name="courses_subtitle">{{ old('courses_subtitle', $config['courses_subtitle']) }}</textarea>
                        </div>
                        @error('courses_subtitle')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['courses_limit'] }}</label>
                        <input class="hpc-input" type="number" min="{{ $coursesLimitMin }}" max="{{ $coursesLimitMax }}" name="courses_limit" value="{{ old('courses_limit', $config['courses_limit']) }}">
                        <div class="hpc-hint">{{ $coursesLimitHint }}</div>
                        @error('courses_limit')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['courses_ids'] }}</label>
                        <input id="courseSearchInput" class="hpc-input hpc-course-search" type="text" autocomplete="off" placeholder="{{ $courseSearchPlaceholder }}">
                        <div id="courseList" class="hpc-course-list">
                            @forelse($courseOptions as $courseOption)
                                <label class="hpc-course-item" data-course-name="{{ $courseOption['searchName'] }}">
                                    <input type="checkbox" name="courses_ids[]" value="{{ $courseOption['id'] }}" {{ in_array($courseOption['id'], $selectedCourseIds, true) ? 'checked' : '' }}>
                                    <span class="hpc-course-item-main">
                                        <span class="hpc-course-item-name">{{ $courseOption['name'] }}</span>
                                        <span class="hpc-course-item-status is-{{ $courseOption['status'] }}">{{ $courseOption['statusLabel'] }}</span>
                                    </span>
                                </label>
                            @empty
                                <div class="hpc-hint">Không có khóa học đang hoạt động để chọn.</div>
                            @endforelse
                            <div id="courseEmptyMessage" class="hpc-course-empty">{{ $courseSearchEmptyMessage }}</div>
                        </div>
                        <div class="hpc-hint">{{ $coursesHint }}</div>
                        @error('courses_ids')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hpc-section">
                <div class="hpc-section-title">{{ $sectionLabels['free_register'] }}</div>
                <div class="hpc-grid">
                    <div>
                        <label class="hpc-label">{{ $labels['free_register_title'] }}</label>
                        <input class="hpc-input" name="free_register_title" value="{{ old('free_register_title', $config['free_register_title']) }}">
                        @error('free_register_title')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <label class="hpc-label">{{ $labels['free_register_button_label'] }}</label>
                        <input class="hpc-input" name="free_register_button_label" value="{{ old('free_register_button_label', $config['free_register_button_label']) }}">
                        @error('free_register_button_label')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['free_register_description'] }}</label>
                        <div class="hpc-ck-wrap">
                            <textarea class="hpc-textarea" id="ck_free_register_description" name="free_register_description">{{ old('free_register_description', $config['free_register_description']) }}</textarea>
                        </div>
                        @error('free_register_description')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <x-center.form-select
                            id="free-register-enabled"
                            name="free_register_enabled"
                            :label="$labels['free_register_enabled']"
                            :options="$enabledSelectOptions"
                            :selected="old('free_register_enabled', $config['free_register_enabled'])"
                            :required="true"
                            :show-placeholder="false"
                        />
                        @error('free_register_enabled')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hpc-section">
                <div class="hpc-section-title">{{ $sectionLabels['partners'] }}</div>
                <div class="hpc-grid">
                    <div>
                        <label class="hpc-label">{{ $labels['partners_title'] }}</label>
                        <input class="hpc-input" name="partners_title" value="{{ old('partners_title', $config['partners_title']) }}">
                        @error('partners_title')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div>
                        <x-center.form-select
                            id="partners-enabled"
                            name="partners_enabled"
                            :label="$labels['partners_enabled']"
                            :options="$enabledSelectOptions"
                            :selected="old('partners_enabled', $config['partners_enabled'])"
                            :required="true"
                            :show-placeholder="false"
                        />
                        @error('partners_enabled')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="hpc-col-2">
                        <label class="hpc-label">{{ $labels['partners_subtitle'] }}</label>
                        <div class="hpc-ck-wrap">
                            <textarea class="hpc-textarea" id="ck_partners_subtitle" name="partners_subtitle">{{ old('partners_subtitle', $config['partners_subtitle']) }}</textarea>
                        </div>
                        @error('partners_subtitle')<div class="hpc-error">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hpc-section">
                <div class="hpc-section-title">{{ $sectionLabels['partner_info'] }}</div>
                <div class="hpc-hint" style="margin-bottom:10px">{{ $partnersHint }}</div>
                <div id="partnerRows"></div>
                <div class="hpc-actions">
                    <button type="button" id="addPartnerBtn" class="hpc-btn hpc-btn-secondary">{{ $addPartnerLabel }}</button>
                </div>
                @error('partners')<div class="hpc-error">{{ $message }}</div>@enderror
            </div>

            <div class="hpc-submit-wrap">
                <button type="submit" class="hpc-btn-save">
                    <i class="fa fa-save"></i> {{ $submitButtonLabel }}
                </button>
            </div>
        </form>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'partnerDeleteModal',
    'title' => $confirmRemovePartnerTitle,
    'message' => $confirmRemovePartnerMessage,
    'icon' => 'fa-trash',
    'type' => 'danger',
    'cancelId' => 'partnerDeleteCancel',
    'confirmId' => 'partnerDeleteConfirm',
    'confirmText' => $confirmRemovePartnerButton,
])

<script>
    const partnerRowsContainer = document.getElementById('partnerRows');
    const addPartnerBtn = document.getElementById('addPartnerBtn');
    const removePartnerLabel = @json($removePartnerLabel);
    const confirmRemovePartnerMessage = @json($confirmRemovePartnerMessage);
    const confirmRemovePartnerMessageNamed = @json($confirmRemovePartnerMessageNamed);
    const emptyPartnersMessage = @json($emptyPartnersMessage);
    const labels = @json($labels);
    const initialPartners = @json($partnerRows);
    const imageAccept = @json($imageAccept);
    const fileChooseLabel = @json($fileChooseLabel);
    const fileEmptyLabel = @json($fileEmptyLabel);
    const fileHasLogoLabel = @json($fileHasLogoLabel);
    const courseSearchInput = document.getElementById('courseSearchInput');
    const freeCourseSearchInput = document.getElementById('freeCourseSearchInput');

    const escapeHtml = (value) => String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');

    const extractLogoFileName = (logoUrl) => {
        if (!logoUrl) {
            return '';
        }

        try {
            const cleanPath = decodeURIComponent(String(logoUrl).split('?')[0]);
            const parts = cleanPath.split('/').filter(Boolean);
            const baseName = parts[parts.length - 1] || '';

            return baseName.includes('.') ? baseName : '';
        } catch (error) {
            return '';
        }
    };

    const resolvePartnerFileLabel = (partner = {}, selectedFileName = '') => {
        if (selectedFileName) {
            return selectedFileName;
        }

        if (partner.logo) {
            return extractLogoFileName(partner.logo) || fileHasLogoLabel;
        }

        return fileEmptyLabel;
    };

    const renderEmptyState = () => {
        if (partnerRowsContainer.children.length > 0) {
            return;
        }

        const emptyRow = document.createElement('div');
        emptyRow.className = 'hpc-hint';
        emptyRow.id = 'partnerEmptyMessage';
        emptyRow.textContent = emptyPartnersMessage;

        partnerRowsContainer.appendChild(emptyRow);
    };

    const clearEmptyState = () => {
        const emptyEl = document.getElementById('partnerEmptyMessage');

        if (emptyEl) {
            emptyEl.remove();
        }
    };

    const partnerDeleteModal = document.getElementById('partnerDeleteModal');
    const partnerDeleteCancel = document.getElementById('partnerDeleteCancel');
    const partnerDeleteConfirm = document.getElementById('partnerDeleteConfirm');
    const partnerDeleteMessage = partnerDeleteModal ? partnerDeleteModal.querySelector('.center-confirm-content') : null;
    let pendingPartnerRow = null;

    const closePartnerDeleteModal = () => {
        pendingPartnerRow = null;
        partnerDeleteModal?.classList.remove('is-visible');
        partnerDeleteModal?.setAttribute('aria-hidden', 'true');
    };

    const openPartnerDeleteModal = (wrapper) => {
        pendingPartnerRow = wrapper;
        const partnerName = (wrapper.querySelector('input[name*="[name]"]')?.value || '').trim();

        if (partnerDeleteMessage) {
            partnerDeleteMessage.textContent = partnerName
                ? confirmRemovePartnerMessageNamed.replace(':name', partnerName)
                : confirmRemovePartnerMessage;
        }

        partnerDeleteModal?.classList.add('is-visible');
        partnerDeleteModal?.setAttribute('aria-hidden', 'false');
        partnerDeleteConfirm?.focus();
    };

    const bindPartnerLogoInput = (wrapper, partner = {}) => {
        const fileRoot = wrapper.querySelector('[data-center-form-file]');
        const preview = wrapper.querySelector('[data-partner-preview]');
        const existingLogoInput = wrapper.querySelector('input[name*="[existing_logo]"]');

        if (!fileRoot) {
            return;
        }

        if (window.CenterFormFile) {
            window.CenterFormFile.bind(fileRoot);
        }

        fileRoot.addEventListener('center-form-file:change', (event) => {
            const file = event.detail && event.detail.file ? event.detail.file : null;

            if (file) {
                if (preview) {
                    const reader = new FileReader();

                    reader.onload = (loadEvent) => {
                        preview.src = loadEvent.target.result;
                        preview.classList.add('is-visible');
                    };

                    reader.readAsDataURL(file);
                }

                return;
            }

            const existingLogo = existingLogoInput ? existingLogoInput.value : (partner.logo || '');

            if (window.CenterFormFile) {
                window.CenterFormFile.setFileLabel(
                    fileRoot,
                    resolvePartnerFileLabel({ logo: existingLogo }),
                    Boolean(existingLogo)
                );
            }

            if (!preview) {
                return;
            }

            if (existingLogo) {
                preview.src = existingLogo;
                preview.classList.add('is-visible');
            } else {
                preview.removeAttribute('src');
                preview.classList.remove('is-visible');
            }
        });
    };

    const createPartnerRow = (index, partner = {}) => {
        const wrapper = document.createElement('div');
        const inputId = `partner-logo-${index}-${Date.now()}`;
        const hasLogo = Boolean(partner.logo);
        const initialFileLabel = resolvePartnerFileLabel(partner);
        const filePickerHtml = window.CenterFormFile
            ? window.CenterFormFile.createHtml({
                id: inputId,
                name: `partners[${index}][logo]`,
                accept: imageAccept,
                chooseLabel: fileChooseLabel,
                emptyLabel: fileEmptyLabel,
                fileName: initialFileLabel,
                filled: hasLogo,
                inputAttrs: { 'data-partner-logo': '' },
            })
            : '';

        wrapper.className = 'hpc-partner';
        wrapper.dataset.index = String(index);
        wrapper.innerHTML = `
            <div class="hpc-grid">
                <div>
                    <label class="hpc-label">${escapeHtml(labels.partner_name)} <span class="hpc-req">*</span></label>
                    <input class="hpc-input" name="partners[${index}][name]" value="${escapeHtml(partner.name ?? '')}" required>
                </div>
                <div>
                    <label class="hpc-label">${escapeHtml(labels.partner_url)}</label>
                    <input class="hpc-input" name="partners[${index}][url]" value="${escapeHtml(partner.url ?? '')}">
                </div>
                <div class="hpc-col-2">
                    <label class="hpc-label">${escapeHtml(labels.partner_description)}</label>
                    <textarea class="hpc-textarea" name="partners[${index}][description]">${escapeHtml(partner.description ?? '')}</textarea>
                </div>
                <div class="hpc-col-2">
                    <label class="hpc-label">${escapeHtml(labels.partner_logo)} <span class="hpc-req">*</span></label>
                    <div class="hpc-file-box">
                        <div class="hpc-file-box-main">
                            ${filePickerHtml}
                        </div>
                        <div class="hpc-file-box-side">
                            <img
                                class="hpc-partner-preview${hasLogo ? ' is-visible' : ''}"
                                ${hasLogo ? `src="${escapeHtml(partner.logo)}"` : ''}
                                alt=""
                                data-partner-preview
                            >
                            <button type="button" class="hpc-btn hpc-btn-danger" data-partner-remove title="${escapeHtml(removePartnerLabel)}" aria-label="${escapeHtml(removePartnerLabel)}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="partners[${index}][existing_logo]" value="${escapeHtml(partner.logo ?? '')}">
                    <div class="hpc-hint">{{ $logoHint }}</div>
                </div>
            </div>
        `;

        const removeBtn = wrapper.querySelector('[data-partner-remove]');
        removeBtn.addEventListener('click', () => {
            openPartnerDeleteModal(wrapper);
        });

        bindPartnerLogoInput(wrapper, partner);

        return wrapper;
    };

    const rebuildPartnerIndexes = () => {
        Array.from(partnerRowsContainer.querySelectorAll('.hpc-partner')).forEach((row, newIndex) => {
            row.dataset.index = String(newIndex);
            row.querySelectorAll('input, textarea').forEach((field) => {
                if (field.name) {
                    field.name = field.name.replace(/partners\[\d+\]/, `partners[${newIndex}]`);
                }
            });
            const fileInput = row.querySelector('[data-partner-logo]');
            const fileLabel = row.querySelector('.center-form-file__btn');
            if (fileInput && fileLabel) {
                const newId = `partner-logo-${newIndex}-${Date.now()}`;
                fileInput.id = newId;
                fileLabel.setAttribute('for', newId);
            }
        });
    };

    const appendPartnerRow = (partner = {}) => {
        clearEmptyState();
        const index = partnerRowsContainer.querySelectorAll('.hpc-partner').length;
        partnerRowsContainer.appendChild(createPartnerRow(index, partner));
    };

    const filterCourseItems = (searchInput, listId, emptyId) => {
        if (!searchInput) {
            return;
        }

        const keyword = (searchInput.value || '').trim().toLowerCase();
        const courseItems = Array.from(document.querySelectorAll('#' + listId + ' .hpc-course-item'));
        let visibleCount = 0;

        courseItems.forEach((item) => {
            const name = item.dataset.courseName || '';
            const isVisible = keyword === '' || name.includes(keyword);
            item.style.display = isVisible ? 'flex' : 'none';
            if (isVisible) {
                visibleCount += 1;
            }
        });

        const emptyCourseMessage = document.getElementById(emptyId);

        if (emptyCourseMessage) {
            emptyCourseMessage.style.display = visibleCount === 0 ? 'block' : 'none';
        }
    };

    addPartnerBtn.addEventListener('click', () => appendPartnerRow({}));
    partnerDeleteCancel?.addEventListener('click', closePartnerDeleteModal);
    partnerDeleteConfirm?.addEventListener('click', () => {
        if (!pendingPartnerRow) {
            closePartnerDeleteModal();
            return;
        }

        pendingPartnerRow.remove();
        pendingPartnerRow = null;
        closePartnerDeleteModal();
        renderEmptyState();
        rebuildPartnerIndexes();
    });
    partnerDeleteModal?.addEventListener('click', (event) => {
        if (event.target === partnerDeleteModal) {
            closePartnerDeleteModal();
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && partnerDeleteModal?.classList.contains('is-visible')) {
            closePartnerDeleteModal();
        }
    });
    if (courseSearchInput) {
        courseSearchInput.addEventListener('input', () => filterCourseItems(courseSearchInput, 'courseList', 'courseEmptyMessage'));
    }
    if (freeCourseSearchInput) {
        freeCourseSearchInput.addEventListener('input', () => filterCourseItems(freeCourseSearchInput, 'freeCourseList', 'freeCourseEmptyMessage'));
    }

    if (Array.isArray(initialPartners) && initialPartners.length > 0) {
        initialPartners.forEach((partner) => appendPartnerRow(partner));
    } else {
        renderEmptyState();
    }
</script>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
(() => {
    const hpcCkEditorIds = [
        'ck_banner_description',
        'ck_free_courses_subtitle',
        'ck_courses_subtitle',
        'ck_free_register_description',
        'ck_partners_subtitle',
    ];

    const hpcEditors = {};

    const hpcCkToolbar = [
        'bold', 'italic', '|',
        'bulletedList', 'numberedList', '|',
        'link', '|',
        'undo', 'redo'
    ];

    hpcCkEditorIds.forEach((id) => {
        const el = document.getElementById(id);

        if (!el) return;

        ClassicEditor.create(el, {
            toolbar: { items: hpcCkToolbar },
            language: 'vi',
        })
        .then((editorInstance) => {
            hpcEditors[id] = editorInstance;
        })
        .catch((err) => console.error('[HPC CKEditor]', id, err));
    });

    const hpcForm = document.querySelector('form[action]');

    if (hpcForm) {
        hpcForm.addEventListener('submit', () => {
            Object.entries(hpcEditors).forEach(([id, editorInstance]) => {
                const textarea = document.getElementById(id);

                if (textarea && editorInstance) {
                    textarea.value = editorInstance.getData();
                }
            });
        });
    }
})();
</script>
@endsection
