@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link rel="stylesheet" href="{{ asset('css/center-course-form.css') }}">
<style>
    .kh-form{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:28px;width:100%;box-shadow:0 8px 24px rgba(15,23,42,.06)}
    .kh-form label{font-weight:700;color:#475569;font-size:12px;margin-bottom:6px;display:block;text-transform:none;letter-spacing:0}
    
    .kh-form .form-control{height:42px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;color:#0f172a;transition:border-color .2s,box-shadow .2s,background-color .2s;box-sizing:border-box;background:#f8fbff;box-shadow:none;font-family:Inter,system-ui,sans-serif}
    .kh-form .center-form-select__button,.kh-form .center-ss__button,.kh-form .center-form-date input.center-form-date-visible{height:42px;border-radius:10px!important;border:1px solid #cbd5e1!important;background:#f8fbff!important;color:#334155;font-size:13px;font-weight:600;box-shadow:none!important;font-family:Inter,system-ui,sans-serif}
    .kh-form .center-form-date input.center-form-date-visible{padding:0 38px 0 12px;line-height:42px}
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
    .kh-form select.form-control{border:1px solid #cbd5e1!important;background:#f8fbff!important;color:#334155}
    .kh-form textarea.form-control{height:96px;min-height:96px;padding:10px 12px;resize:vertical;line-height:1.5}
    .kh-form input[readonly].form-control{background:#f8fafc;color:#64748b}
    
    .kh-form .row{margin-bottom:20px}
    .kh-thumbnail-section{margin-bottom:20px;padding:18px 20px;border:1px solid #eef2f7;border-radius:12px;background:#f8fafc}
    .kh-thumbnail-title{display:flex;align-items:center;gap:8px;margin:0 0 14px;color:#64748b;font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:.5px}
    .kh-thumbnail-title i{color:#94a3b8}
    .kh-thumbnail-note{display:block;margin:-7px 0 12px;color:#64748b;font-size:12px;font-weight:600;line-height:1.45}
    .kh-thumbnail-note.is-course-upload{color:#0369a1}
    .kh-thumbnail-dropzone{min-height:96px;height:auto;margin:0;border-radius:12px;background:#f8fafc}
    .kh-upload-area{border:2px dashed #cbd5e1;padding:14px 16px;display:flex;align-items:center;justify-content:space-between;transition:border-color .2s,background-color .2s}
    .kh-upload-area:hover{border-color:#94a3b8;background:#f1f5f9}
    .kh-thumbnail-copy{min-width:0}
    .kh-thumbnail-copy-title{color:#475569;font-size:13px;font-weight:600;line-height:1.4}
    .kh-thumbnail-copy-hint{color:#94a3b8;font-size:11px;line-height:1.45;overflow-wrap:anywhere}
    .kh-thumbnail-icon{flex:0 0 auto;margin-top:2px;color:#0284c7;font-size:24px}
    .kh-video-area{height:96px;box-sizing:border-box;border:1px solid #dbe4f0;border-radius:12px;padding:14px 16px;display:flex;flex-direction:column;justify-content:center}
    .kh-video-area .form-control{height:38px!important}

    .selected-prog-card {
        background:#fff;
        color: #1e293b;
        padding:10px 12px;
        border-radius:10px;
        font-size:13px;
        display: grid;
        grid-template-columns:28px minmax(160px,1.4fr) minmax(132px,1fr) minmax(132px,1fr) 30px 30px;
        align-items:start;
        gap:10px;
        font-weight: 600;
        border:1px solid #e2e8f0;
        width: 100%;
        box-sizing: border-box;
        margin-top:0;
        transition:background .15s ease,opacity .15s ease;
    }
    .selected-prog-card+.selected-prog-card{margin-top:8px}
    .selected-prog-card.is-dragging{opacity:.55;background:#eff6ff}
    .kh-program-date{display:flex;min-width:0;flex-direction:column;align-self:start}
    .kh-program-date>label{height:18px;min-height:18px;margin:0 0 3px!important;font-size:12px!important;line-height:18px;text-transform:none!important;letter-spacing:0!important}
    .kh-program-date input.form-control{height:42px!important;padding:0 34px 0 12px!important;font-size:13px!important;line-height:42px!important}
    .kh-program-name{min-width:0;align-self:center;font-weight:700;line-height:1.4;color:var(--primary-dark,#172554);overflow-wrap:anywhere}
    .kh-program-drag-handle{display:inline-flex;align-items:center;justify-content:center;align-self:center;width:24px;height:24px;padding:0;border:0;border-radius:6px;background:transparent;color:#94a3b8;cursor:grab}
    .kh-program-order{display:inline-flex;align-items:center;justify-content:center;align-self:start;width:30px;height:42px;margin-top:21px;border-radius:8px;background:#f1f5f9;color:#475569;font-size:11px;font-weight:800;box-sizing:border-box}
    .kh-program-remove{display:inline-flex;align-items:center;justify-content:center;align-self:start;width:30px;height:42px;margin-top:21px;padding:0;border:1px solid #e2e8f0;border-radius:8px;background:#fff;color:#94a3b8;cursor:pointer}
    .kh-program-remove:hover{border-color:#fecdd3;background:#fff1f2;color:#e11d48}
    .kh-program-list-hint{display:none;align-items:center;gap:6px;margin:2px 0 8px;color:#94a3b8;font-size:12px;line-height:1.4}
    .kh-program-list{max-height:320px;overflow-y:auto;padding:0;border:0;background:transparent}
    .kh-program-picker-row{display:flex;align-items:stretch;gap:8px;margin-bottom:10px}
    .kh-program-picker-row .center-form-select,.kh-program-picker-row .center-ss{flex:1 1 auto;min-width:0}
    .kh-program-add{flex:0 0 auto;min-height:42px;padding:0 16px;border:1px solid var(--primary-color,#1E3A8A);border-radius:10px;background:var(--primary-color,#1E3A8A);color:#fff;font-size:13px;font-weight:700;white-space:nowrap;cursor:pointer}
    .kh-program-add:hover{background:var(--primary-dark,#172554);border-color:var(--primary-dark,#172554)}
    .kh-field-error{display:none;align-items:center;gap:5px;margin-top:5px;color:#ef4444;font-size:12px;line-height:1.4}
    .kh-field-error.is-visible{display:flex}
    .kh-form .form-control.is-invalid{border-color:#ef4444!important;background:#fff8f8!important}
    
    .btn-submit { height:42px; display:inline-flex; align-items:center; gap:8px; padding:0 24px; border-radius:6px; font-size:13px; font-weight:800; border:none; cursor:pointer; transition:all .15s; background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A)); color:#fff; box-shadow:0 4px 12px rgba(var(--primary-rgb,30, 58, 138),.25); }
    .btn-submit:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(var(--primary-rgb,30, 58, 138),.35); color:#fff; }
    
    .btn-cancel { height:42px; display:inline-flex; align-items:center; gap:8px; padding:0 24px; border-radius:6px; font-size:13px; font-weight:800; border:1px solid #cbd5e1; cursor:pointer; transition:all .15s; background:#f1f5f9; color:#475569; text-decoration:none !important; }
    .btn-cancel:hover { background:#e2e8f0; color:#1e293b; transform:translateY(-1px); }
    .kh-form .kh-form-actions{margin-top:24px;display:flex;gap:12px;align-items:center}

    @media (max-width: 768px) {
        .kh-form { padding: 16px !important; border-radius: 12px; }
        .selected-prog-card{grid-template-columns:24px minmax(0,1fr) 30px 30px;gap:8px;padding:10px!important}
        .selected-prog-card .kh-program-name{grid-column:2}
        .selected-prog-card .kh-program-date{grid-column:2 / -1}
        .selected-prog-card .kh-program-order{grid-column:3;grid-row:1;height:42px;margin-top:21px}
        .selected-prog-card .kh-program-remove{grid-column:4;grid-row:1;height:42px;margin-top:21px}
        .kh-program-picker-row{gap:6px}
        .kh-program-add{padding:0 12px}
    }
</style>

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        title="Chỉnh sửa khóa học"
        :description="$course->ten"
        icon="fa-pencil"
        action-url="/admincp/center/khoa-hoc"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    <div class="kh-form">
        <form method="POST" action="/admincp/center/khoa-hoc/{{ $course->id }}/sua" enctype="multipart/form-data">
            {{ csrf_field() }}

            <div class="row">
                <div class="col-md-4">
                    <label>Mã khóa học</label>
                    <input type="text" name="ma_khoa_hoc" class="form-control" value="{{ $course->ma_khoa_hoc }}" readonly style="background:#f8fafc;color:#64748b;font-weight:600;">
                </div>
                <div class="col-md-8">
                    <label>Tên khóa học *</label>
                    <input type="text" name="ten" class="form-control" required value="{{ $course->ten }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Chương trình đào tạo *</label>
                    @php
                        $selectedProgsJson = $course->program_id ?? '[]';
                        $selectedProgs = json_decode($selectedProgsJson, true);
                        if (!is_array($selectedProgs)) {
                            $selectedProgs = $course->program_id ? [['id' => $course->program_id]] : [];
                        }
                        $editProgramOptions = $programs->map(static function ($program) use ($selectedProgs) {
                            $isSelected = collect($selectedProgs)->contains(static function ($selected) use ($program) {
                                return (is_array($selected) ? ($selected['id'] ?? '') : $selected) == $program->id;
                            });
                            return [
                                'value' => (string)$program->id,
                                'label' => (string)$program->ten,
                                'title' => (string)$program->ten,
                                'keywords' => (string)$program->ten,
                                'attributes' => $isSelected ? ['disabled' => 'disabled'] : [],
                            ];
                        })->all();
                    @endphp
                    <div class="kh-program-picker-row">
                        <x-center.searchable-select id="program-select" name="program_select" :options="$editProgramOptions" placeholder="-- Chọn chương trình --" search-placeholder="Tìm chương trình đào tạo..." :required="empty($selectedProgs)" />
                        <button type="button" id="program-add-button" class="kh-program-add"><i class="fa fa-plus" aria-hidden="true"></i> Thêm</button>
                    </div>
                    
                    <div class="kh-program-list-hint"><i class="fa fa-arrows" aria-hidden="true"></i><span>Kéo để sắp xếp thứ tự chương trình đã thêm</span></div>
                    <div id="selected-programs" class="kh-program-list">
                        @foreach($selectedProgs as $progObj)
                            @php
                                $pid = is_array($progObj) ? ($progObj['id'] ?? '') : $progObj;
                                $pstart = is_array($progObj) ? ($progObj['start_date'] ?? '') : '';
                                $pend = is_array($progObj) ? ($progObj['end_date'] ?? '') : '';
                                $pten = collect($programs)->firstWhere('id', $pid)->ten ?? 'Không rõ';
                            @endphp
                            @if($pid)
                                <div id="prog-{{ $pid }}" class="selected-prog-card" data-program-id="{{ $pid }}">
                                    <button type="button" class="kh-program-drag-handle" draggable="true" aria-label="Kéo để sắp xếp chương trình"><i class="fa fa-bars" aria-hidden="true"></i></button>
                                    <div class="kh-program-name">{{ $pten }}</div>
                                    <div class="kh-program-date">
                                        <label>Bắt đầu</label>
                                        <input type="date" name="program_start[{{ $pid }}]" class="form-control prog-start" data-id="{{ $pid }}" value="{{ $pstart }}" onchange="document.querySelector('input[name=\'program_end[{{ $pid }}]\']').min = this.value;" required>
                                    </div>
                                    <div class="kh-program-date">
                                        <label>Kết thúc</label>
                                        <input type="date" name="program_end[{{ $pid }}]" class="form-control prog-end" data-id="{{ $pid }}" value="{{ $pend }}" required>
                                    </div>
                                    <span class="kh-program-order" aria-label="Thứ tự">{{ $loop->iteration }}</span>
                                    <button type="button" class="kh-program-remove" aria-label="Xóa chương trình" onclick="removeProgram('{{ $pid }}')"><i class="fa fa-times" aria-hidden="true"></i></button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    
                    <div id="hidden-inputs">
                        @foreach($selectedProgs as $progObj)
                            @php $pid = is_array($progObj) ? ($progObj['id'] ?? '') : $progObj; @endphp
                            @if($pid)
                                <input type="hidden" name="program_id[]" value="{{ $pid }}" id="input-prog-{{ $pid }}">
                            @endif
                        @endforeach
                    </div>
                    <small class="kh-field-hint" style="display:block;margin-top:7px;color:#94a3b8;font-size:11px;line-height:1.5;">Khóa học có thể liên kết với nhiều chương trình đào tạo.</small>
                </div>
            </div>

            @if(isset($categories) && $categories->isNotEmpty())
                <div class="row">
                    <div class="col-md-12">
                        <label>Danh mục khóa học</label>
                        @php
                            $editCategoryOptions = $categories->map(static fn ($category) => [
                                'value' => (string)$category->id,
                                'label' => (string)$category->ten,
                                'title' => (string)$category->ten,
                                'keywords' => (string)$category->ten,
                            ])->all();
                        @endphp
                        <x-center.searchable-select id="course-category-select" name="category_id" :options="$editCategoryOptions" :selected="(string)($course->category_id ?? '')" placeholder="-- Không phân loại --" search-placeholder="Tìm danh mục..." />
                    </div>
                </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <label>Ngày bắt đầu</label>
                    <x-center.form-date id="course-start-date" name="ngay_bat_dau" label="Ngày bắt đầu" :value="$course->ngay_bat_dau" />
                </div>
                <div class="col-md-4">
                    <label>Ngày kết thúc</label>
                    <x-center.form-date id="course-end-date" name="ngay_ket_thuc" label="Ngày kết thúc" :value="$course->ngay_ket_thuc" :min="$course->ngay_bat_dau" />
                </div>
                <div class="col-md-4">
                    <label>Học phí (VNĐ)</label>
                    <input type="number" name="hoc_phi" class="form-control" value="{{ $course->hoc_phi ?? 0 }}">
                </div>
            </div>

            <!-- Upload Thumbnail & Video Preview -->
            @php
                $currentThumb = $course->thumbnail ?? $course->thumbnail_url ?? null;
                $currentVideo = $course->video_intro ?? $course->video_intro_url ?? null;
                $thumbnailSource = $course->thumbnail_source ?? 'none';
            @endphp
            <div class="kh-thumbnail-section">
                <div class="kh-thumbnail-title"><i class="fa fa-picture-o" aria-hidden="true"></i> Ảnh bìa khóa học (Thumbnail)</div>
                <small class="kh-thumbnail-note{{ 'course' === $thumbnailSource ? ' is-course-upload' : '' }}" id="thumbnailSourceNote">
                    @if('course' === $thumbnailSource)
                        <i class="fa fa-check-circle" aria-hidden="true"></i> Đang dùng ảnh khóa học tự tải lên.
                    @elseif('program' === $thumbnailSource)
                        <i class="fa fa-link" aria-hidden="true"></i> Đang dùng ảnh của chương trình đầu tiên.
                    @else
                        <i class="fa fa-info-circle" aria-hidden="true"></i> Chưa có ảnh; khi lưu sẽ dùng ảnh của chương trình đầu tiên.
                    @endif
                </small>
                <div class="kh-field-media kh-upload-area kh-thumbnail-dropzone" id="thumbDropZone">
                    <input type="file" name="thumbnail" id="thumbnailInput" accept="image/*" class="form-control" style="display:none;" onchange="handleThumbnailSelect(this)">
                    <div id="thumbPreviewWrapper" style="display:{{ !empty($currentThumb) ? 'flex' : 'none' }};align-items:center;gap:12px">
                        <img id="thumbPreviewImg" src="{{ !empty($currentThumb) ? asset($currentThumb) : '' }}" style="max-height:70px;max-width:120px;border-radius:6px;border:1px solid #e2e8f0;object-fit:cover">
                    </div>
                    <div id="thumbDefaultState" style="display:{{ !empty($currentThumb) ? 'none' : 'flex' }};align-items:center;gap:10px">
                        <i class="fa fa-cloud-upload kh-thumbnail-icon" aria-hidden="true"></i>
                        <div class="kh-thumbnail-copy">
                            <div class="kh-thumbnail-copy-title">Tải lên ảnh bìa khóa học (Thumbnail)</div>
                            <div class="kh-thumbnail-copy-hint">PNG, JPG, WEBP (Tối đa 5MB).</div>
                        </div>
                    </div>
                    <button type="button" class="btn-cancel" style="height:38px;padding:0 14px;white-space:nowrap;margin-left:10px" onclick="document.getElementById('thumbnailInput').click();">
                        <i class="fa fa-folder-open" aria-hidden="true"></i> {{ !empty($currentThumb) ? 'Đổi ảnh' : 'Chọn ảnh' }}
                    </button>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Video giới thiệu khóa học (URL)</label>
                    <div class="kh-field-media kh-video-area">
                        <input type="text" name="video_intro_url" class="form-control" value="{{ $currentVideo }}" placeholder="Nhập URL Video (YouTube, Vimeo, MP4 link...)" style="height:38px!important;font-size:13px">
                        <small class="kh-field-hint" style="display:block;margin-top:7px;color:#94a3b8;font-size:11px;line-height:1.5"><i class="fa fa-info-circle" aria-hidden="true"></i> Đường dẫn video giới thiệu (YouTube, Vimeo, MP4...)</small>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <label>Mô tả</label>
                    <textarea name="mo_ta" class="form-control" rows="4">{{ $course->mo_ta }}</textarea>
                </div>
            </div>

            <div class="kh-form-actions">
                <button class="kh-action-button kh-action-button--primary" type="submit"><i class="fa fa-save" aria-hidden="true"></i> Cập nhật</button>
                <a class="kh-action-button kh-action-button--secondary" href="/admincp/center/khoa-hoc/{{ $course->id }}">Hủy</a>
            </div>
        </form>
    </div>
</div>

<script>
function handleThumbnailSelect(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            document.getElementById('thumbPreviewImg').src = e.target.result;
            document.getElementById('thumbPreviewWrapper').style.display = 'flex';
            document.getElementById('thumbDefaultState').style.display = 'none';
            const note = document.getElementById('thumbnailSourceNote');

            if (note) {
                note.classList.add('is-course-upload');
                note.innerHTML = '<i class="fa fa-check-circle" aria-hidden="true"></i> Đang dùng ảnh khóa học tự tải lên.';
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('program-select');
    const addButton = document.getElementById('program-add-button');
    const container = document.getElementById('selected-programs');
    const hiddenInputs = document.getElementById('hidden-inputs');
    const listHint = document.querySelector('.kh-program-list-hint');
    if (listHint && container.querySelector('.selected-prog-card')) listHint.style.display = 'flex';
    let draggedCard = null;

    container.addEventListener('dragstart', function(event) {
        if (!event.target.closest('.kh-program-drag-handle')) return;
        draggedCard = event.target.closest('.selected-prog-card');
        draggedCard?.classList.add('is-dragging');
        event.dataTransfer.effectAllowed = 'move';
    });
    container.addEventListener('dragover', function(event) {
        if (!draggedCard) return;
        event.preventDefault();
        const target = event.target.closest('.selected-prog-card');
        if (!target || target === draggedCard) return;
        const bounds = target.getBoundingClientRect();
        container.insertBefore(draggedCard, event.clientY < bounds.top + bounds.height / 2 ? target : target.nextSibling);
    });
    container.addEventListener('dragend', function() {
        draggedCard?.classList.remove('is-dragging');
        draggedCard = null;
        syncSelectedProgramOrder();
    });

    const addSelectedProgram = function() {
        const value = select.value;

        if (!value) return;
        
        const text = select.options[select.selectedIndex].text;
        
        if (document.getElementById('prog-' + value)) {
            select.value = '';
            window.CenterSearchableSelect?.sync(select);

            return;
        }
        
        const tag = document.createElement('div');
        tag.id = 'prog-' + value;
        tag.className = 'selected-prog-card';
        tag.dataset.programId = value;
        tag.innerHTML = `
            <button type="button" class="kh-program-drag-handle" draggable="true" aria-label="Kéo để sắp xếp chương trình"><i class="fa fa-bars" aria-hidden="true"></i></button>
            <div class="kh-program-name"></div>
            <div class="kh-program-date">
                <label>Bắt đầu</label>
                <input type="date" name="program_start[${value}]" class="form-control prog-start" data-id="${value}" onchange="document.querySelector('input[name=\\'program_end[${value}]\\']').min = this.value;" required>
            </div>
            <div class="kh-program-date">
                <label>Kết thúc</label>
                <input type="date" name="program_end[${value}]" class="form-control prog-end" data-id="${value}" required>
            </div>
            <span class="kh-program-order" aria-label="Thứ tự"></span>
            <button type="button" class="kh-program-remove" aria-label="Xóa chương trình" onclick="removeProgram('${value}')"><i class="fa fa-times" aria-hidden="true"></i></button>
        `;
        tag.querySelector('.kh-program-name').textContent = text;
        container.appendChild(tag);
        tag.querySelector('.kh-program-order').textContent = String(container.querySelectorAll('.selected-prog-card').length);
        if (listHint) listHint.style.display = 'flex';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'program_id[]';
        input.value = value;
        input.id = 'input-prog-' + value;
        hiddenInputs.appendChild(input);
        syncSelectedProgramOrder();
        
        select.options[select.selectedIndex].disabled = true;
        select.value = '';
        select.required = false;
        window.CenterSearchableSelect?.sync(select);
    };
    addButton?.addEventListener('click', addSelectedProgram);

    const form = document.querySelector('.kh-form form');
    if (form) {
        form.addEventListener('change', function(event) {
            if (event.target.matches('input[name="ngay_bat_dau"]')) {
                const courseEndInput = document.querySelector('input[name="ngay_ket_thuc"]');
                window.CenterFormDate?.setBounds(courseEndInput, event.target.value, '');
            }
        });

        form.addEventListener('submit', function(e) {
            const courseStart = document.querySelector('input[name="ngay_bat_dau"]')?.value;
            const courseEnd = document.querySelector('input[name="ngay_ket_thuc"]')?.value;
            let isValid = true;

            const progStarts = document.querySelectorAll('.prog-start');
            const progEnds = document.querySelectorAll('.prog-end');
            
            for (let i = 0; i < progStarts.length; i++) {
                const start = progStarts[i].value;
                const end = progEnds[i].value;
                const progName = progStarts[i].closest('div[id^="prog-"]').querySelector('div').innerText;
                
                if (courseStart && start && start < courseStart) {
                    showErrorModal('Chương trình "<b>' + progName + '</b>" có ngày bắt đầu (<b>' + start + '</b>) nhỏ hơn ngày bắt đầu khóa học (<b>' + courseStart + '</b>).');
                    isValid = false;

                    break;
                }

                if (start && end && end <= start) {
                    showErrorModal('Chương trình "<b>' + progName + '</b>" có ngày kết thúc phải lớn hơn ngày bắt đầu chương trình.');
                    isValid = false;

                    break;
                }

                if (courseEnd && end && end > courseEnd) {
                    showErrorModal('Chương trình "<b>' + progName + '</b>" có ngày kết thúc (<b>' + end + '</b>) lớn hơn ngày kết thúc khóa học (<b>' + courseEnd + '</b>).');
                    isValid = false;

                    break;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    }
});

function removeProgram(id) {
    const tagMsg = document.getElementById('prog-' + id);
    const hiddenMsg = document.getElementById('input-prog-' + id);
    
    if(tagMsg) tagMsg.remove();

    if(hiddenMsg) hiddenMsg.remove();
    syncSelectedProgramOrder();
    
    const option = document.querySelector("#program-select option[value='" + id + "']");
    
    if (option) option.disabled = false;
    
    if (document.getElementById('hidden-inputs').children.length === 0) {
        document.getElementById('program-select').setAttribute('required', 'required');
        const listHint = document.querySelector('.kh-program-list-hint');
        if (listHint) listHint.style.display = 'none';
    }
}

function syncSelectedProgramOrder() {
    const container = document.getElementById('selected-programs');
    const hiddenInputs = document.getElementById('hidden-inputs');
    container?.querySelectorAll('.selected-prog-card').forEach((card, index) => {
        const programId = card.dataset.programId || card.id.replace('prog-', '');
        const order = card.querySelector('.kh-program-order');
        const hiddenInput = document.getElementById('input-prog-' + programId);
        if (order) order.textContent = String(index + 1);
        if (hiddenInput) hiddenInputs.appendChild(hiddenInput);
    });
}
</script>

<div id="validationErrorModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s ease-in-out;">
    <div style="background: #ffffff; width: 90%; max-width: 480px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15), 0 10px 10px -5px rgba(0, 0, 0, 0.04); overflow: hidden; transform: translateY(-10px); transition: transform 0.2s ease-in-out;">
        <div style="background: #ef4444; padding: 16px 20px; color: #ffffff; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 15px;">
                <i class="fa fa-exclamation-triangle" style="font-size: 18px;"></i>
                <span>Cảnh báo thời gian chương trình</span>
            </div>
            <button type="button" onclick="closeErrorModal()" style="background: transparent; border: none; color: #ffffff; font-size: 22px; cursor: pointer; opacity: 0.8; line-height: 1; padding: 0 4px;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.8">&times;</button>
        </div>
        <div style="padding: 20px 24px; color: #334155; font-size: 14px; line-height: 1.6;" id="validationErrorModalMessage">
        </div>
        <div style="padding: 14px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; text-align: right;">
            <button type="button" onclick="closeErrorModal()" class="btn" style="background: #ef4444; color: #ffffff; border-radius: 8px; font-weight: 600; padding: 8px 20px; border: none; cursor: pointer; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.2);">
                Đã hiểu
            </button>
        </div>
    </div>
</div>

<script>
function showErrorModal(messageHtml) {
    const modal = document.getElementById('validationErrorModal');
    const msgEl = document.getElementById('validationErrorModalMessage');
    if (modal && msgEl) {
        msgEl.innerHTML = '<div style="display:flex;align-items:flex-start;gap:12px;"><i class="fa fa-times-circle" style="color:#ef4444;font-size:22px;margin-top:2px;flex-shrink:0;"></i><div>' + messageHtml + '</div></div>';
        modal.style.display = 'flex';
        setTimeout(function() {
            modal.style.opacity = '1';
            const card = modal.querySelector('div');
            if (card) card.style.transform = 'translateY(0)';
        }, 10);
    }
}

function closeErrorModal() {
    const modal = document.getElementById('validationErrorModal');
    if (modal) {
        modal.style.opacity = '0';
        const card = modal.querySelector('div');
        if (card) card.style.transform = 'translateY(-10px)';
        setTimeout(function() {
            modal.style.display = 'none';
        }, 200);
    }
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('validationErrorModal');
    if (modal && e.target === modal) {
        closeErrorModal();
    }
});
</script>
@endsection
