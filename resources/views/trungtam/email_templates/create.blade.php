@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')
<link rel="stylesheet" href="/css/center-program-responsive.css">

<style>
    #emailTemplateCreatePage .center-form-select{z-index:2}
    #emailTemplateCreatePage .center-form-select.is-open{z-index:20}
    #emailTemplateCreatePage .email-template-fields .wz-row{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:20px!important}
    #emailTemplateCreatePage .email-template-fields .wz-form-group{margin-bottom:20px}
    #emailTemplateCreatePage .email-template-fields .wz-form-group>label{display:block;color:#64748b;font-size:12px;font-weight:700;letter-spacing:.45px;margin-bottom:8px;text-transform:uppercase}
    #emailTemplateCreatePage .email-template-fields .form-control{height:52px!important;min-height:52px!important;border:1px solid #d7e0ec!important;border-radius:14px!important;padding:0 17px!important;font-size:14px!important}
    #emailTemplateCreatePage .email-template-fields .center-form-select__button{height:52px;border-color:#d7e0ec!important;border-radius:14px!important;padding:0 17px;font-size:14px}
    #emailTemplateCreatePage .ck-editor__editable_inline{min-height:300px!important;max-height:none!important;overflow-y:visible!important}
    #emailTemplateCreatePage .ck-editor,#emailTemplateCreatePage .ck-editor__main{overflow:visible!important}
    #emailTemplateCreatePage .rpt-table-wrap,#emailTemplateCreatePage form{overflow:visible}
    #emailTemplateCreatePage .email-editor-modes{display:flex;align-items:center;gap:12px;margin-top:12px;margin-bottom:16px;padding-bottom:2px}
    #emailTemplateCreatePage .email-editor-mode{height:38px;min-width:108px;padding:0 18px;border:1px solid #d7e0ec;border-radius:10px;background:#fff;color:#64748b;font-size:13px;font-weight:700;transition:all .2s}
    #emailTemplateCreatePage .email-editor-mode:not(.is-active):hover{border-color:#aebdce;background:#f8fafc;color:#475569}
    #emailTemplateCreatePage .email-editor-mode.is-active{border-color:#1E3A8A;background:#1E3A8A;color:#fff;box-shadow:0 3px 8px rgba(30, 58, 138,.18)}
    #emailTemplateCreatePage .email-html-source{box-sizing:border-box;width:100%;min-height:320px;border:1px solid #d7e0ec;border-radius:12px;padding:14px 16px;background:#0f172a;color:#e2e8f0;font:13px/1.6 Consolas,Monaco,monospace;resize:vertical}
    #emailTemplateCreatePage .email-form-nav{display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:12px;padding:18px 0 2px;border-top:1px solid #edf1f6}
    #emailTemplateCreatePage .email-nav-btn{box-sizing:border-box;height:42px;min-width:132px;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:0 18px;border-radius:10px;text-decoration:none!important;font-size:14px;font-weight:700;line-height:1;transition:all .2s}
    #emailTemplateCreatePage .email-nav-back{background:#fff;color:#64748b;border:1px solid #d7e0ec;box-shadow:0 1px 2px rgba(15,23,42,.03)}
    #emailTemplateCreatePage .email-nav-back:hover{border-color:#aebdce;color:#475569;background:#f8fafc}
    #emailTemplateCreatePage .email-nav-save{min-width:148px;background:linear-gradient(135deg,#681616,#1E3A8A);border:0;color:#fff;box-shadow:0 4px 10px rgba(30, 58, 138,.22)}
    #emailTemplateCreatePage .email-nav-save:hover{background:linear-gradient(135deg,#172554,#701818);transform:translateY(-1px);box-shadow:0 10px 22px rgba(30, 58, 138,.34)}
    #emailTemplateCreatePage .email-editor-error{display:none;color:#dc2626;font-size:12px;margin-top:6px}
    #emailTemplateCreatePage .email-variable-hint{margin:-4px 0 20px;padding:12px 14px;border:1px solid #ddd6fe;border-radius:12px;background:#f5f3ff;color:#4c1d95;font-size:12.5px;line-height:1.7}
    #emailTemplateCreatePage .email-variable-hint[hidden]{display:none}
    #emailTemplateCreatePage .email-campaign-hint{display:block;margin-top:8px;color:#64748b;font-size:12px}
    #emailTemplateCreatePage .email-campaign-hint[hidden]{display:none}
    #emailTemplateCreatePage .email-variable-hint code{display:inline-block;margin:0 3px 3px 0;padding:1px 6px;border-radius:6px;background:#fff;color:#5b21b6;font-size:11.5px}
    @media(max-width:767px){#emailTemplateCreatePage .email-template-fields .wz-row{grid-template-columns:minmax(0,1fr)!important;gap:0!important}#emailTemplateCreatePage .email-form-nav{justify-content:stretch}#emailTemplateCreatePage .email-nav-btn{flex:1;min-width:0}}
</style>

<div class="col-md-12 program-create-page" id="emailTemplateCreatePage">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        icon="fa-envelope"
    />

    @if(session($flashKeyError))
        <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">
            {{ session($flashKeyError) }}
        </div>
    @endif

    <div class="rpt-table-wrap">
        <form method="POST" action="{{ route($formRoute, $template ? ['id' => $template->id] : []) }}" id="emailTemplateForm">
            @csrf

            <div class="email-template-fields">
                <div class="wz-row">
                    <div class="wz-form-group">
                        <label>
                            {{ $fieldLanguageLabel }} {{ $requiredMark }}
                        </label>
                        <x-center.form-select
                            id="emailTemplateLanguage"
                            name="language"
                            :options="$languageOptions"
                            :selected="old('language', $template->language ?? $defaultLanguage)"
                            placeholder="Chọn ngôn ngữ"
                            :required="true"
                        />
                    </div>

                    <div class="wz-form-group">
                        <label>
                            {{ $fieldStatusLabel }}
                        </label>
                        <x-center.form-select
                            id="emailTemplateStatus"
                            name="status"
                            :options="$statusOptions"
                            :selected="old('status', $template->status ?? $defaultStatus)"
                            placeholder="Chọn trạng thái"
                        />
                    </div>
                </div>

                <div class="wz-row">
                    <div class="wz-form-group">
                        <label>
                            {{ $fieldCategoryLabel }} {{ $requiredMark }}
                        </label>
                        <x-center.form-select
                            id="emailTemplateCategory"
                            name="category"
                            :options="$categoryOptions"
                            :selected="old('category', $template->category ?? $defaultCategory)"
                            placeholder="Chọn loại mẫu"
                            :required="true"
                        />
                    </div>
                </div>

                <div class="email-variable-hint" id="emailVariableHint" @if(old('category', $template->category ?? $defaultCategory) !== $systemCategory) hidden @endif>
                    <strong>Mẫu "Thông báo hệ thống"</strong> được dùng cho thông báo tự động trong <em>Cài đặt gửi mail &amp; thông báo</em> và có thể chèn các biến sau vào tiêu đề hoặc nội dung:
                    <div style="margin-top:6px">
                        @foreach($systemVariables as $variable => $variableLabel)
                            <code title="{{ $variableLabel }}">&#123;&#123;{{ $variable }}&#125;&#125;</code>
                        @endforeach
                    </div>
                </div>

                <div class="wz-row">
                    <div class="wz-form-group">
                        <label>
                            {{ $fieldNameLabel }} {{ $requiredMark }}
                        </label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $template->name ?? '') }}" required maxlength="{{ $nameMaxLength }}" placeholder="Nhập tên mẫu Email">
                    </div>

                    <div class="wz-form-group">
                        <label>
                            {{ $fieldSubjectLabel }} {{ $requiredMark }}
                        </label>
                        <input type="text" name="subject" class="form-control" value="{{ old('subject', $template->subject ?? '') }}" required maxlength="{{ $subjectMaxLength }}" placeholder="Nhập tiêu đề Email">
                    </div>
                </div>

                <div class="wz-form-group">
                    <label>
                        {{ $fieldBodyLabel }} {{ $requiredMark }}
                    </label>
                    <div class="email-editor-modes" role="tablist" aria-label="Chế độ soạn nội dung Email">
                        <button type="button" class="email-editor-mode is-active" data-editor-mode="visual">Văn bản</button>
                        <button type="button" class="email-editor-mode" data-editor-mode="html">HTML</button>
                    </div>
                    <textarea name="body" id="emailTemplateBody" rows="12">{{ old('body', $template->body ?? '') }}</textarea>
                    <textarea id="emailTemplateHtmlSource" class="email-html-source" rows="14" spellcheck="false" hidden>{{ old('body', $template->body ?? '') }}</textarea>
                    <small id="emailCampaignHint" class="email-campaign-hint" @if(old('category', $template->category ?? $defaultCategory) === $systemCategory) hidden @endif>
                        Mẫu truyền thông dùng nội dung cố định; không hỗ trợ biến động dạng @{{...}} để tránh gửi sai dữ liệu.
                    </small>
                    <div id="emailEditorError" class="email-editor-error">Vui lòng nhập nội dung Email.</div>
                </div>
            </div>

            <div class="email-form-nav">
                <a href="{{ route($indexRoute) }}" class="email-nav-btn email-nav-back">
                    <i class="fa fa-arrow-left"></i><span>{{ $cancelButtonLabel }}</span>
                </a>
                <button type="submit" class="email-nav-btn email-nav-save" id="saveEmailTemplateBtn">
                    <span>{{ $submitButtonLabel }}</span><i class="fa fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
(function () {
    const csrfToken = document.querySelector('#emailTemplateForm input[name="_token"]').value;
    const categorySelect = document.getElementById('emailTemplateCategory');
    const variableHint = document.getElementById('emailVariableHint');
    const campaignHint = document.getElementById('emailCampaignHint');
    if (categorySelect && variableHint) {
        categorySelect.addEventListener('change', () => {
            const isSystem = categorySelect.value === @json($systemCategory);
            variableHint.hidden = !isSystem;
            if (campaignHint) {
                campaignHint.hidden = isSystem;
            }
        });
    }

    class EmailImageUploadAdapter {
        constructor(loader) {
            this.loader = loader;
            this.controller = new AbortController();
        }

        async upload() {
            const file = await this.loader.file;
            const formData = new FormData();
            formData.append('upload', file);
            formData.append('_token', csrfToken);

            const response = await fetch(@json(route($uploadImageRoute)), {
                method: 'POST',
                headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken},
                body: formData,
                credentials: 'same-origin',
                signal: this.controller.signal
            });
            const result = await response.json();

            const imageUrl = result.data?.url;

            if (!response.ok || !imageUrl) {
                throw new Error(result.error?.message || result.message || 'Không thể tải hình ảnh lên.');
            }

            return {default: imageUrl};
        }

        abort() {
            this.controller.abort();
        }
    }

    let editor;
    let activeEditorMode = 'visual';
    const htmlSource = document.getElementById('emailTemplateHtmlSource');
    const editorModeButtons = document.querySelectorAll('[data-editor-mode]');

    ClassicEditor.create(document.querySelector('#emailTemplateBody'), {
        toolbar: {
            items: [
                'heading', '|', 'bold', 'italic', 'link',
                'bulletedList', 'numberedList', '|',
                'uploadImage', 'insertTable', 'blockQuote', '|',
                'undo', 'redo'
            ]
        },
        image: {
            toolbar: ['imageTextAlternative', 'toggleImageCaption', 'imageStyle:inline', 'imageStyle:block', 'imageStyle:side']
        }
    })
        .then(instance => {
            editor = instance;
            editor.plugins.get('FileRepository').createUploadAdapter = loader => new EmailImageUploadAdapter(loader);
        })
        .catch(error => console.error(error));

    editorModeButtons.forEach(button => {
        button.addEventListener('click', function () {
            const nextMode = this.dataset.editorMode;

            if (!editor || nextMode === activeEditorMode) {
                return;
            }

            if ('html' === nextMode) {
                htmlSource.value = editor.getData();
                editor.ui.view.element.style.display = 'none';
                htmlSource.hidden = false;
            } else {
                editor.setData(htmlSource.value);
                htmlSource.hidden = true;
                editor.ui.view.element.style.display = '';
            }

            activeEditorMode = nextMode;
            editorModeButtons.forEach(item => item.classList.toggle('is-active', item.dataset.editorMode === nextMode));
        });
    });

    document.getElementById('emailTemplateForm').addEventListener('submit', function (event) {
        const body = 'html' === activeEditorMode
            ? htmlSource.value.trim()
            : (editor ? editor.getData().trim() : document.getElementById('emailTemplateBody').value.trim());
        const error = document.getElementById('emailEditorError');

        document.getElementById('emailTemplateBody').value = body;
        error.style.display = body ? 'none' : 'block';

        if (!body) {
            event.preventDefault();
            if (editor) {
                editor.editing.view.focus();
            }
        }
    });
})();
</script>
@endsection
