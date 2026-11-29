@extends(session('emailgv') && !session('emailtrungtam') ? 'trungtam.center_gv_master' : (session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master'))
@section('disable_auto_refresh', '1')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
@once('center-form-file-assets')
    <link rel="stylesheet" href="{{ asset('css/center-form-file.css?v=1.3') }}">
    <script src="{{ asset('js/center-form-file.js?v=1.0') }}"></script>
@endonce
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{font-family:'Inter',sans-serif}
.gc-card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:22px;margin-bottom:16px;box-shadow:0 1px 4px rgba(0,0,0,.03)}
.gc-card h4{font-size:15px;font-weight:700;color:#1e293b;margin:0 0 16px;display:flex;align-items:center;gap:8px;border-bottom:2px solid #f1f5f9;padding-bottom:10px}
.gc-fg{margin-bottom:14px}
.gc-fg label{font-size:12px;font-weight:600;color:#374151;margin-bottom:5px;display:block}
.gc-fg .form-control{border-radius:10px;border:1.5px solid #e2e8f0;padding:10px 14px;font-size:13px;width:100%;transition:border-color .2s}
.gc-rich-editor .cke_chrome{border:1.5px solid #e2e8f0 !important;border-radius:10px !important;overflow:hidden;box-shadow:none !important}
.gc-rich-editor .cke_top{background:#f8fafc !important;border-bottom:1px solid #e2e8f0 !important}
.gc-rich-editor .cke_bottom{background:#fff !important;border-top:1px solid #f1f5f9 !important}
.gc-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.config-card{display:flex;align-items:center;gap:16px;flex-wrap:wrap;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:10px 16px;margin-bottom:14px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.gc-order-tools{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.gc-order-badge{display:inline-flex;align-items:center;justify-content:center;min-width:54px;height:32px;border-radius:999px;background:#fdf2f2;color:var(--primary-color, #701c28);font-size:12px;font-weight:800}
.gc-order-input{width:72px;height:32px;border:1.5px solid #cbd5e1;border-radius:99px;text-align:center;font-size:12px;font-weight:700;color:#334155}
.gc-order-btn{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #cbd5e1;border-radius:99px;background:#fff;color:#475569;cursor:pointer}
.gc-order-btn:disabled{opacity:.4;cursor:not-allowed}
.ql-header{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px}
.ql-title{display:flex;align-items:center;gap:7px;font-size:13px;font-weight:700;color:#1e293b;text-transform:uppercase;letter-spacing:.04em}
.ql-actions{display:flex;align-items:center;gap:8px}
.ql-insert-inline{display:flex;align-items:center;gap:6px;font-size:12px;color:#64748b;border:1px solid #e2e8f0;border-radius:8px;padding:5px 10px}
.ql-insert-inline input{width:46px;height:26px;border:1px solid #e2e8f0;border-radius:6px;text-align:center;font-size:12px;font-weight:700;color:#334155}
.ql-insert-inline button{font-size:12px;font-weight:700;color:var(--primary-color,#701c28);background:none;border:none;cursor:pointer;padding:0}
.ql-insert-inline button:hover{text-decoration:underline}
.ql-add-btn{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;color:#fff;border:none;border-radius:10px;padding:8px 18px;cursor:pointer;background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#701c28))}
.gc-question-card{background:#fff;border:1.5px solid #dbe4f0;border-radius:16px;margin-bottom:14px;overflow:hidden;box-shadow:0 8px 22px rgba(15,23,42,.04)}
.gc-question-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:12px 14px;background:#f8fafc;border-bottom:1px solid #e2e8f0}
.gc-question-actions{display:flex;gap:6px;margin-left:auto}
.gc-question-preview{padding:14px;background:#fff}
.gc-question-preview .q-compact-card{border:none;border-radius:0;box-shadow:none;margin:0;padding:0}
.gc-question-preview .q-compact-content{margin-bottom:12px}
.gc-footer{display:flex;justify-content:space-between;padding:20px 0}
.gc-footer .btn{border-radius:10px;padding:10px 24px;font-weight:600}
.group-form-page{float:none;margin:0 auto;max-width:1680px;padding-left:20px;padding-right:20px}
.group-form-page .gc-row{grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
.group-form-page .gc-fg{min-width:0}
.group-form-page .gc-fg .form-control{max-width:none}
.group-form-page .gc-fg .form-control:focus{border-color:#cbd5e1;box-shadow:0 0 0 3px #f1f5f9;outline:none}
.group-form-page .gc-fg .form-control.is-invalid,.group-form-page .gc-fg .form-control.is-invalid:focus{border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.12)}
.group-form-page .gc-field-error{display:block;margin-top:6px;color:#dc2626;font-size:12px;line-height:1.4}
.group-form-page .gc-field-error[hidden]{display:none}
.group-form-page .gc-rich-editor .cke_focus{border-color:#cbd5e1 !important;box-shadow:0 0 0 3px #f1f5f9 !important}
.group-form-page .group-primary-btn,
.group-form-page .ql-add-btn,
.group-form-page .group-bank-actions button{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;padding:9px 18px;border:1px solid transparent;border-radius:10px;background:var(--primary-color,#1E3A8A);color:#fff;font-size:13px;font-weight:700;line-height:1.3;text-decoration:none;cursor:pointer;box-shadow:none}
.group-form-page .group-primary-btn:hover,
.group-form-page .ql-add-btn:hover,
.group-form-page .group-bank-actions button:hover:not(:disabled){background:var(--primary-dark,#172554);color:#fff;text-decoration:none}
.group-form-page .group-primary-btn:disabled,
.group-form-page .group-bank-actions button:disabled{opacity:.55;cursor:not-allowed}
.group-form-page .group-outline-btn,
.group-form-page .group-source-tools button{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;padding:9px 18px;border:1px solid #dbe3ee;border-radius:10px;background:#fff;color:#334155;font-size:13px;font-weight:700;line-height:1.3;text-decoration:none;cursor:pointer}
.group-form-page .group-outline-btn:hover,
.group-form-page .group-source-tools button:hover{border-color:var(--primary-color,#1E3A8A);color:var(--primary-color,#1E3A8A);background:#fdf6f6;text-decoration:none}
.group-form-page .group-compact-btn,
.group-form-page .group-source-tools button{min-height:34px;padding:6px 12px;font-size:12px}
.group-form-page .group-add-empty-btn{width:100%;min-height:48px;margin-top:4px;padding:12px;border:2px dashed rgba(112,28,40,.3);border-radius:12px;background:transparent;color:var(--primary-color,#1E3A8A);font-size:13px;font-weight:700;cursor:pointer}
.group-form-page .group-add-empty-btn:hover{background:#fdf6f6;border-color:var(--primary-color,#1E3A8A)}
.group-form-page .group-bank-search{width:min(100%,440px)}
.group-form-page .center-form-file__btn{background:var(--primary-color,#1E3A8A) !important;border-radius:10px !important;font-weight:700 !important;font-size:13px !important;padding:8px 18px !important;height:38px !important;display:inline-flex !important;align-items:center !important;justify-content:center !important;gap:6px !important;color:#fff !important;cursor:pointer !important;transition:all .2s ease !important}
.group-form-page .center-form-file__btn:hover{background:var(--primary-dark,#172554) !important;transform:translateY(-1px) !important}
.group-form-page .qb-dropzone:hover{border-color:var(--primary-color,#1E3A8A) !important;background:#fdf6f6 !important}
.group-form-page .gc-footer{gap:12px}
@media(max-width:900px){.group-form-page .gc-row{grid-template-columns:minmax(0,1fr)}}
@media(max-width:767px){.group-form-page{padding-left:12px;padding-right:12px}.group-form-page .gc-card{padding:16px}.group-form-page .gc-footer{flex-direction:column-reverse;gap:10px}.group-form-page .gc-footer>*{width:100%;text-align:center;justify-content:center}.group-form-page .ql-actions{width:100%;justify-content:flex-start;flex-wrap:wrap}}
</style>

@php
    $isTeacher = session('emailgv') && !session('emailtrungtam');
    $backUrl = $isTeacher ? route('center.gv.questionbank', ['tab' => 'group']) : url('/admincp/center/nhom-cau-hoi/' . $group->id);
    $formAction = $isTeacher ? route('center.gv.questionbank.group.update', ['id' => $group->id]) : url('/admincp/center/nhom-cau-hoi/' . $group->id . '/sua');
@endphp

<div class="col-md-12 center-management-responsive group-form-page">
    <x-center.page-header
        :title="'Chỉnh sửa: ' . $group->ten_nhom"
        description="Cập nhật thông tin và câu hỏi."
        icon="fa-pencil"
        :action-url="$backUrl"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    @php
        $groupFormErrors = collect($errors->messages())->except('ten_nhom')->flatten();
    @endphp
    @if($groupFormErrors->isNotEmpty())
        <div class="alert alert-danger" style="border-radius:10px">
            @foreach($groupFormErrors as $e)
                <div>⚠ {{ $e }}</div>
            @endforeach
        </div>
    @endif


    <form id="groupForm" action="{{ $formAction }}" method="POST" enctype="multipart/form-data" novalidate data-upload-max-file="{{ ini_get('upload_max_filesize') }}" data-upload-max-post="{{ ini_get('post_max_size') }}" data-upload-max-files="{{ ini_get('max_file_uploads') }}">
        @csrf
        <input type="hidden" name="questions_json" id="questionsJsonInput">

        <div class="gc-card">
            <h4><i class="fa fa-info-circle" style="color:var(--primary-color, #701c28)"></i> Thông tin bộ đề</h4>
            <div class="gc-row">
                <div class="gc-fg"><label for="groupNameInput">Tên nhóm câu hỏi <span style="color:#ef4444">*</span></label><input id="groupNameInput" type="text" name="ten_nhom" class="form-control @error('ten_nhom') is-invalid @enderror" required maxlength="255" aria-describedby="groupNameError" aria-invalid="{{ $errors->has('ten_nhom') ? 'true' : 'false' }}" value="{{ old('ten_nhom', $group->ten_nhom) }}"><small id="groupNameError" class="gc-field-error" role="alert" @unless($errors->has('ten_nhom')) hidden @endunless>{{ $errors->first('ten_nhom') ?: 'Vui lòng nhập tên nhóm câu hỏi.' }}</small></div>
                <div class="gc-fg"><label>Mô tả</label><input type="text" name="mo_ta" class="form-control" value="{{ old('mo_ta', $group->mo_ta) }}"></div>
            </div>
            <div class="gc-fg gc-rich-editor">
                <label>Tiêu đề nhóm </label>
                <textarea name="tieu_de" id="groupTitleEditor" class="form-control js-rich-editor" rows="2" data-editor-profile="group-title">{{ old('tieu_de', $group->tieu_de) }}</textarea>
            </div>
            <div class="gc-fg" style="background:#f8fafc;border:1.5px solid #e2e8f0;padding:16px 18px;border-radius:14px;margin-top:14px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
                    <label style="font-size:12px;font-weight:700;color:#334155;margin:0">
                        <i class="fa fa-paperclip" style="color:var(--primary-color, #1E3A8A)"></i> File đính kèm (.mp4, .mp3, .png, .jpg, .jpeg)
                    </label>
                    <button type="button" id="btnRemoveGroupAttachment" class="group-outline-btn group-compact-btn" style="display:none;color:#ef4444;border-color:#fee2e2;background:#fef2f2;height:30px;padding:4px 10px;font-size:11.5px" onclick="removeGroupAttachmentFile()">
                        <i class="fa fa-trash"></i> Xóa file
                    </button>
                </div>
                @if($group->file_dinh_kem)
                    <div style="font-size:11.5px;color:#64748b;margin-bottom:8px">
                        Hiện tại: <a href="{{ asset($group->file_dinh_kem) }}" target="_blank" style="color:var(--primary-color, #1E3A8A);font-weight:600">{{ basename($group->file_dinh_kem) }}</a>
                    </div>
                @endif
                <div id="groupAttachmentDropzone"
                    class="qb-dropzone"
                    style="margin:8px 0 10px; border:1.5px dashed #cbd5e1; border-radius:12px; padding:16px; text-align:center; background:#fff; cursor:pointer; transition:all 0.2s ease;">
                    <div class="qb-dropzone-prompt">
                        <i class="fa fa-cloud-upload" style="font-size:26px;color:#94a3b8;margin-bottom:6px;display:block"></i>
                        <span style="color:#334155;font-weight:600;font-size:13px;display:block">Nhấn để chọn tệp hoặc kéo thả file vào đây</span>
                        <span style="color:#94a3b8;font-size:11.5px">Hỗ trợ hình ảnh (PNG, JPG), âm thanh (MP3) hoặc video (MP4)</span>
                    </div>
                </div>
                <div class="center-form-file" data-center-form-file data-empty-label="Chưa chọn tệp">
                    <input id="groupAttachmentInput" class="center-form-file__input" type="file"
                        name="file_dinh_kem" accept=".mp4,.mp3,.png,.jpg,.jpeg"
                        data-center-form-file-input>
                    <label class="center-form-file__btn" for="groupAttachmentInput">Chọn tệp</label>
                    <span class="center-form-file__name" data-center-form-file-name>Chưa chọn tệp</span>
                </div>
                <div id="groupAttachmentPreview" data-existing-url="{{ $group->file_dinh_kem ?? '' }}" style="margin-top:12px"></div>
            </div>
        </div>

        @include('trungtam.questionbank.group_import')

        <input type="hidden" name="so_cau_tron" value="{{ (int) ($group->so_cau_tron ?? 0) }}">

        <div class="gc-card" style="border:none;box-shadow:none;padding:0;background:none">
            <div class="ql-header">
                <span class="ql-title">
                    <i class="fa fa-list-ol" style="color:var(--primary-color, #701c28)"></i> Danh sách câu hỏi
                </span>
                <div class="ql-actions">
                    <div class="ql-insert-inline">
                        <span>Chèn tại</span>
                        <input type="number" id="insertQuestionPosition" min="1" value="1" title="Vị trí câu hỏi cần chèn">
                        <button type="button" onclick="openGroupQuestionModalAtPosition()">Chèn câu</button>
                    </div>
                    <button type="button" class="ql-add-btn" onclick="openGroupQuestionModal()">
                        <i class="fa fa-plus"></i> Thêm câu hỏi
                    </button>
                </div>
            </div>
            <div id="questionsContainer"></div>
            <button type="button" class="group-add-empty-btn" onclick="openGroupQuestionModal()">
                <i class="fa fa-plus-circle"></i> Thêm câu hỏi
            </button>
        </div>

        <div id="groupSubmitError" class="alert alert-danger" role="alert" style="display:none;margin-top:14px"></div>
        <div class="gc-footer">
            <a href="{{ $backUrl }}" class="group-outline-btn">Hủy</a>
            <button type="submit" class="group-primary-btn">
                <i class="fa fa-save"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>

@include('trungtam.partials.question_modal', [
    'quickCategoryRoute' => $isTeacher ? route('center.gv.category.quick_create') : route('ad.center.category.quick_create'),
])

<script>
(function() {
    const form = document.getElementById('groupForm');
    const input = document.getElementById('groupNameInput');
    const error = document.getElementById('groupNameError');

    function validateGroupName() {
        const invalid = input.value.trim() === '';
        input.classList.toggle('is-invalid', invalid);
        input.setAttribute('aria-invalid', String(invalid));
        error.textContent = 'Vui lòng nhập tên nhóm câu hỏi.';
        error.hidden = !invalid;

        return !invalid;
    }

    input.addEventListener('input', function() {
        if (!error.hidden) {
            validateGroupName();
        }
    });

    form.addEventListener('submit', function(event) {
        if (validateGroupName()) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();
        input.focus();
    }, true);
})();
</script>

@php
    $oldGroupQuestions = json_decode((string) old('questions_json', ''), true);
    $initialGroupQuestions = is_array($oldGroupQuestions)
        ? collect($oldGroupQuestions)->map(function ($item) {
            return [
                'bank_question_id' => $item['bank_question_id'] ?? null,
                'content_translations_json' => $item['content_translations_json'] ?? null,
                'source_group_item_id' => $item['source_group_item_id'] ?? null,
                'loai_cau_hoi' => $item['loai_cau_hoi'] ?? 'TL_DAI',
                'do_kho' => $item['do_kho'] ?? 'trung_binh',
                'noi_dung' => $item['noi_dung'] ?? '',
                'dap_an' => $item['dap_an'] ?? [],
                'dap_an_dung' => $item['dap_an_dung'] ?? '',
                'giai_thich' => $item['giai_thich'] ?? '',
                'options_json' => $item['options_json'] ?? null,
                'pairs_json' => $item['pairs_json'] ?? null,
                'existing_file' => $item['existing_file'] ?? ($item['file_dinh_kem'] ?? null),
                'media_files' => $item['media_files'] ?? null,
                'picture_options' => $item['picture_options'] ?? [],
                'local_file_preview' => $item['local_file_preview'] ?? '',
            ];
        })->values()->all()
        : collect($items)->map(function ($item) {
        return [
            'bank_question_id' => $item->source_bank_id ?? $item->question_id ?? null,
            'source_group_item_id' => $item->source_group_item_id ?? null,
            'loai_cau_hoi' => $item->loai_cau_hoi,
            'do_kho' => $item->do_kho,
            'noi_dung' => $item->noi_dung ?? '',
            'content_translations_json' => $item->content_translations_json ?? null,
            'dap_an' => $item->dap_an_parsed ?? [],
            'dap_an_dung' => $item->dap_an_dung ?? '',
            'giai_thich' => $item->giai_thich ?? '',
            'options_json' => $item->options_json ?? null,
            'pairs_json' => $item->pairs_json ?? null,
            'existing_file' => $item->file_dinh_kem,
            'media_files' => $item->media_files ?? null,
        ];
    })->values()->all();
@endphp

<script>
let questions = [];
let groupModalState = { mode: 'create', index: null };
let GROUP_ALLOWED_TYPES = ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'NOI', 'DIEN_KHYET', 'KEO_THA', 'KEO_THA_CHU', 'CHON_TU_DROP', 'VUNG_NONG', 'CHON_HINH_ANH', 'AUDIO_CHON_TRANH', 'AUDIO_TRAC_NGHIEM', 'TL_NGAN', 'TL_DAI', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'TAI_FILE', 'GHI_AM'];
const GROUP_MEDIA_CHOICE_TYPES = ['CHON_HINH_ANH', 'AUDIO_CHON_TRANH'];
const GROUP_EDIT_OLD_QUESTIONS = @json(old('questions_json'));

function parseMaybeJson(value, fallback) {
    if (value === null || value === undefined || value === '') return fallback;
    if (typeof value === 'object') return value;
    try { return JSON.parse(value); } catch (e) { return fallback; }
}

function renderGroupAttachmentPreview(url, fileName) {
    const container = document.getElementById('groupAttachmentPreview');

    if (!container) {
        return;
    }

    const lowerName = String(fileName || url || '').toLowerCase();

    if (!url) {
        container.innerHTML = '<div style="padding:12px 14px;border:1px dashed #cbd5e1;border-radius:12px;background:#f8fafc;color:#64748b;font-size:13px">Chưa có file đính kèm để preview.</div>';
        return;
    }

    if (/\.(png|jpe?g)$/i.test(lowerName)) {
        container.innerHTML = `<img src="${url}" alt="File đính kèm" style="display:block;max-width:100%;max-height:220px;border-radius:12px;border:1px solid #e2e8f0">`;
        return;
    }

    if (/\.mp4$/i.test(lowerName)) {
        container.innerHTML = `<video controls style="display:block;max-width:100%;border-radius:12px;border:1px solid #e2e8f0;background:#000"><source src="${url}" type="video/mp4"></video>`;
        return;
    }

    if (/\.mp3$/i.test(lowerName)) {
        container.innerHTML = `<audio controls style="display:block;width:100%"><source src="${url}" type="audio/mpeg"></audio>`;
        return;
    }

    container.innerHTML = `<a href="${url}" target="_blank" style="display:inline-flex;align-items:center;gap:8px;padding:10px 12px;border:1px solid #cbd5e1;border-radius:12px;background:#fff;color:#4f46e5;text-decoration:none"><i class="fa fa-paperclip"></i> Xem file đính kèm</a>`;
}

function initGroupAttachmentPreview() {
    const input = document.getElementById('groupAttachmentInput');
    const container = document.getElementById('groupAttachmentPreview');
    const dropzone = document.getElementById('groupAttachmentDropzone');
    const removeBtn = document.getElementById('btnRemoveGroupAttachment');

    if (!input || !container) {
        return;
    }

    const existingUrl = container.getAttribute('data-existing-url') || '';

    if (existingUrl) {
        renderGroupAttachmentPreview(existingUrl, existingUrl);
    } else {
        renderGroupAttachmentPreview('', '');
    }

    if (dropzone && dropzone.dataset.dropzoneBound !== '1') {
        dropzone.dataset.dropzoneBound = '1';
        dropzone.addEventListener('click', function() {
            input.click();
        });

        ['dragenter', 'dragover'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.style.borderColor = 'var(--primary-color, #1E3A8A)';
                dropzone.style.background = 'rgba(30, 58, 138, 0.05)';
            });
        });

        ['dragleave', 'dragend'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.style.borderColor = '#cbd5e1';
                dropzone.style.background = '#fff';
            });
        });

        dropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.style.borderColor = '#cbd5e1';
            dropzone.style.background = '#fff';

            const files = e.dataTransfer ? e.dataTransfer.files : null;
            if (files && files.length > 0) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    input.files = dt.files;
                } catch (err) {
                    input.files = files;
                }
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    }

    input.addEventListener('change', function() {
        const file = input.files && input.files[0] ? input.files[0] : null;

        if (!file) {
            renderGroupAttachmentPreview(existingUrl, existingUrl);
            if (removeBtn) removeBtn.style.display = 'none';
            return;
        }

        if (removeBtn) removeBtn.style.display = 'inline-flex';
        renderGroupAttachmentPreview(URL.createObjectURL(file), file.name);
    });
}

function removeGroupAttachmentFile() {
    const input = document.getElementById('groupAttachmentInput');
    const removeBtn = document.getElementById('btnRemoveGroupAttachment');
    const container = document.getElementById('groupAttachmentPreview');
    const existingUrl = container ? container.getAttribute('data-existing-url') || '' : '';
    if (input) {
        input.value = '';
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }
    const nameSpan = document.querySelector('[data-center-form-file-name]');
    if (nameSpan) nameSpan.textContent = 'Chưa chọn tệp';
    if (removeBtn) removeBtn.style.display = 'none';
    renderGroupAttachmentPreview(existingUrl, existingUrl);
}

function normalizeGroupQuestion(q) {
    const type = String(q.loai_cau_hoi || q.loai || 'TL_DAI').toUpperCase();
    const storedMedia = parseMaybeJson(q.media_files, null);
    const mediaFiles = Array.isArray(storedMedia) ? storedMedia
        : (q.existing_file ? [{ path: q.existing_file, name: String(q.existing_file).split('/').pop() }] : []);
    const parsedOptions = parseMaybeJson(q.options_json, []);
    const parsedOptionItems = Array.isArray(parsedOptions) ? parsedOptions : (parsedOptions.options || []);
    const pictureOptions = Array.isArray(q.picture_options) && q.picture_options.length
        ? q.picture_options
        : (GROUP_MEDIA_CHOICE_TYPES.includes(type) && Array.isArray(parsedOptionItems) ? parsedOptionItems : []);

    return {
        bank_question_id: q.bank_question_id || null,
        source_group_item_id: q.source_group_item_id || null,
        loai_cau_hoi: type,
        do_kho: q.do_kho || 'trung_binh',
        noi_dung: q.noi_dung || '',
        content_translations_json: q.content_translations_json || null,
        dap_an: Array.isArray(q.dap_an) ? q.dap_an : [],
        dap_an_dung: q.dap_an_dung || '',
        giai_thich: q.giai_thich || '',
        options_json: q.options_json || null,
        pairs_json: q.pairs_json || null,
        existing_file: q.existing_file || null,
        media_files: mediaFiles.filter(item => item.file || item.path).map(item => ({ path: item.path || '', name: item.name || '', file: item.file || null })),
        picture_options: pictureOptions.map(function(option, optionIdx) {
            return {
                label: option.label || String.fromCharCode(65 + optionIdx),
                text: option.text || ('Ảnh ' + String.fromCharCode(65 + optionIdx)),
                image: option.image || option.image_preview || '',
                image_preview: option.image_preview || option.image || '',
                image_file: option.image_file || null,
                is_correct: !!option.is_correct
            };
        }),
        local_file: q.local_file || null,
        local_file_preview: q.local_file_preview || ''
    };
}

function mapGroupQuestionToPreview(q, idx) {
    const type = String(q.loai_cau_hoi || 'TL_DAI').toUpperCase();
    const preview = {
        id: 'local_' + idx,
        source: 'bank',
        loai: type,
        noi_dung: q.noi_dung || '',
        dap_an_dung: q.dap_an_dung || '',
        giai_thich: q.giai_thich || '',
        options_json: q.options_json || null,
        pairs_json: q.pairs_json || null,
        children: [],
        existing_file: q.existing_file || null,
        local_file_preview: q.local_file_preview || ''
    };

    if ((type === 'CHON_MOT' || type === 'CHON_NHIEU' || type === 'DUNG_SAI') && !preview.options_json) {
        const options = (q.dap_an || []).map(function(answer, answerIdx) {
            if (answer && answer.is_correct) preview.dap_an_dung += (preview.dap_an_dung ? ',' : '') + String.fromCharCode(65 + answerIdx);
            return { label: String.fromCharCode(65 + answerIdx), text: answer.text || '', is_correct: !!(answer && answer.is_correct) };
        });
        preview.options_json = JSON.stringify(options);
    } else if (GROUP_MEDIA_CHOICE_TYPES.includes(type)) {
        const pictureOptions = Array.isArray(q.picture_options) && q.picture_options.length
            ? q.picture_options.map(function(option, optionIdx) {
                return {
                    label: option.label || String.fromCharCode(65 + optionIdx),
                    text: option.text || ('Ảnh ' + String.fromCharCode(65 + optionIdx)),
                    image: option.image_preview || option.image || '',
                    is_correct: !!option.is_correct
                };
            })
            : (function() {
                const parsedOptions = parseMaybeJson(preview.options_json, []);
                return Array.isArray(parsedOptions) ? parsedOptions : (Array.isArray(parsedOptions.options) ? parsedOptions.options : []);
            })();
        preview.options_json = JSON.stringify(Array.isArray(pictureOptions) ? pictureOptions : []);
    } else if (type === 'NOI' && !preview.pairs_json) {
        preview.pairs_json = JSON.stringify((q.dap_an || []).map(function(answer) { return { left: answer.text || '', right: answer.match_key || '' }; }));
    } else if (!preview.dap_an_dung && Array.isArray(q.dap_an) && q.dap_an.length) {
        preview.dap_an_dung = q.dap_an.map(function(answer) { return answer.text || ''; }).filter(Boolean).join("\n");
    }

    if (type === 'VUNG_NONG') {
        let hotspotOptions = parseMaybeJson(preview.options_json, {});
        if (q.existing_file && !hotspotOptions.image) hotspotOptions.image = q.existing_file;
        if (hotspotOptions.coords_text && !hotspotOptions.coords) hotspotOptions.coords = hotspotOptions.coords_text;
        preview.options_json = JSON.stringify(hotspotOptions);
    }

    if (type === 'AUDIO_TRAC_NGHIEM') {
        let audioOptions = parseMaybeJson(preview.options_json, {});
        if (q.local_file_preview && !audioOptions.audio) audioOptions.audio = q.local_file_preview;
        if (q.existing_file && !audioOptions.audio) audioOptions.audio = q.existing_file;
        preview.options_json = JSON.stringify(audioOptions);
        preview.children = Array.isArray(audioOptions.children) ? audioOptions.children : [];
    }

    if (type === 'GHI_AM') {
        let recordingOptions = parseMaybeJson(preview.options_json, {});
        if (q.existing_file && !recordingOptions.sample_audio) recordingOptions.sample_audio = q.existing_file;
        preview.options_json = JSON.stringify(recordingOptions);
    }
    return preview;
}

function renderGroupQuestionCard(q, idx) {
    const previewQuestion = mapGroupQuestionToPreview(q, idx);
    const previewHtml = renderGroupQuestionPreview(previewQuestion);

    return `
        <div class="gc-question-card">
            <div class="gc-question-head">
                <div class="gc-order-tools">
                    <span class="gc-order-badge">Câu ${idx + 1}</span>
                    <button type="button" class="gc-order-btn" onclick="moveQuestion(${idx}, -1)" ${idx === 0 ? 'disabled' : ''} title="Đưa lên"><i class="fa fa-arrow-up"></i></button>
                    <button type="button" class="gc-order-btn" onclick="moveQuestion(${idx}, 1)" ${idx >= questions.length - 1 ? 'disabled' : ''} title="Đưa xuống"><i class="fa fa-arrow-down"></i></button>
                    <span style="font-size:11px;color:#64748b;font-weight:700">Vị trí</span>
                    <input type="number" class="gc-order-input" min="1" max="${questions.length}" value="${idx + 1}" onchange="moveQuestionToPosition(${idx}, this.value)" onkeydown="if(event.key==='Enter'){event.preventDefault();this.blur();}">
                </div>
                <div class="gc-question-actions">
                    <button type="button" class="center-act-btn center-act-btn-edit" onclick="editGroupQuestion(${idx})" title="Sửa" aria-label="Sửa câu hỏi ${idx + 1}"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                    <button type="button" class="center-act-btn center-act-btn-danger" onclick="removeQuestion(${idx})" title="Xóa" aria-label="Xóa câu hỏi ${idx + 1}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                </div>
            </div>
            <div class="gc-question-preview">
                ${renderGroupQuestionMedia(q.media_files)}
                ${previewHtml}
            </div>
        </div>
    `;
}

function renderGroupQuestionPreview(previewQuestion) {
    const holder = document.createElement('div');
    holder.innerHTML = renderQuestionCompact(previewQuestion);

    const card = holder.querySelector('.q-compact-card');

    if (!card) {
        return holder.innerHTML;
    }

    const header = card.querySelector('.q-compact-header');

    if (header) {
        header.remove();
    }

    card.querySelectorAll('input[type="hidden"]').forEach(function(input) {
        input.remove();
    });

    return card.innerHTML.trim();
}

function renderGroupFallbackRichText(value, emptyHtml) {
    const normalized = decodeHtmlEntities(value)
        .replace(/<p>(?:\s|&nbsp;|<br\s*\/?>)*<\/p>/gi, '')
        .replace(/(?:<br\s*\/?>\s*){3,}/gi, '<br><br>')
        .trim();
    const plainText = normalized.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim();

    return plainText !== '' ? normalized : emptyHtml;
}

function renderGroupQuestionFallback(q) {
    const optionsJson = parseMaybeJson(q.options_json, []);
    const options = Array.isArray(optionsJson)
        ? optionsJson
        : (Array.isArray(optionsJson.options) ? optionsJson.options : (Array.isArray(q.dap_an) ? q.dap_an : []));

    const answerHtml = options.length
        ? `<div class="q-compact-options">${options.map(function(option, optionIdx) {
            const label = option.label || String.fromCharCode(65 + optionIdx);

            return `
                <div class="q-opt ${option.is_correct ? 'is-correct' : ''}">
                    <strong>${label}.</strong>
                    ${renderGroupFallbackRichText(option.text || '', '<span style="color:#94a3b8">Trống</span>')}
                </div>
            `;
        }).join('')}</div>`
        : '<div class="q-compact-note">Chưa có phương án trả lời.</div>';

    return `
        <div class="q-compact-content">${renderGroupFallbackRichText(q.noi_dung || '', '<span style="color:#94a3b8">Chưa có nội dung câu hỏi</span>')}</div>
        ${answerHtml}
    `;
}

function renderQuestions() {
    const container = document.getElementById('questionsContainer');
    if (!container) {
        return;
    }

    container.innerHTML = questions.map(function(q, idx) {
        try {
            return renderGroupQuestionCard(q, idx);
        } catch (error) {
            console.error('Cannot render group question', error, q);

            return `
                <div class="gc-question-card">
                    <div class="gc-question-head">
                        <div class="gc-order-tools">
                            <span class="gc-order-badge">Câu ${idx + 1}</span>
                        </div>
                        <div class="gc-question-actions">
                            <button type="button" class="center-act-btn center-act-btn-edit" onclick="editGroupQuestion(${idx})" title="Sửa" aria-label="Sửa câu hỏi ${idx + 1}"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                            <button type="button" class="center-act-btn center-act-btn-danger" onclick="removeQuestion(${idx})" title="Xóa" aria-label="Xóa câu hỏi ${idx + 1}"><i class="fa fa-trash" aria-hidden="true"></i></button>
                        </div>
                    </div>
                    <div class="gc-question-preview">${renderGroupQuestionFallback(q)}</div>
                </div>
            `;
        }
    }).join('');

    const insertInput = document.getElementById('insertQuestionPosition');
    if (insertInput) {
        insertInput.max = String(questions.length + 1);
        if (!insertInput.value || parseInt(insertInput.value, 10) > questions.length + 1) {
            insertInput.value = String(questions.length + 1);
        }
    }

}

function removeQuestion(idx) {
    questions.splice(idx, 1);
    renderQuestions();
}
function clampQuestionPosition(value, maxPosition) {
    const fallback = maxPosition;
    const parsed = parseInt(value, 10);
    const position = Number.isFinite(parsed) ? parsed : fallback;

    return Math.min(Math.max(position, 1), maxPosition);
}

function moveQuestion(fromIndex, direction) {
    const toIndex = fromIndex + direction;

    if (fromIndex < 0 || fromIndex >= questions.length || toIndex < 0 || toIndex >= questions.length) {
        return;
    }

    const current = questions[fromIndex];
    questions[fromIndex] = questions[toIndex];
    questions[toIndex] = current;
    renderQuestions();
}

function moveQuestionToPosition(fromIndex, positionValue) {
    if (fromIndex < 0 || fromIndex >= questions.length) {
        return;
    }

    const toIndex = clampQuestionPosition(positionValue, questions.length) - 1;

    if (fromIndex === toIndex) {
        renderQuestions();
        return;
    }

    const moved = questions.splice(fromIndex, 1)[0];
    questions.splice(toIndex, 0, moved);
    renderQuestions();
}

function applyGroupTypeRestrictions() {
    let select = document.getElementById('fLoai');
    if (!select) return;
    Array.from(select.options).forEach(function(opt) {
        opt.disabled = GROUP_ALLOWED_TYPES.indexOf(opt.value) === -1;
        opt.hidden = GROUP_ALLOWED_TYPES.indexOf(opt.value) === -1;
    });
    if (GROUP_ALLOWED_TYPES.indexOf(select.value) === -1) select.value = 'TL_DAI';
}

function openGroupQuestionModal(insertIndex = null) {
    groupModalState = { mode: 'create', index: null, insertIndex: insertIndex };
    resetModalData();
    applyGroupTypeRestrictions();
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-plus"></i> ' + (insertIndex === null ? 'Thêm câu hỏi vào bộ đề' : 'Chèn câu hỏi tại vị trí #' + (insertIndex + 1));
    document.getElementById('questionForm').action = '#';
    document.getElementById('questionForm').noValidate = true;
    document.getElementById('questionForm').dataset.localMode = 'group_builder';
    document.getElementById('bankOnlyFields').style.display = 'none';
    document.getElementById('fGiaiThich').value = '';
    updateAnswerFields();
    openModal('m-addModal');
}

function openGroupQuestionModalAtPosition() {
    const input = document.getElementById('insertQuestionPosition');
    const insertPosition = clampQuestionPosition(input ? input.value : questions.length + 1, questions.length + 1);

    if (input) {
        input.value = String(insertPosition);
    }

    openGroupQuestionModal(insertPosition - 1);
}

function editGroupQuestion(idx) {
    let  q = questions[idx];
    if (!q) return;
    groupModalState = { mode: 'edit', index: idx, insertIndex: null };
    resetModalData();
    applyGroupTypeRestrictions();
    document.getElementById('modalTitle').innerHTML = '<i class="fa fa-pencil"></i> Sửa câu hỏi #' + (idx + 1);
    document.getElementById('questionForm').action = '#';
    document.getElementById('questionForm').noValidate = true;
    document.getElementById('questionForm').dataset.localMode = 'group_builder';
    document.getElementById('bankOnlyFields').style.display = 'none';
    document.getElementById('fLoai').value = q.loai_cau_hoi || 'TL_DAI';
    document.getElementById('fDoKho').value = q.do_kho || 'trung_binh';
    setQuestionContentValue(q.noi_dung || '');
    window._currentQ = q;
    document.getElementById('fDapAnDung').value = q.dap_an_dung || '';
    document.getElementById('fGiaiThich').value = q.giai_thich || '';
    _options = [];
    _pairs = [];
    _audioChildren = [];

    let  optionsJson = parseMaybeJson(q.options_json, {});
    let pairsJson = parseMaybeJson(q.pairs_json, []);

    if (q.loai_cau_hoi === 'CHON_MOT' || q.loai_cau_hoi === 'CHON_NHIEU' || q.loai_cau_hoi === 'DUNG_SAI') {
        let optionList = Array.isArray(optionsJson) ? optionsJson : (Array.isArray(q.dap_an) ? q.dap_an : []);
        _options = optionList.map(function(answer) { return { text: answer.text || '', is_correct: !!answer.is_correct }; });
    } else if (GROUP_MEDIA_CHOICE_TYPES.includes(q.loai_cau_hoi)) {
        let optionList = Array.isArray(q.picture_options) && q.picture_options.length
            ? q.picture_options
            : (Array.isArray(optionsJson) ? optionsJson : (Array.isArray(optionsJson.options) ? optionsJson.options : []));
        _options = optionList.map(function(answer) {
            return {
                text: answer.text || '',
                image: answer.image || '',
                image_preview: answer.image_preview || answer.image || '',
                image_file: answer.image_file || null,
                is_correct: !!answer.is_correct
            };
        });
        if (q.loai_cau_hoi === 'AUDIO_CHON_TRANH') {
            let audioSource = q.local_file ? 'upload' : (optionsJson.audio_source || (optionsJson.audio ? 'online' : 'upload'));
            let audioRadio = document.querySelector('input[name="audio_source"][value="' + audioSource + '"]');
            if (audioRadio) audioRadio.checked = true;
            document.getElementById('fAudioUrl').value = audioSource === 'online' ? (optionsJson.audio || '') : '';
            document.getElementById('fAudioBaigiang').value = optionsJson.audio_baigiang_id || '';
            if (q.local_file) {
                try {
                    const audioInput = document.getElementById('fAudioFile');
                    const transfer = new DataTransfer();
                    transfer.items.add(q.local_file);
                    audioInput.files = transfer.files;
                } catch (error) {
                }
            }
            toggleAudioSource();
            updateAudioPreview(q.local_file_preview || optionsJson.audio || q.existing_file || '');
        }
    } else if (q.loai_cau_hoi === 'NOI') {
        let pairList = Array.isArray(pairsJson) && pairsJson.length ? pairsJson : (q.dap_an || []).map(function(answer) {
            return { left: answer.text || '', right: answer.match_key || '' };
        });
        _pairs = pairList.map(function(answer) { return { id: genId(), left: answer.left || '', right: answer.right || '' }; });
    } else if (q.loai_cau_hoi === 'TAI_FILE') {
        document.getElementById('fAllowedExt').value = optionsJson.allowed_extensions || '.doc, .docx, .pdf';
    } else if (q.loai_cau_hoi === 'GHI_AM') {
        document.getElementById('fMaxDuration').value = optionsJson.max_duration || 300;
        let sampleSource = optionsJson.sample_audio_source || 'upload';
        let sampleRadio = document.querySelector('input[name="sample_audio_source"][value="' + sampleSource + '"]');
        if (sampleRadio) sampleRadio.checked = true;
        document.getElementById('fSampleAudioUrl').value = sampleSource === 'online' ? (optionsJson.sample_audio || '') : '';
        document.getElementById('fSampleAudioBaigiang').value = optionsJson.sample_baigiang_id || '';
        toggleSampleAudioSource();
        updateSampleAudioPreview(optionsJson.sample_audio || q.existing_file || '');
    } else if (q.loai_cau_hoi === 'VUNG_NONG') {
        let imageUrl = optionsJson.image || q.existing_file || '';
        document.getElementById('fHotspotCoords').value = optionsJson.coords_text || optionsJson.coords || '';

        if (imageUrl) {
            document.getElementById('hotspotImagePreview').innerHTML = '<img src="' + imageUrl + '" style="max-width:100%; border-radius:8px; cursor:crosshair" onclick="setHotspotCoord(event)">';
        }

    } else if (q.loai_cau_hoi === 'AUDIO_TRAC_NGHIEM') {
        let audioSource = q.local_file ? 'upload' : (optionsJson.audio_source || (optionsJson.audio ? 'online' : 'upload'));
        let audioRadio = document.querySelector('input[name="audio_source"][value="' + audioSource + '"]');
        if (audioRadio) audioRadio.checked = true;
        document.getElementById('fAudioUrl').value = audioSource === 'online' ? (optionsJson.audio || '') : '';
        document.getElementById('fAudioBaigiang').value = optionsJson.audio_baigiang_id || '';
        _audioChildren = Array.isArray(optionsJson.children) ? optionsJson.children.map(function(child) {

            return {
                id: genId(),
                noi_dung: child.noi_dung || '',
                loai: child.loai || 'CHON_MOT',
                options: Array.isArray(child.options) ? child.options.map(function(option) {
                    return { text: option.text || '', is_correct: !!option.is_correct };
                }) : []
            }

        }) : [];
        if (q.local_file) {
            try {
                const audioInput = document.getElementById('fAudioFile');
                const transfer = new DataTransfer();
                transfer.items.add(q.local_file);
                audioInput.files = transfer.files;
            } catch (error) {
            }
        }
        toggleAudioSource();
        updateAudioPreview(q.local_file_preview || optionsJson.audio || q.existing_file || '');
    } else if (['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'].indexOf(q.loai_cau_hoi) !== -1) {
        if (optionsJson.extra_distractors) document.getElementById('fDistractors').value = optionsJson.extra_distractors;
    }

    updateAnswerFields();

    if (typeof shouldShowQuestionAttachmentSection === 'function' && shouldShowQuestionAttachmentSection(q.loai_cau_hoi)) {
        if (q.local_file) {
            try {
                const attachmentInput = document.getElementById('fQuestionAttachment');
                const transfer = new DataTransfer();
                transfer.items.add(q.local_file);
                attachmentInput.files = transfer.files;
            } catch (error) {
            }
        }

    }
    restoreGroupQuestionMedia(q.media_files);

    openModal('m-addModal');
}

function collectGroupQuestionFromModal() {
    let type = document.getElementById('fLoai').value;
    let answers = [];
    let optionsJson = null;
    let pairsJson = null;
    let pictureOptions = [];
    let dapAnDung = document.getElementById('fDapAnDung').value || '';
    let previousQuestion = groupModalState.mode === 'edit' && questions[groupModalState.index] ? questions[groupModalState.index] : null;
    let questionAttachmentFile = document.getElementById('fQuestionAttachment')?.files?.[0] || null;
    let localAttachmentFile = shouldShowQuestionAttachmentSection(type)
        ? (questionAttachmentFile || previousQuestion?.local_file || null)
        : null;
    let localAttachmentPreview = shouldShowQuestionAttachmentSection(type)
        ? (questionAttachmentFile ? URL.createObjectURL(questionAttachmentFile) : (previousQuestion?.local_file_preview || ''))
        : '';

    if (type === 'CHON_MOT' || type === 'CHON_NHIEU' || type === 'DUNG_SAI') {
        answers = (_options || []).map(function(option) {
            return { text: option.text || '', type: 'text', is_correct: !!option.is_correct, match_key: '' };
        }).filter(function(option) { return option.text; });
        optionsJson = answers.map(function(option, optionIdx) {
            return { label: String.fromCharCode(65 + optionIdx), text: option.text || '', is_correct: !!option.is_correct };
        });
        dapAnDung = optionsJson.filter(function(option) { return option.is_correct; }).map(function(option) { return option.label; }).join(',');
    } else if (GROUP_MEDIA_CHOICE_TYPES.includes(type)) {
        pictureOptions = (_options || []).map(function(option, optionIdx) {
            return {
                label: String.fromCharCode(65 + optionIdx),
                text: option.text || ('Ảnh ' + String.fromCharCode(65 + optionIdx)),
                image: option.image || '',
                image_preview: option.image_preview || option.image || '',
                image_file: option.image_file || null,
                is_correct: !!option.is_correct
            };
        }).filter(function(option) {
            return option.text || String(option.image || '').trim() !== '' || !!option.image_file;
        });
        answers = pictureOptions.map(function(option) {
            return { text: option.text || '', type: 'text', is_correct: !!option.is_correct, match_key: '' };
        });
        optionsJson = pictureOptions.map(function(option) {
            return {
                label: option.label,
                text: option.text,
                image: option.image || '',
                is_correct: !!option.is_correct
            };
        });
        if (type === 'AUDIO_CHON_TRANH') {
            let audioSource = (document.querySelector('input[name="audio_source"]:checked') || {}).value || 'upload';
            let audioFile = document.getElementById('fAudioFile')?.files?.[0] || null;
            let localAudioFile = audioSource === 'upload' ? (audioFile || previousQuestion?.local_file || null) : null;
            let resolvedAudioUrl = audioSource === 'online'
                ? (document.getElementById('fAudioUrl').value || '')
                : (audioSource === 'library'
                    ? (document.getElementById('fAudioBaigiang').selectedOptions[0] ? document.getElementById('fAudioBaigiang').selectedOptions[0].getAttribute('data-url') : '')
                    : '');
            optionsJson = {
                audio_source: audioSource,
                audio: resolvedAudioUrl,
                audio_baigiang_id: audioSource === 'library' ? (document.getElementById('fAudioBaigiang').value || '') : '',
                options: pictureOptions.map(function(option) {
                    return {
                        label: option.label,
                        text: option.text,
                        image: option.image || '',
                        is_correct: !!option.is_correct
                    };
                })
            };
            answers = pictureOptions.map(function(option) {
                return { text: option.text || '', type: 'text', is_correct: !!option.is_correct, match_key: '' };
            });
            dapAnDung = pictureOptions.filter(function(option) { return option.is_correct; }).map(function(option) { return option.label; }).join(',');

            return normalizeGroupQuestion({
                loai_cau_hoi: type,
                do_kho: document.getElementById('fDoKho').value || 'trung_binh',
                noi_dung: getQuestionContentValue() || '',
                content_translations_json: window.JftQuestionTranslations.read(),
                dap_an_dung: dapAnDung,
                giai_thich: document.getElementById('fGiaiThich').value || '',
                options_json: JSON.stringify(optionsJson),
                pairs_json: pairsJson ? JSON.stringify(pairsJson) : null,
                dap_an: answers,
                existing_file: audioSource === 'upload'
                    ? (previousQuestion ? previousQuestion.existing_file : null)
                    : null,
                picture_options: pictureOptions,
                local_file: localAudioFile,
                local_file_preview: audioSource === 'upload'
                    ? (audioFile ? URL.createObjectURL(audioFile) : (previousQuestion?.local_file_preview || ''))
                    : ''
            });
        }
        dapAnDung = pictureOptions.filter(function(option) { return option.is_correct; }).map(function(option) { return option.label; }).join(',');
    } else if (type === 'NOI') {
        answers = (_pairs || []).map(function(pair) {
            return { text: pair.left || '', type: 'text', is_correct: false, match_key: pair.right || '' };
        }).filter(function(pair) { return pair.text || pair.match_key; });
        pairsJson = answers.map(function(pair) { return { left: pair.text || '', right: pair.match_key || '' }; });
    } else if (['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'].indexOf(type) !== -1) {
        optionsJson = parseMaybeJson(document.getElementById('fComplexOptions') ? document.getElementById('fComplexOptions').value : null, {});
        let extractedAnswers = Array.isArray(optionsJson.extracted_answers) ? optionsJson.extracted_answers : [];
        answers = extractedAnswers.map(function(answer) {
            return { text: answer || '', type: 'text', is_correct: true, match_key: '' };
        });
    } else if (type === 'TAI_FILE') {
        optionsJson = { allowed_extensions: document.getElementById('fAllowedExt').value || '.doc, .docx, .pdf' };
    } else if (type === 'GHI_AM') {
        let sampleSource = (document.querySelector('input[name="sample_audio_source"]:checked') || {}).value || 'upload';
        optionsJson = {
            max_duration: document.getElementById('fMaxDuration').value || 300,
            sample_audio_source: sampleSource,
            sample_audio: sampleSource === 'online'
                ? (document.getElementById('fSampleAudioUrl').value || '')
                : (sampleSource === 'library'
                    ? (document.getElementById('fSampleAudioBaigiang').selectedOptions[0] ? document.getElementById('fSampleAudioBaigiang').selectedOptions[0].getAttribute('data-url') : '')
                    : ''),
            sample_baigiang_id: sampleSource === 'library' ? (document.getElementById('fSampleAudioBaigiang').value || '') : ''
        };
    } else if (type === 'VUNG_NONG') {
        optionsJson = {
            coords: document.getElementById('fHotspotCoords').value || '',
            coords_text: document.getElementById('fHotspotCoords').value || ''
        };
    } else if (type === 'AUDIO_TRAC_NGHIEM') {
        let audioSource = (document.querySelector('input[name="audio_source"]:checked') || {}).value || 'upload';
        let audioFile = document.getElementById('fAudioFile')?.files?.[0] || null;
        let localAudioFile = audioSource === 'upload' ? (audioFile || previousQuestion?.local_file || null) : null;
        let localAudioPreview = audioSource === 'upload'
            ? (audioFile ? URL.createObjectURL(audioFile) : (previousQuestion?.local_file_preview || ''))
            : '';
        optionsJson = {
            audio_source: audioSource,
            audio: audioSource === 'online'
                ? (document.getElementById('fAudioUrl').value || '')
                : (audioSource === 'library'
                    ? (document.getElementById('fAudioBaigiang').selectedOptions[0] ? document.getElementById('fAudioBaigiang').selectedOptions[0].getAttribute('data-url') : '')
                    : ''),
            audio_baigiang_id: audioSource === 'library' ? (document.getElementById('fAudioBaigiang').value || '') : '',
            children: (_audioChildren || []).map(function(child) {
                return {
                    noi_dung: child.noi_dung || '',
                    loai: child.loai || 'CHON_MOT',
                    options: (child.options || []).map(function(option) {
                        return { text: option.text || '', is_correct: !!option.is_correct };
                    })
                };
            }).filter(function(child) { return child.noi_dung; })
        };

        return normalizeGroupQuestion({
            loai_cau_hoi: type,
            do_kho: document.getElementById('fDoKho').value || 'trung_binh',
            noi_dung: getQuestionContentValue() || '',
            content_translations_json: window.JftQuestionTranslations.read(),
            dap_an_dung: dapAnDung,
            giai_thich: document.getElementById('fGiaiThich').value || '',
            options_json: optionsJson ? JSON.stringify(optionsJson) : null,
            pairs_json: pairsJson ? JSON.stringify(pairsJson) : null,
            dap_an: answers,
            existing_file: audioSource === 'upload'
                ? (previousQuestion ? previousQuestion.existing_file : null)
                : null,
            picture_options: pictureOptions,
            local_file: localAudioFile,
            local_file_preview: localAudioPreview
        });
    } else {
        answers = String(dapAnDung || '').split('\n').map(function(line) { return line.trim(); }).filter(Boolean).map(function(line) {
            return { text: line, type: 'text', is_correct: true, match_key: '' };
        });
    }

    return normalizeGroupQuestion({
        bank_question_id: previousQuestion ? previousQuestion.bank_question_id : null,
        source_group_item_id: previousQuestion ? previousQuestion.source_group_item_id : null,
        loai_cau_hoi: type,
        do_kho: document.getElementById('fDoKho').value || 'trung_binh',
        noi_dung: getQuestionContentValue() || '',
        content_translations_json: window.JftQuestionTranslations.read(),
        dap_an_dung: dapAnDung,
        giai_thich: document.getElementById('fGiaiThich').value || '',
        options_json: optionsJson ? JSON.stringify(optionsJson) : null,
        pairs_json: pairsJson ? JSON.stringify(pairsJson) : null,
        dap_an: answers,
        existing_file: previousQuestion ? previousQuestion.existing_file : null,
        picture_options: pictureOptions,
        local_file: localAttachmentFile,
        local_file_preview: localAttachmentPreview
    });
}

function rebuildGroupOptionImageInputs() {
    const form = document.getElementById('groupForm');
    let container = document.getElementById('groupOptionImageInputs');

    if (container) {
        container.remove();
    }

    container = document.createElement('div');
    container.id = 'groupOptionImageInputs';
    container.style.display = 'none';

    questions.forEach(function(question, questionIdx) {
        if (!GROUP_MEDIA_CHOICE_TYPES.includes(String(question.loai_cau_hoi || '').toUpperCase())) {
            return;
        }

        (question.picture_options || []).forEach(function(option, optionIdx) {
            if (!(option.image_file instanceof File)) {
                return;
            }

            const input = document.createElement('input');
            input.type = 'file';
            input.name = `group_option_images[${questionIdx}][${optionIdx}]`;

            try {
                const transfer = new DataTransfer();
                transfer.items.add(option.image_file);
                input.files = transfer.files;
                container.appendChild(input);
            } catch (error) {
            }
        });
    });

    form.appendChild(container);
}

function rebuildGroupQuestionFileInputs() {
    const form = document.getElementById('groupForm');
    let container = document.getElementById('groupQuestionFileInputs');

    if (container) {
        container.remove();
    }

    container = document.createElement('div');
    container.id = 'groupQuestionFileInputs';
    container.style.display = 'none';

    questions.forEach(function(question, questionIdx) {
        if (question.local_file instanceof File) {
            const input = document.createElement('input');
            input.type = 'file';
            input.name = `q_file_${questionIdx}`;
            try {
                const transfer = new DataTransfer();
                transfer.items.add(question.local_file);
                input.files = transfer.files;
                container.appendChild(input);
            } catch (error) {
            }
        }
        (question.media_files || []).forEach(function(item, mediaIdx) {
            if (!(item.file instanceof File)) return;
            const mediaInput = document.createElement('input');
            mediaInput.type = 'file';
            mediaInput.name = `q_media_${questionIdx}_${mediaIdx}`;
            try {
                const transfer = new DataTransfer();
                transfer.items.add(item.file);
                mediaInput.files = transfer.files;
                container.appendChild(mediaInput);
            } catch (error) {
            }
        });
    });

    form.appendChild(container);
}

function initGroupEditTitleEditor() {
    const textarea = document.getElementById('groupTitleEditor');

    if (!textarea || typeof ensureQuestionEditorLibrary !== 'function') {
        return Promise.resolve(null);
    }

    return ensureQuestionEditorLibrary().then(function(ready) {
        if (!ready || typeof bootEditorForTextarea !== 'function') {
            return null;
        }

        const editor = typeof CKEDITOR !== 'undefined' && CKEDITOR.instances[textarea.id]
            ? CKEDITOR.instances[textarea.id]
            : bootEditorForTextarea(textarea);

        if (!editor || editor.status === 'ready') {
            return editor;
        }

        return new Promise(function(resolve) {
            editor.on('instanceReady', function() {
                resolve(editor);
            });
        });
    });
}

function hydrateGroupEditQuestions(value) {
    const parsed = parseMaybeJson(value, []);

    if (!Array.isArray(parsed) || parsed.length === 0) {
        return false;
    }

    questions = parsed.map(normalizeGroupQuestion);

    return true;
}

document.getElementById('questionForm').addEventListener('submit', function(e) {
    if (document.getElementById('questionForm').dataset.localMode !== 'group_builder') return;
    e.preventDefault();
    if (!validateQuestionForm()) return;
    if (typeof syncComplexQuestions === 'function' && !syncComplexQuestions(true)) {
        return;
    }
    let question = collectGroupQuestionFromModal();
    question.media_files = collectGroupQuestionMedia();
    if (groupModalState.mode === 'edit' && groupModalState.index !== null) questions[groupModalState.index] = question;
    else if (groupModalState.insertIndex !== null) questions.splice(groupModalState.insertIndex, 0, question);
    else questions.push(question);
    window.__isEditingQuestion = false;
    window.__examWizardDirty = false;
    hideExitConfirmModal();
    closeModal('m-addModal', true);
    delete document.getElementById('questionForm').dataset.localMode;
    groupModalState = { mode: 'create', index: null, insertIndex: null };
    renderQuestions();
});

document.getElementById('groupForm').addEventListener('submit', function(event) {
    rebuildGroupOptionImageInputs();
    rebuildGroupQuestionFileInputs();
    document.getElementById('questionsJsonInput').value = JSON.stringify(questions.map(function(q) {
        const questionType = String(q.loai_cau_hoi || '').toUpperCase();
        const fallbackOptions = parseMaybeJson(q.options_json, []);
        const fallbackOptionItems = Array.isArray(fallbackOptions) ? fallbackOptions : (fallbackOptions.options || []);
        const pictureOptions = Array.isArray(q.picture_options) && q.picture_options.length
            ? q.picture_options
            : (GROUP_MEDIA_CHOICE_TYPES.includes(questionType) && Array.isArray(fallbackOptionItems) ? fallbackOptionItems : []);
        let normalizedOptionsJson = q.options_json || null;

        if (GROUP_MEDIA_CHOICE_TYPES.includes(questionType)) {
            const normalizedOptionItems = pictureOptions.map(function(option, optionIdx) {
                return {
                    label: option.label || String.fromCharCode(65 + optionIdx),
                    text: option.text || ('Ảnh ' + String.fromCharCode(65 + optionIdx)),
                    image: option.image || '',
                    is_correct: !!option.is_correct
                };
            });

            if (questionType === 'AUDIO_CHON_TRANH') {
                const currentOptions = parseMaybeJson(q.options_json, {});
                normalizedOptionsJson = JSON.stringify({
                    audio_source: currentOptions.audio_source || 'upload',
                    audio: currentOptions.audio || '',
                    audio_baigiang_id: currentOptions.audio_baigiang_id || '',
                    options: normalizedOptionItems
                });
            } else {
                normalizedOptionsJson = JSON.stringify(normalizedOptionItems);
            }
        }

        return {
            bank_question_id: q.bank_question_id || null,
            source_group_item_id: q.source_group_item_id || null,
            loai_cau_hoi: q.loai_cau_hoi,
            do_kho: q.do_kho,
            noi_dung: q.noi_dung,
            content_translations_json: q.content_translations_json || null,
            dap_an: q.dap_an,
            dap_an_dung: q.dap_an_dung || '',
            giai_thich: q.giai_thich || '',
            options_json: normalizedOptionsJson,
            pairs_json: q.pairs_json || null,
            existing_file: q.existing_file || null,
            media_files: (q.media_files || []).map(item => ({ path: item.path || '', name: item.name || '' }))
        };
    }));
    if (!validateGroupUploadLimits(this, document.getElementById('groupSubmitError'))) {
        event.preventDefault();
        return;
    }
    try {
        if (window.BroadcastChannel) {
            const bc = new BroadcastChannel('vku_data_updates');
            bc.postMessage({ type: 'item_updated', timestamp: Date.now() });
        }
        
        localStorage.setItem('vku_item_updated', Date.now().toString());
    } catch(e) {}
});

questions = @json($initialGroupQuestions).map(function(item) {
    return normalizeGroupQuestion(item);
});

function initializeGroupEditForm() {
    initGroupEditTitleEditor().then(function() {
        initGroupAttachmentPreview();
        localStorage.removeItem('center_question_group_edit_draft_{{ (int) $group->id }}_v1');
        hydrateGroupEditQuestions(GROUP_EDIT_OLD_QUESTIONS);
        renderQuestions();
        applyGroupTypeRestrictions();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeGroupEditForm);
} else {
    initializeGroupEditForm();
}
</script>
@endsection
