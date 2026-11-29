@once('entrance-form-styles')
<style>
:root {
    --primary-color: #1E3A8A;
    --primary-rgb: 30, 58, 138;
    --primary-dark: #172554;
}
.entrance-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.entrance-form-grid .form-group{min-width:0;margin:0}
.entrance-form-title-row{grid-column:1/-1;display:grid;grid-template-columns:minmax(0,1fr) minmax(210px,270px);gap:16px;align-items:start}
.entrance-form-title-row .form-group{min-width:0;margin:0}
.entrance-form-grid .entrance-full{grid-column:1/-1}
.entrance-form-grid label,
.entrance-form-grid .center-form-radio__label{display:block;font-size:13px;font-weight:700;color:#334155;margin-bottom:6px}
.entrance-form-grid .form-control{width:100%;height:42px;padding:0 14px;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#1e293b;box-shadow:none;font-family:Inter,sans-serif;font-size:13px;transition:border-color .15s ease,box-shadow .15s ease,background-color .15s ease}
.entrance-form-grid textarea.form-control{height:100px;min-height:80px;resize:vertical;padding:10px 14px;line-height:1.5}
.entrance-form-grid .form-control:hover{border-color:#94a3b8}
.entrance-form-grid .form-control:focus,
.entrance-link-input:focus{border-color:var(--primary-color,#1E3A8A)!important;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.12)!important;background-color:#fff!important;outline:none!important}
.entrance-form-grid .center-ss,.entrance-form-grid .center-form-select{width:100%}
.entrance-form-grid .center-ss__button{border-radius:10px!important;border-color:#cbd5e1!important;transition:border-color .15s ease,box-shadow .15s ease}
.entrance-form-grid .center-ss__button:hover{border-color:#94a3b8!important}
.entrance-form-grid .center-ss.is-open .center-ss__button,
.entrance-form-grid .center-ss__button:focus{border-color:var(--primary-color,#1E3A8A)!important;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.12)!important}
.entrance-form-grid .center-ss__search-input:focus{border-color:var(--primary-color,#1E3A8A)!important;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.12)!important;outline:none!important}
.entrance-form-date-time{display:grid;grid-template-columns:minmax(0,1fr) 130px;gap:10px}
.entrance-form-date-time .center-form-date,.entrance-form-date-time .center-form-time{min-width:0}
.entrance-form-grid .center-form-date input,
.entrance-form-grid .center-form-date .center-form-date-visible,
.entrance-form-grid .center-form-time input,
.entrance-form-grid .center-form-time select,
.entrance-form-grid .center-form-time-visible{border-color:#cbd5e1;border-radius:10px;transition:border-color .15s ease,box-shadow .15s ease}
.entrance-form-grid .center-form-date input:hover,
.entrance-form-grid .center-form-date .center-form-date-visible:hover,
.entrance-form-grid .center-form-time input:hover,
.entrance-form-grid .center-form-time select:hover,
.entrance-form-grid .center-form-time-visible:hover{border-color:#94a3b8}
.entrance-form-grid .center-form-date input:focus,
.entrance-form-grid .center-form-date .center-form-date-visible:focus,
.entrance-form-grid .center-form-time input:focus,
.entrance-form-grid .center-form-time select:focus,
.entrance-form-grid .center-form-time-visible:focus{border-color:var(--primary-color,#1E3A8A)!important;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.12)!important;outline:none!important}
.entrance-form-grid .center-form-radio__group{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;width:100%}
.entrance-form-grid .center-form-radio__item{display:flex;align-items:center;gap:10px;min-height:48px;padding:10px 14px;border-radius:10px;width:100%;box-sizing:border-box}
.entrance-form-grid .center-form-file[data-drop-enabled="true"]{border-color:#cbd5e1;border-radius:12px;transition:all .2s ease}
.entrance-form-grid .center-form-file[data-drop-enabled="true"]:hover,
.entrance-form-grid .center-form-file[data-drop-enabled="true"]:focus-visible,
.entrance-form-grid .center-form-file[data-drop-enabled="true"].is-dragover{border-color:var(--primary-color,#1E3A8A)!important;background:rgba(var(--primary-rgb,30, 58, 138),.05)!important;box-shadow:0 0 0 3px rgba(var(--primary-rgb,30, 58, 138),.08)!important;outline:none!important}
.entrance-form-hint{display:block;margin-top:6px;font-size:12px;color:#64748b}
.entrance-form-error{display:block;margin-top:5px;font-size:12px;color:#b91c1c}
.entrance-image-preview{display:flex;align-items:center;gap:12px;margin-bottom:10px;padding:8px 12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px}
.entrance-image-preview img{width:88px;height:64px;object-fit:cover;border-radius:8px;border:1px solid #dbe4f0;background:#fff}
.entrance-image-preview span{font-size:12px;color:#64748b;line-height:1.4}
.entrance-link-box{display:flex;align-items:center;gap:8px;padding:12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px}
.entrance-link-input{flex:1;height:38px;padding:0 12px;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;background:#fff;color:#1e293b}
.entrance-copy-btn{height:38px;padding:0 14px;border:1px solid var(--primary-color,#1E3A8A);background:var(--primary-color,#1E3A8A);color:#fff;border-radius:6px;font-size:13px;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;white-space:nowrap}
.entrance-copy-btn:hover{background:var(--primary-dark,#172554);color:#fff}
.ctr-form-actions{display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-top:18px;flex-wrap:wrap}
.ctr-form-actions .ctr-btn-cancel,.ctr-form-actions .ctr-btn-save{display:inline-flex;align-items:center;justify-content:center;gap:8px;box-sizing:border-box;min-width:116px;height:42px;min-height:42px;margin:0;padding:0 18px;border-radius:10px;font-family:Inter,sans-serif;font-size:13px;font-weight:700;line-height:1;text-decoration:none;vertical-align:middle}
.ctr-form-actions .ctr-btn-cancel{border:1px solid #cbd5e1;background:#fff;color:#475569}
.ctr-form-actions .ctr-btn-cancel:hover{background:#f8fafc;color:#334155;text-decoration:none}
.ctr-form-actions .ctr-btn-save{border:1px solid var(--primary-color,#1E3A8A);background:var(--primary-color,#1E3A8A);color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(30, 58, 138,.14)}
.ctr-form-actions .ctr-btn-save:hover{background:var(--primary-dark,#172554);color:#fff}
@media(max-width:767px){.entrance-form-grid{grid-template-columns:1fr;gap:14px}.entrance-form-title-row{grid-template-columns:1fr;gap:14px}.entrance-form-grid .center-form-radio__group{grid-template-columns:1fr}.entrance-link-box{flex-direction:column;align-items:stretch}.entrance-copy-btn{justify-content:center}}
@media(max-width:420px){.entrance-form-date-time{grid-template-columns:minmax(0,1fr) 108px}.ctr-form-actions>a,.ctr-form-actions>button{flex:1}}
</style>
@endonce
@php
    $startValue = old('start_at', $test->start_at_input ?? '');
    $endValue = old('end_at', $test->end_at_input ?? '');
    $startDate = old('start_date', substr((string)$startValue, 0, 10));
    $startTime = old('start_time', strlen((string)$startValue) >= 16 ? substr((string)$startValue, 11, 5) : '00:00');
    $endDate = old('end_date', substr((string)$endValue, 0, 10));
    $endTime = old('end_time', strlen((string)$endValue) >= 16 ? substr((string)$endValue, 11, 5) : '23:59');
    $currentStatus = old('status', $test->test_status ?? ($test->status ?? 'public'));
    if (!in_array($currentStatus, ['public', 'private'], true)) {
        $currentStatus = 'public';
    }
    $publicLink = $test->public_url ?? (!empty($test->token) ? route('center.placement_test.show', ['token' => $test->token]) : null);
@endphp

@if(empty($hidePublicLink) && !empty($publicLink))
<div class="form-group entrance-full" style="margin-bottom:18px">
    <label><i class="fa fa-link" aria-hidden="true"></i> Đường link làm bài công khai cho học viên</label>
    <div class="entrance-link-box">
        <input type="text" id="publicExamLinkInput" class="entrance-link-input" value="{{ $publicLink }}" readonly>
        <button type="button" class="entrance-copy-btn" id="btnCopyPublicLink" onclick="copyPlacementLink()">
            <i class="fa fa-copy" aria-hidden="true"></i> <span id="btnCopyPublicLinkText">Sao chép link</span>
        </button>
        <a href="{{ $publicLink }}" target="_blank" rel="noopener" class="ctr-btn-cancel" style="height:38px;padding:0 12px;border-radius:6px;font-size:13px;display:inline-flex;align-items:center;gap:6px">
            <i class="fa fa-external-link" aria-hidden="true"></i> Mở thử
        </a>
    </div>
    <span class="entrance-form-hint">Phòng Đào Tạo sao chép đường link này gửi cho học viên tham gia kiểm tra đầu vào.</span>
</div>
@endif

<div class="entrance-form-grid">
    <div class="entrance-form-title-row">
        <div class="form-group">
            <label for="entrance-title">Tên bài kiểm tra <span class="text-danger">*</span></label>
            <input id="entrance-title" type="text" name="title" class="form-control" value="{{ old('title', $test->title ?? '') }}" maxlength="255" placeholder="Ví dụ: Kiểm tra đầu vào tiếng Nhật JLPT N4" required>
            @error('title')<span class="entrance-form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
            <x-center.form-select
                id="entrance-status"
                name="status"
                label="Trạng thái *"
                :options="[
                    ['value' => 'public', 'label' => 'Public'],
                    ['value' => 'private', 'label' => 'Private'],
                ]"
                :selected="$currentStatus"
                :show-placeholder="false"
                :required="true"
            />
            <span class="entrance-form-hint">Public cho phép làm bài trong thời gian mở.</span>
            @error('status')<span class="entrance-form-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="form-group entrance-full">
        <x-center.searchable-select id="entrance-exam-id" name="exam_id" label="Đề thi *" placeholder="Chọn đề thi thử" search-placeholder="Tìm tên đề thi..." :options="$examSelectOptions" :selected="old('exam_id', $test->exam_id ?? null)" :required="true" />
        <span class="entrance-form-hint">Bài kiểm tra được tạo từ một đề thi đã có trong hệ thống. Tên, mô tả và thời gian mở sẽ cập nhật trực tiếp đề thi đã chọn. <a href="/admincp/center/thi/them" target="_blank" rel="noopener">Tạo đề mới tại đây</a></span>
        @error('exam_id')<span class="entrance-form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="entrance-start-at_visible">Thời gian bắt đầu <span class="text-danger">*</span></label>
        <div class="entrance-form-date-time">
            <x-center.form-date id="entrance-start-at" name="start_date" :value="$startDate" label="Ngày bắt đầu" required />
            <x-center.form-time id="entrance-start-time" name="start_time" :value="$startTime" label="Giờ bắt đầu" />
        </div>
        @error('start_at')<span class="entrance-form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label for="entrance-end-at_visible">Thời gian kết thúc <span class="text-danger">*</span></label>
        <div class="entrance-form-date-time">
            <x-center.form-date id="entrance-end-at" name="end_date" :value="$endDate" label="Ngày kết thúc" required />
            <x-center.form-time id="entrance-end-time" name="end_time" :value="$endTime" label="Giờ kết thúc" />
        </div>

        @error('end_at')<span class="entrance-form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group entrance-full">
        <label for="entrance-description">Mô tả bài kiểm tra</label>
        <textarea id="entrance-description" name="description" class="form-control" maxlength="10000" placeholder="Nhập hướng dẫn, yêu cầu hoặc mô tả chi tiết cho bài kiểm tra...">{{ old('description', $test->description ?? '') }}</textarea>
        @error('description')<span class="entrance-form-error">{{ $message }}</span>@enderror
    </div>

    <div class="form-group entrance-full">
        <label for="entrance-image">Ảnh đại diện bài kiểm tra</label>
        <div id="entranceImagePreviewContainer" class="entrance-image-preview" style="{{ empty($test->image) ? 'display:none;' : '' }}">
            <img id="entranceImagePreviewEl" src="{{ $test->image ?? '' }}" alt="Ảnh đại diện">
            <span id="entranceImagePreviewHint">Ảnh đại diện hiện tại. Kéo thả hoặc chọn ảnh mới bên dưới nếu muốn thay đổi.</span>
        </div>
        <x-center.form-file
            id="entrance-image"
            name="image"
            accept=".jpg,.jpeg,.png,.gif,.webp,image/*"
            choose-label="Chọn tệp ảnh"
            empty-label="Kéo thả ảnh vào đây hoặc bấm Chọn tệp ảnh"
            :drop-enabled="true"
        />
        <span class="entrance-form-hint">Hỗ trợ JPG, PNG, GIF, WEBP (tối đa 5 MB). Hệ thống tự áp dụng ảnh mặc định nếu để trống.</span>
        @error('image')<span class="entrance-form-error">{{ $message }}</span>@enderror
    </div>
</div>

<script>
function copyPlacementLink() {
    const input = document.getElementById('publicExamLinkInput');
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
        const textSpan = document.getElementById('btnCopyPublicLinkText');
        if (textSpan) {
            const original = textSpan.textContent;
            textSpan.textContent = 'Đã sao chép!';
            setTimeout(() => { textSpan.textContent = original; }, 2000);
        }
    }).catch(() => {
        document.execCommand('copy');
        alert('Đã sao chép đường link!');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    function updatePreview(file) {
        if (!file || !file.type || !file.type.startsWith('image/')) return;
        const container = document.getElementById('entranceImagePreviewContainer');
        const previewImg = document.getElementById('entranceImagePreviewEl');
        const hint = document.getElementById('entranceImagePreviewHint');
        const reader = new FileReader();
        reader.onload = function(evt) {
            if (previewImg) previewImg.src = evt.target.result;
            if (container) container.style.display = 'flex';
            if (hint) hint.textContent = 'Ảnh đã chọn: ' + file.name + ' (' + Math.round(file.size / 1024) + ' KB)';
        };
        reader.readAsDataURL(file);
    }

    document.addEventListener('center-form-file:change', function(e) {
        if (e.detail && e.detail.input && e.detail.input.id === 'entrance-image') {
            updatePreview(e.detail.file);
        }
    });

    const fileInput = document.getElementById('entrance-image');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                updatePreview(this.files[0]);
            }
        });
    }
});
</script>
