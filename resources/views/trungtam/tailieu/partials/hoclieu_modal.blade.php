@php
    $modalId = $modalId ?? 'materialModal';
    $formId = $formId ?? 'materialForm';
    $formAction = $formAction ?? '';
    $title = $title ?? 'Thông tin học liệu';
    $icon = $icon ?? 'fa-file-text-o';
    $mode = $mode ?? 'add';
    $isEdit = ($mode === 'edit');
    $prefix = $isEdit ? 'edit_' : 'upload_';

    $catOptions = collect($categories ?? [])->map(function($cat) {
        return [
            'value' => (string) $cat->id,
            'label' => $cat->ten,
            'title' => $cat->ten,
            'attributes' => []
        ];
    })->toArray();

    $typeOptions = \App\Constants\TaiLieuConstants::getSelectOptions();
@endphp

<style>
.tl-btn-primary {
    background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
    color: #ffffff !important;
    border: none !important;
    border-radius: 10px !important;
    padding: 10px 20px !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.25) !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
}
.tl-btn-primary:hover, .tl-btn-primary:focus {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554)) !important;
    color: #ffffff !important;
    box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.35) !important;
    transform: translateY(-1px) !important;
}
.tl-btn-secondary {
    background: #ffffff !important;
    color: #475569 !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 10px !important;
    padding: 10px 20px !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
}
.tl-btn-secondary:hover {
    background: #f8fafc !important;
    color: #1e293b !important;
    border-color: #94a3b8 !important;
}
.tl-form-modal .form-control {
    border-radius: 10px !important;
    border: 1.5px solid #e2e8f0 !important;
    padding: 10px 14px !important;
    font-size: 14px !important;
    color: #0f172a !important;
    background: #ffffff !important;
    box-shadow: none !important;
    outline: none !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
}
.tl-form-modal input.form-control,
.tl-form-modal textarea.form-control {
    -webkit-appearance: none;
    appearance: none;
}
.tl-form-modal .form-control:focus {
    border-color: #64748b !important;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.18) !important;
    outline: none !important;
    background: #ffffff !important;
}
.tl-form-modal textarea.form-control {
    resize: vertical;
    min-height: 90px;
}
.tl-select-wrap {
    position: relative;
}
.tl-select-wrap select.form-control {
    cursor: pointer !important;
    padding-right: 10px !important;
}
.tl-form-modal .center-form-select__button {
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 10px !important;
    height: 42px !important;
    padding: 0 14px !important;
    font-size: 14px !important;
    color: #0f172a !important;
    background: #ffffff !important;
    transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
}
.tl-form-modal .center-form-select__button:focus,
.tl-form-modal .center-form-select__button:hover,
.tl-form-modal .center-form-select.is-open .center-form-select__button {
    border-color: #64748b !important;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.18) !important;
    outline: none !important;
}
.tl-modal-header-sm {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    flex-shrink: 0;
}
.tl-modal-header-sm h4 {
    margin: 0;
    font-weight: 800;
    font-size: 18px;
    color: #172033;
    display: flex;
    align-items: center;
    gap: 10px;
}
.tl-modal-header-icon-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 14px;
    flex-shrink: 0;
}
.tl-modal-close-sm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #f8fafc;
    color: #64748b;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    transition: all 0.2s ease;
}
.tl-modal-close-sm:hover {
    background: #fee2e2;
    color: #dc2626;
}
.tl-sys-dropzone {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 16px 18px;
    text-align: center;
    cursor: pointer;
    background: #ffffff;
    transition: all 0.2s ease;
}
.tl-sys-dropzone:hover {
    border-color: #64748b;
    background: #f8fafc;
}
.tl-sys-dropzone.is-dragging {
    border-color: var(--primary-color, #1E3A8A);
    background: rgba(var(--primary-rgb, 30, 58, 138), .08);
}
.tl-file-preview {
    margin-top: 10px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
}
.tl-file-preview__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 8px 12px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}
.tl-file-preview__content {
    display: flex;
    max-height: 320px;
    min-height: 120px;
    align-items: center;
    justify-content: center;
    overflow: auto;
    background: #f8fafc;
}
.tl-file-preview__content iframe,
.tl-file-preview__content video {
    width: 100%;
    height: 320px;
    border: 0;
    background: #0f172a;
}
.tl-file-preview__content img {
    display: block;
    max-width: 100%;
    max-height: 320px;
    object-fit: contain;
}
.tl-file-preview__content audio {
    width: min(520px, calc(100% - 32px));
}
.tl-file-preview__content pre {
    width: 100%;
    margin: 0;
    padding: 14px;
    color: #334155;
    font-size: 12px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}
.tl-file-preview__content.is-pptx-preview {
    display: block;
    padding: 12px;
}
.tl-pptx-slide {
    position: relative;
    width: min(100%, 760px);
    margin: 0 auto 14px;
    border: 1px solid #e2e8f0;
    background: #fff;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
    container-type: inline-size;
    overflow: hidden;
}
.tl-pptx-slide__item {
    position: absolute;
    box-sizing: border-box;
}
.tl-pptx-slide__text {
    display: flex;
    flex-direction: column;
    overflow: visible;
    font-size: 1.5cqw;
    line-height: 1.2;
    white-space: pre-wrap;
    word-break: break-word;
}
.tl-pptx-slide__text p {
    margin: 0;
    min-height: 1em;
}
.tl-pptx-slide__image {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.tl-file-preview__notice {
    padding: 18px;
    color: #64748b;
    font-size: 12px;
    text-align: center;
}
.tl-form-label {
    font-weight: 700;
    color: #0f172a;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 6px;
    display: block;
}
.tl-form-modal-body::-webkit-scrollbar,
.center-form-select__menu::-webkit-scrollbar,
#{{ $modalId }} .tl-modal-content::-webkit-scrollbar {
    width: 6px !important;
    height: 6px !important;
}
.tl-form-modal-body::-webkit-scrollbar-track,
.center-form-select__menu::-webkit-scrollbar-track,
#{{ $modalId }} .tl-modal-content::-webkit-scrollbar-track {
    background: transparent !important;
}
.tl-form-modal-body::-webkit-scrollbar-thumb,
.center-form-select__menu::-webkit-scrollbar-thumb,
#{{ $modalId }} .tl-modal-content::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}
.tl-form-modal-body,
.center-form-select__menu,
#{{ $modalId }} .tl-modal-content {
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 transparent !important;
}

#{{ $modalId }} .tl-modal-content {
    max-width: 640px !important;
    width: 92vw !important;
    max-height: 88vh !important;
    height: auto !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    display: flex !important;
    flex-direction: column !important;
    position: fixed !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
}
#{{ $modalId }} .tl-form-modal {
    display: flex !important;
    flex-direction: column !important;
    flex: 1 !important;
    min-height: 0 !important;
    overflow: hidden !important;
}
#{{ $modalId }} .tl-form-modal-body {
    padding: 20px 24px !important;
    overflow-y: auto !important;
    flex: 1 !important;
}
#{{ $modalId }} .tl-form-modal-footer {
    display: flex !important;
    justify-content: flex-end !important;
    gap: 10px !important;
    padding: 14px 24px !important;
    background: #f8fafc !important;
    border-top: 1px solid #e2e8f0 !important;
    flex-shrink: 0 !important;
}
.tl-flashcard-editor{display:none;margin-top:14px}
.tl-flashcard-editor.is-visible{display:block}
.tl-flashcard-editor-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px}
.tl-flashcard-editor-head strong{font-size:14px;color:#1e293b}
.tl-flashcard-item{border:1px solid #dbe4ef;border-radius:14px;background:#f8fafc;padding:14px;margin-bottom:10px}
.tl-flashcard-item-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;color:#475569;font-weight:700}
.tl-flashcard-fields{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.tl-flashcard-fields label{display:block;font-size:12px;font-weight:700;color:#475569;margin-bottom:5px}
.tl-flashcard-fields textarea{width:100%;min-height:90px;resize:vertical;border:1px solid #cbd5e1;border-radius:9px;padding:10px;box-sizing:border-box}
.tl-flashcard-import{border:1px solid #dbe4ef;border-radius:12px;background:#fff;padding:14px;margin-bottom:14px;color:#475569;font-size:12px;line-height:1.5}
.tl-flashcard-import strong{display:block;color:#1e293b;font-size:13px;margin-bottom:4px}
.tl-flashcard-import p{margin:0 0 8px}
.tl-flashcard-import code{display:block;white-space:pre-wrap;background:#f8fafc;border-radius:7px;padding:8px;margin-bottom:10px;color:#334155}
.tl-flashcard-import input{display:block;width:100%;max-width:100%;font-size:12px}
.tl-flashcard-import-status{margin-top:7px;font-weight:700}
.tl-dialogue-file-actions{align-items:center;gap:12px;flex-wrap:wrap;margin-top:10px}
.tl-dialogue-file-actions .tl-btn-primary{display:inline-flex;align-items:center;gap:7px}
.tl-dialogue-file-actions > span{font-size:12px;line-height:1.5;color:#64748b}
.tl-dialogue-file-actions.is-confirmed .tl-btn-primary{background:var(--primary-color,#1E3A8A) !important;color:#fff !important;cursor:default !important;transform:none !important}
.tl-dialogue-file-actions.is-confirmed > span{color:var(--primary-color,#1E3A8A);font-weight:600}
.tl-vocabulary-scroll{overflow-x:auto;margin-bottom:12px}
.tl-vocabulary-table{width:100%;min-width:850px;border-collapse:collapse}
.tl-vocabulary-table th,.tl-vocabulary-table td{border:1px solid #dbe4ef;padding:7px;text-align:left;vertical-align:top}
.tl-vocabulary-table th{background:#f8fafc;font-size:12px;color:#475569;white-space:nowrap}
.tl-vocabulary-table input{width:100%;min-width:110px;border:1px solid #cbd5e1;border-radius:7px;padding:7px;box-sizing:border-box}
.tl-vocabulary-table td:first-child{width:32px;color:#64748b}
.tl-vocabulary-sample{overflow-x:auto;margin:8px 0 10px;border:1px solid #dbe4ef;border-radius:8px}
.tl-vocabulary-sample table{width:100%;table-layout:fixed;border-collapse:collapse;background:#fff}
.tl-vocabulary-sample th,.tl-vocabulary-sample td{border-right:1px solid #dbe4ef;border-bottom:1px solid #dbe4ef;padding:7px;text-align:left;overflow-wrap:anywhere}
.tl-vocabulary-sample th:first-child{width:30px}
.tl-vocabulary-sample tr:last-child td{border-bottom:0}
.tl-vocabulary-sample th:last-child,.tl-vocabulary-sample td:last-child{border-right:0}
.tl-vocabulary-sample thead th,.tl-vocabulary-sample .tl-vocabulary-row-number{background:#f1f5f9;color:#64748b;text-align:center;font-weight:700}
.tl-vocabulary-sample .tl-vocabulary-header-row td{background:#f8fafc;color:#334155;font-weight:700}
@media(max-width:640px){.tl-flashcard-fields{grid-template-columns:1fr}}
</style>

<div class="tl-modal" id="{{ $modalId }}">
    <div class="tl-modal-content">
        <div class="tl-modal-header-sm">
            <h4>
                <span class="tl-modal-header-icon-badge">
                    <i class="fa {{ $isEdit ? 'fa-pencil' : 'fa-plus' }}"></i>
                </span>
                {{ $title }}
            </h4>
            <button type="button" class="tl-modal-close-sm"
                onclick="{{ $isEdit ? 'closeEditDocModal()' : 'closeUploadModal()' }}" aria-label="Đóng">&times;</button>
        </div>

        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" id="{{ $formId }}" class="tl-form-modal">
            @csrf
            @if(!$isEdit)
                <input type="hidden" name="confirm_large_file" id="confirmLargeFileInput" value="0">
            @endif
            <input type="hidden" name="attach_method" id="{{ $prefix }}attachMethodInput" value="file">
            <input type="hidden" name="vocabulary_json" id="{{ $prefix }}vocabularyJson" value="">
            <input type="hidden" name="vocabulary_input_mode" id="{{ $prefix }}vocabularyInputMode" value="table">
            <input type="hidden" name="vocabulary_file_mode" id="{{ $prefix }}vocabularyFileMode" value="table">

            <div class="tl-form-modal-body">
                @if(!$isEdit && session('upload_form_failed'))
                    <div class="alert alert-danger" role="alert" style="margin-bottom:16px;">
                        @if(session('upload_error'))
                            <div>{{ session('upload_error') }}</div>
                        @endif
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <div>Nếu đã chọn file, vui lòng chọn lại file trước khi lưu.</div>
                    </div>
                @endif
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="tl-form-label">
                        1. Tên học liệu <span style="color:#ef4444;text-transform:none;">*</span>
                    </label>
                    <input type="text" name="ten" id="{{ $prefix }}ten" class="form-control"
                        {{ $isEdit ? '' : 'required' }}
                        placeholder="Nhập tên học liệu (VD: Giáo trình Lập trình Web, Video bài giảng 01...)">
                </div>

                <div class="form-group" style="margin-bottom:16px;">
                    <x-center.form-select
                        id="{{ $prefix }}loaiSelect"
                        name="loai"
                        label="2. Phân loại học liệu *"
                        placeholder="-- Chọn loại học liệu --"
                        selected="pdf"
                        :options="$typeOptions"
                        :required="true"
                    />
                </div>

                <div class="form-group" style="margin-bottom:16px;">
                    <x-center.form-select
                        id="{{ $prefix }}category_id"
                        name="category_id"
                        label="3. Danh mục"
                        placeholder="-- Chọn danh mục (Không bắt buộc) --"
                        :options="$catOptions"
                    />
                </div>

                <div class="form-group" style="margin-bottom:16px;">
                    <label class="tl-form-label">4. Mô tả học liệu</label>
                    <textarea name="mo_ta" id="{{ $prefix }}mo_ta" class="form-control" rows="2"
                        placeholder="Mô tả ngắn gọn về học liệu..."></textarea>
                </div>

                <div class="form-group" style="margin-bottom:4px;">
                    <label class="tl-form-label">
                        5. Định dạng & Đính kèm
                        @if($isEdit)
                            <span style="font-weight:400;color:#64748b;text-transform:none;letter-spacing:0;">(Không bắt buộc đổi)</span>
                        @else
                            <span style="color:#ef4444;text-transform:none;">*</span>
                        @endif
                    </label>

                    <div class="tl-attach-pill-wrap" style="display:flex;gap:8px;background:#f8fafc;padding:5px;border-radius:12px;border:1.5px solid #e2e8f0;margin-bottom:12px;">
                        <button type="button" id="{{ $prefix }}btnAttachFile" class="tl-btn-primary"
                            onclick="switchAttachMethod('{{ $prefix }}', 'file')"
                            style="flex:1;font-size:13px;padding:9px 14px !important;">
                            <i class="fa fa-cloud-upload"></i> File đính kèm
                        </button>
                        <button type="button" id="{{ $prefix }}btnAttachUrl" class="tl-btn-secondary"
                            onclick="switchAttachMethod('{{ $prefix }}', 'url')"
                            style="flex:1;font-size:13px;padding:9px 14px !important;border:none !important;background:transparent !important;box-shadow:none !important;color:#64748b !important;">
                            <i class="fa fa-link"></i> Link URL / Embed
                        </button>
                        <button type="button" id="{{ $prefix }}btnAttachContent" class="tl-btn-secondary"
                            onclick="switchAttachMethod('{{ $prefix }}', 'content')"
                            style="flex:1;font-size:13px;padding:9px 14px !important;border:none !important;background:transparent !important;box-shadow:none !important;color:#64748b !important;">
                            <i class="fa fa-code"></i> Nội dung / Prompt
                        </button>
                    </div>

                    <div id="{{ $prefix }}attachFileSection" style="display:block;">
                        <div id="{{ $prefix }}vocabularyFileModeSwitch" class="tl-attach-pill-wrap" style="display:none;gap:8px;background:#f8fafc;padding:5px;border-radius:12px;border:1.5px solid #e2e8f0;margin-bottom:12px;">
                            <button type="button" id="{{ $prefix }}vocabularyCsvButton" class="tl-btn-primary" onclick="switchVocabularyFileMode('{{ $prefix }}', 'table')" style="flex:1;font-size:13px;padding:9px 14px !important;">CSV thành bảng</button>
                            <button type="button" id="{{ $prefix }}vocabularyOriginalButton" class="tl-btn-secondary" onclick="switchVocabularyFileMode('{{ $prefix }}', 'original')" style="flex:1;font-size:13px;padding:9px 14px !important;">Giữ file gốc</button>
                        </div>
                        <div id="{{ $prefix }}flashcardImport" class="tl-flashcard-import" style="display:none">
                            <strong>Tạo thẻ từ file CSV</strong>
                            <p>Trong Excel, đặt cột A là <b>Mặt trước</b>, cột B là <b>Mặt sau</b>. Dòng đầu ghi tên cột, mỗi dòng tiếp theo là một thẻ. Lưu dạng <b>CSV UTF-8</b> rồi chọn file. Tối đa 200 thẻ.</p>
                            <code>Mặt trước,Mặt sau
こんにちは,Xin chào
ありがとう,Cảm ơn</code>
                            <div class="tl-sys-dropzone" id="{{ $prefix }}flashcardDropzone" role="button" tabindex="0" aria-label="Chọn hoặc kéo thả file CSV để tạo Flashcard" onclick="document.getElementById('{{ $prefix }}flashcardCsvInput').click()">
                                <i class="fa fa-cloud-upload" aria-hidden="true" style="font-size:24px;color:var(--primary-color,#1E3A8A);margin-bottom:4px;display:block;"></i>
                                <strong style="margin:0;">Kéo thả file CSV vào đây hoặc <span style="color:var(--primary-color,#1E3A8A);text-decoration:underline;">bấm để chọn file</span></strong>
                                <span style="display:block;color:#64748b;margin-top:4px;">Chỉ nhận CSV UTF-8, tối đa 2 MB.</span>
                            </div>
                            <input type="file" id="{{ $prefix }}flashcardCsvInput" accept=".csv,text/csv" aria-label="Chọn file CSV để nhập Flashcard" style="display:none;" onchange="importMaterialFlashcards('{{ $prefix }}', this)">
                            <div id="{{ $prefix }}flashcardImportStatus" class="tl-flashcard-import-status" role="status" aria-live="polite"></div>
                        </div>
                        <div id="{{ $prefix }}vocabularyImport" class="tl-flashcard-import" style="display:none">
                            <strong>Nhập danh sách từ vựng từ CSV</strong>
                            <p>Tạo file CSV UTF-8 với các cột như ví dụ. Sau khi chọn file, bảng bên dưới sẽ hiện để bạn kiểm tra và sửa. Ô thiếu có thể để trống.</p>
                            <div class="tl-vocabulary-sample" role="region" aria-label="Ví dụ bảng từ vựng trong Excel" tabindex="0">
                                <table>
                                    <thead><tr><th></th><th>A</th><th>B</th><th>C</th><th>D</th><th>E</th></tr></thead>
                                    <tbody>
                                        <tr class="tl-vocabulary-header-row"><td class="tl-vocabulary-row-number">1</td><td>Từ vựng</td><td>Cách đọc</td><td>Nghĩa</td><td>Ví dụ</td><td>Dịch ví dụ</td></tr>
                                        <tr><td class="tl-vocabulary-row-number">2</td><td>食べる</td><td>たべる</td><td>ăn</td><td>毎朝パンを食べます。</td><td>Mỗi sáng tôi ăn bánh mì.</td></tr>
                                        <tr><td class="tl-vocabulary-row-number">3</td><td>学校</td><td>がっこう</td><td>trường học</td><td>学校へ行きます。</td><td>Tôi đi đến trường.</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <a href="{{ asset('vocabulary_sample.csv') }}" download="vocabulary_sample.csv">Tải file mẫu CSV</a>
                            <div class="tl-sys-dropzone" id="{{ $prefix }}vocabularyDropzone" role="button" tabindex="0" aria-label="Chọn file CSV từ vựng" onclick="document.getElementById('{{ $prefix }}vocabularyCsvInput').click()">
                                <i class="fa fa-cloud-upload" aria-hidden="true" style="font-size:24px;color:var(--primary-color,#1E3A8A);margin-bottom:4px;display:block;"></i>
                                <strong>Kéo thả file CSV vào đây hoặc bấm để chọn file</strong>
                                <span style="display:block;color:#64748b;margin-top:4px;">CSV UTF-8, tối đa 2 MB và 500 dòng từ vựng.</span>
                            </div>
                            <input type="file" id="{{ $prefix }}vocabularyCsvInput" accept=".csv,text/csv" aria-label="Chọn file CSV từ vựng" style="display:none;" onchange="importMaterialVocabulary('{{ $prefix }}', this)">
                            <div id="{{ $prefix }}vocabularyImportStatus" class="tl-flashcard-import-status" role="status" aria-live="polite"></div>
                        </div>
                        <div id="{{ $prefix }}regularFileUpload">
                        <div class="tl-sys-dropzone" id="{{ $prefix }}dropzone" role="button" tabindex="0" onclick="document.getElementById('{{ $prefix }}fileInput').click()">
                            <i class="fa fa-cloud-upload" style="font-size:24px;color:var(--primary-color,#1E3A8A);margin-bottom:4px;display:block;"></i>
                            <div style="font-weight:700;font-size:13px;color:#0f172a;">
                                Kéo thả file vào đây hoặc
                                <span style="color:var(--primary-color,#1E3A8A);text-decoration:underline;">click để chọn file</span>
                            </div>
                            <div style="font-size:11px;color:#64748b;margin-top:4px;">
                                {{ $isEdit ? 'Để trống nếu muốn giữ nguyên file hiện tại.' : 'Hỗ trợ: PDF, Office, Ảnh, Video, Audio, Archive (.zip/.rar). Tối đa 200MB hoặc giới hạn máy chủ nếu thấp hơn (file trên 100MB sẽ yêu cầu xác nhận).' }}
                            </div>
                        </div>

                        <input type="file" name="file" id="{{ $prefix }}fileInput"
                            accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.csv,.txt,.jpg,.png,.gif,.webp,.zip,.rar,.mp4,.webm,.ogg,.avi,.mkv,.mp3,.wav,.m4a"
                            style="display:none;"
                            onchange="handleFileSelected(this,'{{ $prefix }}fileDisplay','{{ $prefix }}fileName','{{ $prefix }}fileSize')">

                        <div id="{{ $prefix }}fileDisplay" style="display:none;margin-top:8px;padding:9px 12px;background:rgba(var(--primary-rgb,30, 58, 138),.05);border-radius:10px;font-size:13px;color:#0f172a;border:1px solid rgba(var(--primary-rgb,30, 58, 138),.18);align-items:center;justify-content:space-between;">
                            <div style="display:flex;align-items:center;gap:10px;overflow:hidden;">
                                <i class="fa fa-file-o" style="font-size:16px;flex-shrink:0;color:var(--primary-color,#1E3A8A);"></i>
                                <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <strong id="{{ $prefix }}fileName">file.pdf</strong>
                                    <div id="{{ $prefix }}fileSize" style="font-size:11px;color:var(--primary-color,#1E3A8A);">0 KB</div>
                                </div>
                            </div>
                            <button type="button"
                                onclick="clearSelectedFile('{{ $prefix }}fileInput','{{ $prefix }}fileDisplay')"
                                style="background:none;border:none;color:#ef4444;font-size:18px;cursor:pointer;padding:4px;"
                                title="Xóa file chọn">&times;</button>
                        </div>
                        <div id="{{ $prefix }}dialogueFileActions" class="tl-dialogue-file-actions" style="display:none;">
                            <button type="button" id="{{ $prefix }}confirmDialogueFile" class="tl-btn-primary" onclick="confirmDialogueFile('{{ $prefix }}')">
                                <i class="fa fa-check" aria-hidden="true"></i> <span>Xác nhận file</span>
                            </button>
                            <span id="{{ $prefix }}dialogueFileSelectionStatus" role="status" aria-live="polite"></span>
                        </div>
                        <div class="tl-file-preview" id="{{ $prefix }}filePreview" hidden>
                            <div class="tl-file-preview__header">
                                <span>Xem trước tệp</span>
                                <span id="{{ $prefix }}previewFileName"></span>
                            </div>
                            <div class="tl-file-preview__content" id="{{ $prefix }}previewContent"></div>
                        </div>
                        </div>
                        <div id="{{ $prefix }}dialogueFileContentStatus" style="display:none;font-size:12px;color:#475569;margin-top:10px;"></div>
                    </div>

                    <div id="{{ $prefix }}attachUrlSection" style="display:none;">
                        <input type="text" name="url" id="{{ $prefix }}urlInput" class="form-control"
                            placeholder="Dán link YouTube, Google Drive hoặc URL đính kèm...">
                        <div id="{{ $prefix }}regularUrlHint" style="font-size:12px;color:#64748b;margin-top:6px;">
                            {{ $isEdit ? 'Để trống nếu muốn giữ nguyên link hiện tại.' : 'Hỗ trợ: YouTube Video, Google Drive, MP4/Audio trực tiếp hoặc URL tài liệu đính kèm.' }}
                        </div>
                        <div id="{{ $prefix }}flashcardUrlHint" style="display:none;font-size:12px;color:#64748b;margin-top:8px;">Dán đường dẫn đến bộ Flashcard đã tạo ở nơi khác. Hệ thống lưu liên kết này để mở lại; liên kết sẽ không tự chuyển thành các thẻ trong hệ thống.</div>
                    </div>

                    <div id="{{ $prefix }}attachContentSection" style="display:none;">
                        <div id="{{ $prefix }}vocabularyModeSwitch" class="tl-attach-pill-wrap" style="display:none;gap:8px;background:#f8fafc;padding:5px;border-radius:12px;border:1.5px solid #e2e8f0;margin-bottom:12px;">
                            <button type="button" id="{{ $prefix }}vocabularyTableButton" class="tl-btn-primary" onclick="switchVocabularyInputMode('{{ $prefix }}', 'table')" style="flex:1;font-size:13px;padding:9px 14px !important;"><i class="fa fa-table"></i> Nhập bảng</button>
                            <button type="button" id="{{ $prefix }}vocabularyTextButton" class="tl-btn-secondary" onclick="switchVocabularyInputMode('{{ $prefix }}', 'text')" style="flex:1;font-size:13px;padding:9px 14px !important;"><i class="fa fa-align-left"></i> Nhập nội dung</button>
                        </div>
                        <div id="{{ $prefix }}vocabularyPasteStatus" role="status" aria-live="polite" style="display:none;font-size:12px;margin-bottom:10px;"></div>
                        <div id="{{ $prefix }}plainContentEditor">
                            <textarea name="content_text" id="{{ $prefix }}contentTextInput" class="form-control" rows="5"
                                placeholder="Nhập nội dung mẫu hội thoại, danh sách từ vựng hoặc câu lệnh Prompt..."></textarea>
                            <div id="{{ $prefix }}contentHint" style="font-size:12px;color:#64748b;margin-top:6px;">Có thể nhập văn bản hoặc JSON.</div>
                        </div>
                        <div id="{{ $prefix }}contentSelectedFile" style="display:none;font-size:12px;color:#475569;margin-top:8px;"></div>
                        <div id="{{ $prefix }}flashcardManualHint" style="display:none;font-size:12px;color:#64748b;margin-bottom:10px;">Nhập từng cặp mặt trước và mặt sau. Bấm Thêm thẻ để tạo nhiều thẻ.</div>
                        <div id="{{ $prefix }}vocabularyManualHint" style="display:none;font-size:12px;color:#64748b;margin-bottom:10px;">Nhập trực tiếp hoặc dán nhiều dòng từ Excel vào ô Từ vựng đầu tiên. Có thể để trống những ô chưa có thông tin.</div>
                    </div>
                    <div id="{{ $prefix }}flashcardEditor" class="tl-flashcard-editor">
                            <div class="tl-flashcard-editor-head"><strong>Danh sách thẻ</strong><span>Có thể sửa từng thẻ trước khi lưu.</span></div>
                            <div id="{{ $prefix }}flashcardList"></div>
                            <button type="button" class="tl-btn-secondary" onclick="addMaterialFlashcard('{{ $prefix }}')"><i class="fa fa-plus"></i> Thêm thẻ</button>
                    </div>
                    <div id="{{ $prefix }}vocabularyEditor" class="tl-flashcard-editor">
                        <div class="tl-flashcard-editor-head"><strong>Danh sách từ vựng</strong><span>Sửa trực tiếp trong bảng trước khi lưu.</span></div>
                        <div class="tl-vocabulary-scroll"><table class="tl-vocabulary-table"><thead><tr><th>#</th><th>Từ vựng</th><th>Cách đọc</th><th>Nghĩa</th><th>Ví dụ</th><th>Dịch ví dụ</th><th></th></tr></thead><tbody id="{{ $prefix }}vocabularyList"></tbody></table></div>
                        <button type="button" class="tl-btn-secondary" onclick="addMaterialVocabulary('{{ $prefix }}')"><i class="fa fa-plus"></i> Thêm dòng</button>
                    </div>
                </div>
            </div>

            <div class="tl-form-modal-footer">
                <button type="button" class="tl-btn-secondary" onclick="{{ $isEdit ? 'closeEditDocModal()' : 'closeUploadModal()' }}">
                    Hủy
                </button>
                <button type="submit" class="tl-btn-primary" style="display:inline-flex;align-items:center;gap:8px;">
                    <i class="fa fa-save"></i>
                    {{ $isEdit ? 'Cập nhật học liệu' : 'Lưu học liệu' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function() {
        const prefix = '{{ $prefix }}';
        const dropzone = document.getElementById(prefix + 'dropzone');
        const fileInput = document.getElementById(prefix + 'fileInput');

        if (!dropzone || !fileInput) {
            return;
        }

        ['dragenter', 'dragover'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(event) {
                event.preventDefault();
                event.stopPropagation();
                dropzone.classList.add('is-dragging');
            });
        });

        ['dragleave', 'dragend'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(event) {
                event.preventDefault();
                dropzone.classList.remove('is-dragging');
            });
        });

        dropzone.addEventListener('drop', function(event) {
            event.preventDefault();
            event.stopPropagation();
            dropzone.classList.remove('is-dragging');

            if (!event.dataTransfer || !event.dataTransfer.files.length) {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(event.dataTransfer.files[0]);
            fileInput.files = transfer.files;
            handleFileSelected(
                fileInput,
                prefix + 'fileDisplay',
                prefix + 'fileName',
                prefix + 'fileSize'
            );
        });

        dropzone.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                fileInput.click();
            }
        });
    })();

    (function() {
        const prefix = '{{ $prefix }}';
        const dropzone = document.getElementById(prefix + 'vocabularyDropzone');
        const fileInput = document.getElementById(prefix + 'vocabularyCsvInput');
        if (!dropzone || !fileInput) return;
        ['dragenter', 'dragover'].forEach(function(name) {
            dropzone.addEventListener(name, function(event) { event.preventDefault(); dropzone.classList.add('is-dragging'); });
        });
        ['dragleave', 'dragend'].forEach(function(name) {
            dropzone.addEventListener(name, function(event) { event.preventDefault(); dropzone.classList.remove('is-dragging'); });
        });
        dropzone.addEventListener('drop', function(event) {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');
            if (!event.dataTransfer?.files.length) return;
            const transfer = new DataTransfer();
            transfer.items.add(event.dataTransfer.files[0]);
            fileInput.files = transfer.files;
            importMaterialVocabulary(prefix, fileInput);
        });
        dropzone.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); fileInput.click(); }
        });
    })();

    (function() {
        const prefix = '{{ $prefix }}';
        const dropzone = document.getElementById(prefix + 'flashcardDropzone');
        const fileInput = document.getElementById(prefix + 'flashcardCsvInput');
        if (!dropzone || !fileInput) return;

        ['dragenter', 'dragover'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(event) {
                event.preventDefault();
                event.stopPropagation();
                dropzone.classList.add('is-dragging');
            });
        });
        ['dragleave', 'dragend'].forEach(function(eventName) {
            dropzone.addEventListener(eventName, function(event) {
                event.preventDefault();
                dropzone.classList.remove('is-dragging');
            });
        });
        dropzone.addEventListener('drop', function(event) {
            event.preventDefault();
            event.stopPropagation();
            dropzone.classList.remove('is-dragging');
            if (!event.dataTransfer || !event.dataTransfer.files.length) return;
            const transfer = new DataTransfer();
            transfer.items.add(event.dataTransfer.files[0]);
            fileInput.files = transfer.files;
            importMaterialFlashcards(prefix, fileInput);
        });
        dropzone.addEventListener('keydown', function(event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                fileInput.click();
            }
        });
    })();

    document.addEventListener('change', function(e) {
        if (e.target && (e.target.id === '{{ $prefix }}loaiSelect' || e.target.name === 'loai')) {
            const prefix = '{{ $prefix }}';

            if (typeof window.switchMaterialTypeUI === 'function') {
                window.switchMaterialTypeUI(prefix, e.target.value);
            }
        }
    });
</script>
