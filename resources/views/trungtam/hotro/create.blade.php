@extends(request()->routeIs('center.gv.support.*') || request()->is('gv/center/*') ? 'trungtam.center_gv_master' : (request()->routeIs('ad.center.support.*') || request()->is('admincp/*') || session('admin_email') || session('emailadmin') || session('emailtrungtam') ? 'trungtam.center_admin_master' : 'trungtam.center_sv_master'))

@section('title', 'Tạo Yêu Cầu Hỗ Trợ')

@section('content')
@php
    $isAdminForm = request()->routeIs('ad.center.support.*') || request()->is('admincp/*') || (bool) session('admin_email') || (bool) session('emailadmin') || (bool) session('emailtrungtam') || (bool) session('is_center_admin');
    $isTeacherForm = !$isAdminForm && (request()->routeIs('center.gv.support.*') || request()->is('gv/center/*'));

    if ($isAdminForm) {
        $backRoute = route('ad.center.support.index');
        $storeRoute = route('ad.center.support.store');
    } elseif ($isTeacherForm) {
        $backRoute = route('center.gv.support.index');
        $storeRoute = route('center.gv.support.store');
    } else {
        $backRoute = route('center.hv.support.index');
        $storeRoute = route('center.hv.support.store');
    }

    $categoryOptions = collect($categories)->map(fn ($label, $value) => [
        'value' => $value,
        'label' => $label,
    ])->values()->all();
    $priorityOptions = collect($priorities)->map(fn ($value) => [
        'value' => $value,
        'label' => $priorityLabels[$value] ?? ucfirst($value),
    ])->values()->all();
    $sourceOptions = collect($sourceChannels)->map(fn ($label, $value) => [
        'value' => $value,
        'label' => $label,
    ])->values()->all();
@endphp

<style>
    .ht-wrapper {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: #1e293b;
        max-width: 1000px;
        margin: 0 auto;
        padding-bottom: 40px;
        --ht-primary: var(--primary-color, #1E3A8A);
        --ht-primary-dark: var(--primary-dark, #172554);
        --ht-primary-light: rgba(var(--primary-rgb, 30, 58, 138), 0.08);
        --ht-primary-border: rgba(var(--primary-rgb, 30, 58, 138), 0.2);
        --ht-primary-rgb: var(--primary-rgb, 30, 58, 138);
    }

    .ht-card-header {
        background: linear-gradient(135deg, var(--ht-primary-dark) 0%, var(--ht-primary) 100%);
        border-radius: 16px;
        padding: 32px;
        color: #ffffff;
        margin-bottom: 24px;
        box-shadow: 0 8px 24px rgba(var(--ht-primary-rgb), 0.25);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }

    .ht-card-header::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -20px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ht-card-header h2 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 2;
    }

    .ht-card-header p {
        margin: 6px 0 0 0;
        color: rgba(255, 255, 255, 0.82);
        font-size: 14px;
        position: relative;
        z-index: 2;
    }

    .ht-btn-back {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .ht-btn-back:hover {
        background: rgba(255, 255, 255, 0.22);
        transform: translateY(-1px);
    }

    .ht-form-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 32px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .ht-form-group {
        margin-bottom: 24px;
    }

    .ht-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr));
        column-gap: 20px;
    }

    .ht-form-grid > * {
        min-width: 0;
    }

    .ht-description-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px 12px;
    }

    @media (max-width: 600px) {
        .ht-form-card {
            padding: 20px;
        }
    }

    .ht-label {
        font-weight: 600;
        font-size: 14px;
        color: #334155;
        margin-bottom: 8px;
        display: block;
    }

    .ht-label .required-star {
        color: #ef4444;
        margin-left: 4px;
    }

    .ht-input, .ht-select, .ht-textarea {
        width: 100%;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        padding: 12px 16px;
        font-size: 14px;
        color: #0f172a;
        background-color: #f8fafc;
        transition: all 0.2s ease;
        outline: none;
    }

    .ht-input:focus, .ht-select:focus, .ht-textarea:focus {
        border-color: var(--ht-primary);
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(var(--ht-primary-rgb), 0.12);
    }

    .ht-priority-options {
        display: flex;
        align-items: center;
        gap: 6px;
        width: 100%;
    }

    .ht-priority-item {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .ht-priority-item input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .ht-priority-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 9px 4px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        white-space: nowrap;
        text-align: center;
    }

    .ht-priority-item input[type="radio"]:checked + .ht-priority-label {
        border-color: var(--ht-primary);
        background: var(--ht-primary-light);
        color: var(--ht-primary-dark);
        box-shadow: 0 2px 6px rgba(var(--ht-primary-rgb), 0.15);
    }

    .ht-priority-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .dot-low { background-color: #10b981; }
    .dot-medium { background-color: #3b82f6; }
    .dot-high { background-color: #f59e0b; }
    .dot-urgent { background-color: #ef4444; }

    .ht-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 28px;
        text-align: center;
        background-color: #f8fafc;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ht-dropzone:hover, .ht-dropzone.dragover {
        border-color: var(--ht-primary);
        background-color: var(--ht-primary-light);
    }

    .ht-dropzone i {
        font-size: 36px;
        color: var(--ht-primary);
        margin-bottom: 10px;
    }

    .ht-dropzone p {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .ht-dropzone small {
        color: #64748b;
        font-size: 12px;
        margin-top: 4px;
        display: block;
    }

    .ht-file-preview-list {
        margin-top: 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .ht-file-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f1f5f9;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 13px;
    }

    .ht-file-info {
        display: flex;
        align-items: center;
        gap: 10px;
        overflow: hidden;
    }

    .ht-file-info span {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        font-weight: 500;
    }

    .ht-file-remove-btn {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #ef4444;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.2s ease;
    }

    .ht-file-remove-btn:hover {
        background: #ef4444;
        color: #ffffff;
        border-color: #ef4444;
    }

    .ht-btn-submit {
        background: linear-gradient(135deg, var(--ht-primary) 0%, var(--ht-primary-dark) 100%);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 14px 28px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 12px rgba(var(--ht-primary-rgb), 0.3);
        transition: all 0.2s ease;
    }

    .ht-btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(var(--ht-primary-rgb), 0.4);
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 13px;
        margin-top: 6px;
        font-weight: 500;
    }
</style>

<div class="ht-wrapper">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible" style="border-radius: 12px; margin-bottom: 20px;">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <x-center.page-header
        :title="$isAdminForm ? 'Tạo ticket hỗ trợ' : 'Gửi yêu cầu hỗ trợ'"
        :description="$isAdminForm
            ? 'Ghi nhận yêu cầu tiếp nhận từ học viên hoặc giảng viên qua các kênh hỗ trợ.'
            : 'Cung cấp thông tin để bộ phận hỗ trợ có thể tiếp nhận và xử lý nhanh chóng.'"
        icon="fa-life-ring"
    >
        <x-slot:actions>
            <a href="{{ $backRoute }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Quay lại danh sách</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <div class="ht-form-card">
        <form action="{{ $storeRoute }}" method="POST" enctype="multipart/form-data" id="supportForm">
            @csrf

            @if($isAdminForm)
                <div class="ht-form-group">
                    <label for="requester_name" class="ht-label">Người cần hỗ trợ <span class="required-star">*</span></label>
                    <input type="text"
                           name="requester_name"
                           id="requester_name"
                           class="ht-input @error('requester_name') is-invalid @enderror"
                           value="{{ old('requester_name') }}"
                           placeholder="Họ tên học viên hoặc giảng viên cần hỗ trợ"
                           maxlength="255" required>
                    @error('requester_name')
                        <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                    @enderror
                </div>
                <div class="ht-form-grid">
                    <div class="ht-form-group">
                        <label for="requester_email" class="ht-label">Email liên hệ (không bắt buộc)</label>
                        <input type="email" name="requester_email" id="requester_email"
                               class="ht-input @error('requester_email') is-invalid @enderror"
                               value="{{ old('requester_email') }}" maxlength="255" placeholder="email@example.com">
                        @error('requester_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="ht-form-group">
                        <label for="requester_phone" class="ht-label">Số điện thoại liên hệ (không bắt buộc)</label>
                        <input type="tel" name="requester_phone" id="requester_phone"
                               class="ht-input @error('requester_phone') is-invalid @enderror"
                               value="{{ old('requester_phone') }}" maxlength="30" placeholder="Số điện thoại">
                        @error('requester_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="ht-form-group">
                        <label for="source_channel" class="ht-label">Kênh tiếp nhận <span class="required-star">*</span></label>
                        <x-center.form-select id="source_channel" name="source_channel"
                            placeholder="Chọn kênh tiếp nhận" :options="$sourceOptions"
                            :selected="old('source_channel')" :required="true" />
                        @error('source_channel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            @endif

            <!-- Tiêu đề yêu cầu -->
            <div class="ht-form-group">
                <label for="title" class="ht-label">
                    Tiêu đề yêu cầu <span class="required-star">*</span>
                </label>
                <input type="text"
                       name="title"
                       id="title"
                       class="ht-input @error('title') is-invalid @enderror"
                       value="{{ old('title') }}"
                       placeholder="Ví dụ: Không thể đăng nhập vào phòng học trực tuyến Zoom..."
                       required
                       maxlength="255">
                @error('title')
                    <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="ht-form-grid">
                <div>
                    <div class="ht-form-group">
                        <label for="category" class="ht-label">
                            Danh mục hỗ trợ
                        </label>
                        <x-center.form-select
                            id="category"
                            name="category"
                            placeholder="Chọn danh mục (không bắt buộc)"
                            :options="$categoryOptions"
                            :selected="old('category')"
                        />
                        @error('category')
                            <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                @if($isAdminForm)
                    <div>
                        <div class="ht-form-group">
                            <label class="ht-label">
                                Mức độ ưu tiên <span class="required-star">*</span>
                            </label>
                            <x-center.form-radio
                                name="priority"
                                :options="$priorityOptions"
                                :selected="old('priority', 'medium')"
                                :required="true"
                            />
                            @error('priority')
                                <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                @else
                    <!-- Học viên, giáo viên không chọn mức ưu tiên -> mặc định Trung bình -->
                    <input type="hidden" name="priority" value="medium">
                @endif
            </div>

            <div class="ht-form-group">
                <div class="ht-description-heading">
                    <label for="description" class="ht-label">
                        Mô tả chi tiết sự cố / yêu cầu <span class="required-star">*</span>
                    </label>
                    <span id="charCount" style="font-size:12px;color:#64748b;">0 / 5000 ký tự</span>
                </div>
                <textarea name="description"
                          id="description"
                          rows="6"
                          class="ht-textarea @error('description') is-invalid @enderror"
                          placeholder="Mô tả chi tiết sự cố hoặc yêu cầu bạn đang gặp phải..."
                          required
                          maxlength="5000">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="ht-form-group">
                <label class="ht-label">Ảnh chụp màn hình đính kèm</label>
                <div class="ht-dropzone" id="dropzone">
                    <x-center.form-file
                        id="fileInput"
                        name="attachments[]"
                        accept="image/jpeg,image/png,image/gif,image/webp"
                        choose-label="Chọn ảnh"
                        empty-label="Chưa chọn ảnh"
                    />
                    <small>JPG, JPEG, PNG, GIF hoặc WEBP; tối đa một ảnh, dung lượng không quá 10 MB.</small>
                </div>
                <div class="ht-file-preview-list" id="filePreviewList"></div>
                @error('attachments')
                    <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                @enderror
                @error('attachments.*')
                    <div class="invalid-feedback"><i class="fa fa-info-circle"></i> {{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 32px; text-align: right;">
                <button type="submit" class="ht-btn-submit" id="submitBtn">
                    <i class="fa fa-paper-plane"></i> Gửi Yêu Cầu Hỗ Trợ
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('#supportForm .center-form-radio__input').forEach(function(input) {
            input.addEventListener('change', function() {
                const group = input.closest('.center-form-radio__group');

                if (!group) {
                    return;
                }

                group.querySelectorAll('.center-form-radio__item').forEach(function(item) {
                    item.classList.toggle('is-checked', item.contains(input));
                });
            });
        });

        const descInput = document.getElementById('description');
        const charCount = document.getElementById('charCount');
        const fileInput = document.getElementById('fileInput');
        const dropzone = document.getElementById('dropzone');
        const filePreviewList = document.getElementById('filePreviewList');
        const form = document.getElementById('supportForm');
        const submitBtn = document.getElementById('submitBtn');

        const selectedFilesData = new DataTransfer();
        const allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        let isSyncing = false;

        function syncFileInput() {
            isSyncing = true;
            fileInput.files = selectedFilesData.files;
            isSyncing = false;

            const fileControl = fileInput.closest('[data-center-form-file]');

            if (fileControl) {
                const selectedFile = fileInput.files[0];
                window.CenterFormFile?.setFileLabel(
                    fileControl,
                    selectedFile?.name || fileControl.dataset.emptyLabel,
                    Boolean(selectedFile)
                );
            }
        }

        if (descInput && charCount) {
            function updateCharCount() {
                const len = descInput.value.length;
                charCount.textContent = `${len} / 5000 ký tự`;
            }
            descInput.addEventListener('input', updateCharCount);
            updateCharCount();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;

            if (dt.files && dt.files.length) {
                setSingleImage(dt.files[0]);
            }
        });

        fileInput.addEventListener('change', function() {
            if (isSyncing) return;

            if (fileInput.files && fileInput.files.length) {
                setSingleImage(fileInput.files[0]);
            }
        });

        function setSingleImage(file) {
            if (!file) return;

            const ext = file.name.split('.').pop().toLowerCase();

            if (allowedExts.indexOf(ext) === -1) {
                selectedFilesData.items.clear();
                syncFileInput();
                renderFilePreview(null);
                fileInput.setCustomValidity(`Tệp "${file.name}" không thuộc định dạng ảnh được phép (${allowedExts.join(', ').toUpperCase()}).`);
                fileInput.reportValidity();

                return;
            }

            fileInput.setCustomValidity('');
            selectedFilesData.items.clear();
            selectedFilesData.items.add(file);
            syncFileInput();
            renderFilePreview(file);
        }

        function renderFilePreview(file) {
            filePreviewList.innerHTML = '';

            if (!file) return;

            const item = document.createElement('div');
            item.className = 'ht-file-item';
            item.style.cssText = 'flex-direction: column; align-items: flex-start; gap: 10px; padding: 14px; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px;';

            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            
            const infoHeader = document.createElement('div');
            infoHeader.style.cssText = 'display: flex; align-items: center; justify-content: space-between; width: 100%;';

            infoHeader.innerHTML = `
                <div class="ht-file-info">
                    <i class="fa fa-picture-o" style="color:var(--ht-primary); font-size: 16px;"></i>
                    <span style="font-weight: 600;">${file.name}</span>
                    <small style="color:#64748b;">(${sizeMb} MB)</small>
                </div>
                <button type="button" class="ht-file-remove-btn" id="removeImgBtn" title="Xóa ảnh này">
                    <i class="fa fa-trash"></i> Xóa ảnh
                </button>
            `;

            item.appendChild(infoHeader);

            const reader = new FileReader();

            reader.onload = function(e) {
                const imgContainer = document.createElement('div');
                imgContainer.style.cssText = 'margin-top: 6px; width: 100%; text-align: center; background: #0f172a; padding: 10px; border-radius: 8px; max-height: 260px; overflow: hidden; display: flex; align-items: center; justify-content: center;';
                imgContainer.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-height: 240px; max-width: 100%; object-fit: contain; border-radius: 6px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);" />`;
                item.appendChild(imgContainer);
            };

            reader.readAsDataURL(file);

            filePreviewList.appendChild(item);

            document.getElementById('removeImgBtn').addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                selectedFilesData.items.clear();
                syncFileInput();
                filePreviewList.innerHTML = '';
            });
        }

        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang gửi yêu cầu...';
        });
    });
</script>
@endsection
