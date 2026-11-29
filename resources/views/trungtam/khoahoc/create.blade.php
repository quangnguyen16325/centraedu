@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-course-form.css') }}">
<style>
    .kh-form{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:28px;width:100%;box-shadow:0 8px 24px rgba(15,23,42,.06)}
    .kh-form label{font-weight:700;color:#475569;font-size:12px;margin-bottom:6px;display:block;text-transform:none;letter-spacing:0}

    .kh-form .form-control{height:42px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;color:#0f172a;transition:border-color .2s,box-shadow .2s,background-color .2s;box-sizing:border-box;background:#f8fbff;box-shadow:none;font-family:Inter,system-ui,sans-serif}
    .kh-form .form-control:focus,
    .kh-form input:focus,
    .kh-form select:focus,
    .kh-form textarea:focus,
    .selected-prog-card input:focus {
        outline: none !important;
        border-color: #94a3b8 !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(148,163,184,.15) !important;
    }
    
    .kh-form input.form-control, .kh-form select.form-control{height:42px !important;min-height:42px;padding:0 12px !important;line-height:normal !important;}
    .kh-form input[readonly].form-control:focus{border-color:#cbd5e1!important;background:#f8fbff!important;box-shadow:none!important}
    .kh-form textarea.form-control{height:96px;min-height:96px;padding:10px 12px;resize:vertical;line-height:1.5}
    .kh-form .center-form-select__button,.kh-form .center-ss__button,.kh-form .center-form-date input.center-form-date-visible{height:42px;border-radius:10px!important;border:1px solid #cbd5e1!important;background:#f8fbff!important;color:#334155;font-size:13px;font-weight:600;box-shadow:none!important;font-family:Inter,system-ui,sans-serif}
    .kh-form .center-form-date input.center-form-date-visible{padding:0 38px 0 12px;line-height:42px}
    .kh-form .center-form-select__button:focus,.kh-form .center-ss__button:focus,.kh-form .center-form-date input.center-form-date-visible:focus{border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148,163,184,.15)!important}
    .kh-form .form-control.is-invalid,.kh-form .center-form-date input.center-form-date-visible.is-invalid,.kh-form .center-form-select.has-error .center-form-select__button,.kh-form .center-ss.has-error .center-ss__button{border-color:#ef4444!important;background:#fff8f8!important}
    .kh-form .form-control.is-invalid:focus,.kh-form .center-form-date input.center-form-date-visible.is-invalid:focus,.kh-form .center-form-select.has-error .center-form-select__button:focus,.kh-form .center-ss.has-error .center-ss__button:focus{border-color:#ef4444!important;box-shadow:0 0 0 3px rgba(239,68,68,.12)!important}
    .kh-form .kh-field-error{display:none;align-items:center;gap:5px;margin-top:5px;color:#ef4444;font-size:12px;line-height:1.4}
    .kh-form .kh-field-error.is-visible{display:flex}
    .kh-form .center-form-select__button span,.kh-form .center-ss__button span{font-weight:600}
    .kh-form .kh-field-hint{display:block;margin-top:7px;color:#94a3b8;font-size:11px;line-height:1.5}
    .kh-form .kh-field-media{height:96px;box-sizing:border-box;border-radius:12px;background:#f8fbff}
    .kh-form .kh-upload-area{border:2px dashed #cbd5e1;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;transition:border-color .2s,background-color .2s}
    .kh-form .kh-upload-area:hover{border-color:#94a3b8;background:#f1f5f9}
    .kh-form .kh-thumbnail-section{margin-bottom:20px;padding:18px 20px;border:1px solid #eef2f7;border-radius:12px;background:#f8fafc}
    .kh-form .kh-thumbnail-title{display:flex;align-items:center;gap:8px;margin:0 0 14px;color:#64748b;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.5px}
    .kh-form .kh-thumbnail-title i{color:#94a3b8}
    .kh-form .kh-thumbnail-note{display:block;margin:-7px 0 12px;color:#64748b;font-size:12px;font-weight:600;line-height:1.45}
    .kh-form .kh-thumbnail-note.is-course-upload{color:#0369a1}
    .kh-form .kh-thumbnail-dropzone{min-height:96px;height:auto;margin:0;border-radius:12px;background:#f8fafc}
    .kh-form .kh-thumbnail-dropzone{cursor:pointer}
    .kh-form .kh-thumbnail-dropzone.is-dragover{border-color:#0284c7;background:#f0f9ff}
    .kh-form .kh-thumbnail-dropzone.has-error{border-color:#ef4444;background:#fff8f8}
    .kh-form .kh-thumbnail-dropzone:focus-visible{outline:2px solid #94a3b8;outline-offset:2px}
    .kh-form .kh-thumbnail-copy{min-width:0}
    .kh-form .kh-thumbnail-copy-title{color:#475569;font-size:13px;font-weight:600;line-height:1.4}
    .kh-form .kh-thumbnail-copy-hint{color:#94a3b8;font-size:11px;line-height:1.45;overflow-wrap:anywhere}
    .kh-form .kh-thumbnail-icon{flex:0 0 auto;margin-top:2px;color:#0284c7;font-size:24px}
    .kh-form .kh-video-area{border:1px solid #dbe4f0;padding:14px 16px;display:flex;flex-direction:column;justify-content:center}
    .kh-form .kh-video-area .form-control{height:38px!important}
    .kh-form .kh-form-actions{margin-top:24px;padding-top:18px;border-top:1px solid #e2e8f0;display:flex;gap:10px;align-items:center;justify-content:flex-end}
    
    .kh-form .row{margin-bottom:20px}

    .selected-prog-card {
        display:grid;
        grid-template-columns:28px minmax(160px,1.4fr) minmax(132px,1fr) minmax(132px,1fr) 26px 28px;
        align-items:center;
        gap:10px;
        min-width:0;
        padding:10px 12px;
        border:1px solid #e2e8f0;
        border-radius:10px;
        background:#fff;
        color: #1e293b;
        width: 100%;
        box-sizing: border-box;
        transition:background .15s ease,opacity .15s ease;
    }
    .selected-prog-card+.selected-prog-card{margin-top:8px}
    .selected-prog-card.is-dragging{opacity:.55;background:#eff6ff}
    .kh-program-picker-row{display:flex;align-items:stretch;gap:8px;margin-bottom:10px}
    .kh-program-picker-row .center-form-select,.kh-program-picker-row .center-ss{flex:1 1 auto;min-width:0}
    .kh-program-add{flex:0 0 auto;min-height:42px;padding:0 16px;border:1px solid var(--primary-color,#1E3A8A);border-radius:10px;background:var(--primary-color,#1E3A8A);color:#fff;font-size:13px;font-weight:700;white-space:nowrap;cursor:pointer}
    .kh-program-add:hover{background:var(--primary-dark,#172554);border-color:var(--primary-dark,#172554)}
    .kh-program-add:focus-visible,.kh-program-drag-handle:focus-visible{outline:2px solid #94a3b8;outline-offset:2px}
    .kh-program-list-hint{display:none;align-items:center;gap:6px;margin:2px 0 8px;color:#94a3b8;font-size:12px;line-height:1.4}
    .kh-program-list{max-height:320px;overflow-y:auto;padding:0;border:0;border-radius:0;background:transparent}
    .kh-program-empty{display:flex;align-items:center;min-height:32px;color:#94a3b8;font-size:12px}
    .kh-program-drag-handle{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;padding:0;border:0;border-radius:6px;background:transparent;color:#94a3b8;cursor:grab}
    .kh-program-drag-handle:active{cursor:grabbing}
    .kh-program-order{display:inline-flex;align-items:center;justify-content:center;width:30px;height:42px;margin-top:18px;border-radius:8px;background:#f1f5f9;color:#475569;font-size:11px;font-weight:800;box-sizing:border-box}
    .selected-prog-card .kh-program-remove{align-self:start;width:30px;height:42px;margin:18px 0 0;padding:0;border:1px solid #e2e8f0;border-radius:8px;background:#fff;color:#94a3b8;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;box-sizing:border-box}
    .selected-prog-card .kh-program-remove:hover{border-color:#fecdd3;background:#fff1f2;color:#e11d48}

    .kh-program-name{min-width:0;font-weight:700;line-height:1.4;color:var(--primary-dark,#172554);overflow-wrap:anywhere}
    
    .kh-btn-secondary { min-height:38px; display:inline-flex; align-items:center; justify-content:center; gap:7px; padding:0 16px; border-radius:9px; font-size:13px; font-weight:700; border:1px solid #cbd5e1; cursor:pointer; transition:background .2s,border-color .2s,color .2s; background:#fff; color:#475569; text-decoration:none!important; }
    .kh-btn-secondary:hover { background:#f8fafc; border-color:#94a3b8; color:#1e293b; }
    .kh-btn-secondary:focus-visible,.kh-program-remove:focus-visible{outline:2px solid #94a3b8;outline-offset:2px}
    .kh-program-remove{margin-top:18px;width:36px;height:36px;padding:0;border:1px solid #fecdd3;border-radius:9px;background:#fff1f2;color:#e11d48;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
    .kh-program-remove:hover{background:#ffe4e6}
    .kh-program-date{display:flex;min-width:0;flex-direction:column;align-self:start}
    .selected-prog-card>.kh-program-drag-handle,
    .selected-prog-card>.kh-program-name{align-self:center}
    .selected-prog-card>.kh-program-order{align-self:start}
    .kh-program-date>label{height:18px;min-height:18px;margin:0!important;font-size:12px!important;line-height:18px}
    .kh-program-date .center-form-date input.center-form-date-visible{height:42px!important;padding:0 38px 0 12px;font-size:13px;line-height:42px}
    .kh-program-date .center-form-date>i{right:10px;font-size:12px}

    @media (max-width: 768px) {
        .kh-form { padding: 18px !important; border-radius: 12px; }
        .selected-prog-card{grid-template-columns:24px minmax(0,1fr) 24px 24px;gap:8px}
        .selected-prog-card .kh-program-name{grid-column:2}
        .selected-prog-card .kh-program-date{grid-column:2 / -1}
        .selected-prog-card .kh-program-order{grid-column:3;grid-row:1;height:42px;margin-top:18px}
        .selected-prog-card .kh-program-remove{grid-column:4;grid-row:1;height:42px;margin-top:18px}
        .kh-program-picker-row{gap:6px}
        .kh-program-add{padding:0 12px}
    }
</style>

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        title="Thêm khóa học mới"
        description="Tạo khóa học mới — mỗi khóa liên kết với một chương trình đào tạo."
        icon="fa-plus-circle"
        action-url="/admincp/center/khoa-hoc"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    <div class="kh-form">
        <form id="createCourseForm" method="POST" action="/admincp/center/khoa-hoc/them" enctype="multipart/form-data" novalidate>
            {{ csrf_field() }}

            <div class="row">
                <div class="col-md-4">
                    <label>Mã khóa học <small style="font-weight:500;color:#94a3b8;text-transform:none;letter-spacing:0">(Tự động)</small></label>
                    <div style="position:relative;">
                        <input type="text" name="ma_khoa_hoc" id="ma_khoa_hoc_input" class="form-control" value="{{ $autoMa ?? '' }}" readonly style="background:#f8fafc;color:#64748b;font-weight:600;">
                    </div>
                    <small class="kh-field-error" id="course-code-error"><i class="fa fa-info-circle" aria-hidden="true"></i> Mã khóa học đã tồn tại.</small>
                </div>
                <div class="col-md-8">
                    <label>Tên khóa học <span style="color:#ef4444">*</span></label>
                    <input type="text" name="ten" id="course-name" class="form-control" required aria-describedby="course-name-error" placeholder="VD: Khóa JLPT N5 tháng 1/2026">
                    <small class="kh-field-error" id="course-name-error"><i class="fa fa-info-circle" aria-hidden="true"></i> Vui lòng nhập tên khóa học.</small>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Chương trình đào tạo <span style="color:#ef4444">*</span></label>
                    @php
                        $courseProgramOptions = $programs->map(static fn ($program) => [
                            'value' => (string)$program->id,
                            'label' => (string)$program->ten,
                            'title' => (string)$program->ten,
                            'keywords' => (string)$program->ten,
                        ])->all();
                    @endphp
                    <div class="kh-program-picker-row">
                        <x-center.searchable-select id="program-select" name="program_select" :options="$courseProgramOptions" placeholder="-- Chọn chương trình --" search-placeholder="Tìm chương trình đào tạo..." :required="true" />
                        <button type="button" id="program-add-button" class="kh-program-add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm</button>
                    </div>
                    <small class="kh-field-error" id="course-program-error"><i class="fa fa-info-circle" aria-hidden="true"></i> Vui lòng chọn ít nhất một chương trình.</small>
                    <div class="kh-program-list-hint"><i class="fa fa-arrows" aria-hidden="true"></i><span>Kéo để sắp xếp thứ tự chương trình đã thêm</span></div>
                    <div id="selected-programs" class="kh-program-list"></div>
                    <div id="hidden-inputs"></div>
                    <small class="kh-field-hint">Khóa học có thể liên kết với nhiều chương trình đào tạo.</small>
                </div>
            </div>

            @if(isset($categories) && $categories->isNotEmpty())
                <div class="row">
                    <div class="col-md-12">
                        <label>Danh mục khóa học</label>
                        @php
                            $courseCategoryOptions = $categories->map(static fn ($category) => [
                                'value' => (string)$category->id,
                                'label' => (string)$category->ten,
                                'title' => (string)$category->ten,
                                'keywords' => (string)$category->ten,
                            ])->all();
                        @endphp
                        <x-center.searchable-select id="course-category-select" name="category_id" :options="$courseCategoryOptions" placeholder="-- Không phân loại --" search-placeholder="Tìm danh mục..." />
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <label>Ngày bắt đầu</label>
                    <x-center.form-date id="course-start-date" name="ngay_bat_dau" label="Ngày bắt đầu" />
                </div>
                <div class="col-md-4">
                    <label>Ngày kết thúc</label>
                    <x-center.form-date id="course-end-date" name="ngay_ket_thuc" label="Ngày kết thúc" />
                </div>
                <div class="col-md-4">
                    <label>Học phí (VNĐ)</label>
                    <input type="number" name="hoc_phi" class="form-control" value="0">
                </div>
            </div>

            <div class="kh-thumbnail-section">
                <div class="kh-thumbnail-title"><i class="fa fa-picture-o" aria-hidden="true"></i> Ảnh bìa khóa học (Thumbnail)</div>
                <small class="kh-thumbnail-note" id="thumbnailSourceNote"><i class="fa fa-info-circle" aria-hidden="true"></i> Chưa chọn ảnh; khi lưu sẽ dùng ảnh của chương trình đầu tiên.</small>
                <div class="kh-field-media kh-upload-area kh-thumbnail-dropzone" id="thumbDropZone" role="button" tabindex="0" aria-label="Chọn hoặc kéo thả ảnh bìa khóa học">
                        <input type="file" name="thumbnail" id="thumbnailInput" accept="image/*" class="form-control" style="display:none;" onchange="handleThumbnailSelect(this)">
                        <div id="thumbPreviewWrapper" style="display:none; align-items: center; gap: 12px;">
                            <img id="thumbPreviewImg" src="" style="max-height: 70px; max-width: 120px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; object-fit: cover;">
                        </div>
                        <div id="thumbDefaultState" style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa fa-cloud-upload kh-thumbnail-icon" aria-hidden="true"></i>
                            <div class="kh-thumbnail-copy">
                                <div class="kh-thumbnail-copy-title">Tải lên ảnh bìa khóa học (Thumbnail)</div>
                                <div class="kh-thumbnail-copy-hint">PNG, JPG, WEBP (Tối đa 5MB).</div>
                            </div>
                        </div>
                        <button type="button" class="kh-btn-secondary" style="height:38px;padding:0 14px;white-space:nowrap;margin-left:10px" onclick="document.getElementById('thumbnailInput').click();">
                            <i class="fa fa-folder-open"></i> Chọn ảnh
                        </button>
                </div>
                <small class="kh-field-error" id="thumbnail-error"><i class="fa fa-info-circle" aria-hidden="true"></i></small>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Video giới thiệu khóa học (URL)</label>
                    <div class="kh-field-media kh-video-area">
                        <input type="text" name="video_intro_url" class="form-control" placeholder="Nhập URL Video (YouTube, Vimeo, MP4 link...)" style="height: 38px !important; font-size: 13px;">
                        <small class="kh-field-hint"><i class="fa fa-info-circle"></i> Đường dẫn video giới thiệu (YouTube, Vimeo, MP4...)</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="4" placeholder="Ghi chú về khóa học..."></textarea>
                </div>
            </div>

            <div class="kh-form-actions">
                <a class="kh-action-button kh-action-button--secondary" href="/admincp/center/khoa-hoc"><i class="fa fa-times" aria-hidden="true"></i> Hủy</a>
                <button class="kh-action-button kh-action-button--primary" type="submit"><i class="fa fa-save" aria-hidden="true"></i> Lưu khóa học</button>
            </div>
        </form>
    </div>
</div>

<script>
function setThumbnailError(message) {
    const error = document.getElementById('thumbnail-error');
    const dropZone = document.getElementById('thumbDropZone');

    if (!error) return;

    error.textContent = '';
    error.classList.toggle('is-visible', Boolean(message));
    dropZone?.classList.toggle('has-error', Boolean(message));
    dropZone?.setAttribute('aria-invalid', message ? 'true' : 'false');

    if (message) {
        const icon = document.createElement('i');
        icon.className = 'fa fa-info-circle';
        icon.setAttribute('aria-hidden', 'true');
        error.append(icon, document.createTextNode(message));
    }
}

function handleThumbnailSelect(input) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];
    const resetThumbnailPreview = function() {
        document.getElementById('thumbPreviewImg').removeAttribute('src');
        document.getElementById('thumbPreviewWrapper').style.display = 'none';
        document.getElementById('thumbDefaultState').style.display = 'flex';
        setThumbnailSourceNote(false);
    };

    if (!file.type.startsWith('image/')) {
        input.value = '';
        resetThumbnailPreview();
        setThumbnailError('Vui lòng chọn một tệp hình ảnh.');
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        input.value = '';
        resetThumbnailPreview();
        setThumbnailError('Ảnh bìa vượt quá giới hạn 5MB. Vui lòng chọn ảnh nhỏ hơn.');
        return;
    }

    setThumbnailError('');

    const reader = new FileReader();

    reader.onload = function(e) {
        document.getElementById('thumbPreviewImg').src = e.target.result;
        document.getElementById('thumbPreviewWrapper').style.display = 'flex';
        document.getElementById('thumbDefaultState').style.display = 'none';
        setThumbnailSourceNote(true);
    }

    reader.readAsDataURL(file);
}

function setThumbnailSourceNote(usesCourseUpload) {
    const note = document.getElementById('thumbnailSourceNote');

    if (!note) return;

    note.classList.toggle('is-course-upload', usesCourseUpload);
    note.innerHTML = usesCourseUpload
        ? '<i class="fa fa-check-circle" aria-hidden="true"></i> Đang dùng ảnh khóa học tự tải lên.'
        : '<i class="fa fa-info-circle" aria-hidden="true"></i> Chưa chọn ảnh; khi lưu sẽ dùng ảnh của chương trình đầu tiên.';
}

function setCourseFieldError(control, errorElement, message) {
    if (control) {
        control.classList.toggle('is-invalid', Boolean(message));
        control.setAttribute('aria-invalid', message ? 'true' : 'false');

        if (control.tagName === 'SELECT') {
            const picker = control.closest('.center-form-select, .center-ss');
            picker?.classList.toggle('has-error', Boolean(message));
            const button = picker?.querySelector('.center-form-select__button, .center-ss__button');
            if (message && errorElement?.id) button?.setAttribute('aria-describedby', errorElement.id);
            else button?.removeAttribute('aria-describedby');
        }
    }

    if (!errorElement) return;

    errorElement.replaceChildren();
    errorElement.classList.toggle('is-visible', Boolean(message));

    if (message) {
        const icon = document.createElement('i');
        icon.className = 'fa fa-info-circle';
        icon.setAttribute('aria-hidden', 'true');
        errorElement.append(icon, document.createTextNode(message));
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('thumbDropZone');
    const fileInput = document.getElementById('thumbnailInput');

    if (!dropZone || !fileInput) return;

    dropZone.addEventListener('click', function(event) {
        if (event.target === fileInput || event.target.closest('button')) return;
        fileInput.click();
    });

    dropZone.addEventListener('keydown', function(event) {
        if (event.target !== dropZone || !['Enter', ' '].includes(event.key)) return;
        event.preventDefault();
        fileInput.click();
    });

    ['dragenter', 'dragover'].forEach(function(eventName) {
        dropZone.addEventListener(eventName, function(event) {
            event.preventDefault();
            event.stopPropagation();
            dropZone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'dragend'].forEach(function(eventName) {
        dropZone.addEventListener(eventName, function(event) {
            event.preventDefault();
            dropZone.classList.remove('is-dragover');
        });
    });

    dropZone.addEventListener('drop', function(event) {
        event.preventDefault();
        event.stopPropagation();
        dropZone.classList.remove('is-dragover');

        const file = event.dataTransfer?.files?.[0];

        if (!file) return;

        const transfer = new DataTransfer();
        transfer.items.add(file);
        fileInput.files = transfer.files;
        handleThumbnailSelect(fileInput);
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('program-select');
    const addButton = document.getElementById('program-add-button');
    const container = document.getElementById('selected-programs');
    const hiddenInputs = document.getElementById('hidden-inputs');
    const listHint = document.querySelector('.kh-program-list-hint');

    const syncProgramOrder = () => {
        container.querySelectorAll('.selected-prog-card').forEach((card, index) => {
            const programId = card.dataset.programId;
            const order = card.querySelector('.kh-program-order');
            const hiddenInput = document.getElementById('input-prog-' + programId);

            if (order) order.textContent = String(index + 1);
            if (hiddenInput) hiddenInputs.appendChild(hiddenInput);
        });
    };

    const addSelectedProgram = () => {
        const value = select.value;

        if (!value) return;

        const selectedOption = select.options[select.selectedIndex];
        const text = selectedOption?.text || '';

        if (document.getElementById('prog-' + value)) return;

        const tag = document.createElement('div');
        tag.id = 'prog-' + value;
        tag.className = 'selected-prog-card';
        tag.dataset.programId = value;
        tag.innerHTML = `
            <button type="button" class="kh-program-drag-handle" draggable="true" aria-label="Kéo để sắp xếp chương trình">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
            <div class="kh-program-name"></div>
            <div class="kh-program-date">
                <label style="font-size:11px; color:#64748b; margin-bottom:4px; display:block; font-weight:600; text-transform:none;">Bắt đầu</label>
                <div class="center-form-date">
                    <input id="program-start-visible-${value}" type="text" class="center-form-date-visible" placeholder="dd/mm/yyyy" required aria-label="Ngày bắt đầu chương trình" aria-describedby="program-start-error-${value}">
                    <input id="program-start-${value}" type="hidden" name="program_start[${value}]" class="prog-start" data-id="${value}" data-center-form-date-input>
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                </div>
                <small id="program-start-error-${value}" class="kh-field-error prog-start-error"><i class="fa fa-info-circle" aria-hidden="true"></i></small>
            </div>
            <div class="kh-program-date">
                <label style="font-size:11px; color:#64748b; margin-bottom:4px; display:block; font-weight:600; text-transform:none;">Kết thúc</label>
                <div class="center-form-date">
                    <input id="program-end-visible-${value}" type="text" class="center-form-date-visible" placeholder="dd/mm/yyyy" required aria-label="Ngày kết thúc chương trình" aria-describedby="program-end-error-${value}">
                    <input id="program-end-${value}" type="hidden" name="program_end[${value}]" class="prog-end" data-id="${value}" data-center-form-date-input>
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                </div>
                <small id="program-end-error-${value}" class="kh-field-error prog-end-error"><i class="fa fa-info-circle" aria-hidden="true"></i></small>
            </div>
            <span class="kh-program-order" aria-label="Thứ tự"></span>
            <button type="button" class="kh-program-remove" aria-label="Xóa chương trình" onclick="removeProgram('${value}')">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        `;
        tag.querySelector('.kh-program-name').textContent = text;
        container.querySelector('.kh-program-empty')?.remove();
        container.appendChild(tag);
        if (listHint) listHint.style.display = 'flex';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'program_id[]';
        input.value = value;
        input.id = 'input-prog-' + value;
        hiddenInputs.appendChild(input);

        if (selectedOption) selectedOption.disabled = true;
        select.value = '';
        select.required = false;
        setCourseFieldError(select, document.getElementById('course-program-error'), '');
        window.CenterSearchableSelect?.sync(select);
        syncProgramOrder();
        updateProgramDateBounds();
    };

    addButton?.addEventListener('click', addSelectedProgram);

    let draggedProgramCard = null;

    container.addEventListener('dragstart', function(event) {
        const handle = event.target.closest('.kh-program-drag-handle');

        if (!handle) {
            event.preventDefault();
            return;
        }

        draggedProgramCard = handle.closest('.selected-prog-card');
        draggedProgramCard?.classList.add('is-dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', draggedProgramCard?.dataset.programId || '');
    });

    container.addEventListener('dragover', function(event) {
        if (!draggedProgramCard) return;

        event.preventDefault();
        const target = event.target.closest('.selected-prog-card');

        if (!target || target === draggedProgramCard) return;

        const bounds = target.getBoundingClientRect();
        const insertAfter = event.clientY > bounds.top + bounds.height / 2;
        container.insertBefore(draggedProgramCard, insertAfter ? target.nextSibling : target);
    });

    container.addEventListener('dragend', function() {
        draggedProgramCard?.classList.remove('is-dragging');
        draggedProgramCard = null;
        syncProgramOrder();
    });

    const form = document.querySelector('.kh-form form');

    const updateProgramDateBounds = () => {
        const courseStart = document.querySelector('input[name="ngay_bat_dau"]')?.value || '';
        const courseEnd = document.querySelector('input[name="ngay_ket_thuc"]')?.value || '';

        document.querySelectorAll('.prog-start').forEach(function(startInput) {
            window.CenterFormDate?.setBounds(startInput, courseStart, courseEnd);
        });
        document.querySelectorAll('.prog-end').forEach(function(endInput) {
            const startInput = document.querySelector('.prog-start[data-id="' + endInput.dataset.id + '"]');
            window.CenterFormDate?.setBounds(endInput, startInput?.value || courseStart, courseEnd);
        });
    };

    form?.addEventListener('change', function(event) {
        if (event.target.matches('input[name="ngay_bat_dau"], input[name="ngay_ket_thuc"], .prog-start')) {
            updateProgramDateBounds();
        }

        if (event.target.matches('#program-select') && hiddenInputs.children.length > 0) {
            setCourseFieldError(select, document.getElementById('course-program-error'), '');
        }

        if (event.target.matches('.prog-start, .prog-end')) {
            const dateType = event.target.classList.contains('prog-start') ? 'start' : 'end';
            const visibleInput = document.getElementById(`program-${dateType}-visible-${event.target.dataset.id}`);
            const error = event.target.closest('.kh-program-date')?.querySelector(`.prog-${dateType}-error`);

            if (event.target.value) setCourseFieldError(visibleInput, error, '');
        }
    });

    updateProgramDateBounds();
    
    if (form) {
        let validationAttempted = false;

        form.addEventListener('input', function(event) {
            if (validationAttempted && event.target.matches('#course-name')) {
                const hasName = Boolean(event.target.value.trim());
                setCourseFieldError(event.target, document.getElementById('course-name-error'), hasName ? '' : 'Vui lòng nhập tên khóa học.');
            }
        });

        form.addEventListener('submit', function(e) {
            validationAttempted = true;
            const courseStart = document.querySelector('input[name="ngay_bat_dau"]')?.value;
            const courseEnd = document.querySelector('input[name="ngay_ket_thuc"]')?.value;
            let firstInvalid = null;
            const validateField = (control, errorElement, message) => {
                setCourseFieldError(control, errorElement, message);
                if (message && !firstInvalid) firstInvalid = control;
            };

            const courseName = document.getElementById('course-name');
            validateField(courseName, document.getElementById('course-name-error'), courseName.value.trim() ? '' : 'Vui lòng nhập tên khóa học.');

            const hasProgram = hiddenInputs.children.length > 0;
            validateField(select, document.getElementById('course-program-error'), hasProgram ? '' : 'Vui lòng chọn ít nhất một chương trình.');

            const progStarts = document.querySelectorAll('.prog-start');
            const progEnds = document.querySelectorAll('.prog-end');
            
            for (let i = 0; i < progStarts.length; i++) {
                const start = progStarts[i].value;
                const end = progEnds[i].value;
                const programCard = progStarts[i].closest('div[id^="prog-"]');
                const startVisible = document.getElementById(`program-start-visible-${progStarts[i].dataset.id}`);
                const endVisible = document.getElementById(`program-end-visible-${progEnds[i].dataset.id}`);
                const startError = programCard.querySelector('.prog-start-error');
                const endError = programCard.querySelector('.prog-end-error');
                let startMessage = start ? '' : 'Vui lòng chọn ngày bắt đầu chương trình.';
                let endMessage = end ? '' : 'Vui lòng chọn ngày kết thúc chương trình.';

                if (courseStart && start && start < courseStart) {
                    startMessage = 'Ngày bắt đầu chương trình không được trước ngày bắt đầu khóa học.';
                }

                if (start && end && end <= start) {
                    endMessage = 'Ngày kết thúc phải sau ngày bắt đầu chương trình.';
                }

                if (courseEnd && end && end > courseEnd) {
                    endMessage = 'Ngày kết thúc chương trình không được sau ngày kết thúc khóa học.';
                }

                validateField(startVisible, startError, startMessage);
                validateField(endVisible, endError, endMessage);
            }

            validateField(document.getElementById('ma_khoa_hoc_input'), document.getElementById('course-code-error'), window.isMaValid ? '' : 'Mã khóa học đã tồn tại.');

            if (firstInvalid) {
                e.preventDefault();
                const focusTarget = firstInvalid.tagName === 'SELECT'
                    ? firstInvalid.closest('.center-form-select, .center-ss')?.querySelector('.center-form-select__button, .center-ss__button')
                    : firstInvalid;
                focusTarget?.focus();
                return;
            }

        });
    }
});

function removeProgram(id) {
    const tagMsg = document.getElementById('prog-' + id);
    const hiddenMsg = document.getElementById('input-prog-' + id);
    
    if(tagMsg) tagMsg.remove();
    
    if(hiddenMsg) hiddenMsg.remove();
    
    const option = document.querySelector("#program-select option[value='" + id + "']");
    
    if (option) option.disabled = false;

    const programSelect = document.getElementById('program-select');

    if (programSelect) {
        window.CenterSearchableSelect?.sync(programSelect);
        programSelect.required = document.getElementById('hidden-inputs').children.length === 0;
    }

    const programContainer = document.getElementById('selected-programs');

    if (programContainer && programContainer.querySelectorAll('.selected-prog-card').length === 0) {
        const listHint = document.querySelector('.kh-program-list-hint');
        if (listHint) listHint.style.display = 'none';
    }

    programContainer?.querySelectorAll('.selected-prog-card').forEach((card, index) => {
        const order = card.querySelector('.kh-program-order');
        if (order) order.textContent = String(index + 1);
    });
}

window.isMaValid = true;
document.addEventListener('DOMContentLoaded', function() {
    const maInput = document.getElementById('ma_khoa_hoc_input');
    const maError = document.getElementById('ma_khoa_hoc_error');
    let checkTimeout = null;

    if (maInput) {
        maInput.addEventListener('input', function() {
            const val = this.value.trim();
            maInput.style.borderColor = '#e2e8f0';
            maError.style.display = 'none';
            window.isMaValid = true;
            
            clearTimeout(checkTimeout);

            if (!val) return;
            
            checkTimeout = setTimeout(() => {
                fetch('/admincp/center/khoa-hoc/check-ma-khoa', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ ma: val })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.exists) {
                        maInput.style.borderColor = '#ef4444';
                        maError.style.display = 'block';
                        window.isMaValid = false;
                    }
                });
            }, 500);
        });
    }
});
</script>

@endsection
