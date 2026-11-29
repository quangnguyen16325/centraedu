@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
@include('trungtam.reports._layout')

<style>
.policy-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
}
.policy-form-group {
    margin-bottom: 18px;
}
.policy-form-group .center-form-select {
    width: 100%;
}
.policy-form-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
}
.policy-form-control {
    width: 100%;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    padding: 10px 14px;
    font-size: 13.5px;
    font-weight: 500;
    color: #0f172a;
    background: #ffffff;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.policy-form-control:focus {
    border-color: #64748b !important;
    outline: none !important;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, 0.15) !important;
}
.policy-btn-submit {
    padding: 10px 24px;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%) !important;
    color: #ffffff !important;
    border: none;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
    transition: all 0.2s ease;
    text-decoration: none;
}
.policy-btn-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
}
.policy-btn-cancel {
    padding: 10px 18px;
    background: #f8fafc;
    color: #475569;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    text-decoration: none;
}
.policy-btn-cancel:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
    color: #334155;
    text-decoration: none;
}
</style>

<div class="col-md-12" id="companyPolicyFormPage">
    <x-center.page-header
        :title="$pageTitle"
        :description="$pageSubtitle"
        :icon="$formIconClass"
        :action-url="route($indexRoute)"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    @if(session($flashKeyError))
        <div class="alert alert-danger" style="border-radius:12px;font-size:13.5px;font-weight:600;margin-bottom:18px;">
            <i class="fa fa-exclamation-circle"></i> {{ session($flashKeyError) }}
        </div>
    @endif

    <div class="policy-card">
        <form method="POST" action="{{ route($formActionRoute, $formActionParams) }}" id="companyPolicySaveForm">
            @csrf

            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;">
                <div style="grid-column:1 / -1;" class="policy-form-group">
                    <label class="policy-form-label">
                        {{ $fieldTitleLabel }} <span style="color:#ef4444;font-weight:700;">*</span>
                    </label>
                    <input type="text"
                           name="title"
                           value="{{ old('title', $policy['title']) }}"
                           required
                           maxlength="{{ $titleMaxLength }}"
                           class="policy-form-control"
                           placeholder="Nhập tiêu đề điều khoản hoặc chính sách...">
                </div>

                <div class="policy-form-group">
                    <label class="policy-form-label">
                        {{ $fieldTypeLabel }} <span style="color:#ef4444;font-weight:700;">*</span>
                    </label>
                    <x-center.form-select
                        id="formTypeSelect"
                        name="type"
                        :options="$typeOptions"
                        :selected="old('type', $policy['type'])"
                        :show-placeholder="false"
                        required
                    />
                </div>

                <div class="policy-form-group">
                    <label class="policy-form-label">
                        {{ $fieldStatusLabel }} <span style="color:#ef4444;font-weight:700;">*</span>
                    </label>
                    <x-center.form-select
                        id="formStatusSelect"
                        name="status"
                        :options="$statusOptions"
                        :selected="old('status', $policy['status'])"
                        :show-placeholder="false"
                        required
                    />
                </div>

                <div style="grid-column:1 / -1;" class="policy-form-group">
                    <label class="policy-form-label">
                        {{ $fieldContentLabel }} <span style="color:#ef4444;font-weight:700;">*</span>
                    </label>
                    <textarea name="content"
                              id="standaloneContentEditor"
                              rows="12"
                              required
                              class="policy-form-control"
                              placeholder="Nhập nội dung chi tiết...">{{ old('content', $policy['content']) }}</textarea>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:20px;padding-top:18px;border-top:1px solid #f1f5f9;">
                <a href="{{ route($indexRoute) }}" class="policy-btn-cancel">
                    <i class="fa fa-times"></i> {{ $cancelButtonLabel }}
                </a>
                <button type="submit" class="policy-btn-submit" id="companyPolicySubmitBtn">
                    <i class="fa fa-save"></i>
                    <span id="companyPolicySubmitLabel">{{ $submitButtonLabel }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>

<script>
(function () {
    const form = document.getElementById('companyPolicySaveForm');
    const submitBtn = document.getElementById('companyPolicySubmitBtn');
    const submitLabel = document.getElementById('companyPolicySubmitLabel');
    const textarea = document.getElementById('standaloneContentEditor');
    const savingLabel = @json($savingLabel);
    let editorInstance = null;

    function ensureClassicEditorLoaded(callback) {
        if (typeof window.ClassicEditor !== 'undefined') {
            callback(true);
            return;
        }

        const script = document.createElement('script');
        script.src = 'https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js';
        script.onload = function () {
            callback(typeof window.ClassicEditor !== 'undefined');
        };
        script.onerror = function () {
            callback(false);
        };
        document.head.appendChild(script);
    }

    if (textarea) {
        ensureClassicEditorLoaded(function (loaded) {
            if (!loaded || typeof window.ClassicEditor === 'undefined') {
                textarea.style.visibility = 'visible';
                textarea.style.display = 'block';
                textarea.style.opacity = '1';
                return;
            }

            try {
                window.ClassicEditor.create(textarea)
                    .then(function (editor) {
                        editorInstance = editor;
                    })
                    .catch(function (e) {
                        console.warn('ClassicEditor initialization warning:', e);
                        textarea.style.visibility = 'visible';
                        textarea.style.display = 'block';
                        textarea.style.opacity = '1';
                    });
            } catch (e) {
                console.warn('ClassicEditor initialization warning:', e);
                textarea.style.visibility = 'visible';
                textarea.style.display = 'block';
                textarea.style.opacity = '1';
            }
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            if (editorInstance) {
                try {
                    if (textarea) {
                        textarea.value = editorInstance.getData();
                    }
                } catch (err) {}
            }
            const contentVal = textarea?.value || '';
            if (!contentVal.trim()) {
                e.preventDefault();
                alert('Vui lòng nhập nội dung.');
                return false;
            }
            if (submitBtn && submitLabel) {
                submitBtn.disabled = true;
                submitLabel.textContent = savingLabel;
            }
        });
    }
})();
</script>
@endsection
